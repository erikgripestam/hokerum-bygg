<?php 
global $wpdb;

$premisesFree = new WP_Query('post_type=lokal&lokaltyp=enskild&orderby=menu_order&order=ASC&posts_per_page=-1');
$premisesBRF = new WP_Query('post_type=lokal&lokaltyp=brf-projekt&orderby=menu_order&order=ASC&posts_per_page=-1');
$premisesReferences = new WP_Query('post_type=referensjobb&avdelning=lokaler&orderby=menu_order&order=ASC&posts_per_page=-1');

get_header(); the_post(); ?>
		
			<header class="page-header lokaler">
				<h1><?php the_title(); ?></h1>
			
				<?php wp_nav_menu(array( 'theme_location' => 'submenu-lokaler', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
			</header>
		
			<section class="feature sub-feature">
			
				<?php
				$images = new WP_Query('post_type=frontbild&avdelning=lokaler&orderby=menu_order&order=ASC&posts_per_page=-1');
				
				while ($images->have_posts()): $images->the_post();
				?>
				<div class="slide">
					<?php echo get_the_content(); ?>
				</div>
				<?php endwhile; ?>
			
			</section>
			
			<div class="clearfix"></div>
			
			<?php if ($premisesFree->post_count == 0 && $premisesBRF->post_count == 0): ?>
			
				<header class="section-header lokaler clearfix">
				
					<h2>Inga lediga lokaler </h2>
					
				</header>
			
				<p class="no-free">
					<?php echo get_option('hb-no-free-premises'); ?>
				</p>
			
			<?php endif; ?>
			
			<?php if ($premisesFree->post_count > 0): ?>
			
			<header class="section-header lokaler clearfix">
				
				<h2>Lediga lokaler</h2>
				
			</header>
			
			<section class="items lokaler clearfix">
			
				<?php 
				$counter=1;
				while ($premisesFree->have_posts()): $premisesFree->the_post();
				
				$images = getPostImages($post->ID);
				?>
				<article class="subpage<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
					<a href="<?php if ($siteLink): ?><?php echo $siteLink; ?><?php else: ?><?php the_permalink(); ?><?php endif; ?>">
				
						<?php if (sizeof($images['Huvudbild']) > 0): ?>
						<img src="/assets/main/images/thumb.php?src=<?php echo $images['Huvudbild'][0]['guid']; ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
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
			
			<?php ob_start(); ?>
			
			<?php if ($premisesBRF->post_count > 0): ?>
			
			<header class="section-header lokaler clearfix">
				
				<h2>Lokaler i bostadsrättsprojekt</h2>
				
			</header>
			
			<section class="items lokaler clearfix">
			
				<?php 
				$counter=1;
				while ($premisesBRF->have_posts()): $premisesBRF->the_post();
				
				$images = getPostImages($post->ID);
				$siteLink = get_post_meta($post->ID, 'premise-brflink', true);
				?>
				<article class="subpage<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
					<a href="<?php if ($siteLink): ?><?php echo $siteLink; ?><?php else: ?><?php the_permalink(); ?><?php endif; ?>"<?php if ($siteLink): ?> target="_blank"<?php endif; ?>>
				
						<?php if (sizeof($images['Huvudbild']) > 0): ?>
						<img src="http://www.hokerumbygg.se/assets/main/images/thumb.php?src=<?php echo $images['Huvudbild'][0]['guid']; ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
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
			
			<?php 
			$data = ob_get_clean();
			
			$file = ABSPATH . 'datacache/brf-premises.dat';
			$fh = fopen($file, 'w+');
			fwrite($fh, $data);
			fclose($fh);
			
			echo $data;
			?>
			
			<?php if ($premisesReferences->post_count > 0): ?>
			
			<header class="section-header referenser clearfix">
				
				<h2>Referensjobb - Några av alla våra projekt</h2>
				
			</header>
			
			<section class="items referenser clearfix">
			
				<?php 
				$counter=1;
				while ($premisesReferences->have_posts()): $premisesReferences->the_post();
				
				$images = getPostImages($post->ID);
				?>
				<article class="project<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
					<a href="<?php if ($siteLink): ?><?php echo $siteLink; ?><?php else: ?><?php the_permalink(); ?><?php endif; ?>">
				
						<?php if (sizeof($images['Huvudbild']) > 0): ?>
						<img src="/assets/main/images/thumb.php?src=<?php echo $images['Huvudbild'][0]['guid']; ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
						<?php else: ?>
						<img src="http://placehold.it/448x200&text=<?php the_title(); ?>" alt="<?php the_title(); ?>" />
						<?php endif; ?>
						
						<span>
							<?php the_title(); ?> &ndash; <?php echo get_post_meta($post->ID, 'references-city', true); ?>
						</span>
					
					</a>
				
				</article>
				<?php $counter++; endwhile; ?>
			
			</section>
			
			<?php endif; ?>
		
<?php get_footer(); ?>