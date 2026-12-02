# Optimización Automática (Plugins WordPress), Formularios Funcionales y SEO Local/Nicho

Esta guía automatiza los plugins probados en producción, el almacenamiento real de formularios en base de datos y la estrategia completa de palabras clave **Locales + de Nicho** adaptable a cualquier empresa.

---

## 1. Stack Recomendado de Plugins (Gratuitos, Sin Paywall de Datos y Estables en PHP 8.2/8.3 + WP 6.9/7.x)

| Función | Plugin (`slug`) | Por qué este y qué automatizar |
|---|---|---|
| **Formularios + BD Real** | `contact-form-7` + `flamingo` | Formularios limpios sin CSS invasivo; `Flamingo` guarda cada envío en **WP-Admin > Flamingo > Mensajes de entrada** (`flamingo_inbound`) con exportación CSV y Libreta de direcciones (sin cobrar plan Pro por ver entradas). Permite inyectar código de radicado consecutivo (`<PREFIJO>-2026-XXXX`). |
| **SEO Local, Nicho & Sitemaps** | `seo-by-rank-math` | Soporta **múltiples palabras clave objetivo** (`rank_math_focus_keyword` separadas por comas), XML Sitemaps, OpenGraph, Twitter Cards, Redirecciones y Schema `LocalBusiness` en versión gratuita. |
| **Caché de Páginas + BD** | `wp-optimize` | Activa caché de páginas, compresión GZIP, limpieza periódica de revisiones/transients/auto-drafts (mantener desactivada su minificación JS/CSS si se usa Autoptimize para evitar conflictos). |
| **Minificación CSS/JS/HTML y Fuentes** | `autoptimize` | Minifica y agrega CSS/JS sin romper scripts interactivos, elimina emojis heredados de WP y optimiza Google Fonts con `preconnect` + carga asíncrona. |
| **Conversión a WebP** | `webp-converter-for-media` | Genera versiones WebP ligeras usando GD/Imagick para reducir peso de portadas `1200x675` y fotografías. |
| **Seguridad Anti-Fuerza Bruta** | `limit-login-attempts-reloaded` | Protege `/wp-login.php` frente a ataques de fuerza bruta (añadir `127.0.0.1` en allowlist durante QA local). |

> **Reglas críticas anti-conflictos y trampas headless comprobadas en campo:**
> - **Trampa Rank Math Setup Wizard (`404 en /sitemap_index.xml`):** Si instalas `seo-by-rank-math` por WP-CLI sin abrir WP-Admin para hacer clic en "Skip Now", Rank Math bloquea sus módulos (`Helper::is_invalid_registration()`) y deja el sitemap en **404**. Siempre guarda `update_option('rank_math_registration_skip', true)` + `update_option('rank_math_is_configured', true)` y ejecuta un **segundo proceso** `wp rewrite flush` después de guardar los módulos. Nuestro script [`../scripts/optimize_wp_stack.py`](../scripts/optimize_wp_stack.py) ya lo automatiza por ti.
> - **Cero doble minificación:** Usa `Autoptimize` para CSS/JS/HTML (sin agregar JS si hay scripts inline/CF7 sensibles, o excluyendo `jquery.js, wp-includes/js/dist/`) y deja `WP-Optimize` exclusivamente para **Page Cache + GZIP + Limpieza de BD** (`wpo_minify_config['enabled'] = false`). Excluye `/wp-json/*` y `/sitemap*.xml` del caché de páginas.
> - **Sin duplicación SEO:** Cuando `Rank Math` está activo (`defined( 'RANK_MATH_VERSION' )`), omite `<meta name="description">` y etiquetas `og:*` manuales en el `mu-plugin`, dejando que Rank Math genere meta tags, `canonical`, `og:*` y `/sitemap_index.xml`, mientras el `mu-plugin` inyecta únicamente **JSON-LD enriquecido** (`areaServed`, `hasOfferCatalog`, `FAQPage`, `BreadcrumbList`).
> - **Localhost sin servidor SMTP (CF7 + Flamingo):** `Flamingo` solo guarda el envío cuando CF7 dispara `mail_sent` o `mail_failed`. En desarrollo Windows sin `sendmail`, filtra `pre_wp_mail` retornando `true` **estrictamente cuando `WP_ENVIRONMENT_TYPE === 'local'`**, inyecta `radicado` en `wpcf7_posted_data` y sobrescribe el mensaje final en `wpcf7_feedback_response` para devolver al visitante su código de seguimiento real sin perder el almacenamiento en `flamingo_inbound` ni `flamingo_contact` (ver [`../assets/starter-templates/mu-brand-bridge.php`](../assets/starter-templates/mu-brand-bridge.php)).
> - **WebP Automático Pre-Subida + Servidor:** Antes de subir archivos a WordPress o usarlos como fondos en CSS, ejecuta [`../scripts/convert_to_webp.py`](../scripts/convert_to_webp.py) para convertir automáticamente PNG/JPG a `.webp` comprimido (`quality=82`, `method=6`). En WordPress, configura además `webp-converter-for-media` con método `gd`, formato `['webp']`, directorio `['uploads', 'themes']`, calidad `85` y característica `['only_smaller']` (no activar `keep_metadata`, incompatible con GD), invocando `webpc_convert_attachment` y `webpc_convert_paths`.
> - **Reseñas de Google & Confianza Local:** Integra [`../assets/starter-templates/google-reviews-widget.php`](../assets/starter-templates/google-reviews-widget.php) conectado al Place ID oficial del cliente (caché transient 12h) en lugar de testimonios estáticos inventados, reforzando la credibilidad frente a búsquedas locales.

---

## 1B. Ejecución Automática con `optimize_wp_stack.py`
Prepara `<cliente>/seo-optimization-config.json` con `brand`, `cf7_forms`, `rank_math`, `page_seo` y `post_seo`, y ejecuta:
```powershell
python skills/web-corporativa-conversion-wp/scripts/optimize_wp_stack.py `
  --wp-path "<cliente>/wordpress-local/site" `
  --config "<cliente>/seo-optimization-config.json" `
  --install-plugins
```
*(Si usas PHP/WP-CLI embebidos portables del cliente, añade `--php-bin`, `--php-ini` y `--wp-cli`).* El script devuelve por stdout el JSON con los IDs/shortcodes exactos de CF7 creados para incrustarlos en tus páginas.

---

## 2. Matriz Universal de Palabras Clave (5 Dimensiones: Local + Nicho)

Para lograr que **cualquier persona que busque en Google encuentre al negocio** (tanto en su ciudad como en municipios cercanos o por su problema exacto), construye siempre una matriz de **5 dimensiones** antes de redactar títulos, slugs, subtítulos y meta descriptions:

### Dimensión 1 — Nicho + Servicio Principal
- `<servicio principal>` (ej. *internet fibra óptica*, *clínica odontológica*, *instalación paneles solares*, *abogado laboral*)
- `<sinónimos cotidianos>` (ej. *proveedor de internet*, *empresa de internet*, *wifi para casa*, *dentista*)

### Dimensión 2 — Cobertura Geográfica Escalonada (SEO Local Máximo)
1. **Ciudad / Cabecera principal:** `<servicio> en <Ciudad>` (ej. *Soatá*).
2. **Municipios / Barrios / Comunas vecinas:** lista real y verificada de localidades cercanas (con aviso honesto *"sujeto a disponibilidad/viabilidad técnica"* si requiere validación previa).
3. **Región / Departamento / Provincia:** `<servicio> en <Región / Departamento>` (ej. *Norte y Gutiérrez de Boyacá*).
4. **Modificadores de proximidad:** `cerca de mí`, `a domicilio`, `en zona rural / fincas / veredas`.

### Dimensión 3 — Intención Transaccional (Listo para Comprar)
- `planes y tarifas de <servicio>`, `precios de <servicio> en <Ciudad>`, `contratar <servicio>`, `cotizar <servicio>`, `instalación rápida <servicio>`.

### Dimensión 4 — Audiencia y Casos de Uso Específicos
- `para hogares / familias`, `para negocios / pymes / comercios`, `para oficinas / empresas`, `para colegios / fincas`, `con cámaras de seguridad / datáfonos`.

### Dimensión 5 — Dolor, Comparativas y Preguntas Frecuentes (Motor del Blog SEO)
- `cuánto <unidad> necesito para...`, `cómo elegir <servicio>`, `<opción A> vs <opción B>`, `cómo mejorar / solucionar <falla común>`, `guía paso a paso <tema>`.

---

## 3. Reglas de Implementación On-Page y Semántica (Rank Math + Schema)

Asigna **1 Keyword Primaria + 3 a 4 Secundarias** por cada URL clave del sitio:

| Página / Tipo | Keyword Primaria + Secundarias (`rank_math_focus_keyword`) | Ubicación obligatoria |
|---|---|---|
| **Inicio (`/`)** | `<servicio> en <Ciudad>, proveedor de <nicho> <Región>, planes <servicio> <Ciudad>` | `rank_math_title` (`<=60` chars), `H1`, primer párrafo, `alt` imágenes, CTA |
| **Planes / Tarifas** | `planes y tarifas <servicio> <Ciudad>, precios <servicio> hogar y empresa` | Título SEO, encabezados de pestañas, nombres de plan y `OfferCatalog` JSON-LD |
| **Cobertura / Sedes** | `cobertura <servicio> <Ciudad>, <servicio> en <Municipio 1>, <Municipio 2>, <Región>` | Tarjetas con `data-cov-zone`, buscador instantáneo, texto visible + `areaServed` JSON-LD |
| **Contacto / PQR** | `contacto <marca> <Ciudad>, soporte técnico <nicho>, PQR <marca>` | Dirección real + teléfono + horario verificable + mapa real (`lat, lng` exactas) |
| **10 Artículos Blog** | 1 duda/comparativa real + modificador local `<Ciudad> / <Región>` por artículo | `H1`, slug limpio, `alt` portada 16:9, `<details>` FAQs + `BlogPosting` + `FAQPage` JSON-LD |

### Regla de Enrich Schema JSON-LD (`LocalBusiness` / Sectorial)
Todo sitio debe incluir en `wp_head` un bloque JSON-LD completo con:
- `@type`: subtipo exacto de Schema.org (`TelecommunicationsServiceProvider`, `Dentist`, `LegalService`, `HomeAndConstructionBusiness`, `LocalBusiness`, etc.).
- `geo`: `@type: GeoCoordinates` con `latitude` y `longitude` reales de la sede.
- `openingHoursSpecification`: días y horario real (nunca inventar `00:00–23:59` si atiende en horario laboral).
- `areaServed`: arreglo explícito con la ciudad principal, región y cada municipio o localidad real atendida.
- `hasOfferCatalog`: listado real de los planes/servicios y precios transparentes.
- `FAQPage` y `BreadcrumbList` cuando corresponda.
