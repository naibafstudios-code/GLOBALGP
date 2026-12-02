<?php
/**
 * Runner WP-CLI para automatizar formularios reales (CF7 + Flamingo),
 * Rank Math SEO (LocalBusiness + metadata por página/post), Autoptimize,
 * WP-Optimize (Page Cache + DB cleanup sin doble minificación),
 * Converter for Media (WebP) y Limit Login Attempts Reloaded.
 *
 * Uso:
 *   wp eval-file wp_optimize_runner.php /ruta/al/config.json
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$config_path = $args[0] ?? '';
if ( empty( $config_path ) || ! file_exists( $config_path ) ) {
	WP_CLI::error( 'No se encontró el archivo config JSON.' );
}

$raw = file_get_contents( $config_path );
$cfg = json_decode( $raw, true );
if ( ! is_array( $cfg ) ) {
	WP_CLI::error( 'El archivo config JSON no tiene formato válido.' );
}

$report = array(
	'cf7_forms'         => array(),
	'pages_seo_updated' => 0,
	'posts_seo_updated' => 0,
	'alt_updated'       => 0,
	'webp_processed'    => 0,
	'autoptimize'       => false,
	'wp_optimize'       => false,
	'llar'              => false,
	'missing_slugs'     => array(),
);

// 1. Contact Form 7 + Flamingo bridges
if ( ! empty( $cfg['cf7_forms'] ) && class_exists( 'WPCF7_ContactForm' ) ) {
	$admin_email = get_option( 'admin_email' ) ?: ( $cfg['brand']['email'] ?? 'admin@localhost.local' );
	$brand_name  = $cfg['brand']['name'] ?? get_bloginfo( 'name' );

	foreach ( $cfg['cf7_forms'] as $fcfg ) {
		$slug  = sanitize_title( $fcfg['slug'] ?? $fcfg['title'] ?? 'contacto' );
		$title = sanitize_text_field( $fcfg['title'] ?? 'Formulario de Contacto' );

		$existing = get_page_by_path( $slug, OBJECT, 'wpcf7_contact_form' );
		if ( ! $existing ) {
			$by_title = get_posts( array(
				'post_type'      => 'wpcf7_contact_form',
				'title'          => $title,
				'posts_per_page' => 1,
				'post_status'    => 'any',
			) );
			$existing = ! empty( $by_title ) ? $by_title[0] : null;
		}

		$cf7 = $existing ? WPCF7_ContactForm::get_instance( $existing->ID ) : WPCF7_ContactForm::get_template();
		if ( ! $cf7 ) {
			continue;
		}

		$props                 = $cf7->get_properties();
		$props['form']         = $fcfg['form'] ?? $props['form'];
		$props['mail']['recipient'] = $fcfg['mail_recipient'] ?? $admin_email;
		$props['mail']['sender']    = sprintf( '%s <wordpress@%s>', $brand_name, wp_parse_url( home_url(), PHP_URL_HOST ) ?: 'localhost' );
		$props['mail']['subject']   = $fcfg['mail_subject'] ?? ( '[' . $brand_name . '] Nueva solicitud: [nombre]' );
		$props['mail']['body']      = $fcfg['mail_body'] ?? "Nombre: [nombre]\nTeléfono: [telefono]\nCorreo: [correo]\nZona: [zona]\nMensaje:\n[mensaje]\nRadicado: [radicado]";
		$props['mail']['additional_headers'] = "Reply-To: [correo]";

		if ( ! empty( $fcfg['additional_settings'] ) ) {
			$props['additional_settings'] = $fcfg['additional_settings'];
		}
		if ( ! empty( $fcfg['messages'] ) && is_array( $fcfg['messages'] ) ) {
			$props['messages'] = array_merge( $props['messages'] ?? array(), $fcfg['messages'] );
		}

		$cf7->set_title( $title );
		$cf7->set_properties( $props );
		$fid = $cf7->save();

		if ( $fid ) {
			wp_update_post( array( 'ID' => $fid, 'post_name' => $slug ) );
			$report['cf7_forms'][ $slug ] = array(
				'id'        => (int) $fid,
				'title'     => $title,
				'shortcode' => sprintf( '[contact-form-7 id="%d" title="%s" html_class="pipe-form"]', (int) $fid, esc_attr( $title ) ),
			);
		}
	}
}

// 2. Rank Math SEO Global Config (incluye omisión limpia de asistente para habilitar Sitemaps y Meta frontal vía CLI)
if ( defined( 'RANK_MATH_VERSION' ) || function_exists( 'rank_math' ) ) {
	update_option( 'rank_math_registration_skip', true );
	update_option( 'rank_math_is_configured', true );
	delete_transient( '_rank_math_activation_redirect' );

	if ( ! empty( $cfg['rank_math']['modules'] ) ) {
		update_option( 'rank_math_modules', array_values( $cfg['rank_math']['modules'] ) );
	}

	if ( ! empty( $cfg['rank_math']['general'] ) && is_array( $cfg['rank_math']['general'] ) ) {
		$cur_gen = (array) get_option( 'rank-math-options-general', array() );
		update_option( 'rank-math-options-general', array_merge( $cur_gen, $cfg['rank_math']['general'] ) );
	}

	if ( ! empty( $cfg['rank_math']['titles'] ) && is_array( $cfg['rank_math']['titles'] ) ) {
		$cur_tit = (array) get_option( 'rank-math-options-titles', array() );
		update_option( 'rank-math-options-titles', array_merge( $cur_tit, $cfg['rank_math']['titles'] ) );
	}

	if ( ! empty( $cfg['rank_math']['sitemap'] ) && is_array( $cfg['rank_math']['sitemap'] ) ) {
		$cur_map = (array) get_option( 'rank-math-options-sitemap', array() );
		update_option( 'rank-math-options-sitemap', array_merge( $cur_map, $cfg['rank_math']['sitemap'] ) );
	}
}

// 3. SEO Metadata por Página y Artículo + Alt tags de medios
$apply_seo_map = function( array $items, string $post_type ) use ( &$report ) {
	foreach ( $items as $slug => $seo ) {
		$post = get_page_by_path( $slug, OBJECT, $post_type );
		if ( ! $post ) {
			$report['missing_slugs'][] = $post_type . ':' . $slug;
			continue;
		}
		if ( ! empty( $seo['focus_keyword'] ) ) {
			update_post_meta( $post->ID, 'rank_math_focus_keyword', sanitize_text_field( $seo['focus_keyword'] ) );
		}
		if ( ! empty( $seo['title'] ) ) {
			update_post_meta( $post->ID, 'rank_math_title', sanitize_text_field( $seo['title'] ) );
		}
		if ( ! empty( $seo['description'] ) ) {
			$desc = sanitize_text_field( $seo['description'] );
			update_post_meta( $post->ID, 'rank_math_description', $desc );
			update_post_meta( $post->ID, '_pipe_meta_desc', $desc );
		}
		if ( isset( $seo['robots'] ) && is_array( $seo['robots'] ) ) {
			update_post_meta( $post->ID, 'rank_math_robots', $seo['robots'] );
		} else {
			update_post_meta( $post->ID, 'rank_math_robots', array( 'index' ) );
		}
		if ( 'page' === $post_type ) {
			$report['pages_seo_updated']++;
		} else {
			$report['posts_seo_updated']++;
		}
	}
};

if ( ! empty( $cfg['page_seo'] ) && is_array( $cfg['page_seo'] ) ) {
	$apply_seo_map( $cfg['page_seo'], 'page' );
}
if ( ! empty( $cfg['post_seo'] ) && is_array( $cfg['post_seo'] ) ) {
	$apply_seo_map( $cfg['post_seo'], 'post' );
}

// Garantizar alt text SEO en todos los adjuntos de medios
$brand_suffix = $cfg['brand']['name'] ?? get_bloginfo( 'name' );
$attachments  = get_posts( array(
	'post_type'      => 'attachment',
	'post_mime_type' => 'image',
	'posts_per_page' => -1,
) );
foreach ( $attachments as $att ) {
	$alt = get_post_meta( $att->ID, '_wp_attachment_image_alt', true );
	if ( empty( $alt ) ) {
		$new_alt = trim( $att->post_title . ' - ' . $brand_suffix );
		update_post_meta( $att->ID, '_wp_attachment_image_alt', sanitize_text_field( $new_alt ) );
		$report['alt_updated']++;
	}
}

// 4. Autoptimize (HTML + CSS + JS seguro + Google Fonts swap + eliminar emojis)
if ( class_exists( 'autoptimizeOptionWrapper' ) ) {
	$ao_defaults = array(
		'autoptimize_enable_site_config'   => 'on',
		'autoptimize_html'                 => 'on',
		'autoptimize_html_keepcomments'    => '',
		'autoptimize_css'                  => 'on',
		'autoptimize_css_aggregate'        => 'on',
		'autoptimize_css_include_inline'   => '',
		'autoptimize_css_datauris'         => 'on',
		'autoptimize_css_exclude'          => 'admin-bar.min.css, dashicons.min.css',
		'autoptimize_js'                   => 'on',
		'autoptimize_js_aggregate'         => '',
		'autoptimize_js_defer_not_aggregate' => '',
		'autoptimize_js_include_inline'    => '',
		'autoptimize_js_exclude'           => 'wp-includes/js/dist/, jquery.min.js, jquery.js',
		'autoptimize_optimize_logged'      => '',
		'autoptimize_optimize_checkout'    => '',
	);
	$ao_cfg = array_merge( $ao_defaults, (array) ( $cfg['autoptimize'] ?? array() ) );
	foreach ( $ao_cfg as $k => $v ) {
		autoptimizeOptionWrapper::update_option( $k, $v );
	}
	$extra = (array) autoptimizeOptionWrapper::get_option( 'autoptimize_extra_settings', array() );
	$extra['autoptimize_extra_checkbox_field_1'] = '1'; // Disable emojis
	$extra['autoptimize_extra_radio_field_4']    = '3'; // Combine and link Google Fonts with display=swap
	$extra['autoptimize_extra_checkbox_field_8'] = '1'; // Preconnect
	autoptimizeOptionWrapper::update_option( 'autoptimize_extra_settings', $extra );

	if ( class_exists( 'autoptimizeCache' ) ) {
		autoptimizeCache::clearall();
	}
	$report['autoptimize'] = true;
}

// 5. WP-Optimize (Page Cache + GZIP + limpieza BD; Minify OFF para evitar conflicto con Autoptimize)
if ( function_exists( 'WP_Optimize' ) ) {
	$wpo = WP_Optimize();

	// Evitar doble minificación con Autoptimize
	$minify_cfg            = (array) get_option( 'wpo_minify_config', array() );
	$minify_cfg['enabled'] = false;
	update_option( 'wpo_minify_config', $minify_cfg );

	$cache_cfg = (array) get_option( 'wpo_cache_config', array() );
	$cache_cfg['enable_page_caching']     = true;
	$cache_cfg['enable_mobile_caching']   = true;
	$cache_cfg['page_cache_length_value'] = 24;
	$cache_cfg['page_cache_length_unit']  = 'hours';
	$cache_cfg['enable_rest_caching']     = false;
	$cache_cfg['cache_exception_urls']    = array_values( array_unique( array_merge(
		(array) ( $cache_cfg['cache_exception_urls'] ?? array() ),
		array( '/wp-json/*', '/sitemap*.xml', '/wp-admin/*' )
	) ) );
	update_option( 'wpo_cache_config', $cache_cfg );

	if ( method_exists( $wpo, 'get_page_cache' ) && $wpo->get_page_cache() ) {
		$pc = $wpo->get_page_cache();
		$pc->enable( true );
		$pc->purge();
	}

	// Limpieza segura de revisiones, auto-drafts y transients expirados
	if ( method_exists( $wpo, 'get_optimizer' ) ) {
		$opt = $wpo->get_optimizer();
		foreach ( array( 'revisions', 'autodraft', 'transient' ) as $task ) {
			if ( method_exists( $opt, 'do_optimization' ) ) {
				$opt->do_optimization( $task );
			}
		}
	}
	$report['wp_optimize'] = true;
}

// 6. Converter for Media (WebP GD) + conversión de adjuntos existentes
if ( class_exists( '\\WebpConverter\\Settings\\SettingsManager' ) ) {
	$webpc_settings = array(
		'method'          => 'gd',
		'output_formats'  => array( 'webp' ),
		'dirs'            => array( 'uploads', 'themes' ),
		'quality'         => '85',
		'auto_conversion' => 'yes',
		'loader_type'     => 'htaccess',
		'features'        => array( 'only_smaller' ),
		'media_stats'     => 'no',
	);
	update_option( \WebpConverter\Settings\SettingsManager::SETTINGS_OPTION, $webpc_settings );

	foreach ( $attachments as $att ) {
		do_action( 'webpc_convert_attachment', $att->ID, false );
		$report['webp_processed']++;
	}

	// También convertir imágenes estáticas ubicadas en la raíz de /wp-content/uploads/
	$up_dir    = wp_upload_dir();
	$base_dir  = rtrim( str_replace( '\\', '/', $up_dir['basedir'] ?? '' ), '/' );
	if ( $base_dir && is_dir( $base_dir ) ) {
		$raw_imgs = glob( $base_dir . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE );
		if ( ! empty( $raw_imgs ) ) {
			$normalized = array_map( function( $p ) { return str_replace( '\\', '/', $p ); }, $raw_imgs );
			do_action( 'webpc_convert_paths', $normalized, false );
			$report['webp_processed'] += count( $normalized );
		}
	}
}

// 7. Limit Login Attempts Reloaded (Protección fuerza bruta + whitelist localhost)
if ( class_exists( '\\LLAR\\Core\\Config' ) && method_exists( '\\LLAR\\Core\\Config', 'update' ) ) {
	\LLAR\Core\Config::update( 'allowed_retries', 4 );
	\LLAR\Core\Config::update( 'lockout_duration', 1200 );
	\LLAR\Core\Config::update( 'whitelist', array( '127.0.0.1', '::1' ) );
	$report['llar'] = true;
} else {
	update_option( 'limit_login_allowed_retries', 4 );
	update_option( 'limit_login_lockout_duration', 1200 );
	update_option( 'limit_login_whitelist', array( '127.0.0.1', '::1' ) );
	$report['llar'] = true;
}

// 8. Reconstruir reglas rewrite para sitemaps Rank Math y REST endpoints
flush_rewrite_rules( true );

WP_CLI::line( wp_json_encode( $report, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) );
