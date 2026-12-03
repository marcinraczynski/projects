<?php
/**
 * Strona główna: układ z template-parts/strony/strona-glowna.php, treści z tresci/strona-glowna.php i panelu.
 * Działa też bez ustawionej strony głównej (Ustawienia > Czytanie), wtedy tylko z treści domyślnych.
 */
defined( 'ABSPATH' ) || exit;
get_header();
sh_strona( 'strona-glowna', (int) get_option( 'page_on_front' ) );
get_template_part( 'template-parts/strony/strona-glowna' );
get_footer();
