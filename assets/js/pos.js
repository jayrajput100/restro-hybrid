/*version 1.0.6*/
/*version 1.0.7*/
/*version 1.0.8*/
var $ = jQuery.noConflict();
var locations;
var global_plot_marker = [];
jQuery.fn.exists = function() {
  return this.length > 0;
}

jQuery(document).ready(function() {
  var imported = document.createElement('script');
  imported.src = '';
  document.head.appendChild(imported);
  //document.write('<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/TimeCircles.js" ></script>');

  jQuery(".mdate").datepicker({
    dateFormat: 'yy-mm-dd',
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
  jQuery(".mdate2").datepicker({
    dateFormat: 'yy-mm-dd',
    changeMonth: true,
    changeYear: true,
    //minDate: 0,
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

  jQuery("#date_booking").datepicker({
    dateFormat: 'yy-mm-dd',
    changeMonth: true,
    changeYear: true,
    minDate: 1,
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
  });

  jQuery('.timepick').timepicker({
    /*showPeriod: true,
    showLeadingZero: true*/
    hourText: js_lang.Hour,
    minuteText: js_lang.Minute,
    amPmText: [js_lang.AM, js_lang.PM],
  });

  jQuery('#booking_time').timepicker({
    /*showPeriod: true,
    showLeadingZero: true*/
  });
});


function button_event(val_btn) {
  stop();
  var item_status;
  var item = val_btn.split('-');
  var order_id = item[0];
  var item_id = item[1];
  var status = item[2];
  var chef_id;
  var qty;
  if (status == "Assign") {
    item_status = "Accept";
    chef_id = item[3];
    qty = 0;
  } else if (status == "Accept") {
    item_status = "Prepared";
    qty = item[3];
    chef_id = item[4];
    //alert(qty);
  }
  var params = "action=update_Order&currentController=merchant&order_id=" + order_id + "&item_id=" + item_id + "&item_status=" + item_status + "&qty=" + qty + "&chef_id=" + chef_id;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //location.reload();
    },
    error: function(data) {
      //alert("Error");
    }
  });
  start();
}

function add_qty(val_btn) {
  stop();
  var item_status;
  var item = val_btn.split('-');
  var order_id = item[0];
  var item_id = item[1];
  var status = item[2];
  var chef_id;
  var qty;
  qty = item[3];
  chef_id = item[4];
  var params = "action=updateOneAddKotItem&currentController=merchant&order_id=" + order_id + "&item_id=" + item_id + "&qty=" + qty + "&chef_id=" + chef_id;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //location.reload();
      //alert(data.details);
    },
    error: function(data) {
      //alert("Error");
    }
  });
  start();
}

function deduct_qty(val_btn) {
  stop();
  var item_status;
  var item = val_btn.split('-');
  var order_id = item[0];
  var item_id = item[1];
  var status = item[2];
  var chef_id;
  var qty;
  qty = item[3];
  chef_id = item[4];
  var params = "action=updateOneDeductKotItem&currentController=merchant&order_id=" + order_id + "&item_id=" + item_id + "&qty=" + qty + "&chef_id=" + chef_id;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //location.reload();
      //alert(data.details);
    },
    error: function(data) {
      //alert("Error");
    }
  });
  start();
}

function clear_elements(ele) {
  $("#" + ele).find(':input').each(function() {
    switch (this.type) {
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
  form: '#forms-search',
  onError: function() {},
  onSuccess: function() {
    return true;
  }
});
$.validate({
  language: jsLanguageValidator,
  form: '#form-signup',
  onError: function() {},
  onSuccess: function() {
    form_submit('form-signup');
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
  form: '#frm-resume-signup',
  onError: function() {},
  onSuccess: function() {
    form_submit('frm-resume-signup');
    return false;
  }
});
$.validate({
  language: jsLanguageValidator,
  form: '#frm-book',
  onError: function() {},
  onSuccess: function() {
    form_submit('frm-book');
    return false;
  }
});
/*$.validate({
  form : '#frm-fooditem',
  onError : function() {
  },
  onSuccess : function() {
    alert('d2');
    form_submit('frm-fooditem');
    return false;
  }
});*/
$.validate({
  language: jsLanguageValidator,
  form: '#frm-delivery',
  onError: function() {},
  onSuccess: function() {
    form_submit('frm-delivery');
    return false;
  }
});


function customerVerification(id) {
  var params = "action=customerVerification&currentController=store&id=" + id + "&tbl=customerVerification";
  open_fancy_box(params);
}

function busy(e) {
  if (e) {
    $("body").before("<div class=\"preloader\"><svg class=\"circular\" viewBox=\"25 25 50 50\"><circle class=\"path\" cx=\"50\" cy=\"50\" r=\"20\" fill=\"none\" stroke-width=\"2\" stroke-miterlimit=\"10\"/></svg></div>")
  } else {
    setTimeout(function() {
      $(".preloader").remove();
    }, 500);
  }
}

function scroll(id) {
  if ($('#' + id).is(':visible')) {
    $('html,body').animate({
      scrollTop: $("#" + id).offset().top - 100
    }, 'slow');
  }
}

function scroll_class(id) {
  if ($('.' + id).is(':visible')) {
    $('html,body').animate({
      scrollTop: $("." + id).offset().top - 100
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



function addValidationRequest() {
  var params = '';
  params += "&yii_session_token=" + yii_session_token;
  params += "&YII_CSRF_TOKEN=" + YII_CSRF_TOKEN;
  return params;
}



function form_submit(formid) {

  rm_notices();
  if (formid) {
    var form_id = formid;
  } else {
    var form_id = $("form").attr("id");
  }

  var btn = $('#' + form_id + ' input[type="submit"]');
  var btn_cap = btn.val();
  btn.attr("disabled", true);
  btn.val(js_lang.processing);
  // busy(true);
  var params = $("#" + form_id).serialize();
  params += "&currentController=" + $("#currentController").val();
  var action = $('#' + form_id).find("#action").val();
  if (action == "placeOrder") {
    params += "&cc_id=" + $(".cc_id:checked").val();
  }

  if (action == "merchantPayment") {
    params += "&cc_id=" + $(".cc_id:checked").val();
  }

  if (action == "addReviews") {
    if ($("#initial_review_rating").val() == "") {
      uk_msg(js_lang.trans_1);
      //busy(false);
      btn.attr("disabled", false);
      btn.val(btn_cap);
      return;
    }
  }

  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      btn.attr("disabled", false);
      btn.val(btn_cap);
      if (data.code == 1) {
        if (action == "placeOrderPOS") {
          clearClientDetail();
          clearCart();
          order_count();
        }
        if(action=="updateOrder")
        {
          close_fb();
        }
        $("#" + form_id).before("<p class=\"uk-alert uk-alert-success\">" + data.msg + "</p>");
        setTimeout(function() {
          $(".uk-alert-success").fadeOut();
        }, 4000);

        if ($("#redirect").length >= 1) {
          if (typeof data.details === "undefined" || data.details == null) {
            window.location.replace($("#redirect").val());
          } else {
            window.location.replace($("#redirect").val() + "/id/" + data.details);
          }
        }

        if (action == "subscribeNewsletter") {
          $("#subscriber_email").val("");
        }

        if (action == "bookATable" || action == "bankDepositVerification") {
          clear_elements('frm-book');
        }

        if (action == "bankDepositVerification") {
          clear_elements('forms');
        }

        if (action == "addToCart") {
          close_fb();
          load_item_cart();
        }
        if (action == "addToPosCart") {
          load_item_cart();
          $('#pos_modal').modal('hide');
        }

        if (action == "addDiscountCart") {
          load_item_cart();
          $('#pos_modal').modal('hide');
        }
        //busy(false);
        if (action == "customerAdd") {
          //busy(false);
          var id = data.details;
          customerVerification(id);
        }

        if (action == "searchCustomer") {
          close_fb();
          $(".customer").html(data.details.html);
        }
        if (action == "searchCustomer") {
          close_fb();
          $(".customer").html(data.details.html);
        }

        if (action == "SelectDeliveryAddress") {
          loadcustomerCart();
          /*loadcustomer(data.details);
          loadCustomerDetials(data.details);*/
          $('#pos_modal').modal('hide');
        }
        if (action == "SelectDineTable") {
          loadcustomerCart();
          //loadcustomer(data.details);
          //loadCustomerDetials(data.details);
          $('#pos_modal').modal('hide');
        }
        if (action == "Selectpickup") {
          loadcustomerCart();
          //loadcustomer(data.details);
          //loadCustomerDetials(data.details);
          $('#pos_modal').modal('hide');
        }

        if (action == "addCreditCard") {
          load_cc_list();
        }
        if (action == "addCreditCardMerchant") {
          load_cc_list_merchant();
        }
        if (action == "placeOrder") {
          if (data.details.payment_type == "pyp") {
            window.location.replace(sites_url + "/store/paypalInit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "stp") {
            window.location.replace(sites_url + "/store/stripeInit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "mcd") {
            window.location.replace(sites_url + "/store/mercadoInit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "pyl") {
            window.location.replace(sites_url + "/store/paylineinit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "ide") {
            window.location.replace(sites_url + "/store/sisowinit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "payu") {
            window.location.replace(sites_url + "/store/payuinit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "pys") {
            window.location.replace(sites_url + "/store/payserainit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "bcy") {
            window.location.replace(sites_url + "/store/bcyinit/id/" + data.details.order_id);
          } else if (data.details.payment_type == "epy") {
            window.location.replace(sites_url + "/store/epyinit/id/" + data.details.order_id);
          } else {
            window.location.replace(sites_url + "/store/receipt/id/" + data.details.order_id);
          }
        }
        if (action == "clientLoginModal") {
          load_top_menu();
          close_fb();
        }
        if (action == "clientRegistrationModal") {
          load_top_menu();
          close_fb();
        }
        if (action == "addReviews") {
          uk_msg(data.msg);
          load_reviews();
          load_ratings();
          $(".write-review").addClass("active");
          $(".review-content-wrap").slideToggle("fast");
        }
        if (action == "updateReview") {
          load_reviews();
          close_fb();
        }
        if (action == "paypalCheckoutPayment") {
          window.location.replace(sites_url + "/store/receipt/id/" + data.details.order_id);
        }
        /*merchant signup*/
        if (action == "merchantSignUp") {
          window.location.replace(sites_url + "/store/merchantSignup/Do/step3/token/" + data.details);
        }
        if (action == "merchantSignUp2") {
          window.location.replace(sites_url + "/store/merchantSignup/Do/thankyou2/token/" + data.details);
        }
        if (action == "merchantPayment") {
          if ($("#renew").val() == 1 && $("#payment_opt:checked").val() == "ccr") {
            window.location.replace(sites_url + "/store/renewSuccesful");
          } else {
            if ($("#merchant_email_verification").val() == "yes") {
              window.location.replace(sites_url + "/store/merchantSignup/Do/thankyou2/token/" + data.details);
            } else {
              switch ($("#payment_opt:checked").val()) {
                case "pyp":
                case "stp":
                case "mcd":
                case "pyl":
                case "ide":
                case "payu":
                case "obd":
                case "pys":
                case "bcy":
                case "epy":
                window.location.replace(data.details);
                break;
                default:
                window.location.replace(sites_url + "/store/merchantSignup/Do/step4/token/" + data.details);
                break;
              }
            }
          }
        }
        if (action == "merchantPaymentPaypal") {
          if ($("#renew").val() == 1) {
            window.location.replace(sites_url + "/store/renewSuccesful");
          } else {
            if ($("#merchant_email_verification").val() == "yes") {
              window.location.replace(sites_url + "/store/merchantSignup/Do/thankyou2/token/" + data.details);
            } else {
              window.location.replace(sites_url + "/store/merchantSignup/Do/step4/token/" + data.details);
            }
          }
        }
        if (action == "activationMerchant") {
          window.location.replace(sites_url + "/store/merchantSignup/Do/thankyou1/token/" + data.details);
        }
        if (action == "changePassword") {
          $(".change-pass-btn").attr("disabled", true);
          $(".change-pass-btn").css({
            "opacity": "0.5"
          });
        }
        if (action == "merchantResumeSignup") {
          window.location.replace(data.details);
          return;
        }
        if (action == "setAddress") {
          //console.debug("setAddress");
          window.location.reload();
          return;
        }
      } else {
        //busy(false);
        uk_msg_warning(data.msg);
        if(action == "placeOrderPOS"){
          $("#"+data.details).focus();
        }

      }
    },
    error: function(data) {

      btn.attr("disabled", false);
      btn.val(btn_cap);
      //$("#" + form_id).before("<p class=\"uk-alert uk-alert-danger\">ERROR:</p>");
     // $("#" + form_id).before("<p class=\"uk-alert uk-alert-danger\">ERROR</p>");
      //setTimeout(function() {
     //   $(".uk-alert-danger").fadeOut();
     // }, 4000);
      //scroll_class('uk-alert');
      uk_msg_warning("ERROR");
      //alert(JSON.stringify(data));
    }
  });
}


function loadcustomer(details) {
  var cust_data = '';
  $("h5").addClass("text-white").removeClass('text-danger');

  cust_data += '<input type="hidden" name="client_id" id="client_id" value=' + details.client_id + '>'
  cust_data += '<input type="hidden" name="client_name" id="client_name" value="' + details.client_name + '">'
  cust_data += '<input type="hidden" class="form-control text-danger" name="mobile_no" id="mobile_no" value="' + details.contact_phone + '">'
  cust_data += '<input type="hidden" name="order_type" id="order_type" value=' + details.order_type + '>'

  cust_data += '<div class="d-flex flex-wrap">'
  cust_data += '<div class="ml-auto">'
  cust_data += '<ul class="list-inline">'
  cust_data += '<li><h6><a class="text-muted" data-toggle="tooltip" data-placement="top" title="Customer Name"><i class="fa fa-user m-r-10 "></i> ' + details.client_name + '</a></h6></li>'
  cust_data += '<li><h6><a class="text-muted" data-toggle="tooltip" data-placement="top" title="Customer Mobile"><i class="fa fa-phone font-10 m-r-10"></i> ' + details.contact_phone + '</a></h6></li>'
  cust_data += '</ul>'
  cust_data += '</div>'
  cust_data += '</div>'

  cust_data += '<table class="table no-border lite-padding">'
  cust_data += '<tbody>'
  cust_data += '<tr>'
  cust_data += '<td>Order Type</td>'
  cust_data += '<td class="font-medium">' + details.order_type + '</td>'
  cust_data += '<tr>'

  if (details.order_type == 'dinein') {
    cust_data += '<input type="hidden" name="current_table_floor" id="current_table_floor" value=' + details.floorid_table.floor_id + '>'
    cust_data += '<input type="hidden" name="current_table_id"    id="current_table_id" value=' + details.floorid_table.table_id + '>'
    cust_data += '<input type="hidden" name="current_table_capacity" id="current_table_capacity" value=' + details.floorid_table.table_seat + '>'

    cust_data += '<tr>'
    cust_data += '<td>Floor Name</td>'
    cust_data += '<td class="font-medium">' + details.floorid_table.floor_name + '</td>'
    cust_data += '<tr>'

    cust_data += '<tr>'
    cust_data += '<td>Table Name</td>'
    cust_data += '<td class="font-medium">' + details.floorid_table.table_name + '</td>'
    cust_data += '<tr>'

    cust_data += '<tr>'
    cust_data += '<td>Table Capacity</td>'
    cust_data += '<td class="font-medium">' + details.floorid_table.table_seat + '</td>'
    cust_data += '<tr>'

    cust_data += '<tr>'
    cust_data += '<td>No of Person</td>'
    cust_data += '<td class="font-medium"><input name="txt_noofperson" id="txt_noofperson" class="form-control" onkeypress="return onlyNumbers();" placeholder="No of Person"></td>'
    cust_data += '<tr>'

    cust_data += '<tr>'
    cust_data += '<td>Special Instructions</td>'
    cust_data += '<td class="font-medium"><textarea name="dinein_order_instruction" id="dinein_order_instruction" class="form-control" placeholder="Special Instructions..."  cols="80" rows="2"></textarea></td>'
    cust_data += '<tr>'
  } else if (details.order_type == 'delivery') {
    cust_data += '<input type="hidden" name="delivery_address_id" id="delivery_address_id" value=' + details.select_address.id + '>'
    cust_data += '<input type="hidden" name="order_delivery_date" id="order_delivery_date" value=' + details.order_delivery_date + '>'
    cust_data += '<input type="hidden" name="order_delivery_time" id="order_delivery_time" value=' + details.order_delivery_time + '>'

    cust_data += '<tr>'
    cust_data += '<td>Date / Time</td>'
    cust_data += '<td class="font-medium">' + details.order_delivery_date + ' - ' + details.order_delivery_time + '</td>'
    cust_data += '<tr>'

    cust_data += '<tr>'
    cust_data += '<td>Address</td>'
    cust_data += '<td class="font-medium"><p>' + details.select_address.location_name + '<br>' +
    details.select_address.street + '<br>' +
    details.select_address.city + '<br>' +
    details.select_address.state + '<br>' +
    details.select_address.country_code + ' - ' + details.select_address.zipcode + '</p></td>'
    cust_data += '<tr>'
    cust_data += '<tr>'
    cust_data += '<td>Special Instructions</td>'
    cust_data += '<td class="font-medium"><textarea name="delivery_order_instruction" id="delivery_order_instruction" class="form-control" placeholder="Special Instructions"  cols="80" rows="2"></textarea></td>'
    cust_data += '<tr>'
  } else if (details.order_type == 'pickup') {
    cust_data += '<tr>'
    cust_data += '<td>Special Instructions</td>'
    cust_data += '<td class="font-medium"><textarea name="pickup_order_instruction" id="pickup_order_instruction" class="form-control" placeholder="Special Instructions..."  cols="80" rows="2"></textarea></td>'
    cust_data += '<tr>'
  }

  cust_data += '</tbody>'
  cust_data += '</table>'
  cust_data += '</div>'

  $('#pos_modal').modal('hide');
  $('#loadcustomer').html(cust_data);
  $('[data-toggle="tooltip" data-placement="top"]').tooltip();

}

function formatPhoneNumber(phoneNumberString) {
  var cleaned = ('' + phoneNumberString).replace(/\D/g, '')
  var match = cleaned.match(/^(1|)?(\d{3})(\d{3})(\d{4})$/)
  if (match) {
    var intlCode = (match[1] ? '+1 ' : '')
    return [intlCode, '(', match[2], ') ', match[3], '-', match[4]].join('')
  }
  return null
}


function loadCustomerDetials(details) {

  var cust_data = '';
  $("h5").addClass("text-white").removeClass('text-danger');

  cust_data += '<input type="hidden" name="client_id" id="client_id" value=' + details.client_id + '>';
  cust_data += '<input type="hidden" name="client_name" id="client_name" value="' + details.client_name + '">';
  cust_data += '<input type="text" name="mobile_no" id="mobile_no" value=' + details.contact_phone + '>';
  cust_data += '<input type="hidden" name="order_type" id="order_type" value=' + details.order_type + '>';

  cust_data += '<div class="d-flex flex-wrap">'
  cust_data += '<div class="ml-auto align-self-right">'
  cust_data += '<ul class="list-style-none">'
  cust_data += '<li><b><h6 class="card-title text-white m-b-0"><i class="fa fa-user"></i> ' + details.client_name + '</h6></b></li>'
  cust_data += '<li><small class="text-white number_get"><i class="fa fa-phone" ></i> ' + details.contact_phone + '</small></li>'
  cust_data += '</ul>'
  cust_data += '</div>'
  cust_data += '</div>'


  cust_data += '<div class="form-row m-t-5">'
  cust_data += '<div class="col-md-5"><label class="text-white">Order Type </label></div>'
  cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
  cust_data += '<div class="col-md-6"><label class="text-white">' + details.order_type + '</label></div>'
  cust_data += '</div>'

  if (details.order_type == 'dinein') {
    //alert(details.floorid_table.table_id);
    cust_data += '<input type="hidden" name="current_table_floor" id="current_table_floor" value=' + details.floorid_table.floor_id + '>'
    cust_data += '<input type="hidden" name="current_table_id"    id="current_table_id" value=' + details.floorid_table.table_id + '>'
    cust_data += '<input type="hidden" name="current_table_capacity" id="current_table_capacity" value=' + details.floorid_table.table_seat + '>'

    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Floor Name </label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><label class="text-white">' + details.floorid_table.floor_name + '</label></div>'
    cust_data += '</div>'


    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Table Name </label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><label class="text-white">' + details.floorid_table.table_name + '</label></div>'
    cust_data += '</div>'


    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Table Capacity </label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><label class="text-white">' + details.floorid_table.table_seat + '</label></div>'
    cust_data += '</div>'


    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">No of Person </label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><input name="txt_noofperson" id="txt_noofperson" class="form-control" onkeypress="return onlyNumbers();" placeholder="No of Person"></div>'
    cust_data += '</div>'


    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Special Instructions</label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><textarea name="dinein_order_instruction" id="dinein_order_instruction" class="form-control" placeholder="Special Instructions..."  cols="80" rows="2"></textarea></div>'
    cust_data += '</div>'

  } else if (details.order_type == 'delivery') {
    cust_data += '<input type="hidden" name="delivery_address_id" id="delivery_address_id" value=' + details.select_address.id + '>'
    cust_data += '<input type="hidden" name="order_delivery_date" id="order_delivery_date" value=' + details.order_delivery_date + '>'
    cust_data += '<input type="hidden" name="order_delivery_time" id="order_delivery_time" value=' + details.order_delivery_time + '>'


    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Date / Time</label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><label class="text-white">' + details.order_delivery_date + ' - ' + details.order_delivery_time + '</label></div>'
    cust_data += '</div>'

    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Address</label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><label class="text-white"><p>' + details.select_address.location_name + '<br>' +
    details.select_address.street + '<br>' +
    details.select_address.city + '<br>' +
    details.select_address.state + '<br>' +
    details.select_address.country_code + ' - ' + details.select_address.zipcode + '</p></label>'

    cust_data + '</div>'
    cust_data += '</div>'

    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Special Instructions</label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><textarea name="delivery_order_instruction" id="delivery_order_instruction" class="form-control" placeholder="Special Instructions"  cols="80" rows="2"></textarea></div>'
    cust_data += '</div>'
  } else if (details.order_type == 'pickup') {
    cust_data += '<div class="form-row m-t-5">'
    cust_data += '<div class="col-md-5"><label class="text-white">Special Instructions</label></div>'
    cust_data += '<div class="col-md-1"><label class="text-white">:</label></div>'
    cust_data += '<div class="col-md-6"><textarea name="pickup_order_instruction" id="pickup_order_instruction" class="form-control" placeholder="Special Instructions..."  cols="80" rows="2"></textarea></div>'
    cust_data += '</div>'

  }
  cust_data += '</div>'
  $('#pos_modal').modal('hide');
  $('#customer_deatil').html(cust_data);
}

function select_deliveryAddress(id) {
  var order_delivery_date = $("#order_delivery_date").val();
  var order_delivery_time = $("#order_delivery_time").val();

  if (order_delivery_date.length == 0) {
    uk_msg_warning('Plase select Delivery Date');
  } else if (order_delivery_time.length == 0) {
    uk_msg_warning('Plase select Delivery time');
  } else {
    var client_id = $("#client_id_page").val();
    var mobile_no = $("#mobile_no_page").val();
    var order_type = $("#order_type_page").val();
    var client_name = $("#client_name_page").val();
    var multiple_client_id = id;
    var form = $('<form action="" method="post">' +
      '<input type="hidden" id="id" name="order_type" value="delivery"/>' +
      '<input type="hidden" id="client_id" name="client_id" value="' + client_id + '"/>' +
      '<input type="hidden" id="mobile_no" name="mobile_no" value="' + mobile_no + '"/>' +
      '<input type="hidden" id="client_name" name="client_name" value="' + client_name + '"/>' +
      '<input type="hidden" id="multiple_client_id"  name="multiple_client_id" value="' + multiple_client_id + '"/>' +
      '<input type="hidden" id="order_delivery_date" name="order_delivery_date" value="' + order_delivery_date + '"/>' +
      '<input type="hidden" id="order_delivery_time" name="order_delivery_time" value="' + order_delivery_time + '"/>' +
      '<input type="hidden" id="store_value" name="store_value" value="' + client_id + '/' + mobile_no + '">' +
      '</form>');
    $('body').append(form);
    $(form).submit();
    clearClientDetail();
  }
}

function onlyNumbers(evt) {
  var e = event || evt; // for trans-browser compatibility
  var charCode = e.which || e.keyCode;

  if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;

  return true;
}

var otable;
jQuery(document).ready(function() {
  if ($('#table_list').is(':visible')) {
    table();
  }
  if ($('.chosen').is(':visible')) {
    //$(".chosen").chosen();
    $(".chosen").chosen({
      allow_single_deselect: true,
      no_results_text: js_lang.trans_33,
      placeholder_text_single: js_lang.trans_32,
      placeholder_text_multiple: js_lang.trans_32
    });
  }
  if ($('.icheck').is(':visible')) {
    $('.icheck').iCheck({
      checkboxClass: 'icheckbox_minimal',
      radioClass: 'iradio_flat'
    });
  }
  if ($('#bar-rating').is(':visible')) {
    $('#bar-rating').barrating('show', {
      initialRating: $("#initial_rating").val(),
      showValues: false,
      showSelectedRating: true,
      onSelect: function(value, text) {
        if ($('#review_content').is(':visible')) {
          $("#initial_review_rating").val(value)
        } else {
          $("#initial_review_rating").val(value)
          add_rating(value, $("#merchant_id").val());
        }
      }
    });
    var x = 1;
    $(".br-widget a").each(function(index) {
      $(this).addClass("level-" + x++);
    });
  }

  $("#table_list").on({
    mouseenter: function() {
      $(this).find(".options").show();
    },
    mouseleave: function() {
      $(this).find(".options").hide();
    }
  }, 'tbody tr');
  $(document).on("click", ".menu-category", function() {
    var i = $(this).find("i");
    if (i.hasClass("fa-chevron-up")) {
      i.removeClass("fa-chevron-up");
      i.addClass("fa-chevron-down");
    } else {
      i.addClass("fa-chevron-up");
      i.removeClass("fa-chevron-down");
    }
    var parent = $(this).parent();
    var ul = parent.find("ul");
    ul.slideToggle("fast");
  });
  /*$(document).ready(function() {
  $('.nitiraj').click(function() {
    alert("Hiii");
    event.preventDefault(); //stop browser to take action for clicked anchor
    //get displaying tab content jQuery selector
    var active_tab_selector = $('.nav-tabs > li.nav-item > a').attr('href');
    //alert(active_tab_selector);
    //find actived navigation and remove 'active' css
    var actived_nav = $('.nav-tabs > li.active');
    // actived_nav.removeClass('active');
    //add 'active' css into clicked navigation
    //$(this).parents('li').addClass('active');
    //hide displaying tab content
    //$(active_tab_selector).removeClass('active');
    //$(active_tab_selector).addClass('hide');
    //show target tab content
    var target_tab_selector = $(this).attr('href');
    //$(target_tab_selector).removeClass('hide');
    //$(target_tab_selector).addClass('active');
  });
  });

  function getSelectedTabId() {
  $("#tabs .ui-tabs-panel:visible").attr("id");
  }
  $(function() {
  $("#floor_tabs").tabs();
  //update the display of the selected id
  $("#tabs").click(function(e) {
    alert("Hiii");
    $("#idDisplay").text(getSelectedTabId());
  });
  //initalize the selected id display
  $("#tabs").click();
  });
  */
  function validateEmail(sEmail) {
    var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
    if (filter.test(sEmail)) {
      return true;
    } else {
      return false;
    }
  }
  $(document).on("click", "#passwordShow", function() {
    $(this).toggleClass("fa-eye fa-eye-slash");

    var x = document.getElementById("password");

    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
  });



  $(document).on("click", ".frm_customer", function()
  {
    //busy(true);
    var first_name = $('#f_name').val();
    var last_name = $('#l_name').val();
    var email_address = $('#email_address').val();
    var password = $('#password').val();
    var contact_phone = $('#contact_no').val().replace(/\s/g, '');
    var route = $('#route').val();
    var autocomplete = $('#autocomplete').val();
    var street_number = $('#street_number').val();
    var zipcode = $('#postal_code').val();
    var locality = $('#locality').val();
    var state = $('#administrative_area_level_1').val();
    var country = $('#country').val();
    var save_address = $("#save_address").prop("checked") ? 1 : 0;

    if ($.trim(first_name).length == 0) {
      uk_msg_warning(' Please enter first name');
      //$("#f_name").focus();
    } else if ($.trim(last_name).length == 0) {
      uk_msg_warning(' Please enter last name ');
      $("#l_name").focus();
    } else if ($.trim(email_address).length == 0) {
      uk_msg_warning('Please enter email id ');
      $("#email_address").focus();
    } else if (!(validateEmail(email_address))) {
      uk_msg_warning(' Invalid email id');
      $("#email_address").focus();
    } else if ($.trim(password).length == 0) {
      uk_msg_warning('Please enter password ');
      $("#password").focus();
    } else if ($.trim(contact_phone).length == 0) {
      uk_msg_warning('Please enter contact number');
      $("#contact_no").focus();
    }
    /* else if (!(validatePhone(contact_phone))) {
      uk_msg_warning(' Invalid mobile no ');
      $('#contact_no').val('');
      $("#contact_no").focus();
    } */
    else if ($.trim(autocomplete).length == 0) {
      uk_msg_warning(' Please saerch your area ');
      $("#autocomplete").focus();
    } else if ($.trim(street_number).length == 0) {
      uk_msg_warning('Please enter street address');
      $("#street_number").focus();
    } else if ($.trim(route).length == 0) {
      uk_msg_warning('Please enter area ');
      $("#route").focus();
    } else if ($.trim(locality).length == 0) {
      uk_msg_warning(' Please enter city name');
      $("#locality").focus();
    } else if ($.trim(id = "state").length == 0) {
      uk_msg_warning(' Please enter State name');
      $("#administrative_area_level_1").focus();
    } else if ($.trim(zipcode).length == 0) {
      uk_msg_warning('Please enter zip code');
      $("#postal_code").focus();
    } else if ($.trim(country).length == 0) {
      uk_msg_warning('Please enter country name');
      $("#country").focus();
    } else {
      form_submit('frm-customer');
      //checkDuplicateContactNumber(contact_phone);
    }
  });
  $(document).on("click", ".frm_dicount", function() {
    var discout_type = $('#discout_type').val();
    var dicount = $('#dicount').val();

    if ($.trim(discout_type).length == 0) {
      uk_msg_warning('Please Select Dicount Type');
      $("#discout_type").focus();
    } else if ($.trim(dicount).length == 0) {
      uk_msg_warning('Please enter Dicount value');
      $("#dicount").focus();
    } else {
      form_submit('frm_dicount');
      close_model('#frm_dicount');
    }
  });

  function checkDuplicateContactNumber(contact_phone) {
    var params = "action=checkDuplicateContactNumber&currentController=store&contact_phone=" + contact_phone;

    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',

      success: function(data) {
        if (data.details == 1) {
          uk_msg_warning("duplicate number not allowed");
          $("#contact_no").focus();
        } else {
          call_success();
        }
      },
      error: function(data) {}
    });
  }

  function call_success() {
    close_model('#frm-customer');
    form_submit('frm-customer');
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
              $(".require_addon_" + required_addon_id).after("<div class=\"alert alert-danger\">" + addon_err + "</div>").fadeIn("slow");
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


  $(document).on("click", ".menu-item", function() {
    var id = $(this).attr("rel");
    var params = "action=viewFoodItem&currentController=store&item_id=" + id + "&tbl=viewFoodItem";
    open_fancy_box(params);
  });

  $(document).on("click", ".pos_cart", function() {
    var price = $("#price:checked").length;
    console.debug(price);

    if (price <= 0) {
      uk_msg(js_lang.trans_29);
      $("#price_wrap").focus();
      return;
    }

    /** two flavors */
    if ($("#two_flavors").exists()) {
      var sub_item = $(".sub_item:checked").length;
      dump(sub_item);

      if (sub_item < 2) {
        uk_msg(js_lang.trans_46);
        return;
      }
    }

    /** check if addon is required */
    if ($(".require_addon").exists()) {
      $(".req_addon_msg").remove();

      var addon_err = '';
      $('.require_addon').each(function() {
        if ($(this).val() == 2) {
          var required_addon_id   = $(this).data("id");
          var required_addon_name = $(this).data("name");
          dump(required_addon_id);

          /*remove sub item with no values*/
          addon_type = $(".sub_item_name_" + required_addon_id).data("type");
          dump("addon_type=>" + addon_type);
          dump(".sub_item_name_" + required_addon_id);

          if (addon_type == "select") {
            var required_addon_selected = $(".sub_item_name_" + required_addon_id + " :selected").val();
            dump("=>" + required_addon_selected);

            if (empty(required_addon_selected) || required_addon_selected == "0") {
              addon_err = js_lang.trans_47 + " - " + required_addon_name + "<br/>";
              $(".require_addon_" + required_addon_id).after("<p class=\"req_addon_msg text-danger text-small top10\">" + addon_err + "</p>").fadeIn("slow");
            }
          } else {
            var required_addon_selected = $(".sub_item_name_" + required_addon_id + ":checked").length;
            dump(required_addon_selected);

            if (required_addon_selected <= 0) {
              addon_err = js_lang.trans_47 + " - " + required_addon_name + "<br/>";
              $(".require_addon_" + required_addon_id).after("<p class=\"req_addon_msg text-danger text-small top10\"><b>" + addon_err + "</b></p>").fadeIn("slow");
            }
          }
        }
      });

      if (addon_err != "") {
        //uk_msg(addon_err);
        return;
      }
    }
    //alert('reach here...');
    //return;
    form_submit('frm-fooditem');
    //javascript:close_model1('#pos_modal');
  });
  $(document).on("click", "#select_table_id", function() {
    var contact_no = $("#contact_phone").val();
    var table = $('input:radio[name=floorid_table_id]:checked').val();
    var tableseat = $("#floorid_table_seat").val();
    if ($('input:radio[name=floorid_table_id]:checked').length == 0) {
      uk_msg_warning('Please select any one table');
      $("input:radio[name=floorid_table_id]").focus();
      return;
    } else {

      checkTableSeat(contact_no, table, tableseat);
    }
    //form_submit('frm-select_dinein_table');
  });

  function checkTableSeat(contact_no, table, tableseat) {
    //var params = "action=checkTableSeat&currentController=merchant&tbl=checkTable";
    /*var id = encodeURIComponent($(this).attr('rel'));
    var params = "action=viewCustomerSearchDetails&currentController=store&contact_no="+id+"&tbl=viewCustomerSearchDetails";
    open_fancy_box(params);*/

    var id = encodeURIComponent(contact_no);
    var params = "action=checkTableSeat&currentController=merchant&contact_no=" + id + "&tbl=checkTable";
    params += "&floorid_table_id=" + table;
    params += "&floorid_table_seat=" + tableseat;
    open_fancy_box(params);
  }
  $(document).on("click", "#check-seat", function() {
    var params;
    if ($("#table-seat").val().length == 0) {
      uk_msg_warning('Please add table seat');
      $("#table-seat").focus();
      return;
    }
    else if($("#table-seat").val()==0)
    {
      uk_msg_warning('Please add valid seat');
    }
    else {

      var contact_no = $("#contact_phone").val();
      var id = encodeURIComponent(contact_no);
      params = "action=SelectDineTable&currentController=merchant&contact_no=" + id + "&tbl=addtableseat";
      params += "&client_id=" + $("#client_id").val();
      params += "&order_type=" + $("#order_type").val();
      params += "&table-seat=" + $("#table-seat").val();
      params += "&client_name=" + $("#client_name").val();
      params += "&dinein-instruction=" + $("#dinein-instruction").val();
      params += "&contact_phone=" + id;
      params += "&floorid_table_id=" + $("#floorid_table_id").val();
      //params += "&floorid_table_seat=" + $("#floorid_table_seat").val();

      $.ajax({
        type: 'POST',
        url: ajax_url,
        data: params,
        dataType: 'json',
        async: false,
        success: function(data) {
          if (data.code == 1) {
            loadcustomerCart();
            uk_msg_sucess(data.msg);
            $('#pos_modal').modal('hide');
          }
        },
        error: function(data) {
          //busy(false);
        }
      });
    }
  });

  $(document).on("keyup", "#table-seat", function() {
    if(parseInt($("#table-seat").val()) > $("#floorid_table_seat").val())
    {
      uk_msg_warning('Greater Than Table Seat');
    }
  });


  $(document).on("click", "#select_delivery_address", function() {

    if ($("#order_delivery_date").val().length == 0) {
      uk_msg_warning('Please select Delivery Date');
      $("#order_delivery_date").focus();
      return;
    } else if ($("#order_delivery_time").val().length == 0) {
      uk_msg_warning('Please select Delivery time');
      $("#order_delivery_time").focus();
      return;
    } else if ($('input:radio[name=select_address]:checked').length == 0) {
      uk_msg_warning('Please select address');
      $("#select_address").focus();
      return;
    }
    form_submit('frm-select_delivery_address');
  });





  $(document).on("click", "#select_pickup_id", function() {
    if ($('input:radio[name=select_pickup_id]:checked').length == 0) {
      uk_msg_warning('Please pick up name');
      $("select_pickup_id").focus();
      return;
    }
    form_submit('frm-select_pickup');
  });

  function validatePhone(contact_no) {
    var filter = /^[0-9-+]+$/;
    if (filter.test(contact_no)) {
      return true;
    } else {
      return false;
    }
  }

  $("#sortable").sortable({
    /*stop: function(event, ui) {
        alert("New position: " + ui.item.index());
      }*/
      start: function(e, ui) {
      // creates a temporary attribute on the element with the old index
      $(this).attr('data-previndex', ui.item.index());
    },
    update: function(e, ui) {
      // gets the new and old index then removes the temporary attribute
      var newIndex = ui.item.index();
      var oldIndex = $(this).attr('data-previndex');
      var element_id = ui.item.attr('id');
      alert('id of Item moved = ' + element_id + ' old position = ' + oldIndex + ' new position = ' + newIndex);
      $(this).removeAttr('data-previndex');
    }
  });

  $("#sortable").disableSelection();

  $(document).on("click", ".food-pos-item", function() {
    var isallow = false;
    var customer_contact_no = encodeURIComponent($("#mobile_no").val());
    $.ajax({
      type: 'POST',
      url: ajax_url,
      data: "action=CustomerContactSearch&currentController=merchant&customer_contact_no='" + customer_contact_no + "'&tbl=CustomerContactSearch",
      dataType: 'json',
      async: false,
      success: function(data) {
        if (data.details == true) {
          isallow = true;
        }
      },
      error: function(data) {
        //busy(false);
      }
    });

    //if (isallow == true) {
      //busy(false);
      var id = $(this).attr("rel");
      var temp_order_id = $("#temp_order_id").val();

      if ($('.pos').html().length == 47) {
        if ($('.table_name').html().length == 67) {
          var params = "action=viewOrderList&currentController=merchant&tbl=viewOrderList";
          open_fancy_box(params);
        } else {
          var params = "action=viewPosItem&currentController=store&item_id=" + id + "&temp_order_id=" + temp_order_id + "&tbl=viewPosItem";
          params += "&category_id=" + $(this).data("category_id");
          open_fancy_box(params);
        }
      } else {
        var params = "action=viewPosItem&currentController=store&item_id=" + id + "&tbl=viewPosItem";
        //params += "&category_id=" + $(this).data("category_id");
        open_fancy_box(params);
      }
    //} else {
      //busy(false);
     // uk_msg_warning('Enter Customer Detail.');
     // $("h5").addClass("text-danger").css({
     //   fontSize: 24
      //});
    //}
  });
  /*
  var count = 1;
  var mini_clock;
  var ci=document.getElementById("ci").value;
  for (var i = 0; i < 2; i++) {
    var time = document.getElementById("mini_time" + i).value;
    var hour = time.split(":")[0];
    var min = time.split(":")[1];
    var sec = time.split(":")[2];
    alert(time);
    clock = $('.mini_clock' + i).FlipClock({
      clockFace: 'HourlyCounter'
    });
    clock.setTime(3600 * +hour - 60 * +min - +sec);
  }
  */
  $(document).on("click", "#kot_cancel", function() {
    var id = $(this).attr("rel");
    var order = $(this).attr("rev");
    var data = document.getElementById("kotkitchen").value;
    //alert(data);
    if (data == "Completed") {
      bootbox.confirm("Are you sure want to delete this order its start processing in kitchen?", function(result) {
        if (result) {
          kotcancel(id, order); // if result, "set" the document location
          data = 'Proceessed';
        } else {
          //$("#kotkitchen").val("Proceessed");
        }
      });
    } else {
      kotcancel(id, order);
    }
    // $(this).html("Call To Waiter");
  });
  $(document).on("click", "#kot_delete", function() {
    var id = $(this).attr("rel");
    var order = $(this).attr("rev");
    var data = document.getElementById("kotkitchen").value;
    //alert(data);
    if (data == "Completed") {
      bootbox.confirm("Are you sure want to delete this order its start processing in kitchen?", function(result) {
        if (result) {
          kotdelete(id, order); // if result, "set" the document location
          data = 'Proceessed';
        } else {
          //$("#kotkitchen").val("Proceessed");
        }
      });
    } else {
      kotdelete(id, order);
    }
    // $(this).html("Call To Waiter");
  });
  ///..................................customer load pop up model............................................................///
  $(document).on("click", "#forget_passcode", function() {
    var phone = $(this).attr("rel");
  });
  //////
  function kotkitchen(id, order, i, c_qty, t_qty) {
    $.ajax({
      type: 'POST',
      url: ajax_url,
      data: "action=kotItem&currentController=merchant&item_id=" + id + "&order_id=" + order + "&i=" + i + "&completed_qty=" + c_qty + "&total_qty=" + t_qty,
      dataType: 'json',
      success: function(data) {
        location.reload();
        //$('#kot'+i).html(data.details);
      },
      error: function(data) {
        //busy(false);
      }
    });
  }

  function kotdeductkitchen(id, order, i, c_qty, t_qty) {
    $.ajax({
      type: 'POST',
      url: ajax_url,
      data: "action=kotdeductItem&currentController=merchant&item_id=" + id + "&order_id=" + order + "&i=" + i + "&completed_qty=" + c_qty + "&total_qty=" + t_qty,
      dataType: 'json',
      success: function(data) {
        location.reload();
        //$('#kot'+i).html(data.details);
      },
      error: function(data) {
        //busy(false);
      }
    });
  }

  function kotcancel(id, order) {
    $.ajax({
      type: 'POST',
      url: ajax_url,
      data: "action=kotCancelItem&currentController=merchant&item_id=" + id + "&order_id=" + order,
      dataType: 'json',
      success: function(data) {
        location.reload();
      },
      error: function(data) {
        //busy(false);
      }
    });
  }

  function kotdelete(id, order) {
    $.ajax({
      type: 'POST',
      url: ajax_url,
      data: "action=kotDelete&currentController=merchant&item_id=" + id + "&order_id=" + order,
      dataType: 'json',
      success: function(data) {
        location.reload();
      },
      error: function(data) {
        //busy(false);
      }
    });
  }

  $(document).on("click", ".customerdata-item", function() {
    var menurel = $(this).attr("rel");
    var params = "action=viewCustomerData&currentController=merchant&contact_no=" + menurel + "&tbl=viewCustomerData";
    open_fancy_box(params);
  });

  $(document).on("click", ".add_suspenddata", function() {
    var menurel = $(this).attr("rel");
    add_suspend_data(menurel);
    close_fb();
    //load_item_cart();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";
  });
  $(document).on("click", "#voucher_button", function() {
    var v_type = $(this).attr("rel");
    var v_amount = $(this).attr("rev");
    var sub_total = $("#total").text();
    if (v_type == "percentage") {
      dis_amount = (sub_total * v_amount) / 100;
      //alert(final_dis_amount);
      final_dis_amount = sub_total - dis_amount;
      $("#tds").html(dis_amount);
      $("#gtotal").html(final_dis_amount);
    } else {
      final_dis_amount = (sub_total - v_amount);
      //alert(final_dis_amount);
      $("#tds").html(v_amount);
      $("#gtotal").html(final_dis_amount);
    }
    //load_item_cart();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";
    close_fb();
  });
  $(document).on("click", ".add_waitername", function() {
    var menurel = $(this).attr("rel");
    add_waiter(menurel);
    close_fb();
  });
  $(document).on("click", "#tables_button", function() {
    var menurel = $(this).attr("name");
    add_kot_data(menurel);
  });
  $(document).on("click", "#tables_green", function() {
    var menurel = $(this).attr("name");
    add_kot_green_data(menurel);
  });
  $(document).on("click", "#delivery_button", function() {
    var menurel = $(this).attr("value");
    add_delivery_data(menurel);
    //close_fb();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";
    //alert("delivery order");
  });
  $(document).on("click", "#delivery_button2", function() {
    var menurel = $(this).attr("value");
    add_delivery_data2(menurel);
    //close_fb();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";
    //alert("delivery order");
  });
  $(document).on("click", '#tables_empty ', function() {
    var params = "action=resetCart&currentController=merchant&tbl=resetCart";
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        // busy(false);
        if (data.code == 1) {
          $(".pos").html(' ');
        } else {
          $(".pos").html(' ');
        }
      },
      error: function() {
        //busy(false);
      }
    });
  });
  $(document).on("click", "#pickup_button", function() {
    var menurel = $(this).attr("value");
    add_pickup_data(menurel);
    //close_fb();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";
    //               alert("pick up order");
  });
  $(document).on("click", "#pickup_button2", function() {
    var menurel = $(this).attr("value");
    add_pickup_data2(menurel);
    //close_fb();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";
    //               alert("pick up order");
  });




  function add_suspend_data(menurel) {
    var params = "action=addSuspendItemsCart&currentController=merchant&order_no=" + menurel + "&tbl=addSuspendItemsCart";
    //open_fancy_box(params);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        if (data.code == 1) {
          $(".pos").html(data.details.html);
        } else {
          $(".pos").html('<div class="center">' + data.msg + '</div>');
        }
      },
      error: function() {
        //busy(false);
      }
    });
  }

  function add_kot_data(menurel) {
    var params = "action=addKotCart&currentController=merchant&table_no=" + menurel + "&tbl=addKotCart";
    //busy(true);
    //open_fancy_box(params);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        if (data.code == 1 || data.code == 2) {
          $(".pos").html(data.details.html);
        } else {
          $(".pos").html('<div class="center">' + data.msg + '</div>');
        }
      },
      error: function() {
        //$(".pos").html('<div class="center">'+data.msg+'</div>');
      }
    });
  }

  function add_kot_green_data(menurel) {
    var params = "action=addKotGreenCart&currentController=merchant&table_no=" + menurel + "&tbl=addKotGreenCart";
    //busy(true);
    //open_fancy_box(params);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        if (data.code == 1 || data.code == 2) {
          $(".pos").html(data.details.html);
        } else {
          $(".pos").html('<div class="center">' + data.msg + '</div>');
        }
      },
      error: function() {
        //$(".pos").html('<div class="center">'+data.msg+'</div>');
      }
    });
  }

  function add_delivery_data(menurel) {
    var params = "action=addDeliveryCart&currentController=merchant&order_no=" + menurel + "&tbl=addDeliveryCart";
    //busy(true);
    //open_fancy_box(params);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        // if (data.code==1 || data.code==2){
          $(".pos").html(data.details.html);
        //  } else {
        //      $(".pos").html('<div class="center">'+data.msg+'</div>');
        //  }
      },
      error: function() {
        $(".pos").html('<div class="center">' + data.msg + '</div>');
      }
    });
  }

  function add_delivery_data2(menurel) {
    var params = "action=addDeliveryCart2&currentController=merchant&order_no=" + menurel + "&tbl=addDeliveryCart2";
    //busy(true);
    //open_fancy_box(params);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        // if (data.code==1 || data.code==2){
          $(".pos").html(data.details.html);
        //  } else {
        //          $(".pos").html('<div class="center">'+data.msg+'</div>');
        //  }
      },
      error: function() {
        $(".pos").html('<div class="center">' + data.msg + '</div>');
      }
    });
  }

  function add_pickup_data(menurel) {
    var params = "action=addPickupCart&currentController=merchant&order_no=" + menurel + "&tbl=addPickupCart";
    //busy(true);
    //open_fancy_box(params);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        // if (data.code==1 || data.code==2){
          $(".pos").html(data.details.html);
        //  } else {
        //      $(".pos").html('<div class="center">'+data.msg+'</div>');
        //  }
      },
      error: function() {
        $(".pos").html('<div class="center">' + data.msg + '</div>');
      }
    });
  }

  function add_pickup_data2(menurel) {
    var params = "action=addPickupCart2&currentController=merchant&order_no=" + menurel + "&tbl=addPickupCart2";
    //busy(true);
    //open_fancy_box(params);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        // if (data.code==1 || data.code==2){
          $(".pos").html(data.details.html);
        //  } else {
        //          $(".pos").html('<div class="center">'+data.msg+'</div>');
        //  }
      },
      error: function() {
        $(".pos").html('<div class="center">' + data.msg + '</div>');
      }
    });
  }
  $(document).on("click", "#payment", function() {
    var id = $(this).attr("rel");
    var table_id = $(this).attr("rev");
    if (id == "") {
      uk_msg_warning(' Please select customer first');
      //$("#c12").html("<div class='alert alert-danger' role='alert'><strong>Please Select</strong> Customer First</div>");
    } else {
      var params = "action=viewPosPayment&currentController=merchant&client_id=" + id + "&table_id=" + table_id + "&tbl=viewPosPayment";
      open_fancy_box(params);
    }
  });
  $(document).on("click", "#show_order_type", function() {
    var params = "action=viewOrderList&currentController=merchant&tbl=viewOrderList";
    open_fancy_box(params);
  });
  $(document).on("click", "#show_hold_order", function() {
    var params = "action=viewSuspendItems&currentController=merchant&tbl=viewSuspendItems";
    open_fancy_box(params);
  });
  $(document).on("click", "#show_dinein_order_list", function() {
    var params = "action=viewDineinOrderList&currentController=merchant&tbl=viewTablesOrderList";
    open_fancy_box(params);
  });
  $(document).on("click", "#show_delivery_order", function() {
    var params = "action=viewDeliveryList&currentController=merchant&tbl=viewDeliveryList";
    open_fancy_box(params);
  });
  $(document).on("click", "#show_pickup_order", function() {
    var params = "action=viewPickUpList&currentController=merchant&tbl=viewPickUpList";
    open_fancy_box(params);
  });
  $(document).on("click", "#order_status", function() {
    var params = "action=viewkitchenScreen&currentController=merchant&tbl=viewkitchenScreen";
    open_fancy_box(params);
  });

  $(document).on("click", "#kitchen_screen", function() {
    var params = "action=viewkitchenScreenMain&currentController=merchant&tbl=viewkitchenScreenMain";

    open_fancy_box(params);
  });

  $(document).on("click", "#chef_screen", function() {
    var params = "action=viewChefScreen&currentController=merchant&tbl=viewChefScreen";
    open_fancy_box(params);
  });
  $(document).on("click", "#waiter_screen", function() {
    var params = "action=viewWaiterScreen&currentController=merchant&tbl=viewWaiterScreen";
    open_fancy_box(params);
  });
  $(document).on("click", "#check", function() {
    var params = "action=CheckModel&currentController=merchant&tbl=CheckModel";
    open_fancy_box(params);
  });

  //
  /*$(document).ready(function(){
    $("#kirchen_screen11").load(function(responseTxt, statusTxt, xhr){
    if(statusTxt == "success")
      alert("External content loaded successfully!");
    if(statusTxt == "error")
      alert("Error: " + xhr.status + ": " + xhr.statusText);
  });
});*/



$(document).on("click", "#suspend_button", function() {
  var order_id = $(this).attr('rel');
  $.ajax({
    method: "POST",
    url: ajax_url,
    data: "action=OrderIdDelete&currentController=merchant&order_id=" + order_id,
    dataType: 'json',
    success: function(data) {
      location.reload();
    },
    error: function() {}
  });
});
$(document).on("click", ".ok", function() {
  form_submit('frm-customersearchdetail');
});
  // Table_order

  $(document).on("click", "#add_new_address", function() {
    var mobile_no = encodeURIComponent($("#contact_phone").val());
    var params = "action=addCustomerAddressDetails&currentController=store&mobile_no=" + mobile_no + "&tbl=addCustomerAddressDetails";
    open_fancy_box(params);
  });

  $(document).on("click", "#back_customer_order", function() {
    var mobile_no = encodeURIComponent($("#contact_phone").val());
    var params = "action=viewCustomerSearchDetails&currentController=store&contact_no=" + mobile_no + "&tbl=viewCustomerSearchDetails";
    open_fancy_box(params);
  });

  $(document).on("click", ".customersearch", function() {
    var id = encodeURIComponent($(this).attr('rel'));
    var params = "action=viewCustomerSearchDetails&currentController=store&contact_no=" + id + "&tbl=viewCustomerSearchDetails";
    open_fancy_box(params);
  });

  $(document).on("click", ".frm_email_passcode", function() {
    var code = $('#code').val();
    var client_id_get = $('#client_id_get').val();
    var contact_no = encodeURIComponent($('#contact_no').val());

    var var_type = 'client_id';
    var var_value = client_id_get;
    var verified_by = 'email';

    if (contact_no) {
      var_type = 'contact_phone';
      var_value = contact_no;
    }

    if ($.trim(code).length == 0) {
      uk_msg_warning('Please enter Passcode.');
      $("#code").focus();
    } else {
      var params = "action=customerPasscodeCheck&currentController=store&verified_by=" + verified_by + "&code=" + code + "&var_value=" + var_value + "&var_type=" + var_type + "&tbl=customerPasscodeCheck";

      $.ajax({
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',
        success: function(data) {
          $('#pos_modal').modal('hide');

          if (data.code == 0) {
            //busy(false);
            open_fancy_box(params);
          } else {
            //busy(false);
            uk_msg_warning(data.msg);
            $("#c_passcode").focus();
          }
        },
        error: function(error) {
          //busy(false);
          open_fancy_box(params);
        }
      });
    }
  });

  $(document).on("click", ".frm_mobile_passcode", function() {
    var code = $('#code').val();
    var client_id_get = $('#client_id_get').val();
    var contact_no = encodeURIComponent($('#contact_no').val());

    var var_type = 'client_id';
    var var_value = client_id_get;
    var verified_by = 'mobile';

    if (contact_no) {
      var_type = 'contact_phone';
      var_value = contact_no;
    }

    if ($.trim(code).length == 0) {
      uk_msg_warning('Please enter Passcode.');
      $("#code").focus();
    } else {
      var params = "action=customerPasscodeCheck&currentController=store&verified_by=" + verified_by + "&code=" + code + "&var_value=" + var_value + "&var_type=" + var_type + "&tbl=customerPasscodeCheck";

      $.ajax({
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',
        success: function(data) {
          $('#pos_modal').modal('hide');

          if (data.code == 0) {
            //busy(false);
            open_fancy_box(params);
          } else {
            //busy(false);
            uk_msg_warning(data.msg);
            $("#c_passcode").focus();
          }
        },
        error: function(error) {
          //busy(false);
          open_fancy_box(params);
        }
      });
    }
  });

  $(document).on("click", ".frm_passcode", function() {
    var c_passcode = $('#c_passcode').val();
    var contact_no = encodeURIComponent($('#contact_no').val());

    if ($.trim(c_passcode).length == 0) {
      uk_msg_warning('Please enter Passcode.');
      $("#c_passcode").focus();
    } else {
      var params = "action=CheckPasscodeDiffUser_Ajx&currentController=store&c_passcode=" + c_passcode + "&contact_no=" + contact_no + "&tbl=CheckPasscodeDiffUser_Ajx";

      $.ajax({
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',
        success: function(data) {
          $('#pos_modal').modal('hide');
          if (data.code == 0) {
            //busy(false);
            open_fancy_box(params);
          } else {
            //busy(false);
            uk_msg_warning(data.msg);
            $("#c_passcode").focus();
          }
        },
        error: function(error) {
          //busy(false);
          open_fancy_box(params);
        }
      });
    }
  });

  $(document).on("click", ".customer_pick_order", function() {
    //var id = $(this).attr('rel');
    var id = encodeURIComponent($(this).attr('rel'));
    var params = "action=viewPickDetails&currentController=store&contact_no=" + id + "&tbl=viewPickDetails";
    open_fancy_box(params);
  });

  $(document).on("click", ".viewDineinPOSDetails", function() {
    var id = encodeURIComponent($(this).attr('rel'));
    var params = "action=viewDineinPOSDetails&currentController=store&contact_no=" + id + "&tbl=viewDineinPOSDetails";
    open_fancy_box(params);
  });

  $(document).on("click", "#back_to_list_address", function() {
    var mobile_no = encodeURIComponent($("#mobile_no").val());
    var params = "action=viewCustomerAddressDetails&currentController=store&contact_no=" + mobile_no + "&tbl=viewCustomerAddressDetails";
    open_fancy_box(params);
  });

  $(document).on("click", ".btn_add_new_address", function() {
    var mobile_no = encodeURIComponent($("#mobile_no").val());
    var client_id = $('#add_client_id').val();
    var street = $('#street_number').val();
    var city = $('#locality').val();
    var state = $('#administrative_area_level_1').val();
    var zipcode = $('#postal_code').val();
    var location_name = $('#route').val();
    var country_code = $('#country').val();

    if ($.trim(client_id).length == 0) {
      uk_msg_warning('Clientt personal detail Not Found');
    } else if ($.trim(street).length == 0) {
      uk_msg_warning('Please enter Street Address');
    } else if ($.trim(location_name).length == 0) {
      uk_msg_warning('Please enter area Name');
    } else if ($.trim(city).length == 0) {
      uk_msg_warning('Please enter City Name');
    } else if ($.trim(state).length == 0) {
      uk_msg_warning('Please enter State Name');
    } else if ($.trim(zipcode).length == 0) {
      uk_msg_warning('Please enter area zipcode');
    } else if ($.trim(country_code).length == 0) {
      uk_msg_warning('Please enter country name');
    } else {
      //close_model('#frm_add_address_new');
      //form_submit('frm_add_address_new');

      var params = "action=cntrl_add_address_new";
      params += "&currentController=store";
      params += "&client_id=" + client_id;
      params += "&street=" + street;
      params += "&city=" + city;
      params += "&state=" + state;
      params += "&zipcode=" + zipcode;
      params += "&location_name=" + location_name;
      params += "&country_code=" + country_code;
      params += "&contact_no=" + mobile_no;
      params += "&tbl=cntrl_add_address_new";

      $.ajax({
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',

        success: function(data) {
          //alert(JSON.stringify(data.details));
          if (data.code == 1) {
            uk_msg_sucess(data.msg);
            var params1 = "action=viewCustomerAddressDetails&currentController=store&contact_no=" + mobile_no + "&tbl=viewCustomerAddressDetails";
            open_fancy_box(params1);
          }
        },
        error: function(error) {
          //alert(JSON.stringify(error));
        }
      });
    }
  });
  $(document).on("click", ".customer_address_detail", function() {
    var id = encodeURIComponent($(this).attr('rel'));
    var params = "action=viewCustomerAddressDetails&currentController=store&contact_no=" + id + "&tbl=viewCustomerAddressDetails";
    open_fancy_box(params);
  });

  $(document).on("click", ".menu-item-sequence", function() {
    var id = $(this).attr("rel");
    var params = "action=viewFoodItemSequence&currentController=store&item_sequence_id=" + id + "&tbl=viewFoodItemSequence";
    open_fancy_box(params);
  });

  /*$(document).ready(function(){
    $("btn waves-effect waves-light btn-outline-info").click(function(){
      alert($(this).attr("rel"));
    });
  });*/


  /*$(document).on("click", "#table_floor_wise", function()
  {
    var floor_id_val = $("#floor_id_val").val();
    var table_id_val = $("#table_id_val").val();
    var table_seat_val = $("#table_seat_val").val();

    var client_id      = $("#client_id_page").val();
    var mobile_no      = $("#mobile_no_page").val();
    var client_name    = $("#client_name_page").val();

    alert(floor_id_val + ' - '+ table_id_val + ' - '+ table_seat_val);

    // var form =$('<form action="" method="post">'+
    //             '<input type="hidden" id="id" name="order_type" value="Table Order"/>'+
    //             '<input type="hidden" id="client_id" name="client_id" value="'+client_id+'"/>'+
    //             '<input type="hidden" id="mobile_no" name="mobile_no" value="'+mobile_no+'"/>'+
    //             '<input type="hidden" id="client_name" name="client_name" value="'+client_name+'"/>'+

    //             '<input type="hidden" id="floor_id_val" name="floor_id_val" value="'+floor_id_val+'"/>'+
    //             '<input type="hidden" id="table_id_val" name="table_id_val" value="'+table_id_val+'"/>'+
    //             '<input type="hidden" id="table_seat_val" name="table_seat_val" value="'+table_seat_val+'"/>'+
    //             '</form>');

    // $('body').append(form);
    // $(form).submit();
  });*/

  function preloader(e) {
    if (e) {
      $('.loader').css('cursor', 'wait');
    } else {
      $('.loader').css('cursor', 'auto');
    }
    if (e) {
      $(".loader").before("<the-spinner namespace=\"mspinner\" spinner-obj=\"theSpinner\" class=\"ng-isolate-scope\"><div ng-show=\"spinnerObj[ namespace ]\" class=\"nexo-overlay ng-hide\" style=\"width: 100%; height: 100%; background: rgba(255, 255, 255, 0.9); z-index: 5000; position: absolute; top: 0px; left: 0px;\"><svg class=\"circular\" viewBox=\"25 25 50 50\"><circle class=\"path\" cx=\"50\" cy=\"50\" r=\"20\" fill=\"none\" stroke-width=\"2\" stroke-miterlimit=\"10\"/></svg></div></the-spinner>");
      //$(".loader").before("<div class=\"preloader\"><svg class=\"circular\" viewBox=\"25 25 50 50\"><circle class=\"path\" cx=\"50\" cy=\"50\" r=\"20\" fill=\"none\" stroke-width=\"2\" stroke-miterlimit=\"10\"/></svg></div>");
    } else {
      $("the-spinner").remove();
    }
  }
  $(document).on("click", ".click_tab_id", function() {
    preloader(true);
    $("#tab_table").html('');
    var floorid = $(this).attr("rel");

    if ($.isNumeric(floorid)) {
      var params = "action=viewPOSFoorTable&currentController=store&floorid=" + floorid + "&tbl=viewPOSFoorTable";

      $.ajax({
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',
        success: function(data) {

          var html = '';
          floor = data.details;

          preloader(false);
          if (data.code == 1) {

            if (floor.length > 0) {

              html += '<div class="row m-t-5 p-10">';

              $.each(floor, function(key, value) {

                (function() {
                  setInterval(function() {
                    var newDate = new Date();
                    var Item_date = value.table_time;
                    var diff_time;
                    var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');

                    if (item_time != 'Invalid date') {
                      diff_time = moment.utc(moment(newDate, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH:mm:ss");
                      $("#" + value.floor_id + '_' + value.table_id + '_' + value.client_id).html(diff_time);
                    } else {
                      diff_time = '00:00:00';
                      $("#" + value.floor_id + '_' + value.table_id + '_' + value.client_id).html(diff_time);
                    }
                  }, 999);
                })();

                html += '<div class="col-lg-2 col-md-2">';
                html += '<div class="card ' + value.class + '">';
                html += '<div class="card-body">';
                html += '<div class="card-actions m-t-5">';
                if (value.client_id !== undefined) {
                  html += '<h6 class="font-medium m-b-0" style="color:#000000">' + value.client_id + '</h6>';
                }
                html += '</div>';

                if (value.is_select == false) {
                  html += '<input name="floorid_table_id" value="' + value.floor_id + '_' + value.table_id + '" type="radio" id="' + value.floor_id + '_' + value.table_id + '" disabled="true" class="with-gap radio-col-deep-orange">';
                  html += '<label for="' + value.floor_id + '_' + value.table_id + '">' + value.table_name + ' ( ' + value.table_seat + ' )</label>';
                  html += '<input type="hidden" name="floorid_table_seat" id="floorid_table_seat" value="'+value.table_seat+'">';
                } else {
                  html += '<input name="floorid_table_id" value="' + value.floor_id + '_' + value.table_id + '" type="radio" id="' + value.floor_id + '_' + value.table_id + '" class="with-gap radio-col-deep-orange">';
                  html += '<label for="' + value.floor_id + '_' + value.table_id + '">' + value.table_name + ' ( ' + value.table_seat + ' )</label>';
                  html += '<input type="hidden" name="floorid_table_seat" id="floorid_table_seat" value="'+value.table_seat+'">';
                }


                html += '<div class="gaugejs-box text-center">';
                html += '<img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/table_order.png">';
                html += '</div>';
                html += '</div>';
                html += '<div class="box b-t text-center">';
                html += '<span id="' + value.floor_id + '_' + value.table_id + '_' + value.client_id + '" class="time card-dark label"></span>';
                html += '</div>';
                html += '</div>';
                html += '</div>';
              });

              html += '<div>';
              $("#tab_table").append(html);
            } else {
              uk_msg_warning('Not table in floor');
            }
          }
        },
        error: function(error) {
          //busy(false);
        }
      });
    }
  });



  /*function select_table_wise(id)
    {
      alert(id);
    }*/

  /*$( document ).ready(function()
    {
      // Set the date we're counting down to
      var countDownDate = new Date("Jan 5, 2019 15:37:25").getTime();
      // Update the count down every 1 second
      var x = setInterval(function() {
          // Get todays date and time
          var now = new Date().getTime();
          // Find the distance between now and the count down date
          var distance = countDownDate - now;
          // Time calculations for days, hours, minutes and seconds
          var days = Math.floor(distance / (1000 * 60 * 60 * 24));
          var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          var seconds = Math.floor((distance % (1000 * 60)) / 1000);
          // Output the result in an element with id="demo"
          document.getElementById("demo").innerHTML = days + "d  :  " + hours + "h  :  "  + minutes + "m  :  " + seconds + "s  ";
          // If the count down is over, write some text
          if (distance < 0) {
              clearInterval(x);
              document.getElementById("demo").innerHTML = "EXPIRED";
          }
      }, 1000);
    });*/
    $(document).on("click", ".customer-passcode", function() {
      var id = $(this).attr("rel");
      var params = "action=viewCustomerPassCode&currentController=merchant&contact_no=" + id + "&tbl=viewCustomerPassCode";
      open_fancy_box(params);
    });


  /*function select_address(id)
    {
      var client_id      = $("#client_id_page").val();
      var mobile_no      = $("#mobile_no_page").val();
      var order_type     = $("#order_type_page").val();
      var client_name    = $("#client_name").val();
      var multiple_client_id = id;
       var form = $('<form action="" method="post">'+'<input type="hidden" id="id" name="order_type" value="delivery"/>'+'<input type="hidden" id="client_id" name="client_id" value="'+client_id+'"/>'+'<input type="hidden" id="mobile_no" name="mobile_no" value="'+mobile_no+'"/>'+'<input type="hidden" id="client_name" name="client_name" value="'+client_name+'"/>'+'<input type="hidden" id="multiple_client_id" name="multiple_client_id" value="'+multiple_client_id+'"/>'+'</form>');
      $('body').append(form);
    $(form).submit();
      //alert($(this).attr("id"));
    }
    */
  /*$(document).on("click", "#load_OrderType", function()
  {
    var client_id = $("#client_id_page").val();
    var mobile_no      = $("#mobile_no_page").val();
    var order_type     = $("#order_type_page").val();
    var client_name    = $("#client_name").val();
    var multiple_client_id = $("#select_address").val();
    //var multiple_client_id =  $(this).attr("rel");
    alert(multiple_client_id);
    //var url  = 'pos/';
    //var form = $('<form action="' + url + '" method="post">'+'<input type="hidden" id="id" name="order_type" value="delivery"/>'+'<input type="hidden" id="client_id" name="client_id" value="'+client_id+'"/>'+'<input type="hidden" id="mobile_no" name="mobile_no" value="'+mobile_no+'"/>'+'<input type="hidden" id="client_name" name="client_name" value="'+client_name+'"/>'+'<input type="hidden" id="select_address" name="select_address" value="'+select_address+'"/>'+'</form>');
    //var url  = 'pos/';
    var form = $('<form action="" method="post">'+'<input type="hidden" id="id" name="order_type" value="delivery"/>'+'<input type="hidden" id="client_id" name="client_id" value="'+client_id+'"/>'+'<input type="hidden" id="mobile_no" name="mobile_no" value="'+mobile_no+'"/>'+'<input type="hidden" id="client_name" name="client_name" value="'+client_name+'"/>'+'<input type="hidden" id="multiple_client_id" name="multiple_client_id" value="'+multiple_client_id+'"/>'+'</form>');
    $('body').append(form);
    $(form).submit();
  });*/
  ///..................................customer load pop up model............................................................///
  $(document).on("click", ".edit_item", function() {
    var id = $(this).attr("rel");
    var row = $(this).data("row");
    var params = "action=viewFoodItem&currentController=store&item_id=" + id + "&tbl=viewFoodItem&row=" + row;
    open_fancy_box(params);
  });
  $(document).on("click", ".edit_pos_item", function() {
    var id = $(this).attr("rel");
    var row = $(this).data("row");
    var params = "action=viewPosItem&currentController=store&item_id=" + id + "&tbl=viewPosItem&row=" + row;
    open_fancy_box(params);
  });

  $(function() {
    // if($(".view-item-wrap").length){
    //   $(".view-item-wrap").niceScroll({
    //     cursorcolor: "#E57871",
    //     cursorwidth: "7px",
    //     autohidemode: "leave"
    //   });
    // }
    // $(".view-item-wrap").mouseover(function() {
    //   $(".view-item-wrap").getNiceScroll().resize();
    // });
  });
  //$('.numeric_only').keyup(function () {
    $(document).on("keyup", ".numeric_only", function() {
      this.value = this.value.replace(/[^0-9\.]/g, '');
    });
    $(document).on("click", ".special-instruction", function() {
      $(".notes-wrap").slideToggle("fast");
    });
    $(document).on("click", ".qty-plus", function() {
      qty = parseFloat($("#qty").val()) + 1;
    ////console.debug(qty);
    if (isNaN(qty)) {
      qty = 1;
    }
    $("#qty").val(qty);
  });
    $(document).on("click", ".qty-minus", function() {
      var qty = $("#qty").val() - 1;
      if (qty <= 0) {
        qty = 1;
      }
      $("#qty").val(qty);
    });
    $(document).on("click", ".qty-addon-plus", function() {
      var parent = $(this).parent();
      var child = parent.find(".addon_qty");
      var qty = parseFloat(child.val()) + 1;
      if (isNaN(qty)) {
        qty = 1;
      }
      child.val(qty);
    });
    $(document).on("click", ".qty-addon-minus", function() {
      var parent = $(this).parent();
      var child = parent.find(".addon_qty");
      var qty = parseFloat(child.val()) - 1;
      if (qty <= 0) {
        qty = 1;
      }
      child.val(qty);
    });
    $(document).on("click", ".sub_item_name", function() {
      var addon_type = $(this).attr("rel");
      if (addon_type == "multiple") {
        var parent = $(this).parent().parent();
        var child = parent.find(".quantity-wrap-small");
        if ($(this).is(":checked")) {
          child.show();
        } else {
          child.hide();
        }
      }
      if (addon_type == "custom") {
        var data_id = $(this).data("id");
        var data_option = $(this).data("option");
        var total_multi_selected = $(".sub_item_name_" + data_id + ":checked").length;
        if (data_option == "") {
          return;
        }
        if (total_multi_selected > data_option) {
          uk_msg(js_lang.trans_2 + " " + " " + data_option + " " + js_lang.trans_3);
          $(this).attr("checked", false);
        }
      }
    });
  /*
    $(document).on("click", ".add_to_cart", function() {
      alert("hiii");
      var price = $("#price:checked").length;
      console.debug(price);
      if (price <= 0) {
        uk_msg(js_lang.trans_29);
        $("#price_wrap").focus();
        return;
      }
      form_submit('frm-fooditem');
    });*/
  /*$(document).ready(function(){
    $("p").click(function(){
      alert("The paragraph was clicked.");
    });
  });*/
  $(document).on("click", ".add_to_discount", function() {
    var discount = $("#discount").val();
    console.debug(discount);

    if (discount <= 0) {
      uk_msg(js_lang.trans_29);
      $("#discount").focus();
      return;
    }
    form_submit('frm-discount');
  });
  $(document).on("click", ".save", function() {
    form_submit('frm-customer');
  });
  $(document).on("click", ".ok", function() {
    form_submit('frm-customersearchdetail');
  });
  $(document).on("click", ".match", function() {
    form_submit('frm-customerpasscode');
    close_fb();
    $("#contact_no").focus();
  });
  $(document).on("click", ".delete_item", function() {
    var ans = confirm(js_lang.trans_4);
    if (ans) {
      var row = $(this).data("row");
      delete_item(row);
    }
  });
  $(document).on("click", "#hold", function() {
    load_item_cart_suspend();
  });
  if ($("#currentController").val() == "merchant") {
    new_order_notify = setInterval(function() {
      get_new_order()
    }, 7000);
  }

  $(document).on("click", ".drag", function() {
    var row = $(this).closest('tr').clone();
    $('#two tbody').append(row);
  });
  $(document).on("click", "#split", function() {
    //$("#screen").show();
    var params = "action=loadsplitItemCart&currentController=merchant&merchant_id=" + $("#merchant_id").val();
    params += "&delivery_type=" + $("#delivery_type").val();
    //busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        if (data.code == 1) {
          $("#screen").html(data.details.html);
          var subtotal = parseFloat($("#subtotal_order").val());
          var total = parseFloat($("#subtotal_order2").val());
          var extra = parseFloat($("#subtotal_extra_charge").val());
          var dis_amount = $("#tds").text();
          if (dis_amount) {
            var final_dis_amount = total - dis_amount;
            $("#gtotal").html(final_dis_amount);
          }
          //$("#gtotal").html(subtotal);
          $("#total").html(total);
          $("#extra").html(0);
          $(".checkout").attr("disabled", false);
          $(".checkout").css({
            'pointer-events': 'auto'
          });
          $(".checkout").addClass("uk-button-success");
          $(".voucher_wrap").show();
        } else {
          $("#screen").html('<div class="center">' + data.msg + '</div>');
          $(".checkout").attr("disabled", true);
          $(".checkout").css({
            'pointer-events': 'none'
          });
          $(".checkout").removeClass("uk-button-success");
          $(".voucher_wrap").hide();
        }
      },
      error: function() {
        //busy(false);
      }
    });
  });
  $(document).on("click", "#sp_bill", function() {
    var html;
    var client_id = $("#client_id").val();
    var table_id = $("#table_id").val();
    var rowsArray = {};
    var i = 0;
    var myTableArray = [];
    $("#two tr").each(function() {
      var arrayOfThisRow = [];
      var tableData = $(this).find('td');
      if (tableData.length > 0) {
        tableData.each(function() {
          arrayOfThisRow.push($(this).text());
        });
        myTableArray.push(arrayOfThisRow);
      }
    });
    var params = "action=loaddatasplitbill1&merchant_id=" + $("#merchant_id").val() + "&currentController=merchant&html=" + myTableArray + "&client_id=" + client_id + "&table_id=" + table_id;
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //alert(JSON.stringify(data.details.html));
        $(".pos").html(data.details);
        //window.location.href='http://localhost/myrestaurant23/merchant/screen2';
      },
      error: function(data) {
        //alert("error");
      }
    });
  });

  function splitbill() {
    var html;
    $('#two').each(function() {
      html += $(this).html();
    });
    //alert(html);
    var params = "action=loaddatasplitbill1&&merchant_id=" + $("#merchant_id").val() + "currentController=merchant&html=" + html;
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        $(".pos").html(data.details.html);
        //window.location.href='http://localhost/myrestaurant23/merchant/screen2';
      },
      error: function(data) {
        // alert("error");
      }
    });
  }

  function get_new_order() {
    var params = "action=getNewOrder1";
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
  $(document).on("click", ".add_qty", function() {
    var add_qty = $(this).attr("value");
    var place = $(this).attr("rez");
    var deduct_qty = $("#deduct_qty" + place).attr("value");
    var kot_order_id = $(this).attr("rel");
    var order_id = $(this).attr("rev");
    var total_qty = $(this).attr("ren");
    completed_qty = 1;
    add_qty--;
    deduct_qty++;
    this.value = add_qty;
    $("#deduct_qty" + place).val(deduct_qty);
    $("#add_qty" + place).html(add_qty + "Add  qty");
    $("#deduct_qty" + place).html(deduct_qty + "deduct  qty");
    kotkitchen(kot_order_id, order_id, place, completed_qty, total_qty);
  });
  $(document).on("click", ".deduct_qty", function() {
    var deduct_qty = $(this).attr("value");
    var place = $(this).attr("rez");
    var add_qty = $("#add_qty" + place).attr("value");
    var kot_order_id = $(this).attr("rel");
    var order_id = $(this).attr("rev");
    var total_qty = $(this).attr("ren");
    completed_qty = 1;
    add_qty++;
    deduct_qty--;
    this.value = deduct_qty;
    $("#add_qty" + place).val(add_qty);
    $("#add_qty" + place).html(add_qty + "Add  qty");
    $("#deduct_qty" + place).html(deduct_qty + "deduct  qty");
    kotdeductkitchen(kot_order_id, order_id, place, completed_qty, total_qty);
  });
  $(document).on("click", "#kotkitchen", function() {
    var id = $(this).attr("rel");
    var order = $(this).attr("rev");
    var i = $(this).attr("rez");
    var st = $(this).attr("res");
    var completed_qty = $("#qty" + i).val();
    var total_qty = $(this).attr("ren");
    if (count == 1) {
      $(this).val("Completed");
      $(this).html("Completed");
    } else if (count == 2) {
      $(this).val("Completed");
      $(this).html("Call To Waiter");
      kotkitchen(id, order, i, completed_qty, total_qty);
    }
    count++;
  });
  $(document).on("click", ".edit_item", function() {
    var row = $(this).data("row");
    ////console.debug(row);
  });

  /************** CHECK OUT ***************/
  $(document).on("click", ".checkout", function() {
    if ($("#minimum_order").length >= 1) {
      var minimum = parseFloat($("#minimum_order").val());
      var subtotal = parseFloat($("#subtotal_order").val());
      if (isNaN(subtotal)) {
        subtotal = 0;
      }
      if (isNaN(minimum)) {
        minimum = 0;
      }
      if (minimum > subtotal) {
        uk_msg(js_lang.trans_5 + " " + $("#minimum_order_pretty").val());
        return;
      }
      if ($("#merchant_maximum_order").exists()) {
        console.debug("max");
        var merchant_maximum_order = parseFloat($("#merchant_maximum_order").val());
        if (subtotal > merchant_maximum_order) {
          uk_msg(js_lang.trans_31 + " " + $("#merchant_maximum_order_pretty").val());
          return;
        }
        //return;
      }
    }
    if ($("#delivery_type").val() == "delivery") {
      if ($("#is_ok_delivered").val() == 2) {
        uk_msg(js_lang.trans_15 + " " + $("#merchant_delivery_miles").val() + " " + $("#unit_distance").val());
        return;
      }
      if ($("#delivery_date").val() == "") {
        uk_msg(js_lang.trans_43);
        $("#delivery_date").focus();
        return;
      }
      if ($("#merchant_required_delivery_time").exists()) {
        if ($("#merchant_required_delivery_time").val() == "yes") {
          if ($("#delivery_time").val() == "") {
            uk_msg(js_lang.trans_44);
            $("#delivery_time").focus();
            return;
          }
        }
      }
    } else {
      if ($("#delivery_date").val() == "") {
        uk_msg(js_lang.trans_42);
        $("#delivery_date").focus();
        return;
      }
      if ($("#delivery_time").val() == "") {
        uk_msg(js_lang.trans_41);
        $("#delivery_time").focus();
        return;
      }
    }
    var params = "delivery_type=" + $("#delivery_type").val() + "&delivery_date=" + $("#delivery_date").val();
    params += "&delivery_time=" + $("#delivery_time").val();
    params += "&delivery_asap=" + $("#delivery_asap:checked").val();
    //busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: "action=setDeliveryOptions&currentController=store&tbl=setDeliveryOptions&" + params,
      dataType: 'json',
      success: function(data) {
        // busy(false);
        window.location.replace(sites_url + "/store/checkout/");
      },
      error: function() {
        //busy(false);
      }
    });
  });
  $('#delivery_asap').on('ifChecked', function(event) {
    $("#delivery_time").val('');
  });
  $('.payment_opt').on('ifChecked', function(event) {
    $(".credit_card_wrap").slideToggle("fast");
  });
  $('.payment_opt').on('ifUnchecked', function(event) {
    $(".credit_card_wrap").slideToggle("fast");
  });
  $(document).on("click", ".cc-add", function() {
    $(".cc-add-wrap").slideToggle("fast");
  });
  if ($('.payment-option-page').is(':visible')) {
    load_cc_list();
  }
  if ($('.merchant-payment-option').is(':visible')) {
    load_cc_list_merchant();
  }
  /************ PLACE ORDER ***************/
  $(document).on("click", ".place_order", function() {
    var minimum = 1;
    var subtotal = parseFloat($("#subtotal_order").val());
    if (isNaN(subtotal)) {
      subtotal = 0;
    }
    if (isNaN(minimum)) {
      minimum = 0;
    }
    if (minimum > subtotal) {
      uk_msg(js_lang.trans_5 + " " + $("#minimum_order_pretty").val());
      return;
    }
    /** if checkout is guest type */
    if ($("#is_guest_checkout").exists()) {
      dump('d2');
    }
    var payment_type = $(".payment_option:checked").val();
    if ($(".payment_option:checked").length <= 0) {
      uk_msg(js_lang.trans_6);
      return;
    }
    if ($("#contact_phone").val() == "") {
      uk_msg(js_lang.trans_7);
      $("#contact_phone").focus();
      return;
    }
    if (payment_type == "ccr") {
      ////console.debug( $(".cc_id:checked").val() );
      if ($(".cc_id:checked").length <= 0) {
        uk_msg(js_lang.trans_8);
        return;
      }
    }
    if (payment_type == "pyr") {
      var selected_payment_provider_name = $("#payment_provider_name:checked").length;
      if (selected_payment_provider_name <= 0) {
        uk_msg(js_lang.trans_40);
        return;
      }
    }
    $("#frm-delivery").submit();
    //form_submit('frm-delivery');
    close_fb();
    location.reload();
    $("#c12,#details").empty();
    //form_submit('frm-customersearchdetail');
  });
  /*ANIMATE*/
  // $('.animated').appear(function() {
  //   var element = $(this);
  //   var animation = element.data('animation');
  //   var animationDelay = element.data('delay');
  //   if (animationDelay) {
  //     setTimeout(function() {
  //       element.addClass(animation + " visible");
  //       element.removeClass('hiding');
  //       if (element.hasClass('counter')) {}
  //     }, animationDelay);
  //   } else {
  //     element.addClass(animation + " visible");
  //     element.removeClass('hiding');
  //     if (element.hasClass('counter')) {}
  //   }
  // }, {
  //   accY: -1
  // });
  /*LOOP THRU STEPS*/
  $(".order-steps li").each(function(index) {
    var current = $(this);
    var link = current.find("a");
    if (current.hasClass("active")) {} else {
      link.attr("href", "javascript:;")
      link.addClass("inactive");
    }
  });
  $('.filter_by').on('ifChecked',function(event) {
    research_merchant();
  });
  $('.filter_by').on('ifUnchecked',function(event) {
    research_merchant();
  });
  $('.filter_by_radio').on('ifChecked',function(event) {
    ////console.debug('d2');
    $(".filter_minimum_clear").show();
    research_merchant();
  });
  $(document).on("click", ".button_filter",function() {
    $(".frm_search_name_clear").show();
    research_merchant();
  });
  $(document).on("click", ".sort_filter",function() {
    var sort_filter = $(this).data("id");
    $("#sort_filter").val(sort_filter);
    $(".sortby_text").text(sort_filter);
    research_merchant(sort_filter);
  });
  $(document).on("click", ".login-link",function() {
    $(".section1").hide();
    $(".section2").fadeIn();
  });
  $(document).on("click", ".signup-link",function() {
    $(".section3").fadeIn();
    $(".section2").hide();
    $(".section1").hide();
  });
  $(document).on("click", ".back-link",function() {
    $(".section1").fadeIn();
    $(".section2").hide();
    $(".section3").hide();
    $(".section-forgotpass").hide();
  });
  $(document).on("click", ".fc-close",function() {
    close_fb();
  });
  $(document).on("click",".remove-rating", function() {
    var params = "action=removeRating&currentController=store&merchant_id=" + $("#merchant_id").val();
    //busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        if (data.code == 1) {
          load_ratings();
          $('#bar-rating').barrating('clear');
          $(".br-widget a").removeClass("br-selected");
          $(".rating_handle").addClass("hide");
        } else {
          uk_msg(data.msg);
        }
      },
      error: function() {
        //busy(false);
      }
    });
  });
  $(document).on("click", ".write-review", function() {
    if ($(this).hasClass("active")) {
      ////console.debug('d2');
      $(".review-content-wrap").slideToggle("fast");
    } else {
      $(".review-content-wrap").slideToggle("fast");
    }
  });
  if ($('.menu-wrapper').is(':visible')) {
    load_reviews();
  }
  /* if ( $(".menu-wrapper").is(":visible") ) {
        var locations;
    locations=[[$("#map_title").val(),$("#merchant_map_latitude").val(),$("#merchant_map_longtitude").val(),16]];
    initializeMarker(locations);
  } */
  $(document).on("click", ".map-li", function() {
    var locations;
    if ($("#google_map_wrap").text() == "") {
      if (typeof $("#merchant_map_latitude").val() === "undefined" || $("#merchant_map_latitude").val() == null || $("#merchant_map_latitude").val() == "") {
        $("#google_map_wrap").html("<p class=\"uk-text-muted\">" + js_lang.trans_9 + "</p>");
        return;
      }
      locations = [
      [$("#map_title").val(), $("#merchant_map_latitude").val(), $("#merchant_map_longtitude").val(), 16]
      ];
      initializeMarker(locations);
    }
  });
  $(document).on("click", ".uk-tab-responsive a", function() {
    var locations;
    if ($("#google_map_wrap").text() == "") {
      if (typeof $("#merchant_map_latitude").val() === "undefined" || $("#merchant_map_latitude").val() == null || $("#merchant_map_latitude").val() == "") {
        $("#google_map_wrap").html("<p class=\"uk-text-muted\">" + js_lang.trans_9 + "</p>");
        return;
      }
      locations = [
      [$("#map_title").val(), $("#merchant_map_latitude").val(), $("#merchant_map_longtitude").val(), 16]
      ];
      initializeMarker(locations);
    }
  });
  $(document).on("click", ".top_sigin", function() {
    var params = "action=loginModal&tbl=loginModal&do-action=sigin&currentController=store";
    open_fancy_box(params);
  });
  $(document).on("click", ".top_signup", function() {
    var params = "action=loginModal&tbl=loginModal&do-action=sigin&currentController=store";
    open_fancy_box(params);
  });
  $(document).on("click", ".edit-review", function() {
    var id = $(this).data("id");
    var params = "action=editReview&currentController=store&tbl=editReview&id=" + id + "&web_session_id=" + $("#web_session_id").val();
    open_fancy_box(params);
  });
  $(document).on("click", ".table_popup", function() {
    var id = $(this).attr("id");
    var value = $(this).attr("value");
    var params = "action=table_popup&currentController=store&id=" + id + "&tbl=table_popup";
    open_fancy_box(params);
  });
  $(document).on("click", "#select_table", function() {
    var params = "action=table_popup&currentController=store&tbl=table_popup";
    open_fancy_box(params);
  });
  $(document).on("click", ".delete-review", function() {
    var id = $(this).data("id");
    var q = confirm(js_lang.trans_10);
    if (q) {
      delete_review(id);
    }
  });
  $(document).on("click", ".print_element", function() {
    //$('.receipt-main-wrap').print();
    $('.receipt-main-wrap').printElement();
  });

  $(document).on("click", "#print", function() {
    printData();
    //var params = "action=viewReceiptPOS&currentController=store&tbl=viewReceiptPOS";
    //open_fancy_box(params);
  });

  function printData() {
    var divToPrint = document.getElementById("tblLocations");
    newWin = window.open("");
    newWin.document.write(divToPrint.outerHTML);
    newWin.print();
    newWin.close();
  }


  /*$(document).on("click", ".view-receipt", function() {
    var params = "action=viewReceipt&currentController=store&tbl=viewReceipt&id=" + $(this).data("id");
    open_fancy_box(params);
  });*/
  $(document).on("click", ".view-receipt1", function() {
    var params = "action=viewReceipt&tbl=viewReceipt&id=" + $(this).data("id") + "&backend=true" + "&currentController=" + $("#currentController").val();
    open_fancy_box(params);
  });

  $(document).on("click", ".edit-order", function() {
    var params = "action=editOrder&tbl=viewReceipt&id=" + $(this).data("id") + "&backend=true" + "&currentController=" + $("#currentController").val();
    open_fancy_box(params);
  });

  $(document).on("click", ".print_receipt_thermal", function() {
    ans = confirm("this will print receipt using your printer addon.\npress ok to continue");
    if (ans) {
      callAjax("printerThermalReceipt", "order_id=" + $(this).data("id") + "&panel=" + current_panel);
    }
  });

  function callAjax(action, params, button) {
    dump("MYCALL");
    dump(action);
    dump(params);
    dump(button);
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


$(document).on("click", ".add-to-cart", function() {
  var id = $(this).data("id");
  var a = confirm(js_lang.trans_11);
  if (a) {
    add_to_order(id);
  }
});
$(document).on("click", ".search-box-wrap  a", function() {
  if ($(this).hasClass("filter_minimum_clear")) {
    return;
  }
  if ($(this).hasClass("frm_search_name_clear")) {
    return;
  }
  var i = $(this).find(".fa");
  if (i.hasClass("fa-caret-up")) {
    i.removeClass("fa-caret-up");
    i.addClass("fa-caret-down");
  } else {
    i.removeClass("fa-caret-down");
    i.addClass("fa-caret-up");
  }
  var parent = $(this).parent();
  var child = parent.find(".uk-list");
  child.slideToggle("fast");
});
$(document).on("click", ".next_step_free_payment", function() {
  next_step_free_payment($(this).data("token"));
});
$(document).on("click", ".row_del", function() {
    /*var ans = confirm(js_lang.deleteWarning);
    if (ans) {
      row_delete($(this).attr("rev"), $("#tbl").val(), $(this));
    }
    */
  });
$(document).on("click", ".filter_minimum_clear", function() {
  $(".filter_minimum").attr("checked", false);
  $('.filter_minimum').iCheck('update');
  $(this).hide();
  research_merchant();
});
$(document).on("click", ".frm_search_name_clear", function() {
  $(".filter_name").val('');
  $(this).hide();
  research_merchant();
});
  //final discount of pos total money
  $(document).on("click", "#ppdiscount", function() {
    var sub_total = $("#total").text();
    //alert(sub_total);
    var params = "action=viewdiscount&currentController=store&sub_total=" + sub_total + "&tbl=viewdiscount";
    open_fancy_box(params);
  });

  $(document).on("click", "#voucher", function() {
    var sub_total = $("#total").text();
    //alert(sub_total);
    var params = "action=dicountAmount&currentController=store&sub_total=" + sub_total + "&tbl=viewdiscount";
    open_fancy_box(params);
  });

  /*contact map*/
  if ($("#map_latitude").length >= 1) {
    if (typeof $("#map_latitude").val() === "undefined" || $("#map_longitude").val() == null) {
      $("#google_map_wrap").html("<p class=\"uk-text-muted\">Map not available</p>");
      return;
    }
    locations = [
    [$("#map_title").val(), $("#map_latitude").val(), $("#map_longitude").val(), 16]
    ];
    initializeMarker(locations);
  }
  $(document).on("click", ".fb-link-login", function() {
    ////console.debug('d2');
    checkLoginState();
  });
  $(document).on("click", ".forgot-pass-link", function() {
    $(".section-forgotpass").fadeIn();
    $(".section3").hide();
    $(".section2").hide();
    $(".section1").hide();
  });
  next_bg();
  $(document).on("click", ".resume-app-link", function() {
    $(".frm-resume-signup").slideToggle("fast");
  });
  $(document).on("click", ".resend-activation-code", function() {
    resend_activation_code($("#token").val());
  });
  if ($("#merchant_header").length >= 1) {
    var merchant_header = upload_url + "/" + $("#merchant_header").val();
    //console.debug(merchant_header);
    $('#menu-with-bg').css('background-image', 'url(' + merchant_header + ')');
  }
  $(document).on("click", ".apply_voucher", function() {
    alert("click");
    return;

    if ($("#voucher_code").val() != "") {
      apply_voucher();
    } else {
      uk_msg(js_lang.trans_22);
    }
  });
  if ($('#restaurant-mini-list').is(':visible')) {
    var t = $("#tab-left-content li:first-child").find(".links");
    //geocode_address(t.data("id"));
    var lat = t.data("lat");
    var lng = t.data("long");
    if (isNaN(lat) && isNaN(lng)) {
      geocode_address(t.data("id"));
    } else {
      //locations=[['test',lat,lng,18]];
      locations = [
      ['', lat, lng, 18]
      ];
      geocode_address2(locations);
    }
  }
  $(document).on("click", ".view-map", function() {
    var lat = $(this).data("lat");
    var lng = $(this).data("long");
    if (isNaN(lat) && isNaN(lng)) {
      geocode_address($(this).data("id"));
    } else {
      var merchantname = $(this).data("merchantname");
      locations = [
      [merchantname, lat, lng, 18]
      ];
      geocode_address2(locations);
    }
  });
}); /*END DOCU*/
function table() {
  var action = $("#action").val();
  var params = $("#frm_table_list").serialize();
  var sInfo = js_lang.trans_12;
  if (action == "ClientCCList") {
    params += "&action=ClientCCList";
    sInfo = js_lang.trans_13;
    sEmptyTable = js_lang.tablet_1;
  } else {
    sInfo = js_lang.trans_13;
    sEmptyTable = js_lang.tablet_1;
  }
  if (action == "searchArea") {
    epp_table = $('#table_list').dataTable({
      "bProcessing": true,
      "bServerSide": true,
      "bFilter": false,
      "bLengthChange": false,
      "sAjaxSource": ajax_url + "?" + params,
      "bDeferRender": true,
      "iDisplayLength": 10,
      "pagingType": "full_numbers",
      "oLanguage": {
        "sInfo": sInfo,
        "sEmptyTable": sEmptyTable,
        "sProcessing": "<p>" + js_lang.tablet_7 + " <i class=\"fa fa-spinner fa-spin\"></i></p>",
        "oPaginate": {
          "sFirst": js_lang.tablet_10,
          "sLast": js_lang.tablet_11,
          "sNext": js_lang.tablet_12,
          "sPrevious": js_lang.tablet_13
        }
      },
      "fnInitComplete": function(oSettings, json) {
        if (oSettings._iRecordsTotal <= 0) {
          $(".ops_notification").show();
        }
      },
      "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
        global_plot_marker[iDisplayIndex] = [ucwords(aData[7]), parseFloat(aData[5]), parseFloat(aData[6]), iDisplayIndex, aData[8], aData[9], aData[10]];
      },
      "fnDrawCallback": function(oSettings) {
        plotMerchantLocationNew(global_plot_marker);
      }
    });
  } else {
    epp_table = $('#table_list').dataTable({
      "bProcessing": true,
      "bServerSide": false,
      "bFilter": false,
      "bLengthChange": false,
      "sAjaxSource": ajax_url + "?" + params,
      //"aaSorting": [[ 0, "desc" ]],
      "oLanguage": {
        "sInfo": sInfo,
        "sEmptyTable": sEmptyTable,
        "sProcessing": "<p>" + js_lang.tablet_7 + " <i class=\"fa fa-spinner fa-spin\"></i></p>",
        "oPaginate": {
          "sFirst": js_lang.tablet_10,
          "sLast": js_lang.tablet_11,
          "sNext": js_lang.tablet_12,
          "sPrevious": js_lang.tablet_13
        }
      },
      "fnInitComplete": function(oSettings, json) {
        if (json.iTotalRecords <= 0) {
          $(".ops_notification").show();
        } else {
          if (action == "searchArea") {
            plotMerchantLocation(json);
          }
        }
      }
    });
  }
}

function table_reload() {
  epp_table.fnReloadAjax();
}

function table_reload_with_params(new_params) {
  var params = $("#frm_table_list").serialize();
  epp_table.fnReloadAjax(ajax_url + "?" + params + new_params);
}

function research_merchant() {
  var filter_delivery_type = '';
  var filter_cuisine = '';
  var filter_promo = '';
  var filter_minimum = '';
  var filter_name = '';
  $('input:checkbox.filter_delivery_type').each(function() {
    var sThisVal = (this.checked ? $(this).val() : "");
    if (sThisVal != "") {
      filter_delivery_type += sThisVal + ",";
    }
  });
  $('input:checkbox.filter_cuisine').each(function() {
    var sThisVal = (this.checked ? $(this).val() : "");
    if (sThisVal != "") {
      filter_cuisine += sThisVal + ",";
    }
  });
  $('input:checkbox.filter_promo').each(function() {
    var sThisVal = (this.checked ? $(this).val() : "");
    if (sThisVal != "") {
      filter_promo += sThisVal + ",";
    }
  });
  filter_minimum = $(".filter_minimum:checked").val();
  filter_name = $("#filter_name").val();
  if (typeof filter_name === "undefined" || filter_name == null) {
    filter_name = '';
  }
  var new_params = '';
  new_params += "&filter_delivery_type=" + filter_delivery_type;
  new_params += "&filter_cuisine=" + filter_cuisine;
  new_params += "&filter_promo=" + filter_promo;
  new_params += "&filter_minimum=" + filter_minimum;
  new_params += "&filter_name=" + filter_name;
  sort_filter = $("#sort_filter").val();
  if (typeof sort_filter === "undefined" || sort_filter == null) {} else {
    new_params += "&sort_filter=" + sort_filter;
  }
  table_reload_with_params(new_params);
}
/* Order Type, Foot Items  */
function open_fancy_box(params) {
  var loadmsg = 'Please wait... Load food item!';
  loader(true,event,loadmsg);
  //busy(true);
  //$('#modalmixitupjs').html("");
  var URL = ajax_url + "/?" + params;
  $("#pos_modal").load(URL, function(result) {
    //var html='<script src="'+sites_url+'/assets/js/jquery.mixitup.min.js"></script>';
    // $('#modalmixitupjs').html(html);
     loader(false,event,loadmsg);
     $('#pos_modal').modal('show');
  });
  //$('#posmixitupjs').html('<script src="'+sites_url+'/assets/js/jquery.mixitup.min.js"></script>');
}



function open_fancy_box2(params) {
  var URL = ajax_url + "/?" + params;
  $.fancybox.open({
    maxWidth: 800,
    closeBtn: false,
    autoSize: true,
    padding: 0,
    margin: 2,
    modal: true,
    type: 'ajax',
    src: URL,
    openEffect: 'elastic',
    closeEffect: 'elastic'
  });
}

function open_fancy_box3(params) {
  var URL = ajax_url + "/?" + params;
  $.fancybox.open({
    maxWidth: 70000000,
    closeBtn: true,
    autoSize: true,
    padding: 0,
    margin: 2,
    modal: true,
    type: 'ajax',
    src: URL,
    openEffect: 'elastic',
    closeEffect: 'elastic'
  });
}

function close_fb() {
  $.fancybox.close();
  $("#pos_modal").modal('hide');
}

function close_model(modal_id) {
  //alert('ho');
  // alert(modal_id.length);
  $(modal_id).modal('hide');
  $(modal_id + " .close").click();

}

$(document).on("click", ".close", function() {
  $('#pos_modal').css('display', 'block');
  $('.modal-backdrop fade show').remove();
  $('.modal fade show').remove();

});
/*function close_model1(modal_id) {
alert(modal_id.length);
$(modal_id).modal('toggle');
$(modal_id + " .close").click();

$(modal_id).removeClass('fade');
$('.modal-backdrop').remove();
 $(".modal-backdrop fade show").remove();


}*/
/*$(document).on("click", ".close", function() {
  $("#pos_modal").model('hide');
  $.fancybox.close();
});*/
function uk_msg(msg) {
  $.UIkit.notify({
    message: msg,
    timeout: 1500,
    //status:"warning"
  });
}

function uk_msg_sucess(msg) {
  $.UIkit.notify({
    message: '<b> <i class="fa fa-check"> </i> ' + msg + ' . . .</b>',
    timeout: 1500,
    status: "success"
  });
}

function uk_msg_warning(msg) {
  $.UIkit.notify({
    message: '<b> <i class="fa fa-warning"></i> ' + msg + ' . . .</b>',
    timeout: 1500,
    status: "warning"
  });
}
if ($('.pos').is(':visible')) {
  load_item_cart();
}

function load_item_cart() {
  var delivery_type = $("#delivery_type").val();
  var params = "action=loadPosItemCart&currentController=merchant&merchant_id=" + $("#merchant_id").val();
  params += "&delivery_type=" + $("#delivery_type").val();
  if ($("#cart_tip_percentage").exists()) {
    params += "&cart_tip_percentage=" + $("#cart_tip_percentage").val();
  }
  params += "&current_page=" + current_page;
  params += "&card_fee=" + card_fee;
  params += addValidationRequest();
  busy(true);
  //alert(params);

  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        $(".pos").html(data.details.html);
        $("#invoice-POS").html(data.details.html);
        //var total = parseFloat(data.details.raw.total.total);
        var extra = parseFloat($("#subtotal_extra_charge").val());
        var dis_amount = data.details.raw.discounted_amount;
        if (dis_amount) {
          var final_dis_amount = total - dis_amount;
          $("#gtotal").html(data.details.raw.total.total);
        }
        $("#discount").html(data.details.raw.total.discounted_amount);
        $("#titems").html(data.details.item_count);
        $("#sub_total").html(data.details.raw.total.subtotal);
        $("#extra").html(extra);
        $("#tds").html(data.details.raw.discounted_amount);
        $("#ttax2").html(data.details.raw.total.taxable_total);
        $("#gtotal").html(data.details.raw.total.total);
        $(".checkout").attr("disabled", false);
        $(".checkout").css({
          'pointer-events': 'auto'
        });
        $(".checkout").addClass("uk-button-success");
        $(".voucher_wrap").show();
      } else {
        $(".pos").html('');
        $("#sub_total").html('0');
        $("#extra").html('0');
        $("#ttax2").html('0');
        $("#gtotal").html('0');
        $(".checkout").attr("disabled", true);
        $(".checkout").css({
          'pointer-events': 'none'
        });
        $(".checkout").removeClass("uk-button-success");
        $(".voucher_wrap").hide();
        uk_msg_warning(data.msg);
      }
    },
    error: function(data) {
      busy(false);
    }
  });
}

function load_item_cart2() {
  var params = "action=loadPosItemCart&currentController=merchant&merchant_id=" + $("#merchant_id").val();
  params += "&delivery_type=" + $("#delivery_type").val();

  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $(".pos2").html(data.details.html);
        var subtotal = parseFloat($("#subtotal_order").val());
        var total = parseFloat($("#subtotal_order2").val());
        var extra = parseFloat($("#subtotal_extra_charge").val());
        var dis_amount = $("#tds").text();
        if (dis_amount) {
          var final_dis_amount = total - dis_amount;
          $("#gtotal").html(final_dis_amount);
        }
        //$("#gtotal").html(subtotal);
        $("#total").html(total);
        $("#extra").html(0);
        $(".checkout").attr("disabled", false);
        $(".checkout").css({
          'pointer-events': 'auto'
        });
        $(".checkout").addClass("uk-button-success");
        $(".voucher_wrap").show();
      } else {
        $(".pos").html('<div class="center">' + data.msg + '</div>');
        $(".checkout").attr("disabled", true);
        $(".checkout").css({
          'pointer-events': 'none'
        });
        $(".checkout").removeClass("uk-button-success");
        $(".voucher_wrap").hide();
      }
    },
    error: function() {
      // busy(false);
    }
  });
}

function load_item_cart_suspend() {
  var order_id;
  var customer_name;
  var table_id;
  var order_type = $("#order_type").val();
  if (order_type == "pickup") {
    order_id = 3;
    table_id = "";
    customer_name = $("#pickup_name").val();
  } else if (order_type == "delivery") {
    order_id = 2;
    table_id = "";
    customer_name = $("#delivary_name").val();
  } else {
    order_id = 1;
    customer_name = $("#tbl_customer_name").val();
    table_id = $("#table_id1").val();
  }
  var params = "action=loadItemCartSuspend&currentController=merchant&merchant_id=" + $("#merchant_id").val() + "&floor_id=" + $("#floor_id").val() + "&table_id=" + $("#table_id").val();
  params += "&delivery_type=" + $("#delivery_type").val() + "&customer_name=" + customer_name + "&table_id=" + table_id + "&order_type=" + order_id;
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $(".pos").html(data.details.html);
        var subtotal = parseFloat($("#subtotal_order").val());
        var total = parseFloat($("#subtotal_order2").val());
        var extra = parseFloat($("#subtotal_extra_charge").val());
        $("#gtotal").html(subtotal);
        $("#total").html(total);
        $("#extra").html(0);
        $(".checkout").attr("disabled", false);
        $(".checkout").css({
          'pointer-events': 'auto'
        });
        $(".checkout").addClass("uk-button-success");
        $(".voucher_wrap").show();
      } else {
        $(".pos").html('<div class="center">' + data.msg + '</div>');
        $(".checkout").attr("disabled", true);
        $(".checkout").css({
          'pointer-events': 'none'
        });
        $(".checkout").removeClass("uk-button-success");
        $(".voucher_wrap").hide();
        $(".table_name").hide();
        $("#c12").html("<div class='alert alert-success' role='alert'> <a href='#'' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>" + data.msg + "</strong></div>");
      }
    },
    error: function(data) {
      //alert(data);
      //busy(false);
    }
  });
}

function load_item_cart_kot(order_submit_type, website_date_picker_format) {
  var params;
  if ($("#order_update_id").val() === "" || typeof($("#order_update_id").val()) == "undefined") {
    params = "action=loadItemCartKot&currentController=merchant";
  } else if ($("#order_update_id").val() != "" || typeof($("#order_update_id").val()) != "undefined") {
    params = "action=UpdateOrderItemCartKot&currentController=merchant";
  }


  params += "&merchant_id=" + $("#merchant_id").val();
  params += "&client_id=" + $("#client_id").val();
  params += "&client_name=" + $("#client_name").val();
  params += "&mobile_no=" + $("#mobile_no").val();
  params += "&order_type=" + $("#order_type").val();
  params += "&waiter_id=" + $("#waiter_id").val();
  //params += "&waiter_id=" + $("#waiter_id").val();
  params += "&order_submit_type=" + order_submit_type;

  if ($("#order_type").val() == "dinein") {
    params += "&floor_id=" + $("#current_table_floor").val();
    params += "&table_id=" + $("#current_table_id").val();
    params += "&no_of_guest=" + $("#txt_noofperson").val();
    params += "&dinein_order_instruction=" + $("#dinein_order_instruction").val();
  } else if ($("#order_type").val() == "delivery") {
    var date_val = $("#order_delivery_date").val();

    if (website_date_picker_format == "DD-MM-Y") {
      var p = date_val.split(/\D/g);
      var excepted_output = [p[2], p[1], p[0]].join("-");
    } else {
      var d = new Date(date_val),
      month = '' + (d.getMonth() + 1),
      day = '' + d.getDate(),
      year = d.getFullYear();

      if (month.length < 2) month = '0' + month;
      if (day.length < 2) day = '0' + day;

      var excepted_output = [year, month, day].join('-');
    }

    params += "&delivery_address_id=" + $("#delivery_address_id").val();
    params += "&order_delivery_date=" + excepted_output;
    params += "&order_delivery_time=" + $("#order_delivery_time").val();
    params += "&delivery_order_instruction=" + $("#delivery_order_instruction").val();
  } else if ($("#order_type").val() == "pickup") {
    params += "&pickup_order_instruction=" + $("#pickup_order_instruction").val();
  }

  //alert(params);

  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        uk_msg_sucess(data.msg);
        $('#customer_deatil').html('');
        load_item_cart();
      } else {
        load_item_cart();
      }
    },
    error: function(error) {
      //alert(error);
      //busy(false);
      uk_msg_warning('something wrong');
    }
  });
}


function load_customer_detail() {
  var params = "action=loadCustomerDetials&currentController=merchant&merchant_id=" + $("#merchant_id").val();
  //params+="&delivery_type="+$("#delivery_type").val();
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      // busy(false);
      $(".customer").html(data.details.html);
    },
    error: function() {
      // busy(false);
    }
  });
}

jQuery(document).ready(function() {
  $(document).on("click", "#reset", function() {
    swal({
      title: "Are you sure?",
      text: "You will clear cart Detail in car table!",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: "Yes, clear it!",
      cancelButtonText: "No, cancel plx!",
      closeOnConfirm: true,
      closeOnCancel: true
    },
    function(isConfirm) {
      if (isConfirm) {
        clearCart();
      } else {
        var msg = "Your cart detail is safe !";
        uk_msg(msg);
      }
    });
  });
});

function clearCart() {
  var params = "action=resetCart&currentController=merchant&tbl=resetCart";
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      load_item_cart();
      if (data.code == 2) {
        uk_msg_sucess(' Reset cart successfully');
      } else {
        //uk_msg_sucess(' Reset cart successfully');
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

jQuery(document).ready(function() {
  $(document).on("click", "#clear_client_detail", function() {
    swal({
      title: "Are you sure?",
      text: "You will clear Customer Detail in POS screen!",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: "Yes, clear it!",
      cancelButtonText: "No, cancel plx!",
      closeOnConfirm: true,
      closeOnCancel: true
    },
    function(isConfirm) {
      if (isConfirm) {
        clearClientDetail();
      } else {
        var msg = "Your Customer detail is safe !";
        uk_msg(msg);
      }
    });
  });
});

function clearClientDetail() {
  var params = "action=clearClientDetail&currentController=merchant";
  params += addValidationRequest();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        $('#loadcustomer').html('');
        uk_msg_sucess(data.msg);
      }
    },
    error: function(error) {
      uk_msg_warning('something wrong...Please try again');
    }
  });
}






$(document).on("click", ".delete_pos_item", function() {
  var row = $(this).data("row");
  var rel = $(this).attr("rel");
  swal({
    title: "Are you sure?",
    text: "You will not be able to recover this imaginary file!",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#DD6B55",
    confirmButtonText: "Yes, delete it!",
    cancelButtonText: "No, cancel plx!",
    closeOnConfirm: true,
    closeOnCancel: true
  }, function(isConfirm) {
    if (isConfirm) {
      delete_item(row);
    } else {
      var msg = "Your table row is safe";
      uk_msg_warning(msg);
    }
  });
});

function delete_item(row) {
  var params = "action=deleteItemPOS&row=" + row;
  params += addValidationRequest();
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      // busy(false);
      if (data.code == 1) {
        load_item_cart();
      }
    },
    error: function() {
      //busy(false);
    }
  });
}




function load_cc_list() {
  var htm = '';
  var params = "action=loadCreditCardList&currentController=store";
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $.each(data.details, function(index, val) {
          $(".uk-list-cc li").remove();
          htm += '<li>';
          htm += '<div class="uk-grid">';
          htm += '<div class="uk-width-1-2">' + val.credit_card_number + '</div>';
          htm += '<div class="uk-width-1-2">&nbsp;<input type="radio" name="cc_id" class="cc_id" value="' + val.cc_id + '"></div>';
          htm += '</div>';
          htm += '</li>';
        });
        $(".uk-list-cc").append(htm);
        $(".cc-add-wrap").hide();
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

function load_cc_list_merchant() {
  var htm = '';
  var params = "action=loadCreditCardListMerchant&currentController=store";
  params += "&merchant_id=" + $("#merchant_id").val();
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $.each(data.details, function(index, val) {
          $(".uk-list-cc li").remove();
          htm += '<li>';
          htm += '<div class="uk-grid">';
          htm += '<div class="uk-width-1-2">' + val.credit_card_number + '</div>';
          htm += '<div class="uk-width-1-2">&nbsp;<input type="radio" name="cc_id" class="cc_id" value="' + val.mt_id + '"></div>';
          htm += '</div>';
          htm += '</li>';
        });
        $(".uk-list-cc").append(htm);
        $(".cc-add-wrap").hide();
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

function add_rating(value, merchant_id) {
  var params = "action=addRating&currentController=store&value=" + value + "&merchant_id=" + merchant_id;
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $(".rating_handle").removeClass("hide");
        load_ratings();
        close_fb();
      } else if (data.code == 3) {
        uk_msg(data.msg);
      } else {
        $('#bar-rating').barrating('clear');
        var params = "action=loginModal&tbl=loginModal&currentController=store&do-action=rating&rating=" + value;
        open_fancy_box(params);
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

function load_ratings() {
  var params = "action=loadRatings&currentController=store&merchant_id=" + $("#merchant_id").val();
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      // busy(false);
      if (data.code == 1) {
        $(".votes_counter").html(data.details.votes + " Votes");
        $(".rate-wrap h6").html(data.details.ratings);
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

function load_top_menu() {
  var params = "action=loadTopMenu&currentController=store";
  // busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $(".section-to-menu-user").append(data.details);
        $(".top_signup").remove();
        $(".top_sigin").remove();
      }
    },
    error: function() {
      // busy(false);
    }
  });
}

function load_reviews() {
  var params = "action=loadReviews&currentController=store&merchant_id=" + $("#merchant_id").val();
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $(".reviews-wrap").html(data.details);
      } else {
        $(".reviews-wrap").html("<div class=\"uk-text-muted\">" + data.msg + "</div>");
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

function delete_review(id) {
  var params = "action=deleteReview&currentController=store&id=" + id + "&web_session_id=" + $("#web_session_id").val();
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        load_reviews();
        close_fb();
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

function sales_summary_reload() {
  var params = $("#frm_table_list").serialize();
  console.debug(params);
  /*epp_table = $('#table_list').dataTable({
         "bProcessing": true,
         "bServerSide": false,
         "sAjaxSource": ajax_url+"?"+params,
         "aaSorting": [[ 0, "desc" ]]
       });   */
       epp_table.fnReloadAjax(ajax_url + "?" + params);
     }

     function add_to_order(order_id) {
      var params = "action=addToOrder&currentController=store&order_id=" + order_id;
  // busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      // busy(false);
      if (data.code == 1) {
        window.location.replace(sites_url + "/store/menu/merchant/" + data.details.restaurant_slug);
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

//order load by waiter id wise
function waiterOrder(waiter_id)
{
  busy(true);
  var params = "action=Search_Order_By_Waiter_Id&currentController=store&waiter_id=" + waiter_id;
  var waiter_html = '';
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data){
      busy(false);
      if (data.details == false){
        $("#search_order").hide();
        waiter_html += '<div class="col-md-12">';
        waiter_html += '<div class="alert alert-info">';
        waiter_html += '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
        waiter_html += '<span aria-hidden="true">X</span>';
        waiter_html += '</button>';
        waiter_html += '<h3 class="text-info">';
        waiter_html += '<i class="fa fa-exclamation-circle"></i>  Waiter order not found for Today...</h3> No Order found for this waiter today. You can place order by selecting this waiter.';
        waiter_html += '</div>';
        waiter_html += '</div>';
      }
      result_order = data.details;
      $.each(result_order, function(key, value) {
        $("#search_order").show();
        (function() {
          setInterval(function() {
            //var newDate = new Date();
            var currentdate = new Date();
            var datetime = "Last Sync: " + currentdate.getFullYear() + "/"
            + (currentdate.getMonth()+1)  + "/"
            + currentdate.getDate() + " @ "
            + currentdate.getHours() + ":"
            + currentdate.getMinutes() + ":"
            + currentdate.getSeconds();

            var datetime = moment(datetime).format('YYYY/MM/DD HH:mm:ss');
            var Item_date = value['date_created'];
            var diff_time;
            var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');

            if (item_time != 'Invalid date') {
              diff_time = moment.utc(moment(datetime, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH:mm:ss");
              $("#my_time_interval_" + value['order_id']).html(diff_time);
              $("#time_interval_"+value['order_id']).val(diff_time);

              var a = diff_time.split(':'); // split it at the colons
              // minutes are worth 60 seconds. Hours are worth 60 minutes.
              var seconds = (+a[0]) * 60 * 60 + (+a[1]) * 60 + (+a[2]);

              var sec_0 = 0; //5 min
              var sec_300 = 300; //5 min
              var sec_600 = 600; //10 min
              var sec_900 = 900; //15 min

              if (seconds > sec_0 && seconds <= sec_300) {
                $("#order_status" + value['order_id']).addClass("card card-outline-inverse");
                $("#table_status" + value['order_id']).addClass("table color-table inverse-table");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #2f3d4a");
              } else if (seconds >= sec_300 && seconds <= sec_600) {
                $("#order_status" + value['order_id']).removeClass("card card-outline-inverse");
                $("#order_status" + value['order_id']).addClass("card card-outline-info");

                $("#table_status" + value['order_id']).removeClass("table color-table inverse-table");
                $("#table_status" + value['order_id']).addClass("table color-table info-table");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #1976d2");

              } else if (seconds >= sec_600 && seconds <= sec_900) {
                $("#order_status" + value['order_id']).removeClass("card card-outline-info");
                $("#order_status" + value['order_id']).addClass("card card-outline-warning");

                $("#table_status" + value['order_id']).removeClass("table color-table info-table");
                $("#table_status" + value['order_id']).addClass("table color-table warning-table ");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #ffb22b");

              } else if (seconds >= sec_900) {
                $("#order_status" + value['order_id']).removeClass("card card-outline-warning");
                $("#order_status" + value['order_id']).addClass("card card-outline-danger");

                $("#table_status" + value['order_id']).removeClass("table color-table warning-table");
                $("#table_status" + value['order_id']).addClass("table color-table danger-table");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #ef5350");
              }
            } else {
              diff_time = '00:00:00';
              $("#my_time_interval_" + value['order_id']).html(diff_time);
              $("#time_interval_"+value['order_id']).val(diff_time);

            }
          }, 200);
        })();

        waiter_html += '<div class="col-md-6 '+value['order_id']+'">';
        waiter_html += '<div id="order_status' + value['order_id'] + '">';
        waiter_html += '<input type="hidden" name="order_id" id="order_id[]" value="'+value['order_id']+'">';
        waiter_html += '<input type="hidden" name="client_name" id="client_name[]" value="'+value['client_name']+'">';
        waiter_html += '<input type="hidden" name="status" id="status[]" value="'+value['main_status']+'">';
        waiter_html += '<input type="hidden" name="trans_type" id="trans_type[]" value="'+value['trans_type']+'">';
        waiter_html += '<input type="hidden" name="time_interval" id="time_interval_'+value['order_id']+'" value="">';

        waiter_html += '<div class="card-header">';
        waiter_html += '<b class="text-white"><i class="fa fa-truck" aria-hidden="true"></i> ' + value['trans_type'] + ' </b>';
        waiter_html += '<b class="text-white">[ ' + value['order_id'] + ' - ' + value['main_status'] + ' ] '+value['client_name']+'</b>';
        waiter_html += '<span class="label label-light-inverse float-right timer" id="my_time_interval_' + value['order_id'] + '"></span>';
        waiter_html += '</div>';
        waiter_html += '<div class="card-body">';
        waiter_html += '<table id="table_status' + value['order_id'] + '">';
        waiter_html += '<thead>';
        waiter_html += '<tr>';
        waiter_html += '<th>Item Name</th>';
        waiter_html += '<th>Kitchen</th>';
        waiter_html += '<th>Action</th>';
        waiter_html += '</tr>';
        waiter_html += '</thead">';
        waiter_html += '<tbody>';

        $.each(value['sub_items'], function(key_1, value_1){

          waiter_html += '<tr>';
            var status_color;
            if(value_1['item_status'] == 'not_ready'){
              status_color = 'fa fa-check-circle';
            }
            else if(value_1['item_status'] == 'in_preparation'){
              status_color = 'fa fa-check-circle text-warning';
            }
            else if(value_1['item_status'] == 'ready'){
              status_color = 'fa fa-check-circle text-info';
            }
            else if(value_1['item_status'] == 'served'){
              status_color = 'fa fa-check-circle text-success';
            }

          waiter_html += '<td>';
          waiter_html += '<i style="margin-left:15px;" class="'+status_color+'"></i>';
          waiter_html += '&nbsp' + value_1['qty'] +' X '+ value_1['item_name'];
          waiter_html += '</td>';
          waiter_html += '<td>' + value_1['kitchen_name'] + '</td>';

            if(value_1['item_status']=='ready'){
              waiter_html +='<td><button type="button" id="btn_served_'+value['order_id']+value_1['item_id']+'" class="btn waves-effect waves-light btn-sm btn-warning" onClick="on_Waiter_Item_Click(\'' + value['order_id'] + '\',\'' + value_1['item_id'] + '\',\'' + value_1['order_detail_id'] + '\',\'' + value['main_status'] + '\',\'' + value_1['item_status'] + '\')">Serve</button></td>';
            }
            else if(value_1['item_status']=='served'){
              waiter_html +='<td>served</td>';
            }
            else
            {
              if (value_1['item_status'] == 'not_ready'){
                waiter_html += '<td>Not Ready</td>';
              }
              else if (value_1['item_status'] == 'in_preparation'){
                waiter_html += '<td>Preparing</td>';
              }
            }
          waiter_html += '</tr>';
        });
        waiter_html += '</tbody">';
        waiter_html += '</table>';
        waiter_html += '</div>';
        waiter_html += '</div>';
        waiter_html += '</div>';


      });
      $("#waiter_wise_load").html(waiter_html);
      },
      error: function(data) {
        //alert(data);
        //busy(false);
      }
  });

}

function Get_Kitchen_Records(food_item_name)
{
  busy(true);
  var kitchen_id = $("#kitchen_id").val();
  var params = "action=Search_Kitchen_Item_By_Id&currentController=store&kitchen_id=" + kitchen_id;
  var kitchen_html = '';

  $.ajax(
  {
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',

    success: function(data)
    {
      busy(false);

      if (data.details == false)
      {
        $("#search_order").hide();
        kitchen_html += '<div class="col-md-12">';
        kitchen_html += '<div class="alert alert-info">';
        kitchen_html += '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
        kitchen_html += '<span aria-hidden="true">X</span>';
        kitchen_html += '</button>';
        kitchen_html += '<h3 class="text-info">';
        kitchen_html += '<i class="fa fa-exclamation-circle"></i>  Kitchen order not found for Today...</h3> No Order found for this Kitchen today. New Order placed then it will be displayed here.';
        kitchen_html += '</div>';
        kitchen_html += '</div>';
      }

      result_kitchen = data.details;


      $.each(result_kitchen, function(key, value)
      {
        $("#search_order").show();

        (function()
        {
          setInterval(function()
          {
            var newDate = new Date();
            var Item_date = value['date_created'];
            var diff_time;
            var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');

            if (item_time != 'Invalid date')
            {
              diff_time = moment.utc(moment(newDate, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH:mm:ss");
              $("#my_time_interval_" + value['order_id']).html(diff_time);
              $("#time_interval_"+value['order_id']).val(diff_time);

              var a = diff_time.split(':'); // split it at the colons
              // minutes are worth 60 seconds. Hours are worth 60 minutes.
              var seconds = (+a[0]) * 60 * 60 + (+a[1]) * 60 + (+a[2]);

              var sec_0 = 0; //5 min
              var sec_300 = 300; //5 min
              var sec_600 = 600; //10 min
              var sec_900 = 900; //15 min

              if (seconds > sec_0 && seconds <= sec_300)
              {
                $("#order_status" + value['order_id']).addClass("card card-outline-inverse");
                $("#table_status" + value['order_id']).addClass("table color-table inverse-table");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #2f3d4a");
              }
              else if (seconds >= sec_300 && seconds <= sec_600)
              {
                $("#order_status" + value['order_id']).removeClass("card card-outline-inverse");
                $("#order_status" + value['order_id']).addClass("card card-outline-info");
                $("#table_status" + value['order_id']).removeClass("table color-table inverse-table");
                $("#table_status" + value['order_id']).addClass("table color-table info-table");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #1976d2");

              }
              else if (seconds >= sec_600 && seconds <= sec_900)
              {
                $("#order_status" + value['order_id']).removeClass("card card-outline-info");
                $("#order_status" + value['order_id']).addClass("card card-outline-warning");
                $("#table_status" + value['order_id']).removeClass("table color-table info-table");
                $("#table_status" + value['order_id']).addClass("table color-table warning-table");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #ffb22b");

              }
              else if (seconds >= sec_900)
              {
                $("#order_status" + value['order_id']).removeClass("card card-outline-warning");
                $("#order_status" + value['order_id']).addClass("card card-outline-danger");
                $("#table_status" + value['order_id']).removeClass("table color-table warning-table");
                $("#table_status" + value['order_id']).addClass("table color-table danger-table");
                $("#order_status" + value['order_id']).css("");
                $("#order_status" + value['order_id']).css("border", "1px dashed #ef5350");
              }
            }
            else
            {
              diff_time = '00:00:00';
              $("#my_time_interval_" + value['order_id']).html(diff_time);
              $("#time_interval_"+value['order_id']).val(diff_time);

            }
          }, 200);
        })();

          kitchen_html += '<div class="'+value['client_name']+' col-lg-6 '+ value['order_id'] +'">';
          kitchen_html += '<div id="order_status' + value['order_id'] + '" class="card-outline-info card">';
          kitchen_html += '<input type="hidden" name="order_id" id="order_id[]" value="'+value['order_id']+'">';
          kitchen_html += '<input type="hidden" name="client_name" id="client_name[]" value="'+value['client_name']+'">';
          kitchen_html += '<input type="hidden" name="status" id="status[]" value="'+value['main_status']+'">';
          kitchen_html += '<input type="hidden" name="trans_type" id="trans_type[]" value="'+value['trans_type']+'">';
          kitchen_html += '<input type="hidden" name="time_interval" id="time_interval_'+value['order_id']+'" value="">';

          kitchen_html += '<div class="card-header">';
          kitchen_html += '<b class="text-white"><i class="fa fa-truck" aria-hidden="true"></i> ' + value['trans_type'] + ' </b>';
          kitchen_html += '<b class="text-white">[ ' + value['order_id'] + ' - ' + value['main_status'] + ' ] '+value['client_name']+'</b>';
          kitchen_html += '<span class="label label-light-inverse float-right timer" id="my_time_interval_'+value['order_id']+'"></span>';
          kitchen_html += '</div>';
          kitchen_html += '<div class="card-body">';
          kitchen_html += '<div class="table-responsive">';
          kitchen_html += '<table id="table_status' + value['order_id'] + '">';
          kitchen_html += '<thead>';
          kitchen_html += '<tr>';
          kitchen_html += '<th>Item Name</th>';
          kitchen_html += '<th>Size</th>';
          kitchen_html += '<th>Cooking Reference</th>';
          kitchen_html += '<th>Ingrediants</th>';
          kitchen_html += '<th>Kitchen</th>';
          kitchen_html += '<th>Action</th>';
          kitchen_html += '</tr>';
          kitchen_html += '</thead">';
          kitchen_html += '<tbody>';
        $.each(value['sub_items'], function(key_1, value_1)
        {
          kitchen_html += '<tr>';

          var status_color;
          if(value_1['item_status'] == 'not_ready')
          {
            status_color = 'fa fa-check-circle';
          }
          else if(value_1['item_status'] == 'in_preparation')
          {
            status_color = 'fa fa-check-circle text-warning';
          }
          else if(value_1['item_status'] == 'ready')
          {
            status_color = 'fa fa-check-circle text-info';
          }
          else if(value_1['item_status'] == 'served')
          {
            status_color = 'fa fa-check-circle text-success';
          }

          if (kitchen_id == value_1['kitchen_id'])
          {
            kitchen_html += '<td>';
            kitchen_html += '<i style="margin-left:15px;" class="'+status_color+'"></i>';
            kitchen_html += '&nbsp' + value_1['qty'] +' X '+ value_1['item_name'];
            kitchen_html += '</td>';
            kitchen_html += '<td>' + value_1['size'] + '</td>';
            kitchen_html += '<td>' + value_1['cooking_ref'] + '</td>';
            kitchen_html += '<td>';
            var ingred_val = value_1['ingredients'];
            if (Array.isArray(ingred_val))
            {
              $.each(ingred_val, function(k, v)
              {
                kitchen_html += v['ingredientName'] + '<br/>';
              });
            }

            kitchen_html += '</td>';
            kitchen_html += '<td>' + value_1['kitchen_name'] + '</td>';

            if (value_1['item_status'] == 'not_ready')
            {
              kitchen_html += '<td><button type="button" id="btn_cook_' + value['order_id'] + value_1['item_id'] + '" class="btn waves-effect waves-light btn-sm btn-warning" onClick="on_Item_Click(\'' + value['order_id'] + '\',\'' + value_1['item_id'] + '\',\'' + value_1['order_detail_id'] + '\',\'' + value['main_status'] + '\',\'' + value_1['item_status'] + '\',\'' + value_1['food_category'] + '\',\'' + value_1['addon_id'] + '\',\'' + value_1['combo_id'] + '\')">Cook</button></td>';
            }
            else if (value_1['item_status'] == 'in_preparation')
            {
              kitchen_html += '<td><button type="button" id="btn_cook_' + value['order_id'] + value_1['item_id'] + '" class="btn waves-effect waves-light btn-sm btn-warning" onClick="on_Item_Click(\'' + value['order_id'] + '\',\'' + value_1['item_id'] + '\',\'' + value_1['order_detail_id'] + '\',\'' + value['main_status'] + '\',\'' + value_1['item_status'] + '\',\'' + value_1['food_category'] + '\',\'' + value_1['addon_id'] + '\',\'' + value_1['combo_id'] + '\')">Ready</button></td>';
            }
            else if (value_1['item_status'] == 'ready')
            {
              kitchen_html += '<td>Ready</td>';
            }
            else if (value_1['item_status'] == 'served')
            {
              //kitchen_html += '<td>Ready</td>';
              kitchen_html += '<td>Served</td>';
            }
          }
          else
          {
            kitchen_html += '<td>';
            kitchen_html += '<i style="margin-left:15px;" class="'+status_color+'"></i>';
            kitchen_html += '&nbsp' + value_1['qty'] +' X '+ value_1['item_name'];
            kitchen_html += '</td>';
            kitchen_html += '<td>' + value_1['size'] + '</td>';
            kitchen_html += '<td>' + value_1['cooking_ref'] + '</td>';
            kitchen_html += '<td> - </td>';
            kitchen_html += '<td>' + value_1['kitchen_name'] + '</td>';
            //kitchen_html += '<td> - </td>';
            if (value_1['item_status'] == 'not_ready')
            {
              kitchen_html += '<td>Not Ready</td>';
            }
            else if (value_1['item_status'] == 'in_preparation')
            {
              kitchen_html += '<td>Preparing</td>';
            }
            else if (value_1['item_status'] == 'ready')
            {
              kitchen_html += '<td>Ready</td>';
            }
            else if (value_1['item_status'] == 'served')
            {
              kitchen_html += '<td>Served</td>';
            }
          }
          kitchen_html += '</tr>';
        });
          kitchen_html += '</tbody">';
          kitchen_html += '</table>';
          kitchen_html += '</div>';
          kitchen_html += '</div>';
          kitchen_html += '</div>';
          kitchen_html += '</div>';

      });
      $("#kitchen_wise_load").html(kitchen_html);
   },
   error: function(data) {
        //alert(data);
        //busy(false);
   }
  });
}
// customer search
function customersearch(evt) {
  //$('#phone_no').addClass('kb-pad');
  evt = (evt) ? evt : event;
  var id;
  id = document.getElementById('phone_no').value;

  if (id) {
    var charCode = (evt.charCode) ? evt.charCode : ((evt.which) ? evt.which : evt.keyCode);

    if (charCode == 9) {
      $("#phone_no").blur();
      var menulink = "javascript:;";
      var menuclass = "customersearch";
      //  call the link when enter the mobile no
      var link = $('<a  href="' + menulink + '" class="' + menuclass + '" rel="' + id + '" >');
      $("#javascript").append(link);
      $(link.click());
    }
  } else {
    uk_msg_warning("Wrong Contact Number");
  }
}



/*$(document).ready(function() {
  $("#Search_Food_Item_Text").on("keyup", function() {
    $('#Search_Food_Item_Text').addClass('kb-text');
    var value = $(this).val();
    if (value.length !== 0) {
      Search_Food_Item(value);
    } else {
      Search_Food_Item(0);
    }
  });
});

function Search_Food_Item(food_item_name) {
  if (food_item_name == undefined) {
    uk_msg_warning('Please enter item name or code');
    $("#Search_Food_Item_Text").focus();
    return;
  }

  var val_serach = $("#Search_Food_Item_Text").val();
  var params = "action=Search_Food_Item_By_Name&currentController=store&food_item_name=" + val_serach;
  var foodItem = '';

  $("#itemList").html('');

  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      result_of_food_item = data.details;
      $("#preloader").hide();
      foodItem += '<div class="tab-pane active" id="category" role="tabpanel">';
      foodItem += '<div class="row" style="margin:auto;">';
      if (data.code == 1) {
        $.each(result_of_food_item, function(key, value) {
          foodItem += '<div class="col-xs-3 col-sm-2 p-1 text-center" data-toggle="tooltip" title="' + value['item_name'] + '">';
          foodItem += '<button type="button" rel="' + value['item_id'] + '" class="btn btn-block btn-outline-info food-pos-item">';
          if (value['photo']) {
            foodItem += '<img src="../upload/' + value['photo'] + '" alt="Card image cap">';
          } else {
            foodItem += '<img src="../upload/default.png">';
          }
          foodItem += '<p class="text-center"><small>' + value['item_name'] + '</small></p></button>';
          foodItem += '</div>';


           foodItem += '<div class="col-lg-2 col-md-6">';
           foodItem += '<a href="javascript:;" data-toggle="tooltip" title="'+value['item_name']+'" data-category_id=" " class="text-center food-pos-item" rel="'+value['item_id']+'" style="pos-item: none;">';
           foodItem += '<div class="card">';
               //foodItem += '<h6 class="modal-title ribbon ribbon-default">Rice (Basmati)</h6>';
               if(value['photo'])
               {
                 foodItem += '<img class="card-img-top img-responsive restro_hybrid_img" src="../upload/' + value['photo'] + '" alt="Card image cap">';
               }else{
                 foodItem += '<img class="card-img-top img-responsive restro_hybrid_img" src="../upload/default.png">';
               }
               foodItem += '<div class="card-body">';
               foodItem += '<h6><span><b>'+value['item_name']+'</b></span></h6>';
               if (value['discount'] != '') {
                 foodItem += '<h6><span class="label label-light-danger m-b-5"><b><strike>'+value['prices']+'</b></strike></span> </h6>';
                 foodItem += '<span class="label label-light-info"><b>'+value['discount_price']+'</b></span>';
               }else{
                 foodItem += '<span class="label label-light-info"><b>'+value['prices']+'</b></span>';
               }
               foodItem +=  '</div>';
               foodItem += '</div>';
               foodItem +=  '</a>';
               foodItem +=' </div>';
             });
      } else {
        uk_msg_warning(data.msg);
      }
      foodItem += '</div>';
      foodItem += '</div>';

      $("#itemList").html(foodItem);
      $('[data-toggle="tooltip" data-placement="top"]').tooltip();
    },
    error: function(data) {
      uk_msg_warning(data.msg);
      $("#preloader").hide();
    }
  });
}
*/


// POS-ITEM select category and Load Item
function clcikFoodCategory(foodCategoryId) {
  busy(true);
  var params = "action=Fetch_Category_Wise_FoodItem&currentController=store&food_category_id=" + foodCategoryId;
  var foodItem = '';
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      result_of_food_item = data.details;
      if (result_of_food_item.length > 0) {
        foodItem += '<div class="tab-pane active" id="category' + foodCategoryId + '" role="tabpanel">';
        foodItem += '<div class="row" style="margin: auto;" id="category_product_tab">';
        $.each(result_of_food_item, function(key, value) {
          foodItem += '<div class="col-xs-3 col-sm-2 p-1 text-center">';
          foodItem += '<button type="button" rel="' + value['item_id'] + '" class="btn btn-block btn-outline-info food-pos-item">';
          if (value['photo']) {
            foodItem += '<img src="../upload/' + value['photo'] + '" alt="Card image cap">';
          } else {
            foodItem += '<img src="../upload/default.png">';
          }
          foodItem += '<p class="text-center"><small>' + value['item_name'] + '</small></p></button>';
          foodItem += '</div>';
        });
        foodItem += '</div>';
        foodItem += '</div>';
      } else {
        foodItem += '<div class="tab-pane p-10 active" id="category' + foodCategoryId + '" role="tabpanel">';
        foodItem += '<div class="row">';
        foodItem += '<div class="col-lg-12">';
        foodItem += '<div class="alert alert-danger">';
        foodItem += '<button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">X</span></button>';
        foodItem += '<h3 class="text-danger">Please add Food Item!</h3>';
        foodItem += '</div>';
        foodItem += '</div>';
        foodItem += '</div>';
        foodItem += '</div>';
      }
      $("#itemList").html(foodItem);
      $('[data-toggle="tooltip" data-placement="top"]').tooltip();
      busy(false);
    },
    error: function(data) {
      //alert(data);
    }
  });
}

function itemcategory_select(food_category_id) {
  var params = "action=Fetch_Category_Wise_FoodItem&currentController=store&food_category_id=" + food_category_id;
  var food_item_html = '';
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      result_of_food_item = data.details;
      if (result_of_food_item.length > 0) {
        $.each(result_of_food_item, function(key, value) {
          if (value['photo']) {
            food_item_html += '<a href="javascript:;" rel="' + value['item_id'] + '" data-category_id="' + food_category_id + '" class="col-lg-2 col-md-3 col-xs-6 pos-item"><img src="../upload/' + (value['photo'] ? value['photo'] : 'default.png') + '" style="max-width:100%;width:100px;height:60px" class="img-rounded">';
          } else {
            food_item_html += '<a href="javascript:;" rel="' + value['item_id'] + '" data-category_id="' + food_category_id + '" class="col-lg-2 col-md-3 col-xs-6 pos-item" ><img src="../upload/default.png" style="max-width:100%;width:100px;height:60px" class="img-rounded">';
          }
          //item name
          food_item_html += '<span>' + value['item_name'] + '</span>';
          food_item_html += '<label>';

          if (value['discount'] != '') {
            food_item_html += '<div class="normal-price left"><strike>' + value['prices'] + '</strike></div>';
            food_item_html += '<div class="sale-price left">' + value['discount_price'] + '</div>';
          } else {
            food_item_html += value['prices'];
          }

          food_item_html += '</label>';
          food_item_html += '</a>';
        });
      } else {
        food_item_html += '<div class="alert alert-danger">';
        food_item_html += '<button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">X</span></button>';
        food_item_html += '<h3 class="text-danger">Please add Food Item!</h3>';
        food_item_html += '</div>';
      }
      //alert(food_item_html);
      $("#item_list").html(food_item_html);
    },
    error: function(data) {
      //alert(data);
      //busy(false);
    }
  });
}

function next_step_free_payment(token) {
  var params = "action=merchantFreePayment&currentController=store&token=" + token;
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      // busy(false);
      if ($("#merchant_email_verification").val() == "yes") {
        window.location.replace(sites_url + "/store/merchantSignup/Do/thankyou2/token/" + token);
      } else {
        window.location.replace(sites_url + "/store/merchantSignup/Do/step4/token/" + token);
      }
    },
    error: function() {
      //busy(false);
    }
  });
}

function row_delete(id, tbl, object) {
  var form_id = $("form").attr("id");
  rm_notices();
  //busy(true);
  var params = "action=rowDelete&tbl=" + tbl + "&row_id=" + id + "&whereid=" + $("#whereid").val();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        $("#" + form_id).before("<div class=\"uk-alert uk-alert-success\">" + data.msg + "</div>");
        tr = object.closest("tr");
        tr.fadeOut("slow");
      } else {
        $("#" + form_id).before("<div class=\"uk-alert uk-alert-danger\">" + data.msg + "</div>");
      }
    },
    error: function() {
      //busy(false);
      $("#" + form_id).before("<div class=\"uk-alert uk-alert-danger\">" + js_lang.trans_14 + "</div>");
    }
  });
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
    if ($("#map_marker").exists()) {
      var image = upload_url + "/" + $("#map_marker").val();
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map,
        icon: image
      });
    } else {
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map
      });
    }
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
    map.setZoom(16);
    google.maps.event.removeListener(listener);
  });
}

function initializeMarkerNew(locations, divname) {
  window.map = new google.maps.Map(document.getElementById(divname), {
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    scrollwheel: false
  });
  var contentString = [];
  for (i = 0; i < locations.length; i++) {
    contentString[i] = '<div class="marker-info-wrap">';
    contentString[i] += locations[i][6];
    contentString[i] += "<div>" + js_lang.trans_35 + " : " + locations[i][0] + "</div>";
    contentString[i] += "<div>" + js_lang.trans_36 + " : " + locations[i][4] + "</div>";
    contentString[i] += "<a href=\"" + sites_url + "/store/menu/merchant/" + locations[i][5] + "\" >" + js_lang.trans_37 + "</a>";
    contentString[i] += "</div>";
    var infowindow = new google.maps.InfoWindow({
      content: contentString[i]
    });
    var bounds = new google.maps.LatLngBounds();
    var image = upload_url + "/" + $("#map_marker").val();
    if ($("#map_marker").exists()) {
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map,
        icon: image
      });
    } else {
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map
      });
    }
    google.maps.event.addListener(marker, 'click', (function(marker, i) {
      return function() {
        infowindow.setContent(contentString[i]);
        infowindow.open(map, marker);
      }
    })(marker, i));
    bounds.extend(marker.position);
    /*google.maps.event.addListener(marker, 'click', (function (marker, i) {
        return function () {
            infowindow.setContent(locations[i][0]);
            infowindow.open(map, marker);
        }
      })(marker, i));*/
    }
    map.fitBounds(bounds);
    var listener = google.maps.event.addListener(map, "idle", function() {
      map.setZoom(13);
      google.maps.event.removeListener(listener);
    });
  }
/*=============================================================
END GOOGLE MAP MARKER
=============================================================*/
function fb_register(object) {
  var fb_params = '';
  $.each(object, function(key, value) {
    fb_params += key + "=" + value + "&";
  });
  rm_notices();
  //busy(true);
  var params = "action=FBRegister&currentController=store&" + fb_params;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        load_top_menu();
        if ($('.checkout-page').is(':visible')) {
          window.location.reload();
        }
        close_fb();
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      //busy(false);
    }
  });
}
/*CHANGE BACKGROUND*/
//var handle_bg=setInterval(next_bg, 5000);
var backgrounds = [
sites_url + "/assets/images/b-1.jpg",
sites_url + "/assets/images/b-2.jpg",
sites_url + "/assets/images/b-3.jpg",
sites_url + "/assets/images/b-4.jpg",
sites_url + "/assets/images/b-5.jpg",
sites_url + "/assets/images/b-6.jpg",
];

function next_bg() {
  var numLow = 1;
  var numHigh = 6;
  var adjustedHigh = (parseFloat(numHigh) - parseFloat(numLow)) + 1;
  var numRand = Math.floor(Math.random() * adjustedHigh) + parseFloat(numLow);
  var bg_img = backgrounds[numRand];
  ////console.debug(bg_img);
  if (typeof bg_img === "undefined" || bg_img == null) {} else {
    $(".banner-wrap").addClass("bg-fadein");
    $(".banner-wrap").css('background', 'url(' + bg_img + ')');
  }
}

function resend_activation_code(token) {
  $(".resend-activation-code").css({
    'pointer-events': 'none'
  });
  var params = "action=resendActivationCode&currentController=store&token=" + token;
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      $(".resend-activation-code").css({
        'pointer-events': 'auto'
      });
      // busy(false);
      if (data.code == 1) {}
        uk_msg(data.msg);
    },
    error: function() {
      $(".resend-activation-code").css({
        'pointer-events': 'auto'
      });
      //  busy(false);
    }
  });
}

function apply_voucher() {
  alert('click');
  return;

  var action = "applyVoucher";

  if ($(".apply_voucher").text() == js_lang.trans_23) {
    action = "removeVoucher";
  }

  if (action == "removeVoucher") {
    var a = confirm("Are you sure?");

    if (!a) {
      return;
    }
  }
  var code = $("#voucher_code").val();
  var params = "action=" + action + "&currentController=store&voucher_code=" + code + "&merchant_id=" + $("#merchant_id").val();
  //busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',

    success: function(data) {
      //busy(false);
      if (data.code == 1) {
        //console.debug(action);
        load_item_cart();
        if (action == "removeVoucher") {
          $(".apply_voucher").text(js_lang.trans_24);
          $("#voucher_code").show();
        } else {
          $("#voucher_code").hide();
          $(".apply_voucher").text(js_lang.trans_23);
        }
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      //busy(false);
    }
  });
}
/***************************************
GET CURRENT LOCATION
***************************************/
jQuery(document).ready(function() {
  /*if ($("#google_auto_address").val() == "yes") {} else {
    if ($("#google_default_country").val() == "yes") {
      $("#s").geocomplete({
        country: $("#admin_country_set").val()
      });
    } else {
      $("#s").geocomplete();
    }
  }
  $("#origin").geocomplete({
    country: $("#admin_country_set").val()
  });*/

  function success_geo(position) {
    if ($("#s").val() != "") {
      return;
    }
    /*console.debug(position.coords.latitude);
    console.debug(position.coords.longitude);   */
    //getAddress(position.coords.latitude,position.coords.longitude);
    var lat = position.coords.latitude;
    var lng = position.coords.longitude;
    var latlng = new google.maps.LatLng(lat, lng);
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({
      'latLng': latlng
    }, function(results, status) {
      if (status == google.maps.GeocoderStatus.OK) {
        //dump(results[0]);
        if (results[1]) {
          if (typeof results[0].formatted_address === "undefined" || results[0].formatted_address == null) {
            $("#s").val(results[1].formatted_address);
            $(".st").val(results[1].formatted_address);
          } else {
            $("#s").val(results[0].formatted_address);
            $(".st").val(results[0].formatted_address);
          }
        } else {
          uk_msg(js_lang.trans_27);
        }
      } else {
        uk_msg(js_lang.trans_28 + " " + status);
      }
    });
  }
  //if( $('#s').is(':visible') ) {
  //if ( $("#s").length>0 ){
  //if ( $(".home-page").length>0 ){
    if ($(".banner-wrap").length > 0) {
      if (navigator.geolocation) {
        if ($("#disabled_share_location").val() == "") {
          navigator.geolocation.getCurrentPosition(success_geo);
        }
      } else {
        error('Geo Location is not supported');
      }
    }

    function getAddress(lat, lng) {
      var params = "action=geoReverse&currentController=store&lat=" + lat + "&lng=" + lng;
    //busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        if (data.code == 1) {
          if ($("#s").val() == "") {
            $("#s").val(data.details);
          }
        } else {
          uk_msg(data.msg);
        }
      },
      error: function() {
        //busy(false);
      }
    });
  }
  $(document).on("click", ".get_direction_btn", function() {
    if ($("#origin").val() == "") {
      uk_msg(js_lang.trans_25);
    } else {
      $(".direction_output").css({
        "display": "none"
      });
      display_direction();
    }
  });
  if ($('.rating-wrapper').is(':visible')) {
    if ($("#from_address ").val() == "") {
      var params = "action=enterAddress&currentController=store&tbl=enterAddress";
      open_fancy_box(params);
    }
  }
  $(document).on("click", ".change-address", function() {
    var params = "action=enterAddress&currentController=store&tbl=enterAddress";
    open_fancy_box(params);
  });
  if ($("#sisowbank").exists()) {
    $("#sisowbank").addClass("uk-form-width-large");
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
  jQuery.fn.exists = function() {
    return this.length > 0;
  }
  if ($("#is_merchant_open").exists()) {
    if ($("#is_merchant_open").val() == 2) {
      var merchant_close_msg = $("#merchant_close_msg").val();
      if (typeof merchant_close_msg === "undefined" || merchant_close_msg == null) {
        merchant_close_msg(js_lang.trans_30);
      } else {
        //uk_msg(merchant_close_msg);
        uk_msg_warning(merchant_close_msg);
      }
    }
  }
  $(document).on("click", "a.share", function(ev) {
    social_popup($(this).attr("rel"));
    ev.preventDefault();
    return;
  });
  $(document).on("change", "#delivery_type", function() {
    var delivery_type = $(this).val();
    if (delivery_type == "pickup") {
      $(".delivery-asap").hide();
      $("#delivery_time").attr("placeholder", js_lang.trans_38);
    } else {
      $(".delivery-asap").show();
      $("#delivery_time").attr("placeholder", js_lang.trans_39);
    }
    load_item_cart();
  });
  if (jQuery('#photo').is(':visible')) {
    createUploader('photo', 'photo');
  }
  if ($("#search-tabs").exists()) {
    $("#search-tabs").show();
    $("#search-tabs").tabs();
  }
  if ($(".fancybox").exists()) {
    $(".fancybox").fancybox();
  }
  $('.payment_cod').on('ifChecked', function(event) {
    $(".change_wrap").slideToggle("fast");
  });
  $('.payment_cod').on('ifUnchecked', function(event) {
    $(".change_wrap").slideToggle("fast");
  });
  if ($(".is_holiday").exists()) {
    uk_msg($(".is_holiday").val());
  }
  if ($(".merchant-gallery-wrap").exists()) {
    $('.merchant-gallery-wrap').magnificPopup({
      delegate: 'a',
      type: 'image',
      closeOnContentClick: false,
      closeBtnInside: false,
      mainClass: 'mfp-with-zoom mfp-img-mobile',
      image: {
        verticalFit: true,
        titleSrc: function(item) {
          return '';
        }
      },
      gallery: {
        enabled: true
      },
      zoom: {
        enabled: true,
        duration: 300, // don't foget to change the duration also in CSS
        opener: function(element) {
          return element.find('img');
        }
      }
    });
  }
  $('.payment_pyr').on('ifChecked', function(event) {
    $(".payment-provider-wrap").slideToggle("fast");
  });
  $('.payment_pyr').on('ifUnchecked', function(event) {
    $(".payment-provider-wrap").slideToggle("fast");
  });

  /*isImageLoaded('featured-restaurant-list');
  $(document).on("click", ".goto-category", function(ev) {
    var class_name = $(this).data("id");
    scroll_class(class_name);
  });*/

}); /*END DOCU*/
function featuredListing() {
  if ($(".bxslider").exists()) {
    $(".bxslider").show();
    $(".feature-merchant-loader").remove();
    $('.bxslider').bxSlider({
      minSlides: 8,
      maxSlides: 9,
      slideWidth: 150,
      slideMargin: 10,
      pager: false,
      onSliderLoad: function(currentIndex) {}
    });
  }
}

function featuredListingMobile() {
  if ($(".bxslider2").exists()) {
    $('.bxslider2').bxSlider({
      minSlides: 2,
      maxSlides: 3,
      slideWidth: 150,
      slideMargin: 10,
      pager: false,
      onSliderLoad: function(currentIndex) {}
    });
  }
  if ($(".bxslider3").exists()) {
    $('.bxslider3').bxSlider({
      minSlides: 1,
      maxSlides: 1,
      slideWidth: 150,
      slideMargin: 10,
      pager: false,
      onSliderLoad: function(currentIndex) {}
    });
  }
}

/*function isImageLoaded(classname)
{
$('.' + classname).imagesLoaded();
.always(function(instance, image)
{
  //console.log('all images loaded');
  featuredListing();
  featuredListingMobile();
}).done(function(instance) {
  //console.log('all images successfully loaded');
}).fail(function() {
  //console.log('all images loaded, at least one is broken');
}).progress(function(instance, image) {
  var result = image.isLoaded ? 'loaded' : 'broken';
  var $item = $(image.img).parent();
  //dump($item);
  $item.removeClass('isloading');
  //console.log( 'image is ' + result + ' for ' + image.img.src );
});
}*/

function social_popup(url) {
  w = 700;
  h = 436;
  var left = (screen.width / 2) - (w / 2);
  var top = (screen.height / 2) - (h / 2);
  window.open(url, 'sharer', 'toolbar=0,status=0,width=700,height=436' + ', top=' + top + ', left=' + left);
}
/*$(window).load(function() {
$('.flexslider').flexslider({
  animation: "slide",
  animationLoop: false,
  itemWidth: 100,
  itemMargin: 5
});
});*/
function display_direction() {
  $(".direction_output").css({
    "min-height": "300px",
    "display": "block"
  });
  var directionsService = new google.maps.DirectionsService();
  var directionsDisplay = new google.maps.DirectionsRenderer();
  var map = new google.maps.Map(document.getElementById('google_map_wrap'), {
    zoom: 7,
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    scrollwheel: false
  });
  directionsDisplay.setMap(map);
  directionsDisplay.setPanel(document.getElementById('direction_output'));
  switch ($("#travel_mode").val()) {
    case "DRIVING":
    var request = {
      origin: $("#origin").val(),
      destination: $("#resto_address").val(),
      travelMode: google.maps.DirectionsTravelMode.DRIVING
    };
    break;
    case "WALKING":
    var request = {
      origin: $("#origin").val(),
      destination: $("#resto_address").val(),
      travelMode: google.maps.DirectionsTravelMode.WALKING
    };
    break;
    case "BICYCLING":
    var request = {
      origin: $("#origin").val(),
      destination: $("#resto_address").val(),
      travelMode: google.maps.DirectionsTravelMode.BICYCLING
    };
    break;
    case "TRANSIT":
    var request = {
      origin: $("#origin").val(),
      destination: $("#resto_address").val(),
      travelMode: google.maps.DirectionsTravelMode.TRANSIT
    };
    break;
  }
  directionsService.route(request, function(response, status) {
    if (status == google.maps.DirectionsStatus.OK) {
      directionsDisplay.setDirections(response);
    } else {
      uk_msg(js_lang.trans_26 + " " + status)
      $(".direction_output").css({
        "display": "none"
      });
    }
  });
}

function geocode_address(address) {
  var geocoder;
  var map;
  geocoder = new google.maps.Geocoder();
  var mapOptions = {
    scrollwheel: false,
    zoom: 18,
    //center: latlng,
    mapTypeId: google.maps.MapTypeId.ROADMAP
  }
  map = new google.maps.Map(document.getElementById('maps_side'), mapOptions);
  geocoder.geocode({
    'address': address
  }, function(results, status) {
    //console.debug(results[0].geometry.location.k);
    //console.debug(results[0].geometry.location.B);
    if (status == google.maps.GeocoderStatus.OK) {
      map.setCenter(results[0].geometry.location);
      if ($("#map_marker").exists()) {
        var image = upload_url + "/" + $("#map_marker").val();
        var marker = new google.maps.Marker({
          map: map,
          position: results[0].geometry.location,
          icon: image
        });
      } else {
        var marker = new google.maps.Marker({
          map: map,
          position: results[0].geometry.location
        });
      }
    } else {
      uk_msg(status);
    }
  });
}

function geocode_address2(locations) {
  window.map = new google.maps.Map(document.getElementById('maps_side'), {
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    scrollwheel: false
  });
  var infowindow = new google.maps.InfoWindow();
  var bounds = new google.maps.LatLngBounds();
  for (i = 0; i < locations.length; i++) {
    if ($("#map_marker").exists()) {
      var image = upload_url + "/" + $("#map_marker").val();
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map,
        icon: image
      });
    } else {
      marker = new google.maps.Marker({
        position: new google.maps.LatLng(locations[i][1], locations[i][2]),
        map: map
      });
    }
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
    map.setZoom(18);
    google.maps.event.removeListener(listener);
  });
}

function dump(data) {
  console.debug(data);
}

function getSizeList(value) {

  busy(false);
  var val_item = value.split("|");
  var clicked_item_id = val_item[0];
  var clicked_recipe_id = val_item[1];
  var tmp_var = clicked_item_id + clicked_recipe_id;
  var is_available = false;

  //---Start---Check For Sufficient FoodItem Ingredients--------------
  $.ajax({
    type: 'POST',
    url: ajax_url,
    async: false,
    data: "action=Get_Fooditem_Avail_Ajax&currentController=merchant&clicked_item_id=" + clicked_item_id + "&clicked_recipe_id=" + clicked_recipe_id,
    dataType: 'json',
    success: function(data) {
      alert(data);
      busy(true);
      if (data.details == true) {
        is_available = true;
      } else {
        if (tmp_var) {
          $('input[type="radio"][class^=main_chk_' + tmp_var + ']').prop('checked', false);
          $("#recipe_ingredents").empty();
        }
        is_available = false;
        uk_msg_warning("FoodItem Not Available...");
      }
    },
    error: function(data) {
      busy(false);
    }
  });
  //---End-----Check For Sufficient FoodItem Ingredients--------------

  if (is_available == true) {
    var result = value.split('|');
    $('#recipe_ingredents').html('');
    var item_id = $("#item_id").val();
    var params = "action=myPriceClcik&currentController=store&token=" + value + "&item_id=" + item_id;
    params += addValidationRequest();

    busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',

      success: function(data) {
        busy(false);
        var html = '';
        if (data.code == 1) {
          $.each(data.details, function(key, v) {
            if (v.required == '1') {
              html += '<div class="col-lg-3 p-2">';
              html += '<input type="checkbox" class="check" data-checkbox="icheckbox_line" data-label="' + v.ingredientName + '" name="ingredients[]" id="' + v.ingredientName + '" value="' + v.ingredientName + '" checked >';
              html += '</div>';
            } else {
              html += '<div class="col-lg-3 p-2">';
              html += '<input type="checkbox" class="check" data-checkbox="icheckbox_line" data-label="' + v.ingredientName + '" name="ingredients[]" id="' + v.ingredientName + '" value="' + v.ingredientName + '" checked >';
              html += '</div>';
            }
          });
          $("#recipe_ingredents").html(html);
          icheckfirstinit();
        } else {
          uk_msg_warning(data.msg);
        }
      },
      error: function(data) {
        //alert(data);
        busy(false);
      }
    });
  }
}

function subItem_multiple(sub_item_category) {
  var val_item = sub_item_category.split("|");
  var clicked_item_id = val_item[0];
  var clicked_recipe_id = val_item[4];

  var is_available = false;
  //---Start---Check For Sufficient FoodItem Ingredients--------------
  $.ajax({
    type: 'POST',
    url: ajax_url,
    async: false,
    data: "action=Get_Fooditem_Avail_Ajax&currentController=merchant&clicked_item_id=" + clicked_item_id + "&clicked_recipe_id=" + clicked_recipe_id,
    dataType: 'json',
    success: function(data) {
      if (data.details == true) {
        is_available = true;
      } else {
        if (clicked_item_id) {
          $('input[type="checkbox"][class^=chk_bx_' + clicked_item_id + ']').prop('checked', false);
        }
        is_available = false;
        uk_msg_warning("AddOn Item Not Available...");
      }
    },
    error: function(data) {
      //alert(data);
      //busy(false);
    }
  });
  //---End-----Check For Sufficient FoodItem Ingredients--------------
}
// POS-Item popup
function subItem(sub_item_category, data_sub_item) {
  var val_item = data_sub_item.split("|");
  var clicked_item_id = val_item[0];
  var clicked_recipe_id = val_item[4];
  var clicked_subcat_id = val_item[5];
  var tmp_var = clicked_subcat_id + clicked_item_id;
  var is_available = false;
  //---Start---Check For Sufficient FoodItem Ingredients--------------
  $.ajax({
    type: 'POST',
    url: ajax_url,
    async: false,
    data: "action=Get_Fooditem_Avail_Ajax&currentController=merchant&clicked_item_id=" + clicked_item_id + "&clicked_recipe_id=" + clicked_recipe_id,
    dataType: 'json',
    success: function(data) {
      if (data.details == true) {
        is_available = true;
      } else {
        if (tmp_var) {
          $('input[type="radio"][class^=unchk_' + tmp_var + ']').prop('checked', false);
          $("#addon_ingred_cls" + clicked_subcat_id).empty();
        }
        is_available = false;
        uk_msg_warning("AddOn Item Not Available...");
      }
    },
    error: function(data) {
      //alert(data);
      busy(false);
    }
  });
  //---End-----Check For Sufficient FoodItem Ingredients--------------

  if (is_available == true) {
    var sub_item = data_sub_item.split('|');
    var sub_item_category = sub_item_category.split('_')[2];
    $(".remove_" + sub_item_category).html('');
    //$(".remove_"+sub_item_category+'_'+sub_item_category+'_'++).html('');
    var params = "action=getSubCategoryIngredients&currentController=store&sub_item_id=" + sub_item[0] + "&sub_item_name=" + sub_item[2];
    params += addValidationRequest();
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        //busy(false);
        var html = '';
        if (data.code == 1) {
          $.each(data.details, function(key, v) {
            if (v.required == '1') {
              html += '<div class="col-md-2">';
              html += '<input type="checkbox" class="filled-in chk-col-black" name="addonitem_ingredients[' + sub_item_category + '][' + v.ingredient_id + ']" id="ingredients_' + v.ingredient_id + '" value="' + sub_item_category + '|' + sub_item[0] + '|' + v.ingredient_name + '" checked >';
              html += '<label for="ingredients_' + v.ingredient_id + '">' + v.ingredient_name + '</label>';
              html += '</div>';
            } else {
              html += '<div class="col-md-2">';
              html += '<input type="checkbox" class="filled-in chk-col-black" name="addonitem_ingredients[' + sub_item_category + '][' + v.ingredient_id + ']" id="ingredients_' + v.ingredient_id + '" value="' + sub_item_category + '|' + sub_item[0] + '|' + v.ingredient_name + '" checked >';
              html += '<label for="ingredients_' + v.ingredient_id + '">' + v.ingredient_name + '</label>';
              html += '</div>';
            }
          });
          $(".sub-item_" + sub_item_category + '_' + sub_item[0]).html(html);
        } else {
          uk_msg_warning(data.msg);
        }
      },
      error: function(data) {
        //alert(data);
        busy(false);
      }
    });
  }
}

/*$(document ).on("click",".sub_item", function() {
var data_sub_item = $(this).attr("id");
var sub_item      = data_sub_item.split('_')[2];
alert(sub_item);
});*/
function photo(data) {
  var img = '';
  $(".preview").show();
  img += "<img src=\"" + upload_url + "/" + data.details.file + "\" alt=\"\" title=\"\" class=\"uk-thumbnail uk-thumbnail-mini\" >";
  img += "<input type=\"hidden\" name=\"photo\" value=\"" + data.details.file + "\" >";
  img += "<p><a href=\"javascript:rm_preview();\">" + js_lang.removeFeatureImage + "</a></p>";
  $(".image_preview").html(img);
  $("#branch_code").removeAttr("data-validation");
  $("#date_of_deposit").removeAttr("data-validation");
  $("#time_of_deposit").removeAttr("data-validation");
  $("#amount").removeAttr("data-validation");
}

function rm_preview() {
  $(".image_preview").html('');
  $("#branch_code").attr("data-validation", 'required');
  $("#date_of_deposit").attr("data-validation", 'required');
  $("#time_of_deposit").attr("data-validation", 'required');
  $("#amount").attr("data-validation", 'required');
}

function plotMerchantLocation(json) {
  if ($(".search-map-wrap").exists()) {
    var s = [];
    var x = 0;
    var y = 1;
    $.each(json.aaData, function(index, val) {
      s[x] = [ucwords(val[7]), parseFloat(val[5]), parseFloat(val[6]), y, val[8], val[9], val[10]]
      x++;
      y++;
    });
    $(".search-map-wrap").show();
    initializeMarkerNew(s, 'search-map-wrap');
  }
}

function ucwords(str) {
  return (str + '').replace(/^([a-z\u00E0-\u00FC])|\s+([a-z\u00E0-\u00FC])/g, function($1) {
    return $1.toUpperCase();
  });
}
$.validate({
  language: jsLanguageValidator,
  form: '#frm-subscribe',
  onError: function() {},
  onSuccess: function() {
    form_submit('frm-subscribe');
    return true;
  }
});
jQuery(document).ready(function() {
  if ($("#hide_foodprice").exists()) {
    if ($("#hide_foodprice").val() == "yes") {
      $(".food-price-wrap").hide();
      //$(".ux-price").hide();
      $(".hide-food-price").hide();
      $("#menu-wrap .grid-1").css({
        "width": "100%"
      });
    }
  }
  $(document).on("click", ".close-receipt", function() {
    close_fb();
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
  $(document).on("click", ".ui-timepicker a", function() {
    if ($("#frm-book").exists()) {
      $("#booking_time").removeAttr("style");
      var parent = $("#booking_time").parent();
      parent.find(".form-error").remove();
    }
  });
});

function plotMerchantLocationNew(s) {
  if ($(".search-map-wrap").exists()) {
    if (s.length >= 1) {
      $(".search-map-wrap").show();
      initializeMarkerNew(s, 'search-map-wrap');
    }
  }
}


/*$(document).ready(function(){
	$('.launch-modal').click(function(){
		$('#pos_modal').modal({
			backdrop: 'static'
		});
	});
});
*/


if ($(".mobile_inputs").exists()) {
  if ($("#mobile_country_code").exists()) {
    $(".mobile_inputs").intlTelInput({
      autoPlaceholder: false,
      defaultCountry: $("#mobile_country_code").val(),
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: false,
      //onlyCountries: ["ph"],
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
    });
  } else {
    $(".mobile_inputs").intlTelInput({
      autoPlaceholder: false,
      autoHideDialCode: true,
      nationalMode: false,
      autoFormat: false,
      //onlyCountries: ["ph"],
      utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js",
    });
  }
}


$('.kb-text').keyboard({
  autoAccept: true,
  alwaysOpen: false,
  openOn: 'focus',
  usePreview: false,
  layout: 'custom',
  //layout: 'qwerty',
  display: {
    bksp: '\u2190',
    accept: 'return',
    default: 'ABC',
    meta1: '123',
    meta2: '#+=',
  },
  customLayout: {
    default: [
    'q w e r t y u i o p {bksp}',
    'a s d f g h j k l {enter}',
    '{s} z x c v b n m , . {s}',
    '{meta1} {space} {cancel} {accept}',
    ],
    shift: [
    'Q W E R T Y U I O P {bksp}',
    'A S D F G H J K L {enter}',
    '{s} Z X C V B N M / ? {s}',
    '{meta1} {space} {meta1} {accept}',
    ],
    meta1: [
    '1 2 3 4 5 6 7 8 9 0 {bksp}',
    '- / : ; ( ) \u20ac & @ {enter}',
    '{meta2} . , ? ! \' " {meta2}',
    '{default} {space} {default} {accept}',
    ],
    meta2: [
    '[ ] { } # % ^ * + = {bksp}',
    '_ \\ | &lt; &gt; $ \u00a3 \u00a5 {enter}',
    '{meta1} ~ . , ? ! \' " {meta1}',
    '{default} {space} {default} {accept}',
    ],
  },

  // el is the pressed key (button) object; it is null when the real keyboard enter is pressed
  accepted: function(base, el, e) {
    var value = $(this).val();
    if (value.length !== 0) {
      Search_Food_Item(value);
    }
  },

});
$('.kb-pad').keyboard({
  restrictInput: true,
  preventPaste: true,
  autoAccept: true,
  alwaysOpen: false,
  openOn: 'click',
  usePreview: false,
  layout: 'custom',
  display: {
    b: '\u2190:Backspace',
  },
  customLayout: {
    default: ['1 2 3 {b}', '4 5 6 . {clear}', '7 8 9 0 %', '{accept} {cancel} {tab}'],
  },
  accepted: function(base, el, e) {
    //customersearch(evt);
  },
});

// Action key function list

/*$.extend($.keyboard.keyaction, {
	enter: function(base) {

		if (base.$el.is('textarea')) {
			base.insertText('\r\n');
		} else {
			base.accept();
		}
	},
});*/

$('#ingridents').on('change', function() {
  var id = this.value;
  var params = "action=checkIn&currentController=store&ingridents=" + id;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      alert(data.msg);
    },
    error: function(data) {
      alert(data);
    }
  });
});

if ($('#loadcustomer').is(':visible')) {
  loadcustomerCart();
}


function loadcustomerCart() {
  var contact_phone = encodeURIComponent($("#phone_no").val());
  var params = "action=loadCustomerCart&currentController=store&merchant_id=" + $("#merchant_id").val();
  params += "&phone_no=" + contact_phone;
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
        //alert(data.details.html);
        $("#loadcustomer").html(data.details.html);
        $(function() {
          $('[data-toggle="tooltip" data-placement="top"]').tooltip()
        });
      } else {
        // $("#loadcustomer").html('<div class="alert alert-danger">' + data.msg + '</div>');
        //$("#loadcustomer").html('<div class="center">' + data.msg + '</div>');
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function check_combo() {
  var selected_food_item_id = document.getElementById('combofooditem' + xval).value;
  //alert(selected_food_item_id);
  var params = "action=getkitchenidonfooditemchange_ajx&currentController=store&selected_food_item_id=" + selected_food_item_id;

  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      // alert(data.Details);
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

$(document).on("click","#to_kitchen", function()
{
  //alert('to_kitchen');
  form_submit('pos-form');
});

$(document).on("click","#to_hold", function()
{
  //alert('to_hold');
  form_submit('pos-form');
});

function order_count() {
  var html="";
  $.ajax({
    type     : "POST",
    url      : sites_url+"/merchant/LoadOrderCount",
    data     : "",
    dataType : 'json',
    success: function(data) {
      if(data.length!==0){
        html+='<span class="hidden-sm-up"><i class="fa fa-cutlery"></i></span>';
        html+='<span class="hidden-xs-down"><i class="fa fa-cutlery"></i> Order Status</span>';
        html+='<span class="label-order label-rouded label-themecolor">'+data.length+'</span>';
      }
      else{
        html+='<span class="hidden-sm-up"><i class="fa fa-cutlery"></i></span>';
        html+='<span class="hidden-xs-down"><i class="fa fa-cutlery"></i> Order Status</span>';
      }
      $("#order_status").html(html);
    },
    error: function(data) {
      uk_msg_warning('something wrong');
    }
  });

}

function getaddonclick(subcat_id, subitem_id, value) {
  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/LoadIngridentsFromReceipee",
    data: { rec_id: value },
    dataType: 'json',
    success: function(data) {
      $(".addoningredient_"+subcat_id).empty();
      //$("#addoningredient_"+subcat_id+"_"+ subitem_id).empty();
      if (data == 2) {
        uk_msg_warning("Not found Recipe optional Ingredients");
      } else if (data == 3) {
        uk_msg_warning('Not found recipe');
      } else {
        var html = '';
        html += '<div class="row">';
        $.each(data, function(k, v) {
          if (v.required == 1) {
            html += '<div class="col-md-3 pl-4">';
            html += '<input type="checkbox" class="filled-in chk-col-black" name="sub_item_ingredients['+subcat_id+']['+subitem_id+'][]"id="ingredients_'+subitem_id+'_'+v.ingredients_id +'"value="' + v.ingredients_id + '|' + v.ingredients + '" checked >';
            html += '<label for="ingredients_'+subitem_id+'_' + v.ingredients_id + '">' + v.ingredients + '</label>';
            html += '</div>';
          } else {
            html += '<div class="col-md-3 pl-4">';
            html += '<input type="checkbox" class="filled-in chk-col-black" name="sub_item_ingredients[' + subcat_id + '][' + subitem_id + '][]" id="ingredients_'+subitem_id+'_' + v.ingredients_id + '" value="' + v.ingredients_id + '|' + v.ingredients + '" checked >';
            html += '<label for="ingredients_'+subitem_id+'_' + v.ingredients_id + '">' + v.ingredients + '</label>';
            html += '</div>';
          }
        });
        html += '</div>';
        $("#addoningredient_"+subcat_id+"_"+ subitem_id).append(html);
      }
    },
    error: function(data) {
      uk_msg_warning('something wrong');
    }
  });
}



function busyLoader(msg){
  $('body').IncipitInit({
    backgroundColor : "rgba(92, 108, 197, 0.83)",
    icon    : "solid-snake",
    note    : true,
    logo    : true,
    logoSrc : sites_url+"/assets/images/logo-white.png",
    noteCustom: msg
  });
}

function loader(action,event,msg) {
  if(action == true){
    busyLoader(msg);
    $.Incipit('show');
  }else if(action == false){
    setTimeout(function() {
      $.Incipit('hide');
    });
  }
}
