<?php
list($term) = array_values(get_the_terms($post->ID, 'category'));

get_header(); ?>

			<header class="page-header aktuellt">
				<h1><?php echo $term->name; ?></h1>
	
				<nav class="submenu generell">
					<ul>
					<?php wp_list_categories(array( 'title_li' => '' )); ?>
					</ul>
				</nav>
			</header>
			
			<article class="page aktuellt">
				
				<article class="news-item">
				
					<h1><?php the_post(); the_title(); ?></h1>
					
					<span class="date"><?php the_time(); ?></span>
					
					<?php the_content(); ?>
					
				</article>
			
			</article>

<?php get_footer(); ?>