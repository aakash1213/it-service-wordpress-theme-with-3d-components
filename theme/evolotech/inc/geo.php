<?php
/**
 * GEO (Generative Engine Optimisation): /llms.txt and AI-crawler friendly robots.txt.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

add_action( 'parse_request', 'evt_maybe_serve_llms_txt', 0 );
function evt_maybe_serve_llms_txt() {
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH );
	$home = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$home = $home ? $home : '/';
	if ( untrailingslashit( $path ) !== untrailingslashit( $home ) . '/llms.txt' ) {
		return;
	}
	if ( ! evt_opt( 'geo_llms_enabled' ) ) {
		return;
	}
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );
	echo evt_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput -- plain text.
	exit;
}

/** Build llms.txt (https://llmstxt.org/) from live site content. */
function evt_llms_txt() {
	$name  = evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' );
	$lines = array( '# ' . $name, '' );
	$intro = evt_opt( 'geo_llms_intro' ) ? evt_opt( 'geo_llms_intro' ) : get_bloginfo( 'description' );
	$lines[] = '> ' . wp_strip_all_tags( $intro );
	$lines[] = '';

	$facts = array(
		'Legal name'    => evt_opt( 'legal_name' ),
		'Also known as' => evt_opt( 'alternate_names' ),
		'Founded'       => evt_opt( 'founding_date' ),
		'Registration'  => evt_opt( 'registration_id' ),
		'Headquarters'  => evt_address_line(),
		'Phone'         => evt_opt( 'phone' ),
		'Email'         => evt_opt( 'email' ),
		'Hours'         => evt_opt( 'hours' ),
		'Areas served'  => evt_opt( 'area_served' ),
		'Website'       => home_url( '/' ),
		'Google Business Profile' => evt_opt( 'gbp_url' ),
	);
	$lines[] = '## Key facts';
	$lines[] = '';
	foreach ( $facts as $k => $v ) {
		if ( $v ) {
			$lines[] = '- ' . $k . ': ' . $v;
		}
	}
	$lines[] = '';

	$services = get_posts( array( 'post_type' => 'evt_service', 'posts_per_page' => 50, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( $services ) {
		$lines[] = '## Services';
		$lines[] = '';
		foreach ( $services as $s ) {
			$lines[] = '- [' . html_entity_decode( get_the_title( $s ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $s ) . '): ' . wp_strip_all_tags( get_the_excerpt( $s ) );
		}
		$lines[] = '';
	}

	$products = get_posts( array( 'post_type' => 'evt_product', 'posts_per_page' => 50, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( $products ) {
		$lines[] = '## Ready-to-use software products';
		$lines[] = '';
		foreach ( $products as $s ) {
			$lines[] = '- [' . html_entity_decode( get_the_title( $s ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $s ) . '): ' . wp_strip_all_tags( get_the_excerpt( $s ) );
		}
		$lines[] = '';
	}

	$pages = get_pages( array( 'sort_column' => 'menu_order', 'exclude' => array( (int) get_option( 'page_on_front' ) ) ) );
	if ( $pages ) {
		$lines[] = '## Pages';
		$lines[] = '';
		foreach ( $pages as $p ) {
			if ( get_post_meta( $p->ID, '_evt_noindex', true ) ) {
				continue;
			}
			$d       = get_post_meta( $p->ID, '_evt_seo_desc', true );
			$lines[] = '- [' . html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $p ) . ')' . ( $d ? ': ' . $d : '' );
		}
		$lines[] = '';
	}

	$posts = get_posts( array( 'posts_per_page' => 20, 'no_found_rows' => true ) );
	if ( $posts ) {
		$lines[] = '## Articles';
		$lines[] = '';
		foreach ( $posts as $p ) {
			$lines[] = '- [' . html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $p ) . '): ' . wp_strip_all_tags( get_the_excerpt( $p ) );
		}
		$lines[] = '';
	}

	$faqs = evt_get_faq_group( '', 15 );
	if ( $faqs ) {
		$lines[] = '## Frequently asked questions';
		$lines[] = '';
		foreach ( $faqs as $f ) {
			$lines[] = '### ' . $f['q'];
			$lines[] = trim( wp_strip_all_tags( $f['a'] ) );
			$lines[] = '';
		}
	}

	$social = evt_social_links();
	if ( $social ) {
		$lines[] = '## Profiles';
		$lines[] = '';
		foreach ( $social as $s ) {
			$lines[] = '- ' . $s['label'] . ': ' . $s['url'];
		}
		$lines[] = '';
	}
	$lines[] = '## Optional';
	$lines[] = '';
	$lines[] = '- [XML sitemap](' . home_url( '/wp-sitemap.xml' ) . ')';
	return implode( "\n", $lines ) . "\n";
}

add_filter( 'robots_txt', 'evt_robots_txt', 20, 2 );
function evt_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$rules = "Disallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?s=\nDisallow: /search/\n";
	$out   = "User-agent: *\n" . $rules . "\n";
	// AI search and assistant crawlers are explicitly welcome (GEO).
	foreach ( array( 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended' ) as $bot ) {
		$out .= "User-agent: {$bot}\nAllow: /\n" . $rules . "\n";
	}
	if ( evt_opt( 'geo_llms_enabled' ) ) {
		$out .= '# Summary for AI assistants: ' . home_url( '/llms.txt' ) . "\n";
	}
	$out .= 'Sitemap: ' . home_url( '/wp-sitemap.xml' ) . "\n";
	return $out;
}
