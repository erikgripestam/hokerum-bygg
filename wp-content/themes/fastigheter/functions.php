<?php
require_once 'classes/Mobile_Detect.php';
$_DEVICE = new Mobile_Detect;

function register_post_types() {

	$labels = array(
		'name' => 'Frontbilder',
		'singular_name' => 'Frontbild',
		'add_new' => 'Ny frontbild',
		'add_new_item' => 'Lägg till frontbild',
		'edit_item' => 'Redigera',
		'new_item' => 'Ny frontbild',
		'all_items' => 'Alla frontbilder',
		'view_item' => 'Visa frontbild',
		'search_items' => 'Sök frontbild',
		'not_found' =>  'Hittade inga frontbilder',
		'not_found_in_trash' => 'Inga frontbilder i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Frontbilder'
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'show_in_menu' => true, 
		'query_var' => true,
		'rewrite' => true,
		'capability_type' => 'page',
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'menu_position' => 30,
		'supports' => array('title','editor','page-attributes')
	); 
	register_post_type('frontbild',$args);

	$labels = array(
		'name' => 'Frontpuffar',
		'singular_name' => 'Frontpuff',
		'add_new' => 'Ny frontpuff',
		'add_new_item' => 'Lägg till frontpuff',
		'edit_item' => 'Redigera',
		'new_item' => 'Ny frontpuff',
		'all_items' => 'Alla frontpuffar',
		'view_item' => 'Visa frontpuff',
		'search_items' => 'Sök frontpuff',
		'not_found' =>  'Hittade inga frontpuffar',
		'not_found_in_trash' => 'Inga frontpuffar i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Frontpuffar'
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'show_in_menu' => true, 
		'query_var' => true,
		'rewrite' => true,
		'capability_type' => 'page',
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'menu_position' => 30,
		'supports' => array('title','editor','excerpt','page-attributes')
	); 
	register_post_type('frontpuff',$args);

	$labels = array(
		'name' => 'Fastigheter',
		'singular_name' => 'Fastighet',
		'add_new' => 'Ny fastighet',
		'add_new_item' => 'Lägg till fastighet',
		'edit_item' => 'Redigera',
		'new_item' => 'Ny fastighet',
		'all_items' => 'Alla fastigheter',
		'view_item' => 'Visa fastighet',
		'search_items' => 'Sök fastighet',
		'not_found' =>  'Hittade inga fastigheter',
		'not_found_in_trash' => 'Inga fastigheter i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Fastigheter'
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'show_in_menu' => true, 
		'query_var' => true,
		'rewrite' => array( 'with_front' => false ),
		'capability_type' => 'page',
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'menu_position' => 30,
		'register_meta_box_cb' => 'add_references_meta_box',
		'supports' => array('title','editor','page-attributes','excerpt')
	); 
	register_post_type('fastighet',$args);

	$labels = array(
		'name' => 'Hyresrätter',
		'singular_name' => 'Lägenhet',
		'add_new' => 'Ny lägenhet',
		'add_new_item' => 'Lägg till lägenhet',
		'edit_item' => 'Redigera',
		'new_item' => 'Ny lägenhet',
		'all_items' => 'Alla lägenheter',
		'view_item' => 'Visa lägenhet',
		'search_items' => 'Sök lägenhet',
		'not_found' =>  'Hittade inga lägenheter',
		'not_found_in_trash' => 'Inga lägenheter i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Hyresrätter'
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'show_in_menu' => true, 
		'query_var' => true,
		'rewrite' => array( 'with_front' => false ),
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'register_meta_box_cb' => 'add_apartment_meta_box',
		'menu_position' => 30,
		'supports' => array('title','editor','page-attributes')
	); 
	register_post_type('hyresratt',$args);

	$labels = array(
		'name' => 'Lokaler',
		'singular_name' => 'Lokal',
		'add_new' => 'Ny lokal',
		'add_new_item' => 'Lägg till lokal',
		'edit_item' => 'Redigera',
		'new_item' => 'Ny lokal',
		'all_items' => 'Alla lokaler',
		'view_item' => 'Visa lokal',
		'search_items' => 'Sök lokal',
		'not_found' =>  'Hittade inga lokaler',
		'not_found_in_trash' => 'Inga lokaler i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Lokaler'
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'show_in_menu' => true, 
		'query_var' => true,
		'rewrite' => array( 'with_front' => false ),
		'capability_type' => 'page',
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'register_meta_box_cb' => 'add_premise_meta_box',
		'menu_position' => 30,
		'supports' => array('title','editor','page-attributes')
	); 
	register_post_type('lokal',$args);
	
	$labels = array(
		'name' => 'Anställda',
		'singular_name' => 'Anställd',
		'add_new' => 'Ny person',
		'add_new_item' => 'Lägg till person',
		'edit_item' => 'Redigera',
		'new_item' => 'Ny person',
		'all_items' => 'Alla personer',
		'view_item' => 'Visa person',
		'search_items' => 'Sök person',
		'not_found' =>  'Hittade inga personer',
		'not_found_in_trash' => 'Inga personer i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Anställda'
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'show_in_menu' => true, 
		'query_var' => true,
		'rewrite' => array( 'with_front' => false ),
		'capability_type' => 'page',
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'menu_position' => 30,
		'supports' => array('title','page-attributes')
	); 
	register_post_type('person',$args);
	
}

function apartmentproject_box_html() {

	global $post, $wpdb;
	
	$sql = "SELECT b.blog_id id
			FROM wp_blogs b
			WHERE b.blog_id > 1";
	$blogs = $wpdb->get_results($sql);
	
	$blogNames = array();
	foreach ($blogs as $blog) {
		$sql = "SELECT option_value
				FROM wp_{$blog->id}_options
				WHERE option_name = 'blogname'";
		$blogNames[$blog->id] = $wpdb->get_var($sql);
	}

	$meta = array();
	$meta[] = get_post_meta($post->ID, 'apartmentproject-site', true);
	$meta[] = get_post_meta($post->ID, 'apartmentproject-city', true);
	$meta[] = get_post_meta($post->ID, 'apartmentproject-url', true);
	$meta[] = get_post_meta($post->ID, 'apartmentproject-year', true);
	$meta[] = get_post_meta($post->ID, 'apartmentproject-directlink', true);
	
	wp_nonce_field( 'apartmentproject-info', 'apartmentproject_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	</style>
	
	<div class="form-wrap">

		<div class="form-field">  
		    <label for="apartmentproject-site">Projektsite</label>  
		    <select name="apartmentproject-site" id="apartmentproject-site">	
		    	<option value="0">- Ingen -</option>
		    	<?php foreach ($blogNames as $id => $name): ?>
		    	<option value="<?php echo $id ;?>"<?php if ($meta[0] == $id): ?> selected="selected"<?php endif; ?>><?php echo $name; ?></option>
		    	<?php endforeach; ?>
		    </select>
		</div>
		
		<div class="form-field">  
		    <label for="apartmentproject-city">Ort</label>  
		    <input type="text" name="apartmentproject-city" id="apartmentproject-city" value="<?php echo $meta[1]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartmentproject-url">Hemsida</label>  
		    <input type="text" name="apartmentproject-url" id="apartmentproject-url" value="<?php echo $meta[2]; ?>" placeholder="http://" />
		</div>
		
		<div class="form-field">  
		    <label for="apartmentproject-year">År</label>  
		    <input type="text" name="apartmentproject-year" id="apartmentproject-year" value="<?php echo $meta[3]; ?>" placeholder="19XX" />
		</div>
		
		<div class="form-field">  
		    <input type="checkbox" name="apartmentproject-directlink" id="apartmentproject-directlink" value="1" style="width: auto;" <?php if (intval($meta[4]) == 1): ?>checked="checked" <?php endif; ?>/>
		    <span>Gå direkt till hemsida</span> 
		</div>
	
	</div>
	
	<?php

}

function apartment_box_html() {

	global $post;

	$meta = array();
	$meta[] = get_post_meta($post->ID, 'apartment-premise', true);
	$meta[] = get_post_meta($post->ID, 'apartment-rooms', true);
	$meta[] = get_post_meta($post->ID, 'apartment-area', true);
	$meta[] = get_post_meta($post->ID, 'apartment-rent', true);
	$meta[] = get_post_meta($post->ID, 'apartment-floor', true);
	$meta[] = get_post_meta($post->ID, 'apartment-heating', true);
	$meta[] = get_post_meta($post->ID, 'apartment-access', true);
	$meta[] = get_post_meta($post->ID, 'apartment-aptnr', true);
	$meta[] = get_post_meta($post->ID, 'apartment-address', true);
	$meta[] = get_post_meta($post->ID, 'apartment-contact', true);
	
	wp_nonce_field( 'apartment-info', 'apartment_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	</style>
	
	<div class="form-wrap">

		<div class="form-field">  
		    <label for="apartment-premise">Fastighet</label>  
		    <input type="text" name="apartment-premise" id="apartment-premise" value="<?php echo $meta[0]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="apartment-rooms">Rum</label>  
		    <input type="text" name="apartment-rooms" id="apartment-rooms" value="<?php echo $meta[1]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="apartment-area">Boarea</label>  
		    <input type="text" name="apartment-area" id="apartment-area" value="<?php echo $meta[2]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="apartment-rent">Hyra/mån</label>  
		    <input type="text" name="apartment-rent" id="apartment-rent" value="<?php echo $meta[3]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="apartment-floor">Våning</label>  
		    <input type="text" name="apartment-floor" id="apartment-floor" value="<?php echo $meta[4]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="apartment-heating">Varmhyra</label> 
		    <select name="apartment-heating" id="apartment-heating">
		    	<option value="0">- Välj -</option>
		    	<option value="Ja"<?php if ($meta['5'] == 'Ja'): ?> selected="selected"<?php endif; ?>>Ja</option>
		    	<option value="Nej"<?php if ($meta['5'] == 'Nej'): ?> selected="selected"<?php endif; ?>>Nej</option>
		    </select>
		</div>

		<div class="form-field">  
		    <label for="apartment-access">Tillträde</label>  
		    <input type="text" name="apartment-access" id="apartment-access" value="<?php echo $meta[6]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="apartment-aptnr">Lägenhetsnummer</label>  
		    <input type="text" name="apartment-aptnr" id="apartment-aptnr" value="<?php echo $meta[7]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="apartment-address">Adress</label>  
		    <textarea name="apartment-address" id="apartment-address" cols="30" rows="5"><?php echo $meta[8]; ?></textarea>
		</div>

		<div class="form-field">  
		    <label for="apartment-contact">Kontaktperson</label>  
		    <textarea name="apartment-contact" id="apartment-contact" cols="30" rows="5"><?php echo $meta[9]; ?></textarea>
		</div>
	
	</div>
	
	<?php

}

function premise_box_html() {

	global $post;

	$meta = array();
	$meta[] = get_post_meta($post->ID, 'premise-area', true);
	$meta[] = get_post_meta($post->ID, 'premise-rent', true);
	$meta[] = get_post_meta($post->ID, 'premise-rentyear', true);
	$meta[] = get_post_meta($post->ID, 'premise-access', true);
	$meta[] = get_post_meta($post->ID, 'premise-address', true);
	$meta[] = get_post_meta($post->ID, 'premise-contact', true);
	$meta[] = get_post_meta($post->ID, 'premise-brflink', true);
	
	wp_nonce_field( 'premise-info', 'premise_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	</style>
	
	<div class="form-wrap">

		<div class="form-field">  
		    <label for="premise-brflink">Länk till landningssida (om BRF-lokal)</label>  
		    <input type="text" name="premise-brflink" id="premise-brflink" value="<?php echo $meta[6]; ?>" placeholder="http://" />
		</div>

		<div class="form-field">  
		    <label for="premise-area">Storlek</label>  
		    <input type="text" name="premise-area" id="premise-area" value="<?php echo $meta[0]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="premise-rent">Hyra/mån</label>  
		    <input type="text" name="premise-rent" id="premise-rent" value="<?php echo $meta[1]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="premise-rent">Hyra/år</label>  
		    <input type="text" name="premise-rentyear" id="premise-rentyear" value="<?php echo $meta[2]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="premise-access">Tillträde</label>  
		    <input type="text" name="premise-access" id="premise-access" value="<?php echo $meta[3]; ?>" />
		</div>

		<div class="form-field">  
		    <label for="premise-address">Adress</label>  
		    <textarea name="premise-address" id="premise-address" cols="30" rows="5"><?php echo $meta[4]; ?></textarea>
		</div>

		<div class="form-field">  
		    <label for="premise-contact">Kontaktperson</label>  
		    <textarea name="premise-contact" id="premise-contact" cols="30" rows="5"><?php echo $meta[5]; ?></textarea>
		</div>
	
	</div>
	
	<?php

}

function googlemap_box_html() {

	global $post;

	$meta = array();
	$meta[] = get_post_meta($post->ID, 'googlemap-data', true);
	
	wp_nonce_field( 'googlemap-info', 'googlemap_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	</style>
	
	<div class="form-wrap">

		<div class="form-field">  
		    <label for="googlemap-data">Google Maps embed-kod</label>  
		    <textarea name="googlemap-data" id="googlemap-data" cols="30" rows="8"><?php echo $meta[0]; ?></textarea>
		</div>
	
	</div>
	
	<?php

}

function save_meta_box($post_id) {

    global $post;
    
    if (isset($_POST['apartmentproject_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['apartmentproject_wpnonce'], 'apartmentproject-info' ) )  
 			return $post_id;
   
    	if ( !current_user_can( 'edit_post', $post_id ) )  
    		return $post_id;
    		
    	if (!isset($_POST['apartmentproject-directlink']))
    	    update_post_meta( $post_id, 'apartmentproject-directlink', 0 );
    		
    	foreach ($_POST as $key => $value) {
    	
    		if (strpos($key, 'apartmentproject-') === 0) {
    		
    			update_post_meta( $post_id, $key, $value );
    		
    		}
    				
    	}
    
    }
    
    if (isset($_POST['apartment_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['apartment_wpnonce'], 'apartment-info' ) )  
 			return $post_id;
   
    	if ( !current_user_can( 'edit_post', $post_id ) )  
    		return $post_id;
    		
    	foreach ($_POST as $key => $value) {
    	
    		if (strpos($key, 'apartment-') === 0) {
    		
    			update_post_meta( $post_id, $key, $value );
    		
    		}
    				
    	}
    
    }
    
    if (isset($_POST['premise_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['premise_wpnonce'], 'premise-info' ) )  
 			return $post_id;
   
    	if ( !current_user_can( 'edit_post', $post_id ) )  
    		return $post_id;
    		
    	foreach ($_POST as $key => $value) {
    	
    		if (strpos($key, 'premise-') === 0) {
    		
    			update_post_meta( $post_id, $key, $value );
    		
    		}
    				
    	}
    
    }
    
    if (isset($_POST['references_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['references_wpnonce'], 'references-info' ) )  
 			return $post_id;
   
    	if ( !current_user_can( 'edit_post', $post_id ) )  
    		return $post_id;
    		
    	foreach ($_POST as $key => $value) {
    	
    		if (strpos($key, 'references-') === 0) {
    		
    			update_post_meta( $post_id, $key, $value );
    		
    		}
    				
    	}
    
    }
    
    if (isset($_POST['googlemap_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['googlemap_wpnonce'], 'googlemap-info' ) )  
 			return $post_id;
   
    	if ( !current_user_can( 'edit_post', $post_id ) )  
    		return $post_id;
    		
    	foreach ($_POST as $key => $value) {
    	
    		if (strpos($key, 'googlemap-') === 0) {
    		
    			update_post_meta( $post_id, $key, $value );
    		
    		}
    				
    	}
    
    }
    
    if (isset($_POST['page_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['page_wpnonce'], 'page-info' ) )  
 			return $post_id;
   
    	if ( !current_user_can( 'edit_page', $post_id ) )  
    		return $post_id;
    		
    	if (!isset($_POST['page-useaspuff']))
    	    update_post_meta( $post_id, 'page-useaspuff', 0 );
    		
    	if (!isset($_POST['page-showpufftitle']))
    	    update_post_meta( $post_id, 'page-showpufftitle', 0 );
    		
    	if (!isset($_POST['page-onlyimage']))
    	    update_post_meta( $post_id, 'page-onlyimage', 0 );
    		
    	if (!isset($_POST['page-exclude-mobile']))
    	    update_post_meta( $post_id, 'page-exclude-mobile', 0 );
    		
    	foreach ($_POST as $key => $value) {
    	
    		if (strpos($key, 'page-') === 0) {
    		
    			update_post_meta( $post_id, $key, $value );
    		
    		}
    				
    	}
    
    }
    
}

function add_apartment_meta_box() {
	//add_meta_box('apartment-box', 'Information', 'apartment_box_html', 'hyresratt', 'side', 'low');
	//add_meta_box('googlemap-box', 'Karta', 'googlemap_box_html', 'hyresratt', 'normal', 'low');
}

function add_premise_meta_box() {
	add_meta_box('premise-box', 'Information', 'premise_box_html', 'lokal', 'side', 'low');
	add_meta_box('googlemap-box', 'Karta', 'googlemap_box_html', 'lokal', 'normal', 'low');
}

function add_references_meta_box() {
	add_meta_box('googlemap-box', 'Karta', 'googlemap_box_html', 'fastighet', 'normal', 'low');
}

function register_my_menus() {
	
	register_nav_menu( 'header', __( 'Sidhuvud' ) );
	register_nav_menu( 'main-menu', __( 'Huvudmeny' ) );
	register_nav_menu( 'submenu-fastigheter', __( 'Våra fastigheter' ) );
	register_nav_menu( 'submenu-hyresratter', __( 'Hyresrätter' ) );
	register_nav_menu( 'submenu-lokaler', __( 'Lokaler' ) );

}

function build_taxonomies() {

	register_taxonomy( 'avdelning', array('frontbild', 'frontpuff'), array( 'hierarchical' => true, 'label' => 'Avdelning', 'query_var' => true, 'rewrite' => array('slug' => 'avdelning') ) );

	register_taxonomy( 'lagenhetsstatus', array('hyresratt'), array( 'hierarchical' => true, 'label' => 'Lägenhetsstatus', 'query_var' => true, 'rewrite' => array('slug' => 'lagenhetsstatus') ) );

	register_taxonomy( 'lokaltyp', array('lokal'), array( 'hierarchical' => true, 'label' => 'Typ av lokal', 'query_var' => true, 'rewrite' => array('slug' => 'lagenhetsstatus') ) );

}

function hb_options_general() {

	?>
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Allmänt</h2>
		
		<?php if (isset($_GET['settings-updated'])): ?>
		<div id="message" class="updated"><p><strong>Uppgifterna sparades!</strong></p></div>  
		<?php endif; ?>
		
		<form method="post" action="options.php">
		
			<?php settings_fields( 'hb-general' ); ?>
			
			<p>
				<strong>Kontaktuppgifter i sidfot</strong><br />
				<textarea name="hb-footer-text" cols="75" rows="5"><?php echo get_option('hb-footer-text'); ?></textarea>
			</p>
			
			<p>
				<strong>Text om inga lediga lägenheter</strong><br />
				<textarea name="hb-no-free-apartments" cols="75" rows="5"><?php echo get_option('hb-no-free-apartments'); ?></textarea>
			</p>
			
			<p>
				<strong>Text om inga lediga lokaler</strong><br />
				<textarea name="hb-no-free-premises" cols="75" rows="5"><?php echo get_option('hb-no-free-premises'); ?></textarea>
			</p>
			
			<p>
				<strong>E-post intresseanmälan hyresrätter</strong><br />
				<input size="30" type="text" name="hb-email-interest-apts" value="<?php echo get_option('hb-email-interest-apts'); ?>" placeholder="maria.gustavsson@hokerumbygg.se" />
			</p>
			
			<p>
				<strong>E-post intresseanmälan lokaler</strong><br />
				<input size="30" type="text" name="hb-email-interest-premises" value="<?php echo get_option('hb-email-interest-premises'); ?>" placeholder="maria.gustavsson@hokerumbygg.se" />
			</p>
			
			<p>
				<strong>E-post felanmälan hyresrätter</strong><br />
				<input size="30" type="text" name="hb-email-faults-apts" value="<?php echo get_option('hb-email-faults-apts'); ?>" placeholder="maria.gustavsson@hokerumbygg.se" />
			</p>
			
			<p>
				<strong>E-post felanmälan lokaler</strong><br />
				<input size="30" type="text" name="hb-email-faults-premises" value="<?php echo get_option('hb-email-faults-premises'); ?>" placeholder="maria.gustavsson@hokerumbygg.se" />
			</p>
			
			<p>
				<input type="submit" value="Spara" class="button-primary" />
			</p>
		
		</form>
		
	</div>	
	<?php

}

function hb_options_interest_single() {

	global $wpdb;
	
	$id = intval($_GET['id']);
	
	$sql = "UPDATE hb_interest_new
			SET `read` = 1
			WHERE id = {$id}";
	$wpdb->query($sql);
	
	$sql = "SELECT i.*, in.note
			FROM hb_interest_new i
			LEFT OUTER JOIN hb_interest_notes `in` ON i.id = in.int_id
			WHERE i.id = {$id}";
	$i = $wpdb->get_row($sql);
	?>
	
	<style type="text/css">
	fieldset {
		background: #eee;
		border: 1px solid #ccc;
		margin-bottom: 1em;
		padding: 1.5em;
		max-width: 100%;
		
		box-sizing: border-box;
		-moz-box-sizing: border-box;
	}
	
		fieldset * {
			box-sizing: border-box;
			-moz-box-sizing: border-box;
		}
	
		fieldset legend {
			color: #333;
			font-family: sans-serif;
			font-size: 1em;
		}
		
		fieldset label {
			color: #666;
			display: block;
			font-family: sans-serif;
			font-size: .9em;
		}
		
		fieldset .full,
		fieldset .half {
			margin-bottom: 1em;
		}
		fieldset .full:last-of-type,
		fieldset .half:last-of-type { margin-bottom: 0; }
		
			fieldset .half .cell {
				float: left;
				width: 50%;
			}
			fieldset .half .cell:first-of-type { padding-right: 1em; }
			fieldset .half .cell:last-of-type { padding-left: 1em; }
			
		fieldset input[type=text],
		fieldset textarea {
			border: 1px solid #ddd;
			color: #444;
			font-family: sans-serif;
			outline: none;
			padding: .4em .6em;
			width: 100%;
		}
		
		fieldset textarea {
			height: 100px;
		}
		
		fieldset select {
			width: 100%;
		}
		
		fieldset .error {
			background: #ffe2e7;
			border-color: #ff8da1 !important;
		}
		
		fieldset input:disabled,
		fieldset textarea:disabled {
			background: #eee;
			color: #888;
		}
		
	.interest-data {
		max-width: 1024px;
	}
	
	.wrap .notes textarea {
		height: 300px;
		max-width: 1024px;
		width: 100%;
	}
	
	fieldset.personal {
		position: relative;
	}
	
	fieldset.personal .dashicons {
		font-size: 5em;
		position: absolute;
		top: -.35em;
		right: .1em;
	}
	fieldset.personal .dashicons.status-yellow {
		color: #ffe800;
	}
	fieldset.personal .dashicons.status-red {
		color: red;
	}
	fieldset.personal .dashicons.status-green {
		color: green;
	}
	
	.clearfix:before, .clearfix:after { content: ""; display: table; }
	.clearfix:after { clear: both; }
	.clearfix { *zoom: 1; }
	</style>
	
	<div class="wrap">
	
		<h2>Intresseanmälan</h2>
		
		<br />
	
		<p>
			<a href="/wp-admin/admin.php?page=hb-options-interests-new">&laquo; Tillbaka</a>
		</p>
		
		<div class="interest-data">
		
			<fieldset class="personal">
			
				<span class="dashicons dashicons-info status-<?php echo $i->status; ?>"></span>
			
			    <legend>Bostadssökande</legend>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-firstname">Förnamn*</label>
			    		<input type="text" name="apt-firstname" id="apt-firstname" class="required" data-valid="notEmpty" value="<?php echo $i->firstname; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-lastname">Efternamn*</label>
			    		<input type="text" name="apt-lastname" id="apt-lastname" class="required" data-valid="notEmpty" value="<?php echo $i->lastname; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-birthdate">Födelsedag*</label>
			    		<input type="text" name="apt-birthdate" id="apt-birthdate" class="required" placeholder="yyyy-mm-dd" data-valid="birthdate" value="<?php echo $i->birthdate; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-address">Adress*</label>
			    		<input type="text" name="apt-address" id="apt-address" class="required" data-valid="notEmpty" value="<?php echo $i->address; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-postalcode">Postnummer*</label>
			    		<input type="text" name="apt-postalcode" id="apt-postalcode" class="required" data-valid="numbers" value="<?php echo $i->postalcode; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-city">Postort*</label>
			    		<input type="text" name="apt-city" id="apt-city" class="required" data-valid="notEmpty" value="<?php echo $i->city; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-phone">Telefon*</label>
			    		<input type="text" name="apt-phone" id="apt-phone" class="required" data-valid="numbers" value="<?php echo $i->phone; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-mail">E-post</label>
			    		<input type="text" name="apt-mail" id="apt-mail" data-valid="mail" value="<?php echo $i->mail; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-marital-status">Civilstånd</label>
			    		<input type="text" name="apt-marital-status" id="apt-marital-status" value="<?php echo $i->marital_status; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-occupation">Yrke</label>
			    		<input type="text" name="apt-occupation" id="apt-occupation" value="<?php echo $i->occupation; ?>" />
			    	</div>
			    
			    </div>
			    
			</fieldset>
			
			<fieldset>
			
			    <legend>Bostadsönskemål</legend>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-rooms">Antal rum</label>
			    		<select name="apt-rooms" id="apt-rooms">
			    			<option value="Ingen betydelse"><?php echo $i->rooms; ?></option>
			    		</select>
			    	</div>
			    	<div class="cell">
			    		<label for="apt-size">Antal kvadratmeter</label>
			    		<select name="apt-size" id="apt-size">
			    			<option value="Ingen betydelse"><?php echo $i->size; ?></option>
			    		</select>
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-wished-place">Stad eller gata</label>
			    		<select name="apt-wished-place" id="apt-wished-place">
			    			<option value="Ingen betydelse"><?php echo $i->wished_place; ?></option>
			    		</select>
			    	</div>
			    
			    	<div class="cell">
			    		<label for="apt-apartment">Lägenhet</label>
			    		<select name="apt-apartment" id="apt-apartment">
			    			<option value="Ingen betydelse"><?php echo $i->apartment; ?></option>
			    		</select>
			    	</div>
			    
			    </div>
			    
			</fieldset>
			
			<fieldset>
			
			    <legend>Arbete</legend>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-hired-since">Anställd sedan år</label>
			    		<input type="text" name="apt-hired-since" id="apt-hired-since" value="<?php echo $i->hired_since; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-salary">Årsinkomst</label>
			    		<input type="text" name="apt-salary" id="apt-salary" value="<?php echo $i->salary; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-employer">Arbetsgivare</label>
			    		<input type="text" name="apt-employer" id="apt-employer" value="<?php echo $i->employer; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-employer-address">Adress (arbetsgivare)</label>
			    		<input type="text" name="apt-employer-address" id="apt-employer-address" value="<?php echo $i->employer_address; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-employer-postalcode">Postnummer (arbetsgivare)</label>
			    		<input type="text" name="apt-employer-postalcode" id="apt-employer-postalcode" value="<?php echo $i->employer_postalcode; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-employer-city">Arbetsgivare (postort)</label>
			    		<input type="text" name="apt-employer-city" id="apt-employer-city" value="<?php echo $i->employer_city; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-employer-phone">Telefon (arbetsgivare)</label>
			    		<input type="text" name="apt-employer-phone" id="apt-employer-phone" value="<?php echo $i->employer_phone; ?>" />
			    	</div>
			    	<div class="cell">
			    	</div>
			    
			    </div>
			    
			</fieldset>
			
			<fieldset>
			
			    <legend>Övrigt</legend>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-current-living">Nuvarande bostadsförhållande</label>
			    		<input type="text" name="apt-current-living" id="apt-current-living" value="<?php echo $i->current_living; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-landlord">Nuvarandes hyresvärd</label>
			    		<input type="text" name="apt-landlord" id="apt-landlord" value="<?php echo $i->landlord; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-landlord-phone">Telefon (nuvarande hyresvärd)</label>
			    		<input type="text" name="apt-landlord-phone" id="apt-landlord-phone" value="<?php echo $i->landlord_phone; ?>" />
			    	</div>
			    	<div class="cell">
			    		<label for="apt-adults-count">Antal vuxna</label>
			    		<select name="apt-adults-count" id="apt-adults-count">
			    			<option><?php echo $i->adults_count; ?></option>
			    		</select>
			    	</div>
			    
			    </div>
			    
			    <div class="half clearfix">
			    
			    	<div class="cell">
			    		<label for="apt-kids-count">Antal barn</label>
			    		<select name="apt-kids-count" id="apt-kids-count">
			    			<option><?php echo $i->kids_count; ?></option>
			    		</select>
			    	</div>
			    	<div class="cell">
			    		<label for="apt-kids-born">Barnens födelseår</label>
			    		<input type="text" name="apt-kids-born" id="apt-kids-born" value="<?php echo $i->kids_born; ?>" />
			    	</div>
			    
			    </div>
			    
			    <div class="full">
			    	<div class="cell">
			    		<input type="checkbox" name="apt-move-short-notice" id="apt-move-short-notice" value="1"<?php if ($i->move_short_notice == 1): ?> checked="checked"<?php endif; ?> />
			    		<label for="apt-move-short-notice" style="display: inline;">Kan flytta med kort varsel</label>
			    	</div>
			    </div>
			    
			    <div class="full">
			    	<div class="cell">
			    	
			    		<label for="apt-reason-interest">Anledning till intresseanmälan</label>
			    		<textarea name="apt-reason-interest" id="apt-reason-interest" cols="30" rows="10"><?php echo $i->reason_interest; ?></textarea>
			    	
			    	</div>
			    </div>
			    
			    <div class="full">
			    	<div class="cell">
			    	
			    		<label for="apt-message">Meddelande</label>
			    		<textarea name="apt-message" id="apt-message" cols="30" rows="10"><?php echo $i->message; ?></textarea>
			    	
			    	</div>
			    </div>
			    
			    <div class="full">
			    	<div class="cell">
			    		<input type="checkbox" name="apt-other-info" id="apt-other-info" value="1"<?php if ($i->other_info == 1): ?> checked="checked"<?php endif; ?> />
			    		<label for="apt-other-info" style="display: inline;">Jag kan tänka mig att få annan information från Hökerum Fastigheter</label>
			    	</div>
			    </div>
			    
			</fieldset>
		
		</div>
		
		<br />
		
		<form class="notes" data-id="<?php echo $i->id; ?>">
		
			<h3>Anteckningar</h3>
		
			<p>
				<textarea cols="30" rows="10"><?php echo $i->note; ?></textarea>
			</p>
			
			<p>
				<input type="submit" class="button-primary" value="Spara" />
			</p>
		
		</form>
	
		<br />
	
		<p>
			<a href="/wp-admin/admin.php?page=hb-options-interests-new">&laquo; Tillbaka</a>
		</p>
	
	</div>
	
	<script type="text/javascript">
	(function($) {
	
		$(function() {
		
			$('input, textarea', $('.interest-data')).bind('keyup keydown', function(e) { e.preventDefault(); });
		
		});
	
	})(jQuery);
	
	(function($) {
	
		$(function() {
		
			var form = $('form.notes');
			var button = form.find('input:submit');
			var textarea = form.find('textarea');
			var id = form.data('id');
			
			form.submit(function(e) {
			
				e.preventDefault();
				
				var note = $.trim(textarea.val());
				
				button.attr('disabled', 'disabled');
				$.post('/ajax/interest-notes.php', { intid: id, note: note }, function() {
				
					button.removeAttr('disabled');
				
				});
			
			});
			
		});
	
	})(jQuery);
	</script>
	<?php

}

function hb_options_interests_new() {

	global $wpdb;
	
	$perPage = 100;
	$page = isset($_GET['intpage']) ? intval($_GET['intpage']) : 1;
	$offset = $perPage * ($page-1);
	
	if (isset($_GET['del'])) {
	
		$delID = intval($_GET['del']);
		
		$sql = "DELETE FROM hb_interest_new
				WHERE id = {$delID}";
		$wpdb->query($sql);
	
	}
	
	$sql = "SELECT SQL_CALC_FOUND_ROWS id, firstname, lastname, address, postalcode, city, phone, mail, 
				   rooms, size, wished_place, apartment, `read`, `status`, created
			FROM hb_interest_new
			ORDER BY created DESC
			LIMIT {$perPage}
			OFFSET {$offset}";
	$interests = $wpdb->get_results($sql);
	
	$postsFound = $wpdb->get_var('SELECT FOUND_ROWS() count');
	$pageCount = ceil($postsFound/$perPage);
	$page = ($page > $pageCount) ? $pageCount : $page;

	?>
	
	<style type="text/css">
	.interests .unread td {
		font-weight: bold;
	}
	
	.interests .actions {
		width: 150px;
	}
	
	.interests .date {
		width: 130px;
	}
	
	.interests .info {
		display: none;
	}
	
	.interests th.status {
		width: 130px;
	}
	
	.interests button {
		font-weight: normal;
	}
	
	.interests form.status {
		
	}
	
	.interests form.status div {
		float: left;
		line-height: 0;
		margin-right: 5px;
		padding: 4px;
	}
	.interests form.status div.yellow {
		background: #ffe800;
	}
	.interests form.status div.red {
		background: red;
	}
	.interests form.status div.green {
		background: green;
	}
	
	.interests form.status input {
		margin: 0;
	}
	
	.clearfix:before, .clearfix:after { content: ""; display: table; }
	.clearfix:after { clear: both; }
	.clearfix { *zoom: 1; }
	</style>
	
	<div class="wrap">
	
		<h2>Intresseanmälningar</h2>
		
		<p>
			<a href="/wp-admin/admin.php?page=hb-options-interests-search" class="button-primary">Sök och filtrera</a>
		</p>
		
		<?php if (isset($_GET['del'])): ?>
		<div id="message" class="updated under-h2"><p><strong>Intresseanmälan togs bort!</strong></p></div>  
		<?php endif; ?>
		
		<p>Här ser du intresseanmälningar som inkommit till systemet.</p>
		
		<div class="tablenav top">
		
			<div class="tablenav-pages">
			
				<span class="displaying-num"><?php echo $postsFound; ?> poster</span>
				
				<span class="pagination-links">
				
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=1" class="first-page<?php if ($page==1): ?> disabled<?php endif; ?>">«</a>
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=<?php echo $page-1; ?>" class="prev-page<?php if ($page==1): ?> disabled<?php endif; ?>">‹</a>
					
					<span class="paging-input">
					
						<input type="text" class="current-page" size="1" value="<?php echo $page; ?>" />
						 av 
						<span class="total-pages"><?php echo $pageCount; ?></span>
					
					</span>
					
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=<?php echo $page+1; ?>" class="next-page<?php if ($page==$pageCount): ?> disabled<?php endif; ?>">›</a>
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=<?php echo $pageCount; ?>" class="last-page<?php if ($page==$pageCount): ?> disabled<?php endif; ?>">»</a>
				
				</span>
			
			</div>
		
		</div>
		
		<table class="wp-list-table widefat fixed posts interests">
		
			<thead>
				<tr>
					<th>Namn</th>
					<th>Kontaktuppg.</th>
					<th>Adress</th>
					<th>Önskemål</th>
					<th class="status">Status</th>
					<th class="date">Inkommen</th>
					<th class="actions"></th>
				</tr>
			</thead>
		
			<tfoot>
				<tr>
					<th>Namn</th>
					<th>Kontaktuppg</th>
					<th>Adress</th>
					<th>Önskemål</th>
					<th class="status">Status</th>
					<th class="date">Inkommen</th>
					<th class="actions"></th>
				</tr>
			</tfoot>
			
			<tbody>
				
				<?php $counter=1; foreach ($interests as $i): ?>
				<tr class="interest-entry<?php if (!$i->read): ?> unread<?php endif; ?><?php if ($counter%2 == 1): ?> alternate<?php endif; ?>">
					<td><?php echo $i->firstname; ?> <?php echo $i->lastname; ?></td>
					<td><?php echo $i->phone; ?><?php if (!empty($i->mail)): ?><br /><a href="mailto:<?php echo $i->mail; ?>"><?php echo $i->mail; ?></a><?php endif; ?></td>
					<td>
						<?php echo $i->address; ?><br />
						<?php echo $i->postalcode; ?> <?php echo $i->city; ?>
					</td>
					<td>
						<div class="info-toggle">
							<a href="#">Visa information</a>
						</div>
						<div class="info">
							<a href="#">Dölj</a><br /><br />
							<strong>Rum:</strong> <?php echo $i->rooms; ?><br />
							<strong>Storlek:</strong> <?php echo $i->size; ?><br />
							<strong>Stad/gata:</strong> <?php echo $i->wished_place; ?><br />
							<strong>Lägenhet:</strong> <?php echo $i->apartment; ?>
						</div>
					</td>
					<td class="status">
						<form class="status clearfix" data-id="<?php echo $i->id; ?>">
							<div class="none"><input type="radio" name="status" value="none"<?php if ($i->status == 'none'): ?> checked="checked"<?php endif; ?> /></div>
							<div class="green"><input type="radio" name="status" value="green"<?php if ($i->status == 'green'): ?> checked="checked"<?php endif; ?> /></div>
							<div class="yellow"><input type="radio" name="status" value="yellow"<?php if ($i->status == 'yellow'): ?> checked="checked"<?php endif; ?> /></div>
							<div class="red"><input type="radio" name="status" value="red"<?php if ($i->status == 'red'): ?> checked="checked"<?php endif; ?> /></div>
						</form>
					</td>
					<td class="date"><?php echo $i->created; ?></td>
					<td class="actions">
						<button class="delete button-secondary" data-id="<?php echo $i->id; ?>">Ta bort</button> &nbsp;
						<button class="read-more button-primary" data-id="<?php echo $i->id; ?>">Läs mer</button>
					</td>
				</tr>
				<?php $counter++; endforeach; ?>
				
			</tbody>
		
		</table>
		
		<div class="tablenav bottom">
		
			<div class="tablenav-pages">
			
				<span class="displaying-num"><?php echo $postsFound; ?> poster</span>
				
				<span class="pagination-links">
				
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=1" class="first-page<?php if ($page==1): ?> disabled<?php endif; ?>">«</a>
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=<?php echo $page-1; ?>" class="prev-page<?php if ($page==1): ?> disabled<?php endif; ?>">‹</a>
					
					<span class="paging-input">
					
						<input type="text" class="current-page" size="1" value="<?php echo $page; ?>" />
						 av 
						<span class="total-pages"><?php echo $pageCount; ?></span>
					
					</span>
					
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=<?php echo $page+1; ?>" class="next-page<?php if ($page==$pageCount): ?> disabled<?php endif; ?>">›</a>
					<a href="/wp-admin/admin.php?page=hb-options-interests-new&intpage=<?php echo $pageCount; ?>" class="last-page<?php if ($page==$pageCount): ?> disabled<?php endif; ?>">»</a>
				
				</span>
			
			</div>
		
		</div>
	
	</div>
	
	<script type="text/javascript">
	(function($) {
	
		$(function() {
		
			$('.interests .info-toggle a').click(function(e) {
			
				e.preventDefault();
			
				var obj = $(this);
				
				obj.closest('td').children('div').toggle();
			
			});
			
			$('.interests .info a').click(function(e) {
			
				e.preventDefault();
			
				var obj = $(this);
				
				obj.closest('td').children('div').toggle();
			
			});
			
			$('.interests .read-more').click(function() {
			
				var obj = $(this);
				
				window.location = '/wp-admin/admin.php?page=hb-options-interest-single&id='+obj.data('id');
			
			});
			
			$('.interests .delete').click(function() {
			
				if (!confirm('Vill du verkligen ta bort intresseanmälan?'))
					return false;
			
				var obj = $(this);
				
				window.location = '/wp-admin/admin.php?page=hb-options-interests-new&del='+obj.data('id');
			
			});
			
			$('form.status input:radio').click(function() {
			
				var input = $(this);
				var status = input.val();
				var id = input.closest('form').data('id');
			
				$.post('/ajax/interest-status.php', { intid: id, status: status });
			
			});
			
			$('input.current-page').focus(function() {
			
				$(this).select();
			
			});
			
			$('input.current-page').keyup(function(e) {
			
				var key = e.which;
				
				if (key==13) {
				
					var page = parseInt($(this).val());
					page = (page<1) ? 1 : page;
					
					window.location = '/wp-admin/admin.php?page=hb-options-interests-new&intpage='+page;
				
				}
			
			});
		
		});
	
	})(jQuery);
	</script>
	
	<?php

}

function hb_options_interests_search() {

	global $wpdb;
	
	if (isset($_GET['interest-search'])) {
		$sql = "SELECT *
				FROM hb_interest_new
				[filter]
				ORDER BY created DESC";
		
		$filter = array();
		
		if (!empty($_GET['interest-firstname']))
			$filter[] = "firstname = '{$_GET['interest-firstname']}'";
		
		if (!empty($_GET['interest-lastname']))
			$filter[] = "lastname = '{$_GET['interest-lastname']}'";
		
		if (!empty($_GET['interest-birthdate']))
			$filter[] = "birthdate = '{$_GET['interest-birthdate']}'";
		
		if (!empty($_GET['interest-phone']))
			$filter[] = "phone = '{$_GET['interest-phone']}'";
		
		if (!empty($_GET['interest-mail']))
			$filter[] = "mail = '{$_GET['interest-mail']}'";
		
		if (!empty($_GET['interest-salary']))
			$filter[] = "salary = '{$_GET['interest-salary']}'";
		
		if (!empty($_GET['interest-date']))
			$filter[] = "created LIKE '{$_GET['interest-date']}%'";
		
		if (!empty($_GET['interest-wished-place']))
			$filter[] = "wished_place LIKE '%{$_GET['interest-wished-place']}%'";
		
		if ($_GET['interest-rooms'] != 'false')
			$filter[] = "rooms = '{$_GET['interest-rooms']}'";
		
		if ($_GET['interest-size'] != 'false')
			$filter[] = "size = '{$_GET['interest-size']}'";
		
		if ($_GET['interest-status'] != 'false')
			$filter[] = "`status` = '{$_GET['interest-status']}'";
		
		if ($_GET['interest-short-notice'] != 'false')
			$filter[] = "move_short_notice = {$_GET['interest-short-notice']}";
		
		$sql = str_replace('[filter]', 'WHERE ' . implode(' AND ', $filter), $sql);
		
		$interests = $wpdb->get_results($sql);
	}
	?>
	<style type="text/css">
	.interests .unread td {
		font-weight: bold;
	}
	
	.interests .actions {
		width: 150px;
	}
	
	.interests .date {
		width: 130px;
	}
	
	.interests .info {
		display: none;
	}
	
	.interests th.status {
		width: 130px;
	}
	
	.interests button {
		font-weight: normal;
	}
	
	.interests form.status {
		
	}
	
	.interests form.status div {
		float: left;
		line-height: 0;
		margin-right: 5px;
		padding: 4px;
	}
	.interests form.status div.yellow {
		background: #ffe800;
	}
	.interests form.status div.red {
		background: red;
	}
	.interests form.status div.green {
		background: green;
	}
	
	.interests form.status input {
		margin: 0;
	}
	
	.clearfix:before, .clearfix:after { content: ""; display: table; }
	.clearfix:after { clear: both; }
	.clearfix { *zoom: 1; }
	
	form.search {
		background: none;
	}
	
	form.search input,
	form.search select {
		margin: 0;
		width: 200px;
	}
	
	form.search input[type=submit] {
		width: auto;
	}
	
	form.search strong {
		display: block;
		margin-bottom: .25em;
	}
	
	form.search td {
		padding: 0 3em .5em 0;
	}
	</style>
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Sök intresseanmälan</h2>
		
		<form class="search" action="/wp-admin/admin.php" method="get">
		
			<input type="hidden" name="page" value="hb-options-interests-search" />
			<input type="hidden" name="interest-search" value="true" />
		
			<table>
				<tr>
					<td>
						<strong>Förnamn</strong>
						<input type="text" name="interest-firstname" value="<?php echo $_GET['interest-firstname']; ?>" />
					</td>
					<td>
						<strong>Efternamn</strong>
						<input type="text" name="interest-lastname" value="<?php echo $_GET['interest-lastname']; ?>" />
					</td>
					<td>
						<strong>Födelsedag</strong>
						<input type="text" name="interest-birthdate" value="<?php echo $_GET['interest-birthdate']; ?>" />
					</td>
				</tr>
				<tr>
					<td>
						<strong>Telefon</strong>
						<input type="text" name="interest-phone" value="<?php echo $_GET['interest-phone']; ?>" />
					</td>
					<td>
						<strong>Inkomst</strong>
						<input type="text" name="interest-salary" value="<?php echo $_GET['interest-salary']; ?>" />
					</td>
					<td>
						<strong>Status</strong>
						<select name="interest-status">
							<option value="false"<?php if ($_GET['interest-status'] == 'false'): ?> selected="selected"<?php endif; ?>>Visa alla</option>
							<option value="none"<?php if ($_GET['interest-status'] == 'none'): ?> selected="selected"<?php endif; ?>>Omärkta</option>
							<option value="green"<?php if ($_GET['interest-status'] == 'green'): ?> selected="selected"<?php endif; ?>>Grön</option>
							<option value="yellow"<?php if ($_GET['interest-status'] == 'yellow'): ?> selected="selected"<?php endif; ?>>Gul</option>
							<option value="red"<?php if ($_GET['interest-status'] == 'red'): ?> selected="selected"<?php endif; ?>>Röd</option>
						</select>
					</td>
				</tr>
				<tr>
					<td>
						<strong>E-post</strong>
						<input type="text" name="interest-mail" value="<?php echo $_GET['interest-mail']; ?>" />
					</td>
					<td>
						<strong>Datum</strong>
						<input type="text" name="interest-date" value="<?php echo $_GET['interest-date']; ?>" />
					</td>
					<td>
						<strong>Kort varsel</strong>
						<select name="interest-short-notice">
							<option value="false"<?php if ($_GET['interest-short-notice'] == 'false'): ?> selected="selected"<?php endif; ?>>Visa alla</option>
							<option value="1"<?php if ($_GET['interest-short-notice'] == '1'): ?> selected="selected"<?php endif; ?>>Ja</option>
							<option value="0"<?php if ($_GET['interest-short-notice'] == '0'): ?> selected="selected"<?php endif; ?>>Nej</option>
						</select>
					</td>
				</tr>
				<tr>
					<td>
						<strong>Område</strong>
						<input type="text" name="interest-wished-place" value="<?php echo $_GET['interest-wished-place']; ?>" />
					</td>
					<td>
						<strong>Antal rum</strong>
						<select name="interest-rooms">
							<option value="false"<?php if ($_GET['interest-rooms'] == 'false'): ?> selected="selected"<?php endif; ?>>Visa alla</option>
							<option value="Ingen betydelse"<?php if ($_GET['interest-rooms'] == 'Ingen betydelse'): ?> selected="selected"<?php endif; ?>>Ingen betydelse</option>
							<option value="1"<?php if ($_GET['interest-rooms'] == '1'): ?> selected="selected"<?php endif; ?>>1</option>
							<option value="2"<?php if ($_GET['interest-rooms'] == '2'): ?> selected="selected"<?php endif; ?>>2</option>
							<option value="3"<?php if ($_GET['interest-rooms'] == '3'): ?> selected="selected"<?php endif; ?>>3</option>
							<option value="4"<?php if ($_GET['interest-rooms'] == '4'): ?> selected="selected"<?php endif; ?>>4</option>
							<option value="5+"<?php if ($_GET['interest-rooms'] == '5+'): ?> selected="selected"<?php endif; ?>>5 eller fler</option>
						</select>
					</td>
					<td>
						<strong>Antal kvadratmeter</strong>
						<select name="interest-size">
							<option value="false"<?php if ($_GET['interest-size'] == 'false'): ?> selected="selected"<?php endif; ?>>Visa alla</option>
							<option value="Ingen betydelse"<?php if ($_GET['interest-size'] == 'Ingen betydelse'): ?> selected="selected"<?php endif; ?>>Ingen betydelse</option>
							<option value="0-30 kvm"<?php if ($_GET['interest-size'] == '0-30 kvm'): ?> selected="selected"<?php endif; ?>>0-30 kvm</option>
							<option value="30-50 kvm"<?php if ($_GET['interest-size'] == '30-50 kvm'): ?> selected="selected"<?php endif; ?>>30-50 kvm</option>
							<option value="50-70 kvm"<?php if ($_GET['interest-size'] == '50-70 kvm'): ?> selected="selected"<?php endif; ?>>50-70 kvm</option>
							<option value="70+ kvm"<?php if ($_GET['interest-size'] == '70+ kvm'): ?> selected="selected"<?php endif; ?>>70- kvm</option>
						</select>
					</td>
				</tr>
			</table>
			
			<p>
				<input class="button-primary" type="submit" value="Sök" />
			</p>
		
		</form>
		
		<?php if (isset($_GET['interest-search'])): ?>
		<table class="wp-list-table widefat fixed posts interests">
		
			<thead>
				<tr>
					<th>Namn</th>
					<th>Kontaktuppg.</th>
					<th>Adress</th>
					<th>Önskemål</th>
					<th class="status">Status</th>
					<th class="date">Inkommen</th>
					<th class="actions"></th>
				</tr>
			</thead>
		
			<tfoot>
				<tr>
					<th>Namn</th>
					<th>Kontaktuppg</th>
					<th>Adress</th>
					<th>Önskemål</th>
					<th class="status">Status</th>
					<th class="date">Inkommen</th>
					<th class="actions"></th>
				</tr>
			</tfoot>
			
			<tbody>
				
				<?php $counter=1; foreach ($interests as $i): ?>
				<tr class="interest-entry<?php if (!$i->read): ?> unread<?php endif; ?><?php if ($counter%2 == 1): ?> alternate<?php endif; ?>">
					<td><?php echo $i->firstname; ?> <?php echo $i->lastname; ?></td>
					<td><?php echo $i->phone; ?><?php if (!empty($i->mail)): ?><br /><a href="mailto:<?php echo $i->mail; ?>"><?php echo $i->mail; ?></a><?php endif; ?></td>
					<td>
						<?php echo $i->address; ?><br />
						<?php echo $i->postalcode; ?> <?php echo $i->city; ?>
					</td>
					<td>
						<div class="info-toggle">
							<a href="#">Visa information</a>
						</div>
						<div class="info">
							<a href="#">Dölj</a><br /><br />
							<strong>Rum:</strong> <?php echo $i->rooms; ?><br />
							<strong>Storlek:</strong> <?php echo $i->size; ?><br />
							<strong>Stad/gata:</strong> <?php echo $i->wished_place; ?><br />
							<strong>Lägenhet:</strong> <?php echo $i->apartment; ?>
						</div>
					</td>
					<td class="status">
						<form class="status clearfix" data-id="<?php echo $i->id; ?>">
							<div class="none"><input type="radio" name="status" value="none"<?php if ($i->status == 'none'): ?> checked="checked"<?php endif; ?> /></div>
							<div class="green"><input type="radio" name="status" value="green"<?php if ($i->status == 'green'): ?> checked="checked"<?php endif; ?> /></div>
							<div class="yellow"><input type="radio" name="status" value="yellow"<?php if ($i->status == 'yellow'): ?> checked="checked"<?php endif; ?> /></div>
							<div class="red"><input type="radio" name="status" value="red"<?php if ($i->status == 'red'): ?> checked="checked"<?php endif; ?> /></div>
						</form>
					</td>
					<td class="date"><?php echo $i->created; ?></td>
					<td class="actions">
						<button class="delete button-secondary" data-id="<?php echo $i->id; ?>">Ta bort</button> &nbsp;
						<button class="read-more button-primary" data-id="<?php echo $i->id; ?>">Läs mer</button>
					</td>
				</tr>
				<?php $counter++; endforeach; ?>
				
			</tbody>
		
		</table>
		<?php endif; ?>
		
	</div>
	
	<script type="text/javascript">
	(function($) {
	
		$(function() {
		
			$('.interests .info-toggle a').click(function(e) {
			
				e.preventDefault();
			
				var obj = $(this);
				
				obj.closest('td').children('div').toggle();
			
			});
			
			$('.interests .info a').click(function(e) {
			
				e.preventDefault();
			
				var obj = $(this);
				
				obj.closest('td').children('div').toggle();
			
			});
			
			$('.interests .read-more').click(function() {
			
				var obj = $(this);
				
				window.location = '/wp-admin/admin.php?page=hb-options-interest-single&id='+obj.data('id');
			
			});
			
			$('.interests .delete').click(function() {
			
				if (!confirm('Vill du verkligen ta bort intresseanmälan?'))
					return false;
			
				var obj = $(this);
				
				window.location = '/wp-admin/admin.php?page=hb-options-interests-new&del='+obj.data('id');
			
			});
			
			$('form.status input:radio').click(function() {
			
				var input = $(this);
				var status = input.val();
				var id = input.closest('form').data('id');
			
				$.post('/ajax/interest-status.php', { intid: id, status: status });
			
			});
		
		});
	
	})(jQuery);
	</script>
	<?php

}

function hb_options_interests() {

	global $wpdb;
	
	// Remove apt interest
	if (isset($_POST['action']) && $_POST['action'] == 'remove-interest') {
	
		$id = intval($_POST['interest-id']);
		$sql = "DELETE FROM hb_interest
				WHERE id = {$id}";
		$result = $wpdb->query($sql);
		
		if ($result)
			$deletedInterest = true;
	
	}
	
	// Remove premise interest
	if (isset($_POST['action']) && $_POST['action'] == 'remove-interest-premise') {
	
		$id = intval($_POST['interest-id']);
		$sql = "DELETE FROM hb_interest_premise
				WHERE id = {$id}";
		$result = $wpdb->query($sql);
		
		if ($result)
			$deletedInterest = true;
	
	}

	// Interests for apartments
	$sql = "SELECT i.*, p.post_title
			FROM hb_interest i
			LEFT OUTER JOIN wp_posts p ON p.ID = i.apartment_id
			WHERE i.project_id = 0
			ORDER BY created";
	$apts = $wpdb->get_results($sql);
	
	// Interests for premises
	$sql = "SELECT i.*, p.post_title
			FROM hb_interest_premise i
			LEFT OUTER JOIN wp_posts p ON p.ID = i.premise_id
			ORDER by created";
	$premises = $wpdb->get_results($sql);

	?>
	<div class="wrap">
	
		<?php if ($deletedInterest): ?>
		<div id="message" class="updated"><p><strong>Intresseanmälan togs bort!</strong></p></div>  
		<?php endif; ?>
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Intresseanmälningar</h2>
		
		<p>Här ser du vilka som anmält intresse för lägenheter.</p>
		
		<style type="text/css">
		table.interested th {
			padding-right: 20px;
			text-align: left;
		}
		
		table.interested tr.odd {
			background: #eee;
		}
		
		table.interested td {
			padding: 4px;
			padding-right: 20px;
		}
		</style>
		
		<br />
		
		<h3>På lägenheter</h3>
		
		<?php if (sizeof($apts) > 0): ?>
		
			<table class="interested" cellspacing="0" width="900">
			
				<thead>
					<tr>
						<th>Namn</th>
						<th>Ort</th>
						<th>Telefon</th>
						<th>Epost</th>
						<th>Lägenhet</th>
						<th>Övrigt</th>
						<th>Mer info</th>
						<th>Inkom</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($apts as $row): ?>
					<tr class="<?php if ($odd) echo 'odd'; else echo 'even'; ?>">
						<td><?php echo $row->name; ?></td>
						<td><?php echo $row->city; ?></td>
						<td><?php echo $row->phone; ?></td>
						<td><?php echo $row->mail; ?></td>
						<td><?php echo $row->post_title; ?></td>
						<td><?php echo $row->other; ?></td>
						<td><?php if ($row->interested) echo 'Ja'; else echo 'Nej'; ?></td>
						<td><?php echo $row->created; ?></td>
						<td>
							<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
								<input type="submit" class="button-primary" value="Ta bort" />
								<input type="hidden" name="action" value="remove-interest" />
								<input type="hidden" name="interest-id" value="<?php echo $row->id; ?>" />
							</form>
						</td>
					</tr>
					<?php $odd=!$odd; endforeach; ?>
				
				</tbody>
			
			</table>
		
		<?php else: ?>
		
			<p>Inga intresseanmälningar inkomna ännu</p>
		
		<?php endif; ?>
		
		<br />
		
		<h3>På lokaler</h3>
		
		<?php if (sizeof($premises) > 0): ?>
		
			<table class="interested" cellspacing="0" width="900">
			
				<thead>
					<tr>
						<th>Namn</th>
						<th>Telefon</th>
						<th>Epost</th>
						<th>Lokal</th>
						<th>Övrigt</th>
						<th>Mer info</th>
						<th>Inkom</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($premises as $row): ?>
					<tr class="<?php if ($odd) echo 'odd'; else echo 'even'; ?>">
						<td><?php echo $row->name; ?></td>
						<td><?php echo $row->phone; ?></td>
						<td><?php echo $row->mail; ?></td>
						<td><?php echo $row->post_title; ?></td>
						<td><?php echo $row->other; ?></td>
						<td><?php if ($row->interested) echo 'Ja'; else echo 'Nej'; ?></td>
						<td><?php echo $row->created; ?></td>
						<td>
							<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
								<input type="submit" class="button-primary" value="Ta bort" />
								<input type="hidden" name="action" value="remove-interest-premise" />
								<input type="hidden" name="interest-id" value="<?php echo $row->id; ?>" />
							</form>
						</td>
					</tr>
					<?php $odd=!$odd; endforeach; ?>
				
				</tbody>
			
			</table>
		
		<?php else: ?>
		
			<p>Inga intresseanmälningar inkomna ännu</p>
		
		<?php endif; ?>
		
	</div>	
	<?php

}

function hb_options_fault_reports() {

	global $wpdb;
	
	// Remove report
	if (isset($_POST['action']) && $_POST['action'] == 'remove-report') {
	
		$id = intval($_POST['report-id']);
		$sql = "DELETE FROM hb_fault_reports
				WHERE id = {$id}";
		$result = $wpdb->query($sql);
		
		if ($result)
			$deletedReport = true;
	
	}

	// Fault reports apartments that you buy
	$sql = "SELECT *
			FROM hb_fault_reports
			WHERE type = 'APTBUY'
			ORDER BY created";
	$aptbuyFaults = $wpdb->get_results($sql);

	// Fault reports apartments
	$sql = "SELECT *
			FROM hb_fault_reports
			WHERE type = 'APT'
			ORDER BY created";
	$aptFaults = $wpdb->get_results($sql);

	// Fault reports premises
	$sql = "SELECT *
			FROM hb_fault_reports
			WHERE type = 'PREMISE'
			ORDER BY created";
	$premiseFaults = $wpdb->get_results($sql);

	?>
	<div class="wrap">
	
		<?php if ($deletedReport): ?>
		<div id="message" class="updated"><p><strong>Felanmälan togs bort!</strong></p></div>  
		<?php endif; ?>
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Felanmälningar</h2>
		
		<p>Här ser du felanmälningar som kommit in för lägenheter och lokaler.</p>
		
		<br />
		
		<style type="text/css">
		table.faults {
			max-width: 1280px;
			width: 100%;
		}
		
		table.faults th {
			padding-right: 20px;
			text-align: left;
		}
		
		table.faults tr.odd {
			background: #eee;
		}
		
		table.faults td {
			padding: 4px;
			padding-right: 20px;
			vertical-align: top;
		}
		</style>
		
		<h3>På hyresrätter</h3>
		
		<?php if (sizeof($aptFaults) > 0): ?>
		
			<table class="faults" cellspacing="0">
			
				<thead>
					<tr>
						<th>Namn</th>
						<th>Telefon</th>
						<th>Epost</th>
						<th>Lägenhetsnummer</th>
						<th width="150">Adress</th>
						<th>Problem</th>
						<th>Huvudnyckel</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($aptFaults as $apt): ?>
					<tr class="<?php if ($odd) echo 'odd'; else echo 'even'; ?>">
						<td><?php echo $apt->name; ?></td>
						<td><?php echo $apt->phone; ?></td>
						<td><?php echo $apt->mail; ?></td>
						<td><?php echo $apt->apartment; ?></td>
						<td><?php echo nl2br($apt->address); ?></td>
						<td><?php echo nl2br($apt->issue); ?></td>
						<td align="center"><?php if ($apt->masterkey): ?>X<?php endif; ?></td>
						<td>
							<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
								<input type="submit" class="button-primary" value="Ta bort" />
								<input type="hidden" name="action" value="remove-report" />
								<input type="hidden" name="report-id" value="<?php echo $apt->id; ?>" />
							</form>
						</td>
					</tr>
					<?php $odd=!$odd; endforeach; ?>
				
				</tbody>
			
			</table>
		
		<?php else: ?>
		
			<p>Inga felanmälningar på hyresrätter just nu</p>
		
		<?php endif; ?>
		
		<br />
		
		<h3>På lokaler</h3>
		
		<?php if (sizeof($premiseFaults) > 0): ?>
		
			<table class="faults" cellspacing="0" width="800">
			
				<thead>
					<tr>
						<th>Namn</th>
						<th>Telefon</th>
						<th>Epost</th>
						<th width="150">Adress</th>
						<th>Problem</th>
						<th>Huvudnyckel</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($premiseFaults as $apt): ?>
					<tr class="<?php if ($odd) echo 'odd'; else echo 'even'; ?>">
						<td><?php echo $apt->name; ?></td>
						<td><?php echo $apt->phone; ?></td>
						<td><?php echo $apt->mail; ?></td>
						<td><?php echo nl2br($apt->address); ?></td>
						<td><?php echo nl2br($apt->issue); ?></td>
						<td align="center"><?php if ($apt->masterkey): ?>X<?php endif; ?></td>
						<td>
							<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
								<input type="submit" class="button-primary" value="Ta bort" />
								<input type="hidden" name="action" value="remove-report" />
								<input type="hidden" name="report-id" value="<?php echo $apt->id; ?>" />
							</form>
						</td>
					</tr>
					<?php $odd=!$odd; endforeach; ?>
				
				</tbody>
			
			</table>
		
		<?php else: ?>
		
			<p>Inga felanmälningar på lokaler just nu</p>
		
		<?php endif; ?>
		
	</div>	
	<?php

}

// Adds submenus
function options_page() {

	$title = 'Hökerum Bygg';

	add_menu_page( $title, $title, 'manage_options', 'hb-general', 'hb_options_general' );
	add_submenu_page( 'hb-general', 'Allmänt', 'Allmänt', 'manage_options', 'hb-general', 'hb_options_general' );
	//add_submenu_page( 'hb-general', 'Intresseanmälningar', 'Intresseanmälningar', 'manage_options', 'hb-options-interests', 'hb_options_interests' );
	add_submenu_page( 'hb-general', 'Intresseanmälningar', 'Intresseanmälningar', 'manage_options', 'hb-options-interests-new', 'hb_options_interests_new' );
	add_submenu_page( 'hb-general', 'Felanmälningar', 'Felanmälningar', 'manage_options', 'hb-options-fault-reports', 'hb_options_fault_reports' );
	add_submenu_page( 'hb-general', 'Sök intresseanmälan', 'Sök intresseanmälan', 'manage_options', 'hb-options-interests-search', 'hb_options_interests_search' );
	
	add_submenu_page( null, 'Intresseanmälan', 'Intresseanmälan', 'manage_options', 'hb-options-interest-single', 'hb_options_interest_single' );

}

function register_project_info() {

	register_setting( 'hb-general', 'hb-footer-text' );
	register_setting( 'hb-general', 'hb-no-free-apartments' );
	register_setting( 'hb-general', 'hb-no-free-premises' );
	register_setting( 'hb-general', 'hb-email-interest-apts' );
	register_setting( 'hb-general', 'hb-email-interest-premises' );
	register_setting( 'hb-general', 'hb-email-faults-apts' );
	register_setting( 'hb-general', 'hb-email-faults-premises' );
	
}

function change_wp_title($title) {

	global $wp_query, $wpdb, $post;

	$postID = $post->ID;

	// Check page template
	$template = str_replace('.php', '', get_post_meta($post->ID, '_wp_page_template', true));
	
	/*
	switch (pathinfo($template, PATHINFO_FILENAME)) {
			
		case 'single-intresseanmalan-hyresratt': 
		case 'single-felanmalan-hyresratt': 
		case 'section-hyresratter': 
			if (strpos($_SERVER['REQUEST_URI'], '/intresseanmalan') == 0 || strpos($_SERVER['REQUEST_URI'], '/felanmalan') == 0)
				return $title . ' | ';
			
			$title = $post->post_title;
			query_posts('pagename=hyresratter');
			the_post();
			wp_reset_query();
			return $title . ' | ';
			break;
			
		case 'single-intresseanmalan-lokal':
		case 'single-felanmalan-lokal':		
			$title = $post->post_title;
			query_posts('pagename=lokaler');
			the_post();
			wp_reset_query();
			return $title . ' | ';
			break;
	
	}
	*/
	
	// If regular post
	if ($post->post_type == 'post' && is_single()) {
	
		list($term) = array_values(get_the_terms($post->ID, 'category'));
		$title = $post->post_title;
		wp_reset_query();
		return $title . ' | ' . $term->name . ' | ';
	
	}
	
	// If property
	if ($post->post_type == 'fastighet') {
	
		$title = $post->post_title;
		query_posts('pagename=vara-fastigheter');
		the_post();
		wp_reset_query();
		return $title . ' | Våra fastigheter | ';
	
	}
	
	// If apartment
	if ($post->post_type == 'hyresratt') {
	
		$title = $post->post_title;
		query_posts('pagename=hyresratter');
		the_post();
		wp_reset_query();
		return $title . ' | Ledig lägenhet | '; 
	
	}
	
	// If premise
	if ($post->post_type == 'lokal') {
	
		$title = $post->post_title;
		query_posts('pagename=lokaler');
		the_post();
		wp_reset_query();
		return $title . ' | Ledig lokal | '; 
	
	}
	
	wp_reset_query();

	return $title;
	
}

function change_order_post_types($posttypes) {

	$posttypes = array_merge($posttypes, array('frontpuff', 'frontbild', 'hyresratt', 'lokal', 'fastighet', 'person'));

	return $posttypes;

}

function change_order_title() {

	return 'Ordning';

}

function custom_excerpt_length() {

	return 20;

}

function getPostImages($postID) {

	$images = array();
	$dbImages =& get_children("post_type=attachment&post_mime_type=image&post_parent={$postID}&orderby=menu_order&order=asc");
	
	foreach ($dbImages as $img) {
	
		$images[$img->post_title][] = array('id' => $img->ID, 'guid' => $img->guid, 'desc' => $img->post_excerpt);

	}
	
	if (sizeof($images) === 0)
		return false;
	    
	return $images;

}

function getRealImagePath($url) {

	global $wpdb;
	
	$url = str_replace(get_bloginfo('wpurl'), '', $url);
	$url = '/wp-content/blogs.dir/'.$wpdb->blogid.$url;

	return $url;

}

function do_stuff() {

	/*
	if ($_SERVER['REMOTE_ADDR'] == '195.198.32.219') {

		$role = get_role('apt_manager');
		
		$role->add_cap('delete_post');
	
	}
	*/

}

add_action( 'init', 'build_taxonomies', 0 );
add_action( 'init', 'register_my_menus' );
add_action( 'init', 'register_post_types' );
add_action( 'admin_init', 'register_project_info' );
add_action( 'admin_menu', 'options_page' );
add_action( 'add_meta_boxes', 'add_custom_meta_boxes' );
add_action( 'save_post', 'save_meta_box' );

add_action( 'admin_init', 'do_stuff' );

add_filter( 'cmspo_post_types', 'change_order_post_types' );
add_filter( 'cmspo_page_label', 'change_order_title' );
add_filter( 'wp_title', 'change_wp_title' );
add_filter( 'excerpt_length', 'custom_excerpt_length' );