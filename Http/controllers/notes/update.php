<?php

	use Core\App;
	use Core\Database;
	use Core\Validator;

	$db = App::resolve( Database::class );


	$currentUserId = $_SESSION['user']['userId'];

	// find the note
	$note = $db->query( "SELECT * FROM notes where id = :id", [
		'id' => $_POST['id'],
	] )->findOrAbort();

	// authorize the user
	authorize( $note['user_id'] === $currentUserId );

	// validate the form

	$errors = [];

	if ( ! Validator::string( $_POST['body'], 1, 1000 ) ) {
		$errors['body'] = 'A body of not more than a 1,000 characters is required';
	}

	if ( count( $errors ) ) {
		return view( 'notes/edit.view.php', [
			'heading' => 'Edit Note',
			'note'    => $note,
			'errors'  => $errors,
		] );
	}

	// if no errors update the note
	$db->query( "UPDATE notes SET body = :body WHERE id = :id", [ 'body' => $_POST['body'], 'id' => $_POST['id'] ] );

	// redirect the user
	header( 'Location: /note?id=' . $_POST['id'] );
	die();


