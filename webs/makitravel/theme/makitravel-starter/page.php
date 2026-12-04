<?php
/**
 * Standard / Legal Page Template
 *
 * @package MAKITRAVEL_Starter
 */
get_header();
while ( have_posts() ) :
	the_post();
	?>
<main id="main-content" class="legal-page-main">
	<header class="single-hero">
		<div class="container single-hero-inner">
			<span class="brand-kicker brand-kicker--light">Marco Legal y Transparencia · MAKITRAVEL</span>
			<h1><?php the_title(); ?></h1>
			<p class="blog-hero-lead">Información clara y actualizada conforme a la normativa vigente en Colombia.</p>
		</div>
		<?php echo brand_render_divider( 'wave-dual', '#ffffff', 'bottom', '#14EFFF', 60 ); ?>
	</header>

	<div class="container single-container">
		<div class="single-content prose">
			<?php the_content(); ?>
		</div>
	</div>
</main>
	<?php
endwhile;
get_footer();
