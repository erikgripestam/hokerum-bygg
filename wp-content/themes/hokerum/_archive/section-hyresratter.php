<?php 
/*
 * Template name: Hyresrätter (avdelning)
 */

$postID = $post->ID;
 
get_header(); 
?>
	
	<header class="page-header hyresratter">
	    <h1><a href="/hyresratter/"><?php the_title(); ?></a></h1>
		
		<?php query_posts('page_id='.$postID); the_post(); ?>
		
		<?php wp_nav_menu(array( 'theme_location' => 'submenu-hyresratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	</header>
	
	<article class="page hyresratter">
	
		<?php the_content(); ?>
	
	</article>
	
	

<?php get_footer(); ?>