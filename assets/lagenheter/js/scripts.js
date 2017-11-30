var DEVICE = { phone: false,  tablet: false }

$(function() {

	DEVICE.tablet = ($('.device-tablet:visible').size() > 0);
	DEVICE.phone = ($('.device-phone:visible').size() > 0);
	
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
	if ($('section.apartment-groups').size() > 0)
		HB.aptGroupGallery();
	
	// If interest apply
	if ($('section.apply-interest').size() > 0)
		HB.interest();
		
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