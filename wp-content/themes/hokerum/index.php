<?php get_header(); ?>
		
			<div class="device-desktop device-tablet">
		
				<section class="feature">
				
					<?php
					$images = new WP_Query('post_type=frontbild&avdelning=generellt&orderby=menu_order&order=ASC&posts_per_page=-1');
					
					while ($images->have_posts()): $images->the_post();
					?>
					<div class="slide">
						<?php echo get_the_content(); ?>
					</div>
					<?php endwhile; ?>
				
				</section>
				
				<section class="breaker"></section>
				
				<section class="highlights clearfix">
				
					<?php
					$puffs = new WP_Query('avdelning=skrivbord-surfplatta&post_type=frontpuff&orderby=menu_order&order=ASC&posts_per_page=-1');
					
					$counter=1;
					while ($puffs->have_posts()): $puffs->the_post();
					
					$terms = wp_get_post_terms($post->ID, 'avdelning');
					foreach ($terms as $t) {
						if ($t->parent == 0) {
							$terms = $t;
							break;
						}
					}
					?>			
					<article class="highlight highlight-<?php echo $terms->slug; ?><?php if ($counter%4 == 0): ?> highlight-right<?php endif; ?>">
					
						<?php echo get_the_content(); ?>
						
						<p>
							<span><?php echo $terms->name; ?></span>
							<?php echo get_the_excerpt(); ?>
						</p>
										
					</article>
					<?php $counter++; endwhile; ?>
				
				</section>
			
			</div>
			
			<div class="device-phone">
			
				<div class="startpage-mobile">
				
					<?php
					$puffs = new WP_Query('avdelning=mobiltelefon&post_type=frontpuff&orderby=menu_order&order=ASC&posts_per_page=-1');
					
					$counter=1;
					while ($puffs->have_posts()): $puffs->the_post();
					
					$terms = wp_get_post_terms($post->ID, 'avdelning');
					foreach ($terms as $t) {
						if ($t->parent == 0) {
							$terms = $t;
							break;
						}
					}
					?>			
					<div class="box box-<?php echo $terms->slug; ?>">
					
						<?php
						$image = get_field('image');
						$link = get_field('link');
						?>
						
						<?php if ($link): ?><a href="<?php echo $link; ?>"><?php endif; ?>
						
						<img src="<?php echo $image['url']; ?>" alt="" />
						
						<h3><?php the_field('title'); ?></h3>
						
						<?php if ($link): ?></a><?php endif; ?>
						
						<?php the_content(); ?>
										
					</div>
					<?php $counter++; endwhile; ?>
				
				</div>
			
			</div>
		
<?php get_footer(); ?>