<?php
/**
 * POWERCode Admin - Secure Router for /pc-admin
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Router {

    public static function init() {
        $self = new self();
        
        // Registrar regla de reescritura en WordPress
        add_action('init', [$self, 'register_pc_admin_rewrite_rule']);
        
        // Intercepción temprana de la petición
        add_action('init', [$self, 'handle_pc_admin_request'], 2);

        // Filtro de URL de login nativa
        add_filter('login_url', [$self, 'filter_login_url'], 10, 3);
        add_filter('site_url',  [$self, 'filter_site_url'], 10, 4);
    }

    /**
     * Registra la regla de reescritura para /pc-admin
     */
    public function register_pc_admin_rewrite_rule() {
        $slug = PowerCode_Settings::get('pc_admin_slug', 'pc-admin');
        if (empty($slug)) return;

        add_rewrite_rule('^' . preg_quote($slug, '/') . '/?$', 'index.php?powercode_route=admin', 'top');
        add_rewrite_tag('%powercode_route%', '([^&]+)');
    }

    /**
     * Limpieza segura de reglas de reescritura en activación
     */
    public static function flush_rewrite_rules_safe() {
        $self = new self();
        $self->register_pc_admin_rewrite_rule();
        flush_rewrite_rules(false);
    }

    /**
     * Procesa la solicitud cuando coincide con la ruta /pc-admin o /wp-login.php
     */
    public function handle_pc_admin_request() {
        $slug = PowerCode_Settings::get('pc_admin_slug', 'pc-admin');
        $enabled = PowerCode_Settings::get('pc_admin_enabled', 1);

        if (!$enabled || empty($slug)) {
            return;
        }

        // Obtener la ruta limpia solicitada
        $request_uri = isset($_SERVER['REQUEST_URI']) ? untrailingslashit(strtok($_SERVER['REQUEST_URI'], '?')) : '';
        $custom_path = untrailingslashit(parse_url(home_url('/' . $slug), PHP_URL_PATH));

        // 1. Detección de /pc-admin
        if ($request_uri === $custom_path) {
            $action = isset($_GET['action']) ? sanitize_key($_GET['action']) : '';

            // Si el usuario ya está conectado y NO está pidiendo cerrar sesión ni otra acción
            if (is_user_logged_in() && $action !== 'logout') {
                wp_safe_redirect(admin_url());
                exit;
            }

            // Si es logout o no está conectado, cargar el entorno de inicio de sesión de WordPress
            status_header(200);
            global $error, $interim_login, $action, $user_login;
            $error         = $error ?? '';
            $interim_login = $interim_login ?? false;
            $action        = !empty($action) ? $action : 'login';
            $user_login    = $user_login ?? '';
            require_once ABSPATH . 'wp-login.php';
            exit;
        }

        // 2. Detección de intentos directos a /wp-login.php
        $redirect_wp_login = PowerCode_Settings::get('redirect_wp_login', 1);
        if ($redirect_wp_login && !is_user_logged_in()) {
            // Preservar peticiones POST (ej. envío de credenciales o autenticación directa)
            if (isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) === 'POST') {
                return;
            }

            $script_name = isset($_SERVER['SCRIPT_NAME']) ? basename($_SERVER['SCRIPT_NAME']) : '';
            if ($script_name === 'wp-login.php' && $request_uri !== $custom_path) {
                // Permitir acciones de sistema esenciales
                $action = isset($_GET['action']) ? sanitize_key($_GET['action']) : '';
                $allowed_actions = ['postpass', 'logout', 'lostpassword', 'retrievepassword', 'resetpass', 'rp'];
                
                if (!in_array($action, $allowed_actions, true)) {
                    // Redirigir limpiamente a la URL personalizada /pc-admin
                    wp_safe_redirect(home_url('/' . $slug . '/'));
                    exit;
                }
            }
        }
    }

    /**
     * Modifica la URL de login en WordPress para que apunte a /pc-admin
     */
    public function filter_login_url($login_url, $redirect, $force_reauth) {
        $slug = PowerCode_Settings::get('pc_admin_slug', 'pc-admin');
        $enabled = PowerCode_Settings::get('pc_admin_enabled', 1);

        if (!$enabled || empty($slug)) {
            return $login_url;
        }

        $url = home_url('/' . $slug . '/');
        if (!empty($redirect)) {
            $url = add_query_arg('redirect_to', urlencode($redirect), $url);
        }
        return $url;
    }

    /**
     * Modifica site_url si se solicita wp-login.php
     */
    public function filter_site_url($url, $path, $scheme, $blog_id = null) {
        $slug = PowerCode_Settings::get('pc_admin_slug', 'pc-admin');
        $enabled = PowerCode_Settings::get('pc_admin_enabled', 1);

        if (!$enabled || empty($slug)) {
            return $url;
        }

        if (!empty($path) && is_string($path) && strpos($path, 'wp-login.php') !== false) {
            $query = parse_url($url, PHP_URL_QUERY);
            $new_url = home_url('/' . $slug . '/');
            if (!empty($query)) {
                $new_url .= '?' . $query;
            }
            return $new_url;
        }

        return $url;
    }
}
