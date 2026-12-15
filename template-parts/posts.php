<?php
/**
 * Parcourir une seule fois la requête principale, articles épinglés compris.
 *
 * @package InnovLaTuque
 */
?>
<div id="features" class="container mx-auto px-6 py-12">
	<?php if ( is_404() ) : ?>
		<h1 class="text-4xl font-bold mb-8" data-lang="notFound"><?php esc_html_e( 'Page introuvable', 'innovlatuquetheme' ); ?></h1>
		<?php get_search_form(); ?>
	<?php elseif ( is_search() ) : ?>
		<h1 class="text-4xl font-bold mb-8"><span data-lang="search"><?php esc_html_e( 'Résultats de recherche', 'innovlatuquetheme' ); ?></span> — <?php echo esc_html( get_search_query( false ) ); ?></h1>
	<?php elseif ( ! is_front_page() || is_paged() ) : ?>
		<h1 class="text-4xl font-bold mb-8" data-lang="allPostsTitle"><?php esc_html_e( 'Articles', 'innovlatuquetheme' ); ?></h1>
	<?php endif; ?>

	<?php if ( ! is_404() && ! have_posts() ) : ?>
		<p data-lang="noPosts"><?php esc_html_e( 'Aucun article pour le moment.', 'innovlatuquetheme' ); ?></p>
	<?php endif; ?>

	<?php if ( is_home() && ! is_paged() && have_posts() ) : ?>
		<section id="featured-posts-carousel" class="mb-12">
			<div class="flex flex-wrap gap-4 items-center justify-between mb-6">
				<h2 class="text-3xl font-bold" data-lang="featuredTitle"><?php esc_html_e( 'À la une', 'innovlatuquetheme' ); ?></h2>
				<div id="featured-controls" hidden>
					<button type="button" class="border rounded-lg px-4 py-2 disabled:opacity-50" data-lang="previous"><?php esc_html_e( 'Précédent', 'innovlatuquetheme' ); ?></button>
					<button type="button" class="border rounded-lg px-4 py-2 disabled:opacity-50" data-lang="next"><?php esc_html_e( 'Suivant', 'innovlatuquetheme' ); ?></button>
				</div>
			</div>
			<div class="featured-posts scroll-smooth">
				<?php
				// Un appel supplémentaire à have_posts() en fin de boucle la rembobine.
				$innovlatuque_count = min( 4, $GLOBALS['wp_query']->post_count );
				for ( $innovlatuque_slide = 0; $innovlatuque_slide < $innovlatuque_count; $innovlatuque_slide++ ) :
					the_post();
					?>
					<a href="<?php the_permalink(); ?>" class="block relative rounded-lg overflow-hidden bg-slate-800">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'class' => 'absolute inset-0 w-full h-full object-cover' ) ); ?>
						<?php endif; ?>
						<div class="relative flex flex-col justify-end min-h-72 p-6 bg-gradient-to-t from-black via-black/60 to-transparent">
							<h3 class="text-2xl font-bold text-white"><?php echo esc_html( get_the_title() ?: __( 'Sans titre', 'innovlatuquetheme' ) ); ?></h3>
							<p class="text-slate-100 mt-2"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15 ) ); ?></p>
						</div>
					</a>
				<?php endfor; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card' );
			}
			?>
		</div>
	<?php endif; ?>
	<?php the_posts_pagination(); ?>
</div>
