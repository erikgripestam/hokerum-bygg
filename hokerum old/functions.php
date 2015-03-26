<?php

function register_my_menus() {

	register_nav_menu( 'main-menu', __( 'Huvudmeny' ) );
	
	register_nav_menu( 'header', __( 'Sidhuvud' ) );

}

add_action( 'init', 'register_my_menus' );