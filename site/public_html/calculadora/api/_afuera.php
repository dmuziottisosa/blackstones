<?php
// ============================================================
// _afuera.php — La copia afuera: todos los días, a un repo privado de GitHub (dueño, 12/12/2026)
// ============================================================
// POR QUÉ. El dueño preguntó "si mañana se cae el servidor, ¿este sistema es recuperable?" y "no solo el sistema,
// sino los backups también". El código está en GitHub, pero los datos y el respaldo de 24 horas (_copias.php) viven
// en el mismo servidor: si se pierde el servidor, se pierden juntos. Pidió una copia afuera, "hacia GitHub,
// comprimido". Al repo de siempre no, porque es público; quedó un repo PRIVADO aparte: dmuziottisosa/blackstones-copias
// ("si ya lo tenés, entonces mandale").
//
// CÓMO ANDA. El servidor no tiene ninguna llave de GitHub:
//   · En ese repo hay un proceso de GitHub (Actions, .github/workflows/copia.yml) que corre tres veces por día. Le
//     pide la copia a este servidor (copia-afuera.php) y la guarda en el repo, en "Releases".
//   · Para pedirla se presenta con la credencial que GitHub le firma a cada proceso (un token OIDC). Acá se comprueba
//     la firma con las llaves públicas de GitHub y que sea ESE proceso de ESE repo: por número de repo y de dueño, que
//     no cambian aunque cambie un nombre. Nadie más puede pedir la copia; con alguien que entrara al servidor, tampoco
//     podría borrar las que ya están en GitHub (el servidor no tiene con qué).
//   · Todo sale cerrado con la contraseña que el dueño pone en Control (un ZIP con AES-256, que se abre con 7-Zip).
//     Sin contraseña no sale nada, y nunca sale nada sin cifrar: antes de mandar, se vuelve a abrir el archivo y se
//     comprueba que esté cerrado (bs_afuera_cerrar).
//   · Adentro del ZIP con contraseña va otro ZIP, sin contraseña, con los archivos: así, sin la contraseña no se ven
//     ni los nombres de los archivos.
//   · Dos clases de archivo:
//       - "datos": todos los .json (presupuestos, fichas, contratos, usuarios, Control, el dólar, los índices). Van
//         enteros cada vez, leídos con los candados de escritura puestos, como el respaldo: es una foto que cierra.
//         Con la última copia de datos sola ya se levanta el sistema. Con ellos van los registros (.log, .txt) que
//         cambiaron en los últimos 35 días (BS_AFUERA_TEXTO_DIAS): el registro de acciones del mes crece con cada
//         cambio, y como adjunto subía entero otra vez en cada copia.
//       - "adjuntos": todo lo demás (fotos, planos, PDF, Excel, los ZIP de los presupuestos, los registros que ya no
//         cambian). Cada uno sube UNA vez: GitHub lleva la cuenta de lo que ya tiene (un manifiesto con claves que
//         no dicen nada: un HMAC de la ruta, el tamaño y la hora, con una sal que solo está acá) y pide lo que falta,
//         en tandas. La copia de datos lleva la lista de los adjuntos que había en ese momento, para que al recuperar
//         vuelva exactamente lo que estaba.
//   · La copia de datos se comprime ENTERA, no archivo por archivo (dueño, 12/12/2026: "que el formato de copias sea
//     tan eficiente que no agote el storage de GitHub por años"). Los .json se parecen mucho entre sí y, comprimidos
//     juntos, ocupan unas 7 veces menos que uno por uno (con bzip2; con deflate, unas 2,6). El ZIP de adentro guarda
//     los archivos sin comprimir y el de afuera comprime todo eso de un saque (bs_afuera_metodo). 7-Zip lo abre igual
//     que antes, y las copias que ya están en GitHub se siguen abriendo igual. Las tandas de adjuntos no cambian: son
//     fotos y PDF, que ya vienen comprimidos.
//   · Qué no entra: el respaldo de 24 horas (copias/), esta carpeta (copia-afuera/: la contraseña), lo que empieza
//     con punto (candados, marcas, caches), los .bak y .tmp, quién está conectado (usuarios/presencia.json) y el
//     caché de Instagram (ig/).
//
// LA CONTRASEÑA vive en bs-data/copia-afuera/ajustes.json, fuera de la web (permiso 0600). No entra en ninguna copia
// ni en ningún respaldo, no sale del servidor en ninguna respuesta y no se escribe en el registro. Si se pierde, las
// copias no se abren: el dueño la tiene en papel. Si se cambia, lo que ya está en GitHub sigue con la anterior y los
// adjuntos se vuelven a subir todos con la nueva (cada contraseña tiene su "ver").
//
// Si este archivo no está, el sistema anda igual, sin copia afuera. No lo carga ninguna pantalla: solo
// copia-afuera.php (GitHub) y copias.php (Control).
// ============================================================

require_once __DIR__ . '/_config.php';

define('BS_AFUERA_DIR', BS_DATA_DIR . '/copia-afuera');

const BS_AFUERA_REPO      = 'dmuziottisosa/blackstones-copias';
const BS_AFUERA_REPO_ID   = '1493582362';   // el número del repo: no cambia aunque le cambien el nombre
const BS_AFUERA_DUENO_ID  = '269356753';    // el número de la cuenta del dueño en GitHub
const BS_AFUERA_WORKFLOW  = 'dmuziottisosa/blackstones-copias/.github/workflows/copia.yml@refs/heads/main';
const BS_AFUERA_EVENTOS   = ['schedule', 'workflow_dispatch'];
const BS_AFUERA_ISS       = 'https://token.actions.githubusercontent.com';
const BS_AFUERA_JWKS      = 'https://token.actions.githubusercontent.com/.well-known/jwks';
const BS_AFUERA_AUD       = 'blackstones-copia-afuera'; // lo pide el proceso al sacar su token: un token para otra cosa no sirve acá
const BS_AFUERA_MIN       = 12;                 // largo mínimo de la contraseña
const BS_AFUERA_MAX       = 128;
const BS_AFUERA_TANDA     = 64 * 1048576;       // tope de bytes de adjuntos por pedido (lo que pide GitHub es menos)
const BS_AFUERA_TANDA_N   = 200;                // tope de archivos por pedido
const BS_AFUERA_ATRASO    = 36 * 3600;          // más de un día y medio sin copia: Control lo dice
// Con cambios, una copia nueva de datos si la última tiene más de 3 horas. Las vueltas son 03:17, 12:17 y 18:17, y la
// hora de la última es la de cuando TERMINÓ (12:18, si la del mediodía tardó un minuto): con 6 horas, la de la tarde
// casi nunca saldría. Con 3 sale aunque GitHub atrase una vuelta, y si poco antes se corrió una a mano (que copia
// siempre), la programada no la repite.
const BS_AFUERA_RETOMAR   = 3 * 3600;
const BS_AFUERA_FUERA     = ['copias', 'copia-afuera', 'ig']; // carpetas de bs-data que no entran

// Lo que se cifra sin volver a comprimir: ya viene comprimido.
const BS_AFUERA_COMPRIMIDOS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'heic', 'heif', 'pdf', 'zip', 'xlsx', 'xlsm', 'docx', 'pptx', 'mp4', 'mov', 'gz', '7z', 'rar'];

// Los registros que van con los datos: los que cambiaron en los últimos 35 días (el del mes y el del mes pasado, que
// todavía puede recibir un renglón). Los más viejos ya no cambian y suben una sola vez, como adjuntos. Se copian de a
// pedazos (no se cargan enteros en memoria); uno de más de 64 MB, que sería un registro fuera de lo normal, va como
// adjunto, como antes.
const BS_AFUERA_TEXTO      = ['log', 'txt'];
const BS_AFUERA_TEXTO_DIAS = 35;
const BS_AFUERA_TEXTO_MAX  = 64 * 1048576;

/** ¿Es el servidor de pruebas? Solo ahí valen el reloj de mentira y las llaves de mentira. Nunca en producción. */
function bs_afuera_prueba() {
    return in_array(php_sapi_name(), ['cli', 'cli-server'], true);
}

/** El reloj. En el servidor de pruebas se puede simular con copia-afuera/.ahora-prueba. */
function bs_afuera_ahora() {
    if (bs_afuera_prueba()) {
        $t = intval(@file_get_contents(BS_AFUERA_DIR . '/.ahora-prueba'));
        if ($t > 0) return $t;
    }
    return time();
}

/** Las reglas del token: qué proceso y qué eventos. En pruebas se puede sumar otro proceso (el de la prueba en GitHub). */
function bs_afuera_reglas() {
    $r = ['workflows' => [BS_AFUERA_WORKFLOW], 'eventos' => BS_AFUERA_EVENTOS];
    if (bs_afuera_prueba()) {
        $w = (string)getenv('BS_AFUERA_PRUEBA_WORKFLOW');
        if ($w !== '') $r['workflows'][] = $w;
        $e = (string)getenv('BS_AFUERA_PRUEBA_EVENTOS');
        if ($e !== '') $r['eventos'] = array_values(array_filter(array_map('trim', explode(',', $e))));
    }
    return $r;
}

function bs_afuera_carpeta() {
    if (!is_dir(BS_AFUERA_DIR)) @mkdir(BS_AFUERA_DIR, 0700, true);
    return is_dir(BS_AFUERA_DIR);
}

/** Escribe un JSON de esta carpeta de un saque y solo legible por el servidor. */
function bs_afuera_escribir($nombre, $datos) {
    if (!bs_afuera_carpeta()) return false;
    $f = BS_AFUERA_DIR . '/' . $nombre;
    $txt = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if ($txt === false) return false;
    $tmp = $f . '.tmp' . bin2hex(random_bytes(4));
    if (@file_put_contents($tmp, $txt, LOCK_EX) === false) return false;
    @chmod($tmp, 0600);
    if (!@rename($tmp, $f)) { @unlink($tmp); return false; }
    return true;
}

function bs_afuera_leer($nombre) {
    $j = json_decode((string)@file_get_contents(BS_AFUERA_DIR . '/' . $nombre), true);
    return is_array($j) ? $j : [];
}

// ============================================================
// La contraseña
// ============================================================

/** Los ajustes: contrasena, ver (cambia con cada contraseña), sal (de las claves de los adjuntos), puesta, cambios. */
function bs_afuera_ajustes() {
    return bs_afuera_leer('ajustes.json');
}

/** ¿Hay contraseña? (sin decir cuál) */
function bs_afuera_hay_contrasena() {
    $a = bs_afuera_ajustes();
    return is_string($a['contrasena'] ?? null) && strlen($a['contrasena']) >= BS_AFUERA_MIN && is_string($a['ver'] ?? null) && $a['ver'] !== '';
}

/**
 * Qué tiene de malo una contraseña, o '' si sirve. Solo letras sin tilde, números, espacios y signos comunes: una ñ o
 * una tilde se escriben distinto según el teclado y el programa, y el día que haga falta abrir la copia en otra
 * computadora podría no abrir.
 */
function bs_afuera_contrasena_mala($p) {
    if (!is_string($p)) return 'Falta la contraseña.';
    if (strlen($p) < BS_AFUERA_MIN) return 'La contraseña tiene que tener por lo menos ' . BS_AFUERA_MIN . ' letras, números o espacios.';
    if (strlen($p) > BS_AFUERA_MAX) return 'La contraseña es demasiado larga: hasta ' . BS_AFUERA_MAX . ' letras.';
    if (!preg_match('/^[\x20-\x7E]+$/', $p)) return 'Usá letras sin tilde ni ñ, números, espacios y signos comunes: con tildes o ñ la copia podría no abrir en otra computadora.';
    if (trim($p) !== $p) return 'La contraseña no puede empezar ni terminar con un espacio.';
    if (preg_match('/^(.)\1*$/', $p) || count(array_unique(str_split(str_replace(' ', '', $p)))) < 5) return 'Esa contraseña es muy fácil de adivinar. Probá con una frase de cuatro o cinco palabras.';
    return '';
}

/**
 * Pone o cambia la contraseña. Devuelve ['cambio' => bool, 'misma' => bool, 'ver' => ...].
 * Con otra contraseña cambia "ver": los adjuntos se vuelven a subir todos, cerrados con la nueva.
 */
function bs_afuera_poner_contrasena($nueva, $por) {
    $mal = bs_afuera_contrasena_mala($nueva);
    if ($mal !== '') throw new RuntimeException($mal);
    if (!bs_afuera_puede_cifrar()) throw new RuntimeException('Este servidor no puede cerrar archivos con contraseña. Hay que avisar para que se revise.');
    if (!bs_afuera_carpeta()) throw new RuntimeException('No se pudo guardar la contraseña. Probá de nuevo.');
    $fp = @fopen(BS_AFUERA_DIR . '/.lock', 'c');
    if (!$fp || !flock($fp, LOCK_EX)) { if ($fp) fclose($fp); throw new RuntimeException('No se pudo guardar la contraseña. Probá de nuevo.'); }
    try {
        $a = bs_afuera_ajustes();
        $habia = is_string($a['contrasena'] ?? null) && $a['contrasena'] !== '';
        if ($habia && hash_equals((string)$a['contrasena'], (string)$nueva)) return ['cambio' => false, 'misma' => true, 'ver' => (string)$a['ver']];
        $t = bs_afuera_ahora();
        $a['contrasena'] = (string)$nueva;
        $a['ver'] = bin2hex(random_bytes(4));
        if (!is_string($a['sal'] ?? null) || strlen($a['sal']) < 32) $a['sal'] = bin2hex(random_bytes(16));
        $a['puesta'] = ['at' => date('c', $t), 'por' => (string)$por];
        $cambios = is_array($a['cambios'] ?? null) ? $a['cambios'] : [];
        $cambios[] = ['at' => date('c', $t), 'por' => (string)$por, 'ver' => $a['ver']];
        $a['cambios'] = array_slice($cambios, -20);
        if (!bs_afuera_escribir('ajustes.json', $a)) throw new RuntimeException('No se pudo guardar la contraseña. Probá de nuevo.');
        return ['cambio' => $habia, 'misma' => false, 'ver' => $a['ver']];
    } finally {
        flock($fp, LOCK_UN); fclose($fp);
    }
}

/** ¿Este servidor sabe cerrar un ZIP con AES-256 y comprobarlo? Se prueba de verdad, una vez por pedido. */
function bs_afuera_puede_cifrar() {
    static $r = null;
    if ($r !== null) return $r;
    $r = false;
    if (!class_exists('ZipArchive') || !method_exists('ZipArchive', 'setEncryptionName') || !defined('ZipArchive::EM_AES_256')) return $r;
    if (method_exists('ZipArchive', 'isEncryptionMethodSupported') && !ZipArchive::isEncryptionMethodSupported(ZipArchive::EM_AES_256)) return $r;
    $d = bs_afuera_tmp();
    if ($d === null) return $r;
    $f = $d . '/prueba-' . bin2hex(random_bytes(4)) . '.zip';
    $p = 'prueba ' . bin2hex(random_bytes(6));
    $z = new ZipArchive();
    if ($z->open($f, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true && $z->addFromString('x.txt', 'contenido de prueba')
        && $z->setEncryptionName('x.txt', ZipArchive::EM_AES_256, $p) && $z->close()) {
        $v = new ZipArchive();
        if ($v->open($f) === true) {
            $sin = $v->getFromName('x.txt');
            $v->setPassword($p);
            $con = $v->getFromName('x.txt');
            $st = $v->statIndex(0);
            $r = $sin === false && $con === 'contenido de prueba' && is_array($st) && intval($st['encryption_method'] ?? 0) === ZipArchive::EM_AES_256;
            $v->close();
        }
    }
    @unlink($f);
    return $r;
}

/**
 * Con qué se comprime la copia de los datos: bzip2 si este servidor lo sabe hacer; si no, deflate; si tampoco, sin
 * comprimir (como las primeras copias). Se prueba de verdad, una vez por pedido: comprimir, cerrar con contraseña,
 * volver a abrir y leer lo mismo. Los tres los abre 7-Zip. Devuelve [método de ZipArchive, nombre].
 */
function bs_afuera_metodo() {
    static $r = null;
    if ($r !== null) return $r;
    $r = [ZipArchive::CM_STORE, 'no'];
    $d = bs_afuera_tmp();
    if ($d === null) return $r;
    $muestra = str_repeat("{\"nro\": 1001, \"nombre\": \"Prueba\", \"material\": \"Gris Mara\"}\n", 400);
    foreach (['bzip2' => 'CM_BZIP2', 'deflate' => 'CM_DEFLATE'] as $nombre => $const) {
        if (!defined('ZipArchive::' . $const)) continue;
        $cm = constant('ZipArchive::' . $const);
        if (method_exists('ZipArchive', 'isCompressionMethodSupported') && !ZipArchive::isCompressionMethodSupported($cm)) continue;
        $f = $d . '/metodo-' . bin2hex(random_bytes(4)) . '.zip';
        $p = 'prueba ' . bin2hex(random_bytes(6));
        $bien = false;
        $z = new ZipArchive();
        if ($z->open($f, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $bien = $z->addFromString('x.txt', $muestra) && @$z->setCompressionName('x.txt', $cm, 9)
                && $z->setEncryptionName('x.txt', ZipArchive::EM_AES_256, $p);
            $bien = @$z->close() && $bien;
        }
        if ($bien) {
            $bien = false;
            $v = new ZipArchive();
            if ($v->open($f) === true) {
                $st = $v->statIndex(0);
                $v->setPassword($p);
                $bien = is_array($st) && intval($st['comp_method'] ?? -1) === $cm && intval($st['comp_size'] ?? PHP_INT_MAX) < strlen($muestra)
                    && intval($st['encryption_method'] ?? 0) === ZipArchive::EM_AES_256 && @$v->getFromName('x.txt') === $muestra;
                $v->close();
            }
        }
        @unlink($f);
        if ($bien) { $r = [$cm, $nombre]; break; }
    }
    return $r;
}

// ============================================================
// Qué se copia
// ============================================================

/** Carpeta de trabajo (adentro de copia-afuera/, fuera de la web). Limpia lo que quedó de pedidos cortados. */
function bs_afuera_tmp() {
    $d = BS_AFUERA_DIR . '/tmp';
    if (!is_dir($d) && !@mkdir($d, 0700, true)) return null;
    static $limpio = false;
    if (!$limpio) {
        $limpio = true;
        foreach (@scandir($d) ?: [] as $f) {
            $p = $d . '/' . $f;
            if (is_file($p) && abs(time() - (int)@filemtime($p)) > 3600) @unlink($p);
        }
    }
    return $d;
}

/**
 * Todos los archivos que entran, ordenados por ruta. Cada uno: abs, rel (desde bs-data, con "/"), bytes, t (hora de
 * modificación) y clase: 'datos' los .json; 'texto' los registros que cambiaron hace poco (van con los datos);
 * 'adjunto' el resto.
 */
function bs_afuera_archivos() {
    $base = realpath(BS_DATA_DIR);
    if ($base === false) return [];
    $fuera = BS_AFUERA_FUERA;
    $reciente = bs_afuera_ahora() - BS_AFUERA_TEXTO_DIAS * 86400;
    $filtro = new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
        function ($f) use ($base, $fuera) {
            $n = $f->getFilename();
            if ($n === '' || $n[0] === '.') return false;          // candados, marcas, caches
            if ($f->isLink()) return false;                         // nada que apunte afuera
            $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($base) + 1));
            if ($f->isDir()) return !in_array($rel, $fuera, true);
            if (!$f->isFile()) return false;
            if (preg_match('/\.bak$/', $n) || strpos($n, '.tmp') !== false) return false; // a medio escribir o la versión anterior
            if ($rel === 'usuarios/presencia.json') return false;   // quién está conectado: no es un dato
            return true;
        }
    );
    $l = [];
    // CATCH_GET_CHILD: una carpeta que no se puede leer se saltea; no frena la copia de todo lo demás.
    foreach (new RecursiveIteratorIterator($filtro, RecursiveIteratorIterator::LEAVES_ONLY, RecursiveIteratorIterator::CATCH_GET_CHILD) as $f) {
        $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($base) + 1));
        $bytes = (int)$f->getSize(); $t = (int)$f->getMTime();
        $clase = 'adjunto';
        if (preg_match('/\.json$/i', $rel)) $clase = 'datos';
        elseif (in_array(strtolower(pathinfo($rel, PATHINFO_EXTENSION)), BS_AFUERA_TEXTO, true) && $bytes <= BS_AFUERA_TEXTO_MAX && $t > $reciente) $clase = 'texto';
        $l[] = ['abs' => $f->getPathname(), 'rel' => $rel, 'bytes' => $bytes, 't' => $t, 'clase' => $clase];
    }
    usort($l, function ($a, $b) { return strcmp($a['rel'], $b['rel']); });
    return $l;
}

/** La clave de un adjunto: no dice nada sin la sal. Cambia si cambia la ruta, el tamaño o la hora del archivo. */
function bs_afuera_clave($a, $sal) {
    return substr(hash_hmac('sha256', $a['rel'] . "\0" . $a['bytes'] . "\0" . $a['t'], (string)$sal), 0, 32);
}

/**
 * La huella de todo lo que entra en la copia: cambia si cambia, aparece o desaparece cualquier archivo, sea un dato o
 * un adjunto (un día en que solo se suben fotos también pide la copia del mediodía y la de la tarde).
 */
function bs_afuera_huella(array $archivos = null) {
    if ($archivos === null) $archivos = bs_afuera_archivos();
    $h = hash_init('sha256');
    foreach ($archivos as $a) hash_update($h, $a['rel'] . "\0" . $a['bytes'] . "\0" . $a['t'] . "\n");
    return substr(hash_final($h), 0, 32);
}

/** Los candados de escritura, en el mismo orden que el resto del sistema (clientes, tablero, contratos). */
function bs_afuera_candados() {
    $c = [];
    foreach ([BS_CLIENTES_DIR, BS_DATA_DIR . '/tablero', BS_DATA_DIR . '/contratos'] as $d) {
        if (!is_dir($d)) continue;
        $fp = bs_lock_acquire($d . '/.write.lock');
        if ($fp) $c[] = $fp;
    }
    return $c;
}

/**
 * Cierra un ZIP de trabajo adentro de otro, con la contraseña (AES-256), y comprueba que haya quedado cerrado antes
 * de devolverlo: se vuelve a abrir, sin la contraseña no se puede leer y con la contraseña empieza como un ZIP.
 * Si algo no cierra, borra todo y tira una excepción: nunca sale un archivo sin cifrar.
 * $metodo: con qué se comprime el ZIP de adentro entero (bs_afuera_metodo); sin comprimir si no se dice.
 * $conservar: si no cierra, el de adentro no se borra, para cerrarlo de otra forma (bs_afuera_cerrar_datos).
 */
function bs_afuera_cerrar($interno, $pass, $metodo = ZipArchive::CM_STORE, $conservar = false) {
    $d = bs_afuera_tmp();
    $f = $d . '/c-' . bin2hex(random_bytes(6)) . '.zip';
    $z = new ZipArchive();
    $bien = false;
    if ($z->open($f, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
        $bien = $z->addFile($interno, 'copia.zip')
            && @$z->setCompressionName('copia.zip', $metodo, $metodo === ZipArchive::CM_STORE ? 0 : 9)
            && $z->setEncryptionName('copia.zip', ZipArchive::EM_AES_256, (string)$pass);
        if (!$bien) $z->unchangeAll(); // si algo no se pudo poner, no se escribe nada (ni un instante sin cifrar)
        $bien = @$z->close() && $bien;
    }
    if ($bien) {
        $bien = false;
        $v = new ZipArchive();
        if ($v->open($f) === true) {
            $st = $v->statIndex(0);
            $sin = $v->getStream('copia.zip');
            if (is_resource($sin)) { fclose($sin); $sin = true; } else $sin = false;
            $v->setPassword((string)$pass);
            $con = $v->getStream('copia.zip');
            $cab = is_resource($con) ? (string)fread($con, 4) : '';
            if (is_resource($con)) fclose($con);
            // comprimido como se puede abrir en cualquier lado: sin comprimir (0), deflate (8) o bzip2 (12)
            $bien = $v->numFiles === 1 && is_array($st) && ($st['name'] ?? '') === 'copia.zip'
                && intval($st['encryption_method'] ?? 0) === ZipArchive::EM_AES_256 && in_array(intval($st['comp_method'] ?? -1), [0, 8, 12], true)
                && !$sin && $cab === "PK\x03\x04";
            $v->close();
        }
    }
    if (!$bien) {
        @unlink($f);
        if (!$conservar) @unlink($interno); // $conservar: el de adentro queda, para cerrarlo de otra forma
        throw new RuntimeException('no se pudo cerrar la copia con la contraseña');
    }
    @unlink($interno);
    @chmod($f, 0600);
    return $f;
}

/**
 * Cierra la copia de los datos comprimida con el método de bs_afuera_metodo. Si así no sale (la muestra anduvo pero
 * la copia entera no), la cierra sin comprimir, como las primeras copias: una copia más grande es mejor que ninguna.
 * Devuelve [ruta del ZIP cerrado, 'bzip2' | 'deflate' | 'no'].
 */
function bs_afuera_cerrar_datos($interno, $pass, $metodo, $nombre) {
    if ($metodo === ZipArchive::CM_STORE) return [bs_afuera_cerrar($interno, $pass), 'no'];
    try {
        return [bs_afuera_cerrar($interno, $pass, $metodo, true), $nombre];
    } catch (RuntimeException $e) {
        error_log('copia afuera: la copia de datos no se pudo cerrar comprimida (' . $nombre . '); sale sin comprimir');
        return [bs_afuera_cerrar($interno, $pass), 'no'];
    }
}

/** Borra una carpeta de trabajo entera (solo adentro de copia-afuera/tmp). */
function bs_afuera_vaciar($dir) {
    $tmp = realpath(BS_AFUERA_DIR . '/tmp');
    $r = realpath($dir);
    if ($tmp === false || $r === false || strpos($r, $tmp . DIRECTORY_SEPARATOR) !== 0) return;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($r, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { if ($f->isDir() && !$f->isLink()) @rmdir($f->getPathname()); else @unlink($f->getPathname()); }
    @rmdir($r);
}

/**
 * Copia un registro (.log, .txt) a $dest con su candado compartido, como lo escribe el sistema (FILE_APPEND | LOCK_EX):
 * así no se lleva un renglón a medio escribir. De a 1 MB: no lo carga entero en memoria, pese lo que pese.
 * Devuelve [bytes, hora] o null si no se pudo leer (y no deja nada en $dest). Si no se pudo escribir, excepción.
 */
function bs_afuera_copiar_texto($abs, $dest) {
    $fp = @fopen($abs, 'rb');
    if (!$fp) return null;
    $out = @fopen($dest, 'wb');
    if (!$out) { fclose($fp); throw new RuntimeException('sin lugar'); }
    $bloqueado = @flock($fp, LOCK_SH);
    $n = 0; $leer_mal = false; $escribir_mal = false;
    while (!feof($fp)) {
        $buf = fread($fp, 1048576);
        if ($buf === false) { $leer_mal = true; break; }
        if ($buf === '') break;
        if (fwrite($out, $buf) !== strlen($buf)) { $escribir_mal = true; break; }
        $n += strlen($buf);
    }
    $st = fstat($fp);
    if ($bloqueado) flock($fp, LOCK_UN);
    fclose($fp);
    if (!fclose($out)) $escribir_mal = true;
    if ($escribir_mal) { @unlink($dest); throw new RuntimeException('sin lugar'); }
    if ($leer_mal || !is_array($st)) { @unlink($dest); return null; }
    return [$n, (int)$st['mtime']];
}

/**
 * La copia de los datos: todos los .json y los registros que cambiaron hace poco. Con los candados de escritura
 * puestos se pasan a una carpeta de trabajo (es una foto: nadie está a mitad de guardar); los candados se sueltan
 * enseguida y el ZIP se arma desde esa foto, sin apurar a nadie y sin cargar todo en memoria. Un .json ilegible no
 * frena la copia: se usa su .bak si está sano y, si no, se saltea y queda anotado. Adentro va _copia.json con qué es,
 * cuándo, y la lista de los adjuntos que había (ruta, clave, bytes), para recuperar exactamente eso.
 * El ZIP de adentro guarda los archivos sin comprimir y se comprime entero al cerrarlo (bs_afuera_metodo).
 * Devuelve ['archivo' => ruta del ZIP cerrado, 'archivos' => n, 'bytes' => n, 'huella' => ..., 'adjuntos' => n,
 * 'saltados' => n, 'comprimido' => 'bzip2' | 'deflate' | 'no'].
 */
function bs_afuera_armar_datos() {
    $a = bs_afuera_ajustes();
    if (!bs_afuera_hay_contrasena()) throw new RuntimeException('sin contraseña');
    $d = bs_afuera_tmp();
    if ($d === null) throw new RuntimeException('sin lugar');
    @set_time_limit(300);
    $foto = $d . '/f-' . bin2hex(random_bytes(6));
    if (!@mkdir($foto, 0700)) throw new RuntimeException('sin lugar');
    try {
        $n = 0; $bytes = 0; $saltados = []; $inv = []; $rels = []; $horas = [];
        $candados = bs_afuera_candados();
        try {
            $todos = bs_afuera_archivos();
            $huella = bs_afuera_huella($todos);
            foreach ($todos as $f) {
                if ($f['clase'] === 'adjunto') { $inv[] = [$f['rel'], bs_afuera_clave($f, $a['sal']), $f['bytes']]; continue; }
                $dest = $foto . '/' . $f['rel'];
                if (!is_dir(dirname($dest)) && !@mkdir(dirname($dest), 0700, true)) throw new RuntimeException('sin lugar');
                if ($f['clase'] === 'texto') {
                    $copiado = bs_afuera_copiar_texto($f['abs'], $dest);
                    if ($copiado === null) { $saltados[] = $f['rel']; continue; }
                    list($largo, $hora) = $copiado; // la hora de lo que se copió (si se sumó un renglón recién, la nueva)
                } else {
                    $txt = @file_get_contents($f['abs']);
                    if ($txt === false || ($txt !== '' && json_decode($txt) === null && json_last_error() !== JSON_ERROR_NONE)) {
                        $txt = @file_get_contents($f['abs'] . '.bak'); // roto: se prueba con el .bak
                        if ($txt === false || (json_decode($txt) === null && json_last_error() !== JSON_ERROR_NONE)) { $saltados[] = $f['rel']; continue; }
                    }
                    if (@file_put_contents($dest, $txt) !== strlen($txt)) throw new RuntimeException('sin lugar');
                    $largo = strlen($txt); $hora = $f['t'];
                }
                @touch($dest, $hora);
                $rels[] = $f['rel'];
                $horas[$f['rel']] = $hora;
                $n++; $bytes += $largo;
            }
        } finally {
            foreach (array_reverse($candados) as $fp) bs_lock_release($fp);
        }
        $t = bs_afuera_ahora();
        // "horas": la hora de cada archivo, en segundos desde 1970 (la del ZIP depende del huso horario de cada
        // computadora): al recuperar, cada uno vuelve con la que tenía.
        $meta = ['version' => 1, 'sistema' => 'BlackStones', 'tipo' => 'datos', 'at' => date('c', $t), 'ver' => (string)$a['ver'],
            'archivos' => $n, 'bytes' => $bytes, 'saltados' => $saltados, 'huella' => $huella, 'adjuntos' => $inv, 'horas' => (object)$horas];
        // Adentro, cada archivo sin comprimir: se comprime todo junto al cerrar (los .json se parecen y así ocupan
        // mucho menos que comprimidos uno por uno).
        $int = $d . '/d-' . bin2hex(random_bytes(6)) . '.zip';
        $z = new ZipArchive();
        if ($z->open($int, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException('sin lugar');
        $bien = true;
        foreach ($rels as $rel) {
            if (!$z->addFile($foto . '/' . $rel, $rel) || !$z->setCompressionName($rel, ZipArchive::CM_STORE)) { $bien = false; break; }
        }
        $bien = $bien && $z->addFromString('_copia.json', json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
            && $z->setCompressionName('_copia.json', ZipArchive::CM_STORE);
        $bien = @$z->close() && $bien;
        if (!$bien) { @unlink($int); throw new RuntimeException('no se pudo armar la copia de datos'); }
    } finally {
        bs_afuera_vaciar($foto);
    }
    list($metodo, $nombre) = bs_afuera_metodo();
    list($archivo, $comprimido) = bs_afuera_cerrar_datos($int, $a['contrasena'], $metodo, $nombre);
    return ['archivo' => $archivo, 'ver' => (string)$a['ver'], 'archivos' => $n, 'bytes' => $bytes, 'huella' => $huella,
        'adjuntos' => count($inv), 'saltados' => count($saltados), 'comprimido' => $comprimido];
}

/** Los adjuntos que hay, para que GitHub vea cuáles le faltan: [[clave, bytes], ...]. Sin rutas: las claves no dicen nada. */
function bs_afuera_inventario() {
    $a = bs_afuera_ajustes();
    $l = [];
    foreach (bs_afuera_archivos() as $f) { if ($f['clase'] === 'adjunto') $l[] = [bs_afuera_clave($f, $a['sal']), $f['bytes']]; }
    return $l;
}

/**
 * Una tanda de adjuntos: los de esas claves que todavía están. GitHub pide de a poco (sabe cuánto pesa cada uno por
 * el inventario); si pide más de BS_AFUERA_TANDA_N archivos, o más de BS_AFUERA_TANDA bytes en más de un archivo, el
 * pedido se rechaza entero (InvalidArgumentException): no se recorta en silencio.
 * Devuelve ['archivo', 'incluidas' => [...], 'faltan' => [...], 'bytes']. "faltan": las pedidas que ya no están
 * (el archivo se borró o cambió desde el inventario).
 */
function bs_afuera_armar_adjuntos(array $claves) {
    $a = bs_afuera_ajustes();
    if (!bs_afuera_hay_contrasena()) throw new RuntimeException('sin contraseña');
    $pedidas = [];
    foreach ($claves as $k) {
        if (!is_string($k) || !preg_match('/^[0-9a-f]{32}$/', $k)) throw new InvalidArgumentException('clave mal escrita');
        $pedidas[$k] = true;
    }
    if (!$pedidas) throw new InvalidArgumentException('sin claves');
    if (count($pedidas) > BS_AFUERA_TANDA_N) throw new InvalidArgumentException('demasiados archivos en una tanda');
    $d = bs_afuera_tmp();
    if ($d === null) throw new RuntimeException('sin lugar');
    @set_time_limit(300);
    $mapa = [];
    foreach (bs_afuera_archivos() as $f) { if ($f['clase'] === 'adjunto') $mapa[bs_afuera_clave($f, $a['sal'])] = $f; }
    $incl = []; $faltan = []; $bytes = 0;
    foreach (array_keys($pedidas) as $k) {
        if (!isset($mapa[$k]) || !is_file($mapa[$k]['abs'])) { $faltan[] = $k; continue; }
        $incl[] = $k; $bytes += $mapa[$k]['bytes'];
    }
    if (count($incl) > 1 && $bytes > BS_AFUERA_TANDA) throw new InvalidArgumentException('demasiados bytes en una tanda');
    if (!$incl) return ['archivo' => null, 'ver' => (string)$a['ver'], 'incluidas' => [], 'faltan' => $faltan, 'bytes' => 0];
    $int = $d . '/a-' . bin2hex(random_bytes(6)) . '.zip';
    $z = new ZipArchive();
    if ($z->open($int, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException('sin lugar');
    $lista = [];
    foreach ($incl as $k) {
        $f = $mapa[$k];
        if (!$z->addFile($f['abs'], $f['rel'])) { @unlink($int); throw new RuntimeException('no se pudo armar la tanda'); }
        $ext = strtolower(pathinfo($f['rel'], PATHINFO_EXTENSION));
        if (in_array($ext, BS_AFUERA_COMPRIMIDOS, true)) $z->setCompressionName($f['rel'], ZipArchive::CM_STORE);
        $lista[] = [$f['rel'], $k, $f['bytes'], $f['t']]; // ruta, clave, bytes y hora (ver "horas" en la copia de datos)
    }
    $t = bs_afuera_ahora();
    $z->addFromString('_copia.json', json_encode(['version' => 1, 'sistema' => 'BlackStones', 'tipo' => 'adjuntos', 'at' => date('c', $t),
        'ver' => (string)$a['ver'], 'archivos' => $lista], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    if (!$z->close()) { @unlink($int); throw new RuntimeException('un archivo cambió mientras se armaba la tanda'); }
    return ['archivo' => bs_afuera_cerrar($int, $a['contrasena']), 'ver' => (string)$a['ver'], 'incluidas' => $incl, 'faltan' => $faltan, 'bytes' => $bytes];
}

// ============================================================
// El token de GitHub (OIDC)
// ============================================================

function bs_afuera_b64u($s) {
    $s = strtr((string)$s, '-_', '+/');
    $p = strlen($s) % 4;
    if ($p === 1) return null;
    if ($p) $s .= str_repeat('=', 4 - $p);
    $d = base64_decode($s, true);
    return $d === false ? null : $d;
}

function bs_afuera_der_largo($n) {
    if ($n < 128) return chr($n);
    $s = '';
    while ($n > 0) { $s = chr($n & 0xff) . $s; $n >>= 8; }
    return chr(0x80 | strlen($s)) . $s;
}

/** La llave pública RSA de un JWK (n y e) en PEM, para openssl. */
function bs_afuera_pem($n, $e) {
    $ent = function ($b) { $b = ltrim($b, "\0"); if ($b === '' || ord($b[0]) > 0x7f) $b = "\0" . $b; return "\x02" . bs_afuera_der_largo(strlen($b)) . $b; };
    $rsa = $ent($n) . $ent($e);
    $rsa = "\x30" . bs_afuera_der_largo(strlen($rsa)) . $rsa;
    $bits = "\x00" . $rsa;
    $bits = "\x03" . bs_afuera_der_largo(strlen($bits)) . $bits;
    $alg = "\x30\x0d\x06\x09\x2a\x86\x48\x86\xf7\x0d\x01\x01\x01\x05\x00"; // rsaEncryption
    $spki = "\x30" . bs_afuera_der_largo(strlen($alg . $bits)) . $alg . $bits;
    return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($spki), 64, "\n") . "-----END PUBLIC KEY-----\n";
}

/** Trae las llaves públicas de GitHub. Devuelve el arreglo de llaves o null. */
function bs_afuera_bajar_jwks() {
    $src = BS_AFUERA_JWKS;
    if (bs_afuera_prueba() && (string)getenv('BS_AFUERA_PRUEBA_JWKS') !== '') $src = (string)getenv('BS_AFUERA_PRUEBA_JWKS');
    $txt = null;
    if (bs_afuera_prueba() && $src !== '' && $src[0] === '/') {
        $txt = @file_get_contents($src);
    } elseif (function_exists('curl_init')) {
        $ch = curl_init($src);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 8,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; copia-afuera)', CURLOPT_HTTPHEADER => ['Accept: application/json']]);
        $txt = curl_exec($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($http !== 200) $txt = null;
    }
    $j = is_string($txt) ? json_decode($txt, true) : null;
    return is_array($j) && is_array($j['keys'] ?? null) && $j['keys'] ? $j['keys'] : null;
}

/**
 * Las llaves, guardadas una hora. $otra_vez: el token trae una llave que no está (GitHub cambió de llave). Para que un
 * token inventado no haga salir al servidor a internet en cada pedido, se vuelve a pedir como mucho cada 5 minutos.
 * Si GitHub no contesta, sirven las guardadas hasta una semana.
 */
function bs_afuera_jwks($otra_vez) {
    $c = bs_afuera_leer('jwks.json');
    $t = time();
    $edad = $t - intval($c['at'] ?? 0);
    $hay = is_array($c['keys'] ?? null) && $c['keys'];
    if ($hay && $edad >= 0 && $edad < 3600 && !$otra_vez) return $c['keys'];
    if ($t - intval($c['intento'] ?? 0) < 300 && $t >= intval($c['intento'] ?? 0)) return $hay && $edad < 7 * 86400 ? $c['keys'] : null;
    $k = bs_afuera_bajar_jwks();
    if ($k) { bs_afuera_escribir('jwks.json', ['at' => $t, 'intento' => $t, 'keys' => $k]); return $k; }
    $c['intento'] = $t;
    bs_afuera_escribir('jwks.json', $c);
    return $hay && $edad < 7 * 86400 ? $c['keys'] : null;
}

/** La llave pública de ese kid, en PEM, o null. Solo RSA de por lo menos 2048 bits, para firmar con RS256. */
function bs_afuera_llave($kid) {
    foreach ([false, true] as $otra_vez) {
        foreach ((array)bs_afuera_jwks($otra_vez) as $k) {
            if (!is_array($k) || ($k['kid'] ?? null) !== $kid || ($k['kty'] ?? '') !== 'RSA') continue;
            if (isset($k['use']) && $k['use'] !== 'sig') continue;
            if (isset($k['alg']) && $k['alg'] !== 'RS256') continue;
            $n = bs_afuera_b64u($k['n'] ?? ''); $e = bs_afuera_b64u($k['e'] ?? '');
            if (!$n || !$e || strlen(ltrim($n, "\0")) < 256) continue;
            return bs_afuera_pem($n, $e);
        }
    }
    return null;
}

/**
 * ¿Es el proceso de copia del repo privado? Devuelve [true, datos del token] o [false, por qué]. El porqué va al log
 * del servidor, nunca al que pide.
 */
function bs_afuera_token($jwt) {
    if (!is_string($jwt) || strlen($jwt) > 8192 || !preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/', $jwt)) return [false, 'forma'];
    list($h64, $p64, $s64) = explode('.', $jwt);
    $h = json_decode((string)bs_afuera_b64u($h64), true);
    $p = json_decode((string)bs_afuera_b64u($p64), true);
    $firma = bs_afuera_b64u($s64);
    if (!is_array($h) || !is_array($p) || !is_string($firma) || $firma === '') return [false, 'forma'];
    if (($h['alg'] ?? null) !== 'RS256') return [false, 'alg'];
    if (!is_string($h['kid'] ?? null) || $h['kid'] === '' || strlen($h['kid']) > 200) return [false, 'kid'];
    if (!function_exists('openssl_verify')) return [false, 'openssl'];
    $pem = bs_afuera_llave($h['kid']);
    if ($pem === null) return [false, 'llave'];
    if (openssl_verify($h64 . '.' . $p64, $firma, $pem, OPENSSL_ALGO_SHA256) !== 1) return [false, 'firma'];
    $t = bs_afuera_ahora(); $margen = 60;
    if (($p['iss'] ?? null) !== BS_AFUERA_ISS) return [false, 'iss'];
    $aud = $p['aud'] ?? null;
    if (!($aud === BS_AFUERA_AUD || (is_array($aud) && in_array(BS_AFUERA_AUD, $aud, true)))) return [false, 'aud'];
    if (!is_int($p['exp'] ?? null) || !is_int($p['iat'] ?? null)) return [false, 'fechas'];
    if ($p['exp'] <= $t - $margen) return [false, 'vencido'];
    if ($p['iat'] > $t + $margen) return [false, 'futuro'];
    if (isset($p['nbf']) && (!is_int($p['nbf']) || $p['nbf'] > $t + $margen)) return [false, 'nbf'];
    if ($p['exp'] - $p['iat'] > 3600) return [false, 'largo'];
    $r = bs_afuera_reglas();
    if ((string)($p['repository_id'] ?? '') !== BS_AFUERA_REPO_ID) return [false, 'repo_id'];
    if ((string)($p['repository_owner_id'] ?? '') !== BS_AFUERA_DUENO_ID) return [false, 'dueno_id'];
    if (($p['repository'] ?? null) !== BS_AFUERA_REPO) return [false, 'repo'];
    if (($p['ref'] ?? null) !== 'refs/heads/main') return [false, 'ref'];
    if (!in_array($p['workflow_ref'] ?? null, $r['workflows'], true)) return [false, 'workflow'];
    if (!in_array($p['event_name'] ?? null, $r['eventos'], true)) return [false, 'evento'];
    if (($p['runner_environment'] ?? null) !== 'github-hosted') return [false, 'runner'];
    return [true, $p];
}

// ============================================================
// El estado: cuándo salió la última copia
// ============================================================

/** ['ultima' => {...} | null, 'historial' => [...], 'pedido' => cuándo pidió GitHub por última vez, 'rechazo' => {...}] */
function bs_afuera_estado() {
    return bs_afuera_leer('estado.json');
}

/**
 * ¿Hace falta una copia? Sí, si no hubo ninguna con esta contraseña, si la última no es de hoy, si quedaron adjuntos
 * por subir, o si algo cambió (un dato o un adjunto) y la última tiene más de BS_AFUERA_RETOMAR (así, con trabajo en el día, sale
 * también la del mediodía y la de la tarde).
 */
function bs_afuera_hace_falta() {
    if (!bs_afuera_hay_contrasena()) return false;
    $a = bs_afuera_ajustes();
    $u = bs_afuera_estado()['ultima'] ?? null;
    if (!is_array($u) || ($u['ver'] ?? '') !== $a['ver']) return true;
    $t = bs_afuera_ahora();
    $at = strtotime((string)($u['at'] ?? ''));
    if (!$at || date('Y-m-d', $at) !== date('Y-m-d', $t)) return true;
    if (intval($u['faltan'] ?? 0) > 0) return true;
    return ($u['huella'] ?? '') !== bs_afuera_huella() && $t - $at >= BS_AFUERA_RETOMAR;
}

/** Anota que GitHub pidió algo (para saber si viene llamando). Como mucho una escritura por minuto. */
function bs_afuera_anotar_pedido() {
    $e = bs_afuera_estado();
    $t = bs_afuera_ahora();
    if ($t - intval(strtotime((string)($e['pedido'] ?? '')) ?: 0) < 60) return;
    $e['pedido'] = date('c', $t);
    bs_afuera_escribir('estado.json', $e);
}

/** Anota un pedido rechazado (sin el token). Como mucho una vez por minuto, también en el log del servidor. */
function bs_afuera_anotar_rechazo($por) {
    $e = bs_afuera_estado();
    $t = bs_afuera_ahora();
    if ($t - intval(strtotime((string)($e['rechazo']['at'] ?? '')) ?: 0) < 60) return;
    @error_log('copia-afuera: pedido rechazado (' . $por . ')');
    $e['rechazo'] = ['at' => date('c', $t), 'por' => (string)$por];
    bs_afuera_escribir('estado.json', $e);
}

/** GitHub avisa que guardó la copia. Solo números: cuántos archivos, cuántos bytes, cuántos faltan. */
function bs_afuera_confirmar(array $in) {
    $a = bs_afuera_ajustes();
    $ent = function ($k, $max = PHP_INT_MAX) use ($in) { $v = $in[$k] ?? 0; return is_numeric($v) ? max(0, min($max, intval($v))) : 0; };
    $huella = is_string($in['huella'] ?? null) && preg_match('/^[0-9a-f]{32}$/', $in['huella']) ? $in['huella'] : '';
    if (($in['ver'] ?? '') !== ($a['ver'] ?? null)) throw new RuntimeException('la contraseña cambió mientras se copiaba');
    $u = ['at' => date('c', bs_afuera_ahora()), 'ver' => (string)$a['ver'], 'huella' => $huella,
        'datos_bytes' => $ent('datos_bytes'), 'datos_archivos' => $ent('datos_archivos', 1000000),
        'subidos' => $ent('subidos', 1000000), 'subidos_bytes' => $ent('subidos_bytes'),
        'en_github' => $ent('en_github', 10000000), 'faltan' => $ent('faltan', 10000000)];
    $fp = @fopen(BS_AFUERA_DIR . '/.lock', 'c');
    if ($fp) flock($fp, LOCK_EX);
    $e = bs_afuera_estado();
    $e['ultima'] = $u;
    $h = is_array($e['historial'] ?? null) ? $e['historial'] : [];
    array_unshift($h, $u);
    $e['historial'] = array_slice($h, 0, 30);
    $ok = bs_afuera_escribir('estado.json', $e);
    if ($fp) { flock($fp, LOCK_UN); fclose($fp); }
    if (!$ok) throw new RuntimeException('no se pudo anotar');
    return $u;
}

/** Lo que ve Control. Nunca la contraseña. */
function bs_afuera_resumen() {
    $a = bs_afuera_ajustes();
    $e = bs_afuera_estado();
    $t = bs_afuera_ahora();
    $u = is_array($e['ultima'] ?? null) && ($e['ultima']['ver'] ?? '') === ($a['ver'] ?? null) ? $e['ultima'] : null;
    $ref = $u ? strtotime((string)$u['at']) : (isset($a['puesta']['at']) ? strtotime((string)$a['puesta']['at']) : 0);
    return [
        'repo' => BS_AFUERA_REPO,
        'puede' => bs_afuera_puede_cifrar(),
        'contrasena' => bs_afuera_hay_contrasena(),
        'puesta' => isset($a['puesta']) ? ['at' => (string)($a['puesta']['at'] ?? ''), 'por' => (string)($a['puesta']['por'] ?? '')] : null,
        'cambiada' => count((array)($a['cambios'] ?? [])) > 1,
        'ultima' => $u ? ['at' => $u['at'], 'datos_kb' => intval(round($u['datos_bytes'] / 1024)), 'subidos' => $u['subidos'],
            'en_github' => $u['en_github'], 'faltan' => $u['faltan']] : null,
        'atrasada' => bs_afuera_hay_contrasena() && $ref > 0 && $t - $ref > BS_AFUERA_ATRASO,
        'pedido' => (string)($e['pedido'] ?? ''),
        'min' => BS_AFUERA_MIN,
        'ahora' => date('c', $t),
    ];
}
