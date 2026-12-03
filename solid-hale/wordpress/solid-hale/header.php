<?php
/**
 * Nagłówek: pasek górny (telefon, e-mail, godziny, social media, blog) i przyklejone menu.
 * Menu mobilne działa bez JavaScriptu (checkbox), skrypt tylko je domyka.
 */
defined( 'ABSPATH' ) || exit;
$tel  = sh_dane( 'telefon' );
$mail = sh_dane( 'email' );
$godz = sh_dane( 'godziny' );
$fb   = sh_dane( 'facebook' );
$ig   = sh_dane( 'instagram' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#tresc">Przejdź do treści</a>

<div class="tbar">
	<div class="tbar-in">
		<div class="tbar-gr">
			<?php if ( $tel ) : ?><a class="tbar-a" href="<?php echo esc_attr( sh_tel_href() ); ?>"><?php echo sh_ikona( 'tel', 14 ); ?><?php echo esc_html( $tel ); ?></a><?php endif; ?>
			<?php if ( $mail ) : ?><a class="tbar-a tb-x" href="mailto:<?php echo esc_attr( antispambot( $mail ) ); ?>"><?php echo sh_ikona( 'mail', 14 ); ?><?php echo esc_html( antispambot( $mail ) ); ?></a><?php endif; ?>
			<?php if ( $godz ) : ?><span class="tb-x"><?php echo esc_html( $godz ); ?></span><?php endif; ?>
		</div>
		<div class="tbar-gr tbar-soc">
			<?php if ( $fb ) : ?><a class="soc" href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo sh_ikona( 'facebook' ); ?></a><?php endif; ?>
			<?php if ( $ig ) : ?><a class="soc" href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo sh_ikona( 'instagram' ); ?></a><?php endif; ?>
			<a class="tbar-a tbar-blog" href="<?php echo esc_url( sh_url( '/blog/' ) ); ?>">Blog</a>
		</div>
	</div>
</div>

<div class="stick">
	<input type="checkbox" id="mnav" class="mnav-t" aria-hidden="true" tabindex="-1">
	<header class="hdr">
		<a class="hdr-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>, strona główna"><img src="<?php echo esc_url( sh_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>, hale stalowe" width="139" height="40"></a>
		<nav class="mnav" id="menu" aria-label="Menu główne">
			<?php sh_menu( 'glowne', 'navl' ); ?>
			<div class="mextra">
				<a class="btn-y cut-s mextra-cta" href="<?php echo esc_url( sh_url( sh_dane( 'cta_link' ) ) ); ?>"><?php echo sh_sieroty( esc_html( sh_dane( 'cta_mobile' ) ) ); ?></a>
				<?php if ( $tel ) : ?><a class="mextra-tel" href="<?php echo esc_attr( sh_tel_href() ); ?>"><?php echo esc_html( $tel ); ?></a><?php endif; ?>
				<?php if ( $mail ) : ?><a class="mextra-mail" href="mailto:<?php echo esc_attr( antispambot( $mail ) ); ?>"><?php echo esc_html( antispambot( $mail ) ); ?></a><?php endif; ?>
				<?php if ( $godz ) : ?><span class="mextra-godz"><?php echo esc_html( $godz ); ?></span><?php endif; ?>
			</div>
		</nav>
		<div class="hact">
			<a class="btn-y cut-s hcta" href="<?php echo esc_url( sh_url( sh_dane( 'cta_link' ) ) ); ?>"><?php echo esc_html( sh_dane( 'cta_tekst' ) ); ?></a>
			<label for="mnav" class="burger" aria-label="Menu" aria-controls="menu"><span></span><span></span></label>
		</div>
	</header>
</div>

<main id="tresc">
