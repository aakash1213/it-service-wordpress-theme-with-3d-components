<?php
/**
 * Blog post detail.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$content   = apply_filters( 'the_content', get_the_content() );
	$faqs      = evt_get_post_faqs( get_the_ID() );
	$cats      = get_the_category();
	$author_id = (int) get_the_author_meta( 'ID' );
	$updated   = get_the_modified_date( 'U' ) > get_the_date( 'U' ) + DAY_IN_SECONDS;
	?>
	<article <?php post_class( 'single-post' ); ?>>
		<header class="page-hero page-hero--post">
			<div class="page-hero__bg" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span><span class="grid-lines"></span></div>
			<div class="container page-hero__inner">
				<?php evt_breadcrumbs(); ?>
				<?php if ( $cats ) : ?>
					<p class="post-cats">
						<?php foreach ( $cats as $c ) : ?>
							<a class="chip" href="<?php echo esc_url( get_category_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a>
						<?php endforeach; ?>
					</p>
				<?php endif; ?>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="page-hero__subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="post-meta">
					<span class="post-meta__author">
						<?php echo get_avatar( $author_id, 40, '', '', array( 'loading' => 'lazy' ) ); ?>
						<span><?php esc_html_e( 'By', 'evolotech' ); ?> <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" rel="author"><?php the_author(); ?></a></span>
					</span>
					<span><?php echo evt_icon( 'calendar' ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
					<?php if ( $updated ) : ?>
						<span><?php echo evt_icon( 'refresh' ); // phpcs:ignore ?><?php esc_html_e( 'Updated', 'evolotech' ); ?> <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time></span>
					<?php endif; ?>
					<span><?php echo evt_icon( 'clock' ); // phpcs:ignore ?><?php printf( esc_html__( '%d min read', 'evolotech' ), (int) evt_reading_time() ); // phpcs:ignore ?></span>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="container post-cover">
				<?php the_post_thumbnail( 'evt-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'class' => 'post-cover__img' ) ); ?>
				<?php if ( get_the_post_thumbnail_caption() ) : ?>
					<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="section section--article">
			<div class="container article-layout">
				<aside class="article-aside" aria-label="<?php esc_attr_e( 'Article tools', 'evolotech' ); ?>">
					<div class="article-aside__sticky">
						<?php evt_toc(); ?>
						<?php evt_share_links(); ?>
					</div>
				</aside>

				<div class="article-main">
					<div class="prose entry-content">
						<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Article pages', 'evolotech' ) . '">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<?php if ( $faqs ) : ?>
						<section class="article-faq" aria-labelledby="article-faq-title">
							<?php echo str_replace( 'class="faq__title"', 'class="faq__title" id="article-faq-title"', evt_render_faqs( $faqs, __( 'Frequently asked questions', 'evolotech' ) ) ); // phpcs:ignore ?>
						</section>
					<?php endif; ?>

					<?php $tags = get_the_tags(); ?>
					<?php if ( $tags ) : ?>
						<p class="post-tags"><?php echo evt_icon( 'tag' ); // phpcs:ignore ?>
							<?php foreach ( $tags as $t ) : ?>
								<a class="chip" href="<?php echo esc_url( get_tag_link( $t ) ); ?>" rel="tag">#<?php echo esc_html( $t->name ); ?></a>
							<?php endforeach; ?>
						</p>
					<?php endif; ?>

					<div class="article-share-mobile"><?php evt_share_links(); ?></div>

					<section class="author-box" aria-label="<?php esc_attr_e( 'About the author', 'evolotech' ); ?>">
						<?php echo get_avatar( $author_id, 88, '', '', array( 'loading' => 'lazy' ) ); ?>
						<div>
							<p class="kicker"><?php esc_html_e( 'Written by', 'evolotech' ); ?></p>
							<h2 class="author-box__name"><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php the_author(); ?></a></h2>
							<?php if ( get_the_author_meta( 'description' ) ) : ?>
								<p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
							<?php endif; ?>
						</div>
					</section>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="nav-label">' . esc_html__( 'Previous article', 'evolotech' ) . '</span><span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-label">' . esc_html__( 'Next article', 'evolotech' ) . '</span><span class="nav-title">%title</span>',
						)
					);
					?>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
			</div>
		</div>
	</article>
	<?php
	evt_related_posts();
	if ( evt_opt( 'blog_cta_shortcode' ) ) {
		echo do_shortcode( evt_opt( 'blog_cta_shortcode' ) ); // phpcs:ignore
	}
endwhile;

get_footer();
