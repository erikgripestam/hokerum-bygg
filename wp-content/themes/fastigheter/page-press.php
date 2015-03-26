<?php 
$pagesWithoutMargin = array('om-oss', 'kontakt');

$pressRelated = new WP_Query('category=press&posts_per_page=-1');

get_header(); ?>

			<header class="page-header generellt">
				<h1><?php the_title(); ?></h1>
	
				<?php //wp_nav_menu(array( 'theme_location' => 'header', 'container' => 'nav', 'container_class' => 'submenu generell' )); ?>
			</header>
			
			<article class="page"<?php if (in_array($post->post_name, $pagesWithoutMargin)): ?> style="padding-top: 0;"<?php endif; ?>>
			
				<?php the_post(); the_content(); ?>
				
				<?php if ($pressRelated->post_count > 0): ?>
				
				<h4>Pressinlägg</h4>
				
				<p>
				    <?php while ($pressRelated->have_posts()) : $pressRelated->the_post(); ?>
				    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a> - <?php the_time(); ?><br />
				    <?php endwhile; ?>
				</p>
				
				<?php endif; ?>
			
			</article>

<?php get_footer(); ?>