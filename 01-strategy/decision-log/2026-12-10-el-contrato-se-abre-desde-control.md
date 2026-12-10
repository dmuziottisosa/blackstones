# El contrato se abre desde Control, sin salir de Control

**Fecha:** 10/12/2026
**Quién decide:** el dueño
**Estado:** hecho. Varios detalles los eligió quien lo hizo: están abajo, numerados.

## Qué dijo el dueño

Mirando los ingresos del mes, en Control: "Otra cosa: desde Control, si doy click en el nombre debería abrir la ficha ahí mismo, no llevarme a Relación."

## Cómo estaba

Cada nombre de Control era un link a Relación-Contrato: la página cambiaba, el contrato se abría allá, y para seguir controlando había que volver a Control y buscar el renglón.

## Qué se hizo

- **Tocar un nombre abre la ventana de ese contrato encima de Control.** Vale para todos los nombres de Control que llevan a un contrato: los ingresos del mes, los que entraron y los que terminaron de pagar, los cobros sin fecha y los que faltan para el cierre impreso.
- **Es la misma ventana de Relación-Contrato, no una copia.** Control abre esa página adentro de un marco, mostrando solo ese contrato (`relacion-contrato.php?contrato=<id>&solo=1`). Mismas reglas, mismos botones, mismo servidor. No hay una segunda ventana que mantener.
- **Al guardar se cierra sola y Control se pone al día:** los ingresos y el cierre se vuelven a pedir. Control dice el cartel de siempre ("Contrato guardado.").
- **"Cancelar" la cierra sin guardar,** y el foco vuelve al nombre que se tocó. Tocar afuera o apretar Escape no la cierra, igual que en su página.
- **El marco tiene el alto de la ventana,** hasta lo que da la pantalla. En el celular ocupa toda la pantalla.
- **Una foto del contrato (plano, bacha, entrega) se abre tan grande como en Relación-Contrato.** Adentro del marco mediría lo que mide el marco (626 px de ancho como mucho). Mientras la foto está abierta, el marco pasa a ocupar toda la pantalla y la ventana del contrato se esconde sin tocarla; al cerrar la foto, todo vuelve a su lugar. Un plano acostado de prueba: 1.117 × 782 px en una pantalla de 1.440 × 950.
- **Mientras la ventana está abierta, lo de atrás queda fuera del teclado** (encabezado, menú y Control): con Tab no se cae en un botón tapado.
- **El botón "atrás" del navegador sigue saliendo de Control de una.** Cada contrato se abre en un marco nuevo, que se saca al cerrar. La primera versión usaba un solo marco al que se le cambiaba la dirección, y cada contrato abierto quedaba como un paso de "atrás": se encontró antes de entregar, con la prueba (con esa versión, "atrás" no salía de Control).

Cambiaron dos archivos: `reportes.php` (el marco y quién lo abre) y `relacion-contrato.php` (cómo se muestra adentro de un marco y qué le avisa a la pantalla de afuera).

## Reglas que se respetan

- **Control se puede borrar entera** y Relación-Contrato no se entera: sin marco, nada de lo nuevo corre.
- **Relación-Contrato sigue siendo una sola página.** Abierta a mano con esa dirección, fuera de un marco, se ve entera.
- **El permiso lo controla el servidor:** adentro del marco es la misma página, con el mismo control de acceso.

## Lo que eligió quien lo hizo

1. **Que sea la ventana de editar, entera,** y no una vista de solo mirar. El dueño dijo "abrir la ficha".
2. **Que tocar afuera no la cierre.** En Relación-Contrato tampoco: un toque de más no tira lo escrito.
3. **Que no tenga una cruz propia:** se cierra con "Cancelar" o "Guardar", como en su página.
4. **Que el link siga siendo un link:** con Ctrl, con la rueda del mouse o "abrir en otra pestaña" va a Relación-Contrato, como antes.
5. **Que valga para todos los nombres de Control,** no solo para los de los ingresos del mes, que es donde lo pidió.
6. **Que Control vuelva a pedir sus datos solo si adentro se guardó algo.**
7. **Que un link de adentro de la ventana (ir a la ficha del tablero) saque de Control,** igual que saca de Relación-Contrato.
8. **Que en el celular ocupe toda la pantalla.**
9. **Que la foto abierta use toda la pantalla y esconda la ventana del contrato mientras tanto.** La otra opción era dejarla del tamaño del marco, más chica que en Relación-Contrato.
10. **Que no se toque "quién está trabajando".** Con la ventana abierta, esa persona figura en Control y en Relación-Contrato: adentro del marco está esa página, y avisa como siempre. Pasa igual con la ficha que abre el calendario (Calendario y Tablero). Esto se leyó en el código; no se probó, porque el usuario de las pruebas es el de la contraseña compartida, que no avisa.

## Knowns

- `ctlcontrato.js`, 36 comprobaciones: que la página no cambia, que adentro está la ventana del contrato sin encabezado ni planilla, las medidas (660 px, centrada, alto justo), que tocar afuera y Escape no la cierran, que lo de atrás queda fuera del teclado y vuelve, guardar y que Control se ponga al día, cancelar y el foco, un pago cargado adentro (la ventana sigue abierta y al cerrarla el renglón ya está en los ingresos), la foto en grande y su vuelta (también en el celular), los otros nombres, el link con Ctrl, un contrato que ya no está, el botón "atrás" del navegador, la sesión vencida (la página de ingresar ocupa toda la pantalla, no queda adentro del marco), oscuro, tablet y celular.
- Se adaptó `ingresos.js` (97): daba por hecho que el nombre llevaba a Relación-Contrato.
- Las otras pruebas de las dos páginas, sobre los archivos finales: `reportes.js` (7), `imprimircierre.js` (34), `control.js` (12), `rcfotos.js` (55), `rctablero.js` (13), `notacto.js` (67), `rcmatpileta.js` (50), `rcpdv.js` (17), `calir.js` (39), `rcreparto.js` (66), `rcsenacot.js` (47), `rcmiles.js` (27), `senadia.js` (71), `rcdolardia.js` (44), `rcexport.js` (7): todas bien.
- **Regresión completa después de entregar (10/12/2026): 90 pruebas, ninguna falla nueva.** Las 89 que ya había dieron igual que antes del cambio, y la nueva, `ctlcontrato.js`, pasó sus 36 comprobaciones también con el reloj de la regresión.
- Los marcos ya se usan en producción dentro del mismo sitio: la ficha que abre el calendario es la página del tablero adentro de un marco. Ningún archivo del sitio prohíbe mostrar estas páginas en un marco (solo la hoja para imprimir del cierre, que no entra acá).

## Known unknowns

- Si el dueño quería una ventana más chica, de solo mirar.
- Si quiere lo mismo en otras pantallas (por ejemplo, abrir el contrato desde el tablero sin salir del tablero).
- Cuánto tarda en abrir con la base de verdad: adentro del marco se carga Relación-Contrato entera, con todos los contratos.
- Cómo se comporta en el Safari del iPhone y del iPad (el teclado adentro de un marco): se probó en Chromium, con tamaño de celular y de tablet.

## Unknown unknowns

- Un navegador o una extensión que bloquee los marcos: el nombre dejaría de abrir la ventana. El link con Ctrl sigue andando.
