<?php
/**
 * SEO meta output: titles, descriptions, canonical, robots, Open Graph, Twitter cards, verification.
 *
 * Everything here is skipped when an SEO plugin is active (see evt_seo_disabled()).
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp', static function () {
	if ( evt_seo_disabled() ) {
		return;
	}
	remove_action( 'wp_head', 'rel_canonical' );
	add_filter( 'pre_get_document_title', 'evt_document_title', 20 );
	add_filter( 'document_title_separator', static function () {
		return evt_opt( 'seo_title_sep' ) ? evt_opt( 'seo_title_sep' ) : '|';
	} );
	add_filter( 'wp_robots', 'evt_wp_robots' );
	add_action( 'wp_head', 'evt_seo_head', 2 );
} );

/** Custom per-post SEO title, if set. */
function evt_document_title( $title ) {
	if ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), '_evt_seo_title', true );
		if ( $custom ) {
			return wp_strip_all_tags( $custom );
		}
	}
	if ( is_front_page() ) {
		$custom = get_post_meta( (int) get_option( 'page_on_front' ), '_evt_seo_title', true );
		if ( $custom ) {
			return wp_strip_all_tags( $custom );
		}
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		$custom = get_post_meta( (int) get_option( 'page_for_posts' ), '_evt_seo_title', true );
		if ( $custom ) {
			return wp_strip_all_tags( $custom . ( is_paged() ? ' – ' . sprintf( /* translators: %d: page */ __( 'Page %d', 'evolotech' ), get_query_var( 'paged' ) ) : '' ) );
		}
	}
	return $title;
}

function evt_wp_robots( $robots ) {
	$noindex = false;
	if ( is_search() || is_404() || is_author() || is_date() || is_attachment() ) {
		$noindex = true;
	}
	if ( is_singular() && get_post_meta( get_queried_object_id(), '_evt_noindex', true ) ) {
		$noindex = true;
	}
	if ( $noindex ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	} else {
		$robots['index']             = true;
		$robots['follow']            = true;
		$robots['max-image-preview'] = 'large';
		$robots['max-snippet']       = '-1';
		$robots['max-video-preview'] = '-1';
	}
	return $robots;
}

/** The ID of the post that represents the current view (page for posts, front page, singular). */
function evt_context_post_id() {
	if ( is_front_page() && get_option( 'page_on_front' ) ) {
		return (int) get_option( 'page_on_front' );
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return (int) get_option( 'page_for_posts' );
	}
	if ( is_singular() ) {
		return get_queried_object_id();
	}
	return 0;
}

/** Meta description for the current view. */
function evt_meta_description() {
	$desc = '';
	$pid  = evt_context_post_id();
	if ( $pid ) {
		$desc = get_post_meta( $pid, '_evt_seo_desc', true );
		if ( ! $desc ) {
			$p = get_post( $pid );
			if ( $p && $p->post_excerpt ) {
				$desc = $p->post_excerpt;
			} elseif ( $p ) {
				$text = strip_shortcodes( $p->post_content );
				$text = wp_strip_all_tags( preg_replace( '#<!--.*?-->#s', '', $text ) );
				$desc = $text ? wp_trim_words( $text, 28, '…' ) : '';
			}
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
		if ( ! $desc ) {
			/* translators: 1: term name, 2: company */
			$desc = sprintf( __( 'Articles about %1$s from the %2$s team in Pune: guides, insights and best practices.', 'evolotech' ), single_term_title( '', false ), evt_opt( 'company_name' ) );
		}
	}
	if ( ! $desc ) {
		$desc = evt_opt( 'geo_llms_intro' ) ? evt_opt( 'geo_llms_intro' ) : get_bloginfo( 'description' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $desc ) ) );
	if ( mb_strlen( $desc ) > 160 ) {
		$cut  = mb_substr( $desc, 0, 157 );
		$stop = max( mb_strrpos( $cut, '. ' ), mb_strrpos( $cut, '! ' ), mb_strrpos( $cut, '? ' ) );
		$desc = $stop && $stop > 100 ? mb_substr( $cut, 0, $stop + 1 ) : rtrim( mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) ), ' ,.;:-' ) . '…';
	}
	return $desc;
}

/** Canonical URL for the current view. */
function evt_canonical_url() {
	$pid = evt_context_post_id();
	if ( $pid ) {
		$custom = get_post_meta( $pid, '_evt_canonical', true );
		if ( $custom ) {
			return $custom;
		}
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		$url  = get_permalink( $pid );
		$page = (int) get_query_var( 'page' );
		if ( $page > 1 ) {
			$url = trailingslashit( $url ) . user_trailingslashit( (string) $page, 'single_paged' );
		}
		return $url;
	}
	if ( is_home() || is_archive() ) {
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		$base  = is_home() ? get_permalink( (int) get_option( 'page_for_posts' ) ) : ( is_category() || is_tag() || is_tax() ? get_term_link( get_queried_object() ) : '' );
		if ( $base && ! is_wp_error( $base ) ) {
			return $paged > 1 ? get_pagenum_link( $paged ) : $base;
		}
	}
	return '';
}

/** Share image URL, width and height. */
function evt_share_image() {
	$pid = evt_context_post_id();
	$id  = 0;
	if ( $pid ) {
		$id = (int) get_post_meta( $pid, '_evt_og_image', true );
		if ( ! $id && has_post_thumbnail( $pid ) ) {
			$id = (int) get_post_thumbnail_id( $pid );
		}
	}
	if ( ! $id ) {
		$id = (int) evt_opt( 'default_og_image' );
	}
	if ( $id ) {
		$img = wp_get_attachment_image_src( $id, 'evt-og' );
		if ( $img ) {
			return array(
				'url'    => $img[0],
				'width'  => $img[1],
				'height' => $img[2],
				'alt'    => get_post_meta( $id, '_wp_attachment_image_alt', true ),
				'type'   => get_post_mime_type( $id ),
			);
		}
	}
	// Fallback: the bundled 1200×675 share image (never the wide logo).
	$file = EVT_DIR . '/assets/demo/og-default.jpg';
	if ( file_exists( $file ) ) {
		return array( 'url' => EVT_URI . '/assets/demo/og-default.jpg', 'width' => 1200, 'height' => 675, 'alt' => evt_opt( 'company_name' ), 'type' => 'image/jpeg' );
	}
	return array();
}

/** Title used for social cards. */
function evt_social_title() {
	$pid = evt_context_post_id();
	if ( $pid ) {
		$t = get_post_meta( $pid, '_evt_seo_title', true );
		if ( $t ) {
			return $t;
		}
	}
	return wp_get_document_title();
}

function evt_seo_head() {
	$desc      = evt_meta_description();
	$canonical = evt_canonical_url();
	$title     = evt_social_title();
	$img       = evt_share_image();
	$site      = evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' );
	$type      = is_singular( 'post' ) ? 'article' : 'website';
	$locale    = str_replace( '-', '_', get_bloginfo( 'language' ) );

	echo "\n<!-- EvoloTech SEO -->\n";
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $canonical ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
		printf( '<link rel="alternate" hreflang="%1$s" href="%2$s">' . "\n", esc_attr( strtolower( get_bloginfo( 'language' ) ) ), esc_url( $canonical ) );
		printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( $canonical ) );
	}

	// Pagination hints for listing pages.
	if ( is_home() || is_archive() ) {
		global $wp_query;
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		if ( $paged > 1 ) {
			printf( '<link rel="prev" href="%s">' . "\n", esc_url( get_pagenum_link( $paged - 1 ) ) );
		}
		if ( $paged < (int) $wp_query->max_num_pages ) {
			printf( '<link rel="next" href="%s">' . "\n", esc_url( get_pagenum_link( $paged + 1 ) ) );
		}
	}

	// Open Graph.
	$og = array(
		'og:locale'      => $locale ? $locale : 'en_IN',
		'og:type'        => $type,
		'og:site_name'   => $site,
		'og:title'       => $title,
		'og:description' => $desc,
		'og:url'         => $canonical,
	);
	foreach ( $og as $k => $v ) {
		if ( $v ) {
			printf( '<meta property="%1$s" content="%2$s">' . "\n", esc_attr( $k ), esc_attr( $v ) );
		}
	}
	if ( $img ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img['url'] ) );
		printf( '<meta property="og:image:secure_url" content="%s">' . "\n", esc_url( set_url_scheme( $img['url'], 'https' ) ) );
		printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $img['width'] );
		printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $img['height'] );
		if ( $img['type'] ) {
			printf( '<meta property="og:image:type" content="%s">' . "\n", esc_attr( $img['type'] ) );
		}
		printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( $img['alt'] ? $img['alt'] : $title ) );
	}
	if ( is_singular( 'post' ) ) {
		$pid = get_queried_object_id();
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( 'c', $pid ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( 'c', $pid ) ) );
		printf( '<meta property="og:updated_time" content="%s">' . "\n", esc_attr( get_the_modified_date( 'c', $pid ) ) );
		printf( '<meta property="article:author" content="%s">' . "\n", esc_attr( get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $pid ) ) ) );
		foreach ( get_the_category( $pid ) as $cat ) {
			printf( '<meta property="article:section" content="%s">' . "\n", esc_attr( $cat->name ) );
			break;
		}
		foreach ( (array) get_the_tags( $pid ) as $tag ) {
			if ( $tag ) {
				printf( '<meta property="article:tag" content="%s">' . "\n", esc_attr( $tag->name ) );
			}
		}
		if ( evt_opt( 'social_facebook' ) ) {
			printf( '<meta property="article:publisher" content="%s">' . "\n", esc_url( evt_opt( 'social_facebook' ) ) );
		}
	}

	// Twitter / X.
	echo '<meta name="twitter:card" content="' . ( $img ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $img ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $img['url'] ) );
		printf( '<meta name="twitter:image:alt" content="%s">' . "\n", esc_attr( $img['alt'] ? $img['alt'] : $title ) );
	}
	if ( evt_opt( 'twitter_handle' ) ) {
		printf( '<meta name="twitter:site" content="@%s">' . "\n", esc_attr( ltrim( evt_opt( 'twitter_handle' ), '@' ) ) );
	}
	if ( is_singular( 'post' ) ) {
		echo '<meta name="twitter:label1" content="' . esc_attr__( 'Reading time', 'evolotech' ) . '">' . "\n";
		/* translators: %d: minutes */
		echo '<meta name="twitter:data1" content="' . esc_attr( sprintf( __( '%d minutes', 'evolotech' ), evt_reading_time( get_queried_object_id() ) ) ) . '">' . "\n";
	}

	// Verification codes.
	if ( evt_opt( 'google_verification' ) ) {
		printf( '<meta name="google-site-verification" content="%s">' . "\n", esc_attr( evt_opt( 'google_verification' ) ) );
	}
	if ( evt_opt( 'bing_verification' ) ) {
		printf( '<meta name="msvalidate.01" content="%s">' . "\n", esc_attr( evt_opt( 'bing_verification' ) ) );
	}
	echo "<!-- /EvoloTech SEO -->\n";
}

// Geo meta tags (local SEO) are useful even with an SEO plugin, so they are always printed.
add_action( 'wp_head', 'evt_geo_meta', 3 );
function evt_geo_meta() {
	if ( evt_opt( 'region_code' ) ) {
		printf( '<meta name="geo.region" content="%s">' . "\n", esc_attr( evt_opt( 'region_code' ) ) );
	}
	if ( evt_opt( 'locality' ) ) {
		printf( '<meta name="geo.placename" content="%s">' . "\n", esc_attr( evt_opt( 'locality' ) ) );
	}
	if ( evt_opt( 'latitude' ) && evt_opt( 'longitude' ) ) {
		printf( '<meta name="geo.position" content="%1$s;%2$s">' . "\n", esc_attr( evt_opt( 'latitude' ) ), esc_attr( evt_opt( 'longitude' ) ) );
		printf( '<meta name="ICBM" content="%1$s, %2$s">' . "\n", esc_attr( evt_opt( 'latitude' ) ), esc_attr( evt_opt( 'longitude' ) ) );
	}
}

// Google Analytics 4 (optional), loaded after the page is interactive.
add_action( 'wp_head', static function () {
	$id = evt_opt( 'ga4_id' );
	if ( ! $id || is_user_logged_in() ) {
		return;
	}
	printf(
		"<script async src=\"https://www.googletagmanager.com/gtag/js?id=%1\$s\"></script>\n<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%1\$s');</script>\n",
		esc_attr( $id )
	);
}, 20 );

// Images in content without alt text (or with an empty alt) get a descriptive fallback.
add_filter( 'the_content', static function ( $content ) {
	if ( false === stripos( $content, '<img' ) ) {
		return $content;
	}
	$title = esc_attr( evt_plain_title( get_post() ) );
	$content = preg_replace( '#<img(?![^>]*\balt=)([^>]*)>#i', '<img alt="' . $title . '"$1>', $content );
	return preg_replace( '#(<img[^>]*\balt=)(""|\'\')#i', '$1"' . $title . '"', $content );
}, 30 );

// Every media-library image gets alt text: its own alt, else its title, else the post it belongs to.
add_filter( 'wp_get_attachment_image_attributes', static function ( $attr, $attachment ) {
	if ( isset( $attr['alt'] ) && '' !== trim( $attr['alt'] ) ) {
		return $attr;
	}
	$alt = trim( (string) get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ) );
	if ( '' === $alt ) {
		$alt = trim( wp_strip_all_tags( $attachment->post_title ) );
		if ( '' === $alt || preg_match( '/^(img|image|dsc|screenshot|photo)?[-_ ]?\d/i', $alt ) || preg_match( '/^[a-z0-9]+([-_][a-z0-9]+)+$/i', $alt ) ) {
			$alt = $attachment->post_parent ? evt_plain_title( $attachment->post_parent ) : '';
		}
	}
	if ( '' === $alt ) {
		$alt = in_the_loop() ? evt_plain_title( get_post() ) : ( evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' ) );
	}
	$attr['alt'] = $alt;
	return $attr;
}, 20, 2 );

// Avatars (comments, author box) always have alt text.
add_filter( 'get_avatar', static function ( $avatar, $id_or_email, $size, $default, $alt ) {
	if ( '' !== (string) $alt ) {
		return $avatar;
	}
	$user = is_object( $id_or_email ) && isset( $id_or_email->comment_author ) ? $id_or_email->comment_author : ( is_numeric( $id_or_email ) ? get_the_author_meta( 'display_name', (int) $id_or_email ) : '' );
	/* translators: %s: name */
	$text = $user ? sprintf( __( 'Profile picture of %s', 'evolotech' ), $user ) : __( 'Profile picture', 'evolotech' );
	return preg_replace( "#alt=(['\"])\\1#", 'alt="' . esc_attr( $text ) . '"', $avatar );
}, 10, 5 );
