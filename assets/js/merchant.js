function OnCookingRecipe() {
  $('#recipe_ingredents').html('');
  var cooking_rec_id = $("#cooking_rec").val();
  var params = "action=getRecipeIngredient&currentController=merchant&rec_id=" + cooking_rec_id;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      var html = '';
      $.each(data.details, function(key, value) {
        if (value.ingredientrequired == '1') {
          html += '<li>';
          html += '<input type="checkbox" name="ingredients[]" id="ingredients_' + value.ingredientId + '" value="' + value.ingredientId + '|' + value.ingredientName + '" checked class="check" data-checkbox="icheckbox_line-red" data-label="' + value.ingredientName + '">';
          html += '</li>';
        }
      });
      $("#recipe_ingredents").html(html);
      icheckfirstinit();
    },
    error: function() {
      //busy(false);
    }
  });
}


function open_fancy_box(params) {
  //var loadmsg = 'Please wait... Load food item!';
  // loader(true,event,loadmsg);
  //busy(true);
  //$('#modalmixitupjs').html("");
  var URL = ajax_url + "/?" + params;
  $("#pos_modal").load(URL, function(result) {
    //var html='<script src="'+sites_url+'/assets/js/jquery.mixitup.min.js"></script>';
    // $('#modalmixitupjs').html(html);
    // loader(false,event,loadmsg);
     $('#pos_modal').modal('show');
  });
  //$('#posmixitupjs').html('<script src="'+sites_url+'/assets/js/jquery.mixitup.min.js"></script>');
}


/*
 function open_fancy_box(params) {
    params += addValidationRequest();
    var URL = ajax_url + "/?" + params;
    $.fancybox({
      maxWidth: 800,
      closeBtn: false,
      autoSize: true,
      padding: 0,
      margin: 2,
      modal: false,
      type: 'ajax',
      href: URL,
      openEffect: 'elastic',
      closeEffect: 'elastic'
    });
  }

  function close_fb() {
    $.fancybox.close();
  }*/
function addValidationRequest() {
  var params = '';
  params += "&yii_session_token=" + yii_session_token;
  params += "&YII_CSRF_TOKEN=" + YII_CSRF_TOKEN;
  return params;
}
jQuery.fn.exists = function() {
  return this.length > 0;
}

/*if ($("#sau_merchant_upload_file").exists()) 
{
  sau_merchant_progress = $("#sau_merchant_upload_file").data("progress");
  sau_merchant_progress = $("." + sau_merchant_progress);
  sau_merchant_preview = $("#sau_merchant_upload_file").data("preview");
  sau_merchant_field = $("#sau_merchant_upload_file").data("field");
  
  var image_limit_size='2048';

  var uploader = new ss.SimpleUpload(
  {
    button: 'sau_merchant_upload_file',
    url: ajax_admin + "/uploadFile/?" + addValidationRequest() + "&method=get&field=" + sau_merchant_field + "&preview=" + sau_merchant_preview,
    name: 'uploadfile',
    responseType: 'json',
    allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
    maxSize: image_limit_size,
    onExtError: function(filename, extension) 
    {
      uk_msg(js_lang.invalid_file_ext, "warning");
    },
    onSizeError: function(filename, fileSize) 
    {
      uk_msg(js_lang.invalid_file_size, "warning");
    },
    onSubmit: function(filename, extension) {
      busy(true);
      this.setProgressBar(sau_merchant_progress);
    },
    onComplete: function(filename, response) {
      busy(false);
      if (!response) {
        uk_msg(js_lang.upload_failed);
        return false;
      } else {
        dump(response);
        if (response.code == 1) {
          $("." + sau_merchant_preview).html(response.details.preview_html);
        } else {
          uk_msg(response.msg);
        }
      }
    }
  });
}*/
/*if ( $("#attach_file_path").exists() ){						
	attach_file_progress = $("#attach_file_path").data("progress");
	attach_file_progress = $("."+attach_file_progress);
	attach_file_preview = $("#attach_file_path").data("preview");
	attach_file_field = $("#attach_file_path").data("field");

	var uploader = new ss.SimpleUpload({
		button: 'attach_file_path',
		url: ajax_admin + "/uploadFile/?"+ addValidationRequest()+"&method=get&field="+attach_file_field + "&preview=" + attach_file_preview  ,
		name: 'uploadfile',			 	
		responseType: 'json',
		allowedExtensions: ['jpg','jpeg','png','gif','pdf','doc','docx','txt'],				 
		//allowedExtensions: ['jpg','jpeg','png','gif'],	
		 maxSize: image_limit_size,
		 onExtError: function(filename,extension ){
		 	uk_msg(js_lang.invalid_file_ext,"warning");
		 },
		 onSizeError: function (filename,fileSize){ 
		 	uk_msg( js_lang.invalid_file_size,"warning");  
		 },    
		 onSubmit: function(filename, extension) {		
		 	busy(true);
		 	this.setProgressBar(attach_file_progress);
		 },
		 onComplete: function(filename, response) {			
		 	busy(false); 	 
		 	if (!response) {
		 		uk_msg( js_lang.upload_failed  );
		 		return false;            
		 	} else {	        	             	
		 		dump(response);	             	
		 		if( response.code==1){
		 			$("."+attach_file_preview).html( response.details.preview_html );
		 		} else {
		 			uk_msg( response.msg );
		 		}
		 	}	            
		 }
		});
  }*/
  /*MULTIPLE UPLOAD*/
  if ($("#multiple_upload").exists()) {
    multiple_progress = $("#multiple_upload").data("progress");
    multiple_progress = $("." + multiple_progress);
    multiple_preview = $("#multiple_upload").data("preview");
    multiple_field = $("#multiple_upload").data("field");
    var uploader = new ss.SimpleUpload({
      button: 'multiple_upload',
      url: ajax_admin + "/MultipleUploadFile/?" + addValidationRequest() + "&method=get&field=" + multiple_field + "&preview=" + multiple_preview,
      name: 'uploadfile',
      multipleSelect: true,
      multipart: true,
      multiple: true,
      responseType: 'json',
      allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
      maxSize: image_limit_size,
      onExtError: function(filename, extension) {
        uk_msg(js_lang.invalid_file_ext, "warning");
      },
      onSizeError: function(filename, fileSize) {
        uk_msg(js_lang.invalid_file_size, "warning");
      },
      onSubmit: function(filename, extension) {
        busy(true);
      },
      onComplete: function(filename, response) {
        busy(false);
        if (!response) {
          uk_msg(js_lang.upload_failed);
          return false;
        } else {
          dump(response);
          if (response.code == 1) {
            $("." + multiple_preview).append(response.details.preview_html);
          } else {
            uk_msg(response.msg);
          }
        }
      }
    });
  }
  if ($("#single_uploadfile").exists()) {
    single_uploadfile_progress = $("#single_uploadfile").data("progress");
    single_uploadfile_progress = $("." + single_uploadfile_progress);
    single_uploadfile_preview = $("#single_uploadfile").data("preview");
    single_uploadfile_field = $("#single_uploadfile").data("field");
    var uploader = new ss.SimpleUpload({
      button: 'single_uploadfile',
      url: ajax_admin + "/uploadFile/?" + addValidationRequest() + "&method=get&field=" + single_uploadfile_field + "&preview=" + single_uploadfile_preview,
      name: 'uploadfile',
      responseType: 'json',
      allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
      maxSize: image_limit_size,
      onExtError: function(filename, extension) {
        uk_msg(js_lang.invalid_file_ext, "warning");
      },
      onSizeError: function(filename, fileSize) {
        uk_msg(js_lang.invalid_file_size, "warning");
      },
      onSubmit: function(filename, extension) {
        busy(true);
        this.setProgressBar(single_uploadfile_progress);
      },
      onComplete: function(filename, response) {
        busy(false);
        if (!response) {
          uk_msg(js_lang.upload_failed);
          return false;
        } else {
          dump(response);
          if (response.code == 1) {
            $("." + single_uploadfile_preview).html(response.details.preview_html);
          } else {
            uk_msg(response.msg);
          }
        }
      }
    });
  }
  cance_order_handle = '';
  jQuery(document).ready(function() {
    $(document).on("click", ".multiple_remove_image,.single_uploadfile_remove", function() {
      $(this).parent().html('');
    });
    var current_panel = $("#currentController").val();
    if (current_panel == "merchant") {
      cance_order_handle = setInterval(function() {
        getNewCancelOrder()
      }, 15000);
    }
  }); /* END DOCU*/
  var handle_cancelorder;

  function getNewCancelOrder() {
    var params = '';
    params += addValidationRequest();
    handle_cancelorder = $.ajax({
      type: "POST",
      url: ajax_admin + "/getNewCancelOrder",
      data: params,
      dataType: 'json',
      beforeSend: function() {
        dump("before=>");
        if (handle_cancelorder != null) {
          handle_cancelorder.abort();
        }
      },
      success: function(data) {
        if (data.code == 1) {
          if ($(".merchant-dashboard").exists()) {
            epp_table2.fnReloadAjax();
            table_reload();
          }
          if ($('.uk-notify').is(':visible')) {} else {
            if ($("#alert_off").val() == "") {
              $("#jquery_jplayer_1").jPlayer("play");
            } else {}
            $.UIkit.notify({
              message: data.msg
            });
          }
        } else {
          count = $("#table_list2").find(".uk-badge").length;
          if (count > 0) {
            epp_table2.fnReloadAjax();
          }
        }
      },
      error: function() {}
    });
    handle_cancelorder.always(function() {
      handle_cancelorder = (function() {
        return;
      })();
      handle_cancelorder = null;
    });
  }
// Add by nextway
// Food-Item Page 
function onlyNumbers(evt) {
  var e = event || evt; // for trans-browser compatibility
  var charCode = e.which || e.keyCode;
  if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;
  return true;
}

function check_combo(xvalue) {
  var params = "action=getkitchenidonfooditemchange_ajx&currentController=merchant&selected_food_item_id=" + xvalue;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //alert(data.Details);
      // if (data.code == 1)
      // {
      //   alert
      // } 
      // else
      // {
      // }
    },
    error: function() {
      busy(false);
    }
    // var str=document.getElementById('comboserveqty'+x).value;
    // document.getElementById('Status').value="";
    // document.getElementById('AccountTypeName').value="";
  });
  //alert('finish');
}
$(function() {
  $('input[id$="hide_time"]').inputmask(
    "hh:mm:ss",{
      placeholder: "HH:MM:SS",
      insertMode: true,
      showMaskOnHover: false,
      hourFormat: 12
    });
});
$("#hide_time").val("01:00:00");
$(function() {
  $('input[id$="pos_resreved_time"]').inputmask(
    "hh:mm:ss",{
      placeholder: "HH:MM:SS",
      insertMode: false,
      showMaskOnHover: false,
      hourFormat: 12
    });
});
/*$(function() 
{
  $('input[id$="recipe_prepare_time"]').inputmask(
    "hh:mm:ss",
    {
      placeholder: "HH:MM:SS",
      insertMode: false,
      showMaskOnHover: false,
      hourFormat: 12
    });
});*/

$(function() {
  $('input[id$="form_qa_endcall"]').inputmask(
    "hh:mm:ss",{
      placeholder: "HH:MM:SS",
      insertMode: false,
      showMaskOnHover: false,
      hourFormat: 12
    });
});



function diff(a, b) {
  function toTime(a) {  
    return Date.parse('1970-01-01 ' + a.substr(0,8)) / 1000
    + a.substr(12*60*60);
  }
  var d = toTime(b) - toTime(a);
  return d >= 0 ? new Date(0,0,0,0,0,d).toTimeString().substr(0,8) : '';
}

$('.qaw_form_input3').on('input', function () {
  $('#form_qa_callduration').val( 
    diff($('#form_qa_endcall').val(), $('#hide_time').val()));
}).click();

$(document).on("click",".timeTableToolTip", function() {

  var params = "action=viewStaffRoster&tbl=viewStaffRoster&id="+$(this).attr("rel")+"&time=" +$(this).text();
  params += addValidationRequest();
  open_fancy_box(params);
});