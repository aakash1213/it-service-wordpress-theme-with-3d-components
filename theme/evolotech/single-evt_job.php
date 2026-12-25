<?php
/**
 * Job post detail with summary sidebar and application form.
 *
 * @package EvoloTech
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$id     = get_the_ID();
	$dept   = get_the_terms( $id, 'evt_job_dept' );
	$skills = evt_list( get_post_meta( $id, '_evt_job_skills', true ), ',' );
	$salary = get_post_meta( $id, '_evt_job_salary', true );
	$open   = (int) get_post_meta( $id, '_evt_job_openings', true );
	$valid  = get_post_meta( $id, '_evt_job_valid', true );
	evt_page_hero(
		array(
			'title'    => get_the_title(),
			'kicker'   => $dept && ! is_wp_error( $dept ) ? $dept[0]->name : __( 'Careers', 'evolotech' ),
			'subtitle' => get_the_excerpt(),
			'meta'     => evt_job_meta_chips( $id ),
			'class'    => 'page-hero--job',
		)
	);
	?>
	<div class="section">
		<div class="container service-layout">
			<div class="service-main">
				<div class="prose entry-content"><?php the_content(); ?></div>
				<?php if ( $skills ) : ?>
					<h2 class="job-skills__title"><?php esc_html_e( 'Key skills', 'evolotech' ); ?></h2>
					<ul class="tech-cloud tech-cloud--left">
						<?php foreach ( $skills as $sk ) : ?>
							<li class="tech-chip"><?php echo esc_html( $sk ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<aside class="service-aside">
				<div class="service-aside__sticky">
					<div class="enquiry-card">
						<p class="kicker"><?php esc_html_e( 'Job summary', 'evolotech' ); ?></p>
						<dl class="job-summary">
							<?php if ( $open ) : ?>
								<div><dt><?php esc_html_e( 'Openings', 'evolotech' ); ?></dt><dd><?php echo (int) $open; ?></dd></div>
							<?php endif; ?>
							<?php if ( $salary ) : ?>
								<div><dt><?php esc_html_e( 'Salary', 'evolotech' ); ?></dt><dd><?php echo esc_html( $salary ); ?></dd></div>
							<?php endif; ?>
							<div><dt><?php esc_html_e( 'Posted', 'evolotech' ); ?></dt><dd><?php echo esc_html( get_the_date() ); ?></dd></div>
							<?php if ( $valid ) : ?>
								<div><dt><?php esc_html_e( 'Apply before', 'evolotech' ); ?></dt><dd><?php echo esc_html( mysql2date( get_option( 'date_format' ), $valid ) ); ?></dd></div>
							<?php endif; ?>
						</dl>
						<?php echo evt_btn( __( 'Apply now', 'evolotech' ), '#apply', 'primary' ); // phpcs:ignore ?>
					</div>
				</div>
			</aside>
		</div>
	</div>
	<section class="section section--alt" aria-label="<?php esc_attr_e( 'Application form', 'evolotech' ); ?>">
		<div class="container"><div class="job-form-wrap"><?php echo evt_sc_job_form( array( 'job' => $id, 'title' => sprintf( /* translators: %s: job */ __( 'Apply for %s', 'evolotech' ), get_the_title() ) ) ); // phpcs:ignore ?></div></div>
	</section>
	<?php
	echo do_shortcode( '[evt_jobs title="' . esc_attr__( 'Other open roles', 'evolotech' ) . '" kicker="' . esc_attr__( 'Careers', 'evolotech' ) . '" align="center"]' ); // phpcs:ignore
endwhile;

get_footer();
