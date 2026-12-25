<?php
/**
 * Case study detail.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id      = get_the_ID();
	$results = evt_pipe_lines( get_post_meta( $id, '_evt_results', true ) );
	$tech    = get_post_meta( $id, '_evt_technologies', true );
	$meta    = '';
	foreach ( array( '_evt_client_name' => __( 'Client', 'evolotech' ), '_evt_industry' => __( 'Industry', 'evolotech' ) ) as $k => $label ) {
		$v = get_post_meta( $id, $k, true );
		if ( $v ) {
			$meta .= '<span class="chip">' . esc_html( $label . ': ' . $v ) . '</span> ';
		}
	}
	evt_page_hero(
		array(
			'title'    => get_the_title(),
			'kicker'   => get_post_meta( $id, '_evt_kicker', true ) ? get_post_meta( $id, '_evt_kicker', true ) : __( 'Case study', 'evolotech' ),
			'subtitle' => get_post_meta( $id, '_evt_subtitle', true ) ? get_post_meta( $id, '_evt_subtitle', true ) : get_the_excerpt(),
			'meta'     => $meta,
		)
	);
	if ( $results ) {
		$lines = '';
		foreach ( $results as $r ) {
			$lines .= $r['title'] . ' | ' . $r['text'] . "\n";
		}
		echo do_shortcode( '[evt_stats]' . esc_html( $lines ) . '[/evt_stats]' ); // phpcs:ignore
	}
	?>
	<div class="section"><div class="container"><div class="prose prose--narrow entry-content"><?php the_content(); ?></div></div></div>
	<?php
	if ( $tech ) {
		echo do_shortcode( '[evt_tech title="' . esc_attr__( 'Technologies used', 'evolotech' ) . '" align="center"]' . esc_html( $tech ) . '[/evt_tech]' ); // phpcs:ignore
	}
	$faqs = evt_get_post_faqs( $id );
	if ( $faqs ) {
		echo '<section class="section section--faq"><div class="container"><div class="prose prose--narrow">' . evt_render_faqs( $faqs, __( 'Frequently asked questions', 'evolotech' ) ) . '</div></div></section>'; // phpcs:ignore
	}
	echo do_shortcode( '[evt_cta title="' . esc_attr__( 'Want results like these?', 'evolotech' ) . '"]' ); // phpcs:ignore
endwhile;
get_footer();
