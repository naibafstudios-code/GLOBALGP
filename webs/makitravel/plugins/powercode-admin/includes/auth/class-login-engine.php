<?php
/**
 * POWERCode Admin - Unified Login Engine
 *
 * Renders modern branded authentication screen utilizing shared Design Tokens.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Login_Engine {

    public static function init() {
        $self = new self();
        add_action('login_head',       [$self, 'render_login_brand_styles'], 10050);
        add_filter('login_headerurl',  [$self, 'custom_login_headerurl']);
        add_filter('login_headertext', [$self, 'custom_login_headertext']);
        add_filter('login_message',    [$self, 'custom_login_message']);
        add_filter('login_errors',     [$self, 'custom_login_errors']);
        add_action('login_footer',     [$self, 'render_login_footer']);
    }

    /**
     * Inyecta logotipo corporativo real y tokens de color en la pantalla de login
     */
    public function render_login_brand_styles() {
        $settings   = PowerCode_Settings::get_settings();
        $brand_name = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        $logo_url   = !empty($settings['login_logo_url'])
            ? $settings['login_logo_url']
            : (!empty($settings['custom_logo_url']) ? $settings['custom_logo_url'] : ($settings['favicon_url'] ?? ''));

        $login_bg      = !empty($settings['login_bg_color']) ? $settings['login_bg_color'] : '#0f172a';
        $login_card    = !empty($settings['login_card_bg']) ? $settings['login_card_bg'] : '#1e293b';
        $bg_image      = !empty($settings['login_bg_image']) ? esc_url($settings['login_bg_image']) : '';
        $card_text     = PowerCode_Tokens::get_contrast_text($login_card);
        $card_is_light = ($card_text !== '#ffffff');
        $input_bg      = $card_is_light ? '#ffffff' : 'rgba(255, 255, 255, 0.08)';
        $input_tx      = $card_is_light ? '#0f172a' : '#f8fafc';
        $input_bd      = $card_is_light ? 'rgba(15, 23, 42, 0.18)' : 'rgba(255, 255, 255, 0.16)';
        $muted_tx      = $card_is_light ? '#475569' : '#cbd5e1';
        $canvas_text   = PowerCode_Tokens::get_contrast_text($login_bg);
        $canvas_muted  = ($canvas_text === '#ffffff') ? 'rgba(255, 255, 255, 0.78)' : 'rgba(15, 23, 42, 0.72)';
        ?>
        <style id="powercode-login-brand-styles">
            body.login {
                background-color: <?php echo esc_attr($login_bg); ?> !important;
                <?php if ($bg_image): ?>
                background-image: linear-gradient(180deg, rgba(15, 23, 42, 0.62), rgba(15, 23, 42, 0.78)), url('<?php echo $bg_image; ?>') !important;
                background-size: cover !important;
                background-position: center !important;
                <?php endif; ?>
                color: <?php echo esc_attr($canvas_text); ?> !important;
            }
            .login form {
                background: <?php echo esc_attr($login_card); ?> !important;
                border-color: <?php echo esc_attr($input_bd); ?> !important;
            }
            .login form label {
                color: <?php echo esc_attr($card_text); ?> !important;
            }
            .login form .forgetmenot label {
                color: <?php echo esc_attr($muted_tx); ?> !important;
            }
            .login form input[type="text"],
            .login form input[type="password"] {
                background: <?php echo esc_attr($input_bg); ?> !important;
                color: <?php echo esc_attr($input_tx); ?> !important;
                border-color: <?php echo esc_attr($input_bd); ?> !important;
            }
            .login .button.wp-hide-pw {
                background: transparent !important;
                border: none !important;
                color: <?php echo esc_attr($muted_tx); ?> !important;
                box-shadow: none !important;
            }
            .powercode-login-welcome-text {
                color: <?php echo esc_attr($canvas_text); ?> !important;
            }
            .login #nav a,
            .login #backtoblog a,
            .powercode-login-footer-text {
                color: <?php echo esc_attr($canvas_muted); ?> !important;
            }
            <?php if (!empty($logo_url)): ?>
            #login h1 a,
            .login h1 a {
                background-image: url('<?php echo esc_url($logo_url); ?>') !important;
                background-size: contain !important;
                background-position: center center !important;
                background-repeat: no-repeat !important;
                background-color: #fff !important;
                border-radius: 16px !important;
                width: 240px !important;
                height: 84px !important;
                padding: 10px 16px !important;
                text-indent: -9999px !important;
                overflow: hidden !important;
                display: block !important;
                box-shadow: 0 18px 40px -26px rgba(0, 0, 0, 0.8) !important;
            }

            /* El selector de idioma de WordPress no aporta nada al cliente. */
            .login .language-switcher {
                display: none !important;
            }
            <?php else: ?>
            #login h1 a,
            .login h1 a {
                background-image: none !important;
                text-indent: 0 !important;
                width: auto !important;
                height: auto !important;
                padding: 10px 18px !important;
                font-size: 20px !important;
                font-weight: 700 !important;
                letter-spacing: 0.02em !important;
                color: <?php echo esc_attr($canvas_text); ?> !important;
                text-decoration: none !important;
                display: inline-block !important;
            }
            <?php endif; ?>
        </style>
        <?php
    }

    /**
     * URL destino al hacer clic en el logo del login
     */
    public function custom_login_headerurl() {
        $settings = PowerCode_Settings::get_settings();
        return !empty($settings['login_logo_link']) ? esc_url($settings['login_logo_link']) : home_url('/');
    }

    /**
     * Texto alternativo del logo
     */
    public function custom_login_headertext() {
        $settings = PowerCode_Settings::get_settings();
        return !empty($settings['brand_name']) ? esc_attr($settings['brand_name']) : get_bloginfo('name');
    }

    /**
     * Mensaje de bienvenida / subtítulo
     */
    public function custom_login_message($message = '') {
        $settings   = PowerCode_Settings::get_settings();
        $brand_name = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        $msg        = !empty($settings['login_welcome_msg']) ? $settings['login_welcome_msg'] : sprintf('Acceso Corporativo — %s', $brand_name);
        return '<p class="powercode-login-welcome-text">' . esc_html($msg) . '</p>' . (string)$message;
    }

    /**
     * Sanitiza los errores de login para neutralizar la enumeración de usuarios
     */
    public function custom_login_errors($error) {
        return '<strong>Error de Acceso:</strong> Los datos ingresados no coinciden con ningún registro del sistema.';
    }

    /**
     * Pie de página con marca blanca en la pantalla de login
     */
    public function render_login_footer() {
        $settings = PowerCode_Settings::get_settings();
        $brand    = !empty($settings['brand_name']) ? $settings['brand_name'] : 'POWERCode';
        ?>
        <div class="powercode-login-footer-text">
            <span>&copy; <?php echo gmdate('Y'); ?> <?php echo esc_html($brand); ?>. Todos los derechos reservados.</span>
        </div>
        <?php
    }
}
