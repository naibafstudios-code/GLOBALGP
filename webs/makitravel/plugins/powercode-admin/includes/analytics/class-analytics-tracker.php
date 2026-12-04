<?php
/**
 * POWERCode Admin - High Precision Analytics Tracker
 *
 * Captures verified real-world hits, strictly filters bots/crawlers, classifies referrers
 * and devices, with zero render-blocking on frontend performance.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Analytics_Tracker {

    public static function init() {
        $self = new self();
        add_action('wp_enqueue_scripts',        [$self, 'inject_tracking_script']);
        add_action('wp_ajax_powercode_track',        [$self, 'handle_hit_request']);
        add_action('wp_ajax_nopriv_powercode_track', [$self, 'handle_hit_request']);
        
        // Tarea de mantenimiento periódico para purga
        add_action('powercode_analytics_prune_cron', [$self, 'execute_pruning']);
        if (!wp_next_scheduled('powercode_analytics_prune_cron')) {
            wp_schedule_event(time(), 'daily', 'powercode_analytics_prune_cron');
        }
    }

    /**
     * Inyecta el script asíncrono en frontend
     */
    public function inject_tracking_script() {
        if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
            return;
        }

        $enabled = PowerCode_Settings::get('analytics_enabled', 1);
        if (!$enabled) {
            return;
        }

        // Si se excluyen administradores y el usuario actual lo es, no inyectar rastreador
        $ignore_admins = PowerCode_Settings::get('analytics_ignore_admins', 1);
        if ($ignore_admins && current_user_can('manage_options')) {
            return;
        }

        global $post;
        $post_id   = $post ? $post->ID : 0;
        $post_type = $post ? $post->post_type : (is_front_page() ? 'home' : 'archive');
        $ajax_url  = admin_url('admin-ajax.php');
        $nonce     = wp_create_nonce('powercode_analytics_pulse');

        ?>
        <script id="powercode-analytics-tracker">
            (function() {
                'use strict';
                if (navigator.webdriver || window.__nightmare || window.callPhantom) return;

                function sendHit() {
                    var payload = {
                        action: 'powercode_track',
                        nonce: '<?php echo esc_js($nonce); ?>',
                        url: window.location.href,
                        title: document.title || '',
                        referrer: document.referrer || '',
                        post_id: <?php echo (int)$post_id; ?>,
                        post_type: '<?php echo esc_js($post_type); ?>',
                        screen_width: window.screen ? window.screen.width : 0
                    };

                    var fd = new FormData();
                    for (var k in payload) {
                        fd.append(k, payload[k]);
                    }

                    if (navigator.sendBeacon) {
                        navigator.sendBeacon('<?php echo esc_url($ajax_url); ?>', fd);
                    } else {
                        fetch('<?php echo esc_url($ajax_url); ?>', { method: 'POST', body: fd, keepalive: true }).catch(function(){});
                    }
                }

                if (document.readyState === 'complete') {
                    setTimeout(sendHit, 150);
                } else {
                    window.addEventListener('load', function() {
                        setTimeout(sendHit, 150);
                    });
                }
            })();
        </script>
        <?php
    }

    /**
     * Procesa y valida la petición de impacto recibida
     */
    public function handle_hit_request() {
        check_ajax_referer('powercode_analytics_pulse', 'nonce');

        $enabled = PowerCode_Settings::get('analytics_enabled', 1);
        if (!$enabled) {
            wp_send_json_error(['message' => 'Desactivado']);
        }

        // 1. Filtrar bots y crawlers
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field($_SERVER['HTTP_USER_AGENT']) : '';
        if ($this->is_bot($user_agent)) {
            wp_send_json_success(['status' => 'bot_ignored']);
        }

        // 2. Filtrar peticiones prefetch / prerender
        if (
            (isset($_SERVER['HTTP_PURPOSE']) && strtolower($_SERVER['HTTP_PURPOSE']) === 'prefetch') ||
            (isset($_SERVER['HTTP_X_MOZ']) && strtolower($_SERVER['HTTP_X_MOZ']) === 'prefetch')
        ) {
            wp_send_json_success(['status' => 'prefetch_ignored']);
        }

        // 3. Filtrar administradores si está configurado
        $ignore_admins = PowerCode_Settings::get('analytics_ignore_admins', 1);
        if ($ignore_admins && current_user_can('manage_options')) {
            wp_send_json_success(['status' => 'admin_ignored']);
        }

        // 4. Generación de Hash de Visitante Anónimo Criptográfico (Cumple GDPR 100%)
        $ip = $this->get_client_ip();
        $date_salt = gmdate('Y-m-d');
        $visitor_hash = hash('sha256', $ip . '|' . $user_agent . '|' . wp_salt('auth') . '|' . $date_salt);

        // 5. Análisis del Referrer
        $raw_ref = isset($_POST['referrer']) ? esc_url_raw($_POST['referrer']) : '';
        $ref_data = $this->classify_referrer($raw_ref);

        // 6. Detección del tipo de dispositivo
        $screen_w = isset($_POST['screen_width']) ? (int)$_POST['screen_width'] : 0;
        $device   = $this->detect_device($user_agent, $screen_w);

        // 7. Normalización de Título y URL
        $url   = isset($_POST['url']) ? esc_url_raw($_POST['url']) : home_url('/');
        $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
        $post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
        $post_type = isset($_POST['post_type']) ? sanitize_key($_POST['post_type']) : 'page';

        if ($post_id > 0 && empty($title)) {
            $title = get_the_title($post_id);
        }

        $hit_data = [
            'visited_at'      => current_time('mysql'),
            'visitor_hash'    => $visitor_hash,
            'url'             => $url,
            'page_title'      => $title,
            'post_id'         => $post_id,
            'post_type'       => $post_type,
            'device'          => $device,
            'referrer_type'   => $ref_data['type'],
            'referrer_domain' => $ref_data['domain'],
        ];

        PowerCode_Analytics_DB::record_hit($hit_data);

        wp_send_json_success(['status' => 'recorded']);
    }

    /**
     * Detección rigurosa de bots, indexadores y scripts automáticos
     */
    public function is_bot($ua) {
        if (empty($ua)) return true;

        $bots_regex = '/(googlebot|bingbot|yandexbot|baiduspider|duckduckbot|slurp|facebookexternalhit|twitterbot|semrushbot|ahrefsbot|mj12bot|petalbot|curl|python|wget|go-http-client|postman|apachebench|headless|lighthouse|pagespeed|pingdom|uptimerobot|crawler|spider)/i';

        return (bool) preg_match($bots_regex, $ua);
    }

    /**
     * Clasifica el origen de tráfico (Buscadores, Redes Sociales, Directo, Referencias)
     */
    private function classify_referrer($referrer) {
        if (empty($referrer)) {
            return ['type' => 'direct', 'domain' => 'Directo'];
        }

        $ref_parsed = parse_url($referrer, PHP_URL_HOST);
        $ref_host   = $ref_parsed ? strtolower((string)$ref_parsed) : '';
        $site_parsed = parse_url(home_url(), PHP_URL_HOST);
        $site_host  = $site_parsed ? strtolower((string)$site_parsed) : '';

        // Tráfico interno
        if (empty($ref_host) || $ref_host === $site_host) {
            return ['type' => 'direct', 'domain' => 'Directo'];
        }

        // Buscadores
        if (preg_match('/(google\.|bing\.|yahoo\.|duckduckgo\.|ecosia\.|baidu\.|yandex\.)/i', $ref_host)) {
            return ['type' => 'search', 'domain' => 'Búsqueda Orgánica (' . $ref_host . ')'];
        }

        // Redes Sociales
        if (preg_match('/(facebook\.|instagram\.|twitter\.|t\.co|linkedin\.|tiktok\.|youtube\.|pinterest\.|threads\.|reddit\.)/i', $ref_host)) {
            return ['type' => 'social', 'domain' => 'Redes Sociales (' . $ref_host . ')'];
        }

        return ['type' => 'referral', 'domain' => $ref_host];
    }

    /**
     * Clasifica el tipo de dispositivo
     */
    private function detect_device($ua, $screen_width = 0) {
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile|iphone|ipod)/i', $ua)) {
            return 'mobile';
        }
        if ($screen_width > 0 && $screen_width <= 768) {
            return 'mobile';
        }
        return 'desktop';
    }

    /**
     * Obtiene la IP del visitante respetando proxies seguros
     */
    private function get_client_ip() {
        $ip = '127.0.0.1';
        $headers = [
            'HTTP_CF_CONNECTING_IP', // Cloudflare
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR'
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $raw = $_SERVER[$header];
                $parts = explode(',', $raw);
                $candidate = trim($parts[0]);
                if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                    $ip = $candidate;
                    break;
                }
            }
        }

        return $ip;
    }

    /**
     * Ejecuta la purga programada según días de retención
     */
    public function execute_pruning() {
        $days = PowerCode_Settings::get('analytics_retention_days', 90);
        PowerCode_Analytics_DB::prune_old_data($days);
    }
}
