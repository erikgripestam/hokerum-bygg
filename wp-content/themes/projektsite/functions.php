<?php
global $wpdb;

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
		'menu_position' => 5,
		'supports' => array('title','editor', 'page-attributes')
	); 
	register_post_type('frontbild',$args);

	$labels = array(
		'name' => 'Lägenheter',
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
		'menu_name' => 'Lägenheter'
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true, 
		'show_in_menu' => true, 
		'query_var' => true,
		'rewrite' => true,
		'capability_type' => 'apartment',
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'register_meta_box_cb' => 'add_apartment_meta_box',
		'menu_position' => 5,
		'supports' => array('title','editor','page-attributes')
	); 
	register_post_type('lagenhet',$args);
	
}

function apartment_box_html() {

	global $post;

	$meta = array();
	$meta[] = get_post_meta($post->ID, 'apartment-status', true);
	$meta[] = get_post_meta($post->ID, 'apartment-floor', true);
	$meta[] = get_post_meta($post->ID, 'apartment-rooms', true);
	$meta[] = get_post_meta($post->ID, 'apartment-size', true);
	$meta[] = get_post_meta($post->ID, 'apartment-deposit', true);
	$meta[] = get_post_meta($post->ID, 'apartment-fee', true);
	$meta[] = get_post_meta($post->ID, 'apartment-balcony', true);
	$meta[] = get_post_meta($post->ID, 'apartment-other', true);
	$meta[] = get_post_meta($post->ID, 'apartment-house', true);
	$meta[] = get_post_meta($post->ID, 'apartment-stage', true);
	$meta[] = get_post_meta($post->ID, 'apartment-livingfee', true);
	
	wp_nonce_field( 'apartment-info', 'apartment_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	<?php if (!current_user_can('manage_options')): ?>
	#postdivrich, #pageparentdiv, #planlosningdiv {
		display: none !important;
	}
	<?php endif; ?>
	</style>
	
	<div class="form-wrap">

		<div class="form-field">  
		    <label for="apartment-status">Status</label>  
		    <select name="apartment-status" id="apartment-status">
		    	<option value="Ledig"<?php if ($meta[0] == 'Ledig'): ?> selected="selected"<?php endif; ?>>Ledig</option>
		    	<option value="Bokad"<?php if ($meta[0] == 'Bokad'): ?> selected="selected"<?php endif; ?>>Bokad</option>
		    	<option value="Såld"<?php if ($meta[0] == 'Såld'): ?> selected="selected"<?php endif; ?>>Såld</option>
		    </select>
		</div>
		
		<?php if (current_user_can('manage_options')): ?>

		<div class="form-field">  
		    <label for="apartment-house">Hus</label>  
		    <select name="apartment-house" id="apartment-house">
		    	<?php for ($i=1; $i<11; $i++): ?>
		    	<option value="<?php echo $i; ?>"<?php if ($meta[8] == $i): ?> selected="selected"<?php endif; ?>><?php echo $i; ?></option>
		    	<?php endfor; ?>
		    </select>
		</div>

		<div class="form-field">  
		    <label for="apartment-floor">Våning</label>  
		    <select name="apartment-floor" id="apartment-floor">
		    	<?php for ($i=1; $i<101; $i++): ?>
		    	<option value="<?php echo $i; ?>"<?php if ($meta[1] == $i): ?> selected="selected"<?php endif; ?>><?php echo $i; ?></option>
		    	<?php endfor; ?>
		    </select>
		</div>
		
		<div class="form-field">  
		    <label for="apartment-rooms">Rum</label>  
		    <input type="text" name="apartment-rooms" id="apartment-rooms" value="<?php echo $meta[2]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-size">Storlek</label>  
		    <input type="text" name="apartment-size" id="apartment-size" value="<?php echo $meta[3]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-deposit">Insats</label>  
		    <input type="text" name="apartment-deposit" id="apartment-deposit" value="<?php echo $meta[4]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-fee">Månadsavgift</label>  
		    <input type="text" name="apartment-fee" id="apartment-fee" value="<?php echo $meta[5]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-livingfee">Bokostnad</label>  
		    <input type="text" name="apartment-livingfee" id="apartment-livingfee" value="<?php echo $meta[10]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-balcony">Balkong</label>  
		    <input type="text" name="apartment-balcony" id="apartment-balcony" value="<?php echo $meta[6]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-stage">Etapp</label>  
		    <input type="text" name="apartment-stage" id="apartment-stage" value="<?php echo $meta[9]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-other">Övrigt</label>  
		    <textarea name="apartment-other" id="apartment-other" cols="30" rows="10"><?php echo $meta[7]; ?></textarea>
		</div>
		
		<?php endif; ?>
	
	</div>
	
	<?php

}

function save_meta_box($post_id) {

    global $post, $wpdb;
    
    if (isset($_POST['apartment_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['apartment_wpnonce'], 'apartment-info' ) )  
 			return $post_id;  
   
    	if ( !current_user_can( 'edit_apartment', $post_id ) )  
    		return $post_id;

	    if (isset($_POST['apartment-status'])) {

		    $oldValue = get_post_meta($post_id, 'apartment-status', true);
		    $newValue = trim($_POST['apartment-status']);

		    if ($oldValue != $newValue) {

		    	$post = get_post($post_id);
				$site_id = get_current_blog_id();

			    $sql = "INSERT INTO hb_log (site_id, post_id, log_type, log_key, log_value, log_comment)
							VALUES($site_id, $post_id, 'post_meta', 'apartment-status', '{$newValue}', 'Lgh {$post->post_title} ({$oldValue} => {$newValue})')";
			    $wpdb->query($sql);

		    }

	    }
    		
    	foreach ($_POST as $key => $value) {
    	
    		if (strpos($key, 'apartment-') === 0) {
    		
    			update_post_meta( $post_id, $key, $value );
    		
    		}
    				
    	}
    
    }
    
}

function add_apartment_meta_box() {
	add_meta_box('apartment-box', 'Information', 'apartment_box_html', 'lagenhet', 'side', 'low');
}

function project_options_general() {
	
	$status = get_option('general-project-status');
	$apt_list_setting = get_option('general-apt-show-status') ? get_option('general-apt-show-status') : 'all';
	
	?>
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Allmänt</h2>
		
		<?php if (isset($_GET['settings-updated'])): ?>
		<div id="message" class="updated"><p><strong>Uppgifterna sparades!</strong></p></div>  
		<?php endif; ?>
		
		<form method="post" action="options.php">
		
			<?php settings_fields( 'project-general' ); ?>
			
			<p>
				<strong>Kontaktuppgifter i sidfot</strong><br />
				<textarea name="general-footer-text" cols="75" rows="5"><?php echo get_option('general-footer-text'); ?></textarea>
			</p>
			
			<p>
				<strong>Google-karta</strong><br />
				<textarea name="general-google-map" cols="75" rows="10"><?php echo get_option('general-google-map'); ?></textarea>
			</p>
			
			<p>
				<strong>E-post till intresseanmälan</strong><br />
				<input type="text" name="general-interest-email" id="general-interest-email" value="<?php echo get_option('general-interest-email'); ?>" />
			</p>
			
			<p>
				<strong>Google Analytics-kod</strong><br />
				<input type="text" name="general-google-analytics" id="general-google-analytics" value="<?php echo get_option('general-google-analytics'); ?>" />
			</p>
			
			<p>
				<strong>Bakgrundsfärg (HEX-kod, #RRGGBB)</strong><br />
				<input type="text" name="general-background-color" id="general-background-color" value="<?php echo get_option('general-background-color'); ?>" placeholder="#FFFFFF" />
			</p>
			
			<p>
				<strong style="display: block; padding-bottom: .25em;">Lägenhetslista</strong>
				<input type="radio" name="general-apt-show-status" value="all"<?php if ($apt_list_setting == 'all'): ?> checked="checked"<?php endif; ?> /> Visa alla &nbsp;
				<input type="radio" name="general-apt-show-status" value="free-booked"<?php if ($apt_list_setting == 'free-booked'): ?> checked="checked"<?php endif; ?> /> Visa lediga och bokade
			</p>
			
			<p>
				<input type="submit" value="Spara" class="button-primary" />
			</p>
		
		</form>
		
	</div>	
	<?php

}

function project_options_factbox() {

	global $wpdb;

	$statuses = array(
		'- Inte satt -', 
		'Projektering',
		'Säljstart',
		'Byggstart',
		'Inredningsval',
		'Inflytt'
	);
	
	$stages = get_option('factbox-stages');
	if (!$stages) {
		$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
				FROM wp_{$wpdb->blogid}_postmeta
		    	WHERE meta_key = 'apartment-stage'";
		$stages = $wpdb->get_results($sql);
		
		$stages = sizeof($stages);
	}
	
	$fact_city = get_option('factbox-city');
	$fact_address = get_option('factbox-address');
	$fact_houses = get_option('factbox-houses');
	$fact_apartments = get_option('factbox-apartments');
	$fact_roomcount = get_option('factbox-roomcount');
	$fact_deposit = get_option('factbox-deposit');
	$fact_fee = get_option('factbox-fee');
	$fact_sizeapt = get_option('factbox-sizeapt');
	$fact_balconies = get_option('factbox-balconies');
	$fact_movein = get_option('factbox-movein');
	$fact_status = get_option('factbox-status');
	$fact_show_list = get_option('factbox-show-list');
	
	$fact_city = !is_array($fact_city) ? array($fact_city) : $fact_city;
	$fact_address = !is_array($fact_address) ? array($fact_address) : $fact_address;
	$fact_houses = !is_array($fact_houses) ? array($fact_houses) : $fact_houses;
	$fact_apartments = !is_array($fact_apartments) ? array($fact_apartments) : $fact_apartments;
	$fact_roomcount = !is_array($fact_roomcount) ? array($fact_roomcount) : $fact_roomcount;
	$fact_deposit = !is_array($fact_deposit) ? array($fact_deposit) : $fact_deposit;
	$fact_fee = !is_array($fact_fee) ? array($fact_fee) : $fact_fee;
	$fact_sizeapt = !is_array($fact_sizeapt) ? array($fact_sizeapt) : $fact_sizeapt;
	$fact_balconies = !is_array($fact_balconies) ? array($fact_balconies) : $fact_balconies;
	$fact_movein = !is_array($fact_movein) ? array($fact_movein) : $fact_movein;
	$fact_status = !is_array($fact_status) ? array($fact_status) : $fact_status;
	
	if (!$fact_show_list) {
		
		$fact_show_list = array();
		
		for ($i=0; $i<$stages; $i++)
			$fact_show_list[$i] = 'all';
		
	}

	?>
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/styling.css" media="all" />
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Faktarutan</h2>
		
		<?php if (isset($_GET['settings-updated'])): ?>
		<div id="message" class="updated"><p><strong>Uppgifterna sparades!</strong></p></div>  
		<?php endif; ?>
		
		<form method="post" action="options.php">
		
			<?php settings_fields( 'project-factbox' ); ?>
			
			<p>
				<strong>Antal etapper: </strong><br />
				<select name="factbox-stages" id="factbox-stages">
					<?php for ($i=1; $i<=10; $i++): ?>
					<option value="<?php echo $i; ?>"<?php if ($i == $stages): ?> selected="selected"<?php endif; ?>><?php echo $i; ?> st</option>
					<?php endfor; ?>
				</select>
			</p>
			
			<div class="stage-data">
			
				<ul>
					<?php for ($i=1; $i<=$stages; $i++): ?>
					<li>Etapp <?php echo $i; ?></li>
					<?php endfor; ?>
				</ul>

				<?php for ($i=0; $i<$stages; $i++): ?>
				<div class="stage">
			
					<p>
						<strong>Ort</strong><br />
						<input type="text" name="factbox-city[]" value="<?php echo $fact_city[$i]; ?>" style="width: 300px" />
					</p>
					
					<p>
						<strong>Adress</strong><br />
						<input type="text" name="factbox-address[]" value="<?php echo $fact_address[$i]; ?>" style="width: 300px" />
					</p>
					
					<p>
						<strong>Antal hus</strong><br />
						<input type="text" name="factbox-houses[]" value="<?php echo $fact_houses[$i]; ?>" style="width: 300px" />
					</p>
					
					<p>
						<strong>Antal lägenheter</strong><br />
						<input type="text" name="factbox-apartments[]" value="<?php echo $fact_apartments[$i]; ?>" style="width: 300px" />
					</p>
					
					<p>
						<strong>Antal rum</strong><br />
						<input type="text" name="factbox-roomcount[]" value="<?php echo $fact_roomcount[$i]; ?>" style="width: 300px" />
					</p>
					
					<p>
						<strong>Spann insats</strong><br />
						<input type="text" name="factbox-deposit[]" value="<?php echo $fact_deposit[$i]; ?>" style="width: 300px" />
					</p>
					
					<p>
						<strong>Spann månadsavgift</strong><br />
						<input type="text" name="factbox-fee[]" value="<?php echo $fact_fee[$i]; ?>" style="width: 300px" />
					</p>
					
					<p>
						<strong>Storlek lägenheter</strong><br />
						<textarea name="factbox-sizeapt[]" cols="40" rows="3"><?php echo $fact_sizeapt[$i]; ?></textarea>
					</p>
					
					<p>
						<strong>Balkonger</strong><br />
						<textarea name="factbox-balconies[]" cols="40" rows="3"><?php echo $fact_balconies[$i]; ?></textarea>
					</p>
					
					<p>
						<strong>Inflyttning</strong><br />
						<textarea name="factbox-movein[]" cols="40" rows="3"><?php echo $fact_movein[$i]; ?></textarea>
					</p>
					
					<p>
						<strong>Status</strong><br />
						<select name="factbox-status[]" id="factbox-status">
							<?php foreach ($statuses as $key => $value): ?>
							<option value="<?php echo $key; ?>"<?php if ($fact_status[$i] == $key): ?> selected="selected"<?php endif; ?>><?php echo $value; ?></option>
							<?php endforeach; ?>
						</select>
					</p>
			
					<p>
						<strong>Lägenhetslista</strong><br />
						<select name="factbox-show-list[]" id="factbox-show-list">
							<option value="all"<?php if ($fact_show_list[$i] == 'all'): ?> selected="selected"<?php endif; ?>>Visa alla</option>
							<option value="free-booked"<?php if ($fact_show_list[$i] == 'free-booked'): ?> selected="selected"<?php endif; ?>>Visa lediga och bokade</option>
						</select>
					</p>
			
				</div>
				<?php endfor; ?>
			
			</div>
			
			<p>
				<input type="submit" value="Spara" class="button-primary" />
			</p>
		
		</form>
		
	</div>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/plugins.js"></script>
	<?php

}

function project_options_images() {

	global $wpdb;

	$existingImages = getUserImages();
	
	// Get all pages
	$sql = "SELECT ID, post_title
			FROM wp_{$wpdb->blogid}_posts
			WHERE post_type = 'page'
			ORDER BY post_title";
	$pages = $wpdb->get_results($sql);
	
	// Get infopuff link
	$infopuffLink = get_option('images-infopuff-link');
	$infopuffLink2 = get_option('images-infopuff-2-link');
	$infopuffLinkMobile = get_option('images-infopuff-link-mobile');
	$infopuffLinkMobile2 = get_option('images-infopuff-2-link-mobile');

	?>
	
	<style type="text/css">
	.form-wrap {
		background: #eee;
		border: 1px solid #888;
		padding: 15px;
		border-radius: 5px;
		width: 750px;
	}
	
	.form-wrap h2 {
		margin: 0 0 10px 0;
		padding: 0;
	}
	
	.form-wrap input[type=file] {
		background: none;
	}
	</style>
	
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Bilder till projektsite</h2>
		
		<p>
			Här laddar du upp de bilder som används på statiska ställen på projektsiten, som logotyp och sidhuvud.
		</p>
		
		<br />
		
		<div class="form-wrap">
		
			<h2>Logotyp</h2>
			
			<p>Bilden bör inte vara större än <strong>215x100</strong> men den anpassas automatiskt i fall den överskrider denna storlek.</p>
			
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">
			
				<p>
					<strong>Bild</strong><br />
					<input type="file" name="logotype" style="border: none;" />
				</p>
				
				<p>
					<input type="submit" name="upload-logotype" value="Ladda upp" class="button-primary" />
				</p>
			
			</form>
			
			<?php if (array_key_exists('logo', $existingImages)): ?>
			<br />
			<p>
				<strong>Befintlig bild</strong><br />
				<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['logo']; ?>&h=125&w=215&zc=3&<?php echo uniqid(); ?>" alt="" />
			</p>
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
				<p>
					<input type="submit" value="Ta bort" class="button-primary" name="delete-logotype" />
					<input type="hidden" name="filename" value="<?php echo $existingImages['logo']; ?>" />
				</p>
			</form>
			<?php endif; ?>
		
		</div>
		
		<br />
		
		<div class="form-wrap">
		
			<h2>Sidhuvud</h2>
			
			<p>Bilden bör inte vara större än <strong>700x100</strong> men den anpassas automatiskt i fall den överskrider denna storlek.</p>
			
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">
			
				<p>
					<strong>Bild</strong><br />
					<input type="file" name="header" style="border: none;" />
				</p>
				
				<p>
					<input type="submit" name="upload-header" value="Ladda upp" class="button-primary" />
				</p>
			
			</form>
			
			<?php if (array_key_exists('header', $existingImages)): ?>
			<br />
			<p>
				<strong>Befintlig bild</strong><br />
				<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['header']; ?>&h=125&w=700&zc=3&<?php echo uniqid(); ?>" alt="" />
			</p>
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
				<p>
					<input type="submit" value="Ta bort" class="button-primary" name="delete-header" />
					<input type="hidden" name="filename" value="<?php echo $existingImages['header']; ?>" />
				</p>
			</form>
			<?php endif; ?>
		
		</div>
		
		<br />

		<?php if (array_key_exists('aptpuff', $existingImages)): ?>
		<div class="form-wrap">

			<h2>Lägenhetspuff <small>(puff förstasidan)</small></h2>

			<br />
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
				<p>
					<input type="submit" value="Ta bort" class="button-primary" name="delete-aptpuff" />
					<input type="hidden" name="filename" value="<?php echo $existingImages['aptpuff']; ?>" />
				</p>
			</form>

		</div>

		<br />
		<?php endif; ?>
		
		<div class="form-wrap">
		
			<h2>Infobild #1 <small>(puff förstasidan)</small></h2>
			
			<p>
				Bilden bör ha storleken <strong>689x350</strong> men den anpassas automatiskt i fall den överskrider denna storlek.<br />
				Vill du inte använda bild två, det vill säga en tvåkolumnslayout på förstasidan, så kan bilden vara <strong>1382x350</strong>.
			</p>

			<br />
			
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">
			
				<p>
					<strong>Bild</strong><br />
					<input type="file" name="infopuff" style="border: none;" />
				</p>
				
				<p>
					<input type="submit" name="upload-infopuff" value="Ladda upp" class="button-primary" />
				</p>
			
			</form>
			
			<?php if (array_key_exists('infopuff', $existingImages)): ?>
			<br />
			<p>
				<strong>Befintlig bild</strong><br />
				<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['infopuff']; ?>&w=689&v=<?php echo uniqid(); ?>" alt="" />
			</p>
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
				<p>
					<input type="submit" value="Ta bort" class="button-primary" name="delete-infopuff" />
					<input type="hidden" name="filename" value="<?php echo $existingImages['infopuff']; ?>" />
				</p>
			</form>
			
			<br />
			
			<form action="options.php" method="post">
			
			<?php settings_fields( 'project-images' ); ?>
			
			<p>
				<strong>Länka till sida</strong>
			</p>
			
			<p>
				<select name="images-infopuff-link" id="images-infopuff-link">
					<option value="0"<?php if ($infopuffLink == 0): ?> selected="selected"<?php endif; ?>>- Ingen länk -</option>
					<?php foreach ($pages as $p): ?>
					<option value="<?php echo $p->ID; ?>"<?php if ($infopuffLink == $p->ID): ?> selected="selected"<?php endif; ?>><?php echo $p->post_title; ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			
			<p>
				<input type="submit" value="Spara" class="button-primary" />
			</p>
			
			</form>
			
			<?php endif; ?>
		
		</div>
		
		<br />

		<?php if (array_key_exists('infopuff', $existingImages)): ?>
			<div class="form-wrap">

				<h2>Infobild #2 <small>(puff förstasidan)</small></h2>

				<p>Bilden bör ha storleken <strong>689x350</strong> men den anpassas automatiskt i fall den överskrider denna storlek.</p>

				<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">

					<p>
						<strong>Bild</strong><br />
						<input type="file" name="infopuff-2" style="border: none;" />
					</p>

					<p>
						<input type="submit" name="upload-infopuff-2" value="Ladda upp" class="button-primary" />
					</p>

				</form>

				<?php if (array_key_exists('infopuff-2', $existingImages)): ?>
					<br />
					<p>
						<strong>Befintlig bild</strong><br />
						<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['infopuff-2']; ?>&w=689&v=<?php echo uniqid(); ?>" alt="" />
					</p>
					<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
						<p>
							<input type="submit" value="Ta bort" class="button-primary" name="delete-infopuff-2" />
							<input type="hidden" name="filename" value="<?php echo $existingImages['infopuff-2']; ?>" />
						</p>
					</form>

					<br />

					<form action="options.php" method="post">

						<?php settings_fields( 'project-images2' ); ?>

						<p>
							<strong>Länka till sida</strong>
						</p>

						<p>
							<select name="images-infopuff-2-link" id="images-infopuff-2-link">
								<option value="0"<?php if ($infopuffLink2 == 0): ?> selected="selected"<?php endif; ?>>- Ingen länk -</option>
								<?php foreach ($pages as $p): ?>
									<option value="<?php echo $p->ID; ?>"<?php if ($infopuffLink2 == $p->ID): ?> selected="selected"<?php endif; ?>><?php echo $p->post_title; ?></option>
								<?php endforeach; ?>
							</select>
						</p>

						<p>
							<input type="submit" value="Spara" class="button-primary" />
						</p>

					</form>

				<?php endif; ?>

			</div>

			<br />
		<?php endif; ?>

		<div class="form-wrap">

			<h2>Infobild mobil <small>(puff förstasidan)</small></h2>

			<p>Bilden bör inte vara bredare än <strong>1080 pixlar</strong> men den anpassas automatiskt i fall den överskrider denna storlek.</p>

			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">

				<p>
					<strong>Bild</strong><br />
					<input type="file" name="infopuff-mobile" style="border: none;" />
				</p>

				<p>
					<input type="submit" name="upload-infopuff-mobile" value="Ladda upp" class="button-primary" />
				</p>

			</form>

			<?php if (array_key_exists('infopuff-mobile', $existingImages)): ?>
				<br />
				<p>
					<strong>Befintlig bild</strong><br />
					<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['infopuff-mobile']; ?>&w=600&v=<?php echo uniqid(); ?>" alt="" />
				</p>
				<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
					<p>
						<input type="submit" value="Ta bort" class="button-primary" name="delete-infopuff-mobile" />
						<input type="hidden" name="filename" value="<?php echo $existingImages['infopuff-mobile']; ?>" />
					</p>
				</form>

				<br />

				<form action="options.php" method="post">

					<?php settings_fields( 'project-images-mobile' ); ?>

					<p>
						<strong>Länka till sida</strong>
					</p>

					<p>
						<select name="images-infopuff-link-mobile" id="images-infopuff-link-mobile">
							<option value="0"<?php if ($infopuffLinkMobile == 0): ?> selected="selected"<?php endif; ?>>- Ingen länk -</option>
							<?php foreach ($pages as $p): ?>
								<option value="<?php echo $p->ID; ?>"<?php if ($infopuffLinkMobile == $p->ID): ?> selected="selected"<?php endif; ?>><?php echo $p->post_title; ?></option>
							<?php endforeach; ?>
						</select>
					</p>

					<p>
						<input type="submit" value="Spara" class="button-primary" />
					</p>

				</form>

			<?php endif; ?>

		</div>

		<br />

		<div class="form-wrap">

			<h2>Infobild mobil #2 <small>(puff förstasidan)</small></h2>

			<p>Bilden bör inte vara bredare än <strong>1080 pixlar</strong> men den anpassas automatiskt i fall den överskrider denna storlek.</p>

			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">

				<p>
					<strong>Bild</strong><br />
					<input type="file" name="infopuff-2-mobile" style="border: none;" />
				</p>

				<p>
					<input type="submit" name="upload-infopuff-2-mobile" value="Ladda upp" class="button-primary" />
				</p>

			</form>

			<?php if (array_key_exists('infopuff-2-mobile', $existingImages)): ?>
				<br />
				<p>
					<strong>Befintlig bild</strong><br />
					<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['infopuff-2-mobile']; ?>&w=600&v=<?php echo uniqid(); ?>" alt="" />
				</p>
				<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
					<p>
						<input type="submit" value="Ta bort" class="button-primary" name="delete-infopuff-2-mobile" />
						<input type="hidden" name="filename" value="<?php echo $existingImages['infopuff-2-mobile']; ?>" />
					</p>
				</form>

				<br />

				<form action="options.php" method="post">

					<?php settings_fields( 'project-images2-mobile' ); ?>

					<p>
						<strong>Länka till sida</strong>
					</p>

					<p>
						<select name="images-infopuff-2-link-mobile" id="images-infopuff-2-link-mobile">
							<option value="0"<?php if ($infopuffLinkMobile2 == 0): ?> selected="selected"<?php endif; ?>>- Ingen länk -</option>
							<?php foreach ($pages as $p): ?>
								<option value="<?php echo $p->ID; ?>"<?php if ($infopuffLinkMobile2 == $p->ID): ?> selected="selected"<?php endif; ?>><?php echo $p->post_title; ?></option>
							<?php endforeach; ?>
						</select>
					</p>

					<p>
						<input type="submit" value="Spara" class="button-primary" />
					</p>

				</form>

			<?php endif; ?>

		</div>

		<br />
		
		<div class="form-wrap">
		
			<h2>Bakgrundsbild</h2>
			
			<p>Ladda upp valfri bild som du vill ha som bakgrundsbild. Bör vara 1920x1200 eller större för att passa de flesta skärmar.</p>
			
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">
			
				<p>
					<strong>Bild</strong><br />
					<input type="file" name="bgimage" style="border: none;" />
				</p>
				
				<p>
					<input type="submit" name="upload-bgimage" value="Ladda upp" class="button-primary" />
				</p>
			
			</form>
			
			<?php if (array_key_exists('bgimage', $existingImages)): ?>
			<br />
			<p>
				<strong>Befintlig bild</strong><br />
				<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['bgimage']; ?>&w=400&<?php echo uniqid(); ?>" alt="" />
			</p>
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
				<p>
					<input type="submit" value="Ta bort" class="button-primary" name="delete-bgimage" />
					<input type="hidden" name="filename" value="<?php echo $existingImages['bgimage']; ?>" />
				</p>
			</form>
			<?php endif; ?>
		
		</div>
	
	</div>
	
	<?php
}

function project_options_countdown() {

	global $wpdb;

	$existingImages = getUserImages();

	// Get image text
	$countdownDescription = get_option('countdown-description');

	// Get date information
	$countdownYear = get_option('countdown-year') ? intval(get_option('countdown-year')) : false;
	$countdownMonth = get_option('countdown-month') ? intval(get_option('countdown-month')) : false;
	$countdownDay = get_option('countdown-day') ? intval(get_option('countdown-day')) : false;
	$countdownHour = get_option('countdown-hour') ? intval(get_option('countdown-hour')) : false;
	$countdownMinute = get_option('countdown-minute') ? intval(get_option('countdown-minute')) : false;

	?>

	<style type="text/css">
		.form-wrap {
			background: #eee;
			border: 1px solid #888;
			padding: 15px;
			border-radius: 5px;
			width: 750px;
		}

		.form-wrap h2 {
			margin: 0 0 10px 0;
			padding: 0;
		}

		.form-wrap input[type=file] {
			background: none;
		}
	</style>

	<div class="wrap">

		<h2>Nedräkning</h2>

		<p>
			Här ställer du in datum och bilder för nedräkningsfunktionen på förstasidan.
		</p>

		<br />

		<div class="form-wrap">

			<h2>Datum</h2>

			<p>Välj det datum och den tidpunkt du vill att nedräkningen ska gälla för.</p>

			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">

				<input type="submit" name="remove-countdown" class="button-primary" value="Nollställ">

				<br><br>

			</form>

			<form action="options.php" method="post">

				<?php settings_fields( 'project-countdown' ); ?>

				<p>
					<select name="countdown-year">
						<option value="-">år</option>
						<?php for ($year=date('Y'),$i=0; $i<5; $i++,$year++): ?>
							<option value="<?php echo $year; ?>"<?php if ($year==$countdownYear): ?> selected="selected""<?php endif; ?>><?php echo $year; ?></option>
						<?php endfor; ?>
					</select>
					<select name="countdown-month">
						<option value="-">månad</option>
						<?php for ($i=1; $i<=12; $i++): ?>
							<option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>"<?php if ($i==$countdownMonth): ?> selected="selected""<?php endif; ?>><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></option>
						<?php endfor; ?>
					</select>
					<select name="countdown-day">
						<option value="-">dag</option>
						<?php for ($i=1; $i<=31; $i++): ?>
							<option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>"<?php if ($i==$countdownDay): ?> selected="selected""<?php endif; ?>><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></option>
						<?php endfor; ?>
					</select>

					kl.

					<select name="countdown-hour">
						<option value="-">hh</option>
						<?php for ($i=0; $i<24; $i++): ?>
							<option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>"<?php if ($i===$countdownHour): ?> selected="selected""<?php endif; ?>><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></option>
						<?php endfor; ?>
					</select>

					<select name="countdown-minute">
						<option value="-">mm</option>
						<?php for ($i=0; $i<60; $i++): ?>
							<option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>"<?php if ($i===$countdownMinute): ?> selected="selected""<?php endif; ?>><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></option>
						<?php endfor; ?>
					</select>
				</p>
				
				<p style="margin-top: 1em;">
					<input type="submit" class="button-primary" value="Spara">
				</p>

			</form>

		</div>

		<br />

		<div class="form-wrap">

			<h2>Bildtext</h2>

			<p>Fyll i den text du vill ska stå på nedräkningsbilden.</p>

			<form action="options.php" method="post">

				<?php settings_fields( 'project-countdown-text' ); ?>

				<p>
					<textarea name="countdown-description" cols="60" rows="5"><?php echo $countdownDescription; ?></textarea>
				</p>

				<p style="margin-top: 1em;">
					<input type="submit" class="button-primary" value="Spara">
				</p>

			</form>

		</div>

		<br />

		<div class="form-wrap">

			<h2>Bakgrundsbild</h2>

			<p>
				Bilden bör ha storleken <strong>689x350</strong> men den anpassas automatiskt i fall den överskrider denna storlek.<br />
				Använder du fortfarande den gamla enkolumnslayouten ska bilden ha en storlek på <strong>1382x350</strong>.
			</p>

			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">

				<p>
					<strong>Bild</strong><br />
					<input type="file" name="countdown" style="border: none;" />
				</p>

				<p>
					<input type="submit" name="upload-countdown" value="Ladda upp" class="button-primary" />
				</p>

			</form>

			<?php if (array_key_exists('countdown', $existingImages)): ?>
				<br />
				<p>
					<strong>Befintlig bild</strong><br />
					<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['countdown']; ?>&w=345&<?php echo uniqid(); ?>" alt="" />
				</p>
				<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
					<p>
						<input type="submit" value="Ta bort" class="button-primary" name="delete-countdown" />
						<input type="hidden" name="filename" value="<?php echo $existingImages['countdown']; ?>" />
					</p>
				</form>
			<?php endif; ?>

		</div>

		<br />

		<div class="form-wrap">

			<h2>Bakgrundsbild mobil</h2>

			<p>Bilden bör inte vara bredare än <strong>1080 pixlar</strong> men den anpassas automatiskt i fall den överskrider denna storlek.</p>

			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">

				<p>
					<strong>Bild</strong><br />
					<input type="file" name="countdown-mobile" style="border: none;" />
				</p>

				<p>
					<input type="submit" name="upload-countdown-mobile" value="Ladda upp" class="button-primary" />
				</p>

			</form>

			<?php if (array_key_exists('countdown-mobile', $existingImages)): ?>
				<br />
				<p>
					<strong>Befintlig bild</strong><br />
					<img style="margin-top: 5px;" src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['countdown-mobile']; ?>&w=345&zc=1&<?php echo uniqid(); ?>" alt="" />
				</p>
				<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
					<p>
						<input type="submit" value="Ta bort" class="button-primary" name="delete-countdown-mobile" />
						<input type="hidden" name="filename" value="<?php echo $existingImages['countdown-mobile']; ?>" />
					</p>
				</form>
			<?php endif; ?>

		</div>

	</div>

	<?php
}

function project_options_saleslog() {

	global $wpdb;

	setlocale(LC_TIME, 'sv_SE.utf8');

	$site_id = get_current_blog_id();

	$sql = "SELECT *
			FROM hb_log
			WHERE log_key = 'apartment-status' AND site_id = {$site_id}
			ORDER BY timestamp DESC";
	$results = $wpdb->get_results($sql);

	$sales = array();
	foreach ($results as $row)
		$sales[current(explode(' ', $row->timestamp))][] = $row;

	$search = array('Ledig', 'Bokad', 'Såld');
	$replace = array(
		'<span style="color:green;">Ledig</span>',
		'<span style="color:orange;">Bokad</span>',
		'<span style="color:red;">Såld</span>'
	);

	krsort($sales);
	?>

	<div class="wrap">

		<h2>Försäljningslogg</h2>

		<form action="admin-post.php" method="post">

			<p>
				<input type="submit" value="Ladda hem översiktsblad">
				<input type="hidden" name="action" value="hb_generate_aptstatus_excel">
			</p>

		</form>

		<?php foreach ($sales as $day => $logs): ?>

			<h3><?php echo strftime('%e %B, %Y', strtotime($day)); ?></h3>

			<?php foreach ($logs as $log): ?>
				<p>
					<b><?php echo date('H:i', strtotime($log->timestamp)); ?></b> > <?php echo str_replace($search, $replace, $log->log_comment); ?>
				</p>
			<?php endforeach; ?>


		<?php endforeach; ?>

	</div>

	<?php

}

function project_options_interest() {

	global $wpdb;
	
	// Archive apt interest
	if (isset($_POST['action']) && $_POST['action'] == 'archive-interest') {
	
		$id = intval($_POST['interest-id']);
		$sql = "UPDATE hb_interest
				SET archived = 1
				WHERE id = {$id}";
		$result = $wpdb->query($sql);
		
		if ($result)
			$archivedInterest = true;
	
	}

	$sql = "SELECT i.*, p.post_title
			FROM hb_interest i
			LEFT OUTER JOIN wp_{$wpdb->blogid}_posts p ON p.ID = i.apartment_id
			WHERE project_id = {$wpdb->blogid} AND archived = 0
			ORDER BY created";
	$results = $wpdb->get_results($sql);

	?>
	<div class="wrap">
	
		<?php if ($archivedInterest): ?>
		<div id="message" class="updated"><p><strong>Intresseanmälan arkiverades!</strong></p></div>  
		<?php endif; ?>
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Intresseanmälningar</h2>
		
		<p>Här ser du vilka som anmält intresse för projektet.</p>
		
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
		
		<?php if (sizeof($results) > 0): ?>
		
			<table class="interested" cellspacing="0">
			
				<thead>
					<tr>
						<th>Namn</th>
						<th>Telefon</th>
						<th>E-post</th>
						<th>Lägenhet</th>
						<th>Övrigt</th>
						<th>Mer info</th>
						<th>Inkom</th>
						<th></th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php $odd=true; foreach ($results as $row): ?>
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
								<input type="submit" class="button-primary" value="Arkivera" />
								<input type="hidden" name="action" value="archive-interest" />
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

function project_options_import() {

	?>
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Importera lägenheter</h2>
		
		<p>Här kan du importera lägenheter från en CSV-fil. Den ska vara sparad med UTF-8 som teckenkodning, kommatecken som fältseparator och citationstecken som textangivare. Välj eventuell etapp vid behov. Filen ska innehålla följande fält i ordning:</p>
		
		<ol>
			<li>Lägenhet/våning</li>
			<li>Rum och kök</li>
			<li>Boyta</li>
			<li>Balkongyta</li>
			<li>Insats</li>
			<li>Månadsavgift</li>
			<li>Bokostnad</li>
		</ol>
		
		<p>
			Exempelfil hittar du här: <a href="http://www.hokerumbygg.se/prislista.csv">prislista.csv</a>
		</p>
		
		<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" enctype="multipart/form-data">

			<p>
				<strong>CSV-fil</strong><br />
				<input type="file" name="csv" style="border: none" />
			</p>
			
			<p>
				<strong>Etapp</strong><br />
				<select name="etapp" id="etapp">
					<option value="">Inga etapper</option>
					<?php for ($i=1; $i<=10; $i++): ?>
					<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
					<?php endfor; ?>
				</select>
			</p>
			
			<p>
				<input type="submit" name="import-apartments" class="button-primary" value="Ladda upp" />
			</p>
		
		</form>
	
	</div>
	
	<?php

}

function project_options_init() {

	global $wpdb;
	
	// Check whether or not this blog has been installed
	$sql = "SELECT COUNT(*) installed
			FROM hb_installed
			WHERE blog_id = {$wpdb->blogid}";
	$installed = intval($wpdb->get_var($sql));

	?>
	<div class="wrap">
	
		<?php if (isset($_GET['success'])): ?>
		<div id="message" class="updated"><p><strong>Initering av projektsite utförd! Gå vidare och <a href="<?php echo pathinfo($_SERVER['REQUEST_URI'], PATHINFO_DIRNAME); ?>/admin.php?page=hb-project-general">fyll i basinformation</a>.</strong></p></div>  
		<?php endif; ?>
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Initiera projektet</h2>
		
		<p>Du måste gå igenom denna process innan du börjar använda projektsiten. Den installerar nödvändiga sidor, menyer och så vidare.</p>
		
		<?php if (!$installed): ?>
		<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
			
			<p>
				<input type="hidden" name="redir-url" value="<?php echo pathinfo($_SERVER['REQUEST_URI'], PATHINFO_DIRNAME); ?>/admin.php?page=hb-project-init" />
				<input type="submit" name="hb-init-site" class="button-primary" value="Initiera siten" />
			</p>
		
		</form>
		<?php else: ?>
		<p><strong>Du har redan initierat den här siten. Gå vidare och <a href="<?php echo pathinfo($_SERVER['REQUEST_URI'], PATHINFO_DIRNAME); ?>/admin.php?page=hb-project-general">fyll i basinformation</a>.</strong></p>
		<?php endif; ?>
	
	</div>
	
	<?php

}

function receive_form_posts() {

	// Init site
	if (isset($_POST['hb-init-site'])) {
		global $wpdb;
		
		$blogID = $wpdb->blogid;
		$redirectURL = $_POST['redir-url'];
	
		// Remove all comments
		$sql = "DELETE FROM wp_{$blogID}_commentmeta";
		$result = $wpdb->query($sql);
		$sql = "DELETE FROM wp_{$blogID}_comments";
		$result = $wpdb->query($sql);
		
		// Remove all links
		$sql = "DELETE FROM wp_{$blogID}_links";
		$result = $wpdb->query($sql);
		
		// Remove all posts
		$sql = "DELETE FROM wp_{$blogID}_postmeta";
		$result = $wpdb->query($sql);
		$sql = "DELETE FROM wp_{$blogID}_posts";
		$result = $wpdb->query($sql);
		$sql = "DELETE FROM wp_{$blogID}_term_relationships";
		$result = $wpdb->query($sql);
		$sql = "UPDATE wp_{$blogID}_term_taxonomy
				SET count = 0";
		$result = $wpdb->query($sql);
		
		// Change default category
		$sql = "UPDATE wp_{$blogID}_terms
				SET name = 'Nyheter', slug = 'nyheter'
				WHERE slug = 'okategoriserade'";
		$result = $wpdb->query($sql);
		
		// Change permalink structure
		$sql = "UPDATE wp_{$blogID}_options
				SET option_value = '/%category%/%postname%/'
				WHERE option_name = 'permalink_structure'";
		$result = $wpdb->query($sql);
		
		// Change media sizes
		$sql = "UPDATE wp_{$blogID}_options
				SET option_value = '300'
				WHERE option_name = 'medium_size_w'";
		$result = $wpdb->query($sql);
		$sql = "UPDATE wp_{$blogID}_options
				SET option_value = '500'
				WHERE option_name = 'medium_size_h'";
		$result = $wpdb->query($sql);
		$sql = "UPDATE wp_{$blogID}_options
				SET option_value = '690'
				WHERE option_name = 'large_size_w'";
		$result = $wpdb->query($sql);
		$sql = "UPDATE wp_{$blogID}_options
				SET option_value = '1000'
				WHERE option_name = 'large_size_h'";
		$result = $wpdb->query($sql);
		
		// Update roles
		$sql = "UPDATE wp_{$blogID}_options
				SET option_value = 'a:6:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:62:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:9:\"add_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:34:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:10:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:5:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}s:6:\"broker\";a:2:{s:4:\"name\";s:8:\"Mäklare\";s:12:\"capabilities\";a:9:{s:4:\"read\";b:1;s:16:\"manage_interests\";b:1;s:14:\"edit_apartment\";b:1;s:14:\"read_apartment\";b:1;s:15:\"edit_apartments\";b:1;s:22:\"edit_others_apartments\";b:1;s:23:\"read_private_apartments\";b:1;s:7:\"level_0\";b:1;s:21:\"edit_apartment_status\";b:1;}}}'
				WHERE option_name = 'wp_{$blogID}_user_roles'";
		$result = $wpdb->query($sql);
		
		// Add menus
		$sql = "INSERT INTO `wp_{$blogID}_terms` (`term_id`, `name`, `slug`, `term_group`)
				VALUES
					(3, 'Huvudmeny', 'huvudmeny', 0),
					(4, 'Sidhuvud', 'sidhuvud', 0),
					(5, 'Undersidesmeny', 'undersidesmeny', 0);";
		$result = $wpdb->query($sql);
		$sql = "INSERT INTO `wp_{$blogID}_term_taxonomy` (`term_taxonomy_id`, `term_id`, `taxonomy`, `description`, `parent`, `count`)
				VALUES
					(3, 3, 'nav_menu', '', 0, 6),
					(4, 4, 'nav_menu', '', 0, 4),
					(5, 5, 'nav_menu', '', 0, 2);";
		$result = $wpdb->query($sql);
		$sql = "UPDATE wp_{$blogID}_options
				SET option_value = 'a:2:{i:0;b:0;s:18:\"nav_menu_locations\";a:3:{s:6:\"header\";i:4;s:9:\"main-menu\";i:3;s:7:\"submenu\";i:5;}}'
				WHERE option_name = 'theme_mods_projektsite'";
		$result = $wpdb->query($sql);

		// Add posts and meta
		$sql = "INSERT INTO `wp_{$blogID}_posts` (`ID`, `post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
				VALUES
					(8, 1, '2012-07-03 11:53:51', '2012-07-03 09:53:51', '<h1>Lägenheterna</h1>\r\nHitta en lägenhet och prisklass som passar dig. I Ankarparken finns allt från mysiga ettor – till rymliga fyror. Välj storlek och planlösning. Ser något intressant ut, klicka på den för mer information!\r\n\r\n<em>* I månadsavgiften ingår fastighetsskötsel, ränta, vatten, värme och sophämtning. Månadsavgifterna är preliminära, smärre förändringar kan ske. Avgift för hushållsel, telefoni och bredband tillkommer. Lägenheterna har individuell mätning av varmvatten.</em>', 'Lägenheterna', '', 'publish', 'open', 'closed', '', 'lagenheter', '', '', '2012-07-03 12:08:46', '2012-07-03 10:08:46', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=8', 2, 'page', '', 0),
					(3, 1, '2012-07-03 11:44:32', '0000-00-00 00:00:00', '', 'Automatiskt utkast', '', 'auto-draft', 'open', 'open', '', '', '', '', '2012-07-03 11:44:32', '0000-00-00 00:00:00', '', 0, 'http://www.hokerumbygg.se/testsite/?p=3', 0, 'post', '', 0),
					(9, 1, '2012-07-03 11:53:31', '2012-07-03 09:53:31', '', 'Lägenheterna', '', 'inherit', 'open', 'open', '', '8-revision', '', '', '2012-07-03 11:53:31', '2012-07-03 09:53:31', '', 8, 'http://www.hokerumbygg.se/testsite/nyheter/8-revision/', 0, 'revision', '', 0),
					(10, 1, '2012-07-03 11:54:01', '2012-07-03 09:54:01', '', 'Parter', '', 'publish', 'open', 'open', '', 'parter', '', '', '2012-07-03 11:54:01', '2012-07-03 09:54:01', '', 14, 'http://www.hokerumbygg.se/testsite/?page_id=10', 1, 'page', '', 0),
					(11, 1, '2012-07-03 11:53:58', '2012-07-03 09:53:58', '', 'Parter', '', 'inherit', 'open', 'open', '', '10-revision', '', '', '2012-07-03 11:53:58', '2012-07-03 09:53:58', '', 10, 'http://www.hokerumbygg.se/testsite/nyheter/10-revision/', 0, 'revision', '', 0),
					(12, 1, '2012-07-03 11:54:20', '2012-07-03 09:54:20', '<h1>Bildgalleri</h1>\r\nDuis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis.\r\n\r\nUt wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.', 'Bildgalleri', '', 'publish', 'open', 'closed', '', 'bildgalleri', '', '', '2012-07-03 12:10:59', '2012-07-03 10:10:59', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=12', 4, 'page', '', 0),
					(13, 1, '2012-07-03 11:54:17', '2012-07-03 09:54:17', '', 'Bildgalleri', '', 'inherit', 'open', 'open', '', '12-revision', '', '', '2012-07-03 11:54:17', '2012-07-03 09:54:17', '', 12, 'http://www.hokerumbygg.se/testsite/nyheter/12-revision/', 0, 'revision', '', 0),
					(14, 1, '2012-07-03 11:55:14', '2012-07-03 09:55:14', '<h1>Leva och bo</h1>\r\nDuis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis.\r\n\r\nUt wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.', 'Om projektet', '', 'publish', 'open', 'open', '', 'om-projektet', '', '', '2012-07-03 11:55:14', '2012-07-03 09:55:14', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=14', 3, 'page', '', 0),
					(16, 1, '2012-07-03 11:54:20', '2012-07-03 09:54:20', '', 'Bildgalleri', '', 'inherit', 'open', 'open', '', '12-revision-2', '', '', '2012-07-03 11:54:20', '2012-07-03 09:54:20', '', 12, 'http://www.hokerumbygg.se/testsite/nyheter/12-revision-2/', 0, 'revision', '', 0),
					(19, 1, '2012-07-03 11:55:53', '2012-07-03 09:55:53', '<h1>Att köpa bostadsrätt</h1>\r\nBostadsrätt - en stor och viktig affär. Men den ska även vara kul och kännas bra i magen. Just därför tycker vi det är viktigt att känna till i vilka steg saker och ting sker. Här har vi samlat de viktigaste punkterna så att du vet vad som gäller.\r\n<h2>Vad är en bostadsrätt?</h2>\r\nEn bostadsrätt är rätten att nyttja en bostad i obegränsad tid genom andel och medlemskap i en bostadsrättsförening som äger fastigheten. En bostadsrätt är oftast en lägenhet men kan även vara en villa eller radhus.\r\n<h2>1. Intresseanmälan</h2>\r\nInför och under ett projekt håller vi informationsmöten. Känns projektet intressant lämnar du en intresseanmälan.\r\n<h2>2. Säljstart</h2>\r\nDen mäklare som håller i försäljningen av projektet har mer information om hur vi går till väga med just det projektet du är intresserad av säljs. Det kan skilja något mellan olika projekt beroende på var i processen vi befinner oss när försäljningen börjar.\r\n<h2>3. Förhandsavtal</h2>\r\nOm den ekonomiska planen inte är fastställd när du bestämmer dig för en lägenhet, tecknar vi ett förhandsavtal. Du betalar ett förskott på 25 000 kronor. Avtalet är bindande för båda parter under vissa förutsättningar. Skulle förutsättningarna ändras har du i vissa fall rätt att säga upp avtalet och få tillbaka förskottet inklusive en bestämd ränta. Detta regleras i avtalet mellan parterna. När byggnationen påbörjas betalas en handpenning som normalt sett är 10 % av insatsen. Från den summan dras de 25 000 kronor som redan har betalats in.\r\n<h2>4. Inredningsval</h2>\r\nEn stor fördel med att köpa en bostadsrätt redan i byggskedet av huset är att du kan vara med och bestämma hur din lägenhet ska inredas. Trots att det är god kvalité och bra grundstandard i våra bostadsrättsprojekt är det alltid roligt att få vara med och välja.\r\nDen som köper en bostadsrätt av oss får alltid en inredningsvalskatalog att bläddra i. Där beskrivs grundstandarden i lägenheterna, såsom vilka vitvaror som ingår, vad som är standard när det gäller golv, väggar och kulörer. Men kanske är det så att du alltid drömt om mörka trägolv i vardagsrummet och spegeldörrar på skjutdörrsgarderoberna i sovrummet? Hos oss har du stora möjligheter att göra personliga val i din lägenhet.\r\nNär du köper en bostadsrätt av Hökerum Bygg bjuds du in till ett möte med någon av våra inredningsansvariga, Calle och Anki. De hjälper dig att reda ut vad som är möjligt att göra och vad som är bra att tänka på. Med utgångspunkt från inredningsvalskatalogen gör du dina beställningar. Både tillval och de val som inte kostar något extra fastställs på mötet.\r\nVi har visningslokaler i Ulricehamn, Sollentuna och Malmö. Bor du någorlunda nära är du välkommen dit för att göra dina val. Där finns materialprover på det mesta. Det gör att besluten blir lättare att ta. Bor du långt i från någon av dessa orter kommer Calle eller Anki till orten där huset ska byggas för att hjälpa till med valen. Dina inredningsval görs ungefär samtidigt som det är dags att uppföra stommen till huset, i bland tidigare. Vårt mål är att du ska känna dig trygg med dina val och att lägenheten ska bli precis så bra som du har tänkt dig.\r\nI de fall köpet sker under senare delen av byggnationen kan inredningsvalsmöjligheterna vara begränsade.\r\n<h2>5. Byggarbetsplatsbesök</h2>\r\nSe din bostad växa fram! Under byggtiden ordnas normalt sett tre besök på byggarbetsplatsen för dig som köpare. Av säkerhetsskäl har vi inte möjlighet att ta emot spontana besök på byggarbetsplatsen. Men du är naturligtvis alltid välkommen att ta kontakt med respektive säljansvarig om du har frågor eller önskemål.\r\n<h2>6. Besiktning</h2>\r\nI god tid före inflyttning blir du inbjuden att delta vid en besiktning av din bostad. Då kontrolleras att lägenheten är fri från fel och brister. Besiktningen sker tillsammans med representanter från Hökerum Bygg samt en opartisk besiktningsman. De eventuella fel och brister som konstateras åtgärdas före inflyttning.\r\n<h2>7. Upplåtelseavtal</h2>\r\nI samband med inflyttning ersätts förhandsavtalet med ett upplåtelseavtal. När detta görs finns en ekonomisk plan som grund för avtalet, vilket garanterar köparen att insatsen inte förändras samt att lägenheten utformas på angivet sätt.\r\n<h2>8. Inflyttning</h2>\r\nDagen D! Inför inflyttningen kontaktar vi dig för att planera flytten. Målet är alltid att inte mer än en lägenhet per våningsplan ska ha inflyttning samma dag. Detta för att undvika allt för mycket trängsel i trapphuset. Under denna dag bokas också en träff in med en inflyttningsvärd från Hökerum Bygg. Inflyttningsvärden visar er runt i huset och visar på vissa tekniska lösningar i lägenheten.\r\nEfter uppvisat kvitto på betald slutlikvid får du nycklarna till bostaden. Du bör nu ha ordnat med hemförsäkring för den nya bostaden.\r\nI bostaden finns en lägenhetspärm där du bland annat hittar skötselinstruktioner för utrustning. På inflyttningsdagen avläses elmätare och ibland även mätare för värme och vatten. Nu är det bara att flytta in och börja bo. Hem ljuva hem!\r\n<h2>9. Överlämnande av bostadsrättsförening</h2>\r\nEtt par månader efter inflyttning hålls en föreningsstämma. Detta mötes största uppgift är att utse en valberedning. Efter ytterligare 6-8 veckor hålls en ny stämma då den nya styrelsen för föreningen utses. Den som är intresserad av styrelsearbete bör därför påtala det för de personer som sitter i valberedningen.\r\n<h2>10. Garantibesiktning</h2>\r\nUnder garantitiden, som är på fem år, sker en så kallad garantibesiktning av byggnationen. Här tas alla saker upp som skett med din bostad under garantitiden. När besiktningsmannen godkänt garantibesiktningen, det vill säga när alla fel och brister är åtgärdade enligt besiktningsprotokollet, övertar bostadsrättsföreningen i stort sett ansvaret för fastigheten och du för lägenheten.\r\n<h2>11. Ansvarstid (år 6-10)</h2>\r\nUnder ansvarstiden ansvarar Hökerum Bygg för dolda fel som orsakats genom vårdslöshet under byggnationen. Det gäller således inte fel som beror på slitage eller misskötsel. Vårdslöshet i byggande brukar uttryckas som att utförandet avviker från vad som anses vara fackmässigt utförande.', 'Bostadsrättsskolan', '', 'publish', 'open', 'open', '', 'bostadsrattsskolan', '', '', '2012-07-03 12:11:22', '2012-07-03 10:11:22', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=19', 6, 'page', '', 0),
					(20, 1, '2012-07-03 11:55:45', '2012-07-03 09:55:45', '', 'Automatiskt utkast', '', 'inherit', 'open', 'open', '', '19-revision', '', '', '2012-07-03 11:55:45', '2012-07-03 09:55:45', '', 19, 'http://www.hokerumbygg.se/testsite/nyheter/19-revision/', 0, 'revision', '', 0),
					(21, 1, '2012-07-03 11:53:51', '2012-07-03 09:53:51', '', 'Lägenheterna', '', 'inherit', 'open', 'open', '', '8-revision-2', '', '', '2012-07-03 11:53:51', '2012-07-03 09:53:51', '', 8, 'http://www.hokerumbygg.se/testsite/nyheter/8-revision-2/', 0, 'revision', '', 0),
					(22, 1, '2012-07-03 11:56:28', '2012-07-03 09:56:28', '<h1>Några vanliga frågor!</h1>\r\n<strong>När vi har sålt tidigare bostadsrättsprojekt i Göteborg, Borås, Ulricehamn, Kinna med flera platser har några frågor varit återkommande. Har ni andra frågor än dessa är ni självklart välkomna med dem till mäklarna på xxx eller till oss på Hökerum Bygg direkt.</strong>\r\n<h2>När bestämmer Hökerum Bygg om huset ska byggas?</h2>\r\nNär vi känner att intresset är tillräckligt stort och tillräckligt många lägenheter är sålda. Skulle för få lägenheter säljas och byggnationen inte blir av betalas inbetalda insatser och förskott tillbaka till dem som köpt en lägenhet. De som köper en lägenhet i Brf xxx kommer att få löpande information om projektet.\r\n<h2>Vad händer om någon lägenhet i föreningen förblir osåld?</h2>\r\nHökerum Bygg kommer då att köpa denna/dessa lägenheter av föreningen och äga dem tills vidare. Företaget har då möjlighet att hyra ut lägenheten/lägenheterna under en period.\r\n<h2>Vad händer om den som har köpt en lägenhet avlider innan tillträdet?</h2>\r\nLägenheten ägs då av dödsboet. De har rätt att sälja om lägenheten. Den nya köparen måste sedan godkännas av bostadsrättsföreningens styrelse.\r\n<h2>Om jag inte väljer att glasa in min altan innan jag köper bostadsrätten, kan jag göra det senare?</h2>\r\nJa, om styrelsen medger det. Föreningen kan genom styrelsen ha synpunkter på vilken typ av inglasning som ska gälla.\r\n<h2>Kan jag flytta väggar och göra om i min lägenhet?</h2>\r\nMycket går att ordna i samband med att inredningsvalen görs. Oftast är sovrumsväggar möjliga att flytta eller ta bort. Det finns ett stort antal andra förändringar som är möjliga. Vi har en prissatt katalog där det finns stora möjligheter att välja exempelvis kakel, klinker, innerdörrar, andra köksmaskiner än de som är standard etc. Det är dock inte möjligt att göra förändringar som har med vatten, avlopp och ventilation att göra. Dessa ledningar går genom schakt som löper genom hela huset. Mer exakt vad som är möjligt att göra i varje lägenhet kan diskuteras med inredningsansvarig från Hökerum Bygg.\r\n<h2>Vad kostar det att flytta en vägg?</h2>\r\nDetta beror på omfattningen av arbetet. Normalt brukar kostnaden hamna på runt 5 000 kronor inklusive flytt av el, omritningar av lägenheten m.m. Ett exakt pris ges i samband med mötet med en inredningsansvarig på Hökerum Bygg.\r\n<h2>Föreningens ekonomi</h2>\r\nSom grund till de förhandsavtal som tecknas med föreningen ligger en kostnadskalkyl som granskas av två oberoende intygsgivare innan den registreras hos Bolagsverket. Kostnadskalkylen ligger också till grund för den ekonomiska planen. Mindre justeringar av förutsättningarna kan göras från kostnadskalkylen till att den ekonomiska planen skrivs. När den ekonomiska planen är granskad och godkänd skrivs upplåtelseavtal.\r\n<h2>Månadsavgiften</h2>\r\nMånadsavgiften baseras på rimliga antaganden om vilka kostnader bostadsrättsföreningen kommer att ha. Det vill säga kostnader för ränta, amorteringar, försäkringar, värme, sopor, fastighetsskötsel m.m. Denna kostnad kan förändras om exempelvis räntan skulle stiga. Föreningen kan också hålla nere kostnaden genom att exempelvis sköta vissa arbetsuppgifter själva och hålla nere elförbrukningen. Det är i samband med den ekonomiska planen som månadsavgiften fastställs.\r\n<h2>Hur fungerar inflyttningen?</h2>\r\nInflyttningen sker under ca. två veckor. Målet är alltid att inte mer än en lägenhet per våningsplan ska ha inflyttning samma dag. Detta för att undvika allt för mycket trängsel i trapphuset. Under denna dag bokas också en träff in med en inflyttningsvärd från Hökerum Bygg. Inflyttningsvärden visar er runt i huset och visar på vissa tekniska lösningar i lägenheten.\r\n<h2>När betalas första avgiften och insatsen?</h2>\r\nBåde insatsen, eventuella tillval och den första månadsavgiften betalas i samband med tillträdet. Ungefär en månad innan tillträdet kommer fakturorna ut. Observera att insatsen och månadsavgiften betalas direkt till föreningen. Hökerum Bygg fakturerar eventuella tillval.\r\n<h2>Hur väljs styrelsen till föreningen?</h2>\r\nEtt par månader efter inflyttning hålls en föreningsstämma. Detta mötes största uppgift är att utse en valberedning. Efter ytterliggare 6-8 veckor hålls en ny stämma då den nya styrelsen för föreningen utses. Den som är intresserad av styrelsearbete bör därför påtala det för de personer som sitter i valberedningen.', 'Vanliga frågor och svar', '', 'publish', 'open', 'open', '', 'vanliga-fragor-och-svar', '', '', '2012-07-03 12:09:56', '2012-07-03 10:09:56', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=22', 7, 'page', '', 0),
					(23, 1, '2012-07-03 11:56:26', '2012-07-03 09:56:26', '', 'Vanliga frågor och svar', '', 'inherit', 'open', 'open', '', '22-revision', '', '', '2012-07-03 11:56:26', '2012-07-03 09:56:26', '', 22, 'http://www.hokerumbygg.se/testsite/nyheter/22-revision/', 0, 'revision', '', 0),
					(24, 1, '2012-07-03 11:56:51', '2012-07-03 09:56:51', '<h1>Intresseanmälan</h1>\r\nLåter det intressant? Fyll i dina uppgifter så kontaktar vi dig!', 'Intresseanmälan', '', 'publish', 'open', 'open', '', 'intresseanmalan', '', '', '2012-07-03 12:09:38', '2012-07-03 10:09:38', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=24', 8, 'page', '', 0),
					(25, 1, '2012-07-03 11:56:43', '2012-07-03 09:56:43', '', 'Intresseanmälan', '', 'inherit', 'open', 'open', '', '24-revision', '', '', '2012-07-03 11:56:43', '2012-07-03 09:56:43', '', 24, 'http://www.hokerumbygg.se/testsite/nyheter/24-revision/', 0, 'revision', '', 0),
					(26, 1, '2012-07-03 11:57:20', '2012-07-03 09:57:20', '<h1>Dokument</h1>\r\nUt wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.\r\n\r\nDuis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis.', 'Dokument', '', 'publish', 'open', 'open', '', 'dokument', '', '', '2012-07-03 12:11:39', '2012-07-03 10:11:39', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=26', 10, 'page', '', 0),
					(27, 1, '2012-07-03 11:57:14', '2012-07-03 09:57:14', '', 'Dokument', '', 'inherit', 'open', 'open', '', '26-revision', '', '', '2012-07-03 11:57:14', '2012-07-03 09:57:14', '', 26, 'http://www.hokerumbygg.se/testsite/nyheter/26-revision/', 0, 'revision', '', 0),
					(28, 1, '2012-07-03 11:57:30', '2012-07-03 09:57:30', '<h1>Kontakt</h1>\r\nUt wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis dolore te feugait nulla facilisi.\r\n\r\nDuis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum dolore eu feugiat nulla facilisis.', 'Kontakt', '', 'publish', 'open', 'open', '', 'kontakt', '', '', '2012-07-03 12:11:48', '2012-07-03 10:11:48', '', 0, 'http://www.hokerumbygg.se/testsite/?page_id=28', 11, 'page', '', 0),
					(29, 1, '2012-07-03 11:57:25', '2012-07-03 09:57:25', '', 'Automatiskt utkast', '', 'inherit', 'open', 'open', '', '28-revision', '', '', '2012-07-03 11:57:25', '2012-07-03 09:57:25', '', 28, 'http://www.hokerumbygg.se/testsite/nyheter/28-revision/', 0, 'revision', '', 0),
					(31, 1, '2012-07-03 11:58:19', '2012-07-03 09:58:19', ' ', '', '', 'publish', 'open', 'closed', '', '31', '', '', '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 0, 'http://www.hokerumbygg.se/testsite/?p=31', 2, 'nav_menu_item', '', 0),
					(32, 1, '2012-07-03 11:58:19', '2012-07-03 09:58:19', ' ', '', '', 'publish', 'open', 'closed', '', '32', '', '', '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 0, 'http://www.hokerumbygg.se/testsite/?p=32', 1, 'nav_menu_item', '', 0),
					(33, 1, '2012-07-03 11:58:19', '2012-07-03 09:58:19', ' ', '', '', 'publish', 'open', 'closed', '', '33', '', '', '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 0, 'http://www.hokerumbygg.se/testsite/?p=33', 3, 'nav_menu_item', '', 0),
					(36, 1, '2012-07-03 11:59:09', '2012-07-03 09:59:09', '', 'Hem', '', 'publish', 'open', 'open', '', 'hem', '', '', '2012-07-03 11:59:09', '2012-07-03 09:59:09', '', 0, 'http://www.hokerumbygg.se/testsite/?p=36', 1, 'nav_menu_item', '', 0),
					(37, 1, '2012-07-03 11:59:09', '2012-07-03 09:59:09', ' ', '', '', 'publish', 'open', 'open', '', '37', '', '', '2012-07-03 11:59:09', '2012-07-03 09:59:09', '', 0, 'http://www.hokerumbygg.se/testsite/?p=37', 3, 'nav_menu_item', '', 0),
					(38, 1, '2012-07-03 11:59:09', '2012-07-03 09:59:09', ' ', '', '', 'publish', 'open', 'open', '', '38', '', '', '2012-07-03 11:59:09', '2012-07-03 09:59:09', '', 0, 'http://www.hokerumbygg.se/testsite/?p=38', 4, 'nav_menu_item', '', 0),
					(39, 1, '2012-07-03 11:59:09', '2012-07-03 09:59:09', '', 'Hökerum Bygg', '', 'publish', 'open', 'open', '', 'hokerum-bygg', '', '', '2012-07-03 11:59:09', '2012-07-03 09:59:09', '', 0, 'http://www.hokerumbygg.se/testsite/?p=39', 2, 'nav_menu_item', '', 0),
					(40, 1, '2012-07-03 11:59:39', '2012-07-03 09:59:39', ' ', '', '', 'publish', 'open', 'closed', '', '40', '', '', '2016-08-29 16:36:25', '2016-08-29 14:36:25', '', 0, 'http://www.hokerumbygg.se/testsite/?p=40', 2, 'nav_menu_item', '', 0);";
		$result = $wpdb->query($sql);
		$sql = "INSERT INTO `wp_{$blogID}_posts` (`ID`, `post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
				VALUES
					(42, 1, '2012-07-03 11:56:05', '2012-07-03 09:56:05', '', 'Lägenheterna', '', 'inherit', 'open', 'open', '', '8-revision-3', '', '', '2012-07-03 11:56:05', '2012-07-03 09:56:05', '', 8, 'http://www.hokerumbygg.se/testsite/nyheter/8-revision-3/', 0, 'revision', '', 0),
					(43, 1, '2012-07-03 11:56:51', '2012-07-03 09:56:51', '', 'Intresseanmälan', '', 'inherit', 'open', 'open', '', '24-revision-2', '', '', '2012-07-03 11:56:51', '2012-07-03 09:56:51', '', 24, 'http://www.hokerumbygg.se/testsite/nyheter/24-revision-2/', 0, 'revision', '', 0),
					(44, 1, '2012-07-03 11:56:28', '2012-07-03 09:56:28', '', 'Vanliga frågor och svar', '', 'inherit', 'open', 'open', '', '22-revision-2', '', '', '2012-07-03 11:56:28', '2012-07-03 09:56:28', '', 22, 'http://www.hokerumbygg.se/testsite/nyheter/22-revision-2/', 0, 'revision', '', 0),
					(46, 1, '2012-07-03 11:55:21', '2012-07-03 09:55:21', '', 'Bildgalleri', '', 'inherit', 'open', 'open', '', '12-revision-3', '', '', '2012-07-03 11:55:21', '2012-07-03 09:55:21', '', 12, 'http://www.hokerumbygg.se/testsite/nyheter/12-revision-3/', 0, 'revision', '', 0),
					(48, 1, '2012-07-03 11:55:53', '2012-07-03 09:55:53', '', 'Bostadsrättsskolan', '', 'inherit', 'open', 'open', '', '19-revision-2', '', '', '2012-07-03 11:55:53', '2012-07-03 09:55:53', '', 19, 'http://www.hokerumbygg.se/testsite/nyheter/19-revision-2/', 0, 'revision', '', 0),
					(49, 1, '2012-07-03 11:57:20', '2012-07-03 09:57:20', '', 'Dokument', '', 'inherit', 'open', 'open', '', '26-revision-2', '', '', '2012-07-03 11:57:20', '2012-07-03 09:57:20', '', 26, 'http://www.hokerumbygg.se/testsite/nyheter/26-revision-2/', 0, 'revision', '', 0),
					(50, 1, '2012-07-03 11:57:30', '2012-07-03 09:57:30', '', 'Kontakt', '', 'inherit', 'open', 'open', '', '28-revision-2', '', '', '2012-07-03 11:57:30', '2012-07-03 09:57:30', '', 28, 'http://www.hokerumbygg.se/testsite/nyheter/28-revision-2/', 0, 'revision', '', 0),
					(55, 1, '2016-08-24 10:31:21', '2016-08-24 08:31:21', ' ', '', '', 'publish', 'closed', 'closed', '', '55', '', '', '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 0, 'http://www.hokerumbygg.se/testsite/?p=55', 5, 'nav_menu_item', '', 0),
					(56, 1, '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 'Ladda ner', '', 'publish', 'closed', 'closed', '', 'ladda-ner', '', '', '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 0, 'http://www.hokerumbygg.se/testsite/?p=56', 4, 'nav_menu_item', '', 0),
					(57, 1, '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 'Hökerum Bygg', '', 'publish', 'closed', 'closed', '', 'hokerum-bygg-2', '', '', '2016-08-24 10:31:21', '2016-08-24 08:31:21', '', 0, 'http://www.hokerumbygg.se/testsite/?p=57', 6, 'nav_menu_item', '', 0),
					(58, 1, '2016-08-29 16:36:25', '2016-08-29 14:36:25', ' ', '', '', 'publish', 'closed', 'closed', '', '58', '', '', '2016-08-29 16:36:25', '2016-08-29 14:36:25', '', 0, 'http://www.hokerumbygg.se/testsite/?p=58', 3, 'nav_menu_item', '', 0);";
		$result = $wpdb->query($sql);
		$sql = "INSERT INTO `wp_{$blogID}_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`)
				VALUES
					(7, 6, '_edit_last', '1'),
					(8, 6, '_edit_lock', '1341310136:1'),
					(9, 6, '_wp_page_template', 'default'),
					(10, 8, '_edit_last', '1'),
					(11, 8, '_edit_lock', '1341310030:1'),
					(12, 10, '_edit_last', '1'),
					(13, 10, '_edit_lock', '1341309129:1'),
					(14, 12, '_edit_last', '1'),
					(15, 12, '_edit_lock', '1341310146:1'),
					(16, 14, '_edit_last', '1'),
					(17, 14, '_edit_lock', '1341309201:1'),
					(18, 12, '_wp_page_template', 'default'),
					(19, 17, '_edit_last', '1'),
					(20, 17, '_edit_lock', '1341310155:1'),
					(21, 19, '_edit_last', '1'),
					(22, 19, '_edit_lock', '1341310174:1'),
					(23, 8, '_wp_page_template', 'default'),
					(24, 22, '_edit_last', '1'),
					(25, 22, '_edit_lock', '1341310123:1'),
					(26, 24, '_edit_last', '1'),
					(27, 24, '_edit_lock', '1341310076:1'),
					(28, 26, '_edit_last', '1'),
					(29, 26, '_edit_lock', '1341310187:1'),
					(30, 28, '_edit_last', '1'),
					(31, 28, '_edit_lock', '1341310195:1');";
		$result = $wpdb->query($sql);
		$sql = "INSERT INTO `wp_{$blogID}_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`)
				VALUES
					(41, 31, '_menu_item_type', 'post_type'),
					(42, 31, '_menu_item_menu_item_parent', '0'),
					(43, 31, '_menu_item_object_id', '8'),
					(44, 31, '_menu_item_object', 'page'),
					(45, 31, '_menu_item_target', ''),
					(46, 31, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(47, 31, '_menu_item_xfn', ''),
					(48, 31, '_menu_item_url', ''),
					(50, 32, '_menu_item_type', 'post_type'),
					(51, 32, '_menu_item_menu_item_parent', '0'),
					(52, 32, '_menu_item_object_id', '14'),
					(53, 32, '_menu_item_object', 'page'),
					(54, 32, '_menu_item_target', ''),
					(55, 32, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(56, 32, '_menu_item_xfn', ''),
					(57, 32, '_menu_item_url', ''),
					(59, 33, '_menu_item_type', 'post_type'),
					(60, 33, '_menu_item_menu_item_parent', '0'),
					(61, 33, '_menu_item_object_id', '12'),
					(62, 33, '_menu_item_object', 'page'),
					(63, 33, '_menu_item_target', ''),
					(64, 33, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(65, 33, '_menu_item_xfn', ''),
					(66, 33, '_menu_item_url', ''),
					(86, 36, '_menu_item_type', 'custom'),
					(87, 36, '_menu_item_menu_item_parent', '0'),
					(88, 36, '_menu_item_object_id', '36'),
					(89, 36, '_menu_item_object', 'custom'),
					(90, 36, '_menu_item_target', ''),
					(91, 36, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(92, 36, '_menu_item_xfn', ''),
					(93, 36, '_menu_item_url', 'http://www.hokerumbygg.se/testsite/'),
					(95, 37, '_menu_item_type', 'post_type'),
					(96, 37, '_menu_item_menu_item_parent', '0'),
					(97, 37, '_menu_item_object_id', '24'),
					(98, 37, '_menu_item_object', 'page'),
					(99, 37, '_menu_item_target', ''),
					(100, 37, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(101, 37, '_menu_item_xfn', ''),
					(102, 37, '_menu_item_url', ''),
					(104, 38, '_menu_item_type', 'post_type'),
					(105, 38, '_menu_item_menu_item_parent', '0'),
					(106, 38, '_menu_item_object_id', '28'),
					(107, 38, '_menu_item_object', 'page'),
					(108, 38, '_menu_item_target', ''),
					(109, 38, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(110, 38, '_menu_item_xfn', ''),
					(111, 38, '_menu_item_url', ''),
					(113, 39, '_menu_item_type', 'custom'),
					(114, 39, '_menu_item_menu_item_parent', '0'),
					(115, 39, '_menu_item_object_id', '39'),
					(116, 39, '_menu_item_object', 'custom'),
					(117, 39, '_menu_item_target', ''),
					(118, 39, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(119, 39, '_menu_item_xfn', ''),
					(120, 39, '_menu_item_url', 'http://www.hokerumbygg.se'),
					(122, 40, '_menu_item_type', 'post_type'),
					(123, 40, '_menu_item_menu_item_parent', '0'),
					(124, 40, '_menu_item_object_id', '22'),
					(125, 40, '_menu_item_object', 'page'),
					(126, 40, '_menu_item_target', ''),
					(127, 40, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(128, 40, '_menu_item_xfn', ''),
					(129, 40, '_menu_item_url', ''),
					(145, 55, '_menu_item_type', 'post_type'),
					(146, 55, '_menu_item_menu_item_parent', '0'),
					(147, 55, '_menu_item_object_id', '24'),
					(148, 55, '_menu_item_object', 'page'),
					(149, 55, '_menu_item_target', ''),
					(150, 55, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(151, 55, '_menu_item_xfn', ''),
					(152, 55, '_menu_item_url', ''),
					(154, 56, '_menu_item_type', 'post_type'),
					(155, 56, '_menu_item_menu_item_parent', '0'),
					(156, 56, '_menu_item_object_id', '26'),
					(157, 56, '_menu_item_object', 'page'),
					(158, 56, '_menu_item_target', ''),
					(159, 56, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(160, 56, '_menu_item_xfn', ''),
					(161, 56, '_menu_item_url', ''),
					(163, 57, '_menu_item_type', 'custom'),
					(164, 57, '_menu_item_menu_item_parent', '0'),
					(165, 57, '_menu_item_object_id', '57'),
					(166, 57, '_menu_item_object', 'custom'),
					(167, 57, '_menu_item_target', ''),
					(168, 57, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(169, 57, '_menu_item_xfn', ''),
					(170, 57, '_menu_item_url', 'http://www.hokerumbygg.se'),
					(171, 58, '_menu_item_type', 'post_type'),
					(172, 58, '_menu_item_menu_item_parent', '0'),
					(173, 58, '_menu_item_object_id', '19'),
					(174, 58, '_menu_item_object', 'page'),
					(175, 58, '_menu_item_target', ''),
					(176, 58, '_menu_item_classes', 'a:1:{i:0;s:0:\"\";}'),
					(177, 58, '_menu_item_xfn', ''),
					(178, 58, '_menu_item_url', '');";
		$result = $wpdb->query($sql);
		
		// Add taxonomy stuff
		$sql = "INSERT INTO `wp_{$blogID}_term_relationships` (`object_id`, `term_taxonomy_id`, `term_order`)
				VALUES
					(31, 3, 0),
					(32, 3, 0),
					(33, 3, 0),
					(36, 4, 0),
					(37, 4, 0),
					(38, 4, 0),
					(39, 4, 0),
					(40, 5, 0),
					(41, 5, 0),
					(55, 3, 0),
					(56, 3, 0),
					(57, 3, 0),
					(58, 5, 0);";
		$result = $wpdb->query($sql);
		
		// Add that installation has been done
		$sql = "INSERT INTO hb_installed (`blog_id`, `created`)
				VALUES ($blogID, NOW())";
		$result = $wpdb->query($sql);
		
		// Redirect to 
		header("Location: {$redirectURL}&success=true");
		exit;
	
	}

	// Logotype upload
	if (isset($_POST['upload-logotype'])) {
	
		global $wpdb;
	
		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['logotype'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');
	
		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}
		
		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}
		
		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'logo.*') as $oldFile) {
			unlink($oldFile);
		}
		
		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'logo.' . $ext);
		
		header("Location: admin.php?page=hb-project-images");
		exit;
	
	}

	// Header upload
	if (isset($_POST['upload-header'])) {
	
		global $wpdb;
	
		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['header'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');
	
		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}
		
		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}
		
		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'header.*') as $oldFile) {
			unlink($oldFile);
		}
		
		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'header.' . $ext);
		
		header("Location: admin.php?page=hb-project-images");
		exit;
	
	}

	// Background image upload
	if (isset($_POST['upload-bgimage'])) {
	
		global $wpdb;
	
		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['bgimage'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');
	
		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}
		
		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}
		
		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'bgimage.*') as $oldFile) {
			unlink($oldFile);
		}
		
		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'bgimage.' . $ext);
		
		header("Location: admin.php?page=hb-project-images");
		exit;
	
	}

	// Info highlight upload
	if (isset($_POST['upload-infopuff'])) {

		global $wpdb;

		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['infopuff'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');

		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'infopuff.*') as $oldFile) {
			unlink($oldFile);
		}

		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'infopuff.' . $ext);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Info highlight mobile upload
	if (isset($_POST['upload-infopuff-mobile'])) {

		global $wpdb;

		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['infopuff-mobile'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');

		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'infopuff-mobile.*') as $oldFile) {
			unlink($oldFile);
		}

		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'infopuff-mobile.' . $ext);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Info highlight upload
	if (isset($_POST['upload-infopuff-2'])) {

		global $wpdb;

		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['infopuff-2'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');

		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'infopuff-2.*') as $oldFile) {
			unlink($oldFile);
		}

		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'infopuff-2.' . $ext);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Info highlight mobile upload
	if (isset($_POST['upload-infopuff-2-mobile'])) {

		global $wpdb;

		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['infopuff-2-mobile'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');

		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-images");
			exit;
		}

		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'infopuff-2-mobile.*') as $oldFile) {
			unlink($oldFile);
		}

		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'infopuff-2-mobile.' . $ext);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Countdown image upload
	if (isset($_POST['upload-countdown'])) {

		global $wpdb;

		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['countdown'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');

		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-countdown");
			exit;
		}

		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-countdown");
			exit;
		}

		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'countdown.*') as $oldFile) {
			unlink($oldFile);
		}

		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'countdown.' . $ext);

		header("Location: admin.php?page=hb-project-countdown");
		exit;

	}

	// Countdown image upload
	if (isset($_POST['upload-countdown-mobile'])) {

		global $wpdb;

		$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
		$file = $_FILES['countdown-mobile'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$allowedTypes = array('jpg', 'jpeg', 'gif', 'png');

		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-countdown");
			exit;
		}

		// If incorrect file extension
		if (!in_array($ext, $allowedTypes)) {
			header("Location: admin.php?page=hb-project-countdown");
			exit;
		}

		// If user folder doesn't exist
		if (!is_dir($path)) {
			mkdir($path, 0777, true);
		}

		// Remove existing image
		foreach (glob($path . 'countdown-mobile.*') as $oldFile) {
			unlink($oldFile);
		}

		// Move file into place
		move_uploaded_file($file['tmp_name'], $path . 'countdown-mobile.' . $ext);

		header("Location: admin.php?page=hb-project-countdown");
		exit;

	}
	
	// Remove logotype
	if (isset($_POST['delete-logotype'])) {
	
		global $wpdb;
		
		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];
		
		unlink($filepath);
		
		header("Location: admin.php?page=hb-project-images");
		exit;
	
	}
	
	// Remove header
	if (isset($_POST['delete-header'])) {
	
		global $wpdb;
		
		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];
		
		unlink($filepath);
		
		header("Location: admin.php?page=hb-project-images");
		exit;
	
	}

	// Remove info highlight
	if (isset($_POST['delete-aptpuff'])) {

		global $wpdb;

		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];

		unlink($filepath);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Remove info highlight
	if (isset($_POST['delete-infopuff'])) {

		global $wpdb;

		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];

		unlink($filepath);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Remove info highlight
	if (isset($_POST['delete-infopuff-2'])) {

		global $wpdb;

		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];

		unlink($filepath);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Remove info highlight mobile
	if (isset($_POST['delete-infopuff-mobile'])) {

		global $wpdb;

		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];

		unlink($filepath);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}

	// Remove info highlight mobile
	if (isset($_POST['delete-infopuff-2-mobile'])) {

		global $wpdb;

		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];

		unlink($filepath);

		header("Location: admin.php?page=hb-project-images");
		exit;

	}
	
	// Remove background image
	if (isset($_POST['delete-bgimage'])) {
	
		global $wpdb;
		
		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];
		
		unlink($filepath);
		
		header("Location: admin.php?page=hb-project-images");
		exit;
	
	}

	// Remove background image
	if (isset($_POST['delete-countdown'])) {

		global $wpdb;

		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];

		unlink($filepath);

		header("Location: admin.php?page=hb-project-countdown");
		exit;

	}

	// Remove background image
	if (isset($_POST['delete-countdown-mobile'])) {

		global $wpdb;

		$filepath = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/' . $_POST['filename'];

		unlink($filepath);

		header("Location: admin.php?page=hb-project-countdown");
		exit;

	}

	// Remove background image
	if (isset($_POST['remove-countdown'])) {

		delete_option( 'countdown-year' );
		delete_option( 'countdown-month' );
		delete_option( 'countdown-day' );
		delete_option( 'countdown-hour' );
		delete_option( 'countdown-minute' );

		header("Location: admin.php?page=hb-project-countdown");
		exit;

	}

	// Import apartments
	if (isset($_POST['import-apartments'])) {
	
		global $wpdb;
	
		$file = $_FILES['csv'];
		$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
		$url = get_bloginfo('wpurl').'/';
	
		// If any errors during upload
		if ($file['error'] != UPLOAD_ERR_OK) {
			header("Location: admin.php?page=hb-project-import");
			exit;
		}
		
		// If incorrect file extension
		if ($ext != 'csv') {
			header("Location: admin.php?page=hb-project-import");
			exit;
		}
		
		// Read file
		$apartments = array();
		$fh = fopen($file['tmp_name'], 'r');
		
		$etapp = $_POST['etapp'];
		
		// Parse each apartment row
		while ($row = fgetcsv($fh)) {
		
			$apt = array();
			
			list($apt['nr'], $apt['vaning']) = explode('/', $row[0]);
			$apt['rok'] = trim($row[1]);
			$apt['yta'] = trim($row[2]);
			$apt['balkong'] = trim($row[3]);
			$apt['insats'] = preg_replace('/[^\d]/', '', trim($row[4]));
			$apt['manadsavgift'] = preg_replace('/[^\d]/', '', trim($row[5]));
			$apt['bokostnad'] = preg_replace('/[^\d]/', '', trim($row[6]));
			
			$apartments[] = $apt;
		
		}
		
		fclose($fh);
		
		// Enter information in database
		foreach ($apartments as $apt) {

			date_default_timezone_set('Europe/Stockholm');
			$creation_date = date('Y-m-d H:i:s');
			
			$sql = "INSERT INTO `wp_{$wpdb->blogid}_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
VALUES
	(1, '{$creation_date}', '{$creation_date}', '', '{$apt['nr']}', '', 'publish', 'closed', 'closed', '', '{$apt['nr']}', '', '', '{$creation_date}', '{$creation_date}', '', 0, 0, 'lagenhet', '', 0)";
			$wpdb->query($sql);
			
			$id = $wpdb->insert_id;
	
			$sql = "UPDATE wp_{$wpdb->blogid}_posts
					SET guid = '{$url}?post_type=lagenhet&p={$id}'
					WHERE ID = {$id}";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-status', 'Ledig')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-floor', '{$apt['vaning']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-rooms', '{$apt['rok']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-size', '{$apt['yta']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-deposit', '{$apt['insats']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-fee', '{$apt['manadsavgift']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-balcony', '{$apt['balkong']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-stage', '{$etapp}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-planning', '')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-other', '')";
			$wpdb->query($sql);
		
		}
		
		header("Location: admin.php?page=hb-project-import&apts=".sizeof($apartments));
		
		exit;
	
	}

}

function hb_generate_aptstatus_excel() {

	require_once 'vendor/autoload.php';

	global $wpdb, $post;

	$blog_id = get_current_blog_id();
	$project_name = get_bloginfo('name');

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
			FROM wp_{$wpdb->blogid}_postmeta
	    	WHERE meta_key = 'apartment-stage'";
		$stages = $wpdb->get_results($sql);

		$stages = sizeof($stages);
	}

	// Create apartment info storage arrays
	for ($i=1; $i<=$stages; $i++)
		$aptInfo[$i] = array();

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

	$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Excel2007');
	$writer->save('php://output');
	exit;

}

function options_page() {

	$title = get_bloginfo('name');

	if (current_user_can('manage_options')) {
		add_menu_page( $title, $title, 'manage_options', 'hb-project-general', 'project_options_general' );
		add_submenu_page( 'hb-project-general', 'Allmänt', 'Allmänt', 'manage_options', 'hb-project-general', 'project_options_general' );
		add_submenu_page( 'hb-project-general', 'Faktarutan', 'Faktarutan', 'manage_options', 'hb-project-factbox', 'project_options_factbox' );
		add_submenu_page( 'hb-project-general', 'Bilder', 'Bilder', 'manage_options', 'hb-project-images', 'project_options_images' );
		add_submenu_page( 'hb-project-general', 'Nedräkning', 'Nedräkning', 'manage_options', 'hb-project-countdown', 'project_options_countdown' );
		add_submenu_page( 'hb-project-general', 'Försäljningslogg', 'Försäljningslogg', 'manage_options', 'hb-project-saleslog', 'project_options_saleslog' );
		add_submenu_page( 'hb-project-general', 'Intresseanmälningar', 'Intresseanmälningar', 'manage_options', 'hb-project-interest', 'project_options_interest' );
		add_submenu_page( 'hb-project-general', 'Importera lägenheter', 'Importera lägenheter', 'manage_options', 'hb-project-import', 'project_options_import' );
		add_submenu_page( 'hb-project-general', 'Initiering', 'Initiering', 'manage_options', 'hb-project-init', 'project_options_init' );

	} else {
		add_menu_page( 'Intresseanmälan', 'Intresseanmälan', 'manage_interests', 'hb-project-interest', 'project_options_interest' );
	}
	
	add_action( 'admin_init', 'register_project_info' );

}

function register_project_info() {

	register_setting( 'project-general', 'general-footer-text' );
	register_setting( 'project-general', 'general-interest-email' );
	register_setting( 'project-general', 'general-google-map' );
	register_setting( 'project-general', 'general-project-status' );
	register_setting( 'project-general', 'general-google-analytics' );
	register_setting( 'project-general', 'general-background-color' );
	register_setting( 'project-general', 'general-apt-show-status' );

	register_setting( 'project-factbox', 'factbox-stages' );
	register_setting( 'project-factbox', 'factbox-city' );
	register_setting( 'project-factbox', 'factbox-address' );
	register_setting( 'project-factbox', 'factbox-houses' );
	register_setting( 'project-factbox', 'factbox-apartments' );
	register_setting( 'project-factbox', 'factbox-sizeapt' );
	register_setting( 'project-factbox', 'factbox-balconies' );
	register_setting( 'project-factbox', 'factbox-status' );
	register_setting( 'project-factbox', 'factbox-show-list' );
	register_setting( 'project-factbox', 'factbox-movein' );
	register_setting( 'project-factbox', 'factbox-deposit' );
	register_setting( 'project-factbox', 'factbox-fee' );
	register_setting( 'project-factbox', 'factbox-roomcount' );

	register_setting( 'project-images', 'images-infopuff-link' );
	register_setting( 'project-images2', 'images-infopuff-2-link' );
	register_setting( 'project-images-mobile', 'images-infopuff-link-mobile' );
	register_setting( 'project-images2-mobile', 'images-infopuff-2-link-mobile' );

	register_setting( 'project-countdown', 'countdown-year' );
	register_setting( 'project-countdown', 'countdown-month' );
	register_setting( 'project-countdown', 'countdown-day' );
	register_setting( 'project-countdown', 'countdown-hour' );
	register_setting( 'project-countdown', 'countdown-minute' );

	register_setting( 'project-countdown-text', 'countdown-description' );

}


function register_my_menus() {
	
	register_nav_menu( 'header', __( 'Sidhuvud' ) );
	register_nav_menu( 'main-menu', __( 'Huvudmeny' ) );
	register_nav_menu( 'submenu', __( 'Undersidesmeny' ) );

}

function getSavedLink($id) {

	$link = get_option($id);
	if ($link > 0) {
		$link = new WP_Query('page_id='.$link);
		$link->the_post();
		$link = get_permalink();
	} else
		return false;

	return $link;

}

function getImageModTime($filename) {

	global $wpdb;

	$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';

	return filemtime($path . $filename);

}

function findUserImages() {

	global $wpdb;
	
	$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
	$existingImages = array();

	if (!is_dir($path))
		return array();

	// Scan contents
	$dir = array_slice(scandir($path), 2);
	foreach ($dir as $file) {
	
		$filename = pathinfo($file, PATHINFO_FILENAME);
		
		$existingImages[$filename] = $file;
	
	}
	
	$existingImages['blogid'] = $wpdb->blogid;
	
	return $existingImages;

}

function build_taxonomies() {

	register_taxonomy( 'planlosning', array('lagenhet'), array( 'hierarchical' => true, 'label' => 'Planlösning', 'query_var' => true, 'rewrite' => array('slug' => 'planlosning') ) );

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

	global $wpdb, $current_blog;

	return '/wp-content/blogs.dir/' . $wpdb->blogid . substr($url, strpos($url, '/files/'));
	
	/*
	$url = str_replace(array(get_bloginfo('wpurl'), 'http://admin.hokerumbygg.se/'.str_replace('/', '', HB_SITEPATH)), '', $url);
	$url = '/wp-content/blogs.dir/'.$wpdb->blogid.$url;

	return $url;
	*/

}

function change_wp_title($title) {

	if (is_singular('lagenhet'))
		return $title . 'Lägenhet | ';
		
	return $title;

}

function change_order_post_types($posttypes) {

	$posttypes = array_merge($posttypes, array('lagenhet', 'frontbild'));

	return $posttypes;

}

function change_order_title() {

	return 'Ordning';

}

function do_stuff() {

	//$role = get_role('broker');

}
						
function replace_mail($matches) {

	return '<span class="decode-email" data-mail="'.base64_encode($matches[1]).'"></span>';
	
};

// Define path constant
$sql = "SELECT path
		FROM wp_blogs
		WHERE blog_id = {$wpdb->blogid}";
define('HB_SITEPATH', $wpdb->get_var($sql));

function front_page() {
	
	if (!is_admin() && strpos($_SERVER['REQUEST_URI'], '/wp-login.php') === false) {
	
		if (get_option('show_on_front') == 'page') {
		
			header("Content-Type:text/html; charset=UTF-8");
			require 'front.php';
			exit;
		
		}
	
	}

}

function getUserImages() {

	global $wpdb;

	// Get image path
	$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
	$existingImages = array();

	// Scan contents
	if (is_dir($path)) {

		$dir = array_slice(scandir($path), 2);
		foreach ($dir as $file) {

			$filename = pathinfo($file, PATHINFO_FILENAME);

			$existingImages[$filename] = $file;

		}

	} else {

		$existingImages = array();

	}

	return $existingImages;

}

function hb_after_countdown() {

	global $wpdb;

	// Get necessary data
	$existingImages = getUserImages();
	$imagePrefix = "/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/" . $wpdb->blogid . "/user/";

	// Ajax response object
	$response = new stdClass();

	if (isset($existingImages['infopuff-2'])) {

		// Desktop data two column layout
		$infopuffLink = get_option('images-infopuff-2-link');
		$response->image = $imagePrefix . $existingImages['infopuff-2'] . '&h=350&w=689&zc=1&v='.getImageModTime($existingImages['infopuff-2']);
		$response->link = get_permalink($infopuffLink);

	} else {

		// Desktop data single column layout
		$infopuffLink = get_option('images-infopuff-link');
		$response->image = $imagePrefix . $existingImages['infopuff'] . '&h=350&w=1382&zc=1&v='.getImageModTime($existingImages['infopuff']);
		$response->link = get_permalink($infopuffLink);

	}

	if (isset($existingImages['infopuff-2-mobile'])) {

		// Mobile data two column layout
		$infopuffLinkMobile = get_option('images-infopuff-2-link-mobile');
		$response->image_mobile = $imagePrefix . $existingImages['infopuff-2-mobile'] . '&w=1080&v='.getImageModTime($existingImages['infopuff-2-mobile']);
		$response->link_mobile = get_permalink($infopuffLinkMobile);

	} else {

		// Mobile data single column layout
		$infopuffLinkMobile = get_option('images-infopuff-link-mobile');
		$response->image_mobile = $imagePrefix . $existingImages['infopuff-mobile'] . '&w=1080&v='.getImageModTime($existingImages['infopuff-mobile']);
		$response->link_mobile = get_permalink($infopuffLinkMobile);

	}

	return base64_encode(json_encode($response));

}

add_action( 'init', 'front_page' );
add_action( 'init', 'build_taxonomies', 0 );
add_action( 'init', 'receive_form_posts' );
add_action( 'init', 'register_my_menus' );
add_action( 'init', 'register_post_types' );
add_action( 'admin_menu', 'options_page' );
add_action( 'save_post', 'save_meta_box' );
add_action( 'admin_post_hb_generate_aptstatus_excel', 'hb_generate_aptstatus_excel' );

add_action( 'admin_init', 'do_stuff' );

add_filter( 'wp_title', 'change_wp_title' );
add_filter( 'cmspo_post_types', 'change_order_post_types' );
add_filter( 'cmspo_page_label', 'change_order_title' );