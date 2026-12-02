# Protocolo de Despliegue Automatizado a Producción con Hostinger MCP + WPvivid

> [!IMPORTANT]
> **ESTÁNDAR DE DESPLIEGUE CONTINUO NAIBAF STUDIOS:** Una vez empaquetado el sitio web con `build_wpvivid_package.py`, cualquier agente o modelo debe seguir este flujo determinístico para aprovisionar el subdominio en Hostinger, instalar WordPress, restaurar el paquete con WPvivid y certificar cero errores mediante QA.

---

## 1. Arquitectura del Flujo Automatizado

```mermaid
flowchart TD
    A["Paquete Listo en PAQUETES-DESPLIEGUE-PRODUCCION"] --> B["1. Conexión a Hostinger MCP"]
    B --> C["2. Creación de Subdominio en naibaf.fun"]
    C --> D["3. Verificación de Zona DNS"]
    D --> E["4. Instalación de WordPress Limpio"]
    E --> F["5. Despliegue de WPvivid & Restauración con Playwright"]
    F --> G["6. Protocolo Post-Restauración (Permalinks + Caché)"]
    G --> H["7. Auditoría QA Multiscreen (Anti-Hello World, HTTP 200)"]
    H --> I["8. Entrega Única del Enlace Final"]
```

---

## 2. Paso a Paso Detallado para el Agente

### Paso 1: Conexión y Validación de MCP
El agente utiliza las herramientas nativas de Hostinger MCP:
- `hostinger-hosting`: Creación de dominios y subdominios (`hosting_websites_add-domain`).
- `hostinger-dns`: Verificación de registros DNS de la zona `naibaf.fun` (`dns_records_list`).
- `hostinger-wordpress`: Aprovisionamiento de WordPress (`wordpress_installations_install`).

### Paso 2: Creación del Subdominio
- Nombre de subdominio: `[nombre-de-la-empresa].naibaf.fun`.
- Llamada MCP: `hosting_websites_add-domain` con:
  - `domain`: `naibaf.fun`
  - `type`: `subdomain`
  - `name`: `[nombre-de-la-empresa]`

### Paso 3: Aprovisionamiento de WordPress
- Instalación limpia en el subdominio creado con SuperAdmin determinístico:
  - `login`: `naibaf_superadmin`
  - `email`: `fabbiandev@gmail.com`
  - `language`: `es_ES`
- Se monitorea con `wordpress_installations_list` hasta que `is_valid: true`.

### Paso 4: Carga y Restauración Automática con Playwright
Se ejecuta el script oficial:
```powershell
python "skills/web-corporativa-conversion-wp/scripts/auto_deploy_hostinger.py" \
  --package-dir "PAQUETES-DESPLIEGUE-PRODUCCION/<cliente>" \
  --url "https://<subdominio>.naibaf.fun" \
  --user "naibaf_superadmin" \
  --password "<SuperAdminPass>"
```
El script realiza sin intervención manual:
1. Login en el panel `/wp-login.php`.
2. Instalación y activación del plugin `1-PLUGIN-wpvivid-backuprestore.zip`.
3. Subida del paquete maestro `.zip` a WPvivid.
4. Restauración completa de base de datos, temas, plugins y subidas.
5. Reescritura de URLs de `http://localhost:...` a `https://<subdominio>.naibaf.fun`.
6. Guardado automático de Enlaces Permanentes.

### Paso 5: Auditoría y Verificación QA (Multi-Viewport)
El script audita:
- Código de respuesta HTTP 200.
- Ausencia de texto o posts "Hello World" (Blindaje Anti-Hello World).
- Botón de copiar teléfono funcional (`.brand-copy-btn`).
- Vistas responsive: Desktop (1440x900), Tablet (820x1024), Móvil (390x844).
- Cero errores críticos de consola JS o PHP 500.

---

## 3. Reglas de Notificación y Monitoreo Cada 5 Minutos

Durante la ejecución del despliegue, el agente debe emitir reportes con la siguiente estructura:
1. **Qué tarea está realizando exactamente.**
2. **Tabla de checks de tareas completadas.**
3. **Tiempo transcurrido y tiempo estimado para finalizar.**
4. **Al concluir:** Entrega única y limpia del enlace de producción del subdominio.
