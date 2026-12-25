<?php
/**
 * Template Name: Landing (no page header)
 * Template Post Type: page, evt_service
 *
 * Full-width layout with no page banner: build the page entirely from section shortcodes.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="landing-content">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
