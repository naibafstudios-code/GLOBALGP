<?php
/**
 * POWERCode Admin - Dashboard Customizer & SaaS Metrics
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Dashboard {

    public static function init() {
        $self = new self();
        remove_action('welcome_panel', 'wp_welcome_panel');
        add_action('welcome_panel',       [$self, 'render_saas_welcome_panel'], 1);
        add_action('wp_dashboard_setup',  [$self, 'register_metrics_widget']);
        add_action('admin_init',          [$self, 'ensure_welcome_panel_visible']);
    }

    public function ensure_welcome_panel_visible() {
        global $pagenow;
        if ($pagenow === 'index.php' && is_admin()) {
            $user_id = get_current_user_id();
            if ($user_id && get_user_meta($user_id, 'show_welcome_panel', true) !== '1') {
                update_user_meta($user_id, 'show_welcome_panel', '1');
            }
        }
    }

    /**
     * Registra el widget de métricas del sitio en la columna derecha para equilibrar el Escritorio
     */
    public function register_metrics_widget() {
        add_meta_box(
            'powercode_dashboard_overview',
            '<i class="fa-solid fa-chart-pie" style="color:var(--pc-color-primary); margin-right:6px;"></i> Resumen de la Plataforma',
            [$this, 'render_metrics_widget'],
            'dashboard',
            'side',
            'high'
        );
    }

    /**
     * Renderiza las tarjetas de estadísticas modernas
     */
    public function render_metrics_widget() {
        $posts    = wp_count_posts('post');
        $pages    = wp_count_posts('page');
        $users    = count_users();
        $comments = wp_count_comments();
        ?>
        <div class="powercode-stats-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(130px, 1fr)); gap:12px; margin-bottom:16px;">
            <div class="powercode-stat-card" style="background:var(--pc-bg-canvas); border:1px solid var(--pc-border-default); border-radius:var(--pc-radius-md); padding:14px; text-align:center;">
                <div style="font-size:11.5px; font-weight:600; color:var(--pc-text-muted); margin-bottom:4px;">Entradas Activas</div>
                <div style="font-size:24px; font-weight:800; color:var(--pc-text-heading);"><?php echo intval($posts->publish); ?></div>
            </div>
            <div class="powercode-stat-card" style="background:var(--pc-bg-canvas); border:1px solid var(--pc-border-default); border-radius:var(--pc-radius-md); padding:14px; text-align:center;">
                <div style="font-size:11.5px; font-weight:600; color:var(--pc-text-muted); margin-bottom:4px;">Páginas Publicadas</div>
                <div style="font-size:24px; font-weight:800; color:var(--pc-text-heading);"><?php echo intval($pages->publish); ?></div>
            </div>
            <div class="powercode-stat-card" style="background:var(--pc-bg-canvas); border:1px solid var(--pc-border-default); border-radius:var(--pc-radius-md); padding:14px; text-align:center;">
                <div style="font-size:11.5px; font-weight:600; color:var(--pc-text-muted); margin-bottom:4px;">Usuarios Registrados</div>
                <div style="font-size:24px; font-weight:800; color:var(--pc-text-heading);"><?php echo intval($users['total_users']); ?></div>
            </div>
            <div class="powercode-stat-card" style="background:var(--pc-bg-canvas); border:1px solid var(--pc-border-default); border-radius:var(--pc-radius-md); padding:14px; text-align:center;">
                <div style="font-size:11.5px; font-weight:600; color:var(--pc-text-muted); margin-bottom:4px;">Comentarios</div>
                <div style="font-size:24px; font-weight:800; color:var(--pc-text-heading);"><?php echo intval($comments->approved); ?></div>
            </div>
        </div>
        <div style="font-size:12px; color:var(--pc-text-muted); display:flex; justify-content:space-between; align-items:center;">
            <span>Plataforma optimizada por <strong>POWERCode</strong></span>
            <a href="<?php echo esc_url(admin_url('admin.php?page=powercode-settings')); ?>" class="button button-secondary" style="font-size:12px;">
                <i class="fa-solid fa-sliders" style="margin-right:4px;"></i> Personalizar Panel
            </a>
        </div>
        <?php
    }

    /**
     * Renderiza el Banner de Bienvenida SaaS
     */
    public function render_saas_welcome_panel() {
        $settings   = PowerCode_Settings::get_settings();
        $brand_name = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        $user       = wp_get_current_user();
        $user_name  = !empty($user->display_name) ? $user->display_name : 'Administrador';
        ?>
        <div class="powercode-saas-welcome-card" style="background:linear-gradient(135deg, var(--pc-bg-card) 0%, var(--pc-bg-canvas) 100%); border:1px solid var(--pc-border-default); border-radius:var(--pc-radius-xl); padding:28px; box-shadow:var(--pc-shadow-sm); margin-bottom:20px;">
            <div style="display:inline-block; font-size:10px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:var(--pc-color-primary); background:var(--pc-color-primary-subtle); padding:4px 10px; border-radius:var(--pc-radius-full); margin-bottom:12px;">
                PANEL EMPRESARIAL PRO
            </div>
            <h2 style="font-size:24px; font-weight:800; color:var(--pc-text-heading); margin:0 0 8px 0;">
                Hola, <?php echo esc_html($user_name); ?> 👋
            </h2>
            <p style="font-size:14px; color:var(--pc-text-muted); margin:0 0 20px 0; max-width:650px;">
                Bienvenido al centro de gestión de <strong><?php echo esc_html($brand_name); ?></strong>. Desde aquí tienes control total sobre tus contenidos, medios y configuraciones generales.
            </p>
            <div class="powercode-welcome-actions" style="display:flex; flex-wrap:wrap; gap:10px;">
                <a href="<?php echo esc_url(admin_url('post-new.php')); ?>" class="button button-primary" style="display:inline-flex; align-items:center; gap:6px;">
                    <i class="fa-solid fa-pen-to-square"></i> Nueva Entrada
                </a>
                <a href="<?php echo esc_url(admin_url('post-new.php?post_type=page')); ?>" class="button button-secondary" style="display:inline-flex; align-items:center; gap:6px;">
                    <i class="fa-solid fa-file-circle-plus"></i> Nueva Página
                </a>
                <a href="<?php echo esc_url(admin_url('media-new.php')); ?>" class="button button-secondary" style="display:inline-flex; align-items:center; gap:6px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Subir Medios
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=powercode-settings')); ?>" class="button button-secondary" style="display:inline-flex; align-items:center; gap:6px;">
                    <i class="fa-solid fa-sliders"></i> Ajustes POWERCode
                </a>
                <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener noreferrer" class="button button-secondary" style="display:inline-flex; align-items:center; gap:6px;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Ver Sitio Web
                </a>
            </div>
        </div>
        <?php
    }
}
