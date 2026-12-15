<?php
/**
 * Deux pages de trois articles avec un ancien article épinglé, sans écriture.
 *
 * @package InnovLaTuque
 */

defined( 'WP_CLI' ) && WP_CLI || exit;

$innovlatuque_ids = get_posts(
	array(
		'fields'         => 'ids',
		'posts_per_page' => 6,
		'orderby'        => 'ID',
		'order'          => 'DESC',
	)
);
if ( count( $innovlatuque_ids ) < 6 ) {
	WP_CLI::error( 'Prévoir au moins six articles publiés pour ce test.' );
}

add_filter(
	'pre_option_sticky_posts',
	static function () use ( $innovlatuque_ids ) {
		return array( $innovlatuque_ids[5] );
	}
);

$innovlatuque_seen     = array();
$innovlatuque_original = $GLOBALS['wp_the_query'];
for ( $innovlatuque_page = 1; $innovlatuque_page <= 2; ++$innovlatuque_page ) {
	$innovlatuque_query       = new WP_Query();
	$GLOBALS['wp_the_query'] = $innovlatuque_query;
	$innovlatuque_query->query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post__in'       => $innovlatuque_ids,
			'posts_per_page' => 3,
			'paged'          => $innovlatuque_page,
			'orderby'        => 'ID',
			'order'          => 'DESC',
		)
	);
	$innovlatuque_seen = array_merge( $innovlatuque_seen, wp_list_pluck( $innovlatuque_query->posts, 'ID' ) );
}
$GLOBALS['wp_the_query'] = $innovlatuque_original;

$innovlatuque_pinned = array_pop( $innovlatuque_ids );
array_unshift( $innovlatuque_ids, $innovlatuque_pinned );
if ( $innovlatuque_ids !== $innovlatuque_seen ) {
	WP_CLI::error( 'Pagination ou ordre des articles incorrect.' );
}
WP_CLI::success( 'Six articles distincts en deux pages, article épinglé en premier.' );
