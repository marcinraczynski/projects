<?php
/**
 * Integracje: baner zgód (Google Consent Mode v2), Google Tag Manager, GA4, Google Ads, Meta Pixel, Chatbase.
 *
 * Identyfikatory wpisuje się w Wygląd > Dostosuj > Integracje i zgody. Puste pole = narzędzie wyłączone.
 * Zalecany układ: GA4, Google Ads i Meta Pixel ustawione w GTM (z wyzwalaczami zależnymi od zgód),
 * a w motywie tylko ID kontenera GTM. Pola GA4, Ads i Pixel w motywie są dla wariantu bez GTM:
 * nie wpisuj ich, jeśli te same tagi są w kontenerze (podwójne zliczanie).
 *
 * Zgody (assets/js/zgody.js): niezbędne (zawsze), funkcjonalne (czat), analityczne (GA4), marketingowe (Ads, Pixel).
 * Do czasu wyboru wszystko poza niezbędnymi jest wyłączone. Wybór: ciasteczko sh_zgody na 180 dni.
 */

defined( 'ABSPATH' ) || exit;

/** Ustawienia integracji: klucz => [etykieta, opis, wzorzec poprawnej wartości]. */
function sh_integracje_pola() {
	return array(
		'sh_gtm'          => array( 'Google Tag Manager: ID kontenera', 'Np. GTM-ABC1234. Zalecane: GA4, Google Ads i Meta Pixel ustawione w GTM.', '/^GTM-[A-Z0-9]{4,12}$/' ),
		'sh_ga4'          => array( 'GA4: identyfikator pomiaru (bez GTM)', 'Np. G-ABC123XYZ. Tylko gdy GA4 nie jest w GTM.', '/^G-[A-Z0-9]{4,15}$/' ),
		'sh_ads'          => array( 'Google Ads: identyfikator konta (bez GTM)', 'Np. AW-123456789. Tylko gdy Ads nie jest w GTM.', '/^AW-\d{6,15}$/' ),
		'sh_ads_konwersja'=> array( 'Google Ads: etykieta konwersji „zapytanie”', 'Część po ukośniku z kodu konwersji, np. AbCdEf123. Konwersja liczy się po wysłaniu formularza lub konfiguratora.', '/^[A-Za-z0-9_-]{4,40}$/' ),
		'sh_pixel'        => array( 'Meta Pixel: ID (bez GTM)', 'Same cyfry, np. 123456789012345. Po wysłaniu formularza zdarzenie Lead.', '/^\d{10,20}$/' ),
		'sh_chatbase'     => array( 'Chatbase: ID agenta (czat AI)', 'ID z panelu Chatbase (Deploy > Website widget, wartość id w kodzie osadzenia). Czat ładuje się po zgodzie na pliki funkcjonalne.', '/^[A-Za-z0-9_-]{6,64}$/' ),
	);
}

/** Wartość integracji, tylko gdy ma poprawny format. */
function sh_integracja( $klucz ) {
	$p = sh_integracje_pola()[ $klucz ] ?? null;
	$v = trim( (string) get_theme_mod( $klucz, '' ) );
	return ( $p && '' !== $v && preg_match( $p[2], $v ) ) ? $v : '';
}

/** Czy pokazać baner zgód: gdy działa jakiekolwiek narzędzie albo włączono go na stałe. */
function sh_zgody_aktywne() {
	foreach ( array_keys( sh_integracje_pola() ) as $k ) {
		if ( 'sh_ads_konwersja' !== $k && sh_integracja( $k ) ) {
			return true;
		}
	}
	return (bool) get_theme_mod( 'sh_zgody_zawsze', 0 );
}

add_action( 'customize_register', function ( WP_Customize_Manager $wpc ) {
	$wpc->add_section( 'sh_integracje', array(
		'title'       => 'Integracje i zgody',
		'description' => 'Narzędzia analityczne, reklamowe i czat. Puste pole = wyłączone. Baner zgód pojawia się sam, gdy wpiszesz którykolwiek identyfikator. Polityka prywatności musi wymieniać włączone narzędzia.',
		'priority'    => 32,
	) );
	foreach ( sh_integracje_pola() as $k => $p ) {
		$wpc->add_setting( $k, array(
			'default'           => '',
			'sanitize_callback' => function ( $v ) use ( $p ) {
				$v = trim( sanitize_text_field( $v ) );
				return ( '' === $v || preg_match( $p[2], $v ) ) ? $v : '';
			},
		) );
		$wpc->add_control( $k, array( 'label' => $p[0], 'description' => $p[1], 'section' => 'sh_integracje', 'type' => 'text' ) );
	}
	$wpc->add_setting( 'sh_zgody_zawsze', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wpc->add_control( 'sh_zgody_zawsze', array(
		'label'       => 'Pokazuj baner zgód także bez narzędzi',
		'description' => 'Np. do sprawdzenia wyglądu banera przed podpięciem GTM.',
		'section'     => 'sh_integracje',
		'type'        => 'checkbox',
	) );
} );

/* ---------- <head>: zgody domyślne, GTM, tagi bez GTM ---------- */

add_action( 'wp_head', function () {
	if ( ! sh_zgody_aktywne() ) {
		return;
	}
	$gtm = sh_integracja( 'sh_gtm' );
	$ga4 = sh_integracja( 'sh_ga4' );
	$ads = sh_integracja( 'sh_ads' );
	$ustawienia = array(
		'gtm'       => $gtm,
		'ga4'       => $ga4,
		'ads'       => $ads,
		'konwersja' => sh_integracja( 'sh_ads_konwersja' ),
		'pixel'     => sh_integracja( 'sh_pixel' ),
		'chatbase'  => sh_integracja( 'sh_chatbase' ),
		'polityka'  => home_url( '/polityka-prywatnosci/' ),
		'konfigurator' => home_url( '/konfigurator/' ),
	);
	// Consent Mode v2: wszystko odmówione do czasu wyboru. Zapisany wybór odtwarzany od razu (przed GTM), żeby nie gubić pierwszej odsłony.
	?>
<script id="sh-zgody-domyslne">
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
window.shIntegracje=<?php echo wp_json_encode( $ustawienia ); ?>;
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',functionality_storage:'denied',personalization_storage:'denied',security_storage:'granted',wait_for_update:500});
gtag('set','ads_data_redaction',true);gtag('set','url_passthrough',true);
(function(){try{var m=document.cookie.match(/(?:^|; )sh_zgody=([^;]*)/);if(!m)return;var z=JSON.parse(decodeURIComponent(m[1]));var g=function(b){return b?'granted':'denied';};
gtag('consent','update',{analytics_storage:g(z.a),ad_storage:g(z.m),ad_user_data:g(z.m),ad_personalization:g(z.m),functionality_storage:g(z.f),personalization_storage:g(z.f)});window.shZgody=z;}catch(e){}})();
</script>
	<?php
	if ( $gtm ) {
		?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js( $gtm ); ?>');</script>
		<?php
	}
	if ( $ga4 || $ads ) {
		// gtag.js z Consent Mode: bez zgody wysyła tylko sygnały bez plików cookie.
		printf( '<script async src="%s"></script>' . "\n", esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . ( $ga4 ? $ga4 : $ads ) ) );
		echo "<script>gtag('js',new Date());";
		if ( $ga4 ) {
			echo "gtag('config'," . wp_json_encode( $ga4 ) . ');';
		}
		if ( $ads ) {
			echo "gtag('config'," . wp_json_encode( $ads ) . ');';
		}
		echo "</script>\n";
	}
}, 1 );

add_action( 'wp_body_open', function () {
	$gtm = sh_zgody_aktywne() ? sh_integracja( 'sh_gtm' ) : '';
	if ( $gtm ) {
		printf( '<noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n", esc_url( 'https://www.googletagmanager.com/ns.html?id=' . $gtm ) );
	}
} );

/* ---------- Baner zgód ---------- */

add_action( 'wp_enqueue_scripts', function () {
	if ( ! sh_zgody_aktywne() ) {
		return;
	}
	wp_enqueue_script( 'sh-zgody', SH_URI . '/assets/js/zgody.js', array(), SH_WERSJA, array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

add_action( 'wp_footer', function () {
	if ( ! sh_zgody_aktywne() ) {
		return;
	}
	$czat = (bool) sh_integracja( 'sh_chatbase' );
	$kat  = array(
		array( 'n', 'Niezbędne', 'Działanie strony i formularzy, zapamiętanie tego wyboru. Zawsze włączone.', true ),
		array( 'f', 'Funkcjonalne', $czat ? 'Czat z asystentem AI (Chatbase), który pomaga dobrać halę i przechodzi z Tobą do konfiguratora.' : 'Dodatkowe funkcje strony, np. czat.', false ),
		array( 'a', 'Analityczne', 'Statystyki odwiedzin (Google Analytics), żeby wiedzieć, które treści są przydatne.', false ),
		array( 'm', 'Marketingowe', 'Pomiar skuteczności reklam i dopasowanie reklam (Google Ads, Meta).', false ),
	);
	?>
<div class="sh-zgody" id="sh-zgody" role="dialog" aria-modal="false" aria-labelledby="sh-zgody-t" hidden>
	<div class="sh-zgody-in">
		<div class="sh-zgody-txt">
			<strong id="sh-zgody-t">Pliki cookies</strong>
			<p>Strona używa plików cookies niezbędnych do działania. Za Twoją zgodą także analitycznych, marketingowych i&nbsp;czatu. Zgodę zmienisz w&nbsp;każdej chwili w&nbsp;stopce („Ustawienia cookies”). Szczegóły w&nbsp;<a href="<?php echo esc_url( home_url( '/polityka-prywatnosci/' ) ); ?>">polityce prywatności</a>.</p>
		</div>
		<div class="sh-zgody-kat" hidden>
			<?php foreach ( $kat as $k ) : ?>
				<label class="sh-zgody-k">
					<input type="checkbox" data-zgoda="<?php echo esc_attr( $k[0] ); ?>"<?php echo $k[3] ? ' checked disabled' : ''; ?>>
					<span><b><?php echo esc_html( $k[1] ); ?></b><?php echo sh_sieroty( esc_html( $k[2] ) ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
		<div class="sh-zgody-btn">
			<button type="button" class="sh-zgody-b" data-zgody="niezbedne">Tylko niezbędne</button>
			<button type="button" class="sh-zgody-b sh-zgody-b-l" data-zgody="ustawienia">Ustawienia</button>
			<button type="button" class="sh-zgody-b" data-zgody="zapisz" hidden>Zapisz wybór</button>
			<button type="button" class="sh-zgody-b sh-zgody-b-y" data-zgody="wszystkie">Akceptuję wszystkie</button>
		</div>
	</div>
</div>
	<?php
} );
