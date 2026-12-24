/*version 1.0.5*/
/*version 1.0.6*/
/*version 1.0.7*/
/*version 1.0.8*/
/*version 1.0.9*/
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
  jQuery(".j_date").datepicker({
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
  jQuery(".j_date2").datepicker({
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
    isRTL: false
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

function busy(e) {
  if (e) {
    $('body').css('cursor', 'wait');
  } else $('body').css('cursor', 'auto');
  if (e) {
    $("body").before("<div class=\"preloader\"></div>");
  } else $(".preloader").remove();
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
  busy(true);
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
      busy(false);
      btn.attr("disabled", false);
      btn.val(btn_cap);
      return;
    }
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
      //scroll(form_id);
      if (data.code == 1) {
        $("#" + form_id).before("<p class=\"uk-alert uk-alert-success\">" + data.msg + "</p>");
        setTimeout(function() {
          $(".uk-alert-success").fadeOut();
        }, 4000);
        uk_msg_sucess(data.msg);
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
          close_fb();
          load_item_cart();
        }
        if (action == "customerAdd") {
          close_fb();
          $(".customer").html(data.details.html);
        }
        if (action == "searchCustomer") {
          close_fb();
          $(".customer").html(data.details.html);
        }
        if (action == "searchCustomer") {
          close_fb();
          $(".customer").html(data.details.html);
        }
        if (action == "addCreditCard") {
          load_cc_list();
        }
        if (action == "addCreditCardMerchant") {
          load_cc_list_merchant();
        }
        if (action == "placeOrder") {
          //////console.debug(data.details.payment_type);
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
          /*if ( $("#merchant_email_verification").val()=="yes" ){
              window.location.replace(sites_url+"/store/merchantSignup/Do/thankyou/token/"+data.details);
          } else {
              window.location.replace(sites_url+"/store/merchantSignup/Do/step3/token/"+data.details);
          }*/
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
              /*if ( $("#payment_opt:checked").val() =="pyp"){
                  window.location.replace(data.details);
              } else if ( $("#payment_opt:checked").val() =="stp" ) {     
                  window.location.replace(data.details);
              } else if ( $("#payment_opt:checked").val() =="mcd" ) {     
                  window.location.replace(data.details);      
              } else if ( $("#payment_opt:checked").val() =="pyl" ) {     
                  window.location.replace(data.details);          
              } else if ( $("#payment_opt:checked").val() =="ide" ) {     
                  window.location.replace(data.details);              
              } else {
                  window.location.replace(sites_url+"/store/merchantSignup/Do/step4/token/"+data.details);
              } */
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
        //$("#"+form_id).before("<p class=\"uk-alert uk-alert-danger\">"+data.msg+"</p>");
        /*$("#"+form_id).before("<p class=\"uk-alert uk-alert-danger\">"+data.msg+"</p>");
        setTimeout(function () {
           $(".uk-alert-danger").fadeOut();
        }, 4000);           */
        uk_msg(data.msg);
      }
      //scroll_class('uk-alert');
    },
    error: function() {
      btn.attr("disabled", false);
      btn.val(btn_cap);
      busy(false);
      $("#" + form_id).before("<p class=\"uk-alert uk-alert-danger\">ERROR:</p>");
      $("#" + form_id).before("<p class=\"uk-alert uk-alert-danger\">ERROR</p>");
      setTimeout(function() {
        $(".uk-alert-danger").fadeOut();
      }, 4000);
      scroll_class('uk-alert');
      uk_msg("ERROR");
    }
  });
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
  $(document).on("click", ".menu-item", function() {
    var id = $(this).attr("rel");
    var params = "action=viewFoodItem&currentController=store&item_id=" + id + "&tbl=viewFoodItem";
    open_fancy_box(params);
  });
  $(document).on("click", ".pos-item", function() {
    var id = $(this).attr("rel");
    //alert($('.table_name').html().length);
    if ($('.pos').html().length == 47) {
      if ($('.table_name').html().length == 67) {
        var params = "action=viewOrderList&currentController=merchant&tbl=viewOrderList";
        open_fancy_box(params);
      } else {
        var params = "action=viewPosItem&currentController=store&item_id=" + id + "&tbl=viewPosItem";
        open_fancy_box(params);
      }
    } else {
      var params = "action=viewPosItem&currentController=store&item_id=" + id + "&tbl=viewPosItem";
      open_fancy_box(params);
    }
  });
  var count = 1;
  /*
      var mini_clock;
    
   
    //var ci=document.getElementById("ci").value;
   
      for(var i=0;i<2;i++)
     {   
      


      var time=document.getElementById("mini_time"+i).value;
      var hour=time.split(":")[0];
      var min=time.split(":")[1];
      var sec=time.split(":")[2];
      alert(time);
     
      
      clock = $('.mini_clock'+i).FlipClock({
                clockFace: 'HourlyCounter'
            });

            clock.setTime(3600*+hour-60*+min-+sec);
     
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
        busy(false);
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
        busy(false);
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
        busy(false);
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
        busy(false);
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
    //load_item_cart();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";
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
    //               alert("delivery order");
  });
  $(document).on("click", "#delivery_button2", function() {
    var menurel = $(this).attr("value");
    add_delivery_data2(menurel);
    //close_fb();
    //var params="action=addSuspendItemsCart&currentController=merchant&order_no="+menurel+"&tbl=addSuspendItemsCart";            
    //               alert("delivery order");
  });
  $(document).on("click", '#tables_empty ', function() {
    var params = "action=resetCart&currentController=merchant&tbl=resetCart";
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
        if (data.code == 1) {
          $(".pos").html(' ');
        } else {
          $(".pos").html(' ');
        }
      },
      error: function() {
        busy(false);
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
  $(document).on("click", "#reset", function() {
    var params = "action=resetCart&currentController=merchant&tbl=resetCart";
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
        if (data.code == 2) {
          $(".pos").html(' ');
          $("#total").html("");
          $("#gtotal").html("");
        } else {
          $(".pos").html(' ');
        }
      },
      error: function() {
        busy(false);
      }
    });
  });

  function add_suspend_data(menurel) {
    var params = "action=addSuspendItemsCart&currentController=merchant&order_no=" + menurel + "&tbl=addSuspendItemsCart";
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        if (data.code == 1) {
          var html = '';
          if (data.msg[0].order_type == "1") {
            html += 'Customer Name :' + data.msg[0].customer_name;
            html += '| Table  Number :' + data.msg[0].table_id;
          } else if (data.msg[0].order_type == "2") {
            html += '<div id="details">';
            html += 'Customer Name    :' + data.msg[0].customer_name + '<br>';
            html += 'Customer Address :' + data.msg[0].customer_addr + '<br>';
            html += 'Order Type       :delivery <br>';
            html += '</div>';
          } else {
            html += '<div id="details">';
            html += 'Customer Name    :' + data.msg[0].customer_name + '<br>';
            html += 'Customer Phone   :' + data.msg[0].customer_phone + '<br>';
            html += 'Order Type       :pickup <br>';
            html += '</div>';
          }
          $(".table_name").html(html);
          $(".pos").html(data.details.html);
          $("#total").html(data.details.raw.total.subtotal);
        } else {
          $(".pos").html('<div class="center">' + data.msg + '</div>');
        }
      },
      error: function() {
        busy(false);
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
    busy(true);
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

  function add_delivery_data2(menurel) {
    var params = "action=addDeliveryCart2&currentController=merchant&order_no=" + menurel + "&tbl=addDeliveryCart2";
    busy(true);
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
    busy(true);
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

  function add_pickup_data2(menurel) {
    var params = "action=addPickupCart2&currentController=merchant&order_no=" + menurel + "&tbl=addPickupCart2";
    busy(true);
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
      $("#c12").html("<div class='alert alert-danger' role='alert'><strong>Please Select</strong> Customer First</div>");
    } else {
      var params = "action=viewPosPayment&currentController=merchant&client_id=" + id + "&table_id=" + table_id + "&tbl=viewPosPayment";
      open_fancy_box(params);
    }
  });
  $(document).on("click", "#suspend_items", function() {
    var params = "action=viewSuspendItems&currentController=merchant&tbl=viewSuspendItems";
    open_fancy_box(params);
  });
  $(document).on("click", "#waiter_list", function() {
    var params = "action=viewWaiterList&currentController=merchant&tbl=viewWaiterList";
    open_fancy_box(params);
  });
  $(document).on("click", "#table_id", function() {
    var params = "action=viewOrderList&currentController=merchant&tbl=viewOrderList";
    open_fancy_box(params);
  });
  $(document).on("click", "#suspend_button", function() {
    var order_id = $(this).attr('rel');
    $.ajax({
      method: "POST",
      url: ajax_url,
      data: "action=OrderIdDelete&currentControlle=merchant&order_id=" + order_id,
      dataType: 'json',
      success: function(data) {
        $.UIkit.notify("Suspend Order deleted!!");
        setTimeout('window.location.href=window.location.href;', 1000);
      },
      error: function() {}
    });
  });
  $(document).on("click", ".ok", function() {
    form_submit('frm-customersearchdetail');
  });
  $(document).on("click", ".menu-item-customersearch-detail", function() {
    var id = $(this).attr('rel');
    var params = "action=viewCustomerSearchDetails&currentController=store&contact_no=" + id + "&tbl=viewCustomerSearchDetails";
    open_fancy_box(params);
  });
  $(document).on("click", ".menu-item-sequence", function() {
    var id = $(this).attr("rel");
    var params = "action=viewFoodItemSequence&currentController=store&item_sequence_id=" + id + "&tbl=viewFoodItemSequence";
    open_fancy_box(params);
  });
  $(document).on("click", ".customer-passcode", function() {
    var id = $(this).attr("rel");
    //alert(id);
    var params = "action=viewCustomerPassCode&currentController=merchant&contact_no=" + id + "&tbl=viewCustomerPassCode";
    open_fancy_box(params);
  });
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
  $(".view-item-wrap").niceScroll({
    cursorcolor: "#E57871",
    cursorwidth: "7px",
    autohidemode: "leave"
  });
  $(".view-item-wrap").mouseover(function() {
    $(".view-item-wrap").getNiceScroll().resize();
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
  $(document).on("click", ".add_to_cart", function() {
    var price = $("#price:checked").length;
    ////console.debug(price);
    if (price <= 0) {
      uk_msg(js_lang.trans_29);
      $("#price_wrap").focus();
      return;
    }
    form_submit('frm-fooditem');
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
  $(document).on("click", ".delete_pos_item", function() {
    var ans = confirm(js_lang.trans_4);
    if (ans) {
      var row = $(this).data("row");
      delete_pos_item(row);
    }
  });
  $(document).on("click", "#suspend", function() {
    //        alert("suspend");
    load_item_cart_suspend();
    ////console.debug(row);
  });
  if ($("#currentController").val() == "merchant") {
    new_order_notify = setInterval(function() {
      get_new_order()
    }, 7000);
  }
  $(document).on("click", "#kot", function() {
    var waiter_name = $(this).attr("rel");
    var client_id = $(this).attr("rez");
    var table_id = $(this).attr("rev");
    var customer_name = $("#tbl_customer_name").val();
    var customer_addr = $("#customer_delivery_addr111").val();
    var customer_phone = $("#customer_phone").val();
    var order_type = $("#order_type").val();
    load_item_cart_kot(waiter_name, client_id, table_id, customer_name, customer_addr, customer_phone, order_type);
  });
  $(document).on("click", ".drag", function() {
    var row = $(this).closest('tr').clone();
    $('#two tbody').append(row);
  });
  $(document).on("click", "#split", function() {
    //$("#screen").show();
    var params = "action=loadsplitItemCart&currentController=merchant&merchant_id=" + $("#merchant_id").val();
    params += "&delivery_type=" + $("#delivery_type").val();
    busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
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
        busy(false);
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
        alert(JSON.stringify(data.details.html));
        $(".pos").html(data.details);
        //window.location.href='http://localhost/myrestaurant23/merchant/screen2';
      },
      error: function(data) {
        alert("error");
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
        alert("error");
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
  $(document).on("click", ".edit_pos_item", function() {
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
    busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: "action=setDeliveryOptions&currentController=store&tbl=setDeliveryOptions&" + params,
      dataType: 'json',
      success: function(data) {
        busy(false);
        window.location.replace(sites_url + "/store/checkout/");
      },
      error: function() {
        busy(false);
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
  $('.animated').appear(function() {
    var element = $(this);
    var animation = element.data('animation');
    var animationDelay = element.data('delay');
    if (animationDelay) {
      setTimeout(function() {
        element.addClass(animation + " visible");
        element.removeClass('hiding');
        if (element.hasClass('counter')) {}
      }, animationDelay);
    } else {
      element.addClass(animation + " visible");
      element.removeClass('hiding');
      if (element.hasClass('counter')) {}
    }
  }, {
    accY: -1
  });
  /*LOOP THRU STEPS*/
  $(".order-steps li").each(function(index) {
    var current = $(this);
    var link = current.find("a");
    if (current.hasClass("active")) {} else {
      link.attr("href", "javascript:;")
      link.addClass("inactive");
    }
  });
  $('.filter_by').on('ifChecked', function(event) {
    research_merchant();
  });
  $('.filter_by').on('ifUnchecked', function(event) {
    research_merchant();
  });
  $('.filter_by_radio').on('ifChecked', function(event) {
    ////console.debug('d2');
    $(".filter_minimum_clear").show();
    research_merchant();
  });
  $(document).on("click", ".button_filter", function() {
    $(".frm_search_name_clear").show();
    research_merchant();
  });
  $(document).on("click", ".sort_filter", function() {
    var sort_filter = $(this).data("id");
    $("#sort_filter").val(sort_filter);
    $(".sortby_text").text(sort_filter);
    research_merchant(sort_filter);
  });
  $(document).on("click", ".login-link", function() {
    $(".section1").hide();
    $(".section2").fadeIn();
  });
  $(document).on("click", ".signup-link", function() {
    $(".section3").fadeIn();
    $(".section2").hide();
    $(".section1").hide();
  });
  $(document).on("click", ".back-link", function() {
    $(".section1").fadeIn();
    $(".section2").hide();
    $(".section3").hide();
    $(".section-forgotpass").hide();
  });
  $(document).on("click", ".fc-close", function() {
    close_fb();
  });
  $(document).on("click", ".remove-rating", function() {
    var params = "action=removeRating&currentController=store&merchant_id=" + $("#merchant_id").val();
    busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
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
        busy(false);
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
    var value = $(this).data("value");
    var params = "action=table_popup&currentController=store&id=" + id + "&tbl=table_popup";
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
  $(document).on("click", ".view-receipt", function() {
    var params = "action=viewReceipt&currentController=store&tbl=viewReceipt&id=" + $(this).data("id");
    open_fancy_box(params);
  });
  $(document).on("click", ".view-receipt1", function() {
    var params = "action=viewReceipt&tbl=viewReceipt&id=" + $(this).data("id") + "&backend=true" + "&currentController=" + $("#currentController").val();
    open_fancy_box2(params);
  });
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
    var ans = confirm(js_lang.deleteWarning);
    if (ans) {
      row_delete($(this).attr("rev"), $("#tbl").val(), $(this));
    }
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

function open_fancy_box(params) {
  var URL = ajax_url + "/?" + params;
  $.fancybox.open({
    maxWidth: 7000000,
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

function open_fancy_box2(params) {
  var URL = ajax_url + "/?" + params;
  $.fancybox({
    maxWidth: 800,
    closeBtn: false,
    autoSize: true,
    padding: 0,
    margin: 2,
    modal: true,
    type: 'ajax',
    href: URL,
    openEffect: 'elastic',
    closeEffect: 'elastic'
  });
}

function open_fancy_box3(params) {
  var URL = ajax_url + "/?" + params;
  $.fancybox({
    maxWidth: 70000000,
    closeBtn: true,
    autoSize: true,
    padding: 0,
    margin: 2,
    modal: true,
    type: 'ajax',
    href: URL,
    openEffect: 'elastic',
    closeEffect: 'elastic'
  });
}

function close_fb() {
  $.fancybox.close();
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
    message: msg,
    timeout: 1500,
    status: 'success'
  });
}
if ($('.pos').is(':visible')) {
  load_item_cart();
}
if ($('.pos2').is(':visible')) {
  splitbill();
}

function load_item_cart() {
  var params = "action=loadPosItemCart&currentController=merchant&merchant_id=" + $("#merchant_id").val();
  params += "&delivery_type=" + $("#delivery_type").val();
  //var ref_this = $("ul.tabs li a.active");
  // alert(JSON.stringify(ref_this));
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        //alert(JSON.stringify(data.details));
        $(".pos").html(data.details.html);
        var subtotal = parseFloat($("#subtotal_order").val());
        var total = parseFloat($("#subtotal_order2").val());
        var extra = parseFloat($("#subtotal_extra_charge").val());
        var dis_amount = $("#tds").text();
        if (dis_amount) {
          var final_dis_amount = total - dis_amount;
          $("#gtotal").html(final_dis_amount);
        }
        //$("#gtotal").html(subtotal);  
        //alert(JSON.stringify(data.details.raw));        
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
      busy(false);
    }
  });
}

function load_item_cart2() {
  var params = "action=loadPosItemCart&currentController=merchant&merchant_id=" + $("#merchant_id").val();
  params += "&delivery_type=" + $("#delivery_type").val();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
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
      busy(false);
    }
  });
}

function load_item_cart_suspend() {
  var order_id;
  var customer_name;
  var table_id;
  var customer_phone;
  var customer_delivery_addr111;
  var order_type = $("#order_type").val();
  if (order_type == "pickup") {
    order_id = 3;
    table_id = "";
    customer_delivery_addr111 = "";
    customer_name = $("#pickup_name").val();
    customer_phone = $("#customer_phone").val();
  } else if (order_type == "delivery") {
    order_id = 2;
    table_id = "";
    customer_phone = "";
    customer_name = $("#delivary_name").val();
    customer_delivery_addr111 = $("#customer_delivery_addr111").val();
  } else {
    order_id = 1;
    customer_phone = "";
    customer_delivery_addr111 = "";
    customer_name = $("#tbl_customer_name").val();
    table_id = $("#table_id1").val();
  }
  var params = "action=loadItemCartSuspend&currentController=merchant&merchant_id=" + $("#merchant_id").val() + "&floor_id=" + $("#floor_id").val() + "&table_id=" + $("#table_id").val();
  params += "&delivery_type=" + $("#delivery_type").val() + "&customer_name=" + customer_name + "&table_id=" + table_id + "&order_type=" + order_id + "&customer_phone=" + customer_phone + "&customer_delivery_addr111=" + customer_delivery_addr111;
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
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
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function load_item_cart_kot(waiter, c_id, table_id, customer_name, customer_addr, customer_phone, order_type) {
  var order = $("#pickup_type").val();
  var kot_order = $("#kot_order_id").val();
  var delivery_type = $("#delivery_type").val();
  if (kot_order != '' && kot_order !== "undefined") {
    var params = "action=UpdateCartKot&currentController=merchant&merchant_id=" + $("#merchant_id").val() + "&table_id=" + table_id + "&floor_id=" + $("#floor_id").val() + "&order_id=" + waiter + "&order_type=" + $("#order_type").val() + "&pickup_type=" + $("#pickup_type").val() + "&c_id=" + c_id + "&kot_order_id=" + kot_order;
    params += "&delivery_type=" + delivery_type + "&customer_name=" + customer_name + "&customer_addr=" + customer_addr + "&customer_phone=" + customer_phone + "&order_type+" + order_type;
    busy(true);
  } else {
    var params = "action=loadItemCartKot&currentController=merchant&merchant_id=" + $("#merchant_id").val() + "&table_id=" + table_id + "&floor_id=" + $("#floor_id").val() + "&order_id=" + waiter + "&order_type=" + $("#order_type").val() + "&pickup_type=" + $("#pickup_type").val() + "&c_id=" + c_id;
    params += "&delivery_type=" + delivery_type + "&customer_name=" + customer_name + "&customer_addr=" + customer_addr + "&customer_phone=" + customer_phone + "&order_type+" + order_type;
    busy(true);
  }
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        alert(data.details);
        $(".pos").html(data.details.html);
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
      busy(false);
    }
  });
}

function load_customer_detail() {
  var params = "action=loadCustomerDetials&currentController=merchant&merchant_id=" + $("#merchant_id").val();
  //params+="&delivery_type="+$("#delivery_type").val();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      $(".customer").html(data.details.html);
    },
    error: function() {
      busy(false);
    }
  });
}

function delete_item(row) {
  var params = "action=deleteItem&row=" + row;
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        load_item_cart();
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function delete_pos_item(row) {
  var params = "action=deletePosItem&row=" + row;
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        load_item_cart();
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function load_cc_list() {
  var htm = '';
  var params = "action=loadCreditCardList&currentController=store";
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
          htm += '<div class="uk-width-1-2">&nbsp;<input type="radio" name="cc_id" class="cc_id" value="' + val.cc_id + '"></div>';
          htm += '</div>';
          htm += '</li>';
        });
        $(".uk-list-cc").append(htm);
        $(".cc-add-wrap").hide();
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function load_cc_list_merchant() {
  var htm = '';
  var params = "action=loadCreditCardListMerchant&currentController=store";
  params += "&merchant_id=" + $("#merchant_id").val();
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
          htm += '<div class="uk-width-1-2">&nbsp;<input type="radio" name="cc_id" class="cc_id" value="' + val.mt_id + '"></div>';
          htm += '</div>';
          htm += '</li>';
        });
        $(".uk-list-cc").append(htm);
        $(".cc-add-wrap").hide();
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function add_rating(value, merchant_id) {
  var params = "action=addRating&currentController=store&value=" + value + "&merchant_id=" + merchant_id;
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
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
      busy(false);
    }
  });
}

function load_ratings() {
  var params = "action=loadRatings&currentController=store&merchant_id=" + $("#merchant_id").val();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        $(".votes_counter").html(data.details.votes + " Votes");
        $(".rate-wrap h6").html(data.details.ratings);
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function load_top_menu() {
  var params = "action=loadTopMenu&currentController=store";
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        $(".section-to-menu-user").append(data.details);
        $(".top_signup").remove();
        $(".top_sigin").remove();
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function load_reviews() {
  var params = "action=loadReviews&currentController=store&merchant_id=" + $("#merchant_id").val();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        $(".reviews-wrap").html(data.details);
      } else {
        $(".reviews-wrap").html("<div class=\"uk-text-muted\">" + data.msg + "</div>");
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function delete_review(id) {
  var params = "action=deleteReview&currentController=store&id=" + id + "&web_session_id=" + $("#web_session_id").val();
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        load_reviews();
        close_fb();
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      busy(false);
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
  });     */
  epp_table.fnReloadAjax(ajax_url + "?" + params);
}

function add_to_order(order_id) {
  var params = "action=addToOrder&currentController=store&order_id=" + order_id;
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        window.location.replace(sites_url + "/store/menu/merchant/" + data.details.restaurant_slug);
      } else {
        uk_msg(data.msg);
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function next_step_free_payment(token) {
  var params = "action=merchantFreePayment&currentController=store&token=" + token;
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if ($("#merchant_email_verification").val() == "yes") {
        window.location.replace(sites_url + "/store/merchantSignup/Do/thankyou2/token/" + token);
      } else {
        window.location.replace(sites_url + "/store/merchantSignup/Do/step4/token/" + token);
      }
    },
    error: function() {
      busy(false);
    }
  });
}

function row_delete(id, tbl, object) {
  var form_id = $("form").attr("id");
  rm_notices();
  busy(true);
  var params = "action=rowDelete&tbl=" + tbl + "&row_id=" + id + "&whereid=" + $("#whereid").val();
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
      if (data.code == 1) {
        $("#" + form_id).before("<div class=\"uk-alert uk-alert-success\">" + data.msg + "</div>");
        tr = object.closest("tr");
        tr.fadeOut("slow");
      } else {
        $("#" + form_id).before("<div class=\"uk-alert uk-alert-danger\">" + data.msg + "</div>");
      }
    },
    error: function() {
      busy(false);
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
  busy(true);
  var params = "action=FBRegister&currentController=store&" + fb_params;
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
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
      busy(false);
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
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      $(".resend-activation-code").css({
        'pointer-events': 'auto'
      });
      busy(false);
      if (data.code == 1) {}
      uk_msg(data.msg);
    },
    error: function() {
      $(".resend-activation-code").css({
        'pointer-events': 'auto'
      });
      busy(false);
    }
  });
}

function apply_voucher() {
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
  busy(true);
  $.ajax({
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) {
      busy(false);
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
      busy(false);
    }
  });
}
/***************************************
GET CURRENT LOCATION 
***************************************/
jQuery(document).ready(function() {
  if ($("#google_auto_address").val() == "yes") {} else {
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
  });

  function success_geo(position) {
    if ($("#s").val() != "") {
      return;
    }
    /*console.debug(position.coords.latitude);
    console.debug(position.coords.longitude);       */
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
    busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) {
        busy(false);
        if (data.code == 1) {
          if ($("#s").val() == "") {
            $("#s").val(data.details);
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
      open_fancy_box2(params);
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
        $.UIkit.notify({
          message: merchant_close_msg,
          timeout: 5500,
          status: "warning"
        });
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
  isImageLoaded('featured-restaurant-list');
  $(document).on("click", ".goto-category", function(ev) {
    var class_name = $(this).data("id");
    scroll_class(class_name);
  });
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

function isImageLoaded(classname) {
  $('.' + classname).imagesLoaded()
    .always(function(instance, image) {
      //console.log('all images loaded');
      featuredListing();
      featuredListingMobile();
    })
    .done(function(instance) {
      //console.log('all images successfully loaded');                
    })
    .fail(function() {
      //console.log('all images loaded, at least one is broken');      
    })
    .progress(function(instance, image) {
      var result = image.isLoaded ? 'loaded' : 'broken';
      var $item = $(image.img).parent();
      //dump($item);
      $item.removeClass('isloading');
      //console.log( 'image is ' + result + ' for ' + image.img.src );        
    });
}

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
  return (str + '')
    .replace(/^([a-z\u00E0-\u00FC])|\s+([a-z\u00E0-\u00FC])/g, function($1) {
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
  if ($(".mobile_inputs").exists()) {
    if ($("#mobile_country_code").exists()) {
      $(".mobile_inputs").intlTelInput({
        autoPlaceholder: false,
        defaultCountry: $("#mobile_country_code").val(),
        autoHideDialCode: true,
        nationalMode: false,
        autoFormat: false,
        utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
      });
    } else {
      $(".mobile_inputs").intlTelInput({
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