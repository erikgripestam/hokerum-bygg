<?php
$images = get_field('images');

$aptStatus = get_post_meta($post->ID, 'apartment-status', true);

get_header(); the_post(); ?>

	<section class="page-content">

		<p>
			<a href="<?php echo get_bloginfo('home'); ?>">&laquo; Tillbaka till lägenhetslistan</a>
		</p>

		<section class="apartment">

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
