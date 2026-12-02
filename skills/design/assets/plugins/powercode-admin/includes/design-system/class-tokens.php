<?php
/**
 * POWERCode Admin - Design Tokens & WCAG Contrast Engine
 *
 * Computes semantic design tokens, automated color scales, mathematical contrast ratios (WCAG 2.1),
 * anti-bug legibility safeguards and exhaustive CSS variables eradicating WordPress defaults.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Tokens {

    public static function init() {
        // Inicialización de tokens
    }

    /**
     * Genera el bloque de CSS dinámico para ser inyectado en <head>
     *
     * @param bool $frontend_only Cuando es true, emite únicamente tokens :root y reglas del toolbar (#wpadminbar) sin afectar el frontend público.
     * @return string Bloque CSS con variables y reglas de erradicación total
     */
    public static function generate_css_variables($frontend_only = false) {
        $settings   = PowerCode_Settings::get_settings();
        $theme_mode = PowerCode_Settings::get_current_user_theme();
        $is_dark    = ($theme_mode === 'dark');

        // 1. Marca y Acentos
        $primary   = !empty($settings['primary_color'])   ? $settings['primary_color']   : '#6366f1';
        $secondary = !empty($settings['secondary_color']) ? $settings['secondary_color'] : '#4f46e5';
        $accent    = !empty($settings['accent_color'])    ? $settings['accent_color']    : '#818cf8';

        // 2. Sidebar y Navegación
        $sidebar_bg        = !empty($settings['sidebar_bg'])        ? $settings['sidebar_bg']        : ($is_dark ? '#090d16' : '#111827');
        $sidebar_text_raw  = !empty($settings['sidebar_text'])      ? $settings['sidebar_text']      : '#94a3b8';
        $sidebar_text      = self::ensure_accessible_contrast($sidebar_text_raw, $sidebar_bg, 3.5, '#ffffff', '#0f172a');
        $sidebar_active_bg = !empty($settings['sidebar_active_bg']) ? $settings['sidebar_active_bg'] : $primary;
        $sidebar_active_tx = self::ensure_accessible_contrast(!empty($settings['sidebar_active_text']) ? $settings['sidebar_active_text'] : '#ffffff', $sidebar_active_bg, 4.5, '#ffffff', '#0f172a');
        $sidebar_sub_bg    = !empty($settings['sidebar_sub_bg'])    ? $settings['sidebar_sub_bg']    : self::adjust_brightness($sidebar_bg, $is_dark ? 12 : -15);

        // 3. Topbar
        $topbar_bg       = !empty($settings['topbar_bg'])   ? $settings['topbar_bg']   : ($is_dark ? '#090d16' : '#111827');
        $topbar_text_raw = !empty($settings['topbar_text']) ? $settings['topbar_text'] : '#f1f5f9';
        $topbar_text     = self::ensure_accessible_contrast($topbar_text_raw, $topbar_bg, 3.5, '#ffffff', '#0f172a');

        // 4. Lienzo y Superficies
        $main_bg     = !empty($settings['main_bg'])     ? $settings['main_bg']     : ($is_dark ? '#090d16' : '#f8fafc');
        $card_bg     = !empty($settings['card_bg'])     ? $settings['card_bg']     : ($is_dark ? '#111827' : '#ffffff');
        $card_border = !empty($settings['card_border']) ? $settings['card_border'] : ($is_dark ? '#1e293b' : '#e2e8f0');
        $radius      = isset($settings['border_radius']) ? (int)$settings['border_radius'] : 8;

        // 5. Tipografía y Textos (Con salvaguarda de contraste estricta contra card_bg y main_bg)
        $text_heading_raw = !empty($settings['text_heading_color']) ? $settings['text_heading_color'] : ($is_dark ? '#f8fafc' : '#0f172a');
        $text_heading     = self::ensure_accessible_contrast($text_heading_raw, $card_bg, 4.5, '#ffffff', '#0f172a');

        $text_body_raw    = !empty($settings['text_body_color']) ? $settings['text_body_color'] : ($is_dark ? '#cbd5e1' : '#334155');
        $text_body        = self::ensure_accessible_contrast($text_body_raw, $card_bg, 4.0, '#f1f5f9', '#1e293b');

        $text_muted_raw   = !empty($settings['text_muted_color']) ? $settings['text_muted_color'] : ($is_dark ? '#94a3b8' : '#64748b');
        $text_muted       = self::ensure_accessible_contrast($text_muted_raw, $card_bg, 3.0, '#cbd5e1', '#64748b');

        $link_color_raw   = !empty($settings['link_color']) ? $settings['link_color'] : $primary;
        $link_color       = self::ensure_accessible_contrast($link_color_raw, $card_bg, 3.0, $primary, $accent);
        $link_hover       = self::adjust_brightness($link_color, $is_dark ? 20 : -20);

        // 6. Formularios y Controles
        $input_bg         = !empty($settings['input_bg'])     ? $settings['input_bg']     : ($is_dark ? '#1e293b' : '#ffffff');
        $input_text_raw   = !empty($settings['input_text'])   ? $settings['input_text']   : ($is_dark ? '#f8fafc' : '#0f172a');
        $input_text       = self::ensure_accessible_contrast($input_text_raw, $input_bg, 4.5, '#ffffff', '#0f172a');
        $input_border     = !empty($settings['input_border']) ? $settings['input_border'] : ($is_dark ? '#334155' : '#cbd5e1');
        $input_focus      = !empty($settings['input_focus'])  ? $settings['input_focus']  : $primary;

        // Cálculos de variaciones para Primary
        $primary_rgb    = self::hex_to_rgb($primary);
        $primary_hover  = self::adjust_brightness($primary, -15);
        $primary_active = self::adjust_brightness($primary, -25);
        $primary_subtle = sprintf('rgba(%d, %d, %d, 0.12)', $primary_rgb[0], $primary_rgb[1], $primary_rgb[2]);
        $primary_glow   = sprintf('rgba(%d, %d, %d, 0.35)', $primary_rgb[0], $primary_rgb[1], $primary_rgb[2]);
        $primary_text   = self::get_contrast_text($primary);

        $font_key = !empty($settings['panel_font']) ? $settings['panel_font'] : 'system';
        $fonts    = PowerCode_Theme_Builder::get_fonts();
        $font_css = isset($fonts[$font_key]['stack']) ? $fonts[$font_key]['stack'] : '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';

        ob_start();
        ?>
        :root, html, body.wp-admin, html[data-powercode-theme], body.powercode-admin-theme {
            /* 1. Tokens de Marca y Acentos */
            --pc-color-primary: <?php echo esc_attr($primary); ?> !important;
            --pc-color-primary-rgb: <?php echo sprintf('%d, %d, %d', $primary_rgb[0], $primary_rgb[1], $primary_rgb[2]); ?> !important;
            --pc-color-primary-hover: <?php echo esc_attr($primary_hover); ?> !important;
            --pc-color-primary-active: <?php echo esc_attr($primary_active); ?> !important;
            --pc-color-primary-subtle: <?php echo esc_attr($primary_subtle); ?> !important;
            --pc-color-primary-glow: <?php echo esc_attr($primary_glow); ?> !important;
            --pc-color-primary-text: <?php echo esc_attr($primary_text); ?> !important;

            --pc-color-secondary: <?php echo esc_attr($secondary); ?> !important;
            --pc-color-accent: <?php echo esc_attr($accent); ?> !important;

            /* 2. Tokens de Sidebar */
            --pc-sidebar-bg: <?php echo esc_attr($sidebar_bg); ?> !important;
            --pc-sidebar-text: <?php echo esc_attr($sidebar_text); ?> !important;
            --pc-sidebar-item-active: <?php echo esc_attr($sidebar_active_bg); ?> !important;
            --pc-sidebar-text-active: <?php echo esc_attr($sidebar_active_tx); ?> !important;
            --pc-sidebar-sub-bg: <?php echo esc_attr($sidebar_sub_bg); ?> !important;

            /* 3. Tokens de Topbar */
            --pc-topbar-bg: <?php echo esc_attr($topbar_bg); ?> !important;
            --pc-topbar-text: <?php echo esc_attr($topbar_text); ?> !important;
            --pc-topbar-height: 42px !important;

            /* 4. Tokens de Lienzo y Superficies */
            --pc-bg-canvas: <?php echo esc_attr($main_bg); ?> !important;
            --pc-bg-surface: <?php echo esc_attr($card_bg); ?> !important;
            --pc-bg-card: <?php echo esc_attr($card_bg); ?> !important;
            --pc-border-default: <?php echo esc_attr($card_border); ?> !important;
            --pc-border-card: <?php echo esc_attr($card_border); ?> !important;

            /* 5. Tokens de Tipografía y Textos */
            --pc-font-family: <?php echo $font_css; ?> !important;
            --pc-text-heading: <?php echo esc_attr($text_heading); ?> !important;
            --pc-text-body: <?php echo esc_attr($text_body); ?> !important;
            --pc-text-muted: <?php echo esc_attr($text_muted); ?> !important;
            --pc-color-link: <?php echo esc_attr($link_color); ?> !important;
            --pc-color-link-hover: <?php echo esc_attr($link_hover); ?> !important;

            /* 6. Tokens de Formularios e Inputs */
            --pc-bg-input: <?php echo esc_attr($input_bg); ?> !important;
            --pc-input-text: <?php echo esc_attr($input_text); ?> !important;
            --pc-border-input: <?php echo esc_attr($input_border); ?> !important;
            --pc-input-focus: <?php echo esc_attr($input_focus); ?> !important;

            /* Radios de Bordes */
            --pc-radius-xs: <?php echo max(2, $radius - 4); ?>px !important;
            --pc-radius-sm: <?php echo max(3, $radius - 2); ?>px !important;
            --pc-radius-md: <?php echo $radius; ?>px !important;
            --pc-radius-lg: <?php echo ($radius + 4); ?>px !important;
            --pc-radius-xl: <?php echo ($radius + 8); ?>px !important;

            /* Mapeo retrocompatible */
            --naibaf-primary: var(--pc-color-primary) !important;
            --naibaf-primary-hover: var(--pc-color-primary-hover) !important;
            --naibaf-primary-light: var(--pc-color-primary-subtle) !important;
            --naibaf-primary-glow: var(--pc-color-primary-glow) !important;
            --naibaf-radius-md: var(--pc-radius-md) !important;
            --naibaf-topbar-bg: var(--pc-topbar-bg) !important;
            --naibaf-adminbar-height: var(--pc-topbar-height, 42px) !important;
        }
        <?php
        if ($frontend_only === true) {
            ?>
        html.wp-toolbar {
            padding-top: var(--pc-topbar-height, 42px) !important;
        }
        #wpadminbar {
            background-color: var(--pc-topbar-bg) !important;
            border-bottom: 1px solid var(--pc-topbar-border, rgba(255, 255, 255, 0.08)) !important;
            height: var(--pc-topbar-height, 42px) !important;
            min-height: var(--pc-topbar-height, 42px) !important;
            box-sizing: border-box !important;
        }
        #wpadminbar,
        #wpadminbar * {
            white-space: nowrap !important;
        }
        #wpadminbar .quicklinks {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            height: 100% !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        #wpadminbar #wp-admin-bar-root-default,
        #wpadminbar #wp-admin-bar-top-secondary {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            height: 100% !important;
            overflow: visible !important;
        }
        #wpadminbar #wp-admin-bar-root-default {
            min-width: 0 !important;
        }
        #wpadminbar #wp-admin-bar-top-secondary {
            flex-shrink: 0 !important;
            margin-left: auto !important;
        }
        #wpadminbar #wp-admin-bar-root-default > li,
        #wpadminbar #wp-admin-bar-top-secondary > li {
            flex-shrink: 0 !important;
            position: relative !important;
        }
        #wpadminbar .menupop .ab-sub-wrapper {
            top: 100% !important;
            margin-top: 0 !important;
        }
        @media (max-width: 1100px) {
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-rank-math,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-new-content,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-edit,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-customize,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-command-palette,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-llar-root,
            #wpadminbar .powercode-search-pill kbd,
            #wpadminbar .naibaf-search-pill kbd {
                display: none !important;
            }
        }
        @media (max-width: 782px) {
            html #wpadminbar {
                height: var(--pc-topbar-height, 42px) !important;
            }
            html.wp-toolbar {
                padding-top: var(--pc-topbar-height, 42px) !important;
            }
            #wpadminbar #wp-admin-bar-site-name > a.ab-item,
            #wpadminbar #wp-admin-bar-my-account > a.ab-item {
                width: auto !important;
                text-indent: 0 !important;
                font-size: 0 !important;
                padding: 0 8px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            #wpadminbar #wp-admin-bar-site-name > a.ab-item img.site-icon {
                position: static !important;
                width: 22px !important;
                height: 22px !important;
                min-width: 22px !important;
                max-width: 22px !important;
                max-height: 22px !important;
                margin: 0 !important;
                display: block !important;
                top: auto !important;
                left: auto !important;
            }
            #wpadminbar #wp-admin-bar-site-name > a.ab-item img.site-icon {
                position: static !important;
                width: 22px !important;
                height: 22px !important;
                min-width: 22px !important;
                max-width: 22px !important;
                max-height: 22px !important;
                margin: 0 !important;
                display: block !important;
                top: auto !important;
                left: auto !important;
            }
            #wpadminbar #wp-admin-bar-my-account .display-name {
                display: none !important;
            }
            #wpadminbar .quicklinks li#wp-admin-bar-my-account.with-avatar > a.ab-item img.avatar {
                position: static !important;
                margin: 0 !important;
                width: 24px !important;
                height: 24px !important;
                top: auto !important;
                right: auto !important;
            }
        }
            <?php
            return ob_get_clean();
        }
        ?>

        /* ==========================================================================
           0. UNIFICACIÓN TOTAL DEL SIDEBAR Y FONDOS CORPORATIVOS
           ========================================================================== */
        html body.wp-admin #adminmenuback,
        html body.wp-admin #adminmenuwrap,
        html body.wp-admin #adminmenu,
        html body.wp-admin .powercode-sidebar-brand,
        html body.wp-admin .powercode-sidebar-user-card {
            background-color: var(--pc-sidebar-bg) !important;
            background: var(--pc-sidebar-bg) !important;
        }

        /* Supresión Absoluta de la Flecha Triangular Nativa de WP (.wp-menu-arrow y :after) en todos los estados */
        html body.wp-admin #adminmenu .wp-menu-arrow,
        html body.wp-admin #adminmenu * .wp-menu-arrow,
        html body.wp-admin #adminmenu li .wp-menu-arrow,
        html body.wp-admin #adminmenu li:hover .wp-menu-arrow,
        html body.wp-admin #adminmenu li.opensub .wp-menu-arrow,
        html body.wp-admin #adminmenu li.current .wp-menu-arrow,
        html body.wp-admin #adminmenu li.current:hover .wp-menu-arrow,
        html body.wp-admin #adminmenu li.wp-has-current-submenu .wp-menu-arrow,
        html body.wp-admin #adminmenu li.wp-has-current-submenu:hover .wp-menu-arrow,
        html body.wp-admin #adminmenu li.wp-has-current-submenu.opensub .wp-menu-arrow,
        #adminmenu .wp-menu-arrow,
        #adminmenu .wp-menu-arrow div,
        html body.wp-admin ul#adminmenu a.wp-has-current-submenu:after,
        html body.wp-admin ul#adminmenu > li.current > a.current:after,
        html body.wp-admin #adminmenu li.wp-has-submenu.wp-not-current-submenu:hover:after,
        html body.wp-admin #adminmenu li.wp-has-submenu.wp-not-current-submenu:focus-within:after,
        html body.wp-admin.auto-fold ul#adminmenu a.wp-has-current-submenu:after,
        html body.wp-admin.auto-fold ul#adminmenu > li.current > a.current:after,
        html body.wp-admin.auto-fold ul#adminmenu > li a.current:after {
            display: none !important;
            content: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            width: 0 !important;
            height: 0 !important;
            border: none !important;
            pointer-events: none !important;
        }

        /* Erradicación de Azul por Defecto en Hover y Estados Abiertos (opensub) */
        html body.wp-admin #wpwrap #adminmenu li.menu-top:not(.current):not(.wp-has-current-submenu):hover,
        html body.wp-admin #wpwrap #adminmenu li.menu-top:not(.current):not(.wp-has-current-submenu).opensub,
        html body.wp-admin #wpwrap #adminmenu li.menu-top:not(.current):not(.wp-has-current-submenu):hover > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.menu-top:not(.current):not(.wp-has-current-submenu).opensub > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.menu-top:not(.current):not(.wp-has-current-submenu) > a.menu-top:focus,
        html body.wp-admin #wpwrap #adminmenu li.menu-top:not(.current):not(.wp-has-current-submenu) > a.menu-top:hover {
            background: var(--pc-sidebar-item-hover) !important;
            background-color: var(--pc-sidebar-item-hover) !important;
            color: #ffffff !important;
        }

        html body.wp-admin #wpwrap #adminmenu li.current,
        html body.wp-admin #wpwrap #adminmenu li.current:hover,
        html body.wp-admin #wpwrap #adminmenu li.current.opensub,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu:hover,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu.opensub {
            background: transparent !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }

        html body.wp-admin #wpwrap #adminmenu li.current > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.current:hover > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.current.opensub > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu:hover > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu.opensub > a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu > a.wp-has-current-submenu,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu:hover > a.wp-has-current-submenu,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu.opensub > a.wp-has-current-submenu {
            border-left: 3px solid var(--pc-color-accent, #C9A45C) !important;
            background: rgba(201, 164, 92, 0.16) !important;
            background-color: rgba(201, 164, 92, 0.16) !important;
            color: #FFFFFF !important;
            font-weight: 600 !important;
            box-shadow: none !important;
        }

        /* Submenús en Hover y Estados Abiertos */
        html body.wp-admin #wpwrap #adminmenu .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu ul.wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.menu-top .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.opensub .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.menu-top:hover .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu:hover .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu.opensub .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.current .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.current:hover .wp-submenu,
        html body.wp-admin #wpwrap #adminmenu li.powercode-menu-open .wp-submenu {
            background: rgba(0, 0, 0, 0.25) !important;
            background-color: rgba(0, 0, 0, 0.25) !important;
            box-shadow: none !important;
        }

        html body.wp-admin #wpwrap #adminmenu .wp-submenu a,
        html body.wp-admin #wpwrap #adminmenu ul.wp-submenu a {
            background: transparent !important;
            background-color: transparent !important;
            color: var(--pc-sidebar-text) !important;
        }

        html body.wp-admin #wpwrap #adminmenu .wp-submenu a:hover,
        html body.wp-admin #wpwrap #adminmenu .wp-submenu a:focus,
        html body.wp-admin #wpwrap #adminmenu ul.wp-submenu a:hover,
        html body.wp-admin #wpwrap #adminmenu ul.wp-submenu a:focus {
            background: var(--pc-sidebar-item-hover) !important;
            background-color: var(--pc-sidebar-item-hover) !important;
            color: #ffffff !important;
        }

        html body.wp-admin #wpwrap #adminmenu .wp-submenu li.current a,
        html body.wp-admin #wpwrap #adminmenu .wp-submenu li.current a:hover,
        html body.wp-admin #wpwrap #adminmenu .wp-submenu li.current a:focus {
            border-left: 3px solid var(--pc-color-accent, #C9A45C) !important;
            background: rgba(201, 164, 92, 0.16) !important;
            background-color: rgba(201, 164, 92, 0.16) !important;
            color: #FFFFFF !important;
            font-weight: 600 !important;
        }

        /* Erradicación de Espaciados Excesivos y Separadores Nativos */
        #adminmenu li.wp-menu-separator {
            height: 1px !important;
            min-height: 1px !important;
            max-height: 1px !important;
            margin: 4px 8px !important;
            padding: 0 !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: none !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
        }
        #adminmenu li.wp-menu-separator + li.wp-menu-separator {
            display: none !important;
        }
        #adminmenu li.wp-menu-separator .separator {
            display: none !important;
        }

        /* Anti-Quiebre de Línea y Guionado en Ítems del Menú */
        html body.wp-admin #wpwrap #adminmenu div.wp-menu-name,
        html body.wp-admin #wpwrap #adminmenu div.wp-menu-name *,
        html body.wp-admin #wpwrap #adminmenu a.menu-top div.wp-menu-name,
        #adminmenu div.wp-menu-name {
            white-space: nowrap !important;
            word-break: keep-all !important;
            word-wrap: normal !important;
            hyphens: none !important;
            -webkit-hyphens: none !important;
            -moz-hyphens: none !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        html body.wp-admin #wpwrap #adminmenu a.menu-top,
        html body.wp-admin #wpwrap #adminmenu li.menu-top > a,
        html body.wp-admin #wpwrap #adminmenu li.wp-has-current-submenu a.wp-has-current-submenu,
        html body.wp-admin #wpwrap #adminmenu li.current > a.menu-top {
            height: 32px !important;
            min-height: 32px !important;
            max-height: 32px !important;
            line-height: 32px !important;
            display: flex !important;
            align-items: center !important;
            white-space: nowrap !important;
        }

        /* ==========================================================================
           ERRADICACIÓN TOTAL DEL AZUL #2271b1 Y DEFAULT DE WORDPRESS & GUTENBERG
           ========================================================================== */

        /* 1. Botones Primarios de Todo WordPress */
        .wp-core-ui .button-primary,
        .button-primary,
        input[type="submit"].button-primary,
        a.button.button-primary,
        .page-title-action:hover,
        .tablenav .actions input[type="submit"]:hover {
            background-color: var(--pc-color-primary) !important;
            border-color: var(--pc-color-primary) !important;
            color: var(--pc-color-primary-text) !important;
            box-shadow: 0 1px 3px rgba(var(--pc-color-primary-rgb), 0.3) !important;
            text-shadow: none !important;
        }

        .wp-core-ui .button-primary:hover,
        .wp-core-ui .button-primary:focus,
        .button-primary:hover,
        .button-primary:focus {
            background-color: var(--pc-color-primary-hover) !important;
            border-color: var(--pc-color-primary-hover) !important;
            color: var(--pc-color-primary-text) !important;
        }

        /* 2. Enlaces Generales (solo dentro del contenido wp-admin) */
        body.wp-admin #wpbody-content a:not(.button):not(.button-primary):not(.page-title-action):not(.nav-tab):not(.powercode-quick-btn) {
            color: var(--pc-color-link);
        }
        body.wp-admin #wpbody-content a:not(.button):not(.button-primary):not(.page-title-action):not(.nav-tab):not(.powercode-quick-btn):hover,
        body.wp-admin #wpbody-content a:not(.button):not(.button-primary):not(.page-title-action):not(.nav-tab):not(.powercode-quick-btn):focus {
            color: var(--pc-color-link-hover);
        }

        /* 3. Pestañas Nativas de WordPress (.nav-tab-wrapper) */
        .nav-tab-wrapper,
        nav.nav-tab-wrapper {
            border-bottom: 2px solid var(--pc-border-default) !important;
        }
        .nav-tab {
            border: 1px solid var(--pc-border-default) !important;
            border-bottom: none !important;
            background: var(--pc-bg-surface) !important;
            color: var(--pc-text-muted) !important;
            font-weight: 500 !important;
            border-radius: var(--pc-radius-sm) var(--pc-radius-sm) 0 0 !important;
            transition: var(--pc-transition-fast);
        }
        .nav-tab:hover {
            background: var(--pc-bg-canvas) !important;
            color: var(--pc-color-primary) !important;
        }
        .nav-tab-active,
        .nav-tab-active:focus,
        .nav-tab-active:focus:active,
        .nav-tab-active:hover {
            border: 1px solid var(--pc-border-default) !important;
            border-top: 3px solid var(--pc-color-primary) !important;
            border-bottom: 1px solid var(--pc-bg-surface) !important;
            background: var(--pc-bg-surface) !important;
            color: var(--pc-color-primary) !important;
            font-weight: 600 !important;
        }

        /* 4. Burbujas de Notificación y Badges del Core */
        .update-plugins,
        .plugin-count,
        .awaiting-mod,
        .count,
        .menu-counter,
        .update-count {
            background-color: var(--pc-color-primary) !important;
            color: var(--pc-color-primary-text) !important;
            border-radius: var(--pc-radius-full) !important;
            font-weight: 700 !important;
            box-shadow: 0 1px 4px rgba(var(--pc-color-primary-rgb), 0.35) !important;
        }

        /* 5. Checkboxes y Radios Nativos */
        input[type="checkbox"]:checked::before {
            color: var(--pc-color-primary) !important;
        }
        input[type="radio"]:checked::before {
            background-color: var(--pc-color-primary) !important;
        }
        input[type="checkbox"]:focus,
        input[type="radio"]:focus,
        input[type="text"]:focus,
        input[type="search"]:focus,
        input[type="password"]:focus,
        input[type="email"]:focus,
        input[type="url"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            border-color: var(--pc-input-focus) !important;
            box-shadow: 0 0 0 2px var(--pc-color-primary-subtle) !important;
            outline: none !important;
        }

        /* 6. Campos de Formulario */
        input[type="text"],
        input[type="search"],
        input[type="password"],
        input[type="email"],
        input[type="url"],
        input[type="number"],
        select,
        textarea {
            background-color: var(--pc-bg-input) !important;
            color: var(--pc-input-text) !important;
            border-color: var(--pc-border-input) !important;
        }

        /* 7. Paginación de Tablas Nativas */
        .tablenav-pages .pagination-links .current-page,
        .tablenav-pages .pagination-links a:hover {
            border-color: var(--pc-color-primary) !important;
            color: var(--pc-color-primary) !important;
            background: var(--pc-color-primary-subtle) !important;
        }

        /* 8. Editor Gutenberg (Block Editor) */
        .components-button.is-primary,
        .editor-post-publish-button,
        .editor-post-publish-panel__toggle.is-primary {
            background: var(--pc-color-primary) !important;
            border-color: var(--pc-color-primary) !important;
            color: var(--pc-color-primary-text) !important;
            box-shadow: 0 1px 3px rgba(var(--pc-color-primary-rgb), 0.3) !important;
            text-decoration: none !important;
        }

        .components-button.is-primary:hover,
        .components-button.is-primary:focus,
        .editor-post-publish-button:hover,
        .editor-post-publish-button:focus {
            background: var(--pc-color-primary-hover) !important;
            border-color: var(--pc-color-primary-hover) !important;
            color: var(--pc-color-primary-text) !important;
        }

        .components-button.is-secondary:hover {
            color: var(--pc-color-primary) !important;
            border-color: var(--pc-color-primary) !important;
        }

        .components-form-toggle.is-checked .components-form-toggle__track {
            background-color: var(--pc-color-primary) !important;
        }

        .block-editor-block-list__block.is-selected {
            outline-color: var(--pc-color-primary) !important;
        }

        .components-tab-panel__tabs-item.is-active {
            border-bottom-color: var(--pc-color-primary) !important;
            color: var(--pc-color-primary) !important;
        }

        /* 9. Modales de Medios (Media Frame) */
        .media-modal .media-frame-router .media-router .media-menu-item.active {
            border-bottom: 2px solid var(--pc-color-primary) !important;
            color: var(--pc-color-primary) !important;
        }

        .attachments-browser .attachments .attachment.selected {
            box-shadow: inset 0 0 0 3px #fff, inset 0 0 0 5px var(--pc-color-primary) !important;
        }

        .media-progress-bar div {
            background-color: var(--pc-color-primary) !important;
        }

        /* 10. Notices Nativos */
        .notice-info {
            border-left-color: var(--pc-color-primary) !important;
        }

        /* 11. Erradicación Total de Azul y Gris por Defecto en Tablas y Plugins */
        table.plugins tr.active th.check-column,
        table.plugins tr.active td,
        table.plugins .active th.check-column,
        table.plugins .active td,
        .plugins tr.active th.check-column,
        .plugins tr.active td {
            background-color: var(--pc-bg-card) !important;
            border-top-color: var(--pc-border-default) !important;
            border-bottom-color: var(--pc-border-default) !important;
        }

        table.plugins tr.active th.check-column,
        .plugins tr.active th.check-column {
            border-left: 4px solid var(--pc-color-primary) !important;
        }

        table.plugins tr.inactive th.check-column,
        .plugins tr.inactive th.check-column {
            border-left: 4px solid var(--pc-border-default) !important;
        }

        table.plugins .plugin-title strong,
        .plugins .plugin-title strong {
            color: var(--pc-text-heading) !important;
        }

        .wp-core-ui .button,
        .button {
            border-color: var(--pc-border-default) !important;
            color: var(--pc-text-body) !important;
            background: var(--pc-bg-surface) !important;
        }

        .wp-core-ui .button:hover,
        .button:hover {
            border-color: var(--pc-color-primary) !important;
            color: var(--pc-color-primary) !important;
            background: var(--pc-bg-hover) !important;
        }

        /* Page Title Actions ("Añadir nuevo", "Subir plugin", etc.) */
        .page-title-action,
        .wrap .page-title-action,
        a.page-title-action {
            background: var(--pc-color-primary) !important;
            border-color: var(--pc-color-primary) !important;
            color: var(--pc-color-primary-text) !important;
            border-radius: var(--pc-radius-sm) !important;
            box-shadow: 0 1px 3px rgba(var(--pc-color-primary-rgb), 0.3) !important;
        }

        .page-title-action:hover,
        .wrap .page-title-action:hover,
        a.page-title-action:hover {
            background: var(--pc-color-primary-hover) !important;
            border-color: var(--pc-color-primary-hover) !important;
            color: var(--pc-color-primary-text) !important;
        }
        html.wp-toolbar {
            padding-top: var(--pc-topbar-height, 42px) !important;
        }
        #adminmenuback,
        #adminmenuwrap {
            position: fixed !important;
            top: 0 !important;
            bottom: 0 !important;
            min-height: 100vh !important;
        }
        #wpadminbar {
            height: var(--pc-topbar-height, 42px) !important;
            min-height: var(--pc-topbar-height, 42px) !important;
            box-sizing: border-box !important;
        }
        #wpadminbar,
        #wpadminbar * {
            white-space: nowrap !important;
        }
        #wpadminbar .quicklinks {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            height: 100% !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        #wpadminbar #wp-admin-bar-root-default,
        #wpadminbar #wp-admin-bar-top-secondary {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            height: 100% !important;
            overflow: visible !important;
        }
        #wpadminbar #wp-admin-bar-root-default {
            min-width: 0 !important;
        }
        #wpadminbar #wp-admin-bar-top-secondary {
            flex-shrink: 0 !important;
            margin-left: auto !important;
        }
        #wpadminbar #wp-admin-bar-root-default > li,
        #wpadminbar #wp-admin-bar-top-secondary > li {
            flex-shrink: 0 !important;
            position: relative !important;
        }
        #wpadminbar .menupop .ab-sub-wrapper {
            top: 100% !important;
            margin-top: 0 !important;
        }
        #screen-meta-links {
            margin-top: 6px !important;
            position: relative !important;
            z-index: 10 !important;
        }

        /* Protección contra body.auto-fold en ventanas divididas (783px - 960px) */
        @media (min-width: 783px) {
            html body.wp-admin.auto-fold:not(.folded) #adminmenuback,
            html body.wp-admin.auto-fold:not(.folded) #adminmenuwrap,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.menu-top {
                width: var(--pc-sidebar-width, 210px) !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #wpcontent,
            html body.wp-admin.auto-fold:not(.folded) #wpfooter {
                margin-left: var(--pc-sidebar-width, 210px) !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #adminmenu div.wp-menu-name,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu a.menu-top div.wp-menu-name {
                position: static !important;
                left: auto !important;
                top: auto !important;
                display: inline-block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #adminmenu div.wp-menu-image {
                position: static !important;
                width: 18px !important;
                height: 18px !important;
                min-width: 18px !important;
                margin: 0 !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #adminmenu .wp-submenu-head {
                display: none !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #adminmenu .wp-submenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.menu-top .wp-submenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.opensub .wp-submenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.wp-has-current-submenu .wp-submenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.wp-has-current-submenu.opensub .wp-submenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu a.menu-top:focus + .wp-submenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu a.wp-has-current-submenu:focus + .wp-submenu {
                position: relative !important;
                left: auto !important;
                top: auto !important;
                width: 100% !important;
                min-width: 0 !important;
                border-top: none !important;
                border-right: none !important;
                border-bottom: none !important;
                box-shadow: none !important;
                background: rgba(0, 0, 0, 0.25) !important;
                background-color: rgba(0, 0, 0, 0.25) !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.wp-has-current-submenu > .wp-submenu,
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.powercode-menu-open > .wp-submenu {
                display: block !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #adminmenu li.menu-top:not(.wp-has-current-submenu):not(.powercode-menu-open) > .wp-submenu {
                display: none !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #collapse-menu .collapse-button-label {
                display: block !important;
            }
            html body.wp-admin.auto-fold:not(.folded) #collapse-button .collapse-button-icon:after {
                transform: none !important;
            }
        }

        @media (max-width: 1100px) {
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-rank-math,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-new-content,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-edit,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-customize,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-command-palette,
            #wpadminbar .quicklinks > ul > li#wp-admin-bar-llar-root,
            #wpadminbar .powercode-search-pill kbd {
                display: none !important;
            }
        }

        @media (max-width: 782px) {
            html #wpadminbar {
                height: var(--pc-topbar-height, 42px) !important;
            }
            html.wp-toolbar {
                padding-top: var(--pc-topbar-height, 42px) !important;
            }
            html body.wp-admin #wpadminbar #wp-admin-bar-menu-toggle a {
                height: 100% !important;
                margin-left: 0 !important;
                padding: 0 8px !important;
                display: flex !important;
                align-items: center !important;
            }
            html body.wp-admin.wp-responsive-open #wpadminbar #wp-admin-bar-menu-toggle a {
                background: rgba(201, 164, 92, 0.16) !important;
                border-color: transparent !important;
            }
            html body.wp-admin #wpadminbar #wp-admin-bar-menu-toggle .ab-icon:before {
                color: var(--pc-topbar-text, #f1f5f9) !important;
                font: normal 22px/1 dashicons !important;
                width: 24px !important;
                height: 24px !important;
                line-height: 24px !important;
                top: 0 !important;
            }
            html body.wp-admin.wp-responsive-open #wpadminbar #wp-admin-bar-menu-toggle .ab-icon:before {
                color: var(--pc-color-accent, #C9A45C) !important;
            }
            #wpadminbar #wp-admin-bar-site-name > a.ab-item,
            #wpadminbar #wp-admin-bar-my-account > a.ab-item {
                width: auto !important;
                text-indent: 0 !important;
                font-size: 0 !important;
                padding: 0 8px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            #wpadminbar #wp-admin-bar-site-name > a.ab-item img.site-icon {
                position: static !important;
                width: 22px !important;
                height: 22px !important;
                min-width: 22px !important;
                max-width: 22px !important;
                max-height: 22px !important;
                margin: 0 !important;
                display: block !important;
                top: auto !important;
                left: auto !important;
            }
            #wpadminbar #wp-admin-bar-my-account .display-name {
                display: none !important;
            }
            #wpadminbar .quicklinks li#wp-admin-bar-my-account.with-avatar > a.ab-item img.avatar {
                position: static !important;
                margin: 0 !important;
                width: 24px !important;
                height: 24px !important;
                top: auto !important;
                right: auto !important;
            }
            html body.wp-admin #wpcontent,
            html body.wp-admin #wpfooter {
                margin-left: 0 !important;
            }
            html body.wp-admin.auto-fold #adminmenu {
                top: 0 !important;
            }
            html body.wp-admin.auto-fold #adminmenu li.menu-top > a.menu-top {
                padding: 8px 12px !important;
                font-size: 13px !important;
                min-height: 36px !important;
                gap: 10px !important;
            }
            html body.wp-admin.auto-fold #adminmenu div.wp-menu-image {
                position: static !important;
                width: 18px !important;
                height: 18px !important;
                min-width: 18px !important;
                margin: 0 !important;
                flex-shrink: 0 !important;
            }
            html body.wp-admin.auto-fold #adminmenu div.wp-menu-name,
            html body.wp-admin.auto-fold #adminmenu a.menu-top div.wp-menu-name {
                position: static !important;
                left: auto !important;
                top: auto !important;
                display: inline-block !important;
                padding: 0 !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            html body.wp-admin #adminmenuback,
            html body.wp-admin #adminmenuwrap,
            html body.wp-admin #adminmenu,
            html body.wp-admin #adminmenu .wp-submenu-head {
                background-color: var(--pc-sidebar-bg) !important;
                background: var(--pc-sidebar-bg) !important;
                color: #FFFFFF !important;
            }
            html body.wp-admin #adminmenu .wp-submenu {
                background-color: var(--pc-sidebar-sub-bg, rgba(0, 0, 0, 0.25)) !important;
                background: var(--pc-sidebar-sub-bg, rgba(0, 0, 0, 0.25)) !important;
            }
        }
        <?php
        return ob_get_clean();
    }

    /**
     * Convierte HEX a array RGB
     */
    public static function hex_to_rgb($hex) {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6) {
            return [99, 102, 241]; // Fallback safe
        }
        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2))
        ];
    }

    /**
     * Ajusta el brillo de un color HEX (-100 a +100)
     */
    public static function adjust_brightness($hex, $steps) {
        $steps = max(-255, min(255, $steps));
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6) {
            return '#6366f1';
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = max(0, min(255, $r + $steps));
        $g = max(0, min(255, $g + $steps));
        $b = max(0, min(255, $b + $steps));

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    /**
     * Calcula la luminancia relativa según fórmula estándar W3C / WCAG 2.1
     *
     * @param string $hex Color hexadecimal
     * @return float Valor entre 0.0 y 1.0
     */
    public static function get_relative_luminance($hex) {
        $rgb = self::hex_to_rgb($hex);
        $components = [];
        foreach ($rgb as $c) {
            $c = $c / 255;
            $components[] = ($c <= 0.03928) ? ($c / 12.92) : pow(($c + 0.055) / 1.055, 2.4);
        }
        return (0.2126 * $components[0]) + (0.7152 * $components[1]) + (0.0722 * $components[2]);
    }

    /**
     * Calcula el ratio de contraste matemático WCAG entre dos colores HEX
     *
     * @param string $hex1 Color 1
     * @param string $hex2 Color 2
     * @return float Ratio de 1.0 a 21.0
     */
    public static function get_contrast_ratio($hex1, $hex2) {
        $l1 = self::get_relative_luminance($hex1);
        $l2 = self::get_relative_luminance($hex2);
        $lighter = max($l1, $l2);
        $darker  = min($l1, $l2);
        return ($lighter + 0.05) / ($darker + 0.05);
    }

    /**
     * Asegura contraste accesible según WCAG 2.1.
     * Si el texto y el fondo chocan (ratio menor al umbral), devuelve automáticamente
     * el fallback que ofrezca mayor legibilidad contra el fondo.
     *
     * @param string $fg_hex Color de primer plano (texto)
     * @param string $bg_hex Color de fondo
     * @param float  $min_ratio Ratio mínimo exigido (4.5 para texto normal, 3.0 para grande/UI)
     * @param string $fallback_light Fallback claro
     * @param string $fallback_dark Fallback oscuro
     * @return string Color seguro con contraste garantizado
     */
    public static function ensure_accessible_contrast($fg_hex, $bg_hex, $min_ratio = 4.0, $fallback_light = '#ffffff', $fallback_dark = '#0f172a') {
        if (empty($fg_hex) || empty($bg_hex)) {
            return $fg_hex;
        }
        $ratio = self::get_contrast_ratio($fg_hex, $bg_hex);
        if ($ratio >= $min_ratio) {
            return $fg_hex;
        }

        // Si colisionan, evaluamos cuál fallback da mayor contraste
        $light_ratio = self::get_contrast_ratio($fallback_light, $bg_hex);
        $dark_ratio  = self::get_contrast_ratio($fallback_dark, $bg_hex);

        return ($light_ratio >= $dark_ratio) ? $fallback_light : $fallback_dark;
    }

    /**
     * Determina color de texto de alto contraste para un fondo dado
     */
    public static function get_contrast_text($hex) {
        $lum = self::get_relative_luminance($hex);
        return ($lum > 0.45) ? '#0f172a' : '#ffffff';
    }
}
