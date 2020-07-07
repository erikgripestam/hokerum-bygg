<?php 
/*
 * Template name: Tryggt Byggt (avdelning)
 */

$postID = $post->ID;
 
get_header(); 
?>
	
	<header class="page-header tryggt-byggt">
	    <h1><a href="/tryggt-byggt/"><?php the_title(); ?></a></h1>
	
		<?php query_posts('page_id='.$postID); the_post(); ?>
	
		<?php wp_nav_menu(array( 'theme_location' => 'submenu-tryggt-byggt', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	</header>
	
	<article class="page tryggt-byggt">
	
		<?php the_content(); ?>
	
	</article>
	
	

<?php get_footer(); ?>