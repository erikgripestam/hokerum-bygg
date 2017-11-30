var DEVICE = { phone: false,  tablet: false }

$(function() {

	DEVICE.tablet = ($('.device-tablet:visible').size() > 0);
	DEVICE.phone = ($('.device-phone:visible').size() > 0);

	Shadowbox.init();

	// If feature on page
	if ($('section.feature').size() > 0)
		HB.slideshow($('section.feature'));
	
	// If apartment
	if ($('section.apartment').size() > 0 && !DEVICE.phone)
		HB.aptGallery();
		
	// If apartment plans
	if ($('section.apartment-plans').size() > 0) {
		
		$('.apartment-plan tbody tr').click(function(e) {
		
			var url = $(this).data('url');
			
			window.location = url;
		
		});
		
	}
	
	// If apartment groups
	if ($('section.apartment-groups').size() > 0) {
		HB.aptGroupGallery();
	
		/*
		$('section.apartment-group').click(function(e) {
			e.preventDefault();
			
			window.location = $(this).data('url');
		});
		*/
	}
	
	// If interest apply
	if ($('section.apply-interest').size() > 0)
		HB.interest();
		
	// If image gallery
	if ($('section.image-gallery').size() > 0 && !DEVICE.phone)
		HB.imageGallery();
		
	// If apartment list
	if ($('.apartment-list').size() > 0) {
	
		HB.apartmentFilter();
		
		// If user clicks table row it takes them to that apartment
		$('.apartment-list tbody tr').click(function(e) {
		
			var url = $(this).data('url');
			
			window.location = url;
		
		});

        // Make it sortable
        $('.apartment-list table').dataTable({
            'bFilter': false,
            'bInfo': false,
            'bPaginate': false,
            'aoColumns': [
                { "aDataSort": [ 1, 0 ] },
                null,
                null,
                null,
                null,
                { 'sType': 'title-numeric' },
                { 'sType': 'title-numeric' },
                null,
                null
            ],
            'fnDrawCallback': function() {
            	
            	for (var i=0; i<HB.apartmentFilter.stages; i++) {	
	                HB.apartmentFilter.aptRows[i] = $('.apartment-list').eq(i).find('tbody tr');
	                HB.apartmentFilter.oddEvenAfterFilter(i);
                }
            
            }
        });
	}
	
	// Responsive stuff
	if ($('.image-gallery .swiper-container .swiper-slide').size() > 1 && !$('.image-gallery').hasClass('apartment-gallery')) {
		var gallery = $('.image-gallery .swiper-container');
		var pagination = gallery.next();
		$('.image-gallery .swiper-container').swiper({
			loop: true,
			calculateHeight: true,
			pagination: pagination[0]
		});
	}
	if ($('.image-gallery .swiper-container .swiper-slide').size() > 1 && $('.image-gallery').hasClass('apartment-gallery')) {
		var gallery = $('.image-gallery .swiper-container');
		var galleryNav = $('.image-gallery .gallery-nav li');
		$('.image-gallery .swiper-container').swiper({
			loop: true,
			calculateHeight: true,
			onSwiperCreated: function(swiper) {
			
				galleryNav.eq(0).addClass('active');
				galleryNav.click(function() {
					
					var obj = $(this);
					
					swiper.swipeTo(obj.index());
				
				});
			
			},
			onSlideChangeEnd: function(swiper) {
			
				galleryNav.removeClass('active').eq(swiper.activeLoopIndex).addClass('active');
			
			}
		});
		
	}
	
	$('.mobile-menu-trigger').click(function() {
	
		$('.mobile-menu').toggleClass('active');
	
	});
	$('.mobile-menu a:eq(0)').click(function(e) {
	
		e.preventDefault();
		
		$('.mobile-menu').toggleClass('active');
	
	});
	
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

var HB = {};

HB.aptGroupGallery = function() {

	HB.aptGroupGallery.init();

}

HB.aptGroupGallery.init = function() {

	this.apartmentGroups = $('.apartment-group').addClass('with-nav');
	this.imageContainers = this.apartmentGroups.find('.images');
	
	// Show first image and create nav element
	this.imageContainers.each(function() {
		
		var container = $(this);
		var infoContainer = container.next();
		var images = container.find('img').hide();
		var imageCount = images.size();
		
		container.data('active', 0);
		
		container.append('<nav />');
		var navContainer = container.find('nav');
		
		images.eq(0).show();
		
		var navHtml = '<ul>';
		for (var x = 0; x < images.size(); x++)
			navHtml += '<li>'+(x+1)+'</li>';
		navHtml += '</ul>';
		navContainer.html(navHtml);
		
		navContainer.find('li:first').addClass('active');
		infoContainer.find('.plan').hide().eq(0).show();
		
	});
	
	if ($('html').hasClass('touch')) {
	
		this.imageContainers.find('img').show();
	
		$('.apt-layouts').each(function(index, val) {
		
			var obj = $(val);
			var lis = obj.closest('.images').find('li');
		
			obj.swiper({
				calculateHeight: true,
				onSwiperCreated: function(swiper) {
				
					lis.click(function() {
						var index = $(this).index();
						
						swiper.swipeTo(index);
					});
				
				},
				onSlideChangeEnd: function(swiper) {
				
					lis.removeClass('active').eq(swiper.activeIndex).addClass('active');
					obj.closest('.apartment-group').find('.plan').hide().eq(swiper.activeIndex).show();
				
				}
			});
		
		});
	
	} else {
	
		// Bind click on navigation elements
		this.apartmentGroups.find('li').click(function() {
		
			var obj = $(this);
			var index = obj.index()
			
			if (obj.hasClass('active'))
				return false;
		
			obj.closest('.images').find('img').hide().eq(index).show();
			obj.siblings().removeClass('active');
			obj.addClass('active');
			
			obj.closest('.images').data('active', index);
			
			obj.closest('.apartment-group').find('.plan').hide().eq(index).show();
		
		});
	
	}

}

HB.aptGallery = function() {

	HB.aptGallery.init();

}

HB.aptGallery.init = function() {

	this.container = $('section.apartment .device-desktop');
	this.imagesContainer = this.container.find('.images');
	this.imageContainers = this.imagesContainer.find('.image');
	this.images = this.imagesContainer.find('img');
	
	// Add nav class to container
	this.imagesContainer.addClass('with-nav');
	
	// Hide all images except first
	this.imageContainers.hide().eq(0).show();
	
	// Add navigation to top
	this.imagesContainer.prepend('<nav />');
	this.navContainer = this.imagesContainer.find('nav').addClass('clearfix');
	var html = '<ul>';
	this.images.each(function() {
		html += '<li>'+$(this).data('name')+'</li>';
	});
	html += '</ul>';
	this.navContainer.html(html);
	this.navLinks = this.navContainer.find('li');
	this.navLinks.eq(0).addClass('active');
	
	// Bind navigation links
	this.navLinks.click(function() {
	
		$this = $(this);
	
		if ($this.hasClass('active'))
			return false;
			
		HB.aptGallery.navLinks.removeClass('active');
		$this.addClass('active');
		
		HB.aptGallery.imageContainers.hide().eq($this.index()).show();
	
	});

}

HB.imageGallery = function() {

	HB.imageGallery.init();

}

HB.imageGallery.init = function() {

	this.container = $('.device-desktop .image-gallery').addClass('with-thumbnails');
	this.imageContainers = this.container.find('.image');
	this.images = this.container.find('img');
	
	// Show only first image
	this.imageContainers.hide().eq(0).show();
	
	// Add thumbnail container
	this.container.append('<section class="thumbnails" />');
	this.thumbnailContainer = this.container.find('.thumbnails');
	
	// Create thumbnails
	var imgHtml = '';
	var counter = 0;
	this.images.each(function() {
	
		counter++;
		
		var imgUrl = $(this).data('image');
		var imgText = $.trim($(this).parent().siblings('p').text());
		
		var rightCss = '';
		if ((counter % 6) == 0)
			var rightCss = ' class="right"';
			
		if (imgText)
			imgText = ' title="'+imgText+'"';
	
		imgHtml += '<img'+rightCss+' src="/assets/projektsite/images/thumb.php?src='+imgUrl+'&w=106&h=80" alt="Bildgalleri"'+imgText+' />';
	
	});
	this.thumbnailContainer.html(imgHtml);
	this.thumbnails = this.thumbnailContainer.find('img');
	this.thumbnails.eq(0).addClass('active');
	
	// Bind click on thumbnails
	this.thumbnails.click(function() {

		var thumb = $(this);

		if (thumb.hasClass('active'))
			return false;

		HB.imageGallery.thumbnails.removeClass('active');
		thumb.addClass('active');

		HB.imageGallery.imageContainers.hide().eq(thumb.index()).show();
	
	});

}

HB.apartmentFilter = function() {

	HB.apartmentFilter.init();

}

HB.apartmentFilter.init = function() {

	this.stages = $('.apartment-list').size();
	this.roomsCheckboxes = [];
	this.allCheckbox = [];
	this.statusCheckbox = [];
	this.aptRows = [];

	this.checked = [];
	this.checkCount = [];
	this.status = [];
	this.rooms = [];
	this.selector = [];

	$('.apartment-list').each(function(index, obj) {
	
		// Init vars
		HB.apartmentFilter.roomsCheckboxes[index] = $('input.filter-rooms', obj);
		HB.apartmentFilter.allCheckbox[index] = $('input.filter-all', obj);
		HB.apartmentFilter.statusCheckbox[index] = $('input.filter-status', obj);
		HB.apartmentFilter.aptRows[index] = $('tbody tr', obj);
	
		HB.apartmentFilter.checked[index] = 0;
		HB.apartmentFilter.checkCount[index] = HB.apartmentFilter.roomsCheckboxes[index].size();
		HB.apartmentFilter.status[index] = false;
		HB.apartmentFilter.rooms[index] = [];
		HB.apartmentFilter[index] = '';

		// Bind rooms selectors
		HB.apartmentFilter.roomsCheckboxes[index].click(function(e) { HB.apartmentFilter.filterRooms(index, e, this); });
		HB.apartmentFilter.allCheckbox[index].click(function(e) { HB.apartmentFilter.filterRooms(index, e, this); });
		HB.apartmentFilter.statusCheckbox[index].click(function(e) { HB.apartmentFilter.toggleStatus(index); });
		
	});

}

HB.apartmentFilter.filterRooms = function(stage, e, checkbox) {

	var checkbox = $(checkbox);

	// If pressing show all apartments
	if (checkbox.hasClass('filter-all')) {
		this.roomsCheckboxes[stage].removeAttr('checked');
		this.checked[stage] = 0;
		this.rooms[stage] = [];
		
		if (!this.allCheckbox[stage][0].checked)
			e.preventDefault();
		
		this.aptRows[stage].show();
	}
	
	// If selecting with room count
	if (checkbox.hasClass('filter-rooms')) {
	
		// If checking or unchecking
		if (checkbox[0].checked) {
			this.checked[stage]++;
			this.rooms[stage].push(checkbox.data('rooms'));
		} else {
			this.checked[stage]--;
			
			if (this.checked[stage] == 0)
				this.rooms[stage] = [];
			else {
			
				var tempRooms = [];
				var roomVal = checkbox.data('rooms');
				
				for (var i=0; i<this.rooms[stage].length; i++) {
					if (this.rooms[stage][i] != roomVal)
						tempRooms.push(this.rooms[stage][i]);
				}
				
				this.rooms[stage] = tempRooms;
			
			}
		}
			
		// If none are checked or all, check show all
		if (this.checked[stage] == this.checkCount[stage] || this.checked[stage] == 0) {
			this.roomsCheckboxes[stage].removeAttr('checked');
			this.allCheckbox[stage].attr('checked', 'checked');
			
			this.checked[stage] = 0;
			this.rooms[stage] = [];
			
			this.aptRows[stage].show();
		}
		
		// If inbetween, remove show all checking and filter apartments
		if (this.checked[stage] > 0 && this.checked[stage] < this.checkCount[stage]) {
			this.allCheckbox[stage].removeAttr('checked');
			
			this.selector[stage] = [];
			for (var i=0; i<this.rooms[stage].length; i++)
				this.selector[stage].push('tr.rooms-'+this.rooms[stage][i]);
			this.selector[stage] = this.selector[stage].join();
			
			this.aptRows[stage].hide();
			this.aptRows[stage].filter(this.selector[stage]).show();
		}
	
	}
		
	if (this.status[stage])
	    this.aptRows[stage].not('.status-ledig').hide();
	
	this.oddEvenAfterFilter(stage);

}

HB.apartmentFilter.toggleStatus = function(stage) {

	this.status[stage] = !this.status[stage];
	
	if (this.status[stage]) {
		this.aptRows[stage].not('.status-ledig').hide();
	} else {
		
		this.aptRows[stage].hide();
		
		if (this.checked[stage] > 0 && this.checked[stage] < this.checkCount[stage])
			$(this.selector[stage]).show();
		else
			this.aptRows[stage].show();
		
	}
	
	this.oddEvenAfterFilter(stage);

}

HB.apartmentFilter.oddEvenAfterFilter = function(stage) {
	
	this.aptRows[stage].removeClass('odd even').not(':hidden').addClass(function(index, oldClass) {
		
		if (((index+1) % 2) == 0)
			return 'even';
		
		return 'odd';
		
	});
	
}

HB.interest = function() {

	HB.interest.init();

}

HB.interest.init = function() {

	this.form = $('#apply-interest');
	this.url = this.form.attr('action');
	this.button = this.form.find('input:submit');
	this.form.find('#interest-ajax').val('1');
	
	// Get form elements
	this.fname = $('#interest-name');
	this.phone = $('#interest-phone');
	this.mail = $('#interest-mail');
	this.apt = $('#interest-apt')[0];
	this.interested = $('#interest-interested')[0];
	this.other = $('#interest-other');
	
	// Bind form submit
	this.form.submit(function(e) { HB.interest.submit(e); });

}

HB.interest.submit = function(e) {

	e.preventDefault();
	
	var name = $.trim(this.fname.val());
	var phone = this.phone.val().replace(/[^\d.]/g, "");
	var mail = $.trim(this.mail.val());
	var apt = this.apt.options[this.apt.selectedIndex].value;
	var other = $.trim(this.other.val());

	if (name.length == 0) {
		alert('Du måste fylla i ditt namn');
		$('#interest-name').focus();
		return false;
	}

	if (phone.length == 0) {
		alert('Du måste fylla i ditt telefonnummer');
		$('#interest-phone').focus();
		return false;
	}

	var mailRegexp = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
	if (!mailRegexp.test(mail)) {
		alert('Du måste fylla i din e-postadress');
		$('#interest-mail').focus();
		return false;
	}
	
	this.button.attr('disabled', 'disabled').addClass('disabled').val('Skickar in..');
	$.post(this.url, this.form.serialize(), function(data) {
	
		if (data == 'OK') {
			HB.interest.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
			// Remove values from fields
			HB.interest.fname.val('');
			HB.interest.phone.val('');
			HB.interest.mail.val('');
			HB.interest.other.val('');
			HB.interest.apt.selectedIndex = 0;
			HB.interest.interested.checked = 0;
			
			alert('Vi har tagit emot din intresseanmälan. Tack för visat intresse!');
		} else {
			HB.interest.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
			alert('Kunde inte ta emot din intresseanmälan. Vänligen försök igen.');
		}
	
	});

}

HB.slideshow = function(el) {
	
	HB.slideshow.init(el);
	
}

// Inits slideshow
HB.slideshow.init = function(container) {

	this.container = container;
	this.containerWidth = this.container.width();
	this.interval = 5000;
	this.fadeInterval = 500;
	this.active = 0;
	this.slides = container.find('.slide').hide()
	this.slideCount = this.slides.size();
	this.playing = true;
	this.animating = false;
	this.timer;
	
	// Don't start if no more than one slide
	if (this.slideCount < 2) {
		this.slides.show();
		return false;
	}
	
	$(window).resize(function() { HB.slideshow.resize(); });
	$(window).bind('load', function() { HB.slideshow.resize(); });
	
	// Wrap slides
	this.slides.wrapAll('<div class="slide-wrapper" />');
	this.wrapper = this.container.find('.slide-wrapper');
	
	// Add slide timer bar
	this.wrapper.append('<div class="slide-timerbar" />');
	this.timerBar = this.wrapper.find('.slide-timerbar');
	this.timerBar.wrap('<div class="slide-timerbar-wrapper" />');
	this.timerBarWrapper = this.wrapper.find('.slide-timerbar-wrapper').hide();
	
	// Add play/pause button
	this.wrapper.append('<div class="play-pause" />');
	this.pauseButton = this.wrapper.find('.play-pause');
	
	// Add click event to play/pause button
	this.pauseButton.click(function() {
		
		if (!$(this).hasClass('paused'))
			HB.slideshow.pause();
		else
			HB.slideshow.resume();
		
	});
	
	// Show timerbar only when hovering with mouse
	this.container.hover(function() {
		HB.slideshow.timerBarWrapper.show();
	}, function() {
		HB.slideshow.timerBarWrapper.hide();
	});
	
	// Add hover event to wrapper
	this.wrapper.hover(function() {
		HB.slideshow.pauseButton.show();
	}, function() {
		HB.slideshow.pauseButton.hide();
	});
	
	// Start slideshow
	this.slides.eq(0).show().css({ 'z-index': 2 });
	this.initTimer();
}

// Next photo in slideshow
HB.slideshow.next = function() {

	this.animating = true;

	this.timerBar.stop().fadeOut(function() {
		$(this).css('width', 0);
	});

	this.slides.eq(this.active).fadeOut(this.fadeInterval, function() {
		$(this).css({ 'z-index': 1 });
	});

	this.active++;
	
	if (this.active == this.slideCount)
		this.active = 0;
		
	this.slides.eq(this.active).fadeIn(this.fadeInterval, function() {
		$(this).css({ 'z-index': 2 });
		
		HB.slideshow.animating = false;
		
		HB.slideshow.initTimer();
	})

}

// Pause the slideshow
HB.slideshow.pause = function() {

	// If animating
	if (this.animating)
		return false;

	// Stop timer related stuff
	clearTimeout(this.timer);
	this.timerBar.stop();
	
	// Add pause class to button
	this.pauseButton.addClass('paused');	
	
}

// Resume the slideshow
HB.slideshow.resume = function() {
	
	// Calculate how much time left
	var left = 1 - (this.timerBar.width()/this.containerWidth);
	var msLeft = this.interval * left;
	
	// Remove paused class
	this.pauseButton.removeClass('paused');
	
	// Restart timers
	this.initTimer(msLeft);
	
}

// Initiate timer related stuff
HB.slideshow.initTimer = function(time) {

	if (typeof time == 'undefined')
		time = this.interval;
	
	this.timer = setTimeout(function() { HB.slideshow.next(); }, time);
	this.timerBar.show().animate({ width: this.containerWidth }, time-100, 'linear');
	
}

HB.slideshow.resize = function() {

	var height = this.slides.eq(this.active).find('img').height();
	
	this.container.height(height);

}