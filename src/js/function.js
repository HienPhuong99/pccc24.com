// Hàm lấy số hình của slider
window.getInfo = function(event){
  var element = event.target;         
  var items = event.item.count;     
  var item = event.item.index + 1;  
  if (item > items) {
    item = item - items
  }
  var $div = $(`<label>${item}/${items}</label>
                <i class='fa fa-picture-o ml-1'></i>
              `);

  $(`#${element.id}`).parent('.counterOwlContainer').find('.counterOwl').html($div)
}
// Chức năng báo lỗi form sau khi submit lên server.
window.parse_errors = function(errorText, form){
  let error;
  if (!errorText) return;
  if(typeof(errorText) == "string"){
    try {
      error = JSON.parse(errorText);
    } catch (e) {
      return;
    }
  }
  else{
    error = errorText;
  }
  if (!error || !error.errors) return;
  var fields = $(form).find('.required');
  remove_errors();
  $(fields).each(function(index, el) {
    let atribute = $(el).attr('id');
    if( atribute in error.errors){
      var er = error.errors[atribute];
        $(el).after(`<label class='label-error text-danger mt-1'>${er}</label>`);  
    }
  });
}

window.remove_errors = function(){
  $(".label-error").remove();
  $('.input-with-errors').removeClass('input-with-errors');
}
// Thông báo thành công
window.showSuccess = function(){
  let $div = $("<div class='message-popup message-success'><span>Thành công</span><span><i class='fa fa-check-circle-o'></i></span></div>");
  $div.fadeOut(3000).remove();
  $('body').append($div);
}

// Thông báo thất bại
window.showError = function() {
  let $div = $("<div class='message-popup message-danger'><span>Đã xảy ra lỗi</span><span><i class='fa fa-exclamation-triangle'></i></span></div>");
  $div.fadeOut(3000).remove();
  $('body').append($div);
}

// Áp dụng bộ lọc
window.applyFilter = function(ids){
  var paramValue = ids.toString();
  var _href = replaceUrlParam('propertyId', paramValue );
  _href = removeUrlParam("page", _href);
  window.location.href = _href; 
}

// Xóa bộ lọc
window.removeFilter = function(ids){ 
  var property_ids = getUrlVars()['propertyId'];
  if (property_ids){
    property_ids = property_ids.includes('%2C') ? property_ids.split('%2C') : property_ids.split(',');
    function isin(value) {
      return !ids.includes(value);
    }
    var paramValue = property_ids.filter(isin).toString();
    var _href = replaceUrlParam('propertyId', paramValue );
    _href = removeUrlParam("page", _href);
    window.location.href = _href;   
  }
}

// Lấy danh sách params url
window.getUrlVars = function() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi, function(m,key,value) {
        vars[key] = value;
    });
    return vars;
}

// Xóa param url
window.removeUrlParam = function(key, sourceURL) {
    var rtn = sourceURL.split("?")[0],
        param,
        params_arr = [],
        queryString = (sourceURL.indexOf("?") !== -1) ? sourceURL.split("?")[1] : "";
    if (queryString !== "") {
        params_arr = queryString.split("&");
        for (var i = params_arr.length - 1; i >= 0; i -= 1) {
            param = params_arr[i].split("=")[0];
            if (param === key) {
                params_arr.splice(i, 1);
            }
        }
        rtn = rtn + "?" + params_arr.join("&");
    }
    return rtn;
}

// Thay đổi param url
window.replaceUrlParam = function(paramName, paramValue){
  var url = window.location.href;
    if (paramValue == null) {
        paramValue = '';
    }
    var pattern = new RegExp('\\b('+paramName+'=).*?(&|#|$)');
    if (url.search(pattern)>=0) {
        return url.replace(pattern,'$1' + paramValue + '$2');
    }
    url = url.replace(/[?#]$/,'');
    return url + (url.indexOf('?')>0 ? '&' : '?') + paramName + '=' + paramValue;
}

window.onlyUnique = function(value, index, self) {
  return self.indexOf(value) === index;
}

// Chức năng xem hình lớn
;(function(window, undefined) {
  "use strict";

  var $ = window.jQuery;

    $.lightbox = {version: '1.0'};
    $.fn.lightbox = function(params) {
        var defaultParams = {
          hook: 'rel',
          target: 'lightbox',
          classname: '.lightbox-box',
          markup: `<div class="lightbox-box"> 
                <span class="lightbox-close"><span class="x-lightbox"></span></span>
                <div id="lightbox-container"> 
                </div> 
                <div class="lightbox-gallery-container">{gallery_markup}</div>
                <a class="lightbox-next no-close" href="javascript:"><i class="arrow right"></i></a> 
            <a class="lightbox-prev no-close" href="javascript:"><i class="arrow left"></i></a> 
              </div>`,   
          gallery_markup: `<div class="lightbox-gallery"> 
                <span id="currentGalleryPage"></span>/<span id="totalGalleryPage"></span>
                <div id="list-gallery-container">
                  <div id="list-gallery">{gallery}</div> 
                </div>
              </div>`,
          image_markup: `<img id="lightboxImage" src="{path}" />`,     
        };

        params = $.extend({}, defaultParams, params); 

        var settings = params;
        /**
    * Initialize lightbox.
    */
    $.lightbox.initialize = function(){
      var lightbox_images = [];  
          var set_position = 0;
      var target = settings.target;
      var images = []
      $('img').each(function(){
        if($(this).data('id') == target){
          images.push(this)
        }
      })  

      
      images.forEach((n, i) =>{   
        lightbox_images.push($(n).data('href')); 
      }); 
      
      lightbox_images = lightbox_images.filter(onlyUnique);

      set_position = lightbox_images.indexOf($(this).data('href'))
      $.lightbox._build_overlay(lightbox_images, set_position);
      $.lightbox.open(lightbox_images, set_position);
    };

    $.lightbox.open = function(lightbox_images, set_position){  
      
      var img = settings.image_markup.replace(/{path}/g, lightbox_images[set_position]);
    
      $(settings.classname).find("#lightbox-container").html(img);
      $.lightbox._showLightbox(lightbox_images, set_position);
    };

    $.lightbox.close = function(event){
      $(settings.classname).remove();
    };

    $.lightbox._showLightbox = function (lightbox_images, set_position){
      var count = lightbox_images.length;   
      
      //var set_position = 0;
      $.lightbox._showCurrentPage(set_position + 1, count)
      let currentImage;

      $(settings.classname).find('.lightbox-click').each(function(idx, el){
        if($(el).data('index') == set_position + 1){
          currentImage = el;
        }
      })
      
      $(settings.classname).find('.lightbox-click').click(function(){
        let src = $(this).attr('src');
        set_position = $(this).data('index');
        $.lightbox._showCurrentPage(set_position, count);
        $('.lightbox-click').removeClass('current')
        $(this).addClass('current');
        var img = settings.image_markup.replace(/{path}/g, src);
        set_position = lightbox_images.indexOf(src);
        $(settings.classname).find("#lightbox-container").html(img);

        // Trượt hình lên xuống
        if ($('#list-gallery').children().length > 6) {
          
            if ($(this).index() >= 5 && $(this).index() < count){
              $('#list-gallery').css('top', - ($(this).index() - 2) * 53 + 'px')
            } else if ($(this).index() == count) {
              $('#list-gallery').css('top', -(count - 5) * 53 + 'px')
            } else {
              $('#list-gallery').css('top', '0')
            }
          }
      })    
      
      $(settings.classname).find(".lightbox-close").click(function(){
        $.lightbox.close();
      })

      $(currentImage).trigger('click');

      $(settings.classname).click(function(e){
        var targets = ["A", "I", "IMG"];
        if(!targets.includes(e.target.tagName)){          
          $.lightbox.close();
        }
      })

      $(settings.classname).find(".lightbox-next").click(function(){        
        set_position = set_position + 1;        
        if(set_position > count - 1)
          set_position = 0;
        var img = settings.image_markup.replace(/{path}/g,lightbox_images[set_position]);
        
        $(settings.classname).find("#lightbox-container").html(img);

        $.lightbox._showCurrentPage(set_position + 1, count);
        $('.lightbox-click').removeClass('current')
        $('.lightbox-click').each(function(inx, el){
          if($(el).data('index') == set_position + 1){
            $(el).addClass('current')
          }
        })
        if (count > 7) {
            if (set_position >= 3 && set_position  < count - 1){
              $('#list-gallery').css('top', -(set_position - 2) * 53 + 'px')
            } else if (set_position == count - 1) {
              $('#list-gallery').css('top', -(count - 4) * 53 + 'px')
            } else {
              $('#list-gallery').css('top', '0')
            }
        }
      })

      $(settings.classname).find(".lightbox-prev").click(function(){        
        set_position = set_position - 1;
        if(set_position < 0)
          set_position = count - 1;
        var img = settings.image_markup.replace(/{path}/g,lightbox_images[set_position]);
        
        $(settings.classname).find("#lightbox-container").html(img);
        $.lightbox._showCurrentPage(set_position + 1, count);

        $('.lightbox-click').removeClass('current')
        $('.lightbox-click').each(function(inx, el){
          if($(el).data('index') == set_position + 1){
            $(el).addClass('current')
          }
        })

        if (count > 7) {
            if (set_position >= 3 && set_position < count - 1){
              $('#list-gallery').css('top', -(set_position - 2) * 53 + 'px')
            } else if (set_position == count - 1) {
              $('#list-gallery').css('top', -(count - 4) * 53 + 'px')
            } else {
              $('#list-gallery').css('top', '0')
            }
          }
      })

      if(count < 2){
        $(settings.classname).find(".lightbox-prev").hide();
        $(settings.classname).find(".lightbox-next").hide();
      }
      
      
      $(settings.classname).show();
    };

    $.lightbox._showCurrentPage = function(current, total){
      $(settings.classname).find("#currentGalleryPage").html(current)
      $(settings.classname).find('#totalGalleryPage').html(total)
    }

    $.lightbox._build_overlay = function(lightbox_images, position){
            
      var galleryInner = "";
      var classname = '';
      var img_src = '';
      
      for (var i = 0; i < lightbox_images.length; i++) {
        if(lightbox_images[i].match(/\b(jpg|jpeg|png|gif|webp)\b/gi)){
          img_src = lightbox_images[i];
          
        }
        if(i == position){
          classname = 'current';
        }
        else{
          classname = '';
        }
        galleryInner += "<img id='"+ (i+1).toString() +"' data-index='"+ (i+1).toString() +"' src='" + img_src + "' alt='' class='lightbox-click " + classname + "'/>";
      };    

      var gallery = settings.gallery_markup.replace(/{gallery}/g, galleryInner);            
      
      settings.markup = settings.markup.replace(/{gallery_markup}/g, gallery)

      if($('body').find(settings.classname).length == 0)
      {
        $('body').append(settings.markup);
      }

      $('#list-gallery').html(galleryInner)
      $(".lightbox-gallery-container").html(gallery)
          
    };

    return $(this).unbind('click').bind('click', $.lightbox.initialize);
    };
})(window);

/**
 * Format tiền tệ
 *
 */
window.formatMoney = function(
  amount,
  decimalCount = 0,
  decimal = '.',
  thousands = ',',
) {
  try {
    decimalCount = Math.abs(decimalCount);
    decimalCount = isNaN(decimalCount) ? 2 : decimalCount;

    const negativeSign = amount < 0 ? '-' : '';

    let i = parseInt(
      (amount = Math.abs(Number(amount) || 0).toFixed(decimalCount)),
    ).toString();
    let j = i.length > 3 ? i.length % 3 : 0;

    return (
      negativeSign +
      (j ? i.substr(0, j) + thousands : '') +
      i.substr(j).replace(/(\d{3})(?=\d)/g, '$1' + thousands) +
      (decimalCount
        ? decimal +
          Math.abs(amount - i)
            .toFixed(decimalCount)
            .slice(2)
        : '')
    );
  } catch (e) {
    console.log(e);
  }
};

// Image Path
window.imagePath = (photoPath) => {
  if(!photoPath) return `${baseUrl}images/no-image.png`;
  if(/^https?:\/\//.test(photoPath)) return photoPath;
  return `${baseUrl}uploads/${photoPath}`;
}
// Kiểm tra current route
window.route = function(link){
  var currentLink = window.location.pathname;
  return currentLink === link;
}
/// Route path
/// arguments: name, object paramater
window.routePath = function() {
  // arguments = 'name', object{'name': "name 1", 'value': 'value 1'}
  let params = arguments;

  if(params.length == 0){
    console.error('Invalid route name')
    return;
  }

  let object = null;
  let name = params[0];

  if(params[1] != undefined){
    object = params[1];
  }

  if(name === 'root'){
    return '/';
  }

  if(name === 'login') {
    return '/login';
  }

  if( name === 'register') {
    return '/register';
  }

  if( name === 'users.show' ){
    return `/users/${object.id}`;
  }

  if( name === 'products.show' ){
    return `/san-pham/${object.slug}/${object.id}`;
  }

  if( name === 'categories.show' ){
    return `/san-pham/${object.slug}`;
  }

  if(name==='articles.show'){
    return `/tin-tuc/${object.slug}/${object.id}`
  }
  
  if( name === 'pages.show') {
    return `/pages/${object.slug}`
  }

  if( name === 'checkout') {
    return `/checkout`
  }

  if( name === 'carts.index') {
    return `/carts`
  }

  if(name === 'account') {
    return '/users/info'
  }

  if(name === 'orders.index') {
    return '/orders'
  }

  if(name === 'change-password') {
    return '/passwords/edit'
  }
}

window.priceProduct = (price) => {
  if(price > 0){
    return formatMoney(price) + "đ";
  }
  else{
    return "Liên hệ";
  }
}
// Split array
window.makeArraySlider = (lists, perChunk) => {  

  const inputArray = lists ?? []

  const result = inputArray.reduce((resultArray, item, index) => { 
    const chunkIndex = Math.floor(index/perChunk)

    if(!resultArray[chunkIndex]) {
      resultArray[chunkIndex] = [] // start a new chunk
    }

    resultArray[chunkIndex].push(item)

    return resultArray
  }, [])

  return result;
}

// Xem nhanh sản phẩm
window.previewProduct = (id) => {
  const $button = $(window.event?.currentTarget).addClass('dang-tai')
  $.getJSON(`/v1/products/${id}`).always(() => $button.removeClass('dang-tai')).done((product) => {
    if(window.innerWidth <= 768){
      window.location.href = routePath('products.show', product);
      return;
    }
    const text = (value) => $('<i>').text(value).html().replaceAll('"', '&quot;');
    const field = (label, value) => value ? `<div><span class="mr-1">${label}:</span><span class="text-base text-slate-900">${text(value)}</span></div>` : '';
    $('#ProductPreviewApp').html(`
      <button type="button" aria-label="Đóng" onclick="closePreview()" class="rounded-full border bg-slate-100 cursor-pointer hover:text-white hover:bg-amber-200 flex items-center justify-center p-2 absolute -top-5 -right-5 z-20">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
      <div class="p-5 max-h-full">
        <div class="grid grid-cols-4 max-h-full">
          <div class="col-span-2 max-h-full">
            <div class="w-full flex items-center justify-center h-full pr-4">
              <img class="preview-image" src="${text(imagePath(product.image_url))}" alt="${text(product.name)}">
            </div>
          </div>
          <div class="col-span-2">
            <h2 class="text-xl"><a href="${routePath('products.show', product)}">${text(product.name)}</a></h2>
            <div class="text-slate-400 mt-2 flex gap-4">${field('Mã sản phẩm', product.product_code)}${field('Xuất xứ', product.origin)}</div>
            <div class="flex mt-3"><span class="text-amber-600 text-lg py-2">${priceProduct(product.price)}</span></div>
            <div class="custom-scroll-bar overflow-auto content-preview mt-4"><div>${product.content ?? ''}</div></div>
          </div>
        </div>
      </div>`);
    $("#preview-box").removeClass('hidden')
  })
}

window.closePreview = () => {
  $("#preview-box").addClass('hidden')
}

window.hideFilter = () => {
  $("#filterCategory").addClass('hidden');
    $(".popup-fixed-content-bars").removeClass('show')
}

window.closeMenu = () => {
  if (window.menuWatcher) { menuWatcher.destroy(); menuWatcher = null; }
  $('.menu-mobile').addClass('hidden')
  $('body').removeClass('overflow-hidden')
  $('.show-menu').attr('aria-expanded', false).trigger('focus')
}

/* Show copied text */
window.copyClipboard = function(control){
	let span = document.createElement('span')
	span.className = "tooltiptext show";
	span.innerHTML = "Copied";
	if(control.dataset.value){
		navigator.clipboard.writeText(control.dataset.value);
		control.appendChild(span)
		setTimeout(() => {
			span.remove();
		}, 1000)
	}
}