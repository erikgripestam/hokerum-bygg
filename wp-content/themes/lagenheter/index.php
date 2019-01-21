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
				?>
			<div class="photo">
				<a href="<?php the_permalink(); ?>">
					<img src="/assets/lagenheter/images/thumb.php?w=900&h=500&zc=1&src=<?php echo $image_src; ?>" alt="<?php the_title(); ?>">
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
