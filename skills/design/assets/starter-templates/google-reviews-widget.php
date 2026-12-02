<?php
/**
 * Módulo Nativo de Reseñas de Google ("Opiniones · powered by Google")
 *
 * Características:
 * 1. Conecta directamente con Google Places API (Place Details) usando `brand_google_place_id` + `brand_google_api_key`.
 * 2. Almacena las reseñas reales en caché transient de 12 horas para carga instantánea sin consumir cuota en cada visita.
 * 3. Agrega página de configuración en WP-Admin -> Ajustes -> Reseñas de Google (Place ID, API Key y Reseñas verificadas).
 * 4. Shortcode: `[brand_google_reviews accent="#0c3c78" btn_color="#f59e0b"]`
 * 5. Incluye enlaces reales a Google Maps para "Añadir opinión" (`writereview?placeid=...`) y "Todas las opiniones".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra ajustes de Google Reviews en WP-Admin -> Ajustes
 */
add_action( 'admin_menu', function () {
	add_options_page(
		'Reseñas de Google',
		'Reseñas de Google',
		'manage_options',
		'brand-google-reviews',
		'brand_google_reviews_settings_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'brand_google_reviews_group', 'brand_google_place_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'brand_google_reviews_group', 'brand_google_api_key', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'brand_google_reviews_group', 'brand_google_maps_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
	register_setting( 'brand_google_reviews_group', 'brand_google_reviews_cache_clear' );
} );

function brand_google_reviews_settings_page() {
	if ( isset( $_GET['settings-updated'] ) ) {
		delete_transient( 'brand_google_reviews_data' );
	}
	?>
	<div class="wrap">
		<h1>Conexión de Reseñas de Google (Google Business Profile)</h1>
		<p>Ingresa el <strong>Place ID</strong> y la <strong>Google Places API Key</strong> del negocio para sincronizar automáticamente las calificaciones y opiniones reales de Google Maps.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'brand_google_reviews_group' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="brand_google_place_id">Google Place ID</label></th>
					<td>
						<input type="text" id="brand_google_place_id" name="brand_google_place_id" value="<?php echo esc_attr( get_option( 'brand_google_place_id', '' ) ); ?>" class="regular-text" placeholder="Ej: ChIJN1t_tDeuEmsRUsoyG83frY4" />
						<p class="description">Permite generar el enlace directo a <em>"Añadir opinión"</em> y consultar la ficha oficial.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="brand_google_api_key">Google Places API Key</label></th>
					<td>
						<input type="password" id="brand_google_api_key" name="brand_google_api_key" value="<?php echo esc_attr( get_option( 'brand_google_api_key', '' ) ); ?>" class="regular-text" />
						<p class="description">Opcional para desarrollo local. Al guardarse en producción sincroniza automáticamente vía Places API (caché 12h).</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="brand_google_maps_url">URL Ficha Google Maps</label></th>
					<td>
						<input type="url" id="brand_google_maps_url" name="brand_google_maps_url" value="<?php echo esc_attr( get_option( 'brand_google_maps_url', '' ) ); ?>" class="regular-text" placeholder="https://maps.google.com/?cid=..." />
					</td>
				</tr>
			</table>
			<?php submit_button( 'Guardar y Sincronizar Reseñas' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Obtiene reseñas desde Google Places API o desde datos configurados del negocio.
 */
function brand_fetch_google_reviews_data() {
	$cached = get_transient( 'brand_google_reviews_data' );
	if ( false !== $cached && is_array( $cached ) ) {
		return $cached;
	}

	$place_id = trim( (string) get_option( 'brand_google_place_id', '' ) );
	$api_key  = trim( (string) get_option( 'brand_google_api_key', '' ) );
	$maps_url = trim( (string) get_option( 'brand_google_maps_url', '' ) );

	if ( ! empty( $place_id ) && ! empty( $api_key ) ) {
		$endpoint = add_query_arg(
			array(
				'place_id' => $place_id,
				'fields'   => 'name,rating,user_ratings_total,url,reviews',
				'language' => 'es',
				'key'      => $api_key,
			),
			'https://maps.googleapis.com/maps/api/place/details/json'
		);

		$response = wp_remote_get( $endpoint, array( 'timeout' => 8 ) );
		if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
			$body = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( ! empty( $body['result'] ) ) {
				$res    = $body['result'];
				$parsed = array(
					'connected'     => true,
					'rating'        => isset( $res['rating'] ) ? floatval( $res['rating'] ) : 5.0,
					'total'         => isset( $res['user_ratings_total'] ) ? intval( $res['user_ratings_total'] ) : 0,
					'maps_url'      => ! empty( $res['url'] ) ? $res['url'] : $maps_url,
					'write_url'     => 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $place_id ),
					'reviews'       => array(),
				);

				if ( ! empty( $res['reviews'] ) && is_array( $res['reviews'] ) ) {
					foreach ( $res['reviews'] as $rev ) {
						$parsed['reviews'][] = array(
							'author'    => sanitize_text_field( $rev['author_name'] ?? 'Cliente Verificado' ),
							'avatar'    => esc_url_raw( $rev['profile_photo_url'] ?? '' ),
							'rating'    => intval( $rev['rating'] ?? 5 ),
							'date'      => ! empty( $rev['time'] ) ? date_i18n( 'j F Y', intval( $rev['time'] ) ) : sanitize_text_field( $rev['relative_time_description'] ?? '' ),
							'text'      => sanitize_textarea_field( $rev['text'] ?? '' ),
							'color'     => '#E05D34',
						);
					}
				}

				set_transient( 'brand_google_reviews_data', $parsed, 12 * HOUR_IN_SECONDS );
				return $parsed;
			}
		}
	}

	// Filtro para que cada sitio pase sus reseñas reales verificadas de Google si aún no conecta API Key en local
	$local_reviews = apply_filters( 'brand_verified_google_reviews', array() );
	$write_url     = ! empty( $place_id ) ? 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $place_id ) : '#google-review-pending';
	$all_url       = ! empty( $maps_url ) ? $maps_url : ( ! empty( $place_id ) ? 'https://www.google.com/maps/place/?q=place_id:' . rawurlencode( $place_id ) : '#google-maps-pending' );

	return array(
		'connected' => ! empty( $local_reviews ),
		'rating'    => 5.0,
		'total'     => count( $local_reviews ),
		'maps_url'  => $all_url,
		'write_url' => $write_url,
		'reviews'   => $local_reviews,
	);
}

/**
 * Shortcode visual idéntico al estándar "Opiniones · powered by Google"
 * Uso: [brand_google_reviews title="Opiniones" accent="#0c3c78" btn_color="#f59e0b"]
 */
add_shortcode( 'brand_google_reviews', function ( $atts ) {
	$atts = shortcode_atts(
		array(
			'title'     => 'Opiniones',
			'accent'    => '#0c3c78',
			'btn_color' => '#f59e0b',
		),
		$atts,
		'brand_google_reviews'
	);

	$data = brand_fetch_google_reviews_data();
	if ( empty( $data['reviews'] ) ) {
		return '<!-- Conecta Place ID + Google Places API Key o pasa reseñas reales en filtro brand_verified_google_reviews -->';
	}

	$uid         = 'bgr-' . wp_rand( 100, 999 );
	$total_label = intval( $data['total'] ) === 1 ? '1 Opinión' : intval( $data['total'] ) . ' Opiniones';

	ob_start();
	?>
	<div id="<?php echo esc_attr( $uid ); ?>" class="bgr-wrap" style="--bgr-accent:<?php echo esc_attr( $atts['accent'] ); ?>;--bgr-btn:<?php echo esc_attr( $atts['btn_color'] ); ?>;">
		<div class="bgr-head">
			<h2 class="bgr-title"><?php echo esc_html( $atts['title'] ); ?></h2>
			<div class="bgr-stars" role="img" aria-label="<?php echo esc_attr( $data['rating'] ); ?> de 5 estrellas">
				<svg viewBox="0 0 120 24" width="110" height="22" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm24 0l3.09 6.26L46 9.27l-5 4.87 1.18 6.88L36 17.77l-6.18 3.25L31 14.14 26 9.27l6.91-1.01L36 2zm24 0l3.09 6.26L70 9.27l-5 4.87 1.18 6.88L60 17.77l-6.18 3.25L55 14.14 50 9.27l6.91-1.01L60 2zm24 0l3.09 6.26L94 9.27l-5 4.87 1.18 6.88L84 17.77l-6.18 3.25L79 14.14 74 9.27l6.91-1.01L84 2zm24 0l3.09 6.26L118 9.27l-5 4.87 1.18 6.88L108 17.77l-6.18 3.25L103 14.14 98 9.27l6.91-1.01L108 2z"/></svg>
			</div>
			<p class="bgr-count"><?php echo esc_html( $total_label ); ?></p>
			<div class="bgr-powered">
				<span>powered by</span>
				<span class="bgr-google-word">
					<span style="color:#4285F4">G</span><span style="color:#EA4335">o</span><span style="color:#B07D00">o</span><span style="color:#4285F4">g</span><span style="color:#1E7E34">l</span><span style="color:#EA4335">e</span>
				</span>
			</div>
		</div>

		<div class="bgr-carousel-viewport">
			<div class="bgr-track" data-bgr-track>
				<?php foreach ( $data['reviews'] as $rev ) :
					$initial = mb_strtoupper( mb_substr( trim( $rev['author'] ), 0, 1 ) );
					$bg      = ! empty( $rev['color'] ) ? $rev['color'] : '#E05D34';
					$rating  = max( 1, min( 5, intval( $rev['rating'] ) ) );
					$star_w  = $rating * 16;
					?>
					<article class="bgr-card">
						<div class="bgr-card-top">
							<div class="bgr-avatar-wrap">
								<?php if ( ! empty( $rev['avatar'] ) ) : ?>
									<img src="<?php echo esc_url( $rev['avatar'] ); ?>" alt="<?php echo esc_attr( $rev['author'] ); ?>" class="bgr-avatar-img" loading="lazy" decoding="async" width="54" height="54" />
								<?php else : ?>
									<span class="bgr-avatar-initial" style="background:<?php echo esc_attr( $bg ); ?>;"><?php echo esc_html( $initial ); ?></span>
								<?php endif; ?>
							</div>
							<div class="bgr-meta">
								<strong class="bgr-author"><?php echo esc_html( $rev['author'] ); ?></strong>
								<div class="bgr-card-stars" role="img" aria-label="<?php echo esc_attr( $rating ); ?> estrellas">
									<svg viewBox="0 0 <?php echo esc_attr( $rating * 24 ); ?> 24" width="<?php echo esc_attr( $star_w ); ?>" height="16" fill="currentColor" aria-hidden="true"><path d="<?php
										$p = '';
										for ( $s = 0; $s < $rating; $s++ ) {
											$ox = $s * 24;
											$p .= 'M' . ( $ox + 12 ) . ' 2l3.09 6.26L' . ( $ox + 22 ) . ' 9.27l-5 4.87 1.18 6.88L' . ( $ox + 12 ) . ' 17.77l-6.18 3.25L' . ( $ox + 7 ) . ' 14.14 ' . ( $ox + 2 ) . ' 9.27l6.91-1.01L' . ( $ox + 12 ) . ' 2z';
										}
										echo esc_attr( $p );
									?>"/></svg>
								</div>
							</div>
							<time class="bgr-date"><?php echo esc_html( $rev['date'] ); ?></time>
						</div>
						<?php if ( ! empty( $rev['text'] ) ) : ?>
							<p class="bgr-text"><?php echo esc_html( $rev['text'] ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="bgr-nav-row">
			<button type="button" class="bgr-arrow bgr-prev" data-bgr-prev aria-label="Opinión anterior">&lsaquo;</button>
			<button type="button" class="bgr-arrow bgr-next" data-bgr-next aria-label="Siguiente opinión">&rsaquo;</button>
		</div>

		<div class="bgr-actions">
			<a class="bgr-btn-outline" href="<?php echo esc_url( $data['write_url'] ); ?>" target="_blank" rel="noopener">Añadir opinión</a>
			<a class="bgr-btn-solid" href="<?php echo esc_url( $data['maps_url'] ); ?>" target="_blank" rel="noopener">Todas las opiniones</a>
		</div>
	</div>
	<script>
	(function(){
		var root = document.getElementById('<?php echo esc_js( $uid ); ?>');
		if (!root) return;
		var track = root.querySelector('[data-bgr-track]');
		var prev = root.querySelector('[data-bgr-prev]');
		var next = root.querySelector('[data-bgr-next]');
		if (!track) return;

		function step() {
			var card = track.querySelector('.bgr-card');
			return card ? (card.getBoundingClientRect().width + 24) : 360;
		}

		function scrollNext() {
			var maxScroll = track.scrollWidth - track.clientWidth - 12;
			if (track.scrollLeft >= maxScroll) {
				track.scrollTo({ left: 0, behavior: 'smooth' });
			} else {
				track.scrollBy({ left: step(), behavior: 'smooth' });
			}
		}

		function scrollPrev() {
			if (track.scrollLeft <= 12) {
				track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
			} else {
				track.scrollBy({ left: -step(), behavior: 'smooth' });
			}
		}

		var timer = null;
		function startAutoRotate() {
			clearInterval(timer);
			timer = setInterval(scrollNext, 3800);
		}
		function stopAutoRotate() {
			clearInterval(timer);
		}

		if (prev) {
			prev.addEventListener('click', function(){
				stopAutoRotate();
				scrollPrev();
				startAutoRotate();
			});
		}
		if (next) {
			next.addEventListener('click', function(){
				stopAutoRotate();
				scrollNext();
				startAutoRotate();
			});
		}

		// Pausar en interacción manual para permitir lectura cómoda
		root.addEventListener('mouseenter', stopAutoRotate);
		root.addEventListener('mouseleave', startAutoRotate);
		root.addEventListener('touchstart', stopAutoRotate, { passive: true });
		root.addEventListener('touchend', startAutoRotate, { passive: true });

		startAutoRotate();
	})();
	</script>
	<?php
	return ob_get_clean();
} );
