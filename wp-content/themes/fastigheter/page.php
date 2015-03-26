<?php 
$pagesWithoutMargin = array('om-oss', 'kontakt', 'jobba-hos-oss');

get_header(); ?>

			<header class="page-header generellt">
				<h1><?php the_title(); ?></h1>
	
				<?php //wp_nav_menu(array( 'theme_location' => 'header', 'container' => 'nav', 'container_class' => 'submenu generell' )); ?>
			</header>
			
			<article class="page"<?php if (in_array($post->post_name, $pagesWithoutMargin)): ?> style="padding-top: 0;"<?php endif; ?>>
			
				<?php the_post(); the_content(); ?>
			
			</article>

<?php get_footer(); ?>