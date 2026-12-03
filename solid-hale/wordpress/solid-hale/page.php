<?php
/**
 * Zwykła strona: ciemny nagłówek z tytułem, treść z edytora w jasnej sekcji.
 * Strony z własnym układem (główna, oferta, rodzaje hal itd.) dostaną osobne szablony w etapie 2.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/hero-strony' );
	?>
	<section class="sec sec-white">
		<div class="tresc">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
