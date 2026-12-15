<?php
/**
 * Aide à la rédaction, sans envoi de projet à un destinataire.
 *
 * @package InnovLaTuque
 */
?>
<dialog id="project-modal" aria-labelledby="modal-title" class="site-dialog">
	<div class="flex justify-between items-center gap-2">
		<h2 id="modal-title" class="text-2xl font-bold" data-lang="modalTitle"><?php esc_html_e( 'Améliorer un brouillon', 'innovlatuquetheme' ); ?></h2>
		<?php get_template_part( 'template-parts/close' ); ?>
	</div>
	<p class="mt-2" data-lang="modalSubtitle"><?php esc_html_e( 'Copiez le résultat pour le conserver. Aucun projet ne sera publié ni soumis.', 'innovlatuquetheme' ); ?></p>
	<form id="improve-form" class="mt-6">
		<label for="project-idea-input" class="font-medium" data-lang="modalIdeaLabel"><?php esc_html_e( 'Votre idée de projet', 'innovlatuquetheme' ); ?></label>
		<textarea id="project-idea-input" autofocus required maxlength="2000" rows="4" class="mt-2 p-3 block w-full rounded-md border dark:bg-slate-900"></textarea>
		<p class="my-3 text-sm" data-lang="privacy"><?php esc_html_e( 'Votre texte sera envoyé à Google Gemini. Évitez les renseignements confidentiels.', 'innovlatuquetheme' ); ?></p>
		<button type="submit" id="improve-desc-btn" class="action" data-lang="modalImproveBtn"><?php esc_html_e( 'Améliorer ma description', 'innovlatuquetheme' ); ?></button>
		<div id="project-idea-output" class="mt-4 whitespace-pre-wrap" role="status"></div>
	</form>
</dialog>
