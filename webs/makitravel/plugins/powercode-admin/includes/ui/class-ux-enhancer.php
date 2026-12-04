<?php
/**
 * POWERCode Admin - UX Enhancer & Microinteractions
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_UX_Enhancer {

    public static function init() {
        $self = new self();
        add_action('admin_footer', [$self, 'render_ux_containers']);
    }

    /**
     * Renderiza contenedores de UI globales para microinteracciones
     */
    public function render_ux_containers() {
        if (!is_admin()) return;
        ?>
        <!-- Top Loader -->
        <div id="powercode-top-loader"></div>

        <!-- Toast Notifications Container -->
        <div id="powercode-toast-container"></div>

        <!-- Process Modal Overlay -->
        <div id="powercode-process-overlay">
            <div class="powercode-process-card">
                <div style="font-size:32px; color:var(--pc-color-primary); margin-bottom:12px;">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                </div>
                <div style="font-size:16px; font-weight:700; color:var(--pc-text-heading); margin-bottom:6px;" id="powercode-process-title">
                    Procesando solicitud...
                </div>
                <div style="font-size:13px; color:var(--pc-text-muted);" id="powercode-process-step">
                    Sincronizando componentes del sistema...
                </div>
            </div>
        </div>
        <?php
    }
}
