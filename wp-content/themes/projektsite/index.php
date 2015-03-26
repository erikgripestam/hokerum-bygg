<?php 

// Find what images are available
$images = findUserImages();

// Get info puff link
$infopuffLink = get_option('images-infopuff-link');
if ($infopuffLink > 0) {
	$ipl = new WP_Query('page_id='.$infopuffLink);
	$ipl->the_post();
	$infolink = get_permalink();
}

get_header(); ?>
		
			<section class="feature">
			
				<?php 
				$frontimages = new WP_Query('post_type=frontbild&orderby=menu_order&order=ASC&posts_per_page=-1');
				
				while ($frontimages->have_posts()): $frontimages->the_post();
				?>
				<div class="slide">
					<?php echo get_the_content(); ?>
				</div>
				<?php endwhile; ?>
			
			</section>
			
			<section class="breaker"></section>
			
			<section class="highlights clearfix">
			
				<article class="highlight fact-box">
					
					<section class="fact-box">
						
						<h3>Snabba fakta</h3>
						
						<p>
							<strong>Ort: </strong> <?php echo get_option('factbox-city'); ?><br />
							<strong>Antal rum: </strong> <?php echo get_option('factbox-roomcount'); ?><br />
							<strong>Insats: </strong> <?php echo get_option('factbox-deposit'); ?><br />
							<strong>Månadsavgift: </strong> <?php echo get_option('factbox-fee'); ?><br />
							<strong>Inflytt: </strong> <?php echo get_option('factbox-movein'); ?> 
						</p>
						
						<p>
							<a href="<?php bloginfo('wpurl'); ?>/om-projektet/">Läs mer om projektet</a>
						</p>
						
					</section>
					
				</article>
			
				<article class="highlight">
					
					<a href="<?php bloginfo('wpurl'); ?>/lagenheter/">
						<?php if (array_key_exists('aptpuff', $images)): ?>
						<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['aptpuff']; ?>&h=175&w=227&zc=1&q=85" alt="Lägenheter" />
						<?php else: ?>
						<img src="http://placehold.it/227x175&text=Lägenheter" alt="" />
						<?php endif; ?>
					</a>
				
				</article>
			
				<article class="highlight">
					
					<a href="<?php bloginfo('wpurl'); ?>/dokument/">
						<?php if (array_key_exists('docpuff', $images)): ?>
						<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['docpuff']; ?>&h=175&w=227&zc=1" alt="Broschyr" />
						<?php else: ?>
						<img src="http://placehold.it/227x175&text=Broschyr" alt="" />
						<?php endif; ?>
					</a>
				
				</article>
			
				<article class="highlight highlight-right">
					
					<?php if ($infolink): ?>
					<a href="<?php echo $infolink; ?>">
					<?php endif; ?>
					
					<?php if (array_key_exists('infopuff', $images)): ?>
					<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff']; ?>&h=175&w=227&zc=1" alt="Broschyr" />
					<?php else: ?>
					<img src="http://placehold.it/227x175&text=Erbjudande" alt="" />
					<?php endif; ?>
					
					<?php if ($infolink): ?>
					</a>
					<?php endif; ?>
				
				</article>
			
			</section>
		
<?php get_footer(); ?>