<?php
/**
 * POWERCode Admin - /pc-admin Session & Auth Handler
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_PC_Admin_Handler {

    public static function init() {
        $self = new self();
        add_action('wp_logout',          [$self, 'handle_logout_redirect']);
        add_filter('lostpassword_url',   [$self, 'filter_lostpassword_url'], 10, 2);
    }

    /**
     * Redirige tras el cierre de sesión a la URL personalizada /pc-admin
     */
    public function handle_logout_redirect() {
        $slug = PowerCode_Settings::get('pc_admin_slug', 'pc-admin');
        $enabled = PowerCode_Settings::get('pc_admin_enabled', 1);

        if ($enabled && !empty($slug)) {
            wp_safe_redirect(home_url('/' . $slug . '/?loggedout=true'));
            exit;
        }
    }

    /**
     * Redirige la solicitud de recuperación de contraseña a /pc-admin
     */
    public function filter_lostpassword_url($lostpassword_url, $redirect) {
        $slug = PowerCode_Settings::get('pc_admin_slug', 'pc-admin');
        $enabled = PowerCode_Settings::get('pc_admin_enabled', 1);

        if ($enabled && !empty($slug)) {
            $url = home_url('/' . $slug . '/?action=lostpassword');
            if (!empty($redirect)) {
                $url = add_query_arg('redirect_to', urlencode($redirect), $url);
            }
            return $url;
        }

        return $lostpassword_url;
    }
}
