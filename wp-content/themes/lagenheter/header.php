<?php
global $wpdb;

// Find slogan
$slogan = get_bloginfo('description');

// Alternative stylesheets
$path = dirname(dirname(dirname(dirname(__FILE__)))) . '/assets/lagenheter/css/';
$cssPath = $path . $wpdb->blogid . '.css';
$mediaqueriesCssPath = $path . 'mediaqueries-' . $wpdb->blogid . '.css';
$fontsCssPath = $path . 'fonts/' . $wpdb->blogid . '.css';

// Search for background color
$bgColor = get_option('general-background-color');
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
	<link rel="stylesheet" href="/assets/lagenheter/css/style.css">
	<?php if (file_exists($fontsCssPath)): ?><link rel="stylesheet" type="text/css" href="/assets/lagenheter/css/fonts/<?php echo $wpdb->blogid; ?>.css?v=<?php echo md5(filemtime($fontsCssPath)); ?>" media="all" /><?php endif; ?>
	<?php if (file_exists($cssPath)): ?><link rel="stylesheet" type="text/css" href="/assets/lagenheter/css/<?php echo $wpdb->blogid; ?>.css?v=<?php echo md5(filemtime($cssPath)); ?>" media="all" /><?php endif; ?>
	<?php if (file_exists($mediaqueriesCssPath)): ?><link rel="stylesheet" type="text/css" href="/assets/lagenheter/css/mediaqueries-<?php echo $wpdb->blogid; ?>.css?v=<?php echo md5(filemtime($mediaqueriesCssPath)); ?>" media="all" /><?php endif; ?>
	<?php if (!empty($bgColor)): ?>
	<style type="text/css">
	body {
		background-color: <?php echo $bgColor; ?>;
	}
	</style>
	<?php endif; ?>
	<script src="/assets/lagenheter/js/libs/modernizr-2.5.3.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/iframe-resizer/3.5.15/iframeResizer.contentWindow.min.js"></script>
	<script type="text/javascript">
		window.iFrameResizer = {
			readyCallback: function() {
				parentIFrame.sendMessage(location.pathname + location.search);
			}
		};
	</script>
</head>
<body <?php body_class(); ?>>

	<div id="container">

		<div class="page-wrapper">
			
			<section class="main clearfix">
