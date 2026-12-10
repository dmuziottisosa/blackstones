---
fecha: 2026-12-10
tema: Control — en la caja de la derecha queda solo "Para la carpeta física"; el archivo del cierre del mes ya no tiene botón
status: hecho a pedido del dueño. Cinco detalles los eligió quien lo hizo (ver abajo). Se le dijo qué se pierde
---

# En Control, a la derecha, queda solo la carpeta física

## Qué dijo el dueño (10/12/2026)

Mandó dos capturas de la caja de la derecha de Control:

1. la parte **"Para la carpeta física"**: el mes, los contratos que le faltan y el botón "Imprimir el cierre de noviembre de 2026";
2. la parte **"Cierre del mes"**: si el cierre se había bajado, las opciones de planos y fotos y el botón "Descargar el cierre de noviembre de 2026".

Y escribió: **"En Control a la derecha dejamos solo esto. El segundo adjunto queda redundante y desaturamos Control."**

Las capturas traen nombres de clientes; no se copian acá.

## Cómo se leyó

- "Esto" es la primera captura y "el segundo adjunto", la segunda: queda imprimir, sale descargar.
- "A la derecha" es la caja del cierre. La caja "Respaldo" también está a la derecha, pero no sale en ninguna de las dos capturas y no la nombró: **se dejó donde está**.

## Qué se hizo

- La caja de la derecha tiene solo lo de la primera captura: el texto, el mes, qué le falta y el botón de imprimir. Su título es "Para la carpeta física".
- Salieron de la pantalla el título "Cierre del mes", su texto, el renglón que decía si el cierre se había bajado, las opciones (planos, fotos de entrega, fotos de bacha) y el botón "Descargar".
- Debajo sigue la caja "Respaldo", igual que antes.
- Cambió un solo archivo: `site/public_html/presupuestos/reportes.php`.

## Lo que no se tocó

- **El servidor.** `cierre-mes.php` todavía arma el archivo si se le pide (`?bajar=1`). No hay botón que lo pida. Si un día el archivo vuelve, es volver a poner el botón.
- **Imprimir el cierre de un mes:** igual que antes, con la misma regla (todo el mes pagado y archivado) y las mismas hojas.
- **El registro:** las líneas "Bajó el cierre del mes" de antes siguen ahí.
- **El plazo de las archivadas:** una obra archivada se sigue borrando al año, con sus fotos y planos.

## Lo que cambia, y se le dijo al entregarlo

**Ese archivo era la copia de los datos que quedaba fuera del hosting, en manos del dueño.** Sin él quedan:

- el respaldo de las últimas 24 horas, que vive en el mismo servidor;
- las copias de Hostinger;
- la carpeta física, que es papel: sirve para mirar, no para reconstruir el sistema.

## Lo que eligió quien lo hizo

1. **Que la caja se llame "Para la carpeta física".** Era el subtítulo de esa parte y es lo que muestra la captura. La otra opción era dejarle "Cierre del mes".
2. **Que el servidor quede como está,** en lugar de sacarle la parte que arma el archivo. Así el cambio se deshace con un botón, y las hojas impresas, que comparten ese archivo, no se tocan.
3. **Qué dice la caja cuando no hay ningún mes con contratos:** "Todavía no hay ningún mes con contratos.", sin selector ni botón. Antes esa parte se escondía entera, porque arriba estaba la descarga.
4. **Que el Respaldo quede.**
5. **Que el recordatorio "Bajar el cierre" quede apagado como estaba.** Ya no tiene botón al que mandar: no se prende sin rehacerlo.

## Knowns

- `imprimircierre.js`, 34 comprobaciones: la caja tiene solo "Para la carpeta física" (el título, el texto, el mes, el estado, la lista y un botón), no queda nada de la descarga, el título mide igual que "Respaldo", el botón arranca en la línea de "Mes"; imprimir funciona como antes (octubre, noviembre, las hojas, A4 y Carta); claro y oscuro, tablet y celular; sin meses, y con el servidor sin contestar.
- `reportes.js`, 7: a la derecha quedan dos cajas ("Para la carpeta física" y "Respaldo"); en la pantalla no queda ni "Descargar", ni las opciones, ni "Cierre del mes"; **el servidor todavía arma el archivo si se le pide**; entra en tablet y celular.
- `control.js`, 12, e `ingresos.js`, 95: igual que antes.
- La prueba de la pantalla de descarga (`cierretarde.js`) se retiró: esa pantalla ya no existe. Las del servidor (`cierre.py`, `cierretarde.py`) siguen valiendo, porque el servidor no cambió.
- La regresión completa del sistema: ver "Regresión", al final.

## Known unknowns

- **Si el dueño guarda una copia de los datos en otro lado.** Qué copias hace Hostinger con su plan, y por cuántos días, no se sabe desde acá.
- **Qué quiso decir "redundante":** que la descarga sobra en la pantalla, o que no quiere más ese archivo. Se resolvió por lo primero (se sacó de la pantalla y el servidor quedó).
- **Una obra archivada de un mes que nunca se completa** (queda un contrato de ese mes sin cobrar más de un año) no se imprime nunca, y al año se borra. Antes el archivo la guardaba igual.
- **Una obra sin contrato** no entra en ningún mes: no sale en ninguna hoja. Antes iba en el archivo.
- **Si también quería sacar el Respaldo.** No lo dijo.

## Unknown unknowns

- Que alguien usara el archivo para otra cosa: el `contratos.csv` para el contador, o `para-imprimir.html` para imprimir todo de una vez.
- Que haga falta la foto completa del sistema de un fin de mes (una discusión con un cliente, una inspección) cuando ya no se pueda armar: el sistema no guarda cómo estaba un día que ya pasó.

## Regresión

Las pruebas de la pestaña Control se corrieron antes de entregar (arriba). La regresión completa del resto del sistema se corrió después, en nueve tandas, porque el entorno de trabajo se venía reiniciando (se reinició otra vez en la cuarta y se retomó desde ahí).

**Resultado (10/12/2026):** corrieron las 86 pruebas y las 86 dieron igual que antes del cambio. La prueba de la caja del respaldo (`copias.js`), que abre esta misma pantalla, se corrió además con la fecha de hoy: 24 comprobaciones, todas bien.
