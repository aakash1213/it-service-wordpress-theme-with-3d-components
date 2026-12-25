<?php
/**
 * Custom post types and taxonomies.
 *
 * Every repeatable piece of site content is a post type, so it can be edited in wp-admin.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'evt_register_content_types' );
function evt_register_content_types() {
	$types = array(
		'evt_service'    => array(
			'singular' => __( 'Service', 'evolotech' ),
			'plural'   => __( 'Services', 'evolotech' ),
			'icon'     => 'dashicons-screenoptions',
			'public'   => true,
			'slug'     => 'services',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'hierarchical' => false,
		),
		'evt_case_study' => array(
			'singular' => __( 'Case Study', 'evolotech' ),
			'plural'   => __( 'Case Studies', 'evolotech' ),
			'icon'     => 'dashicons-portfolio',
			'public'   => true,
			'slug'     => 'case-studies',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		),
		'evt_product'    => array(
			'singular' => __( 'Product', 'evolotech' ),
			'plural'   => __( 'Products', 'evolotech' ),
			'icon'     => 'dashicons-cart',
			'public'   => true,
			'slug'     => 'products',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		),
		'evt_project'    => array(
			'singular' => __( 'Project', 'evolotech' ),
			'plural'   => __( 'Portfolio Projects', 'evolotech' ),
			'icon'     => 'dashicons-format-gallery',
			'public'   => false,
			'supports' => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		),
		'evt_job'        => array(
			'singular' => __( 'Job', 'evolotech' ),
			'plural'   => __( 'Jobs', 'evolotech' ),
			'icon'     => 'dashicons-id-alt',
			'public'   => true,
			'slug'     => 'careers',
			'supports' => array( 'title', 'editor', 'excerpt', 'page-attributes', 'revisions' ),
		),
		'evt_partner'    => array(
			'singular' => __( 'Partner', 'evolotech' ),
			'plural'   => __( 'Partners', 'evolotech' ),
			'icon'     => 'dashicons-awards',
			'public'   => false,
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
		'evt_industry'   => array(
			'singular' => __( 'Industry', 'evolotech' ),
			'plural'   => __( 'Industries', 'evolotech' ),
			'icon'     => 'dashicons-building',
			'public'   => false,
			'supports' => array( 'title', 'excerpt', 'page-attributes' ),
		),
		'evt_faq'        => array(
			'singular' => __( 'FAQ', 'evolotech' ),
			'plural'   => __( 'FAQs', 'evolotech' ),
			'icon'     => 'dashicons-editor-help',
			'public'   => false,
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
		'evt_testimonial' => array(
			'singular' => __( 'Testimonial', 'evolotech' ),
			'plural'   => __( 'Testimonials', 'evolotech' ),
			'icon'     => 'dashicons-format-quote',
			'public'   => false,
			'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		),
		'evt_team'       => array(
			'singular' => __( 'Team Member', 'evolotech' ),
			'plural'   => __( 'Team', 'evolotech' ),
			'icon'     => 'dashicons-groups',
			'public'   => false,
			'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		),
		'evt_client'     => array(
			'singular' => __( 'Client Logo', 'evolotech' ),
			'plural'   => __( 'Client Logos', 'evolotech' ),
			'icon'     => 'dashicons-awards',
			'public'   => false,
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
	);

	foreach ( $types as $type => $t ) {
		$labels = array(
			'name'               => $t['plural'],
			'singular_name'      => $t['singular'],
			/* translators: %s: post type singular name */
			'add_new_item'       => sprintf( __( 'Add New %s', 'evolotech' ), $t['singular'] ),
			/* translators: %s: post type singular name */
			'edit_item'          => sprintf( __( 'Edit %s', 'evolotech' ), $t['singular'] ),
			/* translators: %s: post type singular name */
			'new_item'           => sprintf( __( 'New %s', 'evolotech' ), $t['singular'] ),
			/* translators: %s: post type singular name */
			'view_item'          => sprintf( __( 'View %s', 'evolotech' ), $t['singular'] ),
			/* translators: %s: post type plural name */
			'search_items'       => sprintf( __( 'Search %s', 'evolotech' ), $t['plural'] ),
			'not_found'          => __( 'Nothing found.', 'evolotech' ),
			'all_items'          => $t['plural'],
			'menu_name'          => $t['plural'],
		);
		$args   = array(
			'labels'              => $labels,
			'public'              => $t['public'],
			'publicly_queryable'  => $t['public'],
			'exclude_from_search' => ! $t['public'],
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => $t['public'],
			'show_in_rest'        => true,
			'menu_icon'           => $t['icon'],
			'supports'            => $t['supports'],
			'has_archive'         => false,
			'hierarchical'        => ! empty( $t['hierarchical'] ),
			'rewrite'             => $t['public'] ? array( 'slug' => $t['slug'], 'with_front' => false ) : false,
			'menu_position'       => 21,
		);
		register_post_type( $type, $args );
	}

	register_taxonomy(
		'evt_service_cat',
		array( 'evt_service' ),
		array(
			'labels'            => array(
				'name'          => __( 'Service Categories', 'evolotech' ),
				'singular_name' => __( 'Service Category', 'evolotech' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);

	register_taxonomy(
		'evt_project_cat',
		array( 'evt_project' ),
		array(
			'labels'            => array( 'name' => __( 'Project Categories', 'evolotech' ), 'singular_name' => __( 'Project Category', 'evolotech' ) ),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);
	register_taxonomy(
		'evt_job_dept',
		array( 'evt_job' ),
		array(
			'labels'            => array( 'name' => __( 'Departments', 'evolotech' ), 'singular_name' => __( 'Department', 'evolotech' ) ),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);

	// Job applications: private, only visible to administrators in wp-admin.
	register_post_type(
		'evt_application',
		array(
			'labels'          => array(
				'name'          => __( 'Job Applications', 'evolotech' ),
				'singular_name' => __( 'Job Application', 'evolotech' ),
				'menu_name'     => __( 'Applications', 'evolotech' ),
				'all_items'     => __( 'Applications', 'evolotech' ),
				'edit_item'     => __( 'Application', 'evolotech' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=evt_job',
			'show_in_rest'    => false,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
			'rewrite'         => false,
		)
	);

	register_taxonomy(
		'evt_product_cat',
		array( 'evt_product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Product Categories', 'evolotech' ),
				'singular_name' => __( 'Product Category', 'evolotech' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);

	register_taxonomy(
		'evt_faq_group',
		array( 'evt_faq' ),
		array(
			'labels'            => array(
				'name'          => __( 'FAQ Groups', 'evolotech' ),
				'singular_name' => __( 'FAQ Group', 'evolotech' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);
}

// Keep non-public helper types out of the core XML sitemap.
add_filter( 'wp_sitemaps_post_types', static function ( $types ) {
	foreach ( array( 'evt_faq', 'evt_testimonial', 'evt_team', 'evt_client', 'evt_industry', 'evt_project', 'evt_partner', 'evt_application' ) as $t ) {
		unset( $types[ $t ] );
	}
	return $types;
} );
add_filter( 'wp_sitemaps_taxonomies', static function ( $tax ) {
	unset( $tax['post_tag'], $tax['evt_service_cat'], $tax['evt_faq_group'], $tax['evt_product_cat'], $tax['evt_project_cat'], $tax['evt_job_dept'] );
	return $tax;
} );
add_filter( 'wp_sitemaps_add_provider', static function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Order services, FAQs, testimonials, team and industries by their Order field in wp-admin lists.
add_action( 'pre_get_posts', static function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() ) {
		return;
	}
	$pt = $q->get( 'post_type' );
	if ( in_array( $pt, array( 'evt_service', 'evt_product', 'evt_faq', 'evt_testimonial', 'evt_team', 'evt_client', 'evt_industry', 'evt_project', 'evt_job', 'evt_partner' ), true ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/**
 * Services can point to a dedicated landing page (e.g. AI Chatbot, Shopify).
 * Their cards, menus and schema use that URL, and the service's own URL 301-redirects to it.
 */
function evt_service_landing_url( $post ) {
	$post = get_post( $post );
	return $post ? (string) get_post_meta( $post->ID, '_evt_link', true ) : '';
}
add_filter( 'post_type_link', static function ( $url, $post ) {
	if ( 'evt_service' === $post->post_type && ! is_admin() ) {
		$link = evt_service_landing_url( $post );
		if ( $link ) {
			return 0 === strpos( $link, '/' ) ? home_url( $link ) : $link;
		}
	}
	return $url;
}, 10, 2 );
add_action( 'template_redirect', static function () {
	if ( is_singular( 'evt_service' ) ) {
		$link = evt_service_landing_url( get_queried_object() );
		if ( $link ) {
			wp_safe_redirect( 0 === strpos( $link, '/' ) ? home_url( $link ) : $link, 301 );
			exit;
		}
	}
} );
// Services that redirect to a landing page are left out of the sitemap (the landing page is listed instead).
add_filter( 'wp_sitemaps_posts_query_args', static function ( $args, $post_type ) {
	if ( 'evt_service' === $post_type ) {
		$args['meta_query'] = array( array( 'key' => '_evt_link', 'compare' => 'NOT EXISTS' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return $args;
}, 10, 2 );
