# `calc.html` suelta pide el usuario, como el resto del sistema

**Fecha:** 15/12/2026
**Quién decide:** el dueño
**Estado:** hecho a pedido del dueño. El bloque de la Receta 10 (`04-operations/deploy-snippets.md`) quedó aplicado: el 18/12/2026, comprobado desde afuera y sin usuario, `calc.html` da 302 al ingreso y los otros tres, 403. Algunos detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

Se le mandó una captura de la calculadora publicada, abierta en un navegador limpio desde `blackstones.com.ar/calculadora/calc.html`: sin usuario, sin sesión y con los 684 colores con precio. Antes había dicho "a la calcu se ingresa con usuario"; al verla contestó:

"Hay que corregirlo: en ese caso, que pida el mismo login que si hace presupuestos, relación-contrato y todos los demás."

## Cómo estaba

- **En el repo, desde junio**, `calculadora/.htaccess` hacía que el servidor respondiera 403 a quien pidiera directo `calc.html`, `.auth_attempts.json` (los ingresos fallidos: IP y usuario), `auth_check.php` y `auth_config.php`.
- **En el servidor esas reglas no aplican.** Se encontró el 28/11/2026 y se comprobó de nuevo el 15/12/2026: los cuatro responden 200 sin usuario. La `calc.html` publicada es idéntica, byte por byte, a la del repo.
  - Las reglas de `calculadora/api/`, escritas igual, sí aplican: los `_*.php` dan 403. Lo más probable es que el `.htaccess` de `calculadora/` no esté en el servidor. Desde afuera no se puede saber: el servidor no entrega ningún `.ht*`.
  - El 28/11 se entregó el bloque que las sube; por lo que se ve, no se pegó o no alcanzó.
- **Aun aplicando, `calc.html` daba "prohibido" (403), no el ingreso.** El dueño pidió el ingreso.

## Cómo quedó

- **`calc.html` pedida directo manda a `https://blackstones.com.ar/calculadora/`**, con una redirección del servidor (302).
  - Esa dirección es `index.php`. Sin usuario, manda al ingreso de siempre (`login.php`). Con usuario, abre la calculadora.
  - La regla es `RedirectMatch 302 (^|/)calc\.html(/.*)?$ https://blackstones.com.ar/calculadora/`.
- **Los otros tres siguen en 403**, como cualquier archivo que empiece con punto.
- **`index.php` y `api/colors-db.php` leen `calc.html` del disco:** para ellos no cambia nada.
- **El bloque de la Receta 10 (`bloque-htaccess.py`) comprueba eso.** Antes de tocar y después de subir: `calc.html` tiene que dar un 302 a `/calculadora/`, y los otros tres, 403. Si no, dice qué falta. Lo demás del bloque no cambió: copia de las reglas que hubiera, vuelta atrás si algo responde distinto, y la pregunta S/N.
- **Commit `96868be`.**

## Lo que eligió quien lo hizo

1. **Que mande a `/calculadora/` y no directo a `login.php`.** Así, con usuario, abre la calculadora, y sin usuario el ingreso es el mismo que el de las otras pantallas.
2. **Que sea una redirección temporal (302).** No es "prohibido", ni una permanente (301), que el navegador guarda.
3. **Que la dirección a la que manda vaya entera, con `https` y el dominio.** Así no depende de cómo arma la dirección el servidor. Si el sitio cambia de dominio, hay que cambiarla.
4. **Que el patrón valga si el servidor compara la dirección entera (`/calculadora/calc.html`) o solo el nombre (`calc.html`).** Apache compara la entera; el LiteSpeed de Hostinger no se pudo probar. Manda al ingreso también un `calc.html` pedido en `calculadora/api/`, que no existe.
5. **Que `.auth_attempts.json`, `auth_check.php` y `auth_config.php` sigan en 403** y no manden al ingreso: no son páginas.
6. **Que el bloque, al terminar bien, diga cómo verlo:** abrir `calc.html` en una ventana de incógnito tiene que pedir el usuario.

## Knowns

- **Apache 2.4 y PHP 8.3, sobre el sistema de prueba con usuarios de prueba.** Se pidieron las 68 páginas y endpoints de `calculadora/` y `presupuestos/`, sin usuario y con usuario administrador. Se compararon tres casos: sin reglas (como el servidor hoy), con las de antes y con las nuevas.
  - Solo cambian los cuatro archivos.
  - Sin reglas: `calc.html` da 200, con la calculadora, y los otros tres también dan 200.
  - Con las nuevas: `calc.html` da 302 a `/calculadora/`, y los otros tres, 403.
  - Ninguna dirección entrega la calculadora sin usuario. Con usuario, `/calculadora/` la abre.
- **19 formas de pedir `calc.html`:** barras dobles, `./`, `../`, letras codificadas (`%63alc.html`, `calc%2Ehtml`), una `/` al final, mayúsculas, `?x=1`, y los métodos HEAD y POST. Todas mandan al ingreso o dan 404.
- **El bloque, corrido en PowerShell 7.4 contra un FTP local sobre ese Apache.** En los diez casos, lo que quedó en el servidor es lo que dice el mensaje, y no quedan temporales. Los casos:
  - el servidor de hoy, sin reglas, con S;
  - ya cerrado;
  - con las reglas de noviembre, con S: queda la copia;
  - con las reglas de noviembre, con N: vuelven las de noviembre;
  - sin reglas, con N;
  - el servidor da 500 con las reglas: vuelve solo;
  - el servidor las ignora: dice qué falta;
  - el FTP no deja escribir, con reglas antes y sin reglas;
  - falta el `.env`.
- **Los precios siguen en el repo, que es público.** Cerrar la web no los esconde de quien conozca el repo.

## Known unknowns

- **Si el LiteSpeed de Hostinger aplica `RedirectMatch` en esa carpeta.** Si no la aplica, el bloque lo dice ("falta esto: calculadora/calc.html abre sin usuario"), sin romper nada. Si da error, vuelve atrás solo.
- **Por qué las reglas de `calculadora/` no aplican hoy.** Si el archivo falta, el bloque lo resuelve. Si está y el servidor lo ignora, el bloque lo dice.
- **El PowerShell de Windows (5.1), el de la computadora del dueño.** El bloque se probó en PowerShell 7.4. Las partes nuevas usan lo mismo que el resto del bloque (funciones, `-split`, `-match` y `curl.exe`), y todo eso existe igual en el 5.1.

## Unknown unknowns

- **Una caché del servidor que siga entregando la `calc.html` vieja unos minutos.** El bloque lo diría como "falta". Alcanza con comprobar de nuevo más tarde, con el comando de la Receta 10.
- **Otras copias de la calculadora en el servidor, con otro nombre** (por ejemplo, respaldos viejos subidos a mano). Desde afuera no se ven. La Receta 4 lista la carpeta.
