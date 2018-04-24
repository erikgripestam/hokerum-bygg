<?php
/**
 * Template name: Lägenheter
 */

if (isset($_GET['sid'])) {
	require 'page-lagenheter-rum.php';
	
	return false;
}

global $wpdb, $post;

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
$apt_list_setting = get_option('general-apt-show-list');

// Get apartments from database
$apts = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1');

// Calculate how many apartments per stage
$totalAptCount = array();
if ($stages < 2) {
	$totalAptCount[0] = $apts->found_posts;
} else {
    
    // Prepopulate count array
    for ($i=0; $i<$stages; $i++)
    	$totalAptCount[$i] = 0;
    
    // Populate count array with real values	
    while ($apts->have_posts()) {
    
    	$apts->the_post();
    	$stage = get_post_meta($post->ID, 'apartment-stage', true);
    	$stage = (!$stage || empty($stage)) ? 1 : $stage;
    	
    	$totalAptCount[($stage-1)]++;
    
    }
    
}

// Figure out how many of them has planning images category
// Also use this loop to figure out how many apartments are free for each stage
$planningCats = array();
$stagesInfo = array();

// Initialize array
for ($i=1; $i<=$stages; $i++) {
	
	$stagesInfo[$i]['free'] = 0;
	$stagesInfo[$i]['occupied'] = 0;
	$stagesInfo[$i]['min-deposit'] = 9999999999;
	$stagesInfo[$i]['max-deposit'] = 0;
	$stagesInfo[$i]['min-size'] = 1000;
	$stagesInfo[$i]['max-size'] = 0;
	$stagesInfo[$i]['min-floor'] = 1000;
	$stagesInfo[$i]['max-floor'] = 0;
	
}

$roomVariants = array();
while ($apts->have_posts()) {

	$apts->the_post();
	
	// Get room count
	$roomCount = get_post_meta($post->ID, 'apartment-rooms', true);
	
	// Get apartment status
	$status = get_post_meta($post->ID, 'apartment-status', true);
	
	// Get stage
	$stage = get_post_meta($post->ID, 'apartment-stage', true);
	$stage = (!$stage || empty($stage)) ? 1 : $stage;

	// Update stage info
	$deposit = intval(get_post_meta($post->ID, 'apartment-deposit', true));
	$size = intval(get_post_meta($post->ID, 'apartment-size', true));
	$floor = intval(get_post_meta($post->ID, 'apartment-floor', true));
	if ($deposit < $stagesInfo[$stage]['min-deposit'])
		$stagesInfo[$stage]['min-deposit'] = $deposit;
	if ($deposit > $stagesInfo[$stage]['max-deposit'])
		$stagesInfo[$stage]['max-deposit'] = $deposit;
	if ($size < $stagesInfo[$stage]['min-size'])
		$stagesInfo[$stage]['min-size'] = $size;
	if ($size > $stagesInfo[$stage]['max-size'])
		$stagesInfo[$stage]['max-size'] = $size;
	if ($floor < $stagesInfo[$stage]['min-floor'])
		$stagesInfo[$stage]['min-floor'] = $floor;
	if ($floor > $stagesInfo[$stage]['max-floor'])
		$stagesInfo[$stage]['max-floor'] = $floor;
	
	// Store room count for stage
	if ($apt_list_setting[$stage-1] == 'all') {
		if (!isset($roomVariants[$stage]) || !in_array($roomCount, $roomVariants[$stage]))
			$roomVariants[$stage][] = $roomCount;
	} else {
		if ((!isset($roomVariants[$stage]) || !in_array($roomCount, $roomVariants[$stage])) && $status != 'Såld')
			$roomVariants[$stage][] = $roomCount;
	}

	// Sort so that small apartments are first	
	if (is_array($roomVariants[$stage]))
		sort($roomVariants[$stage]);
	
	// Store status information
	if ($status == 'Ledig')
		$stagesInfo[$stage]['free']++;
	else
		$stagesInfo[$stage]['occupied']++;
	
	if (have_rows('images')) {
		$images = get_field('images');

		foreach ($images as $image) {

			if ($image['name'] == 'Planlösning') {

				$planningCats[$roomCount]['apts'][$post->ID][] = array(
					'name' => get_the_title(),
					'floor' => $floor,
					'size' => $size,
					'deposit' => $deposit,
					'fee' => get_post_meta($post->ID, 'apartment-fee', true),
					'house' => get_post_meta($post->ID, 'apartment-house', true),
					'status' => $status,
					'image' => $image['image']['url'],
					'link' => get_permalink()
				);

			}

		}
	}

}

// Fix data in each apartment room size category
foreach ($planningCats as &$roomCountCat) {
	
	foreach ($roomCountCat['apts'] as $plan => $apartments) {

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
	
	<section class="page-content">
	
		<?php the_post(); the_content(); ?>
		
		
		
		
		<div class="featured-apartments">
			<h2>Utvalda lägenheter</h2>
			<div class="pure-g pure-g__gutters apartment-grid">
				<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-3 pure__box--wrap">
					<div class="pure__box--card">
						
						
						<div class="apt">
							
							<div class="apt-header">
								<h3 class="apt-title">Lägenhet 666</h3>
								<p class="apt-size">3 rum & kök - 71 m²</p>
								<span class="apt-status status-ledig">• Ledig</span>
							</div><!-- .apt-header -->
							
							<div class="apt-image">
								<img src="https://www.hokerumbygg.se/wp-content/blogs.dir/42/files/2018/04/planlosning-16.png" alt ="" />
							</div><!-- .apt-image -->
							
							<div class="apt-footer">
								<div class="left">
									Hus: 1<br />
									Våning: 2
								</div><!-- .left -->
								<div class="right">
									Balkong: 11 m²<br />
									Etapp: 1
								</div><!-- .right -->
								<p>
									Månadsavgift: 4 540 kr<br />
									Insats: 2 780 000 kr
								</p>
							</div><!-- .apt-footer -->
							
						</div><!-- .apt -->
						
						
					</div><!-- .pure__box--air -->
				</div><!-- .pure-u -->
				
				<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-3 pure__box--wrap">
					<div class="pure__box--card">
						
						
						<div class="apt">
							
							<div class="apt-header">
								<h3 class="apt-title">Lägenhet 667</h3>
								<p class="apt-size">12 rum & kök - 66 m²</p>
								<span class="apt-status status-ledig">• Ledig</span>
							</div><!-- .apt-header -->
							
							<div class="apt-image">
								<img src="https://www.hokerumbygg.se/wp-content/blogs.dir/42/files/2018/04/planlosning-21.png" alt ="" />
							</div><!-- .apt-image -->
							
							<div class="apt-footer">
								<div class="left">
									Hus: 1<br />
									Våning: 2
								</div><!-- .left -->
								<div class="right">
									Balkong: 41 m²<br />
									Etapp: 1
								</div><!-- .right -->
								<p>
									Månadsavgift: 4 540 kr<br />
									Insats: 2 780 000 kr
								</p>
							</div><!-- .apt-footer -->
							
						</div><!-- .apt -->
						
						
					</div><!-- .pure__box--air -->
				</div><!-- .pure-u -->
				
				<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-3 pure__box--wrap">
					<div class="pure__box--card">
						
						
						<div class="apt">
							
							<div class="apt-header">
								<h3 class="apt-title">Lägenhet 667</h3>
								<p class="apt-size">12 rum & kök - 66 m²</p>
								<span class="apt-status status-ledig">• Ledig</span>
							</div><!-- .apt-header -->
							
							<div class="apt-image">
								<img src="http://www.sodertuvan.se/wp-content/blogs.dir/31/files/2015/02/Lgh-551-1_S%C3%B6dertuvan.png" alt ="" />
							</div><!-- .apt-image -->
							
							<div class="apt-footer">
								<div class="left">
									Hus: 1<br />
									Våning: 2
								</div><!-- .left -->
								<div class="right">
									Balkong: 41 m²<br />
									Etapp: 1
								</div><!-- .right -->
								<p>
									Månadsavgift: 4 540 kr<br />
									Insats: 2 780 000 kr
								</p>
							</div><!-- .apt-footer -->
							
						</div><!-- .apt -->
						
						
					</div><!-- .pure__box--air -->
				</div><!-- .pure-u -->
			</div><!-- .pure-g -->
				
		</div><!-- .featured-apartments -->
		
		
		
		
		
		
		
		
		
		
		<?php for ($i=1; $i<=$stages; $i++): if ($totalAptCount[$i-1] > 0): ?>
		
		<section class="apartment-list stage-<?php echo $i; ?>">
		
			<?php if ($stages > 1): ?>
				<?php if ($apt_list_setting[$i-1] == 'all'): ?>
				<h3>Lägenheter i etapp <?php echo $i; ?></h3>
				<?php else: ?>
				<h3>Lediga och bokade lägenheter i etapp <?php echo $i; ?></h3>
				<?php endif; ?>
			<?php endif; ?>
			
			<?php if ($stagesInfo[$i]['free'] < 0): ?>
			
			<p>Det finns inga lediga lägenheter i den här etappen.</p>
			
			<?php else: ?>

			<div class="filter">

				<h4>Filtrera</h4>
				
				
				
				<div class="size-filter button-filter" data-value="rooms">
					<h6>Antal rum</h6>
					<ul>
						<?php foreach ($roomVariants[$i] as $rooms): ?>
						<li class="btn" data-value="<?php echo $rooms; ?>"><?php echo $rooms; ?> rok</li>
						<?php endforeach; ?>
					</ul>
				</div>
				
				
				<div class="pure-g pure-g__gutters">
					<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-3">
						<div class="pure__box--air">
							
							<div class="status-filter button-filter" data-value="status">
								<h6>Status</h6>
								<ul>
									<li class="btn" data-value="Ledig">Ledig</li>
									<li class="btn" data-value="Bokad">Bokad</li>
									<li class="btn" data-value="Såld">Såld</li>
								</ul>
							</div>
							
						</div><!-- .pure__box--air -->
					</div><!-- .pure-u -->

					<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-2-3">
						<div class="pure__box--air">
							<div class="range" data-title="Pris" data-value="deposit" data-step="10000" data-min="<?php echo $stagesInfo[$i]['min-deposit']; ?>" data-max="<?php echo $stagesInfo[$i]['max-deposit']; ?>" data-replace="\B(?=(\d{3})+(?!\d))" data-replace-with=" " data-suffix=" kr"></div>
						</div><!-- .pure__box--air -->
					</div><!-- .pure-u -->
				</div><!-- .pure-g -->
				
				
				
				<div class="pure-g pure-g__gutters">
					<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-2">
						<div class="pure__box--air">
							<div class="range" data-title="Storlek" data-value="size" data-step="1" data-min="<?php echo $stagesInfo[$i]['min-size']; ?>" data-max="<?php echo $stagesInfo[$i]['max-size']; ?>" data-suffix=" m²"></div>
						</div><!-- .pure__box--air -->
					</div><!-- .pure-u -->

					<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-2">
						<div class="pure__box--air">
							<div class="range" data-title="Våning" data-value="floor" data-step="1" data-min="<?php echo $stagesInfo[$i]['min-floor']; ?>" data-max="<?php echo $stagesInfo[$i]['max-floor']; ?>"></div>
						</div><!-- .pure__box--air -->
					</div><!-- .pure-u -->
				</div><!-- .pure-g -->

			</div>
			
			<div class="select-view">
				<i class="icon fal fa-th-large"></i>
				<i class="icon active fal fa-bars"></i>
			</div>

			<table>
			
				<thead>
					<tr>
						<th class="first">
							Nr
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th>
							Hus
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th>
							<span class="device-desktop device-tablet">Våning</span>
							<span class="device-phone">Vån.</span>
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th>
							Rum
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th>
							<span class="device-desktop device-tablet">Storlek <small>(m<sup>2</sup>)</small></span>
							<span class="device-phone">Storlek</span>
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th class="align-right">
							Insats
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th class="align-right">
							Mån. avgift*
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th>
							Balkong <small>(m<sup>2</sup>)</small>
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
						<th class="last">
							Status
							<span class="sort-icons"><i class="fas fa-caret-up"></i><i class="fas fa-caret-down"></i></span>
						</th>
					</tr>
				</thead>
				
				<tbody>
				
					<?php 
					$odd=true; 
					while ($apts->have_posts()): 
					$apts->the_post();
					
					$aptStatus = get_post_meta($post->ID, 'apartment-status', true);
					
					if ($apt_list_setting[$i-1] == 'free-booked' && $aptStatus == 'Såld')
						continue;
					
					$stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
					$stage = (!$stage || empty($stage)) ? 1 : $stage;
					
					if ($stage == $i): 
					$rooms = get_post_meta($post->ID, 'apartment-rooms', true);
					$aptDeposit = number_format(intval(get_post_meta($post->ID, 'apartment-deposit', true)), 0, ',', ' ');
					?>
					<tr class="<?php if ($odd): ?>odd<?php else: ?>even<?php endif; ?> rooms-<?php echo str_replace('.', '-', $rooms); ?> status-<?php echo mb_strtolower($aptStatus); ?>" data-url="<?php echo get_permalink(); ?>">
						<td><?php the_title(); ?></td>
						<td><?php echo get_post_meta($post->ID, 'apartment-house', true); ?></td>
						<td><?php echo get_post_meta($post->ID, 'apartment-floor', true); ?></td>
						<td><?php echo $rooms; ?></td>
						<td><?php echo get_post_meta($post->ID, 'apartment-size', true); ?></td>
						<td class="align-right"><?php if ($aptStatus == 'Såld'): ?><span title="0"></span><?php else: ?><span title="<?php echo get_post_meta($post->ID, 'apartment-deposit', true); ?>"></span><div class="device-tablet device-desktop"><?php echo $aptDeposit; ?> kr</div><div class="device-phone"><?php echo substr($aptDeposit, 0, -4); ?> tkr</div><?php endif; ?></td>
						<td class="align-right"><span title="<?php echo get_post_meta($post->ID, 'apartment-fee', true); ?>"></span><?php echo number_format(intval(get_post_meta($post->ID, 'apartment-fee', true)), 0, ',', ' '); ?> kr</td>
						<td><?php echo get_post_meta($post->ID, 'apartment-balcony', true); ?></td>
						<td class="status-<?php echo mb_strtolower($aptStatus); ?>"><?php echo $aptStatus; ?></td>
					</tr>
					<?php $odd=!$odd; endif; endwhile; ?>
				
				</tbody>
			
			</table>
			
			<?php endif; ?>
		
		</section>
		
		<?php endif; endfor; ?>
		
		<br />
		
		<section class="apartment-groups clearfix">
		
			<h2>Bläddra bland lägenheter</h2>
			
			<?php $counter=1; foreach ($planningCats as $rooms => $aptInfo): ?>
			
			<section class="apartment-group<?php if ($counter%2 == 0): ?> right<?php endif; ?>" data-url="<?php bloginfo('wpurl'); ?>/lagenheter/?sid=<?php echo $rooms; ?>">
			
				<h3>Alla <?php echo $rooms; ?>:or</h3>
				
				<section class="images">
					
					<div class="apt-layouts">
					
						<div class="swiper-wrapper">
						
							<?php foreach ($aptInfo['apts'] as $apt): ?>
							<div class="swiper-slide layout-slide">
								<a href="<?php echo $apt[0]['link']; ?>">
								<img src="/assets/lagenheter/images/thumb.php?src=<?php echo getRealImagePath($apt[0]['image']); ?>&w=360&h=250&zc=2" alt="Planlösning" />
								</a>
							</div>
							<?php endforeach; ?>
						
						</div>
					
					</div>
					
				</section>
				
				<section class="info">
				
					<?php foreach (array_keys($aptInfo['maxMin']) as $plan): ?>
				
					<div class="plan plan-<?php echo $plan; ?>">
				
						<p>
							<strong>Lägenheter: </strong> <?php echo implode(', ', array_unique($aptInfo['maxMin'][$plan]['apartments'])); ?> <br />
							<strong>Finns i följande hus: </strong><?php echo implode(', ', array_unique($aptInfo['maxMin'][$plan]['houseTotal'])); ?> <br />
							<strong>Våning: </strong><?php echo implode(', ', array_unique($aptInfo['maxMin'][$plan]['floorTotal'])); ?> <br />
							<strong>Storlek: </strong><?php if ($aptInfo['maxMin'][$plan]['sizeMin'] != $aptInfo['maxMin'][$plan]['sizeMax']): ?> <?php echo $aptInfo['maxMin'][$plan]['sizeMin']; ?> - <?php echo $aptInfo['maxMin'][$plan]['sizeMax']; ?> <?php else: ?> <?php echo $aptInfo['maxMin'][$plan]['sizeMin']; ?> <?php endif; ?> m<sup>2</sup> <br />
							<strong>Mån.avgift: </strong><?php if ($aptInfo['maxMin'][$plan]['feeMin'] != $aptInfo['maxMin'][$plan]['feeMax']): ?> <?php echo number_format(intval($aptInfo['maxMin'][$plan]['feeMin']), 0, ',', ' '); ?> - <?php echo number_format(intval($aptInfo['maxMin'][$plan]['feeMax']), 0, ',', ' '); ?> <?php else: ?> <?php echo number_format(intval($aptInfo['maxMin'][$plan]['feeMin']), 0, ',', ' '); ?> <?php endif; ?> kr
	 					</p>
	 					
					</div>
 					
 					<?php endforeach; ?>
				
				</section>
			
			</section>
			
			<?php $counter++; endforeach; ?>
		
		</section>
	
	</section>

<?php get_footer(); ?>
