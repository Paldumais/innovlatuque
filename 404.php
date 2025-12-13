<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package InnovLaTuque_Thème
 */

get_header();
?>

<div class="container mx-auto px-6 py-24">
    <div class="max-w-2xl mx-auto text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-emerald-100 dark:bg-emerald-900/30 mb-8">
                <svg class="w-12 h-12 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            
            <h1 class="text-6xl md:text-8xl font-extrabold text-slate-900 dark:text-white mb-4">
                <?php esc_html_e( '404', 'innovlatuquetheme' ); ?>
            </h1>
            
            <h2 class="text-2xl md:text-3xl font-bold text-slate-700 dark:text-slate-300 mb-4">
                <?php esc_html_e( 'Page introuvable', 'innovlatuquetheme' ); ?>
            </h2>
            
            <p class="text-lg text-slate-600 dark:text-slate-400 mb-8">
                <?php esc_html_e( 'Désolé, la page que vous recherchez n\'existe pas ou a été déplacée.', 'innovlatuquetheme' ); ?>
            </p>
        </div>

        <!-- Search Form -->
        <div class="mb-8">
            <form role="search" method="get" class="relative max-w-md mx-auto" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <label for="404-search" class="sr-only"><?php esc_html_e( 'Rechercher:', 'innovlatuquetheme' ); ?></label>
                <input 
                    type="search" 
                    id="404-search"
                    name="s" 
                    class="w-full px-6 py-4 pr-12 rounded-lg border-2 border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-400 focus:outline-none"
                    placeholder="<?php esc_attr_e( 'Rechercher sur le site...', 'innovlatuquetheme' ); ?>"
                    value="<?php echo esc_attr( get_search_query() ); ?>"
                >
                <button 
                    type="submit" 
                    class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400"
                    aria-label="<?php esc_attr_e( 'Rechercher', 'innovlatuquetheme' ); ?>"
                >
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a 
                href="<?php echo esc_url( home_url( '/' ) ); ?>" 
                class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-3 rounded-lg transition duration-300 shadow-lg"
            >
                <?php esc_html_e( 'Retour à l\'accueil', 'innovlatuquetheme' ); ?>
            </a>
            
            <?php if ( get_option( 'page_for_posts' ) ) : ?>
                <a 
                    href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" 
                    class="inline-block bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold px-8 py-3 rounded-lg border-2 border-slate-300 dark:border-slate-600 hover:border-emerald-500 dark:hover:border-emerald-400 transition duration-300"
                >
                    <?php esc_html_e( 'Voir le blogue', 'innovlatuquetheme' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
get_footer();
