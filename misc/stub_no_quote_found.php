<?php
/**
 * Plugin Name: Stub No Quote Found
 * Version: 0.0.1
 * Description: Stubs the API's 404 "No quote found" answer for the E2E test's not existing userId 4711.
 *
 * misc/stub_no_quote_found.php - must-use WordPress plugin, only used in the docker test environment
 *
 * Real 404 responses from api.zitat-service.de count for the server's fail2ban jail apache-404-probe
 * (20 x 404 in 120 s) and get the test IP banned. The PHP frontend renderer request for the test
 * '404 (no quote found)' is therefore answered here with the API's 404 error JSON, so the plugin's
 * error handling is still tested, but no 404 is sent by the API. All other requests use the real API.
 *
 * GPLv3 License, Copyright (c) 2026 Heiko Lübbe
 * WordPress-plugin random-quote-zitat-service, see https://github.com/muhme/quote_wordpress
 */
add_filter(
	'pre_http_request',
	function ( $preempt, $args, $url ) {
		if ( strpos( $url, 'https://api.zitat-service.de/v1/quote_html' ) === 0 &&
			preg_match( '/[?&]userId=4711(&|$)/', $url ) ) {
			return array(
				'headers'  => array( 'content-type' => 'application/json; charset=utf-8' ),
				'body'     => json_encode(
					array(
						'error' => array(
							'statusCode' => 404,
							'name'       => 'NotFoundError',
							'message'    => 'No quote found for given parameters (stubbed in WordPress test).',
						),
					)
				),
				'response' => array(
					'code'    => 404,
					'message' => 'Not Found',
				),
				'cookies'  => array(),
				'filename' => null,
			);
		}
		return $preempt;
	},
	10,
	3
);
