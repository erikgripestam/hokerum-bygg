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
	
	// If fault report apt
	if ($('section.fault-report-apt').size() > 0 || $('section.fault-report-premise').size() > 0)
		HB.faultReport();
		
	// If image gallery
	if ($('section.image-gallery').size() > 0 && !DEVICE.phone)
		HB.imageGallery();
		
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

var HB = {};
HB.aptGallery = function() {

	HB.aptGallery.init();

}

HB.aptGallery.init = function() {

	this.container = $('section.apartment');
	this.imagesContainer = this.container.find('.images');
	this.imageContainers = this.imagesContainer.find('.image');
	this.images = this.imagesContainer.find('img');
	this.map = this.imagesContainer.find('.map');
	
	if (this.images.size() < 2 && this.map.size() == 0)
		return false;
	
	this.imageContainers.wrapAll('<section class="images-wrapper" />');
	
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
	
	// If found map
	if (this.map.size() > 0) {
		this.navContainer.find('ul').append('<li>Karta</li>');
	}
	
	this.navLinks = this.navContainer.find('li');
	this.navLinks.eq(0).addClass('active');
	
	// Bind navigation links
	this.navLinks.click(function() {
	
		$this = $(this);
	
		if ($this.hasClass('active'))
			return false;
			
		HB.aptGallery.navLinks.removeClass('active');
		$this.addClass('active');
		
		var newActive = HB.aptGallery.imageContainers.hide().eq($this.index()).show();
		
		if (newActive.hasClass('map') && !newActive.hasClass('loaded')) {
			newActive.html('');
			var mapData = newActive.data('map');
			mapData = base64_decode(mapData);
			newActive.html(mapData).addClass('loaded');
		}
	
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
	
		imgHtml += '<img'+rightCss+' src="/assets/main/images/thumb.php?src='+imgUrl+'&w=106&h=80" alt="Bildgalleri"'+imgText+' />';
	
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

HB.faultReport = function() {

	HB.faultReport.init();

}

HB.faultReport.init = function() {

	this.form = $('#fault-report');
	this.url = this.form.attr('action');
	this.button = this.form.find('input:submit');
	this.form.find('.ajax-val').val('1');
	
	// Get form elements
	this.fname = $('#fault-name');
	this.phone = $('#fault-phone');
	this.mail = $('#fault-mail');
	this.desc = $('#fault-desc');
	
	// Bind form submit
	this.form.submit(function(e) { HB.faultReport.submit(e); });

}

HB.faultReport.submit = function(e) {

	e.preventDefault();
	
	var name = $.trim(this.fname.val());
	var phone = this.phone.val().replace(/[^\d.]/g, "");
	var mail = $.trim(this.mail.val());
	var desc = $.trim(this.desc.val());

	if (name.length == 0) {
		alert('Du måste fylla i ditt namn');
		$('#fault-name').focus();
		return false;
	}

	if (phone.length == 0) {
		alert('Du måste fylla i ditt telefonnummer');
		$('#fault-phone').focus();
		return false;
	}

	if (desc.length == 0) {
		alert('Du måste beskriva ditt ärende');
		$('#fault-desc').focus();
		return false;
	}

	var mailRegexp = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
	if (mail.length > 0 && !mailRegexp.test(mail)) {
		alert('Du måste fylla i en korrekt e-postadress');
		$('#fault-mail').focus();
		return false;
	}
	
	this.button.attr('disabled', 'disabled').addClass('disabled').val('Skickar in..');
	$.post(this.url, this.form.serialize(), function(data) {
	
		if (data == 'OK') {
			HB.faultReport.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
			// Remove values from fields
			HB.faultReport.fname.val('');
			HB.faultReport.phone.val('');
			HB.faultReport.mail.val('');
			HB.faultReport.desc.val('');
			
			alert('Vi har tagit emot din felanmälan. Vi återkommer inom kort!');
		} else {
			HB.faultReport.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
			alert('Kunde inte ta emot din felanmälan. Vänligen försök igen.');
		}
	
	});

}

HB.interestApt = function() {

	HB.interestApt.init();

}

HB.interestApt.init = function() {

	this.form = $('#apply-interest-apt');
	this.url = this.form.attr('action');
	this.button = this.form.find('input:submit');
	this.form.find('#interest-ajax').val('1');
	
	// Get form elements
	this.fname = $('#interest-name');
	this.city = $('#interest-city');
	this.phone = $('#interest-phone');
	this.mail = $('#interest-mail');
	this.apt = $('#interest-apt')[0];
	this.interested = $('#interest-other-info')[0];
	this.other = $('#interest-other');
	
	// Bind form submit
	this.form.submit(function(e) { HB.interestApt.submit(e); });

}

HB.interestApt.submit = function(e) {

	e.preventDefault();
	
	var name = $.trim(this.fname.val());
	var city = $.trim(this.city.val());
	var phone = this.phone.val().replace(/[^\d.]/g, "");
	var mail = $.trim(this.mail.val());
	var apt = this.apt.options[this.apt.selectedIndex].value;
	var other = $.trim(this.other.val());

	if (name.length == 0) {
		alert('Du måste fylla i ditt namn');
		$('#interest-name').focus();
		return false;
	}

	if (city.length == 0) {
		alert('Du måste fylla i din ort');
		$('#interest-city').focus();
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
			HB.interestApt.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
			// Remove values from fields
			HB.interestApt.fname.val('');
			HB.interestApt.city.val('');
			HB.interestApt.phone.val('');
			HB.interestApt.mail.val('');
			HB.interestApt.other.val('');
			HB.interestApt.apt.selectedIndex = 0;
			HB.interestApt.interested.checked = 0;
			
			alert('Vi har tagit emot din intresseanmälan. Tack för visat intresse!');
		} else {
			HB.interestApt.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
			alert('Kunde inte ta emot din intresseanmälan. Vänligen försök igen.');
		}
	
	});

}

HB.interestPremise = function() {

	HB.interestPremise.init();

}

HB.interestPremise.init = function() {

	this.form = $('#apply-interest-premise');
	this.url = this.form.attr('action');
	this.button = this.form.find('input:submit');
	this.form.find('#interest-ajax').val('1');
	
	// Get form elements
	this.fname = $('#interest-name');
	this.phone = $('#interest-phone');
	this.mail = $('#interest-mail');
	this.premise = $('#interest-premise')[0];
	this.other = $('#interest-other');
	this.interested = $('#interest-other-info')[0];
	
	// Bind form submit
	this.form.submit(function(e) { HB.interestPremise.submit(e); });

}

HB.interestPremise.submit = function(e) {

	e.preventDefault();
	
	var name = $.trim(this.fname.val());
	var phone = this.phone.val().replace(/[^\d.]/g, "");
	var mail = $.trim(this.mail.val());
	var premise = this.premise.options[this.premise.selectedIndex].value;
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
			HB.interestPremise.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
			// Remove values from fields
			HB.interestPremise.fname.val('');
			HB.interestPremise.phone.val('');
			HB.interestPremise.mail.val('');
			HB.interestPremise.other.val('');
			HB.interestPremise.premise.selectedIndex = 0;
			HB.interestPremise.interested.checked = 0;
			
			alert('Vi har tagit emot din intresseanmälan. Tack för visat intresse!');
		} else {
			HB.interestPremise.button.removeAttr('disabled').removeClass('disabled').val('Skicka in');
			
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
	this.slides = container.find('.slide').hide();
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
	this.timerBar.show().animate({ width: '100%' }, time-100, 'linear');
	
}

HB.slideshow.resize = function() {

	var height = this.slides.eq(this.active).find('img').height();
	
	this.container.height(height);

}

function utf8_decode (str_data) {
    // http://kevin.vanzonneveld.net
    // +   original by: Webtoolkit.info (http://www.webtoolkit.info/)
    // +      input by: Aman Gupta
    // +   improved by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // +   improved by: Norman "zEh" Fuchs
    // +   bugfixed by: hitwork
    // +   bugfixed by: Onno Marsman
    // +      input by: Brett Zamir (http://brett-zamir.me)
    // +   bugfixed by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // *     example 1: utf8_decode('Kevin van Zonneveld');
    // *     returns 1: 'Kevin van Zonneveld'
    var tmp_arr = [],
        i = 0,
        ac = 0,
        c1 = 0,
        c2 = 0,
        c3 = 0;

    str_data += '';

    while (i < str_data.length) {
        c1 = str_data.charCodeAt(i);
        if (c1 < 128) {
            tmp_arr[ac++] = String.fromCharCode(c1);
            i++;
        } else if (c1 > 191 && c1 < 224) {
            c2 = str_data.charCodeAt(i + 1);
            tmp_arr[ac++] = String.fromCharCode(((c1 & 31) << 6) | (c2 & 63));
            i += 2;
        } else {
            c2 = str_data.charCodeAt(i + 1);
            c3 = str_data.charCodeAt(i + 2);
            tmp_arr[ac++] = String.fromCharCode(((c1 & 15) << 12) | ((c2 & 63) << 6) | (c3 & 63));
            i += 3;
        }
    }

    return tmp_arr.join('');
}

function base64_decode (data) {
    // http://kevin.vanzonneveld.net
    // +   original by: Tyler Akins (http://rumkin.com)
    // +   improved by: Thunder.m
    // +      input by: Aman Gupta
    // +   improved by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // +   bugfixed by: Onno Marsman
    // +   bugfixed by: Pellentesque Malesuada
    // +   improved by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // +      input by: Brett Zamir (http://brett-zamir.me)
    // +   bugfixed by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
    // *     example 1: base64_decode('S2V2aW4gdmFuIFpvbm5ldmVsZA==');
    // *     returns 1: 'Kevin van Zonneveld'
    // mozilla has this native
    // - but breaks in 2.0.0.12!
    //if (typeof this.window['btoa'] == 'function') {
    //    return btoa(data);
    //}
    var b64 = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=";
    var o1, o2, o3, h1, h2, h3, h4, bits, i = 0,
        ac = 0,
        dec = "",
        tmp_arr = [];

    if (!data) {
        return data;
    }

    data += '';

    do { // unpack four hexets into three octets using index points in b64
        h1 = b64.indexOf(data.charAt(i++));
        h2 = b64.indexOf(data.charAt(i++));
        h3 = b64.indexOf(data.charAt(i++));
        h4 = b64.indexOf(data.charAt(i++));

        bits = h1 << 18 | h2 << 12 | h3 << 6 | h4;

        o1 = bits >> 16 & 0xff;
        o2 = bits >> 8 & 0xff;
        o3 = bits & 0xff;

        if (h3 == 64) {
            tmp_arr[ac++] = String.fromCharCode(o1);
        } else if (h4 == 64) {
            tmp_arr[ac++] = String.fromCharCode(o1, o2);
        } else {
            tmp_arr[ac++] = String.fromCharCode(o1, o2, o3);
        }
    } while (i < data.length);

    dec = tmp_arr.join('');

    return dec;
}