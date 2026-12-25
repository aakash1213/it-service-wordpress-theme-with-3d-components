<?php
/**
 * Default page template: page header banner + content.
 * Content can mix normal blocks and section shortcodes.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	if ( ! get_post_meta( get_the_ID(), '_evt_hide_hero', true ) ) {
		evt_page_hero(
			array(
				'title'    => get_the_title(),
				'kicker'   => get_post_meta( get_the_ID(), '_evt_kicker', true ),
				'subtitle' => get_post_meta( get_the_ID(), '_evt_subtitle', true ),
			)
		);
	}
	$content = apply_filters( 'the_content', get_the_content() );
	$has_sections = false !== strpos( $content, 'class="section' );
	?>
	<div class="page-content<?php echo $has_sections ? ' landing-content' : ''; ?>">
		<?php if ( $has_sections ) : ?>
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?>
		<?php else : ?>
			<div class="section"><div class="container"><div class="prose prose--narrow entry-content"><?php echo $content; // phpcs:ignore ?></div></div></div>
		<?php endif; ?>
		<?php
		$faqs = evt_get_post_faqs( get_the_ID() );
		if ( $faqs && false === strpos( get_the_content(), 'source="page"' ) ) {
			echo '<section class="section section--faq"><div class="container"><div class="prose prose--narrow">' . evt_render_faqs( $faqs, __( 'Frequently asked questions', 'evolotech' ) ) . '</div></div></section>'; // phpcs:ignore
		}
		?>
	</div>
	<?php
endwhile;
get_footer();
