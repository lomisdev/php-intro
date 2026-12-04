<?php

	use Core\App;
	use Core\Database;

	$db = App::resolve( Database::class );


	$notes = $db->query( "SELECT * FROM notes where user_id = {$_SESSION['user']['userId']}" )->findAll();

	view( 'notes/index.view.php', [ 'heading' => 'My Notes', 'notes' => $notes ] );

