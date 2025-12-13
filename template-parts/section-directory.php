<?php
/**
 * Template part: Section Directory
 * Displays a directory of local businesses and organizations
 * 
 * @package InnovLaTuque_Thème
 */
?>

<section id="directory" class="py-16 md:py-24 bg-white dark:bg-slate-900">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 aos-animate">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4" data-lang="directoryTitle">
                <?php esc_html_e( 'Répertoire des entreprises', 'innovlatuquetheme' ); ?>
            </h2>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto" data-lang="directorySubtitle">
                <?php esc_html_e( 'Découvrez les entreprises et organisations qui dynamisent notre région', 'innovlatuquetheme' ); ?>
            </p>
        </div>

        <?php
        // Query for organisations
        $organisations_query = new WP_Query([
            'post_type'      => 'organisation',
            'posts_per_page' => 6,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);

        if ( $organisations_query->have_posts() ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while ( $organisations_query->have_posts() ) : $organisations_query->the_post(); ?>
                    <article class="aos-animate bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php echo esc_url( get_permalink() ); ?>" class="block">
                                <?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-full h-48 object-cover' ] ); ?>
                            </a>
                        <?php else : ?>
                            <div class="w-full h-48 bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2">
                                <a href="<?php echo esc_url( get_permalink() ); ?>" class="text-slate-900 dark:text-white hover:text-emerald-600 dark:hover:text-emerald-500 transition">
                                    <?php echo esc_html( get_the_title() ); ?>
                                </a>
                            </h3>
                            <div class="text-slate-600 dark:text-slate-400 mb-4">
                                <?php echo esc_html( wp_trim_words( get_the_excerpt(), 15, '...' ) ); ?>
                            </div>
                            <a href="<?php echo esc_url( get_permalink() ); ?>" class="inline-flex items-center text-emerald-600 dark:text-emerald-500 font-semibold hover:underline">
                                <?php esc_html_e( 'En savoir plus', 'innovlatuquetheme' ); ?>
                                <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="text-center mt-12 aos-animate">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'organisation' ) ); ?>" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-3 rounded-lg transition duration-300 shadow-lg">
                    <?php esc_html_e( 'Voir toutes les organisations', 'innovlatuquetheme' ); ?>
                </a>
            </div>
        <?php else : ?>
            <div class="text-center py-12 aos-animate">
                <p class="text-slate-600 dark:text-slate-400 text-lg">
                    <?php esc_html_e( 'Aucune organisation trouvée pour le moment.', 'innovlatuquetheme' ); ?>
                </p>
            </div>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </div>
</section>
