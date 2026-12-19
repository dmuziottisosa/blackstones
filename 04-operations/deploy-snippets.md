# Deploy snippets — PowerShell · Base64-inline · raw fetch · infalible

> Estado: **layer-3 active belief.** Adoptado el 2026-05-02 (Base64), evolucionó el 2026-06-25 (GitHub raw fetch para repos públicos).
>
> **Dos patrones canónicos según contexto:**
> 
> **Patrón A: GitHub raw fetch (PÚBLICO, ≤3 años, mantenido)** — Ver § Receta 7. 12 líneas, cero Base64, cero auth. Commit SHA = cache-bust automático.
> 1. La IA modifica el archivo + commit a GitHub.
> 2. La IA emite un bloque PowerShell que descarga desde `raw.githubusercontent.com/{repo}/{sha}/{path}`.
> 3. Vos pegás el bloque. PowerShell descarga → escribe temp → curl FTP upload → borra temp → abre browser.
>
> **Patrón B: Base64 inline (CUALQUIER estado de repo)** — Ver § Receta 1. 6 líneas + Base64 payload. 
> 1. La IA modifica el archivo + commit a GitHub (source of truth).
> 2. La IA emite un bloque PowerShell autocontenido con el archivo entero codificado en **Base64**.
> 3. Vos pegás el bloque. PowerShell decodifica → escribe temp → curl FTP upload → borra temp → abre browser.
>
> **Cuándo usar Receta 7 (raw) vs Receta 1 (Base64):**
> - GitHub raw fetch: **repo es público, archivo existe en commit reciente, queremos el bloque más corto.**
> - Base64: **repo es privado, archivo es nuevo sin commit, o preferís máxima robustez vs. brevedad.**
>
> **Por qué estos patrones funcionan:**
> - Sin auth externa (no GitHub token, no `gh` CLI, no clone).
> - Base64 (Receta 1): ASCII puro — sin quoting, sin escape, sin encoding traps. `FromBase64String` valida byte-por-byte.
> - Raw fetch (Receta 7): HTTP directo a CDN, cache-bust con SHA. Una línea de `curl`, una línea de `FTP upload`.
> - Reproducible: bytes en GitHub = bytes en producción, garantizado.
> - El usuario ve cada paso en consola.

---

## 🔁 Default no negociable

**Si modificás cualquier cosa dentro de `site/public_html/` (landing, calc, imagen, PHP, CSS, JS), tu respuesta TIENE que terminar con un bloque de deploy Base64 listo para pegar.** No esperar que el usuario lo pida.

- 1 archivo cambiado → emitir el bloque de la § Receta 1 con el archivo Base64'd inline.
- Múltiples archivos → emitir varios bloques, uno por archivo, o uno solo armado con la § Receta 9.
- **Para cambios chicos en archivos grandes** (ej: cambiar un teléfono en `calc.html` de 273 KB) → si el cambio es ≤3 reemplazos puntuales, podés usar la § Receta 2 (patch quirúrgico via `-replace`) en vez de re-enviar el archivo entero.

Esta regla NO aplica a cambios fuera de `site/` — esos solo se commitean a GitHub.

---

## 🔑 `.env` minimalista (1 sola vez)

Ubicación: `D:\blackstones\.env`. Crearlo con Notepad, tipearlo a mano (no copy-paste de chat — el markdown autolinkea dominios y rompe el archivo).

```
FTP_HOST=blackstones.com.ar
FTP_USER=u144473384
FTP_PASS=xxx
FTP_REMOTE_BASE=domains/blackstones.com.ar/public_html
```

Cuatro líneas. Nada más. **Si tenés `GITHUB_TOKEN`, `GITHUB_REPO`, `GITHUB_BRANCH` ahí adentro de versiones anteriores de este sistema → eliminalas. Ya no se usan.** Y revocá el PAT en GitHub Settings.

---

## ⚡ Receta 1 — Deploy de un archivo (Base64-inline)

**Forma del bloque que la IA emite:**

```powershell
Get-Content D:\blackstones\.env | ForEach-Object { if ($_ -match '^\s*([^#=]+)=(.*)$') { Set-Item -Path "env:$($matches[1].Trim())" -Value $matches[2].Trim() } }
$serverPath = "RUTA/RELATIVA/AL/WEB_ROOT.html"   # ← lo escribe la IA
$tmp = Join-Path $env:TEMP ("bs_" + [guid]::NewGuid().ToString().Substring(0,8) + [System.IO.Path]::GetExtension($serverPath))
$b64 = @'
BASE64_DEL_ARCHIVO_AQUI
'@
[System.IO.File]::WriteAllBytes($tmp, [System.Convert]::FromBase64String(($b64 -replace '\s','')))
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -T $tmp "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/$serverPath"
Remove-Item $tmp
Start-Process "https://blackstones.com.ar/$serverPath`?v=$([DateTimeOffset]::Now.ToUnixTimeSeconds())"
```

**Notas técnicas:**

- `-replace '\s',''` quita whitespace antes de decodificar — te salva si tu chat client wrappea o agrega newlines en lugares raros.
- `[System.IO.File]::WriteAllBytes` escribe **bytes crudos**, sin BOM, sin encoding intermedio. Lo que está en el Base64 es lo que llega al server.
- `[System.IO.Path]::GetExtension($serverPath)` saca la extensión correcta para el temp (importante para que algunos clientes FTP infieran content-type bien).
- `Start-Process ... ?v=timestamp` rompe cache del browser para que veas el cambio inmediato.

**Si algo falla, vas a ver:**
- `Invalid length for a Base-64 char array` → el Base64 está corrupto o cortado al copiar.
- `curl: (...)` → problema de FTP (revisar `.env`, la red, el path remoto).
- 404 en el browser → el `$serverPath` no es lo que esperabas.

---

## ⚡ Receta 2 — Patch quirúrgico (cambios chicos en archivos grandes)

Para cambios ≤3 reemplazos puntuales en `index.html` o `calc.html` (cambiar un teléfono, una dirección, un precio). Más rápido que re-enviar 273 KB en Base64.

**Forma del bloque que la IA emite:**

```powershell
Get-Content D:\blackstones\.env | ForEach-Object { if ($_ -match '^\s*([^#=]+)=(.*)$') { Set-Item -Path "env:$($matches[1].Trim())" -Value $matches[2].Trim() } }
$serverPath = "calculadora/calc.html"
$tmp = Join-Path $env:TEMP ("bs_patch_" + [guid]::NewGuid().ToString().Substring(0,8) + ".tmp")

# 1. Bajar el archivo del server
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -s -o $tmp "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/$serverPath"
$pre = (Get-Item $tmp).Length

# 2. Hacer el reemplazo (con verificación: el patrón TIENE que existir)
$content = [System.IO.File]::ReadAllText($tmp)
$old = "PATRON_VIEJO_EXACTO"
$new = "PATRON_NUEVO"
if (-not $content.Contains($old)) {
    Remove-Item $tmp
    throw "El patrón '$old' no está en el archivo. Aborto. Nada se subió."
}
$content = $content.Replace($old, $new)
[System.IO.File]::WriteAllText($tmp, $content)

# 3. Subir
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -T $tmp "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/$serverPath"
$post = (Get-Item $tmp).Length
Remove-Item $tmp

Write-Host "OK. Bytes: $pre → $post (diff $($post - $pre))" -ForegroundColor Green
Start-Process "https://blackstones.com.ar/$serverPath`?v=$([DateTimeOffset]::Now.ToUnixTimeSeconds())"
```

**Por qué este patch es "infalible-ish":**

- Usa `.Contains()` antes de `.Replace()` — si el patrón no está, **aborta sin tocar nada**. Cero corrupción silenciosa.
- Usa `String.Replace` (no regex) — match literal, sin sorpresas.
- Imprime diff de bytes — vos chequeás que el cambio sea del tamaño esperado.

**Cuándo NO usar este patrón:**

- Si el reemplazo aparece más de 1 vez y solo querés cambiar uno → mejor Base64 inline (Receta 1) para evitar ambigüedad.
- Si el cambio es más complejo que 3 strings literales → Receta 1.

---

## ⚡ Receta 3 — Verificar que el sitio está vivo

```powershell
"https://blackstones.com.ar/", "https://blackstones.com.ar/calculadora/", "https://blackstones.com.ar/robots.txt" | ForEach-Object {
    try {
        $r = Invoke-WebRequest -Uri $_ -Method Head -UseBasicParsing -TimeoutSec 10
        Write-Host "$($r.StatusCode)  $_" -ForegroundColor Green
    } catch {
        Write-Host "ERROR  $_  $($_.Exception.Message)" -ForegroundColor Red
    }
}
```

---

## ⚡ Receta 4 — Listar el FTP remoto (diagnóstico)

```powershell
Get-Content D:\blackstones\.env | ForEach-Object { if ($_ -match '^\s*([^#=]+)=(.*)$') { Set-Item -Path "env:$($matches[1].Trim())" -Value $matches[2].Trim() } }
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/"
```

Para listar la calc:
```powershell
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/calculadora/"
```

---

## ⚡ Receta 5 — Borrar un archivo del server

```powershell
Get-Content D:\blackstones\.env | ForEach-Object { if ($_ -match '^\s*([^#=]+)=(.*)$') { Set-Item -Path "env:$($matches[1].Trim())" -Value $matches[2].Trim() } }
$serverPath = "_test_archivo_que_no_va.txt"
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -Q "DELE ${env:FTP_REMOTE_BASE}/$serverPath" "ftp://${env:FTP_HOST}/"
```

---

## ⚡ Receta 6 — Bajar (backup) un archivo del server

Útil para auditar producción antes de pisar algo.

```powershell
Get-Content D:\blackstones\.env | ForEach-Object { if ($_ -match '^\s*([^#=]+)=(.*)$') { Set-Item -Path "env:$($matches[1].Trim())" -Value $matches[2].Trim() } }
$serverPath = "calculadora/calc.html"
$dest = "$env:USERPROFILE\Desktop\bs_backup_$($serverPath -replace '/', '_')"
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -o $dest "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/$serverPath"
Write-Host "Bajado a $dest" -ForegroundColor Green
```

---

## ⚡ Receta 7 — Deploy desde GitHub raw (repos públicos, brevedad máxima)

Para repos públicos con historial limpio: en vez de emitir Base64 de 273 KB, pegás un bloque de 12 líneas que descarga directo desde GitHub.

**Forma del bloque que la IA emite:**

```powershell
# === BlackStones · deploy calc.html DESDE GITHUB (repo publico, sin token) ===
Get-Content D:\blackstones\.env | ForEach-Object { if ($_ -match '^\s*([^#=]+)=(.*)$') { Set-Item -Path "env:$($matches[1].Trim())" -Value $matches[2].Trim() } }
$serverPath = "calculadora/calc.html"
$raw = "https://raw.githubusercontent.com/dmuziottisosa/blackstones/33f48926df1a629b7747d0c3baf4edded15d1357/site/public_html/calculadora/calc.html"  # ← actualizar SHA al último commit
$tmp = Join-Path $env:TEMP ("bs_" + [guid]::NewGuid().ToString().Substring(0,8) + ".html")

# 1) Bajar de GitHub (con guards: no 404, tamano razonable, trae el cambio)
curl.exe -L -f -o $tmp $raw
if (-not (Test-Path $tmp) -or (Get-Item $tmp).Length -lt 100000) { throw "Descarga fallo o archivo muy chico. Aborto." }
if (-not (Select-String -Path $tmp -Pattern 'fleteZonaNombre' -Quiet)) { Remove-Item $tmp; throw "El archivo no tiene el cambio esperado. Aborto." }
Write-Host ("Bajados " + (Get-Item $tmp).Length + " bytes de GitHub") -ForegroundColor Cyan

# 2) Subir por FTP a Hostinger
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -T $tmp "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/$serverPath"
Remove-Item $tmp
Write-Host "Subido OK" -ForegroundColor Green
Start-Process "https://blackstones.com.ar/calculadora/?v=$([DateTimeOffset]::Now.ToUnixTimeSeconds())"
```

**Los tres guards (validado end-to-end el 2026-06-25):**

1. **`-L -f` en el download:** `-L` sigue redirects, `-f` hace que curl **falle con exit code** si GitHub devuelve un HTTP error (404, 500). Sin `-f`, curl baja la página HTML de error y la subiría a producción como si fuera la calc. Con `-f`, el archivo nunca se crea y el `Test-Path` aborta.
2. **Guard de tamaño (`< 100000` → throw):** atrapa descargas truncadas o respuestas de error chicas. La calc real pesa ~312 KB; cualquier cosa menor a 100 KB es sospechosa.
3. **Guard de contenido (`Select-String -Pattern 'fleteZonaNombre'`):** confirma que el archivo bajado **tiene el cambio que esperás** antes de pisar la live. Es el guard más importante: te protege de subir un SHA viejo por error. **Cambialo en cada deploy** por un string único del cambio nuevo (ver nota abajo).

**Por qué esta estrategia es limpia:**

- **Commit SHA en lugar de branch:** evita el problema de CDN cache (~5 min de staleness con branch names). SHA = inmutable.
- **Sin Base64:** ~16 líneas legibles vs. 273 KB de ruido. Si lo necesitás copiar a otra machine, es trivial.
- **Sin auth:** `raw.githubusercontent.com` es accesible sin GitHub token. Validado en repos públicos.
- **Reproducible:** el SHA es el hash del commit exacto. Vos podés verificar en GitHub el archivo que vas a bajar.
- **Triple fallback:** si el download falla, devuelve algo chico, o no trae el cambio → aborta **antes** del FTP. La live queda intacta. Cero corrupción silenciosa.

> ⚠️ **El guard de contenido es específico de cada deploy.** El `'fleteZonaNombre'` del ejemplo era el marcador del cambio de junio 2026. Cuando la IA emita un deploy nuevo, tiene que reemplazar ese patrón por un string único del cambio en cuestión (un id nuevo, una función nueva, un texto nuevo). Si lo dejás con el patrón viejo, el guard pasa pero no valida el cambio nuevo.

**Cuándo NO usar Receta 7:**

- Repo es **privado** → GitHub raw exige auth (GITHUB_TOKEN + vos no tenés PAT guardado).
- El archivo **no existe en el commit** → 404 antes de que llegue a FTP.
- El repo es **fork o muy viejo** → raw.githubusercontent.com puede no tener el commit cacheado.
- Querés **máxima robustez sin pensar en detalles** → Receta 1 (Base64) funciona en cualquier contexto.

**Actualización del SHA cuando la IA hace commit:**

La IA va a emitir el bloque ya con el SHA correcto en la URL `$raw` y el guard de contenido ajustado al cambio nuevo. No tenés que editar nada a mano — copiá-pegá-corré. Si por algún motivo necesitás cambiar el SHA vos mismo, está embebido en la URL:

```
https://raw.githubusercontent.com/dmuziottisosa/blackstones/33f48926df1a629b7747d0c3baf4edded15d1357/site/public_html/...
                                                            └──────────── SHA del commit (40 chars) ────────────┘
```

---

## Gotchas conocidas

| Error | Causa | Fix |
|---|---|---|
| `Invalid length for a Base-64 char array` | Base64 corrupto al copiar (truncado, espacios raros, BOM) | Volver a copiar el bloque entero |
| `Invoke-WebRequest: ... 'u144473384'` | En PowerShell, `curl` es alias de `Invoke-WebRequest` | Usar `curl.exe` con extensión |
| `Could not resolve host: ftp.blackstones.com.ar` | Subdominio `ftp.` no existe | Usar `blackstones.com.ar` directo |
| `curl: (67) Access denied: 530` | Password mal | `--user "user:pass"` desde clipboard |
| `curl: (9) Server denied you to change to the given directory` | Path sin `domains/blackstones.com.ar/public_html/` | Usar `FTP_REMOTE_BASE=domains/blackstones.com.ar/public_html` |
| Upload "OK" pero browser 404 | Archivo en home, no en web root | Ídem arriba |
| `.env` con `[blackstones.com.ar](http://...)` | Markdown autolink en chat | Notepad + tipeo manual; o reconstruir con `[char]46` para los puntos del dominio |
| `[[System.IO](http://System.IO).File]::...` o `[r.total](http://r.total)>0` en el script pegado | El chat autolinkea cualquier cadena con forma `palabra.palabra` que parezca dominio o namespace, **incluso dentro de bloques de código** | Ver § "Reglas para que el chat no rompa el script" abajo |
| `curl: (67) Access denied: 500` después de un download silencioso | El download falló (`-s` lo ocultó) → `$tmp` no existe → upload sube archivo de 0 bytes | Sacar el `-s` del `curl` de download; agregar `if (-not (Test-Path $tmp))` guard |
| Variables del `.env` aparecen vacías en `Write-Host` pero curl funciona OK | Es display-only: el chat autolinkea valores que parecen dominio en el output del terminal cuando se copia de vuelta al chat. El valor real está OK | Ignorar el display, confiar en que curl funcione |
| `curl: (22) The requested URL returned error: 404` en Receta 7 | El SHA o el path en la URL `$raw` están mal, o el archivo no existe en ese commit | Verificar el SHA en GitHub; `-f` ya aborta sin tocar producción |
| `El archivo no tiene el cambio esperado. Aborto.` en Receta 7 | El guard `Select-String` no encontró el patrón → bajaste un SHA viejo, o el patrón del guard quedó del deploy anterior | Confirmar que el SHA es el del commit nuevo; actualizar el `-Pattern` al string del cambio actual |
| `curl: (28)` timeout de FTP **siempre en el archivo ~29**, aunque el archivo esté bien | El FTP de Hostinger bloquea la IP unos minutos si se abren muchas conexiones seguidas (una por archivo) | Esperar ~15 min. Subir en lote: **una conexión por carpeta** con `curl -T "{a,b,c}" ftp://.../carpeta/` (ver § Receta 8) |
| El guard del script falla con un texto que **tiene tilde** (`CATÁLOGO`) | PowerShell pegado desde el chat puede cambiar `Á` por `A` | Los guards de contenido van **sin tildes ni ñ** (ej.: un nombre de función) |
| Aparece "Deploy OK" o "Subidos N archivos" aunque hubo un error antes | Pegado en la consola, cada renglón suelto corre por su cuenta: después de un `throw`, PowerShell sigue con los de abajo. Pasa aunque se pegue el bloque entero de una vez (24/11/2026) | Envolver el bloque en `& { try { … } catch { … } }` (ver § Receta 9) |
| `… bajo con N bytes y se esperaban M` o `Bajo mal … (N bytes)` en todos los intentos | El bloque que se pegó no es el que se probó: alguien reescribió los tamaños en vez de copiarlos | Armar el bloque con `04-operations/tools/bloque-deploy.py` y entregarlo copiado del archivo (ver § Receta 9) |

---

## ⚡ Receta 8 — Muchos archivos (decenas o cientos) sin que el FTP bloquee

Validada en oct 2026 con 301 archivos (miniaturas del catálogo). Ver el bloque completo en el hilo del commit `69d4efc`; la forma es:

1. **Manifiesto en el repo** (`04-operations/deploy-manifests/AAAA-MM-tema.txt`): una ruta por línea, relativa a `site/public_html`, con el `index.html` (o el archivo que "activa" el cambio) **al final**.
2. **Bajar todo de GitHub raw a una carpeta temporal** (HTTP, no toca el FTP).
3. **Subir una carpeta por conexión**: `Push-Location` a la carpeta local y `curl.exe --ftp-create-dirs -T "{f1,f2,...}" "ftp://HOST/BASE/carpeta/"`. Curl reutiliza la conexión para todos los archivos del glob.
4. **Verificar por HTTP** que todos los archivos respondan 200 **antes** de subir el archivo que los activa.
5. Recién ahí, subir el `index.html`.

Por qué el orden importa: si algo falla a mitad de camino, la página publicada sigue siendo la vieja y nunca apunta a archivos que no están.

---

## ⚡ Receta 9 — Varios archivos de un commit, con el bloque armado por un programa

Para subir de 2 a 100 archivos de un commit (páginas, fotos). Es la Receta 7 para varios archivos, con dos reglas que salieron de un deploy fallido el 24/11/2026.

**Qué pasó.** El bloque probado estaba bien. El que se pegó en el chat tenía cuatro tamaños de fotos mal: se reescribió en vez de copiarse. La revisión de tamaños frenó la bajada y no se subió nada, pero la consola siguió con los renglones de abajo, dijo "Subidos 8 archivos" y abrió el navegador en un 404.

**Regla 1: el bloque lo arma un programa y se entrega copiado del archivo que deja.** `04-operations/tools/bloque-deploy.py` saca los tamaños del commit. Antes de entregar se muestra el archivo entero (`cat`) en la misma respuesta y se copia de ahí, letra por letra. No se reescribe de memoria ni se "completa" un bloque que se vio a medias.

**Regla 2: el bloque va entero adentro de `& { try { … } catch { … } finally { … } }`.** Pegado en la consola de PowerShell, cada renglón suelto se ejecuta por su cuenta: un `throw` corta ese renglón y la consola sigue con los de abajo. Pasa siempre, aunque se pegue todo junto. Adentro de `& { }` el bloque es una sola instrucción: un error corta todo, se lee en un renglón que empieza con `ERROR:` y los temporales se borran igual.

Adentro del bloque: solo ASCII, sin tabulaciones y sin renglones vacíos (en una consola sin PSReadLine, un renglón vacío corta el bloque por la mitad). El programa lo comprueba.

**Uso:**

```
python3 04-operations/tools/bloque-deploy.py <commit> <salida.ps1> "<titulo sin tildes>" "<url que se abre al final>" ruta[=marca] [ruta[=marca] ...]
```

- Las rutas van relativas a `site/public_html` y en el orden en que se suben: lo que activa el cambio (la página que apunta a lo demás) va al final.
- `=marca`, en los archivos de texto: un texto corto que el archivo tiene que traer. Sin tildes.
- El commit tiene que estar subido a GitHub: el programa lo comprueba.

**Qué hace el bloque:** baja todo de GitHub a archivos temporales; revisa el tamaño exacto de cada uno y, en los de texto, la marca; recién ahí sube por FTP, creando las carpetas que falten; si la página que abre es una de las que subió, se la pide al sitio y dice si ya responde con lo nuevo; abre el navegador.

**Hasta 25 archivos sube de a uno; con más de 25 (hasta 100), todos en una sola conexión.** El FTP de Hostinger bloquea la IP unos minutos cerca de las 29 conexiones seguidas, y de a uno cada archivo es una conexión. Con más de 25, el programa arma el bloque para que `curl` los suba todos de una vez (`-T archivo destino` por cada uno, con `--fail-early`): es una sola conexión, corta en el primer error y, como lo que activa el cambio va último, la página solo se sube si subió todo lo demás. A cambio, si falla no dice en qué archivo fue. Se usó por primera vez el 24/11/2026, con 39 archivos (38 fotos y la landing).

**Qué dice cuando algo falla** (un renglón, y no hace nada más):

| Dice | Qué es |
|---|---|
| `ERROR: No se pudo leer D:\blackstones\.env…` | Falta el `.env`, o le faltan datos |
| `ERROR: No se pudo bajar … de GitHub (curl 22)…` | El commit o la ruta no existen en GitHub |
| `ERROR: … bajo con N bytes y se esperaban M…` | Bajó cortado, o el bloque no es el que se probó (Regla 1) |
| `ERROR: … no es el archivo esperado…` | El archivo no trae su marca |
| `ERROR: Fallo la subida de … (curl 67). Se habian subido 0 de N…` | `curl 67`: usuario o clave del FTP. `curl 9`: la carpeta. `curl 28`: el FTP no responde; si hubo muchas subidas seguidas, esperar 15 minutos |
| `ERROR: Fallo la subida (curl N). Pudo quedar subida una parte…` | Lo mismo, en un bloque de más de 25 archivos: no dice cuál falló. La página va última: salvo que haya fallado justo en ella, el sitio sigue como estaba. Se vuelve a pegar el bloque entero |
| `OJO: se subio todo, pero la pagina todavia no responde con lo nuevo…` | Subió bien. El sitio puede tardar un minuto en entregar la página nueva |

**Un parche (Receta 2) lleva el mismo freno.** Ejemplo probado el 24/11/2026: `04-operations/deploy-manifests/2026-11-24-link-trabajos.ps1`, que suma un link a `index.html` sin subirlo entero. Además de lo de la Receta 2: comprueba que el archivo bajó entero (termina en `</html>`), que cada lugar que toca esté una sola vez y que el tamaño final sea exactamente el de antes más lo que suma (si no, no sube); conserva los saltos de línea que tenga el servidor; no hace nada si el cambio ya está; y al final le pide la página al sitio. Los textos con tildes o flechas se arman con `[char]`, para que el bloque sea todo ASCII. Sirve cuando el `index.html` del servidor puede no ser el del repo: el parche no arrastra lo que esté en el repo y todavía no se subió.

**Cómo se probó (24/11/2026).** Contra un FTP local con la misma forma que el de Hostinger, con `curl` y con la bajada de GitHub de verdad, de tres maneras: corrido entero, entrando por la consola renglón por renglón y pegado tecla por tecla en una consola con PSReadLine. Casos: todo bien; un tamaño mal; el FTP rechaza un archivo a mitad de camino (quedan subidos los anteriores y lo dice); falta el `.env`; el commit no existe; la clave del FTP está mal; un archivo de texto sin su marca. El bloque de antes, con un tamaño mal y pegado renglón por renglón, repite lo que vio el dueño. Las pruebas no están en el repo.

El bloque de más de 25 archivos se probó ese mismo día con 39 (38 fotos y la landing), pegado tecla por tecla contra el mismo FTP local: subió todo en una sola conexión y cada archivo quedó igual al del commit. Y con tres fallas: el FTP rechaza un archivo a mitad de camino (quedan subidos los anteriores, la página no se toca y lo dice); un tamaño mal (no sube nada); la clave del FTP mal (no sube nada). Lo que no se pudo probar acá es el bloqueo de Hostinger en sí: que una sola conexión lo evita viene de la Receta 8, validada con 301 archivos.

---

## ⚡ Receta 10 — Las reglas de acceso de la calculadora (`calculadora/.htaccess`), con vuelta atrás

**Qué cierran.** `site/public_html/calculadora/.htaccess` hace que el servidor responda 403 a quien pida directo `.auth_attempts.json` (los ingresos fallidos: IP y usuario), `auth_check.php`, `auth_config.php` y cualquier archivo que empiece con punto. **A quien pida directo `calc.html` (la calculadora entera, con la lista de precios) lo manda a `/calculadora/`, que pide el usuario como el resto del sistema** y, con usuario, abre la calculadora (dueño, 15/12/2026: "que pida el mismo login que si hace presupuestos, relacion-contrato y todos los demas"; hasta ese día, `calc.html` también daba 403). Nada del sistema los pide por la web: `index.php` y `colors-db.php` leen `calc.html` del disco.

**Qué pasó (28/11/2026).** Las reglas estaban en el repo desde junio, pero en el servidor no aplicaban: `/calculadora/calc.html` y `/calculadora/.auth_attempts.json` respondían 200 sin usuario. Se encontró al comparar la calculadora publicada con el repo. Ese día se entregó el bloque de esta receta; si se pegó, lo dice la comprobación de abajo.

**El 15/12/2026 seguía abierta.** La comprobación de abajo dio 200 en los cuatro. `calc.html` era idéntica, byte por byte, a la del repo, y `.auth_attempts.json` se entregaba entero (50 bytes). `auth_check.php` y `auth_config.php` daban 200 pero vacíos: el servidor los ejecuta y no muestran nada. Las reglas de `calculadora/api/` sí aplicaban (`_config.php` y `_tablero.php`, 403). Lo más probable es que el `.htaccess` de `calculadora/` no esté en el servidor, pero desde afuera no se puede saber: pedirlo da 403 igual, porque el servidor no entrega ningún `.ht*`. Se encontró al ir a comparar los precios de una cotización con los de la calculadora publicada. El bloque de esta receta cubre cualquiera de los casos. Ese mismo día el dueño vio la captura de la calculadora abierta sin usuario y pidió que pidiera el ingreso: las reglas cambiaron (commit `96868be`, decision log `01-strategy/decision-log/2026-12-15-calc-html-pide-el-usuario.md`) y se le entregó el bloque.

**El 18/12/2026 ya cerraba.** La comprobación de abajo, desde afuera y sin usuario, dio lo esperado: `calc.html`, 302 a `/calculadora/`; `.auth_attempts.json`, `auth_check.php` y `auth_config.php`, 403; `login.php`, 200. El dueño pegó el bloque entre el 15 y el 18/12/2026.

**Cómo se comprueba desde afuera** (sin usuario; conviene después de cualquier deploy de la calculadora):

```
for u in calc.html .auth_attempts.json auth_check.php auth_config.php login.php; do curl -s -o /dev/null -w "%{http_code} %{redirect_url} $u\n" https://blackstones.com.ar/calculadora/$u; done
```

`calc.html` tiene que dar 302 a `https://blackstones.com.ar/calculadora/`; los tres siguientes, 403; y `login.php`, 200.

**Por qué no va con `bloque-deploy.py`.** Un `.htaccess` con una regla que el servidor no acepta deja todo `/calculadora/` con error 500: nadie entra al sistema. Y desde acá no se puede probar contra el LiteSpeed de Hostinger. Por eso tiene su programa:

```
python3 04-operations/tools/bloque-htaccess.py <commit> <salida.ps1>
```

**Qué hace el bloque:**

1. Baja las reglas de GitHub y las revisa (tamaño exacto y una marca).
2. Anota cómo responde el sitio antes: el ingreso, `/calculadora/`, un endpoint y el tablero. Si el ingreso no da 200, no toca nada. Si lo que hay que cerrar ya está cerrado, tampoco.
3. Baja por FTP las reglas que haya en el servidor. Si hay, deja una copia en el servidor, fuera de la web (`respaldo-htaccess/`, al lado de `bs-data/`). Si no puede saber si hay, no toca nada.
4. Sube las reglas nuevas y comprueba: `calc.html` manda a `/calculadora/`, los otros tres dan 403 y todo lo demás responde igual que antes. Si algo cambió, vuelve atrás solo.
5. Abre la calculadora y le pregunta a la persona si le abre con su usuario (`S` o `N`). Con `N`, vuelve atrás.

Volver atrás es subir de nuevo las reglas que había; si no había, un archivo con un solo comentario, que es lo mismo que no tener reglas. **El bloque no borra nada del servidor.**

**Qué dice:**

| Dice | Qué es |
|---|---|
| `LISTO: quedo cerrado. Para verlo: …` | Subió, cerró (`calc.html` manda al ingreso y los otros tres dan 403) y la persona confirmó que la calculadora abre |
| `LISTO: ya estaba cerrado. No se cambio nada.` | Las reglas ya aplicaban |
| `OJO: … pero falta esto: …` y después `LISTO: las reglas quedaron subidas, pero falta que cierren.` | Subieron y no rompieron nada, pero el servidor no las aplica, o no todas: dice cuáles (por ejemplo, `calc.html abre sin usuario (200)`). Comprobar desde afuera en unos minutos; si sigue igual, el servidor no acepta esa regla en esa carpeta |
| `Se volvio atras…` y `ERROR: Con las reglas nuevas cambio la respuesta de…` | El servidor respondió distinto con las reglas (por ejemplo, 500). Quedó como estaba |
| `Se volvio atras…` y `ERROR: Dijiste que la calculadora no abre.` | La persona contestó `N`. Quedó como estaba |
| `No se pudo escribir en el servidor (curl N), pero el sistema responde igual que antes.` | El FTP no dejó subir. No cambió nada |
| `ERROR: … No se cambio nada.` | Falló antes de tocar: el `.env`, GitHub, el FTP o la página de ingreso |
| `ATENCION: el sistema NO responde como antes…` | No se pudo volver atrás. Hay que subir a mano las reglas anteriores (si había, la copia está en `respaldo-htaccess/`) |

**Cómo se probó (28/11/2026).** Con Apache 2.4 y PHP de verdad: el servidor de pruebas de siempre (`php -S`) no mira los `.htaccess`.

- **Las reglas.** Las 61 páginas y endpoints de `calculadora/` y `presupuestos/`, pedidas sin usuario y con usuario, con las reglas y sin ellas. Lo único que cambia son los cuatro archivos, que pasan a 403. Con usuario, la calculadora abre con su lista de colores.
- **El bloque.** Pegado tecla por tecla en una consola con PSReadLine, contra un FTP local con la forma del de Hostinger y el sitio servido por ese Apache. Doce casos: todo bien; contesta cualquier cosa y después `N`; había reglas viejas (queda la copia y, con `N`, vuelven); el servidor da 500 con las reglas (vuelve solo, sin preguntar); el servidor las ignora; el FTP rechaza la subida, con y sin reglas viejas; el ingreso no responde antes de empezar; ya estaba cerrado; el FTP no contesta; hay reglas que el FTP no deja bajar; falta el `.env`. En todos, lo que quedó en el servidor es lo que dice el mensaje, y no quedan temporales.

Lo que no se pudo probar es el LiteSpeed de Hostinger. Lo que se sabe de él: las reglas de `calculadora/api/.htaccess`, escritas igual, sí aplican (los `_*.php` responden 403).

**Cómo se probó la regla que manda al ingreso (15/12/2026).** Igual que el 28/11: Apache 2.4 y PHP 8.3, sobre el sistema de prueba con usuarios de prueba.

- **Las reglas.** Las 68 páginas y endpoints de `calculadora/` y `presupuestos/`, sin usuario y con usuario, sin reglas (como el servidor hoy), con las de antes y con las nuevas. Lo único que cambia son los cuatro archivos. Ninguna dirección entrega la calculadora sin usuario; con usuario, `/calculadora/` la abre.
- **Formas raras de pedir `calc.html`.** Fueron 19: barras dobles, `./`, `../`, letras codificadas (`%63alc.html`, `calc%2Ehtml`), una `/` al final, mayúsculas, `?x=1`, y los métodos HEAD y POST. Todas mandan al ingreso o dan 404.
- **El bloque.** Corrido en PowerShell 7.4, contra un FTP local sobre ese Apache. Fueron diez casos:
  - el servidor de hoy, sin reglas, con S;
  - ya cerrado;
  - con las reglas de noviembre, con S (queda la copia);
  - con las reglas de noviembre, con N (vuelven las de noviembre);
  - sin reglas, con N;
  - el servidor da 500 con las reglas (vuelve solo);
  - el servidor las ignora (dice qué falta);
  - el FTP no deja escribir, con reglas antes y sin reglas;
  - falta el `.env`.

  En todos, lo que quedó en el servidor es lo que dice el mensaje, y no quedan temporales.

Sigue sin poder probarse el LiteSpeed de Hostinger. Por eso el patrón de la regla, `(^|/)calc\.html(/.*)?$`, vale tanto si compara la dirección entera como si compara solo el nombre. El bloque tampoco se probó en el PowerShell de Windows (5.1). Las partes nuevas usan lo mismo que las que ya estaban.

**Los precios también están en el repo.** `calc.html` vive en GitHub y el repo es público: el deploy baja de ahí sin llave. Cerrar la web le cierra la puerta a quien prueba direcciones en el sitio, no a quien conozca el repo. `.auth_attempts.json` no está en el repo: ese queda cerrado del todo.

---

## Reglas para que el chat no rompa el script (anti-autolink)

El chat autolinkea cualquier patrón `palabra.palabra` o `palabra.palabra.palabra` que parezca dominio/TLD/namespace, convirtiéndolo en `[texto](http://texto)`. Esto pasa **dentro de bloques de código** y **al copiar el output del terminal de vuelta al chat**. Si tu script tiene esos patrones, el paste rompe la sintaxis de PowerShell.

**Patrones tóxicos a evitar en el script:**

| Tóxico (autolinkea) | Reemplazo seguro |
|---|---|
| `[System.IO.File]::...` | `[IO.File]::...` (PowerShell auto-resuelve `System.*`) |
| `[System.Text.Encoding]::...` | `[Text.Encoding]::...` |
| `[System.Text.UTF8Encoding]::new(...)` | `[Text.UTF8Encoding]::new(...)` |
| `[System.Convert]::...` | `[Convert]::...` |
| `[System.IO.Path]::...` | `[IO.Path]::...` |
| Strings con `r.total`, `data.json`, `config.ini`, etc. dentro de patrones literales | Truncar el marcador antes del patrón tóxico (usar parte ÚNICA pero sin la palabra-con-punto) |
| `blackstones.com.ar` en el `.env` o como literal | Construir por concatenación: `"blackstones" + [char]46 + "com" + [char]46 + "ar"` |
| `FTP_HOST=valor` con valor = dominio puro en .env | El valor literal en .env es OK (PowerShell lo lee correctamente). Solo evitar imprimirlo en chat con `Write-Host` |

**Patrones seguros que igual hay que cuidar:**

- `—` (em-dash, U+2014): la mayoría de chats lo preservan en UTF-8, pero si el clipboard mangle → usar `[char]8212`.
- `ó / á / í` (acentos): generalmente OK en UTF-8, pero para máxima seguridad usar `[char]243` (ó), `[char]225` (á), etc.
- `·` (middle dot, U+00B7): `[char]183`.
- `°` (degree sign, U+00B0): `[char]176`.
- Backticks `` ` ``: `[char]96` o escapar con `` `` ``.

**Antes de emitir un deploy block:**

1. Re-leer el script en busca de `[System.X.Y]` → reemplazar por `[X.Y]`.
2. Re-leer los marcadores de patches en busca de strings con punto-tipo-dominio → truncar o usar otro marcador único.
3. Si hay caracteres no-ASCII en marcadores críticos (los que `.Contains()` necesita matchear) → considerar `[char]X` para los más sensibles.

---

## Patrón validado: download + multi-patch + upload (Receta 2 evolucionada)

Estructura base que ya funcionó end-to-end (cambios en `calc.html` el 2026-05-02):

```powershell
# Cargar .env y validar
Get-Content D:\blackstones\.env | ForEach-Object { if ($_ -match '^\s*([^#=]+)=(.*)$') { Set-Item -Path "env:$($matches[1].Trim())" -Value $matches[2].Trim() } }
if (-not $env:FTP_HOST -or -not $env:FTP_USER) { throw ".env no cargo bien, aborto" }

$serverPath = "RUTA_AL_ARCHIVO"
$tmp = Join-Path $env:TEMP ("bs_" + [guid]::NewGuid().ToString().Substring(0,8) + ".html")

# Download SIN -s para ver errores reales
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -o $tmp "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/$serverPath"
if (-not (Test-Path $tmp)) { throw "Download fallo, no se creo el temp" }
$pre = (Get-Item $tmp).Length
Write-Host "Bajados $pre bytes" -ForegroundColor Cyan

# Leer + normalizar line endings (CRLF -> LF para que los patches matcheen)
$content = [IO.File]::ReadAllText($tmp, [Text.Encoding]::UTF8)
$origCRLF = $content.Contains("`r`n")
$content = $content -replace "`r`n", "`n"

# Char codes para no-ASCII / autolink-trampa
$LF = [char]10
$BT = [char]96
$EM = [char]8212

# === Patches con .Contains() guard cada uno ===
$o1 = '...'
$n1 = '...'
if (-not $content.Contains($o1)) { Remove-Item $tmp; throw "P1 marcador no encontrado" }
$content = $content.Replace($o1, $n1)

# ... más patches ...

# Restaurar line endings originales (si era CRLF)
if ($origCRLF) { $content = $content -replace "`n", "`r`n" }

# Guardar UTF-8 sin BOM
[IO.File]::WriteAllText($tmp, $content, [Text.UTF8Encoding]::new($false))

# Upload
curl.exe --user "${env:FTP_USER}:${env:FTP_PASS}" -T $tmp "ftp://${env:FTP_HOST}/${env:FTP_REMOTE_BASE}/$serverPath"
$post = (Get-Item $tmp).Length
Remove-Item $tmp

Write-Host "OK. Bytes: $pre -> $post (diff $($post - $pre))" -ForegroundColor Green
Start-Process "https://blackstones.com.ar/$serverPath`?v=$([DateTimeOffset]::Now.ToUnixTimeSeconds())"
```

**Por qué esta estructura es robusta:**

1. **`if (-not $env:FTP_HOST...)` early abort:** detecta `.env` corrupto antes de tocar nada.
2. **`-o $tmp` sin `-s`:** errores de download se ven inmediatos.
3. **`Test-Path $tmp` guard:** atrapa download silencioso fallido.
4. **Cyan banner del tamaño bajado:** confirma que el archivo llegó.
5. **Normalización de line endings:** los patches multi-line matchean independientemente de si el FTP devuelve LF o CRLF.
6. **Cada patch con `.Contains()` guard:** si un marcador no está, aborta antes de tocar el server. La live queda intacta.
7. **`[IO.File]` y `[Text.Encoding]` (sin `System.`):** evita el chat-autolink trap.
8. **UTF-8 sin BOM al escribir:** preserva encoding del archivo original sin agregar bytes.
9. **`$post - $pre` final:** muestra el diff de bytes para verificación visual rápida.
10. **`Start-Process` con cache-bust:** abre el browser con `?v=timestamp` para evitar caché.

---

## Checklist mental antes de cualquier deploy

1. ¿La IA me commiteó el cambio en GitHub? (Mirar el último commit en la branch.)
2. ¿El `$serverPath` en el bloque corresponde al archivo que edité?
3. ¿El `.env` tiene los 4 valores y el `FTP_HOST` está limpio?
4. ¿El bloque PowerShell pasó por la "anti-autolink check" (sin `[System.X]`, sin `r.total` en marcadores)?
5. ¿Es viernes 18:00? Si sí, **no.**
6. Si el deploy toca la landing: ¿el `index.html` publicado es el del repo? Se baja (`curl https://blackstones.com.ar/`) y se compara. El 24/11/2026 el repo traía un cambio que nunca se había subido; un deploy del archivo entero lo habría publicado sin que nadie lo pidiera.
