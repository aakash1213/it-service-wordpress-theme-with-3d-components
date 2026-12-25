<?php
/**
 * Careers: job application form with resume upload and LinkedIn profile.
 *
 * - [evt_job_form job="ID"] renders the form (also used automatically on job pages and the Careers page).
 * - Submissions are validated, the resume is stored outside public listing in uploads/evt-resumes/
 *   (direct access blocked), an "Application" is saved in wp-admin (Jobs → Applications) and
 *   emails are sent to HR (with the resume attached) and to the applicant.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;

/** Allowed resume types. */
function evt_resume_mimes() {
	return array(
		'pdf'  => 'application/pdf',
		'doc'  => 'application/msword',
		'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
	);
}

/** Max resume size in bytes (5 MB). */
function evt_resume_max_bytes() {
	return (int) apply_filters( 'evt_resume_max_bytes', 5 * MB_IN_BYTES );
}

/** Protected upload directory for resumes. */
function evt_resume_dir() {
	$up  = wp_upload_dir();
	$dir = trailingslashit( $up['basedir'] ) . 'evt-resumes';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( ! file_exists( $dir . '/.htaccess' ) ) {
		file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php // Silence.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $dir;
}

/** Published jobs for the "position" select. */
function evt_open_jobs() {
	return get_posts( array( 'post_type' => 'evt_job', 'posts_per_page' => 50, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
}

add_action( 'init', static function () {
	add_shortcode( 'evt_job_form', 'evt_sc_job_form' );
} );

/**
 * Render the application form.
 *
 * @param array $atts job (post ID) to preselect, title, text.
 */
function evt_sc_job_form( $atts = array() ) {
	$a    = shortcode_atts( array( 'job' => '', 'title' => __( 'Apply for this role', 'evolotech' ), 'text' => '' ), $atts, 'evt_job_form' );
	$job  = $a['job'] ? (int) $a['job'] : ( is_singular( 'evt_job' ) ? get_queried_object_id() : 0 );
	$jobs = evt_open_jobs();
	$uid  = wp_unique_id( 'evt-apply-' );

	// Result message after redirect.
	$status = isset( $_GET['evt_applied'] ) ? sanitize_key( wp_unslash( $_GET['evt_applied'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$errors = isset( $_GET['evt_apply_errors'] ) ? array_map( 'sanitize_key', explode( ',', sanitize_text_field( wp_unslash( $_GET['evt_apply_errors'] ) ) ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
	$labels = array(
		'name'     => __( 'Please enter your full name.', 'evolotech' ),
		'email'    => __( 'Please enter a valid email address.', 'evolotech' ),
		'phone'    => __( 'Please enter a valid phone number.', 'evolotech' ),
		'linkedin' => __( 'Please enter your LinkedIn profile URL (linkedin.com/in/…).', 'evolotech' ),
		'resume'   => __( 'Please attach your resume as a PDF, DOC or DOCX file up to 5 MB.', 'evolotech' ),
		'consent'  => __( 'Please accept the consent checkbox.', 'evolotech' ),
		'spam'     => __( 'Your submission could not be verified. Please try again.', 'evolotech' ),
		'server'   => __( 'Something went wrong while saving your application. Please email your resume to us instead.', 'evolotech' ),
	);
	$req_li = (bool) evt_opt( 'careers_require_linkedin' );

	ob_start();
	?>
	<div class="form-card job-form" id="apply">
		<?php if ( $a['title'] ) : ?>
			<h2 class="form-card__title"><?php echo esc_html( $a['title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $a['text'] ) : ?>
			<p class="form-card__text"><?php echo esc_html( $a['text'] ); ?></p>
		<?php endif; ?>

		<?php if ( 'success' === $status ) : ?>
			<div class="form-alert form-alert--success" role="status">
				<?php echo evt_icon( 'check' ); // phpcs:ignore ?>
				<div><strong><?php esc_html_e( 'Application received. Thank you!', 'evolotech' ); ?></strong><br><?php esc_html_e( 'We have emailed you a confirmation. Our team reviews every application and will contact shortlisted candidates within 5 working days.', 'evolotech' ); ?></div>
			</div>
		<?php elseif ( $errors ) : ?>
			<div class="form-alert form-alert--error" role="alert" tabindex="-1">
				<strong><?php esc_html_e( 'Please fix the following:', 'evolotech' ); ?></strong>
				<ul>
					<?php foreach ( $errors as $e ) : ?>
						<?php if ( isset( $labels[ $e ] ) ) : ?>
							<li><?php echo esc_html( $labels[ $e ] ); ?></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<form class="form-grid" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" novalidate data-evt-jobform>
			<input type="hidden" name="action" value="evt_job_apply">
			<input type="hidden" name="evt_return" value="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>">
			<input type="hidden" name="evt_ts" value="<?php echo esc_attr( (string) time() ); ?>">
			<?php wp_nonce_field( 'evt_job_apply', 'evt_job_nonce' ); ?>
			<p class="form-field form-field--hp" aria-hidden="true"><label for="<?php echo esc_attr( $uid ); ?>-web">Website</label><input type="text" id="<?php echo esc_attr( $uid ); ?>-web" name="evt_website" tabindex="-1" autocomplete="off"></p>

			<p class="form-field form-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-job"><?php esc_html_e( 'Position applying for', 'evolotech' ); ?> <span aria-hidden="true">*</span></label>
				<select id="<?php echo esc_attr( $uid ); ?>-job" name="evt_job" required>
					<?php foreach ( $jobs as $j ) : ?>
						<option value="<?php echo (int) $j->ID; ?>" <?php selected( $job, $j->ID ); ?>><?php echo esc_html( get_the_title( $j ) ); ?></option>
					<?php endforeach; ?>
					<option value="0" <?php selected( $job, 0 ); ?>><?php esc_html_e( 'General application / future openings', 'evolotech' ); ?></option>
				</select>
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Full name', 'evolotech' ); ?> <span aria-hidden="true">*</span></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-name" name="evt_name" required autocomplete="name" maxlength="120">
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email', 'evolotech' ); ?> <span aria-hidden="true">*</span></label>
				<input type="email" id="<?php echo esc_attr( $uid ); ?>-email" name="evt_email" required autocomplete="email" maxlength="160">
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone', 'evolotech' ); ?> <span aria-hidden="true">*</span></label>
				<input type="tel" id="<?php echo esc_attr( $uid ); ?>-phone" name="evt_phone" required autocomplete="tel" maxlength="20" placeholder="+91">
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-li"><?php esc_html_e( 'LinkedIn profile URL', 'evolotech' ); ?><?php echo $req_li ? ' <span aria-hidden="true">*</span>' : ''; ?></label>
				<input type="url" id="<?php echo esc_attr( $uid ); ?>-li" name="evt_linkedin" <?php echo $req_li ? 'required' : ''; ?> maxlength="200" placeholder="https://www.linkedin.com/in/your-name" aria-describedby="<?php echo esc_attr( $uid ); ?>-li-help">
				<span class="form-help" id="<?php echo esc_attr( $uid ); ?>-li-help"><?php esc_html_e( 'Your public LinkedIn profile link.', 'evolotech' ); ?></span>
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-loc"><?php esc_html_e( 'Current location', 'evolotech' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-loc" name="evt_location" autocomplete="address-level2" maxlength="80">
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-exp"><?php esc_html_e( 'Total experience', 'evolotech' ); ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-exp" name="evt_experience">
					<?php foreach ( array( '', 'Fresher', 'Less than 1 year', '1–2 years', '2–4 years', '4–6 years', '6–10 years', '10+ years' ) as $o ) : ?>
						<option value="<?php echo esc_attr( $o ); ?>"><?php echo esc_html( $o ? $o : __( 'Select…', 'evolotech' ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-notice"><?php esc_html_e( 'Notice period', 'evolotech' ); ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-notice" name="evt_notice">
					<?php foreach ( array( '', 'Immediate', '15 days', '30 days', '60 days', '90 days' ) as $o ) : ?>
						<option value="<?php echo esc_attr( $o ); ?>"><?php echo esc_html( $o ? $o : __( 'Select…', 'evolotech' ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="form-field">
				<label for="<?php echo esc_attr( $uid ); ?>-port"><?php esc_html_e( 'Portfolio / GitHub URL', 'evolotech' ); ?></label>
				<input type="url" id="<?php echo esc_attr( $uid ); ?>-port" name="evt_portfolio" maxlength="200" placeholder="https://">
			</p>
			<div class="form-field form-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-cv"><?php esc_html_e( 'Resume / CV', 'evolotech' ); ?> <span aria-hidden="true">*</span></label>
				<div class="file-drop" data-evt-file>
					<input type="file" id="<?php echo esc_attr( $uid ); ?>-cv" name="evt_resume" required accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" aria-describedby="<?php echo esc_attr( $uid ); ?>-cv-help">
					<span class="file-drop__ui" aria-hidden="true"><?php echo evt_icon( 'folder' ); // phpcs:ignore ?><span class="file-drop__text"><?php esc_html_e( 'Choose a file or drag it here', 'evolotech' ); ?></span></span>
				</div>
				<span class="form-help" id="<?php echo esc_attr( $uid ); ?>-cv-help"><?php esc_html_e( 'PDF, DOC or DOCX, up to 5 MB.', 'evolotech' ); ?></span>
			</div>
			<p class="form-field form-field--full">
				<label for="<?php echo esc_attr( $uid ); ?>-msg"><?php esc_html_e( 'Cover note (optional)', 'evolotech' ); ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-msg" name="evt_message" rows="5" maxlength="3000" placeholder="<?php esc_attr_e( 'Tell us why you are a great fit and what you are proud of building.', 'evolotech' ); ?>"></textarea>
			</p>
			<p class="form-field form-field--full form-field--consent">
				<label><input type="checkbox" name="evt_consent" value="1" required> <?php esc_html_e( 'I agree that EvoloTech may store my application and contact me about this and future openings.', 'evolotech' ); ?></label>
			</p>
			<p class="form-field form-field--full">
				<button type="submit" class="btn btn--primary"><span><?php esc_html_e( 'Submit application', 'evolotech' ); ?></span><?php echo evt_icon( 'arrow' ); // phpcs:ignore ?></button>
			</p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}

add_action( 'admin_post_nopriv_evt_job_apply', 'evt_handle_job_application' );
add_action( 'admin_post_evt_job_apply', 'evt_handle_job_application' );

/** Validate, store and notify. */
function evt_handle_job_application() {
	$return = isset( $_POST['evt_return'] ) ? esc_url_raw( wp_unslash( $_POST['evt_return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );
	$fail   = static function ( $codes ) use ( $return ) {
		wp_safe_redirect( add_query_arg( 'evt_apply_errors', implode( ',', (array) $codes ), remove_query_arg( array( 'evt_applied', 'evt_apply_errors' ), $return ) ) . '#apply' );
		exit;
	};

	// Spam checks: nonce, honeypot, minimum fill time.
	$nonce = isset( $_POST['evt_job_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['evt_job_nonce'] ) ) : '';
	$ts    = isset( $_POST['evt_ts'] ) ? (int) $_POST['evt_ts'] : 0;
	if ( ! wp_verify_nonce( $nonce, 'evt_job_apply' ) || ! empty( $_POST['evt_website'] ) || ( time() - $ts ) < 3 ) {
		$fail( 'spam' );
	}

	$name     = isset( $_POST['evt_name'] ) ? sanitize_text_field( wp_unslash( $_POST['evt_name'] ) ) : '';
	$email    = isset( $_POST['evt_email'] ) ? sanitize_email( wp_unslash( $_POST['evt_email'] ) ) : '';
	$phone    = isset( $_POST['evt_phone'] ) ? preg_replace( '/[^0-9+\-\s()]/', '', sanitize_text_field( wp_unslash( $_POST['evt_phone'] ) ) ) : '';
	$linkedin = isset( $_POST['evt_linkedin'] ) ? esc_url_raw( trim( wp_unslash( $_POST['evt_linkedin'] ) ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$job_id   = isset( $_POST['evt_job'] ) ? absint( $_POST['evt_job'] ) : 0;
	$fields   = array(
		'location'   => isset( $_POST['evt_location'] ) ? sanitize_text_field( wp_unslash( $_POST['evt_location'] ) ) : '',
		'experience' => isset( $_POST['evt_experience'] ) ? sanitize_text_field( wp_unslash( $_POST['evt_experience'] ) ) : '',
		'notice'     => isset( $_POST['evt_notice'] ) ? sanitize_text_field( wp_unslash( $_POST['evt_notice'] ) ) : '',
		'portfolio'  => isset( $_POST['evt_portfolio'] ) ? esc_url_raw( wp_unslash( $_POST['evt_portfolio'] ) ) : '', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		'message'    => isset( $_POST['evt_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['evt_message'] ) ) : '',
	);

	$errors = array();
	if ( strlen( $name ) < 2 ) {
		$errors[] = 'name';
	}
	if ( ! is_email( $email ) ) {
		$errors[] = 'email';
	}
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 8 ) {
		$errors[] = 'phone';
	}
	$li_host = $linkedin ? strtolower( (string) wp_parse_url( $linkedin, PHP_URL_HOST ) ) : '';
	$li_ok   = $linkedin && ( 'linkedin.com' === $li_host || '.linkedin.com' === substr( $li_host, -13 ) );
	if ( ( evt_opt( 'careers_require_linkedin' ) && ! $li_ok ) || ( $linkedin && ! $li_ok ) ) {
		$errors[] = 'linkedin';
	}
	if ( empty( $_POST['evt_consent'] ) ) {
		$errors[] = 'consent';
	}
	if ( $job_id && 'evt_job' !== get_post_type( $job_id ) ) {
		$job_id = 0;
	}

	// Resume validation: upload error, size, extension and real file type.
	$file = isset( $_FILES['evt_resume'] ) ? $_FILES['evt_resume'] : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( ! $file || ! empty( $file['error'] ) || empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) || (int) $file['size'] > evt_resume_max_bytes() || (int) $file['size'] < 100 ) {
		$errors[] = 'resume';
	} else {
		$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], evt_resume_mimes() );
		if ( empty( $check['ext'] ) || empty( $check['type'] ) ) {
			$errors[] = 'resume';
		}
	}
	if ( $errors ) {
		$fail( $errors );
	}

	// Store the resume with an unguessable name in the protected folder.
	$dir    = evt_resume_dir();
	$ext    = $check['ext'];
	$stored = gmdate( 'Ymd' ) . '-' . sanitize_file_name( sanitize_title( $name ) ) . '-' . wp_generate_password( 12, false ) . '.' . $ext;
	if ( ! move_uploaded_file( $file['tmp_name'], $dir . '/' . $stored ) ) {
		$fail( 'server' );
	}
	chmod( $dir . '/' . $stored, 0640 ); // phpcs:ignore WordPress.WP.AlternativeFunctions

	$job_title = $job_id ? wp_specialchars_decode( wp_strip_all_tags( get_post_field( 'post_title', $job_id, 'raw' ) ), ENT_QUOTES ) : __( 'General application', 'evolotech' );
	// Title is plain text built from sanitised values; skip kses so "&" is not stored as "&amp;".
	$kses      = has_filter( 'title_save_pre', 'wp_filter_kses' );
	if ( false !== $kses ) {
		remove_filter( 'title_save_pre', 'wp_filter_kses', $kses );
	}
	$app_id = wp_insert_post(
		array(
			'post_type'   => 'evt_application',
			'post_status' => 'private',
			/* translators: 1: applicant, 2: job */
			'post_title'  => sprintf( __( '%1$s: %2$s', 'evolotech' ), $name, $job_title ),
		),
		true
	);
	if ( false !== $kses ) {
		add_filter( 'title_save_pre', 'wp_filter_kses', $kses );
	}
	if ( is_wp_error( $app_id ) ) {
		$fail( 'server' );
	}
	$meta = array_merge(
		$fields,
		array(
			'name'      => $name,
			'email'     => $email,
			'phone'     => $phone,
			'linkedin'  => $linkedin,
			'job_id'    => $job_id,
			'job_title' => $job_title,
			'resume'    => $stored,
			'resume_original' => sanitize_file_name( $file['name'] ),
			'status'    => 'new',
		)
	);
	foreach ( $meta as $k => $v ) {
		update_post_meta( $app_id, '_evt_app_' . $k, $v );
	}

	// Notify HR with the resume attached, and confirm to the applicant.
	$to = evt_opt( 'careers_email' ) ? evt_opt( 'careers_email' ) : ( evt_opt( 'email' ) ? evt_opt( 'email' ) : get_option( 'admin_email' ) );
	$body  = "New job application\n\n";
	$body .= "Position: {$job_title}\nName: {$name}\nEmail: {$email}\nPhone: {$phone}\nLinkedIn: {$linkedin}\n";
	$body .= "Location: {$fields['location']}\nExperience: {$fields['experience']}\nNotice period: {$fields['notice']}\nPortfolio: {$fields['portfolio']}\n\nCover note:\n{$fields['message']}\n\n";
	$body .= 'View in wp-admin: ' . admin_url( 'post.php?post=' . $app_id . '&action=edit' ) . "\n";
	/* translators: 1: job, 2: name */
	wp_mail( $to, sprintf( __( 'Job application: %1$s – %2$s', 'evolotech' ), $job_title, $name ), $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ), array( $dir . '/' . $stored ) );
	$company = evt_opt( 'company_name' ) ? evt_opt( 'company_name' ) : get_bloginfo( 'name' );
	/* translators: 1: name, 2: job, 3: company */
	wp_mail( $email, sprintf( __( 'We received your application – %s', 'evolotech' ), $company ), sprintf( __( "Hi %1\$s,\n\nThank you for applying for %2\$s at %3\$s. Our team reviews every application and will contact shortlisted candidates within 5 working days.\n\nBest regards,\n%3\$s Careers", 'evolotech' ), $name, $job_title, $company ) );

	wp_safe_redirect( add_query_arg( 'evt_applied', 'success', remove_query_arg( array( 'evt_applied', 'evt_apply_errors' ), $return ) ) . '#apply' );
	exit;
}

/* ---------------------------------------------------------------------------------
 * Admin: application details, secure resume download, list columns.
 * ------------------------------------------------------------------------------- */

add_action( 'add_meta_boxes_evt_application', static function () {
	add_meta_box( 'evt_app_details', __( 'Applicant details', 'evolotech' ), 'evt_render_application_box', 'evt_application', 'normal', 'high' );
} );

function evt_render_application_box( $post ) {
	$g    = static function ( $k ) use ( $post ) {
		return get_post_meta( $post->ID, '_evt_app_' . $k, true );
	};
	$rows = array(
		__( 'Position', 'evolotech' )      => esc_html( $g( 'job_title' ) ),
		__( 'Name', 'evolotech' )          => esc_html( $g( 'name' ) ),
		__( 'Email', 'evolotech' )         => '<a href="mailto:' . esc_attr( $g( 'email' ) ) . '">' . esc_html( $g( 'email' ) ) . '</a>',
		__( 'Phone', 'evolotech' )         => '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $g( 'phone' ) ) ) . '">' . esc_html( $g( 'phone' ) ) . '</a>',
		__( 'LinkedIn', 'evolotech' )      => $g( 'linkedin' ) ? '<a href="' . esc_url( $g( 'linkedin' ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $g( 'linkedin' ) ) . '</a>' : '—',
		__( 'Location', 'evolotech' )      => esc_html( $g( 'location' ) ),
		__( 'Experience', 'evolotech' )    => esc_html( $g( 'experience' ) ),
		__( 'Notice period', 'evolotech' ) => esc_html( $g( 'notice' ) ),
		__( 'Portfolio', 'evolotech' )     => $g( 'portfolio' ) ? '<a href="' . esc_url( $g( 'portfolio' ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $g( 'portfolio' ) ) . '</a>' : '—',
		__( 'Resume', 'evolotech' )        => '<a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=evt_resume&app=' . $post->ID ), 'evt_resume_' . $post->ID ) ) . '">' . esc_html__( 'Download resume', 'evolotech' ) . '</a> <span class="description">' . esc_html( $g( 'resume_original' ) ) . '</span>',
		__( 'Applied on', 'evolotech' )    => esc_html( get_the_date( 'j M Y, H:i', $post ) ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $rows as $label => $value ) {
		echo '<tr><th style="width:160px">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';
	if ( $g( 'message' ) ) {
		echo '<h3>' . esc_html__( 'Cover note', 'evolotech' ) . '</h3><p style="white-space:pre-wrap">' . esc_html( $g( 'message' ) ) . '</p>';
	}
	wp_nonce_field( 'evt_app_status', 'evt_app_status_nonce' );
	echo '<p><label><strong>' . esc_html__( 'Status', 'evolotech' ) . '</strong> <select name="evt_app_status">';
	foreach ( evt_application_statuses() as $k => $l ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $k ), selected( $g( 'status' ), $k, false ), esc_html( $l ) );
	}
	echo '</select></label></p>';
}

function evt_application_statuses() {
	return array(
		'new'         => __( 'New', 'evolotech' ),
		'reviewing'   => __( 'Reviewing', 'evolotech' ),
		'shortlisted' => __( 'Shortlisted', 'evolotech' ),
		'interview'   => __( 'Interview', 'evolotech' ),
		'offered'     => __( 'Offered', 'evolotech' ),
		'rejected'    => __( 'Not selected', 'evolotech' ),
	);
}

add_action( 'save_post_evt_application', static function ( $post_id ) {
	if ( ! isset( $_POST['evt_app_status_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['evt_app_status_nonce'] ) ), 'evt_app_status' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$status = isset( $_POST['evt_app_status'] ) ? sanitize_key( wp_unslash( $_POST['evt_app_status'] ) ) : 'new';
	if ( isset( evt_application_statuses()[ $status ] ) ) {
		update_post_meta( $post_id, '_evt_app_status', $status );
	}
} );

// Secure resume download for users who can edit the application.
add_action( 'admin_post_evt_resume', static function () {
	$id = isset( $_GET['app'] ) ? absint( $_GET['app'] ) : 0;
	if ( ! $id || ! current_user_can( 'edit_post', $id ) || ! check_admin_referer( 'evt_resume_' . $id ) ) {
		wp_die( esc_html__( 'You are not allowed to download this file.', 'evolotech' ), 403 );
	}
	$file = basename( (string) get_post_meta( $id, '_evt_app_resume', true ) );
	$path = evt_resume_dir() . '/' . $file;
	if ( ! $file || ! is_file( $path ) ) {
		wp_die( esc_html__( 'Resume not found.', 'evolotech' ), 404 );
	}
	$type = wp_check_filetype( $path, evt_resume_mimes() );
	nocache_headers();
	header( 'Content-Type: ' . ( $type['type'] ? $type['type'] : 'application/octet-stream' ) );
	header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( get_post_meta( $id, '_evt_app_resume_original', true ) ) . '"' );
	header( 'Content-Length: ' . filesize( $path ) );
	header( 'X-Content-Type-Options: nosniff' );
	readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
} );

// Delete the stored resume when an application is permanently deleted.
add_action( 'before_delete_post', static function ( $post_id ) {
	if ( 'evt_application' === get_post_type( $post_id ) ) {
		$file = basename( (string) get_post_meta( $post_id, '_evt_app_resume', true ) );
		if ( $file && is_file( evt_resume_dir() . '/' . $file ) ) {
			wp_delete_file( evt_resume_dir() . '/' . $file );
		}
	}
} );

add_filter( 'manage_evt_application_posts_columns', static function ( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Applicant', 'evolotech' ),
		'evt_job'   => __( 'Position', 'evolotech' ),
		'evt_li'    => __( 'LinkedIn', 'evolotech' ),
		'evt_stat'  => __( 'Status', 'evolotech' ),
		'date'      => __( 'Applied', 'evolotech' ),
	);
} );
add_action( 'manage_evt_application_posts_custom_column', static function ( $col, $id ) {
	if ( 'evt_job' === $col ) {
		echo esc_html( get_post_meta( $id, '_evt_app_job_title', true ) );
	} elseif ( 'evt_li' === $col ) {
		$li = get_post_meta( $id, '_evt_app_linkedin', true );
		echo $li ? '<a href="' . esc_url( $li ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Profile', 'evolotech' ) . '</a>' : '—';
	} elseif ( 'evt_stat' === $col ) {
		$s = get_post_meta( $id, '_evt_app_status', true );
		echo esc_html( isset( evt_application_statuses()[ $s ] ) ? evt_application_statuses()[ $s ] : '' );
	}
}, 10, 2 );

// Show private applications in the list (they are private by design).
add_action( 'pre_get_posts', static function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'evt_application' === $q->get( 'post_type' ) && ! $q->get( 'post_status' ) ) {
		$q->set( 'post_status', array( 'private' ) );
	}
} );
