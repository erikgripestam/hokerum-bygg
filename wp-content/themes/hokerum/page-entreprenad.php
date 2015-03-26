<?php 
global $wpdb;

$postID = $post->ID;

$projectReferences = new WP_Query('post_type=referensjobb&avdelning=entreprenad&orderby=menu_order&order=ASC&posts_per_page=-1');

// Get child pages
$childPages = new WP_Query('post_type=page&orderby=menu_order&order=ASC&posts_per_page=-1&post_parent='.$post->ID);

// Filter into array
$catInfo = array();
$tempPages = array();
while ($childPages->have_posts()) {
	$childPages->the_post();

	$cats = wp_get_post_terms($post->ID, 'sidokategori');
	
	if (sizeof($cats) > 0) {
		foreach ($cats as $cat) {
		
			$catInfo[$cat->slug] = $cat;
			$tempPages[$cat->slug][] = $post;
		
		}
	}
}
$childPages = $tempPages;
ksort($childPages);
unset($tempPages);

query_posts('page_id='.$postID); 
the_post();

get_header(); ?>
		
			<header class="page-header entreprenad">
				<h1><?php the_title(); ?></h1>
				
				<?php wp_nav_menu(array( 'theme_location' => 'submenu-entreprenad', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
			</header>
		
			<section class="feature sub-feature">
			
				<?php
				$images = new WP_Query('post_type=frontbild&avdelning=entreprenad&orderby=menu_order&order=ASC&posts_per_page=-1');
				
				while ($images->have_posts()): $images->the_post();
				?>
				<div class="slide">
					<?php echo get_the_content(); ?>
				</div>
				<?php endwhile; ?>
			
			</section>
			
			<div class="clearfix"></div>
			
			<?php foreach ($childPages as $cat => $pages): ?>
			
				<header class="section-header entreprenad clearfix">
					
					<h2><?php echo $catInfo[$cat]->description; ?></h2>
					
				</header>
				
				<section class="items entreprenad clearfix">
				
				<?php $counter=1; foreach ($pages as $currentPage): ?>
				
					<?php 
					$images = getPostImages($currentPage->ID);
					
					$useContent = get_post_meta($currentPage->ID, 'page-useaspuff', true);
					$showPuffTitle = get_post_meta($currentPage->ID, 'page-showpufftitle', true);
					$excludeMobile = intval(get_post_meta($currentPage->ID, 'page-exclude-mobile', true));
					
					if ($excludeMobile && $_DEVICE->isMobile())
						continue;
					?>
				
					<article class="subpage<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
						<?php if ($useContent): ?>
						
							<?php
							setup_postdata($currentPage);
							$content = get_the_content();
							
							$doc = DOMDocument::loadHTML($content);
							$links = @$doc->getElementsByTagName('a');
							
							$link = false;
							if ($links->length > 0)
								$link = @$links->item(0)->getAttribute('href');
							?>
						
							<div class="wrapper">
						
						    <?php echo $content; ?>								
							
							<?php if ($showPuffTitle): ?>

								<?php if ($link): ?>
								<a href="<?php echo $link; ?>">
								<?php endif; ?>

								<span>
								    <?php echo get_the_title($currentPage->ID); ?>
								</span>
								
								<?php if ($link): ?>
								</a>
								<?php endif; ?>
								
							<?php endif; ?>
							
							</div>
						
						<?php else: ?>
						
						<a href="<?php echo get_permalink($currentPage->ID); ?>">
											
							<?php if (sizeof($images['Huvudbild']) > 0): ?>
							<img src="/assets/main/images/thumb.php?src=<?php echo $images['Huvudbild'][0]['guid']; ?>&w=448&h=200" alt="<?php echo get_the_title($currentPage->ID); ?>" title="<?php echo get_the_title($currentPage->ID); ?>" />
							<?php else: ?>
							<img src="http://placehold.it/448x200&text=<?php echo get_the_title($currentPage->ID); ?>" alt="<?php echo get_the_title($currentPage->ID); ?>" />
							<?php endif; ?>								
							
							<span>
							    <?php echo get_the_title($currentPage->ID); ?>
							</span>
						
						</a>

						<?php endif; ?>
					
					</article>
				
				<?php $counter++; endforeach; ?>
				
				</section>
				
			<?php endforeach; ?>
			
			<?php if ($projectReferences->post_count > 0): ?>
			
			<header class="section-header referenser clearfix">
				
				<h2>Referensprojekt - Några av alla våra projekt</h2>
				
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
						<img src="/assets/main/images/thumb.php?src=<?php echo $images['Huvudbild'][0]['guid']; ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
						<?php else: ?>
						<img src="http://placehold.it/448x200&text=<?php the_title(); ?>" alt="<?php the_title(); ?>" />
						<?php endif; ?>
						
						<span>
							<?php the_title(); ?> &ndash; <?php echo get_post_meta($post->ID, 'references-city', true); ?>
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