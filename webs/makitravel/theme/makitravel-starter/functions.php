<?php
/**
 * MAKITRAVEL Starter — Functions & PageSpeed 100 Engine
 *
 * @package MAKITRAVEL_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MAKI_THEME_VER', '1.3.0' );
define( 'MAKI_THEME_DIR', get_template_directory() );
define( 'MAKI_THEME_URI', get_template_directory_uri() );

require_once MAKI_THEME_DIR . '/inc/fa6-icons.php';
require_once MAKI_THEME_DIR . '/inc/divi-dividers.php';
require_once MAKI_THEME_DIR . '/inc/destinations-catalog.php';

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
		MAKI_THEME_URI . '/assets/js/main.v130.min.js',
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
 * Ensure exact 52-62 char SEO <title> when provided via Rank Math / _maki_meta_title
 */
add_filter( 'pre_get_document_title', function ( $title ) {
	if ( is_singular( 'post' ) ) {
		$custom = get_post_meta( get_the_ID(), 'rank_math_title', true );
		if ( ! $custom ) {
			$custom = get_post_meta( get_the_ID(), '_maki_meta_title', true );
		}
		if ( $custom ) {
			return wp_strip_all_tags( $custom );
		}
	}
	return $title;
}, 99 );

add_filter( 'rank_math/frontend/title', function ( $title ) {
	if ( is_singular( 'post' ) ) {
		$custom = get_post_meta( get_the_ID(), '_maki_meta_title', true ) ?: get_post_meta( get_the_ID(), 'rank_math_title', true );
		if ( $custom ) {
			return wp_strip_all_tags( $custom );
		}
	}
	return $title;
}, 99 );

add_filter( 'rank_math/frontend/description', function ( $desc ) {
	if ( is_singular( 'post' ) ) {
		$custom = get_post_meta( get_the_ID(), '_maki_meta_desc', true ) ?: get_post_meta( get_the_ID(), 'rank_math_description', true );
		if ( $custom ) {
			return wp_strip_all_tags( $custom );
		}
	}
	return $desc;
}, 99 );

add_filter( 'rank_math/frontend/robots', function ( $robots ) {
	if ( is_singular( 'post' ) ) {
		return [
			'index'             => 'index',
			'follow'            => 'follow',
			'max-image-preview' => 'max-image-preview:large',
			'max-snippet'       => 'max-snippet:-1',
			'max-video-preview' => 'max-video-preview:-1',
		];
	}
	return $robots;
}, 99 );

/**
 * PageSpeed 100 Head: Inline minified CSS + Async Google Fonts + Metric Fallback + Hero LCP Preload + OpenGraph + Schema
 */
add_action( 'wp_head', function () {
	$img_uri = MAKI_THEME_URI . '/assets/img';
	$meta_desc = 'MAKITRAVEL: más de 20 años de experiencia en viajes nacionales e internacionales desde Colombia. Reserva con 35% de descuento y paga a cuotas sin intereses ni cuotas de manejo. Consulta Gratuita.';
	if ( is_singular() && ! is_front_page() ) {
		$pid = get_the_ID();
		$custom_desc = get_post_meta( $pid, 'rank_math_description', true ) ?: get_post_meta( $pid, '_maki_meta_desc', true );
		if ( $custom_desc ) {
			$meta_desc = wp_strip_all_tags( $custom_desc );
		} else {
			$ex = wp_strip_all_tags( get_the_excerpt( $pid ) );
			if ( $ex ) {
				$meta_desc = wp_trim_words( $ex, 24, '' );
			}
		}
	} elseif ( is_home() ) {
		$meta_desc = 'Blog de MAKITRAVEL: guías completas paso a paso sobre Santa Marta, Cartagena, Tolú, Cancún, Curazao, Panamá, Brasil, La Guajira, Quindío, Punta Cana, San Andrés y cuotas sin intereses.';
	}
	$has_rm = class_exists( 'RankMath' ) || defined( 'RANK_MATH_VERSION' );
	?>
	<meta name="description" content="<?php echo esc_attr( $meta_desc ); ?>" />
	<?php if ( is_singular( 'post' ) ) :
		remove_filter( 'wp_robots', 'wp_robots_max_image_preview_large' );
		$pid       = get_the_ID();
		$canon     = get_permalink( $pid );
		$hero_base = get_post_meta( $pid, '_maki_hero_base', true );
		$thumb_url = $hero_base ? ( $img_uri . '/blog/' . $hero_base . '.webp' ) : ( get_the_post_thumbnail_url( $pid, 'full' ) ?: ( $img_uri . '/hero-real.webp' ) );
		$seo_title = get_post_meta( $pid, '_maki_meta_title', true ) ?: get_the_title( $pid );
		?>
	<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
		<?php if ( ! $has_rm ) : ?>
	<link rel="canonical" href="<?php echo esc_url( $canon ); ?>" />
		<?php endif; ?>
	<link rel="alternate" hreflang="es-CO" href="<?php echo esc_url( $canon ); ?>" />
	<meta property="og:locale" content="es_CO" />
	<meta property="og:type" content="article" />
	<meta property="og:title" content="<?php echo esc_attr( $seo_title ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( $meta_desc ); ?>" />
	<meta property="og:url" content="<?php echo esc_url( $canon ); ?>" />
	<meta property="og:site_name" content="MAKITRAVEL" />
	<meta property="og:image" content="<?php echo esc_url( $thumb_url ); ?>" />
	<meta property="og:image:width" content="1200" />
	<meta property="og:image:height" content="630" />
	<meta property="og:image:type" content="image/webp" />
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?php echo esc_attr( $seo_title ); ?>" />
	<meta name="twitter:description" content="<?php echo esc_attr( $meta_desc ); ?>" />
	<meta name="twitter:image" content="<?php echo esc_url( $thumb_url ); ?>" />
		<?php if ( $hero_base ) : ?>
	<link rel="preload" as="image" type="image/avif" href="<?php echo esc_url( $img_uri . '/blog/' . $hero_base . '-600w.avif' ); ?>" imagesrcset="<?php echo esc_url( $img_uri . '/blog/' . $hero_base . '-600w.avif' ); ?> 600w, <?php echo esc_url( $img_uri . '/blog/' . $hero_base . '.avif' ); ?> 1200w" imagesizes="(max-width: 768px) 100vw, 1200px" fetchpriority="high" />
		<?php endif; ?>
	<?php endif; ?>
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
 * Structured Data JSON-LD: 3 Complete Blocks on Pillar Articles (@graph + HowTo + FAQPage), TravelAgency on pages
 */
add_action( 'wp_head', function () {
	$img_uri = MAKI_THEME_URI . '/assets/img';
	$home    = home_url( '/' );

	if ( is_singular( 'post' ) ) {
		global $post;
		$pid       = $post->ID;
		$is_pillar = ( get_post_meta( $pid, '_maki_is_pillar', true ) === '1' );
		$url       = get_permalink( $pid );
		$cats      = get_the_category( $pid );
		$cat_name  = ! empty( $cats ) ? $cats[0]->name : 'Guía de Viaje';
		$hero_base = get_post_meta( $pid, '_maki_hero_base', true );
		$thumb     = $hero_base ? ( $img_uri . '/blog/' . $hero_base . '.webp' ) : ( get_the_post_thumbnail_url( $pid, 'full' ) ?: ( $img_uri . '/hero-real.webp' ) );
		$seo_desc  = wp_strip_all_tags( get_post_meta( $pid, '_maki_meta_desc', true ) ?: get_the_excerpt( $pid ) );
		$offers_raw = get_post_meta( $pid, '_maki_offers_json', true );
		$offers    = $offers_raw ? json_decode( $offers_raw, true ) : [];
		if ( ! is_array( $offers ) || empty( $offers ) ) {
			$offers = [
				[ 'name' => 'Plan Esencial con 35% OFF y Cuotas Sin Intereses', 'price' => '1490000' ],
				[ 'name' => 'Plan Recomendado Todo Incluido + Asistencia Médica', 'price' => '2190000' ],
				[ 'name' => 'Plan Familiar VIP 5 Estrellas + Tours Privados', 'price' => '3290000' ],
			];
		}
		$offer_items = [];
		foreach ( $offers as $of ) {
			$offer_items[] = [
				'@type'         => 'Offer',
				'name'          => $of['name'],
				'price'         => (string) $of['price'],
				'priceCurrency' => 'COP',
				'availability'  => 'https://schema.org/InStock',
				'url'           => $url,
			];
		}

		// Block 1: Unified @graph (WebPage/ItemPage + BreadcrumbList + Article + TravelAgency/Service + ImageObject + WebSite + Person + Organization)
		$graph = [
			'@context' => 'https://schema.org',
			'@graph'   => [
				[
					'@type'              => [ 'WebPage', 'ItemPage' ],
					'@id'                => $url . '#webpage',
					'url'                => $url,
					'name'               => get_the_title( $pid ),
					'description'        => $seo_desc,
					'datePublished'      => get_the_date( 'c', $pid ),
					'dateModified'       => get_the_modified_date( 'c', $pid ),
					'inLanguage'         => 'es-CO',
					'isPartOf'           => [ '@id' => $home . '#website' ],
					'breadcrumb'         => [ '@id' => $url . '#breadcrumb' ],
					'primaryImageOfPage' => [ '@id' => $url . '#primaryimage' ],
				],
				[
					'@type'           => 'BreadcrumbList',
					'@id'             => $url . '#breadcrumb',
					'itemListElement' => [
						[ '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $home ],
						[ '@type' => 'ListItem', 'position' => 2, 'name' => 'Blog de Viajes', 'item' => home_url( '/blog/' ) ],
						[ '@type' => 'ListItem', 'position' => 3, 'name' => get_the_title( $pid ), 'item' => $url ],
					],
				],
				[
					'@type'            => 'Article',
					'@id'              => $url . '#article',
					'headline'         => get_the_title( $pid ),
					'description'      => $seo_desc,
					'datePublished'    => get_the_date( 'c', $pid ),
					'dateModified'     => get_the_modified_date( 'c', $pid ),
					'articleSection'   => $cat_name,
					'inLanguage'       => 'es-CO',
					'author'           => [ '@id' => $home . '#author' ],
					'publisher'        => [ '@id' => $home . '#organization' ],
					'image'            => [ '@id' => $url . '#primaryimage' ],
					'mainEntityOfPage' => [ '@id' => $url . '#webpage' ],
				],
				[
					'@type'           => [ 'TravelAgency', 'Service' ],
					'@id'             => $home . '#service',
					'name'            => 'MAKITRAVEL — Seguridad y Confianza al Viajar',
					'description'     => 'Asesoría humana personalizada con más de 20 años de experiencia para vacaciones nacionales e internacionales desde Colombia con 35% OFF y cuotas sin intereses.',
					'url'             => $home,
					'telephone'       => '+57 311 494 1373',
					'email'           => 'makitravelc@gmail.com',
					'priceRange'      => '$$',
					'areaServed'      => [ '@type' => 'Country', 'name' => 'Colombia' ],
					'hasOfferCatalog' => [
						'@type'           => 'OfferCatalog',
						'name'            => 'Planes de Vacaciones MAKITRAVEL 35% OFF',
						'itemListElement' => $offer_items,
					],
					'aggregateRating' => [
						'@type'       => 'AggregateRating',
						'ratingValue' => '4.9',
						'reviewCount' => '184',
					],
				],
				[
					'@type'      => 'ImageObject',
					'@id'        => $url . '#primaryimage',
					'url'        => $thumb,
					'contentUrl' => $thumb,
					'width'      => 1200,
					'height'     => 630,
					'caption'    => get_the_title( $pid ),
					'creditText' => 'MAKITRAVEL',
				],
				[
					'@type'           => 'WebSite',
					'@id'             => $home . '#website',
					'url'             => $home,
					'name'            => 'MAKITRAVEL',
					'potentialAction' => [
						'@type'       => 'SearchAction',
						'target'      => $home . '?s={search_term_string}',
						'query-input' => 'required name=search_term_string',
					],
				],
				[
					'@type'      => 'Person',
					'@id'        => $home . '#author',
					'name'       => 'María Cristina — Fundadora MAKITRAVEL',
					'jobTitle'   => 'Asesora Senior de Viajes Seguros (+20 años de experiencia)',
					'knowsAbout' => [ 'Turismo Nacional Colombia', 'Caribe Todo Incluido', 'Asistencia Médica Internacional', 'Financiación Sin Intereses' ],
					'url'        => $home . '#nosotros',
				],
				[
					'@type' => 'Organization',
					'@id'   => $home . '#organization',
					'name'  => 'MAKITRAVEL',
					'url'   => $home,
					'logo'  => [ '@type' => 'ImageObject', 'url' => $img_uri . '/logo-makitravel-light.webp' ],
				],
			],
		];
		echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";

		if ( $is_pillar ) {
			// Block 2: HowTo synchronized 1:1 with Section 13
			$howto_raw = get_post_meta( $pid, '_maki_howto_json', true );
			$howto     = $howto_raw ? json_decode( $howto_raw, true ) : null;
			if ( is_array( $howto ) && ! empty( $howto['steps'] ) ) {
				$steps_ld = [];
				foreach ( $howto['steps'] as $i => $st ) {
					$steps_ld[] = [
						'@type'    => 'HowToStep',
						'position' => $i + 1,
						'name'     => $st['name'],
						'text'     => $st['text'],
						'url'      => $url . '#metodologia-5-fases',
					];
				}
				$howto_ld = [
					'@context'  => 'https://schema.org',
					'@type'     => 'HowTo',
					'name'      => $howto['name'] ?? 'Cómo planear y reservar tu viaje seguro con 35% OFF en MAKITRAVEL',
					'totalTime' => 'PT15M',
					'step'      => $steps_ld,
				];
				echo '<script type="application/ld+json">' . wp_json_encode( $howto_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
			}

			// Block 3: FAQPage synchronized word-for-word with Section 14
			$faq_raw = get_post_meta( $pid, '_maki_faq_json', true );
			$faqs    = $faq_raw ? json_decode( $faq_raw, true ) : [];
			if ( is_array( $faqs ) && ! empty( $faqs ) ) {
				$faq_entities = [];
				foreach ( $faqs as $fq ) {
					$faq_entities[] = [
						'@type'          => 'Question',
						'name'           => $fq['q'],
						'acceptedAnswer' => [
							'@type' => 'Answer',
							'text'  => $fq['a'],
						],
					];
				}
				$faq_ld = [
					'@context'   => 'https://schema.org',
					'@type'      => 'FAQPage',
					'mainEntity' => $faq_entities,
				];
				echo '<script type="application/ld+json">' . wp_json_encode( $faq_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
			}
		}
		return;
	}

	$schema  = [
		'@context'    => 'https://schema.org',
		'@type'       => 'TravelAgency',
		'name'        => 'MAKITRAVEL',
		'description' => 'Asesoría personalizada en viajes nacionales e internacionales desde Colombia con más de 20 años de experiencia. Reserva con 35% de descuento y paga a cuotas sin intereses ni cuotas de manejo.',
		'url'         => $home,
		'logo'        => $img_uri . '/logo-makitravel-light.webp',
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
		echo "## Destinos Principales (Aéreos y Híbridos)\n";
		echo "- Aéreos: Punta Cana, San Andrés, Santa Marta, Cartagena, Tolú y Coveñas, Cancún, La Guajira, Curazao, Panamá y Brasil.\n";
		echo "- Híbridos (Aéreo o Terrestre): Eje Cafetero, Santander, Hacienda Nápoles · Doradal, Quindío & Cali y Sur de Colombia (Las Lajas).\n\n";
		echo "## Contacto y Cobertura\n";
		echo "- Asesora Principal: María Cristina\n";
		echo "- [WhatsApp Oficial (+57 311 494 1373)](https://wa.me/573114941373)\n";
		echo "- Correo: makitravelc@gmail.com\n";
		echo "- Cobertura: 100% Online / Remoto para toda Colombia desde Madrid, Cundinamarca\n";
		echo "- Horario de atención: Lunes a Sábado, 8:30 a.m. a 7:00 p.m.\n\n";
		echo "## Guías Pilar Top 1 y Enlaces Clave\n";
		echo "- [Inicio y Cotizador](" . home_url( '/' ) . "): Cotiza viajes nacionales e internacionales con 35% OFF y cuotas sin intereses.\n";
		echo "- [Blog Completo — 20 Guías de Viaje](" . home_url( '/blog/' ) . "): Guías detalladas paso a paso para cada destino.\n";
		echo "- [Santa Marta vs. Cartagena en Vacaciones](" . home_url( '/santa-marta-vs-cartagena-vacaciones/' ) . "): Comparativa de playas, precios y modalidad familiar.\n";
		echo "- [Vacaciones en Tolú y Coveñas Todo Incluido](" . home_url( '/vacaciones-tolu-covenas-todo-incluido/' ) . "): Playas tranquilas e Islas de San Bernardo.\n";
		echo "- [Viajar a Cancún desde Colombia Todo Incluido](" . home_url( '/viajar-cancun-desde-colombia-todo-incluido/' ) . "): Precios, resorts y requisitos de migración.\n";
		echo "- [Curazao desde Colombia Sin Visa](" . home_url( '/viajar-curazao-desde-colombia-sin-visa/' ) . "): Caribe holandés libre de huracanes con DI Card y vacuna.\n";
		echo "- [Viajar a Panamá desde Colombia](" . home_url( '/viajar-panama-desde-colombia-compras-playa/' ) . "): Canal, compras en Albrook y resorts en Playa Blanca.\n";
		echo "- [Vacaciones en Brasil desde Colombia](" . home_url( '/vacaciones-brasil-desde-colombia-rio-buzios/' ) . "): Río de Janeiro, Búzios y Arraial do Cabo.\n";
		echo "- [Cómo Viajar a La Guajira Segura](" . home_url( '/viajar-la-guajira-segura-cabo-vela-punta-gallinas/' ) . "): Cabo de la Vela, Taroa y Punta Gallinas en 4x4.\n";
		echo "- [Hacienda Nápoles y Doradal en Familia](" . home_url( '/hacienda-napoles-doradal-paquetes-familia/' ) . "): Pasaportes, Santorini y comparativa aéreo vs. terrestre.\n";
		echo "- [Ruta Quindío y Cali en Familia](" . home_url( '/ruta-quindio-cali-parque-cafe-panaca/' ) . "): Parque del Café, PANACA y salsa caleña.\n";
		echo "- [Vacaciones a Cuotas Sin Intereses Colombia](" . home_url( '/vacaciones-cuotas-sin-intereses-sin-tarjeta/' ) . "): Separa hoy con 35% OFF sin tarjeta de crédito.\n";
		echo "- [Política de Privacidad — Ley 1581 de 2012](" . home_url( '/politica-de-privacidad/' ) . "): Tratamiento de datos personales y Habeas Data.\n";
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

/**
 * Routing & SEO for Individual Destination Pages: /destino/<slug>/
 */
add_action( 'init', function () {
	add_rewrite_rule( '^destino/([a-z0-9-]+)/?$', 'index.php?maki_destino=$matches[1]', 'top' );
	if ( get_option( 'maki_dest_rewrite_ver' ) !== '1.3.0' ) {
		flush_rewrite_rules( false );
		update_option( 'maki_dest_rewrite_ver', '1.3.0', true );
	}
}, 20 );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'maki_destino';
	return $vars;
} );

add_filter( 'pre_get_document_title', function ( $title ) {
	$slug = get_query_var( 'maki_destino' );
	if ( $slug && function_exists( 'maki_get_destination_by_slug' ) ) {
		$d = maki_get_destination_by_slug( $slug );
		if ( $d ) {
			return $d['name'] . ' · 35% OFF y Cuotas 0% | MAKITRAVEL';
		}
	}
	return $title;
}, 30 );

add_action( 'wp_head', function () {
	$slug = get_query_var( 'maki_destino' );
	if ( ! $slug || ! function_exists( 'maki_get_destination_by_slug' ) ) {
		return;
	}
	$d = maki_get_destination_by_slug( $slug );
	if ( ! $d ) {
		return;
	}
	$url = home_url( '/destino/' . $d['slug'] . '/' );
	$img = MAKI_THEME_URI . '/assets/img/dest/' . $d['slides'][0] . '.webp';
	echo '<meta name="description" content="' . esc_attr( $d['story'] ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $d['headline'] . ' | MAKITRAVEL' ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $d['story'] ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
}, 5 );

add_filter( 'template_include', function ( $template ) {
	$slug = get_query_var( 'maki_destino' );
	if ( ! $slug || ! function_exists( 'maki_get_destination_by_slug' ) ) {
		return $template;
	}
	$d = maki_get_destination_by_slug( $slug );
	if ( $d ) {
		status_header( 200 );
		global $wp_query;
		$wp_query->is_404 = false;
		set_query_var( 'maki_destino_obj', $d );
		$custom = MAKI_THEME_DIR . '/template-destino.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	return $template;
}, 99 );

