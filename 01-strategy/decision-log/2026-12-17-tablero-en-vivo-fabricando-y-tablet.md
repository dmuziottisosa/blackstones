# El tablero en vivo, "Fabricando ahora" y la tablet

**Fecha:** 17/12/2026
**Quién decide:** el dueño
**Estado:** entregado el 17/12/2026, con su bloque de deploy. Falta que el dueño lo vea publicado, en la computadora y en la tablet del supervisor. Después de entregarlo decidió que "Fabricando ahora" quede con la misma tinta que "Cortando ahora" (el 10). Lo demás que eligió quien lo hizo está numerado abajo: no darlo por decidido.

## Qué dijo el dueño

- "En el tablero varios lo usamos, pero hay que hacer refresh por actualizaciones." Mientras se hacía: "quiero hacerlo más real-time", y después "moderno".
- Mientras se hacía, otro pedido: "Lo del on/off que hicimos para Por cortar también lo quiero para fabricar; en vez de 'Cortando ahora', sería 'Fabricando ahora'."
- Y otro: "El supervisor usa tablet, nosotros PC. Asegurate de que en la tablet el responsive, lo adaptado, esté perfecto, en todo sentido, sobre todo el tablero."
- Se le avisó que los tres iban en un solo deploy.
- Después de entregarlo preguntó: "¿Vale la pena que el on de fabricar sea distinto al de cortar? Lo digo por una cuestión de rápido captamiento visual y 0 dudas de confusión."
  - Se le recomendó dejarlo igual. Las dos nunca están en la misma pantalla: el tablero muestra una etapa por vez, también buscando. La pestaña de la etapa queda fija arriba, pintada con su color (gris pizarra en Cortar, naranja en Fabricar). Y la tinta dice una sola cosa: es la que se está trabajando ahora. Un color propio para Fabricar se confundiría con el ámbar, que dice "falta hacer algo".
  - Se le ofrecieron dos opciones livianas, para verlas en una página de prueba: una palabra chica adentro de la ficha ("Cortando" o "Fabricando") o una raya del color de su etapa.
  - Contestó: "Perfecto, lo dejamos así entonces."

## El tablero en vivo

### Cómo era

- El tablero se volvía a leer solo cada minuto y al volver a la pestaña. Lo que cambiaba otra persona se veía tarde, o recargando la página a mano.

### Cómo quedó

- **Cada 3 segundos la pantalla le pregunta al servidor si cambió algo.**
  - El servidor contesta con tres sellos y nada más: uno de las fichas, otro de los contratos y otro de la página del tablero.
  - Para contestar no lee las fichas: mira cuándo se escribió cada archivo. Preguntar seguido no carga al servidor.
  - El sello de las fichas cambia también con los presupuestos, los clientes y el día (la ficha dice cuántos días lleva en su etapa).
- **Si algo cambió, trae el tablero y lo vuelve a dibujar ahí mismo.**
  - Lo que está a la vista no salta. Si ya se bajó por la lista, la ficha de más arriba de lo que se ve queda donde está.
  - Las fichas que se corrieron de lugar se deslizan hasta el nuevo, y la que llega aparece.
  - La que cambió en otra pantalla se marca un instante (0,9 segundos) con un anillo del color de su etapa. Lo que cambia uno mismo no se marca.
  - La pestaña a la que llegó una ficha desde otra etapa se marca, como cuando la pasa uno.
  - Si solo cambió un contrato, trae solo los enlaces y las notas de los contratos.
- **Nunca en medio de lo que uno está haciendo.** Espera mientras haya:
  - una ventana o un menú abiertos;
  - alguien escribiendo en una ficha o marcando texto;
  - alguien tocando, deslizando o arrastrando (hasta 1,2 segundos después de soltar);
  - un guardado en camino. Lo que llegue de antes de ese guardado se descarta.
- **Cuándo pregunta:**
  - Sin tocar la pantalla 10 minutos, pregunta cada 10 segundos. Al volver a tocarla, pregunta en el acto.
  - Con la pestaña escondida no pregunta. Al volver, pregunta en el acto.
- **Sin conexión:**
  - Si el servidor no contesta dos veces seguidas, arriba, en el lugar de la semana, dice "Sin conexión", en rojo.
  - Vuelve a probar cada vez más espaciado, hasta cada 30 segundos. Cuando contesta, el tablero se pone al día solo.
  - Si la sesión venció, va al ingreso, pero sin cortar lo que se está haciendo.
- **Cuando se sube una página del tablero nueva, cada pantalla abierta se recarga sola** y vuelve a lo que tenía a la vista (la etapa, la búsqueda, la ficha abierta, los filtros y dónde estaba). Lo hace:
  - con el archivo quieto hace un minuto (que la subida haya terminado);
  - con nadie tocando nada hace 20 segundos;
  - y una vez cada 5 minutos como mucho.
- **Las pantallas que tienen abierta la página de antes no saben recargarse solas.** Después de este deploy, cada pantalla se recarga una vez a mano. Se le dice al dueño al entregarlo.
- **La ventana de la ficha que abre el calendario sigue como antes:** se vuelve a leer cada minuto. El calendario no cambió.

### Dónde vive

- Servidor: `calculadora/api/tablero.php`, GET `?v=1`, que devuelve `v`, `vc` y `pagina`. Los sellos son `bs_tablero_sello()`, `bs_tablero_sello_contratos()` y `bs_tablero_sello_pagina()`, en `_tablero.php`.
- Página: "EL TABLERO EN VIVO", en `presupuestos/tablero.php` (`vivoPreguntar()`, `vivoAplicar()`, `dibujarVivo()`, `vivoPagina()`, `vivoVolver()`).

## "Fabricando ahora"

### Cómo quedó

- **Es el mismo interruptor que "Cortando ahora", en Por fabricar.**
  - Está en los tres puntitos, debajo de "Ver notas" / "Agregar nota".
  - Se ofrece mientras la ficha no tenga "Fabricado", al Administrador y al Operador.
- **Prendido, la ficha se ve igual que la que está en la mesa de corte.** Cerrada, entera en tinta; abierta, la franja y el marco en tinta. Para un lector de pantalla dice "Fabricando ahora". Desde esa noche, las dos llevan una franja finita que lo dice (la de esta, "Fabricando ahora"): → `2026-12-17-la-franja-de-cortando-y-fabricando-ahora.md`.
- **Se apaga solo** al tildar "Fabricado" y al salir de Por fabricar. Destildar "Fabricado" no lo vuelve a prender.
- **El servidor lo controla.** Fuera de Por fabricar contesta "Esa obra ya no está en Por fabricar: ahora está en …". Con "Fabricado" tildado contesta "Esa obra ya está fabricada. Si vuelve al taller, primero sacale el tilde 'Fabricado'".
- **Queda en el registro:** "Prendió 'Fabricando ahora'" / "Apagó 'Fabricando ahora'".
- **No cambia nada más:** el orden de la cola, los filtros, el pase de etapa y Exportar tablero siguen igual.
- **Dónde vive:** el dato es `fabricando` en la ficha. Lo escribe la acción `fabricando` de `calculadora/api/tablero.php`, y lo apagan `check` (con "Fabricado") y `mover`. En la página, `AHORA`, `ahoraEnMenu()` y `marcarAhora()`, en `presupuestos/tablero.php`, compartidos con "Cortando ahora".

## La tablet

### Cómo se probó

- Con la pantalla táctil, en siete tablets:
  - iPad 9 parado (768 × 1024) y acostado (1024 × 768);
  - Galaxy Tab S9 parado (640 × 1024) y acostado (1024 × 640);
  - iPad Air acostado (1180 × 820);
  - iPad 11 con la letra agrandada (944 × 656);
  - iPad Pro 13 parado (1024 × 1366).
- En claro y en oscuro, con las fichas cerradas y abiertas, con "Más", con los tres puntitos y con cada ventana abierta.
- Se probó también el arrastre con el dedo y el teclado en pantalla (simulado).

### Lo que se encontró

- Nada se salía de la pantalla, no había errores y ningún texto quedaba cortado.
- **Varias cosas que se tocan medían menos de 44 px:**
  - el teléfono y la dirección de la ficha abierta, 18 px;
  - la barra de páginas (40 a 42) y el círculo de quién está trabajando (26 a 36);
  - los botones de opción de algunas ventanas (43) y "Adjuntar" (42);
  - los avisos de arriba, el buscador y los botones de la barra (36 a 42).
- **En la tablet acostada chica (de 900 a 1099 px de ancho), la barra de arriba iba en dos renglones** y se comía 54 px del tablero.
- **El teclado de la tablet podía tapar los botones de una ventana.**
- **"Editar obra" abría el teclado solo,** aunque no se fuera a escribir nada.

### Cómo quedó (solo en pantallas táctiles: la computadora con mouse no cambió nada)

- **Todo lo que se toca mide 44 px como mínimo.** Donde se pudo, crece lo que se toca y no lo que se ve.
  - Los tres puntitos, la notita y la flecha de la ficha abierta van cada 44 px.
  - El renglón de la entrega ocupa el hueco entero entre los tildes y lo de abajo. Su texto baja 1,5 px y lo de abajo, 1.
- **El teléfono y la dirección de la ficha abierta se tocan en el renglón entero,** a lo ancho y con 44 de alto, uno pegado al otro. El primero sube hasta la raya, así su texto queda donde estaba.
- **El interruptor claro/oscuro y el círculo de quién está trabajando se dibujan igual y se tocan en 44.** El interruptor medía 30 de alto. El círculo medía 32 de ancho con una persona conectada, y 26 en una tablet parada de menos de 700 px. Se encontraron al repetir la medición con el código nuevo: la primera no miraba el interruptor, porque no es un botón.
- **La ficha cerrada mide lo mismo. La abierta crece de 18 a 26 px, y con "Más" abierto, unos 60** (el teléfono, la dirección y los links).
- **Tablet acostada (de 900 a 1099 px): la barra de arriba va en un renglón,** como en la computadora. De 98 px pasó a 44.
- **De 600 a 699 px (una tablet chica parada):** las pestañas de las etapas y la barra de páginas tienen el tamaño de la tablet. Las fichas siguen en una columna.
- **El teclado:** la ventana se acomoda arriba del teclado. El campo en el que se escribe y los botones quedan a la vista. Al cerrarse el teclado, la ventana vuelve a su lugar.
- **"Editar obra" y la bacha no abren el teclado solos en la tablet.** La bacha lo abre solo con "Nuestra" sin modelo, que es cuando hay que escribirlo. Turno, Plazo, Seña y Nota lo siguen abriendo: ahí se abre la ventana para escribir eso.
- **Las ventanas y el menú usan el alto que de verdad se ve,** sin las barras del navegador.
- **Arrastrar con el dedo,** probado:
  - un deslizamiento rápido no levanta la ficha;
  - mantenerla apretada la levanta;
  - sobre la pestaña dice "Soltar en …", y soltada ahí pasa de etapa.

### Las otras pantallas

Se midieron igual, en las siete tablets. Ninguna se salía de la pantalla ni tenía errores. Lo que cambió, solo en pantallas táctiles (en todas, además, el interruptor claro/oscuro y el círculo de quién está trabajando se tocan en 44, como en el tablero; en Presupuestos el interruptor mide 24 o 28 de alto):

- **Calendario:**
  - los botones de arriba (las flechas del mes, "Hoy", "Cronograma", "Filtros"), el buscador, los pendientes, sus opciones y los botones de las ventanas pasan a 44 (antes 42);
  - la barra de páginas, el cerrar sesión y quién está trabajando, a 44;
  - **la grilla del mes no cambió.** Sus obras miden 38 a 40 px y sus franjas 30; a 44, el mes se estira.
- **Relación-Contrato:**
  - las flechas del mes, "Cargar en Por medir", la barra de páginas, el cerrar sesión y quién está trabajando, a 44;
  - los "···" de cada contrato y los títulos que ordenan la planilla se dibujan igual y se tocan en 44;
  - **el teléfono y la etapa de cada renglón quedan como links de texto:** el renglón entero se toca y abre el contrato, y agrandarlos le sacaría lugar a ese toque;
  - **la ventana del contrato no se tocó:** sus medidas son las que se midieron con el dueño.
- **Presupuestos:**
  - los campos de arriba tienen letra de 16 px, y el iPad ya no hace zoom solo al tocarlos (lo mismo en la ventana para editar);
  - los campos y los botones de arriba miden 44;
  - las acciones de cada renglón y el origen se dibujan igual y se tocan en 44, sin salir del renglón;
  - **la planilla, parada, sigue sin entrar:** se desliza de costado. Rediseñarla lo decide el dueño (está así desde la auditoría del 18/11/2026). Sus tildes para elegir varios siguen midiendo 16 px.
- **Control:**
  - los campos del registro y el mes del cierre tienen letra de 16 px y miden 44, y el iPad ya no hace zoom solo al tocarlos;
  - "Ver más" mide 44; los botones del respaldo miden 40 y se tocan en 44, como los de la copia afuera;
  - **los nombres y "Ver la ruta →" quedan como links de texto,** del tamaño de la letra;
  - el tilde "Hecho" de un recordatorio sigue en 32, como desde el 18/11/2026.
- **La calculadora no se tocó.**

## Lo que eligió quien lo hizo

**Del tablero en vivo:**

1. Que pregunte cada 3 segundos, y cada 10 después de 10 minutos sin tocar la pantalla.
2. Que con la pestaña escondida no pregunte.
3. La marca de la ficha que cambió en otra pantalla: un anillo del color de su etapa, 0,9 segundos. Que lo que cambia uno mismo no se marque.
4. Que las fichas se deslicen a su lugar nuevo (con "reducir movimiento" en el equipo, no se mueve nada).
5. Que espere a que uno termine lo que está haciendo, y los 1,2 segundos después de tocar.
6. "Sin conexión" en rojo, en el lugar de la semana, a la segunda vez sin respuesta. Que espere hasta 30 segundos entre una prueba y otra.
7. Que se recargue sola cuando se sube una página nueva, con sus tres condiciones (un minuto, 20 segundos, una vez cada 5 minutos).
8. Que la ventana de la ficha que abre el calendario siga leyendo cada minuto, sin vivo.
9. Que si ya se bajó por la lista, lo de arriba de lo que se ve no la mueva.

**De "Fabricando ahora":**

10. Que se vea igual que "Cortando ahora", con la misma tinta. La pestaña ya dice si es corte o fabricación. **Este ya no es de quien lo hizo: lo decidió el dueño después de entregarlo** (ver "Qué dijo el dueño"). No sumarle otro color, una palabra ni una raya sin preguntarle.
11. Que se puedan prender varias a la vez, y que destildar "Fabricado" no la vuelva a prender.
12. Los textos de los dos avisos del servidor.

**De la tablet:**

13. 44 px como mínimo (la regla de Apple; hasta ese día el sistema usaba 36 a 42).
14. Que crezca lo que se toca y no el dibujo, y lo que eso le suma a la ficha abierta (18 a 26 px; unos 60 con "Más").
15. La barra de arriba en un renglón desde 900 px.
16. Que de 600 a 699 px las pestañas y la barra de páginas sean de tablet, con las fichas en una columna.
17. Que "Editar obra" no abra el teclado solo en la tablet, y que la bacha lo abra solo con "Nuestra" sin modelo.
18. Cómo se acomoda la ventana con el teclado: desde que el teclado tapa 50 px.
19. Que la grilla del mes del calendario quede como estaba.
20. Que la ventana del contrato quede como estaba.
21. Que en Presupuestos solo cambien los campos y lo que se toca, y la planilla siga deslizándose.
22. Que en Control los nombres y "Ver la ruta →" sigan siendo links de texto.
23. Que no se toque el menú común (`auth_check.php`): cada pantalla le da a la barra de páginas, al cerrar sesión y a quién está trabajando el alto del dedo desde su propia hoja de estilo.
24. Que el interruptor claro/oscuro y el círculo de quién está trabajando crezcan solo en lo que se toca, sin verse distintos.
25. Que queden como estaban el teléfono y la etapa de cada renglón de Relación-Contrato, los tildes de la planilla de Presupuestos y el tilde "Hecho" de Control.

Salvo el 10, ninguno se le preguntó uno por uno. No darlos por decididos.

## Knowns

- **`vivo.js`, prueba nueva:**
  - el servidor: los sellos, que preguntar no lee las fichas ni escribe en el registro, y que pesa menos que traer el tablero;
  - dos personas a la vez: una cambia y la otra lo ve sin recargar, en 5 segundos o menos, con la marca solo en esa ficha;
  - que no corte una ventana, un menú, la escritura, el mouse apretado ni el texto marcado;
  - que lo que está a la vista no salte, en la computadora y en el celular;
  - los contratos, "Sin conexión" y la vuelta, cuándo pregunta, la pestaña escondida y "reducir movimiento";
  - la ventana del calendario, la página nueva con la recarga sola, y Planos y bacha.
- **`fabricando.js`, prueba nueva:** el servidor (prender, apagar, permisos, los dos avisos, que se apague solo, el registro), el menú, la ficha cerrada y abierta en claro y oscuro, los tres roles, la computadora, la tablet y el celular.
- **La pasada de la tablet** (`tablet.js`, `tablet2.js`, `tope.js`, `entrega.js`, `dedo.js`, `otras.js`): lo de arriba, en las siete tablets.
- **La barra de arriba** (`cabeza.js`): el interruptor y el círculo, antes y después, en las cinco pantallas, con una persona conectada y con tres. Y `ruido-cab.js`, que saca dos veces la barra de antes para ver cuánto cambia sola.
- **La computadora no cambió:** se midió la caja de cada elemento, antes y después (`geo-pc.js` en el tablero; `geo-otras.js` en las otras pantallas), y se compararon las reglas de estilo una por una (`reglas.js`).
- Los resultados están en "Resultado de las pruebas", abajo.

## Known unknowns

- **Cómo anda en la tablet de verdad del supervisor.** Se probó en Chromium emulando siete tablets con pantalla táctil; el teclado se simuló. No en un iPad ni en una tablet Android de verdad, ni en Safari ni en Firefox.
- **Si 3 segundos es lo que el dueño espera de "real-time".** Se puede bajar, a costa de más preguntas al servidor.
- **Si la marca del anillo se nota sin molestar** con varias personas cambiando a la vez.
- ~~Si quiere distinguir "Fabricando ahora" de "Cortando ahora" con otro color o un rótulo.~~ Contestado el mismo día: queda igual (ver "Qué dijo el dueño").
- **Si el supervisor usa algo más que el tablero y el calendario** (Relación-Contrato, Presupuestos). La planilla de Presupuestos sigue sin entrar en una tablet parada.

## Unknown unknowns

- **El hosting con muchas pantallas abiertas.** Cada una pregunta cada 3 segundos; la pregunta no lee archivos, pero no se midió en el servidor de verdad.
- **Una tablet que se queda prendida días en el taller.** Pregunta cada 10 segundos mientras esté a la vista, y no se cierra sola.

## Resultado de las pruebas

Corridas en el banco local, con los datos de prueba, el 17/12/2026.

**Las nuevas:**

- **`vivo.js`: 130 bien, 0 mal.**
  - En la regresión dio 125 y 5: arrancaba apenas se cargaban los datos de prueba, y el sello de lo escrito hace menos de 2 segundos todavía cambia (así no se pierde un cambio).
  - Ahora espera 2,1 segundos después de cargarlos. No se cambió lo que comprueba.
- **`fabricando.js`: 133 bien, 0 mal.**
- **La tablet del tablero:**
  - `tablet2.js` (que los toques no se pisen, cada ventana, el teclado y el cursor): 787 bien, 0 mal, también con la barra de arriba nueva.
  - `dedo.js` (arrastrar con el dedo): 12 bien, 0 mal.
- **`cabeza.js`, la barra de arriba: 1.104 bien y 6 mal, y las seis son del navegador** (abajo).
  - Las cinco pantallas, en nueve tamaños táctiles (las siete tablets y dos celulares), con una persona conectada y con tres.
  - **Encontró una falla de verdad, en Presupuestos.** Ahí el interruptor mide 42 de ancho, y su toque empezaba justo donde terminaba el del círculo. Ahí el del círculo crece 6 a la derecha, no 7, y sigue midiendo 44.
  - **La imagen de la barra, píxel por píxel:** igual en 84 de los 90 casos. En los otros 6 cambian de 1 a 3 tonos (sobre 255) en el borde del interruptor o del círculo, y nada se mueve: las cajas son iguales al centésimo de píxel.
  - **Esas diferencias son del navegador, no del cambio.** La barra de antes, sacada dos veces con el mismo código, también cambia: 85 iguales y 5 con lo mismo (`ruido-cab.js`).
  - En la computadora (1440, 1280 y 1920 px), la barra es idéntica y no hay área de toque.
- **La computadora no cambió:**
  - `geo-pc.js`, el tablero: 250 combinaciones iguales y 0 distintas. En 10, la diferencia es de 0,1 px o menos, del redondeo.
  - `geo-otras.js`, las otras cuatro pantallas: 60 iguales y 0 distintas (5 con 0,1 px o menos).
  - Los dos bancos tenían los mismos datos, copiados de uno al otro.
  - `reglas.js`, las reglas de estilo una por una, lo publicado contra lo nuevo:
    - en el calendario, Relación-Contrato, Presupuestos y Control, todas las que se agregaron o cambiaron están dentro del bloque de las pantallas táctiles;
    - en el tablero, fuera de ese bloque están solo las del vivo (la marca de la ficha que cambió y "Sin conexión"), las de "Fabricando ahora" (las de la tinta de "Cortando ahora", con otro nombre para que sirvan a las dos; dicen lo mismo) y el alto máximo de las ventanas y del menú, que pasa a ser el alto que de verdad se ve (`100dvh`). En la computadora ese alto es el mismo.

**Las de siempre, con el código nuevo:**

- **El tablero, sin ninguna falla:**
  - `ir-rc` 59;
  - `orden` 11;
  - `dir-retira` 86;
  - `ret-inst` 30;
  - `datos-tab` 75;
  - `tab-sena-ph` 44;
  - `lupa` 922;
  - `pulido` 288;
  - `pag-instalar` 18;
  - `cortando` 122;
  - `arrastre` 15;
  - los ejemplos de la cola del dueño.
- **Relación-Contrato, sin ninguna falla:**
  - `piezas` 1.887;
  - `resumen-t` 10.359;
  - `filtros` 989;
  - `contraste` 324;
  - `plata-t1` 87, `plata-t2` 60 y `plata-t3` 65;
  - `mide3` 225;
  - `marco` 60;
  - `datos-api` 48, `datos-rc` 59 y `datos-mide` 306;
  - `barra-flujo` 22;
  - `plata-mide` 1.022;
  - `cohesion` 5.072;
  - `igual-pub` 296;
  - `arreglos` 45;
  - `sena-pesos` 43;
  - `editar-pago` 57;
  - `dolar-navegador` 21.
- **Tres fallan por la fecha, y fallan igual con el código publicado** (se corrieron las dos versiones):
  - `cal-plazo` 65 bien y 4 mal;
  - `plazo-t` 76 bien y 3 mal;
  - `orig` 45 bien y 1 mal.
  - Se escribieron el 15/12/2026 y cuentan desde ese día.
- **`igual-t`: 64 bien y 1 mal**, la misma falla conocida desde el 14/12/2026. Compara contra una copia vieja de la página del contrato.
- **`cola/dif.js` sigue vieja.** Compara contra una regla de Por fabricar que el dueño descartó el 15/12/2026.
- **`barrido-arr`: 274 bien y 2 mal, las mismas dos fallas desde el 15/12/2026.**
  - Son del contrato de prueba que se retira: desde ese día muestra la dirección, y la prueba compara contra una copia de la página del 14/12.
  - Lo de hoy en Relación-Contrato es solo de estilo y no cambia lo que la página escribe.

**Lo que se tocó en las pruebas:**

- `vivo.js`: la espera después de cargar los datos, 2,1 segundos.
- `cabeza.js` y `ruido-cab.js` son nuevas.
- No se cambió lo que comprueba ninguna prueba que ya estaba.

**No se probó en una tablet de verdad** (ver "Known unknowns").
