<?php
// ============================================================
// _dolar.php — El dólar oficial (venta) de un día
// BlackStones Marmolería
// ============================================================
// POR QUÉ EXISTE (dueño, 10/12/2026). Encontró dos señas con fecha 2/11 que decían "Dólar del día · 1.565" y
// "Dólar del día · 1.575": "¿cómo el mismo día tiene 2 USD diferente? ¿Es una diferencia intradía? ¿O tenemos
// otro problema?". Era otro problema: el sistema tomaba el dólar del día en que la seña se CARGABA, no el del día
// de la seña. 1.565 fue el oficial venta del 2/11; 1.575, el del 16 y el 17/11, que es cuando se cargó la otra con
// fecha 2/11 puesta a mano. El sistema no sabía el dólar de un día que ya había pasado.
//
// Desde ese día "Dólar del día" es el oficial venta DEL DÍA DE LA SEÑA (o del pago), aunque se cargue después
// ("el que tomamos es oficial dólar venta"). Este archivo es el que sabe el de cada día. Sale de dos lados:
//   1. Lo visto: cada vez que dolar.php consigue el dólar (DolarHoy, el mismo de la calculadora), lo deja anotado
//      en el día de hoy. Es el registro propio: bs-data/dolar/dias.json, un renglón por día.
//   2. El historial público (argentinadatos.com, del mismo autor que dolarapi.com, que dolar.php ya usa de
//      respaldo): para un día que el sistema no vio. Para el 2/11/2026 da 1.515 / 1.565, lo mismo que DolarHoy.
//      Lo que se trae queda anotado, así no se vuelve a pedir.
// Lo visto manda sobre el historial: es lo que DolarHoy mostró ese día. El historial llega con uno o dos días de
// atraso (medido el 10/12/2026: terminaba en el 8/12), por eso hace falta lo visto para una seña de ayer.
//
// LO QUE NO HACE:
//   - No inventa. Si de un día no hay dato (no se vio y el historial no lo tiene o no contesta), devuelve null y
//     la pantalla lo dice: la cotización se escribe a mano. No se usa el de otro día.
//   - No toca ningún contrato. Una cotización ya guardada queda como está: ningún contrato cambia sus números solo.
//   - No depende de nada más: no carga _config.php ni la sesión, porque también lo usa dolar.php, que es público.
//     Si este archivo no está, dolar.php y la calculadora andan igual; lo único que se pierde es el dólar de un
//     día pasado (la ventana del contrato lo dice y deja escribirlo).
//
// La hora es la de Argentina, puesta acá a mano: dolar.php no carga _config.php y el servidor corre en UTC (de 21
// a 24 hs el valor quedaría anotado en el día siguiente).
// ============================================================

const BS_DOLAR_ZONA = 'America/Argentina/Buenos_Aires';
// Antes de este día no se le pide nada al historial: el sistema no tiene contratos tan viejos.
const BS_DOLAR_DESDE = '2015-01-01';

function bs_dolar_archivo() {
    return __DIR__ . '/../../../../../bs-data/dolar/dias.json';
}

/** Hoy, en Argentina. */
function bs_dolar_hoy() {
    return (new DateTime('now', new DateTimeZone(BS_DOLAR_ZONA)))->format('Y-m-d');
}

function bs_dolar_fecha_ok($f) {
    return is_string($f) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $f, $m) === 1 && checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
}

/** ¿Parece una cotización? El mismo rango que acepta un contrato (contratos.php). */
function bs_dolar_valor_ok($v) {
    return is_numeric($v) && floatval($v) >= 1 && floatval($v) <= 1000000;
}

/** Los días anotados: [ 'AAAA-MM-DD' => ['venta' => .., 'compra' => .., 'de' => 'visto'|'historial', 'hora' => 'HH:MM'] ]. */
function bs_dolar_dias() {
    $f = bs_dolar_archivo();
    if (!is_file($f)) return [];
    $d = json_decode((string)@file_get_contents($f), true);
    return (is_array($d) && is_array($d['dias'] ?? null)) ? $d['dias'] : [];
}

/**
 * Anota el dólar de un día. $de: 'visto' (dolar.php lo leyó ese mismo día) o 'historial' (se trajo después).
 * Lo visto manda: el historial no lo pisa. De un mismo día queda el último valor visto, con la hora en que cambió.
 * Devuelve false si no pudo escribir (y no pasa nada: se vuelve a intentar la próxima vez).
 */
function bs_dolar_anotar($fecha, $compra, $venta, $de = 'visto') {
    if (!bs_dolar_fecha_ok($fecha) || !bs_dolar_valor_ok($venta)) return false;
    $de = $de === 'historial' ? 'historial' : 'visto';
    $f = bs_dolar_archivo();
    $dir = dirname($f);
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) return false;
    $fp = @fopen($dir . '/dias.lock', 'c');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) { fclose($fp); return false; }
    $ok = true;
    $dias = bs_dolar_dias();
    $v = is_array($dias[$fecha] ?? null) ? $dias[$fecha] : null;
    $nuevo = ['venta' => round(floatval($venta), 2), 'compra' => bs_dolar_valor_ok($compra) ? round(floatval($compra), 2) : 0, 'de' => $de];
    $igual = $v && abs(floatval($v['venta'] ?? 0) - $nuevo['venta']) < 0.005 && abs(floatval($v['compra'] ?? 0) - $nuevo['compra']) < 0.005 && ($v['de'] ?? '') === $de;
    $pisa_lo_visto = $v && ($v['de'] ?? '') === 'visto' && $de !== 'visto' && bs_dolar_valor_ok($v['venta'] ?? 0);
    if (!$igual && !$pisa_lo_visto) {
        if ($de === 'visto') $nuevo['hora'] = (new DateTime('now', new DateTimeZone(BS_DOLAR_ZONA)))->format('H:i');
        $dias[$fecha] = $nuevo;
        ksort($dias);
        $tmp = $f . '.tmp.' . getmypid() . '.' . bin2hex(random_bytes(4));
        $ok = @file_put_contents($tmp, json_encode(['version' => 1, 'dias' => $dias], JSON_PRETTY_PRINT)) !== false && @rename($tmp, $f);
        if (!$ok) @unlink($tmp);
    }
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

/**
 * El historial público: el oficial de un día. Devuelve ['compra' => .., 'venta' => ..] o null.
 * No se confía a ciegas: la respuesta tiene que ser de ese día, del oficial, y parecer una cotización.
 */
function bs_dolar_historial($fecha) {
    if (!bs_dolar_fecha_ok($fecha) || !function_exists('curl_init')) return null;
    // La dirección se puede cambiar con una variable del servidor: es para las pruebas, que no salen a internet.
    $base = getenv('BS_DOLAR_HISTORIAL') ?: 'https://api.argentinadatos.com/v1/cotizaciones/dolares/oficial';
    $ch = curl_init(rtrim($base, '/') . '/' . str_replace('-', '/', $fecha));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; dolar-del-dia)',
        CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    ]);
    $txt = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($http !== 200 || !is_string($txt) || $txt === '') return null;
    $j = json_decode($txt, true);
    if (!is_array($j) || ($j['fecha'] ?? '') !== $fecha || ($j['casa'] ?? '') !== 'oficial' || !bs_dolar_valor_ok($j['venta'] ?? 0)) return null;
    return ['compra' => bs_dolar_valor_ok($j['compra'] ?? 0) ? round(floatval($j['compra']), 2) : 0, 'venta' => round(floatval($j['venta']), 2)];
}

/**
 * EL DÓLAR OFICIAL (VENTA) DE UN DÍA. Devuelve ['fecha', 'venta', 'compra', 'de'] o null si no se sabe.
 *   - Un día que todavía no llegó: null.
 *   - Lo anotado (visto ese día, o traído antes del historial): eso.
 *   - Hoy sin anotar: null. El de hoy lo da dolar.php; acá no se sale a buscarlo.
 *   - Un día pasado sin anotar: se pide al historial ($buscar) y, si contesta, queda anotado.
 */
function bs_dolar_de($fecha, $buscar = true) {
    if (!bs_dolar_fecha_ok($fecha)) return null;
    $hoy = bs_dolar_hoy();
    if (strcmp($fecha, $hoy) > 0) return null;
    $dias = bs_dolar_dias();
    $v = $dias[$fecha] ?? null;
    if (is_array($v) && bs_dolar_valor_ok($v['venta'] ?? 0)) {
        return ['fecha' => $fecha, 'venta' => round(floatval($v['venta']), 2), 'compra' => round(floatval($v['compra'] ?? 0), 2), 'de' => ($v['de'] ?? '') === 'historial' ? 'historial' : 'visto'];
    }
    if ($fecha === $hoy || !$buscar) return null;
    // Un año que no puede ser (mientras se teclea una fecha el navegador manda cosas como "0202-11-02"): no se sale a buscarlo.
    if (strcmp($fecha, BS_DOLAR_DESDE) < 0) return null;
    $h = bs_dolar_historial($fecha);
    if (!$h) return null;
    bs_dolar_anotar($fecha, $h['compra'], $h['venta'], 'historial');
    return ['fecha' => $fecha, 'venta' => $h['venta'], 'compra' => $h['compra'], 'de' => 'historial'];
}
