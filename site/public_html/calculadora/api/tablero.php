<?php
// ============================================================
// tablero.php — Tablero de obras (4 etapas + retiro en local)
// BlackStones Marmolería · Registry de Presupuestos
// ============================================================
// GET  /api/tablero.php
//   Una tarjeta por cada cotización en estado "aprobado". La obra entra
//   sola al tablero cuando el presupuesto se aprueba, y sale cuando pasa
//   a "entregado" (eso lo sigue haciendo state.php, sin cambios).
//
// POST /api/tablero.php
//   Body JSON: { "cliente_nro": "0042", "sub": 3, "accion": "...", ... }
//     accion "check" → { "clave": "medida", "valor": true }
//                      La seña pide además el monto que trajo el medidor:
//                      { "clave": "sena", "valor": true, "monto": 250000, "moneda": "ARS" | "USD", "cotizacion": 1645, "cotizacion_auto": true }
//                      (la cotización es de la seña en dólares; dueño, 8/12/2026: "si es en USD, debe ponerse la
//                      cotización del día"; viaja con la seña a su contrato)
//                      Con "fecha": "2026-11-10" la seña queda con ese día y no con el de hoy: lo manda
//                      Relación-Contrato cuando la seña es la del contrato, que ya tiene su fecha (9/12/2026).
//                      Sin fecha es de hoy; si la ficha ya tenía seña y se corrige el monto, conserva su día.
//                      Piso y ascensor pide cómo sube la pieza:
//                      { "clave": "acceso", "valor": true, "modo": "pb" | "ascensor" | "escalera", "pisos": 3 }
//                      La bacha pide de quién es:
//                      { "clave": "bacha", "valor": true, "origen": "nuestra" | "cliente" | "no" }
//                      Instaladores pide quiénes van (uno o varios de $BS_INSTALADORES):
//                      { "clave": "equipo", "valor": true, "personas": ["Negro", "David"] }
//                      Fabricadores, igual, con $BS_FABRICADORES:
//                      { "clave": "fabrica", "valor": true, "personas": ["Pedro"] }
//                      Medidor, igual, con $BS_MEDIDORES:
//                      { "clave": "medidor", "valor": true, "personas": ["Cesar"] }
//                      En una ficha que se retira vale además ["Sin medición"], sola: deja la obra como
//                      ya medida ("Medido" queda puesto solo, y se va si después se le pone un medidor).
//     accion "fecha" → { "fecha": "2026-11-24" }   ("" la borra)
//                      En Por instalar el turno lleva hora: { "fecha": "2026-11-24", "hora": "09:30" }
//     accion "nota"  → { "nota": "Falta la bacha" } ("" la borra; puede llevar saltos de línea)
//     accion "plazo" → { "fecha": "2026-12-16" }   plazo de entrega puesto a mano ("" vuelve al calculado).
//                      Lo usan el calendario, la ventana del contrato (dueño, 9/12/2026; con "desde_contrato")
//                      y, en una ficha que se retira, el tilde "Plazo de entrega". Es un solo dato: el
//                      'plazo' de la ficha. Si el día coincide con el plazo normal, queda el normal.
//     accion "sena_fecha" → { "fecha": "2026-11-10" }   el día de la seña que la ficha ya tiene. Lo manda
//                      Relación-Contrato cuando la seña es la misma y en el contrato figura con otro día.
//     accion "retira" → { "valor": true | false }  la mesada se retira (dueño, 4/12/2026). El dato es del
//                      contrato: lo manda Relación-Contrato. Cambia los tildes de Por medir y de Por
//                      instalar de esa ficha (ver $BS_ETAPAS_RETIRA en _tablero.php).
//     accion "cortando" → { "valor": true | false }  "Cortando ahora" (dueño, 17/12/2026): la ficha está en la
//                      mesa de corte y se ve de otro color. Solo en Por cortar y sin "Cortado"; se apaga solo al
//                      marcar "Cortado" y al salir de Por cortar.
//     accion "fabricando" → { "valor": true | false }  "Fabricando ahora" (dueño, 17/12/2026: "lo del on/off que
//                      hicimos para por cortar también lo quiero para fabricar"): lo mismo, en Por fabricar y sin
//                      "Fabricado"; se apaga solo al marcar "Fabricado" y al salir de Por fabricar.
//     accion "bacha" → { "origen": "nuestra" | "cliente" | "no", "modelo": "Johnson E37" }
//                      Anota de quién es la bacha SIN tildar "Tenemos la bacha"
//                      (lo usa "Cargar obra"). Con "no" sí queda tildado.
//                      Vale en cualquier etapa: "Editar obra" lo usa para
//                      cargar o corregir el modelo después de Por medir.
//                      Con "desde_contrato": true (lo manda Relación-Contrato, dueño 7/12/2026), si la
//                      pileta de verdad cambia se agrega solo un renglón a la nota de la ficha
//                      ("7/12 · Modelo de pileta: A → B") y la respuesta lo trae en "renglon".
//     accion "borrar" → borra la ficha: tildes, datos y adjuntos de la obra
//     accion "mover" → { "a": "fabricar" }  (arrastre: etapa de destino)
//                      { "hacia": "adelante" | "atras" | "retiro" }  (botones)
//                      "retiro" saca la obra de las columnas y la pasa al
//                      cuadro "Retiro en local". Desde ahí, "atras" la
//                      devuelve a la columna de la que salió.
//
// Fotos de bacha y planos: los sube y los sirve tablero-adjunto.php.
// Acá solo se listan en cada tarjeta ("adjuntos").
//
// Storage propio: bs-data/tablero/obras.json
//   Vive aparte de clientes/ a propósito: no cambia el JSON contract del
//   registry y la calc/hub siguen funcionando igual si este archivo falta.
//   Clave de cada obra: "{cliente_nro}-{sub}".
// ============================================================

require_once __DIR__ . '/_tablero.php';
require_once __DIR__ . '/_auth.php';

// Mientras se sube una versión nueva puede quedar, por unos segundos, el _tablero.php anterior, que todavía no trae
// bs_tablero_clientes(): ahí se leen los clientes como se leían antes, abriendo cada archivo.
if (!function_exists('bs_tablero_clientes')) {
    function bs_tablero_clientes() {
        $out = [];
        foreach (@scandir(BS_CLIENTES_DIR) ?: [] as $f) {
            if (!preg_match('/^(\d{4,})\.json$/', $f)) continue;
            $c = bs_read_json(BS_CLIENTES_DIR . '/' . $f);
            if ($c) $out[] = $c;
        }
        return $out;
    }
}

// Leer: quien ve el tablero. Cambiar: quien lo opera; salvo el dato de la bacha (de quién es y
// qué modelo), que también lo puede cargar quien tiene 'tablero_bacha' sin operar nada más.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    bs_require_permiso('tablero');
} else {
    $bs_pre = json_decode((string)@file_get_contents('php://input'), true);
    bs_require_permiso((is_array($bs_pre) && ($bs_pre['accion'] ?? '') === 'bacha') ? 'tablero_bacha' : 'tablero_operar');
}
bs_check_csrf();

// EL TABLERO EN VIVO (dueño, 17/12/2026: "varios lo usamos, pero hay que hacer refresh por actualizaciones"). La pantalla
// pregunta cada pocos segundos si algo cambió: GET ?v=1 → { v, vc, pagina }, sin leer las fichas (bs_tablero_sello() en
// _tablero.php). "v" cambia con las fichas, los presupuestos, los clientes y el día; "vc", con los contratos; "pagina",
// cuando se sube una página del tablero nueva. Solo si cambia "v" la pantalla trae todo (el GET de siempre, que también
// manda "v").
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['v'])) {
    bs_ok(['v' => bs_tablero_sello(), 'vc' => bs_tablero_sello_contratos(), 'pagina' => bs_tablero_sello_pagina()]);
}

bs_ensure_dirs();

date_default_timezone_set('America/Argentina/Buenos_Aires');

// Las funciones que leen una obra (material, seña, historial, acceso, zona) viven en _tablero.php:
// las usa también el cierre del mes (cierre-mes.php).

// ============================================================
// GET — listar tarjetas
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // El sello se saca ANTES de leer: si algo se escribe mientras tanto, la pantalla ve un sello viejo y vuelve a pedir.
    $bs_sello = bs_tablero_sello();
    $bs_sello_c = bs_tablero_sello_contratos();
    $tablero = bs_tablero_leer();
    $cards = [];
    $en_papelera = 0; // fichas borradas que todavía se pueden recuperar
    // Obras archivadas (entregadas) que pasaron por el tablero: se pueden devolver desde "Archivadas".
    // Las ventas históricas cargadas a mano en el hub no tienen registro en el tablero y no cuentan.
    $archivadas = [];

    if (is_dir(BS_CLIENTES_DIR)) {
        // Los clientes llegan ya leídos y sin lo que el tablero no mira de cada presupuesto: bs_tablero_clientes(), en
        // _tablero.php, que no vuelve a abrir en cada pedido los archivos que no cambiaron (20/12/2026).
        foreach (bs_tablero_clientes() as $cliente_obj) {
            $cli = $cliente_obj['cliente'] ?? [];
            $cliente_nro = (string)($cliente_obj['cliente_nro'] ?? '');
            $cots = $cliente_obj['cotizaciones'] ?? [];

            foreach ($cots as $cot) {
                if (($cot['estado'] ?? '') === 'papelera') $en_papelera++;
                if (($cot['estado'] ?? '') === 'entregado' && isset($tablero['obras'][$cliente_nro . '-' . intval($cot['sub'] ?? 0)])) {
                    $at = strtotime((string)($cot['entregado_at'] ?? '')) ?: time();
                    $archivadas[] = [
                        'key' => $cliente_nro . '-' . intval($cot['sub'] ?? 0), 'cliente_nro' => $cliente_nro, 'sub' => intval($cot['sub'] ?? 0),
                        'nombre' => (string)($cli['nombre'] ?? ''), 'material' => bs_tablero_material($cot)[0], 'manual' => !empty($cot['manual']),
                        'archivada' => date('Y-m-d', $at),
                        'quedan' => max(0, BS_ARCHIVADAS_DAYS - intval(floor((time() - $at) / 86400))),
                    ];
                }
                if (($cot['estado'] ?? '') !== 'aprobado') continue;

                $sub = intval($cot['sub'] ?? 0);
                $key = $cliente_nro . '-' . $sub;
                $obra = array_merge(bs_tablero_obra_vacia(), $tablero['obras'][$key] ?? []);
                if (!isset($BS_ETAPAS[$obra['etapa']])) $obra['etapa'] = 'medir';
                $obra = bs_tablero_normalizar($obra);

                list($material, $plazo) = bs_tablero_material($cot);

                // Plazo prometido: medición + plazo en días CORRIDOS (cuentan sábados,
                // domingos y feriados). 'limite' es ese día exacto; 'semana', el lunes
                // de su semana. Sin medida tomada todavía no hay estimación.
                // El plazo se puede fijar a mano (desde el calendario): si hay uno,
                // manda sobre el calculado. 'limite_auto' queda como referencia.
                $semana = '';
                $limite_auto = '';
                if (bs_tablero_fecha_valida($obra['medido_at'])) {
                    $limite_auto = date('Y-m-d', strtotime($obra['medido_at'] . ' +' . $plazo . ' days'));
                }
                $plazo_manual = bs_tablero_fecha_valida((string)$obra['plazo']);
                $limite_dia = $plazo_manual ? (string)$obra['plazo'] : $limite_auto;
                if ($limite_dia !== '') {
                    $limite = strtotime($limite_dia);
                    $semana = date('Y-m-d', strtotime('-' . (intval(date('N', $limite)) - 1) . ' days', $limite));
                }

                // Lugar en la cola: desde cuándo está en esta etapa.
                $desde = (string)$obra['desde'];
                if ($desde === '') $desde = bs_tablero_aprobado_at($cot);

                list($historia, $hitos) = bs_tablero_historia($obra, bs_tablero_aprobado_at($cot));
                // Cuántos días lleva en la etapa en la que está (null si no se sabe desde cuándo).
                $bs_desde_dia = substr($desde, 0, 10);
                $etapa_dias = bs_tablero_fecha_valida($bs_desde_dia) ? bs_tablero_dias_entre($bs_desde_dia, date('Y-m-d')) : null;

                $cards[] = [
                    'key'         => $key,
                    'cliente_nro' => $cliente_nro,
                    'sub'         => $sub,
                    'nombre'      => (string)($cli['nombre'] ?? ''),
                    'celular'     => (string)($cli['celular'] ?? ''),
                    'direccion'   => (string)($cli['direccion'] ?? ''),
                    'concepto'    => (string)($cot['concepto'] ?? ''),
                    'material'    => $material,
                    'zona'        => bs_tablero_zona($cot),
                    // Las obras cargadas a mano no tienen presupuesto detallado para abrir.
                    'manual'      => !empty($cot['manual']), // cargada a mano desde el tablero
                    // El N° de su contrato enlazado, para mostrar en vez de "Sin N°" (solo fichas a mano).
                    'nro_contrato' => !empty($cot['manual']) ? (string)($obra['nro_contrato'] ?? '') : '',
                    'tiene_detalle' => empty($cot['manual']) && isset($cot['presupuesto']) && is_array($cot['presupuesto']),
                    'etapa'       => $obra['etapa'],
                    // "Cortando ahora" (17/12/2026): en la mesa de corte. Solo vale en Por cortar y sin "Cortado".
                    'cortando'    => $obra['etapa'] === 'cortar' && !empty($obra['cortando']) && empty($obra['checks']['cortado']),
                    // "Fabricando ahora" (17/12/2026): lo mismo en Por fabricar, mientras no tenga "Fabricado".
                    'fabricando'  => $obra['etapa'] === 'fabricar' && !empty($obra['fabricando']) && empty($obra['checks']['fabricado']),
                    // La mesada se retira (lo dice su contrato): sus tildes salen de 'etapas_retira'.
                    'retira'      => bs_tablero_retira($obra),
                    'fecha'       => bs_tablero_fecha_valida($obra['fecha']) ? $obra['fecha'] : '',
                    'hora'        => (bs_tablero_fecha_valida($obra['fecha']) && bs_tablero_hora_valida($obra['hora'])) ? $obra['hora'] : '',
                    'checks'      => (object)array_filter((array)$obra['checks']),
                    'medido_at'   => bs_tablero_fecha_valida($obra['medido_at']) ? $obra['medido_at'] : '',
                    // Día en que se cumplió el botón de la etapa actual (medido / cortado).
                    'boton_at'    => (function ($o) use ($BS_ETAPAS) {
                        $b = (string)($BS_ETAPAS[$o['etapa']]['boton'] ?? '');
                        $at = in_array($b, ['medido', 'cortado', 'fabricado', 'instalado'], true) ? ($o[$b . '_at'] ?? '') : '';
                        return bs_tablero_fecha_valida((string)$at) ? $at : '';
                    })($obra),
                    // La nota es texto libre y a veces lleva plata ("Saldo $ …"): a quien no la ve se le tapa el monto.
                    // Quién dio cada aprobación que está tildada: { qc_medicion: "Nombre", … }
                    'por'         => (object)array_filter(array_map(function ($cid) use ($obra) {
                        return empty($obra['checks'][$cid]) ? '' : bs_tablero_tilde_por($obra, $cid);
                    }, array_combine(array_keys($BS_TILDES_APROBACION), array_keys($BS_TILDES_APROBACION)))),
                    'nota'        => auth_puede('tablero_plata') ? (string)$obra['nota'] : auth_tapar_plata((string)$obra['nota']),
                    'historia'    => $historia,
                    'hitos'       => $hitos,
                    // La seña solo la ve quien tiene permiso; al resto no le sale del servidor.
                    'sena'        => auth_puede('tablero_plata') ? bs_tablero_sena($obra) : null,
                    // Qué día entró esa seña (dueño, 9/12/2026: se ve en la ficha del calendario).
                    'sena_fecha'  => auth_puede('tablero_plata') ? bs_tablero_sena_fecha($obra) : '',
                    'acceso'      => bs_tablero_acceso($obra),
                    'bacha'       => in_array($obra['bacha'], ['nuestra', 'cliente', 'no'], true) ? $obra['bacha'] : '',
                    'bacha_modelo' => (string)($obra['bacha_modelo'] ?? ''),
                    // La que se retira no lleva instaladores (dueño, 9/12/2026): si le habían cargado alguno antes de
                    // marcarla como retiro, no se manda a ninguna pantalla. No se borran: si deja de retirarse, vuelven.
                    'equipo'      => bs_tablero_retira($obra) ? [] : array_values(array_intersect($BS_INSTALADORES, (array)$obra['equipo'])),
                    'fabrica'     => array_values(array_intersect($BS_FABRICADORES, (array)($obra['fabrica'] ?? []))),
                    'cortador'    => array_values(array_intersect($BS_CORTADORES, (array)($obra['cortador'] ?? []))),
                    'medidor'     => array_values(array_intersect(bs_tablero_personas_lista('medidor'), (array)($obra['medidor'] ?? []))),
                    'adjuntos'    => array_map(function ($a) {
                        return ['id' => $a['id'], 'tipo' => $a['tipo'], 'pdf' => $a['ext'] === 'pdf', 'link' => $a['ext'] === 'link' ? $a['url'] : '',
                            // ¿lo puede borrar o girar el que está mirando? (los suyos siempre; los ajenos, con permiso)
                            'mio' => bs_tablero_adj_mio($a)];
                    }, bs_tablero_adjuntos($obra)),
                    'semana'      => $semana,
                    'limite'      => $limite_dia,
                    'limite_auto' => $limite_auto,
                    'plazo_manual' => $plazo_manual,
                    'plazo_dias'  => $plazo,
                    'desde'       => $desde,
                    'etapa_dias'  => $etapa_dias,
                ];
            }
        }
    }

    $etapas_out = [];
    $con_obras = [];
    foreach ($cards as $c) $con_obras[$c['etapa']] = true;
    // Cómo se le manda una etapa a la pantalla (vale para la común y para la de las fichas que se retiran).
    $bs_etapa_out = function ($id, $def) {
        $checks = [];
        foreach ($def['checks'] as $cid => $label) $checks[] = ['id' => $cid, 'label' => $label];
        return ['id' => $id, 'titulo' => $def['titulo'], 'aparte' => !empty($def['aparte']), 'oculta' => !empty($def['oculta']), 'fecha' => $def['fecha'], 'cierra' => $def['cierra'], 'confirma' => (string)($def['confirma'] ?? ''), 'exige_fecha' => !empty($def['exige_fecha']), 'pide_hora' => !empty($def['pide_hora']), 'avisa_fecha' => !empty($def['avisa_fecha']), 'sin_fecha' => (string)($def['sin_fecha'] ?? ''), 'boton' => (string)($def['boton'] ?? ''), 'boton_txt' => (string)($def['boton_txt'] ?? ''), 'boton_listo' => (string)($def['boton_listo'] ?? ''), 'pendientes' => (string)($def['pendientes'] ?? ''), 'urge' => array_values((array)($def['urge'] ?? [])), 'en_manos' => array_values((array)($def['en_manos'] ?? [])), 'hecha_txt' => array_values((array)($def['hecha_txt'] ?? [])), 'urge_txt' => (string)($def['urge_txt'] ?? ''), 'urge_ok_txt' => (string)($def['urge_ok_txt'] ?? ''), 'hecho' => (string)($def['hecho'] ?? ''), 'checks' => $checks];
    };
    foreach ($BS_ETAPAS as $id => $def) {
        // Una etapa desactivada solo se informa si todavía tiene alguna obra adentro.
        if (!empty($def['oculta']) && empty($con_obras[$id])) continue;
        $etapas_out[] = $bs_etapa_out($id, $def);
    }
    // Las etapas que cambian para una ficha que se retira, ya completas: la pantalla usa una u otra según la ficha.
    $etapas_retira = [];
    foreach ($BS_ETAPAS_RETIRA as $id => $_d) $etapas_retira[] = $bs_etapa_out($id, bs_tablero_etapa($id, ['retira' => true]));

    if (isset($_GET['archivadas'])) {
        bs_require_permiso('tablero_operar');
        usort($archivadas, function ($a, $b) { return strcmp($b['archivada'], $a['archivada']); });
        bs_ok(['dias' => BS_ARCHIVADAS_DAYS, 'obras' => $archivadas]);
    }
    bs_ok(['v' => $bs_sello, 'vc' => $bs_sello_c, 'hoy' => date('Y-m-d'), 'papelera' => auth_puede('tablero_operar') ? $en_papelera : 0, 'archivadas' => auth_puede('tablero_operar') ? count($archivadas) : 0, 'ventana' => BS_PLAZO_VENTANA, 'etapas' => $etapas_out,
        // "Se retira": sus etapas, la opción "Sin medición" del medidor y los días que se proponen para el plazo.
        'etapas_retira' => $etapas_retira, 'sin_medicion' => BS_SIN_MEDICION, 'plazo_retira' => BS_PLAZO_RETIRA_DIAS,
        'instaladores' => $BS_INSTALADORES, 'fabricadores' => $BS_FABRICADORES, 'cortadores' => $BS_CORTADORES, 'medidores' => $BS_MEDIDORES,
        // Los tildes que son aprobaciones (muestran quién los dio) y si el que mira puede darlas.
        'aprobaciones' => array_keys($BS_TILDES_APROBACION), 'puede_aprobar' => auth_puede('tablero_aprobar'), 'cards' => $cards]);
}

// ============================================================
// POST — modificar una tarjeta
// ============================================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    bs_error('Solo GET o POST', 405);
}

$body = json_decode(@file_get_contents('php://input'), true);
if (!is_array($body)) bs_error('Body JSON inválido');

$cliente_nro = str_pad((string)intval($body['cliente_nro'] ?? ''), 4, '0', STR_PAD_LEFT);
$sub = intval($body['sub'] ?? 0);
$accion = (string)($body['accion'] ?? '');

if (intval($cliente_nro) <= 0) bs_error('cliente_nro inválido');
if ($sub <= 0) bs_error('sub inválido');
if (!in_array($accion, ['check', 'fecha', 'plazo', 'sena_fecha', 'nota', 'bacha', 'nro_contrato', 'retira', 'cortando', 'fabricando', 'mover', 'borrar'], true)) bs_error('accion inválida');

// La obra tiene que existir como cotización aprobada: el tablero no crea
// obras, solo acompaña a las que el hub ya aprobó.
$cliente_obj = bs_read_json(BS_CLIENTES_DIR . '/' . $cliente_nro . '.json');
if (!$cliente_obj) bs_error('Cliente no encontrado', 404);
$aprobada = false; $es_manual = false; $cot_obra = null;
foreach ($cliente_obj['cotizaciones'] ?? [] as $cot) {
    if (intval($cot['sub'] ?? 0) === $sub && ($cot['estado'] ?? '') === 'aprobado') { $aprobada = true; $es_manual = !empty($cot['manual']); $cot_obra = $cot; break; }
}
if (!$aprobada) bs_error('Esa obra ya no está aprobada. Actualizá el tablero.', 409);

if (!is_dir(BS_TABLERO_DIR) && !@mkdir(BS_TABLERO_DIR, 0755, true)) {
    bs_error('No se pudo crear el directorio del tablero', 500);
}
$fp = bs_lock_acquire(BS_TABLERO_LOCK);
if (!$fp) bs_error('No se pudo adquirir lock', 500);

try {
    $tablero = bs_tablero_leer();
    $key = $cliente_nro . '-' . $sub;
    $obra = array_merge(bs_tablero_obra_vacia(), $tablero['obras'][$key] ?? []);
    if (!isset($BS_ETAPAS[$obra['etapa']])) $obra['etapa'] = 'medir';
    $obra = bs_tablero_normalizar($obra);
    if (!is_array($obra['hist'])) $obra['hist'] = [];

    $hoy = date('Y-m-d');
    $etapa = $obra['etapa'];
    // La definición de la etapa PARA ESTA FICHA: si la mesada se retira, cambian algunos tildes.
    $def = bs_tablero_etapa($etapa, $obra);
    // En el registro, el tilde de una ficha que se retira se nombra con su texto ("Retirado y conforme").
    if (bs_tablero_retira($obra)) $GLOBALS['bs_registro_mas'] = ['retira' => 'si'];

    // Borrar la ficha: se van sus tildes, datos, fotos y planos. Lo que
    // pasa con el presupuesto lo decide el tablero después (delete.php si
    // la obra se cargó a mano, state.php → "enviado" si vino de la calc).
    if ($accion === 'borrar') {
        bs_tablero_borrar_carpeta($key);
        unset($tablero['obras'][$key]);
        if (!bs_write_json_atomic(BS_TABLERO_FILE, $tablero)) {
            bs_lock_release($fp);
            bs_error('No se pudo guardar el tablero', 500);
        }
        bs_lock_release($fp);
        bs_ok(['key' => $key, 'borrada' => true]);
    }

    if ($accion === 'check') {
        $clave = (string)($body['clave'] ?? '');
        $valor = !empty($body['valor']);
        if (!isset($def['checks'][$clave])) {
            bs_lock_release($fp);
            bs_error('Ese tilde no es de esta etapa. Actualizá el tablero.', 409);
        }
        // "Plazo de entrega" no se tilda: está puesto cuando la ficha tiene su plazo (accion "plazo").
        if ($clave === 'plazo') {
            bs_lock_release($fp);
            bs_error('El plazo de entrega se pone con su fecha.');
        }
        // "Turno confirmado": no se confirma un turno que no tiene día (ni hora, donde la hora es obligatoria).
        if ($valor && ($def['confirma'] ?? '') === $clave) {
            $bs_falta_hora = !empty($def['exige_fecha']) && !empty($def['pide_hora']) && !bs_tablero_hora_valida($obra['hora']);
            if (!bs_tablero_fecha_valida($obra['fecha']) || $bs_falta_hora) {
                bs_lock_release($fp);
                bs_error('Primero poné el día' . ($bs_falta_hora ? ' y la hora' : '') . ' del turno: no se puede confirmar un turno que no está puesto.');
            }
        }
        // Las aprobaciones: las da quien tiene el permiso, y no se aprueba lo que todavía no se hizo.
        if (isset($BS_TILDES_APROBACION[$clave])) {
            if (!auth_puede('tablero_aprobar')) {
                bs_lock_release($fp);
                bs_error('Tu usuario no puede dar aprobaciones.', 403);
            }
            $pide = $BS_TILDES_APROBACION[$clave]['pide'];
            if ($valor && $pide !== '' && empty($obra['checks'][$pide])) {
                bs_lock_release($fp);
                bs_error($BS_TILDES_APROBACION[$clave]['falta']);
            }
        }

        // La seña es el bloqueante de salida de "Por medir": no alcanza con
        // tildar, hay que cargar cuánto se cobró.
        if ($clave === 'sena') {
            if ($valor) {
                $monto = round(floatval($body['monto'] ?? 0), 2);
                $moneda = (($body['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS';
                if ($monto <= 0 || $monto > 999999999) {
                    bs_lock_release($fp);
                    bs_error('Cargá el monto de la seña.');
                }
                // La seña que se carga acá pasa después al contrato (contratos.php "de_ficha", 19/11/2026).
                // Al revés, el contrato le pasa la suya al tablero solo cuando el tablero no tiene ("solo_si_vacia"): si entre que se abrió el
                // contrato y se guardó alguien ya la cargó acá, no se toca (barrido del 18/11/2026).
                if (!empty($body['solo_si_vacia']) && !empty($obra['sena']['monto'])) {
                    bs_lock_release($fp);
                    $GLOBALS['bs_no_registrar'] = true;
                    bs_ok(['sin_cambios' => true, 'motivo' => 'el tablero ya tiene seña']);
                }
                // La seña en dólares lleva a cuánto se tomó el dólar (dueño, 8/12/2026). La ventana del tablero la pide
                // siempre; acá es opcional, porque el contrato también manda su seña por este camino sin ella.
                $cot = 0;
                if ($moneda === 'USD' && isset($body['cotizacion']) && $body['cotizacion'] !== '' && is_numeric($body['cotizacion'])) {
                    $cot = round(floatval($body['cotizacion']), 2);
                    if ($cot < 1 || $cot > 1000000) {
                        bs_lock_release($fp);
                        bs_error('La cotización del dólar no parece correcta.');
                    }
                }
                // El día de la seña: hoy, salvo que venga con el suyo. Lo manda Relación-Contrato cuando la seña
                // es la del contrato, que ya tiene su fecha (9/12/2026). Una fecha rara o del futuro no se toma.
                $bs_sena_dia = trim((string)($body['fecha'] ?? ''));
                if (!bs_tablero_fecha_valida($bs_sena_dia) || strcmp($bs_sena_dia, $hoy) > 0) {
                    // Sin fecha: hoy. Pero si la ficha ya tenía seña y lo que se corrige es el monto, sigue siendo la
                    // seña de aquel día: el día de la seña marca el día del contrato, y no cambia por corregir un número.
                    $bs_sena_dia = bs_tablero_sena_fecha($obra) ?: $hoy;
                }
                // Con la cotización va de dónde salió: del "Dólar del día" o escrita a mano (9/12/2026). Viaja con la seña al contrato.
                $obra['sena'] = ['monto' => $monto, 'moneda' => $moneda, 'at' => $bs_sena_dia] + ($cot > 0 ? ['cotizacion' => $cot] : [])
                    + (($cot > 0 && array_key_exists('cotizacion_auto', $body)) ? ['cot_auto' => !empty($body['cotizacion_auto'])] : []);
            } else {
                $obra['sena'] = null;
            }
        }

        // Piso y ascensor es un dato de la medición que después usa el que
        // instala (por escalera se cobra por piso): se guarda cómo sube.
        if ($clave === 'acceso') {
            if ($valor) {
                $modo = (string)($body['modo'] ?? '');
                $pisos = intval($body['pisos'] ?? 0);
                if (!in_array($modo, ['pb', 'ascensor', 'escalera'], true)) {
                    bs_lock_release($fp);
                    bs_error('Elegí cómo sube la pieza.');
                }
                if ($modo === 'escalera' && ($pisos < 1 || $pisos > 60)) {
                    bs_lock_release($fp);
                    bs_error('Cargá cuántos pisos por escalera.');
                }
                $obra['acceso'] = ['modo' => $modo, 'pisos' => ($modo === 'escalera') ? $pisos : 0];
            } else {
                $obra['acceso'] = null;
            }
        }

        // La bacha: de quién es (la proveemos nosotros, la trae el cliente, o no lleva).
        if ($clave === 'bacha') {
            if ($valor) {
                $origen = (string)($body['origen'] ?? '');
                if (!in_array($origen, ['nuestra', 'cliente', 'no'], true)) {
                    bs_lock_release($fp);
                    bs_error('Elegí de quién es la bacha.');
                }
                // El modelo de la bacha se carga junto con el tilde: es lo que el
                // cortador necesita para el traforo. Es obligatorio solo cuando la
                // bacha es nuestra (la proveemos y sabemos cuál es). Si es del
                // cliente es opcional, y si la obra no lleva bacha no aplica.
                $modelo = trim(preg_replace('/\s+/u', ' ', (string)($body['modelo'] ?? '')));
                if (mb_strlen($modelo) > 80) {
                    bs_lock_release($fp);
                    bs_error('El modelo de la bacha es demasiado largo.');
                }
                if ($origen === 'no') $modelo = '';
                elseif ($origen === 'nuestra' && $modelo === '') {
                    bs_lock_release($fp);
                    bs_error('Poné el modelo de la bacha.');
                }
                $obra['bacha'] = $origen;
                $obra['bacha_modelo'] = $modelo;
            } else {
                $obra['bacha'] = '';
                $obra['bacha_modelo'] = '';
            }
        }

        // Instaladores y fabricadores: uno o varios de su lista.
        if (isset($BS_TILDES_PERSONAS[$clave])) {
            $campo = $BS_TILDES_PERSONAS[$clave][1];
            $lista = bs_tablero_personas_lista($clave, $obra); // en una ficha que se retira, el medidor puede ser "Sin medición"
            if ($valor) {
                $elegidos = array_values(array_intersect($lista, (array)($body['personas'] ?? $body['equipo'] ?? [])));
                if (!$elegidos) {
                    bs_lock_release($fp);
                    $quien = ['medidor' => 'quién mide', 'cortador' => 'quién corta', 'fabrica' => 'quiénes fabrican', 'equipo' => 'quiénes instalan'];
                    bs_error('Elegí ' . $quien[$clave] . '.');
                }
                if (count($elegidos) > 1 && in_array(BS_SIN_MEDICION, $elegidos, true)) {
                    bs_lock_release($fp);
                    bs_error('"' . BS_SIN_MEDICION . '" va sola: o va alguien a medir, o no hay medición.');
                }
                $obra[$campo] = $elegidos;
            } else {
                $obra[$campo] = [];
            }
        }

        if ($valor) $obra['checks'][$clave] = true;
        else unset($obra['checks'][$clave]);

        // Cuándo se tildó cada cosa: es lo que después arma el historial de la obra.
        if (!is_array($obra['tildes_at'] ?? null)) $obra['tildes_at'] = [];
        if ($valor) $obra['tildes_at'][$clave] = ($clave === 'sena' && isset($bs_sena_dia)) ? $bs_sena_dia : $hoy; // la seña, con su día
        else unset($obra['tildes_at'][$clave]);

        // Quién lo tildó (desde que hay usuarios). Se muestra en las aprobaciones.
        if (!is_array($obra['tildes_por'] ?? null)) $obra['tildes_por'] = [];
        $bs_yo = auth_usuario();
        if ($valor && $bs_yo && empty($bs_yo['viejo'])) $obra['tildes_por'][$clave] = ['u' => $bs_yo['usuario'], 'n' => $bs_yo['nombre']];
        else unset($obra['tildes_por'][$clave]);

        // Si se saca el tilde del que depende una aprobación, la aprobación se cae con él:
        // sacar "Medido" deja sin efecto "Medición aprobada".
        if (!$valor) {
            foreach ($BS_TILDES_APROBACION as $ap => $regla) {
                if ($regla['pide'] === $clave && !empty($obra['checks'][$ap])) {
                    unset($obra['checks'][$ap], $obra['tildes_at'][$ap], $obra['tildes_por'][$ap]);
                }
            }
        }

        // "Medido", "Cortado" y "Fabricado" son los botones de etapa: guardan el día en
        // que se hicieron. Son independientes de los demás tildes: tildar
        // "Medidas y planos listos" NO marca la obra como medida, ni
        // "Corte aprobado" la marca como cortada. Así un tilde común nunca
        // le cambia a una ficha su lugar en la cola.
        if ($clave === 'medido') {
            if ($valor) {
                // Desde ese día se cuenta el plazo de entrega: la fecha de
                // medición cargada si ya pasó; si no, hoy.
                $f = $obra['fecha'];
                $obra['medido_at'] = (bs_tablero_fecha_valida($f) && $f <= $hoy) ? $f : $hoy;
            } else {
                $obra['medido_at'] = '';
            }
            unset($obra['medido_auto']); // lo tocó una persona: ya no es el que puso solo "Sin medición"
        }
        // "Sin medición" (fichas que se retiran): no hay nada que ir a medir, así que "Medido" queda puesto
        // solo, igual que "No lleva" deja puesto "Tenemos la bacha". Si después se le pone un medidor (o se
        // le saca), ese "Medido" automático se va, y con él la aprobación de la medición: si no, la obra
        // salía de Por medir sin que nadie la midiera.
        if ($clave === 'medidor') {
            if (bs_tablero_sin_medicion($obra)) {
                if (empty($obra['checks']['medido'])) {
                    $obra['checks']['medido'] = true;
                    $obra['tildes_at']['medido'] = $hoy;
                    unset($obra['tildes_por']['medido']);
                    $obra['medido_at'] = $hoy;
                    $obra['medido_auto'] = true;
                }
            } elseif (!empty($obra['medido_auto'])) {
                unset($obra['checks']['medido'], $obra['tildes_at']['medido'], $obra['tildes_por']['medido'], $obra['medido_auto']);
                $obra['medido_at'] = '';
                foreach ($BS_TILDES_APROBACION as $ap => $regla) {
                    if ($regla['pide'] === 'medido') unset($obra['checks'][$ap], $obra['tildes_at'][$ap], $obra['tildes_por'][$ap]);
                }
            }
        }
        if ($clave === 'cortado' || $clave === 'fabricado' || $clave === 'instalado') {
            $obra[$clave . '_at'] = $valor ? $hoy : '';
        }
        // Cortada, ya no está en la mesa de corte: "Cortando ahora" se apaga solo (ver la acción "cortando").
        if ($clave === 'cortado' && $valor) unset($obra['cortando']);
        // Lo mismo con "Fabricado" y "Fabricando ahora".
        if ($clave === 'fabricado' && $valor) unset($obra['fabricando']);

    } elseif ($accion === 'fecha') {
        // El Cronograma del calendario manda en qué etapa cree que está la obra ("en_etapa"). Si ya
        // pasó a otra, no se le escribe el turno de medición a una obra que está en Por cortar.
        $bs_en = (string)($body['en_etapa'] ?? '');
        if ($bs_en !== '' && $bs_en !== $etapa) {
            bs_lock_release($fp);
            bs_error('Esa obra ya no está en ' . ($BS_ETAPAS[$bs_en]['titulo'] ?? 'esa etapa') . ': ahora está en ' . $BS_ETAPAS[$etapa]['titulo'] . '.', 409);
        }
        $fecha = trim((string)($body['fecha'] ?? ''));
        if ($fecha !== '' && !bs_tablero_fecha_valida($fecha)) {
            bs_lock_release($fp);
            bs_error('Fecha inválida');
        }
        $bs_turno_antes = [(string)$obra['fecha'], (string)$obra['hora']];
        $obra['fecha'] = $fecha;

        // La hora solo existe en las etapas que la piden, y siempre atada a una fecha.
        $hora = trim((string)($body['hora'] ?? ''));
        if ($fecha === '' || empty($def['pide_hora'])) $hora = '';
        if ($hora !== '' && !bs_tablero_hora_valida($hora)) {
            bs_lock_release($fp);
            bs_error('Hora inválida');
        }
        $obra['hora'] = $hora;
        // Cambió el día o la hora: lo que el cliente confirmó era el turno anterior. El tilde se cae solo.
        $bs_conf = (string)($def['confirma'] ?? '');
        if ($bs_conf !== '' && $bs_turno_antes !== [$fecha, $hora] && !empty($obra['checks'][$bs_conf])) {
            unset($obra['checks'][$bs_conf]);
            if (is_array($obra['tildes_at'] ?? null)) unset($obra['tildes_at'][$bs_conf]);
            if (is_array($obra['tildes_por'] ?? null)) unset($obra['tildes_por'][$bs_conf]);
        }

    } elseif ($accion === 'plazo') {
        // Plazo de entrega fijado a mano. Vacío = volver al calculado
        // (medición + 20 días corridos).
        $fecha = trim((string)($body['fecha'] ?? ''));
        if ($fecha !== '' && !bs_tablero_fecha_valida($fecha)) {
            bs_lock_release($fp);
            bs_error('Fecha inválida');
        }
        // Si el día que se pone es justo el plazo normal, no hay nada "a mano": queda el normal. La regla vive acá
        // (9/12/2026) porque el plazo se pone desde tres lados: el tablero, el calendario y la ventana del contrato.
        // En una ficha que se retira el plazo es siempre un día definido, así que se guarda aunque coincida.
        if ($fecha !== '' && !bs_tablero_retira($obra) && bs_tablero_fecha_valida($obra['medido_at']) && is_array($cot_obra)
            && $fecha === date('Y-m-d', strtotime($obra['medido_at'] . ' +' . bs_tablero_material($cot_obra)[1] . ' days'))) $fecha = '';
        // En el registro se dice si se cambió desde la ventana del contrato.
        if (!empty($body['desde_contrato'])) $GLOBALS['bs_registro_mas'] = array_merge((array)($GLOBALS['bs_registro_mas'] ?? []), ['desde' => 'contrato']);
        $obra['plazo'] = $fecha;
        // Cuándo se definió: en una ficha que se retira es el tilde "Plazo de entrega", y va al historial.
        if (!is_array($obra['tildes_at'] ?? null)) $obra['tildes_at'] = [];
        if ($fecha !== '') $obra['tildes_at']['plazo'] = $hoy;
        else unset($obra['tildes_at']['plazo']);

    } elseif ($accion === 'sena_fecha') {
        // El día de la seña de la ficha se pone al día con el de su contrato (dueño, 9/12/2026: "en el calendario,
        // en la ficha, necesito ver las fechas de seña"). Lo manda Relación-Contrato, que es donde manda la plata,
        // cuando la seña es la misma (mismo monto y moneda) y solo cambia el día. Acá no se toca ningún monto.
        $fecha = trim((string)($body['fecha'] ?? ''));
        if (!bs_tablero_fecha_valida($fecha) || strcmp($fecha, $hoy) > 0) {
            bs_lock_release($fp);
            bs_error('Fecha inválida');
        }
        if (!bs_tablero_sena($obra)) {
            bs_lock_release($fp);
            bs_error('Esa ficha no tiene seña cargada.', 409);
        }
        if (bs_tablero_sena_fecha($obra) === $fecha) {
            bs_lock_release($fp);
            $GLOBALS['bs_no_registrar'] = true;
            bs_ok(['sin_cambios' => true]);
        }
        $obra['sena']['at'] = $fecha;
        if (!is_array($obra['tildes_at'] ?? null)) $obra['tildes_at'] = [];
        if (!empty($obra['checks']['sena'])) $obra['tildes_at']['sena'] = $fecha; // en el historial, "Trajo la seña" con su día
        $GLOBALS['bs_registro_mas'] = array_merge((array)($GLOBALS['bs_registro_mas'] ?? []), ['auto' => 1]);

    } elseif ($accion === 'retira') {
        // La mesada se retira (dueño, 4/12/2026). El dato es del contrato: lo manda Relación-Contrato al
        // guardarlo y al abrir la página, igual que el N°. Acá solo se anota en la ficha: qué tildes cambian
        // sale de $BS_ETAPAS_RETIRA. No se borra ningún tilde: los que la ficha ya tenía y esta forma no usa
        // quedan guardados, y vuelven a verse si el contrato deja de decir que se retira.
        $bs_r = !empty($body['valor']);
        if ($bs_r === bs_tablero_retira($obra)) {
            bs_lock_release($fp);
            $GLOBALS['bs_no_registrar'] = true;
            bs_ok(['key' => $key, 'etapa' => $etapa, 'sin_cambios' => true]);
        }
        if ($bs_r) $obra['retira'] = true;
        else unset($obra['retira']);

    } elseif ($accion === 'cortando') {
        // "Cortando ahora" (dueño, 17/12/2026: "un switch binario"; "debe ser distintivo para ubicar rápidamente cuál
        // está en mesa de corte"). Un interruptor en los tres puntitos de la ficha: prendido, la ficha cambia de color.
        // Es de Por cortar y de una ficha que todavía no está cortada. Se apaga solo cuando se marca "Cortado" o
        // cuando la ficha sale de Por cortar. No es un tilde: no frena nada ni ordena la cola.
        $bs_v = !empty($body['valor']);
        if ($etapa !== 'cortar') {
            bs_lock_release($fp);
            bs_error('Esa obra ya no está en Por cortar: ahora está en ' . ($BS_ETAPAS[$etapa]['titulo'] ?? 'otra etapa') . '.', 409);
        }
        if ($bs_v && !empty($obra['checks']['cortado'])) {
            bs_lock_release($fp);
            bs_error('Esa obra ya está cortada. Si vuelve a la mesa de corte, primero sacale el tilde "Cortado".', 409);
        }
        if ($bs_v === !empty($obra['cortando'])) {
            bs_lock_release($fp);
            $GLOBALS['bs_no_registrar'] = true;
            bs_ok(['key' => $key, 'etapa' => $etapa, 'sin_cambios' => true]);
        }
        if ($bs_v) $obra['cortando'] = true;
        else unset($obra['cortando']);

    } elseif ($accion === 'fabricando') {
        // "Fabricando ahora" (dueño, 17/12/2026: "lo del on/off que hicimos para por cortar también lo quiero para
        // fabricar; en vez de cortando ahora, sería fabricando ahora"). El mismo interruptor, en Por fabricar: prendido,
        // la ficha se ve como la que está en la mesa de corte. Se apaga solo cuando se marca "Fabricado" o cuando la
        // ficha sale de Por fabricar. No es un tilde: no frena nada ni ordena la cola.
        $bs_v = !empty($body['valor']);
        if ($etapa !== 'fabricar') {
            bs_lock_release($fp);
            bs_error('Esa obra ya no está en Por fabricar: ahora está en ' . ($BS_ETAPAS[$etapa]['titulo'] ?? 'otra etapa') . '.', 409);
        }
        if ($bs_v && !empty($obra['checks']['fabricado'])) {
            bs_lock_release($fp);
            bs_error('Esa obra ya está fabricada. Si vuelve al taller, primero sacale el tilde "Fabricado".', 409);
        }
        if ($bs_v === !empty($obra['fabricando'])) {
            bs_lock_release($fp);
            $GLOBALS['bs_no_registrar'] = true;
            bs_ok(['key' => $key, 'etapa' => $etapa, 'sin_cambios' => true]);
        }
        if ($bs_v) $obra['fabricando'] = true;
        else unset($obra['fabricando']);

    } elseif ($accion === 'nota') {
        $nota = bs_tablero_nota($body['nota'] ?? ''); // con sus saltos de línea
        if (mb_strlen($nota) > BS_TABLERO_NOTA_MAX) {
            bs_lock_release($fp);
            bs_error('La nota es muy larga (máximo ' . BS_TABLERO_NOTA_MAX . ' caracteres)');
        }
        $obra['nota'] = $nota;

    } elseif ($accion === 'nro_contrato') {
        // El N° que se ve en una ficha cargada a mano: el de su contrato enlazado (dueño, 17/11/2026).
        // Lo escribe Relación-Contrato cuando el contrato tiene N°; vacío lo borra. No muda la ficha a
        // ningún presupuesto ni cambia su clave: es solo el número que se muestra en vez de "Sin N°".
        // Una ficha que viene de un presupuesto ya tiene su número y no lo lleva.
        $nro = trim((string)($body['nro'] ?? ''));
        if ($nro !== '' && !preg_match('/^\d{1,6}(?:-\d{1,3})?$/', $nro)) {
            bs_lock_release($fp);
            bs_error('El N° va como 0042, o 0042-2 si tiene versiones.');
        }
        if (!$es_manual) {
            bs_lock_release($fp);
            bs_error('Esa ficha viene de un presupuesto: ya tiene su N°.', 409);
        }
        $obra['nro_contrato'] = $nro;

    } elseif ($accion === 'bacha') {
        // De quién es la bacha, anotado al cargar la obra. Es un dato, no el
        // tilde: "Tenemos la bacha" se sigue tildando a mano cuando la bacha
        // está en el taller (ahí se exige el modelo si es nuestra). La única
        // excepción es "no lleva": no hay nada que esperar, queda tildado.
        // Vale en cualquier etapa: el modelo se puede cargar o corregir
        // cuando la obra ya salió de Por medir (lo usa "Editar obra").
        $origen = (string)($body['origen'] ?? '');
        if (!in_array($origen, ['nuestra', 'cliente', 'no'], true)) {
            bs_lock_release($fp);
            bs_error('Elegí de quién es la bacha.');
        }
        $modelo = trim(preg_replace('/\s+/u', ' ', (string)($body['modelo'] ?? '')));
        if (mb_strlen($modelo) > 80) {
            bs_lock_release($fp);
            bs_error('El modelo de la bacha es demasiado largo.');
        }
        if ($origen === 'no') $modelo = '';
        elseif ($origen === 'nuestra' && $modelo === '' && !empty($obra['checks']['bacha'])) {
            bs_lock_release($fp);
            bs_error('Poné el modelo de la bacha.');
        }
        $bs_bacha_antes = (string)($obra['bacha'] ?? '');
        // Desde el contrato (dueño, 7/12/2026): si la pileta de verdad cambia, el cambio deja solo su renglón en la
        // nota de la ficha ("7/12 · Modelo de pileta: A → B"), y de ahí pasa al contrato. Solo vale para quien
        // puede editar contratos: quien nada más anota la bacha no escribe notas. Ver _tablero.php.
        if (!empty($body['desde_contrato']) && auth_puede('contratos_editar') && function_exists('bs_tablero_renglon_bacha')) {
            $bs_renglon = bs_tablero_renglon_bacha($bs_bacha_antes, (string)($obra['bacha_modelo'] ?? ''), $origen, $modelo);
            if ($bs_renglon !== '') { $obra['nota'] = bs_tablero_nota_sumar((string)($obra['nota'] ?? ''), $bs_renglon); $bs_renglon_auto = $bs_renglon; }
            $GLOBALS['bs_registro_mas'] = array_merge((array)($GLOBALS['bs_registro_mas'] ?? []), ['desde' => 'contrato']);
        }
        $obra['bacha'] = $origen;
        $obra['bacha_modelo'] = $modelo;
        // "No lleva" tilda solo "Tenemos la bacha". Si después resulta que sí lleva, ese tilde automático
        // se va (barrido del 18/11/2026): si no, la obra salía de Por medir sin que nadie confirmara la bacha.
        if ($origen !== 'no' && $bs_bacha_antes === 'no' && isset($def['checks']['bacha'])) {
            unset($obra['checks']['bacha']);
            if (is_array($obra['tildes_at'] ?? null)) unset($obra['tildes_at']['bacha']);
            if (is_array($obra['tildes_por'] ?? null)) unset($obra['tildes_por']['bacha']);
        }
        if ($origen === 'no' && isset($def['checks']['bacha'])) {
            $obra['checks']['bacha'] = true;
            if (!is_array($obra['tildes_at'] ?? null)) $obra['tildes_at'] = [];
            $obra['tildes_at']['bacha'] = $hoy;
        }

    } else { // mover
        // Destino: una etapa puntual ("a", lo que manda el arrastre) o un
        // paso relativo ("hacia", lo que manda el botón Siguiente).
        $en_retiro = !empty($BS_ETAPAS[$etapa]['aparte']);
        $idx = array_search($etapa, $BS_ETAPA_IDS, true);
        $hacia = (string)($body['hacia'] ?? '');
        $nueva = (string)($body['a'] ?? '');

        if ($nueva === '') {
            if ($hacia === 'retiro') {
                $nueva = 'retiro';
            } elseif ($hacia === 'adelante' && !$en_retiro && $idx < count($BS_ETAPA_IDS) - 1) {
                $nueva = $BS_ETAPA_IDS[$idx + 1];
            } elseif ($hacia === 'adelante') {
                bs_lock_release($fp);
                bs_error('Ya está en la última etapa. Para cerrarla, archivala.');
            } elseif ($hacia === 'atras' && $en_retiro) {
                // Vuelve a la columna de la que salió.
                $nueva = $BS_ETAPA_IDS[0];
                foreach ($obra['hist'] as $h) {
                    if (($h['a'] ?? '') === 'retiro' && in_array($h['de'] ?? '', $BS_ETAPA_IDS, true)) $nueva = $h['de'];
                }
            } elseif ($hacia === 'atras' && $idx > 0) {
                $nueva = $BS_ETAPA_IDS[$idx - 1];
            } elseif ($hacia === 'atras') {
                bs_lock_release($fp);
                bs_error('Ya está en la primera etapa.');
            }
        }
        if (!isset($BS_ETAPAS[$nueva])) {
            bs_lock_release($fp);
            bs_error('Etapa de destino inválida');
        }
        if (!empty($BS_ETAPAS[$nueva]['oculta'])) {
            bs_lock_release($fp);
            bs_error('"' . $BS_ETAPAS[$nueva]['titulo'] . '" está desactivado por ahora.');
        }
        if ($nueva === $etapa) {
            bs_lock_release($fp);
            bs_ok(['key' => $key, 'etapa' => $etapa]);
        }

        // Regla única, valga para el botón o para el arrastre: hacia atrás
        // o hacia Retiro se mueve libre; hacia adelante hay que tener
        // completos los tildes de la etapa actual (y de las que saltee).
        // Lo que NO frena el pase (dueño, 18/11/2026): el día y la hora del turno, ni "Turno confirmado".
        // Lo que frena son los tildes del trabajo: en Por instalar, "Instalado" e "Instalación aprobada" entre ellos.
        $destino = array_search($nueva, $BS_ETAPA_IDS, true);
        $retrocede = !$en_retiro && $destino !== false && $destino < $idx;
        if ($destino !== false && !$retrocede) {
            $faltan = [];
            // Tildes de la etapa en la que está y de las que se saltearía. Lo
            // de más atrás no se vuelve a pedir (una obra importada puede
            // haber entrado directo a una etapa avanzada).
            for ($i = ($en_retiro ? 0 : $idx); $i < $destino; $i++) {
                foreach (bs_tablero_etapa($BS_ETAPA_IDS[$i], $obra)['checks'] as $cid => $label) { // los tildes de ESTA ficha
                    if (bs_tablero_tilde_liberado($BS_ETAPA_IDS[$i], $cid, $obra)) continue; // "Turno confirmado" no frena
                    if (empty($obra['checks'][$cid])) $faltan[] = $label;
                }
            }
            if ($faltan) {
                bs_lock_release($fp);
                bs_error('Falta: ' . implode(', ', $faltan));
            }
        }

        // Cada etapa tiene su propia fecha: al cambiar de etapa se guarda
        // la anterior en el historial y la tarjeta queda sin fecha.
        $obra['hist'][] = ['de' => $etapa, 'a' => $nueva, 'fecha' => $obra['fecha'], 'hora' => $obra['hora'], 'at' => date('c')];
        $obra['etapa'] = $nueva;
        // La etapa nueva arranca sin turno: si traía un "Turno confirmado" de una vuelta anterior, no vale.
        $bs_conf = (string)(bs_tablero_etapa($nueva, $obra)['confirma'] ?? '');
        if ($bs_conf !== '' && !empty($obra['checks'][$bs_conf])) {
            unset($obra['checks'][$bs_conf]);
            if (is_array($obra['tildes_at'] ?? null)) unset($obra['tildes_at'][$bs_conf]);
            if (is_array($obra['tildes_por'] ?? null)) unset($obra['tildes_por'][$bs_conf]);
        }
        $obra['fecha'] = '';
        $obra['hora'] = '';
        $obra['desde'] = date('c'); // entra última a la cola de la etapa nueva
        // "Cortando ahora" es de Por cortar y "Fabricando ahora", de Por fabricar: fuera de ahí no quedan prendidos.
        unset($obra['cortando'], $obra['fabricando']);
    }

    $obra['upd'] = date('c');
    $obra = bs_tablero_normalizar($obra); // "Plazo de entrega" sigue al plazo que quedó
    $tablero['obras'][$key] = $obra;

    if (!bs_write_json_atomic(BS_TABLERO_FILE, $tablero)) {
        bs_lock_release($fp);
        bs_error('No se pudo guardar el tablero', 500);
    }

    bs_lock_release($fp);
    bs_ok(['key' => $key, 'etapa' => $obra['etapa']] + (isset($bs_renglon_auto) ? ['renglon' => $bs_renglon_auto] : []));

} catch (Throwable $e) {
    bs_lock_release($fp);
    bs_error('Excepción: ' . $e->getMessage(), 500);
}
