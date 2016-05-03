<?php
// Find slogan
$slogan = get_bloginfo('description');
?>
<!doctype html>
<!--[if lt IE 7]> <html class="no-js lt-ie10 lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie10 lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie10 lt-ie9" lang="en"> <![endif]-->
<!--[if IE 9]>    <html class="no-js lt-ie10" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<?php if (is_home()): ?>
	<title><?php bloginfo('name'); ?><?php if (!empty($slogan)): ?> - <?php echo $slogan; ?><?php endif; ?></title>
	<?php else: ?>
	<title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
	<?php endif; ?>
	<meta name="description" content="Hökerum Fastigheter AB är ett...">
	<?php if (in_array($post->ID, array(12,14))): ?>
	<meta name="robots" content="noindex">
	<?php endif; ?>
	<link rel="stylesheet" href="/assets/fastigheter/css/font-awesome.min.css">
	<link rel="stylesheet" href="/assets/fastigheter/css/fonts/style.css?v=1">
	<link rel="stylesheet" href="/assets/fastigheter/css/style.css?v=1">
	<link rel="stylesheet" href="/assets/fastigheter/css/mediaqueries.css?v=2">
	<script src="/assets/fastigheter/js/libs/modernizr-2.5.3.min.js"></script>
</head>
<body <?php body_class(); ?>>

	<div id="container-wrapper">

		<div id="container">
		
			<?php wp_nav_menu(array( 'theme_location' => 'header', 'container' => 'nav', 'container_class' => 'headermenu' )); ?>
	
			<nav class="mobile-menu">
			
				<ul class="primary">
					<li class="close"><a href="#">Stäng</a></li>
					<?php wp_nav_menu(array( 'theme_location' => 'main-menu', 'container' => '', 'items_wrap' => '%3$s' )); ?>
				</ul>
				
				<hr />
				
				<ul class="secondary">
					<?php wp_nav_menu(array( 'theme_location' => 'header', 'container' => '', 'items_wrap' => '%3$s' )); ?>
				</ul>
			
			</nav>
	
			<div class="page-wrapper">
	
				<header class="main">
				
					<nav class="logo">
						<a href="/">
							<img src="/assets/fastigheter/images/logo-hires.png" alt="Hökerum Bygg AB" />
						</a>
					</nav>
					
					<aside>
						
					</aside>
					
					<div class="mobile-menu-trigger">
						<i class="fa fa-bars"></i>
					</div>
				
				</header>
				
				<section class="main clearfix">
				
					<aside class="main clearfix">
					
						<?php wp_nav_menu(array( 'theme_location' => 'main-menu', 'container' => 'nav', 'container_class' => 'mainmenu clearfix' )); ?>
						
						<?php if ((is_category() || get_post_type($post->ID) == 'post') && !is_home()): ?>
						
						<aside class="news-archive">
						
							<h2>Nyhetsarkiv</h2>
						
							<?php 
							$na = new WP_Query('posts_per_page=-1');
							
							$counter=1;
							while ($na->have_posts()): $na->the_post();
							?>
							<article>
							
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<span class="date"><?php the_time(); ?></span>
								<a href="<?php the_permalink(); ?>">Läs hela &raquo;</a>
							
							</article>
							
							<?php if ($counter < $na->post_count): ?>
							<hr />
							<?php endif; ?>
							
							<?php $counter++; endwhile; ?>
						
						</aside>
						
						<?php endif; ?>
					
					</aside>