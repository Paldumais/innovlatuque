<?php
/**
 * Actualités de la page statique.
 *
 * @package InnovLaTuque
 */

$innovlatuque_news = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<section id="features" class="site-width news">
	<h2 class="section-heading" data-lang="featuredTitle"><?php esc_html_e( 'À la une', 'innovlatuquetheme' ); ?></h2>
	<?php if ( $innovlatuque_news->have_posts() ) : ?>
		<div class="story-grid">
			<?php
			while ( $innovlatuque_news->have_posts() ) {
				$innovlatuque_news->the_post();
				get_template_part( 'template-parts/card', null, array( 'featured' => true ) );
			}
			wp_reset_postdata();
			?>
		</div>
	<?php else : ?>
		<p class="text-center" data-lang="noPosts"><?php esc_html_e( 'Aucun article pour le moment.', 'innovlatuquetheme' ); ?></p>
	<?php endif; ?>
</section>
