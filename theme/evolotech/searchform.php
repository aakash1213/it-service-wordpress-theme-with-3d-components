<?php
/**
 * Search form.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
$uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Search for:', 'evolotech' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" class="search-form__input" placeholder="<?php esc_attr_e( 'Search articles…', 'evolotech' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="search-form__btn" aria-label="<?php esc_attr_e( 'Search', 'evolotech' ); ?>"><?php echo evt_icon( 'search' ); // phpcs:ignore ?></button>
</form>
