<?php
// ============================================================
// _tablero.php — Lo que comparten los endpoints del tablero de obras
// BlackStones Marmolería · Registry de Presupuestos
// ============================================================
// Lo incluyen tablero.php (tarjetas), tablero-adjunto.php (fotos y planos),
// tablero-importar.php (carga masiva) y cleanup-retention.php (purga).
// Acá vive la definición de etapas, tildes y listas de personas.
//
// Storage: bs-data/tablero/
//   obras.json                     estado de cada obra, clave "{cliente_nro}-{sub}"
//   adjuntos/{clave}/{id}.{ext}    foto de bacha o plano
//   adjuntos/{clave}/{id}.t.jpg    miniatura (solo imágenes)
// ============================================================

require_once __DIR__ . '/_config.php';

define('BS_TABLERO_DIR',      BS_DATA_DIR . '/tablero');
define('BS_TABLERO_FILE',     BS_TABLERO_DIR . '/obras.json');
define('BS_TABLERO_LOCK',     BS_TABLERO_DIR . '/.write.lock');
define('BS_TABLERO_ADJ_DIR',  BS_TABLERO_DIR . '/adjuntos');
define('BS_TABLERO_NOTA_MAX', 300);

/**
 * La nota de una ficha, limpia. Puede llevar saltos de línea (dueño, 3/12/2026: en "Ver notas", con
 * Shift + Enter): cada renglón se limpia por separado y no queda más de un renglón vacío seguido.
 * El tablero hace la misma limpieza antes de mandarla (notaLimpia, en tablero.php). Al contrato pasa
 * en un solo renglón: bs_contrato_traer() le junta los saltos.
 */
function bs_tablero_nota($txt) {
    $lineas = explode("\n", str_replace(["\r\n", "\r"], "\n", (string)$txt));
    foreach ($lineas as $i => $l) $lineas[$i] = trim((string)preg_replace('/\s+/u', ' ', $l));
    return trim((string)preg_replace('/\n{3,}/', "\n\n", implode("\n", $lineas)));
}

// ------------------------------------------------------------
// CAMBIOS QUE LLEGAN DESDE EL CONTRATO (dueño, 7/12/2026: "necesito poder modificar el color y modelo de la
// pileta desde relación de contrato, y que se sincronice en su ficha tablero; que se agregue una nota append
// automática a su ficha tablero/relación-contrato").
//
// Con el contrato enlazado, el material y la pileta se pueden cambiar también desde Relación-Contrato. El dato
// sigue viviendo en la ficha: la página del contrato lo manda por los caminos de siempre (tablero-editar.php
// para el material, tablero.php "bacha" para la pileta) con "desde_contrato". Si el dato de verdad cambia, a la
// nota de la ficha se le agrega solo un renglón que dice qué cambió:
//     7/12 · Color: Gris Mara → Negro Brasil
//     7/12 · Modelo de pileta: Johnson E37 → Johnson Q76
//     7/12 · Pileta: del cliente → nuestra, Johnson E37
// De la ficha, ese renglón pasa al contrato dentro de "Tablero: ...", como cualquier nota de la ficha
// (bs_contrato_traer, en contratos.php): así queda escrito en los dos lados sin guardarlo dos veces.
// Es texto común: se corrige o se borra en "Ver notas" como el resto de la nota.
//
// El renglón entra siempre. Si con él la nota pasa del máximo, se van primero los renglones automáticos más
// viejos; lo que escribió una persona no se toca nunca (ahí la nota queda más larga que el máximo y, para
// cambiarla a mano, hay que acortarla). Un cambio que es solo de mayúsculas o de espacios no deja renglón.
// ------------------------------------------------------------
define('BS_TABLERO_NOTA_AUTO', '/^\d{1,2}\/\d{1,2} · (?:Color|Pileta|Modelo de pileta): /u');

/** Un valor dentro del renglón automático: en una línea y sin pasarse de largo. */
function bs_tablero_nota_corto($txt, $max = 60) {
    $t = trim((string)preg_replace('/\s+/u', ' ', (string)$txt));
    return mb_strlen($t) > $max ? rtrim(mb_substr($t, 0, $max - 1)) . '…' : $t;
}

/** ¿Es el mismo texto, sin mirar mayúsculas ni espacios de más? */
function bs_tablero_mismo_texto($a, $b) {
    $n = function ($x) { return mb_strtolower(trim((string)preg_replace('/\s+/u', ' ', (string)$x)), 'UTF-8'); };
    return $n($a) === $n($b);
}

/** La nota con un renglón automático más al final (ver arriba). */
function bs_tablero_nota_sumar($nota, $renglon) {
    $renglon = trim((string)preg_replace('/\s+/u', ' ', (string)$renglon));
    if ($renglon === '') return bs_tablero_nota($nota);
    $base = bs_tablero_nota($nota);
    $lineas = $base === '' ? [] : explode("\n", $base);
    $lineas[] = $renglon;
    while (mb_strlen(implode("\n", $lineas)) > BS_TABLERO_NOTA_MAX) {
        $viejo = -1;
        for ($i = 0; $i < count($lineas) - 1; $i++) { if (preg_match(BS_TABLERO_NOTA_AUTO, $lineas[$i])) { $viejo = $i; break; } }
        if ($viejo < 0) break; // no queda ninguno automático para sacar: lo escrito a mano no se toca
        array_splice($lineas, $viejo, 1);
    }
    return bs_tablero_nota(implode("\n", $lineas));
}

/** El renglón de un cambio de color ("" si no cambió). */
function bs_tablero_renglon_color($antes, $ahora) {
    if (bs_tablero_mismo_texto($antes, $ahora)) return '';
    $d = function ($x) { $t = bs_tablero_nota_corto($x); return $t !== '' ? $t : 'sin definir'; };
    return date('j/n') . ' · Color: ' . $d($antes) . ' → ' . $d($ahora);
}

/**
 * Cómo se dice una pileta en el renglón: de quién es y el modelo. Si es nuestra el modelo va siempre (o "sin
 * modelo", porque hace falta); si es del cliente va solo cuando se sabe, igual que en "Tenemos la bacha".
 */
function bs_tablero_bacha_txt($origen, $modelo) {
    $m = bs_tablero_nota_corto($modelo);
    if ($origen === 'nuestra') return 'nuestra, ' . ($m !== '' ? $m : 'sin modelo');
    if ($origen === 'cliente') return 'del cliente' . ($m !== '' ? ', ' . $m : '');
    if ($origen === 'no') return 'no lleva';
    return 'sin definir';
}

/** El renglón de un cambio de pileta ("" si no cambió). Si es de quien era y cambió el modelo, dice solo el modelo. */
function bs_tablero_renglon_bacha($origen0, $modelo0, $origen1, $modelo1) {
    $origen0 = (string)$origen0; $origen1 = (string)$origen1;
    if ($origen0 === $origen1) {
        if (!in_array($origen1, ['nuestra', 'cliente'], true) || bs_tablero_mismo_texto($modelo0, $modelo1)) return '';
        $d = function ($x) { $t = bs_tablero_nota_corto($x); return $t !== '' ? $t : 'sin modelo'; };
        return date('j/n') . ' · Modelo de pileta: ' . $d($modelo0) . ' → ' . $d($modelo1);
    }
    return date('j/n') . ' · Pileta: ' . bs_tablero_bacha_txt($origen0, $modelo0) . ' → ' . bs_tablero_bacha_txt($origen1, $modelo1);
}
// Papelera: una ficha borrada se puede recuperar durante estos días (decisión del dueño, 16/11/2026).
define('BS_PAPELERA_DIAS', 30);

// Una ficha cargada a mano NO es un presupuesto (dueño, 17/11/2026): no aparece en la pestaña
// Presupuestos ni se lleva un N° de la calculadora. Por dentro necesita un número para existir;
// sale de una serie aparte, de 90001 en adelante, que no se muestra como N° de presupuesto.
if (!defined('BS_NRO_FICHA_MANUAL_DESDE')) define('BS_NRO_FICHA_MANUAL_DESDE', 90000);

/** Próximo número interno para una ficha cargada a mano (se llama con el lock de clientes tomado). */
function bs_tablero_nro_ficha_manual() {
    $max = BS_NRO_FICHA_MANUAL_DESDE;
    foreach (@scandir(BS_CLIENTES_DIR) ?: [] as $f) {
        if (preg_match('/^(\d{4,})\.json$/', $f, $m)) $max = max($max, intval($m[1]));
    }
    $idx = bs_read_json(BS_CLIENTES_INDEX);
    if (is_array($idx)) foreach ($idx as $nro => $_v) $max = max($max, intval($nro));
    return (string)($max + 1);
}

// Adjuntos: qué se puede colgar de una obra y cuánto.
define('BS_TABLERO_ADJ_MAX_BYTES',    10 * 1024 * 1024); // por archivo
define('BS_TABLERO_ADJ_MAX_POR_TIPO', 6);
$BS_TABLERO_ADJ_TIPOS = ['bacha' => 'Bacha', 'plano' => 'Plano', 'entrega' => 'Entrega'];
// Un adjunto también puede ser un link (la foto o el plano viven en Drive):
// no ocupa lugar en el servidor. Solo se aceptan links https de Google.
define('BS_TABLERO_LINK_MAX', 600);
$BS_TABLERO_LINK_HOSTS = ['drive.google.com', 'docs.google.com', 'photos.app.goo.gl', 'photos.google.com'];

/** Link de Drive ya validado, o '' si no sirve. El server nunca lo abre: solo lo guarda. */
function bs_tablero_link_valido($url) {
    global $BS_TABLERO_LINK_HOSTS;
    $url = trim((string)$url);
    if ($url === '' || strlen($url) > BS_TABLERO_LINK_MAX) return '';
    if (preg_match('/[\s"\'<>\\\\\x00-\x1f\x7f]/', $url)) return '';
    $p = parse_url($url);
    if (!is_array($p) || strtolower((string)($p['scheme'] ?? '')) !== 'https') return '';
    if (isset($p['user']) || isset($p['pass']) || isset($p['port'])) return '';
    if (!in_array(strtolower((string)($p['host'] ?? '')), $BS_TABLERO_LINK_HOSTS, true)) return '';
    return $url;
}
// mime real del archivo → extensión con la que se guarda
$BS_TABLERO_ADJ_MIMES = [
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
    'image/webp'      => 'webp',
    'application/pdf' => 'pdf',
];

// ------------------------------------------------------------
// Definición única de las etapas. El frontend dibuja desde acá:
// para cambiar un tilde o un título se toca solo este array.
//   fecha  → qué significa la fecha de la tarjeta en esa etapa
//   cierra → tilde que da por cumplida esa fecha (si falta y la fecha ya
//            pasó, la tarjeta se marca atrasada). Vacío = la fecha se cumple
//            recién cuando la tarjeta sale de la columna.
//   checks → tildes que hay que completar para pasar a la siguiente
//   boton / hecho → ver "medir"
// ------------------------------------------------------------
$BS_ETAPAS = [
    'medir' => [
        'titulo' => 'Por medir',
        'fecha'  => 'Medición',
        'cierra' => 'medido',
        // boton: tilde que en la tarjeta es un botón propio ("Medido") y no
        // una pastilla. Las obras que ya lo tienen bajan al final de la
        // columna, bajo el título "hecho": arriba queda la cola real de lo
        // que falta medir.
        // El turno de medición puede llevar hora, pero es opcional: sin
        // exige_fecha, ni la fecha ni la hora frenan el avance.
        'pide_hora'   => true,
        // avisa_fecha: estar en Por medir sin fecha de medición acordada es
        // un estado indeseable. No frena nada, pero se marca y se puede filtrar.
        'avisa_fecha' => true,
        'boton'       => 'medido',
        'boton_txt'   => 'Marcar medido',   // lo que dice el botón antes
        'boton_listo' => 'Ya medido',       // y después
        'hecho'       => 'Ya medidas · falta pasar a cortar',
        'pendientes'  => 'Necesitan medirse',  // texto del filtro "falta ejecutar"
        // hecha_txt: cómo se nombra, en el detalle del aviso "por avanzar", a la
        // ficha que ya está hecha y sigue en la columna [singular, plural].
        'hecha_txt'   => ['ya medida', 'ya medidas'],
        // confirma: el tilde que dice que el cliente confirmó el turno (dueño, 18/11/2026). Va primero.
        // Solo se puede tildar con el día puesto, se cae solo si cambia el día o la hora, y deja de
        // pedirse cuando la visita ya se hizo ("cierra"): una obra ya medida no queda trabada por él.
        'confirma' => 'turno_ok',
        'checks' => [
            'turno_ok' => 'Turno confirmado',
            'medidor' => 'Medidor',
            'medido' => 'Medido',
            'medida' => 'Medidas y planos listos',
            'sena'   => 'Trajo la seña',
            'bacha'  => 'Tenemos la bacha',
            'placa'  => 'Tenemos la placa',
            'acceso' => 'Piso y ascensor',
            // Cierre de la medición (dueño, 17/11/2026): alguien revisa que la medición
            // esté bien y la aprueba. Queda quién la aprobó. Sin esto no pasa a Por cortar.
            'qc_medicion' => 'Medición aprobada',
        ],
        // Su fecha queda a la vista en las etapas siguientes, como "Corte aprobado".
        'hitos' => ['qc_medicion'],
    ],
    // Sin fecha a propósito: se corta en el orden en que entró (la cola).
    'cortar' => [
        'titulo' => 'Por cortar',
        'fecha'  => '',
        'cierra' => '',
        // El cortador avisa que terminó con el botón "Cortado". La ficha NO
        // avanza sola: baja a "Ya cortadas" y espera que el gerente haga el
        // control ("Corte aprobado") y la pase a Por fabricar.
        'boton'       => 'cortado',
        'boton_txt'   => 'Marcar cortado',
        'boton_listo' => 'Ya cortado',
        'hecho'       => 'Ya cortadas · falta el control',
        'pendientes'  => 'Necesitan cortarse',
        'hecha_txt'   => ['ya cortada', 'ya cortadas'],
        // urge: tildes que, si faltan, ponen la ficha en "por avanzar" aunque
        // no esté hecha ni atrasada. Acá: todavía no se le entregó al cortador.
        'urge'        => ['entregado_corte'],
        // urge_txt: el nombre de ese caso en el detalle del aviso.
        'urge_txt'    => 'sin entregar',
        // urge_ok_txt: la marca de la ficha plegada cuando ese paso YA está (se ve sin abrirla).
        'urge_ok_txt' => 'Entregado',
        // en_manos: [tilde, texto del filtro]. Fichas que ya tienen ese tilde y
        // todavía no están hechas: lo que el cortador tiene hoy para cortar.
        'en_manos'    => ['entregado_corte', 'Con el cortador'],
        // hitos: tildes cuya fecha conviene ver de un vistazo en las etapas
        // siguientes, además del botón de la etapa (que siempre es un hito).
        'hitos'       => ['qc_corte'],
        'checks' => [
            'cortador' => 'Cortador',
            // El cortador no ve el tablero: solo trabaja lo que se le entrega
            // (plano u orden). Este tilde deja dicho que ya lo recibió.
            'entregado_corte' => 'Entregado al cortador',
            'cortado'  => 'Cortado',
            // Control del corte, punto por punto, antes de aprobarlo.
            'qc_c_mesada'   => 'Medida de mesada correcta',
            'qc_c_zocalos'  => 'Medida de zócalos correcta',
            'qc_c_color'    => 'Color de mesada correcto',
            'qc_c_traforos' => 'Traforos / agujeros correctos',
            'qc_corte' => 'Corte aprobado',
        ],
    ],
    // Sin fecha a propósito: se fabrica en el orden en que entró (la cola).
    'fabricar' => [
        'titulo' => 'Por fabricar',
        'fecha'  => '',
        'cierra' => '',
        // Igual que en Por cortar: "Fabricado" avisa que se terminó; la ficha
        // baja a "Ya fabricadas" y espera el control y que la muevan.
        'boton'       => 'fabricado',
        'boton_txt'   => 'Marcar fabricado',
        'boton_listo' => 'Ya fabricado',
        'hecho'       => 'Ya fabricadas · falta el control',
        'pendientes'  => 'Necesitan fabricarse',
        'hecha_txt'   => ['ya fabricada', 'ya fabricadas'],
        // Igual que en Por cortar: lo que todavía no se le entregó al
        // fabricador cuenta como "por avanzar", y lo ya entregado y sin
        // terminar es su lista de trabajo ("Con el fabricador").
        'urge'        => ['entregado_fab'],
        'urge_txt'    => 'sin entregar',
        // urge_ok_txt: la marca de la ficha plegada cuando ese paso YA está (se ve sin abrirla).
        'urge_ok_txt' => 'Entregado',
        'en_manos'    => ['entregado_fab', 'Con el fabricador'],
        // Igual que "Corte aprobado": su fecha queda a la vista en las etapas siguientes.
        'hitos'       => ['qc_fab'],
        // Control de la pieza antes de que salga del taller.
        'checks' => [
            'fabrica'       => 'Fabricadores',
            // Quién fabrica y si ya se le entregó son dos datos distintos:
            // se puede asignar hoy y entregarle la pieza recién mañana.
            'entregado_fab' => 'Entregado al fabricador',
            'fabricado'     => 'Fabricado',
            'qc_medida'     => 'Medida y color correctos',
            'qc_inglete'    => 'Inglete y zócalos',
            'qc_bacha'      => 'Es la bacha correcta',
            'qc_bacha_lado' => 'Bacha hacia el lado correcto',
            // Cierre del control: el gerente da por buena la pieza.
            'qc_fab'        => 'Fabricación aprobada',
        ],
    ],
    'instalar' => [
        'titulo' => 'Por instalar',
        // Si la fecha de instalación pasó y todavía no está "Instalado", se marca atrasada.
        // exige_fecha: el turno de instalación es día Y hora, y se avisa en rojo mientras falte ("Sin turno").
        // Desde el 18/11/2026 NO frena el pase a Por archivar: lo que frena son los tildes.
        // pide_hora: el turno lleva hora; con exige_fecha, al poner el día la hora es obligatoria.
        'fecha'  => 'Instalación',
        // "Instalado" es el botón de la etapa (dueño, 17/11/2026), igual que Medido, Cortado y
        // Fabricado: avisa que la mesada ya se colocó. La ficha NO avanza sola: baja a
        // "Ya instaladas" y espera el conforme del cliente y la aprobación.
        // cierra: con "Instalado" puesto, una fecha de instalación pasada ya no cuenta como atrasada.
        'cierra' => 'instalado',
        'exige_fecha' => true,
        'pide_hora'   => true,
        'boton'       => 'instalado',
        'boton_txt'   => 'Marcar instalado',
        'boton_listo' => 'Ya instalado',
        'hecho'       => 'Ya instaladas · falta la aprobación',
        'pendientes'  => 'Necesitan instalarse',
        'hecha_txt'   => ['ya instalada', 'ya instaladas'],
        // confirma: en esta etapa ese tilde ya existía como "Se avisó al cliente". Es el mismo dato,
        // así que se llama igual que en Por medir ("Turno confirmado") y se porta igual (18/11/2026).
        'confirma' => 'avisado',
        'checks' => [
            'avisado' => 'Turno confirmado',
            // Antes de mandar al equipo: confirmar con el cliente a qué dirección se va.
            'dir_ok'  => 'Dirección confirmada',
            'equipo'  => 'Instaladores',
            'instalado' => 'Instalado',
            // Cierre de la instalación: la mesada quedó colocada y el cliente
            // dio el visto bueno. Sin esto no pasa a Por archivar.
            'conforme' => 'Entregado y conforme',
            // Cierre de la etapa (dueño, 17/11/2026): alguien da por buena la instalación.
            // Queda quién la aprobó. Sin esto no pasa a Por archivar.
            'qc_instalacion' => 'Instalación aprobada',
        ],
        'hitos' => ['qc_instalacion'],
    ],
    'archivar' => [
        'titulo' => 'Por archivar',
        'fecha'  => '',
        'cierra' => '',
        'checks' => [
            'saldo' => 'Saldo cobrado',
        ],
    ],
    // Fuera de las columnas: el cliente retira por el local.
    'retiro' => [
        'titulo' => 'Retiro en local',
        'aparte' => true,
        // oculta: desactivada por ahora (decisión del dueño, 2026-11-15). No se
        // muestra ni se le pueden mandar obras. Si alguna obra ya estaba ahí, su
        // cuadro sigue apareciendo para que no se pierda de vista. Para
        // reactivarla alcanza con borrar esta línea.
        'oculta' => true,
        'fecha'  => 'Retiro',
        'cierra' => 'retirada',
        'checks' => [
            'sena'      => 'Seña cobrada',
            'terminada' => 'Pieza terminada',
            'avisado'   => 'Se avisó al cliente',
            'retirada'  => 'Retirada',
            'saldo'     => 'Saldo cobrado',
        ],
    ],
];
// ------------------------------------------------------------
// "SE RETIRA" (dueño, 4/12/2026): el cliente pasa a buscar la mesada; no se la llevamos ni se la colocamos.
// No es una columna ni un cuadro aparte ("¿merece un cuadro o columna aparte? No"): la ficha hace el mismo
// camino que las demás y lo que cambia son algunos tildes de Por medir y de Por instalar.
// El dato lo pone el contrato (selector "Se retira", en Relación-Contrato) y viaja a su ficha enlazada, que
// lo guarda en 'retira'. En la ficha no hay selector, para no cargarla.
// Acá va SOLO lo que cambia en cada etapa; todo lo demás sale de $BS_ETAPAS (ver bs_tablero_etapa()).
//   Por medir     sale "Turno confirmado" y en su lugar va "Plazo de entrega", que es el mismo plazo que ya
//                 se pone desde el calendario (el campo 'plazo' de la ficha): no hay un dato nuevo. Está
//                 puesto cuando la ficha tiene ese plazo definido, y hace falta para pasar a Por cortar.
//                 Sale "Piso y ascensor". El medidor puede ser "Sin medición" (BS_SIN_MEDICION).
//   Por instalar  la fecha es el día en que pasa a retirar (la hora es opcional). "Turno confirmado" es
//                 "Día de retiro confirmado" y el cierre es "Retirado y conforme": es el mismo tilde que
//                 "Instalado", así todo lo que el sistema sabe de una obra instalada (no vence más, queda
//                 marcada en el calendario) vale igual para una retirada. No lleva dirección confirmada,
//                 instaladores ni aprobación de la instalación.
// Por cortar, Por fabricar y Por archivar no cambian.
// ------------------------------------------------------------
$BS_ETAPAS_RETIRA = [
    'medir' => [
        'confirma' => '',   // no hay turno que confirmar con el cliente
        'checks' => [
            'plazo'   => 'Plazo de entrega',
            'medidor' => 'Medidor',
            'medido'  => 'Medido',
            'medida'  => 'Medidas y planos listos',
            'sena'    => 'Trajo la seña',
            'bacha'   => 'Tenemos la bacha',
            'placa'   => 'Tenemos la placa',
            'qc_medicion' => 'Medición aprobada',
        ],
    ],
    'instalar' => [
        'fecha'       => 'Retiro',
        // El día de retiro se avisa mientras falte ("Sin fecha"), como la medición; la hora es opcional.
        'exige_fecha' => false,
        'avisa_fecha' => true,
        // sin_fecha: cómo dice la ficha cerrada que le falta esa fecha (si no, "Sin turno" o "Sin fecha")
        'sin_fecha'   => 'Sin día de retiro',
        'boton_txt'   => 'Marcar retirado',
        'boton_listo' => 'Retirado y conforme',
        'checks' => [
            'avisado'   => 'Día de retiro confirmado',
            'instalado' => 'Retirado y conforme',
        ],
        'hitos' => [],
    ],
];
// Para retirar se prometen 12 días corridos (dueño, 24/11/2026). Es la fecha que el tablero propone al poner
// el plazo de una ficha que se retira; se puede cambiar. El plazo automático (medición + 20) no se toca.
define('BS_PLAZO_RETIRA_DIAS', 12);
// "Sin medición": la opción que se suma a los nombres del medidor en una ficha que se retira (el cliente
// trae las medidas). Va sola, no junto con un nombre.
define('BS_SIN_MEDICION', 'Sin medición');

/** ¿La mesada de esta ficha se retira? */
function bs_tablero_retira($obra) {
    return is_array($obra) && !empty($obra['retira']);
}

/**
 * La definición de una etapa PARA ESA FICHA: la de $BS_ETAPAS y, si la mesada se retira, con lo que cambia.
 * Todo lo que mira los tildes de una ficha (qué se puede tildar, qué falta para pasar, el historial, los
 * recordatorios) pasa por acá. Sin ficha, devuelve la definición común.
 */
function bs_tablero_etapa($id, $obra = null) {
    global $BS_ETAPAS, $BS_ETAPAS_RETIRA;
    $def = $BS_ETAPAS[$id] ?? [];
    if (bs_tablero_retira($obra) && isset($BS_ETAPAS_RETIRA[$id])) $def = array_merge($def, $BS_ETAPAS_RETIRA[$id]);
    return $def;
}

/** ¿El medidor de esta ficha es "Sin medición"? */
function bs_tablero_sin_medicion($obra) {
    return array_values((array)($obra['medidor'] ?? [])) === [BS_SIN_MEDICION];
}

/**
 * Los nombres que valen para un tilde de personas. Con $obra, los que se le pueden PONER a esa ficha
 * ("Sin medición" solo si se retira). Sin $obra, todos los que se pueden MOSTRAR: una ficha que dejó de
 * retirarse conserva su "Sin medición" hasta que alguien le ponga un medidor.
 */
function bs_tablero_personas_lista($clave, $obra = null) {
    global $BS_TILDES_PERSONAS;
    $l = $BS_TILDES_PERSONAS[$clave][0] ?? [];
    if ($clave === 'medidor' && ($obra === null || bs_tablero_retira($obra))) $l[] = BS_SIN_MEDICION;
    return $l;
}

// Quiénes instalan. Se eligen uno o varios por obra (tilde "Instaladores").
$BS_INSTALADORES = ['Negro', 'Espinola', 'Cesar', 'David', 'Jostin'];
// Quiénes fabrican. Uno o varios por obra (tilde "Fabricadores", en Por fabricar).
$BS_FABRICADORES = ['Negro', 'Espinola', 'David', 'Jostin', 'Pedro'];
// Quiénes cortan. Uno o varios por obra (tilde "Cortador", en Por cortar).
$BS_CORTADORES = ['Jose', 'Johander'];
// Quiénes miden. Uno o varios por obra (tilde "Medidor", en Por medir).
$BS_MEDIDORES = ['Cesar', 'David', 'Negro', 'Jose'];
// tilde → [lista de nombres válidos, campo de la obra donde se guarda]
$BS_TILDES_PERSONAS = [
    'medidor' => [$BS_MEDIDORES, 'medidor'],
    'equipo'  => [$BS_INSTALADORES, 'equipo'],
    'cortador' => [$BS_CORTADORES, 'cortador'],
    'fabrica' => [$BS_FABRICADORES, 'fabrica'],
];

// Tildes que son una APROBACIÓN: alguien da por bueno el trabajo de la etapa. De estos se
// guarda y se muestra quién los tildó (en la ficha y en el historial), y los puede tildar
// quien tiene el permiso 'tablero_aprobar'.
// 'pide': el tilde que tiene que estar antes (no se aprueba lo que todavía no se hizo);
// si ese tilde se saca, la aprobación se cae sola.
$BS_TILDES_APROBACION = [
    'qc_medicion'    => ['pide' => 'medido',   'falta' => 'Primero marcá la obra como medida.'],
    'qc_corte'       => ['pide' => '',         'falta' => ''],
    'qc_fab'         => ['pide' => '',         'falta' => ''],
    'qc_instalacion' => ['pide' => 'instalado', 'falta' => 'Primero marcá la obra como instalada.'],
];

/**
 * ¿Ese tilde no hace falta para avanzar? Hoy es uno solo: "Turno confirmado" nunca frena el pase de
 * etapa (dueño, 18/11/2026; antes dejaba de pedirse recién con la visita hecha). Es un dato de la
 * agenda, no del trabajo. $obra queda en la firma por si otra regla vuelve a depender de la ficha.
 */
function bs_tablero_tilde_liberado($etapa_id, $cid, $obra) {
    $def = bs_tablero_etapa($etapa_id, $obra); // la de esa ficha: si se retira, en Por medir no hay turno que confirmar
    return ($def['confirma'] ?? '') !== '' && $def['confirma'] === $cid;
}

/** Quién tildó ese tilde (nombre), o ''. Solo se guarda desde que hay usuarios. */
function bs_tablero_tilde_por($obra, $clave) {
    $p = $obra['tildes_por'][$clave] ?? null;
    return is_array($p) ? trim((string)($p['n'] ?? '')) : '';
}

// Las columnas, en orden. "retiro" queda afuera de la secuencia.
$BS_ETAPA_IDS = [];
foreach ($BS_ETAPAS as $id => $def) {
    if (empty($def['aparte'])) $BS_ETAPA_IDS[] = $id;
}

// Plazo de entrega, en días corridos desde la medición.
// Estándar único: 20 días para todo (decisión del dueño, 16/11/2026; antes el
// granito llevaba 15). El día 20 vence. La entrega se espera entre el día 15 y
// el 20: esa "ventana" es la franja de cada bloque de medición en el calendario.
define('BS_PLAZO_DIAS',    20);
define('BS_PLAZO_VENTANA', 15);

function bs_tablero_hora_valida($h) {
    return is_string($h) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $h) === 1;
}

function bs_tablero_fecha_valida($f) {
    if (!is_string($f) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $f, $m)) return false;
    return checkdate(intval($m[2]), intval($m[3]), intval($m[1]));
}

/**
 * Deja la obra con la forma esperada (tildes como array). No infiere ningún tilde a partir de otro.
 * La única excepción no es un tilde que se guarde: "Plazo de entrega" (lo piden las fichas que se retiran)
 * está puesto cuando la ficha tiene su plazo definido, el mismo que se pone desde el calendario. Se calcula
 * acá, cada vez que se lee la ficha, así nunca puede quedar distinto del plazo.
 */
function bs_tablero_normalizar($obra) {
    if (!is_array($obra['checks'] ?? null)) $obra['checks'] = [];
    if (bs_tablero_fecha_valida((string)($obra['plazo'] ?? ''))) $obra['checks']['plazo'] = true;
    else unset($obra['checks']['plazo']);
    return $obra;
}

/**
 * EL SELLO DEL TABLERO EN VIVO (dueño, 17/12/2026: "en el tablero varios lo usamos, pero hay que hacer refresh por
 * actualizaciones"; "quiero hacerlo más real-time"; "moderno"). La pantalla pregunta cada pocos segundos si cambió algo
 * (tablero.php?v=1) y solo si cambió trae las fichas. El sello no lee ningún archivo: mira cuándo se escribió cada uno
 * (stat), así preguntar seguido no carga al servidor. Cambia con todo lo que el tablero muestra:
 *   - las fichas (obras.json), los presupuestos y los clientes (clientes/), y el día (la ficha dice cuántos días lleva);
 *   - cada escritura (bs_write_json_atomic) pone un archivo nuevo y cambia la carpeta, también al borrar;
 *   - la hora de un archivo va por segundos: mientras lo último que se escribió sea de este segundo o del anterior, el
 *     sello sale distinto cada vez y la pantalla vuelve a pedir hasta que se asienta (dos cambios en el mismo segundo
 *     no se pierden).
 * El de los contratos va aparte: si cambia solo ese, la pantalla pide solo los enlaces y las notas del contrato. Se mira
 * el archivo sin cargar nada de Relación-Contrato (la ruta es la de BS_CONTRATOS_FILE en _contratos.php; una prueba
 * comprueba que sean la misma): si Relación-Contrato no está, el tablero anda igual.
 */
function bs_sello_de(array $rutas) {
    clearstatcache();
    $partes = [date('Y-m-d')];
    $ultimo = 0;
    foreach ($rutas as $r) {
        $s = @stat($r);
        if (!$s) { $partes[] = '-'; continue; }
        $partes[] = $s['ino'] . '.' . $s['size'] . '.' . $s['mtime'] . '.' . $s['ctime'];
        $ultimo = max($ultimo, $s['mtime'], $s['ctime']);
    }
    $sello = substr(md5(implode('|', $partes)), 0, 16);
    if ($ultimo >= time() - 1) $sello .= '.' . bin2hex(random_bytes(3)); // se está escribiendo: que vuelva a preguntar
    return $sello;
}
function bs_tablero_sello() {
    return bs_sello_de([BS_TABLERO_FILE, BS_TABLERO_DIR, BS_CLIENTES_DIR]);
}
function bs_tablero_sello_contratos() {
    return bs_sello_de([BS_DATA_DIR . '/contratos/contratos.json', BS_DATA_DIR . '/contratos']);
}
/** El de la página del tablero: si se sube una nueva, las pantallas abiertas se ponen al día solas (ver tablero.php). La
 *  misma cuenta está en la página (PAGINA_V): si se toca una, se toca la otra. */
function bs_tablero_sello_pagina() {
    $f = dirname(__DIR__, 2) . '/presupuestos/tablero.php';
    clearstatcache(true, $f);
    return @filemtime($f) . '-' . @filesize($f);
}

function bs_tablero_leer() {
    $data = bs_read_json(BS_TABLERO_FILE);
    if (!is_array($data) || !isset($data['obras']) || !is_array($data['obras'])) {
        return ['version' => '1.0', 'obras' => []];
    }
    return $data;
}

// ============================================================
// Los clientes, como los lee el tablero: sin abrir todos los presupuestos en cada pedido (20/12/2026)
// ============================================================
// Dueño, 20/12/2026: "cuando abro la página del tablero a veces está tardando en cargar un poco".
// Para armar las fichas, tablero.php abría TODOS los archivos de clientes/, cada uno con sus presupuestos enteros, en
// cada pedido: al abrir el tablero, el calendario o Relación-Contrato, y en cada pantalla abierta cada vez que alguien
// cambiaba algo (el tablero en vivo). En producción los datos eran 2.438 archivos y 134 MB (la cuenta de la copia
// afuera del 14/12/2026; casi todo, presupuestos guardados), para quedarse con unas decenas de obras. Con datos de ese
// tamaño, en la máquina de pruebas, cada pedido tardaba unos 290 ms; ahora, 12.
//
// Ahora, de cada archivo se guarda aparte lo poco que el tablero lee de él (bs_tablero_cliente_liviano), con la
// "firma" del archivo: su inodo, su tamaño y sus dos horas (stat). En cada pedido se mira la firma de cada archivo,
// que no abre nada, y se vuelve a leer solo el que cambió. Es la misma señal en la que ya confía el tablero en vivo
// (bs_sello_de). Las reglas:
//   - La firma se toma ANTES de leer el archivo: si alguien lo escribe en el medio, queda guardado con la firma de
//     antes y el próximo pedido lo vuelve a leer. Nunca al revés.
//   - Un archivo escrito en este segundo o en el anterior todavía no se guarda (la hora va por segundos): se lee en
//     cada pedido hasta que se asienta.
//   - El índice es un archivo de trabajo, no un dato: si falta, está dañado o es de otra versión, se arma de nuevo
//     leyendo todo, como antes, y nadie se entera. No entra en el respaldo ni en la copia afuera (empieza con punto),
//     y no vive en tablero/ ni en clientes/, que son las carpetas que mira el sello del tablero en vivo.
//   - Guarda solo lo de los archivos que existen: cuando un cliente se borra, su renglón se va en la próxima lectura.
//   - Un renglón se guarda solo si salió entero del archivo mismo: si el archivo no se pudo leer o está dañado, se lo
//     lee como siempre (con su .bak) y no se guarda nada, así que se vuelve a intentar en cada pedido.
//   - Y solo si, pasado a texto y vuelto a leer, queda idéntico a lo que se acaba de leer. Si no (un número que JSON
//     no sabe escribir), ese archivo se sigue leyendo en cada pedido.
//   - Repaso del día: cada renglón lleva el día en que se leyó su archivo, y los que no son de hoy se vuelven a leer
//     aunque la firma no haya cambiado, de a BS_TABLERO_REPASO por pedido y empezando por los más viejos. Desde acá
//     no se ve el disco del hosting: si alguna vez la firma no alcanzara para ver un cambio, lo viejo dura, como
//     mucho, hasta el repaso del día siguiente.
//   - Nunca se escribe nada a partir del índice: sirve solo para mostrar. Las acciones leen el archivo de verdad,
//     con su candado. Lo usa solo el GET de tablero.php.
//   - Qué se guarda de cada archivo está dicho en tres listas, acá abajo: qué cotizaciones (BS_TABLERO_ESTADOS) y qué
//     de adentro de cada presupuesto (BS_TABLERO_PIEZA y BS_TABLERO_FLETE). Si una pantalla necesita otro dato, se
//     agrega ahí: la versión del índice sale de esas listas, así que se rehace solo. Si lo que cambia es la forma de
//     guardarlo (bs_tablero_cliente_liviano), se sube el número de bs_tablero_indice_version().
define('BS_TABLERO_INDICE', BS_DATA_DIR . '/.tablero-clientes.cache.json');
// Las cotizaciones que el tablero mira: las obras vivas (aprobado), las archivadas (entregado) y las que están en la
// papelera (las cuenta). Un presupuesto que no llegó a obra no se guarda en el índice: son casi todos.
const BS_TABLERO_ESTADOS = ['aprobado', 'entregado', 'papelera'];
// Lo que se conserva de adentro de cada presupuesto guardado: de cada pieza, lo que lee bs_tablero_material(); del
// flete, lo que lee bs_tablero_zona(). Todo lo demás de la cotización (estado, fechas, concepto, transiciones,
// material_final...) y el cliente quedan como están.
const BS_TABLERO_PIEZA = ['color', 'mat'];
const BS_TABLERO_FLETE = ['zona', 'zona_nombre'];
// Cuántos archivos que no cambiaron se vuelven a leer igual en cada pedido, hasta repasarlos todos una vez por día.
const BS_TABLERO_REPASO = 40;
// Cómo se escribe el índice: sin escapar acentos ni barras, y sin sacarle el ".0" a un número con coma.
const BS_TABLERO_INDICE_JSON = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION;

/**
 * Un presupuesto guardado, reducido a lo que el tablero lee de él. Conserva la forma (secciones → items; adicionales →
 * flete), así bs_tablero_material() y bs_tablero_zona() lo leen igual que al entero. Lo que no tiene la forma esperada
 * se deja como está. La calculadora guarda decenas de piezas vacías al final de cada sección: esas se van, porque una
 * pieza sin nada en BS_TABLERO_PIEZA no le dice nada a nadie y sacarla del final no corre de lugar a las demás.
 */
function bs_tablero_presupuesto_liviano($p) {
    if (!is_array($p)) return $p;
    $out = [];
    if (array_key_exists('secciones', $p)) {
        $out['secciones'] = $p['secciones'];
        if (is_array($p['secciones'])) {
            $pieza = array_flip(BS_TABLERO_PIEZA);
            foreach ($p['secciones'] as $k => $sec) {
                if (!is_array($sec)) continue;
                $s = [];
                if (array_key_exists('qty', $sec)) $s['qty'] = $sec['qty'];
                if (array_key_exists('items', $sec)) {
                    $s['items'] = $sec['items'];
                    if (is_array($sec['items'])) {
                        $its = [];
                        foreach ($sec['items'] as $ki => $it) $its[$ki] = is_array($it) ? array_intersect_key($it, $pieza) : $it;
                        while ($its) {
                            $ult = end($its);
                            if (!is_array($ult)) break;
                            foreach ($ult as $x) { if (!is_string($x) || trim($x) !== '') break 2; }
                            array_pop($its);
                        }
                        $s['items'] = $its;
                    }
                }
                $out['secciones'][$k] = $s;
            }
        }
    }
    if (array_key_exists('adicionales', $p)) {
        $out['adicionales'] = $p['adicionales'];
        if (is_array($p['adicionales'])) {
            $out['adicionales'] = [];
            if (array_key_exists('flete', $p['adicionales'])) {
                $fl = $p['adicionales']['flete'];
                $out['adicionales']['flete'] = is_array($fl) ? array_intersect_key($fl, array_flip(BS_TABLERO_FLETE)) : $fl;
            }
        }
    }
    return $out;
}

/**
 * Un archivo de cliente, como lo necesita el tablero: solo las cotizaciones de BS_TABLERO_ESTADOS, cada una con su
 * presupuesto reducido. Devuelve null si no le queda ninguna (ese cliente no tiene nada para el tablero).
 */
function bs_tablero_cliente_liviano($cli) {
    if (!is_array($cli) || !is_array($cli['cotizaciones'] ?? null)) return null;
    $cots = [];
    foreach ($cli['cotizaciones'] as $cot) {
        if (!is_array($cot) || !in_array($cot['estado'] ?? '', BS_TABLERO_ESTADOS, true)) continue;
        if (array_key_exists('presupuesto', $cot)) $cot['presupuesto'] = bs_tablero_presupuesto_liviano($cot['presupuesto']);
        $cots[] = $cot;
    }
    if (!$cots) return null;
    $cli['cotizaciones'] = $cots;
    return $cli;
}

function bs_tablero_indice_version() {
    return 'v1-' . substr(md5((string)json_encode([BS_TABLERO_ESTADOS, BS_TABLERO_PIEZA, BS_TABLERO_FLETE])), 0, 12);
}

/**
 * Los clientes que tienen algo para el tablero, en el orden de la carpeta, cada uno como lo deja
 * bs_tablero_cliente_liviano(). Es lo que recorre el GET de tablero.php. Los archivos ilegibles se saltean, como
 * siempre (bs_read_json intenta con el .bak).
 */
function bs_tablero_clientes() {
    if (!is_dir(BS_CLIENTES_DIR)) return [];
    $version = bs_tablero_indice_version();
    $indice = [];
    $txt = @file_get_contents(BS_TABLERO_INDICE);
    if (is_string($txt) && $txt !== '') {
        $j = json_decode($txt, true);
        if (is_array($j) && ($j['v'] ?? '') === $version && is_array($j['f'] ?? null)) $indice = $j['f'];
        unset($j);
    }
    unset($txt);
    clearstatcache();
    $ahora = time();
    $hoy = intval(date('Ymd', $ahora));
    // El repaso del día: de los renglones que no se leyeron hoy, los que hace más que no se leen.
    $repasar = [];
    foreach ($indice as $f => $e) { $dia = is_array($e) ? intval($e[2] ?? 0) : 0; if ($dia !== $hoy) $repasar[$f] = $dia; }
    if (count($repasar) > BS_TABLERO_REPASO) { asort($repasar); $repasar = array_slice($repasar, 0, BS_TABLERO_REPASO, true); }
    $lista = @scandir(BS_CLIENTES_DIR);
    if (!is_array($lista)) return []; // no se pudo listar la carpeta: sin fichas, como antes, y el índice no se toca
    $out = []; $nuevo = []; $sucio = false;
    foreach ($lista as $f) {
        if (!preg_match('/^(\d{4,})\.json$/', $f)) continue;
        $path = BS_CLIENTES_DIR . '/' . $f;
        $s = @stat($path); // la firma, antes de leer
        $firma = $s ? $s['ino'] . '.' . $s['size'] . '.' . $s['mtime'] . '.' . $s['ctime'] : '';
        $e = $indice[$f] ?? null;
        // Un renglón vale si su firma es la de ahora y trae lo que este código guarda: nada, o un cliente con cotizaciones.
        $vale = $firma !== '' && is_array($e) && ($e[0] ?? null) === $firma && array_key_exists(1, $e)
            && ($e[1] === null || (is_array($e[1]) && !empty($e[1]['cotizaciones']) && is_array($e[1]['cotizaciones'])));
        if ($vale && isset($repasar[$f])) $vale = false; // le toca el repaso: se lee igual
        if ($vale) {
            $nuevo[$f] = $e; // no cambió desde que se lo leyó
            if ($e[1] !== null) $out[] = $e[1];
            continue;
        }
        // Se lee el archivo mismo. Si no se pudo leer o está dañado, se lo lee como siempre (bs_read_json prueba con el
        // .bak y lo repara) y NO se guarda: al índice entra solo lo que salió entero del archivo que se firmó. Así una
        // lectura que falló una vez, o un dato que vino del .bak, no queda guardado como si fuera el archivo.
        $txt = @file_get_contents($path);
        $cli = is_string($txt) ? json_decode($txt, true) : null;
        unset($txt);
        $entero = is_array($cli);
        if (!$entero) $cli = bs_read_json($path);
        $liv = $cli ? bs_tablero_cliente_liviano($cli) : null;
        if ($liv) $out[] = $liv;
        if ($entero && $s && max($s['mtime'], $s['ctime']) < $ahora - 1 && bs_tablero_indice_fiel($liv)) { $nuevo[$f] = [$firma, $liv, $hoy]; $sucio = true; }
        elseif (isset($indice[$f])) $sucio = true; // no se guarda (se está escribiendo, o no se leyó entero): su renglón de antes ya no vale
    }
    if ($sucio || count($nuevo) !== count($indice)) bs_tablero_indice_guardar($version, $nuevo);
    return $out;
}

/** ¿Lo que se va a guardar de un cliente vuelve del índice idéntico a como está ahora? */
function bs_tablero_indice_fiel($liv) {
    if ($liv === null) return true;
    $json = json_encode($liv, BS_TABLERO_INDICE_JSON);
    return is_string($json) && json_decode($json, true) === $liv;
}

/** Guarda el índice entero, de una (archivo nuevo y cambio de nombre). Si no puede, no pasa nada: se leerá todo. */
function bs_tablero_indice_guardar($version, $archivos) {
    $json = json_encode(['v' => $version, 'f' => $archivos], BS_TABLERO_INDICE_JSON);
    if ($json === false) return false;
    $tmp = BS_TABLERO_INDICE . '.tmp.' . getmypid() . '.' . bin2hex(random_bytes(4));
    if (@file_put_contents($tmp, $json) !== strlen($json) || !@rename($tmp, BS_TABLERO_INDICE)) { @unlink($tmp); return false; }
    return true;
}

function bs_tablero_obra_vacia() {
    return ['etapa' => 'medir', 'fecha' => '', 'hora' => '', 'plazo' => '', 'checks' => [], 'nota' => '', 'medido_at' => '', 'sena' => null, 'acceso' => null, 'bacha' => '', 'bacha_modelo' => '', 'equipo' => [], 'fabrica' => [], 'medidor' => [], 'cortador' => [], 'cortado_at' => '', 'fabricado_at' => '', 'instalado_at' => '', 'tildes_at' => [], 'tildes_por' => [], 'adjuntos' => [], 'desde' => '', 'hist' => []];
}

/** Adjuntos de una obra, ya validados: [{id, tipo, ext}] (los links traen además "url", con ext "link"). */
function bs_tablero_adjuntos($obra) {
    global $BS_TABLERO_ADJ_TIPOS, $BS_TABLERO_ADJ_MIMES;
    $out = [];
    foreach ((array)($obra['adjuntos'] ?? []) as $a) {
        if (!is_array($a)) continue;
        $id = (string)($a['id'] ?? '');
        $tipo = (string)($a['tipo'] ?? '');
        $ext = (string)($a['ext'] ?? '');
        if (!preg_match('/^[a-f0-9]{16}$/', $id)) continue;
        if (!isset($BS_TABLERO_ADJ_TIPOS[$tipo])) continue;
        if ($ext === 'link') {
            $url = bs_tablero_link_valido($a['url'] ?? '');
            if ($url === '') continue;
            $out[] = ['id' => $id, 'tipo' => $tipo, 'ext' => 'link', 'url' => $url, 'at' => (string)($a['at'] ?? ''), 'por' => (string)($a['por'] ?? '')];
            continue;
        }
        if (!in_array($ext, $BS_TABLERO_ADJ_MIMES, true)) continue;
        $out[] = ['id' => $id, 'tipo' => $tipo, 'ext' => $ext, 'at' => (string)($a['at'] ?? ''), 'por' => (string)($a['por'] ?? '')];
    }
    return $out;
}

/**
 * ¿El que entró puede borrar o girar este adjunto? Los que subió él, siempre.
 * Los de otro (o los de antes de que hubiera usuarios, que no dicen de quién son),
 * solo con el permiso 'tablero_adj_ajeno'. Necesita auth_check.php cargado.
 */
function bs_tablero_adj_mio($a) {
    if (!function_exists('auth_usuario')) return true;
    if (auth_puede('tablero_adj_ajeno')) return true;
    $u = auth_usuario();
    return $u && $u['usuario'] !== '' && (string)($a['por'] ?? '') === $u['usuario'];
}

/** Carpeta de adjuntos de una obra. $key ya validada ("0042-1"). */
function bs_tablero_adj_carpeta($key) {
    return BS_TABLERO_ADJ_DIR . '/' . $key;
}

/** Borra todos los archivos adjuntos de una obra (la usa la purga). */
/**
 * Papelera del tablero — borrado definitivo de lo que ya venció.
 *
 * Una ficha borrada no se pierde en el momento: su cotización pasa de "aprobado" a
 * "papelera" (deja de verse en el tablero, el calendario y Presupuestos) y su registro,
 * sus tildes y sus adjuntos quedan donde estaban. Pasados BS_PAPELERA_DIAS se borra:
 *   - obra cargada a mano  → se va entera (como hacía "Borrar ficha" antes);
 *   - vino de la calculadora → el presupuesto vuelve a "enviado" y se va solo la ficha.
 * Lo llaman tablero-papelera.php (cada vez que se mira la papelera) y la limpieza nocturna.
 * Devuelve cuántas fichas borró.
 */
function bs_tablero_papelera_purgar() {
    if (!is_dir(BS_CLIENTES_DIR)) return 0;
    $limite = time() - BS_PAPELERA_DIAS * 86400;
    $vencidas = [];
    $fp = bs_lock_acquire(BS_CLIENTES_DIR . '/.write.lock');
    if (!$fp) return 0;
    foreach (scandir(BS_CLIENTES_DIR) as $f) {
        if (!preg_match('/^(\d{4,})\.json$/', $f)) continue;
        $path = BS_CLIENTES_DIR . '/' . $f;
        $cli = bs_read_json($path);
        if (!$cli) continue;
        $nro = (string)($cli['cliente_nro'] ?? '');
        $kept = [];
        $cambio = false;
        foreach ($cli['cotizaciones'] ?? [] as $cot) {
            if (($cot['estado'] ?? '') === 'papelera') {
                $at = strtotime((string)($cot['papelera']['at'] ?? ''));
                if ($at && $at < $limite) {
                    $vencidas[] = $nro . '-' . intval($cot['sub'] ?? 0);
                    $cambio = true;
                    if (!empty($cot['manual'])) {
                        if (!empty($cot['zip_path']) && file_exists(BS_DATA_DIR . '/' . $cot['zip_path'])) @unlink(BS_DATA_DIR . '/' . $cot['zip_path']);
                        continue;
                    }
                    $cot['estado'] = 'enviado';
                    $cot['transiciones'][] = ['estado' => 'enviado', 'at' => date('c')];
                    unset($cot['papelera'], $cot['fuera_de_presupuestos']); // vuelve a verse en Presupuestos
                }
            }
            $kept[] = $cot;
        }
        if (!$cambio) continue;
        if (!count($kept)) {
            @unlink($path);
            // el número no se recicla (mismo criterio que delete.php)
            $idx = bs_read_json(BS_CLIENTES_INDEX);
            if (!is_array($idx)) $idx = [];
            $idx[$nro] = ['deleted_at' => date('c'), 'reason' => 'papelera'];
            bs_write_json_atomic(BS_CLIENTES_INDEX, $idx);
        } else {
            $cli['cotizaciones'] = $kept;
            $cli['ultima_actualizacion'] = date('c');
            bs_write_json_atomic($path, $cli);
        }
    }
    bs_lock_release($fp);

    if ($vencidas && is_dir(BS_TABLERO_DIR)) {
        $fp = bs_lock_acquire(BS_TABLERO_LOCK);
        if ($fp) {
            $tablero = bs_tablero_leer();
            foreach ($vencidas as $key) {
                bs_tablero_borrar_carpeta($key);
                unset($tablero['obras'][$key]);
            }
            bs_write_json_atomic(BS_TABLERO_FILE, $tablero);
            bs_lock_release($fp);
        }
    }
    return count($vencidas);
}

function bs_tablero_borrar_carpeta($key) {
    if (!preg_match('/^\d{4,}-\d+$/', $key)) return;
    $dir = bs_tablero_adj_carpeta($key);
    if (!is_dir($dir)) return;
    foreach (scandir($dir) as $f) {
        if ($f === '.' || $f === '..') continue;
        // no se destruye: queda en copias/borrados/ mientras una copia lo pueda necesitar (ver _copias.php)
        function_exists('bs_copia_borrar') ? bs_copia_borrar($dir . '/' . $f) : @unlink($dir . '/' . $f);
    }
    @rmdir($dir);
}

// ============================================================
// Leer una obra: material, seña, historial, acceso, zona
// (Estaban en tablero.php; se mudaron acá el 18/11/2026 para que las use también cierre-mes.php.)
// ============================================================

// Van dentro de un "si no existen": mientras se sube una versión nueva, por unos segundos puede quedar
// el tablero.php anterior (que todavía las trae) con este archivo ya nuevo, y así no chocan.
if (!function_exists('bs_tablero_material')) {

/**
 * Material a mostrar y plazo prometido, leídos del presupuesto guardado.
 * Si el hub tiene cargado "material_final", manda ese texto.
 */
function bs_tablero_material($cot) {
    $colores = [];
    $hay_items = false;

    $secciones = $cot['presupuesto']['secciones'] ?? [];
    if (is_array($secciones)) {
        foreach ($secciones as $sec) {
            $items = (isset($sec['items']) && is_array($sec['items'])) ? $sec['items'] : [];
            $qty = isset($sec['qty']) ? intval($sec['qty']) : count($items);
            foreach (array_slice($items, 0, max($qty, 0)) as $it) {
                $color = trim((string)($it['color'] ?? ''));
                $mat   = trim((string)($it['mat'] ?? ''));
                if ($color === '' && $mat === '') continue;
                $hay_items = true;
                if ($color !== '' && !in_array($color, $colores, true)) $colores[] = $color;
            }
        }
    }

    $texto = trim((string)($cot['material_final'] ?? ''));
    if ($texto === '') {
        $texto = implode(' + ', array_slice($colores, 0, 2));
        if (count($colores) > 2) $texto .= ' …';
    }

    // El plazo es el mismo para todos los materiales (ver BS_PLAZO_DIAS).
    return [$texto, BS_PLAZO_DIAS];
}

/** Cuándo se aprobó el presupuesto: es el momento en que la obra entró al tablero. */
function bs_tablero_aprobado_at($cot) {
    $at = '';
    foreach ((array)($cot['transiciones'] ?? []) as $t) {
        if (($t['estado'] ?? '') === 'aprobado' && !empty($t['at'])) $at = (string)$t['at'];
    }
    if ($at === '') $at = (string)($cot['fecha'] ?? '');
    return $at;
}

function bs_tablero_sena($obra) {
    $s = $obra['sena'] ?? null;
    if (!is_array($s) || floatval($s['monto'] ?? 0) <= 0) return null;
    $cot = floatval($s['cotizacion'] ?? 0); // a cuánto se tomó el dólar de una seña en dólares (8/12/2026)
    return ['monto' => floatval($s['monto']), 'moneda' => (($s['moneda'] ?? '') === 'USD') ? 'USD' : 'ARS'] + ($cot > 0 ? ['cotizacion' => $cot] : []);
}

/**
 * El día de la seña de la ficha ("AAAA-MM-DD"), o vacío si no tiene seña. Es el día en que se cargó en el
 * tablero o, si la seña vino del contrato, la fecha que tiene allá (Relación-Contrato la manda: dueño,
 * 9/12/2026, "en el calendario, en la ficha, necesito ver las fechas de seña"). El calendario no lee contratos:
 * por eso la fecha vive acá, con la seña de la ficha.
 */
function bs_tablero_sena_fecha($obra) {
    if (!bs_tablero_sena($obra)) return '';
    $at = substr((string)($obra['sena']['at'] ?? ''), 0, 10);
    if (bs_tablero_fecha_valida($at)) return $at;
    $t = substr((string)($obra['tildes_at']['sena'] ?? ''), 0, 10);
    return bs_tablero_fecha_valida($t) ? $t : '';
}

/**
 * Historial de la obra: qué se hizo en cada etapa que ya pasó, y cuándo.
 * Devuelve [historia, hitos]:
 *   historia → por etapa anterior: sus tildes cumplidos con fecha y dato, y el día en que salió de ahí
 *   hitos    → lo más importante, para ver de un vistazo en la ficha (Medido, Cortado, Corte aprobado…)
 * Las fechas de tildes existen desde que se guardan (tildes_at); lo anterior figura sin fecha.
 *
 * $cierre: el día en que la obra se archivó. Una obra archivada ya salió también de su última etapa, así que con
 * $cierre el historial la incluye, cerrada ese día (dueño, 10/12/2026: "veo que los archivados pierden su historial
 * desplegable de tablero, en la ficha de relación-contrato"). Sin $cierre es el de una ficha viva, como siempre:
 * las etapas anteriores a la que está.
 */
function bs_tablero_historia($obra, $inicio = '', $cierre = '') {
    global $BS_ETAPAS, $BS_ETAPA_IDS, $BS_TILDES_PERSONAS, $BS_TILDES_APROBACION;
    $historia = []; $hitos = [];
    $obra = bs_tablero_normalizar($obra); // con "Plazo de entrega" calculado
    $actual = array_search($obra['etapa'], $BS_ETAPA_IDS, true);
    if ($actual === false) return [$historia, $hitos];
    $tildes_at = is_array($obra['tildes_at'] ?? null) ? $obra['tildes_at'] : [];
    $estuvo = bs_tablero_dias_por_etapa($obra, $inicio);
    $cierre = substr((string)$cierre, 0, 10);
    if (!bs_tablero_fecha_valida($cierre)) $cierre = '';
    $hasta = $cierre !== '' ? $actual + 1 : $actual;

    for ($i = 0; $i < $hasta; $i++) {
        $eid = $BS_ETAPA_IDS[$i];
        $def = bs_tablero_etapa($eid, $obra); // la de esa ficha: una que se retira tiene otros tildes
        $boton = (string)($def['boton'] ?? '');
        $items = [];
        foreach ($def['checks'] as $cid => $label) {
            if (empty($obra['checks'][$cid])) continue;
            // "Sin medición": no hubo medición que anotar; ya lo dice el renglón del medidor.
            if ($cid === 'medido' && bs_tablero_sin_medicion($obra)) continue;
            // El botón de etapa tiene su propia fecha (la medición puede ser anterior al día en que se tildó).
            $fecha = (string)($tildes_at[$cid] ?? '');
            if ($cid === $boton && bs_tablero_fecha_valida((string)($obra[$cid . '_at'] ?? ''))) $fecha = $obra[$cid . '_at'];
            if (!bs_tablero_fecha_valida($fecha)) $fecha = '';

            $txt = $label;
            if (isset($BS_TILDES_PERSONAS[$cid])) {
                $quienes = array_values(array_intersect(bs_tablero_personas_lista($cid), (array)($obra[$BS_TILDES_PERSONAS[$cid][1]] ?? [])));
                if ($quienes) $txt .= ': ' . implode(', ', $quienes);
            } elseif ($cid === 'plazo') { // el día que se definió como plazo
                $txt .= ': ' . date('d/m/Y', strtotime((string)$obra['plazo'] . ' 12:00:00'));
            } elseif ($cid === 'sena' && auth_puede('tablero_plata') && ($s = bs_tablero_sena($obra))) { // el monto, solo a quien puede verlo
                $txt .= ': ' . ($s['moneda'] === 'USD' ? 'USD ' : '$ ') . number_format($s['monto'], 0, ',', '.');
            } elseif ($cid === 'bacha' && in_array($obra['bacha'] ?? '', ['nuestra', 'cliente', 'no'], true)) {
                $txt = ['nuestra' => 'Bacha nuestra', 'cliente' => 'Bacha del cliente', 'no' => 'No lleva bacha'][$obra['bacha']];
                if ($obra['bacha'] !== 'no' && trim((string)($obra['bacha_modelo'] ?? '')) !== '') $txt .= ' · ' . trim((string)$obra['bacha_modelo']);
            } elseif ($cid === 'acceso' && ($a = bs_tablero_acceso($obra))) {
                $txt .= ': ' . ($a['modo'] === 'pb' ? 'planta baja' : ($a['modo'] === 'ascensor' ? 'por ascensor' : 'por escalera, ' . $a['pisos'] . ($a['pisos'] === 1 ? ' piso' : ' pisos')));
            }
            // Las aprobaciones dicen quién las dio.
            $por = isset($BS_TILDES_APROBACION[$cid]) ? bs_tablero_tilde_por($obra, $cid) : '';
            if ($por !== '') $txt .= ' · ' . $por;
            $items[] = ['txt' => $txt, 'fecha' => $fecha, 'por' => $por];
            // 'id': qué tilde es. El calendario busca así el día en que se instaló (o se retiró), diga lo que diga el texto.
            if ($cid === $boton || in_array($cid, (array)($def['hitos'] ?? []), true)) $hitos[] = ['id' => $cid, 'txt' => $label, 'fecha' => $fecha, 'por' => $por];
        }
        // Día en que salió de esa etapa (el último, si pasó más de una vez).
        // 'turno': el día y la hora que tenía agendados cuando salió (el pase los guarda y después se borran de
        // la ficha). El calendario lo usa para marcar la instalación en el día de su turno (dueño, 19/11/2026).
        $salio = ''; $turno = null;
        foreach ((array)($obra['hist'] ?? []) as $h) {
            if (($h['de'] ?? '') !== $eid || empty($h['at'])) continue;
            $salio = substr((string)$h['at'], 0, 10);
            $turno = bs_tablero_fecha_valida((string)($h['fecha'] ?? ''))
                ? ['fecha' => (string)$h['fecha'], 'hora' => bs_tablero_hora_valida((string)($h['hora'] ?? '')) ? (string)$h['hora'] : '']
                : null;
        }
        // 'dias': cuántos días estuvo en esa etapa (null si no se sabe: entró antes de que se anotaran los pases).
        $dias = $estuvo[$eid] ?? null;
        // La etapa en la que quedó una obra archivada: salió el día en que se archivó, y estuvo desde que entró.
        if ($i === $actual) {
            $salio = $cierre; $turno = null;
            $entro = substr((string)($obra['desde'] ?? ''), 0, 10);
            if (bs_tablero_fecha_valida($entro)) $dias = ($dias ?? 0) + bs_tablero_dias_entre($entro, $cierre);
        }
        $historia[] = ['id' => $eid, 'etapa' => $def['titulo'], 'items' => $items, 'salio' => bs_tablero_fecha_valida($salio) ? $salio : '', 'dias' => $dias, 'turno' => $turno];
    }
    return [$historia, $hitos];
}

/** Días corridos entre dos fechas AAAA-MM-DD (nunca negativo). */
function bs_tablero_dias_entre($desde, $hasta) {
    return max(0, intval(round((strtotime($hasta . ' 12:00:00') - strtotime($desde . ' 12:00:00')) / 86400)));
}

/**
 * Cuánto tiempo estuvo la ficha en cada etapa (dueño, 18/11/2026): { id de etapa: días corridos }.
 * Sale de los pases que ya se anotan en 'hist' (de, a, at): cada pase cierra la estadía en la etapa
 * de la que sale. $inicio es el día en que la ficha entró al tablero (de ahí arranca la primera).
 * Si pasó dos veces por la misma etapa (la devolvieron), se suman. La etapa actual no va acá.
 */
function bs_tablero_dias_por_etapa($obra, $inicio = '') {
    $t = substr((string)$inicio, 0, 10);
    if (!bs_tablero_fecha_valida($t)) $t = '';
    $out = [];
    foreach ((array)($obra['hist'] ?? []) as $h) {
        $at = substr((string)($h['at'] ?? ''), 0, 10);
        if (!bs_tablero_fecha_valida($at)) continue;
        $de = (string)($h['de'] ?? '');
        if ($t !== '' && $de !== '') $out[$de] = ($out[$de] ?? 0) + bs_tablero_dias_entre($t, $at);
        $t = $at;
    }
    return $out;
}

/** Cómo sube la pieza: planta baja, por ascensor o por escalera (con cuántos pisos). */
function bs_tablero_acceso($obra) {
    $a = $obra['acceso'] ?? null;
    if (!is_array($a) || !in_array($a['modo'] ?? '', ['pb', 'ascensor', 'escalera'], true)) return null;
    return ['modo' => $a['modo'], 'pisos' => ($a['modo'] === 'escalera') ? max(1, intval($a['pisos'] ?? 1)) : 0];
}

function bs_tablero_zona($cot) {
    $flete = $cot['presupuesto']['adicionales']['flete'] ?? [];
    $zona = trim((string)($flete['zona_nombre'] ?? ''));
    if ($zona === '') $zona = trim((string)($flete['zona'] ?? ''));
    if (in_array($zona, ['Sin flete', 'Otra zona', 'manual', '0'], true)) return '';
    return $zona;
}

} // fin de: si no existen
