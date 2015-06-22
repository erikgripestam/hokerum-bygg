<?php 
global $wpdb;

$apartmentsFree = new WP_Query('post_type=hyresratt&lagenhetsstatus=ledig&orderby=menu_order&order=ASC&posts_per_page=-1');

get_header(); the_post(); ?>
		
			<header class="page-header hyresratter">
				<h1><?php the_title(); ?></h1>
			
				<?php wp_nav_menu(array( 'theme_location' => 'submenu-hyresratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
			</header>
		
			<section class="feature sub-feature">
			
				<?php
				$images = new WP_Query('post_type=frontbild&avdelning=hyresratter&orderby=menu_order&order=ASC&posts_per_page=-1');
				
				while ($images->have_posts()): $images->the_post();
				?>
				<div class="slide">
					<?php echo get_the_content(); ?>
				</div>
				<?php endwhile; ?>
			
			</section>
			
			<div class="clearfix"></div>
			
			<?php if ($apartmentsFree->post_count == 0): ?>
			
				<header class="section-header hyresratter clearfix">
				
					<h2>Inga lediga bostäder</h2>
					
				</header>
			
				<p class="no-free">
					<?php echo get_option('hb-no-free-apartments'); ?>
				</p>
			
			<?php endif; ?>
			
			<?php if ($apartmentsFree->post_count > 0): ?>
			
			<header class="section-header hyresratter clearfix">
				
				<h2>Lediga bostäder</h2>
				
			</header>
			
			<section class="items hyresratter clearfix">
			
				<?php 
				$counter=1;
				while ($apartmentsFree->have_posts()): $apartmentsFree->the_post();
				
				$images = getPostImages($post->ID);
				?>
				<article class="subpage<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
					<a href="<?php if ($siteLink): ?><?php echo $siteLink; ?><?php else: ?><?php the_permalink(); ?><?php endif; ?>">
				
						<?php if (sizeof($images['Huvudbild']) > 0): ?>
						<img src="/assets/fastigheter/images/thumb.php?src=<?php echo getRealImagePath($images['Huvudbild'][0]['guid']); ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
						<?php else: ?>
						<img src="http://placehold.it/448x200&text=<?php the_title(); ?>" alt="<?php the_title(); ?>" />
						<?php endif; ?>
						
						<span>
							<?php the_title(); ?>
						</span>
					
					</a>
				
				</article>
				<?php $counter++; endwhile; ?>
			
			</section>
			
			<?php endif; ?>
		
<?php get_footer(); ?>