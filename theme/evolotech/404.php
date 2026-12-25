<?php
/**
 * 404 page.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="hero hero--404">
	<div class="hero__bg" aria-hidden="true"><span class="hero__blob hero__blob--1"></span><span class="hero__blob hero__blob--2"></span><span class="hero__grid"></span></div>
	<div class="container hero__inner">
		<div class="hero__content">
			<p class="hero__kicker"><?php esc_html_e( 'Error 404', 'evolotech' ); ?></p>
			<h1 class="hero__title"><?php esc_html_e( 'This page drifted out of orbit', 'evolotech' ); ?></h1>
			<p class="hero__text"><?php esc_html_e( 'The link may be old or mistyped. Search the site or head back home.', 'evolotech' ); ?></p>
			<?php get_search_form(); ?>
			<div class="hero__actions">
				<?php echo evt_btn( __( 'Back to home', 'evolotech' ), home_url( '/' ), 'primary' ); // phpcs:ignore ?>
			</div>
		</div>
		<div class="hero__visual"><?php echo evt_scene_markup( 'circuit', 'hero__scene' ); // phpcs:ignore ?></div>
	</div>
</section>
<?php
echo do_shortcode( '[evt_services count="6" title="' . esc_attr__( 'Popular services', 'evolotech' ) . '" kicker="' . esc_attr__( 'Explore', 'evolotech' ) . '" align="center"]' ); // phpcs:ignore
get_footer();
