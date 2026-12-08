<?php
/**
 * POWERCode Admin - Activity, Streaks & Panel Metrics Engine
 *
 * Registra la actividad real del editor (ingresos al panel y publicaciones)
 * y calcula rachas, cuadrícula tipo GitHub y métricas comparadas.
 *
 * @package POWERCode_Admin
 * @version 4.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Activity {

    const META_KEY   = '_powercode_activity';
    const OPTION_SITE = 'powercode_activity_site';

    public static function init() {
        add_action('wp_login', [__CLASS__, 'on_login'], 10, 2);
        add_action('transition_post_status', [__CLASS__, 'on_post_status'], 10, 3);
    }

    /** Registra un ingreso al panel. */
    public static function on_login($user_login, $user = null) {
        if (is_object($user) && !empty($user->ID)) {
            self::record('login', (int) $user->ID);
        }
    }

    /** Registra publicaciones de artículos. */
    public static function on_post_status($new_status, $old_status, $post) {
        if ($new_status !== 'publish' || $old_status === 'publish' || !$post) {
            return;
        }
        if ($post->post_type !== 'post') {
            return;
        }
        $author = (int) $post->post_author;
        self::record('publish', $author);

        $site = get_option(self::OPTION_SITE, []);
        if (!is_array($site)) {
            $site = [];
        }
        $day = current_time('Y-m-d');
        $site[$day] = (int) (isset($site[$day]) ? $site[$day] : 0) + 1;
        if (count($site) > 500) {
            ksort($site);
            $site = array_slice($site, -500, null, true);
        }
        update_option(self::OPTION_SITE, $site, false);
    }

    /** Guarda un evento (login|publish) para un usuario. */
    public static function record($type, $user_id = 0) {
        $user_id = $user_id ? (int) $user_id : get_current_user_id();
        if (!$user_id) {
            return;
        }
        if (!in_array($type, ['login', 'publish'], true)) {
            return;
        }

        $data = get_user_meta($user_id, self::META_KEY, true);
        if (!is_array($data)) {
            $data = [];
        }
        $day = current_time('Y-m-d');
        if (!isset($data[$day]) || !is_array($data[$day])) {
            $data[$day] = ['login' => 0, 'publish' => 0];
        }
        $data[$day][$type] = (int) (isset($data[$day][$type]) ? $data[$day][$type] : 0) + 1;

        if (count($data) > 400) {
            ksort($data);
            $data = array_slice($data, -400, null, true);
        }
        update_user_meta($user_id, self::META_KEY, $data);
    }

    /**
     * Mapa de actividad por día: fecha => ['login'=>n,'publish'=>n,'total'=>n].
     * Combina la actividad del usuario con las publicaciones del sitio.
     */
    public static function get_days($user_id = 0) {
        $user_id = $user_id ? (int) $user_id : get_current_user_id();
        $meta = get_user_meta($user_id, self::META_KEY, true);
        if (!is_array($meta)) {
            $meta = [];
        }

        $days = [];
        foreach ($meta as $date => $counts) {
            if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                continue;
            }
            $login   = is_array($counts) && isset($counts['login']) ? (int) $counts['login'] : 0;
            $publish = is_array($counts) && isset($counts['publish']) ? (int) $counts['publish'] : 0;
            $days[$date] = ['login' => $login, 'publish' => $publish, 'total' => $login + $publish];
        }

        $site = get_option(self::OPTION_SITE, []);
        if (is_array($site)) {
            foreach ($site as $date => $count) {
                $count = (int) $count;
                if (!isset($days[$date])) {
                    $days[$date] = ['login' => 0, 'publish' => 0, 'total' => 0];
                }
                $days[$date]['publish'] += $count;
                $days[$date]['total']   += $count;
            }
        }

        ksort($days);
        return $days;
    }

    /** Racha actual (con día de gracia) y mejor racha histórica. */
    public static function get_streak($user_id = 0) {
        $days = self::get_days($user_id);
        $today = current_time('Y-m-d');
        $cursor = strtotime($today);
        $current = 0;

        // Si hoy aún no hay actividad, la racha sigue viva desde ayer.
        if (empty($days[$today])) {
            $cursor = strtotime('-1 day', $cursor);
        }
        while (!empty($days[gmdate('Y-m-d', $cursor)])) {
            $current++;
            $cursor = strtotime('-1 day', $cursor);
            if ($current > 2000) {
                break;
            }
        }

        $best = 0;
        $run = 0;
        $prev = null;
        foreach ($days as $date => $counts) {
            if ($counts['total'] <= 0) {
                continue;
            }
            $ts = strtotime($date);
            if ($prev !== null && $ts - $prev === 86400) {
                $run++;
            } else {
                $run = 1;
            }
            $best = max($best, $run);
            $prev = $ts;
        }

        return [
            'current' => $current,
            'best'    => max($best, $current),
            'active'  => !empty($days[$today]),
            'today'   => $today,
        ];
    }

    /**
     * Cuadrícula de las últimas N semanas (lunes a domingo).
     * Devuelve ['weeks'=>[[cell,...],...], 'max'=>int, 'active_days'=>int]
     */
    public static function get_grid($weeks = 26, $user_id = 0) {
        $weeks = max(6, (int) $weeks);
        $days  = self::get_days($user_id);
        $today = strtotime(current_time('Y-m-d'));

        // Lunes de la semana actual
        $dow = (int) gmdate('N', $today);
        $monday = strtotime('-' . ($dow - 1) . ' days', $today);
        $start  = strtotime('-' . (($weeks - 1) * 7) . ' days', $monday);

        $grid = [];
        $max = 0;
        $active_days = 0;
        for ($w = 0; $w < $weeks; $w++) {
            $column = [];
            for ($d = 0; $d < 7; $d++) {
                $ts = strtotime('+' . ($w * 7 + $d) . ' days', $start);
                $date = gmdate('Y-m-d', $ts);
                $count = isset($days[$date]) ? (int) $days[$date]['total'] : 0;
                if ($count > 0) {
                    $active_days++;
                }
                $max = max($max, $count);
                $column[] = [
                    'date'    => $date,
                    'count'   => $count,
                    'future'  => $ts > $today,
                    'is_today'=> $date === gmdate('Y-m-d', $today),
                    'label'   => date_i18n('j M', $ts),
                ];
            }
            $grid[] = $column;
        }

        return ['weeks' => $grid, 'max' => $max, 'active_days' => $active_days];
    }

    /** Estadísticas de un rango de días con comparación del período anterior. */
    public static function range_stats($days = 30) {
        global $wpdb;
        $table = PowerCode_Analytics_DB::get_table_name();
        $days  = max(1, (int) $days);

        $current_from = gmdate('Y-m-d 00:00:00', strtotime(current_time('Y-m-d') . " -{$days} days"));
        $prev_from    = gmdate('Y-m-d 00:00:00', strtotime(current_time('Y-m-d') . ' -' . ($days * 2) . ' days'));

        $current = $wpdb->get_row($wpdb->prepare(
            "SELECT COUNT(*) AS views, COUNT(DISTINCT visitor_hash) AS visitors FROM {$table} WHERE visited_at >= %s",
            $current_from
        ), ARRAY_A);

        $previous = $wpdb->get_row($wpdb->prepare(
            "SELECT COUNT(*) AS views, COUNT(DISTINCT visitor_hash) AS visitors FROM {$table} WHERE visited_at >= %s AND visited_at < %s",
            $prev_from,
            $current_from
        ), ARRAY_A);

        return [
            'visitors'          => isset($current['visitors']) ? (int) $current['visitors'] : 0,
            'views'             => isset($current['views']) ? (int) $current['views'] : 0,
            'prev_visitors'     => isset($previous['visitors']) ? (int) $previous['visitors'] : 0,
            'prev_views'        => isset($previous['views']) ? (int) $previous['views'] : 0,
            'visitors_delta'    => self::delta(isset($current['visitors']) ? (int) $current['visitors'] : 0, isset($previous['visitors']) ? (int) $previous['visitors'] : 0),
            'views_delta'       => self::delta(isset($current['views']) ? (int) $current['views'] : 0, isset($previous['views']) ? (int) $previous['views'] : 0),
        ];
    }

    /** Variación porcentual segura. */
    public static function delta($current, $previous) {
        $current  = (int) $current;
        $previous = (int) $previous;
        if ($previous === 0) {
            return $current > 0 ? 100 : 0;
        }
        return (int) round((($current - $previous) / $previous) * 100);
    }

    /** Serie diaria para la gráfica principal. */
    public static function timeline($days = 14) {
        return PowerCode_Analytics_DB::get_timeline(max(7, (int) $days));
    }

    /** Páginas más vistas. */
    public static function top_pages($days = 30, $limit = 5) {
        return PowerCode_Analytics_DB::get_top_pages(max(1, (int) $days), (int) $limit);
    }

    /** Distribución por dispositivo. */
    public static function devices($days = 30) {
        return PowerCode_Analytics_DB::get_devices(max(1, (int) $days));
    }

    /** Publicaciones recientes del sitio. */
    public static function recent_posts($limit = 5) {
        return get_posts([
            'post_type'      => 'post',
            'post_status'    => ['publish', 'draft', 'pending'],
            'posts_per_page' => (int) $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
    }

    /** Conteo de artículos publicados y del último mes. */
    public static function posts_stats() {
        $counts = wp_count_posts('post');
        $month  = get_posts([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'date_query'     => [['after' => '30 days ago']],
            'fields'         => 'ids',
            'posts_per_page' => -1,
        ]);
        return [
            'published' => isset($counts->publish) ? (int) $counts->publish : 0,
            'drafts'    => isset($counts->draft) ? (int) $counts->draft : 0,
            'last_30'   => is_array($month) ? count($month) : 0,
        ];
    }

    /**
     * Siembra una sola vez las fechas reales de publicación existentes,
     * para que la cuadrícula no arranque vacía en webs ya publicadas.
     */
    public static function seed_publish_history() {
        if (get_option('powercode_activity_seeded')) {
            return;
        }
        $posts = get_posts([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ]);
        $site = get_option(self::OPTION_SITE, []);
        if (!is_array($site)) {
            $site = [];
        }
        foreach ($posts as $post_id) {
            $date = get_post_time('Y-m-d', false, $post_id);
            if (!$date) {
                continue;
            }
            $site[$date] = (int) (isset($site[$date]) ? $site[$date] : 0) + 1;
        }
        ksort($site);
        update_option(self::OPTION_SITE, $site, false);
        update_option('powercode_activity_seeded', 1, false);
    }
}
