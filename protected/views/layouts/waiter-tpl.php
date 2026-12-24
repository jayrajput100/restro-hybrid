<?php 
  $website_time_picker_format=Yii::app()->functions->getOption("website_time_picker_format",0);
  $merchant_id  = Yii::app()->functions->getMerchantID();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo Yii::app()->request->baseUrl;?>/assets/images/favicon.png">
    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
    <link href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/loader.css" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet"/>
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet"/>
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet"/>
    <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sweetalert/sweetalert.css" rel="stylesheet" type="text/css">
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css" rel="stylesheet"/>
    <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/morrisjs/morris.css" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/css/style.css" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl;?>/theme/css/colors/megna-dark.css" id="" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl;?>/pos_source/css/pos_custom.css" id="theme" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/intel/build/css/intlTelInput.css" rel="stylesheet">
  </head>
  <body class="fix-header fix-sidebar card-no-border mini-sidebar">
    <div class="preloader">
      <svg class="circular" viewBox="25 25 50 50">
        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
      </svg>
    </div>
    <div id="main-wrapper">
      <header class="topbar">
        <nav class="navbar top-navbar navbar-expand-md navbar-light">
          <div class="navbar-collapse">
            <ul class="navbar-nav mr-auto mt-md-0">
              <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="mdi mdi-menu"></i></a> </li>
              <li class="nav-item m-l-10"> <a class="nav-link sidebartoggler hidden-sm-down text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
            </ul>
            <ul class="navbar-nav my-lg-0">
              <!-- <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="flag-icon flag-icon-us"></i></a>
                <div class="dropdown-menu dropdown-menu-right scale-up"> 
                  <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-in"></i> India</a> 
                  <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-fr"></i> French</a> 
                  <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-cn"></i> China</a> 
                  <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-de"></i> Dutch</a> 
                </div>
              </li> -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="" class="profile-pic" /></a>
                <div class="dropdown-menu dropdown-menu-right scale-up">
                  <ul class="dropdown-user">
                    <li>
                      <div class="dw-user-box">
                        <div class="u-img"><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="<?php echo Yii::app()->functions->getWaiterName()?>"></div>
                        <div class="u-text">
                          <?php $waiter_data =  Yii::app()->functions->getStaffWaiterName();?>
                          <h4><?php //print_r($waiter_data);?></h4>
                          <h4><?php print_r($waiter_data['staff_first_name']." ".$waiter_data['staff_last_name']);?></h4>
                          <p class="text-muted"><?php print_r($waiter_data['staff_email_address']);?></p>
                          <a href="pages-profile.html" class="btn btn-rounded btn-danger btn-sm">View Profile</a>
                        </div>
                      </div>
                    </li>
                    <li role="separator" class="divider"></li>
                    <li><a href="#"><i class="ti-mobile"></i> <?php print_r($waiter_data['staff_contact_phone']);?></a></li>
                    <li><a href="#"><i class="ti-user"></i> My Profile</a></li>
                    <li><a href="#"><i class="ti-wallet"></i> My Balance</a></li>
                    <li><a href="#"><i class="ti-email"></i> Inbox</a></li>
                    <li role="separator" class="divider"></li>
                    <li><a href="#"><i class="ti-settings"></i> Account Setting</a></li>
                    <li role="separator" class="divider"></li>
                    <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/waiter_login/logout/true"><i class="fa fa-power-off"></i> Logout</a></li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                  <ul id="sidebarnav">
                    <li> 
                      <a class="waves-effect waves-dark" href="<?php echo Yii::app()->request->baseUrl."/merchant/waiterPOS"?>" aria-expanded="false"><i class="fa fa-desktop"></i><span class="hide-menu">POS</span></a>
                    </li>
                    <li> 
                      <a class="waves-effect waves-dark" href="<?php echo Yii::app()->request->baseUrl."/merchant/waiterorder"?>" aria-expanded="false"><i class="fa fa-cutlery"></i><span class="hide-menu">My Order</span></a>
                    </li>
                  </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
      </aside>

      <div class="page-wrapper">

        <?php echo CHtml::hiddenField("currentController","merchant")?>
        <?php 
          $website_date_picker_format=yii::app()->functions->getOptionAdmin('website_date_picker_format');
          if (!empty($website_date_picker_format)){
            echo CHtml::hiddenField('website_date_picker_format',$website_date_picker_format);
          }
          $website_time_picker_format=yii::app()->functions->getOptionAdmin('website_time_picker_format');
          if ( !empty($website_time_picker_format)){
            echo CHtml::hiddenField('website_time_picker_format',$website_time_picker_format);
          }
          ?>
        <?php 
          $merchant_id=Yii::app()->functions->getMerchantID();
          $enabled_alert_sound=Yii::app()->functions->getOption("enabled_alert_sound",$merchant_id);
          $merchant_booking_alert=Yii::app()->functions->getOption("merchant_booking_alert",$merchant_id);
          ?>
        <input type="hidden" id="alert_off" name="alert_off" value="<?php echo $enabled_alert_sound?>">
        <?php echo CHtml::hiddenField("booking_alert",$merchant_booking_alert);?>
        <?php //if ( $enabled_alert_sound==""):?>
        <div style="display:none;">
          <div id="jquery_jplayer_1"></div>
          <div id="jp_container_1">
            <a href="#" class="jp-play">Play</a>
            <a href="#" class="jp-pause">Pause</a>
          </div>
        </div>
        <?php //endif;?>
        <?php echo $content; ?>
    </div>

    <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery-1.10.2.min.js" type="text/javascript"></script>
    <?php $js_lang=Yii::app()->functions->jsLanguageAdmin(); ?>
    <?php $js_lang_validator=Yii::app()->functions->jsLanguageValidator();?>
    <script type="text/javascript">
      var js_lang=<?php echo json_encode($js_lang)?>;
      var jsLanguageValidator=<?php echo json_encode($js_lang_validator)?>;
    </script>
    <script type="text/javascript">
      var ajax_url='<?php echo Yii::app()->request->baseUrl;?>/admin/ajax';
      var admin_url='<?php echo Yii::app()->request->baseUrl;?>/admin';
      var sites_url='<?php echo Yii::app()->request->baseUrl;?>';
      var upload_url='<?php echo Yii::app()->request->baseUrl;?>/upload';
    </script>
    <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/JQV/form-validator/jquery.form-validator.min.js" type="text/javascript"></script>
    <!--Google Maps-->
    <?php $apikey=getOptionA('google_geo_api_key');?>
    <?php if (!empty($apikey)): ?>
    <script src="//maps.googleapis.com/maps/api/js?v=3.exp&key=<?php echo $apikey?>"></script>
    <?php else : ?>
    <script src="//maps.googleapis.com/maps/api/js?v=3.exp&"></script>
    <?php endif; ?>
    <!--END Google Maps-->
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/fancybox-master/dist/jquery.fancybox.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/js/keyboard/jquery.keyboard.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/js/keyboard/jquery.keyboard.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/uikit.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/notify.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/sticky.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/sortable.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/autocomplete.min.js"></script>
  <!-- Bootstrap tether Core JavaScript -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/bootstrap/js/popper.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
  <!-- slimscrollbar scrollbar JavaScript -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/jquery.slimscroll.js"></script>
  <!--Wave Effects -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/waves.js"></script>
  <!--stickey kit -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sticky-kit-master/dist/sticky-kit.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sparkline/jquery.sparkline.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/dff/dff.js" type="text/javascript"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/footable/js/footable.all.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-select/bootstrap-select.min.js" type="text/javascript"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/js/footable-init.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/intel/build/js/intlTelInput.js?ver=2.1.5"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sweetalert/sweetalert.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sweetalert/jquery.sweet-alert.custom.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/moment/moment.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/timepicker/bootstrap-timepicker.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery.carouFredSel-6.2.1.js"></script>
  <!--Custom JavaScript -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/custom.min.js"></script>
  <!-- Draggable-portlet -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/jqueryui/jquery-ui.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/gridstack/lodash.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/gridstack/gridstack.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/gridstack/gridstack.jQueryUI.js"></script>
  <script type="text/javascript">
    $(function() {
      $('.grid-stack').gridstack({
          width: 12,
          alwaysShowResizeHandle: /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent),
          resizable: {
            handles: 'e, se, s, sw, w'
          }
        });
    });
  </script>
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/jquery.mixitup.min.js"></script>
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_source/js/jquery.slimscroll.js"></script>

  <!-- icheck -->
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/incipit.js"></script>

  <!-- icheck -->
  <script src="<?php echo Yii::app()->request->baseUrl;?>/pos_source/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.js" type="text/javascript"></script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/pos_source/assets/plugins/icheck/icheck.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/pos_source/assets/plugins/icheck/icheck.init.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/waiter.js?ver=1" type="text/javascript"></script>

  </body>
</html>
<style type="text/css">
  .table td, .table th {
    padding: .35rem;
    vertical-align: top;
    border-top: 1px solid #dee2e6;
  }
  .form-control{
    padding:0.2rem 0.75rem;;
  }
  .form-group{
    margin-bottom:05px;
  }
 /* .card-body{
    padding: 0.1rem;
  }*/
</style>
<style type="text/css">
  .intl-tel-input{
    width: 90.2%;
  }
  .btn{
    font-size: 0.9rem;
  }
  .label-order{
    position: relative;
    top: -7px;
    right: -11px;
    margin-left: 5px;
    border-radius: 20px;
    width: 20px;
    height: 20px;
    padding:0px;
    font-size: 100%;
    line-height:20px;
    color: #ffffff;
    font-weight: 400;
    background: #1976d2;
    display: inline-block;
  }
</style>

<style type="text/css">
  .closeBtn:focus {
    outline: none;
  }
  .close {
    color: gray;
  }
  .wrapper {
    position: relative;
    margin: 0 auto;
    overflow: hidden;
    padding: 0px;
    height: 51px;
  }
  .nav-link .active .show {
    border-bottom: 0px solid #dee2e6;
  }
  .list {
    position: absolute;
    left: 0px;
    top: 0px;
    min-width: 3500px;
    margin-top: 0px;
  }
  .list li {
    display: table-cell;
    position: relative;
    text-align: center;
    cursor: grab;
    cursor: -webkit-grab;
    color: #efefef;
    vertical-align: middle;
  }
  .scroller {
    text-align: center;
    cursor: pointer;
    display: none;
    padding: 13px;
    white-space: no-wrap;
    vertical-align: middle;
    background-color: #1976d2;
    width: 35px;
  }
  .scroller-right {
    float: right;
  }
  .scroller-left {
    float: left;
  }
  #itemList {
    border-radius: 2px;
  }
  small {
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .form-control {
    min-height: 20px;
  }
</style>
<script type="text/javascript">
  var hidWidth;
  var scrollBarWidths = 40;
  var widthOfList = function() {
      var itemsWidth = 0;
      $('.list li').each(function() {
          var itemWidth = $(this).outerWidth();
          itemsWidth += itemWidth;
      });
      return itemsWidth;
  };

  var widthOfHidden = function() {
      return (($('.wrapper').outerWidth()) - widthOfList() - getLeftPosi()) - scrollBarWidths;
  };

  var getLeftPosi = function() {
      return $('.list').position().left;
  };

  var reAdjust = function() {
      if (($('.wrapper').outerWidth()) < widthOfList()) {
          $('.scroller-right').show();
      } else {
          $('.scroller-right').hide();
      }

      if (getLeftPosi() < 0) {
          $('.scroller-left').show();
      } else {
          $('.item').animate({
              left: "-=" + getLeftPosi() + "px"
          }, 'slow');
          $('.scroller-left').hide();
      }
  }
  reAdjust();
  $(window).on('resize', function(e) {
      reAdjust();
  });

  $('.scroller-right').click(function() {
      $('.scroller-left').fadeIn('slow');
      $('.scroller-right').fadeOut('slow');
      $('.list').animate({
          left: "+=" + widthOfHidden() + "px"
      }, 'slow', function() {});
  });

  $('.scroller-left').click(function() {
      $('.scroller-right').fadeIn('slow');
      $('.scroller-left').fadeOut('slow');
      $('.list').animate({
          left: "-=" + getLeftPosi() + "px"
      }, 'slow', function() {});
  });
  
</script>
<style type="text/css">
  .cd-filter-content{
    width: 100%;
  }
</style>
<style type="text/css">
  /* -------------------------------- 
    xtab-filter 
  -------------------------------- */
  .cd-tab-filter-wrapper {
    background-color: #ffffff;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.08);
    z-index: 1;
  }
  .cd-tab-filter-wrapper:after {
    content: "";
    display: table;
    clear: both;
  }

  .cd-tab-filter {
    /* tabbed navigation style on mobile - dropdown */
    position: relative;
    height: 50px;
    width: 140px;
    margin: 0 auto;
    z-index: 1;
  }
  .cd-tab-filter::after {
    /* small arrow icon */
    content: '';
    position: absolute;
    right: 14px;
    top: 50%;
    bottom: auto;
    -webkit-transform: translateY(-50%);
    -moz-transform: translateY(-50%);
    -ms-transform: translateY(-50%);
    -o-transform: translateY(-50%);
    transform: translateY(-50%);
    display: inline-block;
    width: 16px;
    height: 16px;
    background: url("../img/cd-icon-arrow.svg") no-repeat center center;
    -webkit-transition: all 0.3s;
    -moz-transition: all 0.3s;
    transition: all 0.3s;
    pointer-events: none;
  }
  .cd-tab-filter ul {
    position: absolute;
    top: 0;
    left: 0;
    background-color: #ffffff;
    box-shadow: inset 0 -2px 0 #41307c;
  }
  .cd-tab-filter li {
    display: none;
  }
  .cd-tab-filter li:first-child {
    /* this way the placehodler is alway visible */
    display: block;
  }
  .cd-tab-filter a {
    display: block;
    /* set same size of the .cd-tab-filter */
    height: 50px;
    width: 140px;
    line-height: 50px;
    padding-left: 14px;
  }
  .cd-tab-filter a.selected {
    background: #41307c;
    color: #ffffff;
  }
  .cd-tab-filter.is-open::after {
    /* small arrow rotation */
    -webkit-transform: translateY(-50%) rotate(-180deg);
    -moz-transform: translateY(-50%) rotate(-180deg);
    -ms-transform: translateY(-50%) rotate(-180deg);
    -o-transform: translateY(-50%) rotate(-180deg);
    transform: translateY(-50%) rotate(-180deg);
  }
  .cd-tab-filter.is-open ul {
    box-shadow: inset 0 -2px 0 #41307c, 0 2px 10px rgba(0, 0, 0, 0.2);
  }
  .cd-tab-filter.is-open ul li {
    display: block;
  }
  .cd-tab-filter.is-open .placeholder a {
    /* reduces the opacity of the placeholder on mobile when the menu is open */
    opacity: .4;
  }
  @media only screen and (min-width: 768px) {
    .cd-tab-filter {
      /* tabbed navigation style on medium devices */
      width: auto;
      cursor: auto;
    }
    .cd-tab-filter::after {
      /* hide the arrow */
      display: none;
    }
    .cd-tab-filter ul {
      background: transparent;
      position: static;
      box-shadow: none;
      text-align: center;
    }
    .cd-tab-filter li {
      display: inline-block;
    }
    .cd-tab-filter li.placeholder {
      display: none !important;
    }
    .cd-tab-filter a {
      display: inline-block;
      padding: 0 1em;
      width: auto;
      color: #9a9a9a;
      text-transform: uppercase;
      font-weight: 700;
      font-size: 1.3rem;
    }
    .no-touch .cd-tab-filter a:hover {
      color: #41307c;
    }
    .cd-tab-filter a.selected {
      background: transparent;
      color: #41307c;
      /* create border bottom using box-shadow property */
      box-shadow: inset 0 -2px 0 #41307c;
    }
    .cd-tab-filter.is-open ul li {
      display: inline-block;
    }
  }
  @media only screen and (min-width: 1170px) {
    .cd-tab-filter {
      /* tabbed navigation on big devices */
      width: 100%;
      float: right;
      margin: 0;
      -webkit-transition: width 0.3s;
      -moz-transition: width 0.3s;
      transition: width 0.3s;
    }
    .cd-tab-filter.filter-is-visible {
      /* reduce width when filter is visible */
      width: 80%;
    }
  }

  /* -------------------------------- 

  xgallery 

  -------------------------------- */

  .cd-gallery div.mix {
    /*margin-bottom: 1.6em;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);*/
    display: none;
  }
  .cd-gallery li.gap {
    /* used in combination with text-align: justify to align gallery elements */
    opacity: 0;
    height: 0;
    display: inline-block;
  }
  .cd-gallery button {
    display: block;
    width: 100%;
  }
  .cd-gallery .cd-fail-message {
    display: none;
    text-align: center;
  }
  .cd-filter {
    position: absolute;
    top: 0;
    left: 0;
    width: 280px;
    height: 100%;
    background: #ffffff;
    box-shadow: 4px 4px 20px transparent;
    z-index: 2;
    /* Force Hardware Acceleration in WebKit */
    -webkit-transform: translateZ(0);
    -moz-transform: translateZ(0);
    -ms-transform: translateZ(0);
    -o-transform: translateZ(0);
    transform: translateZ(0);
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-transform: translateX(-100%);
    -moz-transform: translateX(-100%);
    -ms-transform: translateX(-100%);
    -o-transform: translateX(-100%);
    transform: translateX(-100%);
    -webkit-transition: -webkit-transform 0.3s, box-shadow 0.3s;
    -moz-transition: -moz-transform 0.3s, box-shadow 0.3s;
    transition: transform 0.3s, box-shadow 0.3s;
  }
  .cd-filter::before {
    /* top colored bar */
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    height: 50px;
    width: 100%;
    background-color: #41307c;
    z-index: 2;
  }
  .cd-filter form {
    padding: 70px 20px;
  }
  .cd-filter .cd-close {
    position: absolute;
    top: 0;
    right: 0;
    height: 50px;
    line-height: 50px;
    width: 60px;
    color: #ffffff;
    font-size: 1.3rem;
    text-align: center;
    background: #37296a;
    opacity: 0;
    -webkit-transition: opacity 0.3s;
    -moz-transition: opacity 0.3s;
    transition: opacity 0.3s;
    z-index: 3;
  }
  .no-touch .cd-filter .cd-close:hover {
    background: #32255f;
  }
  .cd-filter.filter-is-visible {
    -webkit-transform: translateX(0);
    -moz-transform: translateX(0);
    -ms-transform: translateX(0);
    -o-transform: translateX(0);
    transform: translateX(0);
    box-shadow: 4px 4px 20px rgba(0, 0, 0, 0.2);
  }
  .cd-filter.filter-is-visible .cd-close {
    opacity: 1;
  }
  @media only screen and (min-width: 1170px) {
    .cd-filter {
      width: 20%;
    }
    .cd-filter form {
      padding: 70px 10%;
    }
  }

  .cd-filter-trigger {
    position: absolute;
    top: 0;
    left: 0;
    height: 50px;
    line-height: 50px;
    width: 60px;
    /* image replacement */
    overflow: hidden;
    text-indent: 100%;
    color: transparent;
    white-space: nowrap;
    background: transparent url("../img/cd-icon-filter.svg") no-repeat center center;
    z-index: 3;
  }
  .cd-filter-trigger.filter-is-visible {
    pointer-events: none;
  }
  @media only screen and (min-width: 1170px) {
    .cd-filter-trigger {
      width: auto;
      left: 2%;
      text-indent: 0;
      color: #9a9a9a;
      text-transform: uppercase;
      font-size: 1.3rem;
      font-weight: 700;
      padding-left: 24px;
      background-position: left center;
      -webkit-transition: color 0.3s;
      -moz-transition: color 0.3s;
      transition: color 0.3s;
    }
    .no-touch .cd-filter-trigger:hover {
      color: #41307c;
    }
    .cd-filter-trigger.filter-is-visible, .cd-filter-trigger.filter-is-visible:hover {
      color: #ffffff;
    }
  }

  /* -------------------------------- 

  xcustom form elements 

  -------------------------------- */
  .cd-filter-block {
    margin-bottom: 1.6em;
  }
  .cd-filter-block h4 {
    /* filter block title */
    position: relative;
    margin-bottom: .2em;
    padding: 10px 0 10px 20px;
    color: #9a9a9a;
    text-transform: uppercase;
    font-weight: 700;
    font-size: 1.3rem;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    cursor: pointer;
  }
  .no-touch .cd-filter-block h4:hover {
    color: #41307c;
  }
  .cd-filter-block h4::before {
    /* arrow */
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    width: 16px;
    height: 16px;
    background: url("../img/cd-icon-arrow.svg") no-repeat center center;
    -webkit-transform: translateY(-50%);
    -moz-transform: translateY(-50%);
    -ms-transform: translateY(-50%);
    -o-transform: translateY(-50%);
    transform: translateY(-50%);
    -webkit-transition: -webkit-transform 0.3s;
    -moz-transition: -moz-transform 0.3s;
    transition: transform 0.3s;
  }
  .cd-filter-block h4.closed::before {
    -webkit-transform: translateY(-50%) rotate(-90deg);
    -moz-transform: translateY(-50%) rotate(-90deg);
    -ms-transform: translateY(-50%) rotate(-90deg);
    -o-transform: translateY(-50%) rotate(-90deg);
    transform: translateY(-50%) rotate(-90deg);
  }
  .cd-filter-block input, .cd-filter-block select,
  .cd-filter-block .radio-label::before,
  .cd-filter-block .checkbox-label::before {
    /* shared style for input elements */
    font-family: "Open Sans", sans-serif;
    border-radius: 0;
    background-color: #ffffff;
    border: 2px solid #e6e6e6;
  }
  .cd-filter-block input[type='search'],
  .cd-filter-block input[type='text'],
  .cd-filter-block select {
    width: 100%;
    padding: .8em;
    -webkit-appearance: none;
    -moz-appearance: none;
    -ms-appearance: none;
    -o-appearance: none;
    appearance: none;
    box-shadow: none;
  }
  .cd-filter-block input[type='search']:focus,
  .cd-filter-block input[type='text']:focus,
  .cd-filter-block select:focus {
    outline: none;
    background-color: #ffffff;
    border-color: #41307c;
  }
  .cd-filter-block input[type='search'] {
    /* custom style for the search element */
    border-color: transparent;
    background-color: #e6e6e6;
    /* prevent jump - ios devices */
    font-size: 1.6rem !important;
  }
  .cd-filter-block input[type='search']::-webkit-search-cancel-button {
    display: none;
  }
  .cd-filter-block .cd-select {
    /* select element wrapper */
    position: relative;
  }
  .cd-filter-block .cd-select::after {
    /* switcher arrow for select element */
    content: '';
    position: absolute;
    z-index: 1;
    right: 14px;
    top: 50%;
    -webkit-transform: translateY(-50%);
    -moz-transform: translateY(-50%);
    -ms-transform: translateY(-50%);
    -o-transform: translateY(-50%);
    transform: translateY(-50%);
    display: block;
    width: 16px;
    height: 16px;
    background: url("../img/cd-icon-arrow.svg") no-repeat center center;
    pointer-events: none;
  }
  .cd-filter-block select {
    cursor: pointer;
    font-size: 1.4rem;
  }
  .cd-filter-block select::-ms-expand {
    display: none;
  }
  .cd-filter-block .list li {
    position: relative;
    margin-bottom: .8em;
  }
  .cd-filter-block .list li:last-of-type {
    margin-bottom: 0;
  }
  .cd-filter-block input[type=radio],
  .cd-filter-block input[type=checkbox] {
    /* hide original check and radio buttons */
    position: absolute;
    left: 0;
    top: 0;
    margin: 0;
    padding: 0;
    opacity: 0;
    z-index: 2;
  }
  .cd-filter-block .checkbox-label,
  .cd-filter-block .radio-label {
    padding-left: 24px;
    font-size: 1.4rem;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
  }
  .cd-filter-block .checkbox-label::before, .cd-filter-block .checkbox-label::after,
  .cd-filter-block .radio-label::before,
  .cd-filter-block .radio-label::after {
    /* custom radio and check boxes */
    content: '';
    display: block;
    position: absolute;
    top: 50%;
    -webkit-transform: translateY(-50%);
    -moz-transform: translateY(-50%);
    -ms-transform: translateY(-50%);
    -o-transform: translateY(-50%);
    transform: translateY(-50%);
  }
  .cd-filter-block .checkbox-label::before,
  .cd-filter-block .radio-label::before {
    width: 16px;
    height: 16px;
    left: 0;
  }
  .cd-filter-block .checkbox-label::after,
  .cd-filter-block .radio-label::after {
    /* check mark - hidden */
    display: none;
  }
  .cd-filter-block .checkbox-label::after {
    /* check mark style for check boxes */
    width: 16px;
    height: 16px;
    background: url("../img/cd-icon-check.svg") no-repeat center center;
  }
  .cd-filter-block .radio-label::before,
  .cd-filter-block .radio-label::after {
    border-radius: 50%;
  }
  .cd-filter-block .radio-label::after {
    /* check mark style for radio buttons */
    width: 6px;
    height: 6px;
    background-color: #ffffff;
    left: 5px;
  }
  .cd-filter-block input[type=radio]:checked + label::before,
  .cd-filter-block input[type=checkbox]:checked + label::before {
    border-color: #41307c;
    background-color: #41307c;
  }
  .cd-filter-block input[type=radio]:checked + label::after,
  .cd-filter-block input[type=checkbox]:checked + label::after {
    display: block;
  }

  @-moz-document url-prefix() {
    /* hide custom arrow on Firefox - select element */
    .cd-filter-block .cd-select::after {
      display: none;
    }
  }
</style>
<script type="text/javascript">
  jQuery(document).ready(function($){
  //open/close lateral filter
  /*$('.cd-filter-trigger').on('click', function(){
    triggerFilter(true);
  });
  $('.cd-filter .cd-close').on('click', function(){
    triggerFilter(false);
  });

  function triggerFilter($bool) {
    var elementsToTrigger = $([$('.cd-filter-trigger'), $('.cd-filter'), $('.cd-tab-filter'), $('.cd-gallery')]);
    elementsToTrigger.each(function(){
      $(this).toggleClass('filter-is-visible', $bool);
    });
  }

  //mobile version - detect click event on filters tab
  var filter_tab_placeholder = $('.cd-tab-filter .placeholder a'),
    filter_tab_placeholder_default_value = 'Select',
    filter_tab_placeholder_text = filter_tab_placeholder.text();
  
  $('.cd-tab-filter li').on('click', function(event){
    //detect which tab filter item was selected
    var selected_filter = $(event.target).data('type');
      
    //check if user has clicked the placeholder item
    if( $(event.target).is(filter_tab_placeholder) ) {
      (filter_tab_placeholder_default_value == filter_tab_placeholder.text()) ? filter_tab_placeholder.text(filter_tab_placeholder_text) : filter_tab_placeholder.text(filter_tab_placeholder_default_value) ;
      $('.cd-tab-filter').toggleClass('is-open');

    //check if user has clicked a filter already selected 
    } else if( filter_tab_placeholder.data('type') == selected_filter ) {
      filter_tab_placeholder.text($(event.target).text());
      $('.cd-tab-filter').removeClass('is-open'); 

    } else {
      //close the dropdown and change placeholder text/data-type value
      $('.cd-tab-filter').removeClass('is-open');
      filter_tab_placeholder.text($(event.target).text()).data('type', selected_filter);
      filter_tab_placeholder_text = $(event.target).text();
      
      //add class selected to the selected filter item
      $('.cd-tab-filter .selected').removeClass('selected');
      $(event.target).addClass('selected');
    }
  });
  
  //close filter dropdown inside lateral .cd-filter 
  $('.cd-filter-block h4').on('click', function(){
    $(this).toggleClass('closed').siblings('.cd-filter-content').slideToggle(300);
  })

  //fix lateral filter and gallery on scrolling
  $(window).on('scroll', function(){
    (!window.requestAnimationFrame) ? fixGallery() : window.requestAnimationFrame(fixGallery);
  });

  function fixGallery() {
    var offsetTop = $('.cd-main-content').offset().top,
      scrollTop = $(window).scrollTop();
    ( scrollTop >= offsetTop ) ? $('.cd-main-content').addClass('is-fixed') : $('.cd-main-content').removeClass('is-fixed');
  }*/

  /************************************
    MitItUp filter settings
    More details: 
    https://mixitup.kunkalabs.com/
    or:
    http://codepen.io/patrickkunka/
  *************************************/

  buttonFilter.init();
  $('.cd-gallery #item').mixItUp({
      controls: {
        enable: false
      },
      callbacks: {
        onMixStart: function(){
          $('.cd-fail-message').fadeOut(200);
        },
          onMixFail: function(){
            $('.cd-fail-message').fadeIn(200);
        }
      }
  });

  //search filtering
  //credits http://codepen.io/edprats/pen/pzAdg
  var inputText;
  var $matching = $();

  var delay = (function(){
    var timer = 0;
    return function(callback, ms){
      clearTimeout (timer);
        timer = setTimeout(callback, ms);
    };
  })();

  $(".cd-filter-content input[type='search']").keyup(function(){
      // Delay function invoked to make sure user stopped typing
      delay(function(){
        inputText = $(".cd-filter-content input[type='search']").val().toLowerCase();

        // Check to see if input field is empty
        if ((inputText.length) > 0) {            
            $('.mix').each(function() {
              var $this = $(this);
            
              // add item to be filtered out if input text matches items inside the title   
              if($this.attr('class').toLowerCase().match(inputText)) {
                  $matching = $matching.add(this);
              } else {
                  // removes any previously matched item
                  $matching = $matching.not(this);
              }
            });
            
            $('.cd-gallery #item').mixItUp('filter', $matching);
        } else {
            // resets the filter to show all item if input is empty
            $('.cd-gallery #item').mixItUp('filter', 'all');
        }
      }, 200 );
  });
});

  /*****************************************************
    MixItUp - Define a single object literal 
    to contain all filter custom functionality
  *****************************************************/
  var buttonFilter = {
      // Declare any variables we will need as properties of the object
      $filters: null,
      groups: [],
      outputArray: [],
      outputString: '',
    
      // The "init" method will run on document ready and cache any jQuery objects we will need.
      init: function(){
        var self = this; // As a best practice, in each method we will asign "this" to the variable "self" so that it remains scope-agnostic. We will use it to refer to the parent "buttonFilter" object so that we can share methods and properties between all parts of the object.
      
        self.$filters = $('.cd-main-content');
        self.$container = $('.cd-gallery #item');
      
        self.$filters.find('.cd-filters').each(function(){
            var $this = $(this);
          
          self.groups.push({
              $inputs: $this.find('.filter'),
              active: '',
              tracker: false
          });
        });
        
        self.bindHandlers();
      },
    
      // The "bindHandlers" method will listen for whenever a button is clicked. 
      bindHandlers: function(){
        var self = this;

        self.$filters.on('click', 'a', function(e){
            self.parseFilters();
        });
        self.$filters.on('change', function(){
          self.parseFilters();           
        });
      },
    
      parseFilters: function(){
        var self = this;
     
        // loop through each filter group and grap the active filter from each one.
        for(var i = 0, group; group = self.groups[i]; i++){
          group.active = [];
          group.$inputs.each(function(){
            var $this = $(this);
            if($this.is('input[type="radio"]') || $this.is('input[type="checkbox"]')) {
              if($this.is(':checked') ) {
                group.active.push($this.attr('data-filter'));
              }
            } else if($this.is('select')){
              group.active.push($this.val());
            } else if( $this.find('.selected').length > 0 ) {
              group.active.push($this.attr('data-filter'));
            }
          });
        }
        self.concatenate();
      },
    
      concatenate: function(){
        var self = this;
      
        self.outputString = ''; // Reset output string
      
        for(var i = 0, group; group = self.groups[i]; i++){
            self.outputString += group.active;
        }
      
        // If the output string is empty, show all rather than none:    
        !self.outputString.length && (self.outputString = 'all'); 
    
        // Send the output string to MixItUp via the 'filter' method:    
      if(self.$container.mixItUp('isLoaded')){
          self.$container.mixItUp('filter', self.outputString);
      }
      }
  };
</script>




