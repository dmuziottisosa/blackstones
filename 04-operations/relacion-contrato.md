# Relación-Contrato

> Lo administrativo de cada obra: el contrato, su total y lo cobrado. Primera versión: 16/11/2026.
> Página: `blackstones.com.ar/presupuestos/relacion-contrato.php` (misma contraseña del equipo).

## Qué es

Un renglón por contrato. Nace cuando el cliente dice que contrata y se le coordina la medición, **antes** de que exista una ficha en el tablero. El tablero y el calendario siguen siendo lo operativo; esto es la plata.

## Campos del renglón

Los definió el dueño (16/11/2026), sobre la planilla que ya usaba:

| Campo | Notas |
|---|---|
| Contrato (N° de la calculadora) | Es la columna "contrato" de la planilla del equipo ("0042 - calcu"): el N° del presupuesto. No es obligatorio, pero debería estar: sin N° el renglón muestra "Sin N°" en ámbar |
| Fecha del contrato | Define en qué mes aparece |
| Vendedor | Lista cerrada (dueño, 16/11/2026): Laura, Sol, Diego, Jose, Lara, Dioge. Se edita en `$BS_CONTRATO_VENDEDORES`, en `_contratos.php` |
| Procedencia | Lista cerrada de dos opciones (dueño, 20/11/2026): **Alberdi** y **Publicidad/Página**. Hasta ese día eran cinco; ver "Procedencia: dos opciones y un filtro", más abajo. Se edita en `$BS_CONTRATO_PROCEDENCIAS` |
| Cliente, Teléfono, Dirección | El teléfono vale pegado de WhatsApp ("+54 9 11 5555-1234", incluso con los caracteres invisibles que agrega) o como diez dígitos ("1155551234"). Son el mismo número: se guarda y se muestra "11 5555-1234". Se ve debajo del nombre y abre WhatsApp con un toque. El buscador lo encuentra en cualquiera de los dos formatos |
| Material | Sugiere del catálogo de la calculadora ("Marca · Color") |
| Medidas | Texto libre |
| Total del contrato | En dólares y/o en pesos, por separado |
| Seña | Monto, cómo se pagó (que dice también la moneda) y fecha. Desde el 10/12/2026 se registra con su botón, como un pago, y queda como el primer renglón de "Cobros" (ver "La seña se registra, como un pago"). Si se cobró en una moneda y el contrato está en la otra, o si pasa del total de su moneda y el contrato tiene también total en la otra (8/12/2026), lleva la cotización del dólar (ver abajo). Si es en dólares, la cotización se le puede anotar siempre (8/12/2026). El porcentaje del total ya no se dice (10/12/2026) |
| Pagos | Fecha, monto y cómo: efectivo en pesos, efectivo en dólares, transferencia o punto de venta (8/12/2026). Con cotización cuando hace falta |
| Saldo pendiente | Se calcula solo: total menos seña menos pagos, ya convertidos. "Cobrado" muestra lo que entró de verdad, en cada moneda |
| Factura | Sí / No / Cons. final (o sin marcar) |
| Muebles colocados | Sí / No (o sin marcar) |
| Pileta | Nuestra / Del cliente / No lleva, igual que en el tablero, así se copia tal cual. Con "Nuestra" o "Del cliente" aparece **Modelo de pileta** (de la del cliente, si se sabe). Hasta el 7/12/2026 el modelo se anotaba solo con la nuestra |
| Se retira | Sí / No (o sin marcar). El cliente pasa a buscar la mesada. Va al lado de la dirección; con "Sí" la dirección no se pide, pero se puede cargar (15/12/2026), y su ficha del tablero tiene otros tildes en Por medir y en Por instalar (4/12/2026; ver "Se retira", más abajo) |
| Medición coordinada | Opcional; es la fecha que se copia al tablero |
| Notas | Caja grande, arriba de la ficha: es donde van los detalles del contrato. Hasta 4000 caracteres, conserva los renglones. El primer renglón se ve en la lista |

## Va por mes, y se lee como una planilla de control

Criterio del dueño (16/11/2026): **no es un tablero de indicadores, es un centro de control de contratos y clientes. Lectura clara, control preciso.** Por eso la pantalla es una planilla, con columnas fijas y números alineados; nada decorativo.

- **Un mes por vez**, según la fecha del contrato, con flechas. El buscador busca en todos los meses. **El teléfono se encuentra como venga (dueño, 20/11/2026):** pegado de WhatsApp ("+54 9 11 5555-1234"), con el 9 adelante ("9 11 5555-1234"), con 0 y 15 ("011 15 5555-1234"), todo junto ("1155551234") o sin la característica ("5555-1234"). A medio escribir ya va mostrando, y con solo el prefijo ("+54 9") no esconde nada. Un N° corto se sigue buscando como texto. Antes no reconocía el 9 suelto adelante ("9 11 …") ni el 0 con el 15.
- **Franja de resumen**, en un renglón: contratos (y cuántos están completos), contratado, cobrado, por cobrar del mes, y por cobrar de todos los meses. Desde el 11/12/2026 ningún monto queda cortado: si no entra, los números se achican apenas o cada monto va en su renglón (ver "La pasada de lupa").
- **Filtros** con su cantidad: Todos, Con saldo, Pagados, Sin cargar al tablero, Sin verificar, Sin N°, Completos. Desde el 10/12/2026 están adentro de un solo botón, "Filtros" (ver "Los filtros, en un solo botón").
- **Columnas:** Fecha, Contrato (el N°), Cliente (debajo: vendedor y procedencia), Material (debajo: medidas), Total, Cobrado, Saldo, Factura, Muebles, Pileta, Tablero y Notas. Fecha y Cliente ordenan la planilla al tocarlas.
- **Pie con la suma** de lo que se está viendo, debajo de Total, Cobrado y Saldo.
- **Un número no contradice a otro:** resumen, filtros y pie cuentan los mismos renglones. Los de prueba cuentan mientras existan, y el cartel lo dice.
- En pantallas medianas se ocultan primero Notas (queda un punto ámbar al lado del nombre) y después Factura / Muebles / Pileta; todo sigue en la ficha. Por debajo de 1100 px cada contrato es una tarjeta.

## El presupuesto del contrato: tres casos

Definido por el dueño (16/11/2026):

1. **Vacío:** no pasa nada. El renglón dice "Sin N°".
2. **Con N° de presupuesto:** el contrato queda enlazado con ese presupuesto de Presupuestos. La ficha lo busca mientras se escribe y muestra de quién es y su total, con el link para verlo; si el N° no existe, lo avisa (y en la planilla queda un "?" al lado del número).
3. **Con el PDF o Excel del presupuesto adjunto:** el contrato queda **VERIFICADO** (sello dorado al lado del nombre, en la planilla y en la ficha).

**Solo el archivo adjunto verifica.** El N° enlaza, pero no pone el sello. Un archivo por contrato (PDF, .xlsx o .xls, hasta 10 MB); subir otro reemplaza al anterior. El límite de Hostinger no es problema: `uploadMaxFilesize` y `postMaxSize` están en 1024M (verificado por el dueño en el panel, 17/11/2026; ver `deploy-notes.md`, sección 1 bis). El filtro "Sin verificar" muestra los que no lo tienen. El archivo acompaña al contrato a la papelera y se borra con él a los 30 días.

### Por qué solo el archivo verifica

El presupuesto dura **180 días** en la pestaña Presupuestos y después se borra (regla del dueño, 16/11/2026; ver `01-strategy/decision-log/2026-11-16-la-etapa-la-dicta-el-tablero.md`). Pasado ese tiempo el N° deja de existir: la planilla muestra un "?" al lado del número y la ficha lo explica. El archivo adjunto no se borra: es lo que queda del presupuesto. Los contratos y sus adjuntos no se borran solos.

## Cobros en otra moneda: la cotización

Decisión del dueño (16/11/2026). Los contratos se hacen en pesos y muchas veces se cobra en dólares. Sin cotización, el saldo quedaba partido ("debe pesos" y "a favor dólares").

- Un cobro (seña o pago) se descuenta del total de **su misma moneda**. Si ahí no queda saldo, o el contrato no tiene total en esa moneda, se descuenta del otro y **pide la cotización del dólar**.
- El campo viene con el **dólar del día** (`/calculadora/dolar.php`, el mismo que usa la calculadora) y se puede cambiar. Cada cobro guarda la suya: `cotizacion` y `aplica` (de qué total se descuenta). **Desde el 10/12/2026 "Dólar del día" es el oficial venta del día de la seña, y un pago ya no pide cotización: va al dólar del contrato, que es el de la seña.** Ver "El dólar del contrato es el de la seña", más abajo.
- En la lista de pagos queda a la vista: "Efectivo · a $ 1.580 = $ 790.000 · USD 500". **Cobrado** muestra lo que entró de verdad (USD 500); **Saldo**, lo que falta ya convertido.
- **El porcentaje de la seña ya no se dice (dueño, 10/12/2026).** Hasta ese día, debajo de la seña decía "La seña es el 34% del total. Lo habitual: 50%, o 75% si no hay muebles", en ámbar si quedaba por debajo. "Quitamos estos mensajes de la seña; no nos interesa, la seña es la seña. Lo que sí marcamos como siempre cuando hay discrepancia." El aviso de la seña que no coincide con el tablero sigue.
- La seña que llega del tablero no trae cotización: el contrato conserva la que tenga anotada para esa moneda.
- **A una seña en dólares se le puede anotar siempre la cotización (dueño, 8/12/2026).** "Si la seña es en dólares debería poder añadir la cotización del dólar." Con la seña en dólares el campo está aunque la cuenta no lo necesite: ahí es opcional, viene vacío (no propone el dólar del día) y al escribirla dice a cuánto equivale ("USD 500 = $ 782.500. Queda anotada con la seña"). No cambia el saldo ni lo cobrado. Se lee después en la ventana de solo mirar ("USD 500 · dólar a $ 1.565") y sale en el cierre del mes. → "Lo que sobra de un cobro va al otro total", al final.
- **Lo que un cobro pasa del total de su moneda se descuenta del otro (8/12/2026).** En un contrato con total en dólares y en pesos, una seña en pesos más grande que el total en pesos ya no deja plata "a favor": cubre los pesos y lo que sobra se descuenta de los dólares, con la cotización del cobro. → "Lo que sobra de un cobro va al otro total", al final.

## Completo: cuándo un contrato cierra limpio

Definición del dueño (16/11/2026): un contrato está **completo** con tres cosas: **N° puesto, presupuesto adjunto y enlazado con el tablero**.

- La ficha lo muestra arriba, con un punto verde por cada una.
- El resumen del mes dice "X de N completos" y hay un filtro "Completos". Lo que falta se persigue con los otros filtros (Sin N°, Sin verificar, Sin cargar al tablero).

## Obras en el tablero sin contrato

Cada obra viva del tablero tendría que tener su contrato. Si hay alguna que no, la página lo avisa arriba ("Hay 3 obras en el tablero sin contrato") y las lista.

- **Crear contrato** arma el renglón con lo que la ficha ya tiene (cliente, teléfono, dirección, material, pileta, seña) y lo deja **enlazado**. Queda con fecha de hoy y sin total: eso se completa a mano. Si la obra vino de la calculadora, lleva su N°.
- **Crear los N** hace lo mismo para todas.
- Una ficha no puede tener dos contratos (el servidor lo rechaza).

## Papelera (30 días)

Decisión del dueño (16/11/2026): nada se borra de una.

- **Borrar contrato** lo manda a la papelera con sus pagos y su presupuesto adjunto. Se recupera desde el botón "Papelera" durante 30 días; después se borra de verdad.
- Si estaba enlazado, su ficha va a la papelera del tablero y vuelven los dos juntos al restaurar cualquiera.
- Los renglones de prueba no pasan por la papelera.

## Carga de los contratos de las fichas del tablero

Regla del dueño (16 y 17/11/2026): **se parte del tablero.** Cada ficha viva recibe su contrato; los datos salen de la planilla que el equipo llevaba en Excel cuando esa ficha está ahí. Las filas de la planilla sin ficha en el tablero **no se cargan**. El sistema se adapta al formato de la planilla, no al revés.

La primera versión hacía el camino inverso (recorría la planilla y buscaba fichas) y el dueño la frenó antes de correrla: "iba a cargar de más".

1. Se sube por FTP `bs-data/contratos/importar.json` (fuera de `public_html`; los datos de clientes no pasan por el repo). Es solo la fuente donde se busca.
2. Se abre `/calculadora/api/contratos-importar.php` con sesión iniciada. Muestra, ficha por ficha, qué contrato le toca y por qué. No toca nada.
3. Se confirma y recién ahí se cargan, enlazados. El archivo subido **se borra** del servidor.

Cómo encuentra el contrato de cada ficha, en orden: por N° de presupuesto, por teléfono y por nombre.

**Un nombre solo no alcanza** (17/11/2026). En la planilla y en el tablero los clientes figuran casi siempre con el nombre de pila, y hay varios iguales. Para aceptar una coincidencia por nombre tiene que acompañarla algo más:

- el **teléfono casi igual** (diez dígitos con hasta dos cambiados: error de tipeo),
- la **misma dirección** (comparten la altura y una palabra de la calle), o
- la **misma seña** (lo cobrado según la planilla, en pesos, con hasta $ 1.000 de diferencia).

Si nada de eso coincide, la ficha se toma como "no está en la planilla" y la vista previa nombra al homónimo que descartó. Se llegó a esta regla simulando la carga contra el tablero exportado el 16/11: con nombre y fecha solos, una ficha quedaba enlazada con el contrato de otro cliente del mismo nombre.

**La fecha de medición desempata** (dueño, 17/11/2026). El contrato se firma cerca de la medición: en la planilla de octubre y noviembre, de 33 días antes a 5 días después. Entre dos filas posibles va la de fecha más cercana; si no alcanza para decidir, queda **sin tildar** con el motivo escrito.

**Ficha que no está en la planilla:** el contrato se arma con lo que tiene la ficha (cliente, teléfono, dirección, material, pileta, seña), con la fecha de la medición y sin total. Queda una nota en el contrato.

**La seña no se pisa.** El contrato se carga con lo que dice la planilla, tal cual (seña y pagos, con su cotización si fueron en dólares). Si la seña del tablero es otra, la vista previa lo avisa y el contrato va a mostrar el aviso; no se cambia ninguno de los dos.

**Antes de subir la planilla, se recorta.** Con el tablero exportado se simula la carga en local y al servidor viajan solo las filas que resultaron ser de una ficha. Las demás no salen de la máquina.

El tablero solo se lee.

Cómo se pasó la plata de la planilla (16/11/2026):

| En la planilla | En el sistema |
|---|---|
| "Total contrato" | Total en pesos |
| "Seña" (lo cobrado hasta hoy, en pesos) | Si el detalle de cobros suma eso: el primer cobro es la seña y los demás, pagos |
| Cobro en dólares | Pago en USD con la cotización que resulta de la propia planilla (1530 a 1570), descontado de los pesos |
| Detalle que no suma lo cobrado, o sin detalle | Un solo cobro por el total cobrado, y una nota en el contrato para revisarlo |
| "0042 - calcu" | N° de contrato 0042 |
| Vendedor "solci", "lau" | Sol, Laura |

`status: hypothesis`: las cuatro columnas de montos en pesos no tenían encabezado en lo que se pegó, así que el medio (efectivo o transferencia) queda sin marcar.

## Los puntitos de cada renglón

Menú con: copiar N° de presupuesto, copiar teléfono (como diez dígitos, listo para pegar en WhatsApp), copiar dirección, **desenlazar del tablero** y borrar contrato (va a la papelera). Lo que el renglón no tiene sale apagado.

**Desenlazar (17/11/2026)** no borra nada: el contrato queda suelto, con su total y sus pagos, y la ficha sigue en el tablero y en el calendario. Antes de soltarlo, el contrato se queda con los datos que venían de la ficha (cliente, teléfono, dirección, material). Se puede volver a enlazar.

## Enlace con el tablero

- **Por defecto el renglón está suelto**: no toca el tablero.
- Hay **tres formas de enlazar**, todas desde acá:
  1. Crear el contrato y usar **"Cargar en Por medir"**: crea la ficha, ya enlazada.
  2. **"Enlazar con el tablero"**: aparece sola en el renglón cuando la obra de ese contrato ya está en el tablero. La reconoce por el **N° de presupuesto** o, si no, por el **teléfono** (los diez dígitos iguales y una sola ficha sin contrato con ese teléfono). Muestra la obra antes de enlazar, y al guardar la ficha del contrato se ofrece ahí mismo. No crea ni cambia nada en el tablero.
  3. **"Obras en el tablero sin contrato" → "Crear contrato"**: el camino inverso, desde la ficha.
- **Una ficha cargada a mano no tiene N° de presupuesto** (17/11/2026): por número no se la busca, aunque el N° del contrato coincida con su número interno. Se enlaza por teléfono o por la vía 3.
- El enlace es un dato aparte del N°: sacarle o corregirle el N° a un contrato no lo desenlaza. Para eso está "Desenlazar".
- **"Cargar en Por medir"** crea la ficha en el tablero y copia solo lo que el tablero ya tiene: cliente, teléfono, dirección, material, pileta, fecha de medición y seña. Total, pagos y el resto quedan acá.
- Si el renglón tiene **N° de presupuesto**, en vez de crear una ficha aprueba ese presupuesto. Si ese presupuesto ya estaba en el tablero, avisa y ofrece "Enlazar con el tablero". **Si ese N° es el presupuesto de otra persona, no se carga** y dice de quién es cada uno (18/11/2026).
- **Es la única forma de cargar una obra (18/11/2026, decisión final del dueño).** El tablero ya no tiene "Cargar obra". Un contrato sin enlazar dice **"No existe en el tablero"** y ofrece el botón.
- **El Operador también (18/11/2026):** crea y edita contratos, carga la seña y los cobros, adjunta el presupuesto, borra contratos y ve la papelera. No ve el resumen de plata del mes ni carga renglones de prueba.
- Una ficha del tablero se enlaza con un solo contrato.
- **Enlazados, la ficha se borra en los dos lados (16/11/2026):** borrar el contrato manda también su ficha del tablero a la papelera (con sus tildes y adjuntos), y borrar la ficha en el tablero manda también el contrato (con sus pagos y su presupuesto adjunto). Los dos avisan antes y se recuperan durante 30 días. Si el contrato no está enlazado, o su ficha ya no está en el tablero, se borra solo. **Archivar no es borrar:** el contrato queda y dice "Fuera del tablero".
- **Borrar el presupuesto no toca nada de esto:** la ficha, el calendario y el contrato siguen (ver el decision log de la etapa).
- **Enlazado, manda el tablero en lo operativo**: cliente, teléfono, dirección, material y pileta se ven como están en la ficha. **Desde el 11/12/2026 esos cinco datos se cambian acá o en el tablero, y cambian en los dos, siempre con confirmación** (hasta ese día, el nombre, el teléfono y la dirección se cambiaban solo en el tablero). Siguen viviendo en la ficha: el contrato se los manda. Ver "Los datos compartidos se cambian en los dos lados", más abajo. El cambio de material o de pileta hecho acá deja además su renglón en la nota (7/12/2026). La plata se cambia acá.
- **Distintivo de enlace (cambió el 19/11/2026):** en la planilla, el renglón enlazado muestra la etapa de su ficha (una pastilla con su color), que es el link a la ficha; ya no lleva la raya verde ni la palabra "Enlazado" en cada renglón. Adentro del contrato sigue diciendo "Enlazado con el tablero y el calendario" (el calendario lee del tablero, así que queda enlazado solo).
- **Del otro lado también se ve (17/11/2026):** en el tablero, la ficha abierta de una obra con contrato muestra la marca "Con contrato", que lleva directo a ese contrato (`relacion-contrato.php?contrato=<id>` lo abre en su mes). Solo en la ficha abierta, no en la plegada.
- **Y desde el calendario (dueño, 8/12/2026):** la ventana de la ficha que abre el calendario tiene, bajo "Ir a la ficha", el botón "Relación-Contrato →", que abre el contrato de esa obra. → "Llegar desde el calendario", más abajo.
- El renglón muestra **la etapa** de la obra (Por medir, Por cortar…), la fecha de medición o instalación y el vencimiento, y lleva a la ficha con un toque.
- **La seña y la nota de la ficha pasan solas al contrato (dueño, 19/11/2026).** Antes no se pisaban nunca. Ver "La seña y la nota llegan del tablero", más abajo. Si aun así difieren, debajo de la etapa del renglón dice "Seña distinta en el tablero" y el aviso dentro del contrato explica por qué no pasó.
  - No cuenta como diferencia la misma plata dicha de otra forma: la seña en dólares con su cotización contra la del tablero en pesos, o el tablero con todo lo cobrado anotado como seña.
  - Sí avisa si un lado tiene seña y el otro no.
  - Antes (16/11) la del tablero reemplazaba a la del contrato al abrir la página, y con la seña en el tablero el campo quedaba de solo lectura. Eso se sacó: cambiaba la plata sin que nadie lo decidiera.
  - Lo único que sigue copiándose es al llenar un lado vacío en un momento explícito: "Cargar en Por medir" y "Crear contrato" desde la ficha llevan la seña, y guardar un contrato con seña la tilda en el tablero si la obra está en Por medir y el tablero todavía no la tiene (la ficha lo avisa antes de guardar).
- **Enlazado con una ficha que ya no está entre las obras vivas, se dice por qué** (17/11/2026). El contrato conserva la última seña.
  - **Archivada:** la obra se entregó. Es lo normal; el contrato queda.
  - **En la papelera:** su ficha está en la papelera del tablero.
  - **No existe en el tablero:** la ficha se borró o le cambiaron el N° de presupuesto desde "Editar obra". Es un enlace roto: el renglón lo marca en rojo con el botón **Desenlazar**, y la ficha del contrato lo dice arriba ("Esta ficha no existe en el tablero"). Desenlazado, si la obra sigue en el tablero con otro número, el renglón vuelve a ofrecer "Enlazar con el tablero".

## El N° del contrato en la ficha del tablero (17/11/2026)

**Regla (dueño, 17/11/2026): enlazados, el contrato y la ficha comparten el N°.** El enlace sigue siendo un dato aparte (se puede enlazar sin número y desenlazar sin borrar nada), pero mientras están enlazados se ve el mismo número en los dos lados.

Una ficha cargada a mano dice "Sin N°". Si está enlazada con un contrato que tiene N°, **muestra ese número** en el tablero y en el calendario, y se la encuentra buscándolo.

- **El dueño del dato es el contrato.** Se le pasa a la ficha al guardar el contrato, al enlazarlo y cada vez que alguien que puede editar contratos abre Relación-Contrato. Cambiar el N° en el contrato lo cambia en la ficha.
- **Si el contrato se desenlaza, se borra o se queda sin N°, la ficha vuelve a "Sin N°".**
- **No muda la ficha a ningún presupuesto.** Es solo el número que se muestra: sirve aunque ese presupuesto ya no exista en la calculadora. Atar la ficha al presupuesto real sigue siendo "Editar obra" en el tablero.
- **Y al revés: si en el tablero le cambian el N° a la ficha ("Editar obra"), el contrato la sigue.** Queda enlazado con la ficha nueva y toma ese N°; no se toca nada más del contrato. Antes el contrato quedaba apuntando a una ficha que ya no existía. Lo hace la acción `mudar_enlazado` de `contratos.php`, que llama la página del tablero después de mudar la ficha; solo actúa si la ficha vieja ya no está y la nueva sí.
- **Una ficha que viene de un presupuesto no lo lleva:** ya tiene su número.
- Cómo está hecho: la página de Relación-Contrato llama a `tablero.php` con la acción `nro_contrato` (`pasarNros()`), y el número queda guardado en la ficha. El tablero y el calendario no leen nada de contratos: si Relación-Contrato se borra, las fichas conservan el último número que tenían.

## Enlazados: qué comparten el contrato y la ficha (17 y 18/11/2026)

La idea del dueño: una vez enlazados, que se aproveche al máximo lo que cada lado ya sabe, sin cargar dos veces.

- **El contrato completa lo que le falta a la ficha: nombre y apellido, teléfono y dirección.** Un presupuesto hecho sin saber el nombre trae el teléfono en su lugar y casi nunca trae la dirección; al cargarlo en Por medir la ficha entraba "sin nombre" y sin dónde ir a medir, aunque el contrato lo tuviera. Ahora Relación-Contrato se lo pasa.
  - **Nunca pisa un dato que la ficha ya tiene.** Solo llena el que falta (el nombre "falta" si no tiene letras). Si difieren, no se toca ninguno solo. Cambiarlos es otra cosa: desde el 11/12/2026 se cambian acá o en el tablero, con confirmación.
  - Se hace al cargar en Por medir, al enlazar y cada vez que alguien que puede editar contratos abre Relación-Contrato.
  - Como la ficha de un presupuesto comparte el cliente con ese presupuesto, el dato también queda en la pestaña Presupuestos.
  - Cómo está hecho: `pasarNombres()` llama a `tablero-editar.php`. El tablero no lee nada de contratos.
- **Dentro del contrato se ve lo del tablero.** La ventana del contrato (también la de solo mirar) muestra etapa, medición (coordinada o hecha, y quién midió), cuándo vence la entrega, el turno de instalación con el equipo, la nota del tablero, las fotos y planos de la ficha y, plegado, el **historial del tablero** con sus tildes y fechas. Es solo lectura y sale de lo que el tablero ya manda (`tableroHtml()`): no se guarda nada en el contrato. Desde el 10/12/2026 el historial se ve también en el contrato de una obra archivada (ver "Otros cambios del 10/12/2026").
- **Las fotos y planos de la ficha se ven en el contrato (25/11/2026).** El dueño: "en Relación-Contrato también debe sincronizarse: foto plano, foto bacha, foto entrega. O sea, lo debo poder ver en la ficha de Relación-Contrato también." Hasta ese día el contrato solo decía cuántos archivos había.
  - **Tres renglones, con los nombres del tablero y en este orden: Plano, Foto de la bacha, Foto de entrega.** Cada foto, en miniatura; un plano en PDF es un cuadro "PDF" y un link de Drive, un cuadro "Drive" (los dos abren en otra pestaña). Un tipo sin archivos no ocupa renglón.
  - **Tocar una miniatura abre la foto entera**, en una capa encima de la ventana del contrato: lo que se estaba escribiendo en el contrato queda como estaba. Dice qué es, cuál de cuántas y qué día se subió; con las flechas (o las del teclado) se pasa a la siguiente, y "Abrir en grande" la abre en otra pestaña. Se cierra con la cruz, con Escape o tocando afuera, y el contrato sigue abierto.
  - **Es solo para mirar.** Las fotos se suben, se giran y se borran en el tablero: en el contrato no hay ningún botón para eso, y editar el contrato no las toca.
  - **También de una obra archivada.** El contrato queda cuando la obra se archiva, y la ficha guarda sus fotos un año: durante ese año se siguen viendo en el contrato, debajo del cartel "Archivada". De una ficha en la papelera no se muestran. Esto lo resolvió quien lo armó; el dueño pidió verlas, no dijo hasta cuándo.
  - **Cómo está hecho.** La lista llega con cada contrato (`adjuntos`, en `contratos.php`: `bs_contrato_adjuntos()` lee el renglón de la ficha en `tablero/obras.json`). El archivo lo entrega el tablero (`tablero-adjunto.php`), con su permiso: por eso la lista sale solo para quien puede ver el tablero, que hoy son todos los que entran a Relación-Contrato. No se copia ningún archivo ni se guarda nada en el contrato. En la página: `fotosHtml()` y el visor (`abrirVisor()`).
- **Del contrato se va a su ficha con un toque.** En el renglón de la lista, tocando la etapa; dentro del contrato, tocando "Enlazado". Abre el tablero con esa ficha. Es el camino inverso de "Con contrato" en la ficha, que lleva al contrato.
- El N° también se comparte: ver "El N° del contrato en la ficha del tablero", arriba.
- **"Se retira" lo manda el contrato (4/12/2026).** Es el único dato operativo que, enlazados, se cambia acá y no en el tablero: ver "Se retira", más abajo. (El nombre, el teléfono, la dirección, el material y la pileta se cambian en los dos lados desde el 11/12/2026; viven en la ficha.)

## Cómo se lee la planilla (rehecha el 20/11/2026)

El 19/11 se le había sacado el color y quedó, en palabras del dueño, "desabrida, no de captación de patrón rápido, y caótica". El porqué y la tabla de cambios están en `01-strategy/decision-log/2026-11-19-barrido-de-diseno.md`, "Corrección del 20/11/2026".

- **Dos columnas se leen sin leer.** La **etapa**: una pastilla con el color de su etapa (el mismo de su columna en el tablero), todas del mismo ancho, al lado del cliente y el material. Y **lo cobrado**: debajo del monto, una barra que muestra cuánto del contrato ya entró (vacía, nada; llena, "Pagado").
- **Por día.** Ordenada por fecha, la fecha se escribe en el primer contrato del día, en negrita, y no se repite. Ordenada por cliente, cada renglón lleva su fecha.
- **Lo que separa se ve (20/11/2026, segunda corrección).** Entre un contrato y otro, una raya; entre un día y otro, una franja de lado a lado, del tono del encabezado. Son dos señales distintas a propósito. Ordenada por fecha, la raya no llega a la columna de la fecha: la fecha queda sola a la izquierda, como el lomo de su día. Tocar la franja no abre nada. El dueño había dicho de la versión anterior: "no se nota la separación de una fila de otra, menos los días"; medido, las dos rayas tenían 1,2 y 1,3 a 1 de contraste. Ahora la raya tiene 1,7 a 1. Los dos colores están en un solo lugar de la página (`--raya` y `--franja`). → `06-knowledge/layer-0-raw/2026-11-20-separacion-medida.md`
- **Todo apoya en la misma línea.** La primera línea de cada celda de un renglón está a la misma altura; lo secundario (día de la semana, teléfono, barra, turno) cuelga abajo.
- **Sin relleno.** Lo que no hay queda en blanco. "Sin total" se dice una vez, en la columna del total (en gris: en Por medir es lo normal).
- **Debajo de la etapa, un solo renglón**, el que más importa, en este orden: "Plazo vencido" (rojo), sin turno (rojo, como en el tablero: "Sin fecha de medición", "Sin turno de instalación", "Falta la hora"), "Seña distinta en el tablero" (ámbar), el turno, o "Vence…". Lo demás está al abrir el contrato.
- **Debajo del nombre:** el teléfono y quién vendió. La procedencia y las medidas se ven al abrir el contrato (y salen en "Exportar").
- **El nombre resaltado, con un fondo suave:** el cliente llegó por Publicidad/Página (6/12/2026). Alberdi no lleva nada. Ver "Procedencia", más abajo.
- **La nota** ocupa hasta dos renglones. La que pone sola la importación ("Creado desde la ficha del tablero…") no se muestra en la planilla.
- **El resumen del mes** lleva debajo de "Cobrado" una barra con el porcentaje de lo contratado que ya entró. En un contrato o un mes con dólares y pesos, la barra usa el dólar del día: es una aproximación para la vista; los números son los exactos.
- **Un contrato sin enlazar** dice "No existe en el tablero" (texto del dueño, 18/11/2026) en una pastilla hueca, en la columna de las etapas, con el botón "Cargar en Por medir" debajo.
- **En tablet y celular** (tarjetas) el orden es: cliente, material, etapa, plata, nota. Ahí las celdas de plata vacías sí llevan una raya, porque cada una tiene su rótulo.

## Barrido de diseño del 19/11/2026

Mismo criterio que en el tablero (`01-strategy/decision-log/2026-11-19-barrido-de-diseno.md`). Lo que quedó de ese día en la planilla:

- **La plata:** total y cobrado en gris; el saldo, que es el número que se viene a buscar, en tinta y negrita. "Por cobrar" ya no va en rojo (deber un saldo es lo normal); lo cobrado y "Pagado" siguen en verde.
- **Los montos:** en la planilla, sin centavos (una columna de números se compara mejor si todos tienen la misma forma); un resto de menos de un peso se muestra entero para que no parezca saldado. El monto exacto, con sus centavos, está al abrir el contrato. Las sumas del resumen y del pie van redondeadas.
- **La etapa del tablero** es el link a la ficha. Ya no hay barra verde ni la palabra "Enlazado" en cada renglón: que haya etapa dice que está enlazado. (Cómo se ve la etapa cambió el 20/11: arriba.)
- **Filtros en dos grupos**, con una raya en el medio: cómo están (Todos, Con saldo, Pagados, Completos) y qué les falta (Sin cargar al tablero, Sin verificar, Sin N°, Sin turno, Seña distinta). Un filtro en cero se ve apagado.
- **Columnas "Factura" y "Muebles"** con el nombre entero y alineadas a la izquierda, como texto que son (la plata va a la derecha). En pantallas de menos de 1350 px se van esas columnas y la de pileta (siguen en la ficha), para que el nombre del cliente no se corte.
- **Notas:** texto gris en la planilla y un campo como los demás en la ventana (antes, ámbar).
- **Todo el texto se lee (20/11/2026):** contraste medido, 4,5:1 o más en claro y oscuro, en computadora, tablet y celular. → `06-knowledge/layer-0-raw/2026-11-20-contraste-medido.md`
- **En la ventana del contrato**, de las tres cosas que lo completan resalta la que falta (ámbar); las que ya están van en gris con su punto verde.
- **Sin descripciones al pasar el mouse**, salvo las que explican un signo (el "?" del N°, el sello de verificado, "CF" y, desde el 6/12/2026, el nombre resaltado de Publicidad) o muestran una nota cortada.

## La seña y la nota llegan del tablero (19/11/2026)

Lo pidió el dueño: "si puse la seña en el tablero tiene que actualizarse en Relación-Contrato; igual las notas, que haga un append".

- **La seña.** Cada seña que se carga o se cambia en la ficha viaja una vez a su contrato. La toma si el contrato no tiene seña ni pagos, o si ya había tomado una de la ficha y allá la cambiaron (conserva la cotización si es la misma moneda).
- **Cuándo no pasa sola**, y el aviso lo dice:
  - entró en una moneda y el contrato solo tiene total en la otra: hay que cargarla en el contrato con su cotización;
  - el contrato ya tiene pagos: podría contarse dos veces;
  - las dos ya venían distintas de antes: se corrige a mano la que esté mal.
- **Destildar la seña en el tablero no borra la del contrato.** Corregirla a mano en el contrato tampoco se deshace sola.
- **Si la seña que llega pasa del total de su moneda** y el contrato tiene también total en la otra (8/12/2026), pasa igual, sin cotización: el tablero no sabe de cotizaciones. La planilla lo dice ("sin cotización") hasta que alguien abre el contrato y la pone.
- **La nota.** La nota de la ficha queda como un renglón al final de la nota del contrato: "Tablero: ...". Si se edita en la ficha, se reemplaza ese renglón; si se borra en la ficha, ese renglón se va del contrato (25/11/2026; antes quedaba). Lo escrito a mano en el contrato no se toca, y un renglón "Tablero: ..." que alguien cambió a mano tampoco: dejó de ser la copia.
- **Y al revés: la nota del contrato se ve en la ficha del tablero (dueño, 25/11/2026).** "Debería poder ver las notas que pongo en Relación-Contrato, en tablero, y viceversa. Si borro en Relación-Contrato se debe borrar su append correspondiente."
  - En el tablero se lee con "Ver notas", en los tres puntitos de la ficha: una ventana con la nota de la ficha y, debajo, la del contrato con sus renglones y el link a este contrato. La ficha no muestra ninguna de las dos (dueño, mismo día: "así no saturamos la ficha"); si hay alguna, al lado de los tres puntitos va una notita que las abre.
  - Ahí solo se lee. Se escribe, se cambia y se borra acá, en el contrato; el tablero se pone al día solo (cada minuto, o al volver a la pestaña).
  - No se guarda en la ficha: el tablero se la pide a `contratos.php` (`?enlaces=1` → `notas`) junto con los enlaces. Por eso, si se borra acá, allá deja de verse.
  - No viaja el renglón "Tablero: ...": lo que vino de la ficha no vuelve a la ficha. Tampoco un renglón que diga lo mismo que la nota de la ficha, ni el que pone sola la importación ("Creado desde la ficha del tablero…"), que la planilla tampoco muestra.
  - El rol Planos y bacha no la ve: no entra a Relación-Contrato y el servidor no se la manda.
  - Si Relación-Contrato no contesta, el tablero muestra solo las notas de las fichas, como antes.
- **Cuándo pasa.** El tablero avisa al guardar. Además, al abrir Relación-Contrato se levanta lo que haya quedado pendiente y un cartel dice cuántas pasaron ("Del tablero pasó la seña de 2 fichas y la nota de 1 ficha").
- **Dónde está.** `bs_contrato_traer()` en `calculadora/api/contratos.php`; acciones `de_ficha` (la llama el tablero) y `de_fichas` (la llama esta página). El monto y el texto los lee el servidor de la ficha.

Detalle y casos: `01-strategy/decision-log/2026-11-19-la-sena-y-la-nota-pasan-al-contrato.md` y, para las notas en los dos lados, `01-strategy/decision-log/2026-11-25-las-notas-se-ven-en-los-dos-lados.md`.

## Filtrar por etapa y ver las que no tienen turno (18/11/2026)

- **Selector "Etapa"**, al final de los filtros: deja solo los contratos cuya obra está en esa etapa del tablero, o los que todavía no están cargados. Ofrece solo las etapas que hay en el mes, con su cantidad. Desde el 10/12/2026 es la columna "Etapa" del panel de "Filtros".
- **Filtro "Sin turno":** obras en Por medir sin día de medición, y obras en Por instalar sin día o sin hora de instalación.
- **Se combinan:** "Por instalar" + "Sin turno" muestra las instalaciones que falta agendar. Los números de los demás filtros acompañan a la etapa elegida.

## Procedencia: dos opciones y un filtro (20/11/2026)

El dueño: "Procedencia: ponemos 2 opciones, Alberdi y Publicidad/Página", y "en Relación-Contrato puedo filtrar por lo que es Publicidad/Página y lo que es Alberdi".

- **La lista tiene dos opciones:** Alberdi y Publicidad/Página. Es de dónde llegó el cliente.
- **Las cinco de antes pasan a esas dos** (lo eligió el dueño ese día):

  | Antes | Ahora |
  |---|---|
  | Alberdi | Alberdi |
  | Alberdi viejo | Alberdi |
  | Publicación | Publicidad/Página |
  | Publicación/WhatsApp | Publicidad/Página |
  | Publicación/Alberdi | Publicidad/Página |

- **No se reescribió ningún contrato.** Lo guardado con un nombre de antes se traduce al leerlo, y queda guardado con el nombre nuevo la próxima vez que ese contrato se guarde por cualquier motivo. La tabla está en un solo lugar: `$BS_CONTRATO_PROCEDENCIAS_ANTES` y `bs_contrato_procedencia()` en `_contratos.php`. Si alguna vez hay que deshacerlo, se cambia ahí.
- **Selector "Procedencia"**, al lado del de "Etapa": Alberdi, Publicidad/Página y, si hay, "Sin procedencia" (los contratos que no la tienen puesta), cada una con cuántos contratos hay en el mes. Las dos opciones van siempre, aunque en el mes haya cero: así el filtro queda puesto al pasar de un mes a otro. Desde el 10/12/2026 es la columna "Procedencia" del panel de "Filtros".
- **Se combina con los demás filtros**, igual que la etapa: los números de los otros filtros cuentan dentro de la procedencia elegida.
- **La suma de abajo es la de lo filtrado**, y el pie lo dice: "9 contratos · Alberdi". El resumen de arriba, hasta el 6/12/2026, seguía siendo el del mes entero; desde ese día sigue a la procedencia (el punto que viene).
- **Los totales de arriba siguen a la procedencia (dueño, 6/12/2026).** "Cuando filtre por procedencia deben también filtrarse los totales y los debes, arriba y a lo último." Con una procedencia elegida, la franja de arriba es la de esa procedencia: los contratos y cuántos están completos, lo contratado, lo cobrado con su porcentaje, lo que falta cobrar en el mes y lo que falta cobrar en todos los meses. Un renglón arriba de las cajas lo dice ("Procedencia: Alberdi"), para que una suma filtrada no pase por la del mes entero; las cajas no cambian de ancho. Los otros filtros (Con saldo, la etapa…) no cambian la franja: arriba se lee el mes, y lo que queda en la lista lo suma el pie, que ya decía la procedencia. Si se pasa a un mes donde la opción elegida no existe ("Sin procedencia" en un mes donde todos la tienen), el filtro se suelta y arriba vuelve el mes entero.
- **Los de Publicidad/Página llevan el nombre resaltado (dueño, 6/12/2026).** Pidió "un distintivo a la izquierda de su nombre, algo sutil". El rombo gris de la primera entrega no lo convenció ("sin saturar, ¿se te ocurre algo?") y eligió el nombre resaltado entre cinco propuestas.
  - Es un fondo suave detrás del nombre, como con un resaltador. Lo llevan los contratos con procedencia Publicidad/Página, también los cargados con un nombre de antes ("Publicación"…). Alberdi y los que no tienen procedencia no llevan nada.
  - **El nombre no se corre:** el fondo sobresale 6 px a los costados y 2 px arriba y abajo, y el renglón mide lo mismo. En tablet y celular va igual, y la tarjeta además lo sigue diciendo con palabras.
  - Al pasar el mouse dice "Procedencia: Publicidad/Página". No va en la ventana del contrato (ahí está el campo), ni en el tablero ni en el calendario.
  - El color está en un solo lugar (`--pub`): el dorado de la marca muy aguado, más fuerte que el fondo del renglón bajo el mouse. Medido: el nombre se lee a 14,6:1 (11,8:1 en oscuro) y el resaltado se distingue del renglón a 1,21:1 (1,37:1 en oscuro).
  - El nombre corta con puntos suspensivos, y eso recorta lo que sobresale: por eso en esos renglones la caja del nombre crece hacia afuera con margen negativo. Si se toca `.f-nom`, mirar que el resaltado siga entero (la prueba lo mide).
  - Las otras cuatro propuestas, lo que se descartó y lo medido: `01-strategy/decision-log/2026-12-06-distintivo-de-publicidad.md`
- **El buscador** también encuentra por procedencia ("alberdi", "publicidad").
- Un contrato que tenga un texto de otra época que no está en ninguna lista lo conserva y aparece como una opción más del selector.

## Exportar a CSV (18/11/2026)

Botón "Exportar", arriba. Baja **lo que está en pantalla**: el mes, la búsqueda y los filtros que estén puestos. Trae los datos del contrato, la plata (total, cobrado, saldo y seña; solo si quien exporta la puede ver) y lo del tablero (etapa, medición, instalación, plazo, si le falta el turno). Mismo formato que "Exportar tablero": se abre directo en Excel. **El archivo tiene nombres, teléfonos y direcciones de clientes: no se sube al repo.**

## Material "Por definir" (18/11/2026)

En el contrato, en "Cargar obra" y en "Editar obra", la primera opción del campo Material es **"Por definir"**, para cargar la obra aunque el cliente todavía no haya elegido el color. Se guarda como texto, igual que cualquier material; cuando elige, se cambia desde "Editar obra".

## "Cargar en Por medir" carga o avisa (18/11/2026)

Crea la ficha en Por medir, vacía, y la enlaza. Si el presupuesto ya está en el tablero, **avisa y no hace nada**: no busca una ficha para enlazarla por su cuenta. Para enlazar con una ficha que ya existe está "Enlazar con el tablero", que muestra de quién es antes de confirmar. → `01-strategy/decision-log/2026-11-18-un-numero-una-persona.md`

**Si el N° del contrato es el presupuesto de otra persona, tampoco carga** (un número, una persona). Cómo decide si es la misma, y qué dice el cartel (20/11/2026):

- Con teléfono en los dos, manda el teléfono. Si coincide, carga, aunque el nombre esté escrito distinto.
- Si a alguno le falta el teléfono, decide el nombre.
- **Un teléfono de relleno cuenta como que falta.** Si los últimos 8 dígitos son todos iguales ("111111111", "0000000000"), decide el nombre. Antes un presupuesto guardado con 111111111 frenaba la carga del contrato de esa misma persona.
- **Nombre igual y teléfonos de verdad distintos:** no carga, y el cartel muestra los dos teléfonos, uno debajo del otro. Primero hay que revisar el N° del contrato. Si el N° está bien y es la misma persona, se deja el mismo teléfono en los dos: el del presupuesto se cambia en Presupuestos, con el lápiz.
- **Otro nombre:** "El presupuesto N° … es de X, no de Y."
- Un teléfono de relleno tampoco alcanza para que la planilla proponga "Enlazar con el tablero".

→ `01-strategy/decision-log/2026-11-20-telefono-de-relleno.md`

## Renglones de prueba

Con la lista vacía aparece "Cargar 3 de prueba". Quedan marcados PRUEBA, no cuentan en "Por cobrar" y se borran juntos con "Borrar los de prueba" (si alguno se cargó en el tablero, esa ficha de prueba también se borra).

## Dónde vive

| Qué | Dónde |
|---|---|
| Página | `site/public_html/presupuestos/relacion-contrato.php` |
| Endpoint | `site/public_html/calculadora/api/contratos.php` |
| Subir y bajar el presupuesto adjunto | `site/public_html/calculadora/api/contratos-adjunto.php` |
| Listas, rutas y lo compartido | `site/public_html/calculadora/api/_contratos.php` (vendedores, procedencias y medios de pago se editan ahí) |
| Carga de la planilla | `site/public_html/calculadora/api/contratos-importar.php` |
| Datos | `bs-data/contratos/contratos.json` y `bs-data/contratos/adjuntos/`, aparte de `clientes/` y `tablero/` |

La página no modifica ningún endpoint existente: para crear la ficha usa `tablero-cargar.php` y `tablero.php`, los mismos que usa el tablero.

## Regla crítica: se puede borrar entero sin que se caiga nada

Exigencia del dueño (16/11/2026): **Relación-Contrato se tiene que poder eliminar completa sin afectar el tablero ni el calendario.**

- Relación-Contrato **lee** del tablero y de `clientes/`. El calendario, el hub y la calculadora **nunca** leen ni escriben nada de contratos.
- Desde el 25/11/2026 `contratos.php` carga `_tablero.php` para leer la lista de fotos de cada ficha, y abre las fotos con `tablero-adjunto.php`. Es la misma dirección de siempre (contratos lee del tablero). Al revés también aguanta: si `_tablero.php` no está, la lista de contratos responde igual, sin fotos (probado).
- **Única excepción, a prueba de ausencia:** el tablero llama a `contratos.php` en dos momentos: al cargar, para saber qué fichas tienen contrato y mostrar la marca "Con contrato" (`?enlaces=1`, una sola consulta, aparte y sin esperar la respuesta); y al borrar o restaurar una ficha (`?enlace=` para avisar, `borrar_enlazado` y `restaurar_enlazado`). Si el archivo no existe, la llamada falla en silencio: el tablero no muestra la marca y borra la ficha igual. Probado el 16 y el 17/11/2026 con Relación-Contrato borrada.
- Ningún archivo existente llama a `contratos.php`, `contratos-adjunto.php` ni `_contratos.php`, ni abre `bs-data/contratos/`. Relación-Contrato sí lee `clientes/` (para saber si un N° existe) y el tablero, sin modificarlos. Lo único que la nombra desde afuera es el link de la pestaña en la barra de páginas y, desde el 8/12/2026, el botón "Relación-Contrato →" de la ventana de la ficha del calendario. Ese botón también es un link: lleva la clave de la ficha y el contrato se busca acá. La página del calendario no le hace ningún pedido a `contratos.php` (probado), y si `relacion-contrato.php` no está, el botón no sale (probado).
- Las fichas creadas con "Cargar en Por medir" son fichas comunes del tablero: siguen ahí, con su fecha y su seña, aunque el contrato desaparezca.
- Verificado el 16/11/2026 (dos veces, la segunda con los adjuntos ya hechos): con la página, el endpoint y los datos borrados, pasaron la regresión completa del tablero y las pruebas del calendario.

**Para quien toque esto después:** no agregar en `tablero.php`, `calendario.php` ni en sus endpoints nada que dependa de contratos. Si algún día el tablero necesita mostrar algo del contrato, tiene que tolerar que no exista.

Para eliminarla: borrar `presupuestos/relacion-contrato.php`, los cuatro archivos de `calculadora/api/` (`contratos.php`, `contratos-adjunto.php`, `contratos-importar.php`, `_contratos.php`) y la carpeta `bs-data/contratos/`, y sacar el link de la pestaña de las cinco páginas que lo tienen (calculadora, presupuestos, tablero, calendario, stock). Si el link queda, lleva a una página que no existe; nada más. El botón "Relación-Contrato →" de la ficha del calendario se va solo: la página mira si `relacion-contrato.php` existe.

## Lo que esta versión deja afuera a propósito

- El medio de la seña (efectivo, transferencia o punto de venta): hoy solo lo llevan los pagos.
- Un respaldo automático diario de los datos (la papelera cubre el borrado por error, no un problema del servidor).
- Permisos: hoy todo el equipo ve la plata (decisión del dueño, "por los momentos").
- Filtro por vendedor. (Exportar a planilla ya está, desde el 18/11/2026; el filtro por procedencia, desde el 20/11/2026.)
- Un link directo al día de la obra en el calendario (hoy el link lleva a la ficha del tablero).

## Barrido de errores del 18/11/2026: lo que cambió en contratos

- **La seña que el contrato le pasa al tablero no pisa una que ya esté** (se manda con "solo si está vacía").
- **Al completar datos de la ficha desde el contrato, no se toca una ficha que parece de otra persona** (teléfonos distintos o nombres sin nada en común). En el registro figura como automático.
- **Enlazar un contrato sin N° con la ficha de un presupuesto le pone ese N°.**
- **"Sin cargar al tablero"** significa lo mismo en el filtro y en el selector de etapa: contratos sin enlace.
- **Exportar:** un saldo a favor sale como número (Excel lo suma); sin contratos, no exporta lo anterior.
- **Borrar un contrato enlazado** se frena si en ese momento no se pudo leer el tablero.
- **Cierre del mes:** los presupuestos adjuntos de contratos sin ficha en ese cierre van en `contratos-sin-ficha/`.
- **Pendiente de decisión:** un cobro queda atado a la moneda del total que había cuando se cargó; avisar si dos contratos tienen el mismo N°; qué mostrar cuando la obra archivada de un contrato cumple su año y se borra.

## El código interno (18/11/2026)

- "Cargar en Por medir" crea siempre una ficha con código interno, tenga o no N° el contrato, y el servidor la deja enlazada en el mismo paso. El N° del contrato viaja a la ficha como dato.
- Cambiar el N° en el contrato lo cambia en la ficha (al abrir Relación-Contrato), y cambiarlo en "Editar obra" del tablero lo cambia en el contrato. El enlace no depende del N° y no se rompe.
- Si el N° del contrato ya está en el tablero, no se carga otra obra: se usa "Enlazar con el tablero". Si ese N° es el presupuesto de otra persona, tampoco se carga.
- La confirmación avisa si el presupuesto de ese N° figura a nombre de otro.

## Se retira (4/12/2026)

El dueño: "Poner cuando una mesada se retira. Para no saturar la ficha en el tablero, que haya un selector en Relación de Contrato mejor; obviamente la ficha debe estar enlazada como se pensó siempre, y sincronizada." El detalle de qué cambia en la ficha está en `tablero-obras.md`, "Se retira"; el porqué, en `01-strategy/decision-log/2026-12-04-se-retira.md`.

- **Dónde está:** en el formulario del contrato, en el bloque "Cliente", **en el mismo renglón que la dirección y a su izquierda** (dueño, 4/12/2026: "¿no debería ir contiguo a dirección? Si se retira, no nos interesa su dirección"; la primera versión lo tenía en "Obra"): **Se retira · el cliente pasa a buscar la mesada**, con Sí y No. Tocar de nuevo el que está marcado lo deja sin marcar, como "Muebles colocados". La ficha se retira solo con "Sí". El bloque "Cliente" queda en dos renglones: nombre y apellido con el teléfono; "Se retira" con la dirección.
- **Con "Sí", la dirección no se pide, pero se puede cargar (dueño, 15/12/2026: "si el cliente retira, muchas veces necesitamos la dirección para medir; así que quede como una capacidad posible, no obligatoria").** El campo está siempre a la vista y se escribe igual que con "No". Enlazado, viaja a la ficha al guardar, con la confirmación de siempre ("Los datos compartidos se cambian en los dos lados"). Nada la reclama: ninguna pantalla le marca "Falta la dirección" a una ficha que se retira. Si la tiene, el tablero, la ventana de la ficha del calendario y el Cronograma de medición la muestran como cualquier dirección: con su link al mapa y, en el Cronograma de medición, dentro de la ruta del día. El Cronograma de instalación no la muestra, porque al que retira no se va. Hasta ese día, con "Sí" el campo se escondía (sin borrar lo escrito). → `01-strategy/decision-log/2026-12-04-se-retira.md`, "15/12/2026"
- **El renglón está medido** (dueño: "cuidado que ese contiguo signifique ultra pegado; deben cuidarse los microdetalles, coherencias visuales"): los botones Sí / No miden y apoyan igual que el campo de la dirección, el rótulo entra en un renglón y al elegir "Sí" nada cambia de alto ni se mueve. Lo hace un estilo, `.campo.junto`: el selector y el campo de al lado se estiran al mismo alto, con cualquier letra. Si se suma otro selector al lado de un campo de texto, usar el mismo. Hasta el 15/12/2026 había otro, `.campo.oculto`, que escondía la dirección con "Sí" sin que el renglón cambiara de alto. → decision log, "Más tarde ese día"
- **Se puede cambiar con el contrato enlazado.** Es la excepción a "enlazado, lo operativo se edita en el tablero": este dato vive acá. (La pileta siguió apagada cuando había ficha hasta el 7/12/2026; desde ese día se cambia también desde el contrato, por otro camino: ver la sección que sigue.)
- **Cuándo llega a la ficha:**
  - al **guardar** el contrato (si el tablero no contesta, el cartel lo dice);
  - al **cargar en Por medir**: la ficha nace con los tildes de una que se retira, y la ventana de confirmación lo avisa;
  - al **enlazar** con una ficha que ya existe y, por si algo de lo anterior no llegó, **cada vez que alguien que puede editar contratos abre esta página** (`pasarRetira()`, igual que el N°).
- **Un contrato desenlazado no le cambia nada a la ficha:** queda como estaba. Si la ficha se enlaza con otro contrato, sigue a ese.
- **"Crear contrato" desde una ficha que ya se retiraba** deja el contrato en "Sí": así el contrato nuevo no le saca el dato.
- **Un guardado que no trae el dato no lo borra.** Una pestaña que quedó abierta desde antes, o el guardado que hace "Desenlazar" (copia lo operativo y nada más), no mandan "se retira": el servidor lo deja como estaba (`bs_contrato_campos()` solo lo toca si el pedido lo trae).
- **En la planilla:** "Retira", en gris, debajo del material, solo en los contratos que se retiran. No hay columna nueva. En tablet y celular va en el mismo lugar de la tarjeta.
- **Debajo de la etapa**, lo de siempre con sus palabras: "Retiro lun 07/12" en lugar de "Instalación ...", "Sin día de retiro" en lugar de "Sin turno de instalación". El filtro "Sin turno" no le reclama la hora: con el día alcanza.
- **Dentro del contrato:** el renglón "Se retira" con los demás datos de la obra; y en lo del tablero, "Retiro" en lugar de "Instalación", y "Sin medición" si el cliente trajo las medidas.
- **Exportar** suma la columna "Se retira" (SI / NO), al lado de "Muebles". El `contratos.csv` del cierre del mes, también.
- **Quién lo cambia:** quien puede editar contratos (Administrador y Operador). El aviso al tablero pide además operar el tablero, que esos dos roles tienen.
- **Dónde vive:** el campo `retira` del contrato (`contratos.php`: `bs_contrato_campos()` y `bs_contrato_salida()`). En la ficha, `retira` en `tablero/obras.json`, que escribe la acción `retira` de `tablero.php` y, al nacer la ficha, `tablero-cargar.php`.

## Material y pileta: se cambian también desde el contrato (7/12/2026)

El dueño: "Necesito poder modificar el color y modelo de la pileta desde relación de contrato. Y que se sincronice en su ficha tablero. Que se agregue una nota append automática a su ficha tablero/relación-contrato." El porqué de cada detalle, y lo que eligió quien lo hizo, está en `01-strategy/decision-log/2026-12-07-color-y-pileta-desde-el-contrato.md`.

Hasta ese día, con el contrato enlazado, el material y la pileta quedaban apagados y el pie decía "se cambian desde el tablero".

- **Qué se puede tocar con el contrato enlazado:** Material, Pileta (de quién es) y Modelo de pileta. **Desde el 11/12/2026, también el nombre, el teléfono y la dirección, y todo con confirmación** (ver "Los datos compartidos se cambian en los dos lados", más abajo). El pie de la caja "Enlazado con el tablero y el calendario" lo dice.
- **El dato sigue viviendo en la ficha.** Al guardar, la página manda el cambio al tablero por los caminos de siempre (`tablero-editar.php` para el material, la acción `bacha` de `tablero.php` para la pileta) con la marca `desde_contrato`. El contrato guarda además su copia, como siempre.
- **Primero la ficha, después el contrato.** Si el tablero no acepta el cambio (por ejemplo: pileta nuestra, ya tildada "Tenemos la bacha", y el modelo en blanco), el error se lee en la ventana y **no se guarda nada**: ni la pileta, ni el material, ni el resto del contrato. No queda nada a medias.
- **Viaja solo lo que la persona cambió en esa ventana.** Guardar el contrato por otra cosa (el total, un pago) no le manda nada a la ficha. Vale también cuando la ficha no tiene material y el contrato tiene el suyo: mientras no se toque, no viaja.
- **El renglón automático.** Si el dato de verdad cambia, el servidor le agrega solo un renglón a la **nota de la ficha**:
  - `7/12 · Color: Gris Mara → Negro Brasil`
  - `7/12 · Modelo de pileta: Johnson E37 → Johnson Q76`
  - `7/12 · Pileta: del cliente → nuestra, Johnson E37`
  - Lo que no había se dice "sin definir" (el color, la pileta) o "sin modelo".
- **Dónde se lee:** en el tablero, con "Ver notas" (la ficha pasa a llevar la notita). En el contrato, en dos lugares: arriba, en "Nota del tablero", renglón por renglón; y en las Notas del contrato, dentro del renglón "Tablero: ...", que es por donde la nota de la ficha llega siempre al contrato (ahí va todo seguido, en una línea). No se escribe dos veces: es la misma nota.
- **Es texto común.** Se corrige o se borra en "Ver notas" como el resto de la nota; borrado ahí, se va también del contrato.
- **El largo.** La nota de la ficha sigue teniendo 300 letras para lo que escribe una persona. El renglón automático entra siempre: si con él la nota pasa de 300, se van primero los renglones automáticos más viejos. Lo escrito a mano no se toca nunca; si eso solo ya ocupa casi todo, la nota queda más larga que el máximo y para cambiarla a mano hay que acortarla.
- **No deja renglón:** un cambio que es solo de mayúsculas o de espacios; y un cambio hecho desde el tablero ("Editar obra", el cuadro de la bacha), que queda como siempre.
- **El modelo, también con la pileta del cliente.** El campo "Modelo de pileta" aparece con "Nuestra" y con "Del cliente" (ahí dice "si se sabe"), igual que en el tablero. Antes el contrato lo tenía solo con la nuestra, y el modelo de una pileta del cliente no se podía ver ni cambiar desde acá. Al cambiar de quién es la pileta, el modelo no se arrastra de una a la otra; si se vuelve atrás sin guardar, vuelve el que estaba escrito.
- **Dejar la pileta sin marcar** no se puede si la ficha ya la tiene anotada: lo dice en la ventana.
- **El aviso al guardar** dice qué pasó a la ficha: "El material pasó a la ficha del tablero, con su renglón en la nota."
- **Quién:** quien puede editar contratos (Administrador y Operador). Planos y bacha sigue anotando la bacha en el tablero; aunque mande la marca del contrato, no escribe en la nota (lo controla el servidor).
- **En Control**, el registro lo dice con su texto: "Cambió datos de la ficha desde su contrato" (hasta el 11/12/2026 decía "Cambió el color…", cuando el material era lo único que viajaba por ahí) y "Cambió la pileta de la ficha desde su contrato". No guarda qué dato ni qué decía.
- **Lo que no cambió:** "Cargar en Por medir" sigue pasando el material y la pileta a la ficha nueva sin dejar renglón (no es un cambio, es la carga). Un contrato sin ficha guarda su material y su pileta como siempre. La importación de la planilla (`contratos-importar.php`) no se tocó.
- **Dónde vive:** las reglas del renglón, en `_tablero.php` (`bs_tablero_renglon_color()`, `bs_tablero_renglon_bacha()`, `bs_tablero_nota_sumar()`). En la página, `abrirFicha()` y `guardar()` de `relacion-contrato.php`.

## Punto de venta (8/12/2026)

El dueño: "En nuevo pago, en el cómo, debemos agregar la opción punto de venta." Lo que eligió quien lo hizo está en `01-strategy/decision-log/2026-12-08-punto-de-venta.md`.

- **El "Cómo" de Nuevo pago tiene cuatro opciones:** Efectivo $, Efectivo USD, Transferencia y Punto de venta (el posnet), que va última.
- **Entra en pesos.** Contra un total en dólares pide la cotización, igual que la transferencia.
- **Dónde se lee:** en la lista de pagos del contrato ("7/12 · Punto de venta") y en la ventana de solo mirar ("$ 100.000 · punto de venta").
- **No se cuenta aparte.** Cobrado y Saldo suman igual venga por donde venga; no hay filtro ni suma por medio de pago (tampoco los había para efectivo y transferencia).
- **La seña sigue sin medio:** la opción está solo en los pagos.
- **La lista de medios es cerrada y vive en un solo lugar:** `bs_contrato_medio()` en `_contratos.php`. La usan `contratos.php` y la carga de la planilla (`contratos-importar.php`), que hasta ese día tenía su propia lista. Un medio que no figura queda vacío y se muestra como "Cobro". El nombre que se lee en pantalla está en `MEDIO`, en `relacion-contrato.php`: para sumar un medio se tocan esos dos lugares.
- **El renglón de Nuevo pago se reacomodó** para que "Punto de venta" entre entero en el selector: necesita 152 px (159 en una pantalla táctil) y la columna medía 150. Ahora sobran por lo menos 19 px (medido en trece anchos, de 390 a 1920 px), y el renglón de la seña, que usa las mismas columnas, sigue a plomo con el de Nuevo pago.

## Llegar desde el calendario (8/12/2026)

El dueño: "Cuando abro la ficha en calendario y se abre, debe haber botón ir a ficha tablero, ir a ficha relación-contrato." Lo del calendario está en `04-operations/tablero-obras.md`, "Calendario"; lo que eligió quien lo hizo, en `01-strategy/decision-log/2026-12-08-ir-a-la-ficha-desde-el-calendario.md`.

- **`relacion-contrato.php?ficha=<clave de la ficha>`** abre la ventana del contrato enlazado con esa ficha, con la planilla parada en el mes de ese contrato. La dirección queda limpia: al recargar no se vuelve a abrir.
- **El calendario no sabe qué contrato es.** Manda la clave de la ficha y el contrato se busca acá, entre los que esta página ya leyó. Así el calendario sigue sin leer nada de contratos.
- **Si la obra no tiene contrato,** se abre una ventana que lo dice ("Esta obra todavía no tiene contrato"), con esa sola obra y su botón "Crear contrato", que lo crea enlazado y lo deja abierto. Es la ventana "Obras en el tablero sin contrato" de siempre, con una sola fila. A quien no puede editar contratos solo se le avisa.
- **Si la obra ya no está en el tablero,** lo avisa y no abre nada. Si no se pudo leer el tablero, también lo dice.
- `?contrato=<id>`, que es como llega "Con contrato" desde el tablero, sigue igual.
- **Desde el 15/12/2026 también se llega así desde el tablero:** "Ir a Relación-Contrato →", lo último de los tres puntitos de la ficha, debajo de "Ir al calendario" (dueño: "bajo de ir al calendario poner ir a relación contrato"). Manda la misma dirección (`?ficha=<clave>`), así que hace lo mismo: abre el contrato, o la ventana para crearlo si la obra no tiene. Esta página no cambió. → `tablero-obras.md`, "Fechas y avisos".

## Lo que sobra de un cobro va al otro total (8/12/2026)

El dueño, sobre un contrato con total en dólares y en pesos y una seña en pesos más grande que el total en pesos: "Pagó seña más grande, pero en vez de aportar al total me dice que tengo a favor. No debería ser así." En un contrato de USD 800 + $ 200.000 con una seña de $ 500.000 (los montos de acá son un ejemplo), la planilla decía "USD 800" y "$ 300.000 a favor". El porqué de cada detalle y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-08-lo-que-sobra-de-un-cobro-va-al-otro-total.md`.

- **La regla.** Cada cobro, en el orden en que se cargó (primero la seña), cubre primero lo que falta en **su moneda**. Lo que sobra se descuenta del **otro total**, convertido con la cotización de ese cobro, hasta cubrirlo. Recién lo que pasa de los dos totales queda "a favor", en la moneda en que se cobró.
- **El ejemplo.** USD 800 + $ 200.000, seña de $ 500.000 a $ 1.500: $ 200.000 cubren los pesos y $ 300.000 pasan a dólares (USD 200). Saldo: USD 600. Cobrado sigue diciendo lo que entró de verdad: $ 500.000.
- **Cuándo pide la cotización.** La seña, cuando pasa del total de su moneda y el contrato tiene total en la otra. Un pago nuevo, cuando pasa de lo que falta en su moneda y todavía se debe la otra (desde el 10/12/2026 el pago no la pide si el contrato tiene su dólar: va con el de la seña). El campo aparece solo, con el dólar del día propuesto, y al lado dice la cuenta: "$ 300.000 pasan del total en pesos y se descuentan de los dólares: USD 200". Sin la cotización no deja guardar la seña ni agregar el pago.
- **No se guarda cuánto fue a cada total.** Se guarda la cotización en el cobro (`cotizacion`, con `aplica` en su misma moneda) y el reparto se calcula cada vez. Si el total cambia después de la medición, el reparto se acomoda solo; si la seña deja de pasar, el campo desaparece y se guarda sin cotización.
- **"Sin cotización".** Un cobro que pasa de su moneda y no tiene cotización no se convierte: no hay con qué. Mientras se deba la otra moneda, esa plata ya no se dice "a favor": la planilla muestra los montos y, debajo, "sin cotización" en ámbar; la ventana y la exportación dicen "$ 300.000 sin cotización". Así quedan los contratos cargados antes de este cambio y las señas que llegan solas del tablero. Se resuelve abriendo el contrato: pide la cotización de la seña y propone la del día.
- **Un pago ya cargado** no tiene dónde ponerle la cotización. Si es un pago el que quedó así (por ejemplo, porque después bajó el total en pesos), el pago dice "sin cotización" y debajo se explica: se borra y se carga de nuevo, que ahí la pide.
- **"A favor" sigue existiendo** cuando de verdad se cobró de más: el contrato tiene una sola moneda, o los dos totales ya están cubiertos.
- **El porcentaje de la seña.** Cuando la seña cubre su total y parte del otro, se mide contra los dos totales sumados con su cotización (en el ejemplo, 36 %; antes decía 250 %). En los demás casos se mide como siempre, contra el total del que se descuenta.
- **Lo que no cambió.** Un cobro cargado para descontar del otro total (pesos contra un contrato en dólares, o al revés) va entero al otro, como siempre (desde el 15/12/2026, hasta lo que falta ahí: si pasa de eso y en su moneda todavía se debe, lo que sobra vuelve a su moneda; ver "Lo que sobra de un pago cargado para el otro total vuelve a su moneda", al final). Y ningún contrato ya cargado cambia sus números solo: sin cotización en el cobro, la cuenta es la de antes (probado con 4.000 contratos armados al azar).
- **Dónde vive.** La cuenta, en un solo lugar: `repartir()` en `relacion-contrato.php`; la usan la planilla, las cajas de arriba, la ventana, la de solo mirar y la exportación (`cuentas()`), y el formulario (`pintarPagos()`). En el servidor, `bs_contrato_cambio()` en `contratos.php` guarda la cotización también cuando el cobro se descuenta de su misma moneda. El cierre del mes ya escribía la cotización de cada cobro; la carga de la planilla no se tocó. **Desde el 8/12/2026 el servidor tiene una copia de esa cuenta** (`bs_contrato_falta()` y `bs_contrato_cobrado()`, en `_contratos.php`), solo para saber si un contrato está cobrado: el cierre impreso de un mes se habilita cuando todos sus contratos están pagados y archivados (`reportes.md`, "El cierre impreso de un mes"). No muestra ni manda montos; la plata se sigue viendo con la cuenta de la pantalla. Si se toca una, se toca la otra: una prueba (`saldoigual.js`) les pasa los mismos 613 contratos a las dos y compara.
- **La cotización de la seña, con dos caminos (mismo día).** El dueño: "si la seña es en dólares debería poder añadir la cotización del dólar"; "debo tener 2: tomar día automático, cotización dólar manual"; y sobre un contrato que seguía diciendo "a favor": "va a seguir quedando así porque no pusimos a qué dólar se cotiza la seña, y no debería".
  - Donde la seña lleva cotización hay dos botones y el campo con el número: **"Dólar del día · 1.645"** (el automático: dice cuánto es y lo pone) y **"Manual"** (se escribe). Escribir en el campo ya es Manual. Se guarda el número, no el modo: un contrato guardado se abre con su número, como Manual.
  - **Con la seña en dólares el campo está siempre.** Si la cuenta la necesita (el contrato está solo en pesos, o la seña pasa del total en dólares), es obligatoria. Si no, queda anotada con la seña ("USD 500 = $ 822.500. Queda anotada con la seña"), no cambia el saldo, y se lee en la ventana de solo mirar ("USD 500 · dólar a $ 1.645") y en el cierre del mes.
  - **Cuándo se toma sola la del día:** cuando la cuenta la necesita y no hay ninguna (así se resuelve el contrato que decía "a favor": se abre, ya está puesta, se guarda), y cuando en esa ventana se carga o se cambia una seña en dólares. A una seña en dólares ya guardada sin cotización no se le pone sola: quedaría anotado el dólar de hoy en una seña de otro día.
  - El dólar del día era el de hoy, el mismo de la calculadora (`/calculadora/dolar.php`), y el sistema no guardaba el de cada día. **Cambió el 10/12/2026:** es el oficial venta del día de la seña, y el sistema sabe el de cada fecha. Ver "El dólar del contrato es el de la seña".
  - Si la seña que llevaba cotización deja de necesitarla y pasa a pesos, la que se había tomado sola se va con el campo. Si más adelante el total en dólares baja de la seña, la cotización anotada es la que convierte lo que sobra.
  - Los pagos no cambiaron: un pago pide la cotización solo cuando la cuenta la necesita, y viene con la del día.
- **La seña en dólares del tablero trae su cotización (mismo día).** La ventana de la seña del tablero, con USD, tiene los mismos dos caminos (ver `tablero-obras.md`). La cotización viaja con la seña al contrato: si el contrato está solo en pesos, la seña ya puede pasar sola y se descuenta de los pesos; si tiene total en dólares, queda anotada y sirve para lo que pase de ese total. Sin cotización, todo sigue como antes (`bs_contrato_traer()`).

## Los montos se escriben con sus puntos de miles (8/12/2026)

El dueño: "Cuando cargo el nro de la seña, no puedo ver la separación tipo 1.000 10.000 100.000 1.000.000." (La ventana de la seña del tablero ya lo hacía; la del contrato, no.)

- **Dónde:** los seis campos de plata de la ventana del contrato: Total en dólares, Total en pesos, Seña recibida, las dos cotizaciones y el monto de Nuevo pago. Desde el 10/12/2026 el monto de la seña se escribe en su recuadro ("Seña" o "Editar la seña"); son los mismos seis campos.
- **Cómo:** a medida que se teclea, el campo pone los puntos: 1, 10, 100, 1.000, 10.000, 100.000, 1.000.000. Los centavos van con coma, hasta dos. El cursor queda donde estaba, también escribiendo o borrando en el medio.
- **El punto lo pone el campo.** Un punto tecleado a mano no cuenta: "570.000" queda 570.000 y "1.5" queda 15 (los centavos son con coma, y se ve en el momento). La tecla de decimal del teclado numérico escribe la coma.
- **Un monto pegado, o puesto entero, se lee como siempre:** "570000", "570.000", "1250.50" y "$ 1.234.567,8" valen lo mismo que antes, y entran ya con sus puntos.
- **Dónde vive:** `conMiles()` en `relacion-contrato.php`; los campos, en `MONTOS`. No cambió cómo se guarda ni cómo se lee un número (`num()`).

## El día de la seña marca el día del contrato (9/12/2026)

Dueño: "El día de la seña es el que marca el día del contrato." Y, cuando se le contó cómo iba a quedar: "¿Si no tiene seña qué pasa?" El porqué y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-09-el-dia-de-la-sena-marca-el-dia-del-contrato.md`.

- **Con seña, la fecha del contrato es la de la seña.** En la ventana, "Fecha del contrato" dice al lado "· la marca la seña", muestra el día de la seña y no se escribe: para cambiarla se cambia "Fecha de la seña", y la del contrato la sigue. Desde el 10/12/2026 la fecha de la seña se cambia con "Editar", en el renglón de la seña.
- **Sin seña no cambia nada:** la fecha del contrato se pone a mano, como siempre. El día que se le carga la seña, pasa a ser el de la seña.
- **Qué día toma una seña a la que no se le pone fecha:** en un contrato nuevo, el del contrato (son el mismo día); en uno que ya existía, hoy, que es cuando se la está cargando. La ventana lo muestra antes de guardar.
- **Corregir el monto no mueve el día**, ni de la seña ni del contrato.
- **La seña que se tilda en el tablero** pasa al contrato con su día (ya pasaba) y, desde hoy, el contrato toma ese día.
- **El contrato que se crea desde una ficha** ("Obras en el tablero sin contrato") nace con el día de la seña de la ficha, no con el de hoy.
- **Como el mes de un contrato es el de su fecha,** un contrato que recibe la seña en otro mes pasa a ese mes: en la planilla, en los totales y en el cierre impreso (`reportes.md`).
- **Los contratos ya cargados no se mueven solos.** Uno que quedó con las dos fechas distintas sigue igual hasta que alguien lo abre y lo guarda desde su ventana, le cambia la seña o le toca la fecha. No lo mueven un pago, desenlazarlo, ni que se abra la página.
- **El aviso va en el pie de la ventana, arriba de "Guardar":** "Al guardar, el contrato pasa del lun 09/11 al lun 30/11, que es el día de la seña. Si la seña fue otro día, corregila con «Editar»." En ámbar (pide una acción). Sale cuando el contrato va a cambiar de fecha: al abrir uno de antes, o al cambiarle el día a la seña. Está en el pie porque es lo que va a hacer "Guardar" y se ve con la ventana en cualquier lugar. Después de guardar, el cartel lo repite y la lista queda en el mes nuevo. (Hasta el 10/12/2026 terminaba "cambiá «Fecha de la seña»", que era un campo de la ventana.) Si lo que va a mover la fecha es la seña que se está por registrar, lo avisa el recuadro de la seña, arriba de su botón.
- **Por qué no se alinearon todos de una:** hasta hoy una seña cargada sin fecha quedaba con el día en que se cargaba, que puede no ser el día en que se cobró. Moverlos solos habría cambiado de mes contratos con una fecha que nadie miró.
- **Dónde está:** `bs_contrato_fecha_de_sena()` en `_contratos.php` es la regla; la llaman `crear`, `editar`, `sena` y `bs_contrato_traer()` en `contratos.php`. En la página, `atarFecha()`. La carga de la planilla (`contratos-importar.php`) no cambió: respeta las dos fechas como vienen.

## El día de la seña llega a la ficha (9/12/2026)

Para que el calendario pueda mostrar la seña con su día sin leer contratos, la ficha lleva el día de su seña.

- Al pasar la seña del contrato a la ficha (al guardar, y al "Cargar en Por medir") viaja con su fecha.
- Al abrir Relación-Contrato, si un contrato y su ficha tienen la misma seña (misma moneda y mismo monto) con distinto día, el de la ficha se pone al día con el del contrato (`pasarSenaFecha()`; acción `sena_fecha` del tablero). Manda el contrato, que es donde manda la plata. No toca ningún monto.
- La primera vez que se abra la página después de subir esto se van a alinear, de una, todas las fichas que estén en ese caso. En Control quedan como "La fecha de la seña de la ficha se puso al día con la de su contrato (automático)".

## El plazo de entrega, también desde el contrato (9/12/2026)

Dueño: "Tanto en calendario como ficha relación de contrato debo poder definir el plazo de entrega, sincronizado con el tablero."

- En un contrato enlazado, al final de "Obra", está el campo **"Plazo de entrega · el mismo del tablero y del calendario"**. No es un dato del contrato: es el plazo de la ficha. Al guardar viaja al tablero (acción `plazo`, con `desde_contrato`) y de ahí lo leen las tres pantallas. Solo viaja si se cambió en esa ventana.
- Debajo dice lo mismo que la ventana del calendario: "Plazo normal: mar 29/12 (20 días corridos desde la medición)", o "Todavía no se midió: …". Con un día distinto del normal aparece "Volver al plazo normal".
- **La que se retira** propone 12 días ("Para retirar se prometen 12 días corridos desde la medición: …", botón "Usar ese día"), y el campo va vacío hasta que el plazo se define. → `tablero-obras.md`, "Se retira".
- Un contrato sin ficha no tiene el campo. Quien no puede editar contratos, tampoco.
- Las reglas del texto están dos veces, una en cada página (`plazoDe()` en `relacion-contrato.php` y en `calendario.php`): si se toca una, se toca la otra. La prueba `senadia.js` compara lo que dicen las dos. **Desde el 15/12/2026 están tres veces:** el tablero también define el plazo de cualquier ficha (los tres puntitos, o tocando el renglón de la entrega) y tiene su propio `plazoDe()`, copiado del calendario; la prueba `plazo-t.js` compara esas dos. Lo que se pone en el tablero se ve en este campo, y al revés. La página del contrato no cambió. → `tablero-obras.md`, "El plazo de entrega, también desde el tablero".
- En pantallas táctiles el botón de al lado del texto mide 44 px de alto. De paso se arregló que ahí se veía aunque estuviera escondido.

## Cómo se pagó la seña (9/12/2026)

Dueño: "La seña recibida debo marcar si fue efectivo, efectivo USD, transferencia, punto de venta. Los que no lo tienen no importa." Hasta ese día la seña no decía cómo había entrado; los pagos, sí.

- **Desde el 10/12/2026 se elige en el "Cómo" del recuadro de la seña:** un desplegable con los cuatro de "Nuevo pago" (Efectivo $, Efectivo USD, Transferencia y Punto de venta), que dice el medio y la moneda de una vez. Hasta ese día eran tres botones ("Cómo se pagó la seña") debajo de la seña, y la moneda iba en un campo aparte.
- **En dólares solo hay efectivo,** igual que en los pagos: la única opción en dólares es "Efectivo USD".
- **No es obligatorio.** El desplegable abre en "Elegir…" y la seña se registra igual. La que queda así lo dice en su renglón de Cobros, en ámbar ("falta cómo se pagó"), y figura como "Falta cómo se pagó" en los ingresos del mes, en Control (`reportes.md`). Una seña que ya lo tiene anotado no ofrece dejarlo en blanco: se cambia por otro.
- **La seña que llega del tablero no lo trae** (el tablero no pregunta cómo se pagó): el contrato conserva el que tenía anotado, si es la misma moneda.
- Un guardado que no sabe de este dato (una pestaña vieja, "Desenlazar") no se lo saca a la seña. De paso se arregló que guardar un contrato le borraba a la seña la nota que traía de la planilla.
- Se guarda en la seña como `medio`, con la misma lista cerrada de los pagos (`bs_contrato_medio()`).

## El dólar del día, elegido por defecto en la seña (9/12/2026)

Dueño: "Debe estar seleccionado como default el dólar automático del día en la seña."

- **Al cargar una seña, "Dólar del día" viene elegido** siempre que la cotización aparece (ya era así cuando la cuenta la necesitaba o cuando se cargaba la seña en esa ventana). Desde hoy también cuando la seña es de hoy y no tenía cotización.
- **La ventana recuerda cómo se eligió.** Hasta ese día se guardaba solo el número, y al volver a abrir el contrato siempre aparecía elegido "Manual", aunque se hubiera tomado el dólar del día. Ahora se guarda también de dónde salió (`cot_auto`), en el contrato y en la ficha del tablero, y viaja con la seña de uno a otro.
- **"Dólar del día" de una seña guardada es el de su día, no el de hoy.** Si hoy el dólar es otro, la seña sigue con el número de aquel día, y guardar el contrato no se lo cambia. Para tomar el de hoy se elige "Manual" y después "Dólar del día".
- **A una seña de otro día que no tiene cotización no se le pone la de hoy:** no es el dólar de su día. El campo queda vacío para escribirla.
- **Las cotizaciones guardadas antes de este cambio** no dicen de dónde salieron. Abrían en "Dólar del día", con su número; el dueño encontró así dos señas del mismo día con dos números ("¿cómo el mismo día tiene 2 USD diferente?"). **Desde el 10/12/2026 lo decide el oficial de ese día:** el mismo número es "Dólar del día"; otro número es "Manual". No cambia ningún número.
- En el tablero, la ventana de la seña ya arrancaba en "Dólar del día".

## La pesificación del total: por ahora, solo la cuenta (9/12/2026)

Dueño: "El día que se seña, y el cambio del día USD, es el cambio con el cual se pesifica el total del contrato si este es un USD. Armalo pero dejalo por ahora como lógica backend, hasta que te diga qué hacer con ello."

- **No se ve en ninguna pantalla, no sale en ninguna lista y no cambia ningún saldo.** Es una función del servidor: `bs_contrato_pesificado()` en `_contratos.php`. (Desde el 12/12/2026 el total pesificado sí se ve, en el resumen de los cobros, pero lo calcula la página: ver el último punto.)
- **La cuenta:** total en dólares × el dólar del día de la seña, más el total en pesos si el contrato tiene los dos.
- **Cuál es el dólar del día de la seña:** la cotización de la seña, si tiene. Si no, el dólar que el servidor anotó solo al guardarla.
- **El servidor anota el dólar del día sin que nadie lo pida** (`sena.dolar_dia`): cuando se guarda una seña con fecha de hoy, toma el dólar oficial de hoy, el mismo que usa la calculadora (lo lee de lo que `dolar.php` dejó guardado; no sale a buscarlo). Sirve para la seña en pesos de un contrato que también tiene dólares, a la que la ventana no le pide cotización. No sale del servidor.
- **Cuando no se puede saber,** la función lo dice: el contrato no tiene seña, o la seña es de otro día y no tiene cotización (el sistema no guarda el dólar de cada fecha).
- Qué hacer con eso lo define el dueño: no mostrarlo ni usarlo en ninguna cuenta sin preguntarle.
- **El 10/12/2026 el dueño dijo qué hacer con ese dólar:** es el dólar del contrato. Con él se cargan los pagos y Control dice los pesos de un cobro en dólares (sección siguiente). **El total pesificado sigue sin mostrarse en ninguna pantalla.**
- **El 12/12/2026 el total pesificado pasó a verse, en un solo lugar:** la celda "Total" del resumen de los cobros, en la ventana del contrato. El dueño: "En total poner pesificado total igual que falta." **Lo calcula la página, con el dólar del contrato** (`bs_contrato_dolar()`) y la misma cuenta que "Falta", así que el total es siempre lo cobrado más lo que falta. **`bs_contrato_pesificado()` sigue sin usarse:** hace la cuenta con la cotización de la seña o con el dólar que el servidor anotó ese día, sin el oficial de ese día, y con ella el total no siempre sería lo cobrado más lo que falta. En ninguna otra pantalla ni lista se muestra, y ningún saldo cambió. Ver "El resumen de los cobros, en tres celdas".

## El dólar del contrato es el de la seña (10/12/2026)

**Qué encontró el dueño.** Dos señas con fecha 2/11, las dos en dólares, que decían "Dólar del día · 1.565" y "Dólar del día · 1.575". "¿Cómo el mismo día tiene 2 USD diferente? ¿Es una diferencia intradía? ¿O tenemos otro problema?" Era otro problema: el sistema tomaba el dólar del día en que la seña se **cargaba**, no el del día de la seña. El oficial venta fue 1.565 el 2/11 y 1.575 el 16 y el 17/11: la segunda seña se había cargado uno de esos días, con la fecha 2/11 puesta a mano. Y la ventana le ponía el cartel "Dólar del día" a cualquier cotización guardada.

**Las reglas, con sus palabras:**

- "El que tomamos es oficial dólar venta." Es el de DolarHoy, el mismo de la calculadora. No el blue.
- "Cuando agregamos la seña, esa es la cotización de dólar que se congela." Lo guardado no se mueve con los días.
- "Cuando se registra un pago de no tipo seña, acá podríamos pensar que la fecha de ese pago toma el dólar de la fecha del pago. Pero no: todo toma el dólar de la fecha de la seña. En contrato donde aplica, por supuesto."
- "Ya no se pide cotización del dólar para ese pago, sino que ya el dólar que se guardó cuando se puso la seña y su fecha, ese es el dólar de cotización del contrato."
- "Si por alguna razón DolarHoy se cae, etc., en el día el fallback es manual."

**Cómo quedó:**

- **"Dólar del día" es el oficial venta del día de la seña**, aunque se cargue después. Al escribir "Fecha de la seña" el botón dice el de ese día y, si la fecha cambia, cambia con ella. Lo escrito a mano ("Manual") no se toca.
- **El sistema sabe el dólar de cada día** (`calculadora/api/_dolar.php`). Sale de dos lados: lo que vio ese mismo día (cada vez que `dolar.php` consigue el dólar lo deja anotado en `bs-data/dolar/dias.json`, un renglón por día) y, para un día que no vio, el historial público del oficial (argentinadatos.com; para el 2/11/2026 da 1.515 / 1.565, lo mismo que DolarHoy). Lo visto manda sobre el historial. La ventana lo pide con `dolar-dia.php?fecha=`.
- **Si de un día no hay dato, no se inventa:** "Dólar del día" queda apagado, la ventana lo dice y la cotización se escribe a mano. No se usa el de otro día. (Desde el 14/12/2026, si el servidor no consigue ese día, lo pide el navegador: ver "'Dólar del día' cuando el servidor no consigue ese día".)
- **Una cotización guardada dice lo que es.** "Dólar del día", si es la de su día (el servidor lo deja anotado en `sena.cot_dia`, y solo cuando puede dar fe: la seña es de hoy, o el número es el oficial que tiene anotado de ese día). "Manual", si se escribió a mano o si el número no es el de su día; el botón de al lado ofrece el del día, y con un toque queda corregida.
- **El dólar del contrato** (`bs_contrato_dolar()` en `_contratos.php`): la cotización de la seña; si no tiene (una seña en pesos no la necesita; desde el 14/12/2026 se le puede poner, ver "La seña en pesos también lleva su dólar"), el dólar que el servidor anotó el día de la seña; si tampoco, el oficial anotado de ese día. Sin seña, o con la seña de un día sin dato, el contrato no tiene dólar.
- **Un pago ya no pide cotización.** Si se convierte (entra en una moneda y se descuenta de la otra, o pasa de lo que falta en la suya), va al dólar del contrato. En "Nuevo pago" no hay campo: dice "Dólar del contrato · el de la seña: 1.565 · USD 100 = $ 156.500". El servidor guarda el pago con ese dólar mande lo que mande la página. El campo aparece solo cuando el contrato no tiene dólar; sin seña propone el del día del pago.
- **Si a la seña se le corrige la cotización, los pagos cargados al dólar del contrato la siguen** (llevan la marca `cot_contrato`). Los pagos cargados antes de este cambio, con su propia cotización, no llevan la marca y no cambian.
- **Ningún contrato ya cargado cambia sus números solo.** La seña que quedó con el dólar de otro día se corrige abriéndola: un toque en "Dólar del día" y Guardar.
- **Control** dice los pesos de cada cobro en dólares, con ese dólar. Ver `reportes.md`, "Ingresos del mes".
- En el tablero no cambió nada: la seña que se tilda ahí es de hoy y toma el dólar de hoy.

`dolar.php` sigue teniendo su respaldo de antes: si DolarHoy no contesta, lee el mismo oficial de dolarapi.com. Si tampoco, no hay dólar del día y se escribe a mano.

Decision log: `01-strategy/decision-log/2026-12-10-el-dolar-del-contrato-es-el-de-la-sena.md`.

## Otros cambios del 10/12/2026

- **"Ctto paralelo" ya no existe.** "Elimina este concepto de ctto paralelo." Salió de la ventana (el N° de contrato va solo, a todo el ancho), de la planilla, del buscador, del Exportar, del importador y del cierre del mes. El servidor no lo recibe ni lo manda. Lo que un contrato ya tenía anotado no se borró del archivo: queda ahí, sin uso.
- **El contrato de una obra archivada conserva el "Historial del tablero".** "Veo que los archivados pierden su historial desplegable de tablero, en la ficha de relación-contrato." La ficha sale del tablero al archivarse, pero se guarda un año, como sus fotos: al abrir el contrato, el historial se le pide al servidor (`contratos.php?historia=<id>`) y queda debajo de las fotos, plegado, con todas las etapas; la última, "Por archivar", cierra el día en que se archivó. No viaja en la lista de contratos.
- **La ventana dice cuándo se cargó el contrato.** "Si bien el contrato oficialmente adquiere la fecha del pago de la seña, no debería perderse cuándo se cargó tampoco." El dato siempre estuvo guardado (`creado`). Se lee al lado de la fecha ("lun 02/11 · cargado el lun 16/11") cuando no es el mismo día.

Decision log: `01-strategy/decision-log/2026-12-10-cuatro-cambios-en-relacion-contrato.md`.

## Un contrato solo, adentro de Control (10/12/2026)

Dueño: "Desde Control, si doy click en el nombre debería abrir la ficha ahí mismo, no llevarme a Relación."

- Control abre esta misma página adentro de un marco, con `?contrato=<id>&solo=1`. Se ve solo la ventana de ese contrato: sin encabezado, ni menú, ni planilla. Es la ventana de siempre, con las mismas reglas.
- **Solo cambia cuando está adentro de un marco** (`EN_MARCO`). Abierta a mano con esa dirección se ve entera.
- **Le avisa a la pantalla de afuera** tres cosas: cuánto mide la ventana (`bsContratoAlto`), para que el marco tenga ese alto; que se cerró (`bsContratoCerrado`), con si se guardó algo y el último cartel; y que se abrió o se cerró una foto en grande (`bsContratoFoto`), para que el marco ocupe toda la pantalla mientras tanto. Mientras una acción está en marcha (guardar puede abrir otra ventana, la de enlazar) no avisa que se cerró.
- **La foto en grande, adentro del marco:** la ventana del contrato se esconde sin tocarla (`con-foto`) y vuelve al cerrar la foto. Lo escrito queda como estaba.
- Un link de adentro (ir a la ficha del tablero) lleva a toda la pantalla, no al marco. Si se vence la sesión, también.
- Si Control se borra, acá no cambia nada: sin marco, nada de esto corre.

## Los filtros, en un solo botón (10/12/2026)

Dueño, sobre la parte de arriba de la pantalla: "Podemos repensar la estética y organización de esta parte. Quiero algo menos saturado. Prefiero que los filtros estén en algo desplegable o algo moderno que se te ocurra. La idea no es quitar información sino trabajar en una estética hermosa, simple, ordenada, organizada y que no abrume."

- **Antes:** una fila de hasta nueve botones, cada uno con su cantidad, y al final dos desplegables (Etapa y Procedencia). Todo a la vista siempre, se usara o no.
- **Ahora hay un botón, "Filtros".** Abre un panel con tres columnas: **Mostrar** (Todos, Con saldo, Pagados, Completos y, después de una raya, lo que falta: Sin cargar al tablero, Sin verificar, Sin N°, Sin turno, Seña distinta), **Etapa** y **Procedencia**. Son las mismas opciones, con las mismas cantidades al lado. La cantidad de lo que falta va en ámbar, como antes; una opción sin contratos queda apagada.
- **Elegir no cierra el panel.** Se pueden combinar las tres columnas y la planilla cambia con cada toque.
- **Lo que está puesto queda a la vista, al lado del botón:** una pastilla oscura por filtro ("Con saldo", "Por instalar", "Alberdi"), con su ×. Tocarla saca ese filtro y nada más. Al lado dice cuántos quedan ("7 de 17"). Con dos o más aparece "Quitar filtros".
- **Se cierra** con el mismo botón, con Escape o tocando afuera. El toque de afuera sigue su camino: si fue sobre un contrato, lo abre.
- **Con el teclado:** flecha arriba y abajo pasan de una opción a otra; izquierda y derecha, de columna; Inicio y Fin van a la primera y a la última.
- **En el celular** el panel sube desde abajo, de lado a lado, con el fondo oscurecido, y tiene un botón "Ver N contratos" que lo cierra. Cada opción mide 44 px o más.
- **Qué filtra cada cosa no cambió.** Tampoco las cantidades, lo que queda puesto al pasar de mes, lo que baja "Exportar" ni que los totales de arriba sigan solo a la procedencia. Se comprobó contra la página publicada, puesta al lado: 840 combinaciones de filtro, etapa y procedencia (tres meses, la búsqueda, el Operador y el celular), con los mismos contratos, en el mismo orden, los mismos totales, el mismo pie y las mismas cantidades.
- **La franja de totales no se tocó.** La primera versión sacaba las cinco cajas y ponía los números en un renglón. El dueño la frenó antes de verla terminada: "Cuidado, esto no es estética. Si es así preferiría la forma anterior con la actualización de la estética de los filtros." Las cajas volvieron como estaban. No cambiarles la forma sin preguntarle.
- Dónde vive: en `relacion-contrato.php`, el dibujo en `dibujar()` (busca "LOS FILTROS") y abrir y cerrar en `abrirFiltros()`. El servidor no cambió.

Decision log: `01-strategy/decision-log/2026-12-10-los-filtros-en-un-boton-y-el-pulido-de-la-ventana.md`.

## La seña se registra, como un pago (10/12/2026)

Dueño, sobre "Plata", adentro de la ventana del contrato: "Pensaba reorganizar mejor esta sección. Queremos algo claro, que no confunda. Estético. Organizado. Pensaba hacer de la seña algo que se guarda y se registra tipo el agregamiento de pago, no algo como que se pone y se deja así. Por definición de seña es una sola y al principio. Así que no agregaría el agregar otra seña. Eso ya le corresponde a nuevo pago."

**Cómo estaba.** La seña eran tres campos (Seña recibida, Moneda, Fecha de la seña) y tres botones ("Cómo se pagó la seña") que se guardaban con el "Guardar" de toda la ventana. Debajo, los pagos, que sí se cargaban con su botón. Dos cosas iguales, la plata que entra, se cargaban de dos maneras.

**Cómo quedó "Plata", de arriba abajo:**

1. **Los dos totales** (dólares y pesos).
2. **"Cobros":** lo que ya está registrado, un renglón por cobro. Primero la seña ("Seña · mar 01/12 · Transferencia · $ 490.000") con "Editar"; después cada pago, con su ×. Sin cobros dice "Todavía no hay cobros registrados." **Desde el 11/12/2026 los cobros van en una caja, la seña se edita con un lápiz y cada pago se borra con una cruz** (ver "Plata: la caja de cobros, con el diseño del dueño", al final). Donde acá abajo dice "Editar", es ese lápiz. **Desde el 14/12/2026 cada pago también lleva un lápiz, en el lugar de la cruz, y se borra desde adentro** (ver "Un pago registrado se corrige", al final).
3. **Un recuadro para registrar lo que sigue,** un formulario por vez: "Seña" mientras el contrato no tiene ningún cobro y, con la seña registrada, "Nuevo pago". No hay "otra seña".

- **"Registrar seña" la guarda en el momento,** como "Agregar pago". La ventana sigue abierta y el recuadro pasa a "Nuevo pago". Es la misma acción del servidor por la que llega la seña que se tilda en el tablero (`contratos.php`, `sena`): el servidor no cambió.
- **El recuadro de la seña tiene los tres campos de "Nuevo pago":** Monto, Cómo y Fecha. "Cómo" dice el medio y la moneda de una vez (Efectivo $, Efectivo USD, Transferencia, Punto de venta). Sigue sin ser obligatorio (ver "Cómo se pagó la seña").
- **"Editar"** abre ese mismo recuadro con la seña registrada: "Guardar seña", "Cancelar" y, a la derecha, "Quitar la seña", que pide confirmar ahí mismo ("Sí, quitar la seña" / "No, dejarla"). Quitarla no toca los pagos ni la fecha del contrato.
- **La cotización es la de siempre:** aparece cuando la cuenta la necesita, o con la seña en dólares; "Dólar del día" es el oficial venta del día de la seña y "Manual" el que se escribe.
- **Lo que va a pasar al tocar el botón se dice antes,** arriba del botón: si el contrato cambia de día ("Al registrar la seña, el contrato pasa del lun 09/11 al lun 30/11, que es el día de la seña") y si la ficha, que está en Por medir sin su seña, queda tildada también en el tablero.
- **En un contrato nuevo** todavía no hay dónde guardarla: el recuadro dice "Se registra al guardar el contrato", no tiene botón y la seña viaja con "Guardar".
- **Un contrato sin seña puede tener pagos:** el link de la derecha del recuadro pasa de un formulario al otro ("Cargar un pago sin seña" / "Registrar la seña").
- **"Guardar" no guarda si quedó algo escrito sin registrar,** y dice qué: una seña escrita sin registrar, una seña a medio corregir o un pago escrito sin agregar. Hasta ese día, el monto de un pago escrito y no agregado se perdía sin aviso.
- **Si al cambiar los totales la seña registrada pasa a necesitar la cotización y no la tiene,** toma el dólar de su día, lo dice debajo de los cobros y queda guardado con "Guardar". Si de ese día no hay dato del oficial, no se inventa: pide tocar "Editar" y escribirla.
- **Lo escrito en el recuadro no cuenta como cobrado** hasta que se registra: arriba, "Cobrado" y "Saldo" se mueven recién ahí. En un contrato nuevo sí cuenta lo escrito, porque se va a registrar con el contrato.
- **En el celular** el renglón de cada cobro va en dos líneas: el día arriba y cómo se pagó abajo. Desde el 11/12/2026, arriba van también qué es y el monto.
- **Las reglas de la seña no cambiaron:** su día marca el día del contrato, pasa sola desde el tablero, lo que sobra va al otro total, el dólar del contrato es el de la seña.
- **Lo demás de la ventana guarda lo mismo que antes.** Se comprobó contra la página publicada: trece casos (cambiar todos los campos, material y pileta de un contrato enlazado, "Se retira", el plazo, un contrato nuevo con y sin seña, agregar y borrar un pago, borrar el contrato, guardar sin tocar nada un contrato de antes con las fechas distintas), partiendo de los mismos datos. Queda guardado lo mismo en el contrato, en la ficha y en la papelera, con los mismos pedidos al servidor y en el mismo orden.
- Dónde vive: en `relacion-contrato.php`, `senaDe()`, `abrirSena()`, `registrarSena()`, `quitarSena()`, `trasSena()` y `pintarPagos()`.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-10-la-sena-se-registra-como-un-pago.md`.

## Los microdetalles de la ventana del contrato (10/12/2026)

Dueño: "Trabajá en los microdetalles estéticos y de diseño de las fichas del cliente, aprovechando." Se repasó la ventana entera, midiendo, no solo "Plata".

- **Todos los campos y botones de opción miden lo mismo:** 45 px (46 en tablet y celular). Los botones de Factura, Muebles y Pileta medían 40, cinco menos que el campo de al lado.
- **El texto empieza en el mismo lugar en los tres tipos de campo:** a 14 px del borde. El desplegable empezaba a 18 y la fecha a 15. Medido en los píxeles de la captura, en computadora, tablet y celular.
- **Los desplegables llevan su propia flecha,** a 13 px del borde, igual en todos. La del navegador quedaba pegada al borde y cambiaba de un navegador a otro.
- **El texto de ejemplo de un campo vacío se lee:** va en el gris de la casa (`--text3`), a 4,5:1 o más. Era el gris del navegador: 4,0:1 en oscuro, y el de Notas, 3,6:1.
- **Las rayas que separan se ven:** entre secciones, en el recuadro del tablero, en el de Presupuestos, entre cobros y en el panel de los filtros usan `--raya` (1,71:1 en claro, 1,88:1 en oscuro). La de las secciones medía 1,19:1. Desde el 11/12/2026 la raya de cada sección va al costado de su título (ver "La pasada de lupa").
- **Lo que está a la derecha termina en el mismo borde:** la × de borrar un pago quedaba 12,5 px adentro del borde donde terminan "Editar" y los montos.
- **El pie:** "Borrar contrato" apoya en el borde del contenido (estaba 10 px adentro) y los tres botones miden lo mismo; en tablet y celular, 44 px (medían 43). En un celular de 390 px entran en un renglón. Desde el 11/12/2026 lleva una raya arriba, de borde a borde.
- **Arriba, en el celular:** el nombre y la etapa van en un renglón; "N° · fecha · cargado el" no se parte por la mitad de un dato; los tres tildes ocupan dos renglones en lugar de tres.
- **La pastilla de la etapa** mide lo que mide su texto (tenía un ancho mínimo que la dejaba descentrada).
- **En oscuro,** el calendario que abre el navegador sale oscuro.
- **Un solo aro de foco** para todo lo que se toca (botones, links, el "Historial").
- **Lo que no se tocó, a propósito:** las dos formas de botón (pastilla para una acción, rectángulo para una opción), el borde de los campos y el triángulo del "Historial".
- **Cómo se midió:** diez pantallas (cuatro anchos de computadora, tablet parada y acostada, dos celulares, y oscuro en computadora y celular), 308 comprobaciones; cada renglón de campos, en siete anchos; el contraste de cada texto, en claro y oscuro.
- **No se pudo probar en Safari ni en Firefox** (acá solo hay Chromium). La flecha propia del desplegable es estándar. El ajuste de la fecha es propio de Chrome y Safari: en Firefox ese campo queda como lo dibuja Firefox.

Decision log: `01-strategy/decision-log/2026-12-10-los-filtros-en-un-boton-y-el-pulido-de-la-ventana.md`.

## La pasada de lupa: respiros, separaciones y orden (11/12/2026)

Dueño, al ver las imágenes del pulido: "Eso: trabajá en los microdetalles, orden visual máximo, estética hermosa, cuidada hasta el último detalle, claridad, toques mínimos, secciones claras." "Respiros, separaciones, orden visual confortable." "Hacé todo ese repaso a nivel Relación de Contrato y ficha." Y sobre la ventana: "Mejorar estética de separación de secciones dentro de la ficha, sin hacerlo exageradamente, sin hacer una ficha infinita tampoco. Cuidar ese orden y confort visual que el ojo humano pide."

No cambió qué se ve ni qué hace cada cosa: cambió dónde apoya y cuánto aire tiene. Todo medido.

**En la ventana del contrato**

- **Las secciones (Cliente, Contrato, Plata, Obra):** el título lleva su raya al costado, en el mismo renglón, y todo el aire va arriba: 30 px, el doble de lo que separa un campo del siguiente. Antes la raya iba sola en su renglón, con casi el mismo aire arriba (24) que abajo (18), y no se leía de qué sección era. Separa más y gasta menos: con todo lo de esta pasada, la ventana del ejemplo mide 47 px menos de alto en computadora y 60 menos en el celular. Contra la publicada, sumando el pulido del 10/12: de 2.270 px a 2.226 en computadora, de 2.309 a 2.276 en la tablet y de 3.415 a 3.098 en el celular.
- **Las cajas son todas iguales:** la de Total, Cobrado y Saldo, la del tablero, la de Presupuestos y la de registrar un cobro tienen el mismo borde, la misma esquina (6 px, la de los campos) y 12 px de aire a los costados. Antes una tenía la esquina más redonda, la del tablero no tenía borde y cada una tenía su aire (14, 12 y 14 px). **Más tarde ese día, las dos cajas de "Plata" (los cobros y el recuadro para registrar) pasaron a las medidas del diseño del dueño:** esquina de 10 px y 20 px de aire (16 en el celular). Las otras tres siguen como dice acá.
- **Todo lo que está adentro de un borde empieza a escribir en la misma línea,** sea un campo o una caja: a 13 px de su borde (1 de borde y 12 de aire). Lo que está afuera (los rótulos y los títulos de sección) empieza en el borde del contenido. Son dos líneas verticales y nada más. Lo que va adentro de una caja (el formulario de "Nuevo pago", por ejemplo) tiene su propia sangría.
- **El pie lleva una raya arriba, de borde a borde.** Queda fijo abajo mientras la ventana se desliza: lo que pasa por debajo se corta en una línea y no en el aire.
- **Entre las dos columnas, 16 px** (eran 12): el doble de lo que separa dos botones de una misma opción. "Factura" y "Muebles colocados", lado a lado, se leían como una sola fila de cinco botones.
- **Los rótulos chicos en mayúsculas tienen todos el mismo espaciado entre letras.** Había dos (0,07 y 0,09).
- **En el celular, Total, Cobrado y Saldo entran enteros en su caja.** Un total de un millón o más se partía: "$" arriba y el número abajo. Ahora un monto es una pieza; si no entra, los tres números se achican juntos, de a medio punto, hasta que entra (nunca menos de 12 px). Lo hace `resAjustar()`.

**En la página**

- **Los cinco números de arriba apoyan en la misma línea.** El de "todos los meses", que es más chico, quedaba 3 px más arriba. El tercer renglón de "Contratos" y el de "Cobrado" diferían en 4 px.
- **Las cajas de los números empiezan a escribir donde empieza la planilla** (16 px adentro del borde; eran 18 y 16). En una pantalla de 1100 a 1199 px la planilla tiene 14 px de aire, y las cajas la siguen. La forma de las cajas no se tocó.
- **Los totales de arriba entran enteros en su caja, en cualquier pantalla.** En una notebook (de 1100 a 1300 px de ancho), en un mes con dólares y pesos, el monto se cortaba con puntos suspensivos: "USD 9.900 + $ 5.160.0…". Un número cortado se lee como otro número. Ahora, si alguno no entra, los números del mes se achican juntos, de a medio punto, hasta 2,5 px menos (de 19 a 16,5); si ni así entran, vuelven a su tamaño y cada monto va en su renglón ("USD 9.900 +" y debajo "$ 5.160.000"), con el tercer renglón de las cajas apoyado en la misma línea. Lo hace `totAjustar()`, que también deja el número de todos los meses apoyado en la línea de los otros, midiendo. Ya pasaba en la versión publicada; lo encontró la prueba de esta pasada.
- **Más aire arriba, parejo:** 22 px hasta el mes, 18 hasta los números y 16 antes y después de "Filtros" (eran 20, 16, 12 y 12).
- **Entre "Saldo" y "Factura", 10 px más.** El saldo termina a la derecha de su columna y "Factura" empieza a la izquierda de la suya: se leían pegados ("$ 530.000 Sí").
- **En el celular, cada monto de arriba queda entero** ("USD 366 +" y abajo "$ 14.582.268"; antes "USD 366 + $" y abajo el número). El número de todos los meses ya no es más grande que los del mes (medía 16 px contra 14,5: un estilo le ganaba al otro). Y "Exportar" y "+ Nuevo contrato" comparten un renglón, de borde a borde (antes "Exportar" quedaba solo, a la derecha).
- **En las tarjetas (tablet y celular):** la raya de adentro se ve (medía 1,19:1; ahora es `--raya`); el renglón de debajo del nombre, si no entra, baja un dato entero (antes se cortaba: "Public…"); "Sin N°" va en ámbar, como en la planilla.
- **En la tablet, las dos tarjetas de un renglón miden lo mismo.** Antes cada una medía lo suyo y debajo de la más corta quedaba un hueco.

**La vista de solo lectura del contrato** (hoy no la ve ningún rol: quien entra a contratos, edita): el recuadro del tablero y el resumen quedaban pegados, sin aire, y el teléfono salía en el azul del navegador. Se corrigió por si un día se usa.

**Cómo se midió.** Las líneas de base, con una sonda en el texto. Las cajas, los rótulos y el aire entre bloques, con un programa que los lee de la página. Con eso se armó una prueba nueva, que mide todo lo de esta pasada en doce tamaños (seis de computadora, tablet parada y acostada, dos celulares, y oscuro en computadora y celular). Después, todas las pruebas de nuevo (los números están en el decision log).

**No se pudo probar en Safari ni en Firefox** (acá solo hay Chromium).

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-11-respiros-separaciones-y-orden.md`.

## Los datos compartidos se cambian en los dos lados (11/12/2026)

El dueño, sobre el pie del recuadro "Enlazado con el tablero y el calendario" ("Cliente, teléfono y dirección se cambian desde el tablero…"): "Que se pueda hacer bidireccionalmente. Siempre con confirmación. Y que el único donde no se pueda cambiar sea desde calendario. Pues relación de contrato y la ficha que sean los capaces de modificar." El porqué de cada detalle, y lo que eligió quien lo hizo, está en `01-strategy/decision-log/2026-12-11-los-datos-compartidos-se-cambian-en-los-dos-lados.md`.

**Los datos:** nombre y apellido, teléfono, dirección, material y pileta (de quién es y el modelo).

- **En el contrato enlazado ya no hay campos apagados.** El pie del recuadro dice: "Nombre, teléfono, dirección, material y pileta se cambian acá o en el tablero, y cambian en los dos. Siempre se pide confirmar."
- **La confirmación.** Si al tocar "Guardar" cambió alguno de esos datos, no se guarda nada todavía: arriba de los botones aparece una caja ámbar, "Cambia también en la ficha del tablero", con un renglón por dato (lo que decía → lo que pasa a decir), y el botón pasa a decir "Confirmar". El segundo toque guarda.
  - Un doble clic no confirma: entre mostrar la caja y aceptar el segundo toque pasa medio segundo.
  - Si con la caja a la vista se toca uno de esos datos, la caja se va y se vuelve a pedir con lo que quedó. Tocar otra cosa (las medidas, una nota) no la quita. Si el dato vuelve a ser el de antes, no queda nada que confirmar.
  - Cargar un dato que faltaba y borrar uno que estaba también se confirman. Lo vacío se dice: "sin teléfono", "sin dirección".
  - Los errores de siempre (falta el nombre, falta elegir la pileta, falta una cotización) salen antes, sin caja.
  - "Cancelar" con la caja a la vista no guarda nada.
- **Qué pasa al confirmar.** Primero va a la ficha, después se guarda el contrato; si el tablero no toma el cambio, no se guarda nada y el error se lee en la ventana. El nombre, el teléfono, la dirección y el material van en un solo pedido (`tablero-editar.php`); la pileta, en el suyo (`tablero.php`, acción `bacha`). Los dos con la marca `desde_contrato`. El aviso lo dice: "Contrato guardado. El teléfono pasó a la ficha del tablero."
- **Cuándo no se pide nada.** Si no cambió ninguno de esos datos. Y si el contrato no tiene la ficha a la vista: sin enlazar, o con la obra archivada o en la papelera. Ahí el dato es solo del contrato y se guarda como siempre.
- **El renglón en la nota de la ficha sigue siendo solo del material y de la pileta** (7/12/2026). El nombre, el teléfono y la dirección no dejan renglón.
- **Al revés: lo que cambia en el tablero llega al contrato.** El contrato guarda una copia de esos datos, que es la que se lee cuando la ficha ya no está a la vista (obra archivada, Control, el cierre del mes). Hasta ese día la copia cambiaba solo al guardar el contrato desde su ventana.
  - El tablero le avisa al contrato cuando se guarda "Editar obra" o la ventana de la bacha, y antes de archivar (`contratos.php`, acción `de_ficha`, la misma por la que ya llegaban la seña y la nota). Lo que no llegue a avisarse lo levanta esta página al abrirse (`de_fichas`).
  - El servidor anota en el contrato lo último que miró de la ficha (`datos_ficha`; no se muestra ni sale del servidor). Cada dato que en la ficha cambió desde esa vez pasa a la copia del contrato. También si se borró; menos el nombre: un contrato no se queda sin nombre. La pileta y su modelo van juntos.
  - **La primera vez que mira una ficha no toca nada: solo anota.** Ningún contrato ya cargado cambió solo. Donde el contrato y la ficha ya venían distintos, siguen así hasta que alguien cambie ese dato en uno de los dos lados.
  - Al desenlazar, o si el contrato pasa a seguir a otra ficha, lo anotado se olvida.
- **Guardar el contrato con la ficha a la vista** deja la copia igual a la ficha en lo que la ficha tiene cargado. Una ventana que quedó abierta con un dato viejo no deja el contrato distinto de su ficha. Donde la ficha no tiene el dato, queda el del contrato.
- **El contrato le sigue completando a la ficha lo que le falte** (18/11/2026). Desde este cambio lo hace después de tomar lo que cambió en las fichas: si no, un teléfono borrado en el tablero volvía solo desde el contrato.
- **Desde el calendario no se cambian.** → `tablero-obras.md`, "Cambios del 11/12/2026".
- **Quién:** quien puede editar contratos (Administrador y Operador). Lo controla el servidor.
- **En Control,** el registro dice "Cambió datos de la ficha desde su contrato" y "El contrato tomó la seña, la nota o los datos de su ficha". No lleva nombres, teléfonos ni direcciones.
- **En un celular de menos de 390 px** los botones del pie de la ventana llevan menos aire a los costados, para que "Borrar contrato", "Cancelar" y "Confirmar" entren en un renglón y nada se corra al aparecer la caja.
- **Dónde vive.** En la página: `compartidosCambios()`, `confMostrar()` y `guardar()`, en `relacion-contrato.php`. En el servidor: `bs_contrato_ficha_datos()`, `bs_contrato_seguir_datos()` y `bs_contrato_alinear_datos()`, en `contratos.php`. La caja del tablero: `confirmar()`, en `tablero.php`.


## El aire del recuadro del tablero (11/12/2026)

El dueño, con una captura del recuadro "Enlazado con el tablero y el calendario" de un contrato: "Podemos agregar unos milímetros estéticos de respiración, milímetros." Y enseguida: "Recordá que siempre te pido cuidar al nivel microdetalles."

El recuadro tenía un hueco distinto en cada parte. Se midió de la letra a la raya (no del renglón a la raya: la letra trae su propio aire arriba y abajo, y con esa cuenta dos huecos "iguales" se ven distintos).

- **De la letra a cada raya hay 12 px, arriba y abajo, en todo el recuadro** (12,5 y 12,3 medidos). Antes: 9,5 arriba y 11,3 abajo en cada renglón (Etapa, Medición, Entrega, Instalación), y 6,5 debajo de las fotos.
- **El rótulo de las fotos ("Plano", "Bacha", "Entrega") arranca a la altura del borde de la foto.** Quedaba 7 px más abajo.
- **El pie tiene su raya arriba,** como cada renglón, con los mismos 12 px. Antes iba suelto debajo de "Historial del tablero", a 18 px, y se leía como parte del historial.
- **Del título del recuadro al primer renglón, 30 px** (eran 27).
- **En el recuadro de una obra archivada o en la papelera,** la frase y lo que viene debajo (las fotos, el historial) llevan el mismo aire.
- **La caja no cambió:** el mismo borde, la misma esquina y los mismos 12 px de aire que las otras cajas de la ventana.
- **Cuánto creció:** 28 px en computadora y en tablet (de 299 a 327, en un contrato con un plano). En el celular, 6: el texto nuevo del pie ocupa un renglón menos.
- **Cómo se midió:** la versión anterior (la de la pasada de lupa) y la nueva, con el mismo contrato, en computadora, tablet y celular, en claro y en oscuro.

Decision log: `01-strategy/decision-log/2026-12-11-respiros-separaciones-y-orden.md`, "Más tarde ese día".

## Lo cobrado y lo que falta, en el título de "Cobros" (11/12/2026)

> **Más tarde ese día cambió la forma, no la cuenta.** El dueño trajo su propio diseño y lo que decía el título pasó al resumen de la caja de cobros (sección siguiente). Todo lo que esta sección dice de la cuenta sigue valiendo: una sola barra, lo que falta en las dos monedas al dólar del contrato, nada convertido sin ese dólar, el porcentaje. Lo que ya no vale es dónde va cada cosa (el título "Cobros 58 %", la barra de 5 px en el lugar de la raya, los 9 px que crecía "Plata") y el nombre de la función que dibuja (`cobTitulo()` pasó a ser `cobResumen()`).

El dueño, con una captura de "Plata" de un contrato: "Sección pago de la ficha en tab Relación de contrato: diría poner barra de completitud y faltante en pesos y USD. Primero dejame ver cómo quedaría, luego si confirmado aplicamos." Y enseguida: "Cuidar estética, ese orden que tanto cuidamos, microdetalles."

Se le mostraron tres lugares posibles (en el título de "Cobros", al pie de la lista y debajo de cada total) y eligió el primero: "La opción A captura mejor cómo trabajamos. Un solo contrato puede ser pagado en su totalidad en pesos o en USD, no es que tenemos a nivel Relación-Contrato una cajita para USD y otra para pesos. Por ejemplo 500 USD y 300 pesos: como se dieron 690 USD, aún faltan poner 300 pesos. La opción A es lo más sólido."

**Cómo quedó.** El título de la lista dice "Cobros 58 %" y, a la derecha, "Falta $ 200.000 = USD 129,45". Debajo va una barra verde: lo cobrado de todo el contrato.

- **Una sola barra para todo el contrato,** tenga un total o los dos. No hay una barra por moneda.
- **Lo que falta se dice entero y en las dos monedas:** primero en la del contrato y, después del "=", lo mismo en la otra, al dólar del contrato (el de la seña). Un contrato en dólares: "Falta USD 190 = $ 300.010". Es la cuenta que hace "Nuevo pago" cuando el cobro entra en la otra moneda, hecha al revés.
- **Con dólares y pesos en el mismo contrato,** lo que falta de los dos totales se junta con ese dólar: todo en pesos = todo en dólares ("Falta $ 3.062.000 = USD 1.950,32"). Cuánto falta de cada total se sigue leyendo arriba de la ventana, en "Saldo".
- **El ejemplo del dueño, en la ventana** (con un dólar del contrato de 1.578,95, que es el que hace cerrar sus números: 500 + 190 = 690): un contrato de USD 500 más $ 300.000 del que entraron USD 500 dice "Cobros 72 %" y "Falta $ 300.000 = USD 190"; si entran USD 690, lo que sobra de los dólares cubre los pesos y dice "Cobros 100 %" y "Pagado". No quedan "300 pesos por poner" en una cajita aparte. Con un dólar de 1.579 se lee "= USD 189,99" y, pagado con USD 690, "USD 0,01 a favor": los dólares van al centavo.
- **Sin dólar del contrato no se convierte nada.** Si el contrato no tiene seña, o del día de su seña no hay dato del oficial, lo que falta va solo en su moneda; si se deben las dos, una más la otra ("Falta USD 500 + $ 300.000"). No se usa el dólar de hoy para decir un monto. La barra, ahí, junta los dos totales con el de hoy, como hacía la de la planilla.
- **Todo pagado:** la barra entera y "Pagado", en verde. Si se cobró de más, "$ 5.000 a favor".
- **El porcentaje** dice 100 solo si no falta nada (debiendo un peso dice 99) y, con algo cobrado, nunca dice 0.
- **Lo que sobra en una moneda sin cotización** para pasarlo a la otra no descuenta, igual que en la cuenta de siempre: lo dicen "Saldo" y el renglón del cobro ("sin cotización").
- **Los dólares van al centavo.** Cobrado justo ese monto en dólares puede quedar una diferencia de unos pesos, como con cualquier cobro que entra en la otra moneda. Si lo que falta es menos de un centavo de dólar, la otra moneda no se escribe ("Falta $ 6").
- **No se suma un renglón:** la barra ocupa el lugar de la raya de arriba de la lista. "Plata" crece 9 px en computadora y en tablet. En el celular lo dicho en la otra moneda baja debajo de su monto, y crece 29.
- **"Falta" termina en la columna de los montos,** donde terminan los montos de cada cobro. La pista de la barra va en el color de las rayas de la lista.
- **Mientras se le pide al servidor el dólar del día de la seña** (pasa la primera vez que se abre un contrato con una seña vieja en pesos), el lugar de la otra moneda queda guardado sin verse: cuando llega, en el celular la lista no se mueve.
- **Un contrato sin total** queda con el título de siempre, sin barra. En un contrato nuevo no hay lista de cobros, y tampoco barra.
- **La barra de cada renglón de la planilla** junta dólares y pesos con el dólar del contrato, como la de la ventana (antes, con el de hoy). En un contrato con una sola moneda no cambia nada.
- **De paso, en el celular: ningún monto del detalle de un cobro se parte** entre el signo y el número. Se vio al mirar las capturas de la barra: "Efectivo · dólar a $" quedaba arriba y "1.579" abajo, contra la regla de que un monto es una pieza. Ahora el monto baja entero al renglón siguiente (`piezas()`; también en la nota del cobro). No cambia ninguna letra de lo que se lee, ni nada en computadora ni en tablet, donde el detalle va en un solo renglón. Si el monto no entra ni solo en su caja (un celular de 320 px), se parte como antes.
- **Lo que no cambió:** "Total", "Cobrado" y "Saldo", arriba de la ventana; la cuenta (`repartir()`); el servidor.
- **Dónde vive:** `cobCuenta()` (la cuenta) y `cobTitulo()` (lo que se dibuja), en `relacion-contrato.php`; el porcentaje sale de `fraccion()`, la misma función de la barra de la planilla.

Decision log, con lo que eligió quien lo hizo y cómo se leyó el ejemplo del dueño: `01-strategy/decision-log/2026-12-11-lo-cobrado-y-lo-que-falta.md`.

## "Plata": la caja de cobros, con el diseño del dueño (11/12/2026)

> **El 12/12/2026 el resumen de arriba de la caja pasó a tres celdas: Total, Cobrado y Falta** (sección siguiente). Lo que esta sección dice del resumen (las dos columnas espejadas, el porcentaje en grande, "Sin nada pendiente", qué dice "Cobrado" con todo cobrado y cómo se acomoda en el celular) ya no vale. Todo lo demás sí: la barra, los cobros, el recuadro para registrar y las medidas de la ventana.

El dueño, al ver publicada la barra en el título de "Cobros": "La estética no está mal, pero barra y registros de seña/pago están amuñuñados." Pidió propuestas en páginas de prueba, apartó finalistas y al final trajo un archivo propio, con dos capturas: "Creo que esto es lo que quiero. Pulir micro micro detalles. Pero es esto." Y: "Procesarlo y adaptarlo."

**La secuencia no cambió** ("como está actualmente me parece legible y espectacular; lo que hay que trabajar son las visualidades"): los dos totales, los cobros y el recuadro para registrar. Tampoco cambió ninguna cuenta, ni lo que hace cada botón, ni el servidor.

**Más tarde ese día, al verla publicada, pidió otra pasada:** "Puede ser que esa sección de pago quedó 0 cohesiva con el resto de la ficha: tamaños que no son proporcionales, letra y demás. Perdió elegancia, microdetallismo, simetría perfecta, espacios y respiros al pelo." Y aclaró: "Si bien la estructura me encantó, la gigantetud, no solo la gigantetud, sino la desproporción con el resto de la ficha fue lo que me pareció grotesco, perdiendo la elegancia, esa compactación simétrica, estética, extremadamente ordenada." **La forma quedó como la dibujó; las medidas pasaron a ser las de la ventana.** Su archivo traía una escala propia, más grande (cajas con 20 px de aire y esquina de 12, números de 22, renglones de 60, botones de 36 y de 44), y la primera adaptación la había dejado así adentro de una ventana que mide otra cosa. Lo que sigue describe cómo quedó después de esa pasada. **El dueño la confirmó al verla publicada: "el diseño quedó como lo pedí".**

**La caja de cobros**

- **Arriba, el resumen, en dos columnas espejadas.** A la izquierda, "Cobrado": el porcentaje en grande y, debajo, la plata. A la derecha, "Falta": lo que falta en grande y, debajo, lo mismo en la otra moneda, al dólar del contrato ("= USD 1.576,92"). Una escribe desde la izquierda y la otra termina en el borde derecho, donde terminan los botones de la lista.
- **La barra va debajo del resumen, de borde a borde:** es la raya que lo separa de la lista. Mide 4 px, lo que la barra de cada renglón de la planilla. Sigue siendo una sola barra para todo el contrato.
- **Un renglón por cobro, con cinco columnas que miden lo mismo en todos:** qué es ("Seña", "Pago"), el día, el detalle (cómo se pagó, la cotización, la nota), el monto y el botón.
- **La seña lleva un lápiz y cada pago una cruz.** Son dos botones iguales, de 30 px (32 en la tablet y en el celular). El lápiz abre el recuadro con la seña registrada (lo que antes hacía "Editar"); la cruz borra el pago. *Desde el 14/12/2026 el pago lleva también un lápiz, en el lugar de la cruz, y se borra desde adentro: ver "Un pago registrado se corrige".*
- **"Falta cómo se pagó"** va en una pastilla ámbar, al principio del detalle de la seña.
- **Con todo pagado,** la derecha dice "Saldo" y "Pagado", en verde, y debajo "Sin nada pendiente" (o "$ 8.575 a favor"). La barra, entera.

**Qué dice "Cobrado" en plata** (lo demás del resumen es lo que decía el título: ver la sección anterior)

- **Con un solo total,** lo que ya está cubierto, en la moneda del contrato. Un contrato en dólares con la seña en pesos dice "USD 750".
- **Con dólares y pesos,** todo junto en pesos, al dólar del contrato: "Cobrado 56 % · $ 3.084.000" y "Falta $ 2.460.000 = USD 1.576,92". Así lo dibujó el dueño.
- **Con dólares y pesos y sin dólar del contrato,** no se convierte nada: lo cubierto de cada total, uno más el otro ("USD 1.500 + $ 400.000").
- **Con todo cobrado en un contrato con dólares y pesos,** los dos totales como son ("USD 2.400 + $ 1.800.000"). El total pesificado no se muestra (regla del 9/12/2026).
- **Sin total** no hay porcentaje ni barra: "Cobrado" dice lo que entró y la derecha, "Saldo · Sin total". En lugar de la barra queda una raya.

**El recuadro para registrar**

- **El título, los tres campos (Monto, Cómo, Fecha) y un pie:** la aclaración a la izquierda y el botón a la derecha. Los tres campos miden lo mismo.
- **"Nuevo pago", cuando el pago va al dólar del contrato, lo dice en el pie:** "Dólar del contrato: $ 1.600, el de la seña. USD 100 = $ 160.000." El renglón que antes lo decía arriba del botón ya no se muestra. Sin dólar del contrato sigue apareciendo el campo de la cotización.
- **El pie de la seña, como el pie de la ventana:** "Quitar la seña" a la izquierda; "Cancelar" y "Guardar seña" a la derecha.
- **Donde la ventana decía 'tocá "Editar"', dice "el lápiz de la seña".**

**En el celular**

- **Los dos totales van lado a lado.**
- **Cada cobro va en dos renglones:** arriba, qué es, el día y el monto; abajo, el detalle, a todo el ancho. El botón, a la derecha, a la altura de los dos.
- **Los días arrancan todos en la misma línea.** Si en algún cobro el día no entra al lado de "Seña" o "Pago" (un celular de 320 px, o uno de 360 con un cobro de diez millones), baja debajo en todos: los renglones quedan iguales (`pagAjustar()`).
- **Los números del resumen miden 15,5 px,** como los de la franja de arriba de la ventana en el celular.
- **Si "Cobrado" y "Falta" no entran lado a lado,** tres pasos, y se queda con el primero que alcanza: los dos números grandes se achican juntos (hasta 3 px menos); cada monto va en su renglón; "Falta" baja debajo de "Cobrado" (`cobAjustar()`).
- **Los tres campos del recuadro van uno debajo del otro,** como siempre en el celular.
- **Los botones del recuadro van a la derecha y miden lo que su texto,** como "Cancelar" y "Guardar" en el pie de la ventana. En la primera adaptación iban a todo el ancho, y el botón negro era lo más grande de la pantalla.
- **El lápiz y la cruz miden 32 px y se tocan en 44.**

**Las medidas** (son las de la ventana; se midieron de la letra, no del renglón)

- **Las dos cajas de "Plata" son cajas de la ventana, como las demás:** borde de 1 px, esquina de 6 y 12 px de aire. Todo lo que tienen adentro empieza a escribir a 13 px de su borde (1 + 12), que es la línea en la que escriben los campos, y termina a 13 px del otro. Entre los totales y la primera, y entre una y otra, 14 px; de la segunda al título "Obra", 30. Hasta esa pasada llevaban esquina de 10, 20 px de aire y 24 entre una y otra, y el texto quedaba fuera de esa línea.
- **El resumen se escribe como la franja de arriba de la ventana** ("Total", "Cobrado", "Saldo"): los rótulos, en la misma letra (10 px, en mayúsculas); los números, en la misma (la de los títulos, de 18 px; en el celular, 15,5); el mismo aire arriba y abajo. Lo que va debajo de cada número, en 12,5.
- **Un cobro mide 44 px en la computadora, 46 en la tablet y 62 en el celular** (ahí son dos renglones), lleve o no la pastilla. Toda la letra del renglón mide 14 px, menos "Seña" y "Pago", que van en 10, como los demás rótulos; y todo apoya en la misma línea. Si el detalle pide dos renglones (una nota larga, o la pastilla más una conversión), el día, el monto y el botón se quedan en el primero.
- **El primer cobro y el último llevan 7 px más afuera, en la computadora y en la tablet (12/12/2026).** El dueño, con la captura de un contrato pagado: "¿No le darías al primer registro seña un respiro de espacio contra la barra de arriba? Son esos microdetalles de amuñuñamiento que no me gustan." El lápiz se sale 5 px del renglón y quedaba a 7 px de la barra (y, en el último, a 7 del borde). La primera vuelta lo llevó a 12 (el aire de las cajas) y pidió "un pelito más de respiro": queda a 14 de la barra y a 14 del borde, lo que hay en la ventana de un campo al siguiente; la mayúscula de "Seña", a 23 de la barra (24 en la tablet). El renglón sigue midiendo 44; entre un cobro y otro no cambió nada, y sin cobros tampoco. En el celular el lápiz ya quedaba a 15 px o más y no lleva nada. Cuánto y dónde más lo eligió quien lo hizo: está en el decision log.
- **El lápiz y la cruz:** 30 px, con la esquina de los campos; en la tablet y en el celular, 32, y se tocan en 44.
- **Los campos del recuadro son los de toda la ventana** (45 px; 46 en tablet y celular), con 16 px entre uno y otro.
- **Los botones del recuadro** ("Agregar pago", "Registrar seña", "Guardar seña", "Cancelar") **miden lo que el otro botón que va adentro de una caja de la ventana, "Subir PDF o Excel":** 33 px, con letra de 12,5. Quedan un escalón debajo de "Guardar", que guarda el contrato entero (38 px). En la tablet y en el celular miden 44, para el dedo, como los del pie.
- **La cotización va a plomo con los campos:** la del pago mide una columna, la de "Monto"; la de la seña llega hasta el borde derecho, donde termina "Fecha". En el celular las dos ocupan todo el ancho.
- **Del título del recuadro a los campos hay 10 px; de los campos al pie, 12; del pie al borde, 12.**
- **Todas las alturas son números enteros de píxeles,** para que ninguna raya quede borrosa en una pantalla común.
- **Lo que separa** (no cambió): entre un cobro y otro, una raya de 1,71 a 1 en claro y 1,88 en oscuro (la de las listas). El borde de las cajas, 1,34 y 1,26, que es el borde de todos los campos.
- **Todo el texto llega a 4,5 a 1,** en claro y en oscuro; el lápiz y la cruz, a 3 a 1 o más.
- **Cuánto mide "Plata".** Con la seña y dos pagos: en la computadora, 570 px; en la tablet, 589; en el celular, 786. Con solo la seña: 480, 495 y 660. La ventana entera, con la seña y dos pagos, mide 2.154 px en la computadora. Son 14 px más que después de la pasada de la escala (556 y 575; 466 y 481; la ventana, 2.140), por el respiro del primer cobro (12/12/2026), que en el celular no va; sin cobros no cambió. Con la escala del archivo medía 681, 683 y 838 (con solo la seña, 559, 561 y 704) y la ventana 2.265; antes del diseño, 524, 572 y 871 (426, 446 y 716). Lo que queda de más contra la de antes del diseño es el resumen, que antes era un título de un renglón.

**Lo que no cambió por una letra:** lo que dice cada cobro (qué es, el día, el detalle y el monto). Se comparó contra la página publicada, con diecinueve casos en siete anchos. De paso, en el celular ya no se parte ningún monto del detalle, ni en uno de 320 px: el detalle tiene ahora todo el ancho. **En la pasada de la escala no cambió ningún texto ni ninguna etiqueta:** lo que arma la ventana se comparó entero contra la página publicada, en dieciocho estados y cuatro anchos, y es idéntico.

**Dónde vive.** Todo en `relacion-contrato.php`: los estilos, en el bloque "PLATA: la caja de cobros y el recuadro para registrar"; la cuenta, en `cobCuenta()`; lo que se dibuja, en `cobResumen()` y `pintarPagos()`; lo que se acomoda cuando algo no entra, en `cobAjustar()` y `pagAjustar()`.

**No se pudo probar en Safari ni en Firefox** (acá solo hay Chromium).

**Antes de sumar o cambiar algo en "Plata", medirlo contra lo que la ventana ya tiene:** una caja, contra las otras cajas; un número, contra los de la franja de arriba; un botón, contra "Subir PDF o Excel" y contra "Guardar". El 11/12/2026 se entregó con medidas que eran coherentes entre sí y no con el resto de la ventana, y el dueño lo vio al abrirla.

Decision log, con las veinticinco cosas que se adaptaron del archivo del dueño, las diecinueve de la pasada de la escala, las seis del respiro contra la barra (12/12/2026) y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-11-plata-con-el-diseno-del-dueno.md`.

## El resumen de los cobros, en tres celdas: Total, Cobrado y Falta (12/12/2026)

El dueño, con una captura del resumen de dos columnas ("Cobrado" con el porcentaje en grande, y "Falta"): "No está nada mal, pero como que para el ojo le cuesta posicionarse. Si hacemos un Total, Cobrado, Falta, sería lo más conveniente visualmente, manteniendo elegancia, simetría, diseño, estructura, microdetalles, respiraciones justas." Vio seis versiones en una página de prueba y eligió la tercera: "3 · Tres celdas: fue el que me cautivó." Al rato: "En total poner pesificado total igual que falta." Y: "Recuerda: cuidar la elegancia. Cuidado con lo grotesco, desproporcionado."

**En la computadora y en la tablet: tres celdas iguales,** con una raya entre una y otra, como la franja de arriba de la ventana ("Total", "Cobrado", "Saldo"). Cada celda tiene su rótulo, el número grande y, debajo, un renglón chico.

- **"Total":** el total del contrato y, debajo, lo mismo en la otra moneda, al dólar del contrato. Un contrato en dólares: "USD 1.480" y "= $ 2.368.000". Uno en pesos: "$ 2.150.000" y "= USD 1.391,59".
- **Con dólares y pesos, el total va todo en pesos y, debajo, en dólares: es el total pesificado** ("$ 5.544.000" y "= USD 3.553,85"), con el dólar del contrato. Ver "La pesificación del total".
- **"Cobrado":** la plata, en grande, y el porcentaje debajo. Hasta ese día era al revés. Con todo cobrado en un contrato con dólares y pesos, también todo en pesos, como el total.
- **"Falta":** lo que falta y, debajo, lo mismo en la otra moneda. No cambió.
- **El total es siempre lo cobrado más lo que falta:** los tres salen de la misma cuenta, con el mismo dólar. **Desde el 14/12/2026, "Cobrado" es además exactamente lo que entró**, pasado a pesos al dólar del contrato: hasta ese día se corría unos pesos cuando algo pasaba de una moneda a la otra. Ver "Tres arreglos del barrido".
- **Con todo pagado:** "Saldo · Pagado" en verde y, debajo, nada, o lo que quedó a favor ("$ 125.000 a favor"). "Sin nada pendiente" ya no va: lo dicen el total y lo cobrado, que son iguales. La barra, entera.
- **Sin dólar del contrato** (sin seña, o de su día no hay dato) no se convierte nada: el total va como es, o los dos ("USD 2.400 + $ 1.800.000"), sin renglón chico, igual que "Falta". No se usa el dólar de hoy para decir un monto.
- **Sin total,** como la franja de arriba: "Total —", lo que entró, y "Saldo · Sin total". En lugar de la barra, una raya.
- **Mientras se le pide al servidor el dólar del día de la seña,** el renglón chico del total (y, con dólares y pesos, el total y lo cobrado enteros) espera sin verse, como ya esperaba lo de "Falta": cuando llega, no se mueve nada.

**En el celular, tres renglones,** uno debajo del otro: el rótulo a la izquierda; el monto en una columna, y los tres terminan en la misma línea; lo de la otra moneda (o el porcentaje), contra el borde derecho. Sin raya entre uno y otro, a 6 px. Con el renglón chico del total, las tres celdas no entran lado a lado en un celular con la letra de la ventana: los números tendrían que bajar a 12,5 px, o cada celda iría debajo de la otra y el resumen mediría 242 px. En renglones entra con la letra de siempre (15,5 y 12,5) y mide 93 px, en celulares de 390 y de 360. Lo eligió quien lo hizo, leyendo "cuidado con lo grotesco, desproporcionado": se le muestra al dueño en la entrega.

**Cuando no entra** (montos de decenas de millones, o dólares más pesos sin dólar del contrato), se queda con el primer paso que alcanza:

- En la computadora y en la tablet: los números grandes se achican juntos, hasta 3 px, y el renglón chico la mitad; cada monto va en su renglón; los tres renglones del celular; y, si ni así, una celda debajo de la otra.
- En el celular: los renglones se achican igual; cada monto en su renglón; y, si ni así, uno debajo del otro.

Así se ven los casos de prueba: en la computadora y en la tablet, las tres celdas a la medida de siempre (86 px), salvo dólares y pesos sin dólar del contrato, que pone cada monto en su renglón (110 px) en la computadora y en la tablet acostada, y se achica 3 px en la tablet parada; y un contrato sin total con cobros en las dos monedas, que se achica 1 px. En el celular de 390, todo a la medida de siempre salvo dólares y pesos sin dólar del contrato; en el de 360, la mayoría se achica entre medio y 3 px.

**Las medidas** son las del resumen de dos columnas, que eran las de la franja de arriba: los rótulos en 10 px, en mayúsculas; los números en la letra de los títulos, de 18 px (15,5 en el celular); el renglón chico en 12,5. Cada celda lleva 12 px de aire a los costados, 11 arriba y 12 abajo (10 y 11 en el celular). La raya entre celdas es la de las listas: 1,71 a 1 en claro y 1,88 en oscuro, como la que separa un cobro de otro. **"Plata" mide lo mismo que antes en la computadora y en la tablet** (570 y 589 px con la seña y dos pagos); **en el celular, 13 px más** (799 en lugar de 786).

**Lo que no cambió:** la barra, los cobros, el recuadro para registrar, "Total", "Cobrado" y "Saldo" de arriba de la ventana, la cuenta (`repartir()`) y el servidor. La ventana entera, sin el resumen, se comparó contra la página publicada, en dieciocho estados y cuatro anchos: es idéntica.

**Dónde vive:** en `relacion-contrato.php`, los estilos en el bloque "EL RESUMEN, EN TRES CELDAS"; la cuenta en `cobCuenta()` (el total, en `tot` y `totEq`); lo que se dibuja, en `cobResumen()`; lo que se acomoda, en `cobAjustar()`.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-12-total-cobrado-y-falta-en-tres-celdas.md`.

## Cuatro arreglos del check de la ficha (12/12/2026)

El dueño pidió "un check de la lógica de la ficha, integral y completo". De los siete hallazgos aprobó cuatro, "1, 5, 6, 7", y pidió: "tiene que ser fixes limpios, que no rompan nada". Los otros tres siguen como estaban, esperando su respuesta:

- el resto de unos pesos que deja cobrar en dólares lo que falta;
- la seña en dólares que llega a la ficha sin su cotización;
- la cruz del pago, que borra sin preguntar (resuelto el 14/12/2026: el pago se borra desde su lápiz, con "Quitar el pago", que pide confirmar; ver "Un pago registrado se corrige").

**1. Guardar una ventana abierta desde antes ya no borra lo que cambió en otra pantalla.** Antes, "Guardar" escribía todo lo que tenía la ventana. Si mientras estaba abierta había llegado una seña del tablero, el contrato quedaba sin seña. Lo mismo pasaba con el renglón "Tablero: ..." de la nota y con el N° cambiado en "Editar obra", y no volvían solos.

Ahora la ventana manda también con qué seña, nota y N° se abrió (`base`), y el servidor compara:

- **La seña:** si la guardada ya no es la de la ventana, queda la guardada. La fecha del contrato pasa a ser la de esa seña.
- **La nota:** si la guardada cambió y en la ventana no se tocó, queda la guardada, tal cual. Si en la ventana se escribió, queda la de la ventana, sin los renglones que afuera se sacaron y con los que afuera se agregaron, al final.
- **El N°:** si cambió afuera y en la ventana no se tocó, queda el de afuera. Si en la ventana se escribió otro, gana el escrito.
- **El aviso:** dice qué pasó, por ejemplo "Mientras la ventana estaba abierta, la seña cambió en otra pantalla: quedó lo de allá." Si en la nota se juntó lo de allá con lo escrito en la ventana, lo dice: "quedó con lo de allá y lo escrito acá" (el servidor devuelve `nota_unida`).
- **Desenlazar** con la página abierta desde antes también manda la base, así que no borra la seña que llegó después.

La seña que conoce la ventana se pone al día cuando la ventana la registra, la corrige o la quita. La nota y el N° no se ponen al día, porque son lo que la ventana tiene escrito. Sin base (otra pantalla o una pestaña vieja), el guardado es como antes.

**5. Una seña o un pago de un día que todavía no llegó no se cargan.** Antes se aceptaban, y la seña se llevaba el contrato a ese mes: con un año de más al tipear, el contrato pasaba a diciembre de 2027.

Ahora lo rechaza el servidor, al registrar la seña, al agregar un pago y al crear un contrato con seña. El mensaje es "La fecha de la seña es de un día que todavía no llegó. Corregila.", y lo mismo para el pago.

Al guardar un contrato que ya existe, la fecha se revisa solo si la seña cambió de día. Así, una seña que ya quedó guardada con un día futuro no traba el guardado; se corrige abriéndola.

La ventana no mira la fecha por su cuenta: el aviso es el del servidor, en el mismo lugar. El "hoy" de la página se renueva solo al cargar la lista, y un tope con ese "hoy" frenaba un pago de hoy en una página abierta desde el día anterior. La fecha del contrato sin seña no cambió: se pone a mano, sin tope.

**6. La cotización puesta a mano en una seña en pesos no se pierde.** Una seña en pesos más grande que el total en pesos lleva su cotización. Antes, si después de la medición subía el total en pesos y se guardaba, la cotización se borraba, y con ella el dólar del contrato.

Ahora, en un contrato que ya existe, la cotización escrita a mano de la seña (la que la ventana muestra como "Manual") viaja siempre con "Guardar". La cuenta no cambia: si nada pasa del total de su moneda, la cotización no se usa.

La que la ventana tomó sola ("Dólar del día") no cambió: se sigue yendo cuando la cuenta deja de necesitarla, como desde el 8/12/2026. Es el oficial de su día, que el sistema tiene anotado, así que el dólar del contrato sigue siendo el mismo. **Desde el 14/12/2026 se queda también la de "Dólar del día" una vez guardada:** una seña en pesos lleva su dólar aunque la cuenta no lo necesite. Ver "La seña en pesos también lleva su dólar".

**7. Un contrato borrado va siempre a la papelera.** El servidor aceptaba "definitivo", que borraba de verdad sin pasar por la papelera. Ninguna pantalla lo mandaba, pero quien edita contratos podía pedirlo. Ya no existe. Solo los renglones de prueba se borran de verdad, como antes.

**Dónde vive:**

- En `contratos.php`:
  - el guardado (`editar`), con `bs_contrato_sena_igual()` y `bs_contrato_nota_unir()`;
  - los controles de fecha, antes de tomar el candado;
  - la forma de la nota y del N°, en `bs_contrato_nota_normal()` y `bs_contrato_nro_forma()`. Las usa el guardado de siempre y dan lo mismo que antes.
- En `relacion-contrato.php`:
  - `baseDe()` y `F.base`, que van en `guardar()` y en `desenlazar()`;
  - el aviso de `nota_unida` y de "conservo", al final de `guardar()`;
  - la cotización, en `datosForm()`.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-12-cuatro-arreglos-del-check-de-la-ficha.md`.

## La seña en pesos también lleva su dólar (14/12/2026)

Dueño: "En la página Relación-Contrato, si la seña fue en pesos debo poder poner también el dólar del día o manual. Pues el día de la seña es el día del cambio dólar del contrato."

**Qué había.** Con la seña en dólares, el recuadro de la seña mostraba siempre "Dólar del día" y "Manual" (desde el 8/12/2026). Con la seña en pesos, solo cuando la cuenta necesitaba la cotización: el contrato está en dólares, o la seña pasa del total en pesos y el contrato tiene también dólares. El servidor ya la aceptaba y ya era lo primero que miraba para el dólar del contrato (`bs_contrato_dolar()`). Lo que faltaba era la pantalla: no la mostraba y, al guardar el contrato, la dejaba afuera.

**Cómo quedó:**

- **Con la seña en pesos, el recuadro muestra los dos botones y el campo**, como con la seña en dólares: "Dólar del día · 1.538" (el oficial venta del día de la seña) y "Manual".
- **Viene elegido "Dólar del día"** en los mismos casos que en dólares: al cargar o cambiar la seña en esa ventana, cuando la seña es de hoy y cuando la cuenta la necesita. A una seña de otro día que no tiene cotización ni la necesita no se le pone nada sola: el campo queda vacío y sin elegir.
- **Debajo dice para qué es.** Sin número: "· opcional: es el dólar del contrato". Con número, la seña pasada a dólares, para ver de un vistazo si está bien escrito: "· $ 300.000 = USD 195,06. Es el dólar del contrato".
- **Para no anotarla:** "Manual" y borrar el número. La seña se registra sin cotización.
- **Es el dólar del contrato.** Con ella van los pagos que se convierten (los que llevan `cot_contrato` la siguen si se corrige); "Nuevo pago" la dice ("Dólar del contrato · el de la seña") y el resumen de los cobros la usa para el total pesificado y para lo que falta en la otra moneda.
- **No cambia ninguna cuenta.** Si la seña no cruza de moneda ni pasa del total en pesos, la cotización no convierte nada (`repartir()` y `bs_contrato_falta()`).
- **"Guardar" ya no la deja afuera.** Se quedan las dos: la de "Dólar del día" y la escrita a mano. Hasta ese día, en pesos, la escrita a mano se quedaba (12/12/2026) y la de "Dólar del día" se iba cuando la cuenta no la necesitaba. Lo único que se sigue yendo es la que la ventana tomó sola porque la cuenta la necesitaba y todavía no se guardó, si en la misma ventana deja de hacer falta.
- **El renglón de la seña lo dice:** "· dólar a $ 1.538", como ya lo decía el renglón de la planilla.
- **Ningún contrato ya cargado cambia solo.** Una seña en pesos sin cotización sigue sin cotización aunque se abra el contrato y se guarde, o se abra el lápiz y se cancele. Su dólar del contrato es el de siempre: el que el servidor anotó el día de la seña, o el oficial de ese día. Para ponérselo: el lápiz de la seña, "Dólar del día" o "Manual", y "Guardar seña".
- **El tablero no cambió:** la seña en pesos que se tilda allá no pide dólar. Si el contrato ya tiene su cotización y llega del tablero otro monto en pesos, la cotización se queda (ya era así).
- **Un caso raro, sin resolver:** si en el tablero se destilda la seña y se vuelve a tildar otro día, el contrato toma el día nuevo y se queda con el dólar que tenía anotado. La ventana lo muestra como "Manual", con el del día nuevo al lado ("Dólar del día · 1.566"), y se cambia con un toque. Ya pasaba con las señas en pesos que tenían cotización; ahora van a ser más. No se tocó el servidor porque no se sabe qué fue: si fue una seña nueva, va el dólar del día nuevo, y si fue una corrección, el anotado. Está en el decision log, en "Known unknowns".
- **Control y el cierre impreso no cambiaron su código.** Un cobro con cotización ya decía "dólar a 1.538" en los ingresos del mes (y en la columna NOTA del Exportar) y "(cotiz. 1538)" en la hoja del cierre; ahora lo dicen también las señas en pesos que la tengan. El tilde "Anotado" no se cae: la cotización no es parte de lo que se compara.

**Dónde vive:** en `relacion-contrato.php`: `pintarPagos()` (el recuadro, en el punto 2, y la cuenta, en el punto 3), `registrarSena()` y `datosForm()`. El servidor no cambió.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-14-la-sena-en-pesos-lleva-su-dolar.md`.

## "Dólar del día" cuando el servidor no consigue ese día (14/12/2026)

Dueño, sobre una seña en pesos: "no me deja poner cambio del día. Pero hay otros que sí me deja. Hay que chequear eso."

**Qué pasaba.** "Dólar del día" se apaga cuando el sistema no tiene el oficial del día de la seña (ver "El dólar del contrato es el de la seña"). El servidor lo tiene si lo vio ese día (`bs-data/dolar/dias.json`, que se llena desde el 10/12/2026) o si lo consigue del historial público del oficial (argentinadatos.com). Una seña de antes del 10/12, o de un día en que nadie abrió el sistema, depende del historial. Si el hosting no le llega (no sale, lo frenan o tarda más de 8 segundos), el botón queda apagado. En una seña en pesos, donde la cotización es optativa, la ventana no decía por qué. En el banco de pruebas se reprodujo tal cual. En producción no se puede ver, así que la causa es la más probable, no una certeza: el 10/12 quedó anotado como pregunta abierta qué hace Hostinger si no puede salir a ese historial.

**Cómo quedó:**

- **Si el servidor no tiene ese día, lo pide el navegador** al mismo historial público. Es un pedido con la fecha sola: sin datos del cliente, sin cookies y sin decir de qué página viene. Se acepta solo si es el oficial de esa fecha y un número razonable, con los mismos controles que el servidor (`dolarDe(fecha, true)` en `relacion-contrato.php`).
- **Lo visto manda:** el navegador pregunta solo si el servidor no lo tiene.
- **Solo para dos cosas:** el "Dólar del día" de la seña y la cotización que se propone para un pago sin seña. Las dos quedan guardadas con su número, que es lo que pasa a valer.
- **El dólar del contrato sigue siendo el que sabe el servidor** (`dc`). Así la ventana y el servidor no dicen dos cosas distintas.
- **Si tampoco el navegador lo consigue, no se inventa:** el botón queda apagado y arriba, junto a "Cotización del dólar para la seña", dice por qué: "· del dom 29/11 no hay dato del oficial: escribilo a mano". Mientras se busca dice "· buscando el oficial del vie 27/11…". Hasta ese día, en una seña en pesos el botón se apagaba sin decir nada.
- **El dueño lo confirmó al leerlo** (14/12/2026): "claro, estamos de acuerdo que si no el fallback es ponerlo manual, ¿no?". Queda así: lo busca el navegador y, si nadie lo tiene, se escribe con "Manual".
- **El servidor no cambió:** no anota lo que trae el navegador. Una seña guardada así queda con su número y "Dólar del día" (`cot_auto`), sin `cot_dia`, porque el servidor no puede dar fe del día. Al volver a abrirla se reconoce igual, comparándola con el oficial de ese día.

**Para comprobarlo en producción,** después de subirlo: abrir la seña que no dejaba. Si "Dólar del día" ahora se prende, era el hosting que no llegaba al historial. Si dice "no hay dato del oficial", no lo consiguió nadie, y va a mano.

**Dónde vive:** `dolarDe()`, `dolarPedido()` y `sinDolar()` en `relacion-contrato.php`.

Decision log: `01-strategy/decision-log/2026-12-14-el-dolar-del-dia-sin-dato-y-el-pago-que-se-corrige.md`.

## Un pago registrado se corrige (14/12/2026)

Dueño: "no me deja editar los pagos agregados post seña". Hasta ese día un pago ya registrado no se corregía: se borraba con la cruz de su renglón (sin preguntar) y se cargaba de nuevo.

**Cómo quedó:**

- **Cada pago lleva el lápiz, como la seña, en el lugar donde iba la cruz.** Mide lo mismo (30 px; 32 en la tablet y en el celular, que se tocan en 44) y se llama "Editar este pago".
- **El lápiz abre el mismo recuadro de "Nuevo pago" con los datos del pago:** el título dice "Editar el pago" y se cambian el monto, el cómo y la fecha. El renglón que se está corrigiendo no lleva el lápiz, como la seña mientras se corrige.
- **Abajo, como en la seña:**
  - "Guardar pago" lo guarda en el momento;
  - "Cancelar" lo deja como estaba y el recuadro vuelve a "Nuevo pago";
  - "Quitar el pago" pide confirmar en el mismo lugar ("Sí, quitar el pago" / "No, dejarlo").
- **Borrar un pago ahora pide confirmar.** Era uno de los tres hallazgos del check del 12/12 que esperaban al dueño ("la cruz del pago, que borra sin preguntar").
- **El pago queda en su lugar y con su id.** Control lo sigue como el mismo cobro: si estaba "Anotado" y cambió, el tilde se cae y dice cómo era, como con cualquier cobro.
- **Lo que el recuadro no muestra no se toca:** la nota de un pago (la traen los importados) y un "cómo" que no está entre los cuatro (por ejemplo, un pago sin anotar, que aparece como "Sin anotar").
- **Guardar sin cambiar nada no escribe nada.**
- **Un pago sin fecha (de la planilla vieja) se abre sin fecha:** no se le propone la de hoy. Se le pone desde ahí; un cambio sin fecha no se guarda ("Poné la fecha del pago."). Control, en "cobros sin fecha", ahora dice "Para ponerle la fecha, en su contrato se toca el lápiz de ese cobro." (antes: "se borra ese pago y se carga de nuevo").
- **"Guardar" del contrato avisa** si quedó un pago a medio corregir: 'Estás cambiando un pago: tocá "Guardar pago", o "Cancelar" para dejarlo como estaba.'
- **Si el pago cambió en otra pantalla mientras se corregía, no se pisa.** La ventana manda con qué datos lo abrió (`antes`). Si ya no son esos, el servidor contesta que cambió y pide volver a abrir. Si lo borraron, dice que ya no está.

**El dólar del pago no cambia por corregirlo.** La cuenta es la del pago: se hace con lo que faltaba antes de él (la seña y los pagos cargados antes), no con lo que falta hoy. Mientras siga en su moneda:

- **va al mismo total que iba;**
- **si tenía su propia cotización** (los cargados antes del 10/12/2026, cuando cada pago llevaba la suya), **sigue con esa.** Se dice al pie ("Dólar de este pago: $ 1.400, el que se anotó al cargarlo") y no se escribe. Pasarlo al dólar del contrato cambiaría el saldo sin que nadie lo pidiera. Si el contrato no tiene dólar, aparece el campo con su cotización, y se puede cambiar;
- **si no se convierte y tenía un dólar anotado, queda.**

**Los que van al dólar del contrato** (`cot_contrato`) lo siguen tomando. **Uno que cambia de moneda** es como uno nuevo.

**El pago que dice "sin cotización"** (pasa de lo que faltaba en su moneda y no tiene cotización) **se arregla con el lápiz:** se abre y se guarda, y toma el dólar del contrato. La pista de abajo ya no dice "borralo y cargalo de nuevo", sino "tocá su lápiz y guardalo".

**Dónde vive:**

- **El servidor:** `contratos.php`, acción `editar_pago`. Tiene las mismas validaciones que `pago` y el permiso `contratos_editar` (Administrador y Operador). El registro dice "Corrigió un pago" (`registro.php`), sin montos.
- **La ventana:** `abrirPago()`, `pagoLimpiar()`, `cerrarPago()`, `pagoEscrito()` y el punto 4 de `pintarPagos()`, en `relacion-contrato.php`.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-14-el-dolar-del-dia-sin-dato-y-el-pago-que-se-corrige.md`.

## Tres arreglos del barrido (14/12/2026)

El dueño pidió "busca errores superficiales". Se recorrieron todas las pantallas del sistema, y de la lista eligió tres: "1, 2, 4 entonces". Dos son de esta pantalla; el tercero es de Control (`reportes.md`, "Recordatorios").

**1. "Cobrado" y "Falta" del resumen de los cobros ya no se corren unos pesos.** Pasaba cuando hay pesos que van al total en dólares, o dólares que hay que decir en pesos. El resumen redondeaba al centavo los dólares que faltan y después los multiplicaba por el dólar del contrato, así que el redondeo se multiplicaba: medio centavo de dólar a $ 1.537 son casi $ 8. "Cobrado" decía unos pesos de más, con centavos, y "Falta" lo mismo de menos, mientras la planilla decía bien lo que entró.

Un ejemplo inventado: USD 1.800 + $ 250.000, con la seña de $ 100.000 al dólar 1.537 y un pago de $ 1.111.111.

- Antes: "Cobrado $ 1.211.116,84" y "Falta USD 1.174,68 = $ 1.805.483,16".
- Ahora: "Cobrado $ 1.211.111", que es lo que entró, y "Falta USD 1.174,68 = $ 1.805.489".
- El total sigue siendo $ 3.016.600, y Total = Cobrado + Falta.

Para pasar lo que falta a la otra moneda, el resumen usa ahora lo que falta sin redondear (`rep.falta`), y redondea solo lo que muestra. **Lo que se dice en dólares sigue al centavo**, así que "USD 1.174,68 = $ 1.805.489" no es exactamente esa multiplicación: el número en pesos es el que cierra con el total y con lo que entró. **No cambió nada más:** si se debe o no, el porcentaje, la barra y lo que queda a favor se siguen calculando con lo redondeado, como la franja de arriba, la planilla y el servidor. Tampoco cambiaron la cuenta (`repartir()`) ni ningún saldo. En las pruebas, el resumen cambió como mucho $ 8,22.

**2. Sin el "1.575" gris.** El campo de la cotización de la seña y el de "Nuevo pago" mostraban, vacíos, un "1.575" gris de ejemplo. Se leía como una cotización guardada, y 1.575 fue el oficial de mediados de noviembre. Ahora, vacíos, no muestran nada. Se sacó también del campo del dólar de la seña del tablero, que es la misma ventana que abre la ficha del calendario (`tablero-obras.md`, "Trajo la seña").

**Dónde vive:** `cobCuenta()` (el cuarto dato, `crudo`, es lo que falta sin redondear; sin él la cuenta es la de antes) y los campos `fSenC` y `pCot`, en `relacion-contrato.php`; el del tablero es `senaCotV`, en `tablero.php`.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-14-tres-arreglos-del-barrido.md`.

## Lo que sobra de un pago cargado para el otro total vuelve a su moneda (15/12/2026)

El dueño mandó la captura de un contrato y preguntó "¿esto está bien? ¿Veo un error grave acá?". Estaba mal. El contrato era de USD 458 + $ 267.377 y tenía dos cobros:

- una seña de $ 70.000, con su dólar a $ 1.570;
- un pago de USD 300.

El pago se había cargado para descontarse de los pesos (`aplica: ARS`), seguramente cuando el contrato todavía no tenía total en dólares. Iba entero a los pesos: $ 471.000 contra $ 197.377 que faltaban. Los $ 273.623 que sobraban quedaban "a favor", y los USD 458 seguían sin tocar. Así, "Cobrado" decía $ 267.377 (lo que faltaba para el total, no lo que entró) y "Falta" decía USD 458.

Al rato escribió "ahora se arregló": ese pago ya figuraba en dólares. Lo más probable es que lo haya borrado y cargado de nuevo. El arreglo es para que no vuelva a pasar, ni con ese contrato ni con otro.

- **La regla.** Un cobro cargado para el otro total va a ese total, convertido, hasta lo que falta ahí. Si pasa de eso y en su moneda todavía se debe, lo que sobra vuelve a su moneda. Recién lo que pasa de los dos totales queda "a favor", como dice la regla del 8/12/2026.
- **El caso del dueño, ahora:**
  - de los USD 300, USD 125,72 (a $ 1.570) cubren los $ 197.377 que faltaban en pesos;
  - los otros USD 174,28 se descuentan de los dólares;
  - Total $ 986.437 = USD 628,30; Cobrado $ 541.000, el 55 %; Falta USD 283,72 = $ 445.437. Arriba, el saldo dice "USD 283,72", y nada a favor.
- **El renglón del pago dice lo que pasó:** "Efectivo · USD 125,72 a $ 1.570 = $ 197.377", y USD 300 a la derecha. Es la misma forma que el de una seña que pasa de su total ("$ 300.000 a $ 1.500 = USD 200").
- **Lo que no cambió:**
  - si el pago entra en lo que falta del otro total, va entero ahí, como siempre;
  - si en su moneda no se debía nada, también va entero al otro, y lo que pase queda a favor ahí;
  - ninguna otra regla del reparto, ni cuándo se pide la cotización, ni cómo se guarda un pago: el reparto se calcula cada vez;
  - el servidor no guarda nada distinto.
- **Los contratos que ya estaban así se corrigen solos,** sin abrirlos. Lo que sobraba del pago se descuenta de la otra moneda. "Cobrado" dice lo que entró, no el total de una moneda. "Falta" deja de decir que se debe entera la otra. Por dentro, esa plata quedaba "a favor", y la ventana no lo mostraba mientras se debía la otra moneda.
- **Ninguno que estaba bien cambia lo que debe.** Se probó con 5.000 contratos armados al azar, en la página y en el servidor:
  - 3.490 quedaron exactamente iguales;
  - 860 tenían plata "a favor" en una moneda mientras se debía la otra. De esos, 418 terminaban de pagar con lo que les sobraba y figuraban debiendo;
  - el resto estaba cobrado de más: sigue a favor por lo mismo, ahora en la moneda en que se cobró;
  - ninguno que estaba pagado pasó a deber.
- **Dónde vive:** en los dos lugares de la cuenta, que se tocan juntos: `repartir()` (y el texto del renglón, `cambioTxt()`) en `relacion-contrato.php`, y `bs_contrato_falta()` en `_contratos.php`, que usan el cierre impreso y los ingresos de Control. Con el contrato pagado, Control lo cuenta entre los que terminaron de pagar.
- Probado con:
  - `plata-vuelve.mjs`: 17 comprobaciones, con los mismos números de la captura y datos de mentira.
  - `reparto.js`: 53, la página contra el servidor, antes y después, con los 5.000 contratos al azar.
  - `rc-vs-head.js`: cada contrato del banco abierto con la página publicada y con la nueva, en la computadora y en el celular. Solo cambia el del caso, y la planilla queda igual.
  - Las pruebas de siempre de "Plata", Control y los datos compartidos, sin fallas nuevas. El detalle está en el decision log.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-15-lo-que-sobra-de-un-pago-vuelve-a-su-moneda.md`.

## En la tablet, lo que se toca mide 44 px (17/12/2026)

El dueño: "El supervisor usa tablet, nosotros PC. Asegurate de que en la tablet el responsive, lo adaptado, esté perfecto, en todo sentido, sobre todo el tablero." Relación-Contrato se midió en siete tablets, con la pantalla táctil. No se salía nada de la pantalla ni había errores; lo que había eran cosas chicas para el dedo.

- **Solo en pantallas táctiles** (`@media(max-width:1099px),(pointer:coarse)`). La computadora con mouse no cambió: se midió la caja de cada elemento antes y después, y se compararon las reglas de estilo una por una.
- **Miden 44:** las flechas del mes, "Cargar en Por medir" y los botones chicos de los avisos, la barra de páginas, el cerrar sesión y quién está trabajando (antes, 36 a 42).
- **Se dibujan igual y se tocan en 44:** los "···" de cada contrato, los títulos que ordenan la planilla, el interruptor claro/oscuro (mide 30 de alto) y el círculo de quién está trabajando (26 o 32 de ancho).
- **El teléfono y la etapa de cada renglón quedan como links de texto.** El renglón entero se toca y abre el contrato; agrandarlos le sacaría lugar a ese toque.
- **La ventana del contrato no se tocó.** Sus medidas, y las de "Plata", son las que se midieron con el dueño.

Decision log, con lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-17-tablero-en-vivo-fabricando-y-tablet.md`.
