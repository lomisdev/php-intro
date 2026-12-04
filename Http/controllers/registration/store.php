<?php

	use Core\App;
	use Core\Authenticator;
	use Core\Database;
	use Core\Validator;

	$email = $_POST['email'];

	$password = $_POST['password'];

	// validate the form inputs
	$errors = [];
	if ( ! Validator::email( $email ) ) {
		$errors['email'] = 'Please enter a valid email address';
	}
	if ( ! Validator::string( $password, 6, 255 ) ) {
		$errors['password'] = 'Please provide  a password not less than 6 characters';
	}

	if ( ! empty( $errors ) ) {
		return view( 'registration/create.view.php', [ 'errors' => [ 'email' => $errors ] ] );
	}

	$db = App::resolve( Database::class );
	$user = $db->query( "SELECT * FROM users WHERE email=:email", [ 'email' => $email ] )->find();

	// the email already exists, inform the user
	if ( $user ) {
		return view( 'registration/create.view.php', [ 'errors' => [ 'email' => 'Email already exists!' ] ] );
	}

	$db->query( "INSERT INTO users (email, password) VALUES (:email, :password)",
		[ 'email' => $email, 'password' => password_hash( $password, PASSWORD_BCRYPT ) ] );

	// get the user and mark the user as logged in
	$user = $db->query( "SELECT * FROM users WHERE email=:email", [ 'email' => $email ] )->find();

	new Authenticator()->login( [ 'email' => $email, 'userId' => $user['id'] ] );

	header( 'Location: /' );
	exit();




