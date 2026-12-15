<?php
/**
 * Aperçu d'un article.
 *
 * @package InnovLaTuque
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
	<?php endif; ?>
	<div class="p-6">
		<time class="text-sm text-slate-600 dark:text-slate-300" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<h2 class="entry-title text-xl font-bold my-2">
			<a href="<?php the_permalink(); ?>" class="hover:underline"><?php echo esc_html( get_the_title() ?: __( 'Sans titre', 'innovlatuquetheme' ) ); ?></a>
		</h2>
		<div class="entry-summary text-slate-600 dark:text-slate-300"><?php the_excerpt(); ?></div>
		<a href="<?php the_permalink(); ?>" class="mt-4 inline-block text-emerald-700 dark:text-emerald-400 font-semibold hover:underline" data-lang="learnMore"><?php esc_html_e( 'Lire la suite →', 'innovlatuquetheme' ); ?></a>
	</div>
</article>
