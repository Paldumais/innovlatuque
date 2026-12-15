<?php
/**
 * Bannière d'accueil.
 *
 * @package InnovLaTuque
 */
?>
<section id="hero" aria-labelledby="hero-title">
	<div class="landscape" aria-hidden="true"></div>
	<div class="site-width hero-inner">
		<p class="location">
			<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="2.7"/></svg>
			<span data-lang="location"><?php esc_html_e( 'La Tuque, Québec', 'innovlatuquetheme' ); ?></span>
		</p>
		<h1 id="hero-title">
			<span class="block" data-lang="heroTitle"><?php esc_html_e( 'Le cœur innovant', 'innovlatuquetheme' ); ?></span>
			<span data-lang="heroLink"><?php esc_html_e( 'de la', 'innovlatuquetheme' ); ?></span>
			<span class="brand-accent">Haute-Mauricie</span>
		</h1>
		<p class="hero-summary" data-lang="heroSubtitle">
			<?php esc_html_e( 'Découvrez les entreprises, les projets et les talents qui façonnent l’avenir de La Tuque et de sa région.', 'innovlatuquetheme' ); ?>
		</p>
		<div class="flex flex-wrap gap-3">
			<a href="#features" class="action">
				<span data-lang="heroBtnExplore"><?php esc_html_e( 'Explorer les actualités', 'innovlatuquetheme' ); ?></span>
				<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 4v16m-7-7 7 7 7-7"/></svg>
			</a>
			<?php if ( innovlatuque_has_assistant() ) : ?>
				<button type="button" hidden class="js-open-modal action secondary" aria-haspopup="dialog" aria-controls="project-modal" data-lang="navSubmitProject">
					<?php esc_html_e( 'Décrire un projet', 'innovlatuquetheme' ); ?>
				</button>
			<?php endif; ?>
		</div>
	</div>
</section>
