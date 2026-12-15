# El plazo de entrega, también desde el tablero

**Fecha:** 15/12/2026
**Quién decide:** el dueño
**Estado:** hecho a pedido del dueño. Varios detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

"Es importante que desde el tablero, de forma sincronizada con calendario y relación contrato, pueda definir un plazo de entrega. Por supuesto, primero obedece a los 20 días de la medición como siempre, o sea no hay que cambiar nada, solo poder definir el plazo también desde el tablero. Revisá cómo funciona actualmente. 3.º: si es retira la ficha, no debe pedirte poner los instaladores."

Y enseguida: "Claro, porque el plazo funciona también como un vencimiento manual que debe estar habilitado, un vencimiento sobreescribiente."

Más tarde ese día, mientras se terminaba: "En tablero en cualquier etapa debo poder modificar el plazo de entrega, que es eso que hablamos de que sobrescribe siempre y cuando se ponga; si no, se obedecen los 20 días como ya está." Y: "O sea, no hay que inventar nada."

Al recibirlo: "El plazo de entrega/vencimiento ordena el orden, ¿no?". Sí, y no hubo que cambiar nada: ver `orden.js` en "Knowns".

Y enseguida: "Que haya un nuevo plazo reprogramado no debe invisibilizar su plazo vencido o no real." La primera lectura fue que la reprogramada siguiera contando como vencida, y el dueño la corrigió antes de que se entregara nada: "No, a ver: se puede reprogramar algo vencido o algo no vencido". Después: "Sí, exacto. Pero ojo, no es algo que se deba sobrepensar. Si algo vencía el 21 y antes de ese 21 reprogramo, listo, queda como quedaban los plazos nuevos; lo que te mencioné es en alguna parte que no moleste se pueda visualizar su vencimiento original." Y: "No estoy pidiendo una nueva feature o algo complejo; siempre la simplicidad y conveniencia debe reinar." Ver "El vencimiento original, a la vista", abajo.

## Cómo funcionaba

- **El plazo ya era un solo dato:** el `plazo` de la ficha. El día puesto a mano pisa al plazo normal, que es medición + 20 días corridos. Lo escribían dos pantallas con la misma acción (`tablero.php`, `plazo`):
  - la ventana de la ficha del calendario;
  - la ventana del contrato, desde el 9/12/2026.
- **En el tablero solo lo tenía la que se retira,** con su tilde "Plazo de entrega" de Por medir. Las demás fichas mostraban el plazo ("Entrega estimada: semana del …", "Vence el …", "Plazo vencido el …"), pero para cambiarlo había que ir al calendario.
- **El servidor ya aceptaba el plazo de cualquier ficha desde el tablero** (permiso `tablero_operar`: Administrador y Operador). Faltaba la pantalla.
- **La que se retira ya no pedía instaladores en ningún lado.**
  - El tilde "Instaladores" no está entre sus tildes desde el 4/12/2026.
  - Desde el 9/12/2026 tampoco se muestran los que tenía cargados de antes.
  - Se comprobó otra vez, con una prueba nueva (abajo). No hubo que cambiar nada.

## Cómo quedó

- **El plazo se define desde el tablero en cualquier ficha,** con dos puertas:
  - **"Plazo de entrega", en los tres puntitos.** Va con un ícono de calendario, primero entre las acciones, antes de "Imprimir plano" e "Ir al calendario". Una sola raya arriba separa las acciones de lo que se copia. Sirve también para una ficha que todavía no se midió y no tiene renglón de entrega.
  - **Tocando el renglón de la entrega** de la ficha abierta ("Entrega estimada…", "Vence el…", "Plazo vencido el…"). Se ve igual que antes; en la computadora, al pasar el mouse, se subraya.
  - En la que se retira sigue estando, además, su tilde.
- **La ventana es la del calendario.**
  - Pregunta "¿Hasta qué día tiene que estar entregada?".
  - El campo trae el plazo que tiene hoy, el normal o el puesto a mano.
  - Debajo dice lo mismo que el calendario: "Plazo normal: jue 24/12 (20 días corridos desde la medición)." Si todavía no se midió: "Todavía no se midió: el plazo normal se calcula al medir (20 días corridos). Si se mide el jue 17/12, vence el mié 06/01."
  - Con un día distinto del normal aparece "Volver al plazo normal".
  - Cierra con "Es el mismo plazo que se ve en el calendario y en el contrato."
- **La regla de siempre.**
  - Un día distinto del normal queda puesto a mano y pisa al normal: la ficha dice "· plazo modificado", o "Vence el …" si está cerca.
  - Vacío, o justo el día normal, vuelve al normal y no queda nada a mano. Esta regla también la aplica el servidor.
  - Una vencida se reprograma poniéndole un día nuevo: deja de decir "Plazo vencido".
- **La que se retira no cambió:** abre su ventana de siempre, que propone 12 días. Solo se le sumó "y en el contrato" al texto.
- **Es el mismo dato en las tres pantallas.**
  - Probado en las dos direcciones: lo que se pone en el tablero lo muestran el calendario y el contrato, y lo que se pone en el contrato lo muestra el tablero.
  - El calendario sigue sin leer nada de contratos.
- **Quién y dónde no.**
  - Lo tienen el Administrador y el Operador. Planos y bacha no: el renglón sigue siendo texto, el menú no lo ofrece y el servidor no se lo acepta.
  - **En cualquier etapa** (dueño, más tarde ese día). La primera versión lo dejaba afuera de Por archivar; ahora lo tiene también ahí. En Por archivar la ficha no muestra el renglón de la entrega (eso no cambió), así que la puerta es el menú.
  - En la ficha que abre el calendario no hay otra puerta: ahí el plazo tiene su campo al lado.
- **El servidor no cambió.** Todo está en `tablero.php` (la página): `plazoDe()`, `previsto()`, `pedirPlazo()` y `plazoEnMenu()`.
- **El texto de la ventana está tres veces:** `plazoDe()` en `tablero.php`, en `calendario.php` y en `relacion-contrato.php` (esta última no dice el día previsto de una que no se midió). Si se toca uno, se tocan los tres. La prueba `plazo-t.js` compara el del tablero con el del calendario, ficha por ficha.

## El vencimiento original, a la vista

- **Reprogramar sigue como estaba:** el plazo nuevo ordena la cola, dice si vence o está vencida y entra en el aviso de arriba y en el filtro. No se cambió nada de eso.
- **Lo único nuevo:** con el plazo reprogramado, la ficha abierta del tablero dice, debajo del renglón de la entrega, "Vencimiento original: jue 24/12". Va en gris y en la letra chica de los otros datos de la ficha, y no se toca.
- **El original es el plazo normal** (medición + 20 días corridos), que el servidor ya le mandaba a la página (`limite_auto`). No se guarda nada nuevo y el servidor no cambió.
- **Dónde no sale:**
  - en la ficha cerrada;
  - en la que se retira, cuyo plazo es siempre puesto a mano;
  - en una sin medir, que no tiene plazo normal;
  - en Por archivar, que no tiene renglón de entrega;
  - en la ficha que abre el calendario, porque al lado ya dice "Plazo normal: …" (igual que la ventana del contrato y la del plazo del tablero).

## Lo que se encontró al hacerlo

- **La ventana de la que se retira no movía la semana de la ficha al guardar** hasta que el tablero volvía a leer los datos, una fracción de segundo después. Se arregló de paso: ahora la mueve en el momento, como la nueva.
- **En tablet y celular, un link escondido de una ventana del tablero se habría visto igual,** como le pasó al calendario el 9/12/2026. Lo que lo agranda para el dedo le gana al atributo que lo esconde. "Volver al plazo normal" lleva la regla que lo esconde de verdad (`.modal .lnk[hidden]`). La prueba lo mira en los dos tamaños.
- **Tres comentarios quedaron viejos y no se tocaron,** para no subir tres archivos más por un comentario:
  - el de la acción `plazo` en `calculadora/api/tablero.php` todavía dice que en el tablero la usa solo el tilde de la que se retira;
  - los de `plazoDe()` en `calendario.php` y en `relacion-contrato.php` todavía dicen que el texto está dos veces ("si se toca una, se toca la otra").
  Se corrigen la próxima vez que se toque cada archivo. Lo que vale es lo de este log, `tablero-obras.md` y `CLAUDE.md`: el tablero lo usa en cualquier ficha y el texto está tres veces.

## Lo que eligió quien lo hizo

1. **Las dos puertas en el tablero:** "Plazo de entrega" en los tres puntitos y el renglón de la entrega, que se toca. No se sumó nada a la vista de la ficha.
2. **Que el renglón se vea igual que antes,** sin marco ni color. En la computadora solo se subraya al pasar el mouse. En el celular no tiene ninguna señal de que se toca: la puerta que se ve es la del menú.
3. **Dónde va en el menú:** primero entre las acciones, con un ícono de calendario.
4. ~~Que no se ofrezca en Por archivar.~~ **Lo decidió el dueño: en cualquier etapa.** Se lo habilitó también en Por archivar.
5. **Que en la ficha que abre el calendario no haya otra puerta.**
6. **El texto de la ventana:** la pregunta "¿Hasta qué día tiene que estar entregada?", lo de debajo copiado del calendario y "Es el mismo plazo que se ve en el calendario y en el contrato". También se le sumó "y en el contrato" al texto de la ventana de la que se retira.
7. **Que no pida confirmación,** como en el calendario y en el contrato. El plazo no es uno de los cinco datos que la ficha comparte con su contrato (regla del 11/12/2026).
8. **"Volver al plazo normal" en gris,** como en el calendario, y no en rojo como los links que borran algo en el tablero.
9. **Que se pueda poner un día que ya pasó,** como en el calendario y en el contrato: el campo no se frena.

Del vencimiento original:

10. **Qué dice:** "Vencimiento original: jue 24/12", con las palabras del dueño. Las ventanas del plazo (tablero, calendario y contrato) dicen "Plazo normal": es el mismo día.
11. **Dónde:** debajo del renglón de la entrega, en la ficha abierta del tablero, y en ningún otro lado: ni la ficha cerrada, ni el Exportar.
12. **Cómo se ve:** gris, en la letra chica de los datos de la ficha ("Bacha … · Midió: …"), a 2 px del renglón de la entrega. Sin color, tampoco rojo cuando el original ya pasó: el rojo dice atraso y la ficha reprogramada ya no está atrasada.
13. **Que no salga en la ficha que abre el calendario,** donde ya lo dice "Plazo normal", al lado del campo.
14. **Que el original sea siempre el de los 20 días:** reprogramada dos veces, no dice el primer día puesto a mano. El sistema no lo guarda, y guardarlo sería un dato nuevo.
15. **Que la que se retira no lo tenga:** su plazo es siempre puesto a mano y no tiene uno original.

## Knowns

- **`plazo-t.js`, 79 comprobaciones, en computadora, tablet y celular** (74 en la primera entrega; ahora Por archivar tiene seis en lugar de una):
  - el menú: dónde va, la raya y el nombre del botón;
  - la ventana con el plazo normal, con uno a mano y sin medir;
  - "Volver al plazo normal", que aparece, se esconde de verdad y vuelve a los 20 días;
  - que el día normal escrito a mano no guarda nada;
  - el campo vacío;
  - la vencida reprogramada;
  - la sincronía con el calendario y con el contrato, en las dos direcciones;
  - la que se retira, desde el menú y desde su tilde;
  - Por archivar: que lo ofrece, guarda el día y vuelve al normal;
  - los tres roles;
  - la ficha que abre el calendario;
  - que el renglón como botón mide y se ve igual que el texto de antes;
  - el contraste del link en claro y oscuro (4,5:1 o más);
  - que `plazoDe()` dice lo mismo en el tablero y en el calendario para cada ficha del banco.
- **`ret-inst.js`, 30 comprobaciones.** Una ficha que se retira, en Por instalar y con instaladores cargados de antes, no pide ni muestra instaladores:
  - en el tablero, en computadora, tablet y celular;
  - en la ventana de la ficha del calendario;
  - en el Cronograma.
  La que no se retira, de testigo, sí los pide.
- **`orden.js`, 11 comprobaciones: el plazo puesto a mano ordena la cola como el normal.** Se puso cada plazo desde los tres puntitos, como lo haría el dueño:
  - en Por cortar, uno más corto pasa la ficha a la semana de ese día, adelante de la que antes iba primero; "Volver al plazo normal" la devuelve; uno más largo la manda a una semana nueva, al final;
  - dentro de la semana manda el color, como siempre: con un plazo un día antes que la Dekton de esa semana, la Blanco Puro quedó detrás, pegada a la Blanco Puro de la semana siguiente;
  - en Por fabricar, una vencida con un día nuevo pasa a esa semana y deja de contar como vencida;
  - en Por instalar, el plazo no movió nada: ahí la cola la ordena el turno. (Más tarde ese día, a pedido del dueño, el plazo pasó a ordenar Por instalar a igual turno y entre las que no tienen turno: `2026-12-15-por-instalar-tambien-por-vencimiento.md`. La ficha de esa prueba tiene turno, así que sigue sin moverse.)
- **`orig.js`, 46 comprobaciones: el vencimiento original.** Con los plazos puestos desde los tres puntitos:
  - al empezar, la línea sale justo en las fichas reprogramadas (en el banco, ninguna);
  - reprogramada a un día más lejano, el renglón de la entrega dice lo de siempre, con su forma de siempre, y debajo va "Vencimiento original: jue 24/12", fuera del botón, gris, chica y en un renglón;
  - más corta, el renglón avisa en ámbar como siempre y la línea sigue gris;
  - una vencida reprogramada deja de contar como vencida y la línea dice "sáb 28/11", en gris;
  - "Volver al plazo normal" la saca;
  - no sale en la ficha cerrada, en la que se retira, en una sin medir, en Por archivar ni en la ficha del calendario, cuya ventana dice "Plazo normal: jue 24/12";
  - tablet parada y acostada y celular: un renglón, adentro de la ficha, sin corrimiento de costado;
  - contraste: 5,35 a 1 en claro y 5,50 a 1 en oscuro.
- **Regresión completa:** ver "Resultado de la regresión", abajo.

## Known unknowns

- **Si el dueño vio en alguna ficha que se le pedían instaladores a una que se retira.** Si fue así, lo más probable es que esa ficha no sepa que se retira. "Se retira" se marca en su contrato y viaja a la ficha al guardarlo, al cargarla en Por medir, al enlazarla y al abrir Relación-Contrato. Hace falta la captura de esa ficha.
- **Si prefiere una sola puerta** (solo el menú o solo el renglón).
- **Si la línea del original le alcanza donde está,** o la quiere también en otro lado (la ficha cerrada, el calendario, el contrato).

## Unknown unknowns

- **Que en el celular se toque el renglón sin querer.** Se abre la ventana y "Cancelar" la cierra sin guardar nada.
- **Que alguien prometa una fecha al cliente desde el tablero sin mirar la cola del taller.** El campo no comprueba nada, igual que en el calendario y en el contrato.

## Resultado de la regresión

**La corrida completa** se hizo con el tablero de la primera entrega (commit `f2edc8a`) y se comparó con la del 14/12/2026 (los tres arreglos del barrido).

- **Iguales a esa corrida, sin ninguna falla:**
  - piezas-t, 1.887; resumen-t, 10.359; filtros-t, 989 (dos veces);
  - contraste2, 324; pulido-t, 288; plata-t1, 87; plata-t2, 60; plata-t3, 65;
  - mide3, 225; marco-t, 60; lupa-t, 922;
  - datos-api, 48; datos-tab, 75; datos-rc, 59; datos-mide, 306;
  - barra-flujo, 21; plata-mide, 1.022; coh-t, 5.072; igual-pub, 296;
  - arreglos, 45; sena-pesos, 43; editar-pago, 57; dólar del navegador, 21; barrido-arr, 276;
  - tab-sena-ph, 44; ret-inst, 30.
- **igual-t: 64 bien y 1 mal, las dos veces.** Es la misma que daba el 14/12, también con el código de antes: "contrato nuevo con seña en pesos, en efectivo: queda guardado lo mismo". Compara contra la página publicada antes de que la seña en pesos llevara su dólar, así que no tiene que ver con el tablero.
- **plazo-t** ya traía las comprobaciones de "en cualquier etapa" y el código todavía no. Falló donde tenía que fallar, en Por archivar.

**Con el código final** (commit `847d571`: en cualquier etapa, e "Ir a Relación-Contrato") se volvieron a correr las pruebas nuevas y todas las de la regresión que abren el tablero o le escriben. Ninguna falló:

- plazo-t, 79 (con Por archivar); ret-inst, 30; ir-rc, 59;
- tab-sena-ph, 44; datos-api, 48; datos-tab, 75; datos-rc, 59; datos-mide, 306;
- plata-t3, 65; arreglos, 45; sena-pesos, 43.

**Con el vencimiento original** (commit `b539b7e`) se corrieron la prueba nueva, la del orden y todas las que abren el tablero o le escriben, más filtros e igual. Ninguna falló por el cambio:

- orig, 46; orden, 11; plazo-t, 79; ret-inst, 30; ir-rc, 59;
- tab-sena-ph, 44; datos-api, 48; datos-tab, 75; datos-rc, 59; datos-mide, 306;
- filtros-t, 989;
- igual-t, 64 bien y 1 mal: la misma falla, letra por letra, que antes del cambio (ver arriba).
