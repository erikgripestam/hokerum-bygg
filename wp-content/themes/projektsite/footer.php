			</section>
		
		</div>
	
			<footer class="main clearfix">
			
				<p>
					<?php 
					$content = get_option('general-footer-text'); 
					
					$content = preg_replace_callback('/([A-z0-9\.-_]+@[A-z0-9\.-_]+\.[A-z]{2,})/', 'replace_mail', $content);
					
					echo $content;
					?>
				</p>
			
			</footer>
		
	</div>
	
	<div class="device-tablet"></div>
	<div class="device-phone"></div>
	
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script>window.jQuery || document.write('<script src="/assets/projektsite/js/libs/jquery-1.7.1.min.js"><\/script>')</script>
	
	<script src="/assets/projektsite/js/plugins.js?v=2"></script>
	<script src="/assets/projektsite/js/script.js?v=2"></script>
	
	<!--[if lt IE 7]><p class=chromeframe>Your browser is <em>ancient!</em> <a href="http://browsehappy.com/">Upgrade to a different browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">install Google Chrome Frame</a> to experience this site.</p><![endif]-->
	
	<script>
		var _gaq=[['_setAccount','<?php echo get_option('general-google-analytics'); ?>'],['_trackPageview']];
		(function(d,t){var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
		g.src=('https:'==location.protocol?'//ssl':'//www')+'.google-analytics.com/ga.js';
		s.parentNode.insertBefore(g,s)}(document,'script'));
	</script>
</body>
</html>