<img src="/bilder/tryggtbyggt1.jpg" alt="Tryggt Byggt" id="tryggtbyggt" usemap="#tryggtmap" border="0" />
<map name="tryggtmap" id="tryggtmap">
  <area shape="poly" coords="199,529,196,554,475,558,475,585,563,594,573,501,487,490,479,527" href="/filer/tryggtbyggt.pdf" alt="ladda hem pdf" />
</map>
<script type="text/javascript">
	parent.setContentHeight(800);
	
	imageCounter = 1;
	
	var images = new Array();	
	images[0] = new Image();
	images[1] = new Image();
	images[2] = new Image();
	images[3] = new Image();
	
	images[0].src = "/bilder/tryggtbyggt1.jpg";
	images[1].src = "/bilder/tryggtbyggt2.jpg";
	images[2].src = "/bilder/tryggtbyggt3.jpg";
	images[3].src = "/bilder/tryggtbyggt4.jpg";
	
	function switchImage() {	
		image = document.getElementById('tryggtbyggt');
		
		image.src = images[imageCounter++].src;
		
		if (imageCounter > 2)
			imageCounter = 0;
		
		setTimeout('switchImage();', 5000);
	}
	
	setTimeout('switchImage();', 5000);
</script>
<a href="/tbboken/" target="_blank"><img src="/bilder/tb_read.gif" alt="read" border="0" style="width: 100%;" /></a>