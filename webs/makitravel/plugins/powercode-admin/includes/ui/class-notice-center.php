<?php
/**
 * POWERCode Admin - Notifications Center (Drawer)
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Notice_Center {

    public static function init() {
        $self = new self();
        add_action('admin_footer', [$self, 'render_notice_drawer_dom']);
    }

    /**
     * Renderiza la estructura DOM del panel deslizante de notificaciones
     */
    public function render_notice_drawer_dom() {
        if (!is_admin()) return;

        $settings = PowerCode_Settings::get_settings();
        if (empty($settings['enable_notices_drawer'])) {
            return;
        }
        ?>
        <div id="powercode-notice-drawer-overlay" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(15,23,42,0.6); backdrop-filter:blur(3px); z-index:999990; opacity:0; transition:opacity 0.25s ease;"></div>
        <div id="powercode-notice-drawer" role="dialog" aria-modal="true" aria-label="Centro de Notificaciones" style="position:fixed; top:0; right:-420px; width:400px; max-width:90vw; height:100vh; background:var(--pc-bg-surface); border-left:1px solid var(--pc-border-default); box-shadow:var(--pc-shadow-xl); z-index:999995; display:flex; flex-direction:column; transition:right 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
            <div class="powercode-drawer-header" style="padding:16px 20px; border-bottom:1px solid var(--pc-border-default); display:flex; align-items:center; justify-content:space-between;">
                <span style="font-weight:700; font-size:15px; color:var(--pc-text-heading); display:flex; align-items:center; gap:8px;">
                    <i class="fa-solid fa-bell" style="color:var(--pc-color-primary);"></i> Centro de Notificaciones
                </span>
                <button type="button" class="powercode-drawer-close" aria-label="Cerrar" style="background:none; border:none; font-size:22px; cursor:pointer; color:var(--pc-text-muted); line-height:1;">&times;</button>
            </div>
            <div class="powercode-drawer-content" style="padding:20px; overflow-y:auto; flex:1; display:flex; flex-direction:column; gap:12px;">
                <!-- Los avisos dispersos de WordPress se mueven aquí automáticamente -->
            </div>
        </div>
        <?php
    }
}
