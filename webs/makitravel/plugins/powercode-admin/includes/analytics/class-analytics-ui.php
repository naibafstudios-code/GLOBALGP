<?php
/**
 * POWERCode Admin - Analytics Visual UI & Interactive Charts
 *
 * Renders the dedicated Analytics page, dashboard widgets, responsive SVG charts
 * and data tables fully themed via CSS tokens.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Analytics_UI {

    public static function init() {
        $self = new self();
        add_action('admin_menu',            [$self, 'register_menu_page'], 20);
        add_action('wp_dashboard_setup',    [$self, 'register_dashboard_widget']);
        add_action('admin_enqueue_scripts', [$self, 'enqueue_assets']);
        add_action('wp_ajax_powercode_analytics_data', [$self, 'ajax_get_analytics_data']);
    }

    public function register_menu_page() {
        add_submenu_page(
            'pc-panel',
            'Analítica & Tráfico',
            'Analítica & Tráfico',
            'powercode_view_analytics',
            'powercode-analytics',
            [$this, 'render_analytics_page']
        );
    }

    public function register_dashboard_widget() {
        wp_add_dashboard_widget(
            'powercode_analytics_dashboard_widget',
            '<i class="fa-solid fa-chart-line" style="color:var(--pc-color-primary); margin-right:6px;"></i> Tráfico & Visitantes en Vivo (POWERCode)',
            [$this, 'render_dashboard_widget_content']
        );
    }

    public function enqueue_assets($hook) {
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        $is_analytics = ($hook === 'powercode_page_powercode-analytics') || (isset($_GET['page']) && $_GET['page'] === 'powercode-analytics');
        $is_dash      = ($hook === 'index.php');

        if ($is_analytics || $is_dash) {
            $ver = (defined('WP_DEBUG') && WP_DEBUG) ? time() : POWERCODE_VERSION;

            wp_enqueue_style(
                'powercode-analytics-css',
                POWERCODE_URL . 'assets/css/analytics.css',
                ['powercode-tokens'],
                $ver
            );

            wp_enqueue_script(
                'powercode-analytics-js',
                POWERCODE_URL . 'assets/js/analytics.js',
                [],
                $ver,
                true
            );

            wp_localize_script('powercode-analytics-js', 'powerCodeAnalyticsData', [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('powercode_analytics_ui_nonce'),
            ]);
        }
    }

    /**
     * Endpoint AJAX para alternar rangos de tiempo instantáneamente
     */
    public function ajax_get_analytics_data() {
        check_ajax_referer('powercode_analytics_ui_nonce', 'nonce');
        if (!current_user_can('powercode_view_analytics') && !current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'No autorizado']);
        }

        $days = isset($_POST['days']) ? (int)$_POST['days'] : 7;
        $days = max(1, min(90, $days));

        $data = [
            'summary'   => PowerCode_Analytics_DB::get_summary($days),
            'timeline'  => PowerCode_Analytics_DB::get_timeline($days),
            'top_pages' => PowerCode_Analytics_DB::get_top_pages($days, 10),
            'referrers' => PowerCode_Analytics_DB::get_referrers($days),
            'devices'   => PowerCode_Analytics_DB::get_devices($days),
            'days'      => $days
        ];

        wp_send_json_success($data);
    }

    /**
     * Renderiza el widget en el Dashboard principal de WordPress
     */
    public function render_dashboard_widget_content() {
        $summary = PowerCode_Analytics_DB::get_summary(7);
        ?>
        <div class="powercode-dash-analytics-widget">
            <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px; margin-bottom:14px;">
                <div style="background:var(--pc-bg-canvas); padding:10px; border-radius:var(--pc-radius-md); text-align:center; border:1px solid var(--pc-border-default);">
                    <div style="font-size:11px; color:var(--pc-text-muted); font-weight:600;">Visitantes (7d)</div>
                    <div style="font-size:18px; font-weight:800; color:var(--pc-color-primary);"><?php echo number_format($summary['unique_visitors']); ?></div>
                </div>
                <div style="background:var(--pc-bg-canvas); padding:10px; border-radius:var(--pc-radius-md); text-align:center; border:1px solid var(--pc-border-default);">
                    <div style="font-size:11px; color:var(--pc-text-muted); font-weight:600;">Vistas Totales</div>
                    <div style="font-size:18px; font-weight:800; color:var(--pc-text-heading);"><?php echo number_format($summary['total_views']); ?></div>
                </div>
                <div style="background:var(--pc-bg-canvas); padding:10px; border-radius:var(--pc-radius-md); text-align:center; border:1px solid var(--pc-border-default);">
                    <div style="font-size:11px; color:var(--pc-text-muted); font-weight:600;">Prom. Vistas/Visita</div>
                    <div style="font-size:18px; font-weight:800; color:var(--pc-text-heading);"><?php echo esc_html($summary['avg_views']); ?></div>
                </div>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:11.5px; color:var(--pc-text-muted);"><i class="fa-solid fa-bolt" style="color:var(--pc-color-primary); margin-right:4px;"></i> 100% Verídico sin bots</span>
                <a href="<?php echo esc_url(admin_url('admin.php?page=powercode-analytics')); ?>" class="button button-primary" style="font-size:12px;">
                    Ver Analítica Completa &rarr;
                </a>
            </div>
        </div>
        <?php
    }

    /**
     * Renderiza la página completa de Analítica & Tráfico
     */
    public function render_analytics_page() {
        if (!current_user_can('powercode_view_analytics') && !current_user_can('manage_options')) return;

        $settings  = PowerCode_Settings::get_settings();
        $brand     = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        $logo      = !empty($settings['custom_logo_url']) ? $settings['custom_logo_url'] : '';
        $summary   = PowerCode_Analytics_DB::get_summary(7);
        $timeline  = PowerCode_Analytics_DB::get_timeline(7);
        $top_pages = PowerCode_Analytics_DB::get_top_pages(7, 10);
        $referrers = PowerCode_Analytics_DB::get_referrers(7);
        $devices   = PowerCode_Analytics_DB::get_devices(7);
        ?>
        <div class="wrap powercode-analytics-wrap">
            <!-- Header -->
            <div class="powercode-analytics-header">
                <div class="analytics-header-left">
                    <div class="analytics-logo-badge">
                        <?php if ($logo) : ?>
                            <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($brand); ?>" />
                        <?php else : ?>
                            <i class="fa-solid fa-chart-line"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h1><?php echo esc_html($brand); ?> <span>Analítica</span></h1>
                        <p>Métricas de tráfico 100% verídicas &middot; Filtro anti-bots activo &middot; Respeto a la privacidad</p>
                    </div>
                </div>
                <div class="analytics-header-right">
                    <div class="analytics-range-selector">
                        <button type="button" class="analytics-range-btn" data-days="1">Hoy</button>
                        <button type="button" class="analytics-range-btn active" data-days="7">Últimos 7 días</button>
                        <button type="button" class="analytics-range-btn" data-days="30">Últimos 30 días</button>
                    </div>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="analytics-kpi-grid">
                <div class="analytics-kpi-card">
                    <div class="kpi-icon-wrap icon-primary"><i class="fa-solid fa-users"></i></div>
                    <div class="kpi-content">
                        <span class="kpi-title">Visitantes Únicos Reales</span>
                        <div class="kpi-value" id="kpi-unique-visitors"><?php echo number_format($summary['unique_visitors']); ?></div>
                        <span class="kpi-subtitle">Personas físicas no duplicadas</span>
                    </div>
                </div>

                <div class="analytics-kpi-card">
                    <div class="kpi-icon-wrap icon-secondary"><i class="fa-solid fa-eye"></i></div>
                    <div class="kpi-content">
                        <span class="kpi-title">Páginas Vistas (Pageviews)</span>
                        <div class="kpi-value" id="kpi-total-views"><?php echo number_format($summary['total_views']); ?></div>
                        <span class="kpi-subtitle">Total de impactos limpios</span>
                    </div>
                </div>

                <div class="analytics-kpi-card">
                    <div class="kpi-icon-wrap icon-accent"><i class="fa-solid fa-trophy"></i></div>
                    <div class="kpi-content">
                        <span class="kpi-title">Artículo / Página Estrella</span>
                        <div class="kpi-value kpi-value-text" id="kpi-top-page" title="<?php echo esc_attr($summary['top_page']); ?>">
                            <?php echo esc_html(self::truncate($summary['top_page'], 24)); ?>
                        </div>
                        <span class="kpi-subtitle" id="kpi-top-page-views"><?php echo number_format($summary['top_page_views']); ?> visitas registradas</span>
                    </div>
                </div>

                <div class="analytics-kpi-card">
                    <div class="kpi-icon-wrap icon-info"><i class="fa-solid fa-arrow-trend-up"></i></div>
                    <div class="kpi-content">
                        <span class="kpi-title">Vistas por Visitante</span>
                        <div class="kpi-value" id="kpi-avg-views"><?php echo esc_html($summary['avg_views']); ?></div>
                        <span class="kpi-subtitle">Profundidad media de navegación</span>
                    </div>
                </div>
            </div>

            <!-- Interactive Chart Section -->
            <div class="analytics-section-card">
                <div class="section-card-header">
                    <h2><i class="fa-solid fa-chart-area"></i> Evolución de Tráfico en el Tiempo</h2>
                    <div class="chart-legend">
                        <span class="legend-item"><span class="legend-dot dot-pageviews"></span> Páginas Vistas</span>
                        <span class="legend-item"><span class="legend-dot dot-visitors"></span> Visitantes Únicos</span>
                    </div>
                </div>
                <div class="analytics-chart-container" id="powercode-analytics-chart">
                    <!-- SVG renderizado dinámicamente por JS -->
                    <svg id="analytics-svg-chart" viewBox="0 0 900 280" preserveAspectRatio="none"></svg>
                    <div id="analytics-chart-tooltip" class="analytics-chart-tooltip"></div>
                </div>
            </div>

            <!-- Two-Column Grid: Top Pages & Traffic Sources -->
            <div class="analytics-data-grid">
                <!-- Col 1: Top Artículos y Páginas -->
                <div class="analytics-section-card">
                    <div class="section-card-header">
                        <h2><i class="fa-solid fa-newspaper"></i> Top Artículos y Páginas Más Leídas</h2>
                    </div>
                    <div class="analytics-table-wrap">
                        <table class="analytics-table" id="analytics-top-pages-table">
                            <thead>
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Página / Entrada</th>
                                    <th style="width:100px; text-align:right;">Visitas</th>
                                    <th style="width:140px;">Distribución</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($top_pages)): ?>
                                    <?php $rank = 1; foreach ($top_pages as $page): ?>
                                    <tr>
                                        <td class="rank-col"><?php echo $rank++; ?></td>
                                        <td class="title-col">
                                            <a href="<?php echo esc_url($page['url']); ?>" target="_blank" class="page-link" title="<?php echo esc_attr($page['page_title']); ?>">
                                                <?php echo esc_html(self::truncate($page['page_title'], 48)); ?>
                                            </a>
                                            <span class="type-badge"><?php echo esc_html(strtoupper($page['post_type'])); ?></span>
                                        </td>
                                        <td class="views-col"><?php echo number_format($page['views']); ?></td>
                                        <td class="bar-col">
                                            <div class="analytics-progress-track">
                                                <div class="analytics-progress-bar" style="width: <?php echo esc_attr($page['percentage']); ?>%;"></div>
                                            </div>
                                            <span class="progress-label"><?php echo esc_html($page['percentage']); ?>%</span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align:center; padding:32px; color:var(--pc-text-muted);">
                                            No hay visitas registradas aún. Navega por el sitio en modo incógnito para registrar tus primeras visitas verídicas.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Col 2: Fuentes y Dispositivos -->
                <div style="display:flex; flex-direction:column; gap:20px;">
                    <!-- Origen de Tráfico -->
                    <div class="analytics-section-card">
                        <div class="section-card-header">
                            <h2><i class="fa-solid fa-compass"></i> Origen del Tráfico (Referrers)</h2>
                        </div>
                        <div class="analytics-referrers-list" id="analytics-referrers-list">
                            <?php if (!empty($referrers)): ?>
                                <?php foreach ($referrers as $ref): ?>
                                <div class="referrer-item">
                                    <span class="referrer-name">
                                        <i class="fa-solid fa-arrow-right-to-bracket" style="color:var(--pc-color-primary); margin-right:8px;"></i>
                                        <?php echo esc_html($ref['referrer_domain']); ?>
                                    </span>
                                    <span class="referrer-badge"><?php echo number_format($ref['views']); ?> vistas</span>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p style="font-size:13px; color:var(--pc-text-muted); margin:12px 0;">Todo el tráfico actual es directo.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Dispositivos -->
                    <div class="analytics-section-card">
                        <div class="section-card-header">
                            <h2><i class="fa-solid fa-mobile-screen-button"></i> Dispositivos de Lectura</h2>
                        </div>
                        <div class="analytics-devices-wrap" id="analytics-devices-wrap">
                            <?php
                            $dev_labels = [
                                'desktop' => ['name' => 'Computadoras de Escritorio', 'icon' => 'fa-desktop'],
                                'mobile'  => ['name' => 'Teléfonos Móviles', 'icon' => 'fa-mobile-screen'],
                                'tablet'  => ['name' => 'Tablets', 'icon' => 'fa-tablet-screen-button']
                            ];
                            foreach (['desktop', 'mobile', 'tablet'] as $d_key):
                                $d_data = isset($devices[$d_key]) ? $devices[$d_key] : ['count' => 0, 'percentage' => 0];
                                $d_info = $dev_labels[$d_key];
                            ?>
                            <div class="device-row">
                                <div class="device-info">
                                    <i class="fa-solid <?php echo esc_attr($d_info['icon']); ?>"></i>
                                    <span><?php echo esc_html($d_info['name']); ?></span>
                                </div>
                                <div class="device-stats">
                                    <span class="device-count"><?php echo number_format($d_data['count']); ?> (<?php echo esc_html($d_data['percentage']); ?>%)</span>
                                </div>
                                <div class="analytics-progress-track" style="grid-column: 1 / -1; margin-top:4px;">
                                    <div class="analytics-progress-bar" style="width: <?php echo esc_attr($d_data['percentage']); ?>%;"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            window.powerCodeInitialTimeline = <?php echo json_encode($timeline); ?>;
        </script>
        <?php
    }

    /**
     * Trunca cadenas de forma segura con o sin la extensión mbstring
     */
    private static function truncate($text, $length = 40) {
        $text = (string) $text;
        if (function_exists('mb_strimwidth')) {
            return mb_strimwidth($text, 0, $length, '...');
        }
        return (strlen($text) > $length) ? substr($text, 0, $length) . '...' : $text;
    }
}

