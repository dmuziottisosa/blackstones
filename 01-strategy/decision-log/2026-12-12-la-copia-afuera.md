# La copia afuera

**Fecha:** 12/12/2026
**Quién decide:** el dueño
**Estado:** hecho y probado; falta el deploy y que el dueño ponga la contraseña en Control. Muchos detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

- **"Te hago una pregunta: si mañana se cae el servidor, ¿este sistema es recuperable?"** Y enseguida: **"No solo el sistema, sino los backups también."**
- La respuesta: el código sí (está en GitHub), los datos no. Los datos y el respaldo de 24 horas viven en el mismo servidor y se irían juntos. Quedan las copias que hace Hostinger, que desde acá no se ven ni se controlan. La copia que se guardaba afuera era el archivo del cierre del mes, y desde el 10/12/2026 no tiene botón. Se le recomendó una copia afuera.
- **"Te recomiendo una copia afuera. ¿Puedes hacer una tú hacia GitHub, comprimido?"**
- Creó él mismo en GitHub un repo privado, `dmuziottisosa/blackstones-copias`, y después escribió: **"No, no: guardalo en el público, este. Comprimido."** Y: **"Codea, si quieres, los nombres en base64. El resto no es info delicada. Y está comprimido."**
- Ahí no se le hizo caso, y se le dijo por qué. El repo de siempre es público, y la copia lleva nombres, teléfonos, direcciones y montos de clientes. Base64 no esconde nada: cualquiera lo da vuelta en un segundo. Comprimir tampoco. Y la regla de la casa es que los datos de clientes no van al repo, ni como ejemplo. La propuesta fue el repo privado que ya existía y, además, todo cerrado con una contraseña.
- **"¿Qué sería, crear otro repo, no?"** Y después: **"Ya lo creaste; si ya lo tienes, entonces mandale."**

## Cómo quedó

Todo el detalle está en `04-operations/copia-afuera.md`. En corto:

- **Tres veces por día**, a las 03:17, 12:17 y 18:17, el proceso **Copia** del repo privado le pide la copia al servidor y la guarda en Releases. La de las 03:17 sale siempre. Las otras dos salen solo si cambió algo y la última tiene más de 3 horas.
- **El servidor no tiene ninguna llave de GitHub.** El proceso se presenta con el token que GitHub le firma a cada corrida. El servidor comprueba la firma, el repo y la cuenta (por número), la rama, el proceso, el evento y que corra en una máquina de GitHub. Cualquier otro pedido recibe un 401 y nada más.
- **Todo sale cerrado** con la contraseña que el dueño pone en Control: un ZIP con AES-256, con otro ZIP adentro, así sin la contraseña no se ven ni los nombres. El servidor lo comprueba antes de mandarlo y GitHub otra vez antes de guardarlo.
- **Los datos** (todos los `.json`) van enteros en cada copia. **Los archivos** (fotos, planos, PDF) suben una sola vez, en tandas, y solo lo que falta.
- **Quedan** las copias de datos de los últimos 30 días y la primera de cada mes. Los archivos no se borran.
- **Recuperar** es otro proceso del repo privado, a mano, con la contraseña del papel. Arma `bs-data` entero, con cada archivo con su hora. Los pasos están en el `README.md` del repo privado.
- **En Control**, dentro de "Respaldo", la caja "Copia afuera" pide la contraseña (dos veces, con el tilde "La anoté en papel y la guardé"). Después dice cuándo salió la última copia, y en rojo si pasan más de 36 horas sin ninguna.

## Dos errores encontrados antes de entregar

Al escribir el documento se releyó todo contra el código, y aparecieron dos errores que las pruebas no habían visto:

1. **La copia de la tarde casi nunca habría salido.** La regla era "más de 6 horas desde la última". Pero la hora de la última es la de cuando terminó: la del mediodía termina 12:18 y la de la tarde pregunta 18:17, un minuto antes de las 6 horas. Se bajó a 3 horas. La prueba nueva repite ese caso exacto; con 6 horas falla y con 3 pasa.
2. **Cambiar la contraseña en el medio de una vuelta terminaba en error**, con el mail de GitHub, aunque la vuelta avisaba "sigue en la próxima". Ahora termina tranquila y la siguiente sale entera con la nueva. Tiene su escenario en la prueba de punta a punta.

## Lo que eligió quien lo hizo (esperan al dueño)

El dueño pidió "una copia afuera, hacia GitHub, comprimido". Todo lo que sigue lo eligió quien lo hizo:

1. **Cerrarla con contraseña**, además de que el repo sea privado. Un repo privado se puede volver público por error, y una cuenta de GitHub se puede perder o compartir. El costo: si se pierde el papel, las copias no se abren.
2. **Que la contraseña la ponga el dueño en Control**, y que no esté en GitHub ni en ningún lado fuera del servidor.
3. **Las reglas de la contraseña:** de 12 a 128 caracteres, sin tildes ni ñ, que no empiece ni termine con un espacio y con por lo menos 5 caracteres distintos.
4. **El tilde "La anoté en papel y la guardé"**: sin él, no se guarda.
5. **La caja va dentro de "Respaldo"**, en Control, y no en otro lado.
6. **Los horarios:** 03:17, 12:17 y 18:17.
7. **Cuándo sale una copia:** la primera del día siempre; las otras, con cambios y más de 3 horas desde la última. Una foto nueva cuenta como cambio.
8. **Cuánto se guarda:** datos de 30 días más la primera de cada mes, para siempre. Los archivos no se borran nunca.
9. **El tamaño de las tandas** (40 MB o 100 archivos) y el tope de 25 minutos por vuelta.
10. **El rojo en Control a las 36 horas** sin copia.
11. **Antes de la primera copia, el proceso no falla:** si todavía no se subió `copia-afuera.php`, o no hay contraseña, deja un aviso y termina bien, sin mail. Después de la primera, que falte el archivo sí es una falla.
12. **Qué entra:** todo `bs-data`, también los usuarios, con sus contraseñas cifradas y el secreto de la sesión (después de recuperar, cada uno entra con la suya), y los registros de acciones.
13. **Qué no entra:** el respaldo de 24 horas, la contraseña de la copia afuera, quién está conectado, el caché de Instagram, los `.bak` y `.tmp` y lo que empieza con punto.
14. **Cambiar la contraseña sube todo de nuevo**, cerrado con la nueva. Lo viejo queda con la anterior y no se borra.
15. **Recuperar arma `bs-data` entero en un 7z cerrado con la misma contraseña**, con los nombres también cerrados, en partes de 1,9 GB. El secreto `CONTRASENA_COPIA` se pone solo para eso y se borra después.
16. **El servidor conoce al repo por número** y solo acepta a `copia.yml`, en `main`, en corridas programadas o a mano, en máquinas de GitHub. Cambiar el nombre del repo o del proceso pide cambiar el servidor.
17. **`copia-afuera.php` no pide usuario:** es la única excepción a la regla de que todo archivo de `calculadora/api/` empieza con `bs_require_permiso`. Lo protege el token.
18. **Lo que hace GitHub no va al registro de acciones;** poner o cambiar la contraseña, sí, sin la contraseña.
19. **Solo los administradores** ponen la contraseña y ven la caja (permiso `copias`, el mismo del respaldo). El dueño había dicho, del respaldo: "no sumar otra puerta sin preguntarle". La copia afuera es la puerta que pidió él, y no tiene otra: no se baja desde Control ni se recupera desde ahí.
20. **Checkout v5 en los procesos de GitHub** (la v4 avisaba que usa una versión vieja de Node).
21. **Las 3 horas en lugar de 6:** ver "Dos errores encontrados antes de entregar".

## Knowns

- El repo privado es privado (comprobado por la API de GitHub ese día) y lo creó el dueño.
- Desde una máquina de GitHub se llega al hosting: el proceso Copia, corrido a mano contra el sitio publicado, recibió el 404 que el sitio da hoy a esa dirección (todavía no estaba el archivo), y no el rechazo de un filtro.
- El hosting ya sale a internet con curl (el dólar lo hace todos los días), y eso hace falta para traer las llaves públicas de GitHub.
- `calculadora/api/.htaccess` cierra lo que empieza con guion bajo, y esa regla aplica en el hosting: comprobado el 28/11/2026 y otra vez el 12/12/2026 (`_config.php` y `_copias.php` responden 403). `_afuera.php` no se puede pedir desde la web.
- GitHub da 2.000 minutos por mes gratis para repos privados, y esto usa uno o dos por vuelta. Lo que se guarda en Releases no se cobra.

## Cómo se probó

- **Unidad:** 111 comprobaciones del servidor.
- **De punta a punta**, con un GitHub y un emisor de tokens de mentira: 296 comprobaciones, con todos los escenarios de `04-operations/copia-afuera.md`, "Pruebas", también el cambio de contraseña en el medio de una vuelta.
- **La caja de Control:** 431 comprobaciones en computadora, tablet y celular, claro y oscuro.
- **El respaldo de 24 horas**, con la copia afuera puesta: 16 comprobaciones (las dos confirmaciones, los otros roles y volver de verdad).
- **En una máquina de GitHub de verdad:** el código del servidor de ese commit, con datos inventados y un token real. La regla de producción rechazó al proceso de prueba. Hubo tres vueltas, y lo recuperado salió idéntico, cada archivo con su hora. El 7z se subió y se bajó de un release, y sin la contraseña no se ven ni los nombres. Los tokens que no son se rechazaron. Al terminar se borraron los releases de prueba.
- **El proceso Copia de verdad, contra el sitio publicado:** terminó con un aviso, sin mail de error.
- **La regresión completa del sistema**, que no cambió fuera de la caja de Control: 20 pruebas, 22.240 comprobaciones, sin fallas.

## Known unknowns

- **Si el PHP del hosting sabe cerrar un ZIP con AES-256.** Depende de cómo está armada la extensión ZIP. Si no sabe, Control lo dice en rojo y no sale nada. Se sabe recién con el deploy.
- **Cuánto pesa `bs-data` en producción** y cuántas vueltas tarda la primera copia en subir todo. Mientras tanto, Control dice cuántos archivos faltan.
- **Si el hosting corta un pedido largo**, por tiempo o por tamaño. Las tandas son de 40 MB, y el servidor se da 5 minutos para armar cada una.
- **Recuperar con los datos de verdad no se probó:** desde acá no se ve producción. Se probó con datos inventados, en local y en GitHub.

## Unknown unknowns

- Que GitHub cambie cómo arma sus tokens o dónde publica sus llaves. El servidor rechazaría todo, y Control lo diría en rojo a las 36 horas.
- Que GitHub cambie lo que cobra o lo que deja hacer a un repo privado gratis.
- Que alguien entre a la cuenta de GitHub del dueño. No podría abrir las copias sin la contraseña, pero sí borrarlas. El servidor no puede borrar nada de GitHub, ni al revés.
