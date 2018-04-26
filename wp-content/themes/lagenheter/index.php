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

// Initialize array
$stagesInfo = array();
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

}

// Apartment list settings
$apt_list_view = get_option('apt-list-view');
$apt_list_status = get_option('apt-list-status');
$apt_list_rooms = get_option('apt-list-rooms');
$apt_list_deposit_min = get_option('apt-list-deposit-min');
$apt_list_deposit_max = get_option('apt-list-deposit-max');
$apt_list_size_min = get_option('apt-list-size-min');
$apt_list_size_max = get_option('apt-list-size-max');
$apt_list_floor_min = get_option('apt-list-floor-min');
$apt_list_floor_max = get_option('apt-list-floor-max');

// Build settings
$list_settings = [];

if (is_array($apt_list_view)) {
	foreach ($apt_list_view as $stage => $status) {
		$list_settings[$stage][] = 'view=' . $status;
	}
}

if (is_array($apt_list_status)) {
	foreach ($apt_list_status as $stage => $status) {
		$list_settings[$stage][] = 'status=' . implode('::', $status);
	}
}

if (is_array($apt_list_rooms)) {
	foreach ($apt_list_rooms as $stage => $rooms) {
		$list_settings[$stage][] = 'rooms=' . implode('::', $rooms);
	}
}

if (is_array($apt_list_deposit_min)) {
	foreach ($apt_list_deposit_min as $stage => $value) {
		if (!empty($value)) {
			if (isset($apt_list_deposit_max[$stage]) && !empty($apt_list_deposit_max[$stage])) {
				$list_settings[$stage][] = 'deposit=' . $value . '–' . $apt_list_deposit_max[$stage];
			} else {
				$list_settings[$stage][] = 'deposit=' . $value . '–';
			}
		}
	}
}

if (is_array($apt_list_deposit_max)) {
	foreach ($apt_list_deposit_max as $stage => $value) {
		if (!empty($value)) {
			if (isset($apt_list_deposit_min[$stage]) && !empty($apt_list_deposit_min[$stage])) {
				$list_settings[$stage][] = 'deposit=' . $apt_list_deposit_min[$stage] . '–' . $value;
			} else {
				$list_settings[$stage][] = 'deposit=–' . $value;
			}
		}
	}
}

if (is_array($apt_list_size_min)) {
	foreach ($apt_list_size_min as $stage => $value) {
		if (!empty($value)) {
			if (isset($apt_list_size_max[$stage]) && !empty($apt_list_size_max[$stage])) {
				$list_settings[$stage][] = 'size=' . $value . '–' . $apt_list_size_max[$stage];
			} else {
				$list_settings[$stage][] = 'size=' . $value . '–';
			}
		}
	}
}

if (is_array($apt_list_size_max)) {
	foreach ($apt_list_size_max as $stage => $value) {
		if (!empty($value)) {
			if (isset($apt_list_size_min[$stage]) && !empty($apt_list_size_min[$stage])) {
				$list_settings[$stage][] = 'size=' . $apt_list_size_min[$stage] . '–' . $value;
			} else {
				$list_settings[$stage][] = 'size=–' . $value;
			}
		}
	}
}

if (is_array($apt_list_floor_min)) {
	foreach ($apt_list_floor_min as $stage => $value) {
		if (!empty($value)) {
			if (isset($apt_list_floor_max[$stage]) && !empty($apt_list_floor_max[$stage])) {
				$list_settings[$stage][] = 'floor=' . $value . '–' . $apt_list_floor_max[$stage];
			} else {
				$list_settings[$stage][] = 'floor=' . $value . '–';
			}
		}
	}
}

if (is_array($apt_list_floor_max)) {
	foreach ($apt_list_floor_max as $stage => $value) {
		if (!empty($value)) {
			if (isset($apt_list_floor_min[$stage]) && !empty($apt_list_floor_min[$stage])) {
				$list_settings[$stage][] = 'floor=' . $apt_list_floor_min[$stage] . '–' . $value;
			} else {
				$list_settings[$stage][] = 'floor=–' . $value;
			}
		}
	}
}

$settings_string = [];
foreach ($list_settings as $stage => $settings) {
	$settings_string[] = $stage . '==' . implode(',', $settings);
}

get_header(); ?>

	<?php if (!empty($settings_string)) :?>
	<script type="text/javascript">
	var list_settings = '<?php echo implode(':::', $settings_string); ?>';
	</script>
	<?php endif; ?>

	<script type="text/javascript">
		var apartments = [];
	</script>
	
	<section class="page-content">
	
		<?php the_post(); the_content(); ?>

		<?php if (have_rows('apartments')): ?>

			<div class="featured-apartments">

				<h2>Utvalda lägenheter</h2>
				<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed sem dolor, tempus at faucibus dictum, gravida et est. Nam metus nulla, efficitur ac efficitur a, congue eget elit.</p>

				<div class="pure-g pure-g__gutters apartment-grid">

					<?php while (have_rows('apartments')):

						$apt_id = the_row();

						$images = get_field('images', $apt_id);
						$featured_image = false;
						if ($images) {
							foreach ($images as $image) {
								if ($image['name'] == 'Planlösning') {
									$featured_image = $image['image']['url'];
									$image_type = 'layout';
								}

								if ($image['featured_image']) {
									$featured_image = $image['image']['url'];
									$image_type = 'other';
									break;
								}
							}
						}
						$featured_image = getRealImagePath($featured_image);
						?>

						<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-3 pure__box--wrap">
							<div class="pure__box--card">

								<a href="<?php the_permalink(); ?>">

									<div class="apt<?php if ($image_type == 'other'): ?> image-with-bg<?php endif; ?>">

										<div class="apt-header">
											<h3 class="apt-title">Lägenhet <?php echo get_the_title($apt_id); ?></h3>
											<p class="apt-size"><?php echo get_post_meta($apt_id, 'apartment-rooms', true); ?> rum & kök - <?php echo get_post_meta($apt_id, 'apartment-size', true); ?> m²</p>
											<span class="apt-status status-<?php echo strtolower(str_replace('å', 'a', get_post_meta($apt_id, 'apartment-status', true))); ?>">• <?php echo get_post_meta($apt_id, 'apartment-status', true); ?></span>
										</div><!-- .apt-header -->

										<?php if (sizeof($images)): ?>
										<div class="apt-image">
											<?php if ($image_type == 'layout'): ?>
												<img src="/assets/lagenheter/images/thumb.php?w=600&h=300&zc=2&src=<?php echo $featured_image; ?>" alt="Lägenhet <?php echo get_the_title($apt_id); ?>" />
											<?php else: ?>
												<img src="/assets/lagenheter/images/thumb.php?w=600&h=300&zc=1&src=<?php echo $featured_image; ?>" alt="Lägenhet <?php echo get_the_title($apt_id); ?>" />
											<?php endif; ?>
										</div><!-- .apt-image -->
										<?php endif; ?>

										<div class="apt-footer">
											<div class="left">
												Hus: <?php echo get_post_meta($apt_id, 'apartment-house', true); ?><br />
												Våning: <?php echo get_post_meta($apt_id, 'apartment-floor', true); ?>
											</div><!-- .left -->
											<div class="right">
												Balkong: <?php echo get_post_meta($apt_id, 'apartment-balcony', true); ?> m²
												<?php if ($stages>1): ?>
												<br />
												Etapp: <?php $stage = get_post_meta($post->ID, 'apartment-stage', true); $stage = !$stage ? 1 : $stage; echo $stage; ?>
												<?php endif; ?>
											</div><!-- .right -->
											<p>
												Månadsavgift: <?php echo number_format(intval(get_post_meta($apt_id, 'apartment-fee', true)), 0, ',', ' '); ?> kr<br />
												Insats: <?php echo number_format(intval(get_post_meta($apt_id, 'apartment-deposit', true)), 0, ',', ' '); ?> kr
											</p>
										</div><!-- .apt-footer -->

									</div><!-- .apt -->

								</a>

							</div><!-- .pure__box--air -->

						</div><!-- .pure-u -->

					<?php endwhile; ?>

				</div><!-- .pure-g -->

			</div><!-- .featured-apartments -->

		<?php endif; ?>
		
		<?php for ($i=1; $i<=$stages; $i++): ?>

			<?php if ($totalAptCount[$i-1] > 0): ?>
		
				<section class="apartment-list stage-<?php echo $i; ?>" data-stage="<?php echo $i; ?>">

					<?php if ($stages > 1): // If more than one stage ?>
						<?php if ($apt_list_setting[$i-1] == 'all'): ?>
						<h3>Lägenheter i etapp <?php echo $i; ?></h3>
						<?php else: ?>
						<h3>Lediga och bokade lägenheter i etapp <?php echo $i; ?></h3>
						<?php endif; ?>
					<?php endif; // If more than one stage ?>

					<?php if ($stagesInfo[$i]['free'] < 0): // If no apartments free ?>

						<p>Det finns inga lediga lägenheter i den här etappen.</p>

					<?php else: // Otherwise show apartments ?>

						<div class="filter">

							<div class="size-filter button-filter filter-rooms" data-value="rooms" data-type="buttons">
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

										<div class="status-filter button-filter filter-status" data-value="status" data-type="buttons">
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
										<div class="range filter-deposit" data-type="range" data-title="Pris" data-value="deposit" data-step="10000" data-min="<?php echo $stagesInfo[$i]['min-deposit']; ?>" data-max="<?php echo $stagesInfo[$i]['max-deposit']; ?>" data-replace="\B(?=(\d{3})+(?!\d))" data-replace-with=" " data-suffix=" kr"></div>
									</div><!-- .pure__box--air -->
								</div><!-- .pure-u -->
							</div><!-- .pure-g -->

							<div class="pure-g pure-g__gutters">
								<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-2">
									<div class="pure__box--air">
										<div class="range filter-size" data-type="range" data-title="Storlek" data-value="size" data-step="1" data-min="<?php echo $stagesInfo[$i]['min-size']; ?>" data-max="<?php echo $stagesInfo[$i]['max-size']; ?>" data-suffix=" m²"></div>
									</div><!-- .pure__box--air -->
								</div><!-- .pure-u -->

								<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-2">
									<div class="pure__box--air">
										<div class="range filter-floor" data-type="range" data-title="Våning" data-value="floor" data-step="1" data-min="<?php echo $stagesInfo[$i]['min-floor']; ?>" data-max="<?php echo $stagesInfo[$i]['max-floor']; ?>"></div>
									</div><!-- .pure__box--air -->
								</div><!-- .pure-u -->
							</div><!-- .pure-g -->

						</div><!-- .filter -->

						<div class="select-view">
							<i class="icon fal fa-th-large"></i>
							<i class="icon active fal fa-bars"></i>
						</div>

						<table class="list-view">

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
									<tr class="<?php if ($odd): ?>odd<?php else: ?>even<?php endif; ?> rooms-<?php echo str_replace('.', '-', $rooms); ?>" data-url="<?php echo get_permalink(); ?>">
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

								<?php $odd=!$odd; endif; endwhile; $apts->rewind_posts(); ?>

							</tbody>

						</table>

						<div class="grid-view" style="display:none;">

							<?php
							$data = [];
							$data['stages'] = ($stages > 1) ? true : false;

							while ($apts->have_posts()):

								$apts->the_post();

								$stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
								$stage = (!$stage || empty($stage)) ? 1 : $stage;

								if ($stage == $i):

									$aptStatus = get_post_meta($post->ID, 'apartment-status', true);

									if ($apt_list_setting[$i-1] == 'free-booked' && $aptStatus == 'Såld')
										continue;

									$apartment = new stdClass();

									$apartment->name = get_the_title();
									$apartment->link = get_permalink();
									$apartment->status = $aptStatus;
									$apartment->status_lowercase = strtolower(str_replace('å', 'a', $aptStatus));
									$apartment->rooms = get_post_meta($post->ID, 'apartment-rooms', true);
									$apartment->size = get_post_meta($post->ID, 'apartment-size', true);
									$apartment->house = get_post_meta($post->ID, 'apartment-house', true);
									$apartment->floor = get_post_meta($post->ID, 'apartment-floor', true);
									$apartment->balcony = get_post_meta($post->ID, 'apartment-balcony', true);
									$apartment->deposit = get_post_meta($post->ID, 'apartment-deposit', true);
									$apartment->deposit_parsed = number_format(intval(get_post_meta($post->ID, 'apartment-deposit', true)), 0, ',', ' ');
									$apartment->fee = get_post_meta($post->ID, 'apartment-fee', true);
									$apartment->fee_parsed = number_format(intval(get_post_meta($post->ID, 'apartment-fee', true)), 0, ',', ' ');
									$apartment->stage = $stage;

									$images = get_field('images', $post->ID);
									$featured_image = false;

									if ($images) {
										foreach ($images as $image) {
											if ($image['name'] == 'Planlösning') {
												$apartment->image = $featured_image = '/assets/lagenheter/images/thumb.php?w=600&h=300&zc=2&src=' . getRealImagePath($image['image']['url']);
												$apartment->image_fullwidth = false;
											}

											if ($image['featured_image']) {
												$apartment->image = $featured_image = '/assets/lagenheter/images/thumb.php?w=600&h=300&zc=1&src=' . getRealImagePath($image['image']['url']);
												$apartment->image_fullwidth = true;
												break;
											}
										}
									}

									if (!$featured_image) {
										$apartment->image = '//placehold.it/600x300';
										$apartment->image_fullwidth = true;
									}

									$data['apartments'][] = $apartment;

								endif;

							endwhile; ?>

							<script>
								apartments[<?php echo ($i-1); ?>] = <?php echo json_encode($data); ?>;
							</script>

						</div>

					<?php endif; ?>

				</section>
		
			<?php endif; ?>

		<?php endfor; ?>
	
	</section>

<script id="product-grid-template" type="text/x-handlebars-template">
<div class="pure-g pure-g__gutters apartment-grid">

	{{#each apartments}}
		{{#unless hidden}}
			<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-lg-1-3 pure__box--wrap">
				<div class="pure__box--card">
					<a href="{{link}}">
						<div class="apt{{#if image_fullwidth}} image-with-bg{{/if}}">

							<div class="apt-header">
								<h3 class="apt-title">Lägenhet {{name}}</h3>
								<p class="apt-size">{{size}} rum & kök - {{balcony}} m²</p>
								<span class="apt-status status-{{status_lowercase}}">• {{status}}</span>
							</div><!-- .apt-header -->

							<div class="apt-image">
								<img src="{{image}}" alt="Lägenhet {{name}}">
							</div><!-- .apt-image -->

							<div class="apt-footer">
								<div class="left">
									Hus: {{house}}<br />
									Våning: {{floor}}
								</div><!-- .left -->
								<div class="right">
									Balkong: {{balcony}} m²
									{{#if ../stages }}
									<br>
									Etapp: {{stage}}
									{{/if}}
								</div><!-- .right -->
								<p>
									Månadsavgift: {{fee_parsed}} kr<br />
									Insats: {{deposit_parsed}} kr
								</p>
							</div><!-- .apt-footer -->

						</div><!-- .apt -->
					</a>
				</div><!-- .pure__box--air -->
			</div><!-- .pure-u -->
		{{/unless}}
	{{/each}}

</div><!-- .pure-g -->
</script>

<?php get_footer(); ?>
