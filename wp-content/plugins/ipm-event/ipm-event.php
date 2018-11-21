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

add_action( 'admin_head-edit.php', 'hb_change_event_title');
function hb_change_event_title() {

	if (isset($_GET['post_type']) && $_GET['post_type'] == 'event') {

		add_filter( 'the_title', function($title, $id) {

			$start_date = strtotime(get_field('start_date', $id));

			if ($start_date) {

				$title = date('j/n', $start_date) . ' - ' . $title;

			}

			return $title;

		}, 100, 2);

	}

}

add_filter('manage_event_posts_columns', 'hb_event_table_head');
function hb_event_table_head( $defaults ) {
	$defaults['event_date'] = 'Dag';

	return [
		'title' => 'Titel',
		'event_date' => 'Dag',
		'date' => 'Datum'
	];

	return $defaults;
}

add_action( 'manage_event_posts_custom_column', 'hb_event_table_content', 10, 2 );
function hb_event_table_content( $column_name, $post_id ) {

	if ($column_name == 'event_date') {
		$start_date = get_field('start_date');

		if ($start_date) {

			$timestamp = strtotime($start_date);
			$next_day_timestamp = strtotime(date('Y-m-d', strtotime('Next day', $timestamp)));

			echo date_i18n('j F \k\l\. H:i', $timestamp);

			if (date('Y-m-d') == date('Y-m-d', $timestamp)) {
				echo ' - <b>inträffar idag</b>';
			}

			if (time() > $next_day_timestamp) {
				echo ' - <b>har varit</b>';
			}

		} else {

			echo 'Inget startdatum satt';

		}
	}

}

add_filter( 'manage_edit-event_sortable_columns', 'hb_event_table_sorting' );
function hb_event_table_sorting( $columns ) {
	$columns['event_date'] = 'event_date';
	return $columns;
}

add_filter( 'request', 'hb_event_date_column_orderby' );
function hb_event_date_column_orderby( $vars ) {
	if ( isset( $vars['orderby'] ) && 'event_date' == $vars['orderby'] ) {
		$vars = array_merge( $vars, array(
			'meta_key' => 'start_date',
			'orderby' => 'meta_value'
		) );
	}

	return $vars;
}