<?php
/**
 * EvoloTech theme bootstrap.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

define( 'EVT_VERSION', '3.1.0' );
define( 'EVT_DIR', get_template_directory() );
define( 'EVT_URI', get_template_directory_uri() );

$evt_includes = array(
	'helpers',
	'upgrade',
	'setup',
	'post-types',
	'meta-boxes',
	'customizer',
	'nav-walker',
	'breadcrumbs',
	'template-tags',
	'shortcodes',
	'seo',
	'schema',
	'geo',
	'seo-extra',
	'careers',
	'importer',
	'admin',
);

foreach ( $evt_includes as $evt_file ) {
	require_once EVT_DIR . '/inc/' . $evt_file . '.php';
}
