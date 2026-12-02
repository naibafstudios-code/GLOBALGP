<?php
/**
 * POWERCode Admin - Server-Side Permission Guard
 *
 * Enforces section and action permissions both on visual menus and on direct URL requests.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Permission_Guard {

    public static function init() {
        $self = new self();
        add_action('admin_init', [$self, 'enforce_request_permissions'], 1);
        add_action('admin_menu', [$self, 'filter_admin_menus_by_role'], 99999);
    }

    /**
     * Intercepta la petición en el servidor antes de que cualquier controlador se ejecute
     */
    public function enforce_request_permissions() {
        if (!is_admin() || wp_doing_ajax() || wp_doing_cron()) {
            return;
        }

        $user = wp_get_current_user();
        if (!$user || !$user->exists()) {
            return;
        }

        $roles = (array) $user->roles;
        $primary_role = !empty($roles) ? reset($roles) : '';

        // El administrador maestro siempre tiene acceso sin restricciones
        if ($primary_role === 'administrator') {
            return;
        }

        global $pagenow;
        $section_info = $this->detect_current_section_and_action($pagenow);

        if (!$section_info) {
            return; // No es una sección administrada por la matriz
        }

        $section = $section_info['section'];
        $action  = $section_info['action'];

        $can = PowerCode_Roles_Registry::role_can($primary_role, $section, $action);

        if (!$can) {
            $this->handle_access_denied($section, $action);
        }
    }

    /**
     * Filtra los arrays globales $menu y $submenu según los permisos de visualización del rol
     */
    public function filter_admin_menus_by_role() {
        $user = wp_get_current_user();
        if (!$user || !$user->exists()) {
            return;
        }

        $roles = (array) $user->roles;
        $primary_role = !empty($roles) ? reset($roles) : '';

        if ($primary_role === 'administrator') {
            return;
        }

        global $menu, $submenu;
        if (!is_array($menu)) {
            return;
        }

        $mapping = [
            'index.php'              => 'dashboard',
            'edit.php'               => 'posts',
            'edit.php?post_type=page'=> 'pages',
            'upload.php'             => 'media',
            'edit-comments.php'      => 'comments',
            'themes.php'             => 'appearance',
            'plugins.php'            => 'plugins',
            'users.php'              => 'users',
            'tools.php'              => 'tools',
            'options-general.php'    => 'settings',
            'powercode-settings'     => 'powercode_settings',
        ];

        foreach ($menu as $index => $item) {
            $menu_slug = isset($item[2]) ? $item[2] : '';

            foreach ($mapping as $slug_key => $section_id) {
                if (strpos($menu_slug, $slug_key) !== false) {
                    if (!PowerCode_Roles_Registry::role_can($primary_role, $section_id, 'view')) {
                        unset($menu[$index]);
                        if (isset($submenu[$menu_slug])) {
                            unset($submenu[$menu_slug]);
                        }
                    }
                    break;
                }
            }
        }
    }

    /**
     * Detecta la sección y acción a partir del entorno actual de WordPress
     */
    private function detect_current_section_and_action($pagenow) {
        $post_type = isset($_GET['post_type']) ? sanitize_key($_GET['post_type']) : '';
        $page      = isset($_GET['page']) ? sanitize_key($_GET['page']) : '';

        if ($page === 'powercode-settings') {
            return ['section' => 'powercode_settings', 'action' => 'view'];
        }

        if ($pagenow === 'index.php') {
            return ['section' => 'dashboard', 'action' => 'view'];
        }

        if ($pagenow === 'upload.php' || $pagenow === 'media-new.php') {
            $action = ($pagenow === 'media-new.php') ? 'create' : 'view';
            return ['section' => 'media', 'action' => $action];
        }

        if ($pagenow === 'edit-comments.php' || $pagenow === 'comment.php') {
            return ['section' => 'comments', 'action' => 'view'];
        }

        if (in_array($pagenow, ['themes.php', 'customize.php', 'widgets.php', 'nav-menus.php', 'theme-editor.php'])) {
            return ['section' => 'appearance', 'action' => 'view'];
        }

        if (in_array($pagenow, ['plugins.php', 'plugin-install.php', 'plugin-editor.php'])) {
            return ['section' => 'plugins', 'action' => 'view'];
        }

        if (in_array($pagenow, ['users.php', 'user-new.php', 'user-edit.php'])) {
            $action = ($pagenow === 'user-new.php') ? 'create' : 'view';
            return ['section' => 'users', 'action' => $action];
        }

        if (in_array($pagenow, ['tools.php', 'import.php', 'export.php', 'site-health.php'])) {
            return ['section' => 'tools', 'action' => 'view'];
        }

        if (strpos($pagenow, 'options-') === 0) {
            return ['section' => 'settings', 'action' => 'view'];
        }

        if ($pagenow === 'edit.php' || $pagenow === 'post-new.php' || $pagenow === 'post.php') {
            $is_page = ($post_type === 'page');
            if ($pagenow === 'post.php' && isset($_GET['post'])) {
                $p = get_post((int)$_GET['post']);
                if ($p && $p->post_type === 'page') {
                    $is_page = true;
                }
            }

            $section = $is_page ? 'pages' : 'posts';
            $action  = 'view';
            $req_action = isset($_REQUEST['action']) ? sanitize_key($_REQUEST['action']) : '';

            if ($pagenow === 'post-new.php') {
                $action = 'create';
            } elseif ($pagenow === 'post.php') {
                if (in_array($req_action, ['trash', 'delete'])) {
                    $action = 'delete';
                } else {
                    $action = 'edit';
                }
            } elseif ($pagenow === 'edit.php' && in_array($req_action, ['trash', 'delete'])) {
                $action = 'delete';
            }

            return ['section' => $section, 'action' => $action];
        }

        return null;
    }

    /**
     * Muestra una pantalla moderna de Acceso Restringido en lugar de un error feo de WordPress
     */
    private function handle_access_denied($section, $action) {
        status_header(403);
        $brand = PowerCode_Settings::get('brand_name', 'POWERCode');
        $home  = admin_url('index.php');
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Acceso Restringido — <?php echo esc_html($brand); ?></title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
            <style>
                body {
                    margin: 0;
                    padding: 0;
                    background: #0f172a;
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-height: 100vh;
                    color: #f8fafc;
                }
                .pc-denied-card {
                    background: #1e293b;
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    border-radius: 16px;
                    padding: 40px;
                    max-width: 460px;
                    text-align: center;
                    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
                }
                .pc-denied-icon {
                    width: 64px;
                    height: 64px;
                    background: rgba(239, 68, 68, 0.15);
                    border: 1px solid rgba(239, 68, 68, 0.3);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 20px auto;
                    color: #ef4444;
                    font-size: 28px;
                }
                h1 { font-size: 22px; margin: 0 0 10px 0; font-weight: 700; }
                p { color: #94a3b8; font-size: 14px; line-height: 1.6; margin: 0 0 24px 0; }
                .pc-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    background: #6366f1;
                    color: #ffffff;
                    text-decoration: none;
                    font-weight: 600;
                    padding: 10px 24px;
                    border-radius: 8px;
                    font-size: 14px;
                    transition: background 0.2s ease;
                }
                .pc-btn:hover { background: #4f46e5; }
            </style>
        </head>
        <body>
            <div class="pc-denied-card">
                <div class="pc-denied-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h1>Acceso No Autorizado</h1>
                <p>Tu rol de usuario no cuenta con los permisos necesarios para acceder a la sección <strong><?php echo esc_html($section); ?></strong> en esta plataforma.</p>
                <a href="<?php echo esc_url($home); ?>" class="pc-btn"><i class="fa-solid fa-arrow-left"></i> Volver al Inicio</a>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}
