<?php

$old_image_setting = false;
$images = get_field('images');

if (!$images) {

	list($terms) = wp_get_post_terms($post->ID, 'planlosning');

	$aptInfo = $terms->description;
	$aptInfo = explode("\n", $aptInfo);
	foreach ($aptInfo as &$info)
		$info = explode(': ', $info);
	unset($info);

	$tmpInfo = array();
	foreach ($aptInfo as $info)
		$tmpInfo[$info[0]] = $info[1];

	$aptInfo = $tmpInfo;
	$aptStatus = get_post_meta($post->ID, 'apartment-status', true);

	$images = getPostImages($post->ID);

	$old_image_setting = true;

}

get_header(); the_post(); ?>

	<section class="page-content">

		<p>
			<a href="/">&laquo; Tillbaka till lägenhetslistan</a>
		</p>

		<section class="apartment">

			<div class="device-phone">

				<section class="image-gallery apartment-gallery">

					<section class="images">
						<nav class="clearfix gallery-nav">
							<ul>
								<?php if ($old_image_setting): ?>
									<?php foreach ($aptInfo as $key => $info): if ($key != 'Beskrivning'): ?>
									<li><?php echo $key; ?></li>
									<?php endif; endforeach; ?>
								<?php else: ?>
									<?php foreach ($images as $image): ?>
									<li><?php echo $image['name']; ?></li>
									<?php endforeach; ?>
								<?php endif; ?>
							</ul>
						</nav>
					</section>

			    	<div class="swiper-container">

			    		<div class="swiper-wrapper">

							<?php if ($old_image_setting): ?>
				    			<?php foreach ($aptInfo as $key => $info): ?>

									<?php if ($key != 'Beskrivning'): ?>

									<div class="swiper-slide gallery-slide">
										<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($info); ?>&w=688&h=400&zc=2" alt="<?php echo $key; ?>" data-name="<?php echo $key; ?>" />
									</div>

									<?php endif; ?>

								<?php endforeach; ?>
							<?php else: ?>
								<?php foreach ($images as $image): ?>
								<div class="swiper-slide gallery-slide">
									<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($image['image']['url']); ?>&w=688&h=400&zc=2" alt="<?php echo $image['name']; ?>" data-name="<?php echo $image['name']; ?>">
								</div>
								<?php endforeach; ?>
							<?php endif; ?>

			    		</div>

			    	</div>

			    </section>

			    <br /><br />

			</div>

			<div class="device-desktop device-tablet">

				<section class="images">

					<?php if ($old_image_setting): ?>
						<?php foreach ($aptInfo as $key => $info): ?>

							<?php if ($key != 'Beskrivning'): ?>

							<div class="image">
								<a href="<?php echo getRealImagePath($info); ?>" target="_blank" rel="shadowbox[apartment]">
									<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($info); ?>&w=688&h=400&zc=2" alt="<?php echo $key; ?>" data-name="<?php echo $key; ?>" />
								</a>
							</div>

							<?php endif; ?>

						<?php endforeach; ?>

						<?php if (sizeof($images['Bildgalleri']) > 0): ?>

							<?php foreach ($images['Bildgalleri'] as $img): ?>

							<div class="image">
								<a href="<?php echo getRealImagePath($img['guid']); ?>" target="_blank" rel="shadowbox[apartment]">
									<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($img['guid']); ?>&w=688&h=400&zc=2" alt="<?php echo $img['desc']; ?>" data-name="<?php echo $img['desc']; ?>" />
								</a>
							</div>

							<?php endforeach; ?>

						<?php endif; ?>
					<?php else: ?>
						<?php foreach ($images as $image): ?>

						<div class="image">
							<a href="<?php echo $image['image']['url']; ?>" class="href" target="_blank" rel="shadowbox[apartment]">
								<img src="/assets/projektsite/images/thumb.php?src=<?php echo getRealImagePath($image['image']['url']); ?>&w=688&h=400&zc=2" alt="<?php echo $image['name']; ?>" data-name="<?php echo $image['name']; ?>">
							</a>
						</div>

						<?php endforeach; ?>
					<?php endif; ?>

				</section>

			</div>

			<section class="apartment-info">

				<aside class="fact-box">
					<h3>Lägenhetsfakta</h3>

					<p>
						<strong>Hus: </strong> <?php echo get_post_meta($post->ID, 'apartment-house', true); ?><br />
						<strong>Etapp: </strong> <?php $stage = get_post_meta($post->ID, 'apartment-stage', true); $stage = !$stage ? 1 : $stage; echo $stage; ?><br />
						<strong>Våning: </strong> <?php echo get_post_meta($post->ID, 'apartment-floor', true); ?><br />
						<strong>Rum: </strong> <?php echo get_post_meta($post->ID, 'apartment-rooms', true); ?> RoK<br />
						<strong>Storlek: </strong> <?php echo get_post_meta($post->ID, 'apartment-size', true); ?> m<sup>2</sup><br />
						<?php if ($aptStatus != 'Såld'): ?><strong>Insats: </strong> <?php echo number_format(intval(get_post_meta($post->ID, 'apartment-deposit', true)), 0, ',', ' '); ?> kr<br /><?php endif; ?>
						<strong>Månadsavgift: </strong> <?php echo number_format(intval(get_post_meta($post->ID, 'apartment-fee', true)), 0, ',', ' '); ?> kr<br />
						<?php if ($livingfee = get_post_meta($post->ID, 'apartment-livingfee', true)): ?>
						<strong>Bokostnad*: </strong> <?php echo number_format(intval($livingfee)); ?> kr<br />
						<?php endif; ?>
						<?php if ($balcony = get_post_meta($post->ID, 'apartment-balcony', true)): ?>
						<strong>Balkong: </strong> <?php echo $balcony; ?> m<sup>2</sup><br />
						<?php else: ?>
						<strong>Balkong: </strong> Nej<br />
						<?php endif; ?>
						<strong>Status: </strong> <?php echo $aptStatus; ?>
						<?php if ($livingfee): ?>
						<br /><br />
						<small>* = 4% ränta, amorteringsfritt, 15% kontantinsats</small>
						<?php endif; ?>
					</p>
				</aside>

				<section class="info">

					<h1>Lägenhet <?php the_title(); ?></h1>

					<?php $content = get_the_content(); if (!empty($content)): ?>

						<?php the_content(); ?>

					<?php endif; ?>

					<?php if (isset($aptInfo['Beskrivning'])): ?>
					<p>
						<?php echo $aptInfo['Beskrivning']; ?>
					</p>
					<?php endif; ?>

					<?php if ($aptStatus != 'Såld'): ?>
					<p>
						<a href="<?php bloginfo('wpurl'); ?>/intresseanmalan/?aid=<?php echo $post->ID; ?>">Gör en intresseanmälan på denna lägenhet &raquo;</a>
					</p>
					<?php endif; ?>

				</section>

			</section>

		</section>

	</section>

<?php get_footer(); ?>
