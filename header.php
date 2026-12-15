<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200' ); ?>>
<?php wp_body_open(); ?>
<div id="page" class="min-h-screen flex flex-col">
	<a href="#content" class="sr-only focus:not-sr-only"><?php esc_html_e( 'Aller au contenu', 'innovlatuquetheme' ); ?></a>
	<header class="site-header bg-white/95 dark:bg-slate-900/95 sticky top-0 z-50 shadow-sm">
		<div class="container mx-auto px-4 flex justify-between items-center min-h-20 gap-3">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-1 sm:gap-3">
					<svg class="h-10 w-10" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M50 95 C 60 75, 40 55, 50 35" class="stroke-sky-500 dark:stroke-sky-400" stroke-width="5" fill="none" stroke-linecap="round"/><path d="M50 45 L 20 60" class="stroke-emerald-600 dark:stroke-emerald-400" stroke-width="3" stroke-linecap="round"/><path d="M50 45 L 80 60" class="stroke-emerald-600 dark:stroke-emerald-400" stroke-width="3" stroke-linecap="round"/><circle cx="20" cy="60" r="3" class="fill-emerald-700 dark:fill-emerald-500"/><circle cx="80" cy="60" r="3" class="fill-emerald-700 dark:fill-emerald-500"/><path d="M50 60 L 30 70" class="stroke-emerald-600 dark:stroke-emerald-400" stroke-width="3" stroke-linecap="round"/><path d="M50 60 L 70 70" class="stroke-emerald-600 dark:stroke-emerald-400" stroke-width="3" stroke-linecap="round"/><circle cx="30" cy="70" r="3" class="fill-emerald-700 dark:fill-emerald-500"/><circle cx="70" cy="70" r="3" class="fill-emerald-700 dark:fill-emerald-500"/><path d="M50 75 L 40 82" class="stroke-emerald-600 dark:stroke-emerald-400" stroke-width="3" stroke-linecap="round"/><path d="M50 75 L 60 82" class="stroke-emerald-600 dark:stroke-emerald-400" stroke-width="3" stroke-linecap="round"/><circle cx="40" cy="82" r="3" class="fill-emerald-700 dark:fill-emerald-500"/><circle cx="60" cy="82" r="3" class="fill-emerald-700 dark:fill-emerald-500"/><circle cx="50" cy="35" r="5" class="fill-lime-400 dark:fill-lime-300"/></svg>
					<span class="text-lg sm:text-2xl font-bold text-slate-900 dark:text-white">Innov<span class="text-emerald-700 dark:text-emerald-400">LaTuque</span>.ca</span>
				</a>
			<?php endif; ?>
			<nav class="primary-menu flex items-center gap-6">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'flex items-center flex-wrap gap-6',
						'fallback_cb'    => false,
					)
				);
				?>
				<button id="lang-switcher-desktop" hidden class="font-semibold" data-lang-switcher>EN</button>
			</nav>
			<button id="mobile-menu-button" hidden type="button" aria-controls="mobile-menu-panel" aria-expanded="false" class="md:hidden p-2 font-semibold" data-lang="menuTitle"><?php esc_html_e( 'Menu', 'innovlatuquetheme' ); ?></button>
		</div>
	</header>
	<dialog id="mobile-menu-panel" aria-labelledby="mobile-menu-title" class="ml-auto mr-0 my-0 w-full max-w-xs h-full max-h-full p-6 bg-white dark:bg-slate-800 text-slate-900 dark:text-white">
		<div class="flex justify-between items-center mb-8">
			<h2 id="mobile-menu-title" class="text-xl font-bold" data-lang="menuTitle"><?php esc_html_e( 'Menu', 'innovlatuquetheme' ); ?></h2>
			<form method="dialog"><button class="p-2" data-lang="close"><?php esc_html_e( 'Fermer', 'innovlatuquetheme' ); ?></button></form>
		</div>
		<nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'flex flex-col gap-4',
					'fallback_cb'    => false,
					'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				)
			);
			?>
			<button id="lang-switcher-mobile" class="mt-4 px-4 py-2 rounded-lg bg-slate-100 dark:bg-slate-700" data-lang-switcher>EN</button>
		</nav>
	</dialog>
	<main id="content" class="site-content flex-grow">
