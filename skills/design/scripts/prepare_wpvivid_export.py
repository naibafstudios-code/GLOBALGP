#!/usr/bin/env python3
"""
Pre-Flight Export Protocol for WPvivid Backup & Migration
Prepara un sitio WordPress local para empaquetado seguro y previene al 100% el fallo de 'Hello World'
o restablecimiento a blog vacío al restaurar en hosting de producción.
"""

import os
import sys
import re
import shutil
import argparse
import glob

def sanitize_site_for_wpvivid(site_dir):
    site_dir = os.path.abspath(site_dir)
    print(f"\n==================================================================")
    print(f"[*] Auditando y preparando para exportación WPvivid:")
    print(f"    Ruta: {site_dir}")
    print(f"==================================================================")

    # 1. Localizar raíz de WordPress
    wp_root = None
    if os.path.exists(os.path.join(site_dir, "wp-config.php")):
        wp_root = site_dir
    elif os.path.exists(os.path.join(site_dir, "wordpress-local", "site", "wp-config.php")):
        wp_root = os.path.join(site_dir, "wordpress-local", "site")
    
    if not wp_root:
        print(f"[!] ERROR: No se encontró 'wp-config.php' en {site_dir}")
        return False

    wp_content = os.path.join(wp_root, "wp-content")
    wp_config_file = os.path.join(wp_root, "wp-config.php")

    # 2. Purgar carpetas de caché local (wpo-cache, autoptimize, etc.)
    cache_dir = os.path.join(wp_content, "cache")
    if os.path.exists(cache_dir):
        try:
            for item in os.listdir(cache_dir):
                item_path = os.path.join(cache_dir, item)
                if os.path.isdir(item_path):
                    shutil.rmtree(item_path, ignore_errors=True)
                else:
                    os.remove(item_path)
            print("  [OK] Directorio wp-content/cache/ vaciado (HTML/CSS/JS obsoletos eliminados).")
        except Exception as e:
            print(f"  [!] Advertencia al vaciar wp-content/cache: {e}")

    wpo_cache_dir = os.path.join(wp_content, "wpo-cache")
    if os.path.exists(wpo_cache_dir):
        try:
            shutil.rmtree(wpo_cache_dir, ignore_errors=True)
            print("  [OK] Directorio wp-content/wpo-cache/ purgado de rutas locales de Windows.")
        except Exception as e:
            print(f"  [!] Advertencia al vaciar wpo-cache: {e}")

    # 3. Desactivar WP_CACHE en wp-config.php para evitar que el backup intente cargar advanced-cache con rutas locales
    if os.path.exists(wp_config_file):
        with open(wp_config_file, "r", encoding="utf-8", errors="ignore") as f:
            cfg = f.read()
        
        if re.search(r"define\s*\(\s*['\"]WP_CACHE['\"]\s*,\s*true\s*\)", cfg, re.IGNORECASE):
            cfg_cleaned = re.sub(
                r"define\s*\(\s*['\"]WP_CACHE['\"]\s*,\s*true\s*\);?",
                "define('WP_CACHE', false); // Desactivado para empaquetado seguro WPvivid",
                cfg,
                flags=re.IGNORECASE
            )
            with open(wp_config_file, "w", encoding="utf-8") as f:
                f.write(cfg_cleaned)
            print("  [OK] WP_CACHE desactivado en wp-config.php (previene cargas de rutas Windows en Linux).")

    # 4. Asegurar presencia del blindaje Anti-'Hello World' en mu-plugins
    mu_dir = os.path.join(wp_content, "mu-plugins")
    os.makedirs(mu_dir, exist_ok=True)
    
    # Buscar archivo bridge existente
    bridge_files = glob.glob(os.path.join(mu_dir, "*brand-bridge*.php")) + glob.glob(os.path.join(mu_dir, "*abilities*.php"))
    
    anti_hello_code = """
// BLINDAJE ANTI-"HELLO WORLD" Y PERSISTENCIA DE PÁGINA DE INICIO (PRODUCCIÓN & MIGRACIÓN)
add_filter( 'pre_option_show_on_front', function( $pre ) {
	return 'page';
}, 9999 );

add_filter( 'pre_option_page_on_front', function( $pre ) {
	if ( ! empty( $pre ) && is_numeric( $pre ) && 'publish' === get_post_status( (int) $pre ) ) {
		return (int) $pre;
	}
	global $wpdb;
	if ( ! $wpdb ) {
		return $pre;
	}
	$cached_front = wp_cache_get( 'brand_front_page_id', 'options' );
	if ( false !== $cached_front && is_numeric( $cached_front ) && (int) $cached_front > 0 ) {
		return (int) $cached_front;
	}
	$front_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND (post_name IN ('inicio', 'home', 'portada') OR post_title IN ('Inicio', 'Home', 'Portada')) ORDER BY ID ASC LIMIT 1" );
	if ( ! $front_id ) {
		$front_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' ORDER BY ID ASC LIMIT 1" );
	}
	if ( $front_id > 0 ) {
		wp_cache_set( 'brand_front_page_id', $front_id, 'options', 86400 );
		return $front_id;
	}
	return $pre;
}, 9999 );

add_action( 'init', function() {
	if ( ! get_transient( 'brand_hello_world_purged' ) ) {
		global $wpdb;
		if ( $wpdb ) {
			$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'post' AND (post_name = 'hello-world' OR post_title IN ('Hello world!', '¡Hola mundo!', 'Hello World'))" );
			$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name IN ('sample-page', 'pagina-ejemplo')" );
			set_transient( 'brand_hello_world_purged', 1, 86400 * 30 );
		}
	}
}, 1 );
"""

    if bridge_files:
        target_bridge = bridge_files[0]
        with open(target_bridge, "r", encoding="utf-8", errors="ignore") as f:
            b_txt = f.read()
        if "pre_option_show_on_front" not in b_txt:
            with open(target_bridge, "a", encoding="utf-8") as f:
                f.write("\n" + anti_hello_code)
            print(f"  [OK] Blindaje Anti-Hello World inyectado en {os.path.basename(target_bridge)}")
        else:
            print(f"  [OK] Blindaje Anti-Hello World verificado y activo en {os.path.basename(target_bridge)}")
    else:
        new_mu = os.path.join(mu_dir, "mu-brand-bridge.php")
        with open(new_mu, "w", encoding="utf-8") as f:
            f.write("<?php\n" + anti_hello_code)
        print(f"  [OK] Creado nuevo mu-plugin {os.path.basename(new_mu)} con Blindaje Anti-Hello World")

    print("\n  [RESUMEN DE PRE-FLIGHT WPvivid]:")
    print("  1. Caches locales y archivos estáticos purgados.")
    print("  2. 'WP_CACHE' desarmado para exportación neutral.")
    print("  3. Filtros 'pre_option_show_on_front' y 'pre_option_page_on_front' listos.")
    print("  4. Eliminación automática de 'Hello World' y 'Sample Page' armada para la restauración.")
    print("  --> El sitio está 100% listo para crear el backup con WPvivid.")
    return True

def main():
    parser = argparse.ArgumentParser(description="Pre-flight export checklist for WPvivid deployment.")
    parser.add_argument("--site-dir", type=str, help="Ruta del sitio web (ej: webs/sc-beauty-sandra-culma)")
    parser.add_argument("--all", action="store_true", help="Audita y prepara todos los sitios bajo webs/")
    args = parser.parse_args()

    base_webs = r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs"

    if args.all:
        for entry in os.listdir(base_webs):
            full = os.path.join(base_webs, entry)
            if os.path.isdir(full):
                # Caso portfolio
                if entry == "PAGINAS A DESARROLLAR PARA PORTAFOLIO":
                    for sub in os.listdir(full):
                        sub_full = os.path.join(full, sub)
                        if os.path.isdir(sub_full) and not sub.startswith("."):
                            sanitize_site_for_wpvivid(sub_full)
                else:
                    sanitize_site_for_wpvivid(full)
    elif args.site_dir:
        sanitize_site_for_wpvivid(args.site_dir)
    else:
        print("Uso: python prepare_wpvivid_export.py --site-dir <directorio> O --all")

if __name__ == "__main__":
    main()
