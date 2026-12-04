<?php
/**
 * Solid Hale: plik startowy motywu. Logika jest podzielona na pliki w inc/.
 */

defined( 'ABSPATH' ) || exit;

define( 'SH_WERSJA', '0.6.2' );
define( 'SH_DIR', get_template_directory() );
define( 'SH_URI', get_template_directory_uri() );

require SH_DIR . '/inc/setup.php';      // wsparcie motywu, menu, porządki w <head>
require SH_DIR . '/inc/assets.php';     // style, fonty, skrypty
require SH_DIR . '/inc/dane-firmy.php'; // telefon, e-mail, godziny, social media (Wygląd > Dostosuj)
require SH_DIR . '/inc/menu.php';       // menu z panelu z zapasowymi linkami
require SH_DIR . '/inc/ikony.php';      // ikony SVG
require SH_DIR . '/inc/sieroty.php';    // twarde spacje po krótkich słowach
require SH_DIR . '/inc/pola.php';       // teksty i zdjęcia sekcji stron (tresci/*.php + panel)
require SH_DIR . '/inc/realizacje.php'; // typ treści Realizacje, galeria, dane inwestycji
require SH_DIR . '/inc/blog.php';       // wpisy: krótka odpowiedź, FAQ, CTA, SEO, dane strukturalne
require SH_DIR . '/inc/import.php';     // treści startowe (realizacje i wpisy z podglądu)
require SH_DIR . '/inc/integracje.php'; // baner zgód, GTM, GA4, Google Ads, Meta Pixel, Chatbase
require SH_DIR . '/inc/formularze.php'; // zapytania z formularzy i konfiguratora: REST, e-mail, lista w panelu
require SH_DIR . '/inc/zespol.php';    // zespół, zdjęcie grupowe, handlowcy przy formularzach (Wygląd > Dostosuj)
