<?php
/**
 * The template for displaying search results
 *
 * @package InnovLaTuque_Thème
 */

get_header();
?>

<div class="container mx-auto px-6 py-12">
    <header class="page-header mb-12 text-center aos-animate">
        <h1 class="text-4xl font-bold text-slate-900 dark:text-white mb-4">
            <?php
            printf(
                /* translators: %s: search query */
                esc_html__( 'Résultats de recherche pour: %s', 'innovlatuquetheme' ),
                '<span class="text-emerald-600 dark:text-emerald-500">' . esc_html( get_search_query() ) . '</span>'
            );
            ?>
        </h1>
        
        <?php if ( have_posts() ) : ?>
            <p class="text-lg text-slate-600 dark:text-slate-400">
                <?php
                global $wp_query;
                printf(
                    /* translators: %s: number of results */
                    esc_html( _n( '%s résultat trouvé', '%s résultats trouvés', $wp_query->found_posts, 'innovlatuquetheme' ) ),
                    '<strong>' . number_format_i18n( $wp_query->found_posts ) . '</strong>'
                );
                ?>
            </p>
        <?php endif; ?>
    </header>

    <?php if ( have_posts() ) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'aos-animate bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl dark:hover:shadow-emerald-900/50 transition-shadow duration-300' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php echo esc_url( get_permalink() ); ?>" class="block">
                            <div class="overflow-hidden">
                                <?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-full h-48 object-cover hover:scale-105 transition-transform duration-300' ] ); ?>
                            </div>
                        </a>
                    <?php endif; ?>
                    
                    <div class="p-6">
                        <div class="text-sm text-slate-500 dark:text-slate-400 mb-2">
                            <span class="inline-block px-2 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded text-xs font-medium">
                                <?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?>
                            </span>
                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="ml-2">
                                <?php echo esc_html( get_the_date() ); ?>
                            </time>
                        </div>
                        
                        <h2 class="entry-title text-xl font-bold mb-2">
                            <a href="<?php echo esc_url( get_permalink() ); ?>" class="text-slate-900 dark:text-white hover:text-emerald-600 dark:hover:text-emerald-500 transition">
                                <?php echo esc_html( get_the_title() ); ?>
                            </a>
                        </h2>
                        
                        <div class="entry-summary text-slate-600 dark:text-slate-400 mb-4">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <a href="<?php echo esc_url( get_permalink() ); ?>" class="inline-flex items-center text-emerald-600 dark:text-emerald-500 font-semibold hover:underline">
                            <?php esc_html_e( 'Lire la suite', 'innovlatuquetheme' ); ?>
                            <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <?php the_posts_pagination( [
            'mid_size'  => 2,
            'prev_text' => __( '&larr; Précédent', 'innovlatuquetheme' ),
            'next_text' => __( 'Suivant &rarr;', 'innovlatuquetheme' ),
        ] ); ?>

    <?php else : ?>
        <div class="max-w-2xl mx-auto text-center py-12 aos-animate">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-100 dark:bg-slate-800 mb-6">
                <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">
                <?php esc_html_e( 'Aucun résultat trouvé', 'innovlatuquetheme' ); ?>
            </h2>
            
            <p class="text-lg text-slate-600 dark:text-slate-400 mb-8">
                <?php esc_html_e( 'Désolé, aucun contenu ne correspond à votre recherche. Veuillez essayer avec d\'autres mots-clés.', 'innovlatuquetheme' ); ?>
            </p>

            <!-- Search Form -->
            <form role="search" method="get" class="relative max-w-md mx-auto mb-8" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <label for="search-page-search" class="sr-only"><?php esc_html_e( 'Rechercher:', 'innovlatuquetheme' ); ?></label>
                <input 
                    type="search" 
                    id="search-page-search"
                    name="s" 
                    class="w-full px-6 py-4 pr-12 rounded-lg border-2 border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-400 focus:outline-none"
                    placeholder="<?php esc_attr_e( 'Nouvelle recherche...', 'innovlatuquetheme' ); ?>"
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

            <a 
                href="<?php echo esc_url( home_url( '/' ) ); ?>" 
                class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-3 rounded-lg transition duration-300 shadow-lg"
            >
                <?php esc_html_e( 'Retour à l\'accueil', 'innovlatuquetheme' ); ?>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php
get_footer();
