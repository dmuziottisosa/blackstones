# Cómo cotizamos por WhatsApp

> Para cualquier IA o persona a la que el dueño le pegue un chat y le diga "cotizale". Armado el 17/11/2026 con las cotizaciones reales que se hicieron con el dueño entre octubre y noviembre de 2026 y con sus correcciones. El texto del mensaje está en `flow.md` (sección 4, "Formato vigente de la cotización"); acá está el método y las reglas.
>
> `status:` en uso. Lo que dice "sin confirmar" es práctica que el dueño no objetó, no una regla suya.

## Antes de cotizar: qué trajo el cliente y si tiene el mueble (dueño, 22/11/2026)

El dueño fijó ese día el primer mensaje (cuatro datos, la pregunta de si los muebles ya están colocados y despejados, y el link de los colores; si es una instalación nueva o un reemplazo se pregunta en el segundo mensaje) y tres criterios: "esto nos hace entender dónde poner los esfuerzos"; "lo que no quiero es sobre-trabajar para el que no tiene el mueble listo ni siquiera"; y, del que escribe la medida y el color en una línea, "estos son los que abundan" y "los que hay que resolver rápido".

La respuesta de quien cotiza empieza diciendo, en una línea, qué trajo el cliente y si se sabe si tiene el mueble. Y según eso:

- **Trajo la medida y el color (o el tono):** la cotización corta de `flow.md`, en el momento. Un color concreto, su número y, si todavía no dijo nada del mueble, esa pregunta como última línea. No se le pide nada antes.
- **Le falta la medida o el color:** el primer mensaje de `flow.md`, solo con los puntos que faltan. De lo que ya sabemos, no se pregunta. Sin color no hay número, como siempre.
- **Dijo que ya tiene el mueble:** todo el trabajo. Opciones para comparar, ajustes y seguimiento.
- **Dijo que todavía no lo tiene:** hasta ahí. Queda el número que ya recibió, o la respuesta corta de `flow.md`. Sin opciones ni alternativas.

Si el cliente contesta lo demás y no lo del mueble, se le repite una vez, al final del mensaje siguiente. Un arquitecto o una obra con plano no se clasifican así: ahí decide el dueño. El porqué: `01-strategy/decision-log/2026-11-22-la-primera-pregunta-clasifica.md`.

## Qué entrega quien cotiza

Siempre tres cosas, en este orden:

1. **El mensaje listo para pegar**, en un bloque de código, con el formato de `flow.md`.
2. **"Para revisar antes de mandarlo"**: la cuenta (piezas, m², precio por m², traforos) y todo lo que se asumió. El dueño revisa y manda; nadie más le escribe al cliente.
3. Si sirve, cómo cargarlo en la calculadora (qué piezas, qué agujeros, qué flete).

## Si el dueño pide el PDF (15/12/2026)

"Hazlo así en este formato más organizado, pasámelo en PDF". Lo pidió mandando de muestra un PDF de la calculadora. El PDF lleva el diseño del de la calculadora, el de `generarPDF()` en `calc.html`: la misma cabecera, la misma tabla, los mismos colores y las mismas condiciones. Cambia el orden:

- cada mesada o vanitory es un grupo, con su medida y lo que lleva;
- cada renglón dice qué pieza es (tapa, frente, alzada, zócalo);
- el material va una vez, en el título de la sección;
- un monto no se parte en dos renglones;
- un grupo no queda partido entre dos hojas;
- un grupo que está solo en su sección no repite el subtotal: el de la sección, justo debajo, dice lo mismo;
- el pie no queda solo en una hoja: va pegado a las condiciones, y si achicando apenas (hasta el 95 %) el presupuesto entra en una hoja menos, sale achicado;
- los otros colores van al final, como alternativas, con un renglón por grupo y el total eligiendo cada uno.

**Un PDF por material (dueño, mismo día: "prefiero pasarle aparte el pdf con la opción zeus o carrara, así no lo confundimos").** Si una parte se cotiza en más de un material, cada material va en su propio PDF, completo (con el resto del presupuesto) y con un solo total, sin alternativas al final; la franja del N° dice cuál es ("Presupuesto N° 0000 · Vanitorys en Carrara": `opcion` en el JSON). El dueño preguntó "¿serían 2 PDF totales?" y fueron 3: el principal y uno por cada alternativa.

El N°, el cliente, el flete y el dólar son los del presupuesto que mandó el dueño. Si no hay presupuesto de la calculadora (se cotizó por el chat), el PDF sale sin N° (la franja dice "Presupuesto") y sin dólar de referencia ("consultar al momento del pago"), con lo que dice el chat (el celular, el flete), y se le avisa al dueño. No se inventa un N°: podría ser el de otro cliente. Lo eligió quien lo armó el 15/12/2026, sin confirmar.

Lo arma `04-operations/tools/presupuesto-pdf.js`, con los datos en un JSON aparte (hay un ejemplo con datos ficticios al lado). Ese JSON y el PDF llevan datos del cliente y **no van al repo**: se arman en el scratchpad de la sesión y se le manda el PDF al dueño.

Lectura de quien lo armó, sin confirmar: qué es "más organizado" (todo lo de la lista), que cada PDF por material lleve también la cocina (el resto del presupuesto) y que el que no entra por poco salga achicado hasta el 95 %.

## La cuenta

- **m² = largo × ancho de cada pieza, sumados.** Una L se parte en sus tramos. Los recortes (columna, esquina) no se descuentan.
- **Precio por m²: el de la calculadora** (`COLORS_DB` en `site/public_html/calculadora/calc.html`; listas en `03-product/calculadora/lista-precios-*`). Si el dueño dice un precio por m² en el chat ("cotizale en 640 usd x m2"), manda ese.
- **Traforo:** USD 80 cada uno, o $ 100.000 si el material está en pesos. Bacha y anafe son dos.
- **Bacha armada (hecha en el mismo material que la mesada):** no lleva traforo. Se cobra como m² al precio del material: la tapa, más el interior de la bacha (largo × ancho), más 0,60 m² fijos por cada bacha. Es la cuenta de la calculadora (sección Baño, "Bacha armada"; `03-product/calculadora/functional-map.md`, 6.1). Sale cerca del doble que con traforo y una bacha comprada aparte: si el cliente pidió algo económico, se le ofrecen las dos. Si no pasó la medida de la bacha, se calcula con una estándar y el mensaje dice cuál: de 50 a 60 cm de largo, de 35 a 45 de ancho y de 12 a 20 de profundidad (dueño, 1/12/2026). Se toma la más grande que entre en la mesada.
- **Zócalo de 5 cm:** incluido, sin cargo. **Más alto que 5 cm se cobra** como m² (metros lineales × alto) al precio del material.
- **Sinterizado: siempre con regrueso de 4 cm.** Se le suman 4 cm al largo y 4 cm al ancho de cada pieza antes de calcular, y se dice en el mensaje (el 15/12/2026 el dueño sacó esa línea del primer mensaje de una cotización de planos, junto con "Incluye…": la cuenta lo lleva igual). Excepción hablada con el dueño: donde el peso importa, sin regrueso. **Cada pieza son todas: también la alzada, la repisa y los zócalos** (15/12/2026). La calculadora no se los suma a la alzada ni a los zócalos; a mano se suman igual. Ese día se le había mandado al dueño una cocina en Xtone con la alzada y los zócalos sin los 4 cm, y contestó "siempre conservador" (regla de abajo).
- **Flete y colocación:** CABA $ 200.000, GBA $ 300.000. Si la zona no tiene valor conocido, va **`$ ____`** en el mensaje y el aviso abajo; el número lo pone el dueño.
- **Pago en efectivo: 15 % de descuento sobre la mesada. No aplica al flete y la colocación (dueño, 1/12/2026).** El número se pasa sin el descuento. Si el cliente pregunta, se le dice cuánto queda: "decirle que el 15 % no aplica al flete y colocación; que si decide avanzar en efectivo sería el 15 % de descuento" del valor cotizado. Sale de las condiciones que el dueño manda con el presupuesto, que además dicen: hasta 3 cuotas sin interés más IVA; seña del 50 % si hay muebles y del 70 % si se espera por los muebles; el importado se cotiza en USD, al dólar oficial del día; flete y colocación aparte, según la zona; subida por escalera, $ 30.000 por pieza y por piso en granitos. Ese texto se vio pegado en un chat y cortado después de la escalera: lo que sigue no se conoce.
- **Moneda:** importados en USD, nacionales en pesos, como salen de la calculadora. En USD se puede sumar una línea "Al dólar oficial de hoy son $ …" (el oficial de DolarHoy, el mismo de la calculadora). **Si el cliente lo quiere en pesos, va al cambio que dice el dueño** (15/12/2026: "te lo puedo pasar al cambio dólar de hoy 1.650"). Que el total en pesos lleve el flete adentro lo eligió quien lo armó, sin confirmar.
- **Redondeo:** en el mensaje, sin centavos. La cuenta exacta va en "Para revisar".

## Reglas del dueño

- **El que abre con medidas, material y color, aunque no sea exacto ("granito negro"): se cotiza conservador** (22/11/2026). Con bacha y anafe, en los dos más pedidos de ese color, y se pregunta el barrio o la zona. En granito negro, los dos más pedidos son Negro Boreal y Negro Brasil. El mensaje es breve y no dice qué incluye: "más largo no es mejor". El formato está en `flow.md`, sección 2. Vale también cuando dijo con exactitud qué agujeros lleva y un color concreto: el 26/11/2026, de una cotización así, el dueño mandó solo el saludo, el número y el plazo, y sacó la línea de "Incluye…", el aviso de manchas, lo de la garantía y las preguntas de la zona y del mueble. Eso va después, cuando el cliente sigue la charla. El 15/12/2026, en una cotización de planos con tres ambientes, recortó más: además de la línea de "Incluye…" (que decía el regrueso) y la pregunta del mueble, sacó el plazo, la línea del presupuesto estimado y la dirección del showroom (dejó "en nuestro showroom"). Mandó el saludo con la disculpa, los números con sus piezas, el total, el flete, lo del Dekton y las preguntas que hacían falta para seguir.
- **Siempre conservador, y la cuenta es nuestra (dueño, 15/12/2026).** Lo dijo al pedir en PDF el presupuesto de cuatro croquis, dos vanitorys y dos mesadas de cocina: "siempre conservador"; "el presupuesto que te mandé es una referencia"; "el cálculo lo tenemos que hacer nosotros conservador". El presupuesto que él había cargado en la calculadora y mandó de muestra era eso, una muestra del formato, y los números se hicieron de nuevo. Cómo se leyó "conservador" ese día, sin confirmar: en cada duda se toma lo que cubre.
  - Se cobran todos los huecos que se ven en el croquis: bacha, anafe y la perforación de la grifería, USD 80 cada uno.
  - El sinterizado lleva los 4 cm en todas las piezas.
  - Entre dos lecturas del croquis va la que tiene más piedra, si la duda es chica. Si es importante, se le pregunta al cliente (regla siguiente).
  - Va el precio por m² que dijo el dueño, aunque sea más alto que el de la calculadora.
  - A lo que no lleva regrueso (cuarzo, mármol, granito) no se le suma.

  Ese mismo día, a la pregunta de si se arreglaba cómo la sección Baño de la calculadora suma el frente y los laterales, contestó: "de la calculadora no hay que arreglar nada". No se tocó.
- **Conservador no es asumir: lo que el cliente no dijo se le pregunta (dueño, 15/12/2026).** Más tarde ese día llegó una casa en remodelación con los planos de toda la carpintería. El cliente pidió la cocina, el quincho, los baños y la tapa de la barra, con un color para cada ambiente, salvo la barra. La primera cuenta sumó todo lo que se leía en los planos: un mueble de la parrilla y dos toilettes que el cliente no nombró, la barra en el color de la cocina y, donde la planta y la vista de la cocina no coincidían, la lectura con más piedra. El dueño la corrigió: "cocina, baño y quincho"; "no asumir nada"; "prefiero que si hay dudas importantes con las medidas, consultarle". Desde entonces:
  - Se cotiza solo lo que el cliente pidió. Lo demás que traiga el plano no se suma.
  - Una pieza que pidió sin decir el color no entra en el total. El color se le pregunta en el mismo mensaje.
  - Si el plano se contradice en una medida importante, se le pregunta cuál va, también en el mismo mensaje.
  - Lo que sí pidió se sigue cotizando conservador: los huecos dibujados y los 4 cm del sinterizado.

  Lectura de quien lo armó, sin confirmar: lo que el plano trae y el cliente no pidió tampoco se le pregunta; mientras contesta, la medida que se contradice se cotiza con la planta; y qué duda es "importante" no está definido (la de esa cocina movía el número menos de USD 150 y se preguntó igual).
- **El que manda las medidas o el plano y pide materiales y precios, sin decir color: el rango de cada material, y listo** (22/11/2026). Con los catálogos. Es la excepción a "sin color, sin número": no es un número, es un rango. El formato y de dónde sale cada rango están en `flow.md`, sección 2.
- **Un arquitecto o un estudio que manda el plano y no dice material ni colores: se le pregunta** (5/12/2026: "lo profesional es preguntar por material y colores si no aparece"). No se le manda el rango. Antes se revisa que de verdad no esté en el plano: suele traer la terminación de los muebles (las melaminas), que no es la piedra. El mensaje es corto: que ya se tomaron las medidas del plano, y qué material y qué color va en cada mesada; el link de los colores, por si todavía no lo definieron. La cuenta (piezas, m², zócalos, traforos) se le deja hecha al dueño en "Para revisar", para contestar apenas responda. Lectura de quien escribió esto, sin confirmar: el rango por material queda para el particular que pide "materiales y precios" con esas palabras.

```
¡Hola, [nombre]! Gracias por escribirnos y por la documentación. Ya tomamos las medidas de las [cantidad] mesadas del plano.

Para cotizarlas nos falta saber qué material y qué color va en cada una. ¿Ya lo tienen definido?

Si todavía no, acá están los modelos y las texturas:
https://blackstones.com.ar/#colores
```

- **El que pide conocer materiales, colores y precios, sin pasar medidas ni color: se lo invita al showroom, y se le cotiza ahí** (10/12/2026: "ofrecele que venga al showroom, así puede ver todos los colores en vivo", "y que le cotizamos in situ"). Lo dijo sobre un cliente de CABA que cambiaba la mesada de su departamento, preguntaba qué opciones había y ofrecía mandar fotos y medidas aproximadas. El mensaje lleva la invitación, la dirección y el horario; que traiga las medidas aproximadas; y, punto por punto y corto, lo que el cliente haya preguntado. El link de los colores va al final, para ir mirando. Lectura de quien escribió esto, sin confirmar: vale para el que está cerca y todavía no eligió material; al que ya pasó medida y color se le sigue mandando el número primero.

```
¡Hola, buen día! Gracias por escribirnos.

Lo mejor para elegir es que vengas al showroom: ahí ves todos los materiales y colores en vivo y te cotizamos en el momento. Traé las medidas aproximadas de tu cocina y, si tenés, alguna foto.

Estamos en Av. Juan B. Alberdi 3575, CABA. Lunes a viernes de 9 a 17 y sábados de 9 a 13.

[Lo que haya preguntado, punto por punto y corto.]

Si querés ir mirando los colores: https://blackstones.com.ar/#colores
```

  Lo que se contestó ese día a las preguntas del cliente, armado por quien cotizaba y sin confirmar: que la medición en el domicilio la hace nuestro técnico una vez que confirma el presupuesto, antes de fabricar; que el presupuesto incluye la fabricación a medida y que el flete y la colocación se cotizan aparte, según la zona; y que el retiro de la mesada actual no lo hacemos, porque para medir el mueble tiene que estar despejado.
- **Si preguntan si la pared o la estructura aguanta la piedra: probablemente sí, y lo evalúa el técnico al rectificar las medidas (dueño, 15/12/2026).** Lo dijo sobre una barra en sinterizado apoyada en una pared, con un cliente que preguntaba si hacía falta un refuerzo y si lo hacíamos nosotros: "primero y principal, ese tema el técnico lo puede evaluar el día de la medición"; "yo le diría: probablemente lo pueda soportar, el técnico de todas maneras lo evalúa en la rectificación de medidas que tomamos antes de fabricar". Desde las fotos no se dice que alcanza o que no alcanza. En el mensaje quedó: "Probablemente la pared pueda soportar el peso. De todas maneras, nuestro técnico lo evalúa cuando va a rectificar las medidas, antes de fabricar, si hacen falta ménsulas." Quien cotizaba había sumado "Si hacen falta ménsulas, las ponemos nosotros"; el dueño la recortó al mandarlo, así que eso no se dice. Cuando el cliente pidió que fueran a medir, lo completó: "nuestro técnico hace las mediciones y despeja consultas técnicas en su domicilio; él verá el tema de los refuerzos y posibles ménsulas".
- **Se habla amable** (22/11/2026). Una pregunta lleva una entrada suave: "Para tenerlo en cuenta, ¿los muebles ya están colocados y despejados?", no la pregunta seca.
- **Sin color elegido, sin número.** Si pidió "sinterizado" y nada más, se le manda el catálogo y se le pide que elija (17/10/2026). Si dijo una familia de color ("negro", "blanco y negro"), se cotiza uno concreto de cada una y se dice cuál se eligió.
- **Granito claro y poroso (Blanco Dallas y parecidos): se cotiza y se avisa que tiende a mancharse.** Un aviso profesional, de dos líneas, sin asustar ni alargar (17/10/2026).
- **Negro Absoluto en granito es carísimo:** se dice que es importado y más costoso, y se ofrece el mismo negro en cuarzo (10/11/2026).
- **Dekton es el sinterizado más costoso, y se le dice al que lo pide** (dueño, 15/12/2026: "decirle que el Dekton es el más costoso, que por los mismos tonos y tipo de material tenemos más económicos, que los puede ver en nuestro showroom en vivo"). Va en la cotización, después del número, con la dirección del showroom. En la lista de la calculadora es así: Dekton llega a USD 3.039 el m², y Neolith, el sinterizado que le sigue, a USD 1.687. En otra cotización anterior el dueño lo había dicho de otra forma: "Dekton es una de las marcas más caras de piedra; las características son iguales". Lectura de quien lo armó, sin confirmar: que vaya después del número y no antes.
- **Cada material, con su verdad:** el granito aguanta la olla caliente; el cuarzo no aguanta el calor directo; el sinterizado aguanta todo. Si el cliente ya lo sabe, se le da la razón.
- **Del cuarzo no se dice que no se mancha** (dueño, 6/12/2026, al pedir que se le explique a un cliente la diferencia entre cuarzo y sinterizado: "yo no sobre asumiría que el cuarzo es un 10 en anti manchas"). Se dice que es resistente y fácil de mantener y, si es un blanco, que conviene limpiar pronto lo que tiñe. "No se mancha" queda para el sinterizado. El criterio es del dueño; las palabras las armó quien cotizaba ese día, sin confirmar.
- **Granito: no lleva garantía, y se dice** (regla dura de `CLAUDE.md`).
- **Es un presupuesto estimado:** el técnico rectifica en obra y ahí se cierra el número. Va siempre, y es la fortaleza del mensaje (dueño, 15/12/2026: "por eso la fortaleza del mensaje es que es un presupuesto estimativo, el medidor rectifica las medidas en obra"; lo dijo sobre una cocina con plano, de muebles que todavía no estaban hechos). Ese día lo había sacado del primer mensaje de una cotización de planos (regla "El que abre con medidas…"); en la siguiente, la de un estudio de arquitectura con su plano, lo pidió ("que se rectifican medidas en obra") y fue una línea después del flete: "Las medidas son las del plano: nuestro técnico las rectifica en obra antes de fabricar, y ahí cerramos el número final." Desde la cocina va con la palabra: "Es un presupuesto estimado: nuestro técnico rectifica las medidas en obra antes de fabricar, y ahí cerramos el número final." Lectura de quien cotizaba, sin confirmar: con esa línea no hace falta sumar que se mide con los bajo mesada colocados cuando los muebles del plano todavía no están.
- **Al cliente no se le dice "presupuesto cerrado"** (25/11/2026: "nada de presupuesto cerrado, porque post-medición pueden cambiar los m2"). Se le dice "el presupuesto". El número se cierra después de la medición, no antes. Los formatos de `flow.md` y el de `recommendation-patterns.md` ya no lo dicen. Todavía lo dicen, y lo decide el dueño: el mensaje con el que el bot de WhatsApp pasa el chat al equipo, cuatro páginas de las guías del sitio (`/guias/`) y los docs del mecanismo (`01-strategy/mechanism.md`, `00-brand/positioning/positioning.md`).
- **Plazo: 20 días corridos desde la medición**, con nuestro flete y colocación. **Si retira el cliente, 12 días corridos desde la medición** (24/11/2026). Ningún otro número.
- **Se mide con el bajo mesada colocado y despejado, sin mesada.** Se le recuerda al agendar la medición (dueño, 15/12/2026: "recordar que se deben tener los muebles colocados y despejados (sin mesada) el día de la medición").
- **Ofrecer una segunda opción** cuando hay una más económica o una que resuelve la duda del cliente. Dos o tres como mucho.
- **Fuera de CABA y GBA** (Mercedes, Capilla del Señor, Marcos Paz): no se decide acá. Se cotiza el material, el flete queda en blanco y se le avisa al dueño la distancia.

## Cómo se sigue después del presupuesto (dueño, 24/11/2026)

Lo fijó el dueño al contestarle a un cliente que, con el número ya en la mano, preguntó cuánto se tarda desde que contrata hasta que queda instalada:

1. **Primero, la seña del 50 %.** Es la que habilita la visita del técnico, que va al domicilio a rectificar las medidas. Sin seña no hay visita.
2. **Desde esa medición, 20 días corridos para entregar.**
3. **Si el cliente no contrata nuestro flete y colocación, a los 12 días corridos de la medición puede retirar.**

Cuando el dueño pide explicarlo en una cotización, va el bloque "Cómo seguimos" de `flow.md`, sección 6: al final, antes de la pregunta de los muebles. Cuando el cliente pregunta cuánto se tarda, primero se le contesta eso en una línea ("Desde la medición, en 20 días corridos queda instalada") y después van los tres pasos.

**Si la conversación ya viene andando, va solo la línea del plazo (dueño, 25/11/2026).** A un cliente que todavía estaba pidiendo números y preguntó cuánto demora se le armaron la línea y los tres pasos, y el dueño los sacó: "pasa como que ya llevamos conversación; no le digas cómo seguimos". Ahí se contesta el plazo en una línea y nada más, y el mensaje se escribe como una respuesta más de la charla: sin saludo y sin repetir lo que ya se le dijo ("Incluyen lo mismo que la anterior"). Los tres pasos quedan para cuando el dueño los pide. Lectura de quien escribió esto, sin confirmar: también para el cliente que ya tiene el número, no pide nada más y pregunta cómo se contrata, que fue el caso del 24/11.

**El otro 50 % se paga con la entrega e instalación (dueño, 27/11/2026).** Lo dijo para contestarle a un cliente que preguntó qué tenía que llevar para avanzar: "explicarle la seña del 50 %, tomamos las medidas y empezamos la fabricación; el resto, 50 %, con entrega de instalación". El mensaje que salió: la seña del 50 % con su monto; con la seña se agenda la visita del técnico, que toma las medidas, y se empieza la fabricación; el otro 50 %, con la entrega e instalación.

**La seña se puede dar el día de la medición (dueño, 27/11/2026).** Pidió sumarlo a una respuesta: "la nota de que la seña se puede dar el día de la medición". Ese mismo día le había escrito a otro cliente que la podía entregar en efectivo cuando fueran a medir. No cambia el orden: la seña sigue siendo lo que pone en marcha el trabajo; lo que cambia es que no hace falta pagarla antes de la visita.

**El día de la medición no se promete en el chat (dueño, 15/12/2026).** A un cliente que, con el número en la mano, pidió que pasaran al día siguiente a medir y le llevaran una muestra, le contestó: "mañana te confirmo si me queda turno para el sábado o para el lunes y agendarte la medición". Ese mensaje no habló de la seña. Esa misma noche, a otro que confirmó la medida, el material y que tenía los muebles colocados: "mañana te vamos a contactar para comentarte cuándo es el próximo turno para agendarte una medición", con el sábado o el lunes como lo más probable, y el recordatorio de que ese día los muebles tienen que estar colocados y despejados, sin mesada.

**Cuando el cliente dice que quiere avanzar, primero se confirma y después va la seña (dueño, 15/12/2026).** Sobre un cliente que, con el presupuesto de la calculadora en la mano, escribió "me gustaría avanzar": "más que mandarla a señar, ya preguntarle y confirmarle medidas, costo, si pudo ver el material en el showroom, que nos confirme para decirle cómo avanzar". El mensaje repasa lo cotizado (la medida, los huecos, el material con su número y el flete) y pide que confirme la medida, el material y si lo vio en el showroom; cómo seguir (la seña, la visita del técnico) va después de que conteste. Lectura de quien lo armó, sin confirmar: si el presupuesto traía alternativas de color, se repasan todas y se le pregunta con cuál se queda; y si nunca contestó lo de los muebles, va como un punto más de lo que se le pide confirmar.

**La bacha la entrega el cliente, lo ideal el día de la medición, y el día de la instalación ya va pegada (dueño, 27/11/2026).** "La bacha ustedes tienen que entregarla; lo más adecuado es el día que vayamos a medir, y cuando vayamos a instalar ya la llevamos pegada."

**Qué se le dice de la garantía del granito cuando pregunta (dueño, 27/11/2026).** El granito, por ser natural, no tiene garantía. Lo que se cubre es hasta la instalación: "si llegase a pasar algo como rajarse cuando nosotros lo estemos trasladando o manipulando, ahí sí nosotros lo cubrimos". Y: "nunca nos ha pasado de tener que reemplazar un granito, por roturas por ejemplo"; al ver el mensaje armado lo completó: "nunca nos pasó reemplazarlo, o una queja de un granito que requiera garantía post-instalación". Se dice así, en dos o tres renglones: "Nunca tuvimos que reemplazar uno, ni un reclamo por un granito ya instalado."

**Cuando el cliente pregunta varias cosas juntas** (garantía, bacha, seña), la respuesta va punto por punto y corta: "no debe ser un testamento de mensaje".

Lo que el dueño todavía no dijo, y por eso no va en el mensaje: cómo se hace la unión de una L y si la seña se calcula con el flete adentro. Si el cliente lo pregunta, lo contesta el dueño. Del pago con tarjeta se sabe lo que dicen sus condiciones (hasta 3 cuotas sin interés más IVA; ver "La cuenta").

## Antes de mandar, mirar

- **Lo que ya dijo el cliente no se vuelve a preguntar.** El bot a veces repite el pedido de datos; si pasó, se pide disculpas en una línea.
- **Lo que el cliente escribió no se pisa con lo que se ve en una foto.** Una foto de referencia muestra el estilo, no la cantidad: si escribió "dos bachas", no se cuentan cuatro porque la foto tiene bacha doble (dueño, 25/11/2026: "es claro, justo te confundiste en donde fue claro").
- **Si falta un dato menor (la medida de la bacha), se infiere, se cotiza y el mensaje dice qué se asumió, para que el cliente corrija** (dueño, 25/11/2026: "vamos a cotizarle así, si no que después nos corrija; no nos pasó medidas de la bacha, pero las inferimos"). Ese día primero dijo "mejor preguntarle y que sea ella que nos aclare" y enseguida eligió cotizar: preguntar antes queda para cuando de verdad no se entiende qué pide. Al dueño se le dejan las cuentas de las otras lecturas posibles, por si el cliente corrige.
- **Una medida rara se marca**, no se corrige sola (una "mesada de 0,12 × 0,60" puede ser 1,20).
- **No hacemos bajo mesadas** (dueño, 6/12/2026, sobre un cliente que pidió la mesada y pasó la medida de su mueble bajo mesada: "decirle que no hacés bajo mesadas"). Se le aclara en una línea, amable, antes de pedirle lo que falta: "Te aclaramos que nosotros hacemos la mesada; el mueble bajo mesada no lo fabricamos." Lectura de quien escribió esto, sin confirmar: va cuando el cliente nombra el mueble dentro del pedido y puede estar esperando que se lo hagamos; no en todos los mensajes.
- **Si el número va sin huecos, el mensaje lo dice** (dueño, 6/12/2026, sobre una pieza suelta cotizada sin bacha ni anafe: "decirle que está cotizado sin traforos"). Con palabras que el cliente entienda: "cotizado sin traforos (huecos para bacha o anafe)". Lectura de quien escribió esto, sin confirmar: vale para toda cotización donde no se sumó ningún hueco; la que va conservadora, con bacha y anafe, sigue sin decir qué incluye.
- **Cocina de pie no es anafe:** entre dos piezas con una cocina de pie no hay piedra ni traforo.
- **Departamento:** preguntar por ascensor; la subida por escalera se cobra aparte.
- **Si la pileta la compra con nosotros**, se suma aparte.
- **Sin nombre**, el mensaje arranca "Hola, buen día".
- **Showroom**, si preguntan dónde estamos: Av. Juan B. Alberdi 3575, CABA. Lunes a viernes de 9 a 17, sábados de 9 a 13.

## Si el cliente todavía no pasó nada

Se manda la primera respuesta de `flow.md` (sección 2, "Formato vigente de la primera respuesta"): la vieja confiable, sin los puntos que el cliente ya haya contestado. Los dos catálogos y la guía de tres líneas de materiales van después, si dice que no sabe qué material.

## Sin confirmar

- Dar un precio de referencia en un color popular cuando el cliente nombra una marca sin color (se hizo una vez con Silestone, después de la regla "sin color, sin número"; el dueño no dijo nada).
- La línea con la conversión al dólar oficial.
- Regrueso de 15 cm en el frente y el lateral en una mesada de baño con bacha armada. El dueño lo pidió así en una cotización del 25/11/2026 (en la calculadora: Baño, "Frente + 1 lat", 15 cm); no dijo si vale para todas.

## Lo que nunca va al repo

Nombres, teléfonos ni chats de clientes. Este doc se armó con conversaciones reales y no cita ninguna.
