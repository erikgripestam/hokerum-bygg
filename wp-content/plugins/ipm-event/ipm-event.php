<?php
/*
Plugin Name: IPM Event
Plugin URI: http://www.ipmulricehamn.se
Description: Registers post type for handling events
Version: 1.0
Author: Erik & Michael
Author URI: http://www.ipmulricehamn.se
*/

add_action( 'plugins_loaded', 'ipmevent_load_textdomain' );

function ipmevent_load_textdomain() {
	load_plugin_textdomain( 'ipm-event', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' ); 
}


if (!class_exists('IPMevent')) {

	class IPMevent {
	
		public function __construct() {
			add_action( 'init', array($this, 'register_custom_post') );
		}
		
		function register_custom_post() {
		
			$labels = array( 
		        'name' => __('Events', 'ipm-event'),
		        'singular_name' => __('Event', 'ipm-event'),
		        'add_new' => __('Add new', 'ipm-event'),
		        'add_new_item' => __('Add new event', 'ipm-event'),
		        'edit_item' => __('Edit event', 'ipm-event'),
		        'new_item' => __('New event', 'ipm-event'),
		        'view_item' => __('Show event', 'ipm-event'),
		        'search_items' => __('Search events', 'ipm-event'),
		        'not_found' => __('No events found', 'ipm-event'),
		        'not_found_in_trash' => __('No events found in trash', 'ipm-event'),
		        'parent_item' => __( 'Parent event', 'ipm-event' ),
		        'parent_item_colon' => __('Parent event:', 'ipm-event'),
		        'menu_name' => __( 'Events', 'Menu name', 'ipm-event' ),
		    );
		
		    $args = array( 
		        'labels' => $labels,
		        'hierarchical' => false,
		        'description' => __('Plugin for events', 'ipm-event'),
		        'supports' => array( 'title', 'editor', 'revisions' ),
		        'public' => true,
		        'show_ui' => true,
		        'show_in_menu' => true,
		        'menu_position' => 31,
		        'menu_icon' => 'dashicons-calendar-alt',
		        'show_in_nav_menus' => true,
		        'publicly_queryable' => true,
		        'exclude_from_search' => false,
		        'has_archive' => false,
		        'query_var' => true,
		        'can_export' => true,
		        'rewrite' => array('slug' => _x('event', 'slug', 'ipm-event'), 'with_front' => false),
		        'capability_type' => 'post'
		    );
			
		    register_post_type( 'event', $args );
			
		}
		
	}	

	$_IPMevent = new IPMevent();
}