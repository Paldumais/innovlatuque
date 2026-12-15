<?php
/**
 * Vérification locale via wp eval-file, sans appel à Gemini ni écriture en base.
 *
 * @package InnovLaTuque_Gemini
 */

defined( 'WP_CLI' ) && WP_CLI || exit;

if ( ! function_exists( 'innovlatuque_gemini_can_generate' ) || ! current_user_can( 'edit_posts' ) ) {
	WP_CLI::error( 'Activer InnovLaTuque Gemini et choisir un compte avec edit_posts.' );
}

if ( defined( 'INNOVLATUQUE_GEMINI_API_KEY' ) ) {
	WP_CLI::error( 'Utiliser un environnement de test sans clé définie dans wp-config.php.' );
}

define( 'INNOVLATUQUE_GEMINI_API_KEY', 'mock-key' );

$innovlatuque_calls = 0;
add_filter(
	'pre_http_request',
	function ( $pre, $args, $url ) use ( &$innovlatuque_calls ) {
		if ( 0 !== strpos( $url, 'https://generativelanguage.googleapis.com/' ) ) {
			return $pre;
		}
		++$innovlatuque_calls;
		if ( false !== strpos( $url, 'mock-key' ) || 'mock-key' !== $args['headers']['x-goog-api-key'] ) {
			WP_CLI::error( 'Transmission incorrecte de la clé.' );
		}
		$payload = json_decode( $args['body'], true );
		$text    = $payload['contents'][0]['parts'][0]['text'];
		if ( 'timeout' === $text ) {
			return new WP_Error( 'timeout', 'mock-key' );
		}
		return array(
			'response' => array( 'code' => 200 ),
			'body'     => 'empty' === $text ? '{}' : '{"candidates":[{"content":{"parts":[{"text":"OK"}]}}]}',
		);
	},
	10,
	3
);

$innovlatuque_test = function ( $status, $text, $task = 'ideas', $lang = 'fr', $nonce = true ) {
	$request = new WP_REST_Request( 'POST', '/innovlatuque/v1/generate' );
	$request->set_body_params( compact( 'text', 'task', 'lang' ) );
	if ( $nonce ) {
		$request->set_header( 'X-WP-Nonce', wp_create_nonce( 'wp_rest' ) );
	}
	$response = rest_do_request( $request );
	$data     = $response->get_data();
	if ( $status !== $response->get_status() || false !== strpos( wp_json_encode( $data ), 'mock-key' ) || ( 200 === $status && 'OK' !== $data['text'] ) ) {
		WP_CLI::error( sprintf( 'Statut attendu %d, reçu %d. Vérifier aussi le corps.', $status, $response->get_status() ) );
	}
};

$innovlatuque_test( 403, 'test', 'ideas', 'fr', false );
$innovlatuque_test( 400, 'test', 'other' );
$innovlatuque_test( 400, 'test', 'ideas', 'other' );
$innovlatuque_test( 400, '  ' );
$innovlatuque_test( 400, str_repeat( 'a', 2001 ) );
$innovlatuque_test( 502, 'timeout' );
$innovlatuque_test( 502, 'empty' );
$innovlatuque_test( 200, 'test' );
$innovlatuque_test( 200, 'test', 'improve', 'en' );
wp_set_current_user( 0 );
$innovlatuque_test( 401, 'test' );

if ( 4 !== $innovlatuque_calls ) {
	WP_CLI::error( 'Nombre de requêtes HTTP inattendu.' );
}
WP_CLI::success( '10 scénarios REST réussis, 4 appels HTTP simulés.' );
