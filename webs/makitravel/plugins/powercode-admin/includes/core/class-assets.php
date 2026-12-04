<?php
/**
 * POWERCode Admin - Intelligent Assets Enqueuer
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Assets {

    public static function init() {
        $self = new self();
        add_action('admin_enqueue_scripts', [$self, 'enqueue_admin_assets'], 99);
        add_action('wp_enqueue_scripts',    [$self, 'enqueue_frontend_toolbar_assets'], 99);
        add_action('login_enqueue_scripts', [$self, 'enqueue_login_assets'], 99);
    }

    /**
     * Encola assets en el panel administrativo
     */
    public function enqueue_admin_assets($hook) {
        $settings = PowerCode_Settings::get_settings();
        $ver = (defined('WP_DEBUG') && WP_DEBUG) ? time() : POWERCODE_VERSION;

        // 1. Font Awesome 6 (Vector Icons)
        wp_enqueue_style(
            'powercode-font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
            [],
            '6.5.1'
        );

        // 2. Tokens de diseño (CSS Custom Properties)
        wp_enqueue_style(
            'powercode-tokens',
            POWERCODE_URL . 'assets/css/powercode-tokens.css',
            ['powercode-font-awesome'],
            $ver
        );

        // 3. Estilos globales del panel administrativo
        wp_enqueue_style(
            'powercode-admin',
            POWERCODE_URL . 'assets/css/powercode-admin.css',
            ['powercode-tokens'],
            $ver
        );

        // 4. Paleta de comandos (Ctrl+K) si está habilitada
        if (!empty($settings['enable_ctrl_k'])) {
            wp_enqueue_style(
                'powercode-command-palette',
                POWERCODE_URL . 'assets/css/command-palette.css',
                ['powercode-tokens'],
                $ver
            );

            wp_enqueue_script(
                'powercode-command-palette',
                POWERCODE_URL . 'assets/js/command-palette.js',
                [],
                $ver,
                true
            );
        }

        // 5. JavaScript Core y UX
        wp_enqueue_script(
            'powercode-core',
            POWERCODE_URL . 'assets/js/powercode-core.js',
            [],
            $ver,
            true
        );

        wp_localize_script('powercode-core', 'powerCodeData', [
            'ajaxUrl'   => admin_url('admin-ajax.php'),
            'nonce'     => wp_create_nonce(PowerCode_Settings::NONCE_ACTION),
            'themeMode' => PowerCode_Settings::get_current_user_theme(),
            'brandName' => esc_html($settings['brand_name']),
            'enableUX'  => !empty($settings['enable_smooth_transitions']),
            'enableTopLoader' => !empty($settings['enable_top_loader']),
        ]);

        // 6. Pantalla específica de ajustes de POWERCode (Theme Builder y Roles)
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        $is_powercode_screen = ($hook === 'toplevel_page_powercode-settings') || 
                               (isset($_GET['page']) && in_array($_GET['page'], ['powercode-settings', 'powercode-roles'])) || 
                               ($screen && (strpos($screen->id, 'powercode-settings') !== false || strpos($screen->id, 'powercode-roles') !== false));

        if ($is_powercode_screen) {
            wp_enqueue_media();
            wp_enqueue_style(
                'powercode-builder',
                POWERCODE_URL . 'assets/css/theme-builder.css',
                ['powercode-admin'],
                $ver
            );
            wp_enqueue_script(
                'powercode-builder',
                POWERCODE_URL . 'assets/js/theme-builder.js',
                ['powercode-core'],
                $ver,
                true
            );
            wp_localize_script('powercode-builder', 'powerCodeBuilder', [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce(PowerCode_Settings::NONCE_ACTION),
                'presets' => PowerCode_Theme_Builder::get_presets(),
                'fonts'   => PowerCode_Theme_Builder::get_fonts(),
            ]);
        }
    }

    /**
     * Encola barra superior en el frontend para usuarios con admin bar
     */
    public function enqueue_frontend_toolbar_assets() {
        if (is_user_logged_in() && is_admin_bar_showing()) {
            $ver = (defined('WP_DEBUG') && WP_DEBUG) ? time() : POWERCODE_VERSION;

            if (!wp_style_is('powercode-font-awesome', 'enqueued') && !wp_style_is('font-awesome', 'enqueued')) {
                wp_enqueue_style(
                    'powercode-font-awesome',
                    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
                    [],
                    '6.5.1'
                );
            }

            wp_enqueue_style(
                'powercode-tokens',
                POWERCODE_URL . 'assets/css/powercode-tokens.css',
                ['powercode-font-awesome'],
                $ver
            );

            wp_enqueue_style(
                'powercode-admin-bar',
                POWERCODE_URL . 'assets/css/admin-bar.css',
                ['powercode-tokens'],
                $ver
            );
        }
    }

    /**
     * Encola assets en la pantalla de login (/pc-admin o wp-login.php)
     */
    public function enqueue_login_assets() {
        $ver = (defined('WP_DEBUG') && WP_DEBUG) ? time() : POWERCODE_VERSION;

        wp_enqueue_style(
            'powercode-font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
            [],
            '6.5.1'
        );

        wp_enqueue_style(
            'powercode-tokens',
            POWERCODE_URL . 'assets/css/powercode-tokens.css',
            ['powercode-font-awesome'],
            $ver
        );

        wp_enqueue_style(
            'powercode-login',
            POWERCODE_URL . 'assets/css/powercode-login.css',
            ['powercode-tokens'],
            $ver
        );

        wp_enqueue_script(
            'powercode-login',
            POWERCODE_URL . 'assets/js/login-theme.js',
            [],
            $ver,
            true
        );
    }
}
