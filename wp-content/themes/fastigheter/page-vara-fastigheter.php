<?php 
global $wpdb;

$projectReferences = new WP_Query('post_type=fastighet&orderby=menu_order&order=ASC&posts_per_page=-1');

get_header(); the_post(); ?>
		
			<header class="page-header referenser">
				<h1><a href="/vara-fastigheter/"><?php the_title(); ?></a></h1>
			</header>
		
			<section class="feature sub-feature">
			
				<?php
				$images = new WP_Query('post_type=frontbild&avdelning=vara-fastigheter&orderby=menu_order&order=ASC&posts_per_page=-1');
				
				while ($images->have_posts()): $images->the_post();
				?>
				<div class="slide">
					<?php echo get_the_content(); ?>
				</div>
				<?php endwhile; ?>
			
			</section>
			
			<div class="clearfix"></div>
			
			<?php if ($projectReferences->post_count > 0): ?>
			
			<header class="section-header referenser clearfix">
				
				<h2>Fastigheter</h2>
				
			</header>
			
			<section class="items referenser clearfix">
			
				<?php 
				$counter=1;
				while ($projectReferences->have_posts()): $projectReferences->the_post();
				
				$images = getPostImages($post->ID);
				?>
				<article class="project<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
					<a href="<?php if ($siteLink): ?><?php echo $siteLink; ?><?php else: ?><?php the_permalink(); ?><?php endif; ?>">
				
						<?php if (sizeof($images['Huvudbild']) > 0): ?>
						<img src="/assets/fastigheter/images/thumb.php?src=<?php echo getRealImagePath($images['Huvudbild'][0]['guid']); ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
						<?php else: ?>
						<img src="http://placehold.it/448x200&text=<?php the_title(); ?>" alt="<?php the_title(); ?>" />
						<?php endif; ?>
						
						<span>
							<?php the_title(); ?> &ndash; <?php the_field('city'); ?>
							<?php
							$excerpt = get_the_excerpt();
							
							if (!empty($excerpt) && strpos($excerpt, '[...]') === false):
							?>
							<span class="description">
								<?php echo $excerpt; ?>
							</span>
							<?php endif; ?>
						</span>
					
					</a>
				
				</article>
				<?php $counter++; endwhile; ?>
			
			</section>
			
			<?php endif; ?>
			
		
<?php get_footer(); ?>