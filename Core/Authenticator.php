<?php

	namespace Core;

	class Authenticator {
		public function attempt( $email, $password ): bool {
			$db = App::resolve( Database::class );

			$user = $db->query( "SELECT * FROM users WHERE email=:email", [ 'email' => $email ] )->find();


			if ( $user ) {
				if ( password_verify( $password, $user['password'] ) ) {
					$this->login( [ 'email' => $email, 'userId' => $user['id'] ] );

					return true;
				}
			}

			return false;
		}

		public function login( $user ): void {
			$_SESSION['user'] = [
				'email'  => $user['email'],
				'userId' => $user['userId'],
			];
			session_regenerate_id( true );
		}

		public function logout(): void {
			Session::destroy();
		}
	}