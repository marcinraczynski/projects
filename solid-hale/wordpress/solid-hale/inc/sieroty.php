<?php
/**
 * Sieroty: twarda spacja po jednoliterowych słowach (a, i, o, u, w, z) i krótkich przyimkach,
 * oraz między liczbą a jednostką. Działa na treści, tytułach, fragmentach i polach motywu.
 * Zmienia tylko tekst, nie atrybuty ani kod HTML.
 */

defined( 'ABSPATH' ) || exit;

function sh_sieroty_tekst( $t ) {
	static $krotkie = null;
	if ( null === $krotkie ) {
		$przyimki = array( 'do', 'na', 'od', 'po', 'za', 'ze', 'we', 'ku', 'oraz', 'Do', 'Na', 'Od', 'Po', 'Za', 'Ze', 'We' );
		$krotkie  = array(
			'/(^|[\s(„>;]|&nbsp;)([aiouwzAIOUWZ]) /u',
			'/(^|[\s(„>;]|&nbsp;)(' . implode( '|', $przyimki ) . ') /u',
		);
	}
	$p = null;
	while ( $p !== $t ) {
		$p = $t;
		$t = preg_replace( $krotkie, '$1$2&nbsp;', $t );
	}
	return preg_replace( '/(\d) (?=[^\s\d-])/u', '$1&nbsp;', $t );
}

function sh_sieroty( $html ) {
	if ( ! is_string( $html ) || '' === $html || is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $html;
	}
	// Dzielimy na znaczniki i tekst, zmieniamy tylko tekst poza <script>, <style>, <pre>, <code>, <textarea>.
	$czesci = preg_split( '/(<[^>]*>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $czesci ) {
		return $html;
	}
	$pomin = 0;
	foreach ( $czesci as $i => $c ) {
		if ( '' === $c ) {
			continue;
		}
		if ( '<' === $c[0] ) {
			if ( preg_match( '#^<(script|style|pre|code|textarea)\b#i', $c ) ) {
				$pomin++;
			} elseif ( preg_match( '#^</(script|style|pre|code|textarea)>#i', $c ) ) {
				$pomin = max( 0, $pomin - 1 );
			}
			continue;
		}
		if ( ! $pomin ) {
			$czesci[ $i ] = sh_sieroty_tekst( $c );
		}
	}
	return implode( '', $czesci );
}

foreach ( array( 'the_content', 'the_title', 'the_excerpt', 'widget_text_content', 'term_description' ) as $f ) {
	add_filter( $f, 'sh_sieroty', 99 );
}
