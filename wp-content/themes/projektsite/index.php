<?php 

// Find what images are available
$images = findUserImages();

// Get info puff link
$infolink = getSavedLink('images-infopuff-link');
$infolink2 = getSavedLink('images-infopuff-2-link');
$infolinkMobile = getSavedLink('images-infopuff-link-mobile');
$infolinkMobile2 = getSavedLink('images-infopuff-2-link-mobile');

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

				<?php if (!array_key_exists('aptpuff', $images)): // New column layout ?>

					<?php if ($countdownYear && ($timeLeft > 0) && array_key_exists('countdown', $images)): // If countdown ?>

						<?php require 'includes/countdown.php'; ?>

					<?php else: // Info images ?>

						<?php if (!array_key_exists('infopuff-2', $images)): // Single image layout ?>

							<?php require 'includes/firstpage-single-column-layout.php'; ?>

						<?php else: // Split layout ?>

							<?php require 'includes/firstpage-two-column-layout.php'; ?>

						<?php endif; ?>

					<?php endif; ?>

				<?php else: // Old three column layout ?>

					<?php require 'includes/firstpage-three-column-layout.php'; ?>

				<?php endif; ?>

			</section>
		
<?php get_footer(); ?>