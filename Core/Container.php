<?php

	namespace Core;

	use Exception;

	class Container {
		protected array $bindings = [];

		// bind/add
		public function bind( string $key, callable $resolver ): void {
			$this->bindings[ $key ] = $resolver;
		}

		// resolve/remove

		/**
		 * @param  string  $key
		 *
		 * @return mixed
		 * @throws Exception
		 */
		public function resolve( string $key ) {
			return ! array_key_exists( $key, $this->bindings )
				? throw new Exception( "The binding '{$key}' does not exist." )
				: call_user_func( $this->bindings[ $key ] );
		}
	}