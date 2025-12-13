<?php // --- Fichier: template-parts/section-features.php --- ?>
<section id="features" class="py-20 bg-white dark:bg-slate-900">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 aos-animate">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white" data-lang="featuredTitle">
                <?php esc_html_e( 'À la une', 'innovlatuquetheme' ); ?>
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400" data-lang="featuredSubtitle">
                <?php esc_html_e( 'Les dernières nouvelles de notre écosystème.', 'innovlatuquetheme' ); ?>
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="aos-animate bg-slate-50 dark:bg-slate-800 rounded-xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                <img src="<?php echo esc_url( 'https://placehold.co/600x400/0d9488/ffffff?text=Startup' ); ?>" alt="<?php esc_attr_e( 'Image d\'une startup', 'innovlatuquetheme' ); ?>" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span class="text-sm font-semibold text-teal-600 dark:text-teal-400 bg-teal-100 dark:bg-teal-900/30 px-2 py-1 rounded-full" data-lang="tagStartup">
                        <?php esc_html_e( 'STARTUP', 'innovlatuquetheme' ); ?>
                    </span>
                    <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">
                        <?php esc_html_e( 'Forêt IA', 'innovlatuquetheme' ); ?>
                    </h3>
                    <p class="mt-2 text-slate-600 dark:text-slate-400" data-lang="featuredItem1Desc">
                        <?php esc_html_e( 'Une jeune pousse qui utilise l\'intelligence artificielle pour optimiser la gestion forestière durable.', 'innovlatuquetheme' ); ?>
                    </p>
                </div>
            </div>
            <div class="aos-animate bg-slate-50 dark:bg-slate-800 rounded-xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group" style="transition-delay: 100ms;">
                <img src="<?php echo esc_url( 'https://placehold.co/600x400/10b981/ffffff?text=Projet' ); ?>" alt="<?php esc_attr_e( 'Image d\'un projet', 'innovlatuquetheme' ); ?>" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span class="text-sm font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-100 dark:bg-emerald-900/30 px-2 py-1 rounded-full" data-lang="tagCommunity">
                        <?php esc_html_e( 'PROJET COMMUNAUTAIRE', 'innovlatuquetheme' ); ?>
                    </span>
                    <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">
                        <?php esc_html_e( 'La Tuque Connectée', 'innovlatuquetheme' ); ?>
                    </h3>
                    <p class="mt-2 text-slate-600 dark:text-slate-400" data-lang="featuredItem2Desc">
                        <?php esc_html_e( 'Déploiement d\'un réseau de capteurs pour mesurer la qualité de l\'air en temps réel au centre-ville.', 'innovlatuquetheme' ); ?>
                    </p>
                </div>
            </div>
            <div class="aos-animate bg-slate-50 dark:bg-slate-800 rounded-xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group" style="transition-delay: 200ms;">
                <img src="<?php echo esc_url( 'https://placehold.co/600x400/f59e0b/ffffff?text=Événement' ); ?>" alt="<?php esc_attr_e( 'Image d\'un événement', 'innovlatuquetheme' ); ?>" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span class="text-sm font-semibold text-amber-600 dark:text-amber-400 bg-amber-100 dark:bg-amber-900/30 px-2 py-1 rounded-full" data-lang="tagEvent">
                        <?php esc_html_e( 'ÉVÉNEMENT', 'innovlatuquetheme' ); ?>
                    </span>
                    <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-white" data-lang="featuredItem3Title">
                        <?php esc_html_e( 'Sommet de l\'Innovation', 'innovlatuquetheme' ); ?>
                    </h3>
                    <p class="mt-2 text-slate-600 dark:text-slate-400" data-lang="featuredItem3Desc">
                        <?php esc_html_e( 'Rejoignez-nous le mois prochain pour une journée de conférences et de réseautage avec les leaders locaux.', 'innovlatuquetheme' ); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>