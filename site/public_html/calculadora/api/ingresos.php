<?php
// ============================================================
// ingresos.php — Control: los ingresos de un mes, un renglón por cobro
// ============================================================
// Idea del dueño (9/12/2026), con la planilla del contador en la mano (su hoja INGRESOS: "de dónde vino la
// plata, una fila por cobro"): "En tab Control necesitamos hacer algo: un control de contabilidad por meses.
// Acá lo que nos interesa es registrar los pagos por renglones. Pagos de diciembre sin importar de cuándo sea el
// contrato. Debería registrar las señas y los nuevo pago, cada uno como renglón, todo ordenado por fecha. Más
// abajo debo ver los que entraron ese mes con su total y cuánto va abonado, y los que terminaron de pagar de
// otros meses. El máximo agrupador será el mes." Y: "¿Dónde puede estar el talón de Aquiles? Que no se anoten.
// Así que cada renglón debe tener un check de anotado." Y después: "La idea no es sobresaturar el sistema. La
// idea es que todo cierre: seña de contrato, tipo de pago, fechas."
//
// NO SE CARGA NADA ACÁ. Los renglones no son un dato nuevo: son la seña y los pagos de cada contrato, que se
// cargan donde siempre (Relación-Contrato; la seña también desde el tablero). Lo único que este archivo guarda es
// el tilde "Anotado" de cada renglón, en su propio archivo (bs-data/control/ingresos.json), que nadie más lee.
// Si este archivo se borra, no se cae nada: es parte de Control.
//
// Qué es cada renglón (TIPO DE COBRO, con las palabras de la planilla del contador):
//   - la seña de un contrato              → "SEÑA - contrato nuevo del mes"
//   - el pago con el que terminó de pagar → "SALDO - termino de pagar"
//   - cualquier otro pago                 → "OBRA VIEJA / PENDIENTE"
//   Las dos primeras, si el cliente vino por Publicidad/Página, llevan "POR PUBLICIDAD".
//   Con qué pago terminó de pagar lo dice la misma cuenta de Relación-Contrato (bs_contrato_cobros, en
//   _contratos.php): no hay otra cuenta acá.
//
// "Anotado": quién lo tildó y cuándo, y cómo era el renglón en ese momento (fecha, monto, moneda y cómo se pagó).
// Si después el cobro cambia, el renglón lo dice ("cambió después de anotarse") y vuelve a contar como sin anotar:
// lo que está en la planilla del contador ya no es lo que dice el sistema. Si el cobro se borra (o su contrato va
// a la papelera), queda en "Anotados que ya no están", para sacarlo también de la planilla.
//
// Solo administradores (permiso "reportes"). La pantalla es /presupuestos/reportes.php.
//   GET ?mes=2026-12            → { ok, hoy, mes, mes_txt, meses:[{id,txt}], filas:[…], totales:{ARS,USD},
//                                   anotados, sin_anotar, sin_como, cambiaron, entraron:[…], terminaron:[…],
//                                   sin_fecha:[…], no_estan:[…] }
//   GET ?mes=2026-12&exportar=1 → el CSV del mes: FECHA; CLIENTE; TIPO DE COBRO; N° CONTRATO; MONTO; COMO PAGÓ; NOTA
//   POST { accion:"anotar"|"desanotar", id:"<contrato>", cobro:"sena"|"<id del pago>" }
//   POST { accion:"olvidar", key:"<contrato>|<cobro>" }   saca un anotado que ya no está
//
// En el registro no se escribe ningún nombre ni ningún monto: solo que se anotó un cobro, o que se bajó un mes.
// ============================================================

require_once __DIR__ . '/_config.php';
require_once __DIR__ . '/_auth.php';

bs_require_permiso('reportes');

define('BS_INGRESOS_DIR',  BS_DATA_DIR . '/control');
define('BS_INGRESOS_FILE', BS_INGRESOS_DIR . '/ingresos.json');
define('BS_INGRESOS_LOCK', BS_INGRESOS_DIR . '/.ingresos.lock');

// Sin Relación-Contrato no hay de dónde sacar cobros: la caja de Control no se muestra.
if (!is_file(__DIR__ . '/_contratos.php')) bs_ok(['sin_contratos' => true]);
require_once __DIR__ . '/_contratos.php';

$HOY = date('Y-m-d');
if (php_sapi_name() === 'cli-server' && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)getenv('BS_FECHA_PRUEBA'))) $HOY = (string)getenv('BS_FECHA_PRUEBA');
$MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$mes_txt = function ($m) use ($MESES) { return $MESES[intval(substr($m, 5, 2)) - 1] . ' de ' . substr($m, 0, 4); };
$mes_ok = function ($m) { return is_string($m) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m) === 1; };

// Las palabras de la planilla del contador (su lista "TIPOS DE COBRO"), tal cual: así el renglón exportado entra
// en su desplegable sin tocarlo. En la pantalla se dice más corto (lo arma la página).
const BS_INGRESOS_TIPOS = [
    'sena'      => 'SEÑA - contrato nuevo del mes',
    'sena_pub'  => 'SEÑA - contrato nuevo POR PUBLICIDAD',
    'saldo'     => 'SALDO - termino de pagar',
    'saldo_pub' => 'SALDO - termino de pagar POR PUBLICIDAD',
    'pago'      => 'OBRA VIEJA / PENDIENTE',
];
// Cómo se pagó, con las palabras de "Nuevo pago".
function bs_ingreso_como($medio, $moneda) {
    if ($medio === 'efectivo') return $moneda === 'USD' ? 'Efectivo USD' : 'Efectivo $';
    if ($medio === 'transferencia') return 'Transferencia';
    if ($medio === 'punto_venta') return 'Punto de venta';
    return '';
}
// Lo que se compara para saber si un renglón cambió después de anotarse.
function bs_ingreso_firma($x) {
    return $x['fecha'] . '|' . number_format($x['monto'], 2, '.', '') . '|' . $x['moneda'] . '|' . $x['medio'];
}
function bs_ingresos_anotados() {
    $d = bs_read_json(BS_INGRESOS_FILE);
    return (is_array($d) && is_array($d['anotados'] ?? null)) ? $d['anotados'] : [];
}

// ---------- todos los cobros de todos los contratos (sin los de prueba ni los de la papelera) ----------
$d = bs_contratos_leer();
$PUB = 'Publicidad/Página';
$todos = [];      // key → renglón
$contratos = [];  // id → lo que hace falta del contrato
foreach ($d['contratos'] as $id => $c) {
    if (!is_array($c) || !empty($c['prueba'])) continue;
    $id = (string)$id;
    $pub = bs_contrato_procedencia((string)($c['procedencia'] ?? '')) === $PUB;
    $fecha_c = (string)($c['fecha'] ?? substr((string)($c['creado'] ?? ''), 0, 10));
    $cobros = bs_contrato_cobros($c);
    // El dólar del contrato, que es el de su seña (dueño, 10/12/2026: "todo toma el dólar de la fecha de la seña";
    // "en Control, por ejemplo [un cliente], me muestras los 200 USD y los 315.000 correspondientes, para ver lo
    // visualizado"). Con él se dicen los pesos de un cobro en dólares que no tiene su propia cotización.
    $bs_dc = bs_contrato_dolar($c);
    $pag = ['USD' => 0.0, 'ARS' => 0.0]; $termino = '';
    foreach ($cobros as $i => $x) {
        $pag[$x['moneda']] += $x['monto'];
        if ($x['cierra']) $termino = $x['fecha'];
        $tipo = $x['sena'] ? 'sena' : ($x['cierra'] ? 'saldo' : 'pago');
        $key = $id . '|' . ($x['id'] !== '' ? $x['id'] : 'n' . $i);
        $todos[$key] = [
            'key' => $key, 'contrato' => $id, 'cobro' => $x['id'] !== '' ? $x['id'] : 'n' . $i,
            'fecha' => bs_contrato_fecha_ok($x['fecha']) ? $x['fecha'] : '',
            'cliente' => (string)($c['cliente'] ?? ''), 'nro' => (string)($c['nro'] ?? ''),
            'tipo' => $tipo, 'publicidad' => $pub && $tipo !== 'pago',
            'tipo_txt' => BS_INGRESOS_TIPOS[$tipo . ($pub && $tipo !== 'pago' ? '_pub' : '')],
            'monto' => $x['monto'], 'moneda' => $x['moneda'], 'medio' => $x['medio'], 'como' => bs_ingreso_como($x['medio'], $x['moneda']),
            'cotizacion' => $x['cotizacion'], 'nota' => $x['nota'], 'firma' => bs_ingreso_firma($x),
            // a qué dólar va: su cotización o, si es en dólares y no tiene, el dólar del contrato. 0 si no se sabe.
            'dolar' => $x['cotizacion'] > 0 ? $x['cotizacion'] : ($x['moneda'] === 'USD' ? $bs_dc : 0.0),
        ];
    }
    $f = bs_contrato_falta($c);
    $contratos[$id] = [
        'id' => $id, 'nro' => (string)($c['nro'] ?? ''), 'cliente' => (string)($c['cliente'] ?? ''), 'fecha' => $fecha_c,
        'publicidad' => $pub, 'total_usd' => round(floatval($c['total_usd'] ?? 0), 2), 'total_ars' => round(floatval($c['total_ars'] ?? 0), 2),
        'abonado' => ['USD' => round($pag['USD'], 2), 'ARS' => round($pag['ARS'], 2)],
        'falta' => ['USD' => max(0, $f['USD']), 'ARS' => max(0, $f['ARS'])],
        'pagado' => bs_contrato_cobrado($c), 'termino' => $termino,
    ];
}

// ============================================================
// POST — tildar o destildar "Anotado", o sacar un anotado que ya no está
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    bs_check_csrf();
    $body = json_decode(@file_get_contents('php://input'), true);
    if (!is_array($body)) bs_error('Body JSON inválido');
    $accion = (string)($body['accion'] ?? '');
    if (!in_array($accion, ['anotar', 'desanotar', 'olvidar'], true)) bs_error('accion inválida');
    $key = $accion === 'olvidar' ? (string)($body['key'] ?? '') : ((string)($body['id'] ?? '') . '|' . (string)($body['cobro'] ?? ''));
    if (!preg_match('/^c[0-9a-f]{6,40}\|[A-Za-z0-9_-]{1,40}$/', $key)) bs_error('Falta qué cobro.');
    if ($accion !== 'olvidar' && !isset($todos[$key])) bs_error('Ese cobro ya no está: se borró o cambió. Actualizá la página.', 409);
    if ($accion === 'olvidar' && isset($todos[$key])) bs_error('Ese cobro sigue estando: se le saca el tilde, no se olvida.', 409);

    if (!is_dir(BS_INGRESOS_DIR) && !@mkdir(BS_INGRESOS_DIR, 0755, true)) bs_error('No se pudo crear la carpeta de Control', 500);
    $fp = bs_lock_acquire(BS_INGRESOS_LOCK);
    if (!$fp) bs_error('No se pudo adquirir lock', 500);
    $an = bs_ingresos_anotados();
    if ($accion === 'anotar') {
        $r = $todos[$key]; $u = auth_usuario();
        $an[$key] = ['at' => date('c'), 'por' => $u ? (trim((string)($u['nombre'] ?? '')) ?: (string)($u['usuario'] ?? '')) : '',
            'firma' => $r['firma'], 'fecha' => $r['fecha'], 'monto' => $r['monto'], 'moneda' => $r['moneda'], 'medio' => $r['medio'],
            'cliente' => $r['cliente'], 'nro' => $r['nro']];
    } else {
        if (!isset($an[$key])) { bs_lock_release($fp); $GLOBALS['bs_no_registrar'] = true; bs_ok(['key' => $key, 'sin_cambios' => true]); }
        unset($an[$key]);
    }
    $bien = bs_write_json_atomic(BS_INGRESOS_FILE, ['version' => 1, 'anotados' => $an]);
    bs_lock_release($fp);
    if (!$bien) bs_error('No se pudo guardar', 500);
    bs_ok(['key' => $key, 'anotado' => $accion === 'anotar' ? ['at' => $an[$key]['at'], 'por' => $an[$key]['por']] : null]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') bs_error('Método no permitido', 405);

// ============================================================
// GET — el mes
// ============================================================
$mes = (string)($_GET['mes'] ?? '');
if ($mes === '') $mes = substr($HOY, 0, 7);
if (!$mes_ok($mes)) bs_error('Mes inválido');

$an = bs_ingresos_anotados();
$filas = []; $sin_fecha = []; $tot = ['USD' => 0.0, 'ARS' => 0.0]; $n_an = 0; $n_sin_como = 0; $n_cambio = 0; $orden = 0;
$meses = [substr($HOY, 0, 7) => true, $mes => true];
foreach ($todos as $key => $r) {
    if ($r['fecha'] === '') { $sin_fecha[] = ['contrato' => $r['contrato'], 'cliente' => $r['cliente'], 'nro' => $r['nro'], 'monto' => $r['monto'], 'moneda' => $r['moneda']]; continue; }
    $meses[substr($r['fecha'], 0, 7)] = true;
    if (substr($r['fecha'], 0, 7) !== $mes) continue;
    $a = $an[$key] ?? null;
    $r['anotado'] = null; $r['cambio'] = null;
    if (is_array($a)) {
        if ((string)($a['firma'] ?? '') === $r['firma']) { $r['anotado'] = ['at' => (string)($a['at'] ?? ''), 'por' => (string)($a['por'] ?? '')]; $n_an++; }
        else {
            // se anotó, pero después cambió: se dice cómo era cuando se anotó
            $r['cambio'] = ['at' => (string)($a['at'] ?? ''), 'por' => (string)($a['por'] ?? ''), 'fecha' => (string)($a['fecha'] ?? ''),
                'monto' => round(floatval($a['monto'] ?? 0), 2), 'moneda' => (($a['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS',
                'como' => bs_ingreso_como((string)($a['medio'] ?? ''), (($a['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS')];
            $n_cambio++;
        }
    }
    if ($r['medio'] === '') $n_sin_como++;
    $tot[$r['moneda']] += $r['monto'];
    unset($r['firma']);
    $r['_o'] = $orden++;
    $filas[] = $r;
}
foreach ($contratos as $c) { if (bs_contrato_fecha_ok($c['fecha'])) $meses[substr($c['fecha'], 0, 7)] = true; }
// por fecha; el mismo día, en el orden en que están cargados
usort($filas, function ($a, $b) { return strcmp($a['fecha'], $b['fecha']) ?: ($a['_o'] - $b['_o']); });
$filas = array_map(function ($r) { unset($r['_o']); return $r; }, $filas);

// Anotados que ya no están (el cobro se borró, o su contrato está en la papelera): los de este mes, por la fecha
// con la que se anotaron.
$no_estan = [];
foreach ($an as $key => $a) {
    if (isset($todos[$key]) || !is_array($a) || substr((string)($a['fecha'] ?? ''), 0, 7) !== $mes) continue;
    $no_estan[] = ['key' => (string)$key, 'fecha' => (string)$a['fecha'], 'cliente' => (string)($a['cliente'] ?? ''), 'nro' => (string)($a['nro'] ?? ''),
        'monto' => round(floatval($a['monto'] ?? 0), 2), 'moneda' => (($a['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS', 'at' => (string)($a['at'] ?? ''), 'por' => (string)($a['por'] ?? '')];
}

// ---------- el CSV del mes ----------
if (!empty($_GET['exportar'])) {
    $celda = function ($v) { $t = trim(preg_replace('/\r?\n/', ' ', (string)$v)); if (preg_match('/^[=+\-@]/', $t)) $t = "'" . $t; return preg_match('/[";]/', $t) ? '"' . str_replace('"', '""', $t) . '"' : $t; };
    $num = function ($n) { return str_replace('.', ',', (string)round($n, 2)); };
    $o = "\xEF\xBB\xBF" . implode(';', ['FECHA', 'CLIENTE', 'TIPO DE COBRO', 'N° CONTRATO', 'MONTO', 'COMO PAGÓ', 'NOTA']) . "\r\n";
    foreach ($filas as $r) {
        // Un cobro en dólares dice también sus pesos (dueño, 10/12/2026: "me muestras los 200 USD y los 315.000
        // correspondientes"), con su cotización o con el dólar del contrato: "dólar a 1.575 = $ 315.000".
        $bs_pesos = ($r['moneda'] === 'USD' && $r['dolar'] > 0) ? round($r['monto'] * $r['dolar'], 2) : 0;
        $nota = array_filter([$r['nota'], $r['dolar'] > 0 ? 'dólar a ' . number_format($r['dolar'], fmod($r['dolar'], 1) ? 2 : 0, ',', '.')
            . ($bs_pesos > 0 ? ' = $ ' . number_format($bs_pesos, fmod($bs_pesos, 1) ? 2 : 0, ',', '.') : '') : '']);
        $o .= implode(';', array_map($celda, [
            date('d/m/Y', strtotime($r['fecha'] . ' 12:00:00')), $r['cliente'], $r['tipo_txt'], $r['nro'],
            // los dólares no se suman con los pesos: salen escritos "USD 500", y la columna se sigue pudiendo sumar
            $r['moneda'] === 'USD' ? 'USD ' . $num($r['monto']) : $num($r['monto']),
            $r['como'], implode(' · ', $nota),
        ])) . "\r\n";
    }
    if (function_exists('auth_registrar')) auth_registrar('reportes', ['que' => 'ingresos ' . $mes, 'filas' => count($filas)]);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="blackstones-ingresos-' . $mes . '.csv"');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo $o;
    exit;
}

// ---------- más abajo: los que entraron ese mes y los de otros meses que terminaron de pagar ----------
$entraron = []; $terminaron = [];
foreach ($contratos as $c) {
    $m = substr($c['fecha'], 0, 7);
    if ($m === $mes) $entraron[] = $c;
    elseif ($c['pagado'] && $c['termino'] !== '' && substr($c['termino'], 0, 7) === $mes) $terminaron[] = $c;
}
usort($entraron, function ($a, $b) { return strcmp($a['fecha'], $b['fecha']); });
usort($terminaron, function ($a, $b) { return strcmp($a['termino'], $b['termino']); });

krsort($meses);
bs_ok([
    'hoy' => $HOY, 'mes' => $mes, 'mes_txt' => $mes_txt($mes),
    'meses' => array_map(function ($m) use ($mes_txt) { return ['id' => $m, 'txt' => $mes_txt($m)]; }, array_slice(array_keys($meses), 0, 36)),
    'filas' => $filas, 'totales' => ['USD' => round($tot['USD'], 2), 'ARS' => round($tot['ARS'], 2)],
    'anotados' => $n_an, 'sin_anotar' => count($filas) - $n_an, 'sin_como' => $n_sin_como, 'cambiaron' => $n_cambio,
    'entraron' => $entraron, 'terminaron' => $terminaron, 'sin_fecha' => $sin_fecha, 'no_estan' => $no_estan,
]);
