<?php

	namespace Core;

	class App {
		protected static $container;

		public static function getContainer() {
			return static::$container;
		}

		public static function setContainer( $container ): void {
			static::$container = $container;
		}

		public static function bind( string $key, callable $resolver ): void {
			if ( static::$container === null ) {
				throw new \LogicException( 'The application container has not been initialized.' );
			}
			static::$container->bind( $key, $resolver );
		}

		public static function resolve( $key ) {
			if ( static::$container === null ) {
				throw new \LogicException( 'The application container has not been initialized.' );
			}

			return static::$container->resolve( $key );
		}

	}
