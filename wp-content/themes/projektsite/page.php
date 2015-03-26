<?php 
$images = getPostImages($post->ID);

get_header(); ?>

	<section class="page-header"></section>

	<?php wp_nav_menu(array( 'theme_location' => 'submenu', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	
	<section class="page-content">
	
		<?php the_post(); the_content(); ?>
		
		<?php if (sizeof($images['Bildgalleri']) > 0): ?>
			
			<div class="device-desktop device-tablet">
			
				<section class="image-gallery">
			
				<?php foreach ($images['Bildgalleri'] as $img): ?>
				
					<?php
					$imageurl = getRealImagePath($img['guid']);
					?>
					
					<div class="image">
					
						<a href="<?php echo $imageurl; ?>" target="_blank" rel="shadowbox[Bildgalleri]">
							<img src="/assets/projektsite/images/thumb.php?src=<?php echo $imageurl; ?>&w=690&h=460&zc=2" alt="<?php bloginfo('name'); ?>" data-image="<?php echo $imageurl; ?>" />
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
			    			
			    			<?php
							$imageurl = getRealImagePath($img['guid']);
							?>
			    	
			    			<div class="swiper-slide gallery-slide">
			    			
			    			    <img src="/assets/projektsite/images/thumb.php?src=<?php echo $imageurl; ?>&w=690&h=460&zc=2" alt="<?php bloginfo('name'); ?>" data-image="<?php echo $imageurl; ?>" />
			    			    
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
	
	</section>

<?php get_footer(); ?>