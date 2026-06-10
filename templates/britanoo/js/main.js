jQuery(document).ready(function ($) {
	$(window).scroll(function(){
		var elem = $('.header'),
				top = $(this).scrollTop();
		if (top >= 70) {
			elem.addClass('fixed')
		} 
		else {
			elem.removeClass('fixed');
		}
	});
	$('.navbar .btn-navbar').click(function(){
		var thisNav =  $(this).closest('.navigation')
		if(thisNav.find('.nav-collapse').hasClass('in')) {
			$('.header').removeClass('active')

		} else {
			$('.header').addClass('active')
		}
	});
	var $grid = $('.grid').masonry({
		itemSelector: '.grid-item',
		columnWidth: '.grid-sizer'
	});
	// layout Masonry after each image loads
	$grid.imagesLoaded().progress( function() {
		$grid.masonry();
	});  

	// $('.grid').magnificPopup({
	// 	delegate: 'a',
	// 	type: 'image',
	// 	tLoading: 'Loading image #%curr%...',
	// 	mainClass: 'mfp-img-mobile',
	// 	fixedContentPos: true,
	// 	fixedBgPos: true,
	// 	gallery: {
	// 		enabled: true,
	// 		navigateByImgClick: true,
	// 		preload: [0,1], // Will preload 0 - before current, and 1 after the current image
	// 		arrowMarkup: '<button title="%title%" type="button" class="mfp-arrow mfp-arrow-%dir%"><i class="icon icon-%dir%"></i></button>',
	// 	},
		
	// 	image: {
	// 		tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
	// 		titleSrc: function(item) {
	// 			// return item.el.attr('title') + '<small>by Britano</small>';
	// 			return '<small>by Britano</small>';
	// 		}
	// 	},
	// 	closeMarkup: '<button title="%title%" type="button" class="mfp-close"><i class="icon icon-close"></i></button>',
	// 	callbacks: {
	// 		beforeOpen: function() {
	// 			$('body').addClass('mfp-active');
	// 		},
	// 		beforeClose: function() {
	// 			$('body').removeClass('mfp-active');
	// 		}
	// 	}
	// });
	$('.grid .grid-item a').fancybox({
		selector: '.grid-item a'
	});
	$(window).scroll(function() {
		if($(this).scrollTop() != 0) {
			$('.top-btn').fadeIn();
		} else {
			$('.top-btn').fadeOut();
		}
	});
	jQuery( document ).ready(function() {
		jQuery('.top-btn').click( function(){
			//window.scroll(0 ,0);  - резкая прокрутка
	      jQuery('body,html').animate({scrollTop:0},800);
			return false;
		});
	});
});
jQuery(document).ready(function ($) {
	$('.popup-modal').magnificPopup({
		type: 'inline',
		preloader: false,
		// focus: '#username',
		fixedContentPos: true,
		modal: true,
		callbacks: {
			beforeOpen: function() {
				$('body').addClass('mfp-active');
			},
			beforeClose: function() {
				$('body').removeClass('mfp-active');
			}
		}
	});
	$(document).on('click', '.mfp-close', function (e) {
		e.preventDefault();
		$.magnificPopup.close();
	});
});

jQuery(document).ready(function($){
	$('.callback').exform({theme:'callback'});
});