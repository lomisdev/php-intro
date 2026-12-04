<?php

	use Core\App;
	use Core\Database;

	$db = App::resolve( Database::class );


	$currentUserId = $_SESSION['user']['userId'];

	$note = $db->query( "SELECT * FROM notes where id = :id", [ 'id' => $_GET['id'] ] )->findOrAbort();

	authorize( $note['user_id'] === $currentUserId );

	view( 'notes/show.view.php', [ 'heading' => 'Note', 'note' => $note ] );

	require base_path( 'Core/Response.php' );
