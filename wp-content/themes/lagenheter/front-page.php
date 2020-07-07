<?php
/**
 * Template name: Lägenheter
 */

global $wpdb;

$stages = intval(get_option('factbox-stages'));
if (!$stages) {
	$sql = "SELECT DISTINCT COALESCE(NULLIF(meta_value, ''),'1') as p
			FROM wp_{$wpdb->blogid}_postmeta
	    	WHERE meta_key = 'apartment-stage'";
	$stages = $wpdb->get_results($sql);

	$stages = sizeof($stages);
}

get_header(); ?>
	
	<section class="page-content">
	
		<?php the_post(); the_content(); ?>

		<?php if ($highlighted_apartments = get_field('apartments')): ?>

			<div class="featured-apartments">

				<?php 
					$title = trim(get_field('featured_title')); 
					$desc = get_field('featured_desc');
					
					if ( $title ) : echo '<h2>' . $title . '</h2>'; endif;
					
					if ( $desc ) : echo $desc; endif;
				?>

				<div class="pure-g pure-g__gutters--card apartment-grid">

					<?php while (have_rows('apartments')):

						$apt_id = the_row();

						$apt_status = get_post_meta($apt_id, 'apartment-status', true);

						$deposit = number_format(intval(get_post_meta($apt_id, 'apartment-deposit', true)), 0, ',', ' ');
						$deposit_sale = get_post_meta($apt_id, 'apartment-deposit-sale', true);

						if ($deposit_sale)
							$deposit_sale = number_format(intval($deposit_sale), 0, ',', ' ');

						$images = get_field('images', $apt_id);
						$featured_image = false;
						if ($images) {
							foreach ($images as $image) {
								if ($image['name'] == 'Planlösning') {
									$featured_image = $image['image']['url'];
									$image_type = 'layout';
								}

								if ($image['featured_image']) {
									$featured_image = $image['image']['url'];
									$image_type = 'other';
									break;
								}
							}
						}
						$featured_image = getRealImagePath($featured_image);

						switch (count($highlighted_apartments)) {
							
							case 1:
							case 2:
							case 4:
								$grid_classes = 'pure-u-1-1 pure-u-sm-1-2 pure-u-lg-1-2';
								break;

							case 3:
							case 6:
								$grid_classes = 'pure-u-1-1 pure-u-sm-1-2 pure-u-lg-1-3';
								break;

							case 5:
								$grid_classes = 'pure-u-1-1 pure-u-sm-1-2 pure-u-lg-1-3';
								break;

						}
						?>

						<div class="<?php echo $grid_classes; ?> pure__box--wrap apt-wrap">
							<div class="pure__box--card">

								<a href="<?php echo get_permalink($apt_id); ?>">

									<div class="apt<?php if ($image_type == 'other'): ?> image-with-bg<?php endif; ?>">

										<div class="apt-header">
											<h3 class="apt-title">Lägenhet <?php echo get_the_title($apt_id); ?></h3>
											<p class="apt-size"><?php echo get_post_meta($apt_id, 'apartment-rooms', true); ?> rum & kök - <?php echo get_post_meta($apt_id, 'apartment-size', true); ?> m²</p>
											<span class="apt-status status-<?php echo strtolower(str_replace('å', 'a', $apt_status)); ?>">• <?php echo get_post_meta($apt_id, 'apartment-status', true); ?></span>
										</div><!-- .apt-header -->

										<?php if (sizeof($images)): ?>
										<div class="apt-image">
											<?php if ($image_type == 'layout'): ?>
												<img src="/assets/lagenheter/images/thumb.php?w=600&h=300&zc=2&src=<?php echo $featured_image; ?>" alt="Lägenhet <?php echo get_the_title($apt_id); ?>" />
											<?php else: ?>
												<img src="/assets/lagenheter/images/thumb.php?w=600&h=300&zc=1&src=<?php echo $featured_image; ?>" alt="Lägenhet <?php echo get_the_title($apt_id); ?>" />
											<?php endif; ?>
										</div><!-- .apt-image -->
										<?php endif; ?>

										<div class="apt-footer">
											<div class="left">
												Hus: <?php echo get_post_meta($apt_id, 'apartment-house', true); ?><br />
												Våning: <?php echo get_post_meta($apt_id, 'apartment-floor', true); ?>
											</div><!-- .left -->
											<div class="right">
												Balkong: <?php echo get_post_meta($apt_id, 'apartment-balcony', true); ?> m²
												<?php if ($stages>1): ?>
												<br />
												Etapp: <?php $stage = get_post_meta($post->ID, 'apartment-stage', true); $stage = !$stage ? 1 : $stage; echo $stage; ?>
												<?php endif; ?>
											</div><!-- .right -->
											<p>
												Månadsavgift: <?php echo number_format(intval(get_post_meta($apt_id, 'apartment-fee', true)), 0, ',', ' '); ?> kr<br />
												<?php if ($apt_status != 'Såld'): ?>
												Insats: <?php if ($deposit_sale): ?><?php echo $deposit_sale; ?> kr <span class="strikethrough"><?php echo $deposit; ?> kr</span><?php else: ?><?php echo $deposit; ?> kr<?php endif; ?>
												<?php endif; ?>
											</p>
										</div><!-- .apt-footer -->

									</div><!-- .apt -->

								</a>

							</div><!-- .pure__box--air -->

						</div><!-- .pure-u -->

					<?php endwhile; ?>

				</div><!-- .pure-g -->

			</div><!-- .featured-apartments -->

		<?php endif; ?>

	</section>

	<?php require 'includes/apartment-list.php'; ?>

<?php get_footer(); ?>
