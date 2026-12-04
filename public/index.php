<?php

	use Core\Router;
	use Core\Session;
	use Core\ValidationException;

	const BASE_PATH = __DIR__ . '/../';
	require BASE_PATH . 'vendor/autoload.php';

	session_start();

	require BASE_PATH . 'Core/functions.php';

	/*spl_autoload_register( function ( $class ) {
		$class = str_replace( '\\', DIRECTORY_SEPARATOR, $class );
		require base_path( "{$class}.php" );
	} );*/


	require base_path( 'bootstrap.php' );
	/*
	 * These two are being loaded lazily as shown above
	 *
	 * require base_path( 'Core/Database.php' );
	 * require base_path( 'Core/router.php' );
	*/

	$router = new Router();

	$routes = require base_path( 'routes.php' );

	$url = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );

	$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

	try {
		$router->route( $url, $method );
	} catch ( ValidationException $e ) {
		Session::flash( 'errors', $e->errors );
		Session::flash( 'old', $e->old );

		redirect( $router->previousUrl() );
	}

	// un flash temporary data from session

	Session::unFlash();

