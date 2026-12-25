<?php
/**
 * Template tags used by the theme templates.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/** Site logo: custom logo if set, otherwise a text wordmark. */
function evt_logo( $context = 'header' ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$name = evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' );
	printf(
		'<a class="brand" href="%1$s" rel="home"><img class="brand__logo" src="%2$s" alt="%3$s" width="720" height="243" %4$s></a>',
		esc_url( home_url( '/' ) ),
		esc_url( EVT_URI . '/assets/brand/logo.webp' ),
		esc_attr( $name ),
		'header' === $context ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

/** Estimated reading time in minutes. */
function evt_reading_time( $post = null ) {
	$post  = get_post( $post );
	$words = str_word_count( wp_strip_all_tags( $post ? $post->post_content : '' ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Add id attributes to h2/h3 headings in posts and collect them for the table of contents.
 */
add_filter( 'the_content', 'evt_heading_anchors', 20 );
function evt_heading_anchors( $content ) {
	if ( ! is_singular( array( 'post', 'evt_service', 'evt_case_study' ) ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$GLOBALS['evt_toc'] = array();
	$used               = array();
	return preg_replace_callback(
		'#<h([23])([^>]*)>(.*?)</h\1>#is',
		static function ( $m ) use ( &$used ) {
			$text = wp_strip_all_tags( $m[3] );
			if ( preg_match( '/\sid=["\']([^"\']+)["\']/', $m[2], $idm ) ) {
				$id = $idm[1];
				$attrs = $m[2];
			} else {
				$id = sanitize_title( $text );
				$id = $id ? $id : 'section';
				$base = $id;
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n++;
				}
				$attrs = $m[2] . ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ]          = true;
			$GLOBALS['evt_toc'][] = array( 'level' => (int) $m[1], 'id' => $id, 'text' => $text );
			return '<h' . $m[1] . $attrs . '>' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
}

/** Print the table of contents collected by evt_heading_anchors(). */
function evt_toc( $min = 3 ) {
	$toc = isset( $GLOBALS['evt_toc'] ) ? $GLOBALS['evt_toc'] : array();
	if ( count( $toc ) < $min ) {
		return;
	}
	echo '<nav class="toc" aria-labelledby="toc-title"><p class="toc__title" id="toc-title">' . evt_icon( 'list' ) . esc_html__( 'On this page', 'evolotech' ) . '</p><ol class="toc__list">';
	foreach ( $toc as $h ) {
		printf( '<li class="toc__item toc__item--h%1$d"><a href="#%2$s">%3$s</a></li>', (int) $h['level'], esc_attr( $h['id'] ), esc_html( $h['text'] ) );
	}
	echo '</ol></nav>';
}

/** Page header banner for pages, services and archives. */
function evt_page_hero( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'title'    => '',
			'kicker'   => '',
			'subtitle' => '',
			'meta'     => '',
			'class'    => '',
		)
	);
	?>
	<header class="page-hero <?php echo esc_attr( $args['class'] ); ?>">
		<div class="page-hero__bg" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span><span class="grid-lines"></span></div>
		<div class="container page-hero__inner">
			<?php evt_breadcrumbs(); ?>
			<?php if ( $args['kicker'] ) : ?>
				<p class="kicker"><?php echo esc_html( $args['kicker'] ); ?></p>
			<?php endif; ?>
			<h1 class="page-hero__title"><?php echo wp_kses_post( $args['title'] ); ?></h1>
			<?php if ( $args['subtitle'] ) : ?>
				<p class="page-hero__subtitle"><?php echo wp_kses_post( $args['subtitle'] ); ?></p>
			<?php endif; ?>
			<?php if ( $args['meta'] ) : ?>
				<div class="page-hero__meta"><?php echo wp_kses( $args['meta'], evt_kses_svg() ); ?></div>
			<?php endif; ?>
		</div>
	</header>
	<?php
}

/** Blog post card. */
function evt_post_card( $post = null, $class = '' ) {
	$post = get_post( $post );
	$cats = get_the_category( $post->ID );
	?>
	<article class="post-card tilt <?php echo esc_attr( $class ); ?>">
		<a class="post-card__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail( $post ) ) {
				echo get_the_post_thumbnail( $post, 'evt-card', array( 'loading' => 'lazy', 'alt' => evt_plain_title( $post ) ) );
			} else {
				echo '<span class="post-card__placeholder">' . evt_icon( 'pen' ) . '</span>';
			}
			?>
		</a>
		<div class="post-card__body">
			<?php if ( $cats ) : ?>
				<a class="chip" href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
			<?php endif; ?>
			<h3 class="post-card__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
			<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 22 ) ); ?></p>
			<p class="post-card__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( '', $post ) ); ?></time>
				<span aria-hidden="true">·</span>
				<?php
				/* translators: %d: minutes */
				printf( esc_html__( '%d min read', 'evolotech' ), (int) evt_reading_time( $post ) );
				?>
			</p>
		</div>
	</article>
	<?php
}

/** Service card. */
function evt_service_card( $post = null, $style = '' ) {
	$post    = get_post( $post );
	$icon    = get_post_meta( $post->ID, '_evt_icon', true );
	$tagline = get_post_meta( $post->ID, '_evt_tagline', true );
	$excerpt = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 22 );
	?>
	<article class="service-card tilt <?php echo esc_attr( $style ); ?>">
		<span class="service-card__glow" aria-hidden="true"></span>
		<span class="service-card__icon"><?php echo evt_icon( $icon ? $icon : 'code' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span>
		<h3 class="service-card__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="stretched-link"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
		<?php if ( $tagline ) : ?>
			<p class="service-card__tagline"><?php echo esc_html( $tagline ); ?></p>
		<?php endif; ?>
		<p class="service-card__text"><?php echo esc_html( $excerpt ); ?></p>
		<span class="service-card__more"><?php esc_html_e( 'Explore service', 'evolotech' ); ?> <?php echo evt_icon( 'arrow' ); // phpcs:ignore ?></span>
	</article>
	<?php
}

/**
 * Print an FAQ accordion.
 *
 * @param array  $faqs  Rows of q/a.
 * @param string $title Heading.
 * @param string $intro Intro text.
 */
function evt_render_faqs( $faqs, $title = '', $intro = '', $heading_tag = 'h2' ) {
	if ( ! $faqs ) {
		return '';
	}
	$heading_tag = in_array( $heading_tag, array( 'h2', 'h3' ), true ) ? $heading_tag : 'h2';
	ob_start();
	?>
	<div class="faq">
		<?php if ( $title ) : ?>
			<<?php echo esc_html( $heading_tag ); ?> class="faq__title"><?php echo esc_html( $title ); ?></<?php echo esc_html( $heading_tag ); ?>>
		<?php endif; ?>
		<?php if ( $intro ) : ?>
			<p class="faq__intro"><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
		<div class="faq__list">
			<?php foreach ( $faqs as $i => $f ) : ?>
				<details class="faq__item" <?php echo 0 === $i ? 'open' : ''; ?>>
					<summary class="faq__q"><span><?php echo esc_html( $f['q'] ); ?></span><span class="faq__icon" aria-hidden="true"></span></summary>
					<div class="faq__a"><?php echo wp_kses_post( wpautop( $f['a'] ) ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	$GLOBALS['evt_rendered_faqs'] = array_merge( isset( $GLOBALS['evt_rendered_faqs'] ) ? $GLOBALS['evt_rendered_faqs'] : array(), $faqs );
	return ob_get_clean();
}

/** Social share links for posts. */
function evt_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( get_the_title() );
	$links = array(
		'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
		'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
		'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
	);
	echo '<div class="share"><span class="share__label">' . evt_icon( 'share' ) . esc_html__( 'Share', 'evolotech' ) . '</span>';
	foreach ( $links as $icon => $l ) {
		/* translators: %s: network name */
		printf( '<a class="share__link" href="%1$s" target="_blank" rel="noopener nofollow" aria-label="%2$s">%3$s</a>', esc_url( $l[1] ), esc_attr( sprintf( __( 'Share on %s', 'evolotech' ), $l[0] ) ), evt_icon( $icon ) ); // phpcs:ignore
	}
	printf( '<button class="share__link share__copy" type="button" data-copy="%1$s" aria-label="%2$s">%3$s</button>', esc_url( get_permalink() ), esc_attr__( 'Copy link', 'evolotech' ), evt_icon( 'link' ) ); // phpcs:ignore
	echo '</div>';
}

/** Related posts by category. */
function evt_related_posts( $count = 3 ) {
	$cats = wp_get_post_categories( get_the_ID() );
	$q    = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => $count,
			'post__not_in'        => array( get_the_ID() ),
			'category__in'        => $cats,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( ! $q->have_posts() ) {
		return;
	}
	echo '<section class="related section" aria-labelledby="related-title"><div class="container"><div class="section-head"><p class="kicker">' . esc_html__( 'Keep reading', 'evolotech' ) . '</p><h2 id="related-title" class="section-title">' . esc_html__( 'Related articles', 'evolotech' ) . '</h2></div><div class="grid grid--3">';
	while ( $q->have_posts() ) {
		$q->the_post();
		evt_post_card();
	}
	wp_reset_postdata();
	echo '</div></div></section>';
}

/** Numbered pagination. */
function evt_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'mid_size'  => 1,
			'prev_text' => '<span class="screen-reader-text">' . __( 'Previous page', 'evolotech' ) . '</span>&larr;',
			'next_text' => '<span class="screen-reader-text">' . __( 'Next page', 'evolotech' ) . '</span>&rarr;',
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Posts pagination', 'evolotech' ) . '"><ul>';
	foreach ( $links as $l ) {
		echo '<li>' . wp_kses_post( $l ) . '</li>';
	}
	echo '</ul></nav>';
}

/** Parse "Title | Description" lines. */
function evt_pipe_lines( $text ) {
	$out = array();
	foreach ( evt_list( $text ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( 'title' => $parts[0], 'text' => isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $out;
}

/** Shared CTA band used at the end of services and posts. */
function evt_cta_band( $title, $text, $shortcode = '' ) {
	if ( $shortcode ) {
		echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput -- shortcode output.
		return;
	}
	echo do_shortcode( '[evt_cta title="' . esc_attr( $title ) . '" text="' . esc_attr( $text ) . '"]' ); // phpcs:ignore
}
