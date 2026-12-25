<?php
/**
 * Software product detail page (ERP Super, Bill POS Pro, Custom CRM…).
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$icon     = get_post_meta( $id, '_evt_icon', true );
	$features = evt_pipe_lines( get_post_meta( $id, '_evt_features', true ) );
	$modules  = evt_list( get_post_meta( $id, '_evt_modules', true ) );
	$best     = evt_list( get_post_meta( $id, '_evt_best_for', true ), ',' );
	$deploy   = get_post_meta( $id, '_evt_deployment', true );
	$price    = get_post_meta( $id, '_evt_price', true );
	$faqs     = evt_get_post_faqs( $id );
	$content  = apply_filters( 'the_content', get_the_content() );
	$contact  = get_page_by_path( 'contact-us' );
	$demo     = get_post_meta( $id, '_evt_demo_url', true );
	$demo     = $demo ? $demo : ( $contact ? evt_contact_service_url( get_the_title(), $contact ) : home_url( '/' ) );

	$meta = '<span class="page-hero__icon">' . evt_icon( $icon ? $icon : 'box' ) . '</span>';
	evt_page_hero(
		array(
			'title'    => get_the_title(),
			'kicker'   => get_post_meta( $id, '_evt_tagline', true ),
			'subtitle' => get_post_meta( $id, '_evt_subtitle', true ) ? get_post_meta( $id, '_evt_subtitle', true ) : get_the_excerpt(),
			'meta'     => $meta,
			'class'    => 'page-hero--service page-hero--product',
		)
	);
	?>
	<div class="section section--service-overview">
		<div class="container service-layout">
			<div class="service-main">
				<?php if ( $best || $deploy ) : ?>
					<dl class="product-facts">
						<?php if ( $best ) : ?>
							<div><dt><?php esc_html_e( 'Best for', 'evolotech' ); ?></dt><dd><?php echo esc_html( implode( ', ', $best ) ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $deploy ) : ?>
							<div><dt><?php esc_html_e( 'Deployment', 'evolotech' ); ?></dt><dd><?php echo esc_html( $deploy ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $price ) : ?>
							<div><dt><?php esc_html_e( 'Pricing', 'evolotech' ); ?></dt><dd><?php echo esc_html( $price ); ?></dd></div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>
				<div class="prose entry-content"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
			<aside class="service-aside">
				<div class="service-aside__sticky">
					<div class="enquiry-card">
						<p class="kicker"><?php esc_html_e( 'Free live demo', 'evolotech' ); ?></p>
						<h2 class="enquiry-card__title">
							<?php
							/* translators: %s: product name */
							printf( esc_html__( 'See %s in action', 'evolotech' ), esc_html( get_the_title() ) );
							?>
						</h2>
						<p><?php esc_html_e( 'Book a 30-minute walkthrough with your own data and get a quote for setup, training and customisation.', 'evolotech' ); ?></p>
						<?php echo evt_btn( __( 'Request a demo', 'evolotech' ), $demo, 'primary' ); // phpcs:ignore ?>
						<?php
						if ( evt_whatsapp_url() ) {
							echo evt_btn( __( 'WhatsApp us', 'evolotech' ), evt_whatsapp_url( sprintf( /* translators: %s: product */ __( 'Hi, I would like a demo of %s.', 'evolotech' ), get_the_title() ) ), 'outline', 'whatsapp' ); // phpcs:ignore
						}
						?>
					</div>
					<?php evt_toc( 3 ); ?>
				</div>
			</aside>
		</div>
	</div>

	<?php if ( $features ) : ?>
		<section class="section section--alt section--features" aria-labelledby="pf-title">
			<div class="container">
				<div class="section-head section-head--center reveal">
					<p class="kicker"><?php esc_html_e( 'Features', 'evolotech' ); ?></p>
					<h2 class="section-title" id="pf-title">
						<?php
						/* translators: %s: product */
						printf( esc_html__( 'Everything inside %s', 'evolotech' ), esc_html( get_the_title() ) );
						?>
					</h2>
				</div>
				<div class="grid grid--3 stagger features">
					<?php foreach ( $features as $i => $f ) : ?>
						<div class="feature tilt">
							<span class="feature__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<h3 class="feature__title"><?php echo esc_html( $f['title'] ); ?></h3>
							<?php if ( $f['text'] ) : ?>
								<p class="feature__text"><?php echo esc_html( $f['text'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $modules ) : ?>
		<section class="section section--benefits" aria-labelledby="pm-title">
			<div class="container split">
				<div class="split__text reveal">
					<div class="section-head">
						<p class="kicker"><?php esc_html_e( 'Modules', 'evolotech' ); ?></p>
						<h2 class="section-title" id="pm-title"><?php esc_html_e( 'Modules included', 'evolotech' ); ?></h2>
					</div>
					<ul class="check-list check-list--2col">
						<?php foreach ( $modules as $m ) : ?>
							<li><?php echo evt_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $m ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<p class="split__actions"><?php echo evt_btn( __( 'Get pricing', 'evolotech' ), $demo, 'primary' ); // phpcs:ignore ?></p>
				</div>
				<div class="split__media reveal"><?php echo evt_scene_markup( 'cube' ); // phpcs:ignore ?></div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	if ( $faqs ) {
		echo '<section class="section section--faq section--alt"><div class="container"><div class="faq-layout"><div class="faq-layout__head reveal"><div class="section-head"><p class="kicker">' . esc_html__( 'FAQs', 'evolotech' ) . '</p><h2 class="section-title">' . esc_html(
			/* translators: %s: product */
			sprintf( __( '%s: questions buyers ask', 'evolotech' ), get_the_title() )
		) . '</h2></div></div><div class="faq-layout__list reveal">' . evt_render_faqs( $faqs ) . '</div></div></div></section>'; // phpcs:ignore
	}
	echo do_shortcode( '[evt_products count="3" exclude="current" kicker="' . esc_attr__( 'More ready-to-use software', 'evolotech' ) . '" title="' . esc_attr__( 'Other products', 'evolotech' ) . '" align="center"]' ); // phpcs:ignore
	echo do_shortcode( '[evt_cta title="' . esc_attr__( 'Need it customised for your business?', 'evolotech' ) . '" text="' . esc_attr__( 'We tailor every product to your workflow, data and branding, and train your team.', 'evolotech' ) . '"]' ); // phpcs:ignore
endwhile;

get_footer();
