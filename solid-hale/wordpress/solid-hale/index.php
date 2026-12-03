<?php
/**
 * Szablon zapasowy: lista wpisów (blog, archiwa, wyszukiwanie). Docelowa lista bloga w etapie 3.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$tytul = is_home() ? 'Blog' : wp_strip_all_tags( get_the_archive_title() );
if ( is_search() ) {
	$tytul = 'Wyniki wyszukiwania';
}
get_template_part( 'template-parts/hero-strony', null, array(
	'tytul'   => esc_html( $tytul ),
	'wstep'   => '',
	'sciezka' => array( array( $tytul, '' ) ),
) );
?>
<section class="sekcja sekcja-biala">
	<div class="lista">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="lista-el">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<a class="lnk" href="<?php the_permalink(); ?>">Czytaj dalej</a>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination( array( 'prev_text' => 'Poprzednie', 'next_text' => 'Następne' ) ); ?>
		<?php else : ?>
			<p>Nic tu jeszcze nie ma.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
