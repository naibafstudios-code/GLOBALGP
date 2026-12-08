# Guía Maestra: Cómo Construir Artículos Pilar para Posicionar en Top 1 de Google (SEO + GEO + Google Imágenes + CRO)

Especificación técnica, editorial y de conversión obligatoria para redactar y publicar artículos pilar capaces de posicionar en Top 1 en Google, captar tráfico en Google Imágenes y Google Discover, y ser citados por Google AI Overviews, Gemini, ChatGPT Search y Perplexity.

---

## 1. Arquitectura Cuantitativa Obligatoria (Por Cada Artículo Pilar)
- **Extensión visible:** 4.500 a 6.000 palabras dentro de `<article>`.
- **Estructura de encabezados:** Exactamente `1 <h1>`, `14–20 <h2>`, `20–50 <h3>`, `4–10 <h4>`.
- **Tablas HTML reales (`<table>`):** `6–12` tablas comparativas o matrices de precios/datos (extracción directa en Featured Snippets y GEO).
- **Acordeones nativos (`<details><summary>`):** `20–30` acordeones HTML5 (0 ms INP, 100% indexables por Googlebot), repartidos entre tablas extensas / logs de auditoría (`5–6`) y el bloque de Preguntas Frecuentes (`17–20`).
- **Imágenes optimizadas + SVG inline:** `6–25` imágenes `.webp`/`.avif` reales (`1200x630` para Hero con `<= 75 KB`, secundarias `< 45 KB`, todas dentro de `<figure><figcaption>` con `width`/`height` y `alt` descriptivo) + `2–3 <svg viewBox="..." role="img">` inline de 1–2 KB.
- **Botones CTA (Conversión):** `12–17` puntos de conversión distribuidos apuntando a la oferta ganadora (WhatsApp, cotizador y calculadora) con sub-copy reductor de fricción (`35% OFF · Cuotas sin intereses · Consulta Gratuita`) + barra sticky fija inferior en móvil (`<= 768px`).
- **Schema JSON-LD (3 bloques válidos):**
  1. `@graph` conectado por `@id` (`["WebPage","ItemPage"]`, `BreadcrumbList`, `Article`, `Service`/`TravelAgency` con `hasOfferCatalog`, `ImageObject`, `WebSite`, `Person`, `Organization`).
  2. `HowTo` sincronizado 1:1 con los 5 pasos de la metodología.
  3. `FAQPage` sincronizado palabra por palabra con las 17–20 preguntas frecuentes.
- **Presupuesto de rendimiento WPO:** Peso inicial `< 450 KB` (sin vídeos embebidos con iframe; usar patrón Video Facade si aplica) y total de nodos DOM `< 1.200`.

---

## 2. Fase 0: Metadatos de Alto CTR y Cabeceras `<head>`
- **Slug (URL):** Corto, en minúsculas, guiones medios, sin tildes, sin palabras vacías y **SIN año** (`/{keyword-principal}-{modificador}/`).
- **Meta Title (`<title>`):** Estrictamente `52 a 62` caracteres: `[Keyword Exacta al inicio] + [Año] + [Ángulo] | [Marca]`.
- **Meta Description:** Estrictamente `140 a 155` caracteres empezando con `✚`, `✓` o `▶` + `2–4` palabras en MAYÚSCULAS prometiendo comparativa o datos reales.
- **Cabeceras `<head>` obligatorias:**
  - `<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">`
  - `<link rel="canonical" ...>` + `<link rel="alternate" hreflang="es-CO" ...>`
  - `<link rel="preload" as="image" ... fetchpriority="high">` sobre la miniatura Hero (`1200x630` `.avif`/`.webp`).
  - Etiquetas `og:image` (`1200x630`), `twitter:card="summary_large_image"` y `primaryImageOfPage` en Schema JSON-LD.

---

## 3. Las 15 Secciones Obligatorias del Artículo Pilar
1. **Barra Superior + Header + Breadcrumbs** sincronizados con `BreadcrumbList`.
2. **Hero Above the Fold + Veredicto Inmediato + Miniatura `1200x630` + Strip de 4 Métricas de Confianza** (`fetchpriority="high"`, `decoding="sync"`, sin `loading="lazy"`).
3. **Tabla de Contenidos (TOC) Interactiva** en 2 columnas con enlaces ancla `#id` a los `<h2>`.
4. **Tabla Comparativa Maestra** (recuadro *Snippet-Ready* de 40–55 palabras + tabla comparando nuestra solución ganadora `.winner-row` en 1.ª posición frente a 8–12 alternativas reales + CTA).
5. **El Problema y Coste de Oportunidad + Gráfico SVG Inline #1** + comparativa visual Lado a Lado + CTA.
6. **Bloque Educativo de Autoridad (6–8 Pilares `<h3>`)** incluyendo obligatoriamente un `<h3>Falso mito: ...</h3>` + CTA.
7. **Comparativa Transparente de Planes y Precios** (3 tarjetas en condiciones iguales, plan central destacado `🥇 Más rentable`, precio original tachado + oferta actual + botón CTA por tarjeta).
8. **Herramienta Interactiva CRO (Calculadora / Simulador < 2 KB JS):** Calcula ahorro, total neto o cuotas sin intereses y pre-arma el enlace de WhatsApp / formulario con los parámetros elegidos.
9. **Foso Defensivo (5–6 Pruebas/Auditorías Empíricas Propias):** Tablas detalladas y registros dentro de desplegables `<details><summary>`, galería clicable de 3 fotos con zoom ligero y mini-conclusión + CTA en cada prueba.
10. **Matriz por Perfiles / Ciudades de Salida (8–10 filas) + Gráfico SVG Inline #2** (diagrama de flujo / arquitectura de reserva).
11. **Errores Fatales a Evitar (10–12 puntos en 2 columnas)** con enlaces internos contextuales hacia artículos satélite del clúster + CTA.
12. **Casos de Éxito Reales (3 tarjetas Antes vs. Después) + Bloque de Reseñas 5.0★** + CTA.
13. **Metodología / Proceso en 5 Fases Numeradas** sincronizadas 1:1 con Schema `HowTo`.
14. **Bloque "Facts, Facts, Facts" — 17 a 20 Preguntas Frecuentes (`<details>`)** sincronizadas palabra por palabra con Schema `FAQPage`.
15. **Cierre Psicológico Neutral + Widget de Valoración por Estrellas + Compartir Social (`rel="nofollow noopener noreferrer"`) + Author Box (E-E-A-T) + Super-CTA Final + Sticky Bar Móvil.**
