<?php
/**
 * Un lien par article. Les dimensions de la vignette sont réservées en CSS.
 *
 * @package InnovLaTuque
 */

$innovlatuque_categories = get_the_category();
$innovlatuque_featured   = ! empty( $args['featured'] );
$innovlatuque_title      = get_the_title() ?: __( 'Sans titre', 'innovlatuquetheme' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'story' ); ?>>
	<div class="story-art">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'medium_large',
				array(
					'alt'   => '',
					'sizes' => '(max-width: 679px) 92vw, (max-width: 999px) 45vw, (max-width: 1340px) 30vw, 392px',
				)
			);
		}
		?>
		<?php if ( $innovlatuque_categories ) : ?>
			<span class="category-label"><?php echo esc_html( $innovlatuque_categories[0]->name ); ?></span>
		<?php endif; ?>
	</div>
	<div class="story-text">
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<?php if ( $innovlatuque_featured ) : ?>
			<h3 class="entry-title">
		<?php else : ?>
			<h2 class="entry-title">
		<?php endif; ?>
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $innovlatuque_title ); ?></a>
		<?php echo $innovlatuque_featured ? '</h3>' : '</h2>'; ?>
		<p class="entry-summary"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		<span class="story-more" aria-hidden="true">
			<span data-lang="learnMore"><?php esc_html_e( 'Lire la suite', 'innovlatuquetheme' ); ?></span>
			<svg class="icon" viewBox="0 0 24 24"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>
		</span>
	</div>
</article>
