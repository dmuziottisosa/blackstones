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

- GitHub pregunta tres veces por día: **03:17, 12:17 y 18:17** de Argentina (la hora la maneja GitHub y a veces se atrasa unos minutos).
- **La de las 03:17 sale siempre** (es la primera del día). Las otras dos salen solo si cambió algo (un dato o un archivo, también una foto nueva) y la última tiene más de 3 horas. Un día sin trabajo deja una sola copia.
- **Por qué 3 horas y no 6:** la hora de la última copia es la de cuando terminó. Si la del mediodía termina 12:18 y la de la tarde pregunta 18:17, todavía no pasaron 6 horas, y con 6 la de la tarde casi nunca saldría (la primera versión lo tenía así y se corrigió antes de entregarla, con su prueba). Con 3 sale aunque GitHub atrase una vuelta, y si poco antes se corrió una a mano, la programada no la repite.
- Si en una vuelta quedaron archivos por subir, la siguiente sale aunque no haya cambios, hasta que esté todo.
- A mano (Actions → Copia → Run workflow) sale siempre.

## Qué entra y qué no

**Los datos:** todos los `.json` de `bs-data` (presupuestos, fichas, contratos, usuarios, Control, el dólar de cada día, los índices). Van enteros en cada copia, leídos con los candados de escritura puestos, como el respaldo: cada copia de datos es una foto del sistema que cierra. Con la última copia de datos sola ya se levanta el sistema. Lleva también la lista de los archivos que había en ese momento, así una copia vieja recupera exactamente lo que había ese día.

**Los archivos** (fotos, planos, PDF, Excel, los ZIP de los presupuestos, los registros de acciones): cada uno sube **una vez**. GitHub lleva la cuenta de lo que ya tiene y pide solo lo que falta, en tandas. Si un archivo cambia, sube de nuevo.

**Los usuarios entran**, con sus contraseñas cifradas y el secreto de la sesión: después de recuperar, cada uno entra con su contraseña de siempre. Por eso, entre otras cosas, todo va cerrado.

**No entran:** el respaldo de 24 horas (`copias/`), la carpeta de la copia afuera (`copia-afuera/`, donde está la contraseña), lo que empieza con punto (candados, marcas), los `.bak` y los `.tmp`, quién está conectado (`usuarios/presencia.json`) y el caché de Instagram (`ig/`).

## Cuánto se guarda

- **Datos:** las copias de los últimos 30 días y, de antes, la primera de cada mes (esas no se borran).
- **Archivos:** no se borra ninguno. Un archivo que se borró del sistema sigue en GitHub; lo que se recupera es lo que figura en la copia de datos elegida.
- **No tiene costo** con la cuenta gratis de GitHub: cada vuelta usa uno o dos minutos de los 2.000 que da por mes para repos privados, y lo que se guarda en Releases no se cobra (cada archivo, hasta 2 GB).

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
| Un mail de GitHub "Run failed: Copia" (en inglés) | Abrir la corrida en Actions: el renglón rojo dice por qué. Una vuelta que falla se reintenta sola en la próxima. Si se repite, avisar |
| Rojo en Control: "hace más de un día y medio que no sale ninguna" | Mirar Actions → Copia en el repo privado. Lo más probable: el servidor no contesta, se borró `copia-afuera.php`, o se cambió el nombre del repo, de la rama o del proceso (ver abajo) |
| "Este servidor no puede cerrar archivos con contraseña" | Al PHP del hosting le falta el cifrado del ZIP. Avisar |
| Se perdió la contraseña | Las copias cerradas con ella no se abren. Poner una nueva en Control: desde ahí todo sale con la nueva (y las fotos se suben todas de nuevo) |
| "Recuperar" dice que la contraseña no es la de esa copia | Cada versión tiene la suya: probar con el papel de la contraseña que estaba puesta ese día |

## Si se cambia algo de esto

El servidor solo le da la copia a `.github/workflows/copia.yml` del repo `dmuziottisosa/blackstones-copias`, en la rama `main`, y conoce al repo por su número. Si se le cambia el nombre al repo, al archivo del proceso o a la rama, o se hace otro repo, hay que cambiarlo también en las constantes de `_afuera.php` (`BS_AFUERA_REPO`, `BS_AFUERA_REPO_ID`, `BS_AFUERA_DUENO_ID`, `BS_AFUERA_WORKFLOW`, `BS_AFUERA_EVENTOS`). El repo privado tiene que seguir siendo privado.

Las demás constantes, en `_afuera.php`: `BS_AFUERA_MIN` y `BS_AFUERA_MAX` (largo de la contraseña), `BS_AFUERA_TANDA` y `BS_AFUERA_TANDA_N` (tope de una tanda), `BS_AFUERA_ATRASO` (36 horas: el rojo de Control), `BS_AFUERA_RETOMAR` (3 horas) y `BS_AFUERA_FUERA` (carpetas que no entran). Los horarios, el tamaño de las tandas y los 30 días están en el repo privado (`copia.yml` y `herramientas/copia.sh`).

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
