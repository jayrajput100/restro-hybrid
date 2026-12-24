var $ = jQuery.noConflict();
var locations;
var global_plot_marker = [];
jQuery.fn.exists = function() {
  return this.length > 0;
}

function rm_notices() {
  $(".uk-alert").remove();
}

function uk_msg(msg) {
  $.UIkit.notify({
    message: msg,
    timeout: 1500,
    //status:"warning"
  });
}

function uk_msg_sucess(msg) {
  $.UIkit.notify({
    message: '<i class="fa fa-check"> </i> ' + msg + ' . . .',
    timeout: 1500,
    status: "success"
  });
}

function uk_msg_warning(msg) {
  $.UIkit.notify({
    message: '<i class="fa fa-warning"></i> ' + msg + ' . . .',
    timeout: 1500,
    status: "warning"
  });
}
$(document).ready(function() {
  load_item_cart();
});

function close_fb() {
  $.fancybox.close();
  $("#waiter_modal").modal('hide');
}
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
// Open fancy popup
function open_fancy_box(params) {
  var URL = ajax_url + "/?" + params;
  $("#waiter_modal").load(URL, function(result) {
    $('#waiter_modal').modal('show');
  });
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

function addValidationRequest() {
  var params = '';
  params += "&yii_session_token=" + yii_session_token;
  params += "&YII_CSRF_TOKEN=" + YII_CSRF_TOKEN;
  return params;
}

function onlyNumbers(evt) {
  var e = event || evt; // for trans-browser compatibility
  var charCode = e.which || e.keyCode;
  if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;
  return true;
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
        uk_msg_sucess(data.msg);
        if (action == "placeOrderPOS") {
          clearClientDetail();
          clearCart();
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
          close_fb();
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
        if (action == "placeOrderPOS") {
          $("#" + data.details).focus();
          uk_msg_warning(data.msg);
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
$(document).on("click", "#back_customer_order", function(event) {
  var loadmsg = 'Please wait... Customer change order!';
  loader(true,event,loadmsg);
  var mobile_no = encodeURIComponent($("#contact_phone").val());
  var params = "action=viewCustomerSearchDetails&currentController=store&contact_no=" + mobile_no + "&tbl=viewCustomerSearchDetails";
  loader(false,event,loadmsg);
  open_fancy_box(params);
});
$(document).on("click", "#select_table_id", function() {
  var contact_no = $("#contact_phone").val();
  var table = $('input:radio[name=floorid_table_id]:checked').val();
  if ($('input:radio[name=floorid_table_id]:checked').length == 0) {
    uk_msg_warning('Please select any one table');
    $("input:radio[name=floorid_table_id]").focus();
    return;
  } else {
    checkTableSeat(contact_no, table);
  }
});

function checkTableSeat(contact_no, table) {
  var id = encodeURIComponent(contact_no);
  var params = "action=checkTableSeat&currentController=merchant&contact_no=" + id + "&tbl=checkTable";
  params += "&floorid_table_id=" + table;
  open_fancy_box(params);
}
// customer add click button
$(document).on("click", ".addcustomer", function() {
  var menurel = $(this).attr("rel");
  var params = "action=viewCustomerData&currentController=merchant&contact_no=" + menurel + "&tbl=viewCustomerData";
  open_fancy_box(params);
});
// Customer search in waiter pos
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
$(document).on("click", ".customersearch", function(event) {
  var loadmsg = 'Please wait... search customer data!';
  loader(true,event,loadmsg);
  var id = encodeURIComponent($(this).attr('rel'));
  var params = "action=viewCustomerSearchDetails&currentController=store&contact_no=" + id + "&tbl=viewCustomerSearchDetails";
  loader(false,event,loadmsg);
  open_fancy_box(params);
});

function viewDineinPOSDetails(event) {
  event = (event) ? event : event;
  var charCode = (event.charCode) ? event.charCode : ((event.which) ? event.which : event.keyCode);
  var id = document.getElementById('contact_phone').value;
  if (charCode == 1) {
    var menulink = "javascript:;";
    var menuclass = "viewDineinPOSDetails";
    var menurel = id;
    var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  }
}
//Select Delivery Address
$(document).on("click", "#select_delivery_address", function() {
  if ($("#order_delivery_date").val().length == 0) {
    uk_msg_warning('Plase select Delivery Date');
    $("#order_delivery_date").focus();
    return;
  } else if ($("#order_delivery_time").val().length == 0) {
    uk_msg_warning('Plase select Delivery time');
    $("#order_delivery_time").focus();
    return;
  } else if ($('input:radio[name=select_address]:checked').length == 0) {
    uk_msg_warning('Plase select address');
    $("#select_address").focus();
    return;
  }
  form_submit('frm-select_delivery_address');
});

function delivery_order(event) {
  event = (event) ? event : event;
  var charCode = (event.charCode) ? event.charCode : ((event.which) ? event.which : event.keyCode);
  var id = document.getElementById('contact_phone').value;
  if (charCode == 1) {
    var menulink = "javascript:;";
    var menuclass = "customer_address_detail";
    var menurel = id;
    var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  }
}
$(document).on("click", "#select_pickup_id", function() {
  if ($('input:radio[name=select_pickup_id]:checked').length == 0) {
    uk_msg_warning('Please pick up name');
    $("select_pickup_id").focus();
    return;
  }
  form_submit('frm-select_pickup');
});

function pickup_order(event) {
  event = (event) ? event : event;
  var charCode = (event.charCode) ? event.charCode : ((event.which) ? event.which : event.keyCode);
  var id = document.getElementById('contact_phone').value;
  //var id =  encodeURIComponent(document.getElementById('contact_phone').value);
  if (charCode == 1) {
    var menulink = "javascript:;";
    var menuclass = "customer_pick_order";
    var menurel = id;
    var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  }
}
$(document).on("click", ".viewDineinPOSDetails", function() {
  var loadmsg = 'Please wait... Customer select Dinein order!';
  loader(true,event,loadmsg);
  var id = encodeURIComponent($(this).attr('rel'));
  var params = "action=viewDineinPOSDetails&currentController=store&contact_no=" + id + "&tbl=viewDineinPOSDetails";
  loader(false,event,loadmsg);
  open_fancy_box(params);
});
$(document).on("click", ".customer_address_detail", function(event) {
  var loadmsg = 'Please wait... Customer select address order!';
  loader(true,event,loadmsg);
  var id = encodeURIComponent($(this).attr('rel'));
  var params = "action=viewCustomerAddressDetails&currentController=store&contact_no=" + id + "&tbl=viewCustomerAddressDetails";
  loader(false,event,loadmsg);
  open_fancy_box(params);
});
$(document).on("click", ".customer_pick_order", function(event) {
  var loadmsg = 'Please wait... Customer select pick order!';
  loader(true,event,loadmsg);
  var id = encodeURIComponent($(this).attr('rel'));
  var params = "action=viewPickDetails&currentController=store&contact_no=" + id + "&tbl=viewPickDetails";
  loader(false,event,loadmsg);
  open_fancy_box(params);
});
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
                    diff_time = moment.utc(moment(newDate, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
                    $("#" + value.floor_id + '_' + value.table_id + '_' + value.client_id).html(diff_time);
                  } else {
                    diff_time = '00 : 00 : 00';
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
              } else {
                html += '<input name="floorid_table_id" value="' + value.floor_id + '_' + value.table_id + '" type="radio" id="' + value.floor_id + '_' + value.table_id + '" class="with-gap radio-col-deep-orange">';
                html += '<label for="' + value.floor_id + '_' + value.table_id + '">' + value.table_name + ' ( ' + value.table_seat + ' )</label>';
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
$(document).on("click", "#check-seat", function() {
  var params;
  if ($("#table-seat").val().length == 0) {
    uk_msg_warning('Please add table seat');
    $("#table-seat").focus();
    return;
  } else {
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
    $.ajax({
      type: 'POST',
      url: ajax_url,
      data: params,
      dataType: 'json',
      async: false,
      success: function(data) {
        if (data.code == 1) {
          loadcustomerCart();
          $('#waiter_modal').modal('hide');
        }
      },
      error: function(data) {
        //busy(false);
      }
    });
  }
});
if ($('#waiterloadcustomer').is(':visible')) {
  loadcustomerCart();
}
//load customer cart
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
        $("#waiterloadcustomer").html(data.details.html);
        $(function() {
          $('[data-toggle="tooltip"]').tooltip()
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
//load itemcart 
function load_item_cart() {
  var delivery_type = $("#delivery_type").val();
  var params = "action=loadPosItemCart&currentController=merchant&merchant_id=" + $("#merchant_id").val();
  params += "&delivery_type=" + $("#delivery_type").val();
  if ($("#cart_tip_percentage").exists()) {
    params += "&cart_tip_percentage=" + $("#cart_tip_percentage").val();
  }
  //params += "&current_page=" + current_page;
  //params += "&card_fee=" + card_fee;
  params += addValidationRequest();
  busy(true);
  //alert(params);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      //alert(data.details);
      busy(false);
      if (data.code == 1) {
        $(".waitercart").html(data.details.html);
        $("#invoice-POS").html(data.details.html);
        var total = parseFloat(data.details.raw.total.total);
        var extra = parseFloat($("#subtotal_extra_charge").val());
        var dis_amount = data.details.raw.discounted_amount;
        if (dis_amount) {
          var final_dis_amount = total - dis_amount;
          $("#gtotal").html(data.details.raw.total.total);
        }
        //alert(data.details.raw.total.subtotal);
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
        $('[data-toggle="tooltip"]').tooltip();
      } else {
        $(".waitercart").html('');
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
        $('[data-toggle="tooltip"]').tooltip();
      }
    },
    error: function(data) {
      busy(false);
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
        $('#waiterloadcustomer').html('');
        uk_msg_sucess(data.msg);
      }
    },
    error: function(error) {
      uk_msg_warning('something wrong...Plase try again');
    }
  });
}
// Customer add
$(document).on("click", ".frm_customer", function() {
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
    $("#f_name").focus();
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
$(document).on("click", ".food-pos-item", function(event) {
  var loadmsg = 'Please wait... Load food item!';
  loader(true,event,loadmsg);
  var isallow = false;
  var customer_contact_no = encodeURIComponent($("#mobile_no").val());
  $.ajax({
    type: 'POST',
    url: ajax_url,
    data: "action=CustomerContactSearch&currentController=merchant&customer_contact_no='" + customer_contact_no + "'&tbl=CustomerContactSearch",
    dataType: 'json',
    async: false,
    success: function(data) {
       loader(false,event,loadmsg);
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
  if ($('.waitercart').html().length == 47) {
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
    params += "&category_id=" + $(this).data("category_id");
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

function clearKotClientDetail() {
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
        //uk_msg_sucess(data.msg);
      }
    },
    error: function(error) {
      uk_msg_warning('something wrong...Plase try again');
    }
  });
}

function getSizeList(value) {
  busy(false);
  var val_item = value.split("|");
  var clicked_item_id = val_item[4];
  var clicked_recipe_id = val_item[3];
  var clicked_size_id = val_item[2];
  var tmp_var = clicked_item_id + clicked_size_id;
  var is_available = false;
  //---Start---Check For Sufficient FoodItem Ingredients--------------
  $.ajax({
    type: 'POST',
    url: ajax_url,
    async: false,
    data: "action=Get_Fooditem_Avail_Ajax&currentController=merchant&clicked_item_id=" + clicked_item_id + "&clicked_recipe_id=" + clicked_recipe_id,
    dataType: 'json',
    success: function(data) {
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

function getaddonclick(subcat_id, subitem_id, value,event) {
  var loadmsg = 'Please wait... search customer data!';
  loader(true,event,loadmsg);

  $.ajax({
    type: "POST",
    url: sites_url + "/merchant/LoadIngridentsFromReceipee",
    data: {rec_id: value},
    dataType: 'json',
    success: function(data) {
      loader(false,event,loadmsg);
      $(".addoningredient_" + subcat_id).empty();
      $("#addoningredient_" + subcat_id).empty();
      if (data == 2) {
        uk_msg_warning("Not found Recipe optional Ingredients");
      } else if (data == 3) {
        uk_msg_warning('Not found recipe');
      } else {
        var html = '';
        $.each(data, function(k, v) {
          if (v.required == 1) {
            html += '<div class="col-md-4">';
            html += '<input type="checkbox" class="filled-in chk-col-black" name="addoningredient[' + subcat_id + '][' + subitem_id + '][]" id="ingredients_' + v.ingredients_id + '" value="' + v.ingredients_id + '|' + v.ingredients + '" checked >';
            html += '<label for="ingredients_' + v.ingredients_id + '">' + v.ingredients + '</label>';
            html += '</div>';
          } else {
            html += '<div class="col-md-4">';
            html += '<input type="checkbox" class="filled-in chk-col-black" name="addoningredient[' + subcat_id + '][' + subitem_id + '][]" id="ingredients_' + v.ingredients_id + '" value="' + v.ingredients_id + '|' + v.ingredients + '" checked >';
            html += '<label for="ingredients_' + v.ingredients_id + '">' + v.ingredients + '</label>';
            html += '</div>';
          }
        });
        $("#addoningredient_" + subcat_id).append(html);
      }
    },
    error: function(data) {
      uk_msg_warning('something wrong');
    }
  });
}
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
        var required_addon_id = $(this).data("id");
        var required_addon_name = $(this).data("name");
        /*remove sub item with no values*/
        addon_type = $(".sub_item_name_" + required_addon_id).data("type");
        if (addon_type == "select") {
          var required_addon_selected = $(".sub_item_name_" + required_addon_id + " :selected").val();
          if (empty(required_addon_selected) || required_addon_selected == "0") {
            addon_err = js_lang.trans_47 + " - " + required_addon_name + "<br/>";
            $(".require_addon_" + required_addon_id).after("<p class=\"req_addon_msg text-danger text-small top10\">" + addon_err + "</p>").fadeIn("slow");
          }
        } else {
          var required_addon_selected = $(".sub_item_name_" + required_addon_id + ":checked").length;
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
  form_submit('frm-fooditem');
});
$(document).on("click", ".edit_pos_item", function() {
  var id = $(this).attr("rel");
  var row = $(this).data("row");
  var params = "action=viewPosItem&currentController=store&item_id=" + id + "&tbl=viewPosItem&row=" + row;
  open_fancy_box(params);
});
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

function waiterOrder(waiter_id) {
  var params = "action=Search_Order_By_Waiter_Id&currentController=store&waiter_id=" + waiter_id;
  var kitchen_html = '';
  var waiterHtml = '';
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      if (data.details == false) {
        kitchen_html += '<div class="row">';
        kitchen_html += '<div class="col-lg-10 col-md-10 m-l-20">';
        kitchen_html += '<div class="alert alert-info">';
        kitchen_html += '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
        kitchen_html += '<span aria-hidden="true">X</span>';
        kitchen_html += '</button>';
        kitchen_html += '<h3 class="text-info">';
        kitchen_html += '<i class="fa fa-exclamation-circle"></i>  Waiter order not found for Today...</h3> No Order found for this waiter today. You can place order by selecting this waiter.';
        kitchen_html += '</div>';
        kitchen_html += '</div>';
        kitchen_html += '</div>';
        $("#waiter_wise_load").html(kitchen_html);
      }
      result_order = data.details;
      $.each(result_order, function(key, value) {
        kitchen_html += '<div class="col-lg-6">';
        kitchen_html += '<div id="order_status' + value['order_id'] + '">';
        kitchen_html += '<div class="card-header">';
        kitchen_html += '<a class="text-white"><i class="fa fa-truck" aria-hidden="true"></i> ' + value['trans_type'] + ' </a>';
        kitchen_html += '<a class="text-white">[ ' + value['order_id'] + ' - ' + value['main_status'] + ' ]</a>';
        kitchen_html += '<span class="label label-light-inverse float-right timer" id="my_time_interval_' + value['order_id'] + '"></span>';
        kitchen_html += '</div>';
        kitchen_html += '<div class="card-body">';
        kitchen_html += '<div class="table-responsive">';
        kitchen_html += '<table id="table_status' + value['order_id'] + '" >';
        kitchen_html += '<thead>';
        kitchen_html += '<tr>';
        kitchen_html += '<th>Item Name</th>';
        kitchen_html += '<th>Status</th>';
        kitchen_html += '<th>Kitchen</th>';
        kitchen_html += '<th>Action</th>';
        kitchen_html += '</tr>';
        kitchen_html += '</thead">';
        kitchen_html += '<tbody>';
        $.each(value['sub_items'], function(key_1, value_1) {
          var status_color;
          if (value_1['item_status'] == 'not_ready') {
            status_color = 'fa fa-check-circle';
          } else if (value_1['item_status'] == 'in_preparation') {
            status_color = 'fa fa-check-circle text-warning';
          } else if (value_1['item_status'] == 'ready') {
            status_color = 'fa fa-check-circle text-info';
          } else if (value_1['item_status'] == 'served') {
            status_color = 'fa fa-check-circle text-success';
          }
          kitchen_html += '<tbody>';
          kitchen_html += '<tr>';
          kitchen_html += '<td>';
          kitchen_html += '<i style="margin-left:15px;" class="' + status_color + '"></i>';
          kitchen_html += '&nbsp' + value_1['qty'] + ' X ' + value_1['item_name'];
          kitchen_html += '</td>';
          kitchen_html += '<td>' + value_1['item_status'] + '</td>';
          kitchen_html += '<td>' + value_1['kitchen_name'] + '</td>';
          if (value_1['item_status'] == 'ready') {
            kitchen_html += '<td><button type="button" id="btn_served_' + value['order_id'] + value_1['item_id'] + '" class="btn waves-effect waves-light btn-sm btn-warning" onClick="on_Waiter_Item_Click(\'' + value['order_id'] + '\',\'' + value_1['item_id'] + '\',\'' + value_1['order_detail_id'] + '\',\'' + value['main_status'] + '\',\'' + value_1['item_status'] + '\')">Serve</button></td>';
          } else if (value_1['item_status'] == 'served') {
            kitchen_html += '<td>served</td>';
          } else {
            if (value_1['item_status'] == 'not_ready') {
              kitchen_html += '<td>Not Ready</td>';
            } else if (value_1['item_status'] == 'in_preparation') {
              kitchen_html += '<td>Preparing</td>';
            }
          }
          kitchen_html += '</tr>';
          kitchen_html += '</tbody>';
        });
        kitchen_html += '</tbody">';
        kitchen_html += '</table>';
        kitchen_html += '</div>';
        kitchen_html += '</div>';
        kitchen_html += '</div>';
        kitchen_html += '</div>';
        (function() {
          setInterval(function() {
            var newDate = new Date();
            var currentdate = new Date();
            var datetime = "Last Sync: " + currentdate.getFullYear() + "/" +
              (currentdate.getMonth() + 1) + "/" +
              currentdate.getDate() + " @ " +
              currentdate.getHours() + ":" +
              currentdate.getMinutes() + ":" +
              currentdate.getSeconds();
            var datetime = moment(datetime).format('YYYY/MM/DD HH:mm:ss');
            var Item_date = value['date_created'];
            var diff_time;
            var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');
            if (item_time != 'Invalid date') {
              diff_time = moment.utc(moment(datetime, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
              $("#my_time_interval_" + value['order_id']).html(diff_time);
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
              diff_time = '00 : 00 : 00';
              $("#my_time_interval_" + value['order_id']).html(diff_time);
            }
          }, 999);
        })();
      });
      $("#waiter_wise_load").html(kitchen_html);
    },
    error: function(data) {
      //alert(data);
      //busy(false);
    }
  });
}
$(document).on("click", "#to_kitchen", function() {
  form_submit('waiter-pos-form');
});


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