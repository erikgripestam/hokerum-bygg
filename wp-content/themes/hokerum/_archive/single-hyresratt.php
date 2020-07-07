<?php 
$postID = $post->ID;
$images = getPostImages($postID);
$map = get_post_meta($postID, 'googlemap-data', true);

$aptData = array();
$aptData['premise'] = get_post_meta($post->ID, 'apartment-premise', true);
$aptData['floor'] = get_post_meta($post->ID, 'apartment-floor', true);
$aptData['rooms'] = get_post_meta($post->ID, 'apartment-rooms', true);
$aptData['area'] = get_post_meta($post->ID, 'apartment-area', true);
$aptData['rent'] = get_post_meta($post->ID, 'apartment-rent', true);
$aptData['heating'] = get_post_meta($post->ID, 'apartment-heating', true);
$aptData['access'] = get_post_meta($post->ID, 'apartment-access', true);
$aptData['aptnr'] = get_post_meta($post->ID, 'apartment-aptnr', true);
$aptData['address'] = get_post_meta($post->ID, 'apartment-address', true);
$aptData['contact'] = get_post_meta($post->ID, 'apartment-contact', true);

get_header(); ?>

			<header class="page-header hyresratter">
				<h1><a href="/hyresratter/"><?php the_title(); ?></a></h1>
			
				<?php wp_nav_menu(array( 'theme_location' => 'submenu-hyresratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
			</header>
				
			<article class="page hyresratter">
			
				<?php query_posts('post_type=hyresratt&page_id='.$postID); the_post(); ?>
				
				<section class="apartment">
						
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
					
					<section class="apartment-info">
					
						<aside class="fact-box">
							<h3>Lägenhetsfakta</h3>
						
							<p>
								<?php if (!empty($aptData['premise'])): ?><strong>Fastighet: </strong> <?php echo $aptData['premise']; ?><br /><?php endif; ?>
								<?php if (!empty($aptData['floor'])): ?><strong>Våning: </strong> <?php echo $aptData['floor']; ?><br /><?php endif; ?>
								<?php if (!empty($aptData['rooms'])): ?><strong>Rum: </strong> <?php echo $aptData['rooms']; ?><br /><?php endif; ?>
								<?php if (!empty($aptData['area'])): ?><strong>Yta: </strong> <?php echo $aptData['area']; ?> m<sup>2</sup><br /><?php endif; ?>
								<?php if (!empty($aptData['rent'])): ?><strong>Hyra: </strong> <?php echo $aptData['rent']; ?> kr/mån<br /><?php endif; ?>
								<?php if (!empty($aptData['heating'])): ?><strong>Varmhyra: </strong> <?php echo $aptData['heating']; ?><br /><?php endif; ?>
								<?php if (!empty($aptData['access'])): ?><strong>Tillträde: </strong> <?php echo $aptData['access']; ?><br /><?php endif; ?>
								<?php if (!empty($aptData['aptnr'])): ?><strong>Lägenhetsnr: </strong> <?php echo $aptData['aptnr']; ?><br /><?php endif; ?>
								<?php if (!empty($aptData['address'])): ?><br /><strong>Adress</strong><br /><?php echo nl2br($aptData['address']); ?><br /><?php endif; ?>
								<?php if (!empty($aptData['contact'])): ?><br /><strong>Kontaktperson</strong><br /><?php echo nl2br($aptData['contact']); ?><?php endif; ?>
							</p>
						</aside>
						
						<section class="info">
						
							<h1><?php the_title(); ?></h1>
							
							<?php the_content(); ?>
							
							<p>
								<a href="<?php bloginfo('wpurl'); ?>/hyresratter/intresseanmalan/?aid=<?php echo $post->ID; ?>">Gör en intresseanmälan på denna lägenhet &raquo;</a>
							</p>
						
						</section>
					
					</section>
				
				</section>
			
			</article>

<?php get_footer(); ?>