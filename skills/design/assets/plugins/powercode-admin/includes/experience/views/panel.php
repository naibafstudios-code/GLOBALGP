<?php
/**
 * Vista del Panel Premium · PIFA
 *
 * @var array  $settings
 * @var string $brand
 * @var string $logo
 * @var string $accent
 * @var WP_User $user
 * @var array  $stats
 * @var array  $timeline
 * @var array  $posts
 * @var array  $streak
 * @var array  $grid
 * @var array  $top_pages
 * @var array  $devices
 * @var array  $recent
 * @var array  $insights
 * @var string $first_name
 * @var int    $views_max
 * @var int    $vis_max
 * @var array  $week_days
 * @var int    $device_total
 */

if (!defined('ABSPATH')) {
    exit;
}

$pifa       = POWERCODE_URL . 'assets/img/pifa/';
$panel_url  = admin_url('admin.php?page=' . PowerCode_Experience::PAGE_SLUG);
$site_url   = home_url('/');
$user_photo = get_avatar_url($user->ID, ['size' => 96]);
$can_manage = current_user_can('manage_options');
$total_actions = 0;
foreach ($grid['weeks'] as $week) {
    foreach ($week as $cell) {
        $total_actions += (int) $cell['count'];
    }
}

$chart_w = 720;
$chart_h = 190;
$chart_points = [];
$count = count($timeline);
$step = $count > 1 ? ($chart_w - 24) / ($count - 1) : 0;
foreach ($timeline as $i => $point) {
    $vx = 12 + ($i * $step);
    $vy = $chart_h - 16 - (((int) $point['visitors'] / max(1, $vis_max)) * ($chart_h - 40));
    $lx = 12 + ($i * $step);
    $ly = $chart_h - 16 - (((int) $point['pageviews'] / max(1, $views_max)) * ($chart_h - 40));
    $chart_points[] = ['x' => round($vx, 1), 'y' => round($vy, 1), 'lx' => round($lx, 1), 'ly' => round($ly, 1)];
}
$line_path = '';
$area_path = '';
foreach ($chart_points as $i => $p) {
    $line_path .= ($i === 0 ? 'M' : 'L') . $p['x'] . ',' . $p['y'] . ' ';
}
if (!empty($chart_points)) {
    $area_path = 'M' . $chart_points[0]['x'] . ',' . $chart_h . ' L' . rtrim(str_replace(['M', 'L'], 'L', trim($line_path)), ' ') . ' L' . end($chart_points)['x'] . ',' . $chart_h . ' Z';
    $area_path = str_replace('LL', 'L', $area_path);
}
$views_path = '';
foreach ($chart_points as $i => $p) {
    $views_path .= ($i === 0 ? 'M' : 'L') . $p['lx'] . ',' . $p['ly'] . ' ';
}
$last_point = !empty($chart_points) ? end($chart_points) : ['x' => 0, 'y' => 0, 'lx' => 0, 'ly' => 0];
$chart_empty = ((int) $stats['views'] === 0);

$delta_badge = function ($delta) {
    $positive = $delta >= 0;
    $cls = $positive ? 'is-up' : 'is-down';
    $icon = PowerCode_Experience::icon($positive ? 'up' : 'down', 13);
    return '<span class="pcx-delta ' . $cls . '">' . $icon . abs($delta) . '%</span>';
};
?>
<div class="pcx-shell">

    <aside class="pcx-side" id="pcx-side">
        <a class="pcx-brand" href="<?php echo esc_url($panel_url); ?>">
            <span class="pcx-brand-mark">
                <?php if ($logo) : ?>
                    <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($brand); ?>" />
                <?php else : ?>
                    <span class="pcx-brand-letter"><?php echo esc_html(mb_substr($brand, 0, 1)); ?></span>
                <?php endif; ?>
            </span>
            <span class="pcx-brand-copy">
                <strong><?php echo esc_html($brand); ?></strong>
                <small>Panel de control</small>
            </span>
        </a>

        <nav class="pcx-nav" aria-label="Navegación del panel">
            <a class="pcx-nav-item is-active" href="#inicio" data-section="inicio" data-tour="nav-inicio">
                <?php echo PowerCode_Experience::icon('home'); ?><span>Inicio</span>
            </a>
            <a class="pcx-nav-item" href="#metricas" data-section="metricas" data-tour="nav-metricas">
                <?php echo PowerCode_Experience::icon('chart'); ?><span>Métricas</span>
            </a>
            <a class="pcx-nav-item" href="#contenido" data-section="contenido" data-tour="nav-contenido">
                <?php echo PowerCode_Experience::icon('file'); ?><span>Contenido</span>
            </a>
            <a class="pcx-nav-item" href="#guia" data-section="guia" data-tour="nav-guia">
                <?php echo PowerCode_Experience::icon('compass'); ?><span>Aprender</span>
            </a>

            <div class="pcx-quick">
                <p class="pcx-nav-title">Accesos rápidos</p>
                <?php
                // Auto-descubrimiento de Custom Post Types accesibles para el rol actual (ej: Flyers, Catálogos, etc.)
                $pcx_extra_links = apply_filters('powercode_panel_quick_links', []);
                $pcx_existing_urls = array_map(function ($it) { return isset($it['url']) ? $it['url'] : ''; }, $pcx_extra_links);
                $pcx_cpts = get_post_types(['_builtin' => false, 'show_ui' => true], 'objects');
                foreach ($pcx_cpts as $pcx_pt) {
                    $cap_check = isset($pcx_pt->cap->edit_posts) ? $pcx_pt->cap->edit_posts : 'edit_posts';
                    if (!current_user_can($cap_check)) {
                        continue;
                    }
                    $pt_url = admin_url('edit.php?post_type=' . $pcx_pt->name);
                    if (!in_array($pt_url, $pcx_existing_urls, true)) {
                        $pcx_extra_links[] = [
                            'label' => $pcx_pt->labels->menu_name ?: $pcx_pt->label,
                            'url'   => $pt_url,
                            'icon'  => 'spark',
                        ];
                    }
                }
                foreach ($pcx_extra_links as $pcx_link) :
                    if (empty($pcx_link['label']) || empty($pcx_link['url'])) continue;
                    $pcx_ico = !empty($pcx_link['icon']) ? $pcx_link['icon'] : 'spark';
                ?>
                    <a class="pcx-nav-item" href="<?php echo esc_url($pcx_link['url']); ?>">
                        <?php echo PowerCode_Experience::icon($pcx_ico); ?><span><?php echo esc_html($pcx_link['label']); ?></span>
                    </a>
                <?php endforeach; ?>
                <a class="pcx-nav-item" href="<?php echo esc_url(admin_url('post-new.php')); ?>">
                    <?php echo PowerCode_Experience::icon('plus'); ?><span>Nuevo artículo</span>
                </a>
                <a class="pcx-nav-item" href="<?php echo esc_url(admin_url('edit.php')); ?>">
                    <?php echo PowerCode_Experience::icon('book'); ?><span>Artículos</span>
                </a>
                <a class="pcx-nav-item" href="<?php echo esc_url(admin_url('edit.php?post_type=page')); ?>">
                    <?php echo PowerCode_Experience::icon('image'); ?><span>Páginas</span>
                </a>
                <a class="pcx-nav-item" href="<?php echo esc_url(admin_url('upload.php')); ?>">
                    <?php echo PowerCode_Experience::icon('file'); ?><span>Biblioteca</span>
                </a>
            </div>
        </nav>

        <div class="pcx-side-foot">
            <a class="pcx-nav-item" href="<?php echo esc_url($site_url); ?>" target="_blank" rel="noopener">
                <?php echo PowerCode_Experience::icon('external'); ?><span>Ver mi web</span>
            </a>
            <?php if ($can_manage) : ?>
                <a class="pcx-nav-item" href="<?php echo esc_url(admin_url('admin.php?page=powercode-settings')); ?>">
                    <?php echo PowerCode_Experience::icon('settings'); ?><span>Ajustes</span>
                </a>
            <?php endif; ?>
            <a class="pcx-nav-item pcx-logout" href="<?php echo esc_url(wp_logout_url($site_url)); ?>">
                <?php echo PowerCode_Experience::icon('logout'); ?><span>Cerrar sesión</span>
            </a>

            <a class="pcx-user" href="<?php echo esc_url(admin_url('profile.php')); ?>">
                <img src="<?php echo esc_url($user_photo); ?>" alt="<?php echo esc_attr($user->display_name); ?>" />
                <span>
                    <strong><?php echo esc_html($user->display_name); ?></strong>
                    <small><?php echo esc_html(translate_user_role(ucfirst((string) reset($user->roles)))); ?></small>
                </span>
            </a>
        </div>
    </aside>

    <main class="pcx-main">
        <header class="pcx-top">
            <div class="pcx-top-left">
                <span class="pcx-dot"></span>
                <span class="pcx-crumb"><?php echo esc_html(PowerCode_Experience::fecha_es(current_time('timestamp'))); ?></span>
            </div>
            <div class="pcx-top-right">
                <button type="button" class="pcx-search" data-pcx-search>
                    <?php echo PowerCode_Experience::icon('search', 18); ?>
                    <span>Buscar en el panel</span>
                    <kbd>Ctrl K</kbd>
                </button>
                <span class="pcx-streak-chip" title="Días seguidos entrando al panel">
                    <?php echo PowerCode_Experience::icon('flame', 16); ?>
                    <strong><?php echo (int) $streak['current']; ?></strong> día<?php echo $streak['current'] === 1 ? '' : 's'; ?>
                </span>
                <a class="pcx-avatar" href="<?php echo esc_url(admin_url('profile.php')); ?>">
                    <img src="<?php echo esc_url($user_photo); ?>" alt="" />
                </a>
            </div>
        </header>

        <section class="pcx-section" id="inicio">
            <div class="pcx-hero">
                <div class="pcx-hero-copy">
                    <p class="pcx-eyebrow"><span></span> 10 años · 2016 — 2026</p>
                    <h1>Bienvenido al panel de control de <?php echo esc_html($brand); ?></h1>
                    <p class="pcx-hero-sub">Este es tu negocio digital: tu marca, tus contenidos y tus resultados en un solo lugar. <?php echo esc_html($first_name); ?>, hoy tienes todo bajo control.</p>
                    <div class="pcx-hero-actions">
                        <a class="pcx-btn pcx-btn-accent" href="<?php echo esc_url(admin_url('post-new.php')); ?>">
                            <?php echo PowerCode_Experience::icon('plus', 18); ?> Escribir un artículo
                        </a>
                        <?php foreach (apply_filters('powercode_panel_hero_actions', []) as $pcx_ha) :
                            if (empty($pcx_ha['label']) || empty($pcx_ha['url'])) continue;
                            $ha_cls = !empty($pcx_ha['class']) ? $pcx_ha['class'] : 'pcx-btn pcx-btn-soft';
                            $ha_ico = !empty($pcx_ha['icon']) ? $pcx_ha['icon'] : 'spark';
                        ?>
                            <a class="<?php echo esc_attr($ha_cls); ?>" href="<?php echo esc_url($pcx_ha['url']); ?>">
                                <?php echo PowerCode_Experience::icon($ha_ico, 18); ?> <?php echo esc_html($pcx_ha['label']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="pcx-hero-pifa">
                    <div class="pcx-pifa-halo"></div>
                    <img class="pcx-hero-pifa-img" data-pcx-pifa-hero src="<?php echo esc_url($pifa . 'pifa-happy.png'); ?>" alt="PIFA, tu guía" />
                    <div class="pcx-bubble" data-pcx-hero-bubble>
                        <strong>¡Hola, <?php echo esc_html($first_name); ?>!</strong>
                        <p data-pcx-hero-text>Soy PIFA y te acompaño por tu panel. Empecemos por lo importante: así va tu web este mes.</p>
                    </div>
                </div>
            </div>

            <div class="pcx-kpis">
                <article class="pcx-kpi is-dark">
                    <header>
                        <span>Visitantes</span>
                        <span class="pcx-kpi-ico"><?php echo PowerCode_Experience::icon('users', 18); ?></span>
                    </header>
                    <div class="pcx-kpi-value" data-count="<?php echo (int) $stats['visitors']; ?>"><?php echo number_format_i18n($stats['visitors']); ?></div>
                    <footer>
                        <?php echo $delta_badge((int) $stats['visitors_delta']); ?>
                        <span>vs. mes anterior</span>
                    </footer>
                </article>

                <article class="pcx-kpi">
                    <header>
                        <span>Páginas vistas</span>
                        <span class="pcx-kpi-ico is-sky"><?php echo PowerCode_Experience::icon('eye', 18); ?></span>
                    </header>
                    <div class="pcx-kpi-value" data-count="<?php echo (int) $stats['views']; ?>"><?php echo number_format_i18n($stats['views']); ?></div>
                    <footer>
                        <?php echo $delta_badge((int) $stats['views_delta']); ?>
                        <span>últimos 30 días</span>
                    </footer>
                </article>

                <article class="pcx-kpi">
                    <header>
                        <span>Artículos</span>
                        <span class="pcx-kpi-ico is-green"><?php echo PowerCode_Experience::icon('book', 18); ?></span>
                    </header>
                    <div class="pcx-kpi-value" data-count="<?php echo (int) $posts['published']; ?>"><?php echo number_format_i18n($posts['published']); ?></div>
                    <footer>
                        <span class="pcx-delta is-up">+<?php echo (int) $posts['last_30']; ?> este mes</span>
                        <span><?php echo (int) $posts['drafts']; ?> borrador<?php echo $posts['drafts'] === 1 ? '' : 'es'; ?></span>
                    </footer>
                </article>

                <article class="pcx-kpi">
                    <header>
                        <span>Racha</span>
                        <span class="pcx-kpi-ico is-gold"><?php echo PowerCode_Experience::icon('flame', 18); ?></span>
                    </header>
                    <div class="pcx-kpi-value"><span data-pcx-flame>🔥</span><span data-count="<?php echo (int) $streak['current']; ?>"><?php echo (int) $streak['current']; ?></span></div>
                    <footer>
                        <span class="pcx-delta is-neutral">Mejor: <?php echo (int) $streak['best']; ?></span>
                        <span>día<?php echo (int) $streak['current'] === 1 ? '' : 's'; ?> activo<?php echo (int) $streak['current'] === 1 ? '' : 's'; ?></span>
                    </footer>
                </article>
            </div>

            <div class="pcx-grid-2">
                <article class="pcx-card pcx-chart-card">
                    <header class="pcx-card-head">
                        <div>
                            <h2>Así se mueve tu web</h2>
                            <p>Últimos 14 días · datos reales, sin bots</p>
                        </div>
                        <div class="pcx-legend">
                            <span><i class="is-visitors"></i> Visitantes</span>
                            <span><i class="is-views"></i> Vistas</span>
                        </div>
                    </header>

                    <?php if ($chart_empty) : ?>
                        <div class="pcx-chart-empty">
                            <img src="<?php echo esc_url($pifa . 'pifa-curious.png'); ?>" alt="" />
                            <div>
                                <strong>Aún estamos reuniendo datos</strong>
                                <p>Comparte tu web y en 24 horas verás aquí tu primera curva de visitantes. Mientras tanto, deja listo tu próximo artículo.</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="pcx-chart">
                        <svg viewBox="0 0 <?php echo $chart_w; ?> <?php echo $chart_h; ?>" preserveAspectRatio="none" role="img" aria-label="Visitas de los últimos 14 días">
                            <defs>
                                <linearGradient id="pcxArea" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="var(--pcx-sky)" stop-opacity="0.30"></stop>
                                    <stop offset="100%" stop-color="var(--pcx-sky)" stop-opacity="0"></stop>
                                </linearGradient>
                            </defs>
                            <g class="pcx-chart-grid">
                                <line x1="0" y1="30" x2="<?php echo $chart_w; ?>" y2="30"></line>
                                <line x1="0" y1="80" x2="<?php echo $chart_w; ?>" y2="80"></line>
                                <line x1="0" y1="130" x2="<?php echo $chart_w; ?>" y2="130"></line>
                                <line x1="0" y1="174" x2="<?php echo $chart_w; ?>" y2="174"></line>
                            </g>
                            <?php if ($area_path) : ?>
                                <path class="pcx-area" d="<?php echo esc_attr($area_path); ?>" fill="url(#pcxArea)"></path>
                                <path class="pcx-line" d="<?php echo esc_attr(trim($line_path)); ?>"></path>
                                <path class="pcx-line-views" d="<?php echo esc_attr(trim($views_path)); ?>"></path>
                                <circle class="pcx-dot" cx="<?php echo esc_attr($last_point['x']); ?>" cy="<?php echo esc_attr($last_point['y']); ?>" r="5"></circle>
                            <?php endif; ?>
                        </svg>
                        <div class="pcx-axis">
                            <?php foreach ($timeline as $i => $point) : ?>
                                <?php if ($i % 2 === 0) : ?>
                                    <span><?php echo esc_html($point['label']); ?></span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="pcx-card pcx-streak-card">
                    <header class="pcx-card-head">
                        <div>
                            <h2>Tu racha</h2>
                            <p>Entrar y publicar suma</p>
                        </div>
                        <span class="pcx-flame-badge" data-pcx-flame-badge>
                            <?php echo PowerCode_Experience::icon('flame', 22); ?>
                            <b><?php echo (int) $streak['current']; ?></b>
                        </span>
                    </header>

                    <div class="pcx-week">
                        <?php foreach ($week_days as $day) : ?>
                            <span class="pcx-week-day <?php echo $day['done'] ? 'is-done' : ''; ?> <?php echo $day['today'] ? 'is-today' : ''; ?>" title="<?php echo esc_attr($day['date']); ?>">
                                <?php echo esc_html($day['label']); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>

                    <div class="pcx-activity" aria-label="Actividad de las últimas 26 semanas">
                        <?php foreach ($grid['weeks'] as $week) : ?>
                            <div class="pcx-activity-col">
                                <?php foreach ($week as $cell) : ?>
                                    <?php
                                    $level = 0;
                                    if ((int) $cell['count'] > 0) {
                                        $ratio = (int) $cell['count'] / max(1, (int) $grid['max']);
                                        $level = $ratio >= 0.75 ? 4 : ($ratio >= 0.45 ? 3 : ($ratio >= 0.2 ? 2 : 1));
                                    }
                                    ?>
                                    <span class="pcx-cell lvl-<?php echo $level; ?> <?php echo $cell['is_today'] ? 'is-today' : ''; ?> <?php echo $cell['future'] ? 'is-future' : ''; ?>"
                                        title="<?php echo esc_attr($cell['label'] . ' · ' . (int) $cell['count'] . ' acción' . ((int) $cell['count'] === 1 ? '' : 'es')); ?>"></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <footer class="pcx-streak-foot">
                        <span><strong><?php echo (int) $grid['active_days']; ?></strong> día<?php echo (int) $grid['active_days'] === 1 ? '' : 's'; ?> activo<?php echo (int) $grid['active_days'] === 1 ? '' : 's'; ?></span>
                        <span class="pcx-scale">Menos
                            <i class="lvl-0"></i><i class="lvl-1"></i><i class="lvl-2"></i><i class="lvl-3"></i><i class="lvl-4"></i>
                            Más</span>
                    </footer>
                </article>
            </div>

            <div class="pcx-grid-3">
                <article class="pcx-card pcx-insight">
                    <header class="pcx-card-head">
                        <div>
                            <h2>Lo que PIFA ve</h2>
                            <p>Lecturas rápidas de tus datos</p>
                        </div>
                        <img src="<?php echo esc_url($pifa . 'pifa-cool.png'); ?>" alt="" class="pcx-mini-pifa" />
                    </header>
                    <ul class="pcx-insight-list">
                        <?php foreach (array_slice($insights, 0, 3) as $insight) : ?>
                            <li data-emote="<?php echo esc_attr($insight['emote']); ?>">
                                <span class="pcx-insight-dot"></span>
                                <p><?php echo esc_html($insight['text']); ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </article>

                <article class="pcx-card">
                    <header class="pcx-card-head">
                        <div>
                            <h2>Tu siguiente paso</h2>
                            <p>Hecho en menos de 10 minutos</p>
                        </div>
                    </header>
                    <?php foreach (apply_filters('powercode_panel_next_steps', []) as $pcx_ns) :
                        if (empty($pcx_ns['title']) || empty($pcx_ns['url'])) continue;
                        $ns_ico   = !empty($pcx_ns['icon']) ? $pcx_ns['icon'] : 'spark';
                        $ns_color = !empty($pcx_ns['color']) ? $pcx_ns['color'] : 'is-gold';
                    ?>
                        <a class="pcx-next" href="<?php echo esc_url($pcx_ns['url']); ?>">
                            <span class="pcx-next-ico <?php echo esc_attr($ns_color); ?>"><?php echo PowerCode_Experience::icon($ns_ico, 22); ?></span>
                            <span>
                                <strong><?php echo esc_html($pcx_ns['title']); ?></strong>
                                <?php if (!empty($pcx_ns['desc'])) : ?><small><?php echo esc_html($pcx_ns['desc']); ?></small><?php endif; ?>
                            </span>
                            <?php echo PowerCode_Experience::icon('chevron', 18); ?>
                        </a>
                    <?php endforeach; ?>
                    <a class="pcx-next" href="<?php echo esc_url($panel_url . '#guia'); ?>">
                        <span class="pcx-next-ico is-green"><?php echo PowerCode_Experience::icon('compass', 22); ?></span>
                        <span>
                            <strong>Aprende el panel en 2 minutos</strong>
                            <small>Tour guiado con ejemplos reales.</small>
                        </span>
                        <?php echo PowerCode_Experience::icon('chevron', 18); ?>
                    </a>
                    <a class="pcx-next" href="<?php echo esc_url($site_url); ?>" target="_blank" rel="noopener">
                        <span class="pcx-next-ico is-sky"><?php echo PowerCode_Experience::icon('external', 22); ?></span>
                        <span>
                            <strong>Revisa tu web publicada</strong>
                            <small>Mira lo que ve tu cliente.</small>
                        </span>
                        <?php echo PowerCode_Experience::icon('chevron', 18); ?>
                    </a>
                </article>

                <article class="pcx-card pcx-mini-stats">
                    <header class="pcx-card-head">
                        <div>
                            <h2>En una mirada</h2>
                            <p>Resumen del mes</p>
                        </div>
                    </header>
                    <div class="pcx-mini-row">
                        <span><?php echo PowerCode_Experience::icon('eye', 16); ?> Páginas por visita</span>
                        <strong><?php echo esc_html($stats['visitors'] > 0 ? round($stats['views'] / $stats['visitors'], 1) : '0'); ?></strong>
                    </div>
                    <div class="pcx-mini-row">
                        <span><?php echo PowerCode_Experience::icon('file', 16); ?> Borradores pendientes</span>
                        <strong><?php echo (int) $posts['drafts']; ?></strong>
                    </div>
                    <div class="pcx-mini-row">
                        <span><?php echo PowerCode_Experience::icon('medal', 16); ?> Mejor racha</span>
                        <strong><?php echo (int) $streak['best']; ?> día<?php echo (int) $streak['best'] === 1 ? '' : 's'; ?></strong>
                    </div>
                    <div class="pcx-mini-row">
                        <span><?php echo PowerCode_Experience::icon('clock', 16); ?> Acciones registradas</span>
                        <strong><?php echo number_format_i18n($total_actions); ?></strong>
                    </div>
                </article>
            </div>
        </section>

        <section class="pcx-section" id="metricas">
            <header class="pcx-section-head">
                <div>
                    <p class="pcx-eyebrow"><span></span> Analítica</p>
                    <h2>Métricas que sí importan</h2>
                    <p class="pcx-section-sub">Datos verificados de los últimos 30 días. Tu rol de editor tiene acceso completo, sin pedir permisos.</p>
                </div>
                <a class="pcx-btn pcx-btn-soft" href="<?php echo esc_url(admin_url('admin.php?page=powercode-analytics')); ?>">
                    Ver analítica completa <?php echo PowerCode_Experience::icon('chevron', 16); ?>
                </a>
            </header>

            <div class="pcx-metric-grid">
                <div class="pcx-metric"><span>Visitantes únicos</span><strong><?php echo number_format_i18n($stats['visitors']); ?></strong><small>30 días</small></div>
                <div class="pcx-metric"><span>Vistas totales</span><strong><?php echo number_format_i18n($stats['views']); ?></strong><small><?php echo number_format_i18n($stats['prev_views']); ?> el mes anterior</small></div>
                <div class="pcx-metric"><span>Artículos publicados</span><strong><?php echo number_format_i18n($posts['published']); ?></strong><small><?php echo (int) $posts['last_30']; ?> este mes</small></div>
                <div class="pcx-metric"><span>Racha actual</span><strong><?php echo (int) $streak['current']; ?> día<?php echo (int) $streak['current'] === 1 ? '' : 's'; ?></strong><small>Mejor: <?php echo (int) $streak['best']; ?></small></div>
            </div>

            <div class="pcx-grid-2">
                <article class="pcx-card">
                    <header class="pcx-card-head">
                        <div>
                            <h2>Contenido más leído</h2>
                            <p>Últimos 30 días</p>
                        </div>
                    </header>
                    <?php if (empty($top_pages)) : ?>
                        <p class="pcx-empty-note">Todavía no hay páginas suficientes con visitas registradas.</p>
                    <?php else : ?>
                        <table class="pcx-table">
                            <thead><tr><th>Página</th><th class="num">Vistas</th><th>Participación</th></tr></thead>
                            <tbody>
                            <?php
                            $max_page_views = 1;
                            foreach ($top_pages as $page) {
                                $max_page_views = max($max_page_views, (int) $page['views']);
                            }
                            foreach ($top_pages as $page) :
                                ?>
                                <tr>
                                    <td class="pcx-strong"><?php echo esc_html($page['page_title'] ?: 'Inicio'); ?></td>
                                    <td class="num"><?php echo number_format_i18n((int) $page['views']); ?></td>
                                    <td>
                                        <span class="pcx-bar"><i style="width:<?php echo (int) round(((int) $page['views'] / $max_page_views) * 100); ?>%"></i></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </article>

                <article class="pcx-card">
                    <header class="pcx-card-head">
                        <div>
                            <h2>¿Desde dónde te leen?</h2>
                            <p>Dispositivos · 30 días</p>
                        </div>
                    </header>
                    <?php if (empty($devices) || $device_total === 0) : ?>
                        <p class="pcx-empty-note">Aún sin datos de dispositivos. Se llenará con las primeras visitas.</p>
                    <?php else : ?>
                        <ul class="pcx-devices">
                            <?php foreach ($devices as $device_name => $device) : ?>
                                <?php
                                $pct = isset($device['percentage']) ? (int) round((float) $device['percentage']) : 0;
                                $device_label = is_string($device_name) ? $device_name : 'desktop';
                                ?>
                                <li>
                                    <div><span><?php echo esc_html(ucfirst($device_label)); ?></span><strong><?php echo $pct; ?>%</strong></div>
                                    <span class="pcx-bar is-tall"><i style="width:<?php echo $pct; ?>%"></i></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="pcx-note">
                        <?php echo PowerCode_Experience::icon('check', 16); ?>
                        <p>Estas métricas son propias de tu web, sin cookies de terceros ni datos inflados.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="pcx-section" id="contenido">
            <header class="pcx-section-head">
                <div>
                    <p class="pcx-eyebrow"><span></span> Repositorio de artículos</p>
                    <h2>Tu contenido, en orden</h2>
                    <p class="pcx-section-sub">Los últimos movimientos de tu blog. Toca cualquiera para editarlo.</p>
                </div>
                <a class="pcx-btn pcx-btn-primary" href="<?php echo esc_url(admin_url('post-new.php')); ?>">
                    <?php echo PowerCode_Experience::icon('plus', 16); ?> Nuevo artículo
                </a>
            </header>

            <div class="pcx-content-grid">
                <article class="pcx-card">
                    <header class="pcx-card-head">
                        <div><h2>Últimos artículos</h2><p>Publicados y borradores</p></div>
                    </header>
                    <?php if (empty($recent)) : ?>
                        <div class="pcx-empty-card">
                            <img src="<?php echo esc_url($pifa . 'pifa-work.png'); ?>" alt="" />
                            <div>
                                <strong>Tu primer artículo te está esperando</strong>
                                <p>Publica uno y empieza a llenar esta lista. PIFA te muestra cómo, paso a paso.</p>
                                <a class="pcx-btn pcx-btn-primary" href="<?php echo esc_url(admin_url('post-new.php')); ?>">Empezar ahora</a>
                            </div>
                        </div>
                    <?php else : ?>
                        <ul class="pcx-post-list">
                            <?php foreach ($recent as $post) : ?>
                                <?php
                                $status = $post->post_status;
                                $label = $status === 'publish' ? 'Publicado' : ($status === 'draft' ? 'Borrador' : 'En revisión');
                                ?>
                                <li>
                                    <a href="<?php echo esc_url(get_edit_post_link($post->ID)); ?>">
                                        <span class="pcx-post-main">
                                            <strong><?php echo esc_html($post->post_title ?: '(Sin título)'); ?></strong>
                                            <small><?php echo esc_html(PowerCode_Experience::fecha_es(strtotime($post->post_date), true)); ?> · <?php echo esc_html(get_the_category($post->ID) ? get_the_category($post->ID)[0]->name : 'Sin categoría'); ?></small>
                                        </span>
                                        <span class="pcx-status is-<?php echo esc_attr($status); ?>"><?php echo esc_html($label); ?></span>
                                        <?php echo PowerCode_Experience::icon('chevron', 16); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </article>

                <article class="pcx-card pcx-howto">
                    <header class="pcx-card-head">
                        <div>
                            <h2>Publicar es fácil</h2>
                            <p>Toca cada paso para ver qué hacer</p>
                        </div>
                        <img src="<?php echo esc_url($pifa . 'pifa-wink.png'); ?>" alt="" class="pcx-mini-pifa" />
                    </header>
                    <div class="pcx-steps" data-pcx-steps>
                        <div class="pcx-step-tabs" role="tablist">
                            <button type="button" class="is-active" data-step="1">1</button>
                            <button type="button" data-step="2">2</button>
                            <button type="button" data-step="3">3</button>
                            <button type="button" data-step="4">4</button>
                        </div>
                        <div class="pcx-step-panel is-active" data-panel="1">
                            <strong>Elige el tema</strong>
                            <p>Abre “Nuevo artículo”, escribe el título y elige una categoría. Piensa en la pregunta que tu cliente busca en Google.</p>
                        </div>
                        <div class="pcx-step-panel" data-panel="2">
                            <strong>Escribe y organiza</strong>
                            <p>Usa títulos, listas y una conclusión clara. No necesitas saber diseño: tu plantilla ya está lista.</p>
                        </div>
                        <div class="pcx-step-panel" data-panel="3">
                            <strong>Revisa la vista previa</strong>
                            <p>Antes de publicar, usa “Vista previa”. Así ves exactamente lo que verá tu visitante.</p>
                        </div>
                        <div class="pcx-step-panel" data-panel="4">
                            <strong>Publica y comparte</strong>
                            <p>Pulsa “Publicar” y comparte el enlace por WhatsApp. Cada artículo suma a tu racha y a tus métricas.</p>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="pcx-section" id="guia">
            <header class="pcx-section-head">
                <div>
                    <p class="pcx-eyebrow"><span></span> Aprender sin miedo</p>
                    <h2>PIFA te enseña el panel</h2>
                    <p class="pcx-section-sub">No necesitas manuales. Un tour corto y ejemplos para practicar sin romper nada.</p>
                </div>
                <button type="button" class="pcx-btn pcx-btn-accent" data-pcx-tour>
                    <?php echo PowerCode_Experience::icon('sparkle', 16); ?> Hacer el tour
                </button>
            </header>

            <div class="pcx-guide-grid">
                <article class="pcx-guide-card">
                    <span class="pcx-guide-ico is-navy"><?php echo PowerCode_Experience::icon('chart', 22); ?></span>
                    <h3>Entiende tus números</h3>
                    <p>Visitantes son personas; vistas son páginas abiertas. Si suben juntas, tu contenido está funcionando.</p>
                    <a href="#metricas" data-pcx-jump="metricas">Ver mis métricas <?php echo PowerCode_Experience::icon('chevron', 15); ?></a>
                </article>
                <article class="pcx-guide-card">
                    <span class="pcx-guide-ico is-green"><?php echo PowerCode_Experience::icon('file', 22); ?></span>
                    <h3>Publica sin enredos</h3>
                    <p>Título claro, una idea por párrafo y un botón de contacto al final. Eso es todo.</p>
                    <a href="<?php echo esc_url(admin_url('post-new.php')); ?>">Escribir ahora <?php echo PowerCode_Experience::icon('chevron', 15); ?></a>
                </article>
                <article class="pcx-guide-card">
                    <span class="pcx-guide-ico is-gold"><?php echo PowerCode_Experience::icon('flame', 22); ?></span>
                    <h3>Cuida tu racha</h3>
                    <p>Un minuto al día mantiene tu panel vivo. La cuadrícula te muestra tu constancia como en GitHub.</p>
                    <a href="#inicio" data-pcx-jump="inicio">Ver mi racha <?php echo PowerCode_Experience::icon('chevron', 15); ?></a>
                </article>
            </div>

            <div class="pcx-card pcx-faq">
                <header class="pcx-card-head">
                    <div><h2>Preguntas que nos hacen siempre</h2><p>Respuestas cortas, sin tecnicismos</p></div>
                    <img src="<?php echo esc_url($pifa . 'pifa-curious.png'); ?>" alt="" class="pcx-mini-pifa" />
                </header>
                <details>
                    <summary>¿Puedo dañar la web si toco algo?</summary>
                    <p>No. Tu rol de editor no permite cambiar el diseño ni los plugins. Puedes crear, editar y publicar contenido con tranquilidad.</p>
                </details>
                <details>
                    <summary>¿Por qué mis visitas aparecen en cero?</summary>
                    <p>Porque la medición es real y empieza contigo: necesita visitas de personas. Comparte tu web y en 24 horas verás movimiento.</p>
                </details>
                <details>
                    <summary>¿Cada cuánto debo publicar?</summary>
                    <p>Un artículo cada 15 días es un gran comienzo. La constancia vale más que la cantidad.</p>
                </details>
                <details>
                    <summary>¿Dónde veo todo el detalle técnico?</summary>
                    <p>En Métricas → “Ver analítica completa”. Ahí tienes páginas, dispositivos y referencias.</p>
                </details>
            </div>
        </section>

        <footer class="pcx-foot">
            <span><?php echo esc_html($brand); ?> · Panel de control</span>
            <span>Hecho con cariño para que tu negocio crezca · <?php echo esc_html(date_i18n('Y')); ?></span>
        </footer>
    </main>
</div>

<div class="pcx-pifa-dock" data-pcx-dock>
    <div class="pcx-pifa-bubble" data-pcx-bubble hidden>
        <button type="button" class="pcx-pifa-close" data-pcx-close aria-label="Cerrar mensaje">×</button>
        <p data-pcx-bubble-text></p>
    </div>
    <button type="button" class="pcx-pifa-btn" data-pcx-pifa aria-label="Hablar con PIFA">
        <img src="<?php echo esc_url($pifa . 'pifa-happy.png'); ?>" alt="PIFA" data-pcx-pifa-img />
        <span class="pcx-pifa-ping"></span>
    </button>
</div>

<div class="pcx-tour" data-pcx-tour-overlay hidden>
    <div class="pcx-tour-card">
        <img src="<?php echo esc_url($pifa . 'pifa-magic.png'); ?>" alt="" data-pcx-tour-img />
        <div class="pcx-tour-copy">
            <p class="pcx-tour-step">Paso <span data-pcx-tour-index>1</span> de <span data-pcx-tour-total>4</span></p>
            <h3 data-pcx-tour-title>Tu panel</h3>
            <p data-pcx-tour-text></p>
        </div>
        <div class="pcx-tour-actions">
            <button type="button" class="pcx-btn pcx-btn-ghost" data-pcx-tour-skip>Salir</button>
            <button type="button" class="pcx-btn pcx-btn-primary" data-pcx-tour-next>Siguiente</button>
        </div>
    </div>
</div>

<div class="pcx-loader" data-pcx-loader aria-hidden="true">
    <div class="pcx-loader-inner">
        <img src="<?php echo esc_url($pifa . 'pifa-work.png'); ?>" alt="" />
        <p class="pcx-loader-brand"><?php echo esc_html($brand); ?></p>
        <p class="pcx-loader-text" data-pcx-loader-text>CARGANDO PANEL DE CONTROL</p>
        <span class="pcx-loader-bar"><i></i></span>
    </div>
</div>
