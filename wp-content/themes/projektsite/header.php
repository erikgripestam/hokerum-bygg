<?php
global $wpdb;

// Find what images are available
$images = findUserImages();

// Find slogan
$slogan = get_bloginfo('description');

// Alternative stylesheets
$path = dirname(dirname(dirname(dirname(__FILE__)))) . '/assets/projektsite/css/';
$cssPath = $path . $wpdb->blogid . '.css';
$mediaqueriesCssPath = $path . 'mediaqueries-' . $wpdb->blogid . '.css';
$fontsCssPath = $path . 'fonts/' . $wpdb->blogid . '.css';

// Search for background color
$bgColor = get_option('general-background-color');

// Search for background image
$path = dirname(dirname(dirname(__FILE__))) . '/blogs.dir/' . $wpdb->blogid . '/user/';
if (is_dir($path)) {
	$dir = array_slice(scandir($path), 2);
	foreach ($dir as $file) {
	
	    $filename = pathinfo($file, PATHINFO_FILENAME);
	    
	    $existingImages[$filename] = $file;
	
	}
}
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
	<meta name="description" content="<?php echo $slogan; ?>">
	<link rel="stylesheet" href="/assets/main/css/font-awesome.min.css">
	<link rel="stylesheet" href="/assets/projektsite/css/style.css?v=9">
	<link rel="stylesheet" type="text/css" href="/assets/projektsite/css/mediaqueries.css?v=4" media="all" />
	<?php if (file_exists($fontsCssPath)): ?><link rel="stylesheet" type="text/css" href="/assets/projektsite/css/fonts/<?php echo $wpdb->blogid; ?>.css?v=<?php echo md5(filemtime($fontsCssPath)); ?>" media="all" /><?php endif; ?>
	<?php if (file_exists($cssPath)): ?><link rel="stylesheet" type="text/css" href="/assets/projektsite/css/<?php echo $wpdb->blogid; ?>.css?v=<?php echo md5(filemtime($cssPath)); ?>" media="all" /><?php endif; ?>
	<?php if (file_exists($mediaqueriesCssPath)): ?><link rel="stylesheet" type="text/css" href="/assets/projektsite/css/mediaqueries-<?php echo $wpdb->blogid; ?>.css?v=<?php echo md5(filemtime($mediaqueriesCssPath)); ?>" media="all" /><?php endif; ?>
	<?php if (!empty($bgColor) && !isset($existingImages['bgimage'])): ?>
	<style type="text/css">
	body {
		background-color: <?php echo $bgColor; ?>;
	}
	</style>
	<?php endif; ?>
	<?php if (isset($existingImages['bgimage'])): ?>
	<style type="text/css">
	body {
		background: url(/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['bgimage']; ?>) center center no-repeat fixed;
		<?php if (!empty($bgColor)): ?>background-color: <?php echo $bgColor; ?>;<?php endif; ?>
	}
	@media screen and (min-width: 1025px) {
	
		body {
			-webkit-background-size: cover;
			-moz-background-size: cover;
			-o-background-size: cover;
			background-size: cover;
		}
	
	}
	@media screen and (max-width: 1024px) {
		
		html {
			background: url(/wp-content/blogs.dir/<?php echo $wpdb->blogid; ?>/user/<?php echo $existingImages['bgimage']; ?>) center center no-repeat fixed;
			<?php if (!empty($bgColor)): ?>background-color: <?php echo $bgColor; ?>;<?php endif; ?>
		}
		
		body {
			background: none;
		}
		
	}
	</style>
	<?php endif; ?>
	<script src="/assets/projektsite/js/libs/modernizr-2.5.3.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/iframe-resizer/3.5.15/iframeResizer.contentWindow.min.js"></script>
</head>
<body <?php body_class(); ?>>

	<div id="container">
	
		<?php wp_nav_menu(array( 'theme_location' => 'header', 'container' => 'nav', 'container_class' => 'headermenu clearfix' )); ?>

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
				<?php if ($wpdb->blogid == '22' || $wpdb->blogid == '8'): ?>
						<a href="http://www.nejlikaniboras.se">
				<?php else: ?> 
						<a href="<?php bloginfo('siteurl'); ?>">
				<?php endif; ?>

						<?php if (array_key_exists('logo', $images)): ?>
						<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['logo']; ?>&h=125&w=215&zc=3&q=100" alt="Lägenheter" />
						<?php else: ?>
						<img src="http://placehold.it/215x100&text=Logo" alt="" />
						<?php endif; ?>
					</a>
				</nav>
				
				<aside>
					<?php if (array_key_exists('header', $images)): ?>
						<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['header']; ?>&h=125&w=700&zc=3&q=100" alt="Sidhuvud" />
						<?php else: ?>
						<img src="http://placehold.it/700x100&text=Sidhuvud" alt="" />
						<?php endif; ?>
				</aside>
				
				<div class="mobile-menu-trigger">
					<i class="fa fa-bars"></i>
				</div>

				<p class="hb-project device-phone">
					- ett projekt av Hökerum Bygg
				</p>
			
			</header>
			
			<section class="main clearfix">
			
				<?php wp_nav_menu(array( 'theme_location' => 'main-menu', 'container' => 'nav', 'container_class' => 'mainmenu' )); ?>
