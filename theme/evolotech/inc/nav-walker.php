<?php
/**
 * Accessible dropdown menu walker and menu fallbacks.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

class EVT_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="sub-menu' . ( 0 === $depth ? ' sub-menu--panel' : '' ) . '">';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes      = (array) apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth );
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$active       = array_intersect( $classes, array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_parent' ) );
		$li_class     = implode( ' ', array_map( 'sanitize_html_class', array_filter( $classes ) ) );

		$output .= '<li class="' . esc_attr( $li_class ) . '">';

		$atts = array(
			'href'   => ! empty( $item->url ) ? $item->url : '',
			'target' => ! empty( $item->target ) ? $item->target : '',
			'rel'    => ! empty( $item->xfn ) ? $item->xfn : ( '_blank' === $item->target ? 'noopener' : '' ),
			'title'  => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'class'  => 'menu-link',
		);
		if ( in_array( 'current-menu-item', $classes, true ) ) {
			$atts['aria-current'] = 'page';
		}
		$attr = '';
		foreach ( $atts as $k => $v ) {
			if ( '' !== $v ) {
				$attr .= ' ' . $k . '="' . ( 'href' === $k ? esc_url( $v ) : esc_attr( $v ) ) . '"';
			}
		}

		$title = apply_filters( 'nav_menu_item_title', $item->title, $item, $args, $depth );
		$desc  = ( $depth > 0 && ! empty( $item->description ) ) ? '<span class="menu-desc">' . esc_html( $item->description ) . '</span>' : '';

		$output .= '<a' . $attr . '><span class="menu-label">' . esc_html( $title ) . '</span>' . $desc . '</a>';

		if ( $has_children ) {
			$output .= '<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="' . esc_attr(
				/* translators: %s: menu item title */
				sprintf( __( 'Show submenu for %s', 'evolotech' ), wp_strip_all_tags( $title ) )
			) . '">' . evt_icon( 'chevron' ) . '</button>';
		}
		unset( $active );
	}
}

/** Fallback when no primary menu is assigned: list top-level pages. */
function evt_primary_menu_fallback() {
	echo '<ul class="menu">';
	wp_list_pages( array( 'title_li' => '', 'depth' => 1, 'sort_column' => 'menu_order' ) );
	echo '</ul>';
}

/** Fallback for footer service menus: list services. */
function evt_footer_services_fallback() {
	$services = get_posts( array( 'post_type' => 'evt_service', 'posts_per_page' => 8, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( ! $services ) {
		return;
	}
	echo '<ul class="menu">';
	foreach ( $services as $s ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $s ) ), esc_html( get_the_title( $s ) ) );
	}
	echo '</ul>';
}

/**
 * WordPress marks the blog page as "current_page_parent" on every non-page singular view,
 * including services and case studies. Only keep it on blog views.
 */
add_filter( 'nav_menu_css_class', static function ( $classes, $item ) {
	$blog_id = (int) get_option( 'page_for_posts' );
	if ( $blog_id && (int) $item->object_id === $blog_id && 'page' === $item->object ) {
		$is_blog = is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() || is_search();
		if ( ! $is_blog ) {
			$classes = array_values( array_diff( $classes, array( 'current_page_parent', 'current-menu-ancestor' ) ) );
		}
	}
	return $classes;
}, 10, 2 );
