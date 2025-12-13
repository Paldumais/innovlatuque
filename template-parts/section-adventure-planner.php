<?php
/**
 * Template part: Section Adventure Planner
 * Interactive adventure planning tool for outdoor activities
 * 
 * @package InnovLaTuque_Thème
 */
?>

<section id="adventure-planner" class="py-16 md:py-24 bg-slate-50 dark:bg-slate-800">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12 aos-animate">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4" data-lang="adventurePlannerTitle">
                <?php esc_html_e( 'Planificateur d\'aventures', 'innovlatuquetheme' ); ?>
            </h2>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto" data-lang="adventurePlannerSubtitle">
                <?php esc_html_e( 'Sélectionnez vos activités préférées et créez votre aventure parfaite dans la Haute-Mauricie', 'innovlatuquetheme' ); ?>
            </p>
        </div>

        <div class="max-w-4xl mx-auto">
            <!-- Adventure Categories -->
            <div class="mb-8 aos-animate">
                <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4" data-lang="adventureCategories">
                    <?php esc_html_e( 'Choisissez vos activités:', 'innovlatuquetheme' ); ?>
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php
                    $activities = [
                        [
                            'id'    => 'hiking',
                            'label' => __( 'Randonnée', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />',
                        ],
                        [
                            'id'    => 'kayaking',
                            'label' => __( 'Kayak', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />',
                        ],
                        [
                            'id'    => 'fishing',
                            'label' => __( 'Pêche', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />',
                        ],
                        [
                            'id'    => 'camping',
                            'label' => __( 'Camping', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />',
                        ],
                        [
                            'id'    => 'biking',
                            'label' => __( 'Vélo', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />',
                        ],
                        [
                            'id'    => 'skiing',
                            'label' => __( 'Ski', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />',
                        ],
                        [
                            'id'    => 'wildlife',
                            'label' => __( 'Faune', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />',
                        ],
                        [
                            'id'    => 'photography',
                            'label' => __( 'Photographie', 'innovlatuquetheme' ),
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />',
                        ],
                    ];

                    foreach ( $activities as $activity ) : ?>
                        <div>
                            <input 
                                type="checkbox" 
                                id="adventure-<?php echo esc_attr( $activity['id'] ); ?>" 
                                class="adventure-checkbox sr-only" 
                                value="<?php echo esc_attr( $activity['id'] ); ?>"
                            >
                            <label 
                                for="adventure-<?php echo esc_attr( $activity['id'] ); ?>" 
                                class="flex flex-col items-center justify-center p-4 border-2 border-slate-300 dark:border-slate-600 rounded-lg cursor-pointer hover:border-emerald-500 dark:hover:border-emerald-400 transition duration-300 text-slate-700 dark:text-slate-300"
                            >
                                <svg class="w-8 h-8 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <?php echo $activity['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </svg>
                                <span class="text-sm font-medium text-center"><?php echo esc_html( $activity['label'] ); ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Season Selection -->
            <div class="mb-8 aos-animate">
                <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-4" data-lang="adventureSeason">
                    <?php esc_html_e( 'Saison préférée:', 'innovlatuquetheme' ); ?>
                </h3>
                
                <div class="flex flex-wrap gap-4">
                    <?php
                    $seasons = [
                        'spring' => __( 'Printemps', 'innovlatuquetheme' ),
                        'summer' => __( 'Été', 'innovlatuquetheme' ),
                        'fall'   => __( 'Automne', 'innovlatuquetheme' ),
                        'winter' => __( 'Hiver', 'innovlatuquetheme' ),
                    ];

                    foreach ( $seasons as $value => $label ) : ?>
                        <button 
                            type="button" 
                            class="season-btn px-6 py-3 bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-300 border-2 border-slate-300 dark:border-slate-600 rounded-lg hover:border-emerald-500 dark:hover:border-emerald-400 transition duration-300 font-medium"
                            data-season="<?php echo esc_attr( $value ); ?>"
                        >
                            <?php echo esc_html( $label ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Action Button -->
            <div class="text-center aos-animate">
                <button 
                    type="button" 
                    id="plan-adventure-btn"
                    class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-3 rounded-lg transition duration-300 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled
                >
                    <?php esc_html_e( 'Planifier mon aventure', 'innovlatuquetheme' ); ?>
                </button>
                <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">
                    <?php esc_html_e( 'Sélectionnez au moins une activité pour continuer', 'innovlatuquetheme' ); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<script>
// Simple adventure planner interaction
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.adventure-checkbox');
    const planButton = document.getElementById('plan-adventure-btn');
    
    function updateButton() {
        const checkedCount = document.querySelectorAll('.adventure-checkbox:checked').length;
        planButton.disabled = checkedCount === 0;
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateButton);
    });
    
    planButton.addEventListener('click', function() {
        const selected = Array.from(document.querySelectorAll('.adventure-checkbox:checked'))
            .map(cb => cb.value);
        const selectedSeason = document.querySelector('.season-btn.active')?.dataset.season;
        
        console.log('Selected activities:', selected);
        console.log('Selected season:', selectedSeason);
        
        // You can implement actual functionality here
        alert('Planification de votre aventure en cours...');
    });
    
    // Season selection
    document.querySelectorAll('.season-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.season-btn').forEach(b => {
                b.classList.remove('active', 'border-emerald-500', 'dark:border-emerald-400', 'bg-emerald-50', 'dark:bg-emerald-900/20');
            });
            this.classList.add('active', 'border-emerald-500', 'dark:border-emerald-400', 'bg-emerald-50', 'dark:bg-emerald-900/20');
        });
    });
});
</script>
