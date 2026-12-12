<?php
// ============================================================
// copia-afuera.php — Por acá GitHub viene a buscar la copia afuera (dueño, 12/12/2026)
// ============================================================
// Cómo anda la copia afuera, qué entra y por qué: _afuera.php.
//
// No lleva bs_require_permiso: no lo usa una persona sino el proceso de copia del repo privado
// dmuziottisosa/blackstones-copias (.github/workflows/copia.yml), que se presenta con el token que GitHub le firma a
// cada corrida (OIDC). Se comprueba la firma con las llaves públicas de GitHub y que sea ese proceso de ese repo
// (bs_afuera_token). Sin ese token no se contesta nada: ni siquiera si hay contraseña. Lo que sale, sale cerrado con la
// contraseña del dueño. No escribe en el registro de acciones (no es una persona); lo que pasó se ve en Control.
//
// Siempre POST, con un JSON: { token, accion, ... }
//   estado      → { ok, listo, motivo, hace_falta, ver }
//   datos       → la copia de los datos (binario). Cabeceras X-BS-Ver, X-BS-Archivos, X-BS-Bytes, X-BS-Huella,
//                 X-BS-Adjuntos, X-BS-Saltados, X-BS-Comprimido (bzip2, deflate o no), X-BS-Sha256.
//   inventario  → { ok, ver, adjuntos: [[clave, bytes], ...] }
//   adjuntos    { claves: [...] } → una tanda de adjuntos (binario). Cabeceras X-BS-Ver, X-BS-Incluidas,
//                 X-BS-Faltan (las pedidas que ya no están, separadas por coma), X-BS-Bytes, X-BS-Sha256.
//                 Si no quedó ninguna: { ok, vacio: true, faltan }.
//   confirmar   { ver, huella, datos_bytes, datos_archivos, subidos, subidos_bytes, en_github, faltan } → { ok }
// ============================================================

require_once __DIR__ . '/_afuera.php';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function bs_afuera_responder($code, array $datos) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Manda un archivo cerrado y lo borra. Nunca un archivo que no haya pasado por bs_afuera_cerrar. */
function bs_afuera_mandar($archivo, array $cab) {
    ignore_user_abort(true); // el archivo de trabajo se borra aunque GitHub corte a mitad
    $sha = hash_file('sha256', $archivo);
    while (ob_get_level() > 0) @ob_end_clean();
    @ini_set('zlib.output_compression', 'Off');
    http_response_code(200);
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="copia.zip"');
    header('Content-Length: ' . filesize($archivo));
    header('X-BS-Sha256: ' . $sha);
    foreach ($cab as $k => $v) header($k . ': ' . preg_replace('/[^\x20-\x7E]/', '', (string)$v));
    readfile($archivo);
    @unlink($archivo);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') bs_afuera_responder(405, ['ok' => false]);
$largo = intval($_SERVER['CONTENT_LENGTH'] ?? 0);
if ($largo <= 0 || $largo > 1048576) bs_afuera_responder(400, ['ok' => false]);
$in = json_decode((string)@file_get_contents('php://input', false, null, 0, 1048576), true);
if (!is_array($in)) bs_afuera_responder(400, ['ok' => false]);

list($bien, $tok) = bs_afuera_token($in['token'] ?? null);
if (!$bien) {
    bs_afuera_anotar_rechazo($tok);
    bs_afuera_responder(401, ['ok' => false, 'error' => 'no autorizado']);
}
bs_afuera_anotar_pedido();

$accion = (string)($in['accion'] ?? '');
$puede = bs_afuera_puede_cifrar();
$hay = bs_afuera_hay_contrasena();
$ajustes = bs_afuera_ajustes();

if ($accion === 'estado') {
    $motivo = !$puede ? 'el servidor no puede cerrar archivos con contraseña' : (!$hay ? 'falta la contraseña: se pone en Control, en Respaldo' : '');
    bs_afuera_responder(200, ['ok' => true, 'listo' => $puede && $hay, 'motivo' => $motivo,
        'hace_falta' => $puede && $hay && bs_afuera_hace_falta(), 'ver' => $puede && $hay ? (string)$ajustes['ver'] : '']);
}

if (!in_array($accion, ['datos', 'inventario', 'adjuntos', 'confirmar'], true)) bs_afuera_responder(400, ['ok' => false, 'error' => 'acción desconocida']);
// Sin contraseña (o sin cómo cerrar) no sale nada.
if (!$puede || !$hay) bs_afuera_responder(409, ['ok' => false, 'error' => 'no hay contraseña']);

try {
    if ($accion === 'datos') {
        // X-BS-Ver: la de la contraseña con la que se cerró de verdad (si se cambió recién, GitHub lo ve y no la guarda mal)
        $r = bs_afuera_armar_datos();
        bs_afuera_mandar($r['archivo'], ['X-BS-Ver' => $r['ver'], 'X-BS-Archivos' => $r['archivos'], 'X-BS-Bytes' => $r['bytes'],
            'X-BS-Huella' => $r['huella'], 'X-BS-Adjuntos' => $r['adjuntos'], 'X-BS-Saltados' => $r['saltados'], 'X-BS-Comprimido' => $r['comprimido']]);
    }
    if ($accion === 'inventario') {
        bs_afuera_responder(200, ['ok' => true, 'ver' => (string)$ajustes['ver'], 'adjuntos' => bs_afuera_inventario()]);
    }
    if ($accion === 'adjuntos') {
        if (!is_array($in['claves'] ?? null)) bs_afuera_responder(400, ['ok' => false, 'error' => 'faltan las claves']);
        $r = bs_afuera_armar_adjuntos($in['claves']);
        if ($r['archivo'] === null) bs_afuera_responder(200, ['ok' => true, 'vacio' => true, 'faltan' => $r['faltan']]);
        bs_afuera_mandar($r['archivo'], ['X-BS-Ver' => $r['ver'], 'X-BS-Incluidas' => count($r['incluidas']),
            'X-BS-Faltan' => implode(',', $r['faltan']), 'X-BS-Bytes' => $r['bytes']]);
    }
    if ($accion === 'confirmar') {
        bs_afuera_confirmar($in);
        bs_afuera_responder(200, ['ok' => true]);
    }
} catch (InvalidArgumentException $e) {
    bs_afuera_responder(400, ['ok' => false, 'error' => $e->getMessage()]);
} catch (Throwable $e) {
    @error_log('copia-afuera: ' . $accion . ': ' . $e->getMessage());
    bs_afuera_responder($e->getMessage() === 'la contraseña cambió mientras se copiaba' ? 409 : 500, ['ok' => false, 'error' => $e->getMessage()]);
}
