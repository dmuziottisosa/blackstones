---
fecha: 2026-12-07
tema: En el tablero, la foto abierta (plano, bacha, entrega) se ve tan grande como entra en la pantalla
status: corregido a pedido del dueño; el cómo lo eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# La foto abierta se ve grande

## Qué dijo el dueño (7/12/2026)

"Cuando giro la imagen de un plano o una bacha adjunta al tablero, horizontal queda muy chiquita."

## Qué pasaba

En el tablero, tocar una miniatura abría la foto adentro de la ventana común del sistema, que mide 440 px de ancho para todo (notas, turnos, editar obra). Con los márgenes, a la foto le quedaban 390 px.

- Una foto **parada** se veía bien: la frenaba el alto (60 % de la pantalla).
- Una foto **acostada** no pasaba de 390 px de ancho en ninguna pantalla. Un plano A4 apaisado se veía de 390 × 276, también en un monitor de 1920 px.

Por eso al girar un plano parado para dejarlo horizontal "se achicaba": en una computadora de 1440 pasaba de 390 × 520 a 390 × 293.

## Cómo quedó

Con una foto adentro, la ventana toma el ancho que la foto necesite, hasta el de la pantalla, y la foto crece hasta donde entra sin que la ventana tenga que deslizarse. El mismo plano A4 apaisado, medido:

| Pantalla | Antes | Ahora |
|---|---|---|
| Computadora grande (1920 × 1080) | 390 × 276 | 1146 × 810 |
| Computadora (1440 × 900) | 390 × 276 | 891 × 630 |
| Notebook (1280 × 720) | 390 × 276 | 636 × 450 |
| Tablet acostada (1180 × 820) | 390 × 276 | 778 × 550 |
| Tablet parada (820 × 1180) | 390 × 276 | 746 × 527 |
| Celular parado (390 × 800) | 316 × 223 | 356 × 252 |

- **Girada, la vista previa se ve igual de grande**, y guardada queda del tamaño que mostraba la vista previa. Un plano parado girado a horizontal, en una computadora de 1440: de 390 × 293 a 840 × 630.
- **Una foto parada también gana** en computadora (usa el alto de la pantalla menos el título y los botones, en lugar del 60 %).
- **Una foto chica no se agranda** por encima de su tamaño real: una de 600 × 400 se ve de 600 × 400.
- **La ventana abre ya en su tamaño.** Antes de que la foto termine de llegar, la ventana ya mide lo que va a medir (la proporción sale de la miniatura de la ficha, que ya está cargada). Sin eso, se abría chica y se inflaba al llegar la foto.
- **La ventana nunca es más angosta que la común** (440 px), y las demás ventanas siguen midiendo lo de siempre: sumar un plano, un link de Drive, un PDF.
- **En el celular parado manda el ancho de la pantalla.** Ahí la foto va de borde a borde de la ventana, para ganar lo que se puede (40 px). Para verla más grande sigue estando "Abrir en grande", que la abre sola y deja agrandarla con los dedos.

No cambió: girar, "Guardar así", borrar en dos toques, los PDF, los links de Drive, ni la ventana de fotos de Relación-Contrato, que es otra y ya era a pantalla completa.

## Dónde vive

Todo en `site/public_html/presupuestos/tablero.php`: los estilos `.modal.m-foto` (la clase la pone `verAdjunto()` y la saca `abrirModal()`, así ninguna otra ventana la hereda) y el lugar que se reserva antes de que llegue la foto, en `verAdjunto()`. No hay cambio en el servidor.

## Lo que eligió quien lo hizo

El dueño dijo qué se veía mal. Esto no lo dijo:

- **Que la ventana crezca con la foto**, en lugar de pasar a pantalla completa con fondo negro como en Relación-Contrato. Así "Girar", "Borrar" y "Guardar así" siguen a la vista, que es para lo que se abre esa ventana en el tablero.
- **270 px de resto para el título y los botones.** Ocupan 204 px en computadora y 212 en la tablet (medido), más los 32 del margen de la ventana; lo demás es aire por si el título baja a dos renglones. Con 250 quedaban 6 px libres en la tablet acostada.
- **De borde a borde en el celular.**
- **La vista previa del giro se dibuja con la definición con la que se guarda** (2400 px el plano, 1600 la foto; antes 1400), para que en un monitor grande no se vea más chica que la foto ya guardada.

## Knowns

- Prueba propia (`visorfoto.js`, 194 comprobaciones): un plano acostado, uno parado, una foto chica, una captura alta de celular y la foto de una bacha, en siete pantallas (computadora grande, computadora, notebook, tablet acostada y parada, celular parado y acostado). En cada una la foto mide exactamente lo más grande que entra (la cuenta se hace aparte, no se le pregunta a la página), no se deforma, y la ventana no se sale de la pantalla ni necesita barra.
- Antes y después de que llegue la foto la ventana mide lo mismo (menos de 1 px de diferencia). Si la foto no llega nunca, el lugar reservado se suelta y la ventana queda en su ancho de siempre.
- Con la ventana abierta, si se gira la tablet la foto se acomoda sola a la pantalla nueva.

## Known unknowns

- **En qué pantalla lo vio el dueño.** Si fue en el celular parado, la mejora es chica (de 316 a 356 px): ahí el límite es la pantalla, y lo que sirve es "Abrir en grande".
- **El celular acostado quedó como estaba** (la foto usa el 60 % del alto: 331 × 234 en una pantalla de 800 × 390). El título y los botones se comen el alto. Si se usa así, lo que corresponde es otro armado para pantallas bajas (la foto a un lado y los botones al otro); no se hizo porque nadie lo pidió.
- **Solo se probó en Chromium.** Safari del iPhone y Firefox no se pudieron probar acá. Los estilos usados (`fit-content`, `max()`, `dvh`) tienen años en los tres; el que no conozca alguno se queda con el tamaño de antes.

## Unknown unknowns

- Fotos con proporciones que no se probaron (panorámicas muy largas) o pantallas con zoom del navegador muy alto.
