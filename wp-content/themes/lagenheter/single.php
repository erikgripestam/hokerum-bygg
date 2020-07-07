<?php
add_filter( 'body_class', function( $classes ) {
	return array_merge( $classes, array( 'single-news-item' ) );
} );

get_header();

the_post(); ?>

<div class="single-news">

	<?php if (has_post_thumbnail()): ?>
	<div class="photo">
		<?php the_post_thumbnail(); ?>
	</div>
	<?php endif; ?>

	<h1><?php the_title(); ?></h1>

	<span class="date"><?php the_date(); ?></span>

	<?php the_content(); ?>

	<nav>
		<div class="prev">
			<?php next_post_link('&laquo; %link'); ?>
		</div>
		<div class="back">
			<a href="<?php echo bloginfo('home'); ?>/nyheter/">Tillbaka</a>
		</div>
		<div class="next">
			<?php previous_post_link('%link &raquo;'); ?>
		</div>
	</nav>

</div>

<?php get_footer(); ?>
