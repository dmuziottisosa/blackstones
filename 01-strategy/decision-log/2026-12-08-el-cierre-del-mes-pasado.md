---
fecha: 2026-12-08
tema: El cierre de un mes se baja también durante el mes siguiente (Control)
status: hecho a pedido del dueño; la regla y varios detalles los eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# El cierre del mes pasado

## Qué dijo el dueño (8/12/2026)

Con una captura de Control, donde el cierre decía "Se habilita el 31/12/2026, último día de diciembre de 2026" y el botón estaba apagado:

"Ya rectifiqué noviembre. Pero no me dio chance de descargar para imprimir todo. ¿Qué hago?"

## El problema

El cierre del mes (18/11/2026) se podía bajar solo el último día del mes. Noviembre se terminó de corregir en diciembre, y para entonces el botón ya esperaba al 31/12: no había forma de bajar el cierre de noviembre con los números corregidos.

Estaba anotado como duda desde el primer día, en el decision log del cierre: "Qué pasa si el último día nadie lo baja. Hoy no se puede bajar después". Pasó en el primer mes.

## Cómo quedó

- **El último día del mes** el botón baja el cierre de ese mes, como siempre.
- **Cualquier otro día** baja el del mes pasado, las veces que haga falta. El botón lo nombra: "Descargar el cierre de noviembre de 2026".
- **Sale con el sistema como está el día en que se baja**, y lo dice: en la pantalla, en la hoja para imprimir y en el `LEEME.txt`. El archivo lleva el mes que cierra (`blackstones-cierre-2026-11.zip`).
- **La pantalla dice si ese cierre ya se bajó y cuándo.** En ámbar, "no se bajó"; en verde, "se bajó hoy a las 10:22". Debajo, desde qué día se baja el del mes en curso. El renglón cambia solo después de descargar.
- **Las obras archivadas entran desde el cierre anterior**, y ya no "las archivadas en el mes". Ver abajo.

No hay archivo nuevo ni dato nuevo: cuándo se bajó cada cierre se lee del registro de acciones, donde ya quedaba anotado.

## Lo que se encontró al hacerlo

- **Con la regla vieja había obras archivadas que no salían en ningún cierre.** Entraban "las que se archivaron en el mes que se cierra". La que se archivaba el último día, después de bajar el cierre, quedaba afuera de ese y del siguiente; y las de un mes cuyo cierre no se bajó, afuera de todos. Ahora cada cierre trae lo archivado desde la primera vez que se bajó el anterior: una obra archivada sale siempre en el primer cierre que se baja después de archivarla.
- **Repetir una bajada podía dejar obras afuera.** Si la fecha de corte fuera la última bajada del cierre anterior, lo archivado entre la primera bajada y la repetida saldría solo en la repetida, que es justo la que se baja para reimprimir una hoja corregida. Por eso el corte es la primera bajada: esas obras salen en las dos. Se prefirió que una obra pueda salir dos veces a que pueda no salir.
- **El verde decía otra cosa.** En esa caja el verde quería decir "hoy se puede descargar". Como ahora siempre se puede, el color pasó a decir si ese cierre se bajó: ámbar, falta; verde, hecho. Es la regla del sistema (ámbar pide una acción, verde es lo hecho). Cambia el color de un texto que ya existía: "Hoy es el último día de…: se puede descargar" era verde y ahora es ámbar.

## Lo que eligió quien lo hizo

El dueño preguntó qué hacer. Esto no lo dijo:

- **Que se pueda bajar cualquier día y repetir.** Lo primero que se armó fue más angosto: una sola vez, y solo si el cierre no se había bajado. Se descartó porque desde acá no se ve si el 30/11 alguien llegó a bajarlo; si lo había bajado, el botón habría seguido apagado. Y porque el mismo problema vuelve cada vez que un mes se corrige después de bajado. El costo: el archivo con todo se puede sacar cualquier día, no un día por mes. Lo sacan solo administradores y cada bajada queda en el registro, pero **el dueño había limitado el cierre al último día** (así quedó dicho en el decision log del respaldo), y esto lo abre. Si lo prefiere más angosto (una vez, o solo los primeros días del mes), es un cambio chico.
- **Que sea solo el mes pasado.** El de hace dos meses ya no se ofrece. El contenido sería el mismo (el sistema como está hoy); lo que cambia es el nombre.
- **Que el último día del mes toque el de ese mes**, y ese día el del mes anterior ya no se pueda bajar.
- **Que muestre el sistema como está hoy** y no como estaba el último día del mes. No hay otra opción: el sistema no guarda cómo estaba cada día (el respaldo guarda 24 horas).
- **Que las archivadas entren "desde el cierre anterior"** y no "las del mes". Con esto, en el primer cierre que se baje van todas las archivadas.
- **Los textos de la pantalla** y que debajo diga desde cuándo se baja el del mes en curso.
- **El ámbar para "no se bajó"**, también el último día del mes.
- **Que el recordatorio "Bajar el cierre" no se toque.** Sigue apagado; si se prende, avisa solo el último día y no sabe del mes pasado.

## Qué contestó el dueño (8/12/2026)

"Perfecto."

Fue su respuesta al mensaje de entrega, que decía con todas las letras que él había limitado el cierre al último día del mes, que esto lo abría a cualquier día, y que se podía cerrar más (una sola vez, o solo los primeros días del mes) si lo prefería. No pidió cambios. Los otros siete puntos de la lista de arriba no se le nombraron uno por uno: siguen sin decidir.

Lectura de quien lo hizo: la regla de "cualquier día y repetir" queda como está y no hay que volver a preguntarla; si un día pide cerrarla, es un cambio chico en `cierre-mes.php`.

## Más tarde ese día: el cierre impreso es otra cosa

El dueño pidió después un segundo botón para imprimir y, enseguida, corrigió: el cierre de un mes se imprime, para la carpeta física, cuando todo ese mes está pagado y archivado. Eso no es esta foto del sistema: es el mes de los contratos. Lo de este doc (el archivo que se baja cualquier día) sigue igual. → `2026-12-08-el-cierre-impreso-de-un-mes.md`

## Knowns

- Prueba del servidor (`cierretarde.py`, 26 comprobaciones, con la fecha del servidor simulada del 8/12/2026 al 31/3/2027): el 8 de diciembre toca el de noviembre y baja; después dice cuándo se bajó y deja repetir, ese día, al día siguiente y el 30; el 31 toca el de diciembre; en enero el de diciembre se puede repetir; con dos meses sin bajar, el siguiente trae todo lo archivado desde el último que se bajó; una obra archivada entre dos bajadas del mismo cierre sale también en el siguiente; el registro lo anota sin nombres ni plata; una línea rota del registro no cuenta; un cierre bajado hace más de 14 meses tampoco (el registro se lee hasta ahí, para que la pantalla no se haga lenta con los años); sin sesión, no; no quedan temporales.
- La prueba del cierre de siempre (`cierre.py`, 9 y 15 comprobaciones): el contenido del ZIP no cambió.
- Pantalla (`cierretarde.js`, 16 comprobaciones): los cuatro textos, el botón, el nombre del archivo, el cambio sin recargar; computadora, tablet y celular; nada se sale de la caja.
- Contraste medido con un programa, contra el fondo de la caja: ámbar 5,92 a 1 en claro y 10,1 en oscuro; verde 5,39 y 9,64; el renglón de abajo 8,52 y 9,11. Todos pasan 4,5.
- Las pruebas de Control que ya había (recordatorios, 83 comprobaciones en seis corridas, y las dos de pantalla) dan bien; dos de ellas decían "Se habilita el…" y se actualizaron al texto nuevo.
- Regresión completa del sistema (81 pruebas): dan lo mismo que la vez anterior, una por una.

## Known unknowns

- **Si el 30/11 alguien bajó el cierre.** Desde acá no se ve producción. Si se bajó, el de diciembre traerá lo archivado desde ese día; si no, desde la primera bajada de ahora.
- **Si el dueño quiere el cierre así de abierto.** Está arriba, en lo que eligió quien lo hizo.
- **Cuánto pesa y cuánto tarda con las fotos de producción.** El primer cierre trae todas las archivadas con sus fotos. Con unas 80 obras entre vivas y archivadas, a unos 3 MB por obra son más de 200 MB en un solo pedido. Si el servidor lo corta, se destildan las fotos y se baja en dos veces (primero sin fotos). Sigue sin probarse en Hostinger.
- **Qué pasa con lo que se archivó antes de que existiera el cierre.** Entra en el primero que se baje.

## Unknown unknowns

- Que el registro de acciones se borre o se recorte algún día: hoy no se borra nunca. Si pasara, los cierres traerían archivadas de más, no de menos.
- Usos del cierre que no conocemos (por ejemplo, dárselo al contador con un corte exacto al último día): el cierre no es un corte contable, es una foto del día en que se baja.
