<?php
add_filter( 'body_class','my_body_classes' );
function my_body_classes( $classes ) {

	$classes[] = 'regular-page';

	return $classes;

}

get_header(); ?>
	
	<section class="page-content">

		<p>
			<a href="/">&laquo; Tillbaka till lägenhetslistan</a>
		</p>
	
		<?php the_post(); the_content(); ?>
	
	</section>

<?php get_footer(); ?>