<?php
/**
 * Générateur d'idées.
 *
 * @package InnovLaTuque
 */
?>
<section id="idea-generator" hidden class="py-16 bg-slate-100 dark:bg-slate-800">
	<div class="container mx-auto px-6">
		<div class="text-center mb-8">
			<h2 class="text-3xl md:text-4xl font-bold" data-lang="ideaGenTitle"><?php esc_html_e( 'Boîte à idées', 'innovlatuquetheme' ); ?></h2>
			<p class="mt-4 text-lg max-w-3xl mx-auto" data-lang="ideaGenSubtitle"><?php esc_html_e( 'Entrez un secteur pour obtenir trois idées de projets pour La Tuque.', 'innovlatuquetheme' ); ?></p>
		</div>
		<form id="ideas-form" class="max-w-3xl mx-auto bg-white dark:bg-slate-900 p-6 rounded-xl shadow-lg">
			<label for="idea-keywords" class="font-medium" data-lang="keywords"><?php esc_html_e( 'Mots-clés', 'innovlatuquetheme' ); ?></label>
			<p class="my-3 text-sm" data-lang="privacy"><?php esc_html_e( 'Votre texte sera envoyé à Google Gemini. Évitez les renseignements confidentiels.', 'innovlatuquetheme' ); ?></p>
			<div class="flex flex-col sm:flex-row gap-4">
				<input type="text" id="idea-keywords" required maxlength="2000" class="w-full min-w-0 px-4 py-3 border rounded-lg dark:bg-slate-800">
				<button type="submit" id="generate-ideas-btn" class="bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-800 shrink-0 disabled:opacity-60" data-lang="ideaGenBtn"><?php esc_html_e( 'Générer des idées', 'innovlatuquetheme' ); ?></button>
			</div>
			<div id="idea-results" class="mt-4 whitespace-pre-wrap" role="status"></div>
		</form>
	</div>
</section>
