<?php
/**
 * SEO fixes from the December 2026 audit: title length, robots.txt, sitemaps, legacy redirects,
 * security headers, contact links, comment login links, script loading and cooperation
 * with Yoast SEO / All in One SEO when one of them is active.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Titles: keep default titles within 60 characters by dropping the site name
 * when "Page title | Site name" would be too long.
 * ---------------------------------------------------------------------- */
add_filter( 'document_title_parts', static function ( $parts ) {
	if ( empty( $parts['title'] ) || empty( $parts['site'] ) ) {
		return $parts;
	}
	$full = wp_strip_all_tags( html_entity_decode( $parts['title'] . ' | ' . $parts['site'], ENT_QUOTES, 'UTF-8' ) );
	if ( mb_strlen( $full ) > 60 ) {
		unset( $parts['site'] );
	}
	return $parts;
}, 20 );

/* -------------------------------------------------------------------------
 * Contact links that pre-select a service use a #fragment instead of a query
 * string, so search engines do not crawl dozens of duplicate contact URLs.
 * ---------------------------------------------------------------------- */
function evt_contact_service_url( $service, $contact_page ) {
	$service = wp_strip_all_tags( html_entity_decode( (string) $service, ENT_QUOTES, 'UTF-8' ) );
	return get_permalink( $contact_page ) . '#service=' . rawurlencode( $service );
}

// Old ?service= URLs point search engines at the clean contact page.
add_action( 'wp_head', static function () {
	if ( isset( $_GET['service'] ) && is_page() ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}
}, 1 );

/* -------------------------------------------------------------------------
 * robots.txt: one well-formed file (runs last, so plugin or orphan rules are replaced).
 * ---------------------------------------------------------------------- */
function evt_sitemap_url() {
	if ( defined( 'WPSEO_VERSION' ) && class_exists( 'WPSEO_Options' ) && WPSEO_Options::get( 'enable_xml_sitemap' ) ) {
		return home_url( '/sitemap_index.xml' );
	}
	if ( defined( 'AIOSEO_VERSION' ) ) {
		return home_url( '/sitemap.xml' );
	}
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return home_url( '/sitemap_index.xml' );
	}
	return home_url( '/wp-sitemap.xml' );
}

remove_filter( 'robots_txt', 'evt_robots_txt', 20 );
add_filter( 'robots_txt', 'evt_robots_txt_clean', PHP_INT_MAX, 2 );
function evt_robots_txt_clean( $output, $public ) {
	if ( ! $public ) {
		return "User-agent: *\nDisallow: /\n";
	}
	$path  = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$path  = $path ? trailingslashit( $path ) : '/';
	$rules = "Disallow: {$path}wp-admin/\nAllow: {$path}wp-admin/admin-ajax.php\nDisallow: {$path}?s=\nDisallow: {$path}search/\nDisallow: {$path}*?replytocom=\n";
	$out   = "User-agent: *\n" . $rules . "\n";
	// AI search and assistant crawlers are explicitly welcome (GEO).
	$bots = array( 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended' );
	$out .= 'User-agent: ' . implode( "\nUser-agent: ", $bots ) . "\n" . $rules . "\n";
	if ( evt_opt( 'geo_llms_enabled' ) ) {
		$out .= '# Summary for AI assistants: ' . home_url( '/llms.txt' ) . "\n";
	}
	$out .= 'Sitemap: ' . evt_sitemap_url() . "\n";
	return $out;
}

/* -------------------------------------------------------------------------
 * Sitemaps: no tag archives, no author archives, no noindexed or redirecting items.
 * ---------------------------------------------------------------------- */
add_filter( 'wp_sitemaps_taxonomies', static function ( $taxonomies ) {
	foreach ( array( 'post_tag', 'evt_faq_group', 'post_format' ) as $tax ) {
		unset( $taxonomies[ $tax ] );
	}
	return $taxonomies;
} );
add_filter( 'wp_sitemaps_add_provider', static function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', static function ( $types ) {
	foreach ( array( 'evt_faq', 'evt_testimonial', 'evt_industry', 'evt_partner', 'evt_project', 'attachment' ) as $type ) {
		unset( $types[ $type ] );
	}
	return $types;
} );
add_filter( 'wp_sitemaps_posts_query_args', static function ( $args ) {
	$args['meta_query']   = isset( $args['meta_query'] ) ? (array) $args['meta_query'] : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
	$args['meta_query'][] = array( 'key' => '_evt_noindex', 'compare' => 'NOT EXISTS' );
	return $args;
}, 20 );
// Last-modified dates for categories and other terms (the newest post in each).
add_filter( 'wp_sitemaps_taxonomies_entry', static function ( $entry, $term_id, $taxonomy ) {
	$latest = get_posts( array( 'posts_per_page' => 1, 'post_type' => 'any', 'no_found_rows' => true, 'orderby' => 'modified', 'tax_query' => array( array( 'taxonomy' => $taxonomy, 'terms' => $term_id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $latest ) {
		$entry['lastmod'] = get_post_modified_time( 'c', true, $latest[0] );
	}
	return $entry;
}, 10, 3 );

// The same rules for Yoast SEO's sitemaps.
add_filter( 'wpseo_sitemap_exclude_taxonomy', static function ( $exclude, $taxonomy ) {
	return in_array( $taxonomy, array( 'post_tag', 'evt_faq_group', 'post_format' ), true ) ? true : $exclude;
}, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_post_type', static function ( $exclude, $type ) {
	return in_array( $type, array( 'evt_faq', 'evt_testimonial', 'evt_industry', 'evt_partner', 'evt_project' ), true ) ? true : $exclude;
}, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', static function ( $ids ) {
	return array_merge( (array) $ids, evt_seo_excluded_ids() );
} );
// All in One SEO sitemaps.
add_filter( 'aioseo_sitemap_exclude_posts', static function ( $ids ) {
	return array_merge( (array) $ids, evt_seo_excluded_ids() );
} );

/** Posts that should never be in a sitemap: services that redirect to a landing page and noindexed items. */
function evt_seo_excluded_ids() {
	static $ids = null;
	if ( null === $ids ) {
		$ids = get_posts(
			array(
				'post_type'      => 'any',
				'posts_per_page' => 200,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( 'relation' => 'OR', array( 'key' => '_evt_link', 'compare' => 'EXISTS' ), array( 'key' => '_evt_noindex', 'compare' => 'EXISTS' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
	}
	return array_map( 'intval', $ids );
}

/* -------------------------------------------------------------------------
 * Thin tag archives are noindexed (theme, Yoast and AIOSEO).
 * ---------------------------------------------------------------------- */
add_filter( 'wp_robots', static function ( $robots ) {
	if ( is_tag() || ( is_paged() && ( is_category() || is_tax() ) ) || isset( $_GET['service'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		unset( $robots['index'], $robots['max-image-preview'], $robots['max-snippet'], $robots['max-video-preview'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}, 30 );
add_filter( 'wpseo_robots', static function ( $robots ) {
	return is_tag() ? 'noindex, follow' : $robots;
} );

/* -------------------------------------------------------------------------
 * Legacy URLs from the previous theme: 301 to the matching page instead of a 404.
 * ---------------------------------------------------------------------- */
function evt_legacy_redirects() {
	return apply_filters(
		'evt_legacy_redirects',
		array(
			'tp-services/email-marketing'    => '/services/ivr-sms-email-marketing/',
			'tp-services/speed-optimization' => '/services/shopify-store-optimization/',
			'tp-services/media-marketing'    => '/services/branding-social-media-marketing/',
			'tp-services/marketing-analysis' => '/services/seo-digital-marketing/',
			'tp-services/consumer-product'   => '/products/',
			'tp-services'                    => '/services/',
			'terms-and-conditions-2'         => '/terms-and-conditions/',
		)
	);
}
add_action( 'template_redirect', static function () {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $base && 0 === strpos( $path, $base . '/' ) ) {
		$path = substr( $path, strlen( $base ) + 1 );
	}
	foreach ( evt_legacy_redirects() as $from => $to ) {
		if ( $path === $from || 0 === strpos( $path, $from . '/' ) ) {
			wp_safe_redirect( home_url( $to ), 301 );
			exit;
		}
	}
}, 1 );

/* -------------------------------------------------------------------------
 * Security headers.
 * ---------------------------------------------------------------------- */
add_action( 'send_headers', static function () {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
	if ( is_ssl() && apply_filters( 'evt_send_hsts', true ) ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
} );

/* -------------------------------------------------------------------------
 * Comments: no "Log in to reply" links pointing at the (hidden) login URL.
 * ---------------------------------------------------------------------- */
add_filter( 'comment_reply_link', static function ( $link ) {
	return ( get_option( 'comment_registration' ) && ! is_user_logged_in() ) ? '' : $link;
} );
add_filter( 'comment_form_defaults', static function ( $defaults ) {
	$defaults['must_log_in'] = '<p class="must-log-in">' . esc_html__( 'Comments are open to registered users. Questions about a project? Use our contact page.', 'evolotech' ) . '</p>';
	$defaults['logged_in_as'] = is_user_logged_in() ? '<p class="logged-in-as">' . esc_html( sprintf( /* translators: %s: name */ __( 'Logged in as %s.', 'evolotech' ), wp_get_current_user()->display_name ) ) . '</p>' : '';
	return $defaults;
} );

/* -------------------------------------------------------------------------
 * Logo: a realistic `sizes` value so browsers download a small file.
 * ---------------------------------------------------------------------- */
add_filter( 'get_custom_logo_image_attributes', static function ( $attr ) {
	$attr['sizes'] = '(max-width: 479px) 150px, 190px';
	if ( empty( $attr['alt'] ) ) {
		$attr['alt'] = evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' );
	}
	$attr['fetchpriority'] = 'high';
	unset( $attr['loading'] );
	return $attr;
} );

/* -------------------------------------------------------------------------
 * Assets: Contact Form 7 only on pages that show a form; no jQuery Migrate on the front end.
 * ---------------------------------------------------------------------- */
add_filter( 'wpcf7_load_js', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );
/** Called where a form is rendered: loads Contact Form 7's script in the footer. */
function evt_use_cf7() {
	if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
		wpcf7_enqueue_scripts();
	}
}
add_filter( 'do_shortcode_tag', static function ( $output, $tag ) {
	if ( 'contact-form-7' === $tag || 'contact-form' === $tag ) {
		evt_use_cf7();
	}
	return $output;
}, 10, 2 );

add_action( 'wp_default_scripts', static function ( $scripts ) {
	if ( is_admin() || ! isset( $scripts->registered['jquery'] ) ) {
		return;
	}
	$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
} );

// Block styles are only needed where block content is shown (blog posts, jobs, products, services).
add_action( 'wp_enqueue_scripts', static function () {
	if ( is_front_page() || is_page_template( 'page-templates/landing.php' ) ) {
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}, 100 );

/* -------------------------------------------------------------------------
 * When Yoast SEO or All in One SEO is active they own titles, meta and the main
 * schema graph. The theme then adds only the page-specific schema they do not
 * produce (Service, SoftwareApplication, JobPosting, portfolio ItemList, FAQPage).
 * ---------------------------------------------------------------------- */
add_filter( 'evt_schema_with_seo_plugin', '__return_true' );
add_filter( 'evt_schema_graph', static function ( $graph ) {
	if ( ! evt_seo_disabled() ) {
		return $graph;
	}
	$keep = array( 'Service', 'SoftwareApplication', 'JobPosting', 'ItemList', 'FAQPage' );
	$org  = array(
		'@type' => 'Organization',
		'name'  => evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
	$out = array();
	foreach ( $graph as $node ) {
		if ( ! $node || ! isset( $node['@type'] ) ) {
			continue;
		}
		$types = (array) $node['@type'];
		if ( ! array_intersect( $types, $keep ) ) {
			continue;
		}
		unset( $node['isPartOf'], $node['mainEntityOfPage'] );
		$out[] = evt_schema_inline_org( $node, $org );
	}
	return $out;
} );

/** Replace references to the theme's Organization node (absent when a plugin prints its own) with a small inline object. */
function evt_schema_inline_org( $node, $org ) {
	foreach ( $node as $k => $v ) {
		if ( is_array( $v ) ) {
			if ( isset( $v['@id'] ) && 1 === count( $v ) && evt_schema_org_id() === $v['@id'] ) {
				$node[ $k ] = $org;
			} elseif ( isset( $v['@id'] ) && 1 === count( $v ) ) {
				unset( $node[ $k ] );
			} else {
				$node[ $k ] = evt_schema_inline_org( $v, $org );
			}
		}
	}
	return $node;
}

// Older content may still link to /contact-us/?service=…: rewrite those links to the #service= form.
add_filter( 'the_content', static function ( $content ) {
	return false === strpos( $content, '?service=' ) ? $content : preg_replace( '#(/contact-us/?)\?service=#', '$1#service=', $content );
}, 99 );
