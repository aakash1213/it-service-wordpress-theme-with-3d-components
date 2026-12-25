<?php
/**
 * Category, tag, author and date archives.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();
$desc = get_the_archive_description();
evt_page_hero(
	array(
		'title'    => is_category() || is_tag() ? single_term_title( '', false ) : get_the_archive_title(),
		'kicker'   => is_category() ? __( 'Category', 'evolotech' ) : ( is_tag() ? __( 'Topic', 'evolotech' ) : '' ),
		'subtitle' => $desc ? wp_strip_all_tags( $desc ) : '',
	)
);
get_template_part( 'template-parts/post-listing' );
get_footer();
