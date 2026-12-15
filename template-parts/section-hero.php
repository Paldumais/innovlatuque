<?php
/**
 * Bannière d'accueil.
 *
 * @package InnovLaTuque
 */
?>
<section id="hero" class="py-24 sm:py-32 bg-gradient-to-br from-slate-50 to-emerald-50 dark:from-slate-900 dark:to-emerald-950">
	<div class="container mx-auto px-6 text-center">
		<h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
			<span data-lang="heroTitle"><?php esc_html_e( 'Le cœur innovant de la', 'innovlatuquetheme' ); ?></span>
			<span class="text-emerald-700 dark:text-emerald-400">Haute-Mauricie</span>
		</h1>
		<p class="mt-6 text-lg md:text-xl max-w-3xl mx-auto" data-lang="heroSubtitle">
			<?php esc_html_e( 'Découvrez les entreprises, les projets et les talents qui façonnent l’avenir de La Tuque et de sa région.', 'innovlatuquetheme' ); ?>
		</p>
		<div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">
			<a href="#features" class="bg-emerald-700 text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-emerald-800 shadow-lg w-full sm:w-auto" data-lang="heroBtnExplore">
				<?php esc_html_e( 'À la une', 'innovlatuquetheme' ); ?>
			</a>
			<?php if ( innovlatuque_has_assistant() ) : ?>
				<button type="button" hidden class="js-open-modal bg-white text-slate-700 px-8 py-3 rounded-lg text-lg font-semibold hover:bg-slate-100 ring-1 ring-slate-200 w-full sm:w-auto" aria-haspopup="dialog" data-lang="navSubmitProject">
					<?php esc_html_e( 'Décrire un projet', 'innovlatuquetheme' ); ?>
				</button>
			<?php endif; ?>
		</div>
	</div>
</section>
