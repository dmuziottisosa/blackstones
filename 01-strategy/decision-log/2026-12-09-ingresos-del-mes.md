---
fecha: 2026-12-09
tema: Control — los ingresos del mes, un renglón por cobro, con el tilde "Anotado"; y cómo se pagó la seña
status: hecho a pedido del dueño; varios detalles los eligió quien lo hizo y uno está preguntado (ver abajo). El mismo día el dueño dijo dónde va la caja: en la columna de los recordatorios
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

Una caja en Control (primero a todo el ancho; el mismo día pasó a la columna de los recordatorios: ver "Qué contestó el dueño al verlo"). No se carga nada ahí: muestra la seña y los pagos de cada contrato, por día, del mes en que entraron. Cada renglón tiene su tilde "Anotado". Arriba, lo cobrado y cuántos faltan anotar. Abajo, los contratos que entraron ese mes y los de otros meses que terminaron de pagar. "Exportar" baja el mes con las columnas pedidas.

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
11. **Que la caja no tenga filtros.** (Dónde va ya no es una elección: lo dijo el dueño, ver abajo.)
12. **Que los cobros de un contrato en la papelera no figuren.**
13. **Que el orden dentro de un día sea el de carga.**
14. **Que no haya una nota propia por renglón.** La NOTA es la del pago.

## Qué contestó el dueño al verlo (9/12/2026)

Con la primera entrega publicada mandó una captura de Control con un garabato rojo sobre el hueco vacío que quedaba debajo de los recordatorios, y escribió: **"¿por qué no pusiste los ingresos en ese sector?"**

La caja estaba a todo el ancho, debajo de las dos columnas: se había puesto ahí pensando que la planilla necesitaba lugar. Tenía razón: el hueco quedaba vacío y los ingresos, abajo de todo.

**Qué cambió.** La caja pasó a la columna de los recordatorios, debajo. Solo cambió `reportes.php`; el servidor no se tocó.

**Lo que eso arrastró, y eligió quien lo hizo:**

15. **Tres formas del renglón según el lugar que tiene la caja,** no según la pantalla: planilla (720 px o más), dos renglones (520 a 719) y tarjeta (menos de 520). En la columna la caja mide unos 830 px en una computadora y menos en una tablet acostada, donde la planilla de cinco columnas quedaba apretada (textos en tres renglones). Los dos cortes salen de medir los textos, no de una regla del dueño.
16. **Que en la tablet parada y en el celular los ingresos vayan antes que el cierre y el respaldo.** Es el orden de la columna. Con muchos cobros, el cierre queda lejos al bajar con el dedo.
17. **Que el título y el mes vayan en un renglón** y el texto debajo. Antes el mes iba a la derecha del texto.
18. **Que debajo del respaldo quede lugar vacío** cuando la lista de cobros es larga. Es el hueco de antes, del otro lado y más angosto.
19. **Que la columna del monto mida siempre lo mismo** (antes se estiraba con un monto largo y corría las otras un par de píxeles). Un monto más largo que la columna crece hacia la izquierda y sigue terminando donde los demás.
20. **Que el tipo de cobro no empiece un renglón con el punto** ("Seña · contrato nuevo ·" arriba y "publicidad" abajo, nunca "· publicidad").

De paso se corrigió algo que no se veía en los datos de prueba: en el celular, un cobro con dos renglones de detalle (cambió después de anotarse y, además, lleva cotización) los mostraba encimados.

**Comprobado:** `ingresos.js` pasó de 55 a 95 comprobaciones (dónde va la caja en computadora, tablet y celular; las tres formas en siete anchos; que la forma cambie sola al achicar la ventana; que dos renglones de detalle no se pisen; un nombre muy largo y un monto de ocho cifras con centavos, en las tres formas); las otras pruebas que abren Control (`reportes.js`, `imprimircierre.js`, `cierretarde.js`, `control.js`) dieron igual que antes. La regresión completa del resto del sistema se cortó por un reinicio del entorno de trabajo: de sus 86 pruebas alcanzaron a correr 21 (usuarios y roles, la API y parte del tablero), iguales a las de antes. Se entregó así, porque el cambio toca solo `reportes.php`, y la regresión se volvió a lanzar entera después. Terminó esa misma noche, en tandas porque el entorno se reinició otra vez: corrieron las 86, 85 dieron igual que antes y la única distinta es `ingresos.js`, la que se amplió (95 comprobaciones, todas bien, también con la letra de reemplazo con la que corre la regresión).

**No se vio en una tablet ni en un celular de verdad:** se midió en el navegador de prueba, con esos tamaños de pantalla.

## Lo que queda preguntado

- **Anotar solo en la hoja de Google del mes.** Se puede: la hoja recibe el renglón si alguien pega en ella un programa chico (de Google) y le da al sistema la dirección que ese programa entrega. Sin eso, el sistema no tiene cómo escribir en una hoja ajena. Mientras tanto están el tilde y Exportar.
- **"NRO CLIENTE".**

## Knowns

- Servidor (`ingresos.py`, 90 comprobaciones): cómo se pagó la seña en cada camino (cargar, editar, pestaña vieja, dólares, la seña del tablero, la nota de la planilla); el orden y el tipo de cada cobro; los totales; las dos listas; otro mes y un mes vacío; anotar, destildar, el cobro que cambia, el que ya no está y vuelve, el que no tiene fecha; el archivo exportado, renglón por renglón, con un nombre que empieza con "=" que no entra como fórmula; que mirar y exportar no escriben nada; que el Operador y Planos y bacha no entran; que el registro no lleva nombres ni montos.
- Pantalla (`ingresos.js`, 55 comprobaciones en la primera entrega y 95 desde que la caja cambió de lugar): la caja entera, el tilde, exportar, cambiar de mes, las dos listas, los avisos, el link al contrato, la caja escondida si no hay contratos; medidas (montos y tildes encolumnados, aire entre los días de 20 px o más); contraste en claro y oscuro, todo a 4,5:1 o más; tablet (planilla) y celular (tarjetas), con tildes de 32 px y botones de 44; y la ventana del contrato con los tres botones.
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
