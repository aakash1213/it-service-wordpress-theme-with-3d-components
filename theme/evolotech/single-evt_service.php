<?php
/**
 * Service detail page.
 *
 * Layout: banner → overview (editor content) with sticky enquiry card → features → benefits
 * → process → technologies → FAQs → related services → CTA. All parts come from the service's fields.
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
	$benefits = evt_list( get_post_meta( $id, '_evt_benefits', true ) );
	$process  = get_post_meta( $id, '_evt_process', true );
	$tech     = get_post_meta( $id, '_evt_technologies', true );
	$faqs     = evt_get_post_faqs( $id );
	$content  = apply_filters( 'the_content', get_the_content() );
	$contact  = get_page_by_path( 'contact-us' );

	if ( ! get_post_meta( $id, '_evt_hide_hero', true ) ) {
		evt_page_hero(
			array(
				'title'    => get_the_title(),
				'kicker'   => get_post_meta( $id, '_evt_kicker', true ) ? get_post_meta( $id, '_evt_kicker', true ) : get_post_meta( $id, '_evt_tagline', true ),
				'subtitle' => get_post_meta( $id, '_evt_subtitle', true ) ? get_post_meta( $id, '_evt_subtitle', true ) : get_the_excerpt(),
				'meta'     => '<span class="page-hero__icon">' . evt_icon( $icon ? $icon : 'code' ) . '</span>',
				'class'    => 'page-hero--service',
			)
		);
	}
	?>
	<div class="section section--service-overview">
		<div class="container service-layout">
			<div class="service-main">
				<div class="prose entry-content"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
			<aside class="service-aside">
				<div class="service-aside__sticky">
					<?php evt_toc( 3 ); ?>
					<div class="enquiry-card">
						<p class="kicker"><?php esc_html_e( 'Free consultation', 'evolotech' ); ?></p>
						<h2 class="enquiry-card__title">
							<?php
							/* translators: %s: service name */
							printf( esc_html__( 'Planning %s?', 'evolotech' ), esc_html( strtolower( get_the_title() ) ) );
							?>
						</h2>
						<p><?php esc_html_e( 'Tell us what you need. We reply within one working day with next steps and an estimate.', 'evolotech' ); ?></p>
						<?php
						if ( $contact ) {
							echo evt_btn( __( 'Request a quote', 'evolotech' ), evt_contact_service_url( get_the_title(), $contact ), 'primary' ); // phpcs:ignore
						}
						if ( evt_whatsapp_url() ) {
							echo evt_btn( __( 'WhatsApp us', 'evolotech' ), evt_whatsapp_url( sprintf( /* translators: %s: service */ __( 'Hi, I am interested in %s.', 'evolotech' ), get_the_title() ) ), 'outline', 'whatsapp' ); // phpcs:ignore
						}
						?>
					</div>
				</div>
			</aside>
		</div>
	</div>

	<?php if ( $features ) : ?>
		<section class="section section--light section--features" aria-labelledby="features-title">
			<div class="container">
				<div class="section-head section-head--center reveal">
					<p class="kicker"><?php esc_html_e( 'What you get', 'evolotech' ); ?></p>
					<h2 class="section-title" id="features-title">
						<?php
						/* translators: %s: service name */
						printf( esc_html__( 'What our %s covers', 'evolotech' ), esc_html( get_the_title() ) );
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

	<?php if ( $benefits ) : ?>
		<section class="section section--benefits" aria-labelledby="benefits-title">
			<div class="container split">
				<div class="split__text reveal">
					<div class="section-head">
						<p class="kicker"><?php esc_html_e( 'Why it matters', 'evolotech' ); ?></p>
						<h2 class="section-title" id="benefits-title"><?php esc_html_e( 'Business benefits', 'evolotech' ); ?></h2>
					</div>
					<ul class="check-list">
						<?php foreach ( $benefits as $b ) : ?>
							<li><?php echo evt_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $b ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="split__media reveal">
					<?php
					$scene_map = array( 'cart' => 'bag', 'bag' => 'bag', 'bot' => 'bubbles', 'chat' => 'bubbles', 'whatsapp' => 'bubbles', 'message' => 'bubbles', 'mic' => 'wave', 'phone-call' => 'wave', 'search' => 'globe', 'globe' => 'globe' );
					echo evt_scene_markup( isset( $scene_map[ $icon ] ) ? $scene_map[ $icon ] : 'cube' ); // phpcs:ignore
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	if ( $process ) {
		echo do_shortcode( '[evt_process kicker="' . esc_attr__( 'How we work', 'evolotech' ) . '" title="' . esc_attr__( 'Our delivery process', 'evolotech' ) . '" align="center" bg="light"]' . esc_html( $process ) . '[/evt_process]' ); // phpcs:ignore
	}
	if ( $tech ) {
		echo do_shortcode( '[evt_tech kicker="' . esc_attr__( 'Tech stack', 'evolotech' ) . '" title="' . esc_attr__( 'Technologies we use', 'evolotech' ) . '" align="center"]' . esc_html( $tech ) . '[/evt_tech]' ); // phpcs:ignore
	}
	if ( $faqs ) {
		echo '<section class="section section--faq section--light"><div class="container"><div class="faq-layout"><div class="faq-layout__head reveal"><div class="section-head"><p class="kicker">' . esc_html__( 'FAQs', 'evolotech' ) . '</p><h2 class="section-title">' . esc_html(
			/* translators: %s: service */
			sprintf( __( '%s: common questions', 'evolotech' ), get_the_title() )
		) . '</h2></div></div><div class="faq-layout__list reveal">' . evt_render_faqs( $faqs ) . '</div></div></div></section>'; // phpcs:ignore
	}
	echo do_shortcode( '[evt_services count="3" exclude="current" kicker="' . esc_attr__( 'Explore more', 'evolotech' ) . '" title="' . esc_attr__( 'Related services', 'evolotech' ) . '" align="center"]' ); // phpcs:ignore
	evt_cta_band(
		evt_opt( 'service_cta_title' ) ? evt_opt( 'service_cta_title' ) : __( 'Let’s build something great together', 'evolotech' ),
		evt_opt( 'service_cta_text' ),
		evt_opt( 'service_cta_shortcode' )
	);
endwhile;

get_footer();
