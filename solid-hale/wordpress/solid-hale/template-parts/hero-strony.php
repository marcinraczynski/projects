<?php
/**
 * Ciemny nagłówek podstrony (siatka blueprint): ścieżka, tytuł H1, opcjonalny wstęp.
 * Parametry: $args['tytul'], $args['wstep'], $args['sciezka'] (tablica [tekst, adres]; ostatni element bez adresu).
 */
defined( 'ABSPATH' ) || exit;
$tytul   = $args['tytul'] ?? get_the_title();
$wstep   = $args['wstep'] ?? ( has_excerpt() ? get_the_excerpt() : '' );
$sciezka = $args['sciezka'] ?? array( array( wp_strip_all_tags( $tytul ), '' ) );
?>
<section class="bp phero">
	<div class="phero-in">
		<div class="phero-txt">
			<nav class="crumbs" aria-label="Ścieżka">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
				<?php foreach ( $sciezka as $s ) : ?>
					<span aria-hidden="true">/</span>
					<?php if ( $s[1] ) : ?><a href="<?php echo esc_url( $s[1] ); ?>"><?php echo sh_sieroty( esc_html( $s[0] ) ); ?></a><?php else : ?><span class="crumbs-cur"><?php echo sh_sieroty( esc_html( $s[0] ) ); ?></span><?php endif; ?>
				<?php endforeach; ?>
			</nav>
			<h1 class="phero-h1"><?php echo $tytul; // tytuł przechodzi przez filtr the_title (sieroty) ?></h1>
			<?php if ( $wstep ) : ?><p class="phero-lead"><?php echo sh_sieroty( esc_html( $wstep ) ); ?></p><?php endif; ?>
		</div>
	</div>
</section>
