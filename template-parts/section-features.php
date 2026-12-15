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
<section id="features" class="container mx-auto px-6 py-16">
	<h2 class="text-center text-3xl md:text-4xl font-bold mb-10" data-lang="featuredTitle"><?php esc_html_e( 'À la une', 'innovlatuquetheme' ); ?></h2>
	<?php if ( $innovlatuque_news->have_posts() ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			while ( $innovlatuque_news->have_posts() ) {
				$innovlatuque_news->the_post();
				get_template_part( 'template-parts/card' );
			}
			wp_reset_postdata();
			?>
		</div>
	<?php else : ?>
		<p class="text-center" data-lang="noPosts"><?php esc_html_e( 'Aucun article pour le moment.', 'innovlatuquetheme' ); ?></p>
	<?php endif; ?>
</section>
