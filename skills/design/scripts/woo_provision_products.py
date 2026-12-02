#!/usr/bin/env python3
"""
Provisiona WooCommerce en WordPress local o remoto creando categorías y
productos uno por uno (simples y variables) con imágenes optimizadas en WebP.

Uso:
  python woo_provision_products.py --wp-path ./wordpress-local/site --catalog ./catalog.json
  python woo_provision_products.py --export-template ./catalog.example.json
"""

from __future__ import annotations

import argparse
import json
import os
import shutil
import subprocess
import sys
import tempfile
from pathlib import Path


PHP_PROVISION_SCRIPT = r"""<?php
if (!class_exists('WooCommerce') || !class_exists('WC_Product_Simple')) {
    fwrite(STDERR, "ERROR: WooCommerce no está activo en este WordPress.\n");
    exit(1);
}

$catalog_path = getenv('WOO_CATALOG_JSON');
if (!$catalog_path || !file_exists($catalog_path)) {
    fwrite(STDERR, "ERROR: No se encontró el archivo JSON del catálogo.\n");
    exit(1);
}

$data = json_decode(file_get_contents($catalog_path), true);
if (!is_array($data)) {
    fwrite(STDERR, "ERROR: El JSON del catálogo es inválido.\n");
    exit(1);
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

if (!function_exists('naibaf_import_product_image')) {
    function naibaf_import_product_image($file_path, $title) {
        if (empty($file_path) || !file_exists($file_path)) {
            return 0;
        }
        $existing = get_posts([
            'post_type'      => 'attachment',
            'post_status'    => 'inherit',
            'posts_per_page' => 1,
            'meta_key'       => '_naibaf_source_path',
            'meta_value'     => $file_path,
            'fields'         => 'ids',
        ]);
        if (!empty($existing)) {
            return (int) $existing[0];
        }
        $upload_dir = wp_upload_dir();
        $filename   = wp_unique_filename($upload_dir['path'], basename($file_path));
        $dest       = trailingslashit($upload_dir['path']) . $filename;
        if (!@copy($file_path, $dest)) {
            return 0;
        }
        $filetype   = wp_check_filetype($filename, null);
        $attach_id  = wp_insert_attachment([
            'post_mime_type' => $filetype['type'] ?: 'image/webp',
            'post_title'     => sanitize_text_field($title),
            'post_content'   => '',
            'post_status'    => 'inherit',
        ], $dest);
        if (is_wp_error($attach_id) || !$attach_id) {
            return 0;
        }
        $attach_data = wp_generate_attachment_metadata($attach_id, $dest);
        wp_update_attachment_metadata($attach_id, $attach_data);
        update_post_meta($attach_id, '_naibaf_source_path', $file_path);
        return (int) $attach_id;
    }
}

// 1. Configuración básica de tienda
$store = $data['store'] ?? [];
if (!empty($store['currency'])) {
    update_option('woocommerce_currency', sanitize_text_field($store['currency']));
}
if (!empty($store['country'])) {
    update_option('woocommerce_default_country', sanitize_text_field($store['country']));
}
if (isset($store['price_decimals'])) {
    update_option('woocommerce_price_num_decimals', (int) $store['price_decimals']);
}
if (isset($store['thousand_sep'])) {
    update_option('woocommerce_price_thousand_sep', $store['thousand_sep']);
}
if (isset($store['decimal_sep'])) {
    update_option('woocommerce_price_decimal_sep', $store['decimal_sep']);
}
if (!empty($store['city'])) {
    update_option('woocommerce_store_city', sanitize_text_field($store['city']));
}

// 2. Categorías
$category_ids = [];
foreach (($data['categories'] ?? []) as $cat) {
    $name = sanitize_text_field($cat['name'] ?? '');
    if (!$name) continue;
    $slug = !empty($cat['slug']) ? sanitize_title($cat['slug']) : sanitize_title($name);
    $term = get_term_by('slug', $slug, 'product_cat');
    if (!$term) {
        $res = wp_insert_term($name, 'product_cat', [
            'slug'        => $slug,
            'description' => sanitize_textarea_field($cat['description'] ?? ''),
        ]);
        if (!is_wp_error($res)) {
            $category_ids[$slug] = (int) $res['term_id'];
        }
    } else {
        $category_ids[$slug] = (int) $term->term_id;
    }
}

// 3. Productos uno a uno
$created = 0;
$updated = 0;
foreach (($data['products'] ?? []) as $item) {
    $sku  = sanitize_text_field($item['sku'] ?? '');
    $name = sanitize_text_field($item['name'] ?? '');
    if (!$name) continue;

    $existing_id = $sku ? wc_get_product_id_by_sku($sku) : 0;
    $is_variable = !empty($item['variations']) && is_array($item['variations']);

    if ($existing_id) {
        $product = wc_get_product($existing_id);
        $updated++;
    } else {
        $product = $is_variable ? new WC_Product_Variable() : new WC_Product_Simple();
        $created++;
    }

    $product->set_name($name);
    if ($sku) {
        $product->set_sku($sku);
    }
    $product->set_status('publish');
    $product->set_catalog_visibility('visible');
    $product->set_description(wp_kses_post($item['description'] ?? ''));
    $product->set_short_description(wp_kses_post($item['short_description'] ?? ''));
    $product->set_featured(!empty($item['featured']));

    if (!$is_variable) {
        if (isset($item['regular_price'])) {
            $product->set_regular_price((string) $item['regular_price']);
        }
        if (!empty($item['sale_price'])) {
            $product->set_sale_price((string) $item['sale_price']);
        }
        $manage_stock = isset($item['stock_quantity']);
        $product->set_manage_stock($manage_stock);
        if ($manage_stock) {
            $product->set_stock_quantity((int) $item['stock_quantity']);
        }
        $product->set_stock_status($item['stock_status'] ?? 'instock');
    }

    // Categorías asociadas
    $cat_ids = [];
    foreach (($item['categories'] ?? []) as $cat_slug) {
        $s = sanitize_title($cat_slug);
        if (isset($category_ids[$s])) {
            $cat_ids[] = $category_ids[$s];
        } else {
            $t = get_term_by('slug', $s, 'product_cat');
            if ($t) $cat_ids[] = (int) $t->term_id;
        }
    }
    if (!empty($cat_ids)) {
        $product->set_category_ids($cat_ids);
    }

    // Imagen principal y galería
    if (!empty($item['image_path'])) {
        $main_img_id = naibaf_import_product_image($item['image_path'], $name);
        if ($main_img_id) {
            $product->set_image_id($main_img_id);
        }
    }
    if (!empty($item['gallery_paths']) && is_array($item['gallery_paths'])) {
        $gal_ids = [];
        foreach ($item['gallery_paths'] as $g_path) {
            $gid = naibaf_import_product_image($g_path, $name . ' galería');
            if ($gid) $gal_ids[] = $gid;
        }
        if ($gal_ids) {
            $product->set_gallery_image_ids($gal_ids);
        }
    }

    // Atributos si es variable
    if ($is_variable && !empty($item['attributes']) && is_array($item['attributes'])) {
        $wc_attrs = [];
        foreach ($item['attributes'] as $attr_name => $options) {
            $attr = new WC_Product_Attribute();
            $attr->set_name(sanitize_text_field($attr_name));
            $attr->set_options(array_map('sanitize_text_field', (array) $options));
            $attr->set_position(count($wc_attrs));
            $attr->set_visible(true);
            $attr->set_variation(true);
            $wc_attrs[] = $attr;
        }
        $product->set_attributes($wc_attrs);
    }

    $product_id = $product->save();

    if ($is_variable) {
        foreach ($item['variations'] as $var_item) {
            $var_sku = sanitize_text_field($var_item['sku'] ?? '');
            $var_id  = $var_sku ? wc_get_product_id_by_sku($var_sku) : 0;
            $var     = $var_id ? wc_get_product($var_id) : new WC_Product_Variation();
            $var->set_parent_id($product_id);
            if ($var_sku) $var->set_sku($var_sku);
            if (isset($var_item['regular_price'])) $var->set_regular_price((string) $var_item['regular_price']);
            if (!empty($var_item['sale_price']))   $var->set_sale_price((string) $var_item['sale_price']);
            if (isset($var_item['stock_quantity'])) {
                $var->set_manage_stock(true);
                $var->set_stock_quantity((int) $var_item['stock_quantity']);
            }
            if (!empty($var_item['attributes']) && is_array($var_item['attributes'])) {
                $norm_attrs = [];
                foreach ($var_item['attributes'] as $k => $v) {
                    $norm_attrs[sanitize_title($k)] = sanitize_text_field($v);
                }
                $var->set_attributes($norm_attrs);
            }
            $var->save();
        }
        WC_Product_Variable::sync($product_id);
    }

    echo sprintf("[PRODUCT] #%d (%s) — %s\n", $product_id, $sku ?: 'sin-sku', $name);
}

echo sprintf("Provisioning WooCommerce finalizado: %d creados, %d actualizados.\n", $created, $updated);
"""


EXAMPLE_CATALOG = {
    "store": {
        "currency": "COP",
        "country": "CO:DC",
        "city": "Bogotá",
        "price_decimals": 0,
        "thousand_sep": ".",
        "decimal_sep": ","
    },
    "categories": [
        {
            "name": "Equipos Destacados",
            "slug": "equipos-destacados",
            "description": "Productos principales optimizados para despacho inmediato."
        }
    ],
    "products": [
        {
            "sku": "PROD-001",
            "name": "Producto Ejemplo Simple",
            "regular_price": "189000",
            "sale_price": "159000",
            "stock_quantity": 25,
            "featured": True,
            "categories": ["equipos-destacados"],
            "short_description": "Beneficio principal orientado al cliente y garantía directa.",
            "description": "Descripción completa con especificaciones reales, tiempos de entrega y soporte postventa.",
            "image_path": ""
        }
    ]
}


def find_runtime_tools(php_arg: str | None, wp_cli_arg: str | None) -> tuple[str, str]:
    php_bin = php_arg or shutil.which("php")
    if not php_bin:
        candidate = Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\_servidor-local\runtime\php\php.exe")
        if candidate.exists():
            php_bin = str(candidate)
    if not php_bin:
        raise FileNotFoundError("No se encontró el binario de PHP. Usa --php <ruta>.")

    wp_cli = wp_cli_arg or shutil.which("wp")
    if not wp_cli:
        candidate_phar = Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\_servidor-local\runtime\wp-cli.phar")
        if candidate_phar.exists():
            wp_cli = str(candidate_phar)
    if not wp_cli:
        raise FileNotFoundError("No se encontró wp-cli.phar ni comando wp. Usa --wp-cli <ruta>.")

    return php_bin, wp_cli


def run_wp(php_bin: str, wp_cli: str, wp_path: Path, args: list[str], env: dict[str, str] | None = None) -> None:
    cmd = [php_bin, wp_cli, f"--path={wp_path}", *args] if wp_cli.endswith(".phar") else [wp_cli, f"--path={wp_path}", *args]
    merged_env = os.environ.copy()
    if env:
        merged_env.update(env)
    subprocess.run(cmd, check=True, env=merged_env)


def main() -> int:
    parser = argparse.ArgumentParser(description="Provisionador automatizado de catálogo WooCommerce producto por producto.")
    parser.add_argument("--wp-path", help="Ruta al directorio raíz de WordPress")
    parser.add_argument("--catalog", help="Ruta al JSON del catálogo de tienda/productos")
    parser.add_argument("--php", help="Ruta explícita a php.exe")
    parser.add_argument("--wp-cli", help="Ruta explícita a wp-cli.phar")
    parser.add_argument("--install-woo", action="store_true", help="Instala y activa WooCommerce si no está presente")
    parser.add_argument("--export-template", help="Genera una plantilla JSON de ejemplo y sale")
    args = parser.parse_args()

    if args.export_template:
        out = Path(args.export_template)
        out.write_text(json.dumps(EXAMPLE_CATALOG, indent=2, ensure_ascii=False), encoding="utf-8")
        print(f"Plantilla exportada en {out}")
        return 0

    if not args.wp_path or not args.catalog:
        parser.error("Se requieren --wp-path y --catalog (o --export-template).")

    wp_path = Path(args.wp_path).resolve()
    catalog = Path(args.catalog).resolve()
    if not wp_path.exists():
        raise FileNotFoundError(f"No existe --wp-path: {wp_path}")
    if not catalog.exists():
        raise FileNotFoundError(f"No existe --catalog: {catalog}")

    php_bin, wp_cli = find_runtime_tools(args.php, args.wp_cli)

    if args.install_woo:
        run_wp(php_bin, wp_cli, wp_path, ["plugin", "install", "woocommerce", "--activate"])

    with tempfile.NamedTemporaryFile("w", suffix=".php", delete=False, encoding="utf-8") as tmp:
        tmp.write(PHP_PROVISION_SCRIPT)
        tmp_path = Path(tmp.name)

    try:
        run_wp(php_bin, wp_cli, wp_path, ["eval-file", str(tmp_path)], env={"WOO_CATALOG_JSON": str(catalog)})
    finally:
        tmp_path.unlink(missing_ok=True)

    return 0


if __name__ == "__main__":
    sys.exit(main())
