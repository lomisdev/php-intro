<?php


	use Core\App;
	use Core\Database;

	try {
		$db = App::resolve( Database::class );

		$currentUserId = $_SESSION['user']['userId'];

		$note = $db->query( "SELECT * FROM notes where id = :id", [ 'id' => $_POST['id'] ] )->findOrAbort();

		authorize( $note['user_id'] === $currentUserId );

		$db->query( "delete from notes where id = :id ", [ 'id' => $_POST['id'] ] );

		header( 'Location: /notes' );
		exit();
	} catch ( Exception $e ) {
		echo 'There was an error connecting to the database.' . $e->getMessage();
	}