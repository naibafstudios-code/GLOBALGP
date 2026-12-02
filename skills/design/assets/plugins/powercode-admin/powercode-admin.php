<?php
/**
 * Plugin Name: POWERCode Admin
 * Plugin URI: https://powercode.dev
 * Description: Plataforma de administración empresarial de siguiente generación para WordPress. Incluye interfaz moderna SaaS, sistema de Design Tokens, gestor avanzado de Roles y Permisos server-side, acceso seguro mediante /pc-admin, Marca Blanca completa, Paleta de Comandos (Ctrl+K) y Optimizador de Rendimiento nativo.
 * Version: 3.2.0
 * Author: POWERCode Technologies
 * Author URI: https://powercode.dev
 * Text Domain: powercode-admin
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPLv2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('POWERCODE_VERSION'))  define('POWERCODE_VERSION',  '3.2.0');
if (!defined('POWERCODE_FILE'))     define('POWERCODE_FILE',     __FILE__);
if (!defined('POWERCODE_PATH'))     define('POWERCODE_PATH',     plugin_dir_path(__FILE__));
if (!defined('POWERCODE_URL'))      define('POWERCODE_URL',      plugin_dir_url(__FILE__));
if (!defined('POWERCODE_BASENAME')) define('POWERCODE_BASENAME', plugin_basename(__FILE__));

// Cargar autoloader PSR-4
require_once POWERCODE_PATH . 'includes/class-powercode-autoloader.php';
PowerCode_Autoloader::register();

// Inicializar el sistema en plugins_loaded
add_action('plugins_loaded', function() {
    PowerCode_Admin::init();
}, 5);

// Gancho de activación: crear opciones por defecto, tabla de analítica y registrar reglas de reescritura
register_activation_hook(__FILE__, function() {
    PowerCode_Settings::migrate_or_seed_defaults();
    PowerCode_Analytics_DB::create_table();
    PowerCode_Router::flush_rewrite_rules_safe();
});

// Gancho de desactivación: limpiar reglas de reescritura
register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});
