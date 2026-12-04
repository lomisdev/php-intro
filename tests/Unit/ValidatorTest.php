<?php

	use Core\Validator;

	it( 'Checks whether the input is a valid string', function () {
		expect( Validator::string( 'foobar' ) )
			->toBeTrue()
			->and( Validator::string( '' ) )->toBeFalse();
	} );

	it( 'Checks whether the input is a valid string with a minimum length', function () {
		expect( Validator::string( 'foobar', 20 ) )
			->toBeFalse();
	} );

	it( 'Checks whether the email provided is a valid email', function () {
		expect( Validator::email( 'foobar' ) )
			->toBeFalse()
			->and( Validator::email( 'mike@gmail.com' ) )->toBeTrue();
	} );
