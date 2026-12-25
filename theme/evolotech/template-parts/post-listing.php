<?php
/**
 * Blog listing body shared by home.php, archive.php and search.php.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
$featured = is_home() && ! is_paged();
$cats     = get_categories( array( 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 12 ) );
$blog_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
?>
<div class="section section--listing">
	<div class="container">
		<?php if ( $cats && ! is_search() ) : ?>
			<nav class="cat-filter" aria-label="<?php esc_attr_e( 'Blog categories', 'evolotech' ); ?>">
				<a class="chip<?php echo is_home() ? ' is-active' : ''; ?>" href="<?php echo esc_url( $blog_url ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All', 'evolotech' ); ?></a>
				<?php foreach ( $cats as $c ) : ?>
					<?php $on = is_category( $c->term_id ); ?>
					<a class="chip<?php echo $on ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $c ) ); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?> <span class="chip__count"><?php echo (int) $c->count; ?></span></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div class="listing-layout">
			<div class="listing-main">
				<?php if ( have_posts() ) : ?>
					<?php
					if ( $featured ) :
						the_post();
						?>
						<article class="post-featured tilt">
							<a class="post-featured__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'evt-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => evt_plain_title( get_post() ) ) );
								}
								?>
							</a>
							<div class="post-featured__body">
								<span class="chip chip--accent"><?php esc_html_e( 'Latest', 'evolotech' ); ?></span>
								<?php $c = get_the_category(); ?>
								<?php if ( $c ) : ?>
									<a class="chip" href="<?php echo esc_url( get_category_link( $c[0] ) ); ?>"><?php echo esc_html( $c[0]->name ); ?></a>
								<?php endif; ?>
								<h2 class="post-featured__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="post-featured__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
								<p class="post-card__meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<span aria-hidden="true">·</span>
									<?php printf( esc_html__( '%d min read', 'evolotech' ), (int) evt_reading_time() ); // phpcs:ignore ?>
								</p>
								<a class="btn btn--primary btn--sm" href="<?php the_permalink(); ?>"><span><?php esc_html_e( 'Read article', 'evolotech' ); ?></span><?php echo evt_icon( 'arrow' ); // phpcs:ignore ?></a>
							</div>
						</article>
					<?php endif; ?>

					<h2 class="screen-reader-text"><?php echo $featured ? esc_html__( 'More articles', 'evolotech' ) : esc_html__( 'Articles', 'evolotech' ); ?></h2>
					<div class="grid grid--2 stagger post-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							evt_post_card();
						endwhile;
						?>
					</div>
					<?php evt_pagination(); ?>
				<?php else : ?>
					<div class="empty-state">
						<?php echo evt_icon( 'search' ); // phpcs:ignore ?>
						<h2><?php esc_html_e( 'Nothing found', 'evolotech' ); ?></h2>
						<p><?php esc_html_e( 'Try a different search, or browse the categories.', 'evolotech' ); ?></p>
						<?php get_search_form(); ?>
					</div>
				<?php endif; ?>
			</div>
			<?php get_template_part( 'template-parts/blog-sidebar' ); ?>
		</div>
	</div>
</div>
