<?php
/**
 * Plugin Name: NAIBAF STUDIOS — Modo Desarrollo
 * Description: Activa o desactiva con un clic una pantalla editorial para proyectos en construcción: "Esta página está en desarrollo como proyecto de NAIBAF STUDIOS". Se adapta automáticamente al logo y paleta de colores del sitio web activo.
 * Version: 1.0.0
 * Author: NAIBAF STUDIOS
 * Text Domain: naibaf-maintenance-mode
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPLv2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

class Naibaf_Maintenance_Mode {

    const OPTION_KEY = 'naibaf_maintenance_settings';

    public static function init() {
        $self = new self();
        add_action('template_redirect', [$self, 'maybe_render_maintenance'], 1);
        add_action('admin_menu',        [$self, 'register_admin_page']);
        add_action('admin_init',        [$self, 'register_settings']);
        add_action('admin_bar_menu',    [$self, 'add_admin_bar_toggle'], 95);
        add_action('admin_post_naibaf_toggle_maintenance', [$self, 'handle_quick_toggle']);
    }

    public static function get_defaults() {
        return [
            'enabled'         => 0,
            'headline'        => 'Esta página está en desarrollo como proyecto de NAIBAF STUDIOS',
            'subtitle'        => 'Estamos preparando la experiencia digital de esta marca con arquitectura de alto rendimiento y diseño a medida.',
            'whatsapp_number' => '',
            'whatsapp_label'  => 'Consultar avance por WhatsApp',
        ];
    }

    public static function get_settings() {
        $saved = get_option(self::OPTION_KEY, []);
        if (!is_array($saved)) {
            $saved = [];
        }
        return wp_parse_args($saved, self::get_defaults());
    }

    public function register_settings() {
        register_setting('naibaf_maintenance_group', self::OPTION_KEY, [
            'sanitize_callback' => [$this, 'sanitize_settings'],
        ]);
    }

    public function sanitize_settings($input) {
        $defaults = self::get_defaults();
        if (!is_array($input)) {
            return $defaults;
        }
        return [
            'enabled'         => !empty($input['enabled']) ? 1 : 0,
            'headline'        => !empty($input['headline']) ? sanitize_text_field($input['headline']) : $defaults['headline'],
            'subtitle'        => isset($input['subtitle']) ? sanitize_textarea_field($input['subtitle']) : $defaults['subtitle'],
            'whatsapp_number' => isset($input['whatsapp_number']) ? preg_replace('/[^0-9]/', '', (string) $input['whatsapp_number']) : '',
            'whatsapp_label'  => !empty($input['whatsapp_label']) ? sanitize_text_field($input['whatsapp_label']) : $defaults['whatsapp_label'],
        ];
    }

    public function register_admin_page() {
        add_options_page(
            'Modo Desarrollo — NAIBAF STUDIOS',
            'Modo Desarrollo',
            'manage_options',
            'naibaf-maintenance-mode',
            [$this, 'render_admin_page']
        );
    }

    public function add_admin_bar_toggle($wp_admin_bar) {
        if (!current_user_can('manage_options')) {
            return;
        }
        $settings = self::get_settings();
        $active   = !empty($settings['enabled']);
        $redirect = is_admin() ? admin_url('options-general.php?page=naibaf-maintenance-mode') : home_url(add_query_arg([]));
        $toggle_url = wp_nonce_url(
            admin_url('admin-post.php?action=naibaf_toggle_maintenance&redirect_to=' . rawurlencode($redirect)),
            'naibaf_toggle_maintenance_nonce'
        );

        $dot_color = $active ? '#f59e0b' : '#10b981';
        $label     = $active ? 'En Desarrollo: ACTIVO' : 'En Desarrollo: OFF';

        $wp_admin_bar->add_node([
            'id'    => 'naibaf-maintenance-toggle',
            'title' => '<span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:8px;height:8px;border-radius:50%;background:' . esc_attr($dot_color) . ';display:inline-block;"></span>' . esc_html($label) . '</span>',
            'href'  => esc_url($toggle_url),
            'meta'  => ['title' => 'Clic para activar/desactivar pantalla "En Desarrollo — NAIBAF STUDIOS"'],
        ]);
    }

    public function handle_quick_toggle() {
        if (!current_user_can('manage_options') || !check_admin_referer('naibaf_toggle_maintenance_nonce')) {
            wp_die('Acceso denegado.', 403);
        }
        $settings            = self::get_settings();
        $settings['enabled'] = empty($settings['enabled']) ? 1 : 0;
        update_option(self::OPTION_KEY, $settings);

        $redirect = isset($_GET['redirect_to']) ? esc_url_raw(wp_unslash($_GET['redirect_to'])) : admin_url('options-general.php?page=naibaf-maintenance-mode');
        wp_safe_redirect($redirect);
        exit;
    }

    public function render_admin_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        $settings = self::get_settings();
        $active   = !empty($settings['enabled']);
        ?>
        <div class="wrap" style="max-width:760px;">
            <h1>Modo Desarrollo — NAIBAF STUDIOS</h1>
            <p>Activa o desactiva la pantalla editorial pública cuando el sitio web aún está en construcción o revisión privada.</p>

            <div style="padding:16px 20px; margin:18px 0; border-left:4px solid <?php echo $active ? '#d97706' : '#059669'; ?>; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,0.06);">
                <strong>Estado actual:</strong>
                <?php echo $active ? 'ACTIVO — Los visitantes ven la pantalla de desarrollo de NAIBAF STUDIOS.' : 'INACTIVO — El sitio web es visible al público.'; ?>
            </div>

            <form method="post" action="options.php">
                <?php settings_fields('naibaf_maintenance_group'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Activar Pantalla en Desarrollo</th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo esc_attr(self::OPTION_KEY); ?>[enabled]" value="1" <?php checked($active); ?> />
                                Mostrar pantalla "En desarrollo como proyecto de NAIBAF STUDIOS" a visitantes no autenticados
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="naibaf_headline">Titular principal</label></th>
                        <td>
                            <input id="naibaf_headline" type="text" class="large-text" name="<?php echo esc_attr(self::OPTION_KEY); ?>[headline]" value="<?php echo esc_attr($settings['headline']); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="naibaf_subtitle">Mensaje descriptivo</label></th>
                        <td>
                            <textarea id="naibaf_subtitle" rows="3" class="large-text" name="<?php echo esc_attr(self::OPTION_KEY); ?>[subtitle]"><?php echo esc_textarea($settings['subtitle']); ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="naibaf_wa_num">WhatsApp de contacto (opcional)</label></th>
                        <td>
                            <input id="naibaf_wa_num" type="text" class="regular-text" placeholder="Ej: 573001234567" name="<?php echo esc_attr(self::OPTION_KEY); ?>[whatsapp_number]" value="<?php echo esc_attr($settings['whatsapp_number']); ?>" />
                            <p class="description">Si se deja vacío, intenta leer el WhatsApp configurado del tema si existe.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Guardar configuración'); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Resolves active brand colors and logo for the under-development screen.
     */
    private function resolve_brand_context() {
        $brand_name = get_bloginfo('name');
        $primary    = '#0F1F2C';
        $accent     = '#C5A059';
        $bg         = '#0B131B';
        $logo_url   = '';
        $favicon    = get_site_icon_url(128);

        if (class_exists('PowerCode_Settings')) {
            $pc = PowerCode_Settings::get_settings();
            if (!empty($pc['brand_name']))      $brand_name = $pc['brand_name'];
            if (!empty($pc['sidebar_bg']))      $bg         = $pc['sidebar_bg'];
            if (!empty($pc['primary_color']))   $accent     = $pc['primary_color'];
            if (!empty($pc['secondary_color'])) $primary    = $pc['secondary_color'];
            if (!empty($pc['custom_logo_url'])) $logo_url   = $pc['custom_logo_url'];
            if (!empty($pc['favicon_url']))     $favicon    = $pc['favicon_url'];
        }

        $brand_cfg = apply_filters('powercode_website_brand_config', []);
        if (is_array($brand_cfg)) {
            if (!empty($brand_cfg['sidebar_bg']))    $bg       = $brand_cfg['sidebar_bg'];
            if (!empty($brand_cfg['primary_color'])) $accent   = $brand_cfg['primary_color'];
            if (!empty($brand_cfg['logo_url']))      $logo_url = $brand_cfg['logo_url'];
            if (!empty($brand_cfg['favicon_url']))   $favicon  = $brand_cfg['favicon_url'];
        }

        if (empty($logo_url)) {
            $logo_id = (int) get_theme_mod('custom_logo');
            if ($logo_id > 0) {
                $logo_url = (string) wp_get_attachment_image_url($logo_id, 'full');
            }
        }

        return [
            'brand_name' => $brand_name,
            'primary'    => $primary,
            'accent'     => $accent,
            'bg'         => $bg,
            'logo_url'   => $logo_url,
            'favicon'    => $favicon,
        ];
    }

    public function maybe_render_maintenance() {
        if (is_admin() || is_user_logged_in() || (defined('WP_CLI') && WP_CLI) || wp_doing_ajax() || wp_doing_cron()) {
            return;
        }

        $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
        if (strpos($uri, 'wp-login.php') !== false || strpos($uri, 'pc-admin') !== false || strpos($uri, 'wp-json') !== false) {
            return;
        }

        $settings = self::get_settings();
        if (empty($settings['enabled'])) {
            return;
        }

        $brand = $this->resolve_brand_context();
        $wa_num = $settings['whatsapp_number'];
        if (empty($wa_num)) {
            $wa_opt = get_option('naibaf_whatsapp_settings', []);
            if (is_array($wa_opt) && !empty($wa_opt['phone'])) {
                $wa_num = preg_replace('/[^0-9]/', '', (string) $wa_opt['phone']);
            }
        }

        status_header(503);
        header('Retry-After: 3600');
        header('X-Robots-Tag: noindex, nofollow');
        nocache_headers();
        ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title><?php echo esc_html($brand['brand_name']); ?> — Proyecto en Desarrollo | NAIBAF STUDIOS</title>
    <?php if (!empty($brand['favicon'])): ?>
    <link rel="icon" href="<?php echo esc_url($brand['favicon']); ?>" />
    <?php endif; ?>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body {
            background-color: <?php echo esc_attr($brand['bg']); ?>;
            color: #F4F5F7;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Inter, Roboto, sans-serif;
            display: grid;
            grid-template-rows: 1fr auto;
            min-height: 100vh;
            line-height: 1.6;
            padding: 32px 24px;
            background-image:
                linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 64px 64px;
        }
        .nm-stage {
            max-width: 780px;
            width: 100%;
            margin: auto;
            border-top: 2px solid <?php echo esc_attr($brand['accent']); ?>;
            padding-top: 40px;
        }
        .nm-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 48px;
        }
        .nm-logo {
            max-height: 52px;
            width: auto;
            object-fit: contain;
        }
        .nm-brand-word {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #FFFFFF;
        }
        .nm-kicker {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: <?php echo esc_attr($brand['accent']); ?>;
            margin-bottom: 18px;
        }
        .nm-headline {
            font-size: clamp(28px, 4.4vw, 48px);
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            margin-bottom: 20px;
        }
        .nm-subtitle {
            font-size: 17px;
            color: rgba(244, 245, 247, 0.78);
            max-width: 60ch;
            margin-bottom: 36px;
        }
        .nm-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }
        .nm-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 24px;
            background-color: <?php echo esc_attr($brand['accent']); ?>;
            color: #0B131B;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            border-radius: 4px;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .nm-btn:hover { opacity: 0.92; transform: translateY(-1px); }
        .nm-link-admin {
            color: rgba(244, 245, 247, 0.65);
            font-size: 13px;
            text-decoration: none;
            border-bottom: 1px solid rgba(244, 245, 247, 0.24);
            padding-bottom: 2px;
        }
        .nm-link-admin:hover { color: #FFFFFF; border-color: #FFFFFF; }
        .nm-footer {
            max-width: 780px;
            width: 100%;
            margin: 40px auto 0;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: rgba(244, 245, 247, 0.55);
        }
    </style>
</head>
<body>
    <main class="nm-stage">
        <div class="nm-top">
            <?php if (!empty($brand['logo_url'])): ?>
                <img class="nm-logo" src="<?php echo esc_url($brand['logo_url']); ?>" alt="<?php echo esc_attr($brand['brand_name']); ?>" />
            <?php else: ?>
                <span class="nm-brand-word"><?php echo esc_html($brand['brand_name']); ?></span>
            <?php endif; ?>
            <span class="nm-brand-word" style="opacity:0.65;">NAIBAF STUDIOS</span>
        </div>

        <p class="nm-kicker">Construcción Digital Activa · <?php echo esc_html($brand['brand_name']); ?></p>
        <h1 class="nm-headline"><?php echo esc_html($settings['headline']); ?></h1>
        <p class="nm-subtitle"><?php echo esc_html($settings['subtitle']); ?></p>

        <div class="nm-actions">
            <?php if (!empty($wa_num)): ?>
                <a class="nm-btn" href="<?php echo esc_url('https://wa.me/' . $wa_num . '?text=' . rawurlencode('Hola, me gustaría información sobre el proyecto web de ' . $brand['brand_name'])); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html($settings['whatsapp_label']); ?>
                </a>
            <?php endif; ?>
            <a class="nm-link-admin" href="<?php echo esc_url(wp_login_url()); ?>">Acceso de equipo autorizado</a>
        </div>
    </main>

    <footer class="nm-footer">
        <span>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html($brand['brand_name']); ?></span>
        <span>Esta página web es un desarrollo de NAIBAF STUDIOS</span>
    </footer>
</body>
</html>
        <?php
        exit;
    }
}

Naibaf_Maintenance_Mode::init();
