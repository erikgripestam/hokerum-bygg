<?php 
global $wpdb;

$googleMap = get_option('general-google-map');
$images = getPostImages($post->ID);
$projectStatus = get_option('general-project-status');

get_header(); the_post(); $content = get_the_content(); ?>

	<section class="page-header"></section>

	<!-- <?php wp_nav_menu(array( 'theme_location' => 'submenu', 'container' => 'nav', 'container_class' => 'submenu' )); ?> -->
	
	<section class="page-content">
	
		<?php if (!empty($content)): ?>
	
			<?php  the_content(); ?>
			
			<!-- <hr /> -->
		
		<?php endif; ?>
		
		<!-- <h4>Här har vi ändrat!!</h4>
		
		<p>
			Vad har vi gjort, vad gör vi nu och vad händer sen? Ett byggprojekt innehåller flera olika delar och steg och för en oinsatt kan det ibland verka komplicerat. Tills nu. Här har vi samlat de viktigaste delarna på en tidslinje för att ge dig en överblick.
		</p>
		
		<br /> -->
		
		<!-- <section class="project-status clearfix">
		
			<div class="phase<?php if ($projectStatus > 0): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Projektering</h4>
			
			</div>
		
			<div class="phase<?php if ($projectStatus > 1): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Säljstart</h4>
			
			</div>
		
			<div class="phase<?php if ($projectStatus > 2): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Byggstart</h4>
			
			</div>
		
			<div class="phase<?php if ($projectStatus > 3): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Inredningsval</h4>
			
			</div>
		
			<div class="phase last<?php if ($projectStatus > 4): ?> active<?php endif; ?>">
			
				<div class="marker"></div>
				
				<h4>Inflytt</h4>
			
			</div>
		
		</section> -->
		
		<!-- <br /> -->

		 <?php 
		$subPages = new WP_Query('post_type=page&orderby=menu_order&order=ASC&posts_per_page=-1&post_parent='.$post->ID);
		
		while ($subPages->have_posts()): $subPages->the_post(); if ($post->post_name != 'parter'): ?> 
		
			<hr />
		
			<?php the_content(); ?>
		
		<?php endif; endwhile; ?>
		
		<?php if (!empty($googleMap)): ?>
		
			<!-- <hr /> -->
		
			<!-- <h4>Läget - bästa möjliga</h4> -->
			
			<?php echo $googleMap; ?>
		
		<?php endif; ?>
		
		<hr />
		
	<!-- 	<section class="all-facts">
		
			<h4>Snabba fakta</h4>
			
			<p>
				<strong>Ort: </strong> <span><?php echo get_option('factbox-city'); ?></span>
				<strong>Adress: </strong> <span><?php echo get_option('factbox-address'); ?></span>
				<strong>Antal hus: </strong> <span><?php echo get_option('factbox-houses'); ?></span>
				<strong>Antal lägenheter: </strong> <span><?php echo get_option('factbox-apartments'); ?></span>
				<strong>Antal rum: </strong> <span><?php echo get_option('factbox-roomcount'); ?></span>
				<strong>Storlek lägenheter: </strong> <span><?php echo get_option('factbox-sizeapt'); ?></span>
				<strong>Insats: </strong> <span><?php echo get_option('factbox-deposit'); ?></span>
				<strong>Månadsavgift: </strong> <span><?php echo get_option('factbox-fee'); ?></span>
				<strong>Balkonger: </strong> <span><?php echo get_option('factbox-balconies'); ?></span>
				<strong>Status: </strong> <span><?php echo get_option('factbox-status'); ?></span>
				<strong>Inflytt: </strong> <span><?php echo get_option('factbox-movein'); ?></span>
			</p>
		 -->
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