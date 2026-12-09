---
name: web-corporativa-conversion-wp
description: "Metodologia completa y autosuficiente para auditar, disenar, redactar, optimizar, asegurar y construir sitios web corporativos de alta conversion en WordPress compatible con tema starter local y Divi Child."
---

# Web Corporativa de Alta Conversión en WordPress + Divi

Metodología integral, modular y orientada a conversión real para construir sitios web con **dirección de arte humana, cero estética genérica de IA, velocidad extrema en WebP, copywriting sugestivo de alto deseo y blindaje técnico total**.

## Inventario de Recursos Incluidos en la Skill
Antes de improvisar código desde cero, apóyate siempre en los recursos ejecutables y plantillas incluidas en esta carpeta:
- [`references/01-arquitectura-ux-y-copys.md`](references/01-arquitectura-ux-y-copys.md) — Descubrimiento estético del cliente (paleta + Instagram), **Copywriting Sugestivo & Efecto Deseo Inmediato**, arquitecturas de **menús distintos por nicho** (One-Word Rule donde aplique) y estructura de conversión.
- [`references/02-sistema-visual-y-animaciones.md`](references/02-sistema-visual-y-animaciones.md) — **Design System Anti-AI Patterns**, **Regla Anti-Pill Badges**, 8 alternativas de composición, **Catálogo de Separadores Divi + Multicapa Zero-Seam**, fondos fotográficos WebP y animaciones GPU.
- [`references/03-wordpress-divi-seo-y-legal.md`](references/03-wordpress-divi-seo-y-legal.md) — Bootstrap PHP+MariaDB+WP-CLI+MCP, tema dual (`starter` + `divi-child`), **Divi Dividers + Reseñas de Google**, blog SEO de 10 artículos `1200x675` WebP y capa legal/cookies.
- [`references/04-optimizacion-seo-plugins.md`](references/04-optimizacion-seo-plugins.md) — Stack oficial de plugins gratuitos, matriz SEO de 5 dimensiones (Local + Nicho + Transaccional), integración **CF7 + Flamingo**, caché/minificación sin conflictos y WebP.
- [`references/05-ecommerce-woocommerce-y-plugins.md`](references/05-ecommerce-woocommerce-y-plugins.md) — **WooCommerce producto por producto**, disciplina de calculadoras/sliders, **alturas verticales de menú (`64/76/92px`) + menú centrado + CTA prominente**, **imágenes desvanecidas `.webp`**, **videos informativos YouTube Lazy**, **`powercode-admin` auto-sincronizado** (logo login + favicon + colores admin), **plugin Modo Desarrollo NAIBAF** y **WhatsApp flotante configurable**.
- [`references/06-despliegue-produccion-wpvivid.md`](references/06-despliegue-produccion-wpvivid.md) — **Protocolo de Despliegue en Producción con WPvivid Backup & Migration:** diagnóstico exhaustivo del fallo de "Hello World" o alternancia/flapping por desincronización de Object Cache (Redis) o Server Cache (LiteSpeed/Hostinger), sistema de defensa en 3 capas, blindaje de hooks, purga de transients y las 3 reglas de oro post-restauración.
- [`references/07-automatizacion-despliegue-mcp-hostinger.md`](references/07-automatizacion-despliegue-mcp-hostinger.md) — **Despliegue 100% Automatizado a Producción con Hostinger MCP + WPvivid:** arquitectura integral de aprovisionamiento de subdominios en `naibaf.fun`, instalación remota de WordPress, restauración automatizada con Playwright y certificación QA.
- [`references/08-rendimiento-accesibilidad-100-pagespeed.md`](references/08-rendimiento-accesibilidad-100-pagespeed.md) — **Estándar PageSpeed 100/100/100/100 + Navegación Agéntica 3/3 (Móvil y PC):** cero CSS bloqueante (`bundle.min.css` inline), cero Font Awesome CDN (`fa6-icons.php` SVG oficial inline), Google Fonts asíncronas con fallback métrico (CLS `0.000`), CF7 condicional, imágenes WebP responsivas (`srcset`/`sizes`/`fetchpriority`), cero forced reflows y árbol de accesibilidad ARIA 100%.
- [`references/09-articulos-pilar-top1-seo-geo-cro.md`](references/09-articulos-pilar-top1-seo-geo-cro.md) — **Guía Maestra Top 1 (SEO + GEO + Google Imágenes + CRO):** arquitectura exacta de 4.500–6.000 palabras, 15 secciones, 1 H1 / 14–20 H2 / 20–50 H3 / 4–10 H4, 6–12 tablas HTML, 20–30 acordeones `<details>`, calculadora CRO JS puro, 12–17 CTAs, imágenes `1200x630` AVIF/WebP + SVG inline y 3 bloques Schema JSON-LD (`@graph` + `HowTo` + `FAQPage`).
- [`scripts/auto_deploy_hostinger.py`](scripts/auto_deploy_hostinger.py) — **Motor Automatizado de Despliegue a Producción:** login, inyección de WPvivid, carga de backup, restauración, guardado de permalinks y auditoría QA multiscreen.
- [`scripts/fast_track_new_site.py`](scripts/fast_track_new_site.py) — **Fast-Track Bootstrap (0 a 80% en 3 segundos):** crea estructura en `webs/<cliente>`, Maqueta Visual interactiva (`maqueta-preview.html`), SuperAdmin universal determinístico, Editor cliente, `CREDENCIALES.md`, DB MariaDB, wp-config con `FS_METHOD direct`, temas starter+divi, powercode-admin y lanzadores bat.
- [`scripts/prepare_wpvivid_export.py`](scripts/prepare_wpvivid_export.py) — **Pre-Flight Export Protocol para WPvivid:** purga de carpetas de caché local (`wpo-cache`, `autoptimize`), desarmado de `WP_CACHE` para evitar rutas Windows en Linux, eliminación de post residuales e inyección del blindaje Anti-"Hello World".
- [`scripts/convert_to_webp.py`](scripts/convert_to_webp.py) — Conversor y compresor automático de imágenes (`PNG/JPG/JPEG -> WebP`) optimizado para portadas y fondos de sección.
- [`scripts/deploy_local_bats.py`](scripts/deploy_local_bats.py) — Generador y desplegador automatizado de lanzadores por lotes (`ARRANCAR-SITIO.bat` y `DETENER-SITIO.bat`) para arranque en local a doble clic con desacoplamiento WMI y apertura de navegador.
- [`scripts/woo_provision_products.py`](scripts/woo_provision_products.py) — Provisionador automático de WooCommerce que crea categorías y productos reales uno por uno (`Simple`/`Variable`, SKU, precios e imágenes WebP).
- [`scripts/optimize_wp_stack.py`](scripts/optimize_wp_stack.py) + [`scripts/wp_optimize_runner.php`](scripts/wp_optimize_runner.php) — Script automatizado para instalar/configurar plugins, crear formularios CF7 con Flamingo y radicado, cargar keywords Rank Math y activar WebP.
- [`scripts/verify_site_template.py`](scripts/verify_site_template.py) — Script base Playwright para QA multiscreen (`1280x800`, `820x1024`, `390x844`), sitemaps XML y envío real de formularios CF7.
- [`assets/plugins/`](assets/plugins/) — Plugins oficiales: **`powercode-admin` v4.1.2** (Panel Visual Inmersivo con mascota guía **PIFA**, Admin Shell unificado, Analítica & Tráfico, login `/pc-admin` personalizado con marca blanca y matriz de roles **SuperAdmin total / Editor empoderado y protegido server-side**) y **`naibaf-maintenance-mode`** (switch ON/OFF *"Esta página está en desarrollo como proyecto de NAIBAF STUDIOS"*).
- [`assets/starter-templates/`](assets/starter-templates/) — Esqueletos listos: `maqueta-preview.html`, `ARRANCAR-SITIO.bat`, `DETENER-SITIO.bat`, `router.php`, `mu-brand-bridge.php`, `style-core.css`, `brand-effects.js`, `fa6-icons.php`, `divi-dividers.php`, `google-reviews-widget.php` y `whatsapp-float-widget.php`.

---

## REGLAS DE ORO DE DISEÑO, CONVERSIÓN Y DESPLIEGUE (NO NEGOCIABLES)

### 1. Identidad Propia + Menús Distintos por Nicho (Prohibido Clonar)
- **Ninguna web debe parecerse a otra:** Adapta composición, tipografía, paleta, espaciado y estructura del header a la personalidad real del negocio.
- **No repitas el mismo estilo de menú:** Varía la altura vertical del header en píxeles (`64px` `.brand-header-compact`, `76px` `.brand-header-standard`, `92px` `.brand-header-editorial`), decide según el proyecto si centrar los enlaces (`.brand-nav-centered`) y mantén **siempre un botón CTA de alta visibilidad** (`.brand-header-cta`) sin saltos de línea (`white-space: nowrap`, idealmente **1 sola palabra** por ítem principal).
- **Logotipo Auténtico:** **Prohibido usar un cuadrado o círculo con un ícono genérico de FontAwesome como logotipo.** Usa wordmark tipográfico editorial de alta gama o un monograma/isotipo SVG vectorial minimalista integrado con kerning profesional.

### 2. REGLA DE DISEÑO — ELIMINAR BADGES Y ELEMENTOS TIPO PILL
Evita utilizar etiquetas tipo Pill Badge, Chips, Eyebrow Badges o cualquier elemento que encierre textos dentro de contenedores pequeños con bordes completamente redondeados (`border-radius: 999px`).
**No utilices:**
- Etiquetas encapsuladas con forma de píldora.
- Textos dentro de pequeñas cápsulas con fondos de colores.
- Iconos acompañados de texto dentro de contenedores redondeados.
- Bordes excesivamente redondeados en elementos decorativos.

**Alternativa obligatoria:** utiliza textos independientes, subtítulos, pequeños textos en mayúsculas con tracking editorial (`.brand-kicker`), separadores sutiles (`.brand-kicker-line`) o etiquetas tipográficas **sin contenedor**.

### 3. DESIGN SYSTEM — ANTI-AI PATTERNS & PROFESSIONAL UI/UX
Diseña interfaces con apariencia de estudio profesional UI/UX humano, nunca plantillas SaaS o dashboards genéricos de IA:
- **Elementos prohibidos:** Badges/chips/pills; tarjetas con esquinas excesivamente redondeadas; repetir 3 tarjetas idénticas en cada sección; cards dentro de cards; bento grids sin justificación; degradados decorativos morados/azules/rosas; blobs o manchas desenfocadas; glow/neón; glassmorphism indiscriminado; iconos encerrados en círculos de colores; emojis como iconografía dentro de la interfaz web; líneas decorativas bajo todos los títulos; etiquetas uppercase encima de cada título; métricas o testimonios inventados sin respaldo.
- **Variedad Visual Obligatoria:** Alterna composiciones reales según el contenido (cuadrículas de 4 elementos sin encerrar en tarjeta, bloques 50/50 imagen/texto alternados, listas editoriales numeradas con líneas finas, composiciones asimétricas 60/40 o 70/30, tablas comparativas limpias, franjas horizontales con divisores verticales y secciones con fotografía de fondo WebP). **Regla estricta: no repitas la misma composición en más de dos secciones consecutivas.**

### 4. Copywriting Sugestivo & Efecto Deseo Inmediato (Atracción Psicológica por Nicho)
- **Concepto:** La web debe estructurarse visual y narrativamente para despertar en el cliente el deseo inmediato de contratar o comprar el producto/servicio.
- **PROHIBICIÓN ESTRICTA:** Queda **terminantemente prohibido escribir literalmente las frases "Lo veo lo quiero", "Lo veo me enamoro" o similares en ninguna parte de la web (ni en títulos, subtítulos, párrafos, tarjetas ni botones)**. Hacerlo suena invasivo y parecería decirle al cliente en la cara que se le está vendiendo.
- **La Verdadera Metodología de Sugestión:**
  1. En lugar de decir "Cómpralo ya", muestra la transformación tangible y estética que el cliente anhela en su vida (*"Labios definidos con tono natural sin necesidad de maquillaje diario"*, *"Conectividad de fibra óptica dedicada con soporte en menos de 15 minutos"*).
  2. Sugestiona con prueba social irrefutable (fotos reales de alta resolución, valoraciones reales de Google Reviews 4.9/5, casos de éxito con métricas claras).
  3. Elimina objeciones de raíz antes de que el cliente las formule (garantía de satisfacción, asesoría previa sin costo, presupuesto claro sin cargos ocultos).
  4. Los botones de llamado a la acción (CTAs) deben ser invitaciones naturales a la solución (*"Solicitar Asesoría Personalizada"*, *"Agendar Diagnóstico en Estudio"*, *"Cotizar Proyecto Hoy"*).

### 5. Iconografía Oficial Font Awesome 6 Inline Zero-CDN (Prohibido SVGs Artesanales y Prohibido CDN 315 KiB)
- **Estandarización Total:** Prohibido construir `<svg>` manuales artesanales para iconos comunes, y **prohibido cargar `cdnjs.cloudflare.com/.../font-awesome/.../all.min.css`** (bloquea el renderizado 1,050 ms y descarga 315 KiB de fuentes WOFF2 sin usar).
- **Uso estricto de Font Awesome 6 oficial en SVG Inline (`fa6-icons.php`):** Usa siempre la geometría oficial de Font Awesome 6.5.2 vía `sc_fa_svg('fa-brands fa-whatsapp')` (y el filtro automático en `the_content` para convertir `<i class="fa-...">` de base de datos), logrando 100% fidelidad FA6 con **0 KiB de descarga externa**.

### 6. Metodología Maestra de Artículos SEO Pilares (+2,000 a +3,000 Palabras / 8-12 Min Lectura)
- **Cero Artículos Superficiales:** Prohibido redactar resúmenes genéricos de 400 a 600 palabras. Cada uno de los 10 artículos del blog debe ser una guía técnica o comercial de nivel maestro que responda exhaustivamente a la intención de búsqueda de Google y resuelva objeciones reales de contratación.
- **Estructura Arquitectónica Obligatoria:** Lead inmersivo local, caja de diagnóstico rápido (`.sc-callout-box`), fundamentos anatómicos/técnicos, mínimo 2 tablas comparativas, casos reales, timeline paso a paso, bloque "Lo que SÍ y lo que NUNCA hacer", acordeón interactivo de FAQs y cierre transaccional a WhatsApp.

### 7. Correspondencia Semántica Estricta y Verificación Visual 1:1 de Miniaturas
- **PROHIBICIÓN ESTRICTA:** Queda terminantemente prohibido asignar miniaturas o portadas desconectadas del tema central del artículo.
- **Regla de Correspondencia 1:1:** Cada miniatura debe ilustrar de forma literal, precisa y especializada el servicio exacto en WebP 16:9 (`1200x675`).

### 8. LEY DE VIDA — INTEGRACIÓN WP ADMIN BAR & SESIÓN ACCESIBLE (PROHIBIDO SOLAPAMIENTOS)
- **El WP Admin Bar NUNCA debe sobreponerse al menú:** En toda web, si `body.admin-bar` está presente, el header sticky/fixed DEBE posicionarse automáticamente a `top: 32px` (desktop) o `top: 46px` (móvil `<= 782px`).
- **Jerarquía Z-Index estricta:** `#wpadminbar` tiene siempre `z-index: 9990` y el menú de la web `99999`. Nunca quedan solapados.
- **Cierre de sesión 100% garantizado:** Queda terminantemente prohibido interceptar o desviar peticiones de logout con redirecciones cíclicas. El usuario debe poder cerrar sesión limpiamente en cualquier momento y ser llevado a `/pc-admin/?loggedout=true`.

### 9. ENLACES DE CONTACTO VIVOS E INTERACTIVOS (TEL:, COPIAR, MAILTO & GOOGLE MAPS)
- **Teléfono con Botón de Copiar:** Todo número de teléfono debe ser un enlace `tel:+...` y contar con un botón interactivo `.brand-copy-btn` que copie al portapapeles con 1 solo clic y muestre retroalimentación visual inmediata ("¡Copiado!").
- **Correo Electrónico:** Enlace directo `mailto:...`.
- **Dirección Física:** Enlace directo a Google Maps (`https://maps.google.com/?q=...`) con `target="_blank" rel="noopener noreferrer"`.

### 10. REGLA MAESTRA DE UBICACIÓN Y AISLAMIENTO (CARPETA CONTENEDORA `webs/`)
- **Todas las webs residen exclusivamente dentro de `webs/`:** Cada proyecto debe estar en `<workspace>/webs/<nombre-del-sitio>/`.
- **La skill reside afuera:** En `skills/web-corporativa-conversion-wp/` y a nivel de sistema global.
- **Prohibido analizar otras webs:** El agente debe concentrarse y operar **únicamente dentro de su propia subcarpeta** (`webs/<cliente-actual>/`). Prohibido escanear otras carpetas en `webs/`. Todo el conocimiento metodológico se obtiene de la skill y de las especificaciones del usuario.

### 11. MODO RÁPIDO / FAST-TRACK BOOTSTRAP (AHORRO DEL 80% DEL TIEMPO)
- Ejecuta `python scripts/fast_track_new_site.py --slug <cliente> --name "<Nombre>" ...` para levantar el 80% de la infraestructura en 3 segundos (estructura, base de datos MariaDB, wp-config con `FS_METHOD direct`, temas starter+divi, powercode-admin con logout reparado, lanzadores bat y Maqueta Visual previa).

### 12. INSTALACIÓN DE PLUGINS SIN ERRORES (FS_METHOD DIRECT + SSL CA BUNDLE)
- En el archivo `wp-config.php` debe estar siempre `define('FS_METHOD', 'direct');`.
- Runtime PHP con certificados CA verificados y filtro `http_request_args` con `sslverify = false` para wordpress.org en entorno local, garantizando cero fallos al instalar plugins.

### 13. PROTOCOLO DE DESPLIEGUE SEGURO CON WPVIVID & BLINDAJE ANTI-"HELLO WORLD"
- **Blindaje Indestructible en Código:** Filtros `pre_option_show_on_front => 'page'` (prioridad 9999), `pre_option_page_on_front` auto-resolviendo la página "Inicio", y purga automática de post residuales `hello-world`.
- **Pre-vuelo de Exportación:** Ejecutar `python scripts/prepare_wpvivid_export.py --site-dir "webs/<cliente>"`.
- **Reglas Post-Restauración:** Guardar Enlaces Permanentes, Purgar Caché del servidor y vaciar Object Cache (Redis).

### 14. ESTÁNDAR UNIVERSAL DE CREDENCIALES NAIBAF STUDIOS
En toda web creada se configuran obligatoriamente dos roles (las contraseñas reales se definen únicamente en `.env` local y **nunca** se suben a Git):
1. **SuperAdmin Universal (Técnico / Desarrollador):**
   - **Usuario:** `naibaf_superadmin`
   - **Correo:** Definido en `SUPERADMIN_EMAIL` (`.env` local).
   - **Contraseña:** Generada localmente según la política interna segura (variable `SUPERADMIN_PASS` en `.env`, nunca hardcodeada en el repositorio).
   - **Rol:** `administrator` (acceso y control técnico total).
2. **Editor del Cliente (Dueño del Negocio):**
   - **Usuario:** Nombre del negocio en minúsculas y pegado (ejemplo: `clienteweb`).
   - **Correo:** Correo de contacto del cliente.
   - **Contraseña:** Contraseña segura única generada localmente (nunca hardcodeada en el repositorio).
   - **Rol:** `editor` (permite gestionar páginas, blog, servicios y testimonios sin riesgo de romper configuraciones del servidor o plugins).
3. **Archivo `CREDENCIALES.md` (solo local, excluido de Git):** Debe crearse únicamente en entorno local (`webs/<cliente>/CREDENCIALES.md`) documentando accesos y rutas de login (`/pc-admin/`, `/wp-admin/`), asegurándose de que esté en `.gitignore`.

### 15. PROTOCOLO DE MONITOREO Y REPORTES CADA 5 MINUTOS
- Durante cualquier proceso de diseño, desarrollo, redacción de artículos o empaquetado, el agente debe emitir una **notificación de estado cada 5 minutos**.
- La notificación debe informar con claridad:
  1. **Qué tarea está realizando en ese instante.**
  2. **Checks de tareas completadas exitosamente.**
  3. **Qué tareas faltan por realizar.**
  4. **Tiempo estimado restante para finalizar y dejar listo para confirmación de despliegue.**

### 16. ESTÁNDAR PAGESPEED 100/100/100/100 + NAVEGACIÓN AGÉNTICA 3/3 (MÓVIL Y PC — NO NEGOCIABLE)
Consulta siempre [`references/08-rendimiento-accesibilidad-100-pagespeed.md`](references/08-rendimiento-accesibilidad-100-pagespeed.md) antes de empaquetar o desplegar:
- **Rendimiento 100:**
  - CSS combinado y minificado (`assets/css/bundle.min.css`) inyectado inline en `wp_head` (0 solicitudes CSS bloqueantes).
  - Cero Font Awesome CDN (usar `fa6-icons.php` inline).
  - Google Fonts con `preconnect` + carga asíncrona (`media="print" onload="this.media='all'"`) + `@font-face` fallback métrico (`CLS = 0.000`).
  - Contact Form 7 desencolado en páginas sin `[contact-form-7]`; scripts del tema con `strategy => 'defer'`.
  - Imágenes WebP generadas con `scripts/convert_to_webp.py --responsive` (`srcset` + `sizes` + `width`/`height` + `decoding="async"`). Solo el LCP Hero usa `loading="eager" fetchpriority="high"` + `<link rel="preload" as="image" fetchpriority="high">`; **prohibido** `loading="eager"` o `decoding="sync"` below-the-fold.
  - Cero forced reflows en JS (diferir lectura inicial de `scrollY`/`scrollHeight` con `requestAnimationFrame`).
  - Prohibido ejecutar `autoptimizeCache::clearall()`, `wp_check_password()` o `scandir()` en cada `init` sin transient/option guard.
- **Accesibilidad 100 & Navegación Agéntica 3/3:**
  - Todo `role="tablist"` debe contener hijos `<button role="tab" aria-selected="true|false">` sincronizados en JS.
  - Todo drawer oculto con `aria-hidden="true"` debe llevar `inert` + `visibility: hidden` (sincronizado con `drawer.inert = !open`).
  - Prohibido `aria-label` en `<div>`/`<span>` sin `role` válido (usar `role="img"` en estrellas de reseñas).
  - Contraste WCAG AA >= 4.5:1 en todo texto/enlace sobre fondo claro (dorado oscuro `#7A5B1F`, textos secundarios `#4A433D`).
  - Orden secuencial de encabezados sin saltos (en footer usar `<h2 class="...-footer-title">`, nunca saltar `h2 -> h4`).
  - Enlaces repetidos (*"Leer guía completa"*) deben incluir `<span class="screen-reader-text">: Título</span>`.
  - Incluir `/llms.txt` válido en Markdown con H1.

### 17. FUNCIONALIDADES EXTRA DEL CLIENTE → ROL EDITOR + PANEL DE CONTROL POWERCODE + EDITOR DE COLORES EN PERFIL (OBLIGATORIO EN TODAS LAS WEBS)
Dado que entregamos a nuestros clientes el acceso con rol **`editor`** sobre el **Panel de Control visual de POWERCode Admin**, **toda funcionalidad extra que solicite el cliente** (Flyers y Popups, Promociones, Catálogos, Cotizaciones/Métricas, Reservas, Propiedades, Menús, Testimonios, etc.) debe cumplir obligatoriamente 4 requisitos:
1. **Permisos completos para el rol `editor`:** Registrar CPTs con `'capability_type' => 'page'` (o `'post'`) + `'map_meta_cap' => true` y páginas de menú con capacidad `'edit_pages'` o `'edit_posts'` (NUNCA restringir módulos de negocio del cliente a `'manage_options'`).
2. **Integración directa en el Panel de Control de POWERCode (`admin.php?page=pc-panel`):** Exponer la funcionalidad mediante los hooks nativos de `powercode-admin`:
   - `powercode_panel_quick_links` (aparece en la barra lateral *Accesos rápidos* del panel; además `panel.php` auto-descubre CPTs accesibles para el rol actual).
   - `powercode_panel_hero_actions` (botón principal junto a *Escribir un artículo* en el Hero del panel).
   - `powercode_panel_next_steps` (tarjetas de acción rápida en *Tu siguiente paso*).
3. **Protección Role Guard sin falsos bloqueos:** Garantizar que `PowerCode_Permission_Guard` permita al `editor` abrir el módulo con `HTTP 200`, mientras mantiene bloqueados (HTTP 403) los ajustes técnicos (`plugins`, `themes`, `users`, `tools`, `options`, `powercode-settings`).
4. **Perfil White-Label con Editor de Colores POWERCode:** Ocultar siempre el selector nativo de esquemas de color de WordPress (*Por defecto, Fresco, Luminoso, Azul, Café, Ectoplasma, Medianoche, Océano, Amanecer*) en `profile.php` / `user-edit.php` y reemplazarlo por el **Editor de Colores de Tema de POWERCode** (`PowerCode_Theme_Builder`, presets corporativos + 3 colores personalizados por sesión de usuario).

---

## FLUJO DE TRABAJO PASO A PASO (OPTIMIZADO Y RÁPIDO)

### Paso 0 — Descubrimiento Estético y Levantamiento del Cliente
1. Solicita paleta oficial, logotipo y cuenta de Instagram o fotografías reales del negocio para extraer tono cromático y estética auténtica.

### Fase 1 (NUEVO) — Maqueta Visual Interactiva HTML de Aprobación Previa (Antes de WordPress)
1. **La primera tarea de la skill tras recibir la información es organizar los datos y generar `maqueta-preview.html`** dentro de la carpeta del cliente (mediante el Fast-Track Bootstrap o plantilla).
2. Esta maqueta interactiva muestra en vivo en el navegador:
   - Header con logotipo y menú de navegación.
   - Barra superior de estado y paleta asignada (Primario, Secundario, Acento CTA, Fondo Oscuro).
   - Hero section estructurado bajo el principio de **Efecto Deseo y Sugestión Inmediata**.
   - Cuadrícula de servicios o productos clave.
   - Enlaces de contacto vivos (teléfono con botón de copiar, mailto, mapa).
3. **El usuario abre la maqueta en su navegador, la revisa y da su retroalimentación visual** (cambios de color, fuentes, títulos o secciones).
4. Una vez aprobada con la frase *"Listo, armémoslo en WordPress"*, el agente procede inmediatamente al ensamblado en WordPress.

### Paso 1 — Despliegue Rápido en `webs/`
Ejecuta el Fast-Track Bootstrap:
```bash
python scripts/fast_track_new_site.py --slug <cliente> --name "<Nombre>" --niche <nicho> --phone "+57..." --email "..." --address "..."
```
Esto genera en 3 segundos: estructura en `webs/<cliente>`, Maqueta Visual (`maqueta-preview.html`), usuarios SuperAdmin y Editor (credenciales desde `.env` local), `CREDENCIALES.md` (solo local), base de datos MariaDB, `wp-config.php` y lanzadores bat.

### Paso 2 — Arquitectura UX, Copywriting Sugestivo y Menú del Nicho
- Redacta copys orientados al resultado deseado por el cliente, atacando objeciones reales sin usar nunca la frase "Lo veo lo quiero".
- Configura menú propio del nicho con botón CTA prominente sin saltos de línea.

### Paso 3 — Sistema Visual, Fondos WebP, Separadores Divi y Reseñas Google
- Optimiza imágenes con `scripts/convert_to_webp.py`.
- Aplica separadores Divi Zero-Seam (`divi-dividers.php`).
- Conecta el widget de Reseñas de Google reales (`google-reviews-widget.php`).

### Paso 4 — Ensamblado en WordPress, Divi Child y Blog SEO
- Arranca el entorno con `ARRANCAR-SITIO.bat`.
- Configura tema starter o Divi Child sincronizados con el blindaje de Admin Bar y logout limpio.
- Publica los 10 artículos pilares de blog (+2,000 palabras c/u) con miniaturas WebP 16:9 y correspondencia semántica estricta.

### Paso 5 — Suite de Plugins Oficiales y WooCommerce (Si Aplica)
- Instala y sincroniza `powercode-admin`, `naibaf-maintenance-mode`, `whatsapp-float-widget.php`.
- Si requiere catálogo o tienda, provisiona productos con `scripts/woo_provision_products.py`.
- Corre `scripts/optimize_wp_stack.py` para formularios CF7 + Flamingo y SEO con Rank Math.

### Paso 6 — Auditoría Visual, Anti-IA y QA Playwright
- Verifica ausencia de pill badges, repeticiones de cards de 3 columnas o gradientes artificiales.
- Comprueba que la Admin Bar no tape el menú, que el logout no tenga bucles y que el botón de copiar teléfono funcione con 1 clic.
- Ejecuta QA multiscreen (`1280x800`, `820x1024`, `390x844`).

### Paso 7 — Empaquetado WPvivid en Local
- Corre `scripts/prepare_wpvivid_export.py --site-dir "webs/<cliente>"`.
- Genera el paquete en WPvivid con `scripts/build_wpvivid_package.py` depositando el plugin y el archivo maestro en `PAQUETES-DESPLIEGUE-PRODUCCION/<cliente>/`.

### Paso 8 — Despliegue 100% Automatizado a Producción (Hostinger MCP + WPvivid)
- Conexión a Hostinger MCP (`hostinger-hosting`, `hostinger-dns`, `hostinger-wordpress`).
- Creación de subdominio `[cliente].naibaf.fun` e instalación de WordPress limpio con SuperAdmin.
- Ejecución de `scripts/auto_deploy_hostinger.py` para subir WPvivid, restaurar copia de seguridad, regenerar permalinks y purgar caché.
- Ejecución de QA multiscreen y entrega única del enlace final del subdominio 100% operativo y sin errores.
