# "Cortando ahora" y "Fabricando ahora", con una franja

**Fecha:** 17/12/2026, a la noche
**Quién decide:** el dueño
**Estado:** entregado el 17/12/2026, con su bloque de deploy. El dueño eligió la franja al verla en el tablero de prueba y, después de ver ocho formas más esa misma noche, la dejó como está; no dijo si ya la ve publicada. Lo que eligió quien lo hizo está numerado abajo: no darlo por decidido.

## Qué dijo el dueño

- Con la ficha en tinta ya publicada y en uso, ese mismo día: "¿Y si te digo que el color tinta, ahora que lo estoy probando, queda realmente hermoso y estético, pero me roba la visión del resto de las fichas, sobre todo las contiguas?"
- Se le armaron ocho variantes más livianas sobre el tablero de prueba, con fichas vecinas en Por cortar y en Por fabricar:
  - la cabeza de la ficha (N° y nombre) en tinta;
  - **una franja finita en tinta arriba que dice "Cortando ahora"**;
  - la misma franja abajo;
  - un filete arriba;
  - el marco más grueso;
  - una pastilla en la fila de etiquetas, sola o con el marco;
  - la ficha apenas teñida.
- Las vio en la computadora y en la tablet, en claro y en oscuro. Eligió: **"La franja es lo que buscamos."**
- **Primero se leyó mal.** Al entregarle la tinta, más temprano, se le había nombrado como opción más suave "la ficha blanca con el marco y una franja en tinta, como la abierta" (la franja de la abierta llevaba el N°, el nombre y el material). Se armó esa y se le mandó la imagen. Él mandó la imagen de la que quería: la variante "franja" del tablero de prueba, la ficha de siempre con la franja finita que dice "CORTANDO AHORA". Esa es la que quedó.
- **Ya entregada, quiso ver más formas** (mismo día, cerca de las 22): "dame un html temporario con muestras del cortando ahora, dame diferentes diseños, inclusive por ejemplo una línea bajo la ficha o algo así, o el cortando bajo la ficha, quiero ver". Se le mandó una página suelta, con la copia del tablero de prueba y datos inventados, con ocho:
  - la franja arriba (la publicada);
  - la franja abajo;
  - un renglón abajo, sin fondo;
  - una raya abajo, adentro de la ficha;
  - una raya debajo, afuera;
  - el texto debajo de la ficha, afuera;
  - una lengüeta que cuelga del borde de abajo;
  - una pastilla, como "Hoy".
- Las vio y contestó: **"Tranqui, lo dejamos como está, no cambiamos nada."** La franja de arriba queda. Las formas de debajo de la ficha ya las vio: no volver a proponerlas sin que lo pida. Aprobó la franja entera, no cada uno de los seis detalles de abajo.

## Cómo era

- Cerrada, la ficha entera en tinta (`#1A1816`) con la letra clara; en el modo oscuro, crema con la letra de tinta.
- Abierta, la cabeza (N°, nombre y material) en tinta y el marco en tinta.
- La ficha medía lo mismo prendida y apagada.

## Cómo quedó

- **La ficha de siempre, con una franja finita arriba que lo dice:**
  - La ficha queda blanca, como las vecinas (en el modo oscuro, la de siempre del modo oscuro).
  - Arriba de todo, de borde a borde, una franja en tinta que dice "CORTANDO AHORA" en crema. En Por fabricar dice "FABRICANDO AHORA".
  - La letra es la de "Próxima": 10 px, negrita, en mayúsculas espaciadas.
  - El marco va en tinta.
- **En el modo oscuro, al revés:** la franja y el marco en crema, con la letra en tinta.
- **Cerrada y abierta llevan la misma franja.** La abierta ya no lleva la cabeza en tinta: el N°, el nombre y el material quedan como en cualquier ficha.
- **Mide 21 px y todo lo de adentro baja eso:**
  - El N° queda a la misma distancia de la franja que el de las vecinas de su borde. Medido de la raya a la letra: 15,6 px en las dos (en oscuro, 15,1 en las dos).
  - Los botones de la esquina (la flechita, los tres puntitos y la notita) bajan lo mismo y quedan a la altura del nombre, como en las vecinas.
  - **La ficha prendida mide 21 px más:** al prenderla o apagarla, las de abajo se corren eso. Hasta esa noche no se movía nada.
  - **La franja es un renglón más, arriba del N°, como el rótulo "Próxima".** La regla del 19/11/2026 dice que la ficha cerrada no pasa de tres renglones; prendida tiene cuatro (cinco si además es la próxima). Es la forma de la variante que eligió el dueño al verla.
- **Lo demás, sobre blanco, como en cualquier ficha:**
  - "Próxima", el número de la cola, las pastillas y los días en la etapa.
  - "Hoy" vuelve a ser la pastilla en tinta.
  - Ya no hay ningún color dado vuelta adentro de la ficha.
- **Contraste de la franja:** 15,6:1 en claro y 16,7:1 en oscuro.
- **El lector de pantalla lee la franja**, así que salió el texto escondido que decía "Cortando ahora" antes del N°.
- **Al arrastrarla,** el hueco que deja y la ficha en el aire se ven como los de cualquier ficha, sin franja.
- **En la ventana de la ficha que abre el calendario** se ve la misma franja. Ahí no se cambia.
- **No cambió nada más:** el menú, cuándo se ofrece, que se apague al marcar "Cortado" o "Fabricado" y al salir de la etapa, el servidor y el registro.
- **Dónde vive:** en `presupuestos/tablero.php`. La franja es `.c-ahora`, que arma `ahoraHtml()`, en la ficha cerrada (`htmlPlegada()`) y en la abierta (`htmlCard()`). La clase `.ahora` pinta a las dos y `.cortando` o `.fabricando` dicen cuál es. El servidor no cambió.

## Lo que eligió quien lo hizo

1. **Que la abierta lleve la misma franja.** La variante que vio era solo de la cerrada; la abierta, hasta esa noche, llevaba la cabeza entera en tinta.
2. **El aire debajo de la franja:** 12 px en la cerrada y 14 en la abierta, el mismo que debajo del borde de cualquier ficha. En la variante que vio eran 10, y los puntitos quedaban 2 px más abajo que el nombre.
3. **Dónde va el texto dentro de la franja:** 4 px arriba y 5 abajo (en la variante, 5 y 4). El marco suma 1 px arriba y así se ve centrado: medido de la letra, entre el aire de arriba y el de abajo hay 0,4 px o menos.
4. **La letra de la franja,** la de "Próxima". Es la de la variante que vio.
5. **Que en Por fabricar diga "Fabricando ahora".** El dueño decidió, más temprano ese día, que "Fabricando ahora" se vea igual que "Cortando ahora", y no sumarle otro color, una palabra ni una raya sin preguntarle. La franja es la misma; lo que cambia es la palabra, que es el nombre del interruptor que pidió.
6. **Que el lector de pantalla lea la franja** y no un texto escondido.

Ninguno se le preguntó uno por uno. No darlos por decididos.

## Knowns

- **`cortando.js` y `fabricando.js`, rehechas para la franja:**
  - el color de la franja, la ficha y el marco, en claro y en oscuro, cerrada y abierta;
  - que la franja vaya primero, de borde a borde, y diga lo que tiene que decir;
  - el aire debajo de ella;
  - que el N° y los botones bajen justo lo que mide;
  - "Próxima", el hueco del arrastre, la ficha en el aire y el marco al pasar el mouse;
  - los tres roles, la ventana del calendario, y la computadora, la tablet y el celular.
- **El aire, medido de la letra** sobre la imagen de la pantalla, en la ficha prendida y en una vecina, en claro y en oscuro.
- **El contraste de la franja**, medido.
- Los resultados están en "Resultado de las pruebas", abajo.

## Known unknowns

- **Si la franja alcanza para ubicarla de un vistazo,** que era el pedido original ("debe ser distintivo para ubicar rápidamente cuál está en mesa de corte"). La tinta entera se veía desde lejos; la franja es más chica.
- **Si molesta que la ficha crezca 21 px al prenderla.**

## Unknown unknowns

- **Cómo se ve en la tablet de verdad del supervisor y desde lejos en el taller.** Se miró en Chromium, emulando la computadora, la tablet y el celular.

## Resultado de las pruebas

Corridas en el banco local, con los datos de prueba, el 17/12/2026 a la noche.

- **`cortando.js`: 158 bien, 0 mal.**
- **`fabricando.js`: 146 bien, 0 mal.**
- **Las del tablero, con la franja, dan lo mismo que con la tinta** (la regresión del 17/12/2026, a la tarde):
  - sin ninguna falla: `ir-rc` 59, `orden` 11, `dir-retira` 86, `ret-inst` 30, `datos-tab` 75, `tab-sena-ph` 44, `lupa` 922, `pulido` 288, `pag-instalar` 18, `arrastre` 15, `vivo` 130 y los ejemplos de la cola del dueño;
  - las mismas fallas de antes, que no son de este cambio: `cal-plazo` (4), `plazo-t` (3) y `orig` (1) cuentan desde el 15/12/2026 y fallan por la fecha; `igual-t` (1) compara contra una copia vieja de la página del contrato; y `cola/dif.js` compara contra una regla que el dueño descartó el 15/12/2026.
- No se probó en Safari ni en Firefox (acá solo hay Chromium).
