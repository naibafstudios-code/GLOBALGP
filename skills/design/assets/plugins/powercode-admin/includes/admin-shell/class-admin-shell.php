<?php
/**
 * POWERCode Admin - Unified Premium Admin Shell
 *
 * Sustituye el menú nativo de WordPress por una barra lateral propia,
 * idéntica al Panel Premium, en TODAS las pantallas del administrador.
 * Incluye drawer móvil real con overlay, búsqueda de menús y submenús.
 *
 * @package POWERCode_Admin
 * @version 4.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Admin_Shell {

    const WIDTH = 258;

    public static function init() {
        $self = new self();
        add_action('in_admin_header',     [$self, 'render_shell']);
        add_action('admin_enqueue_scripts', [$self, 'enqueue'], 101);
        add_filter('admin_body_class',    [$self, 'body_class']);
        // La barra de WordPress se oculta en el servidor, no solo por CSS: así
        // no reaparece si una hoja de estilos llega tarde o queda cacheada.
        add_filter('show_admin_bar',      [$self, 'hide_admin_bar']);
        add_action('admin_init',          [$self, 'force_hide_admin_bar'], 30);
    }

    /** El panel premium ya trae su propio sidebar: no duplicar. */
    private static function is_panel_page() {
        return isset($_GET['page']) && $_GET['page'] === PowerCode_Experience::PAGE_SLUG;
    }

    /** Gutenberg es una app a pantalla completa: con un sidebar propio encima
     *  el lienzo queda vacío, así que ahí manda el chrome nativo de WordPress. */
    private static function is_block_editor() {
        $pagenow = isset($GLOBALS['pagenow']) ? $GLOBALS['pagenow'] : '';
        return in_array($pagenow, ['post.php', 'post-new.php'], true);
    }

    public function hide_admin_bar($show) {
        if (!is_admin() || self::is_block_editor()) {
            return $show;
        }
        if (self::is_panel_page() || current_user_can(PowerCode_Experience::CAP)) {
            return false;
        }
        return $show;
    }

    /** En el admin, WordPress fuerza la barra aunque `show_admin_bar(false)`:
     *  la única vía es quitar su render antes de que se pinte. */
    public function force_hide_admin_bar() {
        if (self::is_block_editor()) {
            return;
        }
        if (self::is_panel_page() || current_user_can(PowerCode_Experience::CAP)) {
            show_admin_bar(false);
            remove_action('in_admin_header', 'wp_admin_bar_render', 0);
            remove_action('wp_footer', 'wp_admin_bar_render', 0);
        }
    }

    public function body_class($classes) {
        if (!self::is_panel_page() && !self::is_block_editor()) {
            $classes .= ' pcx-has-shell';
        }
        return $classes;
    }

    public function enqueue() {
        if (self::is_panel_page() || self::is_block_editor()) {
            return;
        }
        $ver = (defined('WP_DEBUG') && WP_DEBUG) ? time() : POWERCODE_VERSION;
        wp_enqueue_style(
            'powercode-admin-shell',
            POWERCODE_URL . 'assets/css/admin-shell.css',
            ['powercode-tokens'],
            $ver
        );
        wp_enqueue_script(
            'powercode-admin-shell',
            POWERCODE_URL . 'assets/js/admin-shell.js',
            [],
            $ver,
            true
        );
    }

    /** Icono de línea por pantalla; si no hay mapa, usa el dashicon nativo. */
    private static function icon_for($slug, $dashicon) {
        $map = [
            'index.php'                => 'home',
            'edit.php'                 => 'file',
            'upload.php'               => 'image',
            'edit.php?post_type=page'  => 'file',
            'edit-comments.php'        => 'chat',
            'themes.php'               => 'palette',
            'plugins.php'              => 'puzzle',
            'users.php'                => 'users',
            'tools.php'                => 'tool',
            'options-general.php'      => 'settings',
            'pc-panel'                 => 'sparkle',
            'powercode-settings'       => 'settings',
            'powercode-analytics'      => 'chart',
        ];
        if (isset($map[$slug])) {
            return '<span class="pcx-as-ico">' . PowerCode_Experience::icon($map[$slug], 19) . '</span>';
        }
        if ($dashicon) {
            return '<span class="dashicons ' . esc_attr($dashicon) . ' pcx-as-dash"></span>';
        }
        return '<span class="pcx-as-ico">' . PowerCode_Experience::icon('compass', 19) . '</span>';
    }

    /** Construye el árbol de menús respetando capacidades y elementos ocultos. */
    private static function build_menu() {
        global $menu, $submenu, $parent_file, $submenu_file, $pagenow;

        if (!is_array($menu)) {
            return [];
        }

        $current_parent = $parent_file ? $parent_file : $pagenow;
        $current_sub    = $submenu_file;
        $tree = [];

        foreach ($menu as $item) {
            if (!is_array($item) || empty($item[0]) || empty($item[2])) {
                continue;
            }
            if (!empty($item[4]) && strpos($item[4], 'wp-menu-separator') !== false) {
                continue;
            }
            if (empty($item[1]) || !current_user_can($item[1])) {
                continue;
            }

            $slug  = $item[2];

            // Un solo acceso a cada sitio: el panel ya tiene su CTA dorado y los
            // editores aterrizan en él, así que ni "Panel" ni "Escritorio" se
            // repiten en la lista.
            if ($slug === 'pc-panel') {
                continue;
            }
            if ($slug === 'index.php' && !current_user_can('manage_options')) {
                continue;
            }

            $raw_title = preg_replace('/<span.*$/s', '', $item[0]);
            $title = trim(wp_strip_all_tags(html_entity_decode($raw_title, ENT_QUOTES, 'UTF-8')));
            if ($title === '') {
                continue;
            }

            $children = [];
            if (!empty($submenu[$slug]) && is_array($submenu[$slug])) {
                foreach ($submenu[$slug] as $sub) {
                    if (!is_array($sub) || empty($sub[0]) || empty($sub[2])) {
                        continue;
                    }
                    if (!empty($sub[1]) && !current_user_can($sub[1])) {
                        continue;
                    }
                    $raw_sub = preg_replace('/<span.*$/s', '', $sub[0]);
                    $sub_title = trim(wp_strip_all_tags(html_entity_decode($raw_sub, ENT_QUOTES, 'UTF-8')));
                    if ($sub_title === '' || $sub_title === $title) {
                        continue;
                    }
                    $children[] = [
                        'title'  => $sub_title,
                        'slug'   => $sub[2],
                        'active' => ($current_sub === $sub[2]) || ($current_sub === '' && $current_parent === $slug && $sub[2] === $slug),
                    ];
                }
            }

            $is_active = ($current_parent === $slug) || ($pagenow === $slug) || ($slug === 'index.php' && $pagenow === 'index.php');
            if ($slug === 'pc-panel' && $current_parent === 'pc-panel') {
                $is_active = true;
            }

            $tree[] = [
                'title'    => $title,
                'slug'     => $slug,
                'icon'     => isset($item[6]) ? $item[6] : '',
                'active'   => $is_active,
                'children' => $children,
            ];
        }

        return $tree;
    }

    /** URL final de un ítem del menú (admite slugs con query string). */
    private static function url_for($slug) {
        // Slugs de pantalla nativa: edit.php, upload.php, options-general.php
        // o edit.php?post_type=page. Sin esto se generaba admin.php?page=edit.php,
        // que WordPress rechaza con "no tienes permisos para acceder a esta página".
        if (preg_match('#^[A-Za-z0-9_.-]+\.php(\?|$)#', $slug)) {
            return admin_url($slug);
        }
        if (strpos($slug, '?') !== false) {
            return admin_url('admin.php?' . substr($slug, strpos($slug, '?') + 1));
        }
        return admin_url('admin.php?page=' . $slug);
    }

    /** Pinta la barra lateral + barra móvil. */
    public function render_shell() {
        if (!is_admin() || self::is_panel_page() || self::is_block_editor() || !is_user_logged_in()) {
            return;
        }

        $settings   = PowerCode_Settings::get_settings();
        $brand      = !empty($settings['brand_name']) ? $settings['brand_name'] : get_bloginfo('name');
        $logo       = !empty($settings['custom_logo_url']) ? $settings['custom_logo_url'] : get_site_icon_url(64);
        $tree       = self::build_menu();
        $user       = wp_get_current_user();
        $panel_url  = admin_url('admin.php?page=' . PowerCode_Experience::PAGE_SLUG);
        $comments   = wp_count_comments();
        $pending    = isset($comments->moderated) ? (int) $comments->moderated : 0;
        $first_name = $user->first_name ? $user->first_name : $user->display_name;
        ?>
        <div class="pcx-as-mobilebar">
            <button type="button" class="pcx-as-burger" data-pcx-shell-toggle aria-label="Abrir menú" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <a class="pcx-as-mobilebrand" href="<?php echo esc_url($panel_url); ?>">
                <?php if ($logo) : ?><img src="<?php echo esc_url($logo); ?>" alt="" /><?php endif; ?>
                <strong><?php echo esc_html($brand); ?></strong>
            </a>
            <a class="pcx-as-mobilepanel" href="<?php echo esc_url($panel_url); ?>">Panel</a>
        </div>

        <div class="pcx-as-overlay" data-pcx-shell-close hidden></div>

        <aside class="pcx-as" id="pcx-as" aria-label="Menú de administración">
            <a class="pcx-as-brand" href="<?php echo esc_url($panel_url); ?>">
                <span class="pcx-as-brandmark">
                    <?php if ($logo) : ?>
                        <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($brand); ?>" />
                    <?php else : ?>
                        <span><?php echo esc_html(mb_substr($brand, 0, 1)); ?></span>
                    <?php endif; ?>
                </span>
                <span class="pcx-as-brandcopy">
                    <strong><?php echo esc_html($brand); ?></strong>
                    <small>Panel de control</small>
                </span>
                <button type="button" class="pcx-as-close" data-pcx-shell-close aria-label="Cerrar menú">&times;</button>
            </a>

            <a class="pcx-as-panelcta" href="<?php echo esc_url($panel_url); ?>">
                <?php echo PowerCode_Experience::icon('sparkle', 17); ?>
                <span>Ir a mi panel</span>
            </a>

            <div class="pcx-as-search">
                <?php echo PowerCode_Experience::icon('search', 16); ?>
                <input type="search" placeholder="Buscar en el menú" data-pcx-shell-search aria-label="Buscar en el menú" />
            </div>

            <nav class="pcx-as-nav">
                <ul>
                    <?php foreach ($tree as $node) : ?>
                        <?php
                        $has_children = !empty($node['children']);
                        $is_open = $node['active'] && $has_children;
                        ?>
                        <li class="pcx-as-item <?php echo $node['active'] ? 'is-current' : ''; ?> <?php echo $has_children ? 'has-children' : ''; ?>" data-shell-item data-label="<?php echo esc_attr(mb_strtolower($node['title'])); ?>">
                            <div class="pcx-as-row">
                                <a class="pcx-as-link" href="<?php echo esc_url(self::url_for($node['slug'])); ?>" <?php echo $node['active'] ? 'aria-current="page"' : ''; ?>>
                                    <?php echo self::icon_for($node['slug'], $node['icon']); ?>
                                    <span class="pcx-as-text"><?php echo esc_html($node['title']); ?></span>
                                    <?php if ($node['slug'] === 'edit-comments.php' && $pending > 0) : ?>
                                        <span class="pcx-as-badge"><?php echo (int) $pending; ?></span>
                                    <?php endif; ?>
                                </a>
                                <?php if ($has_children) : ?>
                                    <button type="button" class="pcx-as-expand" data-pcx-submenu aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>" aria-label="Desplegar <?php echo esc_attr($node['title']); ?>">
                                        <?php echo PowerCode_Experience::icon('chevron', 14); ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <?php if ($has_children) : ?>
                                <ul class="pcx-as-sub <?php echo $is_open ? 'is-open' : ''; ?>">
                                    <?php foreach ($node['children'] as $child) : ?>
                                        <li class="<?php echo $child['active'] ? 'is-current' : ''; ?>" data-label="<?php echo esc_attr(mb_strtolower($child['title'])); ?>">
                                            <a href="<?php echo esc_url(self::url_for($child['slug'])); ?>" <?php echo $child['active'] ? 'aria-current="page"' : ''; ?>>
                                                <?php echo esc_html($child['title']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="pcx-as-empty" data-pcx-shell-empty hidden>Sin coincidencias.</p>
            </nav>

            <div class="pcx-as-foot">
                <a class="pcx-as-quiet" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">
                    <?php echo PowerCode_Experience::icon('external', 17); ?><span>Ver mi web</span>
                </a>
                <a class="pcx-as-user" href="<?php echo esc_url(admin_url('profile.php')); ?>">
                    <img src="<?php echo esc_url(get_avatar_url($user->ID, ['size' => 64])); ?>" alt="" />
                    <span>
                        <strong><?php echo esc_html($first_name); ?></strong>
                        <small><?php echo esc_html(translate_user_role(ucfirst((string) reset($user->roles)))); ?></small>
                    </span>
                </a>
                <a class="pcx-as-logout" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">
                    <?php echo PowerCode_Experience::icon('logout', 16); ?><span>Cerrar sesión</span>
                </a>
            </div>
        </aside>
        <?php
    }
}
