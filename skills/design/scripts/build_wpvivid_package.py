#!/usr/bin/env python3
"""
WPvivid Production Package Builder (Optimized & Fast)
Genera paquetes de migración 100% compatibles con WPvivid Backup & Migration,
inmunizados con el Blindaje Anti-'Hello World' y optimizados para despliegue sin fallos en producción.
"""

import os
import sys
import re
import json
import time
import shutil
import zipfile
import subprocess

def get_dir_size(path):
    total = 0
    for root, dirs, files in os.walk(path):
        for f in files:
            fp = os.path.join(root, f)
            try:
                total += os.path.getsize(fp)
            except OSError:
                pass
    return total

def build_package(site_slug, site_dir, db_name, prefix, site_url, admin_user, admin_pass, local_urls=None):
    site_dir = os.path.abspath(site_dir)
    wp_site = os.path.join(site_dir, "wordpress-local", "site")
    if not os.path.exists(wp_site):
        wp_site = site_dir

    wp_content = os.path.join(wp_site, "wp-content")
    wp_config = os.path.join(wp_site, "wp-config.php")

    timestamp = time.strftime("%Y-%m-%d-%H-%M")
    backup_id = f"wpvivid-{os.urandom(6).hex()}"
    base_prefix = f"{site_slug}_{backup_id}_{timestamp}"

    # Directorios de salida
    subir_dir = os.path.join(site_dir, "Subir")
    os.makedirs(subir_dir, exist_ok=True)

    central_dir = os.path.join(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\PAQUETES-DESPLIEGUE-PRODUCCION", site_slug)
    os.makedirs(central_dir, exist_ok=True)

    temp_build_dir = os.path.join(site_dir, ".temp_wpvivid_build")
    if os.path.exists(temp_build_dir):
        shutil.rmtree(temp_build_dir, ignore_errors=True)
    os.makedirs(temp_build_dir, exist_ok=True)

    print(f"\n==================================================================", flush=True)
    print(f"[*] INICIANDO EMPAQUETADO WPVIVID: {site_slug.upper()}", flush=True)
    print(f"    Ruta WP: {wp_site}", flush=True)
    print(f"    BD: {db_name} (Prefijo: {prefix}) | URL: {site_url}", flush=True)
    print(f"==================================================================", flush=True)

    # 1. Purgar cachés locales y verificar WP_CACHE
    print("  [1/6] Purgando cachés y verificando configuración neutral...", flush=True)
    cache_dir = os.path.join(wp_content, "cache")
    if os.path.exists(cache_dir):
        shutil.rmtree(cache_dir, ignore_errors=True)
    wpo_cache = os.path.join(wp_content, "wpo-cache")
    if os.path.exists(wpo_cache):
        shutil.rmtree(wpo_cache, ignore_errors=True)

    if os.path.exists(wp_config):
        with open(wp_config, "r", encoding="utf-8", errors="ignore") as f:
            cfg = f.read()
        if "WP_CACHE" in cfg:
            cfg_clean = re.sub(r"define\s*\(\s*['\"]WP_CACHE['\"]\s*,\s*true\s*\);?", "define('WP_CACHE', false);", cfg, flags=re.IGNORECASE)
            with open(wp_config, "w", encoding="utf-8") as f:
                f.write(cfg_clean)

    # 2. Volcado de Base de Datos con encabezados oficiales WPvivid
    print("  [2/6] Extrayendo base de datos MariaDB con encabezados oficiales WPvivid...", flush=True)
    mariadb_dump = r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\_servidor-local\runtime\mariadb\bin\mariadb-dump.exe"
    db_sql_filename = f"{base_prefix}_backup_db.sql"
    db_sql_path = os.path.join(temp_build_dir, db_sql_filename)

    cmd = [
        mariadb_dump,
        "--host=127.0.0.1",
        "--port=3307",
        "-u", "root",
        "--default-character-set=utf8mb4",
        "--no-tablespaces",
        "--skip-lock-tables",
        db_name
    ]

    res = subprocess.run(cmd, capture_output=True, text=True, encoding="utf-8", errors="ignore")
    if res.returncode != 0:
        print(f"  [!] ERROR en mariadb-dump: {res.stderr}", flush=True)
        return False

    sql_content = res.stdout

    wpvivid_header = f"""/* # site_url: {site_url} */;
/* # home_url: {site_url} */;
/* # content_url: {site_url}/wp-content */;
/* # upload_url: {site_url}/wp-content/uploads */;
/* # table_prefix: {prefix} */;

"""
    final_sql = wpvivid_header + sql_content
    with open(db_sql_path, "w", encoding="utf-8") as f:
        f.write(final_sql)

    db_pkg_info = {
        "dump_db": 1,
        "home_url": site_url,
        "file_type": "databases",
        "root_flag": "custom",
        "file": f"{base_prefix}_backup_db.zip",
        "php_version": "8.3.36",
        "mysql_version": "11.4.13"
    }

    db_zip_path = os.path.join(temp_build_dir, f"{base_prefix}_backup_db.zip")
    with zipfile.ZipFile(db_zip_path, "w", zipfile.ZIP_DEFLATED, compresslevel=1) as z:
        z.writestr("wpvivid_package_info.json", json.dumps(db_pkg_info, indent=2))
        z.write(db_sql_path, db_sql_filename)

    # 3. Empaquetar Themes
    print("  [3/6] Empaquetando temas...", flush=True)
    themes_dir = os.path.join(wp_content, "themes")
    themes_info = {}
    themes_zip_path = os.path.join(temp_build_dir, f"{base_prefix}_backup_themes.zip")
    with zipfile.ZipFile(themes_zip_path, "w", zipfile.ZIP_DEFLATED, compresslevel=1) as z:
        for t in os.listdir(themes_dir):
            tp = os.path.join(themes_dir, t)
            if os.path.isdir(tp):
                themes_info[t] = {"slug": t, "size": get_dir_size(tp)}
                for root, _, files in os.walk(tp):
                    for file in files:
                        fp = os.path.join(root, file)
                        arc = os.path.relpath(fp, themes_dir)
                        z.write(fp, f"themes/{arc}")
        themes_pkg_info = {
            "file_type": "themes",
            "themes": themes_info,
            "root_flag": "wp-content",
            "file": f"{base_prefix}_backup_themes.zip",
            "php_version": "8.3.36",
            "mysql_version": "11.4.13"
        }
        z.writestr("wpvivid_package_info.json", json.dumps(themes_pkg_info, indent=2))

    # 4. Empaquetar Plugins (Excluyendo wpvivid-backuprestore para no sobreescribir el plugin en ejecución)
    print("  [4/6] Empaquetando plugins funcionales...", flush=True)
    plugins_dir = os.path.join(wp_content, "plugins")
    plugins_info = {}
    plugins_zip_path = os.path.join(temp_build_dir, f"{base_prefix}_backup_plugin.zip")
    with zipfile.ZipFile(plugins_zip_path, "w", zipfile.ZIP_DEFLATED, compresslevel=1) as z:
        for p in os.listdir(plugins_dir):
            if p == "wpvivid-backuprestore":
                continue # WPvivid se auto-excluye para evitar sobreescritura de su propio código
            pp = os.path.join(plugins_dir, p)
            if os.path.isdir(pp):
                plugins_info[p] = {"slug": p, "size": get_dir_size(pp)}
                for root, _, files in os.walk(pp):
                    for file in files:
                        fp = os.path.join(root, file)
                        arc = os.path.relpath(fp, plugins_dir)
                        z.write(fp, f"plugins/{arc}")
            elif os.path.isfile(pp) and pp.endswith(".php"):
                arc = os.path.basename(pp)
                z.write(pp, f"plugins/{arc}")
        plugins_pkg_info = {
            "file_type": "plugin",
            "plugin": plugins_info,
            "root_flag": "wp-content",
            "file": f"{base_prefix}_backup_plugin.zip",
            "php_version": "8.3.36",
            "mysql_version": "11.4.13"
        }
        z.writestr("wpvivid_package_info.json", json.dumps(plugins_pkg_info, indent=2))

    # 5. Empaquetar Uploads y Content
    print("  [5/6] Empaquetando uploads y wp-content (con mu-plugins blindado)...", flush=True)
    uploads_dir = os.path.join(wp_content, "uploads")
    uploads_zip_path = os.path.join(temp_build_dir, f"{base_prefix}_backup_uploads.zip")
    with zipfile.ZipFile(uploads_zip_path, "w", zipfile.ZIP_DEFLATED, compresslevel=1) as z:
        if os.path.exists(uploads_dir):
            for root, _, files in os.walk(uploads_dir):
                for file in files:
                    fp = os.path.join(root, file)
                    arc = os.path.relpath(fp, uploads_dir)
                    z.write(fp, f"uploads/{arc}")
        uploads_pkg_info = {
            "file_type": "upload",
            "root_flag": "wp-content",
            "file": f"{base_prefix}_backup_uploads.zip",
            "php_version": "8.3.36",
            "mysql_version": "11.4.13"
        }
        z.writestr("wpvivid_package_info.json", json.dumps(uploads_pkg_info, indent=2))

    content_zip_path = os.path.join(temp_build_dir, f"{base_prefix}_backup_content.zip")
    with zipfile.ZipFile(content_zip_path, "w", zipfile.ZIP_DEFLATED, compresslevel=1) as z:
        for item in ["mu-plugins", "languages", "index.php"]:
            ip = os.path.join(wp_content, item)
            if os.path.isdir(ip):
                for root, _, files in os.walk(ip):
                    for file in files:
                        fp = os.path.join(root, file)
                        arc = os.path.relpath(fp, wp_content)
                        z.write(fp, f"wp-content/{arc}")
            elif os.path.isfile(ip):
                z.write(ip, f"wp-content/{item}")
        content_pkg_info = {
            "file_type": "wp-content",
            "root_flag": "root",
            "file": f"{base_prefix}_backup_content.zip",
            "php_version": "8.3.36",
            "mysql_version": "11.4.13"
        }
        z.writestr("wpvivid_package_info.json", json.dumps(content_pkg_info, indent=2))

    # Core (wp-admin, wp-includes, etc.)
    core_zip_path = os.path.join(temp_build_dir, f"{base_prefix}_backup_core.zip")
    with zipfile.ZipFile(core_zip_path, "w", zipfile.ZIP_DEFLATED, compresslevel=1) as z:
        for item in ["wp-admin", "wp-includes"]:
            ip = os.path.join(wp_site, item)
            if os.path.isdir(ip):
                for root, _, files in os.walk(ip):
                    for file in files:
                        fp = os.path.join(root, file)
                        arc = os.path.relpath(fp, wp_site)
                        z.write(fp, arc)
        for root_file in ["index.php", "wp-login.php", "wp-settings.php", "wp-load.php", "wp-cron.php"]:
            rfp = os.path.join(wp_site, root_file)
            if os.path.isfile(rfp):
                z.write(rfp, root_file)
        core_pkg_info = {
            "include_path": ["wp-includes", "wp-admin"],
            "wp_core": 1,
            "home_url": site_url,
            "file_type": "wp-core",
            "root_flag": "root",
            "file": f"{base_prefix}_backup_core.zip",
            "php_version": "8.3.36",
            "mysql_version": "11.4.13"
        }
        z.writestr("wpvivid_package_info.json", json.dumps(core_pkg_info, indent=2))

    # 6. Ensamblar Master ZIP (_backup_all.zip) usando ZIP_STORED (rápido e instantáneo para zips ya comprimidos)
    print("  [6/6] Ensamblando archivo maestro WPvivid Backup All...", flush=True)
    master_zip_name = f"{base_prefix}_backup_all.zip"
    master_zip_path = os.path.join(subir_dir, master_zip_name)

    master_info = {
        "has_child": 1,
        "home_url": site_url,
        "root_flag": "custom",
        "file": master_zip_name,
        "php_version": "8.3.36",
        "mysql_version": "11.4.13",
        "child_file": {
            f"{base_prefix}_backup_core.zip": core_pkg_info,
            f"{base_prefix}_backup_plugin.zip": plugins_pkg_info,
            f"{base_prefix}_backup_themes.zip": themes_pkg_info,
            f"{base_prefix}_backup_uploads.zip": uploads_pkg_info,
            f"{base_prefix}_backup_content.zip": content_pkg_info,
            f"{base_prefix}_backup_db.zip": db_pkg_info
        }
    }

    with zipfile.ZipFile(master_zip_path, "w", zipfile.ZIP_STORED) as z:
        z.writestr("wpvivid_package_info.json", json.dumps(master_info, indent=2))
        z.write(core_zip_path, f"{base_prefix}_backup_core.zip")
        z.write(plugins_zip_path, f"{base_prefix}_backup_plugin.zip")
        z.write(themes_zip_path, f"{base_prefix}_backup_themes.zip")
        z.write(uploads_zip_path, f"{base_prefix}_backup_uploads.zip")
        z.write(content_zip_path, f"{base_prefix}_backup_content.zip")
        z.write(db_zip_path, f"{base_prefix}_backup_db.zip")

    # Copiar también a la carpeta centralizada
    central_zip_path = os.path.join(central_dir, master_zip_name)
    shutil.copy2(master_zip_path, central_zip_path)

    # Copiar instalador del plugin oficial WPvivid
    src_plugin_zip = r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\sc-beauty-sandra-culma\Subir\1-PLUGIN-wpvivid-backuprestore.zip"
    if os.path.exists(src_plugin_zip):
        dst_subir = os.path.join(subir_dir, "1-PLUGIN-wpvivid-backuprestore.zip")
        if os.path.abspath(src_plugin_zip).lower() != os.path.abspath(dst_subir).lower():
            shutil.copy2(src_plugin_zip, dst_subir)
        dst_central = os.path.join(central_dir, "1-PLUGIN-wpvivid-backuprestore.zip")
        if os.path.abspath(src_plugin_zip).lower() != os.path.abspath(dst_central).lower():
            shutil.copy2(src_plugin_zip, dst_central)

    # Generar hoja de instrucciones
    instr_content = f"""================================================================================
   NAIBAF STUDIOS — PAQUETE DE DESPLIEGUE WPVIVID: {site_slug.upper()}
================================================================================

Este paquete contiene la nueva versión 100% blindada de la web:
- Sin fallos de "Hello World" (Blindaje Iron Guard en mu-plugins y tema).
- Barra de administración con z-index seguro (sin sobreponerse al menú).
- Botón interactivo de copiar teléfono con retroalimentación visual.
- Redirección de logout reparada.
- Base de datos limpia sin transients ni configuraciones de caché rotas.

================================================================================
ARCHIVOS GENERADOS EN ESTA CARPETA:
================================================================================
1. "1-PLUGIN-wpvivid-backuprestore.zip"
   -> Plugin para subir a tu WordPress en blanco en el hosting.

2. "{master_zip_name}" ({round(os.path.getsize(master_zip_path)/(1024*1024), 1)} MB)
   -> Copia de seguridad completa lista para restaurar con 1 clic.

================================================================================
PASO A PASO DE DESPLIEGUE EN PRODUCCIÓN (2 MINUTOS):
================================================================================

PASO 1: INSTALAR EL PLUGIN
  1. Entra al panel de administración de tu WordPress en blanco en el hosting.
  2. Ve a: Plugins > Añadir nuevo plugin > Subir plugin.
  3. Selecciona "1-PLUGIN-wpvivid-backuprestore.zip" y haz clic en Instalar y Activar.

PASO 2: SUBIR LA COPIA DE SEGURIDAD
  1. En el menú izquierdo de WordPress, haz clic en "WPvivid Backup".
  2. Ve a la pestaña "Upload" (Subir).
  3. Arrastra y suelta el archivo:
     "{master_zip_name}"
  4. Haz clic en "Upload" y espera a que llegue al 100%.

PASO 3: RESTAURAR EL SITIO
  1. Baja en la misma pantalla hasta la lista de "Backups".
  2. Haz clic en el botón azul "Restore" (Restaurar) en la copia de hoy.
  3. Confirma la restauración. WPvivid reescribirá la base de datos y adaptará
     automáticamente tu nuevo dominio sin romper ningún enlace ni imagen.

PASO 4: ACCESO FINAL Y ENLACES PERMANENTES
  1. Inicia sesión con tus credenciales:
     - Usuario: {admin_user}
     - Contraseña: {admin_pass}
  2. Ve a Ajustes > Enlaces permanentes y haz clic en "Guardar cambios".

PASO 5: PURGAR CACHÉ DEL HOSTING (CLAVE PARA NO VER "HELLO WORLD")
  1. En la barra superior o en el panel de tu hosting (Hostinger / cPanel),
     haz clic en "Purge All" (Purgar toda la caché) de LiteSpeed / Hostinger Cache.
  2. Si tu hosting tiene Redis Object Cache activado, pulsa "Flush Object Cache".

¡Listo! La web quedará permanentemente visible y en producción impecable.
================================================================================
"""

    with open(os.path.join(subir_dir, "INSTRUCCIONES-DESPLIEGUE.txt"), "w", encoding="utf-8") as f:
        f.write(instr_content)
    with open(os.path.join(central_dir, "INSTRUCCIONES-DESPLIEGUE.txt"), "w", encoding="utf-8") as f:
        f.write(instr_content)

    # Limpiar directorio temporal
    shutil.rmtree(temp_build_dir, ignore_errors=True)

    size_mb = round(os.path.getsize(master_zip_path) / (1024 * 1024), 2)
    print(f"  [OK] PAQUETE COMPLETADO CON ÉXITO:", flush=True)
    print(f"       Archivo: {master_zip_name} ({size_mb} MB)", flush=True)
    print(f"       Carpeta local del proyecto: {subir_dir}", flush=True)
    print(f"       Carpeta centralizada:       {central_dir}", flush=True)
    return True

def main():
    # Configura los sitios a empaquetar localmente usando variables de entorno para credenciales
    sites = [
        # {
        #     "slug": "ejemplo-cliente",
        #     "dir": r"./webs/ejemplo-cliente",
        #     "db": "wp_ejemplo",
        #     "prefix": "wp_",
        #     "url": "http://127.0.0.1:8090",
        #     "user": "naibaf_superadmin",
        #     "pass": os.environ.get("SUPERADMIN_PASS", "")
        # }
    ]

    for s in sites:
        build_package(s["slug"], s["dir"], s["db"], s["prefix"], s["url"], s["user"], s["pass"])

if __name__ == "__main__":
    main()
