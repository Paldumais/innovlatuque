<?php
/**
 * Horaire régulier du CTACHSM.
 *
 * @package InnovLaTuque
 */

const INNOVLATUQUE_CTACHSM = 'https://ctachsm.org/transport-intermunicipal';

/**
 * Accepter uniquement les quatre trajets complets dans l'ordre publié.
 */
function innovlatuque_parse_transport( $html ) {
	$start = strpos( $html, 'HORAIRE SEMAINE' );
	$end   = strpos( $html, 'Points d', false === $start ? 0 : $start );
	if ( false === $start || false === $end ) {
		return array();
	}

	$section = substr( $html, $start, $end - $start );
	$plain   = html_entity_decode( strip_tags( $section ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	if ( ! preg_match( '/LUNDI\s*–\s*MARDI\s*–\s*MERCREDI\s*–\s*JEUDI\s*MATIN.*HORAIRE FIN DE SEMAINE\s*VENDREDI ET DIMANCHE\s*SOIR/us', $plain )
		|| 4 !== preg_match_all( '~<ul\b[^>]*>(.*?)</ul>~is', $section, $lists ) ) {
		return array();
	}

	$stops = array( 'La Tuque', 'Mattawin', 'St-Roch', 'Grand-Mère', 'Shawinigan', 'Trois-Rivières' );
	$trips = array();
	foreach ( $lists[1] as $index => $list ) {
		if ( 6 !== preg_match_all( '~<li\b[^>]*>(.*?)</li>~is', $list, $items ) ) {
			return array();
		}
		$route = $index % 2 ? array_reverse( $stops ) : $stops;
		$last  = -1;
		foreach ( $items[1] as $i => $item ) {
			$text = html_entity_decode( strip_tags( $item ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			if ( ! preg_match( '/:\s*(.*?)\s+([01]?\d|2[0-3])\s*h\s*([0-5]\d)\s*$/u', $text, $match ) || $match[1] !== $route[ $i ] ) {
				return array();
			}
			$minutes = 60 * $match[2] + $match[3];
			if ( $minutes <= $last ) {
				return array();
			}
			$last = $minutes;
			$trips[ $index ][ $route[ $i ] ] = $match[2] . ' h ' . $match[3];
		}
	}
	return $trips;
}

function innovlatuque_transport_schedule() {
	$key   = 'innovlatuque_ctachsm_v1';
	$trips = get_transient( $key );
	if ( false !== $trips ) {
		return $trips;
	}

	$response = wp_safe_remote_get( INNOVLATUQUE_CTACHSM, array( 'timeout' => 3 ) );
	$trips    = 200 === wp_remote_retrieve_response_code( $response )
		? innovlatuque_parse_transport( wp_remote_retrieve_body( $response ) )
		: array();
	set_transient( $key, $trips, $trips ? 6 * HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
	return $trips;
}
