---
fecha: 2026-12-06
tema: En Relación-Contrato, los clientes de Publicidad/Página llevan el nombre resaltado
status: decidido (dueño). Eligió el nombre resaltado entre cinco propuestas, después de descartar el rombo de la primera entrega
---

# El distintivo de Publicidad

## Qué pidió el dueño (6/12/2026)

Venía de contar a mano, contra WhatsApp, cuántos contratos de noviembre habían llegado por publicidad, y de pedir que los totales de Relación-Contrato siguieran al filtro de procedencia. Con eso a la vista:

"A los clientes que son publicidad, ¿se les puede poner un distintivo a la izquierda de su nombre? Algo sutil."

## Primera entrega: un rombo gris, que no lo convenció

Se entregó un rombo gris de 8 px colgado a la izquierda del nombre, en el espacio entre columnas, y se le mostraron dos alternativas (una letra "P" y un megáfono). Quedó subido y con su bloque de deploy.

Lo vio y contestó: "No me convenció lo del rombo. Sin saturar, ¿se te ocurre algo? Dame varias propuestas antes de aplicar."

## Las cinco propuestas, y la que eligió

Se le mandaron en una imagen, dibujadas sobre la misma planilla, sin aplicar ninguna:

1. **Rótulo debajo del nombre.** "PUBLICIDAD", chico y gris, delante del teléfono.
2. **Nombre resaltado.** Un fondo suave detrás del nombre, como con un resaltador. Sin palabras.
3. **Barrita al costado.** Una raya fina a la izquierda del nombre.
4. **Debajo del N°.** "Publicidad" debajo del número de contrato. Estira 9 px el renglón que además tiene "ctto".
5. **Etiqueta al lado del nombre.** "PUBLI" después del nombre, antes del sello.

Quien lo hizo recomendó la 1, porque se entiende sin acordarse de qué significa un signo. **El dueño eligió la 2: "aplica la 2".**

Se dibujaron y se descartaron antes de mostrarlas: una etiqueta antes del nombre (corre el nombre solo en esos renglones), el renglón entero con fondo (carga mucho y se confunde con el del mouse) y un subrayado de resaltador (parece un link).

## Cómo quedó

- **Qué es:** el nombre del cliente con un fondo suave detrás, de bordes redondeados. El fondo sobresale 6 px a los costados y 2 px arriba y abajo.
- **Quién lo lleva:** los contratos con procedencia Publicidad/Página, también los cargados con un nombre de antes del 20/11 ("Publicación", "Publicación/WhatsApp", "Publicación/Alberdi"), que el servidor ya traduce. **Alberdi no lleva nada**, y el contrato sin procedencia tampoco.
- **El nombre no se corre.** Todos los nombres siguen empezando en la misma línea; el fondo es el que sobresale.
- **En tablet y celular** (tarjetas) va igual. La tarjeta lo sigue diciendo con palabras debajo del nombre ("Publicidad/Página"), como antes.
- **Al pasar el mouse** dice "Procedencia: Publicidad/Página". Es un signo, y el globo lo explica (regla 7 del barrido de diseño).
- **Dónde no va:** en la ventana del contrato (ahí la procedencia está en su campo), en el tablero ni en el calendario, que no leen la procedencia.
- **Con el filtro de procedencia** no cambia: en "Alberdi" no queda ninguno; en "Publicidad/Página" van todos.
- **El color** es `--pub`: el dorado de la marca (`#C4A77D`) muy aguado, al 26 % en claro y al 18 % en oscuro. El fondo del renglón bajo el mouse usa el mismo dorado al 10 % y al 12 %: por eso el resaltado va más fuerte, para que se siga viendo con el mouse encima.

Un solo lugar: `PROC_PUB`, `--pub` y las reglas `.pub` y `.f-nom.de-pub` en `site/public_html/presupuestos/relacion-contrato.php`. El servidor no cambió.

### Por qué la caja del nombre crece hacia afuera

El nombre corta con puntos suspensivos cuando no entra, y eso recorta todo lo que sobresale de su caja. Para que el fondo se vea entero, en los renglones de Publicidad la caja del nombre crece 6 px a la izquierda y 2 px arriba y abajo, con margen negativo: el texto queda donde estaba y el renglón mide lo mismo. La prueba compara todas las cajas del renglón con el resaltado puesto y sacado, y da igual.

## Lo que eligió quien lo hizo

El dueño eligió la propuesta viendo la imagen en claro, en computadora. No vio ni dijo:

- **Cuánto se nota en oscuro** (18 % del dorado). Se eligió para que se distinga un poco más que en claro, porque sobre fondo oscuro un tinte suave se pierde.
- **Que al pasar el mouse diga "Procedencia: Publicidad/Página"**, y que no vaya en la ventana del contrato.
- **Cómo queda en el celular.** Se le dijo que se adaptaba "con la misma idea" y se le mandó la foto con la entrega.

## Knowns

Medido con un programa sobre la foto de cada renglón (`rcpubmarca.js`, 84 comprobaciones), en computadora (1920, 1440, 1349, 1199 y 1100 px), tablet (1099, 820 y 640 px) y celular (390 y 320 px), en claro y oscuro:

- **El nombre se lee sobre el resaltado:** 14,58:1 en claro y 11,8:1 en oscuro (el piso es 4,5:1).
- **El resaltado se distingue del renglón:** 1,21:1 en claro y 1,37:1 en oscuro. Con el mouse sobre el renglón, 1,2:1 y 1,4:1.
- **Se ve entero:** el fondo pintado llega a los cuatro bordes de su caja, en todos los anchos. Sin la regla que agranda la caja, la prueba falla (probado).
- **Tamaño:** 23 px de alto en la planilla (19 de la letra, más 2 y 2) y 26 px en la tarjeta, donde la letra es más grande. Sobresale 6 px a cada lado.
- **El nombre no se mueve:** los ocho nombres de la prueba empiezan en la misma línea, debajo de "Cliente", resaltados o no. Comparado con el resaltado sacado, ninguna caja de ningún renglón cambia de lugar ni de tamaño.
- **Lo escrito en la columna del N° queda lejos:** 25 px o más con un N° de cuatro cifras y su "?"; 11 px o más con el más largo ("2061-2 ?") en la planilla más angosta.
- **Un nombre que no entra** se corta con puntos suspensivos como antes, y su resaltado termina en el borde de la celda: no pisa el material.
- **La letra queda siempre igual adentro del fondo:** corrida la planilla de a 1/8 de píxel, el aire arriba va de 6,81 a 6,87 px y abajo de 6 a 6,07.
- **En la tarjeta** queda a 11 px del borde.
- **La regresión completa** dio igual que la corrida anterior en las 70 pruebas que ya existían.
- **La prueba no depende de la tipografía.** Con el reloj de la regresión la letra de Google no carga y el navegador usa otra: el fondo mide 20 px de alto en lugar de 23. Por eso el alto se compara contra lo que mide el renglón de la letra más 2 y 2, y no contra un número fijo. Pasa con los dos relojes.

### Lo que se aprendió con el rombo: un signo al lado de un texto sube en píxeles enteros

La primera versión del rombo lo ponía con una altura en decimales (`.37em`, la mitad de la mayúscula). Medido en un monitor común, en 4 de 18 renglones quedaba 1 px más alto que en los demás. El navegador redondea a píxeles enteros, por separado, dónde pinta las letras y dónde pinta una caja; cuando la línea de base del renglón caía entre ,50 y ,68 de píxel, las letras se redondeaban para un lado y el rombo para el otro. Con un número entero (2 px desde la línea de base) los dos redondeos caen siempre del mismo lado.

El resaltado no tiene ese problema: es el fondo del propio texto. Vale para cualquier signo nuevo que se ponga al lado de un texto en el sistema.

## Known unknowns

- **Si en el monitor del dueño se nota lo suficiente.** 1,21:1 es suave a propósito. Si lo ve poco, se sube el porcentaje de `--pub` y se vuelve a medir.
- **Si los operadores lo entienden sin que se les diga.** En la computadora lo explica el globo; en el celular, el texto de la tarjeta. No se probó con quienes lo usan.
- **Cómo se ve fuera de Chrome.** Las pruebas corren en Chromium. No se midió en Safari ni en Firefox.
- **Si el resaltado y el sello de verificado se confunden.** Son de la misma familia de color (el dorado de la marca): uno es un fondo aguado, el otro un sello oscuro al lado del nombre. No se le preguntó a nadie.
- **Cuántos contratos tienen la procedencia bien puesta.** El resaltado muestra lo cargado. En el exportado de noviembre del 6/12 los 17 que el dueño contó por WhatsApp ya figuraban como Publicidad/Página.

## Unknown unknowns

- Con el resaltado a la vista, la procedencia pasa a ser un dato que se mira todos los días. Si se la empieza a usar para decidir a quién se atiende primero, deja de ser un dato de dónde llegó el cliente.
- Hoy los de Publicidad son un tercio del mes. Si pasan a ser la mayoría, lo resaltado deja de ser la excepción y la planilla se carga: habría que mirar de nuevo a quién se marca.
- Si algún día hay una tercera procedencia, un solo distintivo no alcanza: habría que decidir si cada una lleva el suyo o si la procedencia pasa a ser una columna.
