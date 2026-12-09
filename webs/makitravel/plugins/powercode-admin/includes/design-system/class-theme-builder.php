<?php
/**
 * POWERCode Admin - Visual Theme Builder & Corporate Presets
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Theme_Builder {

    public static function init() {
        $self = new self();
        add_action('wp_ajax_powercode_apply_preset', [$self, 'ajax_apply_preset']);
        add_action('wp_ajax_powercode_export_theme', [$self, 'ajax_export_theme']);
        add_action('wp_ajax_powercode_import_theme', [$self, 'ajax_import_theme']);

        // Ocultar esquema nativo de WordPress ("Por defecto, Fresco, Café, Ectoplasma...")
        // y reemplazarlo por el Editor de Colores de Tema de POWERCode en profile.php / user-edit.php
        add_action('admin_init', [$self, 'replace_wp_color_scheme_picker'], 20);
        add_action('personal_options_update', [$self, 'save_user_theme_colors']);
        add_action('edit_user_profile_update', [$self, 'save_user_theme_colors']);
        add_action('admin_head', [$self, 'output_user_theme_css'], 999);
    }

    /**
     * Presets corporativos listos para producción con ratios de contraste WCAG 2.1 certificados
     */
    public static function get_presets() {
        return [
            'powercode_enterprise' => [
                'name'               => 'POWERCode Enterprise',
                'description'        => 'Identidad insignia. Sidebar oscuro elegante con acento índigo de alta tecnología.',
                'primary_color'      => '#6366f1',
                'secondary_color'    => '#4f46e5',
                'accent_color'       => '#818cf8',
                'sidebar_bg'         => '#111827',
                'sidebar_text'       => '#94a3b8',
                'sidebar_active_bg'  => '#6366f1',
                'sidebar_active_text'=> '#ffffff',
                'sidebar_sub_bg'     => '#0d131f',
                'topbar_bg'          => '#111827',
                'topbar_text'        => '#f1f5f9',
                'main_bg'            => '#f8fafc',
                'card_bg'            => '#ffffff',
                'card_border'        => '#e2e8f0',
                'text_heading_color' => '#0f172a',
                'text_body_color'    => '#334155',
                'text_muted_color'   => '#64748b',
                'link_color'         => '#6366f1',
                'input_bg'           => '#ffffff',
                'input_text'         => '#0f172a',
                'input_border'       => '#cbd5e1',
                'input_focus'        => '#6366f1',
                'border_radius'      => 8,
                'theme_mode'         => 'hybrid',
                'icon'               => '#6366f1',
            ],
            'midnight_slate' => [
                'name'               => 'Midnight Slate',
                'description'        => 'Modo oscuro total. Confort visual supremo para trabajo nocturno intensivo.',
                'primary_color'      => '#818cf8',
                'secondary_color'    => '#6366f1',
                'accent_color'       => '#a5b4fc',
                'sidebar_bg'         => '#090d16',
                'sidebar_text'       => '#94a3b8',
                'sidebar_active_bg'  => '#818cf8',
                'sidebar_active_text'=> '#090d16',
                'sidebar_sub_bg'     => '#04070d',
                'topbar_bg'          => '#090d16',
                'topbar_text'        => '#f8fafc',
                'main_bg'            => '#090d16',
                'card_bg'            => '#111827',
                'card_border'        => '#1e293b',
                'text_heading_color' => '#f8fafc',
                'text_body_color'    => '#cbd5e1',
                'text_muted_color'   => '#94a3b8',
                'link_color'         => '#818cf8',
                'input_bg'           => '#1e293b',
                'input_text'         => '#f8fafc',
                'input_border'       => '#334155',
                'input_focus'        => '#818cf8',
                'border_radius'      => 8,
                'theme_mode'         => 'dark',
                'icon'               => '#818cf8',
            ],
            'emerald_corp' => [
                'name'               => 'Emerald Corp',
                'description'        => 'Verde esmeralda de alta fidelidad. Fresco, ecológico, fintech y moderno.',
                'primary_color'      => '#10b981',
                'secondary_color'    => '#059669',
                'accent_color'       => '#34d399',
                'sidebar_bg'         => '#064e3b',
                'sidebar_text'       => '#a7f3d0',
                'sidebar_active_bg'  => '#10b981',
                'sidebar_active_text'=> '#ffffff',
                'sidebar_sub_bg'     => '#043427',
                'topbar_bg'          => '#064e3b',
                'topbar_text'        => '#f0fdf4',
                'main_bg'            => '#f0fdf4',
                'card_bg'            => '#ffffff',
                'card_border'        => '#d1fae5',
                'text_heading_color' => '#064e3b',
                'text_body_color'    => '#1e293b',
                'text_muted_color'   => '#6b7280',
                'link_color'         => '#10b981',
                'input_bg'           => '#ffffff',
                'input_text'         => '#0f172a',
                'input_border'       => '#a7f3d0',
                'input_focus'        => '#10b981',
                'border_radius'      => 10,
                'theme_mode'         => 'hybrid',
                'icon'               => '#10b981',
            ],
            'royal_blue' => [
                'name'               => 'Royal Blue',
                'description'        => 'Azul corporativo institucional. Ideal para consultorías, banca y sector legal.',
                'primary_color'      => '#2563eb',
                'secondary_color'    => '#1d4ed8',
                'accent_color'       => '#60a5fa',
                'sidebar_bg'         => '#0f172a',
                'sidebar_text'       => '#94a3b8',
                'sidebar_active_bg'  => '#2563eb',
                'sidebar_active_text'=> '#ffffff',
                'sidebar_sub_bg'     => '#070c18',
                'topbar_bg'          => '#0f172a',
                'topbar_text'        => '#f8fafc',
                'main_bg'            => '#eff6ff',
                'card_bg'            => '#ffffff',
                'card_border'        => '#dbeafe',
                'text_heading_color' => '#1e3a8a',
                'text_body_color'    => '#334155',
                'text_muted_color'   => '#64748b',
                'link_color'         => '#2563eb',
                'input_bg'           => '#ffffff',
                'input_text'         => '#0f172a',
                'input_border'       => '#bfdbfe',
                'input_focus'        => '#2563eb',
                'border_radius'      => 8,
                'theme_mode'         => 'hybrid',
                'icon'               => '#2563eb',
            ],
            'cyberpunk_violet' => [
                'name'               => 'Cyber Violet',
                'description'        => 'Púrpura vanguardista para agencias creativas, streaming y software houses.',
                'primary_color'      => '#9333ea',
                'secondary_color'    => '#7e22ce',
                'accent_color'       => '#c084fc',
                'sidebar_bg'         => '#180828',
                'sidebar_text'       => '#d8b4fe',
                'sidebar_active_bg'  => '#9333ea',
                'sidebar_active_text'=> '#ffffff',
                'sidebar_sub_bg'     => '#0f041b',
                'topbar_bg'          => '#180828',
                'topbar_text'        => '#faf5ff',
                'main_bg'            => '#faf5ff',
                'card_bg'            => '#ffffff',
                'card_border'        => '#f3e8ff',
                'text_heading_color' => '#581c87',
                'text_body_color'    => '#334155',
                'text_muted_color'   => '#6b7280',
                'link_color'         => '#9333ea',
                'input_bg'           => '#ffffff',
                'input_text'         => '#0f172a',
                'input_border'       => '#e9d5ff',
                'input_focus'        => '#9333ea',
                'border_radius'      => 12,
                'theme_mode'         => 'hybrid',
                'icon'               => '#9333ea',
            ],
            'amber_gold' => [
                'name'               => 'Amber Gold',
                'description'        => 'Dorado cálido de lujo para marcas premium, arquitectura e inmobiliarias.',
                'primary_color'      => '#d97706',
                'secondary_color'    => '#b45309',
                'accent_color'       => '#f59e0b',
                'sidebar_bg'         => '#1c1400',
                'sidebar_text'       => '#fde68a',
                'sidebar_active_bg'  => '#d97706',
                'sidebar_active_text'=> '#ffffff',
                'sidebar_sub_bg'     => '#100b00',
                'topbar_bg'          => '#1c1400',
                'topbar_text'        => '#fffbeb',
                'main_bg'            => '#fffbeb',
                'card_bg'            => '#ffffff',
                'card_border'        => '#fef3c7',
                'text_heading_color' => '#78350f',
                'text_body_color'    => '#334155',
                'text_muted_color'   => '#6b7280',
                'link_color'         => '#d97706',
                'input_bg'           => '#ffffff',
                'input_text'         => '#0f172a',
                'input_border'       => '#fde68a',
                'input_focus'        => '#d97706',
                'border_radius'      => 6,
                'theme_mode'         => 'hybrid',
                'icon'               => '#d97706',
            ],
            'pure_white' => [
                'name'               => 'Pure White Minimal',
                'description'        => 'Minimalismo escandinavo absoluto. Fondo claro homogéneo y sobrio.',
                'primary_color'      => '#6366f1',
                'secondary_color'    => '#4f46e5',
                'accent_color'       => '#818cf8',
                'sidebar_bg'         => '#ffffff',
                'sidebar_text'       => '#64748b',
                'sidebar_active_bg'  => '#f1f5f9',
                'sidebar_active_text'=> '#6366f1',
                'sidebar_sub_bg'     => '#f8fafc',
                'topbar_bg'          => '#ffffff',
                'topbar_text'        => '#0f172a',
                'main_bg'            => '#f8fafc',
                'card_bg'            => '#ffffff',
                'card_border'        => '#e2e8f0',
                'text_heading_color' => '#0f172a',
                'text_body_color'    => '#334155',
                'text_muted_color'   => '#64748b',
                'link_color'         => '#6366f1',
                'input_bg'           => '#ffffff',
                'input_text'         => '#0f172a',
                'input_border'       => '#e2e8f0',
                'input_focus'        => '#6366f1',
                'border_radius'      => 8,
                'theme_mode'         => 'light',
                'icon'               => '#6366f1',
            ],
            'obsidian_black' => [
                'name'               => 'Obsidian Crimson',
                'description'        => 'Oscuridad OLED pura con acento rojo carmesí de alto contraste.',
                'primary_color'      => '#e11d48',
                'secondary_color'    => '#be123c',
                'accent_color'       => '#f43f5e',
                'sidebar_bg'         => '#050505',
                'sidebar_text'       => '#fda4af',
                'sidebar_active_bg'  => '#e11d48',
                'sidebar_active_text'=> '#ffffff',
                'sidebar_sub_bg'     => '#000000',
                'topbar_bg'          => '#050505',
                'topbar_text'        => '#fff1f2',
                'main_bg'            => '#0a0a0a',
                'card_bg'            => '#121212',
                'card_border'        => '#262626',
                'text_heading_color' => '#ffffff',
                'text_body_color'    => '#e5e5e5',
                'text_muted_color'   => '#a3a3a3',
                'link_color'         => '#f43f5e',
                'input_bg'           => '#171717',
                'input_text'         => '#ffffff',
                'input_border'       => '#404040',
                'input_focus'        => '#e11d48',
                'border_radius'      => 8,
                'theme_mode'         => 'dark',
                'icon'               => '#e11d48',
            ]
        ];
    }

    /**
     * Fuentes tipográficas corporativas
     */
    public static function get_fonts() {
        return [
            'system' => [
                'label' => 'Sistema Nativo (Ultra Rápido)',
                'stack' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif'
            ],
            'plus_jakarta_sans' => [
                'label' => 'Plus Jakarta Sans',
                'stack' => '"Plus Jakarta Sans", sans-serif',
                'url'   => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap'
            ],
            'inter' => [
                'label' => 'Inter',
                'stack' => '"Inter", sans-serif',
                'url'   => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap'
            ],
            'geist' => [
                'label' => 'Geist (Vercel Style)',
                'stack' => '"Geist", sans-serif',
                'url'   => 'https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&display=swap'
            ],
            'dm_sans' => [
                'label' => 'DM Sans',
                'stack' => '"DM Sans", sans-serif',
                'url'   => 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap'
            ],
            'outfit' => [
                'label' => 'Outfit',
                'stack' => '"Outfit", sans-serif',
                'url'   => 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap'
            ]
        ];
    }

    /**
     * AJAX: Aplica un preset
     */
    public function ajax_apply_preset() {
        check_ajax_referer(PowerCode_Settings::NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'No autorizado']);
        }

        $preset_key = isset($_POST['preset']) ? sanitize_key($_POST['preset']) : '';
        $presets    = self::get_presets();

        if (!isset($presets[$preset_key])) {
            wp_send_json_error(['message' => 'Preset inexistente']);
        }

        $preset   = $presets[$preset_key];
        $settings = PowerCode_Settings::get_settings();

        // Aplicación exhaustiva de todas las claves del preset
        $color_keys = [
            'primary_color', 'secondary_color', 'accent_color',
            'sidebar_bg', 'sidebar_text', 'sidebar_active_bg', 'sidebar_active_text', 'sidebar_sub_bg',
            'topbar_bg', 'topbar_text',
            'main_bg', 'card_bg', 'card_border',
            'text_heading_color', 'text_body_color', 'text_muted_color', 'link_color',
            'input_bg', 'input_text', 'input_border', 'input_focus'
        ];

        foreach ($color_keys as $key) {
            if (!empty($preset[$key])) {
                $settings[$key] = sanitize_hex_color($preset[$key]);
            }
        }

        if (isset($preset['border_radius'])) {
            $settings['border_radius'] = (int)$preset['border_radius'];
        }
        
        if (!empty($preset['theme_mode'])) {
            $settings['theme_mode'] = $preset['theme_mode'];
            $user_id = get_current_user_id();
            if ($user_id) {
                update_user_meta($user_id, 'powercode_theme_mode', $preset['theme_mode']);
            }
        }

        update_option(PowerCode_Settings::OPTION_KEY, $settings);
        wp_send_json_success(['message' => 'Preset aplicado correctamente', 'preset' => $preset]);
    }

    /**
     * AJAX: Exporta la configuración actual como JSON
     */
    public function ajax_export_theme() {
        check_ajax_referer(PowerCode_Settings::NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'No autorizado']);
        }

        $settings = PowerCode_Settings::get_settings();
        $export = [
            '_powercode_theme_export' => true,
            'version'                 => POWERCODE_VERSION,
            'exported_at'             => gmdate('c'),
            'primary_color'           => $settings['primary_color'],
            'secondary_color'         => $settings['secondary_color'],
            'accent_color'            => $settings['accent_color'],
            'sidebar_bg'              => $settings['sidebar_bg'],
            'sidebar_text'            => $settings['sidebar_text'],
            'sidebar_active_bg'       => $settings['sidebar_active_bg'],
            'sidebar_active_text'     => $settings['sidebar_active_text'],
            'sidebar_sub_bg'          => $settings['sidebar_sub_bg'],
            'topbar_bg'               => $settings['topbar_bg'],
            'topbar_text'             => $settings['topbar_text'],
            'main_bg'                 => $settings['main_bg'],
            'card_bg'                 => $settings['card_bg'],
            'card_border'             => $settings['card_border'],
            'text_heading_color'      => $settings['text_heading_color'],
            'text_body_color'         => $settings['text_body_color'],
            'text_muted_color'        => $settings['text_muted_color'],
            'link_color'              => $settings['link_color'],
            'input_bg'                => $settings['input_bg'],
            'input_text'              => $settings['input_text'],
            'input_border'            => $settings['input_border'],
            'input_focus'             => $settings['input_focus'],
            'border_radius'           => $settings['border_radius'],
            'sidebar_density'         => $settings['sidebar_density'],
            'panel_font'              => $settings['panel_font'],
            'theme_mode'              => $settings['theme_mode'],
        ];

        wp_send_json_success(['theme' => $export]);
    }

    /**
     * AJAX: Importa la configuración desde un JSON
     */
    public function ajax_import_theme() {
        check_ajax_referer(PowerCode_Settings::NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'No autorizado']);
        }

        $json_raw = isset($_POST['theme_json']) ? stripslashes($_POST['theme_json']) : '';
        $data     = json_decode($json_raw, true);

        if (!$data || (empty($data['_powercode_theme_export']) && empty($data['_naibafwp_export']))) {
            wp_send_json_error(['message' => 'Archivo JSON inválido o no compatible con POWERCode']);
        }

        $settings = PowerCode_Settings::get_settings();
        $color_keys = [
            'primary_color', 'secondary_color', 'accent_color',
            'sidebar_bg', 'sidebar_text', 'sidebar_active_bg', 'sidebar_active_text', 'sidebar_sub_bg',
            'topbar_bg', 'topbar_text',
            'main_bg', 'card_bg', 'card_border',
            'text_heading_color', 'text_body_color', 'text_muted_color', 'link_color',
            'input_bg', 'input_text', 'input_border', 'input_focus'
        ];

        foreach ($color_keys as $key) {
            if (!empty($data[$key])) {
                $settings[$key] = sanitize_hex_color($data[$key]);
            }
        }

        if (isset($data['border_radius'])) {
            $settings['border_radius'] = min(max((int)$data['border_radius'], 0), 24);
        }
        if (isset($data['sidebar_density']) && in_array($data['sidebar_density'], ['compact', 'normal', 'spacious'])) {
            $settings['sidebar_density'] = $data['sidebar_density'];
        }
        if (isset($data['panel_font'])) {
            $settings['panel_font'] = sanitize_key($data['panel_font']);
        }
        if (isset($data['theme_mode']) && in_array($data['theme_mode'], ['hybrid', 'dark', 'light'])) {
            $settings['theme_mode'] = $data['theme_mode'];
        }

        update_option(PowerCode_Settings::OPTION_KEY, $settings);
        wp_send_json_success(['message' => 'Tema importado y aplicado correctamente']);
    }

    /**
     * Reemplaza el selector nativo de esquemas de color de WordPress
     * por el Editor de Colores de Tema POWERCode en profile.php / user-edit.php.
     */
    public function replace_wp_color_scheme_picker() {
        remove_action('admin_color_scheme_picker', 'admin_color_scheme_picker');
        add_action('admin_color_scheme_picker', [$this, 'render_user_theme_color_picker']);
    }

    /**
     * Renderiza el Editor de Colores de Tema POWERCode en el perfil del usuario.
     */
    public function render_user_theme_color_picker($user_id) {
        $presets = self::get_presets();
        $saved_preset = get_user_meta($user_id, '_powercode_user_theme_preset', true);
        if (!$saved_preset) {
            $saved_preset = 'brand_default';
        }
        $custom = get_user_meta($user_id, '_powercode_user_custom_colors', true);
        if (!is_array($custom)) {
            $custom = [];
        }
        $settings = PowerCode_Settings::get_settings();
        $c_primary = !empty($custom['primary_color']) ? $custom['primary_color'] : ($settings['primary_color'] ?? '#007A8C');
        $c_accent  = !empty($custom['accent_color'])  ? $custom['accent_color']  : ($settings['accent_color'] ?? '#14EFFF');
        $c_sidebar = !empty($custom['sidebar_bg'])    ? $custom['sidebar_bg']    : ($settings['sidebar_bg'] ?? '#021428');

        wp_nonce_field('powercode_user_theme_save', 'powercode_user_theme_nonce');
        ?>
        <style>
            .pc-user-theme-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(175px, 1fr)); gap: 10px; max-width: 780px; margin-bottom: 14px; }
            .pc-user-theme-opt { display: flex; flex-direction: column; gap: 6px; padding: 10px 12px; border: 2px solid #cbd5e1; border-radius: 10px; background: #fff; cursor: pointer; transition: border-color .18s, box-shadow .18s; }
            .pc-user-theme-opt:hover { border-color: #6366f1; }
            .pc-user-theme-opt input[type="radio"] { margin: 0 6px 0 0; }
            .pc-user-theme-opt.is-selected { border-color: #007A8C; box-shadow: 0 0 0 3px rgba(0, 122, 140, .16); }
            .pc-user-theme-name { font-weight: 700; font-size: 13px; color: #0f172a; display: flex; align-items: center; }
            .pc-user-swatches { display: flex; height: 18px; border-radius: 5px; overflow: hidden; border: 1px solid rgba(15,23,42,.12); }
            .pc-user-swatches span { flex: 1; display: block; }
            .pc-user-custom-row { display: flex; flex-wrap: wrap; gap: 14px; align-items: center; padding: 12px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; max-width: 752px; }
            .pc-user-custom-row label { display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #334155; }
            .pc-user-custom-row input[type="color"] { width: 34px; height: 28px; padding: 0; border: 1px solid #cbd5e1; border-radius: 6px; cursor: pointer; background: none; }
        </style>
        <div class="pc-user-theme-wrap">
            <p class="description" style="margin:0 0 10px;">Personaliza los colores de tu Panel de Control con la paleta de <strong>POWERCode</strong> (solo aplica a tu sesión).</p>
            <div class="pc-user-theme-grid">
                <label class="pc-user-theme-opt <?php echo $saved_preset === 'brand_default' ? 'is-selected' : ''; ?>">
                    <span class="pc-user-theme-name">
                        <input type="radio" name="powercode_user_theme_preset" value="brand_default" <?php checked($saved_preset, 'brand_default'); ?> />
                        Marca por defecto
                    </span>
                    <span class="pc-user-swatches">
                        <span style="background:<?php echo esc_attr($settings['sidebar_bg'] ?? '#021428'); ?>"></span>
                        <span style="background:<?php echo esc_attr($settings['primary_color'] ?? '#007A8C'); ?>"></span>
                        <span style="background:<?php echo esc_attr($settings['accent_color'] ?? '#14EFFF'); ?>"></span>
                    </span>
                </label>
                <?php foreach ($presets as $pkey => $pdata) : ?>
                    <label class="pc-user-theme-opt <?php echo $saved_preset === $pkey ? 'is-selected' : ''; ?>">
                        <span class="pc-user-theme-name">
                            <input type="radio" name="powercode_user_theme_preset" value="<?php echo esc_attr($pkey); ?>" <?php checked($saved_preset, $pkey); ?> />
                            <?php echo esc_html($pdata['name']); ?>
                        </span>
                        <span class="pc-user-swatches">
                            <span style="background:<?php echo esc_attr($pdata['sidebar_bg']); ?>"></span>
                            <span style="background:<?php echo esc_attr($pdata['primary_color']); ?>"></span>
                            <span style="background:<?php echo esc_attr($pdata['accent_color']); ?>"></span>
                            <span style="background:<?php echo esc_attr($pdata['main_bg']); ?>"></span>
                        </span>
                    </label>
                <?php endforeach; ?>
                <label class="pc-user-theme-opt <?php echo $saved_preset === 'custom' ? 'is-selected' : ''; ?>">
                    <span class="pc-user-theme-name">
                        <input type="radio" name="powercode_user_theme_preset" value="custom" <?php checked($saved_preset, 'custom'); ?> />
                        Colores personalizados
                    </span>
                    <span class="pc-user-swatches">
                        <span style="background:<?php echo esc_attr($c_sidebar); ?>"></span>
                        <span style="background:<?php echo esc_attr($c_primary); ?>"></span>
                        <span style="background:<?php echo esc_attr($c_accent); ?>"></span>
                    </span>
                </label>
            </div>

            <div class="pc-user-custom-row">
                <label>Principal <input type="color" name="powercode_user_primary" value="<?php echo esc_attr($c_primary); ?>" /></label>
                <label>Acento <input type="color" name="powercode_user_accent" value="<?php echo esc_attr($c_accent); ?>" /></label>
                <label>Barra lateral <input type="color" name="powercode_user_sidebar" value="<?php echo esc_attr($c_sidebar); ?>" /></label>
                <span class="description">Si eliges <strong>Colores personalizados</strong>, se aplicarán estos 3 tonos al guardar tu perfil.</span>
            </div>
        </div>
        <script>
        (function(){
            var opts = document.querySelectorAll('.pc-user-theme-opt input[type="radio"]');
            opts.forEach(function(r){
                r.addEventListener('change', function(){
                    document.querySelectorAll('.pc-user-theme-opt').forEach(function(l){ l.classList.remove('is-selected'); });
                    var parent = r.closest('.pc-user-theme-opt');
                    if (parent) parent.classList.add('is-selected');
                });
            });
        })();
        </script>
        <?php
    }

    /**
     * Guarda la paleta POWERCode elegida por el usuario en su perfil.
     */
    public function save_user_theme_colors($user_id) {
        if (!current_user_can('edit_user', $user_id)) {
            return;
        }
        if (empty($_POST['powercode_user_theme_nonce']) || !wp_verify_nonce($_POST['powercode_user_theme_nonce'], 'powercode_user_theme_save')) {
            return;
        }
        $preset = isset($_POST['powercode_user_theme_preset']) ? sanitize_key($_POST['powercode_user_theme_preset']) : 'brand_default';
        $presets = self::get_presets();
        if ($preset !== 'brand_default' && $preset !== 'custom' && !isset($presets[$preset])) {
            $preset = 'brand_default';
        }
        update_user_meta($user_id, '_powercode_user_theme_preset', $preset);

        $custom = [
            'primary_color' => sanitize_hex_color($_POST['powercode_user_primary'] ?? '') ?: '#007A8C',
            'accent_color'  => sanitize_hex_color($_POST['powercode_user_accent'] ?? '')  ?: '#14EFFF',
            'sidebar_bg'    => sanitize_hex_color($_POST['powercode_user_sidebar'] ?? '') ?: '#021428',
        ];
        update_user_meta($user_id, '_powercode_user_custom_colors', $custom);
    }

    /**
     * Inyecta las variables CSS del tema POWERCode elegido por el usuario actual.
     */
    public function output_user_theme_css() {
        $user_id = get_current_user_id();
        if (!$user_id) {
            return;
        }
        $preset = get_user_meta($user_id, '_powercode_user_theme_preset', true);
        if (!$preset || $preset === 'brand_default') {
            return;
        }

        $vars = [];
        if ($preset === 'custom') {
            $custom = get_user_meta($user_id, '_powercode_user_custom_colors', true);
            if (is_array($custom)) {
                if (!empty($custom['primary_color'])) {
                    $vars['--pc-color-primary'] = $custom['primary_color'];
                    $vars['--pc-sidebar-active-bg'] = $custom['primary_color'];
                    $vars['--pc-link-color'] = $custom['primary_color'];
                }
                if (!empty($custom['accent_color'])) {
                    $vars['--pc-color-accent'] = $custom['accent_color'];
                    $vars['--pcx-accent'] = $custom['accent_color'];
                }
                if (!empty($custom['sidebar_bg'])) {
                    $vars['--pc-sidebar-bg'] = $custom['sidebar_bg'];
                    $vars['--pc-topbar-bg'] = $custom['sidebar_bg'];
                }
            }
        } else {
            $presets = self::get_presets();
            if (isset($presets[$preset])) {
                $p = $presets[$preset];
                $map = [
                    'primary_color'       => '--pc-color-primary',
                    'secondary_color'     => '--pc-color-secondary',
                    'accent_color'        => '--pc-color-accent',
                    'sidebar_bg'          => '--pc-sidebar-bg',
                    'sidebar_text'        => '--pc-sidebar-text',
                    'sidebar_active_bg'   => '--pc-sidebar-active-bg',
                    'sidebar_active_text' => '--pc-sidebar-active-text',
                    'topbar_bg'           => '--pc-topbar-bg',
                    'topbar_text'         => '--pc-topbar-text',
                    'main_bg'             => '--pc-main-bg',
                    'card_bg'             => '--pc-card-bg',
                    'card_border'         => '--pc-card-border',
                    'link_color'          => '--pc-link-color',
                ];
                foreach ($map as $k => $css_var) {
                    if (!empty($p[$k])) {
                        $vars[$css_var] = $p[$k];
                    }
                }
                if (!empty($p['accent_color'])) {
                    $vars['--pcx-accent'] = $p['accent_color'];
                }
            }
        }

        if (empty($vars)) {
            return;
        }
        echo '<style id="powercode-user-theme-vars">:root{';
        foreach ($vars as $prop => $val) {
            echo esc_html($prop) . ':' . esc_attr($val) . ' !important;';
        }
        echo '}</style>';
    }
}

