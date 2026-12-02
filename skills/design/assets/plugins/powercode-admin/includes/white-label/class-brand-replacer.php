<?php
/**
 * POWERCode Admin - Brand Replacer & White Label Engine
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Brand_Replacer {

    public static function init() {
        $self = new self();
        
        // 1. Reemplazar texto del pie de página
        add_filter('admin_footer_text', [$self, 'custom_admin_footer_text'], 999);

        // 2. Ocultar la versión de WordPress en el pie de página
        add_filter('update_footer', [$self, 'hide_wordpress_version'], 999);

        // 3. Limpiar títulos de pestañas del navegador (remover "- WordPress")
        add_filter('admin_title', [$self, 'clean_admin_title'], 999, 2);

        // 4. Limpiar widgets obsoletos del Escritorio de WordPress
        add_action('wp_dashboard_setup', [$self, 'clean_dashboard_widgets'], 999);

        // 5. Eliminar menciones a WordPress en cadenas gettext del sistema
        add_filter('gettext',  [$self, 'replace_wordpress_strings'], 99, 3);
        add_filter('ngettext', [$self, 'replace_wordpress_strings'], 99, 3);
    }

    /**
     * Pie de página personalizado
     */
    public function custom_admin_footer_text($text) {
        $settings = PowerCode_Settings::get_settings();
        if (empty($settings['white_label_enabled'])) {
            return $text;
        }

        $footer_text = !empty($settings['footer_text']) 
            ? $settings['footer_text'] 
            : 'Potenciado por la plataforma <strong>POWERCode</strong>';

        return '<span id="footer-thankyou">' . wp_kses_post($footer_text) . '</span>';
    }

    /**
     * Oculta el número de versión de WordPress del footer
     */
    public function hide_wordpress_version() {
        $settings = PowerCode_Settings::get_settings();
        return !empty($settings['white_label_enabled']) ? '' : 'WordPress';
    }

    /**
     * Reemplaza " — WordPress" en el título de la pestaña del navegador
     */
    public function clean_admin_title($admin_title, $title = '') {
        $settings = PowerCode_Settings::get_settings();
        if (empty($settings['white_label_enabled'])) {
            return $admin_title;
        }

        $brand = !empty($settings['brand_name']) ? $settings['brand_name'] : 'POWERCode';
        return str_replace([' — WordPress', ' &lsaquo; WordPress', ' &#8212; WordPress'], ' — ' . $brand, (string)$admin_title);
    }

    /**
     * Elimina widgets irrelevantes de WordPress del escritorio
     */
    public function clean_dashboard_widgets() {
        remove_action('welcome_panel', 'wp_welcome_panel');
        remove_meta_box('dashboard_primary', 'dashboard', 'side');
        remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
    }

    /**
     * Reemplaza cadenas de texto de WordPress mediante memoización estática rápida
     */
    public function replace_wordpress_strings($translated_text, $text = '', $domain = '') {
        if (!is_admin()) {
            return $translated_text;
        }

        static $cache = [];
        $cache_key = md5($translated_text);
        if (isset($cache[$cache_key])) {
            return $cache[$cache_key];
        }

        $settings = PowerCode_Settings::get_settings();
        if (empty($settings['white_label_enabled'])) {
            return $translated_text;
        }

        $brand = !empty($settings['brand_name']) ? $settings['brand_name'] : 'POWERCode';

        $replaces = [
            'Bienvenido a WordPress' => 'Bienvenido a ' . $brand,
            'Bienvenido a WordPress.' => 'Bienvenido a ' . $brand . '.',
            'Ir a la página de actualizaciones de WordPress' => 'Ir al Centro de Actualizaciones de ' . $brand,
            'Ir a la página de actualizaciones de WordPress.' => 'Ir al Centro de Actualizaciones de ' . $brand . '.',
            'actualizaciones de WordPress' => 'actualizaciones de la Plataforma',
            'Actualizaciones de WordPress' => 'Actualizaciones de la Plataforma',
            'Versión de WordPress' => 'Versión del Sistema',
            'versión de WordPress' => 'versión del Sistema',
            'directorio oficial de Plugins de WordPress' => 'directorio oficial de extensiones',
            'Plugins de WordPress' => 'Extensiones del Sistema',
            'Gracias por crear con WordPress.' => 'Gracias por utilizar ' . $brand . '.',
            'Gracias por crear con WordPress' => 'Gracias por utilizar ' . $brand,
        ];

        if (isset($replaces[$translated_text])) {
            $cache[$cache_key] = $replaces[$translated_text];
            return $cache[$cache_key];
        }

        // Pantallas de actualización: limpiar referencias residuales
        global $pagenow;
        if (in_array($pagenow, ['update-core.php', 'update.php', 'plugins.php', 'plugin-install.php', 'themes.php'])) {
            $translated_text = str_replace(
                ['actualizaciones de WordPress', 'actualización de WordPress', 'sitio de WordPress', 'de WordPress'],
                ['actualizaciones de la plataforma', 'actualización del sistema', 'sitio web', 'del sistema'],
                $translated_text
            );
        }

        $cache[$cache_key] = $translated_text;
        return $translated_text;
    }
}
