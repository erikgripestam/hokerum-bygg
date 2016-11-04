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

// Get info puff mobile link
$infopuffLinkMobile = get_option('images-infopuff-link-mobile');
if ($infopuffLinkMobile > 0) {
	$ipl = new WP_Query('page_id='.$infopuffLinkMobile);
	$ipl->the_post();
	$infolinkMobile = get_permalink();
}

// Information about stages
$stages = get_option('factbox-stages');
$stages = !$stages ? 1 : $stages;
$fact_city = get_option('factbox-city');
$fact_roomcount = get_option('factbox-roomcount');
$fact_deposit = get_option('factbox-deposit');
$fact_fee = get_option('factbox-fee');
$fact_movein = get_option('factbox-movein');
$fact_city = !is_array($fact_city) ? array($fact_city) : $fact_city;
$fact_roomcount = !is_array($fact_roomcount) ? array($fact_roomcount) : $fact_roomcount;
$fact_deposit = !is_array($fact_deposit) ? array($fact_deposit) : $fact_deposit;
$fact_fee = !is_array($fact_fee) ? array($fact_fee) : $fact_fee;
$fact_movein = !is_array($fact_movein) ? array($fact_movein) : $fact_movein;

// Get countdown date information
date_default_timezone_set('Europe/Stockholm');
$countdownYear = get_option('countdown-year') ? intval(get_option('countdown-year')) : false;
$countdownMonth = get_option('countdown-month') ? intval(get_option('countdown-month')) : false;
$countdownDay = get_option('countdown-day') ? intval(get_option('countdown-day')) : false;
$countdownHour = get_option('countdown-hour') ? intval(get_option('countdown-hour')) : false;
$countdownMinute = get_option('countdown-minute') ? intval(get_option('countdown-minute')) : false;
$countdownTS = strtotime("{$countdownYear}-{$countdownMonth}-{$countdownDay} {$countdownHour}:{$countdownMinute}");
$nowTS = time();
$timeLeft = $countdownTS - $nowTS;

// Get countdown text
$countdownDescription = get_option('countdown-description');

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
						
						<?php if ($stages > 1): ?>
						<?php for ($i=1; $i<=$stages; $i++): ?><h3>Snabba fakta, etapp <?php echo $i; ?></h3><?php endfor; ?>
						<?php else: ?>
						<h3>Snabba fakta</h3>
						<?php endif; ?>
						
						<?php if ($stages > 1): ?>
						<p class="fact-stage-select">
							Etapp: <?php for ($i=0; $i<$stages; $i++): ?><a href="#"><?php echo ($i+1); ?></a> <?php endfor; ?>
						</p>
						<?php endif; ?>
						
						<div class="quick-facts">
							<?php for ($i=0; $i<$stages; $i++): ?>
							<p>
								<strong>Ort: </strong> <?php echo $fact_city[$i]; ?><br />
								<strong>Antal rum: </strong> <?php echo $fact_roomcount[$i]; ?><br />
								<strong>Insats: </strong> <?php echo $fact_deposit[$i]; ?><br />
								<strong>Månadsavgift: </strong> <?php echo $fact_fee[$i]; ?><br />
								<strong>Inflytt: </strong> <?php echo $fact_movein[$i]; ?> 
							</p>
							<?php endfor; ?>
						</div>
						
						<p>
							<a href="<?php bloginfo('wpurl'); ?>/om-projektet/">Läs mer om projektet</a>
						</p>
						
					</section>
					
				</article>

				<?php if (!array_key_exists('aptpuff', $images)): ?>
			
					<article class="highlight wide highlight-right">

						<?php if ($countdownYear && ($timeLeft > 0) && array_key_exists('countdown', $images)): ?>

							<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['countdown']; ?>&h=350&w=1382&zc=1" alt="Nedräkningsbild" />

						<?php else: ?>

							<?php if ($infolink): ?>
							<a href="<?php echo $infolink; ?>">
							<?php endif; ?>

							<?php if (array_key_exists('infopuff', $images)): ?>
							<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff']; ?>&h=350&w=1382&zc=1" alt="Information" />
							<?php else: ?>
							<img src="http://placehold.it/1382x350&text=Information" alt="" />
							<?php endif; ?>

							<?php if ($infolink): ?>
							</a>
							<?php endif; ?>

						<?php endif; ?>

						<?php if ($countdownYear && ($timeLeft > 0)): ?>
							<div class="countdown-text">
								<p>
									<?php echo $countdownDescription; ?>
								</p>
							</div>
						<?php endif; ?>

					</article>

					<article class="highlight highlight-full device-phone">

						<?php if ($countdownYear && ($timeLeft > 0) && array_key_exists('countdown-mobile', $images)): ?>

							<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['countdown-mobile']; ?>&w=1080" alt="Nedräkningsbild" />

						<?php else: ?>

							<?php if ($infolinkMobile): ?>
								<a href="<?php echo $infolinkMobile; ?>">
							<?php endif; ?>

							<?php if (array_key_exists('infopuff-mobile', $images)): ?>
								<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff-mobile']; ?>&w=1080" alt="Information" />
							<?php else: ?>
								<img src="http://placehold.it/1080x500&text=Information" alt="" />
							<?php endif; ?>

							<?php if ($infolinkMobile): ?>
								</a>
							<?php endif; ?>

						<?php endif; ?>

						<?php if ($countdownYear && ($countdownTS > time())): ?>
							<div class="countdown-text">
								<p>
									<?php echo $countdownDescription; ?>
								</p>
							</div>
						<?php endif; ?>

					</article>

					<?php if ($countdownYear && ($timeLeft > 0)): ?>
						<div class="countdown" data-time="<?php echo $timeLeft; ?>"<?php if (isset($_GET['test-countdown'])): ?> data-test="yes"<?php endif; ?>>
							<div class="counter countdown-days">
								<span class="value">00</span>
								<span class="title">dagar</span>
							</div>
							<div class="counter countdown-hours">
								<span class="value">00</span>
								<span class="title">timmar</span>
							</div>
							<div class="counter countdown-minutes">
								<span class="value">00</span>
								<span class="title">minuter</span>
							</div>
							<div class="counter countdown-seconds">
								<span class="value">00</span>
								<span class="title">sekunder</span>
							</div>
						</div>
						<div class="countdown-data">
							<?php echo hb_after_countdown(); ?>
						</div>
					<?php endif; ?>

				<?php else: ?>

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

				<?php endif; ?>
			
			</section>
		
<?php get_footer(); ?>