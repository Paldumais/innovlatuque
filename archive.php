<?php
/**
* Le gabarit pour afficher les pages d'archives.
*
* @package InnovLaTuque_Thème
*/

get_header(); ?>

<div class="container mx-auto px-6 py-12">
	<header class="page-header mb-12">
		<?php
		the_archive_title( '<h1 class="text-4xl font-bold text-slate-900 dark:text-white">', '</h1>' );
		the_archive_description( '<div class="archive-description mt-4 text-lg text-slate-600 dark:text-slate-400">', '</div>' );
		?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card' );
			}
			?>
		</div>
		<div class="mt-12">
			<?php the_posts_pagination( [ 'mid_size' => 2, 'prev_text' => '&larr;', 'next_text' => '&rarr;' ] ); ?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'Désolé, aucun article ne correspond à vos critères.', 'innovlatuquetheme' ); ?></p>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
