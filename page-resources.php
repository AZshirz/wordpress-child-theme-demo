<?php
/**
 * Resources / FAQ — PHP template.
 *
 * Loaded via template_include filter when the page-resources
 * block template is selected. Displays FAQ entries as an
 * accessible accordion using the disclosure button pattern.
 */

get_header();

$faq_query = new WP_Query( array(
	'post_type'      => 'faq',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
) );

$topics = array();
if ( $faq_query->have_posts() ) {
	foreach ( $faq_query->posts as $faq_post ) {
		$topic = get_post_meta( $faq_post->ID, '_faq_topic', true );
		if ( $topic && ! in_array( $topic, $topics, true ) ) {
			$topics[] = $topic;
		}
	}
	sort( $topics );
}
?>

<main id="main-content" class="resources-page" role="main">
	<div class="resources-page__inner">
		<h1><?php the_title(); ?></h1>

		<?php
		$page_content = apply_filters( 'the_content', get_post()->post_content );
		if ( trim( $page_content ) ) {
			echo $page_content;
		}
		?>

		<?php if ( ! empty( $topics ) ) : ?>
		<nav class="faq-filter" aria-label="Filter FAQs by topic">
			<label for="faq-topic-filter" class="faq-filter__label">Filter by topic:</label>
			<select id="faq-topic-filter" class="faq-filter__select">
				<option value="all">All Topics</option>
				<?php foreach ( $topics as $topic ) : ?>
					<option value="<?php echo esc_attr( $topic ); ?>">
						<?php echo esc_html( $topic ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</nav>
		<?php endif; ?>

		<div class="faq-accordion" aria-live="polite" aria-atomic="false">
			<?php if ( $faq_query->have_posts() ) : ?>
				<?php
				$faq_index = 0;
				while ( $faq_query->have_posts() ) :
					$faq_query->the_post();
					$topic    = get_post_meta( get_the_ID(), '_faq_topic', true );
					$panel_id = 'faq-panel-' . get_the_ID();
					$btn_id   = 'faq-btn-' . get_the_ID();
					$faq_index++;
				?>
					<div class="faq-item" data-topic="<?php echo esc_attr( $topic ); ?>">
						<h2 class="faq-item__heading">
							<button
								type="button"
								class="faq-item__trigger"
								id="<?php echo esc_attr( $btn_id ); ?>"
								aria-expanded="false"
								aria-controls="<?php echo esc_attr( $panel_id ); ?>"
							>
								<span class="faq-item__title"><?php the_title(); ?></span>
								<span class="faq-item__icon" aria-hidden="true"></span>
							</button>
						</h2>
						<div
							class="faq-item__panel"
							id="<?php echo esc_attr( $panel_id ); ?>"
							role="region"
							aria-labelledby="<?php echo esc_attr( $btn_id ); ?>"
							hidden
						>
							<div class="faq-item__content">
								<?php the_content(); ?>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p>No FAQs found.</p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
