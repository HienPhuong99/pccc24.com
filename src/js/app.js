window.axios = require('axios');
import 'owl.carousel';
import './function.js';
import './custom-alert.js';
import './custom-confirm.js';
//import './reactjs/components/footer/FooterApp.jsx'
//import './reactjs/components/carts/CartIndexApp.jsx'
//import './reactjs/components/checkout/CheckoutIndexApp.jsx'
import './reactjs/components/search/SortSearch.jsx'
//import './reactjs/components/auth/Auth.jsx'
//import './reactjs/components/ads/AdApp.jsx'
import './reactjs/components/support/SupportApp.jsx'
$( document ).ready(function(){
	$(window).on('scroll', function () {
		var scroll = $(window).scrollTop();
		if (scroll < 245) {
			$('.scroll-to-target').removeClass('open');

		} else {
			$('.scroll-to-target').addClass('open');
		}
	});

	if ($('.scroll-to-target').length) {
	  $(".scroll-to-target").on('click', function () {
	    var target = $(this).attr('data-target');
	    // animate
	    $('html, body').animate({
	      scrollTop: $(target).offset().top
	    }, 1000);

	  });
	}
	const toggleSupport = () => {
		const open = $(".def-content").toggleClass('unsee').hasClass('unsee') === false;
		$(".out-circle .close-icon").toggleClass('unsee', !open).attr('aria-expanded', open);
	}
	$(".out-circle .close-icon, .def-header .close-icon").on('click', toggleSupport)
	$('.show-menu').on('click', function(){
		$('.menu-mobile').removeClass('hidden').find('a, button').first().trigger('focus');
		$('body').addClass('overflow-hidden');
		$(this).attr('aria-expanded', true);
	})
	$(document).on('keydown', (e) => {
		if (e.key !== 'Escape') return;
		if ($('.menu-mobile').is(':visible')) closeMenu();
		if ($('#preview-box').is(':visible')) closePreview();
		if ($.lightbox && $.lightbox.close) $.lightbox.close();
	})

	// Bấm chuột để lại tiêu điểm trong menu: rời chuột thì bỏ, nếu không menu mở mãi (:focus-within)
	$('.has-dropdown, .itemProduct').on('mouseleave', function(){
		const el = document.activeElement;
		if (this.contains(el) && !el.matches(':focus-visible')) el.blur();
	})

	$("#toggle-menu-ct-mobile").click(function(){
		$(this).attr('aria-expanded', !$(".menu-ct-mobile").toggleClass('hidden').hasClass('hidden'))
	})

	$(".show-ct-child-mobile").click(function(){
		var $parent = $(this).parents('.li-parent');
		var $ul = $parent.find('ul');
		$(this).attr('aria-expanded', !$ul.toggleClass('hidden').hasClass('hidden'))
	})
	$('.btn-style').on('mouseenter', function (e) {
		var parentOffset = $(this).offset(),
			relX = e.pageX - parentOffset.left,
			relY = e.pageY - parentOffset.top;
		$(this).find('span').css({ top: relY, left: relX })
	}).on('mouseout', function (e) {
		var parentOffset = $(this).offset(),
			relX = e.pageX - parentOffset.left,
			relY = e.pageY - parentOffset.top;
		$(this).find('span').css({ top: relY, left: relX })
	});

	$("#showFilter").click(function(){
		$("#filterCategory").removeClass('hidden');
		$(".popup-fixed-content-bars").addClass('show')
	})

	if($("#sliders").length > 0){
		var owl = $('#sliders');
		owl.owlCarousel({
	      items: 1,
	      loop:false,	      
	      responsiveClass:true,     
	      dots:true,
	      nav:true, 
	      autoplay:true,
	      autoplayTimeout:5000,
	      autoplayHoverPause:true,	      
	    });	
	}

	if($("#second-sliders").length > 0){
		var owl = $('#second-sliders');
		owl.owlCarousel({
	      items: 2,
	      loop:false,	      
	      responsiveClass:true,      
	      autoplay:false,
	      dots:false,
	      nav:false,
	      margin:30,
	      autoplayTimeout:5000,
	      autoplayHoverPause:true,	 
	      responsive: {
	      	  0:{
              	items:1,
	          },
	          200:{
	            items:1,
	          },
	          
	          540:{
	          	
	            items:2,
	          },	
	         
	      	}        
	    });	
	}

	if($('.sliders-category').length > 0){
		var owl = $('.sliders-category');
		owl.owlCarousel({
	      items: 6,
	      loop:false,	      
	      responsiveClass:true,   
	      dots:false,
	      nav:false,   
	      autoplay:false,
	      margin:0,
	      autoplayTimeout:5000,
	      autoplayHoverPause:true,	
	      responsive: {
	      	  0:{
              	items:1,
	          },
	          200:{
	            items:1,
	          },
	          300:{
	            items:2,
	          },         
	          400:{
	          	
	            items:2,
	          },
	          540:{
	          	
	            items:2,
	          },	
	          680:{
	            items:3,
	          },	
	          890:{
	            items:4,
	          },
	          1000:{
	            items:6,
	          }
	      	}      
	    });	
	}

	if($("#service-sliders").length > 0){
		var owl = $('#service-sliders');
		owl.owlCarousel({
	      items: 4,
	      loop:false,	      
	      responsiveClass:true,  
	      margin: 15,   
	      dots:false,
	      nav:false,   
	      autoplay:true,
	      autoplayTimeout:5000,
	      autoplayHoverPause:true,	
	      responsive: {
	      	  0:{
              	items:1,
	          },
	          200:{
	            items:1,
	          },
	          300:{
	            items:1,
	          },         
	          400:{
	          	
	            items:1,
	          },
	          540:{
	          	
	            items:2,
	          },	
	          680:{
	            items:3,
	          },	
	          890:{
	            items:4,
	          },
	          1000:{
	            items:4,
	          }
	      	}      
	    });
	}

	if($(".SLIDER-PRODUCT-CT").length > 0){
		var owl = $('.SLIDER-PRODUCT-CT');
		owl.owlCarousel({
	      items: 5,
	      loop:false,	      
	      responsiveClass:true,  
	      margin: 15,   
	      dots:false,
	      nav:true,   
	      autoplay:false,
	      autoplayTimeout:5000,
	      autoplayHoverPause:true,	
	      responsive: {
	      	  0:{
              	items:1,
	          },
	          200:{
	            items:1,
	          },
	          300:{
	            items:2,
	          },         
	          400:{
	          	
	            items:2,
	          },
	          540:{
	          	
	            items:2,
	          },	
	          680:{
	            items:3,
	          },	
	          890:{
	            items:4,
	          },
	          1000:{
	            items:5,
	          }
	      	}      
	    });
	}

	if ($(".slider-product-show").length > 0){
	    $('.slider-product-show').owlCarousel({
	      items:1,
	      loop:true,
	      nav:true,
	      margin:0,  
	      dots:true,
	      responsiveClass:true,      
	      autoplay:true,
	      autoplayTimeout:5000,
	      autoplayHoverPause:true,
	    });
	}

	// Tên cho nút băng chuyền; bảng cuộn ngang dùng được bằng bàn phím
	$('.owl-dots').each((_, box) => $(box).children().each((i, el) => $(el).attr('aria-label', `Ảnh ${i + 1}`)))
	$('.owl-prev').attr('aria-label', 'Trước')
	$('.owl-next').attr('aria-label', 'Sau')
	$('.content-body').filter((_, el) => el.scrollWidth > el.clientWidth).attr('tabindex', 0)

	$(".formAjax").on('submit', function(event) {
	  event.preventDefault();
	  var action = $(this).attr('action');
	  var formData = new FormData(event.target);
	  axios.post(action,
			formData
		)
		.then((response)=>{
				if(response.data.redirect){
					let ms = "Thành công"
					if(response.data.message){
						ms = response.data.message;
					}
						let conf = {
                title: false,
                body: ms,
                btn_yes: false,
                classname: 'popup-alert',
                has_overlay: false
            }
            CustomAlert(conf, (confirm, element) => {
                window.location.href = response.data.redirect;
            })
		    } 
		    else if(response.data.reload){
		    	window.location.reload();
		    }

		    else{
		      	remove_errors();
		      	let message = 'Thành công';
		      	if (response.data.message){
		        	message = response.data.message;	        
		      	}
		      	
		      	let conf = {            
			        title: "Thông báo",
			        body: message,
			      };

			      CustomAlert(conf);	
		    }
		})
		.catch((error) => {				
			parse_errors(error.response.data, event.target);	      	   
		});	
	    
	}); 

	$('.qty-down').click(function(e) {
		e.preventDefault();
		var $quantity = $(this).parents(".quantity-box").find(".quantity")
	    var q = $quantity.val();
	    q = parseInt(q) - 1;
	    q = q < 1 ? 1 : q;
	    $quantity.val(q);
	    $quantity.trigger('change');
	});

	$('.qty-up').click(function(e) {
		e.preventDefault();
		var $quantity = $(this).parents(".quantity-box").find(".quantity")
	    var q = $quantity.val();
	    q = parseInt(q) + 1;
	    $quantity.val(q);
	    $quantity.trigger('change');
	});
})