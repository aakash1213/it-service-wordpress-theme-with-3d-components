<?php
/**
 * Blog sidebar. Uses the "Blog sidebar" widget area when it has widgets.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
?>
<aside class="blog-sidebar" aria-label="<?php esc_attr_e( 'Blog sidebar', 'evolotech' ); ?>">
	<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'blog-sidebar' ); ?>
	<?php else : ?>
		<section class="widget widget_search"><h2 class="widget-title"><?php esc_html_e( 'Search', 'evolotech' ); ?></h2><?php get_search_form(); ?></section>
		<?php
		$recent = get_posts( array( 'posts_per_page' => 4, 'no_found_rows' => true, 'post__not_in' => is_singular() ? array( get_the_ID() ) : array() ) );
		if ( $recent ) :
			?>
			<section class="widget widget_recent"><h2 class="widget-title"><?php esc_html_e( 'Recent articles', 'evolotech' ); ?></h2><ul class="mini-posts">
				<?php foreach ( $recent as $r ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $r ) ); ?>"><?php echo has_post_thumbnail( $r ) ? get_the_post_thumbnail( $r, 'thumbnail', array( 'loading' => 'lazy', 'alt' => evt_plain_title( $r ) ) ) : ''; ?><span><?php echo esc_html( get_the_title( $r ) ); ?><time datetime="<?php echo esc_attr( get_the_date( 'c', $r ) ); ?>"><?php echo esc_html( get_the_date( '', $r ) ); ?></time></span></a></li>
				<?php endforeach; ?>
			</ul></section>
		<?php endif; ?>
		<?php
		$services = get_posts( array( 'post_type' => 'evt_service', 'posts_per_page' => 8, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
		if ( $services ) :
			?>
			<section class="widget widget_services"><h2 class="widget-title"><?php esc_html_e( 'Our services', 'evolotech' ); ?></h2><ul class="link-list">
				<?php foreach ( $services as $s ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $s ) ); ?>"><?php echo esc_html( get_the_title( $s ) ); ?><?php echo evt_icon( 'arrow' ); // phpcs:ignore ?></a></li>
				<?php endforeach; ?>
			</ul></section>
		<?php endif; ?>
	<?php endif; ?>
	<section class="widget widget_cta">
		<p class="kicker"><?php esc_html_e( 'Have a project in mind?', 'evolotech' ); ?></p>
		<h2 class="widget-title"><?php esc_html_e( 'Talk to our team', 'evolotech' ); ?></h2>
		<p><?php esc_html_e( 'Free consultation, honest advice and a clear estimate.', 'evolotech' ); ?></p>
		<?php
		$contact = get_page_by_path( 'contact-us' );
		if ( $contact ) {
			echo evt_btn( __( 'Get in touch', 'evolotech' ), get_permalink( $contact ), 'primary' ); // phpcs:ignore
		}
		?>
	</section>
</aside>
