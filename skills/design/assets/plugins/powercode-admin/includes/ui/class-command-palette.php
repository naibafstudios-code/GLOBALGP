<?php
/**
 * POWERCode Admin - Command Palette (Ctrl+K)
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Command_Palette {

    public static function init() {
        $self = new self();
        add_action('wp_ajax_powercode_palette_search', [$self, 'ajax_live_search']);
    }

    /**
     * Búsqueda en vivo rápida para la paleta de comandos
     */
    public function ajax_live_search() {
        check_ajax_referer(PowerCode_Settings::NONCE_ACTION, 'nonce');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(['message' => 'No autorizado']);
        }

        $query = isset($_GET['q']) ? sanitize_text_field($_GET['q']) : '';
        if (empty($query)) {
            wp_send_json_success([]);
        }

        $results = [];

        // 1. Acciones de Sistema Frecuentes
        $system_actions = [
            ['title' => 'Nueva Entrada', 'subtitle' => 'Crear post en el blog', 'url' => admin_url('post-new.php'), 'icon' => 'fa-solid fa-pen-to-square', 'cat' => 'Acción'],
            ['title' => 'Nueva Página', 'subtitle' => 'Crear nueva página estática', 'url' => admin_url('post-new.php?post_type=page'), 'icon' => 'fa-solid fa-file-circle-plus', 'cat' => 'Acción'],
            ['title' => 'Subir Medios', 'subtitle' => 'Añadir imágenes o documentos', 'url' => admin_url('media-new.php'), 'icon' => 'fa-solid fa-cloud-arrow-up', 'cat' => 'Acción'],
            ['title' => 'Ajustes de POWERCode', 'subtitle' => 'Personalizar apariencia y roles', 'url' => admin_url('admin.php?page=powercode-settings'), 'icon' => 'fa-solid fa-bolt', 'cat' => 'Sistema'],
            ['title' => 'Ver Sitio Web', 'subtitle' => 'Abrir frontend público', 'url' => home_url('/'), 'icon' => 'fa-solid fa-arrow-up-right-from-square', 'cat' => 'Navegación'],
        ];

        foreach ($system_actions as $action) {
            if (stripos($action['title'], $query) !== false || stripos($action['subtitle'], $query) !== false) {
                $results[] = $action;
            }
        }

        // 2. Pantallas del propio administrador (el menú visible del usuario).
        $seen = [];
        global $menu, $submenu;
        $screens = [];
        if (is_array($menu)) {
            foreach ($menu as $item) {
                if (!is_array($item) || empty($item[0]) || empty($item[2]) || empty($item[1]) || !current_user_can($item[1])) {
                    continue;
                }
                if (!empty($item[4]) && strpos($item[4], 'wp-menu-separator') !== false) {
                    continue;
                }
                $title = trim(wp_strip_all_tags(preg_replace('/<span.*$/s', '', $item[0])));
                if ($title !== '') {
                    $screens[] = ['title' => $title, 'slug' => $item[2], 'sub' => 'Pantalla del panel'];
                }
                if (!empty($submenu[$item[2]]) && is_array($submenu[$item[2]])) {
                    foreach ($submenu[$item[2]] as $sub) {
                        if (!is_array($sub) || empty($sub[0]) || empty($sub[2]) || (isset($sub[1]) && !current_user_can($sub[1]))) {
                            continue;
                        }
                        $sub_title = trim(wp_strip_all_tags(preg_replace('/<span.*$/s', '', $sub[0])));
                        if ($sub_title !== '' && $sub_title !== $title) {
                            $screens[] = ['title' => $sub_title, 'slug' => $sub[2], 'sub' => $title];
                        }
                    }
                }
            }
        }
        // En admin-ajax el menú global no siempre está construido: catálogo base.
        if (empty($screens)) {
            $base = [
                ['Entradas', 'edit.php', 'Contenido'],
                ['Añadir entrada', 'post-new.php', 'Contenido'],
                ['Categorías', 'edit-tags.php?taxonomy=category', 'Contenido'],
                ['Etiquetas', 'edit-tags.php?taxonomy=post_tag', 'Contenido'],
                ['Páginas', 'edit.php?post_type=page', 'Contenido'],
                ['Añadir página', 'post-new.php?post_type=page', 'Contenido'],
                ['Medios', 'upload.php', 'Contenido'],
                ['Comentarios', 'edit-comments.php', 'Contenido'],
                ['Perfil', 'profile.php', 'Cuenta'],
                ['Panel de control', 'pc-panel', 'COSEGI'],
                ['Métricas', 'powercode-analytics', 'COSEGI'],
                ['Ver mi web', home_url('/'), 'Navegación'],
            ];
            foreach ($base as $row) {
                $screens[] = ['title' => $row[0], 'slug' => $row[1], 'sub' => $row[2]];
            }
        }

        foreach ($screens as $screen) {
            if (stripos($screen['title'], $query) === false) {
                continue;
            }
            if (isset($seen[$screen['slug']])) {
                continue;
            }
            $seen[$screen['slug']] = true;
            $slug = $screen['slug'];
            if (strpos($slug, 'http') === 0) {
                $url = $slug;
            } elseif (strpos($slug, '.php') !== false) {
                $url = admin_url($slug);
            } else {
                $url = admin_url('admin.php?page=' . $slug);
            }
            $results[] = [
                'title'    => $screen['title'],
                'subtitle' => $screen['sub'],
                'icon'     => 'fa-solid fa-table-columns',
                'cat'      => 'Pantalla',
                'url'      => $url,
            ];
        }

        // 3. Búsqueda de Posts y Páginas
        $posts = get_posts([
            's'              => $query,
            'post_type'      => ['post', 'page'],
            'posts_per_page' => 8,
            'post_status'    => 'any'
        ]);

        foreach ($posts as $p) {
            $is_page = ($p->post_type === 'page');
            $results[] = [
                'title'    => get_the_title($p->ID),
                'subtitle' => 'Editar ' . ($is_page ? 'Página' : 'Entrada'),
                'icon'     => $is_page ? 'fa-solid fa-file-lines' : 'fa-solid fa-newspaper',
                'cat'      => 'Contenido',
                'url'      => get_edit_post_link($p->ID, '')
            ];
        }

        wp_send_json_success($results);
    }
}
