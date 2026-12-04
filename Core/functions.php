<?php

	use Core\Response;
	use JetBrains\PhpStorm\NoReturn;

	/**
	 *
	 * @param $value  - It accepts a value to dump on the screen
	 *
	 * @return void
	 */
	#[NoReturn]
	function dd( $value ): void {
		echo '<pre>';
		var_dump( $value );
		echo '</pre>';
		die();
	}

	#[NoReturn]
	function abort( int $response_code = 404 ): void {
		http_response_code( $response_code );

		require base_path( "views/$response_code.view.php" );
		die();
	}

	function uriIs( $value ): bool {
		return $_SERVER['REQUEST_URI'] == $value;
	}

	function authorize( $condition, $status_code = Response::FORBIDDEN ): void {
		if ( ! $condition ) {
			abort( $status_code );
		}
	}

	function base_path( $path ): string {
		return BASE_PATH . $path;
	}

	function view( $path, $attributes = [] ) {
		extract( $attributes );

		return require base_path( 'views/' . $path );
	}

	#[NoReturn]
	function redirect( $path ): void {
		header( "Location: $path" );
		exit();
	}

	function old( $key, $default = '' ): mixed {
		return \Core\Session::get( 'old' )[ $key ] ?? $default;
	}

