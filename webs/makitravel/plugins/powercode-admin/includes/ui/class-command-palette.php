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

        // 2. Búsqueda de Posts y Páginas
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
