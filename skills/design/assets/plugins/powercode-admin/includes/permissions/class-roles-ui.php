<?php
/**
 * POWERCode Admin - Roles & Permissions Visual UI
 *
 * Renders the interactive permission matrix and handles AJAX saves.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Roles_UI {

    public static function init() {
        $self = new self();
        add_action('wp_ajax_powercode_save_roles_matrix', [$self, 'ajax_save_roles_matrix']);
    }

    /**
     * Renderiza el componente visual de la matriz de permisos
     */
    public static function render() {
        global $wp_roles;
        if (!isset($wp_roles)) {
            $wp_roles = new WP_Roles();
        }

        $all_roles = $wp_roles->get_names();
        // Excluir administrador de la edición porque siempre tiene 100% de permisos
        unset($all_roles['administrator']);

        $sections = PowerCode_Roles_Registry::get_sections();
        $saved_matrix = PowerCode_Settings::get('roles_matrix', []);
        ?>
        <div class="powercode-roles-manager">
            <div class="powercode-roles-header">
                <div>
                    <h3><i class="fa-solid fa-user-shield"></i> Control de Acceso por Secciones y Roles</h3>
                    <p class="powercode-section-desc">Define exactamente qué secciones y acciones tiene permitidas cada rol de usuario en la plataforma.</p>
                </div>
                <button type="button" class="powercode-btn powercode-btn-primary" id="powercode-save-roles-btn">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar Permisos
                </button>
            </div>

            <div class="powercode-roles-tabs">
                <?php $first = true; foreach ($all_roles as $role_key => $role_name): ?>
                    <button type="button" class="powercode-role-tab <?php echo $first ? 'active' : ''; ?>" data-role="<?php echo esc_attr($role_key); ?>">
                        <i class="fa-solid fa-user-gear"></i> <?php echo esc_html(translate_user_role($role_name)); ?>
                    </button>
                <?php $first = false; endforeach; ?>
            </div>

            <?php $first = true; foreach ($all_roles as $role_key => $role_name): ?>
            <div class="powercode-role-panel <?php echo $first ? 'active' : ''; ?>" id="role-panel-<?php echo esc_attr($role_key); ?>">
                <table class="powercode-matrix-table">
                    <thead>
                        <tr>
                            <th class="col-section">Sección del Panel</th>
                            <th class="col-action">Ver</th>
                            <th class="col-action">Crear</th>
                            <th class="col-action">Editar</th>
                            <th class="col-action">Eliminar</th>
                            <th class="col-action">Administrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sections as $sec_id => $sec_data): 
                            $allowed_actions = $sec_data['actions'];
                        ?>
                        <tr>
                            <td class="cell-section">
                                <i class="fa-solid <?php echo esc_attr($sec_data['icon']); ?>"></i>
                                <span><?php echo esc_html($sec_data['label']); ?></span>
                            </td>
                            <?php foreach (['view', 'create', 'edit', 'delete', 'manage'] as $act): ?>
                            <td class="cell-action">
                                <?php if (in_array($act, $allowed_actions, true)): 
                                    $is_checked = PowerCode_Roles_Registry::role_can($role_key, $sec_id, $act);
                                ?>
                                    <label class="powercode-matrix-check">
                                        <input type="checkbox" 
                                               name="powercode_settings[roles_matrix][<?php echo esc_attr($role_key); ?>][<?php echo esc_attr($sec_id); ?>][<?php echo esc_attr($act); ?>]" 
                                               value="1" 
                                               <?php checked($is_checked, true); ?> />
                                        <span class="powercode-check-custom"></span>
                                    </label>
                                <?php else: ?>
                                    <span class="powercode-na-dash">—</span>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php $first = false; endforeach; ?>
        </div>
        <?php
    }

    /**
     * AJAX: Guarda la matriz completa de roles
     */
    public function ajax_save_roles_matrix() {
        check_ajax_referer(PowerCode_Settings::NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'No autorizado']);
        }

        $raw_matrix = isset($_POST['matrix']) ? json_decode(stripslashes($_POST['matrix']), true) : [];
        $clean_matrix = PowerCode_Roles_Registry::sanitize_matrix($raw_matrix);

        $settings = PowerCode_Settings::get_settings();
        $settings['roles_matrix'] = $clean_matrix;
        update_option(PowerCode_Settings::OPTION_KEY, $settings);

        wp_send_json_success(['message' => 'Matriz de permisos guardada y aplicada correctamente']);
    }
}
