<?php
/**
 * Stopka: logo z opisem, trzy kolumny linków (menu z panelu), dolny pasek.
 */
defined( 'ABSPATH' ) || exit;
$fb = sh_dane( 'facebook' );
$ig = sh_dane( 'instagram' );
?>
</main>

<footer class="ftr">
	<div class="ftr-in">
		<div>
			<img class="ftr-logo" src="<?php echo esc_url( sh_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="146" height="42" loading="lazy">
			<p class="ftr-opis"><?php echo sh_sieroty( esc_html( sh_dane( 'opis' ) ) ); ?></p>
		</div>
		<?php foreach ( array( 'stopka-oferta', 'stopka-hale', 'stopka-firma' ) as $m ) : ?>
			<nav class="ftr-col" aria-label="<?php echo esc_attr( sh_menu_naglowek( $m ) ); ?>">
				<div class="ftr-h"><?php echo esc_html( sh_menu_naglowek( $m ) ); ?></div>
				<?php sh_menu( $m, 'flink' ); ?>
			</nav>
		<?php endforeach; ?>
	</div>
	<div class="ftr-bot">
		<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo sh_sieroty( esc_html( sh_dane( 'firma' ) ) ); ?></span>
		<div class="ftr-bot-l">
			<?php sh_menu( 'stopka-dol', 'flink' ); ?>
			<button type="button" class="flink sh-zgody-otworz" data-zgody-otworz hidden>Ustawienia cookies</button>
			<?php if ( $fb ) : ?><a class="flink" href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
			<?php if ( $ig ) : ?><a class="flink" href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
