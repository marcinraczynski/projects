<?php
/**
 * Żółta sekcja z wezwaniem do działania (realizacja, blog).
 * $args: naglowek, tekst (dozwolone proste znaczniki), link, przycisk.
 */
defined( 'ABSPATH' ) || exit;
$a = wp_parse_args( $args, array( 'naglowek' => '', 'tekst' => '', 'link' => sh_url( '/konfigurator/' ), 'przycisk' => 'Skonfiguruj halę' ) );
?>
<!-- CTA KONFIGURATOR -->
<section style="background: #FFDA00; position: relative; overflow: hidden">
<img alt="" aria-hidden="true" src="<?php echo esc_url( SH_URI . '/assets/img/sygnet-black.png' ); ?>" style="position: absolute; right: -80px; top: -120px; width: 420px; height: auto; opacity: .025"/>
<div style="max-width: 1320px; margin: 0 auto; padding: 64px 32px; display: flex; flex-wrap: wrap; gap: 24px 48px; align-items: center; justify-content: space-between; position: relative">
<div style="flex: 1 1 520px; min-width: 0">
<h2 style="font: 800 clamp(34px, 3.6vw, 50px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0; color: #1A1C1E"><?php echo sh_sieroty( wp_kses( $a['naglowek'], sh_dozwolone_html() ) ); ?></h2>
<p style="font-size: 17px; line-height: 1.6; color: #2E2A12; margin: 12px 0 0; max-width: 560px"><?php echo sh_sieroty( wp_kses( $a['tekst'], sh_dozwolone_html() ) ); ?></p>
</div>
<a class="btn-d" href="<?php echo esc_url( $a['link'] ); ?>" style="padding: 19px 30px; font: 700 16px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center"><?php echo esc_html( $a['przycisk'] ); ?> <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
</div>
</section>
