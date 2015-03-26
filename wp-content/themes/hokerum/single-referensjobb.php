<?php 
$postID = $post->ID;
$images = getPostImages($postID);
$map = get_post_meta($post->ID, 'googlemap-data', true);

query_posts('pagename=referensjobb'); the_post();

get_header(); ?>

			<header class="page-header referenser">
				<h1><a href="/referensjobb/"><?php the_title(); ?></a></h1>
			
				<nav class="submenu">
					<ul>
						<li><a href="/referensjobb/?t=entreprenad">Entreprenad</a></li>
						<li><a href="/referensjobb/?t=bostadsratter">Bostadsrätter</a></li>
					</ul>
				</nav>
			</header>
				
			<article class="page referensprojekt">
			
				<?php query_posts('post_type=referensjobb&page_id='.$postID); the_post(); ?>
		
				<?php if (sizeof($images['Bildgalleri']) > 0): ?>
					
					<div class="device-desktop device-tablet">
					
						<section class="image-gallery clearfix">
					
						<?php foreach ($images['Bildgalleri'] as $img): ?>
							
							<div class="image">
							
								<a href="<?php echo $img['guid']; ?>" target="_blank" rel="shadowbox[Bildgalleri]">
									<img src="/assets/main/images/thumb.php?src=<?php echo $img['guid']; ?>&w=670&h=327&zc=1" alt="<?php bloginfo('name'); ?>" data-image="<?php echo $img['guid']; ?>" />
								</a>
								
								<?php if (!empty($img['desc'])): ?>
								<p>
									<?php echo $img['desc']; ?>
								</p>
								<?php endif; ?>
							
							</div>
						
						<?php endforeach; ?>		
						
						</section>
					
					</div>
					
					<div class="device-phone">
					
						<section class="image-gallery">
						
							<div class="swiper-container">
							
								<div class="swiper-wrapper">
								
									<?php foreach ($images['Bildgalleri'] as $img): ?>
							
									<div class="swiper-slide gallery-slide">
									
									    <img src="/assets/main/images/thumb.php?src=<?php echo $img['guid']; ?>&w=600&h=400&zc=2&cc=ffffff&ct=0" alt="<?php bloginfo('name'); ?>" data-image="<?php echo $img['guid']; ?>" />
									    
									    <?php if (!empty($img['desc'])): ?>
									    <p>
									    	<?php echo $img['desc']; ?>
									    </p>
									    <?php endif; ?>
									
									</div>
									
									<?php endforeach; ?>
								
								</div>
							
							</div>
							
							<div class="pagination"></div>
						
						</section>
					
					</div>
				
				<?php endif; ?>
				
				<h1><?php the_title(); ?></h1>
				
				<?php the_content(); ?>
			
				<?php if ($map): ?>
				
					<div class="google-map">
					<?php echo $map; ?>
					</div>
				
				<?php endif; ?>
			
			</article>

<?php get_footer(); ?>