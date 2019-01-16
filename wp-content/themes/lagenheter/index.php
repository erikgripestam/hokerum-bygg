<?php
add_filter( 'body_class', function( $classes ) {
	return array_merge( $classes, array( 'news-listing' ) );
} );

get_header();
?>

	<div class="news-wrapper">

		<?php while (have_posts()): the_post(); ?>

		<div class="news-item">

			<?php if (has_post_thumbnail()): ?>
			<div class="photo">
				<?php the_post_thumbnail(); ?>
			</div>
			<?php endif; ?>

			<h2><?php the_title(); ?></h2>

			<span class="date"><?php echo get_the_date(); ?></span>

			<?php the_excerpt(); ?>

			<a href="<?php the_permalink(); ?>" class="read-more">Läs mer</a>

		</div>

		<?php endwhile; ?>

	</div>

<?php get_footer(); ?>
