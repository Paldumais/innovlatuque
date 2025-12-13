<?php // --- Fichier: template-parts/section-hero.php --- ?>
<section id="hero" class="hero-bg py-24 sm:py-32">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 leading-tight" data-lang="heroTitle">
            <?php esc_html_e( 'Le Cœur Innovant de la', 'innovlatuquetheme' ); ?> <span class="text-emerald-600"><?php esc_html_e( 'Haute-Mauricie', 'innovlatuquetheme' ); ?></span>
        </h1>
        <p class="mt-6 text-lg md:text-xl text-slate-700 max-w-3xl mx-auto" data-lang="heroSubtitle">
            <?php esc_html_e( 'Découvrez les entreprises, les projets et les talents qui façonnent l\'avenir de La Tuque et de sa région.', 'innovlatuquetheme' ); ?>
        </p>
        <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">
            <a href="#features" class="bg-emerald-600 text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-emerald-700 transition duration-300 shadow-lg w-full sm:w-auto" data-lang="heroBtnExplore">
                <?php esc_html_e( 'Explorer les projets', 'innovlatuquetheme' ); ?>
            </a>
            <button class="js-open-modal bg-white text-slate-700 px-8 py-3 rounded-lg text-lg font-semibold hover:bg-slate-100 transition duration-300 ring-1 ring-slate-200 w-full sm:w-auto" data-lang="navSubmitProject" aria-label="<?php esc_attr_e( 'Proposer un projet', 'innovlatuquetheme' ); ?>">
                <?php esc_html_e( 'Proposer un projet', 'innovlatuquetheme' ); ?>
            </button>
        </div>
    </div>
</section>