<?php

	namespace Core\Middleware;

	class Middleware {
		protected const array MAP
			= [
				'guest' => Guest::class,
				'auth'  => Auth::class,
			];

		public static function resolve( $key ) {
			if ( ! $key ) {
				return;
			}

			$middleware = static::MAP[ $key ] ?? false;
			if ( ! $middleware ) {
				throw new \Exception( "Middleware [$key] is not defined." );
			}
			new $middleware()->handle();
		}

	}