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
		'name' => 'Bostadsrätter',
		'singular_name' => 'Projekt',
		'add_new' => 'Nytt projekt',
		'add_new_item' => 'Lägg till projekt',
		'edit_item' => 'Redigera',
		'new_item' => 'Nytt projekt',
		'all_items' => 'Alla projekt',
		'view_item' => 'Visa projekt',
		'search_items' => 'Sök projekt',
		'not_found' =>  'Hittade inga projekt',
		'not_found_in_trash' => 'Inga projekt i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Bostadsrätter'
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
		'register_meta_box_cb' => 'add_apartmentproject_meta_box',
		'menu_position' => 30,
		'supports' => array('title','editor','page-attributes', 'excerpt')
	); 
	register_post_type('bostadsrattsprojekt',$args);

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
		'capability_type' => 'apartment',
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
		'name' => 'Referensprojekt',
		'singular_name' => 'Referensprojekt',
		'add_new' => 'Nytt projekt',
		'add_new_item' => 'Lägg till projekt',
		'edit_item' => 'Redigera',
		'new_item' => 'Nytt projekt',
		'all_items' => 'Alla projekt',
		'view_item' => 'Visa projekt',
		'search_items' => 'Sök projekt',
		'not_found' =>  'Hittade inga projekt',
		'not_found_in_trash' => 'Inga projekt i papperskorgen', 
		'parent_item_colon' => '',
		'menu_name' => 'Referensprojekt'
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
		'register_meta_box_cb' => 'add_references_meta_box',
		'menu_position' => 30,
		'supports' => array('title','editor','page-attributes','excerpt')
	); 
	register_post_type('referensjobb',$args);
	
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

function references_box_html() {

	global $post, $wpdb;

	$meta = array();
	$meta[] = get_post_meta($post->ID, 'references-city', true);
	
	wp_nonce_field( 'references-info', 'references_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	</style>
	
	<div class="form-wrap">
		
		<div class="form-field">  
		    <label for="references-city">Ort</label>  
		    <input type="text" name="references-city" id="references-city" value="<?php echo $meta[0]; ?>" />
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

function page_box_html() {

	global $post;

	$meta = array();
	$meta[] = get_post_meta($post->ID, 'page-useaspuff', true);
	$meta[] = get_post_meta($post->ID, 'page-showpufftitle', true);
	$meta[] = get_post_meta($post->ID, 'page-onlyimage', true);
	$meta[] = get_post_meta($post->ID, 'page-exclude-mobile', true);
	
	wp_nonce_field( 'page-info', 'page_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	</style>
	
	<div class="form-wrap">
		
		<div class="form-field">
			<input type="checkbox" name="page-useaspuff" id="page-useaspuff" value="1" style="width: auto;" <?php if ($meta[0] == '1'): ?>checked="checked" <?php endif; ?>/>
		    <label for="page-useaspuff" style="display: inline;">Använd innehållet i sidan som puff</label>  
		</div>
		
		<div class="form-field">
			<input type="checkbox" name="page-onlyimage" id="page-onlyimage" value="1" style="width: auto;" <?php if ($meta[2] == '1'): ?>checked="checked" <?php endif; ?>/>
		    <label for="page-onlyimage" style="display: inline;">Innehåller bara bild</label>  
		</div>
		
		<div class="form-field">
			<input type="checkbox" name="page-showpufftitle" id="page-showpufftitle" value="1" style="width: auto;" <?php if ($meta[1] == '1'): ?>checked="checked" <?php endif; ?>/>
		    <label for="page-showpufftitle" style="display: inline;">Om innehåll som puff, visa titelfält</label>  
		</div>
		
		<div class="form-field">
			<input type="checkbox" name="page-exclude-mobile" id="page-exclude-mobile" value="1" style="width: auto;" <?php if ($meta[3] == '1'): ?>checked="checked" <?php endif; ?>/>
		    <label for="page-exclude-mobile" style="display: inline;">Exkludera från plattor och telefoner</label>  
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

function add_apartmentproject_meta_box() {
	add_meta_box('apartmentproject-box', 'Information', 'apartmentproject_box_html', 'bostadsrattsprojekt', 'side', 'low');
	add_meta_box('googlemap-box', 'Karta', 'googlemap_box_html', 'bostadsrattsprojekt', 'normal', 'low');
}

function add_apartment_meta_box() {
	add_meta_box('apartment-box', 'Information', 'apartment_box_html', 'hyresratt', 'side', 'low');
	add_meta_box('googlemap-box', 'Karta', 'googlemap_box_html', 'hyresratt', 'normal', 'low');
}

function add_premise_meta_box() {
	add_meta_box('premise-box', 'Information', 'premise_box_html', 'lokal', 'side', 'low');
	add_meta_box('googlemap-box', 'Karta', 'googlemap_box_html', 'lokal', 'normal', 'low');
}

function add_references_meta_box() {
	add_meta_box('references-box', 'Information', 'references_box_html', 'referensjobb', 'side', 'low');
	add_meta_box('googlemap-box', 'Karta', 'googlemap_box_html', 'referensjobb', 'normal', 'low');
}

function add_custom_meta_boxes() {

	add_meta_box('page-box', 'Övriga inställningar', 'page_box_html', 'page', 'side', 'low');

}

function register_my_menus() {
	
	register_nav_menu( 'header', __( 'Sidhuvud' ) );
	register_nav_menu( 'main-menu', __( 'Huvudmeny' ) );
	register_nav_menu( 'submenu-tryggt-byggt', __( 'Tryggt Byggt' ) );
	register_nav_menu( 'submenu-bostadsratter', __( 'Bostadsrätter' ) );
	register_nav_menu( 'submenu-hyresratter', __( 'Hyresrätter' ) );
	register_nav_menu( 'submenu-entreprenad', __( 'Entreprenad' ) );
	register_nav_menu( 'submenu-lokaler', __( 'Lokaler' ) );

}

function build_taxonomies() {

	register_taxonomy( 'avdelning', array('frontbild', 'frontpuff', 'referensjobb'), array( 'hierarchical' => true, 'label' => 'Avdelning', 'query_var' => true, 'rewrite' => array('slug' => 'avdelning') ) );

	register_taxonomy( 'projektstatus', array('bostadsrattsprojekt'), array( 'hierarchical' => true, 'label' => 'Projektstatus', 'query_var' => true, 'rewrite' => array('slug' => 'projektstatus') ) );

	register_taxonomy( 'lagenhetsstatus', array('hyresratt'), array( 'hierarchical' => true, 'label' => 'Lägenhetsstatus', 'query_var' => true, 'rewrite' => array('slug' => 'lagenhetsstatus') ) );

	register_taxonomy( 'lokaltyp', array('lokal'), array( 'hierarchical' => true, 'label' => 'Typ av lokal', 'query_var' => true, 'rewrite' => array('slug' => 'lagenhetsstatus') ) );

	register_taxonomy( 'sidokategori', array('page'), array( 'hierarchical' => true, 'label' => 'Sidokategori (avdelning)', 'query_var' => true, 'rewrite' => array('slug' => 'sidokategori') ) );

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
				<strong>E-post felanmälan bostadsrätter</strong><br />
				<input size="30" type="text" name="hb-email-faults-aptsbuy" value="<?php echo get_option('hb-email-faults-aptsbuy'); ?>" placeholder="maria.gustavsson@hokerumbygg.se" />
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

function hb_options_stats() {

	global $wpdb;

    // Add blog_id to wp_hidden_stats_site
    if(isset($_GET['hide-blog-id']) && isset($_GET['stage-nr'])) {

        $blog_id =  $_GET['hide-blog-id'];
        $stage_nr =  $_GET['stage-nr'];

        $exists = $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM wp_hidden_stats_site WHERE blog_id = %d AND stage_nr = %d', $blog_id, $stage_nr));
        if($exists == 0) {
            $wpdb->insert(
                'wp_hidden_stats_site',
                array(
                    'blog_id' => $blog_id,
                    'stage_nr' => $stage_nr
                )
            );
        }
    }
	
	// Get project that we should hide stats for
	$hide_stats = array();
	$sql = "SELECT blog_id, stage_nr
			FROM wp_hidden_stats_site
			ORDER BY blog_id, stage_nr";
	$results = $wpdb->get_results($sql);
	foreach ($results as $r) {
		$hide_stats[] = $r->blog_id . ':' . $r->stage_nr;
	}

	// Get projects that have sales log
	$has_log = array();
	$sql = "SELECT site_id
			FROM hb_log
			WHERE log_key = 'apartment-status'
			GROUP BY site_id";
	$results = $wpdb->get_results($sql);
	foreach ($results as $row)
		$has_log[] = $row->site_id;

	// Get latest log for these projects
	$latest_log = array();
	$sql = "SELECT l.site_id,
				(SELECT CONCAT(ll.log_value, '::', ll.timestamp)
				FROM hb_log ll
				WHERE ll.site_id = l.site_id
				ORDER BY ll.timestamp DESC
				LIMIT 1) log
			FROM hb_log l
			GROUP BY l.site_id";
	$results = $wpdb->get_results($sql);
	foreach ($results as $row) {
		$data = explode('::', $row->log);
		$info = new stdClass();
		$info->action = $data[0];
		$info->timestamp = $data[1];
		$latest_log[$row->site_id] = $info;
	}

	// Get apartment projects, exclude those that have been marked as hidden
	$sql = "SELECT b.blog_id
			FROM wp_blogs b
			WHERE b.blog_id != 1
			ORDER BY b.blog_id";
	$results = $wpdb->get_results($sql);
	
	// Get apartments for above projects
	$apartments = array();
	$project_ids = array();
	$project_nrs = array();
	foreach ($results as $r) {
	
		$project_ids[] = $r->blog_id;

		$sql = "SELECT p.post_name namn, pm.meta_value status, pm2.meta_value insats, pm3.meta_value stage,
					(SELECT meta_value FROM wp_{$r->blog_id}_postmeta WHERE post_ID = p.ID AND meta_key = 'apartment-deposit-sale') ny_insats
				FROM wp_{$r->blog_id}_posts p
				JOIN wp_{$r->blog_id}_postmeta pm ON p.ID = pm.post_ID
				JOIN wp_{$r->blog_id}_postmeta pm2 ON p.ID = pm2.post_ID
				JOIN wp_{$r->blog_id}_postmeta pm3 ON p.ID = pm3.post_ID
				WHERE p.post_type = 'lagenhet' AND (p.post_status = 'publish' OR p.post_status = 'draft')
					  AND pm.meta_key = 'apartment-status' AND pm2.meta_key = 'apartment-deposit' AND pm3.meta_key = 'apartment-stage'";

		if ($r->blog_id != 48) {
			$sql = "SELECT p.post_name namn, pm.meta_value status, pm2.meta_value insats, pm3.meta_value stage
				FROM wp_{$r->blog_id}_posts p
				JOIN wp_{$r->blog_id}_postmeta pm ON p.ID = pm.post_ID
				JOIN wp_{$r->blog_id}_postmeta pm2 ON p.ID = pm2.post_ID
				JOIN wp_{$r->blog_id}_postmeta pm3 ON p.ID = pm3.post_ID
				WHERE p.post_type = 'lagenhet' AND (p.post_status = 'publish' OR p.post_status = 'draft')
					  AND pm.meta_key = 'apartment-status' AND pm2.meta_key = 'apartment-deposit' AND pm3.meta_key = 'apartment-stage'";
		}

		$apts = $wpdb->get_results($sql);
		
		$apartments[$r->blog_id]['apts'] = $apts;
		
		$sql = "SELECT option_value
				FROM wp_{$r->blog_id}_options
				WHERE option_name = 'blogname'";
		$apartments[$r->blog_id]['name'] = $wpdb->get_var($sql);

		$sql = "SELECT option_value
				FROM wp_{$r->blog_id}_options
				WHERE option_name = 'general-project-nr'";
		$nr = $wpdb->get_var($sql);

		if ($nr)
			$project_nrs[$r->blog_id] = $nr;
		
	}
	
	// Get amount of stages for project
	$project_stages = array();
	foreach ($project_ids as $pid) {
	
		$sql = "SELECT option_value
				FROM wp_{$pid}_options
				WHERE option_name = 'factbox-stages'";
		$stages = $wpdb->get_var($sql);
		
		if (!$stages) {
			$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
					FROM wp_{$pid}_postmeta
					WHERE meta_key = 'apartment-stage'";
			$stages = $wpdb->get_results($sql);
			
			$project_stages[$pid] = sizeof($stages);
		} else
			$project_stages[$pid] = $stages;
	
	}
	
	// Create statistics
	foreach ($apartments as $key => $apt) {
        
        $aptcount = array();
		$sold = array();
		$reserved = array();
		$free = array();
		$totalFee = array();
		$soldFee = array();

        
        for ($i=0; $i<$project_stages[$key]; $i++) {
        	$aptcount[$i] = 0;
			$sold[$i] = 0;
			$reserved[$i] = 0;
			$free[$i] = 0;
			$totalFee[$i] = 0;
			$soldFee[$i] = 0;
		}

        // Get blog details
        $blog_details = (get_blog_details($key));
        $domain = get_domain_mapped_url($blog_details->blog_id);

		foreach ($apt['apts'] as $a) {

			if ($a->ny_insats)
				$a->insats = $a->ny_insats;
		
			$stage = (empty($a->stage) || !$a->stage) ? 1 : $a->stage;
			
			switch ($a->status) {
				case 'Såld':
					$sold[$stage-1]++;
					$soldFee[$stage-1] = $soldFee[$stage-1] + $a->insats;
					break;
				case 'Bokad':
					$reserved[$stage-1]++;
					break;
				case 'Ledig':
					$free[$stage-1]++;
					break;
			}

			if (is_numeric($a->insats))
				$totalFee[$stage-1] = $totalFee[$stage-1] + $a->insats;
			
			$aptcount[$stage-1]++;
			
		}

        $apartments[$key]['site'] = array(
            'id' =>  $blog_details->blog_id,
            'url' => $domain
        );
        $apartments[$key]['stages'] = $project_stages[$key];
		$apartments[$key]['info'] = array(
			'sold' => $sold,
			'reserved' => $reserved,
			'free' => $free,
			'totalFee' => $totalFee,
			'soldFee' => $soldFee,
			'aptcount' => $aptcount
		);
	
	}

	?>
	<style type="text/css">
	table.statistics td,
	table.statistics th {
		padding: 3px 6px;
	}
	
	table.statistics .even td {
		background: #eee;
	}
	</style>
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Statistik</h2>

		<h3>Samtliga projekt</h3>
		<form action="admin-post.php" method="post">

			<p>
				<a href="admin.php?page=hb-options-saleslog&blog-id=all" class="button-secondary">Logg</a>
				<input type="submit" class="button-primary" value="Översiktsblad">
				<input type="hidden" name="action" value="hb_generate_aptstatus_excel_all">
			</p>

		</form>
		
		<br />
		
		<table class="statistics" cellpadding="0" cellspacing="0">
		
			<thead>
				<tr>
					<th>Nr</th>
					<th>Projekt</th>
					<th>Antal lgh</th>
					<th>Sålda</th>
					<th>Procent</th>
					<th>Bokade</th>
					<th>Lediga</th>
					<th>Insatser tot</th>
					<th>Insatser sålt</th>
					<th>Procent</th>
					<th>Senaste aktivitet</th>
					<th></th>
					<th></th>
					<th></th>
				</tr>
			</thead>
			
			<tbody>
				<?php $counter=1; foreach ($apartments as $project_id => $project): $found = false; ?>
					<?php for ($i=0; $i<$project_stages[$project_id]; $i++): if (!in_array($project_id.':'.($i+1), $hide_stats)): ?>
					<tr class="<?php if ($counter%2 == 0): ?>even<?php else: ?>odd<?php endif; ?>">
						<td align="center"><?php if (isset($project_nrs[$project_id])): ?><?php echo $project_nrs[$project_id]; ?><?php else: ?>-<?php endif; ?></td>
						<td> <a href="<?php echo $project['site']['url']; ?>/lagenheter" target="_blank"><?php echo $project['name']; ?><?php if ($project_stages[$project_id] > 1): ?>, etapp <?php echo ($i+1); ?><?php endif; ?></a></td>
						<td align="center"><?php echo $project['info']['aptcount'][$i]; ?></td>
						<td align="center"><?php echo $project['info']['sold'][$i]; ?></td>
						<td align="right"><?php if ($project['info']['aptcount'][$i] > 0): echo round(($project['info']['sold'][$i] / $project['info']['aptcount'][$i])*100); ?>%<?php else: ?>-<?php endif; ?></td>
						<td align="center"><?php echo $project['info']['reserved'][$i]; ?></td>
						<td align="center"><?php echo $project['info']['free'][$i]; ?></td>
						<td align="right"><?php echo number_format($project['info']['totalFee'][$i], 0, '', ' '); ?> kr</td>
						<td align="right"><?php echo number_format($project['info']['soldFee'][$i], 0, '', ' '); ?> kr</td>
						<td align="right"><?php if ($project['info']['totalFee'][$i] > 0): echo round(($project['info']['soldFee'][$i] / $project['info']['totalFee'][$i])*100); ?>%<?php else: ?>-<?php endif; ?></td>
						<td align="center">
							<?php if (isset($latest_log[$project_id])): ?>
								<?php echo $latest_log[$project_id]->action; ?><br>
								<small><?php echo date('Y-m-d', strtotime($latest_log[$project_id]->timestamp)); ?></small>
							<?php else: ?>
								-
							<?php endif; ?>
						</td>
						<td align="right">
							<form action="admin-post.php" method="post">

								<p>
									<input type="submit" value="Översiktsblad">
									<input type="hidden" name="action" value="hb_generate_aptstatus_excel">
									<input type="hidden" name="blog_id" value="<?php echo $project['site']['id']; ?>">
								</p>

							</form>
						</td>
						<td align="right"><?php if (in_array($project['site']['id'], $has_log)): ?><a href="<?php echo admin_url('admin.php?page=hb-options-saleslog&blog-id=' .  $project['site']['id']); ?>">Logg</a><?php endif; ?></td>
						<td align="right"><a class="hide-stats" href="<?php echo admin_url('admin.php?page=hb-options-stats&hide-blog-id=' .  $project['site']['id'] . '&stage-nr=' . ($i+1));?>">Göm</a></td>
					</tr>
					<?php $found = true; endif; endfor; ?>
				<?php if ($found) $counter++; endforeach; ?>
			</tbody>
		
		</table>
		
	</div>
	<script type="text/javascript">
	(function($) {

		$.fn.hideStats = function() {
		
			var links = this;
			
			if (links.size() > 0)
				init();
				
			function init() {
			
				links.click(hideProject);
			
			}
			
			function hideProject(e) {
			
				if (!confirm('Vill du verkligen gömma statistik för detta projekt?'))
					e.preventDefault();
				
			}
			
		}
		
		$(function() {
		
			$('a.hide-stats').hideStats();
		
		});
	
	})(jQuery);
	</script>
	<?php

}

function hb_options_saleslog() {

	global $wpdb;

	setlocale(LC_TIME, 'sv_SE.utf8');

	$site_id = intval($_GET['blog-id']);

	$sales = array();
	if ($site_id > 0) {

		$site_info = get_blog_details($site_id);

		$sql = "SELECT *
				FROM hb_log
				WHERE log_key = 'apartment-status' AND site_id = {$site_id}
				ORDER BY timestamp DESC";
		$results = $wpdb->get_results($sql);
		foreach ($results as $row)
			$sales[current(explode(' ', $row->timestamp))][] = $row;

	} else {

		$project_ids = [];
		$project_names = [];

		$sql = "SELECT *
				FROM hb_log
				WHERE log_key = 'apartment-status'
				ORDER BY timestamp DESC";
		$results = $wpdb->get_results($sql);

		foreach ($results as $row) {
			$sales[current(explode(' ', $row->timestamp))][] = $row;
			$project_ids[] = $row->site_id;
		}

		$project_ids = array_unique($project_ids);
		sort($project_ids);

		foreach ($project_ids as $project_id) {

			$site_info = get_blog_details($project_id);

			$project_names[$project_id] = $site_info->blogname;

		}

	}

	$search = array('Ledig', 'Bokad', 'Såld');
	$replace = array(
		'<span style="color:green;">Ledig</span>',
		'<span style="color:orange;">Bokad</span>',
		'<span style="color:red;">Såld</span>'
	);

	krsort($sales);
	?>

	<div class="wrap">

		<?php if ($site_id > 0): ?>
			<h2>Försäljningslogg - <?php echo $site_info->blogname; ?></h2>
		<?php else: ?>
			<h2>Försäljningslogg samtliga projekt</h2>
		<?php endif; ?>

		<?php foreach ($sales as $day => $logs): ?>

			<h3><?php echo strftime('%e %B, %Y', strtotime($day)); ?></h3>

			<?php foreach ($logs as $log): ?>
				<p>
					<b><?php echo date('H:i', strtotime($log->timestamp)); ?></b> <?php if ($site_id === 0): ?>> <b><?php echo $project_names[$log->site_id]; ?><?php endif; ?></b> > <?php echo str_replace($search, $replace, $log->log_comment); ?>
				</p>
			<?php endforeach; ?>


		<?php endforeach; ?>

	</div>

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
		
		<h3>På bostadsrätter</h3>
		
		<?php if (sizeof($aptbuyFaults) > 0): ?>
		
			<table class="faults" cellspacing="0" width="800">
			
				<thead>
					<tr>
						<th>Namn</th>
						<th>Telefon</th>
						<th>Epost</th>
						<th>Problem</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($aptbuyFaults as $apt): ?>
					<tr class="<?php if ($odd) echo 'odd'; else echo 'even'; ?>">
						<td><?php echo $apt->name; ?></td>
						<td><?php echo $apt->phone; ?></td>
						<td><?php echo $apt->mail; ?></td>
						<td><?php echo nl2br($apt->issue); ?></td>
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
		
			<p>Inga felanmälningar på bostadsrätter just nu</p>
		
		<?php endif; ?>
		
		<br />
		
		<h3>På hyresrätter</h3>
		
		<?php if (sizeof($aptFaults) > 0): ?>
		
			<table class="faults" cellspacing="0" width="800">
			
				<thead>
					<tr>
						<th>Namn</th>
						<th>Telefon</th>
						<th>Epost</th>
						<th>Problem</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($aptFaults as $apt): ?>
					<tr class="<?php if ($odd) echo 'odd'; else echo 'even'; ?>">
						<td><?php echo $apt->name; ?></td>
						<td><?php echo $apt->phone; ?></td>
						<td><?php echo $apt->mail; ?></td>
						<td><?php echo nl2br($apt->issue); ?></td>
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
						<th>Problem</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($premiseFaults as $apt): ?>
					<tr class="<?php if ($odd) echo 'odd'; else echo 'even'; ?>">
						<td><?php echo $apt->name; ?></td>
						<td><?php echo $apt->phone; ?></td>
						<td><?php echo $apt->mail; ?></td>
						<td><?php echo nl2br($apt->issue); ?></td>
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

function hb_generate_aptstatus_excel() {

	require_once 'vendor/autoload.php';

	global $wpdb, $post;

	$blog_id = intval($_POST['blog_id']);

	// Get change timestamps
	$last_updated = array();
	$sql = "SELECT post_id, timestamp 
			FROM hb_log l
			WHERE site_id = {$blog_id} AND log_key = 'apartment-status' 
				AND timestamp = (SELECT MAX(timestamp) 
								 FROM hb_log 
								 WHERE hb_log.post_id = l.post_id AND hb_log.log_key = 'apartment-status' AND hb_log.site_id = {$blog_id})
			ORDER BY post_id";
	$results = $wpdb->get_results($sql);
	foreach ($results as $row)
		$last_updated[$row->post_id] = $row->timestamp;

	$stages = intval(get_option('factbox-stages'));
	if (!$stages) {
		$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
			FROM wp_{$blog_id}_postmeta
	    	WHERE meta_key = 'apartment-stage'";
		$stages = $wpdb->get_results($sql);

		$stages = sizeof($stages);
	}

	// Create apartment info storage arrays
	for ($i=1; $i<=$stages; $i++)
		$aptInfo[$i] = array();

	// Switch to correct blog
	switch_to_blog($blog_id);
	$project_name = get_bloginfo('name');

	// Get apartments from database
	$apts = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');

	// Sort apartments into array
	while ($apts->have_posts()) {

		$apts->the_post();

		$stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
		$stage = (!$stage || empty($stage)) ? 1 : $stage;

		$changed = isset($last_updated[$post->ID]) ? $last_updated[$post->ID] : $post->post_date;

		if (strtotime($changed) <= strtotime('2017-01-01'))
			$changed = '-';

		$apt = array(
			get_the_title(),
			get_post_meta($post->ID, 'apartment-house', true),
			get_post_meta($post->ID, 'apartment-floor', true),
			get_post_meta($post->ID, 'apartment-rooms', true),
			get_post_meta($post->ID, 'apartment-size', true),
			get_post_meta($post->ID, 'apartment-deposit', true),
			get_post_meta($post->ID, 'apartment-fee', true),
			get_post_meta($post->ID, 'apartment-balcony', true),
			get_post_meta($post->ID, 'apartment-status', true),
			$changed
		);

		$aptInfo[$stage][] = $apt;

	}

	// Restore to correct blog
	restore_current_blog();

	// Data
	$titles = array();
	$titles[] = array('Nr', 'Hus', 'Våning', 'Rum', 'Storlek (m2)', 'Insats', 'Månadsavgift', 'Balkong (m2)', 'Status', 'Ändrad');

	// Styles
	$styleArray = array(
		'font' => array(
			'bold' => true
		),
		'alignment' => array(
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
		)
	);

	// Create new Spreadsheet object
	$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

	// Create more sheets if needed
	if ($stages > 1) {

		for ($i=2; $i<=$stages; $i++)
			$spreadsheet->createSheet();

	}

	// Rename worksheets
	for ($i=0; $i<$stages; $i++)
		$spreadsheet->getSheet($i)->setTitle(mb_substr($project_name, 0, 20, 'utf-8') . ', etapp ' . ($i+1));

	// Set base info
	for ($i=0; $i<$stages; $i++) {
		$spreadsheet->setActiveSheetIndex($i);
		$spreadsheet->getActiveSheet()->fromArray($titles);
		$spreadsheet->getActiveSheet()->fromArray($aptInfo[$i+1], null, 'A2');
		$spreadsheet->getActiveSheet()->getStyle('A1:J1')->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->setAutoFilter('A1:J1');
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(12);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(12);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(16);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(16);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(16);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(14);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(20);
	}

	// Set active sheet index to the first sheet, so Excel opens this as the first sheet
	$spreadsheet->setActiveSheetIndex(0);

	// Redirect output to a client’s web browser (Xls)
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="'. strtolower(remove_accents($project_name)) .'-'. date('Y-m-d') .'.xlsx"');
	header('Cache-Control: max-age=0');

	$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
	$writer->save('php://output');
	exit;

}

function hb_generate_aptstatus_excel_all_projects() {

	require_once 'vendor/autoload.php';

	global $wpdb, $post;

	// Get all project blog IDs
	$project_ids = [];
	$sql = 'SELECT blog_id
			FROM wp_blogs
			WHERE blog_id > 1
			ORDER by blog_id';
	$results = $wpdb->get_results($sql);

	foreach ($results as $project)
		$project_ids[] = $project->blog_id;

	// Get change timestamps
	$last_updated = array();
	foreach ($project_ids as $project_id) {

		$sql = "SELECT post_id, timestamp 
				FROM hb_log l
				WHERE site_id = {$project_id} AND log_key = 'apartment-status' 
					AND timestamp = (SELECT MAX(timestamp) 
									 FROM hb_log 
									 WHERE hb_log.post_id = l.post_id AND hb_log.log_key = 'apartment-status' AND hb_log.site_id = {$project_id})
				ORDER BY post_id";
		$results = $wpdb->get_results($sql);
		foreach ($results as $row)
			$last_updated[$project_id][$row->post_id] = $row->timestamp;
	}

	$apartment_info = [];
	foreach ($project_ids as $project_id) {

		// Switch to correct blog
		switch_to_blog($project_id);
		$project_name = get_bloginfo('name');

		// Get apartments from database
		$apts = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');

		// Sort apartments into array
		while ($apts->have_posts()) {

			$apts->the_post();

			$stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
			$stage = (!$stage || empty($stage)) ? 1 : $stage;

			$changed = isset($last_updated[$project_id][$post->ID]) ? $last_updated[$project_id][$post->ID] : $post->post_date;

			if (strtotime($changed) <= strtotime('2017-01-01'))
				$changed = '-';

			$apt = array(
				$project_name,
				$stage,
				get_the_title(),
				get_post_meta($post->ID, 'apartment-house', true),
				get_post_meta($post->ID, 'apartment-floor', true),
				get_post_meta($post->ID, 'apartment-rooms', true),
				get_post_meta($post->ID, 'apartment-size', true),
				get_post_meta($post->ID, 'apartment-deposit', true),
				get_post_meta($post->ID, 'apartment-fee', true),
				get_post_meta($post->ID, 'apartment-balcony', true),
				get_post_meta($post->ID, 'apartment-status', true),
				$changed
			);

			$apartment_info[] = $apt;

		}

	}

	// Restore to correct blog
	restore_current_blog();

	// Data
	$titles = array();
	$titles[] = array('Projekt', 'Etapp', 'Nr', 'Hus', 'Våning', 'Rum', 'Storlek (m2)', 'Insats', 'Månadsavgift', 'Balkong (m2)', 'Status', 'Ändrad');

	// Styles
	$styleArray = array(
		'font' => array(
			'bold' => true
		),
		'alignment' => array(
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
		)
	);

	// Create new Spreadsheet object
	$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
	$spreadsheet->getSheet(0)->setTitle('Översikt samtliga projekt');

	// Set active sheet index to the first sheet, so Excel opens this as the first sheet
	$spreadsheet->setActiveSheetIndex(0);

	// Fill with data
	$spreadsheet->getActiveSheet()->fromArray($titles);
	$spreadsheet->getActiveSheet()->fromArray($apartment_info, null, 'A2');
	$spreadsheet->getActiveSheet()->getStyle('A1:J1')->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->setAutoFilter('A1:L1');
	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(35);
	$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(10);
	$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(10);
	$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(12);
	$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(12);
	$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(16);
	$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(16);
	$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(16);
	$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(20);

	// Redirect output to a client’s web browser (Xls)
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="projekt-oversikt.xlsx"');
	header('Cache-Control: max-age=0');

	$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
	$writer->save('php://output');
	exit;

}

function hb_generate_aptstatus_excel_all_projects() {

	require_once 'vendor/autoload.php';

	global $wpdb, $post;

	// Get all project blog IDs
	$project_ids = [];
	$sql = 'SELECT blog_id
			FROM wp_blogs
			WHERE blog_id > 1
			ORDER by blog_id';
	$results = $wpdb->get_results($sql);

	foreach ($results as $project)
		$project_ids[] = $project->blog_id;

	// Get change timestamps
	$last_updated = array();
	foreach ($project_ids as $project_id) {

		$sql = "SELECT post_id, timestamp 
				FROM hb_log l
				WHERE site_id = {$project_id} AND log_key = 'apartment-status' 
					AND timestamp = (SELECT MAX(timestamp) 
									 FROM hb_log 
									 WHERE hb_log.post_id = l.post_id AND hb_log.log_key = 'apartment-status' AND hb_log.site_id = {$project_id})
				ORDER BY post_id";
		$results = $wpdb->get_results($sql);
		foreach ($results as $row)
			$last_updated[$project_id][$row->post_id] = $row->timestamp;
	}

	$apartment_info = [];
	foreach ($project_ids as $project_id) {

		// Switch to correct blog
		switch_to_blog($project_id);
		$project_name = get_bloginfo('name');

		// Get apartments from database
		$apts = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');

		// Sort apartments into array
		while ($apts->have_posts()) {

			$apts->the_post();

			$stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
			$stage = (!$stage || empty($stage)) ? 1 : $stage;

			$changed = isset($last_updated[$project_id][$post->ID]) ? $last_updated[$project_id][$post->ID] : $post->post_date;

			if (strtotime($changed) <= strtotime('2017-01-01'))
				$changed = '-';

			$apt = array(
				$project_name,
				$stage,
				get_the_title(),
				get_post_meta($post->ID, 'apartment-house', true),
				get_post_meta($post->ID, 'apartment-floor', true),
				get_post_meta($post->ID, 'apartment-rooms', true),
				get_post_meta($post->ID, 'apartment-size', true),
				get_post_meta($post->ID, 'apartment-deposit', true),
				get_post_meta($post->ID, 'apartment-fee', true),
				get_post_meta($post->ID, 'apartment-balcony', true),
				get_post_meta($post->ID, 'apartment-status', true),
				$changed
			);

			$apartment_info[] = $apt;

		}

	}

	// Restore to correct blog
	restore_current_blog();

	// Data
	$titles = array();
	$titles[] = array('Projekt', 'Etapp', 'Nr', 'Hus', 'Våning', 'Rum', 'Storlek (m2)', 'Insats', 'Månadsavgift', 'Balkong (m2)', 'Status', 'Ändrad');

	// Styles
	$styleArray = array(
		'font' => array(
			'bold' => true
		),
		'alignment' => array(
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
		)
	);

	// Create new Spreadsheet object
	$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
	$spreadsheet->getSheet()->setTitle('Översikt samtliga projekt');

	// Set active sheet index to the first sheet, so Excel opens this as the first sheet
	$spreadsheet->setActiveSheetIndex(0);

	// Fill with data
	$spreadsheet->getActiveSheet()->fromArray($titles);
	$spreadsheet->getActiveSheet()->fromArray($apartment_info, null, 'A2');
	$spreadsheet->getActiveSheet()->getStyle('A1:J1')->applyFromArray($styleArray);
	$spreadsheet->getActiveSheet()->setAutoFilter('A1:L1');
	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(35);
	$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(10);
	$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(10);
	$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(12);
	$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(12);
	$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(16);
	$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(16);
	$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(16);
	$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(14);
	$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(20);

	// Redirect output to a client’s web browser (Xls)
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="projekt-oversikt.xlsx"');
	header('Cache-Control: max-age=0');

	$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Excel2007');
	$writer->save('php://output');
	exit;

}

// Adds submenus
function options_page() {

	$title = 'Hökerum Bygg';

	add_menu_page( $title, $title, 'manage_options', 'hb-general', 'hb_options_general' );
	add_submenu_page( 'hb-general', 'Allmänt', 'Allmänt', 'manage_options', 'hb-general', 'hb_options_general' );
	add_submenu_page( 'hb-general', 'Intresseanmälningar', 'Intresseanmälningar', 'manage_options', 'hb-options-interests', 'hb_options_interests' );
	add_submenu_page( 'hb-general', 'Felanmälningar', 'Felanmälningar', 'manage_options', 'hb-options-fault-reports', 'hb_options_fault_reports' );
	add_submenu_page( 'hb-general', 'Statistik', 'Statistik', 'manage_options', 'hb-options-stats', 'hb_options_stats' );
	add_submenu_page( 'hb-options-stats', 'Försäljningslogg', 'Försäljningslogg', 'manage_options', 'hb-options-saleslog', 'hb_options_saleslog' );

}

function register_project_info() {

	register_setting( 'hb-general', 'hb-footer-text' );
	register_setting( 'hb-general', 'hb-no-free-apartments' );
	register_setting( 'hb-general', 'hb-no-free-premises' );
	register_setting( 'hb-general', 'hb-email-interest-apts' );
	register_setting( 'hb-general', 'hb-email-interest-premises' );
	register_setting( 'hb-general', 'hb-email-faults-apts' );
	register_setting( 'hb-general', 'hb-email-faults-aptsbuy' );
	register_setting( 'hb-general', 'hb-email-faults-premises' );
	
}

function change_wp_title($title) {

	global $wp_query, $wpdb, $post;

	$postID = $post->ID;

	// Check page template
	$sql = "SELECT meta_value
			FROM wp_postmeta
			WHERE post_id = {$postID} AND meta_key = '_wp_page_template'";
	$template = $wpdb->get_var($sql);
	
	switch (pathinfo($template, PATHINFO_FILENAME)) {
	
		case 'section-bostadsratter':
		case 'single-felanmalan-bostadsratt':
			$title = $post->post_title;
			query_posts('pagename=bostadsratter');
			the_post();
			wp_reset_query();
			return $title . ' | ';
			break;
			
		case 'section-entreprenad': 
			$title = $post->post_title;
			query_posts('pagename=entreprenad');
			the_post();
			wp_reset_query();
			return $title . ' | ';
			break;
			
		case 'section-tryggt-byggt': 
			$title = $post->post_title;
			query_posts('pagename=tryggt-byggt');
			the_post();
			wp_reset_query();
			return $title . ' | ';
			break;
			
		case 'single-intresseanmalan-hyresratt': 
		case 'single-felanmalan-hyresratt': 
		case 'section-hyresratter': 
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
	
	// If regular post
	if ($post->post_type == 'post' && is_single()) {
	
		list($term) = array_values(get_the_terms($post->ID, 'category'));
		$title = $post->post_title;
		wp_reset_query();
		return $title . ' | ' . $term->name . ' | ';
	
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

	$posttypes = array_merge($posttypes, array('frontpuff', 'frontbild', 'bostadsrattsprojekt', 'hyresratt', 'lokal', 'referensjobb'));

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

	if ($_SERVER['REMOTE_ADDR'] == '195.198.32.219') {

		$role = get_role('apt_manager');
		
		$role->add_cap('delete_post');
	
	}

}


function get_domain_mapped_url( $custom_blog_id ) {

    // Enable WordPress DB connection
    global $wpdb;

    // To reduce the number of database queries, save the results the first time we encounter each blog ID.
    static $return_url = array();

    $wpdb->dmtable = $wpdb->base_prefix . 'domain_mapping';

    if ( !isset( $return_url[ $custom_blog_id ] ) ) {
        $s = $wpdb->suppress_errors();

        if ( get_site_option( 'dm_no_primary_domain' ) == 1 ) {
            $domain = $wpdb->get_var( "SELECT domain FROM {$wpdb->dmtable} WHERE blog_id = '{$custom_blog_id}' AND domain = '" . $wpdb->escape( $_SERVER[ 'HTTP_HOST' ] ) . "' LIMIT 1" );
            if ( null == $domain ) {
                $return_url[ $custom_blog_id ] = untrailingslashit( get_site_url( $custom_blog_id ) );
                return $return_url[ $custom_blog_id ];
            }
        } else {
            // get primary domain, if we don't have one then return original url.
            $domain = $wpdb->get_var( "SELECT domain FROM {$wpdb->dmtable} WHERE blog_id = '{$custom_blog_id}' AND active = 1 LIMIT 1" );
            if ( null == $domain ) {
                $return_url[ $wpdb->blogid ] = untrailingslashit( get_site_url( $custom_blog_id ) );
                return $return_url[ $custom_blog_id ];
            }
        }

        $wpdb->suppress_errors( $s );
        if ( false == isset( $_SERVER[ 'HTTPS' ] ) )
            $_SERVER[ 'HTTPS' ] = 'Off';
        $protocol = ( 'on' == strtolower( $_SERVER[ 'HTTPS' ] ) ) ? 'https://' : 'http://';
        if ( $domain ) {
            $return_url[ $custom_blog_id ] = untrailingslashit( $protocol . $domain  );
            $setting = $return_url[ $custom_blog_id ];
        } else {
            $return_url[ $custom_blog_id ] = false;
        }
    } elseif ( $return_url[ $custom_blog_id ] !== FALSE) {
        $setting = $return_url[ $custom_blog_id ];
    }

    return $setting;
}
						
function replace_mail($matches) {

	return '<span class="decode-email" data-mail="'.base64_encode($matches[1]).'"></span>';
	
};


add_action( 'init', 'build_taxonomies', 0 );
add_action( 'init', 'register_my_menus' );
add_action( 'init', 'register_post_types' );
add_action( 'admin_init', 'register_project_info' );
add_action( 'admin_menu', 'options_page' );
add_action( 'add_meta_boxes', 'add_custom_meta_boxes' );
add_action( 'save_post', 'save_meta_box' );
add_action( 'admin_post_hb_generate_aptstatus_excel', 'hb_generate_aptstatus_excel' );
add_action( 'admin_post_hb_generate_aptstatus_excel_all', 'hb_generate_aptstatus_excel_all_projects' );

add_action( 'admin_init', 'do_stuff' );

add_filter( 'cmspo_post_types', 'change_order_post_types' );
add_filter( 'cmspo_page_label', 'change_order_title' );
add_filter( 'wp_title', 'change_wp_title' );
add_filter( 'excerpt_length', 'custom_excerpt_length' );
