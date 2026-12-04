<?php
/**
 * POWERCode Admin - Navigation & Sidebar Manager
 *
 * Injects corporate brand header, accordion navigation and sticky user card.
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Navigation {

    public static function init() {
        $self = new self();
        add_action('admin_head',   [$self, 'inject_sidebar_brand_and_accordion'], 999);
        add_action('admin_footer', [$self, 'render_sidebar_user_card']);
    }

    /**
     * Inyecta la cabecera de la marca y la interactividad del acordeón
     */
    public function inject_sidebar_brand_and_accordion() {
        if (!is_admin()) return;

        $settings        = PowerCode_Settings::get_settings();
        $brand_name      = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        $custom_logo_url = !empty($settings['custom_logo_url']) ? esc_url($settings['custom_logo_url']) : get_site_icon_url(64);
        $has_logo        = !empty($custom_logo_url);
        $first_letter    = strtoupper(mb_substr($brand_name, 0, 1, 'UTF-8'));

        ob_start();
        ?>
        <div class="powercode-sidebar-brand-inner" style="display:flex;align-items:center;gap:8px;text-decoration:none;width:100%;box-sizing:border-box;">
            <?php if ($has_logo): ?>
                <img src="<?php echo esc_url($custom_logo_url); ?>" alt="<?php echo esc_attr($brand_name); ?>" style="width:24px;height:24px;border-radius:6px;object-fit:contain;flex-shrink:0;background:rgba(255,255,255,0.06);" />
            <?php else: ?>
                <div style="width:24px;height:24px;border-radius:6px;background:var(--pc-color-primary, #6366f1);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 6px rgba(99,102,241,0.4);color:#ffffff;font-weight:800;font-size:12px;">
                    <?php echo esc_html($first_letter); ?>
                </div>
            <?php endif; ?>
            <div style="display:flex;flex-direction:column;line-height:1.15;overflow:hidden;">
                <span style="font-size:12px;font-weight:700;color:#ffffff;letter-spacing:-0.2px;white-space:nowrap;text-overflow:ellipsis;overflow:hidden;">
                    <?php echo esc_html($brand_name); ?>
                </span>
                <span class="powercode-sidebar-brand-badge" style="font-size:8.5px;font-weight:700;color:var(--pc-color-accent);text-transform:uppercase;letter-spacing:0.4px;">Panel de Control</span>
            </div>
        </div>
        <?php
        $brand_html = ob_get_clean();
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var menuWrap = document.getElementById('adminmenuwrap');
                var adminMenu = document.getElementById('adminmenu');

                // 1. Inyectar marca corporativa en el encabezado del sidebar
                if (menuWrap && adminMenu && !document.querySelector('.powercode-sidebar-brand')) {
                    var brandContainer = document.createElement('div');
                    brandContainer.className = 'powercode-sidebar-brand';
                    var brandLink = document.createElement('a');
                    brandLink.href = '<?php echo esc_url(admin_url()); ?>';
                    brandLink.title = '<?php echo esc_attr($brand_name); ?>';
                    brandLink.style.cssText = 'text-decoration:none; display:block; width:100%;';
                    brandLink.innerHTML = <?php echo json_encode($brand_html); ?>;
                    brandContainer.appendChild(brandLink);
                    menuWrap.insertBefore(brandContainer, adminMenu);
                }

                // 2. Acordeón inteligente para submenús
                if (adminMenu) {
                    var items = adminMenu.querySelectorAll('li.menu-top.wp-has-submenu');
                    items.forEach(function(item) {
                        var link = item.querySelector('a.menu-top');
                        var submenu = item.querySelector('.wp-submenu');
                        if (!link || !submenu) return;

                        var realLinks = submenu.querySelectorAll('li:not(.wp-submenu-head)');
                        if (realLinks.length === 0) return;

                        // Agregar chevron interactivo con micro SVG
                        if (!link.querySelector('.powercode-dropdown-chevron')) {
                            var chevron = document.createElement('span');
                            chevron.className = 'powercode-dropdown-chevron';
                            chevron.setAttribute('aria-label', 'Desplegar submenú');
                            chevron.innerHTML = '<svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="pointer-events:none;"><polyline points="6 9 12 15 18 9"></polyline></svg>';
                            link.appendChild(chevron);
                        }

                        link.addEventListener('click', function(e) {
                            if (e.target.closest('.powercode-dropdown-chevron')) {
                                e.preventDefault();
                                e.stopPropagation();
                                item.classList.toggle('powercode-menu-open');
                                return;
                            }

                            var href = link.getAttribute('href');
                            if (!href || href === '#' || href === 'javascript:void(0);') {
                                e.preventDefault();
                                item.classList.toggle('powercode-menu-open');
                            }
                        });
                    });
                }
            });
        </script>
        <?php
    }

    /**
     * Renderiza la tarjeta del perfil de usuario en el pie del menú lateral
     */
    public function render_sidebar_user_card() {
        if (!is_admin() || !is_user_logged_in()) return;

        $user = wp_get_current_user();
        if (!$user || !$user->exists()) return;

        $avatar_url   = get_avatar_url($user->ID, ['size' => 68]);
        $display_name = !empty($user->display_name) ? $user->display_name : 'Usuario';
        $roles        = (array) $user->roles;
        $role_name    = !empty($roles) ? translate_user_role(ucfirst(reset($roles))) : 'Usuario';
        $profile_url  = admin_url('profile.php');
        ?>
        <a href="<?php echo esc_url($profile_url); ?>" class="powercode-sidebar-user-card" title="Mi Perfil">
            <img src="<?php echo esc_url($avatar_url); ?>" class="powercode-sidebar-user-avatar" alt="<?php echo esc_attr($display_name); ?>" />
            <div class="powercode-sidebar-user-info">
                <span class="powercode-sidebar-user-name"><?php echo esc_html($display_name); ?></span>
                <span class="powercode-sidebar-user-role"><?php echo esc_html($role_name); ?></span>
            </div>
        </a>
        <?php
    }
}
