<?php
/**
 * POWERCode Admin - PSR-4 Compatible Autoloader
 * 
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Autoloader {

    /**
     * Mapa de clases conocidas a sus rutas relativas dentro de /includes/
     *
     * @var array
     */
    private static $class_map = [
        // Core
        'PowerCode_Admin'            => 'class-powercode.php',
        'PowerCode_Assets'           => 'core/class-assets.php',
        'PowerCode_Settings'         => 'core/class-settings.php',
        'PowerCode_Router'           => 'core/class-router.php',

        // Design System
        'PowerCode_Tokens'           => 'design-system/class-tokens.php',
        'PowerCode_Theme_Engine'     => 'design-system/class-theme-engine.php',
        'PowerCode_Theme_Builder'    => 'design-system/class-theme-builder.php',

        // Permissions
        'PowerCode_Roles_Registry'   => 'permissions/class-roles-registry.php',
        'PowerCode_Permission_Guard' => 'permissions/class-permission-guard.php',
        'PowerCode_Roles_UI'         => 'permissions/class-roles-ui.php',

        // UI & Navigation
        'PowerCode_Navigation'       => 'ui/class-navigation.php',
        'PowerCode_Topbar'           => 'ui/class-topbar.php',
        'PowerCode_Command_Palette'  => 'ui/class-command-palette.php',
        'PowerCode_Notice_Center'    => 'ui/class-notice-center.php',
        'PowerCode_Dashboard'        => 'ui/class-dashboard.php',
        'PowerCode_UX_Enhancer'      => 'ui/class-ux-enhancer.php',

        // Auth & Login
        'PowerCode_Login_Engine'     => 'auth/class-login-engine.php',
        'PowerCode_PC_Admin_Handler' => 'auth/class-pc-admin-handler.php',

        // White Label
        'PowerCode_Brand_Replacer'   => 'white-label/class-brand-replacer.php',
        'PowerCode_Brand_Autosync'   => 'white-label/class-brand-autosync.php',
        'PowerCode_Update_Shield'    => 'white-label/class-update-shield.php',
        'PowerCode_Ghost_Shield'     => 'white-label/class-ghost-shield.php',

        // Performance
        'PowerCode_Optimizer'        => 'performance/class-optimizer.php',
        'PowerCode_Metrics'          => 'performance/class-metrics.php',

        // Premium Panel Experience
        'PowerCode_Admin_Shell'       => 'admin-shell/class-admin-shell.php',
        'PowerCode_Experience'        => 'experience/class-experience.php',
        'PowerCode_Activity'          => 'experience/class-activity.php',

        // Analytics & Tracking
        'PowerCode_Analytics_DB'      => 'analytics/class-analytics-db.php',
        'PowerCode_Analytics_Tracker' => 'analytics/class-analytics-tracker.php',
        'PowerCode_Analytics_UI'      => 'analytics/class-analytics-ui.php',
    ];

    /**
     * Registra el autoloader en SPL
     */
    public static function register() {
        spl_autoload_register([__CLASS__, 'autoload']);
    }

    /**
     * Carga la clase solicitada
     *
     * @param string $class_name
     */
    public static function autoload($class_name) {
        if (isset(self::$class_map[$class_name])) {
            $file = POWERCODE_PATH . 'includes/' . self::$class_map[$class_name];
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }

        // Resolución dinámica por convención: PowerCode_Core_Foo => includes/core/class-foo.php
        if (strpos($class_name, 'PowerCode_') === 0) {
            $relative = str_replace('PowerCode_', '', $class_name);
            $parts = explode('_', strtolower($relative));
            $file_name = 'class-' . str_replace('_', '-', strtolower(end($parts))) . '.php';
            
            if (count($parts) > 1) {
                $subfolder = $parts[0];
                $path = POWERCODE_PATH . 'includes/' . $subfolder . '/' . $file_name;
                if (file_exists($path)) {
                    require_once $path;
                    return;
                }
            }

            $direct_path = POWERCODE_PATH . 'includes/' . $file_name;
            if (file_exists($direct_path)) {
                require_once $direct_path;
                return;
            }
        }
    }
}
