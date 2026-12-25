<?php
/**
 * JSON-LD structured data (@graph): Organization/LocalBusiness, WebSite, WebPage,
 * BreadcrumbList, BlogPosting, Service, FAQPage, ItemList.
 *
 * Printed in the footer so FAQs rendered by shortcodes on the page can be included.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_footer', 'evt_print_schema', 5 );
function evt_print_schema() {
	if ( evt_seo_disabled() && ! apply_filters( 'evt_schema_with_seo_plugin', false ) ) {
		return;
	}
	$graph = evt_schema_graph();
	if ( ! $graph ) {
		return;
	}
	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => array_values( array_filter( $graph ) ),
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | ( WP_DEBUG ? JSON_PRETTY_PRINT : 0 )
	);
	echo "\n" . '<script type="application/ld+json" class="evt-schema">' . str_replace( '</', '<\/', $json ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

function evt_schema_org_id() {
	return home_url( '/#organization' );
}

function evt_schema_logo() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$src = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( $src ) {
			return array( '@type' => 'ImageObject', '@id' => home_url( '/#logo' ), 'url' => $src[0], 'contentUrl' => $src[0], 'width' => $src[1], 'height' => $src[2], 'caption' => evt_opt( 'company_name' ) );
		}
	}
	$icon = get_site_icon_url( 512 );
	if ( $icon ) {
		return array( '@type' => 'ImageObject', '@id' => home_url( '/#logo' ), 'url' => $icon, 'contentUrl' => $icon, 'width' => 512, 'height' => 512, 'caption' => evt_opt( 'company_name' ) );
	}
	return null;
}

/** Opening hours lines like "Mo-Sa 10:00-19:00" to OpeningHoursSpecification. */
function evt_schema_hours() {
	$map  = array( 'Mo' => 'Monday', 'Tu' => 'Tuesday', 'We' => 'Wednesday', 'Th' => 'Thursday', 'Fr' => 'Friday', 'Sa' => 'Saturday', 'Su' => 'Sunday' );
	$keys = array_keys( $map );
	$out  = array();
	foreach ( evt_list( evt_opt( 'hours_schema' ) ) as $line ) {
		if ( ! preg_match( '/^([A-Za-z]{2})(?:-([A-Za-z]{2}))?\s+(\d{1,2}:\d{2})-(\d{1,2}:\d{2})$/', trim( $line ), $m ) ) {
			continue;
		}
		$from = array_search( ucfirst( strtolower( $m[1] ) ), $keys, true );
		$to   = $m[2] ? array_search( ucfirst( strtolower( $m[2] ) ), $keys, true ) : $from;
		if ( false === $from || false === $to ) {
			continue;
		}
		$days = array();
		for ( $i = $from; $i <= $to; $i++ ) {
			$days[] = $map[ $keys[ $i ] ];
		}
		$out[] = array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $days, 'opens' => $m[3], 'closes' => $m[4] );
	}
	return $out;
}

function evt_schema_organization() {
	$name  = evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' );
	$logo  = evt_schema_logo();
	$same  = array_values( wp_list_pluck( evt_social_links(), 'url' ) );
	if ( evt_opt( 'gbp_url' ) ) {
		$same[] = evt_opt( 'gbp_url' );
	}
	$org = array(
		'@type'       => array( 'Organization', 'ProfessionalService' ),
		'@id'         => evt_schema_org_id(),
		'name'        => $name,
		'url'         => home_url( '/' ),
		'description' => evt_opt( 'geo_llms_intro' ) ? evt_opt( 'geo_llms_intro' ) : get_bloginfo( 'description' ),
	);
	if ( evt_opt( 'legal_name' ) ) {
		$org['legalName'] = evt_opt( 'legal_name' );
	}
	if ( evt_opt( 'alternate_names' ) ) {
		$org['alternateName'] = evt_list( evt_opt( 'alternate_names' ), ',' );
	}
	if ( evt_opt( 'tagline' ) ) {
		$org['slogan'] = evt_opt( 'tagline' );
	}
	if ( $logo ) {
		$org['logo']  = $logo;
		$org['image'] = array( '@id' => home_url( '/#logo' ) );
	}
	if ( evt_opt( 'founding_date' ) ) {
		$org['foundingDate'] = evt_opt( 'founding_date' );
	}
	if ( evt_opt( 'registration_id' ) ) {
		$org['identifier'] = array( '@type' => 'PropertyValue', 'propertyID' => 'LLPIN', 'value' => evt_opt( 'registration_id' ) );
	}
	if ( evt_opt( 'email' ) ) {
		$org['email'] = evt_opt( 'email' );
	}
	if ( evt_opt( 'phone' ) ) {
		$org['telephone']    = evt_opt( 'phone' );
		$org['contactPoint'] = array(
			array(
				'@type'             => 'ContactPoint',
				'telephone'         => evt_opt( 'phone' ),
				'email'             => evt_opt( 'email' ),
				'contactType'       => 'sales',
				'areaServed'        => evt_list( evt_opt( 'area_served' ), ',' ),
				'availableLanguage' => array( 'English', 'Hindi', 'Marathi' ),
			),
		);
	}
	if ( evt_opt( 'street' ) || evt_opt( 'locality' ) ) {
		$org['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => evt_opt( 'street' ),
			'addressLocality' => evt_opt( 'locality' ),
			'addressRegion'   => evt_opt( 'region' ),
			'postalCode'      => evt_opt( 'postal_code' ),
			'addressCountry'  => evt_opt( 'country_code' ) ? evt_opt( 'country_code' ) : evt_opt( 'country' ),
		);
	}
	if ( evt_opt( 'latitude' ) && evt_opt( 'longitude' ) ) {
		$org['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) evt_opt( 'latitude' ), 'longitude' => (float) evt_opt( 'longitude' ) );
	}
	if ( evt_opt( 'gbp_url' ) ) {
		$org['hasMap'] = evt_opt( 'gbp_url' );
	}
	$hours = evt_schema_hours();
	if ( $hours ) {
		$org['openingHoursSpecification'] = $hours;
	}
	if ( evt_opt( 'price_range' ) ) {
		$org['priceRange'] = evt_opt( 'price_range' );
	}
	if ( evt_opt( 'area_served' ) ) {
		$org['areaServed'] = array_map(
			static function ( $a ) {
				return array( '@type' => 'Place', 'name' => $a );
			},
			evt_list( evt_opt( 'area_served' ), ',' )
		);
	}
	if ( evt_opt( 'knows_about' ) ) {
		$org['knowsAbout'] = evt_list( evt_opt( 'knows_about' ), ',' );
	}
	if ( $same ) {
		$org['sameAs'] = array_values( array_unique( $same ) );
	}

	// Offer catalogue of services.
	$services = get_posts( array( 'post_type' => 'evt_service', 'posts_per_page' => 30, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( $services ) {
		$items = array();
		foreach ( $services as $s ) {
			$items[] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type' => 'Service',
					'@id'   => get_permalink( $s ) . '#service',
					'name'  => evt_plain_title( $s ),
					'url'   => get_permalink( $s ),
				),
			);
		}
		$org['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => __( 'IT services', 'evolotech' ),
			'itemListElement' => $items,
		);
	}
	return $org;
}

function evt_schema_graph() {
	$graph   = array();
	$org     = evt_schema_organization();
	$graph[] = $org;

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => $org['name'],
		'description'     => get_bloginfo( 'description' ),
		'publisher'       => array( '@id' => evt_schema_org_id() ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array( '@type' => 'EntryPoint', 'urlTemplate' => home_url( '/?s={search_term_string}' ) ),
			'query-input' => 'required name=search_term_string',
		),
	);

	$url   = evt_canonical_url();
	$url   = $url ? $url : home_url( add_query_arg( array() ) );
	$pid   = evt_context_post_id();
	$trail = evt_breadcrumb_trail();
	$img   = evt_share_image();

	// WebPage.
	$type = 'WebPage';
	if ( is_front_page() ) {
		$type = 'WebPage';
	} elseif ( is_home() || is_archive() ) {
		$type = 'CollectionPage';
	} elseif ( is_search() ) {
		$type = 'SearchResultsPage';
	} elseif ( is_page() ) {
		$custom = get_post_meta( $pid, '_evt_schema_type', true );
		if ( $custom ) {
			$type = $custom;
		} else {
			$slug = get_post_field( 'post_name', $pid );
			$type = false !== strpos( $slug, 'about' ) ? 'AboutPage' : ( false !== strpos( $slug, 'contact' ) ? 'ContactPage' : 'WebPage' );
		}
	}
	$webpage = array(
		'@type'      => $type,
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => evt_plain_text( wp_get_document_title() ),
		'isPartOf'   => array( '@id' => home_url( '/#website' ) ),
		'about'      => array( '@id' => evt_schema_org_id() ),
		'inLanguage' => get_bloginfo( 'language' ),
	);
	$desc = evt_meta_description();
	if ( $desc ) {
		$webpage['description'] = $desc;
	}
	if ( $pid ) {
		$webpage['datePublished'] = get_the_date( 'c', $pid );
		$webpage['dateModified']  = get_the_modified_date( 'c', $pid );
	}
	if ( $img ) {
		$webpage['primaryImageOfPage'] = array( '@type' => 'ImageObject', 'url' => $img['url'], 'width' => $img['width'], 'height' => $img['height'] );
	}
	if ( count( $trail ) > 1 ) {
		$webpage['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
		$items                 = array();
		foreach ( $trail as $i => $c ) {
			$item = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => evt_plain_text( $c['name'] ) );
			if ( $c['url'] ) {
				$item['item'] = $c['url'];
			}
			$items[] = $item;
		}
		$graph[] = array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $items );
	}
	if ( is_front_page() || is_page( array( 'contact-us', 'about-us' ) ) ) {
		$webpage['speakable'] = array( '@type' => 'SpeakableSpecification', 'cssSelector' => array( 'h1', '.hero__text', '.page-hero__subtitle' ) );
	}

	// Blog post.
	if ( is_singular( 'post' ) ) {
		$post      = get_post( $pid );
		$author_id = (int) $post->post_author;
		$author    = array(
			'@type' => 'Person',
			'@id'   => home_url( '/#/schema/person/' . $author_id ),
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => get_author_posts_url( $author_id ),
		);
		$bio = get_the_author_meta( 'description', $author_id );
		if ( $bio ) {
			$author['description'] = $bio;
		}
		$author['worksFor'] = array( '@id' => evt_schema_org_id() );
		$graph[]            = $author;
		$cats               = wp_list_pluck( get_the_category( $pid ), 'name' );
		$tags               = get_the_tags( $pid );
		$article            = array(
			'@type'            => 'BlogPosting',
			'@id'              => $url . '#article',
			'headline'         => mb_substr( wp_strip_all_tags( evt_plain_title( $pid ) ), 0, 110 ),
			'description'      => $desc,
			'url'              => $url,
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'isPartOf'         => array( '@id' => $url . '#webpage' ),
			'datePublished'    => get_the_date( 'c', $pid ),
			'dateModified'     => get_the_modified_date( 'c', $pid ),
			'author'           => array( '@id' => $author['@id'] ),
			'publisher'        => array( '@id' => evt_schema_org_id() ),
			'inLanguage'       => get_bloginfo( 'language' ),
			'wordCount'        => str_word_count( wp_strip_all_tags( $post->post_content ) ),
			'timeRequired'     => 'PT' . evt_reading_time( $post ) . 'M',
		);
		if ( $cats ) {
			$article['articleSection'] = $cats;
		}
		if ( $tags ) {
			$article['keywords'] = wp_list_pluck( $tags, 'name' );
		}
		if ( $img ) {
			$article['image'] = array( '@type' => 'ImageObject', 'url' => $img['url'], 'width' => $img['width'], 'height' => $img['height'] );
		}
		if ( comments_open( $pid ) || get_comments_number( $pid ) ) {
			$article['commentCount'] = (int) get_comments_number( $pid );
		}
		$graph[] = $article;
	}

	// Service.
	if ( is_singular( 'evt_service' ) ) {
		$service = array(
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => evt_plain_title( $pid ),
			'description' => $desc,
			'url'         => $url,
			'provider'    => array( '@id' => evt_schema_org_id() ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'serviceType' => get_post_meta( $pid, '_evt_service_type', true ) ? get_post_meta( $pid, '_evt_service_type', true ) : evt_plain_title( $pid ),
		);
		if ( evt_opt( 'area_served' ) ) {
			$service['areaServed'] = evt_list( evt_opt( 'area_served' ), ',' );
		}
		if ( $img ) {
			$service['image'] = $img['url'];
		}
		$features = evt_pipe_lines( get_post_meta( $pid, '_evt_features', true ) );
		if ( $features ) {
			$service['hasOfferCatalog'] = array(
				'@type'           => 'OfferCatalog',
				'name'            => evt_plain_title( $pid ),
				'itemListElement' => array_map(
					static function ( $f ) {
						return array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $f['title'], 'description' => $f['text'] ) );
					},
					$features
				),
			);
		}
		$graph[] = $service;
	}

	// Software product.
	if ( is_singular( 'evt_product' ) ) {
		$cats = get_the_terms( $pid, 'evt_product_cat' );
		$app  = array(
			'@type'               => 'SoftwareApplication',
			'@id'                 => $url . '#software',
			'name'                => evt_plain_title( $pid ),
			'description'         => $desc,
			'url'                 => $url,
			'applicationCategory' => 'BusinessApplication',
			'applicationSubCategory' => $cats && ! is_wp_error( $cats ) ? $cats[0]->name : null,
			'operatingSystem'     => 'Web browser (Windows, macOS, Linux, Android, iOS)',
			'publisher'           => array( '@id' => evt_schema_org_id() ),
			'provider'            => array( '@id' => evt_schema_org_id() ),
			'mainEntityOfPage'    => array( '@id' => $url . '#webpage' ),
			'featureList'         => wp_list_pluck( evt_pipe_lines( get_post_meta( $pid, '_evt_features', true ) ), 'title' ),
			'audience'            => get_post_meta( $pid, '_evt_best_for', true ) ? array( '@type' => 'BusinessAudience', 'audienceType' => get_post_meta( $pid, '_evt_best_for', true ) ) : null,
		);
		if ( $img ) {
			$app['image'] = $img['url'];
		}
		$graph[] = array_filter( $app );
	}

	// Job posting (Google for Jobs).
	if ( is_singular( 'evt_job' ) ) {
		$post  = get_post( $pid );
		$valid = get_post_meta( $pid, '_evt_job_valid', true );
		$job   = array(
			'@type'              => 'JobPosting',
			'@id'                => $url . '#job',
			'title'              => evt_plain_title( $pid ),
			'description'        => wpautop( wp_kses_post( $post->post_content ) ),
			'datePosted'         => get_the_date( 'c', $pid ),
			'employmentType'     => get_post_meta( $pid, '_evt_job_type', true ) ? get_post_meta( $pid, '_evt_job_type', true ) : 'FULL_TIME',
			'hiringOrganization' => array( '@type' => 'Organization', 'name' => evt_opt( 'company_name' ), 'sameAs' => home_url( '/' ), 'logo' => EVT_URI . '/assets/brand/icon-512.png' ),
			'jobLocation'        => array(
				'@type'   => 'Place',
				'address' => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => evt_opt( 'street' ),
					'addressLocality' => evt_opt( 'locality' ),
					'addressRegion'   => evt_opt( 'region' ),
					'postalCode'      => evt_opt( 'postal_code' ),
					'addressCountry'  => evt_opt( 'country_code' ),
				),
			),
			'directApply'        => true,
			'url'                => $url,
		);
		if ( $valid && strtotime( $valid ) ) {
			$job['validThrough'] = gmdate( 'c', strtotime( $valid . ' 23:59:59' ) );
		}
		if ( 'remote' === get_post_meta( $pid, '_evt_job_mode', true ) ) {
			$job['jobLocationType']              = 'TELECOMMUTE';
			$job['applicantLocationRequirements'] = array( '@type' => 'Country', 'name' => 'India' );
		}
		$skills = get_post_meta( $pid, '_evt_job_skills', true );
		if ( $skills ) {
			$job['skills'] = $skills;
		}
		$exp = get_post_meta( $pid, '_evt_job_experience', true );
		if ( $exp ) {
			$job['experienceRequirements'] = $exp;
		}
		$graph[] = $job;
	}

	// Portfolio page: ItemList of client websites.
	if ( ! empty( $GLOBALS['evt_listed_projects'] ) ) {
		$items = array();
		foreach ( $GLOBALS['evt_listed_projects'] as $i => $p ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => evt_plain_title( $p ), 'url' => get_post_meta( $p->ID, '_evt_url', true ) );
		}
		$graph[] = array( '@type' => 'ItemList', '@id' => $url . '#portfolio', 'name' => __( 'Client projects', 'evolotech' ), 'itemListElement' => $items );
	}

	// Case study.
	if ( is_singular( 'evt_case_study' ) ) {
		$graph[] = array(
			'@type'       => 'Article',
			'@id'         => $url . '#article',
			'headline'    => evt_plain_title( $pid ),
			'description' => $desc,
			'author'      => array( '@id' => evt_schema_org_id() ),
			'publisher'   => array( '@id' => evt_schema_org_id() ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'datePublished' => get_the_date( 'c', $pid ),
			'dateModified'  => get_the_modified_date( 'c', $pid ),
			'image'       => $img ? $img['url'] : null,
		);
	}

	// Products listing page: ItemList of software.
	if ( is_page( 'products' ) ) {
		$items = array();
		foreach ( get_posts( array( 'post_type' => 'evt_product', 'posts_per_page' => 50, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) ) as $i => $p ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $p ), 'name' => evt_plain_title( $p ) );
		}
		if ( $items ) {
			$webpage['mainEntity'] = array( '@type' => 'ItemList', 'name' => __( 'Ready-to-use business software', 'evolotech' ), 'itemListElement' => $items );
		}
	}

	// Blog listing / archives: ItemList of posts.
	if ( is_home() || is_category() || is_tag() ) {
		global $wp_query;
		$items = array();
		foreach ( $wp_query->posts as $i => $p ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $p ), 'name' => evt_plain_title( $p ) );
		}
		if ( $items ) {
			$webpage['mainEntity'] = array( '@type' => 'ItemList', 'itemListElement' => $items );
		}
	}

	// FAQPage from FAQs rendered on this page.
	$faqs = isset( $GLOBALS['evt_rendered_faqs'] ) ? $GLOBALS['evt_rendered_faqs'] : array();
	if ( $faqs ) {
		$seen = array();
		$main = array();
		foreach ( $faqs as $f ) {
			$k = md5( $f['q'] );
			if ( isset( $seen[ $k ] ) ) {
				continue;
			}
			$seen[ $k ] = true;
			$main[]     = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $f['q'] ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_kses( $f['a'], array( 'p' => array(), 'br' => array(), 'a' => array( 'href' => true ), 'strong' => array(), 'em' => array(), 'ul' => array(), 'ol' => array(), 'li' => array() ) ) ),
			);
		}
		$graph[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'isPartOf' => array( '@id' => $url . '#webpage' ), 'mainEntity' => $main );
		if ( 'FAQPage' === $type ) {
			// The FAQPage node above already describes this page.
			$webpage['@type'] = 'WebPage';
		}
	}

	$graph[] = $webpage;
	return apply_filters( 'evt_schema_graph', $graph );
}
