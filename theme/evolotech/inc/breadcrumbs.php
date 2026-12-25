<?php
/**
 * Breadcrumb trail, shared by the visible breadcrumbs and BreadcrumbList schema.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/** Find the page that lists a post type (a page whose content uses the listing shortcode, or a known slug). */
function evt_listing_page( $type ) {
	$map  = array(
		'evt_service'    => 'services',
		'evt_case_study' => 'clients',
		'evt_product'    => 'products',
		'evt_job'        => 'careers',
	);
	$slug = isset( $map[ $type ] ) ? $map[ $type ] : '';
	$id   = (int) get_theme_mod( 'evt_listing_page_' . $type );
	if ( $id && get_post_status( $id ) === 'publish' ) {
		return get_post( $id );
	}
	return $slug ? get_page_by_path( $slug ) : null;
}

/**
 * Build the breadcrumb trail for the current request.
 *
 * @return array<int,array{name:string,url:string}>
 */
function evt_breadcrumb_trail() {
	$trail = array(
		array( 'name' => __( 'Home', 'evolotech' ), 'url' => home_url( '/' ) ),
	);
	$blog_id  = (int) get_option( 'page_for_posts' );
	$blog_url = $blog_id ? get_permalink( $blog_id ) : home_url( '/' );
	$blog     = $blog_id ? get_the_title( $blog_id ) : __( 'Blog', 'evolotech' );

	if ( is_front_page() ) {
		return $trail;
	}

	if ( is_home() ) {
		$trail[] = array( 'name' => $blog, 'url' => $blog_url );
	} elseif ( is_singular( 'post' ) ) {
		$trail[] = array( 'name' => $blog, 'url' => $blog_url );
		$cats    = get_the_category();
		if ( $cats ) {
			$trail[] = array( 'name' => $cats[0]->name, 'url' => get_category_link( $cats[0] ) );
		}
		$trail[] = array( 'name' => get_the_title(), 'url' => get_permalink() );
	} elseif ( is_singular( array( 'evt_service', 'evt_case_study', 'evt_product', 'evt_job' ) ) ) {
		$listing = evt_listing_page( get_post_type() );
		if ( $listing ) {
			$trail[] = array( 'name' => get_the_title( $listing ), 'url' => get_permalink( $listing ) );
		}
		$trail[] = array( 'name' => get_the_title(), 'url' => get_permalink() );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $anc ) {
			$trail[] = array( 'name' => get_the_title( $anc ), 'url' => get_permalink( $anc ) );
		}
		$trail[] = array( 'name' => get_the_title(), 'url' => get_permalink() );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$trail[] = array( 'name' => $blog, 'url' => $blog_url );
		$term    = get_queried_object();
		$trail[] = array( 'name' => $term->name, 'url' => get_term_link( $term ) );
	} elseif ( is_author() ) {
		$trail[] = array( 'name' => $blog, 'url' => $blog_url );
		$trail[] = array( 'name' => get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) ), 'url' => get_author_posts_url( (int) get_query_var( 'author' ) ) );
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		$trail[] = array( 'name' => sprintf( __( 'Search: %s', 'evolotech' ), get_search_query() ), 'url' => get_search_link() );
	} elseif ( is_date() ) {
		$trail[] = array( 'name' => $blog, 'url' => $blog_url );
		$trail[] = array( 'name' => get_the_archive_title(), 'url' => '' );
	} elseif ( is_404() ) {
		$trail[] = array( 'name' => __( 'Page not found', 'evolotech' ), 'url' => '' );
	}
	return apply_filters( 'evt_breadcrumb_trail', $trail );
}

/** Print the visible breadcrumbs. */
function evt_breadcrumbs() {
	$trail = evt_breadcrumb_trail();
	if ( count( $trail ) < 2 ) {
		return;
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'evolotech' ) . '"><ol>';
	$last = count( $trail ) - 1;
	foreach ( $trail as $i => $crumb ) {
		if ( $i === $last || ! $crumb['url'] ) {
			echo '<li><span aria-current="page">' . esc_html( $crumb['name'] ) . '</span></li>';
		} else {
			echo '<li><a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['name'] ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}
