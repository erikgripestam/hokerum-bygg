var DEVICE = { phone: false,  tablet: false }

$(function() {

	DEVICE.tablet = ($('.device-tablet:visible').size() > 0);
	DEVICE.phone = ($('.device-phone:visible').size() > 0);

	Shadowbox.init();

	// If feature on page
	if ($('section.feature').size() > 0)
		HB.slideshow($('section.feature'));
	
	// If apartment
	if ($('section.apartment').size() > 0)
		HB.aptGallery();
	
	// If interest apply apartment
	if ($('section.apply-interest-apt').size() > 0)
		HB.interestApt();
	
	// If interest apply premise
	if ($('section.apply-interest-premise').size() > 0)
		HB.interestPremise();
		
	// New apply interest
	$('#apartment-interest-form').aptInterest();
	
	// If fault report apt
	if ($('section.fault-report-apt').size() > 0 || $('section.fault-report-premise').size() > 0)
		HB.faultReport();
		
	// If image gallery
	if ($('section.image-gallery').size() > 0 && !DEVICE.phone)
		HB.imageGallery();
		
	// If contact persons
	if ($('.persons .person').size() > 0)
		$('.persons').mailFix();
		
	// If numbered list
	if ($('ol.big-numbers').size() > 0) {
	
		var html = '';
		var list = $('ol.big-numbers');
		var listItems = list.find('li');
		
		listItems.each(function(index) {
		
			content = $(this).html();
			
			html += '<article class="list-item clearfix"><div class="number"><h3>'+(index+1)+'</h3></div><div class="content"><p>'+content+'</div></p></article>';
		
		});
		
		list.after(html);
		list.siblings('.list-item').wrapAll('<div class="list-items" />');
		list.remove();
	
	}
	
	// Responsive stuff
	if ($('.image-gallery .swiper-container .swiper-slide').size() > 1) {
		var gallery = $('.image-gallery .swiper-container');
		var pagination = gallery.next();
		$('.image-gallery .swiper-container').swiper({
			loop: true,
			calculateHeight: true,
			pagination: pagination[0]
		});
	}
	
	$('.mobile-menu-trigger').click(function() {
	
		$('.mobile-menu').toggleClass('active');
	
	});
	$('.mobile-menu a:eq(0)').click(function(e) {
	
		e.preventDefault();
		
		$('.mobile-menu').toggleClass('active');
	
	});
	
	if (DEVICE.tablet) {

		$('section.items').each(function() {
			
			var wrapper = $(this);
			var spans = wrapper.children('article').find('a > span');
			var highest = 0;
			
			if (spans.find('.description').size() == 0)
				return false;
			
			spans.each(function() {
				
				var objHeight = $(this).outerHeight(true);
				
				if (objHeight > highest)
					highest = objHeight;
			
			});
			
			spans.height(highest);
		
		});
	
	}
	
	if (DEVICE.phone || DEVICE.tablet) {
	
		var iframes = $('iframe');
		var maps = [];
		
		iframes.each(function() {
		
			var obj = $(this);
			var src = obj.attr('src');
			
			if (src.match(/https?:\/\/maps.google/) || src.match(/https?:\/\/www.google.(com|se)\/maps/))
				maps.push(obj);
		
		});
		
		$.each(maps, function() {
			
			var map = $(this);		
			var ratio = (map.height() / map.width()*100);
	
			map.wrap('<div style="padding-bottom: '+ratio+'%; position: relative;"></div>');
			map.css({
				'position': 'absolute',
				'width': '100%',
				'height': '100%',
				'top': 0,
				'left': 0
			});	
		
		});
		
	
	}

});