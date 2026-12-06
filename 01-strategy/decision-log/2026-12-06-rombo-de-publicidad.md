---
fecha: 2026-12-06
tema: En Relación-Contrato, los clientes de Publicidad/Página llevan un rombo gris a la izquierda del nombre
status: decidido (dueño) que haya un distintivo y dónde va; la forma, el tamaño y el color los eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# El rombo de Publicidad

## Qué pidió el dueño (6/12/2026)

Venía de contar a mano, contra WhatsApp, cuántos contratos de noviembre habían llegado por publicidad, y de pedir que los totales de Relación-Contrato siguieran al filtro de procedencia. Con eso a la vista:

"A los clientes que son publicidad, ¿se les puede poner un distintivo a la izquierda de su nombre? Algo sutil."

## Cómo quedó

- **Qué es:** un rombo gris de 8 px de punta a punta, a la izquierda del nombre del cliente. Solo en los contratos con procedencia Publicidad/Página (también los cargados con un nombre de antes del 20/11: "Publicación", "Publicación/WhatsApp", "Publicación/Alberdi", que el servidor ya traduce).
- **Alberdi no lleva nada**, y el contrato sin procedencia tampoco. Lo que no hay queda en blanco.
- **El nombre no se corre.** El rombo cuelga en el espacio entre la columna del N° y la del cliente. Todos los nombres siguen empezando en la misma línea, y los rombos hacen su propia columna.
- **En tablet y celular** (tarjetas) va en el margen izquierdo de la tarjeta, al lado del nombre. La tarjeta lo sigue diciendo con palabras debajo del nombre ("Publicidad/Página"), como antes.
- **Qué dice al pasar el mouse:** "Procedencia: Publicidad/Página". Es un signo, y el globo lo explica (regla 7 del barrido de diseño: quedan los globos que explican un signo).
- **Dónde no va:** en la ventana del contrato (ahí la procedencia está en su campo), en el tablero ni en el calendario, que no leen la procedencia.
- **Con el filtro de procedencia** no cambia: en "Alberdi" no queda ninguno; en "Publicidad/Página" lo llevan todos los renglones.

Un solo lugar: `PROC_PUB` y la clase `.pub` en `site/public_html/presupuestos/relacion-contrato.php`. El servidor no cambió.

## Por qué así (releído el barrido de diseño del 19/11)

- **Rombo y no punto.** En esa planilla el punto ya dice dos cosas: la etapa (dentro de su pastilla) y que el contrato tiene una nota (después del nombre, en pantallas donde no entra la columna de notas). Un tercer punto no se distinguiría.
- **Gris y no un color.** El color dice una sola cosa cada vez: la etapa tiñe, rojo es atraso o freno, ámbar pide una acción, verde es hecho o cobrado, y el dorado es el sello de verificado. De dónde llegó el cliente no es ninguna de esas. Es el gris del texto secundario (`--text3`): no se sumó un color.
- **Colgado en el margen y no adentro del nombre.** Adentro corría el nombre unos 14 px solo en esos renglones, y la columna de nombres quedaba dentada. "El patrón lo hacen columnas que se ven."
- **Solo los de Publicidad.** Son la minoría (17 de 50 en noviembre, contados por el dueño). Marcar los dos repetiría lo normal en cada renglón.

## Lo que eligió quien lo hizo

El dueño pidió un distintivo sutil a la izquierda del nombre. No dijo cuál. Con la primera entrega se le mostraron tres, en una imagen, sobre la misma planilla:

1. **Rombo** (el que quedó puesto).
2. **Letra "P"**, gris y chica. Se entiende sin explicar; es una letra más en cada renglón.
3. **Megáfono.** El más explícito y el que más se nota; a 13 px queda más justo contra el N°.

Hasta que conteste, no dar el rombo por decidido. Cambiar de uno a otro es tocar la regla `.pub::after`.

También lo eligió quien lo hizo: que diga "Procedencia: Publicidad/Página" al pasar el mouse, y que no vaya en la ventana del contrato.

## Knowns

Medido con un programa sobre la foto de cada renglón (`rcpubmarca.js`, 68 comprobaciones), en computadora (1920, 1440, 1349, 1199 y 1100 px), tablet (1099, 820 y 640 px) y celular (390 y 320 px), en claro y oscuro:

- **Contraste:** 5,35:1 en claro y 5,5:1 en oscuro; 4,97:1 con el mouse sobre el renglón. Para un signo el piso es 3:1.
- **Tamaño y lugar:** 8,5 × 8,5 px; a 3,8 px del nombre. En la tarjeta, a 4,8 px del borde.
- **El nombre no se mueve:** los ocho nombres de la prueba empiezan en la misma línea, debajo de "Cliente", con rombo o sin él. Comparado con el rombo escondido, ninguna caja de ningún renglón cambia de lugar ni de tamaño.
- **Lo escrito en la columna del N° no lo toca.** Con un N° de cuatro cifras y su "?" queda a 18 px o más. El caso más justo es un N° largo con su "?" ("2061-2 ?") en una planilla de 1100 a 1199 px: 4,8 px, más lejos que el nombre (3,8).
- **Altura:** en la planilla, el centro del rombo queda a la mitad de la mayúscula del nombre (0,25 px o menos, en los 18 renglones de un mes de prueba). En la tarjeta, donde la letra es más grande, medio píxel más abajo, parejo en todas.
- **La regresión completa** dio igual que la corrida anterior en las 70 pruebas que ya existían.

### Lo que se aprendió de paso: un signo al lado de un texto sube en píxeles enteros

La primera versión ponía el rombo con una altura en decimales (`.37em`, la mitad de la mayúscula). Medido en un monitor común, en 4 de 18 renglones quedaba 1 px más alto que en los demás. El navegador redondea a píxeles enteros, por separado, dónde pinta las letras y dónde pinta una caja; cuando la línea de base del renglón caía entre ,50 y ,68 de píxel, las letras se redondeaban para abajo y el rombo para arriba.

Con un número entero (2 px desde la línea de base) los dos redondeos caen siempre del mismo lado. La prueba corre la planilla de a 1/8 de píxel y mide en las 16 posiciones; con la versión de decimales falla (probado: da de -0,91 a 0,1 px).

Vale para cualquier signo nuevo que se ponga al lado de un texto en el sistema.

## Known unknowns

- **Si el dueño lo quiere así o prefiere la "P" o el megáfono.** Se le mostraron los tres.
- **Si un rombo de 8 px es poco en su monitor.** Se midió en un monitor común y en uno de doble densidad; no se vio en el suyo.
- **Si los operadores lo entienden sin que se les diga.** En la computadora lo explica el globo; en el celular, el texto de la tarjeta. No se probó con quienes lo usan.
- **Cuántos contratos tienen la procedencia bien puesta.** El rombo muestra lo cargado. En noviembre, de los 17 que el dueño contó por WhatsApp, el sistema tenía 15 como Publicidad/Página: los otros dos seguían como Alberdi y no llevan rombo hasta que se corrijan.

## Unknown unknowns

- Con el rombo a la vista, la procedencia pasa a ser un dato que se mira todos los días. Si se la empieza a usar para decidir a quién se atiende primero, deja de ser un dato de dónde llegó el cliente.
- Si algún día hay una tercera procedencia, un solo signo no alcanza: habría que decidir si cada una lleva el suyo o si la procedencia pasa a ser una columna.
