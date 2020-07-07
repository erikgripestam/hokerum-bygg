<?php
global $wpdb;

function register_post_types() {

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
		'has_archive' => false,
		'exclude_from_search' => true, 
		'hierarchical' => false,
		'register_meta_box_cb' => 'add_apartment_meta_box',
		'menu_position' => 5,
		'supports' => array('title','editor','page-attributes','custom-fields','revisions')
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
	$meta[] = get_post_meta($post->ID, 'apartment-deposit-sale', true);
	
	wp_nonce_field( 'apartment-info', 'apartment_wpnonce', false, true );

	?>
	
	<style type="text/css">
	.form-wrap div.form-field {
		margin-bottom: 0;
		padding: 5px;
	}
	<?php if (!current_user_can('manage_categories')): ?>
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
		
		<?php if (current_user_can('manage_categories')): ?>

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
			<label for="apartment-deposit-sale">Ny insats</label>
			<input type="text" name="apartment-deposit-sale" id="apartment-deposit-sale" value="<?php echo $meta[10]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-fee">Månadsavgift</label>  
		    <input type="text" name="apartment-fee" id="apartment-fee" value="<?php echo $meta[5]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-balcony">Balkong</label>  
		    <input type="text" name="apartment-balcony" id="apartment-balcony" value="<?php echo $meta[6]; ?>" />
		</div>
		
		<div class="form-field">  
		    <label for="apartment-stage">Etapp</label>  
		    <input type="text" name="apartment-stage" id="apartment-stage" value="<?php echo $meta[9]; ?>" />
		</div>

		<!--
		<div class="form-field">  
		    <label for="apartment-other">Övrigt</label>  
		    <textarea name="apartment-other" id="apartment-other" cols="30" rows="10"><?php echo $meta[7]; ?></textarea>
		</div>
		-->
		
		<?php endif; ?>
	
	</div>
	
	<?php

}

function save_meta_box($post_id) {

    global $post, $wpdb;
    
    if (isset($_POST['apartment_wpnonce'])) {
    
    	if ( !wp_verify_nonce( $_POST['apartment_wpnonce'], 'apartment-info' ) )  
 			return $post_id;  
   
    	if ( !current_user_can( 'edit_posts', $post_id ) )
    		return $post_id;

	    if (isset($_POST['apartment-status'])) {

		    $oldValue = get_post_meta($post_id, 'apartment-status', true);
		    $newValue = trim($_POST['apartment-status']);

		    if (!isset($oldValue) || !$oldValue || empty($oldValue))
		    	$oldValue = 'Ledig';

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

	global $wpdb;
	
	$show_discount = get_option('general-show-discount');

	$stages = get_option('general-stages');
	if (!$stages) {
		$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
				FROM wp_{$wpdb->blogid}_postmeta
		    	WHERE meta_key = 'apartment-stage'";
		$stages = $wpdb->get_results($sql);

		$stages = sizeof($stages);
	}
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
				<strong>Projektnummer</strong><br />
				<input type="text" name="general-project-nr" id="general-project-nr" value="<?php echo get_option('general-project-nr'); ?>" />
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
				<strong>Antal etapper: </strong><br />
				<select name="general-stages" id="general-stages">
					<?php for ($i=1; $i<=10; $i++): ?>
						<option value="<?php echo $i; ?>"<?php if ($i == $stages): ?> selected="selected"<?php endif; ?>><?php echo $i; ?> st</option>
					<?php endfor; ?>
				</select>
			</p>

			<p>
				<strong>Visa rabattbesparing: </strong><br />
				<select name="general-show-discount" id="general-show-discount">
					<option value="0"<?php if (!$show_discount): ?> selected<?php endif; ?>>Nej</option>
					<option value="1"<?php if ($show_discount): ?> selected<?php endif; ?>>Ja</option>
				</select>
			</p>
			
			<p>
				<input type="submit" value="Spara" class="button-primary" />
			</p>
		
		</form>

		<br>

		<h2>Bilder</h2>

		<form action="admin-ajax.php" method="post">
			<input type="submit" class="button-secondary" value="Ladda hem lägenhetsbilder" >
			<input type="hidden" name="action" value="hb_download_apt_images">
		</form>
		
	</div>
	<?php

}


function download_apt_images() {

	$args = [
		'post_type' => 'lagenhet',
		'posts_per_page' => -1
	];
	$query = new WP_Query($args);

	$images = [];
	while ($query->have_posts()) {

		$query->the_post();

		$meta_images = get_field('images');

		if (sizeof($meta_images) > 0) {

			foreach ($meta_images as $image) {

				$images[] = get_attached_file($image['image']['id']);

			}

		}


	}

	$images = array_unique($images);

	$zip = new ZipArchive();

	$filename = '/tmp/apt_images_' . uniqid() . '.zip';
	$zip->open($filename, ZipArchive::CREATE);

	foreach ($images as $image)
		$zip->addFile($image, basename($image));

	$zip->close();

	header("Content-Type: application/zip");
	header("Content-Disposition: attachment; filename=bilder.zip");
	header("Content-Length: " . filesize($filename));

	readfile($filename);

	exit;

}
add_action( 'wp_ajax_hb_download_apt_images', 'download_apt_images' );

function project_options_interest_calculator() {

	$interest_rate_qty = get_option('interest-rate-qty');
	$interest_rate_values = get_option('interest-rate-values');
	$interest_rate_desc = get_option('interest-rate-desc');

	?>
	<script>
		(function($) {

			$(function() {

				$('.wrap').on('blur', 'input.percentage', correctDecimals);

				function correctDecimals() {

					var input = $(this);
					var val = input.val();

					if (!val.length)
						val = '0';

					val = parseFloat(val.replace(',', '.'));

					if (isNaN(val))
						val = '';

					input.val(val);

				}

			});

		})(jQuery);
	</script>
	<div class="wrap">

		<div id="icon-options-general" class="icon32"></div>

		<h2>Räntekalkylator</h2>

		<?php if (isset($_GET['settings-updated'])): ?>
			<div id="message" class="updated"><p><strong>Uppgifterna sparades!</strong></p></div>
		<?php endif; ?>

		<form method="post" action="options.php">

			<?php settings_fields( 'project-interest-calculator' ); ?>

			<p>
				<strong>Antal</strong><br>
				<select name="interest-rate-qty">
					<option value="0">- Välj antal -</option>
					<?php for ($i=1; $i<=10; $i++): ?>
						<option<?php if ($interest_rate_qty == $i): ?> selected<?php endif; ?>><?php echo $i; ?></option>
					<?php endfor; ?>
				</select>
			</p>

			<?php if ($interest_rate_qty): ?>
				<p>
					<strong>Satser</strong><br>

					<?php for ($i=0; $i<$interest_rate_qty; $i++): ?>
						<input class="percentage" type="text" name="interest-rate-values[]" placeholder="0" size="3" style="text-align:right;"<?php if (is_array($interest_rate_values) && !empty($interest_rate_values[$i])): ?> value="<?php echo $interest_rate_values[$i]; ?>"<?php endif; ?>> %<br>
					<?php endfor; ?>
				</p>
			<?php endif; ?>

			<p>
				<strong>Beskrivande text</strong><br>
				<textarea name="interest-rate-desc" cols="100" rows="15"><?php echo $interest_rate_desc; ?></textarea>
			</p>

			<p>
				<input type="submit" value="Spara" class="button-primary" />
			</p>

		</form>

	</div>
	<?php

}

function project_options_aptlist() {

	global $wpdb, $post;

	$stages = get_option('general-stages');
	if (!$stages) {
		$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
				FROM wp_{$wpdb->blogid}_postmeta
		    	WHERE meta_key = 'apartment-stage'";
		$stages = $wpdb->get_results($sql);

		$stages = sizeof($stages);
	}

	// Get data
	$fact_show_list = get_option('general-apt-show-list');
	$meta_list_view = get_option('apt-list-view');
	$meta_list_status = get_option('apt-list-status');
	$meta_list_rooms = get_option('apt-list-rooms');
	$meta_list_deposit_min = get_option('apt-list-deposit-min');
	$meta_list_deposit_max = get_option('apt-list-deposit-max');
	$meta_list_size_min = get_option('apt-list-size-min');
	$meta_list_size_max = get_option('apt-list-size-max');
	$meta_list_floor_min = get_option('apt-list-floor-min');
	$meta_list_floor_max = get_option('apt-list-floor-max');

	// Get apartments from database
	$metas = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');

	$stage_info = array();

	while ($metas->have_posts()) {

		$metas->the_post();

		// Get stage
		$stage = get_post_meta($post->ID, 'apartment-stage', true);
		$stage = (!$stage || empty($stage)) ? 1 : $stage;

		$deposit = intval(get_post_meta($post->ID, 'apartment-deposit', true));
		if ($deposit_sale = get_post_meta($post->ID, 'apartment-deposit-sale', true)) {
			$deposit = intval($deposit_sale);
		}
		$size = intval(get_post_meta($post->ID, 'apartment-size', true));
		$rooms = get_post_meta($post->ID, 'apartment-rooms', true);
		$floor = intval(get_post_meta($post->ID, 'apartment-floor', true));

		$stage_info[$stage]['deposit'][] = $deposit;
		$stage_info[$stage]['size'][] = $size;
		$stage_info[$stage]['rooms'][] = $rooms;
		$stage_info[$stage]['floor'][] = $floor;

	}

	for ($i=1; $i<=$stages; $i++) {

		$stage_info[$i]['rooms'] = array_unique($stage_info[$i]['rooms']);

		sort($stage_info[$i]['deposit']);
		sort($stage_info[$i]['size']);
		sort($stage_info[$i]['floor']);
		sort($stage_info[$i]['rooms']);

	}

	?>
	<div class="wrap">

		<div id="icon-options-general" class="icon32"></div>

		<h2>Inställningar lägenhetslista</h2>

		<?php if (isset($_GET['settings-updated'])): ?>
			<div id="message" class="updated"><p><strong>Uppgifterna sparades!</strong></p></div>
		<?php endif; ?>

		<form method="post" action="options.php">

			<?php settings_fields( 'project-apartment-list' ); ?>

			<h3>Lägenhetsurval</h3>

			<?php for ($i=0; $i<$stages; $i++): ?>
				<p>
				<?php if ($stages>1): ?><h4 style="margin:0 0 .5em 0;">Etapp <?php echo ($i+1); ?></h4><?php endif; ?>
				<select name="general-apt-show-list[]" id="general-apt-show-list">
					<option value="all"<?php if ($fact_show_list[$i] == 'all'): ?> selected="selected"<?php endif; ?>>Visa alla</option>
					<option value="free-booked"<?php if ($fact_show_list[$i] == 'free-booked'): ?> selected="selected"<?php endif; ?>>Visa lediga och bokade</option>
				</select>
				</p>
			<?php endfor; ?>

			<br>

			<?php if ($stages==1): ?><h3>Filtrering</h3><?php endif; ?>

			<div class="grid">

				<?php for ($i=1; $i<=$stages; $i++): ?>
				<div class="stage">

					<?php if ($stages>1): ?>
						<h3>Filtrering etapp  <?php echo $i; ?></h3>
					<?php endif; ?>

					<p>
						<b>Standardvy</b><br>
						<select name="apt-list-view[<?php echo $i; ?>]">
							<option value="list"<?php if (is_array($meta_list_view) && $meta_list_view[$i] == 'list'): ?> selected<?php endif; ?>>Listvy</option>
							<option value="grid"<?php if (is_array($meta_list_view) && $meta_list_view[$i] == 'grid'): ?> selected<?php endif; ?>>Bildvy</option>
						</select>
					</p>

					<p>
						<b>Status</b><br>
						<select name="apt-list-status[<?php echo $i; ?>][]" multiple size="3">
							<option<?php if (is_array($meta_list_status[($i)]) && in_array('Ledig', $meta_list_status[($i)])): ?> selected<?php endif; ?>>Ledig</option>
							<option<?php if (is_array($meta_list_status[($i)]) && in_array('Bokad', $meta_list_status[($i)])): ?> selected<?php endif; ?>>Bokad</option>
							<option<?php if (is_array($meta_list_status[($i)]) && in_array('Såld', $meta_list_status[($i)])): ?> selected<?php endif; ?>>Såld</option>
						</select>
					</p>

					<p>
						<b>Antal rum</b><br>
						<select name="apt-list-rooms[<?php echo $i; ?>][]" multiple size="<?php echo sizeof($stage_info[$i]['rooms']); ?>">
							<?php foreach ($stage_info[$i]['rooms'] as $room): ?>
								<option<?php if (is_array($meta_list_rooms[($i)]) && in_array($room, $meta_list_rooms[($i)])): ?> selected<?php endif; ?>><?php echo $room; ?></option>
							<?php endforeach; ?>
						</select>
					</p>

					<p>
						<b>Insats</b><br>
						<input type="number" name="apt-list-deposit-min[<?php echo $i; ?>]" min="<?php echo reset($stage_info[$i]['deposit']); ?>" max="<?php echo end($stage_info[$i]['deposit']); ?>" placeholder="<?php echo reset($stage_info[$i]['deposit']); ?>" class="input-nr"<?php if (isset($meta_list_deposit_min[$i]) && !empty($meta_list_deposit_min[$i])): ?> value="<?php echo $meta_list_deposit_min[$i]; ?>"<?php endif; ?>>
						–
						<input type="number" name="apt-list-deposit-max[<?php echo $i; ?>]" min="<?php echo reset($stage_info[$i]['deposit']); ?>" max="<?php echo end($stage_info[$i]['deposit']); ?>" placeholder="<?php echo end($stage_info[$i]['deposit']); ?>" class="input-nr"<?php if (isset($meta_list_deposit_max[$i]) && !empty($meta_list_deposit_max[$i])): ?> value="<?php echo $meta_list_deposit_max[$i]; ?>"<?php endif; ?>>
					</p>

					<p>
						<b>Storlek</b><br>
						<input type="number" name="apt-list-size-min[<?php echo $i; ?>]" min="<?php echo reset($stage_info[$i]['size']); ?>" max="<?php echo end($stage_info[$i]['size']); ?>" placeholder="<?php echo reset($stage_info[$i]['size']); ?>" class="input-nr"<?php if (isset($meta_list_size_min[$i]) && !empty($meta_list_size_min[$i])): ?> value="<?php echo $meta_list_size_min[$i]; ?>"<?php endif; ?>>
						–
						<input type="number" name="apt-list-size-max[<?php echo $i; ?>]" min="<?php echo reset($stage_info[$i]['size']); ?>" max="<?php echo end($stage_info[$i]['size']); ?>" placeholder="<?php echo end($stage_info[$i]['size']); ?>" class="input-nr"<?php if (isset($meta_list_size_max[$i]) && !empty($meta_list_size_max[$i])): ?> value="<?php echo $meta_list_size_max[$i]; ?>"<?php endif; ?>>
					</p>

					<p>
						<b>Våning</b><br>
						<input type="number" name="apt-list-floor-min[<?php echo $i; ?>]" min="<?php echo reset($stage_info[$i]['floor']); ?>" max="<?php echo end($stage_info[$i]['floor']); ?>" placeholder="<?php echo reset($stage_info[$i]['floor']); ?>" class="input-nr"<?php if (isset($meta_list_floor_min[$i]) && !empty($meta_list_floor_min[$i])): ?> value="<?php echo $meta_list_floor_min[$i]; ?>"<?php endif; ?>>
						–
						<input type="number" name="apt-list-floor-max[<?php echo $i; ?>]" min="<?php echo reset($stage_info[$i]['floor']); ?>" max="<?php echo end($stage_info[$i]['floor']); ?>" placeholder="<?php echo end($stage_info[$i]['floor']); ?>" class="input-nr"<?php if (isset($meta_list_floor_max[$i]) && !empty($meta_list_floor_max[$i])): ?> value="<?php echo $meta_list_floor_max[$i]; ?>"<?php endif; ?>>
					</p>

					<br>

				</div>
				<?php endfor; ?>

			</div>

			<p>
				<input type="submit" value="Spara" class="button-primary" />
			</p>

		</form>

	</div>
	<style>
		.grid {
			display: flex;
			flex-flow: row wrap;
		}

		.grid .stage {
			width: 275px;
		}

		select {
			width: 215px;
		}

		.input-nr {
			width: 100px;
		}
	</style>
	<?php

}

function project_options_countdown() {

	global $wpdb;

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
			Här ställer du in datum för nedräkningsfunktionen.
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
		$sales[reset(explode(' ', $row->timestamp))][] = $row;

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

function project_options_images() {

	wp_enqueue_style( 'hb-pdf-images', get_template_directory_uri() . '/pdf-images/css/styles.css', null, '1.0' );
	wp_enqueue_style( 'uppy', '//transloadit.edgly.net/releases/uppy/v0.22.2/dist/uppy.min.css', null, '0.22.2' );

	wp_enqueue_script( 'uppy', '//transloadit.edgly.net/releases/uppy/v0.22.2/dist/uppy.min.js', null, '0.22.2' );
	wp_enqueue_script( 'hb-pdf-images', get_template_directory_uri() . '/pdf-images/js/scripts.min.js', null, '1.0' );

	$blog_id = get_current_blog_id();

	$path = WP_CONTENT_DIR . "/blogs.dir/{$blog_id}/pdf/";
	$previous_uploads = glob($path . '*', GLOB_ONLYDIR);

	?>
	<div class="wrap pdf-images upload" data-blog-id="<?php echo $blog_id; ?>">

		<div id="icon-options-general" class="icon32"></div>

		<h2>Ladda upp bilder</h2>

		<p>Här kan du ladda upp en PDF med bildinformation, anpassa denna och sedan koppla den till dina lägenheter. </p>

		<div class="UppyDragDrop">

		</div>

		<br>

		<div class="UppyInput-Progress"></div>

		<br>

		<div class="pdf-conversion-progress-wrapper">
			<span class="status"></span>
			<span class="progress"></span>
		</div>

		<?php if ($previous_uploads): ?>
			<h2>Tidigare uppladdningar</h2>

			<?php
			foreach (array_reverse($previous_uploads) as $upload):

				$pageCount = sizeof(glob($upload . '/thumbs/*.png'));
				$pdf_name = basename(glob($upload . '/*.pdf')[0]);
			?>
			<p>
				<a href="admin.php?page=hb-project-images-crop&pdf_id=<?php echo basename($upload); ?>"><b><?php echo $pdf_name; ?></b></a><br><?php echo date('Y-m-d H:i', filemtime($upload)); ?><br><?php echo $pageCount; ?> sidor
			</p>
			<?php endforeach; ?>

		<?php endif; ?>

	</div>
	<?php

}

function project_options_images_crop() {

	if (!isset($_GET['pdf_id']) || empty($_GET['pdf_id'])) {
		return false;
	}

	global $post;

	wp_enqueue_style( 'hb-pdf-images', get_template_directory_uri() . '/pdf-images/css/styles.css', null, '1.1' );
	wp_enqueue_script( 'hb-pdf-images', get_template_directory_uri() . '/pdf-images/js/scripts.min.js', null, '1.1' );

	$blog_id = get_current_blog_id();

	$pdf_id = trim($_GET['pdf_id']);

	$path = WP_CONTENT_DIR . "/blogs.dir/{$blog_id}/pdf/{$pdf_id}";
	$thumbs_path = $path . '/thumbs';

	$thumbs = array_slice(scandir($thumbs_path), 2);

	$args = array(
			'post_type' => 'lagenhet',
			'posts_per_page' => -1,
			'orderby' => 'title',
			'order' => 'asc'
	);
	$metas = new WP_Query($args);

	$apartments = array();
	while ($metas->have_posts()) {
		$metas->the_post();

		$apartments[$post->ID] = get_the_title();
	}

	$imageTypes = array(
		'Planlösning' => 'Planlösning',
		'3D-planlösning' => '3D-planlösning',
		'Läget' => 'Läget'
	);

	?>
	<div class="wrap pdf-images crop">

		<div id="icon-options-general" class="icon32"></div>

		<h2>Behandla och associera dina bilder</h2>

		<div class="photos-to-crop" data-pdf-id="<?php echo $pdf_id; ?>">

			<p>
				Lägenhetsinfo börjar på sida:
				<select class="setting-select apt-start-page">
					<?php for ($i=1; $i<=sizeof($thumbs); $i++): ?>
						<option><?php echo $i; ?></option>
					<?php endfor; ?>
				</select> <br>
				Börja på lägenhet:
				<select class="setting-select apt-start-apt">
					<?php foreach ($apartments as $title): ?>
						<option><?php echo $title; ?></option>
					<?php endforeach; ?>
				</select> <br>
				Standardtyp av bild:
				<select class="setting-select apt-default-image">
					<?php foreach ($imageTypes as $value => $desc): ?>
						<option value="<?php echo $value; ?>"><?php echo $desc; ?></option>
					<?php endforeach; ?>
				</select>
			</p>

			<br>

			<form action="admin-post.php" method="post">

				<div class="photos">
					<?php $counter=1; foreach ($thumbs as $t): ?>
						<div class="photo-wrapper" data-image="<?php echo $t; ?>">

							<h2>Sida <?php echo $counter; ?></h2>

							<div class="photo"><img src="/wp-content/blogs.dir/<?php echo $blog_id; ?>/pdf/<?php echo $pdf_id . '/thumbs/' . $t; ?>" alt=""></div>

							<p class="settings">

								Inställning:
								<select class="crop-setting">
									<option value="skip">Hoppa över</option>
									<option value="own" selected>Egen</option>
									<?php for ($i=1; $i<=sizeof($thumbs); $i++): if ($counter!=$i): ?>
										<option value="<?php echo $i; ?>">Sida #<?php echo $i; ?></option>
									<?php endif; endfor; ?>
								</select>

								<br>

								Typ av bild:
								<select class="picture-type" name="picture-type[]">
									<option value="Planlösning">Planlösning</option>
									<option value="3D-planlösning">3D-planlösning</option>
									<option value="Läget">Läget</option>
									<option value="0">Annan</option>
								</select>

								<span class="other hidden">
									Bildnamn: <input class="picture-name" type="text" name="picture-name[]">
								</span>

								<br>

								<b>Koppla till lägenhet</b><br>
								<select class="apt-connection" name="apt-connection[]" multiple size="5">
									<?php $counter2=1; foreach ($apartments as $id => $title): ?>
										<option value="<?php echo $id; ?>"<?php if ($counter==$counter2): ?> selected="selected"<?php endif; ?>><?php echo $title; ?></option>
									<?php $counter2++; endforeach; ?>
								</select>

							</p>

							<p>
								<button class="copy-settings-to-all button-secondary">Kopiera till alla</button>
								<button class="copy-settings-to-rest button-secondary">Kopiera till efterföljande</button>
							</p>

							<input class="photo-settings" type="hidden" name="photos[<?php echo $t; ?>]" value="">
						</div>
						<?php $counter++; endforeach; ?>
				</div>

				<br>

				<p>
					<input class="button-primary" type="submit" value="Påbörja bearbetning">
					<input type="hidden" name="action" value="crop_pdf_images">
					<input type="hidden" name="photos-id" value="<?php echo $pdf_id; ?>">
				</p>

				<br>

				<div class="pdf-conversion-progress-wrapper">
					<span class="status"></span>
					<span class="progress"></span>
				</div>

			</form>

		</div>

	</div>
	<?php

}

function hb_crop_process_image() {

	$blog_id = get_current_blog_id();
	$pdf_id = trim($_POST['pdf_id']);

	$path = WP_CONTENT_DIR . "/blogs.dir/{$blog_id}/pdf/{$pdf_id}";

	$data = json_decode(stripslashes($_POST['settings']));
	$file = $path . '/' . $_POST['image'];
	$parent_post_id = (!empty($_POST['apts']) && sizeof($_POST['apts']) == 1) ? intval($_POST['apts'][0]) : 0;

	$picture_type = ($_POST['type'] == '0') ? trim($_POST['name']) : $_POST['type'];
	$filename = $picture_type . '-' . $parent_post_id;
	$filename = friendly_name($filename) . '.png';

	$x_per = $data->x/$data->photoWidth;
	$y_per = $data->y/$data->photoHeight;
	$width_per = $data->width/$data->photoWidth;
	$height_per = $data->height/$data->photoHeight;

	list($width, $height) = getimagesize($file);

	$new_x = floor($width * $x_per);
	$new_y = floor($height * $y_per);
	$new_width = floor($width * $width_per);
	$new_height = floor($height * $height_per);


	if ($width_per == 1 && $height_per == 1) {
		$image_data = file_get_contents($file);
	} else {
		$image = imagecreatefrompng($file);
		$cropped_image = imagecreatetruecolor($new_width, $new_height);
		imagecopyresized($cropped_image, $image, 0, 0, $new_x, $new_y, $new_width, $new_height, $new_width, $new_height);

		ob_start();
		imagepng($cropped_image);
		$image_data = ob_get_clean();
	}

	$upload_file = wp_upload_bits($filename, null, $image_data);
	if (!$upload_file['error']) {
		$wp_filetype   = wp_check_filetype( $filename, null );
		$attachment    = array(
			'post_mime_type' => $wp_filetype['type'],
			'post_parent'    => $parent_post_id,
			'post_title'     => preg_replace( '/\.[^.]+$/', '', $picture_type ),
			'post_content'   => '',
			'post_status'    => 'inherit'
		);
		$attachment_id = wp_insert_attachment( $attachment, $upload_file['file'], $parent_post_id );
		if ( ! is_wp_error( $attachment_id ) ) {
			require_once( ABSPATH . "wp-admin" . '/includes/image.php' );
			$attachment_data = wp_generate_attachment_metadata( $attachment_id, $upload_file['file'] );
			wp_update_attachment_metadata( $attachment_id, $attachment_data );
		}
	}

	if (is_array($_POST['apts'])) {

		$metas = array();

		foreach ($_POST['apts'] as $meta)
			$metas[$meta] = array($attachment_id, $picture_type);

		echo json_encode($metas);

	}

	exit;

}

function hb_connect_apt_images() {

	global $wpdb;

	$table = $wpdb->prefix . 'postmeta';
	$images = $_POST['connections'];

	foreach ($images as $post => $image_group) {

		$sql = "SELECT meta_value
				FROM $table
				WHERE post_id = {$post} AND meta_key = 'images'";
		$imageCount = $wpdb->get_var($sql);

		if ($imageCount) {

			$wpdb->update($table,
				array(
					'meta_value' => (intval($imageCount)+sizeof($images[$post]))
				),
				array(
					'post_id' => $post,
					'meta_key' => 'images'
				),
				array(
					'%d',
					'%s'
				)
			);

		} else {

		    $sql = "DELETE FROM $table
		            WHERE post_id = {$post} AND (meta_key LIKE 'images%' OR meta_key LIKE '_images%')";
		    $wpdb->query($sql);

			$wpdb->insert($table, array(
				'post_id' => $post,
				'meta_key' => 'images',
				'meta_value' => sizeof($images[$post])
			));

			$wpdb->insert($table, array(
				'post_id' => $post,
				'meta_key' => '_images',
				'meta_value' => 'field_5a79e9070fc2b'
			));

		}

		$counter = ($imageCount) ? intval($imageCount) : 0;
		foreach ($image_group as $image) {

			$wpdb->insert($table, array(
				'post_id' => $post,
				'meta_key' => "_images_{$counter}_image",
				'meta_value' => 'field_5a79e9a20fc2c'
			));

			$wpdb->insert($table, array(
				'post_id' => $post,
				'meta_key' => "_images_{$counter}_name",
				'meta_value' => 'field_5a79e9c90fc2d'
			));

			$wpdb->insert($table, array(
				'post_id' => $post,
				'meta_key' => "images_{$counter}_image",
				'meta_value' => $image[0]
			));

			$wpdb->insert($table, array(
				'post_id' => $post,
				'meta_key' => "images_{$counter}_name",
				'meta_value' => $image[1]
			));

			$counter++;

		}

	}

	sleep(1);
	exit;

}

function project_options_update_apts() {

	?>
	<style>
	.wrap {
		max-width: 600px;
	}
	</style>

	<?php if (isset($_GET['success'])): ?>
		<div class="notice notice-success is-dismissible">
			<p>Lägenhetsinformationen uppdaterades!</p>
		</div>
	<?php endif; ?>
	<div class="wrap">

		<div id="icon-options-general" class="icon32"></div>

		<h2>Uppdatera lägenhetsinformation</h2>

		<p>
			Här kan du snabbt och enkelt uppdatera informationen i lägenheterna.
			Du gör detta genom att först ladda hem en lista med alla lägenheter nedan.
			Därefter öppnar du filen och gör de ändringar som ska följa med i uppdateringen.
			Ladda sedan upp samma fil nedan. Glöm inte att den måste sparas ut med kommatecken
			som fältseparator och alla fält ska omges med "-tecken. Mer info i guiden.
		</p>

		<p>
			<b>Obs!</b> Lägenhetsnamnet måste vara detsamma då detta fält används som nyckel för att hitta rätt
			lägenhet i listan inne i WordPress.
		</p>

		<form action="admin-post.php" method="post">

			<p>
				<input type="hidden" name="action" value="hb_download_apt_list">
				<input type="submit" class="button-secondary" value="Ladda hem nuvarande lägenhetslista">
			</p>

			<p>

			</p>

		</form>

		<br>

		<h3>Ladda upp din fil här</h3>

		<form action="admin-post.php" method="post" enctype="multipart/form-data">

			<p>
				<b>CSV-fil</b><br>
				<input type="file" name="apartments" id="">
			</p>

			<p>
				<input type="hidden" name="action" value="hb_update_apt_list">
				<input type="submit" class="button-primary" value="Uppdatera">
			</p>


		</form>

	</div>
	<?php

}

add_action('admin_post_hb_download_apt_list', 'hb_download_apt_list');

function hb_download_apt_list() {

	require_once 'vendor/autoload.php';

	$args = [
		'post_type' => 'lagenhet',
		'posts_per_page' => -1,
		'orderby' => 'title',
		'order' => 'asc'
	];
	$query = new WP_Query($args);

	$apartments = [];
	// Store data
	/** @var WP_Post $post */
	foreach ($query->posts as $post) {

		$post_obj = new stdClass();

		$post_obj->name = $post->post_title;
		$post_obj->content = $post->post_content;
		$post_obj->house = get_post_meta($post->ID, 'apartment-house', true);
		$post_obj->floor = get_post_meta($post->ID, 'apartment-floor', true);
		$post_obj->rooms = get_post_meta($post->ID, 'apartment-rooms', true);
		$post_obj->size = get_post_meta($post->ID, 'apartment-size', true);
		$post_obj->deposit = get_post_meta($post->ID, 'apartment-deposit', true);
		$post_obj->deposit_sale = get_post_meta($post->ID, 'apartment-deposit-sale', true);
		$post_obj->fee = get_post_meta($post->ID, 'apartment-fee', true);
		$post_obj->balcony = get_post_meta($post->ID, 'apartment-balcony', true);
		$post_obj->status = get_post_meta($post->ID, 'apartment-status', true);
		$post_obj->stage = get_post_meta($post->ID, 'apartment-stage', true);

		$apartments[] = $post_obj;

	}

	// Arrange data for Excel
	$sheet_data = [];
	$row_count = 0;
	foreach ($apartments as $apartment) {

		$bits = [];

		$bits[] = $apartment->name;
		$bits[] = $apartment->content;
		$bits[] = $apartment->house;
		$bits[] = $apartment->floor;
		$bits[] = $apartment->rooms . ' rok';
		$bits[] = $apartment->size . ' kvm';
		$bits[] = floatval(preg_replace('/[^\d]/', '', $apartment->deposit));
		$bits[] = !empty($apartment->deposit_sale) ? floatval(preg_replace('/[^\d]/', '', $apartment->deposit_sale)) : '';
		$bits[] = floatval(preg_replace('/[^\d]/', '', $apartment->fee));
		$bits[] = $apartment->balcony . ' kvm';
		$bits[] = $apartment->stage;
		$bits[] = $apartment->status;

		$sheet_data[] = $bits;

		$row_count++;

	}

	// Data
	$titles = array();
	$titles[] = array('Namn', 'Beskrivning', 'Hus', 'Våning', 'Rum', 'Storlek (m2)', 'Insats', 'Ny insats', 'Månadsavgift', 'Balkong (m2)', 'Etapp', 'Status');

	// Create new Spreadsheet object
	$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

	// Styles
	$header_style = array(
		'font' => array(
			'bold' => true
		),
		'alignment' => array(
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
		)
	);
	$right_style = array(
		'alignment' => array(
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
		)
	);
	$left_style = array(
		'alignment' => array(
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
		)
	);
	$center_style = array(
		'alignment' => array(
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
		)
	);

	// Get sheet and name it
	$sheet = $spreadsheet->getSheet(0);
	$sheet->setTitle('Lägenheter');

	// Set column auto size
	foreach(range('A', 'L') as $column) {
		$sheet->getColumnDimension($column)->setAutoSize(true);
	}

	// Fill with info
	$sheet->fromArray($titles);
	$sheet->fromArray($sheet_data, null, 'A2');

	// Apply styles
	$sheet->getStyle('A1:L1')->applyFromArray($header_style);
	$sheet->getStyle('A2:A' . ($row_count+1))->applyFromArray($center_style);
	$sheet->getStyle('B2:B' . ($row_count+1))->applyFromArray($left_style);
	$sheet->getStyle('C2:D' . ($row_count+1))->applyFromArray($center_style);
	$sheet->getStyle('E2:J' . ($row_count+1))->applyFromArray($right_style);
	$sheet->getStyle('K2:L' . ($row_count+1))->applyFromArray($center_style);
	$sheet->getStyle('G2:I' . ($row_count+1))->getNumberFormat()->setFormatCode('### ### ### kr');



	// Autofilter
	$sheet->setAutoFilter('A1:L1');

	// Redirect output to a client’s web browser (Xls)
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment;filename="lagenheter.xls"');
	header('Cache-Control: max-age=0');

	$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
	$writer->save('php://output');
	exit;

}

add_action('admin_post_hb_update_apt_list', 'hb_update_apt_list');

function hb_update_apt_list() {

	if (isset($_FILES['apartments']) && $_FILES['apartments']['error'] == 0) {

		$apartments = [];

		$file = $_FILES['apartments']['tmp_name'];
		$fh = fopen($file, 'r');

		while ($row = fgetcsv($fh)) {

			if ($row[0] == 'Namn')
				continue;

			$apartments[$row[0]] = $row;

		}

		foreach ($apartments as $name => $apartment) {

			$args = [
				'post_type' => 'lagenhet',
				'title' => $name,
				'posts_per_page' => 1
			];
			$query = new WP_Query($args);

			$meta = [];
			if ($query->posts) {

				$meta['apartment-house'] = trim($apartment[2]);
				$meta['apartment-floor'] = trim($apartment[3]);
				$meta['apartment-rooms'] = preg_replace('/[^\d\.]/', '', trim($apartment[4]));
				$meta['apartment-size'] = preg_replace('/[^\d\.]/', '', trim($apartment[5]));
				$meta['apartment-deposit'] = preg_replace('/[^\d]/', '', trim($apartment[6]));
				$meta['apartment-deposit-sale'] = preg_replace('/[^\d]/', '', trim($apartment[7]));
				$meta['apartment-fee'] = preg_replace('/[^\d]/', '', trim($apartment[8]));
				$meta['apartment-balcony'] = preg_replace('/[^\d\.]/', '', trim($apartment[9]));
				$meta['apartment-stage'] = preg_replace('/[^\d]/', '', trim($apartment[10]));
				$meta['apartment-status'] = trim($apartment[11]);

				/** @var WP_Post $post */
				$post = $query->posts[0];

				$data = [
					'ID' => $post->ID,
					'post_type' => 'lagenhet',
					'meta_input' => $meta
				];

				$content = trim($apartment[1]);
				$data['post_content'] = $content;

				wp_save_post_revision($post->ID);

				wp_update_post($data);


			}

		}

		header("Location: admin.php?page=hb-project-update&success");
		exit;

	} else
		die('ERROR');

}

function project_options_import() {

	?>
	<style>
	div.wrap {
		max-width: 600px;
	}
	</style>
	<div class="wrap">
	
		<div id="icon-options-general" class="icon32"></div>
	
		<h2>Importera lägenheter</h2>

		<?php if (isset($_GET['apts'])): ?>
		<div class="updated notice">
			<p>
				Importerade <?php echo $_GET['apts']; ?> lägenheter!
			</p>
		</div>
		<?php endif; ?>
		
		<p>Här kan du importera lägenheter från en CSV-fil. Den ska vara sparad med UTF-8 som teckenkodning, kommatecken som fältseparator och citationstecken som textangivare. Välj eventuell etapp vid behov. Filen ska innehålla följande fält i ordning:</p>
		
		<ol>
			<li>Lägenhetsnr/Namn</li>
			<li>Beskrivning</li>
			<li>Hus</li>
            <li>Våning</li>
			<li>Rum och kök</li>
			<li>Boyta</li>
			<li>Insats</li>
			<li>Ny insats</li>
			<li>Månadsavgift</li>
			<li>Balkongyta</li>
			<li>Etapp (används ej, ange istället nedan)</li>
			<li>Status (om tom blir denna ledig)</li>
		</ol>
		
		<p>
            Exempelfil hittar du här: <a href="http://admin.hokerumbygg.se/prislista.xls?v=3">Excel</a> | <a href="http://admin.hokerumbygg.se/prislista.csv?v=3s">CSV</a>
		</p>

		<p>
			<b>Obs!</b> Vill du istället uppdatera lägenhetsinformationen <a href="admin.php?page=hb-project-update">gör du det här</a>.
		</p>

		<br>
		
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

	header("Content-Type: text/plain");

	// Init site
	if (isset($_POST['hb-init-site'])) {
		global $wpdb;
		
		$blogID = $wpdb->blogid;
		$redirectURL = $_POST['redir-url'];

		$blogname = get_bloginfo('name');
		$upload_path = get_option('upload_path');
		$siteurl = $wpdb->get_var("SELECT option_value FROM wp_{$blogID}_options WHERE option_name = 'siteurl'");
		$domain = get_bloginfo('siteurl');
		$host = parse_url($domain)['host'];
		$host = substr($host, (strrpos($host, '.', -5)+1));
		
		$mail_settings = 'YTo5OntzOjY6ImFjdGl2ZSI7YjoxO3M6Nzoic3ViamVjdCI7czoyOToiTGluZMO2cG9ydGVuIGludHJlc3NlYW5tw6RsYW4iO3M6Njoic2VuZGVyIjtzOjM3OiJMaW5kw7Zwb3J0ZW4gPG5vcmVwbHlAbGluZG9wb3J0ZW4uc2U+IjtzOjk6InJlY2lwaWVudCI7czoyMToibG90dGVuQGhva2VydW1ieWdnLnNlIjtzOjQ6ImJvZHkiO3M6MzgyOiI8aDE+SW50cmVzc2Vhbm3DpGxhbjwvaDE+CjxwPkbDtmxqYW5kZSBwZXJzb24gaGFyIHZpc2F0IGludHJlc3NlIGbDtnIgbMOkZ2VuaGV0IGkgcHJvamVrdCA8c3Ryb25nPkxpbmTDtnBvcnRlbjwvc3Ryb25nPi48L3A+CjxwPgoJPHN0cm9uZz5OYW1uOjwvc3Ryb25nPiBbeW91ci1uYW1lXTxiciAvPgoJPHN0cm9uZz5UZWxlZm9uOjwvc3Ryb25nPiBbeW91ci1waG9uZV08YnIgLz4KCTxzdHJvbmc+RS1wb3N0Ojwvc3Ryb25nPiBbeW91ci1lbWFpbF08YnIgLz4KCTxzdHJvbmc+TMOkZ2VuaGV0Ojwvc3Ryb25nPiBbeW91ci1hcGFydG1lbnRdCjwvcD4KCjxwPlthY2NlcHQtY29udGFjdF08L3A+Cgo8aDI+w5Z2cmlnYSBrb21tZW50YXJlcjwvaDI+Clt5b3VyLW1lc3NhZ2VdIjtzOjE4OiJhZGRpdGlvbmFsX2hlYWRlcnMiO3M6MjI6IlJlcGx5LVRvOiBbeW91ci1lbWFpbF0iO3M6MTE6ImF0dGFjaG1lbnRzIjtzOjA6IiI7czo4OiJ1c2VfaHRtbCI7YjoxO3M6MTM6ImV4Y2x1ZGVfYmxhbmsiO2I6MDt9';
		$mail_settings_2 = 'YTo5OntzOjY6ImFjdGl2ZSI7YjowO3M6Nzoic3ViamVjdCI7czoyNToiVGVzdHdlYmIgIlt5b3VyLXN1YmplY3RdIiI7czo2OiJzZW5kZXIiO3M6Mzc6IlRlc3R3ZWJiIDx3b3JkcHJlc3NAbGdoLnRlc3R3ZWJiLmNvbT4iO3M6OToicmVjaXBpZW50IjtzOjEyOiJbeW91ci1lbWFpbF0iO3M6NDoiYm9keSI7czoxMjY6Ik1lZGRlbGFuZGU6Clt5b3VyLW1lc3NhZ2VdCgotLSAKRXBvc3QtbWVkZGVsYW5kZXQgc2tpY2thZGVzIGZyw6VuIGV0dCBrb250YWt0Zm9ybXVsw6RyIHDDpSBUZXN0d2ViYiAoaHR0cHM6Ly9sZ2gudGVzdHdlYmIuY29tKSI7czoxODoiYWRkaXRpb25hbF9oZWFkZXJzIjtzOjM0OiJSZXBseS1UbzogbWljaGFlbEBpcG11bHJpY2VoYW1uLnNlIjtzOjExOiJhdHRhY2htZW50cyI7czowOiIiO3M6ODoidXNlX2h0bWwiO2I6MDtzOjEzOiJleGNsdWRlX2JsYW5rIjtiOjA7fQ==';
		$mail2_settings = 'YTo5OntzOjY6ImFjdGl2ZSI7YjoxO3M6Nzoic3ViamVjdCI7czoxMjoiTGluZMO2cG9ydGVuIjtzOjY6InNlbmRlciI7czozNzoiTGluZMO2cG9ydGVuIDxub3JlcGx5QGxpbmRvcG9ydGVuLnNlPiI7czo5OiJyZWNpcGllbnQiO3M6MjE6ImxvdHRlbkBob2tlcnVtYnlnZy5zZSI7czo0OiJib2R5IjtzOjIwNDoiTmFtbjogW3lvdXItbmFtZV08YnIgLz4KVGVsZWZvbjogW3lvdXItcGhvbmVdPGJyIC8+CkUtcG9zdDogW3lvdXItZW1haWxdPGJyIC8+CkFsdC4gMTogW3lvdXItb3B0aW9uMV08YnIgLz4KQWx0LiAyOiBbeW91ci1vcHRpb24yXTxiciAvPgpBbHQuIDM6IFt5b3VyLW9wdGlvbjNdPGJyIC8+CjxiciAvPgpNZWRkZWxhbmRlPGJyIC8+Clt5b3VyLW1lc3NhZ2VdIjtzOjE4OiJhZGRpdGlvbmFsX2hlYWRlcnMiO3M6MjI6IlJlcGx5LVRvOiBbeW91ci1lbWFpbF0iO3M6MTE6ImF0dGFjaG1lbnRzIjtzOjA6IiI7czo4OiJ1c2VfaHRtbCI7YjoxO3M6MTM6ImV4Y2x1ZGVfYmxhbmsiO2I6MDt9';
		$mail2_settings_2 = 'YTo5OntzOjY6ImFjdGl2ZSI7YjoxO3M6Nzoic3ViamVjdCI7czoxMjoiTGluZMO2cG9ydGVuIjtzOjY6InNlbmRlciI7czozNzoiTGluZMO2cG9ydGVuIDxub3JlcGx5QGxpbmRvcG9ydGVuLnNlPiI7czo5OiJyZWNpcGllbnQiO3M6MjY6Ilt5b3VyLW5hbWVdIDxbeW91ci1lbWFpbF0+IjtzOjQ6ImJvZHkiO3M6NTM1OiJIZWogb2NoIHRhY2sgZsO2ciBkaW4gYW5tw6RsYW4hPGJyIC8+CjxiciAvPgpWaSBrb21tZXIgYXR0IHJpbmdhIHJ1bnQgaSB0dXJvcmRuaW5nIG1lZCBzdGFydCBrbCBYWDpYWCBbdmVja29kYWddIGRlbiBYWCA8bcOlbmFkPiBmw7ZyIGF0dCBib2thIHRpZCBmw7ZyIGF2dGFsc3Nrcml2bmluZy4gRGV0IMOkciB2aWt0aWd0IGF0dCBkdSDDpHIgdGlsbGfDpG5nbGlnIHDDpSBkZXQgdGVsZWZvbm51bXJldCBzb20gZHUgYW5nZXR0IHZpZCBhbm3DpGxhbi4gVmkga29tbWVyIGF0dCBmw7Zyc8O2a2EgbsOlIGRpZyB0dsOlIGfDpW5nZXIgaW5uYW4gdmkgZ8OlciB2aWRhcmUgaSB0dXJvcmRuaW5nZW4uIE9tIGludHJlc3NldCDDpHIgc3RvcnQga2FuIGRldCBpbm5lYsOkcmEgYXR0IHZpIGludGUgaGlubmVyIHJpbmdhIGFsbGEgdW5kZXIgdG9yc2RhZ2VuIHV0YW4gZm9ydHPDpHR0ZXIgYXR0IHJpbmdhIHZpZGFyZSBlZnRlciBoZWxnZW4uPGJyIC8+CjxiciAvPjxiciAvPgpNZWQgdsOkbmxpZyBow6Rsc25pbmc8YnIgLz4KPEF2c8OkbmRhcmU+IjtzOjE4OiJhZGRpdGlvbmFsX2hlYWRlcnMiO3M6MzE6IlJlcGx5LVRvOiBsb3R0ZW5AaG9rZXJ1bWJ5Z2cuc2UiO3M6MTE6ImF0dGFjaG1lbnRzIjtzOjA6IiI7czo4OiJ1c2VfaHRtbCI7YjoxO3M6MTM6ImV4Y2x1ZGVfYmxhbmsiO2I6MDt9';
		$mail3_settings = 'YTo5OntzOjY6ImFjdGl2ZSI7YjoxO3M6Nzoic3ViamVjdCI7czoyNToiVGVzdHNhanQgaW50cmVzc2Vhbm3DpGxhbiI7czo2OiJzZW5kZXIiO3M6MzM6IlRlc3RzYWp0IDxub3JlcGx5QGhva2VydW1ieWdnLnNlPiI7czo5OiJyZWNpcGllbnQiO3M6MjQ6Im1pY2hhZWxAaXBtdWxyaWNlaGFtbi5zZSI7czo0OiJib2R5IjtzOjM2NToiPGgxPkludHJlc3NlYW5tw6RsYW48L2gxPgo8cD5Gw7ZsamFuZGUgcGVyc29uIGhhciB2aXNhdCBpbnRyZXNzZSBmw7ZyIGV0dCBldmVudCBpIHByb2pla3RldCA8c3Ryb25nPlRlc3RzYWp0PC9zdHJvbmc+LjwvcD4KPHA+Cgk8c3Ryb25nPk5hbW46PC9zdHJvbmc+IFt5b3VyLW5hbWVdPGJyIC8+Cgk8c3Ryb25nPlRlbGVmb246PC9zdHJvbmc+IFt5b3VyLXBob25lXTxiciAvPgoJPHN0cm9uZz5FLXBvc3Q6PC9zdHJvbmc+IFt5b3VyLWVtYWlsXTxiciAvPgoJPHN0cm9uZz5FdmVudDo8L3N0cm9uZz4gW3lvdXItZXZlbnRdCjwvcD4KCjxwPltjb25zZW50XTwvcD4KCjxoMj7DlnZyaWdhIGtvbW1lbnRhcmVyPC9oMj4KW3lvdXItbWVzc2FnZV0iO3M6MTg6ImFkZGl0aW9uYWxfaGVhZGVycyI7czoyMjoiUmVwbHktVG86IFt5b3VyLWVtYWlsXSI7czoxMToiYXR0YWNobWVudHMiO3M6MDoiIjtzOjg6InVzZV9odG1sIjtiOjE7czoxMzoiZXhjbHVkZV9ibGFuayI7YjowO30=';
		$mail3_settings_2 = 'YTo5OntzOjY6ImFjdGl2ZSI7YjowO3M6Nzoic3ViamVjdCI7czoyNzoiVGVzdHNhanRlbiAiW3lvdXItc3ViamVjdF0iIjtzOjY6InNlbmRlciI7czozNzoiVGVzdHNhanRlbiA8d29yZHByZXNzQGhva2VydW1ieWdnLnNlPiI7czo5OiJyZWNpcGllbnQiO3M6MTI6Ilt5b3VyLWVtYWlsXSI7czo0OiJib2R5IjtzOjE0MDoiTWVkZGVsYW5kZToKW3lvdXItbWVzc2FnZV0KCi0tIApFcG9zdC1tZWRkZWxhbmRldCBza2lja2FkZXMgZnLDpW4gZXR0IGtvbnRha3Rmb3JtdWzDpHIgcMOlIFRlc3RzYWp0ZW4gKGh0dHA6Ly93d3cuaG9rZXJ1bWJ5Z2cuc2UvdGVzdHNhanRlbikiO3M6MTg6ImFkZGl0aW9uYWxfaGVhZGVycyI7czozMzoiUmVwbHktVG86IGxvdHRlbkBpcG11bHJpY2VoYW1uLnNlIjtzOjExOiJhdHRhY2htZW50cyI7czowOiIiO3M6ODoidXNlX2h0bWwiO2I6MDtzOjEzOiJleGNsdWRlX2JsYW5rIjtiOjA7fQ==';

		$mail_settings = unserialize(base64_decode($mail_settings));
		$mail_settings_2 = unserialize(base64_decode($mail_settings_2));
		$mail2_settings = unserialize(base64_decode($mail2_settings));
		$mail2_settings_2 = unserialize(base64_decode($mail2_settings_2));
		$mail3_settings = unserialize(base64_decode($mail3_settings));
		$mail3_settings_2 = unserialize(base64_decode($mail3_settings_2));

		$mail_settings['subject'] = "{$blogname} intresseanmälan";
		$mail_settings['sender'] = "{$blogname} <noreply@{$host}>";
		$mail_settings['body'] = str_replace('Lindöporten', $blogname, $mail_settings['body']);

		$mail_settings_2['subject'] = $blogname;
		$mail_settings_2['sender'] = "{$blogname} <noreply@{$host}>";
		$mail_settings_2['body'] = str_replace('Testwebb', $blogname, $mail_settings_2['body']);
		$mail_settings_2['body'] = str_replace('https://lgh.testwebb.com', $domain, $mail_settings_2['body']);
		$mail_settings_2['additional_headers'] = 'Reply-To: lotten@ipmulricehamn.se';

		$mail2_settings['subject'] = $blogname;
		$mail2_settings['sender'] = "{$blogname} <noreply@{$host}>";

		$mail2_settings_2['subject'] = $blogname;
		$mail2_settings_2['sender'] = "{$blogname} <noreply@{$host}>";

		$mail3_settings['subject'] = "{$blogname} anmälan";
		$mail3_settings['sender'] = "{$blogname} <noreply@{$host}>";
		$mail3_settings['body'] = str_replace('Testsajt', $blogname, $mail3_settings['body']);

		$mail3_settings_2['subject'] = "{$blogname} anmälan";
		$mail3_settings_2['sender'] = "{$blogname} <noreply@{$host}>";
		$mail3_settings_2['body'] = str_replace('Testsajten', $blogname, $mail3_settings_2['body']);
		$mail3_settings_2['body'] = str_replace('http://www.hokerumbygg.se/testsajten', $domain, $mail3_settings_2['body']);

		$mail_settings = serialize($mail_settings);
		$mail_settings_2 = serialize($mail_settings_2);
		$mail2_settings = serialize($mail2_settings);
		$mail2_settings_2 = serialize($mail2_settings_2);
		$mail3_settings = serialize($mail3_settings);
		$mail3_settings_2 = serialize($mail3_settings_2);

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

		// Remove options
		$sql = "DELETE FROM wp_{$blogID}_options";
		$result = $wpdb->query($sql);

		// Update options
		$sql = "INSERT INTO `wp_{$blogID}_options` (`option_id`, `option_name`, `option_value`, `autoload`)
				VALUES
					(1, 'siteurl', '{$siteurl}', 'yes'),
					(2, 'home', '{$siteurl}', 'yes'),
					(3, 'blogname', '{$blogname}', 'yes'),
					(4, 'blogdescription', 'Ett bostadsrättsprojekt av Hökerum Bygg', 'yes'),
					(5, 'users_can_register', '0', 'yes'),
					(6, 'admin_email', 'lotten@ipmulricehamn.se', 'yes'),
					(7, 'start_of_week', '1', 'yes'),
					(8, 'use_balanceTags', '0', 'yes'),
					(9, 'use_smilies', '1', 'yes'),
					(10, 'require_name_email', '1', 'yes'),
					(11, 'comments_notify', '1', 'yes'),
					(12, 'posts_per_rss', '10', 'yes'),
					(13, 'rss_use_excerpt', '0', 'yes'),
					(14, 'mailserver_url', 'mail.example.com', 'yes'),
					(15, 'mailserver_login', 'login@example.com', 'yes'),
					(16, 'mailserver_pass', 'password', 'yes'),
					(17, 'mailserver_port', '110', 'yes'),
					(18, 'default_category', '1', 'yes'),
					(19, 'default_comment_status', 'closed', 'yes'),
					(20, 'default_ping_status', 'closed', 'yes'),
					(21, 'default_pingback_flag', '1', 'yes'),
					(22, 'posts_per_page', '10', 'yes'),
					(23, 'date_format', 'j F, Y', 'yes'),
					(24, 'time_format', 'H:i', 'yes'),
					(25, 'links_updated_date_format', 'Y-m-d H:i', 'yes'),
					(26, 'comment_moderation', '', 'yes'),
					(27, 'moderation_notify', '1', 'yes'),
					(28, 'permalink_structure', '/%year%/%monthnum%/%day%/%postname%/', 'yes'),
					(29, 'rewrite_rules', 'a:113:{s:11:\"^wp-json/?$\";s:22:\"index.php?rest_route=/\";s:14:\"^wp-json/(.*)?\";s:33:\"index.php?rest_route=/\$matches[1]\";s:21:\"^index.php/wp-json/?$\";s:22:\"index.php?rest_route=/\";s:24:\"^index.php/wp-json/(.*)?\";s:33:\"index.php?rest_route=/\$matches[1]\";s:47:\"category/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=\$matches[1]&feed=\$matches[2]\";s:42:\"category/(.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:52:\"index.php?category_name=\$matches[1]&feed=\$matches[2]\";s:23:\"category/(.+?)/embed/?$\";s:46:\"index.php?category_name=\$matches[1]&embed=true\";s:35:\"category/(.+?)/page/?([0-9]{1,})/?$\";s:53:\"index.php?category_name=\$matches[1]&paged=\$matches[2]\";s:17:\"category/(.+?)/?$\";s:35:\"index.php?category_name=\$matches[1]\";s:44:\"tag/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=\$matches[1]&feed=\$matches[2]\";s:39:\"tag/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?tag=\$matches[1]&feed=\$matches[2]\";s:20:\"tag/([^/]+)/embed/?$\";s:36:\"index.php?tag=\$matches[1]&embed=true\";s:32:\"tag/([^/]+)/page/?([0-9]{1,})/?$\";s:43:\"index.php?tag=\$matches[1]&paged=\$matches[2]\";s:14:\"tag/([^/]+)/?$\";s:25:\"index.php?tag=\$matches[1]\";s:45:\"type/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=\$matches[1]&feed=\$matches[2]\";s:40:\"type/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?post_format=\$matches[1]&feed=\$matches[2]\";s:21:\"type/([^/]+)/embed/?$\";s:44:\"index.php?post_format=\$matches[1]&embed=true\";s:33:\"type/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?post_format=\$matches[1]&paged=\$matches[2]\";s:15:\"type/([^/]+)/?$\";s:33:\"index.php?post_format=\$matches[1]\";s:52:\"planlosning/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?planlosning=\$matches[1]&feed=\$matches[2]\";s:47:\"planlosning/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?planlosning=\$matches[1]&feed=\$matches[2]\";s:28:\"planlosning/([^/]+)/embed/?$\";s:44:\"index.php?planlosning=\$matches[1]&embed=true\";s:40:\"planlosning/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?planlosning=\$matches[1]&paged=\$matches[2]\";s:22:\"planlosning/([^/]+)/?$\";s:33:\"index.php?planlosning=\$matches[1]\";s:36:\"lagenhet/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=\$matches[1]\";s:46:\"lagenhet/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=\$matches[1]&tb=1\";s:66:\"lagenhet/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:61:\"lagenhet/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:61:\"lagenhet/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=\$matches[1]&cpage=\$matches[2]\";s:42:\"lagenhet/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=\$matches[1]&embed=true\";s:25:\"lagenhet/([^/]+)/embed/?$\";s:41:\"index.php?lagenhet=\$matches[1]&embed=true\";s:29:\"lagenhet/([^/]+)/trackback/?$\";s:35:\"index.php?lagenhet=\$matches[1]&tb=1\";s:37:\"lagenhet/([^/]+)/page/?([0-9]{1,})/?$\";s:48:\"index.php?lagenhet=\$matches[1]&paged=\$matches[2]\";s:44:\"lagenhet/([^/]+)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?lagenhet=\$matches[1]&cpage=\$matches[2]\";s:33:\"lagenhet/([^/]+)(?:/([0-9]+))?/?$\";s:47:\"index.php?lagenhet=\$matches[1]&page=\$matches[2]\";s:25:\"lagenhet/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=\$matches[1]\";s:35:\"lagenhet/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=\$matches[1]&tb=1\";s:55:\"lagenhet/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:50:\"lagenhet/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:50:\"lagenhet/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=\$matches[1]&cpage=\$matches[2]\";s:31:\"lagenhet/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=\$matches[1]&embed=true\";s:12:\"robots\.txt$\";s:18:\"index.php?robots=1\";s:48:\".*wp-(atom|rdf|rss|rss2|feed|commentsrss2)\.php$\";s:18:\"index.php?feed=old\";s:20:\".*wp-app\.php(/.*)?$\";s:19:\"index.php?error=403\";s:18:\".*wp-register.php$\";s:23:\"index.php?register=true\";s:32:\"feed/(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=\$matches[1]\";s:27:\"(feed|rdf|rss|rss2|atom)/?$\";s:27:\"index.php?&feed=\$matches[1]\";s:8:\"embed/?$\";s:21:\"index.php?&embed=true\";s:20:\"page/?([0-9]{1,})/?$\";s:28:\"index.php?&paged=\$matches[1]\";s:27:\"comment-page-([0-9]{1,})/?$\";s:38:\"index.php?&page_id=8&cpage=\$matches[1]\";s:41:\"comments/feed/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=\$matches[1]&withcomments=1\";s:36:\"comments/(feed|rdf|rss|rss2|atom)/?$\";s:42:\"index.php?&feed=\$matches[1]&withcomments=1\";s:17:\"comments/embed/?$\";s:21:\"index.php?&embed=true\";s:44:\"search/(.+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=\$matches[1]&feed=\$matches[2]\";s:39:\"search/(.+)/(feed|rdf|rss|rss2|atom)/?$\";s:40:\"index.php?s=\$matches[1]&feed=\$matches[2]\";s:20:\"search/(.+)/embed/?$\";s:34:\"index.php?s=\$matches[1]&embed=true\";s:32:\"search/(.+)/page/?([0-9]{1,})/?$\";s:41:\"index.php?s=\$matches[1]&paged=\$matches[2]\";s:14:\"search/(.+)/?$\";s:23:\"index.php?s=\$matches[1]\";s:47:\"author/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=\$matches[1]&feed=\$matches[2]\";s:42:\"author/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:50:\"index.php?author_name=\$matches[1]&feed=\$matches[2]\";s:23:\"author/([^/]+)/embed/?$\";s:44:\"index.php?author_name=\$matches[1]&embed=true\";s:35:\"author/([^/]+)/page/?([0-9]{1,})/?$\";s:51:\"index.php?author_name=\$matches[1]&paged=\$matches[2]\";s:17:\"author/([^/]+)/?$\";s:33:\"index.php?author_name=\$matches[1]\";s:69:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&feed=\$matches[4]\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:80:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&feed=\$matches[4]\";s:45:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/embed/?$\";s:74:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:81:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&paged=\$matches[4]\";s:39:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/?$\";s:63:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]\";s:56:\"([0-9]{4})/([0-9]{1,2})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&feed=\$matches[3]\";s:51:\"([0-9]{4})/([0-9]{1,2})/(feed|rdf|rss|rss2|atom)/?$\";s:64:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&feed=\$matches[3]\";s:32:\"([0-9]{4})/([0-9]{1,2})/embed/?$\";s:58:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&embed=true\";s:44:\"([0-9]{4})/([0-9]{1,2})/page/?([0-9]{1,})/?$\";s:65:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&paged=\$matches[3]\";s:26:\"([0-9]{4})/([0-9]{1,2})/?$\";s:47:\"index.php?year=\$matches[1]&monthnum=\$matches[2]\";s:43:\"([0-9]{4})/feed/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=\$matches[1]&feed=\$matches[2]\";s:38:\"([0-9]{4})/(feed|rdf|rss|rss2|atom)/?$\";s:43:\"index.php?year=\$matches[1]&feed=\$matches[2]\";s:19:\"([0-9]{4})/embed/?$\";s:37:\"index.php?year=\$matches[1]&embed=true\";s:31:\"([0-9]{4})/page/?([0-9]{1,})/?$\";s:44:\"index.php?year=\$matches[1]&paged=\$matches[2]\";s:13:\"([0-9]{4})/?$\";s:26:\"index.php?year=\$matches[1]\";s:58:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=\$matches[1]\";s:68:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=\$matches[1]&tb=1\";s:88:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:83:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:83:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=\$matches[1]&cpage=\$matches[2]\";s:64:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=\$matches[1]&embed=true\";s:53:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/([^/]+)/embed/?$\";s:91:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&name=\$matches[4]&embed=true\";s:57:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/([^/]+)/trackback/?$\";s:85:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&name=\$matches[4]&tb=1\";s:77:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:97:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&name=\$matches[4]&feed=\$matches[5]\";s:72:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:97:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&name=\$matches[4]&feed=\$matches[5]\";s:65:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/([^/]+)/page/?([0-9]{1,})/?$\";s:98:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&name=\$matches[4]&paged=\$matches[5]\";s:72:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/([^/]+)/comment-page-([0-9]{1,})/?$\";s:98:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&name=\$matches[4]&cpage=\$matches[5]\";s:61:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/([^/]+)(?:/([0-9]+))?/?$\";s:97:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&name=\$matches[4]&page=\$matches[5]\";s:47:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/([^/]+)/?$\";s:32:\"index.php?attachment=\$matches[1]\";s:57:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=\$matches[1]&tb=1\";s:77:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:72:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:72:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=\$matches[1]&cpage=\$matches[2]\";s:53:\"[0-9]{4}/[0-9]{1,2}/[0-9]{1,2}/[^/]+/([^/]+)/embed/?$\";s:43:\"index.php?attachment=\$matches[1]&embed=true\";s:64:\"([0-9]{4})/([0-9]{1,2})/([0-9]{1,2})/comment-page-([0-9]{1,})/?$\";s:81:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&day=\$matches[3]&cpage=\$matches[4]\";s:51:\"([0-9]{4})/([0-9]{1,2})/comment-page-([0-9]{1,})/?$\";s:65:\"index.php?year=\$matches[1]&monthnum=\$matches[2]&cpage=\$matches[3]\";s:38:\"([0-9]{4})/comment-page-([0-9]{1,})/?$\";s:44:\"index.php?year=\$matches[1]&cpage=\$matches[2]\";s:27:\".?.+?/attachment/([^/]+)/?$\";s:32:\"index.php?attachment=\$matches[1]\";s:37:\".?.+?/attachment/([^/]+)/trackback/?$\";s:37:\"index.php?attachment=\$matches[1]&tb=1\";s:57:\".?.+?/attachment/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/(feed|rdf|rss|rss2|atom)/?$\";s:49:\"index.php?attachment=\$matches[1]&feed=\$matches[2]\";s:52:\".?.+?/attachment/([^/]+)/comment-page-([0-9]{1,})/?$\";s:50:\"index.php?attachment=\$matches[1]&cpage=\$matches[2]\";s:33:\".?.+?/attachment/([^/]+)/embed/?$\";s:43:\"index.php?attachment=\$matches[1]&embed=true\";s:16:\"(.?.+?)/embed/?$\";s:41:\"index.php?pagename=\$matches[1]&embed=true\";s:20:\"(.?.+?)/trackback/?$\";s:35:\"index.php?pagename=\$matches[1]&tb=1\";s:40:\"(.?.+?)/feed/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=\$matches[1]&feed=\$matches[2]\";s:35:\"(.?.+?)/(feed|rdf|rss|rss2|atom)/?$\";s:47:\"index.php?pagename=\$matches[1]&feed=\$matches[2]\";s:28:\"(.?.+?)/page/?([0-9]{1,})/?$\";s:48:\"index.php?pagename=\$matches[1]&paged=\$matches[2]\";s:35:\"(.?.+?)/comment-page-([0-9]{1,})/?$\";s:48:\"index.php?pagename=\$matches[1]&cpage=\$matches[2]\";s:24:\"(.?.+?)(?:/([0-9]+))?/?$\";s:47:\"index.php?pagename=\$matches[1]&page=\$matches[2]\";}', 'yes'),
					(30, 'hack_file', '0', 'yes'),
					(31, 'blog_charset', 'UTF-8', 'yes'),
					(32, 'moderation_keys', '', 'no'),
					(33, 'active_plugins', 'a:1:{i:0;s:49:\"sendgrid-email-delivery-simplified/wpsendgrid.php\";}', 'yes'),
					(34, 'category_base', '', 'yes'),
					(35, 'ping_sites', 'http://rpc.pingomatic.com/', 'yes'),
					(36, 'comment_max_links', '2', 'yes'),
					(37, 'gmt_offset', '', 'yes'),
					(38, 'default_email_category', '1', 'yes'),
					(39, 'recently_edited', '', 'no'),
					(40, 'template', 'lagenheter', 'yes'),
					(41, 'stylesheet', 'lagenheter', 'yes'),
					(42, 'comment_whitelist', '1', 'yes'),
					(43, 'blacklist_keys', '', 'no'),
					(44, 'comment_registration', '', 'yes'),
					(45, 'html_type', 'text/html', 'yes'),
					(46, 'use_trackback', '0', 'yes'),
					(47, 'default_role', 'subscriber', 'yes'),
					(48, 'db_version', '38590', 'yes'),
					(49, 'uploads_use_yearmonth_folders', '1', 'yes'),
					(50, 'upload_path', '{$upload_path}', 'yes'),
					(51, 'blog_public', '1', 'yes'),
					(52, 'default_link_category', '2', 'yes'),
					(53, 'show_on_front', 'page', 'yes'),
					(54, 'tag_base', '', 'yes'),
					(55, 'show_avatars', '1', 'yes'),
					(56, 'avatar_rating', 'G', 'yes'),
					(57, 'upload_url_path', '', 'yes'),
					(58, 'thumbnail_size_w', '150', 'yes'),
					(59, 'thumbnail_size_h', '150', 'yes'),
					(60, 'thumbnail_crop', '1', 'yes'),
					(61, 'medium_size_w', '300', 'yes'),
					(62, 'medium_size_h', '300', 'yes'),
					(63, 'avatar_default', 'mystery', 'yes'),
					(64, 'large_size_w', '1024', 'yes'),
					(65, 'large_size_h', '1024', 'yes'),
					(66, 'image_default_link_type', 'none', 'yes'),
					(67, 'image_default_size', '', 'yes'),
					(68, 'image_default_align', '', 'yes'),
					(69, 'close_comments_for_old_posts', '', 'yes'),
					(70, 'close_comments_days_old', '14', 'yes'),
					(71, 'thread_comments', '1', 'yes'),
					(72, 'thread_comments_depth', '5', 'yes'),
					(73, 'page_comments', '', 'yes'),
					(74, 'comments_per_page', '50', 'yes'),
					(75, 'default_comments_page', 'newest', 'yes'),
					(76, 'comment_order', 'asc', 'yes'),
					(77, 'sticky_posts', 'a:0:{}', 'yes'),
					(78, 'widget_categories', 'a:2:{i:2;a:4:{s:5:\"title\";s:0:\"\";s:5:\"count\";i:0;s:12:\"hierarchical\";i:0;s:8:\"dropdown\";i:0;}s:12:\"_multiwidget\";i:1;}', 'yes'),
					(79, 'widget_text', 'a:0:{}', 'yes'),
					(80, 'widget_rss', 'a:0:{}', 'yes'),
					(81, 'uninstall_plugins', 'a:0:{}', 'no'),
					(82, 'timezone_string', 'Europe/Stockholm', 'yes'),
					(83, 'page_for_posts', '22', 'yes'),
					(84, 'page_on_front', '8', 'yes'),
					(85, 'default_post_format', '0', 'yes'),
					(86, 'link_manager_enabled', '0', 'yes'),
					(87, 'finished_splitting_shared_terms', '1', 'yes'),
					(88, 'site_icon', '0', 'yes'),
					(89, 'medium_large_size_w', '768', 'yes'),
					(90, 'medium_large_size_h', '0', 'yes'),
					(91, 'wp_{$blogID}_user_roles', 'a:6:{s:13:\"administrator\";a:2:{s:4:\"name\";s:13:\"Administrator\";s:12:\"capabilities\";a:62:{s:13:\"switch_themes\";b:1;s:11:\"edit_themes\";b:1;s:16:\"activate_plugins\";b:1;s:12:\"edit_plugins\";b:1;s:10:\"edit_users\";b:1;s:10:\"edit_files\";b:1;s:14:\"manage_options\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:6:\"import\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:8:\"level_10\";b:1;s:7:\"level_9\";b:1;s:7:\"level_8\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;s:12:\"delete_users\";b:1;s:12:\"create_users\";b:1;s:17:\"unfiltered_upload\";b:1;s:14:\"edit_dashboard\";b:1;s:14:\"update_plugins\";b:1;s:14:\"delete_plugins\";b:1;s:15:\"install_plugins\";b:1;s:13:\"update_themes\";b:1;s:14:\"install_themes\";b:1;s:11:\"update_core\";b:1;s:10:\"list_users\";b:1;s:12:\"remove_users\";b:1;s:9:\"add_users\";b:1;s:13:\"promote_users\";b:1;s:18:\"edit_theme_options\";b:1;s:13:\"delete_themes\";b:1;s:6:\"export\";b:1;}}s:6:\"editor\";a:2:{s:4:\"name\";s:6:\"Editor\";s:12:\"capabilities\";a:34:{s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:4:\"read\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}s:6:\"author\";a:2:{s:4:\"name\";s:6:\"Author\";s:12:\"capabilities\";a:10:{s:12:\"upload_files\";b:1;s:10:\"edit_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;s:22:\"delete_published_posts\";b:1;}}s:11:\"contributor\";a:2:{s:4:\"name\";s:11:\"Contributor\";s:12:\"capabilities\";a:5:{s:10:\"edit_posts\";b:1;s:4:\"read\";b:1;s:7:\"level_1\";b:1;s:7:\"level_0\";b:1;s:12:\"delete_posts\";b:1;}}s:10:\"subscriber\";a:2:{s:4:\"name\";s:10:\"Subscriber\";s:12:\"capabilities\";a:2:{s:4:\"read\";b:1;s:7:\"level_0\";b:1;}}s:6:\"broker\";a:2:{s:4:\"name\";s:8:\"Mäklare\";s:12:\"capabilities\";a:41:{s:4:\"read\";b:1;s:16:\"manage_interests\";b:1;s:14:\"edit_apartment\";b:1;s:14:\"read_apartment\";b:1;s:15:\"edit_apartments\";b:1;s:22:\"edit_others_apartments\";b:1;s:23:\"read_private_apartments\";b:1;s:7:\"level_0\";b:1;s:21:\"edit_apartment_status\";b:1;s:17:\"moderate_comments\";b:1;s:17:\"manage_categories\";b:1;s:12:\"manage_links\";b:1;s:12:\"upload_files\";b:1;s:15:\"unfiltered_html\";b:1;s:10:\"edit_posts\";b:1;s:17:\"edit_others_posts\";b:1;s:20:\"edit_published_posts\";b:1;s:13:\"publish_posts\";b:1;s:10:\"edit_pages\";b:1;s:7:\"level_7\";b:1;s:7:\"level_6\";b:1;s:7:\"level_5\";b:1;s:7:\"level_4\";b:1;s:7:\"level_3\";b:1;s:7:\"level_2\";b:1;s:7:\"level_1\";b:1;s:17:\"edit_others_pages\";b:1;s:20:\"edit_published_pages\";b:1;s:13:\"publish_pages\";b:1;s:12:\"delete_pages\";b:1;s:19:\"delete_others_pages\";b:1;s:22:\"delete_published_pages\";b:1;s:12:\"delete_posts\";b:1;s:19:\"delete_others_posts\";b:1;s:22:\"delete_published_posts\";b:1;s:20:\"delete_private_posts\";b:1;s:18:\"edit_private_posts\";b:1;s:18:\"read_private_posts\";b:1;s:20:\"delete_private_pages\";b:1;s:18:\"edit_private_pages\";b:1;s:18:\"read_private_pages\";b:1;}}}', 'yes'),
					(92, 'widget_search', 'a:2:{i:2;a:1:{s:5:\"title\";s:0:\"\";}s:12:\"_multiwidget\";i:1;}', 'yes'),
					(93, 'widget_recent-posts', 'a:2:{i:2;a:2:{s:5:\"title\";s:0:\"\";s:6:\"number\";i:5;}s:12:\"_multiwidget\";i:1;}', 'yes'),
					(94, 'widget_recent-comments', 'a:2:{i:2;a:2:{s:5:\"title\";s:0:\"\";s:6:\"number\";i:5;}s:12:\"_multiwidget\";i:1;}', 'yes'),
					(95, 'widget_archives', 'a:2:{i:2;a:3:{s:5:\"title\";s:0:\"\";s:5:\"count\";i:0;s:8:\"dropdown\";i:0;}s:12:\"_multiwidget\";i:1;}', 'yes'),
					(96, 'widget_meta', 'a:2:{i:2;a:1:{s:5:\"title\";s:0:\"\";}s:12:\"_multiwidget\";i:1;}', 'yes'),
					(97, 'sidebars_widgets', 'a:2:{s:19:\"wp_inactive_widgets\";a:6:{i:0;s:8:\"search-2\";i:1;s:14:\"recent-posts-2\";i:2;s:17:\"recent-comments-2\";i:3;s:10:\"archives-2\";i:4;s:12:\"categories-2\";i:5;s:6:\"meta-2\";}s:13:\"array_version\";i:3;}', 'yes'),
					(98, 'WPLANG', 'sv_SE', 'yes'),
					(99, 'allowedthemes', 'a:1:{s:10:\"lagenheter\";b:1;}', 'yes'),
					(100, 'CF7DBPlugin_NoSaveFields', '/.*wpcf7.*/,_wpnonce', 'yes'),
					(101, 'CF7DBPlugin__version', '2.10.24', 'yes'),
					(102, 'CF7DBPlugin__installed', '1', 'yes'),
					(103, 'CF7DBPlugin_IntegrateWithCF7', 'true', 'yes'),
					(104, 'CF7DBPlugin_GenerateSubmitTimeInCF7Email', 'false', 'yes'),
					(105, 'CF7DBPlugin_IntegrateWithFSCF', 'true', 'yes'),
					(106, 'CF7DBPlugin_IntegrateWithJetPackContactForm', 'true', 'yes'),
					(107, 'CF7DBPlugin_IntegrateWithGravityForms', 'true', 'yes'),
					(108, 'CF7DBPlugin_IntegrateWithFormidableForms', 'true', 'yes'),
					(109, 'CF7DBPlugin_IntegrateWithWrContactForms', 'true', 'yes'),
					(110, 'CF7DBPlugin_IntegrateWithQuform', 'true', 'yes'),
					(111, 'CF7DBPlugin_IntegrateWithNinjaForms', 'true', 'yes'),
					(112, 'CF7DBPlugin_IntegrateWithCalderaForms', 'true', 'yes'),
					(113, 'CF7DBPlugin_IntegrateWithEnfoldThemForms', 'true', 'yes'),
					(114, 'CF7DBPlugin_IntegrateWithCFormsII', 'true', 'yes'),
					(115, 'CF7DBPlugin_IntegrateWithFormCraft', 'true', 'yes'),
					(116, 'CF7DBPlugin_IntegrateWithVerySimpleContactForm', 'true', 'yes'),
					(117, 'CF7DBPlugin_IntegrateWithFMS', 'true', 'yes'),
					(118, 'widget_pages', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(119, 'widget_calendar', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(120, 'widget_media_audio', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(121, 'widget_media_image', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(122, 'widget_media_gallery', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(123, 'widget_media_video', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(124, 'widget_tag_cloud', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(125, 'widget_nav_menu', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(126, 'widget_custom_html', 'a:1:{s:12:\"_multiwidget\";i:1;}', 'yes'),
					(127, 'cron', 'a:3:{i:1512138391;a:2:{s:19:\"wp_scheduled_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}s:25:\"delete_expired_transients\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}i:1512144396;a:1:{s:30:\"wp_scheduled_auto_draft_delete\";a:1:{s:32:\"40cd750bba9870f18aada2478b24840a\";a:3:{s:8:\"schedule\";s:5:\"daily\";s:4:\"args\";a:0:{}s:8:\"interval\";i:86400;}}}s:7:\"version\";i:2;}', 'yes'),
					(128, 'CF7DBPlugin_HideAdminPanelFromNonAdmins', 'false', 'yes'),
					(129, 'wpcf7', 'a:2:{s:7:\"version\";s:5:\"4.9.1\";s:13:\"bulk_validate\";a:4:{s:9:\"timestamp\";d:1512056866;s:7:\"version\";s:5:\"4.9.1\";s:11:\"count_valid\";i:0;s:13:\"count_invalid\";i:0;}}', 'yes'),
					(137, 'post_count', '0', 'yes'),
					(138, 'theme_mods_twentyseventeen', 'a:1:{s:16:\"sidebars_widgets\";a:2:{s:4:\"time\";i:1512053118;s:4:\"data\";a:4:{s:19:\"wp_inactive_widgets\";a:0:{}s:9:\"sidebar-1\";a:6:{i:0;s:8:\"search-2\";i:1;s:14:\"recent-posts-2\";i:2;s:17:\"recent-comments-2\";i:3;s:10:\"archives-2\";i:4;s:12:\"categories-2\";i:5;s:6:\"meta-2\";}s:9:\"sidebar-2\";a:0:{}s:9:\"sidebar-3\";a:0:{}}}}', 'yes'),
					(139, 'current_theme', 'Hökerum Bygg lägenhetsportal', 'yes'),
					(140, 'theme_mods_lagenheter', 'a:2:{i:0;b:0;s:18:\"nav_menu_locations\";a:0:{}}', 'yes'),
					(141, 'theme_switched', '', 'yes'),
					(142, '_transient_timeout_plugin_slugs', '1512146809', 'no'),
					(143, '_transient_plugin_slugs', 'a:9:{i:0;s:30:\"advanced-custom-fields/acf.php\";i:1;s:33:\"cms-page-order/cms-page-order.php\";i:2;s:36:\"contact-form-7/wp-contact-form-7.php\";i:3;s:58:\"contact-form-7-to-database-extension/contact-form-7-db.php\";i:4;s:35:\"generate-wordpress-entities/gwe.php\";i:5;s:39:\"mce-table-buttons/mce_table_buttons.php\";i:6;s:49:\"sendgrid-email-delivery-simplified/wpsendgrid.php\";i:7;s:41:\"wordpress-importer/wordpress-importer.php\";i:8;s:46:\"wordpress-mu-domain-mapping/domain_mapping.php\";}', 'no'),
					(144, 'recently_activated', 'a:0:{}', 'yes'),
					(145, 'new_admin_email', 'lotten@ipmulricehamn.se', 'yes'),
					(148, 'CF7DBPlugin_UseDataTablesJS', 'true', 'yes'),
					(149, 'CF7DBPlugin_Donated', 'false', 'yes'),
					(151, 'fresh_site', '0', 'yes'),
					(152, 'CF7DBPlugin_IntegrateWithCF7SavePageTitle', 'false', 'yes'),
					(153, 'CF7DBPlugin_IntegrateWithCF7SavePageUrl', 'false', 'yes'),
					(154, 'CF7DBPlugin_SaveCookieData', 'false', 'yes'),
					(155, 'CF7DBPlugin_HorizontalScroll', 'true', 'yes'),
					(156, 'CF7DBPlugin_MaxRows', '100', 'yes'),
					(157, 'CF7DBPlugin_SubmitDateTimeFormat', 'Y-m-d H:i:s P', 'yes'),
					(158, 'CF7DBPlugin_ShowQuery', 'false', 'yes'),
					(159, 'CF7DBPlugin_CanChangeSubmitData', 'Administrator', 'yes'),
					(160, 'CF7DBPlugin_CanSeeSubmitData', 'Anyone', 'yes'),
					(161, 'CF7DBPlugin_CanSeeSubmitDataViaShortcode', 'Anyone', 'yes'),
					(162, 'duplicate_post_types_enabled', 'a:3:{i:0;s:4:\"post\";i:1;s:4:\"page\";i:2;s:5:\"event\";}', 'yes');";
		$result = $wpdb->query($sql);

		// Add posts and meta
		$sql = "INSERT INTO `wp_{$blogID}_posts` (`ID`, `post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
				VALUES
					(3, 1, '2017-11-30 15:27:44', '0000-00-00 00:00:00', '', 'Automatiskt utkast', '', 'auto-draft', 'open', 'open', '', '', '', '', '2017-11-30 15:27:44', '0000-00-00 00:00:00', '', 0, '{$domain}/?p=3', 0, 'post', '', 0),
					(6, 1, '2017-11-30 17:06:59', '2017-11-30 16:06:59', '<p style=\"text-align: center;\"><strong><a href=\"https://www.{$host}/bokning/\" target=\"_parent\">Klicka här för att boka nu</a></strong></p>', 'Bokningslänk', '', 'publish', 'closed', 'closed', '', 'bokningslank', '', '', '2017-11-30 17:06:59', '2017-11-30 16:06:59', '', 0, '{$domain}/?page_id=6', 0, 'page', '', 0),
					(7, 1, '2017-11-30 17:06:59', '2017-11-30 16:06:59', '<p style=\"text-align: center;\"><strong><a href=\"https://www.{$host}/bokning/\" target=\"_parent\">Klicka här för att boka nu</a></strong></p>', 'Bokningslänk', '', 'inherit', 'closed', 'closed', '', '6-revision-v1', '', '', '2017-11-30 17:06:59', '2017-11-30 16:06:59', '', 6, '{$domain}/2017/11/30/6-revision-v1/', 0, 'revision', '', 0),
					(8, 1, '2017-11-30 17:08:25', '2017-11-30 16:08:25', '<h1>Lägenheterna</h1>\r\nHitta en lägenhet och prisklass som passar dig. I {$blogname} finns allt från mysiga tvåor – till rymliga fyror. Välj storlek och planlösning. Ser något intressant ut, klicka på den för mer information!\r\n\r\n<em>* I månadsavgiften ingår fastighetsskötsel, ränta, vatten, värme och sophämtning. Månadsavgifterna är preliminära, smärre förändringar kan ske. Avgift för hushållsel, tv, telefoni och bredband tillkommer. </em>', 'Lägenheterna', '', 'publish', 'closed', 'closed', '', 'lagenheterna', '', '', '2017-11-30 17:08:25', '2017-11-30 16:08:25', '', 0, '{$domain}/?page_id=8', 0, 'page', '', 0),
					(9, 1, '2017-11-30 17:08:25', '2017-11-30 16:08:25', '<h1>Lägenheterna</h1>\r\nHitta en lägenhet och prisklass som passar dig. I {$blogname} finns allt från mysiga tvåor – till rymliga fyror. Välj storlek och planlösning. Ser något intressant ut, klicka på den för mer information!\r\n\r\n<em>* I månadsavgiften ingår fastighetsskötsel, ränta, vatten, värme och sophämtning. Månadsavgifterna är preliminära, smärre förändringar kan ske. Avgift för hushållsel, tv, telefoni och bredband tillkommer. </em>', 'Lägenheterna', '', 'inherit', 'closed', 'closed', '', '8-revision-v1', '', '', '2017-11-30 17:08:25', '2017-11-30 16:08:25', '', 8, '{$domain}/2017/11/30/8-revision-v1/', 0, 'revision', '', 0),
					(10, 1, '2017-11-30 17:20:16', '2017-11-30 16:20:16', '[response]\r\n\r\n<label>Namn*\r\n    [text* your-name] </label>\r\n\r\n<label>Telefonnummer*\r\n    [text* your-phone] </label>\r\n\r\n<label>Postnummer\r\n    [text* your-postnummer] </label>\r\n\r\n<label>E-postadress*\r\n    [email* your-email] </label>\r\n\r\n<label>Lägenhet*\r\n    [apartments your-apartment] </label>\r\n\r\n<label>Övrigt\r\n    [textarea your-message] </label>\r\n\r\n[acceptance consent] Jag samtycker till att Hökerum Bygg och mäklare för detta projekt sparar mina uppgifter för framtida uppföljning. För avregistrering kontakta <a href=\"mailto:personuppgift@hokerumbygg.se\">personuppgift@hokerumbygg.se</a>. Läs mer om hur vi hanterar personuppgifter här <a href=\"https://www.hokerumbygg.se/personuppgifter\">www.hokerumbygg.se/personuppgifter</a>[/acceptance]\r\n\r\n[submit Skicka in]\n1\nTestsajt intresseanmälan\nTestsajt <noreply@hokerumbygg.se>\nlotten@hokerumbygg.se\n<h1>Intresseanmälan</h1>\r\n<p>Följande person har visat intresse för lägenhet i projekt <strong>Testsajt</strong>.</p>\r\n<p>\r\n	<strong>Namn:</strong> [your-name]<br />\r\n	<strong>Telefon:</strong> [your-phone]<br />\r\n	<strong>E-post:</strong> [your-email]<br />\r\n	<strong>Lägenhet:</strong> [your-apartment]\r\n</p>\r\n\r\n<p>[accept-contact]</p>\r\n\r\n<h2>Övriga kommentarer</h2>\r\n[your-message]\nReply-To: [your-email]\n\n1\n\n\nTestsajt\nTestsajt <noreply@hokerumbygg.se>\n[your-email]\nMeddelande:\r\n[your-message]\r\n\r\n-- \r\nEpost-meddelandet skickades från ett kontaktformulär på Testsajt (http://www.hokerumbygg.se/testsajt)\nReply-To: lotten@ipmulricehamn.se\n\n\n\nHej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\nHej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\nVänligen fyll i alla obligatoriska fält.\nEtt fel inträffade när meddelandet skulle skickas. Var god försök senare.\nDu måste godkänna villkoren innan du skickar meddelandet.\nFältet är obligatoriskt.\nFältet är för långt\nFältet är för kort.\nDatum-formatet är fel.\nDatumet är tidigare än tillåtet\nDatumet är senare än tillåtet\nEtt okänt fel inträffade när filen laddades upp\nDu får inte ladda upp den här typen av filer\nFilen är för stor\nEtt fel inträffade när filen skulle laddas upp.\nTalformatet är ogiltigt.\nTalet är mindre än minsta tillåtna.\nTalet är större än det högsta tillåtna.\nSvaret på quizen är fel.\nKoden du angav är felaktig.\nE-postadressen är ogiltig.\nURL:en är ogiltig\nTelefonnumret är ogiltigt.', 'Intresseanmälan', '', 'publish', 'closed', 'closed', '', 'intresseanmalan', '', '', '2017-11-30 17:58:39', '2017-11-30 16:58:39', '', 0, '{$domain}/?post_type=wpcf7_contact_form&#038;p=10', 0, 'wpcf7_contact_form', '', 0),
					(11, 1, '2017-11-30 17:23:20', '2017-11-30 16:23:20', '[response]\r\n\r\n<label> Ditt namn*\r\n    [text* your-name] </label>\r\n\r\n<label> Ditt telefonnummer*\r\n    [text* your-phone] </label>\r\n\r\n<label> Din e-postadress*\r\n    [email* your-email] </label>\r\n\r\n<label> Alternativ 1*\r\n    [text* your-option1] </label>\r\n\r\n<label> Alternativ 2\r\n    [text your-option2] </label>\r\n\r\n<label> Alternativ 3\r\n    [text your-option3] </label>\r\n\r\n<label> Övrigt\r\n    [textarea your-message] </label>\r\n\r\n[acceptance consent] Jag samtycker till att Hökerum Bygg och mäklare för detta projekt sparar mina uppgifter för framtida uppföljning. För avregistrering kontakta <a href=\"mailto:personuppgift@hokerumbygg.se\">personuppgift@hokerumbygg.se</a>. Läs mer om hur vi hanterar personuppgifter här <a href=\"https://www.hokerumbygg.se/personuppgifter\">www.hokerumbygg.se/personuppgifter</a>[/acceptance]\r\n\r\n[submit \"Skicka\"]\n1\nTestsajt\nTestsajt <noreply@hokerumbygg.se>\nlotten@hokerumbygg.se\nNamn: [your-name]<br />\r\nTelefon: [your-phone]<br />\r\nE-post: [your-email]<br />\r\nAlt. 1: [your-option1]<br />\r\nAlt. 2: [your-option2]<br />\r\nAlt. 3: [your-option3]<br />\r\n<br />\r\nMeddelande<br />\r\n[your-message]\nReply-To: [your-email]\n\n1\n\n1\nTestsajt\nTestsajt <noreply@hokerumbygg.se>\n[your-name] <[your-email]>\nHej och tack för din anmälan!<br />\r\n<br />\r\nVi kommer att ringa runt i turordning med start kl XX:XX [veckodag] den XX <månad> för att boka tid för avtalsskrivning. Det är viktigt att du är tillgänglig på det telefonnumret som du angett vid anmälan. Vi kommer att försöka nå dig två gånger innan vi går vidare i turordningen. Om intresset är stort kan det innebära att vi inte hinner ringa alla under torsdagen utan fortsätter att ringa vidare efter helgen.<br />\r\n<br /><br />\r\nMed vänlig hälsning<br />\r\n<Avsändare>\nReply-To: lotten@hokerumbygg.se\n\n1\n\nHej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\nHej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\nVänligen fyll i alla obligatoriska fält\nEtt fel inträffade när meddelandet skulle skickas. Var god försök senare.\nDu måste godkänna villkoren innan du skickar meddelandet.\nFältet är obligatoriskt.\nFältet är för långt\nFältet är för kort.\nDatum-formatet är fel.\nDatumet är tidigare än tillåtet\nDatumet är senare än tillåtet\nEtt okänt fel inträffade när filen laddades upp\nDu får inte ladda upp den här typen av filer\nFilen är för stor\nEtt fel inträffade när filen skulle laddas upp.\nTalformatet är ogiltigt.\nTalet är mindre än minsta tillåtna.\nTalet är större än det högsta tillåtna.\nSvaret på quizen är fel.\nKoden du angav är felaktig.\nE-postadressen är ogiltig.\nURL:en är ogiltig\nTelefonnumret är ogiltigt.', 'Bokningsformulär', '', 'publish', 'closed', 'closed', '', 'bokningsformular', '', '', '2017-11-30 17:58:29', '2017-11-30 16:58:29', '', 0, '{$domain}/?post_type=wpcf7_contact_form&#038;p=11', 0, 'wpcf7_contact_form', '', 0),
					(12, 1, '2017-11-30 17:24:39', '2017-11-30 16:24:39', '<h1>Anmäl ditt intresse</h1>\r\nI de tomma fälten nedan fyller du i dina kontaktuppgifter och önskemål om vilken lägenhet du helst vill boka. Från och med kl 11.00 torsdagen den 16 november kommer mäklarna kontakta er för att boka in tid för avtalsskrivning. Viktigt att ha telefonen nära till hands så de kan få tag på er. Om ni inte svarar efter två försök så ringer de vidare till den som står som nästa i turordningen.\r\n<h3>Anmäl ditt intresse</h3>\r\n[contact-form-7 id=\"11\" title=\"Bokningsformulär\"]\r\n\r\n* = Måste fyllas i', 'Bokningssida', '', 'publish', 'closed', 'closed', '', 'bokningssida', '', '', '2017-11-30 17:24:39', '2017-11-30 16:24:39', '', 0, '{$domain}/?page_id=12', 0, 'page', '', 0),
					(13, 1, '2017-11-30 17:24:39', '2017-11-30 16:24:39', '<h1>Anmäl ditt intresse</h1>\r\nI de tomma fälten nedan fyller du i dina kontaktuppgifter och önskemål om vilken lägenhet du helst vill boka. Från och med kl 11.00 torsdagen den 16 november kommer mäklarna kontakta er för att boka in tid för avtalsskrivning. Viktigt att ha telefonen nära till hands så de kan få tag på er. Om ni inte svarar efter två försök så ringer de vidare till den som står som nästa i turordningen.\r\n<h3>Anmäl ditt intresse</h3>\r\n[contact-form-7 id=\"11\" title=\"Bokningsformulär\"]\r\n\r\n* = Måste fyllas i', 'Bokningssida', '', 'inherit', 'closed', 'closed', '', '12-revision-v1', '', '', '2017-11-30 17:24:39', '2017-11-30 16:24:39', '', 12, '{$domain}/2017/11/30/12-revision-v1/', 0, 'revision', '', 0),
					(14, 1, '2017-11-30 17:25:08', '2017-11-30 16:25:08', '<h1>Intresseanmälan</h1>\r\nLåter det intressant? Fyll i dina uppgifter så kontaktar vi dig!\r\n\r\n[contact-form-7 id=\"10\" title=\"Intresseanmälan\"]', 'Intresseanmälan', '', 'publish', 'closed', 'closed', '', 'intresseanmalan', '', '', '2017-11-30 17:25:08', '2017-11-30 16:25:08', '', 0, '{$domain}/?page_id=14', 0, 'page', '', 0),
					(15, 1, '2017-11-30 17:25:08', '2017-11-30 16:25:08', '<h1>Intresseanmälan</h1>\r\nLåter det intressant? Fyll i dina uppgifter så kontaktar vi dig!\r\n\r\n[contact-form-7 id=\"10\" title=\"Intresseanmälan\"]', 'Intresseanmälan', '', 'inherit', 'closed', 'closed', '', '14-revision-v1', '', '', '2017-11-30 17:25:08', '2017-11-30 16:25:08', '', 14, '{$domain}/2017/11/30/14-revision-v1/', 0, 'revision', '', 0),
					(16, 1, '2018-11-19 14:50:14', '2018-11-19 13:50:14', '', 'Visningar', '', 'publish', 'closed', 'closed', '', 'visningar', '', '', '2018-11-19 14:50:14', '2018-11-19 13:50:14', '', 0, '{$domain}/?page_id=16', 0, 'page', '', 0),
					(17, 1, '2018-11-19 14:50:14', '2018-11-19 13:50:14', '', 'Visningar', '', 'inherit', 'closed', 'closed', '', '16-revision-v1', '', '', '2018-11-19 14:50:14', '2018-11-19 13:50:14', '', 16, '{$domain}/2018/11/19/16-revision-v1/', 0, 'revision', '', 0),
					(18, 1, '2018-11-19 14:50:40', '2018-11-19 13:50:40', '', 'Nästa visning', '', 'publish', 'closed', 'closed', '', 'nasta-visning', '', '', '2018-11-19 14:50:40', '2018-11-19 13:50:40', '', 0, '{$domain}/testsajten/?page_id=18', 0, 'page', '', 0),
					(19, 1, '2018-11-19 14:50:40', '2018-11-19 13:50:40', '', 'Nästa visning', '', 'inherit', 'closed', 'closed', '', '18-revision-v1', '', '', '2018-11-19 14:50:40', '2018-11-19 13:50:40', '', 18, '{$domain}/testsajten/2018/11/19/18-revision-v1/', 0, 'revision', '', 0),
					(20, 1, '2018-11-19 14:53:52', '2018-11-19 13:53:52', '<h2>Anmälan</h2>\r\n\r\n[response]\r\n\r\n<label>Namn*\r\n    [text* your-name] </label>\r\n\r\n<label>Telefonnummer\r\n    [text your-phone] </label>\r\n\r\n<label>E-postadress*\r\n    [email* your-email] </label>\r\n\r\n<label>Övrigt\r\n    [textarea your-message] </label>\r\n\r\n[event your-event]\r\n\r\n[acceptance consent] Jag samtycker till att Hökerum Bygg och mäklare för detta projekt sparar mina uppgifter för framtida uppföljning. För avregistrering kontakta <a href=\"mailto:personuppgift@hokerumbygg.se\">personuppgift@hokerumbygg.se</a>. Läs mer om hur vi hanterar personuppgifter här <a href=\"https://www.hokerumbygg.se/personuppgifter\">www.hokerumbygg.se/personuppgifter</a>[/acceptance]\r\n\r\n[submit Skicka in]\n1\n{$blogname} anmälan\n{$blogname} <noreply@hokerumbygg.se>\nlotten@ipmulricehamn.se\n<h1>anmälan</h1>\r\n<p>Följande person har visat intresse för lägenhet i projekt <strong>{$blogname}</strong>.</p>\r\n<p>\r\n	<strong>Namn:</strong> [your-name]<br />\r\n	<strong>Telefon:</strong> [your-phone]<br />\r\n	<strong>E-post:</strong> [your-email]<br />\r\n	<strong>Event:</strong> [your-event]\r\n</p>\r\n\r\n<p>[consent]</p>\r\n\r\n<h2>Övriga kommentarer</h2>\r\n[your-message]\nReply-To: [your-email]\n\n1\n\n\nTestsajten \"[your-subject]\"\n{$blogname} <wordpress@hokerumbygg.se>\n[your-email]\nMeddelande:\r\n[your-message]\r\n\r\n-- \r\nEpost-meddelandet skickades från ett kontaktformulär på {$blogname} (http://www.hokerumbygg.se/testsajten)\nReply-To: lotten@ipmulricehamn.se\n\n\n\nTack för din anmälan!\nTack för din anmälan!\nVänligen fyll i alla obligatoriska fält.\nEtt fel inträffade när meddelandet skulle skickas. Var god försök senare.\nDu måste godkänna villkoren innan du skickar meddelandet.\nFältet är obligatoriskt.\nFältet är för långt.\nFältet är för kort.\nDatum-formatet är fel.\nDatumet är före den tidigaste tillåtna.\nDatumet är efter det senast tillåtna.\nDet var ett okänt fel när filen skulle laddas upp.\nDu saknar behörighet att ladda upp filer av denna typ.\nFilen är för stor.\nEtt fel inträffade när filen skulle laddas upp.\nTalformatet är ogiltigt.\nTalet är mindre än minsta tillåtna.\nTalet är större än det högsta tillåtna.\nSvaret på quizen är fel.\nKoden du angav är felaktig.\nE-postadressen är ogiltig.\nURL:en är ogiltig.\nTelefonnumret är ogiltigt.', 'Anmälan till event', '', 'publish', 'closed', 'closed', '', 'anmalan-till-event', '', '', '2018-11-19 14:55:19', '2018-11-19 13:55:19', '', 0, '{$domain}/?post_type=wpcf7_contact_form&#038;p=20', 0, 'wpcf7_contact_form', '', 0),
					(22, 1, '2019-01-16 14:31:21', '2019-01-16 13:31:21', '', 'Nyheter', '', 'publish', 'closed', 'closed', '', 'nyheter', '', '', '2019-01-16 14:31:21', '2019-01-16 13:31:21', '', 0, 'http://local.hokerumbygg.se/michael/?page_id=22', 0, 'page', '', 0),
	(23, 1, '2019-01-16 14:31:21', '2019-01-16 13:31:21', '', 'Nyheter', '', 'inherit', 'closed', 'closed', '', '22-revision-v1', '', '', '2019-01-16 14:31:21', '2019-01-16 13:31:21', '', 22, 'http://local.hokerumbygg.se/michael/2019/01/16/22-revision-v1/', 0, 'revision', '', 0);";
		$result = $wpdb->query($sql);
		$sql = "INSERT INTO `wp_{$blogID}_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`)
				VALUES
					(9, 6, '_edit_lock', '1512057878:1'),
					(10, 6, '_edit_last', '1'),
					(11, 6, '_wp_page_template', 'page-bokningslank.php'),
					(12, 8, '_edit_lock', '1512057965:1'),
					(13, 8, '_edit_last', '1'),
					(14, 8, '_wp_page_template', 'index.php'),
					(15, 10, '_form', '[response]\n\n<label>Namn*\n    [text* your-name] </label>\n\n<label>Telefonnummer\n    [text your-phone] </label>\n\n<label>Postnummer\n    [text* your-postnummer] </label>\n\n<label>E-postadress*\n    [email* your-email] </label>\n\n<label>Lägenhet*\n    [apartments your-apartment] </label>\n\n<label>Övrigt\n    [textarea your-message] </label>\n\n[acceptance consent] Jag samtycker till att Hökerum Bygg och mäklare för detta projekt sparar mina uppgifter för framtida uppföljning. För avregistrering kontakta <a href=\"mailto:personuppgift@hokerumbygg.se\">personuppgift@hokerumbygg.se</a>. Läs mer om hur vi hanterar personuppgifter här <a href=\"https://www.hokerumbygg.se/personuppgifter\">www.hokerumbygg.se/personuppgifter</a>[/acceptance]\n\n[submit Skicka in]'),
					(16, 10, '_mail', '{$mail_settings}'),
					(17, 10, '_mail_2', '{$mail_settings_2}'),
					(18, 10, '_messages', 'a:23:{s:12:\"mail_sent_ok\";s:71:\"Hej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\";s:12:\"mail_sent_ng\";s:71:\"Hej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\";s:16:\"validation_error\";s:42:\"Vänligen fyll i alla obligatoriska fält.\";s:4:\"spam\";s:77:\"Ett fel inträffade när meddelandet skulle skickas. Var god försök senare.\";s:12:\"accept_terms\";s:59:\"Du måste godkänna villkoren innan du skickar meddelandet.\";s:16:\"invalid_required\";s:26:\"Fältet är obligatoriskt.\";s:16:\"invalid_too_long\";s:23:\"Fältet är för långt\";s:17:\"invalid_too_short\";s:22:\"Fältet är för kort.\";s:12:\"invalid_date\";s:23:\"Datum-formatet är fel.\";s:14:\"date_too_early\";s:34:\"Datumet är tidigare än tillåtet\";s:13:\"date_too_late\";s:32:\"Datumet är senare än tillåtet\";s:13:\"upload_failed\";s:50:\"Ett okänt fel inträffade när filen laddades upp\";s:24:\"upload_file_type_invalid\";s:46:\"Du får inte ladda upp den här typen av filer\";s:21:\"upload_file_too_large\";s:19:\"Filen är för stor\";s:23:\"upload_failed_php_error\";s:49:\"Ett fel inträffade när filen skulle laddas upp.\";s:14:\"invalid_number\";s:25:\"Talformatet är ogiltigt.\";s:16:\"number_too_small\";s:38:\"Talet är mindre än minsta tillåtna.\";s:16:\"number_too_large\";s:44:\"Talet är större än det högsta tillåtna.\";s:23:\"quiz_answer_not_correct\";s:26:\"Svaret på quizen är fel.\";s:17:\"captcha_not_match\";s:28:\"Koden du angav är felaktig.\";s:13:\"invalid_email\";s:27:\"E-postadressen är ogiltig.\";s:11:\"invalid_url\";s:18:\"URL:en är ogiltig\";s:11:\"invalid_tel\";s:27:\"Telefonnumret är ogiltigt.\";}'),
					(19, 10, '_additional_settings', ''),
					(20, 10, '_locale', 'sv_SE'),
					(22, 11, '_form', '[response]\n\n<label> Ditt namn*\n    [text* your-name] </label>\n\n<label> Ditt telefonnummer*\n    [text* your-phone] </label>\n\n<label> Din e-postadress*\n    [email* your-email] </label>\n\n<label> Alternativ 1*\n    [text* your-option1] </label>\n\n<label> Alternativ 2\n    [text your-option2] </label>\n\n<label> Alternativ 3\n    [text your-option3] </label>\n\n<label> Övrigt\n    [textarea your-message] </label>\n\n[acceptance consent] Jag samtycker till att Hökerum Bygg och mäklare för detta projekt sparar mina uppgifter för framtida uppföljning. För avregistrering kontakta <a href=\"mailto:personuppgift@hokerumbygg.se\">personuppgift@hokerumbygg.se</a>. Läs mer om hur vi hanterar personuppgifter här <a href=\"https://www.hokerumbygg.se/personuppgifter\">www.hokerumbygg.se/personuppgifter</a>[/acceptance]\n\n[submit \"Skicka\"]'),
					(23, 11, '_mail', '{$mail2_settings}'),
					(24, 11, '_mail_2', '{$mail2_settings_2}'),
					(25, 11, '_messages', 'a:23:{s:12:\"mail_sent_ok\";s:71:\"Hej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\";s:12:\"mail_sent_ng\";s:71:\"Hej, vi har sparat dina uppgifter och behandlar ditt ärende inom kort.\";s:16:\"validation_error\";s:42:\"Vänligen fyll i alla obligatoriska fält.\";s:4:\"spam\";s:77:\"Ett fel inträffade när meddelandet skulle skickas. Var god försök senare.\";s:12:\"accept_terms\";s:59:\"Du måste godkänna villkoren innan du skickar meddelandet.\";s:16:\"invalid_required\";s:26:\"Fältet är obligatoriskt.\";s:16:\"invalid_too_long\";s:23:\"Fältet är för långt\";s:17:\"invalid_too_short\";s:22:\"Fältet är för kort.\";s:12:\"invalid_date\";s:23:\"Datum-formatet är fel.\";s:14:\"date_too_early\";s:34:\"Datumet är tidigare än tillåtet\";s:13:\"date_too_late\";s:32:\"Datumet är senare än tillåtet\";s:13:\"upload_failed\";s:50:\"Ett okänt fel inträffade när filen laddades upp\";s:24:\"upload_file_type_invalid\";s:46:\"Du får inte ladda upp den här typen av filer\";s:21:\"upload_file_too_large\";s:19:\"Filen är för stor\";s:23:\"upload_failed_php_error\";s:49:\"Ett fel inträffade när filen skulle laddas upp.\";s:14:\"invalid_number\";s:25:\"Talformatet är ogiltigt.\";s:16:\"number_too_small\";s:38:\"Talet är mindre än minsta tillåtna.\";s:16:\"number_too_large\";s:44:\"Talet är större än det högsta tillåtna.\";s:23:\"quiz_answer_not_correct\";s:26:\"Svaret på quizen är fel.\";s:17:\"captcha_not_match\";s:28:\"Koden du angav är felaktig.\";s:13:\"invalid_email\";s:27:\"E-postadressen är ogiltig.\";s:11:\"invalid_url\";s:18:\"URL:en är ogiltig\";s:11:\"invalid_tel\";s:27:\"Telefonnumret är ogiltigt.\";}'),
					(26, 11, '_additional_settings', ''),
					(27, 11, '_locale', 'sv_SE'),
					(29, 12, '_edit_lock', '1512062006:1'),
					(30, 12, '_edit_last', '1'),
					(31, 12, '_wp_page_template', 'page-boka.php'),
					(32, 14, '_edit_lock', '1512060981:1'),
					(33, 14, '_edit_last', '1'),
					(34, 14, '_wp_page_template', 'default'),
					(49, 11, '_config_errors', 'a:2:{s:11:\"mail.sender\";a:1:{i:0;a:2:{s:4:\"code\";i:103;s:4:\"args\";a:3:{s:7:\"message\";s:0:\"\";s:6:\"params\";a:0:{}s:4:\"link\";s:70:\"https://contactform7.com/configuration-errors/email-not-in-site-domain\";}}}s:13:\"mail_2.sender\";a:1:{i:0;a:2:{s:4:\"code\";i:103;s:4:\"args\";a:3:{s:7:\"message\";s:0:\"\";s:6:\"params\";a:0:{}s:4:\"link\";s:70:\"https://contactform7.com/configuration-errors/email-not-in-site-domain\";}}}}'),
					(50, 10, '_config_errors', 'a:1:{s:11:\"mail.sender\";a:1:{i:0;a:2:{s:4:\"code\";i:103;s:4:\"args\";a:3:{s:7:\"message\";s:0:\"\";s:6:\"params\";a:0:{}s:4:\"link\";s:70:\"https://contactform7.com/configuration-errors/email-not-in-site-domain\";}}}}'),
					(51, 16, '_edit_lock', '1542635275:1'),
					(52, 16, '_edit_last', '1'),
					(53, 16, '_wp_page_template', 'page-visningar.php'),
					(54, 16, 'no_of_events', ''),
					(55, 16, '_no_of_events', 'field_5bd9bcfa5e330'),
					(56, 16, 'other_events_title', 'Fler visningar'),
					(57, 16, '_other_events_title', 'field_5be5587791081'),
					(58, 17, 'no_of_events', ''),
					(59, 17, '_no_of_events', 'field_5bd9bcfa5e330'),
					(60, 17, 'other_events_title', 'Fler visningar'),
					(61, 17, '_other_events_title', 'field_5be5587791081'),
					(62, 18, '_edit_lock', '1542635306:1'),
					(63, 18, '_edit_last', '1'),
					(64, 18, '_wp_page_template', 'page-nasta-event.php'),
					(65, 18, 'no_events_text', 'Inga kommande visningar'),
					(66, 18, '_no_events_text', 'field_5bec487773d0d'),
					(67, 18, 'center_text', '1'),
					(68, 18, '_center_text', 'field_5bec48a373d0e'),
					(69, 19, 'no_events_text', 'Inga kommande visningar'),
					(70, 19, '_no_events_text', 'field_5bec487773d0d'),
					(71, 19, 'center_text', '0'),
					(72, 19, '_center_text', 'field_5bec48a373d0e'),
					(73, 20, '_form', '<h2>Anmälan</h2>\n\n[response]\n\n<label>Namn*\n    [text* your-name] </label>\n\n<label>Telefonnummer\n    [text your-phone] </label>\n\n<label>E-postadress*\n    [email* your-email] </label>\n\n<label>Övrigt\n    [textarea your-message] </label>\n\n[event your-event]\n\n[acceptance consent] Jag samtycker till att Hökerum Bygg och mäklare för detta projekt sparar mina uppgifter för framtida uppföljning. För avregistrering kontakta <a href=\"mailto:personuppgift@hokerumbygg.se\">personuppgift@hokerumbygg.se</a>. Läs mer om hur vi hanterar personuppgifter här <a href=\"https://www.hokerumbygg.se/personuppgifter\">www.hokerumbygg.se/personuppgifter</a>[/acceptance]\n\n[submit Skicka in]'),
					(74, 20, '_mail', '{$mail3_settings}'),
					(75, 20, '_mail_2', '{$mail3_settings_2}'),
					(76, 20, '_messages', 'a:23:{s:12:\"mail_sent_ok\";s:23:\"Tack för din anmälan!\";s:12:\"mail_sent_ng\";s:23:\"Tack för din anmälan!\";s:16:\"validation_error\";s:42:\"Vänligen fyll i alla obligatoriska fält.\";s:4:\"spam\";s:77:\"Ett fel inträffade när meddelandet skulle skickas. Var god försök senare.\";s:12:\"accept_terms\";s:59:\"Du måste godkänna villkoren innan du skickar meddelandet.\";s:16:\"invalid_required\";s:26:\"Fältet är obligatoriskt.\";s:16:\"invalid_too_long\";s:24:\"Fältet är för långt.\";s:17:\"invalid_too_short\";s:22:\"Fältet är för kort.\";s:12:\"invalid_date\";s:23:\"Datum-formatet är fel.\";s:14:\"date_too_early\";s:42:\"Datumet är före den tidigaste tillåtna.\";s:13:\"date_too_late\";s:39:\"Datumet är efter det senast tillåtna.\";s:13:\"upload_failed\";s:52:\"Det var ett okänt fel när filen skulle laddas upp.\";s:24:\"upload_file_type_invalid\";s:55:\"Du saknar behörighet att ladda upp filer av denna typ.\";s:21:\"upload_file_too_large\";s:20:\"Filen är för stor.\";s:23:\"upload_failed_php_error\";s:49:\"Ett fel inträffade när filen skulle laddas upp.\";s:14:\"invalid_number\";s:25:\"Talformatet är ogiltigt.\";s:16:\"number_too_small\";s:38:\"Talet är mindre än minsta tillåtna.\";s:16:\"number_too_large\";s:44:\"Talet är större än det högsta tillåtna.\";s:23:\"quiz_answer_not_correct\";s:26:\"Svaret på quizen är fel.\";s:17:\"captcha_not_match\";s:28:\"Koden du angav är felaktig.\";s:13:\"invalid_email\";s:27:\"E-postadressen är ogiltig.\";s:11:\"invalid_url\";s:19:\"URL:en är ogiltig.\";s:11:\"invalid_tel\";s:27:\"Telefonnumret är ogiltigt.\";}'),
					(77, 20, '_additional_settings', ''),
					(78, 20, '_locale', 'sv_SE'),
					(80, 22, '_edit_last', '1'),
					(81, 22, '_wp_page_template', 'default'),
					(82, 22, '_edit_lock', '1547645343:1')";
		$result = $wpdb->query($sql);

		// Update default category to news
		$sql = "UPDATE `wp_{$blogID}_terms` t
				SET t.name = 'Nyheter', t.slug = 'nyheter'";
		$result = $wpdb->query($sql);
		
		// Add that installation has been done
		$sql = "INSERT INTO hb_installed (`blog_id`, `created`)
				VALUES ($blogID, NOW())";
		$result = $wpdb->query($sql);
		
		// Redirect to 
		header("Location: {$redirectURL}&success=true");
		exit;
	
	}

	// Remove countdown data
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

			if (strtolower(trim($row[0])) == 'namn')
				continue;
		
			$meta = array();

			$meta['nr'] = trim($row[0]);
			$meta['beskrivning'] = trim($row[1]);
			$meta['hus'] = trim($row[2]);
            $meta['vaning'] = trim($row[3]);
			$meta['rok'] = trim(str_replace('rok', '', $row[4]));
			$meta['yta'] = trim(str_replace('kvm', '', $row[5]));
			$meta['insats'] = preg_replace('/[^\d]/', '', trim($row[6]));
			$meta['ny_insats'] = preg_replace('/[^\d]/', '', trim($row[7]));
			$meta['manadsavgift'] = preg_replace('/[^\d]/', '', trim($row[8]));
			$meta['balkong'] = trim(str_replace('kvm', '', $row[9]));
			$meta['status'] = !empty(trim($row[11])) ? trim($row[11]) : 'Ledig';
			
			$apartments[] = $meta;
		
		}
		
		fclose($fh);
		
		// Enter information in database
		foreach ($apartments as $meta) {

			date_default_timezone_set('GMT');
			$creation_date = date('Y-m-d H:i:s', strtotime('-4 hours'));
			
			$sql = "INSERT INTO `wp_{$wpdb->blogid}_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
VALUES
	(1, '{$creation_date}', '{$creation_date}', '{$meta['beskrivning']}', '{$meta['nr']}', '', 'publish', 'closed', 'closed', '', '{$meta['nr']}', '', '', '{$creation_date}', '{$creation_date}', '', 0, 0, 'lagenhet', '', 0)";
			$wpdb->query($sql);
			
			$id = $wpdb->insert_id;

			$sql = "INSERT INTO `wp_{$wpdb->blogid}_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
VALUES
	(1, '{$creation_date}', '{$creation_date}', '{$meta['beskrivning']}', '{$meta['nr']}', '', 'inherit', 'closed', 'closed', '', '{$id}-revision-v1', '', '', '{$creation_date}', '{$creation_date}', '', {$id}, 0, 'revision', '', 0)";

			$wpdb->query($sql);
	
			$sql = "UPDATE wp_{$wpdb->blogid}_posts
					SET guid = '{$url}?post_type=lagenhet&p={$id}'
					WHERE ID = {$id}";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-status', '{$meta['status']}')";
			$wpdb->query($sql);

            $sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-floor', '{$meta['vaning']}')";
            $wpdb->query($sql);

            $sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-house', '{$meta['hus']}')";
            $wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-rooms', '{$meta['rok']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-size', '{$meta['yta']}')";
			$wpdb->query($sql);

			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-deposit', '{$meta['insats']}')";
			$wpdb->query($sql);

			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-deposit-sale', '{$meta['ny_insats']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-fee', '{$meta['manadsavgift']}')";
			$wpdb->query($sql);
			
			$sql = "INSERT INTO wp_{$wpdb->blogid}_postmeta (post_id, meta_key, meta_value)
								VALUES ({$id}, 'apartment-balcony', '{$meta['balkong']}')";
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

			wp_save_post_revision($id);
		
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

	$stages = intval(get_option('general-stages'));
	if (!$stages) {
		$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
			FROM wp_{$wpdb->blogid}_postmeta
	    	WHERE meta_key = 'apartment-stage'";
		$stages = $wpdb->get_results($sql);

		$stages = sizeof($stages);
	}

	// Create apartment info storage arrays
	for ($i=1; $i<=$stages; $i++)
		$metaInfo[$i] = array();

	// Get apartments from database
	$metas = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');

	// Sort apartments into array
	while ($metas->have_posts()) {

		$metas->the_post();

		$stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
		$stage = (!$stage || empty($stage)) ? 1 : $stage;

		$changed = isset($last_updated[$post->ID]) ? $last_updated[$post->ID] : $post->post_date;

		if (strtotime($changed) <= strtotime('2017-01-01'))
			$changed = '-';

		$meta = array(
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

		$metaInfo[$stage][] = $meta;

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
		$spreadsheet->getActiveSheet()->fromArray($metaInfo[$i+1], null, 'A2');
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

function options_page() {

	$title = get_bloginfo('name');

	if (current_user_can('manage_categories')) {

		if (current_user_can('manage_options')) {
			add_menu_page( $title, $title, 'manage_categories', 'hb-project-general', 'project_options_general' );
			add_submenu_page( 'hb-project-general', 'Allmänt', 'Allmänt', 'manage_options', 'hb-project-general', 'project_options_general' );
			add_submenu_page( 'hb-project-general', 'Lägenhetslista', 'Lägenhetslista', 'manage_options', 'hb-project-aptlist', 'project_options_aptlist' );
			add_submenu_page( 'hb-project-general', 'Räntekalkylator', 'Räntekalkylator', 'manage_options', 'hb-project-interest-calculator', 'project_options_interest_calculator' );
			add_submenu_page( 'hb-project-general', 'Nedräkning', 'Nedräkning', 'manage_options', 'hb-project-countdown', 'project_options_countdown' );
			add_submenu_page( 'hb-project-general', 'Försäljningslogg', 'Försäljningslogg', 'manage_categories', 'hb-project-saleslog', 'project_options_saleslog' );
			add_submenu_page( 'hb-project-general', 'Importera lägenheter', 'Importera lägenheter', 'manage_options', 'hb-project-import', 'project_options_import' );
			add_submenu_page( 'hb-project-general', 'Uppdatera lägenheter', 'Uppdatera lägenheter', 'manage_options', 'hb-project-update', 'project_options_update_apts' );
			add_submenu_page( 'hb-project-general', 'Ladda upp bilder', 'Ladda upp bilder', 'manage_options', 'hb-project-images', 'project_options_images' );
			add_submenu_page( 'hb-project-general', 'Initiering', 'Initiering', 'manage_options', 'hb-project-init', 'project_options_init' );
			add_submenu_page( 'hb-project-general', 'Beskär bilder', null, 'manage_options', 'hb-project-images-crop', 'project_options_images_crop' );
		} else {
			add_menu_page( 'Försäljningslogg', 'Försäljningslogg', 'manage_categories', 'hb-project-general', 'project_options_saleslog' );
			add_submenu_page( 'hb-project-general', 'Försäljningslogg', 'Försäljningslogg', 'manage_categories', 'hb-project-general', 'project_options_saleslog' );
		}

	}
	
	add_action( 'admin_init', 'register_project_info' );

}

function register_project_info() {

	register_setting( 'project-general', 'general-project-nr' );
	register_setting( 'project-general', 'general-google-analytics' );
	register_setting( 'project-general', 'general-background-color' );
	register_setting( 'project-general', 'general-stages' );
	register_setting( 'project-general', 'general-show-discount' );

	register_setting( 'project-interest-calculator', 'interest-rate-qty' );
	register_setting( 'project-interest-calculator', 'interest-rate-values' );
	register_setting( 'project-interest-calculator', 'interest-rate-desc' );

	register_setting( 'project-apartment-list', 'general-apt-show-list' );
	register_setting( 'project-apartment-list', 'apt-list-view' );
	register_setting( 'project-apartment-list', 'apt-list-status' );
	register_setting( 'project-apartment-list', 'apt-list-rooms' );
	register_setting( 'project-apartment-list', 'apt-list-deposit-min' );
	register_setting( 'project-apartment-list', 'apt-list-deposit-max' );
	register_setting( 'project-apartment-list', 'apt-list-size-min' );
	register_setting( 'project-apartment-list', 'apt-list-size-max' );
	register_setting( 'project-apartment-list', 'apt-list-floor-min' );
	register_setting( 'project-apartment-list', 'apt-list-floor-max' );

	register_setting( 'project-countdown', 'countdown-year' );
	register_setting( 'project-countdown', 'countdown-month' );
	register_setting( 'project-countdown', 'countdown-day' );
	register_setting( 'project-countdown', 'countdown-hour' );
	register_setting( 'project-countdown', 'countdown-minute' );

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

	return $url;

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
						
function replace_mail($matches) {

	return '<span class="decode-email" data-mail="'.base64_encode($matches[1]).'"></span>';
	
};

// Define path constant
$sql = "SELECT path
		FROM wp_blogs
		WHERE blog_id = {$wpdb->blogid}";
define('HB_SITEPATH', $wpdb->get_var($sql));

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
	$imagePrefix = "/assets/lagenheter/images/thumb.php?src=/wp-content/blogs.dir/" . $wpdb->blogid . "/user/";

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

function custom_add_form_tag_apartments() {
	wpcf7_add_form_tag( 'event', 'custom_event_form_tag_handler' );
	wpcf7_add_form_tag( 'apartments', 'custom_apartments_form_tag_handler' );
}

function custom_event_form_tag_handler( $tag ) {

	global $post;

	$args = [
		'post_type' => 'event',
		'p' => $post->ID
	];
	$event = new WP_Query($args);

	if ($event->post_count) {

		$event->the_post();

		$date = date('j/n', strtotime(get_field('start_date')));
		
		ob_start();
		
		?>
		<input type="hidden" name="<?php echo $tag->options[0]; ?>" value="<?php echo $date; ?> - <?php echo get_the_title(); ?>">
		<?php
		
		$html = ob_get_clean();
		
		return $html;

	}

	return false;

}

function custom_apartments_form_tag_handler( $tag ) {

	global $post;

	$aid = (isset($_GET['aid'])) ? intval($_GET['aid']) : 0;

	ob_start();
	?>
	<select class="wpcf7-select" name="<?php echo $tag->options[0]; ?>" id="interest-apt">
		<option value="Generell intresseanmälan">Generell intresseanmälan</option>
		<?php
		$metas = new WP_Query('post_type=lagenhet&orderby=menu_order&order=ASC&posts_per_page=-1');

		while ($metas->have_posts()): $metas->the_post();

			$status = get_post_meta($post->ID, 'apartment-status', true);

			if ($status != 'Såld'):
				$rooms = get_post_meta($post->ID, 'apartment-rooms', true);
				$size = get_post_meta($post->ID, 'apartment-size', true);
				$deposit = get_post_meta($post->ID, 'apartment-deposit', true);
				$deposit_sale = get_post_meta($post->ID, 'apartment-deposit-sale', true);
				$floor = get_post_meta($post->ID, 'apartment-floor', true);

				$deposit = ($deposit_sale) ? number_format($deposit_sale, 0, ' ', ' ') : number_format($deposit, 0, ' ', ' ');
				?>
				<option value="<?php the_title(); ?>"<?php if ($post->ID == $aid): ?> selected="selected"<?php endif; ?>><?php the_title(); ?> (<?php echo $rooms; ?>:a, vån. <?php echo $floor; ?>, <?php echo $size; ?> kvm, <?php echo $deposit; ?> kr)</option>
			<?php endif; endwhile; ?>
	</select>
	<?php
	$html = ob_get_clean();

	return $html;

}

function friendly_name($str) {

	$clean = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
	$clean = preg_replace("/[^a-zA-Z0-9\/_| -]/", '', $clean);
	$clean = strtolower(trim($clean, '-'));
	$clean = preg_replace("/[\/_| -]+/", '-', $clean);

	return $clean;

}

function add_hb_styles() {

	wp_enqueue_style('hokerum-bygg', get_template_directory_uri() . '/css/hb.css');

}

function hb_insert_scripts() {

	wp_deregister_script('jquery');
	wp_register_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js', null, '3.3.1', true);

}

add_action('wp_ajax_hb_event_ics', 'hb_download_event_ics');
add_action('wp_ajax_nopriv_hb_event_ics', 'hb_download_event_ics');

function hb_download_event_ics() {

	if (!isset($_REQUEST['cid']))
		die();

	$args = [
		'post_type' => 'event',
		'p' => intval($_REQUEST['cid'])
	];
	$event = new WP_Query($args);

	if (!$event->post_count)
		exit;

	$event->the_post();

	if (get_post_type() != 'event')
		die();

	$id = get_the_ID();
	$title = get_the_title();

	$address = [];

	if ($part = get_field('street_address'))
		$address[] = $part;

	if ($part = get_field('postal_code'))
		$address[] = $part;

	if ($part = get_field('city'))
		$address[] = $part;

	$address = implode('\, ', $address);

	$dtstamp = date('Ymd\THis\Z');

	$start_date = get_field('start_date');
	$end_date = get_field('end_date');

	$start_timestamp = date('Ymd\THis', strtotime($start_date));
	$end_timestamp = ($end_date) ? date('Ymd\THis', strtotime($end_date)) : date('Ymd\THis', strtotime($start_date)+3600);

	$content = <<<CALSTART
BEGIN:VCALENDAR
VERSION:2.0
PRODID:Hökerum Bygg
X-WR-CALNAME:Hökerum Bygg
CALSCALE:GREGORIAN
BEGIN:VTIMEZONE
TZID:Europe/Stockholm
TZURL:http://tzurl.org/zoneinfo-outlook/Europe/Stockholm
X-LIC-LOCATION:Europe/Stockholm
BEGIN:DAYLIGHT
TZOFFSETFROM:+0100
TZOFFSETTO:+0200
TZNAME:CEST
DTSTART:19700329T020000
RRULE:FREQ=YEARLY;BYMONTH=3;BYDAY=-1SU
END:DAYLIGHT
BEGIN:STANDARD
TZOFFSETFROM:+0200
TZOFFSETTO:+0100
TZNAME:CET
DTSTART:19701025T030000
RRULE:FREQ=YEARLY;BYMONTH=10;BYDAY=-1SU
END:STANDARD
END:VTIMEZONE
BEGIN:VEVENT
DTSTAMP:{$dtstamp}
UID:{$dtstamp}-{$id}@hokerumbygg.se
DTSTART;TZID="Europe/Stockholm":{$start_timestamp}
DTEND;TZID="Europe/Stockholm":{$end_timestamp}
SUMMARY:{$title}
LOCATION:{$address}
END:VEVENT
END:VCALENDAR
CALSTART;

	header("Content-Type: text/calendar");
	header("Content-Disposition: attachment;filename=hokerum-event.ics");
	echo $content;

	exit;

}

add_filter( 'excerpt_length', 'shorten_the_excerpt' );
function shorten_the_excerpt($content) {

	return 30;

}

add_theme_support('post-thumbnails');

add_action( 'init', 'receive_form_posts' );
add_action( 'init', 'register_my_menus' );
add_action( 'init', 'register_post_types' );
add_action( 'wp_enqueue_scripts', 'hb_insert_scripts', 11);
add_action( 'admin_init', 'add_hb_styles' );
add_action( 'admin_menu', 'options_page' );
add_action( 'save_post', 'save_meta_box' );
add_action( 'admin_post_hb_generate_aptstatus_excel', 'hb_generate_aptstatus_excel' );
add_action( 'wpcf7_init', 'custom_add_form_tag_apartments' );

add_action( 'wp_ajax_crop_process_image', 'hb_crop_process_image' );
add_action( 'wp_ajax_connect_apt_images', 'hb_connect_apt_images' );
add_action( 'admin_post_crop_pdf_images', 'hb_crop_pdf_images' );

add_action( 'wp_footer', function() { wp_deregister_script( 'wp-embed' ); } );

add_filter( 'wp_title', 'change_wp_title' );
add_filter( 'cmspo_post_types', 'change_order_post_types' );
add_filter( 'cmspo_page_label', 'change_order_title' );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
