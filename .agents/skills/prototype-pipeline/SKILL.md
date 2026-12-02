---
name: prototype-pipeline
description: "Automatiza el flujo completo de prototipos web de NAIBAF STUDIOS: consulta encuestas pendientes en Neon PostgreSQL, construye cada sitio siguiendo la skill de diseño, publica en Hostinger bajo <slug>.naibaf.fun, verifica HTTPS 200 y marca el estado como 'Ya se hizo' en Neon."
---

# NAIBAF STUDIOS — Pipeline de Prototipos Web

Usa esta skill cuando el usuario pida revisar sitios web pendientes, construir prototipos desde la base de datos Neon, o publicar prototipos en Hostinger.

## Requisitos previos

Las credenciales se leen desde `.env` (nunca se suben a git):
- `DATABASE_URL` (Neon PostgreSQL)
- `HOSTINGER_API_TOKEN` (Bearer token de `https://developers.hostinger.com`)
- `HOSTINGER_ORDER_ID=1007116439`
- `HOSTINGER_BASE_DOMAIN=naibaf.fun`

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

## Flujo paso a paso

### Paso 1: Revisar encuestas pendientes en Neon
```bash
node scripts/neon.js pending
```
- Si no hay filas con `prototipo_estado = 'No se ha hecho'`, informa al usuario que todo está al día y detente.
- Para cada encuesta pendiente, obtén el JSON completo de sus respuestas:
```bash
node scripts/neon.js get <UUID>
```

### Paso 2: Definir subdominio del prototipo
Genera el subdominio usando la convención `<slug-empresa>.naibaf.fun` (minúsculas, sin tildes, sin espacios):
```bash
node scripts/hostinger.js slug "<business_name>"
```
Verifica primero que ese dominio no exista ya en Hostinger:
```bash
node scripts/hostinger.js list
```

### Paso 3: Construir el sitio siguiendo la Skill de Diseño
- Revisa la skill de diseño en `skills/design/` (si existe en el repositorio) y sigue estrictamente sus reglas de arquitectura, estilo, secciones, tipografía y calidad.
- Crea el proyecto dentro de `sites/<slug>/`.
- Usa todos los datos reales de `answers` (nombre del negocio, servicios, colores, contacto, WhatsApp, redes, etc.).
- Compila el proyecto (`npm run build`) y verifica que exista `index.html` en la carpeta de salida (`dist/`).

### Paso 4: Crear subdominio y publicar en Hostinger
- **En la nube / REST API (por defecto en este repo):**
  1. Si el subdominio aún no existe en `node scripts/hostinger.js list`, créalo y espera a que el setup termine en `completed`:
     ```bash
     node scripts/hostinger.js create <slug>.naibaf.fun
     ```
  2. Despliega la carpeta compilada (`dist/`):
     ```bash
     node scripts/hostinger.js deploy-static <slug>.naibaf.fun sites/<slug>/dist
     ```
- **En PC local con MCP de Hostinger (`hostinger-hosting`):**
  Usa `hosting_websites_create` (`order_id: 1007116439`, `domain: "<slug>.naibaf.fun"`), haz polling a `hosting_websites_list-setups` hasta `completed`, y publica con `hosting_deploy`.

### Paso 5: Verificación final obligatoria
```bash
node scripts/hostinger.js verify <slug>.naibaf.fun
```
Confirma:
1. `https://<slug>.naibaf.fun` responde **HTTP 200**.
2. Certificado SSL válido (sin errores).
3. Ningún otro sitio de la cuenta fue afectado.

### Paso 6: Actualizar estado en Neon
Solo después de verificar que el sitio está en vivo con HTTP 200:
```bash
node scripts/neon.js done <UUID> https://<slug>.naibaf.fun
```
*(Si la columna `prototipo_url` existe en la tabla, también guardará la URL; de lo contrario, actualizará `prototipo_estado = 'Ya se hizo'`.)*

### Paso 7: Reporte final al usuario
Entrega por cada sitio procesado:
- Empresa y UUID de la encuesta
- URL final en vivo (`https://<slug>.naibaf.fun`)
- Tipo de despliegue (`Static` / `Node.js`)
- Confirmación de actualización en Neon (`Ya se hizo`) y de que ningún sitio existente fue afectado.
