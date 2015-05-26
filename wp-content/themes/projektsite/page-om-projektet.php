<?php 
global $wpdb;

$googleMap = get_option('general-google-map');
$images = getPostImages($post->ID);
$projectStatus = get_option('factbox-status');
$projectStatus = !is_array($projectStatus) ? array(get_option('general-project-status')) : $projectStatus;
$stages = get_option('factbox-stages');
$stages = !$stages ? 1 : $stages;

$statuses = array(
	'- Inte satt -', 
    'Projektering',
    'Säljstart',
    'Byggstart',
    'Inredningsval',
    'Inflytt'
);

get_header(); the_post(); $content = get_the_content(); ?>

	<section class="page-header"></section>

	<?php wp_nav_menu(array( 'theme_location' => 'submenu', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	
	<section class="page-content">
	
		<?php if (!empty($content)): ?>
	
			<?php  the_content(); ?>
			
			<hr />
		
		<?php endif; ?>
		
		<h4>Följ bygget - steg för steg</h4>
		
		<p>
			Vad har vi gjort, vad gör vi nu och vad händer sen? Ett byggprojekt innehåller flera olika delar och steg och för en oinsatt kan det ibland verka komplicerat. Tills nu. Här har vi samlat de viktigaste delarna på en tidslinje för att ge dig en överblick.
		</p>
		
		<?php for ($i=0; $i<$stages; $i++): ?>
		<br />
		
		<?php if ($stages > 1): ?>
		<h5>Etapp <?php echo ($i+1); ?></h5>
		<?php endif; ?>
		
		<section class="project-status clearfix">
		
			<div class="phase<?php if ($projectStatus[$i] > 0): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Projektering</h4>
			
			</div>
		
			<div class="phase<?php if ($projectStatus[$i] > 1): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Säljstart</h4>
			
			</div>
		
			<div class="phase<?php if ($projectStatus[$i] > 2): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Byggstart</h4>
			
			</div>
		
			<div class="phase<?php if ($projectStatus[$i] > 3): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Inredningsval</h4>
			
			</div>
		
			<div class="phase last<?php if ($projectStatus[$i] > 4): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Inflytt</h4>
			
			</div>
		
		</section>
		
		<?php endfor; ?>
		
		<br />
		
		<?php 
		$subPages = new WP_Query('post_type=page&orderby=menu_order&order=ASC&posts_per_page=-1&post_parent='.$post->ID);
		
		while ($subPages->have_posts()): $subPages->the_post(); if ($post->post_name != 'parter'): ?> 
		
			<hr />
		
			<?php the_content(); ?>
		
		<?php endif; endwhile; ?>
		
		<?php if (!empty($googleMap)): ?>
		
			<hr />
		
			<h4>Läget - bästa möjliga</h4>
			
			<?php echo $googleMap; ?>
		
		<?php endif; ?>
		
		<hr />
		
		<section class="all-facts">
		
			<h4>Snabba fakta</h4>
			
			<?php 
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
			
			for ($i=0; $i<$stages; $i++): 
			?>
			
			<?php if ($stages > 1): ?>
			<h5>Etapp <?php echo ($i+1); ?></h5>
			<?php endif; ?>
			
			<p>
				<strong>Ort: </strong> <span><?php echo $fact_city[$i]; ?></span><br />
				<strong>Adress: </strong> <span><?php echo $fact_address[$i]; ?></span><br />
				<strong>Antal hus: </strong> <span><?php echo $fact_houses[$i]; ?></span><br />
				<strong>Antal lägenheter: </strong> <span><?php echo $fact_apartments[$i]; ?></span><br />
				<strong>Antal rum: </strong> <span><?php echo $fact_roomcount[$i]; ?></span><br />
				<strong>Storlek lägenheter: </strong> <span><?php echo $fact_sizeapt[$i]; ?></span><br />
				<strong>Insats: </strong> <span><?php echo $fact_deposit[$i]; ?></span><br />
				<strong>Månadsavgift: </strong> <span><?php echo $fact_fee[$i]; ?></span><br />
				<strong>Balkonger: </strong> <span><?php echo $fact_balconies[$i]; ?></span><br />
				<strong>Status: </strong> <span><?php echo $statuses[$fact_status[$i]]; ?></span><br />
				<strong>Inflytt: </strong> <span><?php echo $fact_movein[$i]; ?></span>
			</p>
			
			<?php endfor; ?>
		
		</section>
		
		<?php
		$parter = new WP_Query('pagename=om-projektet/parter');
		
		if ($parter->have_posts()): while ($parter->have_posts()) : $parter->the_post();
		?>
		
			<hr /><br />
			
			<?php the_content(); ?>				
		
		<?php endwhile; endif; ?>
	
	</section>

<?php get_footer(); ?>