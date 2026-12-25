<?php
/**
 * One-click content importer: Appearance → EvoloTech Setup → Import content.
 *
 * Creates pages, services, blog posts, FAQs, industries, draft testimonials, images,
 * the Contact Form 7 form, menus and Customizer settings. Safe to re-run.
 *
 * Three modes (see evt_import_mode()):
 *  - "update": only updates items that already exist (matched by slug and post type).
 *              Never creates pages, posts, menus or forms. Use this on a live site.
 *  - "create": creates missing items and leaves existing ones untouched.
 *  - "force":  creates missing items and overwrites existing ones.
 * Items whose title, content and excerpt are unchanged are not re-saved, so their
 * "last modified" date (used in sitemaps) stays accurate.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/** Convert simple one-element-per-line HTML into block markup. */
function evt_html_to_blocks( $html ) {
	$out = '';
	if ( ! preg_match_all( '#<(p|h2|h3|h4|ul|ol|blockquote)(\s[^>]*)?>.*?</\1>#s', $html, $m, PREG_SET_ORDER ) ) {
		return $html;
	}
	foreach ( $m as $el ) {
		$tag  = $el[1];
		$full = $el[0];
		switch ( $tag ) {
			case 'p':
				$out .= "<!-- wp:paragraph -->\n{$full}\n<!-- /wp:paragraph -->\n\n";
				break;
			case 'h2':
			case 'h3':
			case 'h4':
				$level = (int) substr( $tag, 1 );
				$full  = preg_replace( '#^<' . $tag . '#', '<' . $tag . ' class="wp-block-heading"', $full );
				$attr  = 2 === $level ? '' : ' {"level":' . $level . '}';
				$out  .= "<!-- wp:heading{$attr} -->\n{$full}\n<!-- /wp:heading -->\n\n";
				break;
			case 'ul':
			case 'ol':
				$ordered = 'ol' === $tag;
				$start   = preg_match( '#start="(\d+)"#', $el[2] ?? '', $sm ) ? (int) $sm[1] : 0;
				$attrs   = array();
				if ( $ordered ) {
					$attrs['ordered'] = true;
				}
				if ( $start ) {
					$attrs['start'] = $start;
				}
				$inner = preg_replace( '#^<' . $tag . '[^>]*>|</' . $tag . '>$#', '', $full );
				$items = '';
				preg_match_all( '#<li>(.*?)</li>#s', $inner, $lis );
				foreach ( $lis[1] as $li ) {
					$items .= "<!-- wp:list-item -->\n<li>{$li}</li>\n<!-- /wp:list-item -->\n";
				}
				$open = '<' . $tag . ' class="wp-block-list"' . ( $start ? ' start="' . $start . '"' : '' ) . '>';
				$out .= '<!-- wp:list' . ( $attrs ? ' ' . wp_json_encode( $attrs ) : '' ) . " -->\n{$open}\n{$items}</{$tag}>\n<!-- /wp:list -->\n\n";
				break;
			case 'blockquote':
				$out .= "<!-- wp:quote -->\n" . str_replace( '<blockquote', '<blockquote class="wp-block-quote"', $full ) . "\n<!-- /wp:quote -->\n\n";
				break;
		}
	}
	return $out;
}

/** Find an existing post by slug and type. */
function evt_find_post( $slug, $type ) {
	$p = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => $type,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		)
	);
	return $p ? $p[0] : null;
}

/**
 * Current import mode: "update", "create" or "force".
 *
 * @param string|null $set New mode.
 */
function evt_import_mode( $set = null ) {
	static $mode = 'create';
	if ( null !== $set && in_array( $set, array( 'update', 'create', 'force' ), true ) ) {
		$mode = $set;
	}
	return $mode;
}

/** True when the importer may create new posts, pages, menus and forms. */
function evt_import_can_create() {
	return 'update' !== evt_import_mode();
}

/** The first candidate title that fits in 60 characters (or the last one). */
function evt_fit_title( $candidates ) {
	foreach ( $candidates as $t ) {
		if ( mb_strlen( $t ) <= 60 ) {
			return $t;
		}
	}
	return end( $candidates );
}

/** SEO title/description overrides keyed by "post_type:slug". */
function evt_import_seo_overrides() {
	static $map = null;
	if ( null === $map ) {
		$map = require EVT_DIR . '/inc/demo/seo.php';
	}
	return $map;
}

/**
 * Copy an SEO title and description into the fields of Yoast SEO and All in One SEO too,
 * so the values are used whichever of them is active (or activated later).
 */
function evt_sync_plugin_seo( $post_id, $title, $desc ) {
	if ( $title ) {
		update_post_meta( $post_id, '_yoast_wpseo_title', $title );
		update_post_meta( $post_id, '_aioseo_title', $title );
	}
	if ( $desc ) {
		update_post_meta( $post_id, '_yoast_wpseo_metadesc', $desc );
		update_post_meta( $post_id, '_aioseo_description', $desc );
	}
	global $wpdb;
	$table = $wpdb->prefix . 'aioseo_posts';
	if ( ( $title || $desc ) && $table === $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$row  = array_filter( array( 'title' => $title, 'description' => $desc ) );
		$now  = current_time( 'mysql', true );
		$have = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE post_id = %d", $post_id ) ); // phpcs:ignore WordPress.DB
		if ( $have ) {
			$wpdb->update( $table, $row + array( 'updated' => $now ), array( 'post_id' => $post_id ) ); // phpcs:ignore WordPress.DB
		} else {
			$wpdb->insert( $table, $row + array( 'post_id' => $post_id, 'created' => $now, 'updated' => $now ) ); // phpcs:ignore WordPress.DB
		}
	}
}

/**
 * Insert or update a post, following evt_import_mode(). Returns the post ID, or 0 when skipped.
 *
 * Existing posts keep their status, author, publish date and slug; only the title, content,
 * excerpt, order and meta are updated, and the post is re-saved only if something changed.
 */
function evt_upsert_post( $args, $meta, $force, &$log ) {
	$mode     = evt_import_mode();
	$existing = evt_find_post( $args['post_name'], $args['post_type'] );

	// SEO titles and descriptions from the audit.
	$seo = evt_import_seo_overrides();
	$key = $args['post_type'] . ':' . $args['post_name'];
	if ( isset( $seo[ $key ] ) ) {
		$meta['_evt_seo_title'] = $seo[ $key ][0];
		if ( '' !== $seo[ $key ][1] ) {
			$meta['_evt_seo_desc'] = $seo[ $key ][1];
		}
	}

	if ( ! $existing ) {
		if ( ! evt_import_can_create() ) {
			return 0;
		}
		$args = wp_parse_args( $args, array( 'post_status' => 'publish', 'post_author' => evt_import_author() ) );
		$id   = wp_insert_post( wp_slash( $args ), true );
	} else {
		// WordPress creates a draft "Privacy Policy" page on install: take it over instead of skipping.
		$is_core_draft = 'page' === $existing->post_type && 'draft' === $existing->post_status && 'privacy-policy' === $existing->post_name;
		if ( 'create' === $mode && ! $is_core_draft ) {
			return 0;
		}
		$changes = array();
		foreach ( array( 'post_title', 'post_content', 'post_excerpt', 'menu_order', 'comment_status' ) as $field ) {
			if ( isset( $args[ $field ] ) && (string) $args[ $field ] !== (string) $existing->$field ) {
				$changes[ $field ] = $args[ $field ];
			}
		}
		if ( $is_core_draft ) {
			$changes['post_status'] = 'publish';
		}
		if ( isset( $args['post_category'] ) ) {
			wp_set_post_categories( $existing->ID, $args['post_category'] );
		}
		$id = $existing->ID;
		if ( $changes ) {
			$changes['ID'] = $id;
			$id            = wp_update_post( wp_slash( $changes ), true );
		}
	}
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	foreach ( $meta as $k => $v ) {
		if ( '' === $v || null === $v || array() === $v ) {
			continue;
		}
		update_post_meta( $id, $k, $v );
	}
	if ( ! empty( $meta['_evt_seo_title'] ) || ! empty( $meta['_evt_seo_desc'] ) ) {
		evt_sync_plugin_seo( $id, isset( $meta['_evt_seo_title'] ) ? $meta['_evt_seo_title'] : '', isset( $meta['_evt_seo_desc'] ) ? $meta['_evt_seo_desc'] : '' );
	}
	$log[] = $args['post_type'] . ':' . $args['post_name'];
	return $id;
}

/**
 * Set a demo image as a post's featured image. In "update" mode an image the post
 * already has is kept, so no new media is added for it.
 */
function evt_import_thumbnail( $post_id, $file, $alt, $title = '' ) {
	if ( ! $post_id || ( 'update' === evt_import_mode() && has_post_thumbnail( $post_id ) ) ) {
		return;
	}
	$img = evt_import_image( $file, $alt, $title );
	if ( $img && (int) get_post_thumbnail_id( $post_id ) !== $img ) {
		set_post_thumbnail( $post_id, $img );
	}
}

function evt_import_author() {
	$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
	return $admins ? $admins[0]->ID : 1;
}

/** Ensure a term exists; returns term_id. */
function evt_ensure_term( $name, $tax, $slug = '' ) {
	$slug = $slug ? $slug : sanitize_title( $name );
	$t    = get_term_by( 'slug', $slug, $tax );
	if ( $t ) {
		return (int) $t->term_id;
	}
	$r = wp_insert_term( $name, $tax, array( 'slug' => $slug ) );
	return is_wp_error( $r ) ? 0 : (int) $r['term_id'];
}

/** Import an image from the theme's demo folder into the media library (once). */
function evt_import_image( $file, $alt, $title = '' ) {
	$path = EVT_DIR . '/assets/demo/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'meta_key'       => '_evt_demo_file', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_upload_bits( 'evolotech-' . basename( $file ), null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title ? $title : $alt,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_evt_demo_file', $file );
	return (int) $id;
}

/**
 * Run the import.
 *
 * @param string|bool $mode "update" (only update existing items, never create), "create"
 *                          (add missing items, keep existing) or "force" (add and overwrite).
 *                          true/false are accepted for "force"/"create".
 * @return string[] Log of created/updated items.
 */
function evt_import_content( $mode = 'create' ) {
	if ( is_bool( $mode ) ) {
		$mode = $mode ? 'force' : 'create';
	}
	evt_import_mode( $mode );
	$force  = 'create' !== $mode;
	$update = 'update' === $mode;
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore
	}
	$log  = array();
	$data = require EVT_DIR . '/inc/demo/pages.php';

	// 1. Customizer settings (only fill empty ones unless forced).
	foreach ( $data['settings'] as $key => $value ) {
		if ( 'force' === $mode || '' === get_theme_mod( 'evt_' . $key, '' ) ) {
			set_theme_mod( 'evt_' . $key, $value );
		}
	}

	// 2. Site options (left alone in "update" mode so live URLs and settings never change).
	if ( ! $update ) {
		update_option( 'blogname', $data['settings']['company_name'] );
		update_option( 'blogdescription', $data['settings']['tagline'] );
		update_option( 'timezone_string', 'Asia/Kolkata' );
		update_option( 'date_format', 'F j, Y' );
		update_option( 'posts_per_page', 9 );
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/blog/%postname%/' );
		$wp_rewrite->set_category_base( '' );
		update_option( 'WPLANG', '' );
	}

	// Author profile used on blog posts.
	$author = evt_import_author();
	$user   = get_userdata( $author );
	if ( $user && ! $update && ( 'force' === $mode || in_array( $user->display_name, array( 'admin', $user->user_login ), true ) ) ) {
		wp_update_user( array( 'ID' => $author, 'display_name' => 'EvoloTech Team', 'nickname' => 'EvoloTech Team', 'first_name' => 'EvoloTech', 'last_name' => 'Team' ) );
		update_user_meta( $author, 'description', 'The EvoloTech team of developers, designers and digital marketers in Pune has built software, websites and mobile apps for businesses since 2015.' );
	}

	// 3. Images.
	if ( 'force' === $mode || ! get_theme_mod( 'evt_default_og_image' ) ) {
		$og = evt_import_image( 'og-default.jpg', 'EvoloTech Software: software, web and mobile app development company in Pune', 'EvoloTech default share image' );
		if ( $og ) {
			set_theme_mod( 'evt_default_og_image', $og );
		}
	}
	if ( 'force' === $mode || ! get_theme_mod( 'custom_logo' ) ) {
		$logo = evt_import_image( '../brand/logo.webp', 'EvoloTech Software logo', 'EvoloTech Software logo' );
		if ( $logo ) {
			set_theme_mod( 'custom_logo', $logo );
		}
	}
	if ( 'force' === $mode || ! get_option( 'site_icon' ) ) {
		$icon = evt_import_image( '../brand/icon-512.png', 'EvoloTech icon', 'EvoloTech site icon' );
		if ( $icon ) {
			update_option( 'site_icon', $icon );
		}
	}

	// The home page includes the featured-work section added in theme v3.
	if ( isset( $data['pages']['home'] ) && false === strpos( $data['pages']['home']['content'], '[evt_portfolio' ) ) {
		$data['pages']['home']['content'] = evt_home_with_portfolio( $data['pages']['home']['content'] );
	}

	// 4. Pages.
	$page_ids = array();
	$order    = 0;
	foreach ( $data['pages'] as $slug => $p ) {
		$order++;
		$id = evt_upsert_post(
			array(
				'post_type'    => 'page',
				'post_name'    => $slug,
				'post_title'   => $p['title'],
				'post_content' => $p['content'],
				'menu_order'   => $order,
				'comment_status' => 'closed',
			),
			array(
				'_evt_kicker'      => isset( $p['kicker'] ) ? $p['kicker'] : '',
				'_evt_subtitle'    => isset( $p['subtitle'] ) ? $p['subtitle'] : '',
				'_evt_seo_title'   => isset( $p['seo_title'] ) ? $p['seo_title'] : '',
				'_evt_seo_desc'    => isset( $p['seo_desc'] ) ? $p['seo_desc'] : '',
				'_evt_schema_type' => isset( $p['schema'] ) ? $p['schema'] : '',
				'_evt_faqs'        => isset( $p['faqs'] ) ? $p['faqs'] : '',
				'_wp_page_template' => isset( $p['template'] ) ? $p['template'] : '',
			),
			$force,
			$log
		);
		$page_ids[ $slug ] = $id ? $id : ( evt_find_post( $slug, 'page' ) ? evt_find_post( $slug, 'page' )->ID : 0 );
	}
	if ( $page_ids['home'] && ! $update ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		update_post_meta( $page_ids['home'], '_wp_page_template', 'page-templates/landing.php' );
	}
	if ( $page_ids['blog'] && ! $update ) {
		update_option( 'page_for_posts', $page_ids['blog'] );
	}
	if ( $page_ids['privacy-policy'] && ! $update ) {
		update_option( 'wp_page_for_privacy_policy', $page_ids['privacy-policy'] );
	}
	// Remove the default "Sample Page" and "Hello world!" post (not in "update" mode).
	foreach ( $update ? array() : array( array( 'sample-page', 'page' ), array( 'hello-world', 'post' ) ) as $default ) {
		$d = evt_find_post( $default[0], $default[1] );
		if ( $d ) {
			wp_delete_post( $d->ID, true );
		}
	}

	// 5. FAQs.
	$i = 0;
	foreach ( $data['faqs'] as $group_slug => $group ) {
		$term = evt_ensure_term( $group['name'], 'evt_faq_group', $group_slug );
		foreach ( $group['items'] as $item ) {
			$i++;
			$id = evt_upsert_post(
				array(
					'post_type'    => 'evt_faq',
					'post_name'    => sanitize_title( $group_slug . '-' . $item[0] ),
					'post_title'   => $item[0],
					'post_content' => $item[1],
					'menu_order'   => $i,
				),
				array(),
				$force,
				$log
			);
			if ( $id && $term ) {
				wp_set_object_terms( $id, array( $term ), 'evt_faq_group' );
			}
		}
	}

	// 6. Industries.
	foreach ( $data['industries'] as $n => $ind ) {
		evt_upsert_post(
			array(
				'post_type'    => 'evt_industry',
				'post_name'    => sanitize_title( $ind[0] ),
				'post_title'   => $ind[0],
				'post_excerpt' => $ind[2],
				'menu_order'   => $n + 1,
			),
			array( '_evt_icon' => $ind[1] ),
			$force,
			$log
		);
	}

	// 7. Sample testimonials, always drafts so nothing unverified is published.
	foreach ( $data['testimonials'] as $n => $t ) {
		evt_upsert_post(
			array(
				'post_type'    => 'evt_testimonial',
				'post_name'    => 'sample-testimonial-' . ( $n + 1 ),
				'post_title'   => $t[0],
				'post_content' => $t[3],
				'post_status'  => 'draft',
				'menu_order'   => $n + 1,
			),
			array( '_evt_role' => $t[1], '_evt_company' => $t[2], '_evt_rating' => 5 ),
			$force,
			$log
		);
	}

	// 8. Services.
	$services = require EVT_DIR . '/inc/demo/services.php';
	$svc_ids  = array();
	$svc_defaults = array( 'intro' => '', 'approach' => '', 'who' => array(), 'why' => '', 'features' => '', 'benefits' => '', 'process' => '', 'tech' => '', 'faqs' => array(), 'link' => '' );
	foreach ( $services as $n => $s ) {
		$s        = array_merge( $svc_defaults, $s );
		$content  = $s['intro'] ? '<p>' . esc_html( $s['intro'] ) . '</p>' . "\n" : '<p>' . esc_html( $s['excerpt'] ) . '</p>';
		if ( $s['approach'] ) {
			$content .= '<h2>Our approach to ' . esc_html( strtolower( $s['title'] ) ) . '</h2>' . "\n";
			$content .= '<p>' . esc_html( $s['approach'] ) . '</p>' . "\n";
			$content .= '<h2>Who is it for?</h2>' . "\n";
			$content .= '<ul>' . implode( '', array_map( static function ( $w ) { return '<li>' . esc_html( $w ) . '</li>'; }, $s['who'] ) ) . '</ul>' . "\n";
			$content .= '<h2>Why choose EvoloTech?</h2>' . "\n";
			$content .= '<p>' . esc_html( $s['why'] ) . '</p>';
		}
		$id       = evt_upsert_post(
			array(
				'post_type'    => 'evt_service',
				'post_name'    => $s['slug'],
				'post_title'   => $s['title'],
				'post_excerpt' => $s['excerpt'],
				'post_content' => evt_html_to_blocks( $content ),
				'menu_order'   => $n + 1,
			),
			array(
				'_evt_icon'         => $s['icon'],
				'_evt_tagline'      => $s['tagline'],
				'_evt_service_type' => $s['type'],
				'_evt_features'     => $s['features'],
				'_evt_benefits'     => $s['benefits'],
				'_evt_process'      => $s['process'],
				'_evt_technologies' => $s['tech'],
				'_evt_featured'     => $s['featured'] ? true : '',
				'_evt_faqs'         => $s['faqs'],
				'_evt_seo_title'    => $s['seo_title'],
				'_evt_seo_desc'     => $s['seo_desc'],
				'_evt_link'         => $s['link'],
			),
			$force,
			$log
		);
		if ( $id && ! $s['featured'] ) {
			delete_post_meta( $id, '_evt_featured' );
		}
		if ( $id && ! $s['link'] ) {
			delete_post_meta( $id, '_evt_link' );
		}
		if ( $id ) {
			wp_set_object_terms( $id, array( evt_ensure_term( $s['cat'], 'evt_service_cat' ) ), 'evt_service_cat' );
			evt_import_thumbnail( $id, 'service-' . $s['slug'] . '.jpg', $s['title'] . ' services by EvoloTech, Pune' );
		}
		$found = $id ? get_post( $id ) : evt_find_post( $s['slug'], 'evt_service' );
		if ( $found ) {
			$svc_ids[ $s['slug'] ] = $found->ID;
		}
	}

	// 8b. Products.
	$products    = require EVT_DIR . '/inc/demo/products.php';
	$common_faqs = $products['common_faqs'];
	unset( $products['common_faqs'] );
	$prod_ids = array();
	foreach ( array_values( $products ) as $n => $pr ) {
		$id  = evt_upsert_post(
			array(
				'post_type'    => 'evt_product',
				'post_name'    => $pr['slug'],
				'post_title'   => $pr['title'],
				'post_excerpt' => $pr['excerpt'],
				'post_content' => evt_html_to_blocks( str_replace( array( '</p><h2>', '</h2><p>' ), array( "</p>\n<h2>", "</h2>\n<p>" ), $pr['content'] ) ),
				'menu_order'   => $n + 1,
			),
			array(
				'_evt_icon'       => $pr['icon'],
				'_evt_tagline'    => $pr['tagline'],
				'_evt_best_for'   => $pr['best_for'],
				'_evt_features'   => $pr['features'],
				'_evt_modules'    => $pr['modules'],
				'_evt_deployment' => 'Cloud web app: works on desktop, tablet and mobile',
				'_evt_price'      => 'Request a quote',
				'_evt_featured'   => ! empty( $pr['featured'] ) ? true : '',
				'_evt_faqs'       => $common_faqs,
				'_evt_seo_title'  => evt_fit_title( array( $pr['title'] . ': ' . $pr['tagline'] . ' | EvoloTech', $pr['title'] . ': ' . $pr['tagline'], $pr['title'] . ' Software | EvoloTech' ) ),
				'_evt_seo_desc'   => $pr['excerpt'],
			),
			$force,
			$log
		);
		if ( $id ) {
			wp_set_object_terms( $id, array( evt_ensure_term( $pr['cat'], 'evt_product_cat' ) ), 'evt_product_cat' );
			evt_import_thumbnail( $id, 'product-' . $pr['slug'] . '.jpg', $pr['title'] . ' software by EvoloTech' );
		}
		$found = $id ? get_post( $id ) : evt_find_post( $pr['slug'], 'evt_product' );
		if ( $found ) {
			$prod_ids[ $pr['slug'] ] = $found->ID;
		}
	}

	// 9. Blog posts.
	$posts = require EVT_DIR . '/inc/demo/posts.php';
	foreach ( $posts as $p ) {
		$cat = evt_ensure_term( $p['cat'], 'category' );
		$id  = evt_upsert_post(
			array(
				'post_type'     => 'post',
				'post_name'     => $p['slug'],
				'post_title'    => $p['title'],
				'post_excerpt'  => $p['excerpt'],
				'post_content'  => evt_html_to_blocks( $p['content'] ),
				'post_date'     => wp_date( 'Y-m-d H:i:s', time() - $p['days_ago'] * DAY_IN_SECONDS ),
				'post_category' => array( $cat ),
				'comment_status' => 'open',
			),
			array(
				'_evt_faqs'      => $p['faqs'],
				'_evt_seo_title' => $p['seo_title'],
				'_evt_seo_desc'  => $p['seo_desc'],
			),
			$force,
			$log
		);
		if ( $id ) {
			wp_set_post_tags( $id, $p['tags'] );
			evt_import_thumbnail( $id, 'blog-' . $p['image'] . '.jpg', $p['title'] );
		}
	}
	// Remove the empty default category from the blog filters.
	$uncat = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $uncat && 0 === (int) $uncat->count && ! $update ) {
		wp_update_term( $uncat->term_id, 'category', array( 'name' => 'General', 'slug' => 'general' ) );
	}

	// Theme widget areas start empty so the built-in sidebar content is used
	// (WordPress moves the previous theme's widgets into them on activation).
	$sidebars = get_option( 'sidebars_widgets', array() );
	foreach ( $update ? array() : array( 'blog-sidebar', 'footer-extra' ) as $sb ) {
		if ( ! empty( $sidebars[ $sb ] ) ) {
			$sidebars['wp_inactive_widgets'] = array_merge( isset( $sidebars['wp_inactive_widgets'] ) ? (array) $sidebars['wp_inactive_widgets'] : array(), $sidebars[ $sb ] );
			$sidebars[ $sb ] = array();
		}
	}
	update_option( 'sidebars_widgets', $sidebars );

	// 10. Contact Form 7 form.
	evt_import_cf7_form( $services, $data['settings'], $force, $log );

	// 11. Menus.
	evt_import_menus( $page_ids, $svc_ids, $force, $log, $prod_ids );

	// 12. Theme v3 additions (portfolio, careers, partners). Never overwrites existing content.
	evt_import_v3( $force, $log );

	update_option( 'evt_imported', time() );
	update_option( 'evt_import_last', array( 'mode' => $mode, 'time' => time(), 'count' => count( $log ) ), false );
	// Rebuild rewrite rules on the next request, after taxonomies re-register with the new permalink front.
	delete_option( 'rewrite_rules' );
	return $log;
}

function evt_import_cf7_form( $services, $settings, $force, &$log ) {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}
	$existing = (int) get_option( 'evt_cf7_form_id' );
	if ( $existing && get_post( $existing ) && ! $force ) {
		return;
	}
	if ( ! ( $existing && get_post( $existing ) ) && ! evt_import_can_create() ) {
		return;
	}
	$options = array_map(
		static function ( $s ) {
			return '"' . str_replace( '"', '', $s['title'] ) . '"';
		},
		$services
	);
	$form  = '<div class="form-grid">' . "\n";
	$form .= '<p class="form-field"><label for="evt-name">Your name <span aria-hidden="true">*</span></label>[text* your-name id:evt-name autocomplete:name placeholder "Full name"]</p>' . "\n";
	$form .= '<p class="form-field"><label for="evt-email">Email <span aria-hidden="true">*</span></label>[email* your-email id:evt-email autocomplete:email placeholder "you@company.com"]</p>' . "\n";
	$form .= '<p class="form-field"><label for="evt-phone">Phone <span aria-hidden="true">*</span></label>[tel* your-phone id:evt-phone autocomplete:tel placeholder "+91"]</p>' . "\n";
	$form .= '<p class="form-field"><label for="evt-company">Company</label>[text your-company id:evt-company autocomplete:organization placeholder "Company name"]</p>' . "\n";
	$form .= '<p class="form-field form-field--full"><label for="evt-service">Service you are interested in</label>[select your-service id:evt-service default:get include_blank ' . implode( ' ', $options ) . ' "Something else"]</p>' . "\n";
	$form .= '<p class="form-field form-field--full"><label for="evt-message">Project details <span aria-hidden="true">*</span></label>[textarea* your-message id:evt-message x5 placeholder "Tell us about your goals, timeline and budget"]</p>' . "\n";
	$form .= '<p class="form-field form-field--full form-field--consent">[acceptance your-consent] I agree to be contacted about my enquiry. [/acceptance]</p>' . "\n";
	$form .= '<p class="form-field form-field--full">[submit class:btn class:btn--primary "Send enquiry"]</p>' . "\n</div>";

	$cf = $existing && get_post( $existing ) ? WPCF7_ContactForm::get_instance( $existing ) : WPCF7_ContactForm::get_template();
	$cf->set_title( 'EvoloTech enquiry form' );
	$cf->set_properties(
		array(
			'form'     => $form,
			'mail'     => array(
				'active'             => true,
				'subject'            => 'New website enquiry: [your-service] from [your-name]',
				'sender'             => '[_site_title] <wordpress@[_site_domain]>',
				'recipient'          => $settings['email'],
				'body'               => "Name: [your-name]\nEmail: [your-email]\nPhone: [your-phone]\nCompany: [your-company]\nService: [your-service]\n\nMessage:\n[your-message]\n\n--\nSent from [_url]",
				'additional_headers' => 'Reply-To: [your-email]',
				'attachments'        => '',
				'use_html'           => false,
				'exclude_blank'      => true,
			),
			'mail_2'   => array(
				'active'             => true,
				'subject'            => 'Thanks for contacting EvoloTech',
				'sender'             => '[_site_title] <wordpress@[_site_domain]>',
				'recipient'          => '[your-email]',
				'body'               => "Hi [your-name],\n\nThank you for getting in touch. We have received your enquiry about [your-service] and will reply within one working day.\n\nPhone / WhatsApp: " . $settings['phone'] . "\n\nEvoloTech Software\n[_site_url]",
				'additional_headers' => 'Reply-To: ' . $settings['email'],
				'attachments'        => '',
				'use_html'           => false,
				'exclude_blank'      => true,
			),
			'messages' => array_merge(
				wpcf7_messages() ? array_map( static function ( $m ) { return $m['default']; }, wpcf7_messages() ) : array(),
				array( 'mail_sent_ok' => 'Thank you! Your enquiry has been sent. We will get back to you within one working day.' )
			),
		)
	);
	$id = $cf->save();
	if ( $id ) {
		update_option( 'evt_cf7_form_id', $id );
		$log[] = 'wpcf7:' . $id;
	}
}

function evt_import_menus( $pages, $services, $force, &$log, $products = array() ) {
	$menus = array(
		'primary'         => 'Main Menu',
		'footer_services' => 'Services',
		'footer_company'  => 'Company',
		'footer_legal'    => 'Legal',
	);
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	foreach ( $menus as $loc => $name ) {
		$menu = wp_get_nav_menu_object( $name );
		// Menus are only rebuilt in "force" mode; "update" mode never creates or rebuilds menus.
		if ( $menu && 'force' !== evt_import_mode() ) {
			if ( empty( $locations[ $loc ] ) ) {
				$locations[ $loc ] = $menu->term_id;
			}
			continue;
		}
		if ( ! evt_import_can_create() ) {
			continue;
		}
		if ( $menu ) {
			wp_delete_nav_menu( $menu->term_id );
		}
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		$locations[ $loc ] = $menu_id;
		$add_page          = static function ( $slug, $parent = 0, $title = '' ) use ( $menu_id, $pages ) {
			if ( empty( $pages[ $slug ] ) ) {
				return 0;
			}
			return wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object-id' => $pages[ $slug ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $parent,
					'menu-item-title'     => $title,
				)
			);
		};
		$add_service = static function ( $slug, $parent = 0, $desc = '' ) use ( $menu_id, $services ) {
			if ( empty( $services[ $slug ] ) ) {
				return 0;
			}
			return wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object-id'   => $services[ $slug ],
					'menu-item-object'      => 'evt_service',
					'menu-item-type'        => 'post_type',
					'menu-item-status'      => 'publish',
					'menu-item-parent-id'   => $parent,
					'menu-item-description' => $desc,
				)
			);
		};

		switch ( $loc ) {
			case 'primary':
				$custom = static function ( $title, $url, $parent = 0, $desc = '' ) use ( $menu_id ) {
					return wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'       => $title,
							'menu-item-url'         => $url,
							'menu-item-type'        => 'custom',
							'menu-item-status'      => 'publish',
							'menu-item-parent-id'   => $parent,
							'menu-item-description' => $desc,
						)
					);
				};
				$add_page( 'shopify-development-agency', 0, 'Shopify' );
				$ai = $custom( 'AI Agents', '/ai-chatbot-development/' );
				$add_page( 'ai-chatbot-development', $ai, 'AI Chatbots' );
				$add_page( 'ai-voice-calling-agents', $ai, 'Voice & AI Calling Agents' );
				$add_page( 'whatsapp-chatbot-development', $ai, 'WhatsApp Chatbots' );
				$svc    = $add_page( 'services' );
				$groups = array();
				foreach ( array( 'shopify-e-commerce', 'ai-automation', 'software-apps', 'cloud-growth-support' ) as $gslug ) {
					$term = get_term_by( 'slug', $gslug, 'evt_service_cat' );
					if ( $term ) {
						$groups[ $gslug ] = $custom( $term->name, '/services/#' . $gslug, $svc );
					}
				}
				foreach ( $services as $slug => $sid ) {
					$terms = wp_get_object_terms( $sid, 'evt_service_cat', array( 'fields' => 'slugs' ) );
					$g     = ( $terms && isset( $groups[ $terms[0] ] ) ) ? $groups[ $terms[0] ] : $svc;
					$add_service( $slug, $g );
				}
				$prod = $add_page( 'products' );
				foreach ( $products as $pslug => $pid ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-object-id' => $pid,
							'menu-item-object'    => 'evt_product',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
							'menu-item-parent-id' => $prod,
						)
					);
				}
				$about = $add_page( 'about-us', 0, 'About' );
				$add_page( 'about-us', $about, 'About EvoloTech' );
				$add_page( 'clients', $about, 'Clients & Industries' );
				$add_page( 'partnerships', $about );
				$add_page( 'faqs', $about );
				$add_page( 'blog' );
				$add_page( 'contact-us', 0, 'Contact' );
				break;
			case 'footer_services':
				foreach ( array( 'shopify-development', 'shopify-store-optimization', 'shopify-seo-geo', 'ai-chatbot-development', 'ai-voice-calling-agents', 'whatsapp-chatbot', 'custom-software-development', 'mobile-app-development' ) as $slug ) {
					$add_service( $slug );
				}
				break;
			case 'footer_company':
				foreach ( array( 'about-us', 'products', 'clients', 'partnerships', 'blog', 'faqs', 'contact-us' ) as $slug ) {
					$add_page( $slug );
				}
				break;
			case 'footer_legal':
				$add_page( 'privacy-policy' );
				$add_page( 'terms-and-conditions' );
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'  => 'Sitemap',
						'menu-item-url'    => '/wp-sitemap.xml',
						'menu-item-type'   => 'custom',
						'menu-item-status' => 'publish',
					)
				);
				break;
		}
		$log[] = 'menu:' . $name;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Theme v3 content: Portfolio and Careers pages, client projects, job posts (as drafts) and partners.
 * Adds menu links without touching existing menu items.
 *
 * @param bool  $force Overwrite existing items.
 * @param array $log   Log.
 */
function evt_import_v3( $force, &$log ) {
	$v3 = require EVT_DIR . '/inc/demo/v3.php';

	// Pages.
	$ids = array();
	foreach ( $v3['pages'] as $slug => $p ) {
		$id = evt_upsert_post(
			array( 'post_type' => 'page', 'post_name' => $slug, 'post_title' => $p['title'], 'post_content' => $p['content'], 'comment_status' => 'closed' ),
			array(
				'_evt_kicker'      => $p['kicker'],
				'_evt_subtitle'    => $p['subtitle'],
				'_evt_seo_title'   => $p['seo_title'],
				'_evt_seo_desc'    => $p['seo_desc'],
				'_evt_schema_type' => isset( $p['schema'] ) ? $p['schema'] : '',
				'_evt_faqs'        => isset( $p['faqs'] ) ? $p['faqs'] : '',
			),
			$force,
			$log
		);
		$found        = $id ? get_post( $id ) : evt_find_post( $slug, 'page' );
		$ids[ $slug ] = $found ? $found->ID : 0;
	}

	// Client projects that are no longer shown: move them to the trash and delete their screenshots.
	foreach ( array( 'olay' => 'olay-com', 'sk-ii' => 'sk-ii-com', 'kenneth-cole' => 'kennethcole-com' ) as $old_slug => $old_image ) {
		$old = evt_find_post( $old_slug, 'evt_project' );
		if ( $old ) {
			wp_trash_post( $old->ID );
			$log[] = 'trashed:evt_project:' . $old_slug;
		}
		$media = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'meta_key' => '_evt_demo_file', 'meta_value' => 'projects/' . $old_image . '.webp', 'fields' => 'ids', 'posts_per_page' => 5 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		foreach ( $media as $mid ) {
			wp_delete_attachment( $mid, true );
		}
	}

	// Client projects.
	$projects = require EVT_DIR . '/inc/demo/projects.php';
	foreach ( $projects as $n => $pr ) {
		list( $title, $url, $cats, $industry, $platform, $image, $desc, $featured ) = $pr;
		$status = isset( $pr[8] ) ? $pr[8] : 'publish';
		$slug   = sanitize_title( $title );
		$id     = evt_upsert_post(
			array( 'post_type' => 'evt_project', 'post_name' => $slug, 'post_title' => $title, 'post_excerpt' => $desc, 'post_status' => $status, 'menu_order' => $n + 1 ),
			array( '_evt_url' => $url, '_evt_industry' => $industry, '_evt_platform' => $platform, '_evt_featured' => $featured ? true : '' ),
			$force,
			$log
		);
		if ( $id ) {
			$term_ids = array();
			foreach ( $cats as $c ) {
				$term_ids[] = evt_ensure_term( $c, 'evt_project_cat' );
			}
			wp_set_object_terms( $id, $term_ids, 'evt_project_cat' );
			if ( $image ) {
				evt_import_thumbnail( $id, 'projects/' . $image . '.webp', sprintf( '%s website homepage', $title ), $title . ' website' );
			}
		}
	}

	// Job posts are created as drafts: publish the roles you are really hiring for.
	foreach ( $v3['jobs'] as $n => $j ) {
		$id = evt_upsert_post(
			array( 'post_type' => 'evt_job', 'post_name' => $j['slug'], 'post_title' => $j['title'], 'post_excerpt' => $j['excerpt'], 'post_content' => evt_html_to_blocks( str_replace( array( '</h2><', '</ul><', '</p><' ), array( "</h2>\n<", "</ul>\n<", "</p>\n<" ), $j['content'] ) ), 'post_status' => 'draft', 'menu_order' => $n + 1 ),
			$j['meta'],
			$force,
			$log
		);
		if ( $id ) {
			wp_set_object_terms( $id, array( evt_ensure_term( $j['dept'], 'evt_job_dept' ) ), 'evt_job_dept' );
		}
	}

	// Partners.
	foreach ( $v3['partners'] as $n => $pt ) {
		evt_upsert_post(
			array( 'post_type' => 'evt_partner', 'post_name' => sanitize_title( $pt[0] ), 'post_title' => $pt[0], 'menu_order' => $n + 1 ),
			array( '_evt_badge' => $pt[1], '_evt_url' => $pt[2], '_evt_icon' => $pt[3] ),
			$force,
			$log
		);
	}

	// Home page: add a featured-work section once, before the testimonials.
	$home = (int) get_option( 'page_on_front' );
	if ( $home ) {
		$content = get_post_field( 'post_content', $home );
		if ( false === strpos( $content, '[evt_portfolio' ) ) {
			wp_update_post( array( 'ID' => $home, 'post_content' => wp_slash( evt_home_with_portfolio( $content ) ) ) );
			$log[] = 'home:portfolio-section';
		}
	}

	// Menus: add links without changing existing items.
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) && $ids['portfolio'] ) {
		evt_menu_add_page( $locations['primary'], $ids['portfolio'], 0, 'Portfolio', 'products' );
		$about = evt_menu_find_item( $locations['primary'], 'about-us', 0 );
		if ( $about && $ids['careers'] ) {
			evt_menu_add_page( $locations['primary'], $ids['careers'], $about, 'Careers' );
		}
	}
	if ( ! empty( $locations['footer_company'] ) ) {
		foreach ( array( 'portfolio', 'careers' ) as $slug ) {
			if ( $ids[ $slug ] ) {
				evt_menu_add_page( $locations['footer_company'], $ids[ $slug ], 0, '' );
			}
		}
	}
}

/** Insert the featured-work (portfolio) section into home page content, before the testimonials. */
function evt_home_with_portfolio( $content ) {
	$block  = "<!-- wp:shortcode -->\n[evt_portfolio featured=\"1\" count=\"6\" filter=\"0\" kicker=\"Our work\" title=\"Recent client projects\" highlight=\"client projects\" intro=\"A few of the Shopify stores, e-commerce platforms and websites we have built.\" align=\"center\" button_label=\"View full portfolio\" button_url=\"/portfolio/\"]\n<!-- /wp:shortcode -->\n\n";
	$marker = "<!-- wp:shortcode -->\n[evt_testimonials";
	$pos    = strpos( $content, $marker );
	return false !== $pos ? substr_replace( $content, $block, $pos, 0 ) : $content . $block;
}

/** Find a menu item ID by page slug and parent. */
function evt_menu_find_item( $menu_id, $slug, $parent = null ) {
	foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
		if ( 'page' === $item->object && get_post_field( 'post_name', $item->object_id ) === $slug && ( null === $parent || (int) $item->menu_item_parent === (int) $parent ) ) {
			return (int) $item->ID;
		}
	}
	return 0;
}

/**
 * Add a page to a menu if it is not already in it at that level.
 * $after_slug places it right after that top-level page.
 */
function evt_menu_add_page( $menu_id, $page_id, $parent, $title, $after_slug = '' ) {
	$items = (array) wp_get_nav_menu_items( $menu_id );
	foreach ( $items as $item ) {
		if ( (int) $item->object_id === (int) $page_id && 'page' === $item->object && (int) $item->menu_item_parent === (int) $parent ) {
			return (int) $item->ID;
		}
	}
	$new = wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-object-id' => $page_id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
			'menu-item-title'     => $title,
		)
	);
	if ( $after_slug && ! is_wp_error( $new ) ) {
		// Re-number positions so the new top-level item sits after $after_slug (and its children).
		$items = (array) wp_get_nav_menu_items( $menu_id );
		$after = evt_menu_find_item( $menu_id, $after_slug, 0 );
		$tops  = array();
		$kids  = array();
		foreach ( $items as $it ) {
			if ( (int) $it->menu_item_parent ) {
				$kids[ (int) $it->menu_item_parent ][] = $it;
			} elseif ( (int) $it->ID !== (int) $new ) {
				$tops[] = $it;
			}
		}
		$ordered = array();
		foreach ( $tops as $t ) {
			$ordered[] = $t;
			if ( (int) $t->ID === $after ) {
				$ordered[] = get_post( $new );
			}
		}
		if ( ! $after ) {
			$ordered[] = get_post( $new );
		}
		$pos  = 1;
		$walk = static function ( $item ) use ( &$walk, &$pos, $kids ) {
			wp_update_post( array( 'ID' => $item->ID, 'menu_order' => $pos++ ) );
			foreach ( isset( $kids[ $item->ID ] ) ? $kids[ $item->ID ] : array() as $k ) {
				$walk( $k );
			}
		};
		foreach ( $ordered as $o ) {
			$walk( $o );
		}
	}
	return $new;
}
