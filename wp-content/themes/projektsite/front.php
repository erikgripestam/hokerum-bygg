<?php
// Alternative stylesheets
$path = dirname(dirname(dirname(dirname(__FILE__)))) . '/assets/projektsite/css/';
$cssPath = $path . $wpdb->blogid . '.css';

// Search for background color
$bgColor = get_option('general-background-color');
?><!doctype html>
<!--[if lt IE 7]> <html class="no-js lt-ie10 lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie10 lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie10 lt-ie9" lang="en"> <![endif]-->
<!--[if IE 9]>    <html class="no-js lt-ie10" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<title><?php bloginfo('name'); ?><?php if (!empty($slogan)): ?> - <?php echo $slogan; ?><?php endif; ?></title>
	<link rel="stylesheet" href="/assets/projektsite/css/style.css?v=3">
	<link rel="stylesheet" href="/assets/projektsite/css/temp-front.css">
	<link rel="stylesheet" href="/assets/projektsite/css/nivo.css">
	<link rel="stylesheet" type="text/css" href="/assets/projektsite/css/mediaqueries.css?v=2" media="all" />
	<?php if (file_exists($cssPath)): ?><link rel="stylesheet" type="text/css" href="/assets/projektsite/css/<?php echo $wpdb->blogid; ?>.css" media="all" /><?php endif; ?>
	<?php if (!empty($bgColor) && !isset($existingImages['bgimage'])): ?>
	<style type="text/css">
	body {
		background-color: <?php echo $bgColor; ?>;
	}
	</style>
	<?php endif; ?>
	<script src="https://use.fontawesome.com/09d552d857.js"></script>
</head>
<body>

	<div id="container">
	
		<div class="firstpage-image">
		<?php
		query_posts('page='.get_option('page_on_front'));
		the_post();
		the_content();
		?>
		</div>
	
	</div>
	
	<!--[if lt IE 7]><p class=chromeframe>Your browser is <em>ancient!</em> <a href="http://browsehappy.com/">Upgrade to a different browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">install Google Chrome Frame</a> to experience this site.</p><![endif]-->
	
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<script src="/assets/projektsite/js/jquery.nivo.slider.pack.js"></script>
	<script>
		var _gaq=[['_setAccount','<?php echo get_option('general-google-analytics'); ?>'],['_trackPageview']];
		(function(d,t){var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
		g.src=('https:'==location.protocol?'//ssl':'//www')+'.google-analytics.com/ga.js';
		s.parentNode.insertBefore(g,s)}(document,'script'));
	</script>
	<script>
	(function($) {
	
		$(function() {
		
			var container = $('#slider');
			
			var interval,
				navigationHtml,
				autoPlaying,
				wrapper,
				timer;
		
			if (container.size()) {
				
				interval = 5000;
				autoPlaying = true;
				navigationHtml = '<nav><i class="fa fa-caret-left" aria-hidden="true"></i><i class="fa fa-caret-right" aria-hidden="true"></i></nav>';
			
				container.wrap('<div class="slider-wrapper"></div>').before(navigationHtml);
				wrapper = $('.slider-wrapper');
				
				container.nivoSlider({
					effect: 'fold',
					controlNav: false,
					directionNav: true,
					pauseOnHover: false,
					manualAdvance: true
				});
				
				wrapper.on('click', 'i', switchSlide);
				timer = setTimeout(nextSlide, interval);
				
			}
			
			function nextSlide() {
			
				$('.nivo-nextNav').trigger('click');
				
				timer = setTimeout(nextSlide, interval);
				
			}
			
			function switchSlide() {
			
				var arrow = $(this);
				
				if (autoPlaying) {
					autoPlaying = false;
					clearTimeout(timer);
				}
				
				switch (arrow.index()) {
				
					case 0: 
						$('.nivo-prevNav').trigger('click');
					
						break;
						
					case 1:
						$('.nivo-nextNav').trigger('click');
					
						break;
				
				}
			
			}
		
		});
	
	})(jQuery);
	</script>

</body>
</html>