<?php
/**
 * POWERCode Admin - Performance Optimizer Engine
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Optimizer {

    public static function init() {
        $self     = new self();
        $settings = PowerCode_Settings::get_settings();

        // BLOQUE 1: Modo Seguro
        if (!empty($settings['opt_disable_emojis'])) {
            $self->disable_emojis();
        }

        if (!empty($settings['opt_remove_jquery_migrate'])) {
            add_action('wp_default_scripts', [$self, 'remove_jquery_migrate']);
        }

        if (!empty($settings['opt_clean_head'])) {
            $self->clean_wp_head();
        }

        if (!empty($settings['opt_remove_wp_embed'])) {
            add_action('init', [$self, 'remove_wp_embed_script']);
        }

        if (!empty($settings['opt_remove_block_css'])) {
            add_action('wp_enqueue_scripts', [$self, 'remove_block_library_css'], 100);
        }

        if (!empty($settings['opt_remove_dashicons_front'])) {
            add_action('wp_enqueue_scripts', [$self, 'remove_dashicons_frontend'], 100);
        }

        // BLOQUE 2: Optimizaciones Avanzadas
        if (!empty($settings['opt_disable_heartbeat'])) {
            $self->optimize_heartbeat();
        }

        if (!empty($settings['opt_limit_revisions'])) {
            $max = isset($settings['opt_revisions_max']) ? (int)$settings['opt_revisions_max'] : 3;
            add_filter('wp_revisions_to_keep', function($num, $post) use ($max) {
                return $max;
            }, 10, 2);
        }

        if (!empty($settings['opt_restrict_rest_api'])) {
            add_filter('rest_authentication_errors', [$self, 'restrict_rest_api_unauthenticated']);
        }

        if (!empty($settings['opt_disable_xmlrpc'])) {
            add_filter('xmlrpc_enabled', '__return_false');
            add_filter('wp_headers', [$self, 'remove_x_pingback_header']);
        }

        // Siempre activos: limpieza de query strings de versión y pingbacks automáticos
        add_filter('style_loader_src',  [$self, 'remove_asset_version_query'], 99, 2);
        add_filter('script_loader_src', [$self, 'remove_asset_version_query'], 99, 2);
        add_action('pre_ping',          [$self, 'disable_self_pingbacks']);
    }

    private function disable_emojis() {
        remove_action('wp_head',             'print_emoji_detection_script', 7);
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('wp_print_styles',     'print_emoji_styles');
        remove_action('admin_print_styles',  'print_emoji_styles');
        remove_filter('the_content_feed',    'wp_staticize_emoji');
        remove_filter('comment_text_rss',    'wp_staticize_emoji');
        remove_filter('wp_mail',             'wp_staticize_emoji_for_email');
        add_filter('tiny_mce_plugins',       function($plugins) {
            return is_array($plugins) ? array_diff($plugins, ['wpemoji']) : [];
        });
        add_filter('wp_resource_hints',      function($urls, $relation_type) {
            if ($relation_type === 'dns-prefetch') {
                return array_filter($urls, function($url) {
                    return strpos($url, 's.w.org') === false;
                });
            }
            return $urls;
        }, 10, 2);
    }

    public function remove_jquery_migrate($scripts) {
        if (!is_admin() && isset($scripts->registered['jquery'])) {
            $jquery = $scripts->registered['jquery'];
            if ($jquery->deps) {
                $jquery->deps = array_diff($jquery->deps, ['jquery-migrate']);
            }
        }
    }

    private function clean_wp_head() {
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wp_shortlink_wp_head', 10);
        remove_action('wp_head', 'wp_oembed_add_discovery_links');
        remove_action('wp_head', 'wp_oembed_add_host_js');
        remove_action('wp_head', 'rest_output_link_wp_head', 10);
        remove_action('template_redirect', 'rest_output_link_header', 11);
        remove_action('wp_head', 'feed_links_extra', 3);
    }

    public function remove_wp_embed_script() {
        wp_deregister_script('wp-embed');
    }

    public function remove_block_library_css() {
        global $post;
        $has_blocks = $post && function_exists('has_blocks') && has_blocks($post->post_content);
        if (!$has_blocks && !is_admin()) {
            wp_dequeue_style('wp-block-library');
            wp_dequeue_style('wp-block-library-theme');
            if (!(function_exists('wp_is_block_theme') && wp_is_block_theme())) {
                wp_dequeue_style('global-styles');
            }
            wp_dequeue_style('classic-theme-styles');
        }
    }

    public function remove_dashicons_frontend() {
        if (!is_user_logged_in()) {
            wp_dequeue_style('dashicons');
        }
    }

    private function optimize_heartbeat() {
        add_filter('heartbeat_settings', function($settings) {
            global $pagenow;
            if (in_array($pagenow, ['post.php', 'post-new.php'])) {
                $settings['interval'] = 60;
            } else {
                $settings['interval'] = 300;
            }
            return $settings;
        });

        add_action('admin_enqueue_scripts', function($hook) {
            if ($hook === 'index.php') {
                wp_deregister_script('heartbeat');
            }
        });
    }

    public function restrict_rest_api_unauthenticated($result) {
        if (!is_user_logged_in()) {
            return new WP_Error(
                'rest_not_logged_in',
                'Solo usuarios autenticados pueden consultar los recursos de la API.',
                ['status' => 401]
            );
        }
        return $result;
    }

    public function remove_x_pingback_header($headers) {
        unset($headers['X-Pingback']);
        return $headers;
    }

    public function remove_asset_version_query($src, $handle) {
        if (is_admin()) return $src;
        if (strpos($src, 'ver=') !== false) {
            $src = remove_query_arg('ver', $src);
        }
        return $src;
    }

    public function disable_self_pingbacks(&$links) {
        $home = get_option('home');
        foreach ($links as $l => $link) {
            if (strpos($link, $home) === 0) {
                unset($links[$l]);
            }
        }
    }

    public static function clean_expired_transients() {
        global $wpdb;
        $wpdb->query(
            "DELETE FROM {$wpdb->options}
             WHERE option_name LIKE %s
             AND option_name NOT LIKE %s
             AND CAST(option_value AS SIGNED) < UNIX_TIMESTAMP()",
            $wpdb->esc_like('_transient_timeout_') . '%',
            $wpdb->esc_like('_transient_timeout_feed_') . '%'
        );
    }
}
