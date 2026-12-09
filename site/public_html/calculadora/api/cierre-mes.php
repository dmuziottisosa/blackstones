<?php
// ============================================================
// cierre-mes.php — El cierre del mes: bajar TODO en un archivo, o mandarlo a imprimir
// ============================================================
// Idea del dueño (18/11/2026): al final de cada mes se baja todo y se guarda dos veces, una copia
// en físico y otra en digital. El cierre de un mes se baja desde su ÚLTIMO DÍA (28, 29, 30 o 31) y
// trae una foto del sistema tal como está en el momento en que se baja.
//
// EL CIERRE NO SE PIERDE SI ESE DÍA NO SE BAJÓ (dueño, 8/12/2026: "ya rectifiqué noviembre, pero no me dio
// chance de descargar para imprimir todo; ¿qué hago?"). Hasta ese día el botón funcionaba solo el último día
// del mes. Ahora: el último día del mes se baja el cierre de ese mes; cualquier otro día, el del mes pasado,
// las veces que haga falta (un mes se termina de corregir cuando ya empezó el siguiente). Sale con el nombre
// del mes que cierra y con el sistema como está el día en que se baja.
// Cuándo se bajó cada cierre lo dice el registro, que es donde este archivo lo deja anotado.
//
// IMPRIMIR EL CIERRE DE UN MES, PARA LA CARPETA FÍSICA (dueño, 8/12/2026: "debería haber un segundo botón:
// imprimir cierre noviembre. Cada hoja es un cliente/obra. Todas esas hojas impresas luego deben guardarse en la
// carpeta física de noviembre"; "en la hoja por cliente no olvides los planos o imágenes adjuntas"; y, corrigiendo:
// "un mes debería poder imprimirse el cierre, para guardado de carpeta física, cuando todo ese mes esté pagado y
// archivado"). No es la foto del sistema que baja el ZIP: es EL MES DE LOS CONTRATOS. Con ?imprimir=AAAA-MM devuelve
// una hoja por cada contrato con fecha de ese mes, con su obra, su historial, sus planos y sus fotos, lista para
// imprimir desde el navegador. Solo si el mes está completo: todos sus contratos cobrados (bs_contrato_cobrado) y
// con su obra archivada. Si no, lo rechaza, y la consulta dice cuáles faltan y por qué.
// Cada obra entra en UNA hoja: si no entra, se achican sus fotos y después la letra (lo hace la misma página, antes
// de imprimir). Son las mismas hojas que van en el ZIP (para-imprimir.html); cambia de dónde salen las fotos.
//
// Solo administradores (permiso "reportes"). La pantalla es /presupuestos/reportes.php.
//   GET                 → { ok, hoy, cierre, habilitado, atrasado, bajado, desde, mes, mes_hoy, fichas,
//                           archivadas_mes, contratos, presupuestos, planos, entregas, bachas,
//                           mb:{base,planos,entregas,bachas} }
//                         mes: el mes que se cierra · atrasado: es el del mes pasado (hoy no es el último día)
//                         bajado: cuándo se bajó ese cierre por última vez ("AAAA-MM-DD HH:MM:SS", o "")
//                         desde: el día del cierre anterior · cierre: el último día de este mes
//                         habilitado: siempre true (queda para la pantalla de antes del 8/12/2026)
//                         meses: los meses con contratos, para imprimir su cierre:
//                           [{ id:"2026-11", txt, contratos, listos, impreso, faltan:[{ id, nombre, nro, que }] }]
//                           listos: cuántos están pagados y archivados · impreso: cuándo se mandó a imprimir
//                           faltan: los que no (sin montos: solo dice si falta cobrar y en qué etapa está la obra)
//   GET ?bajar=1&planos=1&entregas=1&bachas=0           → el ZIP
//   GET ?imprimir=2026-11&planos=1&entregas=1&bachas=0  → las hojas de ese mes para imprimir (una página HTML);
//                                                         409 si a ese mes le falta alguno
//
// Qué trae el ZIP:
//   LEEME.txt                  qué es y cómo se usa
//   para-imprimir.html         una hoja por obra, con sus datos, su contrato, su historial y sus fotos
//   fichas.csv                 todas las obras (se abre en Excel)
//   contratos.csv              todos los contratos, de todos los meses
//   fichas/<N° Nombre>/        la carpeta del cliente: su ficha (ficha.html), el presupuesto adjunto del
//                              contrato y, si se tildan, planos, fotos de entrega y fotos de bacha
//   datos/                     los archivos del sistema tal cual, para poder reconstruirlo
//
// Qué obras entran: las que están vivas en el tablero y las que se archivaron DESDE EL CIERRE ANTERIOR
// (la primera vez que se bajó el cierre del último mes que se bajó antes de este). Así una obra archivada
// sale siempre en el primer cierre que se baja después de archivarla: ninguna se queda afuera si un cierre se
// baja tarde o no se baja. Volver a bajar el mismo cierre no corre esa fecha: trae lo mismo y lo que se haya
// archivado después, que sale también en el cierre siguiente (mejor dos veces que ninguna).
// Si nunca se bajó un cierre, van todas las archivadas.
// (Eso vale para el ZIP. El cierre impreso de un mes trae otra cosa: los contratos de ese mes. Ver arriba.)
// (Hasta el 8/12/2026 entraban "las archivadas en el mes": la que se archivaba el último día después de bajar
// el cierre, o en un mes cuyo cierre no se bajó, no salía en ninguno.)
// No trae el archivo de usuarios: tiene las contraseñas, y este ZIP se guarda fuera del sistema.
// ============================================================

require_once __DIR__ . '/_config.php';
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_tablero.php';
require_once __DIR__ . '/_contratos.php';

bs_require_permiso('reportes');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') bs_error('Solo GET', 405);
date_default_timezone_set('America/Argentina/Buenos_Aires'); // el último día del mes es el de acá

// La fecha de hoy. En el servidor de pruebas (nunca en producción) se puede simular.
function bs_cierre_hoy() {
    if (php_sapi_name() === 'cli-server' && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)getenv('BS_FECHA_PRUEBA'))) return getenv('BS_FECHA_PRUEBA');
    return date('Y-m-d');
}
// Cuándo se hizo cada copia del cierre de cada mes. 'zip': se bajó el archivo · 'imp': se mandó a imprimir.
//   ['2026-11' => ['zip' => ['primera' => '2026-11-30 18:02:11', 'ultima' => '2026-12-08 10:22:31'], 'imp' => [...]], ...]
// Sale del registro: al bajar un cierre queda anotado "que=cierre_del_mes_AAAA-MM" y al mandarlo a imprimir,
// "que=imprimir_cierre_AAAA-MM", con su hora de Argentina.
// Se leen solo los registros de los últimos 14 meses: una obra archivada dura un año, así que un cierre más
// viejo ya no cambia qué entra, y la consulta no se hace más lenta con los años.
function bs_cierre_bajados($hoy) {
    $out = [];
    $tope = date('Y-m', strtotime(substr($hoy, 0, 7) . '-01 -14 months'));
    foreach (@glob(dirname(auth_usuarios_archivo()) . '/registro-*.log') ?: [] as $f) {
        if (!preg_match('/registro-(\d{4}-\d{2})\.log$/', $f, $n) || strcmp($n[1], $tope) < 0) continue;
        $txt = (string)@file_get_contents($f);
        if (strpos($txt, "\tcierre-mes.php\t") === false) continue;
        // fecha y hora · quién · archivo · permiso · datos
        if (!preg_match_all('/^(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\t[^\t\n]*\tcierre-mes\.php\t[^\t\n]*\t[^\t\n]*que=(cierre_del_mes|imprimir_cierre)_(\d{4}-\d{2})/m', $txt, $mm, PREG_SET_ORDER)) continue;
        foreach ($mm as $m) {
            $tipo = $m[2] === 'imprimir_cierre' ? 'imp' : 'zip';
            if (!isset($out[$m[3]][$tipo])) $out[$m[3]][$tipo] = ['primera' => $m[1], 'ultima' => $m[1]];
            if (strcmp($m[1], $out[$m[3]][$tipo]['primera']) < 0) $out[$m[3]][$tipo]['primera'] = $m[1];
            if (strcmp($m[1], $out[$m[3]][$tipo]['ultima']) > 0) $out[$m[3]][$tipo]['ultima'] = $m[1];
        }
    }
    return $out;
}
$HOY = bs_cierre_hoy();
$CIERRE = date('Y-m-t', strtotime($HOY)); // último día de este mes
$MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
// Qué cierre toca hoy: el último día del mes, el de este mes; cualquier otro día, el del mes pasado.
$ATRASADO = $HOY !== $CIERRE;
$MES = $ATRASADO ? date('Y-m', strtotime(substr($HOY, 0, 7) . '-01 -1 day')) : substr($HOY, 0, 7);
$MES_TXT = $MESES[intval(substr($MES, 5, 2)) - 1] . ' de ' . substr($MES, 0, 4);
// ¿Se piden las hojas de un mes para imprimir? (y no el ZIP)
$MES_IMP = (string)($_GET['imprimir'] ?? '');
if ($MES_IMP !== '' && !(preg_match('/^(\d{4})-(\d{2})$/', $MES_IMP, $bs_mm) && intval($bs_mm[2]) >= 1 && intval($bs_mm[2]) <= 12)) bs_error('Mes inválido.', 400);
$IMPRIMIR = $MES_IMP !== '';
$bs_mes_txt = function ($m) use ($MESES) { return $MESES[intval(substr($m, 5, 2)) - 1] . ' de ' . substr($m, 0, 4); };
$BAJADOS = bs_cierre_bajados($HOY);
$BAJADO = (string)($BAJADOS[$MES]['zip']['ultima'] ?? ''); // la última vez que se bajó el cierre que toca hoy
// Desde cuándo se miran las archivadas en el ZIP: la PRIMERA vez que se bajó el cierre del último mes, anterior al
// que se cierra, que se bajó. (La primera y no la última: repetir una bajada no tiene que dejar afuera del cierre
// siguiente lo que se archivó entre una y otra.)
$DESDE = ''; $bs_mes_ant = '';
foreach ($BAJADOS as $bs_m => $bs_b) { if (isset($bs_b['zip']) && strcmp((string)$bs_m, $MES) < 0 && strcmp((string)$bs_m, $bs_mes_ant) > 0) { $bs_mes_ant = (string)$bs_m; $DESDE = $bs_b['zip']['primera']; } }
$DESDE_TS = $DESDE !== '' ? (int)strtotime($DESDE) : 0;

// ---------- juntar todo ----------
$tablero = bs_tablero_leer();
$contratos = bs_contratos_leer()['contratos'];
$contrato_de = []; // key de ficha → contrato
foreach ($contratos as $id => $c) {
    if (!empty($c['borrado'])) continue;
    $e = $c['enlace'] ?? null;
    if (is_array($e)) $contrato_de[$e['cliente_nro'] . '-' . intval($e['sub'] ?? 0)] = ['id' => (string)$id] + $c;
}
// Para imprimir un mes entran solo las obras de los contratos de ese mes.
$bs_solo = null;
if ($IMPRIMIR) {
    $bs_solo = [];
    foreach ($contrato_de as $bs_k => $bs_c) { if (substr((string)($bs_c['fecha'] ?? ''), 0, 7) === $MES_IMP) $bs_solo[$bs_k] = true; }
}
$estado_de = []; // key de ficha → ['a' => archivada (bool), 'etapa' => en qué etapa está, si está viva]
$dia = function ($iso) { return preg_match('/^(\d{4})-(\d{2})-(\d{2})/', (string)$iso, $m) ? "$m[3]/$m[2]/$m[1]" : ''; };
$plata = function ($n, $mon) { return $n > 0 ? ($mon === 'USD' ? 'USD ' : '$ ') . number_format($n, fmod($n, 1) ? 2 : 0, ',', '.') : ''; };
$carpeta = function ($s) {
    $s = strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n', 'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ñ' => 'N']);
    return trim(preg_replace('/\s+/', ' ', preg_replace('/[^A-Za-z0-9 ._-]/', ' ', $s))) ?: 'obra';
};

$fichas = [];
foreach (@scandir(BS_CLIENTES_DIR) ?: [] as $f) {
    if (!preg_match('/^(\d{4,})\.json$/', $f, $m)) continue;
    $cli_obj = bs_read_json(BS_CLIENTES_DIR . '/' . $f);
    if (!is_array($cli_obj)) continue;
    $nro = (string)($cli_obj['cliente_nro'] ?? $m[1]);
    $cli = (array)($cli_obj['cliente'] ?? []);
    foreach ((array)($cli_obj['cotizaciones'] ?? []) as $cot) {
        $estado = (string)($cot['estado'] ?? '');
        // el día en que se archivó, en hora de Argentina (lo guardado antes del 18/11/2026 está en UTC)
        $bs_ea = $estado === 'entregado' ? strtotime((string)($cot['entregado_at'] ?? '')) : false;
        $archivada = $bs_ea ? date('Y-m-d', $bs_ea) : '';
        $key = $nro . '-' . intval($cot['sub'] ?? 0);
        if ($estado === 'entregado' && !isset($tablero['obras'][$key])) continue;   // un entregado histórico, sin ficha
        if ($estado !== 'aprobado' && $estado !== 'entregado') continue;            // un presupuesto que no es una obra
        $obra = array_merge(bs_tablero_obra_vacia(), (array)($tablero['obras'][$key] ?? []));
        $estado_de[$key] = ['a' => $estado === 'entregado', 'etapa' => (string)($GLOBALS['BS_ETAPAS'][$obra['etapa']]['titulo'] ?? $obra['etapa'])];
        if ($bs_solo !== null ? !isset($bs_solo[$key]) : !($estado === 'aprobado' || ($bs_ea && $bs_ea >= $DESDE_TS))) continue; // el ZIP: viva, o archivada desde el cierre anterior
        $manual = !empty($cot['manual']);
        $con = $contrato_de[$key] ?? null;
        $nro_ver = $manual ? (string)($obra['nro_contrato'] ?? '') : $key;
        list($historia, ) = bs_tablero_historia($obra);
        $sena = bs_tablero_sena($obra);
        $pagado = ['USD' => 0.0, 'ARS' => 0.0];
        if ($con) { foreach (array_merge(is_array($con['sena'] ?? null) ? [$con['sena']] : [], (array)($con['pagos'] ?? [])) as $p) { $mo = ($p['moneda'] ?? '') === 'USD' ? 'USD' : 'ARS'; $pagado[$mo] += floatval($p['monto'] ?? 0); } }
        $fichas[] = [
            'key' => $key, 'nro' => $nro_ver, 'manual' => $manual, 'archivada' => $archivada, 'retira' => bs_tablero_retira($obra),
            'nombre' => (string)($cli['nombre'] ?? ''), 'celular' => (string)($cli['celular'] ?? ''), 'direccion' => (string)($cli['direccion'] ?? ''),
            'material' => bs_tablero_material($cot)[0],
            'etapa' => $archivada !== '' ? 'Archivada' : (string)($GLOBALS['BS_ETAPAS'][$obra['etapa']]['titulo'] ?? $obra['etapa']),
            'etapa_id' => (string)$obra['etapa'], 'fecha' => (string)$obra['fecha'], 'hora' => (string)$obra['hora'],
            'medido' => (string)$obra['medido_at'], 'plazo' => (string)($obra['plazo'] ?? ''),
            'sena' => $sena ? $plata($sena['monto'], $sena['moneda']) : '',
            'bacha' => ['nuestra' => 'Nuestra', 'cliente' => 'Del cliente', 'no' => 'No lleva'][$obra['bacha']] ?? '', 'bacha_modelo' => (string)($obra['bacha_modelo'] ?? ''),
            'mide' => implode(', ', (array)($obra['medidor'] ?? [])), 'corta' => implode(', ', (array)($obra['cortador'] ?? [])),
            'fabrica' => implode(', ', (array)($obra['fabrica'] ?? [])), 'instala' => bs_tablero_retira($obra) ? '' : implode(', ', (array)($obra['equipo'] ?? [])), // la que se retira no lleva instaladores
            'nota' => (string)$obra['nota'], 'historia' => $historia, 'adjuntos' => bs_tablero_adjuntos($obra), 'contrato' => $con, 'pagado' => $pagado,
            'carpeta' => $carpeta(($nro_ver !== '' ? $nro_ver : 'Sin N') . ' ' . ((string)($cli['nombre'] ?? '') ?: 'Sin nombre')) . ' (' . $key . ')',
        ];
    }
}
usort($fichas, function ($a, $b) { return strnatcmp($a['carpeta'], $b['carpeta']); });

// ---------- el cierre impreso: los meses de contratos y qué le falta a cada uno ----------
// Un contrato está listo cuando está cobrado entero (bs_contrato_cobrado) y su obra está archivada. Un mes se
// imprime cuando están listos todos. De los que faltan se dice por qué, sin montos.
// Solo los meses de los últimos 14 (una archivada dura un año: más atrás ya no están sus obras ni sus fotos).
$bs_tope = date('Y-m', strtotime(substr($HOY, 0, 7) . '-01 -14 months'));
$MESES_C = [];
foreach ($contratos as $id => $c) {
    if (!empty($c['borrado'])) continue;
    $m = substr((string)($c['fecha'] ?? ''), 0, 7);
    if (!preg_match('/^\d{4}-\d{2}$/', $m) || strcmp($m, $bs_tope) < 0) continue;
    if (!isset($MESES_C[$m])) $MESES_C[$m] = ['id' => $m, 'txt' => $bs_mes_txt($m), 'contratos' => 0, 'listos' => 0, 'impreso' => (string)($BAJADOS[$m]['imp']['ultima'] ?? ''), 'faltan' => []];
    $MESES_C[$m]['contratos']++;
    $e = is_array($c['enlace'] ?? null) ? $c['enlace']['cliente_nro'] . '-' . intval($c['enlace']['sub'] ?? 0) : '';
    $est = $e !== '' ? ($estado_de[$e] ?? null) : null;
    $que = [];
    if (!bs_contrato_cobrado($c)) $que[] = (floatval($c['total_usd'] ?? 0) > 0 || floatval($c['total_ars'] ?? 0) > 0) ? 'falta cobrar' : 'no tiene el total';
    if ($e === '') $que[] = 'sin ficha en el tablero';
    elseif (!$est) $que[] = 'su ficha no existe en el tablero';
    elseif (!$est['a']) $que[] = 'en ' . $est['etapa'];
    if (!$que) { $MESES_C[$m]['listos']++; continue; }
    $MESES_C[$m]['faltan'][] = ['id' => (string)$id, 'nombre' => (string)($c['cliente'] ?? ''), 'nro' => (string)($c['nro'] ?? ''), 'que' => implode(' · ', $que), 'fecha' => (string)($c['fecha'] ?? '')];
}
krsort($MESES_C); // el más nuevo primero
foreach ($MESES_C as $m => $x) { usort($MESES_C[$m]['faltan'], function ($a, $b) { return strcmp($a['fecha'] . ' ' . $a['nombre'], $b['fecha'] . ' ' . $b['nombre']); }); }

if ($IMPRIMIR) {
    $bs_mi = $MESES_C[$MES_IMP] ?? null;
    if (!$bs_mi) bs_error('No hay contratos de ' . $bs_mes_txt($MES_IMP) . '.', 404);
    if ($bs_mi['listos'] < $bs_mi['contratos']) {
        $bs_f = $bs_mi['contratos'] - $bs_mi['listos'];
        bs_error('El cierre de ' . $bs_mi['txt'] . ' todavía no se puede imprimir: ' . ($bs_f === 1 ? 'falta 1 contrato' : 'faltan ' . $bs_f . ' contratos') . ' de ' . $bs_mi['contratos'] . '. Tienen que estar todos pagados y archivados.', 409);
    }
    // Las hojas, en el orden de la planilla del mes: por fecha del contrato y, el mismo día, por N°.
    usort($fichas, function ($a, $b) {
        $x = strcmp((string)($a['contrato']['fecha'] ?? ''), (string)($b['contrato']['fecha'] ?? ''));
        return $x !== 0 ? $x : strnatcmp($a['carpeta'], $b['carpeta']);
    });
}

// ---------- qué archivos van, por tipo ----------
$archivos = ['presupuesto' => [], 'plano' => [], 'entrega' => [], 'bacha' => []]; // tipo → [[ruta en el zip, ruta real, bytes]]
// y en cada ficha, 'archivos': [[tipo, ruta en el zip, ¿es una foto?, id del adjunto]] y 'links': [[qué es, dirección]]
foreach ($fichas as $i => $fi) {
    $n = ['plano' => 0, 'entrega' => 0, 'bacha' => 0];
    $fichas[$i]['archivos'] = []; $fichas[$i]['links'] = [];
    $a = $fi['contrato'] ? bs_contrato_archivo($fi['contrato']) : null;
    if ($a && is_file($p = bs_contrato_adj_path($fi['contrato']['id'], $a['ext']))) {
        $z = 'fichas/' . $fi['carpeta'] . '/presupuesto.' . $a['ext'];
        $archivos['presupuesto'][] = [$z, $p, filesize($p)]; $fichas[$i]['archivos'][] = ['presupuesto', $z, false];
    }
    foreach ($fi['adjuntos'] as $ad) {
        if ($ad['ext'] === 'link') { $fichas[$i]['links'][] = [(string)$GLOBALS['BS_TABLERO_ADJ_TIPOS'][$ad['tipo']], (string)$ad['url']]; continue; }
        $p = bs_tablero_adj_carpeta($fi['key']) . '/' . $ad['id'] . '.' . $ad['ext'];
        if (!is_file($p)) continue;
        $z = 'fichas/' . $fi['carpeta'] . '/' . $ad['tipo'] . '-' . (++$n[$ad['tipo']]) . '.' . $ad['ext'];
        $archivos[$ad['tipo']][] = [$z, $p, filesize($p)]; $fichas[$i]['archivos'][] = [$ad['tipo'], $z, $ad['ext'] !== 'pdf', (string)$ad['id']];
    }
}
// Los presupuestos adjuntos de los contratos que no tienen una ficha en este cierre (contrato suelto,
// o de una obra que ya salió en otro mes): también van, en su propia carpeta (barrido del 18/11/2026).
// Ese PDF es lo único que queda del presupuesto pasados los 180 días.
$bs_ya = [];
foreach ($fichas as $fi) { if ($fi['contrato']) $bs_ya[(string)$fi['contrato']['id']] = true; }
foreach ($contratos as $id => $c) {
    if (!empty($c['borrado']) || isset($bs_ya[(string)$id])) continue;
    $a = bs_contrato_archivo($c);
    if (!$a || !is_file($p = bs_contrato_adj_path((string)$id, $a['ext']))) continue;
    $z = 'contratos-sin-ficha/' . $carpeta((trim((string)($c['nro'] ?? '')) ?: 'Sin N') . ' ' . (trim((string)($c['cliente'] ?? '')) ?: 'Sin nombre')) . ' (' . preg_replace('/[^A-Za-z0-9_-]/', '', (string)$id) . ')/presupuesto.' . $a['ext'];
    $archivos['presupuesto'][] = [$z, $p, filesize($p)];
}
$mb = function ($l) { return round(array_sum(array_column($l, 2)) / 1048576, 1); };
$vivas = count(array_filter($fichas, function ($f) { return $f['archivada'] === ''; }));
$n_contratos = count(array_filter($contratos, function ($c) { return empty($c['borrado']); }));

if (empty($_GET['bajar']) && !$IMPRIMIR) {
    bs_ok(['hoy' => $HOY, 'cierre' => $CIERRE, 'habilitado' => true, 'atrasado' => $ATRASADO, 'mes' => $MES_TXT,
        'mes_hoy' => $MESES[intval(substr($HOY, 5, 2)) - 1] . ' de ' . substr($HOY, 0, 4),
        'bajado' => $BAJADO, 'desde' => substr($DESDE, 0, 10), 'mes_id' => $MES,
        'meses' => array_values(array_map(function ($x) { $x['faltan'] = array_map(function ($f) { unset($f['fecha']); return $f; }, $x['faltan']); return $x; }, $MESES_C)),
        'fichas' => $vivas, 'archivadas_mes' => count($fichas) - $vivas, 'contratos' => $n_contratos,
        'presupuestos' => count($archivos['presupuesto']), 'planos' => count($archivos['plano']), 'entregas' => count($archivos['entrega']), 'bachas' => count($archivos['bacha']),
        'mb' => ['base' => $mb($archivos['presupuesto']), 'planos' => $mb($archivos['plano']), 'entregas' => $mb($archivos['entrega']), 'bachas' => $mb($archivos['bacha'])]]);
}

if (!$IMPRIMIR && !class_exists('ZipArchive')) bs_error('El servidor no puede armar el archivo (falta ZipArchive).', 500);
$quiero = ['presupuesto' => true, 'plano' => !empty($_GET['planos']), 'entrega' => !empty($_GET['entregas']), 'bacha' => !empty($_GET['bachas'])];

// ---------- los textos ----------
$celda = function ($v) { $t = trim(preg_replace('/\r?\n/', ' ', (string)$v)); if (preg_match('/^[=+\-@]/', $t)) $t = "'" . $t; return preg_match('/[";]/', $t) ? '"' . str_replace('"', '""', $t) . '"' : $t; };
$csv = function ($cab, $filas) use ($celda) { $o = "\xEF\xBB\xBF" . implode(';', array_map($celda, $cab)) . "\r\n"; foreach ($filas as $f) $o .= implode(';', array_map($celda, $f)) . "\r\n"; return $o; };
$num = function ($n) { return abs($n) > 0.004 ? str_replace('.', ',', (string)round($n, 2)) : ''; };
$turno = function ($fi) use ($dia) { return $fi['fecha'] !== '' ? $dia($fi['fecha']) . ($fi['hora'] !== '' ? ' ' . $fi['hora'] : '') : ''; };

$f_csv = $csv(['N°', 'Nombre y apellido', 'Teléfono', 'Dirección', 'Material', 'Etapa', 'Archivada el', 'Turno', 'Medido el', 'Seña (tablero)', 'Bacha', 'Modelo de bacha', 'Mide', 'Corta', 'Fabrica', 'Instala', 'Nota', 'N° de contrato', 'Total USD', 'Total $', 'Cobrado USD', 'Cobrado $', 'Presupuesto adjunto', 'Planos', 'Fotos de entrega', 'Fotos de bacha', 'Carpeta', 'Ficha (número interno)'],
    array_map(function ($fi) use ($dia, $turno, $num) {
        $c = $fi['contrato']; $cu = function ($t) use ($fi) { return count(array_filter($fi['archivos'], function ($a) use ($t) { return $a[0] === $t; })) ?: ''; };
        return [$fi['nro'], $fi['nombre'], $fi['celular'], $fi['direccion'], $fi['material'], $fi['etapa'], $dia($fi['archivada']), $turno($fi), $dia($fi['medido']), $fi['sena'], $fi['bacha'], $fi['bacha_modelo'], $fi['mide'], $fi['corta'], $fi['fabrica'], $fi['instala'], $fi['nota'],
            $c ? (string)($c['nro'] ?? '') : '', $c ? $num(floatval($c['total_usd'] ?? 0)) : '', $c ? $num(floatval($c['total_ars'] ?? 0)) : '', $num($fi['pagado']['USD']), $num($fi['pagado']['ARS']), $cu('presupuesto') ? 'SI' : 'NO', $cu('plano'), $cu('entrega'), $cu('bacha'), 'fichas/' . $fi['carpeta'], $fi['key']];
    }, $fichas));

$c_filas = [];
foreach ($contratos as $id => $c) {
    if (!empty($c['borrado'])) continue;
    $pg = ['USD' => 0.0, 'ARS' => 0.0]; $det = [];
    foreach (array_merge(is_array($c['sena'] ?? null) ? [['s' => 1] + $c['sena']] : [], (array)($c['pagos'] ?? [])) as $p) { $mo = ($p['moneda'] ?? '') === 'USD' ? 'USD' : 'ARS'; $pg[$mo] += floatval($p['monto'] ?? 0); $det[] = (isset($p['s']) ? 'Seña ' : 'Pago ') . $dia($p['fecha'] ?? '') . ' ' . $plata(floatval($p['monto'] ?? 0), $mo) . (!empty($p['cotizacion']) ? ' (cotiz. ' . $p['cotizacion'] . ')' : ''); }
    $e = is_array($c['enlace'] ?? null) ? $c['enlace']['cliente_nro'] . '-' . intval($c['enlace']['sub'] ?? 0) : '';
    $c_filas[] = [$dia($c['fecha'] ?? ''), (string)($c['nro'] ?? ''), (string)($c['contrato_paralelo'] ?? ''), (string)($c['cliente'] ?? ''), (string)($c['telefono'] ?? ''), (string)($c['direccion'] ?? ''), (string)($c['vendedor'] ?? ''), (string)($c['procedencia'] ?? ''), (string)($c['material'] ?? ''), (string)($c['medidas'] ?? ''),
        $num(floatval($c['total_usd'] ?? 0)), $num(floatval($c['total_ars'] ?? 0)), $num($pg['USD']), $num($pg['ARS']), implode(' | ', $det), (string)($c['factura'] ?? ''), (string)($c['muebles'] ?? ''), (($c['retira'] ?? '') === 'si') ? 'SI' : '', bs_contrato_archivo($c) ? 'SI' : 'NO', $e, (string)($c['nota'] ?? '')];
}
usort($c_filas, function ($a, $b) { return strcmp(implode('', array_reverse(explode('/', $b[0]))), implode('', array_reverse(explode('/', $a[0])))); });
$c_csv = $csv(['Fecha', 'N° de contrato', 'Ctto paralelo', 'Nombre y apellido', 'Teléfono', 'Dirección', 'Vendedor', 'Procedencia', 'Material', 'Medidas', 'Total USD', 'Total $', 'Cobrado USD', 'Cobrado $', 'Seña y pagos', 'Factura', 'Muebles', 'Se retira', 'Presupuesto adjunto', 'Ficha enlazada (número interno)', 'Notas'], $c_filas);

// ---------- las hojas: una por obra ----------
// Cada obra tiene que entrar en UNA hoja (dueño, 8/12/2026: "cada hoja es un cliente/obra"). Por eso los datos van
// de a dos por renglón, el historial en renglones corridos, y las fotos se achican hasta que la hoja entra: eso lo
// hace el programa del final ($AJUSTE), en el navegador, antes de imprimir. La hoja mide 190 mm de ancho y se
// ajusta a 255 mm de alto: así entra en A4 y también en Carta, con 10 mm de margen.
$h = function ($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); };
$ESTILO = '@page{margin:10mm}*{box-sizing:border-box}html,body{margin:0;padding:0}'
    . 'body{font:12.5px/1.4 Arial,Helvetica,sans-serif;color:#111;background:#fff}'
    . 'h1{font-size:21px;margin:0 0 4px}h2{font-size:18px;margin:0 0 1px}'
    . 'h3{font-size:12px;margin:9px 0 4px;padding-bottom:1px;border-bottom:1px solid #111;text-transform:uppercase;letter-spacing:.04em}'
    . '.sub{color:#444;margin:0 0 7px}.dat+.sub{margin-top:7px}'
    . '.obra{width:190mm;margin:9mm auto;outline:1px solid #ccc;outline-offset:5mm;page-break-after:always;break-after:page}'
    . 'div.obra:last-of-type{page-break-after:auto;break-after:auto}'
    . '.cab{display:flex;justify-content:space-between;gap:10px;margin:0 0 7px;padding-bottom:3px;border-bottom:1px solid #999;font-size:11px;color:#444}'
    . 'table{border-collapse:collapse;width:100%}th,td{border:1px solid #bbb;padding:2.5px 6px;text-align:left;vertical-align:top;overflow-wrap:anywhere}th{background:#f1f1f1;font-weight:bold}'
    . '.dat{table-layout:fixed}.lg{white-space:pre-line}.hist p{margin:0 0 3px}.arch{margin:0 0 4px;overflow-wrap:anywhere}'
    . '.fotos{font-size:0;line-height:0}.fotos img{display:inline-block;vertical-align:top;width:auto;height:auto;max-width:calc(50% - 2.2mm);max-height:var(--fh,95mm);margin:0 2mm 2mm 0;border:1px solid #999}.fotos img:only-child{max-width:100%}'
    . '.obra.apret{font-size:11px;line-height:1.3}.obra.apret th,.obra.apret td{padding:1.5px 5px}.obra.apret h3{margin-top:6px}'
    . '.barra{position:sticky;top:0;z-index:5;display:flex;gap:14px;align-items:center;justify-content:space-between;padding:11px 18px;background:#1a1816;color:#fff;font-size:15px}.barra span{color:#d8d2c6}'
    . '.barra button{font:inherit;font-weight:bold;padding:9px 22px;border:0;border-radius:6px;background:#fff;color:#111;cursor:pointer}'
    . '.aparte{width:190mm;max-width:100%;margin:6mm auto 0;padding:10px 14px;border:1px solid #d9b25c;border-radius:6px;background:#fbf1dc;font-size:13.5px}.aparte ul{margin:6px 0 0;padding-left:20px}.aparte li{margin:2px 0}.aparte a{color:#111;font-weight:bold}'
    . '@media print{.obra{margin:0 auto;outline:0}.barra,.aparte{display:none}a{color:#111;text-decoration:none}}';
// El ajuste: cuando terminaron de cargar las fotos, cada hoja que pasa de 255 mm achica sus fotos (de 95 mm a 40),
// después la letra, después las fotos otra vez (hasta 20 mm). Si ni así entra, sigue en otra hoja. En la página
// que se abre desde Control (data-auto) además avisa cómo va y abre sola la ventana de imprimir.
$AJUSTE = '<script>(function(){'
    . 'var auto=document.documentElement.getAttribute("data-auto")==="1",est=document.getElementById("est"),btn=document.getElementById("imp");'
    . 'var hojas=document.querySelectorAll(".obra:not(.indice)"),imgs=[].slice.call(document.images),total=imgs.length,faltan=total,rotas=0,listo=false;'
    . 'function ajustar(){'
    . 'var t=document.createElement("div");t.style.cssText="position:absolute;visibility:hidden;width:1px;height:255mm";document.body.appendChild(t);var tope=t.offsetHeight;document.body.removeChild(t);'
    . 'var mm=tope/255,max=Math.round(95*mm),med=Math.round(40*mm),min=Math.round(20*mm);'
    . '[].forEach.call(hojas,function(o){'
    . 'o.classList.remove("apret");o.style.removeProperty("--fh");'
    . 'if(o.offsetHeight<=tope)return;'
    . 'var hay=!!o.querySelector(".fotos img");'
    . 'function busca(lo,hi){o.style.setProperty("--fh",lo+"px");if(o.offsetHeight>tope)return false;while(hi-lo>3){var m=(lo+hi)>>1;o.style.setProperty("--fh",m+"px");if(o.offsetHeight<=tope)lo=m;else hi=m;}o.style.setProperty("--fh",lo+"px");return true;}'
    . 'if(hay&&busca(med,max))return;'
    . 'o.classList.add("apret");o.style.removeProperty("--fh");'
    . 'if(o.offsetHeight<=tope)return;'
    . 'if(hay&&(busca(med,max)||busca(min,med)))return;'
    . 'if(hay)o.style.setProperty("--fh",min+"px");'
    . '});}'
    . 'function decir(t){if(est)est.textContent=t;}'
    . 'function fin(){if(listo)return;listo=true;ajustar();'
    . 'decir(hojas.length+(hojas.length===1?" hoja lista":" hojas listas")+(rotas?" · "+rotas+(rotas===1?" foto no cargó":" fotos no cargaron"):"")+".");'
    . 'if(auto)setTimeout(function(){window.print();},350);}'
    . 'function una(img,mal){if(mal){rotas++;if(img.parentNode)img.parentNode.removeChild(img);}faltan--;if(faltan<=0)fin();else decir("Cargando las fotos: "+(total-faltan)+" de "+total+"…");}'
    . 'if(!faltan)fin();else imgs.forEach(function(img){if(img.complete)una(img,!img.naturalWidth);else{img.addEventListener("load",function(){una(img,false);});img.addEventListener("error",function(){una(img,true);});}});'
    . 'window.addEventListener("beforeprint",ajustar);'
    . 'if(btn)btn.addEventListener("click",function(){ajustar();window.print();});'
    . '})();</script>';
// Los datos de a dos por renglón: [rótulo, valor] o [rótulo, valor, true] si ocupa el renglón entero. Lo vacío no sale.
$tabla = function ($pares) use ($h) {
    $o = ''; $pend = null;
    $fila = function ($a, $b) use ($h) { return '<tr><th>' . $a[0] . '</th><td' . ($b ? '' : ' colspan="3"' . (!empty($a[2]) ? ' class="lg"' : '')) . '>' . $h(trim((string)$a[1])) . '</td>' . ($b ? '<th>' . $b[0] . '</th><td>' . $h($b[1]) . '</td>' : '') . '</tr>'; };
    foreach ($pares as $p) {
        if (trim((string)$p[1]) === '') continue;
        if (!empty($p[2])) { if ($pend) { $o .= $fila($pend, null); $pend = null; } $o .= $fila($p, null); continue; }
        if ($pend) { $o .= $fila($pend, $p); $pend = null; } else $pend = $p;
    }
    if ($pend) $o .= $fila($pend, null);
    return $o === '' ? '' : '<table class="dat"><colgroup><col style="width:27mm"><col><col style="width:27mm"><col></colgroup>' . $o . '</table>';
};
// La hoja de una obra. $modo dice de dónde salen las fotos y los links:
//   'raiz'    con la ruta entera desde la raíz del ZIP (para-imprimir.html)
//   'carpeta' como archivos de su misma carpeta (la ficha suelta que va adentro de cada carpeta)
//   'web'     del servidor, por tablero-adjunto.php (la página que se imprime desde Control); sin links
// $n y $de: "Hoja 3 de 80" (0 en la ficha suelta).
$TIT = $IMPRIMIR ? $bs_mes_txt($MES_IMP) : $MES_TXT; // de qué mes es el cierre que se está armando
$hoja = function ($fi, $modo, $n = 0, $de = 0) use ($h, $dia, $plata, $turno, $quiero, $tabla, $TIT) {
    $c = $fi['contrato'];
    $ruta = function ($a) use ($modo, $fi) {
        if ($modo === 'web') { $g = strrpos($fi['key'], '-'); return '/calculadora/api/tablero-adjunto.php?nro=' . rawurlencode(substr($fi['key'], 0, $g)) . '&sub=' . rawurlencode(substr($fi['key'], $g + 1)) . '&id=' . rawurlencode((string)($a[3] ?? '')); }
        return $modo === 'carpeta' ? basename($a[1]) : $a[1];
    };
    $o = '<div class="obra"><p class="cab"><span>BlackStones · Cierre de ' . $h($TIT) . '</span>' . ($n ? '<span>Hoja ' . intval($n) . ' de ' . intval($de) . '</span>' : '') . '</p>'
        . '<h2>' . $h(($fi['nro'] ?: 'Sin N°') . ' · ' . ($fi['nombre'] ?: 'Sin nombre')) . '</h2>'
        . '<p class="sub">' . $h($fi['etapa'] . ($fi['archivada'] ? ' el ' . $dia($fi['archivada']) : '') . (!empty($fi['retira']) ? ' · Retira' : '')) . ' · ficha ' . $h($fi['key']) . '</p>'
        . $tabla([['Teléfono', $fi['celular']], ['Material', $fi['material']], ['Dirección', $fi['direccion'], true], ['Turno', $turno($fi)], ['Medido el', $dia($fi['medido'])],
            ['Seña (tablero)', $fi['sena']], ['Bacha', trim($fi['bacha'] . ' ' . $fi['bacha_modelo'])], ['Mide', $fi['mide']], ['Corta', $fi['corta']], ['Fabrica', $fi['fabrica']], ['Instala', $fi['instala']], ['Nota', $fi['nota'], true]]);
    if ($c) {
        $o .= '<h3>Contrato</h3>' . $tabla([['N° de contrato', (string)($c['nro'] ?? '')], ['Fecha', $dia($c['fecha'] ?? '')], ['Ctto paralelo', (string)($c['contrato_paralelo'] ?? '')],
            ['Total', trim($plata(floatval($c['total_usd'] ?? 0), 'USD') . ' ' . $plata(floatval($c['total_ars'] ?? 0), 'ARS'))], ['Cobrado', trim($plata($fi['pagado']['USD'], 'USD') . ' ' . $plata($fi['pagado']['ARS'], 'ARS'))],
            ['Medidas', (string)($c['medidas'] ?? ''), true], ['Notas', (string)($c['nota'] ?? ''), true]]);
    } else $o .= '<p class="sub">Sin contrato enlazado.</p>';
    if ($fi['historia']) {
        $o .= '<h3>Historial</h3><div class="hist">';
        foreach ($fi['historia'] as $et) {
            $its = [];
            foreach ($et['items'] as $it) $its[] = $h($it['txt']) . ($it['fecha'] ? ' (' . substr($dia($it['fecha']), 0, 5) . ')' : '');
            $o .= '<p><b>' . $h($et['etapa']) . '</b>' . ($et['salio'] ? ' · salió el ' . $dia($et['salio']) : '') . ($its ? '<br>' . implode(', ', $its) : '') . '</p>';
        }
        $o .= '</div>';
    }
    $van = array_values(array_filter($fi['archivos'], function ($a) use ($quiero) { return !empty($quiero[$a[0]]); }));
    if ($van || $fi['links']) {
        // En la página que se imprime no hay links; y lo que no es una foto (un plano en PDF) dice que va aparte.
        $o .= '<h3>Archivos</h3><p class="arch">' . implode(' · ', array_map(function ($a) use ($h, $ruta, $modo) { return $modo === 'web' ? $h(basename($a[1])) . (!$a[2] && $a[0] !== 'presupuesto' ? ' (se imprime aparte)' : '') : '<a href="' . $h($ruta($a)) . '">' . $h(basename($a[1])) . '</a>'; }, $van))
            . ($fi['links'] ? ($van ? '<br>' : '') . $h(implode(' · ', array_map(function ($l) { return $l[0] . ': ' . $l[1]; }, $fi['links']))) : '') . '</p><div class="fotos">';
        foreach ($van as $a) if ($a[2]) $o .= '<img src="' . $h($ruta($a)) . '" alt="' . $h(basename($a[1])) . '">';
        $o .= '</div>';
    }
    return $o . '</div>';
};
$CABEZA = '<head><meta charset="utf-8"><title>BlackStones · Cierre de ' . $h($TIT) . '</title><style>' . $ESTILO . '</style></head><body>';
// La página entera: la carátula con el índice y, después, una hoja por obra.
//   El ZIP ('raiz'): la foto del sistema, con las obras vivas y las archivadas desde el cierre anterior.
//   La que se imprime desde Control ('web'): los contratos de un mes, todos pagados y archivados.
$pagina = function ($modo) use ($h, $dia, $hoja, $fichas, $vivas, $n_contratos, $quiero, $CABEZA, $AJUSTE, $MES_TXT, $TIT, $HOY, $ATRASADO, $DESDE) {
    $web = $modo === 'web';
    $cu = function ($n, $una, $varias) { return $n === 0 ? 'ning' . (substr($una, -1) === 'a' ? 'una ' : 'ún ') . $una : $n . ' ' . ($n === 1 ? $una : $varias); };
    $arch = count($fichas) - $vivas;
    $o = '<!doctype html><html lang="es"' . ($web ? ' data-auto="1"' : '') . '>' . $CABEZA;
    if ($web) {
        $o .= '<div class="barra"><div><b>Cierre de ' . $h($TIT) . '</b> · <span id="est">Preparando las hojas…</span></div><button type="button" id="imp">Imprimir</button></div>';
        // Lo que no es una foto no se puede meter en la hoja (un plano en PDF, un link de Drive): se ofrece acá, para
        // abrirlo e imprimirlo aparte. Esto se ve en la pantalla y no sale en el papel.
        $ap = ''; $n = 0;
        foreach ($fichas as $fi) {
            $n++; $de = 'Hoja ' . $n . ' · ' . $h(($fi['nro'] ?: 'Sin N°') . ' · ' . ($fi['nombre'] ?: 'Sin nombre')) . ': ';
            $g = strrpos($fi['key'], '-');
            foreach ($fi['archivos'] as $a) {
                if ($a[2] || $a[0] === 'presupuesto' || empty($quiero[$a[0]])) continue;
                $ap .= '<li>' . $de . '<a target="_blank" rel="noopener" href="' . $h('/calculadora/api/tablero-adjunto.php?nro=' . rawurlencode(substr($fi['key'], 0, $g)) . '&sub=' . rawurlencode(substr($fi['key'], $g + 1)) . '&id=' . rawurlencode((string)($a[3] ?? ''))) . '">' . $h(basename($a[1])) . '</a></li>';
            }
            foreach ($fi['links'] as $l) { if (preg_match('#^https://#', $l[1])) $ap .= '<li>' . $de . '<a target="_blank" rel="noopener noreferrer" href="' . $h($l[1]) . '">' . $h($l[0]) . ' en Drive</a></li>'; }
        }
        if ($ap !== '') { $k = substr_count($ap, '<li>'); $o .= '<div class="aparte"><b>' . ($k === 1 ? 'Un archivo no es una foto y no entra en su hoja.' : $k . ' archivos no son fotos y no entran en su hoja.') . '</b> ' . ($k === 1 ? 'Se abre y se imprime' : 'Se abren y se imprimen') . ' aparte:<ul>' . $ap . '</ul></div>'; }
    }
    if ($web) {
        $o .= '<div class="obra indice"><h1>BlackStones · Cierre de ' . $h($TIT) . '</h1><p class="sub">Para la carpeta física. ' . (count($fichas) === 1 ? 'El único contrato' : 'Los ' . count($fichas) . ' contratos') . ' de ' . $h($TIT) . ', '
            . (count($fichas) === 1 ? 'pagado y archivado' : 'todos pagados y archivados') . '. Impreso el ' . $h($dia($HOY)) . ' a las ' . date('H:i') . '.</p>'
            . '<h3>Índice</h3><table class="ind"><tr><th>Hoja</th><th>Fecha</th><th>N°</th><th>Nombre y apellido</th><th>Material</th><th>Archivada el</th></tr>';
        $n = 0;
        foreach ($fichas as $fi) $o .= '<tr><td>' . (++$n) . '</td><td>' . $h($dia($fi['contrato']['fecha'] ?? '')) . '</td><td>' . $h($fi['nro'] ?: 'Sin N°') . '</td><td>' . $h($fi['nombre']) . '</td><td>' . $h($fi['material']) . '</td><td>' . $h($dia($fi['archivada'])) . '</td></tr>';
    } else {
        $o .= '<div class="obra indice"><h1>BlackStones · Cierre de ' . $h($MES_TXT) . '</h1><p class="sub">Foto del sistema del ' . $h($dia($HOY)) . ' a las ' . date('H:i') . '. '
            . ($ATRASADO ? 'Es el cierre de ' . $h($MES_TXT) . ', bajado después de fin de mes. ' : '') . $cu($vivas, 'obra', 'obras') . ' en el tablero, ' . $cu($arch, 'archivada', 'archivadas')
            . ($DESDE !== '' ? ' desde el cierre anterior (' . $h($dia($DESDE)) . ')' : ($arch ? ' (' . ($arch === 1 ? 'es' : 'todas: es') . ' el primer cierre)' : '')) . ', ' . $cu($n_contratos, 'contrato', 'contratos') . '.</p>'
            . '<h3>Índice</h3><table class="ind"><tr><th>Hoja</th><th>N°</th><th>Nombre y apellido</th><th>Etapa</th><th>Material</th><th>Contrato</th></tr>';
        $n = 0;
        foreach ($fichas as $fi) $o .= '<tr><td>' . (++$n) . '</td><td>' . $h($fi['nro'] ?: 'Sin N°') . '</td><td>' . $h($fi['nombre']) . '</td><td>' . $h($fi['etapa']) . '</td><td>' . $h($fi['material']) . '</td><td>' . ($fi['contrato'] ? '' : 'sin contrato') . '</td></tr>';
    }
    $o .= '</table></div>';
    $n = 0;
    foreach ($fichas as $fi) $o .= $hoja($fi, $modo, ++$n, count($fichas));
    return $o . $AJUSTE . '</body></html>';
};

// ---------- mandar a imprimir: las hojas, sin ZIP ----------
if ($IMPRIMIR) {
    if (function_exists('auth_registrar')) auth_registrar('reportes', ['que' => 'imprimir cierre ' . $MES_IMP, 'fichas' => count($fichas)]);
    while (ob_get_level()) ob_end_clean();
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header('X-Robots-Tag: noindex, nofollow');
    // La página trae nombres, teléfonos y plata: no carga nada de afuera ni manda nada a ningún lado.
    header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; script-src 'unsafe-inline'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'");
    echo $pagina('web');
    exit;
}

$leeme = "BLACKSTONES · CIERRE DE " . mb_strtoupper($MES_TXT, 'UTF-8') . "\r\nFoto del sistema del " . $dia($HOY) . " a las " . date('H:i') . "." . ($ATRASADO ? " Se bajo despues de fin de mes: muestra el sistema como esta hoy." : "") . "\r\n\r\n"
    . "QUE HAY ACA\r\n- para-imprimir.html: abrilo con doble clic y mandalo a imprimir. Sale una hoja por obra.\r\n- fichas.csv y contratos.csv: se abren en Excel.\r\n"
    . "- fichas/: una carpeta por cliente, lista para guardar: su ficha (ficha.html, se abre e imprime sola), el presupuesto adjunto de su contrato" . ($quiero['plano'] ? ', sus planos' : '') . ($quiero['entrega'] ? ', sus fotos de entrega' : '') . ($quiero['bacha'] ? ', sus fotos de bacha' : '') . ".\r\n"
    . "- datos/: los archivos del sistema tal cual. Sirven para reconstruirlo si hiciera falta.\r\n\r\n"
    . "QUE OBRAS ENTRAN\r\nLas " . $vivas . " que estan en el tablero y las " . (count($fichas) - $vivas) . " archivadas " . ($DESDE !== '' ? "desde el cierre anterior (bajado el " . $dia($DESDE) . "). Las archivadas antes salieron en ese cierre o en uno anterior." : "(todas: es el primer cierre que se baja).") . " Cada obra archivada sale en un solo cierre: el primero que se baja despues de archivarla.\r\n\r\n"
    . "COMO GUARDARLO\r\nDos copias: una impresa (para-imprimir.html y lo que haga falta de cada carpeta) y otra digital, en un lugar que no sea esta computadora.\r\n"
    . "Este archivo tiene nombres, telefonos, direcciones y plata de clientes: no se manda por canales abiertos.\r\nNo trae los usuarios ni sus contrasenas.\r\n";

// ---------- armar el ZIP y mandarlo ----------
@set_time_limit(0);
@ignore_user_abort(true);
$tmp = tempnam(sys_get_temp_dir(), 'bscierre');
$zip = new ZipArchive();
if ($tmp === false || $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) bs_error('No se pudo armar el archivo.', 500);
$zip->addFromString('LEEME.txt', $leeme);
$zip->addFromString('para-imprimir.html', $pagina('raiz'));
$zip->addFromString('fichas.csv', $f_csv);
$zip->addFromString('contratos.csv', $c_csv);
// En cada carpeta, la ficha de esa obra: se abre sola, con sus fotos, y se imprime o se guarda con la carpeta.
foreach ($fichas as $fi) $zip->addFromString('fichas/' . $fi['carpeta'] . '/ficha.html', '<!doctype html><html lang="es">' . $CABEZA . $hoja($fi, 'carpeta') . $AJUSTE . '</body></html>');
foreach ($quiero as $tipo => $si) {
    if (!$si) continue;
    foreach ($archivos[$tipo] as $a) { if ($zip->addFile($a[1], $a[0]) && method_exists($zip, 'setCompressionName')) $zip->setCompressionName($a[0], ZipArchive::CM_STORE); } // las fotos ya vienen comprimidas
}
// los datos tal cual (sin usuarios)
$n_datos = 0;
foreach ([[BS_CLIENTES_DIR, 'clientes'], [BS_TABLERO_DIR, 'tablero'], [BS_CONTRATOS_DIR, 'contratos']] as $d) {
    foreach (@scandir($d[0]) ?: [] as $f) { if (preg_match('/^[\w.-]+\.json$/', $f) && is_file($d[0] . '/' . $f) && filesize($d[0] . '/' . $f) < 8 * 1048576) { $zip->addFile($d[0] . '/' . $f, 'datos/' . $d[1] . '/' . $f); $n_datos++; } }
}
if (!$zip->close() || !is_file($tmp) || filesize($tmp) === 0) { @unlink($tmp); bs_error('No se pudo cerrar el archivo.', 500); }
if (function_exists('auth_registrar')) auth_registrar('reportes', ['que' => 'cierre del mes ' . $MES, 'fichas' => count($fichas), 'bytes' => filesize($tmp)] + ($ATRASADO ? ['atrasado' => 'si'] : []));

while (ob_get_level()) ob_end_clean();
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="blackstones-cierre-' . $MES . '.zip"');
header('Content-Length: ' . filesize($tmp));
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
readfile($tmp);
@unlink($tmp);
exit;
