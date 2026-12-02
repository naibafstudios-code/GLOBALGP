<?php
/**
 * POWERCode Admin - Toolbar / Admin Bar Modernizer
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Topbar {

    public static function init() {
        $self = new self();
        add_action('admin_bar_menu', [$self, 'customize_toolbar_nodes'], 9999);
        add_action('wp_before_admin_bar_render', [$self, 'cleanup_toolbar_nodes'], 999);
        add_action('wp_head', [$self, 'inject_frontend_admin_bar_safety_css'], 99999);
    }

    /**
     * LEY DE VIDA: Garantiza que en el frontend el Admin Bar NUNCA sobreponga el menú o header de la web,
     * y que el menú o header de la web nunca tape el Admin Bar ni impida cerrar sesión.
     */
    public function inject_frontend_admin_bar_safety_css() {
        if (!is_admin_bar_showing()) {
            return;
        }
        ?>
        <style id="powercode-admin-bar-safety-fix">
        :root {
            --wp-admin-bar-h: 32px;
        }
        @media screen and (max-width: 782px) {
            :root {
                --wp-admin-bar-h: 46px;
            }
        }
        body.admin-bar .sc-header,
        body.admin-bar .pipe-header,
        body.admin-bar .brand-header,
        body.admin-bar .site-header,
        body.admin-bar #brand-header,
        body.admin-bar #main-header,
        body.admin-bar header.header-fixed,
        body.admin-bar header.fixed,
        body.admin-bar header[class*="header"] {
            top: var(--wp-admin-bar-h) !important;
        }
        body.admin-bar #brand-scroll-progress,
        body.admin-bar #pipe-scroll-progress,
        body.admin-bar .brand-scroll-progress {
            top: var(--wp-admin-bar-h) !important;
        }
        body.admin-bar .sc-mobile-drawer,
        body.admin-bar .pipe-mobile-drawer,
        body.admin-bar .brand-mobile-drawer {
            top: var(--wp-admin-bar-h) !important;
            height: calc(100vh - var(--wp-admin-bar-h)) !important;
            height: calc(100dvh - var(--wp-admin-bar-h)) !important;
        }
        @media screen and (max-width: 600px) {
            body.admin-bar #wpadminbar {
                position: fixed !important;
            }
        }
        #wpadminbar {
            z-index: 999999 !important;
        }
        #wpadminbar .quicklinks .ab-sub-wrapper,
        #wpadminbar .quicklinks .menupop ul {
            z-index: 9999999 !important;
        }
        </style>
        <?php
    }

    /**
     * Devuelve la lista de nodos ruidosos o redundantes a eliminar del admin bar
     *
     * @return array
     */
    private function get_removable_nodes() {
        return [
            'wp-logo', 'about', 'wporg', 'documentation',
            'support-forums', 'feedback', 'search', 'search-item',
            'wp-admin-bar-search', 'admin-bar-search',
            'commands', 'wp-admin-bar-commands', 'command-palette', 'wp-admin-bar-command-palette',
            'updates', 'comments', 'wp-logo-external',
            'rank-math', 'wp-admin-bar-rank-math', 'customize',
            'llar-root', 'llar-admin-bar', 'autoptimize', 'wpo_purge_cache'
        ];
    }

    /**
     * Limpieza tardía antes del render por si algún plugin inyecta nodos después de admin_bar_menu
     */
    public function cleanup_toolbar_nodes() {
        global $wp_admin_bar;
        if (!is_object($wp_admin_bar) || !method_exists($wp_admin_bar, 'remove_node')) {
            return;
        }
        foreach ($this->get_removable_nodes() as $node_id) {
            $wp_admin_bar->remove_node($node_id);
        }
    }

    /**
     * Limpia nodos innecesarios e inyecta utilidades POWERCode
     */
    public function customize_toolbar_nodes($wp_admin_bar) {
        $settings = PowerCode_Settings::get_settings();

        // 1. Eliminar nodos nativos y ruidosos de barra superior para mantener 1 sola fila limpia
        foreach ($this->get_removable_nodes() as $node_id) {
            $wp_admin_bar->remove_node($node_id);
        }

        // 2. Botón de Paleta de Comandos (Ctrl+K)
        if (!empty($settings['enable_ctrl_k'])) {
            $search_svg = '<svg style="width:12px;height:12px;vertical-align:middle;margin-right:4px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>';
            $wp_admin_bar->add_node([
                'id'     => 'powercode-search-trigger',
                'parent' => 'top-secondary',
                'title'  => '<span class="powercode-search-pill powercode-search-trigger-btn">' . $search_svg . '<span>Buscar...</span> <kbd>Ctrl+K</kbd></span>',
                'href'   => '#',
                'meta'   => ['class' => 'powercode-toolbar-search-node']
            ]);
        }

        // 3. Botón de Centro de Notificaciones
        if (!empty($settings['enable_notices_drawer']) && is_admin()) {
            $bell_svg = '<svg style="width:15px;height:15px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>';
            $wp_admin_bar->add_node([
                'id'     => 'powercode-notices-trigger',
                'parent' => 'top-secondary',
                'title'  => '<span class="powercode-notice-trigger-btn" title="Centro de Notificaciones" style="cursor:pointer; display:inline-flex; align-items:center; gap:4px;">' . $bell_svg . '<span class="powercode-notice-counter" style="display:none; background:var(--pc-feedback-danger); color:#ffffff; font-size:10px; font-weight:700; padding:1px 6px; border-radius:10px; line-height:1.2;">0</span></span>',
                'href'   => '#',
                'meta'   => ['class' => 'powercode-toolbar-notices-node']
            ]);
        }

        // 4. Selector Rápido de Tema (Dark / Light / Hybrid)
        $current_theme = PowerCode_Settings::get_current_user_theme();
        if ($current_theme === 'dark') {
            $theme_svg = '<svg style="width:14px;height:14px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
        } elseif ($current_theme === 'light') {
            $theme_svg = '<svg style="width:14px;height:14px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>';
        } else {
            $theme_svg = '<svg style="width:14px;height:14px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor"></path></svg>';
        }
        
        $wp_admin_bar->add_node([
            'id'     => 'powercode-theme-toggle',
            'parent' => 'top-secondary',
            'title'  => '<span class="powercode-theme-toggle-btn pc-theme-icon-slot" title="Cambiar Tema (Modo Oscuro / Claro / Híbrido)" style="cursor:pointer; display:inline-flex; align-items:center;">' . $theme_svg . '</span>',
            'href'   => '#',
            'meta'   => ['class' => 'powercode-toolbar-theme-node']
        ]);
    }
}
