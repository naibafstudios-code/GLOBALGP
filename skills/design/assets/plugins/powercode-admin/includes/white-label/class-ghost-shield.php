<?php
/**
 * POWERCode Admin - Ghost Shield (Anti-Detection & Stealth Engine)
 *
 * Conceals WordPress signatures, headers, body classes, trap files and asset paths
 * to prevent detection by tools like Wappalyzer, WhatRuns, BuiltWith and IsItWP.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Ghost_Shield {

    public static function init() {
        $self = new self();
        $settings = PowerCode_Settings::get_settings();

        if (empty($settings['stealth_mode_enabled'])) {
            return;
        }

        // 1. Eliminar meta generators y versiones
        $self->strip_generator_tags();

        // 2. Limpiar cabeceras HTTP delatoras
        $self->strip_http_headers();

        // 3. Limpiar clases delatadoras en <body> y posts
        if (!empty($settings['stealth_hide_body_classes'])) {
            add_filter('body_class', [$self, 'sanitize_body_classes'], 999);
        }

        // 4. Bloquear archivos trampa (readme.html, license.txt, xmlrpc.php)
        if (!empty($settings['stealth_block_trap_files'])) {
            add_action('init', [$self, 'block_trap_files'], 1);
        }

        // 5. Enmascaramiento de rutas de assets (/wp-content/ -> /assets/, /wp-includes/ -> /core/)
        if (!empty($settings['stealth_mask_asset_urls'])) {
            add_action('template_redirect', [$self, 'start_html_buffer'], 1);
            add_action('init',              [$self, 'handle_masked_asset_requests'], 1);
        }
    }

    /**
     * Elimina cualquier etiqueta <meta name="generator"> de WordPress y extensiones
     */
    public function strip_generator_tags() {
        // Core generator
        remove_action('wp_head', 'wp_generator');
        add_filter('the_generator', '__return_empty_string');

        // Eliminar generadores en RSS / feeds
        remove_action('rss_head',  'wp_generator');
        remove_action('rss2_head', 'wp_generator');
        remove_action('atom_head', 'wp_generator');
        remove_action('rdf_header', 'wp_generator');

        // Generadores de WooCommerce y otros plugins
        remove_action('wp_head', 'wc_generator_tag');
    }

    /**
     * Limpia cabeceras HTTP que revelan WordPress
     */
    public function strip_http_headers() {
        // Quitar X-Pingback
        add_filter('wp_headers', function($headers) {
            unset($headers['X-Pingback']);
            unset($headers['x-pingback']);
            unset($headers['X-Powered-By']);
            return $headers;
        }, 999);

        // Quitar Link rel="https://api.w.org/" de las cabeceras HTTP
        remove_action('template_redirect', 'rest_output_link_header', 11);

        // Quitar Link rel="shortlink"
        remove_action('template_redirect', 'wp_shortlink_header', 11);
    }

    /**
     * Limpia las clases delatoras de <body> generadas por body_class()
     */
    public function sanitize_body_classes($classes) {
        if (is_admin()) return $classes;

        $filtered = [];
        foreach ($classes as $class) {
            // Eliminar identificadores obvios de WordPress
            if (
                strpos($class, 'page-id-') === 0 ||
                strpos($class, 'postid-') === 0 ||
                strpos($class, 'parent-pageid-') === 0 ||
                strpos($class, 'wp-') === 0 ||
                $class === 'logged-in' ||
                $class === 'admin-bar' ||
                $class === 'page-template-default' ||
                $class === 'single-format-standard'
            ) {
                continue;
            }
            $filtered[] = $class;
        }

        // Agregar una clase corporativa limpia
        $filtered[] = 'pc-client-app';

        return $filtered;
    }

    /**
     * Bloquea el acceso a archivos de huella digital de WordPress
     */
    public function block_trap_files() {
        if (is_admin()) return;

        $uri = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
        $uri = strtolower($uri);

        $trap_files = [
            '/readme.html',
            '/license.txt',
            '/licencia.txt',
            '/wp-links-opml.php',
            '/xmlrpc.php'
        ];

        foreach ($trap_files as $trap) {
            if ($uri === $trap || substr($uri, -strlen($trap)) === $trap) {
                status_header(404);
                nocache_headers();
                echo '<!DOCTYPE html><html><head><title>404 Not Found</title></head><body><h1>Not Found</h1><p>The requested URL was not found on this server.</p></body></html>';
                exit;
            }
        }
    }

    /**
     * Inicia el buffer de salida para enmascarar rutas en el HTML del frontend
     */
    public function start_html_buffer() {
        if (is_admin() || wp_doing_ajax() || wp_doing_cron()) return;

        ob_start([$this, 'filter_html_output']);
    }

    /**
     * Enmascara rutas en el HTML renderizado
     */
    public function filter_html_output($html) {
        if (empty($html) || !is_string($html)) return $html;

        $site_url = home_url();

        // 1. Reemplazos de carpetas de recursos
        $replacements = [
            $site_url . '/wp-content/themes/'  => $site_url . '/assets/themes/',
            $site_url . '/wp-content/plugins/' => $site_url . '/assets/modules/',
            $site_url . '/wp-content/uploads/' => $site_url . '/assets/media/',
            $site_url . '/wp-includes/'        => $site_url . '/core/',
            // Rutas relativas
            '/wp-content/themes/'              => '/assets/themes/',
            '/wp-content/plugins/'             => '/assets/modules/',
            '/wp-content/uploads/'             => '/assets/media/',
            '/wp-includes/'                    => '/core/',
        ];

        $html = str_replace(array_keys($replacements), array_values($replacements), $html);

        // 2. Limpiar comentarios HTML que mencionen WordPress
        $html = preg_replace('/<!--\s*This site is optimized with.*-->/i', '', $html);
        $html = preg_replace('/<!--\s*WordPress.*-->/i', '', $html);

        return $html;
    }

    /**
     * Enruta y entrega recursos estáticos llamados a través de las URLs enmascaradas
     */
    public function handle_masked_asset_requests() {
        $uri = isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
        if (empty($uri)) return;

        // Soporte robusto para WordPress instalado en subdirectorios
        $site_path = trim(parse_url(home_url(), PHP_URL_PATH) ?? '', '/');
        $check_uri = $uri;
        if (!empty($site_path)) {
            $check_uri = preg_replace('#^/' . preg_quote($site_path, '#') . '#', '', $uri);
        }

        $real_path = null;

        if (strpos($check_uri, '/assets/themes/') === 0) {
            $sub = substr($check_uri, strlen('/assets/themes/'));
            $real_path = WP_CONTENT_DIR . '/themes/' . $sub;
        } elseif (strpos($check_uri, '/assets/modules/') === 0) {
            $sub = substr($check_uri, strlen('/assets/modules/'));
            $real_path = WP_CONTENT_DIR . '/plugins/' . $sub;
        } elseif (strpos($check_uri, '/assets/media/') === 0) {
            $sub = substr($check_uri, strlen('/assets/media/'));
            $real_path = WP_CONTENT_DIR . '/uploads/' . $sub;
        } elseif (strpos($check_uri, '/core/') === 0) {
            $sub = substr($check_uri, strlen('/core/'));
            $real_path = ABSPATH . 'wp-includes/' . $sub;
        }

        if ($real_path && file_exists($real_path) && !is_dir($real_path)) {
            // Protección contra Path Traversal (compatible con rutas Windows y Linux)
            $real_path      = realpath($real_path);
            $real_path_norm = wp_normalize_path($real_path ?: '');
            $content_norm   = wp_normalize_path(WP_CONTENT_DIR);
            $includes_norm  = wp_normalize_path(ABSPATH . 'wp-includes');
            if (!$real_path_norm || (strpos($real_path_norm, $content_norm) !== 0 && strpos($real_path_norm, $includes_norm) !== 0)) {
                return;
            }

            $ext = strtolower(pathinfo($real_path, PATHINFO_EXTENSION));
            $mimes = [
                'css'   => 'text/css',
                'js'    => 'application/javascript',
                'png'   => 'image/png',
                'jpg'   => 'image/jpeg',
                'jpeg'  => 'image/jpeg',
                'gif'   => 'image/gif',
                'svg'   => 'image/svg+xml',
                'webp'  => 'image/webp',
                'woff'  => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf'   => 'font/ttf',
                'eot'   => 'application/vnd.ms-fontobject',
            ];

            $content_type = isset($mimes[$ext]) ? $mimes[$ext] : 'application/octet-stream';

            // Cache por 30 días
            header('Content-Type: ' . $content_type);
            header('Cache-Control: public, max-age=2592000');
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 2592000) . ' GMT');
            status_header(200);

            readfile($real_path);
            exit;
        }
    }
}
