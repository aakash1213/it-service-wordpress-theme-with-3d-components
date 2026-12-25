<?php
/**
 * Admin screen: Appearance → EvoloTech Setup (content import, shortcode reference, plugin checklist).
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/** Plugins the theme works with. Slug => [name, file, purpose, required]. */
function evt_recommended_plugins() {
	return array(
		'contact-form-7'   => array( 'Contact Form 7', 'contact-form-7/wp-contact-form-7.php', __( 'Enquiry form on Contact and CTA sections ([evt_contact_form]).', 'evolotech' ), true ),
		'flamingo'         => array( 'Flamingo', 'flamingo/flamingo.php', __( 'Stores Contact Form 7 submissions in wp-admin so no enquiry is lost if email fails.', 'evolotech' ), false ),
		'wp-mail-smtp'     => array( 'WP Mail SMTP', 'wp-mail-smtp/wp_mail_smtp.php', __( 'Reliable delivery of form emails through Gmail/Google Workspace SMTP.', 'evolotech' ), false ),
		'wordpress-seo'    => array( 'Yoast SEO (optional)', 'wordpress-seo/wp-seo.php', __( 'Optional. The theme already outputs meta, Open Graph and schema, and steps aside automatically if Yoast or Rank Math is active.', 'evolotech' ), false ),
		'litespeed-cache'  => array( 'LiteSpeed Cache or WP Super Cache', 'litespeed-cache/litespeed-cache.php', __( 'Page caching for speed (use whichever your host supports).', 'evolotech' ), false ),
		'webp-uploads'     => array( 'Modern Image Formats', 'webp-uploads/load.php', __( 'Generates WebP/AVIF versions of uploaded images.', 'evolotech' ), false ),
		'wordfence'        => array( 'Wordfence Security', 'wordfence/wordfence.php', __( 'Firewall and login protection.', 'evolotech' ), false ),
		'updraftplus'      => array( 'UpdraftPlus', 'updraftplus/updraftplus.php', __( 'Scheduled backups.', 'evolotech' ), false ),
	);
}

add_action( 'admin_menu', static function () {
	add_theme_page( __( 'EvoloTech Setup', 'evolotech' ), __( 'EvoloTech Setup', 'evolotech' ), 'manage_options', 'evt-setup', 'evt_admin_page' );
} );

add_action( 'admin_post_evt_import', static function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'evolotech' ) );
	}
	check_admin_referer( 'evt_import' );
	$mode   = isset( $_POST['evt_mode'] ) ? sanitize_key( wp_unslash( $_POST['evt_mode'] ) ) : 'update';
	$mode   = in_array( $mode, array( 'update', 'create', 'force' ), true ) ? $mode : 'update';
	$result = evt_import_content( $mode );
	wp_safe_redirect( add_query_arg( array( 'page' => 'evt-setup', 'evt_imported' => count( $result ) ), admin_url( 'themes.php' ) ) );
	exit;
} );

function evt_admin_page() {
	$plugins = evt_recommended_plugins();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'EvoloTech Setup', 'evolotech' ); ?></h1>
		<?php if ( isset( $_GET['evt_imported'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p>
				<?php
				/* translators: %d: number of items */
				printf( esc_html__( 'Import finished: %d items checked and updated where needed.', 'evolotech' ), (int) $_GET['evt_imported'] ); // phpcs:ignore
				?>
			</p></div>
		<?php endif; ?>

		<div class="evt-admin-card">
			<h2><?php esc_html_e( '1. Import the website content', 'evolotech' ); ?></h2>
			<p><?php esc_html_e( 'Loads the theme content: pages, services, products, blog posts, FAQs, industries, portfolio projects, partners, SEO titles and descriptions. Items are matched by their slug (URL), so nothing is ever duplicated.', 'evolotech' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'evt_import' ); ?>
				<input type="hidden" name="action" value="evt_import">
				<fieldset>
					<legend class="screen-reader-text"><?php esc_html_e( 'Import mode', 'evolotech' ); ?></legend>
					<p><label><input type="radio" name="evt_mode" value="update" checked> <strong><?php esc_html_e( 'Update existing content only (recommended for a live site)', 'evolotech' ); ?></strong><br><span class="description"><?php esc_html_e( 'Overwrites the text, SEO title and description of pages and posts that already exist. Never creates new pages, posts, menus or forms, and keeps publish dates, statuses, authors, featured images and site settings. Unchanged items are not re-saved.', 'evolotech' ); ?></span></label></p>
					<p><label><input type="radio" name="evt_mode" value="create"> <?php esc_html_e( 'Add missing content only (new site)', 'evolotech' ); ?><br><span class="description"><?php esc_html_e( 'Creates pages, posts, menus and the enquiry form that do not exist yet. Existing items are left untouched.', 'evolotech' ); ?></span></label></p>
					<p><label><input type="radio" name="evt_mode" value="force"> <?php esc_html_e( 'Add missing content and overwrite existing content', 'evolotech' ); ?><br><span class="description"><?php esc_html_e( 'Also rebuilds the menus and resets the Customizer company details. Take a backup first.', 'evolotech' ); ?></span></label></p>
				</fieldset>
				<?php submit_button( __( 'Import content', 'evolotech' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="evt-admin-card">
			<h2><?php esc_html_e( '2. Plugins', 'evolotech' ); ?></h2>
			<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Plugin', 'evolotech' ); ?></th><th><?php esc_html_e( 'Why', 'evolotech' ); ?></th><th><?php esc_html_e( 'Status', 'evolotech' ); ?></th></tr></thead><tbody>
			<?php foreach ( $plugins as $slug => $p ) : ?>
				<?php
				$installed = file_exists( WP_PLUGIN_DIR . '/' . $p[1] );
				$active    = is_plugin_active( $p[1] );
				?>
				<tr>
					<td><strong><?php echo esc_html( $p[0] ); ?></strong><?php echo $p[3] ? ' <em>(' . esc_html__( 'required', 'evolotech' ) . ')</em>' : ''; ?></td>
					<td><?php echo esc_html( $p[2] ); ?></td>
					<td>
						<?php
						if ( $active ) {
							echo '<span style="color:#008a20">' . esc_html__( 'Active', 'evolotech' ) . '</span>';
						} elseif ( $installed ) {
							echo '<a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">' . esc_html__( 'Activate', 'evolotech' ) . '</a>';
						} else {
							echo '<a href="' . esc_url( admin_url( 'plugin-install.php?s=' . rawurlencode( $slug ) . '&tab=search&type=term' ) ) . '">' . esc_html__( 'Install', 'evolotech' ) . '</a>';
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody></table>
		</div>

		<div class="evt-admin-card">
			<h2><?php esc_html_e( '3. Where to edit things', 'evolotech' ); ?></h2>
			<ul style="list-style:disc;padding-left:20px">
				<li><?php esc_html_e( 'Company name, phone, email, address, map, opening hours, social links, SEO defaults, colours and 3D: Appearance → Customize → EvoloTech Theme Options.', 'evolotech' ); ?></li>
				<li><?php esc_html_e( 'Menus: Appearance → Menus (Primary, Footer: Services, Footer: Company, Footer: Legal).', 'evolotech' ); ?></li>
				<li><?php esc_html_e( 'Pages (Home, About, Services, Clients, Blog, FAQs, Contact…): Pages. Each section is a shortcode block you can edit, move or delete.', 'evolotech' ); ?></li>
				<li><?php esc_html_e( 'Services, Case Studies, FAQs, Testimonials, Team, Client Logos and Industries each have their own menu in the sidebar.', 'evolotech' ); ?></li>
				<li><?php esc_html_e( 'Per-page SEO title, description, share image, noindex and FAQs: the "SEO & Social" and "FAQs" boxes below the editor.', 'evolotech' ); ?></li>
			</ul>
		</div>

		<div class="evt-admin-card">
			<h2><?php esc_html_e( '4. Shortcode reference', 'evolotech' ); ?></h2>
			<p><?php esc_html_e( 'Common attributes on section shortcodes: title, highlight (part of the title shown in gradient), kicker, intro, bg (dark | light | gradient), id, align (center). Lists go between the opening and closing tag, one item per line, fields separated by |.', 'evolotech' ); ?></p>
			<table class="widefat striped"><tbody>
				<?php
				$docs = array(
					'[evt_hero kicker="" title="" highlight="" text="" primary_label="" primary_url="" secondary_label="" secondary_url="" badges="a, b, c" cards="icon|Title|Text;…" scene="circuit|morph|bag|bubbles|whatsapp|wave|globe|cube" variant="chat"]' => __( 'Hero with a 3D scene and floating cards. scene="circuit" shows the particle logo morph when "Use the 3D particle logo morph in the home hero" is on (Customize → Design & 3D). Put [evt_chat_demo] inside it with variant="chat".', 'evolotech' ),
					'[evt_services count="6" featured="1" category="shopify-e-commerce" columns="3"]' => __( 'Service cards from the Services post type (category = service category slug).', 'evolotech' ),
					'[evt_products filter="1" featured="1" count="3" category=""]' => __( 'Software product cards with optional category filter buttons.', 'evolotech' ),
					"[evt_bento]icon | Title | Text | big|wide|tall|normal | URL[/evt_bento]" => __( 'Bento grid. The first item is highlighted.', 'evolotech' ),
					"[evt_tabs style=\"chips|text\"]Tab | item, item[/evt_tabs]" => __( 'Tabbed content (technology stacks, integrations).', 'evolotech' ),
					"[evt_pricing]Name | Price | Note | feature; feature | featured(1) | Button | URL[/evt_pricing]" => __( 'Pricing / package cards.', 'evolotech' ),
					"[evt_compare cols=\"Feature, Us, Them\"]Row | yes | no[/evt_compare]" => __( 'Comparison table (yes / no / text).', 'evolotech' ),
					"[evt_chat_demo style=\"web|whatsapp|voice\" name=\"\"]user: … / bot: …[/evt_chat_demo]" => __( 'Animated chat conversation mock-up.', 'evolotech' ),
					"[evt_stats]2015 | Founded[/evt_stats]" => __( 'Animated counters.', 'evolotech' ),
					"[evt_features columns=\"3\"]icon | Title | Text[/evt_features]" => __( 'Icon feature grid (why choose us, values…). Icons: ', 'evolotech' ) . implode( ', ', evt_icon_choices() ),
					"[evt_process]Step | Text[/evt_process]" => __( 'Numbered process timeline.', 'evolotech' ),
					'[evt_split media="circuit|globe|cube|bag|bubbles|wave" image="ID or URL" badge="{years}+|Years of delivery" reverse="1"]Text…[/evt_split]' => __( 'Text beside an image or a 3D object, with an optional floating badge.', 'evolotech' ),
					'[evt_globe title=""]Text…[/evt_globe]' => __( '3D globe marking your office (uses latitude/longitude).', 'evolotech' ),
					'[evt_tech]React, Node.js…[/evt_tech]' => __( 'Technology chips.', 'evolotech' ),
					'[evt_marquee]Web, Apps…[/evt_marquee]' => __( 'Scrolling keyword ribbon.', 'evolotech' ),
					'[evt_industries]' => __( 'Industries post type grid.', 'evolotech' ),
					'[evt_testimonials count="6"]' => __( 'Testimonials slider (hidden until at least one is published).', 'evolotech' ),
					'[evt_clients]' => __( 'Client logo marquee.', 'evolotech' ),
					'[evt_portfolio filter="1" featured="" count="-1" category="shopify-e-commerce" columns="3" button_label="" button_url=""]' => __( 'Client projects (Portfolio Projects post type) with category filter chips and browser-style screenshots. featured="1" shows only featured projects.', 'evolotech' ),
					'[evt_jobs id="open-roles"]' => __( 'Open job cards (Jobs post type) with a department filter. Shows a friendly message when no job is published.', 'evolotech' ),
					'[evt_job_form job="" title="" text=""]' => __( 'Job application form with LinkedIn profile, resume upload (PDF/DOC/DOCX, 5 MB) and consent. Applications appear under Jobs → Applications.', 'evolotech' ),
					'[evt_partners]' => __( 'Partner / certification logos (Partners post type). The same band is shown above the footer when enabled in the Customizer.', 'evolotech' ),
					'[evt_case_studies count="3"]' => __( 'Case study cards.', 'evolotech' ),
					'[evt_team]' => __( 'Team grid.', 'evolotech' ),
					'[evt_faq group="general" limit="6"]' => __( 'FAQ accordion with FAQPage schema. source="page" uses the FAQs box of the current page.', 'evolotech' ),
					'[evt_posts count="3" category="" button_label=""]' => __( 'Latest blog posts.', 'evolotech' ),
					'[evt_cta title="" text="" button_label="" button_url=""]' => __( 'Call-to-action band.', 'evolotech' ),
					'[evt_contact_info] [evt_contact_form] [evt_map height="420"]' => __( 'Contact cards, Contact Form 7 form and Google map.', 'evolotech' ),
					'[evt_company field="phone|email|address|years|founding_year|company_name|legal_name|hours"]' => __( 'Inline company detail from the Customizer.', 'evolotech' ),
					'[evt_section title="" width="narrow"]Any content[/evt_section]' => __( 'Generic section wrapper.', 'evolotech' ),
					'[evt_social] [evt_button label="" url="" style="primary|outline|ghost"]' => __( 'Social icons and buttons.', 'evolotech' ),
				);
				foreach ( $docs as $code => $desc ) {
					echo '<tr><td><code>' . esc_html( $code ) . '</code></td><td>' . esc_html( $desc ) . '</td></tr>';
				}
				?>
			</tbody></table>
		</div>
	</div>
	<?php
}

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	if ( 'appearance_page_evt-setup' === $hook ) {
		wp_enqueue_style( 'evt-admin', EVT_URI . '/assets/css/admin.css', array(), evt_asset_ver( 'assets/css/admin.css' ) );
	}
} );

add_action( 'admin_notices', static function () {
	if ( ! current_user_can( 'activate_plugins' ) || defined( 'WPCF7_VERSION' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_evt-setup' === $screen->id ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . wp_kses_post(
		sprintf(
			/* translators: %s: link */
			__( 'The EvoloTech theme uses <strong>Contact Form 7</strong> for enquiry forms. <a href="%s">Open EvoloTech Setup</a> to install it.', 'evolotech' ),
			esc_url( admin_url( 'themes.php?page=evt-setup' ) )
		)
	) . '</p></div>';
} );

// Offer the setup screen right after the theme is activated.
add_action( 'after_switch_theme', static function () {
	if ( ! get_option( 'evt_imported' ) ) {
		set_transient( 'evt_activation_notice', 1, 60 );
	}
} );
add_action( 'admin_notices', static function () {
	if ( get_transient( 'evt_activation_notice' ) ) {
		delete_transient( 'evt_activation_notice' );
		echo '<div class="notice notice-info is-dismissible"><p>' . wp_kses_post( sprintf( /* translators: %s: link */ __( 'Thanks for activating EvoloTech. <a href="%s">Import the website content</a> to create all pages, services and blog posts.', 'evolotech' ), esc_url( admin_url( 'themes.php?page=evt-setup' ) ) ) ) . '</p></div>';
	}
} );
