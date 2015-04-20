<?php 
if (isset($_GET['sid'])) {
	require 'page-lagenheter-rum.php';
	
	return false;
}

global $wpdb;

// Get apartment list setting, basically decide what status an apartment
// can have and still be shown
$apt_list_setting = get_option('general-apt-show-status') ? get_option('general-apt-show-status') : 'all';

// Get apartments from database
switch ($apt_list_setting) {

	case 'all':
		$apts = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');
		break;
		
	case 'free-booked';
		$args = array(
			'post_type' => 'lagenhet',
			'orderby' => 'title',
			'order' => 'asc',
			'posts_per_page' => -1,
			'meta_key' => 'apartment-status',
			'meta_compare' => 'IN',
			'meta_value' => 'Ledig,Bokad'
		);
		$apts = new WP_Query($args);
		break;

}


// Get the unique apartment layouts (rooms)				
$sql = "SELECT meta_value
    	FROM wp_{$wpdb->blogid}_postmeta
    	WHERE meta_key = 'apartment-rooms'
    	GROUP BY meta_value
    	ORDER BY meta_value";
$roomVariants = $wpdb->get_results($sql);

// Figure out how many of them has planning images category
$planningCats = array();
while ($apts->have_posts()) {

	$apts->the_post();
	
	// Get room count
	$roomCount = get_post_meta($post->ID, 'apartment-rooms', true);
	
	// Figure out if they belong to any planning image category
	$cat = wp_get_post_terms($post->ID, 'planlosning');
	
	if (sizeof($cat) > 0) {
		$planningCats[$roomCount]['catInfo'][$cat[0]->term_id]['desc'] = $cat[0]->description;
		$planningCats[$roomCount]['catInfo'][$cat[0]->term_id]['apts'][] = get_the_title();
		$planningCats[$roomCount]['aptInfo'][] = array(
			'floor' => get_post_meta($post->ID, 'apartment-floor', true),
			'size' => get_post_meta($post->ID, 'apartment-size', true),
			'deposit' => get_post_meta($post->ID, 'apartment-deposit', true),
			'fee' => get_post_meta($post->ID, 'apartment-fee', true),
			'house' => get_post_meta($post->ID, 'apartment-house', true),
			'status' => get_post_meta($post->ID, 'apartment-status', true)
		);
	}

}

// Fix data in each apartment room size category
foreach ($planningCats as &$roomCountCat) {

	$catMaxMin = array(
		'floorMin' => 9999999999,
		'floorMax' => 0,
		'sizeMin' => 9999999999,
		'sizeMax' => 0,
		'depositMin' => 9999999999,
		'depositMax' => 0,
		'feeMin' => 9999999999,
		'feeMax' => 0,
		'floorTotal' => array(),
		'houseTotal' => array(),
		'aptFreeCount' => 0
	);
	
	foreach ($roomCountCat['catInfo'] as &$cat) {
	 
		$aptInfo = explode("\n", $cat['desc']);
		foreach ($aptInfo as &$info)
		    $info = explode(': ', $info);
		unset($info);
		
		$tmpInfo = array();
		foreach ($aptInfo as $info)
		    $tmpInfo[$info[0]] = $info[1];
		    
		$aptInfo = $tmpInfo;
		
		$cat['desc'] = $aptInfo;
	 
	}
	unset($cat);
	
	foreach ($roomCountCat['aptInfo'] as $apt) {
	
		if ($apt['floor'] < $catMaxMin['floorMin']) $catMaxMin['floorMin'] = $apt['floor'];
		if ($apt['floor'] > $catMaxMin['floorMax']) $catMaxMin['floorMax'] = $apt['floor'];
		$catMaxMin['floorTotal'][] = $apt['floor'];
	
		if ($apt['size'] < $catMaxMin['sizeMin']) $catMaxMin['sizeMin'] = $apt['size'];
		if ($apt['size'] > $catMaxMin['sizeMax']) $catMaxMin['sizeMax'] = $apt['size'];
	
		if ($apt['deposit'] < $catMaxMin['depositMin']) $catMaxMin['depositMin'] = $apt['deposit'];
		if ($apt['deposit'] > $catMaxMin['depositMax']) $catMaxMin['depositMax'] = $apt['deposit'];
	
		if ($apt['fee'] < $catMaxMin['feeMin']) $catMaxMin['feeMin'] = $apt['fee'];
		if ($apt['fee'] > $catMaxMin['feeMax']) $catMaxMin['feeMax'] = $apt['fee'];
		
		if ($apt['status'] == 'Ledig')
			$catMaxMin['aptFreeCount']++;
		
		$catMaxMin['houseTotal'][] = $apt['house'];
	
	}
	sort($catMaxMin['floorTotal']);
	
	$roomCountCat['maxMin'] = $catMaxMin;
	
}
unset($roomCountCat);
ksort($planningCats);

get_header(); ?>

	<section class="page-header"></section>

	<?php wp_nav_menu(array( 'theme_location' => 'submenu', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	
	<section class="page-content">
	
		<?php the_post(); the_content(); ?>
		
		<?php 
		
		?>
		
		<section class="apartment-list">
		
			<p>
				<?php foreach ($roomVariants as $row): ?>
				<span class="filter"><input type="checkbox" class="filter-rooms" data-rooms="<?php echo str_replace('.', '-', $row->meta_value); ?>" /> <?php echo $row->meta_value; ?>:or</span>
				<?php endforeach; ?>
				<input type="checkbox" class="filter-all" checked="checked" /> Visa alla<br />
			
			</p>
			
			<p>
				<input type="checkbox" class="filter-status" /> Visa endast lediga lägenheter
			</p>
	
			<table>
			
				<thead>
					<tr>
						<th class="first">Nr</th>
						<th>
						<?php if ($wpdb->blogid == '22'): ?> Entré <?php else: ?> Hus <?php endif; ?>
						</th>
						<th><div class="device-desktop device-tablet">Våning</div><div class="device-phone">Vån.</div></th>
						<th>Rum</th>
						<th><div class="device-desktop device-tablet">Storlek <small>(m<sup>2</sup>)</small></div><div class="device-phone">Storlek</div></th>
						<th class="right">Insats</th>
						<th class="right">Mån. avgift*</th>
						<th>Balkong <small>(m<sup>2</sup>)</small></th>
						<th class="last">Status</th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php 
					$odd=true; 
					while ($apts->have_posts()): 
					$apts->the_post(); 
					
					$aptStatus = get_post_meta($post->ID, 'apartment-status', true);
					$rooms = get_post_meta($post->ID, 'apartment-rooms', true);
					$aptDeposit = number_format(intval(get_post_meta($post->ID, 'apartment-deposit', true)), 0, ',', ' ');
					?>
					<tr class="<?php if ($odd): ?>odd<?php else: ?>even<?php endif; ?> rooms-<?php echo str_replace('.', '-', $rooms); ?> status-<?php echo mb_strtolower($aptStatus); ?>" data-url="<?php echo get_permalink(); ?>">
						<td><?php the_title(); ?></td>
						<td align="center"><?php echo get_post_meta($post->ID, 'apartment-house', true); ?></td>
						<td align="center"><?php echo get_post_meta($post->ID, 'apartment-floor', true); ?></td>
						<td align="center"><?php echo $rooms; ?></td>
						<td align="center"><?php echo get_post_meta($post->ID, 'apartment-size', true); ?></td>
						<td align="right"><span title="<?php echo get_post_meta($post->ID, 'apartment-deposit', true); ?>"></span><div class="device-tablet device-desktop"><?php echo $aptDeposit; ?> kr</div><div class="device-phone"><?php echo substr($aptDeposit, 0, -4); ?> tkr</div></td>
						<td align="right"><span title="<?php echo get_post_meta($post->ID, 'apartment-fee', true); ?>"></span><?php echo number_format(intval(get_post_meta($post->ID, 'apartment-fee', true)), 0, ',', ' '); ?> kr</td>
						<td align="center"><?php echo get_post_meta($post->ID, 'apartment-balcony', true); ?></td>
						<td align="center" class="status-<?php echo mb_strtolower($aptStatus); ?>"><?php echo $aptStatus; ?></td>
					</tr>
					<?php $odd=!$odd; endwhile; ?>
				
				</tbody>
			
			</table>
		
		</section>
		
		<br />
		
		<section class="apartment-groups clearfix">
		
			<h4>Bläddra bland lägenheter</h4>
			
			<?php $counter=1; foreach ($planningCats as $rooms => $roomSize): ?>
			
			<section class="apartment-group<?php if ($counter%2 == 0): ?> right<?php endif; ?>" data-url="<?php bloginfo('wpurl'); ?>/lagenheter/?sid=<?php echo $rooms; ?>">
			
				<h3>Alla <?php echo $rooms; ?>:or</h3>
				
				<section class="images">
				
					<p><strong>Lägenheter:</strong> <span><?php list($firstKey) = array_keys($roomSize['catInfo']); echo implode(', ', $roomSize['catInfo'][$firstKey]['apts']); ?></span></p>
					
					<div class="apt-layouts">
					
						<div class="swiper-wrapper">
						
							<?php foreach ($roomSize['catInfo'] as $cat): ?>
							<div class="swiper-slide layout-slide">
								<a href="<?php bloginfo('wpurl'); ?>/lagenheter/?sid=<?php echo $rooms; ?>">
								<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($cat['desc']['Planlösning']); ?>&w=360&h=250&zc=2" alt="Planlösning" data-apts="<?php echo implode(', ', $cat['apts']); ?>" />
								</a>
							</div>
							<?php endforeach; ?>
						
						</div>
					
					</div>
					
				</section>
				
				<section class="info">
				
					<p>
						<strong>Finns i följande hus: </strong><?php echo implode(', ', array_unique($roomSize['maxMin']['houseTotal'])); ?> <br />
						<strong>Våning: </strong><?php echo implode(', ', array_unique($roomSize['maxMin']['floorTotal'])); ?> <br />
						<strong>Storlek: </strong><?php if ($roomSize['maxMin']['sizeMin'] != $roomSize['maxMin']['sizeMax']): ?> <?php echo $roomSize['maxMin']['sizeMin']; ?> - <?php echo $roomSize['maxMin']['sizeMax']; ?> <?php else: ?> <?php echo $roomSize['maxMin']['sizeMin']; ?> <?php endif; ?> m<sup>2</sup> <br />
						<strong>Insats: </strong><?php if ($roomSize['maxMin']['depositMin'] != $roomSize['maxMin']['depositMax']): ?> <?php echo number_format(intval($roomSize['maxMin']['depositMin']), 0, ',', ' '); ?> - <?php echo number_format(intval($roomSize['maxMin']['depositMax']), 0, ',', ' '); ?> <?php else: ?> <?php echo number_format(intval($roomSize['maxMin']['depositMin']), 0, ',', ' '); ?> <?php endif; ?> kr<br />
						<strong>Mån.avgift: </strong><?php if ($roomSize['maxMin']['feeMin'] != $roomSize['maxMin']['feeMax']): ?> <?php echo number_format(intval($roomSize['maxMin']['feeMin']), 0, ',', ' '); ?> - <?php echo number_format(intval($roomSize['maxMin']['feeMax']), 0, ',', ' '); ?> <?php else: ?> <?php echo number_format(intval($roomSize['maxMin']['feeMin']), 0, ',', ' '); ?> <?php endif; ?> kr <br />
						<strong>Lediga lägenheter: </strong><?php echo $roomSize['maxMin']['aptFreeCount']; ?> av <?php echo sizeof($roomSize['aptInfo']); ?>
 					</p>
				
				</section>
			
			</section>
			
			<?php $counter++; endforeach; ?>
		
		</section>
	
	</section>

<?php get_footer(); ?>