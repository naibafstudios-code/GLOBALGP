<?php
/**
 * POWERCode Admin - Analytics Database Engine
 *
 * Manages the high-performance indexed analytics table, queries and automated data pruning.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Analytics_DB {

    const TABLE_NAME = 'powercode_analytics';

    public static function init() {
        add_action('admin_init', function() {
            if (!get_option('powercode_analytics_db_version')) {
                self::create_table();
                update_option('powercode_analytics_db_version', '1.0.0');
            }
        });
    }

    /**
     * Obtiene el nombre completo de la tabla con prefijo
     */
    public static function get_table_name() {
        global $wpdb;
        return $wpdb->prefix . self::TABLE_NAME;
    }

    /**
     * Crea o actualiza la tabla en la base de datos usando dbDelta
     */
    public static function create_table() {
        global $wpdb;
        $table_name      = self::get_table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table_name} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            visited_at datetime NOT NULL,
            visitor_hash varchar(64) NOT NULL,
            url varchar(255) NOT NULL,
            page_title varchar(255) NOT NULL DEFAULT '',
            post_id bigint(20) unsigned NOT NULL DEFAULT 0,
            post_type varchar(50) NOT NULL DEFAULT 'page',
            device varchar(20) NOT NULL DEFAULT 'desktop',
            referrer_type varchar(30) NOT NULL DEFAULT 'direct',
            referrer_domain varchar(100) NOT NULL DEFAULT '',
            PRIMARY KEY  (id),
            KEY idx_visited (visited_at),
            KEY idx_visitor (visitor_hash, visited_at),
            KEY idx_post (post_id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    /**
     * Registra un impacto (hit) verificado en la tabla
     *
     * @param array $data Datos de la visita
     * @return int|false ID insertado o false
     */
    public static function record_hit(array $data) {
        global $wpdb;
        $table_name = self::get_table_name();

        $inserted = $wpdb->insert(
            $table_name,
            [
                'visited_at'      => !empty($data['visited_at']) ? $data['visited_at'] : current_time('mysql'),
                'visitor_hash'    => sanitize_text_field($data['visitor_hash']),
                'url'             => esc_url_raw($data['url']),
                'page_title'      => sanitize_text_field($data['page_title']),
                'post_id'         => (int)$data['post_id'],
                'post_type'       => sanitize_key($data['post_type']),
                'device'          => sanitize_key($data['device']),
                'referrer_type'   => sanitize_key($data['referrer_type']),
                'referrer_domain' => sanitize_text_field($data['referrer_domain']),
            ],
            ['%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s']
        );

        return $inserted ? $wpdb->insert_id : false;
    }

    /**
     * Resumen numérico para tarjetas KPI según rango de días
     */
    public static function get_summary($days = 7) {
        global $wpdb;
        $table_name = self::get_table_name();
        $days = max(1, (int)$days);
        $since = gmdate('Y-m-d 00:00:00', strtotime("-{$days} days"));

        $stats = $wpdb->get_row($wpdb->prepare(
            "SELECT 
                COUNT(*) as total_views,
                COUNT(DISTINCT visitor_hash) as unique_visitors
             FROM {$table_name}
             WHERE visited_at >= %s",
            $since
        ), ARRAY_A);

        $total_views     = isset($stats['total_views']) ? (int)$stats['total_views'] : 0;
        $unique_visitors = isset($stats['unique_visitors']) ? (int)$stats['unique_visitors'] : 0;
        $avg_views       = $unique_visitors > 0 ? round($total_views / $unique_visitors, 1) : 1.0;

        // Artículo más visto en el período
        $top_post = $wpdb->get_row($wpdb->prepare(
            "SELECT page_title, COUNT(*) as views
             FROM {$table_name}
             WHERE visited_at >= %s AND page_title != ''
             GROUP BY page_title
             ORDER BY views DESC
             LIMIT 1",
            $since
        ), ARRAY_A);

        return [
            'total_views'     => $total_views,
            'unique_visitors' => $unique_visitors,
            'avg_views'       => $avg_views,
            'top_page'        => !empty($top_post['page_title']) ? $top_post['page_title'] : 'Sin datos suficientes',
            'top_page_views'  => !empty($top_post['views']) ? (int)$top_post['views'] : 0
        ];
    }

    /**
     * Cronología de visitas por día para graficar
     */
    public static function get_timeline($days = 7) {
        global $wpdb;
        $table_name = self::get_table_name();
        $days = max(1, (int)$days);
        $since = gmdate('Y-m-d 00:00:00', strtotime("-{$days} days"));

        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                DATE(visited_at) as visit_date,
                COUNT(*) as pageviews,
                COUNT(DISTINCT visitor_hash) as visitors
             FROM {$table_name}
             WHERE visited_at >= %s
             GROUP BY DATE(visited_at)
             ORDER BY visit_date ASC",
            $since
        ), ARRAY_A);

        // Llenar días vacíos para continuidad en la gráfica
        $timeline = [];
        $map = [];
        foreach ($results as $row) {
            $map[$row['visit_date']] = [
                'pageviews' => (int)$row['pageviews'],
                'visitors'  => (int)$row['visitors']
            ];
        }

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = gmdate('Y-m-d', strtotime("-{$i} days"));
            $timeline[] = [
                'date'      => $date,
                'label'     => gmdate('d M', strtotime($date)),
                'pageviews' => isset($map[$date]) ? $map[$date]['pageviews'] : 0,
                'visitors'  => isset($map[$date]) ? $map[$date]['visitors'] : 0,
            ];
        }

        return $timeline;
    }

    /**
     * Top artículos y páginas más vistas
     */
    public static function get_top_pages($days = 7, $limit = 10) {
        global $wpdb;
        $table_name = self::get_table_name();
        $days  = max(1, (int)$days);
        $limit = max(1, min(50, (int)$limit));
        $since = gmdate('Y-m-d 00:00:00', strtotime("-{$days} days"));

        $total_views = (int)$wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$table_name} WHERE visited_at >= %s",
            $since
        ));

        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                url,
                page_title,
                post_id,
                post_type,
                COUNT(*) as views,
                COUNT(DISTINCT visitor_hash) as visitors
             FROM {$table_name}
             WHERE visited_at >= %s
             GROUP BY url, page_title, post_id, post_type
             ORDER BY views DESC
             LIMIT %d",
            $since,
            $limit
        ), ARRAY_A);

        foreach ($rows as &$row) {
            $row['views']      = (int)$row['views'];
            $row['visitors']   = (int)$row['visitors'];
            $row['percentage'] = $total_views > 0 ? round(($row['views'] / $total_views) * 100, 1) : 0;
            if (empty($row['page_title'])) {
                $path = parse_url($row['url'], PHP_URL_PATH);
                $clean_path = is_string($path) ? trim(untrailingslashit($path), '/') : '';
                $row['page_title'] = !empty($clean_path) ? '/' . $clean_path : 'Inicio';
            }
        }

        return $rows;
    }

    /**
     * Desglose por origen de tráfico (Referrers)
     */
    public static function get_referrers($days = 7) {
        global $wpdb;
        $table_name = self::get_table_name();
        $days = max(1, (int)$days);
        $since = gmdate('Y-m-d 00:00:00', strtotime("-{$days} days"));

        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                referrer_type,
                referrer_domain,
                COUNT(*) as views
             FROM {$table_name}
             WHERE visited_at >= %s
             GROUP BY referrer_type, referrer_domain
             ORDER BY views DESC
             LIMIT 15",
            $since
        ), ARRAY_A);

        return $rows;
    }

    /**
     * Desglose por tipo de dispositivo
     */
    public static function get_devices($days = 7) {
        global $wpdb;
        $table_name = self::get_table_name();
        $days = max(1, (int)$days);
        $since = gmdate('Y-m-d 00:00:00', strtotime("-{$days} days"));

        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT 
                device,
                COUNT(*) as count
             FROM {$table_name}
             WHERE visited_at >= %s
             GROUP BY device
             ORDER BY count DESC",
            $since
        ), ARRAY_A);

        $total = 0;
        foreach ($rows as $r) {
            $total += (int)$r['count'];
        }

        $devices = [];
        foreach ($rows as $r) {
            $count = (int)$r['count'];
            $devices[$r['device']] = [
                'count'      => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 1) : 0
            ];
        }

        return $devices;
    }

    /**
     * Purga automática de registros antiguos para mantener la base de datos veloz
     */
    public static function prune_old_data($retention_days = 90) {
        global $wpdb;
        $table_name = self::get_table_name();
        $retention  = max(14, (int)$retention_days);
        $cutoff     = gmdate('Y-m-d 00:00:00', strtotime("-{$retention} days"));

        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$table_name} WHERE visited_at < %s",
            $cutoff
        ));
    }
}
