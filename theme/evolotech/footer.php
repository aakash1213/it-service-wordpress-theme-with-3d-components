<?php
/**
 * Site footer.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
$company   = evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' );
$copyright = evt_opt( 'footer_copyright' ) ? evt_opt( 'footer_copyright' ) : '© {year} {company}. All rights reserved.';
$copyright = str_replace( array( '{year}', '{company}' ), array( wp_date( 'Y' ), $company ), $copyright );
?>
</main>

<?php
$evt_partners = evt_opt( 'partners_enabled' ) ? evt_partners_markup() : '';
if ( $evt_partners ) :
	?>
	<section class="partners-band" aria-labelledby="partners-band-title">
		<div class="container partners-band__inner">
			<div class="partners-band__head">
				<?php if ( evt_opt( 'partners_kicker' ) ) : ?>
					<p class="kicker"><?php echo esc_html( evt_opt( 'partners_kicker' ) ); ?></p>
				<?php endif; ?>
				<h2 class="partners-band__title" id="partners-band-title"><?php echo esc_html( evt_opt( 'partners_title' ) ? evt_opt( 'partners_title' ) : __( 'Our partners', 'evolotech' ) ); ?></h2>
			</div>
			<?php echo $evt_partners; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in evt_partners_markup(). ?>
		</div>
	</section>
<?php endif; ?>

<footer class="site-footer">
	<div class="site-footer__glow" aria-hidden="true"></div>
	<div class="container">
		<div class="footer-grid">
			<div class="footer-col footer-col--about">
				<?php evt_logo( 'footer' ); ?>
				<?php if ( evt_opt( 'footer_about' ) ) : ?>
					<p class="footer-about"><?php echo esc_html( evt_opt( 'footer_about' ) ); ?></p>
				<?php endif; ?>
				<?php echo do_shortcode( '[evt_social]' ); // phpcs:ignore ?>
			</div>

			<?php
			$menus = array(
				'footer_services' => __( 'Services', 'evolotech' ),
				'footer_company'  => __( 'Company', 'evolotech' ),
			);
			foreach ( $menus as $loc => $label ) :
				$locations = get_nav_menu_locations();
				$menu_name = $label;
				if ( ! empty( $locations[ $loc ] ) ) {
					$menu_obj  = wp_get_nav_menu_object( $locations[ $loc ] );
					$menu_name = $menu_obj ? $menu_obj->name : $label;
				}
				?>
				<nav class="footer-col" aria-label="<?php echo esc_attr( $menu_name ); ?>">
					<h2 class="footer-title"><?php echo esc_html( $menu_name ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $loc,
							'container'      => false,
							'menu_class'     => 'menu',
							'depth'          => 1,
							'fallback_cb'    => 'footer_services' === $loc ? 'evt_footer_services_fallback' : '__return_empty_string',
						)
					);
					?>
				</nav>
			<?php endforeach; ?>

			<div class="footer-col footer-col--contact">
				<h2 class="footer-title"><?php esc_html_e( 'Get in touch', 'evolotech' ); ?></h2>
				<address class="footer-contact">
					<?php if ( evt_address_line() ) : ?>
						<p><?php echo evt_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( evt_address_line() ); ?></span></p>
					<?php endif; ?>
					<?php if ( evt_opt( 'phone' ) ) : ?>
						<p><?php echo evt_icon( 'phone' ); // phpcs:ignore ?><a href="<?php echo esc_url( evt_tel_href( evt_opt( 'phone' ) ) ); ?>"><?php echo esc_html( evt_opt( 'phone' ) ); ?></a></p>
					<?php endif; ?>
					<?php if ( evt_opt( 'email' ) ) : ?>
						<p><?php echo evt_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( evt_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( evt_opt( 'email' ) ) ); ?></a></p>
					<?php endif; ?>
					<?php if ( evt_opt( 'hours' ) ) : ?>
						<p><?php echo evt_icon( 'clock' ); // phpcs:ignore ?><span><?php echo esc_html( evt_opt( 'hours' ) ); ?></span></p>
					<?php endif; ?>
				</address>
			</div>

			<?php if ( is_active_sidebar( 'footer-extra' ) ) : ?>
				<div class="footer-col"><?php dynamic_sidebar( 'footer-extra' ); ?></div>
			<?php endif; ?>
		</div>

		<div class="footer-bottom">
			<p class="footer-copy"><?php echo esc_html( $copyright ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_legal',
					'container'      => 'nav',
					'container_class' => 'footer-legal',
					'container_aria_label' => __( 'Legal', 'evolotech' ),
					'menu_class'     => 'menu',
					'depth'          => 1,
					'fallback_cb'    => '__return_empty_string',
				)
			);
			?>
		</div>
	</div>
</footer>

<aside class="quick-actions" aria-label="<?php esc_attr_e( 'Quick actions', 'evolotech' ); ?>">
<?php if ( evt_opt( 'show_whatsapp_fab' ) && evt_whatsapp_url() ) : ?>
	<a class="fab-whatsapp" href="<?php echo esc_url( evt_whatsapp_url( __( 'Hi EvoloTech, I would like to discuss a project.', 'evolotech' ) ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'evolotech' ); ?>"><?php echo evt_icon( 'whatsapp' ); // phpcs:ignore ?></a>
<?php endif; ?>
<button class="to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'evolotech' ); ?>"><?php echo evt_icon( 'arrow-up' ); // phpcs:ignore ?></button>
</aside>

<?php wp_footer(); ?>
</body>
</html>
