

require('./bootstrap');
import './function.js';
import "./formatMoney.js";
import "./custom-confirm.js";
import "./custom-alert.js";
import "./money.js";
import "./reactjs/components/admin/category/CategorySelect.js";
import "./reactjs/components/admin/product/ProductPolicy.js";
//import "./reactjs/components/admin/category/CategoryPropertyApp.js";
import "./reactjs/components/admin/product/ProductPropertyApp.js";
$( document ).ready(function(){	
	$(".go-top").click(function(){
    	$(window).scrollTop(1);
  });

  $(".menu-list").click(function(event){
    $("#accordionSidebar").show();
    $(".overlay-main").show();
  });

  $(".overlay-main").click(function(){
    $("#accordionSidebar").removeAttr('style');
    $(".overlay-main").hide();
  });

  $(".overlay-main .close").click(function(){
    $("#accordionSidebar").hide();
    $(".overlay-main").hide();
  });

  if($("#category_parent_id").length > 0){
    $('#category_parent_id').change(function (e) {
      var id = $(this).val();
          $.ajax({
            type: 'GET',
            url: '/admin/category-by-parent?parent_id='+id,
            success: function (data) {
              $("#category_id").html("<option value=''>Chọn danh mục</option>")
                $(data).each(function(index, el) {
                  let $option = $(`<option value=${el.id}>${el.name}</option>`);
                  $("#category_id").append($option);          
                });  
            }
        });
      });
  } 

  	$(".formAjax").on('submit', function(event) {
	    event.preventDefault();
	    var action = $(this).attr('action');
      var method = $(this).attr('method');
	    var formData = new FormData(event.target);
      axios({
        method: method,
        url: action,
        data: formData,
      })
		  .then((response)=>{
        if(response.data.message){
          CustomAlert({body: response.data.message})
        }
				else if(response.data.redirect){
		        window.location.href = response.data.redirect;
		    } 
		    else if(response.data.reload){
		    	window.location.reload();
		    }

		    else{
		      	remove_errors();
		      	showSuccess();	 
		    }
		})
		.catch((error) => {			
			showError();
			parse_errors(error.response.data, event.target);	      	   
		});	
	    
	}); 

  if($("#fileupload").length > 0 && typeof(fileupload) != 'undefined'){
    var _URL = window.URL || window.webkitURL;
    $('#fileupload').fileupload({
      done: (e, data) => {
        let photo = data.result;
        let photo_path = "/uploads/photos/thumbs/";
        photo_path = photo_path + photo.photoFile;
        let $div = $(`<div class="photoItem" id="item-${photo.id}"></div>`);
        let $image = $(`<img src="${photo_path}"/>`);
        let $remove = $(`<a href="/admin/photos/${photo.id}" class="destroy-item-resource" onclick="destroyItem(event, this)"><i class="fa fa-times destroy-image"></i></a>`)
        $div.append($image).append($remove);
        $("#photosList").prepend($div);

        showSuccess()
      }
    });
  }

  if($(".fileupload-edit-more").length > 0){
    $('.fileupload-edit-more').fileupload({
      done: (e, data) => {
        let photoPath = data.result;
        let photo_path = `/uploads/products/thumbs/${photoPath}`;
        let $img = $(`<div><img src="${photo_path}" /></div>`);
        $("#list-images").prepend($img);

        showSuccess();
      }
    });
  }

  if($(".fileupload-edit").length > 0){
    $('.fileupload-edit').fileupload({
      done: (e, data) => {
        let photoPath = data.result;
        let photo_path = `/uploads/products/thumbs/${photoPath}`;
        
        $(".preview").attr('src', photo_path);

        showSuccess();
      }
    });
  }

  if($("#fileupload-library").length > 0){
    
    $('#fileupload-library').fileupload({
      done: (e, data) => {
        let photo = data.result;
        let photo_path = "/uploads/posts/";
        photo_path = photo_path + photo.imageFile;
        let $div = $(`<div class="photoItem" id="item-${photo.id}"></div>`);
        let $image = $(`<img src="${photo_path}"/>`);
        let $remove = $(`<a href="/admin/libraries/${photo.id}" class="destroy-item-resource" onclick="destroyItem(event, this)"><i class="fa fa-times destroy-image"></i></a>`)
        $div.append($image).append($remove);
        $("#photosList").prepend($div);

        showSuccess()
      }
    });
  }

	// TINY MCE
	tinymce.remove();
	//Chiều cao 400
	tinymce.init({
      selector: ".editor",
      entity_encoding : "raw", 	      
      mode : 'textarea',
      element_format : 'text',
      menubar: false,
      paste_webkit_styles: 'none',
	    image_caption: true,
      plugins: [
              "link image lists hr",
              "wordcount code media ",
              "emoticons table paste"
      ],
      toolbar1: "bold italic underline | alignleft aligncenter alignright alignjustify | formatselect fontselect fontsizeselect",
      toolbar2: "bullist numlist | outdent indent | undo redo | link unlink image media code | forecolor backcolor",
      toolbar3: "table hr removeformat | subscript superscript | emoticons",
      toolbar_items_size: 'small',
      image_dimensions: false,      
      relative_urls : false,
			remove_script_host : false,
			convert_urls : true, 
      height: 400,
      formats: {
		    removeformat: [
		      // Configures `clear formatting` to remove specified elements regardless of its attributes
		      { selector: 'p,ul,li,span,b,strong,em,i,font,u,strike,s,table,tr,td,th', remove: 'all' },
		    ]
		  },
      setup: function (editor) {
        editor.on('change', function () {
            tinymce.triggerSave();
        });	        
      }
  	});

  tinymce.init({
      selector: ".editor-mini",
      entity_encoding : "raw",        
      mode : 'textarea',
      element_format : 'text',
      menubar: false,
      paste_webkit_styles: 'none',
      image_caption: true,
      plugins: [
              "link image lists hr",
              "wordcount code media ",
              "emoticons paste"
      ],
      toolbar1: "bold italic underline | alignleft aligncenter alignright alignjustify | formatselect fontselect fontsizeselect",
      toolbar2: "bullist numlist | outdent indent | undo redo | link unlink image media code | forecolor backcolor",
      toolbar_items_size: 'small',
      image_dimensions: false,      
      relative_urls : false,
      remove_script_host : false,
      convert_urls : true, 
      height: 300,
      formats: {
        removeformat: [
          // Configures `clear formatting` to remove specified elements regardless of its attributes
          { selector: 'p,ul,li,span,b,strong,em,i,font,u,strike,s,table,tr,td,th', remove: 'all' },
        ]
      },
      setup: function (editor) {
        editor.on('change', function () {
            tinymce.triggerSave();
        });         
      }
    });
  	// Xóa dữ liệu
  	// Xóa tài nguyên DELETE method
	$(".destroy-item-resource").click(function(event) {
	    destroyItem(event, event.target);
	});

	// Xem trước hình ảnh khi upload
	$(".upload-file").change(function() {
  		readURL(this);
	});
});

/***
 * Xem trước hình ảnh khi upload
 *
 */
function readURL(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();    
    reader.onload = function(e) {
      $('.preview').attr('src', e.target.result);
    }
    // convert to base64 string
    reader.readAsDataURL(input.files[0]); 
  }
}

/***
 * Hiển thị thông báo không thành công 
 */
window.showErrorMessage = function(message){
  $(".notification").removeAttr('style').removeClass("bg-success").addClass("bg-danger").html(message).delay(3000).fadeOut();
} 

/***
 * Hiển thị thông báo thành công
 */
window.showSuccessMessage = function(message){
  $(".notification").removeAttr('style').removeClass("bg-danger").addClass("bg-success").html(message).delay(3000).fadeOut();
}

// Xóa bằng method DELETE
window.destroyItem = function(event, ctr){
  if (event && event.preventDefault) event.preventDefault();
  var $el = ctr ? ($(ctr).closest('a').length ? $(ctr).closest('a') : $(ctr)) : $(event ? (event.currentTarget || event.target) : this).closest('a');
  var href = $el.attr('href');
  if (!href) return;

  var performDelete = function() {
    var csrfToken = $('meta[name="csrf-token"]').attr('content') || '';
    var csrfName = $('meta[name="csrf-token-name"]').attr('content') || 'csrf_test_name';
    var csrfData = { _method: 'DELETE' };
    if (csrfToken && csrfName) {
      csrfData[csrfName] = csrfToken;
    }

    axios({
      method: 'delete',
      url: href,
      data: csrfData,
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => {
      var id = (response && response.data && response.data.id) ? response.data.id : null;
      if (!id) {
        var parts = href.split('/');
        id = parts[parts.length - 1];
      }
      if (id) {
        $("#item-" + id).slideUp(500, function() { $(this).remove(); });
      }
      if (typeof showSuccess === 'function') {
        showSuccess();
      }
    })
    .catch(function (error) {
      // Fallback post with _method=DELETE
      axios.post(href, csrfData, {
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => {
        var id = (response && response.data && response.data.id) ? response.data.id : null;
        if (!id) {
          var parts = href.split('/');
          id = parts[parts.length - 1];
        }
        if (id) {
          $("#item-" + id).slideUp(500, function() { $(this).remove(); });
        }
        if (typeof showSuccess === 'function') {
          showSuccess();
        }
      })
      .catch(function(err) {
        if (typeof showError === 'function') {
          showError();
        }
      });
    });
  };

  let conf = {            
      title: "Thông báo",
      body: "Xóa mục này?",
      btn_yes: "Xóa",
      btn_no: "Hủy"
  };

  if (typeof CustomConfirm === 'function') {
    CustomConfirm(conf, (confirmed) => {          
      if (confirmed) {
        performDelete();
      }
    });
  } else if (confirm("Bạn có chắc chắn muốn xóa mục này không?")) {
    performDelete();
  }
}


window.copyImagePathClipboard =  function(path) {
  navigator.clipboard.writeText(path)
  showSuccess();
}
