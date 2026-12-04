<?php

	namespace Core;

	use Core\Middleware\Auth;
	use Core\Middleware\Guest;
	use Core\Middleware\Middleware;
	use JetBrains\PhpStorm\NoReturn;

	class Router {
		protected array $routes;

		public function get( $url, $controller ): static {
			return $this->add( $url, $controller, 'GET' );
		}

		protected function add( $url, $controller, $method ): static {
			$this->routes[]
				= [
				'url'        => $url,
				'controller' => $controller,
				'method'     => $method,
				'middleware' => null,
			];

			return $this;
		}

		public function post( $url, $controller ): static {
			return $this->add( $url, $controller, 'POST' );
		}

		public function delete( $url, $controller ): static {
			return $this->add( $url, $controller, 'DELETE' );
		}

		public function patch( $url, $controller ): static {
			return $this->add( $url, $controller, 'PATCH' );
		}

		public function put( $url, $controller ): static {
			return $this->add( $url, $controller, 'PUT' );
		}

		public function only( string $key ): static {
			$this->routes[ array_key_last( $this->routes ) ]['middleware'] = $key;

			return $this;
		}

		public function route( $url, $method ) {
			foreach ( $this->routes as $route ) {
				if ( $route['url'] === $url && $route['method'] === strtoupper( $method ) ) {
					// apply the middleware

					try {
						Middleware::resolve( $route['middleware'] );
					} catch ( \Exception $e ) {
						echo "Error: " . $e->getMessage();
					}


					return require base_path( "Http/controllers/{$route['controller']}" );
				}
			}
			$this->abort();
		}

		#[NoReturn]
		protected function abort( int $response_code = 404 ): void {
			http_response_code( $response_code );

			require base_path( "views/$response_code.view.php" );
			die();
		}

		public function previousUrl() {
			return $_SERVER['HTTP_REFERER'];
		}
	}
