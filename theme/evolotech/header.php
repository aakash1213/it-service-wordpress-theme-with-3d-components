<?php
/**
 * Site header.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
$cta_label = evt_opt( 'header_cta_label' );
$cta_url   = evt_opt( 'header_cta_url' );
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<script>document.documentElement.classList.replace('no-js','js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'evolotech' ); ?></a>
<div class="scroll-progress" aria-hidden="true"><span></span></div>

<?php if ( evt_opt( 'topbar_enabled' ) ) : ?>
<aside class="topbar" aria-label="<?php esc_attr_e( 'Contact details', 'evolotech' ); ?>">
	<div class="container topbar__inner">
		<p class="topbar__text">
			<?php if ( evt_opt( 'topbar_text' ) ) : ?>
				<span class="topbar__badge"><?php echo esc_html( evt_opt( 'topbar_text' ) ); ?></span>
			<?php endif; ?>
			<?php if ( evt_opt( 'locality' ) ) : ?>
				<span class="topbar__item"><?php echo evt_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( trim( evt_opt( 'locality' ) . ', ' . evt_opt( 'region' ), ', ' ) ); ?></span>
			<?php endif; ?>
			<?php if ( evt_opt( 'hours' ) ) : ?>
				<span class="topbar__item topbar__item--hours"><?php echo evt_icon( 'clock' ); // phpcs:ignore ?><?php echo esc_html( evt_opt( 'hours' ) ); ?></span>
			<?php endif; ?>
		</p>
		<div class="topbar__right">
			<?php if ( evt_opt( 'email' ) ) : ?>
				<a class="topbar__item" href="mailto:<?php echo esc_attr( antispambot( evt_opt( 'email' ) ) ); ?>"><?php echo evt_icon( 'mail' ); // phpcs:ignore ?><?php echo esc_html( antispambot( evt_opt( 'email' ) ) ); ?></a>
			<?php endif; ?>
			<?php echo do_shortcode( '[evt_social]' ); // phpcs:ignore ?>
		</div>
	</div>
</aside>
<?php endif; ?>

<header class="site-header<?php echo evt_opt( 'topbar_enabled' ) ? ' has-topbar' : ''; ?>" id="site-header">
	<div class="container site-header__inner">
		<div class="site-header__brand"><?php evt_logo(); ?></div>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Main menu', 'evolotech' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'walker'         => new EVT_Nav_Walker(),
					'fallback_cb'    => 'evt_primary_menu_fallback',
					'depth'          => 3,
				)
			);
			?>
			<div class="primary-nav__mobile-extra">
				<?php if ( $cta_label && $cta_url ) : ?>
					<?php echo evt_btn( $cta_label, $cta_url, 'primary' ); // phpcs:ignore ?>
				<?php endif; ?>
				<?php echo do_shortcode( '[evt_contact_info layout="stack"]' ); // phpcs:ignore ?>
			</div>
		</nav>

		<div class="site-header__actions">
			<?php if ( evt_opt( 'phone' ) ) : ?>
				<a class="header-phone" href="<?php echo esc_url( evt_tel_href( evt_opt( 'phone' ) ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: phone */ __( 'Call %s', 'evolotech' ), evt_opt( 'phone' ) ) ); ?>">
					<?php echo evt_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( evt_opt( 'phone' ) ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( $cta_label && $cta_url ) : ?>
				<a class="btn btn--primary btn--sm header-cta" href="<?php echo esc_url( $cta_url ); ?>"><span><?php echo esc_html( $cta_label ); ?></span></a>
			<?php endif; ?>
			<button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'evolotech' ); ?></span>
				<span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main" tabindex="-1">
