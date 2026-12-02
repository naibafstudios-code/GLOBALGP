<?php
/**
 * POWERCode Admin - Performance Metrics & Savings Reporter
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Metrics {

    public static function get_savings_report() {
        $settings = PowerCode_Settings::get_settings();
        $savings  = [];

        if (!empty($settings['opt_disable_emojis'])) {
            $savings[] = ['label' => 'Emoji Scripts & Estilos desactivados', 'kb' => 12.4];
        }
        if (!empty($settings['opt_remove_jquery_migrate'])) {
            $savings[] = ['label' => 'jQuery Migrate eliminado del frontend', 'kb' => 8.7];
        }
        if (!empty($settings['opt_clean_head'])) {
            $savings[] = ['label' => 'Cabeceras HTML optimizadas (WLW, RSD, Generator)', 'kb' => 0.8];
        }
        if (!empty($settings['opt_remove_wp_embed'])) {
            $savings[] = ['label' => 'Script WP Embed eliminado', 'kb' => 1.2];
        }
        if (!empty($settings['opt_remove_block_css'])) {
            $savings[] = ['label' => 'Block Library CSS condicional', 'kb' => 11.3];
        }
        if (!empty($settings['opt_remove_dashicons_front'])) {
            $savings[] = ['label' => 'Dashicons no cargados para visitantes anónimos', 'kb' => 19.8];
        }
        if (!empty($settings['opt_disable_heartbeat'])) {
            $savings[] = ['label' => 'Heartbeat API optimizado (menos peticiones AJAX)', 'kb' => 0.0];
        }

        $total_kb = array_sum(array_column($savings, 'kb'));
        return ['items' => $savings, 'total_kb' => $total_kb];
    }
}
