<?php
/**
 * Single Blog Post Template (SEO Pillar Article)
 *
 * @package MAKITRAVEL_Starter
 */
get_header();
while ( have_posts() ) :
	the_post();
	$cats     = get_the_category();
	$cat_name = ! empty( $cats ) ? $cats[0]->name : 'Guía de Viaje';
	$mins     = maki_reading_time( get_the_ID() );
	$wa_msg   = 'Hola María Cristina (MAKITRAVEL), acabo de leer la guía "' . get_the_title() . '" en el blog y quiero solicitar mi Consulta Gratuita.';
	?>
<main id="main-content" class="single-post-main">
	<article class="single-article">
		<header class="single-hero">
			<div class="container single-hero-inner">
				<nav class="breadcrumbs" aria-label="Ruta de navegación">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( $cat_name ); ?></span>
				</nav>
				<span class="brand-kicker brand-kicker--light"><?php echo esc_html( $cat_name ); ?> · <?php echo intval( $mins ); ?> min de lectura</span>
				<h1><?php the_title(); ?></h1>
				<div class="single-byline">
					<span>Por <strong>María Cristina · MAKITRAVEL</strong></span>
					<span>·</span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F, Y' ) ); ?></time>
				</div>
			</div>
			<?php echo brand_render_divider( 'curved-layered', '#ffffff', 'bottom', '#14EFFF', 64 ); ?>
		</header>

		<div class="container single-container">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single-featured-media">
					<?php
					the_post_thumbnail( 'maki-blog-card', [
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'decoding'      => 'async',
						'alt'           => get_the_title(),
					] );
					?>
				</figure>
			<?php endif; ?>

			<div class="single-content prose">
				<?php the_content(); ?>
			</div>

			<!-- Transactional WhatsApp CTA Box -->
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
		</div>
	</article>

	<?php
	$related = new WP_Query( [
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'post__not_in'   => [ get_the_ID() ],
		'orderby'        => 'date',
		'order'          => 'DESC',
	] );
	if ( $related->have_posts() ) :
		?>
		<section class="related-posts-sec">
			<div class="container">
				<span class="brand-kicker">Sigue planeando con seguridad</span>
				<h2>Otras guías recomendadas</h2>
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
								<h3 class="blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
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
		</section>
	<?php endif; ?>
</main>
	<?php
endwhile;
get_footer();
