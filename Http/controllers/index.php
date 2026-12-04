<?php

	$_SESSION['name'] = 'Daniel';

//	dd( base_path( 'views/index.view.php' ) );

	view( 'index.view.php', [ 'heading' => 'Home' ] );








