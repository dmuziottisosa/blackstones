<?php
// ============================================================
// /presupuestos/relacion-contrato.php — Relación-Contrato
// ============================================================
// Lo administrativo de cada obra: el contrato, su total y lo cobrado.
// Datos propios (api/contratos.php); se enlaza con el tablero con un botón.
// Acceso: sesión de auth_check.php + permiso 'contratos' (ver AUTH_PERMISOS).
// ============================================================

require_once __DIR__ . '/../calculadora/auth_check.php';

// Sin sesión va al login; con sesión pero sin permiso, a la primera pantalla de su rol.
auth_exigir_pagina('contratos');

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>BlackStones · Relación-Contrato</title>
<script>
// UN CONTRATO SOLO, ADENTRO DE OTRA PANTALLA (dueño, 10/12/2026: "desde Control, si doy click en el nombre debería abrir
// la ficha ahí mismo, no llevarme a Relación"). Control abre esta misma página en un marco, con ?contrato=<id>&solo=1:
// se ve solo la ventana de ese contrato, que es la de siempre (misma página, mismas reglas). Se marca acá arriba, antes
// de dibujar, para que no se vea ni un instante la página entera adentro del marco.
if(/[?&]solo=1(&|$)/.test(location.search)&&window.parent!==window)document.documentElement.classList.add('en-marco');
</script>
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
  --raya:#CFC5AF;--franja:#F1EBDD;
  --dk:#1A1816;--dk2:#2A2522;--gd:#C4A77D;--gdd:#7A6649;
  --gr:#1A7A3C;--gr-soft:#E4F4E8;--cr:#FAF8F4;
  --red:#B03A3A;--red-soft:#FBEAEA;--amb:#8A5A0B;--amb-soft:#FBF1DC;
  --gd-soft:rgba(196,167,125,.10);--pub:rgba(196,167,125,.26);
  --shadow:0 2px 10px rgba(26,24,22,.06);
  --shadow-lg:0 12px 32px rgba(26,24,22,.14);
  --radius:10px;--radius-sm:6px;
}
[data-theme="dark"]{
  --bg:#0A0907;--card:#16140F;--card-alt:#1F1B14;
  --text:#F5F0E5;--text2:#C4B596;--text3:#9C8A6E;
  --border:#2D2820;--border-soft:#221E18;
  --raya:#4A4336;--franja:#2A251C;
  --gr:#34D670;--gr-soft:#0E2A18;
  --red:#E26666;--red-soft:#2A1414;--amb:#E8B95C;--amb-soft:#3A2A14;
  --gd-soft:rgba(196,167,125,.12);--pub:rgba(196,167,125,.18);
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
.logout-link:hover{opacity:1;color:var(--cr)}
.h-tabs{background:var(--dk);display:flex;align-items:center;padding:0 24px;border-top:1px solid rgba(196,167,125,.12);overflow-x:auto;scrollbar-width:thin;scrollbar-color:var(--gd) transparent}
.h-tabs a{color:var(--gd);opacity:.55;text-decoration:none;font-size:.7rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:11px 18px;white-space:nowrap;border-bottom:2px solid transparent}
.h-tabs a:hover{opacity:1;color:var(--cr)}
.h-tabs a.active{opacity:1;color:var(--gd);border-bottom-color:var(--gd)}
/* Encabezado en celulares angostos: el nombre no empuja a los botones fuera de la pantalla. */
.header>div{min-width:0}
.header h1{white-space:nowrap}
@media(max-width:380px){
  .header h1{font-size:1.15rem}
  .header img{height:30px!important}
  .header .h-right{gap:8px}
}

.wrap{max-width:1640px;margin:0 auto;padding:22px 20px 60px}

/* === ARRIBA: el mes, el buscador y el alta === */
.barra{display:flex;align-items:center;flex-wrap:wrap;gap:12px 16px;margin-bottom:18px}
.mes{display:flex;align-items:center;gap:6px}
.mes h2{font-family:'Fraunces',serif;font-size:24px;font-weight:600;min-width:214px;text-align:center}
.mes button{height:36px;min-width:36px;padding:0 10px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);font-size:16px;font-weight:700;color:var(--text2);cursor:pointer}
.mes button:disabled{opacity:.35;cursor:default}
.mes .hoy-b{font-size:13px;margin-left:4px}
.acc{margin-left:auto;display:flex;align-items:center;justify-content:flex-end;gap:10px;flex:1 1 380px}
.buscar{flex:1 1 220px;max-width:340px}
.buscar input{width:100%;padding:10px 16px;border:1px solid var(--border);border-radius:999px;background:var(--card);color:var(--text);font-family:inherit;font-size:14px;font-weight:500;outline:none}
.buscar input:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
.btn{padding:10px 16px;border:1px solid var(--border);border-radius:999px;background:var(--card);font-size:13.5px;font-weight:700;color:var(--text);cursor:pointer;white-space:nowrap}
.btn.pri{background:var(--dk);border-color:var(--dk);color:var(--cr)}
[data-theme="dark"] .btn.pri{background:var(--gd);border-color:var(--gd);color:#1A1816}
.btn.chico{padding:7px 12px;font-size:12.5px}
.btn:disabled{opacity:.6;cursor:default}

/* === RESUMEN DEL MES: una sola franja, para leer de corrido === */
.res{display:flex;flex-wrap:wrap;margin-bottom:16px;border:1px solid var(--border);border-radius:var(--radius);background:var(--card);overflow:hidden}
.res[hidden]{display:none}
.res>div{flex:1 1 150px;min-width:0;padding:12px 16px 13px;border-left:1px solid var(--border-soft)}
.res>div:first-child{flex:0 1 150px;border-left:none}
.res .t{font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.res .v{margin-top:3px;font-family:'Fraunces',serif;font-size:19px;font-weight:600;letter-spacing:-.005em;color:var(--text);font-variant-numeric:lining-nums tabular-nums;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.res .v.nada{color:var(--text3);font-weight:500}
.res .v i{margin:0 3px;font-family:'Manrope',sans-serif;font-size:14px;font-style:normal;font-weight:500;color:var(--text3)} /* el "+" entre dólares y pesos */
/* Cada monto es una pieza: si la caja es angosta (el celular) se corta entre un monto y el otro, y los dos empiezan
   en el mismo margen. Antes "USD 366 + $" quedaba arriba y "14.582.268" abajo, con el signo separado de su número. */
.res .v span{white-space:nowrap}
/* Ni achicando entran (totAjustar): cada monto va en su renglón, entero, y las cajas del mes guardan lugar para dos
   renglones, así el tercero (los completos, el medidor) sigue apoyando en la misma línea en todas. */
@media(min-width:1100px){
  .res.parte .v{white-space:normal;min-height:2.6em}
  .res.parte .v span{display:block}
  .res.parte .v small{margin-top:32.7px} /* 8 px + un renglón del número (19 px × 1,3) */
  .res.parte .tod .v{min-height:0}
  .res.parte .tod .v span{display:inline}
}
/* EL COLOR EN LA PLATA (barrido de diseño, 19/11/2026): verde, lo que ya entró; lo que falta cobrar va en tinta
   y en negrita. Deber un saldo es lo normal de un contrato en curso, no un error: el rojo queda para lo que está mal. */
.res .cobr .v{color:var(--gr)}
.res .cobr .v.nada{color:var(--text3)}
.res .debe.cero .v{color:var(--gr)}
.res .tod{flex:1.2 1 190px;background:var(--card-alt)}
.res .tod .v{font-size:16px;color:var(--text2)}
/* Los cinco números apoyan en la misma línea. El de "todos los meses" es más chico (16 px contra 19) y quedaba 3 px
   más arriba que los otros cuatro; lo mismo el tercer renglón de "Contratos" y el de "Cobrado", que diferían en 4 px.
   Solo en la planilla: en tablet y celular esa caja va sola en su renglón. Medido con una sonda en la línea de base. */
@media(min-width:1100px){.res .tod .v{margin-top:6px}}
/* Con una procedencia elegida, los números de la franja son los de esa procedencia: lo dice este renglón, arriba de las
   cajas y a todo el ancho. Mismo rótulo chico que los de las cajas, con el nombre en tinta. */
.res-pr{order:-1;flex:1 1 100%;margin:0;padding:8px 16px 7px;border-bottom:1px solid var(--border-soft);font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.res-pr b{font-weight:800;color:var(--text)}

/* === FILTROS: un botón que abre todas las opciones (dueño, 10/12/2026: "quiero algo menos saturado; prefiero que
   los filtros estén en algo desplegable o algo moderno que se te ocurra; la idea no es quitar información"). Antes
   eran diez controles en fila, siempre a la vista (ocho pastillas y dos listas). Ahora:
     - el botón "Filtros" abre un panel con las tres cosas por las que se filtra (qué mostrar, la etapa y la
       procedencia), cada opción con su cantidad, como antes; se combinan igual que antes;
     - lo que está puesto queda a la vista al lado del botón, en oscuro, y se saca con un toque;
     - sin filtros puestos no hay nada prendido: lo normal no se dice.
   El encabezado y las cajas de los números NO cambiaron: la primera versión los rehacía (los números sin cajas) y el
   dueño, al verla: "esto no es estética; preferiría la forma anterior con la actualización de la estética de los
   filtros". No volver a sacar las cajas sin preguntarle. === */
.filtros{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:6px 8px;margin-bottom:16px}
.filtros[hidden]{display:none}
.f-btn{display:inline-flex;align-items:center;gap:8px;min-height:36px;padding:0 15px 0 13px;border:1px solid var(--border);border-radius:999px;background:var(--card);font-size:13.5px;font-weight:700;color:var(--text);cursor:pointer;white-space:nowrap}
.f-btn svg{width:15px;height:15px;color:var(--text2)}
.f-btn[aria-expanded="true"]{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
/* Los filtros puestos: una pastilla oscura cada uno; tocarla lo saca (la cruz lo dice). */
.f-chip{display:inline-flex;align-items:center;gap:8px;min-height:36px;padding:0 10px 0 14px;border:1px solid var(--dk);border-radius:999px;background:var(--dk);font-size:13px;font-weight:600;color:var(--cr);cursor:pointer;white-space:nowrap}
.f-chip span{font-size:17px;font-weight:400;line-height:1;color:var(--gd)}
[data-theme="dark"] .f-chip{background:var(--gd);border-color:var(--gd);color:#1A1816}
[data-theme="dark"] .f-chip span{color:#1A1816}
.f-n{margin-left:4px;font-size:13px;font-weight:500;color:var(--text3);font-variant-numeric:tabular-nums;white-space:nowrap}
.f-quitar{min-height:36px;padding:0 8px;border:none;background:none;font-size:13px;font-weight:600;color:var(--text2);text-decoration:underline;text-underline-offset:3px;cursor:pointer;white-space:nowrap}
/* El panel: tres columnas, una por cosa que se filtra. En el celular sube desde abajo (ver más abajo). */
.f-fondo{display:none}
.f-panel{position:absolute;left:0;top:calc(100% + 8px);z-index:60;display:grid;grid-template-columns:repeat(3,auto);gap:0 6px;padding:14px 10px 10px;border:1px solid var(--border);border-radius:14px;background:var(--card);box-shadow:var(--shadow-lg);width:max-content;max-width:calc(100vw - 24px)}
.f-panel[hidden]{display:none}
.f-col{display:flex;flex-direction:column;gap:1px;min-width:196px}
.f-t{padding:0 12px 7px 34px;font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.f-op{position:relative;display:flex;align-items:center;justify-content:space-between;gap:18px;width:100%;min-height:34px;padding:0 12px 0 34px;border:none;border-radius:8px;background:none;font-size:13.5px;font-weight:600;color:var(--text);text-align:left;cursor:pointer;white-space:nowrap}
.f-op i{font-style:normal;font-size:12.5px;font-weight:700;color:var(--text3);font-variant-numeric:tabular-nums}
/* Una opción sin nada adentro se apaga: sigue ahí, pero no pide que la miren. */
.f-op.cero:not(.on){font-weight:500;color:var(--text3)}
.f-op.cero:not(.on) i{font-weight:600}
/* Lo que falta completar, con algo adentro: el número en ámbar (pide una acción). */
.f-op.falta:not(.on):not(.cero) i{color:var(--amb)}
/* La elegida: una tilde y un fondo suave. Lo oscuro queda para las pastillas de afuera, que son lo que está filtrando. */
.f-op.on{background:var(--card-alt);font-weight:700}
.f-op.on::before{content:'';position:absolute;left:13px;top:50%;width:10px;height:5px;margin-top:-5px;border-left:2px solid var(--text);border-bottom:2px solid var(--text);transform:rotate(-45deg)}
/* Entre "cómo están" y "qué les falta": una raya fina, como la que tenían en la fila. */
.f-raya{height:1px;margin:6px 12px 6px 34px;background:var(--raya)}
.f-pie{grid-column:1/-1;display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:8px;padding:8px 6px 0 12px;border-top:1px solid var(--raya)}
.f-pie[hidden]{display:none}
.f-pie .f-listo{display:none}

.aviso-p{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:16px;padding:8px 16px;border:1px dashed var(--amb);border-radius:var(--radius);background:var(--amb-soft);color:var(--amb);font-size:13px;font-weight:600}
.aviso-p[hidden]{display:none}
.aviso-s{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:16px;padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius);background:var(--card);color:var(--text2);font-size:13px}
.aviso-s b{color:var(--text)}
.aviso-s .btn{margin-left:auto}
.aviso-s[hidden]{display:none}
/* Las tres cosas que completan un contrato. Lo que ya está se apaga (gris, con su punto verde); lo que falta es lo que se lee. */
.m-chk{display:flex;flex-wrap:wrap;gap:4px 14px;margin-top:6px;font-size:12px;font-weight:600;color:var(--amb)}
.m-chk span::before{content:'';display:inline-block;width:7px;height:7px;margin-right:6px;border-radius:50%;border:1.5px solid var(--amb);vertical-align:1px}
.m-chk span.si{color:var(--text3);font-weight:500}
.m-chk span.si::before{background:var(--gr);border-color:var(--gr)}
.res .v small{display:block;margin-top:8px;font-family:'Manrope',sans-serif;font-size:11.5px;font-weight:500;letter-spacing:0;color:var(--text3)}
/* Cuánto de lo contratado ya entró: una barra, para verlo sin leer (20/11/2026). La misma barra va en cada renglón.
   Se llama ".avance" y no ".barra": ".barra" es la franja de arriba, con el mes, el buscador y los botones. */
.avance{height:4px;margin-top:6px;border-radius:2px;background:var(--border);overflow:hidden}
.avance i{display:block;height:100%;border-radius:2px;background:var(--gr)}
.res .medidor{display:flex;align-items:center;gap:9px;margin-top:7px}
.res .medidor .avance{flex:1;max-width:220px;height:5px;margin:0;border-radius:3px}
.res .medidor span{font-size:11.5px;font-weight:700;color:var(--text2);font-variant-numeric:tabular-nums;white-space:nowrap}
.aviso-p .btn{margin-left:auto;border-color:var(--amb);color:var(--amb);background:transparent}

/* === PLANILLA: un renglón por contrato, columnas fijas, números alineados === */
.lista{--cols:66px 66px minmax(0,1.5fr) minmax(0,1.2fr) 178px 104px 104px 110px 62px 54px 60px minmax(0,1fr) 30px;--sangria:96px;--franja-alto:12px;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
/* Todas las celdas de un renglón apoyan su primer renglón en la misma línea (baseline): el ojo lee derecho.
   Antes cada celda se centraba por su cuenta y, con celdas de uno y de dos renglones, la lectura zigzagueaba. */
.fila,.cab,.pie{display:grid;grid-template-columns:var(--cols);gap:0 14px;align-items:baseline;padding:9px 16px}
.cab{align-items:center}
.cab{position:sticky;top:0;z-index:5;padding-top:9px;padding-bottom:9px;background:var(--card-alt);border-bottom:1px solid var(--raya);border-radius:var(--radius) var(--radius) 0 0;font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.cab>div{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cab button{padding:0;border:none;background:none;font:inherit;letter-spacing:inherit;text-transform:inherit;color:inherit;cursor:pointer}
.cab button.on{color:var(--text)}
.cab .der,.fila .der,.pie .der{text-align:right}
.cab .cen,.fila .cen{text-align:center}
/* Entre la plata y los sí/no va un respiro: el saldo termina a la derecha de su columna y "Factura" empieza a la
   izquierda de la suya, y con la misma separación que las demás columnas (14 px) se leían pegados ("$ 530.000 Sí",
   "SALDO FACTURA"). Son 10 px más, que salen del nombre y del material. Sin plata a la vista no hace falta. */
.der+.c-sn,.der+.h-sn{padding-left:10px}
.sin-plata .der+.c-sn,.sin-plata .der+.h-sn{padding-left:0}
.fila{padding-top:12px;padding-bottom:11px;cursor:pointer;min-width:0;font-size:13.5px;color:var(--text2);transition:background .12s}
/* Separar se tiene que ver (dueño, 20/11/2026: "no se nota la separación de una fila de otra, menos los días").
   Medido: la raya entre contratos tenía 1,2 a 1 de contraste y la del día 1,3 a 1; casi lo mismo, y casi nada.
   Ahora son dos señales distintas para dos niveles distintos: entre contratos, una raya que se ve (--raya);
   entre días, una franja (--franja). Ordenada por fecha, la raya no llega a la columna de la fecha: la fecha
   queda sola a la izquierda, como el lomo de todo su día. Va en ::before y no en un borde para que tocar la
   franja no abra el contrato de abajo. Solo en la planilla: en tablet y celular cada contrato ya es una tarjeta. */
@media(min-width:1100px){
  .fila{position:relative}
  .fila::before{content:'';position:absolute;left:0;right:0;top:0;height:1px;background:var(--raya);pointer-events:none}
  .cab+.fila::before{display:none}
  .por-dia .fila::before{left:var(--sangria)}
  .por-dia .fila.dia{margin-top:var(--franja-alto)}
  .por-dia .fila.dia::before{left:0;top:calc(-1*var(--franja-alto));height:var(--franja-alto);box-sizing:border-box;border-top:1px solid var(--raya);border-bottom:1px solid var(--raya);background:var(--franja)}
  .por-dia .cab+.fila.dia{margin-top:0}
  .por-dia .c-fec{font-weight:800} /* la fecha es el título de su día */
}
.fila>.c-mas{align-self:center}
.fila>div{min-width:0}
.c-fec{font-weight:600;color:var(--text);font-variant-numeric:tabular-nums;white-space:nowrap}
.c-fec small{display:block;font-size:11px;font-weight:500;color:var(--text3);text-transform:capitalize}
.c-nro{font-weight:600;color:var(--text2);font-variant-numeric:tabular-nums;white-space:nowrap}
.c-nro .falta{font-size:11.5px;color:var(--amb)}
.f-nom{font-size:14px;font-weight:700;color:var(--text);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
/* De Publicidad/Página: el nombre va resaltado, con un fondo suave detrás, como con un resaltador (dueño, 6/12/2026).
   Pidió "un distintivo a la izquierda de su nombre, algo sutil"; el rombo gris de la primera entrega no lo convenció
   ("sin saturar, ¿se te ocurre algo?") y eligió esta entre cinco propuestas. Alberdi no lleva nada.
   El nombre no se corre: el fondo sobresale 6 px a los costados y 2 px arriba y abajo. Para que no quede recortado
   (el nombre corta con puntos suspensivos, y eso recorta lo que sobresale), en esos renglones la caja del nombre
   crece lo mismo hacia afuera, con margen negativo: el texto queda donde estaba y el renglón mide igual.
   El color es --pub, en un solo lugar (arriba, con los demás): el dorado de la marca muy aguado, más fuerte que el
   fondo del renglón bajo el mouse para que se siga viendo. Lo explica su globo.
   Medido en computadora, tablet y celular, en claro y oscuro. */
.f-nom.de-pub{margin:-2px 0 -2px -6px;padding:2px 0 2px 6px}
.pub{margin-left:-6px;padding:2px 6px;border-radius:4px;background:var(--pub)}
.f-sub{font-size:11.5px;color:var(--text3);margin-top:1px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.f-sub .tel{color:var(--text2);font-weight:600;text-decoration:none;font-variant-numeric:tabular-nums}
.f-sub .d,.f-sub .tel{white-space:nowrap} /* cada dato es una pieza: el renglón se corta entre un dato y otro */
.f-sub .falta{color:var(--amb);font-weight:600} /* "Sin N°" pide una acción: en ámbar, como en la planilla */
.f-mat{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;color:var(--text2);font-weight:500;line-height:1.35}
/* Total y cobrado, en gris; el saldo es el número que se viene a buscar: en tinta y en negrita. */
.plata{min-height:1.35em;font-weight:500;color:var(--text2);font-variant-numeric:tabular-nums;line-height:1.35}
.plata span{display:block;white-space:nowrap}
.plata.nada{color:var(--text3);font-weight:500}
.plata.debe{color:var(--text);font-weight:700}
.plata.ok{color:var(--gr);font-weight:700}
/* "sin cotización": en una moneda se cobró de más y en la otra todavía se debe; a esa plata le falta la cotización para
   descontarse (dueño, 8/12/2026). Va en su renglón, debajo de los montos, escrito como "Seña distinta en el tablero"
   (.tab small.sena-d): chico y en ámbar, que es el color de lo que pide una acción. */
.plata .sin-cot{font-size:11.5px;font-weight:700;color:var(--amb)}

/* sí / no / sin dato: se lee de un vistazo, sin color */
.sn{font-size:12px;font-weight:600;color:var(--text2)}
.sn.si{color:var(--text);font-weight:700}
.sn.no{color:var(--text3);font-weight:500}

.c-not{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:12px;line-height:1.4;color:var(--text2);overflow-wrap:anywhere}
.nota-i{display:none}
.solo-t{display:none}
.rot{display:none}
.tab{display:flex;flex-direction:column;align-items:flex-start;gap:0}
/* La etapa del tablero: una pastilla teñida con el color de su etapa (el mismo de su columna en el tablero) y el
   nombre en tinta. Todas del mismo ancho: forman una columna de color que se lee de un vistazo. El 19/11 se
   habían dejado en un punto de 8 px y la planilla quedó sin un solo patrón (dueño, 20/11/2026: "desabrido"). */
.etapa{display:inline-flex;align-items:baseline;gap:7px;box-sizing:border-box;min-width:116px;max-width:100%;padding:3px 11px 3px 9px;border-radius:999px;background:color-mix(in srgb,var(--et) 20%,var(--card));color:var(--text);font-size:12px;font-weight:700;line-height:1.4;text-decoration:none;white-space:nowrap}
.etapa::before{content:'';width:7px;height:7px;border-radius:50%;background:var(--et);flex-shrink:0} /* apoyado en la línea del texto: así la pastilla se alinea por su texto y no por el punto */
a.etapa{transition:background .12s}
@media(hover:hover){a.etapa:hover{background:color-mix(in srgb,var(--et) 27%,var(--card))}}
.etapa.fuera{--et:var(--text3);gap:6px;padding-right:9px;background:none;box-shadow:inset 0 0 0 1px var(--border);color:var(--text2);font-weight:600}
.etapa.rota{--et:var(--red);background:var(--red-soft);color:var(--red)}
.tab [data-desenlazar]{margin-top:6px}
.tab small.sena-d{color:var(--amb);font-weight:700}
.nota-t.sena-d{border-color:color-mix(in srgb,var(--amb) 28%,var(--amb-soft));background:var(--amb-soft);color:var(--amb)}
.nota-t.sena-d b{font-weight:800}
.tab small{margin-top:5px;padding-left:2px;font-size:11.5px;line-height:1.35;color:var(--text3);max-width:100%;overflow-wrap:anywhere}
.tab small.rojo,.tab small b.rojo{color:var(--red);font-weight:700}

.tab .btn.chico{margin-top:6px;padding:5px 11px;font-size:12px}
.btn.enl-b{display:inline-flex;align-items:center;gap:6px}
.btn.enl-b svg{width:13px;height:13px}
.et-medir{--et:#2F6DB5;--et-soft:rgba(47,109,181,.11)}
.et-cortar{--et:#4B5563;--et-soft:rgba(75,85,99,.12)}
.et-fabricar{--et:#AC6309;--et-soft:rgba(172,99,9,.12)}
.et-instalar{--et:#7A52B3;--et-soft:rgba(122,82,179,.11)}
.et-archivar{--et:#1A7A3C;--et-soft:rgba(26,122,60,.11)}
.et-retiro{--et:#14808A;--et-soft:rgba(20,128,138,.11)}
[data-theme="dark"] .et-medir{--et:#6AA5E8;--et-soft:rgba(106,165,232,.14)}
[data-theme="dark"] .et-cortar{--et:#A8B3C4;--et-soft:rgba(168,179,196,.14)}
[data-theme="dark"] .et-fabricar{--et:#E8A548;--et-soft:rgba(232,165,72,.14)}
[data-theme="dark"] .et-instalar{--et:#B594E6;--et-soft:rgba(181,148,230,.14)}
[data-theme="dark"] .et-archivar{--et:#34D670;--et-soft:rgba(52,214,112,.13)}
[data-theme="dark"] .et-retiro{--et:#4FC4C4;--et-soft:rgba(79,196,196,.13)}
/* Los puntitos de cada renglón: copiar el N°, el teléfono o la dirección, y borrar. */
.mas{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;padding:0;border:none;border-radius:50%;background:transparent;color:var(--text3);cursor:pointer}
.mas svg{width:18px;height:18px}
.mas[aria-expanded="true"]{background:var(--card-alt);color:var(--text)}
.menu{position:fixed;z-index:800;min-width:232px;max-width:calc(100vw - 16px);padding:6px;border:1px solid var(--border);border-radius:var(--radius);background:var(--card);box-shadow:var(--shadow-lg)}
.menu[hidden]{display:none}
.menu button{display:flex;align-items:baseline;justify-content:space-between;gap:14px;width:100%;padding:9px 11px;border:none;border-radius:var(--radius-sm);background:none;font-size:13.5px;font-weight:600;color:var(--text);text-align:left;cursor:pointer}
.menu button small{font-size:12px;font-weight:500;color:var(--text3);font-variant-numeric:tabular-nums;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:150px}
.menu button:disabled{color:var(--text3);cursor:default}
.menu .sep{height:1px;margin:5px 4px;background:var(--border-soft)}
.menu .pel{color:var(--red)}
/* Papelera: lista de contratos borrados, cada uno con su botón para recuperarlo */
.pap{margin-top:4px;border:1px solid var(--border);border-radius:var(--radius-sm);max-height:52vh;overflow-y:auto}
.pap-f{display:flex;align-items:center;gap:12px;padding:10px 12px;border-top:1px solid var(--border-soft)}
.pap-f:first-child{border-top:none}
.pap-f>div{flex:1;min-width:0}
.pap-f b{display:block;font-size:14px;color:var(--text);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pap-f small{display:block;margin-top:2px;font-size:12px;color:var(--text3);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pap-f .btn{flex-shrink:0;border-color:var(--gr);color:var(--gr)}
/* Pie de la planilla: la suma de lo que se está viendo, debajo de cada columna */
.pie{border-top:1px solid var(--raya);border-radius:0 0 var(--radius) var(--radius);background:var(--card-alt);font-size:13px;color:var(--text2)}
.pie .q{grid-column:1/6;font-weight:700;color:var(--text)}
.pie .plata{font-weight:700}
/* Sello de VERIFICADO: el contrato tiene adjunto el PDF o Excel del presupuesto. Dorado, como un sello. */
.ver{display:inline-flex;align-items:center;gap:5px;color:var(--gdd);font-size:10.5px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap;vertical-align:middle}
[data-theme="dark"] .ver{color:var(--gd)}
.ver svg{width:16px;height:16px;flex-shrink:0}
.ver .tilde{fill:none;stroke:var(--card);stroke-width:2.3;stroke-linecap:round;stroke-linejoin:round}
.ver[hidden]{display:none}
.f-nom .ver{margin-left:6px;vertical-align:-3px}
.m-cab h3 .ver{margin-left:8px;font-family:'Manrope',sans-serif;vertical-align:2px}
.m-cab h3 .ver svg{width:19px;height:19px}
.c-nro .duda{margin-left:4px;color:var(--amb);font-weight:800;cursor:help}
/* El presupuesto del contrato: el N° lo enlaza con Presupuestos; el archivo lo verifica. */
.pres{margin-top:14px;padding:12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card-alt);font-size:13px;color:var(--text2);line-height:1.5}
.pres>div+div{margin-top:10px;padding-top:10px;border-top:1px solid var(--raya)}
.pres .t{display:block;margin-bottom:3px;font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.pres b{color:var(--text);font-weight:700;overflow-wrap:anywhere}
.pres a{color:var(--text);font-weight:700}
.pres .gris{color:var(--text3)}
.pres .amb{color:var(--amb);font-weight:600}
.pres .lin{display:flex;align-items:center;flex-wrap:wrap;gap:6px 10px}
.pres .lnk{padding:0;border:none;background:none;font:inherit;font-weight:700;color:var(--red);cursor:pointer}
.pres .btn.chico{background:var(--card)}
/* Distintivo: este contrato ya está enlazado con el tablero (y por eso también con el calendario). */
.enl{display:inline-flex;align-items:center;gap:5px;font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3);white-space:nowrap}
.enl svg{width:12px;height:12px;flex-shrink:0}
a.enl{text-decoration:none}
.nota-t a.enl{color:var(--text2);font-weight:800}
a.enl:hover,a.enl:focus-visible{color:var(--text);text-decoration:underline}
/* EL AIRE DEL RECUADRO DEL TABLERO (dueño, 11/12/2026, con la captura del recuadro: "podemos agregar unos milímetros
   estéticos de respiración, milímetros"). Los renglones tenían 5 px de aire y el texto del pie quedaba colgado de
   "Historial del tablero". La medida es una sola: del tope de las mayúsculas a la raya de arriba, y de la línea de
   base a la raya de abajo, 12 px (renglones, fotos, historial y pie; medido con una sonda en el texto, en
   computadora, tablet y celular). El pie lleva su raya, como cada parte del recuadro. Antes de sumarle una parte a
   este recuadro, medirla igual. */
.nota-t .lista-c{margin-top:6px;font-size:12.5px}
.nota-t .lista-c li{padding:8px 0 6px}
.nota-t .lista-c li:last-child{border-bottom:none}
.nota-t .lista-c li span{flex-basis:104px}
/* Las fotos y planos de la ficha del tablero, a la vista en el contrato (dueño, 25/11/2026). Solo mirar. */
.t-fotos{padding:6px 0;border-top:1px solid var(--raya)}
.tf{display:flex;gap:10px;padding:6px 0}
.tf>span{flex:0 0 104px;margin-top:-4px;color:var(--text3);font-size:12px;font-weight:700}
.tf>div{display:flex;flex-wrap:wrap;gap:8px;min-width:0}
.ft{flex:none;width:72px;height:72px;display:flex;align-items:center;justify-content:center;padding:0;overflow:hidden;border:1px solid var(--border);border-radius:8px;background:var(--card);font:inherit;cursor:zoom-in}
.ft img{display:block;width:100%;height:100%;object-fit:cover}
.nota-t a.ft{cursor:pointer;font-size:12.5px;font-weight:800;color:var(--text2);text-decoration:none}
@media(hover:hover){.ft:hover{border-color:var(--text3)}}
@media(max-width:520px){.tf{flex-direction:column;gap:5px}.tf>span{flex-basis:auto;margin-top:0}.t-fotos{padding-top:2px}}
.t-hist{border-top:1px solid var(--raya);padding:8px 0 6px}
.t-hist:last-child,.t-fotos:last-child,.nota-t .lista-c:last-child li:last-child{padding-bottom:0} /* lo último del recuadro: el aire de abajo ya lo pone la caja */
.t-hist summary{cursor:pointer;font-weight:700;color:var(--text);font-size:12.5px}
.t-hist .e{margin-top:9px;color:var(--text)}
.t-hist .i{display:flex;justify-content:space-between;gap:12px;padding:3px 0 3px 10px;font-size:12px}
.t-hist .i span:last-child{flex-shrink:0;color:var(--text3)}
.t-pie{padding-top:8px;border-top:1px solid var(--raya);font-size:12px;color:var(--text3)}
.t-txt+.t-fotos,.t-txt+[data-hist-arch]>.t-hist{margin-top:6px}
.tab small .enl{vertical-align:-1px}
.enl.roto{color:var(--text3)}
.nota-t.rota .enl.roto{color:var(--red)}
.nota-t .lnk{border:none;background:none;padding:0;font:inherit;font-weight:700;color:var(--red);text-decoration:underline;cursor:pointer}
.nota-t .enl{white-space:normal;margin-bottom:3px}
.tab .fila-e{display:flex;align-items:center;flex-wrap:wrap;gap:6px 8px;max-width:100%}
/* La nota en las tarjetas (tablet y celular): una cita con su filete, igual que en el tablero */
.f-nota{display:none}
.prueba-t{display:inline-block;margin-left:6px;padding:1px 7px;border-radius:999px;background:var(--amb-soft);color:var(--amb);font-size:10px;font-weight:800;letter-spacing:.06em;vertical-align:middle}
.vacio{padding:48px 20px;text-align:center;color:var(--text2);font-size:14.5px;line-height:1.6}
.vacio h2{font-family:'Fraunces',serif;font-size:24px;font-weight:600;color:var(--text);margin-bottom:6px}
.vacio .btns-v{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:18px}
.error{padding:14px 16px;border-radius:var(--radius);background:var(--red-soft);color:var(--red);font-weight:600;margin-bottom:16px}
.error[hidden]{display:none}

/* === VENTANA === */
.modal-bg{position:fixed;inset:0;background:rgba(10,9,7,.55);display:none;align-items:center;justify-content:center;padding:16px;z-index:900}
.modal-bg.show{display:flex}
.modal{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-lg);--mp:26px;padding:var(--mp);max-width:660px;width:100%;max-height:calc(100vh - 32px);overflow-y:auto}
.modal.chica{max-width:440px}
/* La foto en grande: una capa encima de la ventana del contrato, que queda como estaba debajo. */
.visor-bg{position:fixed;inset:0;z-index:950;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(10,9,7,.8)}
.visor-bg[hidden]{display:none}
.visor{display:flex;flex-direction:column;max-width:100%;max-height:100%;overflow:hidden;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-lg)}
.v-cab{display:flex;align-items:center;gap:12px;padding:10px 10px 10px 18px}
.v-cab div{flex:1;min-width:0}
.v-cab b{display:block;font-family:'Fraunces',serif;font-size:17px;font-weight:600;line-height:1.25;color:var(--text)}
.v-cab span{display:block;font-size:12.5px;color:var(--text3)}
.v-b{flex:none;width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;padding:0;border:1px solid var(--border);border-radius:50%;background:var(--card);font:inherit;font-size:17px;line-height:1;color:var(--text);cursor:pointer}
@media(hover:hover){.v-b:hover{border-color:var(--text3)}}
.v-img{flex:1;min-height:0;display:flex;align-items:center;justify-content:center;background:var(--card-alt)}
.v-img img{display:block;max-width:100%;max-height:calc(100vh - 168px);object-fit:contain}
.v-pie{display:flex;align-items:center;justify-content:center;gap:16px;padding:10px 14px}
.v-pie a{font-size:13.5px;font-weight:700;color:var(--text)}
.modal h3{font-family:'Fraunces',serif;font-size:22px;font-weight:600;line-height:1.25;margin-bottom:6px;overflow-wrap:anywhere}
.m-cab{display:flex;align-items:flex-start;gap:12px;margin-bottom:14px}
.m-cab>div{flex:1;min-width:0}
.m-cab h3{margin-bottom:2px}
.m-sub{font-size:12.5px;color:var(--text3)}
.m-sub span{white-space:nowrap} /* si el renglón no entra, se corta entre un dato y otro, no en el medio de "cargado el jue 10/12" */
.m-cab .etapa{margin-top:3px;flex-shrink:0;min-width:0}
/* Total, cobrado y saldo: siempre arriba, se recalculan mientras se escribe */
/* LAS CAJAS DE LA VENTANA SON TODAS IGUALES (pasada del 11/12/2026): mismo borde, misma esquina (la de los campos) y
   12 px de aire a los costados, que es también el aire de adentro de un campo. Así todo lo que está adentro de un
   borde, sea un campo o una caja, empieza a escribir en la misma línea vertical. Antes esta caja tenía la esquina
   más redonda, la del tablero no tenía borde y cada una tenía su aire: 14, 12 y 14 px. */
.m-res{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--border);overflow:hidden}
.m-res>div{min-width:0;padding:11px 12px 12px;background:var(--card-alt)}
.m-res .t{font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.m-res b{display:block;margin-top:5px;font-family:'Fraunces',serif;font-size:18px;font-weight:600;line-height:1.3;color:var(--text);font-variant-numeric:lining-nums tabular-nums;overflow-wrap:anywhere}
.m-res b.nada{color:var(--text3)}
.m-res b.debe{color:var(--text)}
.m-res b.ok{color:var(--gr)}
/* Un monto es una pieza: "$ 2.150.000" no se parte entre el signo y el número (en el celular pasaba con todo total
   de un millón o más). Si no entra en su caja, los tres números se achican juntos hasta que entra: resAjustar().
   Si ni así, se parte como antes (.parte). */
.m-res b span{white-space:nowrap}
.m-res.parte b span{white-space:normal}
/* Notas: acá van los detalles del contrato. Un campo como los demás, más alto (antes era una caja ámbar). */
.campo.notas textarea{min-height:104px;padding:12px;font-size:14.5px;line-height:1.55;resize:vertical}
/* El texto de ejemplo de un campo también es texto y también se mide: el navegador le ponía un gris neutro, fuera de
   la paleta, que sobre el fondo oscuro daba 4,0 a 1, y el de "Notas" iba al 80 % (3,6 a 1). Va en el gris cálido del
   sistema y en letra más fina que lo escrito, para que no se lea como un dato cargado. */
input::placeholder,textarea::placeholder{color:var(--text3);opacity:1;font-weight:400}
.modal .bajada{font-size:13px;color:var(--text2);line-height:1.5;margin-bottom:14px}
/* LAS SECCIONES DE LA VENTANA (dueño, 11/12/2026: "mejorar estética de separación de secciones dentro de la ficha,
   sin hacerlo exageradamente, sin hacer una ficha infinita tampoco; cuidar ese orden y confort visual que el ojo
   humano pide"). El título de cada sección lleva su raya al costado, en el mismo renglón, y todo el aire va arriba
   (30 px, el doble de lo que separa un campo del siguiente): el ojo encuentra el título en el margen y la raya le
   dice hasta dónde llega el corte. Antes la raya iba sola en su renglón, con casi el mismo aire arriba (24) que
   abajo (18), y no se leía de quién era; además gastaba un renglón por sección. Así separa más y la ventana mide
   menos (unos 13 px menos por sección). La raya es la misma de la planilla (--raya): lo que separa se tiene que
   ver (regla del 20/11/2026; la primera medía 1,19 a 1). */
.modal h4{display:flex;align-items:center;gap:14px;margin:30px 0 0;font-family:'Fraunces',serif;font-size:17px;font-weight:600;line-height:1.3;color:var(--text)}
.modal h4::after{content:'';flex:1;height:1px;background:var(--raya)}
.campo{display:block;margin-top:14px;font-size:12px;font-weight:700;color:var(--text2)}
.campo i{font-style:normal;font-weight:500;color:var(--text3)}
.campo i a{color:var(--gr);font-weight:700;text-decoration:none}
.campo i[hidden]{display:none}
.campo input,.campo select,.campo textarea{display:block;width:100%;margin-top:6px;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text);font-family:inherit;font-size:15px;font-weight:500;outline:none}
.campo textarea{resize:vertical;min-height:64px;line-height:1.45}
/* Un campo de texto, un desplegable y una fecha miden lo mismo. Sin esto el navegador les da 43 y 45 px, y lado a lado
   (Monto, Cómo y Fecha, en el recuadro de la plata) el borde de abajo no coincidía. Los botones de opción (Factura,
   Muebles, Pileta) miden lo mismo que los campos: antes eran 5 px más bajos, salvo los de "Se retira". */
.campo input,.campo select{min-height:45px}
/* Los desplegables se dibujan como los campos: el navegador les corría el texto 4 px a la derecha y les ponía su
   propia flecha, distinta en cada equipo. La flecha va en el color de los rótulos. */
.campo select{-webkit-appearance:none;appearance:none;padding-right:34px;text-overflow:ellipsis;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 8'%3E%3Cpath d='M1.5 1.5 6 6l4.5-4.5' fill='none' stroke='%235A4A35' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 13px center;background-size:11px auto}
[data-theme="dark"] .campo select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 8'%3E%3Cpath d='M1.5 1.5 6 6l4.5-4.5' fill='none' stroke='%23C4B596' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")}
/* Las fechas: el texto empieza donde empieza el de los demás campos, y en oscuro el ícono del calendario se ve (era negro sobre negro). */
.campo input[type=date]::-webkit-datetime-edit,.campo input[type=date]::-webkit-datetime-edit-fields-wrapper{padding:0}
.campo input[type=date]::-webkit-datetime-edit{margin-left:-1px} /* cada parte de la fecha (día, mes, año) trae 1 px propio */
[data-theme="dark"] .campo input[type=date]{color-scheme:dark}
.campo input[type=date]::-webkit-calendar-picker-indicator{opacity:.7;cursor:pointer} /* el ícono, con el peso de la flecha de los desplegables */
.campo input:focus,.campo select:focus,.campo textarea:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
.campo input[readonly]{background:var(--card-alt);color:var(--text2)}
.campo[hidden]{display:none}
/* "Se retira" al lado de la dirección (dueño, 4/12/2026: contiguo, pero cuidando el microdetalle): sus botones miden
   lo mismo que el campo de al lado. En la computadora un campo de texto es 3 px más alto que un botón de opción; lado a
   lado, se notaba. No va un número fijo, que dependería de la letra: los dos controles (el selector y el campo de al
   lado) se estiran al alto del renglón, así que miden igual gane cual gane. Con la tipografía sin cargar el botón es el
   más alto, y también quedan parejos (medido). Hasta el 15/12/2026, con "Sí" la dirección se escondía (.campo.oculto). */
.campo.junto,.campo.junto+.campo{display:flex;flex-direction:column}
.campo.junto .opc,.campo.junto+.campo input{flex:1 0 auto}
/* La cotización, a plomo con los tres campos de arriba (pasada del 11/12/2026; antes medía 220 px y no terminaba
   donde terminaba nada): la de un pago mide lo que una columna y termina donde termina "Monto"; la de la seña,
   que lleva sus dos botones adelante, llega hasta el borde y termina donde termina "Fecha". */
.campo.cot input{max-width:calc((100% - 32px)/3)}
.pista{margin-top:8px;font-size:12.5px;color:var(--text3)}
.pista .lnk{background:none;border:none;padding:0;font:inherit;font-weight:700;color:var(--text2);text-decoration:underline;cursor:pointer}
.pista .lnk[hidden]{display:none}
.pista.baja{color:var(--amb);font-weight:600}
.pista[hidden]{display:none}
#pCot[hidden]{display:none} /* el pago que va al dólar del contrato no pide cotización: el campo no está */
/* Entre las dos columnas, 16 px: el doble de lo que separa dos botones de una misma opción (8). Con 12 px, "Factura"
   y "Muebles colocados", lado a lado, se leían como una sola fila de cinco botones. */
.dos{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:0 16px}
/* Tres campos en un renglón: monto, selector y fecha (la seña y "Nuevo pago", que quedan a plomo uno con otro).
   Miden lo mismo los tres (diseño del dueño, 11/12/2026: tercios iguales). La columna del medio tiene que mostrar
   entera su opción más larga, "Punto de venta" (dueño, 8/12/2026): por eso no baja de 176 px, que es lo que mide en
   la computadora. Solo pasa en una tablet angosta o un teléfono acostado (de 640 a 675 px), y ahí los otros dos se
   reparten el resto. Medido en catorce anchos: a la opción más larga le sobran 11 px o más (19 en la computadora). */
.tres{display:grid;grid-template-columns:minmax(0,1fr) minmax(176px,1fr) minmax(0,1fr);gap:0 16px}
.opc{display:flex;gap:8px;margin-top:6px}
.opc button,.modos button{flex:1;min-height:45px;padding:10px 6px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);font-size:13.5px;font-weight:600;color:var(--text2);cursor:pointer}
.opc button.on,.modos button.on{background:var(--dk);border-color:var(--dk);color:var(--cr)}
[data-theme="dark"] .opc button.on,[data-theme="dark"] .modos button.on{background:var(--gd);border-color:var(--gd);color:#1A1816}
.opc button:disabled,.modos button:disabled{cursor:default;opacity:.75}
/* La cotización de la seña, con sus dos caminos (dueño, 8/12/2026: "debo tener 2: tomar día automático, cotización
   dólar manual"): los dos botones, escritos igual que los demás botones de opción de la ventana, y al lado el campo
   con el número. Los tres en un renglón, del mismo alto; en el celular el campo baja y ocupa todo el ancho. */
.cot-f{display:flex;flex-wrap:wrap;gap:8px;align-items:stretch;margin-top:6px}
.cot-f .modos{display:flex;gap:8px;flex:0 0 auto}
.cot-f .modos button{flex:0 0 auto;padding:10px 14px;white-space:nowrap;font-family:inherit}
.campo.cot .cot-f input{flex:1 1 120px;width:auto;min-width:120px;max-width:none;margin-top:0}
/* En el celular los dos botones ocupan el renglón; en un teléfono muy angosto (320 px) no entran lado a lado con su
   texto entero: ahí "Manual" baja al renglón siguiente en lugar de salirse del recuadro. */
@media(max-width:639px){.cot-f .modos{flex:1 1 100%;flex-wrap:wrap}.cot-f .modos button{flex:1 1 0}.campo.cot input{max-width:none}.campo.cot .cot-f input{flex:1 1 100%}}
.nota-t{margin-top:14px;padding:12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card-alt);font-size:12.5px;color:var(--text2);line-height:1.5}
.nota-t a{color:var(--text);font-weight:700}
.nota-t[hidden]{display:none}
/* === PLATA: la caja de cobros y el recuadro para registrar ===
   10/12/2026 · Dueño: "queremos algo claro, que no confunda; estético; organizado. Pensaba hacer de la seña algo que se
   guarda y se registra tipo el agregamiento de pago, no algo como que se pone y se deja así". Tres partes: los
   totales, los cobros (un renglón por cobro, la seña primero) y un solo recuadro para registrar lo que sigue.
   11/12/2026 · LA FORMA ES DEL DUEÑO. Había pedido que la barra y los renglones no quedaran "amuñuñados"; después de
   varias tandas de propuestas trajo un archivo propio: "creo que esto es lo que quiero; pulir micro micro detalles,
   pero es esto"; "procesarlo y adaptarlo". De ese archivo sale la forma:
     - los cobros van en UNA CAJA: arriba, el resumen (en su archivo, dos columnas espejadas, "Cobrado" y "Falta";
       desde el 12/12/2026, tres celdas, "Total", "Cobrado" y "Falta", y en el celular tres renglones: ver "EL RESUMEN,
       EN TRES CELDAS", más abajo);
       después la barra, que es la raya que separa el resumen de la lista; después, un renglón por cobro;
     - cada renglón tiene cinco columnas que miden lo mismo en todos: qué es, el día, el detalle, el monto y el botón.
       La seña lleva el lápiz (editar) y los pagos la cruz (borrar): dos botones del mismo tamaño;
     - el recuadro para registrar: el título, los tres campos y, al pie, la aclaración a la izquierda y el botón a la
       derecha.
   11/12/2026, MÁS TARDE · LA ESCALA ES LA DE LA VENTANA. Su archivo era una muestra suelta, con medidas propias (cajas
   con 20 px de aire y esquina de 12, 24 px entre bloques, números de 22, renglones de 60, botón de 44), y la primera
   adaptación las había dejado adentro de una ventana que tiene otras. Al verla publicada: "quedó 0 cohesiva con el
   resto de la ficha: tamaños que no son proporcionales, letra y demás; perdió elegancia, microdetallismo, simetría
   perfecta, espacios y respiros al pelo"; "si bien la estructura me encantó, la gigantetud, no solo la gigantetud
   sino la desproporción con el resto de la ficha, fue lo que me pareció grotesco, perdiendo la elegancia, esa
   compactación simétrica estética extremadamente ordenada". LA FORMA NO CAMBIÓ; CADA MEDIDA SALE DE UNA QUE LA
   VENTANA YA TIENE (cuál, lo eligió quien lo hizo; está en el decision log):
     - las dos cajas son las cajas de la ventana: borde de 1 px, esquina de 6 y 12 px de aire. Lo escrito empieza a
       13 px del borde de afuera, que es donde escribe cualquier campo, y termina a 13 px del otro borde;
     - de un bloque al siguiente, 14 px, como de un campo al siguiente;
     - el resumen se escribe como la franja de arriba de la ventana (Total, Cobrado y Saldo): el mismo rótulo y el
       mismo número, en la letra de los títulos (y desde el 12/12/2026 tiene también su forma: tres celdas);
     - un renglón de cobro mide 44 px (un campo mide 45): la letra lleva 12 px de aire arriba y abajo, que es el
       aire de las cajas. Todo el renglón va en letra de 14 px. El primero y el último llevan 7 px más afuera, para
       que su botón quede a 14 de la barra y del borde (12/12/2026, "el respiro contra la barra", más abajo);
     - la barra mide 4 px, como la de cada renglón de la planilla;
     - el lápiz y la cruz miden 30 px, como el botón de los tres puntos de la planilla;
     - los botones del recuadro miden lo que "Subir PDF o Excel", el otro botón que va adentro de una caja de la
       ventana (33 px): un escalón menos que "Guardar" (38), que guarda el contrato entero.
   Todos los altos son números enteros: con medios puntos, en una pantalla común una raya queda a un punto de
   distancia distinta de un renglón a otro.
   Las rayas entre un cobro y otro van en --raya, como en la planilla: lo que separa se tiene que ver (regla del
   20/11/2026). La pista de la barra va en --border. Una sola barra para todo el contrato, como siempre. */
.cobros{--cb-p:12px;margin-top:14px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);overflow:hidden}
/* EL RESUMEN, EN TRES CELDAS (dueño, 12/12/2026). Con la captura de un contrato ("Cobrado 4 %", debajo la plata, y
   "Falta", con lo mismo en dólares): "no está nada mal, pero como que para el ojo le cuesta posicionarse"; "si hacemos
   un total, cobrado, falta sería lo más conveniente visualmente, manteniendo elegancia, simetría, diseño, estructura,
   microdetalles, respiraciones justas". El número grande de la izquierda era un porcentaje y el de la derecha, plata,
   y el total no estaba. Vio seis versiones y eligió esta: "fue el que me cautivó". Es la forma de la franja de arriba
   de la ventana (Total, Cobrado, Saldo): tres celdas, con una raya entre una y otra que va de la caja a la barra.
   Cada celda escribe como escribía cada columna: el rótulo, el monto en la letra de los títulos y, debajo, el renglón
   chico (el porcentaje en "Cobrado"; lo mismo en la otra moneda en "Total" y en "Falta"). Las tres escriben desde la
   izquierda, como allá. El aire es el de las celdas de la franja: 12 px a los costados, 11 arriba y 12 abajo; con el
   alto de los renglones, de la letra a cada borde quedan unos 14 px. Las rayas van en --raya, como las de la lista:
   lo que separa se tiene que ver (regla del 20/11/2026). En la computadora y en la tablet las tres miden lo mismo.
   En el celular van en tres renglones (.renglones, más abajo). */
.cob-res{display:grid;grid-template-columns:repeat(3,minmax(0,1fr))}
.cob-c{display:flex;flex-direction:column;align-items:flex-start;min-width:0;padding:11px var(--cb-p) 12px}
.cob-c+.cob-c{border-left:1px solid var(--raya)}
.cob-rot{font-size:10px;line-height:14px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.cob-v{margin-top:5px;font-family:'Fraunces',serif;font-size:18px;line-height:24px;font-weight:600;color:var(--text);font-variant-numeric:lining-nums tabular-nums}
.cob-v.ok{color:var(--gr)}
.cob-v.gris{color:var(--text3)}
.cob-s{margin-top:2px;font-size:12.5px;line-height:18px;font-weight:500;color:var(--text3);font-variant-numeric:tabular-nums}
/* Un monto es una pieza: no se parte entre el signo y el número. Dos montos ("USD 500 + $ 300.000") se cortan entre uno y otro. */
.cob-v span,.cob-s span{display:inline-block;white-space:nowrap}
/* Un número que todavía no es el del contrato (se está pidiendo su dólar) guarda su lugar sin verse: cuando llega,
   no salta nada. */
.cob-v.espera,.cob-s.espera{visibility:hidden}
/* Si algo no entra en su celda (cobAjustar): primero, cada monto en su renglón (.parte). Si ni así, Total, Cobrado y
   Falta van en tres renglones (.renglones), que es como van siempre en el celular. Mismo día, al pedir el total escrito
   como lo que falta: en un celular, con un renglón chico debajo de cada monto, las tres celdas solo entraban con los
   números más chicos que los de la franja de arriba, y apiladas medían 242 px ("cuidar la elegancia; cuidado con lo
   grotesco, desproporcionado"). Cada renglón lleva el rótulo, el monto y, a la derecha, el renglón chico; los montos
   van a la derecha de su columna, uno debajo del otro, como en una cuenta, y en su tamaño, el de la franja. Entre
   renglón y renglón no hay raya (las rayas son de la lista de abajo): 6 px, que con el alto de la letra dejan entre
   uno y otro el mismo aire que hay arriba y abajo. Si ni así, una celda debajo de la otra (.apila), con la raya
   arriba en lugar de al costado. */
.cob-res.parte .cob-v span,.cob-res.parte .cob-s span{display:block}
.cob-res.renglones{grid-template-columns:auto auto minmax(0,1fr);column-gap:14px;row-gap:6px;padding:11px var(--cb-p) 12px}
.cob-res.renglones .cob-c{display:grid;grid-column:1/-1;grid-template-columns:subgrid;align-items:baseline;padding:0;border:0}
.cob-res.renglones .cob-v,.cob-res.renglones .cob-s{margin-top:0;text-align:right}
.cob-res.apila{grid-template-columns:minmax(0,1fr)}
.cob-res.apila .cob-c+.cob-c{border-left:0;border-top:1px solid var(--raya)}
/* La barra es la raya que separa el resumen de la lista: va de borde a borde, sin esquinas. */
.avance.cob-b{margin:0;border-radius:0}
.avance.cob-b i{border-radius:0}
.cob-raya{height:1px;background:var(--raya)} /* sin total, o si el porcentaje no se puede decir: la raya sola */
.pagos{margin:0}
/* El respiro contra la barra. 12/12/2026 · Dueño, con la captura de un contrato pagado: "¿no le darías al primer
   registro seña un respiro de espacio contra la barra de arriba? Son esos microdetalles de amuñuñamiento que no me
   gustan". El botón se sale 5 px del renglón (.pago .ac): en el primer cobro quedaba a 7 px de la barra, que mide 4 y
   es lo más fuerte de la caja, y en el último a 7 del borde. Con 12 (el aire de las cajas) pidió "un pelito más de
   respiro": el primero y el último llevan 7 px afuera y el botón queda a 14 de la barra y a 14 del borde, lo que hay
   en la ventana de un campo al siguiente. El renglón sigue midiendo 44. Entre un cobro y otro no cambia nada. Sin
   cobros no hay botón (.nada) y no lo lleva. En el celular, no: ahí el botón va al medio de dos renglones y ya queda
   a 15 px o más (bloque del celular). */
.pago:first-child{margin-top:7px}
.pago:last-child{margin-bottom:7px}
/* Un renglón por cobro. Las columnas de "qué es" y del día miden lo que su texto más ancho más 14 px ("Pago", 31;
   "mar 00/00", 70): con los 14 px que separan las columnas, de una a la otra quedan 28, y del monto al botón, 14.
   Las partes se apoyan arriba y todas miden un renglón de 20 px: quedan en la misma línea de apoyo y, si el detalle
   pide dos renglones, el día, el monto y el botón se quedan en el primero. */
.pago{display:grid;grid-template-columns:44px 84px minmax(0,1fr) auto 30px;grid-template-areas:"tp fe det m ac";align-items:start;column-gap:14px;padding:12px var(--cb-p)}
.pago+.pago{border-top:1px solid var(--raya)}
.pago .qf{display:contents} /* en la computadora, "qué es" y el día son dos columnas; en el celular van juntos en un renglón */
/* "Seña" y "Pago" van en letra de 10 px al lado del día, de 14. Su caja mide lo mismo que la del día (3 + 17 = 20) y
   con esos 3 px arriba apoyan en la misma línea que el día, el detalle y el monto. */
.pago .tp{grid-area:tp;padding-top:3px;font-size:10px;line-height:17px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
.pago .fe{grid-area:fe;font-size:14px;line-height:20px;font-weight:700;color:var(--text);white-space:nowrap;font-variant-numeric:tabular-nums}
.pago .det{grid-area:det;display:flex;flex-wrap:wrap;align-items:center;gap:0 8px;min-width:0;font-size:14px;line-height:20px;font-weight:500;color:var(--text2)}
.pago .det>span{min-width:0;overflow-wrap:anywhere}
.pago .det .mo{display:inline-block;max-width:100%} /* un monto baja entero al renglón siguiente */
/* "Falta cómo se pagó": lo que pide una acción va en ámbar. Es lo mismo que marca Control. Mide lo que el renglón. */
.pago .aviso{flex:none;display:inline-flex;align-items:center;min-height:20px;padding:0 7px;border-radius:var(--radius-sm);background:var(--amb-soft);color:var(--amb);font-size:12px;line-height:16px;font-weight:700;white-space:nowrap}
.pago .m{grid-area:m;font-size:14px;line-height:20px;font-weight:700;color:var(--text);white-space:nowrap;text-align:right;font-variant-numeric:tabular-nums}
/* El botón va centrado en el primer renglón y se sale 5 px por arriba y por abajo: el alto del renglón lo pone la
   letra, haya botón o no (la seña que se está editando no lo lleva). */
.pago .ac{grid-area:ac;display:flex;justify-content:flex-end;align-items:center;height:20px}
.pago .ic{position:relative;flex:none;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;padding:0;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text2);cursor:pointer}
.pago .ic svg{width:14px;height:14px;pointer-events:none}
.pago .ic:disabled{opacity:.5;cursor:default}
.pagos .nada{padding:12px var(--cb-p);font-size:13.5px;line-height:20px;color:var(--text3)}
/* EL RECUADRO PARA REGISTRAR. Lleva el fondo suave, como las demás cajas de la ventana, para leerse como una cosa
   aparte de los campos del contrato: lo de adentro se guarda con su propio botón. Arriba lleva 2 px menos que a los
   costados: el renglón del título trae su propio aire, y de la letra al borde quedan 15 px, como en la caja del
   presupuesto. Abajo, del botón al borde, 12, y del botón a los campos, otros 12. */
.reg{--cb-p:12px;margin-top:14px;padding:10px var(--cb-p) var(--cb-p);border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card-alt)}
.reg[hidden],.reg-b[hidden],.reg-n[hidden],.reg-q[hidden],.reg-nota[hidden],.reg .lnk[hidden],.reg .btn[hidden]{display:none}
.reg-t{display:flex;align-items:baseline;justify-content:space-between;gap:12px}
.reg-t b{font-size:14px;line-height:20px;font-weight:700;color:var(--text)}
.reg-n{font-size:12.5px;line-height:20px;color:var(--text3);text-align:right}
.reg .lnk{background:none;border:none;padding:0;font:inherit;font-size:12.5px;font-weight:700;color:var(--text2);text-decoration:underline;cursor:pointer}
.reg .lnk.pel{color:var(--red)}
.reg .lnk:disabled{opacity:.6;cursor:default}
.reg .tres{margin-top:10px}
.reg .tres>.campo{margin-top:0}
.campo.cot.en-nota{display:none} /* el pago va al dólar del contrato: lo dice la aclaración del pie (pNota) */
/* Corrigiendo un pago, el pie lleva "Quitar el pago" a la izquierda: la aclaración del dólar sube a su propio renglón. */
.reg-b.con-nota .reg-nota{order:-1;flex-basis:100%;max-width:none;margin-right:0}
/* El pie: lo que aclara o lo que borra, a la izquierda; los botones, a la derecha (como el pie de la ventana). */
.reg-b{display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:10px;margin-top:12px}
.reg-nota{flex:1 1 240px;max-width:380px;margin-right:auto;font-size:12.5px;line-height:18px;color:var(--text2)}
.reg-nota b{font-weight:700;color:var(--text)}
.reg-q{display:inline-flex;flex-wrap:wrap;align-items:center;gap:4px 16px;margin-right:auto}
/* Los botones del recuadro miden lo que el otro botón que va adentro de una caja de la ventana ("Subir PDF o Excel",
   .btn.chico): 33 px de alto, letra de 12,5 y 12 px a los costados. Los del pie de la ventana ("Guardar", 38 px)
   quedan un escalón arriba: guardan el contrato entero. El alto va escrito, y el fondo es blanco porque el recuadro
   es crema. */
.reg-b .btn{display:inline-flex;align-items:center;justify-content:center;min-height:33px;padding:0 12px;font-size:12.5px;background:var(--card)}
.reg-b .btn.pri{background:var(--dk)}
[data-theme="dark"] .reg-b .btn.pri{background:var(--gd)}
.reg-b .btn:disabled{opacity:.6;cursor:default}
.lista-c{margin:4px 0 0;padding:0;list-style:none;font-size:13.5px;color:var(--text2);line-height:1.5}
.lista-c li{display:flex;gap:10px;padding:7px 0;border-bottom:1px solid var(--raya)}
.lista-c li span{flex:0 0 118px;color:var(--text3);font-size:12px;font-weight:700}
.lista-c li b{color:var(--text);font-weight:600;min-width:0;overflow-wrap:anywhere;white-space:pre-line} /* la nota del tablero se lee con sus renglones (los automáticos van uno debajo del otro) */
.modal .btns{display:flex;align-items:center;gap:10px;justify-content:flex-end;position:sticky;bottom:calc(-1*var(--mp));z-index:1;background:var(--card);margin:16px calc(-1*var(--mp)) calc(-1*var(--mp));padding:14px var(--mp) var(--mp);border-radius:0 0 var(--radius) var(--radius)}
.modal .btns button{padding:9px 16px;border-radius:var(--radius-sm);font-size:13.5px;font-weight:700;cursor:pointer;border:1px solid var(--border);background:var(--card)}
/* El pie de la ventana del contrato: los botones con un aviso arriba. Es el pie el que queda fijo, no los botones. */
/* El pie queda fijo abajo mientras la ventana se desliza: lleva su raya arriba, de borde a borde, para que lo que pasa
   por debajo se corte en una línea y no en el aire (pasada del 11/12/2026). Las rayas de las secciones no llegan a
   los bordes; esta sí: es el marco de la ventana, no una sección. */
.modal .m-pie{position:sticky;bottom:calc(-1*var(--mp));z-index:1;background:var(--card);margin:24px calc(-1*var(--mp)) calc(-1*var(--mp));padding:0 var(--mp);border-top:1px solid var(--raya);border-radius:0 0 var(--radius) var(--radius)}
.modal .m-pie .btns{position:static;margin:0;padding:16px 0 20px;background:none;border-radius:0}
.modal .m-pie .pista{margin:0;padding-top:12px;line-height:1.45}
/* LA CONFIRMACIÓN de un dato que cambia también en la ficha del tablero (dueño, 11/12/2026: "siempre con confirmación").
   Va en el pie, arriba de los botones: es lo que va a hacer "Confirmar". En ámbar porque pide una acción; lo que cambia
   se lee en letra común: lo que decía, una flecha y lo que pasa a decir. Mismas medidas que las demás cajas de la
   ventana (borde de 1 px, esquina de 6 y 12 px de aire). */
.conf{padding:12px;border:1px solid color-mix(in srgb,var(--amb) 28%,var(--amb-soft));border-radius:var(--radius-sm);background:var(--amb-soft);font-size:12.5px;line-height:1.5;color:var(--text)}
.conf[hidden]{display:none}
.conf>b{display:block;color:var(--amb);font-weight:700}
.conf ul{list-style:none;margin:6px 0 0;padding:0}
.conf li{display:flex;gap:10px;padding:2px 0}
.conf li>span{flex:0 0 66px;color:var(--text2);font-size:12px;font-weight:700}
.conf li>div{min-width:0;overflow-wrap:anywhere}
.conf li i{font-style:normal;color:var(--text2)}
.conf li b{font-weight:700}
.modal .m-pie .conf{margin-top:12px}
/* En un celular angosto (menos de 390 px) "Confirmar" es más ancho que "Guardar" y mandaba "Borrar contrato" a dos
   renglones: el pie crecía y los botones se corrían justo cuando hay que tocarlos. Con 7 px a los costados y 6 entre
   ellos, los tres entran en un renglón desde 360 px, digan "Guardar" o "Confirmar" (medido en 360, 375 y 389). */
@media(max-width:389px){.modal .m-pie .btns{gap:6px}.modal .m-pie .btns button:not(.izq){padding-left:7px;padding-right:7px}}
.modal .btns .ok{background:var(--dk);color:var(--cr);border-color:var(--dk)}
[data-theme="dark"] .modal .btns .ok{background:var(--gd);color:#1A1816;border-color:var(--gd)}
.modal .btns .ok.peligro,[data-theme="dark"] .modal .btns .ok.peligro{background:var(--red);border-color:var(--red);color:#fff}
.modal .btns .izq{margin-right:auto;margin-left:-5px;border-color:transparent;color:var(--red);padding-left:4px;padding-right:4px;text-align:left} /* -5: "Borrar contrato" empieza donde empieza todo lo demás */
.modal .btns .izq-n{margin-right:auto}
.modal .btns button:disabled{opacity:.6;cursor:default}
/* pre-line: un aviso del servidor puede traer renglones (dos teléfonos, uno debajo del otro, para compararlos
   dígito por dígito: por eso las cifras van todas del mismo ancho) */
.m-err{margin-top:12px;padding:9px 12px;border-radius:var(--radius-sm);background:var(--red-soft);color:var(--red);font-size:13px;font-weight:600;line-height:1.5;white-space:pre-line;font-variant-numeric:tabular-nums}
.m-err[hidden]{display:none}
.toast{position:fixed;left:50%;top:calc(14px + env(safe-area-inset-top));transform:translateX(-50%);z-index:950;max-width:calc(100vw - 32px);padding:11px 18px;border-radius:999px;background:var(--dk);color:var(--cr);font-size:13.5px;font-weight:600;box-shadow:var(--shadow-lg);opacity:0;pointer-events:none;transition:opacity .2s}
.toast.show{opacity:1}
[data-theme="dark"] .toast{background:var(--gd);color:#1A1816}
@media(hover:hover){
  .fila:hover{background:var(--gd-soft)}
  .mas:hover{background:var(--card-alt);color:var(--text)}
  .menu button:not(:disabled):hover{background:var(--card-alt)}
  .menu .pel:hover{background:var(--red-soft)}
  .btn:hover,.mes button:not(:disabled):hover,.f-btn:hover{border-color:var(--gd)}
  .f-op:not(.on):hover{background:var(--card-alt);color:var(--text)}
  .f-quitar:hover{color:var(--text)}
  .cab button:hover{color:var(--text)}
  .f-sub .tel:hover{color:var(--gr);text-decoration:underline}
  .pago .ic:hover{border-color:var(--text3);color:var(--text)}
  .pago .ic.bor:hover{border-color:color-mix(in srgb,var(--red) 45%,var(--border));background:var(--red-soft);color:var(--red)}
  .reg .lnk:hover{color:var(--text)}
  .reg .lnk.pel:hover{color:var(--red)}
}
a,button,.toggle{-webkit-tap-highlight-color:transparent;touch-action:manipulation}
a:focus-visible,button:focus-visible,summary:focus-visible,.toggle:focus-visible,.fila:focus-visible{outline:2px solid var(--gd);outline-offset:2px}
@media(max-width:1099px),(pointer:coarse){
  .toggle{width:54px;height:30px}
  .toggle::after{top:3px}
  .logout-link{width:44px;height:44px;opacity:.7}
  .logout-link svg{width:16px;height:16px}
  /* Desde el 17/12/2026 lo que se toca en la página mide 44, como en el tablero; la computadora con mouse no cambia.
     La ventana del contrato no se tocó: sus medidas son las que se midieron con el dueño. */
  .toggle::before{content:'';position:absolute;left:50%;top:50%;width:max(100%,44px);height:44px;transform:translate(-50%,-50%)} /* claro/oscuro: mide 30 de alto y se toca en 44 */
  .h-tabs a{min-height:44px;display:flex;align-items:center}
  #bsLinea{min-height:44px;position:relative} /* quién está trabajando (lo dibuja el menú común: acá solo se le da el alto del dedo) */
  #bsLinea::after{content:'';position:absolute;top:0;bottom:0;right:-7px;width:max(100%,44px)} /* y el ancho: el círculo mide 26 o 32 y se toca en 44, sin correrse; a la derecha crece hasta 7, y el interruptor está a 8 */
  #lista .btn.chico,#avisoP .btn.chico,#avisoS .btn.chico{min-height:44px}
  /* Los "···" de cada contrato y los títulos que ordenan la planilla: se dibujan igual y se tocan en 44. */
  .mas,.cab button{position:relative}
  .mas::after{content:'';position:absolute;inset:-2px}
  .cab button::after{content:'';position:absolute;inset:-14px -6px}
}
@media(max-width:1099px){
  .header{padding:12px max(14px,env(safe-area-inset-right)) 12px max(14px,env(safe-area-inset-left))}
  .header .h-right>span{display:none}
  .h-tabs{padding:0 8px;scrollbar-width:none}
  .h-tabs::-webkit-scrollbar{display:none}
  .h-tabs a{padding:12px 12px}
  .wrap{padding:16px max(12px,env(safe-area-inset-right)) calc(60px + env(safe-area-inset-bottom)) max(12px,env(safe-area-inset-left))}
  .modal{--mp:20px}
  .campo input,.campo select,.campo textarea,.buscar input{font-size:16px}
  .campo input,.campo select{min-height:46px}
  .modal .btns button{min-height:44px;padding:11px 18px;font-size:14px}
  .btn{padding:12px 18px}
  .btn.chico{padding:10px 14px;font-size:13px}
  .mes button{height:44px;min-width:44px}
  .f-btn,.f-chip,.f-quitar{min-height:44px}
  .f-op{min-height:44px;font-size:14.5px}
  .opc button{padding:12px 6px}
  .opc button,.modos button{min-height:46px}
  .pista .lnk{padding:13px 0;display:inline-block} /* 44 px de alto para el dedo */
  .pago{padding-top:13px;padding-bottom:13px} /* el renglón de un cobro mide lo que un campo: 46 */
  .pago .ic{width:32px;height:32px}
  .pago .ic::after{content:'';position:absolute;inset:-7px} /* el botón mide 32 y se toca en 44: los 7 px se cuentan desde adentro del borde, que mide 1 */
  .pagos .nada{padding-top:13px;padding-bottom:13px}
  .reg-b .btn{min-height:44px;padding:0 16px;font-size:13px} /* 44 px para el dedo; la letra, la de "Subir PDF o Excel" en una pantalla táctil */
  .reg .lnk{display:inline-flex;align-items:center;min-height:44px}
  .reg-t .lnk{margin:-12px 0} /* 44 px para el dedo sin que el renglón del título crezca */
}
/* Tablet acostada (auditoría del 18/11/2026): es ancha como una compu, así que no le tocan las reglas de arriba,
   pero se usa con el dedo. Mismos tamaños que en la tablet parada, sin cambiar la planilla. */
@media(min-width:1100px) and (pointer:coarse){
  .f-btn,.f-chip,.f-quitar{min-height:44px}
  .f-op{min-height:44px;font-size:14.5px}
  .btn{padding:12px 18px}
  .btn.chico,.tab .btn.chico{padding:10px 14px;font-size:13px}
  .mas{width:40px;height:40px}
  .mes button{height:44px;min-width:44px}
  .pago{padding-top:13px;padding-bottom:13px} /* el renglón de un cobro mide lo que un campo: 46 */
  .pago .ic{width:32px;height:32px}
  .pago .ic::after{content:'';position:absolute;inset:-7px} /* el botón mide 32 y se toca en 44: los 7 px se cuentan desde adentro del borde, que mide 1 */
  .pagos .nada{padding-top:13px;padding-bottom:13px}
  .reg-b .btn{min-height:44px;padding:0 16px;font-size:13px} /* 44 px para el dedo; la letra, la de "Subir PDF o Excel" en una pantalla táctil */
  .reg .lnk{display:inline-flex;align-items:center;min-height:44px}
  .reg-t .lnk{margin:-12px 0} /* 44 px para el dedo sin que el renglón del título crezca */
  .opc button{padding:12px 6px}
  .opc button,.modos button{min-height:46px}
  .pista .lnk{padding:13px 0;display:inline-block} /* 44 px de alto para el dedo */
  .campo input,.campo select,.campo textarea,.buscar input{font-size:16px}
  .campo input,.campo select{min-height:46px}
  .modal .btns button{min-height:44px;padding:11px 18px;font-size:14px}
}
/* Pantallas medianas: primero se va la columna de notas (queda un punto al lado del nombre),
   después factura / muebles / pileta. Todo sigue estando en la ficha. */
@media(max-width:1519px){
  .lista{--cols:66px 66px minmax(0,1.5fr) minmax(0,1.2fr) 178px 104px 104px 110px 62px 54px 60px 30px}
  .c-not,.cab .h-not{display:none}
  .nota-i{display:inline-block;width:6px;height:6px;margin-left:7px;border-radius:50%;background:var(--text3);vertical-align:middle}
}
/* Antes se iban recién a los 1199 px y el nombre del cliente quedaba cortado ("Mauro Gimen…") en una notebook. */
@media(max-width:1349px){
  .lista{--cols:62px 64px minmax(0,1.5fr) minmax(0,1.15fr) 178px 100px 100px 106px 30px;--sangria:92px}
  .c-sn,.cab .h-sn{display:none}
}
@media(max-width:1199px){
  .fila,.cab,.pie{gap:0 12px;padding-left:14px;padding-right:14px}
  .lista{--sangria:88px}
}
@media(min-width:1100px) and (max-width:1199px){.res>div,.res-pr{padding-left:14px;padding-right:14px}} /* los totales siguen a la planilla, que a ese ancho tiene 14 px de aire: escriben en la misma línea */
/* Tablet y celular: cada contrato es una tarjeta, con el rótulo al lado de cada dato. */
@media(max-width:1099px){
  .acc{flex:1 1 100%;margin-left:0}
  .buscar{max-width:none}
  .res>div{flex:1 1 40%;border-top:1px solid var(--border-soft)}
  .res>div:first-child{flex:1 1 40%}
  .res>div:nth-child(-n+2){border-top:none}
  .res>div:nth-child(odd){border-left:none}
  .res .tod{flex:1 1 100%;border-left:none}
  .res .v{white-space:normal;overflow-wrap:anywhere}
  .res.parte .v span{white-space:normal} /* un monto más ancho que su caja ni achicado: se parte antes que quedar tapado */
  .cab,.pie{display:none}
  /* En la tablet van de a dos: las dos tarjetas de un renglón miden lo mismo (antes cada una medía lo suyo y debajo de
     la más corta quedaba un hueco). Lo de adentro queda arriba: el alto de más es aire al final de la tarjeta. */
  .lista{background:none;border:none;box-shadow:none;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;align-items:stretch}
  .lista>.vacio{grid-column:1/-1;background:var(--card);border:1px solid var(--border);border-radius:var(--radius)}
  .fila{grid-template-columns:repeat(3,minmax(0,1fr));gap:10px 12px;align-items:start;align-content:start;min-height:0;padding:16px;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
  .fila>.c-fec,.fila>.c-nro,.fila>.c-sn,.fila>.c-not{display:none}
  .fila{position:relative}
  .fila>.c-mas{position:absolute;top:8px;right:8px}
  .mas{width:40px;height:40px}
  .fila>.c-cli{padding-right:36px}
  .menu button{padding:12px 12px;font-size:14.5px}
  .solo-t{display:inline}
  .nota-i{display:none}
  .fila>.c-cli,.fila>.c-mat,.fila>.c-tab,.f-nota,.fila>.c-obra{grid-column:1/-1}
  .f-nom{font-size:15.5px}
  .f-sub{font-size:12.5px;margin-top:3px;white-space:normal;line-height:1.5} /* si no entra, baja un dato entero al renglón siguiente (antes se cortaba: "Public…") */
  .f-mat{font-size:14px}
  .plata{font-size:14.5px}
  .plata span{white-space:normal}
  .fila .der{text-align:left;min-width:0}
  .rot{display:block;margin-bottom:2px;font-size:10px;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:var(--text3)}
  .c-obra{font-size:12.5px;color:var(--text3)}
  .c-obra b{font-weight:700;color:var(--text2)}
  .f-nota{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;padding-left:9px;border-left:2px solid color-mix(in srgb,var(--text3) 38%,transparent);color:var(--text2);font-size:12.5px;font-weight:500;line-height:1.45}
  .c-tab{padding-top:12px;border-top:1px solid var(--raya)} /* lo que separa se tiene que ver: medía 1,19 a 1 */
  .tab{flex-direction:row;flex-wrap:wrap;align-items:center;gap:6px 10px}
  .tab .btn.chico{padding:10px 14px;font-size:13px}
  .etapa{min-width:0;padding:6px 13px 6px 11px;font-size:13px}
  .tab small{margin-top:0;padding-left:0}
  .fila .der .plata:empty::before{content:'—';color:var(--text3)}
  .fila .avance{max-width:120px}
  .res .medidor{flex-wrap:wrap;gap:5px 9px}
  .res .medidor .avance{flex:1 1 100%;max-width:none}
}
@media(min-width:1100px){.c-obra{display:none}}
@media(max-width:639px){
  .mes{flex:1 1 100%}
  .mes h2{flex:1;min-width:0;font-size:21px}
  .lista{grid-template-columns:minmax(0,1fr)}
  .acc{flex-wrap:wrap}
  .acc .btn{flex:1 1 auto} /* Exportar y "+ Nuevo contrato" comparten el renglón y llegan a los dos bordes (antes Exportar quedaba solo, a la derecha) */
  .buscar{flex-basis:100%}
  .res>div{padding:10px 16px 11px}
  .res .v,.res .tod .v{font-size:14.5px} /* el de todos los meses quedaba en 16 px: más grande que los del mes */
  .res-pr{padding:7px 16px 6px}
  /* La cabecera de la ventana: el nombre y la etapa arriba; el renglón del N° y los tres controles, debajo y a todo
     el ancho (antes quedaban apretados al lado de la etapa: el renglón se partía y los controles iban uno por renglón). */
  .m-cab{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:0 10px}
  .m-cab>div{display:contents}
  .m-cab h3{grid-column:1;grid-row:1}
  .m-cab .etapa{grid-column:2;grid-row:1}
  .m-cab .m-sub,.m-cab .m-chk{grid-column:1/-1}
  /* El pie: con 14 px a los costados los tres botones entran en un renglón en un celular de 390 px ("Borrar contrato" bajaba a dos). */
  .modal .btns{gap:8px}
  .modal .btns button{padding-left:14px;padding-right:14px}
  .modal .btns .izq{padding-left:4px;padding-right:4px}
  /* Los filtros, en el celular, suben desde abajo: una lista para el dedo, con su botón para volver a la planilla. */
  .f-fondo{display:block;position:fixed;inset:0;z-index:840;background:rgba(10,9,7,.5)}
  .f-fondo[hidden]{display:none}
  .f-panel{position:fixed;left:0;right:0;top:auto;bottom:0;z-index:850;grid-template-columns:minmax(0,1fr);gap:16px 0;width:auto;max-width:none;max-height:82vh;overflow-y:auto;overscroll-behavior:contain;padding:18px 10px 0;border-width:1px 0 0;border-radius:18px 18px 0 0}
  .f-col{min-width:0}
  .f-pie,.f-pie[hidden]{display:flex;position:sticky;bottom:0;justify-content:space-between;margin:0 -10px;padding:10px 14px calc(12px + env(safe-area-inset-bottom));background:var(--card)}
  .f-pie .f-listo{display:inline-flex;margin-left:auto}
  .dos,.tres{grid-template-columns:minmax(0,1fr)}
  /* PLATA EN EL CELULAR (diseño del dueño, 11/12/2026). Los dos totales siguen lado a lado: son dos números y entran.
     En cada cobro, qué es y el día van juntos arriba, con el monto y su botón; el detalle va debajo, a todo el ancho
     (al lado del monto no entraba "Falta cómo se pagó"). En el recuadro, los tres campos van uno debajo del otro, como
     siempre en el celular: de a dos, "Cómo" cortaba sus opciones ("Efectivo U…", "Punto de …"). Las cajas son las de
     la computadora; lo que cambia es cómo se acomoda cada renglón. */
  .dos.tot{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}
  /* El resumen se escribe como la franja de arriba de la ventana, que en el celular lleva los números a 15,5 px y
     10 y 11 px de aire arriba y abajo (.m-res, al final de este bloque). Las tres celdas miden lo que lleva cada una y
     se reparten lo que sobra: tres tercios iguales no alcanzan para "$ 1.980.000" y "= USD 1.151,52" (12/12/2026). */
  .cob-c{padding-top:10px;padding-bottom:11px}
  .cob-res.renglones{padding-top:10px;padding-bottom:11px}
  .cob-v{font-size:15.5px;line-height:20px}
  /* El renglón de un cobro: arriba, qué es, el día y el monto; debajo, el detalle; el botón, a la derecha, a la
     altura de los dos. En el archivo del dueño el monto también iba al costado de los dos renglones: en esta ventana
     (más angosta que su muestra) al detalle le quedaban 129 px y "Falta cómo se pagó" no entraba. */
  .pago{grid-template-columns:minmax(0,1fr) auto 32px;grid-template-areas:"qf m ac" "det det ac";column-gap:12px;row-gap:2px;padding:11px var(--cb-p)}
  .pago .qf{grid-area:qf;display:flex;flex-wrap:wrap;align-items:flex-start;gap:0 8px;min-width:0}
  .pago .tp{flex:none;width:32px} /* "Seña" mide 30 px y "Pago" 31: con el mismo ancho, el día arranca a plomo en todos los renglones */
  .pago .det{font-size:13px;line-height:18px}
  .pago .det:empty{display:none}
  .pago .aviso{margin:-1px 0} /* la pastilla mide 20 y el renglón del detalle 18: así el cobro que la lleva mide lo mismo que los demás */
  .pago .ac{align-self:center;height:auto}
  .pago:first-child,.pago:last-child{margin-top:0;margin-bottom:0} /* el botón ya queda a 15 px o más de la barra y del borde: no lleva el respiro de la computadora */
  /* Si en algún cobro el día no entra al lado de "Seña" o "Pago" (un celular angosto con un monto largo), baja en
     todos: los renglones quedan iguales, no uno partido y los demás no (pagAjustar). */
  .pagos.baja .pago .qf{flex-direction:column;flex-wrap:nowrap;align-items:flex-start;gap:0}
  .reg .tres{row-gap:14px} /* uno debajo del otro, con el aire de los campos de la ventana */
  .reg-b{margin-top:14px}
  .reg-nota{flex-basis:100%;max-width:none}
  /* Los botones van a la derecha y miden lo que su texto, como "Cancelar" y "Guardar" en el pie de la ventana: a todo
     el ancho, el botón negro era lo más grande de la pantalla. "Quitar la seña" baja debajo de los botones. Mide 44 px
     para el dedo, con la letra en el medio: sin estos márgenes quedaban 23 px de aire arriba de la letra y 25 abajo;
     así quedan 17 y 15. */
  .reg-q{flex-basis:100%;order:2;margin:-6px 0 -10px}
  .m-res b{font-size:15.5px}
  .m-res>div{padding:10px 4px 11px 12px} /* a la izquierda, el aire de las demás cajas; a la derecha alcanza con la raya */
}
@media(max-width:379px){
  /* En un celular de 360 px, con 12 px entre las partes del renglón, a "Seña · jue 03/12" le faltaban 2 px al lado
     de un monto de siete cifras ("$ 1.400.000"), que es el cobro de todos los días. Con 8 entra. */
  .pago{column-gap:8px}
}
/* Sin permiso para ver la plata: no hay columnas de montos ni resumen. */
.sin-plata .lista{--cols:66px 66px minmax(0,1.5fr) minmax(0,1.2fr) 178px 52px 54px 60px minmax(0,1fr) 30px}
.sin-plata .fila>.der,.sin-plata .cab>.der,.sin-plata .pie>.der,.sin-plata .res>div:not(:first-child){display:none}
.sin-plata .res>div:first-child,.sin-resumen .res>div:first-child{flex:1 1 auto}
@media(max-width:1519px){.sin-plata .lista{--cols:66px 66px minmax(0,1.5fr) minmax(0,1.2fr) 178px 52px 54px 60px 30px}}
@media(max-width:1349px){.sin-plata .lista{--cols:62px 64px minmax(0,1.6fr) minmax(0,1.3fr) 178px 30px}}
/* Solo mirar: sin botones que cambien algo. */
.solo-ver [data-nuevo],.solo-ver [data-prueba],.solo-ver [data-borrar-prueba],.solo-ver [data-sin-contrato],.solo-ver [data-enviar],.solo-ver [data-enlazar],.solo-ver [data-desenlazar],.solo-ver #papB{display:none!important}
.lec{display:grid;grid-template-columns:120px minmax(0,1fr);gap:7px 14px;font-size:14px;margin-top:4px}
.lec>span{color:var(--text3);font-size:12px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;padding-top:2px}
.lec>div{min-width:0;overflow-wrap:anywhere}
.lec .nt{white-space:pre-wrap}
.lec .mo{display:inline-block;max-width:100%} /* un monto es una pieza: baja entero al renglón siguiente */
.lec.cob{margin:12px 0 14px;padding-bottom:12px;border-bottom:1px solid var(--border-soft)}
/* La vista de solo lectura (hoy no la ve ningún rol: quien entra a contratos, edita): el recuadro del tablero y el
   resumen quedaban pegados, y el teléfono salía en el azul del navegador. */
.nota-t+.m-res{margin-top:14px}
.lec a{color:var(--text);font-weight:700}
@media(max-width:560px){.lec{grid-template-columns:minmax(0,1fr);gap:2px 0}.lec>div{margin-bottom:8px}}
/* === UN CONTRATO SOLO, ADENTRO DE OTRA PANTALLA (Control) ===
   No hay encabezado, ni menú, ni planilla: solo la ventana. El fondo oscuro, el borde y la sombra los pone la pantalla
   de afuera, que también le da el alto justo (esta página le avisa cuánto mide la ventana: bsContratoAlto). */
.en-marco,.en-marco body{background:transparent}
.en-marco .header,.en-marco .h-tabs,.en-marco .gold-line,.en-marco .wrap{display:none!important}
.en-marco .modal-bg{background:none;padding:0;align-items:flex-start}
.en-marco .modal,.en-marco .modal.chica{max-width:none;max-height:100%;border:none;border-radius:0;box-shadow:none}
.en-marco .modal .m-pie{border-radius:0}
/* La foto en grande usa toda la pantalla, no solo el marco: Control lo agranda mientras está abierta (bsContratoFoto).
   La ventana del contrato se esconde mientras tanto, sin tocarla: así no se ve estirada detrás de la foto. */
.en-marco.con-foto .modal{visibility:hidden}
</style>
</head>
<body class="<?= auth_puede('contratos_plata') ? '' : 'sin-plata' ?> <?= auth_puede('contratos_editar') ? '' : 'solo-ver' ?> <?= auth_puede('contratos_resumen') ? '' : 'sin-resumen' ?>">

<div class="header">
  <div style="display:flex;align-items:center;gap:12px">
    <img src="../logo/logo_isotipo.png" alt="BlackStones" style="height:36px;width:auto">
    <div><h1>BlackStones</h1><span>Relación-Contrato</span></div>
  </div>
  <div class="h-right">
    <?= auth_quien_html() ?>
    <div class="toggle" onclick="toggleTheme()" title="Modo claro / oscuro"></div>
    <a href="/calculadora/logout.php" class="logout-link" title="Cerrar sesión" aria-label="Cerrar sesión">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </div>
</div>
<?= auth_nav_html('contratos') ?>
<div class="gold-line"></div>

<div class="wrap">
  <div class="error" id="err" hidden></div>
  <div class="barra">
    <div class="mes">
      <button type="button" id="mesAnt" aria-label="Mes anterior">‹</button>
      <h2 id="mesTxt"></h2>
      <button type="button" id="mesSig" aria-label="Mes siguiente">›</button>
      <button type="button" class="hoy-b" id="mesHoy">Este mes</button>
    </div>
    <div class="acc">
      <div class="buscar"><input type="search" id="buscar" placeholder="Buscar en todos los meses" autocomplete="off" aria-label="Buscar cliente, N° o material en todos los meses"></div>
      <button type="button" class="btn" id="expB">Exportar</button>
      <button type="button" class="btn" id="papB" data-papelera hidden></button>
      <button type="button" class="btn pri" data-nuevo>+ Nuevo contrato</button>
    </div>
  </div>
  <div class="res" id="res" hidden></div>
  <div class="filtros" id="filtros" hidden></div>
  <div class="aviso-p" id="avisoP" hidden></div>
  <div class="aviso-s" id="avisoS" hidden></div>
  <div class="lista" id="lista"><div class="vacio">Cargando…</div></div>
</div>

<div class="modal-bg" id="modalBg"><div class="modal" id="modal" role="dialog" aria-modal="true"></div></div>
<div class="visor-bg" id="visorBg" hidden><div class="visor" id="visor" role="dialog" aria-modal="true" aria-labelledby="vTit"></div></div>
<div class="menu" id="menu" role="menu" hidden></div>
<div class="toast" id="toast" role="status"></div>
<datalist id="catalogo"></datalist>

<script>
// En pantallas angostas la barra de páginas se desliza de costado: la página actual queda a la vista.
(function(){
  const a=document.querySelector('.h-tabs a.active'),n=a&&a.parentElement;
  if(n)n.scrollLeft=Math.max(0,a.offsetLeft-(n.clientWidth-a.offsetWidth)/2);
})();
// === RELACIÓN-CONTRATO ===
// Un renglón por contrato. Lo operativo (cliente, dirección, material, pileta, seña) lo manda el
// tablero cuando el contrato está enlazado; la plata (total y pagos) vive acá.
const $=id=>document.getElementById(id);
// Quién entró y qué puede. Sin 'contratos_plata' los montos ni llegan del servidor; sin
// 'contratos_resumen' se ve la plata de cada contrato pero no la suma del mes;
// sin 'contratos_editar' la página es solo para mirar (el servidor rechaza los cambios).
const YO=<?= auth_permisos_js() ?>,PLATA=!!YO.puede.contratos_plata,EDITA=!!YO.puede.contratos_editar;
const RESUMEN=!!YO.puede.contratos_resumen; // sin esto no se arma el resumen de plata del mes ni las sumas del pie
const API='/calculadora/api/contratos.php',API_T='/calculadora/api/tablero.php',API_CARGAR='/calculadora/api/tablero-cargar.php',API_EDITAR='/calculadora/api/tablero-editar.php',API_DEL='/calculadora/api/delete.php',API_COLORES='/calculadora/api/colors-db.php',API_ADJ='/calculadora/api/contratos-adjunto.php',API_PAP_T='/calculadora/api/tablero-papelera.php';
let CONTRATOS=[],CARDS={},ETAPAS={},HOY='',TABLERO_OK=false,q='';
let SIN_MED='Sin medición'; // la opción del medidor en una ficha que se retira (viene del tablero)
let PLAZO_RET=12; // los días corridos que se prometen para retirar (viene del tablero)
let VENDEDORES=[],PROCEDENCIAS=[];
let EN_PAPELERA=0; // contratos borrados que todavía se pueden recuperar (30 días) // listas cerradas: las manda el servidor (se editan en contratos.php)
let mes=''; // mes a la vista, 'YYYY-MM' (por la fecha del contrato)
let filtro='todos',orden='fecha',ordenAsc=false; // qué se mira y cómo se ordena la planilla
const MESES=['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
const mesTxt=m=>MESES[+m.slice(5,7)-1].replace(/^./,x=>x.toUpperCase())+' '+m.slice(0,4);
// Sello de verificado: una roseta con tilde.
const ICO_VER='<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 1.6l2.5 1.9 3.1-.4 1.2 2.9 2.9 1.2-.4 3.1 1.9 2.5-1.9 2.5.4 3.1-2.9 1.2-1.2 2.9-3.1-.4-2.5 1.9-2.5-1.9-3.1.4-1.2-2.9-2.9-1.2.4-3.1L.8 12.8l1.9-2.5-.4-3.1 2.9-1.2 1.2-2.9 3.1.4z"/><path class="tilde" d="M7.9 12.6l2.8 2.8 5.5-5.9"/></svg>';
const kb=n=>n>=1048576?(n/1048576).toFixed(1).replace('.',',')+' MB':Math.max(1,Math.round(n/1024))+' KB';
const ICO_FIL='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><line x1="4" y1="7" x2="20" y2="7"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="10" y1="17" x2="14" y2="17"/></svg>';
const ICO_LAPIZ='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/></svg>';
const ICO_CRUZ='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12"/><path d="M18 6L6 18"/></svg>';
const ICO_MAS='<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.9"/><circle cx="12" cy="12" r="1.9"/><circle cx="19" cy="12" r="1.9"/></svg>';
const ICO_ENL='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 007.07 0l3-3a5 5 0 00-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 00-7.07 0l-3 3a5 5 0 007.07 7.07l1.5-1.5"/></svg>';
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const llano=s=>String(s||'').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g,'');
// UN CONTRATO SOLO, ADENTRO DE OTRA PANTALLA (dueño, 10/12/2026: "desde Control, si doy click en el nombre debería abrir
// la ficha ahí mismo, no llevarme a Relación"). EN_MARCO: esta página está adentro de un marco de Control y muestra
// solo la ventana de un contrato. Cuando esa ventana se cierra y no queda otra abierta, se le avisa a la pantalla de
// afuera (bsContratoCerrado), con dos datos: si mientras tanto se guardó algo (para que se ponga al día) y el último
// cartel ("Contrato guardado."), que acá adentro no se llegaría a leer. Mientras está abierta se le va diciendo
// cuánto mide la ventana (bsContratoAlto), para que el marco tenga ese alto y no sobre lugar vacío.
// Si Control no está, esta página no cambia en nada: sin marco, nada de esto corre.
const EN_MARCO=document.documentElement.classList.contains('en-marco');
let marcoCambio=false,marcoEnCurso=0,marcoToast={t:'',at:0},marcoAltoUlt=0;
function marcoAfuera(f,...a){try{const w=window.parent;if(w&&w!==window&&typeof w[f]==='function')w[f](...a);}catch(e){}}
function marcoAvisar(){
  if(!EN_MARCO)return;
  setTimeout(()=>{
    if(marcoEnCurso>0||$('modalBg').classList.contains('show'))return; // sigue algo en marcha, o se abrió otra ventana
    marcoAfuera('bsContratoCerrado',marcoCambio,Date.now()-marcoToast.at<4000?marcoToast.t:'');
  },80);
}
if(EN_MARCO){
  const b=document.createElement('base');b.target='_top';document.head.appendChild(b); // un link de la ventana lleva a toda la pantalla, no al marco
  setInterval(()=>{const m=$('modal');if(!m||visor||!$('modalBg').classList.contains('show'))return;const h=m.scrollHeight;if(h!==marcoAltoUlt){marcoAltoUlt=h;marcoAfuera('bsContratoAlto',h);}},200);
}
// La foto en grande (un plano, la bacha, la entrega): adentro del marco mediría lo que mide el marco. Se le avisa a la
// pantalla de afuera, que lo lleva a toda la pantalla mientras la foto está abierta: se ve tan grande como en esta página.
function marcoFoto(si){if(!EN_MARCO)return;document.documentElement.classList.toggle('con-foto',si);marcoAfuera('bsContratoFoto',si);}
async function pedir(url,body){
  const r=await fetch(url,body?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body),credentials:'same-origin'}:{credentials:'same-origin',cache:'no-store'});
  if(r.status===401){(EN_MARCO?window.top:window).location.href='/calculadora/login.php';throw new Error('Se venció la sesión.');}
  let j=null;try{j=await r.json();}catch(e){}
  if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo conectar ('+r.status+').');
  if(body)marcoCambio=true; // se guardó algo: la pantalla de afuera se pone al día cuando esto se cierre
  return j;
}
let tT=null;
function toast(t){const e=$('toast');e.textContent=t;e.classList.add('show');clearTimeout(tT);tT=setTimeout(()=>e.classList.remove('show'),3200);marcoToast={t:String(t||''),at:Date.now()};}

// --- plata y fechas ---
// Los montos: sin decimales si son redondos y, si traen centavos, siempre con dos ("$ 1.250,80", nunca "$ 1.250,8").
const NF0=new Intl.NumberFormat('es-AR',{maximumFractionDigits:0}),NF2=new Intl.NumberFormat('es-AR',{minimumFractionDigits:2,maximumFractionDigits:2});
const NF={format:n=>Math.abs(n-Math.round(n))<0.005?NF0.format(Math.round(n)):NF2.format(n)};
const plata=(n,mon)=>(mon==='USD'?'USD ':'$ ')+NF.format(n);
// Un monto es una pieza: "$ 2.150.000" no se parte entre el signo y el número. Lo que sigue ("a favor") puede bajar.
const pieza=x=>esc(x).replace(/^((?:USD|\$) [\d.,]+)/,'<span>$1</span>');
// Y en un texto con varios montos (el detalle de un cobro: " · $ 100.000 a $ 1.552 = USD 64,43", o su nota), cada
// uno es una pieza: donde el detalle ocupa más de un renglón (el celular), se corta entre uno y otro. No cambia
// ninguna letra de lo que se lee.
const piezas=x=>esc(x).replace(/(?:USD|\$) [\d.,]*\d/g,'<span class="mo">$&</span>');
// En las sumas de la planilla (el resumen de arriba y el pie) los centavos no dicen nada: van redondeadas.
const plataR=(n,mon)=>(mon==='USD'?'USD ':'$ ')+NF0.format(Math.round(n));
// "1.250" son mil doscientos cincuenta; "1250,50" lleva coma decimal.
function num(s){
  s=String(s==null?'':s).replace(/[^\d.,]/g,'');
  if(!s)return 0;
  if(s.indexOf(',')>=0)s=s.replace(/\./g,'').replace(',','.');
  else if(/^\d{1,3}(\.\d{3})+$/.test(s))s=s.replace(/\./g,'');
  const n=parseFloat(s);
  return isFinite(n)&&n>0?Math.round(n*100)/100:0;
}
const enCampo=n=>n?NF.format(n):'';
// Los campos de plata de la ventana del contrato se escriben con sus puntos de miles a medida que se teclea (dueño,
// 8/12/2026: "cuando cargo el nro de la seña, no puedo ver la separación tipo 1.000 10.000 100.000 1.000.000").
// Los puntos los pone el campo: uno tecleado a mano no cuenta. Los centavos van con coma (hasta dos); la tecla de
// decimal del teclado numérico escribe la coma. El cursor queda donde estaba, contando cifras.
// Un valor que entra entero (pegado, o puesto por un programa) se lee como siempre, con num(): "1250.50" sigue
// siendo mil doscientos cincuenta con cincuenta.
const MONTOS={fTotU:1,fTotA:1,fSen:1,fSenC:1,pMonto:1,pCot:1};
const SENA_ED={fSen:1,fSenComo:1,fSenF:1,fSenC:1}; // los campos del recuadro de la seña
function conMiles(inp,ev){
  const v=inp.value,tipo=ev&&ev.inputType;
  // entero: no viene de una tecla, o lo que entró de una vez es todo lo que hay en el campo (autocompletado, dictado)
  if(!tipo||/^(insertFromPaste|insertFromDrop|insertReplacementText|historyUndo|historyRedo)$/.test(tipo)||(ev.data&&ev.data.length>1&&ev.data===v)){
    const t=v.trim()?enCampo(num(v)):'';
    if(t!==v)inp.value=t;
    return;
  }
  const cif=t=>t.replace(/[^\d,]/g,''),pos=inp.selectionStart==null?v.length:inp.selectionStart;
  let t=cif(v),antes=cif(v.slice(0,pos)).length;
  const ic=t.indexOf(',');
  let ent=ic<0?t:t.slice(0,ic),dec=ic<0?null:t.slice(ic+1).replace(/,/g,'').slice(0,2);
  const ceros=ent.length-ent.replace(/^0+(?=\d)/,'').length; // "007" es 7
  ent=ent.slice(ceros).slice(0,12);antes=Math.max(0,antes-Math.min(ceros,antes));
  if(dec!==null&&!ent){ent='0';antes++;} // ",5" es "0,5"
  const limpio=ent+(dec!==null?','+dec:'');
  antes=Math.min(antes,limpio.length);
  const out=ent.replace(/\B(?=(\d{3})+(?!\d))/g,'.')+(dec!==null?','+dec:'');
  if(out===v)return;
  inp.value=out;
  if(document.activeElement===inp){let p=0,n=0;while(p<out.length&&n<antes){if(out[p]!=='.')n++;p++;}try{inp.setSelectionRange(p,p);}catch(e){}}
}
const DIAS=['dom','lun','mar','mié','jue','vie','sáb'];
function fch(iso){
  if(!/^\d{4}-\d{2}-\d{2}/.test(iso||''))return '';
  const p=iso.slice(0,10).split('-').map(Number),d=new Date(p[0],p[1]-1,p[2]);
  return DIAS[d.getDay()]+' '+String(p[2]).padStart(2,'0')+'/'+String(p[1]).padStart(2,'0')+(HOY&&p[0]!==+HOY.slice(0,4)?'/'+String(p[0]).slice(2):'');
}

// --- teléfonos ---
// Valen los dos formatos: "+54 9 11 5555-1234" (como se copia de WhatsApp, a veces con caracteres
// invisibles) y "1155551234". Los dos son el mismo número: se guarda y se muestra "11 5555-1234".
function telDigitos(s){
  let d=String(s||'').replace(/\D/g,'');
  if(d.length===13&&d.indexOf('549')===0)d=d.slice(3);       // +54 9 11 5555-1234
  else if(d.length===12&&d.indexOf('54')===0)d=d.slice(2);   // +54 11 5555-1234
  else if(d.length===11&&d[0]==='0')d=d.slice(1);            // 011 5555-1234
  if(d.length===12&&d.indexOf('1115')===0)d='11'+d.slice(4); // 11 15 5555-1234
  return d;
}
function telLindo(s){
  const d=telDigitos(s);
  if(d.length===10)return d.indexOf('11')===0?'11 '+d.slice(2,6)+'-'+d.slice(6):d.slice(0,3)+' '+d.slice(3,6)+'-'+d.slice(6);
  // no se reconoce (interno, de otro país, incompleto): queda como se escribió, sin caracteres raros
  return String(s||'').replace(/[^\d+()\-\s]/g,'').replace(/\s+/g,' ').trim();
}
// --- buscar por teléfono, como venga (dueño, 20/11/2026) ---
// "+54 9 11 5555-1234" (como se copia de WhatsApp), "9 11 5555-1234", "011 15 5555-1234" y "1155551234" son el
// mismo número. telFormas() devuelve las formas de buscar lo escrito, en dígitos, o null si no es un teléfono:
// le va sacando lo que no es del número (el país, el 9 del celular, el 0, el 15). Con el "+" adelante se sacan
// siempre; sin el "+", solo si lo que queda sigue siendo largo: así un N° corto se sigue buscando como texto.
// Esta función está igual en el tablero y en Relación-Contrato: si se toca una, se toca la otra.
function telFormas(q){
  const s=String(q==null?'':q).replace(/[‎‏‪-‮]/g,'').trim();
  if(!s||!/^[\d\s+()\-.‐-― ]+$/.test(s))return null;
  const mas=/^\(?\s*\+/.test(s),d=s.replace(/\D/g,'');
  if(!mas&&d.length<6)return null;
  const f=[d],ult=()=>f[f.length-1];
  const sacar=(pre,min)=>{const u=ult();if(u.indexOf(pre)===0&&u.length-pre.length>=min)f.push(u.slice(pre.length));};
  if(mas){sacar('54',0);sacar('9',0);}
  else{sacar('00',8);sacar('54',8);sacar('9',/^911/.test(ult())?4:6);}
  sacar('0',6);
  const u=ult(),m=/^(11|[23]\d{2,3})15(\d{6,8})$/.exec(u);
  if(m&&u.length===12)f.push(m[1]+m[2]);          // 11 15 5555-1234
  else if(/^15\d{8}$/.test(u))f.push(u.slice(2)); // 15 5555-1234, sin característica
  return f;
}
// ¿El teléfono guardado es el que se busca? Alcanza con que una forma de lo escrito esté adentro de una del guardado.
function telCoincide(formas,guardado){
  const g=telFormas(guardado)||[String(guardado==null?'':guardado).replace(/\D/g,'')];
  if(formas.some(x=>g.some(y=>y.indexOf(x)>=0)))return true;
  const a=formas[formas.length-1],b=g[g.length-1];             // lo más pelado de cada uno
  return a.length>=8&&b.length>=8&&a.slice(-8)===b.slice(-8);   // el mismo número, guardado sin la característica o con otra forma
}
function waLink(s){
  const d=telDigitos(s);
  if(d.length===10)return 'https://wa.me/549'+d;
  const t=String(s||'').replace(/\D/g,'');
  return /^\s*\+/.test(String(s||''))&&t.length>=10?'https://wa.me/'+t:'';
}

// --- enlace con el tablero ---
const keyDe=c=>c.enlace?c.enlace.cliente_nro+'-'+c.enlace.sub:'';
const cardDe=c=>c.enlace?(CARDS[keyDe(c)]||null):null;
// ¿Ese N° de presupuesto ya está cargado en el tablero? Devuelve su ficha si hay una sola
// y no está enlazada con otro contrato. Con eso el renglón ofrece "Enlazar con el tablero".
// Las fichas cargadas a mano no tienen N° de presupuesto: por número no se buscan.
const conContrato=(key,exceptoId)=>CONTRATOS.some(c=>c.id!==exceptoId&&c.enlace&&keyDe(c)===key);
function cardDeNro(nro,exceptoId){
  const m=/^(\d{1,6})(?:-(\d{1,3}))?$/.exec(String(nro||'').trim());
  if(!m)return null;
  const n=String(+m[1]).padStart(4,'0'),s=m[2]?+m[2]:0;
  const l=Object.keys(CARDS).map(k=>CARDS[k]).filter(k=>!k.manual&&k.cliente_nro===n&&(!s||k.sub===s));
  if(l.length!==1)return null;
  return conContrato(l[0].key,exceptoId)?null:l[0];
}
// La ficha de un contrato suelto: por su N° de presupuesto o, si no, por el teléfono (los diez
// dígitos iguales y una sola ficha sin contrato con ese teléfono). Devuelve {k, por} o null.
function fichaPara(c){
  if(!c||c.enlace)return null;
  const kn=c.nro?cardDeNro(c.nro,c.id):null;
  if(kn)return {k:kn,por:'nro'};
  const t=telDigitos(c.telefono);
  if(t.length!==10||/^(\d)\1{7}$/.test(t.slice(-8)))return null; // sin teléfono, o uno de relleno ("11 1111-1111"): no alcanza para decir que es la misma obra
  const l=Object.keys(CARDS).map(k=>CARDS[k]).filter(k=>telDigitos(k.celular)===t&&!conContrato(k.key,c.id));
  return l.length===1?{k:l[0],por:'tel'}:null;
}
// Cómo se nombra una obra del tablero: por su N° de presupuesto, o "cargada a mano" si no tiene.
const obraTxt=k=>k.manual?'cargada a mano, sin N° de presupuesto':k.key;
// La ficha con la que estaba enlazado un contrato y que ya no está. Los números de 90001 en adelante son internos (fichas a mano).
const fichaIda=c=>+c.enlace.cliente_nro>=90000?'una ficha cargada a mano':'la ficha '+keyDe(c);
// "Enlazado" es un link a la ficha del tablero, igual que "Con contrato" en la ficha lleva al contrato (dueño, 18/11/2026).
const enlA=(k,txt)=>'<a class="enl" href="/presupuestos/tablero.php?q='+encodeURIComponent(k.key)+'">'+ICO_ENL+txt+'</a>';
// Lo que el tablero sabe de la obra, a la vista dentro del contrato (dueño, 18/11/2026): medición, entrega,
// instalación, fotos, nota e historial. Es solo lectura: sale de lo que el tablero ya manda, y se cambia allá.
function tableroHtml(k,c){
  const li=(a,b)=>b?'<li><span>'+a+'</span><b>'+esc(b)+'</b></li>':'';
  const quien=l=>(l||[]).length?' · '+l.join(', '):'';
  const turno=()=>k.fecha?fch(k.fecha)+(k.hora?' · '+k.hora+' hs':''):'';
  const venc=!!k.limite&&k.limite<HOY;
  const med=sinMed(k)?'Sin medición':(k.medido_at?'Medida el '+fch(k.medido_at)+quien(k.medidor):(k.etapa==='medir'?(turno()?'Coordinada para el '+turno():'Sin fecha de medición')+quien(k.medidor):''));
  // Si la mesada se retira, en Por instalar el turno es el día en que pasa a buscarla (no hay instaladores).
  const inst=k.etapa==='instalar'?(k.retira?(turno()||'Sin día de retiro'):(turno()||'Sin turno de instalación')+quien(k.equipo)):'';
  let h='<ul class="lista-c">'+li('Etapa',ETAPAS[k.etapa]||k.etapa)+li('Medición',med)
    +li('Entrega',k.limite&&k.etapa!=='archivar'?(venc?'Plazo vencido el '+fch(k.limite):'Vence el '+fch(k.limite)):'')
    +li(k.retira?'Retiro':'Instalación',inst)+li('Nota del tablero',k.nota)+'</ul>'+fotosHtml(c);
  return h+histHtml(k.historia);
}
// El historial del tablero, plegado: por etapa, qué se tildó y cuándo. El de una ficha viva lo manda el tablero; el
// de una obra archivada lo manda contratos.php cuando se abre su contrato (pedirHistArch).
function histHtml(l){
  if(!(l||[]).length)return '';
  return '<details class="t-hist"><summary>Historial del tablero</summary>'+l.map(et=>'<div class="e"><b>'+esc(et.etapa)+'</b>'+(et.salio?' · salió el '+esc(fch(et.salio)):'')+(et.dias!=null?' · estuvo '+(et.dias===0?'menos de un día':(et.dias===1?'1 día':et.dias+' días')):'')+'</div>'
      +((et.items||[]).length?et.items.map(x=>'<div class="i"><span>'+esc(x.txt)+'</span><span>'+(x.fecha?esc(fch(x.fecha)):'—')+'</span></div>').join(''):'<div class="i"><span>Sin tildes cargados</span><span></span></div>')).join('')+'</details>';
}
// El historial de una obra ARCHIVADA (dueño, 10/12/2026: "veo que los archivados pierden su historial desplegable de
// tablero, en la ficha de relación-contrato"). La ficha ya no está en el tablero, pero sigue guardada un año, como
// sus fotos: al abrir el contrato se le pide el historial al servidor y queda debajo de las fotos, plegado, igual
// que el de una ficha viva, con la última etapa cerrada el día en que se archivó. Si no hay nada que mostrar, o no
// se pudo traer, no aparece nada. No va en la lista de contratos: con cientos de archivadas pesaría de más.
const histArchHueco=c=>c.ficha==='archivada'?'<div data-hist-arch="'+esc(c.id)+'"></div>':'';
function pedirHistArch(c){
  if(!c||c.ficha!=='archivada'||!c.enlace||!TABLERO_OK)return;
  pedir(API+'?historia='+encodeURIComponent(c.id)).then(j=>{
    const e=document.querySelector('#modal [data-hist-arch="'+c.id+'"]');
    if(e)e.innerHTML=histHtml(j.historia);
  }).catch(()=>{});
}
// Las fotos y planos de la ficha, a la vista en el contrato (dueño, 25/11/2026: "foto plano, foto bacha, foto
// entrega: lo debo poder ver en la ficha de Relación-Contrato también"). Solo mirar: se suben, se giran y se
// borran en el tablero. La lista llega con cada contrato (también la de una ficha archivada, que guarda sus
// fotos un año) y el archivo lo entrega el tablero, con su mismo permiso.
const API_FOTO='/calculadora/api/tablero-adjunto.php';
const FOTO_T=[['plano','Plano'],['bacha','Foto de la bacha'],['entrega','Foto de entrega']]; // los mismos nombres que en el tablero
const fotoUrl=(c,a)=>a.link||API_FOTO+'?nro='+encodeURIComponent(c.enlace.cliente_nro)+'&sub='+encodeURIComponent(c.enlace.sub)+'&id='+encodeURIComponent(a.id);
function fotosHtml(c){
  const l=c&&c.enlace?(c.adjuntos||[]):[];
  if(!l.length)return '';
  return '<div class="t-fotos">'+FOTO_T.map(tn=>{
    const g=l.filter(a=>a.tipo===tn[0]);
    if(!g.length)return '';
    return '<div class="tf"><span>'+tn[1]+'</span><div>'+g.map((a,i)=>{
      const n=tn[1]+(g.length>1?' '+(i+1)+' de '+g.length:'');
      if(a.link)return '<a class="ft" href="'+esc(a.link)+'" target="_blank" rel="noopener noreferrer" aria-label="'+n+': abrir en Drive">Drive</a>';
      if(a.pdf)return '<a class="ft" href="'+esc(fotoUrl(c,a))+'" target="_blank" rel="noopener" aria-label="'+n+': abrir el PDF">PDF</a>';
      return '<button type="button" class="ft" data-foto="'+esc(a.id)+'" data-de="'+esc(c.id)+'" aria-label="'+n+': ver en grande"><img loading="lazy" alt="" src="'+esc(fotoUrl(c,a))+'&t=1"></button>';
    }).join('')+'</div></div>';
  }).join('')+'</div>';
}
// La foto en grande. Va en una capa aparte, encima de la ventana del contrato: lo que se estaba cargando
// en el contrato queda como estaba. Con más de una foto se pasa de una a otra (plano, bacha, entrega).
let visor=null;
function abrirVisor(cid,id){
  const c=CONTRATOS.find(x=>x.id===cid);if(!c)return;
  const fotos=[];FOTO_T.forEach(tn=>(c.adjuntos||[]).forEach(a=>{if(a.tipo===tn[0]&&!a.pdf&&!a.link)fotos.push(a);}));
  const i=fotos.findIndex(a=>a.id===id);if(i<0)return;
  visor={c:c,fotos:fotos,i:i,foco:document.activeElement};
  pintarVisor();$('visorBg').hidden=false;marcoFoto(true);
  $('visor').querySelector('[data-visor-cerrar]').focus();
}
function pintarVisor(){
  const a=visor.fotos[visor.i],tn=FOTO_T.find(x=>x[0]===a.tipo),g=visor.fotos.filter(x=>x.tipo===a.tipo),url=fotoUrl(visor.c,a),varias=visor.fotos.length>1;
  $('visor').innerHTML='<div class="v-cab"><div><b id="vTit">'+tn[1]+(g.length>1?' · '+(g.indexOf(a)+1)+' de '+g.length:'')+'</b>'+(a.at?'<span>Subida el '+esc(fch(a.at))+'</span>':'')+'</div>'
    +'<button type="button" class="v-b" data-visor-cerrar aria-label="Cerrar la foto">×</button></div>'
    +'<div class="v-img"><img src="'+esc(url)+'" alt="'+tn[1]+'"></div>'
    +'<div class="v-pie">'+(varias?'<button type="button" class="v-b" data-visor-ir="-1" aria-label="Foto anterior">←</button>':'')
    +'<a href="'+esc(url)+'" target="_blank" rel="noopener">Abrir en grande</a>'
    +(varias?'<button type="button" class="v-b" data-visor-ir="1" aria-label="Foto siguiente">→</button>':'')+'</div>';
}
function irVisor(paso){
  if(!visor||visor.fotos.length<2)return;
  const era=document.activeElement&&document.activeElement.dataset?document.activeElement.dataset.visorIr:'';
  visor.i=(visor.i+paso+visor.fotos.length)%visor.fotos.length;pintarVisor();
  const b=$('visor').querySelector(era?'[data-visor-ir="'+era+'"]':'[data-visor-cerrar]');if(b)b.focus();
}
function cerrarVisor(){
  if(!visor)return;
  const f=visor.foco;visor=null;$('visorBg').hidden=true;$('visor').innerHTML='';marcoFoto(false);
  if(f&&document.body.contains(f))f.focus();
}
// Cómo se ve un contrato: enlazado y con la ficha en el tablero, lo operativo sale de la ficha.
function ver(c){
  const k=cardDe(c);
  if(!k)return c;
  return Object.assign({},c,{
    cliente:k.nombre||c.cliente,telefono:telLindo(k.celular)||c.telefono,direccion:k.direccion||c.direccion,material:k.material||c.material,
    bacha:k.bacha||c.bacha,bacha_modelo:k.bacha?k.bacha_modelo:c.bacha_modelo
    // la seña NO: la del contrato es la del contrato. Si la del tablero es otra, se avisa (senaDif).
  });
}
// Un cobro se descuenta del total de su misma moneda, salvo que tenga cotización: ahí se
// convierte y se descuenta del total en la otra (lo habitual: contrato en pesos, pago en dólares).
function aplicar(p,x){
  if(x.aplica&&x.aplica!==x.moneda&&x.cotizacion>0)p[x.aplica]+=x.moneda==='USD'?x.monto*x.cotizacion:x.monto/x.cotizacion;
  else p[x.moneda]+=x.monto;
}
// Un monto pasado a la otra moneda: los dólares por la cotización, los pesos dividido la cotización.
const aOtra=(monto,moneda,cot)=>moneda==='USD'?monto*cot:monto/cot;
// Cómo se reparte lo cobrado entre los dos totales de un contrato. El dueño, 8/12/2026, sobre un contrato en dólares
// y pesos con una seña en pesos más grande que el total en pesos: "en vez de aportar al total, me dice que tengo a
// favor; no debería ser así". Cada cobro, en el orden en que se cargó (primero la seña):
//   - cobrado en una moneda para descontar de la otra (aplica): va a la otra, convertido. Si pasa de lo que falta ahí
//     y en su moneda todavía se debe, lo que sobra vuelve a su moneda (15/12/2026; hasta ese día quedaba a favor).
//   - si no, cubre primero lo que falta en su moneda. Lo que sobra, si el cobro tiene cotización y el contrato tiene
//     total en la otra moneda, se descuenta de la otra hasta cubrirla. Recién lo que pasa de las dos queda "a favor".
//   - sin cotización no se convierte nada: lo que sobra queda en su moneda (saldoTxt lo dice "sin cotización" si
//     todavía se debe la otra). Así ningún contrato cargado antes cambia sus números solo.
// No se guarda cuánto fue a cada total: se calcula cada vez, así que si el total cambia (después de la medición
// pueden cambiar los m²) el reparto se acomoda solo.
// Devuelve lo que falta en cada moneda y, por cobro, cuánto pasó a la otra: pasa (en su moneda) y en (convertido);
// sin: a ese cobro le sobra plata que iría al otro total, y no tiene cotización para pasarla.
function repartir(tot,cobros){
  const falta={USD:tot.USD||0,ARS:tot.ARS||0};
  const det=cobros.map(x=>{
    const m=x.moneda==='USD'?'USD':'ARS',o=m==='USD'?'ARS':'USD',cot=x.cotizacion>0?x.cotizacion:0;
    if(x.aplica&&x.aplica!==m&&cot){
      // Cargado para el otro total: va a ese, convertido, hasta lo que falta ahí. Si pasa de eso mientras en su moneda
      // todavía se debe, lo que sobra vuelve a su moneda (15/12/2026). El dueño, con la captura de un contrato de
      // USD 458 + $ 267.377: un pago de USD 300 cargado para los pesos (el contrato todavía no tenía dólares) dejaba
      // $ 273.623 "a favor" con los USD 458 sin tocar, y "Cobrado" decía $ 267.377 en vez de $ 541.000. Recién lo que
      // pasa de los dos totales queda a favor, como dice la regla del 8/12. Si el pago entra en lo que falta del otro
      // total, o en su moneda no se debe nada, va entero al otro, como siempre. vuelve: lo que volvió (en su moneda).
      const todo=aOtra(x.monto,m,cot),cabe=Math.max(falta[o],0);
      if(todo-cabe>0.004&&falta[m]>0.004){const vuelve=x.monto-aOtra(cabe,o,cot);falta[o]-=cabe;falta[m]-=vuelve;return {pasa:x.monto-vuelve,en:cabe,sin:false,vuelve:vuelve};}
      falta[o]-=todo;return {pasa:x.monto,en:todo,sin:false};
    }
    let pasa=0,en=0,sin=false;
    const sobra=x.monto-Math.max(falta[m],0);
    if(tot[o]>0&&sobra>0.004&&falta[o]>0.004){
      if(!cot)sin=true;
      else{
        const conv=aOtra(sobra,m,cot);
        if(conv<=falta[o]){en=conv;pasa=sobra;}
        else{en=falta[o];pasa=aOtra(en,o,cot);} // cubre la otra y todavía sobra: ese resto queda en su moneda, a favor
        falta[o]-=en;
      }
    }
    falta[m]-=x.monto-pasa;
    return {pasa:pasa,en:en,sin:sin};
  });
  return {falta:falta,det:det};
}
// ¿Un cobro de ese monto pasa de lo que falta en su moneda mientras todavía se debe la otra? Ahí lo que sobra se
// descuenta de la otra, y para eso hace falta la cotización. (sal: lo que falta antes de ese cobro.)
const pasaDeSuMoneda=(monto,moneda,tot,sal)=>{const o=moneda==='USD'?'ARS':'USD';return monto>0&&tot[moneda]>0&&tot[o]>0&&sal[o]>0.004&&monto>Math.max(sal[moneda],0)+0.004;};
// tot: el contrato · pag: lo que entró de verdad, en cada moneda · sal: lo que falta, ya convertido ·
// det: por cada cobro (la seña primero), lo que pasó al otro total
function cuentas(c,v){
  v=v||ver(c);
  const p={USD:0,ARS:0},r=x=>Math.round(x*100)/100,tot={USD:v.total_usd,ARS:v.total_ars},cobros=(v.sena?[v.sena]:[]).concat(c.pagos||[]);
  cobros.forEach(x=>{p[x.moneda]+=x.monto;});
  const rep=repartir(tot,cobros);
  return {tot:tot,pag:{USD:r(p.USD),ARS:r(p.ARS)},sal:{USD:r(rep.falta.USD),ARS:r(rep.falta.ARS)},det:rep.det};
}
// De qué total se descuenta un cobro en esa moneda: del suyo si todavía hay saldo ahí;
// si no, del otro (y entonces hace falta la cotización).
function destino(moneda,tot,sal){
  const otra=moneda==='USD'?'ARS':'USD';
  if(tot[moneda]>0&&(sal[moneda]>0.004||!(tot[otra]>0)))return moneda;
  return tot[otra]>0?otra:moneda;
}
// El dólar del día, el mismo que usa la calculadora: es solo el valor que se propone; se puede cambiar.
// DOLAR_LISTO: dolar.php ya contestó, con el número o sin él. Si no lo consiguió, el de hoy se le pide al servidor,
// que lo tiene anotado si hoy ya lo vio desde otra pantalla (dolarDe).
let DOLAR=0,DOLAR_LISTO=false;
fetch('/calculadora/dolar.php',{cache:'no-store'}).then(r=>r.json()).then(j=>{DOLAR=Math.round(+j.venta||0);DOLAR_LISTO=true;if(F)pintarPagos();else if(document.querySelector('#lista .fila')&&!document.querySelector('.menu'))dibujar();}).catch(()=>{DOLAR_LISTO=true;if(F)pintarPagos();});
// EL DÓLAR DE CADA DÍA (dueño, 10/12/2026). "Dólar del día" es el oficial venta DEL DÍA DE LA SEÑA, aunque se cargue
// después, y los pagos del contrato toman ese mismo dólar. Encontró dos señas del 2/11 con "Dólar del día · 1.565" y "· 1.575": "¿cómo el mismo día
// tiene 2 USD diferente? ¿Es una diferencia intradía? ¿O tenemos otro problema?". Era otro problema: la segunda había
// tomado el dólar del día en que se cargó (el del 16 o el 17/11), con la fecha 2/11 puesta a mano.
// El de hoy es DOLAR. El de un día que ya pasó se le pide al servidor (dolar-dia.php), que lo tiene anotado de ese
// día o lo trae del historial del oficial. dolarDe(fecha) devuelve el número; 0 si de ese día no hay dato (la
// cotización se escribe a mano: no se usa el de otro día); null mientras se está pidiendo.
// SI EL SERVIDOR NO LO CONSIGUE, LO PIDE EL NAVEGADOR (14/12/2026). El dueño, en una seña en pesos: "no me deja poner
// cambio del día, pero hay otros que sí me deja". Pasa con un día que el servidor no vio y para el que el historial
// no le contestó: el botón quedaba apagado. Con dolarDe(fecha, true) el navegador le pide ese día al mismo historial
// público (argentinadatos.com, que deja pedirlo desde una página), con los mismos controles que el servidor. Solo para
// el "Dólar del día" de la seña y la cotización que se propone para un pago sin seña: los dos quedan guardados con
// su número. El dólar del contrato (dc) sigue siendo el que sabe el servidor, así la ventana y el servidor no dicen
// dos cosas distintas. Lo visto manda: el navegador pregunta solo si el servidor no tiene ese día.
const API_DOLAR='/calculadora/api/dolar-dia.php',HIST_DOLAR='https://api.argentinadatos.com/v1/cotizaciones/dolares/oficial/',DOLAR_DE={},DOLAR_AF={};
const corte=ms=>typeof AbortSignal!=='undefined'&&AbortSignal.timeout?AbortSignal.timeout(ms):undefined; // que un pedido colgado no deje "buscando" para siempre
// Un pedido por día y por lugar: lo que no se pudo traer se vuelve a pedir a los 30 segundos.
function dolarPedido(cache,f,traer){
  const d=cache[f];
  if(d&&(d.p||d.v>0||Date.now()-d.t<30000))return d.p?null:d.v;
  cache[f]={p:traer().catch(()=>0).then(v=>{cache[f]={v:v,t:Date.now()};if(F)pintarPagos();})};
  return null;
}
function dolarDe(f,afuera){
  if(!/^\d{4}-\d{2}-\d{2}$/.test(f||'')||!HOY||f>HOY)return 0;
  if(f===HOY){if(DOLAR)return DOLAR;if(!DOLAR_LISTO)return null;}
  if(afuera&&f!==HOY&&DOLAR_AF[f]&&DOLAR_AF[f].v>0)return DOLAR_AF[f].v; // ya lo trajo el navegador: el servidor no lo tenía
  const s=dolarPedido(DOLAR_DE,f,()=>fetch(API_DOLAR+'?fecha='+f,{cache:'no-store',credentials:'same-origin',signal:corte(20000)}).then(r=>r.json()).then(j=>Math.round(+(j&&j.ok&&j.venta)||0)));
  if(s!==0||!afuera||f===HOY)return s; // el historial llega con uno o dos días de atraso: el de hoy no lo tiene
  return dolarPedido(DOLAR_AF,f,()=>fetch(HIST_DOLAR+f.replace(/-/g,'/'),{cache:'no-store',credentials:'omit',referrerPolicy:'no-referrer',signal:corte(10000)})
    .then(r=>r.ok?r.json():null).then(j=>j&&j.fecha===f&&j.casa==='oficial'&&+j.venta>=1&&+j.venta<=1000000?Math.round(+j.venta):0));
}
// Por qué no hay "Dólar del día" de ese día (dd: lo que devolvió dolarDe), para decirlo al lado del botón apagado.
function sinDolar(f,dd,cosa){
  if(dd>0)return '';
  if(f>HOY)return ' · el '+fch(f)+' todavía no llegó: revisá la fecha';
  return dd===null?' · buscando el oficial del '+fch(f)+'…':' · del '+fch(f)+' no hay dato del oficial: '+cosa;
}
// El día de la seña que dice el recuadro (sin fecha, el del contrato; si tampoco, hoy): es el día de su dólar.
function fechaSena(){const a=$('fSenF'),b=$('fFecha');return (a&&a.value)||(b&&b.value)||HOY;}
// Si a la seña se le cambia el día, "Dólar del día" pasa a ser el de ese día: el número que tenía era el del día
// anterior. Si vuelve al día con el que abrió, vuelve el número que tenía anotado. Lo escrito a mano no se toca.
function senaCambioDia(){
  const c=$('fSenC');
  if(!c||c.dataset.ver||c.dataset.modo!=='dia')return; // sin decidir todavía, lo decide pintarPagos con el día nuevo
  const a=F&&F.senaAbre;
  if(a&&a.fija&&fechaSena()===a.fecha)c.dataset.fija=a.fija;
  else{delete c.dataset.fija;c.value='';}
}
// Lo que un cobro dice de su cotización: si fue entero a la otra moneda, " · a $ 1.575 = USD 346,50"; si solo pasó
// lo que sobraba de su total (d, de cuentas().det), " · $ 300.000 a $ 1.500 = USD 200"; si está anotada y no
// convierte nada (una seña en dólares que se descuenta de los dólares), " · dólar a $ 1.500".
const cambioTxt=(x,d)=>{
  if(d&&d.sin)return ' · sin cotización';
  if(!(x.cotizacion>0))return '';
  // cargado para el otro total, pero una parte volvió a su moneda (repartir, 15/12/2026): se dice solo lo que pasó
  if(x.aplica&&x.aplica!==x.moneda&&d&&d.vuelve>0.004)return d.pasa>0.004?' · '+plata(d.pasa,x.moneda)+' a $ '+NF.format(x.cotizacion)+' = '+plata(d.en,x.aplica):' · dólar a $ '+NF.format(x.cotizacion);
  if(x.aplica&&x.aplica!==x.moneda)return ' · a $ '+NF.format(x.cotizacion)+' = '+plata(aOtra(x.monto,x.moneda,x.cotizacion),x.aplica);
  if(d&&d.pasa>0.004)return ' · '+plata(d.pasa,x.moneda)+' a $ '+NF.format(x.cotizacion)+' = '+plata(d.en,x.moneda==='USD'?'ARS':'USD');
  return ' · dólar a $ '+NF.format(x.cotizacion); // anotada con el cobro: no convierte nada (8/12/2026)
};
const partes=o=>['USD','ARS'].filter(m=>Math.abs(o[m])>0.004).map(m=>plata(o[m],m));
const partesR=o=>['USD','ARS'].filter(m=>Math.abs(o[m])>=0.5).map(m=>plataR(o[m],m));
// Saldo: lo que falta cobrar en cada moneda. Si se cobró de más, queda "a favor". Pero si en una moneda sobra y en la
// otra todavía se debe, esa plata no está a favor: le falta la cotización para descontarse de la otra (dueño,
// 8/12/2026: "me dice que tengo a favor, no debería ser así"). Se dice "sin cotización" hasta que alguien la ponga.
// l: los renglones enteros ("$ 300.000 sin cotización"), para la ventana y la exportación. En la planilla ese texto
// no entra en la columna (158 px en 110): ahí van los montos solos (lm) y el aviso en un renglón propio (sinCot).
function saldoTxt(n,redondo){
  if(!n.tot.USD&&!n.tot.ARS)return {cls:'nada',l:['Sin total']};
  const p=(v,m)=>redondo&&Math.abs(v)>=1?plataR(v,m):plata(v,m); // un resto de centavos no se redondea a "$ 0": se dice entero
  const ms=['USD','ARS'].filter(m=>Math.abs(n.sal[m])>0.004);
  if(!ms.length)return {cls:'ok',l:['Pagado']};
  const cola=m=>n.sal[m]>0?'':(n.sal[m==='USD'?'ARS':'USD']>0.004?' sin cotización':' a favor');
  const sinCot=ms.some(m=>cola(m)===' sin cotización');
  return {cls:ms.some(m=>n.sal[m]>0.004)?'debe':'ok',l:ms.map(m=>p(Math.abs(n.sal[m]),m)+cola(m)),sinCot:sinCot,lm:ms.map(m=>p(Math.abs(n.sal[m]),m)+(cola(m)===' a favor'?cola(m):''))};
}
// Qué parte del contrato ya se cobró, de 0 a 1 (null si no hay total). Es para la barra. Con dólares y pesos en el
// mismo contrato, los dos totales se juntan con d, el dólar del contrato (el de la seña: no cambia de un día para el
// otro, y es el dólar con el que el contrato convierte todo; 11/12/2026). Sin d (el contrato no tiene seña, o es la
// suma de un mes) se juntan al dólar de hoy, que es una aproximación; los números de al lado son los exactos.
function fraccion(n,d){
  const tu=n.tot.USD||0,ta=n.tot.ARS||0;
  if(!(tu>0||ta>0))return null;
  const su=Math.max(n.sal.USD,0),sa=Math.max(n.sal.ARS,0);
  let f;
  if(tu>0&&ta>0){const j=d>0?d:DOLAR;if(!(j>0))return null;f=1-(su*j+sa)/(tu*j+ta);}
  else f=tu>0?1-su/tu:1-sa/ta;
  return Math.max(0,Math.min(1,f));
}
const barraHtml=(f,rotulo)=>{const pc=Math.round(f*100);return '<div class="avance" role="img" aria-label="'+(rotulo||'Cobrado')+' '+pc+' %"><i style="width:'+(f>0?Math.max(4,pc):0)+'%"></i></div>';};
// Enlazado, pero la ficha no está entre las obras vivas del tablero. Se dice por qué.
// Archivada es lo normal al terminar la obra; "no existe" es un enlace roto y se puede desenlazar.
const FUERA={archivada:['Archivada','Obra entregada. El contrato queda.'],papelera:['En la papelera','Su ficha está en la papelera del tablero.']};
function sinFichaHtml(c){
  if(!TABLERO_OK)return '<div class="fila-e"><span class="etapa fuera">Sin datos del tablero</span></div><small>No se pudo leer el tablero</small>';
  const f=FUERA[c.ficha];
  if(f)return '<div class="fila-e"><span class="etapa fuera">'+f[0]+'</span></div><small>'+f[1]+'</small>';
  return '<div class="fila-e"><span class="etapa rota">No existe en el tablero</span></div><small class="rojo">'+(+c.enlace.cliente_nro>=90000?'Era una ficha cargada a mano':'La ficha '+esc(keyDe(c))+' ya no está')+'</small><button type="button" class="btn chico" data-desenlazar="'+esc(c.id)+'">Desenlazar</button>';
}
// Lo que se dice de la obra debajo de su etapa: el turno (si la etapa lleva) y el plazo. "t" es todo junto;
// "turno" y "plazo" van por separado para que en la planilla solo "Plazo vencido" quede en rojo.
// ¿El medidor de la ficha es "Sin medición"? (una mesada que se retira y de la que el cliente trae las medidas)
const sinMed=k=>(k.medidor||[]).length===1&&k.medidor[0]===SIN_MED;
function etapaDet(k){
  let turno='';
  if(k.etapa==='medir')turno=sinMed(k)?'Sin medición':(k.medido_at?'Medida el '+fch(k.medido_at):(k.fecha?'Medición '+fch(k.fecha):'Sin fecha de medición'));
  else if(k.etapa==='instalar')turno=k.fecha?(k.retira?'Retiro ':'Instalación ')+fch(k.fecha)+(k.hora?' · '+k.hora:''):(k.retira?'Sin día de retiro':'Sin turno de instalación');
  const venc=!!k.limite&&k.limite<HOY&&k.etapa!=='archivar';
  const plazo=k.limite&&k.etapa!=='archivar'?(venc?'Plazo vencido':'Vence '+fch(k.limite)):'';
  return {t:[turno,plazo].filter(Boolean).join(' · '),rojo:venc,turno:turno,plazo:plazo};
}
const BACHA={nuestra:'Nuestra',cliente:'Del cliente',no:'No lleva'};
// Cómo entró un pago. "Punto de venta" es el posnet (dueño, 8/12/2026: "en nuevo pago, en el cómo, debemos agregar
// la opción punto de venta"); entra en pesos, como la transferencia. La lista que acepta el servidor es cerrada y está
// en _contratos.php (bs_contrato_medio): para sumar un medio se toca ahí y acá.
const MEDIO={efectivo:'Efectivo',transferencia:'Transferencia',punto_venta:'Punto de venta'};
// El modelo va con la pileta nuestra y con la del cliente (7/12/2026; antes, en el contrato, solo con la nuestra).
const conModelo=b=>b==='nuestra'||b==='cliente';
const bachaTxt=v=>v.bacha?BACHA[v.bacha]+(conModelo(v.bacha)&&v.bacha_modelo?' · modelo '+v.bacha_modelo:''):'';

async function cargar(){
  try{
    const [a,t]=await Promise.all([pedir(API),pedir(API_T).catch(()=>null)]);
    CONTRATOS=a.contratos;HOY=a.hoy;VENDEDORES=a.vendedores||[];PROCEDENCIAS=a.procedencias||[];EN_PAPELERA=a.papelera||0;
    $('papB').hidden=!EN_PAPELERA;$('papB').textContent='Papelera · '+EN_PAPELERA;
    if(!mes)mes=HOY.slice(0,7);
    TABLERO_OK=!!t;CARDS={};ETAPAS={};
    if(t){t.cards.forEach(k=>{CARDS[k.key]=k;});t.etapas.forEach(e=>{ETAPAS[e.id]=e.titulo;});SIN_MED=t.sin_medicion||SIN_MED;PLAZO_RET=t.plazo_retira||PLAZO_RET;}
    $('err').hidden=true;
    dibujar();
    pasarNros();
    pasarRetira();
    pasarSenaFecha();
    // Primero el contrato toma lo que cambió en sus fichas (un teléfono borrado en el tablero se borra acá) y recién
    // después se le completa a cada ficha lo que le falte: al revés, el dato borrado volvía solo.
    traerDeFichas().then(pasarNombres);
  }catch(e){$('err').textContent=e.message;$('err').hidden=false;$('lista').innerHTML='<div class="vacio">No se pudo cargar la lista.</div>';}
}
// El N° del contrato se ve también en su ficha del tablero (dueño, 17/11/2026). Una ficha cargada a mano
// dice "Sin N°"; si está enlazada con un contrato que tiene N°, pasa a mostrar ese, en el tablero y en el
// calendario. El dueño del dato es el contrato: se le pasa al guardar, al enlazar y al abrir esta página;
// si el contrato se desenlaza, se borra o pierde el N°, la ficha vuelve a "Sin N°".
// No muda la ficha a ningún presupuesto (eso se sigue haciendo desde "Editar obra" en el tablero).
// Solo lo hace quien puede editar contratos; si el tablero no contesta, no pasa nada.
let pasandoNros=false;
async function pasarNros(){
  if(!EDITA||!TABLERO_OK||pasandoNros)return;
  const nroDe=c=>/^\d{1,6}(-\d{1,3})?$/.test(String(c.nro||'').trim())?String(c.nro).trim():'';
  const cambios=[],con={};
  CONTRATOS.forEach(c=>{const k=cardDe(c);if(k&&k.manual){con[k.key]=1;if((k.nro_contrato||'')!==nroDe(c))cambios.push([k,nroDe(c)]);}});
  Object.keys(CARDS).forEach(key=>{const k=CARDS[key];if(k.manual&&k.nro_contrato&&!con[key])cambios.push([k,'']);});
  if(!cambios.length)return;
  pasandoNros=true;
  for(const x of cambios){
    try{await pedir(API_T,{cliente_nro:x[0].cliente_nro,sub:x[0].sub,accion:'nro_contrato',nro:x[1]});x[0].nro_contrato=x[1];}catch(e){}
  }
  pasandoNros=false;
}
// "Se retira" (dueño, 4/12/2026): el dato es del contrato y la ficha enlazada lo sigue. Se le pasa al guardar el
// contrato, al cargarlo en Por medir, al enlazar y, por si algo de eso no llegó, al abrir esta página. La ficha de
// un contrato desenlazado no se toca: queda como estaba hasta que se enlace con otro.
// Solo lo hace quien puede editar contratos; si el tablero no contesta, no pasa nada.
let pasandoRetira=false;
async function pasarRetira(){
  if(!EDITA||!TABLERO_OK||pasandoRetira)return;
  const cambios=[];
  CONTRATOS.forEach(c=>{const k=cardDe(c);if(k&&!!k.retira!==(c.retira==='si'))cambios.push([k,c.retira==='si']);});
  if(!cambios.length)return;
  pasandoRetira=true;
  let hubo=false;
  for(const x of cambios){
    try{await pedir(API_T,{cliente_nro:x[0].cliente_nro,sub:x[0].sub,accion:'retira',valor:x[1]});x[0].retira=x[1];hubo=true;}catch(e){}
  }
  pasandoRetira=false;
  if(hubo)dibujar();
}
// El día de la seña de la ficha sigue al del contrato, que es donde manda la plata (dueño, 9/12/2026: "en el
// calendario, en la ficha, necesito ver las fechas de seña"; el calendario no lee contratos: lee la ficha). Vale
// solo cuando es la misma seña (misma moneda y mismo monto) y lo que cambia es el día: una seña que entró por el
// contrato y llegó al tablero otro día, o una fecha que se corrigió acá. No toca ningún monto.
let pasandoSenaF=false;
async function pasarSenaFecha(){
  if(!EDITA||!TABLERO_OK||pasandoSenaF)return;
  const cambios=[];
  CONTRATOS.forEach(c=>{const k=cardDe(c),s=c.sena,t=k&&k.sena;
    if(s&&t&&typeof k.sena_fecha==='string'&&s.moneda===t.moneda&&Math.abs(s.monto-t.monto)<1&&/^\d{4}-\d{2}-\d{2}$/.test(s.fecha||'')&&s.fecha<=HOY&&s.fecha!==k.sena_fecha)cambios.push([k,s.fecha]);});
  if(!cambios.length)return;
  pasandoSenaF=true;
  for(const x of cambios){
    try{await pedir(API_T,{cliente_nro:x[0].cliente_nro,sub:x[0].sub,accion:'sena_fecha',fecha:x[1]});x[0].sena_fecha=x[1];}catch(e){}
  }
  pasandoSenaF=false;
}
// El contrato completa lo que le falta a su ficha: nombre, teléfono y dirección (dueño, 17 y 18/11/2026).
// Un presupuesto hecho sin saber el nombre trae el teléfono en su lugar y casi nunca trae la dirección:
// al cargarlo en Por medir la ficha entraba "sin nombre" y sin dónde ir a medir, aunque el contrato lo tuviera.
// Nunca pisa un dato que la ficha ya tiene: solo llena el que falta (el nombre "falta" si no tiene letras).
// Cambiar esos datos es otra cosa: desde el 11/12/2026 se cambian acá o en el tablero, con confirmación (guardar()).
// Solo lo hace quien puede editar contratos; si el tablero no contesta, no pasa nada.
// Corre DESPUÉS de traerDeFichas() (ver cargar()): si en el tablero se borró un dato, primero el contrato lo
// sigue, y recién entonces se mira qué le falta a la ficha. Al revés, el dato borrado volvía solo desde el contrato.
const tieneLetras=s=>/[a-záéíóúüñ]/i.test(String(s||''));
// Un número, una persona (barrido del 18/11/2026): si la ficha enlazada parece de OTRA persona que el
// contrato (teléfonos distintos, o nombres sin nada en común), no se le completa nada. Mejor una ficha con
// un dato vacío que una ficha con el nombre de uno y la dirección de otro.
function otraPersona(k,c){
  const tel=s=>{const n=String(s||'').replace(/\D/g,'');return n.length>=8?n.slice(-8):'';};
  const ta=tel(k.celular)||(tieneLetras(k.nombre)?'':tel(k.nombre)),tb=tel(c.telefono);
  if(ta&&tb)return ta!==tb;
  if(!tieneLetras(k.nombre)||!tieneLetras(c.cliente))return false;
  const pal=s=>String(s).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9 ]/g,' ').split(' ').filter(w=>w.length>=3);
  const a=pal(k.nombre),b=pal(c.cliente);
  return !a.some(x=>b.some(y=>x===y||x.indexOf(y)===0||y.indexOf(x)===0));
}
let pasandoNombres=false;
async function pasarNombres(){
  if(!EDITA||!TABLERO_OK||pasandoNombres)return;
  const t=s=>String(s||'').trim(),cambios=[];
  CONTRATOS.forEach(c=>{
    const k=cardDe(c);if(!k||otraPersona(k,c))return;
    const b={};
    if(!tieneLetras(k.nombre)&&tieneLetras(c.cliente))b.nombre=t(c.cliente).slice(0,120);
    if(!t(k.celular)&&t(c.telefono))b.celular=telLindo(c.telefono).slice(0,40);
    if(!t(k.direccion)&&t(c.direccion))b.direccion=t(c.direccion).slice(0,200);
    if(Object.keys(b).length)cambios.push([k,b]);
  });
  if(!cambios.length)return;
  pasandoNombres=true;
  for(const x of cambios){
    try{await pedir(API_EDITAR,Object.assign({cliente_nro:x[0].cliente_nro,sub:x[0].sub,auto:1},x[1]));Object.assign(x[0],x[1]);}catch(e){}
  }
  pasandoNombres=false;
  dibujar();
}
// La seña y la nota de cada ficha pasan a su contrato (dueño, 19/11/2026). El tablero avisa cuando se guardan;
// esto levanta lo que haya quedado sin pasar: lo cargado antes de este cambio, o una nota guardada desde el
// calendario. Las reglas (qué pasa y qué no) están en el servidor: contratos.php, bs_contrato_traer().
let trayendo=false;
async function traerDeFichas(){
  if(!EDITA||trayendo||!CONTRATOS.some(c=>c.traer))return;
  trayendo=true;
  try{
    const r=await pedir(API,{accion:'de_fichas'});
    // r.datos: contratos que tomaron un dato compartido que cambió en su ficha (nombre, teléfono, dirección, material
    // o pileta: 11/12/2026). No se avisa: en la pantalla ya se veía el de la ficha.
    if(r.senas||r.notas||r.datos){
      CONTRATOS=(await pedir(API)).contratos;
      dibujar();
      const p=[];
      if(r.senas)p.push(r.senas===1?'la seña de 1 ficha':'la seña de '+r.senas+' fichas');
      if(r.notas)p.push(r.notas===1?'la nota de 1 ficha':'la nota de '+r.notas+' fichas');
      if(p.length)toast('Del tablero pasó '+p.join(' y ')+'.');
    }else CONTRATOS.forEach(c=>{c.traer=false;});
  }catch(e){}
  trayendo=false;
}
// La seña que se carga o se cambia en el tablero pasa sola al contrato (dueño, 19/11/2026; antes no se pisaban
// nunca). Si aun así difieren, se avisa: son las que ya venían distintas, o las que no pueden pasar solas.
// Por qué no pasó, dicho para quien lo tiene que arreglar.
function senaPorQue(c,dif){
  if(dif.t&&!dif.s){
    const otra=dif.t.moneda==='USD'?'ARS':'USD',tot={USD:c.total_usd,ARS:c.total_ars};
    if(!(tot[dif.t.moneda]>0)&&tot[otra]>0)return 'No pasó sola porque entró en '+(dif.t.moneda==='USD'?'dólares':'pesos')+' y este contrato tiene el total en '+(otra==='USD'?'dólares':'pesos')+': cargala acá con su cotización.';
    if((c.pagos||[]).length)return 'No pasó sola porque este contrato ya tiene pagos cargados y se podría contar dos veces: si falta, cargala acá.';
  }
  return 'La del tablero pasa sola cuando se carga o se cambia allá; estas dos ya venían distintas. Corregí la que esté mal.';
}
// No es diferencia que sea la misma plata dicha de otra forma: la seña en dólares con su cotización
// contra la del tablero en pesos, o el tablero con todo lo cobrado anotado como seña.
// Devuelve null si coinciden, o {t: la del tablero, s: la del contrato, txt}.
function senaDif(c){
  if(!PLATA)return null; // sin ver la plata no hay nada que comparar
  const k=cardDe(c);
  if(!k)return null;
  const t=k.sena||null,s=c.sena||null,igual=(a,b)=>Math.abs(a-b)<1;
  if(!t&&!s)return null;
  if(t&&s){
    if(t.moneda===s.moneda&&igual(t.monto,s.monto))return null;
    const a={USD:0,ARS:0};aplicar(a,s);
    if(igual(a[t.moneda],t.monto))return null;
  }
  if(t){
    const a={USD:0,ARS:0};(s?[s]:[]).concat(c.pagos||[]).forEach(x=>aplicar(a,x));
    if(a[t.moneda]>0&&igual(a[t.moneda],t.monto))return null;
  }
  const txt=t&&s?'En el tablero la seña figura '+plata(t.monto,t.moneda)+'; acá, '+plata(s.monto,s.moneda)+'.'
    :(t?'En el tablero figura una seña de '+plata(t.monto,t.moneda)+' y acá no hay ninguna cargada.':'Acá hay una seña de '+plata(s.monto,s.moneda)+' y en el tablero no está tildada.');
  return {t:t,s:s,txt:txt};
}
// Obras vivas en el tablero que no tienen contrato acá. Con el tablero sin leer, no se sabe: ninguna.
const sinContrato=()=>{const con={};CONTRATOS.forEach(c=>{if(c.enlace)con[keyDe(c)]=1;});return Object.keys(CARDS).map(k=>CARDS[k]).filter(k=>!con[k.key]).sort((a,b)=>llano(a.nombre)<llano(b.nombre)?-1:1);};
// Un contrato cierra limpio con las tres cosas: N°, presupuesto adjunto y enlazado con el tablero.
const completo=c=>!!(c.nro&&c.archivo&&c.enlace);
const sumar=(l)=>{const s={tot:{USD:0,ARS:0},pag:{USD:0,ARS:0},deb:{USD:0,ARS:0},conSaldo:0};l.forEach(c=>{const n=cuentas(c);let debe=false;['USD','ARS'].forEach(m=>{s.tot[m]+=n.tot[m];s.pag[m]+=n.pag[m];if(n.sal[m]>0.004){s.deb[m]+=n.sal[m];debe=true;}});if(debe)s.conSaldo++;});return s;};
const debe=c=>{const n=cuentas(c);return n.sal.USD>0.004||n.sal.ARS>0.004;};
const pagado=c=>{const n=cuentas(c);return (n.tot.USD>0||n.tot.ARS>0)&&!debe(c);};
// Filtros de control: lo que hay que perseguir.
// Sin turno (dueño, 18/11/2026): la obra está en Por medir o Por instalar y todavía no tiene su turno.
// En Por medir alcanza con el día; en Por instalar hacen falta día y hora. Lo dice el tablero.
function sinTurno(c){
  const k=cardDe(c);if(!k)return false;
  if(k.etapa==='medir')return !k.fecha&&!k.medido_at&&!(k.checks&&k.checks.medido);
  // la que se retira no lleva hora: le alcanza con el día en que pasa a buscarla
  if(k.etapa==='instalar')return (!k.fecha||(!k.hora&&!k.retira))&&!(k.checks&&k.checks.instalado);
  return false;
}
// Exportar a CSV (dueño, 18/11/2026): baja lo que está en pantalla, con el mes, la búsqueda y los filtros puestos.
// Mismo formato que "Exportar tablero" (punto y coma, se abre directo en Excel). La plata va solo si quien
// exporta la puede ver. El archivo tiene nombres, teléfonos y direcciones de clientes: no se sube al repo.
let EN_PANTALLA=[];
function exportarCSV(){
  const filas=EN_PANTALLA;
  if(!filas.length){toast('No hay contratos en pantalla para exportar.');return;}
  const dia=iso=>/^\d{4}-\d{2}-\d{2}/.test(iso||'')?iso.slice(8,10)+'/'+iso.slice(5,7)+'/'+iso.slice(0,4):'';
  const nro=n=>Math.abs(n||0)>0.004?String(Math.round(n*100)/100).replace('.',','):'';
  const kd=c=>cardDe(c),V=c=>ver(c),N=c=>cuentas(c,ver(c));
  const sn=v=>v==='si'?'SI':(v==='no'?'NO':(v==='cf'?'Consumidor final':''));
  const cols=[
    ['Fecha',c=>dia(c.fecha)],['N° de contrato',c=>c.nro],
    ['Nombre y apellido',c=>V(c).cliente],['Teléfono',c=>telLindo(V(c).telefono)],['Dirección',c=>V(c).direccion],
    ['Vendedor',c=>c.vendedor],['Procedencia',c=>c.procedencia],['Material',c=>V(c).material],['Medidas',c=>c.medidas]
  ].concat(!PLATA?[]:[
    ['Total USD',c=>nro(N(c).tot.USD)],['Total $',c=>nro(N(c).tot.ARS)],['Cobrado USD',c=>nro(N(c).pag.USD)],['Cobrado $',c=>nro(N(c).pag.ARS)],
    ['Saldo USD',c=>nro(N(c).sal.USD)],['Saldo $',c=>nro(N(c).sal.ARS)],['Seña',c=>c.sena?plata(c.sena.monto,c.sena.moneda):''],
    ['Estado del cobro',c=>saldoTxt(N(c)).l.join(' + ')]
  ]).concat([
    ['Factura',c=>sn(c.factura)],['Muebles',c=>sn(c.muebles)],['Se retira',c=>sn(c.retira)],['Pileta',c=>V(c).bacha?BACHA[V(c).bacha]:''],['Modelo de bacha',c=>conModelo(V(c).bacha)?V(c).bacha_modelo:''],
    ['Presupuesto adjunto',c=>c.archivo?'SI':'NO'],['Enlazado con el tablero',c=>kd(c)?'SI':(c.enlace?'La ficha ya no está en el tablero':'NO')],['Completo',c=>completo(c)?'SI':'NO'],
    ['Etapa',c=>kd(c)?(ETAPAS[kd(c).etapa]||kd(c).etapa):''],
    ['Medición',c=>{const k=kd(c);return k?(k.medido_at?'Medida el '+dia(k.medido_at):(k.etapa==='medir'&&k.fecha?dia(k.fecha)+(k.hora?' '+k.hora:''):'')):dia(c.medicion);}],
    ['Instalación',c=>{const k=kd(c);return k&&k.etapa==='instalar'&&k.fecha?dia(k.fecha)+(k.hora?' '+k.hora:''):'';}],
    ['Sin turno',c=>sinTurno(c)?'SI':''],
    ['Plazo de entrega',c=>{const k=kd(c);return k&&k.limite&&k.etapa!=='archivar'?dia(k.limite)+(k.limite<HOY?' (vencido)':''):'';}],
    ['Notas',c=>c.nota]
  ]);
  const celda=v=>{
    let t=String(v==null?'':v).replace(/\r?\n/g,' ').trim();
    if(/^[=+\-@]/.test(t)&&!/^-?\d+(,\d+)?$/.test(t))t="'"+t; // que Excel no lo tome como fórmula (un número negativo no lo es)
    return /[";]/.test(t)?'"'+t.replace(/"/g,'""')+'"':t;
  };
  const csv='\uFEFF'+[cols.map(k=>celda(k[0])).join(';')].concat(filas.map(c=>cols.map(k=>celda(k[1](c))).join(';'))).join('\r\n')+'\r\n';
  const a=document.createElement('a');
  a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'}));
  a.download='relacion-contrato-'+(llano(q).trim()?'busqueda':mes)+'-'+HOY+'.csv';
  document.body.appendChild(a);a.click();a.remove();
  setTimeout(()=>URL.revokeObjectURL(a.href),4000);
  toast('Exportados '+filas.length+(filas.length===1?' contrato':' contratos')+' · '+a.download,true);
}
// La etapa del tablero como filtro de la planilla: '' = todas, 'sin' = los que no están cargados en el tablero.
let fEtapa='';
let fAbierto=false; // el panel de los filtros, abierto o cerrado
const etapaOk=c=>{if(!fEtapa)return true;const k=cardDe(c);return fEtapa==='sin'?!c.enlace:(!!k&&k.etapa===fEtapa);};
// De dónde llegó el cliente (dueño, 20/11/2026: "filtrar por lo que es Publicidad/Página y lo que es Alberdi").
// Se elige aparte, como la etapa, y se combina con los demás filtros. 'sin' = contratos sin procedencia puesta.
let fProc='';
const PROC_PUB='Publicidad/Página'; // la que lleva el nombre resaltado
const procOk=c=>!fProc||(fProc==='sin'?!c.procedencia:c.procedencia===fProc);
// Dos grupos, con una raya fina en el medio: cómo están (plata y completos) y qué les falta (lo que hay que perseguir).
const FILTROS_FALTA=['sueltos','sinver','sinnro','sinturno','sena'];
const FILTROS=[['todos','Todos',()=>true],['saldo','Con saldo',debe],['pagados','Pagados',pagado],['completos','Completos',completo],['sueltos','Sin cargar al tablero',c=>!c.enlace],['sinver','Sin verificar',c=>!c.archivo],['sinnro','Sin N°',c=>!c.nro],['sinturno','Sin turno',sinTurno],['sena','Seña distinta',c=>!!senaDif(c),true]].filter(f=>PLATA||['saldo','pagados','sena'].indexOf(f[0])<0);
const SN=v=>v==='si'?'<span class="sn si">Sí</span>':(v==='no'?'<span class="sn no">No</span>':(v==='cf'?'<span class="sn si" title="Factura a consumidor final">CF</span>':''));
const PIL={nuestra:'Nuestra',cliente:'Cliente',no:'No'};

function dibujar(){
  $('lista').classList.toggle('por-dia',orden==='fecha'); // por día: franja entre días y la fecha una sola vez
  const pr=CONTRATOS.filter(c=>c.prueba).length;
  $('avisoP').hidden=!pr;
  if(pr)$('avisoP').innerHTML='<span>'+(pr===1?'Hay 1 renglón de prueba.':'Hay '+pr+' renglones de prueba.')+' No son contratos reales y cuentan en los números hasta que los borres.</span><button type="button" class="btn chico" data-borrar-prueba>Borrar los de prueba</button>';
  const sc=sinContrato();
  $('avisoS').hidden=!sc.length;
  if(sc.length)$('avisoS').innerHTML='<span>'+(sc.length===1?'Hay <b>1 obra</b> en el tablero sin contrato.':'Hay <b>'+sc.length+' obras</b> en el tablero sin contrato.')+'</span><button type="button" class="btn chico" data-sin-contrato>Verlas</button>';
  const t=llano(q).trim(),buscando=!!t;
  const qTel=telFormas(q); // lo escrito es un teléfono, en cualquiera de sus formas (o null)
  $('mesTxt').textContent=buscando?'Todos los meses':mesTxt(mes);
  $('mesAnt').disabled=$('mesSig').disabled=buscando;
  $('mesHoy').hidden=buscando||mes===HOY.slice(0,7);
  if(!CONTRATOS.length){
    EN_PANTALLA=[];
    $('res').hidden=$('filtros').hidden=true;
    $('lista').innerHTML='<div class="vacio"><h2>Todavía no hay contratos</h2>'+(EDITA?'Acá va un renglón por cada cliente que contrata: el total, la seña y lo que falta cobrar.<br>Desde cada renglón se puede cargar la obra en Por medir del tablero.':'Acá va un renglón por cada cliente que contrata.')+'<div class="btns-v"><button type="button" class="btn pri" data-nuevo>+ Nuevo contrato</button>'+(YO.puede.mantenimiento?'<button type="button" class="btn" data-prueba>Cargar 3 de prueba</button>':'')+'</div></div>';
    return;
  }
  // El mes (por la fecha del contrato). Buscando, todos los meses.
  const delMes=CONTRATOS.filter(c=>{
    if(!buscando)return (c.fecha||'').slice(0,7)===mes;
    const v=ver(c);
    if(qTel&&telCoincide(qTel,v.telefono))return true; // el teléfono, pegado como venga: con +54, con el 9, con el 15 o todo junto
    return llano([v.cliente,c.nro,keyDe(c),v.material,c.vendedor,c.procedencia,v.telefono,v.direccion,c.contrato,c.nota].join(' ')).indexOf(t)>=0;
  });
  // Procedencia: las dos de la lista van siempre (aunque en el mes haya cero), para poder dejar el filtro puesto
  // y pasar de un mes a otro. Después, si quedó algún contrato con otro texto, ese texto; y los que no tienen.
  // Se resuelve antes de sumar: si el filtro puesto ya no existe en este mes se suelta acá, y no con el resumen ya armado.
  const porPr={};delMes.forEach(c=>{const p=c.procedencia||'sin';porPr[p]=(porPr[p]||0)+1;});
  const opsPr=PROCEDENCIAS.map(p=>[p,p]).concat(Object.keys(porPr).filter(p=>p!=='sin'&&PROCEDENCIAS.indexOf(p)<0).sort().map(p=>[p,p])).concat(porPr.sin?[['sin','Sin procedencia']]:[]);
  if(fProc&&!opsPr.some(o=>o[0]===fProc))fProc='';
  // Lo que se ve es lo que se suma: arriba, en los filtros y en el pie. Los de prueba cuentan
  // mientras existan (el cartel lo avisa), así ningún número contradice a otro.
  // Con una procedencia elegida, el resumen de arriba es el de esa procedencia: los contratos, lo contratado, lo
  // cobrado y lo que falta cobrar, del mes y de todos los meses (dueño, 6/12/2026: "cuando filtre por procedencia
  // deben también filtrarse los totales y los debes, arriba y a lo último"). Los otros filtros (Con saldo, la
  // etapa…) no lo cambian: arriba se lee el mes; lo que queda en la lista lo suma el pie.
  // Que los números son de una procedencia lo dice un renglón propio, arriba de las cajas: vale para las cinco
  // (también la de todos los meses) y no le cambia el ancho a ninguna. Va último en el HTML y primero a la vista
  // (order), para no correr la cuenta de las cajas que usan los estilos (:first-child, :nth-child).
  const base=delMes.filter(procOk),s=sumar(base),todo=sumar(CONTRATOS.filter(procOk)),hayDeuda=partes(s.deb).length>0;
  const prCartel=!fProc?'':'<p class="res-pr">'+(fProc==='sin'?'<b>Sin procedencia</b>':'Procedencia: <b>'+esc(fProc)+'</b>')+'</p>';
  const linea=o=>{const p=partesR(o);return p.map((x,i)=>'<span>'+x+(i<p.length-1?' <i>+</i>':'')+'</span>').join(' ');}; // cada monto, una pieza que no se parte
  const fMes=fraccion({tot:s.tot,sal:s.deb}); // de lo contratado en el mes, cuánto entró
  $('res').hidden=false;
  $('res').innerHTML='<div><div class="t">Contratos</div><div class="v">'+base.length+(base.length?'<small>'+base.filter(completo).length+' de '+base.length+' completos</small>':'')+'</div></div>'
    +(!RESUMEN?'':'<div><div class="t">Contratado</div><div class="v'+(linea(s.tot)?'':' nada')+'">'+(linea(s.tot)||'—')+'</div></div>'
    +'<div class="cobr"><div class="t">Cobrado</div><div class="v'+(linea(s.pag)?'':' nada')+'">'+(linea(s.pag)||'—')+'</div>'+(fMes!=null?'<div class="medidor">'+barraHtml(fMes,'Cobrado del mes')+'<span>'+Math.round(fMes*100)+' % de lo contratado</span></div>':'')+'</div>'
    +'<div class="debe'+(hayDeuda?'':' cero')+'"><div class="t">Por cobrar</div><div class="v'+(hayDeuda||base.length?'':' nada')+'">'+(linea(s.deb)||(base.length?'Nada':'—'))+'</div></div>'
    +(buscando?'':'<div class="tod"><div class="t">Por cobrar, todos los meses</div><div class="v">'+(linea(todo.deb)||'Nada')+'</div></div>'))
    +prCartel;
  totAjustar();
  if(!FILTROS.some(f=>f[0]===filtro))filtro='todos';
  $('filtros').hidden=!delMes.length;
  if(!delMes.length)fAbierto=false;
  // La etapa se elige aparte y se combina con el filtro de al lado ("Por instalar" + "Sin turno", por ejemplo).
  const porEt={};delMes.forEach(c=>{const k=cardDe(c),e=k?k.etapa:(c.enlace?'':'sin');if(e)porEt[e]=(porEt[e]||0)+1;});
  if(fEtapa&&!porEt[fEtapa])fEtapa='';
  const opsEt=TABLERO_OK?Object.keys(ETAPAS).filter(e=>porEt[e]).map(e=>[e,ETAPAS[e]]).concat(porEt.sin?[['sin','Sin cargar al tablero']]:[]):[];
  // LOS FILTROS (10/12/2026): un botón que abre el panel, y al lado lo que está puesto. Son las mismas tres cosas de
  // antes (qué mostrar, la etapa y la procedencia), con las mismas cantidades; se combinan igual.
  const fx=FILTROS.find(f=>f[0]===filtro)[2];
  const nLista=delMes.filter(etapaOk).filter(procOk).filter(fx).length;
  const puestos=[]; // [qué, cómo se llama]
  if(filtro!=='todos')puestos.push(['filtro',FILTROS.find(f=>f[0]===filtro)[1]]);
  if(fEtapa)puestos.push(['etapa',(opsEt.find(o=>o[0]===fEtapa)||[0,fEtapa])[1]]);
  if(fProc)puestos.push(['proc',(opsPr.find(o=>o[0]===fProc)||[0,fProc])[1]]);
  const op=(attr,val,txt,n,on,cls)=>'<button type="button" class="f-op'+(on?' on':'')+(n===0?' cero':'')+(cls||'')+'" '+attr+'="'+esc(val)+'" data-k="'+attr.slice(5)+':'+esc(val)+'" aria-pressed="'+on+'"><span>'+esc(txt)+'</span>'+(n==null?'':'<i>'+n+'</i>')+'</button>';
  let raya=false;
  const colMostrar=FILTROS.filter(f=>(!f[3]||delMes.some(f[2])||filtro===f[0])&&(f[0]!=='sinturno'||TABLERO_OK)).map(f=>{
    const n=delMes.filter(etapaOk).filter(procOk).filter(f[2]).length,falta=FILTROS_FALTA.indexOf(f[0])>=0,sep=!raya&&falta?'<div class="f-raya" aria-hidden="true"></div>':'';
    if(sep)raya=true;
    return sep+op('data-filtro',f[0],f[1],n,filtro===f[0],falta?' falta':'');
  }).join('');
  // Lo que tenía el foco adentro de los filtros lo conserva al redibujar (se redibuja con cada opción que se toca).
  const fAct=document.activeElement,fK=fAct&&$('filtros').contains(fAct)?fAct.dataset.k:null,fSc=$('fPanel')?$('fPanel').scrollTop:0;
  $('filtros').innerHTML='<button type="button" class="f-btn" id="fBtn" data-k="b" aria-haspopup="true" aria-expanded="'+fAbierto+'" aria-controls="fPanel">'+ICO_FIL+'Filtros</button>'
    +puestos.map(x=>'<button type="button" class="f-chip" data-quitar="'+x[0]+'" data-k="q:'+x[0]+'" aria-label="Quitar el filtro '+esc(x[1])+'">'+esc(x[1])+'<span aria-hidden="true">×</span></button>').join('')
    +(puestos.length?'<span class="f-n">'+nLista+' de '+delMes.length+'</span>':'')
    +(puestos.length>1?'<button type="button" class="f-quitar" data-quitar="todo" data-k="q:todo">Quitar filtros</button>':'')
    +'<div class="f-fondo" data-f-cerrar'+(fAbierto?'':' hidden')+'></div>'
    +'<div class="f-panel" id="fPanel" role="group" aria-label="Filtros"'+(fAbierto?'':' hidden')+'>'
      +'<div class="f-col"><div class="f-t">Mostrar</div>'+colMostrar+'</div>'
      +(opsEt.length?'<div class="f-col"><div class="f-t">Etapa</div>'+op('data-fetapa','','Todas',null,!fEtapa)+opsEt.map(o=>op('data-fetapa',o[0],o[1],porEt[o[0]],fEtapa===o[0])).join('')+'</div>':'')
      +(opsPr.length?'<div class="f-col"><div class="f-t">Procedencia</div>'+op('data-fproc','','Todas',null,!fProc)+opsPr.map(o=>op('data-fproc',o[0],o[1],porPr[o[0]]||0,fProc===o[0])).join('')+'</div>':'')
      +'<div class="f-pie"'+(puestos.length?'':' hidden')+'>'+(puestos.length?'<button type="button" class="f-quitar" data-quitar="todo" data-k="x">Quitar filtros</button>':'')
        +'<button type="button" class="btn pri f-listo" data-f-cerrar data-k="l">Ver '+nLista+(nLista===1?' contrato':' contratos')+'</button></div>'
    +'</div>';
  if(fK||fAbierto){
    const el=(fK&&[...$('filtros').querySelectorAll('[data-k]')].find(x=>x.dataset.k===fK))||(fK?(fAbierto?$('fPanel').querySelector('.f-op.on'):$('fBtn')):null);
    if(el)el.focus({preventScroll:true});
    if($('fPanel'))$('fPanel').scrollTop=fSc;
  }

  const dir=ordenAsc?1:-1;
  const lista=EN_PANTALLA=delMes.filter(etapaOk).filter(procOk).filter(fx).sort((a,b)=>{
    if(orden==='cliente'){const x=llano(ver(a).cliente),y=llano(ver(b).cliente);if(x!==y)return (x<y?-1:1)*dir;}
    else if(a.fecha!==b.fecha)return (a.fecha<b.fecha?-1:1)*dir;
    return a.creado<b.creado?1:-1;
  });
  if(!delMes.length){
    // mes sin contratos: se ofrece ir al último mes que tiene
    const otros=[...new Set(CONTRATOS.map(c=>(c.fecha||'').slice(0,7)).filter(Boolean))].sort(),ult=otros.filter(m=>m<mes).pop()||otros[0];
    $('lista').innerHTML=buscando?'<div class="vacio">Ningún contrato coincide con la búsqueda.</div>'
      :'<div class="vacio"><h2>Sin contratos en '+esc(MESES[+mes.slice(5,7)-1])+'</h2>Los contratos se ordenan por mes según su fecha.<div class="btns-v"><button type="button" class="btn pri" data-nuevo>+ Nuevo contrato</button>'+(ult?'<button type="button" class="btn" data-ir-mes="'+esc(ult)+'">Ir a '+esc(mesTxt(ult).toLowerCase())+'</button>':'')+'</div></div>';
    return;
  }
  const fl=k=>orden===k?(ordenAsc?' ↑':' ↓'):'';
  let h='<div class="cab"><div><button type="button" data-orden="fecha" class="'+(orden==='fecha'?'on':'')+'" aria-label="Ordenar por fecha">Fecha'+fl('fecha')+'</button></div><div>Contrato</div><div><button type="button" data-orden="cliente" class="'+(orden==='cliente'?'on':'')+'" aria-label="Ordenar por cliente">Cliente'+fl('cliente')+'</button></div><div>Material</div><div>Etapa</div><div class="der">Total</div><div class="der">Cobrado</div><div class="der">Saldo</div><div class="h-sn">Factura</div><div class="h-sn">Muebles</div><div class="h-sn">Pileta</div><div class="h-not">Notas</div><div></div></div>';
  h+=lista.map((c,idx)=>{
    const v=ver(c),n=cuentas(c,v),k=cardDe(c),s=saldoTxt(n,true);
    const p=(c.fecha||'').split('-').map(Number),dt=p.length===3?new Date(p[0],p[1]-1,p[2]):null;
    const fecha=dt?String(p[2]).padStart(2,'0')+'/'+String(p[1]).padStart(2,'0')+(p[0]!==+HOY.slice(0,4)?'/'+String(p[0]).slice(2):''):'';
    // Ordenada por fecha, la planilla va por día: la fecha se escribe en el primer contrato del día y no se repite.
    const porDia=orden==='fecha',mismoDia=porDia&&idx>0&&lista[idx-1].fecha===c.fecha;
    // debajo del nombre: en la planilla, el teléfono y quién vendió; en tarjeta se suman N°, fecha y procedencia
    // Cada dato es una pieza que no se parte (D) y el punto que los separa queda pegado al dato de antes (SEP): en la
    // tarjeta, si el renglón no entra, baja un dato entero. Antes el renglón se cortaba con puntos suspensivos ("Public…").
    const D=x=>'<span class="d">'+x+'</span>',SEP='&nbsp;· ';
    const sub='<span class="solo-t">'+D(c.nro?'N° '+esc(c.nro):'<span class="falta">Sin N°</span>')+(fecha?SEP+D(esc(fch(c.fecha))):'')+([v.telefono,c.vendedor,c.procedencia].some(Boolean)?SEP:'')+'</span>'
      +[v.telefono?(waLink(v.telefono)?'<a class="tel" href="'+esc(waLink(v.telefono))+'" target="_blank" rel="noopener" aria-label="Abrir WhatsApp con '+esc(telLindo(v.telefono))+'">'+esc(telLindo(v.telefono))+'</a>':D(esc(telLindo(v.telefono)))):'',c.vendedor?D(esc(c.vendedor)):''].filter(Boolean).join(SEP)
      +(c.procedencia?'<span class="solo-t">'+([v.telefono,c.vendedor].some(Boolean)?SEP:'')+D(esc(c.procedencia))+'</span>':'');
    // En la planilla todos los montos van con la misma precisión: redondeados al peso. El centavo exacto está en la ventana.
    const tot=partesR(n.tot),pag=partesR(n.pag),sinTotal=!n.tot.USD&&!n.tot.ARS,fr=fraccion(n,+c.dolar||0); // con el dólar del contrato, como la barra de la ventana
    let tab;
    const sd=senaDif(c);
    const fp=fichaPara(c),kn=fp?fp.k:null; // su obra ya está en el tablero (mismo N° o mismo teléfono): se enlaza, no se carga de nuevo
    // Sin etapa todavía: la pastilla va hueca y dice por qué, así la columna no queda con un hueco; debajo, el botón.
    // "No existe en el tablero" es el texto que decidió el dueño para el contrato sin enlazar (18/11/2026): no cambiarlo.
    if(kn)tab='<span class="etapa fuera">Sin enlazar</span><button type="button" class="btn chico enl-b" data-enlazar="'+esc(c.id)+'">'+ICO_ENL+'Enlazar con el tablero</button><small>'+(fp.por==='tel'?'Mismo teléfono que una obra del tablero: ':'Ya está en el tablero: ')+esc(ETAPAS[kn.etapa]||kn.etapa)+'</small>';
    else if(!c.enlace)tab='<span class="etapa fuera">No existe en el tablero</span><button type="button" class="btn chico" data-enviar="'+esc(c.id)+'">Cargar en Por medir</button>'+(c.medicion?'<small>Medición: '+esc(fch(c.medicion))+'</small>':'');
    // Enlazado: la etapa, en su color, es el link a la ficha. Debajo va UN renglón, el que más importa:
    // plazo vencido, sin turno, seña distinta, el turno o el plazo. Lo demás está al abrir el contrato.
    else if(k){const d=etapaDet(k);
      let bajo='';
      if(d.rojo)bajo='<small class="rojo">Plazo vencido</small>';
      else if(sinTurno(c))bajo='<small class="rojo">'+(k.etapa==='medir'?'Sin fecha de medición':(k.fecha?'Falta la hora · '+esc(fch(k.fecha)):(k.retira?'Sin día de retiro':'Sin turno de instalación')))+'</small>';
      else if(sd)bajo='<small class="sena-d">Seña distinta en el tablero</small>';
      else if(d.turno&&(k.etapa==='instalar'||!k.medido_at))bajo='<small>'+esc(d.turno)+'</small>';
      else if(d.plazo)bajo='<small>'+esc(d.plazo)+'</small>';
      else if(d.turno)bajo='<small>'+esc(d.turno)+'</small>';
      tab='<a class="etapa et-'+esc(k.etapa)+'" href="/presupuestos/tablero.php?q='+encodeURIComponent(k.key)+'" aria-label="'+esc(ETAPAS[k.etapa]||k.etapa)+': abrir la ficha en el tablero">'+esc(ETAPAS[k.etapa]||k.etapa)+'</a>'+bajo;}
    else tab=sinFichaHtml(c);
    // La nota que pone sola la importación ("Creado desde la ficha del tablero…") no se muestra en la planilla: está en el contrato.
    const notaT=(c.nota||'').replace(/\s+/g,' ').trim(),nota=/^Creado desde la ficha del tablero/.test(notaT)?'':notaT;
    const obra=[c.factura?'Factura <b>'+(c.factura==='si'?'sí':(c.factura==='cf'?'cons. final':'no'))+'</b>':'',c.muebles?'Muebles <b>'+(c.muebles==='si'?'sí':'no')+'</b>':'',v.bacha?'Pileta <b>'+esc(PIL[v.bacha].toLowerCase())+'</b>':''].filter(Boolean).join(' · ');
    return '<div class="fila'+(k?' enlazada':'')+(porDia&&!mismoDia?' dia':'')+'" data-id="'+esc(c.id)+'" tabindex="0" role="button" aria-label="Abrir el contrato de '+esc(v.cliente)+'">'
      +'<div class="c-fec">'+(mismoDia?'':esc(fecha)+(dt?'<small>'+DIAS[dt.getDay()]+'</small>':''))+'</div>'
      +'<div class="c-nro">'+(c.nro?esc(c.nro)+(c.presup&&!c.presup.existe?'<span class="duda" title="Ese N° no está en Presupuestos: o está mal escrito, o ya se borró (los presupuestos duran 180 días).'+(c.archivo?' El contrato conserva el presupuesto adjunto.':'')+'">?</span>':''):'<span class="falta">Sin N°</span>')+'</div>'
      +'<div class="c-cli"><div class="f-nom'+(c.procedencia===PROC_PUB?' de-pub':'')+'">'+(c.procedencia===PROC_PUB?'<span class="pub" title="Procedencia: '+esc(PROC_PUB)+'">'+esc(v.cliente)+'</span>':esc(v.cliente))+(c.archivo?'<span class="ver" title="Verificado: tiene adjunto el presupuesto ('+esc(c.archivo.ext.toUpperCase())+')">'+ICO_VER+'</span>':'')+(c.prueba?'<span class="prueba-t">PRUEBA</span>':'')+(nota?'<span class="nota-i" title="'+esc(nota)+'"></span>':'')+'</div>'+(sub.replace(/<[^>]+>|&nbsp;/g,'').trim()?'<div class="f-sub">'+sub+'</div>':'')+'</div>'
      +'<div class="c-mat"><div class="f-mat">'+(esc(v.material)||'<span style="color:var(--text3)">Sin material</span>')+'</div>'+(c.retira==='si'?'<div class="f-sub">Retira</div>':'')+'</div>'
      +'<div class="c-tab"><div class="tab">'+tab+'</div></div>'
      // la plata: sin total se dice una vez, en su columna; lo que no hay queda en blanco (antes, una raya en cada celda)
      +'<div class="der"><span class="rot">Total</span><div class="plata'+(sinTotal?' nada':'')+'">'+(sinTotal?'Sin total':tot.map(x=>'<span>'+x+'</span>').join(''))+'</div></div>'
      +'<div class="der"><span class="rot">Cobrado</span><div class="plata">'+pag.map(x=>'<span>'+x+'</span>').join('')+'</div>'+(fr!=null?barraHtml(fr):'')+'</div>'
      +'<div class="der"><span class="rot">Saldo</span><div class="plata '+(sinTotal?'':s.cls)+'">'+(sinTotal?'':(s.sinCot?s.lm:s.l).map(x=>'<span>'+esc(x)+'</span>').join('')+(s.sinCot?'<span class="sin-cot">sin cotización</span>':''))+'</div></div>'
      +'<div class="c-sn">'+SN(c.factura)+'</div><div class="c-sn">'+SN(c.muebles)+'</div><div class="c-sn">'+(v.bacha?'<span class="sn'+(v.bacha==='no'?' no':'')+'">'+PIL[v.bacha]+'</span>':'')+'</div>'
      +(obra?'<div class="c-obra">'+obra+'</div>':'')
      +'<div class="c-not"'+(nota?' title="'+esc(nota)+'"':'')+'>'+esc(nota)+'</div>'
      +'<div class="c-mas"><button type="button" class="mas" data-menu="'+esc(c.id)+'" aria-haspopup="menu" aria-expanded="false" aria-label="Más acciones de '+esc(v.cliente)+'">'+ICO_MAS+'</button></div>'
      +(nota?'<div class="f-nota">'+esc(nota)+'</div>':'')+'</div>';
  }).join('');
  if(!lista.length)h+='<div class="vacio">Ningún contrato de '+(buscando?'la búsqueda':'este mes')+' entra en ese filtro.</div>';
  else{
    // pie: la suma de lo que se ve, debajo de cada columna
    const z=sumar(lista),col=(o,cls)=>{const l=partesR(o);return '<div class="der"><div class="plata'+(l.length?cls:' nada')+'">'+(l.length?l.map(x=>'<span>'+x+'</span>').join(''):'—')+'</div></div>';};
    h+='<div class="pie"><div class="q">'+lista.length+(lista.length===1?' contrato':' contratos')+(filtro!=='todos'?' · '+esc(FILTROS.find(f=>f[0]===filtro)[1].toLowerCase()):'')+(fProc?' · '+(fProc==='sin'?'sin procedencia':esc(fProc)):'')+'</div>'+(RESUMEN?col(z.tot,'')+col(z.pag,'')+col(z.deb,' debe'):'')+'</div>';
  }
  $('lista').innerHTML=h;
}
// El panel de los filtros. Se abre con su botón y se cierra con el mismo botón, con Escape, tocando afuera o, en el
// celular, con "Ver N contratos". Elegir una opción no lo cierra: se pueden combinar varias y la planilla cambia sola.
function abrirFiltros(si,foco){
  if(si===fAbierto)return;
  fAbierto=si;
  const b=$('fBtn'),pn=$('fPanel');
  if(!b||!pn){fAbierto=false;return;}
  b.setAttribute('aria-expanded',si);
  pn.hidden=!si;
  const fo=$('filtros').querySelector('.f-fondo');if(fo)fo.hidden=!si;
  if(si){const o=pn.querySelector('.f-op.on')||pn.querySelector('.f-op');if(o)o.focus({preventScroll:true});}
  else if(foco)b.focus({preventScroll:true});
}
function moverMes(n){const d=new Date(+mes.slice(0,4),+mes.slice(5,7)-1+n,1);mes=d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0');dibujar();}

// --- ventanas ---
let protegida=false,F=null; // F: el contrato que se está editando (opciones sí/no y pagos)
function abrirModal(html,chica,prot){
  const m=$('modal');m.className='modal'+(chica?' chica':'');m.innerHTML=html;protegida=!!prot;
  $('modalBg').classList.add('show');
  const f=m.querySelector('[data-foco]');if(f)setTimeout(()=>f.focus(),30);
}
function cerrarModal(){$('modalBg').classList.remove('show');$('modal').innerHTML='';F=null;protegida=false;marcoAltoUlt=0;marcoAvisar();}
// Total, cobrado y saldo, arriba de la ventana: cada monto entra entero en su caja. En el celular las cajas son
// angostas (unos 100 px) y un total de un millón o más se partía: "$" arriba y el número abajo. Si alguno no entra,
// los tres se achican juntos, de a medio punto, hasta que entra (nunca menos de 12 px); si ni así, se parten como
// antes, en su tamaño. Corre cada vez que cambia la cuenta y cuando cambia el ancho de la pantalla.
function resAjustar(){
  const m=document.querySelector('#modal .m-res');if(!m)return;
  const bs=[...m.querySelectorAll('b')];
  m.classList.remove('parte');bs.forEach(b=>{b.style.fontSize='';});
  if(!bs.length||!bs[0].getClientRects().length)return;
  const pasa=()=>bs.some(b=>[...b.querySelectorAll('span')].some(x=>x.getBoundingClientRect().width>b.clientWidth+0.5));
  let t=parseFloat(getComputedStyle(bs[0]).fontSize)||18;
  while(pasa()&&t>12){t=Math.max(12,t-0.5);bs.forEach(b=>{b.style.fontSize=t+'px';});}
  if(pasa()){bs.forEach(b=>{b.style.fontSize='';});m.classList.add('parte');}
}
window.addEventListener('resize',resAjustar);
// Los números del resumen de cobros entran enteros y en un renglón, igual que los de arriba. Cada texto del resumen va
// en su pieza, que no se parte (cobResumen). En la computadora y en la tablet van en tres celdas; en el celular, en
// tres renglones (.renglones). Si algo no entra (montos largos, o un contrato con dólares y pesos sin dólar del
// contrato, que lleva dos montos en cada lugar), en orden, y se queda con el primero que alcanza:
//   1. los números grandes se achican juntos, de a medio punto, hasta 3 px menos (de 18 a 15; en el celular, donde
//      miden 15,5 como los de la franja de arriba, hasta 12,5), y los renglones chicos con ellos, a la mitad (de 12,5
//      a 11): lo chico sigue siendo más chico que lo grande;
//   2. vuelven a su tamaño y cada monto va en su renglón ("USD 1.400" arriba y "+ $ 900.000" abajo) (.parte); si hace
//      falta, ahí también se achican;
//   3. en la computadora y en la tablet, si ni así, van en tres renglones, como en el celular, y se repiten 1 y 2;
//   4. si ni así, una celda debajo de la otra (.apila).
// "No entra" es que algo se mete en el aire de su celda, no solo que se sale de la caja.
// Corre cada vez que cambia la cuenta, cuando cambia el ancho de la pantalla y cuando termina de cargar la letra.
function cobAjustar(){
  const c=document.querySelector('#modal .cob-res');if(!c)return;
  const vs=[...c.querySelectorAll('.cob-v')],ss=[...c.querySelectorAll('.cob-s')],ls=[...c.querySelectorAll('.cob-v,.cob-s')];
  let t0=18,s0=12.5;
  const tam=t=>{vs.forEach(v=>{v.style.fontSize=t?t+'px':'';});ss.forEach(s=>{s.style.fontSize=t?(s0-(t0-t)/2)+'px':'';});};
  const cel=matchMedia('(max-width:639px)').matches;
  c.classList.remove('parte','renglones','apila');tam(0);
  if(cel)c.classList.add('renglones');
  if(!vs.length||!c.getClientRects().length)return;
  t0=parseFloat(getComputedStyle(vs[0]).fontSize)||18;if(ss.length)s0=parseFloat(getComputedStyle(ss[0]).fontSize)||12.5;
  const piso=t0-3;
  // dónde puede escribir una caja: de su borde de adentro, menos su aire, de un lado al otro
  const caja=x=>{const s=getComputedStyle(x),r=x.getBoundingClientRect();return [r.left+parseFloat(s.borderLeftWidth)+parseFloat(s.paddingLeft)-0.5,r.right-parseFloat(s.borderRightWidth)-parseFloat(s.paddingRight)+0.5];};
  const fuera=(e,b)=>{const r=e.getBoundingClientRect();return r.left<b[0]||r.right>b[1];};
  // algo se sale de su celda, o una celda de la caja
  const sale=()=>{
    if(c.scrollWidth>c.clientWidth+0.5)return true;
    const cs=[...c.querySelectorAll('.cob-c')],b=caja(c);
    return cs.some(x=>fuera(x,b))||cs.some(x=>{const bx=caja(x);return [...x.querySelectorAll('.cob-v>span,.cob-s>span')].some(e=>fuera(e,bx));});
  };
  // un renglón de dos montos se partió
  const parte=()=>ls.some(l=>{const ps=[...l.children];return ps.length>1&&ps.some(e=>Math.abs(e.getBoundingClientRect().top-ps[0].getBoundingClientRect().top)>1);});
  const achicar=mal=>{let t=t0;while(mal()&&t>piso){t=Math.max(piso,t-0.5);tam(t);}return !mal();};
  if(achicar(()=>sale()||parte()))return;
  tam(0);c.classList.add('parte');
  if(achicar(sale))return;
  if(!cel){
    tam(0);c.classList.remove('parte');c.classList.add('renglones');
    if(achicar(()=>sale()||parte()))return;
    tam(0);c.classList.add('parte');
    if(achicar(sale))return;
  }
  tam(0);c.classList.remove('parte','renglones');c.classList.add('apila');
}
window.addEventListener('resize',cobAjustar);
// Los renglones de cobros, todos con la misma forma. En el celular, qué es y el día van juntos arriba ("Seña · jue
// 03/12"); si en algún renglón el día no entra al lado (un celular angosto con un monto largo), baja debajo del
// rótulo en todos (.baja): un renglón partido y los demás no se lee como un error. En computadora y tablet cada parte
// tiene su columna y esto no hace nada. Corre con cobAjustar().
function pagAjustar(){
  const l=document.querySelector('#modal .cobros .pagos');if(!l)return;
  l.classList.remove('baja');
  const qs=[...l.querySelectorAll('.pago .qf')];
  if(!qs.length||!qs[0].getClientRects().length||getComputedStyle(qs[0]).display!=='flex')return;
  if(qs.some(q=>{const a=q.querySelector('.tp'),b=q.querySelector('.fe');return b.getBoundingClientRect().top>a.getBoundingClientRect().bottom-2;}))l.classList.add('baja');
}
window.addEventListener('resize',pagAjustar);
// Los números de arriba de la página entran enteros en su caja. En una computadora angosta (de 1100 a 1300 px), en un
// mes con dólares y pesos, el monto se cortaba con puntos suspensivos ("$ 5.160.0…"), y un número cortado se lee
// como otro número. Si alguno no entra, los del mes se achican juntos, de a medio punto, hasta 2,5 px menos (de 19 a
// 16,5); el de todos los meses, por su cuenta, hasta 2 px menos. Si ni así entran, vuelven a su tamaño y cada monto va
// en su renglón (.res.parte). Al final, el número de todos los meses (más chico) se apoya en la línea de los otros,
// midiendo: con los del mes achicados, el margen fijo del CSS lo dejaba más abajo. Corre cada vez que se dibujan los
// totales, cuando cambia el ancho de la pantalla y cuando termina de cargar la letra.
function totAjustar(){
  const r=$('res');if(!r)return;
  const vs=[...r.querySelectorAll('.v')],tv=r.querySelector('.tod .v');
  r.classList.remove('parte');vs.forEach(v=>{v.style.fontSize='';});if(tv)tv.style.marginTop='';
  if(!vs.length||!vs[0].getClientRects().length)return;
  const pasa=v=>{const f=v.getBoundingClientRect().right+0.5;return v.scrollWidth>v.clientWidth+1||[...v.querySelectorAll('span')].some(x=>x.getBoundingClientRect().right>f);};
  for(const [g,baja] of [[vs.filter(v=>v!==tv),2.5],[tv?[tv]:[],2]]){
    if(!g.some(pasa))continue;
    let t=parseFloat(getComputedStyle(g[0]).fontSize)||19;const piso=t-baja;
    while(g.some(pasa)&&t>piso){t=Math.max(piso,t-0.5);g.forEach(v=>{v.style.fontSize=t+'px';});}
  }
  if(vs.some(pasa)){vs.forEach(v=>{v.style.fontSize='';});r.classList.add('parte');}
  // la línea de base: una sonda sin tamaño al principio del número dice dónde apoya
  const apoya=e=>{const x=document.createElement('span');x.style.cssText='display:inline-block;width:0;height:0';e.insertBefore(x,e.firstChild);const y=x.getBoundingClientRect().bottom;x.remove();return y;};
  if(tv&&vs[0]!==tv&&Math.abs(tv.parentElement.getBoundingClientRect().top-vs[0].parentElement.getBoundingClientRect().top)<1){
    const d=apoya(vs[0])-apoya(tv);
    if(Math.abs(d)>0.2)tv.style.marginTop=(parseFloat(getComputedStyle(tv).marginTop)+d)+'px';
  }
}
window.addEventListener('resize',totAjustar);
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(()=>{totAjustar();resAjustar();cobAjustar();pagAjustar();});
function errModal(t){const e=$('mErr');if(e){e.textContent=t;e.hidden=!t;if(t)e.scrollIntoView({block:'nearest'});}}
async function conBoton(b,fn){
  if(b.disabled)return;
  const t=b.textContent;b.disabled=true;b.textContent='Un momento…';
  marcoEnCurso++; // adentro del marco: mientras la acción no termina no se avisa que la ventana se cerró (guardar puede abrir otra)
  try{
    const r=await fn();
    // La acción no terminó: pidió confirmar (guardar, cuando cambia un dato que comparte con la ficha). La ventana
    // sigue abierta y el botón queda con el rótulo que la acción dice.
    if(r&&r.confirmar&&document.body.contains(b)){b.disabled=false;b.textContent=r.confirmar;}
  }catch(e){
    errModal(e.message);
    if(document.body.contains(b)){b.disabled=false;b.textContent=t;}
    // "Guardar" falló con la confirmación a la vista: se vuelve al principio (lo que ya pasó a la ficha no se vuelve a pedir)
    if(b.hasAttribute('data-guardar')&&F&&F.conf)confQuitar();
  }
  finally{marcoEnCurso--;marcoAvisar();}
}

// Lo mismo para los botones del recuadro de la plata ("Registrar seña", "Agregar pago"): el error se lee ahí, al lado
// del botón que se tocó, y no en el pie de la ventana, que es de "Guardar".
function regError(t){const e=$('regErr');if(e){e.textContent=t||'';e.hidden=!t;if(t)e.scrollIntoView({block:'nearest'});}}
async function conBotonReg(b,fn){
  if(b.disabled)return;
  // un botón de ícono (el lápiz, la cruz) se apaga sin cambiar lo que muestra: no tiene texto que cambiar
  const ico=b.classList.contains('ic'),t=b.textContent;b.disabled=true;if(!ico)b.textContent='Un momento…';
  marcoEnCurso++;
  regError('');
  try{await fn();}catch(e){regError(e.message);}
  finally{
    if(document.body.contains(b)){b.disabled=false;if(!ico&&b.textContent==='Un momento…')b.textContent=t;}
    if(F)pintarPagos(); // el texto del botón lo pone pintarPagos según cómo quedó (no lo toca mientras está apagado)
    marcoEnCurso--;marcoAvisar();
  }
}
const opcHtml=(campo,ops,val,fijo)=>'<div class="opc" data-opc="'+campo+'">'+ops.map(o=>'<button type="button" data-v="'+o[0]+'" class="'+(val===o[0]?'on':'')+'" aria-pressed="'+(val===o[0])+'"'+(fijo?' disabled':'')+'>'+o[1]+'</button>').join('')+'</div>';
// Lista cerrada. Si el contrato tiene un valor que ya no está en la lista, se conserva como una opción más.
const selHtml=(id,ops,val)=>'<select id="'+id+'"><option value="">Sin asignar</option>'+ops.concat(val&&ops.indexOf(val)<0?[val]:[]).map(o=>'<option value="'+esc(o)+'"'+(o===val?' selected':'')+'>'+esc(o)+'</option>').join('')+'</select>';

// Cuándo se cargó el contrato en el sistema (dueño, 10/12/2026: "si bien el contrato oficialmente adquiere la fecha
// del pago de la seña, no debería perderse cuándo se cargó tampoco"). El dato siempre estuvo guardado ("creado") y no
// lo pisa nada; ahora se lee en la ventana, al lado de la fecha, cuando no es el mismo día (lo normal no se repite).
// El renglón de debajo del nombre, en la ventana del contrato: N°, fecha y cuándo se cargó.
const subCab=c=>[c.nro?'N° '+esc(c.nro):'Sin N° de contrato',esc(fch(c.fecha)),cargadoTxt(c),c.prueba?'de prueba':''].filter(Boolean).map(x=>'<span>'+x+'</span>').join(' · ');
const cargadoTxt=c=>{const d=String(c.creado||'').slice(0,10);return /^\d{4}-\d{2}-\d{2}$/.test(d)&&d!==c.fecha?'cargado el '+esc(fch(d)):'';};
// Solo mirar: los datos del contrato sin formulario y sin plata.
function verFicha(c){
  const v=ver(c),k=cardDe(c);
  const fila=(t,x)=>x?'<span>'+t+'</span><div>'+x+'</div>':'';
  const wa=waLink(v.telefono);
  let h='<div class="m-cab"><div><h3>'+esc(v.cliente)+(c.archivo?'<span class="ver">'+ICO_VER+'Verificado</span>':'')+'</h3>'
    +'<div class="m-sub">'+subCab(c)+'</div>'
    +'<div class="m-chk">'+[[!!c.nro,'N° de contrato'],[!!c.archivo,'Presupuesto adjunto'],[!!c.enlace,'Enlazado con el tablero']].map(x=>'<span class="'+(x[0]?'si':'')+'">'+x[1]+'</span>').join('')+'</div></div>'
    +(k?'<a class="etapa et-'+esc(k.etapa)+'" href="/presupuestos/tablero.php?q='+encodeURIComponent(k.key)+'" aria-label="'+esc(ETAPAS[k.etapa]||k.etapa)+': abrir la ficha en el tablero">'+esc(ETAPAS[k.etapa]||k.etapa)+'</a>':'')+'</div>';
  if(k)h+='<div class="nota-t">'+enlA(k,'Enlazado con el tablero y el calendario')+tableroHtml(k,c)+'</div>';
  else if(c.enlace&&TABLERO_OK)h+='<div class="nota-t'+(FUERA[c.ficha]?'':' rota')+'"><span class="enl roto">'+ICO_ENL+(FUERA[c.ficha]?FUERA[c.ficha][0]:'Esta ficha no existe en el tablero')+'</span>'+(FUERA[c.ficha]?'<div class="t-txt">'+FUERA[c.ficha][1]+'</div>'+fotosHtml(c)+histArchHueco(c):'')+'</div>';
  if(PLATA){
    const n=cuentas(c,v),s=saldoTxt(n),l=o=>partes(o).map(pieza).join('<br>')||'—';
    h+='<div class="m-res"><div><div class="t">Total</div><b>'+l(n.tot)+'</b></div><div><div class="t">Cobrado</div><b>'+l(n.pag)+'</b></div><div><div class="t">Saldo</div><b class="'+s.cls+'">'+s.l.map(pieza).join('<br>')+'</b></div></div>';
    const cobros=(c.sena?[Object.assign({sena:true},c.sena)]:[]).concat(c.pagos||[]);
    if(cobros.length)h+='<div class="lec cob">'+cobros.map((x,i)=>'<span>'+(x.sena?'Seña':'Pago')+(x.fecha?' · '+esc(fch(x.fecha)):'')+'</span><div>'+piezas(plata(x.monto,x.moneda))+(x.medio?' · '+esc((MEDIO[x.medio]||x.medio).toLowerCase()):'')+piezas(cambioTxt(x,n.det[i]))+(x.nota?' · '+piezas(x.nota):'')+'</div>').join('')+'</div>';
  }
  h+='<div class="lec">'
    +fila('Teléfono',v.telefono?(wa?'<a href="'+esc(wa)+'" target="_blank" rel="noopener">'+esc(telLindo(v.telefono))+'</a>':esc(telLindo(v.telefono))):'')
    +fila('Dirección',esc(v.direccion))
    +fila('Se retira',c.retira?(c.retira==='si'?'Sí':'No'):'')
    +fila('Material',esc(v.material))
    +fila('Medidas',esc(c.medidas))
    +fila('Pileta',v.bacha?esc(bachaTxt(v)):'')
    +fila('Factura',c.factura?(c.factura==='si'?'Sí':(c.factura==='cf'?'Consumidor final':'No')):'')
    +fila('Muebles',c.muebles?(c.muebles==='si'?'Colocados':'Sin colocar'):'')
    +fila('Vendedor',esc(c.vendedor))
    +fila('Procedencia',esc(c.procedencia))
    +fila('Medición',!c.enlace&&c.medicion?esc(fch(c.medicion)):'')
    +fila('Presupuesto',c.archivo?'<a href="'+API_ADJ+'?id='+encodeURIComponent(c.id)+'" target="_blank" rel="noopener">Abrir el adjunto</a> · '+esc(c.archivo.nombre):'')
    +fila('Notas',c.nota?'<div class="nt">'+esc(c.nota)+'</div>':'')
    +'</div>';
  h+='<div class="btns"><button type="button" class="ok" data-cerrar>Cerrar</button></div>';
  abrirModal(h,false,false);
  resAjustar();
  pedirHistArch(c);
}
function abrirFicha(id){
  const c=id?CONTRATOS.find(x=>x.id===id):null;
  if(id&&!c)return;
  if(!EDITA){if(c)verFicha(c);return;}
  const v=c?ver(c):{},k=c?cardDe(c):null;
  // Enlazado y con la ficha a la vista: el nombre, el teléfono, la dirección, el material y la pileta viven en la
  // ficha del tablero y SE CAMBIAN EN LOS DOS LADOS, SIEMPRE CON CONFIRMACIÓN (dueño, 11/12/2026: "que se pueda hacer
  // bidireccionalmente. Siempre con confirmación. Y que el único donde no se pueda cambiar sea desde calendario").
  // Hasta ese día el nombre, el teléfono y la dirección iban apagados acá ("se cambian desde el tablero"); el material
  // y la pileta ya se podían cambiar desde el 7/12/2026 ("necesito poder modificar el color y modelo de la pileta
  // desde relación de contrato, y que se sincronice en su ficha tablero; que se agregue una nota append
  // automática"). Al guardar, lo que la persona cambió viaja a la ficha (primero la ficha, después el contrato), y
  // antes la ventana muestra qué cambia y pide confirmar. El renglón automático en la nota de la ficha
  // ("7/12 · Color: A → B") sigue siendo solo del material y de la pileta. Ver guardar() y compartidosCambios().
  const fijo=!!k;
  F={id:c?c.id:'',factura:c?c.factura:'',muebles:c?c.muebles:'',retira:c?(c.retira||''):'',bacha:c?v.bacha:'',pagos:c?(c.pagos||[]).slice():[],fijo:fijo,
     // con qué datos abre la ventana: a la ficha viaja solo lo que la persona cambió acá
     abre:{cliente:c?String(v.cliente||'').trim():'',telefono:c?telLindo(v.telefono):'',direccion:c?String(v.direccion||'').trim():'',
       material:c?String(v.material||'').trim():'',bacha:c?(v.bacha||''):'',modelo:c&&conModelo(v.bacha)?String(v.bacha_modelo||'').trim():'',plazo:k&&EDITA?plazoDe(k).valor:null},
     conf:'',confAt:0, // lo que se mostró para confirmar (vacío: nada) y cuándo
     modelos:{}, // el modelo escrito para cada pileta (nuestra / del cliente), mientras la ventana está abierta
     fechaAntes:c?String(c.fecha||''):'', // la fecha con la que el contrato está guardado: si al guardar va a ser otra, se avisa
     // LA SEÑA SE REGISTRA, COMO UN PAGO (dueño, 10/12/2026). sena: la seña registrada del contrato (null si no tiene);
     // reg: qué formulario muestra el recuadro de abajo de "Cobros" ('sena', 'pago' o ninguno). Ver senaDe() y pintarPagos().
     sena:senaDe(c?c.sena:null),reg:'',
     // el dólar del contrato que tiene el servidor (el de la seña) y de qué día es esa seña: vale mientras la seña siga siendo de ese día
     dolarCto:c?+(c.dolar||0):0,dolarCtoDia:c&&c.sena?String(c.sena.fecha||''):'',
     // el día y el "Dólar del día" con los que abre el recuadro de la seña (abrirSena): si le cambian el día y vuelve, vuelve ese número
     senaAbre:null,
     empujarSena:!!(k&&!k.sena&&k.etapa==='medir'),key:k?k.key:'',
     base:c?baseDe(c):null, // con qué seña, nota y N° se abrió: viaja con "Guardar" (ver baseDe)
     contrato:c?c.contrato:'',enlazado:!!(c&&c.enlace),archivo:c?c.archivo:null,archivoNuevo:null,quitarArchivo:false,presup:c?c.presup:null,nroMal:'',buscando:false};
  F.reg=regInicial();
  const val=x=>esc(x==null?'':x);
  let h='<div class="m-cab"><div><h3>'+(c?esc(v.cliente):'Nuevo contrato')+'<span class="ver" id="hVer" hidden>'+ICO_VER+'Verificado</span></h3>'+(c?'<div class="m-sub" id="mSub">'+subCab(c)+'</div>':'')+'<div class="m-chk" id="mChk"></div></div>'
    +(k?'<a class="etapa et-'+esc(k.etapa)+'" href="/presupuestos/tablero.php?q='+encodeURIComponent(k.key)+'" aria-label="'+esc(ETAPAS[k.etapa]||k.etapa)+': abrir la ficha en el tablero">'+esc(ETAPAS[k.etapa]||k.etapa)+'</a>':'')+'</div>';
  h+='<div class="m-res"><div><div class="t">Total</div><b id="rTot"></b></div><div><div class="t">Cobrado</div><b id="rCob"></b></div><div><div class="t">Saldo</div><b id="rSal"></b></div></div>';
  if(k)h+='<div class="nota-t">'+enlA(k,'Enlazado con el tablero y el calendario')+tableroHtml(k,c)+'<div class="t-pie">Nombre, teléfono, dirección, material y pileta se cambian acá o en el tablero, y cambian en los dos. Siempre se pide confirmar.</div></div>';
  else if(c&&c.enlace&&TABLERO_OK){
    if(FUERA[c.ficha])h+='<div class="nota-t"><span class="enl roto">'+ICO_ENL+FUERA[c.ficha][0]+'</span><div class="t-txt">'+FUERA[c.ficha][1]+'</div>'+fotosHtml(c)+histArchHueco(c)+'</div>';
    else h+='<div class="nota-t rota"><span class="enl roto">'+ICO_ENL+'Esta ficha no existe en el tablero</span><br>El contrato está enlazado con '+esc(fichaIda(c))+' que ya no está: se borró o le cambiaron el N° de presupuesto. <button type="button" class="lnk" data-desenlazar="'+esc(c.id)+'">Desenlazar</button></div>';
  }
  h+='<label class="campo notas">Notas<textarea id="fNota" rows="4" maxlength="4000" placeholder="Acá van los detalles: qué se acordó, aclaraciones de medidas, forma de pago, lo que haya que acordarse.">'+val(c&&c.nota)+'</textarea></label>';
  h+='<h4>Cliente</h4>'
    +'<div class="dos"><label class="campo">Nombre y apellido<input id="fCliente" value="'+val(v.cliente)+'" autocomplete="off"'+(c?'':' data-foco')+'></label>'
    +'<label class="campo">Teléfono <i id="fWaI" hidden>· <a id="fWa" href="#" target="_blank" rel="noopener">abrir WhatsApp</a></i><input id="fTel" value="'+val(telLindo(v.telefono))+'" inputmode="tel" autocomplete="off" placeholder="11 5555-1234"></label>'
    +'</div>'
    // "Se retira" va al lado de la dirección (dueño, 4/12/2026: "¿no debería ir contiguo a dirección? Si se retira, no nos
    // interesa su dirección"). El selector vive acá, en el contrato, para no cargar la ficha; enlazado, se puede cambiar
    // igual: al guardar viaja a la ficha, que en Por medir y en Por instalar pasa a tener los tildes de una mesada que se
    // retira. Con "Sí" la dirección no se pide, pero se puede cargar (dueño, 15/12/2026: "si el cliente retira, muchas veces
    // necesitamos la dirección para medir; así que quede como una capacidad posible, no obligatoria"; hasta ese día el
    // campo se escondía). Ver ".campo.junto".
    +'<div class="dos"><div class="campo junto"><span>Se retira <i>· el cliente pasa a buscar la mesada</i></span>'+opcHtml('retira',[['si','Sí'],['no','No']],F.retira)+'</div>'
    +'<label class="campo" id="cDir">Dirección<input id="fDir" value="'+val(v.direccion)+'" autocomplete="off"></label></div>';
  h+='<h4>Contrato</h4>'
    // "Ctto paralelo" ya no existe (dueño, 10/12/2026: "elimina este concepto de ctto paralelo"): el N° va solo, a todo el ancho.
    +'<label class="campo">Contrato <i>· N° de la calculadora</i><input id="fNro" value="'+val(c&&c.nro)+'" placeholder="0042" inputmode="numeric" autocomplete="off"></label>'
    +'<div class="pres"><div><span class="t">Enlace con Presupuestos</span><div class="lin" id="pEst"></div></div><div><span class="t">Presupuesto adjunto</span><div class="lin" id="pArch"></div></div></div>'
    +'<input type="file" id="fArchivo" accept=".pdf,.xlsx,.xls,application/pdf,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel" hidden>'
    // Con seña, esta fecha no se escribe: es la de la seña (atarFecha). Sin seña se pone a mano, como siempre.
    +'<div class="dos"><label class="campo">Fecha del contrato <i id="fFechaI" hidden>· la marca la seña</i><input id="fFecha" type="date" value="'+val(c?c.fecha:(mes===HOY.slice(0,7)?HOY:mes+'-01'))+'"></label>'
    +'<label class="campo">Vendedor'+selHtml('fVend',VENDEDORES,c?c.vendedor:'')+'</label></div>'
    +'<div class="dos"><label class="campo">Procedencia'+selHtml('fProc',PROCEDENCIAS,c?c.procedencia:'')+'</label>'
    +'<label class="campo">Material<input id="fMat" value="'+val(v.material)+'" list="catalogo" autocomplete="off" placeholder="Color, o Por definir"></label></div>'
    +'<label class="campo">Medidas<input id="fMed" value="'+val(c&&c.medidas)+'" placeholder="2,40 x 0,62 + isla 1,80 x 0,90" autocomplete="off"></label>'
    ;
  // PLATA (rehecha el 10/12/2026). Dueño: "queremos algo claro, que no confunda; estético; organizado. Pensaba hacer de
  // la seña algo que se guarda y se registra tipo el agregamiento de pago, no algo como que se pone y se deja así. Por
  // definición de seña es una sola y al principio, así que no agregaría el agregar otra seña: eso ya le corresponde
  // a nuevo pago". Hasta ese día había dos renglones de campos parecidos (los de la seña, que se guardaban con
  // "Guardar", y los de "Nuevo pago", que tiene su botón). Ahora son tres partes, de arriba abajo:
  //   1. los totales del contrato;
  //   2. "Cobros": lo que ya está registrado, un renglón por cobro, con la seña primero;
  //   3. un solo recuadro para registrar lo que sigue: la seña si todavía no tiene y, después, solo "Nuevo pago".
  // La seña registrada se cambia con el lápiz de su renglón ("Editar la seña"), que abre ese mismo recuadro. Ver
  // senaDe() y pintarPagos().
  h+='<h4>Plata</h4>'
    +'<div class="dos tot"><label class="campo">Total en dólares<input id="fTotU" value="'+enCampo(c&&c.total_usd)+'" inputmode="decimal" placeholder="0" autocomplete="off"></label>'
    +'<label class="campo">Total en pesos<input id="fTotA" value="'+enCampo(c&&c.total_ars)+'" inputmode="decimal" placeholder="0" autocomplete="off"></label></div>'
    +'<div id="fCobros"></div>'
    +'<div class="nota-t sena-d" id="fSenDif" hidden></div>'
    +'<div class="nota-t" id="fEmp" hidden>Al guardar, la seña queda tildada también en el tablero ("Trajo la seña"), que hoy no la tiene.</div>'
    +'<div class="reg" id="fReg" hidden>'
      +'<div class="reg-t"><b id="regT"></b><span class="reg-n" id="regN" hidden>Se registra al guardar el contrato</span><button type="button" class="lnk" id="regOtro" data-reg-otro hidden></button></div>'
      // La seña: mismos tres campos que "Nuevo pago". La moneda va con el "Cómo" (en dólares solo hay efectivo).
      +'<div id="regS" hidden>'
        +'<div class="tres"><label class="campo">Monto<input id="fSen" inputmode="decimal" placeholder="0" autocomplete="off"></label>'
        +'<label class="campo">Cómo<select id="fSenComo"></select></label>'
        +'<label class="campo">Fecha<input id="fSenF" type="date"></label></div>'
        +'<div class="campo cot" id="cSenC" hidden><label for="fSenC">Cotización del dólar para la seña</label> <i id="fSenCI"></i>'
          +'<div class="cot-f"><div class="modos" role="group" aria-label="De dónde sale la cotización de la seña"><button type="button" id="fSenCD" data-cot-modo="dia" aria-pressed="false">Dólar del día</button><button type="button" id="fSenCM" data-cot-modo="manual" aria-pressed="false">Manual</button></div>'
          // Una cotización ya guardada abre diciendo lo que es (dueño, 10/12/2026: dos señas del 2/11 decían "Dólar del
          // día · 1.565" y "· 1.575"; la segunda era el dólar del día en que se había cargado). "Manual", si se escribió
          // a mano. "Dólar del día", si es la de su día: lo dice el servidor (cot_dia es el día de la seña) y queda fija
          // en ese número (data-fija). Si no se sabe de qué día es (las guardadas antes de ese día no lo anotaban), lo
          // decide el oficial de ese día cuando llega (data-ver, en pintarPagos): el mismo número es "Dólar del día";
          // otro número es "Manual", y el botón de al lado ofrece el del día. El campo lo carga abrirSena(), con senaDe().
          // Vacío, no muestra nada: hasta el 14/12/2026 tenía un "1.575" gris de ejemplo, que se leía como una cotización
          // guardada (el de "Nuevo pago" también, y se sacó igual).
          +'<input id="fSenC" inputmode="decimal" autocomplete="off" aria-label="Cotización del dólar para la seña"></div></div>'
        +'<div class="pista baja" id="fSenP" hidden></div>'
        +'<div class="pista" id="fSenT" hidden></div>'
        // El pie del recuadro, como el pie de la ventana: lo que borra a la izquierda; a la derecha, cancelar y el botón que guarda.
        +'<div class="reg-b" id="regSB"><span class="reg-q" id="fSenQC" hidden><button type="button" class="lnk pel" id="fSenQ" data-sena-quitar>Quitar la seña</button><button type="button" class="lnk" id="fSenQN" data-sena-quitar-no hidden>No, dejarla</button></span>'
          +'<button type="button" class="btn" id="fSenNo" data-sena-cancelar hidden>Cancelar</button>'
          +'<button type="button" class="btn pri" id="fSenOk" data-sena-ok>Registrar seña</button></div>'
      +'</div>'
      // El pago: solo en un contrato ya guardado (se guarda en el momento, con su botón). El mismo recuadro corrige un
      // pago ya registrado (el lápiz de su renglón: abrirPago), como el de la seña: "Guardar pago", "Cancelar" y
      // "Quitar el pago", que pide confirmar.
      +(c?'<div id="regP" hidden>'
        +'<div class="tres"><label class="campo">Monto<input id="pMonto" inputmode="decimal" placeholder="0" autocomplete="off"></label>'
        +'<label class="campo">Cómo<select id="pComo">'+comoOpciones('')+'</select></label>'
        +'<label class="campo">Fecha<input id="pFecha" type="date" value="'+val(HOY)+'"></label></div>'
        +'<label class="campo cot" id="cPagC" hidden><span id="pCotT">Cotización del dólar para este pago</span> <i id="pCotI"></i><input id="pCot" inputmode="decimal" autocomplete="off"></label>'
        // Al pie: a la izquierda, la aclaración del dólar del contrato (solo cuando hay algo que aclarar) o lo que borra;
        // a la derecha, los botones. Corrigiendo un pago, la aclaración va en su propio renglón, arriba (con-nota).
        +'<div class="reg-b" id="regPB"><span class="reg-q" id="pQC" hidden><button type="button" class="lnk pel" id="pQ" data-pago-quitar>Quitar el pago</button><button type="button" class="lnk" id="pQN" data-pago-quitar-no hidden>No, dejarlo</button></span>'
          +'<p class="reg-nota" id="pNota" hidden></p>'
          +'<button type="button" class="btn" id="pNo" data-pago-cancelar hidden>Cancelar</button>'
          +'<button type="button" class="btn pri" id="pOk" data-pago>Agregar pago</button></div>'
      +'</div>':'')
      +'<div class="m-err" id="regErr" hidden></div>'
    +'</div>';
  h+='<h4>Obra</h4>'
    +'<div class="dos"><div class="campo">Factura'+opcHtml('factura',[['si','Sí'],['no','No'],['cf','Cons. final']],F.factura)+'</div>'
    +'<div class="campo">Muebles colocados'+opcHtml('muebles',[['si','Sí'],['no','No']],F.muebles)+'</div></div>'
    +'<div class="campo">Pileta'+opcHtml('bacha',[['nuestra','Nuestra'],['cliente','Del cliente'],['no','No lleva']],F.bacha)+'</div>'
    // el modelo se anota si la pileta es nuestra o del cliente (de la del cliente, si se sabe: como en el tablero)
    +'<label class="campo" id="cModelo"'+(conModelo(F.bacha)?'':' hidden')+'>Modelo de pileta <i id="fModeloI"'+(F.bacha==='cliente'?'':' hidden')+'>· si se sabe</i><input id="fModelo" value="'+val(conModelo(v.bacha)?v.bacha_modelo:'')+'" maxlength="80" autocomplete="off" placeholder="Ej: Johnson E37, 37 × 34"></label>'
    +(k&&EDITA?plazoCampo(k):'')
    +(c&&c.enlace?'':'<label class="campo">Medición coordinada <i>· si ya tiene día</i><input id="fMedicion" type="date" value="'+val(c&&c.medicion)+'"></label>');
  // El pie de la ventana: los botones y, arriba de ellos, el aviso de que al guardar el contrato cambia de fecha
  // (atarFecha) y la confirmación de lo que cambia también en la ficha (confMostrar). Van ahí porque es lo que va a
  // hacer "Guardar", y quedan a la vista con la ventana en cualquier lugar.
  h+='<div class="m-err" id="mErr" hidden></div><div class="m-pie"><div class="pista baja" id="fFechaP" hidden></div><div class="conf" id="fConf" role="status" hidden></div><div class="btns">'+(c?'<button type="button" class="izq" data-borrar>Borrar contrato</button>':'')+'<button type="button" data-cerrar>Cancelar</button><button type="button" class="ok" data-guardar>Guardar</button></div></div>';
  abrirModal(h,false,true);
  pedirHistArch(c);
  if(F.reg==='sena')abrirSena();else pintarPagos();
  atarFecha();
  crecerNota();
  pintarTel(false);
  pintarPres();
  // El plazo: el botón de al lado del texto lleva el campo al día propuesto (como en el calendario). Se esconde cuando
  // el campo ya dice ese día y, en la que no se retira, también cuando está vacío: vacío ya es "el plazo normal".
  if($('fPlz')){
    const pl=plazoDe(k),ver=()=>{const v=$('fPlz').value;$('fPlzN').hidden=k.retira?v===pl.sug:(!v||v===pl.sug);};
    $('fPlz').addEventListener('input',ver);
    $('fPlzN').addEventListener('click',()=>{$('fPlz').value=pl.sug;ver();});
    ver();
  }
}
// ===================== LA SEÑA SE REGISTRA, COMO UN PAGO (dueño, 10/12/2026) =====================
// "Pensaba hacer de la seña algo que se guarda y se registra tipo el agregamiento de pago, no algo como que se pone y
// se deja así. Por definición de seña es una sola y al principio, así que no agregaría el agregar otra seña: eso ya
// le corresponde a nuevo pago."
// Hasta ese día la seña eran tres campos de la ventana, que se guardaban con "Guardar" junto con todo lo demás, al
// lado de los de "Nuevo pago", que sí tenían su botón. Ahora, en un contrato que ya existe:
//   - la seña registrada es un renglón de "Cobros", el primero. F.sena la tiene como está guardada;
//   - se registra en el recuadro de abajo, con su botón ("Registrar seña"), y se guarda en el momento, igual que un
//     pago (contratos.php, accion "sena": la misma por la que llega la seña del tablero);
//   - con la seña registrada el recuadro pasa a ser "Nuevo pago": no hay "otra seña";
//   - se corrige con el lápiz de su renglón (el mismo recuadro, con "Guardar seña" y "Cancelar"), y ahí mismo se quita.
// En un contrato nuevo todavía no hay dónde guardarla: se escribe en el recuadro y queda registrada cuando el
// contrato se guarda, con "Guardar".
// Las reglas de la seña no cambiaron: su día marca el día del contrato, la cotización tiene sus dos caminos ("Dólar
// del día", que es el oficial venta del día de la seña, y "Manual") y cómo se pagó sigue sin ser obligatorio.

// La seña registrada, como la usa la ventana. modo: de dónde salió su cotización ('dia' o 'manual'); fija: el número
// que tiene anotado como el de su día (lo dice el servidor: cot_dia es el día de la seña); ver: guardada sin decir de
// qué día es (las de antes del 10/12/2026): lo decide el oficial de ese día cuando el recuadro se abre. auto: la
// cotización la tomó esta ventana sola, porque la cuenta la necesita (pintarPagos); todavía no está guardada.
function senaDe(s){
  if(!s||!(+s.monto>0))return null;
  const cot=+s.cotizacion>0?+s.cotizacion:0,fecha=String(s.fecha||'');
  const o={monto:+s.monto,moneda:s.moneda==='USD'?'USD':'ARS',fecha:fecha,medio:MEDIO[s.medio]?s.medio:'',cotizacion:cot,modo:'',fija:0,ver:false,auto:false};
  if(cot){
    if(s.cot_auto===false)o.modo='manual';
    else if(s.cot_auto===true&&s.cot_dia&&s.cot_dia===fecha){o.modo='dia';o.fija=cot;}
    else o.ver=true;
  }
  return o;
}
// LO QUE CAMBIÓ EN OTRA PANTALLA MIENTRAS LA VENTANA ESTABA ABIERTA NO SE PIERDE (12/12/2026). Guardar una ventana
// abierta desde antes borraba la seña que había llegado del tablero en el medio, y el renglón "Tablero: ..." de la
// nota. Con "Guardar" viaja con qué seña, nota y N° se abrió la ventana (base); si la guardada ya no es esa, el
// servidor conserva lo nuevo y lo dice ("conservo"). La seña se pone al día cuando la ventana la registra, la corrige
// o la quita (trasSena); la nota y el N°, nunca: son los que la ventana tiene escritos.
const baseSena=s=>s&&+s.monto>0?{monto:+s.monto,moneda:s.moneda==='USD'?'USD':'ARS',fecha:String(s.fecha||''),cotizacion:+s.cotizacion||0,medio:String(s.medio||'')}:null;
const baseDe=c=>({sena:baseSena(c.sena),nota:String(c.nota||''),nro:String(c.nro||'')});
// Qué formulario muestra el recuadro: la seña mientras el contrato no tiene ningún cobro; después, "Nuevo pago".
const regInicial=()=>F.id&&(F.sena||F.pagos.length)?'pago':'sena';
// Lo que una seña le pide a la cuenta: de qué total se descuenta (aplica) y si necesita la cotización, porque se
// cobró en una moneda y el contrato está en la otra (cruza) o porque pasa del total de su moneda y el contrato tiene
// también total en la otra (pasa): lo que sobra se descuenta de esa.
function senaPide(s,tot){
  const m=s.moneda==='USD'?'USD':'ARS',ap=destino(m,tot,tot),cruza=s.monto>0&&ap!==m,pasa=s.monto>0&&!cruza&&pasaDeSuMoneda(s.monto,m,tot,tot);
  return {aplica:ap,cruza:cruza,pasa:pasa,cambio:cruza||pasa};
}
// El "Cómo" del recuadro de la seña dice dos cosas, igual que el de "Nuevo pago": el medio y la moneda.
function senaComo(){const p=($('fSenComo')?$('fSenComo').value:'').split('|');return {medio:p[0]||'',moneda:p[1]==='USD'?'USD':'ARS'};}
// La seña como está escrita en el recuadro (null si no tiene monto, o si el recuadro está en otra cosa).
function senaBorrador(){
  if(!F||F.reg!=='sena'||!$('fSen'))return null;
  const monto=num($('fSen').value);
  if(!(monto>0))return null;
  const como=senaComo(),c=$('fSenC');
  return {monto:monto,moneda:como.moneda,fecha:$('fSenF').value,medio:como.medio,cotizacion:num(c.value),modo:c.dataset.modo||'',fija:+c.dataset.fija||0,ver:!!c.dataset.ver,auto:false};
}
// La seña que cuenta en la ventana y la que viaja con "Guardar": la registrada. En un contrato nuevo, la escrita.
const senaVale=()=>F?(F.id?F.sena:senaBorrador()):null;
// Abre el recuadro de la seña: vacío, para registrarla, o con la seña registrada, para corregirla (el lápiz).
function abrirSena(){
  const s=F.id?F.sena:null,c=$('fSenC'),sel=$('fSenComo');
  if(F.pagoEd)pagoLimpiar(); // se estaba corrigiendo un pago: queda como estaba
  F.reg='sena';F.senaTocada=false;F.senaEdTocada=false;F.senaFTocada=false;F.senaQuitar=false;
  // "Cómo": los cuatro de "Nuevo pago". Arriba, sin elegir: en una seña nueva dice "Elegir…" (no es obligatorio: la que
  // queda así figura "falta cómo se pagó"); en una registrada que no lo tiene anotado, queda como está.
  sel.innerHTML=(s&&s.medio?'':'<option value="|'+(s?s.moneda:'ARS')+'">'+(s?(s.moneda==='USD'?'USD · sin anotar':'Sin anotar'):'Elegir…')+'</option>')
    +'<option value="efectivo|ARS">Efectivo $</option><option value="efectivo|USD">Efectivo USD</option><option value="transferencia|ARS">Transferencia</option><option value="punto_venta|ARS">Punto de venta</option>';
  sel.value=(s?s.medio:'')+'|'+(s?s.moneda:'ARS');
  $('fSen').value=s?enCampo(s.monto):'';
  // el día: el de la seña registrada. Una que se carga ahora en un contrato que ya existía es de hoy; en un contrato
  // nuevo es del día del contrato (son el mismo) y lo sigue mientras no se le escriba otro.
  $('fSenF').value=s?s.fecha:(F.id?HOY:($('fFecha').value||HOY));
  c.value=s&&s.cotizacion?enCampo(s.cotizacion):'';
  c.dataset.modo='';delete c.dataset.fija;delete c.dataset.ver;
  if(s&&s.cotizacion){
    if(s.ver)c.dataset.ver='1';
    else{c.dataset.modo=s.modo;if(s.modo==='dia'&&s.fija)c.dataset.fija=String(s.fija);}
  }
  // el día y el "Dólar del día" con los que abre: si le cambian el día y vuelve, vuelve ese número (senaCambioDia)
  F.senaAbre=s&&s.modo==='dia'&&s.fija?{fecha:s.fecha,fija:String(s.fija)}:null;
  regError('');
  pintarPagos();
}
// "Cancelar": la seña queda como estaba registrada y el recuadro vuelve a "Nuevo pago".
function cerrarSena(){F.reg=regInicial();F.senaTocada=false;F.senaEdTocada=false;F.senaQuitar=false;regError('');pintarPagos();}
// ===================== UN PAGO REGISTRADO SE CORRIGE (dueño, 14/12/2026) =====================
// "No me deja editar los pagos agregados post seña." Hasta ese día un pago se borraba con la cruz de su renglón, sin
// preguntar, y se cargaba de nuevo. Ahora cada pago lleva el lápiz, como la seña, y abre el mismo recuadro de "Nuevo
// pago" con sus datos: "Guardar pago" lo corrige en el momento (contratos.php, editar_pago), "Cancelar" lo deja como
// estaba y "Quitar el pago" lo borra, con confirmación. El pago queda en su lugar y con su id, así Control lo sigue
// como el mismo cobro (si estaba anotado y cambió, el tilde se cae, como con cualquier cobro). Lo que no se ve en el
// recuadro (la nota de un pago importado) no se toca.
// El "Cómo": los cuatro de siempre. Un pago que no tiene anotado cómo se pagó, o que vino con otra combinación (de una
// planilla importada), suma el suyo arriba: corregir otra cosa no le cambia el cómo.
const COMO_PAGO=[['efectivo|ARS','Efectivo $'],['efectivo|USD','Efectivo USD'],['transferencia|ARS','Transferencia'],['punto_venta|ARS','Punto de venta']];
function comoOpciones(v){
  const p=String(v||'').split('|'),m=p[1]==='USD'?'USD':'ARS';
  const extra=v&&!COMO_PAGO.some(o=>o[0]===v)?[[v,p[0]&&MEDIO[p[0]]?MEDIO[p[0]]+(m==='USD'?' USD':' $'):(m==='USD'?'USD · sin anotar':'Sin anotar')]]:[];
  return extra.concat(COMO_PAGO).map(o=>'<option value="'+esc(o[0])+'">'+esc(o[1])+'</option>').join('');
}
const comoDe=x=>(MEDIO[x.medio]?x.medio:'')+'|'+(x.moneda==='USD'?'USD':'ARS');
const pagoEd=()=>F&&F.pagoEd?F.pagos.find(x=>x.id===F.pagoEd)||null:null;
// El lápiz de un pago: el recuadro pasa a ser "Editar el pago", con lo que está guardado.
function abrirPago(id){
  const x=F.pagos.find(p=>p.id===id);
  if(!x||!$('pComo'))return;
  F.reg='pago';F.pagoEd=id;F.pagoQuitar=false;
  F.senaTocada=false;F.senaEdTocada=false;F.senaQuitar=false; // si estaba abierta la seña, queda como estaba
  const v=comoDe(x);
  $('pComo').innerHTML=comoOpciones(v);$('pComo').value=v;
  $('pMonto').value=enCampo(+x.monto||0);
  $('pFecha').value=x.fecha||''; // uno sin fecha (de la planilla vieja) se abre sin fecha: no se le propone la de hoy
  const pc=$('pCot');pc.value=+x.cotizacion>0?enCampo(+x.cotizacion):'';delete pc.dataset.auto;
  regError('');
  pintarPagos();
}
// El recuadro vuelve a "Nuevo pago", vacío.
function pagoLimpiar(){
  if(!F)return;
  F.pagoEd='';F.pagoQuitar=false;
  if(!$('pComo'))return;
  $('pComo').innerHTML=comoOpciones('');$('pComo').value=COMO_PAGO[0][0];
  $('pMonto').value='';$('pFecha').value=HOY;$('pCot').value='';delete $('pCot').dataset.auto;
}
// "Cancelar": el pago queda como estaba.
function cerrarPago(){pagoLimpiar();regError('');pintarPagos();}
// ¿La persona cambió algo del pago en el recuadro? El monto, el cómo, la fecha o la cotización que escribió (la que se
// pone sola no cuenta). Es lo que frena "Guardar" con un pago a medio corregir.
function pagoEscrito(x){
  if(!x||!$('pComo'))return false;
  const pc=$('pCot'),campo=!$('cPagC').hidden&&!$('cPagC').classList.contains('en-nota')&&!pc.dataset.auto;
  return Math.abs(num($('pMonto').value)-(+x.monto||0))>=0.005||$('pComo').value!==comoDe(x)||$('pFecha').value!==(x.fecha||'')
    ||(campo&&Math.abs(num(pc.value)-(+x.cotizacion||0))>=0.005);
}
// "Registrar seña" y "Guardar seña": la seña del recuadro pasa a ser la del contrato, en el momento.
async function registrarSena(){
  const g=id=>$(id).value.trim(),tot={USD:num(g('fTotU')),ARS:num(g('fTotA'))};
  const como=senaComo(),monto=num(g('fSen')),fecha=g('fSenF'),campo=$('fSenC');
  if(!(monto>0))throw new Error('Cargá el monto de la seña.');
  if(!/^\d{4}-\d{2}-\d{2}$/.test(fecha))throw new Error('Poné la fecha de la seña.');
  // la cotización viaja en las dos monedas: en pesos también es el dólar del contrato (14/12/2026)
  const pide=senaPide({monto:monto,moneda:como.moneda},tot),cot=num(campo.value);
  if(pide.cambio&&!cot)throw new Error(senaFaltaCot(pide,como.moneda));
  const c=CONTRATOS.find(x=>x.id===F.id);
  if(!c)throw new Error('Ese contrato ya no está. Actualizá la página.');
  // De qué total se descuenta, para el servidor: se mira con los totales como están GUARDADOS, no con los escritos en
  // esta ventana, que todavía no se guardaron (si la ventana se cierra con "Cancelar", la seña queda bien contra el
  // contrato que quedó). Cuando el contrato se guarda viaja de nuevo, con los totales nuevos (datosForm).
  const guard={USD:+c.total_usd||0,ARS:+c.total_ars||0};
  let ap=destino(como.moneda,guard,guard);
  if(ap!==como.moneda&&!cot)ap=como.moneda;
  // aplica viaja siempre: sin él, el servidor conserva la cotización que la seña tenía (es el camino del tablero).
  const cuerpo={accion:'sena',id:F.id,monto:monto,moneda:como.moneda,fecha:fecha,medio:como.medio,aplica:ap,cotizacion:cot||''};
  // de dónde salió la cotización: se guarda con ella. Si todavía no se sabe qué es la guardada (se está pidiendo el
  // dólar de su día), no se dice: el servidor conserva lo que tenía anotado.
  if(cot&&!campo.dataset.ver)cuerpo.cot_modo=campo.dataset.modo==='dia'?'dia':'manual';
  const era=!!F.sena;
  await pedir(API,cuerpo);
  await trasSena(era?'Seña guardada.':'Seña registrada.',{monto:monto,moneda:como.moneda,fecha:fecha});
}
async function quitarSena(){
  await pedir(API,{accion:'sena',id:F.id,monto:0,aplica:'ARS'});
  await trasSena('Seña quitada.',null);
}
const senaFaltaCot=(pide,moneda)=>{
  const pesos=moneda!=='USD';
  return pide.pasa
    ?'Poné la cotización del dólar de la seña: pasa del total en '+(pesos?'pesos':'dólares')+' y lo que sobra se descuenta de los '+(pesos?'dólares':'pesos')+'.'
    :'Poné la cotización del dólar de la seña: se cobró en '+(pesos?'pesos':'dólares')+' y el contrato está en '+(pesos?'dólares':'pesos')+'.';
};
// Después de registrar, corregir o quitar la seña: la ventana sigue abierta y se pone al día con lo que guardó el
// servidor (la seña, la fecha del contrato, que es la de la seña, y el dólar del contrato). s: la seña que se
// guardó (null si se quitó).
async function trasSena(msj,s){
  const id=F.id,fa=F.fechaAntes,key=F.key;
  let aviso='';
  // La ficha está en Por medir y no tiene la seña: queda tildada también allá ("Trajo la seña"), con su día.
  if(s&&F.empujarSena&&key){
    const p=key.split('-');
    try{await pedir(API_T,{cliente_nro:p[0],sub:+p[1],accion:'check',clave:'sena',valor:true,monto:s.monto,moneda:s.moneda,fecha:s.fecha,solo_si_vacia:true});F.empujarSena=false;}
    catch(e){aviso=' No se pudo tildar en el tablero: '+e.message;}
  }
  // la planilla de atrás sigue al contrato, que pasó al mes de su seña (como al guardar)
  if(s&&!EN_MARCO&&!llano(q).trim()&&/^\d{4}-\d{2}/.test(s.fecha))mes=s.fecha.slice(0,7);
  await cargar();
  if(!F||F.id!==id)return;
  if(!$('err').hidden)throw new Error('Quedó guardado, pero no se pudo volver a leer el contrato. Cerrá la ventana y abrilo de nuevo.');
  const c=CONTRATOS.find(x=>x.id===id);
  if(!c){cerrarModal();return;}
  F.sena=senaDe(c.sena);F.pagos=(c.pagos||[]).slice();
  if(F.base)F.base.sena=baseSena(c.sena); // la ventana ya sabe cuál es la seña guardada
  F.dolarCto=+(c.dolar||0);F.dolarCtoDia=c.sena?String(c.sena.fecha||''):'';
  const paso=!!F.sena&&!!fa&&c.fecha!==fa;
  if(F.sena){F.fechaAntes=String(c.fecha||'');$('fFecha').value=c.fecha;}
  if($('mSub'))$('mSub').innerHTML=subCab(c);
  F.senaTocada=false;F.senaEdTocada=false;F.senaQuitar=false;
  F.reg=regInicial();
  if(F.reg==='sena')abrirSena();else pintarPagos();
  atarFecha();
  toast(msj+(paso?' El contrato pasó al '+fch(c.fecha)+', el día de la seña.':'')+aviso);
}
// EL DÍA DE LA SEÑA ES EL QUE MARCA EL DÍA DEL CONTRATO (dueño, 9/12/2026). Con seña, "Fecha del contrato" no se
// escribe: muestra la de la seña y la sigue; para cambiarla se cambia el día de la seña. Sin seña se pone a mano,
// como siempre. La regla la aplica el servidor (bs_contrato_fecha_de_sena); acá se ve antes de guardar.
//   - En un contrato nuevo la seña es del día del contrato (son el mismo). En uno que ya existía, la seña que se
//     registra es de hoy, que es cuando se la está cargando (abrirSena); la fecha del contrato cambia recién cuando
//     la seña se registra, y el recuadro lo avisa antes (pintarPagos).
//   - Un contrato ya cargado con las dos fechas distintas no se movió solo: al abrirlo acá se avisa, en ámbar y
//     en el pie de la ventana (arriba de "Guardar", que es quien lo va a hacer), que al guardar pasa al día de la
//     seña, y que si la seña fue otro día se corrige esa.
function atarFecha(porMonto){
  const f=$('fFecha'),sf=$('fSenF');
  if(!F||!f||!sf)return;
  let con=!!F.sena,dia=con?F.sena.fecha:'';
  if(!F.id){ // contrato nuevo: la seña es la que está escrita
    con=num($('fSen').value)>0;
    if(con&&porMonto&&!sf.value)sf.value=f.value||HOY;
    dia=con?sf.value:'';
  }
  if(con&&dia)f.value=dia;
  f.readOnly=con;
  $('fFechaI').hidden=!con;
  const a=F.fechaAntes,cambia=con&&!!a&&!!f.value&&f.value!==a,p=$('fFechaP');
  p.hidden=!cambia;
  if(cambia)p.textContent='Al guardar, el contrato pasa del '+fch(a)+' al '+fch(f.value)+', que es el día de la seña. Si la seña fue otro día, corregila con el lápiz de la seña.';
}
// El plazo de entrega de la ficha, también desde el contrato (dueño, 9/12/2026: "tanto en calendario como ficha
// relación de contrato debo poder definir el plazo de entrega, sincronizado con el tablero"). No es un dato del
// contrato: es el plazo de la ficha, el mismo que se pone en el calendario. Al guardar viaja al tablero (accion
// "plazo") y de ahí lo leen las tres pantallas. Dice lo mismo que la ventana del calendario.
function masDias(iso,n){const p=iso.split('-').map(Number),d=new Date(p[0],p[1]-1,p[2]+n);return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');}
// Qué día muestra el campo, cuál propone y cómo lo dice. La que se retira no tiene "plazo normal": su plazo se define
// (es su tilde "Plazo de entrega" del tablero), y para retirar se prometen 12 días corridos, que es lo que propone el
// tablero; hasta que se define, el campo va vacío. Es lo mismo que dice la ventana del calendario (plazoDe en
// calendario.php): si se toca una, se toca la otra.
function plazoDe(k){
  if(k.retira){
    const sug=masDias(k.medido_at||HOY,PLAZO_RET);
    return {valor:k.plazo_manual?(k.limite||''):'',sug:sug,boton:'Usar ese día',
      txt:'Para retirar se prometen '+PLAZO_RET+' días corridos desde '+(k.medido_at?'la medición':'hoy')+': '+fch(sug)+'.'};
  }
  return {valor:k.limite||'',sug:k.limite_auto||'',boton:'Volver al plazo normal',
    txt:k.limite_auto?'Plazo normal: '+fch(k.limite_auto)+' ('+k.plazo_dias+' días corridos desde la medición).':'Todavía no se midió: el plazo normal se calcula al medir ('+k.plazo_dias+' días corridos).'};
}
function plazoCampo(k){
  const pl=plazoDe(k);
  return '<label class="campo" id="cPlz">Plazo de entrega <i>· el mismo del tablero y del calendario</i><input id="fPlz" type="date" value="'+esc(pl.valor)+'"></label>'
    +'<div class="pista" id="fPlzP">'+esc(pl.txt)+' <button type="button" class="lnk" id="fPlzN" hidden>'+pl.boton+'</button></div>';
}
function datosForm(){
  const g=id=>$(id)?$(id).value.trim():'';
  // LA SEÑA QUE VIAJA CON "GUARDAR" es la registrada (senaVale): lo que esté escrito en el recuadro y no se registró
  // no viaja. En un contrato nuevo, que todavía no tiene dónde registrarla, viaja la escrita.
  // A qué total va y si lleva cotización: la lleva si se cobró en una moneda y el contrato está en la otra, o si pasa
  // del total de su moneda y el contrato tiene también total en la otra (lo que sobra se descuenta de esa). Y una
  // seña la puede llevar siempre: en dólares desde el 8/12/2026 ("si la seña es en dólares debería poder añadir la
  // cotización del dólar") y en pesos desde el 14/12/2026 ("pues el día de la seña es el día del cambio dólar del
  // contrato"): queda anotada con la seña y es el dólar del contrato.
  const tot={USD:num(g('fTotU')),ARS:num(g('fTotA'))},sn=senaVale(),pide=senaPide(sn||{monto:0,moneda:'ARS'},tot);
  const o={nro:g('fNro'),fecha:g('fFecha'),cliente:g('fCliente'),telefono:telLindo(g('fTel')),direccion:g('fDir'),vendedor:g('fVend'),procedencia:g('fProc'),
    contrato:F.contrato||'',material:g('fMat'),medidas:g('fMed'),total_usd:tot.USD,total_ars:tot.ARS,
    sena_monto:sn?sn.monto:0,sena_moneda:sn?sn.moneda:'ARS',sena_fecha:sn?sn.fecha:'',sena_medio:sn?sn.medio:'',
    // La cotización que tiene la seña viaja siempre, también cuando la cuenta no la necesita: en pesos también es el
    // dólar del contrato (dueño, 14/12/2026: "si la seña fue en pesos debo poder poner también el dólar del día o
    // manual"). Hasta ese día, en pesos viajaba solo la escrita a mano (desde el 12/12/2026), y la de "Dólar del día"
    // se iba cuando dejaba de hacer falta. La cuenta no cambia: sin nada que pase de su moneda, no se usa. La que esta
    // ventana tomó sola porque la cuenta la necesitaba, y todavía no se guardó (auto), se va si deja de hacer falta
    // (pintarPagos, punto 1).
    sena_aplica:pide.aplica,sena_cotizacion:sn&&(pide.cambio||sn.cotizacion>0)?(sn.cotizacion||''):'',
    sena_cot_modo:sn&&sn.modo==='dia'?'dia':'manual', // de dónde salió la cotización: se guarda con ella
    factura:F.factura,muebles:F.muebles,retira:F.retira,bacha:F.bacha,
    bacha_modelo:conModelo(F.bacha)?g('fModelo').replace(/\s+/g,' '):'',medicion:g('fMedicion'),nota:g('fNota')};
  // Si todavía no se sabe qué es la cotización guardada (no se abrió el recuadro, o se está pidiendo el dólar de su
  // día), no se dice de dónde salió: el servidor conserva lo que tenía anotado.
  if(sn&&sn.ver)delete o.sena_cot_modo;
  return o;
}
// El presupuesto del contrato. Tres casos: vacío (no pasa nada), con N° (queda enlazado con
// Presupuestos) y con el PDF o Excel adjunto. Solo el archivo adjunto lo deja VERIFICADO.
function pintarPres(){
  if(!F||!$('pEst'))return;
  const nro=$('fNro').value.trim(),p=F.presup;
  // las tres cosas con las que el contrato cierra limpio
  const hayArch=!!F.archivoNuevo||(!!F.archivo&&!F.quitarArchivo);
  $('mChk').innerHTML=[[!!nro,'N° de contrato'],[hayArch,'Presupuesto adjunto'],[F.enlazado,'Enlazado con el tablero']].map(x=>'<span class="'+(x[0]?'si':'')+'">'+x[1]+'</span>').join('');
  let e;
  if(!nro)e='<span class="gris">Sin N°. Si lo ponés, el contrato queda enlazado con ese presupuesto.</span>';
  else if(F.nroMal)e='<span class="amb">'+esc(F.nroMal)+'</span>';
  else if(F.buscando||!p)e='<span class="gris">Buscando el N° en Presupuestos…</span>';
  else if(p.existe){
    const tot=partes({USD:p.total_usd,ARS:p.total_ars}).join(' + ');
    e='<span class="enl">'+ICO_ENL+'Enlazado</span><span>N° <b>'+esc(p.cliente_nro+'-'+p.sub)+'</b>'+(p.cliente?' · '+esc(p.cliente):'')+(tot?' · '+tot:'')+'</span>'
      +'<a href="'+(p.detalle?'/calculadora/api/render-pdf.php?nro='+encodeURIComponent(p.cliente_nro)+'&sub='+p.sub:'/presupuestos/?tab=activos')+'" target="_blank" rel="noopener">'+(p.detalle?'Ver presupuesto':'Ir a Presupuestos')+'</a>';
  }else e='<span class="amb">No hay ningún presupuesto N° '+esc(p.cliente_nro+(p.sub?'-'+p.sub:''))+' en Presupuestos.</span><span class="gris">O está mal escrito, o ya se borró: los presupuestos duran 180 días. Lo que queda para siempre es el archivo adjunto.</span>';
  $('pEst').innerHTML=e;
  const a=F.archivoNuevo?{nombre:F.archivoNuevo.name,bytes:F.archivoNuevo.size,nuevo:true}:(F.quitarArchivo?null:F.archivo);
  $('pArch').innerHTML=a
    ?'<span class="ver">'+ICO_VER+'Verificado</span><span><b>'+esc(a.nombre)+'</b> · '+kb(a.bytes)+(a.nuevo?' · se sube al guardar':'')+'</span>'
      +(a.nuevo?'':'<a href="'+API_ADJ+'?id='+encodeURIComponent(F.id)+'" target="_blank" rel="noopener">Abrir</a>')
      +'<button type="button" class="lnk" data-quitar-archivo>Quitar</button>'
    :'<button type="button" class="btn chico" data-elegir-archivo>Subir PDF o Excel</button><span class="gris">'+(F.quitarArchivo?'Se quita al guardar: el contrato deja de estar verificado.':'Con el presupuesto adjunto, el contrato queda verificado.')+'</span>';
  $('hVer').hidden=!a;
}
// Busca el N° en Presupuestos mientras se escribe (con una pausa, para no preguntar en cada tecla).
let tNro=null;
function buscarNro(){
  if(!F)return;
  clearTimeout(tNro);
  const nro=$('fNro').value.trim();
  F.presup=null;F.nroMal='';F.buscando=false;
  if(nro&&!/^#?\s*\d{1,6}(\s*-\s*\d{1,3})?$/.test(nro))F.nroMal='El N° va como 0042, o 0042-2 si tiene versiones.';
  else if(nro){
    F.buscando=true;
    tNro=setTimeout(async()=>{
      let r=null;try{r=await pedir(API+'?verificar='+encodeURIComponent(nro));}catch(e){}
      if(!F||$('fNro').value.trim()!==nro)return; // ya se escribió otra cosa
      F.buscando=false;F.presup=r?r.presup:{existe:false,cliente_nro:nro,sub:0};
      pintarPres();
    },350);
  }
  pintarPres();
}
async function subirArchivo(id,file){
  const fd=new FormData();fd.append('id',id);fd.append('archivo',file);
  const r=await fetch(API_ADJ,{method:'POST',body:fd,credentials:'same-origin'});
  let j=null;try{j=await r.json();}catch(e){}
  if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo subir el archivo.');
  return j;
}
// El teléfono se acomoda al salir del campo (o al pegar) y muestra el link a WhatsApp si es un número completo.
function pintarTel(acomodar){
  const i=$('fTel'),a=$('fWa');if(!i)return;
  if(acomodar&&!i.readOnly&&i.value.trim())i.value=telLindo(i.value);
  const w=waLink(i.value);
  if(a){$('fWaI').hidden=!w;if(w)a.href=w;}
}
// La caja de notas crece con lo que se escribe (hasta un tope, después se desplaza por dentro).
function crecerNota(){const t=$('fNota');if(!t)return;t.style.height='auto';t.style.height=Math.min(320,Math.max(104,t.scrollHeight+2))+'px';}
// LO COBRADO Y LO QUE FALTA, EN EL TÍTULO DE "COBROS" (dueño, 11/12/2026). Pidió "barra de completitud y faltante en
// pesos y USD" en la plata del contrato; vio tres lugares posibles y eligió el título de la lista: "la opción A
// captura mejor cómo trabajamos. Un solo contrato puede ser pagado en su totalidad en pesos o en USD, no es que
// tenemos a nivel Relación-Contrato una cajita para USD y otra para pesos".
// Por eso es UNA barra para todo el contrato, y lo que falta se dice entero y en las dos monedas: primero en la del
// contrato y, al lado, lo mismo en la otra, al dólar del contrato ("Falta $ 200.000 = USD 129,45"). Es la cuenta que
// hace "Nuevo pago" cuando el cobro entra en la otra moneda, hecha al revés. Los dólares van al centavo: cobrado
// justo ese monto en dólares puede quedar una diferencia de unos pesos, como con cualquier cobro en la otra moneda.
//   - Con dólares y pesos en el mismo contrato, lo que falta de los dos totales se junta con ese dólar: todo en
//     pesos = todo en dólares. Cuánto falta de cada total se sigue leyendo arriba, en "Saldo".
//   - Sin dólar del contrato (no tiene seña, o de su día no hay dato) no se convierte nada: lo que falta va en su
//     moneda y, si se deben las dos, una más la otra ("USD 500 + $ 300.000"). La barra, ahí, junta con el dólar de
//     hoy, como la de la planilla.
//   - Lo que sobra en una moneda sin cotización para pasarlo a la otra no descuenta: lo dicen "Saldo" y el renglón
//     del cobro ("sin cotización"), como siempre.
//   - El porcentaje dice 100 solo si no falta nada (debiendo un peso dice 99); con algo cobrado nunca dice 0.
//   - Lo dicho en la otra moneda no se escribe si es menos de un centavo ("Falta $ 6", sin "= USD 0").
// 11/12/2026, MÁS TARDE · EL RESUMEN DE LA CAJA DE COBROS (diseño del dueño: "creo que esto es lo que quiero"). Lo
// mismo que decía el título pasó a dos columnas espejadas, arriba de la lista: a la izquierda "Cobrado", con el
// porcentaje y, debajo, la plata; a la derecha "Falta", con lo que falta y, debajo, lo mismo en la otra moneda. La
// barra va debajo, de borde a borde: es la raya que separa el resumen de la lista. Sigue siendo UNA barra.
// Lo nuevo es "lo cobrado, en plata" (cob): lo que ya está cubierto del total, en la moneda del contrato.
//   - Con un solo total, en su moneda: un contrato en dólares con la seña en pesos dice "USD 750".
//   - Con dólares y pesos, todo junto en pesos, al dólar del contrato, que es como lo dibujó: "$ 3.084.000".
//   - Con dólares y pesos y sin dólar del contrato no se convierte nada: lo cubierto de cada total, uno más el otro.
//   - Con todo cobrado en un contrato con dólares y pesos van los dos totales como son ("USD 2.400 + $ 1.800.000"):
//     ya no hay nada que convertir, y el total pesificado no se muestra (regla del 9/12/2026).
// Con todo cobrado la columna de la derecha decía "Saldo · Pagado" y, debajo, "Sin nada pendiente" o lo que quedó a
// favor. Sin total no hay porcentaje ni barra.
// 12/12/2026 · TOTAL, COBRADO Y FALTA, EN TRES CELDAS (dueño: "para el ojo le cuesta posicionarse"; "si hacemos un
// total, cobrado, falta sería lo más conveniente visualmente"; de seis versiones, "fue el que me cautivó"; y, al rato,
// "en total poner pesificado total igual que falta"). Cambió qué va grande y dónde, y el total se escribe como lo que
// falta; ningún saldo cambió:
//   - "Total": el total del contrato y, debajo, lo mismo en la otra moneda, al dólar del contrato. Con dólares y
//     pesos, todo junto en pesos y, debajo, en dólares: el total pesificado ("$ 5.544.000" y "= USD 3.553,85"). Es la
//     misma cuenta y el mismo dólar que "Falta", así que Total = Cobrado + Falta. Sin dólar del contrato no se
//     convierte nada: el total como es, o los dos ("USD 2.400 + $ 1.800.000"). La cuenta del servidor
//     (bs_contrato_pesificado(), en _contratos.php) sigue sin usarse: lo que se ve es esta.
//   - "Cobrado": lo cobrado en plata (cob) va en grande y el porcentaje, debajo. Antes era al revés. Con todo cobrado
//     en un contrato con dólares y pesos, también todo junto en pesos, si hay dólar del contrato (igual que el total);
//     hasta ese día iban los dos totales como son, porque el total pesificado no se mostraba.
//   - "Falta": lo que falta y, debajo, lo mismo en la otra moneda, como antes. Con todo cobrado, "Saldo · Pagado" y
//     debajo nada, o lo que quedó a favor: "Sin nada pendiente" ya lo dicen el total y lo cobrado, que son iguales.
//   - Sin total, como la franja de arriba: "Total —", lo que entró y "Saldo · Sin total".
// dc: el dólar del contrato (el de la seña); 0 si no tiene; null mientras se le está pidiendo al servidor. Mientras
// se pide, el lugar de lo dicho en la otra moneda queda guardado, sin verse, con el dólar de hoy: así, cuando llega,
// en el celular no salta nada.
const cobPc=(fr,debe)=>!debe?100:Math.max(fr>0?1:0,Math.min(99,Math.round(fr*100)));
// Devuelve null si el contrato no tiene total. fr: de 0 a 1 (null si no se puede decir) · pc: el porcentaje que se
// escribe · debe: falta algo · falta: [[monto, moneda]] (dos, solo sin dólar del contrato y debiendo las dos) ·
// eq: [monto, moneda], lo mismo en la otra moneda · espera: ese número todavía no es el del contrato (no se muestra) ·
// favor: [[monto, moneda]], lo que sobró cuando no falta nada · cob: [[monto, moneda]], lo cobrado, en plata (uno, o
// dos si no se pueden juntar) · cobEspera: ese número todavía no es el del contrato (no se muestra) · tot: [[monto,
// moneda]], el total como se escribe (uno, o dos si no se pueden juntar) · totEq: [monto, moneda], el total en la otra
// moneda · totEspera, totEqEspera: esos números todavía no son los del contrato (no se muestran).
// crudo: lo que falta sin redondear (rep.falta, de repartir()). Sin él, se usa sal.
// 14/12/2026 · LO QUE SE PASA A LA OTRA MONEDA, SIN REDONDEAR ANTES (dueño, del barrido: "1, 2, 4"). Con pesos que
// iban al total en dólares, "Cobrado" y "Falta" se corrían unos pesos y mostraban centavos: el resumen redondeaba al
// centavo los dólares que faltan y después los multiplicaba por el dólar, y medio centavo de dólar a $ 1.537 son casi
// $ 8. Un contrato de USD 1.800 + $ 250.000, al dólar 1.537, con $ 1.211.111 cobrados decía "Cobrado $ 1.211.116,84"
// y "Falta = $ 1.805.483,16"; dice $ 1.211.111 y $ 1.805.489. xu y xa son lo que falta sin redondear, y se usan solo
// para pasar a la otra moneda; lo que se dice en dólares, y si se debe o no, siguen con lo redondeado (sal), como la
// franja de arriba, la planilla y el servidor. No cambió ningún saldo ni la cuenta (repartir()).
function cobCuenta(tot,sal,dc,crudo){
  if(!(tot.USD>0||tot.ARS>0))return null;
  const r=x=>Math.round(x*100)/100,d=dc>0?dc:0,fu=Math.max(sal.USD,0),fa=Math.max(sal.ARS,0),du=fu>0.004,da=fa>0.004;
  const c=crudo||sal,xu=du?Math.max(c.USD,0):0,xa=da?Math.max(c.ARS,0):0;
  const debe=du||da,fr=debe?fraccion({tot:tot,sal:sal},d):1,k={fr:fr,pc:fr===null?null:cobPc(fr,debe),debe:debe,falta:[],eq:null,espera:false,favor:[],cob:[],cobEspera:false,tot:[],totEq:null,totEspera:false,totEqEspera:false};
  // de: el dólar con el que se juntan las dos monedas. Mientras se pide el del contrato, el de hoy guarda el lugar.
  const de=d||(dc===null&&DOLAR>0?DOLAR:0);
  // El total, escrito como lo que falta: con un total, en su moneda y, debajo, lo mismo en la otra; con dólares y
  // pesos, todo en pesos y, debajo, en dólares, los dos al dólar del contrato; sin ese dólar, como es.
  const tu=tot.USD>0?tot.USD:0,ta=tot.ARS>0?tot.ARS:0;
  if(tu&&ta){
    if(de>0){k.tot=[[r(ta+tu*de),'ARS']];k.totEq=[r(tu+ta/de),'USD'];k.totEspera=!d;}
    else k.tot=[[tu,'USD'],[ta,'ARS']];
  }else{
    k.tot=[tu?[tu,'USD']:[ta,'ARS']];
    const e=de>0?(tu?r(tu*de):r(ta/de)):0;
    if(e>=0.01){k.totEq=[e,tu?'ARS':'USD'];k.totEqEspera=!d;}
  }
  // Lo cobrado, en plata: lo que ya está cubierto de cada total.
  const cu=tot.USD>0?r(tot.USD-fu):0,ca=tot.ARS>0?r(tot.ARS-fa):0;
  if(!(tot.USD>0&&tot.ARS>0))k.cob=[tot.USD>0?[cu,'USD']:[ca,'ARS']];
  else if(!debe&&!(de>0))k.cob=[[tot.USD,'USD'],[tot.ARS,'ARS']];
  else if(de>0){k.cob=[[r(tot.ARS-xa+(tot.USD-xu)*de),'ARS']];k.cobEspera=!d;}
  else{k.cob=[[cu,'USD'],[ca,'ARS']].filter(x=>x[0]>0.004);if(!k.cob.length)k.cob=[[0,'ARS']];}
  if(!k.debe){k.favor=['USD','ARS'].filter(m=>sal[m]<-0.004).map(m=>[-sal[m],m]);return k;}
  if(du&&da&&!d){k.falta=[[fu,'USD'],[fa,'ARS']];return k;}
  const soloU=du&&!da; // se deben solo dólares: primero los dólares. Si no (pesos, o las dos monedas): primero los pesos
  k.falta=[soloU?[fu,'USD']:[r(xa+xu*d),'ARS']];
  const eq=de>0?(soloU?r(xu*de):r(xu+xa/de)):0;
  if(eq>=0.01){k.eq=[eq,soloU?'ARS':'USD'];k.espera=!d;}
  return k;
}
// Lo que se dibuja: el resumen (tres celdas) y, debajo, la barra. k: la cuenta (null si el contrato no tiene total) ·
// pag: lo que entró de verdad en cada moneda (solo se usa sin total). Cada monto va en su pieza, que no se parte.
function cobResumen(k,pag){
  const pz=t=>'<span>'+esc(t)+'</span>';
  const suma=(l,cola)=>l.map((x,i)=>pz((i?'+ ':'')+plata(x[0],x[1])+(cola&&i===l.length-1?cola:''))).join(' ');
  // una celda: el rótulo, el número grande y, si hay, el renglón chico. "espera": todavía no es el número del contrato
  const celda=(rot,v,vc,s,sc)=>'<div class="cob-c"><span class="cob-rot">'+rot+'</span><b class="cob-v'+(vc?' '+vc:'')+'"'+(vc==='espera'?' aria-hidden="true"':'')+'>'+v+'</b>'
    +(s?'<span class="cob-s'+(sc?' '+sc:'')+'"'+(sc?' aria-hidden="true"':'')+'>'+s+'</span>':'')+'</div>';
  const raya='<div class="cob-raya"></div>';
  if(!k){
    const l=['USD','ARS'].filter(m=>pag[m]>0.004).map(m=>[pag[m],m]);
    return '<div class="cob-res">'+celda('Total',pz('—'),'gris')+celda('Cobrado',l.length?suma(l):pz('—'),l.length?'':'gris')+celda('Saldo',pz('Sin total'),'gris')+'</div>'+raya;
  }
  const total=celda('Total',suma(k.tot),k.totEspera?'espera':'',k.totEq?pz('= '+plata(k.totEq[0],k.totEq[1])):'',k.totEspera||k.totEqEspera?'espera':'');
  const cob=celda('Cobrado',suma(k.cob),k.cobEspera?'espera':'',k.pc===null?'':pz(k.pc+' %'));
  const fal=k.debe
    ?celda('Falta',suma(k.falta),'',k.eq?pz('= '+plata(k.eq[0],k.eq[1])):'',k.espera?'espera':'')
    :celda('Saldo',pz('Pagado'),'ok',k.favor.length?suma(k.favor,' a favor'):'');
  return '<div class="cob-res">'+total+cob+fal+'</div>'
    +(k.fr===null?raya:'<div class="avance cob-b" role="img" aria-label="Cobrado '+k.pc+' %"><i style="width:'+(k.fr>0?Math.max(2,k.pc):0)+'%"></i></div>');
}
// La plata de la ventana: la cuenta, los cobros registrados y el recuadro para registrar. Se recalcula con lo que
// está escrito, sin guardar.
function pintarPagos(){
  if(!F||!$('fReg'))return; // la ventana del contrato puede tener otra encima (una confirmación)
  const g=id=>$(id)?$(id).value.trim():'';
  const tot={USD:num(g('fTotU')),ARS:num(g('fTotA'))},p={USD:0,ARS:0},r=x=>Math.round(x*100)/100;
  const enLetras=m=>m==='USD'?'dólares':'pesos',otraDe=m=>m==='USD'?'ARS':'USD';
  const junto=(n,m)=>plata(n,m).replace(' ',' '); // un monto no se parte entre dos renglones ("USD" arriba y el número abajo)
  const nuevo=!F.id,S=nuevo?null:F.sena,reg=F.reg;

  // 1. LA SEÑA REGISTRADA. Si la cuenta necesita su cotización y no la tiene anotada, toma el dólar de su día, que es
  // el que viene por defecto (dueño, 9/12/2026: "debe estar seleccionado como default el dólar automático del día en
  // la seña"): queda guardado con "Guardar" y, hasta entonces, se dice debajo de los cobros. Pasa con los totales que
  // se cambian en esta ventana y con los contratos que venían "sin cotización". Si de ese día no hay dato del
  // oficial, no se inventa: sigue "sin cotización" y se escribe a mano, con el lápiz de la seña. Si deja de hacer falta, se va.
  let pideS=null,faltaS=false;
  if(S){
    pideS=senaPide(S,tot);
    if(pideS.cambio&&!S.cotizacion){
      const dd=dolarDe(S.fecha||g('fFecha')||HOY,true);
      if(dd>0){S.cotizacion=dd;S.modo='dia';S.fija=0;S.ver=false;S.auto=true;}
      else faltaS=dd===0;
    }else if(S.auto&&!pideS.cambio){S.cotizacion=0;S.modo='';S.auto=false;}
  }

  // 2. EL RECUADRO DE LA SEÑA (lo que se está escribiendo). La seña pide la cotización en dos casos: si se cobró en
  // una moneda y el contrato está en la otra (cruza), o si pasa del total de su moneda y el contrato tiene también
  // total en la otra (pasa): lo que sobra se descuenta de esa.
  // Con la seña en dólares la cotización se puede anotar siempre (dueño, 8/12/2026: "si la seña es en dólares
  // debería poder añadir la cotización del dólar"), y con la seña en pesos también (dueño, 14/12/2026: "si la seña
  // fue en pesos debo poder poner también el dólar del día o manual, pues el día de la seña es el día del cambio
  // dólar del contrato"): la cotización de la seña es el dólar del contrato (bs_contrato_dolar), con el que van los
  // pagos que se convierten. Tiene dos caminos ("debo tener 2: tomar día automático, cotización dólar manual"):
  // "Dólar del día" pone el oficial venta del día de la seña; "Manual" es el que escribe la persona. El modo va en el
  // campo (data-modo: dia o manual) y se guarda con el número.
  //   - Escribir en el campo pasa a Manual. Manual y vacío es "sin cotización" (si la cuenta la necesita, no guarda).
  let B=null;
  const campoC=$('fSenC');
  if(reg==='sena'){
    const sm=senaComo().moneda,montoB=num(g('fSen')),pideB=senaPide({monto:montoB,moneda:sm},tot),conCambio=pideB.cambio,pasaS=pideB.pasa,cruza=pideB.cruza;
    const opcS=montoB>0&&!conCambio,seVe=conCambio||opcS;
    $('cSenC').hidden=!seVe;
    if(!seVe&&campoC.dataset.modo==='dia'){campoC.value='';campoC.dataset.modo='';delete campoC.dataset.fija;} // el que se tomó solo se va con el campo
    // EL DÓLAR DEL DÍA ES EL DEL DÍA DE LA SEÑA (dueño, 10/12/2026), no el del día en que se carga: el oficial venta de
    // la fecha que dice el recuadro. dd: ese número; 0 si de ese día no hay dato; null si se está pidiendo.
    const fechaS=fechaSena(),dd=seVe?dolarDe(fechaS,true):0;
    // Una cotización guardada que no dice de qué día es: es "Dólar del día" si es el oficial de ese día y, si no,
    // "Manual". Mientras no se sabe, ninguno de los dos botones queda marcado.
    if(campoC.dataset.ver&&seVe&&dd!==null){
      if(dd>0&&Math.abs(dd-num(campoC.value))<0.5){campoC.dataset.modo='dia';campoC.dataset.fija=String(num(campoC.value));F.senaAbre={fecha:fechaS,fija:campoC.dataset.fija};}
      else campoC.dataset.modo='manual';
      delete campoC.dataset.ver;
    }
    // "Dólar del día" viene elegido por defecto (dueño, 9/12/2026: "debe estar seleccionado como default el dólar
    // automático del día en la seña"): cuando la cuenta lo necesita, cuando en esta ventana se carga o se cambia la
    // seña, y cuando la seña es de hoy. A una seña de otro día que no tiene cotización y no la necesita no se le
    // agrega nada sola.
    const senaHoy=fechaS===HOY;
    if(seVe&&!campoC.dataset.modo&&!campoC.dataset.ver&&!campoC.value&&dd>0&&(conCambio||F.senaTocada||senaHoy))campoC.dataset.modo='dia';
    // De un día sin dato no hay "Dólar del día": queda sin elegir y la cotización se escribe a mano.
    if(campoC.dataset.modo==='dia'&&!campoC.dataset.fija&&dd===0){campoC.dataset.modo='';campoC.value='';}
    // El número de "Dólar del día": el que la seña ya tiene anotado como el de su día (fija) o el oficial de ese día.
    const delDia=+campoC.dataset.fija||(dd>0?dd:0);
    if(campoC.dataset.modo==='dia')campoC.value=delDia?enCampo(delDia):'';
    $('fSenCD').textContent='Dólar del día'+(delDia?' · '+enCampo(delDia):'');$('fSenCD').disabled=!delDia;
    [['fSenCD','dia'],['fSenCM','manual']].forEach(([id,m])=>{const on=campoC.dataset.modo===m;$(id).classList.toggle('on',on);$(id).setAttribute('aria-pressed',on);});
    B=montoB>0?{monto:montoB,moneda:sm,aplica:pideB.aplica,cotizacion:seVe?num(campoC.value):0}:null;
    const dS=B?repartir(tot,[B].concat(F.pagos)).det[0]:null;
    $('fSenCI').textContent=!B?'':opcS
      ?(B.cotizacion>0?'· '+junto(B.monto,sm)+' =\u00a0'+junto(aOtra(B.monto,sm,B.cotizacion),otraDe(sm))+(sm==='USD'?'. Queda anotada con la seña':'. Es el dólar del contrato')
        :(sm==='USD'?'· opcional: a cuánto se tomó el dólar':'· opcional: es el dólar del contrato')+(campoC.dataset.modo!=='manual'?sinDolar(fechaS,dd,'escribilo a mano'):''))
      :pasaS
      ?(dS.pasa>0.004?'· '+junto(dS.pasa,sm)+' pasan del total en '+enLetras(sm)+' y se descuentan de los '+enLetras(otraDe(sm))+': '+junto(dS.en,otraDe(sm)):'· la seña pasa del total en '+enLetras(sm)+'; lo que sobra se descuenta de los '+enLetras(otraDe(sm)))
      :(cruza&&B.cotizacion?'· '+junto(B.monto,sm)+' =\u00a0'+junto(aOtra(B.monto,sm,B.cotizacion),B.aplica):'· '+(sm==='USD'?'se cobró en dólares y el contrato está en pesos':'se cobró en pesos y el contrato está en dólares'));
    // Si la cuenta necesita la cotización y de ese día no hay dato del oficial, se dice: va a mano (no se usa el de otro día).
    // Mientras se busca, también se dice: el botón apagado no queda sin explicación (14/12/2026).
    if(conCambio&&!(dd>0)&&!num(campoC.value))$('fSenCI').textContent+=sinDolar(fechaS,dd,'escribila a mano');
    // Lo que va a pasar al tocar el botón, dicho antes: el contrato toma el día de la seña (la regla la aplica el
    // servidor al guardarla) y, si la ficha está en Por medir sin su seña, queda tildada también allá.
    const fB=g('fSenF'),mueve=!nuevo&&montoB>0&&!!F.fechaAntes&&/^\d{4}-\d{2}-\d{2}$/.test(fB)&&fB!==F.fechaAntes;
    $('fSenP').hidden=!mueve;
    if(mueve)$('fSenP').textContent='Al '+(S?'guardar':'registrar')+' la seña, el contrato pasa del '+fch(F.fechaAntes)+' al '+fch(fB)+', que es el día de la seña.';
    const emp=!nuevo&&!S&&F.empujarSena;
    $('fSenT').hidden=!emp;
    if(emp)$('fSenT').textContent='Al registrarla queda tildada también en el tablero ("Trajo la seña"), que hoy no la tiene.';
  }

  // 3. LA CUENTA. Con la seña registrada; en un contrato nuevo, con la que está escrita. La que se está escribiendo en
  // un contrato que ya existe no cuenta hasta que se registra, igual que el pago que todavía no se agregó.
  // La cotización de la seña va siempre, en las dos monedas: también en pesos es el dólar del contrato (14/12/2026).
  // La cuenta la usa solo si la seña se cobró en la otra moneda o pasa del total de la suya (repartir).
  const sena=nuevo?B:(S?{monto:S.monto,moneda:S.moneda,aplica:pideS.aplica,cotizacion:S.cotizacion}:null);
  const fechaS=nuevo?fechaSena():(S?(S.fecha||g('fFecha')||HOY):'');
  // dc: EL DÓLAR DEL CONTRATO, que es el de la seña (dueño, 10/12/2026). Es la cotización que la seña tiene anotada;
  // si no tiene (una seña en pesos puede no tenerla), el que el servidor tiene para el contrato mientras la seña siga
  // siendo del mismo día, o el oficial venta de ese día. 0: el contrato no tiene (sin seña, o de su día no hay dato);
  // null: se está pidiendo. Lo usan "Nuevo pago" (punto 4) y el título de "Cobros" (punto 5). En un contrato nuevo
  // ninguno de los dos está: no se pide.
  const dc=sena&&!nuevo?(sena.cotizacion>0?sena.cotizacion:(F.dolarCto>0&&fechaS===F.dolarCtoDia?F.dolarCto:dolarDe(fechaS))):0;
  const cobros=(sena?[sena]:[]).concat(F.pagos),rep=repartir(tot,cobros);
  cobros.forEach(x=>{p[x.moneda]+=x.monto;});
  const sal={USD:r(rep.falta.USD),ARS:r(rep.falta.ARS)},s=saldoTxt({tot:tot,sal:sal});
  const pon=(id,l,cls)=>{$(id).className=l.length?cls:'nada';$(id).innerHTML=l.length?l.map(pieza).join('<br>'):'—';};
  pon('rTot',partes(tot),'');pon('rCob',partes({USD:r(p.USD),ARS:r(p.ARS)}),'');
  $('rSal').className=s.cls;$('rSal').innerHTML=s.l.map(pieza).join('<br>');
  resAjustar();
  // El renglón "La seña es el 34% del total. Lo habitual: 50%, o 75% si no hay muebles" ya no está (dueño, 10/12/2026:
  // "quitamos estos mensajes de la seña; no nos interesa, la seña es la seña. Lo que sí marcamos como siempre cuando
  // hay discrepancia"). El aviso de la seña que no coincide con el tablero sigue (senaDif, más abajo).

  // 4. EL PAGO NUEVO: ¿hace falta cotización?
  if($('pComo')&&reg==='pago'){
    // Igual que la seña: pide la cotización si entra en una moneda y se descuenta de la otra (cruza), o si pasa de lo
    // que falta en su moneda mientras se debe la otra (pasa). Ahí "aplica" sigue siendo su moneda: el reparto lo hace
    // repartir() con la cotización.
    // AL CORREGIR UN PAGO (14/12/2026) la cuenta es la de ese pago: con lo que faltaba antes de él (la seña y los pagos
    // cargados antes; repartir() va en ese orden), no con lo que falta hoy. Mientras siga en su moneda, va al mismo
    // total que iba y conserva su dólar: corregirlo no cambia saldos que nadie tocó (el servidor hace lo mismo:
    // contratos.php, editar_pago). Si cambia de moneda, es como uno nuevo.
    const ed=pagoEd(),antes=ed?(sena?[sena]:[]).concat(F.pagos.slice(0,F.pagos.indexOf(ed))):cobros;
    const salA=ed?(z=>({USD:r(z.USD),ARS:r(z.ARS)}))(repartir(tot,antes).falta):sal;
    const pm=$('pComo').value.split('|')[1],misma=!!ed&&pm===(ed.moneda==='USD'?'USD':'ARS');
    const dst=misma&&(ed.aplica==='USD'||ed.aplica==='ARS')?ed.aplica:destino(pm,tot,salA),pmon=num($('pMonto').value),cruzaP=dst!==pm,pasaP=!cruzaP&&pasaDeSuMoneda(pmon,pm,tot,salA),cc=cruzaP||pasaP;
    // su propia cotización: la que se anotó al cargarlo, de antes de que los pagos fueran al dólar del contrato
    const propia=misma&&+ed.cotizacion>0&&!ed.cot_contrato?+ed.cotizacion:0;
    $('cPagC').hidden=!cc;$('cPagC').dataset.aplica=dst;
    // EL PAGO NO PIDE COTIZACIÓN: VA AL DÓLAR DEL CONTRATO, QUE ES EL DE LA SEÑA (dueño, 10/12/2026: "cuando se registra
    // un pago de no tipo seña, acá podríamos pensar que la fecha de ese pago toma el dólar de la fecha del pago. Pero
    // no: todo toma el dólar de la fecha de la seña. En contrato donde aplica, por supuesto". Y después: "ya no se
    // pide cotización del dólar para ese pago, sino que ya el dólar que se guardó cuando se puso la seña y su fecha,
    // ese es el dólar de cotización del contrato").
    // dc: ese dólar (se calculó arriba, con la cuenta). Con dc el campo no aparece: se dice a cuánto va, y el
    // servidor guarda el pago con el dólar del contrato mande lo que mande la página (contratos.php, "pago"). Sin dc
    // (el contrato no tiene seña, o de su día no hay dato) la cotización se escribe, como antes; sin seña se propone
    // la del día del pago.
    // Un pago que se corrige y tenía su propia cotización (fijaP) sigue con esa mientras se convierta en su misma
    // moneda: no se escribe, se dice cuál es. Sin dólar del contrato el campo aparece con ella, y se puede cambiar.
    const pC=$('pCot');
    const fijaP=cc&&propia>0&&dc!==0,alCto=cc&&!fijaP&&dc>0,esperando=cc&&!fijaP&&!!sena&&dc===null;
    $('pCotT').textContent=fijaP?'Dólar de este pago':(alCto||esperando?'Dólar del contrato':'Cotización del dólar para este pago');
    pC.hidden=alCto||esperando||fijaP;
    if(fijaP){pC.value=enCampo(propia);delete pC.dataset.auto;}
    else if(alCto){pC.value=enCampo(dc);pC.dataset.auto='sena';}
    else if(esperando){pC.value='';pC.dataset.auto='sena';}
    else if(cc&&document.activeElement!==pC&&(!pC.value||pC.dataset.auto)){
      const dp=sena?0:dolarDe($('pFecha').value||HOY,true);
      if(dp>0){pC.value=enCampo(dp);pC.dataset.auto='pago';}
      else if(pC.dataset.auto){pC.value='';delete pC.dataset.auto;}
    }
    if(!cc&&pC.dataset.auto){pC.value='';delete pC.dataset.auto;} // la que se puso sola se va con el campo
    const deDonde=fijaP?'· el que tiene anotado: '+enCampo(propia)+' ':alCto?'· el de la seña: '+enCampo(dc)+' ':(esperando?'· un momento… ':(cc&&pC.dataset.auto==='pago'&&pC.value?'· la del día del pago ':''));
    const pc=num($('pCot').value);
    let expl; // lo que va a pasar con ese pago, en una frase
    if(pasaP){
      const dP=pc?repartir(tot,antes.concat([{monto:pmon,moneda:pm,aplica:pm,cotizacion:pc}])).det[antes.length]:null;
      expl=dP&&dP.pasa>0.004?junto(dP.pasa,pm)+' pasan de lo que falta en '+enLetras(pm)+' y se descuentan de los '+enLetras(otraDe(pm))+': '+junto(dP.en,otraDe(pm)):'pasa de lo que falta en '+enLetras(pm)+'; lo que sobra se descuenta de los '+enLetras(otraDe(pm));
    }else expl=cc&&pmon&&pc?junto(pmon,pm)+' =\u00a0'+junto(aOtra(pmon,pm,pc),dst):(pm==='USD'?'entra en dólares y se descuenta de los pesos':'entra en pesos y se descuenta de los dólares');
    $('pCotI').textContent=deDonde+'· '+expl;
    // CON EL DÓLAR DEL CONTRATO NO HAY CAMPO QUE MOSTRAR: la aclaración va al pie del recuadro, a la izquierda del botón
    // (diseño del dueño, 11/12/2026: "Dólar del contrato: $ 1.600, el de la seña. Entra en pesos y se descuenta de los
    // dólares."). El rótulo del campo queda escrito igual, sin verse (.en-nota): "Agregar pago" sigue leyendo de ahí
    // si el pago lleva cotización. Sin dólar del contrato el campo aparece, con su rótulo, como siempre.
    const enNota=alCto||esperando||fijaP,nt=$('pNota'),Expl=expl.charAt(0).toUpperCase()+expl.slice(1);
    $('cPagC').classList.toggle('en-nota',enNota);
    nt.hidden=!enNota;
    nt.innerHTML=!enNota?'':fijaP
      ?'<b>Dólar de este pago: $\u00a0'+esc(enCampo(propia))+'</b>, el que se anotó al cargarlo. '+esc(Expl)+'.'
      :'<b>Dólar del contrato'+(alCto?': $\u00a0'+esc(enCampo(dc)):'')+'</b>'+(alCto?', el de la seña. ':'. Un momento… ')+esc(Expl)+'.';
  }

  if($('pNota')&&reg!=='pago')$('pNota').hidden=true;

  // 5. COBROS: lo que ya está registrado, un renglón por cobro, con la seña primero. En un contrato nuevo todavía no
  // hay nada registrado y la lista no se muestra.
  const d0=sena?1:0; // en rep.det la seña va primero
  let h='';
  if(!nuevo){
    // Cada renglón: qué es, el día, el detalle (cómo se pagó, la cotización, la nota), el monto y su botón. El día y
    // el detalle van en cajas aparte: en el celular el detalle baja a su propio renglón, sin un "·" colgando.
    const fila=(tp,cuando,det,m,ac)=>'<div class="pago"><span class="qf"><span class="tp">'+tp+'</span><b class="fe">'+cuando+'</b></span><span class="det">'+det+'</span><span class="m">'+m+'</span><span class="ac">'+ac+'</span></div>';
    // el detalle: sus partes, separadas por un punto medio; cambioTxt() las trae con el punto adelante
    const txt=l=>{const t=l.map(x=>String(x||'').replace(/^ · /,'')).filter(Boolean).join(' · ');return t?'<span>'+piezas(t)+'</span>':'';};
    const filas=[];
    // la seña que no tiene anotado cómo se pagó lo dice, en ámbar: es lo mismo que marca Control ("Falta cómo se pagó")
    if(S)filas.push(fila('Seña',esc(fch(S.fecha)),(S.medio?'':'<span class="aviso">Falta cómo se pagó</span>')+txt([S.medio?MEDIO[S.medio]:'',cambioTxt(sena,rep.det[0])]),plata(S.monto,S.moneda),
      reg==='sena'?'':'<button type="button" class="ic" data-sena-editar aria-label="Editar la seña">'+ICO_LAPIZ+'</button>'));
    // Cada pago lleva el lápiz, como la seña (14/12/2026): abre el recuadro para corregirlo, y ahí se quita. El que se
    // está corrigiendo no lo lleva, como la seña mientras se corrige.
    F.pagos.forEach((x,i)=>filas.push(fila('Pago',esc(fch(x.fecha)),txt([MEDIO[x.medio]||'Cobro',cambioTxt(x,rep.det[d0+i]),x.nota]),plata(x.monto,x.moneda),
      reg==='pago'&&F.pagoEd===x.id?'':'<button type="button" class="ic" data-pago-editar="'+esc(x.id)+'" aria-label="Editar este pago">'+ICO_LAPIZ+'</button>')));
    // Arriba de la lista, el resumen: cuánto va cobrado y cuánto falta. Un contrato sin total no tiene de qué decir el
    // porcentaje: dice lo que entró y "Sin total".
    const kc=cobCuenta(tot,sal,dc,rep.falta);
    h='<div class="cobros" role="group" aria-label="Cobros">'+cobResumen(kc,{USD:r(p.USD),ARS:r(p.ARS)})+'<div class="pagos">'+(filas.length?filas.join(''):'<div class="nada">Todavía no hay cobros registrados.</div>')+'</div></div>';
    if(S&&S.auto)h+='<div class="pista baja" id="fSenAuto">'+(pideS.pasa?'La seña pasa del total en '+enLetras(S.moneda)+': lo que sobra se descuenta de los '+enLetras(otraDe(S.moneda))+' con el dólar de su día':'La seña se cobró en '+enLetras(S.moneda)+' y el contrato está en '+enLetras(otraDe(S.moneda))+': va con el dólar de su día')+', '+enCampo(S.cotizacion)+'. Queda guardado con "Guardar".</div>';
    else if(S&&faltaS&&reg!=='sena')h+='<div class="pista baja" id="fSenSin">La seña necesita la cotización del dólar y del '+esc(fch(S.fecha))+' no hay dato del oficial: tocá el lápiz de la seña y escribila.</div>';
    // Un pago que pasa de lo que faltaba en su moneda y no tiene cotización: se dice cómo resolverlo. Con el lápiz se
    // guarda de nuevo y toma el dólar del contrato (o se le escribe la cotización, si el contrato no tiene dólar).
    if(F.pagos.some((x,i)=>rep.det[d0+i].sin))h+='<div class="pista baja" id="fPagSin">El pago que dice "sin cotización" pasa de lo que faltaba en su moneda. Para descontar lo que sobra del otro total, tocá su lápiz y '+(dc>0?'guardalo: toma el dólar del contrato.':'poné la cotización.')+'</div>';
  }
  $('fCobros').innerHTML=h;
  // La seña que no coincide con la del tablero (senaDif): se mira con lo guardado, así que cambia en cuanto la seña se registra.
  const cG=nuevo?null:CONTRATOS.find(x=>x.id===F.id),dif=cG?senaDif(cG):null;
  $('fSenDif').hidden=!dif;
  $('fSenDif').innerHTML=dif?'<b>La seña no coincide con el tablero.</b> '+esc(dif.txt)+' '+esc(senaPorQue(cG,dif)):'';
  // La seña ya registrada de una ficha que está en Por medir sin su tilde: la tilda "Guardar".
  $('fEmp').hidden=!(F.empujarSena&&!!S);

  // 6. EL RECUADRO: un formulario por vez. La seña mientras no esté registrada; después, "Nuevo pago" (por definición
  // la seña es una sola y al principio: no hay "otra seña"). El lápiz del renglón de la seña lo vuelve a abrir con la seña registrada.
  // Un contrato sin seña puede igual tener pagos: el link de la derecha pasa de un formulario al otro.
  $('fReg').hidden=false;
  $('regS').hidden=reg!=='sena';
  if($('regP'))$('regP').hidden=reg!=='pago';
  $('regT').textContent=reg==='sena'?(S?'Editar la seña':'Seña'):(F.pagoEd?'Editar el pago':'Nuevo pago');
  $('regN').hidden=!nuevo;
  const otro=$('regOtro');
  otro.hidden=nuevo||!!S||!!F.pagoEd;
  if(!otro.hidden)otro.textContent=reg==='sena'?'Cargar un pago sin seña':'Registrar la seña';
  $('regSB').hidden=nuevo; // en un contrato nuevo la seña no tiene botón: se registra con "Guardar"
  const ok=$('fSenOk'),qb=$('fSenQ');
  if(!ok.disabled)ok.textContent=S?'Guardar seña':'Registrar seña';
  $('fSenNo').hidden=!S;
  $('fSenQC').hidden=!S;
  if(!qb.disabled)qb.textContent=F.senaQuitar?'Sí, quitar la seña':'Quitar la seña';
  $('fSenQN').hidden=!F.senaQuitar;
  // corrigiendo un pago: "Guardar pago", "Cancelar" y "Quitar el pago" (pide confirmar), como la seña
  if($('regP')){
    const pe=reg==='pago'&&!!F.pagoEd,pok=$('pOk'),pq=$('pQ');
    if(!pok.disabled)pok.textContent=pe?'Guardar pago':'Agregar pago';
    $('pNo').hidden=!pe;
    $('pQC').hidden=!pe;
    if(!pq.disabled)pq.textContent=F.pagoQuitar?'Sí, quitar el pago':'Quitar el pago';
    $('pQN').hidden=!F.pagoQuitar;
    $('regPB').classList.toggle('con-nota',pe&&!$('pNota').hidden);
  }
  cobAjustar();pagAjustar();
}
// ============================================================
// LO QUE EL CONTRATO COMPARTE CON SU FICHA: SE CAMBIA EN LOS DOS LADOS, SIEMPRE CON CONFIRMACIÓN
// ============================================================
// (dueño, 11/12/2026: "que se pueda hacer bidireccionalmente. Siempre con confirmación. Y que el único donde no se
// pueda cambiar sea desde calendario. Pues relación de contrato y la ficha que sean los capaces de modificar".)
// Nombre, teléfono, dirección, material y pileta. Con el contrato enlazado y la ficha a la vista, lo que la persona
// cambió de eso en esta ventana viaja a la ficha al guardar. Antes de mandar nada, el pie de la ventana muestra qué
// cambia (lo que decía → lo que pasa a decir) y el botón pasa a decir "Confirmar": recién el segundo toque guarda.
// Si después de eso se toca uno de esos datos, la confirmación se quita y se vuelve a pedir con lo que haya quedado.
// Un contrato sin enlazar, o con la ficha archivada o en la papelera, no pide nada: ahí el dato es solo del contrato.
// La misma confirmación la pide el tablero al cambiar esos datos en la ficha (tablero.php, confirmar()).
const CONF_ESPERA=500; // ms: el segundo toque de un doble clic no cuenta como confirmación
const CONF_SIN={nombre:'sin nombre',telefono:'sin teléfono',direccion:'sin dirección',material:'sin material',pileta:'sin dato'};
// Qué cambió en esta ventana de lo que se comparte con la ficha: [dato, rótulo, lo que decía, lo que pasa a decir].
function compartidosCambios(d){
  if(!F||!F.key||!CARDS[F.key]||!F.abre)return [];
  // la pileta en una línea, dicha igual que en la confirmación del tablero: "Nuestra · Johnson E37", "Del cliente", "No lleva"
  const a=F.abre,l=[],pil=(b,m)=>b?(b==='no'?'No lleva':(b==='nuestra'?'Nuestra':'Del cliente')+(m?' · '+m:'')):'';
  if(d.cliente!==a.cliente)l.push(['nombre','Nombre',a.cliente,d.cliente]);
  if(d.telefono!==a.telefono)l.push(['telefono','Teléfono',a.telefono,d.telefono]);
  if(d.direccion!==a.direccion)l.push(['direccion','Dirección',a.direccion,d.direccion]);
  if(d.material!==a.material)l.push(['material','Material',a.material,d.material]);
  if(d.bacha!==a.bacha||d.bacha_modelo!==a.modelo)l.push(['pileta','Pileta',pil(a.bacha,a.modelo),pil(d.bacha,d.bacha_modelo)]);
  return l;
}
function confMostrar(l,firma){
  const e=$('fConf');if(!e)return;
  e.innerHTML='<b>Cambia también en la ficha del tablero</b><ul>'+l.map(x=>'<li><span>'+x[1]+'</span><div><i>'+esc(x[2]||CONF_SIN[x[0]])+'</i> → <b>'+esc(x[3]||CONF_SIN[x[0]])+'</b></div></li>').join('')+'</ul>';
  e.hidden=false;
  F.conf=firma;F.confAt=Date.now();
  errModal('');
}
function confQuitar(){
  if(!F)return;
  F.conf='';F.confAt=0;
  const e=$('fConf');if(e){e.hidden=true;e.innerHTML='';}
  const b=document.querySelector('#modal [data-guardar]');
  if(b&&!b.disabled)b.textContent='Guardar';
}
// Con la confirmación a la vista, si se toca uno de esos datos lo mostrado ya no es lo que se va a guardar: se quita.
function confRevisar(){
  if(!F||!F.conf||!$('fConf'))return;
  if(JSON.stringify(compartidosCambios(datosForm()))!==F.conf)confQuitar();
}
async function guardar(){
  // Lo que está escrito en el recuadro de la plata y todavía no se registró no viaja con "Guardar". Se avisa, para
  // que no se pierda sin que nadie se entere (hasta el 10/12/2026, el monto de un pago escrito y no agregado se
  // perdía en silencio). En un contrato nuevo la seña escrita sí viaja: se registra con el contrato.
  if(F.id){
    const pend=F.reg==='sena'
      ?(F.sena?(F.senaEdTocada?'Estás cambiando la seña: tocá "Guardar seña", o "Cancelar" para dejarla como estaba.':'')
              :(num($('fSen').value)>0?'Hay una seña escrita sin registrar: tocá "Registrar seña", o borrá el monto.':''))
      :F.pagoEd
        ?(pagoEscrito(pagoEd())?'Estás cambiando un pago: tocá "Guardar pago", o "Cancelar" para dejarlo como estaba.':'')
        :($('pMonto')&&num($('pMonto').value)>0?'Hay un pago escrito sin agregar: tocá "Agregar pago", o borrá el monto.':'');
    if(pend){$('fReg').scrollIntoView({block:'nearest'});throw new Error(pend);}
  }
  const d=datosForm(),id=F.id,empujar=F.empujarSena&&d.sena_monto>0,key=F.key,abrio=id?F.base:null; // con qué se abrió (baseDe)
  const nuevo=F.archivoNuevo,quitar=F.quitarArchivo&&!!F.archivo&&!nuevo;
  if(!d.cliente)throw new Error('Falta el nombre del cliente.');
  // La seña necesita la cotización (se cobró en una moneda y el contrato está en la otra, o pasa del total de su
  // moneda y lo que sobra se descuenta de la otra: 8/12/2026) y no la tiene: sin ella no hay cuenta que hacer. Se
  // pide acá, antes de mandar nada al tablero. En un contrato que ya existe se abre el recuadro de la seña, que es
  // donde se escribe.
  if(d.sena_monto>0&&!d.sena_cotizacion){
    const pide=senaPide({monto:d.sena_monto,moneda:d.sena_moneda},{USD:d.total_usd,ARS:d.total_ars});
    if(pide.cambio){
      if(id&&F.reg!=='sena')abrirSena();
      $('fReg').scrollIntoView({block:'nearest'});
      throw new Error(senaFaltaCot(pide,d.sena_moneda)+(id?' Después, "Guardar seña".':''));
    }
  }
  // Los datos que un contrato enlazado comparte con su ficha (nombre, teléfono, dirección, material y pileta) viven
  // en la ficha del tablero. Si acá se cambiaron, PRIMERO SE CONFIRMA (dueño, 11/12/2026: "siempre con
  // confirmación"): la ventana muestra qué cambia y este guardado no hace nada más; el segundo toque sigue de largo.
  // Lo que el tablero no va a tomar se dice antes de pedir la confirmación.
  const comp=compartidosCambios(d);
  if(comp.some(x=>x[0]==='pileta')&&!d.bacha)throw new Error('Elegí de quién es la pileta: la ficha del tablero ya lo tiene anotado.');
  if(comp.length){
    const firma=JSON.stringify(comp);
    if(F.conf!==firma){confMostrar(comp,firma);return {confirmar:'Confirmar'};}
    if(Date.now()-F.confAt<CONF_ESPERA)return {confirmar:'Confirmar'}; // el segundo toque de un doble clic: todavía no leyó nada
  }
  // Confirmado: van primero a la ficha (el material y la pileta, desde el 7/12/2026; el nombre, el teléfono y la
  // dirección, desde el 11/12/2026). Si el tablero no los toma (por ejemplo, falta el modelo de una pileta que ya
  // está en el taller), no se guarda nada y el error se lee en esta ventana. El tablero agrega solo el renglón del
  // material y de la pileta a la nota de la ficha y lo devuelve en "renglon". Viaja lo que la persona cambió, no lo
  // que ya estaba.
  const pasaron=[];let anotado=false,plazoPaso=false;
  if(key&&CARDS[key]&&F.abre){
    const p=key.split('-'),base={cliente_nro:p[0],sub:+p[1],desde_contrato:true};
    let pasoPileta=false;
    if(d.bacha!==F.abre.bacha||d.bacha_modelo!==F.abre.modelo){
      const j=await pedir(API_T,Object.assign({accion:'bacha',origen:d.bacha,modelo:d.bacha_modelo},base));
      F.abre.bacha=d.bacha;F.abre.modelo=d.bacha_modelo;pasoPileta=true;if(j.renglon)anotado=true;
    }
    // El nombre, el teléfono, la dirección y el material van en un solo pedido: o cambian todos o ninguno.
    const b={};
    if(d.cliente!==F.abre.cliente)b.nombre=d.cliente;
    if(d.telefono!==F.abre.telefono)b.celular=d.telefono;
    if(d.direccion!==F.abre.direccion)b.direccion=d.direccion;
    if(d.material!==F.abre.material)b.material=d.material;
    if(Object.keys(b).length){
      const j=await pedir(API_EDITAR,Object.assign({},b,base));
      if('nombre' in b){F.abre.cliente=d.cliente;pasaron.push('el nombre');}
      if('celular' in b){F.abre.telefono=d.telefono;pasaron.push('el teléfono');}
      if('direccion' in b){F.abre.direccion=d.direccion;pasaron.push('la dirección');}
      if('material' in b){F.abre.material=d.material;pasaron.push('el material');}
      if(j.renglon)anotado=true;
    }
    if(pasoPileta)pasaron.push('la pileta');
    // El plazo de entrega vive en la ficha: si acá se cambió, va a la ficha (es el mismo dato del calendario).
    if($('fPlz')&&F.abre.plazo!=null&&$('fPlz').value!==F.abre.plazo){
      await pedir(API_T,Object.assign({accion:'plazo',fecha:$('fPlz').value},base));
      F.abre.plazo=$('fPlz').value;plazoPaso=true;
    }
  }
  // Con seña, la fecha del contrato es la de la seña: si con este guardado un contrato ya cargado cambia de fecha, se dice.
  const fechaPaso=!!id&&d.sena_monto>0&&!!F.fechaAntes&&/^\d{4}-\d{2}-\d{2}$/.test(d.fecha||'')&&d.fecha!==F.fechaAntes;
  const r=await pedir(API,Object.assign({accion:id?'editar':'crear'},id?{id:id}:{},d,abrio?{base:abrio}:{}));
  let aviso='';
  // El presupuesto adjunto va después de guardar: un contrato nuevo recién ahí tiene dónde colgarlo.
  try{
    if(nuevo)await subirArchivo(r.id,nuevo);
    else if(quitar)await pedir(API_ADJ,{accion:'borrar',id:r.id});
  }catch(e){aviso=' El archivo no se pudo '+(nuevo?'subir':'quitar')+': '+e.message;}
  if(empujar){
    const p=key.split('-');
    try{await pedir(API_T,{cliente_nro:p[0],sub:+p[1],accion:'check',clave:'sena',valor:true,monto:d.sena_monto,moneda:d.sena_moneda,fecha:d.sena_fecha,solo_si_vacia:true});} // con su fecha: el calendario la muestra
    catch(e){aviso=' La seña no se pudo tildar en el tablero: '+e.message;}
  }
  // "Se retira" viaja a la ficha enlazada (si por algo no llega, se vuelve a mandar al abrir esta página: pasarRetira).
  if(key&&CARDS[key]&&!!CARDS[key].retira!==(d.retira==='si')){
    const p=key.split('-');
    try{await pedir(API_T,{cliente_nro:p[0],sub:+p[1],accion:'retira',valor:d.retira==='si'});}
    catch(e){aviso+=' No se pudo avisar al tablero que '+(d.retira==='si'?'se retira':'ya no se retira')+': '+e.message;}
  }
  // El renglón que el tablero agregó a la nota de la ficha pasa ya a la nota del contrato ("Tablero: ..."), sin
  // esperar a que la página lo levante sola. Si esto falla no se pierde nada: lo levanta al volver a cargar.
  if(anotado){
    const p=key.split('-');
    try{await pedir(API,{accion:'de_ficha',cliente_nro:p[0],sub:+p[1]});}catch(e){}
  }
  cerrarModal();
  if(/^\d{4}-\d{2}/.test(d.fecha||'')&&!llano(q).trim())mes=d.fecha.slice(0,7);
  // Qué pasó a la ficha, dicho en una frase: "El teléfono pasó…", "El nombre y el teléfono pasaron…". El renglón en la
  // nota es solo del material y de la pileta: si además cambió otro dato, se dice aparte.
  const juntar=l=>l.length>1?l.slice(0,-1).join(', ')+' y '+l[l.length-1]:l[0];
  const anotables=pasaron.filter(x=>x==='el material'||x==='la pileta');
  const paso=pasaron.length?' '+(t=>t.charAt(0).toUpperCase()+t.slice(1))(juntar(pasaron))+(pasaron.length>1?' pasaron':' pasó')+' a la ficha del tablero'
    +(anotado?(anotables.length===pasaron.length?', con su renglón en la nota.':'. El cambio de '+juntar(anotables.map(x=>x.replace(/^(el|la) /,'')))+' quedó anotado en su nota.'):'.'):'';
  // Lo que cambió en otra pantalla mientras la ventana estaba abierta y quedó (la seña, la nota, el N°): se dice. Con
  // la seña de allá, la fecha del contrato es la de esa seña: el aviso de la fecha de esta ventana ya no vale.
  const cons=(r.conservo||[]).filter(x=>x==='sena'||x==='nota'||x==='nro');
  const consTxt=cons.length?' Mientras la ventana estaba abierta, '+juntar(cons.map(x=>({sena:'la seña',nota:'la nota',nro:'el N°'})[x]))+(cons.length>1?' cambiaron':' cambió')+' en otra pantalla: '
    +(cons.includes('nota')&&r.nota_unida?(cons.length>1?'quedó lo de allá, y en la nota, también lo escrito acá.':'quedó con lo de allá y lo escrito acá.'):'quedó lo de allá.'):'';
  toast((id?'Contrato guardado.':'Contrato cargado.')+(nuevo&&!aviso?' Quedó verificado.':'')+paso+(plazoPaso?' El plazo de entrega quedó guardado en la ficha del tablero.':'')+(fechaPaso&&!cons.includes('sena')?' La fecha del contrato pasó al '+fch(d.fecha)+', el día de la seña.':'')+consTxt+aviso);
  await cargar();
  const cg=CONTRATOS.find(x=>x.id===r.id);
  if(cg&&fichaPara(cg))pedirEnlazar(cg.id);
  return r;
}

function pedirEnviar(id){
  const c=CONTRATOS.find(x=>x.id===id);if(!c)return;
  const li=(a,b)=>b?'<li><span>'+a+'</span><b>'+esc(b)+'</b></li>':'';
  let h='<h3>Cargar en Por medir</h3>';
  // (dueño, 18/11/2026) La ficha nace siempre con un código interno, tenga o no N° el contrato. El N° es un
  // dato que comparten: no se aprueba ningún presupuesto ni se toca nada de la pestaña Presupuestos.
  h+='<div class="bajada">Se crea la ficha en Por medir del tablero con estos datos, enlazada con este contrato. El total, los pagos y lo demás del contrato quedan acá.'+(c.nro&&c.presup&&c.presup.cliente&&String(c.presup.cliente).trim().toLowerCase()!==String(c.cliente||'').trim().toLowerCase()?'<br><b>Ojo:</b> el presupuesto N° '+esc(c.nro)+' figura a nombre de '+esc(c.presup.cliente)+'. Si el N° está mal, corregilo en el contrato.':'')+'</div><ul class="lista-c">'+li('N° de presupuesto',c.nro)+li('Cliente',c.cliente)+li('Teléfono',telLindo(c.telefono))+li('Dirección',c.direccion)+li('Se retira',c.retira==='si'?'Sí: la ficha nace con los tildes de una mesada que se retira':'')+li('Material',c.material)+li('Pileta',bachaTxt(c))+li('Medición',fch(c.medicion))+li('Seña',c.sena?plata(c.sena.monto,c.sena.moneda):'')+'</ul>';
  h+='<div class="m-err" id="mErr" hidden></div><div class="btns"><button type="button" data-cerrar>Cancelar</button><button type="button" class="ok" data-foco data-confirmar-enviar="'+esc(c.id)+'">Cargar en Por medir</button></div>';
  abrirModal(h,true,false);
}
async function enviar(id){
  const c=CONTRATOS.find(x=>x.id===id);if(!c)return;
  // "Cargar en Por medir" crea una ficha nueva en Por medir, con código interno, y la deja enlazada (dueño,
  // 18/11/2026). Nunca enlaza sola con una ficha que ya existe: eso es otro botón ("Enlazar con el tablero"),
  // que muestra de quién es antes de confirmar.
  let nro,sub;const yaEstaba=false;
  const r=await pedir(API_CARGAR,{contrato:c.id,nombre:c.cliente,celular:telLindo(c.telefono),direccion:c.direccion,material:c.material});
  nro=r.cliente_nro;sub=r.sub;
  // el servidor ya la dejó enlazada; si por algo no pudo, se enlaza acá
  if(!r.enlazado)await pedir(API,{accion:'enlazar',id:c.id,cliente_nro:nro,sub:sub});
  // Lo que sigue completa la ficha nueva. Si algo falla, el enlace queda y se avisa qué faltó.
  const falto=[];
  if(!yaEstaba){
    const base={cliente_nro:nro,sub:sub};
    if(c.bacha)await pedir(API_T,Object.assign({accion:'bacha',origen:c.bacha,modelo:c.bacha_modelo},base)).catch(()=>falto.push('la pileta'));
    if(c.medicion)await pedir(API_T,Object.assign({accion:'fecha',fecha:c.medicion},base)).catch(()=>falto.push('la fecha de medición'));
    if(c.sena)await pedir(API_T,Object.assign({accion:'check',clave:'sena',valor:true,monto:c.sena.monto,moneda:c.sena.moneda,fecha:c.sena.fecha||''},base)).catch(()=>falto.push('la seña'));
  }
  cerrarModal();
  toast(yaEstaba?'Ya estaba en el tablero: quedó enlazada con el tablero y el calendario.':('Cargada en Por medir: quedó enlazada con el tablero y el calendario.'+(falto.length?' Faltó copiar '+falto.join(', ')+': cargalo en el tablero.':'')));
  await cargar();
}
// La obra de este contrato ya está en el tablero (mismo N° de presupuesto o mismo teléfono):
// se enlaza con esa ficha. En el tablero no se crea ni se cambia nada.
function pedirEnlazar(id){
  const c=CONTRATOS.find(x=>x.id===id),fp=fichaPara(c);
  if(!c||!fp)return;
  const k=fp.k,li=(a,b)=>b?'<li><span>'+a+'</span><b>'+esc(b)+'</b></li>':'',d=etapaDet(k);
  abrirModal('<h3>Enlazar con el tablero</h3><div class="bajada">'+(fp.por==='tel'?'En el tablero hay una obra con el <b>mismo teléfono</b> que este contrato. Fijate que sea la misma.':'El presupuesto <b>N° '+esc(c.nro)+'</b> ya está cargado en el tablero.')+' Al enlazarlo, este contrato muestra la etapa de esa obra y queda conectado con el tablero y el calendario. En el tablero no se crea ni se cambia nada.</div>'
    +'<ul class="lista-c">'+li('Obra',obraTxt(k))+li('Cliente',k.nombre)+li('Teléfono',telLindo(k.celular))+li('Dirección',k.direccion)+li('Etapa',(ETAPAS[k.etapa]||k.etapa)+(d.t?' · '+d.t:''))+li('Material',k.material)+'</ul>'
    +'<div class="m-err" id="mErr" hidden></div><div class="btns"><button type="button" data-cerrar>Ahora no</button><button type="button" class="ok" data-foco data-confirmar-enlazar="'+esc(c.id)+'">Enlazar con el tablero</button></div>',true,false);
}
async function enlazar(id){
  const c=CONTRATOS.find(x=>x.id===id),fp=fichaPara(c);
  if(!c||!fp)throw new Error('Esa obra ya no está en el tablero. Actualizá la página.');
  await pedir(API,{accion:'enlazar',id:c.id,cliente_nro:fp.k.cliente_nro,sub:fp.k.sub});
  cerrarModal();
  toast('Enlazado con el tablero y el calendario.');
  await cargar();
}
// Desenlazar: el contrato deja de estar unido a su ficha. No se borra nada en ningún lado.
function pedirDesenlazar(id){
  const c=CONTRATOS.find(x=>x.id===id);
  if(!c||!c.enlace)return;
  const k=cardDe(c),v=ver(c);
  abrirModal('<h3>Desenlazar del tablero</h3><div class="bajada">El contrato de <b>'+esc(v.cliente)+'</b> deja de estar unido a '+(k?'su ficha del tablero ('+esc(obraTxt(k))+', en '+esc(ETAPAS[k.etapa]||k.etapa)+')':esc(fichaIda(c))+' que ya no está en el tablero')+'.<br><br><b>No se borra nada:</b> el contrato queda suelto, con su total y sus pagos'+(k?', y la ficha sigue en el tablero y en el calendario':'')+'. Después se puede volver a enlazar.</div>'
    +'<div class="m-err" id="mErr" hidden></div><div class="btns"><button type="button" data-cerrar data-foco>Cancelar</button><button type="button" class="ok" data-confirmar-desenlazar="'+esc(c.id)+'">Desenlazar</button></div>',true,false);
}
async function desenlazar(id){
  // lo operativo que venía de la ficha (cliente, teléfono, dirección, material) queda copiado en el contrato
  const c=CONTRATOS.find(x=>x.id===id),k=c?cardDe(c):null;
  if(c&&k){
    const v=ver(c);
    await pedir(API,{accion:'editar',id:c.id,nro:c.nro,fecha:c.fecha,cliente:v.cliente,telefono:telLindo(v.telefono),direccion:v.direccion,vendedor:c.vendedor,procedencia:c.procedencia,
      contrato:c.contrato,material:v.material,medidas:c.medidas,total_usd:c.total_usd,total_ars:c.total_ars,
      sena_monto:v.sena?v.sena.monto:0,sena_moneda:v.sena?v.sena.moneda:'ARS',sena_fecha:v.sena?v.sena.fecha:'',sena_cotizacion:(v.sena&&v.sena.cotizacion)||'',sena_aplica:(v.sena&&v.sena.aplica)||'',
      // (cómo se pagó la seña no viaja: el servidor conserva el que el contrato ya tiene)
      factura:c.factura,muebles:c.muebles,bacha:v.bacha,bacha_modelo:conModelo(v.bacha)?v.bacha_modelo:'',medicion:c.medicion,nota:c.nota,
      base:baseDe(c)}).catch(()=>{}); // si la seña, la nota o el N° cambiaron después de cargar la página, quedan como están guardados
  }
  await pedir(API,{accion:'desenlazar',id:id});
  cerrarModal();
  toast('Desenlazado. El contrato quedó suelto; no se borró nada.');
  await cargar();
}
// --- los puntitos de cada renglón ---
let menuDe='',menuAt=0;
function cerrarMenu(){
  if(!menuDe)return;
  menuDe='';$('menu').hidden=true;
  document.querySelectorAll('.mas[aria-expanded="true"]').forEach(b=>b.setAttribute('aria-expanded','false'));
}
function abrirMenu(btn){
  const id=btn.dataset.menu,c=CONTRATOS.find(x=>x.id===id);
  if(!c||menuDe===id){cerrarMenu();return;}
  cerrarMenu();
  const v=ver(c),tel=telDigitos(v.telefono)||String(v.telefono||'').trim();
  const it=(que,txt,valor)=>'<button type="button" role="menuitem" data-copiar="'+que+'"'+(valor?' data-valor="'+esc(valor)+'"':' disabled')+'>'+txt+'<small>'+esc(valor||'no tiene')+'</small></button>';
  const m=$('menu');
  m.innerHTML=it('nro','Copiar N° de presupuesto',c.nro)+it('tel','Copiar teléfono',tel)+it('dir','Copiar dirección',v.direccion)
    +(EDITA?'<div class="sep"></div><button type="button" role="menuitem" data-menu-desenlazar="'+esc(id)+'"'+(c.enlace?'':' disabled')+'>Desenlazar del tablero<small>'+(c.enlace?'no borra nada':'no está enlazado')+'</small></button>'
    +'<button type="button" role="menuitem" class="pel" data-menu-borrar="'+esc(id)+'">Borrar contrato</button>':'');
  m.hidden=false;menuDe=id;btn.setAttribute('aria-expanded','true');
  // debajo del botón, pegado a su borde derecho; si no entra abajo, arriba
  const r=btn.getBoundingClientRect(),w=m.offsetWidth,h=m.offsetHeight;
  m.style.left=Math.max(8,Math.min(r.right-w,window.innerWidth-w-8))+'px';
  m.style.top=(r.bottom+h+8>window.innerHeight&&r.top-h-6>0?r.top-h-6:r.bottom+6)+'px';
  menuAt=Date.now();
  const f=m.querySelector('button:not(:disabled)');if(f)f.focus({preventScroll:true});
}
const COPIADO={nro:'N° de presupuesto copiado',tel:'Teléfono copiado',dir:'Dirección copiada'};
async function copiar(txt,que){
  try{await navigator.clipboard.writeText(txt);}
  catch(e){ // navegadores viejos o sin permiso: el camino de antes
    const ta=document.createElement('textarea');ta.value=txt;ta.setAttribute('readonly','');ta.style.cssText='position:fixed;top:0;left:0;opacity:0';
    document.body.appendChild(ta);ta.select();
    let ok=false;try{ok=document.execCommand('copy');}catch(x){}
    ta.remove();
    if(!ok){toast('No se pudo copiar. El dato es: '+txt);return;}
  }
  toast(COPIADO[que]+': '+txt);
}

// Borrar un contrato: va a la papelera y se puede recuperar durante 30 días. Si está enlazado con
// una ficha que sigue en el tablero, la ficha va a la papelera del tablero (regla del dueño,
// 16/11/2026: enlazados, se borra en los dos lados). Restaurar trae de vuelta a los dos.
function pedirBorrar(id){
  const c=CONTRATOS.find(x=>x.id===(id||(F&&F.id)));if(!c)return;
  id=c.id;
  const k=cardDe(c),nAdj=k&&k.adjuntos?k.adjuntos.length:0;
  if(c.enlace&&!k&&(!TABLERO_OK||c.ficha==='viva')){toast('No se pudo leer el tablero. Actualizá la página antes de borrar: este contrato tiene una ficha enlazada.');return;}
  abrirModal('<h3>Borrar contrato</h3><div class="bajada">El contrato de <b>'+esc(ver(c).cliente)+'</b> va a la papelera, con sus pagos'+(c.archivo?' y su presupuesto adjunto':'')+'.'
    +(k?'<br><br><b>También sale del tablero su ficha</b> ('+esc(obraTxt(k))+', en '+esc(ETAPAS[k.etapa]||k.etapa)+'), con sus tildes, fechas y datos'+(nAdj?', y '+(nAdj===1?'su archivo adjunto':'sus '+nAdj+' archivos adjuntos'):'')+'.'
      :(c.enlace?'<br>La ficha del tablero ya no está (archivada o borrada): no se toca nada más.':''))
    +'<br><br>'+(c.prueba?'Es un renglón de prueba: se borra de verdad, sin papelera.':'Se puede recuperar durante 30 días desde "Papelera". Después se borra de verdad.')+'</div><div class="m-err" id="mErr" hidden></div><div class="btns"><button type="button" data-cerrar data-foco>Cancelar</button><button type="button" class="ok peligro" data-confirmar-borrar="'+esc(id)+'">'+(k?'Borrar contrato y ficha':'Borrar')+'</button></div>',true,false);
}
async function borrarContrato(id){
  const c=CONTRATOS.find(x=>x.id===id);if(!c)return;
  const k=cardDe(c);
  if(c.enlace&&!k&&(!TABLERO_OK||c.ficha==='viva'))throw new Error('No se pudo leer el tablero. Actualizá la página antes de borrar.');
  // primero la ficha del tablero: si eso falla, el contrato no se toca
  if(k){
    const base={cliente_nro:k.cliente_nro,sub:k.sub};
    if(c.prueba){ // los de prueba no pasan por la papelera
      await pedir(API_T,Object.assign({accion:'borrar'},base));
      if(k.manual)await pedir(API_DEL,Object.assign({desde_tablero:true},base));
      else await pedir('/calculadora/api/state.php',Object.assign({nuevo_estado:'enviado',desde_tablero:true},base));
    }else await pedir(API_PAP_T,Object.assign({accion:'tirar'},base));
  }
  await pedir(API,{accion:'borrar',id:id});
  cerrarModal();
  toast(c.prueba?'Renglón de prueba borrado.':(k?'Contrato y ficha en la papelera. Se pueden recuperar 30 días.':'Contrato en la papelera. Se puede recuperar 30 días.'));
  await cargar();
}
// Papelera de contratos: los borrados en los últimos 30 días, con el botón para recuperarlos.
// --- obras en el tablero sin contrato ---
// solo: la clave de una ficha. Es cuando se llega buscando el contrato de esa obra (desde el calendario, "Ir a la
// ficha · Relación-Contrato") y resulta que no tiene: la ventana trae esa sola obra, con su botón para crearlo.
function pedirSinContrato(solo){
  const l=sinContrato().filter(k=>!solo||k.key===solo);
  const filas=l.map(k=>'<div class="pap-f"><div><b>'+esc(k.nombre||'Sin nombre')+(k.manual?'':' · '+esc(k.key))+'</b><small>'+[esc(ETAPAS[k.etapa]||k.etapa),esc(k.material)].filter(Boolean).join(' · ')+'</small></div><button type="button" class="btn chico" data-crear-de="'+esc(k.key)+'">Crear contrato</button></div>').join('');
  abrirModal('<h3>'+(solo?'Esta obra todavía no tiene contrato':'Obras en el tablero sin contrato')+'</h3><div class="bajada">'+(filas?(solo?'':'Cada obra del tablero tendría que tener su contrato acá. ')+'Al crearlo queda enlazado, con el cliente, el teléfono, la dirección, el material y la seña que ya están en la ficha. Después se le cargan el total y los pagos.':'Todas las obras del tablero tienen su contrato.')+'</div>'+(filas?'<div class="pap">'+filas+'</div>':'')
    +'<div class="m-err" id="mErr" hidden></div><div class="btns">'+(l.length>1?'<button type="button" class="izq-n" data-crear-todos>Crear los '+l.length+'</button>':'')+'<button type="button" data-cerrar data-foco>Cerrar</button></div>',false,false);
}
// El contrato de una ficha: nace enlazado. Lo operativo lo sigue mandando el tablero.
function crearDeFicha(k){
  return pedir(API,{accion:'crear',cliente:k.nombre||'Sin nombre',telefono:telLindo(k.celular),direccion:k.direccion,material:k.material,
    nro:k.manual?'':k.cliente_nro+(k.sub>1?'-'+k.sub:''),fecha:HOY,bacha:k.bacha,bacha_modelo:conModelo(k.bacha)?k.bacha_modelo:'',
    retira:k.retira?'si':'', // la ficha ya se retiraba: su contrato nuevo lo dice, así no se lo saca
    // la seña de la ficha, con su día: es el que marca el día del contrato (dueño, 9/12/2026)
    sena_monto:k.sena?k.sena.monto:0,sena_moneda:k.sena?k.sena.moneda:'ARS',sena_fecha:(k.sena&&k.sena_fecha)||'',enlace:{cliente_nro:k.cliente_nro,sub:k.sub}});
}
async function crearUno(key){
  const k=CARDS[key];
  if(!k)throw new Error('Esa obra ya no está en el tablero. Actualizá la página.');
  const r=await crearDeFicha(k);
  if(!llano(q).trim())mes=HOY.slice(0,7);
  await cargar();
  toast('Contrato creado y enlazado. Falta cargarle el total.');
  abrirFicha(r.id);
}
async function crearTodos(){
  const l=sinContrato();let ok=0,mal='';
  for(const k of l){try{await crearDeFicha(k);ok++;}catch(e){mal=e.message;}}
  cerrarModal();
  if(!llano(q).trim())mes=HOY.slice(0,7);
  await cargar();
  toast((ok===1?'Se creó 1 contrato.':'Se crearon '+ok+' contratos.')+(mal?' Alguno no se pudo: '+mal:'')+' Quedaron con fecha de hoy.');
}
async function pedirPapelera(){
  let j;
  try{j=await pedir(API+'?papelera=1');}catch(e){toast(e.message);return;}
  const filas=j.contratos.map(c=>{
    const n=cuentas(c,c),tot=partes(n.tot).join(' + ');
    return '<div class="pap-f"><div><b>'+esc(c.cliente)+(c.nro?' · N° '+esc(c.nro):'')+'</b><small>'+[tot?'Total '+tot:'',(c.pagos.length+(c.sena?1:0))?((c.pagos.length+(c.sena?1:0))===1?'1 cobro':(c.pagos.length+(c.sena?1:0))+' cobros'):'',c.archivo?'presupuesto adjunto':'',c.enlace?'enlazado con '+esc(c.enlace.cliente_nro+'-'+c.enlace.sub):''].filter(Boolean).join(' · ')+'</small><small>Borrado el '+esc(fch(c.borrado))+' · '+(c.quedan<=0?'se borra hoy':(c.quedan===1?'queda 1 día':'quedan '+c.quedan+' días'))+'</small></div><button type="button" class="btn chico" data-restaurar="'+esc(c.id)+'">Restaurar</button></div>';
  }).join('');
  abrirModal('<h3>Papelera</h3><div class="bajada">'+(filas?'Contratos borrados. Se pueden recuperar durante '+j.dias+' días; después se borran de verdad. Si el contrato estaba enlazado con una ficha que también está en la papelera del tablero, vuelven los dos.':'La papelera está vacía.')+'</div>'+(filas?'<div class="pap">'+filas+'</div>':'')
    +'<div class="m-err" id="mErr" hidden></div><div class="btns"><button type="button" data-cerrar data-foco>Cerrar</button></div>',false,false);
}
async function restaurar(id){
  const r=await pedir(API,{accion:'restaurar',id:id});
  // su ficha del tablero, si se había ido con él
  let conFicha=false;
  if(r.enlace){
    try{await pedir(API_PAP_T,{accion:'restaurar',cliente_nro:r.enlace.cliente_nro,sub:r.enlace.sub});conFicha=true;}catch(e){}
  }
  toast('Contrato restaurado'+(conFicha?', con su ficha del tablero.':'.'));
  await cargar();
  if(EN_PAPELERA)await pedirPapelera();else cerrarModal();
}
async function borrarPrueba(){
  const r=await pedir(API,{accion:'borrar_prueba'});
  // las fichas que se habían cargado en el tablero desde esos renglones también se van
  for(const e of (r.enlaces||[])){
    try{await pedir(API_T,{cliente_nro:e.cliente_nro,sub:e.sub,accion:'borrar'});await pedir(API_DEL,{cliente_nro:e.cliente_nro,sub:e.sub,desde_tablero:true});}catch(x){}
  }
  cerrarModal();toast('Renglones de prueba borrados.');await cargar();
}

document.addEventListener('click',ev=>{
  const t=ev.target;
  // la foto en grande: mientras está abierta, los toques son suyos
  if(visor){
    const bi=t.closest('[data-visor-ir]');
    if(bi){irVisor(+bi.dataset.visorIr);return;}
    if(t.closest('[data-visor-cerrar]')||t===$('visorBg')){cerrarVisor();return;}
    return;
  }
  const bf=t.closest('[data-foto]');
  if(bf){abrirVisor(bf.dataset.de,bf.dataset.foto);return;}
  // los puntitos: abrir, elegir una acción, o cerrar al tocar afuera
  const bm=t.closest('[data-menu]');
  if(bm){abrirMenu(bm);return;}
  const bc=t.closest('#menu [data-copiar]');
  if(bc){const v=bc.dataset.valor,q2=bc.dataset.copiar;cerrarMenu();if(v)copiar(v,q2);return;}
  const bd=t.closest('#menu [data-menu-desenlazar]');
  if(bd){const idd=bd.dataset.menuDesenlazar;cerrarMenu();pedirDesenlazar(idd);return;}
  const bb=t.closest('#menu [data-menu-borrar]');
  if(bb){const idb=bb.dataset.menuBorrar;cerrarMenu();pedirBorrar(idb);return;}
  if(menuDe){cerrarMenu();if(!t.closest('.modal'))return;}
  if(t.closest('[data-nuevo]')){abrirFicha('');return;}
  if(t.closest('[data-ir-mes]')){mes=t.closest('[data-ir-mes]').dataset.irMes;dibujar();return;}
  // los filtros: el botón abre y cierra el panel; adentro, cada opción cambia la planilla sin cerrarlo
  if(t.closest('#fBtn')){abrirFiltros(!fAbierto,true);return;}
  if(t.closest('[data-f-cerrar]')){abrirFiltros(false,true);return;}
  if(t.closest('[data-filtro]')){filtro=t.closest('[data-filtro]').dataset.filtro;dibujar();return;}
  if(t.closest('[data-fetapa]')){fEtapa=t.closest('[data-fetapa]').dataset.fetapa;dibujar();return;}
  if(t.closest('[data-fproc]')){fProc=t.closest('[data-fproc]').dataset.fproc;dibujar();return;}
  if(t.closest('[data-quitar]')){
    const qq=t.closest('[data-quitar]').dataset.quitar,enPanel=!!t.closest('#fPanel');
    if(qq==='filtro'||qq==='todo')filtro='todos';
    if(qq==='etapa'||qq==='todo')fEtapa='';
    if(qq==='proc'||qq==='todo')fProc='';
    dibujar();
    // la pastilla que se tocó ya no está: el foco queda en "Filtros" (o, con el panel abierto, en lo que quedó elegido)
    if(!enPanel&&$('fBtn')&&!$('filtros').contains(document.activeElement))$('fBtn').focus({preventScroll:true});
    return;
  }
  if(fAbierto&&!t.closest('#fPanel'))abrirFiltros(false); // tocar afuera lo cierra (y el toque sigue su camino)
  if(t.closest('[data-orden]')){const k=t.closest('[data-orden]').dataset.orden;if(orden===k)ordenAsc=!ordenAsc;else{orden=k;ordenAsc=k==='cliente';}dibujar();return;}
  if(t.closest('[data-prueba]')){const b=t.closest('[data-prueba]');conBoton(b,async()=>{try{await pedir(API,{accion:'prueba'});toast('Se cargaron 3 renglones de prueba.');await cargar();}catch(e){toast(e.message);throw e;}});return;}
  if(t.closest('[data-borrar-prueba]')){
    abrirModal('<h3>Borrar los de prueba</h3><div class="bajada">Se borran los renglones marcados PRUEBA. Si alguno se cargó en el tablero, esa ficha de prueba también se borra.</div><div class="m-err" id="mErr" hidden></div><div class="btns"><button type="button" data-cerrar>Cancelar</button><button type="button" class="ok peligro" data-confirmar-prueba>Borrar</button></div>',true,false);
    return;
  }
  let b;
  if((b=t.closest('[data-confirmar-prueba]'))){conBoton(b,borrarPrueba);return;}
  if(t.closest('[data-papelera]')){pedirPapelera();return;}
  if(t.closest('[data-sin-contrato]')){pedirSinContrato();return;}
  if((b=t.closest('[data-crear-de]'))){conBoton(b,()=>crearUno(b.dataset.crearDe));return;}
  if((b=t.closest('[data-crear-todos]'))){conBoton(b,crearTodos);return;}
  if((b=t.closest('[data-restaurar]'))){conBoton(b,()=>restaurar(b.dataset.restaurar));return;}
  if((b=t.closest('[data-enviar]'))){pedirEnviar(b.dataset.enviar);return;}
  if((b=t.closest('[data-enlazar]'))){pedirEnlazar(b.dataset.enlazar);return;}
  if((b=t.closest('[data-confirmar-enlazar]'))){conBoton(b,()=>enlazar(b.dataset.confirmarEnlazar));return;}
  if((b=t.closest('[data-desenlazar]'))){pedirDesenlazar(b.dataset.desenlazar);return;}
  if((b=t.closest('[data-confirmar-desenlazar]'))){conBoton(b,()=>desenlazar(b.dataset.confirmarDesenlazar));return;}
  if((b=t.closest('[data-confirmar-enviar]'))){conBoton(b,()=>enviar(b.dataset.confirmarEnviar));return;}
  if((b=t.closest('[data-confirmar-borrar]'))){conBoton(b,()=>borrarContrato(b.dataset.confirmarBorrar));return;}
  if(t.closest('[data-cerrar]')){cerrarModal();return;}
  if((b=t.closest('[data-guardar]'))){conBoton(b,guardar);return;}
  if(t.closest('[data-borrar]')){pedirBorrar('');return;}
  if(t.closest('[data-elegir-archivo]')){$('fArchivo').click();return;}
  if(t.closest('[data-quitar-archivo]')&&F){if(F.archivoNuevo)F.archivoNuevo=null;else F.quitarArchivo=true;$('fArchivo').value='';pintarPres();return;}
  if((b=t.closest('[data-cot-modo]'))&&F){
    // Los dos caminos de la cotización de la seña. "Dólar del día" pone el oficial del día de la seña; "Manual" deja escribirla.
    const campo=$('fSenC'),modo=b.dataset.cotModo,dd=dolarDe(fechaSena(),true);
    if(modo===campo.dataset.modo){if(modo==='manual'){campo.focus();campo.select();}return;} // el que ya está elegido no cambia nada
    if(modo==='dia'&&!(dd>0))return;
    campo.dataset.modo=modo;F.senaEdTocada=true;
    delete campo.dataset.fija;delete campo.dataset.ver; // al elegir "Dólar del día" se toma el del día de la seña; en "Manual" manda lo que se escriba
    if(modo==='dia')campo.value=enCampo(dd);
    pintarPagos();
    if(modo==='manual'){campo.focus();campo.select();}
    return;
  }
  // La seña: registrarla o guardarla corregida, cancelar, quitarla (pide confirmar en el mismo lugar) y abrirla para corregir.
  if((b=t.closest('[data-sena-ok]'))&&F&&F.id){conBotonReg(b,registrarSena);return;}
  if(t.closest('[data-sena-cancelar]')&&F&&F.sena){cerrarSena();return;}
  if((b=t.closest('[data-sena-quitar]'))&&F&&F.id&&F.sena){
    if(!F.senaQuitar){F.senaQuitar=true;pintarPagos();return;}
    conBotonReg(b,quitarSena);
    return;
  }
  if(t.closest('[data-sena-quitar-no]')&&F){F.senaQuitar=false;pintarPagos();return;}
  if(t.closest('[data-sena-editar]')&&F&&F.id&&F.sena){abrirSena();$('fReg').scrollIntoView({block:'nearest'});if(!matchMedia('(pointer:coarse)').matches){$('fSen').focus();$('fSen').select();}return;}
  // Un contrato sin seña: el recuadro pasa de la seña al pago y vuelve. Lo escrito en el que se deja no queda dando vueltas.
  if(t.closest('[data-reg-otro]')&&F&&F.id&&!F.sena){
    regError('');
    if(F.reg==='sena'){$('fSen').value='';F.reg='pago';F.senaTocada=false;F.senaEdTocada=false;pintarPagos();}
    else{if($('pMonto'))$('pMonto').value='';abrirSena();}
    return;
  }
  // Un pago: el lápiz lo abre para corregirlo; "Cancelar" lo deja como estaba; "Quitar el pago" pide confirmar en el mismo lugar.
  if((b=t.closest('[data-pago-editar]'))&&F&&F.id){
    abrirPago(b.dataset.pagoEditar);
    $('fReg').scrollIntoView({block:'nearest'});
    if(!matchMedia('(pointer:coarse)').matches&&$('pMonto')){$('pMonto').focus();$('pMonto').select();}
    return;
  }
  if(t.closest('[data-pago-cancelar]')&&F&&F.pagoEd){cerrarPago();return;}
  if((b=t.closest('[data-pago-quitar]'))&&F&&F.id&&F.pagoEd){
    if(!F.pagoQuitar){F.pagoQuitar=true;pintarPagos();return;}
    const pid=F.pagoEd;
    conBotonReg(b,async()=>{
      await pedir(API,{accion:'borrar_pago',id:F.id,pago_id:pid});
      F.pagos=F.pagos.filter(x=>x.id!==pid);
      const c=CONTRATOS.find(x=>x.id===F.id);if(c)c.pagos=F.pagos.slice();
      pagoLimpiar();pintarPagos();dibujar();toast('Pago quitado.');
    });
    return;
  }
  if(t.closest('[data-pago-quitar-no]')&&F){F.pagoQuitar=false;pintarPagos();return;}
  // "Agregar pago" y, corrigiendo uno, "Guardar pago": se guarda en el momento.
  if((b=t.closest('[data-pago]'))){
    conBotonReg(b,async()=>{
      const m=num($('pMonto').value),como=$('pComo').value.split('|'),ed=pagoEd();
      if(F.pagoEd&&!ed)throw new Error('Ese pago ya no está. Cerrá la ventana y volvé a abrirla.');
      if(!m)throw new Error('Cargá el monto del pago.');
      const conCambio=!$('cPagC').hidden,cot=conCambio?num($('pCot').value):0;
      if(conCambio&&!cot)throw new Error('Poné la cotización del dólar de ese pago.');
      const cuerpo=Object.assign({accion:ed?'editar_pago':'pago',id:F.id,monto:m,moneda:como[1],medio:como[0],fecha:$('pFecha').value},conCambio?{cotizacion:cot,aplica:$('cPagC').dataset.aplica}:{});
      if(ed){
        // nada distinto de lo guardado (ni lo escrito ni la cotización que va a llevar): no hay nada que guardar
        const mo=ed.moneda==='USD'?'USD':'ARS';
        if(!pagoEscrito(ed)&&(!conCambio||(Math.abs(cot-(+ed.cotizacion||0))<0.005&&cuerpo.aplica===(ed.aplica||mo)))){cerrarPago();return;}
        // con qué datos se abrió: si mientras tanto cambió en otra pantalla, el servidor no lo pisa
        cuerpo.pago_id=ed.id;cuerpo.antes={fecha:String(ed.fecha||''),monto:+ed.monto||0,moneda:mo,medio:String(ed.medio||'')};
        if(!cuerpo.fecha)throw new Error('Poné la fecha del pago.');
      }
      await pedir(API,cuerpo);
      const a=await pedir(API);CONTRATOS=a.contratos;
      const c=CONTRATOS.find(x=>x.id===F.id);if(c)F.pagos=(c.pagos||[]).slice();
      if(ed){pagoLimpiar();pintarPagos();dibujar();toast('Pago guardado.');return;}
      $('pMonto').value='';$('pCot').value='';delete $('pCot').dataset.auto;pintarPagos();dibujar();
    });
    return;
  }
  if((b=t.closest('.opc button'))&&F){
    if(F.conf)setTimeout(confRevisar,0); // de quién es la pileta, con la confirmación a la vista
    const campo=b.parentElement.dataset.opc,v=b.dataset.v,previo=F[campo];
    F[campo]=F[campo]===v?'':v; // tocar de nuevo lo deja sin marcar
    b.parentElement.querySelectorAll('button').forEach(x=>{const on=x.dataset.v===F[campo];x.classList.toggle('on',on);x.setAttribute('aria-pressed',on);});
    if(campo==='bacha'){
      // Cada pileta tiene su modelo: al cambiar de quién es no se arrastra el modelo de la otra, y si se vuelve
      // atrás vuelve el que estaba escrito (un toque equivocado no borra nada).
      if(conModelo(previo))F.modelos[previo]=$('fModelo').value;
      if(conModelo(F.bacha))$('fModelo').value=F.modelos[F.bacha]||'';
      $('cModelo').hidden=!conModelo(F.bacha);$('fModeloI').hidden=F.bacha!=='cliente';
    }
    return;
  }
  if(t===$('modalBg')&&!protegida){cerrarModal();return;}
  if(t.closest('a'))return;
  const f=t.closest('.fila');
  if(f)abrirFicha(f.dataset.id);
});
// Recién abierto no lo cierra el scroll: en el celular la página puede venir todavía en movimiento.
window.addEventListener('scroll',()=>{if(Date.now()-menuAt>350)cerrarMenu();},true);
window.addEventListener('resize',cerrarMenu);
document.addEventListener('keydown',ev=>{
  if(visor){ // con la foto abierta: Escape la cierra (el contrato queda), y las flechas pasan a la otra
    if(ev.key==='Escape')cerrarVisor();else if(ev.key==='ArrowLeft')irVisor(-1);else if(ev.key==='ArrowRight')irVisor(1);
    return;
  }
  if(ev.key==='Escape'&&menuDe){const b=document.querySelector('.mas[aria-expanded="true"]');cerrarMenu();if(b)b.focus();return;}
  // los filtros: Escape cierra el panel; las flechas pasan de una opción a otra, también de columna
  if(fAbierto&&!$('modalBg').classList.contains('show')){
    if(ev.key==='Escape'){abrirFiltros(false,true);return;}
    const o=ev.target.closest&&ev.target.closest('.f-op');
    if(o&&['ArrowDown','ArrowUp','ArrowLeft','ArrowRight','Home','End'].indexOf(ev.key)>=0){
      ev.preventDefault();
      const col=o.parentElement,cols=[...$('fPanel').querySelectorAll('.f-col')],ops=[...col.querySelectorAll('.f-op')],i=ops.indexOf(o);
      let d=null;
      if(ev.key==='ArrowDown')d=ops[i+1]||ops[0];
      else if(ev.key==='ArrowUp')d=ops[i-1]||ops[ops.length-1];
      else if(ev.key==='Home')d=ops[0];
      else if(ev.key==='End')d=ops[ops.length-1];
      else{const c2=cols[cols.indexOf(col)+(ev.key==='ArrowRight'?1:-1)];if(c2){const l=[...c2.querySelectorAll('.f-op')];d=l[Math.min(i,l.length-1)];}}
      if(d)d.focus();
      return;
    }
  }
  if(ev.key==='Escape'&&$('modalBg').classList.contains('show')&&!protegida){cerrarModal();return;}
  if((ev.key==='Enter'||ev.key===' ')&&ev.target.classList&&ev.target.classList.contains('fila')){ev.preventDefault();abrirFicha(ev.target.dataset.id);}
});
$('modal').addEventListener('input',ev=>{
  const id=ev.target.id;
  if(F&&F.conf)setTimeout(confRevisar,0); // se tocó algo con la confirmación a la vista: si era uno de esos datos, se quita
  if(id==='fNota'){crecerNota();return;}
  if(id==='fNro'){buscarNro();return;}
  if(MONTOS[id])conMiles(ev.target,ev);
  if(id==='fSenC'){ev.target.dataset.modo='manual';delete ev.target.dataset.fija;delete ev.target.dataset.ver;} // lo que escribe la persona es Manual, también si lo deja vacío
  if(id==='pCot')delete ev.target.dataset.auto; // la cotización del pago que escribe la persona ya no sigue a la fecha
  if(F&&(id==='fSen'||id==='fSenComo'))F.senaTocada=true; // en esta ventana se está cargando o cambiando la seña
  if(F&&SENA_ED[id])F.senaEdTocada=true; // el recuadro de la seña tiene algo sin guardar
  if(F&&id==='fSenF')F.senaFTocada=true;
  // en un contrato nuevo, la seña que todavía no se escribió es del día del contrato: lo sigue
  if(F&&id==='fFecha'&&!F.id&&!F.senaFTocada&&$('fSenF')&&!(num($('fSen').value)>0)){$('fSenF').value=ev.target.value||HOY;senaCambioDia();pintarPagos();}
  // con seña, la fecha del contrato es la de la seña. Va antes de pintar: el dólar del día es el de esa fecha
  if(F&&(id==='fSen'||id==='fSenF'))atarFecha(id==='fSen');
  if(F&&id==='fSenF')senaCambioDia();
  if(F&&(MONTOS[id]||id==='fSenComo'||id==='fSenF'||id==='pFecha'))pintarPagos();
});
// La tecla de decimal del teclado numérico escribe la coma de los centavos (el punto lo pone el campo, para los miles).
$('modal').addEventListener('keydown',ev=>{
  if(ev.code!=='NumpadDecimal'||!MONTOS[ev.target.id]||ev.ctrlKey||ev.metaKey||ev.altKey)return;
  ev.preventDefault();
  const inp=ev.target,a=inp.selectionStart,b=inp.selectionEnd;
  if((inp.value.slice(0,a)+inp.value.slice(b)).indexOf(',')>=0)return; // ya tiene su coma
  inp.setRangeText(',',a,b,'end');
  inp.dispatchEvent(new InputEvent('input',{bubbles:true,inputType:'insertText',data:','}));
});
$('expB').addEventListener('click',exportarCSV);
$('modal').addEventListener('change',ev=>{
  if(F&&ev.target.id==='fSenComo'){F.senaTocada=true;F.senaEdTocada=true;}
  if(F&&ev.target.id==='fSenF'){F.senaFTocada=true;F.senaEdTocada=true;atarFecha(false);senaCambioDia();}
  if(F&&['fSenComo','pComo','fSenF','pFecha'].indexOf(ev.target.id)>=0)pintarPagos();
  if(ev.target.id==='fTel')pintarTel(true);
  if(F&&ev.target.id==='fArchivo'){
    const f=ev.target.files[0];
    if(!f)return;
    errModal('');
    if(!/\.(pdf|xlsx|xls)$/i.test(f.name)){errModal('Tiene que ser el presupuesto en PDF o en Excel (.xlsx o .xls).');ev.target.value='';return;}
    if(f.size>10*1024*1024){errModal('El archivo es demasiado grande (máximo 10 MB).');ev.target.value='';return;}
    F.archivoNuevo=f;F.quitarArchivo=false;pintarPres();
  }
});
$('modal').addEventListener('paste',ev=>{
  if(ev.target.id==='fTel'){setTimeout(()=>pintarTel(true),0);return;}
  // Un monto pegado se lee entero, como siempre ("570000", "570.000" y "1250.50" valen lo que valían), y entra ya con sus puntos.
  if(!MONTOS[ev.target.id]||!ev.clipboardData)return;
  const n=num(ev.clipboardData.getData('text'));
  ev.preventDefault();
  if(!n)return;
  const inp=ev.target,f=n.toFixed(2).replace('.',',').replace(/,00$/,'');
  inp.setRangeText(f,inp.selectionStart,inp.selectionEnd,'end');
  inp.dispatchEvent(new InputEvent('input',{bubbles:true,inputType:'insertText',data:f}));
});
$('buscar').addEventListener('input',()=>{q=$('buscar').value;if(mes)dibujar();});
$('mesAnt').addEventListener('click',()=>moverMes(-1));
$('mesSig').addEventListener('click',()=>moverMes(1));
$('mesHoy').addEventListener('click',()=>{mes=HOY.slice(0,7);dibujar();});

// Catálogo de materiales de la calculadora, para escribir el material siempre igual ("Marca · Color").
// "Por definir" va siempre primero (dueño, 18/11/2026): el contrato se carga aunque el cliente no haya elegido el color.
$('catalogo').innerHTML='<option value="Por definir">';
pedir(API_COLORES).then(r=>{$('catalogo').innerHTML='<option value="Por definir">'+(r.colors||[]).map(c=>'<option value="'+esc(c.full)+'">').join('');}).catch(()=>{});
// Llegando desde el tablero ("Con contrato"): ?contrato=<id> abre ese contrato, en su mes.
// Llegando desde el calendario ("Ir a la ficha · Relación-Contrato", dueño 8/12/2026): ?ficha=<clave de la ficha>
// abre el contrato enlazado con esa ficha. El calendario no lee nada de contratos: manda la clave y se resuelve acá.
(async function(){
  await cargar();
  const sp=new URLSearchParams(location.search),id=sp.get('contrato'),fk=/^\d{4,}-\d+$/.test(sp.get('ficha')||'')?sp.get('ficha'):'';
  if(EN_MARCO){
    // Adentro de Control: se abre ese contrato y nada más. Si ya no está, se le avisa a la pantalla de afuera, que cierra el marco.
    const cm=id?CONTRATOS.find(x=>x.id===id):null;
    if(cm)abrirFicha(cm.id);
    else marcoAfuera('bsContratoCerrado',false,!$('err').hidden?'No se pudo abrir el contrato: '+$('err').textContent:'Ese contrato ya no está. Puede estar en la papelera.');
    return;
  }
  if(!id&&!fk)return;
  history.replaceState(null,'',location.pathname); // que al recargar no se vuelva a abrir solo
  const c=id?CONTRATOS.find(x=>x.id===id):CONTRATOS.find(x=>keyDe(x)===fk);
  if(!c){
    if(id){toast('Ese contrato ya no está. Puede estar en la papelera.');return;}
    if(!TABLERO_OK){toast('No se pudo leer el tablero: no se sabe qué contrato tiene esa obra.');return;}
    if(!CARDS[fk]){toast('Esa obra ya no está en el tablero.');return;}
    // La obra existe y no tiene contrato: a quien puede crearlo se le abre la ventana con esa sola obra y su botón
    // "Crear contrato"; al que no, se le avisa.
    if(EDITA)pedirSinContrato(fk);else toast('Esa obra del tablero todavía no tiene contrato.');
    return;
  }
  if(/^\d{4}-\d{2}/.test(c.fecha||'')){mes=c.fecha.slice(0,7);dibujar();}
  abrirFicha(c.id);
})();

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
</script>
</body>
</html>
