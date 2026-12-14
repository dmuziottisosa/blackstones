# La copia afuera

**Fecha:** 12/12/2026
**Quién decide:** el dueño
**Estado:** publicado, con la contraseña puesta; la primera copia salió el 12/12/2026 a las 06:54. El formato que no se llena ("Más tarde ese día", abajo): publicado; las copias salen con bzip2 desde el 13/12/2026 a las 02:57. Un corte de minutos del hosting ya no manda el mail ("14/12/2026", abajo): está en el repo privado y no lleva deploy, porque no toca el sitio. Muchos detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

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

## Más tarde ese día: el formato, para que no se llene en años

Con la copia publicada y la contraseña puesta, el dueño mandó la captura de Control y escribió: **"Que el formato de copias sea tan eficiente que no agote el storage de GitHub por años."**

### Qué se encontró

Se midió la primera copia de producción (solo tamaños: lo de adentro está cerrado) y se repasó qué se guarda en cada vuelta:

1. **La copia de datos pesaba 3,8 MB, y sale hasta tres veces por día.** Son 2.429 JSON chicos y parecidos. Se comprimían uno por uno, y así ninguno aprovecha lo que se repite en los demás.
2. **Los registros que crecen subían enteros otra vez en cada copia.** El registro de acciones del mes suma un renglón con cada cosa que se hace. Como cambia todo el día, la copia lo veía como un archivo nuevo cada vez y lo volvía a subir entero. Era lo que más espacio gastaba de gusto.
3. **La lista de un release podía venir incompleta.** Copia y Recuperar la pedían de una vez, y GitHub la da de a 100 y no promete que venga entera. Pasadas las 100 copias de datos (cerca de un año), "recuperar la última" podía traer una vieja.

### Cómo quedó

- **Los datos van comprimidos juntos:** adentro, los archivos tal cual; el sobre con la contraseña, comprimido entero con bzip2. Con un juego de prueba del tamaño del de producción, 3,5 MB pasaron a 0,47 MB (7,4 veces menos). La copia de producción debería quedar en alrededor de medio MB; la próxima vuelta lo anota en `estado/ultima.json`.
- **Los registros de los últimos 35 días van con los datos** y no como archivos. Pasados los 35 días, cada uno sube una sola vez, como una foto.
- **Las listas se piden de a páginas,** en Copia y en Recuperar.
- **Si la copia de datos no se puede cerrar comprimida, sale sin comprimir,** como las primeras, y queda anotado en el registro de errores del PHP. Es por las dudas: el servidor prueba antes con una muestra, y no se conoce un caso en que la muestra ande y la copia entera no. Una copia más grande es mejor que ninguna.
- **Cuánto da:** si cada mes entraran tantos archivos como los que hay hoy, unos 0,5 GB por año, casi todo fotos, y unos 5 GB en diez años. GitHub no le pone tope al total de los Releases.
- **Las copias de antes se siguen abriendo** y se recuperan igual. No se rehicieron.

El detalle está en `04-operations/copia-afuera.md`, "Cuánto ocupa, y por qué no se llena en años".

### Lo que eligió quien lo hizo (esperan al dueño)

Siguen la lista de arriba:

22. **bzip2 para los datos;** si el hosting no lo tiene, deflate; si tampoco, sin comprimir, como antes. El servidor lo prueba con un ZIP de muestra antes de usarlo. 7-Zip abre las tres.
23. **No xz ni zstd,** que comprimen más: el ZIP del PHP de acá no los trae y no se sabe si el del hosting sí. bzip2 sí, y 7-Zip lo abre en cualquier computadora.
24. **Qué registros van con los datos:** los `.log` y `.txt` que cambiaron en los últimos 35 días. Un registro mensual deja de crecer el último día de su mes. Con 35 días, sigue en los datos un poco más de un mes y después sube una vez.
25. **El tope de 64 MB por registro.** Cada registro se copia de a pedazos, sin cargarlo entero en memoria, así que el tope no es por la memoria: es para que un registro fuera de lo normal (una falla que escriba sin parar) no viaje en cada copia. Uno más grande sube como archivo, como antes. La primera versión tenía 8 MB y cargaba el registro entero; se cambió antes de entregarla, porque un mes con mucho trabajo podía pasar los 8 MB y volver a subirlo entero en cada copia.
26. **La primera copia del día sigue saliendo aunque no haya cambios.** Es la señal de que la copia anda: Control se pone en rojo a las 36 horas sin ninguna. Saltear las que no cambian ahorraría, como mucho, unos 15 MB que se renuevan cada mes.
27. **No se puso un tope de archivos por release.** Al ritmo de hoy, el de datos llega a 1.000 en unos 75 años, y uno de archivos lleva unas 90 tandas por mes (una por vuelta con archivos nuevos).
28. **Las fotos van tal cual:** no se achican ni se recomprimen. La copia tiene que ser igual a lo que hay en el servidor.
29. **Las copias viejas no se rehicieron en el formato nuevo.** Se van solas a los 30 días, salvo la primera de diciembre, que queda.
30. **Si la copia comprimida no cierra, sale sin comprimir, y eso se anota solo en el registro de errores del PHP.** Control no lo muestra; la vuelta en GitHub lo dice ("comprimidos: no") y `estado/ultima.json` también.

### Knowns

- La primera copia de producción: 2.429 JSON, 3,8 MB de copia de datos; 594 archivos, 43 MB, en seis tandas.
- Medido acá: el juego de prueba, 3.475.512 bytes con el formato de antes, 1.312.890 con deflate de una vez y 469.795 con bzip2. bzip2 tarda 1,8 segundos en comprimir 41 MB.
- Lo que dice GitHub en su documentación: cada archivo de un release, hasta 2 GB; hasta 1.000 por release; sin tope para el total ni para lo que se baja.
- La lista de archivos de un release viene de a 100 como mucho: en una máquina de GitHub, con 113 copias en un release, una sola página trajo 100. Pedida de a páginas, trajo las 113.
- `gh release view` pide el release de una vez y no pagina los archivos (leído en el código de gh), pero en esa prueba trajo las 113. Igual no se usa para elegir "la última": para eso se pide la lista de a páginas.
- En esa misma máquina (PHP 8.5, libzip 1.11 y 7-Zip 26), con los mismos datos inventados: la copia del servidor de antes, 139 KB; la del nuevo, 23 KB, con bzip2. `gh release download` y `gh release delete-asset`, que Recuperar y Copia usan por nombre, llegaron a las 113.

### Known unknowns

- **Si el PHP del hosting tiene bzip2.** Si no, sale con deflate, que achica menos (1,3 MB en la prueba). La vuelta lo dice ("comprimidos: ...") y queda anotado en `estado/ultima.json`. → **Lo tiene** (14/12/2026): las copias salen con bzip2 desde el 13/12 a las 02:57.
- **Cuánto pesa de verdad la copia de datos de producción con bzip2,** y cuánto tarda en armarse en el hosting. → **616 KB** (14/12/2026: 630.573 bytes, con 2.438 archivos y 127 MB sin comprimir, contando los registros). La vuelta entera, con un archivo nuevo para subir, tardó 30 segundos.
- **A qué ritmo entran fotos.** La cuenta de 0,5 GB por año supone que cada mes entra lo mismo que se juntó hasta hoy.

### Unknown unknowns

- Que GitHub cambie lo que deja guardar en Releases a una cuenta gratis.

### Cómo se probó

- **Unidad:** 156 comprobaciones (eran 111), con la copia que no cierra comprimida y sale sin comprimir.
- **De punta a punta:** 335 (eran 296), con una vuelta del servidor de antes en el medio, el registro que crece y más de 100 copias en un release.
- **La caja de Control** (431), **el respaldo de 24 horas** (16) y **la regresión del sistema**, sin fallas.
- **En una máquina de GitHub de verdad,** con un proceso de prueba que se borró al terminar, con sus releases: todos los pasos bien. La regla de producción rechazó al proceso de prueba; la copia nueva salió con bzip2 y con otra contraseña no abre; el registro que crece no sumó tandas; con 113 copias en un release, la lista de a páginas, bajar y borrar llegaron a todas, y borrar las viejas dejó las 8 que tenía que dejar; Recuperar eligió la última, y la del formato nuevo y la del viejo volvieron iguales, cada archivo con su hora. El detalle, en `04-operations/copia-afuera.md`, "Pruebas".

## 14/12/2026: un corte de minutos del hosting

El dueño reenvió el mail de GitHub de la vuelta de la madrugada ("Copia workflow run", "Copia: All jobs have failed") y escribió: **"Me llegó esto. Dejo que te encargues."**

### Qué pasó

- A las 2:40 GitHub largó la vuelta y el servidor no contestó: cuatro intentos de 20 segundos, con 20 entre uno y otro (de 2:40:32 a 2:42:52), todos "Connection timed out". La vuelta falló y llegó el mail.
- A las 2:46 el sitio contestaba desde acá. Se volvió a correr la vuelta que falló y salió bien (de 2:47:40 a 2:48:10): la copia de datos, 616 KB con bzip2, y un archivo nuevo (foto, plano o PDF). Ese día no faltó la copia.
- No se sabe qué cortó la conexión: el hosting, la red entre GitHub y el hosting, o algo en el medio. Desde acá no se ven los registros del hosting.

### Cómo quedó

Solo cambió el repo privado (`herramientas/copia.sh` y su README). El sitio no cambia: no hay deploy.

- **Si el servidor no contesta nada,** la vuelta espera 3 minutos y prueba otra vez; si sigue, espera 6 más y prueba de nuevo.
- **Si ni así contesta y la última copia guardada tiene menos de 30 horas,** termina sin falla y con un aviso amarillo en Actions. La próxima lo vuelve a intentar. No llega el mail.
- **Con la última de 30 horas o más, o sin saber de cuándo es,** falla como antes y llega el mail.
- **Cualquier otra respuesta del servidor** (401, 404 después de la primera copia, 500) falla en el momento, como antes.

El detalle, en `04-operations/copia-afuera.md`, "Cuando el servidor no contesta".

### Lo que eligió quien lo hizo (esperan al dueño)

Siguen la lista de arriba:

31. **Dos intentos más, después de 3 minutos y de 6 más.** El corte del 14/12 duró menos de seis minutos: a las 2:42:52 no contestaba y a las 2:46 sí. Con estas esperas, el último intento arranca unos 14 minutos después del primero.
32. **30 horas sin copia para que llegue el mail.** Es un poco más que un día, porque la primera copia de cada día sale siempre y GitHub no larga las vueltas a la hora justa. Con 24 o 26, una sola vuelta perdida podría mandar el mail. El costo: si el servidor deja de contestar de verdad, el mail llega entre 30 y 39 horas después de la última copia, según a qué hora salió. Control se pone en rojo a las 36.
33. **Solo se espera cuando no contesta nada** ("HTTP 000": sin conexión, sin nombre o cortado). Un error del servidor falla en el momento, también un 502, 503 o 504 del hosting. Lo que se vio fue un 000. El servidor de la copia nunca contesta 502, 503 ni 504, así que si en otro corte el hosting contestara eso, se podría sumar sin confundir nada.
34. **Sin respuesta, falla si no hay copia anotada o si su fecha no se entiende:** no se sabe cuánto hace de la última.
35. **El aviso de que no contestó queda solo en la vuelta,** en amarillo en Actions: no va a Control ni a un mail. Control sigue diciendo cuándo salió la última y se pone en rojo a las 36 horas.
36. **El tiempo para subir fotos (25 minutos) se cuenta desde que arrancó la vuelta, también si se esperó.** Así la vuelta entera no pasa de los 40 minutos que le da GitHub. Si esperó, esa vez sube menos fotos, y lo que falte sigue en la próxima.

### Knowns

- La vuelta que falló: cuatro intentos sin respuesta, de 2:40:32 a 2:42:52. A las 2:46 el sitio contestaba desde acá, y la vuelta que se volvió a correr arrancó a las 2:47:40 y salió bien.
- Las vueltas de GitHub no salen a la hora justa. El 13/12 arrancaron a las 2:56, a las 6:06 y a las 18:27, y el 14/12 a las 2:40. Las horas puestas son 3:17, 12:17 y 18:17.
- Lo que quedaba por saber del formato (arriba, en "Known unknowns" de "Más tarde ese día"): el hosting tiene bzip2. La copia de datos de producción pesa 616 KB.

### Known unknowns

- **Qué cortó la conexión, y si se repite.** Si pasa seguido, los avisos amarillos en Actions lo van a mostrar.
- **Si en otro corte el hosting contesta 502, 503 o 504 en lugar de nada.** Hoy eso falla en el momento y manda el mail.
- **Si el hosting empezara a bloquear a las máquinas de GitHub** (un firewall que corte por dirección), se vería igual que este corte, y el mail tardaría hasta 39 horas.

### Unknown unknowns

- Que GitHub cambie cómo larga las vueltas programadas, o deje de largar alguna, sin avisar. El 13/12 no hubo ninguna cerca de las 12:17.

### Cómo se probó

- **Con un servidor de mentira:** un `curl` que no contesta las primeras veces y después contesta lo que se le pide. Las esperas se cuentan, no se esperan. Fueron 17 casos:
  - no contesta nunca, con la última copia de hace 2, 29, 30 y 40 horas, sin copia anotada y con una fecha que no se entiende;
  - vuelve después de 1 y de 2 intentos, también antes de la primera copia;
  - contesta de entrada;
  - contesta 500, 401 y 404 (antes y después de la primera copia);
  - sin esperas, y con tres.

  En cada uno se miró cómo termina, cuánto espera, cuántas veces pregunta y qué dice. Los 17, bien.
- **shellcheck,** sin avisos.
- **En GitHub, una vuelta a mano con el código nuevo** (14/12, de 2:55:01 a 2:55:30): salió bien, con 616 KB de datos y bzip2. No había fotos por subir: quedaron 605 en GitHub y 0 por subir. Lo nuevo no se pudo ver andando ahí, porque el servidor contestó; esa parte la prueban los 17 casos.
