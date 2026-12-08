# Estándar Técnico PageSpeed 100/100/100/100 + Navegación Agéntica 3/3 (Móvil y PC)

> [!IMPORTANT]
> **REGLA NO NEGOCIABLE:** Todo sitio web construido con esta skill debe alcanzar **98–100 en Rendimiento, 100 en Accesibilidad, 100 en Prácticas Recomendadas, 100 en SEO y 3/3 en Navegación Agéntica**, tanto en **Móvil (4G lento)** como en **Ordenador**.

---

## 1. Rendimiento 100 en Móvil y PC (Cero Bloqueos de Renderizado)

### 1.1 Cero CSS Bloqueante del Renderizado (Render-Blocking = 0 ms)
- **Prohibido** encolar múltiples hojas de estilo sin minificar (`style-core.css` + `style.css` + `contact-form-7/styles.css` + `font-awesome/all.min.css`) bloqueando `<head>`.
- **Obligatorio:**
  1. Minificar y combinar `style-core.css` + `style.css` en `assets/css/bundle.min.css` (típico: `< 12 KiB` gzip).
  2. Inyectar `bundle.min.css` inline dentro de `<style id="brand-bundle-css">` en `wp_head` (prioridad 1) — elimina 100% de solicitudes CSS bloqueantes, avisos de CSS sin usar externos y CSS sin minificar.
  3. Desencolar estilos del núcleo no usados en front-end (`wp-block-library`, `wp-block-library-theme`, `classic-theme-styles`, `global-styles`) y scripts de WP Emoji (`print_emoji_detection_script`).

### 1.2 Cero Font Awesome CDN (Ahorro de 315 KiB y 1,050 ms)
- **Prohibido** cargar `https://cdnjs.cloudflare.com/ajax/libs/font-awesome/.../css/all.min.css` (descarga 3 archivos `.woff2` de ~300 KiB con `font-display: block` y 99% de CSS sin usar).
- **Obligatorio:** Usar el módulo oficial `assets/starter-templates/fa6-icons.php` (geometría exacta oficial de Font Awesome 6.5.2 en SVG inline vía `sc_fa_svg()` + filtro automático en `the_content` que convierte cualquier `<i class="fa-...">` de base de datos a SVG oficial).

### 1.3 Google Fonts Asíncronas + Fallback Métrico (CLS = 0.000)
- Inyectar siempre en `wp_head` (prioridad 1):
  ```html
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?..." />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?..." media="print" onload="this.media='all'" />
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?..." /></noscript>
  ```
- Definir `@font-face` de respaldo con `size-adjust`, `ascent-override`, `descent-override` y `line-gap-override: 0%` para evitar cualquier cambio de diseño (`CLS = 0.000`) al cargar las fuentes web.

### 1.4 Contact Form 7 Condicional (Cero JS Innecesario en Home)
- **Prohibido** cargar `contact-form-7`, `swv`, `wp-hooks` y `wp-i18n` en páginas sin formulario.
- Verificar `is_singular()` + `has_shortcode( $post->post_content, 'contact-form-7' )` antes de mantener CF7 encolado; desencolar en el resto de páginas (incluyendo portada y blog).

### 1.5 Imágenes WebP Adaptables (`srcset` + `sizes` + `fetchpriority="high"`)
- **Ejecutar siempre** `scripts/convert_to_webp.py --responsive` para generar versiones `360w` / `640w` (retratos/tarjetas, máx `900px`) o `480w` / `800w` (portadas blog `1200x675`) y su `media-manifest.json`.
- **Elemento LCP (Hero):** ÚNICAMENTE las imágenes visibles above-the-fold llevan `loading="eager" fetchpriority="high" decoding="async"` + `<link rel="preload" as="image" imagesrcset="..." imagesizes="..." fetchpriority="high">` en `<head>`.
- **PROHIBIDO:** Nunca poner `loading="eager"` o `decoding="sync"` en tarjetas de servicios, portafolio, popups ocultos o secciones below-the-fold. Toda imagen below-the-fold DEBE llevar `loading="lazy" decoding="async"`, `width`, `height`, `srcset` y `sizes`.
- **PROHIBIDO:** Nunca dejar `<img src="" />` en lightboxes ocultos (usar pixel transparente base64 hasta abrir el modal).
- **PROHIBIDO:** Nunca ocultar la imagen/bloque principal del Hero con `.brand-sr` (`opacity: 0` inicial retrasa el LCP).

### 1.6 Cero Redistribuciones Forzadas (Forced Reflow = 0 ms) y Backend Limpio
- En `brand-effects.js`, **nunca** leer `window.scrollY`, `scrollHeight` u `offsetWidth` de forma síncrona tras mutar clases en `documentElement`. Diferir la primera medición con `requestAnimationFrame` y cachear `maxScroll` en `resize`.
- Encolar todos los scripts del tema con `array( 'in_footer' => true, 'strategy' => 'defer' )`.
- **PROHIBIDO en `functions.php`:**
  - Llamar a `autoptimizeCache::clearall()` en cada `init` (usar un flag único `get_option()`).
  - Ejecutar `wp_check_password()` o `scandir()` en cada petición pública (proteger siempre con `get_transient()`).

---

## 2. Accesibilidad 100 y Navegación Agéntica 3/3 (Árbol de Accesibilidad Perfecto)

Cada error en esta lista penaliza simultáneamente **Accesibilidad** y **Navegación Agéntica (`agent-accessibility-tree`)**:

1. **`aria-required-children` en filtros y pestañas:**
   - Todo contenedor con `role="tablist"` DEBE tener hijos directos `<button role="tab" aria-selected="true|false">`.
   - El JS que cambia la pestaña activa DEBE actualizar `aria-selected` (`"true"` / `"false"`).
2. **`aria-hidden-focus` en drawers/menús offscreen:**
   - Todo `<aside>` o panel oculto con `aria-hidden="true"` DEBE incluir el atributo `inert` y `visibility: hidden` mientras esté cerrado.
   - Al abrir/cerrar en JS, sincronizar `drawer.inert = !open` junto con `aria-hidden`.
3. **`aria-prohibited-attr` en contenedores genéricos (`<div>`, `<span>`):**
   - **Prohibido** colocar `aria-label` en un `<div>` o `<span>` sin rol válido.
   - En estrellas de calificación (`.bgr-stars`, `.bgr-card-stars`), añadir siempre `role="img"` y combinar las 5 estrellas en un único `<svg>` compacto (reduce >100 nodos del DOM).
4. **Contraste WCAG AA (mínimo 4.5:1 en texto normal):**
   - Prohibido texto dorado claro (`#9E782F`, `#C9A45C`) o gris claro (`#64748B`) sobre fondos claros (`#FAF7F4`, `#F4ECE6`, `#FFFFFF`).
   - Usar dorado oscuro `#7A5B1F` (>= 5.8:1) para enlaces activos/etiquetas sobre claro, y `#4A433D` (>= 8:1) para textos secundarios (`powered by`, fechas).
5. **Orden Secuencial de Encabezados (`heading-order`):**
   - Prohibido saltar niveles (ej. `<h2>` -> `<h4>` en el footer).
   - Usar `<h2 class="...-footer-title">` para títulos de columnas del footer (subir a `<h2>` nunca salta niveles desde cualquier sección previa).
6. **Enlaces Repetidos con Propósito Único (`identical-links-same-purpose`):**
   - En tarjetas de blog o servicios que repitan textos como *"Leer guía completa"* o *"Ver más"*, añadir siempre `<span class="screen-reader-text">: <?php the_title(); ?></span>` dentro del enlace `<a>`.
7. **Descubribilidad Agéntica (`llms.txt`):**
   - Garantizar un archivo `/llms.txt` válido en Markdown con al menos un encabezado `# Nombre de la Marca` (H1) y **enlaces en formato Markdown estricto `[Título](https://...)`** (nunca URLs planas sin corchetes, ya que Lighthouse 13+ marca error *"Al parecer, el archivo no contiene ningún vínculo"*).
8. **Blindaje Anti-`NO_LCP` y Anti-`CLS` en Modales, Popups y Banner de Cookies:**
   - **PROHIBIDO** abrir popups promocionales o banners flotantes con `setTimeout` en los primeros 0–10 segundos de carga inicial (disparan `NO_LCP` y `CLS > 0.1` en Lighthouse). Dispararlos únicamente tras la primera interacción real del usuario (`scroll > 220px` o `pointerdown`).
   - **PROHIBIDO** poner `aria-hidden="true"` en el contenedor de la imagen Hero LCP o dejar `alt=""` en el LCP principal; siempre usar `srcset` + `sizes` + `width`/`height` exactos acordes a la proporción real (también en logotipos y flyers dinámicos).
9. **SEO 100 & Contraste de Pie de Página (WCAG AA >= 4.5:1):**
   - Imprimir siempre `<meta name="description" content="..." />` explícito en `wp_head` (nunca depender únicamente de un plugin sin verificar su salida en portada).
   - Verificar siempre que el fondo del `<footer>` contraste >= 7:1 con enlaces legales, botones `Copiar`, `Configurar Cookies` y créditos, y que textos `<small>` dentro de tarjetas claras usen color oscuro (`#1B3B4B` o `#4A433D`).
   - Enviar encabezados de seguridad HTTP (`Strict-Transport-Security`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Cross-Origin-Opener-Policy`).
10. **Fidelidad 1:1 al migrar de Fase 1 (HTML) a Fase 2 (WordPress):**
    - Al pasar un prototipo aprobado de Fase 1 a WordPress, **PROHIBIDO** reescribir o simplificar el CSS/HTML aprobado. Se debe portar **1:1 verbatim** conservando paleta exacta, reseñas, historia y estructura, añadiendo encima solo los módulos dinámicos de WordPress.
11. **WordPress 6.8+ Speculation Rules, Fuentes `display=optional` y Logotipo Vectorial SVG (Light/Dark):**
    - Desactivar siempre Speculative Loading en `functions.php` (`add_filter('wp_speculation_rules_configuration', '__return_null', 9999);`) y desencolar scripts de terceros innecesarios (`hostinger-reach-embed`) para evitar falsos `NO_LCP` en Lighthouse 13+.
    - Usar `&display=optional` en Google Fonts junto con `@font-face` fallback métrico para garantizar `CLS = 0.000` en móvil 4G lento (y `3/3` en Navegación con Agentes).
    - **PROHIBIDO** usar `filter: brightness(0) invert(1)` sobre logotipos PNG/WebP en el footer oscuro (deforma el isotipo en una mancha blanca). Usar siempre un logotipo **SVG vectorial nativo** o recorte HD alpha-matted con variantes `light` y `dark`.
12. **Entrega Óptima de Imágenes (`image-delivery` 0 KiB de desperdicio en Lighthouse):**
    - **AVIF + WebP obligatorio en `<picture>` para Hero LCP y fotos principales:** generar variantes AVIF (`quality=44–52, speed=4`) + WebP (`method=6`) con breakpoints exactos (`480w`, `640w`, `800w`, `1200w` para Hero; `480w`, `600w`, `800w` para tarjetas editoriales) y alinear `<link rel="preload" as="image" type="image/avif" imagesrcset="..." imagesizes="..." fetchpriority="high" />` con el Hero para no duplicar descargas.
    - **Miniaturas inline (`.inline-thumb`, avatares, badges <= 90px):** **PROHIBIDO** reutilizar el `srcset` de `480w/800w/960w` ni `sizes="(max-width: 768px) 100vw, 520px"` en una miniatura de `52–78px` (desperdicia 50–75 KiB por miniatura en móvil). Generar siempre una variante dedicada **`160w`** (`*-160w.avif` ~2–3 KiB + `*-160w.webp` ~4 KiB) con `sizes="(max-width: 768px) 56px, 78px"`.
    - **`sizes` exacto en tarjetas móviles:** usar `sizes="(max-width: 768px) calc(100vw - 32px), 520px"` (en vez de `100vw` genérico) para evitar sobre-descarga en contenedores con padding lateral.

