# La seña se registra, como un pago

**Fecha:** 10/12/2026
**Quién decide:** el dueño
**Estado:** hecho. Varios detalles los eligió quien lo hizo: están abajo, numerados.

## Qué dijo el dueño

Sobre la parte "Plata" de la ventana del contrato, con una captura: "En la ficha, dentro de la ficha, pensaba reorganizar mejor esta sección. Queremos algo claro, que no confunda. Estético. Organizado. Pensaba hacer de la seña algo que se guarda y se registra tipo el agregamiento de pago, no algo como que se pone y se deja así. Por definición de seña es una sola y al principio. Así que no agregaría el agregar otra seña. Eso ya le corresponde a nuevo pago."

## Cómo estaba

La seña eran tres campos (Seña recibida, Moneda y Fecha de la seña) y tres botones ("Cómo se pagó la seña") sueltos entre los campos del contrato. Se guardaban con el "Guardar" de toda la ventana. Los pagos, en cambio, se cargaban en un recuadro propio, con su botón "Agregar pago", y quedaban en una lista. La plata que entra se cargaba de dos maneras distintas en la misma sección.

## Qué se hizo

"Plata" tiene tres partes, de arriba abajo: los dos totales; "Cobros", con un renglón por cada cobro registrado (la seña primero, con "Editar"; cada pago, con su ×); y un solo recuadro para registrar lo que sigue: "Seña" mientras el contrato no tiene ningún cobro y "Nuevo pago" después.

- **"Registrar seña" la guarda en el momento,** como "Agregar pago". Usa la acción `sena` de `contratos.php`, la misma por la que llega la seña que se tilda en el tablero.
- **La seña es una sola.** Registrada, se corrige con "Editar" o se quita ("Quitar la seña", con confirmación ahí mismo). No hay "otra seña".
- **El recuadro de la seña tiene los tres campos de "Nuevo pago":** Monto, Cómo y Fecha.

El detalle de cada cosa está en `04-operations/relacion-contrato.md`, "La seña se registra, como un pago". Cambió un solo archivo: `site/public_html/presupuestos/relacion-contrato.php`. El servidor no se tocó.

## Reglas que se respetan

- **El día de la seña marca el día del contrato.** La regla la sigue aplicando el servidor al guardar la seña (`bs_contrato_fecha_de_sena()`). La ventana lo avisa antes de tocar el botón.
- **El dólar del contrato es el de la seña,** y "Dólar del día" es el oficial venta del día de la seña. Si de ese día no hay dato, no se inventa: se escribe a mano.
- **Lo que sobra de un cobro va al otro total,** con la misma cuenta (`repartir()`).
- **Cómo se pagó la seña sigue sin ser obligatorio.**
- **La seña que llega del tablero** sigue entrando igual.
- **Ningún contrato ya cargado cambia solo.**

## Lo que eligió quien lo hizo

1. **"Cómo" arranca en "Elegir…" y no es obligatorio.** Una seña que ya tiene anotado cómo se pagó no ofrece volver a dejarlo en blanco. Una seña de antes, sin ese dato, dice "Sin anotar".
2. **"Cómo" es un desplegable con cuatro opciones** (Efectivo $, Efectivo USD, Transferencia, Punto de venta) y dice la moneda de una vez. Reemplaza al campo "Moneda" y a los tres botones.
3. **Un contrato sin seña puede tener pagos:** el link "Cargar un pago sin seña" pasa el recuadro a "Nuevo pago", y "Registrar la seña" lo devuelve.
4. **"Guardar" no guarda si quedó algo escrito sin registrar** (una seña, un pago o una seña a medio corregir) y dice qué. Hasta ese día, el monto de un pago escrito y no agregado se perdía sin aviso.
5. **En un contrato nuevo la seña no tiene botón:** se registra con "Guardar", junto con el contrato.
6. **La ventana sigue abierta después de registrar la seña,** y el recuadro pasa a "Nuevo pago".
7. **Si la seña le cambia el día al contrato, la planilla de atrás pasa al mes de ese día.**
8. **La seña registrada toma sola el dólar de su día cuando la cuenta lo necesita** (por ejemplo, si en esa ventana se cambian los totales y la seña pasa a cruzar de moneda). Lo dice debajo de los cobros y queda guardado con "Guardar".
9. **De qué total se descuenta la seña, al registrarla, se mira con los totales guardados,** no con los que están escritos y sin guardar en esa ventana. Si la ventana se cierra con "Cancelar", la seña queda bien contra el contrato que quedó.
10. **"Guardar" ya no le pone una cotización a una seña registrada que no la necesita.** Hasta ese día, abrir y guardar un contrato con una seña en dólares de hoy y sin cotización le anotaba el dólar del día, porque venía elegido. Ahora se le pone con "Editar".
11. **Los nombres:** "Cobros", "Seña", "Nuevo pago", "Registrar seña", "Guardar seña", "Quitar la seña".
12. **Un error del recuadro se dice en el recuadro,** no al pie de la ventana.
13. **En el celular, cada cobro va en dos líneas:** el día arriba y cómo se pagó abajo.

## Knowns

- Tres pruebas nuevas de la seña, 208 comprobaciones, todas bien: registrar, corregir, quitar, la cotización con sus dos caminos, una seña en dólares contra un contrato en pesos y al revés, la que pasa de su total, el aviso del día del contrato, un contrato nuevo, un contrato sin seña con pagos, lo que frena "Guardar", los tres roles.
- **Lo demás de la ventana guarda lo mismo que la página publicada.** Trece casos, partiendo de los mismos datos, con la página publicada y la nueva: queda guardado lo mismo en el contrato, en la ficha y en la papelera, con los mismos pedidos al servidor y en el mismo orden (52 comprobaciones).
- La ventana adentro del marco de Control: 60 comprobaciones, bien.
- Todo se probó con datos ficticios, en computadora, tablet y celular, en claro y oscuro.

## Known unknowns

- Si "Cómo" tiene que ser obligatorio. El dueño dijo el 9/12 "los que no lo tienen no importa", hablando de las señas ya cargadas.
- Si quiere que registrar la seña cierre la ventana.
- Si el tablero tiene que preguntar cómo se pagó cuando se tilda "Trajo la seña".
- Cómo se ve en el Safari del iPhone y en Firefox: se probó en Chromium.

## Unknown unknowns

- **La regresión completa del sistema (90 pruebas) no se corrió.** Ese banco de pruebas vivía en la máquina de la sesión anterior y se perdió cuando la sesión cambió de máquina. Este cambio está cubierto por las pruebas nuevas, hechas para él, y por la comparación contra la página publicada; no por la regresión de siempre. Lo que una prueba vieja hubiera encontrado en otra pantalla (el tablero, el calendario, Control) no se miró más allá del marco de Control.
- El bloque de deploy no se pudo probar pegándolo: acá no hay PowerShell ni un FTP de prueba.
