<?php
/**
 * Karta realizacji (lista realizacji, „Zobacz też”). Wymaga $args['post'].
 */
defined( 'ABSPATH' ) || exit;
$p = $args['post'];
$r = sh_realizacja( $p );
$z = $r['zdjecia'][0] ?? null;
?>
<a class="card rcard" href="<?php echo esc_url( get_permalink( $p ) ); ?>" style="text-decoration: none; color: #1F2124; display: flex; flex-direction: column; background: #FFFFFF">
<div class="cut-s" style="overflow: hidden; aspect-ratio: 4 / 3; position: relative; background: #E4E5E7"><?php if ( $z ) : ?><img alt="<?php echo esc_attr( $z[1] ); ?>" src="<?php echo esc_url( $z[0] ); ?>" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block"/><?php endif; ?><span style="position: absolute; left: 0; bottom: 0; background: #1F2124; color: #FFDA00; font: 700 12px 'Barlow', sans-serif; letter-spacing: .08em; text-transform: uppercase; padding: 7px 11px"><?php echo esc_html( $r['kat'] ); ?></span></div>
<div style="padding: 20px 22px 22px; display: flex; gap: 16px; align-items: flex-start; justify-content: space-between">
<div><h3 style="font: 800 26px/1.05 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php echo wp_kses_post( get_the_title( $p ) ); ?></h3><p style="margin: 6px 0 0; font-size: 15px; line-height: 1.5; color: #55595E"><?php echo sh_sieroty( esc_html( $r['krotko'] ) ); ?></p></div>
<span class="arr" style="flex: none; width: 42px; height: 42px; background: #F3F3F1; display: flex; align-items: center; justify-content: center"><svg aria-hidden="true" fill="none" height="16" stroke="#1F2124" stroke-width="2.2" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
</div>
</a>
