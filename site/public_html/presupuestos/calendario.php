<?php
// ============================================================
// /presupuestos/calendario.php — Calendario de obras
// ============================================================
// La vista de halcón del tablero: las mismas obras, puestas en el mes.
// Muestra mediciones, instalaciones, retiros y el día en que vence el
// plazo de cada obra (y, para lo que todavía no se midió, la entrega
// estimada según el día de medición agendado). Desde acá se agenda y se reagenda (tocando o
// arrastrando), se cambia el plazo de entrega y se edita la ficha
// completa de la obra (la del tablero, embebida en modo "una ficha"). Todo lo que se cambia
// acá es el mismo dato del tablero: no hay nada duplicado.
// Datos y reglas: /calculadora/api/tablero.php
//
// Acceso: sesión de auth_check.php + permiso 'calendario' (ver AUTH_PERMISOS).
// ============================================================

require_once __DIR__ . '/../calculadora/auth_check.php';

// Sin sesión va al login; con sesión pero sin permiso, a la primera pantalla de su rol.
auth_exigir_pagina('calendario');

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>BlackStones · Calendario de obras</title>
<link rel="icon" type="image/png" sizes="96x96" href="../favicon/favicon-96x96.png" />
<link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
<link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
<link rel="shortcut icon" href="../favicon/favicon.ico" />
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}

/* === DESIGN TOKENS (los mismos del hub y del tablero) === */
:root{
  --bg:#FAF8F4;--card:#FFFFFF;--card-alt:#F5F0E5;
  --text:#1A1816;--text2:#5A4A35;--text3:#7A6850;
  --border:#E5DECF;--border-soft:#F0EAD8;
  --dk:#1A1816;--dk2:#2A2522;--gd:#C4A77D;--gdd:#7A6649;
  --gr:#1A7A3C;--gr-soft:#E4F4E8;--cr:#FAF8F4;
  --red:#B03A3A;--red-soft:#FBEAEA;--amb:#8A5A0B;--amb-soft:#FBF1DC;
  --gd-soft:rgba(196,167,125,.10);
  --shadow:0 2px 10px rgba(26,24,22,.06);
  --shadow-lg:0 12px 32px rgba(26,24,22,.14);
  --radius:10px;--radius-sm:6px;
}
[data-theme="dark"]{
  --bg:#0A0907;--card:#16140F;--card-alt:#1F1B14;
  --text:#F5F0E5;--text2:#C4B596;--text3:#9C8A6E;
  --border:#2D2820;--border-soft:#221E18;
  --gr:#34D670;--gr-soft:#0E2A18;
  --red:#E26666;--red-soft:#2A1414;--amb:#E8B95C;--amb-soft:#3A2A14;
  --gd-soft:rgba(196,167,125,.12);
  --shadow:0 2px 10px rgba(0,0,0,.5);
  --shadow-lg:0 12px 32px rgba(0,0,0,.6);
}

body{font-family:'Manrope',sans-serif;background:var(--bg);color:var(--text);font-size:14px;line-height:1.45;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}
html{overflow-x:hidden}
button{font-family:inherit;color:inherit}

/* === HEADER + TABS (idénticos al hub) === */
.header{background:var(--dk);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
.header h1{font-family:'Fraunces',serif;color:var(--cr);font-size:1.4rem;font-weight:600}
.header span{color:var(--gd);font-size:.65rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase}
.header .h-right{display:flex;align-items:center;gap:16px}
.gold-line{height:3px;background:var(--gd)}
.toggle{width:50px;height:28px;background:var(--dk2);border-radius:14px;cursor:pointer;position:relative;border:1px solid var(--gd)}
.toggle::after{content:'☀️';position:absolute;left:3px;top:2px;width:22px;height:22px;font-size:13px;display:flex;align-items:center;justify-content:center;transition:transform .3s;background:var(--card);border-radius:50%}
[data-theme="dark"] .toggle::after{content:'🌙';transform:translateX(22px)}
.logout-link{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;color:var(--gd);opacity:.5;text-decoration:none;border-radius:50%}
.logout-link svg{width:14px;height:14px}
/* Los efectos al pasar el mouse van solo donde hay mouse: en pantallas táctiles quedaban "pegados" después de tocar. */
@media(hover:hover){.logout-link:hover{opacity:1;color:var(--cr)}}
.h-tabs{background:var(--dk);display:flex;align-items:center;padding:0 24px;border-top:1px solid rgba(196,167,125,.12);overflow-x:auto;scrollbar-width:thin;scrollbar-color:var(--gd) transparent}
.h-tabs a{color:var(--gd);opacity:.55;text-decoration:none;font-size:.7rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:11px 18px;white-space:nowrap;border-bottom:2px solid transparent}
@media(hover:hover){.h-tabs a:hover{opacity:1;color:var(--cr)}}
.h-tabs a.active{opacity:1;color:var(--gd);border-bottom-color:var(--gd)}
/* Encabezado en celulares angostos: el nombre no empuja a los botones fuera de la pantalla. */
.header>div{min-width:0}
.header h1{white-space:nowrap}
@media(max-width:380px){
  .header h1{font-size:1.15rem}
  .header img{height:30px!important}
  .header .h-right{gap:8px}
}

/* El calendario es más ancho que el resto de las páginas (tope 1600 px): con más lugar por día se cortan menos nombres. */
.wrap{max-width:1600px;margin:0 auto;padding:20px 20px 60px}
.aviso{color:var(--text2);font-size:13.5px;padding:40px 16px;text-align:center;line-height:1.6}

/* === COLOR POR TIPO (los mismos de las columnas del tablero) === */
.et-medir{--et:#2F6DB5;--et-soft:rgba(47,109,181,.11)}
.et-instalar{--et:#7A52B3;--et-soft:rgba(122,82,179,.11)}
.et-retiro{--et:#14808A;--et-soft:rgba(20,128,138,.11)}
[data-theme="dark"] .et-medir{--et:#6AA5E8;--et-soft:rgba(106,165,232,.14)}
[data-theme="dark"] .et-instalar{--et:#B594E6;--et-soft:rgba(181,148,230,.14)}
[data-theme="dark"] .et-retiro{--et:#4FC4C4;--et-soft:rgba(79,196,196,.13)}

/* === BARRA: mes, qué se ve, fecha de hoy === */
.barra{display:flex;align-items:center;flex-wrap:wrap;gap:10px 16px;margin-bottom:14px}
.mes{display:flex;align-items:center;gap:6px}
.mes h2{font-family:'Fraunces',serif;font-size:22px;font-weight:600;min-width:200px;text-align:center}
.mes button{height:34px;min-width:34px;padding:0 10px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);font-size:16px;font-weight:700;color:var(--text2);cursor:pointer}
@media(hover:hover){.mes button:hover{border-color:var(--gd);color:var(--text)}}
.mes .hoy-b{font-size:13px;margin-left:4px}
/* === FILTROS: casilleros a la izquierda del mes ===
   Arriba, qué ver (mediciones, instalaciones, entregas, vencimientos). Abajo, los bloques de medición
   que existen: marcar uno o más deja en pantalla solo lo de esos bloques, para seguirlos de cerca. */
.filtros{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:14px 10px;position:sticky;top:12px;max-height:calc(100vh - 24px);overflow-y:auto}
.filtros h4{font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--text2);margin:14px 2px 4px}
.filtros h4:first-child{margin-top:0}
.f-tit{display:none}
.ley{display:flex;flex-direction:column}
.ley button{display:flex;align-items:center;gap:9px;width:100%;padding:6px 2px;border:none;background:none;font-size:13px;font-weight:600;color:var(--text2);text-align:left;cursor:pointer;border-radius:var(--radius-sm)}
.ley button::before{content:'';flex-shrink:0;width:16px;height:16px;border-radius:4px;border:1.5px solid var(--text3);background:var(--card);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;line-height:1;color:#fff}
.ley button.on{color:var(--text)}
.ley button.on::before{content:'✓';background:var(--fc,var(--dk));border-color:var(--fc,var(--dk))}
[data-theme="dark"] .ley button.on::before{color:#14110D;background:var(--fc,var(--gd));border-color:var(--fc,var(--gd))}
.ley button b{margin-left:auto;font-weight:700;font-variant-numeric:tabular-nums;color:var(--text3)}
/* Referencias de colores (no se tocan) */
.refs{display:flex;flex-direction:column}
.ref{display:flex;align-items:center;gap:9px;padding:5px 2px;font-size:12.5px;font-weight:600;color:var(--text2)}
.ref::before{content:'';flex-shrink:0;width:14px;height:14px;border-radius:3px;background:var(--et);margin:0 1px}
.ref.entrega::before{height:8px;border-radius:2px;background:color-mix(in srgb,var(--gd) 40%,var(--card));border:1px solid var(--gd)}
.ref.vence::before{background:none;border:1.5px dashed var(--text3)}
.ref.conf::before{content:'?';display:flex;align-items:center;justify-content:center;border-radius:50%;background:var(--amb);color:var(--card);font-size:10px;font-weight:800;line-height:1}
.ref b{margin-left:auto;font-weight:700;font-variant-numeric:tabular-nums;color:var(--text3)}
.ley button.vencida b{color:var(--red)}
.ley button.cerca b{color:var(--amb)}
.ley .nada{font-size:12.5px;color:var(--text3);padding:4px 2px}
.f-todo{display:block;width:100%;margin-top:12px;padding:8px;border:1px solid var(--dk);border-radius:var(--radius-sm);background:var(--dk);color:var(--cr);font-family:inherit;font-size:12.5px;font-weight:700;cursor:pointer}
[data-theme="dark"] .f-todo{background:var(--gd);border-color:var(--gd);color:#1A1816}
.f-todo[hidden],.foco-b[hidden]{display:none}
/* Con un bloque en foco el calendario arranca en la semana de su medición y se sigue navegando
   con las mismas flechas (de a 4 semanas). No se recorta nada. */
/* Con un bloque en foco: su medición y su entrega, en un renglón, con el salto al mes de cada una. */
.foco-b{display:flex;flex-wrap:wrap;align-items:center;gap:6px 14px;margin-bottom:10px;padding:10px 14px;border:1px solid var(--border);border-left:4px solid var(--dk);border-radius:var(--radius);background:var(--card);font-size:13px;color:var(--text2)}
[data-theme="dark"] .foco-b{border-left-color:var(--gd)}
.foco-b b{color:var(--text);font-weight:700}
.foco-b .rojo{color:var(--red);font-weight:700}
.foco-b .amb{color:var(--amb);font-weight:700}
.foco-b button{padding:6px 12px;border:1px solid var(--border);border-radius:999px;background:var(--card);font-family:inherit;font-size:12.5px;font-weight:700;color:var(--text2);cursor:pointer}
.foco-b .fin{margin-left:auto;display:flex;gap:6px}
@media(hover:hover){.ley button:hover{background:var(--card-alt)}}
.hoy{margin-left:auto;font-size:14px;color:var(--text2);white-space:nowrap}
/* Buscador (dueño, 18/11/2026): deja en el calendario solo las obras que coinciden con el nombre o el N° */
.busca{height:34px;width:230px;max-width:100%;padding:0 12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);font-family:inherit;font-size:13.5px;color:var(--text)}
.busca:focus{outline:none;border-color:var(--dk)}
[data-theme="dark"] .busca:focus{border-color:var(--gd)}
.busca.activo{border-color:var(--dk);box-shadow:inset 3px 0 0 var(--dk)}
[data-theme="dark"] .busca.activo{border-color:var(--gd);box-shadow:inset 3px 0 0 var(--gd)}
.busca-b button[data-busca]{text-align:left;color:var(--text)}
.busca-b button[data-busca] span{color:var(--text3);font-weight:500}
.hoy b{font-weight:700;color:var(--text)}

/* === PLANO: el mes + lo que falta agendar === */
.plano{display:grid;grid-template-columns:164px minmax(0,1fr) 250px;gap:14px;align-items:start}
/* Pantallas medianas: los filtros van arriba del mes, plegados detrás de un botón. */
@media(max-width:1359px){
  .plano{grid-template-columns:minmax(0,1fr) 250px}
  .filtros{grid-column:1/-1;position:static;max-height:none;padding:0;border:none;background:none;box-shadow:none}
  .f-tit{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid var(--border);border-radius:999px;background:var(--card);font-family:inherit;font-size:13px;font-weight:700;color:var(--text2);cursor:pointer}
  .f-tit::after{content:'';width:6px;height:6px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:translateY(-2px) rotate(45deg)}
  .f-tit[aria-expanded="true"]::after{transform:translateY(2px) rotate(-135deg)}
  .f-tit.activo{border-color:var(--dk);color:var(--text)}
  .f-cuerpo{display:none;margin-top:10px;padding:14px;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
  .filtros.abierto .f-cuerpo{display:block}
  .ley,.refs{flex-direction:row;flex-wrap:wrap;gap:2px 18px}
  .ref b{margin-left:2px}
  .ley button{width:auto;padding:7px 4px}
  .ley button b{margin-left:2px}
  .f-todo{width:auto;padding:8px 16px}
}
.cal{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow)}
.cal .dh{padding:8px 8px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--text3);background:var(--card-alt);border-bottom:1px solid var(--border)}
.dia{min-height:124px;padding:6px 6px 8px;border-right:1px solid var(--border-soft);border-bottom:1px solid var(--border-soft);min-width:0}
.dia:nth-child(7n){border-right:none}
.dia .n{font-size:13px;font-weight:700;color:var(--text2);display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:24px;border-radius:999px;padding:0 6px}
.dia.finde{background:var(--card-alt)}
.dia.pasado .n{color:var(--text3);font-weight:600}
.dia.otro{opacity:.4}
/* Cambio de mes: nombre del mes en el día 1 y una línea que marca el borde entre los dos meses */
.dia .mes-n{margin-left:6px;padding:2px 8px;border-radius:999px;background:var(--gd);color:#1A1816;font-size:10.5px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
.dia.m-arr{border-top:2px solid var(--gd)}
.dia.m-izq{border-left:2px solid var(--gd)}
.dia.es-hoy{box-shadow:inset 0 0 0 2px var(--gd)}
.dia.es-hoy .n{background:var(--dk);color:var(--cr)}
[data-theme="dark"] .dia.es-hoy .n{background:var(--gd);color:#1A1816}
.dia.drop{background:var(--gd-soft);box-shadow:inset 0 0 0 2px var(--gd)}

/* === EVENTO === */
.ev{display:block;width:100%;margin-top:4px;padding:5px 7px;border:1px solid transparent;border-left:3px solid var(--et);border-radius:var(--radius-sm);background:var(--et-soft);color:var(--text);font-size:12px;font-weight:600;text-align:left;cursor:pointer;overflow-wrap:anywhere;line-height:1.35}
@media(hover:hover){.ev:hover{border-color:var(--et);border-left-color:var(--et)}}
/* Al pasar por el cartel de una obra se marcan todos los suyos: la medición, la instalación y el vencimiento (dueño, 19/11/2026). */
.ev.mismo{box-shadow:0 0 0 2px var(--dk);position:relative;z-index:1}
.ev.hecha.mismo{color:var(--text);background:var(--card)}
.ev.hecha.mismo b{color:var(--text)}
[data-theme="dark"] .ev.mismo{box-shadow:0 0 0 2px var(--gd)}
.ev i{font-style:normal;font-weight:700;font-variant-numeric:tabular-nums;color:var(--et)}
.ev span{color:var(--text3);font-weight:500}
.ev em{font-style:normal;display:inline-flex;align-items:center;justify-content:center;width:15px;height:15px;margin-right:4px;border-radius:50%;background:var(--red);color:var(--card);font-size:10.5px;font-weight:800;vertical-align:-2px}
.ev.atras{background:var(--red-soft);border-left-color:var(--red)}
.ev.atras i{color:var(--red)}
.ev.arr{opacity:.4}
/* Medición ya hecha: queda en su día, apagada. No es un pendiente. */
.ev.hecha{background:none;border-color:var(--border-soft);border-left-color:var(--et);color:var(--text3);font-weight:500}
.ev.hecha b{color:var(--text2)}
.ev em.ok{background:var(--gr)}
.ev em.conf{background:var(--amb)} /* turno sin confirmar */
[data-theme="dark"] .ev em.ok{color:#04220F}
/* El de instalación va después del nombre, en el color de la etapa Por instalar (el mismo del tablero): la clase et-… le da su --et */
.ev em.ok.inst{background:var(--et);margin:0 0 0 5px}
.ev em.ok.inst.pri{margin:0 4px 0 0} /* la instalación hecha, en el día de su turno: el tilde va adelante */
[data-theme="dark"] .ev em.ok.inst{color:#1D1033}
/* Vencimiento del plazo: es un límite, no un turno. Va sin relleno y con borde punteado. */
.ev.vence{--et:var(--text3);background:none;border:1px dashed var(--border);border-left:1px dashed var(--border);color:var(--text2);font-weight:600}
@media(hover:hover){.ev.vence:hover{border-color:var(--text3)}}
/* Entrega estimada de lo que todavía no se midió: más tenue que un vencimiento real. */
.ev.vence.prev{color:var(--text3);font-style:italic;font-weight:500;opacity:.85}
.ev.vence.cerca{border-color:var(--amb);color:var(--amb);background:var(--amb-soft)}
.ev.vence.vencida{border-color:var(--red);color:var(--red);background:var(--red-soft);font-weight:700}

/* === BLOQUE DE MEDICIÓN ===
   Todas las obras medidas un mismo día forman un bloque. Su entrega se espera entre el día 15 y
   el 20 desde la medición: esa ventana es una franja que cruza los días, y el último vence. */
.dia{--dp:6px}
.blq{--bq:var(--gd);--bq-soft:color-mix(in srgb,var(--gd) 26%,var(--card));--bq-t:var(--text);
  display:flex;align-items:center;gap:6px;box-sizing:border-box;width:calc(100% + 2*var(--dp) + 1px);height:22px;margin:4px calc(-1*var(--dp) - 1px) 0 calc(-1*var(--dp));padding:0 7px;
  border-top:1px solid var(--bq);border-bottom:1px solid var(--bq);background:var(--bq-soft);color:var(--bq-t);font-size:11.5px;font-weight:700;line-height:1;white-space:nowrap;cursor:pointer;user-select:none;-webkit-user-select:none}
.blq.hueco{visibility:hidden;cursor:default}
.blq.ini{width:calc(100% + var(--dp) + 1px);margin-left:0;border-left:3px solid var(--bq);border-radius:5px 0 0 5px}
.blq.fin{width:calc(100% + var(--dp));margin-right:0;border-right:1px solid var(--bq);border-radius:0 5px 5px 0}
.blq.ini.fin{width:100%;border-radius:5px}
/* el rótulo puede seguir de largo sobre los días siguientes de la misma franja */
.blq.rot{position:relative;z-index:2}
.blq.ult,.blq.fin{overflow:hidden}
.blq span{overflow:hidden;text-overflow:ellipsis;min-width:0}
.blq.rot:not(.ult):not(.fin) span{overflow:visible}
.blq i{font-style:normal;margin-left:auto;flex-shrink:0;padding:2px 6px;border-radius:999px;background:var(--bq);color:#1A1816;font-size:10px;font-weight:800;letter-spacing:.02em}
/* Bloque de MEDICIÓN: un solo día, en el color de Por medir. No se confunde con la entrega. */
.blq.med{--bq:var(--et);--bq-soft:var(--et-soft);--bq-t:var(--et);border:1px solid var(--bq);border-left:3px solid var(--bq)}
.blq.med i{color:#fff;padding:1px 5px}
.blq s,.blq u{text-decoration:none}
.blq s{display:none}
/* Celdas angostas (tablet, notebook chica): el rótulo de medición se acorta para que entre entero. */
@media(max-width:1599px){
  .blq.med{padding:0 5px}
  .blq.med u,.blq.med i{display:none}
  .blq.med s{display:inline}
}
[data-theme="dark"] .blq.med i{color:#14110D}
.ev.blq-ag.med{background:var(--et-soft);color:var(--et);font-weight:700}
.blq.est{border-top-style:dashed;border-bottom-style:dashed;--bq-soft:color-mix(in srgb,var(--gd) 11%,var(--card));font-style:italic;font-weight:600;color:var(--text2)}
.blq.cerca{--bq:var(--amb);--bq-soft:var(--amb-soft);--bq-t:var(--amb)}
.blq.vencida{--bq:var(--red);--bq-soft:var(--red-soft);--bq-t:var(--red)}
.blq.cerca i,.blq.vencida i{color:var(--card)}
@media(hover:hover){.blq:not(.hueco):hover{filter:brightness(.96)}}
.blq:focus-visible{outline:2px solid var(--gd);outline-offset:1px}
/* en la lista del celular el bloque va como un renglón más del día */
.ev.blq-ag{--et:var(--gd);background:color-mix(in srgb,var(--gd) 20%,var(--card))}
.ev.blq-ag.est{font-style:italic;background:var(--gd-soft)}
.ev.blq-ag.cerca{--et:var(--amb);background:var(--amb-soft)}
.ev.blq-ag.vencida{--et:var(--red);background:var(--red-soft)}
.modal.angosta{max-width:480px}
.modal .lista .ev{padding:10px 12px;font-size:13.5px;margin-top:8px}

/* === PENDIENTES === */
.pend{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:14px;position:sticky;top:12px;max-height:calc(100vh - 24px);overflow-y:auto}
.pend h3{font-family:'Fraunces',serif;font-size:17px;font-weight:600;margin-bottom:2px}
.pend .ayuda{font-size:12px;color:var(--text3);margin-bottom:6px}
.pend .ayuda.foco{color:var(--text);font-weight:700;padding:6px 9px;border-radius:var(--radius-sm);background:var(--card-alt)}
.pend h4{font-size:11px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--text2);margin:14px 0 2px;display:flex;align-items:center;gap:6px}
.pend h4.rojo{color:var(--red)}
.pend h4 b{font-variant-numeric:tabular-nums;opacity:.7}
.pend .ok{font-size:13px;color:var(--gr);font-weight:600;margin-top:10px}

/* === AGENDA (celular): el mismo mes, en lista === */
.agenda{display:none}
.ag-dia{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:10px 12px 12px;margin-bottom:10px}
.ag-dia .n{font-size:13px;font-weight:700;color:var(--text2)}
.ag-dia.es-hoy{border-color:var(--gd);box-shadow:inset 0 0 0 1px var(--gd)}
.ag-dia.es-hoy .n{color:var(--text)}
.ag-dia.pasado{opacity:.75}
.ag-dia .nada{font-size:12.5px;color:var(--text3);margin-top:4px}
.agenda .ev,.pend .ev{padding:8px 10px;font-size:13px;margin-top:6px}

/* === MODAL + TOAST (como el tablero) === */
.modal-bg{position:fixed;inset:0;background:rgba(10,9,7,.55);display:none;align-items:center;justify-content:center;padding:16px;z-index:900}
.modal-bg.show{display:flex}
.modal{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-lg);padding:24px;max-width:920px;width:100%;max-height:calc(100vh - 32px);overflow-y:auto}
/* Dos partes: a la izquierda lo propio del calendario (día, hora, plazo); a la derecha la ficha del tablero, entera. */
.modal .dos{display:grid;grid-template-columns:minmax(0,340px) minmax(0,1fr);gap:22px;align-items:start}
/* Dirección y teléfono a la vista, cada uno con su botón de copiar (dueño, 18/11/2026) */
.modal .datos{margin-top:14px;border-top:1px solid var(--border-soft)}
.modal .dato{display:grid;grid-template-columns:minmax(0,1fr) 36px;align-items:center;gap:2px 8px;padding:7px 0;border-bottom:1px solid var(--border-soft)}
.modal .dato .k{grid-column:1;font-size:11px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--text3)}
.modal .dato .v{grid-column:1;font-size:14px;font-weight:600;color:var(--text);line-height:1.4;overflow-wrap:anywhere}
.modal .dato .v.sin{font-weight:500;color:var(--text3)}
.modal .dato .v small{font-size:12.5px;font-weight:500;color:var(--text3)}
.modal .copiar{grid-column:2;grid-row:1/3;display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text2);cursor:pointer}
.modal .copiar svg{width:16px;height:16px;display:block}
@media(hover:hover){.modal .copiar:hover{border-color:var(--dk);color:var(--text)}}
.modal .copiar.listo{border-color:var(--gr);color:var(--gr)}
@media(max-width:700px){.modal .dato{grid-template-columns:minmax(0,1fr) 44px}.modal .copiar{width:44px;height:44px}}
/* Historial de la obra, a la izquierda de la ficha y siempre desplegado (dueño, 18/11/2026) */
.modal .hist{margin-top:16px;padding:10px 12px;border:1px solid var(--border-soft);border-radius:var(--radius-sm);font-size:12.5px}
.modal .hist .t{font-size:11px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--text3);margin-bottom:2px}
.modal .hist .e{margin-top:8px;color:var(--text)}
.modal .hist .e span{color:var(--text3);font-weight:500}
.modal .hist .i{display:flex;justify-content:space-between;gap:10px;padding:2px 0 2px 10px;color:var(--text2)}
.modal .hist .i span:first-child{min-width:0;overflow-wrap:anywhere}
.modal .hist .i span:last-child{color:var(--text3);white-space:nowrap;font-variant-numeric:tabular-nums}
.modal .hist .nada{margin-top:6px;color:var(--text3)}
.modal .ficha-t{font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--text2);margin-bottom:6px}
.modal .ficha{display:block;width:100%;height:520px;border:none;border-radius:var(--radius);background:var(--card)}
@media(max-width:820px){.modal .dos{grid-template-columns:minmax(0,1fr);gap:18px}}
.modal h3{font-family:'Fraunces',serif;font-size:20px;font-weight:600;margin-bottom:6px}
.modal .sub{color:var(--text2);font-size:13px;line-height:1.5}
.modal .sub.estado{font-weight:700;margin-bottom:2px}
.modal .campo{display:block;margin-top:20px;font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--text2)}
.modal .fila{display:flex;gap:8px;margin-top:5px}
.modal input{flex:1 1 130px;min-width:0;width:100%;padding:11px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text);font-family:inherit;font-size:16px;font-weight:600;outline:none}
.modal input:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
.modal .nota{font-size:12.5px;color:var(--text3);margin-top:6px;line-height:1.5}
.modal .nota.rojo{color:var(--red);font-weight:700}
.modal .lnk{background:none;border:none;padding:0;font-size:12.5px;font-weight:700;color:var(--text2);text-decoration:underline;cursor:pointer}
/* Escondido es escondido también en pantallas táctiles: ahí el botón pasa a inline-block para el dedo, y eso le ganaba
   al atributo hidden ("Volver al plazo normal" se veía con el plazo ya en el normal). */
.modal .lnk[hidden]{display:none}
/* "Ir a la ficha" (dueño, 8/12/2026: "cuando abro la ficha en calendario y se abre, debe haber botón ir a ficha
   tablero, ir a ficha relación-contrato"). Dos botones parejos en un renglón, con su rótulo arriba como los demás
   campos de la ventana. Reemplazan al link "Ver en el tablero →", que era letra chica y pasaba desapercibido. Son
   links con forma de botón, porque llevan a otra página. No traen ningún color nuevo. */
.modal .irs{display:flex;gap:8px;margin-top:5px}
.modal .irs a{flex:1 1 0;min-width:0;display:flex;align-items:center;justify-content:center;gap:7px;min-height:44px;padding:9px 10px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text);font-size:13.5px;font-weight:700;line-height:1.25;text-align:center;text-decoration:none}
.modal .irs a span{color:var(--text3)}
.modal .irs a:focus-visible{outline:none;border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
@media(hover:hover){.modal .irs a:hover{background:var(--card-alt)}}
@media(max-width:430px){.modal .irs{flex-direction:column}.modal .irs a{flex:none}}
.modal .btns{display:flex;gap:10px;justify-content:flex-end;margin-top:26px}
.modal .btns button{padding:9px 16px;border-radius:var(--radius-sm);font-size:13.5px;font-weight:700;cursor:pointer;border:1px solid var(--border);background:var(--card)}
.modal .btns .ok{background:var(--dk);color:var(--cr);border-color:var(--dk)}
[data-theme="dark"] .modal .btns .ok{background:var(--gd);color:#1A1816;border-color:var(--gd)}
.toast{position:fixed;left:50%;bottom:24px;transform:translate(-50%,20px);background:var(--dk);color:var(--cr);padding:11px 16px;border-radius:var(--radius-sm);border-left:3px solid var(--red);box-shadow:var(--shadow-lg);font-size:13px;font-weight:600;opacity:0;pointer-events:none;transition:opacity .2s,transform .2s;z-index:1000;max-width:calc(100vw - 32px)}
.toast.show{opacity:1;transform:translate(-50%,0)}
.toast.ok{border-left-color:var(--gr)}

/* === CRONOGRAMA: la ruta de un día (medición o instalación), en orden de hora === */
.cron-b{height:34px;padding:0 14px;border:1px solid var(--dk);border-radius:var(--radius-sm);background:var(--dk);color:var(--cr);font-family:inherit;font-size:13px;font-weight:700;cursor:pointer}
.cr-tabs{display:flex;gap:4px;margin:8px 0 12px;border-bottom:1px solid var(--border)}
.cr-tabs button{padding:10px 16px;border:none;border-bottom:3px solid transparent;margin-bottom:-1px;background:none;font-family:inherit;font-size:14.5px;font-weight:700;color:var(--text3);cursor:pointer}
.cr-tabs button.on{color:var(--text);border-bottom-color:var(--et)}
.cr-tabs button span{display:inline-block;min-width:22px;margin-left:4px;padding:1px 7px;border-radius:999px;background:var(--card-alt);font-size:12px;color:var(--text2);text-align:center}
.cr-tabs button.on span{background:var(--et);color:#fff}
.cr-dias{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}
.cr-dias button{padding:7px 12px;border:1px solid var(--border);border-radius:999px;background:var(--card);font-family:inherit;font-size:13px;font-weight:700;color:var(--text2);cursor:pointer}
.cr-dias button.atras{color:var(--red);border-color:var(--red)}
.cr-dias button.on{background:var(--dk);color:var(--cr);border-color:var(--dk)}
.cr-dias button.atras.on{background:var(--red);border-color:var(--red);color:#fff}
.cr-cab{display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:4px 14px;margin-top:20px;padding-bottom:8px;border-bottom:1px solid var(--border)}
.cr-cab b{font-family:'Fraunces',serif;font-size:17px;font-weight:600}
.cr-cab a{font-size:13px;font-weight:700;color:var(--text2)}
.cr-nok{font-family:'Manrope',sans-serif;font-size:13px;font-weight:700;color:var(--amb)}
.cr-nok.todo{color:var(--gr)}
.cr-f label.cr-ok{display:inline-flex;align-items:center;gap:9px;margin-top:4px;min-height:40px;font-size:13.5px;font-weight:700;letter-spacing:0;text-transform:none;color:var(--text2);cursor:pointer}
.cr-f label.cr-ok.si{color:var(--gr)}
.cr-f label.cr-ok input{margin:0;padding:0;width:22px;height:22px;flex:none;accent-color:var(--gr)}
.cr-f label.cr-ok small{font-weight:600;color:var(--text3)}
.cr-f{display:grid;grid-template-columns:28px 126px minmax(0,1fr) 156px;gap:4px 12px;align-items:start;padding:13px 0;border-bottom:1px solid var(--border-soft)}
.cr-n{width:28px;height:28px;margin-top:8px;border-radius:50%;background:var(--et);color:#fff;font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center}
.cr-n.sin{background:var(--card-alt);color:var(--text3)}
.cr-f label{display:block;font-size:10.5px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--text3)}
.cr-f label input{margin-top:3px;padding:8px 9px;font-size:15px}
.cr-d{min-width:0;padding-top:1px;font-size:13.5px;line-height:1.5;color:var(--text2);overflow-wrap:anywhere}
.cr-d b{display:block;font-size:15px;color:var(--text)}
.cr-d a{color:var(--text2);font-weight:600}
.cr-d .falta{color:var(--red);font-weight:700}
.cr-d small{font-size:12.5px;color:var(--text3)}
.cr-hechas{margin-top:14px;font-size:12.5px;color:var(--text3);line-height:1.5}
.cr-vacio{margin-top:18px;font-size:13.5px;color:var(--text2)}
@media(max-width:700px){
  .cron-b{height:42px}
  .cr-f{grid-template-columns:28px minmax(0,1fr) minmax(0,1.25fr)}
  .cr-d{grid-column:1/-1;grid-row:1}
  .cr-n{grid-row:2}
}

/* Al tocar: sin el destello gris del navegador ni la espera del doble toque. */
a,button,input,.toggle{-webkit-tap-highlight-color:transparent;touch-action:manipulation}
button:focus-visible,a:focus-visible,.toggle:focus-visible{outline:2px solid var(--gd);outline-offset:2px}
.pend-mas{display:none}

/* === PANTALLAS TÁCTILES: lo que se toca mide lo que mide un dedo === */
@media(max-width:1100px),(pointer:coarse){
  /* Desde el 17/12/2026 lo que se toca mide 44 (antes 42), como en el tablero; la computadora con mouse no cambia.
     La grilla del mes no: sus obras (38 a 40) y sus franjas (30) se tocan bien y a 44 el mes se estira. */
  .mes button{height:44px;min-width:44px}
  .ley button{padding:9px 4px;font-size:13.5px;min-height:44px}
  .ley button::before{width:18px;height:18px}
  .f-tit{padding:10px 16px;min-height:44px}
  .ev{padding:9px 8px}
  /* Auditoría de tablet (18/11/2026): el buscador y los campos de día y hora, cómodos para el dedo y sin zoom al escribir */
  .busca{height:44px;font-size:16px}
  .cron-b{height:44px}
  .blq{height:30px} /* las franjas de entrega y de medición también se tocan */
  .modal input:not([type=checkbox]){font-size:16px}
  .agenda .ev,.pend .ev{padding:12.25px 12px;font-size:13.5px;min-height:44px} /* 44 con el texto al medio */
  .pend-mas{min-height:44px}
  .modal .btns button{padding:11px 18px;font-size:14px;min-height:44px}
  .modal .lnk{padding:8px 0;display:inline-block}
  .toggle{width:54px;height:30px}
  .toggle::after{top:3px}
  .toggle::before{content:'';position:absolute;left:50%;top:50%;width:max(100%,44px);height:44px;transform:translate(-50%,-50%)} /* claro/oscuro: mide 30 de alto y se toca en 44 */
  .logout-link{width:44px;height:44px;opacity:.7}
  .logout-link svg{width:16px;height:16px}
  .h-tabs a{min-height:44px;display:flex;align-items:center}
  #bsLinea{min-height:44px;position:relative} /* quién está trabajando (lo dibuja el menú común: acá solo se le da el alto del dedo) */
  #bsLinea::after{content:'';position:absolute;top:0;bottom:0;right:-7px;width:max(100%,44px)} /* y el ancho: el círculo mide 26 o 32 y se toca en 44, sin correrse; a la derecha crece hasta 7, y el interruptor está a 8 */
}
/* === CELULAR Y TABLET PARADA: los pendientes arriba, el mes abajo === */
@media(max-width:1100px){
  .header{padding:12px max(14px,env(safe-area-inset-right)) 12px max(14px,env(safe-area-inset-left))}
  .header .h-right>span{display:none}
  .h-tabs{padding:0 8px;scrollbar-width:none}
  .h-tabs::-webkit-scrollbar{display:none}
  .h-tabs a{padding:12px 12px}
  .wrap{padding:14px max(20px,env(safe-area-inset-right)) calc(60px + env(safe-area-inset-bottom)) max(20px,env(safe-area-inset-left))}
  .plano{grid-template-columns:minmax(0,1fr)}
  .filtros{order:-2}
  .pend{order:-1;position:static;max-height:none;margin-bottom:10px}
  /* Con muchos pendientes el mes quedaba muy abajo: se muestran los primeros y un botón para ver todos. */
  .pend.corto{max-height:272px;overflow:hidden;position:relative}
  .pend-mas{display:block;width:100%;margin-top:12px;padding:12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);font-family:inherit;font-size:13.5px;font-weight:700;color:var(--text2);cursor:pointer}
  .pend.corto .pend-mas{position:absolute;left:0;right:0;bottom:0;margin:0;border:none;border-top:1px solid var(--border);border-radius:0 0 var(--radius) var(--radius);box-shadow:0 -20px 18px -8px var(--card)}
  .toast{bottom:calc(20px + env(safe-area-inset-bottom))}
}
/* Tablet parada: el mes entra en grilla; los días son más angostos. */
@media(min-width:700px) and (max-width:1100px){
  .dia{min-height:108px;padding:5px 4px 7px;--dp:4px}
  .blq{font-size:11px;padding:0 5px}
  .cal .dh{padding:8px 6px}
  .cal .ev{font-size:11.5px;padding:10px 6px;margin-top:3px} /* 36 px de alto: se toca bien con el dedo */
}
/* Celular: el mes va en lista. */
@media(max-width:699px){
  .wrap{padding:12px max(12px,env(safe-area-inset-right)) calc(60px + env(safe-area-inset-bottom)) max(12px,env(safe-area-inset-left))}
  .h-tabs a{font-size:.62rem;letter-spacing:.06em}
  .barra{gap:10px}
  .hoy{order:-1;width:100%;margin-left:0}
  .busca{width:100%;height:44px;font-size:16px}
  .mes{width:100%}
  .mes h2{flex:1;min-width:0;font-size:20px}
  .cal{display:none}
  .agenda{display:block}
}
</style>
</head>
<body>

<div class="header">
  <div style="display:flex;align-items:center;gap:12px">
    <img src="../logo/logo_isotipo.png" alt="BlackStones" style="height:36px;width:auto">
    <div><h1>BlackStones</h1><span>Calendario de obras</span></div>
  </div>
  <div class="h-right">
    <?= auth_quien_html() ?>
    <div class="toggle" onclick="toggleTheme()" title="Modo claro / oscuro"></div>
    <a href="/calculadora/logout.php" class="logout-link" title="Cerrar sesión" aria-label="Cerrar sesión">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </div>
</div>
<?= auth_nav_html('calendario') ?>
<div class="gold-line"></div>

<div class="wrap">
  <div class="barra">
    <div class="mes">
      <button type="button" id="mesAnt" aria-label="Mes anterior">‹</button>
      <h2 id="mesTxt"></h2>
      <button type="button" id="mesSig" aria-label="Mes siguiente">›</button>
      <button type="button" class="hoy-b" id="mesHoy">Hoy</button>
    </div>
    <button type="button" class="cron-b" id="cronB">Cronograma</button>
    <input type="search" class="busca" id="buscar" placeholder="Buscar por nombre o N°" autocomplete="off" enterkeyhint="search" aria-label="Buscar una obra por nombre o por número">
    <div class="hoy" id="hoyTxt"></div>
  </div>
  <div class="plano">
    <aside class="filtros" id="filtros">
      <button type="button" class="f-tit" id="fTit" aria-expanded="false">Filtros</button>
      <div class="f-cuerpo">
        <!-- El plazo puesto a mano va primero: es un solo casillero, y las listas de abajo son largas. -->
        <h4>Plazo de entrega</h4>
        <div class="ley" id="fMano"></div>
        <h4>Bloque de medición</h4>
        <div class="ley" id="fBloques"></div>
        <h4>Día de instalación</h4>
        <div class="ley et-instalar" id="fInst"></div>
        <button type="button" class="f-todo" id="fTodo" hidden>Ver todo</button>
        <h4>Referencias</h4>
        <div class="refs" id="ley"></div>
      </div>
    </aside>
    <div>
      <div class="foco-b busca-b" id="buscaB" hidden></div>
      <div class="foco-b" id="focoB" hidden></div>
      <div class="cal" id="cal"><div class="aviso" style="grid-column:1/-1">Cargando…</div></div>
      <div class="agenda" id="agenda"></div>
    </div>
    <aside class="pend" id="pend"></aside>
  </div>
</div>

<div class="modal-bg" id="modalBg">
  <div class="modal" role="dialog" aria-modal="true">
    <h3 id="mTitulo"></h3>
    <div id="mCuerpo"></div>
    <div class="btns">
      <button type="button" id="mCancelar">Cerrar</button>
      <button type="button" class="ok" id="mOk">Guardar fecha y plazo</button>
    </div>
  </div>
</div>
<div class="toast" id="toast"></div>

<script>
// === THEME TOGGLE (mismo que calc, hub y tablero) ===
function toggleTheme(){
  const html=document.documentElement;
  const isDark=html.getAttribute('data-theme')==='dark';
  html.setAttribute('data-theme',isDark?'light':'dark');
  localStorage.setItem('bs-theme',isDark?'light':'dark');
}
(function(){
  if(localStorage.getItem('bs-theme')==='dark')document.documentElement.setAttribute('data-theme','dark');
})();

// ============================================================
// Calendario de obras
// ============================================================
const API='/calculadora/api/tablero.php';
// ¿Quien mira puede entrar a Relación-Contrato? Solo para mostrarle o no el botón que lleva ahí: esta página no lee
// contratos. Si Relación-Contrato se borró entera (se puede: ver 04-operations/relacion-contrato.md), el botón no sale.
const VE_CONTRATOS=<?= auth_puede('contratos') && is_file(__DIR__ . '/relacion-contrato.php') ? 'true' : 'false' ?>;
// La seña de la ficha solo le llega a quien la puede ver: al resto no se le dice "Sin seña", porque no se sabe.
const VE_SENA=<?= auth_puede('tablero_plata') ? 'true' : 'false' ?>;

let ETAPAS=[];   // definición de etapas (viene del server)
// "Se retira" (dueño, 4/12/2026): una mesada que el cliente pasa a buscar hace el mismo camino, con otros tildes en
// Por medir y en Por instalar (ahí la fecha es el día de retiro). ETAPAS_RET trae esas etapas; defDe(c) elige la de cada ficha.
let ETAPAS_RET={},SIN_MED='Sin medición',PLAZO_RET=12; // PLAZO_RET: los días que se prometen para retirar (viene del server)
let CARDS=[];    // las obras del tablero
let HOY='';      // YYYY-MM-DD según el server
let mes='';      // mes a la vista, 'YYYY-MM'
let vIni='';     // con bloques en foco: lunes donde arranca lo que se ve, si se navegó ('' = pegado al bloque)
let vAhora='';   // lunes donde arranca lo que se está viendo ahora (lo deja dibujar)
let ocupado=false;
let arrastre=null; // {key,tipo} del evento que se está arrastrando
let ver={};      // tipos apagados en la leyenda: {vence:false}
// Ya no se apaga nada por tipo: el único filtro son los bloques de medición. Se limpia lo que
// hubiera quedado guardado de la versión anterior, para que nada siga escondido.
try{localStorage.removeItem('bs-cal-ver');}catch(e){}

const $=id=>document.getElementById(id);
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const DIAS=['dom','lun','mar','mié','jue','vie','sáb'];
const DIAS_L=['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
const MESES=['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
const PLURAL={'Medición':'Mediciones','Instalación':'Instalaciones','Retiro':'Retiros'};
function partes(iso){const p=iso.split('-').map(Number);return new Date(p[0],p[1]-1,p[2]);}
function isoDe(d){return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');}
function masDias(iso,n){const d=partes(iso);d.setDate(d.getDate()+n);return isoDe(d);}
function ddmm(iso){const p=iso.split('-');return p[2]+'/'+p[1];}
function fechaCorta(iso){return DIAS[partes(iso).getDay()]+' '+ddmm(iso);}
function fechaLarga(iso){const d=partes(iso);return DIAS_L[d.getDay()]+' '+d.getDate()+' de '+MESES[d.getMonth()];}
function nombreCorto(n){
  const t=String(n||'').trim().split(/\s+/).filter(Boolean);
  if(t.length<2||!/[a-záéíóúñ]/i.test(t[0]))return t.join(' ');
  return t[0]+' '+t[t.length-1].charAt(0).toUpperCase()+'.';
}
function toast(msg,ok){
  const t=$('toast');t.textContent=msg;t.classList.toggle('ok',!!ok);t.classList.add('show');
  clearTimeout(toast._t);toast._t=setTimeout(()=>t.classList.remove('show'),4500);
}
async function pedir(url,body){
  const opt=body?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)}:{};
  opt.credentials='same-origin';
  const r=await fetch(url,opt);
  if(r.status===401){location.href='/calculadora/login.php';throw new Error('Sesión vencida');}
  let j=null;
  try{j=await r.json();}catch(e){}
  if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo conectar con el servidor');
  return j;
}

const etapaDe=id=>ETAPAS.find(e=>e.id===id);
// La etapa PARA ESA FICHA: la común o, si la mesada se retira, la suya (igual que en el tablero).
const defDe=c=>(c.retira&&ETAPAS_RET[c.etapa])||etapaDe(c.etapa);
// ¿El medidor es "Sin medición"? (se retira y el cliente trae las medidas: quedó como medida sin que nadie fuera)
const sinMed=c=>(c.medidor||[]).length===1&&c.medidor[0]===SIN_MED;
const cardDe=key=>CARDS.find(c=>c.key===key);
// La ficha cargada a mano no tiene N° de presupuesto: se nombra sola.
// El número que se muestra: el del presupuesto; en una ficha a mano, el de su contrato si tiene.
const nroDe=c=>c.manual?(c.nro_contrato||''):c.cliente_nro;
const quien=c=>(nroDe(c)?nroDe(c)+' ':'')+(nombreCorto(c.nombre)||'Sin nombre');

// Mismas reglas que el tablero.
function cumplida(c){const e=defDe(c);return !!(e&&e.cierra&&c.checks[e.cierra]);} // ya se midió / ya se instaló o se retiró
// ¿Ya está instalada? null, o {fecha, etapa} (el día, si se sabe).
//  · En Por instalar: cuando tiene el tilde "Instalado".
//  · Pasada esa etapa (Por archivar): siempre, tenga o no el tilde. Las fichas de la carga inicial entraron
//    directo en Por archivar sin él, y una obra que está por archivarse ya fue instalada.
//  · Antes de Por instalar (aunque la hayan devuelto con el tilde puesto) y en las etapas aparte: no.
function instalada(c){
  const i=ETAPAS.findIndex(e=>e.boton==='instalado'),a=ETAPAS.findIndex(e=>e.id===c.etapa);
  if(i<0||a<i||ETAPAS[a].aparte)return null;
  if(a===i&&!c.checks.instalado)return null;
  const h=(c.hitos||[]).find(x=>x.id==='instalado'||x.txt==='Instalado'); // por su id: en una que se retira dice "Retirado y conforme"
  const fecha=(a===i&&c.boton_at)||(h&&h.fecha)||'',iso=x=>/^\d{4}-\d{2}-\d{2}/.test(String(x||''))?String(x).slice(0,10):'';
  // "dia": el día en que se instaló es el de su turno (dueño, 19/11/2026). En Por instalar el turno sigue en la
  // ficha; después, queda guardado en el pase de etapa. Sin turno cargado, vale el día en que se marcó "Instalado".
  const t=a===i?{fecha:c.fecha,hora:c.hora}:(((c.historia||[]).find(x=>x.id===ETAPAS[i].id)||{}).turno||{});
  return {fecha:fecha,etapa:ETAPAS[i].id,dia:iso(t.fecha)||iso(fecha),hora:iso(t.fecha)?(t.hora||''):''};
}
// Ya entregada: instalada (aunque siga en Por instalar esperando la aprobación) o en Por archivar.
// Una obra entregada no vence más: sale de los "Vence", de la franja de entrega y de "Plazo vencido" (dueño, 19/11/2026).
const entregada=c=>c.etapa==='archivar'||!!instalada(c);
function atrasada(c){const e=defDe(c);return !!(e&&e.fecha&&c.fecha&&c.fecha<HOY&&!cumplida(c));}
function estadoPlazo(c){ // '' | 'cerca' (vence hoy o en los próximos 6 días) | 'vencida'
  if(!c.limite||entregada(c))return '';
  return c.limite<HOY?'vencida':(c.limite<=masDias(HOY,6)?'cerca':'');
}
// Entrega estimada de una obra que todavía no se midió: si se mide el día agendado, el plazo
// vencería ese día + 20 corridos. No es un compromiso todavía (por eso va "fantasma"): se
// vuelve vencimiento real cuando se marca Medido. Si ya tiene plazo (real o puesto a mano), no aplica.
function previsto(c){
  const e=defDe(c);
  return (!c.limite&&e&&e.boton==='medido'&&c.fecha&&!cumplida(c))?masDias(c.fecha,c.plazo_dias):'';
}
// Instalaciones que se pisan: mismo día, un instalador en común y menos de 2 horas entre una y otra.
const CHOQUE_MIN=120;
let CHOQUES={};
function minutos(h){const m=/^(\d\d):(\d\d)$/.exec(h||'');return m?m[1]*60+(+m[2]):null;}
function calcularChoques(){
  CHOQUES={};
  const l=CARDS.filter(c=>defDe(c).exige_fecha&&c.fecha&&c.fecha>=HOY&&c.hora&&c.equipo.length); // la que se retira no lleva instaladores
  const anotar=(a,b,q)=>{(CHOQUES[a.key]=CHOQUES[a.key]||[]).push(q.join(', ')+(q.length>1?' también instalan ':' también instala ')+b.hora+' hs · '+quien(b));};
  for(let i=0;i<l.length;i++)for(let j=i+1;j<l.length;j++){
    const a=l[i],b=l[j];
    if(a.fecha!==b.fecha||Math.abs(minutos(a.hora)-minutos(b.hora))>=CHOQUE_MIN)continue;
    const q=a.equipo.filter(x=>b.equipo.indexOf(x)>=0);
    if(q.length){anotar(a,b,q);anotar(b,a,q);}
  }
}
// Lo que hay que mirar en un turno: está atrasado, le falta la hora, quedó después del plazo, o se pisa con otro.
// ¿La fecha de esa ficha es una entrega? El turno de instalación, o el día de retiro de una que se retira.
const esEntrega=(c,e)=>!!(e&&(e.exige_fecha||(c.retira&&e.boton==='instalado')));
function avisosDe(c){
  const e=defDe(c),out=[];
  if(!e.fecha||!c.fecha||cumplida(c))return out;
  if(atrasada(c))out.push('Atrasada: era el '+fechaCorta(c.fecha));
  if(e.exige_fecha&&e.pide_hora&&!c.hora)out.push('Falta la hora');
  if(esEntrega(c,e)&&c.limite&&c.fecha>c.limite)out.push('Queda después del plazo (vence el '+fechaCorta(c.limite)+')');
  (CHOQUES[c.key]||[]).forEach(t=>out.push(t));
  return out;
}

async function cargar(){
  try{
    const j=await pedir(API);
    if(arrastre)return;
    ETAPAS=j.etapas;CARDS=j.cards;HOY=j.hoy;
    ETAPAS_RET={};(j.etapas_retira||[]).forEach(e=>{ETAPAS_RET[e.id]=e;});SIN_MED=j.sin_medicion||SIN_MED;PLAZO_RET=j.plazo_retira||PLAZO_RET;
    if(j.ventana)VENTANA=+j.ventana;
    MEDIR=(ETAPAS.find(e=>e.boton==='medido')||{}).id||'';
    if(!mes)mes=HOY.slice(0,7);
    dibujar();
  }catch(e){
    if(!CARDS.length)$('cal').innerHTML='<div class="aviso" style="grid-column:1/-1">'+esc(e.message)+'</div>';
    else toast(e.message);
  }
}

// ---------- Bloques de medición ----------
// Las mediciones se hacen en tandas. Todas las obras medidas un mismo día forman un bloque, sean
// ocho o una sola (no depende de qué día de la semana sea). A cada bloque le toca una ventana de
// entrega: del día VENTANA (15) al día del plazo (20) desde la medición. El último día vence.
// Las obras siguen teniendo su cartelito "Vence" el día 20: la franja da la idea de la semana.
let VENTANA=15;
let MEDIR=''; // id de la etapa donde se mide ("medir")
// Foco por bloque: los días de medición marcados en el panel de filtros. Vacío = se ve todo.
// No se guarda entre visitas: es para seguir un bloque en el momento, no para dejarlo escondido.
const selB=new Set();
// A qué bloque pertenece una obra: el día en que se midió o, si falta medir, el día agendado.
const bloqueDe=c=>c.medido_at||(c.etapa===MEDIR&&c.fecha&&!cumplida(c)?c.fecha:'');
// Con TODOS los bloques marcados se ve todo, también las obras que todavía no tienen fecha de medición.
let todosMarcados=false;
// Buscador: las palabras que se escribieron, sin acentos ni mayúsculas. Vacío = se ve todo.
let buscado=[];
const llano=s=>String(s==null?'':s).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
function coincide(c){
  if(!buscado.length)return true;
  // el nombre y el N° que se muestra (nunca el código interno de una ficha a mano). El teléfono no: un N° corto
  // aparecería adentro de cualquier teléfono.
  if(!c._txt)c._txt=llano([c.nombre,c.manual?(c.nro_contrato||''):c.cliente_nro+'-'+c.sub].join(' '));
  return buscado.every(w=>c._txt.indexOf(w)>=0);
}
// También se filtra por día de instalación (dueño, 19/11/2026): las obras que se instalan, o se instalaron, ese día.
// Con días de medición y de instalación marcados a la vez, se ven las de unos y las de otros.
const selI=new Set();
const instDe=c=>{
  const i=instalada(c),e=etapaDe(c.etapa);
  if(i)return i.dia;                                               // ya instalada: el día de su turno
  return e&&e.boton==='instalado'&&c.fecha?c.fecha:'';             // por instalar: el día agendado
};
// Y por plazo de entrega puesto a mano (dueño, 15/12/2026: "lo único que vale la pena es un casillero plazos de
// entregas"; "solo el de plazo entrega seteado"): las obras con el plazo puesto a mano, desde el tablero, el
// calendario o el contrato, que todavía no se entregaron. Su "Vence" se ve igual que el de los 20 días; marcado
// el casillero, quedan solo ellas. Con otros filtros marcados a la vez, se ven las de unos y las de otros.
let soloPlazo=false;
const plazoPuesto=c=>!!(c.plazo_manual&&c.limite&&!entregada(c));
const hayFoco=()=>selB.size>0||selI.size>0||soloPlazo;
const enFoco=c=>coincide(c)&&(!hayFoco()||selB.has(bloqueDe(c))||(todosMarcados&&!bloqueDe(c))||(selI.size>0&&selI.has(instDe(c)))||(soloPlazo&&plazoPuesto(c)));
const diaMes=iso=>(+iso.slice(8,10))+'-'+MESES[+iso.slice(5,7)-1].slice(0,3);
function bloques(todos){
  const m={};
  CARDS.forEach(c=>{
    if(!todos&&!enFoco(c))return;
    if(entregada(c)||c.plazo_manual)return; // ya instalada, o con un plazo propio puesto a mano
    // medida: cuenta el día en que se midió; todavía no: el día agendado (bloque estimado)
    const dia=c.medido_at||(previsto(c)?c.fecha:'');
    if(!dia)return;
    const b=m[dia]=m[dia]||{dia:dia,obras:[],est:true,dias:c.plazo_dias};
    b.obras.push(c);
    if(c.medido_at)b.est=false;
  });
  const l=Object.keys(m).sort().map(k=>{
    const b=m[k];
    b.desde=masDias(b.dia,Math.min(VENTANA,b.dias));
    b.hasta=masDias(b.dia,b.dias);
    b.estado=b.hasta<HOY?'vencida':(b.desde<=HOY?'cerca':'');
    const n=b.obras.length;
    // "Entrega": así se distingue del bloque de MEDICIÓN, que va marcado en azul en el día en que se mide.
    b.de='medidas el '+diaMes(b.dia)+' · '+(n===1?(nombreCorto(b.obras[0].nombre)||(b.obras[0].manual?'Sin nombre':b.obras[0].cliente_nro)):n+' obras');
    b.txt=(b.est?'Entrega estimada · ':'Entrega · ')+b.de;
    b.tit=(b.est?'Entrega estimada':'Entrega')+' del bloque medido el '+fechaCorta(b.dia)+' · '+n+(n===1?' obra':' obras')+' · del '+fechaCorta(b.desde)+' al '+fechaCorta(b.hasta)+' (vence)';
    return b;
  });
  // Carriles: dos bloques cuyas ventanas se pisan van uno debajo del otro, siempre en el mismo renglón.
  const fin=[];
  l.forEach(b=>{let i=0;while(fin[i]&&fin[i]>=b.desde)i++;fin[i]=b.hasta;b.carril=i;});
  return l;
}
// Las franjas de un día de la grilla. col: 0 = lunes … 6 = domingo.
function franjas(iso,L,col){
  const hoy=L.filter(b=>b.desde<=iso&&iso<=b.hasta);
  if(!hoy.length)return '';
  const max=Math.max.apply(null,hoy.map(b=>b.carril));
  let h='';
  for(let i=0;i<=max;i++){
    const b=hoy.find(x=>x.carril===i);
    if(!b){h+='<div class="blq hueco"></div>';continue;}
    const ini=iso===b.desde,fin=iso===b.hasta,rot=ini||col===0; // el rótulo va al empezar y al arrancar cada semana
    h+='<div class="blq'+(ini?' ini':'')+(fin?' fin':'')+(rot?' rot':'')+(col===6?' ult':'')+(b.est?' est':'')+(b.estado?' '+b.estado:'')+'" role="button" tabindex="0" data-bloque="'+b.dia+'" aria-label="'+esc(b.tit)+'">'
      +(rot?'<span>'+esc(col===6?(b.est?'Estimada · ':'Entrega · ')+diaMes(b.dia):b.txt)+'</span>':'')+(fin?'<i>'+(b.estado==='vencida'?'Venció':'Vence')+'</i>':'')+'</div>';
  }
  return h;
}
// Bloque de MEDICIÓN: las obras que se miden (o se midieron) un mismo día. No es la entrega:
// es el día de la tanda, y va en el color de Por medir.
function obrasMedicion(dia){
  return CARDS.filter(c=>bloqueDe(c)===dia);
}
function tiraMedicion(iso,largo){
  const l=obrasMedicion(iso).filter(enFoco); // con un filtro puesto, solo las obras que el filtro deja ver
  if(!l.length||!MEDIR)return '';
  const n=l.length,h=l.filter(c=>c.medido_at).length;
  const estado=h===n?(n===1?'hecha':'hechas'):(h?h+' de '+n+' hechas':'');
  const sc=l.filter(faltaConfirmar).length;
  const t='Bloque de medición del '+fechaCorta(iso)+' · '+n+(n===1?' obra':' obras')+(h===n?' · todas medidas':(h?' · '+h+' medidas':' · sin medir todavía'))+(sc?' · '+sc+' sin confirmar':'');
  if(largo)return '<button type="button" class="ev blq-ag med et-'+esc(MEDIR)+'" data-bloque="'+iso+'" data-origen="med">Bloque de medición · '+n+(n===1?' obra':' obras')+(estado?' <span>· '+estado+'</span>':'')+'</button>';
  return '<div class="blq med ini fin et-'+esc(MEDIR)+(h===n?' ok':'')+'" role="button" tabindex="0" data-bloque="'+iso+'" data-origen="med" aria-label="'+esc(t)+'"><span>'+(h===n?'<s>✓ </s>':'')+'Medición · '+n+'<u>'+(n===1?' obra':' obras')+'</u></span>'+(h===n?'<i>✓</i>':'')+'</div>';
}
// La ventana del bloque: se abre desde el bloque de medición (azul) o desde su entrega (franja).
// Dice las dos cosas por separado, y lista las obras para abrir cada ficha.
function abrirBloque(dia,origen){
  const obras=obrasMedicion(dia),b=bloques().find(x=>x.dia===dia);
  if(!obras.length&&!b)return;
  const lista=obras.length?obras:b.obras,n=lista.length,hechas=lista.filter(c=>c.medido_at).length,orden=ETAPAS.map(e=>e.id);
  let h='<p class="sub estado">Medición: '+esc(fechaCorta(dia))+' · '+n+(n===1?' obra':' obras')+(hechas===n?' · todas medidas':(hechas?' · '+hechas+' medidas, '+(n-hechas)+' sin medir':' · todavía sin medir'))+'</p>';
  if(b){
    const m=b.obras.length;
    h+='<p class="sub estado">'+(b.est?'Entrega estimada':'Entrega')+': del '+esc(fechaCorta(b.desde))+' al '+esc(fechaCorta(b.hasta))+'</p>'
      +'<p class="sub">'+(b.estado==='vencida'?'El plazo venció el '+esc(fechaCorta(b.hasta))+' y '+(m===1?'queda 1 obra':'quedan '+m+' obras')+' sin entregar.'
        :'La entrega va del día '+Math.min(VENTANA,b.dias)+' al '+b.dias+' desde la medición; el '+esc(fechaCorta(b.hasta))+' vence.'+(b.est?' Es estimada hasta que se marquen medidas.':''))+'</p>';
  }else h+='<p class="sub">Sin franja de entrega: estas obras tienen el plazo puesto a mano o ya están instaladas.</p>';
  h+='<div class="lista">';
  lista.slice().sort((x,z)=>(orden.indexOf(x.etapa)-orden.indexOf(z.etapa))||(x.key<z.key?-1:1)).forEach(c=>{
    h+='<button type="button" class="ev et-'+esc(c.etapa)+'" data-key="'+esc(c.key)+'" data-tipo="'+(origen==='med'?'medida':'vence')+'">'+(nroDe(c)?'<b>'+esc(nroDe(c))+'</b> ':'')+esc(nombreCorto(c.nombre)||'Sin nombre')
      +' <span>· '+esc(etapaDe(c.etapa).titulo)+(c.medido_at?'':' · todavía sin medir')+(c.plazo_manual?' · plazo propio':'')+'</span></button>';
  });
  h+='</div>';
  $('mTitulo').textContent=(origen==='med'?'Bloque de medición del ':'Entrega del bloque medido el ')+fechaCorta(dia);
  $('mCuerpo').innerHTML=h;
  document.querySelector('.modal').classList.add('angosta');
  $('mOk').hidden=true;
  modalOk=null;
  $('modalBg').classList.add('show');
}

// ---------- Cronograma (dueño, 18/11/2026) ----------
// La ruta de un día, en dos pestañas: Medición (las obras de Por medir) e Instalación (las de Por instalar).
// Van en orden de hora, con nombre y apellido, dirección, teléfono y color. Acá mismo se les cambia la hora
// o el día. No inventa nada: escribe el turno de la ficha en su etapa (la misma acción "fecha" de siempre),
// así que repercute en el tablero, en este calendario y en Relación-Contrato, que lo leen del tablero.
let crAbierto=false,crTipo='med',crOcupado=false;
const crDia={med:null,inst:null}; // por pestaña: 'AAAA-MM-DD', '' = las que no tienen día, null = elegir solo
const CR={
  med:{txt:'Medición',una:'medición',varias:'mediciones',sin:'Sin fecha',sinTit:'Sin fecha de medición',aviso:'medición'},
  inst:{txt:'Instalación',una:'instalación',varias:'instalaciones',sin:'Sin turno',sinTit:'Sin turno de instalación',aviso:'instalación'}
};
const crEtapa=t=>t==='med'?MEDIR:((ETAPAS.find(e=>e.boton==='instalado')||{}).id||'');
const crPend=t=>{const id=crEtapa(t);return id?CARDS.filter(c=>c.etapa===id&&!cumplida(c)):[];};
const crOrden=(a,b)=>{if(a.hora!==b.hora){if(!a.hora)return 1;if(!b.hora)return -1;return a.hora<b.hora?-1:1;}return a.key<b.key?-1:1;};
function waLink(cel){
  let n=String(cel||'').replace(/\D/g,'');
  if(n.length<8)return '';
  if(n.indexOf('54')!==0)n='549'+n.replace(/^0/,'');
  return 'https://wa.me/'+n;
}
function abrirCronograma(tipo,dia){
  crAbierto=true;crTipo=tipo==='inst'?'inst':'med';crDia.med=crDia.inst=null;
  if(dia)crDia[crTipo]=dia==='sin'?'':dia; // se llega desde un recordatorio de Control: directo a la ruta de ese día (o a las que no tienen día)
  $('mTitulo').textContent='Cronograma';
  document.querySelector('.modal').classList.remove('angosta');
  $('mOk').hidden=true;modalOk=null;
  crDibujar();
  $('modalBg').classList.add('show');
  cargar().then(crDibujar); // se abre con los datos al día, no con los de la última actualización
}
function crDibujar(){
  if(!crAbierto)return;
  calcularChoques();
  const T=CR[crTipo],et=crEtapa(crTipo),pend=crPend(crTipo),porDia={};
  pend.forEach(c=>{(porDia[c.fecha||'']=porDia[c.fecha||'']||[]).push(c);});
  const dias=Object.keys(porDia).filter(Boolean).sort();
  // Arranca en hoy; si hoy no hay nada, en el próximo día que tenga; si no, en lo que haya.
  let dia=crDia[crTipo];
  if(dia===null||!porDia[dia])dia=dias.find(x=>x>=HOY)||dias[dias.length-1]||(porDia['']?'':null);
  crDia[crTipo]=dia;
  let h='<div class="cr-tabs" role="tablist">'+['med','inst'].map(t=>'<button type="button" role="tab" aria-selected="'+(t===crTipo)+'" data-crtipo="'+t+'" class="et-'+esc(crEtapa(t))+(t===crTipo?' on':'')+'">'+CR[t].txt+' <span>'+crPend(t).length+'</span></button>').join('')+'</div>'
    +'<p class="sub">Elegí el día para ver su ruta. Cambiar la hora o el día acá cambia el turno de '+T.aviso+' de la ficha.</p>';
  if(dia===null){
    $('mCuerpo').innerHTML=h+'<p class="cr-vacio">'+(crTipo==='med'?'No hay obras por medir.':'No hay obras por instalar.')+'</p>';return;
  }
  h+='<div class="cr-dias">'+dias.map(x=>'<button type="button" data-crdia="'+x+'" class="'+(x===dia?'on ':'')+(x<HOY?'atras':'')+'">'+esc(x===HOY?'Hoy '+ddmm(x):fechaCorta(x))+' · '+porDia[x].length+'</button>').join('')
    +(porDia['']?'<button type="button" data-crdia="" class="'+(dia===''?'on':'')+'">'+T.sin+' · '+porDia[''].length+'</button>':'')+'</div>';
  const l=porDia[dia].slice().sort(crOrden),n=l.length;
  // "Turno confirmado" (dueño, 18/11/2026): el tilde de la ficha, a mano en la ruta para ir marcando a medida que confirman.
  // Cada ficha tiene su propio tilde de confirmación: la que se retira no lo tiene en Por medir, así que no entra
  // en la cuenta; en Por instalar se confirma el día en que pasa a retirar.
  const lc=l.filter(c=>defDe(c).confirma),nc=lc.length,nOk=lc.filter(c=>c.checks[defDe(c).confirma]).length;
  // La ruta del mapa: a la que retira no se va.
  const ruta=l.filter(c=>!(crTipo==='inst'&&c.retira)).map(c=>String(c.direccion||'').trim()).filter(Boolean);
  // En la pestaña de instalación, los retiros se cuentan aparte: "2 instalaciones y 1 retiro".
  const nr=crTipo==='inst'?l.filter(c=>c.retira).length:0,ni=n-nr;
  const cuantas=[ni||!nr?ni+' '+(ni===1?T.una:T.varias):'',nr?nr+' '+(nr===1?'retiro':'retiros'):''].filter(Boolean).join(' y ');
  h+='<div class="cr-cab"><b>'+(dia?esc(fechaLarga(dia))+(dia<HOY?' · atrasadas':''):T.sinTit)+' · '+cuantas+(nc&&dia?' · <span class="cr-nok'+(nOk===nc?' todo':'')+'">'+nOk+' de '+nc+' confirmad'+(nc===1?'a':'as')+'</span>':'')+'</b>'
    +(dia&&ruta.length?'<a href="https://www.google.com/maps/dir/'+ruta.map(encodeURIComponent).join('/')+'" target="_blank" rel="noopener">Ver la ruta en el mapa →</a>':'')+'</div>';
  l.forEach((c,i)=>{
    const wa=waLink(c.celular),dir=String(c.direccion||'').trim(),id=esc(c.key);
    // Instalación: quién va, cuándo vence y lo que hay que mirar (falta la hora, queda después del plazo, se pisa con otra).
    let extra='';
    const ec=defDe(c),cf=ec.confirma||'',rotConf=((ec.checks||[]).find(k=>k.id===cf)||{}).label||'Turno confirmado',puedeConf=dia&&(c.hora||!ec.exige_fecha);
    const retiro=crTipo==='inst'&&c.retira; // no es una parada de la ruta: el cliente pasa a buscarla
    if(crTipo==='inst'){
      const venc=c.limite&&c.limite<HOY;
      // la que se retira no lleva instaladores: de ese renglón le queda solo el plazo
      extra='<br>'+[retiro?'':(c.equipo.length?'Instalan: '+esc(c.equipo.join(', ')):'Sin instaladores asignados'),c.limite&&!entregada(c)?'<span'+(venc?' class="falta"':'')+'>'+(venc?'Plazo vencido el ':'Vence el ')+esc(fechaCorta(c.limite))+'</span>':''].filter(Boolean).join(' · ');
      if(extra==='<br>')extra='';
      const av=dia?avisosDe(c).filter(x=>x.indexOf('Atrasada')!==0):[];
      if(av.length)extra+='<br><span class="falta">'+av.map(esc).join(' · ')+'</span>';
    }
    h+='<div class="cr-f et-'+esc(et)+'">'
      +'<div class="cr-n'+(c.hora||!dia?'':' sin')+'">'+(dia?i+1:'·')+'</div>'
      +'<label>Hora<input type="time" step="900" data-crhora="'+id+'" value="'+esc(c.hora)+'"'+(dia?'':' disabled title="Primero ponele el día"')+'></label>'
      +'<div class="cr-d"><b>'+esc(c.nombre||'Sin nombre')+(nroDe(c)?' <small>· '+esc(nroDe(c))+'</small>':'')+'</b>'
        // Si se retira, la dirección no hace falta (dueño, 4/12/2026): si no la tiene, no figura como que falta.
        +(retiro?'Pasa a retirar':(dir?'<a href="https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(dir)+'" target="_blank" rel="noopener">'+esc(dir)+'</a>':(c.retira?'Se retira':'<span class="falta">Falta la dirección</span>'))+(c.zona?' · '+esc(c.zona):''))+'<br>'
        +(c.celular?(wa?'<a href="'+esc(wa)+'" target="_blank" rel="noopener">'+esc(c.celular)+'</a>':esc(c.celular)):'<span class="falta">Falta el teléfono</span>')
        +' · '+(c.material?esc(c.material):'Sin color')+extra
        +(cf?'<br><label class="cr-ok'+(c.checks[cf]?' si':'')+'"><input type="checkbox" data-crok="'+id+'"'+(c.checks[cf]?' checked':'')+(puedeConf?'':' disabled')+'> '+esc(rotConf)+(puedeConf?'':' <small>(primero '+(dia?'la hora':'el día')+')</small>')+'</label>':'')+'</div>'
      +'<label>Día<input type="date" data-crfecha="'+id+'" value="'+esc(c.fecha)+'"></label></div>';
  });
  const hechas=dia&&crTipo==='med'?CARDS.filter(c=>c.medido_at===dia&&!sinMed(c)):[]; // a la "Sin medición" no fue nadie
  if(hechas.length)h+='<p class="cr-hechas">Ya medidas ese día: '+hechas.map(c=>esc(nombreCorto(c.nombre)||'Sin nombre')).join(', ')+'.</p>';
  $('mCuerpo').innerHTML=h;
}
// (barrido del 18/11/2026) Antes de guardar se vuelve a leer el tablero: el cronograma puede llevar un
// rato abierto. Así no se pisa la hora que otro puso recién, ni se le escribe el turno de medición a una
// obra que ya pasó a Por cortar (el servidor también lo rechaza: "en_etapa").
async function crGuardar(key,esHora,valor){
  if(crOcupado)return;
  crOcupado=true;
  const t=crTipo;
  try{
    await cargar();
    const c=cardDe(key);
    if(!c||c.etapa!==crEtapa(t)||cumplida(c))throw new Error((c?quien(c)+' ya':'Esa obra ya')+' no está para '+(t==='med'?'medir':'instalar')+': no se cambió nada.');
    const dia=esHora?c.fecha:valor,hora=esHora?valor:c.hora;
    if(dia!==c.fecha||hora!==c.hora){
      const vacia=dia!==c.fecha&&crPend(t).filter(x=>x.fecha===c.fecha).length===1; // era la única de ese día
      await pedir(API,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'fecha',fecha:dia,hora:dia?hora:'',en_etapa:crEtapa(t)});
      c.fecha=dia;c.hora=dia?hora:'';
      // el turno cambió: el servidor le sacó "Turno confirmado" (lo confirmado era el turno anterior)
      const eC=defDe(c),estaba=!!(eC.confirma&&c.checks[eC.confirma]);
      if(estaba)delete c.checks[eC.confirma];
      if(vacia)crDia[t]=dia; // el día quedó sin obras: se sigue a la que se movió
      // la hora solo es obligatoria en el turno de instalación; el retiro y la medición van con el día
      const pideHora=!!eC.exige_fecha,ret=t==='inst'&&c.retira;
      toast(quien(c)+': '+(dia?(ret?'retiro':CR[t].aviso)+' el '+fechaCorta(dia)+(c.hora?' · '+c.hora+' hs':(pideHora?', falta la hora':', sin hora')):(ret?'sin día de retiro':CR[t].sinTit.toLowerCase()))+(estaba?'. Hay que volver a confirmar '+(ret?'el día':'el turno'):''),!!(dia&&(c.hora||!pideHora))&&!estaba);
    }
  }catch(e){toast(e.message);}
  crOcupado=false;
  crDibujar();
}
// Tildar o destildar "Turno confirmado" desde la ruta: es el mismo tilde de la ficha.
async function crConfirmar(key,valor){
  if(crOcupado){crDibujar();return;}
  crOcupado=true;
  const t=crTipo;
  try{
    const c=cardDe(key),e=c?defDe(c):{};
    if(!c||!e.confirma)throw new Error('Esa obra ya no está en esta ruta.');
    await pedir(API,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'check',clave:e.confirma,valor:valor});
    toast(quien(c)+': '+(t==='inst'&&c.retira?(valor?'día de retiro confirmado':'día de retiro sin confirmar'):(valor?'turno confirmado':'turno sin confirmar')),valor);
    await cargar();
  }catch(e){toast(e.message);await cargar();}
  crOcupado=false;
  crDibujar();
}
// Escribiendo la hora o el día con el teclado, cada tecla es un valor "completo" (08:00 → 00:00 → 09:00…).
// No se guarda en cada una: se espera a que la persona termine (un momento sin tocar, Enter, o salir del campo).
let crT=null,crEsp=null;
function crFlush(){
  clearTimeout(crT);
  if(!crEsp)return;
  if(crOcupado){crT=setTimeout(crFlush,300);return;}
  const p=crEsp;crEsp=null;
  crGuardar(p.key,p.esHora,p.valor);
}
function crAnotar(el){
  const esHora=el.dataset.crhora!==undefined;
  if(!esHora&&el.dataset.crfecha===undefined)return false;
  crEsp={key:esHora?el.dataset.crhora:el.dataset.crfecha,esHora:esHora,valor:esHora?el.value.slice(0,5):el.value};
  clearTimeout(crT);crT=setTimeout(crFlush,900);
  return true;
}
$('cronB').addEventListener('click',()=>abrirCronograma());
$('mCuerpo').addEventListener('click',ev=>{
  const t=ev.target.closest('[data-crtipo]');
  if(t){crTipo=t.dataset.crtipo;crDibujar();return;}
  const b=ev.target.closest('[data-crdia]');
  if(b){crDia[crTipo]=b.dataset.crdia;crDibujar();}
});
$('mCuerpo').addEventListener('change',ev=>{
  const t=ev.target;
  if(t.dataset&&t.dataset.crok!==undefined){crConfirmar(t.dataset.crok,t.checked);return;}
  crAnotar(t);
});
$('mCuerpo').addEventListener('focusout',ev=>{const t=ev.target;if(crEsp&&t.dataset&&(t.dataset.crhora!==undefined||t.dataset.crfecha!==undefined))crFlush();});
$('mCuerpo').addEventListener('keydown',ev=>{const t=ev.target;if(ev.key==='Enter'&&t.dataset&&(t.dataset.crhora!==undefined||t.dataset.crfecha!==undefined)){ev.preventDefault();if(crEsp)crFlush();}});

// Todos los eventos, por día: {iso:[{tipo,c}]}. tipo = id de etapa (turno) o 'vence' (plazo).
function armar(){
  const dias={};
  const sumar=(d,ev)=>{(dias[d]=dias[d]||[]).push(ev);};
  CARDS.forEach(c=>{
    const e=etapaDe(c.etapa);
    if(!e||!enFoco(c))return;
    if(e.fecha&&c.fecha&&!cumplida(c)&&ver[c.etapa]!==false)sumar(c.fecha,{tipo:c.etapa,c:c});
    // La medición ya hecha queda marcada en su día, esté la obra en la etapa que esté: es el día
    // que le da nombre a su bloque y desde el que corre el plazo.
    if(c.medido_at&&MEDIR&&ver[MEDIR]!==false)sumar(c.medido_at,{tipo:'medida',c:c});
    // La instalación ya hecha queda marcada en el día de su turno (dueño, 19/11/2026), como la medición en el suyo.
    const ins=instalada(c);
    if(ins&&ins.dia&&ver[ins.etapa]!==false)sumar(ins.dia,{tipo:'instalada',c:c,hora:ins.hora});
    if(c.limite&&!entregada(c)&&ver.vence!==false)sumar(c.limite,{tipo:'vence',c:c});
    if(previsto(c)&&ver.vence!==false)sumar(previsto(c),{tipo:'vence',c:c,prev:true});
  });
  Object.keys(dias).forEach(d=>dias[d].sort((a,b)=>{
    if((a.tipo==='vence')!==(b.tipo==='vence'))return a.tipo==='vence'?1:-1; // los turnos arriba, los vencimientos abajo
    const hd=x=>x.tipo==='vence'?'':(x.tipo==='instalada'?(x.hora||''):x.c.hora),ha=hd(a),hb=hd(b);
    if(ha!==hb){if(!ha)return 1;if(!hb)return -1;return ha<hb?-1:1;}
    return a.c.key<b.c.key?-1:1;
  }));
  return dias;
}

// El turno está puesto y el cliente todavía no lo confirmó (dueño, 19/11/2026): en el calendario lleva un "?" ámbar,
// igual que "Falta confirmar" en la ficha del tablero. Solo la excepción: el confirmado no lleva nada. No se pide
// con el turno ya pasado, ni cuando en Por instalar falta la hora (ahí ya avisa el "!").
function faltaConfirmar(c){
  const e=defDe(c); // la que se retira no tiene turno que confirmar en Por medir; en Por instalar, su día de retiro
  if(!e||!e.confirma||!c.fecha||cumplida(c)||atrasada(c)||c.checks[e.confirma])return false;
  return !(e.exige_fecha&&e.pide_hora&&!c.hora);
}
// largo=true: dice también qué es ("Medición · …"). En la grilla alcanza con el color.
function chip(ev,largo){
  const c=ev.c;
  const nom=(nroDe(c)?'<b>'+esc(nroDe(c))+'</b> ':'')+esc(nombreCorto(c.nombre)||'Sin nombre');
  if(ev.prev&&previsto(c)<HOY){
    // La entrega estimada ya pasó: los días corrieron igual desde la medición agendada, esté o no
    // tildado "Medido". Se muestra como vencida, igual que las demás.
    const t='Venció el '+fechaCorta(previsto(c))+': la medición estaba agendada para el '+fechaCorta(c.fecha)+' ('+c.plazo_dias+' días corridos). Todavía no figura como medida.';
    return '<button type="button" class="ev vence vencida" draggable="true" data-key="'+esc(c.key)+'" data-tipo="vence" aria-label="'+esc(t)+'">Venció · '+nom+(largo?' <span>· '+esc(etapaDe(c.etapa).titulo)+' · sin marcar medida</span>':'')+'</button>';
  }
  if(ev.prev){
    const t='Si se mide el '+fechaCorta(c.fecha)+', el plazo vence el '+fechaCorta(previsto(c))+' ('+c.plazo_dias+' días corridos)';
    return '<button type="button" class="ev vence prev" draggable="true" data-key="'+esc(c.key)+'" data-tipo="vence" aria-label="'+esc(t)+'">Entrega estimada · '+nom+(largo?' <span>· todavía sin medir</span>':'')+'</button>';
  }
  if(ev.tipo==='medida'){
    // Dos tildes en el mismo renglón (dueño, 18/11/2026): adelante, el de la medición; después del nombre, el de la
    // instalación, en el color que tiene Por instalar en el tablero. Así los N° y los nombres quedan alineados.
    const inst=instalada(c),ti=inst?(c.retira?'Retirada':'Instalada')+(inst.dia||inst.fecha?' el '+fechaCorta(inst.dia||inst.fecha):''):'';
    // "Sin medición": nadie fue a medir; ese día quedó como medida y desde ahí corre su plazo normal.
    const mh=sinMed(c)?'Sin medición':'Medición hecha';
    const t=(sinMed(c)?'Sin medición: quedó como medida el ':'Medición hecha el ')+fechaCorta(c.medido_at)+(inst?' · '+ti:'')+' · ahora en '+etapaDe(c.etapa).titulo;
    return '<button type="button" class="ev hecha et-'+esc(MEDIR)+'" data-key="'+esc(c.key)+'" data-tipo="medida" aria-label="'+esc(t)+'"><em class="ok">✓</em>'+(largo?mh+' · '+(inst?esc(ti)+' · ':''):'')+nom+(inst?'<em class="ok inst et-'+esc(inst.etapa)+'">✓</em>':'')+(largo?' <span>· '+esc(etapaDe(c.etapa).titulo)+'</span>':'')+'</button>';
  }
  if(ev.tipo==='instalada'){
    const inst=instalada(c)||{};
    const ih=c.retira?'Retirada':'Instalada';
    const t=ih+' el '+fechaCorta(inst.dia)+(inst.hora?' · turno de las '+inst.hora+' hs':'')+' · ahora en '+etapaDe(c.etapa).titulo;
    return '<button type="button" class="ev hecha et-'+esc(inst.etapa)+'" data-key="'+esc(c.key)+'" data-tipo="instalada" aria-label="'+esc(t)+'"><em class="ok inst pri">✓</em>'+(largo?ih+' · ':'')+nom+(largo?' <span>· '+esc(etapaDe(c.etapa).titulo)+'</span>':'')+'</button>';
  }
  if(ev.tipo==='vence'){
    const p=estadoPlazo(c);
    const t='Plazo de entrega: '+fechaCorta(c.limite)+(c.plazo_manual&&!c.retira?' (modificado)':'')+' · '+etapaDe(c.etapa).titulo; // en la que se retira el plazo siempre se pone a mano
    return '<button type="button" class="ev vence'+(p?' '+p:'')+'" draggable="true" data-key="'+esc(c.key)+'" data-tipo="vence" aria-label="'+esc(t)+'">'+(p==='vencida'?'Venció':'Vence')+' · '+nom+(largo?' <span>· '+esc(etapaDe(c.etapa).titulo)+'</span>':'')+'</button>';
  }
  const e=defDe(c),av=avisosDe(c),fc=faltaConfirmar(c);
  const t=e.fecha+(c.fecha?' '+fechaCorta(c.fecha):'')+(c.hora?' '+c.hora+' hs':'')+(av.length?' · '+av.join(' · '):'')+(fc?' · Falta confirmar '+(e.fecha==='Retiro'?'el día de retiro':'el turno')+' con el cliente':'');
  return '<button type="button" class="ev et-'+esc(c.etapa)+(atrasada(c)?' atras':'')+(fc?' sin-conf':'')+'" draggable="true" data-key="'+esc(c.key)+'" data-tipo="'+esc(c.etapa)+'" aria-label="'+esc(t)+'">'
    +(av.length?'<em>!</em>':'')+(fc?'<em class="conf">?</em>':'')+(largo?esc(e.fecha)+' · ':'')+(c.hora?'<i>'+esc(c.hora)+'</i> ':'')+nom+(c.retira?' <span>· Retira</span>':(c.zona?' <span>· '+esc(c.zona)+'</span>':''))
    +(largo&&(av.length||fc)?'<br><span>'+esc(av.concat(fc?['Falta confirmar']:[]).join(' · '))+'</span>':'')+'</button>';
}

function dibujar(){
  if(!ETAPAS.length)return;
  calcularChoques();
  $('hoyTxt').innerHTML='Hoy · <b>'+esc(fechaLarga(HOY))+'</b>';
  const y=+mes.slice(0,4),m=+mes.slice(5,7);
  // Lo que se ve: normalmente un mes. Con bloques en foco, la HISTORIA COMPLETA de esos bloques:
  // desde el día de la medición hasta el día en que vence la entrega, aunque cruce de un mes a otro.
  [...selB].forEach(d=>{if(!CARDS.some(c=>bloqueDe(c)===d))selB.delete(d);}); // un bloque que ya no existe deja de filtrar
  [...selI].forEach(d=>{if(!CARDS.some(c=>instDe(c)===d))selI.delete(d);});
  const P=CARDS.filter(plazoPuesto); // las obras con el plazo de entrega puesto a mano, sin entregar
  if(!P.length)soloPlazo=false;      // si ya no queda ninguna, el casillero deja de filtrar
  todosMarcados=selB.size>0&&selB.size>=new Set(CARDS.map(bloqueDe).filter(Boolean)).size;
  const foco=hayFoco();
  let vDesde=isoDe(new Date(y,m-1,1)),vHasta=isoDe(new Date(y,m,0));
  const lunesDe=iso=>masDias(iso,-((partes(iso).getDay()+6)%7));
  let ancla='',anclaPlazo=false;
  if(foco){
    const sel=[...selB].sort(),tb=bloques(true);
    let rHasta=sel.map(d=>{const b=tb.find(x=>x.dia===d);return b?b.hasta:masDias(d,20);}).sort().pop()||'';
    // y todo lo que ya tienen agendado esas obras (por ejemplo una instalación más adelante)
    CARDS.filter(enFoco).forEach(c=>{[c.fecha,c.limite,instDe(c)].forEach(f=>{if(f&&f>rHasta)rHasta=f;});});
    // Solo con días de instalación marcados, la vista arranca en la semana de la primera instalación
    // (lo de antes, la medición, queda a una flecha). Con bloques de medición, arranca en la medición.
    // Con el casillero del plazo puesto a mano y sin bloques, en el primero de esos plazos, si es el que va antes.
    if(!sel.length){
      const di=[...selI].sort()[0]||'',dp=soloPlazo?P.map(c=>c.limite).sort()[0]:'';
      anclaPlazo=!!dp&&(!di||dp<di);
      sel.push(anclaPlazo?dp:di);
    }
    // Se ven semanas enteras: las que hacen falta para la historia completa (medición → vencimiento),
    // nunca menos de 5. Es un calendario corrido, sin recortes: con las flechas se sigue para atrás y adelante.
    ancla=lunesDe(sel[0]);
    const sem=Math.max(5,Math.ceil((Math.round((partes(rHasta)-partes(ancla))/864e5)+1)/7));
    vDesde=vIni||ancla;
    vHasta=masDias(vDesde,sem*7-1);
  }
  vAhora=vDesde;
  const enVista=iso=>!!iso&&iso>=vDesde&&iso<=vHasta;
  const diaTxt=iso=>(+iso.slice(8,10))+' '+MESES[+iso.slice(5,7)-1].slice(0,3);
  $('mesTxt').textContent=foco?diaTxt(vDesde)+' – '+diaTxt(vHasta):MESES[m-1].replace(/^./,x=>x.toUpperCase())+' '+y;
  document.querySelector('.barra').classList.toggle('foco',foco);

  // Referencias: qué es cada color y cuántos hay a la vista. No son interruptores.
  const F=CARDS.filter(enFoco);
  const tipos=ETAPAS.filter(e=>e.fecha).map(e=>({id:e.id,txt:PLURAL[e.fecha]||e.fecha,n:F.filter(c=>c.etapa===e.id&&enVista(c.fecha)&&!cumplida(c)).length}));
  tipos.push({id:'entrega',txt:'Entregas',n:bloques().filter(b=>b.desde<=vHasta&&b.hasta>=vDesde).length});
  tipos.push({id:'vence',txt:'Vencimientos',n:F.filter(c=>(c.limite&&!entregada(c)&&enVista(c.limite))||enVista(previsto(c))).length});
  // El "?" de los turnos que el cliente todavía no confirmó: se explica acá, con cuántos hay a la vista. Solo si hay alguno.
  const nConf=F.filter(c=>faltaConfirmar(c)&&enVista(c.fecha)&&ver[c.etapa]!==false).length;
  if(nConf)tipos.push({id:'conf',txt:'Sin confirmar',n:nConf});
  $('ley').innerHTML=tipos.map(t=>'<div class="ref '+(t.id==='vence'||t.id==='entrega'||t.id==='conf'?t.id:'et-'+esc(t.id))+'">'+esc(t.txt)+' <b>'+t.n+'</b></div>').join('');
  // El filtro: los bloques de medición que existen hoy en el tablero (solo datos reales). Marcar uno
  // muestra su par completo: la medición y su entrega con el vencimiento.
  const todosB=bloques(true),dB={};
  CARDS.forEach(c=>{const d=bloqueDe(c);if(d)dB[d]=(dB[d]||0)+1;});
  const diasB=Object.keys(dB).sort();
  $('fBloques').innerHTML=diasB.length?diasB.map(d=>{
    const b=todosB.find(x=>x.dia===d),est=b?b.estado:'';
    return '<button type="button" class="'+(selB.has(d)?'on ':'')+est+'" data-fbloque="'+d+'" role="checkbox" aria-checked="'+selB.has(d)+'" aria-label="'+esc('Medición del '+fechaCorta(d)+(b?' · entrega del '+fechaCorta(b.desde)+' al '+fechaCorta(b.hasta):''))+'">'+esc(diaMes(d))+' <b>'+dB[d]+'</b></button>';
  }).join(''):'<div class="nada">Todavía no hay mediciones.</div>';
  // Los días de instalación: las obras de Por instalar con turno, y las que ya se instalaron.
  const dI={};
  CARDS.forEach(c=>{const d=instDe(c);if(d)(dI[d]=dI[d]||[]).push(c);});
  const diasI=Object.keys(dI).sort();
  $('fInst').innerHTML=diasI.length?diasI.map(d=>{
    const l=dI[d],h=l.filter(c=>instalada(c)).length,est=d<HOY&&h<l.length?'vencida':'';
    return '<button type="button" class="'+(selI.has(d)?'on ':'')+est+'" style="--fc:var(--et)" data-finst="'+d+'" role="checkbox" aria-checked="'+selI.has(d)+'" aria-label="'+esc('Instalación del '+fechaCorta(d)+' · '+l.length+(l.length===1?' obra':' obras')+(h?' · '+h+(h===1?' instalada':' instaladas'):''))+'">'+esc(diaMes(d))+' <b>'+l.length+'</b></button>';
  }).join(''):'<div class="nada">Todavía no hay instalaciones con día.</div>';
  // El plazo de entrega puesto a mano: un solo casillero. El número va en rojo si alguno ya venció y en ámbar si
  // alguno vence en los próximos 6 días, como el de los bloques.
  const pv=P.filter(c=>estadoPlazo(c)==='vencida').length,pEst=pv?'vencida':(P.some(c=>estadoPlazo(c)==='cerca')?'cerca':'');
  $('fMano').innerHTML=P.length?'<button type="button" class="'+(soloPlazo?'on ':'')+pEst+'" data-fplazo role="checkbox" aria-checked="'+soloPlazo+'" aria-label="'+esc('Plazo de entrega puesto a mano · '+P.length+(P.length===1?' obra':' obras')+(pv?' · '+pv+(pv===1?' vencida':' vencidas'):''))+'">Puesto a mano <b>'+P.length+'</b></button>'
    :'<div class="nada">Ninguna obra tiene el plazo puesto a mano.</div>';
  const nFil=selB.size+selI.size+(soloPlazo?1:0);
  $('fTodo').hidden=!nFil;
  // Resumen del foco, arriba de la grilla: qué se está siguiendo y cómo salir.
  let fo='';
  if(selB.size===1){
    const d=[...selB][0],b=todosB.find(x=>x.dia===d),l=obrasMedicion(d),hm=l.filter(c=>c.medido_at).length;
    fo='<span><b>Bloque '+esc(diaMes(d))+'</b></span><span>Medición: <b>'+esc(fechaCorta(d))+'</b> · '+l.length+(l.length===1?' obra':' obras')+(hm===l.length?' · todas medidas':' · '+hm+(hm===1?' medida, ':' medidas, ')+(l.length-hm)+' sin medir')+'</span>'
      +(b?'<span>'+(b.est?'Entrega estimada':'Entrega')+': <b>'+esc(fechaCorta(b.desde))+' al '+esc(fechaCorta(b.hasta))+'</b>'+(b.estado==='vencida'?' <span class="rojo">· vencida</span>':(b.estado==='cerca'?' <span class="amb">· en curso</span>':''))+'</span>':'');
  }else if(selB.size>1)fo='<span><b>'+selB.size+' bloques en foco:</b> '+[...selB].sort().map(d=>esc(diaMes(d))).join(', ')+'</span>';
  if(selI.size===1){
    const d=[...selI][0],l=dI[d]||[],h=l.filter(c=>instalada(c)).length;
    fo+='<span><b>Instalación del '+esc(fechaCorta(d))+'</b> · '+l.length+(l.length===1?' obra':' obras')+(h===l.length&&h?(h===1?' · instalada':' · todas instaladas'):(h?' · '+h+(h===1?' instalada':' instaladas'):''))+'</span>';
  }else if(selI.size>1)fo+='<span><b>'+selI.size+' días de instalación en foco:</b> '+[...selI].sort().map(d=>esc(diaMes(d))).join(', ')+'</span>';
  if(soloPlazo)fo+='<span><b>Plazo de entrega puesto a mano</b> · '+P.length+(P.length===1?' obra':' obras')+(pv?' <span class="rojo">· '+pv+(pv===1?' vencida':' vencidas')+'</span>':'')+'</span>';
  if(fo)fo+='<span class="fin">'+(vIni&&vIni!==ancla?'<button type="button" data-ancla>'+(selB.size?'Ir al bloque':(anclaPlazo?'Ir a los plazos':'Ir a la instalación'))+'</button>':'')+'<button type="button" data-salir>Volver al mes</button></span>';
  $('mesAnt').setAttribute('aria-label',foco?'4 semanas antes':'Mes anterior');
  $('mesSig').setAttribute('aria-label',foco?'4 semanas después':'Mes siguiente');
  $('focoB').innerHTML=fo;$('focoB').hidden=!fo;
  // Lo que encontró el buscador: quiénes son y en qué andan. Tocar uno lleva a su mes y abre la ficha.
  let bu='';
  if(buscado.length){
    const M=CARDS.filter(coincide),donde=c=>{const e=etapaDe(c.etapa),t=e?e.titulo:'';
      if(e&&e.fecha&&c.fecha&&!cumplida(c))return t+' · '+e.fecha.toLowerCase()+' '+fechaCorta(c.fecha);
      return t+(c.medido_at?' · medida el '+fechaCorta(c.medido_at):'');};
    bu=M.length?'<span><b>'+M.length+(M.length===1?' obra':' obras')+'</b></span>'+M.slice(0,5).map(c=>'<button type="button" data-busca="'+esc(c.key)+'">'+esc(quien(c))+' <span>· '+esc(donde(c))+'</span></button>').join('')+(M.length>5?'<span>y '+(M.length-5)+' más</span>':'')
      :'<span>Ninguna obra coincide con <b>«'+esc($('buscar').value.trim())+'»</b>.</span>';
    bu+='<span class="fin"><button type="button" data-limpiar>Limpiar</button></span>';
  }
  $('buscaB').innerHTML=bu;$('buscaB').hidden=!bu;$('buscar').classList.toggle('activo',buscado.length>0);
  $('fTit').textContent=nFil?'Filtros · '+nFil:'Filtros';
  $('fTit').classList.toggle('activo',nFil>0);

  const dias=armar();
  const L=ver.entrega!==false?bloques():[]; // franjas de entrega: tienen su propio botón en la leyenda
  const conMed=ver[MEDIR]!==false;       // el bloque de medición se apaga junto con las mediciones

  // Grilla: semanas de lunes a domingo, del primer al último día a la vista (un mes, o el tramo en foco).
  const primero=partes(vDesde),ultimo=partes(vHasta);
  const d=new Date(primero);d.setDate(d.getDate()-((primero.getDay()+6)%7));
  let g=['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'].map(x=>'<div class="dh">'+x+'</div>').join('');
  let va=0;
  while(d<=ultimo||d.getDay()!==1){
    const iso=isoDe(d),fuera=!enVista(iso);
    // Dónde cambia el mes: el día 1 (y el primer casillero) llevan el nombre del mes, y una línea
    // dorada dibuja el borde entre un mes y otro. Es solo visual: no cambia qué se muestra ni los filtros.
    const dd=d.getDate(),col=(d.getDay()+6)%7;
    const num=dd,mesN=dd===1||va===0?'<span class="mes-n">'+MESES[d.getMonth()]+'</span>':'';
    // m-arr: el casillero de arriba es del mes anterior; m-izq: el de la izquierda lo es
    const borde=(va>=7&&dd<=7?' m-arr':'')+(va>0&&dd===1&&col>0?' m-izq':'');va++;
    g+='<div class="dia'+borde+(fuera?' otro':'')+(iso===HOY?' es-hoy':'')+(iso<HOY?' pasado':'')+(d.getDay()===0||d.getDay()===6?' finde':'')+'" data-dia="'+iso+'"><div class="n">'+num+'</div>'+mesN
      +franjas(iso,L,(d.getDay()+6)%7)+(conMed?tiraMedicion(iso,false):'')+(dias[iso]||[]).map(ev=>chip(ev,false)).join('')+'</div>';
    d.setDate(d.getDate()+1);
  }
  $('cal').innerHTML=g;

  // Agenda (celular): los días del mes que tienen algo, más hoy.
  let a='';
  for(let iso=vDesde;iso<=vHasta;iso=masDias(iso,1)){
    const l=dias[iso]||[];
    // En la lista, cada bloque aparece dos veces: el día que empieza su ventana y el día que vence.
    const bq=L.filter(b=>b.desde===iso||b.hasta===iso).map(b=>'<button type="button" class="ev blq-ag'+(b.est?' est':'')+(b.estado?' '+b.estado:'')+'" data-bloque="'+b.dia+'">'
      +(b.hasta===iso?(b.estado==='vencida'?'Venció la entrega':'Vence la entrega')+' · '+esc(b.de):(b.est?'Empieza la entrega estimada':'Empieza la entrega')+' · '+esc(b.de)+'<br><span>Hasta el '+esc(fechaCorta(b.hasta))+'</span>')+'</button>').join('')
      +(conMed?tiraMedicion(iso,true):'');
    if(!l.length&&!bq&&iso!==HOY)continue;
    a+='<div class="ag-dia'+(iso===HOY?' es-hoy':'')+(iso<HOY?' pasado':'')+'" data-dia="'+iso+'"><div class="n">'+esc(fechaLarga(iso))+(iso===HOY?' · hoy':'')+'</div>'
      +bq+(l.length?l.map(ev=>chip(ev,true)).join(''):(bq?'':'<div class="nada">Nada agendado.</div>'))+'</div>';
  }
  $('agenda').innerHTML=a||'<div class="aviso">Nada agendado este mes.</div>';

  // Pendientes: plazo vencido, turnos que se pasaron de fecha y lo que todavía no tiene día.
  let p='<h3>Pendientes</h3><div class="ayuda">Tocá una obra para ponerle día, o arrastrala al calendario.</div>',hay=false;
  // Lo urgente primero, y siempre a la vista aunque caiga en otro mes.
  // Cuenta también la entrega estimada que ya pasó (medición agendada, sin tildar "Medido").
  const venDia=c=>c.limite||previsto(c);
  if(buscado.length)p+='<div class="ayuda foco">Solo lo que coincide con la búsqueda.</div>';
  if(hayFoco()){
    const que=[];
    if(selB.size)que.push(selB.size===1?'el bloque '+esc(diaMes([...selB][0])):'los '+selB.size+' bloques marcados');
    if(selI.size)que.push(selI.size===1?'la instalación del '+esc(diaMes([...selI][0])):'los '+selI.size+' días de instalación marcados');
    if(soloPlazo)que.push('los plazos puestos a mano');
    p+='<div class="ayuda foco">Solo '+(que.length>1?que.slice(0,-1).join(', ')+' y '+que[que.length-1]:que[0])+'.</div>';
  }
  const ven=F.filter(c=>estadoPlazo(c)==='vencida'||(previsto(c)&&previsto(c)<HOY)).sort((x,z)=>venDia(x)<venDia(z)?-1:1);
  if(ven.length){hay=true;p+='<h4 class="rojo">Plazo vencido <b>'+ven.length+'</b></h4>'+ven.map(c=>chip({tipo:'vence',c:c,prev:!c.limite},true)).join('');}
  const atr=F.filter(atrasada).sort((x,z)=>x.fecha<z.fecha?-1:1);
  if(atr.length){hay=true;p+='<h4 class="rojo">Atrasadas <b>'+atr.length+'</b></h4>'+atr.map(c=>chip({tipo:c.etapa,c:c},true)).join('');}
  ETAPAS.filter(e=>e.fecha).forEach(e=>{
    const l=F.filter(c=>c.etapa===e.id&&!c.fecha&&!cumplida(c)).sort((x,z)=>x.desde<z.desde?-1:(x.desde>z.desde?1:0));
    if(!l.length)return;
    hay=true;
    p+='<h4>'+esc('Sin '+(e.exige_fecha?'turno':'fecha')+' de '+e.fecha.toLowerCase())+' <b>'+l.length+'</b></h4>'+l.map(c=>chip({tipo:c.etapa,c:c},false)).join('');
  });
  if(!hay)p+='<div class="ok">Nada pendiente: todo tiene su fecha y está en plazo.</div>';
  pendTotal=(p.match(/class="ev[ "]/g)||[]).length;
  if(pendTotal>3)p+='<button type="button" class="pend-mas" id="pendMas"></button>';
  $('pend').innerHTML=p;
  pintarPend();
}
// En celular y tablet parada el panel va arriba del mes: muestra los primeros y un botón para verlos todos.
let pendTotal=0,pendAbierto=false;
function pintarPend(){
  const b=$('pendMas');
  $('pend').classList.toggle('corto',!!b&&!pendAbierto);
  if(b)b.textContent=pendAbierto?'Mostrar menos':'Ver los '+pendTotal+' pendientes';
}
$('pend').addEventListener('click',ev=>{
  if(!ev.target.closest('#pendMas'))return;
  pendAbierto=!pendAbierto;
  pintarPend();
  if(!pendAbierto)$('pend').scrollIntoView({block:'nearest'});
});

// Guarda uno o más cambios de una obra: primero en pantalla, después el server.
async function guardar(c,cambios,aviso){
  if(ocupado||!cambios.length)return;
  ocupado=true;
  cambios.forEach(x=>x[1]());
  dibujar();
  try{
    for(const x of cambios)await pedir(API,Object.assign({cliente_nro:c.cliente_nro,sub:c.sub},x[0]));
    if(aviso)toast(aviso,true);
  }catch(e){toast(e.message);}
  ocupado=false;
  cargar();
}
const cambioFecha=(c,dia,hora)=>[{accion:'fecha',fecha:dia,hora:hora},()=>{c.fecha=dia;c.hora=dia?hora:'';}];
// El plazo "a mano" solo se guarda si es distinto del calculado; si coincide (o se borra), vuelve al normal.
function cambioPlazo(c,dia){
  // En una ficha que se retira el plazo es siempre un día definido (su tilde "Plazo de entrega"): se guarda
  // aunque coincida con el calculado.
  const manual=dia&&(c.retira||dia!==c.limite_auto)?dia:'';
  return [{accion:'plazo',fecha:manual},()=>{c.plazo_manual=!!manual;c.limite=manual||c.limite_auto;}];
}

// Dirección y teléfono de la obra, a la vista y con un botón para copiar cada uno (dueño, 18/11/2026).
// Se copian tal cual figuran en la ficha; el botón no abre WhatsApp ni el mapa.
const ICO_COPIAR='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>';
const ICO_LISTO='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
function datosHtml(c){
  const fila=(k,v,extra,que)=>'<div class="dato"><span class="k">'+k+'</span><span class="v'+(v?'':' sin')+'">'+(v?esc(v)+(extra?' <small>· '+esc(extra)+'</small>':''):'Sin '+k.toLowerCase())+'</span>'
    +(v?'<button type="button" class="copiar" data-copiar="'+esc(v)+'" data-que="'+que+'" aria-label="Copiar '+que+'">'+ICO_COPIAR+'</button>':'')+'</div>';
  // Si se retira y no tiene dirección, ese renglón no va: no hace falta (dueño, 4/12/2026). Si la tiene, se muestra.
  const dir=String(c.direccion||'').trim();
  return fila('Teléfono',String(c.celular||'').trim(),'','el teléfono')+(c.retira&&!dir?'':fila('Dirección',dir,c.zona,'la dirección'));
}
async function copiar(b){
  const txt=b.dataset.copiar;let ok=false;
  try{await navigator.clipboard.writeText(txt);ok=true;}catch(e){
    // sin permiso o en un navegador viejo: el camino de antes
    const t=document.createElement('textarea');t.value=txt;t.setAttribute('readonly','');t.style.cssText='position:fixed;top:0;left:0;opacity:0';
    document.body.appendChild(t);t.select();try{ok=document.execCommand('copy');}catch(e2){}t.remove();
  }
  if(!ok){toast('No se pudo copiar. Mantené apretado el texto para copiarlo.');return;}
  b.classList.add('listo');b.innerHTML=ICO_LISTO;
  toast('Se copió '+b.dataset.que+'.',true);
  setTimeout(()=>{if(b.isConnected){b.classList.remove('listo');b.innerHTML=ICO_COPIAR;}},1400);
}
// El historial de la obra: qué se hizo en cada etapa que ya pasó, y cuándo. Mismos datos que el tablero.
// Dice también cuánto estuvo en cada etapa y hace cuánto está en la actual (dueño, 18/11/2026); los días los cuenta el servidor.
const estuvoTxt=n=>n===0?'menos de un día':(n===1?'1 día':n+' días');
const haceTxt=n=>n===0?'entró hoy':(n===1?'está hace 1 día':'está hace '+n+' días');
function historialHtml(c){
  const H=c.historia||[],e=etapaDe(c.etapa);
  const ahora=e&&c.etapa_dias!=null?'<div class="e"><b>'+esc(e.titulo)+'</b> <span>· '+haceTxt(c.etapa_dias)+'</span></div>':'';
  if(!H.length)return ahora||'<div class="nada">Todavía está en su primera etapa.</div>';
  return H.map(et=>'<div class="e"><b>'+esc(et.etapa)+'</b>'+(et.salio?' <span>· salió el '+esc(fechaCorta(et.salio))+'</span>':'')+(et.dias!=null?' <span>· estuvo '+estuvoTxt(et.dias)+'</span>':'')+'</div>'
    +(et.items.length?et.items.map(x=>'<div class="i"><span>'+esc(x.txt)+'</span><span>'+(x.fecha?esc(fechaCorta(x.fecha)):'—')+'</span></div>').join(''):'<div class="i"><span>Sin tildes cargados</span><span></span></div>')).join('')+ahora;
}
// La seña de la ficha y su día (dueño, 9/12/2026: "en el calendario, en la ficha, necesito ver las fechas de seña").
// Es la seña del tablero: el calendario no lee nada de contratos. Si la seña entró por el contrato, la ficha la
// tiene con la fecha del contrato (se la manda Relación-Contrato).
function senaTxt(c){
  if(!c.sena)return 'Sin seña';
  return 'Seña: '+(c.sena_fecha?fechaCorta(c.sena_fecha)+' · ':'')+(c.sena.moneda==='USD'?'USD ':'$ ')+Number(c.sena.monto).toLocaleString('es-AR',{maximumFractionDigits:2});
}
// El plazo de la ficha en su ventana: qué día muestra el campo, cuál propone y cómo lo dice (9/12/2026).
// La que se retira no tiene "plazo normal": su plazo se define (es su tilde "Plazo de entrega" del tablero), y para
// retirar se prometen 12 días corridos, que es lo que propone el tablero. Hasta que se define, el campo va vacío.
// La ventana del contrato dice lo mismo (plazoDe en relacion-contrato.php): si se toca una, se toca la otra.
function plazoDe(c){
  if(c.retira){
    const sug=masDias(c.medido_at||HOY,PLAZO_RET);
    return {valor:c.plazo_manual?c.limite:'',sug:sug,boton:'Usar ese día',
      txt:'Para retirar se prometen '+PLAZO_RET+' días corridos desde '+(c.medido_at?'la medición':'hoy')+': '+fechaCorta(sug)+'.'};
  }
  return {valor:c.limite,sug:c.limite_auto,boton:'Volver al plazo normal',
    txt:c.limite_auto?'Plazo normal: '+fechaCorta(c.limite_auto)+' ('+c.plazo_dias+' días corridos desde la medición).'
      :'Todavía no se midió: el plazo normal se calcula al medir ('+c.plazo_dias+' días corridos).'+(previsto(c)?' Si se mide el '+fechaCorta(c.fecha)+', vence el '+fechaCorta(previsto(c))+'.':'')};
}
// ---------- Ficha de la obra: su turno y su plazo, en un solo lugar ----------
let modalOk=null;
// Al cerrar se vuelve a leer el tablero: en la ficha se pudo haber cambiado cualquier cosa.
function cerrarModal(recargar){
  // Si en la ficha de al lado quedó una nota escrita y sin guardar, se guarda antes de cerrar: la ventana se lleva
  // la ficha, y el campo solo guardaba al salir de él (dueño, 19/11/2026).
  // La guarda esta página y no la ficha: al cerrarse la ventana, la ficha desaparece y su guardado no llegaría a salir.
  let notas=[];
  try{const w=$('fFicha')&&$('fFicha').contentWindow;if(w&&w.notaSinGuardar)notas=JSON.parse(JSON.stringify(w.notaSinGuardar()));}catch(e){}
  $('modalBg').classList.remove('show');modalOk=null;crAbierto=false;
  $('mCuerpo').innerHTML='';
  const guardadas=Promise.all(notas.map(n=>pedir(API,{cliente_nro:n.cliente_nro,sub:n.sub,accion:'nota',nota:n.nota}).catch(e=>toast(e.message))));
  if(recargar!==false)guardadas.then(()=>cargar());
}
function abrir(c,dia,foco){ // dia: fecha sugerida (viene de soltar la obra en un día)
  const e=defDe(c); // si se retira, en Por instalar la fecha es su día de retiro (la hora es opcional)
  const conTurno=!!e.fecha&&!cumplida(c);
  let h='<p class="sub estado">'+esc(e.titulo)+'</p>';
  const mat=[c.material,c.concepto].filter(Boolean).join(' · ');
  if(mat)h+='<p class="sub">'+esc(mat)+'</p>';
  if(c.equipo.length&&e.exige_fecha)h+='<p class="sub">Instalan: '+esc(c.equipo.join(', '))+'</p>';
  if(VE_SENA)h+='<p class="sub" id="fSena">'+esc(senaTxt(c))+'</p>';
  if(conTurno){
    h+='<label class="campo" for="fDia">'+esc(e.fecha)+'</label><div class="fila"><input type="date" id="fDia" value="'+esc(dia||c.fecha)+'">'+(e.pide_hora?'<input type="time" id="fHora" step="900" value="'+esc(c.hora)+'" aria-label="Hora">':'')+'</div>'
      +'<p class="nota">'+(e.exige_fecha?'Día y hora.':(e.pide_hora?'La hora es opcional.':''))+' Para sacarle la fecha, dejá el día vacío.</p><p class="nota rojo" id="fAviso"></p>';
  }else if(e.fecha&&c.fecha){
    // el día que se muestra es el de ESA fecha: el de la medición en Por medir, el del turno en Por instalar
    h+='<p class="nota">'+esc(e.fecha==='Retiro'?'Retiro hecho':e.fecha+' hecha')+': '+esc(fechaCorta((e.boton==='medido'&&c.medido_at)||c.fecha))+'.</p>';
  }
  // El botón de al lado del texto lleva el campo al día propuesto: se esconde cuando el campo ya dice ese día (y, en
  // la que no se retira, también cuando está vacío: vacío ya es "el plazo normal").
  const pl=plazoDe(c),plOculto=v=>c.retira?v===pl.sug:(!v||v===pl.sug);
  h+='<label class="campo" for="fPlazo">Plazo de entrega</label><div class="fila"><input type="date" id="fPlazo" value="'+esc(pl.valor)+'"></div>'
    +'<p class="nota">'+esc(pl.txt)+' <button type="button" class="lnk" id="fNormal"'+(plOculto(pl.valor)?' hidden':'')+'>'+pl.boton+'</button></p>';
  // Ir a la ficha (dueño, 8/12/2026): al tablero, con esta obra a la vista, y a su contrato en Relación-Contrato.
  // El calendario no lee nada de contratos: manda la clave de la ficha y Relación-Contrato busca el contrato (?ficha=).
  h+='<span class="campo">Ir a la ficha</span><div class="irs"><a href="/presupuestos/tablero.php?q='+encodeURIComponent(c.key)+'">Tablero <span>→</span></a>'
    +(VE_CONTRATOS?'<a href="/presupuestos/relacion-contrato.php?ficha='+encodeURIComponent(c.key)+'">Relación-Contrato <span>→</span></a>':'')+'</div>';
  // El historial va acá, a la vista (dueño, 18/11/2026); en la ficha de al lado ya no está adentro de "Más".
  h+='<div class="hist"><div class="t">Historial</div><div id="fHist">'+historialHtml(c)+'</div></div>';
  // Abajo del historial (dueño, 18/11/2026): teléfono y dirección ya a la vista, sin abrir "Más", con su botón de copiar.
  h+='<div class="datos" id="fDatos">'+datosHtml(c)+'</div>';
  // La ficha del tablero (tildes, seña, fotos, nota): es la misma página en modo "una ficha". Desde el 11/12/2026 esa
  // ventana no cambia el nombre, el teléfono, la dirección, el material ni de quién es la bacha (dueño: "que el único
  // donde no se pueda cambiar sea desde calendario"): se cambian en el tablero o en el contrato. Lo decide tablero.php (SOLO).
  h='<div class="dos"><div>'+h+'</div><div><div class="ficha-t">Ficha</div><iframe class="ficha" id="fFicha" title="Ficha de la obra" src="/presupuestos/tablero.php?solo='+encodeURIComponent(c.key)+'"></iframe></div></div>';
  $('mTitulo').textContent=(c.manual?(c.nro_contrato||'Sin N°'):c.cliente_nro+'-'+c.sub)+' · '+(nombreCorto(c.nombre)||'Sin nombre');
  document.querySelector('.modal').classList.remove('angosta');
  $('mOk').hidden=false;
  $('mCuerpo').innerHTML=h;
  $('modalBg').classList.add('show');
  // El alto del marco sigue al de la ficha (crece al abrir "Más"), con un mínimo para que entren sus ventanitas.
  const marco=$('fFicha');
  marco.addEventListener('load',()=>{
    try{
      const doc=marco.contentDocument,ajustar=()=>{if(marco.isConnected)marco.style.height=Math.max(520,doc.documentElement.scrollHeight+2)+'px';};
      new ResizeObserver(ajustar).observe(doc.body);
      ajustar();
      // Lo de la izquierda se pone al día solo cuando en la ficha la obra pasa de etapa (historial) o se cierra
      // una de sus ventanas (por ejemplo la de la seña, que cambia el renglón de la seña de acá al lado).
      let etVista=c.etapa,habia=false,quedan=0,tH=null;
      const mirar=()=>{
        const k=doc.querySelector('section.col .card'),et=k?k.closest('section.col').dataset.col:'';
        if(!et||(et===etVista&&!quedan)||!$('fHist'))return;
        etVista=et;if(quedan)quedan--;
        pedir(API).then(j=>{
          const n=(j.cards||[]).find(x=>x.key===c.key);
          if(!n||!$('fHist'))return;
          $('fHist').innerHTML=historialHtml(n);$('fDatos').innerHTML=datosHtml(n);if($('fSena'))$('fSena').textContent=senaTxt(n);
          $('mTitulo').textContent=(n.manual?(n.nro_contrato||'Sin N°'):n.cliente_nro+'-'+n.sub)+' · '+(nombreCorto(n.nombre)||'Sin nombre');
          const es=document.querySelector('#mCuerpo .estado');if(es)es.textContent=etapaDe(n.etapa).titulo;
        }).catch(()=>{});
      };
      new MutationObserver(()=>{
        // ¿se acaba de cerrar una ventana de la ficha? Se mira al momento; la lectura espera a que la ficha se asiente.
        // Vale dos veces: al cerrarse y cuando la ficha se vuelve a dibujar, porque el guardado puede tardar.
        const hay=!!doc.querySelector('#modalBg.show');
        if(habia&&!hay)quedan=2;
        habia=hay;
        clearTimeout(tH);tH=setTimeout(mirar,700);
      }).observe(doc.body,{childList:true,subtree:true,attributes:true,attributeFilter:['class']});
    }catch(e){}
  });

  // Aviso en vivo: el turno de instalación queda después del plazo, o se pisa con otro.
  const revisar=()=>{
    if(!$('fAviso'))return;
    const dd=$('fDia').value,pz=$('fPlazo').value,out=[];
    if(esEntrega(c,e)&&dd&&pz&&dd>pz)out.push('Queda después del plazo de entrega.');
    if(dd===c.fecha)(CHOQUES[c.key]||[]).forEach(t=>out.push(t));
    $('fAviso').textContent=out.join(' ');
  };
  if($('fDia'))$('fDia').addEventListener('input',revisar);
  $('fPlazo').addEventListener('input',()=>{$('fNormal').hidden=plOculto($('fPlazo').value);revisar();});
  $('fNormal').addEventListener('click',()=>{$('fPlazo').value=pl.sug;$('fNormal').hidden=true;revisar();});
  revisar();

  modalOk=()=>{
    const cambios=[];
    if(conTurno){
      const dd=$('fDia').value,hh=dd&&$('fHora')?$('fHora').value.slice(0,5):'';
      if(dd&&!hh&&e.exige_fecha){$('fHora').focus();toast('Falta la hora.');return;}
      if(dd!==c.fecha||hh!==c.hora)cambios.push(cambioFecha(c,dd,hh));
    }
    const pz=$('fPlazo').value;
    if(pz!==pl.valor)cambios.push(cambioPlazo(c,pz));
    cerrarModal(!cambios.length); // si hay cambios, guardar() recarga al terminar
    guardar(c,cambios,cambios.length?'Guardado: '+quien(c):'');
  };
  const f=foco==='plazo'?$('fPlazo'):(conTurno?(($('fDia').value&&$('fHora'))?$('fHora'):$('fDia')):$('fPlazo'));
  if(f&&matchMedia('(hover:hover)').matches)f.focus();
}
$('mCancelar').addEventListener('click',()=>cerrarModal());
$('mOk').addEventListener('click',()=>{if(modalOk)modalOk();});
$('modalBg').addEventListener('click',ev=>{if(ev.target===$('modalBg'))cerrarModal();});
document.addEventListener('keydown',ev=>{
  if(!$('modalBg').classList.contains('show'))return;
  if(ev.key==='Escape')cerrarModal();
  else if(ev.key==='Enter'&&modalOk){
    if(ev.target&&ev.target.closest&&ev.target.closest('button,a'))return; // el foco está en otro botón: Enter aprieta ESE botón
    ev.preventDefault();$('mOk').click();}
});

// ---------- Tocar ----------
document.addEventListener('keydown',ev=>{
  const q=ev.target.closest&&ev.target.closest('.blq[data-bloque]');
  if(q&&(ev.key==='Enter'||ev.key===' ')){ev.preventDefault();abrirBloque(q.dataset.bloque,q.dataset.origen||'');}
});
document.addEventListener('click',ev=>{
  const q=ev.target.closest('[data-bloque]');
  if(q){abrirBloque(q.dataset.bloque,q.dataset.origen||'');return;}
  const b=ev.target.closest('.ev[data-key]');
  if(b){const c=cardDe(b.dataset.key);if(c)abrir(c,'',b.dataset.tipo==='vence'?'plazo':'');return;}
  const cp=ev.target.closest('[data-copiar]');
  if(cp){copiar(cp);return;}
  const bq=ev.target.closest('[data-busca]');
  if(bq){
    const c=cardDe(bq.dataset.busca);if(!c)return;
    irAFicha(c);return;
  }
  if(ev.target.closest('[data-limpiar]')){$('buscar').value='';buscado=[];dibujar();$('buscar').focus();return;}
  const fb=ev.target.closest('[data-fbloque]');
  if(fb){
    const d=fb.dataset.fbloque;
    if(selB.has(d))selB.delete(d);else selB.add(d);
    vIni=''; // al cambiar el filtro, la vista vuelve a pegarse al bloque
    dibujar();
    return;
  }
  const fi=ev.target.closest('[data-finst]');
  if(fi){
    const d=fi.dataset.finst;
    if(selI.has(d))selI.delete(d);else selI.add(d);
    vIni='';
    dibujar();
    return;
  }
  if(ev.target.closest('[data-fplazo]')){soloPlazo=!soloPlazo;vIni='';dibujar();return;}
  if(ev.target.closest('[data-ancla]')){vIni='';dibujar();return;}
  if(ev.target.closest('[data-salir]')){selB.clear();selI.clear();soloPlazo=false;vIni='';dibujar();return;}
  if(ev.target.closest('#fTodo')){selB.clear();selI.clear();soloPlazo=false;vIni='';dibujar();return;}
  const ft=ev.target.closest('#fTit');
  if(ft){const ab=$('filtros').classList.toggle('abierto');ft.setAttribute('aria-expanded',ab);return;}
});
$('buscar').addEventListener('input',()=>{buscado=llano($('buscar').value).split(/\s+/).filter(Boolean);dibujar();});
$('buscar').addEventListener('keydown',ev=>{if(ev.key==='Escape'&&$('buscar').value){ev.stopPropagation();$('buscar').value='';buscado=[];dibujar();}});
// Lleva el calendario al mes de esa obra (su turno pendiente, la medición o el vencimiento) y abre su ficha.
function irAFicha(c){
  const e=etapaDe(c.etapa),f=(e&&e.fecha&&c.fecha&&!cumplida(c)?c.fecha:'')||c.medido_at||c.fecha||c.limite;
  if(f&&!hayFoco()&&f.slice(0,7)!==mes){mes=f.slice(0,7);dibujar();}
  abrir(c);
}
function moverMes(n){
  // con bloques en foco no hay "mes": la vista corre de a 4 semanas, con el filtro puesto
  if(hayFoco()){vIni=masDias(vAhora,n*28);dibujar();return;}
  const d=new Date(+mes.slice(0,4),+mes.slice(5,7)-1+n,1);mes=isoDe(d).slice(0,7);dibujar();}
// En pantallas angostas la barra de páginas se desliza de costado: la página actual queda a la vista.
(function(){
  const a=document.querySelector('.h-tabs a.active'),n=a&&a.parentElement;
  if(n)n.scrollLeft=Math.max(0,a.offsetLeft-(n.clientWidth-a.offsetWidth)/2);
})();
$('mesAnt').addEventListener('click',()=>moverMes(-1));
$('mesSig').addEventListener('click',()=>moverMes(1));
$('mesHoy').addEventListener('click',()=>{
  mes=HOY.slice(0,7);
  if(hayFoco())vIni=masDias(HOY,-((partes(HOY).getDay()+6)%7)-7); // con filtro: la semana pasada arriba, hoy a la vista
  dibujar();
});

// ---------- Arrastrar a un día (computadora) ----------
// Al pasar el mouse (o el foco del teclado) por el cartel de una obra, se marcan sus otros carteles a la vista:
// desde la instalación se ve dónde fue su medición y al revés (dueño, 19/11/2026). Solo donde hay mouse:
// en una pantalla táctil el toque abre la ficha y la marca quedaría pegada.
function marcarObra(k){
  if(k===marcarObra.k&&(!k||document.querySelector('.ev.mismo')))return;
  marcarObra.k=k;
  document.querySelectorAll('.ev.mismo').forEach(b=>b.classList.remove('mismo'));
  if(k)document.querySelectorAll('.ev[data-key]').forEach(b=>{if(b.dataset.key===k)b.classList.add('mismo');});
}
if(window.matchMedia&&matchMedia('(hover:hover)').matches){
  const deEv=ev=>{const b=ev.target&&ev.target.closest&&ev.target.closest('.ev[data-key]');return b?b.dataset.key:'';};
  document.addEventListener('mouseover',ev=>marcarObra(deEv(ev)));
  document.addEventListener('focusin',ev=>marcarObra(deEv(ev)));
  document.addEventListener('focusout',()=>marcarObra(''));
  document.documentElement.addEventListener('mouseleave',()=>marcarObra(''));
}
document.addEventListener('dragstart',ev=>{
  const b=ev.target.closest&&ev.target.closest('.ev[data-key]');
  if(!b)return;
  arrastre={key:b.dataset.key,tipo:b.dataset.tipo};
  ev.dataTransfer.effectAllowed='move';
  ev.dataTransfer.setData('text/plain',b.dataset.key);
  setTimeout(()=>b.classList.add('arr'),0);
});
document.addEventListener('dragend',()=>{
  arrastre=null;
  document.querySelectorAll('.dia.drop').forEach(x=>x.classList.remove('drop'));
  document.querySelectorAll('.ev.arr').forEach(x=>x.classList.remove('arr'));
});
$('cal').addEventListener('dragover',ev=>{
  const dia=ev.target.closest('.dia');
  if(!arrastre||!dia)return;
  ev.preventDefault();
  ev.dataTransfer.dropEffect='move';
  if(!dia.classList.contains('drop')){
    document.querySelectorAll('.dia.drop').forEach(x=>x.classList.remove('drop'));
    dia.classList.add('drop');
  }
});
$('cal').addEventListener('drop',ev=>{
  const celda=ev.target.closest('.dia');
  if(!arrastre||!celda)return;
  ev.preventDefault();
  const c=cardDe(arrastre.key),tipo=arrastre.tipo,dia=celda.dataset.dia;
  arrastre=null;
  celda.classList.remove('drop');
  if(!c)return;
  if(tipo==='vence'){
    if(dia!==c.limite)guardar(c,[cambioPlazo(c,dia)],'Plazo de '+quien(c)+' → '+fechaCorta(dia));
    return;
  }
  const e=defDe(c);
  if(dia===c.fecha)return;
  // La instalación necesita hora: si todavía no la tiene, se pide ahí mismo con el día ya puesto.
  if(e.exige_fecha&&e.pide_hora&&!c.hora){abrir(c,dia);return;}
  guardar(c,[cambioFecha(c,dia,c.hora)],e.fecha+' de '+quien(c)+' → '+fechaCorta(dia));
});

const libre=()=>!ocupado&&!arrastre&&!$('modalBg').classList.contains('show');
document.addEventListener('visibilitychange',()=>{if(!document.hidden&&libre())cargar();});
setInterval(()=>{if(!document.hidden&&libre())cargar();},60000);

// Desde Control ("Ver la ruta →") se llega con ?crono=med|inst&dia=AAAA-MM-DD: abre el Cronograma en ese día.
cargar().then(()=>{
  const q=new URLSearchParams(location.search),t=q.get('crono'),dq=q.get('dia')||'';
  if(t==='med'||t==='inst')abrirCronograma(t,dq==='sin'||/^\d{4}-\d{2}-\d{2}$/.test(dq)?dq:'');
  // Desde el tablero ("Ir al calendario", en los tres puntitos de la ficha) se llega con ?ficha=0042-1:
  // el calendario se para en el mes de esa obra y abre su ficha.
  const fk=q.get('ficha')||'';
  if(/^\d{4,}-\d+$/.test(fk)){
    history.replaceState(null,'',location.pathname); // que al recargar no se vuelva a abrir sola
    const c=cardDe(fk);
    if(c)irAFicha(c);else toast('Esa obra ya no está en el tablero.');
  }
});
</script>
</body>
</html>
