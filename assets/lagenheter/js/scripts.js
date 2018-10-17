// Date polyfill
if (!Date.now) {
	Date.now = function now() {
		return new Date().getTime();
	};
}

(function($) {

	$.fn.calculatorReadMore = function() {

		var container = this;

		var desc,
			collapseHeight;

		if (container.length)
			init();

		function init() {

			// Vars
			collapseHeight = 150;
			desc = container.find('.description');

			// Methods
			adaptHeight();

			// Events
			container.on('click', '.read-more a', expandDesc);

		}

		function expandDesc(e) {

			e.preventDefault();

			desc.find('.read-more').remove();

			desc.css('height', 'auto');

		}

		function adaptHeight() {

			if (desc.height() > collapseHeight) {

				desc.css({
					'height': collapseHeight + 'px',
					'overflow': 'hidden'
				});

				desc.append('<div class="read-more"><a href="#">Läs mer</a></div>');

			}

		}

	}

	$('.apartment .calculator').calculatorReadMore();

})(jQuery);

(function($) {

	$.fn.dataTable.ext.search.push(
		function( settings, data, dataIndex ) {

			var deposit = $(settings.nTable).data('deposit');

			if (typeof deposit != 'undefined') {

				var deposit_val = parseInt($(data[5]).attr('title'));

				deposit = deposit.split('–');

				if (deposit_val < parseInt(deposit[0]) || deposit_val > parseInt(deposit[1]))
					return false;

			}

			return true;

		}
	);

	$.fn.dataTable.ext.search.push(
		function( settings, data, dataIndex ) {

			var size = $(settings.nTable).data('size');

			if (typeof size != 'undefined') {

				var size_val = parseInt(data[4]);

				size = size.split('–');

				if (size_val < parseInt(size[0]) || size_val > parseInt(size[1]))
					return false;

			}

			return true;

		}
	);

	$.fn.dataTable.ext.search.push(
		function( settings, data, dataIndex ) {

			var floor = $(settings.nTable).data('floor');

			if (typeof floor != 'undefined') {

				var floor_val = parseInt(data[2]);

				floor = floor.split('–');

				if (floor_val < parseInt(floor[0]) || floor_val > parseInt(floor[1]))
					return false;

			}

			return true;

		}
	);

	$.fn.dataTable.ext.search.push(
		function( settings, data, dataIndex ) {

			var rooms = $(settings.nTable).data('rooms');

			if (typeof rooms != 'undefined' && rooms.length > 0) {

				rooms = rooms.split('::');

				if (rooms.indexOf(data[3]) < 0)
					return false;

			}

			return true;

		}
	);

	$.fn.dataTable.ext.search.push(
		function( settings, data, dataIndex ) {

			var status = $(settings.nTable).data('status');

			if (typeof status != 'undefined' && status.length > 0) {

				status = status.split('::');

				if (status.indexOf(data[8]) < 0)
					return false;

			}

			return true;

		}
	);

})(jQuery);

(function($) {

	$.fn.apartmentList = function() {

		var containers = this;

		var filters,
			hashTimer,
			loadedSettings,
			gridTmpl,
			view,
			adjacents,
			current_stage,
			lazyload,
			iOS;

		if (containers.length)
			init();

		function init() {

			// Vars
			hashTimer = false;
			loadedSettings = false;
			filters = [];
			view = [];
			containers.each(function(index) { view[(index+1)] = 'list' });
			adjacents = false;
			lazyload = false;
			iOS = !!navigator.platform && /iPad|iPhone|iPod/.test(navigator.platform);

			// Events
			containers.on('apt-filtered', updateList);
			containers.on('click', '.button-filter .btn', filterSelect);
			containers.on('click', '.select-view i', selectView);
			containers.on('click', '.reset-filter', resetFilter);

			// Methods
			createDataTables();
			createGridView();
			createFilters();
			readSettings();
			setAdjacentLinks();
			disableRangeSliders();

		}

		function disableRangeSliders() {

			if (iOS) {

				$('.slider-setting').addClass('disable-iOS');

			}

		}

		function setAdjacentLinks() {

			var highlight;

			if (!adjacents) {
				if ($('nav.apartment-objects').length) {

					current_stage = $('.apartment').data('stage');;

					var links = $('nav.apartment-objects').find('a');

					adjacents = {
						prev: links.eq(0),
						next: links.eq(2)
					};

					$('.apartment-list.stage-'+current_stage).find('.list-view').on('order.dt', setAdjacentLinks);

				}
			}

			switch (view[current_stage]) {

				case 'list':
					highlight = $('.list-view tr.highlight');

					if (highlight.length) {

						if (highlight.prev().length) {
							adjacents.prev.attr('href', highlight.prev().data('url'));
							adjacents.prev.removeClass('inactive');
						} else {
							adjacents.prev.addClass('inactive');
						}

						if (highlight.next().length) {
							adjacents.next.attr('href', highlight.next().data('url'));
							adjacents.next.removeClass('inactive');
						} else {
							adjacents.next.addClass('inactive');
						}

					} else {

						var apts = $('.apartment-list.stage-'+current_stage).find('.list-view tbody tr');

						if (apts.find('.dataTables_empty').length) {
							adjacents.prev.addClass('inactive');
							adjacents.next.addClass('inactive');

							return;
						}

						adjacents.prev.addClass('inactive');

						adjacents.next.attr('href', apts.eq(0).data('url'));
						adjacents.next.removeClass('inactive');

					}


					break;

				case 'grid':
					highlight = $('.apt-wrap.highlight');

					if (highlight.length) {

						if (highlight.prev().length) {
							adjacents.prev.attr('href', highlight.prev().find('a').attr('href'));
							adjacents.prev.removeClass('inactive');
						} else {
							adjacents.prev.addClass('inactive');
						}

						if (highlight.next().length) {
							adjacents.next.attr('href', highlight.next().find('a').attr('href'));
							adjacents.next.removeClass('inactive');
						} else {
							adjacents.next.addClass('inactive');
						}

					} else {

						var apts = $('.apartment-list.stage-'+current_stage).find('.grid-view .apt-wrap');

						if (!apts.length) {
							adjacents.prev.addClass('inactive');
							adjacents.next.addClass('inactive');

							return;
						}

						adjacents.prev.addClass('inactive');

						adjacents.next.attr('href', apts.eq(0).find('a').attr('href'));
						adjacents.next.removeClass('inactive');

					}

					break;

			}

		}

		function resetFilter(e) {

			e.preventDefault();

			var link = $(this);
			var aptList = link.closest('.apartment-list');
			var table = aptList.find('table.list-view');
			var stage = aptList.data('stage');
			var sliders = aptList.find('div.range');
			var button_filters = aptList.find('.button-filter');
			var data = aptList.data();

			var safe_attributes = ['datatable', 'stage', 'view'];

			for (var attr in data) {

				if (safe_attributes.indexOf(attr) < 0) {
					aptList.removeData(attr);
					table.removeData(attr)
				}

			}

			sliders.each(function() {

				var slider = $(this);
				var options = slider.slider('option');
				var values = [options.min, options.max];

				slider.slider('values', values);
				slider.slider('option', 'update').call(slider, values);


			});

			button_filters.find('.btn').removeClass('active');

			$.removeCookie('apartment-filter', { domain: cookie_domain, path: cookie_path });

			window.location.hash = '/';

			filters[stage] = [];

			aptList.trigger('apt-filtered');

		}

		function selectView() {

			var el = $(this);
			var index = el.index();
			var aptList = el.closest('.apartment-list');

			if (el.hasClass('active'))
				return false;

			switch (index) {

				case 0:
					aptList.data('view', 'grid');

					setView(aptList, 'list');

					break;

				case 1:
					aptList.data('view', 'list');

					setView(aptList, 'grid');

					break;

			}

			aptList.trigger('apt-filtered');

		}

		function setView(aptList, newView) {

			var stage = aptList.data('stage');
			var viewButtons = aptList.find('.select-view i');

			if (newView != view[stage]) {

				view[stage] = newView;
				viewButtons.removeClass('active');

				switch (newView) {

					case 'list':
						viewButtons.eq(1).addClass('active');

						aptList.find('.dataTables_wrapper').show();
						aptList.find('.grid-view').hide();

						break;

					case 'grid':
						viewButtons.eq(0).addClass('active');

						aptList.find('.dataTables_wrapper').hide();
						aptList.find('.grid-view').show();

						lazyload = new LazyLoad({
							elements_selector: ".lazyload"
						});

						break;

				}

			}

		}

		function createGridView() {

			var tmplSource = document.getElementById('product-grid-template').innerHTML;

			gridTmpl = Handlebars.compile(tmplSource);

			containers.each(function(index, el) {

				var container = $(this).find('.grid-view');
				var html = gridTmpl(apartments[index]);

				container.html(html);

			});

		}

		function updateGridView(stage, aptList) {

			var html;
			var filtered_data = $.extend(true, {}, apartments[stage-1]);

			for (var i=0; i<filters[stage].length; i++) {

				var filter = filters[stage][i].split('=');

				switch (filter[0]) {

					case 'deposit':
						filter = filter[1].split('–');

						filter[0] = parseInt(filter[0]);
						filter[1] = parseInt(filter[1]);

						if (isNaN(filter[0]))
							filter[0] = 0;

						if (isNaN(filter[1]))
							filter[1] = 999999999999;

						for (var j=0; j<filtered_data.apartments.length; j++) {

							if (filtered_data.apartments[j].deposit < filter[0] || filtered_data.apartments[j].deposit > filter[1])
								filtered_data.apartments[j].hidden = true;

						}

						break;

					case 'size':
						filter = filter[1].split('–');

						filter[0] = parseInt(filter[0]);
						filter[1] = parseInt(filter[1]);

						if (isNaN(filter[0]))
							filter[0] = 0;

						if (isNaN(filter[1]))
							filter[1] = 999999999999;

						for (var j=0; j<filtered_data.apartments.length; j++) {

							if (filtered_data.apartments[j].size < filter[0] || filtered_data.apartments[j].size > filter[1])
								filtered_data.apartments[j].hidden = true;

						}

						break;

					case 'floor':
						filter = filter[1].split('–');

						filter[0] = parseInt(filter[0]);
						filter[1] = parseInt(filter[1]);

						if (isNaN(filter[0]))
							filter[0] = 0;

						if (isNaN(filter[1]))
							filter[1] = 999999999999;

						for (var j=0; j<filtered_data.apartments.length; j++) {

							if (filtered_data.apartments[j].floor < filter[0] || filtered_data.apartments[j].floor > filter[1])
								filtered_data.apartments[j].hidden = true;

						}

						break;

					case 'rooms':
						filter = filter[1].split('::');

						for (var j=0; j<filtered_data.apartments.length; j++) {

							if (filter.indexOf(filtered_data.apartments[j].rooms) < 0)
								filtered_data.apartments[j].hidden = true;

						}

						break;

					case 'status':
						filter = filter[1].split('::');

						for (var j=0; j<filtered_data.apartments.length; j++) {

							if (filter.indexOf(filtered_data.apartments[j].status) < 0)
								filtered_data.apartments[j].hidden = true;

						}

						break;

				}

			};

			var hiddenCount = 0;
			for (var i=0; i<filtered_data.apartments.length; i++) {

				if (filtered_data.apartments[i].hidden)
					hiddenCount++;

			}

			if (hiddenCount == filtered_data.apartments.length)
				filtered_data.no_records = true;

			var container = aptList.find('.grid-view');
			html = gridTmpl(filtered_data);

			container.html(html);

		}

		function updateList(e) {

			var aptList = $(this);
			var stage = aptList.data('stage');
			var dataTable = aptList.data('datatable');
			var view = aptList.data('view');

			if (!view)
				view = 'list';

			var data = aptList.data();

			filters[stage] = [];
			for (var x in data) {

				if (typeof data[x] != 'object' && x != 'stage' && (data[x].length || typeof data[x] == 'number')) {

					filters[stage].push(x + '=' + data[x]);

				}

			}

			if (view == 'list') {
				dataTable.draw();

				setView(aptList, 'list');
			}

			if (view == 'grid') {
				updateGridView(stage, aptList);

				setView(aptList, 'grid');
			}

			if (adjacents)
				setAdjacentLinks();

			buildHash();

		}

		function buildHash() {

			if (!loadedSettings) {
				return;
			}

			var hash = [];

			for (var stage in filters) {

				hash.push((parseInt(stage)) + '==' + encodeURI(filters[stage].join(',')));

			}

			if (hashTimer)
				clearTimeout(hashTimer);

			hashTimer = setTimeout(function() {

				window.location.hash = hash.join(':::');
				$.cookie('apartment-filter', decodeURI(hash.join(':::')), { domain: cookie_domain, path: cookie_path, expires: 31 });

			}, 500);

		}

		function readSettings() {

			var list_settings = '';
			var hash = [];
			var local_filters = {};
			var cookie_filter = $.cookie('apartment-filter');

			if (typeof default_list_settings != 'undefined')
				list_settings = default_list_settings;

			if (typeof cookie_filter != 'undefined')
				list_settings = cookie_filter;

			if (window.location.hash.length || list_settings.length) {

				if (window.location.hash.length)
					hash = decodeURI(window.location.hash).substr(1).split(':::');
				else
					hash = list_settings.split(':::');

				for (var i=0; i<hash.length; i++) {

					var stage = hash[i].split('==')[0];
					local_filters[stage] = hash[i].substr(3).split(',');

					for (var x in local_filters[stage])
						local_filters[stage][x] = local_filters[stage][x].split('=');

				}

			}

			setFilters(local_filters);

			loadedSettings = true;

		}

		function setFilters(filter_list) {

			var table;
			var filter = false;
			var aptLists = $('.apartment-list');

			for (var stage in filter_list) {


				table = aptLists.filter('.stage-'+stage).find('table');

				for (var i=0; i<filter_list[stage].length; i++) {

					filter = filter_list[stage][i];

					aptLists.filter('.stage-'+stage).data(filter[0], filter[1]);
					table.data(filter[0], filter[1]);

					var filterEl = aptLists.filter('.stage-'+stage).find('.filter-'+filter[0]);
					setFilterElementState(filterEl, filter[1]);

				}

				aptLists.filter('.stage-'+stage).trigger('apt-filtered');

			}

		}

		function setFilterElementState(el, state) {

			switch (el.data('type')) {

				case 'range':

					var values = state.split('–');
					values[0] = parseInt(values[0]);
					values[1] = parseInt(values[1]);

					var oldValues = el.slider('values');

					if (isNaN(values[0]))
						values[0] = oldValues[0];

					if (isNaN(values[1]))
						values[1] = oldValues[1];

					el.slider('values', values);
					el.slider('option', 'update').call(el, values);

					break;

				case 'buttons':

					var selected = state.split('::');
					var buttons = el.find('.btn');

					buttons.each(function() {

						var btn = $(this);

						if (selected.indexOf(btn.data('value').toString()) >= 0)
							btn.addClass('active');

					});

					break;

			}

		}

		function filterSelect() {

			var btn = $(this);
			var filterGroup = btn.closest('.button-filter');
			var filterValue = filterGroup.data('value');
			var aptList = filterGroup.closest('.apartment-list');
			var selected = [];

			btn.toggleClass('active');

			filterGroup.find('.btn.active').each(function() {

				selected.push($(this).data('value'));

			});

			aptList.data(filterValue, selected.join('::'));
			aptList.find('table').data(filterValue, selected.join('::'));

			aptList.trigger('apt-filtered')

		}

		function createFilters() {

			containers.each(function() {

				createSliders(this);

			});
		}

		function createDataTables() {

			var dt_settings = {
				'searching': true,
				'info': false,
				'paging': false,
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
				'language': {
					'zeroRecords': 'Din filtrering matchade inga lägenheter'
				}
			};

			containers.each(function() {

				$(this).data('datatable', $(this).find('table').DataTable(dt_settings));

			});

		}

		function createSliders(node) {

			var aptList = $(node);
			var sliders = aptList.find('.range');

			sliders.each(function() {

				var el = $(this);
				var value = el.data('value');
				var suffix = el.data('suffix');
				var replace = el.data('replace');

				var startMinVal = el.data('min');
				var startMaxVal = el.data('max');

				if (replace) {
					var regex = new RegExp(replace, 'g');
					startMinVal = startMinVal.toString().replace(regex, el.data('replace-with'));
					startMaxVal = startMaxVal.toString().replace(regex, el.data('replace-with'));
				}

				if (suffix) {
					startMinVal += suffix;
					startMaxVal += suffix;
				}

				var html = '<h6>' + el.data('title') + ': <span class="min">'+startMinVal+'</span> – <span class="max">'+startMaxVal+'</span></h6>';
				var parent = el.wrap('<div class="range-wrapper"></div>').parent().prepend(html);

				var min = parent.find('.min');
				var max = parent.find('.max');

				el.slider({
					range: true,
					min: el.data('min'),
					max: el.data('max'),
					values: [el.data('min'), el.data('max')],
					step: el.data('step'),
					update: function(values) {
						var minVal = values[0];
						var maxVal = values[1];

						if (replace) {
							var regex = new RegExp(replace, 'g');
							minVal = minVal.toString().replace(regex, el.data('replace-with'));
							maxVal = maxVal.toString().replace(regex, el.data('replace-with'));
						}

						if (suffix) {
							minVal += suffix;
							maxVal += suffix;
						}

						min.html(minVal);
						max.html(maxVal);
					},
					slide: function(event, ui) {
						var minVal = ui.values[0];
						var maxVal = ui.values[1];

						if (replace) {
							var regex = new RegExp(replace, 'g');
							minVal = minVal.toString().replace(regex, el.data('replace-with'));
							maxVal = maxVal.toString().replace(regex, el.data('replace-with'));
						}

						if (suffix) {
							minVal += suffix;
							maxVal += suffix;
						}

						min.html(minVal);
						max.html(maxVal);

						var table = aptList.find('table');

						aptList.data(value, ui.values[0] + '–' + ui.values[1]);
						table.data(value, ui.values[0] + '–' + ui.values[1]);

						aptList.trigger('apt-filtered');
					}
				});

			});

		}

	}

	$('.apartment-list').apartmentList();

})(jQuery);

// Light gallery
(function($) {

	$.fn.aptGallery = function() {

		var container = this;

		if (container.length > 0)
			init();

		function init() {

			container.on('click', 'a', openImage);

		}

		function openImage(e) {

			e.preventDefault();

			var link = $(this)
			var siblings = link.parent().siblings().not('nav');

			var data = [{
				'src': link.attr('href'),
				'subHtml': '<h4>'+ link.attr('title') +'</h4>'
			}]

			if (siblings.length) {

				siblings.each(function() {

					var link = $(this).find('a');

					data.push({
						'src': link.attr('href'),
						'subHtml': '<h4>'+ link.attr('title') +'</h4>'
					});

				});

			}

			parentIFrame.sendMessage({ type: 'image', data: data });

		}

	}

	$(function() {

		$('.apartment .device-desktop .images').aptGallery();

	});


})(jQuery);

// Decode mail
(function($) {

	$.fn.decodeMail = function() {

		var mailFields = this;

		if (mailFields.length > 0) {

			mailFields.each(function(index, obj) {

				var field = $(obj);

				field.html(base64_decode(field.data('mail')));

			});

		}

	}

	$(function() {

		$('.decode-email').decodeMail();

	});

})(jQuery);

(function($) {

	$.fn.countdown = function() {

		var container = this;

		var url,
			timeLeft,
			dateCountdown,
			countdownData,
			afterCountdownData,
			hiddenData,
			offset,
			tmplDesktop,
			tmplMobile,
			tmplDays,
			tmplHours,
			tmplMinutes,
			tmplSeconds;

		var days,
			hours,
			minutes,
			seconds;

		if (container.length)
			init();

		function init() {

			// Vars
			url = container.data('url');
			timeLeft = container.data('time') + 2;
			if (container.data('test') == 'yes')
				timeLeft = 5;
			dateCountdown = new Date(Date.now() + (timeLeft*1000));
			countdownData = $('.countdown-data');
			tmplDesktop = $('.highlight-right');
			tmplMobile = $('.highlight-full.device-phone').last();
			tmplDays = container.find('.countdown-days .value');
			tmplHours = container.find('.countdown-hours .value');
			tmplMinutes = container.find('.countdown-minutes .value');
			tmplSeconds = container.find('.countdown-seconds .value');

			if (countdownData.length)
				afterCountdownData = $.parseJSON( base64_decode(countdownData.html()) );

			if (container.parent().hasClass('countdown-wrapper') && container.parent().find('.hidden-data').length > 0)
				hiddenData = container.parent().find('.hidden-data').html();
			else
				hiddenData = false;

			// Methods
			startCountdown();
			preloadAfterCountdownImages();

		}

		function startCountdown() {

			offset = Math.floor(dateCountdown.getTime()/1000) - Math.floor(Date.now()/1000);

			if (offset<=0) {
				showOffer();
				return;
			}

			days = Math.floor(offset/86400);
			offset -= days*86400;

			hours = Math.floor(offset/3600);
			offset -= hours*3600;

			minutes = Math.floor(offset/60);
			seconds = offset - (minutes*60);

			days = days<10 ? '0' + days : days;
			hours = hours<10 ? '0' + hours : hours;
			minutes = minutes<10 ? '0' + minutes : minutes;
			seconds = seconds<10 ? '0' + seconds : seconds;

			tmplDays.html(days);
			tmplHours.html(hours);
			tmplMinutes.html(minutes);
			tmplSeconds.html(seconds);

			setTimeout(startCountdown, 1000);

		}

		function preloadAfterCountdownImages() {

			if (afterCountdownData && afterCountdownData.image) {
				var desktopImage = new Image();
				desktopImage.src = afterCountdownData.image.replace(/&amp;/g, '&');
			}

			if (afterCountdownData && afterCountdownData.image) {
				var mobileImage = new Image();
				mobileImage.src = afterCountdownData.image_mobile.replace(/&amp;/g, '&');
			}

		}

		function showOffer() {

			if (hiddenData) {
				container.parent().html(hiddenData);
				return;
			}

			if (container.parent().hasClass('countdown-wrapper')) {
				location.reload();
				return;
			}

			container.fadeOut(function() {

				tmplDesktop.html('<img src="'+afterCountdownData.image+'" alt="Information" />');

				if (afterCountdownData.link) {
					tmplDesktop.wrapInner('<a href="'+afterCountdownData.link+'"></a>');
				}

				if (tmplMobile.length && afterCountdownData.image_mobile) {

					tmplMobile.html('<img src="'+afterCountdownData.image_mobile+'" alt="Information" />');

					if (afterCountdownData.link_mobile) {
						tmplMobile.wrapInner('<a href="'+afterCountdownData.link_mobile+'"></a>');
					}

				}

			});

		}

	}

	$(function() {

		$('.countdown').countdown();

	});

})(jQuery);

(function($) {

	$.fn.stageSelector = function() {

		var selectors = this;

		var stages,
			apartments;

		if (selectors.length > 0)
			init();

		function init() {

			// Vars
			apartments = $('tr.apartment');


			// Methods
			selectors.change(updateSelected);

		}

		function updateApartments() {

			apartments.show();

			apartments.not(stages.join(',')).hide();

		}

		function updateSelected() {

			var selected = selectors.filter(':checked');

			stages = [];

			selected.each(function() {

				stages.push('.' + $(this).data('stage'));

			});

			updateApartments();

		}

	}

	$(function() {

		$('.stage-selector').stageSelector();;

	});

})(jQuery);

var DEVICE = { phone: false,  tablet: false }

$(function() {

	DEVICE.tablet = ($('.device-tablet:visible').length > 0);
	DEVICE.phone = ($('.device-phone:visible').length > 0);
	
	// If apartment
	if ($('section.apartment').length > 0 && !DEVICE.phone)
		HB.aptGallery();
		
	// If apartment plans
	if ($('section.apartment-plans').length > 0) {
		
		$('.apartment-plan tbody tr').click(function(e) {
		
			var url = $(this).data('url');
			
			window.location = url;
		
		});
		
	}
	
	// If apartment groups
	if ($('section.apartment-groups').length > 0)
		HB.aptGroupGallery();
	
	// If interest apply
	if ($('section.apply-interest').length > 0)
		HB.interest();
		
	// If apartment list
	if ($('.apartment-list').length > 0) {
		
		// If user clicks table row it takes them to that apartment
		$('.apartment-list').on('click', 'tbody tr', function(e) {
		
			var url = $(this).data('url');
			
			window.location = url;
		
		});
	}

	// Responsive stuff
	if ($('.image-gallery .swiper-container .swiper-slide').length > 1 && !$('.image-gallery').hasClass('apartment-gallery')) {
		var gallery = $('.image-gallery .swiper-container');
		var pagination = gallery.next();
		$('.image-gallery .swiper-container').swiper({
			loop: true,
			calculateHeight: true,
			pagination: pagination[0]
		});
	}
	if ($('.image-gallery .swiper-container .swiper-slide').length > 1 && $('.image-gallery').hasClass('apartment-gallery')) {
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
		for (var x = 0; x < images.length; x++)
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