<?php 
global $wpdb;

$projectsSelling = new WP_Query('post_type=bostadsrattsprojekt&projektstatus=under-forsaljning&orderby=menu_order&order=ASC&posts_per_page=-1');
$projectsPlanning = new WP_Query('post_type=bostadsrattsprojekt&projektstatus=planerat&orderby=menu_order&order=ASC&posts_per_page=-1');
$projectReferences = new WP_Query('post_type=referensjobb&avdelning=bostadsratter&orderby=menu_order&order=ASC&posts_per_page=-1');

get_header(); the_post(); ?>
		
			<header class="page-header bostadsratter">
				<h1><?php the_title(); ?></h1>
			
				<?php wp_nav_menu(array( 'theme_location' => 'submenu-bostadsratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
			</header>
		
			<section class="feature sub-feature">
			
				<?php
				$images = new WP_Query('post_type=frontbild&avdelning=bostadsratter&orderby=menu_order&order=ASC&posts_per_page=-1');
				
				while ($images->have_posts()): $images->the_post();
				?>
				<div class="slide">
					<?php echo get_the_content(); ?>
				</div>
				<?php endwhile; ?>
			
			</section>
			
			<div class="clearfix"></div>
			
			<?php if ($projectsSelling->post_count > 0): ?>
			
			<header class="section-header bostadsratter clearfix">
				
				<h2>Pågående projekt</h2>
				
			</header>
			
			<section class="items bostadsratter clearfix">
			
				<?php 
				$counter=1;
				while ($projectsSelling->have_posts()): $projectsSelling->the_post();
				
				$images = getPostImages($post->ID);
				$site = get_post_meta($post->ID, 'apartmentproject-site', true);
				unset($externalSite);
				
				if ($site > 0) {
					$sql = "SELECT b.domain basedomain, b.path, dm.domain
							FROM wp_blogs b
							LEFT OUTER JOIN wp_domain_mapping dm ON dm.blog_id = b.blog_id
							WHERE b.blog_id = {$site} AND (dm.active = 1 OR dm.active IS NULL)";
					list($row) = $wpdb->get_results($sql);
					
					$siteLink = (!empty($row->domain)) ? $row->domain : $row->basedomain.$row->path;
					$siteLink = 'http://' . $siteLink;
					$externalSite = true;
				} else {
					
					$link = get_post_meta($post->ID, 'apartmentproject-url', true);
					$gotoLink = get_post_meta($post->ID, 'apartmentproject-directlink', true);
					
					if (!empty($link) && intval($gotoLink) > 0)
						$siteLink = $link;
						
					if (strpos($siteLink, 'http://') === false && !empty($siteLink))
						$siteLink = 'http://' . $siteLink;
						
					if ($siteLink)
						$externalSite = true;
					
				}
				?>
				<article class="project<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
					<a href="<?php if ($siteLink): ?><?php echo $siteLink; ?><?php else: ?><?php the_permalink(); ?><?php endif; ?>"<?php if ($externalSite): ?> target="_blank"<?php endif; ?>>
				
						<?php if (sizeof($images['Huvudbild']) > 0): ?>
						<img src="/assets/main/images/thumb.php?src=<?php echo $images['Huvudbild'][0]['guid']; ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
						<?php else: ?>
						<img src="http://placehold.it/448x200&text=<?php the_title(); ?>" alt="<?php the_title(); ?>" />
						<?php endif; ?>
						
						<span>
							<?php the_title(); ?> &ndash; <?php echo get_post_meta($post->ID, 'apartmentproject-city', true); ?>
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
				<?php $counter++; unset($siteLink); endwhile; ?>
			
			</section>
			
			<?php endif; ?>
			
			<?php if ($projectsPlanning->post_count > 0): ?>
			
			<header class="section-header bostadsratter clearfix">
				
				<h2>Planerade</h2>
				
			</header>
			
			<section class="items bostadsratter clearfix">
			
				<?php 
				$counter=1;
				while ($projectsPlanning->have_posts()): $projectsPlanning->the_post();
				
				$images = getPostImages($post->ID);
				$site = get_post_meta($post->ID, 'apartmentproject-site', true);
				unset($externalSite);
				
				if ($site > 0) {
					$sql = "SELECT b.domain basedomain, b.path, dm.domain
							FROM wp_blogs b
							LEFT OUTER JOIN wp_domain_mapping dm ON dm.blog_id = b.blog_id
							WHERE b.blog_id = {$site} AND (dm.active = 1 OR dm.active IS NULL)";
					list($row) = $wpdb->get_results($sql);
					
					$siteLink = (!empty($row->domain)) ? $row->domain : $row->basedomain.$row->path;
					$siteLink = 'http://' . $siteLink;
					$externalSite = true;
				} else {
					
					$link = get_post_meta($post->ID, 'apartmentproject-url', true);
					$gotoLink = get_post_meta($post->ID, 'apartmentproject-directlink', true);
					
					if (!empty($link) && intval($gotoLink) > 0)
						$siteLink = $link;
						
					if (strpos($siteLink, 'http://') === false && !empty($siteLink))
						$siteLink = 'http://' . $siteLink;
						
					if ($siteLink)
						$externalSite = true;
					
				}
				?>
				<article class="project<?php if ($counter%2 == 0): ?> right<?php endif; ?>">
				
					<a href="<?php if ($siteLink): ?><?php echo $siteLink; ?><?php else: ?><?php the_permalink(); ?><?php endif; ?>"<?php if ($externalSite): ?> target="_blank"<?php endif; ?>>
				
						<?php if (sizeof($images['Huvudbild']) > 0): ?>
						<img src="/assets/main/images/thumb.php?src=<?php echo $images['Huvudbild'][0]['guid']; ?>&w=448&h=200" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" />
						<?php else: ?>
						<img src="http://placehold.it/448x200&text=<?php the_title(); ?>" alt="<?php the_title(); ?>" />
						<?php endif; ?>
						
						<span>
							<?php the_title(); ?> &ndash; <?php echo get_post_meta($post->ID, 'apartmentproject-city', true); ?>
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
				<?php $counter++; unset($siteLink); endwhile; ?>
			
			</section>
			
			<?php endif; ?>
			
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