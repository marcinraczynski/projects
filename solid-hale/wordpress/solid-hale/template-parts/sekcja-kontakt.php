<?php
/**
 * Sekcja kontaktu z formularzem (lista realizacji, realizacja, blog).
 * Teksty: pola strony „Realizacje” (tresci/realizacje.php albo panel przy edycji tej strony).
 * $args['id'] opcjonalnie: id sekcji (np. kontakt dla linku #kontakt).
 */
defined( 'ABSPATH' ) || exit;
$sh_poprz = sh_strona();
$sh_str   = get_page_by_path( 'realizacje' );
sh_strona( 'realizacje', $sh_str ? $sh_str->ID : 0 );
?>
<!-- KONTAKT -->
<section<?php echo empty( $args['id'] ) ? '' : ' id="' . esc_attr( $args['id'] ) . '"'; ?> style="background: #1A1C1E; color: #FFFFFF; position: relative; overflow: hidden">
<img alt="" aria-hidden="true" src="<?php echo esc_url( SH_URI . '/assets/img/budowa-obudowa.jpg' ); ?>" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .14"/>
<div style="max-width: 1320px; margin: 0 auto; padding: 110px 32px; display: flex; flex-wrap: wrap; gap: 56px; position: relative">
<div style="flex: 1 1 440px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #FFDA00; display: flex; gap: 12px; align-items: center"><?php sh_e( 'kontakt_01' ); ?></div>
<h2 style="font: 800 clamp(44px, 5vw, 72px)/0.95 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 16px 0 0"><?php sh_e( 'kontakt_02' ); ?></h2>
<p style="font-size: 17px; line-height: 1.65; color: #C9CCD0; margin: 22px 0 0; max-width: 470px"><?php sh_e( 'kontakt_03' ); ?></p>
<a href="<?php echo esc_attr( sh_tel_href() ); ?>" style="display: block; margin-top: 40px; font: 800 48px/1 'Barlow Condensed', sans-serif; color: #FFDA00; text-decoration: none"><?php echo esc_html( antispambot( sh_dane( 'telefon' ) ) ); ?></a>
<a href="mailto:<?php echo esc_attr( antispambot( sh_dane( 'email' ) ) ); ?>" style="display: block; margin-top: 10px; font: 600 20px 'Barlow', sans-serif; color: #FFFFFF; text-decoration: none"><?php echo esc_html( antispambot( sh_dane( 'email' ) ) ); ?></a>
<div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-top: 40px; padding-top: 32px; border-top: 1px solid rgba(255,255,255,.14); font-size: 15px; line-height: 1.6; color: #B9BCC1">
<div><?php sh_e( 'kontakt_04' ); ?></div>
<div><?php sh_e( 'kontakt_05' ); ?></div>
</div>
<?php sh_handlowcy_blok(); ?>
</div>
<form class="cut" style="flex: 1 1 520px; min-width: 0; background: #FFFFFF; color: #1F2124; padding: 40px">
<h3 style="font: 800 30px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'kontakt_06' ); ?></h3>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 24px">
<div><label class="lbl" for="f-im"><?php sh_e( 'kontakt_07' ); ?></label><input class="fld" id="f-im" type="text"/></div>
<div><label class="lbl" for="f-tel"><?php sh_e( 'kontakt_08' ); ?></label><input class="fld" id="f-tel" type="tel"/></div>
<div><label class="lbl" for="f-em"><?php sh_e( 'kontakt_09' ); ?></label><input class="fld" id="f-em" type="email"/></div>
<div><label class="lbl" for="f-typ"><?php sh_e( 'kontakt_10' ); ?></label><select class="fld" id="f-typ"><option>Wybierz</option><option>Magazynowa</option><option>Produkcyjna</option><option>Usługowa</option><option>Komercyjna</option><option>Rolnicza</option><option>Inna</option></select></div>
</div>
<div style="margin-top: 16px"><label class="lbl" for="f-msg"><?php sh_e( 'kontakt_11' ); ?></label><textarea class="fld" id="f-msg" placeholder="Planuję halę o powierzchni ok. ... m², lokalizacja: ..." rows="4" style="height: 120px; padding: 12px 14px; resize: vertical"></textarea></div>
<label style="display: flex; gap: 10px; align-items: flex-start; margin-top: 16px; font-size: 13px; line-height: 1.5; color: #55595E"><input style="margin-top: 3px; accent-color: #1F2124" type="checkbox"/><span><?php sh_e( 'kontakt_12' ); ?> <a href="<?php echo esc_url( sh_url( '/polityka-prywatnosci/' ) ); ?>" rel="noopener" target="_blank"><?php sh_e( 'kontakt_13' ); ?></a><?php sh_e( 'kontakt_14' ); ?></span></label>
<button class="btn-y" style="margin-top: 22px; border: 0; cursor: pointer; width: 100%; height: 58px; font: 700 16px 'Barlow', sans-serif; display: flex; gap: 10px; align-items: center; justify-content: center" type="submit"><?php sh_e( 'kontakt_15' ); ?> <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="18"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
</form>
</div>
</section>
<?php sh_strona( $sh_poprz[0], $sh_poprz[1] );
