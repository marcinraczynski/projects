<?php
/**
 * Solid Hale: plik startowy motywu. Logika jest podzielona na pliki w inc/.
 */

defined( 'ABSPATH' ) || exit;

define( 'SH_WERSJA', '0.2.0' );
define( 'SH_DIR', get_template_directory() );
define( 'SH_URI', get_template_directory_uri() );

require SH_DIR . '/inc/setup.php';      // wsparcie motywu, menu, porządki w <head>
require SH_DIR . '/inc/assets.php';     // style, fonty, skrypty
require SH_DIR . '/inc/dane-firmy.php'; // telefon, e-mail, godziny, social media (Wygląd > Dostosuj)
require SH_DIR . '/inc/menu.php';       // menu z panelu z zapasowymi linkami
require SH_DIR . '/inc/ikony.php';      // ikony SVG
require SH_DIR . '/inc/sieroty.php';    // twarde spacje po krótkich słowach
require SH_DIR . '/inc/pola.php';       // teksty i zdjęcia sekcji stron (tresci/*.php + panel)
