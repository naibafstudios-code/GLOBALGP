<?php
/**
 * Single Blog Post Template (SEO + GEO + Google Imagenes + CRO Pillar Support)
 *
 * @package MAKITRAVEL_Starter
 */
get_header();
while ( have_posts() ) :
	the_post();
	$post_id   = get_the_ID();
	$cats      = get_the_category();
	$cat_name  = ! empty( $cats ) ? $cats[0]->name : 'Guía de Viaje';
	$mins      = maki_reading_time( $post_id );
	$is_pillar = ( get_post_meta( $post_id, '_maki_is_pillar', true ) === '1' );
	$eyebrow   = get_post_meta( $post_id, '_maki_eyebrow', true ) ?: ( $cat_name . ' · ' . intval( $mins ) . ' min de lectura' );
	$wa_msg    = 'Hola María Cristina (MAKITRAVEL), acabo de leer la guía "' . get_the_title() . '" en el blog y quiero solicitar mi Consulta Gratuita con el 35% OFF.';
	?>
<main id="main-content" class="single-post-main<?php echo $is_pillar ? ' single-pillar-main' : ''; ?>">
	<article class="single-article">
		<header class="single-hero">
			<div class="container single-hero-inner">
				<nav class="breadcrumbs" aria-label="Ruta de navegación">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a>
					<span aria-hidden="true">›</span>
					<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a>
					<span aria-hidden="true">›</span>
					<span><?php echo esc_html( $cat_name ); ?></span>
				</nav>
				<span class="brand-kicker brand-kicker--light"><?php echo esc_html( $eyebrow ); ?></span>
				<h1><?php the_title(); ?></h1>
				<div class="single-byline">
					<span>Por <strong>María Cristina · MAKITRAVEL (+20 años de experiencia)</strong></span>
					<span>·</span>
					<time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">Actualizado: <?php echo esc_html( get_the_modified_date( 'j \d\e F, Y' ) ); ?></time>
				</div>
			</div>
			<?php echo brand_render_divider( 'curved-layered', '#ffffff', 'bottom', '#14EFFF', 64 ); ?>
		</header>

		<div class="container single-container<?php echo $is_pillar ? ' single-pillar-container' : ''; ?>">
			<?php if ( ! $is_pillar && has_post_thumbnail() ) : ?>
				<figure class="single-featured-media">
					<?php
					the_post_thumbnail( 'maki-blog-card', [
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'decoding'      => 'sync',
						'alt'           => get_the_title(),
					] );
					?>
				</figure>
			<?php endif; ?>

			<div class="single-content prose">
				<?php the_content(); ?>
			</div>

			<?php if ( ! $is_pillar ) : ?>
			<!-- Transactional WhatsApp CTA Box (legacy guides) -->
			<div class="maki-article-cta">
				<span class="brand-kicker brand-kicker--light">Asesoría Personalizada · Consulta Gratuita</span>
				<h2>¿Listo para cotizar este viaje con 35% OFF y cuotas sin intereses?</h2>
				<p>Escríbenos ahora por WhatsApp. María Cristina te orienta paso a paso sobre vuelos, hotel, equipaje de 10 kg o 20 kg, tours y asistencia médica, sin costos ocultos.</p>
				<div class="maki-article-cta-btns">
					<a class="btn btn-wa btn-lg" href="https://wa.me/573114941373?text=<?php echo rawurlencode( $wa_msg ); ?>" target="_blank" rel="noopener noreferrer" data-track-wa="article-cta">
						<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:18px;height:18px;' ); ?>
						Solicitar Consulta Gratuita
					</a>
					<a class="btn btn-outline-light btn-lg" href="<?php echo esc_url( home_url( '/#cotizar' ) ); ?>">
						Ir al Cotizador con Agenda
					</a>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( $is_pillar ) : ?>
	<!-- Sticky Mobile Conversion Bar -->
	<div class="maki-sticky-cta-bar" aria-label="Barra rápida de cotización">
		<div class="maki-sticky-info">
			<strong>35% OFF · Cuotas Sin Intereses</strong>
			<span>Respaldo real MAKITRAVEL</span>
		</div>
		<a class="btn btn-wa btn-sm" href="https://wa.me/573114941373?text=<?php echo rawurlencode( $wa_msg ); ?>" target="_blank" rel="noopener noreferrer" data-track-wa="sticky-mobile-cta">
			Consulta Gratis
		</a>
	</div>
	<?php endif; ?>

	<?php
	$related = new WP_Query( [
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'post__not_in'   => [ $post_id ],
		'orderby'        => 'date',
		'order'          => 'DESC',
	] );
	if ( $related->have_posts() ) :
		?>
		<aside class="related-posts-sec" aria-label="Guías relacionadas">
			<div class="container">
				<span class="brand-kicker">Sigue planeando con seguridad</span>
				<p class="related-sec-title">Otras guías recomendadas para tus vacaciones</p>
				<div class="blog-grid">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						?>
						<article class="blog-card">
							<a href="<?php the_permalink(); ?>" class="blog-card-media">
								<?php the_post_thumbnail( 'maki-blog-card', [ 'loading' => 'lazy', 'decoding' => 'async' ] ); ?>
							</a>
							<div class="blog-card-body">
								<p class="blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
								<a href="<?php the_permalink(); ?>" class="blog-read-more">
									Leer guía completa<span class="screen-reader-text">: <?php the_title(); ?></span>
									<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:13px;height:13px;' ); ?>
								</a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</aside>
	<?php endif; ?>
</main>
	<?php
endwhile;
get_footer();
