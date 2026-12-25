<?php
/**
 * Customizer: company details, local SEO data, social profiles, header/footer, SEO and design.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', 'evt_customize_register' );
function evt_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'evt_panel', array( 'title' => __( 'EvoloTech Theme Options', 'evolotech' ), 'priority' => 25 ) );

	$sections = array(
		'evt_company' => array(
			'title'  => __( 'Company & Contact', 'evolotech' ),
			'fields' => array(
				'company_name'    => array( __( 'Brand name', 'evolotech' ), 'text' ),
				'legal_name'      => array( __( 'Registered legal name', 'evolotech' ), 'text' ),
				'alternate_names' => array( __( 'Other names (comma separated, used in schema)', 'evolotech' ), 'text' ),
				'tagline'         => array( __( 'Short tagline', 'evolotech' ), 'text' ),
				'founding_date'   => array( __( 'Founding date (YYYY-MM-DD)', 'evolotech' ), 'text' ),
				'registration_id' => array( __( 'Registration number (LLPIN / CIN)', 'evolotech' ), 'text' ),
				'phone'           => array( __( 'Phone', 'evolotech' ), 'text' ),
				'phone_alt'       => array( __( 'Second phone (optional)', 'evolotech' ), 'text' ),
				'email'           => array( __( 'Email', 'evolotech' ), 'email' ),
				'whatsapp'        => array( __( 'WhatsApp number (with country code)', 'evolotech' ), 'text' ),
				'show_whatsapp_fab' => array( __( 'Show floating WhatsApp button', 'evolotech' ), 'checkbox' ),
				'hours'           => array( __( 'Opening hours (display text)', 'evolotech' ), 'text' ),
				'hours_schema'    => array( __( 'Opening hours for schema, one per line: "Mo-Sa 10:00-19:00"', 'evolotech' ), 'textarea' ),
				'price_range'     => array( __( 'Price range for schema (e.g. ₹₹)', 'evolotech' ), 'text' ),
			),
		),
		'evt_location' => array(
			'title'       => __( 'Location, Map & Local SEO', 'evolotech' ),
			'description' => __( 'Keep these identical to your Google Business Profile (name, address, phone) so search engines can match them.', 'evolotech' ),
			'fields'      => array(
				'street'        => array( __( 'Street address', 'evolotech' ), 'text' ),
				'locality'      => array( __( 'City', 'evolotech' ), 'text' ),
				'region'        => array( __( 'State', 'evolotech' ), 'text' ),
				'region_code'   => array( __( 'ISO region code (e.g. IN-MH)', 'evolotech' ), 'text' ),
				'postal_code'   => array( __( 'PIN / postal code', 'evolotech' ), 'text' ),
				'country'       => array( __( 'Country', 'evolotech' ), 'text' ),
				'country_code'  => array( __( 'Country code (e.g. IN)', 'evolotech' ), 'text' ),
				'latitude'      => array( __( 'Latitude', 'evolotech' ), 'text' ),
				'longitude'     => array( __( 'Longitude', 'evolotech' ), 'text' ),
				'map_embed_url' => array( __( 'Google Maps embed URL (the src="" of the embed code)', 'evolotech' ), 'url' ),
				'gbp_url'       => array( __( 'Google Business Profile URL', 'evolotech' ), 'url' ),
				'area_served'   => array( __( 'Areas served (comma separated)', 'evolotech' ), 'text' ),
				'knows_about'   => array( __( 'Expertise topics for schema (comma separated)', 'evolotech' ), 'textarea' ),
			),
		),
		'evt_social' => array(
			'title'  => __( 'Social Profiles', 'evolotech' ),
			'fields' => array(
				'social_facebook'   => array( 'Facebook', 'url' ),
				'social_instagram'  => array( 'Instagram', 'url' ),
				'social_linkedin'   => array( 'LinkedIn', 'url' ),
				'social_linkedin_2' => array( __( 'LinkedIn (second page)', 'evolotech' ), 'url' ),
				'social_x'          => array( 'X (Twitter)', 'url' ),
				'social_youtube'    => array( 'YouTube', 'url' ),
				'social_goodfirms'  => array( 'GoodFirms', 'url' ),
				'social_clutch'     => array( 'Clutch', 'url' ),
				'twitter_handle'    => array( __( 'X handle for Twitter cards (without @)', 'evolotech' ), 'text' ),
			),
		),
		'evt_layout' => array(
			'title'  => __( 'Header, Footer & CTAs', 'evolotech' ),
			'fields' => array(
				'topbar_enabled'        => array( __( 'Show top bar (contact details & social links)', 'evolotech' ), 'checkbox' ),
				'topbar_text'           => array( __( 'Top bar message', 'evolotech' ), 'text' ),
				'header_cta_label'      => array( __( 'Header button label', 'evolotech' ), 'text' ),
				'header_cta_url'        => array( __( 'Header button link', 'evolotech' ), 'text' ),
				'footer_about'          => array( __( 'Footer about text', 'evolotech' ), 'textarea' ),
				'footer_copyright'      => array( __( 'Copyright line ({year} and {company} are replaced)', 'evolotech' ), 'text' ),
				'blog_hero_title'       => array( __( 'Blog page heading', 'evolotech' ), 'text' ),
				'blog_hero_text'        => array( __( 'Blog page intro', 'evolotech' ), 'textarea' ),
				'blog_cta_shortcode'    => array( __( 'Shortcode shown after every blog post', 'evolotech' ), 'textarea' ),
				'service_cta_title'     => array( __( 'Service page CTA heading', 'evolotech' ), 'text' ),
				'service_cta_text'      => array( __( 'Service page CTA text', 'evolotech' ), 'textarea' ),
				'service_cta_shortcode' => array( __( 'Shortcode shown at the end of every service page', 'evolotech' ), 'textarea' ),
			),
		),
		'evt_seo' => array(
			'title'       => __( 'SEO & Social Sharing', 'evolotech' ),
			'description' => __( 'The theme outputs meta tags, Open Graph, Twitter cards and JSON-LD schema. It switches itself off automatically when Yoast SEO, Rank Math, AIOSEO or SEOPress is active.', 'evolotech' ),
			'fields'      => array(
				'seo_enabled'         => array( __( 'Enable theme SEO output', 'evolotech' ), 'checkbox' ),
				'seo_title_sep'       => array( __( 'Title separator', 'evolotech' ), 'text' ),
				'default_og_image'    => array( __( 'Default social share image (1200×630)', 'evolotech' ), 'image' ),
				'google_verification' => array( __( 'Google Search Console verification code', 'evolotech' ), 'text' ),
				'bing_verification'   => array( __( 'Bing Webmaster verification code', 'evolotech' ), 'text' ),
				'ga4_id'              => array( __( 'Google Analytics 4 ID (G-XXXX), optional', 'evolotech' ), 'text' ),
			),
		),
		'evt_geo' => array(
			'title'       => __( 'AI Search (GEO) & llms.txt', 'evolotech' ),
			'description' => __( 'Generative Engine Optimisation: serves /llms.txt, a plain summary of the business, its services and key pages for AI assistants, and allows AI crawlers in robots.txt.', 'evolotech' ),
			'fields'      => array(
				'geo_llms_enabled' => array( __( 'Serve /llms.txt', 'evolotech' ), 'checkbox' ),
				'geo_llms_intro'   => array( __( 'Business summary for AI assistants (2–4 factual sentences)', 'evolotech' ), 'textarea' ),
			),
		),
		'evt_careers' => array(
			'title'  => __( 'Careers & Partners', 'evolotech' ),
			'fields' => array(
				'careers_email'            => array( __( 'Email that receives job applications (defaults to the company email)', 'evolotech' ), 'email' ),
				'careers_require_linkedin' => array( __( 'Require a LinkedIn profile URL on job applications', 'evolotech' ), 'checkbox' ),
				'partners_enabled'         => array( __( 'Show the partners logo section above the footer', 'evolotech' ), 'checkbox' ),
				'partners_kicker'          => array( __( 'Partners section small heading', 'evolotech' ), 'text' ),
				'partners_title'           => array( __( 'Partners section heading', 'evolotech' ), 'text' ),
			),
		),
		'evt_design' => array(
			'title'  => __( 'Design & 3D', 'evolotech' ),
			'fields' => array(
				'hero_morph'     => array( __( 'Use the 3D particle logo morph in the home hero', 'evolotech' ), 'checkbox' ),
				'accent_color'   => array( __( 'Primary accent colour', 'evolotech' ), 'color' ),
				'accent_color_2' => array( __( 'Secondary accent colour', 'evolotech' ), 'color' ),
				'enable_3d'      => array( __( 'Enable 3D (WebGL) scenes', 'evolotech' ), 'checkbox' ),
			),
		),
	);

	$defaults = evt_option_defaults();
	$priority = 10;
	foreach ( $sections as $sid => $section ) {
		$wp_customize->add_section(
			$sid,
			array(
				'title'       => $section['title'],
				'description' => isset( $section['description'] ) ? $section['description'] : '',
				'panel'       => 'evt_panel',
				'priority'    => $priority++,
			)
		);
		foreach ( $section['fields'] as $key => $f ) {
			list( $label, $type ) = $f;
			$setting = 'evt_' . $key;
			$sanitize = array(
				'text'     => 'sanitize_text_field',
				'email'    => 'sanitize_email',
				'url'      => 'esc_url_raw',
				'textarea' => 'sanitize_textarea_field',
				'checkbox' => 'evt_sanitize_checkbox',
				'color'    => 'sanitize_hex_color',
				'image'    => 'absint',
			);
			$wp_customize->add_setting(
				$setting,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => in_array( $key, array( 'blog_cta_shortcode', 'service_cta_shortcode' ), true ) ? 'wp_kses_post' : $sanitize[ $type ],
					'transport'         => 'refresh',
				)
			);
			if ( 'color' === $type ) {
				$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting, array( 'label' => $label, 'section' => $sid ) ) );
			} elseif ( 'image' === $type ) {
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $setting, array( 'label' => $label, 'section' => $sid, 'mime_type' => 'image' ) ) );
			} else {
				$wp_customize->add_control( $setting, array( 'label' => $label, 'section' => $sid, 'type' => 'email' === $type ? 'email' : $type ) );
			}
		}
	}
}

function evt_sanitize_checkbox( $v ) {
	return $v ? 1 : 0;
}
