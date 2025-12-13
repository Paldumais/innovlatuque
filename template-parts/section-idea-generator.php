<?php // --- Fichier: template-parts/section-idea-generator.php --- ?>
<section id="idea-generator" class="py-20 bg-slate-100 dark:bg-slate-800">
    <div class="container mx-auto px-6 aos-animate">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">
                <span data-lang="ideaGenTitle"><?php esc_html_e( 'Boîte à Idées', 'innovlatuquetheme' ); ?></span> 
                <span class="text-emerald-600 dark:text-emerald-500" data-lang="ideaGenTitleHighlight"><?php esc_html_e( 'Innovantes', 'innovlatuquetheme' ); ?></span> ✨
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400 max-w-3xl mx-auto" data-lang="ideaGenSubtitle">
                <?php esc_html_e( 'En panne d\'inspiration ? Entrez un secteur et laissez notre IA vous proposer des concepts de projets pour La Tuque.', 'innovlatuquetheme' ); ?>
            </p>
        </div>
        <div class="max-w-3xl mx-auto bg-white dark:bg-slate-900 p-8 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700">
            <div class="flex flex-col sm:flex-row gap-4">
                <label for="idea-keywords" class="sr-only"><?php esc_html_e( 'Mots-clés pour générer des idées', 'innovlatuquetheme' ); ?></label>
                <input 
                    type="text" 
                    id="idea-keywords" 
                    placeholder="<?php esc_attr_e( 'Ex: Tourisme durable...', 'innovlatuquetheme' ); ?>" 
                    data-lang-placeholder="ideaGenPlaceholder" 
                    class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white rounded-lg focus:ring-2 focus:ring-emerald-500 focus:outline-none transition"
                    aria-describedby="idea-gen-desc"
                >
                <button 
                    id="generate-ideas-btn" 
                    class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition duration-300 shadow w-full sm:w-auto flex items-center justify-center shrink-0"
                    aria-label="<?php esc_attr_e( 'Générer des idées de projets', 'innovlatuquetheme' ); ?>"
                >
                    <span class="btn-text" data-lang="ideaGenBtn">
                        <?php esc_html_e( 'Générer des idées', 'innovlatuquetheme' ); ?>
                    </span>
                    <svg id="loading-spinner-ideas" class="animate-spin ml-2 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
            <div 
                id="idea-results" 
                class="mt-8 space-y-4"
                role="region"
                aria-live="polite"
                aria-atomic="true"
            ></div>
        </div>
    </div>
</section>