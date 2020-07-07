<?php 
global $wp_query;

get_header(); ?>

			<header class="page-header aktuellt">
				<h1><?php single_cat_title(); ?></h1>
	
				<nav class="submenu generell">
					<ul>
					<?php wp_list_categories(array( 'title_li' => '' )); ?>
					</ul>
				</nav>
			</header>			
			<article class="page aktuellt">
			
				<?php $counter=1; while (have_posts()): the_post(); ?>
			
				<article class="news-item">
				
					<h2 class="title"><?php the_title(); ?></h2>
					
					<span class="date"><?php the_time(); ?></span>
					
					<?php the_content(); ?>
				
				</article>
				
				<?php if ($counter < 5 && $counter < $wp_query->post_count): ?>
				<hr />
				<?php endif; ?>
				
				<?php $counter++; endwhile; ?>
				
				<nav class="pagination clearfix">
				
					<span class="alignleft">
						<?php previous_posts_link('&laquo; Nyare inlägg') ?>
					</span>
					<span class="alignright">
						<?php next_posts_link('Äldre inlägg &raquo;','') ?>
					</span>
				
				</nav>
			
			</article>

<?php get_footer(); ?>