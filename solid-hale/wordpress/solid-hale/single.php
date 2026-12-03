<?php
/**
 * Pojedynczy wpis. Pełny szablon wpisu bloga (spis treści, FAQ, CTA) powstanie w etapie 3.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/hero-strony', null, array(
		'sciezka' => array(
			array( 'Blog', get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ),
			array( wp_strip_all_tags( get_the_title() ), '' ),
		),
	) );
	?>
	<section class="sekcja sekcja-biala">
		<article class="tresc">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="tresc-foto"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<?php the_content(); ?>
		</article>
	</section>
	<?php
endwhile;
get_footer();
