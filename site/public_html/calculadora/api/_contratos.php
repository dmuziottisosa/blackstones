<?php
// ============================================================
// _contratos.php — Lo que comparten los endpoints de Relación-Contrato
// BlackStones Marmolería
// ============================================================
// Dónde viven los datos, las listas cerradas y los adjuntos.
// Lo usan contratos.php, contratos-adjunto.php y contratos-importar.php; y el cierre del mes (cierre-mes.php), que lee.
// (El tablero, el calendario y el hub NO incluyen este archivo:
//  Relación-Contrato se tiene que poder borrar entera sin que se caiga nada.)
// ============================================================

require_once __DIR__ . '/_config.php';
// El dólar oficial de cada día (10/12/2026): para el dólar del contrato, que es el del día de la seña
// (bs_contrato_dolar). Acá solo se consulta lo ya anotado; si el archivo no está, todo lo demás anda igual.
if (is_file(__DIR__ . '/_dolar.php')) require_once __DIR__ . '/_dolar.php';

define('BS_CONTRATOS_DIR',  BS_DATA_DIR . '/contratos');
define('BS_CONTRATOS_FILE', BS_CONTRATOS_DIR . '/contratos.json');
define('BS_CONTRATOS_LOCK', BS_CONTRATOS_DIR . '/.write.lock');
define('BS_CONTRATOS_MAX',  5000);
define('BS_CONTRATOS_ADJ_DIR', BS_CONTRATOS_DIR . '/adjuntos');
define('BS_CONTRATOS_ADJ_MAX_BYTES', 10 * 1024 * 1024);
// Papelera: un contrato borrado se puede recuperar durante estos días.
define('BS_CONTRATOS_PAPELERA_DIAS', 30);

// Quién vende y de dónde llega el cliente: listas cerradas (las dictó el dueño, 16/11/2026).
// Para sumar o sacar un nombre se toca solo acá; la página las recibe con el GET.
$BS_CONTRATO_VENDEDORES  = ['Laura', 'Sol', 'Diego', 'Jose', 'Lara', 'Dioge'];
// Procedencia: dos opciones (dueño, 20/11/2026: "ponemos 2 opciones: Alberdi, Publicidad/Página").
$BS_CONTRATO_PROCEDENCIAS = ['Alberdi', 'Publicidad/Página'];
// Las cinco que hubo hasta el 20/11/2026 y a cuál de las dos pasa cada una. Lo eligió el dueño ese día:
// "Alberdi viejo" es Alberdi, y todo lo que decía "Publicación" (también "Publicación/Alberdi": de dónde
// llegó el cliente, no dónde se lo atendió) es Publicidad/Página.
// No se reescribe ningún contrato: el valor viejo se traduce al leerlo (bs_contrato_procedencia) y queda
// guardado con el nombre nuevo la próxima vez que ese contrato se guarde.
$BS_CONTRATO_PROCEDENCIAS_ANTES = [
    'Alberdi viejo'        => 'Alberdi',
    'Publicación'          => 'Publicidad/Página',
    'Publicación/WhatsApp' => 'Publicidad/Página',
    'Publicación/Alberdi'  => 'Publicidad/Página',
];
/** La procedencia como se llama hoy: una de las cinco de antes pasa a su opción nueva; lo demás queda igual. */
function bs_contrato_procedencia($v) {
    global $BS_CONTRATO_PROCEDENCIAS_ANTES;
    $v = trim((string)$v);
    return isset($BS_CONTRATO_PROCEDENCIAS_ANTES[$v]) ? $BS_CONTRATO_PROCEDENCIAS_ANTES[$v] : $v;
}
// Cómo entró un cobro: lista cerrada, como las de arriba. Lo que no figura queda vacío (la página lo muestra como
// "Cobro"). "punto_venta" es el posnet (dueño, 8/12/2026: "en nuevo pago, en el cómo, debemos agregar la opción punto
// de venta"). Para sumar un medio se toca acá y en MEDIO, en relacion-contrato.php, que es donde está su nombre.
define('BS_CONTRATO_MEDIOS', ['efectivo', 'transferencia', 'punto_venta']);
/** El medio de un cobro, si es uno de la lista; si no, vacío. */
function bs_contrato_medio($v) {
    return in_array($v, BS_CONTRATO_MEDIOS, true) ? $v : '';
}

// ¿Cuánto le falta cobrar a un contrato, en cada moneda? Es la misma cuenta que hace Relación-Contrato en la
// pantalla (repartir() y cuentas(), en relacion-contrato.php): cada cobro, en el orden en que se cargó, cubre
// primero lo que falta en su moneda; lo que sobra se descuenta del otro total con la cotización de ese cobro; y un
// cobro cargado para el otro total va a ese hasta cubrirlo, y lo que sobra vuelve a su moneda si ahí todavía se debe
// (15/12/2026). Sin cotización no se convierte nada.
// La pantalla sigue siendo la que muestra la plata. Esta copia existe para que el servidor pueda decir si un
// contrato está cobrado (el cierre de un mes se imprime cuando todo ese mes está pagado y archivado: dueño,
// 8/12/2026) sin mandar ni anotar ningún monto. SI SE TOCA UNA, SE TOCA LA OTRA: una prueba les pasa los mismos
// contratos a las dos y compara el resultado.
// Con $hasta se cuentan solo los primeros $hasta cobros (la seña es el primero): así se sabe cuánto faltaba después
// de cada uno, que es como el control de ingresos sabe con qué cobro un contrato terminó de pagarse.
function bs_contrato_falta($c, $hasta = null) {
    $tot = ['USD' => floatval($c['total_usd'] ?? 0), 'ARS' => floatval($c['total_ars'] ?? 0)];
    $falta = $tot;
    $cobros = array_merge(is_array($c['sena'] ?? null) ? [$c['sena']] : [], array_values((array)($c['pagos'] ?? [])));
    foreach ($cobros as $i => $x) {
        if ($hasta !== null && $i >= $hasta) break;
        if (!is_array($x)) continue;
        $m = ($x['moneda'] ?? '') === 'USD' ? 'USD' : 'ARS'; $o = $m === 'USD' ? 'ARS' : 'USD';
        $monto = floatval($x['monto'] ?? 0); $cot = floatval($x['cotizacion'] ?? 0); if (!($cot > 0)) $cot = 0;
        $a_otra = function ($n, $mon) use ($cot) { return $mon === 'USD' ? $n * $cot : $n / $cot; };
        $aplica = (string)($x['aplica'] ?? '');
        if ($aplica !== '' && $aplica !== $m && $cot) {
            // Cargado para el otro total: hasta lo que falta ahí. Si pasa de eso y en su moneda todavía se debe, lo que
            // sobra vuelve a su moneda (15/12/2026; hasta ese día quedaba a favor). Igual que repartir() en la página.
            $todo = $a_otra($monto, $m); $cabe = max($falta[$o], 0);
            if ($todo - $cabe > 0.004 && $falta[$m] > 0.004) { $falta[$o] -= $cabe; $falta[$m] -= $monto - $a_otra($cabe, $o); }
            else $falta[$o] -= $todo;
            continue;
        }
        $pasa = 0.0;
        $sobra = $monto - max($falta[$m], 0);
        if ($tot[$o] > 0 && $sobra > 0.004 && $falta[$o] > 0.004 && $cot) {
            $conv = $a_otra($sobra, $m);
            if ($conv <= $falta[$o]) { $en = $conv; $pasa = $sobra; } else { $en = $falta[$o]; $pasa = $a_otra($en, $o); }
            $falta[$o] -= $en;
        }
        $falta[$m] -= $monto - $pasa;
    }
    return ['USD' => round($falta['USD'], 2), 'ARS' => round($falta['ARS'], 2)];
}
/** ¿Está cobrado entero? Tiene que tener un total, y no faltarle nada en ninguna de las dos monedas. */
function bs_contrato_cobrado($c) {
    if (!(floatval($c['total_usd'] ?? 0) > 0) && !(floatval($c['total_ars'] ?? 0) > 0)) return false;
    $f = bs_contrato_falta($c);
    return $f['USD'] <= 0.004 && $f['ARS'] <= 0.004;
}

// LOS COBROS DE UN CONTRATO, UNO POR UNO (dueño, 9/12/2026: el control de ingresos por mes, en Control). La seña y
// cada pago, en el orden en que se cargaron, que es el orden de la cuenta de arriba. De cada uno: qué es, cuándo,
// cuánto, cómo se pagó y si con ese cobro el contrato quedó pagado entero ('cierra': el primero que lo deja en cero).
// El 'id' de la seña es "sena"; el de un pago, el suyo.
function bs_contrato_cobros($c) {
    $l = [];
    if (is_array($c['sena'] ?? null)) $l[] = ['sena', $c['sena']];
    foreach (array_values((array)($c['pagos'] ?? [])) as $p) $l[] = [is_array($p) ? (string)($p['id'] ?? '') : '', $p];
    $con_total = floatval($c['total_usd'] ?? 0) > 0 || floatval($c['total_ars'] ?? 0) > 0;
    $out = []; $cerrado = false;
    foreach ($l as $i => $r) {
        $x = $r[1];
        if (!is_array($x) || !(floatval($x['monto'] ?? 0) > 0)) continue;
        $f = bs_contrato_falta($c, $i + 1);
        $paga = $con_total && $f['USD'] <= 0.004 && $f['ARS'] <= 0.004;
        $out[] = [
            'id' => $r[0], 'sena' => $r[0] === 'sena',
            'fecha' => substr((string)($x['fecha'] ?? ''), 0, 10),
            'monto' => round(floatval($x['monto']), 2), 'moneda' => (($x['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS',
            'medio' => bs_contrato_medio((string)($x['medio'] ?? '')), 'nota' => trim((string)($x['nota'] ?? '')),
            'cotizacion' => round(floatval($x['cotizacion'] ?? 0), 2),
            'cierra' => $paga && !$cerrado,
        ];
        if ($paga) $cerrado = true;
    }
    return $out;
}

// EL DÓLAR DEL DÍA DE LA SEÑA ES EL CAMBIO CON EL QUE SE PESIFICA EL TOTAL DE UN CONTRATO EN DÓLARES (dueño,
// 9/12/2026: "el día que se seña, y el cambio del día USD, es el cambio con el cual se pesifica el total del contrato
// si este es un USD. Armalo pero dejalo por ahora como lógica backend, hasta que te diga qué hacer con ello").
// ES SOLO LA CUENTA: no se muestra en ninguna pantalla, no sale en ninguna lista y no cambia ningún saldo.
//   - El cambio es la cotización de la seña, la que se le puso al cargarla ("Dólar del día" o a mano). Si la seña no
//     tiene cotización, vale el dólar del día que el servidor anotó solo al guardarla (sena.dolar_dia: contratos.php).
//   - Devuelve: 'total' (el total del contrato en pesos, o null si no se puede saber), 'cotizacion' (el cambio usado,
//     o 0), 'de' ('cotizacion' | 'dolar_dia' | ''), 'dia' (el día de la seña) y 'falta' ('' | 'sena' | 'cotizacion').
//   - Un contrato sin dólares no tiene nada que pesificar: su total en pesos es el que es.
function bs_contrato_pesificado($c) {
    $usd = round(floatval($c['total_usd'] ?? 0), 2); $ars = round(floatval($c['total_ars'] ?? 0), 2);
    if (!($usd > 0)) return ['total' => $ars, 'cotizacion' => 0, 'de' => '', 'dia' => '', 'falta' => ''];
    $s = (is_array($c['sena'] ?? null) && floatval($c['sena']['monto'] ?? 0) > 0) ? $c['sena'] : null;
    if (!$s) return ['total' => null, 'cotizacion' => 0, 'de' => '', 'dia' => '', 'falta' => 'sena'];
    $dia = substr((string)($s['fecha'] ?? ''), 0, 10);
    foreach (['cotizacion', 'dolar_dia'] as $k) {
        $v = round(floatval($s[$k] ?? 0), 2);
        if ($v >= 1 && $v <= 1000000) return ['total' => round($ars + $usd * $v, 2), 'cotizacion' => $v, 'de' => $k, 'dia' => $dia, 'falta' => ''];
    }
    return ['total' => null, 'cotizacion' => 0, 'de' => '', 'dia' => $dia, 'falta' => 'cotizacion'];
}

/**
 * EL DÓLAR DEL CONTRATO (dueño, 10/12/2026). "Cuando se registra un pago de no tipo seña, acá podríamos pensar que la
 * fecha de ese pago toma el dólar de la fecha del pago. Pero no: todo toma el dólar de la fecha de la seña. En
 * contrato donde aplica, por supuesto." Y después: "ya no se pide cotización del dólar para ese pago, sino que ya el
 * dólar que se guardó cuando se puso la seña y su fecha, ese es el dólar de cotización del contrato."
 * Un contrato con seña tiene un solo dólar, en este orden:
 *   1. la cotización que la seña tiene anotada;
 *   2. si no tiene (una seña en pesos no la necesita), el dólar que el servidor anotó el día de la seña (dolar_dia);
 *   3. si tampoco, el oficial venta que el sistema tiene anotado de ese día (_dolar.php). Acá no se sale a buscarlo.
 * Devuelve 0 cuando no se sabe (sin seña, o de su día no hay dato): ahí la cotización de un pago se escribe a mano.
 * Con ese dólar se convierte un pago que entra en una moneda y se descuenta de la otra (contratos.php, "pago"), y
 * con ese dólar Control dice los pesos de un cobro en dólares (ingresos.php). Es el mismo dólar con el que
 * bs_contrato_pesificado() pasa a pesos el total; el total pesificado sigue sin mostrarse en ninguna pantalla.
 */
function bs_contrato_dolar($c) {
    $s = is_array($c) ? ($c['sena'] ?? null) : null;
    if (!is_array($s) || !(floatval($s['monto'] ?? 0) > 0)) return 0.0;
    foreach (['cotizacion', 'dolar_dia'] as $k) {
        $v = round(floatval($s[$k] ?? 0), 2);
        if ($v >= 1 && $v <= 1000000) return $v;
    }
    if (function_exists('bs_dolar_de')) {
        $d = bs_dolar_de(substr((string)($s['fecha'] ?? ''), 0, 10), false);
        if ($d) return round(floatval($d['venta']), 2);
    }
    return 0.0;
}

/**
 * Los pagos cargados "al dólar del contrato" (cot_contrato) siguen a ese dólar: si a la seña se le corrige la
 * cotización, esos pagos cambian con ella. Los que se cargaron antes del 10/12/2026 con su propia cotización no
 * llevan la marca y no se tocan: ningún contrato ya cargado cambia sus números solo. Devuelve si cambió alguno.
 */
function bs_contrato_pagos_al_dolar(&$c) {
    $dc = bs_contrato_dolar($c);
    if (!($dc > 0) || !is_array($c['pagos'] ?? null)) return false;
    $cambio = false;
    foreach ($c['pagos'] as $i => $p) {
        if (empty($p['cot_contrato']) || !(floatval($p['cotizacion'] ?? 0) > 0)) continue;
        if (abs(floatval($p['cotizacion']) - $dc) >= 0.005) { $c['pagos'][$i]['cotizacion'] = $dc; $cambio = true; }
    }
    return $cambio;
}

// El dólar oficial de hoy (venta): el mismo que usa la calculadora. Se lee de lo que dolar.php dejó guardado; acá no
// se sale a buscarlo. Si lo guardado no es de hoy, o no parece un valor, devuelve 0 y no se anota nada.
function bs_dolar_del_dia() {
    $f = dirname(__DIR__) . '/dolar_cache.json';
    if (!is_file($f) || date('Y-m-d', (int)@filemtime($f)) !== date('Y-m-d')) return 0.0;
    $d = json_decode((string)@file_get_contents($f), true);
    $v = is_array($d) ? round(floatval($d['venta'] ?? 0), 2) : 0.0;
    return ($v >= 1 && $v <= 1000000) ? $v : 0.0;
}

// EL DÍA DE LA SEÑA ES EL QUE MARCA EL DÍA DEL CONTRATO (dueño, 9/12/2026). Un contrato con seña lleva la fecha de
// su seña; sin seña, la fecha es la que se le pone a mano. Esta función le pone al contrato la fecha de su seña y
// devuelve si la cambió. La llama contratos.php: al cargar un contrato, al editarlo si en ese guardado cambió la
// seña o la fecha del contrato, al cargar o cambiar la seña sola, y cuando la seña llega tildada desde el tablero.
// Un contrato ya guardado con las dos fechas distintas no se mueve solo: cambia cuando pasa por uno de esos caminos.
function bs_contrato_fecha_de_sena(&$c) {
    $s = $c['sena'] ?? null;
    if (!is_array($s) || !(floatval($s['monto'] ?? 0) > 0)) return false;
    $f = (string)($s['fecha'] ?? '');
    if (!bs_contrato_fecha_ok($f) || (string)($c['fecha'] ?? '') === $f) return false;
    $c['fecha'] = $f;
    return true;
}

function bs_contratos_leer() {
    $d = bs_read_json(BS_CONTRATOS_FILE);
    if (!is_array($d) || !isset($d['contratos']) || !is_array($d['contratos'])) $d = ['version' => 1, 'contratos' => []];
    return $d;
}

function bs_contrato_id_ok($id) {
    return is_string($id) && preg_match('/^c[0-9a-f]{6,40}$/', $id) === 1;
}

/** El presupuesto adjunto (PDF o Excel) de un contrato: ['ext','nombre','bytes','at'] o null. */
function bs_contrato_archivo($c) {
    $a = $c['archivo'] ?? null;
    if (!is_array($a) || !in_array($a['ext'] ?? '', ['pdf', 'xlsx', 'xls'], true)) return null;
    return ['ext' => $a['ext'], 'nombre' => (string)($a['nombre'] ?? ''), 'bytes' => intval($a['bytes'] ?? 0), 'at' => (string)($a['at'] ?? '')];
}

/** Ruta en disco del adjunto. El nombre lo pone el servidor; el del usuario no se usa en el disco. */
function bs_contrato_adj_path($id, $ext) {
    return BS_CONTRATOS_ADJ_DIR . '/' . $id . '/presupuesto.' . $ext;
}

/** Borra el adjunto de un contrato (todas las extensiones posibles) y su carpeta. */
function bs_contrato_adj_borrar($id) {
    if (!bs_contrato_id_ok($id)) return;
    $dir = BS_CONTRATOS_ADJ_DIR . '/' . $id;
    if (!is_dir($dir)) return;
    // no se destruye: queda en copias/borrados/ mientras una copia lo pueda necesitar (ver _copias.php)
    foreach (['pdf', 'xlsx', 'xls'] as $e) { function_exists('bs_copia_borrar') ? bs_copia_borrar($dir . '/presupuesto.' . $e) : @unlink($dir . '/presupuesto.' . $e); }
    @rmdir($dir);
}

function bs_contrato_fecha_ok($f) {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string)$f, $m)) return false;
    return checkdate(intval($m[2]), intval($m[3]), intval($m[1]));
}

// Teléfono: valen "+54 9 11 5555-1234" (como se copia de WhatsApp) y "1155551234".
// Son el mismo número; se guarda "11 5555-1234". Lo que no se reconoce queda como vino.
function bs_contrato_tel($txt) {
    $d = preg_replace('/\D/', '', (string)$txt);
    if (strlen($d) === 13 && strpos($d, '549') === 0) $d = substr($d, 3);
    elseif (strlen($d) === 12 && strpos($d, '54') === 0) $d = substr($d, 2);
    elseif (strlen($d) === 11 && $d[0] === '0') $d = substr($d, 1);
    if (strlen($d) === 12 && strpos($d, '1115') === 0) $d = '11' . substr($d, 4);
    if (strlen($d) === 10) {
        return strpos($d, '11') === 0
            ? '11 ' . substr($d, 2, 4) . '-' . substr($d, 6)
            : substr($d, 0, 3) . ' ' . substr($d, 3, 3) . '-' . substr($d, 6);
    }
    return trim(preg_replace('/\s+/', ' ', preg_replace('/[^\d+()\-\s]/u', '', (string)$txt)));
}
