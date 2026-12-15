<?php
/**
 * Parcourir une seule fois la requête principale, articles épinglés compris.
 *
 * @package InnovLaTuque
 */
?>
<div id="features" class="site-width news">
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
		<section id="featured-posts-carousel" aria-labelledby="featured-title">
			<div class="section-heading">
				<h2 id="featured-title" data-lang="featuredTitle"><?php esc_html_e( 'À la une', 'innovlatuquetheme' ); ?></h2>
				<div id="featured-controls" hidden>
					<button type="button" class="icon-button" aria-controls="stories" aria-label="<?php esc_attr_e( 'Précédent', 'innovlatuquetheme' ); ?>" data-label="previous">
						<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
					</button>
					<button type="button" class="icon-button" aria-controls="stories" aria-label="<?php esc_attr_e( 'Suivant', 'innovlatuquetheme' ); ?>" data-label="next">
						<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>
					</button>
				</div>
			</div>
			<div id="stories" class="featured-posts scroll-smooth">
				<?php
				// Un appel supplémentaire à have_posts() en fin de boucle la rembobine.
				$innovlatuque_count = min( 4, $GLOBALS['wp_query']->post_count );
				for ( $innovlatuque_slide = 0; $innovlatuque_slide < $innovlatuque_count; $innovlatuque_slide++ ) {
					the_post();
					get_template_part( 'template-parts/card', null, array( 'featured' => true ) );
				}
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<?php if ( is_home() && ! is_paged() ) : ?>
			<h2 class="more-title" data-lang="morePosts"><?php esc_html_e( 'Autres articles', 'innovlatuquetheme' ); ?></h2>
		<?php endif; ?>
		<div class="story-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/card', null, array( 'featured' => is_home() && ! is_paged() ) );
			}
			?>
		</div>
	<?php endif; ?>
	<?php the_posts_pagination(); ?>
</div>
