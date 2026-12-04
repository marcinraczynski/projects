<?php
/**
 * Lista wpisów (układ jak blog.html w podglądzie). Używana przez home.php i category.php.
 * Teksty: tresci/blog.php albo panel, ramka „Treści strony” przy edycji strony „Blog”.
 */
defined( 'ABSPATH' ) || exit;
$sh_blog_id = (int) get_option( 'page_for_posts' );
sh_strona( 'blog', $sh_blog_id );
$sh_blog_url = $sh_blog_id ? get_permalink( $sh_blog_id ) : home_url( '/blog/' );
$sh_kat      = is_category() ? get_queried_object() : null;
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 64px; display: flex; flex-wrap: wrap; gap: 32px 56px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 480px; min-width: 0; max-width: 720px">
<nav aria-label="Ścieżka" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none">Strona główna</a><span aria-hidden="true">/</span><?php if ( $sh_kat ) : ?><a href="<?php echo esc_url( $sh_blog_url ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_01' ); ?></a><span aria-hidden="true">/</span><span style="color: #FFDA00"><?php echo esc_html( $sh_kat->name ); ?></span><?php else : ?><span style="color: #FFDA00"><?php sh_e( 'hero_01' ); ?></span><?php endif; ?></nav>
<h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0"><?php if ( $sh_kat ) { echo esc_html( $sh_kat->name ); } else { sh_e( 'hero_02' ); } ?></h1>
<p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 560px"><?php if ( $sh_kat && $sh_kat->description ) { echo sh_sieroty( esc_html( $sh_kat->description ) ); } else { sh_e( 'hero_03' ); } ?></p>
</div>
<nav class="btags" aria-label="Kategorie wpisów"><?php
// Kategorie w kolejności najnowszych wpisów (jak w podglądzie).
$sh_kategorie = array();
foreach ( get_posts( array( 'posts_per_page' => 50, 'fields' => 'ids' ) ) as $sh_pid ) {
	foreach ( get_the_category( $sh_pid ) as $sh_c ) {
		$sh_kategorie[ $sh_c->term_id ] = $sh_c;
	}
}
foreach ( $sh_kategorie as $sh_c ) {
	printf( '<a href="%s"%s>%s</a>', esc_url( get_category_link( $sh_c ) ), ( $sh_kat && $sh_kat->term_id === $sh_c->term_id ) ? ' aria-current="page" style="border-color: #FFDA00; color: #FFDA00"' : '', esc_html( $sh_c->name ) );
}
?></nav>
</div>
</section>

<!-- WPISY -->
<section style="background: #FFFFFF; padding: 72px 0 96px">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<?php if ( have_posts() ) : ?>
<?php
the_post();
get_template_part( 'template-parts/karta-wpisu', null, array( 'post' => get_post(), 'duza' => ! is_paged() ) );
?>
<div class="bgrid">
<?php
while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/karta-wpisu', null, array( 'post' => get_post() ) );
}
?>
</div>
<?php
the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '← Nowsze', 'next_text' => 'Starsze →' ) );
else :
	?>
<p style="font-size: 17px; color: #55595E"><?php sh_e( 'pusto_01' ); ?></p>
<?php endif; ?>
</div>
</section>
<?php
get_template_part( 'template-parts/sekcja-cta', null, array(
	'naglowek' => sh_pole( 'cta_01' ),
	'tekst'    => sh_pole( 'cta_02' ),
	'link'     => sh_url( '/konfigurator/' ),
	'przycisk' => sh_pole( 'cta_03' ),
) );
sh_strona( 'blog', $sh_blog_id );
get_template_part( 'template-parts/sekcja-kontakt', null, array( 'id' => 'kontakt' ) );
