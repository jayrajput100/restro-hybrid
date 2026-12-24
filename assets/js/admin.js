function validateNumberOnly(id,e)
{
  var str=id.value;

  //for numeric and dot value only
  if((e.keyCode < 48) || (e.keyCode > 57))
  {
    e.preventDefault();
    return false;
  }

  // for first character dot not allowed
  if ((str.length==0) && (e.keyCode==46))
  {
    e.preventDefault();
    return false;
  }

  //for only single dot allowed in string
  if (e.keyCode === 46 && str.split('.').length > 1)
  {
    e.preventDefault();
    return false;
  }
}
function validateFloatKeyPress(id,e)
{
  var str=id.value;

  //for numeric and dot value only
  if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46))
  {
    e.preventDefault();
    return false;
  }

  // for first character dot not allowed
  if ((str.length==0) && (e.keyCode==46))
  {
    e.preventDefault();
    return false;
  }

  //for only single dot allowed in string
  if (e.keyCode === 46 && str.split('.').length > 1)
  {
    e.preventDefault();
    return false;
  }
}

//All Qty Validation
function all_qty_validation(id,e)
{
  var str=id;

  //for numeric and dot value only
  if((e.keyCode < 48) || (e.keyCode > 57))
  {
    e.preventDefault();
    return false;
  }

  if (str.length>3)
  {
    e.preventDefault();
    return false;
  }
}

//All Price Validation
function all_price_validation(id,e)
{
  var str=id;
  //for numeric and dot value only
  if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46))
  {
    e.preventDefault();
    return false;
  }
  // for first character dot not allowed
  if ((str.length==0) && (e.keyCode==46))
  {
    e.preventDefault();
    return false;
  }
  //for only single dot allowed in string
  if (e.keyCode === 46 && str.split('.').length > 1)
  {
    e.preventDefault();
    return false;
  }
}

$(function()
{
  if($("#ship_delivery_type").find(":selected").val() == 'Pincode')
  {
    $("#div_pincode_rate").show();

    $(".pincode_cls").attr('required','true');
    $(".pin_delivery_charge_cls").attr('required','true');

    $("#div_kilometer_rate").hide();
  }
  else if($("#ship_delivery_type").find(":selected").val() == 'Kilometer')
  {
    $("#div_pincode_rate").hide();

    $(".km_from_cls").attr('required','true');
    $(".km_to_cls").attr('required','true');
    $(".km_delivery_charge_cls").attr('required','true');

    $("#div_kilometer_rate").show();
  }
  else
  {
    $("#div_pincode_rate").hide();
    $("#div_kilometer_rate").hide();
  }
});

$("#ship_delivery_type").change(function ()
{
  var ship_delivery_type = this.value;

  if(ship_delivery_type=='Pincode')
  {
    $("#div_pincode_rate").show();

    $(".pincode_cls").attr('required','true');
    $(".pin_delivery_charge_cls").attr('required','true');

    $("#div_kilometer_rate").hide();
  }
  else if(ship_delivery_type=='Kilometer')
  {
    $("#div_pincode_rate").hide();

    $(".km_from_cls").attr('required','true');
    $(".km_to_cls").attr('required','true');
    $(".km_delivery_charge_cls").attr('required','true');

    $("#div_kilometer_rate").show();
  }
  else
  {
    $("#div_pincode_rate").hide();
    $("#div_kilometer_rate").hide();
  }
});

function clear_elements(ele)
{
  $("#" + ele).find(':input').each(function()
  {
    switch (this.type)
    {
      case 'password':
      case 'select-multiple':
      case 'select-one':
      case 'text':
      case 'textarea':
      $(this).val('');
      break;
      case 'checkbox':
      case 'radio':
      this.checked = false;
    }
  });
  $(".preview").remove();
}
$.validate({
  language: jsLanguageValidator,
  form: '#forms',
  onError: function() {},
  onSuccess: function() {
    form_submit();
    return false;
  }
});
$.validate({
  language: jsLanguageValidator,
  form: '#frm-pop',
  onError: function() {},
  onSuccess: function() {
    form_submit('frm-pop');
    return false;
  }
});
$.validate({
  language: jsLanguageValidator,
  form: '#mt-frm',
  onError: function() {},
  onSuccess: function() {
    form_submit('mt-frm');
    return false;
  }
});
$.validate({
  language: jsLanguageValidator,
  form: '#mt-frm-activation',
  onError: function() {},
  onSuccess: function() {
    form_submit('mt-frm-activation');
    return false;
  }
});
$.validate({
  language: jsLanguageValidator,
  form: '#frm-creditcard',
  onError: function() {},
  onSuccess: function() {
    form_submit('frm-creditcard');
    return false;
  }
});
$.validate({
  language: jsLanguageValidator,
  form: '#frm-smsbroadcast',
  onError: function() {},
  onSuccess: function() {
    var broadcast_type = $("#send_to:checked").val();
    //////console.debug(broadcast_type);
    if (broadcast_type == 1 || broadcast_type == 2) {
      var total = 0;
      if (broadcast_type == 1) {
        total = $("#total_customer").val();
      } else if (broadcast_type == 2) {
        total = $("#total_customer_by_merchant").val();
      }
      var a = confirm(js_lang.trans_19 + " (" + total + ") " + js_lang.trans_20 + "\n" + js_lang.trans_18);
      if (a) {
        form_submit('frm-smsbroadcast');
      }
    } else {
      form_submit('frm-smsbroadcast');
    }
    return false;
  }
});

function busy(e) {
  if (e) {
    $('body').css('cursor', 'wait');
  } else $('body').css('cursor', 'auto');
  if (e) {
    $(".main-preloader").show();
  } else $(".main-preloader").hide();
}

function scroll(id) {
  if ($('#' + id).is(':visible')) {
    $('html,body').animate({
      scrollTop: $("#" + id).offset().top - 100
    }, 'slow');
  }
}

function toogle(id, bool, caption) {
  $('#' + id).attr("disabled", bool);
  $("#" + id).val(caption);
}

function rm_notices() {
  $(".uk-alert").remove();
}

function form_submit(formid)
{
  dump("form_submit");
  rm_notices();
  //var form_id=$("form").attr("id");
  if (formid) {
    var form_id = formid;
  } else {
    var form_id = $("form").attr("id");
  }
  var btn = $('#' + form_id + ' input[type="submit"]');
  var btn_cap = btn.val();
  btn.attr("disabled", true);
  btn.val(js_lang.processing);
  busy(true);
  var action = $('#' + form_id).find("#action").val();
  var params = $("#" + form_id).serialize();
  params += "&currentController=" + $("#currentController").val();
  params += addValidationRequest();

  if (action == "addMerchant")
  {
    // var loadmsg = 'Loading...';
    // loader(true,event,loadmsg);
  }

  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      btn.attr("disabled", false);
      btn.val(btn_cap);
      if (data.code == 1) {
        //$("#"+form_id).before("<p class=\"uk-alert uk-alert-success\">"+data.msg+"</p>");
        uk_msg_sucess(data.msg);
        if (action == "switchMerchantAccount") {
          window.location.href = data.details;
        }

        if (action == "addMerchant")
        {
          var old_status = $("#old_status").val();
          var new_status = $("#status").val();
          if (old_status == "" || old_status != new_status) {
            var params = "action=sendEmailMerchant&backend=true" + "&currentController=" + $("#currentController").val() + "&id=" + $("#id").val() + "&tbl=sendEmailMerchant";
            //open_fancy_box(params);
          }

          //loader(false,event,loadmsg);

        }
        if (action == "sendEmailToMerchant") {
          close_fb();
        }
        if (action == "merchantForgotPass" || action == "adminForgotPass") {
          $(".mt-frm").hide();
          $(".mt-frm-activation").show();
          $("#email").val($("#email_address").val());
          if (action == "adminForgotPass") {
            $(".uk-form").show();
          }
          return;
        }
        if (action == "merchantChangePassword") {
          $(".forms").show();
          $(".mt-frm").hide();
          $(".mt-frm-activation").hide();
          return;
        }
        if (!empty(data.details)) {
          if (!empty(data.details.redirect)) {
            window.location.href = data.details.redirect;
            return;
          }
        }
        if ($("#redirect").length >= 1) {
          if (typeof data.details === "undefined" || data.details == null) {
            window.location.replace($("#redirect").val());
          } else {
            window.location.replace($("#redirect").val() + "/id/" + data.details);
          }
        }
        if (action == "UpdateMerchant") {
          if (!useMapbox()) {
            load_map();
          }
        }
        if (action == "updateOrder") {
          table_reload();
          close_fb();
          // show sms message pop
          if (data.details.show_sms == 2) {
            /*var params="action=showSMS&tbl=showSMS&backend=true"+
              "&currentController="+$("#currentController").val()+
              "&order_id="+data.details.order_id;
              open_fancy_box(params);*/
            }
          }
          if (action == "sendUpdateOrderSMS" || action == "sendUpdateOrderEmail") {
            close_fb();
          }
          if (action == "updatePaymennt") {
            table_reload();
            close_fb();
          }
          if (action == "updateMerchantStatus") {
            table_reload();
            close_fb();
          }
          if (action == "initSelectPaymentProvider" || action == "initpaymentprovider" || action == "paymentPaypalVerification") {
          //window.location.replace( data.details);
          window.location.href = data.details;
          return;
        }
        if (action == "addCreditCardMerchant") {
          loadCreditCardListMerchant();
        }
        if (action == "payCC") {
          //window.location.replace(sites_url+"/merchant/smsReceipt/id/"+data.details);
          window.location.href = sites_url + "/merchant/smsReceipt/id/" + data.details;
          return;
        }
        if (action == "PayPaypal") {
          //window.location.replace(data.details);
          window.location.href = data.details;
          return;
        }
        if (action == "FaxbankDepositVerification") {
          clear_elements('forms');
        }
        if (action == "updateOrderAdmin") {
          table_reload();
          if (!empty(epp_table3)) {
            epp_table3.fnReloadAjax();
          }
          close_fb();
        }
      } else if (data.code == 2) {
        uk_msg_warning(data.msg);
      } else if (data.code == 3) {
        uk_msg_warning(data.msg);
      } else {
        //$("#"+form_id).before("<p class=\"uk-alert uk-alert-danger\">"+data.msg+"</p>");
        uk_msg(data.msg);
      }
      /*setTimeout(function () {
         $(".uk-alert").fadeOut();
       }, 5000);         */
     },
     error: function(data) {
      btn.attr("disabled", false);
      btn.val(btn_cap);
      busy(false);
      //$("#"+form_id).before("<p class=\"uk-alert uk-alert-danger\">ERROR:</p>");
      uk_msg_error(data.msg);
      //uk_msg(data.msg);
      /*setTimeout(function () {
         $(".uk-alert").fadeOut();
       }, 5000);  */
     }
   });
}
var otable;
jQuery.fn.exists = function() {
  return this.length > 0;
}
jQuery(document).ready(function() {
  // if( $('.chosen').is(':visible') ) {
  // $(".chosen").chosen();
  /* if ($('.chosen').exists()) {
     $(".chosen").chosen({
       allow_single_deselect: true,
       no_results_text: js_lang.trans_33,
       placeholder_text_single: js_lang.trans_32,
       placeholder_text_multiple: js_lang.trans_32
     });
   }*/
  //if( $('.icheck').is(':visible') ) {
    if ($('.icheck').exists()) {
      $('.icheck').iCheck({
        checkboxClass: 'icheckbox_minimal',
        radioClass: 'iradio_flat'
      });
    }
    if ($('.merchant-add').is(':visible')) {
      $('.icheck').iCheck({
        checkboxClass: 'icheckbox_minimal',
        radioClass: 'iradio_flat'
      });
    }
    if ($('#table_list').is(':visible')) {
      table();
    }
    if ($('#table_list2').is(':visible')) {
      table2();
    }
    if ($('#table_list3').is(':visible')) {
      table3();
    }
    $("#table_list").on({
      mouseenter: function() {
        $(this).find(".options").show();
      },
      mouseleave: function() {
        $(this).find(".options").hide();
      }
    }, 'tbody tr');
    $(document).on("click", ".row_del", function() {

      var ans = confirm(js_lang.deleteWarning);
      if (ans) {
        row_delete($(this).attr("rev"), $("#tbl").val(), $(this));
      }
    });
    $(document).on("click", ".row_wastage_del", function() {

      var ans = confirm(js_lang.deleteWarning);
      if (ans) {
        //alert("row_id:"+$(this).attr("rowid")+"totalrowid:"+$(this).attr("totalrowid")+"rev:"+$(this).attr("rev")+"table:"+$("#tbl").val()+"all:"+$(this));
        //alert($(this).attr("rowid")+"-"+$(this).attr("totalrowid"));
        var total_row_id=$(this).attr("totalrowid");
        if(total_row_id==1)
        {
          row_delete($(this).attr("rev"), $("#tbl").val(), $(this));
        }
        else
        {
          var form_id = $("form").attr("id");
          var update_id=$(this).attr("rev");
          var row_i=$(this).attr("rowid");
          var this_row=$(this);

          $.ajax({
            type: "POST",
            url: sites_url + "/merchant/loadUpdateWastageList",
            data: {update_id:update_id,row_i:row_i},
            success: function(data) {
                uk_msg_sucess(data);
                tr = this_row.closest("tr");
                tr.fadeOut("slow");
                table_reload();
            },
            error: function(data) {
              busy(false);
              uk_msg_warning('error in record . . .');
            }
          });
        }
      }
    });
  //All Browser Photo Selection
  if (jQuery('#foodtype_icon').is(':visible')) {
    createUploader('foodtype_icon', 'foodtype_icon');
  }

  if (jQuery('#featured_image').is(':visible')) {
    createUploader('featured_image', 'featured_image');
  }

  if (jQuery('#spicydish').is(':visible')) {
    createUploader('spicydish', 'spicydish');
  }

  //Settings Start
  if (jQuery('#website_logo').is(':visible')) {
    createUploader('website_logo', 'website_logo');
  }

  if (jQuery('#mobile_logo').is(':visible')) {
    createUploader('mobile_logo', 'mobile_logo');
  }
  $(document).on("click", ".nav-link", function() {
   if (jQuery('#website_receipt_logo').is(':visible')) {
    createUploader('website_receipt_logo', 'website_receipt_logo');
   }
   if (jQuery('#photo2').is(':visible')) {
    createUploader('photo2', 'photo2');
   }
  });

  //End Settings

  if (jQuery('#photo').is(':visible')) {
    createUploader('photo', 'photo');
  }

  if (jQuery('#photo2').is(':visible')) {
    createUploader('photo2', 'photo2');
  }

  if (jQuery('#attach_file_path').is(':visible')) {
    createFileUploader('attach_file_path', 'attach_file_path');
  }

  if (jQuery('#files').is(':visible')) {
    createUploader('files', 'files');
  }
  if (jQuery('#gallery').is(':visible')) {
    createUploader('gallery', 'gallery');
  }
  //All Browser Photo Selection
  $('.numeric_only').keyup(function() {
    this.value = this.value.replace(/[^0-9\.]/g, '');
  });
  $(document).delegate(".multi_option", "change", function() {
    var parent = $(this).parent().parent();
    ////////console.debug(parent);
    if ($(this).val() == "custom") {
      parent.find(".multi_option_value").show();
    } else {
      parent.find(".multi_option_value").val("");
      parent.find(".multi_option_value").hide();
    }
  });
  var num_rows_1 = 0;
  $(document).on("click", ".fooditem_size_table_add", function() {
    var data_id = $(this).attr('data-id');
    var row = $("input[name*='fooditem_price']").length;
    num_rows_1 = row;
    var data = GetDynamic_FoodItem_Size("");
    $('#table_main_' + data_id + ' > tbody > #tr_main_table_' + (data_id)).after(data);
  });
  var num_rows_2 = 0;
  $(document).on("click", ".fooditem_addon_parent_add", function() {
    var data_id = $(this).attr('data-id');
    var row = $("input[name*='multi_option_value_addon']").length;
    num_rows_2 = row;
    var data = GetDynamic_fooditem_addon_parent("");
    $('#fooditem_parent_' + data_id + ' > tbody > #addon_parent_tr_' + (data_id)).after(data);
  });
  var num_rows_3 = 0;
  $(document).on("click", ".fooditem_addon_child_add", function() {
    alert('alert here');
    var data_id = $(this).attr('data-id');
    var row = $("input[name*='addon_fooditem_price']").length;
    num_rows_3 = row;
    var data = GetDynamic_fooditem_addon_child("");
    $('#fooditem_addon_child_' + data_id + ' > tbody > #fooditem_addon_child_tr_' + (data_id)).after(data);
  });
  $("body").on("click", ".fooditem_size_table_remove", function() {
    var data_id = $(this).attr('data-id');
    $("#tr_main_table_" + data_id).remove();
  });
  $("body").on("click", ".fooditem_addon_parent_remove", function() {
    var data_id = $(this).attr('data-id');
    $("#addon_parent_tr_" + data_id).remove();
  });
  $("body").on("click", ".fooditem_addon_child_remove", function() {
    var data_id = $(this).attr('data-id');
    $("#fooditem_addon_child_tr_" + data_id).remove();
    var item_length = $("input[name*='addon_fooditem_price']");
    var id = $(this).data('id');
    for (var p = id; p <= item_length.length; p++) {
      var r = p - 1;
      $('#fooditem_addon_child_remove_' + p).attr('data-id', r);
      $('#fooditem_addon_child_remove_' + p).attr('id', 'fooditem_addon_child_remove_' + r);
      $('#addon_fooditem_' + p).attr('id', 'addon_fooditem_' + r);
      $('#addon_fooditem_price_' + p).attr('id', 'addon_fooditem_price_' + r);
      $('#addon_fooditem_dishqty_' + p).attr('id', 'addon_fooditem_dishqty_' + r);
      $('#fooditem_addon_child_tr_' + p).attr('id', 'fooditem_addon_child_tr_' + r);
      $('.fooditem_addon_child_tr_' + p).attr('class', 'fooditem_addon_child_tr_' + r);
    }
  });

  function GetDynamic_fooditem_addon_parent(value) {
    var html_level = '';
    html_level += '<tr class="addon_parent_tr_' + num_rows_2 + '" id="addon_parent_tr_' + num_rows_2 + '">';
    html_level += '<td colspan="4">';
    html_level += '<table id="fooditem_addon_parent_' + num_rows_2 + '" style="width: 100%;" class="color-table warning-table">';
    html_level += '<thead class="list-group-item-primary">';
    html_level += '<tr>';
    html_level += '<th>AddOn.</th>';
    html_level += '<th>Multiple.</th>';
    html_level += '<th>Qty.</th>';
    html_level += '<th>Is Required.</th>';
    html_level += '<th>Check/UnCheck</th>';
    html_level += '<th>';
    html_level += '<a href="javascript:;" class="fooditem_addon_parent_remove" data-id="' + num_rows_2 + '"><i class="fa fa-minus-circle"></i></a>';
    html_level += '</th>';
    html_level += '</tr>';
    html_level += '</thead>';
    html_level += '<tbody>';
    html_level += '<tr>';
    html_level += '<td>';
    html_level += '<select class="uk-form-width-medium" id="fooditem_addons_' + num_rows_2 + '" name="fooditem_addons[]">';
    html_level += '<option value="20">Starter</option>';
    html_level += '<option value="21">Snack</option>';
    html_level += '<option value="22">Sabji</option>';
    html_level += '<option value="23">Bread</option>';
    html_level += '<option value="26">Curry</option>';
    html_level += '<option value="27">Rice / Roti</option>';
    html_level += '<option value="1">Soft Drinks</option>';
    html_level += '<option value="2">Hot Drinks</option>';
    html_level += '</select> ';
    html_level += '</td>';
    html_level += '<td>';
    html_level += '<select class="uk-form-width-medium" id="multi_option_addons_' + num_rows_2 + '" name="multi_option_addons[]">';
    html_level += '<option value="one">Can Select Only One</option>';
    html_level += '<option value="multiple">Can Select Multiple</option>';
    html_level += '<option value="custom">Custom</option>';
    html_level += '</select>';
    html_level += '</td>';
    html_level += '<td>';
    html_level += '<input class="uk-form-width-medium" id="multi_option_value_addon_' + num_rows_2 + '" type="text" value="" name="multi_option_value_addon[]">';
    html_level += '</td>';
    html_level += '<td>';
    html_level += '<input class="addon_is_required filled-in chk-col-deep-orange" value="1" id="addon_is_required_' + num_rows_2 + '" type="checkbox" name="addon_is_required">';
    html_level += '<label for="addon_is_required_0">Required</label>';
    html_level += '</td>';
    html_level += '<td>';
    html_level += '<input class="check_all filled-in chk-col-deep-orange" value="1" id="check_all_' + num_rows_2 + '" type="checkbox" name="check_all">';
    html_level += '<label for="check_all_' + num_rows_2 + '">Check all/uncheck</label>';
    html_level += '</td>';
    html_level += '</tr>';
    html_level += '<tr class="fooditem_addon_parent_tr_' + num_rows_2 + '" id="fooditem_addon_parent_tr_' + num_rows_2 + '">';
    html_level += '<td colspan="6">';
    html_level += '<a href="javascript:;" class="fooditem_addon_child_add" data-id="' + num_rows_2 + '" id="fooditem_addon_child_add_' + num_rows_2 + '"><i class="fa fa-plus-circle"></i>&nbspAddOn FoodItems.</a>';
    html_level += '<table id="fooditem_addon_child_' + num_rows_2 + '" style="width: 100%;" class="color-table danger-table">';
    html_level += '<thead class="list-group-item-primary">';
    html_level += '<tr>';
    html_level += '<th>AddOn FoodItem.</th>';
    html_level += '<th>AddOn Food Price.</th>';
    html_level += '<th>AddOn Food Qty.</th>';
    html_level += '<th>';
    html_level += '</th>';
    html_level += '</tr>';
    html_level += '</thead>';
    html_level += '<tbody>';
    html_level += '<tr class="fooditem_addon_child_tr_' + num_rows_2 + '" id="fooditem_addon_child_tr_' + num_rows_2 + '">';
    html_level += '<td>';
    html_level += '<select class="uk-form-width-medium" id="addon_fooditem_' + num_rows_2 + '" name="addon_fooditem_name[]">';
    html_level += '<option value="11">Aalo Churma</option>';
    html_level += '<option value="25">Apple Pie</option>';
    html_level += '<option value="66">Baida Roti - Egg Roll</option>';
    html_level += '</select>';
    html_level += '</td>';
    html_level += '<td>';
    html_level += '<input class="priceregcls uk-form-width-medium" id="addon_fooditem_price_' + num_rows_2 + '" type="text" value="" name="addon_fooditem_price[]" required="required">';
    html_level += '</td>';
    html_level += '<td>';
    html_level += '<input class="netqtycls uk-form-width-medium" id="addon_fooditem_dishqty_' + num_rows_2 + '" type="text" value="" name="addon_fooditem_dishqty[]" required="required">';
    html_level += '</td>';
    html_level += '<td>';
    html_level += '</td>';
    html_level += '</tr>';
    html_level += '</tbody>';
    html_level += '</table>';
    html_level += '</td>';
    html_level += '</tr>';
    html_level += '</tbody>';
    html_level += '</table>';
    html_level += '</td>';
    html_level += '</tr>';
    return html_level;
  }

  function GetDynamic_fooditem_addon_child(value) {
    var html_level_3 = '';
    html_level_3 += '<tr class="fooditem_addon_child_tr_' + num_rows_3 + ' " id="fooditem_addon_child_tr_' + num_rows_3 + '">';
    html_level_3 += '<td>';
    html_level_3 += '<select class="uk-form-width-medium" id="addon_fooditem_' + num_rows_3 + '" name="addon_fooditem_name[]">';
    html_level_3 += '<option value="11">Aalo Churma</option>';
    html_level_3 += '<option value="25">Apple Pie</option>';
    html_level_3 += '</select>';
    html_level_3 += '</td>';
    html_level_3 += '<td>';
    html_level_3 += '<input class="priceregcls uk-form-width-medium" id="addon_fooditem_price_' + num_rows_3 + '" type="text" value="" name="addon_fooditem_price[]" required="required">';
    html_level_3 += '</td>';
    html_level_3 += '<td>';
    html_level_3 += '<input class="netqtycls uk-form-width-medium" id="addon_fooditem_dishqty_' + num_rows_3 + '" type="text" value="" name="addon_fooditem_dishqty[]" required="required">';
    html_level_3 += '</td>';
    html_level_3 += '<td>';
    html_level_3 += '<a href="javascript:;" class="fooditem_addon_child_remove" data-id="' + num_rows_3 + '" id="fooditem_addon_child_remove_' + num_rows_3 + '"><i class="fa fa-minus-circle"></i></a>';
    html_level_3 += '</td>';
    html_level_3 += '</tr>';
    return html_level_3;
  }

  function GetDynamic_FoodItem_Size(value) {
    var html_level_1 = '';
    html_level_1 += '<tr id="tr_main_table_' + num_rows_1 + '" >';
    html_level_1 += '<td>';
    html_level_1 += '<table id="fooditem_parent_' + num_rows_1 + '" style="width: 100%;" class="color-table primary-table">';
    html_level_1 += '<thead class="list-group-item-primary">';
    html_level_1 += '<tr>';
    html_level_1 += '<th>Size</th>';
    html_level_1 += '<th>Price</th>';
    html_level_1 += '<th>Net.Qty</th>';
    html_level_1 += '<th>';
    html_level_1 += '<a href="javascript:;" class="fooditem_size_table_remove" data-id="' + num_rows_1 + '"><i class="fa fa-minus-circle"></i></a>';
    html_level_1 += '</th>';
    html_level_1 += '</tr>';
    html_level_1 += '</thead>';
    html_level_1 += '<tbody>';
    html_level_1 += '<tr class="fooditem_parent_tr_' + num_rows_1 + '" id="' + num_rows_1 + '">';
    html_level_1 += '<td>';
    html_level_1 += '<select class="uk-form-width-medium" id="fooditem_size_' + num_rows_1 + '" name="fooditem_size[]">';
    html_level_1 += '<option value="0"></option>';
    html_level_1 += '<option value="2">Full</option>';
    html_level_1 += '<option value="3">Half</option>';
    html_level_1 += '<option value="1">Regular</option>';
    html_level_1 += '</select>';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<input class="priceregcls uk-form-width-medium" id="fooditem_price_' + num_rows_1 + '" type="text" value="" name="fooditem_price[]" required="required">';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<input class="netqtycls uk-form-width-medium" id="fooditem_dishqty_' + num_rows_1 + '" type="text" value="" name="fooditem_dishqty[]" required="required">';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '</td>';
    html_level_1 += '</tr>';
    html_level_1 += '<tr class="addon_parent_tr_' + num_rows_1 + '" id="addon_parent_tr_' + num_rows_1 + '"> <td colspan="4">';
    html_level_1 += '<a href="javascript:;" class="fooditem_addon_parent_add" data-id="' + num_rows_1 + '" id="fooditem_addon_parent_add_' + num_rows_1 + '"><i class="fa fa-plus-circle"></i> AddOn Category</a>';
    html_level_1 += '<table id="fooditem_addon_parent_' + num_rows_1 + '" style="width: 100%;" class="color-table warning-table">';
    html_level_1 += '<thead class="list-group-item-primary">';
    html_level_1 += '<tr>';
    html_level_1 += '<th>AddOn.</th>';
    html_level_1 += '<th>Multiple.</th>';
    html_level_1 += '<th>Qty.</th>';
    html_level_1 += '<th>Is Required.</th>';
    html_level_1 += '<th>Check/UnCheck</th>';
    html_level_1 += '<th></th>';
    html_level_1 += '</tr>';
    html_level_1 += '</thead>';
    html_level_1 += '<tbody>';
    html_level_1 += '<tr>';
    html_level_1 += '<td>';
    html_level_1 += '<select class="uk-form-width-medium" id="fooditem_addons_' + num_rows_1 + '" name="fooditem_addons[]">';
    html_level_1 += '<option value="20">Starter</option>';
    html_level_1 += '<option value="21">Snack</option>';
    html_level_1 += '<option value="22">Sabji</option>';
    html_level_1 += '<option value="23">Bread</option>';
    html_level_1 += '</select>';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<select class="uk-form-width-medium" id="multi_option_addons_' + num_rows_1 + '" name="multi_option_addons[]">';
    html_level_1 += '<option value="one">Can Select Only One</option>';
    html_level_1 += '<option value="multiple">Can Select Multiple</option>';
    html_level_1 += '<option value="custom">Custom</option>';
    html_level_1 += '</select>';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<input class="uk-form-width-medium" id="multi_option_value_addon_' + num_rows_1 + '" type="text" value="" name="multi_option_value_addon[]">';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<input class="addon_is_required filled-in chk-col-deep-orange" value="1" id="addon_is_required_0" type="checkbox" name="addon_is_required">';
    html_level_1 += '<label for="addon_is_required_0">Required</label>';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<input class="check_all filled-in chk-col-deep-orange" value="1" id="check_all_" type="checkbox" name="check_all">';
    html_level_1 += '<label for="check_all_">Check all/uncheck</label>';
    html_level_1 += '</td>';
    html_level_1 += '</tr>';
    html_level_1 += '<tr class="fooditem_addon_parent_tr_' + num_rows_1 + '" id="fooditem_addon_parent_tr_' + num_rows_1 + '">';
    html_level_1 += '<td colspan="6">';
    html_level_1 += '<a href="javascript:;" class="fooditem_addon_child_add" data-id="' + num_rows_1 + '" id="fooditem_addon_child_add_' + num_rows_1 + '">';
    html_level_1 += '<i class="fa fa-plus-circle"></i> AddOn FoodItems. </a>';
    html_level_1 += '<table id="fooditem_addon_child_' + num_rows_1 + '" style="width: 100%;" class="color-table danger-table">';
    html_level_1 += '<thead class="list-group-item-primary">';
    html_level_1 += '<tr>';
    html_level_1 += '<th>AddOn FoodItem.</th>';
    html_level_1 += '<th>AddOn Food Price.</th>';
    html_level_1 += '<th>AddOn Food Qty.</th>';
    html_level_1 += '<th></th>';
    html_level_1 += '</tr>';
    html_level_1 += '</thead>';
    html_level_1 += '<tbody>';
    html_level_1 += '<tr class="fooditem_addon_child_tr_' + num_rows_1 + '" id="fooditem_addon_child_tr_' + num_rows_1 + '">';
    html_level_1 += '<td>';
    html_level_1 += '<select class="uk-form-width-medium" id="addon_fooditem_' + num_rows_1 + '" name="addon_fooditem_name[]">';
    html_level_1 += '<option value="11">Aalo Churma</option>';
    html_level_1 += '<option value="25">Apple Pie</option>';
    html_level_1 += '<option value="86">Undhiyu Garam</option>';
    html_level_1 += '</select>';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<input class="priceregcls uk-form-width-medium" id="addon_fooditem_price_' + num_rows_1 + '" type="text" value="" name="addon_fooditem_price[]" required="required">';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '<input class="netqtycls uk-form-width-medium" id="addon_fooditem_dishqty_' + num_rows_1 + '" type="text" value="" name="addon_fooditem_dishqty[]" required="required">';
    html_level_1 += '</td>';
    html_level_1 += '<td>';
    html_level_1 += '</td>';
    html_level_1 += '</tr>';
    html_level_1 += '</tbody>';
    html_level_1 += '</table>';
    html_level_1 += '</td>';
    html_level_1 += '</tr>';
    html_level_1 += '</tbody>';
    html_level_1 += '</table>';
    html_level_1 += '</td>';
    html_level_1 += '</tr>';
    html_level_1 += '</tbody>';
    html_level_1 += '</table>';
    html_level_1 += '</td>';
    html_level_1 += '</tr>';
    return html_level_1;
  }
  // food-item-Page
  $(document).on("click", ".addnewprice", function() {
    var count = +$('#recipe-table >tbody >tr:last').attr('id') + 1;
    dump(count);
    var html = '';
    if (count > 3) {
      html = "";
    } else {
      $.ajax({
        type: "POST",
        url: sites_url + "/merchant/loadSizeList",
        success: function(data) {
          $("#size" + count).html('<option value="0"></option>');
          var opts = $.parseJSON(data);
          $.each(opts, function(k, v) {
            $("#size" + count).append('<option value="' + k + '">' + v + '</option>');
          });
        },
        error: function(data) {
          busy(false);
        }
      });
      $.ajax({
        type: "POST",
        url: sites_url + "/merchant/loadCookingRec",
        success: function(data) {
          $("#cooking_rec" + count).html('<option value="">Select Recipe</option>');
          var opts = $.parseJSON(data);
          $.each(opts, function(k, v) {
            $("#cooking_rec" + count).append('<option value="' + v + '">' + k + '</option>');
          });
        },
        error: function(data) {
          busy(false);
        }
      });
      html += "<tr class=\"price_wrap_" + count + "\"  id=" + count + ">";
      html += "<td>";
      html += "<select name='size[]' id='size" + count + "' class='uk-form-width-medium'>";
      html += "</select>";
      html += "</td>";
      html += "<td>";
      html += "<input type='text' name='price[]' id='price" + count + "' class='priceregcls uk-form-width-medium' onkeypress='cooking_price(" + count + ",event)' required='required'>";
      html += "</td>";
      html += "<td>";
      html += "<input type='text' name='dishqty[]' id='dishqty" + count + "' class='netqtycls uk-form-width-medium' onkeypress='regular_net_qty(" + count + ",event)' required='required'>";
      html += "</td>";
      html += "<td>";
      html += "<a href=\"javascript:;\" id='minus" + count + "' class=\"removeprice\" data-id=\"" + count + "\"><i class=\"fa fa-minus-square\"></i></a>";
      html += "</td>";
      html += "</tr>";
      html += "<tr class='m-t-5 row_price_wrap_" + count + "' id=" + count + ">";
      html += "</tr>";
    }
    $('.price_wrap_parent tr:last').after(html);
  });
  $(document).on("click", ".removeprice", function() {
    var id = $(this).data("id");
    var f_price = $("input[name*='price']");
    $(".price_wrap_" + id).remove();
    $(".row_price_wrap_" + id).remove();
    for (var p = id; p <= f_price.length; p++) {
      var r = p - 1;
      $('#minus' + p).attr('data-id', r);
      $('#minus' + p).attr('id', 'minus' + r);
      $("#size" + p).attr('id', 'size' + r);
      $("#price" + p).attr('id', 'price' + r);
      $("#dishqty" + p).attr('id', 'dishqty' + r);
      $(".price_wrap_" + p).attr('id', r);
      $(".row_price_wrap_" + p).attr('id', r);
      $(".price_wrap_" + p).attr('class', 'price_wrap_' + r);
      $(".row_price_wrap_" + p).attr('class', 'row_price_wrap_' + r);
    }
  });
  var website_date_picker_format = "yy-mm-dd";
  if ($("#website_date_picker_format").exists()) {
    website_date_picker_format = $("#website_date_picker_format").val();
  }
  dump(website_date_picker_format);
  jQuery(".j_date").datepicker({
    dateFormat: website_date_picker_format,
    altFormat: "yy-mm-dd",
    changeMonth: true,
    changeYear: true,
    yearRange: "-10:+10",
    prevText: js_lang.datep_1,
    nextText: js_lang.datep_2,
    currentText: js_lang.datep_3,
    monthNames: [js_lang.January, js_lang.February, js_lang.March, js_lang.April, js_lang.May, js_lang.June,
    js_lang.July, js_lang.August, js_lang.September, js_lang.October, js_lang.November, js_lang.December
    ],
    monthNamesShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
    js_lang.Jul, js_lang.Aug, js_lang.Sep, js_lang.Oct, js_lang.Nov, js_lang.Dec
    ],
    dayNames: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
    dayNamesShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
    dayNamesMin: [js_lang.Su, js_lang.Mo, js_lang.Tu, js_lang.We, js_lang.Th, js_lang.Fr, js_lang.Sa],
    isRTL: false,
    onSelect: function(element, object) {
      var original_id = $(this).data("id");
      dump(original_id);
      var altFormat = $(this).datepicker('option', 'altFormat');
      var currentDate = $(this).datepicker('getDate');
      var formatedDate = $.datepicker.formatDate(altFormat, currentDate);
      dump(formatedDate);
      $("#" + original_id).val(formatedDate);
    }
  });
  var show_period = false;
  if ($("#website_time_picker_format").exists()) {
    if ($("#website_time_picker_format").val() == "12") {
      show_period = true;
    }
  }
  dump(show_period);
  jQuery('.timepick').timepicker({
    showPeriod: show_period,
    hourText: js_lang.Hour,
    minuteText: js_lang.Minute,
    amPmText: [js_lang.AM, js_lang.PM]
  });
  $(".sortable_ul").sortable({
    update: function(event, ui) {
      //sort_list( $(this) );
    },
    change: function(event, ui) {
      ////////console.debug('d2');
    }
  });
  $(document).on("click", ".view-map", function() {
    if (useMapbox()) {
      var lat = $("#merchant_latitude").val();
      var lng = $("#merchant_longtitude").val();
      mapbox_init_map(lat, lng)
    } else {
      load_map();
    }
  });
  $(document).on("click", ".remove-merchant-logo", function() {
    var a = confirm(js_lang.trans_4);
    if (a) {
      remove_logo();
    }
  });
  $(document).on("click", ".remove-merchant-bg", function() {
    var a = confirm(js_lang.trans_4);
    if (a) {
      remove_merchant_bg();
    }
  });

  $(document).on("click", ".view-receipt", function()
  {
    var params = "action=viewReceipt&tbl=viewReceipt&id=" + $(this).data("id") + "&backend=true" + "&currentController=" + $("#currentController").val();
    open_fancy_box(params);
  });

  $(document).on("click", ".print_element", function() {
    $('.receipt-main-wrap').printElement();
  });
  $(document).on("click", ".edit-order", function() {
    var params = "action=editOrder&tbl=viewReceipt&id=" + $(this).data("id") + "&currentController=" + $("#currentController").val();
    open_fancy_box(params);
  });
  $(".export_btn").click(function() {
    var params = "action=export&rpt=" + $(this).attr("rel") + "&tbl=export" + addValidationRequest();
    window.open(ajax_url + "?" + params);
  });
  $(document).on("click", ".edit-payment", function() {
    var params = "action=editPayment&tbl=editPayment&id=" + $(this).data("id");
    open_fancy_box(params);
  });

  $(document).on("click", ".edit-merchant-status", function()
  {
    var params = "action=editMerchantStatus&tbl=editMerchantStatus&id=" + $(this).data("id");
    open_fancy_box(params);
  });

  /*if ($('.is_ready').is(':visible')) {
    get_merchant_status();
  }
  $('.is_ready').on('ifChecked', function(event) {
    merchant_set_ready(2);
  });
  $('.is_ready').on('ifUnchecked', function(event) {
    merchant_set_ready(1);
  });*/
  $('#is_ready').click(function()
  {
   if (!$(this).is(':checked'))
   {
    merchant_set_ready(1);
  }
  else
  {
   merchant_set_ready(2);
 }
});

  $(".sortable-jquery").sortable();
  $(document).on("click", ".mt-fp-link", function() {
    $(".mt-frm").slideDown();
    $(".forms").slideUp();
    $(".mt-frm-activation").hide();
  });
  $(document).on("click", ".mt-login-link", function() {
    //////console.debug('d2');
    $(".forms").show();
    $(".mt-frm").hide();
    $(".mt-frm-activation").hide();
  });
  if ($("#alert_off").val() == "") {
    ////console.debug("alert_off");
    $("#jquery_jplayer_1").jPlayer({
      ready: function() {
        $(this).jPlayer("setMedia", {
          mp3: sites_url + "/assets/sound/notify.mp3"
        });
      },
      swfPath: sites_url + "/assets/vendor/jQuery.jPlayer.2.6.0/",
      supplied: "m4a,mp3"
    });
  }
  //if ( $("#alert_off").val()=="" ){
    if ($("#currentController").val() == "merchant") {
      new_order_notify = setInterval(function() {
        get_new_order()
      }, 7000);
    }
  //}
  if ($("#booking_alert").exists()) {
    if ($("#booking_alert").val() == "") {
      new_order_notify = setInterval(function() {
        get_booking()
      }, 7000);
    }
  }
  $('.payment_option').on('ifChecked', function(event) {
    ////console.debug( $(this).val() );
  });
  $('.send_to').on('ifChecked', function(event) {
    if ($(this).val() == 3) {
      $(".custom_wrap_mobile").slideDown();
      $("#list_mobile_number").attr("data-validation", "required");
    } else {
      $(".custom_wrap_mobile").slideUp();
      $("#list_mobile_number").removeAttr("data-validation");
    }
  });
  if ($('#sms_alert_message').is(':visible')) {
    $('#sms_alert_message').restrictLength($('#maxlength'));
  }
  if ($('#merchant').is(':visible')) {
    ////console.debug('d2');
    get_sell_limit_status();
  }

  /*$(document).on("click", ".select_all", function()
  {
    $(".access").attr('checked', true);
  });*/

  $('.select_all').on('click',function(){
        if(this.checked){
            $('.access').each(function(){
                this.checked = false;
            });
        }else{
             $('.access').each(function(){
                this.checked = true;
            });
        }
    });
  $(document).on("click", ".unselect_all", function()
  {
    $(".access").attr('checked', false);
  });

  $(document).on("click", ".view_vouchers", function() {
    var id = $(this).data("id");
    var params = "action=voucherdetails&tbl=voucherdetails&id=" + $(this).data("id") + "&backend=true";
    open_fancy_box(params);
  });

  $(document).on("click", ".get-coordinates", function() {
    var address = $("#street").val() + " " + $("#city").val() + " " + $("#state").val();
    address += " " + $("#country_code").val()
    //console.debug(address);
    //var a=confirm("Is this address correct? \n"+address);
    var a = confirm(js_lang.trans_50 + "? \n" + address);
    if (a) {
      if (useMapbox()) {
        callAjax("geocode", "address=" + address);
      } else {
        geocode_address(address);
        alert(js_lang.trans_49);
      }
    }
  });
}); /* END DOCUMENT*/
function debug(t) {
  //console.debug(t);
}

function get_new_order() {
  var params = "action=getNewOrder";
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        if ($(".merchant-dashboard").exists()) {
          table_reload();
        }
        if ($('.uk-notify').is(':visible')) {} else {
          if ($("#alert_off").val() == "") {
            $("#jquery_jplayer_1").jPlayer("play");
          } else {}
          $.UIkit.notify({
            message: data.msg + " " + js_lang.NewOrderStatsMsg + data.details
          });
        }
      }
    },
    error: function() {}
  });
}

function get_sell_limit_status() {
  var params = "action=getLimitSellStatus&currentController=merchant";
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 2) {
        $.UIkit.notify({
          message: data.msg,
          pos: 'bottom-right',
          status: 'danger',
          timeout: 8500,
        });
      }
    },
    error: function() {}
  });
}
var epp_table;
var epp_table2;
var epp_table3;

function load_map() {
  if ($("#merchant_latitude").val() == "" && $("#merchant_longtitude").val() == "") {
    $("#google_map_wrap").hide();
  } else {
    $("#google_map_wrap").show();
    locations = [
    [$("#restaurant_name").val(), $("#merchant_latitude").val(), $("#merchant_longtitude").val(), 16]
    ];
    initializeMarker(locations);
  }
}

function table() {
  if ($(".selected_transaction_query").exists()) {
    var query = $("#query").val();
    switch (query) {
      case "last30":
      $(".last30").addClass("uk-button-success");
      break;
      case "last15":
      $(".last15").addClass("uk-button-success");
      break;
      case "month":
      var query_date = "selected-" + $("#query_date").val();
      $("." + query_date).addClass("uk-button-success");
      break;
      case "all":
      $(".all").addClass("uk-button-success");
      break;
    }
  }
  var action = $("#action").val();
  var server_side = false;
  if (action == "merchantList" || action == "customerList") {
    server_side = true;
  }
  if ($("#server_side").exists()) {
    if ($("#server_side").val() == 1) {
      server_side = true;
    }
  }
  var sort_by = 'desc';
  switch ($("#action").val()) {
    case "CountryList":
    sort_by = 'asc';
    break;
    default:
    break;
  }
  var params = $("#frm_table_list").serialize();
  params += "&currentController=" + $("#currentController").val();
  params += addValidationRequest();
  epp_table = $('#table_list').dataTable({
    "iDisplayLength": 10,
    "bProcessing": true,
    "bServerSide": false,
    //"bServerSide": server_side,
    "sAjaxSource": ajax_url + "?" + params,
    "aaSorting": false,
    "oLanguage": {
      "sProcessing": "<p>Processing.. <i class=\"fa fa-spinner fa-spin\"></i></p>"
    },
    "oLanguage": {
      "sEmptyTable": js_lang.tablet_1,
      "sInfo": js_lang.tablet_2,
      "sInfoEmpty": js_lang.tablet_3,
      "sInfoFiltered": js_lang.tablet_4,
      "sInfoPostFix": "",
      "sInfoThousands": ",",
      "sLengthMenu": js_lang.tablet_5,
      "sLoadingRecords": js_lang.tablet_6,
      "sProcessing": js_lang.tablet_7,
      "sSearch": js_lang.tablet_8,
      "sZeroRecords": js_lang.tablet_9,
      "oPaginate": {
        "sFirst": js_lang.tablet_10,
        "sLast": js_lang.tablet_11,
        "sNext": js_lang.tablet_12,
        "sPrevious": js_lang.tablet_13
      },
      "oAria": {
        "sSortAscending": js_lang.tablet_14,
        "sSortDescending": js_lang.tablet_15
      }
    },
    "fnInitComplete": function(oSettings, json) {
      var action = $("#action").val();
      if (action == "merchantCommissionDetails") {
        $(".merchant_name").html(json.merchant_name);
        $(".total_commission").html(json.total_commission);
      }
      if (action == "merchantStatement") {
        $(".total_amount").html(json.total_amount);
        if ($("#payment_type").val() == 2) {
          $(".cash_tr").show();
          $(".total_payable").html(json.total_payable);
        }
      }
      if (action == "merchantCommission") {
        $(".total_commission").html(json.total_commission);
      }
    }
  });
}

function table2() {
  var params = $("#frm_table_list2").serialize();
  if (!empty(current_panel)) {
    params += "&current_panel=" + current_panel;
  }
  params += addValidationRequest();
  epp_table2 = $('#table_list2').dataTable({
    "bProcessing": true,
    "bServerSide": false,
    "sAjaxSource": ajax_url + "?" + params,
    "aaSorting": [
    [0, "desc"]
    ],
    "oLanguage": {
      "sProcessing": "<p>Processing.. <i class=\"fa fa-spinner fa-spin\"></i></p>"
    },
    "oLanguage": {
      "sEmptyTable": js_lang.tablet_1,
      "sInfo": js_lang.tablet_2,
      "sInfoEmpty": js_lang.tablet_3,
      "sInfoFiltered": js_lang.tablet_4,
      "sInfoPostFix": "",
      "sInfoThousands": ",",
      "sLengthMenu": js_lang.tablet_5,
      "sLoadingRecords": js_lang.tablet_6,
      "sProcessing": js_lang.tablet_7,
      "sSearch": js_lang.tablet_8,
      "sZeroRecords": js_lang.tablet_9,
      "oPaginate": {
        "sFirst": js_lang.tablet_10,
        "sLast": js_lang.tablet_11,
        "sNext": js_lang.tablet_12,
        "sPrevious": js_lang.tablet_13
      },
      "oAria": {
        "sSortAscending": js_lang.tablet_14,
        "sSortDescending": js_lang.tablet_15
      }
    }
  });
}

function table3() {
  var params = $("#frm_table_list3").serialize();
  params += addValidationRequest();
  epp_table3 = $('#table_list3').dataTable({
    "bProcessing": true,
    "bServerSide": false,
    "sAjaxSource": ajax_url + "?" + params,
    "aaSorting": [
    [0, "desc"]
    ],
    "oLanguage": {
      "sProcessing": "<p>Processing.. <i class=\"fa fa-spinner fa-spin\"></i></p>"
    },
    "oLanguage": {
      "sEmptyTable": js_lang.tablet_1,
      "sInfo": js_lang.tablet_2,
      "sInfoEmpty": js_lang.tablet_3,
      "sInfoFiltered": js_lang.tablet_4,
      "sInfoPostFix": "",
      "sInfoThousands": ",",
      "sLengthMenu": js_lang.tablet_5,
      "sLoadingRecords": js_lang.tablet_6,
      "sProcessing": js_lang.tablet_7,
      "sSearch": js_lang.tablet_8,
      "sZeroRecords": js_lang.tablet_9,
      "oPaginate": {
        "sFirst": js_lang.tablet_10,
        "sLast": js_lang.tablet_11,
        "sNext": js_lang.tablet_12,
        "sPrevious": js_lang.tablet_13
      },
      "oAria": {
        "sSortAscending": js_lang.tablet_14,
        "sSortDescending": js_lang.tablet_15
      }
    }
  });
}

function table_reload() {
  epp_table.fnReloadAjax();
}

function sales_summary_reload() {
  var params = $("#frm_table_list").serialize();
  params += addValidationRequest();
  console.debug(params);
  /*epp_table = $('#table_list').dataTable({
       "bProcessing": true,
       "bServerSide": false,
       "sAjaxSource": ajax_url+"?"+params,
       "aaSorting": [[ 0, "desc" ]]
     });   */
     epp_table.fnReloadAjax(ajax_url + "?" + params);
   }

   function row_delete(id, tbl, object) {
    var form_id = $("form").attr("id");
    rm_notices();
    busy(true);
    var params = "action=rowDelete&tbl=" + tbl + "&row_id=" + id + "&whereid=" + $("#whereid").val() + "&yii_session_token=" + yii_session_token;
  //params += '&current_panel=' + current_panel;
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        uk_msg_sucess(data.msg);
        tr = object.closest("tr");
        tr.fadeOut("slow");
        table_reload();
      } else {
        uk_msg_warning(data.msg); // New code
      }
    },
    error: function() {
      busy(false);
      uk_msg_warning('error in record . . .'); // New code
    }
  });
}

function photo(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"img-responsive img-thumbnail\" width=\"200px\">";
  img += "<input type=\"hidden\" name=\"photo\" value=\"" + data.details.file + "\" >";
  img += "<hr style=\"margin-top:4px;margin-bottom:4px\">";
  img += "<a style=\"border-color: #ff00006e;\" class=\"btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success\" href=\"javascript:rm_preview();\">" + js_lang.removeFeatureImage + "</a>";
  $(".image_preview").html(img);
}

function foodtype_icon(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" id=\"logo-small\">";
  img += "<input type=\"hidden\" name=\"foodtype_icon\" value=\"" + data.details.file + "\" >";
  img += "<br/>";
  img += "<a href=\"javascript:rm_preview();\">" + js_lang.removeFeatureImage + "</a>";
  $(".image_preview").html(img);
}

function featured_image(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" id=\"logo-small\">";
  img += "<input type=\"hidden\" name=\"featured_image\" value=\"" + data.details.file + "\" >";
  img += "<br/>";
  img += "<a href=\"javascript:rm_preview();\">" + js_lang.removeFeatureImage + "</a>";
  $(".image_preview").html(img);
}

function spicydish(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" id=\"logo-small\">";
  img += "<input type=\"hidden\" name=\"spicydish\" value=\"" + data.details.file + "\" >";
  img += "<br/>";
  img += "<a href=\"javascript:rm_preview();\">" + js_lang.removeFeatureImage + "</a>";
  $(".image_preview").html(img);
}

//Settings start
function website_logo(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" id=\"logo-small\">";
  img += "<input type=\"hidden\" name=\"photo\" value=\"" + data.details.file + "\" >";
  img += "<br/>";
  img += "<a href=\"javascript:rm_website_logo_preview();\">" + js_lang.removeFeatureImage + "</a>";
  $(".website_logo_preview").html(img);
}

function mobile_logo(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" id=\"logo-small\">";
  img += "<input type=\"hidden\" name=\"mobilelogo\" value=\"" + data.details.file + "\" >";
  img += "<br/>";
  img += "<a href=\"javascript:rm_mobile_preview();\">" + js_lang.removeFeatureImage + "</a>";
  $(".mobile_logo_preview").html(img);
}

function website_receipt_logo(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" id=\"logo-small\">";
  img += "<input type=\"hidden\" name=\"website_receipt_logo\" value=\"" + data.details.file + "\" >";
  img += "<br/>";
  img += "<a href=\"javascript:rm_website_receipt_logo_preview();\">" + js_lang.removeFeatureImage + "</a>";
  $(".website_receipt_logo_preview").html(img);
}

//End Settings

function photo2(data) {
  var img = '';
  $(".preview2").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"img-responsive img-thumbnail\" >";
  img += "<input type=\"hidden\" name=\"photo2\" value=\"" + data.details.file + "\" >";
  img += "<p><a href=\"javascript:rm_preview2();\">" + js_lang.removeFeatureImage + "</a></p>";
  $(".image_preview2").html(img);
  $(".image_preview2").show();
}

function files(data) {
  var img = '';
  $(".preview2").show();
  img += "<p>" + data.details.file + "</p>";
  img += "<input type=\"hidden\" name=\"language_file\" value=\"" + data.details.file + "\" >";
  img += "<p><a href=\"javascript:rm_preview();\">" + js_lang.removeFiles + "</a></p>";
  $(".image_preview").html(img);
  $(".image_preview").show();
}

function attach_file_path(data) {
  var img = '';
  $(".preview").show();
  img += "<p>" + data.details.file + "</p>";
  img += "<input type=\"hidden\" name=\"attach_file_path\" value=\"" + data.details.file + "\" >";
  img += "<p><a href=\"javascript:rm_preview();\">" + js_lang.removeFiles + "</a></p>";
  $(".image_preview").html(img);
  $(".image_preview").show();
}

function rm_preview() {
  $(".image_preview").html('');
}

//Settings start
function rm_website_logo_preview()
{
  $(".website_logo_preview").html('');
}

function rm_mobile_logo_preview()
{
  $(".mobile_logo_preview").html('');
}

function rm_website_receipt_logo_preview()
{
  $(".website_receipt_logo_preview").html('');
}
//End Settings

function rm_preview2() {
  $(".image_preview2").html('');
}

function remove_logo() {
  var params = "action=removeLogo";
  params += addValidationRequest();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        if (data.code == 1) {
          uk_msg_sucess(data.msg);
          $(".image_preview").hide();
          $(".image_preview input").val('');
        }
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function remove_merchant_bg() {
  var params = "action=removeMerchantBg";
  params += addValidationRequest();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        if (data.code == 1) {
          $(".image_preview2").hide();
          $('input[name="photo2"]').remove();
        }
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      busy(false);
    }
  });
}
// Add below function new
/*function uk_msg(msg) {
    $.UIkit.notify({
        message: msg,
        timeout: 1500,
    });
}

function uk_msg_sucess(msg) {
    $.UIkit.notify({
        message: msg,
        timeout: 1500,
        status: 'success'
    });
  }*/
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
  }
/*=============================================================
START GOOGLE MAP MARKER
=============================================================*/
function initializeMarker(locations) {
  window.map = new google.maps.Map(document.getElementById('google_map_wrap'), {
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    scrollwheel: false
    //styles: [ {stylers: [ { "saturation":-100 }, { "lightness": 0 }, { "gamma": 0.5 }]}]
  });
  var infowindow = new google.maps.InfoWindow();
  var bounds = new google.maps.LatLngBounds();
  for (i = 0; i < locations.length; i++) {
    marker = new google.maps.Marker({
      position: new google.maps.LatLng(locations[i][1], locations[i][2]),
      map: map
      //icon: hl_template_url + '/images/google_mapicon.png'
    });
    bounds.extend(marker.position);
    google.maps.event.addListener(marker, 'click', (function(marker, i) {
      return function() {
        infowindow.setContent(locations[i][0]);
        infowindow.open(map, marker);
      }
    })(marker, i));
  }
  map.fitBounds(bounds);
  var listener = google.maps.event.addListener(map, "idle", function() {
    map.setZoom(18); /*16*/
    google.maps.event.removeListener(listener);
  });
}
/*=============================================================
END GOOGLE MAP MARKER
=============================================================*/
jQuery(document).ready(function()
{
  if ($('.chart').is(':visible'))
  {
    load_totalsales_chart();
    load_total_sales_chart_by_item();
  }
});

function load_totalsales_chart()
{
  $.jqplot.config.enablePlugins = true;
  var ajaxDataRenderer = function(url, plot, options)
  {
    var ret = null;
    $.ajax(
    {
      async: false,
      url: url,
      dataType: "json",
      success: function(data)
      {
        //alert(data);

        ret = data;
      }
    });
    return ret;
  };

  var jsonurl = ajax_url + "/?action=chartTotalSales&tbl=chart&currentController=" + $("#currentController").val();
  jsonurl += addValidationRequest();
  var plot1 = $.jqplot('total_sales_chart', jsonurl, {
    animate: true,
    title: js_lang.lastTotalSales,
    seriesDefaults: {
      renderer: $.jqplot.BarRenderer,
      pointLabels: {
        show: true
      },
      rendererOptions: {
        varyBarColor: true
      }
    },
    axesDefaults: {
      tickRenderer: $.jqplot.CanvasAxisTickRenderer,
      tickOptions: {
        angle: -30,
        fontSize: '10pt',
      }
    },
    grid: {
      drawGridLines: false,
      gridLineColor: '#cccccc',
      backgroundColor: "#eee",
      drawBorder: false,
      borderColor: '#999999',
      borderWidth: 1.0,
      shadow: false
    },
    axes: {
      xaxis: {
        renderer: $.jqplot.CategoryAxisRenderer,
         pad: 1.05,
        //ticks: ticks
      }
    },
    dataRenderer: ajaxDataRenderer,
    dataRendererOptions: {
      unusedOptionalUrl: jsonurl,
    }
  });
}

function load_total_sales_chart_by_item() {
  $.jqplot.config.enablePlugins = true;
  var ajaxDataRenderer = function(url, plot, options) {
    var ret = null;
    $.ajax({
      async: false,
      url: url,
      dataType: "json",
      success: function(data) {

        ret = data;
      }
    });
    return ret;
  };
  var jsonurl = ajax_url + "/?action=chartByItem&tbl=chart&currentController=" + $("#currentController").val();
  jsonurl += addValidationRequest();
  var plot2 = $.jqplot('total_sales_chart_by_item', jsonurl, {
    animate: true,
    title: js_lang.lastItemSales,
    seriesDefaults: {
      renderer: $.jqplot.BarRenderer,
      pointLabels: {
        show: true
      },
      rendererOptions: {
        varyBarColor: true
      }
    },
    axesDefaults: {
      tickRenderer: $.jqplot.CanvasAxisTickRenderer,
      tickOptions: {
        angle: -30,
        fontSize: '10pt',
      }
    },
    grid: {
      drawGridLines: false,
      gridLineColor: '#cccccc',
      backgroundColor: "#eee",
      drawBorder: false,
      borderColor: '#999999',
      borderWidth: 1.0,
      shadow: false
    },
    axes: {
      xaxis: {
        renderer: $.jqplot.CategoryAxisRenderer,
        //ticks: ticks
      }
    },
    dataRenderer: ajaxDataRenderer,
    dataRendererOptions: {
      unusedOptionalUrl: jsonurl,
    }
  });
}
function merchant_set_ready(status) {
  busy(true);
  var params = "action=merchantSetReady&status=" + status;
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      uk_msg(data.msg);
      if (data.code == 1) {
        $("#notice-merchant-stats").remove();
      } else {}
    },
    error: function() {
      busy(false);
    }
  });
}

function get_merchant_status() {
  busy(true);
  var params = "action=merchantStatus&currentController=" + $("#currentController").val();
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      dump(data.details);
      if (data.code == 1) {
        if (data.msg == 2) {
          $('.is_ready').prop('checked', true);
        } else {
          $('.is_ready').prop('checked', false);
          $('.notice-wrap').before("<div id=\"notice-merchant-stats\" class=\"uk-badge uk-badge-danger\">" + js_lang.trans_17 + "</div>");
        }
        $(".merchant-status").text(js_lang.Status + " " + data.details.display_status);
        if (data.details.status == "expired") {
          $(".merchant-status").addClass("uk-badge uk-badge-danger");
          $.UIkit.notify({
            message: js_lang.merchantStats,
            pos: 'bottom-right',
            status: 'danger',
            timeout: 8500,
          });
        } else if (data.details.status == "active") {
          $(".merchant-status").addClass("uk-badge uk-badge-success");
        } else {
          $(".merchant-status").addClass("uk-badge uk-badge-notification");
        }
        if (data.details.is_commission == 2) {
          $(".merchant-status").attr("href", "javascript:;");
        }
      } else {
        $('.is_ready').prop('checked', false);
      }
      $('.is_ready').iCheck('update');
    },
    error: function() {
      $('.is_ready').prop('checked', false);
      busy(false);
    }
  });
}
jQuery(document).ready(function()
{
  get_merchant_status();
  if ($('#frm-creditcard').is(':visible')) {
    loadCreditCardListMerchant();
  }
  $(document).on("click", ".cc-add", function() {
    $(".cc-add-wrap").slideToggle("fast");
  });
  jQuery.fn.exists = function() {
    return this.length > 0;
  }
  if ($("#payuForm").exists()) {
    if ($("#hash").val() == "") {} else {
      $(".uk-button").attr("disabled", true);
      $(".uk-button").css({
        'pointer-events': 'none'
      });
      $("#payuForm").submit();
    }
  }
  if ($("#payu_status").exists()) {
    $(".uk-button").attr("disabled", true);
    $(".uk-button").css({
      'pointer-events': 'none'
    });
  }
  if ($("#merchant").exists()) {
    getGoogleCordinateStatus();
  }
  if ($(".big-textarea").exists()) {
    $(".big-textarea").jqte();
  }
  $(document).on("click", ".add_new_holiday", function() {
    var t = '';
    t += '<div class="holiday_row">';
    t += '<input type="text" name="merchant_holiday[]" class="mdate form-control">'; // new code
    t += '<a href="javascript:;" class="remove_holiday"><i class="fa fa-minus-square"></i></a>';
    t += '</div>';
    $(".holiday_list").append(t);
    $('.mdate').bootstrapMaterialDatePicker({
      weekStart: 0,
      time: false,
      minDate: new Date()
    });
  });
  $(document).on("click", ".remove_holiday", function() {
    var t = $(this).parent();
    t.remove();
  });
  /*$( document ).on( "click", ".view-details", function() {
       var where=$(this).data("where");
       var mtid=$(this).data("id");
       var and=$(this).data("and");
       dump(where);
       dump(and);
       dump(mtid);
       var url=admin_url+"/merchantcommissiondetails/mtid/"+mtid;
       url+="/where/"+encodeURIComponent(where);
       url+="/and/"+encodeURIComponent(and);
       dump(url);
       window.location.replace(url);
     });   */
     $(document).on("change", "#sms_package_id", function() {
      var selected = $(this).val();
      getPackageInformation(selected);
    });
   }); /*END DOCU*/
function loadCreditCardListMerchant() {
  var htm = '';
  var params = "action=loadCreditCardListMerchant&merchant_id=" + $("#merchant_id").val();
  params += addValidationRequest();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        $.each(data.details, function(index, val) {
          $(".uk-list-cc li").remove();
          htm += '<li>';
          htm += '<div class="uk-grid">';
          htm += '<div class="uk-width-1-2">' + val.credit_card_number + '</div>';
          htm += '<div class="uk-width-1-2">&nbsp;<input class="icheck" type="radio" name="cc_id" class="cc_id" value="' + val.mt_id + '"></div>';
          htm += '</div>';
          htm += '</li>';
        });
        $(".uk-list-cc").append(htm);
        $(".cc-add-wrap").hide();
        $('.icheck').iCheck({
          checkboxClass: 'icheckbox_minimal',
          radioClass: 'iradio_flat'
        });
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function geocode_address(address) {
  $("#google_map_wrap").show();
  var geocoder;
  var map;
  geocoder = new google.maps.Geocoder();
  var mapOptions = {
    scrollwheel: false,
    zoom: 18,
    //center: latlng,
    mapTypeId: google.maps.MapTypeId.ROADMAP
  }
  map = new google.maps.Map(document.getElementById('google_map_wrap'), mapOptions);
  geocoder.geocode({
    'address': address
  }, function(results, status) {
    //dump(results);
    ////console.debug(status);
    /*//console.debug(results[0].geometry.location.k);
    //console.debug(results[0].geometry.location.B);*/
    if (status == google.maps.GeocoderStatus.OK) {
      var result_lat = results[0].geometry.location.lat();
      var result_lng = results[0].geometry.location.lng();
      $("#merchant_latitude").val(result_lat);
      $("#merchant_longtitude").val(result_lng);
      /*$("#merchant_latitude").val(results[0].geometry.location.k);
      if (typeof results[0].geometry.location.B === "undefined" || results[0].geometry.location.B ) {
         $("#merchant_longtitude").val(results[0].geometry.location.D);
      } else {
         $("#merchant_longtitude").val(results[0].geometry.location.B);
       }*/
       map.setCenter(results[0].geometry.location);
       var marker = new google.maps.Marker({
        map: map,
        position: results[0].geometry.location,
        draggable: true
      });
       google.maps.event.addListener(marker, 'drag', function(event) {
        $("#merchant_latitude").val(event.latLng.lat());
        $("#merchant_longtitude").val(event.latLng.lng());
      });
     } else {
      uk_msg(status);
    }
  });
}

function getGoogleCordinateStatus() {
  var params = "action=getGoogleCordinateStatus";
  params += addValidationRequest();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 2) {
        $.UIkit.notify({
          message: data.msg,
          pos: 'bottom-right',
          status: 'warning',
          timeout: 5000,
        });
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function dump(data) {
  console.debug(data);
}

function get_booking() {
  var params = "action=getNewBooking";
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        if ($('.uk-notify').is(':visible')) {} else {
          if ($("#alert_off").val() == "") {
            $("#jquery_jplayer_1").jPlayer("play");
          }
          $.UIkit.notify({
            //message : data.msg+" "+js_lang.trans_34
            message: data.msg
          });
        }
      }
    },
    error: function() {}
  });
}
//add code below
function gallery(data) {
  var img = '';
  $(".preview").show();
  img += '<li>';
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"" + data.details.id + " uk-thumbnail uk-thumbnail-mini\" >";
  img += "<input type=\"hidden\" name=\"photo[]\" value=\"" + data.details.file + "\" class=\"" + data.details.id + "\" >";
  img += "<p class=\"" + data.details.id + "\"><a href=\"javascript:rm_gallery('" + data.details.id + "');\">" + js_lang.removeFeatureImage + "</a></p>";
  img += '</li>';
  $(".image_preview").append(img);
}

function rm_gallery(id) {
  $("." + id).remove();
}

function initDate() {
  jQuery(".j_date").datepicker({
    dateFormat: 'yy-mm-dd',
    changeMonth: true,
    changeYear: true,
    yearRange: "-10:+10",
    prevText: js_lang.datep_1,
    nextText: js_lang.datep_2,
    currentText: js_lang.datep_3,
    monthNames: [js_lang.January, js_lang.February, js_lang.March, js_lang.April, js_lang.May, js_lang.June,
    js_lang.July, js_lang.August, js_lang.September, js_lang.October, js_lang.November, js_lang.December
    ],
    monthNamesShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
    js_lang.Jul, js_lang.Aug, js_lang.Sep, js_lang.Oct, js_lang.Nov, js_lang.Dec
    ],
    dayNames: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
    dayNamesShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
    dayNamesMin: [js_lang.Su, js_lang.Mo, js_lang.Tu, js_lang.We, js_lang.Th, js_lang.Fr, js_lang.Sa],
    isRTL: false
  });
}

function getPackageInformation(package_id) {
  busy(true);
  var params = "action=getPackageInformation&package_id=" + package_id;
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        $("#sms_limit").val(data.details);
      } else if (data.code == 3) {
        $("#sms_limit").val('');
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      busy(false);
    }
  });
}
jQuery(document).ready(function() {
  if ($(".commission_total_1").exists()) {
    getCommissionTotal();
  }
  if ($(".merchant_total_balance").exists()) {
    getMerchantBalance();
  }
  $(document).on("click", ".remove_notice", function() {
    busy(true);
    var params = "action=removeNotice";
    params += addValidationRequest();
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
        if (data.code == 1) {
          $(".merchant_notice").remove();
        }
      },
      error: function() {
        busy(false);
      }
    });
  });
  $(document).on("click", ".li-click", function() {
    $(".li-click").removeClass("active");
    $(this).addClass("active");
    $("#payment_type").val($(this).data("id"));
    dump($(this).data("id"));
    if ($(this).data("id") == "single") {
      $("#amount").attr("data-validation", "required");
    } else {
      $("#amount").removeAttr("data-validation");
    }
  });
  $(document).on("click", ".li-click2", function() {
    $(".li-click2").removeClass("active");
    $(this).addClass("active");
    $("#payment_method").val($(this).data("id"));
    $("#minimum_amount").val($(this).data("minimum"));
    if ($(this).data("id") == "paypal") {
      $(".paypal-account-wrap").slideDown();
      $("#account").attr("data-validation", "required");
      $("#account_confirm").attr("data-validation", "required");
      $(".bank-info-wrap").slideUp();
      bankRequired(false);
    } else {
      $(".paypal-account-wrap").slideUp();
      $("#account").removeAttr("data-validation");
      $("#account_confirm").removeAttr("data-validation");
      $(".bank-info-wrap").slideDown();
      bankRequired(true);
    }
  });
  $(document).on("click", ".togle-withdrawal", function() {
    $(".withdrawal-info").slideToggle();
  });
  $(document).on("click", ".payout_action", function() {
    var status = $(this).data("status");
    var withdrawal_id = $(this).data("id");
    var ans = confirm(js_lang.trans_18);
    if (ans) {
      payoutChangeStatus(status, withdrawal_id);
    }
  });
  if ($("#w-list").exists()) {
    var selected = $("#w-list").val();
    $(".w-list." + selected).addClass("uk-button-primary");
  }
  if ($("#wd_payout_alert").exists()) {
    var wd_payout_alert = $("#wd_payout_alert").val();
    if (wd_payout_alert == "2") {
      new_order_notify = setInterval(function() {
        wdPayoutNotification()
      }, 7000);
    }
  }
  $(document).on("click", ".test-email", function()
  {
    var params = "action=testEmail&backend=true" + "&currentController=" + $("#currentController").val() + "&tbl=testEmail";
    open_fancy_box(params);
  });

   $(document).on("click", ".view-bank-info", function() {
    var withdrawal_id = $(this).data("id");
    var params = "action=viewBankInfo&backend=true" + "&currentController=" + $("#currentController").val() + "&tbl=bankinfo&id=" + withdrawal_id;
    open_fancy_box(params);
  });
   $(document).on("click", ".close-receipt", function() {
    close_fb();
  });
   if ($(".mobile_inputs").exists()) {
    $(".mobile_inputs").intlTelInput({
      autoPlaceholder: false,
      defaultCountry: $("#country_code").val(),
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: false,
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  }
}); /*end docu*/
function getCommissionTotal() {
  $(".commission_loader").html('<i class="fa fa-spinner fa-spin"></i>');
  var params = "action=getCommissionTotal";
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      $(".commission_loader").html('');
      $(".commission_total_3").html(data.details.total_com);
      $(".commission_total_2").html(data.details.total_today);
      $(".commission_total_1").html(data.details.total_last);
    },
    error: function() {
      $(".commission_loader").html('error');
    }
  });
}

function getMerchantBalance() {
  $(".commission_loader").html('<i class="fa fa-spinner fa-spin"></i>');
  var params = "action=getMerchantBalance";
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      $(".commission_loader").html('');
      $(".merchant_total_balance").html(data.details);
    },
    error: function() {
      $(".commission_loader").html('error');
    }
  });
}

function bankRequired(is_required) {
  if (is_required) {
    $("#account_name").attr("data-validation", "required");
    $("#bank_account_number").attr("data-validation", "required");
    $("#swift_code").attr("data-validation", "required");
    $("#bank_name").attr("data-validation", "required");
    $("#bank_country").attr("data-validation", "required");
  } else {
    $("#account_name").removeAttr("data-validation");
    $("#bank_account_number").removeAttr("data-validation");
    $("#swift_code").removeAttr("data-validation");
    $("#bank_name").removeAttr("data-validation");
    $("#bank_country").removeAttr("data-validation");
  }
}

function payoutChangeStatus(status, withdrawal_id) {
  var params = "action=payoutChangeStatus&status=" + status + "&withdrawal_id=" + withdrawal_id;
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        table_reload();
      } else {
        uk_msg_sucess(data.msg);
      }
    },
    error: function() {
      uk_msg("Error");
    }
  });
}
var ajaxwdPayoutNotification;

function wdPayoutNotification() {
  if (ajaxwdPayoutNotification) {
    ajaxwdPayoutNotification.abort();
  }
  var params = "action=wdPayoutNotification";
  params += addValidationRequest();
  ajaxwdPayoutNotification = $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        uk_msg(data.msg);
      }
    },
    error: function() {}
  });
}

/*function spicydish(data) {
  var img = '';
  $(".preview_spicydish").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" >";
  img += "<input type=\"hidden\" name=\"spicydish\" value=\"" + data.details.file + "\" >";
  img += "<p><a href=\"javascript:rm_spicydish_preview();\">" + js_lang.removeFeatureImage + "</a></p>";
  $(".image_preview_spicydish").html(img);
}

function rm_spicydish_preview() {
  $(".image_preview_spicydish").html('');
}*/
/** two flavors options */
jQuery(document).ready(function() {
  $(document).on("click", ".two_flavors", function() {
    var value = $(".two_flavors:checked").val();
    dump(value);
    show_hide_flavors(value);
  });
  if ($(".two_flavors").exists()) {
    var value = $(".two_flavors:checked").val();
    show_hide_flavors(value);
  }
  $(document).on("change", ".two_flavors_position", function() {
    var value = $(this).val();
    dump(value);
    var data_id = $(this).data("id");
    dump(data_id);
    if (value == "right" || value == "left") {
      $("#multi_option_" + data_id).val("one");
    }
  });
  $(document).on("change", ".multi_option", function() {
    var data_id = $(this).data("id");
    dump(data_id);
    var value = $(this).val();
    dump(value);
    if ($("#two_flavors_position_" + data_id).is(':visible')) {
      var value2 = $("#two_flavors_position_" + data_id).val();
      dump(value2);
      if (value2 == "right" || value2 == "left") {
        if (value == "multiple" || value == "custom") {
          $(this).val("one");
          $("#multi_option_value_" + data_id).hide();
        }
      }
    }
  });
  $(document).on("click", ".test-sms", function() {
    var params = "action=testSms&backend=true" + "&currentController=" + $("#currentController").val() + "&tbl=backend";
    open_fancy_box(params);
  });
}); /*end docu*/
function show_hide_flavors(value) {
  if (value == 2) {
    $(".two_flavors_position").show();
  } else {
    $(".two_flavors_position").hide();
  }
}
$.validate({
  language: jsLanguageValidator,
  form: '#forms-normal',
  onError: function() {},
  onSuccess: function() {
    return true;
  }
});
/*START version 2.1.1*/
jQuery(document).ready(function() {
  /*$(document).on("click", ".admin-select-access", function() {
    $('.admin-acess').iCheck('check');
  });
  $(document).on("click", ".admin-unselect-access", function() {
    $('.admin-acess').iCheck('uncheck');
  });*/

     $(document).on("click", ".voucher-details", function() {
      var params = "action=viewVoucherDetails&backend=true" + "&currentController=" + $("#currentController").val() + "&voucher_name=" + encodeURIComponent($(this).data("id")) + "&tbl=viewVoucherDetails";
      open_fancy_box(params);
    });
   }); /*end class*/

jQuery(document).ready(function() {
  if ($(".j_date_normal").exists()) {
    jQuery(".j_date_normal").datepicker({
      dateFormat: 'yy-mm-dd',
      altFormat: "yy-mm-dd",
      changeMonth: true,
      changeYear: true,
      minDate: 0,
      prevText: js_lang.datep_1,
      nextText: js_lang.datep_2,
      currentText: js_lang.datep_3,
      monthNames: [js_lang.January, js_lang.February, js_lang.March, js_lang.April, js_lang.May, js_lang.June,
      js_lang.July, js_lang.August, js_lang.September, js_lang.October, js_lang.November, js_lang.December
      ],
      monthNamesShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      js_lang.Jul, js_lang.Aug, js_lang.Sep, js_lang.Oct, js_lang.Nov, js_lang.Dec
      ],
      dayNames: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
      dayNamesShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
      dayNamesMin: [js_lang.Su, js_lang.Mo, js_lang.Tu, js_lang.We, js_lang.Th, js_lang.Fr, js_lang.Sa],
      isRTL: false
    });
  }
  if ($("#disabled_voucher_code").exists()) {
    $(document).on("click", "#voucher_name", function() {
      $(this).blur();
    });
  }
});
/*END version 2.1.1*/
/*START version 2.4*/
jQuery(document).ready(function() {
  $(document).on("click", ".not_available", function() {
    busy(true);
    var params = "action=UpdateItemAvailable&item_id=" + $(this).val() + "&checked=" + $(this.checked).length;
    params += addValidationRequest();
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
        if (data.code == 1) {
          uk_msg_sucess(data.msg);
        } else {
          uk_msg(data.msg);
        }
      },
      error: function() {
        busy(false);
      }
    });
  });
});
$.validate({
  language: jsLanguageValidator,
  form: '#forms2',
  onError: function() {},
  onSuccess: function() {
    form_submit('forms2');
    return false;
  }
});
/*END version 2.4*/
/** START ADDED CODE VERSION 2.5*/
jQuery(document).ready(function() {
  $(document).on("click", ".view-order-history", function() {
    var params = "action=viewOrderHistory&tbl=viewReceipt&id=" + $(this).data("id") + "&backend=true" + "&currentController=" + $("#currentController").val();
    open_fancy_box(params);
  });
  /*if ( $("#foodgallery").exists()){
      createUploader('foodgallery','foodGallery');
    }*/
  }); /*ready*/
//use code below
function foodGallery(data) {
  var img = '';
  $(".preview").show();
  img += '<li>';
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"" + data.details.id + " uk-thumbnail uk-thumbnail-mini\" >";
  img += "<input type=\"hidden\" name=\"gallery_photo[]\" value=\"" + data.details.file + "\" class=\"" + data.details.id + "\" >";
  img += "<p class=\"" + data.details.id + "\"><a href=\"javascript:rm_foodGallery('" + data.details.id + "');\">" + js_lang.removeFeatureImage + "</a></p>";
  img += '</li>';
  $(".foodgallery_preview").append(img);
}
//use code below
function rm_foodGallery(id) {
  $("." + id).remove();
}

function attach_files(id) {
  $("." + id).remove();
}
/** END ADDED CODE VERSION 2.5*/
/* ADDED CODE VERSION 3.0 */
jQuery(document).ready(function() {
  /*if ( $("#mobilelogo").exists() ) {
     createUploader('mobilelogo','mobileLogo');
   }*/
   $('.website_enabled_mobile_verification').on('ifChecked', function(event) {
    $('.theme_enabled_email_verification').iCheck('uncheck');
  });
   $('.theme_enabled_email_verification').on('ifChecked', function(event) {
    $('.website_enabled_mobile_verification').iCheck('uncheck');
  });
 }); /*end doc*/
function mobileLogo(data) {
  var img = '';
  img += "<img id=\"logo-small\" src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail\" >";
  img += "<input type=\"hidden\" name=\"mobilelogo\" value=\"" + data.details.file + "\" >";
  img += "<p><a href=\"javascript:rmMobileLogo();\">" + js_lang.removeFeatureImage + "</a></p>";
  $(".MobileLogoPreview").html(img);
}

function rmMobileLogo() {
  $(".MobileLogoPreview").html('');
}
/* END ADDED CODE VERSION 3.0 */
jQuery(document).ready(function() {
  $(document).on("click", ".show-cc-details", function() {
    var id = $(this).data("id");
    var params = "action=showCCDetails&tbl=showCCDetails&backend=true" + "&currentController=" + $("#currentController").val() + "&id=" + id;
    open_fancy_box(params);
  });
}); /*END DOCU*/
var admin_neworder;
jQuery(document).ready(function() {
  if ($("#currentController").val() == "admin") {
    if (order_notification != 1) {
      new_order_notify = setInterval(function() {
        getAdminNewOrder()
      }, 7000);
      $("#jquery_jplayer_1").jPlayer({
        ready: function() {
          $(this).jPlayer("setMedia", {
            mp3: sites_url + "/assets/sound/notify.mp3"
          });
        },
        swfPath: sites_url + "/assets/vendor/jQuery.jPlayer.2.6.0/",
        supplied: "m4a,mp3"
      });
    }
  }
  if ($(".min-order-table").exists()) {
    $(document).on("click", ".add-table-min-order-row", function() {
      var count = +$('#min-table >tbody >tr:last').attr('id') + 1;
      dump(count);
      var html = '';
      html+='<tr class="min-table-row-'+count+'">';
      html+='<td class="shipping-col-1">';
      html+='<input type="text" name="distance_from[]" id="distance_from" Placeholder="From" required="true" class="form-control"  onkeypress="validateFloatKeyPress(this,event)">';
      html+='</td>';

      html+='<th class="shipping-col-2"><span>To</span></th>';

      html+='<td class="shipping-col-3">';
      html+='<input type="text" name="distance_to[]" id="distance_to" Placeholder="To" required="true" class="form-control"  onkeypress="validateFloatKeyPress(this,event)">';
      html+='</td>';

      html+='<td class="shipping-col-4">';
      html+='<select name="shipping_units[]" id="shipping_units" required="true" class="select2 form-control" style="width:100%">';
        html+='<option value="">Select Unit</option>';
        html+='<option value="mi">Miles</option>';
        html+='<option value="km">Kilometers</option>';
      html+='</select>';
      html+='</td>';

      html+='<td class="shipping-col-5">';
      html+='<input type="text" name="min_order[]" id="min_order" Placeholder="Minimum Order" required="true" class="form-control"  onkeypress="validateFloatKeyPress(this,event)">';
      html+='</td>';

      html += '<td>';
      html += '<a href="javascript:;" class="min-order-table-remove" data-id="'+count+'"><i class="fa fa-times"></i></a>';
      html += '</td>';
      html+='</tr>';
      /*html += "<tr class=\"min-table-row-" + count + "\"  id=" + count + ">";
      html += "<td>";
      html += $(".shipping-col-1").html();
      html += "</td>";
      html += "<th>";
      html += $(".shipping-col-2").html();
      html += "</th>";
      html += "<td>";
      html += $(".shipping-col-3").html();
      html += "</td>";
      html += "<td>";
      html += $(".shipping-col-4").html();
      html += "</td>";
      html += "<td>";
      html += $(".shipping-col-5").html();
      html += "</td>";
      html += "<td>";
      html += "<a href=\"javascript:;\" class=\"min-order-table-remove\" data-id=\"" + count + "\"><i class=\"fa fa-times\"></i></a>";
      html += "</td>";
      html += "</tr>";*/
      $('.min-order-table tr:last').after(html);
      $(".select2").select2();
    });
    $(document).on("click", ".min-order-table-remove", function() {
      var id = $(this).data("id");
      dump(id);
      $(".min-table-row-" + id).remove();
    });
  }
}); /*END DOCU*/
$(document).on("click", ".combo_add_dynamic_row", function() {
  var count = +$('#combo-table >tbody >tr:last').attr('id') + 1;
  dump(count);
  var html = '';
  html += "<tr class=\"min-table-row-" + count + "\"  id=" + count + ">";
  html += "<td>";
  html += $(".shipping-col-1").html();
  html += "</td>";
  html += "<th>";
  //html += $(".shipping-col-2").html();
  html += "<input type='text' name='comboserveqty[]' id='comboserveqty" + count + "' class='comboserveqtycls uk-form-width-medium' onkeypress='combo_qty(" + count + ",event)' required='required'>";
  html += "</th>";
  html += "<td>";
  html += "<a href=\"javascript:;\" class=\"combo_remove_dynamic_row\" data-id=\"" + count + "\"><i class=\"fa fa-times\"></i></a>";
  html += "</td>";
  html += "</tr>";
  $('.min-order-table tr:last').after(html);
});
$(document).on("click", ".combo_remove_dynamic_row", function() {
  var id = $(this).data("id");
  dump(id);
  $(".min-table-row-" + id).remove();
});

function getAdminNewOrder() {
  var params = "action=getAdminNewOrder";
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        if ($(".admin-neworders").exists()) {
          epp_table3.fnReloadAjax();
        }
        if ($('.uk-notify').is(':visible')) {} else {
          if (order_notification_sounds != 1) {
            $("#jquery_jplayer_1").jPlayer("play");
          }
          $.UIkit.notify({
            message: data.msg + " " + js_lang.NewOrderStatsMsg + data.details
          });
        }
      }
    },
    error: function() {}
  });
}

function numberFormat(number, decimals, dec_point, thousands_sep) {
  number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
  var n = !isFinite(+number) ? 0 : +number,
  prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
  sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
  dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
  s = '',
  toFixedFix = function(n, prec) {
    var k = Math.pow(10, prec);
    return '' + (Math.round(n * k) / k).toFixed(prec);
  };
  // Fix for IE parseFloat(0.55).toFixed(0) = 0;
  s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
  if (s[0].length > 3) {
    s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
  }
  if ((s[1] || '').length < prec) {
    s[1] = s[1] || '';
    s[1] += new Array(prec - s[1].length + 1).join('0');
  }
  return s.join(dec);
}
var printing_window;
jQuery(document).ready(function() {
  $(document).on("keyup", ".food_price", function() {
    var merchant_tax = parseFloat($("#merchant_tax").val());
    var price = parseFloat($(this).val());
    var parent = $(this).parent().parent();
    var div = parent.find(".price_with_tax");
    var total_price = parseFloat(price) + (price * merchant_tax);
    dump(total_price);
    dump(div);
    div.html(numberFormat(total_price, price_decimal_place, price_decimal_separator, price_thousand_separator));
  });
  $(document).on("keyup", ".addon_price", function() {
    var price = parseFloat($(this).val());
    var merchant_tax = parseFloat($("#merchant_tax").val());
    var price = parseFloat($(this).val());
    var total_price = parseFloat(price) + (price * merchant_tax);
    $(".total_addon_with_tax").html(numberFormat(total_price, price_decimal_place, price_decimal_separator, price_thousand_separator));
  });
  $(document).on("click", ".print_thermal", function() {
    var id = $("#printing_order_id").val();
    var h = window.outerHeight / 1.5;
    var current_panel = $("#currentController").val();
    var receipt_width = 250;
    printing_window = popupwindow(sites_url + "/" + current_panel + "/print?id=" + id + "&backend=true", '', receipt_width, h);
    var isChrome = /Chrome/.test(navigator.userAgent) && /Google Inc/.test(navigator.vendor);
    if (isChrome) {
      printing_window.onload = function() {
        printing_window.print();
      }
    } else {
      printing_window.onload = function() {
        printing_window.print();
        printing_window.close();
      }
    }
  });
  $(document).on("click", ".template_actions", function() {
    var params = 'key=' + $(this).data("key") + "&label=" + encodeURIComponent($(this).data("label"));
    params += "&tag_email=" + $(this).data("tag_email");
    params += "&tag_sms=" + $(this).data("tag_sms");
    params += "&sms=" + $(this).data("sms");
    if (!empty($(this).data("push"))) {
      params += "&push=" + $(this).data("push");
    }
    if (!empty($(this).data("tag_push"))) {
      params += "&tag_push=" + $(this).data("tag_push");
    }
    params += "&email=" + $(this).data("email");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('template', params);
  });
  $(document).delegate("#template_lang_selection", "change", function() {
    if ($(this).val() != 0) {
      callAjax("loadETemplateByLang", "lang=" + $(this).val() + "&key=" + $("#key").val(), $("#template-submit"));
    }
  });
}); /*END DOCU*/
function popupwindow(url, title, w, h) {
  var y = window.outerHeight / 2 + window.screenY - (h / 2)
  var x = window.outerWidth / 2 + window.screenX - (w / 2)
  return window.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + y + ', left=' + x);
}

function openFancyboxWindow(action, params) {
  params += addValidationRequest();
  params += "&method=get";
  var URL = ajax_admin + "/" + action + "/?" + params;
  $.fancybox({
    maxWidth: 1000,
    closeBtn: false,
    autoSize: true,
    padding: 0,
    margin: 2,
    modal: false,
    type: 'ajax',
    href: URL,
    openEffect: 'elastic',
    closeEffect: 'elastic',
  });
}

function empty(data) {
  if (typeof data === "undefined" || data == null || data == "") {
    return true;
  }
  return false;
}
$.validate({
  language: jsLanguageValidator,
  form: '#newforms',
  onError: function() {},
  onSuccess: function() {
    var params = $("#newforms").serialize();
    callAjax($("#action").val(), params, $("#newforms button"));
    return false;
  }
});
var ajax_request;
//mycall
function callAjax(action, params, button) {
  //dump("MYCALL");
  //dump(action);
  //dump(params);
  //dump(button);
  if (!empty(button)) {
    button.css({
      'pointer-events': 'none'
    });
  }
  switch (action) {
    case "loadETemplateByLang":
    break;
    default:
    params += "&lang=" + lang;
    break;
  }
  params += addValidationRequest();
  ajax_request = $.ajax({
    url: ajax_admin + "/" + action,
    data: params,
    type: 'post',
    dataType: 'json',
    timeout: 7000,
    beforeSend: function() {
      dump("before=>");
      dump(ajax_request);
      if (ajax_request != null) {
        ajax_request.abort();
        busy(false);
        if (!empty(button)) {
          button.css({
            'pointer-events': 'auto'
          });
        }
      } else {
        busy(true);
      }
    },
    complete: function(data) {
      ajax_request = (function() {
        return;
      })();
      dump('Completed');
      dump(ajax_request);
      busy(false);
      if (!empty(button)) {
        button.css({
          'pointer-events': 'auto'
        });
      }
    },
    success: function(data) {
      dump(data);
      if (data.code == 1) {
        switch (action) {
          case "loadETemplateByLang":
          $("#email_subject").val(data.details.subject);
          $("#email_content").val(data.details.content);
          $("#sms_content").val(data.details.sms);
          $("#push_content").val(data.details.push);
          $("#push_title").val(data.details.push_title);
          break;
          case "loadCountryDetails":
          $(".location-list").html(data.details);
          $(".area-list").sortable({
            update: function(event, ui) {
              var ids = '';
              $.each($(this).find("li"), function() {
                ids += $(this).data("area_id") + ",";
              });
              callAjax("SortArea", "ids=" + ids);
            }
          });
          $(".state-ul").sortable({
            update: function(event, ui) {
              var ids = '';
              $.each($(this).find("li.state-li"), function() {
                ids += $(this).data("state_id") + ",";
              });
              callAjax("SortState", "ids=" + ids);
            }
          });
          break;
          case "SaveCity":
          case "DeleteCity":
          case "SaveState":
          case "DeleteState":
          case "SaveArea":
          case "DeleteArea":
          close_fb();
          loadCountryDetails();
          break;
          case "SortArea":
          case "SortState":
          case "SortCity":
          break;
          case "LoadStateList":
          $(".rate_state_id").html(data.details);
          break;
          case "LoadCityList":
          $(".rate_city_id").html(data.details);
          break;
          case "LoadArea":
          $(".rate_area_id").html(data.details);
          break;
          case "SaveRate":
          case "DeleteLocationRates":
          close_fb();
          loadTableRates();
          break;
          case "SaveInvoice":
          close_fb();
          table_reload();
          break;
          case "LoadTableRates":
          $(".location_table_rates").html(data.details);
          $(".location_table_rates").sortable({
            update: function(event, ui) {
              var ids = '';
              $.each($(this).find("tr"), function() {
                ids += $(this).data("rateid") + ",";
              });
              callAjax("SortTableRates", "ids=" + ids);
            }
          });
          break;
          case "SortTableRates":
          break;
          case "LoadReviewComment":
          $(".comment-review-details-" + data.details.parent_id).html(data.details.html);
          $(".rcom-" + data.details.parent_id).hide();
          break;
          case "DeleteReviewReply":
          $(".replies-list-" + data.details.id).fadeOut();
          break;
          case "requestOrderApproved":
          case "requestOrderDecline":
          close_fb();
          epp_table2.fnReloadAjax();
          if (current_panel == "merchant") {
            table_reload();
          }
          break;
          case "geocode":
          $("#merchant_latitude").val(data.details.lat);
          $("#merchant_longtitude").val(data.details.lng);
          mapbox_init_map(data.details.lat, data.details.lng);
          alert(js_lang.trans_49);
          break;
          default:
          uk_msg_sucess(data.msg);
          break;
        }
      } else { // failed
        switch (action) {
          case "loadETemplateByLang":
          $("#email_subject").val('');
          $("#email_content").val('');
          $("#sms_content").val('');
          $("#push_content").val('');
          $("#push_title").val('');
          break;
          case "LoadStateList":
          $(".rate_state_id").html('');
          break;
          case "LoadCityList":
          $(".rate_city_id").html('');
          break;
          case "LoadArea":
          $(".rate_area_id").html('');
          break;
          case "LoadTableRates":
          $(".location_table_rates").html('');
          break;
          default:
          uk_msg(data.msg);
          break;
        }
      }
    },
    error: function(request, error) {
      busy(false);
    }
  });
}
jQuery(document).ready(function() {
  if ($(".location-list").exists()) {
    loadCountryDetails();
  }
  $(document).on("click", ".add_state", function() {
    var params = "&country_id=" + $(this).data("id");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('AddState', params);
  });
  $(document).on("click", ".edit_state", function() {
    var params = "&country_id=" + $(this).data("countryid");
    params += "&state_id=" + $(this).data("stateid");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('AddState', params);
  });
  $(document).on("click", ".add_city", function() {
    var params = "&state_id=" + $(this).data("id");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('addCity', params);
  });
  $(document).on("click", ".edit_city", function() {
    var params = "&id=" + $(this).data("id");
    params += "&state_id=" + $(this).data("stateid");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('addCity', params);
  });
  $(document).on("click", ".delete-city", function() {
    var ans = confirm(js_lang.deleteWarning);
    if (ans) {
      callAjax('DeleteCity', "id=" + $(this).data('id'));
    }
  });
  $(document).on("click", ".delete-state", function() {
    var ans = confirm(js_lang.deleteWarning);
    if (ans) {
      callAjax('DeleteState', "id=" + $(this).data('id'));
    }
  });
  $(document).on("click", ".add_area", function() {
    var params = "&city_id=" + $(this).data("cityid");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('AddArea', params);
  });
  $(document).on("click", ".edit_area", function() {
    var params = "&city_id=" + $(this).data("cityid");
    params += "&area_id=" + $(this).data("areaid");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('AddArea', params);
  });
  $(document).on("click", ".delete-area", function() {
    var ans = confirm(js_lang.deleteWarning);
    if (ans) {
      callAjax('DeleteArea', "id=" + $(this).data('id'));
    }
  });
  $(document).on("click", ".collapse-state-list", function() {
    $(".state-list-li").slideToggle("fast");
  });
  $(document).on("click", ".collapse-state", function() {
    var parent = $(this).parent().parent();
    dump(parent);
    var li = parent.find(".state-list-li");
    li.slideToggle("fast");
  });
  $(document).on("click", ".add-new-rates", function() {
    var params = '';
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('addNewRates', params);
  });
  $(document).on("click", ".location_edit", function() {
    var params = 'rate_id=' + $(this).data("id");
    params += "&method=get";
    params += "&lang=" + lang;
    openFancyboxWindow('addNewRates', params);
  });
  if ($(".location_table_rates").exists()) {
    loadTableRates();
  }
  $("#location_table_rates").on({
    mouseenter: function() {
      $(this).find(".options").show();
    },
    mouseleave: function() {
      $(this).find(".options").hide();
    }
  }, 'tbody tr');
  $(document).on("click", ".location_delete", function() {
    var rate_id = $(this).data("id");
    var ans = confirm(js_lang.deleteWarning);
    if (ans) {
      callAjax("DeleteLocationRates", "rate_id=" + rate_id);
    }
  });
  if ($("#merchant_type").exists()) {
    switchMerchantTypDiv($("#merchant_type").val());
    $(document).on("change", "#merchant_type", function() {
      switchMerchantTypDiv($(this).val());
    });
  }
  $(document).on("click", ".edit_invoice", function() {
    openFancyboxWindow("EditInvoice", "id=" + $(this).data("id"));
  });
  $(document).on("click", ".invoice_view_history", function() {
    openFancyboxWindow("InvoiceHistory", "id=" + $(this).data("id"));
  });
}); /* end docu*/
function switchMerchantTypDiv(merchant_type) {
  if (merchant_type == 1) {
    $(".membership_type_1").show();
    $(".membership_type_2").hide();
  } else {
    $(".membership_type_2").show();
    $(".membership_type_1").hide();
    if (merchant_type == 2) {
      $(".invoice_terms_wrap").hide();
    } else {
      $(".invoice_terms_wrap").show();
    }
  }
}

function loadCountryDetails() {
  callAjax("loadCountryDetails", "country_id=" + $("#country_id").val(), '');
}

function loadStateList(country_id) {
  if (country_id > 0) {
    callAjax('LoadStateList', "country_id=" + country_id);
  } else {
    $(".rate_state_id").html('');
  }
}

function loadCityListx(state_id) {
  if (state_id > 0) {
    callAjax('LoadCityList', "state_id=" + state_id);
  } else {
    $(".rate_city_id").html('');
  }
}

function loadAreaList(city_id) {
  if (city_id > 0) {
    callAjax('LoadArea', "city_id=" + city_id);
  } else {
    $(".rate_area_id").html('');
  }
}

function loadTableRates() {
  callAjax('LoadTableRates');
}
jQuery(document).ready(function() {
  $(document).on("click", ".review-comment", function() {
    var parent_id = $(this).data("id");
    callAjax('LoadReviewComment', "parent_id=" + parent_id);
  });
  $(document).on("click", ".delete-reply", function() {
    var id = $(this).data("id");
    var ans = confirm(js_lang.deleteWarning);
    if (ans) {
      callAjax('DeleteReviewReply', "id=" + id);
    }
  });
  $(document).on("click", ".view-cc-details-sms", function() {
    params = "action=viewccdetailsms&id=" + $(this).data("id") + "&tbl=true" + "&currentController=" + $("#currentController").val();
    dump(params);
    open_fancy_box(params);
  });
}); /*end docu*/
jQuery(document).ready(function() {
  $(document).on("click", ".extra_charge_add_new_row", function() {
    var extra_charge_rows = $(".time_applicable_rows").length;
    dump(extra_charge_rows);
    html = '';
    html += '<div class="uk-form-row time_applicable_rows">';
    html += '<label class="uk-form-label">Time Applicable</label>';
    html += '<input style="width:100px" id="timepick' + extra_charge_rows + '"  placeholder="Start" value="" name="extra_charge_start_time[]" id="extra_charge_start_time" type="text">  <span>To</span>';
    html += '<input style="width:100px" id="timepick2' + extra_charge_rows + '" placeholder="End" value="" name="extra_charge_end_time[]" id="extra_charge_end_time" type="text">';
    html += '<input style="width:100px" class="numeric_only" placeholder="Fee" value="" name="extra_charge_fee[]" id="extra_charge_fee" type="text"> ';
    html += '<a href="javascript:;" class="remove_charge_row">';
    html += '<i class="fa fa-minus-square"></i>';
    html += '</a>';
    html += '</div>';
    $(".more_charge_row").append(html);
    var show_period = false;
    if ($("#website_time_picker_format").exists()) {
      if ($("#website_time_picker_format").val() == "12") {
        show_period = true;
      }
    }
    jQuery('#timepick' + extra_charge_rows).timepicker({
      showPeriod: show_period,
      hourText: js_lang.Hour,
      minuteText: js_lang.Minute,
      amPmText: [js_lang.AM, js_lang.PM]
    });
    jQuery('#timepick2' + extra_charge_rows).timepicker({
      showPeriod: show_period,
      hourText: js_lang.Hour,
      minuteText: js_lang.Minute,
      amPmText: [js_lang.AM, js_lang.PM]
    });
  });
  $(document).on("click", ".remove_charge_row", function() {
    $(this).parent().remove();
  });
  $(document).on("click", ".check_all", function() {
    var addon_id = $(this).val();
    if ($(this).is(':checked')) {
      $(".check_all_" + addon_id).prop("checked", true);
    } else {
      $(".check_all_" + addon_id).prop("checked", false);
    }
  });
  $(document).on("click", ".order_cancel_review", function() {
    order_id = $(this).data('id');
    var params = "action=reviewCancelOrder&tbl=order&order_id=" + order_id;
    open_fancy_box(params);
  });

  /*if ($("#sau_upload_file").exists()) {
    sau_progress = $("#sau_upload_file").data("progress");
    sau_progress = $("." + sau_progress);
    sau_preview = $("#sau_upload_file").data("preview");
    sau_field = $("#sau_upload_file").data("field");
    var uploader = new ss.SimpleUpload({
      button: 'sau_upload_file',
      url: ajax_admin + "/uploadFile/?" + addValidationRequest() + "&method=get&field=" + sau_field + "&preview=" + sau_preview,
      progressUrl: 'uploadProgress.php',
      name: 'uploadfile',
      responseType: 'json',
      allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
      maxSize:'2097152',
      onExtError: function(filename, extension) {
        uk_msg(js_lang.invalid_file_ext, "warning");
      },
      onSizeError: function(filename, fileSize) {
        uk_msg(js_lang.invalid_file_size, "warning");
      },
      onSubmit: function(filename, extension) {
        this.setProgressBar(sau_progress);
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
            $("." + sau_preview).html(response.details.preview_html);
          } else {
            uk_msg(response.msg);
          }
        }
      }
    });
  }
  if ($("#saup_upload_file").exists()) {
    saup_progress = $("#saup_upload_file").data("progress");
    saup_progress = $("." + saup_progress);
    saup_preview = $("#saup_upload_file").data("preview");
    saup_field = $("#saup_upload_file").data("field");
    var uploader = new ss.SimpleUpload({
      button: 'saup_upload_file',
      url: ajax_admin + "/uploadFile/?" + addValidationRequest() + "&method=get&field=" + saup_field + "&preview=" + saup_preview,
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
        this.setProgressBar(saup_progress);
      },
      onComplete: function(filename, response) {
        busy(false);
        if (!response) {
          uk_msg(js_lang.upload_failed);
          return false;
        } else {
          dump(response);
          if (response.code == 1) {
            $("." + saup_preview).html(response.details.preview_html);
          } else {
            uk_msg(response.msg);
          }
        }
      }
    });
  }*/
  /*if ($("#file_upload").exists()) {
    file_upload_progress = $("#file_upload").data("progress");
    file_upload_progress = $("." + file_upload_progress);
    file_upload_preview = $("#file_upload").data("preview");
    file_upload_field = $("#file_upload").data("field");
    var image_limit_size='2048';

    var uploader = new ss.SimpleUpload({
      button: 'file_upload',
      url: ajax_admin + "/uploadFile/?" + addValidationRequest() + "&method=get&field=" + file_upload_field + "&preview=" + file_upload_preview,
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
        this.setProgressBar(file_upload_progress);
      },
      onComplete: function(filename, response) {
        busy(false);
        if (!response) {
          uk_msg(js_lang.upload_failed);
          return false;
        } else {
          dump(response);
          if (response.code == 1) {
            $("." + file_upload_preview).html(response.details.preview_html);
          } else {
            uk_msg(response.msg);
          }
        }
      }
    });
  }*/
  /*if ($("#file_upload2").exists()) {
    file_upload_progress2 = $("#file_upload2").data("progress");
    file_upload_progress2 = $("." + file_upload_progress2);
    file_upload_preview2 = $("#file_upload2").data("preview");
    file_upload_field2 = $("#file_upload2").data("field");
    var image_limit_size='2048';

    var uploader = new ss.SimpleUpload({
      button: 'file_upload2',
      url: ajax_admin + "/uploadFile/?" + addValidationRequest() + "&method=get&field=" + file_upload_field2 + "&preview=" + file_upload_preview2,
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
        this.setProgressBar(file_upload_progress);
      },
      onComplete: function(filename, response) {
        busy(false);
        if (!response) {
          uk_msg(js_lang.upload_failed);
          return false;
        } else {
          dump(response);
          if (response.code == 1) {
            $("." + file_upload_preview2).html(response.details.preview_html);
          } else {
            uk_msg(response.msg);
          }
        }
      }
    });
  }
  $(document).on("click", ".sau_remove_file", function() {
    preview = $(this).data("preview");
    $("." + preview).html('');
  });*/
  $(document).on("click", ".request_cancel_approved", function() {
    callAjax('requestOrderApproved', 'order_id=' + $(this).data('id'));
  });
  $(document).on("click", ".request_cancel_decline", function() {
    callAjax('requestOrderDecline', 'order_id=' + $(this).data('id'));
  });
  $(document).on("click", ".enabled_sked_all", function() {
    if ($(this).is(':checked')) {
      $(".cat_sked").prop("checked", true);
    } else {
      $(".cat_sked").prop("checked", false);
    }
  });
}); /* end docu*/
$.validate({
  language: jsLanguageValidator,
  form: '#frm_redirect_payment',
  onError: function() {},
  onSuccess: function() {
    busy(true);
    $("#frm_redirect_payment button").css({
      'pointer-events': 'none'
    });
    return true;
  }
});

function addValidationRequest() {
  var params = '';
  params += "&yii_session_token=" + yii_session_token;
  params += "&YII_CSRF_TOKEN=" + YII_CSRF_TOKEN;
  return params;
}
admin_cancel_order_handle = '';
jQuery(document).ready(function() {
  var current_panel = $("#currentController").val();
  if (current_panel == "admin") {
    if (!empty(has_session)) {
      if (has_session == 1) {
        admin_cancel_order_handle = setInterval(function() {
          getNewCancelOrderAdmin()
        }, 15000);
      }
    }
  }
}); /* END DOCU*/
var handle_cancelorder;

function getNewCancelOrderAdmin() {
  var params = '';
  params += addValidationRequest();
  handle_cancelorder = $.ajax({
    type: "POST",
    url: ajax_admin + "/getNewCancelOrderAdmin",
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
        if ($('.uk-notify').is(':visible')) {} else {
          if ($("#alert_off").val() == "") {
            $("#jquery_jplayer_1").jPlayer("play");
          } else {}
          $.UIkit.notify({
            message: data.msg
          });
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
var mapbox_handle;
var mapbox_marker;
useMapbox = function()
{
  if (map_provider == "mapbox")
  {
    return true;
  }
  return false;
}
mapbox_init_map = function(lat, lng) {
  if (!empty(lat) && !empty(lng)) {
    $("#google_map_wrap").show();
    if (empty(mapbox_handle)) {
      mapbox_handle = L.map("google_map_wrap", {
        /*scrollWheelZoom:false,
        zoomControl:false,*/
      }).setView([lat, lng], mapbox_default_zoom);
      L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token='[REDACTED]'mapbox.streets',
      }).addTo(mapbox_handle);
      mapbox_marker = L.marker([lat, lng], {
        draggable: true
      }).addTo(mapbox_handle);
    } else {
      var newLatLng = new L.LatLng(lat, lng);
      mapbox_marker.setLatLng(newLatLng);
      mapbox_handle.setView(new L.LatLng(lat, lng), 15);
    }
    mapbox_marker.on('dragend', function(e) {
      document.getElementById('merchant_latitude').value = mapbox_marker.getLatLng().lat;
      document.getElementById('merchant_longtitude').value = mapbox_marker.getLatLng().lng;
    });
  } else {
    $("#google_map_wrap").hide();
  }
}
/*DELIVERY TABLE RATE*/
jQuery(document).ready(function() {
  $(document).on("click", ".add_fee_row,.add_price_range_row", function() {
    var html = $(".table-shipping-rates .first_row").html();
    $('.table-shipping-rates tr:last').after('<tr>' + html + '</tr>');
  });
  $(document).on("click", ".remove_rate,.remove_price_range", function() {
    var count = $('.table-shipping-rates tbody tr').length;
    if (count <= 1) {
      return;
    }
    parent = $(this).parent().parent();
    parent.remove();
  });
}); /* end docu*/
jQuery(document).ready(function() {
  if ($(".format_as_card_number").exists()) {
    $('.format_as_card_number').validateCreditCard(function(result) {
      removeClasses('format_as_card_number', 'valid,visa,visa_electron,mastercard,maestro,discover');
      if (result.card_type != null) {
        $(this).addClass(result.card_type.name);
      }
    });
    $.formUtils.addValidator({
      name: 'full_name',
      validatorFunction: function(value, $el, config, language, $form) {
        res = value.split(" ");
        dump(res);
        if (res.length >= 2) {
          return true;
        } else {
          return false;
        }
      },
      errorMessage: js_lang.enter_full_name,
      errorMessageKey: 'badEvenNumber'
    });
    $.validate();
  }
  $.validate({
    language: jsLanguageValidator,
    form: '#forms_validate_card',
    onError: function() {},
    onSuccess: function() {
      card_number = $(".format_as_card_number").val();
      clean_card = card_number.replace(/ /g, '');
      $(".format_as_card_number").val(clean_card);
      return true;
    }
  });
  $(document).on("click", ".print_receipt_thermal", function() {
    ans = confirm("this will print receipt using your printer addon.\npress ok to continue");
    if (ans) {
      callAjax("printerThermalReceipt", "order_id=" + $(this).data("id") + "&panel=" + current_panel);
    }
  });
}); /* end docu*/
removeClasses = function(field_class_name, classes) {
  clas = classes.split(",");
  $.each(clas, function(index, val) {
    $("." + field_class_name).removeClass(val);
  });
};
/*cygnuspay payment*/
$.validate({
  language: jsLanguageValidator,
  form: '#forms_cygnus',
  onError: function() {},
  onSuccess: function() {
    CollectJS.startPaymentRequest();
    return false;
  }
});
showPreloader = function(e) {
  if (e) {
    $('body').css('cursor', 'wait');
  } else $('body').css('cursor', 'auto');
  if (e) {
    $(".main-preloader").show();
  } else $(".main-preloader").hide();
};

function onLoad(loading, loaded) {
  if (document.readyState === 'complete') {
    return loaded();
  }
  loading();
  if (window.addEventListener) {
    window.addEventListener('load', loaded, false);
  } else if (window.attachEvent) {
    window.attachEvent('onload', loaded);
  }
};
if ($("#forms_cygnus").exists()) {
  onLoad(function() {
    console.log('I am waiting for the page to be loaded');
    busy(true);
  }, function() {
    console.log('The page is loaded');
    busy(false);
  });
}
jQuery(document).ready(function() {
  $(document).on("click", ".paynow_stripe", function() {
    stripe.redirectToCheckout({
      sessionId: stripe_session,
    }).then(function(result) {
      uk_msg(result.error.message);
    });
  });
});
/*end ready*/
//Add code by Nextway-Nitiraj
function remove_img(id) {
  $("#" + id).remove();
}

function validatePhone(contact_no) {
  var contact_no = $("#contact_no").val();
  var filter = /^[0-9-+]+$/;
  if (contact_no.length < 10) {
    return false;
  }
  if (filter.test(contact_no)) {
    return true;
  } else {
    return false;
  }
}

function validateEmail(sEmail) {
  var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
  if (filter.test(sEmail)) {
    return true;
  } else {
    return false;
  }
}
$(document).on("click", ".require_addon", function() {
  var status = 0;
  if ($(".require_addon").exists()) {
    $(".req_addon_msg").remove();
    var addon_err = '';
    $('.require_addon').each(function() {
      if ($(this).val() == 2) {
        var required_addon_string = $(this).attr("id");
        var required_addon_name = $(this).attr("name");
        var required_addon_val = $('.require_addon').val();
        dump(required_addon_id);
        var required_addon_id = required_addon_string.replace("require_addon_", "");
        var sub_item_value = $(".sub_item_id").attr("value");
        addon_type = $("#sub_item_id_" + required_addon_id + "_" + sub_item_value).attr("type");
        dump("addon_type=>" + addon_type);
        dump(".sub_item_id_" + required_addon_id);
        if (addon_type == "select") {
          var required_addon_selected = $(".sub_item_name_" + required_addon_id + " :selected").val();
          dump("=>" + required_addon_selected);
          if (empty(required_addon_selected) || required_addon_selected == "0") {
            addon_err = js_lang.trans_47 + " - " + required_addon_name + "<br/>";
            $(".require_addon_" + required_addon_id).after("<p class=\"req_addon_msg text-danger text-small top10\">" + addon_err + "</p>").fadeIn("slow");
          }
        } else {
          if ($('#require_addon_' + required_addon_id).is(':checked')) {
            var required_addon_selected = $("#require_addon_" + required_addon_id + ":checked").length;
            if (required_addon_selected > 0) {
              var sub_item_val = $(".sub_item_id").attr("value");
              var checked = [];
              $("input[name='sub_item_id[" + required_addon_id + "][]']:checked").each(function() {
                checked.push(parseInt($(this).val()));
              });
              if (checked.length == 0) {
                var addon_item_name = $("#addon_item_name_" + required_addon_id).val();
                addon_err = js_lang.trans_47 + " - " + required_addon_name + "<br/>";
                /* var msg = $(".require_addon_" + required_addon_id).after(
                "<p class=\"req_addon_msg text-danger text-small top10\">" + addon_err + "</p>").fadeIn("slow");*/
                var msg = "Please checked <b><u>  " + addon_item_name + "</u></b> Item. ";
                uk_msg_warning(msg);
              }
            }
          }
        }
      }
    });
    if (addon_err != "") {}
  }
  //form_submit('frm-fooditem');
});

function check_item_checked() {
  $('.require_addon').each(function() {
    if ($(this).val() == 2) {
      var required_addon_string = $(this).attr("id");
      var required_addon_name = $(this).attr("name");
      var required_addon_val = $('.require_addon').val();
      dump(required_addon_id);
      var required_addon_id = required_addon_string.replace("require_addon_", "");
      var sub_item_value = $(".sub_item_id").attr("value");
      addon_type = $("#sub_item_id_" + required_addon_id + "_" + sub_item_value).attr("type");
      dump("addon_type=>" + addon_type);
      dump(".sub_item_id_" + required_addon_id);
      if ($('#require_addon_' + required_addon_id).is(':checked')) {
        var required_addon_selected = $("#require_addon_" + required_addon_id + ":checked").length;
        if (required_addon_selected > 0) {
          var sub_item_val = $(".sub_item_id").attr("value");
          var checked = [];
          $("input[name='sub_item_id[" + required_addon_id + "][]']:checked").each(function() {
            checked.push(parseInt($(this).val()));
          });
          if (checked.length == 0) {
            var addon_item_name = $("#addon_item_name_" + required_addon_id).val();
            var msg = "Please checked <b><u>  " + addon_item_name + "</u></b> Item. ";
            uk_msg(msg);
            //formid.preventDefault();
            return;
          } else {
            form_submit();
          }
        }
      }
    }
  });
}
//Notification Mesage
function uk_msg_sucess(msg) {
  $.UIkit.notify({
    message: '<i class="fa fa-check"> </i> ' + msg + ' . . .',
    timeout: 1500,
    status: "success"
  });
}

function uk_msg_warning(msg) {
  $.UIkit.notify({
    message: '<i class="fa fa-warning"> </i> ' + msg + ' . . .',
    timeout: 1500,
    status: "warning"
  });
}

function uk_msg_error(msg) {
  $.UIkit.notify({
    message: '<i class="fa fa-exclamation-triangle"> </i> ' + msg + ' . . .',
    timeout: 1500,
    status: "danger"
  });
}

function uk_msg(msg) {
  $.UIkit.notify({
    message: msg,
    timeout: 1500,
    status: ""
  });
}
var i = 1;

function gallery(data) {
  var img = '';
  //$(".preview").show();
  var count = $(".gallery_setting").length + i;
  img += '<td id=\"gallery_setting_' + count + '\"  style=\"margin:5px\">';
  img += "<img style=\"width:160px;height:150px\" src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"" + data.details.id + " img-responsive img-thumbnail\" >";
  img += "<input type=\"hidden\" name=\"photo[]\" value=\"" + data.details.file + "\" class=\"" + data.details.id + "\" >";
  img += "<hr style=\"margin-top:4px;margin-bottom:4px\">";
  // img += "<p class=\"" + data.details.id + "\"><a href=\"javascript:rm_gallery('" + data.details.id + "');\">" + js_lang.removeFeatureImage + "</a></p>";
  img += "<p class=\"" + data.details.id + "\"><a id=\"gallery_setting_" + count + "\" onclick=\"remove_img(this.id)\" style=\"border-color: #ff00006e;\" class=\"btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success\">" + js_lang.removeFeatureImage + "</a></p>";
  img += '</td>';
  $(".image_preview").append(img);
  i++;
}
//two flavors options
jQuery(document).ready(function() {
  $(document).on("click", "#two_flavors", function() {
    var value = $("#two_flavors:checked").val();
    dump(value);
    show_hide_flavors(value);
  });
  if ($("#two_flavors").exists()) {
    var value = $("#two_flavors:checked").val();
    show_hide_flavors(value);
  }
  $(document).on("change", ".two_flavors_position", function() {
    var value = $(this).val();
    dump(value);
    var data_id = $(this).data("id");
    dump(data_id);
    if (value == "right" || value == "left") {
      $("#multi_option_" + data_id).val("one");
    }
  });
  $(document).on("change", ".multi_option", function() {
    var data_id = $(this).data("id");
    dump(data_id);
    var value = $(this).val();
    dump(value);
    if ($("#two_flavors_position_" + data_id).is(':visible')) {
      var value2 = $("#two_flavors_position_" + data_id).val();
      dump(value2);
      if (value2 == "right" || value2 == "left") {
        if (value == "multiple" || value == "custom") {
          $(this).val("one");
          $("#multi_option_value_" + data_id).hide();
        }
      }
    }
  });
  $(document).on("click", ".test-sms", function() {
    var params = "action=testSms&backend=true" + "&currentController=" + $("#currentController").val() + "&tbl=backend";
    open_fancy_box(params);
  });
}); //end  two flavors options
/*jQuery(document).ready(function() {
  $(document).on("click", ".stock_available_status", function() {
    busy(true);
    var params = "action=UpdateIngrediantsStockStatus&ingredients_id=" + $(this).val() + "&checked=" + $(this.checked).length;
    //params += addValidationRequest();
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
        if (data.code == 1) {
          uk_msg_sucess(data.msg);
        } else {
          uk_msg(data.msg);
        }
      },
      error: function(data) {
        busy(false);
      }
    });
  });
});*/

jQuery(document).ready(function() {
  $(document).on("click", ".stock_available_status", function() {
     var ingredients_id=$(this).val();
     var checked=$(this.checked).length;
     $.ajax({
      type: "POST",
      url: sites_url + "/merchant/loadUpdateIngrediantsStockStatus",
      data: {ingredients_id:ingredients_id,checked:checked},
      success: function(data) {
        if(checked)
        {
          uk_msg_sucess("Ingredients Not In Stock");
        }
      },
      error: function(data) {
        busy(false);
      }
    });
  });
});
jQuery(document).ready(function() {
  if ($("#foodgallery").exists()) {
    createUploader('foodgallery', 'foodGallery');
  }
});
var i = 1;

function foodGallery(data) {
  var img = '';
  var count = $(".food_item_gallery").length + i;
  img += '<td id=\"fooditem_gallery_' + count + '\"  style=\"margin:4px\">';
  img += "<img data-toggle=\"tooltip\" data-original-title=\"Delete\" style=\"width:70px;height:70px;\" src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"" + data.details.id + " img-responsive img-thumbnail\" >";
  img += "<input type=\"hidden\" name=\"gallery_photo[]\" value=\"" + data.details.file + "\" class=\"" + data.details.id + "\" >";
  img += "<hr style=\"margin-top:4px;margin-bottom:4px\">";
  img += "<p class=\"" + data.details.id + "\"><a id=\"fooditem_gallery_" + count + "\" onclick=\"remove_foodGalleryimg(this.id)\" style=\"border-color: #ff00006e;\" class=\"btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success\">" + js_lang.removeFeatureImage + "</a></p>";
  img += "</td>";
  $(".foodgallery_preview").append(img);
  i++;
}

function remove_foodGalleryimg(id) {
  $("#" + id).remove();
}

$(document).on("click", ".add_kilometer_rate", function()
{
  var count = +$('#kilometer_rate_table >tbody >tr:last').attr('id') + 1;
  dump(count);

  var html = '';
  html += "<tr class=\"kilometer_rate_row_" + count + "\"  id=" + count + ">";
  html += "<td>";
  html += '<input class="form-control km_from_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="From" type="text" name="km_from[]">';
  html += "</td>";
  html += "<th>";
  html += '<input class="form-control km_to_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="To" type="text" name="km_to[]">';
  html += "</th>";
  html += "<td>";
  html += '<input class="form-control km_free_delivery_above_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="Free Delivery" type="text" name="km_free_delivery_above[]">';
  html += "</td>";
  html += "<td>";
  html += '<input class="form-control km_minimum_delivery_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="Minimum Delivery" type="text" name="km_minimum_delivery[]">';
  html += "</td>";
  html += "<td>";
  html += '<input class="form-control km_delivery_charge_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="Delivery Charge" type="text" name="km_delivery_charge[]">';
  html += "</td>";
  html += "<td>";
  html += "<a href=\"javascript:;\" class=\"kilometer_rate_remove\" data-id=\"" + count + "\"><i class=\"fa fa-times\"></i></a>";
  html += "</td>";
  html += "</tr>";
  $('.table_kilometer_rates tr:last').after(html);
});

$(document).on("click", ".kilometer_rate_remove", function()
{
  var id = $(this).data("id");
  $(".kilometer_rate_row_" + id).remove();
});

$(document).on("click", ".add_pincode_rate", function()
{
  var count = +$('#pincode_rate_table >tbody >tr:last').attr('id') + 1;
  dump(count);

  var html = '';
  html += "<tr class=\"pincode_rate_row_" + count + "\"  id=" + count + ">";
  html += "<td>";
  html += '<input class="form-control pincode_cls numeric_only" onkeypress="validateNumberOnly(this,event)" placeholder="Pincode" type="text"  name="pincode_area[]" id="pincode_area">';
  html += "</td>";
  html += "<th>";
  html += '<input class="form-control pin_free_delivery_above_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="Free Delivery" type="text" name="pin_free_delivery_above[]">';
  html += "</th>";
  html += "<td>";
  html += '<input class="form-control pin_minimum_delivery_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="Minimum Delivery" type="text" name="pin_minimum_delivery[]">';
  html += "</td>";
  html += "<td>";
  html += '<input class="form-control pin_delivery_charge_cls" onkeypress="validateFloatKeyPress(this,event)" placeholder="Delivery Charge" type="text" name="pin_delivery_charge[]">';
  html += "</td>";
  html += "<td>";
  html += "<a href=\"javascript:;\" class=\"pincode_rate_remove\" data-id=\"" + count + "\"><i class=\"fa fa-times\"></i></a>";
  html += "</td>";
  html += "</tr>";
  $('.table_pincode_rates tr:last').after(html);
});

$(document).on("click", ".pincode_rate_remove", function()
{
  var id = $(this).data("id");
  $(".pincode_rate_row_" + id).remove();
});

$(document).on("click", ".add-shipping-rate", function()
{
  var params = "action=UpdateIngrediantsStockStatus&ingredients_id=" + $(this).val() + "&checked=" + $(this.checked).length;
  var count = +$('#shippingrate-table >tbody >tr:last').attr('id') + 1;
  dump(count);
  var html = '';
  html += "<tr class=\"shipping-row-" + count + "\"  id=" + count + ">";
  html += "<td>";
  html += $(".shipping-col-1").html();
  html += "</td>";
  html += "<th>";
  html += $(".shipping-col-2").html();
  html += "</th>";
  html += "<td>";
  html += $(".shipping-col-3").html();
  html += "</td>";
  html += "<td>";
  html += $(".shipping-col-4").html();
  html += "</td>";
  html += "<td>";
  html += $(".shipping-col-5").html();
  html += "</td>";
  html += "<td>";
  html += "<a href=\"javascript:;\" class=\"shipping-remove\" data-id=\"" + count + "\"><i class=\"fa fa-times\"></i></a>";
  html += "</td>";
  html += "</tr>";
  $('.table-shipping-rates tr:last').after(html);
});

$(document).on("click", ".add-table-rate", function() {
  var count = +$('#floortable >tbody >tr:last').attr('id') + 1;
  //Load Store Name
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadWaiterNameDrp",
    success: function(data) {
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        $("#waiter_id" + count).append('<option value="' + k + '">' + v + '</option>');
      });
    },
    error: function(data) {
      busy(false);
    }
  });
  var html = '';
  html += "<tr class=\"shipping-row-" + count + "\" id=" + count + ">";
  html += "<td>" + count + "";
  html += '<input type="hidden" value="' + count + '" name="table_id[]" id="table_id">';
  html += "</td>"
  html += "<td>";
  html += '<input class="form-control" placeholder="Table Number" unique="table" type="text" value="" name="table_name[]" id="table_name" required>';
  html += "</td>";
  html += "<td>";
  html += '<input class=" form-control" placeholder="No. Of Seats" onkeypress="return onlyNumbers();" type="text" value="" name="table_seat[]" id="table_seat" required>';
  html += "</td>";
  html += "<td>";
  html += '<select name="waiter_id[]" id="waiter_id' + count + '" class="form-control" required>';
  html += '<option value="">Select Waiter</option>';
  html += '</select>';
  html += "</td>";
  html += "<td>";
  html += "<a href=\"javascript:;\" class=\"shipping-remove\" data-id=" + count + "><i class=\"fa fa-times\"></i></a>";
  html += "</td>";
  html += "</tr>";
  $('.table-shipping-rates tr:last').after(html);
});
$(document).on("click", ".shipping-remove", function() {
  var id = $(this).data("id");
  $(".shipping-row-" + id).remove();
});

function onlyNumbers(evt) {
  var e = event || evt; // for trans-browser compatibility
  var charCode = e.which || e.keyCode;
  if (charCode > 31 && (charCode < 48 || charCode > 57)) return false;
  return true;
}
$(document).on("click", ".add_item_tbl", function() {
  var date = new Date();
  var expire_date = moment(date).format('YYYY-MM-DD');

  var expire_date_value = moment(date).format(website_date_picker_format);

  var i = +$('#table0 >tbody >tr:last').attr('id') + 1;
  $(function(e) {
    //$(".date-inputmask").inputmask("yyyy-mm-dd")
    if(website_date_picker_format=="Y-MM-DD")
    {
      $(".date-inputmask").inputmask("yyyy-mm-dd")
    }
    else if(website_date_picker_format=="MM-DD-Y")
    {
      $(".date-inputmask").inputmask("mm-dd-yyyy")
    }
    else if(website_date_picker_format=="DD-MM-Y")
    {
      $(".date-inputmask").inputmask("dd-mm-yyyy")
    }
    else if(website_date_picker_format=="Y-MMM-D")
    {
      //$(".date-inputmask").inputmask("yyyy-mm-dd")
    }
    else if(website_date_picker_format=="MMM DD, Y")
    {
      //$(".date-inputmask").inputmask("mm-dd-yyyy")
    }
  });
  //Load Ingredients
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadIngredientsForStockEntry",
    success: function(data) {
      $("#ingredients" + i).html('<option value="">Select Ingredients</option>');
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        $("#ingredients" + i).append('<option value="' + v + '">' + k + '</option>');
      });
    },
    error: function(data) {
      busy(false);
    }
  });
  //Load Store Name
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadStoreNameForStockEntry",
    success: function(data) {
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        $("#store_id" + i).append('<option value="' + k + '">' + v + '</option>');
      });
    },
    error: function(data) {
      busy(false);
    }
  });
  //For Tax
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadForTaxType",
    success: function(data) {
      //alert(data);
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        $("#tax_master_name" + i).append('<option value="' + k + '">' + v + '</option>');
      });
    },
    error: function(data) {
      busy(false);
    }
  });


  var ingredients = $("#ingredients0 > option").length;
  var units = $("#units0 > option").length;
  var store_id = $('#store_id0 > option').length;
  var html = '';

  html += "<tr class='shipping-row-" + i + "' id=" + i + ">";
  html += "<td>";
  html += "<select class='form-control select2"+i+"' name='ingredients[]' onchange='ingredientsvalue(this.value," + i + ")' id='ingredients" + i + "' data-validation='required'>";
  html += "</select>";
  html += "</td>";
  html += "<td>";
  html += "<select class='form-control select2"+i+"' name='units[]' id='units" + i + "' data-validation='required' onchange='js:ingredientsweight(this.value," + i + ")'>";
  html += "<option selected='true' disabled='disabled'>Select Unit </option>";
  html += "</select>";
  html += "</td>";
  html += "<td class='shipping-col-3'>";
  html += "<input class='form-control numeric_only' placeholder='number of items' onchange='item_change(" + i + ")' onkeypress='Function_qty(" + i + ",event)' type='text' value='0' name='qty[]' id='qty" + i + "' required='true'>";
  html += "</td>";
  html += "<td class='shipping-col-4'>";
  html += "<input class='form-control numeric_only distance_from' placeholder='number of prices' onchange='item_change(" + i + ")' onkeypress='Function_unit_price(" + i + ",event)' name='unit_price[]' type='text' value='0' id='unit_price" + i + "' required='true'>";
  html += "</td>";
  html += "<td class='shipping-col-5'>";
  html += "<input type='hidden' name='expire_date[]' id='expire_date" + i + "' class='form-control date-inputmask' placeholder='enter expire date' required='true' value='" + expire_date + "'>";
  html += "<input type='text' name='expire_date_value[]' id='expire_date_value" + i + "' class='form-control date-inputmask' placeholder='enter expire date' required='true' value='" + expire_date_value + "' oninput='get_expire_date_value("+i+")'>";

  html += "</td>";
  html += "<td class='shipping-col-6'>";
  html += "<select class='form-control' name='store_id[]' id='store_id" + i + "' data-validation='required'>";
  html += "</select>";
  html += "</td>";
  html += "<td class='shipping-col-7'>";
  html += "<select class='form-control select2"+i+"' onchange='item_change(" + i + ")' name='tax_master_name[]' id='tax_master_name" + i + "'>";
  html += "</select>";
  html += "</td>";
  html += "<td class='shipping-col-8'>";
  html += "<input class='form-control numeric_only' id='amount" + i + "' readonly='true'  type='text' name='amount[]' value='0'>";
  html += "</td>";
  html += "<td>";
  html += "<a href='javascript:;' class='stock-entry-remove' data-id=" + i + "><i class='fa fa-times'></i></a>";
  html += "</td>";
  html += "</tr>";
  if (1 >= ingredients) {
    $("#ingredients0").focus();
    uk_msg_warning('Please add Item');
  } else if (1 > units) {
    $("#units0").focus();
    uk_msg_warning('Please add unit');
  } else if (1 > store_id) {
    $("#store_id0").focus();
    uk_msg_warning('Please add store');
  } else {
    $('#table0 >tbody >tr:last').after(html);
  }
$(".select2"+i).select2();
});

//addmore wastage
$(document).on("click", ".addmore-wastage", function() {
  var i;
  if($('#table-wastage >tbody >tr:last').attr('id')==undefined)
  {
    i = 0;
  }
  else
  {
    i = +$('#table-wastage >tbody >tr:last').attr('id') + 1;
  }

   //Load Ingredients
   $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadIngredientsForStockEntry",
    success: function(data) {
      $("#wastage_ingredients_" + i).html('<option value="">Select Ingredients</option>');
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        $("#wastage_ingredients_" + i).append('<option value="' + v + '">' + k + '</option>');
      });
    },
    error: function(data) {
      busy(false);
    }
  });

  //Load Ingredients
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadKitchenMasterName",
    success: function(data) {
      $("#wastage_kitchen_" + i).html('<option value="">Select Kitchen</option>');
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        $("#wastage_kitchen_" + i).append('<option value="' + k + '">' + v + '</option>');
      });
    },
    error: function(data) {
      busy(false);
    }
  });


  var html='';
  html+='<tr class="shipping-row-wastage-'+i+'" id="'+i+'" >';
    html+='<td>';
    html+='<select name="wastage_ingredients[]" id="wastage_ingredients_'+i+'" class="select2 form-control" onchange="ingredients_unit(this.value,'+i+')" style="width:100%">';
    html+='<option value="">Select Ingredients</option>';
    html+='</select>';
    html+='</td>';
    html+='<td>';
    html+='<select name="wastage_units[]" id="wastage_units_'+i+'" class="select2 form-control" required="required" style="width:100%">';
    html+='<option value="">Select Units</option>';
    html+='</select>';
    html+='</td>';
    html+='<td><input type="text" name="wastage_qty[]" id="wastage_qty_'+i+'" class="form-control" value="0" onkeypress="Wastage_qty_validation('+i+',event)"></td>';
    html+='<td>';
    html+='<select name="wastage_kitchen[]" id="wastage_kitchen_'+i+'" class="select2 form-control" onchange="kitchen_chefdata(this.value,'+i+')" style="width:100%">';
    html+='<option value="">Select Kitchen</option>';
    html+='</select>';
    html+='</td>';
    html+='<td>';
    html+='<select name="wastage_chef[]" id="wastage_chef_'+i+'" class="select2 form-control" style="width:100%">';
    html+='<option value="">Select Chef</option>';
    html+='</select>';
    html+='</td>';
    html+='<td><input type="text" name="wastage_note[]" id="wastage_note_'+i+'" class="form-control" placeholder="Description"></td>';

    html+='<td><a href="javascript:;" class="wastage-remove" data-id="'+i+'" ><i class="fa fa-times"></i></a></td>';
    html+= "</tr>";
  $('#table-wastage >tbody >tr:last').after(html);
  $(".select2").select2();

});

$(document).on("click", ".wastage-remove", function() {
  var id = $(this).data("id");
  $(".shipping-row-wastage-"+id).remove();
});

//wastage ingredients Unit
function ingredients_unit(id,index)
{
    var e = document.getElementById("wastage_ingredients_"+index);
    var strUser = e.options[e.selectedIndex].value;
    if(strUser)
    {
      $.ajax(
      {
        type:  "POST",
        url: sites_url+"/merchant/loadUnit",
        data: {id:id},

        success: function(result)
        {
          $('#wastage_units_'+index).html("");
          var opts = $.parseJSON(result);

          $.each(opts, function(i,d)
          {
            $.each(d, function(k,v)
            {
              if(+v!='')
              {
                $('#wastage_units_'+index).append('<option value="'+ k+'">'+v+'</option>');
              }
            });
          });
        },
        error:function(data)
        {
          //alert("error");
        }
      });
    }
}

//wastage chef name list
function kitchen_chefdata(id,index)
{
  var e = document.getElementById("wastage_kitchen_"+index);
  var strUser = e.options[e.selectedIndex].value;
  if(strUser)
  {
    $.ajax(
    {
      type:  "POST",
      url: sites_url+"/merchant/loadKitchenMasterChef",
      data: {id:id},

      success: function(result)
      {
        $("#wastage_chef_"+index).html("");
        var opts = $.parseJSON(result);
        $.each(opts, function(i,d)
        {
            if(+d!='')
            {
              $('#wastage_chef_'+index).append('<option value="'+i+'">'+d+'</option>');
            }
        });
      },
      error:function(data)
      {
        //alert("error");
      }
    });
  }
}

$(document).on("click", ".add-table-rate4", function() {
  var count = 0;
  //dump(count);
  //count for delete mismathch element ..//
  var table1 = document.getElementById("table0");
  var lastRowIndex1 = table1.rows.length - 1;
  var num1 = table1.rows[lastRowIndex1].cells.length;
  var x1 = table1.rows[lastRowIndex1].cells[num1 - 1].innerHTML;
  var c_1 = x1.split(" ")[5];
  var c_2 = c_1.split('"')[1];
  if (c_2) {
    count = +c_2 + 1;
    //alert(count);
  } else {
    count = 2;
  }
  //var table = document.getElementById("table0");
  ///var lastRowIndex = table.rows.length-1;
  // var num = table.rows[lastRowIndex].cells.length;
  // var x = table.rows[lastRowIndex].cells[num - 2].innerHTML;
  // var x_1=x.split(" ")[7];
  // var x_2=x_1.split(" ")[1];
  // var x_3=x_2.split(" ")[1];
  ///var id=x_2.split('"')[0];
  if (id == " ") {
    var lesscount = 1;
    //alert(id);
  } else {
    var lesscount = +id + 1;
    //alert(id);
  }
  //var lesscount=+count + 1;
  var html = '';
  html += "<tr class=\"shipping-row-" + count + "\">";
  html += "<td>";
  var params = "action=getIngredientsForStockEntry&index=" + count + "&currentController=merchant";
  var array;
  $.ajax({
    type: "POST",
    async: false,
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      html += data.details;
    },
    error: function() {
      busy(false);
    }
  });
  html += "</td>";
  html += "<td>";
  var params_unit = "action=getUnitforIngredients&index=" + count + "&currentController=merchant";
  $.ajax({
    type: "POST",
    async: false,
    url: ajax_url,
    data: params_unit,
    dataType: 'json',
    success: function(data) {
      html += data.details;
    },
    error: function() {
      busy(false);
    }
  });
  html += "</td>";
  html += "<td>";
  html += "<input class=\"form-control numeric_only\" id=\"qty\" type=\"text\" name=\"qty[]\"  placeholder=\"number of items\">";
  html += "</td>";
  html += "<td>";
  html += "<input class=\"form-control numeric_only\" id=\"required\"   type=\"checkbox\" name=\"required[]\"  value='1'>";
  html += "</td>";
  html += "<td>";
  html += "<a href=\"javascript:;\"  class=\"shipping-remove2 numeric only\" data-id=\"" + count + "\"><i class=\"fa fa-times\"></i></a>";
  html += "</td>";
  html += "</tr>";
  $('.table-shipping-rates1 tr:last').after(html);
});
$(document).on("click", ".shipping-remove2", function() {
  var id = $(this).data("id");
  $(".shipping-row-" + id).remove();
});



$(document).on("click", ".add_ingridents_list", function() {
  var i = +$('#ingridents_list >tbody >tr:last').attr('id') + 1;
  //ingredients value
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadIngredientsForStockEntry",
    success: function(data) {
      $("#ingredients" + i).html('<option value="">Select Ingredients</option>');
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        $("#ingredients" + i).append('<option value="' + v + '">' + k + '</option>');
      });
    },
    error: function(data) {
      busy(false);
    }
  });
  var html = '';
  html += "<tr class='shipping-row-" + i + "' id=" + i + ">";
  html += "<td>";
  html += "<select class='form-control' name='require_val[]' id='require_chk_" + i + "' data-validation='required'>";
  html += "<option value='1' selected='true'>Optional</option>";
  html += "<option value='2'>Mandatory</option>";
  html += "</select>";
  html += "</td>";
  html += "<td>";
  html += "<select class='select2 form-control' name='ingredients[]' onchange='ingredientsvalue(this.value," + i + ")' id='ingredients" + i + "' data-validation='required'>";
  html += "</select>";
  html += "</td>";
  html += "<td>";
  html += "<select class='form-control' name='units[]' id='units" + i + "' data-validation='required' onchange='js:ingredientsweight(this.value, " + i + " )'>";
  html += "<option selected='true' disabled='disabled'>Select Unit </option>";
  html += "</select>";
  html += "</td>";
  html += "<td>";
  html += "<input type='text' class='form-control' name='qty[]' id='qty" + i + "' placeholder='number of items' onkeypress='ingredients_qty(" + i + ",event)' data-validation='required' onblur='nutricalc_by_weight(" + i + ",event)'>";
  html += "</td>";
  html += "<td>";
  html += "<a href='javascript:;' class='cooking-rec-remove numeric only' data-id=" + i + "><i class='fa fa-times'></i></a>";
  html += "</td>";
  html += "<td>";
  html += "<input type='text' class='form-control' name='nutri_cal[]' id='nutri_cal" + i + "'>";
  html += "</td>";
  html += "</tr>";
  $('#ingridents_list >tbody >tr:last').after(html);
  //ingridents_list.select2();
  $("#ingredients"+i).select2();
});
$(document).on("click", ".cooking-rec-remove", function()
{
  var id = $(this).data("id");
  $(".shipping-row-" + id).remove();

  var tot_val=0;

  $('input[name="nutri_cal[]"]').map(function ()
  {
    var item_value=this.value;
    if(!this.value)
    {
      item_value=0;
    }
    tot_val = +tot_val+  +item_value;
  }).get();

  document.getElementById('total_calories').value=tot_val;
});
/*$(document).ready(function ()
{
  $("#idOfTextField").blur(function()
  {
    alert('hi');
  });

  // $("input[type=text]").blur(function ()
  // {
  //   $(this).val($(this).val().toUpperCase());
  // });
});*/
$(document).on("click", ".add_item_tbl_other_charges", function() {
  var i = +$('#table1 >tbody >tr:last').attr('id') + 1;
  var html = '';
  var oi = 0;
  var other_charges_name_val = [];
  var other_charges_value_val = [];
  var other_charges_i = $("input[name*='other_charges_name']").length;
  var other_charges_name = $("input[name*='other_charges_name']");
  var other_charges_value = $("input[name*='other_charges_value']");
  var other_charges_name_array = [];
  var other_charges_value_array = [];
  for (other_i = 0; other_i < other_charges_i; other_i++) {
    other_charges_name_array.push(other_charges_name.eq(other_i).val());
    other_charges_value_array.push(other_charges_value.eq(other_i).val());
  }
  var other_charges_len = other_charges_i + 1;
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadOtherCharges",
    success: function(data) {
      var opts = $.parseJSON(data);
      $.each(opts, function(k, v) {
        other_charges_name_val.push(k);
        other_charges_value_val.push(v);
        oi++;
      });
      if (oi == other_charges_len) {
        $("#other_charges_addmore").hide();
      }
      var other_charges_name_merge = other_charges_name_array.concat(other_charges_name_val);
      var other_charges_name_unique = other_charges_name_merge.filter(function(elem, index, self) {
        return index == self.indexOf(elem);
      });
      var other_charges_value_merge = other_charges_value_array.concat(other_charges_value_val);
      var other_charges_value_unique = other_charges_value_merge.filter(function(elem, index, self) {
        return index == self.indexOf(elem);
      });
      if ($('#table1 >tbody >tr:last').attr('id') == undefined) {
        html += "<tr class='shipping-row2-0' id='0'>";
        html += "<td>";
        html += "<input type='hidden' name='other_charges_name[]' id='other_charges_name0' value='" + other_charges_name_unique[other_charges_i] + "'>";
        html += "<input type='text' class='form-control valid' name='other_charges_value[]' id='other_charges_value0' value='" + other_charges_value_unique[other_charges_i] + "' readonly='readonly'>";
        html += "</td>";
        html += "<td>";
        html += "<select class='form-control valid distance_from2' data-validation='required' name='add[]' id='add0' onchange='add_extra_tax(0)'>";
        html += "<option value='add' selected='selected'>Add</option>";
        html += "<option value='minus'>Deduction</option>";
        html += "</select>";
        html += "</td>";
        html += "<td>";
        html += "<select class='form-control valid distance_from2' data-validation='required' name='percentage_flat[]' id='percentage_flat0' onchange='add_extra_tax(0)'>";
        html += "<option value='Flatt' selected='selected'>Flatt</option>";
        html += "<option value='Percentage'>Percentage</option>";
        html += "</select>";
        html += "</td>";
        html += "<td>";
        html += "<input class='form-control numeric_only' placeholder='enter the input' type='text' value='0' name='other_charges_amount[]' id='other_charges_amount0' onkeypress='Function_tax_amount(0,event)' onchange='add_extra_tax(0)'>";
        html += "</td>";
        html += "<td>";
        html += "<input class='form-control numeric_only' id='sub_total0' placeholder='' type='text' readonly='true' name='sub_total[]' value='0'>";
        html += "</td>";
        html += "<td>";
        html += "<a href='javascript:;' id='other-charges-remove0' class='other-charges-remove' data-id='0'><i class='fa fa-times'></i></a>";
        html += "</td>";
        html += "</tr>";
        $('#table1 >tbody >tr:last').after(html);
      } else {
        html += "<tr class='shipping-row2-" + i + "' id=" + i + ">";
        html += "<td>";
        html += "<input type='hidden' name='other_charges_name[]' id='other_charges_name" + i + "' value='" + other_charges_name_unique[other_charges_i] + "'>";
        html += "<input type='text' class='form-control valid' name='other_charges_value[]' id='other_charges_value" + i + "' value='" + other_charges_value_unique[other_charges_i] + "' readonly='readonly'>";
        html += "</td>";
        html += "<td>";
        html += "<select class='form-control valid distance_from2' data-validation='required' name='add[]' id='add" + i + "' onchange='add_extra_tax(" + i + ")'>";
        html += "<option value='add' selected='selected'>Add</option>";
        html += "<option value='minus'>Deduction</option>";
        html += "</select>";
        html += "</td>";
        html += "<td>";
        html += "<select class='form-control valid distance_from2' data-validation='required' name='percentage_flat[]' id='percentage_flat" + i + "' onchange='add_extra_tax(" + i + ")'>";
        html += "<option value='Flatt' selected='selected'>Flatt</option>";
        html += "<option value='Percentage'>Percentage</option>";
        html += "</select>";
        html += "</td>";
        html += "<td>";
        html += "<input class='form-control numeric_only' placeholder='enter the input' type='text' value='0' name='other_charges_amount[]' id='other_charges_amount" + i + "' onkeypress='Function_tax_amount(" + i + ",event)' onchange='add_extra_tax(" + i + ")'>";
        html += "</td>";
        html += "<td>";
        html += "<input class='form-control numeric_only' id='sub_total" + i + "' placeholder='' type='text' readonly='true' name='sub_total[]' value='0'>";
        html += "</td>";
        html += "<td>";
        html += "<a href='javascript:;' id='other-charges-remove" + i + "' class='other-charges-remove' data-id=" + i + "><i class='fa fa-times'></i></a>";
        html += "</td>";
        html += "</tr>";
        $('#table1 >tbody >tr:last').after(html);
      }
    },
    error: function(data) {
      busy(false);
    }
  });
});
$(document).on("click", ".other-charges-remove", function() {
  var id = $(this).data("id");
  $("#other_charges_addmore").show();
  if (id >= 0) {
    var tax_name = $("#tax_name").val();
    var add = $("#add" + id).val();
    var sub_total = $('#sub_total' + id).val();
    var total_other_charges = $("#total_other_charges").val();
    var total = $("#total").val();
    if (tax_name == "Exclusive") {
      if (add == "add") {
        total_other_charges = +total_other_charges - sub_total;
        total = +total - sub_total;
      } else {
        total_other_charges = +total_other_charges + +sub_total;
        total = +total + +sub_total;
      }
    } else if (tax_name == "Inclusive") {
      if (add == "add") {
        total_other_charges = +total_other_charges - sub_total;
      } else {
        total_other_charges = +total_other_charges + +sub_total;
      }
    } else {
      if (add == "add") {
        total_other_charges = +total_other_charges - sub_total;
        total = +total - sub_total;
      } else {
        total_other_charges = +total_other_charges + +sub_total;
        total = +total + +sub_total;
      }
    }
    $("#total_other_charges").val(total_other_charges);
    $("#total").val(total);
    $.ajax({
      type: "POST",
      url: sites_url + "/merchant/loadPrettyPrice",
      data: {
        total_other_charges: total_other_charges,
        total: total
      },
      success: function(result) {
        var opts = $.parseJSON(result);
        $("#total_other_charges_pretty").val(opts['total_other_charges']);
        $("#total_pretty").val(opts['total']);
      },
    });
  }
  $(".shipping-row2-" + id).remove();
});

function add_extra_tax(x) {
  var sub = document.getElementById('sub').value;
  var percentage_flat = $('#percentage_flat' + x).val();
  var other_charges_amount = $("#other_charges_amount" + x).val();
  var charge;
  var add_or_minus = document.getElementById('add' + x).value;
  if (percentage_flat == "Percentage") {
    if (add_or_minus == "add") {
      if (other_charges_amount) {
        charge = +(sub * other_charges_amount) / 100;
      }
    } else {
      if (other_charges_amount) {
        charge = +(sub * other_charges_amount) / 100;
      }
    }
  } else {
    if (add_or_minus == "add") {
      if (other_charges_amount) {
        charge = +other_charges_amount;
      }
    } else {
      if (other_charges_amount) {
        charge = +other_charges_amount;
      }
    }
  }
  $("#sub_total" + x).empty();
  $("#sub_total" + x).val(charge);
  var sub_total = Array();
  $('input[name="sub_total[]"]').each(function() {
    sub_total.push($(this).val());
  });
  var add = Array();
  $('select[name="add[]"] option:selected').each(function() {
    add.push($(this).val());
  });
  var other_charges_amount = Array();
  $('input[name="other_charges_amount[]"]').each(function() {
    other_charges_amount.push($(this).val());
  });
  var total_tax = document.getElementById("total_tax").value;
  var tax_name = $("#tax_name").val();
  var total_other_charges = 0;
  for (i = 0; i < sub_total.length; i++) {
    if (add[i] == "add") {
      sub = +sub + +sub_total[i];
      total_other_charges = +total_other_charges + +sub_total[i];
      //$("#total_other_charges").val(total_other_charges);
    } else {
      sub = +sub - +sub_total[i];
      total_other_charges = +total_other_charges - +sub_total[i];
      //$("#total_other_charges").val(total_other_charges);
    }
  }
  if (tax_name == "Exclusive") {
    sub = sub + +total_tax;
  } else if (tax_name == "Inclusive") {
    sub = sub + +0;
  } else {
    sub = sub + +0;
  }
  $("#total_other_charges").val(total_other_charges);
  $("#total").val(sub);
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/loadPrettyPrice",
    data: {
      total_other_charges: total_other_charges,
      sub: sub
    },
    success: function(result) {
      var opts = $.parseJSON(result);
      $("#total_other_charges_pretty").val(opts['total_other_charges']);
      $("#total_pretty").val(opts['sub']);
    },
  });
}
// function save_racord()
// {
//   var category_name = $("#category_name").val();
//   var category_description = $("#category_description").val();
//   var status = $("#status").val();
//
//   if(category_name=="")
//   {
//     alert('Category Name Required.');
//     return;
//   }
//
//   //var params="action=BySaveCategoryRecordCntrl&currentController=merchant";
//   var params = "action=bySaveCategoryRecordCntrl&currentController=merchant";
//   params += "&category_name="+category_name;
//   params += "&category_description="+category_description;
//   params += "&status="+status;
//   params += addValidationRequest();
//
//   // alert(params);
//   // return;
//
//   $.ajax(
//   {
//     type: "POST",
//     url: ajax_url,
//     data: params,
//     dataType: 'json',
//     success: function(data)
//     {
//       alert('welcome');
//       // alert(JSON.stringify(data));
//       // console.log(data);
//     },
//     error:function(data)
//     {
//       alert("error");
//     }
//   });
//
//   // $('#btnSave').text('saving...'); //change button text
//   // $('#btnSave').attr('disabled',true); //set button disable
//   //
//   // var url;
//   //
//   // if(save_method == 'add')
//   // {
//   //   url = "<?php //echo base_url();?>admin/master/SectionMaster/add_record_cntrl";
//   // }
//   // else if(save_method == 'update')
//   // {
//   //   url = "<?php //echo base_url();?>admin/master/SectionMaster/update_record_cntrl";
//   // }
//   //
//   // $.ajax(
//   // {
//   //   url : url,
//   //   type: "POST",
//   //   data: $('#form_master_add').serialize(),
//   //   dataType: "JSON",
//
//   //   success: function(data)
//   //   {
//   //     $.alert(data.message);
//   //
//   //     if(data.status)
//   //     {
//   //       $('#main_model').modal('hide');
//   //       reload_table("section_list");
//   //     }
//   //
//   //     $('#btnSave').text('save');
//   //     $('#btnSave').attr('disabled',false);
//   //   },
//   //   error: function (jqXHR, textStatus, errorThrown)
//   //   {
//   //     alert('Error adding / update data');
//   //
//   //     $('#btnSave').text('save');
//   //     $('#btnSave').attr('disabled',false);
//   //   }
//   // });
// }
/*function calculate2() {
  var sub_total = Array();
  $('input[name="sub_total[]"]').each(function() {
    sub_total.push($(this).val());
  });
  var add = Array();
  $('select[name="add[]"] option:selected').each(function() {
    add.push($(this).val());
  });
  var other_tax_amount = Array();
  $('input[name="other_charges_amount[]"]').each(function() {
    other_tax_amount.push($(this).val());
  });
  //alert(other_tax_amount);
  var sub = document.getElementById("sub").value;
  for (i = 0; i < sub_total.length; i++) {
    if (add[i] == "add") {
      //alert(sub_total[i]);
      sub = +sub + +sub_total[i];
      //alert("add="+sub);
      $("#total").val(sub);
    } else {
      sub = +sub - +sub_total[i];
      //alert("minus="+sub);
      $("#total").val(sub);
    }
  }
}*/
/*var row = Array();
function calculate() {
  var sub_total = 0;
  var qty = new Array();
  var unit_price = new Array();
  var tax_master_name = new Array();
  var tax_type = new Array();
  var tax_val = new Array();
  var amount1 = new Array();
  var i;
  var amt = Array();
  $('input[name="amount[]"]').each(function() {
    amt.push($(this).val());
  });
  //alert(JSON.stringify(amt));
  var sum = 0;
  for (var i = 0; i < amt.length; i++) {
    sum = sum + +amt[i];
  }
  $("#sub").val(sum);
  var count2 = document.getElementById('table1').rows.length;
  count2 = +count2 - 2;
  for (var i = 0; i <= count2; i++) {
    calculate2(i);
  }
}*/
$(document).on("click", ".stock-entry-remove", function() {
  var id = $(this).data("id");
  if (id >= 0) {
    var tax_name = $("#tax_name").val();
    var sub = $("#sub").val();
    var total_tax = $("#total_tax").val();
    var total = $("#total").val();
    var amount = $("#amount" + id).val();
    var tax_master_name = $("#tax_master_name" + id).val();
    var tax_master_type = tax_master_name.split(" ")[1];
    var tax_master_amount = tax_master_name.split(" ")[0];
    if (tax_name == "Exclusive") {
      if (tax_master_type == "Percentage") {
        sub = +sub + -amount;
        total_amount = +(+amount * +tax_master_amount) / 100;
        total_tax = +total_tax + -total_amount;
        total = +total + -amount + -total_amount;
      } else {
        sub = +sub + -amount;
        total_tax = +total_tax + -tax_master_amount;
        total = +total + -amount + -tax_master_amount;
      }
    } else if (tax_name == "Inclusive") {
      if (tax_master_type == "Percentage") {
        sub = +sub + -amount;
        var tax_rate = 100 + +(parseFloat(tax_master_amount));
        var inclusive_tax = +(amount * +tax_master_amount / +tax_rate);
        total_tax = +parseFloat(total_tax).toFixed(2) + -parseFloat(inclusive_tax).toFixed(2);
        total = +total + -amount;
      } else {
        sub = +sub + -amount;
        total_tax = +total_tax + -tax_master_amount;
        total = +total + -amount;
      }
    } else {
      sub = +sub + -amount;
      total_tax = 0;
      total = +total + -amount;
    }
    $("#sub").val(sub);
    $("#total_tax").val(total_tax);
    $("#total").val(total);
    $.ajax({
      type: "POST",
      url: sites_url + "/merchant/loadPrettyPrice",
      data: {
        sub: sub,
        total_tax: total_tax,
        total: total
      },
      success: function(result) {
        var opts = $.parseJSON(result);
        $("#sub_pretty").val(opts['sub']);
        $("#total_tax_pretty").val(opts['total_tax']);
        $("#total_pretty").val(opts['total']);
      },
    });
  }
  $(".shipping-row-" + id).remove();
});
/*$(document).on("click", ".other-tax-remove", function() {
  var id = $(this).data("id");
  $(".shipping-row2-" + id).remove();
  calculate2();
});*/
/*$(document).on("click", ".shipping-remove2", function() {
  var id = $(this).data("id");
  $(".shipping-row-" + id).remove();
  calculate();
});
$(document).on("click", ".shipping-remove1", function() {
  var id = $(this).data("id");
  $(".shipping-row-" + id).remove();
  calculate();
});*/
// Merchant access
$(document).on("click", "#addmore_person", function() {
  var person_lastid = $(".person:last").attr("id");
  var person_split_id = person_lastid.split("_");
  var person_index = Number(person_split_id[2]) + 1;
  $(".person:last").after('<div class="person" id="person_manage_' + person_index + '"></div>');
  var person_html = '';
  person_html += '<div class="row">';
  person_html += '<div class="col-md-2">';
  person_html += '<div class="form-group">';
  person_html += '<input type="text" name="fname[]" id="fname_' + person_index + '" value="" placeholder="First Name" class="form-control">';
  person_html += '</div>';
  person_html += '</div>';
  person_html += '<div class="col-md-2">';
  person_html += '<div class="form-group">';
  person_html += '<input type="text" name="lname[]" id="lname_' + person_index + '" value="" placeholder="Last Name" class="form-control">';
  person_html += '</div>';
  person_html += '</div>';
  person_html += '<div class="col-md-3">';
  person_html += '<div class="form-group">';
  person_html += '<input type="text" name="jobtitle[]" id="jobtitle_' + person_index + '" value="" placeholder="Last Name" class="form-control">';
  person_html += '</div>';
  person_html += '</div>';
  person_html += '<div class="col-md-3">';
  person_html += '<div class="form-group">';
  person_html += '<input type="text" name="phone[]" id="phone_' + person_index + '" value="" placeholder="Phone" class="form-control" maxlength="15">';
  person_html += '</div>';
  person_html += '</div>';
  person_html += '<div class="col-md-2">';
  person_html += '<div class="form-group">';
  person_html += '<button class="btn btn btn-danger person_remove" id="remove_' + person_index + '" type="button"><i class="fa fa-trash"></i></button>';
  person_html += '</div>';
  person_html += '</div>';
  person_html += '</div>';
  $("#person_manage_" + person_index).html(person_html);
});
$(document).on("click", ".person_remove", function() {
  var id = this.id;
  var split_id = id.split("_");
  var remove = Number(split_id[1]);
  $("#person_manage_" + remove).remove();
});
var access_checked_length = $(".admin-acess:checkbox:checked").length;
var access_length = $(".admin-acess").length;
if (access_checked_length == 0) {
  $(".uncheckall").prop("checked", true);
  $(".uncheckall").prop("disabled", true);
} else if (access_checked_length == access_length) {
  $(".checkall").prop("checked", true);
  $(".checkall").prop("disabled", true);
}
$(document).on("click", ".checkall", function() {
  var status = this.checked;
  if (this.checked == true) {
    $(".admin-acess:checkbox").prop("checked", true);
    $(".checkall").prop("disabled", true);
    $(".uncheckall").prop("checked", false);
    $(".uncheckall").prop("disabled", false);
  } else {
    $(".admin-acess:checkbox").prop("checked", false);
  }
});
$(document).on("click", ".uncheckall", function() {
  var status = this.checked;
  if (this.checked == true) {
    $(".admin-acess:checkbox").prop("checked", false);
    $(".checkall").prop("checked", false);
    $(".checkall").prop("disabled", false);
    $(".uncheckall").prop("disabled", true);
  } else {
    $(":checkbox").prop("checked", false);
  }
});
$(document).on("click", ".parent-access", function() {
  var status = this.checked;
  var thisid = $(this).prop("id");
  var thiscls = $(this).prop("class");
  var thiscls_split = thiscls.split(" ");
  var parent_checked_length = $(".parent-access:checkbox:checked").length;
  var parent_length = $(".parent-access").length;
  var main_checked_length = $(".main-access:checkbox:checked").length;
  var main_length = $(".main-access").length;
  if (parent_checked_length == parent_length && main_checked_length == main_length) {
    $(".checkall").prop("checked", true);
    $(".checkall").prop("disabled", true);
    $(".uncheckall").prop("checked", false);
    $(".uncheckall").prop("disabled", false);
  } else {
    $(".checkall").prop("checked", false);
    $(".checkall").prop("disabled", false);
  }
  //start this checked
  if (status == true) {
    $("." + thisid).prop("checked", true);
    $("#" + thiscls_split[0]).prop("checked", true);
    $(".uncheckall").prop("checked", false);
    $(".uncheckall").prop("disabled", false);
  } else {
    if ($("." + thiscls_split[0] + ":checkbox:checked").length == 1) {
      $("#" + thiscls_split[0]).prop("checked", false);
      if (main_checked_length == 1) {
        $(".uncheckall").prop("checked", true);
        $(".uncheckall").prop("disabled", true);
      }
    }
    $("." + thisid).prop("checked", false);
  }
  //end this checked
});
$(document).on("click", ".main-access", function() {
  var status = this.checked;
  var thisid = $(this).prop("id");
  var thiscls = $(this).prop("class");
  var thiscls_split = thiscls.split(" ");
  var main_checked_length = $("." + thiscls_split[1] + ":checkbox:checked").length;
  var main_length = $("." + thiscls_split[1]).length;
  //admin-acess length
  if (main_checked_length == 0) {
    $(".checkall").prop("checked", false);
    $(".checkall").prop("disabled", false);
    $(".uncheckall").prop("checked", true);
    $(".uncheckall").prop("disabled", true);
  } else if (main_checked_length == main_length) {
    $(".checkall").prop("checked", true);
    $(".checkall").prop("disabled", true);
    $(".uncheckall").prop("checked", false);
    $(".uncheckall").prop("disabled", false);
  } else {
    $(".checkall").prop("checked", false);
    $(".checkall").prop("disabled", false);
  }
  //end admin-acess length*/
  //start this checked
  if (status == true) {
    $("." + thisid).prop("checked", true);
    $("#" + thiscls_split[0]).prop("checked", true);
    $(".uncheckall").prop("checked", false);
    $(".uncheckall").prop("disabled", false);
  } else {
    $("." + thisid).prop("checked", false);
  }
  //end this checked
});
if ($(".mobile_inputs_pos").exists()) {
  if ($("#mobile_country_code").exists()) {
    $(".mobile_inputs_pos").intlTelInput({
      autoPlaceholder: false,
      defaultCountry: $("#mobile_country_code").val(),
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: true,
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  } else {
    $(".mobile_inputs_pos").intlTelInput({
      autoPlaceholder: false,
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: false,
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  }
}

function loader(action, event, msg) {
  if (action == true) {
    busyLoader(msg);
    $.Incipit('show');
  } else if (action == false) {
    setTimeout(function() {
      $.Incipit('hide');
    });
  }
}

function busyLoader(msg) {
  $('body').IncipitInit({
    backgroundColor: "rgba(92, 108, 197, 0.83)",
    icon: "solid-snake",
    note: true,
    noteCustom: msg,
    logo: true,
    logoSrc: '/restro_hybrid/assets/images/logo-white.png'
  });
}
if ($(".mobile_inputs_pos").exists()) {
  if ($("#restaurant_phone").exists()) {
    $(".mobile_inputs_pos").intlTelInput({
      autoPlaceholder: false,
      defaultCountry: $("#restaurant_phone").val(),
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: true,
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  } else {
    $(".mobile_inputs_pos").intlTelInput({
      autoPlaceholder: false,
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: false,
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  }
  if ($("#contact_phone").exists()) {
    $(".mobile_inputs_pos").intlTelInput({
      autoPlaceholder: false,
      defaultCountry: $("#contact_phone").val(),
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: true,
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  } else {
    $(".mobile_inputs_pos").intlTelInput({
      autoPlaceholder: false,
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: false,
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  }
}

function loader(action,event,msg)
{
  if(action == true)
  {
    busyLoader(msg);
    $.Incipit('show');
  }
  else if(action == false)
  {
    setTimeout(function()
    {
      $.Incipit('hide');
    });
  }
}

function busyLoader(msg)
{
  $('body').IncipitInit(
  {
    backgroundColor : "rgba(92, 108, 197, 0.83)",
    icon    : "solid-snake",
    note    : true,
    logo    : true,
    logoSrc : sites_url+"/assets/images/logo-white.png",
    noteCustom: msg
  });
}
