<?php
/**
 * POWERCode Admin - Website Brand Auto-Sync & Favicon Engine
 *
 * Automatically adapts the login screen, favicon and admin color tokens to match
 * the active website's corporate identity and palette.
 *
 * @package POWERCode_Admin
 * @version 3.3.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Brand_Autosync {

    /**
     * Request-level memoized website brand config.
     *
     * @var array|null
     */
    private static $cached_brand = null;

    /**
     * Guard against recursive filter/option resolution.
     *
     * @var bool
     */
    private static $resolving = false;

    /**
     * Bootstrap favicon and brand hooks.
     */
    public static function init() {
        $self = new self();
        add_action('wp_head',    [$self, 'render_favicon_tags'], 5);
        add_action('admin_head', [$self, 'render_favicon_tags'], 5);
        add_action('login_head', [$self, 'render_favicon_tags'], 5);
        add_filter('get_site_icon_url', [$self, 'filter_site_icon_url'], 20, 3);
    }

    /**
     * Clears request-level memoized cache (useful after settings updates).
     */
    public static function flush_cache() {
        self::$cached_brand = null;
    }

    /**
     * Outputs clean favicon tags across frontend, wp-admin and login when needed.
     */
    public function render_favicon_tags() {
        if (has_site_icon()) {
            return;
        }
        $settings    = PowerCode_Settings::get_settings();
        $favicon_url = !empty($settings['favicon_url']) ? $settings['favicon_url'] : '';
        if (empty($favicon_url)) {
            return;
        }

        $safe_url = esc_url($favicon_url);
        if (empty($safe_url)) {
            return;
        }

        $is_svg = (stripos($safe_url, '.svg') !== false || strpos($safe_url, 'image/svg+xml') !== false);
        $type   = $is_svg ? 'image/svg+xml' : 'image/png';
        echo '<link rel="icon" href="' . $safe_url . '" type="' . esc_attr($type) . '" sizes="any" />' . "\n";
        echo '<link rel="apple-touch-icon" href="' . $safe_url . '" />' . "\n";
    }

    /**
     * Fallback provider for WordPress get_site_icon_url() when native site_icon isn't assigned.
     */
    public function filter_site_icon_url($url, $size, $blog_id) {
        if (!empty($url) || self::$resolving) {
            return $url;
        }
        $settings = PowerCode_Settings::get_settings();
        if (!empty($settings['favicon_url'])) {
            return esc_url($settings['favicon_url']);
        }
        return $url;
    }

    /**
     * Merges detected website brand assets and palette into POWERCode settings.
     *
     * @param array $settings Current merged settings array.
     * @return array
     */
    public static function resolve_settings(array $settings) {
        if (self::$resolving || empty($settings['auto_sync_website_brand'])) {
            return $settings;
        }

        self::$resolving = true;
        try {
            $brand = self::detect_website_brand();
        } finally {
            self::$resolving = false;
        }

        if (empty($brand)) {
            return $settings;
        }

        // 1. Corporate name & white-label texts when still set to generic POWERCode defaults.
        if (!empty($brand['brand_name']) && (empty($settings['brand_name']) || $settings['brand_name'] === 'POWERCode')) {
            $settings['brand_name'] = $brand['brand_name'];
        }

        $active_brand = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        if (empty($settings['login_welcome_msg']) || $settings['login_welcome_msg'] === 'Acceso a la Plataforma POWERCode') {
            $settings['login_welcome_msg'] = !empty($brand['login_welcome_msg'])
                ? $brand['login_welcome_msg']
                : sprintf('Acceso Corporativo — %s', $active_brand);
        }

        if (empty($settings['footer_text']) || strpos($settings['footer_text'], 'Potenciado por la plataforma') !== false) {
            $settings['footer_text'] = !empty($brand['footer_text'])
                ? $brand['footer_text']
                : sprintf('Panel Administrativo de <strong>%s</strong> · Desarrollado por <strong>NAIBAF STUDIOS</strong>', esc_html($active_brand));
        }

        // 2. Logos & Favicon propagation.
        if (empty($settings['custom_logo_url']) && !empty($brand['logo_url'])) {
            $settings['custom_logo_url'] = $brand['logo_url'];
        }
        if (empty($settings['login_logo_url'])) {
            $settings['login_logo_url'] = !empty($brand['login_logo_url'])
                ? $brand['login_logo_url']
                : (!empty($settings['custom_logo_url']) ? $settings['custom_logo_url'] : ($brand['logo_url'] ?? ''));
        }
        if (empty($settings['favicon_url'])) {
            $settings['favicon_url'] = !empty($brand['favicon_url'])
                ? $brand['favicon_url']
                : (!empty($settings['custom_logo_url']) ? $settings['custom_logo_url'] : ($settings['login_logo_url'] ?? ''));
        }

        // 3. Adaptive admin & login palette when settings still carry factory indigo defaults.
        $is_default_palette = (
            strtolower((string) ($settings['primary_color'] ?? '')) === '#6366f1' &&
            strtolower((string) ($settings['sidebar_bg'] ?? '')) === '#111827'
        );

        $force_theme_palette = !empty($brand['force_palette']);
        if (($is_default_palette || $force_theme_palette) && !empty($brand['primary_color'])) {
            $derived = self::derive_admin_palette($brand);
            foreach ($derived as $key => $hex) {
                $settings[$key] = $hex;
            }
        }

        return $settings;
    }

    /**
     * Detects brand name, logo, favicon and palette from theme filters, theme files, CSS vars or Customizer.
     *
     * @return array
     */
    public static function detect_website_brand() {
        $theme_loaded = (bool) did_action('after_setup_theme');
        if ($theme_loaded && self::$cached_brand !== null) {
            return self::$cached_brand;
        }

        $brand = [
            'brand_name'      => sanitize_text_field(get_bloginfo('name')),
            'logo_url'        => '',
            'login_logo_url'  => '',
            'favicon_url'     => '',
            'primary_color'   => '',
            'secondary_color' => '',
            'accent_color'    => '',
            'sidebar_bg'      => '',
            'main_bg'         => '',
            'card_bg'         => '',
        ];

        // A. Customizer logo & native site icon (checked directly without recursion).
        $custom_logo_id = (int) get_theme_mod('custom_logo');
        if ($custom_logo_id > 0) {
            $logo_src = wp_get_attachment_image_url($custom_logo_id, 'full');
            if ($logo_src) {
                $brand['logo_url'] = esc_url_raw($logo_src);
            }
        }

        $site_icon_id = (int) get_option('site_icon');
        if ($site_icon_id > 0) {
            $icon_src = wp_get_attachment_image_url($site_icon_id, [192, 192]);
            if ($icon_src) {
                $brand['favicon_url'] = esc_url_raw($icon_src);
            }
        }

        // B. Divi integration if active/stored.
        $divi_opts = get_option('et_divi');
        if (is_array($divi_opts)) {
            if (empty($brand['logo_url']) && !empty($divi_opts['divi_logo'])) {
                $brand['logo_url'] = esc_url_raw($divi_opts['divi_logo']);
            }
            if (!empty($divi_opts['accent_color'])) {
                $brand['primary_color'] = sanitize_hex_color($divi_opts['accent_color']) ?: '';
            }
        }

        // C. Theme asset convention scan (starter theme or child theme).
        $theme_dir = get_stylesheet_directory();
        $theme_uri = get_stylesheet_directory_uri();

        if (empty($brand['logo_url'])) {
            foreach (['assets/logo.svg', 'assets/logo.webp', 'assets/logo.png', 'assets/images/logo.svg', 'assets/images/logo.png'] as $rel) {
                if (file_exists($theme_dir . '/' . $rel)) {
                    $brand['logo_url'] = esc_url_raw($theme_uri . '/' . $rel);
                    break;
                }
            }
        }

        if (empty($brand['favicon_url'])) {
            foreach (['assets/favicon.svg', 'assets/favicon.png', 'assets/favicon.ico', 'assets/images/favicon.svg', 'assets/images/favicon.png'] as $rel) {
                if (file_exists($theme_dir . '/' . $rel)) {
                    $brand['favicon_url'] = esc_url_raw($theme_uri . '/' . $rel);
                    break;
                }
            }
        }

        // D. Scan theme CSS root custom properties (--brand-primary, --brand-secondary, etc.).
        $css_tokens = self::extract_theme_css_tokens($theme_dir);
        foreach ($css_tokens as $key => $val) {
            if (empty($brand[$key]) && !empty($val)) {
                $brand[$key] = $val;
            }
        }

        // E. Explicit persisted option & theme hook have highest precedence.
        $stored_brand = get_option('naibaf_brand_config');
        if (is_array($stored_brand)) {
            $brand = array_merge($brand, array_filter($stored_brand, static function ($v) {
                return $v !== '' && $v !== null;
            }));
        }

        $filtered = apply_filters('powercode_website_brand_config', $brand);
        if (is_array($filtered)) {
            $brand = array_merge($brand, $filtered);
        }

        // Build clean SVG monogram favicon as last resort if only primary color exists and no image file exists.
        if (empty($brand['favicon_url']) && !empty($brand['primary_color'])) {
            $initial = strtoupper(mb_substr((string) ($brand['brand_name'] ?: 'N'), 0, 1, 'UTF-8'));
            $bg_hex  = $brand['sidebar_bg'] ?: $brand['primary_color'];
            $fg_hex  = !empty($brand['accent_color']) ? $brand['accent_color'] : '#FFFFFF';
            $svg     = sprintf(
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="%s"/><text x="50%%" y="53%%" dominant-baseline="middle" text-anchor="middle" font-family="Georgia,serif" font-weight="700" font-size="34" fill="%s">%s</text></svg>',
                esc_attr($bg_hex),
                esc_attr($fg_hex),
                esc_html($initial)
            );
            $brand['favicon_url'] = 'data:image/svg+xml;base64,' . base64_encode($svg);
        }

        if ($theme_loaded) {
            self::$cached_brand = $brand;
        }
        return $brand;
    }

    /**
     * Reads starter/child CSS files for common :root brand variables.
     *
     * @param string $theme_dir Active stylesheet directory.
     * @return array
     */
    private static function extract_theme_css_tokens($theme_dir) {
        $found = [];
        $candidates = [
            $theme_dir . '/style.css',
            $theme_dir . '/assets/css/style-core.css',
            $theme_dir . '/assets/style-core.css',
        ];

        $css_blob = '';
        foreach ($candidates as $file) {
            if (is_readable($file)) {
                $chunk = file_get_contents($file, false, null, 0, 16384);
                if ($chunk !== false) {
                    $css_blob .= "\n" . $chunk;
                }
            }
        }
        if ($css_blob === '') {
            return $found;
        }

        $var_map = [
            'primary_color'   => ['--brand-primary', '--primary-color', '--color-primary', '--accent-gold'],
            'secondary_color' => ['--brand-secondary', '--secondary-color', '--color-secondary', '--brand-dark'],
            'accent_color'    => ['--brand-accent', '--accent-color', '--color-accent'],
            'sidebar_bg'      => ['--brand-dark', '--brand-ink', '--header-bg', '--footer-bg'],
            'main_bg'         => ['--brand-bg', '--bg-light', '--color-bg'],
            'card_bg'         => ['--brand-surface', '--surface-color'],
        ];

        foreach ($var_map as $setting_key => $var_names) {
            foreach ($var_names as $css_var) {
                $pattern = '/' . preg_quote($css_var, '/') . '\s*:\s*(#[0-9a-fA-F]{3,6})\b/';
                if (preg_match($pattern, $css_blob, $m)) {
                    $hex = sanitize_hex_color($m[1]);
                    if ($hex) {
                        $found[$setting_key] = $hex;
                        break;
                    }
                }
            }
        }

        // Generic theme-prefixed CSS custom property fallback (--<prefix>-primary, --<prefix>-accent, --<prefix>-bg)
        $wildcard_map = [
            'primary_color' => '/--[a-z0-9_-]+-primary\s*:\s*(#[0-9a-fA-F]{3,6})\b/i',
            'accent_color'  => '/--[a-z0-9_-]+-accent\s*:\s*(#[0-9a-fA-F]{3,6})\b/i',
            'sidebar_bg'    => '/--[a-z0-9_-]+-(?:deep|dark|navy)\s*:\s*(#[0-9a-fA-F]{3,6})\b/i',
            'main_bg'       => '/--[a-z0-9_-]+-bg\s*:\s*(#[0-9a-fA-F]{3,6})\b/i',
        ];
        foreach ($wildcard_map as $setting_key => $regex) {
            if (empty($found[$setting_key]) && preg_match($regex, $css_blob, $m)) {
                $hex = sanitize_hex_color($m[1]);
                if ($hex) {
                    $found[$setting_key] = $hex;
                }
            }
        }

        return $found;
    }

    /**
     * Generates a balanced, WCAG-safe WP-Admin + Login color set from website tokens.
     *
     * @param array $brand Detected brand data.
     * @return array
     */
    private static function derive_admin_palette(array $brand) {
        $primary   = sanitize_hex_color($brand['primary_color']) ?: '#6366f1';
        $secondary = !empty($brand['secondary_color']) ? (sanitize_hex_color($brand['secondary_color']) ?: $primary) : PowerCode_Tokens::adjust_brightness($primary, -20);
        $accent    = !empty($brand['accent_color']) ? (sanitize_hex_color($brand['accent_color']) ?: $primary) : PowerCode_Tokens::adjust_brightness($primary, 18);

        // Pick a rich dark sidebar color based on sidebar_bg, dark secondary, or deepened primary.
        $sidebar_candidate = !empty($brand['sidebar_bg']) ? sanitize_hex_color($brand['sidebar_bg']) : '';
        if (empty($sidebar_candidate)) {
            $sec_lum = PowerCode_Tokens::get_relative_luminance($secondary);
            $pri_lum = PowerCode_Tokens::get_relative_luminance($primary);
            if ($sec_lum < 0.25) {
                $sidebar_candidate = $secondary;
            } elseif ($pri_lum < 0.25) {
                $sidebar_candidate = $primary;
            } else {
                $sidebar_candidate = '#111827';
            }
        }

        $sidebar_lum     = PowerCode_Tokens::get_relative_luminance($sidebar_candidate);
        $sidebar_bg      = ($sidebar_lum < 0.35) ? $sidebar_candidate : '#111827';
        $sidebar_sub_bg  = PowerCode_Tokens::adjust_brightness($sidebar_bg, -12);
        $topbar_bg       = !empty($brand['topbar_bg']) ? (sanitize_hex_color($brand['topbar_bg']) ?: $sidebar_bg) : $sidebar_bg;

        // Ensure interactive primary color reads cleanly on light main canvas.
        $main_bg   = !empty($brand['main_bg']) ? (sanitize_hex_color($brand['main_bg']) ?: '#f8fafc') : '#f8fafc';
        $card_bg   = !empty($brand['card_bg']) ? (sanitize_hex_color($brand['card_bg']) ?: '#ffffff') : '#ffffff';
        if (PowerCode_Tokens::get_relative_luminance($main_bg) < 0.6) {
            $main_bg = '#f8fafc';
        }
        if (PowerCode_Tokens::get_relative_luminance($card_bg) < 0.7) {
            $card_bg = '#ffffff';
        }

        $link_color = PowerCode_Tokens::ensure_accessible_contrast($primary, $card_bg, 3.5, '#0f172a', $secondary);

        $login_bg   = !empty($brand['login_bg_color']) ? (sanitize_hex_color($brand['login_bg_color']) ?: $sidebar_bg) : $sidebar_bg;
        $login_card = !empty($brand['login_card_bg']) ? (sanitize_hex_color($brand['login_card_bg']) ?: PowerCode_Tokens::adjust_brightness($login_bg, 14)) : PowerCode_Tokens::adjust_brightness($login_bg, 14);

        return [
            'primary_color'     => $primary,
            'secondary_color'   => $secondary,
            'accent_color'      => $accent,
            'sidebar_bg'        => $sidebar_bg,
            'sidebar_text'      => '#cbd5e1',
            'sidebar_active_bg' => $primary,
            'sidebar_active_text' => PowerCode_Tokens::get_contrast_text($primary),
            'sidebar_sub_bg'    => $sidebar_sub_bg,
            'topbar_bg'         => $topbar_bg,
            'topbar_text'       => PowerCode_Tokens::get_contrast_text($topbar_bg),
            'main_bg'           => $main_bg,
            'card_bg'           => $card_bg,
            'link_color'        => $link_color,
            'input_focus'       => $primary,
            'login_bg_color'    => $login_bg,
            'login_card_bg'     => $login_card,
        ];
    }
}
