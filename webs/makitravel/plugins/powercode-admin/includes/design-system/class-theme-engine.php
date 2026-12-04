<?php
/**
 * POWERCode Admin - Theme Engine
 *
 * Injects dynamic tokens, handles theme modes (dark/light/hybrid) and prevents FOUC.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Theme_Engine {

    public static function init() {
        $self = new self();
        add_action('admin_head',      [$self, 'inject_header_styles'], 9999);
        add_action('login_head',      [$self, 'inject_header_styles'], 9999);
        add_action('wp_head',         [$self, 'inject_frontend_toolbar_styles']);
        add_filter('admin_body_class', [$self, 'filter_admin_body_classes']);
    }

    /**
     * Inyecta variables dinámicas y script anti-parpadeo (FOUC)
     */
    public function inject_header_styles() {
        $theme_mode = PowerCode_Settings::get_current_user_theme();
        $font_key   = PowerCode_Settings::get('panel_font', 'system');
        $fonts      = PowerCode_Theme_Builder::get_fonts();

        // Cargar fuente remota si no es la del sistema
        if (isset($fonts[$font_key]['url'])) {
            echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
            echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
            echo '<link rel="stylesheet" href="' . esc_url($fonts[$font_key]['url']) . '" id="powercode-font-css" />' . "\n";
        }
        ?>
        <script>
            (function() {
                var storedTheme = localStorage.getItem('powercode_theme_mode');
                var activeTheme = storedTheme || '<?php echo esc_js($theme_mode); ?>';
                document.documentElement.setAttribute('data-powercode-theme', activeTheme);
                document.documentElement.setAttribute('data-naibaf-theme', activeTheme);
            })();
        </script>
        <style id="powercode-dynamic-tokens">
            <?php echo PowerCode_Tokens::generate_css_variables(); ?>
        </style>
        <?php
    }

    /**
     * Inyecta estilos mínimos para el toolbar en frontend
     */
    public function inject_frontend_toolbar_styles() {
        if (is_user_logged_in() && is_admin_bar_showing()) {
            ?>
            <style id="powercode-frontend-toolbar-tokens">
                <?php echo PowerCode_Tokens::generate_css_variables(true); ?>
            </style>
            <?php
        }
    }

    /**
     * Agrega clases descriptivas al <body> de administración
     */
    public function filter_admin_body_classes($classes) {
        $theme_mode = PowerCode_Settings::get_current_user_theme();
        $density    = PowerCode_Settings::get('sidebar_density', 'normal');

        $classes .= ' powercode-admin-theme';
        $classes .= ' powercode-' . sanitize_html_class($theme_mode) . '-theme';
        $classes .= ' powercode-density-' . sanitize_html_class($density);

        // Retrocompatibilidad
        $classes .= ' naibaf-admin-theme';

        return $classes;
    }
}
