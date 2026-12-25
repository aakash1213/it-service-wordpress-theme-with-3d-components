<?php
/**
 * Shortcodes: every home/inner page section is a shortcode, so pages are built and edited in wp-admin.
 *
 * Lists inside shortcodes use one item per line, with fields separated by "|".
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/** Shortcode tag => callback. */
function evt_shortcode_map() {
	return array(
		'evt_hero'         => 'evt_sc_hero',
		'evt_section'      => 'evt_sc_section',
		'evt_services'     => 'evt_sc_services',
		'evt_stats'        => 'evt_sc_stats',
		'evt_features'     => 'evt_sc_features',
		'evt_process'      => 'evt_sc_process',
		'evt_split'        => 'evt_sc_split',
		'evt_tech'         => 'evt_sc_tech',
		'evt_marquee'      => 'evt_sc_marquee',
		'evt_industries'   => 'evt_sc_industries',
		'evt_testimonials' => 'evt_sc_testimonials',
		'evt_clients'      => 'evt_sc_clients',
		'evt_case_studies' => 'evt_sc_case_studies',
		'evt_team'         => 'evt_sc_team',
		'evt_faq'          => 'evt_sc_faq',
		'evt_posts'        => 'evt_sc_posts',
		'evt_cta'          => 'evt_sc_cta',
		'evt_contact_info' => 'evt_sc_contact_info',
		'evt_contact_form' => 'evt_sc_contact_form',
		'evt_contact'      => 'evt_sc_contact',
		'evt_map'          => 'evt_sc_map',
		'evt_globe'        => 'evt_sc_globe',
		'evt_company'      => 'evt_sc_company',
		'evt_social'       => 'evt_sc_social',
		'evt_button'       => 'evt_sc_button',
		'evt_bento'        => 'evt_sc_bento',
		'evt_tabs'         => 'evt_sc_tabs',
		'evt_pricing'      => 'evt_sc_pricing',
		'evt_compare'      => 'evt_sc_compare',
		'evt_chat_demo'    => 'evt_sc_chat_demo',
		'evt_products'     => 'evt_sc_products',
		'evt_portfolio'    => 'evt_sc_portfolio',
		'evt_jobs'         => 'evt_sc_jobs',
		'evt_partners'     => 'evt_sc_partners',
	);
}

add_action( 'init', static function () {
	foreach ( evt_shortcode_map() as $tag => $cb ) {
		add_shortcode( $tag, $cb );
	}
} );

/* ---------- helpers ---------- */

/**
 * Split shortcode enclosed content into lines (handles wpautop output).
 *
 * $repair describes the list format so content whose line breaks were lost (for example when a
 * Shortcode block was converted into a Paragraph block, which collapses new lines into spaces)
 * can be split back into items:
 *   array( 'mode' => 'icon' )                          first field of each item is an icon name
 *   array( 'mode' => 'fixed', 'fields' => 2, 'split' => 'last_token|first_token|sentence' )
 *   array( 'mode' => 'chat' )                          items start with "user:" / "bot:"
 */
function evt_sc_lines( $content, $repair = null ) {
	$content = do_shortcode( (string) $content );
	$content = preg_replace( '#<br\s*/?>|</p>\s*<p[^>]*>|</li>\s*<li[^>]*>|</div>\s*<div[^>]*>#i', "\n", (string) $content );
	$content = wp_strip_all_tags( $content );
	$content = evt_plain_text_keep_lines( $content );
	$lines   = evt_list( $content );
	if ( $repair && 1 === count( $lines ) ) {
		$lines = evt_sc_repair_lines( $lines[0], $repair );
	}
	return $lines;
}

/** Decode entities (also double-encoded ones such as &amp;amp;) but keep line breaks. */
function evt_plain_text_keep_lines( $text ) {
	for ( $i = 0; $i < 3 && preg_match( '/&(#\d+|#x[0-9a-f]+|[a-z][a-z0-9]+);/i', $text ); $i++ ) {
		$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	}
	return str_replace( "\xc2\xa0", ' ', $text );
}

/** Rebuild list items from a single line whose line breaks were collapsed into spaces. */
function evt_sc_repair_lines( $line, $repair ) {
	$mode = isset( $repair['mode'] ) ? $repair['mode'] : '';
	if ( 'chat' === $mode ) {
		$parts = preg_split( '/\s+(?=(?:bot|user|ai|customer)\s*:)/i', $line );
		return array_values( array_filter( array_map( 'trim', $parts ) ) );
	}
	$segs = array_map( 'trim', explode( '|', $line ) );
	if ( count( $segs ) < 3 ) {
		return array( $line );
	}
	if ( 'icon' === $mode ) {
		$icons = array_keys( evt_icon_paths() );
		$items = array();
		$cur   = array( array_shift( $segs ) );
		foreach ( $segs as $k => $seg ) {
			$is_last = ( count( $segs ) - 1 === $k );
			$pos     = strrpos( $seg, ' ' );
			$token   = false === $pos ? $seg : substr( $seg, $pos + 1 );
			$rest    = false === $pos ? '' : trim( substr( $seg, 0, $pos ) );
			$ends_ok = '' === $rest || preg_match( '#[.!?)\]/]$#', $rest ) || preg_match( '#^(big|wide|tall|normal|https?://\S+|/\S*)$#i', $rest );
			if ( ! $is_last && count( $cur ) >= 2 && in_array( strtolower( $token ), $icons, true ) && $ends_ok ) {
				$cur[]   = $rest;
				$items[] = $cur;
				$cur     = array( $token );
			} else {
				$cur[] = $seg;
			}
		}
		$items[] = $cur;
		return array_map( static function ( $f ) {
			return implode( ' | ', $f );
		}, $items );
	}
	if ( 'fixed' === $mode ) {
		$n = max( 2, (int) $repair['fields'] );
		if ( 0 !== ( count( $segs ) - 1 ) % ( $n - 1 ) ) {
			return array( $line );
		}
		$items = array();
		$cur   = array();
		foreach ( $segs as $k => $seg ) {
			if ( $k > 0 && 0 === $k % ( $n - 1 ) && count( $segs ) - 1 !== $k ) {
				list( $end, $start ) = evt_sc_split_boundary( $seg, isset( $repair['split'] ) ? $repair['split'] : 'last_token' );
				$cur[]   = $end;
				$items[] = implode( ' | ', $cur );
				$cur     = array( $start );
			} else {
				$cur[] = $seg;
			}
		}
		$items[] = implode( ' | ', $cur );
		return $items;
	}
	return array( $line );
}

/** Split "last field of item A  first field of item B" into its two parts. */
function evt_sc_split_boundary( $seg, $how ) {
	if ( 'sentence' === $how && preg_match( '/^(.*[.!?])\s+(\S.*)$/s', $seg, $m ) ) {
		return array( trim( $m[1] ), trim( $m[2] ) );
	}
	if ( 'label' === $how ) {
		// "…, Blue Dart AI & automation" => items "…, Blue Dart" + label "AI & automation".
		$t   = preg_split( '/\s+/', trim( $seg ) );
		$amp = false;
		foreach ( $t as $k => $w ) {
			if ( '&' === $w ) {
				$amp = $k;
			} elseif ( false !== $amp && preg_match( '/,$/', $w ) ) {
				$amp = false; // A comma after "&" means the "&" belongs to an item, not the label.
			}
		}
		if ( false === $amp || $amp < 1 ) {
			return evt_sc_split_boundary( $seg, 'last_token' );
		}
		$start = $amp - 1;
		while ( $start > 1 && preg_match( '/,$/', $t[ $start - 1 ] ) && preg_match( '/^\p{Ll}/u', $t[ $start ] ) ) {
			$start--;
		}
		return array( implode( ' ', array_slice( $t, 0, $start ) ), implode( ' ', array_slice( $t, $start ) ) );
	}
	if ( 'first_token' === $how ) {
		$pos = strpos( $seg, ' ' );
		return false === $pos ? array( $seg, '' ) : array( substr( $seg, 0, $pos ), trim( substr( $seg, $pos + 1 ) ) );
	}
	$pos = strrpos( $seg, ' ' );
	return false === $pos ? array( '', $seg ) : array( trim( substr( $seg, 0, $pos ) ), substr( $seg, $pos + 1 ) );
}

/** Decode HTML entities in every shortcode attribute (the editor may store "&" as "&amp;"); output is escaped later. */
function evt_decode_atts( $out ) {
	foreach ( $out as $k => $v ) {
		if ( is_string( $v ) ) {
			$out[ $k ] = evt_plain_text_keep_lines( $v );
		}
	}
	return $out;
}
add_action( 'init', static function () {
	foreach ( array_keys( evt_shortcode_map() ) as $tag ) {
		add_filter( 'shortcode_atts_' . $tag, 'evt_decode_atts' );
	}
}, 11 );

/** Split a line into fields by "|". */
function evt_sc_fields( $line, $n ) {
	$parts = array_map( 'trim', explode( '|', $line ) );
	return array_pad( $parts, $n, '' );
}

/** Open a section wrapper with optional heading block. */
function evt_section_open( $a, $extra_class = '' ) {
	$id    = ! empty( $a['id'] ) ? ' id="' . esc_attr( $a['id'] ) . '"' : '';
	$bg    = ! empty( $a['bg'] ) ? ' section--' . sanitize_html_class( $a['bg'] ) : '';
	$class = 'section ' . $extra_class . $bg . ( ! empty( $a['class'] ) ? ' ' . esc_attr( $a['class'] ) : '' );
	$label = ! empty( $a['title'] ) ? ' aria-label="' . esc_attr( wp_strip_all_tags( $a['title'] ) ) . '"' : '';
	$html  = '<section class="' . esc_attr( trim( $class ) ) . '"' . $id . $label . '><div class="container">';
	$html .= evt_section_head( $a );
	return $html;
}

function evt_section_close() {
	return '</div></section>';
}

/** Section heading: kicker, title (with optional gradient highlight) and intro. */
function evt_section_head( $a ) {
	if ( empty( $a['title'] ) && empty( $a['kicker'] ) && empty( $a['intro'] ) ) {
		return '';
	}
	$align = ! empty( $a['align'] ) ? ' section-head--' . sanitize_html_class( $a['align'] ) : '';
	$tag   = ( ! empty( $a['heading'] ) && in_array( $a['heading'], array( 'h1', 'h2', 'h3' ), true ) ) ? $a['heading'] : 'h2';
	$html  = '<div class="section-head reveal' . $align . '">';
	if ( ! empty( $a['kicker'] ) ) {
		$html .= '<p class="kicker">' . esc_html( $a['kicker'] ) . '</p>';
	}
	if ( ! empty( $a['title'] ) ) {
		$html .= '<' . $tag . ' class="section-title">' . evt_highlight( $a['title'], isset( $a['highlight'] ) ? $a['highlight'] : '' ) . '</' . $tag . '>';
	}
	if ( ! empty( $a['intro'] ) ) {
		$html .= '<p class="section-intro">' . esc_html( $a['intro'] ) . '</p>';
	}
	return $html . '</div>';
}

/** Escape a title and wrap the highlight phrase in a gradient span. */
function evt_highlight( $title, $highlight ) {
	$title = esc_html( $title );
	if ( $highlight ) {
		$h     = esc_html( $highlight );
		$pos   = strpos( $title, $h );
		if ( false !== $pos ) {
			$title = substr_replace( $title, '<span class="text-gradient">' . $h . '</span>', $pos, strlen( $h ) );
		}
	}
	return $title;
}

function evt_btn( $label, $url, $style = 'primary', $icon = 'arrow' ) {
	if ( ! $label || ! $url ) {
		return '';
	}
	return '<a class="btn btn--' . esc_attr( $style ) . '" href="' . esc_url( $url ) . '"><span>' . esc_html( $label ) . '</span>' . ( $icon ? evt_icon( $icon ) : '' ) . '</a>';
}

function evt_section_atts( $extra, $atts, $tag ) {
	$base = array(
		'title'     => '',
		'highlight' => '',
		'kicker'    => '',
		'intro'     => '',
		'id'        => '',
		'bg'        => '',
		'class'     => '',
		'align'     => '',
		'heading'   => 'h2',
	);
	return shortcode_atts( array_merge( $base, $extra ), $atts, $tag );
}

/* ---------- [evt_hero] ---------- */

/** 3D scene names the theme can render. */
function evt_scene_names() {
	return array( 'morph', 'circuit', 'core', 'globe', 'cube', 'bubbles', 'whatsapp', 'wave', 'bag' );
}

/** Markup for a 3D scene container with a CSS fallback. */
function evt_scene_markup( $scene, $class = 'split__3d', $extra = '' ) {
	if ( ! in_array( $scene, evt_scene_names(), true ) ) {
		return '';
	}
	evt_use_3d();
	if ( 'whatsapp' === $scene ) {
		$scene  = 'bubbles';
		$extra .= ' data-variant="whatsapp"';
	}
	if ( 'morph' === $scene ) {
		$extra .= ' data-icon="' . esc_url( EVT_URI . '/assets/brand/icon-512.png' ) . '"';
	}
	return '<div class="' . esc_attr( $class ) . '" data-evt-scene="' . esc_attr( $scene ) . '"' . $extra . ' aria-hidden="true"><div class="scene-fallback"><span class="orb orb--1"></span><span class="orb orb--2"></span></div></div>';
}

function evt_sc_hero( $atts, $content = '' ) {
	$a = shortcode_atts(
		array(
			'kicker'          => '',
			'title'           => '',
			'highlight'       => '',
			'text'            => '',
			'primary_label'   => '',
			'primary_url'     => '',
			'secondary_label' => '',
			'secondary_url'   => '',
			'badges'          => '',
			'cards'           => '',
			'scene'           => 'circuit',
			'heading'         => 'h1',
			'variant'         => '',
		),
		$atts,
		'evt_hero'
	);
	$badges = evt_list( $a['badges'], ',' );
	$cards  = array();
	foreach ( evt_list( $a['cards'], ';' ) as $c ) {
		$f = evt_sc_fields( $c, 3 );
		if ( '' !== $f[1] ) {
			$cards[] = $f;
		}
	}
	$cards = array_slice( $cards, 0, 3 ); // The layout has three card positions.
	$tag = in_array( $a['heading'], array( 'h1', 'h2' ), true ) ? $a['heading'] : 'h1';
	ob_start();
	?>
	<section class="hero <?php echo $a['variant'] ? 'hero--' . esc_attr( $a['variant'] ) : ''; ?>" aria-label="<?php echo esc_attr( wp_strip_all_tags( $a['title'] ) ); ?>">
		<div class="hero__bg" aria-hidden="true"><span class="hero__blob hero__blob--1"></span><span class="hero__blob hero__blob--2"></span><span class="hero__grid"></span></div>
		<div class="container hero__inner">
			<div class="hero__content">
				<?php if ( $a['kicker'] ) : ?>
					<p class="hero__kicker"><span class="pulse-dot" aria-hidden="true"></span><?php echo esc_html( $a['kicker'] ); ?></p>
				<?php endif; ?>
				<<?php echo esc_html( $tag ); ?> class="hero__title"><?php echo evt_highlight( $a['title'], $a['highlight'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?></<?php echo esc_html( $tag ); ?>>
				<?php if ( $a['text'] ) : ?>
					<p class="hero__text"><?php echo esc_html( $a['text'] ); ?></p>
				<?php endif; ?>
				<div class="hero__actions">
					<?php echo evt_btn( $a['primary_label'], $a['primary_url'], 'primary' ); // phpcs:ignore ?>
					<?php echo evt_btn( $a['secondary_label'], $a['secondary_url'], 'outline', 0 === strpos( $a['secondary_url'], 'tel:' ) ? 'phone' : '' ); // phpcs:ignore ?>
				</div>
				<?php if ( $badges ) : ?>
					<ul class="hero__badges">
						<?php foreach ( $badges as $b ) : ?>
							<li><?php echo evt_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $b ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="hero__visual">
				<?php
				$hero_scene = ( 'circuit' === $a['scene'] && evt_opt( 'hero_morph' ) ) ? 'morph' : $a['scene'];
				echo evt_scene_markup( $hero_scene, 'hero__scene' ); // phpcs:ignore
				?>
				<?php foreach ( $cards as $i => $c ) : ?>
					<div class="float-card float-card--<?php echo (int) $i + 1; ?>">
						<span class="float-card__icon"><?php echo evt_icon( $c[0] ? $c[0] : 'sparkles' ); // phpcs:ignore ?></span>
						<span><strong><?php echo esc_html( $c[1] ); ?></strong><small><?php echo esc_html( $c[2] ); ?></small></span>
					</div>
				<?php endforeach; ?>
				<?php if ( trim( $content ) ) : ?>
					<div class="hero__aside"><?php echo do_shortcode( $content ); // phpcs:ignore ?></div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/* ---------- [evt_section] generic wrapper ---------- */

function evt_sc_section( $atts, $content = '' ) {
	$a = evt_section_atts( array( 'width' => '' ), $atts, 'evt_section' );
	$inner = '<div class="prose' . ( 'narrow' === $a['width'] ? ' prose--narrow' : '' ) . ' reveal">' . do_shortcode( shortcode_unautop( $content ) ) . '</div>';
	return evt_section_open( $a, 'section--text' ) . $inner . evt_section_close();
}

/* ---------- [evt_services] ---------- */

function evt_sc_services( $atts ) {
	$a = evt_section_atts(
		array(
			'count'        => -1,
			'featured'     => '',
			'category'     => '',
			'columns'      => 3,
			'exclude'      => '',
			'button_label' => '',
			'button_url'   => '',
			'style'        => '',
		),
		$atts,
		'evt_services'
	);
	$args = array(
		'post_type'      => 'evt_service',
		'posts_per_page' => (int) $a['count'],
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( $a['featured'] ) {
		$args['meta_key']   = '_evt_featured'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( $a['category'] ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'evt_service_cat', 'field' => 'slug', 'terms' => evt_list( $a['category'], ',' ) ) ); // phpcs:ignore
	}
	if ( 'current' === $a['exclude'] && is_singular( 'evt_service' ) ) {
		$args['post__not_in'] = array( get_queried_object_id() );
	}
	$posts = get_posts( $args );
	if ( ! $posts ) {
		return '';
	}
	ob_start();
	echo evt_section_open( $a, 'section--services' ); // phpcs:ignore
	echo '<div class="grid grid--' . (int) $a['columns'] . ' stagger">';
	foreach ( $posts as $p ) {
		evt_service_card( $p, $a['style'] );
	}
	echo '</div>';
	if ( $a['button_label'] ) {
		echo '<div class="section-actions">' . evt_btn( $a['button_label'], $a['button_url'], 'outline' ) . '</div>'; // phpcs:ignore
	}
	echo evt_section_close(); // phpcs:ignore
	return ob_get_clean();
}

/* ---------- [evt_stats] Value | Label | Suffix ---------- */

function evt_sc_stats( $atts, $content = '' ) {
	$a     = evt_section_atts( array(), $atts, 'evt_stats' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'fixed', 'fields' => 2, 'split' => 'last_token' ) );
	if ( ! $lines ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--stats' ) . '<dl class="stats stagger">';
	foreach ( $lines as $line ) {
		list( $value, $label ) = evt_sc_fields( $line, 2 );
		preg_match( '/^([^0-9]*)([0-9][0-9,.]*)(.*)$/u', $value, $m );
		$num = $m ? $m[2] : '';
		$html .= '<div class="stat tilt"><dt class="stat__label">' . esc_html( $label ) . '</dt><dd class="stat__value"' . ( $num ? ' data-count="' . esc_attr( str_replace( ',', '', $num ) ) . '" data-prefix="' . esc_attr( $m[1] ) . '" data-suffix="' . esc_attr( $m[3] ) . '"' : '' ) . '>' . esc_html( $value ) . '</dd></div>';
	}
	return $html . '</dl>' . evt_section_close();
}

/* ---------- [evt_features] icon | Title | Text ---------- */

function evt_sc_features( $atts, $content = '' ) {
	$a     = evt_section_atts( array( 'columns' => 3, 'style' => 'cards' ), $atts, 'evt_features' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'icon' ) );
	if ( ! $lines ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--features' ) . '<div class="grid grid--' . (int) $a['columns'] . ' stagger features features--' . esc_attr( $a['style'] ) . '">';
	foreach ( $lines as $line ) {
		list( $icon, $title, $text ) = evt_sc_fields( $line, 3 );
		$html .= '<div class="feature tilt"><span class="feature__icon">' . evt_icon( $icon ) . '</span><h3 class="feature__title">' . esc_html( $title ) . '</h3><p class="feature__text">' . esc_html( $text ) . '</p></div>';
	}
	return $html . '</div>' . evt_section_close();
}

/* ---------- [evt_process] Title | Text ---------- */

function evt_sc_process( $atts, $content = '' ) {
	$a     = evt_section_atts( array(), $atts, 'evt_process' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'fixed', 'fields' => 2, 'split' => 'sentence' ) );
	if ( ! $lines ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--process' ) . '<ol class="process stagger">';
	foreach ( $lines as $i => $line ) {
		list( $title, $text ) = evt_sc_fields( $line, 2 );
		$html .= '<li class="process__step"><span class="process__num" aria-hidden="true">' . sprintf( '%02d', $i + 1 ) . '</span><div><h3 class="process__title">' . esc_html( $title ) . '</h3><p class="process__text">' . esc_html( $text ) . '</p></div></li>';
	}
	return $html . '</ol>' . evt_section_close();
}

/* ---------- [evt_split] text + media ---------- */

function evt_sc_split( $atts, $content = '' ) {
	$a = evt_section_atts(
		array(
			'image'        => '',
			'image_alt'    => '',
			'media'        => '',
			'reverse'      => '',
			'button_label' => '',
			'button_url'   => '',
			'badge'        => '',
		),
		$atts,
		'evt_split'
	);
	$head = $a;
	$head['intro'] = '';
	$media = '';
	if ( in_array( $a['media'], evt_scene_names(), true ) ) {
		$extra = 'globe' === $a['media'] ? ' data-lat="' . esc_attr( evt_opt( 'latitude' ) ) . '" data-lng="' . esc_attr( evt_opt( 'longitude' ) ) . '"' : '';
		$media = evt_scene_markup( $a['media'], 'split__3d', $extra );
	} elseif ( $a['image'] ) {
		$img   = is_numeric( $a['image'] ) ? wp_get_attachment_image( (int) $a['image'], 'large', false, array( 'loading' => 'lazy', 'alt' => $a['image_alt'] ) ) : '<img src="' . esc_url( $a['image'] ) . '" alt="' . esc_attr( $a['image_alt'] ) . '" loading="lazy">';
		$media = '<div class="split__img tilt">' . $img . '</div>';
	}
	if ( $a['badge'] ) {
		list( $bv, $bl ) = evt_sc_fields( str_replace( '{years}', evt_sc_company( array( 'field' => 'years' ) ), $a['badge'] ), 2 );
		$media .= '<div class="exp-badge"><strong>' . esc_html( do_shortcode( $bv ) ) . '</strong><span>' . esc_html( $bl ) . '</span></div>';
	}
	$section_a          = $a;
	$section_a['title'] = '';
	$section_a['kicker'] = '';
	$section_a['intro'] = '';
	$html  = evt_section_open( $section_a, 'section--split' );
	$html .= '<div class="split' . ( $a['reverse'] ? ' split--reverse' : '' ) . '"><div class="split__text reveal">' . evt_section_head( $head );
	$html .= '<div class="prose">' . do_shortcode( shortcode_unautop( wpautop( trim( $content ) ) ) ) . '</div>';
	if ( $a['button_label'] ) {
		$html .= '<p class="split__actions">' . evt_btn( $a['button_label'], $a['button_url'], 'primary' ) . '</p>';
	}
	$html .= '</div><div class="split__media reveal">' . $media . '</div></div>';
	return $html . evt_section_close();
}

/* ---------- [evt_tech] comma or line separated technologies ---------- */

function evt_sc_tech( $atts, $content = '' ) {
	$a     = evt_section_atts( array(), $atts, 'evt_tech' );
	$items = evt_list( implode( ',', evt_sc_lines( $content ) ), ',' );
	if ( ! $items ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--tech' ) . '<ul class="tech-cloud stagger">';
	foreach ( $items as $t ) {
		$html .= '<li class="tech-chip">' . esc_html( $t ) . '</li>';
	}
	return $html . '</ul>' . evt_section_close();
}

/* ---------- [evt_marquee] scrolling keywords ---------- */

/** Button that pauses all moving content on the page (WCAG 2.2.2 Pause, Stop, Hide). */
function evt_motion_toggle() {
	return '<button type="button" class="motion-toggle" data-motion-toggle aria-pressed="false"><span class="motion-toggle__icon" aria-hidden="true"></span><span class="motion-toggle__label">' . esc_html__( 'Pause animations', 'evolotech' ) . '</span></button>';
}

function evt_sc_marquee( $atts, $content = '' ) {
	$items = evt_list( implode( ',', evt_sc_lines( $content ) ), ',' );
	if ( ! $items ) {
		return '';
	}
	$row = '';
	foreach ( $items as $t ) {
		$row .= '<span class="marquee__item">' . esc_html( $t ) . '</span><span class="marquee__sep" aria-hidden="true">✦</span>';
	}
	return '<div class="marquee"><div class="marquee__track"><div class="marquee__row">' . $row . '</div><div class="marquee__row" aria-hidden="true">' . $row . '</div></div>' . evt_motion_toggle() . '</div>';
}

/* ---------- [evt_industries] ---------- */

function evt_sc_industries( $atts ) {
	$a     = evt_section_atts( array( 'count' => -1 ), $atts, 'evt_industries' );
	$posts = get_posts( array( 'post_type' => 'evt_industry', 'posts_per_page' => (int) $a['count'], 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'no_found_rows' => true ) );
	if ( ! $posts ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--industries' ) . '<ul class="industries stagger">';
	foreach ( $posts as $p ) {
		$icon  = get_post_meta( $p->ID, '_evt_icon', true );
		$html .= '<li class="industry tilt"><span class="industry__icon">' . evt_icon( $icon ? $icon : 'building' ) . '</span><span class="industry__name">' . esc_html( get_the_title( $p ) ) . '</span>' . ( $p->post_excerpt ? '<span class="industry__text">' . esc_html( $p->post_excerpt ) . '</span>' : '' ) . '</li>';
	}
	return $html . '</ul>' . evt_section_close();
}

/* ---------- [evt_testimonials] ---------- */

function evt_sc_testimonials( $atts ) {
	$a     = evt_section_atts( array( 'count' => 6 ), $atts, 'evt_testimonials' );
	$posts = get_posts( array( 'post_type' => 'evt_testimonial', 'posts_per_page' => (int) $a['count'], 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
	if ( ! $posts ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--testimonials' ) . '<div class="testimonials" data-evt-slider><div class="testimonials__track">';
	foreach ( $posts as $p ) {
		$rating  = (int) get_post_meta( $p->ID, '_evt_rating', true );
		$role    = get_post_meta( $p->ID, '_evt_role', true );
		$company = get_post_meta( $p->ID, '_evt_company', true );
		$stars   = '';
		if ( $rating ) {
			/* translators: %d: rating out of 5 */
			$stars = '<p class="testimonial__stars" aria-label="' . esc_attr( sprintf( __( 'Rated %d out of 5', 'evolotech' ), $rating ) ) . '">' . str_repeat( evt_icon( 'star', 'is-filled' ), $rating ) . '</p>';
		}
		$avatar = has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'thumbnail', array( 'class' => 'testimonial__avatar', 'loading' => 'lazy', 'alt' => evt_plain_title( $p ) ) ) : '<span class="testimonial__avatar testimonial__avatar--initial" aria-hidden="true">' . esc_html( mb_substr( get_the_title( $p ), 0, 1 ) ) . '</span>';
		$html  .= '<figure class="testimonial tilt">' . evt_icon( 'quote', 'testimonial__quote' ) . $stars . '<blockquote class="testimonial__text">' . wp_kses_post( wpautop( $p->post_content ) ) . '</blockquote><figcaption class="testimonial__author">' . $avatar . '<span><strong>' . esc_html( get_the_title( $p ) ) . '</strong><span>' . esc_html( trim( $role . ( $role && $company ? ', ' : '' ) . $company ) ) . '</span></span></figcaption></figure>';
	}
	$html .= '</div><div class="slider-nav"><button type="button" class="slider-btn" data-dir="-1" aria-label="' . esc_attr__( 'Previous', 'evolotech' ) . '">&larr;</button><button type="button" class="slider-btn" data-dir="1" aria-label="' . esc_attr__( 'Next', 'evolotech' ) . '">&rarr;</button></div></div>';
	return $html . evt_section_close();
}

/* ---------- [evt_clients] logo marquee ---------- */

function evt_sc_clients( $atts ) {
	$a     = evt_section_atts( array( 'count' => -1 ), $atts, 'evt_clients' );
	$posts = get_posts( array( 'post_type' => 'evt_client', 'posts_per_page' => (int) $a['count'], 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( ! $posts ) {
		return '';
	}
	$row = '';
	foreach ( $posts as $p ) {
		$url  = get_post_meta( $p->ID, '_evt_url', true );
		$logo = has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'medium', array( 'loading' => 'lazy', 'alt' => get_the_title( $p ) ) ) : '<span class="client-logo__name">' . esc_html( get_the_title( $p ) ) . '</span>';
		$row .= '<li class="client-logo">' . ( $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener nofollow">' . $logo . '</a>' : $logo ) . '</li>';
	}
	return evt_section_open( $a, 'section--clients' ) . '<div class="logo-marquee-wrap"><div class="logo-marquee"><ul class="logo-marquee__row">' . $row . '</ul><ul class="logo-marquee__row" aria-hidden="true">' . $row . '</ul></div>' . evt_motion_toggle() . '</div>' . evt_section_close();
}

/* ---------- [evt_case_studies] ---------- */

function evt_sc_case_studies( $atts ) {
	$a     = evt_section_atts( array( 'count' => 6, 'columns' => 3 ), $atts, 'evt_case_studies' );
	$posts = get_posts( array( 'post_type' => 'evt_case_study', 'posts_per_page' => (int) $a['count'], 'no_found_rows' => true ) );
	if ( ! $posts ) {
		return '';
	}
	ob_start();
	echo evt_section_open( $a, 'section--cases' ); // phpcs:ignore
	echo '<div class="grid grid--' . (int) $a['columns'] . ' stagger">';
	foreach ( $posts as $p ) {
		$industry = get_post_meta( $p->ID, '_evt_industry', true );
		$results  = evt_pipe_lines( get_post_meta( $p->ID, '_evt_results', true ) );
		echo '<article class="case-card tilt">';
		if ( has_post_thumbnail( $p ) ) {
			echo '<div class="case-card__media">' . get_the_post_thumbnail( $p, 'evt-card', array( 'loading' => 'lazy', 'alt' => evt_plain_title( $p ) ) ) . '</div>';
		}
		echo '<div class="case-card__body">';
		if ( $industry ) {
			echo '<span class="chip">' . esc_html( $industry ) . '</span>';
		}
		echo '<h3 class="case-card__title"><a class="stretched-link" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>';
		echo '<p>' . esc_html( get_the_excerpt( $p ) ) . '</p>';
		if ( $results ) {
			echo '<ul class="case-card__results">';
			foreach ( array_slice( $results, 0, 2 ) as $r ) {
				echo '<li><strong>' . esc_html( $r['title'] ) . '</strong> ' . esc_html( $r['text'] ) . '</li>';
			}
			echo '</ul>';
		}
		echo '</div></article>';
	}
	echo '</div>';
	echo evt_section_close(); // phpcs:ignore
	return ob_get_clean();
}

/* ---------- [evt_team] ---------- */

function evt_sc_team( $atts ) {
	$a     = evt_section_atts( array( 'count' => -1 ), $atts, 'evt_team' );
	$posts = get_posts( array( 'post_type' => 'evt_team', 'posts_per_page' => (int) $a['count'], 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( ! $posts ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--team' ) . '<div class="grid grid--4 stagger">';
	foreach ( $posts as $p ) {
		$role = get_post_meta( $p->ID, '_evt_role', true );
		$li   = get_post_meta( $p->ID, '_evt_linkedin', true );
		$img  = has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'medium', array( 'loading' => 'lazy', 'alt' => get_the_title( $p ) ) ) : '<span class="team-card__initial" aria-hidden="true">' . esc_html( mb_substr( get_the_title( $p ), 0, 1 ) ) . '</span>';
		$html .= '<article class="team-card tilt"><div class="team-card__media">' . $img . '</div><h3 class="team-card__name">' . esc_html( get_the_title( $p ) ) . '</h3><p class="team-card__role">' . esc_html( $role ) . '</p>' . ( $li ? '<a class="team-card__link" href="' . esc_url( $li ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( get_the_title( $p ) . ' on LinkedIn' ) . '">' . evt_icon( 'linkedin' ) . '</a>' : '' ) . '</article>';
	}
	return $html . '</div>' . evt_section_close();
}

/* ---------- [evt_faq] from the FAQ post type ---------- */

function evt_sc_faq( $atts ) {
	$a    = evt_section_atts( array( 'group' => '', 'limit' => -1, 'source' => '' ), $atts, 'evt_faq' );
	$faqs = 'page' === $a['source'] && get_the_ID() ? evt_get_post_faqs( get_the_ID() ) : evt_get_faq_group( $a['group'], (int) $a['limit'] );
	if ( ! $faqs ) {
		return '';
	}
	$head          = $a;
	$section_a     = $a;
	$section_a['title'] = '';
	$section_a['kicker'] = '';
	$section_a['intro'] = '';
	return evt_section_open( $section_a, 'section--faq' ) . '<div class="faq-layout"><div class="faq-layout__head reveal">' . evt_section_head( $head ) . '</div><div class="faq-layout__list reveal">' . evt_render_faqs( $faqs ) . '</div></div>' . evt_section_close();
}

/* ---------- [evt_posts] ---------- */

function evt_sc_posts( $atts ) {
	$a = evt_section_atts( array( 'count' => 3, 'category' => '', 'button_label' => '', 'button_url' => '' ), $atts, 'evt_posts' );
	$q = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => (int) $a['count'],
			'category_name'       => $a['category'],
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( ! $q->have_posts() ) {
		return '';
	}
	ob_start();
	echo evt_section_open( $a, 'section--posts' ); // phpcs:ignore
	echo '<div class="grid grid--3 stagger">';
	while ( $q->have_posts() ) {
		$q->the_post();
		evt_post_card();
	}
	wp_reset_postdata();
	echo '</div>';
	if ( $a['button_label'] ) {
		$url = $a['button_url'] ? $a['button_url'] : get_permalink( (int) get_option( 'page_for_posts' ) );
		echo '<div class="section-actions">' . evt_btn( $a['button_label'], $url, 'outline' ) . '</div>'; // phpcs:ignore
	}
	echo evt_section_close(); // phpcs:ignore
	return ob_get_clean();
}

/* ---------- [evt_cta] ---------- */

function evt_sc_cta( $atts ) {
	$a = shortcode_atts(
		array(
			'title'           => '',
			'highlight'       => '',
			'text'            => '',
			'button_label'    => '',
			'button_url'      => '',
			'secondary_label' => '',
			'secondary_url'   => '',
			'id'              => '',
		),
		$atts,
		'evt_cta'
	);
	if ( ! $a['button_label'] ) {
		$contact           = get_page_by_path( 'contact-us' );
		$a['button_label'] = __( 'Book a free consultation', 'evolotech' );
		$a['button_url']   = $contact ? get_permalink( $contact ) : home_url( '/' );
	}
	if ( ! $a['secondary_label'] && evt_opt( 'phone' ) ) {
		/* translators: %s: phone number */
		$a['secondary_label'] = sprintf( __( 'Call %s', 'evolotech' ), evt_opt( 'phone' ) );
		$a['secondary_url']   = evt_tel_href( evt_opt( 'phone' ) );
	}
	$id = $a['id'] ? ' id="' . esc_attr( $a['id'] ) . '"' : '';
	return '<section class="section section--cta"' . $id . '><div class="container"><div class="cta-band reveal"><div class="cta-band__bg" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div><div class="cta-band__text"><h2 class="cta-band__title">' . evt_highlight( $a['title'], $a['highlight'] ) . '</h2>' . ( $a['text'] ? '<p>' . esc_html( $a['text'] ) . '</p>' : '' ) . '</div><div class="cta-band__actions">' . evt_btn( $a['button_label'], $a['button_url'], 'light' ) . evt_btn( $a['secondary_label'], $a['secondary_url'], 'ghost', 'phone' ) . '</div></div></div></section>';
}

/* ---------- [evt_contact_info] ---------- */

function evt_sc_contact_info( $atts ) {
	$a     = evt_section_atts( array( 'layout' => 'grid' ), $atts, 'evt_contact_info' );
	$items = array();
	if ( evt_opt( 'phone' ) ) {
		$items[] = array( 'phone', __( 'Call us', 'evolotech' ), '<a href="' . esc_url( evt_tel_href( evt_opt( 'phone' ) ) ) . '">' . esc_html( evt_opt( 'phone' ) ) . '</a>' . ( evt_opt( 'phone_alt' ) ? '<br><a href="' . esc_url( evt_tel_href( evt_opt( 'phone_alt' ) ) ) . '">' . esc_html( evt_opt( 'phone_alt' ) ) . '</a>' : '' ) );
	}
	if ( evt_opt( 'email' ) ) {
		$items[] = array( 'mail', __( 'Email us', 'evolotech' ), '<a href="mailto:' . esc_attr( antispambot( evt_opt( 'email' ) ) ) . '">' . esc_html( antispambot( evt_opt( 'email' ) ) ) . '</a>' );
	}
	if ( evt_whatsapp_url() ) {
		$items[] = array( 'whatsapp', __( 'WhatsApp', 'evolotech' ), '<a href="' . esc_url( evt_whatsapp_url() ) . '" target="_blank" rel="noopener">' . esc_html__( 'Chat with us', 'evolotech' ) . '</a>' );
	}
	if ( evt_address_line() ) {
		$addr    = esc_html( evt_address_line() );
		$items[] = array( 'pin', __( 'Visit us', 'evolotech' ), evt_opt( 'gbp_url' ) ? '<a href="' . esc_url( evt_opt( 'gbp_url' ) ) . '" target="_blank" rel="noopener">' . $addr . '</a>' : $addr );
	}
	if ( evt_opt( 'hours' ) ) {
		$items[] = array( 'clock', __( 'Office hours', 'evolotech' ), esc_html( evt_opt( 'hours' ) ) );
	}
	if ( ! $items ) {
		return '';
	}
	$html = '<ul class="contact-cards contact-cards--' . esc_attr( $a['layout'] ) . '">';
	foreach ( $items as $it ) {
		$html .= '<li class="contact-card tilt"><span class="contact-card__icon">' . evt_icon( $it[0] ) . '</span><span><strong class="contact-card__label">' . esc_html( $it[1] ) . '</strong><span class="contact-card__value">' . $it[2] . '</span></span></li>';
	}
	$html .= '</ul>';
	if ( $a['title'] || $a['kicker'] ) {
		return evt_section_open( $a, 'section--contact-info' ) . $html . evt_section_close();
	}
	return $html;
}

/* ---------- [evt_contact_form] wraps Contact Form 7 ---------- */

function evt_sc_contact_form( $atts ) {
	$a  = shortcode_atts( array( 'id' => '', 'title' => '', 'text' => '' ), $atts, 'evt_contact_form' );
	$id = $a['id'] ? $a['id'] : get_option( 'evt_cf7_form_id' );
	$form = '';
	if ( $id && shortcode_exists( 'contact-form-7' ) ) {
		$form = do_shortcode( '[contact-form-7 id="' . esc_attr( $id ) . '"]' );
	} elseif ( current_user_can( 'manage_options' ) ) {
		$form = '<p class="notice-inline">' . esc_html__( 'Install and activate Contact Form 7, then run Appearance → EvoloTech Setup to create the enquiry form.', 'evolotech' ) . '</p>';
	} else {
		$form = '<p>' . sprintf(
			/* translators: %s: email link */
			esc_html__( 'Email us at %s', 'evolotech' ),
			'<a href="mailto:' . esc_attr( antispambot( evt_opt( 'email' ) ) ) . '">' . esc_html( antispambot( evt_opt( 'email' ) ) ) . '</a>'
		) . '</p>';
	}
	return '<div class="form-card">' . ( $a['title'] ? '<h2 class="form-card__title">' . esc_html( $a['title'] ) . '</h2>' : '' ) . ( $a['text'] ? '<p class="form-card__text">' . esc_html( $a['text'] ) . '</p>' : '' ) . $form . '</div>';
}

/* ---------- [evt_contact] info cards + form side by side ---------- */

function evt_sc_contact( $atts ) {
	$a = evt_section_atts( array( 'form_title' => '', 'form_text' => '' ), $atts, 'evt_contact' );
	$section_a = array_merge( $a, array( 'title' => '', 'kicker' => '', 'intro' => '' ) );
	return evt_section_open( $section_a, 'section--contact' ) . '<div class="contact-layout"><div class="contact-layout__info reveal">' . evt_section_head( $a ) . evt_sc_contact_info( array( 'layout' => 'stack' ) ) . evt_sc_social( array() ) . '</div><div class="contact-layout__form reveal">' . evt_sc_contact_form( array( 'title' => $a['form_title'], 'text' => $a['form_text'] ) ) . '</div></div>' . evt_section_close();
}

/* ---------- [evt_map] lazy Google Maps embed ---------- */

function evt_sc_map( $atts ) {
	$a   = shortcode_atts( array( 'height' => 420, 'title' => '' ), $atts, 'evt_map' );
	$src = evt_opt( 'map_embed_url' );
	if ( ! $src && evt_opt( 'latitude' ) ) {
		$src = 'https://maps.google.com/maps?q=' . rawurlencode( evt_opt( 'latitude' ) . ',' . evt_opt( 'longitude' ) ) . '&z=15&output=embed';
	}
	if ( ! $src ) {
		return '';
	}
	$title = $a['title'] ? $a['title'] : sprintf(
		/* translators: %s: company name */
		__( 'Map showing the location of %s', 'evolotech' ),
		evt_opt( 'company_name' )
	);
	return '<div class="map-embed" style="--map-h:' . (int) $a['height'] . 'px"><iframe title="' . esc_attr( $title ) . '" src="' . esc_url( $src ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>';
}

/* ---------- [evt_globe] 3D globe with HQ marker ---------- */

function evt_sc_globe( $atts, $content = '' ) {
	$a = evt_section_atts( array(), $atts, 'evt_globe' );
	$lat = evt_opt( 'latitude' );
	$lng = evt_opt( 'longitude' );
	$html  = evt_section_open( array_merge( $a, array( 'title' => '', 'kicker' => '', 'intro' => '' ) ), 'section--globe' );
	$html .= '<div class="split"><div class="split__text reveal">' . evt_section_head( $a ) . '<div class="prose">' . do_shortcode( shortcode_unautop( wpautop( trim( $content ) ) ) ) . '</div></div>';
	$html .= '<div class="split__media reveal">' . evt_scene_markup( 'globe', 'split__3d split__3d--globe', ' data-lat="' . esc_attr( $lat ) . '" data-lng="' . esc_attr( $lng ) . '"' ) . '</div></div>';
	return $html . evt_section_close();
}

/* ---------- [evt_company field=""] inline company data ---------- */

function evt_sc_company( $atts ) {
	$a     = shortcode_atts( array( 'field' => 'company_name', 'link' => '1' ), $atts, 'evt_company' );
	$field = sanitize_key( $a['field'] );
	if ( 'address' === $field ) {
		return esc_html( evt_address_line() );
	}
	if ( 'years' === $field ) {
		$founded = evt_opt( 'founding_date' );
		return $founded ? (string) max( 1, (int) wp_date( 'Y' ) - (int) substr( $founded, 0, 4 ) ) : '';
	}
	if ( 'founding_year' === $field ) {
		return esc_html( substr( (string) evt_opt( 'founding_date' ), 0, 4 ) );
	}
	if ( 'year' === $field ) {
		return esc_html( wp_date( 'Y' ) );
	}
	$value = evt_opt( $field );
	if ( ! is_scalar( $value ) ) {
		return '';
	}
	if ( $a['link'] && 'phone' === $field ) {
		return '<a href="' . esc_url( evt_tel_href( $value ) ) . '">' . esc_html( $value ) . '</a>';
	}
	if ( $a['link'] && 'email' === $field ) {
		return '<a href="mailto:' . esc_attr( antispambot( $value ) ) . '">' . esc_html( antispambot( $value ) ) . '</a>';
	}
	return esc_html( $value );
}

/* ---------- [evt_social] ---------- */

function evt_sc_social( $atts ) {
	$links = evt_social_links();
	if ( ! $links ) {
		return '';
	}
	$html = '<ul class="social">';
	foreach ( $links as $l ) {
		/* translators: %s: social network */
		$html .= '<li><a href="' . esc_url( $l['url'] ) . '" target="_blank" rel="noopener me" aria-label="' . esc_attr( sprintf( __( 'EvoloTech on %s', 'evolotech' ), $l['label'] ) ) . '">' . evt_icon( $l['icon'] ) . '</a></li>';
	}
	return $html . '</ul>';
}

/* ---------- [evt_button] ---------- */

function evt_sc_button( $atts ) {
	$a = shortcode_atts( array( 'label' => '', 'url' => '', 'style' => 'primary' ), $atts, 'evt_button' );
	return evt_btn( $a['label'], $a['url'], sanitize_html_class( $a['style'] ) );
}

// Stop wpautop from wrapping block-level shortcodes in <p>.
add_filter( 'the_content', static function ( $content ) {
	$tags  = implode( '|', array_keys( evt_shortcode_map() ) );
	return preg_replace( '#<p>\s*(\[(?:' . $tags . ')[^\]]*\])\s*</p>#', '$1', $content );
}, 9 );

/* ---------- [evt_bento] icon | Title | Text | size (wide|tall|big) | url ---------- */

function evt_sc_bento( $atts, $content = '' ) {
	$a     = evt_section_atts( array(), $atts, 'evt_bento' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'icon' ) );
	if ( ! $lines ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--bento' ) . '<div class="bento stagger">';
	foreach ( $lines as $i => $line ) {
		list( $icon, $title, $text, $size, $url ) = evt_sc_fields( $line, 5 );
		$size  = in_array( $size, array( 'wide', 'tall', 'big' ), true ) ? ' bento__item--' . $size : '';
		$link  = $url ? '<a class="stretched-link bento__link" href="' . esc_url( $url ) . '">' . esc_html__( 'Learn more', 'evolotech' ) . evt_icon( 'arrow' ) . '</a>' : '';
		$html .= '<div class="bento__item tilt' . $size . ( 0 === $i ? ' bento__item--accent' : '' ) . '"><span class="bento__glow" aria-hidden="true"></span><span class="bento__icon">' . evt_icon( $icon ) . '</span><h3 class="bento__title">' . esc_html( $title ) . '</h3><p class="bento__text">' . esc_html( $text ) . '</p>' . $link . '</div>';
	}
	return $html . '</div>' . evt_section_close();
}

/* ---------- [evt_tabs] Tab label | item, item, item  (or Tab | Paragraph text) ---------- */

function evt_sc_tabs( $atts, $content = '' ) {
	$a     = evt_section_atts( array( 'style' => 'chips' ), $atts, 'evt_tabs' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'fixed', 'fields' => 2, 'split' => 'label' ) );
	if ( ! $lines ) {
		return '';
	}
	$uid  = wp_unique_id( 'tabs-' );
	$nav  = '<div class="tabs__nav" role="tablist">';
	$body = '';
	foreach ( $lines as $i => $line ) {
		list( $label, $items ) = evt_sc_fields( $line, 2 );
		$tid  = $uid . '-' . $i;
		$nav .= '<button class="tabs__btn" type="button" role="tab" id="' . esc_attr( $tid ) . '-tab" aria-controls="' . esc_attr( $tid ) . '" aria-selected="' . ( 0 === $i ? 'true' : 'false' ) . '"' . ( 0 === $i ? '' : ' tabindex="-1"' ) . '>' . esc_html( $label ) . '</button>';
		if ( 'text' === $a['style'] ) {
			$inner = '<p>' . esc_html( $items ) . '</p>';
		} else {
			$inner = '<ul class="tech-cloud">';
			foreach ( evt_list( $items, ',' ) as $it ) {
				$inner .= '<li class="tech-chip">' . esc_html( $it ) . '</li>';
			}
			$inner .= '</ul>';
		}
		$body .= '<div class="tabs__panel" role="tabpanel" id="' . esc_attr( $tid ) . '" aria-labelledby="' . esc_attr( $tid ) . '-tab"' . ( 0 === $i ? '' : ' hidden' ) . '>' . $inner . '</div>';
	}
	return evt_section_open( $a, 'section--tabs' ) . '<div class="tabs reveal" data-evt-tabs>' . $nav . '</div>' . $body . '</div>' . evt_section_close();
}

/* ---------- [evt_pricing] Name | Price | Note | feature; feature | featured | Button | URL ---------- */

function evt_sc_pricing( $atts, $content = '' ) {
	$a     = evt_section_atts( array(), $atts, 'evt_pricing' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'fixed', 'fields' => 7, 'split' => 'first_token' ) );
	if ( ! $lines ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--pricing' ) . '<div class="pricing stagger">';
	foreach ( $lines as $line ) {
		list( $name, $price, $note, $features, $featured, $btn, $url ) = evt_sc_fields( $line, 7 );
		$url   = $url ? $url : '/contact-us/';
		$btn   = $btn ? $btn : __( 'Get started', 'evolotech' );
		$html .= '<div class="plan tilt' . ( $featured ? ' plan--featured' : '' ) . '">' . ( $featured ? '<span class="plan__flag">' . esc_html__( 'Most popular', 'evolotech' ) . '</span>' : '' ) . '<h3 class="plan__name">' . esc_html( $name ) . '</h3><p class="plan__price">' . esc_html( $price ) . '</p>' . ( $note ? '<p class="plan__note">' . esc_html( $note ) . '</p>' : '' ) . '<ul class="plan__features">';
		foreach ( evt_list( $features, ';' ) as $f ) {
			$html .= '<li>' . evt_icon( 'check' ) . '<span>' . esc_html( $f ) . '</span></li>';
		}
		$html .= '</ul>' . evt_btn( $btn, $url, $featured ? 'primary' : 'outline' ) . '</div>';
	}
	return $html . '</div>' . evt_section_close();
}

/* ---------- [evt_compare cols="Feature, Us, Them"] Feature | yes | no ---------- */

function evt_sc_compare( $atts, $content = '' ) {
	$a     = evt_section_atts( array( 'cols' => '' ), $atts, 'evt_compare' );
	$cols  = evt_list( $a['cols'], ',' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'fixed', 'fields' => max( 2, count( $cols ) ), 'split' => 'first_token' ) );
	if ( ! $lines || count( $cols ) < 2 ) {
		return '';
	}
	$cell = static function ( $v ) {
		$l = strtolower( trim( $v ) );
		if ( in_array( $l, array( 'yes', 'y', '✓' ), true ) ) {
			return '<span class="cmp-yes">' . evt_icon( 'check' ) . '<span class="screen-reader-text">' . esc_html__( 'Yes', 'evolotech' ) . '</span></span>';
		}
		if ( in_array( $l, array( 'no', 'n', '✗' ), true ) ) {
			return '<span class="cmp-no">' . evt_icon( 'close' ) . '<span class="screen-reader-text">' . esc_html__( 'No', 'evolotech' ) . '</span></span>';
		}
		return esc_html( $v );
	};
	$html = evt_section_open( $a, 'section--compare' ) . '<div class="compare reveal" tabindex="0" role="region" aria-label="' . esc_attr( $a['title'] ? sprintf( /* translators: %s: table title */ __( '%s (comparison table)', 'evolotech' ), wp_strip_all_tags( $a['title'] ) ) : __( 'Comparison table', 'evolotech' ) ) . '"><table class="compare__table"><thead><tr>';
	foreach ( $cols as $i => $c ) {
		$html .= '<th scope="col"' . ( 1 === $i ? ' class="is-us"' : '' ) . '>' . esc_html( $c ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( $lines as $line ) {
		$f     = evt_sc_fields( $line, count( $cols ) );
		$html .= '<tr><th scope="row">' . esc_html( $f[0] ) . '</th>';
		for ( $i = 1; $i < count( $cols ); $i++ ) {
			$html .= '<td' . ( 1 === $i ? ' class="is-us"' : '' ) . '>' . $cell( $f[ $i ] ) . '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>' . evt_section_close();
}

/* ---------- [evt_chat_demo style="whatsapp|web|voice" name=""] bot: text / user: text ---------- */

function evt_sc_chat_demo( $atts, $content = '' ) {
	$a     = shortcode_atts( array( 'style' => 'web', 'name' => '', 'status' => '' ), $atts, 'evt_chat_demo' );
	$lines = evt_sc_lines( $content, array( 'mode' => 'chat' ) );
	if ( ! $lines ) {
		return '';
	}
	$style  = in_array( $a['style'], array( 'web', 'whatsapp', 'voice' ), true ) ? $a['style'] : 'web';
	$name   = $a['name'] ? $a['name'] : evt_opt( 'company_name' );
	$status = $a['status'] ? $a['status'] : ( 'voice' === $style ? __( 'AI voice agent · on call', 'evolotech' ) : __( 'Online · replies instantly', 'evolotech' ) );
	$icon   = 'whatsapp' === $style ? 'whatsapp' : ( 'voice' === $style ? 'phone-call' : 'bot' );
	$html   = '<figure class="chat-demo chat-demo--' . esc_attr( $style ) . '" data-evt-chat><figcaption class="chat-demo__head"><span class="chat-demo__avatar">' . evt_icon( $icon ) . '</span><span><strong>' . esc_html( $name ) . '</strong><small>' . esc_html( $status ) . '</small></span>' . ( 'voice' === $style ? '<span class="chat-demo__wave" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>' : '' ) . '</figcaption><div class="chat-demo__body">';
	foreach ( $lines as $line ) {
		$who  = 'bot';
		$text = $line;
		if ( preg_match( '/^(bot|user|ai|customer)\s*:\s*(.+)$/i', $line, $m ) ) {
			$who  = in_array( strtolower( $m[1] ), array( 'user', 'customer' ), true ) ? 'user' : 'bot';
			$text = $m[2];
		}
		$html .= '<p class="chat-msg chat-msg--' . $who . '">' . esc_html( $text ) . '</p>';
	}
	$html .= '<p class="chat-typing" aria-hidden="true"><i></i><i></i><i></i></p></div></figure>';
	return $html;
}

/* ---------- [evt_products] from the Products post type ---------- */

function evt_product_card( $p ) {
	$icon     = get_post_meta( $p->ID, '_evt_icon', true );
	$tagline  = get_post_meta( $p->ID, '_evt_tagline', true );
	$best     = array_slice( evt_list( get_post_meta( $p->ID, '_evt_best_for', true ), ',' ), 0, 3 );
	$cats     = get_the_terms( $p, 'evt_product_cat' );
	$contact  = get_page_by_path( 'contact-us' );
	$demo     = get_post_meta( $p->ID, '_evt_demo_url', true );
	$demo     = $demo ? $demo : ( $contact ? evt_contact_service_url( get_the_title( $p ), $contact ) : '' );
	$html     = '<article class="product-card tilt"><span class="product-card__glow" aria-hidden="true"></span><div class="product-card__top"><span class="product-card__icon">' . evt_icon( $icon ? $icon : 'box' ) . '</span>' . ( $cats && ! is_wp_error( $cats ) ? '<span class="chip">' . esc_html( $cats[0]->name ) . '</span>' : '' ) . '</div>';
	$html    .= '<h3 class="product-card__title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>';
	if ( $tagline ) {
		$html .= '<p class="product-card__tagline">' . esc_html( $tagline ) . '</p>';
	}
	$html .= '<p class="product-card__text">' . esc_html( get_the_excerpt( $p ) ) . '</p>';
	if ( $best ) {
		$html .= '<ul class="product-card__tags">';
		foreach ( $best as $b ) {
			$html .= '<li>' . esc_html( $b ) . '</li>';
		}
		$html .= '</ul>';
	}
	$html .= '<div class="product-card__actions"><a class="btn btn--primary btn--sm" href="' . esc_url( get_permalink( $p ) ) . '"><span>' . esc_html__( 'View details', 'evolotech' ) . '</span>' . evt_icon( 'arrow' ) . '</a>' . ( $demo ? '<a class="btn btn--outline btn--sm" href="' . esc_url( $demo ) . '"><span>' . esc_html__( 'Request demo', 'evolotech' ) . '</span></a>' : '' ) . '</div></article>';
	return $html;
}

function evt_sc_products( $atts ) {
	$a    = evt_section_atts( array( 'count' => -1, 'category' => '', 'featured' => '', 'columns' => 3, 'exclude' => '', 'button_label' => '', 'button_url' => '', 'filter' => '' ), $atts, 'evt_products' );
	$args = array( 'post_type' => 'evt_product', 'posts_per_page' => (int) $a['count'], 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'no_found_rows' => true );
	if ( $a['featured'] ) {
		$args['meta_key']   = '_evt_featured'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( $a['category'] ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'evt_product_cat', 'field' => 'slug', 'terms' => evt_list( $a['category'], ',' ) ) ); // phpcs:ignore
	}
	if ( 'current' === $a['exclude'] && is_singular( 'evt_product' ) ) {
		$args['post__not_in'] = array( get_queried_object_id() );
	}
	$posts = get_posts( $args );
	if ( ! $posts ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--products' );
	if ( $a['filter'] ) {
		$terms = get_terms( array( 'taxonomy' => 'evt_product_cat', 'hide_empty' => true ) );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$html .= '<div class="cat-filter cat-filter--center" data-evt-filter role="group" aria-label="' . esc_attr__( 'Filter products', 'evolotech' ) . '"><button type="button" class="chip is-active" data-filter="*" aria-pressed="true">' . esc_html__( 'All products', 'evolotech' ) . '</button>';
			foreach ( $terms as $t ) {
				$html .= '<button type="button" class="chip" data-filter="' . esc_attr( $t->slug ) . '" aria-pressed="false">' . esc_html( $t->name ) . '</button>';
			}
			$html .= '</div>';
		}
	}
	$html .= '<div class="grid grid--' . (int) $a['columns'] . ' stagger products-grid">';
	foreach ( $posts as $p ) {
		$terms = get_the_terms( $p, 'evt_product_cat' );
		$slugs = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
		$html .= '<div class="products-grid__item" data-cats="' . esc_attr( $slugs ) . '">' . evt_product_card( $p ) . '</div>';
	}
	$html .= '</div>';
	if ( $a['button_label'] ) {
		$html .= '<div class="section-actions">' . evt_btn( $a['button_label'], $a['button_url'] ? $a['button_url'] : '/products/', 'outline' ) . '</div>';
	}
	return $html . evt_section_close();
}

/* ---------- [evt_portfolio] client projects with category filter ---------- */

/** One project card: a 3D browser mock-up with the site screenshot. */
function evt_project_card( $p ) {
	$url      = get_post_meta( $p->ID, '_evt_url', true );
	$host     = $url ? preg_replace( '#^www\.#', '', (string) wp_parse_url( $url, PHP_URL_HOST ) ) : '';
	$industry = get_post_meta( $p->ID, '_evt_industry', true );
	$platform = get_post_meta( $p->ID, '_evt_platform', true );
	$terms    = get_the_terms( $p, 'evt_project_cat' );
	$title    = get_the_title( $p );
	$screen   = has_post_thumbnail( $p )
		? get_the_post_thumbnail( $p, 'evt-card', array( 'loading' => 'lazy', 'alt' => sprintf( /* translators: %s: project */ __( '%s website homepage', 'evolotech' ), $title ) ) )
		: '<span class="browser__placeholder" aria-hidden="true"><span>' . esc_html( mb_substr( $title, 0, 1 ) ) . '</span></span>';
	$html  = '<article class="project-card">';
	$html .= '<div class="project-card__frame"><div class="browser"><div class="browser__bar" aria-hidden="true"><i></i><i></i><i></i><span class="browser__url">' . esc_html( $host ) . '</span></div><div class="browser__screen">' . $screen . '</div></div></div>';
	$html .= '<div class="project-card__body"><div class="project-card__tags">';
	if ( $terms && ! is_wp_error( $terms ) ) {
		$html .= '<span class="chip">' . esc_html( $terms[0]->name ) . '</span>';
	}
	if ( $platform ) {
		$html .= '<span class="chip chip--soft">' . esc_html( $platform ) . '</span>';
	}
	$html .= '</div><h3 class="project-card__title">' . esc_html( $title ) . '</h3>';
	if ( $industry ) {
		$html .= '<p class="project-card__industry">' . esc_html( $industry ) . '</p>';
	}
	if ( $p->post_excerpt ) {
		$html .= '<p class="project-card__text">' . esc_html( $p->post_excerpt ) . '</p>';
	}
	if ( $url ) {
		/* translators: %s: project name */
		$html .= '<a class="project-card__link stretched-link" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( sprintf( __( 'Visit the %s website (opens in a new tab)', 'evolotech' ), $title ) ) . '">' . esc_html__( 'Visit website', 'evolotech' ) . evt_icon( 'link' ) . '</a>';
	}
	return $html . '</div></article>';
}

function evt_sc_portfolio( $atts ) {
	$a    = evt_section_atts( array( 'count' => -1, 'category' => '', 'featured' => '', 'filter' => '1', 'columns' => 3, 'button_label' => '', 'button_url' => '' ), $atts, 'evt_portfolio' );
	$args = array( 'post_type' => 'evt_project', 'posts_per_page' => (int) $a['count'], 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'no_found_rows' => true );
	if ( $a['featured'] ) {
		$args['meta_key']   = '_evt_featured'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( $a['category'] ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'evt_project_cat', 'field' => 'slug', 'terms' => evt_list( $a['category'], ',' ) ) ); // phpcs:ignore
	}
	$posts = get_posts( $args );
	if ( ! $posts ) {
		return '';
	}
	$html = evt_section_open( $a, 'section--portfolio' );
	if ( $a['filter'] && ! $a['category'] ) {
		$terms = get_terms( array( 'taxonomy' => 'evt_project_cat', 'hide_empty' => true, 'orderby' => 'term_order' ) );
		if ( $terms && ! is_wp_error( $terms ) && count( $terms ) > 1 ) {
			$html .= '<div class="cat-filter cat-filter--center" data-evt-filter role="group" aria-label="' . esc_attr__( 'Filter projects', 'evolotech' ) . '"><button type="button" class="chip is-active" data-filter="*" aria-pressed="true">' . esc_html__( 'All projects', 'evolotech' ) . ' <span class="chip__count">' . count( $posts ) . '</span></button>';
			foreach ( $terms as $t ) {
				$html .= '<button type="button" class="chip" data-filter="' . esc_attr( $t->slug ) . '" aria-pressed="false">' . esc_html( $t->name ) . ' <span class="chip__count">' . (int) $t->count . '</span></button>';
			}
			$html .= '</div>';
		}
	}
	$html .= '<div class="grid grid--' . (int) $a['columns'] . ' stagger products-grid portfolio-grid">';
	foreach ( $posts as $p ) {
		$terms = get_the_terms( $p, 'evt_project_cat' );
		$slugs = $terms && ! is_wp_error( $terms ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
		$html .= '<div class="products-grid__item" data-cats="' . esc_attr( $slugs ) . '">' . evt_project_card( $p ) . '</div>';
	}
	$html .= '</div>';
	if ( $a['button_label'] ) {
		$html .= '<div class="section-actions">' . evt_btn( $a['button_label'], $a['button_url'] ? $a['button_url'] : '/portfolio/', 'outline' ) . '</div>';
	}
	$GLOBALS['evt_listed_projects'] = $posts;
	return $html . evt_section_close();
}

/* ---------- [evt_jobs] open positions ---------- */

function evt_job_meta_chips( $id ) {
	$types = array( 'FULL_TIME' => __( 'Full-time', 'evolotech' ), 'PART_TIME' => __( 'Part-time', 'evolotech' ), 'CONTRACTOR' => __( 'Contract', 'evolotech' ), 'INTERN' => __( 'Internship', 'evolotech' ) );
	$modes = array( 'onsite' => __( 'On-site', 'evolotech' ), 'hybrid' => __( 'Hybrid', 'evolotech' ), 'remote' => __( 'Remote', 'evolotech' ) );
	$items = array();
	$loc   = get_post_meta( $id, '_evt_job_location', true );
	$type  = get_post_meta( $id, '_evt_job_type', true );
	$mode  = get_post_meta( $id, '_evt_job_mode', true );
	$exp   = get_post_meta( $id, '_evt_job_experience', true );
	if ( $loc ) {
		$items[] = array( 'pin', $loc );
	}
	if ( $type && isset( $types[ $type ] ) ) {
		$items[] = array( 'clock', $types[ $type ] );
	}
	if ( $mode && isset( $modes[ $mode ] ) ) {
		$items[] = array( 'building', $modes[ $mode ] );
	}
	if ( $exp ) {
		$items[] = array( 'trending', $exp );
	}
	$html = '<ul class="job-meta">';
	foreach ( $items as $it ) {
		$html .= '<li>' . evt_icon( $it[0] ) . '<span>' . esc_html( $it[1] ) . '</span></li>';
	}
	return $html . '</ul>';
}

function evt_sc_jobs( $atts ) {
	$a    = evt_section_atts( array( 'count' => -1 ), $atts, 'evt_jobs' );
	$jobs = get_posts( array( 'post_type' => 'evt_job', 'posts_per_page' => (int) $a['count'], 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
	$html = evt_section_open( $a, 'section--jobs' );
	if ( ! $jobs ) {
		$html .= '<div class="empty-state">' . evt_icon( 'users' ) . '<h3>' . esc_html__( 'No open positions right now', 'evolotech' ) . '</h3><p>' . esc_html__( 'We are always happy to meet talented people. Send us a general application and we will contact you when a matching role opens.', 'evolotech' ) . '</p>' . evt_btn( __( 'Send a general application', 'evolotech' ), '#apply', 'primary' ) . '</div>';
		return $html . evt_section_close();
	}
	$terms = get_terms( array( 'taxonomy' => 'evt_job_dept', 'hide_empty' => true ) );
	if ( $terms && ! is_wp_error( $terms ) && count( $terms ) > 1 ) {
		$html .= '<div class="cat-filter cat-filter--center" data-evt-filter role="group" aria-label="' . esc_attr__( 'Filter jobs by department', 'evolotech' ) . '"><button type="button" class="chip is-active" data-filter="*" aria-pressed="true">' . esc_html__( 'All roles', 'evolotech' ) . '</button>';
		foreach ( $terms as $t ) {
			$html .= '<button type="button" class="chip" data-filter="' . esc_attr( $t->slug ) . '" aria-pressed="false">' . esc_html( $t->name ) . '</button>';
		}
		$html .= '</div>';
	}
	$html .= '<div class="jobs-list stagger products-grid">';
	foreach ( $jobs as $j ) {
		$dept  = get_the_terms( $j, 'evt_job_dept' );
		$slugs = $dept && ! is_wp_error( $dept ) ? implode( ' ', wp_list_pluck( $dept, 'slug' ) ) : '';
		$html .= '<div class="products-grid__item" data-cats="' . esc_attr( $slugs ) . '"><article class="job-card tilt"><div class="job-card__main">';
		if ( $dept && ! is_wp_error( $dept ) ) {
			$html .= '<span class="chip">' . esc_html( $dept[0]->name ) . '</span>';
		}
		$html .= '<h3 class="job-card__title"><a class="stretched-link" href="' . esc_url( get_permalink( $j ) ) . '">' . esc_html( get_the_title( $j ) ) . '</a></h3>' . evt_job_meta_chips( $j->ID );
		if ( $j->post_excerpt ) {
			$html .= '<p class="job-card__text">' . esc_html( $j->post_excerpt ) . '</p>';
		}
		$html .= '</div><span class="job-card__cta">' . esc_html__( 'View & apply', 'evolotech' ) . evt_icon( 'arrow' ) . '</span></article></div>';
	}
	return $html . '</div>' . evt_section_close();
}

/* ---------- [evt_partners] partner logos (also shown above the footer) ---------- */

function evt_partners_markup( $a = array() ) {
	$posts = get_posts( array( 'post_type' => 'evt_partner', 'posts_per_page' => 30, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'no_found_rows' => true ) );
	if ( ! $posts ) {
		return '';
	}
	$html = '<ul class="partners">';
	foreach ( $posts as $p ) {
		$url   = get_post_meta( $p->ID, '_evt_url', true );
		$badge = get_post_meta( $p->ID, '_evt_badge', true );
		$icon  = get_post_meta( $p->ID, '_evt_icon', true );
		$logo  = has_post_thumbnail( $p )
			? get_the_post_thumbnail( $p, 'medium', array( 'loading' => 'lazy', 'alt' => get_the_title( $p ), 'class' => 'partner__logo' ) )
			: '<span class="partner__mark" aria-hidden="true">' . evt_icon( $icon ? $icon : 'award' ) . '</span><span class="partner__name">' . esc_html( get_the_title( $p ) ) . '</span>';
		$inner = '<span class="partner__face">' . $logo . '</span>' . ( $badge ? '<span class="partner__badge">' . esc_html( $badge ) . '</span>' : '' );
		$html .= '<li class="partner">' . ( $url ? '<a class="partner__link" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( get_the_title( $p ) . ( $badge ? ' – ' . $badge : '' ) . ' ' . __( '(opens in a new tab)', 'evolotech' ) ) . '">' . $inner . '</a>' : '<span class="partner__link">' . $inner . '</span>' ) . '</li>';
	}
	return $html . '</ul>';
}

function evt_sc_partners( $atts ) {
	$a      = evt_section_atts( array(), $atts, 'evt_partners' );
	$markup = evt_partners_markup( $a );
	return $markup ? evt_section_open( $a, 'section--partners' ) . $markup . evt_section_close() : '';
}
