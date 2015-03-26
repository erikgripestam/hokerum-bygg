<?php 
$postID = $post->ID;
$images = getPostImages($postID);
$map = get_post_meta($postID, 'googlemap-data', true);

$premiseData = array();
$premiseData['area'] = get_post_meta($post->ID, 'premise-area', true);
$premiseData['rent'] = get_post_meta($post->ID, 'premise-rent', true);
$premiseData['rentyear'] = get_post_meta($post->ID, 'premise-rentyear', true);
$premiseData['access'] = get_post_meta($post->ID, 'premise-access', true);
$premiseData['address'] = get_post_meta($post->ID, 'premise-address', true);
$premiseData['contact'] = get_post_meta($post->ID, 'premise-contact', true);

get_header(); ?>

			<header class="page-header lokaler">
				<h1><a href="/lokaler/"><?php the_title(); ?></a></h1>
			
				<?php wp_nav_menu(array( 'theme_location' => 'submenu-lokaler', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
			</header>
				
			<article class="page lokaler">
			
				<?php query_posts('post_type=lokal&page_id='.$postID); the_post(); ?>
				
				<section class="premise apartment">
						
					<?php if (sizeof($images['Bildgalleri']) > 0): ?>
					
						<div class="device-desktop device-tablet">
					
							<section class="image-gallery clearfix">
						
							<?php foreach ($images['Bildgalleri'] as $img): ?>
								
								<div class="image">
								
									<a href="<?php echo $img['guid']; ?>" target="_blank" rel="shadowbox[Bildgalleri]">
										<img src="/assets/fastigheter/images/thumb.php?src=<?php echo getRealImagePath($img['guid']); ?>&w=670&h=327&zc=1" alt="<?php bloginfo('name'); ?>" data-image="<?php echo getRealImagePath($img['guid']); ?>" />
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
										
										    <img src="/assets/fastigheter/images/thumb.php?src=<?php echo getRealImagePath($img['guid']); ?>&w=600&h=400&zc=2&cc=ffffff&ct=0" alt="<?php bloginfo('name'); ?>" data-image="<?php echo getRealImagePath($img['guid']); ?>" />
										    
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
					
					<section class="apartment-info">
					
						<aside class="fact-box premise">
							<h3>Lokalfakta</h3>
						
							<p>
								<?php if (!empty($premiseData['area'])): ?><strong>Yta: </strong> <?php echo $premiseData['area']; ?> m<sup>2</sup><br /><?php endif; ?>
								<?php if (!empty($premiseData['rent'])): ?><strong>Hyra/mån: </strong> <?php echo $premiseData['rent']; ?> kr/mån<br /><?php endif; ?>
								<?php if (!empty($premiseData['rent'])): ?><strong>Hyra/år: </strong> <?php echo $premiseData['rent']; ?> kr/mån<br /><?php endif; ?>
								<?php if (!empty($premiseData['access'])): ?><strong>Tillträde: </strong> <?php echo $premiseData['access']; ?><br /><?php endif; ?>
								<?php if (!empty($premiseData['address'])): ?><br /><strong>Adress</strong><br /><?php echo nl2br($premiseData['address']); ?><br /><?php endif; ?>
								<?php if (!empty($premiseData['contact'])): ?><br /><strong>Kontaktperson</strong><br /><?php echo nl2br($premiseData['contact']); ?><?php endif; ?>
							</p>
						</aside>
						
						<section class="info">
						
							<h1><?php the_title(); ?></h1>
							
							<?php the_content(); ?>
							
							<p>
								<a href="<?php bloginfo('wpurl'); ?>/lokaler/intresseanmalan/?pid=<?php echo $post->ID; ?>">Gör en intresseanmälan på denna lokal &raquo;</a>
							</p>
						
						</section>
					
					</section>
				
				</section>
			
			</article>

<?php get_footer(); ?>