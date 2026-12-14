<?php
// ============================================================
// contratos.php — Relación-Contrato (lo administrativo de cada obra)
// BlackStones Marmolería
// ============================================================
// Un renglón por contrato: quién es el cliente, cuánto es el total y qué
// se cobró. Nace cuando el cliente dice "contrato" y se le coordina la
// medición, ANTES de que exista una ficha en el tablero.
//
// Guarda sus datos aparte (bs-data/contratos/contratos.json): no toca
// clientes/ ni tablero/. El enlace con el tablero es solo una referencia
// ("cliente_nro-sub"); la ficha del tablero la crea la página con los
// endpoints que ya existen (tablero-cargar.php, tablero.php).
//
// GET  → { ok, hoy, contratos: [ ... ] }   (los más nuevos primero)
// POST → body JSON con "accion":
//   crear          { nro, vendedor, fecha, cliente, contrato, procedencia,
//                    material, medidas, total_usd, total_ars, sena_monto, sena_moneda, sena_fecha,
//                    direccion, telefono, factura, muebles, bacha, bacha_modelo, medicion, nota }
//                  (son los campos de la planilla del dueño, 16/11/2026; "pileta" es bacha)
//   editar         { id, ...los mismos campos }
//   sena           { id, monto, moneda, fecha }      (monto 0 = sin seña)
//   pago           { id, fecha, monto, moneda, medio, nota }
//                  medio: "efectivo", "transferencia" o "punto_venta" (el posnet; dueño, 8/12/2026:
//                  "en nuevo pago, en el cómo, debemos agregar la opción punto de venta"). Otro valor queda vacío.
//                  La lista es cerrada y vive en _contratos.php (bs_contrato_medio).
//   borrar_pago    { id, pago_id }
//   editar_pago    { id, pago_id, fecha, monto, moneda, medio, cotizacion?, aplica?, antes: { fecha, monto, moneda, medio } }
//                  Corrige un pago ya cargado (dueño, 14/12/2026: "no me deja editar los pagos agregados post seña").
//                  Valida como "pago" y conserva el mismo id, así Control lo sigue como el mismo cobro (el tilde
//                  "Anotado" se cae si cambió, como con cualquier cobro). "antes" es el pago como lo vio la ventana:
//                  si mientras tanto cambió en otra pantalla, no se pisa (409). Lo que el pedido no trae (la nota)
//                  queda como estaba, y el dólar que tenía no cambia por corregirlo (ver "editar_pago", más abajo).
//   borrar         { id }
//   enlazar        { id, cliente_nro, sub }           (la ficha ya existe en el tablero)
//   desenlazar     { id }
//   prueba         {}                                 (carga 3 renglones de prueba)
// GET ?verificar=0042 → { ok, presup }  (¿existe ese N° en Presupuestos? solo informa)
// GET ?enlace=0042-1  → { ok, contrato }  (el contrato enlazado con esa ficha del tablero, o null)
// GET ?papelera=1     → { ok, dias, contratos }  (los borrados que todavía se pueden recuperar)
// GET ?historia=<id>  → { ok, historia, archivada }  (el historial del tablero de la obra ARCHIVADA de ese contrato;
//                       el de una ficha viva lo manda el tablero. Dueño, 10/12/2026: "veo que los archivados pierden
//                       su historial desplegable de tablero, en la ficha de relación-contrato")
//   restaurar          { id }                         (saca un contrato de la papelera)
//   restaurar_enlazado { cliente_nro, sub }           (ídem, por la ficha con la que estaba enlazado)
//   mudar_enlazado { de:{cliente_nro,sub}, a:{cliente_nro,sub} }  (el tablero avisa que la ficha cambió de N°: el contrato la sigue y toma ese N°)
//   de_ficha       { cliente_nro, sub }               (el tablero avisa que cambió la seña, la nota o un dato compartido de esa ficha: su contrato los toma)
//   de_fichas      {}                                 (lo mismo para todos los contratos enlazados; lo pide esta página al abrirse)
//
// LA SEÑA Y LA NOTA DE LA FICHA PASAN AL CONTRATO (dueño, 19/11/2026; cambia la regla del 17/11 de
// "no se pisan nunca"). El servidor lee la ficha él mismo: nadie le dicta un monto por el pedido.
// Qué pasa y qué no, en bs_contrato_traer().
//
// LO QUE LA FICHA Y SU CONTRATO COMPARTEN SE CAMBIA EN LOS DOS LADOS (dueño, 11/12/2026: "que se pueda hacer
// bidireccionalmente, siempre con confirmación; y que el único donde no se pueda cambiar sea desde calendario").
// Nombre, teléfono, dirección, material y pileta viven en la ficha. Desde el contrato, la página se los manda
// a la ficha antes de guardar (tablero-editar.php y la acción "bacha" del tablero). Desde el tablero, la copia
// que guarda el contrato sigue a la ficha: bs_contrato_seguir_datos(). La confirmación la piden las dos
// pantallas; el calendario no los cambia porque su ventana no ofrece cómo (es una regla de la pantalla: el
// servidor no sabe desde dónde llega un pedido).
//
// LAS NOTAS SE VEN EN LOS DOS LADOS (dueño, 25/11/2026). La de la ficha ya llegaba al contrato como
// el renglón "Tablero: ..."; ahora, si se borra en la ficha, ese renglón se va. La del contrato se
// ve en la ficha del tablero como "Contrato: ...": el tablero la pide con GET ?enlaces=1 → "notas",
// que sale de bs_contrato_nota_propia() y no se guarda en la ficha (borrada acá, allá deja de verse).
//
// PAPELERA (30 días, decisión del dueño 16/11/2026): borrar un contrato no lo destruye. Pasa a
// "papelera" dentro del mismo archivo, con sus pagos, y su presupuesto adjunto queda en disco.
// A los 30 días se borra de verdad. Los renglones de prueba no pasan por la papelera.
//   borrar_enlazado { cliente_nro, sub }              (borra el contrato enlazado con esa ficha)
//
// Enlazados, la ficha se borra en los dos lados (regla del dueño, 16/11/2026): borrar el
// contrato borra la ficha del tablero (lo hace la página) y borrar la ficha del tablero
// borra el contrato (el tablero llama a borrar_enlazado; si Relación-Contrato no existe,
// esa llamada falla y el tablero sigue como si nada).
//
// El PDF o Excel del presupuesto se sube y se baja por contratos-adjunto.php.
// Un contrato queda VERIFICADO solo cuando tiene ese archivo adjunto.
//   borrar_prueba  {}                                 (borra todos los de prueba)
// ============================================================

require_once __DIR__ . '/_contratos.php';
require_once __DIR__ . '/_auth.php';
// Para listar las fotos y planos de la ficha enlazada (bs_tablero_adjuntos). Solo se usa para leer;
// si el archivo no está, los contratos salen sin fotos y todo lo demás anda igual.
if (is_file(__DIR__ . '/_tablero.php')) require_once __DIR__ . '/_tablero.php';

// Ver: administradores y operadores. Cambiar: solo administradores, salvo lo que el tablero
// dispara al borrar, recuperar o cambiarle el N° a una ficha enlazada (borrar_enlazado /
// restaurar_enlazado / mudar_enlazado),
// que lo puede quien opera el tablero.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    bs_require_permiso('contratos');
} else {
    $bs_pre = json_decode((string)@file_get_contents('php://input'), true);
    $bs_acc = is_array($bs_pre) ? (string)($bs_pre['accion'] ?? '') : '';
    // los renglones de prueba son de mantenimiento: solo administradores (el Operador edita contratos desde el 18/11/2026)
    bs_require_permiso(in_array($bs_acc, ['borrar_enlazado', 'restaurar_enlazado', 'mudar_enlazado', 'nro_de_ficha', 'de_ficha'], true) ? 'tablero_operar' : (in_array($bs_acc, ['prueba', 'borrar_prueba'], true) ? 'mantenimiento' : 'contratos_editar'));
}
bs_check_csrf();
bs_ensure_dirs();

function bs_contrato_texto($body, $campo, $max, $etiqueta) {
    $v = trim(preg_replace('/\s+/u', ' ', (string)($body[$campo] ?? '')));
    if (mb_strlen($v) > $max) bs_error($etiqueta . ' demasiado largo');
    return $v;
}

function bs_contrato_monto($body, $campo, $etiqueta) {
    $v = $body[$campo] ?? 0;
    if ($v === '' || $v === null) $v = 0;
    if (!is_numeric($v)) bs_error($etiqueta . ': tiene que ser un número');
    $v = round(floatval($v), 2);
    if ($v < 0 || $v > 999999999999) bs_error($etiqueta . ': monto fuera de rango');
    return $v;
}

// La nota como se guarda: con sus renglones, los espacios de más juntados, nunca más de un renglón en blanco
// seguido y sin blancos en las puntas. La usan el guardado y la cuenta de la nota que cambió mientras la ventana del
// contrato estaba abierta (bs_contrato_nota_unir).
function bs_contrato_nota_normal($nota) {
    $nota = str_replace(["\r\n", "\r"], "\n", (string)$nota);
    return trim(preg_replace('/\n{3,}/', "\n\n", preg_replace('/[ \t]+/u', ' ', $nota)));
}

// El N° de presupuesto como se guarda: 0042, o 0042-2 si tiene versiones. Vacío si no hay; null si no tiene forma de número.
function bs_contrato_nro_forma($nro) {
    $nro = trim((string)$nro);
    if ($nro === '') return '';
    if (!preg_match('/^#?\s*(\d{1,6})(?:\s*-\s*(\d{1,3}))?$/', $nro, $m)) return null;
    return str_pad((string)intval($m[1]), 4, '0', STR_PAD_LEFT) . (isset($m[2]) ? '-' . intval($m[2]) : '');
}

// Los campos que se escriben a mano en el renglón (alta y edición).
function bs_contrato_campos($body) {
    $c = [];
    $c['cliente']   = bs_contrato_texto($body, 'cliente', 120, 'Cliente');
    $c['telefono']  = bs_contrato_tel(bs_contrato_texto($body, 'telefono', 60, 'Teléfono'));
    $c['direccion'] = bs_contrato_texto($body, 'direccion', 200, 'Dirección');
    $c['material']  = bs_contrato_texto($body, 'material', 200, 'Material');
    // La nota es el lugar de los detalles: larga y con sus renglones.
    $nota = bs_contrato_nota_normal($body['nota'] ?? '');
    if (mb_strlen($nota) > 4000) bs_error('La nota es muy larga (máximo 4000 caracteres)');
    $c['nota'] = $nota;
    $c['vendedor']  = bs_contrato_texto($body, 'vendedor', 60, 'Vendedor');
    $c['contrato']  = bs_contrato_texto($body, 'contrato', 80, 'Contrato');
    // "Ctto paralelo" ya no existe (dueño, 10/12/2026: "elimina este concepto de ctto paralelo"): no se recibe ni se
    // manda a ninguna pantalla. Lo que un contrato ya tenía anotado no se borra del archivo: queda ahí, sin uso.
    $c['procedencia'] = bs_contrato_procedencia(bs_contrato_texto($body, 'procedencia', 80, 'Procedencia')); // una opción vieja (pestaña sin recargar) entra con su nombre nuevo
    $c['medidas']   = bs_contrato_texto($body, 'medidas', 300, 'Medidas');
    $v = (string)($body['factura'] ?? '');
    $c['factura'] = in_array($v, ['si', 'no', 'cf'], true) ? $v : ''; // cf = consumidor final
    $v = (string)($body['muebles'] ?? '');
    $c['muebles'] = in_array($v, ['si', 'no'], true) ? $v : '';
    // "Se retira" (dueño, 4/12/2026): el cliente pasa a buscar la mesada. El selector vive acá, en el contrato,
    // y de acá viaja a la ficha enlazada (lo manda la página, con la accion "retira" del tablero).
    // Solo se toca si el pedido lo trae: una pestaña vieja, o un guardado que no sabe de este dato
    // (desenlazar copia lo operativo y nada más), no se lo saca a un contrato que ya lo tiene.
    if (array_key_exists('retira', $body)) $c['retira'] = in_array((string)$body['retira'], ['si', 'no'], true) ? (string)$body['retira'] : '';
    // Fecha del contrato: si no viene, hoy.
    $f = trim((string)($body['fecha'] ?? ''));
    if ($f === '') $f = date('Y-m-d');
    if (!bs_contrato_fecha_ok($f)) bs_error('Fecha del contrato inválida');
    $c['fecha'] = $f;
    if ($c['cliente'] === '') bs_error('Falta el nombre del cliente.');

    // N° de presupuesto: no es obligatorio, pero si está tiene que tener forma de número.
    $nro = bs_contrato_nro_forma($body['nro'] ?? '');
    if ($nro === null) bs_error('El N° de presupuesto va como 0042, o 0042-2 si tiene versiones.');
    $c['nro'] = $nro;

    $bacha = (string)($body['bacha'] ?? '');
    $c['bacha'] = in_array($bacha, ['nuestra', 'cliente', 'no'], true) ? $bacha : '';
    // El modelo se guarda si la pileta es nuestra o del cliente (dueño, 7/12/2026: "necesito poder modificar el color
    // y modelo de la pileta desde relación de contrato"). Hasta ese día el contrato lo guardaba solo si era nuestra;
    // el tablero ya lo anotaba en los dos casos ("si es del cliente, si se sabe"). Con "no lleva" no hay modelo.
    $c['bacha_modelo'] = in_array($c['bacha'], ['nuestra', 'cliente'], true) ? bs_contrato_texto($body, 'bacha_modelo', 80, 'Modelo de bacha') : '';

    $med = trim((string)($body['medicion'] ?? ''));
    if ($med !== '' && !bs_contrato_fecha_ok($med)) bs_error('Fecha de medición inválida');
    $c['medicion'] = $med;

    $c['total_usd'] = bs_contrato_monto($body, 'total_usd', 'Total en dólares');
    $c['total_ars'] = bs_contrato_monto($body, 'total_ars', 'Total en pesos');
    // Una seña que llega sin fecha: en un contrato nuevo es del día del contrato (son el mismo día); en uno que
    // ya existe se resuelve al guardar, que es donde se sabe si ya tenía seña (ver "editar"). Y la regla de las
    // dos fechas (el día de la seña marca el día del contrato) también se aplica al guardar: "crear" y "editar".
    $bs_sf = trim((string)($body['sena_fecha'] ?? ''));
    $c['sena'] = bs_contrato_sena($body['sena_monto'] ?? 0, $body['sena_moneda'] ?? '', $bs_sf !== '' ? $bs_sf : $c['fecha'], $body['sena_cotizacion'] ?? '', $body['sena_aplica'] ?? '',
        array_key_exists('sena_medio', $body) ? $body['sena_medio'] : null); // cómo se pagó: solo si el pedido lo trae
    // De dónde salió la cotización de la seña: del "Dólar del día" (automática) o escrita a mano. Se guarda para que
    // la ventana la muestre como se eligió (dueño, 9/12/2026: "debe estar seleccionado como default el dólar automático
    // del día en la seña"; hasta ese día se guardaba solo el número, y al volver a abrir siempre decía "Manual").
    if (is_array($c['sena']) && floatval($c['sena']['cotizacion'] ?? 0) > 0 && array_key_exists('sena_cot_modo', $body)) $c['sena']['cot_auto'] = ((string)$body['sena_cot_modo'] === 'dia');
    return $c;
}

/**
 * Cotización de un cobro. Hace falta cuando se cobra en una moneda y se descuenta de un total
 * en la otra (lo habitual: contrato en pesos, pago en dólares). "aplica" es de qué total se
 * descuenta.
 * Si es la misma moneda del cobro, la cotización es opcional (dueño, 8/12/2026: una seña en pesos más
 * grande que el total en pesos, con el resto del contrato en dólares, quedaba "a favor": "no debería
 * ser así"). Cuando viene, quiere decir que el cobro cubre primero lo que falta en su moneda y lo que
 * sobra se descuenta de la otra con esa cotización. Cuánto va a cada total no se guarda: lo calcula
 * la página cada vez (repartir(), en relacion-contrato.php), así el reparto sigue al total si cambia.
 * Sin cotización, un cobro en su misma moneda queda como siempre.
 * Devuelve ['cotizacion' => float|0, 'aplica' => 'USD'|'ARS'].
 */
function bs_contrato_cambio($moneda, $cotizacion, $aplica, $etiqueta) {
    $aplica = ($aplica === 'USD' || $aplica === 'ARS') ? $aplica : $moneda;
    $falta = ($cotizacion === '' || $cotizacion === null || !is_numeric($cotizacion));
    if ($aplica === $moneda && ($falta || floatval($cotizacion) <= 0)) return ['cotizacion' => 0, 'aplica' => $moneda];
    if ($falta) bs_error($etiqueta . ': falta la cotización del dólar.');
    $cot = round(floatval($cotizacion), 2);
    if ($cot < 1 || $cot > 1000000) bs_error($etiqueta . ': la cotización del dólar no parece correcta.');
    return ['cotizacion' => $cot, 'aplica' => $aplica];
}

// $medio: cómo se pagó la seña (dueño, 9/12/2026: "la seña recibida debo marcar si fue efectivo, efectivo USD,
// transferencia, punto de venta"). Es la misma lista cerrada de los pagos (bs_contrato_medio). Vacío es "sin anotar".
// En dólares solo existe el efectivo, igual que en "Nuevo pago". Con null el dato no viene en el pedido: no se
// escribe, y quien guarda decide si conserva el que la seña ya tenía (bs_contrato_sena_completar).
function bs_contrato_sena($monto, $moneda, $fecha, $cotizacion = '', $aplica = '', $medio = null) {
    if ($monto === '' || $monto === null) $monto = 0;
    if (!is_numeric($monto)) bs_error('Seña: tiene que ser un número');
    $monto = round(floatval($monto), 2);
    if ($monto < 0 || $monto > 999999999) bs_error('Seña: monto fuera de rango');
    if ($monto <= 0) return null;
    $fecha = trim((string)$fecha);
    if ($fecha === '' || !bs_contrato_fecha_ok($fecha)) $fecha = date('Y-m-d');
    $moneda = ($moneda === 'USD') ? 'USD' : 'ARS';
    $s = array_merge(['monto' => $monto, 'moneda' => $moneda, 'fecha' => $fecha], bs_contrato_cambio($moneda, $cotizacion, $aplica, 'Seña'));
    if ($medio !== null) {
        $m = bs_contrato_medio(is_scalar($medio) ? (string)$medio : '');
        $s['medio'] = ($moneda === 'USD' && $m !== 'efectivo') ? '' : $m;
    }
    return $s;
}

// Lo que una seña conserva de la que el contrato ya tenía, y el dólar de su día (9/12/2026).
//   - "Cómo se pagó" (medio): si el pedido no lo trae (una pestaña vieja, la seña que llega del tablero, que no sabe
//     cómo se pagó), queda el que tenía, mientras siga siendo la misma moneda.
//   - La nota de la seña (solo la trae la carga de la planilla): se conserva siempre.
//   - De dónde salió la cotización (cot_auto: del "Dólar del día" o a mano): se conserva mientras el número no cambie.
//   - El dólar del día de la seña (dolar_dia), que es con el que se pesifica el total de un contrato en dólares
//     (bs_contrato_pesificado): el servidor lo anota solo cuando la seña es de hoy, el único día del que sabe el
//     dólar. Si la seña sigue siendo del mismo día, se conserva el que ya tenía. No se muestra en ninguna pantalla.
function bs_contrato_sena_completar($nueva, $vieja) {
    if (!is_array($nueva)) return $nueva;
    $v = is_array($vieja) ? $vieja : [];
    if (!array_key_exists('medio', $nueva)) {
        $m = bs_contrato_medio((string)($v['medio'] ?? ''));
        if ($m !== '' && ((($v['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS') === $nueva['moneda']) $nueva['medio'] = $m;
    }
    if (!isset($nueva['nota']) && trim((string)($v['nota'] ?? '')) !== '') $nueva['nota'] = (string)$v['nota'];
    // Si la cotización es la misma que tenía y el pedido no dice de dónde salió, sigue siendo lo que era (automática o a mano).
    $bs_cot = round(floatval($nueva['cotizacion'] ?? 0), 2);
    $bs_misma_cot = $bs_cot > 0 && abs(floatval($v['cotizacion'] ?? 0) - $bs_cot) < 0.005;
    $bs_lo_dice = array_key_exists('cot_auto', $nueva);
    if (!$bs_lo_dice && isset($v['cot_auto']) && $bs_misma_cot) $nueva['cot_auto'] = !empty($v['cot_auto']);
    // DE QUÉ DÍA ES LA COTIZACIÓN (dueño, 10/12/2026: dos señas del 2/11 decían "Dólar del día · 1.565" y "· 1.575";
    // la segunda había tomado el dólar del día en que se cargó). "Dólar del día" es el oficial venta del día de la
    // seña, y cot_dia lo deja dicho: es ese día solo si el servidor puede dar fe. Da fe cuando la seña es de hoy (se
    // tomó hoy), cuando ya la tenía anotada así y no cambiaron ni el número ni el día, o cuando el número es el
    // oficial venta que tiene anotado de ese día (_dolar.php; acá no se sale a buscarlo). Si no puede, cot_dia no
    // se escribe y la ventana del contrato lo decide al abrir, comparando con el dólar de ese día: una pestaña
    // vieja que mande el dólar de hoy para una seña de otro día no queda anotada como "la de su día".
    unset($nueva['cot_dia']);
    if ($bs_cot > 0 && !empty($nueva['cot_auto'])) {
        $bs_f = (string)$nueva['fecha'];
        $bs_ya = $bs_misma_cot && (string)($v['cot_dia'] ?? '') === $bs_f && (string)($v['fecha'] ?? '') === $bs_f;
        $bs_d = (!$bs_ya && $bs_f !== date('Y-m-d') && function_exists('bs_dolar_de')) ? bs_dolar_de($bs_f, false) : null;
        if ($bs_ya || $bs_f === date('Y-m-d') || ($bs_d && abs($bs_d['venta'] - $bs_cot) < 0.005)) $nueva['cot_dia'] = $bs_f;
    }
    $d = round(floatval($v['dolar_dia'] ?? 0), 2);
    if ($d > 0 && (string)($v['fecha'] ?? '') === (string)$nueva['fecha']) $nueva['dolar_dia'] = $d;
    elseif ((string)$nueva['fecha'] === date('Y-m-d') && ($d = bs_dolar_del_dia()) > 0) $nueva['dolar_dia'] = $d;
    return $nueva;
}

// ¿Es la misma seña? Cuentan el monto, la moneda, el día, la cotización y cómo se pagó. Sin seña es lo mismo que sin seña.
function bs_contrato_sena_igual($a, $b) {
    $f = function ($s) {
        if (!is_array($s) || !(floatval($s['monto'] ?? 0) > 0)) return null;
        $cot = round(floatval($s['cotizacion'] ?? 0), 2);
        $medio = $s['medio'] ?? '';
        return [round(floatval($s['monto']), 2), (($s['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS', (string)($s['fecha'] ?? ''), $cot > 0 ? $cot : 0.0, bs_contrato_medio(is_scalar($medio) ? (string)$medio : '')];
    };
    $x = $f($a); $y = $f($b);
    if ($x === null || $y === null) return $x === $y;
    return abs($x[0] - $y[0]) < 0.005 && $x[1] === $y[1] && $x[2] === $y[2] && abs($x[3] - $y[3]) < 0.005 && $x[4] === $y[4];
}

// LA NOTA QUE CAMBIÓ EN OTRA PANTALLA MIENTRAS LA VENTANA DEL CONTRATO ESTABA ABIERTA (12/12/2026). $base: la nota con
// la que se abrió la ventana; $ahora: la guardada, que cambió mientras tanto (casi siempre el renglón "Tablero: ..."
// de la ficha, que llega solo); $nueva: la que manda la ventana. Queda la de la ventana, sin los renglones que afuera
// se sacaron y con los que afuera se agregaron, al final. Se compara renglón por renglón, sin mayúsculas ni espacios de más.
function bs_contrato_nota_unir($base, $ahora, $nueva) {
    $clave = function ($l) { return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $l))); };
    $hay = function ($t) use ($clave) { $s = []; foreach (explode("\n", $t) as $l) { $k = $clave($l); if ($k !== '') $s[$k] = true; } return $s; };
    $B = $hay($base); $A = $hay($ahora);
    $out = []; $ya = [];
    foreach (explode("\n", $nueva) as $l) {
        $k = $clave($l);
        if ($k !== '' && isset($B[$k]) && !isset($A[$k])) continue; // afuera se sacó
        $out[] = $l;
        if ($k !== '') $ya[$k] = true;
    }
    foreach (explode("\n", $ahora) as $l) {
        $k = $clave($l);
        if ($k === '' || isset($B[$k]) || isset($ya[$k])) continue; // ya estaba al abrir, o la ventana ya lo tiene
        $out[] = $l;
        $ya[$k] = true;
    }
    return bs_contrato_nota_normal(implode("\n", $out));
}

function bs_contrato_salida($c) {
    global $BS_CONTRATO_VENDEDORES, $BS_CONTRATO_PROCEDENCIAS;
    // Los renglones de prueba cargados antes de que existieran las listas traían el vendedor
    // "Prueba" y procedencias inventadas: no son de la lista, así que salen vacíos.
    // La procedencia sale con el nombre de hoy (dos opciones desde el 20/11/2026): lo guardado con uno de
    // los cinco nombres de antes se traduce acá, sin tocar el archivo.
    $c['procedencia'] = bs_contrato_procedencia($c['procedencia'] ?? '');
    if (!empty($c['prueba'])) {
        if (!in_array((string)($c['vendedor'] ?? ''), $BS_CONTRATO_VENDEDORES, true)) $c['vendedor'] = '';
        if (!in_array((string)($c['procedencia'] ?? ''), $BS_CONTRATO_PROCEDENCIAS, true)) $c['procedencia'] = '';
    }
    $s = [
        'id'           => (string)$c['id'],
        'creado'       => (string)($c['creado'] ?? ''),
        'fecha'        => (string)($c['fecha'] ?? substr((string)($c['creado'] ?? ''), 0, 10)),
        'vendedor'     => (string)($c['vendedor'] ?? ''),
        'contrato'     => (string)($c['contrato'] ?? ''),
        'procedencia'  => (string)($c['procedencia'] ?? ''),
        'medidas'      => (string)($c['medidas'] ?? ''),
        'factura'      => (string)($c['factura'] ?? ''),
        'muebles'      => (string)($c['muebles'] ?? ''),
        'retira'       => in_array((string)($c['retira'] ?? ''), ['si', 'no'], true) ? (string)$c['retira'] : '',   // la mesada se retira: si / no / sin marcar
        'cliente'      => (string)($c['cliente'] ?? ''),
        'telefono'     => (string)($c['telefono'] ?? ''),
        'direccion'    => (string)($c['direccion'] ?? ''),
        'nro'          => (string)($c['nro'] ?? ''),
        'material'     => (string)($c['material'] ?? ''),
        'bacha'        => (string)($c['bacha'] ?? ''),
        'bacha_modelo' => (string)($c['bacha_modelo'] ?? ''),
        'medicion'     => (string)($c['medicion'] ?? ''),
        'total_usd'    => floatval($c['total_usd'] ?? 0),
        'total_ars'    => floatval($c['total_ars'] ?? 0),
        // sin 'dolar_dia': el dólar del día de la seña es solo una cuenta del servidor, no se le manda a ninguna pantalla
        'sena'         => bs_contrato_sena_salida($c['sena'] ?? null),
        'pagos'        => array_values(is_array($c['pagos'] ?? null) ? $c['pagos'] : []),
        // El dólar del contrato: el de su seña (dueño, 10/12/2026). 0 si no se sabe. Con él se convierten los pagos.
        'dolar'        => bs_contrato_dolar($c),
        'nota'         => (string)($c['nota'] ?? ''),
        'prueba'       => !empty($c['prueba']),
        'enlace'       => is_array($c['enlace'] ?? null) ? $c['enlace'] : null,
        // Qué pasó con la ficha enlazada: 'viva', 'archivada', 'papelera' o 'no_existe' ('' si no hay enlace).
        'ficha'        => ($bs_ficha = bs_contrato_ficha_estado($c['enlace'] ?? null, $bs_cot, $bs_cli)),
        // Las fotos y planos de esa ficha (plano, bacha, entrega): se ven también desde el contrato.
        'adjuntos'     => bs_contrato_adjuntos($c['enlace'] ?? null, $bs_ficha),
        // El presupuesto adjunto: con archivo, el contrato está verificado.
        'archivo'      => bs_contrato_archivo($c),
        // Si el N° existe en Presupuestos (solo informa; no verifica).
        'presup'       => bs_contrato_presup((string)($c['nro'] ?? '')),
    ];
    // ¿La ficha tiene una seña, una nota o un dato compartido que este contrato todavía no miró? La página pide "de_fichas".
    $s['traer'] = false;
    if ($s['ficha'] === 'viva') {
        $bs_obra = bs_contrato_obra($c['enlace']);
        $s['traer'] = bs_contrato_traer($c, $bs_obra, bs_contrato_ficha_datos($bs_cli, $bs_cot, $bs_obra))[1];
    }
    // Sin permiso para ver la plata, los montos no salen del servidor.
    if (!auth_puede('contratos_plata')) {
        $s['total_usd'] = 0; $s['total_ars'] = 0; $s['sena'] = null; $s['pagos'] = []; $s['dolar'] = 0;
        $s['nota'] = auth_tapar_plata($s['nota']); // la nota es texto libre: se le tapan los montos
        if (is_array($s['presup'])) { $s['presup']['total_usd'] = 0; $s['presup']['total_ars'] = 0; }
    }
    return $s;
}

/**
 * La seña como sale del servidor: sin 'dolar_dia' (es solo una cuenta del servidor) y diciendo de qué día es su
 * cotización (cot_dia) cuando se sabe. Las guardadas el 9 y el 10/12/2026 con "Dólar del día" todavía no anotaban
 * cot_dia: si ese día el servidor anotó el dólar de la seña y es el mismo número, la cotización es la de su día.
 * No se escribe nada: es solo cómo se muestra.
 */
function bs_contrato_sena_salida($s) {
    if (!is_array($s) || !(floatval($s['monto'] ?? 0) > 0)) return null;
    $cot = round(floatval($s['cotizacion'] ?? 0), 2);
    if ($cot > 0 && !empty($s['cot_auto']) && empty($s['cot_dia']) && abs(round(floatval($s['dolar_dia'] ?? 0), 2) - $cot) < 0.005) $s['cot_dia'] = (string)($s['fecha'] ?? '');
    return array_diff_key($s, ['dolar_dia' => 1]);
}

/**
 * ¿Existe ese N° en Presupuestos? Solo lee clientes/NNNN.json; no lo modifica.
 * Devuelve null si no hay N°; si no, ['existe', 'cliente_nro', 'sub', 'cliente', 'total_usd', 'total_ars', 'versiones', 'detalle'].
 */
function bs_contrato_presup($nro) {
    if (!preg_match('/^(\d{1,6})(?:-(\d{1,3}))?$/', $nro, $m)) return null;
    $n = str_pad((string)intval($m[1]), 4, '0', STR_PAD_LEFT);
    $pedido = isset($m[2]) ? intval($m[2]) : 0;
    $no = ['existe' => false, 'cliente_nro' => $n, 'sub' => $pedido];
    $cli = bs_read_json(BS_CLIENTES_DIR . '/' . $n . '.json');
    $cots = is_array($cli) ? ($cli['cotizaciones'] ?? []) : [];
    if (!is_array($cots) || !$cots) return $no;
    $cot = null;
    foreach ($cots as $x) {
        // eliminado de Presupuestos (a mano o por los 180 días): para Presupuestos ya no existe
        if (!empty($x['fuera_de_presupuestos']) && ($x['estado'] ?? '') !== 'entregado') continue;
        if (($x['estado'] ?? '') === 'papelera') continue; // ficha en la papelera del tablero
        if (!empty($x['manual']) && ($x['estado'] ?? '') === 'aprobado') continue; // ficha a mano: no es un presupuesto
        $s = intval($x['sub'] ?? 0);
        if ($pedido ? $s === $pedido : ($cot === null || $s > intval($cot['sub'] ?? 0))) $cot = $x;
    }
    if ($cot === null) return $no;
    $tot = $cot['presupuesto']['totales'] ?? [];
    return [
        'existe'      => true,
        'cliente_nro' => $n,
        'sub'         => intval($cot['sub'] ?? 0),
        'cliente'     => (string)($cli['cliente']['nombre'] ?? ''),
        'total_usd'   => floatval($tot['usd'] ?? 0),
        'total_ars'   => floatval($tot['ars'] ?? 0),
        'versiones'   => count($cots),
        'detalle'     => empty($cot['manual']) && isset($cot['presupuesto']) && is_array($cot['presupuesto']),
    ];
}

/**
 * Dónde está hoy la ficha con la que el contrato está enlazado. Solo lee clientes/NNNN.json.
 * 'viva' (en el tablero) · 'archivada' (entregada) · 'papelera' · 'no_existe' (borrada, o le cambiaron el N°).
 */
function bs_contrato_ficha_estado($enlace, &$cot = null, &$cliente = null) {
    $cot = null; // la cotización de esa ficha en clientes/NNNN.json, para quien la necesite (el historial de una archivada)
    $cliente = null; // y los datos de su cliente (nombre, celular, dirección), para los datos que comparte con el contrato
    if (!is_array($enlace)) return '';
    $cli = bs_read_json(BS_CLIENTES_DIR . '/' . str_pad((string)intval($enlace['cliente_nro'] ?? 0), 4, '0', STR_PAD_LEFT) . '.json');
    if (is_array($cli) && is_array($cli['cliente'] ?? null)) $cliente = $cli['cliente'];
    foreach ((array)(is_array($cli) ? ($cli['cotizaciones'] ?? []) : []) as $x) {
        if (intval($x['sub'] ?? 0) !== intval($enlace['sub'] ?? 0)) continue;
        $cot = $x;
        $e = (string)($x['estado'] ?? '');
        if ($e === 'aprobado') return 'viva';
        if ($e === 'entregado') return 'archivada';
        if ($e === 'papelera') return 'papelera';
        return 'no_existe'; // el presupuesto existe, pero ya no es una obra del tablero
    }
    return 'no_existe';
}

/**
 * Las fotos y planos de la ficha enlazada (plano, bacha, entrega), para verlas desde el contrato
 * (dueño, 25/11/2026: "lo debo poder ver en la ficha de Relación-Contrato también").
 * Es solo la lista, y solo para mirar: [{id, tipo, pdf, link, at}]. El archivo lo entrega
 * tablero-adjunto.php con su propio permiso, así que la lista sale únicamente para quien puede
 * ver el tablero. Hay lista mientras la ficha exista con sus adjuntos: viva o archivada (una
 * archivada los guarda un año). De una ficha en la papelera no sale nada.
 */
function bs_contrato_adjuntos($enlace, $estado) {
    if (!in_array($estado, ['viva', 'archivada'], true)) return [];
    if (!function_exists('bs_tablero_adjuntos') || !auth_puede('tablero')) return [];
    $obra = bs_contrato_obra($enlace);
    if (!is_array($obra)) return [];
    $out = [];
    foreach (bs_tablero_adjuntos($obra) as $a) {
        $at = substr((string)$a['at'], 0, 10);
        $out[] = ['id' => $a['id'], 'tipo' => $a['tipo'], 'pdf' => $a['ext'] === 'pdf', 'link' => $a['ext'] === 'link' ? $a['url'] : '',
            'at' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $at) ? $at : ''];
    }
    return $out;
}

/**
 * El historial del tablero de la obra ARCHIVADA de un contrato (dueño, 10/12/2026: "veo que los archivados pierden
 * su historial desplegable de tablero, en la ficha de relación-contrato"). Con la ficha viva el historial lo manda
 * el tablero y la ventana del contrato lo muestra; al archivarse, la ficha sale del tablero y se perdía de vista,
 * aunque sigue guardada un año (como sus fotos, que sí se veían). Es el mismo historial, armado por la misma
 * función del tablero (bs_tablero_historia), con la última etapa cerrada el día en que se archivó.
 * Solo lee, y solo para quien puede ver el tablero; el monto de la seña sale únicamente a quien puede verlo.
 * Devuelve [historia, día en que se archivó]. No va en la lista de contratos: se pide al abrir el contrato
 * (GET ?historia=<id>), porque con cientos de archivadas la lista pesaría de más.
 */
function bs_contrato_historia($enlace) {
    $cot = null;
    if (bs_contrato_ficha_estado($enlace, $cot) !== 'archivada' || !is_array($cot)) return [[], ''];
    if (!function_exists('bs_tablero_historia') || !auth_puede('tablero')) return [[], ''];
    $obra = bs_contrato_obra($enlace);
    if (!is_array($obra)) return [[], ''];
    $at = strtotime((string)($cot['entregado_at'] ?? ''));
    $dia = $at ? date('Y-m-d', $at) : '';
    $obra = array_merge(bs_tablero_obra_vacia(), $obra);
    list($historia) = bs_tablero_historia($obra, bs_tablero_aprobado_at($cot), $dia);
    // lo que la ventana muestra: la etapa, sus tildes con fecha, cuándo salió y cuántos días estuvo
    $out = [];
    foreach ($historia as $et) {
        $items = [];
        foreach ((array)($et['items'] ?? []) as $x) $items[] = ['txt' => (string)($x['txt'] ?? ''), 'fecha' => (string)($x['fecha'] ?? '')];
        $out[] = ['etapa' => (string)($et['etapa'] ?? ''), 'items' => $items, 'salio' => (string)($et['salio'] ?? ''), 'dias' => $et['dias'] ?? null];
    }
    return [$out, $dia];
}

/** El contrato enlazado con esa ficha del tablero: su clave en el archivo, o null. */
function bs_contrato_de_ficha($d, $nro, $sub) {
    $n = str_pad((string)intval($nro), 4, '0', STR_PAD_LEFT);
    foreach ($d['contratos'] as $k => $c) {
        $e = $c['enlace'] ?? null;
        if (is_array($e) && (string)($e['cliente_nro'] ?? '') === $n && intval($e['sub'] ?? 0) === intval($sub)) return $k;
    }
    return null;
}

// Cómo se escribe en la nota del contrato el renglón que llega de la ficha.
define('BS_CONTRATO_NOTA_FICHA', 'Tablero: ');

/**
 * La nota propia del contrato: lo que se escribió en Relación-Contrato, sin los renglones que
 * llegaron de la ficha ("Tablero: ..."). Es lo que el tablero muestra en la ficha (dueño,
 * 25/11/2026: "debería poder ver las notas que pongo en relación de contrato, en tablero y
 * viceversa"). Lo que vino del tablero no vuelve al tablero. No se guarda en ningún lado: se lee
 * de la nota cada vez, así que si la nota del contrato se borra, en el tablero deja de verse.
 * Tampoco sale el renglón que pone sola la importación al crear un contrato desde su ficha
 * ("Creado desde la ficha del tablero...", contratos-importar.php): no lo escribió nadie, es un aviso
 * para completar el contrato, y la planilla de Relación-Contrato tampoco lo muestra.
 */
function bs_contrato_nota_propia($c) {
    $fuera = [mb_strtolower(rtrim(BS_CONTRATO_NOTA_FICHA)), 'creado desde la ficha del tablero'];
    $out = [];
    foreach (explode("\n", (string)($c['nota'] ?? '')) as $l) {
        $m = mb_strtolower(ltrim($l));
        foreach ($fuera as $f) { if (mb_strpos($m, $f) === 0) continue 2; }
        $out[] = rtrim($l);
    }
    return trim((string)preg_replace('/\n{3,}/', "\n\n", implode("\n", $out)));
}

/** La ficha del tablero enlazada con ese contrato (su renglón en obras.json, esté viva, archivada o en la papelera), o null. Solo lee. */
function bs_contrato_obra($enlace) {
    static $obras = null;
    if (!is_array($enlace)) return null;
    if ($obras === null) {
        $t = bs_read_json(BS_DATA_DIR . '/tablero/obras.json');
        $obras = (is_array($t) && is_array($t['obras'] ?? null)) ? $t['obras'] : [];
    }
    $k = str_pad((string)intval($enlace['cliente_nro'] ?? 0), 4, '0', STR_PAD_LEFT) . '-' . intval($enlace['sub'] ?? 0);
    return is_array($obras[$k] ?? null) ? $obras[$k] : null;
}

/**
 * LO QUE LA FICHA Y SU CONTRATO COMPARTEN (dueño, 11/12/2026): nombre, teléfono, dirección, material y pileta,
 * como los tiene hoy la ficha. Sale de lo que ya se leyó de la ficha (los datos del cliente y la cotización, de
 * clientes/NNNN.json: bs_contrato_ficha_estado; la pileta, de su renglón en el tablero: bs_contrato_obra), con
 * las mismas reglas con las que el tablero los muestra. null si no hay ficha. Solo lee.
 * El material sale solo si está _tablero.php (es quien sabe leerlo de un presupuesto).
 */
function bs_contrato_ficha_datos($cliente, $cot, $obra) {
    if (!is_array($cot)) return null;
    $t = function ($v, $max) { return mb_substr(trim((string)preg_replace('/\s+/u', ' ', (string)$v)), 0, $max); };
    $cliente = is_array($cliente) ? $cliente : [];
    $bacha = (is_array($obra) && in_array((string)($obra['bacha'] ?? ''), ['nuestra', 'cliente', 'no'], true)) ? (string)$obra['bacha'] : '';
    $f = [
        'cliente'      => $t($cliente['nombre'] ?? '', 120),
        'telefono'     => bs_contrato_tel($t($cliente['celular'] ?? '', 60)),
        'direccion'    => $t($cliente['direccion'] ?? '', 200),
        'bacha'        => $bacha,
        'bacha_modelo' => in_array($bacha, ['nuestra', 'cliente'], true) ? $t($obra['bacha_modelo'] ?? '', 80) : '',
    ];
    if (function_exists('bs_tablero_material')) $f['material'] = $t(bs_tablero_material($cot)[0], 200);
    return $f;
}

/**
 * EL CONTRATO SIGUE A LA FICHA en los datos que comparten (dueño, 11/12/2026: "que se pueda hacer
 * bidireccionalmente"). Esos datos viven en la ficha; el contrato guarda una copia, que es la que se lee
 * cuando la ficha ya no está a la vista (archivada, o en Control y en el cierre del mes). Hasta ese día la
 * copia se actualizaba solo al guardar el contrato desde su ventana: lo cambiado después en el tablero
 * quedaba viejo en el contrato el día que la obra se archivaba.
 *
 * "datos_ficha" anota lo último que se miró de la ficha; no se muestra. Cada dato que en la ficha cambió
 * desde esa vez pasa al contrato, también si se borró (el teléfono, la dirección, el material o la pileta);
 * el nombre no: un contrato no se queda sin nombre. La pileta y su modelo van juntos.
 * LA PRIMERA VEZ QUE SE MIRAN NO SE TOCA NADA: solo se anota. Así ningún contrato ya cargado cambia solo el
 * día que esto se publica (donde la ficha y el contrato ya venían distintos, siguen como estaban hasta que
 * alguien cambie ese dato en uno de los dos lados).
 * Devuelve [contrato, hay_que_guardar, cuántos datos cambiaron en el contrato].
 */
function bs_contrato_seguir_datos($c, $f) {
    if (!is_array($f)) return [$c, false, 0];
    $visto = is_array($c['datos_ficha'] ?? null) ? $c['datos_ficha'] : null;
    $cambios = 0;
    if ($visto !== null) {
        foreach ([['cliente'], ['telefono'], ['direccion'], ['material'], ['bacha', 'bacha_modelo']] as $grupo) {
            $cambio = false;
            foreach ($grupo as $k) {
                if (!array_key_exists($k, $f) || !array_key_exists($k, $visto)) continue 2; // un dato que antes no se miraba: solo se anota
                if ((string)$visto[$k] !== (string)$f[$k]) $cambio = true;
            }
            if (!$cambio) continue;
            if ($grupo[0] === 'cliente' && !preg_match('/\p{L}/u', (string)$f['cliente'])) continue; // el contrato no se queda sin nombre
            $toco = false;
            foreach ($grupo as $k) {
                if ((string)($c[$k] ?? '') !== (string)$f[$k]) { $c[$k] = (string)$f[$k]; $toco = true; }
            }
            if ($toco) $cambios++;
        }
    }
    $guardar = $cambios > 0 || $visto !== $f;
    $c['datos_ficha'] = $f;
    return [$c, $guardar, $cambios];
}

/**
 * Al GUARDAR el contrato desde su ventana, con la ficha a la vista: la copia del contrato queda como la ficha
 * en todo lo que la ficha tiene cargado. Es lo que la ventana ya muestra (ver(), en relacion-contrato.php: "lo
 * operativo sale de la ficha") y lo que la página le acaba de mandar a la ficha si la persona cambió algo
 * (primero la ficha, después el contrato). Donde la ficha no tiene el dato, queda el del contrato. Así una
 * ventana que quedó abierta con un dato viejo no deja la copia del contrato distinta de la ficha.
 */
function bs_contrato_alinear_datos($c, $f) {
    if (!is_array($f)) return $c;
    foreach (['cliente', 'telefono', 'direccion', 'material'] as $k) {
        if (!array_key_exists($k, $f) || (string)$f[$k] === '') continue;
        if ($k === 'cliente' && !preg_match('/\p{L}/u', (string)$f[$k])) continue; // un teléfono en el lugar del nombre no es un nombre
        $c[$k] = (string)$f[$k];
    }
    if ((string)($f['bacha'] ?? '') !== '') { $c['bacha'] = (string)$f['bacha']; $c['bacha_modelo'] = (string)($f['bacha_modelo'] ?? ''); }
    $c['datos_ficha'] = $f;
    return $c;
}

/** La seña dicha en una línea, para saber si la de la ficha cambió desde la última vez que se miró. */
function bs_contrato_sena_firma($s) {
    if (!is_array($s)) return '';
    $n = function ($v) { return rtrim(rtrim(number_format(floatval($v), 2, '.', ''), '0'), '.'); };
    // Con cotización (la seña en dólares cargada en el tablero, 8/12/2026) la firma la lleva: si después le ponen
    // o le cambian la cotización, es un cambio. Sin cotización la firma es la de siempre, así nada ya mirado se vuelve a mirar.
    $cot = floatval($s['cotizacion'] ?? 0);
    return $n($s['monto']) . ' ' . $s['moneda'] . ($cot > 0 ? ' a ' . $n($cot) : '');
}

/**
 * La seña y la nota de la ficha pasan a su contrato (dueño, 19/11/2026).
 *
 * SEÑA. Cada seña que se carga o se cambia en el tablero viaja UNA vez al contrato:
 *   - el contrato no tiene seña ni pagos            → la toma;
 *   - el contrato ya tomó una de la ficha y cambió  → toma la nueva (conserva la cotización si es la misma moneda);
 *   - primera vez que se miran y los dos tienen una → no se toca: sigue el aviso (eran datos cargados a mano en los dos lados);
 *   - el contrato no tiene seña pero sí pagos       → no se toca: la seña puede ser uno de esos pagos y se contaría dos veces;
 *   - la seña entró en una moneda y el contrato solo tiene total en la otra → no se copia: hace falta la
 *     cotización, y esa la pone una persona (fue el error del 16/11: dólares sin cotización contra un total en pesos).
 *     Desde el 8/12/2026 la seña en dólares del tablero trae su cotización (la puso una persona en la ficha):
 *     con ella sí se copia, y se descuenta del total en pesos.
 *   - la cotización que trae la seña de la ficha queda en la seña del contrato; si no trae, el contrato conserva la suya.
 * Destildar la seña en el tablero no borra la del contrato. Lo que después se corrija a mano en el
 * contrato queda, hasta que alguien vuelva a cambiar la seña en el tablero.
 *
 * NOTA. La nota de la ficha queda como un renglón al final de la nota del contrato ("Tablero: ...").
 * Si la nota de la ficha se edita, se reemplaza ese renglón (no se apila una copia por cada tecla);
 * si se borra, su renglón se va del contrato (dueño, 25/11/2026: "si borro, se debe borrar su
 * append correspondiente"; hasta ese día quedaba). Lo escrito a mano en el contrato no se toca,
 * y un renglón que alguien ya cambió a mano en el contrato tampoco: dejó de ser la copia.
 * Al revés, la nota del contrato se ve en la ficha sin guardarse en ella: bs_contrato_nota_propia().
 *
 * "sena_ficha" y "nota_ficha" anotan lo último que se miró de la ficha; no se muestran.
 *
 * DATOS COMPARTIDOS (dueño, 11/12/2026). Con $datos (bs_contrato_ficha_datos), el nombre, el teléfono, la
 * dirección, el material y la pileta que cambiaron en la ficha pasan a la copia del contrato: ver
 * bs_contrato_seguir_datos(). Sin $datos, esa parte no se mira.
 * Devuelve [contrato, hay_que_guardar, ['sena' => ''|'copiada'|'cotizacion', 'nota' => bool, 'datos' => int]].
 */
function bs_contrato_traer($c, $obra, $datos = null) {
    $info = ['sena' => '', 'nota' => false, 'datos' => 0];
    $guardar = false;

    $s = null;
    $x = is_array($obra) ? ($obra['sena'] ?? null) : null;
    if (is_array($x) && floatval($x['monto'] ?? 0) > 0) {
        $s = ['monto' => round(floatval($x['monto']), 2), 'moneda' => (($x['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS', 'fecha' => substr((string)($x['at'] ?? ''), 0, 10)];
        $xc = round(floatval($x['cotizacion'] ?? 0), 2);
        if ($xc >= 1 && $xc <= 1000000) { $s['cotizacion'] = $xc; if (isset($x['cot_auto'])) $s['cot_auto'] = !empty($x['cot_auto']); }
    }
    $s_cot = $s ? floatval($s['cotizacion'] ?? 0) : 0;
    $firma = bs_contrato_sena_firma($s);
    $vista = array_key_exists('sena_ficha', $c);
    if (!$vista || (string)$c['sena_ficha'] !== $firma) {
        $guardar = true;
        if ($s) {
            $vieja = (is_array($c['sena'] ?? null) && floatval($c['sena']['monto'] ?? 0) > 0) ? $c['sena'] : null;
            $igual = $vieja && ($vieja['moneda'] ?? '') === $s['moneda'] && abs(floatval($vieja['monto']) - $s['monto']) < 0.005
                && ($s_cot <= 0 || abs(floatval($vieja['cotizacion'] ?? 0) - $s_cot) < 0.005);
            $pagos = is_array($c['pagos'] ?? null) ? count($c['pagos']) : 0;
            if ($vieja ? ($vista && !$igual) : ($pagos === 0)) {
                $otra = $s['moneda'] === 'USD' ? 'ARS' : 'USD';
                $tot = ['USD' => floatval($c['total_usd'] ?? 0), 'ARS' => floatval($c['total_ars'] ?? 0)];
                $con_cot = $vieja && ($vieja['moneda'] ?? '') === $s['moneda'] && floatval($vieja['cotizacion'] ?? 0) > 0;
                $cruza = $tot[$s['moneda']] <= 0 && $tot[$otra] > 0; // el contrato solo tiene total en la otra moneda
                if ($cruza && !$con_cot && $s_cot <= 0) {
                    $info['sena'] = 'cotizacion';
                } else {
                    $c['sena'] = bs_contrato_sena_completar([
                        'monto' => $s['monto'], 'moneda' => $s['moneda'],
                        'fecha' => bs_contrato_fecha_ok($s['fecha']) ? $s['fecha'] : date('Y-m-d'),
                        // la cotización que trae la seña de la ficha; si no trae, la que el contrato ya tenía para esa moneda
                        'cotizacion' => $s_cot > 0 ? $s_cot : ($con_cot ? floatval($vieja['cotizacion']) : 0),
                        'aplica' => $s_cot > 0 ? ($cruza ? $otra : $s['moneda']) : ($con_cot ? (string)($vieja['aplica'] ?? $s['moneda']) : $s['moneda']),
                    ] + (($s_cot > 0 && isset($s['cot_auto'])) ? ['cot_auto' => $s['cot_auto']] : []), $vieja); // el tablero no sabe cómo se pagó: queda lo que el contrato tenía anotado
                    $info['sena'] = 'copiada';
                    bs_contrato_pagos_al_dolar($c); // los pagos cargados al dólar del contrato siguen a la seña
                    // El día de la seña marca el día del contrato (dueño, 9/12/2026): la seña que llega tildada
                    // desde el tablero le pone su fecha al contrato.
                    bs_contrato_fecha_de_sena($c);
                }
            }
        }
        $c['sena_ficha'] = $firma;
    }

    $n = trim(preg_replace('/\s+/u', ' ', is_array($obra) ? (string)($obra['nota'] ?? '') : ''));
    $vista = array_key_exists('nota_ficha', $c);
    $antes = $vista ? (string)$c['nota_ficha'] : '';
    if (!$vista || $antes !== $n) {
        $guardar = true;
        $nota = (string)($c['nota'] ?? '');
        $lineas = $nota === '' ? [] : explode("\n", $nota);
        $igual = function ($a, $b) { return mb_strtolower(trim($a)) === mb_strtolower(trim($b)); };
        if ($n !== '') {
            $donde = -1; $ya = false;
            foreach ($lineas as $i => $l) {
                if ($antes !== '' && $donde < 0 && $igual($l, BS_CONTRATO_NOTA_FICHA . $antes)) $donde = $i;
                if ($igual($l, $n) || $igual($l, BS_CONTRATO_NOTA_FICHA . $n)) $ya = true;
            }
            if ($donde >= 0) $lineas[$donde] = BS_CONTRATO_NOTA_FICHA . $n;
            elseif (!$ya) $lineas[] = BS_CONTRATO_NOTA_FICHA . $n;
            $nueva = implode("\n", $lineas);
            if ($nueva !== $nota && mb_strlen($nueva) <= 4000) { $c['nota'] = $nueva; $info['nota'] = true; }
        } elseif ($antes !== '') {
            // La nota de la ficha se borró: su renglón se va del contrato. Solo ese (el primero que diga
            // exactamente "Tablero: <lo que decía>"); el resto de la nota queda letra por letra.
            foreach ($lineas as $i => $l) {
                if (!$igual($l, BS_CONTRATO_NOTA_FICHA . $antes)) continue;
                unset($lineas[$i]);
                $c['nota'] = trim((string)preg_replace('/\n{3,}/', "\n\n", implode("\n", $lineas)));
                $info['nota'] = true;
                break;
            }
        }
        $c['nota_ficha'] = $n;
    }

    if (is_array($datos)) {
        list($c, $bs_g, $info['datos']) = bs_contrato_seguir_datos($c, $datos);
        if ($bs_g) $guardar = true;
    }
    return [$c, $guardar, $info];
}

/** Papelera: saca del archivo (y del disco) lo que lleva más de 30 días borrado. Devuelve si cambió algo. */
function bs_contratos_purgar_papelera(&$d) {
    if (!isset($d['papelera']) || !is_array($d['papelera'])) { $d['papelera'] = []; return false; }
    $limite = time() - BS_CONTRATOS_PAPELERA_DIAS * 86400;
    $cambio = false;
    foreach ($d['papelera'] as $k => $c) {
        $at = strtotime((string)($c['borrado_at'] ?? ''));
        if ($at && $at >= $limite) continue;
        bs_contrato_adj_borrar((string)$k);
        unset($d['papelera'][$k]);
        $cambio = true;
    }
    return $cambio;
}

/** Manda un contrato a la papelera (se llama con el lock tomado). */
function bs_contrato_a_papelera(&$d, $k) {
    if (!isset($d['papelera']) || !is_array($d['papelera'])) $d['papelera'] = [];
    $c = $d['contratos'][$k];
    $c['borrado_at'] = date('c');
    $d['papelera'][$k] = $c;
    unset($d['contratos'][$k]);
}

function bs_contrato_id() {
    return 'c' . date('ymdHis') . bin2hex(random_bytes(3));
}

// ============================================================
// GET — la lista
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['verificar'])) {
        bs_require_permiso('contratos_editar');
        $nro = trim((string)$_GET['verificar']);
        if (!preg_match('/^#?\s*(\d{1,6})(?:\s*-\s*(\d{1,3}))?$/', $nro, $m)) bs_error('El N° de presupuesto va como 0042, o 0042-2 si tiene versiones.');
        bs_ok(['presup' => bs_contrato_presup(intval($m[1]) . (isset($m[2]) ? '-' . intval($m[2]) : ''))]);
    }
    $d = bs_contratos_leer();
    if (isset($_GET['enlaces'])) {
        // Lo consulta el tablero al cargar, para marcar "Con contrato" en la ficha abierta, y para
        // mostrar en la ficha la nota de su contrato ("notas": ficha → texto; solo las que tienen algo).
        // Es de solo lectura. Como en la lista, a quien no ve la plata se le tapan los montos.
        $enl = []; $notas = [];
        $ve_plata = auth_puede('contratos_plata');
        foreach ($d['contratos'] as $c) {
            if (!is_array($c['enlace'] ?? null)) continue;
            $k = $c['enlace']['cliente_nro'] . '-' . intval($c['enlace']['sub']);
            $enl[$k] = (string)$c['id'];
            $n = bs_contrato_nota_propia($c);
            if ($n !== '') $notas[$k] = $ve_plata ? $n : auth_tapar_plata($n);
        }
        bs_ok(['enlaces' => (object)$enl, 'notas' => (object)$notas]);
    }
    if (isset($_GET['enlace'])) {
        if (!preg_match('/^(\d{1,6})-(\d{1,3})$/', (string)$_GET['enlace'], $m)) bs_error('enlace inválido');
        $k = bs_contrato_de_ficha($d, intval($m[1]), intval($m[2]));
        $c = $k === null ? null : $d['contratos'][$k];
        bs_ok(['contrato' => $c === null ? null : [
            'id'      => (string)$c['id'],
            'cliente' => (string)($c['cliente'] ?? ''),
            'pagos'   => count(is_array($c['pagos'] ?? null) ? $c['pagos'] : []) + (is_array($c['sena'] ?? null) ? 1 : 0),
            'archivo' => bs_contrato_archivo($c) !== null,
        ]]);
    }
    if (isset($_GET['historia'])) {
        $hid = (string)$_GET['historia'];
        if (!bs_contrato_id_ok($hid) || !isset($d['contratos'][$hid])) bs_error('Ese contrato no existe.', 404);
        list($bs_h, $bs_dia) = bs_contrato_historia($d['contratos'][$hid]['enlace'] ?? null);
        bs_ok(['historia' => $bs_h, 'archivada' => $bs_dia]);
    }
    if (isset($_GET['papelera'])) {
        bs_require_permiso('contratos_editar');
        $pap = [];
        $limite = time() - BS_CONTRATOS_PAPELERA_DIAS * 86400;
        foreach ((array)($d['papelera'] ?? []) as $c) {
            $at = strtotime((string)($c['borrado_at'] ?? '')) ?: time();
            if ($at < $limite) continue; // vencido: lo borra la próxima escritura
            $s = bs_contrato_salida($c);
            $s['borrado'] = date('Y-m-d', $at);
            $s['quedan'] = max(0, BS_CONTRATOS_PAPELERA_DIAS - intval(floor((time() - $at) / 86400)));
            $pap[] = $s;
        }
        usort($pap, function ($a, $b) { return strcmp($b['borrado'], $a['borrado']); });
        bs_ok(['dias' => BS_CONTRATOS_PAPELERA_DIAS, 'contratos' => $pap]);
    }
    $lista = array_map('bs_contrato_salida', array_values($d['contratos']));
    usort($lista, function ($a, $b) { return strcmp($b['creado'], $a['creado']) ?: strcmp($b['id'], $a['id']); });
    $en_papelera = 0;
    foreach ((array)($d['papelera'] ?? []) as $c) {
        if ((strtotime((string)($c['borrado_at'] ?? '')) ?: time()) >= time() - BS_CONTRATOS_PAPELERA_DIAS * 86400) $en_papelera++;
    }
    bs_ok(['hoy' => date('Y-m-d'), 'papelera' => $en_papelera, 'vendedores' => $BS_CONTRATO_VENDEDORES, 'procedencias' => $BS_CONTRATO_PROCEDENCIAS, 'contratos' => $lista]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') bs_error('Solo GET o POST', 405);

$body = json_decode(@file_get_contents('php://input'), true);
if (!is_array($body)) bs_error('Body JSON inválido');
$accion = (string)($body['accion'] ?? '');
$acciones = ['crear', 'editar', 'sena', 'pago', 'editar_pago', 'borrar_pago', 'borrar', 'borrar_enlazado', 'restaurar', 'restaurar_enlazado', 'mudar_enlazado', 'nro_de_ficha', 'de_ficha', 'de_fichas', 'enlazar', 'desenlazar', 'prueba', 'borrar_prueba'];
if (!in_array($accion, $acciones, true)) bs_error('accion inválida');

// Todo lo que puede fallar por datos mal cargados se valida ANTES de tomar el lock.
$campos = in_array($accion, ['crear', 'editar'], true) ? bs_contrato_campos($body) : null;
// UNA SEÑA O UN PAGO DE UN DÍA QUE TODAVÍA NO LLEGÓ NO SE CARGAN (12/12/2026): se aceptaban, y la seña se llevaba el
// contrato a ese mes (diciembre de 2027, por ejemplo). Acá se miran la seña de un contrato nuevo, la que se registra y
// el pago; al guardar un contrato que ya existe, solo si la seña cambió de día ("editar", más abajo).
if ($accion === 'crear' && is_array($campos['sena'] ?? null) && (string)$campos['sena']['fecha'] > date('Y-m-d')) bs_error('La fecha de la seña es de un día que todavía no llegó. Corregila.');
$id = (string)($body['id'] ?? '');
if (!in_array($accion, ['crear', 'prueba', 'borrar_prueba', 'borrar_enlazado', 'restaurar_enlazado', 'mudar_enlazado', 'nro_de_ficha', 'de_ficha', 'de_fichas'], true) && !bs_contrato_id_ok($id)) bs_error('id inválido');

$sena_nueva = null;
if ($accion === 'sena') {
    $sena_nueva = bs_contrato_sena($body['monto'] ?? 0, $body['moneda'] ?? '', $body['fecha'] ?? '', $body['cotizacion'] ?? '', $body['aplica'] ?? '', array_key_exists('medio', $body) ? $body['medio'] : null);
    if (is_array($sena_nueva) && floatval($sena_nueva['cotizacion'] ?? 0) > 0 && array_key_exists('cot_modo', $body)) $sena_nueva['cot_auto'] = ((string)$body['cot_modo'] === 'dia');
    if (is_array($sena_nueva) && (string)$sena_nueva['fecha'] > date('Y-m-d')) bs_error('La fecha de la seña es de un día que todavía no llegó. Corregila.');
}

$pago = null;
$pago_id = '';
if ($accion === 'editar_pago') {
    $pago_id = (string)($body['pago_id'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $pago_id)) bs_error('Falta cuál pago corregir.');
}
if ($accion === 'pago' || $accion === 'editar_pago') {
    $monto = bs_contrato_monto($body, 'monto', 'Monto');
    if ($monto <= 0) bs_error('Cargá el monto del pago.');
    $fecha = trim((string)($body['fecha'] ?? ''));
    if ($fecha === '') $fecha = date('Y-m-d');
    if (!bs_contrato_fecha_ok($fecha)) bs_error('Fecha del pago inválida');
    if ($fecha > date('Y-m-d')) bs_error('La fecha del pago es de un día que todavía no llegó. Corregila.');
    $medio = (string)($body['medio'] ?? '');
    $pago = [
        'id'     => $accion === 'editar_pago' ? $pago_id : 'p' . bin2hex(random_bytes(4)),
        'fecha'  => $fecha,
        'monto'  => $monto,
        'moneda' => (($body['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS',
        'medio'  => bs_contrato_medio($medio),
        'nota'   => bs_contrato_texto($body, 'nota', 200, 'Nota del pago'),
    ];
    // Al corregir un pago, la nota no viaja (la ventana no la muestra): queda la que tenía.
    if ($accion === 'editar_pago' && !array_key_exists('nota', $body)) unset($pago['nota']);
    // EL PAGO TOMA EL DÓLAR DEL CONTRATO (dueño, 10/12/2026: "ya no se pide cotización del dólar para ese pago, sino
    // que ya el dólar que se guardó cuando se puso la seña y su fecha, ese es el dólar de cotización del contrato").
    // Si el pago se convierte (entra en una moneda y se descuenta de la otra, o pasa de lo que falta en la suya) y
    // el contrato tiene su dólar, va con ese, mande lo que mande el pedido: una pestaña vieja no puede cargarlo con
    // el dólar de hoy. Queda marcado (cot_contrato) para seguir a la seña si después se le corrige la cotización.
    // Sin dólar del contrato (no hay seña, o de su día no hay dato), la cotización es la que se escribe, como antes.
    $bs_cot = $body['cotizacion'] ?? '';
    $bs_ap = (string)($body['aplica'] ?? '');
    $bs_convierte = ($bs_ap === 'USD' || $bs_ap === 'ARS') && $bs_ap !== $pago['moneda'];
    $bs_lleva = $bs_convierte || (is_numeric($bs_cot) && floatval($bs_cot) > 0);
    if ($bs_lleva && bs_contrato_id_ok($id)) {
        $bs_pre_d = bs_contratos_leer();
        $bs_dc = isset($bs_pre_d['contratos'][$id]) ? bs_contrato_dolar($bs_pre_d['contratos'][$id]) : 0.0;
        if ($bs_dc > 0) { $bs_cot = $bs_dc; $pago['cot_contrato'] = true; }
    }
    $pago = array_merge($pago, bs_contrato_cambio($pago['moneda'], $bs_cot, $bs_ap, 'Pago'));
    $pago_lleva = $bs_lleva; // al corregir: si no trae cotización, la que tenía se queda mientras siga en su moneda
}

// Enlazar con una ficha del tablero. "crear" también puede traer el enlace: es el contrato que
// se arma desde "Obras en el tablero sin contrato", que nace enlazado.
$enlace = null;
$crear_enlazado = $accion === 'crear' && is_array($body['enlace'] ?? null);
if ($accion === 'enlazar' || $crear_enlazado) {
    $nro = intval($crear_enlazado ? ($body['enlace']['cliente_nro'] ?? 0) : ($body['cliente_nro'] ?? 0));
    $sub = intval($crear_enlazado ? ($body['enlace']['sub'] ?? 0) : ($body['sub'] ?? 0));
    if ($nro <= 0 || $sub <= 0) bs_error('Falta a qué ficha del tablero enlazar.');
    $enlace = ['cliente_nro' => str_pad((string)$nro, 4, '0', STR_PAD_LEFT), 'sub' => $sub, 'at' => date('c')];
}

if (!is_dir(BS_CONTRATOS_DIR) && !@mkdir(BS_CONTRATOS_DIR, 0755, true)) bs_error('No se pudo crear el directorio de contratos', 500);
$fp = bs_lock_acquire(BS_CONTRATOS_LOCK);
if (!$fp) bs_error('No se pudo adquirir lock', 500);

function bs_contratos_salir($fp, $msg, $code = 400) { bs_lock_release($fp); bs_error($msg, $code); }

try {
    $d = bs_contratos_leer();
    $ahora = date('c');
    $extra = [];
    $borrar_adj = []; // contratos borrados DEFINITIVAMENTE: su PDF o Excel se va con ellos
    bs_contratos_purgar_papelera($d); // lo que venció en la papelera sale con esta escritura

    // Vendedor y procedencia salen de las listas. Un contrato viejo conserva lo que ya tenía
    // (por si un nombre se saca de la lista), pero no se le puede poner otro valor de afuera.
    if ($campos !== null) {
        $viejo = ($accion === 'editar' && isset($d['contratos'][$id])) ? $d['contratos'][$id] : [];
        foreach ([['vendedor', $BS_CONTRATO_VENDEDORES, 'Elegí el vendedor de la lista.'], ['procedencia', $BS_CONTRATO_PROCEDENCIAS, 'Elegí la procedencia de la lista.']] as $r) {
            $v = $campos[$r[0]];
            if ($v !== '' && !in_array($v, $r[1], true) && $v !== (string)($viejo[$r[0]] ?? '')) bs_contratos_salir($fp, $r[2]);
        }
    }

    if ($accion === 'crear') {
        if (count($d['contratos']) >= BS_CONTRATOS_MAX) bs_contratos_salir($fp, 'Se llegó al máximo de contratos.', 507);
        if ($enlace !== null && ($k = bs_contrato_de_ficha($d, intval($enlace['cliente_nro']), $enlace['sub'])) !== null) {
            bs_contratos_salir($fp, 'Esa obra del tablero ya tiene contrato (' . ($d['contratos'][$k]['cliente'] ?? '') . ').', 409);
        }
        $id = bs_contrato_id();
        bs_contrato_fecha_de_sena($campos); // el día de la seña marca el día del contrato (dueño, 9/12/2026)
        $campos['sena'] = bs_contrato_sena_completar($campos['sena'], null); // el dólar de su día, si la seña es de hoy
        $d['contratos'][$id] = array_merge($campos, ['id' => $id, 'creado' => $ahora, 'actualizado' => $ahora, 'pagos' => [], 'prueba' => false, 'enlace' => $enlace]);

    } elseif ($accion === 'prueba') {
        foreach ($d['contratos'] as $c) {
            if (!empty($c['prueba'])) bs_contratos_salir($fp, 'Ya hay renglones de prueba cargados.', 409);
        }
        $hoy = date('Y-m-d');
        $pruebas = [
            ['cliente' => 'PRUEBA · Cocina en L', 'telefono' => '11 5550-0001', 'direccion' => 'Calle de prueba 123, CABA', 'nro' => '',
             'fecha' => $hoy, 'vendedor' => $BS_CONTRATO_VENDEDORES[0], 'contrato' => '', 'procedencia' => $BS_CONTRATO_PROCEDENCIAS[1], 'medidas' => '2,40 x 0,62 + 1,60 x 0,62', 'factura' => 'si', 'muebles' => 'si',
             'material' => 'Granito Nacional · Negro Boreal', 'bacha' => 'nuestra', 'bacha_modelo' => '403-E',
             'medicion' => date('Y-m-d', strtotime('+3 days')), 'total_usd' => 1200, 'total_ars' => 0,
             'sena' => ['monto' => 500, 'moneda' => 'USD', 'fecha' => $hoy], 'pagos' => [], 'nota' => 'Renglón de prueba: se puede borrar.'],
            ['cliente' => 'PRUEBA · Baño doble', 'telefono' => '11 5550-0002', 'direccion' => 'Calle de prueba 456, Lanús', 'nro' => '',
             'fecha' => $hoy, 'vendedor' => $BS_CONTRATO_VENDEDORES[1], 'contrato' => '', 'procedencia' => $BS_CONTRATO_PROCEDENCIAS[0], 'medidas' => '1,20 x 0,50', 'factura' => 'no', 'muebles' => 'no',
             'material' => 'Purastone · Blanco Paloma (N y J)', 'bacha' => 'cliente', 'bacha_modelo' => '',
             'medicion' => '', 'total_usd' => 0, 'total_ars' => 850000,
             'sena' => null, 'pagos' => [], 'nota' => 'Renglón de prueba: sin seña y sin medición coordinada.'],
            ['cliente' => 'PRUEBA · Isla y mesada', 'telefono' => '11 5550-0003', 'direccion' => 'Calle de prueba 789, Quilmes', 'nro' => '',
             'fecha' => $hoy, 'vendedor' => $BS_CONTRATO_VENDEDORES[2], 'contrato' => '', 'procedencia' => $BS_CONTRATO_PROCEDENCIAS[1], 'medidas' => 'Isla 1,80 x 0,90 + mesada 3,10 x 0,62', 'factura' => '', 'muebles' => 'si',
             'material' => 'Silestone · Blanco Zeus', 'bacha' => 'no', 'bacha_modelo' => '',
             'medicion' => date('Y-m-d', strtotime('+7 days')), 'total_usd' => 2100, 'total_ars' => 300000,
             'sena' => ['monto' => 300000, 'moneda' => 'ARS', 'fecha' => $hoy],
             'pagos' => [['id' => 'p' . bin2hex(random_bytes(4)), 'fecha' => $hoy, 'monto' => 600, 'moneda' => 'USD', 'medio' => 'efectivo', 'nota' => 'Pago de prueba']],
             'nota' => 'Renglón de prueba: total en dólares y pesos.'],
        ];
        foreach ($pruebas as $i => $p) {
            $id = bs_contrato_id() . $i;
            // 'creado' escalonado para que queden en este orden en la lista
            $d['contratos'][$id] = array_merge($p, ['id' => $id, 'creado' => date('c', time() - $i), 'actualizado' => $ahora, 'prueba' => true, 'enlace' => null]);
        }

    } elseif ($accion === 'nro_de_ficha') {
        // EL N° ES UN DATO QUE COMPARTEN LA FICHA Y SU CONTRATO (dueño, 18/11/2026). Lo llama el tablero
        // cuando en "Editar obra" le cambian el N° a una ficha con código interno: el contrato toma ese
        // mismo N°. La ficha no se mueve de lugar y el enlace no cambia. Vacío lo borra.
        $f_n = intval($body['cliente_nro'] ?? 0); $f_s = intval($body['sub'] ?? 0);
        $nro_nuevo = trim((string)($body['nro'] ?? ''));
        if ($f_n <= 0 || $f_s <= 0) bs_contratos_salir($fp, 'Falta de qué ficha.');
        if ($nro_nuevo !== '' && !preg_match('/^\d{1,6}(?:-\d{1,3})?$/', $nro_nuevo)) bs_contratos_salir($fp, 'El N° va como 0042, o 0042-2 si tiene versiones.');
        $k = bs_contrato_de_ficha($d, $f_n, $f_s);
        if ($k === null) bs_contratos_salir($fp, 'Esta ficha no tiene contrato. El N° es de la obra y de su contrato a la vez: primero creale el contrato en Relación-Contrato.', 409);
        $id = (string)$k;
        $d['contratos'][$k]['nro'] = $nro_nuevo;
        $d['contratos'][$k]['actualizado'] = $ahora;
        $extra['nro'] = $nro_nuevo;

    } elseif ($accion === 'mudar_enlazado') {
        // Enlazados, el contrato y la ficha comparten el N° (dueño, 17/11/2026). Lo llama el tablero
        // cuando a una ficha se le cambia el N° de presupuesto desde "Editar obra": la ficha pasa a
        // otra clave, y su contrato la sigue (no queda apuntando a una ficha que ya no existe) y toma
        // ese N°. Solo vale si la mudanza ocurrió de verdad: la ficha vieja ya no está viva y la nueva sí.
        $de = is_array($body['de'] ?? null) ? $body['de'] : [];
        $a  = is_array($body['a'] ?? null) ? $body['a'] : [];
        $de_n = intval($de['cliente_nro'] ?? 0); $de_s = intval($de['sub'] ?? 0);
        $a_n  = intval($a['cliente_nro'] ?? 0);  $a_s  = intval($a['sub'] ?? 0);
        if ($de_n <= 0 || $de_s <= 0 || $a_n <= 0 || $a_s <= 0) bs_contratos_salir($fp, 'Falta de qué ficha a cuál.');
        if (bs_contrato_ficha_estado(['cliente_nro' => $de_n, 'sub' => $de_s]) === 'viva'
            || bs_contrato_ficha_estado(['cliente_nro' => $a_n, 'sub' => $a_s]) !== 'viva') {
            bs_contratos_salir($fp, 'Esa ficha no cambió de N°: el contrato no se toca.', 409);
        }
        $k = bs_contrato_de_ficha($d, $de_n, $de_s);
        $extra['mudado'] = false;
        if ($k !== null && bs_contrato_de_ficha($d, $a_n, $a_s) === null) {
            $id = (string)$k;
            $nro_nuevo = str_pad((string)$a_n, 4, '0', STR_PAD_LEFT);
            $d['contratos'][$k]['enlace'] = ['cliente_nro' => $nro_nuevo, 'sub' => $a_s, 'at' => $ahora];
            unset($d['contratos'][$k]['datos_ficha']); // la ficha pasó a otro presupuesto: sus datos los pone ese; lo que se miró del anterior no vale
            $d['contratos'][$k]['nro'] = $nro_nuevo . ($a_s > 1 ? '-' . $a_s : '');
            $d['contratos'][$k]['actualizado'] = $ahora;
            $extra['mudado'] = true;
            $extra['nro'] = $d['contratos'][$k]['nro'];
        }

    } elseif ($accion === 'de_ficha' || $accion === 'de_fichas') {
        // La seña, la nota y los datos compartidos de la ficha pasan a su contrato (ver bs_contrato_traer). "de_ficha"
        // lo llama el tablero al guardar algo de eso; "de_fichas", esta página al abrirse, por lo que haya quedado sin pasar.
        // Los montos se leen de la ficha acá: del pedido solo llega de qué ficha se trata.
        $claves = [];
        if ($accion === 'de_ficha') {
            $k = bs_contrato_de_ficha($d, intval($body['cliente_nro'] ?? 0), intval($body['sub'] ?? 0));
            if ($k !== null) { $claves[] = $k; $id = (string)$k; }
        } else {
            foreach ($d['contratos'] as $k => $c) { if (is_array($c['enlace'] ?? null)) $claves[] = $k; }
        }
        $guardar = false; $senas = 0; $notas = 0; $sin_cot = 0; $datos = 0;
        foreach ($claves as $k) {
            $c = $d['contratos'][$k];
            $bs_cot = null; $bs_cli = null;
            if (bs_contrato_ficha_estado($c['enlace'] ?? null, $bs_cot, $bs_cli) !== 'viva') continue;
            $bs_obra = bs_contrato_obra($c['enlace']);
            list($nuevo, $g, $info) = bs_contrato_traer($c, $bs_obra, bs_contrato_ficha_datos($bs_cli, $bs_cot, $bs_obra));
            if (!$g) continue;
            $guardar = true;
            if ($info['sena'] === 'copiada') $senas++;
            if ($info['sena'] === 'cotizacion') $sin_cot++;
            if ($info['nota']) $notas++;
            if ($info['datos']) $datos++; // contratos a los que les cambió algún dato compartido
            if ($info['sena'] === 'copiada' || $info['nota'] || $info['datos']) $nuevo['actualizado'] = $ahora;
            $d['contratos'][$k] = $nuevo;
        }
        $extra = ['senas' => $senas, 'notas' => $notas, 'sin_cotizacion' => $sin_cot, 'datos' => $datos];
        // Si no pasó nada que se vea, no queda en el registro (y si no hay nada que anotar, ni se escribe).
        if (!$senas && !$notas && !$datos) $GLOBALS['bs_no_registrar'] = true;
        if (!$guardar) { bs_lock_release($fp); bs_ok(array_merge(['id' => $id, 'sin_cambios' => true], $extra)); }

    } elseif ($accion === 'borrar_enlazado') {
        // Lo llama el tablero al borrar una ficha: si tenía un contrato enlazado, se va con ella.
        // Solo vale si la ficha de verdad salió del tablero: con la ficha viva (o archivada) el contrato
        // no se toca. Así quien opera el tablero no puede mandar contratos a la papelera por su cuenta.
        $est = bs_contrato_ficha_estado(['cliente_nro' => intval($body['cliente_nro'] ?? 0), 'sub' => intval($body['sub'] ?? 0)]);
        if ($est === 'viva' || $est === 'archivada') bs_contratos_salir($fp, 'Esa ficha sigue en el tablero: su contrato no se borra.', 409);
        $k = bs_contrato_de_ficha($d, intval($body['cliente_nro'] ?? 0), intval($body['sub'] ?? 0));
        $extra['borrado'] = $k !== null;
        if ($k !== null) {
            $id = (string)$k;
            if (!empty($d['contratos'][$k]['prueba'])) { $borrar_adj[] = $id; unset($d['contratos'][$k]); }
            else bs_contrato_a_papelera($d, $k);
        }

    } elseif ($accion === 'restaurar' || $accion === 'restaurar_enlazado') {
        // De la papelera a la lista, con sus pagos y su adjunto.
        $k = null;
        if ($accion === 'restaurar') {
            $k = isset($d['papelera'][$id]) ? $id : null;
        } else {
            // El contrato vuelve con su ficha: solo si la ficha ya está de nuevo en el tablero.
            if (bs_contrato_ficha_estado(['cliente_nro' => intval($body['cliente_nro'] ?? 0), 'sub' => intval($body['sub'] ?? 0)]) !== 'viva') {
                bs_contratos_salir($fp, 'Esa ficha no está en el tablero: su contrato no se recupera solo.', 409);
            }
            $n = str_pad((string)intval($body['cliente_nro'] ?? 0), 4, '0', STR_PAD_LEFT);
            foreach ((array)$d['papelera'] as $kk => $c) {
                $e = $c['enlace'] ?? null;
                if (is_array($e) && (string)($e['cliente_nro'] ?? '') === $n && intval($e['sub'] ?? 0) === intval($body['sub'] ?? 0)) $k = (string)$kk;
            }
        }
        $extra['restaurado'] = $k !== null;
        if ($k === null) {
            if ($accion === 'restaurar') bs_contratos_salir($fp, 'Ese contrato ya no está en la papelera.', 404);
        } else {
            $c = $d['papelera'][$k];
            unset($c['borrado_at']);
            // si mientras tanto esa ficha se enlazó con otro contrato, este vuelve suelto
            $e = $c['enlace'] ?? null;
            if (is_array($e) && bs_contrato_de_ficha($d, intval($e['cliente_nro'] ?? 0), intval($e['sub'] ?? 0)) !== null) $c['enlace'] = null;
            $c['actualizado'] = $ahora;
            $d['contratos'][$k] = $c;
            unset($d['papelera'][$k]);
            $id = $k;
            $extra['enlace'] = is_array($c['enlace'] ?? null) ? ['cliente_nro' => $c['enlace']['cliente_nro'], 'sub' => $c['enlace']['sub']] : null;
        }

    } elseif ($accion === 'borrar_prueba') {
        // Devuelve qué fichas del tablero se habían creado desde esos renglones: la página las borra.
        $enlaces = [];
        foreach ($d['contratos'] as $k => $c) {
            if (empty($c['prueba'])) continue;
            if (is_array($c['enlace'] ?? null)) $enlaces[] = ['cliente_nro' => $c['enlace']['cliente_nro'], 'sub' => $c['enlace']['sub']];
            $borrar_adj[] = (string)$k;
            unset($d['contratos'][$k]);
        }
        $extra['enlaces'] = $enlaces;

    } else {
        if (!isset($d['contratos'][$id])) bs_contratos_salir($fp, 'Ese contrato ya no existe. Actualizá la página.', 404);
        $c = $d['contratos'][$id];

        if ($accion === 'editar') {
            $bs_antes = $c; // como estaba guardado
            // LO QUE CAMBIÓ EN OTRA PANTALLA MIENTRAS LA VENTANA ESTABA ABIERTA NO SE PIERDE (12/12/2026). Guardar una
            // ventana abierta desde antes borraba la seña que había llegado del tablero en el medio, y el renglón
            // "Tablero: ..." de la nota, y no volvían solos. La ventana manda con qué seña, nota y N° se abrió ("base"):
            //   - la seña: si la guardada ya no es esa, queda la guardada (la de la ventana estaba vieja);
            //   - la nota: si la guardada ya no es esa y en la ventana no se tocó, queda la guardada, tal cual; si se tocó,
            //     queda la de la ventana con lo que cambió afuera (bs_contrato_nota_unir, y "nota_unida" para decirlo);
            //   - el N°: si la guardada ya no es ese y en la ventana no se tocó, queda el guardado.
            // Lo que quedó se devuelve en "conservo", para decirlo. Sin "base" (otra pantalla, una pestaña vieja) es como antes.
            $bs_base = is_array($body['base'] ?? null) ? $body['base'] : null;
            if ($bs_base !== null) {
                $bs_conservo = [];
                if (array_key_exists('sena', $bs_base) && !bs_contrato_sena_igual($c['sena'] ?? null, $bs_base['sena'])) {
                    $campos['sena'] = (is_array($c['sena'] ?? null) && floatval($c['sena']['monto'] ?? 0) > 0) ? $c['sena'] : null;
                    $bs_conservo[] = 'sena';
                }
                if (is_string($bs_base['nota'] ?? null)) {
                    $bs_bn = bs_contrato_nota_normal($bs_base['nota']);
                    $bs_an = bs_contrato_nota_normal($c['nota'] ?? '');
                    if ($bs_bn !== $bs_an && $campos['nota'] !== $bs_an) {
                        if ($campos['nota'] === $bs_bn) { $campos['nota'] = (string)($c['nota'] ?? ''); $bs_conservo[] = 'nota'; }
                        else {
                            $bs_u = bs_contrato_nota_unir($bs_bn, $bs_an, $campos['nota']);
                            if ($bs_u !== $campos['nota'] && mb_strlen($bs_u) <= 4000) { $campos['nota'] = $bs_u; $bs_conservo[] = 'nota'; $extra['nota_unida'] = true; }
                        }
                    }
                }
                if (is_string($bs_base['nro'] ?? null)) {
                    $bs_forma = function ($x) { $n = bs_contrato_nro_forma($x); return $n === null ? trim((string)$x) : $n; };
                    $bs_ng = (string)($c['nro'] ?? '');
                    if ($bs_forma($bs_ng) !== $bs_forma($bs_base['nro']) && $campos['nro'] === $bs_forma($bs_base['nro'])) { $campos['nro'] = $bs_ng; $bs_conservo[] = 'nro'; }
                }
                if ($bs_conservo) $extra['conservo'] = $bs_conservo;
            }
            $c = array_merge($c, $campos);
            if (is_array($c['sena'] ?? null)) {
                $bs_sa = (is_array($bs_antes['sena'] ?? null) && floatval($bs_antes['sena']['monto'] ?? 0) > 0) ? $bs_antes['sena'] : null;
                // La seña que llega sin fecha: si el contrato ya tenía seña, sigue siendo la de aquel día (corregir
                // el monto no la mueve); si es la primera que se le carga, es de hoy.
                if (trim((string)($body['sena_fecha'] ?? '')) === '') {
                    $bs_d = $bs_sa ? (string)($bs_sa['fecha'] ?? '') : '';
                    $c['sena']['fecha'] = bs_contrato_fecha_ok($bs_d) ? $bs_d : date('Y-m-d');
                }
                // Un día que todavía no llegó no se carga (12/12/2026). Una seña que ya estaba guardada así no traba el guardado.
                if ((string)$c['sena']['fecha'] > date('Y-m-d') && (!$bs_sa || (string)($bs_sa['fecha'] ?? '') !== (string)$c['sena']['fecha'])) {
                    bs_contratos_salir($fp, 'La fecha de la seña es de un día que todavía no llegó. Corregila.');
                }
                // EL DÍA DE LA SEÑA ES EL QUE MARCA EL DÍA DEL CONTRATO (dueño, 9/12/2026). Con seña, la fecha del
                // contrato es la de la seña: cuando la seña se carga o se cambia, y cuando alguien toca la fecha del
                // contrato. Un contrato ya cargado con las dos fechas distintas no se mueve solo: si en este guardado
                // no cambió ni la seña ni la fecha del contrato (desenlazar, una pestaña vieja), queda como estaba.
                // La ventana del contrato manda siempre la fecha de la seña como fecha del contrato, y lo avisa.
                $bs_misma = $bs_sa && (($bs_sa['moneda'] ?? '') === 'USD' ? 'USD' : 'ARS') === $c['sena']['moneda']
                    && abs(floatval($bs_sa['monto']) - floatval($c['sena']['monto'])) < 0.005
                    && (string)($bs_sa['fecha'] ?? '') === (string)$c['sena']['fecha'];
                if (!$bs_misma || (string)($bs_antes['fecha'] ?? '') !== (string)$c['fecha']) bs_contrato_fecha_de_sena($c);
                $c['sena'] = bs_contrato_sena_completar($c['sena'], $bs_sa); // lo que conserva de la que tenía, y el dólar de su día
                bs_contrato_pagos_al_dolar($c); // los pagos cargados al dólar del contrato siguen a la seña
            }
            // Lo que comparte con su ficha (dueño, 11/12/2026): con la ficha a la vista, la copia queda como la ficha.
            $bs_cot = null; $bs_cli = null;
            if (is_array($c['enlace'] ?? null) && bs_contrato_ficha_estado($c['enlace'], $bs_cot, $bs_cli) === 'viva') {
                $c = bs_contrato_alinear_datos($c, bs_contrato_ficha_datos($bs_cli, $bs_cot, bs_contrato_obra($c['enlace'])));
            }
        } elseif ($accion === 'sena') {
            // El tablero no sabe de cotizaciones: si la seña llega de ahí sin cambio de moneda,
            // se conserva la cotización que el contrato ya tenía anotada.
            $vieja = is_array($c['sena'] ?? null) ? $c['sena'] : null;
            if ($sena_nueva && $vieja && empty($sena_nueva['cotizacion']) && !isset($body['aplica'])
                && ($vieja['moneda'] ?? '') === $sena_nueva['moneda'] && !empty($vieja['cotizacion'])) {
                $sena_nueva['cotizacion'] = $vieja['cotizacion'];
                $sena_nueva['aplica'] = $vieja['aplica'] ?? $sena_nueva['moneda'];
            }
            // Sin fecha, la seña que ya estaba conserva su día: corregir el monto no la mueve (ni mueve el contrato).
            if ($sena_nueva && $vieja && trim((string)($body['fecha'] ?? '')) === '' && bs_contrato_fecha_ok((string)($vieja['fecha'] ?? ''))) {
                $sena_nueva['fecha'] = (string)$vieja['fecha'];
            }
            $c['sena'] = bs_contrato_sena_completar($sena_nueva, $vieja);
            bs_contrato_fecha_de_sena($c); // el día de la seña marca el día del contrato
            bs_contrato_pagos_al_dolar($c); // los pagos cargados al dólar del contrato siguen a la seña
        } elseif ($accion === 'pago') {
            if (!is_array($c['pagos'] ?? null)) $c['pagos'] = [];
            if (count($c['pagos']) >= 200) bs_contratos_salir($fp, 'Demasiados pagos en un mismo contrato.');
            $c['pagos'][] = $pago;
        } elseif ($accion === 'editar_pago') {
            // CORREGIR UN PAGO (dueño, 14/12/2026: "no me deja editar los pagos agregados post seña"). Queda en su
            // lugar y con su id. Si la ventana lo vio distinto de como está guardado, cambió en otra pantalla
            // mientras tanto: no se pisa. Lo que la ventana no cambia (la nota, lo que traiga de un import) queda.
            $bs_i = null;
            foreach ((array)($c['pagos'] ?? []) as $k => $p) { if ((string)($p['id'] ?? '') === $pago_id) { $bs_i = $k; break; } }
            if ($bs_i === null) bs_contratos_salir($fp, 'Ese pago ya no está: lo borraron desde otra pantalla. Cerrá la ventana y volvé a abrirla.', 409);
            $bs_v = $c['pagos'][$bs_i];
            $bs_antes = is_array($body['antes'] ?? null) ? $body['antes'] : null;
            if ($bs_antes !== null && ((string)($bs_antes['fecha'] ?? '') !== (string)($bs_v['fecha'] ?? '')
                || abs(floatval($bs_antes['monto'] ?? 0) - floatval($bs_v['monto'] ?? 0)) >= 0.005
                || (((string)($bs_antes['moneda'] ?? '')) === 'USD' ? 'USD' : 'ARS') !== ((($bs_v['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS')
                || bs_contrato_medio((string)($bs_antes['medio'] ?? '')) !== bs_contrato_medio((string)($bs_v['medio'] ?? '')))) {
                bs_contratos_salir($fp, 'Ese pago cambió en otra pantalla mientras lo corregías. Cerrá la ventana y volvé a abrirla para ver cómo quedó.', 409);
            }
            // EL DÓLAR DEL PAGO NO CAMBIA POR CORREGIRLO. Mientras siga en su moneda:
            //   - si no se convierte (el pedido no trae cotización ni otro total), la cotización que tenía anotada y a
            //     qué total iba quedan como estaban;
            //   - si se convierte y tenía su propia cotización (cargada antes del 10/12/2026, cuando cada pago llevaba
            //     la suya), sigue con esa y no pasa al dólar del contrato: cambiaría el saldo sin que nadie lo pida.
            // Los pagos al dólar del contrato (cot_contrato) lo siguen tomando, y uno que cambia de moneda es como uno
            // nuevo. Sin dólar del contrato, la cotización es la que se escribió en la ventana, como al cargarlo.
            $bs_n = $pago;
            $bs_misma = $bs_n['moneda'] === ((($bs_v['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS');
            $bs_cv = floatval($bs_v['cotizacion'] ?? 0);
            if ($bs_misma && $bs_cv > 0 && !$pago_lleva) {
                unset($bs_n['cotizacion'], $bs_n['aplica']);
            } else {
                if ($bs_misma && $bs_cv > 0 && empty($bs_v['cot_contrato']) && !empty($bs_n['cot_contrato'])) {
                    $bs_n['cotizacion'] = round($bs_cv, 2);
                    unset($bs_n['cot_contrato']);
                }
                unset($bs_v['cotizacion'], $bs_v['aplica'], $bs_v['cot_contrato']);
            }
            $c['pagos'][$bs_i] = array_merge($bs_v, $bs_n);
            $c['pagos'] = array_values($c['pagos']);
        } elseif ($accion === 'borrar_pago') {
            $pid = (string)($body['pago_id'] ?? '');
            $c['pagos'] = array_values(array_filter((array)($c['pagos'] ?? []), function ($p) use ($pid) { return ($p['id'] ?? '') !== $pid; }));
        } elseif ($accion === 'enlazar') {
            foreach ($d['contratos'] as $k => $otro) {
                if ($k === $id || !is_array($otro['enlace'] ?? null)) continue;
                if ($otro['enlace']['cliente_nro'] === $enlace['cliente_nro'] && intval($otro['enlace']['sub']) === $enlace['sub']) {
                    bs_contratos_salir($fp, 'Esa ficha del tablero ya está enlazada con otro contrato (' . ($otro['cliente'] ?? '') . ').', 409);
                }
            }
            $c['enlace'] = $enlace;
            unset($c['sena_ficha'], $c['nota_ficha'], $c['datos_ficha']); // otra ficha: lo que se miró de la anterior no vale
            // Enlazados comparten el N°: un contrato sin N° que se enlaza (por teléfono) con la ficha de
            // un presupuesto toma ese N° (barrido del 18/11/2026). Si ya tiene uno, no se le cambia acá.
            if (trim((string)($c['nro'] ?? '')) === '') {
                $bs_cli = bs_read_json(BS_CLIENTES_DIR . '/' . $enlace['cliente_nro'] . '.json');
                foreach ((array)($bs_cli['cotizaciones'] ?? []) as $bs_x) {
                    if (intval($bs_x['sub'] ?? 0) === $enlace['sub'] && empty($bs_x['manual'])) $c['nro'] = $enlace['cliente_nro'] . ($enlace['sub'] > 1 ? '-' . $enlace['sub'] : '');
                }
            }
        } elseif ($accion === 'desenlazar') {
            $c['enlace'] = null;
            unset($c['sena_ficha'], $c['nota_ficha'], $c['datos_ficha']);
        }

        if ($accion === 'borrar') {
            // A la papelera (30 días). Solo los renglones de prueba se borran de verdad. Hasta el 12/12/2026 también se
            // borraba de verdad con "definitivo", que ninguna pantalla mandaba y quien edita contratos podía pedir.
            if (!empty($c['prueba'])) { $borrar_adj[] = $id; unset($d['contratos'][$id]); }
            else bs_contrato_a_papelera($d, $id);
        } else {
            $c['actualizado'] = $ahora;
            $d['contratos'][$id] = $c;
        }
    }

    if (!bs_write_json_atomic(BS_CONTRATOS_FILE, $d)) bs_contratos_salir($fp, 'No se pudo guardar', 500);
    foreach ($borrar_adj as $k) bs_contrato_adj_borrar($k);
    bs_lock_release($fp);
    bs_ok(array_merge(['id' => $id], $extra));

} catch (Throwable $e) {
    bs_lock_release($fp);
    bs_error('Excepción: ' . $e->getMessage(), 500);
}
