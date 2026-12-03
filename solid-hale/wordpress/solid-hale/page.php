<?php
/**
 * Strona. Gdy istnieje template-parts/strony/<slug>.php (układ z podglądu HTML), używa go,
 * a teksty i zdjęcia bierze z pól (tresci/<slug>.php + panel). W innym wypadku:
 * ciemny nagłówek z tytułem i treść z edytora.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$sh_slug = sh_szablon_strony( get_the_ID() );
	if ( $sh_slug ) {
		sh_strona( $sh_slug, get_the_ID() );
		get_template_part( 'template-parts/strony/' . $sh_slug );
		continue;
	}
	get_template_part( 'template-parts/hero-strony' );
	?>
	<section class="sekcja sekcja-biala">
		<div class="tresc">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
