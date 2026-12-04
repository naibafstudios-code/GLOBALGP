<?php
/**
 * Blog Archive Template (/blog/)
 *
 * @package MAKITRAVEL_Starter
 */
get_header();
$categories = get_categories( [ 'hide_empty' => true ] );
$posts_q    = new WP_Query( [
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 20,
	'orderby'        => 'date',
	'order'          => 'DESC',
] );
?>
<main id="main-content" class="blog-archive-main">
	<section class="blog-hero">
		<div class="container">
			<span class="brand-kicker brand-kicker--light">Guías Expertas · MAKITRAVEL</span>
			<h1>Blog de Viajes Seguros desde Colombia</h1>
			<p class="blog-hero-lead">
				Artículos completos escritos desde más de 20 años de experiencia real: cómo reservar con 35% de descuento a cuotas sin intereses, qué equipaje elegir, asistencia médica y guías paso a paso para Punta Cana, San Andrés, Eje Cafetero, Santander y Las Lajas.
			</p>
		</div>
		<?php echo brand_render_divider( 'wave-dual', '#ffffff', 'bottom', '#14EFFF', 68 ); ?>
	</section>

	<section class="blog-list-sec">
		<div class="container">
			<div class="blog-filter-bar" role="tablist" aria-label="Filtrar artículos por categoría">
				<button type="button" class="blog-filter-btn active" role="tab" aria-selected="true" data-cat="all">Todas las guías (<?php echo intval( $posts_q->found_posts ); ?>)</button>
				<?php foreach ( $categories as $cat ) : ?>
					<button type="button" class="blog-filter-btn" role="tab" aria-selected="false" data-cat="<?php echo esc_attr( $cat->slug ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="blog-grid" id="blog-grid">
				<?php
				if ( $posts_q->have_posts() ) :
					while ( $posts_q->have_posts() ) :
						$posts_q->the_post();
						$post_cats = get_the_category();
						$cat_slugs = implode( ' ', wp_list_pluck( $post_cats, 'slug' ) );
						$cat_name  = ! empty( $post_cats ) ? $post_cats[0]->name : 'Guía de Viaje';
						$mins      = maki_reading_time( get_the_ID() );
						?>
						<article class="blog-card" data-cats="<?php echo esc_attr( $cat_slugs ); ?>">
							<a href="<?php the_permalink(); ?>" class="blog-card-media">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'maki-blog-card', [
										'loading'  => 'lazy',
										'decoding' => 'async',
										'alt'      => get_the_title(),
									] );
								} else {
									echo maki_img( 'hero-real', get_the_title(), 1200, 675 );
								}
								?>
							</a>
							<div class="blog-card-body">
								<div class="blog-card-meta">
									<span class="blog-cat-label"><?php echo esc_html( $cat_name ); ?></span>
									<span>·</span>
									<span><?php echo intval( $mins ); ?> min de lectura</span>
								</div>
								<h2 class="blog-card-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="blog-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<a href="<?php the_permalink(); ?>" class="blog-read-more">
									Leer guía completa<span class="screen-reader-text">: <?php the_title(); ?></span>
									<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:13px;height:13px;' ); ?>
								</a>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					echo '<p>Pronto publicaremos nuestras guías expertas de viaje.</p>';
				endif;
				?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
