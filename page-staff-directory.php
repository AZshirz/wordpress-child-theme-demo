<?php
/**
 * Staff Directory — PHP template.
 *
 * Loaded via template_include filter when the page-staff-directory
 * block template is selected. Displays staff members in a filterable,
 * responsive card grid.
 */

get_header();

$staff_query = new WP_Query( array(
	'post_type'      => 'staff_member',
	'posts_per_page' => -1,
	'orderby'        => 'title',
	'order'          => 'ASC',
) );

$departments = array();
if ( $staff_query->have_posts() ) {
	foreach ( $staff_query->posts as $staff_post ) {
		$dept = get_post_meta( $staff_post->ID, '_staff_department', true );
		if ( $dept && ! in_array( $dept, $departments, true ) ) {
			$departments[] = $dept;
		}
	}
	sort( $departments );
}
?>

<main id="main-content" class="staff-directory" role="main">
	<div class="staff-directory__inner">
		<h1><?php the_title(); ?></h1>

		<?php
		// Render any block editor content added to this page (e.g. patterns).
		$page_content = apply_filters( 'the_content', get_post()->post_content );
		if ( trim( $page_content ) ) {
			echo $page_content;
		}
		?>

		<?php if ( ! empty( $departments ) ) : ?>
		<nav class="staff-filter" aria-label="Filter staff by department">
			<label for="staff-department-filter" class="staff-filter__label">Filter by department:</label>
			<select id="staff-department-filter" class="staff-filter__select">
				<option value="all">All Departments</option>
				<?php foreach ( $departments as $dept ) : ?>
					<option value="<?php echo esc_attr( $dept ); ?>">
						<?php echo esc_html( $dept ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</nav>
		<?php endif; ?>

		<div class="staff-grid" aria-live="polite" aria-atomic="false">
			<?php if ( $staff_query->have_posts() ) : ?>
				<?php while ( $staff_query->have_posts() ) : $staff_query->the_post(); ?>
					<?php
					$job_title  = get_post_meta( get_the_ID(), '_staff_job_title', true );
					$department = get_post_meta( get_the_ID(), '_staff_department', true );
					?>
					<article class="staff-card" data-department="<?php echo esc_attr( $department ); ?>">
						<div class="staff-card__photo">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
							<?php else : ?>
								<div class="staff-card__placeholder" aria-hidden="true">
									<span><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span>
								</div>
							<?php endif; ?>
						</div>
						<div class="staff-card__info">
							<h2 class="staff-card__name"><?php the_title(); ?></h2>
							<?php if ( $job_title ) : ?>
								<p class="staff-card__title"><?php echo esc_html( $job_title ); ?></p>
							<?php endif; ?>
							<?php if ( $department ) : ?>
								<p class="staff-card__department"><?php echo esc_html( $department ); ?></p>
							<?php endif; ?>
							<?php if ( get_the_content() ) : ?>
								<div class="staff-card__bio">
									<?php the_content(); ?>
								</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p>No staff members found.</p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
