<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="sr-only" data-lang="find"><?php esc_html_e( 'Rechercher', 'innovlatuquetheme' ); ?></span>
		<input class="search-field" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" required>
	</label>
	<button type="submit" class="action" data-lang="find"><?php esc_html_e( 'Rechercher', 'innovlatuquetheme' ); ?></button>
</form>
