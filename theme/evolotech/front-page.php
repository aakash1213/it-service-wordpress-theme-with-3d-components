<?php
/**
 * Front page: renders the content of the page set as the static home page.
 * Every section on it is a shortcode block managed in Pages → Home.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

if ( 'posts' === get_option( 'show_on_front' ) ) {
	get_template_part( 'home' );
	return;
}

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="landing-content">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;
get_footer();
