<?php
/**
 * Theme setup, assets and widget areas.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'evt_setup' );
function evt_setup() {
	load_theme_textdomain( 'evolotech', EVT_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary'         => __( 'Primary (header)', 'evolotech' ),
			'footer_services' => __( 'Footer: Services', 'evolotech' ),
			'footer_company'  => __( 'Footer: Company', 'evolotech' ),
			'footer_legal'    => __( 'Footer: Legal', 'evolotech' ),
		)
	);

	add_image_size( 'evt-card', 720, 450, true );
	add_image_size( 'evt-hero', 1600, 900, true );
	add_image_size( 'evt-og', 1200, 630, true );
}

add_action( 'widgets_init', 'evt_widgets_init' );
function evt_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog sidebar', 'evolotech' ),
			'id'            => 'blog-sidebar',
			'description'   => __( 'Shown beside blog posts and the blog listing.', 'evolotech' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Footer: extra column', 'evolotech' ),
			'id'            => 'footer-extra',
			'description'   => __( 'Optional fifth footer column.', 'evolotech' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="footer-title">',
			'after_title'   => '</h2>',
		)
	);
}

/** Asset version: file modification time in development, theme version otherwise. */
function evt_asset_ver( $rel ) {
	$path = EVT_DIR . '/' . $rel;
	return ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $path ) ) ? (string) filemtime( $path ) : EVT_VERSION;
}

add_action( 'wp_enqueue_scripts', 'evt_enqueue' );
function evt_enqueue() {
	wp_enqueue_style( 'evt-main', EVT_URI . '/assets/css/main.css', array(), evt_asset_ver( 'assets/css/main.css' ) );

	$a1 = sanitize_hex_color( evt_opt( 'accent_color' ) );
	$a2 = sanitize_hex_color( evt_opt( 'accent_color_2' ) );
	if ( $a1 || $a2 ) {
		wp_add_inline_style( 'evt-main', ':root{' . ( $a1 ? '--evt-accent:' . $a1 . ';' : '' ) . ( $a2 ? '--evt-accent-2:' . $a2 . ';' : '' ) . '}' );
	}

	wp_enqueue_script( 'evt-main', EVT_URI . '/assets/js/main.js', array(), evt_asset_ver( 'assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	// The 3D bundle is registered here and only enqueued by the shortcodes that need it.
	wp_register_script( 'evt-3d', EVT_URI . '/assets/js/scene3d.js', array(), evt_asset_ver( 'assets/js/scene3d.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

/** Enqueue the Three.js bundle (called from 3D shortcodes). */
function evt_use_3d() {
	if ( evt_opt( 'enable_3d' ) ) {
		wp_enqueue_script( 'evt-3d' );
	}
}

add_action( 'wp_head', 'evt_preload_fonts', 1 );
function evt_preload_fonts() {
	foreach ( array( 'inter-var.woff2', 'poppins-700.woff2' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( EVT_URI . '/assets/fonts/' . $font ) );
	}
	echo '<meta name="theme-color" content="#ffffff">' . "\n";
}

// Remove emoji scripts, generator tag and other unneeded head output.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

add_filter( 'excerpt_length', static function () {
	return 26;
} );
add_filter( 'excerpt_more', static function () {
	return '&hellip;';
} );

add_filter( 'body_class', 'evt_body_class' );
function evt_body_class( $classes ) {
	if ( is_page_template( 'page-templates/landing.php' ) || is_front_page() ) {
		$classes[] = 'evt-landing';
	}
	if ( is_singular( 'post' ) || is_home() || is_archive() || is_search() ) {
		$classes[] = 'evt-blog';
	}
	return $classes;
}

// Lazy-load and async-decode content images; keep the LCP image eager.
add_filter( 'wp_get_attachment_image_attributes', static function ( $attr ) {
	if ( empty( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}
	return $attr;
} );
