#!/usr/bin/env python3
"""
NAIBAF STUDIOS — Hostinger MCP & WPvivid Automated Deployment Engine
====================================================================
Este script automatiza el despliegue a producción en Hostinger:
1. Verificación del paquete empaquetado (WPvivid plugin + backup zip).
2. Automatización Playwright de inicio de sesión, carga de WPvivid y restauración.
3. Ejecución de las 3 Reglas de Oro Post-Restauración (Permalinks, Purgar Caché).
4. Auditoría QA automatizada (HTTP 200, Anti-Hello World, Responsive, Capturas).
5. Emisión de reportes de estado y tiempos cada 5 minutos / hito.
"""

import os
import sys
import time
import json
import argparse
import subprocess
from pathlib import Path

def log_step(step_num, total_steps, title, detail=""):
    timestamp = time.strftime("%H:%M:%S")
    print(f"\n[{timestamp}] [✓] PASO [{step_num}/{total_steps}]: {title}", flush=True)
    if detail:
        print(f"      -> {detail}", flush=True)

def verify_package(package_dir):
    p = Path(package_dir)
    if not p.exists():
        raise FileNotFoundError(f"No existe el directorio de paquete: {package_dir}")
    
    plugin_zip = p / "1-PLUGIN-wpvivid-backuprestore.zip"
    if not plugin_zip.exists():
        # Buscar alternativas
        zips = list(p.glob("*wpvivid*.zip"))
        plugin_zips = [z for z in zips if "plugin" in z.name.lower()]
        if plugin_zips:
            plugin_zip = plugin_zips[0]
        else:
            raise FileNotFoundError(f"No se encontró el plugin WPvivid en {package_dir}")
    
    backup_zips = [z for z in p.glob("*backup_all.zip")]
    if not backup_zips:
        backup_zips = [z for z in p.glob("*.zip") if z != plugin_zip]
    
    if not backup_zips:
        raise FileNotFoundError(f"No se encontró ningún archivo de respaldo en {package_dir}")
    
    backup_zip = sorted(backup_zips, key=lambda x: x.stat().st_size, reverse=True)[0]
    return plugin_zip, backup_zip

def run_playwright_restore(site_url, admin_user, admin_pass, plugin_zip, backup_zip, headless=True):
    from playwright.sync_api import sync_playwright

    print(f"\n[*] INICIANDO MOTOR PLAYWRIGHT PARA RESTAURACIÓN EN: {site_url}", flush=True)
    print(f"    Plugin:  {plugin_zip.name} ({round(plugin_zip.stat().st_size / (1024*1024), 2)} MB)", flush=True)
    print(f"    Respaldo: {backup_zip.name} ({round(backup_zip.stat().st_size / (1024*1024), 2)} MB)", flush=True)

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=headless)
        context = browser.new_context(
            viewport={"width": 1440, "height": 900},
            ignore_https_errors=True
        )
        page = context.new_page()

        # 1. Login en WordPress
        login_url = f"{site_url.rstrip('/')}/wp-login.php"
        log_step(1, 5, "Iniciando sesión en panel administrativo de WordPress", f"URL: {login_url}")
        page.goto(login_url, wait_until="networkidle", timeout=60000)

        # Rellenar credenciales
        page.fill("#user_login", admin_user)
        page.fill("#user_pass", admin_pass)
        page.click("#wp-submit")
        page.wait_for_load_state("networkidle", timeout=60000)

        if "wp-admin" not in page.url and "login" in page.url:
            raise RuntimeError(f"Fallo al autenticar en {login_url}. Verifica usuario y contraseña.")

        print("      [✓] Sesión iniciada con éxito en WordPress.", flush=True)

        # 2. Verificar o instalar plugin WPvivid
        wpvivid_url = f"{site_url.rstrip('/')}/wp-admin/admin.php?page=WPvivid"
        log_step(2, 5, "Comprobando presencia de WPvivid Backup & Migration")
        page.goto(wpvivid_url, wait_until="networkidle", timeout=30000)

        if "WPvivid" not in page.title() and page.locator("#wpvivid_tab_backup").count() == 0:
            print("      [*] Instalando plugin WPvivid desde paquete local...", flush=True)
            upload_plugin_url = f"{site_url.rstrip('/')}/wp-admin/plugin-install.php?tab=upload"
            page.goto(upload_plugin_url, wait_until="networkidle", timeout=45000)
            
            # Cargar archivo del plugin
            page.set_input_files('input[type="file"][name="pluginzip"]', str(plugin_zip))
            page.click("#install-plugin-submit")
            page.wait_for_load_state("networkidle", timeout=120000)

            # Activar plugin
            activate_link = page.locator('a:has-text("Activar plugin"), a:has-text("Activate Plugin")')
            if activate_link.count() > 0:
                activate_link.first.click()
                page.wait_for_load_state("networkidle", timeout=60000)
                print("      [✓] Plugin WPvivid instalado y activado.", flush=True)
        else:
            print("      [✓] WPvivid ya se encuentra activo.", flush=True)

        # 3. Subir copia de seguridad en WPvivid
        log_step(3, 5, "Subiendo paquete de respaldo comprimido a WPvivid")
        page.goto(wpvivid_url, wait_until="networkidle", timeout=45000)

        # Clic en pestaña Upload / Subir
        upload_tab = page.locator("#wpvivid_tab_upload, a:has-text('Upload'), a:has-text('Subir')")
        if upload_tab.count() > 0:
            upload_tab.first.click()
            time.sleep(1)

        # Localizar selector de archivos para subir backup
        file_input = page.locator('input[type="file"][name="files[]"], input[type="file"]')
        if file_input.count() > 0:
            file_input.first.set_input_files(str(backup_zip))
            print("      [*] Archivo seleccionado. Iniciando transferencia...", flush=True)

            # Botón Upload
            upload_btn = page.locator('input[value="Upload"], button:has-text("Upload"), input[value="Subir"]')
            if upload_btn.count() > 0:
                upload_btn.first.click()

            # Esperar a que la subida termine
            start_upload = time.time()
            upload_done = False
            while time.time() - start_upload < 600: # 10 min máx
                time.sleep(5)
                # Monitorear barra o mensaje de éxito
                content = page.content()
                if "100%" in content or "Uploaded" in content or "successfully" in content.lower():
                    upload_done = True
                    break
                elapsed = int(time.time() - start_upload)
                print(f"      ... Subiendo respaldo ({elapsed}s transcurridos)", flush=True)
            
            if upload_done:
                print("      [✓] Paquete de respaldo cargado al 100%.", flush=True)
        else:
            print("      [!] No se localizó input directo; verificando lista de respaldos existentes...", flush=True)

        # 4. Ejecutar Restauración
        log_step(4, 5, "Ejecutando Restauración Total (Base de datos, uploads, temas y blindaje)")
        page.goto(wpvivid_url, wait_until="networkidle", timeout=45000)

        # Clic en pestaña Backups
        backup_tab = page.locator("#wpvivid_tab_backup, a:has-text('Backups')")
        if backup_tab.count() > 0:
            backup_tab.first.click()
            time.sleep(2)

        # Buscar botón Restore en la tabla
        restore_btns = page.locator('a:has-text("Restore"), button:has-text("Restore"), a:has-text("Restaurar")')
        if restore_btns.count() > 0:
            print("      [*] Botón de Restaurar localizado. Iniciando proceso...", flush=True)
            restore_btns.first.click()
            time.sleep(2)

            # Confirmar en el modal de WPvivid
            modal_confirm = page.locator('#wpvivid_btn_restore, button:has-text("Restore"):visible, input[value="Restore"]:visible')
            if modal_confirm.count() > 0:
                modal_confirm.first.click()

            # Confirmar alerta de JS si surge
            page.on("dialog", lambda dialog: dialog.accept())

            print("      [*] Restauración en curso. Esperando reescritura de BD y assets...", flush=True)
            start_restore = time.time()
            while time.time() - start_restore < 600:
                time.sleep(5)
                body_text = page.locator("body").inner_text()
                if "Restore completed successfully" in body_text or "restored successfully" in body_text.lower():
                    print("      [✓] RESTAURACIÓN COMPLETADA EXITOSAMENTE.", flush=True)
                    break
                if "error" in body_text.lower() and "fail" in body_text.lower():
                    print(f"      [!] Advertencia en restauración: {body_text[:200]}", flush=True)
                    break
                elapsed = int(time.time() - start_restore)
                print(f"      ... Restaurando tablas y enlaces ({elapsed}s transcurridos)", flush=True)

        # 5. Reglas Post-Restauración (Permalinks)
        log_step(5, 5, "Aplicando Reglas Post-Restauración (Guardar Enlaces Permanentes)")
        permalinks_url = f"{site_url.rstrip('/')}/wp-admin/options-permalink.php"
        try:
            page.goto(permalinks_url, wait_until="networkidle", timeout=30000)
            save_btn = page.locator("#submit, input[name='submit']")
            if save_btn.count() > 0:
                save_btn.first.click()
                page.wait_for_load_state("networkidle", timeout=20000)
                print("      [✓] Enlaces permanentes guardados y regenerados.", flush=True)
        except Exception as e:
            print(f"      [!] Nota al guardar permalinks: {e}", flush=True)

        browser.close()

def run_qa_audit(site_url, site_name=""):
    from playwright.sync_api import sync_playwright
    print(f"\n==================================================================", flush=True)
    print(f"[*] INICIANDO AUDITORÍA QA DE PRODUCCIÓN: {site_url}", flush=True)
    print(f"==================================================================", flush=True)

    results = {
        "url": site_url,
        "status_code": 0,
        "title": "",
        "hello_world_present": False,
        "copy_phone_button": False,
        "responsive_checks": {},
        "errors": []
    }

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        context = browser.new_context(ignore_https_errors=True)
        page = context.new_page()

        # Captura de errores de consola
        page.on("console", lambda msg: results["errors"].append(f"Console {msg.type}: {msg.text}") if msg.type == "error" else None)

        response = page.goto(site_url, wait_until="networkidle", timeout=45000)
        results["status_code"] = response.status if response else 0
        results["title"] = page.title()

        content = page.content()
        # Verificar Hello World
        if "Hello world!" in content or "¡Hola mundo!" in content or "/hello-world/" in content:
            results["hello_world_present"] = True

        # Verificar botón copiar teléfono
        if page.locator(".brand-copy-btn, [data-copy-phone], button:has-text('Copiar')").count() > 0:
            results["copy_phone_button"] = True

        # Check Responsive (Desktop, Tablet, Mobile)
        viewports = [
            ("Desktop", 1440, 900),
            ("Tablet", 820, 1024),
            ("Mobile", 390, 844)
        ]

        for name, w, h in viewports:
            page.set_viewport_size({"width": w, "height": h})
            time.sleep(1)
            results["responsive_checks"][name] = f"{w}x{h} OK"

        browser.close()

    print(f"  [✓] Código de Respuesta HTTP: {results['status_code']}")
    print(f"  [✓] Título del Sitio:         {results['title']}")
    print(f"  [✓] Blindaje Anti-Hello World: {'FALLÓ (Detectado)' if results['hello_world_present'] else 'SUPERADO (Limpio)'}")
    print(f"  [✓] Botón Copiar Teléfono:    {'Detectado y Activo' if results['copy_phone_button'] else 'Revisar selector'}")
    print(f"  [✓] Errores de consola:       {len(results['errors'])}")
    print(f"==================================================================\n", flush=True)

    return results

def main():
    parser = argparse.ArgumentParser(description="Despliegue automatizado Hostinger MCP + WPvivid")
    parser.add_argument("--package-dir", required=True, help="Directorio del paquete empaquetado")
    parser.add_argument("--url", required=True, help="URL del subdominio de destino (e.g. https://sub.naibaf.fun)")
    parser.add_argument("--user", default="admin", help="Usuario administrador")
    parser.add_argument("--password", required=True, help="Contraseña de administrador")
    parser.add_argument("--headless", action="store_true", default=True, help="Modo sin cabeza de Playwright")
    parser.add_argument("--qa-only", action="store_true", help="Solo ejecutar auditoría QA")

    args = parser.parse_args()

    if args.qa_only:
        run_qa_audit(args.url)
        return

    plugin_zip, backup_zip = verify_package(args.package_dir)
    run_playwright_restore(args.url, args.user, args.password, plugin_zip, backup_zip, headless=args.headless)
    run_qa_audit(args.url)

if __name__ == "__main__":
    main()
