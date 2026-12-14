# "Dólar del día" cuando el servidor no consigue ese día, y el pago que se corrige

**Fecha:** 14/12/2026
**Quién decide:** el dueño
**Estado:** hecho. Lo pidió el dueño. Varios detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta; el primero (que el navegador busque el dólar) lo confirmó al leerlo. La causa de lo del dólar es la más probable, no una certeza: desde acá no se ve producción.

## Qué dijo el dueño

Sobre un contrato con la seña en pesos: "no me deja poner cambio del día. Pero hay otros que sí me deja. Hay que chequear eso." Y: "otra cosa: no me deja editar los pagos agregados post seña".

Son dos pedidos:

- "Dólar del día" apagado en algunas señas en pesos.
- No se puede corregir un pago ya registrado.

## 1. "Dólar del día" apagado en algunas señas

### Qué había

- **"Dólar del día" es el oficial venta del día de la seña** (10/12/2026). La ventana se lo pide al servidor (`dolar-dia.php`). El servidor lo tiene si lo vio ese día (`bs-data/dolar/dias.json`, que se llena desde el 10/12/2026) o si lo consigue del historial público del oficial (argentinadatos.com).
- **Si no lo consigue, el botón se apaga.** Es la regla del 10/12: no se inventa ni se usa el de otro día.
- **En una seña en dólares, o cuando la cuenta necesita la cotización,** debajo decía que había que escribirla. **En una seña en pesos, donde es optativa, no decía nada:** el botón quedaba apagado sin explicación.

### Por qué en unas sí y en otras no

Se descartaron dos causas posibles:

- **El permiso:** `dolar-dia.php` deja pasar a Administrador y Operador, los que abren contratos.
- **Un error que quedara guardado:** el servidor no anota los días que no consiguió; cada pedido vuelve a probar.

Lo que queda es el día. Una seña de antes del 10/12/2026, o de un día en que nadie abrió el sistema, depende del historial. Si el hosting no le llega (no sale, lo frenan o tarda más de 8 segundos), ese día no tiene dato. En otro contrato con otra fecha, o con una seña de hoy, el botón anda. En el banco de pruebas se reprodujo así. Qué hace Hostinger con ese pedido no se puede ver desde acá: ya estaba anotado como pregunta abierta el 10/12.

### Cómo quedó

- **Si el servidor no tiene ese día, lo pide el navegador** al mismo historial público. El historial deja que una página se lo pida; se comprobó.
  - El pedido lleva solo la fecha: sin datos del cliente, sin cookies y sin decir de qué página viene.
  - Se acepta solo si es el oficial de esa fecha y un número razonable, los mismos controles que hace el servidor.
- **Lo visto manda:** el navegador pregunta solo si el servidor no lo tiene.
- **Sirve para dos cosas:** el "Dólar del día" de la seña y la cotización que se propone para un pago sin seña. Las dos quedan guardadas con su número.
- **El dólar del contrato sigue siendo el que sabe el servidor.** Si la seña no tiene cotización y el servidor no tiene ese día, el contrato sigue sin dólar hasta que alguien toque "Dólar del día" y registre la seña: desde ahí, ese número es el dólar del contrato.
- **Si tampoco el navegador lo consigue, no se inventa,** y arriba de los botones, junto a "Cotización del dólar para la seña", dice por qué:
  - "· del dom 29/11 no hay dato del oficial: escribilo a mano";
  - mientras busca: "· buscando el oficial del vie 27/11…";
  - con una fecha que todavía no llegó: "· el … todavía no llegó: revisá la fecha".
- **El servidor no cambió.** No anota lo que trae el navegador. Una seña guardada así queda con su número y como "Dólar del día" (`cot_auto`), sin `cot_dia`. Al volver a abrirla se reconoce igual, comparándola con el oficial de ese día.

### Para comprobarlo en producción

Después de subirlo, abrir la seña que no dejaba.

- Si "Dólar del día" se prende, era el hosting que no llegaba al historial.
- Si dice "no hay dato del oficial", no lo consigue nadie, y va a mano.

## 2. Un pago registrado se corrige

### Qué había

Cada pago tenía una cruz que lo borraba en el momento, sin preguntar. Para corregir un monto, una fecha o el cómo, había que borrarlo y cargarlo de nuevo. Eso además le cambiaba el lugar en la lista y la clave con la que Control lo sigue. Que la cruz borrara sin preguntar era uno de los tres hallazgos del check del 12/12 que esperaban al dueño.

### Cómo quedó

- **Cada pago lleva un lápiz, como la seña, en el lugar de la cruz.** Mide lo mismo y se llama "Editar este pago".
- **El lápiz abre el recuadro de "Nuevo pago" con los datos del pago.** El título dice "Editar el pago". Se cambian el monto, el cómo y la fecha. Mientras se corrige, ese renglón no lleva el lápiz.
- **Abajo:**
  - "Guardar pago" guarda en el momento;
  - "Cancelar" lo deja como estaba;
  - "Quitar el pago" pide confirmar en el mismo lugar ("Sí, quitar el pago" / "No, dejarlo").
- **El pago queda en su lugar y con su clave.** Control lo sigue como el mismo cobro. Si estaba "Anotado" y cambió, el tilde se cae y dice cómo era, como con cualquier cobro.
- **El dólar del pago no cambia por corregirlo.** La cuenta es la del pago: se hace con lo que faltaba antes de él, no con lo que falta hoy. Mientras siga en su moneda:
  - va al mismo total;
  - si tenía su propia cotización (los cargados antes del 10/12/2026), sigue con esa, y lo dice al pie ("Dólar de este pago: $ 1.400, el que se anotó al cargarlo");
  - los que van al dólar del contrato lo siguen tomando.
  - Uno que cambia de moneda es como uno nuevo.
- **El pago que dice "sin cotización" se arregla con el lápiz:** se abre y se guarda, y toma el dólar del contrato. Antes había que borrarlo y cargarlo de nuevo.
- **Si el pago cambió en otra pantalla mientras se corregía, no se pisa.** La ventana manda con qué datos lo abrió y el servidor los compara. Si cambiaron, contesta que cambió y pide volver a abrir; si lo borraron, dice que ya no está.
- **"Guardar" del contrato avisa** si quedó un pago a medio corregir.
- **Un pago sin fecha (de la planilla vieja) se abre sin fecha** y se le pone desde ahí; un cambio sin fecha no se guarda. Control, en los cobros sin fecha, decía "se borra ese pago y se carga de nuevo"; ahora dice "se toca el lápiz de ese cobro".
- **En el servidor** es una acción nueva, `editar_pago`, con el permiso de editar contratos (Administrador y Operador). Tiene las mismas validaciones que cargar un pago: no acepta un pago de un día que todavía no llegó. El registro dice "Corrigió un pago", sin montos.

## Después de subirlo

- **El dueño subió el bloque y mandó la ventana de una seña en pesos**, en un contrato con dólares y pesos, con "Dólar del día · 1.615" prendido y el lápiz en el pago: "esto era lo que quería, nada más". Y: "no era realmente agregar nada nuevo, ya esto estaba; solo que con [ese contrato] no me salía". No dijo si la captura era de ese contrato. Este bloque llevaba también lo de la seña en pesos, por si no se había subido, así que sigue sin saberse cuál de las dos causas era.
- **Sobre el navegador que busca el dólar:** "claro, estamos de acuerdo que si no el fallback es ponerlo manual, ¿no?". Se le contestó que sí: si nadie lo consigue, el botón queda apagado, dice por qué y se escribe con "Manual"; no se usa el dólar de otro día. Se leyó como que está de acuerdo con que lo busque el navegador (punto 1 de abajo), y se le dijo que quedaba anotado así.
- **El historial público tiene todos los días, también sábados y domingos** (se probó el 14/12 con fechas de noviembre de 2025 y de 2026). Un fin de semana no es causa de "no hay dato". El del 24/11/2026 dio 1.615, lo mismo que mostró la ventana del dueño.

## Lo que eligió quien lo hizo (esperan al dueño)

1. **Que el navegador pida el dólar de un día al historial público** cuando el servidor no lo consigue. Es un pedido nuevo que sale de la computadora de quien usa el sistema, a argentinadatos.com, con la fecha sola. Si no le gusta, se saca, y queda el cartel que dice por qué no hay dato. **Confirmado por el dueño al leerlo** (ver "Después de subirlo"): queda, y si nadie lo consigue se escribe con "Manual".
2. **Que lo traído por el navegador sirva solo para la seña y para la cotización que se propone** a un pago sin seña, y que el dólar del contrato siga siendo el del servidor.
3. **Que el servidor no anote lo que trae el navegador.** Así nadie que no sea el servidor escribe `dias.json`.
4. **Los textos que dicen por qué el botón está apagado** (arriba de los botones): "no hay dato del oficial: escribilo a mano", "buscando el oficial del…" y "todavía no llegó: revisá la fecha".
5. **Las esperas:** 10 segundos al historial desde el navegador y 20 al servidor. Lo que no llegó se vuelve a pedir a los 30 segundos.
6. **El lápiz en el lugar de la cruz.** Es un cambio de forma en "Plata", que tiene el diseño del dueño. El botón mide lo mismo y está en el mismo lugar; lo que cambia es el dibujo y lo que hace.
7. **Que borrar un pago se haga desde adentro del lápiz y pida confirmar.** Así se contesta el hallazgo del 12/12 de la cruz que borraba sin preguntar.
8. **Que un pago con su propia cotización la conserve al corregirlo**, aunque el contrato tenga otro dólar. Pasarlo al dólar del contrato cambiaría el saldo sin que nadie lo pidiera; el 10/12 quedó dicho que eso no se hace sin preguntarle. Si el contrato no tiene dólar, el campo aparece con su cotización y se puede cambiar.
9. **Que siga yendo al mismo total** mientras no cambie de moneda.
10. **Que la cuenta del pago sea con lo que faltaba antes de él** (la seña y los pagos cargados antes), no con lo que falta hoy.
11. **Que se le pueda cambiar la moneda** (cambiando el cómo), y que entonces sea como uno nuevo.
12. **Que guardar sin cambiar nada no escriba nada** ni deje renglón en el registro.
13. **Que abrir el lápiz de un pago borre lo escrito en "Nuevo pago" sin registrar,** sin avisar. Lo mismo al pasar de un lápiz a otro: lo que se estaba corrigiendo en la seña o en otro pago queda como estaba guardado.
14. **Que la nota de un pago (la traen los importados) no se vea ni se edite.** Queda como estaba.
15. **Que un cómo que no está entre los cuatro aparezca como una opción más** ("Sin anotar", "USD · sin anotar"), así no se cambia sin querer.
16. **Que el aviso de "cambió en otra pantalla" mire la fecha, el monto, la moneda y el cómo.** No mira la cotización.
17. **Que un pago sin fecha se abra sin fecha** (no con la de hoy, como "Nuevo pago") y que un cambio sin fecha no se guarde.
18. **Los textos:** "Editar el pago", "Guardar pago", "Quitar el pago", "Sí, quitar el pago", "No, dejarlo", "Pago guardado.", "Pago quitado.", "Dólar de este pago: …, el que se anotó al cargarlo.", el aviso de "Guardar", los dos de "cambió en otra pantalla", "Poné la fecha del pago." y el de Control para los cobros sin fecha.

## Knowns

- **Qué cambió:**
  - `presupuestos/relacion-contrato.php`:
    - el dólar de un día: `dolarDe()`, `dolarPedido()` y `sinDolar()`;
    - el pago: `abrirPago()`, `pagoLimpiar()`, `cerrarPago()`, `pagoEscrito()`, el punto 4 de `pintarPagos()` y los botones del recuadro;
  - `calculadora/api/contratos.php`: la acción `editar_pago`;
  - `calculadora/api/registro.php`: el texto "Corrigió un pago";
  - `presupuestos/reportes.php` (Control): el texto del aviso de los cobros sin fecha.
- **No cambió ninguna cuenta:** `repartir()` y `bs_contrato_falta()` son las mismas. Corregir un pago cambia los números solo porque cambia el pago.
- **No cambiaron el tablero, el calendario ni Control.** Control ya seguía un cobro por su clave; ahora la clave no cambia al corregirlo.
- **El historial público deja que una página le pida un día:** contesta con `access-control-allow-origin: *`. Se comprobó el 14/12.

## Cómo se probó

Todo en el banco de pruebas, con contratos inventados. El historial público es uno de mentira: un día no tiene dato, otro tarda 6 segundos y otro solo contesta al navegador.

- **Una prueba nueva del dólar, de 21 controles.** Cubre:
  - el día sin dato: botón apagado, con el cartel;
  - el día que solo consigue el navegador: se prende, se guarda como "Dólar del día", es el dólar del contrato y al volver a abrir lo sigue siendo;
  - el día que tarda: "buscando…" y después el número;
  - el día que el servidor tiene: el navegador no pregunta;
  - la cotización obligatoria sin dato: "escribila a mano";
  - el pago sin seña, al que se le propone el del navegador.
- **Una prueba nueva del pago, de 57 controles.** Cubre:
  - en el servidor: queda en su lugar y con su clave; la nota no se toca; el registro sin montos; el aviso si cambió o lo borraron en otra pantalla; las validaciones; el permiso (Planos y bacha no puede); el dólar propio que se conserva aunque la página mande otro; el que sigue al dólar del contrato; el cambio de moneda; el tilde "Anotado" de Control, que se cae y dice cómo era;
  - en la página: los lápices sin cruz; los textos; "Guardar pago", "Cancelar" y "Quitar el pago" con su confirmación; guardar sin cambios; el lápiz de la seña; el aviso de "Guardar" del contrato; el dólar del pago al pie; el pago en dólares; el pago "sin cotización" que se arregla con el lápiz; el cómo "Sin anotar"; los botones de 44 px en un iPhone 13 y un iPad.
- **Una prueba del pago sin fecha, de 12 controles:** se abre sin fecha; sin tocarlo, no frena "Guardar"; "Guardar pago" sin cambios no escribe; un cambio sin fecha pide la fecha; con la fecha se guarda en su lugar y sale de los cobros sin fecha de Control, que dice cómo ponérsela.
- **Las pruebas de siempre: 22 pruebas y 22.328 controles.** Dos dan diferencias, y son las buscadas:
  - **la que compara lo que se guarda contra la página publicada** encuentra la misma diferencia que con la seña en pesos (un contrato nuevo con seña en pesos guarda su dólar del día). Es de ese cambio, no de este;
  - **la que compara la ventana con la publicada, letra por letra,** da 120 controles distintos, todos por el lápiz del pago y el pie nuevo del recuadro del pago. Dejando esas dos cosas de lado, da 296 de 296: lo que dice la ventana, lo que tienen los campos y el resto de los botones son idénticos en los 18 estados de "Plata" y en los cuatro anchos.
  - Todo lo demás pasa sin cambios. Siete pruebas apretaban la cruz del pago o la nombraban; se pasaron al lápiz. Las de antes quedaron guardadas al lado, para comparar.
- **Se miraron las capturas** en computadora y celular, en claro y oscuro: el recuadro del pago se arma igual que el de la seña.

## Known unknowns

- **Si la causa en producción es el hosting que no llega al historial.** Se sabe al abrir la seña después de subirlo (ver "Para comprobarlo").
- **Si el dueño quiere que el navegador salga a buscar el dólar,** o prefiere escribirlo a mano.
- **Si quiere el lápiz en el lugar de la cruz,** o la cruz y el lápiz juntos.
- **Cuántos pagos ya cargados tienen su propia cotización distinta del dólar del contrato.** Desde acá no se ve la base.
- **No se probó en Safari ni en Firefox.** Acá solo hay Chromium.

## Unknown unknowns

- Que algún navegador o una extensión frene el pedido al historial. Si pasa, queda como antes, pero con el cartel que dice por qué.
- Que el historial público cambie su forma de contestar. El servidor tiene el mismo riesgo desde el 10/12; los controles hacen que un número raro no se tome.
