<?php
if (isset($_GET['sid'])) {
	require 'page-lagenheter-rum.php';
	
	return false;
}

global $wpdb;

$stages = intval(get_option('factbox-stages'));
if (!$stages) {
	$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
			FROM wp_{$wpdb->blogid}_postmeta
	    	WHERE meta_key = 'apartment-stage'";
	$stages = $wpdb->get_results($sql);
	
	$stages = sizeof($stages);
}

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
		
		// Find out how many apartments there are in total for every stage
		$totalAptCount = array();
		if ($stages < 2) {
			$query = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');
			$totalAptCount[0] = $query->found_posts;
		} else {
			
			// Prepopulate count array
			for ($i=0; $i<$stages; $i++)
				$totalAptCount[$i] = 0;
			
			// Populate count array with real values	
			$query = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');
			while ($query->have_posts()) {
			
				$query->the_post();
				$stage = get_post_meta($post->ID, 'apartment-stage', true);
				$stage = (!$stage || empty($stage)) ? 1 : $stage;
				
				$totalAptCount[($stage-1)]++;
			
			}
			
		}
		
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
// Also use this loop to figure out how many apartments are free for each stage
$planningCats = array();
$stagesInfo = array();

// Initialize array
for ($i=1; $i<=$stages; $i++) {
	
	$stagesInfo[$i]['free'] = 0;
	$stagesInfo[$i]['occupied'] = 0;
	
}

$roomVariants = array();
while ($apts->have_posts()) {

	$apts->the_post();
	
	// Get room count
	$roomCount = get_post_meta($post->ID, 'apartment-rooms', true);
	
	// Get stage
	$stage = get_post_meta($post->ID, 'apartment-stage', true);
	$stage = (!$stage || empty($stage)) ? 1 : $stage;
	
	// Store room count for stage
	if (!isset($roomVariants[$stage]) || !in_array($roomCount, $roomVariants[$stage]))
		$roomVariants[$stage][] = $roomCount;
	sort($roomVariants[$stage]);
	
	// Get apartment status
	$status = get_post_meta($post->ID, 'apartment-status', true);
	
	// Store status information
	if ($status == 'Ledig')
		$stagesInfo[$stage]['free']++;
	else
		$stagesInfo[$stage]['occupied']++;
	
	// Figure out if they belong to any planning image category
	$cat = wp_get_post_terms($post->ID, 'planlosning');
	
	if (sizeof($cat) > 0) {
		$planningCats[$roomCount]['catInfo'][$cat[0]->term_id]['desc'] = $cat[0]->description;
		$planningCats[$roomCount]['aptInfo'][$cat[0]->term_id][] = array(
			'name' => get_the_title(),
			'floor' => get_post_meta($post->ID, 'apartment-floor', true),
			'size' => get_post_meta($post->ID, 'apartment-size', true),
			'deposit' => get_post_meta($post->ID, 'apartment-deposit', true),
			'fee' => get_post_meta($post->ID, 'apartment-fee', true),
			'house' => get_post_meta($post->ID, 'apartment-house', true),
			'status' => $status,
			'plan' => $cat[0]->term_id
		);
	}

}

// Fix data in each apartment room size category
foreach ($planningCats as &$roomCountCat) {
	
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
	
	foreach ($roomCountCat['aptInfo'] as $plan => $apartments) {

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
			'aptFreeCount' => 0,
			'apartments' => array()
		);
	
		foreach ($apartments as $apt) {
	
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
				
			$catMaxMin['apartments'][] = $apt['name'];
			
			$catMaxMin['houseTotal'][] = $apt['house'];
		
		}
	
		sort($catMaxMin['floorTotal']);
		
		$roomCountCat['maxMin'][$plan] = $catMaxMin;
		
	}
	
}
unset($roomCountCat);
ksort($planningCats);

get_header(); ?>

	<section class="page-header"></section>

	<?php wp_nav_menu(array( 'theme_location' => 'submenu', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	
	<section class="page-content">
	
		<?php the_post(); the_content(); ?>
		
		<?php for ($i=1; $i<=$stages; $i++): ?>
		
		    <?php if ($stages>1): ?>
		    <h3>Etapp <?php echo $i; ?></h3>
		    <?php endif; ?>
		    
		    <?php if ($apt_list_setting == 'all'): ?>
		    <p>
		    	Antal lägenheter: <?php echo $stagesInfo[$i]['free'] + $stagesInfo[$i]['occupied']; ?><br />
		    	Lediga lägenheter: <?php echo $stagesInfo[$i]['free']; ?>
		    </p>
		    <?php else: ?>
		    <p>
		    	Antal lägenheter: <?php echo $totalAptCount[($i-1)]; ?><br />
		    	Lediga lägenheter: <?php echo $stagesInfo[$i]['free']; ?>
		    </p>
		    <?php endif; ?>
		
		<?php endfor; ?>
		
		<?php for ($i=1; $i<=$stages; $i++): ?>
		
		<section class="apartment-list">
		
			<?php if ($stages > 1): ?>
				<?php if ($apt_list_setting == 'all'): ?>
				<h5>Lägenheter i etapp <?php echo $i; ?></h5>
				<?php else: ?>
				<h5>Lediga lägenheter i etapp <?php echo $i; ?></h5>
				<?php endif; ?>
			<?php endif; ?>
			
			<?php if ($stagesInfo[$i]['free'] === 0): ?>
			
			<p>Det finns inga lediga lägenheter i den här etappen.</p>
			
			<?php else: ?>
		
			<p>
				<?php foreach ($roomVariants[$i] as $rooms): ?>
				<span class="filter"><input type="checkbox" class="filter-rooms" data-rooms="<?php echo str_replace('.', '-', $rooms); ?>" /> <?php echo $rooms; ?>:or</span>
				<?php endforeach; ?>
				<input type="checkbox" class="filter-all" checked="checked" /> Visa alla<br />
			
			</p>
			
			<?php if ($apt_list_setting == 'all'): ?>
			<p>
				<input type="checkbox" class="filter-status" /> Visa endast lediga lägenheter
			</p>
			<?php endif; ?>
	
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
					
					$stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
					$stage = (!$stage || empty($stage)) ? 1 : $stage;
					
					if ($stage == $i): 
					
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
					<?php $odd=!$odd; endif; endwhile; ?>
				
				</tbody>
			
			</table>
			
			<?php endif; ?>
		
		</section>
		
		<?php endfor; ?>
		
		<br />
		
		<section class="apartment-groups clearfix">
		
			<h4>Bläddra bland lägenheter</h4>
			
			<?php $counter=1; foreach ($planningCats as $rooms => $aptInfo): ?>
			
			<section class="apartment-group<?php if ($counter%2 == 0): ?> right<?php endif; ?>" data-url="<?php bloginfo('wpurl'); ?>/lagenheter/?sid=<?php echo $rooms; ?>">
			
				<a href="<?php bloginfo('wpurl'); ?>/lagenheter/?sid=<?php echo $rooms; ?>"><h3>Alla <?php echo $rooms; ?>:or</h3></a>
				
				<section class="images">
					
					<div class="apt-layouts">
					
						<div class="swiper-wrapper">
						
							<?php foreach ($aptInfo['catInfo'] as $cat): ?>
							<div class="swiper-slide layout-slide">
								<a href="<?php bloginfo('wpurl'); ?>/lagenheter/?sid=<?php echo $rooms; ?>">
								<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($cat['desc']['Planlösning']); ?>&w=360&h=250&zc=2" alt="Planlösning" />
								</a>
							</div>
							<?php endforeach; ?>
						
						</div>
					
					</div>
					
				</section>
				
				<section class="info">
				
					<?php foreach (array_keys($aptInfo['aptInfo']) as $plan): ?>
				
					<div class="plan plan-<?php echo $plan; ?>">
				
						<p>
							<strong>Lägenheter: </strong> <?php echo implode(', ', array_unique($aptInfo['maxMin'][$plan]['apartments'])); ?> <br />
							<strong>Finns i följande hus: </strong><?php echo implode(', ', array_unique($aptInfo['maxMin'][$plan]['houseTotal'])); ?> <br />
							<strong>Våning: </strong><?php echo implode(', ', array_unique($aptInfo['maxMin'][$plan]['floorTotal'])); ?> <br />
							<strong>Storlek: </strong><?php if ($aptInfo['maxMin'][$plan]['sizeMin'] != $aptInfo['maxMin'][$plan]['sizeMax']): ?> <?php echo $aptInfo['maxMin'][$plan]['sizeMin']; ?> - <?php echo $aptInfo['maxMin'][$plan]['sizeMax']; ?> <?php else: ?> <?php echo $aptInfo['maxMin'][$plan]['sizeMin']; ?> <?php endif; ?> m<sup>2</sup> <br />
							<strong>Insats: </strong><?php if ($aptInfo['maxMin'][$plan]['depositMin'] != $aptInfo['maxMin'][$plan]['depositMax']): ?> <?php echo number_format(intval($aptInfo['maxMin'][$plan]['depositMin']), 0, ',', ' '); ?> - <?php echo number_format(intval($aptInfo['maxMin'][$plan]['depositMax']), 0, ',', ' '); ?> <?php else: ?> <?php echo number_format(intval($aptInfo['maxMin'][$plan]['depositMin']), 0, ',', ' '); ?> <?php endif; ?> kr<br />
							<strong>Mån.avgift: </strong><?php if ($aptInfo['maxMin'][$plan]['feeMin'] != $aptInfo['maxMin'][$plan]['feeMax']): ?> <?php echo number_format(intval($aptInfo['maxMin'][$plan]['feeMin']), 0, ',', ' '); ?> - <?php echo number_format(intval($aptInfo['maxMin'][$plan]['feeMax']), 0, ',', ' '); ?> <?php else: ?> <?php echo number_format(intval($aptInfo['maxMin'][$plan]['feeMin']), 0, ',', ' '); ?> <?php endif; ?> kr <br />
							<strong>Lediga lägenheter: </strong><?php echo $aptInfo['maxMin'][$plan]['aptFreeCount']; ?> av <?php echo sizeof($aptInfo['aptInfo'][$plan]); ?>
	 					</p>
	 					
					</div>
 					
 					<?php endforeach; ?>
				
				</section>
			
			</section>
			
			<?php $counter++; endforeach; ?>
		
		</section>
	
	</section>

<?php get_footer(); ?>