---
fecha: 2026-12-09
tema: Control — los ingresos del mes, un renglón por cobro, con el tilde "Anotado"; y cómo se pagó la seña
status: hecho a pedido del dueño; varios detalles los eligió quien lo hizo y uno está preguntado (ver abajo)
---

# Ingresos del mes

## Qué dijo el dueño (9/12/2026)

Mandó la planilla que usa el contador para diciembre y escribió:

"En tab Control necesitamos hacer algo: un control de contabilidad por meses. Acá lo que nos interesa es registrar los pagos por renglones. Pagos de diciembre sin importar de cuándo sea el contrato. Según lo que entiendo debería registrar las señas y los nuevo pago, cada uno como renglón. Todo ordenado por fecha. Más abajo debo ver los que entraron ese mes con su total y cuánto va abonado, y los que terminaron de pagar de otros meses. El máximo agrupador será el mes."

"La seña recibida debo marcar si fue efectivo, efectivo USD, transferencia, punto de venta. Los que no lo tienen no importa. La idea es que cuando yo exporte se vea: fecha, nro cliente, tipo de cobro, nro contrato, monto, cómo pagó, nota."

"Inspirate en DICIEMBRE [INGRESOS]. La idea es que esta nueva implementación de renglones de ingresos, el backup, esté en el tab Control. Debe ser organizado por fecha, con orden, espacios, respiros. Así al contador no se le pierde nada."

"¿Dónde puede estar el talón de Aquiles? Que no se anoten. Así que cada renglón debe tener un check de anotado. O simplemente, si se puede, poner Anotar y que se agregue solo al link establecido Google Sheet para ese mes."

Un rato después: "Analizá bien lo que pido. La idea no es sobresaturar el sistema. La idea es que todo cierre: seña de contrato, tipo de pago, fechas."

## Qué se miró

La planilla del contador (no se sube al repo; tiene números del negocio). Es una plantilla, sin clientes cargados. Lo que importa de ella:

- La hoja INGRESOS: "de dónde vino la plata, una fila por cobro". Columnas: fecha, concepto (cliente / cobro), es crédito, tipo de cobro, N° contrato, monto.
- El tipo de cobro sale de una lista de cinco: seña de contrato nuevo del mes, saldo (terminó de pagar), los mismos dos "por publicidad", y obra vieja / pendiente.
- La hoja CONTRATOS: "quién señó y quién terminó de pagar en el mes".
- Todo lo demás (gastos, resumen, caja) no es de este sistema.

## Cómo quedó

Una caja en Control, a todo el ancho. No se carga nada ahí: muestra la seña y los pagos de cada contrato, por día, del mes en que entraron. Cada renglón tiene su tilde "Anotado". Arriba, lo cobrado y cuántos faltan anotar. Abajo, los contratos que entraron ese mes y los de otros meses que terminaron de pagar. "Exportar" baja el mes con las columnas pedidas.

En el contrato, debajo de la seña, tres botones para decir cómo se pagó.

Detalle: `04-operations/reportes.md`, "Ingresos del mes", y `04-operations/relacion-contrato.md`, "Cómo se pagó la seña".

## Por qué así ("no sobresaturar", "que todo cierre")

- **No hay un dato nuevo que cargar.** Si los cobros se cargaran dos veces (en el contrato y en Control), tarde o temprano dirían cosas distintas. Hay una sola fuente: el contrato.
- **Lo que no cierra se dice, y solo eso lleva color:** falta anotar, falta cómo se pagó, cambió después de anotarse, ya no está, no tiene fecha. Lo normal no lleva nada.
- **Un tilde que no se entera de los cambios no controla nada.** Por eso el tilde guarda cómo era el cobro cuando se anotó: si después cambia, se cae y lo dice.
- **Qué pago "terminó de pagar" lo dice la cuenta que ya existía,** no una nueva.

## Lo que eligió quien lo hizo

1. **"NRO CLIENTE" se entendió como el nombre del cliente.** Es lo que lleva esa columna en la planilla del contador. Si era un número, hay que saber cuál. **Preguntado.**
2. **Qué es cada tipo de cobro.** Seña: la seña del contrato. Saldo: el pago que lo deja en cero. Todo otro pago: "obra vieja / pendiente", que en la pantalla se lee "Pago a cuenta". El dueño no definió esa correspondencia; sale de leer la lista del contador.
3. **Que "por publicidad" salga de la procedencia del contrato** (Publicidad/Página).
4. **Que los dólares salgan escritos "USD 500"** en la columna MONTO, para que no se sumen con los pesos. La columna "ES CRÉDITO?" de la planilla no se exporta: el sistema no sabe de créditos.
5. **Que la NOTA lleve "dólar a 1.645"** cuando el cobro tiene cotización.
6. **Que el "cómo se pagó" de la seña no sea obligatorio.** Lo que falta se ve en Control. Hacerlo obligatorio frenaría la carga cuando la seña llega tildada desde el tablero, que no pregunta cómo se pagó.
7. **Que en dólares solo haya efectivo,** como en los pagos.
8. **Que el tablero no pregunte cómo se pagó.** Se completa en el contrato.
9. **Que "abonado" sea lo abonado hasta hoy,** no hasta fin de ese mes.
10. **Que un cobro cambiado vuelva a contar como sin anotar.**
11. **Que la caja vaya entre los recordatorios y el registro,** y que no tenga filtros.
12. **Que los cobros de un contrato en la papelera no figuren.**
13. **Que el orden dentro de un día sea el de carga.**
14. **Que no haya una nota propia por renglón.** La NOTA es la del pago.

## Lo que queda preguntado

- **Anotar solo en la hoja de Google del mes.** Se puede: la hoja recibe el renglón si alguien pega en ella un programa chico (de Google) y le da al sistema la dirección que ese programa entrega. Sin eso, el sistema no tiene cómo escribir en una hoja ajena. Mientras tanto están el tilde y Exportar.
- **"NRO CLIENTE".**

## Knowns

- Servidor (`ingresos.py`, 90 comprobaciones): cómo se pagó la seña en cada camino (cargar, editar, pestaña vieja, dólares, la seña del tablero, la nota de la planilla); el orden y el tipo de cada cobro; los totales; las dos listas; otro mes y un mes vacío; anotar, destildar, el cobro que cambia, el que ya no está y vuelve, el que no tiene fecha; el archivo exportado, renglón por renglón, con un nombre que empieza con "=" que no entra como fórmula; que mirar y exportar no escriben nada; que el Operador y Planos y bacha no entran; que el registro no lleva nombres ni montos.
- Pantalla (`ingresos.js`, 55 comprobaciones): la caja entera, el tilde, exportar, cambiar de mes, las dos listas, los avisos, el link al contrato, la caja escondida si no hay contratos; medidas (montos y tildes encolumnados, aire entre los días de 20 px o más); contraste en claro y oscuro, todo a 4,5:1 o más; tablet (planilla) y celular (tarjetas), con tildes de 32 px y botones de 44; y la ventana del contrato con los tres botones.
- Regresión completa del sistema: ver `2026-12-09-el-dolar-del-dia-de-la-sena.md`.

## Known unknowns

- **Si la correspondencia de tipos es la del contador.** En particular "obra vieja / pendiente".
- **Cómo anota el contador un cobro en dólares:** en dólares, o pasado a pesos, y con qué dólar. El dueño dijo ese mismo día con qué dólar se pesifica el total de un contrato y pidió dejarlo solo como cuenta; qué hacer con los cobros no lo dijo.
- **Las señas que están en una ficha y no pasaron a su contrato** (otra moneda sin cotización, contrato que ya tenía pagos, ficha sin contrato) no figuran: esta lista sale de los contratos. Relación-Contrato ya avisa esos casos.
- **Los contratos viejos con la seña fechada el día en que se cargó** van a figurar en ese día.
- **Si hace falta separar débito de crédito, o cuotas, en "punto de venta".**
- **Cuántos cobros sin fecha y sin "cómo" hay en producción.** Desde acá no se ve.

## Unknown unknowns

- Cobros que no son de un contrato (una venta de mostrador, un adelanto sin contrato): no tienen dónde cargarse y no figuran.
- Devoluciones y notas de crédito: el sistema no tiene cobros negativos.
- Que el contador use otra planilla el mes que viene y cambien las palabras de los tipos: están en un solo lugar (`BS_INGRESOS_TIPOS` en `ingresos.php`).
