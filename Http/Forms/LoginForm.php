<?php

	namespace Http\Forms;

	use Core\ValidationException;
	use Core\Validator;

	class LoginForm {
		protected array $errors = [];

		public function __construct( public array $attributes ) {
			if ( ! Validator::email( $attributes['email'] ) ) {
				$this->errors['email'] = 'Please enter a valid email address';
			}
			if ( ! Validator::string( $attributes['password'], 6, 255 ) ) {
				$this->errors['password'] = 'Please provide  a password not less than 6 characters';
			}
		}

		public static function validate( $attributes ) {
			$instance = new static( $attributes );

			return $instance->failed() ? $instance->throw() : $instance;
		}

		public function failed(): bool {
			return count( $this->errors ) > 0;
		}

		public function throw() {
			ValidationException::throw( $this->errors(), $this->attributes );
		}

		public function errors(): array {
			return $this->errors;
		}

		public function error( string $field, string $message ) {
			$this->errors[ $field ] = $message;

			return $this;
		}


	}