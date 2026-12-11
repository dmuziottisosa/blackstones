# Respiros, separaciones y orden: la pasada de lupa de Relación-Contrato

**Fecha:** 11/12/2026
**Quién decide:** el dueño
**Estado:** hecho. La forma de separar las secciones de la ventana la eligió quien lo hizo y se le mostró al dueño en una imagen, junto con la publicada y otra opción: espera su respuesta. Los demás detalles que eligió quien lo hizo están numerados.

## Qué dijo el dueño

Mientras veía las imágenes del pulido del 10/12:

- "Eso: trabajá en los microdetalles, orden visual máximo, estética hermosa, cuidada hasta el último detalle, claridad, toques mínimos, secciones claras."
- "Exacto: respiros, separaciones, orden visual confortable. Pulir, microdetalles, detalles."
- "Hacé todo ese repaso a nivel Relación de Contrato y ficha."
- "En la ficha, de hecho, cuidar los microdetalles, mejorar estética de separación de secciones dentro de la ficha, sin hacerlo, como lo digo, exageradamente, sin hacer una ficha infinita tampoco. Sino cuidar ese orden y confort visual que el ojo humano pide."

"Ficha" es la ventana del contrato.

## Qué se encontró, midiendo

En la ventana del contrato:

- La raya que separa una sección de otra iba sola en su renglón, con casi el mismo aire arriba (24 px) que abajo (18). No se leía de qué lado estaba el título.
- Las cuatro cajas (el resumen, el recuadro del tablero, el de Presupuestos y el de registrar un cobro) tenían cada una su esquina, su borde y su aire. La del tablero no tenía borde.
- El pie queda fijo mientras la ventana se desliza, y no tenía raya: lo que pasaba por debajo se cortaba en el aire.
- "Factura" y "Muebles colocados", lado a lado, estaban a 12 px: se leían como una sola fila de cinco botones.
- En el celular, un total de un millón o más se partía en dos renglones: "$" arriba y el número abajo.

En la página:

- El número de "todos los meses", más chico, apoyaba 3 px más arriba que los otros cuatro.
- Las cajas de los totales empezaban a escribir 2 px más adentro que la planilla.
- "Saldo" y "Factura" se leían pegados: "$ 530.000 Sí".
- En el celular, los totales se partían por la mitad de un monto ("USD 366 + $" y abajo el número), y "Exportar" quedaba solo, a la derecha.
- En las tarjetas, la raya de adentro medía 1,19:1 (no se veía) y el renglón de debajo del nombre se cortaba ("Public…").
- **En una notebook (de 1100 a 1300 px de ancho), en un mes con dólares y pesos, los totales de arriba se cortaban con puntos suspensivos: "USD 9.900 + $ 5.160.0…".** Ya pasaba en la versión publicada. Lo encontró la prueba que se escribió para esta pasada, no el ojo.

## Qué se hizo

El detalle está en `04-operations/relacion-contrato.md`, "La pasada de lupa: respiros, separaciones y orden". En resumen:

- **Las secciones:** el título lleva su raya al costado y todo el aire va arriba (30 px; debajo, 14).
- **Las cajas, iguales**, y todo lo que tiene borde empieza a escribir en la misma línea.
- **El pie, con su raya arriba.** Entre dos columnas, 16 px.
- **Ningún monto queda cortado ni partido**, ni en la ventana ni en la página: si no entra, los números se achican juntos, apenas; si ni así, cada monto va en su renglón.
- **En la página:** los cinco números de arriba en la misma línea y alineados con la planilla; más aire arriba, parejo; 10 px más entre Saldo y Factura; en el celular, los dos botones en un renglón; en las tarjetas, la raya que se ve, el renglón que no se corta y, en la tablet, las dos del renglón del mismo alto.

Cambió un solo archivo: `site/public_html/presupuestos/relacion-contrato.php`. El servidor no se tocó.

## Reglas que se respetan

- **"Sin hacer una ficha infinita":** la ventana quedó más corta. Con lo de esta pasada, la del ejemplo mide 47 px menos de alto en computadora, 41 menos en la tablet y 60 menos en el celular. Contra la publicada, sumando el pulido del 10/12: de 2.270 px a 2.226 en computadora, de 2.309 a 2.276 en la tablet y de 3.415 a 3.098 en el celular.
- **"Sin hacerlo exageradamente":** no se sumó ningún fondo, ningún color ni ningún rótulo. Lo que separa es la misma raya de antes, en otro lugar, y aire.
- **La franja de totales no cambia de forma** (dueño, 10/12/2026). Las cinco cajas son las mismas; cambió dónde apoya y dónde empieza lo que tienen adentro.
- **Qué hace cada cosa no cambió.** Se volvió a comparar contra la página publicada: los filtros, en 840 combinaciones; lo que guarda la ventana, en trece casos.
- **El diseño del sistema (19 y 20/11/2026):** el color dice una sola cosa; todo texto llega a 4,5:1; lo que separa se ve y se mide; un control nuevo al lado de otro se mide antes de entregarlo.
- **"La idea no es sobresaturar el sistema"** (dueño, 9/12/2026).

## Lo que eligió quien lo hizo

De la ventana:

1. **El título de cada sección lleva la raya al costado**, y no arriba. Se le mostró al dueño con la publicada y con la otra opción (la raya arriba, con más aire). Si elige la otra, es un cambio de una línea.
2. **El título mide 17 px** (medía 16), para que se distinga del rótulo de un campo.
3. **30 px arriba de cada sección y 14 abajo.**
4. **Las cuatro cajas:** borde de 1 px, esquina de 6 px (la de los campos) y 12 px de aire.
5. **El pie:** la raya va de borde a borde de la ventana, con 16 px arriba de los botones y 20 abajo.
6. **16 px entre dos columnas** (eran 12).
7. **Un solo espaciado entre letras para los rótulos chicos en mayúsculas** (0,09; había 0,07 y 0,09).
8. **En el resumen de la ventana, si un monto no entra, los tres números se achican juntos**, de a medio punto, hasta 12 px; si ni así entra, se parten como antes.

De la página:

9. **En los totales, si un monto no entra, los números del mes se achican juntos**, de a medio punto, hasta 2,5 px menos (de 19 a 16,5). El de todos los meses, por su cuenta, hasta 2 px menos.
10. **Si ni así entran, cada monto va en su renglón** ("USD 9.900 +" y debajo "$ 5.160.000") en las cajas del mes, y la franja crece un renglón. Se eligió achicar primero porque, al pasar de un mes a otro, un punto menos de letra se nota menos que la planilla bajando 25 px.
11. **El "+" queda al final del primer renglón**, no al principio del segundo.
12. **El número de todos los meses se apoya en la línea de los otros midiendo**, no con un margen fijo.
13. **En el celular, el número de todos los meses mide lo mismo que los del mes** (14,5 px). Medía 16: era más grande que los del mes, por un estilo que le ganaba al otro.
14. **En el celular, "Exportar" y "+ Nuevo contrato" comparten el renglón** y los dos llegan a los bordes.
15. **En la tablet, las dos tarjetas de un renglón miden lo mismo**; el alto de más queda como aire al final de la más corta.
16. **El renglón de debajo del nombre, en la tarjeta, baja un dato entero** si no entra, y el punto que separa queda con el dato de antes. No pasa de dos renglones.
17. **"Sin N°" va en ámbar en la tarjeta**, como en la planilla.
18. **La columna "Factura" ganó 10 px**, que salieron del nombre y del material, las dos columnas que se estiran.
19. **El aire de arriba:** 22 px de la raya dorada al mes (16 en tablet y celular), 18 hasta los totales y 16 antes y después de "Filtros".
20. **Las cajas de los totales tienen 16 px de aire a los costados** (14 en una pantalla de 1100 a 1199 px, como la planilla).
21. **La vista de solo lectura del contrato**, que hoy no ve ningún rol, se corrigió igual (el recuadro del tablero y el resumen estaban pegados, y el teléfono salía en el azul del navegador).

## Knowns

- **Todas las pruebas, corridas de nuevo sobre la versión final, sin ninguna falla:**
  - la de esta pasada, nueva: 814 comprobaciones en doce tamaños (seis anchos de computadora, tablet parada y acostada, dos celulares, y oscuro en computadora y celular);
  - los filtros contra la página publicada: 840 combinaciones, 989 comprobaciones, ninguna diferencia;
  - lo que guarda la ventana contra la página publicada: trece casos, 52 comprobaciones;
  - la seña que se registra: 208;
  - los microdetalles de la ventana: 308;
  - cada renglón de campos, en siete anchos: 221;
  - el contraste de cada texto, en claro y oscuro: 243;
  - el contrato abierto desde Control: 60.
- **Una medida de las pruebas de antes quedó vieja y se actualizó:** buscaba la raya de sección arriba del título, donde ya no está. Ahora la mide al costado.
- **Dónde empieza y dónde termina la tinta**, medido en los píxeles de la captura: el texto empieza a 14,0 px del borde en el campo, el desplegable y la fecha (computadora, tablet, celular y oscuro); "Editar" y la × terminan en el borde del renglón (a menos de 1 px).
- **Las líneas de base de los totales**, con una sonda en el texto: los cinco números apoyan en la misma línea a 1500, 1366, 1280, 1180 y 1100 px de ancho; el tercer renglón de "Contratos" y el de "Cobrado", también.
- **Los totales cortados ya estaban en la versión publicada:** a 1280 px, con el mes de ejemplo (dólares y pesos), los tres números del mes necesitaban de 228 a 230 px y tenían 224. Ahora miden 18 px de letra en lugar de 19 y entran. A 1180 y a 1100 px van un monto por renglón.
- **La raya de sección es la misma de antes** (`--raya`): contra el fondo de la ventana mide 1,71:1 en claro y 1,88:1 en oscuro, al costado del título y arriba del pie. El título mide 17,7:1 en claro y 16,2:1 en oscuro.
- **A ojo:** se abrieron y se miraron la página (clara y oscura; 1500, 1280 y 1180 px; tablet parada y acostada; celular), el panel de filtros abierto y la ventana en sus estados: contrato nuevo, sin enlazar, enlazado, con la seña en edición, en dólares, de solo lectura, en oscuro, en tablet, en celular y abierta desde Control. Ninguno dio errores.
- **Al dueño se le mandaron ocho imágenes** con datos ficticios: las tres formas de separar las secciones, y antes y ahora de la ventana y de la página en computadora, notebook, tablet y celular.

## Known unknowns

- Cuál de las tres formas de separar las secciones prefiere el dueño.
- Si prefiere que los totales, cuando no entran, bajen de renglón antes que achicarse.
- Cómo son de largos los totales de un mes real: desde acá no se ve producción. El ajuste no depende de eso: mide lo que hay.
- Cómo se ve en el Safari del iPhone y en Firefox: acá solo hay Chromium. La raya al costado del título, las cajas y el ajuste de los montos usan cosas estándar.
- Si en su pantalla el punto al final del primer renglón de la tarjeta ("… · Diego ·" y abajo "Publicidad/Página") le molesta.

## Unknown unknowns

- **La regresión completa del sistema (90 pruebas) no se corrió.** Ese banco de pruebas vivía en la máquina de la sesión anterior y se perdió cuando la sesión cambió de máquina. Estos cambios están cubiertos por las pruebas hechas para ellos y por la comparación contra la página publicada. Cambió una sola página y el servidor no se tocó, pero no es lo mismo que la regresión entera.
- El bloque de deploy no se pudo probar pegándolo: acá no hay PowerShell ni un FTP de prueba.
- El ajuste de los montos mide con la letra ya cargada y vuelve a medir cuando termina de cargar. Si la letra no llega a cargar, mide con la de reemplazo, que es la que se ve.

## Más tarde ese día: el aire del recuadro del tablero

**Qué dijo el dueño.** Con una captura del recuadro "Enlazado con el tablero y el calendario" de un contrato: "Podemos agregar unos milímetros estéticos de respiración, milímetros." Y enseguida: "Recordá que siempre te pido cuidar al nivel microdetalles."

**Qué se encontró.** El recuadro tenía un hueco distinto en cada parte. Medido de la letra a la raya: 9,5 px arriba y 11,3 abajo en cada renglón, 6,5 debajo de las fotos, y el pie sin raya, a 18 px de "Historial del tablero". El rótulo de las fotos ("Plano") quedaba 7 px más abajo que el borde de la foto.

**Qué se hizo.** De la letra a cada raya quedaron 12 px, arriba y abajo, en todo el recuadro; el rótulo de las fotos arranca a la altura del borde de la foto; el pie tiene su raya arriba. El detalle está en `04-operations/relacion-contrato.md`, "El aire del recuadro del tablero".

**Lo que eligió quien lo hizo** (sigue la numeración de arriba):

22. **Cuánto es "unos milímetros":** 12 px de la letra a la raya. Es el aire que ya tienen las cajas de la ventana. Cada hueco creció entre 1 y 6 px; el recuadro entero, 28 px en computadora.
23. **Que todos los huecos midan lo mismo,** en lugar de sumarle lo mismo a cada uno. Sumar parejo dejaba la diferencia que ya había (9,5 contra 11,3 contra 6,5).
24. **Se mide de la letra, no del renglón.** El renglón trae aire propio arriba y abajo de la letra, y no es el mismo arriba que abajo.
25. **El pie lleva su raya arriba,** como los renglones. Sin raya quedaba pegado al historial.
26. **El rótulo de las fotos arranca a la altura del borde de la foto.** En el celular sigue yendo arriba de la foto, como estaba.
27. **La caja no se tocó** (borde, esquina y 12 px de aire): es la medida de todas las cajas de la ventana.
28. **Se tocó solo ese recuadro.** El resto de la ventana se había medido en la pasada de la mañana.

**Knowns**

- **Medido antes y después con el mismo contrato** (con un plano adjunto), en computadora, tablet y celular, en claro y en oscuro: las seis medidas coinciden. De la letra a la raya: 12,5 px arriba y 12,3 o 12,5 abajo en cada renglón, en las fotos y en el historial; el pie, 12,5 arriba y, abajo, el aire de la caja. El recuadro pasó de 299 a 327 px de alto en computadora y tablet, y de 358 a 364 en el celular (el texto nuevo del pie ocupa un renglón menos).
- **Las pruebas de la ventana se corrieron de nuevo** con el recuadro ya cambiado: los números están en `2026-12-11-los-datos-compartidos-se-cambian-en-los-dos-lados.md`, que se entregó junto.
- **Al dueño se le mandó la imagen** de antes y después, con datos ficticios.

**Known unknowns**

- Si "unos milímetros" era esto o un poco más. Se sube o se baja en el estilo de ese recuadro, sin tocar nada más.
- Si hablaba solo de ese recuadro o de toda la ventana. Se entendió que de ese, que es el de la captura.
