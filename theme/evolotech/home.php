<?php
/**
 * Blog listing (the page set as "Posts page").
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();
$blog_id  = (int) get_option( 'page_for_posts' );
$title    = evt_opt( 'blog_hero_title' ) ? evt_opt( 'blog_hero_title' ) : ( $blog_id ? get_the_title( $blog_id ) : __( 'Blog', 'evolotech' ) );
$subtitle = evt_opt( 'blog_hero_text' ) ? evt_opt( 'blog_hero_text' ) : ( $blog_id ? get_post_meta( $blog_id, '_evt_subtitle', true ) : '' );
if ( is_paged() ) {
	/* translators: %d: page number */
	$title .= ' <span class="page-hero__paged">' . sprintf( esc_html__( 'Page %d', 'evolotech' ), (int) get_query_var( 'paged' ) ) . '</span>';
}
evt_page_hero(
	array(
		'title'    => $title,
		'kicker'   => $blog_id ? get_post_meta( $blog_id, '_evt_kicker', true ) : '',
		'subtitle' => $subtitle,
	)
);
get_template_part( 'template-parts/post-listing' );
if ( evt_opt( 'blog_cta_shortcode' ) ) {
	echo do_shortcode( evt_opt( 'blog_cta_shortcode' ) ); // phpcs:ignore
}
get_footer();
