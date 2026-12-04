<?php
/**
 * Wpis na blogu (układ jak blog-<slug>.html w podglądzie): krótka odpowiedź, treść, FAQ,
 * spis treści z nagłówków H2, ramka z konfiguratorem, „Czytaj też” i wezwanie do działania.
 * Dodatkowe pola: ramka „Wpis: krótka odpowiedź, FAQ, wezwanie do działania, SEO” pod edytorem.
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$sh_p       = get_post();
$sh_blog_id = (int) get_option( 'page_for_posts' );
$sh_blog    = $sh_blog_id ? get_permalink( $sh_blog_id ) : home_url( '/blog/' );
$sh_strz    = '<svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
$sh_lab     = function ( $t ) {
	return '<div style="font: 600 13px \'Barlow\', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #55595E">' . esc_html( $t ) . '</div>';
};
ob_start();
the_content();
$sh_tresc = ob_get_clean();
$sh_h2    = sh_wpis_naglowki( $sh_tresc );
$sh_faq   = sh_wpis_faq();
$sh_odp   = (string) sh_wpis_meta( 'odp' );
$sh_cta   = sh_wpis_cta();
$sh_k     = sh_url( '/konfigurator/' );
if ( str_contains( (string) $sh_cta[2], '#' ) ) {
	$sh_k .= substr( $sh_cta[2], strpos( $sh_cta[2], '#' ) );
}
$sh_fid = get_post_thumbnail_id();
?>
<!-- HERO WPISU -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1100px; margin: 0 auto; padding: 48px 32px 56px">
<nav aria-label="Ścieżka" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none">Strona główna</a><span aria-hidden="true">/</span><a href="<?php echo esc_url( $sh_blog ); ?>" style="color: #D9DBDE; text-decoration: none">Blog</a><span aria-hidden="true">/</span><span style="color: #FFDA00"><?php echo wp_kses_post( get_the_title() ); ?></span></nav>
<div style="margin-top: 26px"><?php echo sh_wpis_linia( $sh_p, true ); ?></div>
<h1 style="font: 800 clamp(40px, 4.8vw, 72px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 16px 0 0; max-width: 900px"><?php echo wp_kses_post( get_the_title() ); ?></h1>
<?php if ( has_excerpt() ) : ?><p style="font-size: 19px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 720px"><?php echo sh_sieroty( esc_html( get_the_excerpt() ) ); ?></p><?php endif; ?>
</div>
</section>

<!-- TREŚĆ WPISU -->
<section style="background: #FFFFFF; padding: 0 0 88px">
<div class="art-wrap">
<?php if ( $sh_fid ) : ?><figure class="art-img cut"><?php echo wp_get_attachment_image( $sh_fid, 'full', false, array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></figure><?php endif; ?>
<div class="art-lay">
<article class="art">
<?php if ( '' !== trim( $sh_odp ) ) : ?>
<div class="art-odp">
<div class="art-odp-k">Krótka odpowiedź</div>
<p><?php echo sh_sieroty( wp_kses( $sh_odp, sh_dozwolone_html() ) ); ?></p>
<?php if ( sh_wpis_meta( 'odp_przycisk' ) ) : ?><a class="btn-y cut-s" href="<?php echo esc_url( sh_url( (string) ( sh_wpis_meta( 'odp_link' ) ?: '/konfigurator/' ) ) ); ?>"><?php echo esc_html( sh_wpis_meta( 'odp_przycisk' ) ); ?> <?php echo $sh_strz; ?></a><?php endif; ?>
</div>
<?php endif; ?>
<?php echo $sh_tresc; ?>
<?php if ( $sh_faq ) : ?>
<section class="art-faq" aria-labelledby="faq"><h2 id="faq">Najczęściej zadawane pytania</h2><?php
foreach ( $sh_faq as $f ) {
	echo '<div class="art-faq-i"><h3>' . sh_sieroty( esc_html( $f[0] ) ) . '</h3><p>' . sh_sieroty( wp_kses( $f[1], sh_dozwolone_html() ) ) . '</p></div>';
}
?></section>
<?php endif; ?>
</article>
<aside class="art-side">
<?php if ( $sh_h2 || $sh_faq ) : ?>
<nav class="art-toc" aria-label="Spis treści">
<?php echo $sh_lab( 'W tym wpisie' ); ?>
<ol><?php
foreach ( $sh_h2 as $h ) {
	echo '<li><a href="#' . esc_attr( $h[0] ) . '">' . sh_sieroty( esc_html( $h[1] ) ) . '</a></li>';
}
if ( $sh_faq ) {
	echo '<li><a href="#faq">Najczęściej zadawane pytania</a></li>';
}
?></ol>
</nav>
<?php endif; ?>
<div class="art-box bp cut">
<div style="font: 800 28px/1 'Barlow Condensed', sans-serif; text-transform: uppercase">Policz koszt hali</div>
<p><?php echo sh_sieroty( 'Ustaw wymiary i obudowę. Szacunek netto zobaczysz od razu, bez podawania danych.' ); ?></p>
<a class="btn-y cut-s" href="<?php echo esc_url( $sh_k ); ?>">Konfigurator <?php echo $sh_strz; ?></a>
</div>
</aside>
</div>
</div>
</section>
<?php
$sh_inne = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => array( $sh_p->ID ) ) );
if ( $sh_inne ) :
	?>

<!-- CZYTAJ TEŻ -->
<section style="background: #F3F3F1; padding: 80px 0 96px">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 16px 40px; align-items: flex-end; justify-content: space-between">
<div><?php echo $sh_lab( 'Blog' ); ?><h2 style="font: 800 clamp(34px, 3.4vw, 48px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0">Czytaj też</h2></div>
<a class="lnk" href="<?php echo esc_url( $sh_blog ); ?>">Wszystkie wpisy</a>
</div>
<div class="bgrid" style="margin-top: 36px">
<?php foreach ( $sh_inne as $x ) { get_template_part( 'template-parts/karta-wpisu', null, array( 'post' => $x ) ); } ?>
</div>
</div>
</section>
<?php endif; ?>
<?php
get_template_part( 'template-parts/sekcja-cta', null, array(
	'naglowek' => $sh_cta[0],
	'tekst'    => $sh_cta[1],
	'link'     => sh_url( (string) $sh_cta[2] ),
	'przycisk' => $sh_cta[3],
) );
get_template_part( 'template-parts/sekcja-kontakt', null, array( 'id' => 'kontakt' ) );
get_footer();
