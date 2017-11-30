			</section>
		
		</div>
		
	</div>
	
	<div class="device-tablet"></div>
	<div class="device-phone"></div>
	
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script>window.jQuery || document.write('<script src="/assets/lagenheter/js/libs/jquery-1.7.1.min.js"><\/script>')</script>
	
	<script src="/assets/lagenheter/js/min/scripts.min.js"></script>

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
