---
fecha: 2026-12-04
tema: Los días que lleva cada ficha en su etapa se ven en la vista por etapa, no en la de columnas
status: decidido (dueño); un detalle lo eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# Días en la etapa

> **17/12/2026:** ya no hay vista en columnas (dueño: "sacamos la vista Kanban"). Desde ese día los días en la etapa se ven en todas las pantallas. → `2026-12-17-sin-vista-en-columnas-y-cortando-ahora.md`

## Qué pidió el dueño (4/12/2026)

"Quiero algo que en implementación es sencillo, pero lo que me preocupa es saturar la ficha. Es simplemente el tiempo que ha estado una ficha en una etapa, medido por días."

La primera versión lo ponía en todas las vistas del tablero. Mientras se medía, lo acotó: "ya mejor que se vea en la vista por etapas, no en la vista de columnas del tablero. Ahí sí se puede agregar magistralmente sin saturar."

Con la primera entrega a la vista preguntó cómo mide los días (está en "Cómo cuenta", abajo) y corrigió un detalle: "los que entraron hoy, debe decir entró hoy."

## Cómo quedó

- **Dónde se ve:** en el tablero, donde se mira una etapa a la vez. En computadora, con el interruptor en "Por etapa". En la tablet y el celular siempre, porque ahí la vista ya es por etapa. **En la vista de columnas no aparece:** esa vista quedó igual que antes (la prueba compara el alto de las 38 fichas).
- **Qué dice:** "1 día", "6 días". En gris, del tamaño de la letra del material, al final del renglón del material y a plomo con los tres puntitos. Sin color, sin pastilla y sin rótulo.
- **La ficha que entró hoy dice "Entró hoy"** (dueño, mismo día; en la primera entrega no decía nada). Así ninguna ficha queda sin el dato. Solo no dice nada una ficha de la que no se sabe desde cuándo está, que no debería haber.
- **Abierta, lo dice en el mismo lugar.** Si la ficha no tiene material, ese renglón dice "Sin material" y los días, igual que cerrada (en la primera prueba el número quedaba solo en un renglón).
- **Con palabras sigue estando en "Más" → Historial** ("está hace 6 días"), junto con lo que estuvo en cada etapa anterior. Eso no cambió.
- **En la ventana de la ficha que abre el calendario no va:** ahí el historial está siempre a la vista, a la izquierda, y dice lo mismo.
- **"Exportar tablero"** suma la columna "Días en la etapa", al lado de "Etapa". Sale en cualquiera de las dos vistas.

## Cómo cuenta

Lo que se le contestó al dueño cuando preguntó "¿cómo mide los días?", leído del código (`tablero.php` y `bs_tablero_dias_entre()` en `_tablero.php`):

- Días corridos desde que la ficha entró a la etapa en la que está, hasta hoy. Sábados, domingos y feriados cuentan.
- Por fecha y no por horas, con la hora de Argentina: una ficha que entró ayer a las 23 hoy dice "1 día".
- Cada pase de etapa lo pone en cero, para adelante o para atrás. Si la ficha vuelve a una etapa en la que ya estuvo, arranca de cero: no suma la vez anterior (el historial de "Más" sí las suma, para las etapas que ya pasó).
- No se frena cuando el trabajo de la etapa está hecho: una ficha "Ya medida" que sigue en Por medir sigue sumando hasta que pasa a Por cortar.
- Una ficha nueva cuenta desde el día en que se cargó en Por medir desde su contrato.
- Las de la carga inicial cuentan desde el día en que entraron al sistema, no desde que empezó la obra.

## De dónde sale

No hay dato nuevo ni cambio en el servidor: el tablero ya recibía `etapa_dias` y lo usaba solo para el historial. Lo que decide si se muestra está en un solo lugar, `unaEtapa()` y `diasHtml()` en `presupuestos/tablero.php`.

## Por qué no en la vista de columnas

Medido con el tablero de prueba, con el número puesto en todas las vistas (la primera versión, que decía "6 d"):

- Computadora de 1440 px o más: ninguna ficha sumaba un renglón.
- Computadora de 1280 px: 2 de 38 sumaban un renglón.
- Computadora de 1100 px: 5 de 38.

Eran las fichas con el material de nombre largo: en columnas la ficha es angosta y el número le sacaba lugar al texto. En la vista por etapa la ficha mide 300 px o más, y ninguna de las 38 suma un renglón en ninguno de los doce anchos probados, de 320 a 1920 px. Por eso ahí entra la palabra entera ("6 días") y no hace falta abreviar.

## Lo que eligió quien lo hizo

El dueño pidió el dato, dijo dónde y dijo qué dice la ficha que entró hoy. Este detalle no lo dijo; si prefiere otra cosa, es un cambio de una palabra:

- **Que diga "6 días"**, y no "6 d" ni "hace 6 días". "6 d" obliga a descifrar; "hace 6 días" suma una palabra a cada ficha. Lo vio así en las capturas y no lo objetó, pero no lo confirmó.

Lo que sí eligió quien lo hizo y el dueño cambió: en la primera entrega la ficha que entró hoy no decía nada (para no sumar texto, y porque "hoy" solo se confundía con la etiqueta del turno, "Hoy · 09:00"). Con "Entró hoy", que es como ya lo dice el historial, no se confunde.

## Knowns

- El número llega a 5,35:1 de contraste en claro y 5,5:1 en oscuro (el piso es 4,5:1).
- Apoya en la misma línea que el material (diferencia medida: 0 px) y termina en el mismo borde que los tres puntitos (menos de 1 px de diferencia), en computadora, tablet y celular.
- El hueco más chico entre el material y el número, con los materiales del tablero de prueba, es de 64 px, en un celular de 320 px de ancho.
- Prueba propia (`diasetapa.js`, 89 comprobaciones): pasa con el reloj de hoy y con el de la regresión. La regresión completa dio igual que la corrida anterior en las 68 pruebas que ya existían, las dos veces: con la primera entrega y con "Entró hoy", que aparece en muchas más fichas (en un tablero recién cargado, en todas).
- Con "Entró hoy" tampoco suma un renglón ninguna de las 38 fichas, en los doce anchos, y el renglón mide lo mismo que con los días.

## Known unknowns

- **Cuántos días son muchos en cada etapa.** No hay un umbral, así que el número no cambia de color ni de peso. Si el dueño fija uno (por ejemplo, "más de 7 días en Por cortar"), ahí se decide si se marca y cómo. Hoy el rojo sigue diciendo una sola cosa: atraso o freno.
- **Qué largo tienen el material y el trabajo en las fichas reales.** Desde acá no se ve producción. Con textos forzados de 45 a 75 letras, entre 3 y 6 de 13 fichas pasaron de uno a dos renglones por el número, también en la vista por etapa. El texto no se corta: baja de renglón, que es lo que ya hacía.
- **Cómo cuenta una ficha que vuelve de Archivadas o de la papelera.** Por cómo está hecho, conserva la fecha de entrada que tenía, así que contaría también los días que estuvo afuera. No se probó ni se cambió.
- **Si alguien lee "6 días" como días que faltan.** El sistema dice lo que falta con fechas ("Vence 12/12", "Plazo vencido"), nunca con una cantidad de días, pero no se probó con quienes lo usan.

## Unknown unknowns

- Un número a la vista en cada ficha puede cambiar cómo se trabaja la cola: que se muevan fichas para bajar el número y no por el orden que marca la cola (semana de entrega y color).
- El número mide la estadía en la etapa, no el atraso contra el plazo. Una ficha con pocos días en la etapa puede estar vencida, y una con muchos, en plazo. Si se lo empieza a leer como atraso, hay que volver a mirarlo.
