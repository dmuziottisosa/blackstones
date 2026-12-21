# Copia afuera: todos los días, a un repo privado de GitHub

> Pedido del dueño, 12/12/2026: "si mañana se cae el servidor, ¿este sistema es recuperable?"; "no solo el sistema, sino los backups también". Y, con la recomendación de una copia afuera: "¿puedes hacer una tú hacia GitHub, comprimido?". El repo de siempre es público, así que quedó un repo privado aparte ("¿qué sería, crear otro repo, no?"; "si ya lo tienes, entonces mandale").
>
> El porqué de cada decisión, y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-12-la-copia-afuera.md`.

## Qué es

Tres veces por día, GitHub le pide al servidor una copia de todo (datos, fotos, planos, PDF) y la guarda **fuera del servidor**, en el repo privado `dmuziottisosa/blackstones-copias`, cerrada con una contraseña que pone el dueño. Sirve si un día se pierde el servidor entero: el hosting, la cuenta o el disco.

Es la tercera capa, y la única que no vive en Hostinger:

- **La papelera** (30 días): una ficha o un contrato borrados.
- **El respaldo** (24 horas, en el mismo servidor): un error que pisó datos. → `respaldo.md`
- **La copia afuera** (en GitHub): se perdió el servidor.

Además están las copias que hace Hostinger por su cuenta.

**Nunca va al repo `blackstones`**: es público, y los datos de clientes no van ahí ni como ejemplo.

## Lo único que hay que hacer (una vez)

1. Subir los archivos con el bloque de deploy.
2. **Control → Respaldo → Copia afuera → "Poner la contraseña"** (solo administradores). Se escribe dos veces y se tilda "La anoté en papel y la guardé"; sin el tilde no se guarda.
3. **Anotarla en papel y guardarla.** Sin ella las copias no se abren, y no hay forma de recuperarla: no está en GitHub ni en ningún otro lado fuera del servidor.

La primera copia sale sola en la próxima vuelta (03:17, 12:17 o 18:17). Para no esperar: en el repo privado, **Actions → Copia → Run workflow**.

**La contraseña:** de 12 a 128 letras, números, espacios y signos comunes; sin tildes ni ñ (se escriben distinto según el teclado y la copia podría no abrir en otra computadora); que no empiece ni termine con un espacio, y con por lo menos 5 caracteres distintos. Una frase de cuatro o cinco palabras sirve. La pantalla lo avisa antes de mandar y el servidor lo vuelve a controlar.

## Qué dice la caja en Control

Está dentro de la caja "Respaldo", abajo, con el título "Copia afuera".

| Qué dice | Qué es |
|---|---|
| "Falta la contraseña. Sin ella no sale ninguna copia." (ámbar) | Todavía no se puso. GitHub pregunta tres veces por día y no se lleva nada |
| "Contraseña puesta. La primera copia sale sola en las próximas horas." | Esperando la primera vuelta |
| "Última copia afuera: hoy 03:17." y debajo "En GitHub están los datos y 1.234 archivos (fotos, planos y PDF)." | Todo bien |
| "Faltan 300 archivos: siguen en la próxima vuelta." | La vuelta no alcanzó para subir todo (pasa con la primera, que sube todo de una). Se completa solo |
| "...hace más de un día y medio que no sale ninguna." (rojo) | Más de 36 horas sin copia. Ver "Si algo sale mal" |
| "Desde que se puso la contraseña no salió ninguna copia." (rojo) | Pasaron 36 horas desde que se puso y GitHub no se llevó nada |
| "Este servidor no puede cerrar archivos con contraseña." (rojo) | Al PHP del hosting le falta el cifrado del ZIP. Avisar |

**Cambiar la contraseña:** "Cambiar la contraseña", con los mismos pasos. Las copias que ya están en GitHub siguen con la anterior (guardar también ese papel) y las fotos se vuelven a subir todas, cerradas con la nueva. Desde ahí, todo lo nuevo sale con la nueva.

El servidor nunca devuelve la contraseña: solo dice si hay. Poner o cambiar la contraseña queda en el registro de acciones ("Puso la contraseña de la copia afuera", "Cambió..."), sin la contraseña.

## Cuándo sale una copia

- GitHub pregunta tres veces por día. Las horas escritas son **03:17, 12:17 y 18:17** de Argentina, pero la hora la maneja GitHub y **arranca tarde**. Medido el 20/12/2026 sobre las 26 vueltas programadas desde el alta: salió una por cada horario y ninguna se perdió; la única que falló fue la del 14/12 a las 2:40 (el corte del hosting, más abajo), y se volvió a correr bien. Del 17 al 20/12 arrancaron entre 3 y 7 horas después de la hora escrita (cerca de las 9 a 10, de las 16 a 17 y de las 21); los primeros días, del 12 al 16/12, entre 4 y 21 horas después (las de las 2:56 del 13/12 y las 2:40 del 14/12 eran vueltas del día anterior). No es una falla: quien mire a qué hora salió la última copia no tiene que esperar las horas escritas.
- **La primera vuelta de cada día sale siempre** (por horario es la de las 03:17; con el atraso de GitHub, la que llegue primero ese día). Las otras dos salen solo si cambió algo (un dato o un archivo, también una foto nueva) y la última tiene más de 3 horas. Un día sin trabajo deja una sola copia.
- **Por qué 3 horas y no 6:** la hora de la última copia es la de cuando terminó. Si la del mediodía termina 12:18 y la de la tarde pregunta 18:17, todavía no pasaron 6 horas, y con 6 la de la tarde casi nunca saldría (la primera versión lo tenía así y se corrigió antes de entregarla, con su prueba). Con 3 sale aunque GitHub atrase una vuelta, y si poco antes se corrió una a mano, la programada no la repite.
- Si en una vuelta quedaron archivos por subir, la siguiente sale aunque no haya cambios, hasta que esté todo.
- A mano (Actions → Copia → Run workflow) sale siempre.

## Qué entra y qué no

**Los datos:** todos los `.json` de `bs-data` (presupuestos, fichas, contratos, usuarios, Control, el dólar de cada día, los índices). Van enteros en cada copia, leídos con los candados de escritura puestos, como el respaldo: cada copia de datos es una foto del sistema que cierra. Con la última copia de datos sola ya se levanta el sistema. Lleva también la lista de los archivos que había en ese momento, así una copia vieja recupera exactamente lo que había ese día.

**Con los datos van también los registros que se siguen escribiendo** (desde el 12/12/2026): los `.log` y `.txt` que cambiaron en los últimos 35 días y pesan hasta 64 MB. Son el registro de acciones del mes, el del mes pasado, el de las tareas automáticas y el de los N° que se cruzaron. Antes subían como archivos, y como crecen con cada acción, subían enteros otra vez en cada copia. Se copian de a pedazos, sin cargarlos enteros en la memoria del servidor. Uno de más de 64 MB, que sería un registro fuera de lo normal, sigue subiendo como archivo, como antes.

**Los archivos** (fotos, planos, PDF, Excel, los ZIP de los presupuestos, los registros de acciones de hace más de 35 días): cada uno sube **una vez**. GitHub lleva la cuenta de lo que ya tiene y pide solo lo que falta, en tandas. Si un archivo cambia, sube de nuevo.

**Los usuarios entran**, con sus contraseñas cifradas y el secreto de la sesión: después de recuperar, cada uno entra con su contraseña de siempre. Por eso, entre otras cosas, todo va cerrado.

**No entran:** el respaldo de 24 horas (`copias/`), la carpeta de la copia afuera (`copia-afuera/`, donde está la contraseña), lo que empieza con punto (candados, marcas), los `.bak` y los `.tmp`, quién está conectado (`usuarios/presencia.json`) y el caché de Instagram (`ig/`).

## Cuánto se guarda

- **Datos:** las copias de los últimos 30 días y, de antes, la primera de cada mes (esas no se borran).
- **Archivos:** no se borra ninguno. Un archivo que se borró del sistema sigue en GitHub; lo que se recupera es lo que figura en la copia de datos elegida.
- **No tiene costo** con la cuenta gratis de GitHub: cada vuelta usa uno o dos minutos de los 2.000 que da por mes para repos privados, y lo que se guarda en Releases no se cobra (cada archivo, hasta 2 GB).

## Cuánto ocupa, y por qué no se llena en años

> Pedido del dueño, 12/12/2026, al ver la primera copia en Control: "que el formato de copias sea tan eficiente que no agote el storage de GitHub por años".

- **La copia de datos va comprimida entera.** Son miles de JSON parecidos: 2.429 en la primera copia de producción. Antes se comprimía cada uno por su lado, y ninguno aprovechaba lo que se repite en los demás. Ahora van adentro sin comprimir y el sobre cerrado se comprime de una vez, con bzip2. Con un juego de prueba del tamaño del de producción: 3,5 MB con el formato de antes, 0,47 MB ahora (7,4 veces menos). La primera copia de producción pesó 3,8 MB; con el formato nuevo se estima en medio MB. La próxima lo dice: `estado/ultima.json` anota cuánto pesaban los datos y cuánto la copia.
- **Los registros que crecen ya no suben enteros en cada copia:** van con los datos (ver "Qué entra y qué no").
- **Las fotos no se pueden achicar más:** JPG y PDF ya vienen comprimidos. Suben una sola vez, y son casi todo lo que ocupa: 594 archivos y 43 MB en la primera copia.
- **Cuánto da por año:** si cada mes entraran tantos archivos como los que hay hoy (un supuesto de más: esos 43 MB son todo lo que se juntó hasta hoy, no lo de un mes), unos 0,5 GB por año y unos 5 GB en diez. Los datos suman poco: las copias de los últimos 30 días, entre 30 y 45 MB que se van renovando, y la primera de cada mes, unos 6 MB por año.
- **Lo que deja GitHub:** en Releases, cada archivo hasta 2 GB, hasta 1.000 archivos por release y sin tope para el total. El release "datos" llegaría a 1.000 copias recién en unos 75 años (las 90 de los últimos 30 días, como mucho, más 12 por año). Los de archivos son uno por mes y por contraseña (`adjuntos-<versión>-<AAAA-MM>`): cada vuelta con archivos nuevos suma una tanda (unas pocas, si son muchos), así que un mes lleva unas 90. GitHub pide que el uso no sea excesivo; medio GB por año no lo es.
- **El repo en sí** guarda solo la cuenta de lo subido (`estado/`): 56 KB en la primera copia.
- **Las copias de antes se siguen abriendo** con las herramientas nuevas, y Recuperar las arma igual.

## Cómo se recupera

Los pasos están en el repo privado, en `README.md` ("Cómo se recupera"), escritos para hacerlos sin ayuda. En corto:

1. En el repo privado se pone el secreto `CONTRASENA_COPIA` con la contraseña del papel (la que estaba puesta el día de la copia).
2. **Actions → Recuperar → Run workflow** (vacío: la última copia; o el nombre de una del release "datos").
3. En **Releases → recuperado** queda `bs-data-AAAAMMDD-HHMM.7z.001` (y más partes si pesa más de 1,9 GB). Se abre con 7-Zip y la misma contraseña.
4. Se sube por FTP a `bs-data/`, al lado de `domains/`: **no va adentro de `public_html`** (→ `ftp-map.md`). El código del sitio sale de este repo, con los bloques de deploy de siempre.
5. Se borran el secreto y el release "recuperado", y se pone de nuevo la contraseña de la copia afuera en Control.

Cada archivo vuelve con su hora. No vuelven, porque no entran: el respaldo de 24 horas, la contraseña de la copia afuera, quién estaba conectado y los archivos de trabajo.

Desde una sesión de Claude con acceso al repo privado se puede hacer sin el secreto (`herramientas/recuperar.py`): la contraseña la escribe el dueño en la terminal, nunca en un chat.

## Cómo anda por dentro

- **El servidor no tiene ninguna llave de GitHub.** El que va a buscar la copia es el proceso **Copia** del repo privado (`.github/workflows/copia.yml`). Para pedirla se presenta con el token que GitHub le firma a cada corrida (OIDC), que vence a los pocos minutos.
- **El servidor comprueba ese token** (`bs_afuera_token()`): la firma, con las llaves públicas de GitHub; que sea para esto (`blackstones-copia-afuera`); que venga del repo privado y de la cuenta del dueño, por número (no cambian aunque cambie un nombre); de la rama `main`; del proceso `copia.yml`; de una corrida programada o a mano; en una máquina de GitHub; y que no esté vencido. Cualquier otro pedido recibe un 401 y nada más: ni siquiera si hay contraseña. Los rechazos se anotan (como mucho uno por minuto) en `copia-afuera/estado.json` y en el log del servidor.
- **Todo sale cerrado:** un ZIP con AES-256 (el cifrado de 7-Zip) con un solo archivo adentro, que es otro ZIP con los archivos: sin la contraseña no se ven ni los nombres. Antes de mandarlo, el servidor lo vuelve a abrir y comprueba que esté cerrado (`bs_afuera_cerrar()`); si no, no sale. Del otro lado, GitHub comprueba que llegó entero y cerrado antes de guardarlo.
- **Cómo se comprime** (desde el 12/12/2026): en la copia de datos, los archivos van guardados tal cual en el ZIP de adentro, y el de afuera, el que lleva la contraseña, se comprime entero con bzip2. Antes de usarlo, el servidor prueba cerrar y volver a abrir un ZIP de muestra (`bs_afuera_metodo()`). Si bzip2 no anda en el hosting, usa deflate, y si tampoco, va sin comprimir, como antes. Si la muestra anduvo pero la copia entera no se puede cerrar comprimida, sale sin comprimir y queda anotado en el registro de errores del PHP (`bs_afuera_cerrar_datos()`): una copia más grande es mejor que ninguna. Las tres se abren con 7-Zip, y la vuelta dice cuál usó ("comprimidos: bzip2"). Las tandas de archivos van como siempre: comprimir de nuevo una foto no la achica.
- **La lista de un release se pide entera.** GitHub la da de a 100 y no promete que venga completa de una vez. Copia (para borrar las copias viejas) y Recuperar (para elegir "la última") la piden página por página. Pidiéndola de una vez, pasadas las 100 copias de datos (cerca de un año), "la última" podía no ser la última. Bajar una copia por su nombre (Recuperar) y borrar una vieja (Copia) los hace `gh` por su cuenta: en una máquina de GitHub, con 113 copias en un release, los dos llegaron a todas.
- **Lo que queda en el repo no dice nada:** la cuenta de qué archivo está en qué tanda usa claves que se arman con una sal que solo tiene el servidor.
- **Cada contraseña es una "versión".** Las copias de cada versión se abren con su contraseña. Si la contraseña cambia en el medio de una vuelta, lo que ya se guardó queda (cerrado con la anterior), la vuelta termina sin error y la siguiente sale entera con la nueva.
- **Tandas** de hasta 40 MB o 100 archivos, y como mucho 25 minutos por vuelta: lo que falta sigue en la próxima. El servidor no acepta tandas de más de 200 archivos ni de más de 64 MB (un archivo solo va aunque pese más).
- **`copia-afuera.php` no pide usuario** (no lleva `bs_require_permiso`): no lo usa una persona sino el proceso de GitHub, y lo que lo protege es el token. Es la única excepción en `calculadora/api/`. `_afuera.php` no se puede pedir desde la web (lo cierra `api/.htaccess`, como a todo lo que empieza con guion bajo).
- **No escribe en el registro de acciones** lo que hace GitHub (no es una persona): eso se ve en la caja de Control.
- **Si `_afuera.php` no está**, el sistema anda igual, sin copia afuera, y la caja no aparece en Control. Si no está `copia-afuera.php`, antes de la primera copia GitHub lo toma como "todavía no se subió" y no avisa; después de la primera, avisa.

## Lo que NO hace

- **No reemplaza al respaldo ni a la papelera.** Para un error de hoy, el respaldo; para una ficha borrada, la papelera. La copia afuera es para cuando no hay servidor.
- **No vuelve una sola cosa:** arma `bs-data` entero, tal como estaba el día de la copia.
- **No se usa desde Control.** Recuperar se hace en GitHub, a mano, con la contraseña del papel.
- **No borra nada del servidor** y el servidor no puede borrar nada de GitHub: no tiene con qué.

## Si algo sale mal

| Qué se ve | Qué hacer |
|---|---|
| Un mail de GitHub "Run failed: Copia" o "Copia workflow run · All jobs have failed" (en inglés) | Abrir la corrida en Actions: el renglón rojo dice por qué. Una vuelta que falla se reintenta sola en la próxima. Si se repite, avisar. Si dice "HTTP 000", el servidor no contestó nada: ya se volvió a probar dos veces y la última copia tiene 30 horas o más (ver abajo) |
| Rojo en Control: "hace más de un día y medio que no sale ninguna" | Mirar Actions → Copia en el repo privado. Lo más probable: el servidor no contesta, se borró `copia-afuera.php`, o se cambió el nombre del repo, de la rama o del proceso (ver abajo) |
| "Este servidor no puede cerrar archivos con contraseña" | Al PHP del hosting le falta el cifrado del ZIP. Avisar |
| Se perdió la contraseña | Las copias cerradas con ella no se abren. Poner una nueva en Control: desde ahí todo sale con la nueva (y las fotos se suben todas de nuevo) |
| "Recuperar" dice que la contraseña no es la de esa copia | Cada versión tiene la suya: probar con el papel de la contraseña que estaba puesta ese día |

### Cuando el servidor no contesta (desde el 14/12/2026)

El 14/12/2026 a las 2:40 la vuelta no pudo conectar con el hosting: cuatro intentos, de 2:40:32 a 2:42:52, todos "Connection timed out". Falló y al dueño le llegó el mail. A las 2:46 el sitio contestaba: se volvió a correr la vuelta y la copia del día salió a las 2:48.

Desde ese día, si el servidor no contesta nada (ni un error: "HTTP 000"), `copia.sh` espera 3 minutos y vuelve a probar, y si sigue, espera 6 más y prueba otra vez. Si ni así contesta:

- **La última copia guardada tiene menos de 30 horas** (`estado/ultima.json` del repo privado): la vuelta termina sin falla, con un aviso amarillo en Actions ("El servidor no contestó en ningún intento..."), y la próxima lo vuelve a intentar. No llega mail.
- **Tiene 30 horas o más, o no se sabe de cuándo es:** falla y llega el mail, como antes.

Cualquier otra respuesta del servidor que no sea la esperada (401, 404 después de la primera copia, 500) falla en el momento, sin esperar, como antes.

**Por qué 30 horas:** la primera copia de cada día sale siempre, así que en un día sin cambios la última puede tener 24 horas o un poco más (GitHub no larga las vueltas a la hora justa). Con 30, una vuelta que no conecta no manda el mail. Si el servidor deja de contestar de verdad, el mail llega en la primera vuelta que encuentra la última copia con 30 horas o más: según a qué hora salió esa copia, entre 30 y 39 horas después. Control se pone en rojo a las 36.

**Cuánto puede durar una vuelta:** cada intento sin respuesta tarda unos 2 minutos y 20 segundos (curl prueba cuatro veces, 20 segundos cada una, con 20 entre una y otra), así que con las dos esperas, unos 16 minutos. El proceso tiene 40, y el tiempo para subir fotos (25 minutos) se sigue contando desde que arrancó la vuelta: esperar no la alarga.

## Si se cambia algo de esto

El servidor solo le da la copia a `.github/workflows/copia.yml` del repo `dmuziottisosa/blackstones-copias`, en la rama `main`, y conoce al repo por su número. Si se le cambia el nombre al repo, al archivo del proceso o a la rama, o se hace otro repo, hay que cambiarlo también en las constantes de `_afuera.php` (`BS_AFUERA_REPO`, `BS_AFUERA_REPO_ID`, `BS_AFUERA_DUENO_ID`, `BS_AFUERA_WORKFLOW`, `BS_AFUERA_EVENTOS`). El repo privado tiene que seguir siendo privado.

Las demás constantes, en `_afuera.php`: `BS_AFUERA_MIN` y `BS_AFUERA_MAX` (largo de la contraseña), `BS_AFUERA_TANDA` y `BS_AFUERA_TANDA_N` (tope de una tanda), `BS_AFUERA_ATRASO` (36 horas: el rojo de Control), `BS_AFUERA_RETOMAR` (3 horas), `BS_AFUERA_FUERA` (carpetas que no entran) y `BS_AFUERA_TEXTO`, `BS_AFUERA_TEXTO_DIAS` y `BS_AFUERA_TEXTO_MAX` (qué registros van con los datos: `.log` y `.txt`, de los últimos 35 días, hasta 64 MB). Los horarios, el tamaño de las tandas, los 30 días y lo que se espera cuando el servidor no contesta (`ESPERAS`, 3 y 6 minutos, y `SIN_COPIA_HORAS`, 30 horas) están en el repo privado (`copia.yml` y `herramientas/copia.sh`).

## Archivos

En este repo:

- `site/public_html/calculadora/api/_afuera.php`: todo el mecanismo (la contraseña, qué entra, armar y cerrar las copias, el token, el estado).
- `site/public_html/calculadora/api/copia-afuera.php`: por donde GitHub viene a buscar la copia.
- `site/public_html/calculadora/api/copias.php`: le pasa a Control el estado de la copia afuera y guarda la contraseña (permiso `copias`, solo administradores, como el respaldo).
- `site/public_html/calculadora/api/registro.php`: el renglón del registro.
- `site/public_html/presupuestos/reportes.php`: la caja "Copia afuera" de Control.

En el servidor, fuera de la web: `bs-data/copia-afuera/ajustes.json` (la contraseña; solo lo lee el servidor) y `estado.json` (cuándo salió la última, el historial de las últimas 30 y el último rechazo).

En el repo privado: `.github/workflows/copia.yml` (Copia), `.github/workflows/recuperar.yml` (Recuperar), `herramientas/copia.sh`, `herramientas/cerrado.py` (comprueba que una copia llegó cerrada), `herramientas/recuperar.py` y `README.md` (cómo anda y cómo se recupera).

## Pruebas

- **Unidad:** 111 comprobaciones del servidor (la contraseña, qué entra, la huella, las tandas, el cifrado, el token, y cuándo hace falta una copia, con el caso de la de la tarde, que pregunta antes de las 6 horas de la del mediodía).
- **De punta a punta, con un GitHub y un emisor de tokens de mentira:** 296 comprobaciones. Sin instalar, sin contraseña, tokens rechazados (firma, vencido, otro repo, otro proceso, otro evento, otro destino), la primera copia, sin cambios, a mano, cambios antes y después de las 3 horas (sube solo lo nuevo), cortada por tiempo y seguida, GitHub que falla al subir y se reintenta, borrar las copias viejas, cambio de contraseña, la contraseña que cambia en el medio de una vuelta (termina sin error y la próxima sale entera con la nueva), recuperar (la última, copias viejas, la de una vuelta que falló, contraseña equivocada, carpeta con cosas, nombre mal escrito), el 7z en partes, y el sistema recuperado comparado con el original pantalla por pantalla.
- **La caja de Control:** 431 comprobaciones en computadora, tablet y celular, claro y oscuro (los estados, el formulario, el contraste).
- **El respaldo de 24 horas, con la copia afuera puesta** (`copias.php` cambió): 16 comprobaciones. La lista, que sin USAR RESPALDO en mayúsculas no vuelve, que los otros roles no entran, volver de verdad con su copia de "antes", y el sistema andando después.
- **La regresión del sistema**, sin fallas.
- **En una máquina de GitHub de verdad** (12/12/2026): el código del servidor de ese commit, con datos inventados y un token real. La regla de producción rechazó al proceso de prueba (solo vale `copia.yml`); tres vueltas (la segunda dijo que no hacía falta; la tercera, a mano, no subió nada nuevo); lo recuperado, idéntico y cada archivo con su hora; el 7z en partes, subido a un release, bajado y abierto; sin la contraseña no se ven ni los nombres; un pedido sin token y un token para otra cosa, rechazados. Borró sus releases al terminar.
- **El proceso Copia, contra el sitio publicado** (12/12/2026, antes del deploy): llegó desde GitHub hasta el hosting, recibió el 404 de que todavía falta el archivo y terminó con un aviso, sin mail de error.

No se probó en producción: desde acá no se puede. La primera copia de verdad es la prueba; Control dice cuándo salió.

**El formato que no se llena** (12/12/2026, más tarde):

- **Unidad:** 156 comprobaciones. Además de las de antes: qué registro va con los datos y cuál no (el límite de los 35 días y el de los 64 MB), que un registro se copia de a pedazos (uno de 8,8 MB, igual byte por byte y con menos de 3 MB de memoria), que la copia de datos sale con bzip2 y los archivos de adentro guardados tal cual, que 7-Zip la abre ("AES-256 BZip2") y con otra contraseña no, que deflate y "sin comprimir" también abren, que un método que el hosting no sabe no deja nada escrito, que si la copia de datos no se puede cerrar comprimida sale sin comprimir (y se abre, y queda anotado), y que un registro a medio escribir se espera y se lee entero. La copia de datos de la prueba pasó de 141.504 a 18.408 bytes.
- **De punta a punta:** 335 comprobaciones. Además de las de antes: una vuelta con el servidor de antes (formato viejo) en el medio, que Recuperar arma igual; el registro que crece y no sube ninguna tanda nueva; y más de 100 copias de datos en el release, con la lista pedida de a páginas, para borrar las viejas y para recuperar la última. El GitHub de mentira da las listas de a 100, como el de verdad.
- **La caja de Control** (431), **el respaldo de 24 horas** (16) y **la regresión del sistema**, sin fallas.
- **En una máquina de GitHub de verdad**, con el código del servidor de ese commit y el de antes, datos inventados y un token real. La regla de producción rechazó al proceso de prueba. Con los mismos datos, la copia del servidor de antes ocupó 139 KB, sin comprimir; la del nuevo, 23 KB, con bzip2 (7-Zip dice "AES-256 BZip2"), y con otra contraseña no abre. El registro que crece no sumó tandas (9 antes, 9 después). Con 113 copias en un release: la lista de a 100 traía 100 y pedida de a páginas, las 113; bajar por nombre trajo las 113, y borrar las viejas borró 106 y dejó las 8 que tenía que dejar (4 primeras de mes de 2025, inventadas, y las 4 de esa prueba). Recuperar sin decir cuál eligió la última, y la copia del formato nuevo y la del viejo volvieron con sus 432 archivos iguales, cada uno con su hora. Sin errores del PHP. Allá corren PHP 8.5, libzip 1.11 y 7-Zip 26; acá, PHP 8.3, libzip 1.7 y 7-Zip 23. El proceso de prueba y sus releases se borraron al terminar.

**Cuando el servidor no contesta** (14/12/2026):

- **Con un servidor de mentira:** 17 casos. Uno es un `curl` que no contesta las primeras veces y después contesta lo que se le pide. Las esperas se cuentan, no se esperan. Cubren:
  - sin respuesta nunca, con la última copia de hace 2, 29, 30 y 40 horas, sin copia anotada y con una fecha que no se entiende;
  - vuelve después de 1 y de 2 intentos;
  - contesta de entrada;
  - contesta 500, 401 y 404 (antes y después de la primera copia);
  - sin esperas, y con tres.

  En cada uno se miró cómo termina, cuánto espera, cuántas veces pregunta y qué dice. Los 17, bien, y shellcheck sin avisos.
- **En GitHub, una vuelta a mano con el código nuevo:** salió bien en 29 segundos. Copió los datos (616 KB, bzip2) y no había fotos por subir.
