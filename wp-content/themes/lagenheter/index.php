<?php
add_filter( 'body_class', function( $classes ) {
	return array_merge( $classes, array( 'news-listing' ) );
} );

get_header();
?>

	<div class="news-wrapper">

		<?php while (have_posts()): the_post(); ?>

		<div class="news-item">

			<?php if (has_post_thumbnail()):

				$image_src = get_the_post_thumbnail_url($post->ID, 'full');
				$image_src = getRealImagePath($image_src);
				$image_info = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'full');
				$width = $image_info[1];
				$height = $image_info[2];
				?>
			<div class="photo">
				<a href="<?php the_permalink(); ?>">
					<?php if ($height > $width): ?>
						<img style="border-bottom: 1px solid #e4e4e4;" src="/assets/lagenheter/images/thumb.php?w=900&h=500&zc=2&src=<?php echo $image_src; ?>" alt="<?php the_title(); ?>">
					<?php else: ?>
						<img src="/assets/lagenheter/images/thumb.php?w=900&h=500&zc=1&src=<?php echo $image_src; ?>" alt="<?php the_title(); ?>">
					<?php endif; ?>
				</a>
			</div>
			<?php endif; ?>

			<div class="content">

				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

				<span class="date"><?php echo get_the_date(); ?></span>

				<?php the_excerpt(); ?>

				<a href="<?php the_permalink(); ?>" class="read-more">Läs mer</a>

			</div>

		</div>

		<?php endwhile; ?>

	</div>

<?php get_footer(); ?>
