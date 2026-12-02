# DESIGN SYSTEM — ANTI-AI PATTERNS, COMPOSICIÓN EDITORIAL, SEPARADORES DIVI Y FONDOS WEBP

## 1. OBJETIVO PRINCIPAL DEL SISTEMA VISUAL
Diseña interfaces web con apariencia de trabajo realizado por un equipo profesional de diseño UI/UX, dirección de arte y desarrollo frontend.
- **Evita por completo** la estética genérica de páginas generadas automáticamente mediante IA (plantillas SaaS repetitivas, dashboards prefabricados o grids clónicos de 3 tarjetas idénticas).
- **Regla definitiva:** *No basta con eliminar elementos. Debes sustituirlos por alternativas de diseño intencionales. Nunca sacrifiques la calidad visual, la jerarquía ni la experiencia del usuario.*

---

## 2. REGLA DE DISEÑO — ELIMINAR BADGES Y ELEMENTOS TIPO PILL
**Evita utilizar etiquetas tipo Pill Badge, Chips, Eyebrow Badges o cualquier elemento que encierre textos dentro de contenedores pequeños con bordes completamente redondeados (`border-radius: 999px`).**

No utilices:
- Etiquetas encapsuladas con forma de píldora.
- Textos dentro de pequeñas cápsulas con fondos de colores.
- Iconos acompañados de texto dentro de contenedores redondeados.
- Bordes excesivamente redondeados en elementos decorativos o botones genéricos repetitivos.

**Alternativa obligatoria:**
- Utiliza textos independientes (`.brand-kicker`), subtítulos, pequeños textos en mayúsculas con tracking amplio (`letter-spacing: 0.14em`), separadores sutiles con línea fina (`.brand-kicker-line`) o etiquetas tipográficas **sin contenedor**.

---

## 3. ELEMENTOS PROHIBIDOS (PATRONES GENÉRICOS DE IA)
Evita utilizar de manera automática:
- Badges, chips y etiquetas tipo pill.
- Tarjetas con esquinas excesivamente redondeadas (`border-radius > 16px` sin razón editorial).
- Tres tarjetas idénticas repetidas en cada sección.
- Cards dentro de cards (contenedores anidados innecesarios).
- Bento grids sin justificación.
- Degradados decorativos morados, azules y rosas, blobs y manchas desenfocadas.
- Glow, efectos neón y glassmorphism indiscriminado.
- Iconos encerrados en círculos de colores.
- Emojis utilizados como iconografía en la web.
- Títulos con palabras resaltadas mediante degradados.
- Líneas decorativas debajo de todos los encabezados y etiquetas uppercase encima de cada título.
- Números decorativos sin función, mockups ficticios, elementos 3D flotantes o partículas/cursores luminosos.
- Sombras exageradas, animaciones repetitivas de entrada y efectos hover exagerados.
- Testimonios, estadísticas o métricas inventadas (usa el widget conectado a **Reseñas de Google**).

---

## 4. ALTERNATIVAS DE COMPOSICIÓN Y VARIEDAD VISUAL
**Regla de Oro: No repitas la misma composición en más de dos secciones consecutivas.**

Combina coherentemente estas estructuras (`style-core.css` ya incluye las utilidades):
- **A. Cuadrículas de 4 elementos (`.brand-grid-4-clean`):** Cuatro servicios o características equivalentes distribuidos con separadores finos o fondos alternados, **sin encerrar cada elemento en una tarjeta**. En móvil cambia a 2 o 1 columna.
- **B. Cuadrículas de 2 elementos / Imagen + Contenido 50/50 (`.brand-split-50` y `.is-reversed`):** La fotografía ocupa el 50% y el texto el 50% restante; la siguiente sección invierte la distribución.
- **C. Listas editoriales (`.brand-editorial-list`):** Listas numeradas reales (`01`, `02`, `03`), separadores horizontales finos (`1px`), títulos destacados y descripciones breves. **Nunca conviertas cada paso de un proceso en una tarjeta.**
- **D. Composiciones asimétricas (`.brand-asym-60-40` / `.brand-asym-70-30`):** Un bloque principal amplio y uno secundario más pequeño; imágenes de diferentes proporciones y jerarquía por tamaño y espacio negativo.
- **E. Diseño editorial:** Titulares expresivos serif o display, fotografías reales grandes, columnas de texto, márgenes amplios inspirados en publicaciones profesionales.
- **F. Tablas y comparativas (`.brand-clean-table`):** Para precios, planes, materiales o diferencias de servicio, con jerarquía tipográfica clara y separadores discretos en lugar de 3 tarjetas de precios idénticas.
- **G. Bloques horizontales (`.brand-strip-horizontal`):** Servicios o garantías con divisores verticales sutiles y espaciado uniforme.
- **H. Bandas con Fotografía WebP de Fondo (`.brand-bg-photo-section`):** Imagen real a pantalla completa de fondo con velo de contraste oscuro o cálido (`>= 4.5:1`), sin gradientes artificiales.

---

## 5. ADAPTACIÓN ESTÉTICA AL CLIENTE Y DIVERSIDAD DE MENÚS
1. **Paleta extraída del negocio (Instagram / Fotos / Marca):** Nunca uses la misma paleta genérica en dos proyectos. Define colores primarios, 1 o 2 acentos con contraste real y tipografía propia del nicho:
   - *Construcción & Remodelación:* Grafito/Pizarra + Terracota o Latón arquitectónico + Hueso (`Space Grotesk` + `IBM Plex Sans`).
   - *Belleza & Barbería:* Negro mate / Espresso + Dorado champán o Rosa seco editorial + Crema (`Cormorant Garamond` + `Plus Jakarta Sans`).
   - *Veterinarias:* Verde salvia / Bosque amigable + Terracota cálido + Marfil (`Fraunces` + `DM Sans`).
   - *Gimnasio / Centro Deportivo:* Carbón intenso / Asfalto + Naranja o Lima de alto contraste técnico + Gris acero (`Barlow Condensed` / `Syne` + `Inter`).
   - *Restaurante QR / Gastronomía:* Burdeos / Olivo / Carbón + Crema editorial + Ocre (`Playfair Display` + `Plus Jakarta Sans`).
2. **Arquitectura de Menú Variada:** Alterna entre Header Asimétrico, Header Editorial con Logo Centrado, Header Minimalista con Drawer Lateral o Barra de Acción Rápida según el nicho (ver `01-arquitectura-ux-y-copys.md`).

---

## 6. CATÁLOGO DE SEPARADORES ESTILO DIVI & MULTICAPA ZERO-SEAM
En lugar de usar siempre la misma onda sencilla, alterna los separadores SVG multicapa incluidos en [`../assets/starter-templates/divi-dividers.php`](../assets/starter-templates/divi-dividers.php) y documentados para **Divi Visual Builder (`Section Settings > Design > Dividers`)**:

| Estilo en `brand_render_divider()` | Equivalente Divi / Descripción Visual | Cuándo Usarlo |
|---|---|---|
| **`curved-layered`** | **Divi Curved con doble banda traslúcida** (como referencia del cliente): arco suave con 2 capas semitransparentes (`0.28` y `0.52`) creando profundidad antes del cambio de sección. | Transición principal Hero -> Contenido o Footer tecnológico/corporativo. |
| **`slant-rounded`** | **Divi Slant Asimétrico con esquina redondeada suave + borde traslúcido**: corte diagonal dinámico suavizado en la esquina inferior. | Secciones de impacto visual, transición de bandas oscuras con texto destacado hacia fondo claro. |
| **`wave-dual`** | **Divi Waves Multicapa**: onda orgánica fluida de dos crestas con halo sutil superior. | Salud, bienestar, odontología, veterinaria y turismo. |
| **`arch-soft`** | **Divi Clouds / Arch**: arco simétrico arquitectónico limpio. | Hoteles boutique, salones, diseño interior. |
| **`step-editorial`** | **Corte Escalonado Editorial**: escalón limpio con ángulo recto sutil para bloques 50/50 o galerías. | Construcción, arquitectura, inmobiliaria, portafolios. |
| **`mountains-peak`** | **Divi Mountains**: relieve escalonado de dos planos. | Turismo de montaña, ecolodges, terrenos campestres. |
| **`diagonal-split`** | **Divi Diagonal / Slant recto**: corte limpio en ángulo agudo con capa paralela sutil. | Gimnasios, centros deportivos, remodelaciones industriales. |

### Regla Matemática Zero-Seam (Obligatoria en Todo Divisor):
1. Todo contenedor con divisor usa `.brand-has-divider` (`position: relative; overflow-x: clip;`).
2. Todo divisor usa `left: -3px; right: -3px; bottom: -2px;` (o `top: -2px` si es superior) y cierra el `<path>` por debajo del `viewBox` (`L1440,124 L0,124 Z`).
3. **Nunca** mezcles un `linear-gradient` tocando el borde horizontal de un divisor SVG sólido: el color base (`fill_color`) del divisor superior/inferior **debe coincidir exactamente** con el color sólido de fondo de la sección receptora.

---

## 7. FONDOS FOTOGRÁFICOS WEBP Y ANIMACIONES GPU
- **Imágenes de Fondo Optimizadas (`.webp`):** Toda fotografía de fondo de sección, portada de blog (`1200x675`) o card debe convertirse automáticamente de PNG/JPG a **WebP comprimido** ejecutando [`../scripts/convert_to_webp.py`](../scripts/convert_to_webp.py) antes de cargarse en WordPress o CSS.
- **Animaciones Sobrias y GPU-Safe:** Anima únicamente `transform` y `opacity`, limita el `ScrollReveal` a transiciones sutiles y profesionales (evitando efectos exagerados en cada elemento) y respeta siempre `prefers-reduced-motion: reduce`.

---

## 8. ICONOGRAFÍA OFICIAL FONT AWESOME 6 (PROHIBIDO SVGS ASIMÉTRICOS MANUALES)
- **Estandarización Total de Iconos:**
  - **Prohibido** fabricar o incrustar manualmente rutas de `<svg>` para iconos habituales (WhatsApp, Facebook, Instagram, flechas, checks, teléfonos, pin de mapa, calendario, etc.).
  - Los SVGs incrustados a mano suelen ser asimétricos, tener grosores de trazo incompatibles, escalas dispares y dar apariencia de "librerías mezcladas".
  - **Obligatorio:** Usa siempre la librería oficial encolada **Font Awesome 6** (`<i class="fa-brands fa-whatsapp"></i>`, `<i class="fa-brands fa-facebook-f"></i>`, `<i class="fa-brands fa-instagram"></i>`, `<i class="fa-solid fa-location-dot"></i>`, `<i class="fa-solid fa-calendar-check"></i>`, `<i class="fa-solid fa-arrow-right"></i>`, etc.).
  - Esto garantiza simetría matemática perfecta, escala fluida, nitidez vectorial en todas las pantallas y coherencia visual en todos los botones y barras de la web.

---

## 9. AUDITORÍA OBLIGATORIA ANTES DE ENTREGAR
Antes de dar cualquier página por terminada, revisa las capturas reales (Desktop `1280x800`, Tablet `820x1024`, Móvil `390x844`):
- ¿Hay algún pill badge o cápsula decorativa? -> **Eliminar.**
- ¿Se usan SVGs artesanales asimétricos en vez de iconos estándar de Font Awesome? -> **Reemplazar por Font Awesome 6.**
- ¿Parece una plantilla genérica o repite 3 tarjetas iguales? -> **Rediseñar alternando composiciones.**
- ¿Todas las secciones tienen la misma estructura o repiten la misma composición consecutivamente? -> **Variar.**
- ¿El menú es diferente al proyecto anterior y tiene espacio negativo limpio? -> **Validar.**
- ¿Las fotografías e imágenes de fondo cargan en `.webp` ligero y se ve nítido el contraste de texto? -> **Validar.**
- ¿Los separadores Divi encajan sin costuras de 1px? -> **Validar visualmente.**
