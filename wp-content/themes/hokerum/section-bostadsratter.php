<?php 
/*
 * Template name: Bostadsrätter (avdelning)
 */

$postID = $post->ID;

print_r($images);
 
get_header(); 
?>
	
	<header class="page-header bostadsratter">
	    <h1><a href="/bostadsratter/"><?php the_title(); ?></a></h1>
	
		<?php query_posts('page_id='.$postID); the_post(); ?>
		
		<?php wp_nav_menu(array( 'theme_location' => 'submenu-bostadsratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	</header>
	
	<article class="page bostadsratter">
	
		<?php the_content(); ?>
	
	</article>

<?php get_footer(); ?>