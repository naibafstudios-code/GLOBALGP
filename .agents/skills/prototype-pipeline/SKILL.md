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

### Paso 8: Reporte final
Entrega:
- Empresa y UUID
- URL final en vivo (`https://<slug>.naibaf.fun`)
- Tipo de despliegue (`Static — HTML/CSS/JS`)
- Confirmación de actualización en Neon (`Ya se hizo`) y confirmación de que ningún otro sitio de la cuenta fue afectado.
