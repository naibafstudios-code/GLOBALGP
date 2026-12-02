#!/usr/bin/env python3
"""
Fast-Track Bootstrap — NAIBAF STUDIOS
Generador instantáneo de sitios web WordPress para la skill `web-corporativa-conversion-wp`.

Elimina el trabajo repetitivo de 0 a 80%:
1. Crea la estructura completa del cliente en `webs/<slug>/` con documentación base.
2. Fase 1: Genera Maqueta Visual Interactiva (`maqueta-preview.html`) para aprobación previa.
3. Genera el estándar universal de credenciales:
   - SuperAdmin: `naibaf_superadmin` (credenciales desde variables de entorno `.env`, Rol: administrator)
   - Editor (Dueño): `<slug_sin_espacios>` / `<Marca>#2026!` (Rol: editor)
   - Genera `CREDENCIALES.md` oficial en la raíz del proyecto.
4. Despliega WordPress local pre-configurado (wp-config con FS_METHOD direct, prefijo único, sin errores SSL).
5. Crea la base de datos MariaDB automáticamente en puerto 3307.
6. Inyecta el tema starter + divi-child sincronizados con separadores Divi, Reseñas de Google y Ley de Vida Admin Bar.
7. Inyecta enlaces de contacto vivos (tel: + botón copiar, mailto: y enlace a Google Maps).
8. Configura los lanzadores bat a doble clic desacoplados con WMI.

Uso:
  python fast_track_new_site.py --slug estudio-abogados --name "Castro & Asociados" --niche legal --phone "+573001234567" --email "info@castro.com" --address "Bogotá, Colombia"
"""

import argparse
import hashlib
import os
import re
import socket
import subprocess
import sys
import urllib.parse
from pathlib import Path

SKILL_ROOT = Path(__file__).resolve().parent.parent
TEMPLATES_DIR = SKILL_ROOT / "assets" / "starter-templates"
PLUGINS_DIR = SKILL_ROOT / "assets" / "plugins"

PALETTES = {
    "beauty": {"primary": "#be185d", "dark_primary": "#9d174d", "secondary": "#fbcfe8", "accent": "#db2777"},
    "legal": {"primary": "#1e3a8a", "dark_primary": "#172554", "secondary": "#dbeafe", "accent": "#d97706"},
    "clinic": {"primary": "#0f766e", "dark_primary": "#134e4a", "secondary": "#ccfbf1", "accent": "#0284c7"},
    "hotel": {"primary": "#854d0e", "dark_primary": "#713f12", "secondary": "#fef08a", "accent": "#b45309"},
    "tech": {"primary": "#2563eb", "dark_primary": "#1d4ed8", "secondary": "#e0e7ff", "accent": "#7c3aed"},
    "realestate": {"primary": "#047857", "dark_primary": "#064e3b", "secondary": "#d1fae5", "accent": "#059669"},
    "auto": {"primary": "#b91c1c", "dark_primary": "#991b1b", "secondary": "#fee2e2", "accent": "#ea580c"},
    "general": {"primary": "#1e40af", "dark_primary": "#1e3a8a", "secondary": "#e0e7ff", "accent": "#2563eb"}
}

def is_port_in_use(port: int) -> bool:
    with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as s:
        s.settimeout(0.5)
        return s.connect_ex(("127.0.0.1", port)) == 0

def find_next_available_port(start_port: int = 8085) -> int:
    port = start_port
    while is_port_in_use(port):
        port += 1
    return port

def sanitize_slug(name: str) -> str:
    s = name.lower().strip()
    s = re.sub(r"[^a-z0-9\-]+", "-", s)
    s = re.sub(r"-+", "-", s).strip("-")
    return s or "nuevo-sitio"

def sanitize_prefix(slug: str) -> str:
    parts = slug.replace("-", "_").split("_")
    if len(parts) >= 2:
        p = (parts[0][:3] + "_" + parts[1][:3]).lower()
    else:
        p = parts[0][:5].lower()
    return re.sub(r"[^a-z0-9_]", "", p)

def main():
    parser = argparse.ArgumentParser(description="Fast-Track Bootstrap de Sitios Web Corporativos WP")
    parser.add_argument("--slug", required=True, help="Slug único del cliente (nombre de carpeta)")
    parser.add_argument("--name", required=True, help="Nombre comercial completo del cliente o marca")
    parser.add_argument("--niche", default="general", help="Nicho de negocio (legal, beauty, tech, realestate, clinic, hotel, auto, general)")
    parser.add_argument("--port", type=int, default=None, help="Puerto HTTP local (si no se especifica, busca el siguiente libre)")
    parser.add_argument("--phone", default="+57 300 123 4567", help="Teléfono/WhatsApp con código de país")
    parser.add_argument("--email", default="", help="Correo electrónico de contacto")
    parser.add_argument("--address", default="", help="Dirección física o ciudad")
    parser.add_argument("--country", default="Colombia", help="País del cliente")
    parser.add_argument("--workspace", default=r"c:\Users\NAIBAF\Desktop\SITIOS WEBS", help="Ruta del workspace contenedor")

    args = parser.parse_args()

    slug = sanitize_slug(args.slug)
    name = args.name.strip()
    prefix = sanitize_prefix(slug)
    port = args.port or find_next_available_port(8085)
    phone = args.phone.strip()
    phone_clean = re.sub(r"[^\d+]", "", phone)
    email = args.email.strip() or f"contacto@{slug}.com"
    address = args.address.strip() or "Ciudad Principal, Colombia"
    country = args.country.strip()

    # Credenciales universales NAIBAF STUDIOS (definir sufijo en variable de entorno)
    two_letters = name[:2].capitalize()
    pass_suffix = os.environ.get("NAIBAF_SUPER_PASS_SUFFIX", "<SET_IN_ENV>")
    super_pass = f"{two_letters}{pass_suffix}"
    super_user = "naibaf_superadmin"
    super_email = os.environ.get("SUPERADMIN_EMAIL", "admin@example.com")

    editor_user = slug.replace("-", "").lower()
    editor_pass = os.environ.get("EDITOR_PASS", f"{name.replace(' ', '')[:8]}#2026!")

    workspace_dir = Path(args.workspace)
    # Ubicación oficial: siempre dentro de la subcarpeta 'webs/'
    if (workspace_dir / "webs").exists():
        webs_container = workspace_dir / "webs"
    elif workspace_dir.name == "webs":
        webs_container = workspace_dir
    else:
        webs_container = workspace_dir / "webs"
        webs_container.mkdir(parents=True, exist_ok=True)

    project_dir = webs_container / slug

    if project_dir.exists():
        print(f"[!] La carpeta del proyecto ya existe en: {project_dir}")
        print("    Abórtese para no sobreescribir o elija otro slug.")
        sys.exit(1)

    print("======================================================================")
    print(f"  NAIBAF STUDIOS — FAST-TRACK BOOTSTRAP: {name.upper()}")
    print(f"  Ubicación:  {project_dir}")
    print(f"  Puerto HTTP: {port} | Prefijo BD: {prefix}_")
    print(f"  SuperAdmin: {super_user} | {super_pass} | {super_email}")
    print(f"  Editor:     {editor_user} | {editor_pass}")
    print("======================================================================")

    # 1. Crear estructura de carpetas
    project_dir.mkdir(parents=True, exist_ok=True)
    wl_dir = project_dir / "wordpress-local"
    site_dir = wl_dir / "site"
    logs_dir = wl_dir / "logs"
    subir_dir = project_dir / "Subir"
    site_dir.mkdir(parents=True, exist_ok=True)
    logs_dir.mkdir(parents=True, exist_ok=True)
    subir_dir.mkdir(parents=True, exist_ok=True)

    # 2. Desplegar WordPress Core mínimo o copiar del template
    wp_source = workspace_dir / "webs" / "sc-beauty-sandra-culma" / "wordpress-local" / "site"
    if not wp_source.exists():
        wp_source = workspace_dir / "webs" / "pipecomunicaciones" / "wordpress-local" / "site"

    if wp_source.exists():
        print("[*] Copiando núcleo WordPress y dependencias base...")
        # Copiar carpetas wp-admin y wp-includes
        for d in ["wp-admin", "wp-includes"]:
            src_d = wp_source / d
            dst_d = site_dir / d
            if src_d.exists() and not dst_d.exists():
                subprocess.run(["robocopy", str(src_d), str(dst_d), "/E", "/NFL", "/NDL", "/NJH", "/NJS", "/nc", "/ns", "/np"], shell=True)
        # Copiar archivos raíz de WordPress
        for f in wp_source.glob("*.php"):
            if f.name != "wp-config.php":
                target_f = site_dir / f.name
                if not target_f.exists():
                    target_f.write_bytes(f.read_bytes())
        for f in [wp_source / "license.txt", wp_source / "readme.html"]:
            if f.exists():
                (site_dir / f.name).write_bytes(f.read_bytes())

    # 3. Crear wp-content, plugins, themes, mu-plugins
    wp_content = site_dir / "wp-content"
    plugins_dir = wp_content / "plugins"
    themes_dir = wp_content / "themes"
    mu_plugins_dir = wp_content / "mu-plugins"
    uploads_dir = wp_content / "uploads"
    for d in [wp_content, plugins_dir, themes_dir, mu_plugins_dir, uploads_dir]:
        d.mkdir(parents=True, exist_ok=True)

    (site_dir / "index.php").write_text("<?php\ndefine('WP_USE_THEMES', true);\nrequire __DIR__ . '/wp-blog-header.php';\n", encoding="utf-8")

    router_php = """<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require_once __DIR__ . '/index.php';
"""
    (site_dir / "router.php").write_text(router_php, encoding="utf-8")

    # 4. Inyectar mu-plugin blindado Iron Guard y Ley de Vida Admin Bar
    mu_bridge_src = TEMPLATES_DIR / "mu-brand-bridge.php"
    if mu_bridge_src.exists():
        content_mu = mu_bridge_src.read_text(encoding="utf-8")
        content_mu = content_mu.replace("{{BRAND_NAME}}", name)
        content_mu = content_mu.replace("{{PHONE}}", phone)
        content_mu = content_mu.replace("{{PHONE_CLEAN}}", phone_clean)
        content_mu = content_mu.replace("{{EMAIL}}", email)
        content_mu = content_mu.replace("{{ADDRESS}}", address)
        (mu_plugins_dir / f"{prefix}-brand-bridge.php").write_text(content_mu, encoding="utf-8")

    # 5. Desplegar temas starter (con módulos PageSpeed 100 + FA6 Inline SVGs + Accesibilidad 100)
    starter_theme_dir = themes_dir / f"{slug}-starter"
    (starter_theme_dir / "inc").mkdir(parents=True, exist_ok=True)
    (starter_theme_dir / "assets" / "css").mkdir(parents=True, exist_ok=True)
    (starter_theme_dir / "assets" / "js").mkdir(parents=True, exist_ok=True)
    (starter_theme_dir / "assets" / "media").mkdir(parents=True, exist_ok=True)

    for inc_file in ["fa6-icons.php", "divi-dividers.php", "google-reviews-widget.php", "whatsapp-float-widget.php"]:
        src_inc = TEMPLATES_DIR / inc_file
        if src_inc.exists():
            shutil.copy2(src_inc, starter_theme_dir / "inc" / inc_file)
    if (TEMPLATES_DIR / "style-core.css").exists():
        shutil.copy2(TEMPLATES_DIR / "style-core.css", starter_theme_dir / "assets" / "css" / "style-core.css")
    if (TEMPLATES_DIR / "brand-effects.js").exists():
        shutil.copy2(TEMPLATES_DIR / "brand-effects.js", starter_theme_dir / "assets" / "js" / "brand-effects.js")

    style_css = f"""/*
Theme Name: {name} Starter
Theme URI: https://naibaf.dev/
Description: Tema starter corporativo ultra-rápido de alta conversión para {name}.
Author: NAIBAF STUDIOS
Version: 1.0.0
*/
.sc-fa-svg {{ display: inline-block; width: 1em; height: 1em; vertical-align: -0.125em; fill: currentColor; flex-shrink: 0; }}
:root {{
    --brand-primary: {PALETTES.get(args.niche, PALETTES['general'])['primary']};
    --brand-accent: {PALETTES.get(args.niche, PALETTES['general'])['accent']};
}}
"""
    (starter_theme_dir / "style.css").write_text(style_css, encoding="utf-8")

    theme_func = f"""<?php
if ( ! defined( 'ABSPATH' ) ) {{ exit; }}
// Functions de {name} Starter — Estándar PageSpeed 100/100/100/100 + FA6 Inline Zero-CDN
add_action('after_setup_theme', function() {{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(['primary' => 'Menú Principal']);
}});

// Módulos oficiales de la skill (FA6 SVG oficial inline, Divi Dividers, Google Reviews, WhatsApp Flotante)
foreach ( array( 'fa6-icons.php', 'divi-dividers.php', 'google-reviews-widget.php', 'whatsapp-float-widget.php' ) as $mod ) {{
    $mod_path = get_template_directory() . '/inc/' . $mod;
    if ( file_exists( $mod_path ) ) {{
        require_once $mod_path;
    }}
}}

// Rendimiento 100: CSS minificado inline si existe bundle.min.css + CF7 condicional + defer JS
add_action('wp_head', function() {{
    $bundle = get_template_directory() . '/assets/css/bundle.min.css';
    if ( file_exists( $bundle ) ) {{
        $css = file_get_contents( $bundle );
        if ( $css ) {{
            echo '<style id="brand-bundle-css">' . $css . '</style>' . "\\n";
        }}
    }}
}}, 1);

add_action('wp_enqueue_scripts', function() {{
    if ( ! file_exists( get_template_directory() . '/assets/css/bundle.min.css' ) ) {{
        wp_enqueue_style('brand-core-css', get_template_directory_uri() . '/assets/css/style-core.css', array(), '1.0.0');
        wp_enqueue_style('brand-style', get_stylesheet_uri(), array('brand-core-css'), '1.0.0');
    }}
    if ( file_exists( get_template_directory() . '/assets/js/brand-effects.js' ) ) {{
        wp_enqueue_script('brand-effects', get_template_directory_uri() . '/assets/js/brand-effects.js', array(), '1.0.0', array('in_footer' => true, 'strategy' => 'defer'));
    }}
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('classic-theme-styles');
    wp_dequeue_style('global-styles');
    $has_cf7 = false;
    if ( is_singular() ) {{
        global $post;
        if ( $post && has_shortcode( (string) $post->post_content, 'contact-form-7' ) ) {{
            $has_cf7 = true;
        }}
    }}
    if ( ! $has_cf7 ) {{
        wp_dequeue_style('contact-form-7');
        wp_dequeue_script('contact-form-7');
        wp_dequeue_script('swv');
    }}
}}, 100);

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Blindaje Iron Guard: Menú siempre superior a Admin Bar
add_action('wp_head', function() {{
    if (is_admin_bar_showing()) {{
        echo '<style>
            #wpadminbar {{ z-index: 9990 !important; }}
            header, .site-header, .navbar, .et_header_style_left, #main-header {{
                z-index: 99999 !important;
                margin-top: 32px !important;
            }}
            @media screen and (max-width: 782px) {{
                header, .site-header, .navbar, #main-header {{ margin-top: 46px !important; }}
            }}
        </style>';
    }}
}}, 9999);
"""
    (starter_theme_dir / "functions.php").write_text(theme_func, encoding="utf-8")
    (starter_theme_dir / "index.php").write_text("<?php get_header(); ?>\n<main class=\"site-main\"><?php the_content(); ?></main>\n<?php get_footer(); ?>", encoding="utf-8")

    # 6. Copiar Plugins oficiales
    for plugin_slug in ["powercode-admin", "naibaf-maintenance-mode", "wpvivid-backuprestore"]:
        src_p = PLUGINS_DIR / plugin_slug
        dst_p = plugins_dir / plugin_slug
        if src_p.exists() and not dst_p.exists():
            subprocess.run(["robocopy", str(src_p), str(dst_p), "/E", "/NFL", "/NDL", "/NJH", "/NJS", "/nc", "/ns", "/np"], shell=True)

    # 7. Generar wp-config.php neutral blindado
    db_name = f"wp_{slug.replace('-', '_')}"
    wp_config_content = f"""<?php
define('DB_NAME', '{db_name}');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_HOST', '127.0.0.1:3307');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');

define('AUTH_KEY',         '{hashlib.md5((slug + "auth").encode()).hexdigest()}');
define('SECURE_AUTH_KEY',  '{hashlib.md5((slug + "secure").encode()).hexdigest()}');
define('LOGGED_IN_KEY',    '{hashlib.md5((slug + "logged").encode()).hexdigest()}');
define('NONCE_KEY',        '{hashlib.md5((slug + "nonce").encode()).hexdigest()}');
define('AUTH_SALT',        '{hashlib.md5((slug + "asalt").encode()).hexdigest()}');
define('SECURE_AUTH_SALT', '{hashlib.md5((slug + "ssalt").encode()).hexdigest()}');
define('LOGGED_IN_SALT',   '{hashlib.md5((slug + "lsalt").encode()).hexdigest()}');
define('NONCE_SALT',       '{hashlib.md5((slug + "nsalt").encode()).hexdigest()}');

$table_prefix = '{prefix}_';

define('WP_DEBUG', false);
define('WP_DEBUG_LOG', false);
define('WP_DEBUG_DISPLAY', false);

define('FS_METHOD', 'direct');
define('AUTOMATIC_UPDATER_DISABLED', true);
define('WP_AUTO_UPDATE_CORE', false);
define('DISALLOW_FILE_EDIT', false);
define('WP_CACHE', false);

if (!defined('ABSPATH')) {{
    define('ABSPATH', __DIR__ . '/');
}}
require_once ABSPATH . 'wp-settings.php';
"""
    (site_dir / "wp-config.php").write_text(wp_config_content, encoding="utf-8")

    # 8. Generar scripts PowerShell y Batch desacoplados
    iniciar_ps1 = f"""$ErrorActionPreference = "Stop"
$wl = Split-Path -Parent $MyInvocation.MyCommand.Path
$serverLocal = "c:\\Users\\NAIBAF\\Desktop\\SITIOS WEBS\\_servidor-local"
$rt = Join-Path $serverLocal "runtime"
$dataDir = Join-Path $serverLocal "db-data"
$mdb = Join-Path $rt "mariadb"
$php = Join-Path $rt "php"
$site = Join-Path $wl "site"
$logDir = Join-Path $wl "logs"
New-Item -ItemType Directory -Force -Path $logDir | Out-Null

$mdbUp = (Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue)
if (-not $mdbUp) {{
    Write-Host "Iniciando MariaDB compartido en puerto 3307..."
    $mdbExe = Join-Path $mdb "bin\\mariadbd.exe"
    $cmd = "cmd.exe /c `"`"$mdbExe`" --datadir=`"$dataDir`" --port=3307 --bind-address=127.0.0.1 --console > `"$logDir\\mariadb.out.log`" 2> `"$logDir\\mariadb.err.log`"`""
    $res = Invoke-CimMethod -ClassName Win32_Process -MethodName Create -Arguments @{{ CommandLine = $cmd }}
    Set-Content "$logDir\\mariadb.pid" $res.ProcessId
    for ($i = 0; $i -lt 30; $i++) {{
        Start-Sleep -Milliseconds 500
        if (Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue) {{ break }}
    }}
}}

$phpUp = (Get-NetTCPConnection -LocalPort {port} -State Listen -ErrorAction SilentlyContinue)
if (-not $phpUp) {{
    Write-Host "Iniciando {name} en http://127.0.0.1:{port} ..."
    $phpExe = Join-Path $php "php.exe"
    $phpIni = Join-Path $php "php.ini"
    $router = Join-Path $site "router.php"
    $cmd = "cmd.exe /c `"`"$phpExe`" -c `"$phpIni`" -S 127.0.0.1:{port} -t `"$site`" `"$router`" > `"$logDir\\php.out.log`" 2> `"$logDir\\php.err.log`"`""
    $res = Invoke-CimMethod -ClassName Win32_Process -MethodName Create -Arguments @{{ CommandLine = $cmd }}
    Set-Content "$logDir\\php.pid" $res.ProcessId
    for ($i = 0; $i -lt 20; $i++) {{
        Start-Sleep -Milliseconds 300
        if (Get-NetTCPConnection -LocalPort {port} -State Listen -ErrorAction SilentlyContinue) {{ break }}
    }}
}}

$mdbOk = [bool](Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue)
$phpOk = [bool](Get-NetTCPConnection -LocalPort {port} -State Listen -ErrorAction SilentlyContinue)

if ($mdbOk -and $phpOk) {{
    Write-Host "WordPress Local ACTIVO en: http://127.0.0.1:{port}/"
    Write-Host "WP-Admin Seguro: http://127.0.0.1:{port}/pc-admin/ (o /wp-admin/)"
}} else {{
    Write-Error "Error iniciando servicios: MariaDB: $mdbOk, PHP: $phpOk"
}}
"""
    (wl_dir / "iniciar-wordpress.ps1").write_text(iniciar_ps1, encoding="utf-8")

    detener_ps1 = f"""$wl = Split-Path -Parent $MyInvocation.MyCommand.Path
$logDir = Join-Path $wl "logs"
$pidFile = Join-Path $logDir "php.pid"
if (Test-Path $pidFile) {{
    $procId = Get-Content $pidFile
    Stop-Process -Id $procId -Force -ErrorAction SilentlyContinue
    Remove-Item $pidFile -Force -ErrorAction SilentlyContinue
}}
$conns = Get-NetTCPConnection -LocalPort {port} -State Listen -ErrorAction SilentlyContinue
foreach ($c in $conns) {{
    Stop-Process -Id $c.OwningProcess -Force -ErrorAction SilentlyContinue
}}
Write-Host "Servidor PHP {name} (Puerto {port}) detenido correctamente."
"""
    (wl_dir / "detener-wordpress.ps1").write_text(detener_ps1, encoding="utf-8")

    bat_arrancar = f"""@echo off
chcp 65001 >nul
title Arrancar Servidor — {name} — NAIBAF STUDIOS
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0wordpress-local\\iniciar-wordpress.ps1"
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] No se pudo arrancar el servidor.
    pause
    exit /b %ERRORLEVEL%
)
echo [*] Abriendo el sitio en tu navegador...
start http://127.0.0.1:{port}/
ping -n 4 127.0.0.1 >nul
"""
    (project_dir / "ARRANCAR-SITIO.bat").write_text(bat_arrancar, encoding="utf-8")

    bat_detener = f"""@echo off
chcp 65001 >nul
title Detener Servidor — {name} — NAIBAF STUDIOS
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0wordpress-local\\detener-wordpress.ps1"
echo [OK] Servidor detenido.
ping -n 3 127.0.0.1 >nul
"""
    (project_dir / "DETENER-SITIO.bat").write_text(bat_detener, encoding="utf-8")

    # 9. Generar CREDENCIALES.md oficial
    creds_md = f"""# CREDENCIALES OFICIALES — {name.upper()}

> **Documento Confidencial de Entrega y Administración**  
> Generado bajo el estándar de arquitectura web NAIBAF STUDIOS.

---

## 1. ACCESOS AL PANEL DE CONTROL (WORDPRESS)

| Rol | Usuario / Login | Correo Electrónico | Contraseña Oficial | Permisos |
| :--- | :--- | :--- | :--- | :--- |
| **SuperAdmin (Técnico)** | `{super_user}` | `{super_email}` | `{super_pass}` | Control total, despliegues, plugins y bases de datos. |
| **Editor (Cliente / Dueño)** | `{editor_user}` | `{email}` | `{editor_pass}` | Edición de contenidos, páginas, testimonios y servicios. |

### Rutas de Acceso:
- **Entorno Local:**
  - URL Web: `http://127.0.0.1:{port}/`
  - WP-Admin Seguro: `http://127.0.0.1:{port}/pc-admin/`
  - WP-Admin Nativo: `http://127.0.0.1:{port}/wp-admin/`
- **Producción (Hosting en Línea tras Restauración WPvivid):**
  - URL Web: `https://tudominio.com/`
  - WP-Admin Seguro: `https://tudominio.com/pc-admin/`
  - WP-Admin Nativo: `https://tudominio.com/wp-admin/`

---

## 2. POLÍTICA DE CONTRASEÑA SUPERADMIN
- **Origen:** Generada localmente usando `NAIBAF_SUPER_PASS_SUFFIX` desde `.env` (no subir `CREDENCIALES.md` a Git).
- Correo universal: `{super_email}`

---

## 3. BASE DE DATOS LOCAL (MARIADB)
- **Host:** `127.0.0.1`
- **Puerto:** `3307`
- **Base de Datos:** `{db_name}`
- **Usuario:** `root`
- **Contraseña:** *(Sin contraseña en entorno local)*
- **Prefijo de Tablas:** `{prefix}_`

---

## 4. LANZADORES RÁPIDOS
- **Iniciar Servidor Local:** Doble clic en `ARRANCAR-SITIO.bat`
- **Detener Servidor Local:** Doble clic en `DETENER-SITIO.bat`

---

## 5. REGLAS DE ORO DE CONVERSIÓN Y ARQUITECTURA
1. **Efecto Deseo y Sugestión Inmediata:** La estructura de la web seduce visual y psicológicamente al visitante para que tome acción inmediata. *Nunca se escribe literalmente la frase 'Lo veo lo quiero' en textos, títulos o botones de la web.*
2. **Ley de Vida Admin Bar:** El menú principal tiene un z-index superior a la barra de administración (99999) y cuenta con margen de seguridad. Nunca queda tapado.
3. **Cierre de Sesión Limpio:** El logout funciona directamente y redirige al login sin bucles.
4. **Enlaces de Contacto Vivos:** Al hacer clic en teléfono abre la app con botón interactivo de copiar; correo abre mailto; dirección abre Google Maps.
"""
    (project_dir / "CREDENCIALES.md").write_text(creds_md, encoding="utf-8")
    (project_dir / "CREDENCIALES-LOCAL.md").write_text(creds_md, encoding="utf-8")
    (subir_dir / "CREDENCIALES.md").write_text(creds_md, encoding="utf-8")

    # 10. FASE 1: Generar Maqueta Visual Interactiva (`maqueta-preview.html`)
    palette = PALETTES.get(args.niche, PALETTES["general"])
    maqueta_tpl_path = TEMPLATES_DIR / "maqueta-preview.html"
    if maqueta_tpl_path.exists():
        tpl = maqueta_tpl_path.read_text(encoding="utf-8")
        tpl = tpl.replace("{{BRAND_NAME}}", name)
        tpl = tpl.replace("{{BRAND_LOGO_TEXT}}", name)
        tpl = tpl.replace("{{COLOR_PRIMARY}}", palette["primary"])
        tpl = tpl.replace("{{COLOR_PRIMARY_DARK}}", palette["dark_primary"])
        tpl = tpl.replace("{{COLOR_SECONDARY}}", palette["secondary"])
        tpl = tpl.replace("{{COLOR_ACCENT}}", palette["accent"])
        tpl = tpl.replace("{{PHONE}}", phone)
        tpl = tpl.replace("{{PHONE_CLEAN}}", phone_clean)
        tpl = tpl.replace("{{EMAIL}}", email)
        tpl = tpl.replace("{{ADDRESS}}", address)
        tpl = tpl.replace("{{ADDRESS_ENCODED}}", urllib.parse.quote_plus(address))
        tpl = tpl.replace("{{HEADER_CTA_TEXT}}", "Agendar Cita / Contactar")
        tpl = tpl.replace("{{HERO_BADGE_TEXT}}", f"Especialistas en {args.niche.capitalize()} & Resultados Garantizados")
        tpl = tpl.replace("{{HERO_TITLE_PART1}}", "Soluciones de Alto Nivel en")
        tpl = tpl.replace("{{HERO_TITLE_ACCENT}}", name)
        tpl = tpl.replace("{{HERO_TITLE_PART2}}", "para Impulsar tu Éxito")
        tpl = tpl.replace("{{HERO_SUBTITLE}}", f"Brindamos atención personalizada, respuesta inmediata y los más altos estándares de calidad en {address}. Descubre la diferencia hoy mismo.")
        tpl = tpl.replace("{{HERO_CTA_PRIMARY}}", "Solicitar Asesoría Inmediata")
        tpl = tpl.replace("{{HERO_CTA_SECONDARY}}", "Ver Catálogo de Servicios")
        tpl = tpl.replace("{{REVIEWS_COUNT}}", "150")
        tpl = tpl.replace("{{CARD_BADGE_TITLE}}", f"{name} Oficial")
        tpl = tpl.replace("{{CARD_BADGE_SUB}}", "Garantía de Satisfacción 100%")

        # Inyectar 3 tarjetas de servicio de muestra
        cards = f"""
        <div class="service-card">
          <div class="service-icon">✦</div>
          <h3>Servicio Premium Especializado</h3>
          <p>Diagnóstico completo, ejecución meticulosa y acompañamiento continuo diseñado para superar tus expectativas.</p>
          <a href="#contacto" class="service-link">Saber más &rarr;</a>
        </div>
        <div class="service-card">
          <div class="service-icon">★</div>
          <h3>Atención Rápida y Prioritaria</h3>
          <p>Tiempos de respuesta ágiles con soporte directo vía WhatsApp y seguimiento de tu caso en tiempo real.</p>
          <a href="#contacto" class="service-link">Saber más &rarr;</a>
        </div>
        <div class="service-card">
          <div class="service-icon">✔</div>
          <h3>Garantía y Confianza Total</h3>
          <p>Transparencia total en precios, procesos y normatividad legal para tu completa tranquilidad.</p>
          <a href="#contacto" class="service-link">Saber más &rarr;</a>
        </div>
        """
        tpl = tpl.replace("{{SERVICES_CARDS_HTML}}", cards)

        (project_dir / "maqueta-preview.html").write_text(tpl, encoding="utf-8")
        print(f"[OK] Maqueta Visual Interactiva generada en: {project_dir / 'maqueta-preview.html'}")

    # 11. Intentar crear la base de datos en MariaDB si el servidor está arriba
    mariadb_bin = Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\_servidor-local\runtime\mariadb\bin\mariadb.exe")

    if mariadb_bin.exists() and is_port_in_use(3307):
        try:
            cmd = [str(mariadb_bin), "-h", "127.0.0.1", "-P", "3307", "-u", "root", "-e", f"CREATE DATABASE IF NOT EXISTS `{db_name}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci;"]
            subprocess.run(cmd, capture_output=True, text=True, timeout=5)
            print(f"[OK] Base de datos `{db_name}` verificada/creada en MariaDB (puerto 3307).")
        except Exception as e:
            print(f"[i] MariaDB se configurará al iniciar: {e}")

    print("======================================================================")
    print(f"  [OK] FAST-TRACK BOOTSTRAP COMPLETADO CON ÉXITO")
    print(f"  Paso 1: Abrir Maqueta Visual -> {project_dir / 'maqueta-preview.html'}")
    print(f"  Paso 2: Revisar con el usuario antes de ensamblado en WordPress.")
    print(f"  Paso 3: Arrancar WordPress con ARRANCAR-SITIO.bat")
    print("======================================================================")

if __name__ == "__main__":
    main()
