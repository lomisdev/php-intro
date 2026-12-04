<?php

	namespace Core;

	class Validator {
		public static function string( $input, $min = 1, $max = INF ): bool {
			$trimmedInput = trim( $input );

			return strlen( $trimmedInput ) >= $min && strlen( $trimmedInput ) <= $max;
		}

		public static function email( string $email ): bool {
			return filter_var( $email, FILTER_VALIDATE_EMAIL );
		}


	}