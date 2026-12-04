<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$img_uri = MAKI_THEME_URI . '/assets/img';
$home    = home_url( '/' );
$is_home = is_front_page();
$p       = $is_home ? '' : $home;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="theme-color" content="#041E30" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Topbar -->
<div class="topbar">
	<div class="container topbar-inner">
		<div class="topbar-group">
			<span>Atención 100% Online · Madrid, Cundinamarca y toda Colombia</span>
			<span class="topbar-sep" aria-hidden="true">|</span>
			<span>Lun – Sáb: 8:30 a.m. – 7:00 p.m.</span>
		</div>
		<div class="topbar-group">
			<a class="topbar-link" href="tel:+573114941373">
				<?php echo sc_fa_svg( 'fa-solid fa-phone', 'width:13px;height:13px;' ); ?>
				+57 311 494 1373
			</a>
			<button type="button" class="brand-copy-btn" data-copy="+57 311 494 1373" aria-label="Copiar teléfono de MAKITRAVEL">Copiar</button>
			<span class="topbar-sep" aria-hidden="true">|</span>
			<a class="topbar-link" href="mailto:makitravelc@gmail.com">makitravelc@gmail.com</a>
		</div>
	</div>
</div>

<!-- Header (76px, Admin Bar Safe) -->
<header class="site-header" id="site-header">
	<div class="container header-inner">
		<a href="<?php echo esc_url( $home ); ?>" aria-label="MAKITRAVEL Inicio" class="brand-link">
			<img src="<?php echo esc_url( $img_uri . '/logo-makitravel-light-1x.webp?v=hq2' ); ?>" srcset="<?php echo esc_url( $img_uri . '/logo-makitravel-light-1x.webp?v=hq2' ); ?> 1x, <?php echo esc_url( $img_uri . '/logo-makitravel-light.webp?v=hq2' ); ?> 2x" alt="MAKITRAVEL — Seguridad y Confianza al Viajar" class="brand-logo" width="213" height="48" decoding="async" />
		</a>

		<nav aria-label="Navegación principal" class="desktop-nav">
			<ul class="nav-links" id="nav-links">
				<li><a href="<?php echo esc_url( $p . '#destinos' ); ?>">Destinos</a></li>
				<li><a href="<?php echo esc_url( $p . '#ofertas' ); ?>">Ofertas</a></li>
				<li><a href="<?php echo esc_url( $p . '#tips' ); ?>">Tips</a></li>
				<li><a href="<?php echo esc_url( $p . '#historia' ); ?>">Nosotros</a></li>
				<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
				<li><a href="<?php echo esc_url( $p . '#cotizar' ); ?>">Cotizar</a></li>
			</ul>
		</nav>

		<div class="header-actions">
			<a class="btn btn-cyan btn-sm" href="<?php echo esc_url( $p . '#cotizar' ); ?>">
				Consulta Gratuita
				<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:13px;height:13px;', 'btn-arrow' ); ?>
			</a>
			<button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-drawer">
				<?php echo sc_fa_svg( 'fa-solid fa-bars', 'width:20px;height:20px;' ); ?>
			</button>
		</div>
	</div>
</header>

<!-- Accessible Mobile Drawer (inert when closed for Accessibility 100) -->
<aside class="mobile-drawer" id="mobile-drawer" aria-hidden="true" inert>
	<div class="mobile-drawer-head">
		<img src="<?php echo esc_url( $img_uri . '/logo-makitravel-light-1x.webp?v=hq2' ); ?>" srcset="<?php echo esc_url( $img_uri . '/logo-makitravel-light-1x.webp?v=hq2' ); ?> 1x, <?php echo esc_url( $img_uri . '/logo-makitravel-light.webp?v=hq2' ); ?> 2x" alt="MAKITRAVEL — Seguridad y Confianza al Viajar" class="brand-logo" width="213" height="48" decoding="async" />
		<button type="button" class="mobile-close" id="mobile-close" aria-label="Cerrar menú">
			<?php echo sc_fa_svg( 'fa-solid fa-xmark', 'width:22px;height:22px;' ); ?>
		</button>
	</div>
	<nav aria-label="Menú móvil">
		<ul class="mobile-nav-list">
			<li><a href="<?php echo esc_url( $p . '#destinos' ); ?>">Destinos</a></li>
			<li><a href="<?php echo esc_url( $p . '#ofertas' ); ?>">Ofertas y Flyers</a></li>
			<li><a href="<?php echo esc_url( $p . '#tips' ); ?>">Tips de Viaje</a></li>
			<li><a href="<?php echo esc_url( $p . '#historia' ); ?>">Nuestra Historia</a></li>
			<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog de Viajes</a></li>
			<li><a href="<?php echo esc_url( $p . '#opiniones' ); ?>">Opiniones</a></li>
			<li><a href="<?php echo esc_url( $p . '#cotizar' ); ?>">Cotizar Gratis</a></li>
		</ul>
	</nav>
	<div class="mobile-drawer-cta">
		<a class="btn btn-wa" href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero mi Consulta Gratuita.' ); ?>" target="_blank" rel="noopener noreferrer" data-track-wa="drawer">
			<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:18px;height:18px;' ); ?>
			Escribir por WhatsApp
		</a>
	</div>
</aside>
<div class="drawer-backdrop" id="drawer-backdrop" aria-hidden="true"></div>
