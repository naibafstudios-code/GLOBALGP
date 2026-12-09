<?php
/**
 * Plugin Name: MAKITRAVEL Studio — Flyers, Popups, Métricas y SEO
 * Description: Gestor ultra-fácil de Flyers y Popups promocionales, Panel de Métricas y Cotizaciones completo accesible para el rol Editor (María Cristina), blindaje Anti-Hello World y aprovisionador SEO.
 * Version: 1.0.0
 * Author: NAIBAF STUDIOS
 * Text Domain: makitravel-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MAKI_STUDIO_DIR', plugin_dir_path( __FILE__ ) );
define( 'MAKI_STUDIO_VER', '1.0.0' );

/**
 * 1. Create Metrics & Quotes Tables
 */
function maki_studio_install_tables() {
	global $wpdb;
	$charset = $wpdb->get_charset_collate();
	$t_ev    = $wpdb->prefix . 'maki_events';
	$t_q     = $wpdb->prefix . 'maki_quotes';

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$sql1 = "CREATE TABLE {$t_ev} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		event_type VARCHAR(40) NOT NULL,
		event_label VARCHAR(190) DEFAULT '',
		page_path VARCHAR(255) DEFAULT '/',
		page_title VARCHAR(255) DEFAULT '',
		referrer VARCHAR(255) DEFAULT '',
		created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		KEY idx_type_date (event_type, created_at)
	) {$charset};";

	$sql2 = "CREATE TABLE {$t_q} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		radicado VARCHAR(40) NOT NULL,
		client_name VARCHAR(150) NOT NULL,
		client_phone VARCHAR(60) DEFAULT '',
		destination VARCHAR(190) NOT NULL,
		travelers VARCHAR(80) DEFAULT '',
		start_date VARCHAR(30) DEFAULT '',
		end_date VARCHAR(30) DEFAULT '',
		slot VARCHAR(80) DEFAULT '',
		pay_method VARCHAR(120) DEFAULT '',
		inclusions TEXT,
		notes TEXT,
		created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		KEY idx_date (created_at)
	) {$charset};";

	dbDelta( $sql1 );
	dbDelta( $sql2 );
	update_option( 'maki_studio_db_ver', MAKI_STUDIO_VER );
}
register_activation_hook( __FILE__, 'maki_studio_install_tables' );

add_action( 'admin_init', function () {
	if ( get_option( 'maki_studio_db_ver' ) !== MAKI_STUDIO_VER ) {
		maki_studio_install_tables();
	}
} );

/**
 * 2. Anti-"Hello World" Shield (Regla de Oro 13)
 */
add_filter( 'pre_option_show_on_front', function ( $val ) {
	$home_id = (int) get_option( 'maki_home_page_id', 0 );
	return $home_id > 0 ? 'page' : $val;
}, 9999 );

add_filter( 'pre_option_page_on_front', function ( $val ) {
	$home_id = (int) get_option( 'maki_home_page_id', 0 );
	return $home_id > 0 ? $home_id : $val;
}, 9999 );

/**
 * 3. Flyers & Popups Custom Post Type (Image-first, ultra-simple for María Cristina)
 */
add_action( 'init', function () {
	register_post_type( 'maki_flyer', [
		'labels' => [
			'name'               => 'Flyers y Popups',
			'singular_name'      => 'Flyer Promocional',
			'add_new'            => 'Subir Nuevo Flyer',
			'add_new_item'       => 'Subir Nuevo Flyer / Popup',
			'edit_item'          => 'Editar Flyer',
			'new_item'           => 'Nuevo Flyer',
			'view_item'          => 'Ver Flyer',
			'all_items'          => 'Todos los Flyers',
			'not_found'          => 'Aún no has subido flyers promocionales.',
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_position'   => 5,
		'menu_icon'       => 'dashicons-megaphone',
		'capability_type' => 'page',
		'map_meta_cap'    => true,
		'supports'        => [ 'title', 'thumbnail' ],
	] );
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'maki_flyer_cfg',
		'Configuración Rápida del Flyer / Popup (Solo sube tu imagen y elige dónde mostrarlo)',
		'maki_render_flyer_metabox',
		'maki_flyer',
		'normal',
		'high'
	);
} );

function maki_render_flyer_metabox( $post ) {
	wp_nonce_field( 'maki_save_flyer', 'maki_flyer_nonce' );
	$show_section = get_post_meta( $post->ID, '_maki_show_section', true );
	$show_popup   = get_post_meta( $post->ID, '_maki_show_popup', true );
	$is_active    = get_post_meta( $post->ID, '_maki_active', true );
	$cta          = get_post_meta( $post->ID, '_maki_cta', true );
	$wa_text      = get_post_meta( $post->ID, '_maki_wa_text', true );

	if ( $show_section === '' && $post->post_status === 'auto-draft' ) {
		$show_section = '1';
		$is_active    = '1';
	}
	?>
	<style>
		.maki-mb-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:10px; }
		.maki-mb-box { background:#f6fafb; border:1px solid #dcecef; border-radius:10px; padding:14px; }
		.maki-mb-box label { display:block; font-weight:700; margin-bottom:6px; color:#041e30; }
		.maki-mb-tip { background:#e6fcff; border-left:4px solid #007a8c; padding:10px 14px; border-radius:6px; margin-bottom:14px; font-size:13px; }
	</style>
	<div class="maki-mb-tip">
		<strong>Paso 1:</strong> Sube la imagen del flyer en el recuadro <em>"Imagen destacada"</em> (columna derecha).<br/>
		<strong>Paso 2:</strong> Marca abajo si quieres mostrarlo en la <strong>Sección de Ofertas</strong> de la web y/o como <strong>Popup emergente</strong> al entrar. ¡Listo!
	</div>
	<div class="maki-mb-grid">
		<div class="maki-mb-box">
			<label><input type="checkbox" name="maki_active" value="1" <?php checked( $is_active, '1' ); ?> /> Flyer ACTIVO (visible en la web)</label>
			<label><input type="checkbox" name="maki_show_section" value="1" <?php checked( $show_section, '1' ); ?> /> Mostrar en Sección "Ofertas y Flyers" de la página</label>
			<label><input type="checkbox" name="maki_show_popup" value="1" <?php checked( $show_popup, '1' ); ?> /> Mostrar como Popup emergente al entrar a la web</label>
		</div>
		<div class="maki-mb-box">
			<label for="maki_cta">Texto del botón (opcional)</label>
			<input type="text" id="maki_cta" name="maki_cta" class="widefat" value="<?php echo esc_attr( $cta ?: 'Quiero esta oferta' ); ?>" />
			<label for="maki_wa_text" style="margin-top:10px;">Mensaje prellenado de WhatsApp (opcional)</label>
			<input type="text" id="maki_wa_text" name="maki_wa_text" class="widefat" value="<?php echo esc_attr( $wa_text ?: 'Hola María Cristina (MAKITRAVEL), vi este flyer promocional en la web y quiero cotizarlo.' ); ?>" />
		</div>
	</div>
	<?php
}

add_action( 'save_post_maki_flyer', function ( $post_id ) {
	if ( ! isset( $_POST['maki_flyer_nonce'] ) || ! wp_verify_nonce( $_POST['maki_flyer_nonce'], 'maki_save_flyer' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_maki_active', isset( $_POST['maki_active'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_maki_show_section', isset( $_POST['maki_show_section'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_maki_show_popup', isset( $_POST['maki_show_popup'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_maki_cta', sanitize_text_field( $_POST['maki_cta'] ?? 'Quiero esta oferta' ) );
	update_post_meta( $post_id, '_maki_wa_text', sanitize_text_field( $_POST['maki_wa_text'] ?? '' ) );
} );

/**
 * Helper functions consumed by theme templates
 */
function maki_get_section_flyers() {
	$posts = get_posts( [
		'post_type'      => 'maki_flyer',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'meta_query'     => [
			[ 'key' => '_maki_active', 'value' => '1' ],
			[ 'key' => '_maki_show_section', 'value' => '1' ],
		],
	] );
	$out = [];
	foreach ( $posts as $p ) {
		$img = get_the_post_thumbnail_url( $p->ID, 'medium_large' );
		if ( ! $img ) {
			continue;
		}
		$out[] = [
			'id'      => $p->ID,
			'title'   => get_the_title( $p->ID ),
			'image'   => $img,
			'cta'     => get_post_meta( $p->ID, '_maki_cta', true ) ?: 'Quiero esta oferta',
			'wa_text' => get_post_meta( $p->ID, '_maki_wa_text', true ) ?: ( 'Hola María Cristina (MAKITRAVEL), me interesa la promoción: ' . get_the_title( $p->ID ) ),
		];
	}
	return $out;
}

function maki_get_active_popup_flyer() {
	$posts = get_posts( [
		'post_type'      => 'maki_flyer',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'meta_query'     => [
			[ 'key' => '_maki_active', 'value' => '1' ],
			[ 'key' => '_maki_show_popup', 'value' => '1' ],
		],
	] );
	if ( empty( $posts ) ) {
		return null;
	}
	$p   = $posts[0];
	$img = get_the_post_thumbnail_url( $p->ID, 'medium_large' );
	if ( ! $img ) {
		return null;
	}
	return [
		'id'      => $p->ID,
		'title'   => get_the_title( $p->ID ),
		'image'   => $img,
		'cta'     => get_post_meta( $p->ID, '_maki_cta', true ) ?: 'Quiero esta promoción',
		'wa_text' => get_post_meta( $p->ID, '_maki_wa_text', true ) ?: ( 'Hola María Cristina (MAKITRAVEL), vi el popup promocional "' . get_the_title( $p->ID ) . '" y quiero cotizar.' ),
	];
}

/**
 * 4. Full Metrics & Quotes Admin Panel (Accessible to Editor "makitravel" & SuperAdmin!)
 */
add_action( 'admin_menu', function () {
	add_menu_page(
		'Métricas y Cotizaciones MAKITRAVEL',
		'Métricas y Cotizaciones',
		'edit_pages',
		'maki-metrics',
		'maki_render_metrics_page',
		'dashicons-chart-bar',
		3
	);
} );

function maki_render_metrics_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'No tienes permisos para ver esta sección.' );
	}
	global $wpdb;
	$t_ev = $wpdb->prefix . 'maki_events';
	$t_q  = $wpdb->prefix . 'maki_quotes';

	$views_today = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_ev} WHERE event_type='pageview' AND DATE(created_at)=CURDATE()" );
	$views_30d   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_ev} WHERE event_type='pageview' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)" );
	$wa_30d      = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_ev} WHERE event_type='whatsapp_click' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)" );
	$flyer_30d   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_ev} WHERE event_type='flyer_click' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)" );
	$quotes_all  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_q}" );
	$conv_rate   = $views_30d > 0 ? round( ( ( $wa_30d + $quotes_all ) / $views_30d ) * 100, 1 ) : 0;

	$daily = $wpdb->get_results( "SELECT DATE(created_at) as d, SUM(event_type='pageview') as views, SUM(event_type='whatsapp_click') as wa FROM {$t_ev} WHERE created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) GROUP BY DATE(created_at) ORDER BY d ASC" );
	$top_pages = $wpdb->get_results( "SELECT page_path, COUNT(*) as c FROM {$t_ev} WHERE event_type='pageview' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY page_path ORDER BY c DESC LIMIT 8" );
	$top_dests = $wpdb->get_results( "SELECT destination, COUNT(*) as c FROM {$t_q} GROUP BY destination ORDER BY c DESC LIMIT 6" );
	$quotes    = $wpdb->get_results( "SELECT * FROM {$t_q} ORDER BY created_at DESC LIMIT 25" );

	$max_v = 1;
	foreach ( $daily as $row ) {
		if ( (int) $row->views > $max_v ) {
			$max_v = (int) $row->views;
		}
	}
	?>
	<div class="wrap" style="max-width:1280px;">
		<h1 style="font-weight:800;color:#041e30;margin-bottom:6px;">Panel de Métricas y Cotizaciones — MAKITRAVEL</h1>
		<p style="color:#435765;margin-bottom:20px;">Seguimiento completo en tiempo real de visitas, clics a WhatsApp, rendimiento de flyers promocionales y solicitudes de cotización.</p>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin-bottom:24px;">
			<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:18px;border-top:4px solid #041e30;">
				<div style="font-size:12px;font-weight:700;color:#526775;text-transform:uppercase;">Visitas Hoy</div>
				<div style="font-size:32px;font-weight:800;color:#041e30;margin-top:4px;"><?php echo intval( $views_today ); ?></div>
			</div>
			<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:18px;border-top:4px solid #007a8c;">
				<div style="font-size:12px;font-weight:700;color:#526775;text-transform:uppercase;">Visitas (30 días)</div>
				<div style="font-size:32px;font-weight:800;color:#041e30;margin-top:4px;"><?php echo intval( $views_30d ); ?></div>
			</div>
			<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:18px;border-top:4px solid #1e9e52;">
				<div style="font-size:12px;font-weight:700;color:#526775;text-transform:uppercase;">Clics a WhatsApp</div>
				<div style="font-size:32px;font-weight:800;color:#1e9e52;margin-top:4px;"><?php echo intval( $wa_30d ); ?></div>
			</div>
			<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:18px;border-top:4px solid #14efff;">
				<div style="font-size:12px;font-weight:700;color:#526775;text-transform:uppercase;">Cotizaciones Form</div>
				<div style="font-size:32px;font-weight:800;color:#041e30;margin-top:4px;"><?php echo intval( $quotes_all ); ?></div>
			</div>
			<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:18px;border-top:4px solid #f59e0b;">
				<div style="font-size:12px;font-weight:700;color:#526775;text-transform:uppercase;">Clics en Flyers</div>
				<div style="font-size:32px;font-weight:800;color:#041e30;margin-top:4px;"><?php echo intval( $flyer_30d ); ?></div>
			</div>
			<div style="background:#041e30;color:#fff;border-radius:14px;padding:18px;">
				<div style="font-size:12px;font-weight:700;color:#14efff;text-transform:uppercase;">Tasa Conversión</div>
				<div style="font-size:32px;font-weight:800;color:#14efff;margin-top:4px;"><?php echo esc_html( $conv_rate ); ?>%</div>
			</div>
		</div>

		<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:20px;margin-bottom:24px;">
			<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:20px;">
				<h2 style="margin-top:0;color:#041e30;">Actividad últimos 14 días (Visitas vs WhatsApp)</h2>
				<?php if ( empty( $daily ) ) : ?>
					<p style="color:#526775;">Aún se están registrando las primeras visitas. Cada visitante nuevo aparecerá aquí automáticamente.</p>
				<?php else : ?>
					<div style="display:flex;align-items:flex-end;gap:10px;height:180px;padding-top:20px;border-bottom:1px solid #dcecef;">
						<?php foreach ( $daily as $row ) :
							$h = max( 8, (int) round( ( (int) $row->views / $max_v ) * 140 ) );
							?>
							<div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;">
								<span style="font-size:11px;font-weight:700;color:#041e30;"><?php echo intval( $row->views ); ?></span>
								<div style="width:100%;max-width:34px;height:<?php echo $h; ?>px;background:linear-gradient(180deg,#14efff,#007a8c);border-radius:6px 6px 0 0;" title="<?php echo esc_attr( $row->d . ': ' . $row->views . ' visitas, ' . $row->wa . ' WhatsApp' ); ?>"></div>
								<span style="font-size:10px;color:#526775;"><?php echo esc_html( substr( $row->d, 5 ) ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:20px;">
				<h2 style="margin-top:0;color:#041e30;">Páginas y Guías Más Visitadas</h2>
				<?php if ( empty( $top_pages ) ) : ?>
					<p style="color:#526775;">Sin datos todavía.</p>
				<?php else : ?>
					<table class="widefat striped">
						<thead><tr><th>Ruta</th><th>Visitas</th></tr></thead>
						<tbody>
							<?php foreach ( $top_pages as $tp ) : ?>
								<tr><td><code><?php echo esc_html( $tp->page_path ); ?></code></td><td><strong><?php echo intval( $tp->c ); ?></strong></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>

		<div style="background:#fff;border:1px solid #dcecef;border-radius:14px;padding:20px;">
			<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
				<h2 style="margin:0;color:#041e30;">Últimas Cotizaciones Recibidas</h2>
				<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=maki_flyer' ) ); ?>" class="button button-primary">+ Subir Nuevo Flyer / Popup</a>
			</div>
			<?php if ( empty( $quotes ) ) : ?>
				<p style="color:#526775;">Cuando un cliente envíe el formulario de cotización en la web, aparecerá aquí con su número de radicado y botón para responder por WhatsApp.</p>
			<?php else : ?>
				<table class="widefat striped">
					<thead>
						<tr>
							<th>Radicado</th><th>Fecha</th><th>Cliente</th><th>Destino</th><th>Fechas Viaje</th><th>Servicios</th><th>Pago</th><th>Acción</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $quotes as $q ) :
							$clean_phone = preg_replace( '/[^0-9]/', '', $q->client_phone );
							if ( strlen( $clean_phone ) === 10 ) {
								$clean_phone = '57' . $clean_phone;
							}
							?>
							<tr>
								<td><strong><?php echo esc_html( $q->radicado ); ?></strong></td>
								<td><?php echo esc_html( substr( $q->created_at, 0, 16 ) ); ?></td>
								<td><?php echo esc_html( $q->client_name ); ?><br/><small><?php echo esc_html( $q->client_phone ); ?></small></td>
								<td><?php echo esc_html( $q->destination ); ?><br/><small><?php echo esc_html( $q->travelers ); ?></small></td>
								<td><?php echo esc_html( $q->start_date . ' → ' . $q->end_date ); ?></td>
								<td><small><?php echo esc_html( $q->inclusions ); ?></small></td>
								<td><small><?php echo esc_html( $q->pay_method ); ?></small></td>
								<td>
									<?php if ( $clean_phone ) : ?>
										<a class="button button-small" target="_blank" href="https://wa.me/<?php echo esc_attr( $clean_phone ); ?>?text=<?php echo rawurlencode( 'Hola ' . $q->client_name . ', soy María Cristina de MAKITRAVEL. Recibí tu cotización ' . $q->radicado . ' para ' . $q->destination . '.' ); ?>">WhatsApp</a>
									<?php else : ?>
										<span>Vía WA</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * 5. REST Endpoints: Track Event, Save Quote, and Authenticated One-Shot Seeder
 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'makitravel/v1', '/track', [
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $req ) {
			global $wpdb;
			$data = $req->get_json_params();
			if ( ! is_array( $data ) ) {
				$data = json_decode( $req->get_body(), true ) ?: [];
			}
			$type = sanitize_key( $data['event_type'] ?? 'pageview' );
			if ( ! in_array( $type, [ 'pageview', 'whatsapp_click', 'flyer_click' ], true ) ) {
				$type = 'pageview';
			}
			$wpdb->insert( $wpdb->prefix . 'maki_events', [
				'event_type'  => $type,
				'event_label' => sanitize_text_field( substr( (string) ( $data['event_label'] ?? '' ), 0, 180 ) ),
				'page_path'   => sanitize_text_field( substr( (string) ( $data['page_path'] ?? '/' ), 0, 240 ) ),
				'page_title'  => sanitize_text_field( substr( (string) ( $data['page_title'] ?? '' ), 0, 240 ) ),
				'referrer'    => sanitize_text_field( substr( (string) ( $data['referrer'] ?? '' ), 0, 240 ) ),
				'created_at'  => current_time( 'mysql' ),
			] );
			return new WP_REST_Response( [ 'ok' => true ], 200 );
		},
	] );

	register_rest_route( 'makitravel/v1', '/quote', [
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $req ) {
			global $wpdb;
			$d   = $req->get_json_params() ?: [];
			$rad = 'MK-' . gmdate( 'Ymd' ) . '-' . strtoupper( substr( wp_generate_password( 6, false, false ), 0, 4 ) );
			$incs = is_array( $d['inclusions'] ?? null ) ? implode( ', ', array_map( 'sanitize_text_field', $d['inclusions'] ) ) : '';
			$wpdb->insert( $wpdb->prefix . 'maki_quotes', [
				'radicado'     => $rad,
				'client_name'  => sanitize_text_field( $d['name'] ?? 'Viajero' ),
				'client_phone' => sanitize_text_field( $d['phone'] ?? '' ),
				'destination'  => sanitize_text_field( $d['dest'] ?? '' ),
				'travelers'    => sanitize_text_field( $d['people'] ?? '' ),
				'start_date'   => sanitize_text_field( $d['start_date'] ?? '' ),
				'end_date'     => sanitize_text_field( $d['end_date'] ?? '' ),
				'slot'         => sanitize_text_field( $d['slot'] ?? '' ),
				'pay_method'   => sanitize_text_field( $d['pay'] ?? '' ),
				'inclusions'   => $incs,
				'notes'        => sanitize_textarea_field( $d['notes'] ?? '' ),
				'created_at'   => current_time( 'mysql' ),
			] );
			return new WP_REST_Response( [ 'ok' => true, 'radicado' => $rad ], 200 );
		},
	] );

	register_rest_route( 'makitravel/v1', '/seed', [
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'maki_studio_run_seeder',
	] );

	register_rest_route( 'makitravel/v1', '/upsert-pillar', [
		'methods'             => 'POST',
		'permission_callback' => function () {
			return current_user_can( 'manage_options' );
		},
		'callback'            => 'maki_studio_upsert_pillar',
	] );
} );

function maki_studio_upsert_pillar( WP_REST_Request $req ) {
	$d = $req->get_json_params() ?: [];
	$slug = sanitize_title( $d['slug'] ?? '' );
	$title = sanitize_text_field( $d['title'] ?? '' );
	$content = (string) ( $d['content'] ?? '' );
	if ( ! $slug || ! $title || ! $content ) {
		return new WP_REST_Response( [ 'ok' => false, 'error' => 'Missing slug/title/content' ], 400 );
	}
	$cat_name = sanitize_text_field( $d['category'] ?? 'Destinos y Vacaciones' );
	$cat_term = term_exists( $cat_name, 'category' );
	if ( ! $cat_term ) {
		$cat_term = wp_insert_term( $cat_name, 'category' );
	}
	$cat_id = is_array( $cat_term ) ? (int) $cat_term['term_id'] : (int) $cat_term;

	// Disable KSES briefly for authenticated SuperAdmin pillar HTML (tables, SVG charts, CRO calc, details)
	kses_remove_filters();
	$existing_posts = get_posts( [
		'name'           => $slug,
		'post_type'      => 'post',
		'post_status'    => 'any',
		'posts_per_page' => 1,
	] );
	$existing = ! empty( $existing_posts ) ? $existing_posts[0] : null;
	$now_local = current_time( 'mysql' );
	$now_gmt   = current_time( 'mysql', true );
	$post_args = [
		'post_type'     => 'post',
		'post_name'     => $slug,
		'post_title'    => $title,
		'post_excerpt'  => sanitize_text_field( $d['excerpt'] ?? $d['meta_desc'] ?? '' ),
		'post_content'  => $content,
		'post_status'   => 'publish',
		'post_category' => [ $cat_id ],
		'post_date'     => $now_local,
		'post_date_gmt' => $now_gmt,
		'edit_date'     => true,
	];
	if ( $existing ) {
		$post_args['ID'] = $existing->ID;
		$pid = wp_update_post( $post_args );
	} else {
		$pid = wp_insert_post( $post_args );
	}
	kses_init_filters();

	if ( ! $pid || is_wp_error( $pid ) ) {
		return new WP_REST_Response( [ 'ok' => false, 'error' => 'Post save failed' ], 500 );
	}

	$hero_base = sanitize_text_field( $d['hero_base'] ?? '' );
	if ( $hero_base ) {
		$img_path = get_template_directory() . '/assets/img/blog/' . $hero_base . '.webp';
		$att_id   = maki_studio_import_local_image( $img_path, $title, sanitize_text_field( $d['hero_alt'] ?? $title ) );
		if ( $att_id ) {
			set_post_thumbnail( $pid, $att_id );
		}
		update_post_meta( $pid, '_maki_hero_base', $hero_base );
	}

	update_post_meta( $pid, '_maki_is_pillar', '1' );
	update_post_meta( $pid, '_maki_eyebrow', sanitize_text_field( $d['eyebrow'] ?? '' ) );
	update_post_meta( $pid, '_maki_meta_title', sanitize_text_field( $d['meta_title'] ?? '' ) );
	update_post_meta( $pid, '_maki_meta_desc', sanitize_text_field( $d['meta_desc'] ?? '' ) );
	update_post_meta( $pid, '_maki_focus_kw', sanitize_text_field( $d['keyword'] ?? '' ) );
	update_post_meta( $pid, 'rank_math_title', sanitize_text_field( $d['meta_title'] ?? '' ) );
	update_post_meta( $pid, 'rank_math_description', sanitize_text_field( $d['meta_desc'] ?? '' ) );
	update_post_meta( $pid, 'rank_math_focus_keyword', sanitize_text_field( $d['keyword'] ?? '' ) );

	if ( ! empty( $d['offers'] ) ) {
		update_post_meta( $pid, '_maki_offers_json', wp_json_encode( $d['offers'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
	}
	if ( ! empty( $d['howto'] ) ) {
		update_post_meta( $pid, '_maki_howto_json', wp_json_encode( $d['howto'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
	}
	if ( ! empty( $d['faqs'] ) ) {
		update_post_meta( $pid, '_maki_faq_json', wp_json_encode( $d['faqs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
	}

	return new WP_REST_Response( [
		'ok'  => true,
		'id'  => (int) $pid,
		'url' => get_permalink( $pid ),
	], 200 );
}

function maki_studio_import_local_image( $file_path, $title, $alt = '' ) {
	if ( ! file_exists( $file_path ) ) {
		return 0;
	}
	$existing = get_posts( [
		'post_type'      => 'attachment',
		'title'          => $title,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	] );
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload_dir = wp_upload_dir();
	$filename   = wp_unique_filename( $upload_dir['path'], basename( $file_path ) );
	$dest       = trailingslashit( $upload_dir['path'] ) . $filename;
	copy( $file_path, $dest );

	$filetype   = wp_check_filetype( $filename, null );
	$attachment = [
		'post_mime_type' => $filetype['type'] ?: 'image/webp',
		'post_title'     => $title,
		'post_content'   => '',
		'post_status'    => 'inherit',
	];
	$attach_id = wp_insert_attachment( $attachment, $dest );
	if ( ! is_wp_error( $attach_id ) ) {
		$meta = wp_generate_attachment_metadata( $attach_id, $dest );
		wp_update_attachment_metadata( $attach_id, $meta );
		update_post_meta( $attach_id, '_wp_attachment_image_alt', $alt ?: $title );
		return (int) $attach_id;
	}
	return 0;
}

function maki_studio_run_seeder( WP_REST_Request $req ) {
	$token_file = MAKI_STUDIO_DIR . 'data/seed-token.txt';
	if ( ! file_exists( $token_file ) ) {
		return new WP_REST_Response( [ 'error' => 'Seeder already completed or disabled.' ], 403 );
	}
	$expected = trim( file_get_contents( $token_file ) );
	$provided = (string) $req->get_header( 'X-Maki-Seed-Token' );
	if ( ! $expected || ! hash_equals( $expected, $provided ) ) {
		return new WP_REST_Response( [ 'error' => 'Unauthorized' ], 401 );
	}

	maki_studio_install_tables();
	$body = $req->get_json_params() ?: [];

	// 1. Basic WordPress settings
	update_option( 'blogname', 'MAKITRAVEL' );
	update_option( 'blogdescription', 'Seguridad y Confianza al Viajar' );
	update_option( 'timezone_string', 'America/Bogota' );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'default_comment_status', 'closed' );

	// 2. Create Editor User for Client (María Cristina -> user: makitravel)
	$editor_user  = sanitize_user( $body['editor_user'] ?? 'makitravel' );
	$editor_email = sanitize_email( $body['editor_email'] ?? 'makitravelc@gmail.com' );
	$editor_pass  = (string) ( $body['editor_pass'] ?? '' );
	$u = get_user_by( 'login', $editor_user );
	if ( ! $u && $editor_pass ) {
		$uid = wp_insert_user( [
			'user_login'   => $editor_user,
			'user_email'   => $editor_email,
			'user_pass'    => $editor_pass,
			'display_name' => 'María Cristina (MAKITRAVEL)',
			'first_name'   => 'María Cristina',
			'role'         => 'editor',
		] );
	} elseif ( $u && $editor_pass ) {
		wp_set_password( $editor_pass, $u->ID );
		wp_update_user( [ 'ID' => $u->ID, 'display_name' => 'María Cristina (MAKITRAVEL)', 'role' => 'editor' ] );
	}

	// 3. Remove default Hello World & Sample Page
	foreach ( [ 'hello-world', 'hola-mundo' ] as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $p ) {
			wp_delete_post( $p->ID, true );
		}
	}
	foreach ( [ 'sample-page', 'pagina-de-ejemplo' ] as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $p ) {
			wp_delete_post( $p->ID, true );
		}
	}

	// 4. Create Inicio & Blog pages
	$upsert_page = function ( $slug, $title, $content = '' ) {
		$p = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $p ) {
			wp_update_post( [ 'ID' => $p->ID, 'post_title' => $title, 'post_content' => $content, 'post_status' => 'publish' ] );
			return $p->ID;
		}
		return wp_insert_post( [
			'post_type'    => 'page',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
			'post_status'  => 'publish',
		] );
	};

	$home_id = $upsert_page( 'inicio', 'Inicio — MAKITRAVEL', '' );
	$blog_id = $upsert_page( 'blog', 'Blog de Viajes Seguros', '' );
	update_option( 'maki_home_page_id', $home_id );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $blog_id );

	// 5. Legal Pages (Colombia: Ley 1581/2012, Ley 1480/2011, Ley 2300/2023, Ley 679/2001)
	$legal_file = MAKI_STUDIO_DIR . 'data/legal-pages.json';
	$legal_count = 0;
	if ( file_exists( $legal_file ) ) {
		$legals = json_decode( file_get_contents( $legal_file ), true ) ?: [];
		foreach ( $legals as $lp ) {
			$upsert_page( $lp['slug'], $lp['title'], $lp['content'] );
			$legal_count++;
		}
	}

	// 6. Seed 10 SEO Pillar Articles + Semantic 1:1 WebP Featured Images + Rank Math Meta
	$theme_img_dir = get_template_directory() . '/assets/img';
	$articles_file = MAKI_STUDIO_DIR . 'data/articles.json';
	$posts_created = 0;
	if ( file_exists( $articles_file ) ) {
		$articles = json_decode( file_get_contents( $articles_file ), true ) ?: [];
		foreach ( $articles as $idx => $art ) {
			$cat_term = term_exists( $art['category'], 'category' );
			if ( ! $cat_term ) {
				$cat_term = wp_insert_term( $art['category'], 'category' );
			}
			$cat_id = is_array( $cat_term ) ? (int) $cat_term['term_id'] : (int) $cat_term;

			$existing = get_page_by_path( $art['slug'], OBJECT, 'post' );
			$post_args = [
				'post_type'     => 'post',
				'post_name'     => $art['slug'],
				'post_title'    => $art['title'],
				'post_excerpt'  => $art['excerpt'],
				'post_content'  => $art['content'],
				'post_status'   => 'publish',
				'post_category' => [ $cat_id ],
				'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 10 - $idx ) . ' days' ) ),
			];
			if ( $existing ) {
				$post_args['ID'] = $existing->ID;
				$pid = wp_update_post( $post_args );
			} else {
				$pid = wp_insert_post( $post_args );
			}

			if ( $pid && ! is_wp_error( $pid ) ) {
				$img_path = $theme_img_dir . '/blog/' . $art['image'] . '.webp';
				$att_id   = maki_studio_import_local_image( $img_path, $art['title'], $art['title'] );
				if ( $att_id ) {
					set_post_thumbnail( $pid, $att_id );
				}
				update_post_meta( $pid, 'rank_math_focus_keyword', $art['keyword'] );
				update_post_meta( $pid, 'rank_math_title', $art['seo_title'] );
				update_post_meta( $pid, 'rank_math_description', $art['seo_desc'] );
				$posts_created++;
			}
		}
	}

	// 7. Seed 1 Sample Active Flyer (Section + Popup)
	$flyers = get_posts( [ 'post_type' => 'maki_flyer', 'posts_per_page' => 1 ] );
	if ( empty( $flyers ) ) {
		$fid = wp_insert_post( [
			'post_type'   => 'maki_flyer',
			'post_title'  => 'Reserva con 35% OFF · Cuotas sin intereses ni manejo',
			'post_status' => 'publish',
		] );
		if ( $fid && ! is_wp_error( $fid ) ) {
			$att_id = maki_studio_import_local_image( $theme_img_dir . '/flyer-promo-35.webp', 'Flyer Promocional 35% OFF MAKITRAVEL', 'Promoción MAKITRAVEL 35% OFF y cuotas sin intereses' );
			if ( $att_id ) {
				set_post_thumbnail( $fid, $att_id );
			}
			update_post_meta( $fid, '_maki_active', '1' );
			update_post_meta( $fid, '_maki_show_section', '1' );
			update_post_meta( $fid, '_maki_show_popup', '1' );
			update_post_meta( $fid, '_maki_cta', 'Quiero reservar con 35% OFF' );
			update_post_meta( $fid, '_maki_wa_text', 'Hola María Cristina (MAKITRAVEL), vi el flyer de 35% OFF y cuotas sin intereses en la web y quiero cotizar mi viaje.' );
		}
	}

	// 8. Sync POWERCode Admin Branding if active
	$pc_opts = get_option( 'powercode_settings', [] );
	if ( is_array( $pc_opts ) ) {
		$logo_id = maki_studio_import_local_image( $theme_img_dir . '/logo-makitravel.png', 'Logo MAKITRAVEL', 'MAKITRAVEL' );
		$logo_url = $logo_id ? wp_get_attachment_url( $logo_id ) : ( get_template_directory_uri() . '/assets/img/logo-makitravel.png' );
		$pc_opts['brand_name']    = 'MAKITRAVEL';
		$pc_opts['primary_color'] = '#007A8C';
		$pc_opts['accent_color']  = '#14EFFF';
		$pc_opts['login_logo']    = $logo_url;
		update_option( 'powercode_settings', $pc_opts );
	}

	// Flush rewrites & disable one-shot seed token for security
	flush_rewrite_rules( true );
	@unlink( $token_file );

	return new WP_REST_Response( [
		'ok'            => true,
		'home_id'       => $home_id,
		'blog_id'       => $blog_id,
		'legal_pages'   => $legal_count,
		'blog_posts'    => $posts_created,
		'editor_user'   => $editor_user,
	], 200 );
}


/**
 * 6. Native POWERCode Admin SaaS Design Tokens Sync (MAKITRAVEL Brand Identity)
 *    Uses official PowerCode_Settings tokens without overriding POWERCode's native SaaS UI.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'maki_pc_tokens_v4' ) === '1' ) {
		return;
	}
	$img_uri = get_template_directory_uri() . '/assets/img';
	$cur     = get_option( 'powercode_settings', [] );
	if ( ! is_array( $cur ) ) {
		$cur = [];
	}
	$tokens = [
		'brand_name'              => 'MAKITRAVEL',
		'custom_logo_url'         => $img_uri . '/logo-makitravel-light.webp?v=hq2',
		'custom_logo_dark_url'    => $img_uri . '/logo-makitravel-dark.webp?v=hq2',
		'favicon_url'             => $img_uri . '/favicon.png',
		'auto_sync_website_brand' => 0,
		'white_label_enabled'     => 1,
		'footer_text'             => 'Panel Administrativo <strong>MAKITRAVEL</strong> · Desarrollado por <strong>NAIBAF STUDIOS</strong>',
		'theme_mode'              => 'hybrid',
		'primary_color'           => '#007A8C',
		'secondary_color'         => '#041E30',
		'accent_color'            => '#14EFFF',
		'sidebar_bg'              => '#041E30',
		'sidebar_text'            => '#B8D4E0',
		'sidebar_active_bg'       => '#007A8C',
		'sidebar_active_text'     => '#FFFFFF',
		'sidebar_sub_bg'          => '#021428',
		'topbar_bg'               => '#021428',
		'topbar_text'             => '#F1F9FB',
		'main_bg'                 => '#F6FAFB',
		'card_bg'                 => '#FFFFFF',
		'card_border'             => '#DCECEF',
		'border_radius'           => 12,
		'sidebar_density'         => 'normal',
		'text_heading_color'      => '#041E30',
		'text_body_color'         => '#334E5E',
		'text_muted_color'        => '#627785',
		'link_color'              => '#007A8C',
		'input_bg'                => '#FFFFFF',
		'input_text'              => '#041E30',
		'input_border'            => '#C9E1E6',
		'input_focus'             => '#007A8C',
		'pc_admin_enabled'        => 1,
		'pc_admin_slug'           => 'pc-admin',
		'login_welcome_msg'       => 'Panel de Control · MAKITRAVEL',
		'login_logo_url'          => $img_uri . '/logo-makitravel-light.webp?v=hq2',
		'login_bg_color'          => '#041E30',
		'login_card_bg'           => '#072B42',
		'roles_matrix'            => [
			'editor' => [
				'dashboard'          => [ 'view' => 1 ],
				'posts'              => [ 'view' => 1, 'create' => 1, 'edit' => 1, 'delete' => 1 ],
				'pages'              => [ 'view' => 1, 'create' => 1, 'edit' => 1, 'delete' => 0 ],
				'media'              => [ 'view' => 1, 'create' => 1, 'delete' => 1 ],
				'comments'           => [ 'view' => 0, 'edit' => 0, 'delete' => 0 ],
				'appearance'         => [ 'view' => 0, 'manage' => 0 ],
				'plugins'            => [ 'view' => 0, 'manage' => 0 ],
				'users'              => [ 'view' => 0, 'create' => 0, 'edit' => 0, 'delete' => 0 ],
				'tools'              => [ 'view' => 0, 'manage' => 0 ],
				'settings'           => [ 'view' => 0, 'manage' => 0 ],
				'powercode_settings' => [ 'view' => 0, 'manage' => 0 ],
			],
		],
	];
	update_option( 'powercode_settings', array_merge( $cur, $tokens ) );
	foreach ( [ 'administrator', 'editor' ] as $rname ) {
		$r = get_role( $rname );
		if ( $r ) {
			$r->add_cap( 'powercode_access_panel' );
			$r->add_cap( 'powercode_view_analytics' );
		}
	}
	update_option( 'maki_pc_tokens_v4', '1' );
}, 20 );

/**
 * Keep Editor sidebar 100% white-label (hide Hostinger hosting menu from non-admins)
 */
add_action( 'admin_menu', function () {
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}
	remove_menu_page( 'hostinger' );
	remove_menu_page( 'hostinger-get-onboarding' );
}, 99999 );

/**
 * 7. Custom MAKITRAVEL Visual Editor Block Patterns (1-click article building for María Cristina)
 */
add_action( 'init', function () {
	if ( ! function_exists( 'register_block_pattern_category' ) || ! function_exists( 'register_block_pattern' ) ) {
		return;
	}
	register_block_pattern_category( 'makitravel-patterns', [
		'label' => 'MAKITRAVEL · Bloques Rápidos de Artículo',
	] );

	register_block_pattern( 'makitravel/tip-callout', [
		'title'       => 'Caja de Tip del Experto MAKITRAVEL',
		'categories'  => [ 'makitravel-patterns' ],
		'description' => 'Bloque destacado con borde turquesa ideal para consejos y resúmenes rápidos.',
		'content'     => '<!-- wp:html --><div class="maki-callout-box"><strong>Tip de María Cristina (MAKITRAVEL):</strong> Escribe aquí tu recomendación clave sobre vuelos, hoteles, equipaje o mejor temporada para este destino.</div><!-- /wp:html -->',
	] );

	register_block_pattern( 'makitravel/cta-whatsapp', [
		'title'       => 'Caja Promocional 35% OFF + Botón WhatsApp',
		'categories'  => [ 'makitravel-patterns' ],
		'description' => 'Llamado a la acción de alta conversión para insertar dentro o al final de cualquier artículo.',
		'content'     => '<!-- wp:html --><div class="maki-article-cta"><h2>¿Te gustaría cotizar este destino con 35% OFF y cuotas sin intereses?</h2><p>Escríbenos por WhatsApp para recibir tu Consulta Gratuita personalizada con vuelos, hotel, equipaje y asistencia médica incluidos.</p><p><a class="btn btn-wa" href="https://wa.me/573114941373?text=Hola%20Mar%C3%ADa%20Cristina%20(MAKITRAVEL)%2C%20quiero%20cotizar%20este%20destino" target="_blank" rel="noopener noreferrer">Solicitar Consulta Gratuita por WhatsApp</a></p></div><!-- /wp:html -->',
	] );

	register_block_pattern( 'makitravel/faq-item', [
		'title'       => 'Pregunta Frecuente Desplegable (FAQ)',
		'categories'  => [ 'makitravel-patterns' ],
		'description' => 'Acordeón limpio optimizado para SEO en artículos del blog.',
		'content'     => '<!-- wp:html --><details><summary>¿Escribe aquí la pregunta frecuente del viajero?</summary><p>Escribe aquí la respuesta clara y amigable que transmite seguridad al cliente.</p></details><!-- /wp:html -->',
	] );
} );

/**
 * Keep Front Page 100% PageSpeed by loading Spectra assets only on inner posts/pages
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_front_page() ) {
		wp_dequeue_style( 'uagb-block-css' );
		wp_dequeue_style( 'uagb-style' );
		wp_dequeue_script( 'uagb-script' );
	}
}, 999 );

/**
 * Integración nativa con POWERCode Admin Panel de Control (Rol Editor + Admin)
 * Expone Flyers y Popups + Cotizaciones directamente en el Dashboard del cliente.
 */
add_filter( 'powercode_panel_quick_links', function ( $links ) {
	if ( current_user_can( 'edit_pages' ) ) {
		array_unshift(
			$links,
			[
				'label' => 'Flyers y Popups',
				'url'   => admin_url( 'edit.php?post_type=maki_flyer' ),
				'icon'  => 'image',
			],
			[
				'label' => 'Subir Nuevo Flyer',
				'url'   => admin_url( 'post-new.php?post_type=maki_flyer' ),
				'icon'  => 'plus',
			],
			[
				'label' => 'Cotizaciones MAKITRAVEL',
				'url'   => admin_url( 'admin.php?page=makitravel-metrics' ),
				'icon'  => 'chart',
			]
		);
	}
	return $links;
} );

add_filter( 'powercode_panel_hero_actions', function ( $actions ) {
	if ( current_user_can( 'edit_pages' ) ) {
		$actions[] = [
			'label' => 'Subir Nuevo Flyer',
			'url'   => admin_url( 'post-new.php?post_type=maki_flyer' ),
			'icon'  => 'image',
			'class' => 'pcx-btn pcx-btn-soft',
		];
	}
	return $actions;
} );

add_filter( 'powercode_panel_next_steps', function ( $steps ) {
	if ( current_user_can( 'edit_pages' ) ) {
		array_unshift(
			$steps,
			[
				'title' => 'Gestionar Flyers y Promociones',
				'desc'  => 'Sube nuevos anuncios que aparecen en Inicio y en las 15 páginas de destinos.',
				'url'   => admin_url( 'edit.php?post_type=maki_flyer' ),
				'icon'  => 'image',
				'color' => 'is-gold',
			],
			[
				'title' => 'Ver Cotizaciones y Clics WhatsApp',
				'desc'  => 'Revisa tus solicitudes con radicado y clics en flyers.',
				'url'   => admin_url( 'admin.php?page=makitravel-metrics' ),
				'icon'  => 'chart',
				'color' => 'is-sky',
			]
		);
	}
	return $steps;
} );

