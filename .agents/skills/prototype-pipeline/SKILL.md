---
name: prototype-pipeline
description: "Automatiza el flujo completo de prototipos web de NAIBAF STUDIOS: detecta encuestas pendientes en Neon PostgreSQL, construye primero un prototipo estático (HTML + CSS + JS) siguiendo las reglas de diseño de skills/design/, publica en Hostinger bajo <slug>.naibaf.fun, verifica HTTPS 200 y marca el estado como 'Ya se hizo' en Neon. Reserva WordPress + Divi + powercode-admin para el despliegue final tras la aprobación del cliente."
---

# NAIBAF STUDIOS — Pipeline de Prototipos Web (2 Fases)

Usa esta skill cuando el usuario (o el watcher automático `scripts/watch-neon.js`) solicite procesar empresas pendientes en Neon PostgreSQL o desplegar prototipos en Hostinger.

## Arquitectura en 2 Fases

- **Fase 1 (Automática — Prototipo Completo en HTML + CSS + JS puro):**
  - Construye un prototipo estático limpio y rápido en `sites/<slug>/` (`index.html`, CSS, JS e imágenes WebP responsivas) aplicando **el 100% del sistema visual y UX de `skills/design/`**: identidad propia del nicho, **separadores de sección estilo Divi Zero-Seam (SVG multicapa)** entre cambios de fondo (nunca cortes planos), reseñas estilo Google, historia, cotizador interactivo, pie de página legal/cookies con contraste WCAG AA, `<meta name="description">` explícito, `/llms.txt` con enlaces Markdown `[Título](URL)` y cero popups/banners bloqueantes en la carga inicial (`CLS = 0.000`, `PageSpeed 100`).
  - Se publica automáticamente en `https://<slug>.naibaf.fun` y se marca `prototipo_estado = 'Ya se hizo'` en Neon para revisión y ajustes visuales del cliente.
- **Fase 2 (Post-aprobación del cliente — Migración 1:1 a WordPress):**
  - **Solo cuando el cliente aprueba el prototipo final y sus cambios visuales**, se migra a WordPress (`webs/<slug>/`) **portando el HTML y CSS aprobado 1:1 verbatim** (prohibido cambiar colores, reseñas, historia ni simplificar el diseño aprobado) e integrando `powercode-admin` (con Analítica habilitada para Editor), `naibaf-maintenance-mode`, gestor de Flyers/Popups, blog SEO de 10 artículos pilares, políticas legales Colombia + Cookies y verificación PageSpeed 100/100/100/100 + 3/3 Agentes.

---

## Requisitos previos

Las credenciales se leen únicamente desde `.env` local (nunca se suben a Git):
- `DATABASE_URL` (Neon PostgreSQL)
- `HOSTINGER_API_TOKEN` (Bearer token de `https://developers.hostinger.com`)
- `HOSTINGER_ORDER_ID=1007116439`
- `HOSTINGER_BASE_DOMAIN=naibaf.fun`

---

## Reglas de seguridad obligatorias

1. **Sitios protegidos (NO tocar, modificar ni borrar jamás salvo orden explícita):**
   - `naibaf.fun` (principal, Node.js 22 · Astro SSR)
   - `cosegui.naibaf.fun`
   - `constructoralencova.site`
   - `muebleslaperla.naibaf.fun`
   - `pipecomunicaciones.naibaf.fun`
   - `sc-beauty.naibaf.fun`
   - `graphicpaintstudio.naibaf.fun`
   - `form.naibaf.fun`
   - `quinchacolors.naibaf.fun`
2. **Secretos:** Nunca imprimas ni subas a GitHub el `DATABASE_URL` ni el `HOSTINGER_API_TOKEN`.

---

## Flujo Automático Paso a Paso (Fase 1 — Prototipo Estático HTML/CSS/JS)

### Paso 1: Revisar encuestas pendientes en Neon
```bash
node scripts/neon.js pending
```
- Si no hay filas con `prototipo_estado = 'No se ha hecho'`, informa que todo está al día y detente.
- Para cada encuesta pendiente (o el UUID recibido por el watcher), obtén el JSON completo:
```bash
node scripts/neon.js get <UUID>
```

### Paso 2: Definir subdominio y verificar que no exista
```bash
node scripts/hostinger.js slug "<business_name>"
node scripts/hostinger.js list
```
Convención: `<slug-empresa>.naibaf.fun` (minúsculas, sin tildes, sin espacios).

### Paso 3: Leer la Skill de Diseño antes de diseñar
Consulta obligatoriamente antes de escribir código:
- `skills/design/SKILL.md` (Reglas de Oro 1–9 y 16)
- `skills/design/references/01-arquitectura-ux-y-copys.md`
- `skills/design/references/02-sistema-visual-y-animaciones.md`
- `skills/design/references/08-rendimiento-accesibilidad-100-pagespeed.md`

### Paso 4: Construir el prototipo estático en `sites/<slug>/`
Crea un sitio estático puro (**HTML + CSS + JS**, con `sites/<slug>/index.html` listo para publicar sin paso de compilación pesado) cumpliendo estrictamente:
- **Identidad propia por nicho** (prohibido clonar plantillas; logotipo tipográfico editorial o monograma SVG minimalista, nunca un cuadro/círculo con ícono genérico).
- **Cero Pill Badges / Chips / Eyebrow Badges** (`border-radius: 999px` prohibido en etiquetas). Usa `.brand-kicker` tipográfico sin contenedor.
- **Anti-AI Patterns:** sin gradientes morados/neón, sin repetir 3 cards idénticas en secciones consecutivas, sin emojis como iconografía UI, sin métricas inventadas.
- **Copywriting sugestivo de alto deseo** basado en los datos reales de `answers` (prohibido escribir literal "Lo veo lo quiero").
- **Iconografía Font Awesome 6 SVG Inline (Zero-CDN):** sin cargar `cdnjs.cloudflare.com/.../font-awesome`.
- **Enlaces vivos:** teléfono `tel:+...` con botón copiar al portapapeles (`.brand-copy-btn` con feedback "¡Copiado!"), `mailto:`, dirección con enlace a Google Maps y botón flotante de WhatsApp.
- **PageSpeed 100 & Accesibilidad 100:** CSS minificado/inline, fuentes asíncronas, imágenes WebP optimizadas (`width`/`height`, `fetchpriority="high"` solo en Hero LCP, `loading="lazy"` below-the-fold), contraste WCAG AA >= 4.5:1, orden secuencial de encabezados y archivo `/llms.txt` en la raíz del sitio.

### Paso 5: Crear subdominio y publicar en Hostinger
1. Si `<slug>.naibaf.fun` aún no existe:
   ```bash
   node scripts/hostinger.js create <slug>.naibaf.fun
   ```
   *(El script hace polling automático hasta que `status` sea `completed`.)*
2. Despliega la carpeta estática:
   ```bash
   node scripts/hostinger.js deploy-static <slug>.naibaf.fun sites/<slug>
   ```

### Paso 6: Verificación final obligatoria
```bash
node scripts/hostinger.js verify <slug>.naibaf.fun
```
Confirma HTTP 200, certificado SSL válido y que ningún otro sitio existente fue afectado.

### Paso 7: Actualizar estado en Neon
Solo después de verificar que el sitio responde HTTP 200:
```bash
node scripts/neon.js done <UUID> https://<slug>.naibaf.fun
```

### Paso 8: Reporte final (Fase 1)
Entrega:
- Empresa y UUID
- URL final en vivo (`https://<slug>.naibaf.fun`)
- Tipo de despliegue (`Static — HTML/CSS/JS`)
- Confirmación de actualización en Neon (`Ya se hizo`) y confirmación de que ningún otro sitio de la cuenta fue afectado.

---

## Flujo Completo Paso a Paso (Fase 2 — Migración 1:1 a WordPress + POWERCode Admin + Optimización Superior)

Solo ejecutar cuando el usuario apruebe el prototipo visual de Fase 1:

### Paso 1: Aprovisionar WordPress limpio en Hostinger
- Instalar WordPress en `<slug>.naibaf.fun` vía API Hostinger (`POST /api/hosting/v1/accounts/u281761064/wordpress/installations`, `language: es_CO`, `login: naibaf_superadmin`, `email: fabbiandev@gmail.com`).
- Instalar y activar plugins base gratuitos de alto rendimiento: **`seo-by-rank-math`** (SEO + Sitemap) y **`ultimate-addons-for-gutenberg` (Spectra)** (maquetador visual gratuito y ultra-rápido para que el cliente edite páginas y suba artículos; desencolar sus assets en `is_front_page()` para mantener PageSpeed 100).

### Paso 2: Portar 1:1 el Diseño Aprobado a Tema Propio (`<slug>-starter`)
- **PROHIBIDO** reescribir o simplificar el CSS/HTML aprobado en Fase 1: portar **1:1 verbatim** conservando paleta exacta, reseñas, historia, separadores Divi Zero-Seam (`divi-dividers.php`) y sliders multi-foto WebP reales.
- Aplicar el estándar **PageSpeed 100/100/100/100 + 3/3 Agentes**:
  - `bundle.min.css` inline en `wp_head`, cero Font Awesome CDN (`fa6-icons.php`), Google Fonts asíncronas con `&display=optional` + `@font-face` fallback métrico (`CLS = 0.000`).
  - Desactivar Speculative Loading (`wp_speculation_rules_configuration => __return_null`) y `hostinger-reach-embed` para evitar falsos `NO_LCP` en Lighthouse 13+.
  - `<meta name="description">` explícito, headers de seguridad (`HSTS`, `XFO`, `nosniff`, `COOP`), `/llms.txt` con enlaces Markdown `[Título](URL)`, y popups/cookies disparados solo tras scroll/interacción.
  - Recorte de alta precisión (alpha matting) del logotipo del cliente en versiones `@1x/@2x` para fondo claro y fondo oscuro (nunca `filter: brightness(0) invert(1)`).
  - **Entrega Óptima de Imágenes (`<picture>` AVIF + WebP):** Hero LCP (`480w/640w/800w/1200w` con `<link rel="preload" as="image" type="image/avif">`), fotos editoriales (`480w/600w/800w` con `sizes="(max-width: 768px) calc(100vw - 32px), 520px"`), y miniaturas inline (`<= 90px`) SIEMPRE con variante dedicada **`160w`** (`*-160w.avif`/`webp`, ~3 KiB) y `sizes="(max-width: 768px) 56px, 78px"` (jamás `800w` ni `100vw` en miniaturas).

### Paso 3: Integrar POWERCode Admin v4.1.2 (Panel Visual Inmersivo + PIFA + Admin Shell) + Plugin del Cliente
- Desplegar **`powercode-admin` v4.1.2** (de `skills/design/assets/plugins/powercode-admin.zip`) y **`naibaf-maintenance-mode`** (inactivo en producción) como estándar obligatorio en todas las webs:
  - **Experiencia Inmersiva & Mascota PIFA (`PowerCode_Experience` + `PowerCode_Admin_Shell`):** el panel sustituye el menú crudo de WordPress por una barra lateral unificada a la medida de la marca, con buscador de menús, drawer móvil, rachas de actividad, métricas en vivo y la mascota guía **PIFA** (12 emociones en `assets/img/pifa/`).
  - **Tokens Semánticos Nativos** sincronizados en `powercode_settings` (`theme_mode: hybrid`, `sidebar_bg`, `topbar_bg`, `primary_color`, `accent_color`, `custom_logo_url` para fondo claro en `.pcx-as-brandmark`, `custom_logo_dark_url` y `login_logo_url` para fondo oscuro en `/pc-admin/`, `login_bg_color`, `login_card_bg`, `favicon_url`, `white_label_enabled: 1`, `pc_admin_slug: pc-admin`) — **nunca** pisar POWERCode con CSS crudo `!important`.
  - **Modelo de Permisos SuperAdmin vs Editor Empoderado:**
    - **SuperAdmin (`administrator`):** acceso 100% total sin restricciones (POWERCode Settings, Roles & Permisos, Plugins, Temas, Usuarios, Herramientas, Ajustes, Analítica, Panel PIFA).
    - **Editor / Cliente (`editor`):** aterriza automáticamente en su **Panel Visual con PIFA (`admin.php?page=pc-panel`)** con `powercode_access_panel` y `powercode_view_analytics`, acceso a Analítica & Tráfico, Entradas/Blog, Páginas (sin borrar), Medios y módulos propios del cliente (Flyers/Métricas) — siente control total de su negocio — mientras `PowerCode_Permission_Guard` bloquea server-side (HTTP 403) `plugins`, `appearance`, `users`, `tools`, `settings`, `powercode_settings` y `comments` (si están cerrados).
  - Protección de WP Admin Bar (`body.admin-bar .site-header { top: 32px; }`, móvil `46px`, `z-index: 99999` vs `#wpadminbar` `9990`) y logout limpio hacia `/pc-admin/?loggedout=true`.
- Desplegar **`naibaf-maintenance-mode`** (listo en WP-Admin, apagado en producción) y el plugin propio del cliente (`<slug>-studio`) con:
  - Gestor fácil de **Flyers y Popups** (subir imagen + switches Sección/Popup).
  - **Panel de Métricas y Cotizaciones** accesible para `editor` y `administrator`.
  - **Bloques Rápidos del Editor** (`register_block_pattern`) con la identidad del cliente.
  - **Blindaje Anti-"Hello World"** (`pre_option_show_on_front => 'page'`).

### Paso 4: Blog SEO (10 Artículos Pilares), Legal Colombia y Credenciales
- Publicar `/blog/` + **10 artículos pilares SEO** (+1,800–2,000 palabras, 2 tablas comparativas, casos reales, FAQs `<details>`, miniaturas WebP 16:9 1:1 y meta Rank Math).
- Crear páginas legales Colombia (Ley 1581/2012, Ley 1480/2011 + `sic.gov.co`, Ley 2300/2023, normativa sectorial) + Banner y Modal granular de Cookies + casilla Habeas Data no premarcada.
- Crear usuarios estándar NAIBAF (`naibaf_superadmin` + `<cliente>` con rol `editor`) y guardar `webs/<slug>/CREDENCIALES.md` **solo en local (gitignored)**.

### Paso 5: QA Multiscreen + Entrega Final
- Verificar con Playwright en Desktop (`1440×900`) y Móvil (`390×844`): HTTP 200 en portada, `/blog/`, 10 artículos, páginas legales y `/llms.txt`, `0px` overflow, `0` errores JS, login verificado de `naibaf_superadmin` y `<cliente>`, y confirmación de que ningún otro sitio de Hostinger fue tocado.
