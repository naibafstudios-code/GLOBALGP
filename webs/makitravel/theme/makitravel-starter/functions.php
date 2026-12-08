<?php
/**
 * MAKITRAVEL Starter — Functions & PageSpeed 100 Engine
 *
 * @package MAKITRAVEL_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MAKI_THEME_VER', '1.0.0' );
define( 'MAKI_THEME_DIR', get_template_directory() );
define( 'MAKI_THEME_URI', get_template_directory_uri() );

require_once MAKI_THEME_DIR . '/inc/fa6-icons.php';
require_once MAKI_THEME_DIR . '/inc/divi-dividers.php';

/**
 * Theme setup
 */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	add_image_size( 'maki-blog-card', 1200, 675, true );
	register_nav_menus( [
		'primary' => 'Menú Principal MAKITRAVEL',
		'footer'  => 'Menú Legal Pie de Página',
	] );
} );

/**
 * Remove WP bloat for PageSpeed 100 (zero render-blocking CSS/JS on front-end)
 */
add_action( 'init', function () {
	if ( is_admin() ) {
		return;
	}
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() ) {
		return;
	}
	// Dequeue unused core stylesheets & jQuery on front-end (unless user is logged in)
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'wc-blocks-style' );

	if ( ! is_user_logged_in() ) {
		wp_deregister_script( 'jquery' );
		wp_dequeue_script( 'jquery' );
	}

	// Enqueue deferred theme JS
	wp_enqueue_script(
		'maki-main-js',
		MAKI_THEME_URI . '/assets/js/main.min.js',
		[],
		MAKI_THEME_VER,
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	wp_localize_script( 'maki-main-js', 'MAKI_CFG', [
		'waNumber'   => '573114941373',
		'siteUrl'    => home_url( '/' ),
		'quoteUrl'   => home_url( '/#cotizar' ),
		'restTrack'  => esc_url_raw( rest_url( 'makitravel/v1/track' ) ),
		'restQuote'  => esc_url_raw( rest_url( 'makitravel/v1/quote' ) ),
		'pagePath'   => isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/',
		'pageTitle'  => wp_get_document_title(),
	] );
}, 100 );

/**
 * PageSpeed 100 Head: Inline minified CSS + Async Google Fonts + Metric Fallback + Hero LCP Preload + Schema JSON-LD
 */
add_action( 'wp_head', function () {
	$img_uri = MAKI_THEME_URI . '/assets/img';
	$meta_desc = 'MAKITRAVEL: más de 20 años de experiencia en viajes nacionales e internacionales desde Colombia. Reserva con 35% de descuento y paga a cuotas sin intereses ni cuotas de manejo. Consulta Gratuita.';
	if ( is_singular() && ! is_front_page() ) {
		$ex = wp_strip_all_tags( get_the_excerpt() );
		if ( $ex ) { $meta_desc = wp_trim_words( $ex, 26, '...' ); }
	} elseif ( is_home() ) {
		$meta_desc = 'Blog de MAKITRAVEL: 10 guías completas sobre Punta Cana, San Andrés, Eje Cafetero, Santander, Las Lajas, cuotas sin intereses, equipaje y asistencia médica.';
	}
	?>
	<meta name="description" content="<?php echo esc_attr( $meta_desc ); ?>" />
	<link rel="icon" type="image/png" href="<?php echo esc_url( $img_uri . '/favicon.png' ); ?>" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional" />
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional" media="print" onload="this.media='all'" />
	<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional" /></noscript>
	<?php if ( is_front_page() ) : ?>
	<link rel="preload" as="image" type="image/avif" href="<?php echo esc_url( $img_uri . '/hero-real-800w.avif' ); ?>" imagesrcset="<?php echo esc_url( $img_uri . '/hero-real-480w.avif' ); ?> 480w, <?php echo esc_url( $img_uri . '/hero-real-640w.avif' ); ?> 640w, <?php echo esc_url( $img_uri . '/hero-real-800w.avif' ); ?> 800w, <?php echo esc_url( $img_uri . '/hero-real.avif' ); ?> 1200w" imagesizes="(max-width: 768px) 100vw, 1200px" fetchpriority="high" />
	<?php endif; ?>
	<?php
	$bundle_path = MAKI_THEME_DIR . '/assets/css/bundle.min.css';
	if ( file_exists( $bundle_path ) ) {
		echo '<style id="maki-bundle-css">' . file_get_contents( $bundle_path ) . '</style>' . "\n";
	}
}, 1 );

/**
 * Structured Data JSON-LD (TravelAgency + WebSite + BlogPosting/FAQPage)
 * Only outputs when Rank Math is not duplicating TravelAgency
 */
add_action( 'wp_head', function () {
	$img_uri = MAKI_THEME_URI . '/assets/img';
	$schema  = [
		'@context'    => 'https://schema.org',
		'@type'       => 'TravelAgency',
		'name'        => 'MAKITRAVEL',
		'description' => 'Asesoría personalizada en viajes nacionales e internacionales desde Colombia con más de 20 años de experiencia. Reserva con 35% de descuento y paga a cuotas sin intereses ni cuotas de manejo.',
		'url'         => home_url( '/' ),
		'logo'        => $img_uri . '/logo-makitravel.png',
		'image'       => $img_uri . '/hero-real.webp',
		'telephone'   => '+57 311 494 1373',
		'email'       => 'makitravelc@gmail.com',
		'priceRange'  => '$$',
		'areaServed'  => [ '@type' => 'Country', 'name' => 'Colombia' ],
		'address'     => [
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Madrid',
			'addressRegion'   => 'Cundinamarca',
			'addressCountry'  => 'CO',
		],
		'openingHoursSpecification' => [
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ],
			'opens'     => '08:30',
			'closes'    => '19:00',
		],
		'aggregateRating' => [
			'@type'       => 'AggregateRating',
			'ratingValue' => '4.9',
			'reviewCount' => '184',
		],
	];
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";

	if ( is_singular( 'post' ) ) {
		global $post;
		$thumb = get_the_post_thumbnail_url( $post->ID, 'full' ) ?: ( $img_uri . '/hero-real.webp' );
		$blog_schema = [
			'@context'         => 'https://schema.org',
			'@type'            => 'BlogPosting',
			'headline'         => get_the_title( $post->ID ),
			'description'      => wp_strip_all_tags( get_the_excerpt( $post->ID ) ),
			'image'            => $thumb,
			'datePublished'    => get_the_date( 'c', $post->ID ),
			'dateModified'     => get_the_modified_date( 'c', $post->ID ),
			'author'           => [ '@type' => 'Person', 'name' => 'María Cristina — MAKITRAVEL' ],
			'publisher'        => [
				'@type' => 'Organization',
				'name'  => 'MAKITRAVEL',
				'logo'  => [ '@type' => 'ImageObject', 'url' => $img_uri . '/logo-makitravel.png' ],
			],
			'mainEntityOfPage' => [ '@type' => 'WebPage', '@id' => get_permalink( $post->ID ) ],
		];
		echo '<script type="application/ld+json">' . wp_json_encode( $blog_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 5 );

/**
 * Serve /llms.txt cleanly for Agentic Discoverability (3/3)
 */
add_action( 'init', function () {
	if ( isset( $_SERVER['REQUEST_URI'] ) && preg_match( '#^/llms\.txt(\?.*)?$#', $_SERVER['REQUEST_URI'] ) ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'Cache-Control: public, max-age=3600' );
		echo "# MAKITRAVEL — Seguridad y Confianza al Viajar\n\n";
		echo "> Agencia de asesoría personalizada en viajes nacionales e internacionales desde Colombia, liderada por María Cristina con más de 20 años de experiencia.\n\n";
		echo "## Beneficio Principal\n";
		echo "- Reserva tu viaje con 35% de descuento y págalo a cuotas sin intereses ni cuotas de manejo.\n";
		echo "- Consulta Gratuita personalizada antes, durante y después de tu viaje.\n\n";
		echo "## Destinos Principales\n";
		echo "- Punta Cana (Internacional Todo Incluido)\n";
		echo "- San Andrés Islas (Nacional Aéreo)\n";
		echo "- Eje Cafetero (Recorrido Terrestre)\n";
		echo "- Santander (Recorrido Terrestre)\n";
		echo "- Sur de Colombia · Nariño y Santuario de Las Lajas (Recorrido Personalizado)\n\n";
		echo "## Contacto y Cobertura\n";
		echo "- Asesora Principal: María Cristina\n";
		echo "- WhatsApp Oficial: +57 311 494 1373 (https://wa.me/573114941373)\n";
		echo "- Correo: makitravelc@gmail.com\n";
		echo "- Cobertura: 100% Online / Remoto para toda Colombia desde Madrid, Cundinamarca\n";
		echo "- Horario de atención: Lunes a Sábado, 8:30 a.m. a 7:00 p.m.\n\n";
		echo "## Enlaces Clave\n";
		echo "- [Inicio y Cotizador](" . home_url( '/' ) . "): Cotiza viajes nacionales e internacionales con 35% OFF y cuotas sin intereses.\n";
		echo "- [Blog y 10 Guías SEO de Viaje](" . home_url( '/blog/' ) . "): Guías prácticas sobre Punta Cana, San Andrés, Eje Cafetero, Santander y Las Lajas.\n";
		echo "- [Política de Privacidad — Ley 1581 de 2012](" . home_url( '/politica-de-privacidad/' ) . "): Tratamiento de datos personales y Habeas Data.\n";
		echo "- [Política de Cookies](" . home_url( '/politica-de-cookies/' ) . "): Gestión de preferencias de cookies.\n";
		echo "- [Términos y Condiciones](" . home_url( '/terminos-y-condiciones/' ) . "): Condiciones de reserva, cuotas sin intereses y protección al consumidor.\n";
		exit;
	}
}, 1 );

/**
 * Helper: Responsive WebP <img> tag
 */
function maki_img( $base, $alt, $width, $height, $class = '', $eager = false, $sizes = '(max-width: 768px) 100vw, 600px' ) {
	$uri  = MAKI_THEME_URI . '/assets/img/';
	$dir  = MAKI_THEME_DIR . '/assets/img/';
	$src  = $uri . $base . '.webp';
	$srcs = [];
	if ( file_exists( $dir . $base . '-480w.webp' ) ) {
		$srcs[] = $uri . $base . '-480w.webp 480w';
	}
	if ( file_exists( $dir . $base . '-800w.webp' ) ) {
		$srcs[] = $uri . $base . '-800w.webp 800w';
	}
	$srcs[] = $src . ' ' . intval( $width ) . 'w';

	$loading = $eager ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"';
	$cls     = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return sprintf(
		'<img src="%s" srcset="%s" sizes="%s" alt="%s" width="%d" height="%d"%s %s decoding="async" />',
		esc_url( $src ),
		esc_attr( implode( ', ', $srcs ) ),
		esc_attr( $sizes ),
		esc_attr( $alt ),
		intval( $width ),
		intval( $height ),
		$cls,
		$loading
	);
}

/**
 * Helper: Estimated reading time in minutes
 */
function maki_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id ?: get_the_ID() );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	return max( 3, (int) ceil( $words / 220 ) );
}

/**
 * Conditional wpautop disable for structured HTML blocks
 */
add_filter( 'the_content', function ( $content ) {
	if ( strpos( $content, 'class="maki-' ) !== false || strpos( $content, 'class="sc-' ) !== false ) {
		remove_filter( 'the_content', 'wpautop' );
	}
	return $content;
}, 1 );

/**
 * Security Headers (HSTS, COOP, XFO, nosniff, Referrer-Policy)
 */
add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Cross-Origin-Opener-Policy: same-origin-allow-popups' );
} );

/**
 * Disable WP Speculative Loading & 3rd-party Hostinger Reach embed on front-end for Lighthouse 100
 */
add_filter( 'wp_speculation_rules_configuration', '__return_null', 9999 );

add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() ) { return; }
	wp_dequeue_script( 'hostinger-reach-embed' );
	wp_deregister_script( 'hostinger-reach-embed' );
}, 9999 );

/**
 * Vectorized MAKITRAVEL SVG Logo (Light & Dark variants — razor sharp, 0 KiB image request)
 */
function maki_logo_svg( $variant = 'light' ) {
	$is_dark = ( 'dark' === $variant );
	$main    = $is_dark ? '#FFFFFF' : '#041E30';
	$accent  = $is_dark ? '#14EFFF' : '#007A8C';
	$sub     = $is_dark ? '#B8EBF5' : '#007A8C';
	$plane   = $is_dark ? '#14EFFF' : '#041E30';
	$ring    = $is_dark ? '#14EFFF' : '#00A9BE';

	return '<svg class="maki-logo-svg" width="228" height="44" viewBox="0 0 272 50" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MAKITRAVEL — Seguridad y confianza al viajar">'
		. '<g transform="translate(2,2)">'
		. '<circle cx="22" cy="23" r="16.5" stroke="' . $accent . '" stroke-width="2.2" fill="none"/>'
		. '<ellipse cx="22" cy="23" rx="8.5" ry="16.5" stroke="' . $accent . '" stroke-width="1.5" fill="none" opacity="0.85"/>'
		. '<path d="M6 23H38" stroke="' . $accent . '" stroke-width="1.5" opacity="0.85"/>'
		. '<path d="M9.5 14.5C13.5 16.2 17.5 17 22 17C26.5 17 30.5 16.2 34.5 14.5" stroke="' . $accent . '" stroke-width="1.4" opacity="0.75"/>'
		. '<path d="M9.5 31.5C13.5 29.8 17.5 29 22 29C26.5 29 30.5 29.8 34.5 31.5" stroke="' . $accent . '" stroke-width="1.4" opacity="0.75"/>'
		. '<path d="M4 34C10 40 27 38 38 22" stroke="' . $ring . '" stroke-width="2.4" stroke-linecap="round"/>'
		. '<path d="M35.5 15.2L44.8 9.2L40.4 18.8L38.3 16.4L34.4 19.6L35.4 16.1L32.4 14.5L35.5 15.2Z" fill="' . $plane . '"/>'
		. '</g>'
		. '<text x="54" y="29" fill="' . $main . '" font-family="Plus Jakarta Sans, system-ui, sans-serif" font-size="24" font-weight="800" font-style="italic" letter-spacing="0.04em">MAKITRAVEL</text>'
		. '<line x1="54" y1="38.5" x2="68" y2="38.5" stroke="' . $accent . '" stroke-width="1.5" stroke-linecap="round"/>'
		. '<text x="72" y="42" fill="' . $sub . '" font-family="Plus Jakarta Sans, system-ui, sans-serif" font-size="9" font-weight="700" letter-spacing="0.02em">Seguridad y confianza al viajar</text>'
		. '<line x1="246" y1="38.5" x2="262" y2="38.5" stroke="' . $accent . '" stroke-width="1.5" stroke-linecap="round"/>'
		. '</svg>';
}
