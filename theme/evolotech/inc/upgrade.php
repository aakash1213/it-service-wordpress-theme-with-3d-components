<?php
/**
 * One-time upgrade routines that run when a new theme version is first loaded.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'evt_maybe_upgrade', 5 );

/** Run pending upgrades once per theme version. */
function evt_maybe_upgrade() {
	$done = get_theme_mod( 'evt_db_version', '0' );
	if ( version_compare( $done, EVT_VERSION, '>=' ) ) {
		return;
	}
	evt_upgrade_colours();
	set_theme_mod( 'evt_db_version', EVT_VERSION );
	if ( function_exists( 'flush_rewrite_rules' ) ) {
		flush_rewrite_rules( false );
	}
}

/**
 * Version 1 of the theme saved a purple/cyan palette (#7c5cff / #16d9e3) into the Customizer.
 * Those values override the logo colours, so remove them and fall back to the brand defaults.
 * Colours the site owner picked themselves are left alone.
 */
function evt_upgrade_colours() {
	$old = array(
		'accent_color'   => array( '#7c5cff', '#7c5cfe', '#6c5ce7' ),
		'accent_color_2' => array( '#16d9e3', '#22d3ee', '#00d2d3' ),
	);
	foreach ( $old as $key => $values ) {
		$current = strtolower( (string) get_theme_mod( $key, '' ) );
		if ( in_array( $current, $values, true ) ) {
			remove_theme_mod( $key );
		}
	}
}
