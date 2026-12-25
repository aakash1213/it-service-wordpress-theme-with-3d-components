<?php
/**
 * Search results.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;
evt_page_hero(
	array(
		/* translators: %s: search query */
		'title'    => sprintf( __( 'Results for “%s”', 'evolotech' ), esc_html( get_search_query() ) ),
		/* translators: %d: number of results */
		'subtitle' => sprintf( _n( '%d result found', '%d results found', (int) $wp_query->found_posts, 'evolotech' ), (int) $wp_query->found_posts ),
	)
);
get_template_part( 'template-parts/post-listing' );
get_footer();
