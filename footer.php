	</main><!-- #content -->
	<footer class="bg-slate-800 text-slate-300 mt-auto">
		<div class="container mx-auto px-6 py-12">
			<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 text-center md:text-left">
				<?php for ( $innovlatuque_column = 1; $innovlatuque_column <= 4; $innovlatuque_column++ ) : ?>
					<?php if ( is_active_sidebar( 'footer-' . $innovlatuque_column ) ) : ?>
						<div class="footer-widget-area mb-10">
							<?php dynamic_sidebar( 'footer-' . $innovlatuque_column ); ?>
						</div>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
			<div class="text-center text-slate-300">
				<button id="dark-mode-toggle" type="button" hidden aria-pressed="false" class="mb-6 px-4 py-2 border rounded-lg text-white" data-lang="darkMode"><?php esc_html_e( 'Mode sombre', 'innovlatuquetheme' ); ?></button>
				<p class="text-sm"><span data-lang="creationCredit"><?php esc_html_e( 'Une création de', 'innovlatuquetheme' ); ?></span> <a href="https://pxlbase.com" target="_blank" rel="noopener noreferrer" class="font-semibold text-emerald-400 hover:underline">Pierre-Alexandre</a></p>
				<p class="mt-2">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <span data-lang="footerRights"><?php esc_html_e( 'Tous droits réservés.', 'innovlatuquetheme' ); ?></span></p>
			</div>
		</div>
	</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
