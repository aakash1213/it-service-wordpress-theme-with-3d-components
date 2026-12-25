<?php
/**
 * Shared helpers: options, company data and the SVG icon set.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every Customizer setting.
 * The importer writes the real values; these are only fallbacks.
 */
function evt_option_defaults() {
	return array(
		'company_name'       => get_bloginfo( 'name' ),
		'legal_name'         => '',
		'alternate_names'    => '',
		'tagline'            => get_bloginfo( 'description' ),
		'founding_date'      => '',
		'registration_id'    => '',
		'phone'              => '',
		'phone_alt'          => '',
		'email'              => '',
		'whatsapp'           => '',
		'street'             => '',
		'locality'           => '',
		'region'             => '',
		'region_code'        => '',
		'postal_code'        => '',
		'country'            => '',
		'country_code'       => '',
		'latitude'           => '',
		'longitude'          => '',
		'map_embed_url'      => '',
		'gbp_url'            => '',
		'hours'              => '',
		'hours_schema'       => '',
		'price_range'        => '',
		'area_served'        => '',
		'knows_about'        => '',
		'social_facebook'    => '',
		'social_instagram'   => '',
		'social_linkedin'    => '',
		'social_linkedin_2'  => '',
		'social_x'           => '',
		'social_youtube'     => '',
		'social_goodfirms'   => '',
		'social_clutch'      => '',
		'header_cta_label'   => '',
		'header_cta_url'     => '',
		'footer_about'       => '',
		'footer_copyright'   => '',
		'blog_hero_title'    => '',
		'blog_hero_text'     => '',
		'blog_cta_shortcode' => '',
		'service_cta_title'  => '',
		'service_cta_text'   => '',
		'service_cta_shortcode' => '',
		'default_og_image'   => '',
		'twitter_handle'     => '',
		'seo_enabled'        => 1,
		'seo_title_sep'      => '|',
		'geo_llms_enabled'   => 1,
		'geo_llms_intro'     => '',
		'google_verification' => '',
		'bing_verification'  => '',
		'ga4_id'             => '',
		'enable_3d'          => 1,
		'show_whatsapp_fab'  => 1,
		'accent_color'       => '#145c89',
		'accent_color_2'     => '#e30613',
		'topbar_enabled'     => 1,
		'careers_email'      => '',
		'careers_require_linkedin' => 1,
		'partners_enabled'   => 1,
		'partners_kicker'    => 'Partners & certifications',
		'partners_title'     => 'Trusted platforms we build with',
		'hero_morph'         => 1,
		'topbar_text'        => '',
	);
}

/**
 * Read a theme option (Customizer theme_mod) with a fallback default.
 *
 * @param string $key Option key.
 * @return mixed
 */
function evt_opt( $key ) {
	$defaults = evt_option_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'evt_' . $key, $default );
}

/**
 * True when a dedicated SEO plugin is active, or when the theme's SEO output is switched off.
 * In both cases the theme leaves meta tags and schema to the plugin.
 */
function evt_seo_disabled() {
	$plugin = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
	return (bool) apply_filters( 'evt_seo_disabled', $plugin || ! evt_opt( 'seo_enabled' ) );
}

/** Company phone number as a tel: href. */
function evt_tel_href( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/** WhatsApp click-to-chat URL. */
function evt_whatsapp_url( $text = '' ) {
	$num = preg_replace( '/[^0-9]/', '', (string) evt_opt( 'whatsapp' ) );
	if ( ! $num ) {
		return '';
	}
	$url = 'https://wa.me/' . $num;
	if ( $text ) {
		$url .= '?text=' . rawurlencode( $text );
	}
	return $url;
}

/** Single-line postal address. */
function evt_address_line() {
	$parts = array_filter(
		array(
			evt_opt( 'street' ),
			evt_opt( 'locality' ),
			trim( evt_opt( 'region' ) . ' ' . evt_opt( 'postal_code' ) ),
			evt_opt( 'country' ),
		)
	);
	return implode( ', ', $parts );
}

/** Social profiles that have a URL, keyed by network. */
function evt_social_links() {
	$networks = array(
		'facebook'   => __( 'Facebook', 'evolotech' ),
		'instagram'  => __( 'Instagram', 'evolotech' ),
		'linkedin'   => __( 'LinkedIn', 'evolotech' ),
		'linkedin_2' => __( 'LinkedIn', 'evolotech' ),
		'x'          => __( 'X (Twitter)', 'evolotech' ),
		'youtube'    => __( 'YouTube', 'evolotech' ),
		'goodfirms'  => __( 'GoodFirms', 'evolotech' ),
		'clutch'     => __( 'Clutch', 'evolotech' ),
	);
	$out = array();
	foreach ( $networks as $key => $label ) {
		$url = evt_opt( 'social_' . $key );
		if ( $url ) {
			$out[ $key ] = array(
				'label' => $label,
				'url'   => $url,
				'icon'  => 'linkedin_2' === $key ? 'linkedin' : $key,
			);
		}
	}
	return $out;
}

/** Split a textarea/comma option into a clean array. */
function evt_list( $value, $sep = "\n" ) {
	if ( is_array( $value ) ) {
		return array_values( array_filter( array_map( 'trim', $value ) ) );
	}
	$value = str_replace( "\r", '', (string) $value );
	if ( ',' === $sep ) {
		$value = str_replace( "\n", ',', $value );
	}
	return array_values( array_filter( array_map( 'trim', explode( $sep, $value ) ) ) );
}

/**
 * Inline SVG icon (24x24 line icons).
 *
 * @param string $name  Icon name.
 * @param string $class Extra CSS class.
 * @return string
 */
function evt_icon( $name, $class = '' ) {
	$paths = evt_icon_paths();
	$name = isset( $paths[ $name ] ) ? $name : 'code';
	return evt_icon_svg( $paths[ $name ], $class );
}

/** All icon paths, keyed by icon name. */
function evt_icon_paths() {
	static $paths = null;
	if ( null === $paths ) {
		$paths = array(
			'code'       => '<path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/><path d="m14.5 4-5 16"/>',
			'globe'      => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
			'cart'       => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>',
			'mobile'     => '<rect x="5" y="2" width="14" height="20" rx="2.5"/><path d="M11 18h2"/>',
			'layout'     => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>',
			'cloud'      => '<path d="M17.5 19H9a7 7 0 1 1 6.7-9h1.8a4.5 4.5 0 1 1 0 9z"/>',
			'infinity'   => '<path d="M12 12c-2-2.7-4-4-6-4a4 4 0 0 0 0 8c2 0 4-1.3 6-4zm0 0c2 2.7 4 4 6 4a4 4 0 0 0 0-8c-2 0-4 1.3-6 4z"/>',
			'brain'      => '<path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 4.44-1.04z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-4.44-1.04z"/>',
			'search'     => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
			'megaphone'  => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
			'shield'     => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
			'server'     => '<rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><path d="M6 6h.01"/><path d="M6 18h.01"/>',
			'message'    => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
			'refresh'    => '<path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/>',
			'building'   => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
			'pen'        => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
			'check'      => '<path d="M20 6 9 17l-5-5"/>',
			'arrow'      => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
			'arrow-up'   => '<path d="m18 15-6-6-6 6"/>',
			'chevron'    => '<path d="m6 9 6 6 6-6"/>',
			'phone'      => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
			'mail'       => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
			'pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
			'clock'      => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
			'calendar'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
			'user'       => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
			'users'      => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9"/><path d="M16 3.1a4 4 0 0 1 0 7.8"/>',
			'target'     => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
			'rocket'     => '<path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.8.7-2.1-.1-2.9a2.2 2.2 0 0 0-2.9-.1z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.9A12.9 12.9 0 0 1 22 2c0 2.7-.8 7.5-6 11a22.4 22.4 0 0 1-4 2z"/><path d="M9 12H4s.6-3 2-4c1.6-1.1 5 0 5 0"/><path d="M12 15v5s3-.6 4-2c1.1-1.6 0-5 0-5"/>',
			'layers'     => '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/>',
			'zap'        => '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
			'trending'   => '<path d="m23 6-9.5 9.5-5-5L1 18"/><path d="M17 6h6v6"/>',
			'handshake'  => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1 1 0 1 1-3-3l2.8-2.8a5.8 5.8 0 0 1 7.1-.9l.5.3a2 2 0 0 0 1.5.2L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
			'star'       => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8-6.2-3.2-6.2 3.2L7 14.2 2 9.3l6.9-1z"/>',
			'quote'      => '<path d="M3 21c3 0 7-1 7-8V5c0-1.3-.8-2-2-2H4c-1.3 0-2 .8-2 2v6c0 1.3.8 2 2 2h3c0 4-1.5 6-4 6z"/><path d="M14 21c3 0 7-1 7-8V5c0-1.3-.8-2-2-2h-4c-1.3 0-2 .8-2 2v6c0 1.3.8 2 2 2h3c0 4-1.5 6-4 6z"/>',
			'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
			'close'      => '<path d="M18 6 6 18M6 6l12 12"/>',
			'list'       => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
			'bulb'       => '<path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/>',
			'chart'      => '<path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
			'cpu'        => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>',
			'facebook'   => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
			'instagram'  => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.4A4 4 0 1 1 12.6 8 4 4 0 0 1 16 11.4z"/><path d="M17.5 6.5h.01"/>',
			'linkedin'   => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
			'x'          => '<path d="M4 4l16 16M20 4 4 20"/>',
			'youtube'    => '<path d="M22.5 6.4a2.8 2.8 0 0 0-2-2C18.9 4 12 4 12 4s-6.9 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1 12a29 29 0 0 0 .5 5.6 2.8 2.8 0 0 0 2 2c1.6.4 8.5.4 8.5.4s6.9 0 8.5-.4a2.8 2.8 0 0 0 2-2A29 29 0 0 0 23 12a29 29 0 0 0-.5-5.6z"/><path d="m9.8 15.5 5.7-3.5-5.7-3.5z"/>',
			'goodfirms'  => '<circle cx="12" cy="12" r="10"/><path d="M16 9.5A4.5 4.5 0 1 0 16.5 13H12"/>',
			'clutch'     => '<path d="M17 7.5A6 6 0 1 0 17 16.5"/>',
			'whatsapp'   => '<path d="M3 21l1.7-5A9 9 0 1 1 8 19.3z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1.2-1.2-2-1-1 .7a4 4 0 0 1-2.2-2.2l.7-1-1-2z"/>',
			'share'      => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/>',
			'link'       => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.8 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>',
			'folder'     => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
			'tag'        => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><path d="M7 7h.01"/>',
			'help'       => '<circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
			'heart'      => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
			'truck'      => '<path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
			'car'        => '<path d="M5 17h14v-5l-2-5H7l-2 5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/>',
			'leaf'       => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6"/>',
			'film'       => '<rect x="2" y="2" width="20" height="20" rx="2.2"/><path d="M7 2v20M17 2v20M2 12h20M2 7h5M2 17h5M17 17h5M17 7h5"/>',
			'plane'      => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
			'factory'    => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/>',
			'graduation' => '<path d="M22 10 12 5 2 10l10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
			'landmark'   => '<path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2l8 5H4z"/>',
			'wallet'     => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4z"/>',
			'bag'        => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
			'bot'        => '<rect x="3" y="8" width="18" height="12" rx="3"/><path d="M12 8V4"/><circle cx="12" cy="3" r="1"/><path d="M9 13h.01M15 13h.01"/><path d="M9 17h6"/><path d="M1 13v3M23 13v3"/>',
			'mic'        => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0"/><path d="M12 18v4M8 22h8"/>',
			'wave'       => '<path d="M2 12h2M6 8v8M10 4v16M14 7v10M18 10v4M22 12h-2"/>',
			'chat'       => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.6 8.6 0 0 1-3.8-.9L3 21l1.9-5.2A8.4 8.4 0 0 1 12 3a8.5 8.5 0 0 1 9 8.5z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/>',
			'store'      => '<path d="M3 9 4.5 4h15L21 9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M5 12v9h14v-9"/><path d="M10 21v-5h4v5"/>',
			'receipt'    => '<path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2l-3 2-3-2-2 2-2-2-3 2z"/><path d="M8 8h8M8 12h8M8 16h5"/>',
			'utensils'   => '<path d="M3 2v7a3 3 0 0 0 6 0V2M6 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6h5zM21 15v7"/>',
			'shirt'      => '<path d="M20.4 6.5 16 3a4 4 0 0 1-8 0L3.6 6.5l2 4.5L8 10v11h8V10l2.4 1z"/>',
			'hotel'      => '<path d="M3 21V7l9-4 9 4v14"/><path d="M9 21v-5h6v5"/><path d="M8 9h.01M12 9h.01M16 9h.01M8 13h.01M12 13h.01M16 13h.01"/>',
			'map'        => '<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15M15 6v15"/>',
			'box'        => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
			'sparkles'   => '<path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 3v4M17 5h4M5 17v4M3 19h4"/>',
			'gauge'      => '<path d="M12 14 16 9"/><path d="M3.3 19a10 10 0 1 1 17.4 0z"/>',
			'barcode'    => '<path d="M3 5v14M7 5v14M10 5v14M14 5v14M17 5v14M21 5v14"/>',
			'phone-call' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/><path d="M15 2a7 7 0 0 1 7 7M15 6a3 3 0 0 1 3 3"/>',
			'plug'       => '<path d="M12 22v-5M9 8V2M15 8V2M6 8h12v4a6 6 0 0 1-12 0z"/>',
			'award'      => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13.5 17 22l-5-3-5 3 1.5-8.5"/>',
			'briefcase'  => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M2 13h20"/>',
			'lock'       => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
			'health'     => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
		);
	}
	return $paths;
}

/** Wrap icon paths in the SVG element. */
function evt_icon_svg( $inner, $class = '' ) {
	return '<svg class="evt-icon ' . esc_attr( $class ) . '" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/** Icon names offered in the admin icon pickers. */
function evt_icon_choices() {
	return array( 'code', 'globe', 'cart', 'mobile', 'layout', 'cloud', 'infinity', 'brain', 'search', 'megaphone', 'shield', 'server', 'message', 'refresh', 'building', 'pen', 'rocket', 'layers', 'zap', 'trending', 'handshake', 'target', 'bulb', 'chart', 'cpu', 'users', 'star', 'heart', 'truck', 'car', 'leaf', 'film', 'plane', 'factory', 'graduation', 'landmark', 'wallet', 'health', 'bag', 'bot', 'mic', 'wave', 'chat', 'store', 'receipt', 'utensils', 'shirt', 'hotel', 'map', 'box', 'sparkles', 'gauge', 'barcode', 'phone-call', 'plug', 'lock', 'award', 'briefcase' );
}

/** Allowed-HTML rule set that keeps inline SVG icons when content is escaped. */
function evt_kses_svg() {
	$svg = array(
		'svg'      => array( 'class' => true, 'width' => true, 'height' => true, 'viewbox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'aria-hidden' => true, 'focusable' => true, 'role' => true ),
		'path'     => array( 'd' => true ),
		'circle'   => array( 'cx' => true, 'cy' => true, 'r' => true ),
		'rect'     => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true ),
		'polyline' => array( 'points' => true ),
	);
	return array_merge( wp_kses_allowed_html( 'post' ), $svg );
}

/** Plain text (no tags, no HTML entities) for JSON-LD and other non-HTML output. */
function evt_plain_text( $text ) {
	return trim( html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

/** A post title as plain text. */
function evt_plain_title( $post = 0 ) {
	return evt_plain_text( get_the_title( $post ) );
}
