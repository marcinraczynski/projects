<?php
/**
 * Karta wpisu (lista wpisów, „Czytaj też”). $args: post, duza (true dla pierwszej karty na liście).
 */
defined( 'ABSPATH' ) || exit;
$p = get_post( $args['post'] );
$u = get_permalink( $p );
?>
<article class="bcard<?php echo empty( $args['duza'] ) ? '' : ' bcard-big'; ?>">
<a class="bcard-img cut-s<?php echo has_post_thumbnail( $p ) ? '' : ' bez-zdj'; ?>" href="<?php echo esc_url( $u ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $p, 'large', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></a>
<div class="bcard-tx">
<?php echo sh_wpis_linia( $p ); ?>
<h3><a href="<?php echo esc_url( $u ); ?>"><?php echo wp_kses_post( get_the_title( $p ) ); ?></a></h3>
<p><?php echo sh_sieroty( esc_html( wp_strip_all_tags( get_the_excerpt( $p ) ) ) ); ?></p>
<a class="lnk" href="<?php echo esc_url( $u ); ?>">Czytaj wpis</a>
</div>
</article>
