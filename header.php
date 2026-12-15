<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="min-h-screen flex flex-col">
	<a href="#content" class="skip-link sr-only focus:not-sr-only" data-lang="skip"><?php esc_html_e( 'Aller au contenu', 'innovlatuquetheme' ); ?></a>
	<header class="site-header sticky top-0 z-50">
		<div class="site-width masthead">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wordmark">
					<svg viewBox="0 0 48 46" width="44" height="42" fill="currentColor" aria-hidden="true">
						<circle cx="34" cy="11" r="8" fill="#f49b43"/>
						<path d="M0 33 18 2l14 24-7-2-7-12L6 33zm9 0 9-16 4 7-4 2-4 7z"/>
						<path d="M4 38c8-12 23-15 42-6-15-3-25-2-36 8zM14 42c12-11 23-9 32-6-11 0-16 1-24 8z" class="brand-accent"/>
						<path d="m28 23 6-8 12 15-7-3-5-6-2 3z"/>
					</svg>
					<span>Innov<span class="brand-accent">LaTuque</span>.ca</span>
				</a>
			<?php endif; ?>
			<div id="menu-slot">
				<nav id="primary-menu" aria-label="<?php esc_attr_e( 'Menu principal', 'innovlatuquetheme' ); ?>" data-label="primary">
					<?php if ( has_nav_menu( 'primary' ) ) : ?>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'fallback_cb'    => false,
							)
						);
						?>
					<?php else : ?>
						<ul class="menu">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo is_front_page() && ! is_paged() ? 'aria-current="page"' : ''; ?> data-lang="home"><?php esc_html_e( 'Accueil', 'innovlatuquetheme' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#features' ) ); ?>" data-lang="featuredTitle"><?php esc_html_e( 'À la une', 'innovlatuquetheme' ); ?></a></li>
							<?php if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_for_posts' ) ) : ?>
								<li><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" data-lang="allPostsTitle"><?php esc_html_e( 'Articles', 'innovlatuquetheme' ); ?></a></li>
							<?php endif; ?>
						</ul>
					<?php endif; ?>
				</nav>
			</div>
			<div class="header-actions">
				<button hidden type="button" class="icon-button" id="search-toggle" data-label="find" aria-label="<?php esc_attr_e( 'Rechercher', 'innovlatuquetheme' ); ?>" aria-haspopup="dialog" aria-controls="search-panel">
					<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/></svg>
				</button>
				<button id="dark-mode-toggle" hidden type="button" aria-pressed="false" class="icon-button" data-label="darkMode" aria-label="<?php esc_attr_e( 'Mode sombre', 'innovlatuquetheme' ); ?>">
					<svg class="icon dark:hidden" aria-hidden="true" viewBox="0 0 24 24"><path d="M21 14A9 9 0 0 1 10 3a9 9 0 1 0 11 11z"/></svg>
					<svg class="icon hidden dark:block" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M19 5l-1.5 1.5m-11 11L5 19"/></svg>
				</button>
				<button hidden type="button" class="language-button" data-lang-switcher>EN</button>
				<button id="mobile-menu-button" hidden type="button" aria-controls="mobile-menu-panel" aria-haspopup="dialog" aria-expanded="false" class="icon-button" data-label="menuTitle" aria-label="<?php esc_attr_e( 'Menu', 'innovlatuquetheme' ); ?>">
					<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
				</button>
			</div>
		</div>
	</header>
	<dialog id="mobile-menu-panel" aria-labelledby="mobile-menu-title" class="site-dialog">
		<div class="flex justify-between items-center mb-6">
			<h2 id="mobile-menu-title" class="text-xl font-bold" data-lang="menuTitle"><?php esc_html_e( 'Menu', 'innovlatuquetheme' ); ?></h2>
			<?php get_template_part( 'template-parts/close' ); ?>
		</div>
	</dialog>
	<dialog id="search-panel" class="site-dialog" aria-labelledby="search-title">
		<div class="flex justify-between items-center mb-6">
			<h2 id="search-title" class="text-2xl font-bold" data-lang="find"><?php esc_html_e( 'Rechercher', 'innovlatuquetheme' ); ?></h2>
			<?php get_template_part( 'template-parts/close' ); ?>
		</div>
		<?php get_search_form(); ?>
	</dialog>
	<main id="content" class="site-content flex-grow" tabindex="-1">
