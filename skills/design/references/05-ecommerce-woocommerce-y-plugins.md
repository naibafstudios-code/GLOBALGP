# Módulo 05: E-Commerce WooCommerce, Multimedia Explica-Producto y Suite NAIBAF STUDIOS

## 1. Integración Automática con WooCommerce (Tiendas en Línea)
Cuando el proyecto del cliente sea tienda en línea, catálogo transaccional o venta directa de productos/servicios:
1. Activa **WooCommerce** desde WP-CLI (`wp plugin install woocommerce --activate` o vía `--install-woo`).
2. Provisiona **producto por producto** con [`woo_provision_products.py`](../scripts/woo_provision_products.py), nunca dejando productos "lorem ipsum" ni precios de demostración:
   ```bash
   python scripts/woo_provision_products.py --export-template ./catalog.json
   python scripts/woo_provision_products.py --wp-path ./site --catalog ./catalog.json --install-woo
   ```
3. Cada producto debe incluir:
   - **SKU único** (para re-ejecución idempotente), categoría real, precio en moneda local (`COP` por defecto) y stock real.
   - **Copy corto orientado a beneficio** + descripción técnica clara + garantía/envío.
   - **Imagen principal y galería en `.webp`** optimizadas previamente con `scripts/convert_to_webp.py`.
   - Soporte de **productos simples y variables** (tallas, colores, planes o presentaciones).

---

## 2. Disciplina con Sliders / Calculadoras Interactivas
- **NO** añadas sliders, rangos ni calculadoras interactivas decorativas "por rellenar" o por imitar otros sitios.
- **SÍ** impleméntalas únicamente cuando resuelvan una objeción real de compra del cliente en ese rubro:
  - Inmobiliaria: simulador real de cuota inicial vs. canon mensual / valor de inversión.
  - ISP / Telecom: estimador según cantidad de dispositivos y teletrabajo/streaming.
  - Remodelación / Pisos / Construcción: calculadora real por m².
- En rubros donde el cliente busca confianza rápida (clínicas médicas, restaurantes, consultorías, hoteles boutique), sustitúyelo por **tablas comparativas limpias, listas editoriales o selector directo de fecha/servicio**.

---

## 3. Arquitectura de Menú: Altura Vertical en px, Centrado y CTA Visible
Varía intencionalmente la geometría del header según la personalidad del cliente usando [`style-core.css`](../assets/starter-templates/style-core.css):
- **Compacto (`64px` — `.brand-header-compact`):** ideal para e-commerce, SaaS local y directorios con barra de búsqueda.
- **Estándar (`76px` — `.brand-header-standard`):** equilibrio limpio para clínicas, servicios corporativos y telecomunicaciones.
- **Editorial (`92px` — `.brand-header-editorial`):** marcas de lujo, arquitectura, inmobiliarias patrimoniales y hoteles boutique.
- **Centrado opcional (`.brand-nav-centered`):** cuando existan 4 a 6 ítems de una sola palabra, centra el `<nav>` entre el logo (izquierda) y el botón de conversión (derecha) usando grilla `1fr auto 1fr`.
- **CTA del menú (`.brand-header-cta`):** siempre contrastado con `--brand-accent`, visible sin scroll y con verbo de acción directo (*Cotizar*, *Reservar*, *Agendar*, *Comprar*).
- **Regla anti-basura en menú:** máximo **1 a 2 palabras por enlace**, nunca 3+ palabras ni menús envueltos en dos líneas.

---

## 4. Secciones con Imágenes Desvanecidas y Videos de YouTube Informativos
- **Fondos fotográficos desvanecidos (`.webp`):** utiliza `.brand-bg-faded` combinada con `.brand-bg-faded-bottom` o `.brand-bg-faded-right` para fundir fotografías reales hacia el color sólido de la sección con `mask-image` suave, manteniendo texto limpio y legible (> 4.5:1).
- **Videos educativos embebidos (YouTube Lazy Facade):** en secciones explicativas donde un concepto técnico o experiencia ayude al cliente a entender lo que compra (ej. *"¿Qué es fibra óptica?"* en un ISP, recorrido arquitectónico en inmobiliaria, procedimiento en clínica), incorpora `.brand-yt-facade` con `[data-yt-id="..."]` gestionado por [`brand-effects.js`](../assets/starter-templates/brand-effects.js):
  - Carga cero iframes en el render inicial (LCP rápido); muestra portada ligera + botón Play y solo inyecta `youtube-nocookie.com` al hacer clic.
  - Selecciona siempre videos reales y relevantes del tema en español.

---

## 5. Suite Obligatoria NAIBAF STUDIOS en WordPress
Todo sitio construido con esta skill instala y configura automáticamente:
1. **`powercode-admin`** (`assets/plugins/powercode-admin/`):
   - Auto-sincroniza logo corporativo en `/wp-login.php` y `/pc-admin`, favicon global (`site_icon` / `<link rel="icon">`) y tokens del panel WP-Admin (`sidebar_bg`, `topbar_bg`, `primary_color`, `accent_color`, `link_color`) directamente con la paleta de la web activa mediante `PowerCode_Brand_Autosync` (o el filtro `powercode_website_brand_config` / opción `naibaf_brand_config`).
   - **Reglas Críticas de Estabilidad y Aislamiento CSS (Bajo Ninguna Circunstancia Romper el Admin ni el Frontend):**
     a. **Aislamiento de Tokens Frontend:** `inject_frontend_toolbar_styles()` en `class-theme-engine.php` DEBE ejecutar `generate_css_variables(true)` para emitir EXCLUSIVAMENTE variables de la barra superior (`--pc-topbar-*`). Jamás inyectar `--color-primary` global ni reglas de hipervínculos `a { color: ... }` en el frontend, ya que tiñen los enlaces y botones de la web pública de los administradores logueados. Todas las reglas de enlaces admin deben estar estrictamente acotadas a `body.wp-admin #wpbody-content a`.
     b. **Bloqueo Anti-Colapso Responsive (`.auto-fold`):** Entre 783px y 960px, WordPress inyecta la clase `.auto-fold` forzando el menú lateral a íconos flotantes con un submenú azul genérico sin estilo. La regla obligatoria en `class-tokens.php` y `powercode-admin.css` es blindar `#adminmenu, #adminmenuback, #adminmenuwrap { width: var(--pc-sidebar-width, 260px) !important; }` para `@media (min-width: 783px)` con indicador activo en el borde izquierdo (`border-left: 3px solid var(--pc-accent)`) y submenú expandido integrado.
     c. **Topbar Monolínea (#wpadminbar a 42px fijos):** El topbar `#wpadminbar` debe mantener siempre `height: 42px !important; white-space: nowrap !important; display: flex !important; align-items: center !important;`. Se eliminan nodos invasivos que provoquen saltos a múltiples filas (`rank-math`, `customize`, `command-palette`, `llar-root`) mediante `get_removable_nodes()` en el hook `wp_before_admin_bar_render`.
     d. **Pestañas Internas Responsivas sin Barras de Scroll (`.powercode-tabs`):** En `theme-builder.css`, las pestañas de personalización deben estructurarse con `flex-wrap: wrap; overflow-x: visible; gap: 8px;`, eliminando anchos rígidos y scrolls horizontales toscos.
     e. **Contención de Avisos y Notificaciones de Terceros (`powercode-core.js`):** Todos los banners `.notice` o `.updated` de plugins externos (ej. Converter for Media) deben confinarse con `.inline` dentro del contenedor principal para evitar que invadan o tapen la cabecera del panel.
     f. **Iconografía SVG y Dashicons Nítidos:** Mantener máscara y color según el tema activo mediante `background-color: var(--pc-sidebar-text)` y `fill` para compatibilidad con SVGs modernos.
2. **`naibaf-maintenance-mode`** (`assets/plugins/naibaf-maintenance-mode/`):
   - Switch rápido en topbar de WordPress y `Ajustes > Modo Desarrollo` para activar/desactivar la pantalla *"Esta página está en desarrollo como proyecto de NAIBAF STUDIOS"* estilizada con los colores y logo de cada cliente.
3. **Botón Flotante de WhatsApp Configurable** ([`whatsapp-float-widget.php`](../assets/starter-templates/whatsapp-float-widget.php)):
   - Configurable desde `Ajustes > WhatsApp Flotante` (número, mensaje automático, posición izquierda/derecha, color y texto hover).
4. **Firma Obligatoria de Autoría en Footer con Enlace Oficial** (`naibaf_render_footer_credit()`):
   - Al cierre estricto del `<footer>`, incluye con tipografía discreta (`.naibaf-footer-credit`): *"Esta página web fue desarrollada por <a href=\"https://naibaf.fun\" target=\"_blank\" rel=\"noopener\">NAIBAF STUDIOS</a>"*. El enlace a `https://naibaf.fun` es estándar no negociable en todos los proyectos de la factoría.
