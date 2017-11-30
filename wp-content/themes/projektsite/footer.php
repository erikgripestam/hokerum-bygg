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
	
	<script src="/assets/projektsite/js/plugins.js?v=10"></script>
	<script src="/assets/projektsite/js/script.js?v=6"></script>

	<!--[if lt IE 7]><p class=chromeframe>Your browser is <em>ancient!</em> <a href="http://browsehappy.com/">Upgrade to a different browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">install Google Chrome Frame</a> to experience this site.</p><![endif]-->

<?php
$analytics_code = get_option('general-google-analytics');

if ($analytics_code):
?>
	<script>
		(function(b,o,i,l,e,r){b.GoogleAnalyticsObject=l;b[l]||(b[l]=
		function(){(b[l].q=b[l].q||[]).push(arguments)});b[l].l=+new Date;
		e=o.createElement(i);r=o.getElementsByTagName(i)[0];
		e.src='https://www.google-analytics.com/analytics.js';
		r.parentNode.insertBefore(e,r)}(window,document,'script','ga'));
		ga('create','<?php echo $analytics_code; ?>','auto');ga('send','pageview');
	</script>
<?php endif; ?>

</body>
</html>
