<?php
/**
 * Strona 404: układ i teksty jak w podglądzie HTML (404.html).
 */
defined( 'ABSPATH' ) || exit;
get_header();
$linki = array(
	array( 'Hale stalowe', '/hale-stalowe/' ),
	array( 'Realizacje', '/realizacje/' ),
	array( 'Konfigurator', '/konfigurator/' ),
	array( 'Kontakt', '/kontakt/' ),
);
?>
<section class="bp e404">
	<div class="e404-in">
		<div class="e404-nr">404</div>
		<h1 class="e404-h1"><?php echo sh_sieroty( 'Tej strony tu nie ma' ); ?></h1>
		<p class="e404-p"><?php echo sh_sieroty( 'Adres mógł się zmienić albo strona została przeniesiona. Zacznij od jednej z tych stron:' ); ?></p>
		<div class="e404-btn">
			<a class="btn-y cut-s btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a>
			<?php foreach ( $linki as $l ) : ?>
				<a class="btn-o btn" href="<?php echo esc_url( sh_url( $l[1] ) ); ?>"><?php echo esc_html( $l[0] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_footer();
