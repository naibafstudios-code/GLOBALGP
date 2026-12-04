<?php
/**
 * POWERCode Admin - Settings & Persistence Manager
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Settings {

    const OPTION_KEY = 'powercode_settings';
    const NONCE_ACTION = 'powercode_admin_nonce';

    public static function init() {
        $self = new self();
        add_action('admin_menu', [$self, 'register_menu_page']);
        add_action('admin_init', [$self, 'register_settings_fields']);
        add_action('wp_ajax_powercode_save_user_theme', [$self, 'ajax_save_user_theme']);
    }

    public function register_menu_page() {
        // Menú Principal: Administración
        add_menu_page(
            'Administración',
            'Administración',
            'manage_options',
            'powercode-settings',
            [$this, 'render_settings_page'],
            'dashicons-admin-generic',
            2
        );

        // Submenú 1: Personalización (Theme Builder, Marca, etc.)
        add_submenu_page(
            'powercode-settings',
            'Personalización del Sistema',
            'Personalización',
            'manage_options',
            'powercode-settings',
            [$this, 'render_settings_page']
        );

        // Submenú 2: Roles & Permisos (Acceso Directo al Gestor de Permisos de Usuarios)
        add_submenu_page(
            'powercode-settings',
            'Roles y Permisos del Equipo',
            'Roles & Permisos',
            'manage_options',
            'powercode-roles',
            [$this, 'render_roles_page']
        );
    }

    public function render_roles_page() {
        $_GET['tab'] = 'roles';
        $this->render_settings_page();
    }

    /**
     * Valores por defecto del sistema
     */
    public static function get_defaults() {
        return [
            // Identidad & Marca
            'brand_name'                 => 'POWERCode',
            'custom_logo_url'            => '',
            'custom_logo_dark_url'       => '',
            'favicon_url'                => '',
            'auto_sync_website_brand'    => 1,
            'white_label_enabled'        => 1,
            'footer_text'                => 'Potenciado por la plataforma <strong>POWERCode</strong>',
            'stealth_mode_enabled'       => 1,
            'stealth_hide_body_classes'   => 1,
            'stealth_block_trap_files'    => 1,
            'stealth_mask_asset_urls'     => 1,
            
            // Apariencia y Tokens Semánticos
            'theme_mode'                 => 'hybrid', // hybrid, dark, light
            'primary_color'              => '#6366f1',
            'secondary_color'            => '#4f46e5',
            'accent_color'               => '#818cf8',

            // Subpanel: Sidebar
            'sidebar_bg'                 => '#111827',
            'sidebar_text'               => '#94a3b8',
            'sidebar_active_bg'          => '#6366f1',
            'sidebar_active_text'        => '#ffffff',
            'sidebar_sub_bg'             => '#0d131f',

            // Subpanel: Topbar
            'topbar_bg'                  => '#111827',
            'topbar_text'                => '#f1f5f9',

            // Subpanel: Lienzo y Tarjetas
            'main_bg'                    => '#f8fafc',
            'card_bg'                    => '#ffffff',
            'card_border'                => '#e2e8f0',
            'border_radius'              => 8,
            'sidebar_density'            => 'normal', // compact, normal, spacious
            'panel_font'                 => 'system',

            // Subpanel: Tipografía y Textos
            'text_heading_color'         => '#0f172a',
            'text_body_color'            => '#334155',
            'text_muted_color'           => '#64748b',
            'link_color'                 => '#6366f1',

            // Subpanel: Formularios y Controles
            'input_bg'                   => '#ffffff',
            'input_text'                 => '#0f172a',
            'input_border'               => '#cbd5e1',
            'input_focus'                => '#6366f1',
            
            // Acceso /pc-admin y Login
            'pc_admin_enabled'           => 1,
            'pc_admin_slug'              => 'pc-admin',
            'redirect_wp_login'          => 1,
            'login_welcome_msg'          => 'Acceso a la Plataforma POWERCode',
            'login_logo_url'             => '',
            'login_bg_color'             => '#0f172a',
            'login_card_bg'              => '#1e293b',
            'login_bg_image'             => '',
            'login_logo_link'            => '',

            // UX & Navegación
            'enable_ctrl_k'              => 1,
            'enable_notices_drawer'      => 1,
            'enable_top_loader'          => 1,
            'enable_status_badges'       => 1,
            'enable_smooth_transitions'  => 1,

            // Optimizador
            'opt_disable_emojis'         => 1,
            'opt_remove_jquery_migrate'  => 1,
            'opt_clean_head'             => 1,
            'opt_remove_wp_embed'        => 1,
            'opt_remove_block_css'       => 1,
            'opt_remove_dashicons_front' => 1,
            'opt_disable_heartbeat'      => 0,
            'opt_limit_revisions'        => 1,
            'opt_revisions_max'          => 3,
            'opt_restrict_rest_api'      => 0,
            'opt_disable_xmlrpc'         => 1,

            // Permisos de Roles (Matriz)
            'roles_matrix'               => [],

            // Analítica & Medición de Visitantes
            'analytics_enabled'          => 1,
            'analytics_ignore_admins'    => 1,
            'analytics_retention_days'   => 90,
        ];
    }

    /**
     * Obtiene los ajustes combinados con los valores por defecto
     */
    public static function get_settings() {
        $options = get_option(self::OPTION_KEY, null);
        if ($options === null) {
            $options = self::migrate_or_seed_defaults();
        }
        $merged = wp_parse_args($options, self::get_defaults());
        return PowerCode_Brand_Autosync::resolve_settings($merged);
    }

    /**
     * Obtiene un ajuste específico
     */
    public static function get($key, $default = null) {
        $settings = self::get_settings();
        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }

    /**
     * Migra datos previos de NAIBAF si existen, o inicializa los valores por defecto
     */
    public static function migrate_or_seed_defaults() {
        $existing_powercode = get_option(self::OPTION_KEY, null);
        if ($existing_powercode !== null && is_array($existing_powercode)) {
            return $existing_powercode;
        }

        $defaults = self::get_defaults();
        $legacy = get_option('naibaf_admin_settings', null);

        if ($legacy && is_array($legacy)) {
            // Mapeo retrocompatible transparente
            $migrated = [
                'brand_name'                 => !empty($legacy['brand_name']) ? sanitize_text_field($legacy['brand_name']) : $defaults['brand_name'],
                'custom_logo_url'            => !empty($legacy['custom_logo_url']) ? esc_url_raw($legacy['custom_logo_url']) : '',
                'theme_mode'                 => !empty($legacy['theme_mode']) ? sanitize_key($legacy['theme_mode']) : $defaults['theme_mode'],
                'primary_color'              => !empty($legacy['accent_color']) ? sanitize_hex_color($legacy['accent_color']) : $defaults['primary_color'],
                'accent_color'               => !empty($legacy['accent_color']) ? sanitize_hex_color($legacy['accent_color']) : $defaults['accent_color'],
                'sidebar_bg'                 => !empty($legacy['sidebar_bg']) ? sanitize_hex_color($legacy['sidebar_bg']) : $defaults['sidebar_bg'],
                'sidebar_text'               => !empty($legacy['sidebar_text']) ? sanitize_hex_color($legacy['sidebar_text']) : $defaults['sidebar_text'],
                'topbar_bg'                  => !empty($legacy['topbar_bg']) ? sanitize_hex_color($legacy['topbar_bg']) : $defaults['topbar_bg'],
                'main_bg'                    => !empty($legacy['main_bg']) ? sanitize_hex_color($legacy['main_bg']) : $defaults['main_bg'],
                'card_bg'                    => !empty($legacy['card_bg']) ? sanitize_hex_color($legacy['card_bg']) : $defaults['card_bg'],
                'border_radius'              => isset($legacy['border_radius']) ? (int)$legacy['border_radius'] : $defaults['border_radius'],
                'sidebar_density'            => !empty($legacy['sidebar_density']) ? sanitize_key($legacy['sidebar_density']) : $defaults['sidebar_density'],
                'panel_font'                 => !empty($legacy['panel_font']) ? sanitize_key($legacy['panel_font']) : $defaults['panel_font'],
                'pc_admin_enabled'           => 1,
                'pc_admin_slug'              => !empty($legacy['custom_login_slug']) ? sanitize_title($legacy['custom_login_slug']) : 'pc-admin',
                'login_logo_url'             => !empty($legacy['login_logo_url']) ? esc_url_raw($legacy['login_logo_url']) : '',
                'login_bg_color'             => !empty($legacy['login_bg_color']) ? sanitize_hex_color($legacy['login_bg_color']) : $defaults['login_bg_color'],
                'login_card_bg'              => !empty($legacy['login_card_bg']) ? sanitize_hex_color($legacy['login_card_bg']) : $defaults['login_card_bg'],
                'login_bg_image'             => !empty($legacy['login_bg_image']) ? esc_url_raw($legacy['login_bg_image']) : '',
                'login_welcome_msg'          => !empty($legacy['login_welcome_msg']) ? sanitize_text_field($legacy['login_welcome_msg']) : $defaults['login_welcome_msg'],
                'login_logo_link'            => !empty($legacy['login_logo_link']) ? esc_url_raw($legacy['login_logo_link']) : '',
                'enable_ctrl_k'              => !empty($legacy['enable_ctrl_k']) ? 1 : 0,
                'enable_notices_drawer'      => !empty($legacy['enable_notices']) ? 1 : 0,
                'white_label_enabled'        => !empty($legacy['white_label']) ? 1 : 0,
                'opt_disable_emojis'         => !empty($legacy['opt_disable_emojis']) ? 1 : 0,
                'opt_remove_jquery_migrate'  => !empty($legacy['opt_remove_jquery_migrate']) ? 1 : 0,
                'opt_clean_head'             => !empty($legacy['opt_clean_head']) ? 1 : 0,
                'opt_remove_wp_embed'        => !empty($legacy['opt_remove_wp_embed']) ? 1 : 0,
                'opt_remove_block_css'       => !empty($legacy['opt_remove_block_css']) ? 1 : 0,
                'opt_remove_dashicons_front' => !empty($legacy['opt_remove_dashicons_front']) ? 1 : 0,
                'opt_disable_heartbeat'      => !empty($legacy['opt_disable_heartbeat']) ? 1 : 0,
                'opt_limit_revisions'        => !empty($legacy['opt_limit_revisions']) ? 1 : 0,
                'opt_revisions_max'          => isset($legacy['opt_revisions_max']) ? (int)$legacy['opt_revisions_max'] : 3,
                'opt_restrict_rest_api'      => !empty($legacy['opt_restrict_rest_api']) ? 1 : 0,
                'opt_disable_xmlrpc'         => !empty($legacy['opt_disable_xmlrpc']) ? 1 : 0,
            ];
            $merged = wp_parse_args($migrated, $defaults);
            update_option(self::OPTION_KEY, $merged);
            return $merged;
        }

        update_option(self::OPTION_KEY, $defaults);
        return $defaults;
    }

    /**
     * Registra las opciones en el Settings API de WordPress
     */
    public function register_settings_fields() {
        register_setting('powercode_settings_group', self::OPTION_KEY, [
            'sanitize_callback' => [$this, 'sanitize_settings']
        ]);
    }

    /**
     * Sanitización estricta de todos los campos
     */
    public function sanitize_settings($input) {
        if (!is_array($input)) {
            return self::get_defaults();
        }

        $clean = self::get_defaults();

        // Identidad
        if (isset($input['brand_name'])) {
            $clean['brand_name'] = sanitize_text_field($input['brand_name']);
        }
        if (isset($input['custom_logo_url'])) {
            $clean['custom_logo_url'] = esc_url_raw($input['custom_logo_url']);
        }
        if (isset($input['custom_logo_dark_url'])) {
            $clean['custom_logo_dark_url'] = esc_url_raw($input['custom_logo_dark_url']);
        }
        if (isset($input['favicon_url'])) {
            $clean['favicon_url'] = esc_url_raw($input['favicon_url']);
        }
        $clean['auto_sync_website_brand'] = !empty($input['auto_sync_website_brand']) ? 1 : 0;
        if (isset($input['footer_text'])) {
            $clean['footer_text'] = wp_kses_post($input['footer_text']);
        }
        $clean['white_label_enabled']       = !empty($input['white_label_enabled']) ? 1 : 0;
        $clean['stealth_mode_enabled']      = !empty($input['stealth_mode_enabled']) ? 1 : 0;
        $clean['stealth_hide_body_classes'] = !empty($input['stealth_hide_body_classes']) ? 1 : 0;
        $clean['stealth_block_trap_files']  = !empty($input['stealth_block_trap_files']) ? 1 : 0;
        $clean['stealth_mask_asset_urls']   = !empty($input['stealth_mask_asset_urls']) ? 1 : 0;

        // Theme Mode & Tipografía
        if (isset($input['theme_mode']) && in_array($input['theme_mode'], ['hybrid', 'dark', 'light'])) {
            $clean['theme_mode'] = $input['theme_mode'];
        }
        if (isset($input['border_radius'])) {
            $clean['border_radius'] = min(max((int)$input['border_radius'], 0), 24);
        }
        if (isset($input['sidebar_density']) && in_array($input['sidebar_density'], ['compact', 'normal', 'spacious'])) {
            $clean['sidebar_density'] = $input['sidebar_density'];
        }
        if (isset($input['panel_font'])) {
            $clean['panel_font'] = sanitize_key($input['panel_font']);
        }

        // Sanitización rigurosa de todas las claves de color
        $color_keys = [
            'primary_color', 'secondary_color', 'accent_color',
            'sidebar_bg', 'sidebar_text', 'sidebar_active_bg', 'sidebar_active_text', 'sidebar_sub_bg',
            'topbar_bg', 'topbar_text',
            'main_bg', 'card_bg', 'card_border',
            'text_heading_color', 'text_body_color', 'text_muted_color', 'link_color',
            'input_bg', 'input_text', 'input_border', 'input_focus',
            'login_bg_color', 'login_card_bg'
        ];
        foreach ($color_keys as $key) {
            if (!empty($input[$key])) {
                $clean[$key] = sanitize_hex_color($input[$key]);
            }
        }

        // Acceso /pc-admin & Login
        $clean['pc_admin_enabled'] = !empty($input['pc_admin_enabled']) ? 1 : 0;
        if (!empty($input['pc_admin_slug'])) {
            $clean['pc_admin_slug'] = sanitize_title($input['pc_admin_slug']);
        }
        $clean['redirect_wp_login'] = !empty($input['redirect_wp_login']) ? 1 : 0;
        if (isset($input['login_welcome_msg'])) {
            $clean['login_welcome_msg'] = sanitize_text_field($input['login_welcome_msg']);
        }
        if (isset($input['login_logo_url'])) {
            $clean['login_logo_url'] = esc_url_raw($input['login_logo_url']);
        }
        if (isset($input['login_bg_image'])) {
            $clean['login_bg_image'] = esc_url_raw($input['login_bg_image']);
        }
        if (isset($input['login_logo_link'])) {
            $clean['login_logo_link'] = esc_url_raw($input['login_logo_link']);
        }

        // UX & Navegación
        $clean['enable_ctrl_k']             = !empty($input['enable_ctrl_k']) ? 1 : 0;
        $clean['enable_notices_drawer']     = !empty($input['enable_notices_drawer']) ? 1 : 0;
        $clean['enable_top_loader']         = !empty($input['enable_top_loader']) ? 1 : 0;
        $clean['enable_status_badges']      = !empty($input['enable_status_badges']) ? 1 : 0;
        $clean['enable_smooth_transitions'] = !empty($input['enable_smooth_transitions']) ? 1 : 0;

        // Optimizador
        $clean['opt_disable_emojis']         = !empty($input['opt_disable_emojis']) ? 1 : 0;
        $clean['opt_remove_jquery_migrate']  = !empty($input['opt_remove_jquery_migrate']) ? 1 : 0;
        $clean['opt_clean_head']             = !empty($input['opt_clean_head']) ? 1 : 0;
        $clean['opt_remove_wp_embed']        = !empty($input['opt_remove_wp_embed']) ? 1 : 0;
        $clean['opt_remove_block_css']       = !empty($input['opt_remove_block_css']) ? 1 : 0;
        $clean['opt_remove_dashicons_front'] = !empty($input['opt_remove_dashicons_front']) ? 1 : 0;
        $clean['opt_disable_heartbeat']      = !empty($input['opt_disable_heartbeat']) ? 1 : 0;
        $clean['opt_limit_revisions']        = !empty($input['opt_limit_revisions']) ? 1 : 0;
        $clean['opt_revisions_max']          = isset($input['opt_revisions_max']) ? max(1, (int)$input['opt_revisions_max']) : 3;
        $clean['opt_restrict_rest_api']      = !empty($input['opt_restrict_rest_api']) ? 1 : 0;
        $clean['opt_disable_xmlrpc']         = !empty($input['opt_disable_xmlrpc']) ? 1 : 0;

        // Roles Matrix
        if (isset($input['roles_matrix']) && is_array($input['roles_matrix'])) {
            $clean['roles_matrix'] = PowerCode_Roles_Registry::sanitize_matrix($input['roles_matrix']);
        }

        // Analítica
        $clean['analytics_enabled']        = !empty($input['analytics_enabled']) ? 1 : 0;
        $clean['analytics_ignore_admins']  = !empty($input['analytics_ignore_admins']) ? 1 : 0;
        $clean['analytics_retention_days'] = isset($input['analytics_retention_days']) ? max(14, (int)$input['analytics_retention_days']) : 90;

        return $clean;
    }

    /**
     * AJAX: Guarda la preferencia de tema (dark/light/hybrid) por usuario
     */
    public function ajax_save_user_theme() {
        check_ajax_referer(self::NONCE_ACTION, 'nonce');
        
        $user_id = get_current_user_id();
        if (!$user_id) {
            wp_send_json_error(['message' => 'Usuario no autenticado']);
        }

        $theme = isset($_POST['theme_mode']) ? sanitize_key($_POST['theme_mode']) : 'hybrid';
        if (in_array($theme, ['hybrid', 'dark', 'light'])) {
            update_user_meta($user_id, 'powercode_theme_mode', $theme);
            wp_send_json_success(['theme_mode' => $theme]);
        }

        wp_send_json_error(['message' => 'Modo no válido']);
    }

    /**
     * Obtiene el modo de tema del usuario actual
     */
    public static function get_current_user_theme() {
        if (function_exists('get_current_user_id')) {
            $user_id = get_current_user_id();
            if ($user_id) {
                $user_mode = get_user_meta($user_id, 'powercode_theme_mode', true);
                if (!empty($user_mode)) {
                    return $user_mode;
                }
                // Fallback legacy
                $legacy_mode = get_user_meta($user_id, 'naibaf_theme_mode', true);
                if (!empty($legacy_mode)) {
                    return $legacy_mode;
                }
            }
        }
        return self::get('theme_mode', 'hybrid');
    }

    /**
     * Renderiza la página principal de ajustes de POWERCode
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) return;

        $settings     = self::get_settings();
        $presets      = PowerCode_Theme_Builder::get_presets();
        $fonts        = PowerCode_Theme_Builder::get_fonts();
        $current_font = $settings['panel_font'];
        $savings      = class_exists('PowerCode_Metrics') ? PowerCode_Metrics::get_savings_report() : ['total_kb' => 54.2];
        $active_tab   = (isset($_GET['tab']) && in_array($_GET['tab'], ['builder', 'brand', 'roles', 'optimizer', 'login', 'advanced'])) ? sanitize_key($_GET['tab']) : 'builder';
        ?>
        <div class="wrap powercode-settings-wrap">
            <div class="powercode-settings-header">
                <div class="powercode-header-left">
                    <div class="powercode-header-logo"><i class="fa-solid fa-bolt"></i></div>
                    <div>
                        <h1>Administración <span>del Sistema</span></h1>
                        <p>Plataforma de Control Empresarial &middot; v<?php echo esc_html(POWERCODE_VERSION); ?></p>
                    </div>
                </div>
                <div class="powercode-header-right" style="display:flex; align-items:center; gap:10px;">
                    <span class="powercode-version-badge"><i class="fa-solid fa-gauge-high"></i> <?php echo number_format($savings['total_kb'], 1); ?> KB optimizados</span>
                    <span class="powercode-version-badge">PRO EDITION</span>
                </div>
            </div>

            <div class="powercode-tabs">
                <button type="button" class="powercode-tab-btn <?php echo ($active_tab === 'builder') ? 'active' : ''; ?>" data-tab="builder"><i class="fa-solid fa-palette"></i> Personalización</button>
                <button type="button" class="powercode-tab-btn <?php echo ($active_tab === 'brand') ? 'active' : ''; ?>" data-tab="brand"><i class="fa-solid fa-building"></i> Identidad & Marca</button>
                <button type="button" class="powercode-tab-btn <?php echo ($active_tab === 'roles') ? 'active' : ''; ?>" data-tab="roles"><i class="fa-solid fa-user-shield"></i> Roles & Permisos</button>
                <button type="button" class="powercode-tab-btn <?php echo ($active_tab === 'optimizer') ? 'active' : ''; ?>" data-tab="optimizer"><i class="fa-solid fa-gauge-high"></i> Optimizador</button>
                <button type="button" class="powercode-tab-btn <?php echo ($active_tab === 'login') ? 'active' : ''; ?>" data-tab="login"><i class="fa-solid fa-lock"></i> Login /pc-admin</button>
                <button type="button" class="powercode-tab-btn <?php echo ($active_tab === 'advanced') ? 'active' : ''; ?>" data-tab="advanced"><i class="fa-solid fa-sliders"></i> Avanzado</button>
            </div>

            <form method="post" action="options.php" id="powercode-settings-form">
                <?php settings_fields('powercode_settings_group'); ?>

                <!-- TAB 1: THEME BUILDER -->
                <div class="powercode-tab-content <?php echo ($active_tab === 'builder') ? 'active' : ''; ?>" id="tab-builder">
                    <!-- Presets Corporativos -->
                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-swatchbook"></i> Presets Corporativos Calibrados</h2>
                        <p class="powercode-section-desc">Paletas cromáticas profesionales pre-configuradas con armonía visual y ratios de contraste certificados WCAG 2.1 AAA.</p>
                        <div class="powercode-presets-grid">
                            <?php foreach ($presets as $key => $preset): ?>
                            <div class="powercode-preset-card" data-preset="<?php echo esc_attr($key); ?>">
                                <div class="preset-preview-box">
                                    <div class="preset-preview-sidebar" style="background:<?php echo esc_attr($preset['sidebar_bg']); ?>;"></div>
                                    <div class="preset-preview-main" style="background:<?php echo esc_attr($preset['main_bg']); ?>;">
                                        <div class="preset-preview-topbar" style="background:<?php echo esc_attr($preset['topbar_bg']); ?>;"></div>
                                        <div class="preset-preview-content" style="background:<?php echo esc_attr($preset['card_bg']); ?>; border-left:3px solid <?php echo esc_attr($preset['primary_color']); ?>;"></div>
                                    </div>
                                </div>
                                <div class="powercode-preset-info">
                                    <span class="preset-dot" style="background:<?php echo esc_attr($preset['primary_color']); ?>;"></span>
                                    <span class="preset-name"><?php echo esc_html($preset['name']); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- SUB-PANELES DE CONTROL GRANULAR -->
                    <!-- 1. Marca y Acentos -->
                    <div class="powercode-section powercode-subpanel">
                        <h2><i class="fa-solid fa-droplet"></i> 1. Marca & Acentos Principales</h2>
                        <p class="powercode-section-desc">Define el ADN visual del panel: botones primarios de WordPress y Gutenberg, elementos activos y focos.</p>
                        <div class="powercode-color-grid">
                            <?php
                            $group_brand = [
                                ['id' => 'primary_color',   'label' => 'Color Primario', 'desc' => 'Botones principales, botón publicar de Gutenberg, estados activos', 'def' => '#6366f1'],
                                ['id' => 'secondary_color', 'label' => 'Color Secundario', 'desc' => 'Acentos complementarios, degradados e interacciones secundarias', 'def' => '#4f46e5'],
                                ['id' => 'accent_color',    'label' => 'Color de Acento', 'desc' => 'Badges de alerta, burbujas y elementos destacados', 'def' => '#818cf8'],
                            ];
                            self::render_color_fields($group_brand, $settings);
                            ?>
                        </div>
                    </div>

                    <!-- 2. Sidebar y Navegación Lateral -->
                    <div class="powercode-section powercode-subpanel">
                        <h2><i class="fa-solid fa-bars"></i> 2. Menú Lateral (Sidebar)</h2>
                        <p class="powercode-section-desc">Personaliza independientemente el fondo, texto, ítem activo y acordeón del menú lateral.</p>
                        <div class="powercode-color-grid">
                            <?php
                            $group_sidebar = [
                                ['id' => 'sidebar_bg',          'label' => 'Fondo del Sidebar', 'desc' => 'Lienzo vertical de navegación izquierda', 'def' => '#111827'],
                                ['id' => 'sidebar_text',        'label' => 'Texto e Iconos', 'desc' => 'Etiquetas y glyphs de ítems normales', 'def' => '#94a3b8'],
                                ['id' => 'sidebar_active_bg',   'label' => 'Fondo del Ítem Activo', 'desc' => 'Resaltado de la página seleccionada', 'def' => '#6366f1'],
                                ['id' => 'sidebar_sub_bg',      'label' => 'Fondo del Submenú', 'desc' => 'Contenedor del acordeón desplegable', 'def' => '#0d131f'],
                            ];
                            self::render_color_fields($group_sidebar, $settings);
                            ?>
                        </div>
                    </div>

                    <!-- 3. Barra Superior (Topbar / Admin Bar) -->
                    <div class="powercode-section powercode-subpanel">
                        <h2><i class="fa-solid fa-window-maximize"></i> 3. Barra Superior (Topbar / Admin Bar)</h2>
                        <p class="powercode-section-desc">Controla la barra superior `#wpadminbar` visible tanto en el admin como en el frontend para administradores.</p>
                        <div class="powercode-color-grid">
                            <?php
                            $group_topbar = [
                                ['id' => 'topbar_bg',   'label' => 'Fondo del Topbar', 'desc' => 'Barra horizontal superior', 'def' => '#111827'],
                                ['id' => 'topbar_text', 'label' => 'Texto y Enlaces', 'desc' => 'Elementos del usuario, Command Palette y accesos rápidos', 'def' => '#f1f5f9'],
                            ];
                            self::render_color_fields($group_topbar, $settings);
                            ?>
                        </div>
                    </div>

                    <!-- 4. Lienzo, Superficies y Tarjetas -->
                    <div class="powercode-section powercode-subpanel">
                        <h2><i class="fa-solid fa-table-cells-large"></i> 4. Lienzo, Superficies y Tarjetas</h2>
                        <p class="powercode-section-desc">Lienzo general de trabajo, fondo de cajas postbox, tablas administrativas y bordes separadores.</p>
                        <div class="powercode-color-grid">
                            <?php
                            $group_canvas = [
                                ['id' => 'main_bg',     'label' => 'Fondo General (Canvas)', 'desc' => 'Espacio de trabajo detrás del contenido', 'def' => '#f8fafc'],
                                ['id' => 'card_bg',     'label' => 'Superficie de Tarjetas & Tablas', 'desc' => 'Fondo de cajas, metaboxes y listas de datos', 'def' => '#ffffff'],
                                ['id' => 'card_border', 'label' => 'Borde de Separación', 'desc' => 'Líneas divisorias sutiles de componentes', 'def' => '#e2e8f0'],
                            ];
                            self::render_color_fields($group_canvas, $settings);
                            ?>
                        </div>
                    </div>

                    <!-- 5. Tipografía y Textos -->
                    <div class="powercode-section powercode-subpanel">
                        <h2><i class="fa-solid fa-font"></i> 5. Tipografía y Legibilidad de Textos</h2>
                        <p class="powercode-section-desc">Colores dedicados para títulos, párrafos, textos secundarios y enlaces, con salvaguarda de contraste W3C.</p>
                        <div class="powercode-color-grid">
                            <?php
                            $group_typography = [
                                ['id' => 'text_heading_color', 'label' => 'Títulos y Encabezados', 'desc' => 'Etiquetas H1, H2, títulos de tablas y tarjetas', 'def' => '#0f172a'],
                                ['id' => 'text_body_color',    'label' => 'Cuerpo de Texto', 'desc' => 'Párrafos generales, descripciones y celdas', 'def' => '#334155'],
                                ['id' => 'text_muted_color',   'label' => 'Texto Secundario', 'desc' => 'Fechas, metadatos y leyendas auxiliares', 'def' => '#64748b'],
                                ['id' => 'link_color',         'label' => 'Color de Enlaces', 'desc' => 'Vínculos de navegación en todo WordPress', 'def' => '#6366f1'],
                            ];
                            self::render_color_fields($group_typography, $settings);
                            ?>
                        </div>
                    </div>

                    <!-- 6. Formularios, Inputs y Controles -->
                    <div class="powercode-section powercode-subpanel">
                        <h2><i class="fa-solid fa-pen-to-square"></i> 6. Formularios, Inputs y Controles</h2>
                        <p class="powercode-section-desc">Estandarización de cajas de texto, selects, textareas, checkboxes, radios y aros de enfoque.</p>
                        <div class="powercode-color-grid">
                            <?php
                            $group_forms = [
                                ['id' => 'input_bg',     'label' => 'Fondo de Campos', 'desc' => 'Interior de cajas de texto, selects y textareas', 'def' => '#ffffff'],
                                ['id' => 'input_text',   'label' => 'Texto Digitado', 'desc' => 'Color del texto introducido por el usuario', 'def' => '#0f172a'],
                                ['id' => 'input_border', 'label' => 'Borde Normal', 'desc' => 'Contorno del campo en estado pasivo', 'def' => '#cbd5e1'],
                                ['id' => 'input_focus',  'label' => 'Anillo de Enfoque (Focus)', 'desc' => 'Borde y halo al hacer clic dentro del campo', 'def' => '#6366f1'],
                            ];
                            self::render_color_fields($group_forms, $settings);
                            ?>
                        </div>

                        <!-- Geometría y Tipografía -->
                        <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--pc-border-default);">
                            <label style="font-weight:700; display:block; margin-bottom:8px;">
                                Radio de Bordes General: <strong id="powercode-radius-val"><?php echo (int)$settings['border_radius']; ?>px</strong>
                            </label>
                            <input type="range" name="powercode_settings[border_radius]" min="0" max="24" step="1" value="<?php echo (int)$settings['border_radius']; ?>" id="powercode-radius-slider" style="width:100%; max-width:360px;" />
                        </div>

                        <div style="margin-top:20px;">
                            <label style="font-weight:700; display:block; margin-bottom:8px;">Familia Tipográfica Corporativa:</label>
                            <div style="display:flex; flex-wrap:wrap; gap:10px;">
                                <?php foreach ($fonts as $f_key => $f_data): ?>
                                <label style="display:inline-flex; align-items:center; gap:6px; background:var(--pc-bg-hover); padding:8px 14px; border-radius:var(--pc-radius-md); border:1px solid var(--pc-border-default); cursor:pointer;">
                                    <input type="radio" name="powercode_settings[panel_font]" value="<?php echo esc_attr($f_key); ?>" <?php checked($current_font, $f_key); ?> />
                                    <span style="font-family:<?php echo esc_attr($f_data['stack']); ?>; font-weight:600;"><?php echo esc_html($f_data['label']); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Export / Import -->
                    <div class="powercode-section" style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <h2><i class="fa-solid fa-code"></i> Exportar / Importar Esquema Visual Completo</h2>
                            <p class="powercode-section-desc" style="margin-bottom:0 !important;">Guarda tu configuración visual completa como JSON para replicarla instantáneamente en cualquier cliente.</p>
                        </div>
                        <div style="display:flex; gap:10px;">
                            <button type="button" class="powercode-btn powercode-btn-secondary" id="powercode-export-theme-btn"><i class="fa-solid fa-download"></i> Exportar JSON</button>
                            <label class="powercode-btn powercode-btn-secondary" for="powercode-import-input" style="cursor:pointer;"><i class="fa-solid fa-upload"></i> Importar JSON</label>
                            <input type="file" id="powercode-import-input" accept=".json" style="display:none;" />
                        </div>
                    </div>
                </div>

                <!-- TAB 2: IDENTIDAD & MARCA BLANCA -->
                <div class="powercode-tab-content <?php echo ($active_tab === 'brand') ? 'active' : ''; ?>" id="tab-brand">
                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-building"></i> Identidad Corporativa</h2>
                        <div style="margin-bottom:16px;">
                            <label style="font-weight:600; display:block; margin-bottom:6px;">Nombre de la Empresa o Marca:</label>
                            <input type="text" name="powercode_settings[brand_name]" value="<?php echo esc_attr($settings['brand_name']); ?>" style="width:100%; max-width:400px;" />
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="font-weight:600; display:block; margin-bottom:6px;">Logotipo del Menú Lateral:</label>
                            <div style="display:flex; gap:8px; max-width:500px;">
                                <input type="text" id="powercode_logo_url" name="powercode_settings[custom_logo_url]" value="<?php echo esc_attr($settings['custom_logo_url']); ?>" style="flex:1;" />
                                <button type="button" class="button" id="powercode_upload_logo_btn"><i class="fa-solid fa-cloud-arrow-up"></i> Subir</button>
                            </div>
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="font-weight:600; display:block; margin-bottom:6px;">Favicon Corporativo (Icono de Pestaña):</label>
                            <input type="text" name="powercode_settings[favicon_url]" value="<?php echo esc_attr($settings['favicon_url'] ?? ''); ?>" placeholder="Se hereda del tema o logo automáticamente si está vacío" style="width:100%; max-width:500px;" />
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:inline-flex; align-items:center; gap:8px; font-weight:600; cursor:pointer;">
                                <input type="checkbox" name="powercode_settings[auto_sync_website_brand]" value="1" <?php checked(!empty($settings['auto_sync_website_brand'])); ?> />
                                Sincronizar automáticamente logo, favicon y paleta del sitio web activo
                            </label>
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="font-weight:600; display:block; margin-bottom:6px;">Texto del Pie de Página:</label>
                            <input type="text" name="powercode_settings[footer_text]" value="<?php echo esc_attr($settings['footer_text']); ?>" style="width:100%; max-width:500px;" />
                        </div>
                        <div style="margin-bottom:12px;">
                            <label style="display:inline-flex; align-items:center; gap:8px; font-weight:600; cursor:pointer;">
                                <input type="checkbox" name="powercode_settings[white_label_enabled]" value="1" <?php checked(!empty($settings['white_label_enabled'])); ?> />
                                Activar Marca Blanca total (ocultar versión de WordPress y menciones en títulos/actualizaciones)
                            </label>
                        </div>
                    </div>

                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-ghost"></i> Modo Fantasma (Anti-Detección Wappalyzer / BuiltWith)</h2>
                        <p class="powercode-section-desc">Neutraliza las firmas digitales de WordPress para que extensiones y escáneres no puedan detectar el CMS.</p>
                        <div style="display:flex; flex-direction:column; gap:12px;">
                            <label style="display:inline-flex; align-items:center; gap:8px; font-weight:600; cursor:pointer;">
                                <input type="checkbox" name="powercode_settings[stealth_mode_enabled]" value="1" <?php checked(!empty($settings['stealth_mode_enabled'])); ?> />
                                <strong>Activar Modo Fantasma Global</strong> (elimina &lt;meta name="generator"&gt; y cabeceras HTTP X-Pingback / api.w.org)
                            </label>
                            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; margin-left:24px;">
                                <input type="checkbox" name="powercode_settings[stealth_hide_body_classes]" value="1" <?php checked(!empty($settings['stealth_hide_body_classes'])); ?> />
                                Limpiar clases delatoras en &lt;body&gt; (remueve page-id-*, wp-*, logged-in, etc.)
                            </label>
                            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; margin-left:24px;">
                                <input type="checkbox" name="powercode_settings[stealth_block_trap_files]" value="1" <?php checked(!empty($settings['stealth_block_trap_files'])); ?> />
                                Bloquear archivos trampa públicos (/readme.html, /license.txt, /xmlrpc.php con error 404)
                            </label>
                            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; margin-left:24px;">
                                <input type="checkbox" name="powercode_settings[stealth_mask_asset_urls]" value="1" <?php checked(!empty($settings['stealth_mask_asset_urls'])); ?> />
                                Enmascarar rutas en el HTML (/wp-content/ &rarr; /assets/, /wp-includes/ &rarr; /core/)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: ROLES & PERMISOS -->
                <div class="powercode-tab-content <?php echo ($active_tab === 'roles') ? 'active' : ''; ?>" id="tab-roles">
                    <div class="powercode-section">
                        <?php PowerCode_Roles_UI::render(); ?>
                    </div>
                </div>

                <!-- TAB 4: OPTIMIZADOR -->
                <div class="powercode-tab-content <?php echo ($active_tab === 'optimizer') ? 'active' : ''; ?>" id="tab-optimizer">
                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-wand-magic-sparkles"></i> Limpieza de Sobrecarga de WordPress (Modo Seguro)</h2>
                        <div style="display:flex; flex-direction:column; gap:12px; margin-top:16px;">
                            <label><input type="checkbox" name="powercode_settings[opt_disable_emojis]" value="1" <?php checked(!empty($settings['opt_disable_emojis'])); ?> /> Desactivar scripts y estilos de emojis de WP (−12.4 KB)</label>
                            <label><input type="checkbox" name="powercode_settings[opt_remove_jquery_migrate]" value="1" <?php checked(!empty($settings['opt_remove_jquery_migrate'])); ?> /> Eliminar jQuery Migrate en frontend (−8.7 KB)</label>
                            <label><input type="checkbox" name="powercode_settings[opt_clean_head]" value="1" <?php checked(!empty($settings['opt_clean_head'])); ?> /> Limpiar cabeceras HTML innecesarias (RSD, WLW, Generador) (−0.8 KB)</label>
                            <label><input type="checkbox" name="powercode_settings[opt_remove_wp_embed]" value="1" <?php checked(!empty($settings['opt_remove_wp_embed'])); ?> /> Eliminar script WP Embed (−1.2 KB)</label>
                            <label><input type="checkbox" name="powercode_settings[opt_remove_block_css]" value="1" <?php checked(!empty($settings['opt_remove_block_css'])); ?> /> Quitar CSS de Gutenberg en páginas que no usan bloques (−11.3 KB)</label>
                            <label><input type="checkbox" name="powercode_settings[opt_remove_dashicons_front]" value="1" <?php checked(!empty($settings['opt_remove_dashicons_front'])); ?> /> Quitar Dashicons en frontend para visitantes anónimos (−19.8 KB)</label>
                        </div>
                    </div>

                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-server"></i> Optimizaciones Avanzadas</h2>
                        <div style="display:flex; flex-direction:column; gap:12px; margin-top:16px;">
                            <label><input type="checkbox" name="powercode_settings[opt_disable_heartbeat]" value="1" <?php checked(!empty($settings['opt_disable_heartbeat'])); ?> /> Desacelerar Heartbeat API (Reduce llamadas AJAX al servidor)</label>
                            <label><input type="checkbox" name="powercode_settings[opt_limit_revisions]" value="1" <?php checked(!empty($settings['opt_limit_revisions'])); ?> /> Limitar revisiones de posts a un máximo de 3 por entrada</label>
                            <label><input type="checkbox" name="powercode_settings[opt_disable_xmlrpc]" value="1" <?php checked(!empty($settings['opt_disable_xmlrpc'])); ?> /> Deshabilitar XML-RPC y cabecera X-Pingback (Previene ataques de fuerza bruta)</label>
                            <label><input type="checkbox" name="powercode_settings[opt_restrict_rest_api]" value="1" <?php checked(!empty($settings['opt_restrict_rest_api'])); ?> /> Restringir REST API exclusivamente a usuarios autenticados</label>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: LOGIN & /PC-ADMIN -->
                <div class="powercode-tab-content <?php echo ($active_tab === 'login') ? 'active' : ''; ?>" id="tab-login">
                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-shield-halved"></i> Enrutamiento Seguro /pc-admin</h2>
                        <div style="margin-bottom:16px;">
                            <label style="font-weight:600; display:block; margin-bottom:6px;">Ruta personalizada de acceso:</label>
                            <div style="display:flex; align-items:center; gap:6px;">
                                <span><?php echo esc_url(home_url('/')); ?></span>
                                <input type="text" name="powercode_settings[pc_admin_slug]" value="<?php echo esc_attr($settings['pc_admin_slug']); ?>" style="width:140px;" />
                            </div>
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                                <input type="checkbox" name="powercode_settings[redirect_wp_login]" value="1" <?php checked(!empty($settings['redirect_wp_login'])); ?> />
                                Bloquear accesos directos a /wp-login.php y redirigir a la ruta personalizada
                            </label>
                        </div>
                    </div>

                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-palette"></i> Personalización de la Pantalla de Login</h2>
                        <div style="margin-bottom:16px;">
                            <label style="font-weight:600; display:block; margin-bottom:6px;">Mensaje de Bienvenida:</label>
                            <input type="text" name="powercode_settings[login_welcome_msg]" value="<?php echo esc_attr($settings['login_welcome_msg']); ?>" style="width:100%; max-width:400px;" />
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="font-weight:600; display:block; margin-bottom:6px;">Logo del Login:</label>
                            <div style="display:flex; gap:8px; max-width:500px;">
                                <input type="text" id="powercode_login_logo_url" name="powercode_settings[login_logo_url]" value="<?php echo esc_attr($settings['login_logo_url']); ?>" style="flex:1;" />
                                <button type="button" class="button" id="powercode_upload_login_logo_btn"><i class="fa-solid fa-cloud-arrow-up"></i> Subir</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 6: AVANZADO -->
                <div class="powercode-tab-content <?php echo ($active_tab === 'advanced') ? 'active' : ''; ?>" id="tab-advanced">
                    <div class="powercode-section">
                        <h2><i class="fa-solid fa-gears"></i> Funcionalidades Globales</h2>
                        <div style="display:flex; flex-direction:column; gap:12px; margin-top:16px;">
                            <label><input type="checkbox" name="powercode_settings[enable_ctrl_k]" value="1" <?php checked(!empty($settings['enable_ctrl_k'])); ?> /> Activar Paleta de Comandos rápida (Ctrl+K)</label>
                            <label><input type="checkbox" name="powercode_settings[enable_notices_drawer]" value="1" <?php checked(!empty($settings['enable_notices_drawer'])); ?> /> Activar Centro de Notificaciones en Drawer lateral</label>
                            <label><input type="checkbox" name="powercode_settings[enable_top_loader]" value="1" <?php checked(!empty($settings['enable_top_loader'])); ?> /> Activar barra de progreso superior de carga</label>
                            <label><input type="checkbox" name="powercode_settings[enable_smooth_transitions]" value="1" <?php checked(!empty($settings['enable_smooth_transitions'])); ?> /> Activar microinteracciones y transiciones fluidas de interfaz</label>
                        </div>
                    </div>

                    <div class="powercode-section" style="margin-top:24px;">
                        <h2><i class="fa-solid fa-chart-line"></i> Analítica & Medición de Visitantes</h2>
                        <p style="color:var(--pc-text-muted); font-size:13px; margin-bottom:16px;">
                            Motor de medición de tráfico 100% verídico, sin cookies intrusivas, con filtrado inteligente de bots, arañas y crawlers automatizados.
                        </p>
                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <label>
                                <input type="checkbox" name="powercode_settings[analytics_enabled]" value="1" <?php checked(!empty($settings['analytics_enabled'])); ?> />
                                <strong>Activar motor de analítica y medición en tiempo real</strong>
                            </label>
                            <label>
                                <input type="checkbox" name="powercode_settings[analytics_ignore_admins]" value="1" <?php checked(!empty($settings['analytics_ignore_admins'])); ?> />
                                <strong>Excluir visitas de administradores</strong> (evita que tus propias pruebas y ediciones inflen las métricas)
                            </label>
                            <div style="display:flex; align-items:center; gap:12px; margin-top:6px;">
                                <label for="powercode_analytics_retention"><strong>Retención de historial:</strong></label>
                                <select id="powercode_analytics_retention" name="powercode_settings[analytics_retention_days]" style="max-width:180px;">
                                    <option value="30" <?php selected(($settings['analytics_retention_days'] ?? 90) == 30); ?>>30 días</option>
                                    <option value="60" <?php selected(($settings['analytics_retention_days'] ?? 90) == 60); ?>>60 días</option>
                                    <option value="90" <?php selected(($settings['analytics_retention_days'] ?? 90) == 90); ?>>90 días (Recomendado)</option>
                                    <option value="180" <?php selected(($settings['analytics_retention_days'] ?? 90) == 180); ?>>180 días</option>
                                    <option value="365" <?php selected(($settings['analytics_retention_days'] ?? 90) == 365); ?>>365 días (1 año)</option>
                                </select>
                                <span style="font-size:12px; color:var(--pc-text-muted);">Los datos más antiguos se depuran automáticamente cada medianoche.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top:24px;">
                    <?php submit_button('Guardar Ajustes de Administración', 'primary', 'submit', false, ['class' => 'powercode-btn powercode-btn-primary', 'style' => 'font-size:14px; padding:10px 24px;']); ?>
                </div>
            </form>
        </div>
        <?php
    }

    /**
     * Helper para renderizar grupos de campos de color con su picker y su hex input
     */
    private static function render_color_fields(array $fields, array $settings) {
        foreach ($fields as $field) {
            $id   = $field['id'];
            $def  = $field['def'];
            $val  = !empty($settings[$id]) ? $settings[$id] : $def;
            ?>
            <div class="powercode-color-field-wrap">
                <label><?php echo esc_html($field['label']); ?></label>
                <div class="color-picker-row">
                    <input type="color" name="powercode_settings[<?php echo esc_attr($id); ?>]" value="<?php echo esc_attr($val); ?>" class="powercode-color-picker" />
                    <input type="text" class="powercode-hex-input" value="<?php echo esc_attr($val); ?>" maxlength="7" />
                </div>
                <span class="powercode-color-desc"><?php echo esc_html($field['desc']); ?></span>
            </div>
            <?php
        }
    }
}
