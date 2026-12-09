---
fecha: 2026-12-09
tema: El día de la seña es el que marca el día del contrato
status: hecho a pedido del dueño; cómo se resuelven los bordes lo eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# El día de la seña marca el día del contrato

## Qué dijo el dueño (9/12/2026)

"El día de la seña es el que marca el día del contrato."

Se le contestó cómo iba a quedar (con seña, la fecha del contrato pasa a ser la de la seña; los contratos ya cargados no se mueven solos) y preguntó: "¿Si no tiene seña qué pasa?" Se le contestó: nada, el contrato queda con la fecha que se le puso a mano, y el día que se le carga la seña pasa a ser el de la seña. No contestó a eso.

Más tarde ese día, hablando del control de ingresos por mes: "La idea es que todo cierre: seña de contrato, tipo de pago, fechas."

## Cómo quedó

- Con seña, la fecha del contrato es la de la seña. En la ventana, "Fecha del contrato" no se escribe: dice "· la marca la seña" y sigue a "Fecha de la seña".
- Sin seña, la fecha del contrato se pone a mano.
- La seña que se tilda en el tablero pasa al contrato con su día, y el contrato toma ese día.
- El mes de un contrato es el de su fecha: la planilla, los totales del mes y el cierre impreso lo cuentan en el mes de la seña.

Detalle: `04-operations/relacion-contrato.md`, "El día de la seña marca el día del contrato".

## Lo que se encontró al hacerlo

- **Hasta hoy, una seña sin fecha quedaba con el día en que se cargaba.** Si alguien cargó el 20 un contrato del 3 y no tocó la fecha de la seña, la seña dice 20. Por eso los contratos viejos no se alinearon solos: se habrían movido, algunos de mes, con una fecha que nadie miró.
- **Corregir el monto de una seña en el tablero le cambiaba el día a hoy.** Con la regla nueva eso habría arrastrado la fecha del contrato. Ahora el día se conserva.
- **"Desenlazar" guarda el contrato por dentro.** Si la regla se aplicara en todo guardado, desenlazar un contrato viejo le habría cambiado la fecha sin que nadie viera una ventana. Por eso la regla se aplica cuando la seña se carga o cambia, o cuando alguien toca la fecha del contrato.
- **El aviso no se veía.** La primera versión lo ponía debajo del campo, que queda lejos del principio de la ventana: quien abría un contrato viejo para sumar una nota guardaba sin verlo. Pasó al pie, arriba de "Guardar".
- **El nombre de un estilo chocó con otro.** El pie se llamó primero `pie`, que ya era el pie de la planilla (y en tablet y celular está escondido): el aviso no se veía en esas pantallas. Se llama `m-pie`. Lo encontró la prueba de tablet.

## Lo que eligió quien lo hizo

El dueño dijo la regla en una oración. Esto no lo dijo:

1. **Que los contratos ya cargados no se muevan solos.** Cambian cuando alguien los abre y los guarda, les cambia la seña o les toca la fecha. Es lo mismo que se hizo el 8/12 con las cotizaciones. Si el dueño los quiere todos alineados de una, se puede hacer, pero hay que mirar antes las señas cargadas sin fecha.
2. **Que al abrir un contrato viejo la ventana ya muestre la fecha de la seña** y avise que al guardar cambia. La otra opción era no tocar nada hasta que la persona apretara un botón.
3. **Qué día toma una seña sin fecha:** el del contrato en uno nuevo; hoy en uno que ya existía.
4. **Que "Fecha del contrato" quede sin poder escribirse** cuando hay seña, en vez de que cada campo mueva al otro.
5. **Que el aviso vaya en el pie de la ventana** y que el cartel de "guardado" lo repita.
6. **Que el contrato creado desde una ficha nazca con el día de la seña de la ficha.** Antes nacía con el día de hoy.
7. **Que sacarle la seña a un contrato lo deje con la fecha que tenía,** que vuelve a poder escribirse.
8. **Que la carga de la planilla no cambie:** si la planilla trae las dos fechas distintas, entran distintas.
9. **Que no haya marca en la planilla** para los contratos que tienen las dos fechas distintas. Se ven al abrirlos.

## Knowns

- Servidor (`senadia.py`, 78 comprobaciones en total, 27 de esta regla): contrato nuevo con seña de otro día, con seña sin día y sin seña; la primera seña de un contrato que ya existía; el cambio de día; que la fecha no se pueda escribir a mano con seña; que corregir el monto no mueva nada; que sacar la seña devuelva la fecha a mano; la acción de seña suelta; un contrato de antes que no se mueve al abrir la página, al guardarlo tal cual, al sumarle una nota ni al cargarle un pago, y sí cuando llega con la fecha de la seña; la seña tildada en el tablero; el contrato creado desde una ficha; y el mes en que lo cuenta el cierre impreso.
- Pantalla (`senadia.js`, 69 comprobaciones en total): la fecha que sigue a la seña y lo dice; sin seña, a mano; la seña que se escribe en un contrato que ya existía; el contrato nuevo; el contrato de antes con su aviso a la vista sin mover la ventana, en computadora, tablet y celular; que abrirlo y cerrarlo no lo mueve; el cartel después de guardar; que la lista queda en el mes nuevo.
- Medido: el campo que no se escribe mide y apoya igual que "Vendedor"; su texto llega a 7,49:1 en claro y 8,49:1 en oscuro; la aclaración, 5,35 y 5,5; el aviso, 5,92 y 10,1. El aviso usa el ámbar que ya existía. El pie nuevo deja los tres botones exactamente donde estaban, en cuatro anchos de pantalla.
- Regresión completa del sistema: ver el decision log de la tanda (`2026-12-09-retiro-sin-instaladores-sena-en-el-calendario-y-plazo-desde-el-contrato.md`).

## Known unknowns

- **Cuántos contratos de producción tienen las dos fechas distintas, y cuáles tienen la seña con el día en que se cargó y no el día en que se cobró.** Desde acá no se ve la base. Se van a ver de a uno, con el aviso.
- **Si el dueño quiere que una seña cargada tarde mueva el contrato.** Un contrato del 28/11 que recibe la seña el 2/12 pasa a diciembre. Es lo que dice la regla; no se le mostró ese caso.
- **Qué fecha lleva un contrato que nunca va a tener seña** (por ejemplo, uno que paga todo junto con un "nuevo pago"). Hoy: la que se le pone a mano.
- **Si el día de la seña de las fichas viejas es bueno.** Las fichas de la carga inicial tienen como día de la seña el de la carga. Un contrato creado desde una de esas fichas nace con ese día.

## Unknown unknowns

- Reportes o cuentas que alguien lleve por afuera con la fecha del contrato (la planilla del contador, la carpeta física por mes): un contrato que cambia de mes cambia dónde lo buscan.
- Contratos con más de una seña en la práctica (una parte un día y otra parte otro): el sistema tiene una sola seña y lo demás son pagos.
