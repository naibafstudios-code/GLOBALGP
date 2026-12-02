<?php
/**
 * MU-Plugin Plantilla — Puente Corporativo WordPress + MCP + CF7/Flamingo + Rank Math + Schema JSON-LD + Seguridad
 *
 * Reemplazar tokens `{{...}}` al adaptar para un nuevo cliente y copiar a `wp-content/mu-plugins/`.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Habilitar Application Passwords sobre HTTP únicamente en entorno local de desarrollo
if ( in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) {
	add_filter( 'wp_is_application_passwords_available', '__return_true' );
	add_filter( 'wp_is_application_passwords_available_for_user', '__return_true' );
}

// 2. Endurecimiento básico HTTP y bloqueo XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );
add_action( 'send_headers', function() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
} );

// 3. CPT privado de respaldo en WP-Admin para solicitudes y PQR
add_action( 'init', function() {
	register_post_type( '{{PREFIX}}_solicitud', array(
		'labels' => array(
			'name'          => 'Solicitudes y PQR',
			'singular_name' => 'Solicitud / PQR',
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-feedback',
		'supports'     => array( 'title', 'editor', 'custom-fields' ),
	) );
} );

// 4. Puente Contact Form 7 + Flamingo + Radicado único consecutivo (sin fallos SMTP en local)
$GLOBALS['{{PREFIX}}_last_radicado'] = array();

if ( defined( 'WP_ENVIRONMENT_TYPE' ) && 'local' === WP_ENVIRONMENT_TYPE ) {
	add_filter( 'pre_wp_mail', '__return_true', 99 );
}

add_filter( 'wpcf7_posted_data', function( $posted_data ) {
	if ( ! is_array( $posted_data ) ) {
		return $posted_data;
	}
	$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
	$form       = $submission ? $submission->get_contact_form() : null;
	$form_id    = $form ? (int) $form->id() : 0;

	if ( empty( $posted_data['radicado'] ) ) {
		$seq = (int) get_option( '{{PREFIX}}_radicado_seq', 0 ) + 1;
		update_option( '{{PREFIX}}_radicado_seq', $seq, false );
		$radicado = sprintf( '{{RADICADO_PREFIX}}-%s-%04d', gmdate( 'Y' ), $seq );
		$posted_data['radicado'] = $radicado;
		$GLOBALS['{{PREFIX}}_last_radicado'][ $form_id ] = $radicado;
	}
	return $posted_data;
}, 10 );

add_action( 'wpcf7_submit', function( $contact_form, $result ) {
	if ( ! is_array( $result ) || ! in_array( $result['status'] ?? '', array( 'mail_sent', 'mail_failed' ), true ) ) {
		return;
	}
	$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
	if ( ! $submission ) {
		return;
	}
	$data     = $submission->get_posted_data();
	$form_id  = (int) $contact_form->id();
	$radicado = sanitize_text_field( (string) ( $data['radicado'] ?? ( $GLOBALS['{{PREFIX}}_last_radicado'][ $form_id ] ?? '' ) ) );
	$nombre   = sanitize_text_field( (string) ( $data['nombre'] ?? '' ) );
	$telefono = sanitize_text_field( (string) ( $data['telefono'] ?? '' ) );
	$correo   = sanitize_email( (string) ( $data['correo'] ?? '' ) );
	$zona     = sanitize_text_field( (string) ( $data['zona'] ?? '' ) );
	$tipo_raw = $data['tipo'] ?? 'Contacto';
	$tipo     = sanitize_text_field( is_array( $tipo_raw ) ? implode( ', ', $tipo_raw ) : (string) $tipo_raw );
	$mensaje  = sanitize_textarea_field( (string) ( $data['mensaje'] ?? '' ) );

	if ( empty( $nombre ) && empty( $telefono ) ) {
		return;
	}

	wp_insert_post( array(
		'post_type'    => '{{PREFIX}}_solicitud',
		'post_status'  => 'private',
		'post_title'   => sprintf( '[%s] %s — %s', $radicado ?: 'CF7', $tipo, $nombre ),
		'post_content' => "Radicado: {$radicado}\nNombre: {$nombre}\nTeléfono: {$telefono}\nCorreo: {$correo}\nZona: {$zona}\nMensaje:\n{$mensaje}",
	) );
}, 20, 2 );

add_filter( 'wpcf7_feedback_response', function( $response, $result ) {
	if ( ! is_array( $response ) || ! in_array( $response['status'] ?? '', array( 'mail_sent', 'mail_failed' ), true ) ) {
		return $response;
	}
	$form_id  = (int) ( $response['contact_form_id'] ?? 0 );
	$radicado = $GLOBALS['{{PREFIX}}_last_radicado'][ $form_id ] ?? ( ! empty( $GLOBALS['{{PREFIX}}_last_radicado'] ) ? (string) end( $GLOBALS['{{PREFIX}}_last_radicado'] ) : '' );
	if ( ! empty( $radicado ) ) {
		$response['radicado'] = $radicado;
		$response['message']  = sprintf( 'Solicitud guardada correctamente. Radicado asignado: %s.', $radicado );
		$response['status']   = 'mail_sent';
	}
	return $response;
}, 20, 2 );

// 5. Schema JSON-LD enriquecido sin duplicar meta/OG cuando Rank Math está activo
add_action( 'wp_head', function() {
	if ( is_admin() ) {
		return;
	}
	$url   = is_singular() ? get_permalink() : home_url( '/' );
	$desc  = get_bloginfo( 'description' );
	if ( is_singular() ) {
		$pid  = get_queried_object_id();
		$desc = get_post_meta( $pid, 'rank_math_description', true ) ?: get_post_meta( $pid, '_{{PREFIX}}_meta_desc', true ) ?: $desc;
	}

	if ( ! defined( 'RANK_MATH_VERSION' ) ) {
		echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 32, '' ) ) . "\" />\n";
	}

	$schemas = array(
		array(
			'@context'  => 'https://schema.org',
			'@type'     => '{{SCHEMA_TYPE}}',
			'name'      => '{{BRAND_NAME}}',
			'url'       => home_url( '/' ),
			'telephone' => '{{BRAND_PHONE}}',
			'email'     => '{{BRAND_EMAIL}}',
			'address'   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => '{{STREET_ADDRESS}}',
				'addressLocality' => '{{CITY}}',
				'addressRegion'   => '{{REGION}}',
				'addressCountry'  => '{{COUNTRY_CODE}}',
			),
			'geo' => array(
				'@type'     => 'GeoCoordinates',
				'latitude'  => '{{LAT}}',
				'longitude' => '{{LNG}}',
			),
		),
	);

	if ( is_single() ) {
		$pid = get_queried_object_id();
		$schemas[] = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'BlogPosting',
			'headline'         => get_the_title( $pid ),
			'description'      => wp_strip_all_tags( $desc ),
			'datePublished'    => get_the_date( 'c', $pid ),
			'dateModified'     => get_the_modified_date( 'c', $pid ),
			'mainEntityOfPage' => $url,
		);
	}

	foreach ( $schemas as $sc ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $sc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
}, 5 );

// 7. LEY DE VIDA: Integración perfecta con WP Admin Bar (evita solapamiento de menús y garantiza logout accesible)
add_action( 'wp_head', function() {
	if ( ! is_admin_bar_showing() ) {
		return;
	}
	?>
	<style id="brand-adminbar-safety-fix">
	:root { --wp-admin-bar-h: 32px; }
	@media screen and (max-width: 782px) { :root { --wp-admin-bar-h: 46px; } }
	body.admin-bar .brand-header,
	body.admin-bar .site-header,
	body.admin-bar #brand-header,
	body.admin-bar #main-header,
	body.admin-bar header.fixed,
	body.admin-bar header[class*="header"],
	body:has(#wpadminbar) .brand-header,
	body:has(#wpadminbar) header { top: var(--wp-admin-bar-h) !important; }
	body.admin-bar #brand-scroll-progress,
	body.admin-bar .brand-scroll-progress,
	body:has(#wpadminbar) #brand-scroll-progress { top: var(--wp-admin-bar-h) !important; }
	body.admin-bar .brand-mobile-drawer,
	body:has(#wpadminbar) .brand-mobile-drawer { top: var(--wp-admin-bar-h) !important; height: calc(100vh - var(--wp-admin-bar-h)) !important; height: calc(100dvh - var(--wp-admin-bar-h)) !important; }
	@media screen and (max-width: 600px) { body.admin-bar #wpadminbar { position: fixed !important; } }
	#wpadminbar { z-index: 999999 !important; }
	#wpadminbar .quicklinks .ab-sub-wrapper,
	#wpadminbar .quicklinks .menupop ul { z-index: 9999999 !important; }
	</style>
	<?php
}, 99999 );

// 8. Mitigación contra fallos de instalación de plugins y descarga de paquetes en local
if ( in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) {
	add_filter( 'http_request_args', function( $args, $url ) {
		if ( strpos( $url, 'wordpress.org' ) !== false ) {
			$args['sslverify'] = false;
		}
		return $args;
	}, 10, 2 );
}

// 9. Funcionalidad Universal de Copiado de Contacto (Teléfono con Feedback Visual)
add_action( 'wp_footer', function() {
	?>
	<script id="brand-contact-copy-script">
	(function() {
		document.addEventListener('click', function(e) {
			var btn = e.target.closest('.brand-copy-btn');
			if (!btn) return;
			e.preventDefault();
			e.stopPropagation();
			var text = btn.getAttribute('data-copy');
			if (!text) return;

			function fallbackCopy(val) {
				var ta = document.createElement('textarea');
				ta.value = val;
				ta.setAttribute('readonly', '');
				ta.style.position = 'fixed';
				ta.style.left = '-9999px';
				ta.style.opacity = '0';
				document.body.appendChild(ta);
				ta.select();
				try { document.execCommand('copy'); } catch (_) {}
				document.body.removeChild(ta);
			}

			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(text).catch(function() { fallbackCopy(text); });
			} else {
				fallbackCopy(text);
			}

			var originalHtml = btn.innerHTML;
			btn.classList.add('is-copied');
			btn.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i><span class="brand-copy-tooltip">¡Copiado!</span>';
			setTimeout(function() {
				btn.classList.remove('is-copied');
				btn.innerHTML = originalHtml;
			}, 2000);
		});
	})();
	</script>
	<?php
}, 9999 );

// 10. BLINDAJE ANTI-"HELLO WORLD" Y PERSISTENCIA DE PÁGINA DE INICIO (PRODUCCIÓN & MIGRACIÓN)
// Previene desincronizaciones de Redis/Memcached, fallbacks a feed de blog o 'show_on_front' erróneo tras WPvivid restore.
add_filter( 'pre_option_show_on_front', function( $pre ) {
	return 'page';
}, 9999 );

add_filter( 'pre_option_page_on_front', function( $pre ) {
	if ( ! empty( $pre ) && is_numeric( $pre ) && 'publish' === get_post_status( (int) $pre ) ) {
		return (int) $pre;
	}
	global $wpdb;
	if ( ! $wpdb ) {
		return $pre;
	}
	$cached_front = wp_cache_get( 'brand_front_page_id', 'options' );
	if ( false !== $cached_front && is_numeric( $cached_front ) && (int) $cached_front > 0 ) {
		return (int) $cached_front;
	}
	$front_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND (post_name IN ('inicio', 'home', 'portada') OR post_title IN ('Inicio', 'Home', 'Portada')) ORDER BY ID ASC LIMIT 1" );
	if ( ! $front_id ) {
		$front_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' ORDER BY ID ASC LIMIT 1" );
	}
	if ( $front_id > 0 ) {
		wp_cache_set( 'brand_front_page_id', $front_id, 'options', 86400 );
		return $front_id;
	}
	return $pre;
}, 9999 );

// 11. ELIMINACIÓN PERMANENTE DEL POST RESIDUAL "HELLO WORLD" / "HOLA MUNDO"
add_action( 'init', function() {
	if ( ! get_transient( 'brand_hello_world_purged' ) ) {
		global $wpdb;
		if ( $wpdb ) {
			$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'post' AND (post_name = 'hello-world' OR post_title IN ('Hello world!', '¡Hola mundo!', 'Hello World'))" );
			$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name IN ('sample-page', 'pagina-ejemplo')" );
			set_transient( 'brand_hello_world_purged', 1, 86400 * 30 );
		}
	}
}, 1 );



