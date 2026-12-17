<?php
/**
 * Page d'accueil statique ou liste des derniers articles.
 *
 * @package InnovLaTuque
 */

get_header();

if ( ! is_paged() ) {
	get_template_part( 'template-parts/section-hero' );
}

if ( is_home() ) {
	get_template_part( 'template-parts/posts' );
} else {
	while ( have_posts() ) {
		the_post();
		?>
		<div class="entry-content site-width py-8 prose dark:prose-invert">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>
		<?php
	}
	get_template_part( 'template-parts/section-features' );
}

if ( ! is_paged() ) {
	get_template_part( 'template-parts/section-transport' );
}

if ( ! is_paged() && innovlatuque_has_assistant() ) {
	get_template_part( 'template-parts/section-idea-generator' );
	get_template_part( 'template-parts/modal-project' );
}

get_footer();
