<?php
/**
 * The template for displaying comments
 *
 * @package InnovLaTuque_Thème
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area mt-12 pt-12 border-t border-slate-200 dark:border-slate-700">
    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title text-2xl font-bold text-slate-900 dark:text-white mb-8">
            <?php
            $comment_count = get_comments_number();
            if ( '1' === $comment_count ) {
                printf(
                    /* translators: 1: title */
                    esc_html__( 'Un commentaire sur &ldquo;%1$s&rdquo;', 'innovlatuquetheme' ),
                    '<span>' . wp_kses_post( get_the_title() ) . '</span>'
                );
            } else {
                printf(
                    /* translators: 1: comment count number, 2: title */
                    esc_html( _nx( '%1$s commentaire sur &ldquo;%2$s&rdquo;', '%1$s commentaires sur &ldquo;%2$s&rdquo;', $comment_count, 'comments title', 'innovlatuquetheme' ) ),
                    number_format_i18n( $comment_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    '<span>' . wp_kses_post( get_the_title() ) . '</span>'
                );
            }
            ?>
        </h2>

        <ol class="comment-list space-y-8">
            <?php
            wp_list_comments( [
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 60,
                'callback'    => 'innovlatuque_comment_callback',
            ] );
            ?>
        </ol>

        <?php
        the_comments_navigation( [
            'prev_text' => '<span class="nav-previous">' . __( '&larr; Commentaires précédents', 'innovlatuquetheme' ) . '</span>',
            'next_text' => '<span class="nav-next">' . __( 'Commentaires suivants &rarr;', 'innovlatuquetheme' ) . '</span>',
        ] );

        if ( ! comments_open() ) : ?>
            <p class="no-comments text-slate-600 dark:text-slate-400 mt-8">
                <?php esc_html_e( 'Les commentaires sont fermés.', 'innovlatuquetheme' ); ?>
            </p>
        <?php
        endif;

    endif; // Check for have_comments().

    // Comment form
    comment_form( [
        'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title text-2xl font-bold text-slate-900 dark:text-white mb-6">',
        'title_reply_after'  => '</h3>',
        'class_form'         => 'comment-form space-y-6',
        'class_submit'       => 'submit bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-3 rounded-lg transition duration-300 shadow-lg cursor-pointer',
        'fields'             => [
            'author' => '<p class="comment-form-author">' .
                        '<label for="author" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">' . __( 'Nom', 'innovlatuquetheme' ) . ( ' <span class="required">*</span>' ) . '</label>' .
                        '<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" maxlength="245" required="required" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-400 focus:outline-none" /></p>',
            'email'  => '<p class="comment-form-email">' .
                        '<label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">' . __( 'Email', 'innovlatuquetheme' ) . ( ' <span class="required">*</span>' ) . '</label>' .
                        '<input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" maxlength="100" aria-describedby="email-notes" required="required" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-400 focus:outline-none" /></p>',
            'url'    => '<p class="comment-form-url">' .
                        '<label for="url" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">' . __( 'Site web', 'innovlatuquetheme' ) . '</label>' .
                        '<input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" maxlength="200" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-400 focus:outline-none" /></p>',
        ],
        'comment_field'      => '<p class="comment-form-comment">' .
                                '<label for="comment" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">' . _x( 'Commentaire', 'noun', 'innovlatuquetheme' ) . ( ' <span class="required">*</span>' ) . '</label>' .
                                '<textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required="required" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-400 focus:outline-none"></textarea></p>',
    ] );
    ?>
</div>

<?php
/**
 * Custom comment callback function
 *
 * @param object $comment Comment object.
 * @param array  $args    Comment arguments.
 * @param int    $depth   Comment depth.
 */
function innovlatuque_comment_callback( $comment, $args, $depth ) {
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment bg-slate-50 dark:bg-slate-800 rounded-lg p-6', $comment ); ?>>
        <article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
            <footer class="comment-meta flex items-start gap-4 mb-4">
                <div class="comment-author-avatar flex-shrink-0">
                    <?php echo get_avatar( $comment, 60, '', '', [ 'class' => 'rounded-full' ] ); ?>
                </div>
                <div class="flex-grow">
                    <div class="comment-author vcard">
                        <?php
                        printf(
                            '<cite class="fn text-lg font-semibold text-slate-900 dark:text-white">%s</cite>',
                            get_comment_author_link( $comment )
                        );
                        ?>
                    </div>
                    <div class="comment-metadata text-sm text-slate-500 dark:text-slate-400">
                        <a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>" class="hover:text-emerald-600 dark:hover:text-emerald-400">
                            <time datetime="<?php comment_time( 'c' ); ?>">
                                <?php
                                printf(
                                    /* translators: 1: comment date, 2: comment time */
                                    esc_html__( '%1$s à %2$s', 'innovlatuquetheme' ),
                                    esc_html( get_comment_date( '', $comment ) ),
                                    esc_html( get_comment_time() )
                                );
                                ?>
                            </time>
                        </a>
                    </div>
                </div>
            </footer>

            <div class="comment-content prose max-w-none text-slate-600 dark:text-slate-400 mb-4">
                <?php comment_text(); ?>
            </div>

            <?php if ( '0' === $comment->comment_approved ) : ?>
                <p class="comment-awaiting-moderation text-sm text-amber-600 dark:text-amber-500 bg-amber-50 dark:bg-amber-900/20 px-4 py-2 rounded mb-4">
                    <?php esc_html_e( 'Votre commentaire est en attente de modération.', 'innovlatuquetheme' ); ?>
                </p>
            <?php endif; ?>

            <div class="comment-reply">
                <?php
                comment_reply_link( array_merge( $args, [
                    'add_below' => 'div-comment',
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '<div class="reply text-sm">',
                    'after'     => '</div>',
                    'class'     => 'comment-reply-link text-emerald-600 dark:text-emerald-500 hover:underline font-medium',
                ] ) );
                ?>
            </div>
        </article>
    <?php
}
