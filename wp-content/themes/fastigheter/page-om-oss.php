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
			
			<div class="clearfix"></div>
			
			<div class="persons clearfix">
			
				<h2>Kontaktpersoner</h2>
				
				<?php 
			    $persons = new WP_Query('post_type=person&orderby=menu_order&order=asc&posts_per_page=-1');
			    
			    $counter = 0;
			    while ($persons->have_posts()) : $persons->the_post();
			    
			    $img = get_field('photo');
			    $title = get_field('title');
			    $mail = get_field('mail');
			    $phone = get_field('phone');
			    $cell = get_field('cell');
			    ?>
			    <div class="person">
			
			    	<img src="/assets/fastigheter/images/thumb.php?w=600&h=700&src=<?php echo getRealImagePath($img['url']); ?>" alt="<?php the_title(); ?>" />
			    	
			    	<h3><?php the_title(); ?></h3>
			    	
			    	<p>
			    		<strong><?php echo $title; ?></strong>
			    		<?php if ($phone): ?><br />Telefon: <?php echo $phone; ?><?php endif; ?>
			    		<?php if ($cell): ?><br />Mobil: <?php echo $cell; ?><?php endif; ?>
			    		<?php if ($mail): ?><br /><span class="mail-decode" data-mail="<?php echo base64_encode($mail); ?>"></span><?php endif; ?>
			    	</p>
			    
			    </div>
			    
			    <?php if ($counter < 7) $persons->rewind_posts(); ?>
			    
			    <?php $counter++; endwhile; ?>
			
			</div>

<?php get_footer(); ?>