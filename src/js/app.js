import 'owl.carousel';
import './function.js';
$( document ).ready(function(){
	const quiet = matchMedia('(prefers-reduced-motion: reduce)').matches;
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
		// Nút Quay lại của Android đóng menu thay vì rời trang
		if (window.CloseWatcher) {
			window.menuWatcher = new CloseWatcher();
			menuWatcher.onclose = () => { window.menuWatcher = null; closeMenu(); }
		}
	})
	// Trình duyệt giữ nguyên trang khi bấm Quay lại: đóng những gì đang mở dở
	window.addEventListener('pageshow', (e) => {
		if (!e.persisted) return;
		if (!$('.menu-mobile').hasClass('hidden')) closeMenu();
		closePreview();
		$('.sort-close').trigger('click');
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
	      autoplay:!quiet,
	      smartSpeed:600,
	      animateOut:quiet ? false : 'fadeOut', // banner mờ dần sang ảnh kế; vuốt tay vẫn trượt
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
	$('.owl-prev').attr('aria-label', 'Trước').removeAttr('role')
	$('.owl-next').attr('aria-label', 'Sau').removeAttr('role')
	$('.content-body').filter((_, el) => el.scrollWidth > el.clientWidth).attr('tabindex', 0)

	// Sắp xếp sản phẩm trong danh mục
	const toggleSort = (box, open) => box.find('.sort-box').toggleClass('hidden', !open).end().children('button').attr('aria-expanded', open)
	$('.SortSearch > button').on('click', function(){
		const box = $(this).parent();
		toggleSort(box, box.find('.sort-box').hasClass('hidden'))
	})
	$('.sort-close').on('click', function(){ toggleSort($(this).closest('.SortSearch'), false) })
	$('[data-sort]').on('click', function(){
		window.location.href = removeUrlParam('page', replaceUrlParam('sorted', this.dataset.sort))
	})

	// Bản đồ ở chân trang chỉ tải khi khách cuộn gần tới
	const maps = new IntersectionObserver((entries) => entries.forEach(({ isIntersecting, target }) => {
		if (!isIntersecting) return;
		target.src = target.dataset.src;
		maps.unobserve(target);
	}), { rootMargin: '300px' })
	$('iframe[data-src]').each((_, el) => maps.observe(el))

	// Ảnh trong bài bấm vào xem lớn (bỏ qua ảnh nhỏ và ảnh đã là liên kết); dùng bản WebP lớn nhất
	const articleImages = $('.content-body img').not('a img').filter((_, el) => el.getAttribute('width') >= 300)
	articleImages.addClass('xem-lon').each((i, el) => {
		const big = el.srcset ? el.srcset.split(', ').pop().split(' ')[0] : el.src;
		$(el).attr({ 'data-id': `anh-bai-${i}`, 'data-href': big }).lightbox({ target: `anh-bai-${i}` })
	})

	// Ảnh xem lớn mở được bằng bàn phím
	$('.xem-lon, img.lightbox').attr({ tabindex: 0, role: 'button' }).each((_, el) => {
		el.setAttribute('aria-label', `Xem ảnh lớn ${el.alt}`.trim());
	}).on('keydown', (e) => {
		if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(e.currentTarget).trigger('click'); }
	})

	// Cuộn tới đâu hiện tới đó: chỉ ẩn tạm phần nằm dưới màn hình lúc mở trang, nên không chậm nội dung đầu trang
	if (!quiet) {
		const reveal = new IntersectionObserver((entries) => entries.filter((e) => e.isIntersecting).forEach(({ target }, i) => {
			$(target).css('--tre', `${Math.min(i, 5) * 0.07}s`).removeClass('cho-hien').addClass('da-hien');
			reveal.unobserve(target);
		}))
		$('.category-collection-slider, .home-support > a, .content-body .itemProduct, [data-hien]').add(articleImages)
			.filter((_, el) => el.getBoundingClientRect().top > innerHeight)
			.addClass('cho-hien').each((_, el) => reveal.observe(el))
	}
})
