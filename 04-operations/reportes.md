# Reportes (solo administradores)

> Pestaña creada el 18/11/2026 a pedido del dueño. Está en `/presupuestos/reportes.php` y solo la ven los administradores (permiso `reportes`). Tiene dos cosas: el **cierre del mes** y el **registro de acciones**.
>
> **Desde el 18/11/2026 se llama "Control".** El archivo (`reportes.php`), el permiso (`reportes`) y este doc conservan el nombre viejo para no romper links; en pantalla dice Control. Se sumaron los recordatorios y cambió la disposición: recordatorios a la izquierda (70 %), cierre del mes a la derecha (30 %), registro del día abajo. Desde el 9/12/2026, debajo de los recordatorios y en su misma columna van los ingresos del mes. **Desde el 10/12/2026 la caja de la derecha tiene solo "Para la carpeta física"** (el cierre de un mes, impreso): la parte que bajaba todo en un archivo salió de la pantalla. Ver "Cierre del mes", acá abajo.

## Regla: se puede borrar entera

Reportes no escribe nada en el sistema y nada depende de ella. Si se decide sacarla, se borran estos tres archivos y todo lo demás sigue igual (probado): la pestaña desaparece sola del menú.

- `site/public_html/presupuestos/reportes.php`
- `site/public_html/calculadora/api/cierre-mes.php`
- `site/public_html/calculadora/api/registro.php`

Desde el 9/12/2026 hay un archivo más, `site/public_html/calculadora/api/ingresos.php` (los ingresos del mes). Lo único que guarda es el tilde "Anotado" de cada cobro, en `bs-data/control/ingresos.json`, que nadie más lee. Si se borra, esa caja no aparece y nada más cambia.

**El respaldo no es parte de Control** (19/11/2026). La caja "Respaldo" está en esta pantalla, pero las copias las toma el sistema por su cuenta (`_copias.php`) y volver a una lo hace otro archivo (`copias.php`). Si se borra Control, las copias se siguen tomando; lo que se pierde es la pantalla para usar una. → `respaldo.md`

**La copia afuera tampoco** (12/12/2026). Va en la misma caja, debajo del respaldo: ahí se pone su contraseña y se ve cuándo salió la última. La copia la pide GitHub (`copia-afuera.php`) y la arma `_afuera.php`. Si se borra Control, las copias siguen saliendo con la contraseña que ya estaba; lo que se pierde es dónde ponerla o cambiarla y dónde ver el aviso en rojo. → `copia-afuera.md`

## Cierre del mes

> **10/12/2026: el archivo ya no se baja desde la pantalla.** El dueño mandó dos capturas de la caja, primero la parte "Para la carpeta física" y después la parte "Cierre del mes" (la del botón "Descargar"), y escribió: **"En Control a la derecha dejamos solo esto. El segundo adjunto queda redundante y desaturamos Control."**
>
> - **Qué quedó en la caja:** solo "Para la carpeta física", que pasó a ser su título: el texto, el mes, qué le falta y el botón de imprimir. Está más abajo, en "El cierre impreso de un mes". Debajo sigue la caja "Respaldo".
> - **Qué salió de la pantalla:** el título "Cierre del mes", su texto, el renglón que decía si el cierre se había bajado, las opciones de planos y fotos y el botón "Descargar".
> - **El servidor no se tocó.** `cierre-mes.php` todavía arma el archivo si se le pide (`?bajar=1`); no hay botón que lo pida. Lo que sigue en esta sección y en "El cierre del mes pasado" describe ese archivo y cómo se bajaba: queda como referencia, por si vuelve.
> - **Lo que cambia con eso.** Ese archivo era la copia de los datos que se guardaba fuera del hosting, en manos del dueño. Sin él quedan el respaldo, que vive en el mismo servidor, y las copias de Hostinger; la carpeta física guarda papel, no datos. Se le dijo al dueño al entregarlo. **Desde el 12/12/2026 la copia de afuera es la copia afuera** (todos los días, a un repo privado de GitHub): → `copia-afuera.md`.
> - **El recordatorio "Bajar el cierre"** (apagado) quedó sin botón al que mandar: no prenderlo sin rehacerlo.
> - No volver a poner el botón, ni borrar esa parte del servidor, sin preguntarle. → `01-strategy/decision-log/2026-12-10-en-control-queda-solo-la-carpeta-fisica.md`

La idea del dueño (18/11/2026): al final de cada mes se baja todo y se guarda dos veces, **una copia impresa y una digital**.

Desde el 8/12/2026 son dos cosas distintas, y la caja las separa:

- **El archivo** (la copia digital): la foto del sistema. Se baja desde el último día del mes. Es lo que sigue acá abajo.
- **El cierre impreso de un mes** (la carpeta física): los contratos de ese mes, una hoja por cliente. Se imprime cuando todo ese mes está pagado y archivado. Está más abajo, en "El cierre impreso de un mes".

- **El cierre de un mes se baja desde su último día** (28, 29, 30 o 31, según el mes) **y durante todo el mes siguiente** (dueño, 8/12/2026; antes, solo el último día). El último día del mes el botón baja el cierre de ese mes; cualquier otro día, el del mes pasado. Se puede repetir las veces que haga falta. El detalle está más abajo, en "El cierre del mes pasado".
- **Es una foto del sistema en el momento en que se baja**, no del último día del mes. Baja un archivo `blackstones-cierre-AAAA-MM.zip`, con el mes que se cierra.
- **Sirve para dos cosas:** una **carpeta por cliente** lista para guardar (su ficha, el presupuesto, planos, fotos de entrega y de bacha) y la **foto completa del sistema** de ese día.
- **Opciones:** las fichas, los contratos y los presupuestos adjuntos van siempre. **Planos, Fotos de entrega y Fotos de bacha** vienen tildados y se pueden destildar. Al lado de cada una dice cuántos archivos son y cuánto pesan.

Qué trae el ZIP:

| Archivo | Para qué |
|---|---|
| `LEEME.txt` | Qué es y cómo guardarlo |
| `para-imprimir.html` | Una hoja por obra, con sus datos, su contrato, su historial y sus fotos. Desde el 8/12/2026 cada obra entra en una sola hoja (el mismo formato del cierre impreso) y adelante va una carátula con el índice |
| `fichas.csv` | Todas las obras, para Excel |
| `contratos.csv` | Todos los contratos, de todos los meses, con su seña y pagos |
| `fichas/<N° Nombre>/` | La carpeta del cliente: `ficha.html` (su ficha, se abre e imprime sola, con sus fotos), el presupuesto adjunto de su contrato y las fotos tildadas |
| `datos/` | Los archivos del sistema tal cual, para poder reconstruirlo |

- **Qué obras entran:** las que están vivas en el tablero y las que se archivaron desde el cierre anterior (8/12/2026; antes, "las archivadas en el mes que se cierra"). Si nunca se bajó un cierre, van todas las archivadas.
- **No trae los usuarios ni sus contraseñas**: el ZIP se guarda fuera del sistema.
- **Tiene nombres, teléfonos, direcciones y plata de clientes.** No se sube al repo ni se manda por canales abiertos.

### El cierre del mes pasado (8/12/2026)

El dueño, el 8 de diciembre: "Ya rectifiqué noviembre. Pero no me dio chance de descargar para imprimir todo. ¿Qué hago?" El botón funcionaba solo el último día del mes y estaba apagado hasta el 31/12. Un mes se termina de corregir cuando ya empezó el siguiente, así que el cierre no puede depender de un solo día.

- **Qué cierre toca cada día.** El último día del mes, el de ese mes. Cualquier otro día, el del mes pasado. El botón dice cuál: "Descargar el cierre de noviembre de 2026". Ya no hay un día en que esté apagado.
- **Se puede repetir.** Si después de bajarlo se corrige algo, se vuelve a bajar: sale otra vez con el mismo nombre de mes y con el sistema como está en ese momento.
- **Qué dice la pantalla.** En ámbar, que ese cierre todavía no se bajó; en verde, cuándo se bajó ("se bajó hoy a las 10:22", "se bajó el 08/12/2026 a las 10:22"). Debajo, desde qué día se baja el de este mes. Después de descargar, el renglón cambia solo, sin recargar la pantalla.
- **El archivo y la hoja para imprimir lo dicen.** El ZIP se llama como el mes que cierra (`blackstones-cierre-2026-11.zip`); la hoja y el `LEEME.txt` dicen "Cierre de noviembre de 2026", de qué día y hora es la foto y que se bajó después de fin de mes.
- **Qué archivadas entran.** Las que se archivaron desde la primera vez que se bajó el cierre anterior (el del último mes que se bajó). Así una obra archivada sale siempre en el primer cierre que se baja después de archivarla, se baje tarde o se saltee un mes. Repetir la bajada de un cierre no corre esa fecha: lo que se archivó entre una bajada y la otra sale en las dos, la repetida y el cierre siguiente. Se prefirió que una obra pueda salir dos veces a que pueda no salir.
- **De dónde sale cuándo se bajó cada cierre.** Del registro de acciones, que es donde `cierre-mes.php` lo deja anotado al terminar (`que=cierre_del_mes_AAAA-MM`). No hay un archivo nuevo. Se leen los registros de los últimos 14 meses: una archivada dura un año, así que un cierre más viejo ya no cambia qué entra. Si esa línea faltara, el cierre siguiente traería archivadas de más, nunca de menos.
- **Lo que no cambia.** Solo administradores. El contenido del ZIP. El recordatorio "Bajar el cierre", que sigue apagado y, si un día se prende, habla solo del último día.

Lo que eligió quien lo hizo, y espera al dueño, está en el decision log: `01-strategy/decision-log/2026-12-08-el-cierre-del-mes-pasado.md`.

### El cierre impreso de un mes, para la carpeta física (8/12/2026)

El dueño lo pidió en tres mensajes, el mismo día:

- "Debería haber un segundo botón: imprimir cierre noviembre. Cada hoja es un cliente/obra. Todas esas hojas impresas luego deben guardarse en la carpeta física de noviembre."
- "En la hoja por cliente no olvides los planos o imágenes adjuntas."
- "No, disculpá. Un mes debería poder imprimirse el cierre, para guardado de carpeta física, cuando todo ese mes esté pagado y archivado."

El último corrige a los dos primeros: lo que se imprime no es la foto del sistema, es **el mes**, y recién cuando ese mes terminó de verdad.

**Qué es "el mes".** Los contratos de Relación-Contrato con fecha de ese mes. Noviembre son los contratos fechados en noviembre, se archiven cuando se archiven.

**Cuándo se puede imprimir.** Cuando todos esos contratos están:

- **pagados**: sin saldo en ninguna de las dos monedas, con la misma cuenta que hace Relación-Contrato en pantalla;
- **archivados**: con su obra enlazada ya archivada en el tablero.

Un contrato sin ficha en el tablero, o sin total, cuenta como que falta. El servidor no deja imprimir un mes incompleto, tampoco con el link directo (responde 409 y dice cuántos faltan).

**En la pantalla** (la caja "Para la carpeta física"; desde el 10/12/2026 es lo único que tiene y ese es su título):

- Un selector con los meses que tienen contratos, cada uno con su estado: "faltan 4 de 6", "completo, sin imprimir", "impreso".
- Propone solo el mes más viejo que ya está completo y sin imprimir. Si no hay ninguno, el del cierre que toca.
- Si al mes le falta alguno, los nombra con el motivo ("falta cobrar", "en Por instalar", "sin ficha en el tablero", "no tiene el total"). Cada nombre abre su contrato. No muestra montos.
- En ámbar, que el mes ya se puede imprimir. En verde, cuándo se mandó a imprimir. Sin color, que todavía le falta.
- El botón "Imprimir el cierre de noviembre de 2026" está apagado hasta que el mes está completo.
- Si no hay ningún mes con contratos, la caja lo dice ("Todavía no hay ningún mes con contratos.") y no muestra ni el selector ni el botón.

**Qué imprime.** El botón abre las hojas en otra pestaña y la ventana de imprimir aparece sola.

- Una carátula con el índice del mes (hoja, fecha del contrato, N°, nombre, material y día en que se archivó).
- Una hoja por contrato, en el orden de la fecha del contrato, numeradas ("Hoja 3 de 50").
- En cada hoja: los datos de la obra, su contrato (total y cobrado), el historial de etapas y sus planos y fotos (plano, entrega y bacha). Siempre con las fotos.
- **Cada cliente entra en una sola hoja.** Si no entra, la página achica primero las fotos, después la letra y después las fotos otra vez. La hoja mide 190 mm de ancho y se ajusta a 255 mm de alto, así entra igual en A4 y en Carta.
- **Lo que no es una foto no entra en la hoja:** un plano subido en PDF o un link de Drive. La hoja lo nombra ("se imprime aparte") y la página lo ofrece arriba, en un recuadro que no sale impreso, para abrirlo e imprimirlo desde ahí.
- Si una foto no carga, la página lo avisa, la saca y manda a imprimir igual.

**Qué queda anotado.** En el registro, que se mandó a imprimir ese mes (`que=imprimir_cierre_AAAA-MM`), sin nombres ni plata. De ahí sale el "se mandó a imprimir el...". El sistema sabe que se abrieron las hojas, no que el papel salió.

**Si el mes cambia después de impreso.** Un contrato nuevo con fecha de ese mes, o una obra que se devuelve al tablero, lo dejan otra vez incompleto: la pantalla lo dice, junto con cuándo se había impreso.

**Lo que no entra en ningún mes.** Una obra sin contrato: no tiene mes. Y los meses de más de 14 atrás: una archivada dura un año, así que sus obras y fotos ya no están.

**Dónde vive.** Todo en `cierre-mes.php` (`?imprimir=AAAA-MM`). Si un contrato está cobrado lo dice `bs_contrato_cobrado()`, en `_contratos.php`, que es una copia de la cuenta de la pantalla (`repartir()` en `relacion-contrato.php`): si se toca una, se toca la otra, y una prueba les pasa los mismos contratos a las dos. Las fotos las entrega `tablero-adjunto.php`, como en el tablero.

No se imprimió en papel: se midió el PDF que el navegador le manda a la impresora, en A4 y en Carta. Lo que eligió quien lo hizo, y espera al dueño: `01-strategy/decision-log/2026-12-08-el-cierre-impreso-de-un-mes.md`.

### Lo que el cierre del mes no cubre

Un error que pise datos a mitad de mes (como el cruce de dos clientes del 18/11/2026) no se arregla con el cierre del mes anterior. Para eso está, desde el 19/11/2026, el **respaldo**: una copia por hora, las últimas 25, y se puede volver a cualquiera desde esta misma pantalla. → `respaldo.md`

Al revés también vale: el respaldo vive en el mismo servidor, así que no reemplaza a una copia guardada afuera. Esa copia es, desde el 12/12/2026, la copia afuera (→ `copia-afuera.md`). Antes era el archivo del cierre del mes, que desde el 10/12/2026 no tiene botón (ver el recuadro de arriba).

## Ingresos del mes (9/12/2026)

Dueño, con la planilla del contador en la mano: "En tab Control necesitamos hacer algo: un control de contabilidad por meses. Lo que nos interesa es registrar los pagos por renglones. Pagos de diciembre sin importar de cuándo sea el contrato. Las señas y los nuevo pago, cada uno como renglón, todo ordenado por fecha. Más abajo debo ver los que entraron ese mes con su total y cuánto va abonado, y los que terminaron de pagar de otros meses. El máximo agrupador será el mes." Y: "¿Dónde puede estar el talón de Aquiles? Que no se anoten. Así que cada renglón debe tener un check de anotado." Y después: "La idea no es sobresaturar el sistema. La idea es que todo cierre: seña de contrato, tipo de pago, fechas." El porqué y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-09-ingresos-del-mes.md`.

**Va en la columna de los recordatorios, debajo** (dueño, 9/12/2026). La primera entrega la ponía a todo el ancho, entre las dos columnas y el registro, y dejaba un hueco vacío debajo de los recordatorios; al verla publicada marcó ese hueco y preguntó: "¿por qué no pusiste los ingresos en ese sector?". En la tablet parada y en el celular, que tienen una sola columna, también sigue a los recordatorios; después vienen el cierre, el respaldo y el registro. No volver a ponerla a todo el ancho sin preguntarle.

- **No se carga nada ahí.** Los renglones son la seña y los pagos de cada contrato, que se cargan donde siempre (Relación-Contrato; la seña, también desde el tablero). Si un cobro está mal, se corrige en su contrato: el nombre de cada renglón lo abre.
- **Un renglón por cobro, del mes en que entró,** sin importar de cuándo es el contrato. Van por día, con el día escrito entero y aire entre un día y el siguiente. Los renglones de prueba y los contratos de la papelera no cuentan.
- **Cada renglón dice:** el cliente y su N° de contrato; qué es; el monto en su moneda; cómo se pagó; y el tilde "Anotado".
- **Qué es cada cobro** (en la pantalla, corto; en el archivo que se exporta, con las palabras de la planilla del contador):
  - la seña de un contrato: "Seña · contrato nuevo" → `SEÑA - contrato nuevo del mes`
  - el pago con el que terminó de pagar: "Saldo · terminó de pagar" → `SALDO - termino de pagar`
  - cualquier otro pago: "Pago a cuenta" → `OBRA VIEJA / PENDIENTE`
  - Las dos primeras, si el cliente es de Publicidad/Página, dicen "· publicidad" → `… POR PUBLICIDAD`.
  - Con qué pago terminó de pagar lo dice la misma cuenta de Relación-Contrato (`bs_contrato_cobros()` en `_contratos.php`, que usa `bs_contrato_falta()`): no hay otra cuenta.
- **Arriba:** lo cobrado en el mes en cada moneda, y cómo viene el control: "Faltan anotar 5 de 9" (ámbar) o "Los 9 cobros están anotados" (verde); y, si hay, "2 sin cómo se pagó" y "1 cambió después de anotarse".
- **"Anotado"** es lo único que esta caja guarda: quién lo tildó y cuándo. Vive en su propio archivo (`bs-data/control/ingresos.json`), que nadie más lee.
  - **Si el cobro cambia después de anotado** (fecha, monto, moneda o cómo se pagó), el renglón lo dice, con cómo estaba cuando se anotó, y vuelve a contar como sin anotar: lo que quedó en la planilla ya no es lo que dice el sistema.
  - **Si el cobro se borra** (o su contrato va a la papelera), queda abajo en "anotados que ya no están en el sistema", para sacarlo también de la planilla. "Ya lo saqué" lo quita de la lista. Si el contrato vuelve de la papelera antes de eso, vuelve con su tilde.
- **Un cobro sin "cómo se pagó"** dice "Falta cómo se pagó", en ámbar. Se completa en su contrato. No es obligatorio para guardar.
- **Un cobro sin fecha** (puede venir de la planilla vieja) no cae en ningún mes: se avisa abajo, en todos los meses. Para ponerle la fecha se toca el lápiz de ese cobro en su contrato (desde el 14/12/2026; antes había que borrar el pago y cargarlo de nuevo: ver `relacion-contrato.md`, "Un pago registrado se corrige").
- **Más abajo, dos listas:**
  - **Entraron en el mes:** los contratos con fecha de ese mes, con su total, lo abonado hasta hoy y lo que falta (o "Pagado"). Desde el 9/12/2026 la fecha de un contrato con seña es la de su seña.
  - **Terminaron de pagar en el mes, de otros meses:** de qué mes es cada uno y qué día terminó.
- **Exportar** baja `blackstones-ingresos-AAAA-MM.csv` (se abre con Excel o se importa en la hoja de Google), con las columnas que pidió el dueño: `FECHA; CLIENTE; TIPO DE COBRO; N° CONTRATO; MONTO; COMO PAGÓ; NOTA`.
  - Un cobro en dólares sale escrito "USD 500": así no se suma con los pesos de la columna.
  - En NOTA va la nota del pago (si tiene) y a qué dólar va el cobro. En un cobro en dólares, también sus pesos: "dólar a 1.645 = $ 822.500".
  - El dueño escribió "NRO CLIENTE" en la segunda columna; se puso el nombre del cliente, que es lo que lleva esa columna en la planilla del contador ("CONCEPTO: cliente / cobro"). **Falta que lo confirme.**
- **Un cobro en dólares dice también sus pesos (dueño, 10/12/2026).** "En Control, por ejemplo [un cliente], me muestras los 200 USD y los 315.000 correspondientes, para ver lo visualizado." Debajo del monto en dólares van los pesos, más chicos, y el renglón dice a qué dólar ("dólar a 1.575"). El dólar es la cotización del cobro o, si no tiene, el dólar del contrato, que es el de su seña ("todo toma el dólar de la fecha de la seña"; `bs_contrato_dolar()` en `_contratos.php`). Si no se sabe (el contrato no tiene seña, o de su día no hay dato), no se muestran pesos. El total de arriba sigue en cada moneda: no se suman los pesos de la cuenta. → `relacion-contrato.md`, "El dólar del contrato es el de la seña"
- **Tocar un nombre abre su contrato ahí mismo (dueño, 10/12/2026).** "Desde Control, si doy click en el nombre debería abrir la ficha ahí mismo, no llevarme a Relación." Vale para todos los nombres de Control que llevan a un contrato (los ingresos, los que entraron, los que terminaron de pagar, los cobros sin fecha, los que faltan para el cierre). Se abre la ventana del contrato encima de Control: es la de Relación-Contrato, esa misma página adentro de un marco (`relacion-contrato.php?contrato=<id>&solo=1`), no una copia. Al guardar se cierra sola y Control vuelve a pedir los ingresos y el cierre; "Cancelar" la cierra sin guardar; tocar afuera o Escape no la cierran. Mientras está abierta, lo de atrás queda fuera del teclado. Una foto del contrato se abre usando toda la pantalla, tan grande como en Relación-Contrato. Cada contrato se abre en un marco nuevo, que se saca al cerrar: así el botón "atrás" del navegador sale de Control de una (`ctoAbrir()`; no reusar un solo marco cambiándole la dirección). Con Ctrl o con la rueda, el link va a Relación-Contrato como antes. → `01-strategy/decision-log/2026-12-10-el-contrato-se-abre-desde-control.md`
- **Las flechas** cambian de mes. Un mes sin cobros lo dice y no deja exportar.
- **El renglón tiene tres formas, según el lugar que tiene la caja** (no según la pantalla: en una computadora la caja mide lo que su columna, unos 830 px). La página lo mide (`inAncho()` en `reportes.php`) y vuelve a medir si la ventana se achica o la tablet se gira:
  - **Planilla** (720 px o más para los renglones: una computadora, una tablet parada): cinco columnas en un renglón, nombre, qué es, monto, cómo se pagó y tilde.
  - **Dos renglones** (de 520 a 719 px: una tablet acostada, una ventana chica): arriba el nombre con su N° y el monto; debajo, qué es y, bajo el monto, cómo se pagó; el tilde al costado. Ahí la planilla quedaba apretada, con textos partidos en tres renglones.
  - **Tarjeta** (menos de 520 px: el celular): una cosa por renglón.
  - En las tres, los montos terminan en la misma línea y los tildes van encolumnados. Cada renglón es su propia grilla, así que ninguna columna se mide por lo que tiene adentro: si una se pone en `auto`, un monto largo corre las demás. Un monto más largo que su columna crece hacia la izquierda y sigue terminando donde los demás.
- **El color dice una sola cosa:** ámbar, pide una acción; verde, anotado. No hay color nuevo.
- **En el registro** queda "Marcó un cobro como anotado", "Le sacó a un cobro la marca de anotado" y "Bajó los ingresos del mes", sin el nombre ni el monto.
- **Dónde está:** `site/public_html/calculadora/api/ingresos.php` y la caja `#cajaIng` de `reportes.php`. Si se borra `ingresos.php`, la caja no aparece y nada más cambia. Si se borra Relación-Contrato, tampoco aparece.
- **Lo que no hace todavía:** anotar solo en la hoja de Google del mes. El dueño lo nombró como alternativa al tilde ("o simplemente poner Anotar y que se agregue solo al Google Sheet de ese mes"). Se puede hacer, pero necesita que alguien pegue un programa chico en esa hoja; está preguntado.

## Registro de acciones

Quién hizo qué y a qué hora, **en el día**. Abre siempre en hoy y se actualiza solo cada 15 segundos (dueño, 18/11/2026: "lo que quiero ver es el real time del día"). Va de lo más nuevo a lo más viejo, de a 20, con "Ver más". Se puede filtrar por usuario, buscar por texto (una obra, una acción) y, con el selector de fecha, mirar un día anterior: se ve un día por vez, nunca mezclados.

- **Se anota cada cambio que se guarda**: tildes (cuál y si se tildó o destildó), cambios de etapa, turnos, altas y bajas de fichas y contratos, pagos, usuarios. Mirar una pantalla no deja registro; entrar y salir, tampoco.
- **No guarda nombres de clientes, plata ni el texto de las notas.** El nombre de la obra se busca en el momento de mostrarlo. Tampoco guarda contraseñas: el tilde del tablero se anota como `tilde=`, nunca como `clave=`, que es como se llama el campo de la contraseña.
- **La hora es siempre la de Argentina (UTC-3).** Las líneas nuevas terminan en `ART` y ya se anotan así. Las anteriores al 18/11/2026 se anotaron con la hora del servidor (UTC, 3 horas adelantada): `registro.php` les resta las 3 horas al mostrarlas. El archivo no se reescribe.
- Vive en `bs-data/usuarios/registro-AAAA-MM.log`, un archivo por mes. Lo escribe `auth_registrar()` (`calculadora/auth_check.php`); Reportes solo lo lee.

## Recordatorios (18/11/2026)

El dueño: "¿Por qué hacer el recordatorio fuera del sistema cuando se puede hacer adentro más fácil?" y "super organizado, pero no saturado bajo ningún motivo: simple y efectivo". Se descartó Telegram.

- **Qué es un recordatorio:** algo con fecha, que una persona puede hacer hoy, y que desaparece cuando se hizo. Lo que es un estado (atrasadas, plazo vencido, fichas sin contrato) no va acá: ya está en el tablero.
- **No se guardan.** `calculadora/api/control.php` los calcula cada vez leyendo el tablero. Lo único que se guarda es el tilde "Hecho" de cada uno (`bs-data/control/hechos.json`), con quién y a qué hora. Los tildes de más de 45 días se borran solos.
- **Confirmar los turnos** de un día de medición o de instalación (el primero que se hizo).
  - Aparece **dos días hábiles antes** (lunes a viernes): un bloque de sábado y otro de lunes aparecen los dos el jueves. Se va cuando pasa ese día.
  - Dice cuántos turnos son, cuántos ya están en "Turno confirmado" y cuántos no tienen hora. Abajo nombra las fichas que faltan confirmar. No trae teléfonos: "Ver la ruta →" abre el Cronograma del calendario en ese día, que es donde están.
  - **"Hecho"** lo tilda una persona cuando ya les avisó. Si después se suma un turno a ese día, vuelve a quedar pendiente y lo dice.
  - Si todas las obras de ese día tienen "Turno confirmado" en su ficha, se da por hecho solo.
- **Por qué el de turnos queda hasta el mismo día:** aparece dos días hábiles antes y sigue hasta el día del turno inclusive ("es hoy"), porque un turno sin confirmar el mismo día es justo el que más importa. Se va al día siguiente, o antes si todas las obras quedan en "Turno confirmado" o se marcan Medido / Instalado.

### Qué está prendido (18/11/2026)

El dueño, después de verlos todos en uso: "Por los momentos vamos a dejar solo aviso de confirmación medir y aviso de confirmación instalar. Nada más."

- **Se muestran solo los dos de "Confirmar los turnos"** (medición e instalación).
- **Abajo de cada uno dice qué fichas faltan confirmar** (dueño: "abajito debe aparecer qué ficha es"): nombre y N°, en orden de hora, cada una con link a su ficha en el tablero. Nombra hasta seis; si hay más, dice "y N más". El N° es el que muestra el tablero; el código interno no se ve.
- **Una mesada que se retira (4/12/2026).** En "Confirmar los turnos de instalación" entra el día en que el cliente pasa a buscarla, y el detalle lo dice ("2 turnos · 0 de 2 confirmados · 1 es un retiro"); si ese día son todos retiros, el título es "Confirmar el retiro del ...". El retiro sin hora no cuenta como "sin hora". En "Confirmar los turnos de medición" no entra: en Por medir esa ficha no tiene turno que confirmar, y no deja el recordatorio abierto. No es un recordatorio nuevo: son los dos de siempre. Y entre los apagados, "Completar los datos de la medición" no le reclama la dirección a una que se retira ("si se retira, no nos interesa su dirección"); el teléfono, sí. → `tablero-obras.md`, "Se retira"
- **Los demás quedaron apagados, no borrados.** Siguen escritos en `control.php` con sus pruebas. La lista de los prendidos es `$BS_CONTROL_PRENDIDOS`, arriba de ese archivo: para volver a prender uno se suma su tipo ahí, con el OK del dueño.
- **No se armaron** (quedaron aprobados antes del apagón, por si vuelven): el aviso de seña distinta entre tablero y contrato, solo para contratos nuevos; y un tilde "Plano y monto rectificados" en Por medir, que no frenaría el pase a Por cortar.
- Con un solo grupo en pantalla, el rótulo del grupo no se muestra.

### Los que hay escritos, por grupo (hoy solo está prendido "Confirmar los turnos")

El dueño aprobó cada uno (los cuatro primeros el 18/11/2026; los nueve siguientes el mismo día, de una lista de la que rechazó uno). En pantalla van en este orden, con un rótulo chico por grupo.

| Grupo | Recordatorio | Cuándo aparece | Cuándo se va solo | Lleva a |
|---|---|---|---|---|
| Turnos | **Marcar o reprogramar** las mediciones / instalaciones que ya pasaron | Turno de los últimos 14 días sin "Medido" / "Instalado" | Al marcarlas o cambiarles el día | Cronograma |
| Turnos | **Confirmar los turnos** del día | 2 días hábiles antes, hasta el día | Todas en "Turno confirmado" | Cronograma de ese día |
| Turnos | **Completar los datos de la medición** | El día hábil anterior, solo si a alguna le falta dirección o teléfono | Al completarlos | Cronograma de ese día |
| Turnos | **Preparar la instalación** | El día hábil anterior, solo si a alguna le faltan instaladores o "Dirección confirmada" | Al tildarlos | Cronograma de ese día |
| Taller y plazo | **Dar turno de instalación** | Por instalar, sin día u hora, plazo a 7 días o menos (o vencido) | Todas con turno | Cronograma de instalación |
| Taller y plazo | **Apurar** lo que vence en 5 días o menos | Plazo a 5 días o menos (o vencido) y sigue en Por cortar o Por fabricar | Al pasar a Por instalar | Tablero |
| Taller y plazo | **Pedir la placa** | Ya medida y sin "Tenemos la placa" | Al tildarla | Tablero |
| Taller y plazo | **Pasar a cortar** | Medida hace más de 2 días, con placa y seña, y sigue en Por medir | Al pasar a Por cortar | Tablero |
| Taller y plazo | **Cerrar lo ya instalado** | "Instalado" hace más de 2 días y sigue en Por instalar | Al pasar a Por archivar | Tablero |
| Plata y contratos | **Cobrar la seña** | Ya medida y sin "Trajo la seña" | Al tildarla | Tablero |
| Plata y contratos | **Cargar en Por medir** un contrato | Contrato cargado hace 2 días o más, sin enlazar con el tablero | Al cargarlo o enlazarlo | Relación-Contrato |
| Plata y contratos | **Adjuntar el presupuesto** al contrato | Al presupuesto de la calculadora le quedan 15 días o menos de sus 180, y el contrato no lo tiene adjunto | Al adjuntarlo | Relación-Contrato |
| Fin de mes | **Bajar el cierre** | Solo el último día del mes | Cuando alguien lo baja (lo lee del registro) | El cierre, en la misma pantalla |

Detalles que no se ven en la tabla:

- **Una obra no se repite.** "Pasar a cortar" no cuenta las que esperan la placa o la seña: esas ya están en su propio recordatorio, que dice qué las frena.
- **El presupuesto sigue durando 180 días.** Los "15 días" de "Adjuntar el presupuesto" son la anticipación del aviso, no un plazo nuevo. La cuenta es la misma de la limpieza nocturna (`cleanup-retention.php`): 180 días desde la última vez que se tocó. Si ese N° ya es una obra (viva o archivada) no avisa: ahí el presupuesto tiene otro reloj.
- **"Cargar en Por medir" mira solo contratos de los últimos 30 días** (por la fecha del contrato), para que los históricos importados no hagan ruido. Los de prueba no cuentan.
- **Si Relación-Contrato no está instalada**, los dos que leen contratos simplemente no aparecen; el resto sigue.
- **Los que no son de un día puntual son de todos los días:** el "Hecho" vale por hoy. Si mañana siguen sin resolverse, vuelven a aparecer. Marcado "Hecho", cualquiera vuelve a quedar pendiente si después se le suma una obra, y lo dice.
- **Ninguno trae teléfonos, direcciones ni plata.** Dicen cuántas obras son, nombran las fichas (nombre y N°) y llevan a la pantalla donde están.
- **Orden:** por grupo; dentro de cada grupo, por fecha (lo que ya pasó, después lo más cercano). Nunca hay más de un renglón por tipo (salvo los de turnos, que van uno por día).
- **En pantalla:** primero los pendientes, por grupo; abajo, "Hechos", tachados. Sin pendientes dice "No hay nada para recordar hoy". Se actualiza solo cada minuto.
- **Ningún renglón empieza con "·" (dueño, 14/12/2026, del barrido: "1, 2, 4").** En el celular, el link ("Ver la ruta →") bajaba de renglón con su punto adelante. Ahora, si con su punto entra en el renglón, va como siempre; si no, baja entero a su propio renglón, sin el punto. Lo decide `recAjustar()`, cada vez que se dibuja la lista, cuando cambia de ancho y cuando terminan de llegar las letras. Los demás puntos (los del detalle, "Hecho por …" y la lista de fichas) van pegados a lo de antes con un espacio duro, como en los ingresos del mes: si el texto baja, el punto queda al final del renglón de arriba. En la computadora y en la tablet se ve igual que antes. Decision log: `01-strategy/decision-log/2026-12-14-tres-arreglos-del-barrido.md`.
- **Solo lo ven los administradores**, como el resto de Control.
- **Para sumar un tipo nuevo:** se agrega en `control.php` (cada uno arma su `id`, título, detalle y link). Antes, preguntarle al dueño: la regla es cero ruido.

## En la tablet (17/12/2026)

Control se midió en siete tablets, con la pantalla táctil, junto con el resto del sistema (dueño: "El supervisor usa tablet, nosotros PC. Asegurate de que en la tablet el responsive, lo adaptado, esté perfecto, en todo sentido, sobre todo el tablero"). No se salía nada de la pantalla ni había errores. Lo que cambió, solo en pantallas táctiles (la computadora con mouse no cambió: se midió caja por caja):

- **Los campos del registro y el mes del cierre** tienen letra de 16 px y miden 44. El iPad hacía zoom solo al tocarlos.
- **"Ver más" mide 44.** Los botones del respaldo miden 40 y se tocan en 44, como ya pasaba con los de la copia afuera.
- **La barra de páginas, el cerrar sesión y quién está trabajando** miden 44. El interruptor claro/oscuro (30 de alto) y el círculo de quién está trabajando (26 o 32 de ancho) se dibujan igual y se tocan en 44.
- **Los nombres y "Ver la ruta →" siguen siendo links de texto,** del tamaño de la letra.
- **El tilde "Hecho" de un recordatorio sigue en 32,** como desde el 18/11/2026.

Decision log: `01-strategy/decision-log/2026-12-17-tablero-en-vivo-fabricando-y-tablet.md`.
