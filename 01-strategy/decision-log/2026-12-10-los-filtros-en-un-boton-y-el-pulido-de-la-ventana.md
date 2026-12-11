# Los filtros en un solo botón, y los microdetalles de la ventana del contrato

**Fecha:** 10/12/2026
**Quién decide:** el dueño
**Estado:** hecho. La primera versión de los filtros cambiaba también las cajas de los totales y el dueño la frenó: está contado abajo. Varios detalles los eligió quien lo hizo: están numerados.

## Qué dijo el dueño

Sobre la parte de arriba de Relación-Contrato, con una captura: "Podemos repensar la estética y organización de esta parte de esta sección. Quiero algo menos saturado. Prefiero que los filtros estén en algo desplegable o algo moderno que se te ocurra. La idea no es quitar información sino trabajar en una estética hermosa, simple, ordenada, organizada y que no abrume."

Mientras se hacía, vio una imagen de la primera versión y escribió: "Cuidado, esto no es estética. Si es así preferiría la forma anterior con la actualización de la estética de los filtros. No quiero entrometerme en tu proceso, pero tomalo en cuenta." Y: "A menos que el resultado final, el cual me apresuré de no ver, sea mucho mejor."

Y sobre la ventana del contrato: "Trabajá en los microdetalles estéticos y de diseño de las fichas del cliente, aprovechando."

## Cómo estaba

Arriba de la planilla había una fila de hasta nueve botones, cada uno con su cantidad (Todos, Con saldo, Pagados, Completos, Sin cargar al tablero, Sin verificar, Sin N°, Sin turno, Seña distinta), y al final dos desplegables (Etapa y Procedencia). Todo a la vista siempre, se usara o no.

## Lo que se probó primero y no va

La primera versión rehacía toda la parte de arriba: sacaba las cinco cajas de los totales y ponía los números en un renglón, sin cajas. El dueño la frenó al ver la imagen. **Las cajas volvieron exactamente como estaban.** De esa versión quedó una regla: la forma de la franja de totales no se cambia sin preguntarle.

## Qué se hizo

**Los filtros.** Un botón, "Filtros", abre un panel con las mismas opciones y las mismas cantidades, en tres columnas: Mostrar, Etapa y Procedencia. Lo que está puesto queda a la vista al lado del botón, en pastillas oscuras que se sacan con un toque. En el celular el panel sube desde abajo. Qué filtra cada cosa no cambió.

**La ventana del contrato.** Se repasó entera, midiendo: el alto de todos los campos y botones, dónde empieza el texto en cada tipo de campo, la flecha de los desplegables, el contraste del texto de ejemplo, las rayas que separan, lo que termina en el borde derecho, el pie, la cabecera en el celular y el modo oscuro.

El detalle está en `04-operations/relacion-contrato.md`: "Los filtros, en un solo botón" y "Los microdetalles de la ventana del contrato". Cambió un solo archivo: `site/public_html/presupuestos/relacion-contrato.php`. El servidor no se tocó.

## Reglas que se respetan

- **No se quitó información.** Las opciones, las cantidades y los números de arriba son los mismos.
- **El diseño del sistema (19 y 20/11/2026):** el color dice una sola cosa; lo normal no se repite; todo texto llega a 4,5:1, medido en claro y oscuro; lo que separa se ve y se mide; un control nuevo se mide antes de entregarlo.
- **Los totales de arriba siguen solo a la procedencia** (6/12/2026).
- **Listas cerradas:** las procedencias y las etapas salen de donde salían.

## Lo que eligió quien lo hizo

De los filtros:

1. **Un panel con tres columnas,** y no tres desplegables separados.
2. **Elegir una opción no cierra el panel:** se pueden combinar las tres columnas y la planilla cambia con cada toque.
3. **Lo que está puesto va en pastillas oscuras, con su ×,** y al lado dice cuántos quedan ("7 de 17"). Con dos o más aparece "Quitar filtros".
4. **Sin filtros puestos no hay nada prendido:** lo normal no se dice.
5. **El panel se cierra con su botón, con Escape o tocando afuera,** y el toque de afuera sigue su camino (si fue sobre un contrato, lo abre).
6. **En el celular sube desde abajo, con "Ver N contratos" para cerrarlo.**
7. **Con el teclado:** las flechas pasan de opción y de columna; Inicio y Fin, a la primera y a la última.
8. **La cantidad de lo que falta sigue en ámbar** y una opción sin contratos queda apagada, como antes.

De la ventana:

9. **Todos los campos y los botones de opción miden 45 px** (46 en tablet y celular).
10. **Los desplegables llevan una flecha propia,** igual en todos los navegadores.
11. **El texto de ejemplo va en el gris de la casa** (`--text3`).
12. **La pastilla de la etapa mide lo que mide su texto.**
13. **En el celular, el nombre y la etapa van en un renglón,** y el renglón del N° se corta entre un dato y otro.
14. **Lo que no se tocó, a propósito:** las dos formas de botón (pastilla para una acción, rectángulo para una opción), el borde de los campos y el triángulo del "Historial".

## Knowns

- **Los filtros dan lo mismo que la página publicada.** Las dos páginas, puestas al lado, con los mismos datos: 840 combinaciones de filtro, etapa y procedencia (tres meses, la búsqueda, el Operador y el celular). Mismos contratos, mismo orden, mismos totales, mismo pie y mismas cantidades. "Exportar" baja el mismo archivo. En total, 989 comprobaciones, todas bien.
- La ventana, medida: 308 comprobaciones en diez pantallas (cuatro anchos de computadora, tablet parada y acostada, dos celulares, y oscuro en computadora y celular); los renglones de campos en siete anchos (221); el contraste de cada texto, en claro y oscuro (251).
- Todo con datos ficticios.

## Known unknowns

- Si el dueño prefiere que el panel se cierre al elegir.
- Cómo se ven la flecha propia de los desplegables y el ajuste de las fechas en el Safari del iPhone y en Firefox: acá solo hay Chromium. La flecha es estándar; el ajuste de la fecha es propio de Chrome y Safari, y en Firefox ese campo queda como lo dibuja Firefox.

## Unknown unknowns

- **La regresión completa del sistema (90 pruebas) no se corrió.** Ese banco de pruebas vivía en la máquina de la sesión anterior y se perdió cuando la sesión cambió de máquina. Estos cambios están cubiertos por pruebas nuevas, hechas para ellos, y por la comparación contra la página publicada.
- El bloque de deploy no se pudo probar pegándolo: acá no hay PowerShell ni un FTP de prueba.

## Sigue

El 11/12/2026 el dueño pidió una pasada más: respiros, separaciones y orden, en la página y en la ventana. Está en `2026-12-11-respiros-separaciones-y-orden.md`.
