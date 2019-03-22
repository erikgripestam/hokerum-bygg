<?php
global $post;

get_header(); the_post();

$current_stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
$current_stage = (!$current_stage || empty($current_stage)) ? 1 : $current_stage;

$current_apt_id = $post->ID;

$images = get_field('images');

$aptStatus = get_post_meta($post->ID, 'apartment-status', true);

$sale = intval(get_post_meta($post->ID, 'apartment-deposit-sale', true));
$deposit = intval(get_post_meta($post->ID, 'apartment-deposit', true));

$interest_rate_qty = get_option('interest-rate-qty');

if ($interest_rate_qty) {

	$interest_rate_values = get_option('interest-rate-values');

	for ($i=0; $i<$interest_rate_qty; $i++) {
		if (empty($interest_rate_values[$i])) {
			$interest_rate_qty = false;
			break;
		}
	}

}

if ($interest_rate_qty) {

	$interest_rate_desc = get_option('interest-rate-desc');
	$interest_rate_values = get_option('interest-rate-values');

	$loan_sum = ($sale) ? ($sale * 0.85) : ($deposit * 0.85);
	$downpayment = ($sale) ? ($sale * 0.15) : ($deposit * 0.15);

	$month_pay = 0;
	$loan_parts = $loan_sum/$interest_rate_qty;
	for ($i=0; $i<$interest_rate_qty; $i++) {
		$month_pay += ($loan_parts * ( (floatval($interest_rate_values[$i]) / 100) * 0.7 ) );
	}

	$month_pay = round($month_pay/12);

}

if ($sale) {
	$discount = $deposit - $sale;

	$sale = number_format( $sale, 0, ',', ' ' );
	$discount = number_format( $discount, 0, ',', ' ' );
}
$deposit = number_format($deposit, 0, ',', ' ');
$fee = number_format(intval(get_post_meta($post->ID, 'apartment-fee', true)), 0, ',', ' ');

$show_discount = get_option('general-show-discount');
?>

	<section class="page-content">

		<section class="apartment" data-stage="<?php echo $current_stage; ?>">

			<nav class="apartment-objects">

				<a href="#" class="prev">&laquo; Föregående lägenhet</a>
				
				<a href="<?php echo get_bloginfo('home'); ?>" class="back">Tillbaka till lägenhetslistan</a>

				<a href="#" class="next">Nästa lägenhet &raquo;</a>

			</nav>

			<?php if ($images): ?>
			<div class="device-phone">

				<section class="image-gallery apartment-gallery">

					<section class="images">
						<nav class="clearfix gallery-nav">
							<ul>
								<?php foreach ($images as $image): ?>
								<li><?php echo $image['name']; ?></li>
								<?php endforeach; ?>
							</ul>
						</nav>
					</section>

			    	<div class="swiper-container">

			    		<div class="swiper-wrapper">

							<?php foreach ($images as $image): ?>
							<div class="swiper-slide gallery-slide">
								<img src="/assets/lagenheter/images/thumb.php?src=<?php echo getRealImagePath($image['image']['url']); ?>&w=688&h=400&zc=<?php if (in_array($image['name'], array('Planlösning', 'Läget'))): ?>2<?php else: ?>1<?php endif; ?>" alt="<?php echo $image['name']; ?>" data-name="<?php echo $image['name']; ?>">
							</div>
							<?php endforeach; ?>

			    		</div>

			    	</div>

			    </section>

			    <br /><br />

			</div>

			<div class="device-desktop device-tablet">

				<section class="images">

						<?php foreach ($images as $image): ?>

						<div class="image" data-src="<?php echo $image['image']['url']; ?>">
							<a href="<?php echo $image['image']['url']; ?>" class="href" target="_parent" title="<?php echo $image['name']; ?>">
								<img src="/assets/lagenheter/images/thumb.php?src=<?php echo getRealImagePath($image['image']['url']); ?>&w=1200&h=698&zc=<?php if (in_array($image['name'], array('Planlösning', 'Läget'))): ?>2<?php else: ?>1<?php endif; ?>&cc=ffffff&ct=0" alt="<?php echo $image['name']; ?>" data-name="<?php echo $image['name']; ?>">
							</a>
						</div>

						<?php endforeach; ?>

				</section>

			</div>
			<?php endif; ?>

			<section class="apartment-info">

				<h1>Lägenhet <?php the_title(); ?></h1>
				
				<?php $content = get_the_content(); if (!empty($content)): ?>

					<?php the_content(); ?>

				<?php endif; ?>

					
				<div class="pure-g pure-g__gutters">
					<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-md-1-2">
						<div class="pure__box--air">
				
							<h5>Lägenhetsfakta</h5>
							<table class="fact">
								<tr><td><strong>Hus:</strong></td><td><?php echo get_post_meta($post->ID, 'apartment-house', true); ?></td></tr>
								<tr><td><strong>Etapp:</strong></td><td><?php echo $current_stage; ?></td></tr>
								<tr><td><strong>Våning:</strong></td><td><?php echo get_post_meta($post->ID, 'apartment-floor', true); ?></td></tr>
								<tr><td><strong>Rum:</strong></td><td><?php echo get_post_meta($post->ID, 'apartment-rooms', true); ?> RoK</td></tr>
								<tr><td><strong>Storlek:</strong></td><td><?php echo get_post_meta($post->ID, 'apartment-size', true); ?> m<sup>2</sup></td></tr>
								
								<?php
								if ($aptStatus != 'Såld'):
									?>
									<tr class="price">
										<td>
											<?php if ($sale): ?>
												<strong>Ny insats:</strong><br>
												<?php if ($show_discount): ?><strong>Rabatt:</strong><br><?php endif; ?>
											<?php endif; ?>
											<strong>Insats:</strong>
										</td>
										<td>
											<?php if (!empty($sale)): ?>
												<?php echo $sale; ?> kr<br>
												<?php if ($show_discount): ?><?php echo $discount; ?> kr<br><?php endif; ?>
												<span class="strikethrough"><?php echo $deposit; ?> kr</span>
											<?php else: ?>
												<?php echo $deposit; ?> kr
											<?php endif; ?>
										</td>
									</tr>
								<?php endif; ?>
								
								
								<tr><td><strong>Månadsavgift:</strong></td><td><?php echo $fee; ?> kr</td></tr>
								
								<?php if ($balcony = get_post_meta($post->ID, 'apartment-balcony', true)): ?>
									<tr><td><strong>Balkong:</strong></td><td><?php echo $balcony; ?> m<sup>2</sup></td></tr>
								<?php else: ?>
								
								<tr><td><strong>Balkong:</strong></td><td>Nej</td></tr>
								<?php endif; ?>
								
								<tr><td><strong>Status:</strong></td><td><span class="status-<?php echo mb_strtolower($aptStatus); ?>"><?php echo $aptStatus; ?></span></td></tr>
								
								<?php if ($livingfee): ?>
								<tr><td colspan="2" class="asterisk">* = 4% ränta, amorteringsfritt, 15% kontantinsats</td></tr>
								<?php endif; ?>
							</table>
				
						</div><!-- .pure-box--air -->
					</div><!-- .pure-u -->

					<?php if ($interest_rate_qty && $aptStatus != 'Såld'): ?>
					<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-md-1-2">
						<div class="pure__box--air">
							
							<h5>Boendekostnad</h5>
							<div class="calculator">
								<span class="label"><?php echo get_post_meta($post->ID, 'apartment-rooms', true); ?> rum, <?php echo get_post_meta($post->ID, 'apartment-size', true); ?> m<sup>2</sup> </span><span class="sum"><?php if ($sale): ?><?php echo $sale; ?><?php else: ?><?php echo $deposit; ?><?php endif; ?>kr</span>
								<?php if ($sale && $show_discount): ?>
									<div class="discount">
										<span class="label">Rabatt</span><span class="sum"><?php echo $discount; ?> kr</span>
									</div>
								<?php endif; ?>
								<span class="label">Kontantinsats (15 %) <!--<span class="edit"><i class="fas fa-pencil"></i>ändra</span>--></span><span class="sum"><?php echo number_format($downpayment, 0, ',', ' '); ?> kr</span>
								<span class="label">Lån (85 %)</span><span class="sum"><?php echo number_format($loan_sum, 0, ',', ' '); ?> kr</span>
								<span class="label">Ränta efter skatteavdrag/mån</span><span class="sum"><?php echo number_format($month_pay, 0, ',', ' '); ?> kr</span>
								<span class="label">Månadsavgift till föreningen</span><span class="sum"><?php echo $fee; ?> kr</span>
								<hr />
								<span class="label total">Boendekostnad per månad*</span><span class="sum total"><?php echo number_format( $month_pay+intval(str_replace(' ', '', $fee)), 0, ',', ' '); ?> kr</span>
								
								<div class="description">
									<p>
										<?php echo nl2br($interest_rate_desc); ?>
									</p>
								</div>
							</div><!-- .calculator -->
						</div><!-- .pure-box--air -->
					</div><!-- .pure-u -->
					<?php endif; ?>
					
				</div><!-- .pure-g -->
					
				<?php if ($aptStatus != 'Såld'): ?>
					<br /><br />
					<p>
						<a class="btn btn--primary" href="<?php bloginfo('wpurl'); ?>/intresseanmalan/?aid=<?php echo $post->ID; ?>">Anmäl intresse på lgh <?php echo get_the_title(); ?> &raquo;</a>
					</p>
				<?php endif; ?>

			</section>

		</section>

		<?php require 'includes/apartment-list.php'; ?>

	</section>

<?php get_footer(); ?>
