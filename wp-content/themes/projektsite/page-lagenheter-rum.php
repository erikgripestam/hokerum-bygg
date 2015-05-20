<?php
global $wpdb;

// Get apartment size
$size = $_GET['sid'];
$size = preg_replace('/[^\d\.-]/', '', $size);

// Check if any apartments of this size exist 
// If not redirect to apartment page
$sql = "SELECT COUNT(*)
		FROM wp_{$wpdb->blogid}_postmeta
		WHERE meta_key = 'apartment-rooms' AND meta_value = '{$size}'";
$count = $wpdb->get_var($sql);
if ($count == 0) {
	$url = get_bloginfo('wpurl');
	header("Location: {$url}/lagenheter/");
	exit;
}

// Get apartment list setting, basically decide what status an apartment
// can have and still be shown
$apt_list_setting = get_option('general-apt-show-status') ? get_option('general-apt-show-status') : 'all';

// Get apartments from database
switch ($apt_list_setting) {

	case 'all':
		$apts = new WP_Query('post_type=lagenhet&orderby=title&order=asc&posts_per_page=-1&meta_key=apartment-rooms&meta_value='.$size);
		break;
		
	case 'free-booked';
		$args = array(
			'post_type' => 'lagenhet',
			'orderby' => 'title',
			'order' => 'asc',
			'posts_per_page' => -1,
			'meta_query' => array(
				array(
					'key' => 'apartment-status',
					'compare' => 'IN',
					'value' => 'Ledig,Bokad'
				),
				array(
					'key' => 'apartment-rooms',
					'compare' => '=',
					'value' => $size
				)	
			)
		);
		$apts = new WP_Query($args);
		break;

}

// Group by planning
$aptPlans = array();
while ($apts->have_posts()) {

	$apts->the_post();
	
	$apt = array();
	
	$apt['link'] = get_permalink();
	$apt['name'] = get_the_title();
	$apt['deposit'] = get_post_meta($post->ID, 'apartment-deposit', true);
	$apt['fee'] = get_post_meta($post->ID, 'apartment-fee', true);
	$apt['house'] = get_post_meta($post->ID, 'apartment-house', true);
	$apt['floor'] = get_post_meta($post->ID, 'apartment-floor', true);
	$apt['status'] = get_post_meta($post->ID, 'apartment-status', true);
	$apt['stage'] = get_post_meta($post->ID, 'apartment-stage', true);
	
	list($terms) = wp_get_post_terms($post->ID, 'planlosning');
	
	$aptPlans[$terms->term_id]['apts'][] = $apt;
	
	$planInfo = explode("\n", $terms->description);
	foreach ($planInfo as &$info)
		$info = explode(': ', $info);
	unset($info);
	
	$tmpInfo = array();
	foreach ($planInfo as $info)
		$tmpInfo[$info[0]] = $info[1];
		
	$planInfo = $tmpInfo;
	
	$aptPlans[$terms->term_id]['planinfo'] = $planInfo;
	$aptPlans[$terms->term_id]['planinfo']['size'] = get_post_meta($post->ID, 'apartment-size', true);
	$aptPlans[$terms->term_id]['planinfo']['balcony'] = get_post_meta($post->ID, 'apartment-balcony', true);

}
ksort($aptPlans);

$stages = intval(get_option('factbox-stages'));
if (!$stages) {
	$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
			FROM wp_{$wpdb->blogid}_postmeta
	    	WHERE meta_key = 'apartment-stage'";
	$stages = $wpdb->get_results($sql);
	
	$stages = sizeof($stages);
}

get_header(); ?>

	<section class="page-header"></section>

	<?php wp_nav_menu(array( 'theme_location' => 'submenu', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	
	<section class="page-content">
	
		<h1>Alla <?php echo $size; ?>:or</h1>
		
		<?php if ($stages > 1): ?>
		<p>
			Visa lägenheter från: 
			<?php for ($i=1; $i<=$stages; $i++): ?>
			<input class="stage-selector" type="checkbox" id="stage-selector-<?php echo $i; ?>" checked="checked" data-stage="stage-<?php echo $i; ?>" /> <label for="stage-selector-<?php echo $i; ?>">Etapp <?php echo $i; ?></label> 
			<?php endfor; ?>
		</p>
		<?php endif; ?>
		
		<section class="apartment-plans">
		
			<?php $counter=1; foreach ($aptPlans as $apts): ?>
			
			<section class="apartment-plan<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
			
				<h3>
					Storlek: <?php echo $apts['planinfo']['size']; ?> m<sup>2</sup>,
					balkong: <?php if (!empty($apts['planinfo']['balcony'])): ?><?php echo $apts['planinfo']['balcony']; ?> m<sup>2</sup><?php else: ?>nej<?php endif; ?>
				</h3>
			
				<header>
					<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($apts['planinfo']['Planlösning']); ?>&w=270&h=200&zc=2" alt="Planlösning <?php bloginfo('name'); ?>" />
				</header>
				
				<table cellpadding="0" cellspacing="0">
				
					<thead>
						<tr>
							<th class="left">Lgh</th>
							<th>Hus</th>
							<th>Våning</th>
							<th>Insats</th>
							<th class="right">Mån.avgift</th>
							<th>Status</th>
						</tr>
					</thead>
					
					<tbody>
						<?php $odd=true; foreach ($apts['apts'] as $apt): $deposit = number_format(intval($apt['deposit']), 0, ',', ' '); ?>
						<tr class="apartment stage-<?php echo $apt['stage']; ?> <?php if ($odd): ?>odd<?php else: ?>even<?php endif; ?>" data-url="<?php echo $apt['link']; ?>">
							<td class="left"><a href="<?php echo $apt['link']; ?>"><?php echo $apt['name']; ?></a></td>
							<td><?php echo $apt['house']; ?></td>
							<td><?php echo $apt['floor']; ?></td>
							<td class="right"><div class="device-desktop device-tablet"><?php echo $deposit; ?> kr</div><div class="device-phone"><?php echo substr($deposit, 0, -4); ?> tkr</div></td>
							<td class="right"><?php echo number_format(intval($apt['fee']), 0, ',', ' '); ?> kr</td>
							<td class="status-<?php echo mb_strtolower($apt['status']); ?>"><?php echo $apt['status']; ?></td>
						</tr>
						<?php $odd=!$odd; endforeach; ?>
					</tbody>
				
				</table>
			
			</section>
			
			<?php $counter++; endforeach; ?>
		
		</section>
	
	</section>

<?php get_footer(); ?>