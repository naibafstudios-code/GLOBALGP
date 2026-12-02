<?php
/**
 * POWERCode Admin - Roles & Permissions Registry
 *
 * Extensible registry defining sections, actions and capability mappings.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Roles_Registry {

    public static function init() {
        // Inicialización
    }

    /**
     * Obtiene el listado de secciones registradas y sus capacidades asociadas
     */
    public static function get_sections() {
        $sections = [
            'dashboard' => [
                'label'       => 'Escritorio & Métricas',
                'icon'        => 'fa-gauge-high',
                'pages'       => ['index.php'],
                'actions'     => ['view'],
                'default_cap' => 'read',
            ],
            'posts' => [
                'label'       => 'Entradas (Posts)',
                'icon'        => 'fa-pen-to-square',
                'pages'       => ['edit.php', 'post-new.php', 'edit-tags.php'],
                'actions'     => ['view', 'create', 'edit', 'delete'],
                'default_cap' => 'edit_posts',
            ],
            'pages' => [
                'label'       => 'Páginas',
                'icon'        => 'fa-file-lines',
                'pages'       => ['edit.php?post_type=page', 'post-new.php?post_type=page'],
                'actions'     => ['view', 'create', 'edit', 'delete'],
                'default_cap' => 'edit_pages',
            ],
            'media' => [
                'label'       => 'Biblioteca de Medios',
                'icon'        => 'fa-photo-film',
                'pages'       => ['upload.php', 'media-new.php'],
                'actions'     => ['view', 'create', 'delete'],
                'default_cap' => 'upload_files',
            ],
            'comments' => [
                'label'       => 'Comentarios',
                'icon'        => 'fa-comments',
                'pages'       => ['edit-comments.php', 'comment.php'],
                'actions'     => ['view', 'edit', 'delete'],
                'default_cap' => 'moderate_comments',
            ],
            'appearance' => [
                'label'       => 'Apariencia & Temas',
                'icon'        => 'fa-wand-magic-sparkles',
                'pages'       => ['themes.php', 'customize.php', 'widgets.php', 'nav-menus.php', 'theme-editor.php'],
                'actions'     => ['view', 'manage'],
                'default_cap' => 'switch_themes',
            ],
            'plugins' => [
                'label'       => 'Plugins & Extensiones',
                'icon'        => 'fa-puzzle-piece',
                'pages'       => ['plugins.php', 'plugin-install.php', 'plugin-editor.php'],
                'actions'     => ['view', 'manage'],
                'default_cap' => 'activate_plugins',
            ],
            'users' => [
                'label'       => 'Usuarios & Perfiles',
                'icon'        => 'fa-users',
                'pages'       => ['users.php', 'user-new.php', 'user-edit.php'],
                'actions'     => ['view', 'create', 'edit', 'delete'],
                'default_cap' => 'list_users',
            ],
            'tools' => [
                'label'       => 'Herramientas',
                'icon'        => 'fa-toolbox',
                'pages'       => ['tools.php', 'import.php', 'export.php', 'site-health.php', 'export-personal-data.php', 'erase-personal-data.php'],
                'actions'     => ['view', 'manage'],
                'default_cap' => 'manage_options',
            ],
            'settings' => [
                'label'       => 'Configuración de WordPress',
                'icon'        => 'fa-sliders',
                'pages'       => ['options-general.php', 'options-writing.php', 'options-reading.php', 'options-discussion.php', 'options-media.php', 'options-permalink.php', 'options-privacy.php'],
                'actions'     => ['view', 'manage'],
                'default_cap' => 'manage_options',
            ],
            'powercode_settings' => [
                'label'       => 'Ajustes de POWERCode',
                'icon'        => 'fa-bolt',
                'pages'       => ['admin.php?page=powercode-settings'],
                'actions'     => ['view', 'manage'],
                'default_cap' => 'manage_options',
            ],
        ];

        return apply_filters('powercode_registered_permission_sections', $sections);
    }

    /**
     * Verifica si un rol específico tiene permiso para una acción en una sección
     *
     * @param string $role_name
     * @param string $section_id
     * @param string $action 'view', 'create', 'edit', 'delete', 'manage'
     * @return bool
     */
    public static function role_can($role_name, $section_id, $action = 'view') {
        // El administrador siempre tiene acceso total sin restricciones
        if ($role_name === 'administrator') {
            return true;
        }

        $matrix = PowerCode_Settings::get('roles_matrix', []);
        
        // Si hay una regla explícita en la matriz guardada
        if (isset($matrix[$role_name][$section_id][$action])) {
            return !empty($matrix[$role_name][$section_id][$action]);
        }

        // Si no está personalizada en la matriz, comprobar la capability por defecto de WP
        $sections = self::get_sections();
        if (isset($sections[$section_id])) {
            $wp_role = get_role($role_name);
            if ($wp_role && !empty($sections[$section_id]['default_cap'])) {
                return $wp_role->has_cap($sections[$section_id]['default_cap']);
            }
        }

        return false;
    }

    /**
     * Sanitiza la matriz de roles enviada desde la UI
     */
    public static function sanitize_matrix($input) {
        $clean = [];
        $sections = self::get_sections();
        $allowed_actions = ['view', 'create', 'edit', 'delete', 'manage'];

        if (!is_array($input)) {
            return $clean;
        }

        foreach ($input as $role => $sec_data) {
            $role_clean = sanitize_key($role);
            if (!is_array($sec_data)) continue;

            foreach ($sec_data as $section_id => $actions) {
                $section_clean = sanitize_key($section_id);
                if (!isset($sections[$section_clean]) || !is_array($actions)) continue;

                foreach ($actions as $action => $val) {
                    $action_clean = sanitize_key($action);
                    if (in_array($action_clean, $allowed_actions, true)) {
                        $clean[$role_clean][$section_clean][$action_clean] = !empty($val) ? 1 : 0;
                    }
                }
            }
        }

        return $clean;
    }
}
