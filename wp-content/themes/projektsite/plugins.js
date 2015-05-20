(function($) {

	$.fn.stageData = function() {
	
		var container = this;
		
		var stageContainers,
			form,
			list,
			listItems,
			stageCount,
			stageChanger,
			activeIndex;
		
		if (container.size() > 0)
			init();
			
		function init() {
		
			// Vars
			form = container.closest('form');
			stageContainers = container.find('.stage');
			list = container.find('ul');
			listItems = list.find('li')
			stageChanger = $('#factbox-stages');
			stageCount = stageContainers.size();
			activeIndex = 0;
		
			// Init state
			stageContainers.hide().eq(0).show();
			listItems.eq(0).addClass('active');
			
			// Events
			list.on('click', 'li', switchStage);
			stageChanger.change(switchStageCount);
		
		}
		
		function switchStageCount() {
		
			var switcher = this;
			var newStageCount = parseInt(this.options[this.selectedIndex].value);
			
			var html = '';
			
			for (var i=1; i<=newStageCount; i++) {
			
				html += '<li>Etapp '+i+'</li>';
			
			}
			
			list.html(html);
			listItems = list.find('li');
			
			if ((activeIndex+1) > newStageCount)
				activeIndex = 0;
				
			listItems.eq(activeIndex).addClass('active');
		
			if (stageCount < newStageCount) {
				var objects = [];
				var lastStage = stageContainers.last();
				
				for (var i=0; i<(newStageCount-stageCount); i++)
					objects.push(lastStage.clone().insertAfter(lastStage));
					
				for (var i=0; i<objects.length; i++) {
					objects[i].find('input, textarea, select').val('');
					
					var firstInput = objects[i].find('input').eq(0);
					firstInput.val('Etapp '+firstInput.closest('.stage').index());
				}
				
			}
			
			stageContainers = container.find('.stage');
			stageCount = stageContainers.size();
			stageContainers.hide().eq(activeIndex).show();
		
		}
		
		function switchStage() {
		
			var item = $(this);
			var index = item.index();
			
			listItems.removeClass('active').eq(index).addClass('active');
			stageContainers.hide().eq(index).show();
			
			activeIndex = index;
		
		}
	
	}
	
	$(function() {
		$('.stage-data').stageData();
	});

})(jQuery);