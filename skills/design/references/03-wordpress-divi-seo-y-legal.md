# WordPress + Divi Child, Blog SEO (10 Artículos), Legal y Playwright QA

## 1. Arquitectura Dual de Temas WordPress (Local Rápido + Divi Producción)
Para iterar a máxima velocidad en local y entregar compatibilidad real con **Divi** en producción:
1. **`<prefijo>-starter` (Entorno Local / Autónomo):** Tema ligero que implementa `header.php`, `footer.php`, `front-page.php`, `page.php`, `home.php` (archivo del blog), `single.php` (artículo + Schema + FAQs), `style.css` y JS sin dependencias pesadas.
2. **`divi-child-<cliente>` (Entrega para Producción con Divi):** Tema hijo espejo que hereda `Divi`, carga el mismo `style.css`, JS, `header.php`, `footer.php`, `home.php`, `single.php`, diferimiento no bloqueante de Font Awesome y los mismos shortcodes (`[<prefijo>_latest_posts]`). Cada cambio en CSS, JS, `footer.php` o shortcodes se sincroniza en ambos temas.
3. **Filtro crítico `wpautop`:** Desactiva `wpautop` condicionalmente solo cuando el contenido de la página incluye clases estructuradas (`class="<prefijo>-"`), evitando que WordPress rompa `<svg>`, `<canvas>`, `<details>` o cuadrículas CSS con etiquetas `<p>` y `<br>` sueltas.
4. **Endpoints REST + CPT de Solicitudes/PQR:** Registra un Custom Post Type privado (ej. `<prefijo>_solicitud`) en WP-Admin + endpoint REST `POST /wp-json/<prefijo>/v1/solicitud` con validación de campos, autorización de Habeas Data, generación automática de **número de radicado único** y respuesta JSON clara para el formulario.

---

## 2. Entorno Local Paso a Paso (PHP + MariaDB + WordPress + WP-CLI + MCP)
Cuando el entorno no exista aún en Windows/macOS/Linux:
1. **Binarios portables por cliente** dentro de `<cliente>/wordpress-local/`:
   - `runtime/php/` (PHP 8.2/8.3 con extensiones `mysqli`, `gd`, `curl`, `zip`, `mbstring`, `openssl`, `intl`, `fileinfo` habilitadas en `php.ini`).
   - `runtime/mariadb/` + `db-data/` corriendo como daemon local en puerto dedicado libre (ej. `3307`): `mariadbd --datadir=... --port=3307 --bind-address=127.0.0.1 --console`.
   - `runtime/wp-cli.phar` y carpeta `site/` para el core de WordPress.
2. **Instalación automatizada WP-CLI:**
   ```powershell
   php -c php.ini wp-cli.phar --path=site core download --locale=es_CO
   php -c php.ini wp-cli.phar --path=site config create --dbname=wp_cliente --dbuser=root --dbpass="" --dbhost="127.0.0.1:3307" --dbprefix="cli_"
   php -c php.ini wp-cli.phar --path=site core install --url="http://127.0.0.1:8085" --title="Nombre Marca" --admin_user="admin" --admin_password="..." --admin_email="..." --skip-email
   php -c php.ini wp-cli.phar --path=site rewrite structure "/%postname%/"
   ```
3. **Configuración crítica en `wp-config.php` y `router.php`:**
   - En Windows con `php -S` mono-hilo añade siempre:
     `define( 'WP_ENVIRONMENT_TYPE', 'local' );`
     `define( 'DISABLE_WP_CRON', true );` (evita deadlocks de loopback HTTP sobre un único worker PHP)
     `define( 'FS_METHOD', 'direct' );` (permite instalar/borrar plugins sin FTP)
   - Usa [`../assets/starter-templates/router.php`](../assets/starter-templates/router.php) al lanzar `php -S 127.0.0.1:<puerto> -t site router.php`.
   - **Nota sobre PowerShell y concurrencia:** Usa `;` en lugar de `&&` entre comandos PowerShell, escribe lógica compleja en archivos `.py` o `.php` en vez de strings inline largos, y **nunca** ejecutes bucles WP-CLI pesados al mismo instante que Playwright navega contra `php -S` mono-hilo.
4. **Lanzadores por Lotes a Doble Clic (`ARRANCAR-SITIO.bat` y `DETENER-SITIO.bat`):**
   - **Objetivo de autonomía total:** El usuario debe poder encender y apagar cualquier proyecto local con un simple doble clic desde el Explorador de Windows, sin necesidad de solicitarlo al asistente ni abrir consolas manualmente.
   - **Ubicación obligatoria dual:** Depositar `ARRANCAR-SITIO.bat` y `DETENER-SITIO.bat` tanto en la **raíz del proyecto** (`<cliente>/`) como en `<cliente>/wordpress-local/`.
   - **Desacoplamiento de Procesos WMI:** `iniciar-wordpress.ps1` debe lanzar MariaDB y PHP usando `Invoke-CimMethod -ClassName Win32_Process -MethodName Create` (o `cmd.exe /c start /b`) para que los procesos de servidor queden desacoplados del Job Object de la consola; al cerrarse la ventana CMD, el servidor continúa activo en segundo plano.
   - **Apertura Automática del Navegador:** `ARRANCAR-SITIO.bat` verifica la escucha del puerto y lanza automáticamente `start <URL>` abriendo el navegador predeterminado del usuario.
   - **Despliegue y Mantenimiento Automatizado:** Utilizar [`../scripts/deploy_local_bats.py`](../scripts/deploy_local_bats.py) o las plantillas base en [`../assets/starter-templates/`](../assets/starter-templates/) para crear o actualizar estos scripts en todos los proyectos existentes y futuros.
5. **Esquema `mu-plugins` y MCP:** Toma [`../assets/starter-templates/mu-brand-bridge.php`](../assets/starter-templates/mu-brand-bridge.php) como base para: Application Passwords HTTP en local, seguridad HTTP (`X-Frame-Options`, `nosniff`, `xmlrpc_enabled => false`), puente **CF7 + Flamingo + Radicado**, **Rank Math JSON-LD sin duplicación** y habilidades WP-MCP (`list-pages`, `upsert-page`, `list-posts`, `upsert-post`, `list-solicitudes`).
6. **Divi vs Starter local + Separadores Divi y Reseñas de Google:**
   - Si no se dispone del `.zip` comercial de `Divi` en local, desarrolla y sirve en `<prefijo>-starter` manteniendo `divi-child-<cliente>` exactamente sincronizado (`style.css`, `functions.php`, `header.php`, `footer.php`, `home.php`, `single.php`, `assets/`) para entrega inmediata en producción.
   - **Separadores Divi 1:1 (`divi-dividers.php`):** Carga [`../assets/starter-templates/divi-dividers.php`](../assets/starter-templates/divi-dividers.php) desde `functions.php` en ambos temas (`starter` y `divi-child`) para renderizar transiciones estilo Divi (`curved-layered`, `slant-rounded`, `wave-dual`, `arch-soft`, `step-editorial`, `mountains-peak`, `diagonal-split`). Al migrar bloques al *Divi Visual Builder*, replica el equivalente exacto en `Section Settings > Design > Dividers` (Top/Bottom Divider Style, Color, Height, Flip/Repeat).
   - **Conexión Real a Reseñas de Google (`google-reviews-widget.php`):** Carga [`../assets/starter-templates/google-reviews-widget.php`](../assets/starter-templates/google-reviews-widget.php) desde `functions.php` y usa `[brand_google_reviews title="Opiniones" accent="<color>" btn_color="<acento>"]`. Configura el **Google Place ID** y **Places API Key** en **WP-Admin > Ajustes > Reseñas de Google** para traer calificaciones reales con caché de 12 horas, estrellas, *powered by Google*, flechas y enlaces oficiales a `"Añadir opinión"` y `"Todas las opiniones"`.
7. **Siembra idempotente (`--pages-only`):** Programa el script de sembrado de contenido en Python leyendo primero el ID real de los formularios CF7 creados y soportando `--pages-only` para reinyectar HTML de páginas sin duplicar artículos ni volver a importar portadas `1200x675`.

### Flujo exacto para las 10 portadas del Blog (`1200x675`) y Fondos WebP
1. Usa fotografías reales de stock o del cliente **sin texto, letras ni logos falsos** coherentes con la estética extraída.
2. Convierte y comprime **todas las imágenes PNG/JPG a `.webp`** ejecutando [`../scripts/convert_to_webp.py`](../scripts/convert_to_webp.py) (`--fit 1200x675 --quality 82` para portadas/cards y `--max-width 1920 --quality 82` para fondos de secciones `.brand-bg-photo-section`).
3. Impórtalas en WordPress con `wp media import <ruta.webp> --title="..." --alt="..." --porcelain` y asígnalas como imagen destacada (`set_post_thumbnail`) de cada uno de los 10 artículos; al ejecutar luego `scripts/optimize_wp_stack.py`, `Converter for Media` asegurará compatibilidad integral en `/uploads/`.

---

## 3. Metodología Maestra de Artículos SEO Pilares (+2,000 a +3,000 Palabras) y Correspondencia Semántica de Miniaturas

Publica siempre un `/blog/` estructurado en WordPress + al menos **10 artículos completos de formato ultra largo** orientados a búsquedas reales de intención transaccional y educativa del cliente.

### A. Reglas Obligatorias de Redacción y Arquitectura de Contenido (+2,000 Palabras)
Prohibido redactar resúmenes breves o genéricos de 400 a 600 palabras. Cada post debe ser un contenido pilar de referencia del sector (8 a 12 minutos de lectura):
1. **Lead Inmersivo y Credenciales del Especialista:** Plantea la duda o problema del usuario, sitúa el contexto geográfico/climático/legal y establece la autoridad del profesional o empresa.
2. **Caja Resumen de Experto (`.brand-callout-box` o `.sc-callout-box`):** Diagnóstico rápido de 30 segundos con borde de color acento y fondo atenuado.
3. **Fundamentos Científicos / Técnicos / Biológicos:** Explicación detallada del mecanismo real (ej. histología cutánea, degradación molecular de pigmentos, física óptica, materiales o normativas vigentes).
4. **Mínimo 2 Tablas Comparativas por Post:**
   - *Tabla 1: Comparativa Técnica:* Parámetro vs. Parámetro (técnicas, herramientas, calibres, dolor, tiempos, durabilidad).
   - *Tabla 2: Clasificación de Usuario:* Clasificación según tipo de piel (Fitzpatrick), escala de daños, o cronograma de mantenimiento.
5. **Casos Reales Documentados:** Casos de estudio en formato clínico/técnico:
   - *Diagnóstico inicial del problema.*
   - *Plan de acción aplicado por el especialista.*
   - *Resultado objetivo evaluado tras X meses de seguimiento.*
6. **Cronología Día por Día / Paso a Paso:** Desglose secuencial (Días 1 al 30 o Fases 1 a 4) explicando qué siente el usuario, qué aspecto visual tiene y los cuidados domiciliarios obligatorios.
7. **Bloque "Lo que SÍ debes hacer vs Lo que NUNCA debes hacer":** Advertencias clínicas/técnicas contra malas prácticas o remedios caseros dañinos.
8. **Acordeón Interactivo de FAQs (`<details><summary>`):** De 5 a 6 preguntas complejas y detalladas respondiendo a objeciones reales (dolor, precio, garantías, riesgos, retoques).
9. **Caja de Llamada a la Acción Transaccional (`.brand-article-cta`):** Bloque al cierre con fondo oscuro/acento y enlace directo de WhatsApp con mensaje prellenado personalizado para captar la consulta.
10. **Inyección Schema JSON-LD `BlogPosting` + `FAQPage`:** En `wp_head` para habilitar resultados enriquecidos y estrellas en las SERPs de Google.

### B. Correspondencia Semántica Estricta 1:1 de Portadas / Miniaturas (Featured Images)
- **PROHIBICIÓN ESTRICTA:** Queda terminantemente prohibido utilizar portadas o miniaturas desconectadas del tema central (ej. colocar tinte de cabello rubio para un artículo de cejas grises/corrección de micropigmentación, o una cara lejana genérica para un artículo de pestañas).
- **Regla de Correspondencia 1:1:** Cada miniatura debe representar visualmente y de forma inequívoca el tema exacto:
  - *Corrección de cejas / cejas grises:* Primer plano de dermógrafo, aguja PMU y guantes trabajando en la ceja de una paciente.
  - *Delineado permanente / Lash line:* Primer plano de párpado y línea entre pestañas con herramienta de precisión.
  - *Pestañas / Lash lifting:* Macro fotografía de pestañas con micropinzas de extensión o almohadilla periocular.
  - *Labios / Neutralización:* Primer plano de labios con rubor saludable o proceso de colorimetría labial.
  - *Bioseguridad / Títulos médicos:* Instrumental esterilizado, cabina clínica, guantes de nitrilo y calibrador Vernier.
  - *Cursos / Academia:* Escena o banner formativo con modelo en vivo, kit profesional o certificación.
- **Formato Técnico de Imagen:** `1200x675` píxeles (proporción panorámica `16:9`), convertida a `.webp` de alta fidelidad, con miniaturas automáticas de WordPress (`1024x576`, `768x432`, `300x169`, `150x150`).
- **Verificación Visual Obligatoria:** El agente debe inspeccionar visualmente cada miniatura en las capturas del blog o con `read_file` antes de dar por finalizada la tarea para confirmar encuadre y correspondencia temática.

---

## 4. Cumplimiento Legal, Privacidad y Cookies (Adaptable por País)
Investiga la ley real aplicable al país del cliente antes de redactar textos y enlaza siempre desde el **Footer Legal Strip**:
- **Colombia (referencia base aplicada):**
  - *Habeas Data:* **Ley 1581 de 2012** y Decreto 1377 de 2013 (**casilla obligatoria NO premarcada** en todo formulario que recoja datos).
  - *Consumidor y Publicidad:* **Ley 1480 de 2011** (enlace a `sic.gov.co`, precios reales con impuestos/condiciones, cero horarios "24/7" ficticios, derecho de retracto cuando aplique).
  - *Contacto Comercial Respetuoso:* **Ley 2300 de 2023** (*"Dejen de Fregar"* — informar canales autorizados y respetar franjas horarias).
  - *Sectores Regulados:* Normativa sectorial específica (ej. para Telecom/ISP: MinTIC, **CRC Res. 5050/5111** PQR 15 días hábiles, **Ley 679 de 2001 / Decreto 1524 de 2002 / 1078 de 2015** Internet Sano, **Ley 1450 de 2011 art. 56** Neutralidad de Red).
- **Sistema de Cookies Funcionales:** Banner flotante no invasivo + **Modal granular de preferencias** (Esenciales activas siempre / Analítica / Medición opcional) persistido en `localStorage` y cookie + botón **"Configurar Cookies"** siempre visible en el footer.

---

## 5. Checklist Final de QA (Playwright + PHP Lint)
No declares terminado el proyecto sin ejecutar y observar salida real positiva en:
1. `php -l` en todos los `.php` de ambos temas (`starter` y `divi-child`).
2. Script Playwright contra la URL real en `localhost`:
   - HTTP 200 en Home, páginas internas, `/blog/`, los **10 posts**, páginas legales y WP-Admin (`/wp-login.php` con acceso validado).
   - `overflow = False` en **1280x800**, **820x1024** y **390x844**.
   - `broken_imgs = 0` tras scrollear para disparar `loading="lazy"`.
   - Cero errores de consola (`Console errors: []`) y cero `HTTP >= 400`.
   - Prueba interactiva de: Verificador Hero -> Recomendador -> Filtros Blog -> Banner/Modal Cookies -> Reapertura Cookies en Footer -> Drawer Móvil + `Escape` -> Envío Formulario + Radicado -> WP-Admin CPT visible.
   - Revisión visual manual de capturas enfocando **costuras entre secciones y footer** para garantizar 0 cortes o superposiciones.

