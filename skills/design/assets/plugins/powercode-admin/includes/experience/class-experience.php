<?php
/**
 * POWERCode Admin - Premium Panel Experience
 *
 * Panel de control visual con marca del cliente, PIFA (mascota guía),
 * rachas de actividad, métricas para editores y transiciones de carga.
 *
 * @package POWERCode_Admin
 * @version 4.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Experience {

    const PAGE_SLUG = 'pc-panel';
    const CAP       = 'powercode_access_panel';

    public static function init() {
        $self = new self();

        add_action('admin_menu',            [$self, 'register_panel_page'], 1);
        add_action('admin_init',            [$self, 'ensure_capabilities']);
        add_action('admin_init',            [$self, 'redirect_dashboard'], 15);
        add_action('admin_init',            [$self, 'seed_history'], 20);
        add_action('admin_enqueue_scripts', [$self, 'enqueue_assets'], 100);
        add_filter('admin_body_class',      [$self, 'admin_body_class']);
        add_filter('login_redirect',        [$self, 'login_redirect'], 20, 3);
        add_action('wp_dashboard_setup',    [$self, 'dashboard_shortcut']);
        add_action('wp_ajax_powercode_pifa_tour', [$self, 'ajax_tour_done']);
    }

    /** Marca el tour de PIFA como completado para el usuario actual. */
    public function ajax_tour_done() {
        check_ajax_referer('powercode_experience_nonce', 'nonce');
        update_user_meta(get_current_user_id(), '_powercode_pifa_tour', 1);
        wp_send_json_success();
    }

    /** El dueño del negocio (editor) vive en su panel: el escritorio crudo de
     *  WordPress sería un segundo "inicio" duplicado y sin marca. */
    public function redirect_dashboard() {
        if (wp_doing_ajax() || !current_user_can(self::CAP) || current_user_can('manage_options')) {
            return;
        }
        $pagenow = isset($GLOBALS['pagenow']) ? $GLOBALS['pagenow'] : '';
        if ($pagenow === 'index.php' && empty($_GET['page'])) {
            wp_safe_redirect(admin_url('admin.php?page=' . self::PAGE_SLUG));
            exit;
        }
    }

    /** Crea y otorga la capacidad del panel a administradores y editores. */
    public function ensure_capabilities() {
        if (get_option('powercode_experience_caps_v1')) {
            return;
        }
        foreach (['administrator', 'editor'] as $role_name) {
            $role = get_role($role_name);
            if ($role) {
                $role->add_cap(self::CAP);
                $role->add_cap('powercode_view_analytics');
            }
        }
        update_option('powercode_experience_caps_v1', 1, false);
    }

    /** Siembra el historial real de publicaciones una sola vez. */
    public function seed_history() {
        if (class_exists('PowerCode_Activity')) {
            PowerCode_Activity::seed_publish_history();
        }
    }

    /** Entrada del menú: el panel es la primera opción del cliente. */
    public function register_panel_page() {
        add_menu_page(
            'Panel de Control',
            'Panel',
            self::CAP,
            self::PAGE_SLUG,
            [$this, 'render_panel'],
            'dashicons-chart-area',
            2
        );
    }

    /** El editor aterriza siempre en su panel, no en el escritorio crudo de WordPress. */
    public function login_redirect($redirect, $request, $user) {
        if ($user instanceof WP_User && user_can($user, self::CAP) && empty($request)) {
            return admin_url('admin.php?page=' . self::PAGE_SLUG);
        }
        return $redirect;
    }

    public function admin_body_class($classes) {
        if (isset($_GET['page']) && $_GET['page'] === self::PAGE_SLUG) {
            $classes .= ' pcx-panel-page';
        }
        return $classes;
    }

    /** Acceso directo desde el escritorio clásico. */
    public function dashboard_shortcut() {
        remove_action('welcome_panel', 'wp_welcome_panel');
        add_action('welcome_panel', function () {
            $url = admin_url('admin.php?page=' . self::PAGE_SLUG);
            echo '<div style="padding:26px;border-radius:18px;background:linear-gradient(120deg,#0b1a5e,#173a8a);color:#fff;">'
                . '<p style="margin:0 0 6px;font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:#f2b705;font-weight:700;">Panel de control</p>'
                . '<h2 style="margin:0 0 6px;font-size:24px;color:#fff;">Tu centro de mando está listo</h2>'
                . '<p style="margin:0 0 16px;color:rgba(255,255,255,.75);">Métricas, rachas y PIFA te esperan en el panel visual.</p>'
                . '<a href="' . esc_url($url) . '" style="display:inline-block;background:#f2b705;color:#0b1a5e;font-weight:700;padding:10px 18px;border-radius:10px;text-decoration:none;">Abrir mi panel</a>'
                . '</div>';
        });
    }

    /** Assets del panel (globales: transiciones en todo el admin). */
    public function enqueue_assets($hook) {
        $ver = (defined('WP_DEBUG') && WP_DEBUG) ? time() : POWERCODE_VERSION;
        $is_panel = isset($_GET['page']) && $_GET['page'] === self::PAGE_SLUG;

        wp_enqueue_style(
            'powercode-experience',
            POWERCODE_URL . 'assets/css/experience.css',
            ['powercode-tokens'],
            $ver
        );

        wp_enqueue_script(
            'powercode-experience',
            POWERCODE_URL . 'assets/js/experience.js',
            [],
            $ver,
            true
        );

        $settings = PowerCode_Settings::get_settings();
        $data = [
            'ajaxUrl'  => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('powercode_experience_nonce'),
            'isPanel'  => $is_panel,
            'brand'    => !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name'),
            'pifa'     => POWERCODE_URL . 'assets/img/pifa/',
            'siteUrl'  => home_url('/'),
            'panelUrl' => admin_url('admin.php?page=' . self::PAGE_SLUG),
            'tourDone' => (bool) get_user_meta(get_current_user_id(), '_powercode_pifa_tour', true),
            'phrases'  => [
                'CARGANDO PANEL DE CONTROL',
                'ENTRANDO A REPOSITORIO DE ARTÍCULOS',
                'PREPARANDO TUS MÉTRICAS',
                'SINCRONIZANDO TU MARCA',
                'ABRIENDO EL ESTUDIO DE CONTENIDO',
            ],
        ];

        if ($is_panel) {
            $data['insights'] = $this->build_insights();
        }

        wp_localize_script('powercode-experience', 'PCX', $data);
    }

    /** Mensajes variables de PIFA según datos reales. */
    private function build_insights() {
        $stats = PowerCode_Activity::range_stats(30);
        $posts = PowerCode_Activity::posts_stats();
        $streak = PowerCode_Activity::get_streak();
        $top = PowerCode_Activity::top_pages(30, 1);
        $list = [];

        $delta = (int) $stats['visitors_delta'];
        if ($stats['visitors'] > 0 && $delta > 0) {
            $list[] = [
                'emote' => 'excited',
                'text'  => '¡Mira ese crecimiento! El último mes tuviste un ' . $delta . '% más de visitantes. Eso se llama constancia.',
            ];
        } elseif ($stats['visitors'] > 0) {
            $list[] = [
                'emote' => 'happy',
                'text'  => 'Este mes te visitaron ' . number_format_i18n($stats['visitors']) . ' personas. Con un artículo nuevo por semana, esa curva sube.',
            ];
        } else {
            $list[] = [
                'emote' => 'curious',
                'text'  => 'Aún estoy reuniendo datos de visitas. Comparte tu web hoy y mañana te muestro la primera curva.',
            ];
        }

        if ($posts['last_30'] > 0) {
            $list[] = [
                'emote' => 'magic',
                'text'  => 'Publicaste ' . $posts['last_30'] . ' artículo' . ($posts['last_30'] === 1 ? '' : 's') . ' en los últimos 30 días. Tu blog está trabajando por ti.',
            ];
        } else {
            $list[] = [
                'emote' => 'work',
                'text'  => 'Tu blog está esperando su próximo artículo. Te acompaño: son 4 pasos y queda publicado.',
            ];
        }

        if ($streak['current'] >= 3) {
            $list[] = [
                'emote' => 'cool',
                'text'  => 'Llevas ' . $streak['current'] . ' días de racha entrando al panel. Estás imparable.',
            ];
        } elseif ($streak['current'] === 2) {
            $list[] = [
                'emote' => 'wink',
                'text'  => 'Dos días seguidos por aquí. Mañana completas tu primer hito de racha.',
            ];
        } else {
            $list[] = [
                'emote' => 'happy',
                'text'  => 'Entra un momento cada día y construye tu racha. Yo llevo la cuenta por ti.',
            ];
        }

        if (!empty($top) && !empty($top[0]['page_title'])) {
            $list[] = [
                'emote' => 'love',
                'text'  => 'Tu contenido más leído este mes es “' . $top[0]['page_title'] . '”. Ese tema le importa a tu audiencia.',
            ];
        }

        $list[] = [
            'emote' => 'sleep',
            'text'  => 'Consejo tranquilo: revisa tus métricas una vez por semana, no cada hora. Yo te aviso cuando haya algo importante.',
        ];
        $list[] = [
            'emote' => 'alert',
            'text'  => 'Si algo se ve raro en tu web, escríbeme desde Contacto. Reviso y te respondo el mismo día.',
        ];

        return $list;
    }

    /** Fecha en español, sin depender del locale de WordPress. */
    public static function fecha_es($timestamp, $short = false) {
        $dias  = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
        $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        $ts = (int) $timestamp;
        $dia = (int) date('j', $ts);
        $mes = (int) date('n', $ts) - 1;
        if ($short) {
            return $dia . ' ' . substr($meses[$mes], 0, 3) . ' ' . date('Y', $ts);
        }
        return $dias[(int) date('w', $ts)] . ', ' . $dia . ' de ' . $meses[$mes];
    }

    /** Iconos de línea usados en el panel (sin CDN). */
    public static function icon($name, $size = 20) {
        $paths = [
            'home'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/>',
            'chart'    => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>',
            'file'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h5"/>',
            'guide'    => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 3.6 2.3c-.7.4-1.1 1-1.1 1.8v.4"/><path d="M12 17.2h.01"/>',
            'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/>',
            'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
            'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
            'search'   => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.6-3.6"/>',
            'flame'    => '<path d="M12 2s5 5 5 9a5 5 0 0 1-10 0c0-1.4.6-2.7 1.4-3.7C8.9 8.8 10 10 10 10s-.5-4 2-8z"/>',
            'up'       => '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
            'down'     => '<path d="M7 7l10 10"/><path d="M17 8v9H8"/>',
            'plus'     => '<path d="M12 5v14M5 12h14"/>',
            'eye'      => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
            'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'sparkle'  => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M18.5 15.5l.7 2 2 .7-2 .7-.7 2-.7-2-2-.7 2-.7z"/>',
            'book'     => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
            'check'    => '<path d="M20 6 9 17l-5-5"/>',
            'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9"/><path d="M16 3.1a4 4 0 0 1 0 7.8"/>',
            'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
            'chevron'  => '<path d="m9 18 6-6-6-6"/>',
            'compass'  => '<circle cx="12" cy="12" r="9"/><path d="m16.2 7.8-2.1 6.3-6.3 2.1 2.1-6.3z"/>',
            'medal'    => '<circle cx="12" cy="15" r="6"/><path d="M8.5 9.5 7 2h10l-1.5 7.5"/><path d="m12 12.5.9 1.8 2 .3-1.4 1.4.3 2-1.8-.9-1.8.9.3-2-1.4-1.4 2-.3z"/>',
            'chat'     => '<path d="M21 12a8 8 0 0 1-8 8H7l-4 3V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/><path d="M8 11h.01M12 11h.01M16 11h.01"/>',
            'palette'  => '<circle cx="12" cy="12" r="9"/><circle cx="8.5" cy="9" r="1"/><circle cx="15.5" cy="9" r="1"/><circle cx="8.5" cy="15" r="1"/><path d="M12 21a9 9 0 0 1 0-18c5 0 9 3.6 9 8 0 2.2-1.8 4-4 4h-1.5a2 2 0 0 0-1.4 3.4A1.7 1.7 0 0 1 12 21z"/>',
            'puzzle'   => '<path d="M20 12h-2a2 2 0 1 1 0-4h2V4h-4v2a2 2 0 1 1-4 0V4H8v4H6a2 2 0 1 0 0 4h2v4h4v-2a2 2 0 1 1 4 0v2h4z"/>',
            'tool'     => '<path d="M14.7 6.3a4 4 0 0 0 5 5l-9.4 9.4a2.1 2.1 0 0 1-3-3z"/><path d="M14.7 6.3 17.5 3.5a4 4 0 0 1 3 3l-2.8 2.8"/>',
        ];
        $path = isset($paths[$name]) ? $paths[$name] : $paths['sparkle'];
        return '<svg class="pcx-i" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
    }

    /** Dibuja el panel completo. */
    public function render_panel() {
        if (!current_user_can(self::CAP)) {
            wp_die('No tienes permisos para acceder a este panel.', 'Acceso restringido', ['response' => 403]);
        }

        $settings = PowerCode_Settings::get_settings();
        $brand    = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        $logo     = !empty($settings['custom_logo_url']) ? $settings['custom_logo_url'] : get_site_icon_url(128);
        $accent   = !empty($settings['accent_color']) ? $settings['accent_color'] : '#f2b705';
        $user     = wp_get_current_user();

        $stats      = PowerCode_Activity::range_stats(30);
        $prev       = PowerCode_Activity::range_stats(60);
        $timeline   = PowerCode_Activity::timeline(14);
        $posts      = PowerCode_Activity::posts_stats();
        $streak     = PowerCode_Activity::get_streak();
        $grid       = PowerCode_Activity::get_grid(26);
        $top_pages  = PowerCode_Activity::top_pages(30, 5);
        $devices    = PowerCode_Activity::devices(30);
        $recent     = PowerCode_Activity::recent_posts(5);
        $insights   = $this->build_insights();
        $first_name = $user->first_name ? $user->first_name : $user->display_name;

        $views_max = 1;
        $vis_max   = 1;
        foreach ($timeline as $point) {
            $views_max = max($views_max, (int) $point['pageviews']);
            $vis_max   = max($vis_max, (int) $point['visitors']);
        }

        // Semana actual (lunes a domingo) para la tira de racha.
        $week_labels = ['L', 'M', 'M', 'J', 'V', 'S', 'D'];
        $today_ts    = strtotime(current_time('Y-m-d'));
        $monday_ts   = strtotime('-' . ((int) gmdate('N', $today_ts) - 1) . ' days', $today_ts);
        $week_days   = [];
        $days_map    = PowerCode_Activity::get_days();
        for ($i = 0; $i < 7; $i++) {
            $ts = strtotime('+' . $i . ' days', $monday_ts);
            $d  = gmdate('Y-m-d', $ts);
            $week_days[] = [
                'label' => $week_labels[$i],
                'date'  => $d,
                'done'  => !empty($days_map[$d]) && (int) ($days_map[$d]['total'] ?? 0) > 0,
                'today' => $d === gmdate('Y-m-d', $today_ts),
            ];
        }

        $device_total = 0;
        if (is_array($devices)) {
            foreach ($devices as $device) {
                $device_total += isset($device['count']) ? (int) $device['count'] : 0;
            }
        }

        include POWERCODE_PATH . 'includes/experience/views/panel.php';
    }
}
