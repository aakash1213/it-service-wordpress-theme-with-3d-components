<?php
/**
 * Native meta boxes (no plugin dependency): SEO, page header, FAQs and per-type details.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions per meta box.
 * Field types: text, textarea, url, number, checkbox, select, image, faqs.
 */
function evt_meta_boxes() {
	$seo_types = array( 'post', 'page', 'evt_service', 'evt_case_study', 'evt_product', 'evt_job' );

	return array(
		'evt_seo'        => array(
			'title'    => __( 'SEO & Social (EvoloTech)', 'evolotech' ),
			'screens'  => $seo_types,
			'context'  => 'normal',
			'fields'   => array(
				'_evt_seo_title'   => array( 'type' => 'text', 'label' => __( 'SEO title', 'evolotech' ), 'help' => __( 'Shown in search results and browser tabs. Aim for 50–60 characters. Leave empty to use the post title.', 'evolotech' ), 'counter' => 60 ),
				'_evt_seo_desc'    => array( 'type' => 'textarea', 'label' => __( 'Meta description', 'evolotech' ), 'help' => __( 'Aim for 140–160 characters. Leave empty to use the excerpt.', 'evolotech' ), 'counter' => 160 ),
				'_evt_og_image'    => array( 'type' => 'image', 'label' => __( 'Social share image', 'evolotech' ), 'help' => __( '1200×630 recommended. Falls back to the featured image, then the site default.', 'evolotech' ) ),
				'_evt_canonical'   => array( 'type' => 'url', 'label' => __( 'Canonical URL (optional)', 'evolotech' ), 'help' => __( 'Only set this if the content is duplicated elsewhere.', 'evolotech' ) ),
				'_evt_noindex'     => array( 'type' => 'checkbox', 'label' => __( 'Hide from search engines (noindex)', 'evolotech' ) ),
				'_evt_schema_type' => array(
					'type'    => 'select',
					'label'   => __( 'Page schema type', 'evolotech' ),
					'screens' => array( 'page' ),
					'options' => array(
						''               => __( 'Automatic', 'evolotech' ),
						'WebPage'        => 'WebPage',
						'AboutPage'      => 'AboutPage',
						'ContactPage'    => 'ContactPage',
						'CollectionPage' => 'CollectionPage',
						'FAQPage'        => 'FAQPage',
					),
				),
			),
		),
		'evt_header'     => array(
			'title'   => __( 'Page header', 'evolotech' ),
			'screens' => array( 'page', 'evt_service', 'evt_case_study', 'evt_product' ),
			'context' => 'side',
			'fields'  => array(
				'_evt_kicker'    => array( 'type' => 'text', 'label' => __( 'Kicker (small text above the title)', 'evolotech' ) ),
				'_evt_subtitle'  => array( 'type' => 'textarea', 'label' => __( 'Subtitle', 'evolotech' ) ),
				'_evt_hide_hero' => array( 'type' => 'checkbox', 'label' => __( 'Hide the page header banner', 'evolotech' ) ),
			),
		),
		'evt_service'    => array(
			'title'   => __( 'Service details', 'evolotech' ),
			'screens' => array( 'evt_service' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_icon'         => array( 'type' => 'select', 'label' => __( 'Icon', 'evolotech' ), 'options' => array_combine( evt_icon_choices(), evt_icon_choices() ) ),
				'_evt_tagline'      => array( 'type' => 'text', 'label' => __( 'Card tagline', 'evolotech' ) ),
				'_evt_service_type' => array( 'type' => 'text', 'label' => __( 'Service type (for schema), e.g. "Website development"', 'evolotech' ) ),
				'_evt_features'     => array( 'type' => 'textarea', 'rows' => 6, 'label' => __( 'Key features: one per line, as "Title | Description"', 'evolotech' ) ),
				'_evt_benefits'     => array( 'type' => 'textarea', 'rows' => 4, 'label' => __( 'Benefits: one per line', 'evolotech' ) ),
				'_evt_process'      => array( 'type' => 'textarea', 'rows' => 5, 'label' => __( 'Process steps: one per line, as "Step | Description"', 'evolotech' ) ),
				'_evt_technologies' => array( 'type' => 'text', 'label' => __( 'Technologies (comma separated)', 'evolotech' ) ),
				'_evt_featured'     => array( 'type' => 'checkbox', 'label' => __( 'Show on the home page', 'evolotech' ) ),
				'_evt_link'         => array( 'type' => 'text', 'label' => __( 'Dedicated landing page (optional, e.g. /ai-chatbot-development/)', 'evolotech' ), 'help' => __( 'When set, cards and menus link here and this service URL redirects to it.', 'evolotech' ) ),
			),
		),
		'evt_product'    => array(
			'title'   => __( 'Product details', 'evolotech' ),
			'screens' => array( 'evt_product' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_icon'         => array( 'type' => 'select', 'label' => __( 'Icon', 'evolotech' ), 'options' => array_combine( evt_icon_choices(), evt_icon_choices() ) ),
				'_evt_tagline'      => array( 'type' => 'text', 'label' => __( 'Tagline', 'evolotech' ) ),
				'_evt_best_for'     => array( 'type' => 'text', 'label' => __( 'Best for (comma separated business types)', 'evolotech' ) ),
				'_evt_features'     => array( 'type' => 'textarea', 'rows' => 6, 'label' => __( 'Key features: one per line, as "Title | Description"', 'evolotech' ) ),
				'_evt_modules'      => array( 'type' => 'textarea', 'rows' => 4, 'label' => __( 'Modules: one per line', 'evolotech' ) ),
				'_evt_deployment'   => array( 'type' => 'text', 'label' => __( 'Deployment (e.g. Cloud web app, any device)', 'evolotech' ) ),
				'_evt_price'        => array( 'type' => 'text', 'label' => __( 'Price text (e.g. "Request a quote" or "From ₹9,999/year")', 'evolotech' ) ),
				'_evt_demo_url'     => array( 'type' => 'text', 'label' => __( 'Demo / enquiry link (default: contact page)', 'evolotech' ) ),
				'_evt_featured'     => array( 'type' => 'checkbox', 'label' => __( 'Featured product', 'evolotech' ) ),
			),
		),
		'evt_case'       => array(
			'title'   => __( 'Case study details', 'evolotech' ),
			'screens' => array( 'evt_case_study' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_client_name' => array( 'type' => 'text', 'label' => __( 'Client', 'evolotech' ) ),
				'_evt_industry'    => array( 'type' => 'text', 'label' => __( 'Industry', 'evolotech' ) ),
				'_evt_results'     => array( 'type' => 'textarea', 'rows' => 4, 'label' => __( 'Results: one per line, as "Value | Label" (e.g. "40% | faster checkout")', 'evolotech' ) ),
				'_evt_technologies' => array( 'type' => 'text', 'label' => __( 'Technologies (comma separated)', 'evolotech' ) ),
			),
		),
		'evt_testimonial' => array(
			'title'   => __( 'Testimonial details', 'evolotech' ),
			'screens' => array( 'evt_testimonial' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_role'    => array( 'type' => 'text', 'label' => __( 'Role / title', 'evolotech' ) ),
				'_evt_company' => array( 'type' => 'text', 'label' => __( 'Company', 'evolotech' ) ),
				'_evt_rating'  => array( 'type' => 'number', 'label' => __( 'Rating (1–5)', 'evolotech' ), 'min' => 1, 'max' => 5 ),
			),
		),
		'evt_team'       => array(
			'title'   => __( 'Team member details', 'evolotech' ),
			'screens' => array( 'evt_team' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_role'     => array( 'type' => 'text', 'label' => __( 'Role', 'evolotech' ) ),
				'_evt_linkedin' => array( 'type' => 'url', 'label' => __( 'LinkedIn URL', 'evolotech' ) ),
			),
		),
		'evt_client'     => array(
			'title'   => __( 'Client details', 'evolotech' ),
			'screens' => array( 'evt_client' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_url' => array( 'type' => 'url', 'label' => __( 'Website', 'evolotech' ), 'help' => __( 'Set the logo as the featured image.', 'evolotech' ) ),
			),
		),
		'evt_project'    => array(
			'title'   => __( 'Project details', 'evolotech' ),
			'screens' => array( 'evt_project' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_url'      => array( 'type' => 'url', 'label' => __( 'Live website URL', 'evolotech' ), 'help' => __( 'Set the website screenshot as the featured image (1200×750 recommended).', 'evolotech' ) ),
				'_evt_industry' => array( 'type' => 'text', 'label' => __( 'Industry', 'evolotech' ) ),
				'_evt_platform' => array( 'type' => 'text', 'label' => __( 'Platform (e.g. Shopify, WordPress, Custom)', 'evolotech' ) ),
				'_evt_featured' => array( 'type' => 'checkbox', 'label' => __( 'Featured project (shown on the home page)', 'evolotech' ) ),
			),
		),
		'evt_job'        => array(
			'title'   => __( 'Job details', 'evolotech' ),
			'screens' => array( 'evt_job' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_job_location'   => array( 'type' => 'text', 'label' => __( 'Location', 'evolotech' ), 'help' => __( 'e.g. Pune (Kasba Peth) / Hybrid', 'evolotech' ) ),
				'_evt_job_type'       => array( 'type' => 'select', 'label' => __( 'Employment type', 'evolotech' ), 'options' => array( 'FULL_TIME' => 'Full-time', 'PART_TIME' => 'Part-time', 'CONTRACTOR' => 'Contract', 'INTERN' => 'Internship' ) ),
				'_evt_job_mode'       => array( 'type' => 'select', 'label' => __( 'Work mode', 'evolotech' ), 'options' => array( 'onsite' => 'On-site', 'hybrid' => 'Hybrid', 'remote' => 'Remote' ) ),
				'_evt_job_experience' => array( 'type' => 'text', 'label' => __( 'Experience (e.g. 2–4 years)', 'evolotech' ) ),
				'_evt_job_openings'   => array( 'type' => 'number', 'label' => __( 'Openings', 'evolotech' ), 'min' => 1, 'max' => 99 ),
				'_evt_job_salary'     => array( 'type' => 'text', 'label' => __( 'Salary range (optional, e.g. ₹4–6 LPA)', 'evolotech' ) ),
				'_evt_job_skills'     => array( 'type' => 'text', 'label' => __( 'Key skills (comma separated)', 'evolotech' ) ),
				'_evt_job_valid'      => array( 'type' => 'text', 'label' => __( 'Apply before (YYYY-MM-DD, optional)', 'evolotech' ) ),
			),
		),
		'evt_partner'    => array(
			'title'   => __( 'Partner details', 'evolotech' ),
			'screens' => array( 'evt_partner' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_url'   => array( 'type' => 'url', 'label' => __( 'Link (partner directory or profile URL)', 'evolotech' ), 'help' => __( 'Upload the official partner badge or logo as the featured image (SVG/PNG with transparent background works best).', 'evolotech' ) ),
				'_evt_badge' => array( 'type' => 'text', 'label' => __( 'Badge text (shown under the logo, e.g. "Shopify Partner")', 'evolotech' ) ),
				'_evt_icon'  => array( 'type' => 'select', 'label' => __( 'Fallback icon (used when no logo is uploaded)', 'evolotech' ), 'options' => array_combine( evt_icon_choices(), evt_icon_choices() ) ),
			),
		),
		'evt_industry'   => array(
			'title'   => __( 'Industry details', 'evolotech' ),
			'screens' => array( 'evt_industry' ),
			'context' => 'normal',
			'fields'  => array(
				'_evt_icon' => array( 'type' => 'select', 'label' => __( 'Icon', 'evolotech' ), 'options' => array_combine( evt_icon_choices(), evt_icon_choices() ) ),
			),
		),
		'evt_faqs'       => array(
			'title'   => __( 'FAQs on this page (adds FAQPage schema)', 'evolotech' ),
			'screens' => $seo_types,
			'context' => 'normal',
			'fields'  => array(
				'_evt_faq_group' => array( 'type' => 'select', 'label' => __( 'Also include FAQs from group', 'evolotech' ), 'options' => 'faq_groups' ),
				'_evt_faqs'      => array( 'type' => 'faqs', 'label' => __( 'Questions and answers', 'evolotech' ) ),
			),
		),
	);
}

add_action( 'init', 'evt_register_meta' );
/** Register meta so it is available in the REST API and the block editor. */
function evt_register_meta() {
	foreach ( evt_meta_boxes() as $box ) {
		foreach ( $box['fields'] as $key => $field ) {
			$screens = isset( $field['screens'] ) ? $field['screens'] : $box['screens'];
			foreach ( $screens as $pt ) {
				$schema = 'faqs' === $field['type']
					? array( 'type' => 'array', 'items' => array( 'type' => 'object', 'properties' => array( 'q' => array( 'type' => 'string' ), 'a' => array( 'type' => 'string' ) ) ) )
					: null;
				register_post_meta(
					$pt,
					$key,
					array(
						'single'        => true,
						'type'          => $schema ? 'array' : ( in_array( $field['type'], array( 'image', 'number' ), true ) ? 'integer' : ( 'checkbox' === $field['type'] ? 'boolean' : 'string' ) ),
						'show_in_rest'  => $schema ? array( 'schema' => $schema ) : true,
						'auth_callback' => static function () {
							return current_user_can( 'edit_posts' );
						},
					)
				);
			}
		}
	}
}

add_action( 'add_meta_boxes', 'evt_add_meta_boxes' );
function evt_add_meta_boxes( $post_type ) {
	foreach ( evt_meta_boxes() as $id => $box ) {
		if ( in_array( $post_type, $box['screens'], true ) ) {
			add_meta_box( $id, $box['title'], 'evt_render_meta_box', $post_type, $box['context'], 'default', array( 'box' => $id ) );
		}
	}
}

function evt_render_meta_box( $post, $args ) {
	$boxes = evt_meta_boxes();
	$box   = $boxes[ $args['args']['box'] ];
	wp_nonce_field( 'evt_meta_' . $args['args']['box'], 'evt_meta_nonce_' . $args['args']['box'] );
	echo '<div class="evt-meta">';
	foreach ( $box['fields'] as $key => $f ) {
		if ( isset( $f['screens'] ) && ! in_array( $post->post_type, $f['screens'], true ) ) {
			continue;
		}
		$val = get_post_meta( $post->ID, $key, true );
		$id  = esc_attr( ltrim( $key, '_' ) );
		echo '<div class="evt-meta__field evt-meta__field--' . esc_attr( $f['type'] ) . '">';
		switch ( $f['type'] ) {
			case 'checkbox':
				printf( '<label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label>', esc_attr( $key ), checked( (bool) $val, true, false ), esc_html( $f['label'] ) );
				break;
			case 'textarea':
				printf( '<label for="%1$s">%2$s</label><textarea class="widefat" id="%1$s" name="%3$s" rows="%4$d"%6$s>%5$s</textarea>', $id, esc_html( $f['label'] ), esc_attr( $key ), isset( $f['rows'] ) ? (int) $f['rows'] : 3, esc_textarea( $val ), isset( $f['counter'] ) ? ' data-evt-counter="' . (int) $f['counter'] . '"' : '' );
				break;
			case 'select':
				$options = $f['options'];
				if ( 'faq_groups' === $options ) {
					$options = array( '' => __( '— None —', 'evolotech' ) );
					$terms   = get_terms( array( 'taxonomy' => 'evt_faq_group', 'hide_empty' => false ) );
					if ( ! is_wp_error( $terms ) ) {
						foreach ( $terms as $t ) {
							$options[ $t->slug ] = $t->name;
						}
					}
				}
				printf( '<label for="%1$s">%2$s</label><select class="widefat" id="%1$s" name="%3$s">', $id, esc_html( $f['label'] ), esc_attr( $key ) );
				foreach ( $options as $ov => $ol ) {
					printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $ov ), selected( (string) $val, (string) $ov, false ), esc_html( $ol ) );
				}
				echo '</select>';
				break;
			case 'image':
				$src = $val ? wp_get_attachment_image_url( (int) $val, 'medium' ) : '';
				printf(
					'<label>%1$s</label><div class="evt-media" data-evt-media><input type="hidden" name="%2$s" value="%3$s"><img src="%4$s" alt="" style="%5$s"><p><button type="button" class="button evt-media__pick">%6$s</button> <button type="button" class="button-link-delete evt-media__clear">%7$s</button></p></div>',
					esc_html( $f['label'] ),
					esc_attr( $key ),
					esc_attr( $val ),
					esc_url( $src ),
					$src ? 'max-width:100%;height:auto;display:block' : 'display:none',
					esc_html__( 'Choose image', 'evolotech' ),
					esc_html__( 'Remove', 'evolotech' )
				);
				break;
			case 'faqs':
				$faqs = is_array( $val ) ? $val : array();
				echo '<label>' . esc_html( $f['label'] ) . '</label><div class="evt-faqs" data-evt-faqs data-key="' . esc_attr( $key ) . '">';
				$faqs[] = array( 'q' => '', 'a' => '' );
				foreach ( array_values( $faqs ) as $i => $row ) {
					evt_faq_row( $key, $i, $row );
				}
				echo '</div><p><button type="button" class="button evt-faqs__add">' . esc_html__( '+ Add question', 'evolotech' ) . '</button></p>';
				echo '<template class="evt-faqs__tpl">';
				evt_faq_row( $key, '__i__', array( 'q' => '', 'a' => '' ) );
				echo '</template>';
				break;
			default:
				$type = in_array( $f['type'], array( 'url', 'number' ), true ) ? $f['type'] : 'text';
				printf(
					'<label for="%1$s">%2$s</label><input class="widefat" type="%3$s" id="%1$s" name="%4$s" value="%5$s"%6$s%7$s>',
					$id,
					esc_html( $f['label'] ),
					esc_attr( $type ),
					esc_attr( $key ),
					esc_attr( $val ),
					isset( $f['counter'] ) ? ' data-evt-counter="' . (int) $f['counter'] . '"' : '',
					isset( $f['min'] ) ? ' min="' . (int) $f['min'] . '" max="' . (int) $f['max'] . '"' : ''
				);
		}
		if ( ! empty( $f['help'] ) ) {
			echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
		}
		echo '</div>';
	}
	echo '</div>';
}

function evt_faq_row( $key, $i, $row ) {
	printf(
		'<div class="evt-faqs__row"><input class="widefat" type="text" name="%1$s[%2$s][q]" value="%3$s" placeholder="%4$s"><textarea class="widefat" rows="3" name="%1$s[%2$s][a]" placeholder="%5$s">%6$s</textarea><button type="button" class="button-link-delete evt-faqs__remove">%7$s</button></div>',
		esc_attr( $key ),
		esc_attr( $i ),
		esc_attr( $row['q'] ),
		esc_attr__( 'Question', 'evolotech' ),
		esc_attr__( 'Answer', 'evolotech' ),
		esc_textarea( $row['a'] ),
		esc_html__( 'Remove', 'evolotech' )
	);
}

add_action( 'save_post', 'evt_save_meta', 10, 2 );
function evt_save_meta( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( evt_meta_boxes() as $box_id => $box ) {
		if ( ! in_array( $post->post_type, $box['screens'], true ) ) {
			continue;
		}
		$nonce = 'evt_meta_nonce_' . $box_id;
		if ( ! isset( $_POST[ $nonce ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce ] ) ), 'evt_meta_' . $box_id ) ) {
			continue;
		}
		foreach ( $box['fields'] as $key => $f ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per type below.
			switch ( $f['type'] ) {
				case 'checkbox':
					$value = $raw ? true : false;
					break;
				case 'number':
				case 'image':
					$value = absint( $raw );
					break;
				case 'url':
					$value = esc_url_raw( (string) $raw );
					break;
				case 'textarea':
					$value = sanitize_textarea_field( (string) $raw );
					break;
				case 'faqs':
					$value = array();
					if ( is_array( $raw ) ) {
						foreach ( $raw as $row ) {
							$q = isset( $row['q'] ) ? sanitize_text_field( $row['q'] ) : '';
							$a = isset( $row['a'] ) ? wp_kses_post( $row['a'] ) : '';
							if ( $q && $a ) {
								$value[] = array( 'q' => $q, 'a' => $a );
							}
						}
					}
					break;
				default:
					$value = sanitize_text_field( (string) $raw );
			}
			if ( '' === $value || false === $value || 0 === $value || array() === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'evt-admin', EVT_URI . '/assets/js/admin.js', array( 'jquery' ), evt_asset_ver( 'assets/js/admin.js' ), true );
		wp_enqueue_style( 'evt-admin', EVT_URI . '/assets/css/admin.css', array(), evt_asset_ver( 'assets/css/admin.css' ) );
	}
} );

/**
 * All FAQs for a post: its own rows plus an attached FAQ group.
 *
 * @param int $post_id Post ID.
 * @return array<int,array{q:string,a:string}>
 */
function evt_get_post_faqs( $post_id ) {
	$faqs = get_post_meta( $post_id, '_evt_faqs', true );
	$faqs = is_array( $faqs ) ? $faqs : array();
	$group = get_post_meta( $post_id, '_evt_faq_group', true );
	if ( $group ) {
		$faqs = array_merge( $faqs, evt_get_faq_group( $group ) );
	}
	return $faqs;
}

/** FAQs from the FAQ post type, optionally filtered by group slug. */
function evt_get_faq_group( $group = '', $limit = -1 ) {
	$args = array(
		'post_type'      => 'evt_faq',
		'posts_per_page' => $limit,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( $group ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'evt_faq_group', 'field' => 'slug', 'terms' => array_map( 'trim', explode( ',', $group ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$out = array();
	foreach ( get_posts( $args ) as $p ) {
		$out[] = array( 'q' => get_the_title( $p ), 'a' => apply_filters( 'the_content', $p->post_content ) );
	}
	return $out;
}
