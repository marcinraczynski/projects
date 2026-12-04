<?php
/**
 * Lista wpisów bloga (strona „Blog”, ustawiona w Ustawienia > Czytanie).
 */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/strony/blog' );
get_footer();
