(function($) {

	$.fn.uploadPdfFile = function() {

		var container = this;

		var blog_id,
			pdf_id,
			totalPages,
			processedPages,
			progressWrapper,
			progressStatus,
			progressPercent;

		if (container.length)
			init();

		function init() {

			blog_id = $('.pdf-images').data('blog-id');
			progressWrapper = $('.pdf-conversion-progress-wrapper');
			progressStatus = progressWrapper.find('.status');
			progressPercent = progressWrapper.find('.progress');

			var uppy = Uppy.Core({
				autoProceed: true,
				onBeforeUpload: disableUploadBox
			});

			uppy.use(Uppy.XHRUpload, {
				endpoint: '/ajax/pdf_upload.php?blogid='+blog_id,
				fieldName: 'pdf[]'
			});
			uppy.use(Uppy.DragDrop, {
				target: '.UppyDragDrop',
				locale: {
					strings: {
						dropHereOr: 'Släpp din fil här eller',
						browse: 'bläddra efter fil'
					}
				}
			});
			uppy.use(Uppy.StatusBar, {
				target: '.UppyInput-Progress',
				hideAfterFinish: false,
				hideUploadButton: true,
				locale: {
					strings: {
						uploading: 'Laddar upp',
						uploadComplete: 'Uppladdning färdig',
						uploadFailed: 'Uppladdning misslyckades',
						pleasePressRetry: 'Vänligen försök igen',
						paused: 'Pausad',
						error: 'Fel',
						retry: 'Försök igen',
						pressToRetry: 'Klicka för att försöka igen',
						retryUpload: 'Försök igen',
						resumeUpload: 'Återuppta uppladdning',
						cancelUpload: 'Avbryt uppladdning',
						pauseUpload: 'Pausa uppladdning'
					}
				}
			});

			uppy.on('upload-success', function(fileId, resp, uploadURL) {
				processPdfPages(resp.id, resp.pages);
			});

			uppy.run();

		};

		function disableUploadBox() {

			$('.UppyDragDrop').addClass('disabled').append('<div class="overlay"></div>');

		}

		function processPdfPages(id, pages) {

			pdf_id = id;
			totalPages = pages;
			processedPages = 0;

			progressWrapper.addClass('uploading');

			processPage(1)

		}

		function processPage(nr) {

			progressStatus.html('Behandlar sida ' + nr + ' av ' + totalPages);

			$.post('/ajax/pdf_process.php', { page: nr, id: pdf_id, blog_id: blog_id }, function(resp) {

				processedPages++;

				if (processedPages < totalPages) {
					processPage(nr+1);
					progressPercent.css('width', ((processedPages/totalPages)*100) + '%');
				} else {
					progressWrapper.addClass('complete');
					progressStatus.html('Alla sidor har behandlats! <a href="admin.php?page=hb-project-images-crop&pdf_id='+pdf_id+'">Gå vidare och beskär dina bilder</a>');
				}

			});

		}

	}

	$(function() {

		$('.pdf-images.upload').uploadPdfFile();

	});

})(jQuery);

(function($) {

	$.fn.cropPdfImages = function() {

		var container = this;

		var photos,
			settings,
			pictureType,
			submitBtn,
			startApt;

		var progressWrapper,
			progressStatus,
			progressPercent;

		var photosToProcess,
			photosProcessed,
			photosToApts;

		if (container.length)
			init();

		function init() {

			// Vars
			startApt = 0;
			photos = container.find('.photo');
			settings = container.find('.crop-setting');
			pictureType = container.find('.picture-type');
			submitBtn = container.find('input.button-primary');
			progressWrapper = $('.pdf-conversion-progress-wrapper');
			progressStatus = progressWrapper.find('.status');
			progressPercent = progressWrapper.find('.progress');

			// Events
			settings.on('change', selectSetting);
			pictureType.on('change', setPictureType);
			container.on('change', '.apt-start-page', changeStartPage);
			container.on('change', '.apt-start-apt', changeStartApt);
			container.parent().on('change', '.apt-default-image', changeDefaultImageType);
			container.on('click', '.copy-settings-to-all', copySettingsToAll);
			container.on('click', '.copy-settings-to-rest', copySettingsToRest);
			container.on('submit', 'form', startProcessing);
			window.onbeforeunload = function() { return 'Har du redigerat färdigt dina bilder?'; }

			photos.each(function(index) {

				var photo = $(this);
				var imgSrc = photo.find('img').attr('src');

				photo.html('');

				photo.CropSelectJs({
					imageSrc: imgSrc,
					selectionResize: function() {
						updateImage(index);
					},
					selectionMove: function() {
						updateImage(index);
					},
				});

			});

		}

		function changeDefaultImageType() {

			for (var i=0; i<pictureType.length; i++) {

				pictureType[i].selectedIndex = this.selectedIndex;

			}

		}

		function changeStartPage() {

			var index = $('.apt-start-page')[0].selectedIndex;
			var photoWrappers = $('.photo-wrapper').not('.disabled');
			var counter = startApt;

			if (index > 0) {

				photoWrappers.slice(0, index).each(function() {

					var connection = $(this).find('.apt-connection')[0];

					connection.selectedIndex = -1;

				});

			}

			photoWrappers.slice(index).each(function() {

				var connection = $(this).find('.apt-connection')[0];

				connection.selectedIndex = counter++;

			});

		}

		function changeStartApt() {

			startApt = this.selectedIndex;

			changeStartPage();

		}

		function startProcessing(e) {

			e.preventDefault();

			submitBtn.attr('disabled', 'disabled');

			progressWrapper.removeClass('complete');
			progressPercent.css('width', '0%');
			progressWrapper.addClass('uploading');

			photosProcessed = 0;
			photosToProcess = $('.photo-wrapper').not('.disabled');
			photosToApts = {};

			processPhotos();

		}

		function processPhotos() {

			var data = {};
			var currentPhoto = photosToProcess.eq(photosProcessed);

			progressStatus.html('Behandlar bild ' + (photosProcessed+1) + ' av ' + photosToProcess.length);

			data.action = 'crop_process_image';
			data.pdf_id = container.data('pdf-id');
			data.image = currentPhoto.data('image');
			data.settings = currentPhoto.find('.photo-settings').val();
			data.apts = currentPhoto.find('.apt-connection').val();
			data.type = currentPhoto.find('.picture-type').val();
			data.name = currentPhoto.find('.picture-name').val();

			$.post(ajaxurl, data, function(response) {

				photosProcessed++;

				for (var x in response) {
					if (typeof photosToApts[x] == 'undefined')
						photosToApts[x] = [];

					photosToApts[x].push(response[x]);
				}

				progressPercent.css('width', ( (photosProcessed / (photosToProcess.length+1) ) * 100) + '%');

				console.log((photosProcessed / (photosToProcess.length+1) ) * 100);

				if (photosProcessed < photosToProcess.length) {
					processPhotos()
				} else {
					connectPhotos()
				}

			}, 'json');

		};

		function connectPhotos() {

			progressStatus.html('Kopplar bilder till lägenhetsobjekt..');

			var data = {};

			data.action = 'connect_apt_images';
			data.connections = photosToApts;

			$.post(ajaxurl, data, function(response) {

				progressWrapper.addClass('complete');
				submitBtn.removeAttr('disabled');

				progressStatus.html('Klart! <a href="upload.php">Du hittar alla dina bilder i mediabiblioteket.</a>');

			}, 'json');

		}

		function setPictureType() {

			var option = this.options[this.selectedIndex].value;
			var pictureName = $(this).next();

			if (option == '0') {
				pictureName.removeClass('hidden');
			} else {
				pictureName.addClass('hidden');
			}

		}

		function copySettingsToAll(e) {

			e.preventDefault();

			if (!confirm('Vill du verkligen kopiera till samtliga?'))
				return false;

			var photo = $(this).closest('.photo-wrapper').find('.photo');
			var values = {};

			values.x = photo.CropSelectJs('getSelectionBoxX');
			values.y = photo.CropSelectJs('getSelectionBoxY');
			values.width = photo.CropSelectJs('getSelectionBoxWidth');
			values.height = photo.CropSelectJs('getSelectionBoxHeight');
			values.photoWidth = photo.CropSelectJs('getImageWidth');
			values.photoHeight = photo.CropSelectJs('getImageHeight');

			photos.not(photo).each(function() {

				var temp_photo = $(this);
				var input = temp_photo.parent().find('.photo-settings');

				temp_photo.CropSelectJs('setSelectionBoxWidth', values.width);
				temp_photo.CropSelectJs('setSelectionBoxHeight', values.height);
				temp_photo.CropSelectJs('setSelectionBoxX', values.x);
				temp_photo.CropSelectJs('setSelectionBoxY', values.y);

				input.val(JSON.stringify(values));

			});

		}

		function copySettingsToRest(e) {

			e.preventDefault();

			var wrapper = $(this).closest('.photo-wrapper');
			var photo = wrapper.find('.photo');
			var values = {};

			values.x = photo.CropSelectJs('getSelectionBoxX');
			values.y = photo.CropSelectJs('getSelectionBoxY');
			values.width = photo.CropSelectJs('getSelectionBoxWidth');
			values.height = photo.CropSelectJs('getSelectionBoxHeight');
			values.photoWidth = photo.CropSelectJs('getImageWidth');
			values.photoHeight = photo.CropSelectJs('getImageHeight');

			photos.slice(wrapper.index()).each(function() {

				var temp_photo = $(this);
				var input = temp_photo.parent().find('.photo-settings');

				temp_photo.CropSelectJs('setSelectionBoxWidth', values.width);
				temp_photo.CropSelectJs('setSelectionBoxHeight', values.height);
				temp_photo.CropSelectJs('setSelectionBoxX', values.x);
				temp_photo.CropSelectJs('setSelectionBoxY', values.y);

				input.val(JSON.stringify(values));

			});

		}

		function updateImage(index) {

			var photo = photos.eq(index);
			var input = photo.parent().find('.photo-settings');
			var values = {};

			values.x = photo.CropSelectJs('getSelectionBoxX');
			values.y = photo.CropSelectJs('getSelectionBoxY');
			values.width = photo.CropSelectJs('getSelectionBoxWidth');
			values.height = photo.CropSelectJs('getSelectionBoxHeight');
			values.photoWidth = photo.CropSelectJs('getImageWidth');
			values.photoHeight = photo.CropSelectJs('getImageHeight');

			input.val(JSON.stringify(values));

		}

		function selectSetting() {

			var obj = $(this);
			var setting = this.options[this.selectedIndex].value;
			var photoWrapper = obj.closest('.photo-wrapper');
			var input_fields = photoWrapper.find('.input,select').not('.crop-setting');

			obj.closest('.photo-wrapper').removeClass('disabled');
			obj.parent().next().removeAttr('disabled');

			if (setting == 'skip') {

				photoWrapper.addClass('disabled');
				input_fields.attr('disabled', 'disabled');

				changeStartPage();

				return;

			} else {

				photoWrapper.removeClass('disabled');
				input_fields.removeAttr('disabled', 'disabled');

			}

			if (setting == 'own')
				return;

			var values = {};
			var photo = photoWrapper.find('.photo');
			var copy_photo = photos.eq(parseInt(setting)-1);
			var input = photoWrapper.find('.photo-settings');

			values.x = copy_photo.CropSelectJs('getSelectionBoxX');
			values.y = copy_photo.CropSelectJs('getSelectionBoxY');
			values.width = copy_photo.CropSelectJs('getSelectionBoxWidth');
			values.height = copy_photo.CropSelectJs('getSelectionBoxHeight');
			values.photoWidth = copy_photo.CropSelectJs('getImageWidth');
			values.photoHeight = copy_photo.CropSelectJs('getImageHeight');

			photo.CropSelectJs('setSelectionBoxWidth', values.width);
			photo.CropSelectJs('setSelectionBoxHeight', values.height);
			photo.CropSelectJs('setSelectionBoxX', values.x);
			photo.CropSelectJs('setSelectionBoxY', values.y);

			input.val(JSON.stringify(values));

		}

	}

	$(function() {

		$('.photos-to-crop').cropPdfImages();

	});

})(jQuery);