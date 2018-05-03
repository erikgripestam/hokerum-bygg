<?php
$images = get_field('images');

/*
if (!$images) {
	$images = [
		[
			'name' => 'Ingen bild',
			'type' => 'no-image',
			'image' => [
				'url' => 'http://placehold.it/1200x600'
			]
		]
	];
}
*/

$aptStatus = get_post_meta($post->ID, 'apartment-status', true);

get_header(); the_post();

$current_stage = intval(get_post_meta($post->ID, 'apartment-stage', true));
$current_stage = (!$current_stage || empty($current_stage)) ? 1 : $current_stage;
?>

	<section class="page-content">

		<p>
			<a href="<?php echo get_bloginfo('home'); ?>">&laquo; Tillbaka till lägenhetslistan</a>
		</p>

		<section class="apartment">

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
								<img src="/assets/lagenheter/images/thumb.php?src=<?php echo getRealImagePath($image['image']['url']); ?>&w=688&h=400&zc=<?php if ($image['name'] == 'Planlösning'): ?>2<?php else: ?>1<?php endif; ?>" alt="<?php echo $image['name']; ?>" data-name="<?php echo $image['name']; ?>">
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
							<a href="<?php echo $image['image']['url']; ?>" class="href" target="_blank">
								<img src="/assets/lagenheter/images/thumb.php?src=<?php echo getRealImagePath($image['image']['url']); ?>&w=1200&h=698&zc=<?php if ($image['name'] == 'Planlösning'): ?>2<?php else: ?>1<?php endif; ?>&cc=ffffff&ct=0" alt="<?php echo $image['name']; ?>" data-name="<?php echo $image['name']; ?>">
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
		
									$sale = number_format(intval(get_post_meta($post->ID, 'apartment-deposit-sale', true)), 0, ',', ' ');
									$deposit = number_format(intval(get_post_meta($post->ID, 'apartment-deposit', true)), 0, ',', ' ');
									?>
									<tr>
										<td>
											<?php if ($sale): ?>
												<strong>Ny insats:</strong><br>
											<?php endif; ?>
											<strong>Insats:</strong>
										</td>
										<td>
											<?php if (!empty($sale)): ?>
												<?php echo $sale; ?> kr<br />
												<span class="strikethrough"><?php echo $deposit; ?> kr</span>
											<?php else: ?>
												<?php echo $deposit; ?> kr
											<?php endif; ?>
										</td>
									</tr>
								<?php endif; ?>
								
								
								<tr><td><strong>Månadsavgift:</strong></td><td><?php echo number_format(intval(get_post_meta($post->ID, 'apartment-fee', true)), 0, ',', ' '); ?> kr</td></tr>
								
								<?php if ($livingfee = get_post_meta($post->ID, 'apartment-livingfee', true)): ?>
									<tr><td><strong>Bokostnad *:</strong></td><td><?php echo number_format(intval($livingfee)); ?> kr</td></tr>
								<?php endif; ?>
								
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
					
					<div class="pure-u-1-1 pure-u-sm-1-1 pure-u-md-1-2">
						<div class="pure__box--air">
							
							<h5>Boendekostnad</h5>
							<div class="calculator">
								<span class="label">2 rum, 55 kvm</span><span class="sum">1 475 000 kr</span>
								<span class="label">Kontantinsats (15 %) <span class="edit"><i class="fas fa-pencil"></i>ändra</span></span><span class="sum">221 250 kr</span>
								<span class="label">Lån (85 %)</span><span class="sum">1 253 750 kr</span>
								<span class="label">Ränta efter skatteavdrag/mån</span><span class="sum">1 560 kr</span>
								<span class="label">Månadsavgift till föreningen</span><span class="sum">3 093 kr</span>
								<hr />
								<span class="label total">Boendekostnad per månad*</span><span class="sum total">4 653 kr</span>
								
								<div class="description"><p>I månadsavgiften ingår värme, vatten, sophämtning, ekonomisk förvaltning och fastighetsförsäkring. Kostnad för hushållsel, tv, telefoni, bredband och amortering tillkommer.</p>

<p>Lånet är uppdelat i tre lika stora delar med 3-månadersränta på 2,05 %, 2-årsränta på 2,05 % och 5-årsränta på 2,30 %, per 2017-07-04.</p>

<p>Vill du räkna med andra räntor eller uppdelningar, besök din egen banks hemsida.</p></div>
							</div><!-- .calculator -->
						</div><!-- .pure-box--air -->
					</div><!-- .pure-u -->
					
				</div><!-- .pure-g -->
					
					
					
					
					<?php if ($aptStatus != 'Såld'): ?>
						<br /><br />
						<p>
							<a class="btn btn--primary" href="<?php bloginfo('wpurl'); ?>/intresseanmalan/?aid=<?php echo $post->ID; ?>">Gör en intresseanmälan på lägenhet <?php echo get_the_title(); ?> &raquo;</a>
						</p>
					<?php endif; ?>
				

			</section>

		</section>

		<?php require 'includes/apartment-list.php'; ?>

	</section>

<?php get_footer(); ?>
