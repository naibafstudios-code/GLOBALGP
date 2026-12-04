<?php
/**
 * POWERCode Admin - Update Console Shield
 *
 * Transforms raw update outputs into a sleek terminal console.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Update_Shield {

    public static function init() {
        $self = new self();
        add_action('admin_head', [$self, 'inject_console_styles']);
    }

    public function inject_console_styles() {
        global $pagenow;
        if (!in_array($pagenow, ['update.php', 'update-core.php'])) {
            return;
        }
        ?>
        <style id="powercode-update-shield-css">
            .powercode-installer-console {
                background: var(--pc-sidebar-bg, #0f172a) !important;
                border: 1px solid var(--pc-sidebar-border, rgba(255, 255, 255, 0.1)) !important;
                border-radius: var(--pc-radius-lg, 12px) !important;
                box-shadow: var(--pc-shadow-lg) !important;
                overflow: hidden !important;
                margin: 20px 0 !important;
                color: var(--pc-sidebar-text-active, #e2e8f0) !important;
                font-family: var(--pc-font-mono) !important;
            }
            .powercode-console-header {
                background: rgba(0, 0, 0, 0.25) !important;
                padding: 10px 16px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                border-bottom: 1px solid var(--pc-sidebar-border, rgba(255, 255, 255, 0.08)) !important;
            }
            .powercode-console-dots {
                display: flex;
                gap: 6px;
            }
            .powercode-console-dots span {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                display: inline-block;
            }
            .dot-red { background: #ef4444 !important; }
            .dot-yellow { background: #f59e0b !important; }
            .dot-green { background: #10b981 !important; }
            .powercode-console-body {
                padding: 16px 20px !important;
                font-size: 13px !important;
                line-height: 1.6 !important;
                color: var(--pc-sidebar-text, #cbd5e1) !important;
            }
        </style>
        <?php
    }
}
