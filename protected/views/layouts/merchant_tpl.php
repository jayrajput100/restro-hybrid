<?php
  //$website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);
$website_time_picker_format=Yii::app()->functions->getOption("website_time_picker_format",0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="">
  <!-- Favicon icon -->
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/favicon.png">
  <title><?php echo CHtml::encode($this->pageTitle); ?></title>
  <link href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/loader.css" rel="stylesheet">
  <!-- Bootstrap Core CSS -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/dropify/dist/css/dropify.min.css">
  <!-- summernotes CSS -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/summernote/dist/summernote.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css?family=Charmonman" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css">
  <!-- <link href="<?php echo Yii::app()->request->baseUrl;?>/pos_source/css/pos.css" rel="stylesheet"/> -->
  <!--UIKIT-->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet"/>
  <!--UIKIT-->
  <!-- Popup CSS -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/Magnific-Popup-master/dist/magnific-popup.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/sweetalert/sweetalert.css" rel="stylesheet" type="text/css">
  <link href="<?php echo Yii::app()->request->baseUrl;?>/theme/css/custom.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl;?>/theme/css/style.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/theme/css/colors/purple.css" id="theme" rel="stylesheet">
  <!--<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/dropzone-master/dist/dropzone.css" rel="stylesheet" type="text/css" />-->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/switchery/dist/switchery.min.css" rel="stylesheet" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-select/bootstrap-select.min.css" rel="stylesheet" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.css" rel="stylesheet" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/multiselect/css/multi-select.css" rel="stylesheet" type="text/css" />
  <!-- datetimepicker css -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
  <!-- datetimepicker plugins css -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/clockpicker/dist/jquery-clockpicker.min.css" rel="stylesheet">
  <!-- Color picker plugins css -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/jquery-asColorPicker-master/css/asColorPicker.css" rel="stylesheet">
  <!-- Date picker plugins css -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
  <!-- Daterange picker plugins css -->
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/fancybox/source/jquery.fancybox.css" rel="stylesheet"/>

  <?php if($this->map_provider=="mapbox" && $this->global_action_name=="merchant"):?>
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/leaflet/leaflet.css" rel="stylesheet" />
  <?php endif; ?>
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/intel/build/css/intlTelInput.css" rel="stylesheet">
  <!--STARTS JQPLOT-->
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/jqplot/jquery.jqplot.min.css" rel="stylesheet">
  <!--END JQPLOT-->
  </head>
<body id="merchant" class="fix-header card-no-border">
  <?php $merchant_info=(array)Yii::app()->functions->getMerchantInfo();?>
  <!-- ============================================================== -->
  <!-- Preloader - style you can find in spinners.css -->
  <!-- ============================================================== -->
  <div class="preloader">
    <svg class="circular" viewBox="25 25 50 50">
      <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
    </svg>
  </div>
  <!-- ============================================================== -->
  <!-- Main wrapper - style you can find in pages.scss -->
  <!-- ============================================================== -->
  <div id="main-wrapper">
    <!-- ============================================================== -->
    <!-- Topbar header - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <header class="topbar">
      <nav class="navbar top-navbar navbar-expand-md navbar-light">
        <!-- ============================================================== -->
        <!-- Logo -->
        <!-- ============================================================== -->
        <div class="navbar-header">
          <a class="navbar-brand" href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/DashBoard">
              <?php /*?> <!-- Logo icon -->
              <b>
                <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                <!-- Dark Logo icon -->
                <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-icon.png" alt="homepage" class="dark-logo" />
                <!-- Light Logo icon -->
                <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-light-icon.png" alt="homepage" class="light-logo" />
              </b>
              <?php */?>
              <!--End Logo icon -->
              <!-- Logo text -->
              <span>
                <!-- dark Logo text -->
                <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-white.png" alt="homepage" class="dark-logo" />
                <!-- Light Logo text -->
                <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-light-text.png" class="light-logo" alt="homepage" />
              </span>
            </a>
          </div>
          <!-- ============================================================== -->
          <!-- End Logo -->
          <!-- ============================================================== -->
          <div class="navbar-collapse">
            <!-- ============================================================== -->
            <!-- toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav mr-auto mt-md-0">
              <!-- This is  -->
              <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="mdi mdi-menu"></i></a> </li>
              <li class="nav-item m-l-10"> <a class="nav-link sidebartoggler hidden-sm-down text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
              <!-- ============================================================== -->
              <!-- Comment -->
              <!-- ============================================================== -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="mdi mdi-message"></i>
                  <div class="notify"> <span class="heartbit"></span> <span class="point"></span> </div>
                </a>
                <div class="dropdown-menu mailbox animated slideInUp">
                  <ul>
                    <li>
                      <div class="drop-title">Notifications</div>
                    </li>
                    <li>
                      <div class="message-center">
                        <!-- Message -->
                        <a href="#">
                          <div class="btn btn-danger btn-circle"><i class="fa fa-link"></i></div>
                          <div class="mail-contnet">
                            <h5>Luanch Admin</h5>
                            <span class="mail-desc">Just see the my new admin!</span> <span class="time">9:30 AM</span>
                          </div>
                        </a>
                        <!-- Message -->
                        <a href="#">
                          <div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>
                          <div class="mail-contnet">
                            <h5>Event today</h5>
                            <span class="mail-desc">Just a reminder that you have event</span> <span class="time">9:10 AM</span>
                          </div>
                        </a>
                        <!-- Message -->
                        <a href="#">
                          <div class="btn btn-info btn-circle"><i class="ti-settings"></i></div>
                          <div class="mail-contnet">
                            <h5>Settings</h5>
                            <span class="mail-desc">You can customize this template as you want</span> <span class="time">9:08 AM</span>
                          </div>
                        </a>
                        <!-- Message -->
                        <a href="#">
                          <div class="btn btn-primary btn-circle"><i class="ti-user"></i></div>
                          <div class="mail-contnet">
                            <h5>Pavan kumar</h5>
                            <span class="mail-desc">Just see the my admin!</span> <span class="time">9:02 AM</span>
                          </div>
                        </a>
                      </div>
                    </li>
                    <li> <a class="nav-link text-center" href="javascript:void(0);"> <strong>Check all notifications</strong> <i class="fa fa-angle-right"></i> </a> </li>
                  </ul>
                </div>
              </li>
              <!-- ============================================================== -->
              <!-- End Comment -->
              <!-- ============================================================== -->
              <!-- ============================================================== -->
              <!-- Messages -->
              <!-- ============================================================== -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" id="2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="mdi mdi-email"></i>
                  <div class="notify"> <span class="heartbit"></span> <span class="point"></span> </div>
                </a>
                <div class="dropdown-menu mailbox animated slideInUp" aria-labelledby="2">
                  <ul>
                    <li>
                      <div class="drop-title">You have 4 new messages</div>
                    </li>
                    <li>
                      <div class="message-center">
                        <!-- Message -->
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="user" class="img-circle"> <span class="profile-status online pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Pavan kumar</h5>
                            <span class="mail-desc">Just see the my admin!</span> <span class="time">9:30 AM</span>
                          </div>
                        </a>
                        <!-- Message -->
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/2.jpg" alt="user" class="img-circle"> <span class="profile-status busy pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Sonu Nigam</h5>
                            <span class="mail-desc">I've sung a song! See you at</span> <span class="time">9:10 AM</span>
                          </div>
                        </a>
                        <!-- Message -->
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/3.jpg" alt="user" class="img-circle"> <span class="profile-status away pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Arijit Sinh</h5>
                            <span class="mail-desc">I am a singer!</span> <span class="time">9:08 AM</span>
                          </div>
                        </a>
                        <!-- Message -->
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/4.jpg" alt="user" class="img-circle"> <span class="profile-status offline pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Pavan kumar</h5>
                            <span class="mail-desc">Just see the my admin!</span> <span class="time">9:02 AM</span>
                          </div>
                        </a>
                      </div>
                    </li>
                    <li> <a class="nav-link text-center" href="javascript:void(0);"> <strong>See all e-Mails</strong> <i class="fa fa-angle-right"></i> </a> </li>
                  </ul>
                </div>
              </li>
              <!-- ============================================================== -->
              <!-- End Messages -->
              <!-- ============================================================== -->
              <!-- ============================================================== -->
              <!-- Messages -->
              <!-- ============================================================== -->
              <li class="nav-item" > </li>
              <li class="nav-item" > <a class="nav-link" href="<?php echo Yii::app()->createUrl('/')?>/" target="_blank" > <i class="mdi mdi-food-fork-drink"></i> </a> </li>
              <li class="nav-item dropdown mega-dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="mdi mdi-view-grid"></i></a>
                <div class="dropdown-menu animated slideInUp">
                  <a target="_blank" class="btn btn-info waves-effect waves-light" href="<?php echo Yii::app()->request->baseUrl."/menu-".$merchant_info[0]->restaurant_slug;?>">
                    <i class="fa fa-cutlery"></i> <?php echo t("View")?></a>
                    <a target="_blank" class="btn btn-info waves-effect waves-light" href="<?php echo Yii::app()->request->baseUrl."/merchant/pos"?>"> <i class="fa fa-cutlery"></i> <?php echo t("POS")?></a>
                    <a target="_blank" class="btn btn-info waves-effect waves-light" href="<?php echo Yii::app()->request->baseUrl."/merchant/cheforder"?>"> <i class="fa fa-cutlery"></i> <?php echo t("Chef Login")?></a>
                    <a target="_blank" class="btn btn-info waves-effect waves-light" href="<?php echo Yii::app()->request->baseUrl."/merchant/waiterPOS"?>"> <i class="fa fa-cutlery"></i> <?php echo t("Waiter Login")?></a>
                  <!--<a target="_blank" class="btn btn-info waves-effect waves-light" href="<?php echo Yii::app()->request->baseUrl."/merchant/chef_login"?>"> <i class="fa fa-cutlery"></i> <?php echo t("Chef Login")?></a>
                    <a target="_blank" class="btn btn-info waves-effect waves-light" href="<?php echo Yii::app()->request->baseUrl."/merchant/waiter_login"?>"> <i class="fa fa-cutlery"></i> <?php echo t("Waiter Login")?></a>-->
                    <a target="_blank" class="btn btn-info waves-effect waves-light" href="<?php echo Yii::app()->request->baseUrl."/merchant/NewPOS"?>"> <i class="fa fa-cutlery"></i> <?php echo t("New POS")?></a>
                    <?php //$merchant_info=(array)Yii::app()->functions->getMerchantInfo();?>
                    <?php if (is_array($merchant_info) && count($merchant_info)>=1):?>
                    <h4 class="uk-h3"><?php echo Yii::t("default","Merchant Name")?>:
                      <?php
                      if (strlen($merchant_info[0]->restaurant_name)>=15){
                       echo stripslashes(( substr($merchant_info[0]->restaurant_name,0,15)."..." ));
                     } else echo stripslashes(($merchant_info[0]->restaurant_name));
                     ?>
                     <a class="merchant-status" href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/MerchantStatus" ></a>
                   </h4>
                 <?php endif; ?>




                 <?php   echo CHtml::checkBox('is_ready', false,array('class'=>"filled-in is_ready" ));  ?>
                 <label for="is_ready"><?php echo t("Published Merchant ?")?></label>

               </div>
             </li>
             <!-- ============================================================== -->
             <!-- End Messages -->
             <!-- ============================================================== -->
           </ul>
           <!-- ============================================================== -->
           <!-- User profile and search -->
           <!-- ============================================================== -->
           <ul class="navbar-nav my-lg-0">
            <!-- ============================================================== -->
            <!-- Search -->
            <!-- ============================================================== -->

            <li class="nav-item hidden-sm-down search-box">
              <a class="nav-link hidden-sm-down text-muted waves-effect waves-dark" href="javascript:void(0)">
                <i class="ti-search"></i>
              </a>
                <!-- <form class="app-search">
                  <input type="text" class="form-control" placeholder="Search & enter">
                  <a class="srh-btn"><i class="ti-close"></i></a>
                </form> -->
              </li>
              <!-- ============================================================== -->
              <!-- Language -->
              <!-- ============================================================== -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="flag-icon flag-icon-us"></i></a>
                <div class="dropdown-menu dropdown-menu-right scale-up"> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-in"></i> India</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-fr"></i> French</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-cn"></i> China</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-de"></i> Dutch</a> </div>
              </li>

              <!-- ============================================================== -->
              <!-- Profile -->
              <!-- ============================================================== -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="user" class="profile-pic" /></a>
                <div class="dropdown-menu dropdown-menu-right scale-up">
                  <ul class="dropdown-user">
                    <li>
                      <div class="dw-user-box">
                        <div class="u-img"><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="user"></div>
                        <div class="u-text">
                          <h4><?php echo Yii::app()->functions->getMerchantUserName()?></h4>
                          <p class="text-muted"><?php /*?><?php echo $merchant_info['contact_email'] ?><?php */?></p>
                          <a href="<?php echo websiteUrl()."/merchant/Merchant"?>" class="btn btn-rounded btn-danger btn-sm">View Profile</a>
                        </div>
                      </div>
                    </li>
                    <li role="separator" class="divider"></li>
                    <?php //if (isset($merchant_info[0]->user_access)):?>
                    <?php if($merchant_user_type=="merchant_user"):?>
                      <li><a href="<?php echo websiteUrl()."/merchant/profile"?>"><i class="ti-user"></i> My Profile</a></li>
                      <?php else :?>
                        <li><a href="<?php echo websiteUrl()."/merchant/Merchant"?>"><i class="ti-user"></i> My Profile</a></li>
                      <?php endif;?>
                      <li>
                        <?php if ( $merchant_info[0]->is_commission==2):?>
                          <a href="#"> <i class="ti-wallet"></i> <?php echo t("My balance")?> <span class="merchant_total_balance commission_loader"></span> </a>
                        <?php endif; ?>
                      </li>
                      <li><a href="#"><i class="ti-email"></i> Inbox</a></li>
                      <li role="separator" class="divider"></li>
                      <li> <a href="<?php echo Yii::app()->request->baseUrl."/merchant/Settings"?>"> <i class="ti-settings"></i> <?php echo Yii::t("default","Restaurant Setting")?> </a> </li>
                      <li role="separator" class="divider"></li>
                      <li> <a href="<?php echo Yii::app()->request->baseUrl."/merchant/login/logout/true"?>"> <i class="fa fa-power-off"></i> <?php echo Yii::t("default","Logout")?> </a> </li>
                    </ul>
                  </div>
                </li>
              </ul>
            </div>
          </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar">
          <!-- Sidebar scroll-->
          <div class="scroll-sidebar">
            <!-- Sidebar navigation-->
            <nav class="sidebar-nav">
              <ul id="sidebarnav" class="menu">
                <?php //echo "<pre>"; print_r($_SESSION);?>
                <?php $this->widget('zii.widgets.CMenu', Yii::app()->functions->merchantMenu());?>
              </ul>
            </nav>
            <!-- End Sidebar navigation -->
          </div>
          <!-- End Sidebar scroll-->
        </aside>
        <div class="page-wrapper">
          <!-- ============================================================== -->
          <!-- Bread crumb and right sidebar toggle -->
          <!-- ============================================================== -->
          <div class="row page-titles">
            <div class="col-lg-6">
              <div class="align-self-center">
                <h3 class="text-themecolor">

                  <?php
                //print_r($merchant_info);
                  echo $merchant_info[0]->restaurant_name ?> - <?php echo !empty($this->crumbsTitle)?$this->crumbsTitle:'&nbsp;';?>
                </h3>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="align-self-right">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <?php Widgets::smsBalance();?>
                    <?php Widgets::FaxBalance();?>
                    <?php Widgets::languageBar("merchant",true);?>
                  </li>
                </ol>
              </div>
            </div>
          </div>
          <!-- ============================================================== -->
          <!-- End Bread crumb and right sidebar toggle -->
          <!-- ============================================================== -->
          <!-- ============================================================== -->
          <!-- Container fluid  -->
          <!-- ============================================================== -->
          <div class="container-fluid"> <?php echo $content;?> </div>
          <?php //echo "<pre>"; print_r($_SESSION); ?>
        </div>
      </div>
      <!--END main_wrapper-->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/pos_source/js/keyboard/jquery.keyboard.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/pos_source/js/keyboard/jquery.keyboard.min.js"></script>

    </body>
  <!--*****************************************
    NOTIFICATION PLAYER STARTS HERE
    *****************************************-->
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

   $merchant_id=Yii::app()->functions->getMerchantID();
   $enabled_alert_sound=Yii::app()->functions->getOption("enabled_alert_sound",$merchant_id);
   $merchant_booking_alert=Yii::app()->functions->getOption("merchant_booking_alert",$merchant_id);
   $_SESSION['kr_merchant_id'] = $merchant_id;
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
  <!--*****************************************
    NOTIFICATION PLAYER END HERE
    *****************************************-->
    <?php $js_lang=Yii::app()->functions->jsLanguageAdmin(); ?>
    <?php $js_lang_validator=Yii::app()->functions->jsLanguageValidator();?>
    <script type="text/javascript">
      var js_lang=<?php echo json_encode($js_lang)?>;
      var jsLanguageValidator=<?php echo json_encode($js_lang_validator)?>;
    </script>

    <!--<script src="https://code.jquery.com/jquery-3.3.1.js" type="text/javascript"></script>-->
    <!-- <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery-1.10.2.min.js" type="text/javascript"></script> -->
    <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery.printelement.js" type="text/javascript"></script>
    <!--Google Maps-->
    <?php $apikey=getOptionA('google_geo_api_key');?>
    <?php if (!empty($apikey)): ?>
      <script src="//maps.googleapis.com/maps/api/js?v=3.exp&key=<?php echo $apikey?>"></script>
      <?php else : ?>
        <script src="//maps.googleapis.com/maps/api/js?v=3.exp&"></script>
      <?php endif; ?>
      <!--END Google Maps-->
      <!-- ============================================================== -->
      <!-- All Jquery -->
      <!-- ============================================================== -->
      <!-- Bootstrap tether Core JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap/js/popper.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <!-- slimscrollbar scrollbar JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/jquery.slimscroll.js"></script>
      <!--Wave Effects -->
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/waves.js"></script>
      <!--Menu sidebar -->
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/sidebarmenu.js"></script>
      <!--stickey kit -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/sticky-kit-master/dist/sticky-kit.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/sparkline/jquery.sparkline.min.js"></script>
      <!--Custom JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/custom.min.js"></script>



      <!-- Magnific popup JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/Magnific-Popup-master/dist/jquery.magnific-popup.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/Magnific-Popup-master/dist/jquery.magnific-popup-init.js"></script>
      <!-- summernotes JS -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/summernote/dist/summernote.min.js"></script>
      <!-- Sweet-Alert  -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/sweetalert/sweetalert.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/sweetalert/jquery.sweet-alert.custom.js"></script>

      <script>
        jQuery(document).ready(function() {
          $('.summernote').summernote({
            height: 350, // set editor height
            minHeight: null, // set minimum height of editor
            maxHeight: null, // set maximum height of editor
            focus: false, // set focus to editable area after initializing summernote
            fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Merriweather','Exo 2','Lato','Black','Coming Soon','Noto Sans','Charmonman'],
            fontNamesIgnoreCheck: ['Merriweather','Coming Soon','Noto Sans','Charmonman']

          });

          $('.inline-editor').summernote({
            airMode: true
          });

        });

        window.edit = function() {
          $(".click2edit").summernote()
        },
        window.save = function() {
          $(".click2edit").summernote('destroy');
        }
      </script>
      <!-- ============================================================== -->
      <!-- Form plugins -->
      <!-- ============================================================== -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/switchery/dist/switchery.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-select/bootstrap-select.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/dff/dff.js" type="text/javascript"></script>
      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/multiselect/js/jquery.multi-select.js"></script>
      <!--Form Plugins inputmask-->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/mask.init.js"></script>
      <!-- ============================================================== -->
      <!-- datetimepicker Plugins -->
      <!-- ============================================================== -->
      <!-- Plugin JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/moment/moment.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
      <!-- Clock Plugin JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
      <!-- Color Picker Plugin JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/jquery-asColorPicker-master/libs/jquery-asColor.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/jquery-asColorPicker-master/libs/jquery-asGradient.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js"></script>
      <!-- Date Picker Plugin JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
      <!-- Date range Plugin JavaScript -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/timepicker/bootstrap-timepicker.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
      <!-- ============================================================== -->
      <!-- Style switcher -->
      <!-- ============================================================== -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/dropzone-master/dist/dropzone.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <!-- <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/DataTables/jquery.dataTables.min.js" type="text/javascript"></script> -->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/DataTables/fnReloadAjax.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/JQV/form-validator/jquery.form-validator.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/jquery-ui.js" type="text/javascript"></script>
      <!--<script src="http://code.jquery.com/ui/1.11.3/jquery-ui.min.js" type="text/javascript"></script>-->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery.ui.timepicker-0.0.8.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/uploader.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/ajaxupload/fileuploader.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/SimpleAjaxUploader.min.js" type="text/javascript"></script>
      <!--UIKIT-->
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/uikit.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/notify.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/sticky.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/sortable.min.js"></script>
      <!--UIKIT-->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/fancybox/source/jquery.fancybox.js"></script>
      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jQuery-TE_v.1.4.0/jquery-te-1.4.0.min.js"></script>
      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jQuery.jPlayer.2.6.0/jquery.jplayer.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery.creditCardValidator.js"></script>
      <?php if($this->map_provider=="mapbox" && $this->global_action_name=="merchant"):?>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/leaflet/leaflet.js?ver=1" type="text/javascript"></script>
      <?php endif; ?>
      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/incipit.js"></script>
      <script src="http://ajax.microsoft.com/ajax/jquery.validate/1.8/jquery.validate.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/icheck.min.js"></script>
      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/icheck.init.js"></script>





      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/merchant.js?ver=1" type="text/javascript"></script>
      <!-- Input Mask For Time -->
      <script src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script>

      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-migrate/3.1.0/jquery-migrate.min.js"></script>
      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/intel/build/js/intlTelInput.js?ver=2.1.5"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/admin.js?ver=1" type="text/javascript"></script>
      <!-- Time-Table-Generator-->
      <!-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script> -->



      <!--START JQPLOT-->
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/jquery.jqplot.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/excanvas.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/plugins/jqplot.barRenderer.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/plugins/jqplot.categoryAxisRenderer.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/plugins/jqplot.pointLabels.min.js" type="text/javascript"></script>
      <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/plugins/jqplot.json2.min.js" type="text/javascript"></script>

      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/plugins/jqplot.dateAxisRenderer.min.js"></script>

      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/plugins/jqplot.canvasTextRenderer.min.js"></script>

      <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jqplot/plugins/jqplot.canvasAxisTickRenderer.min.js"></script>
      <!--END JQPLOT-->
      <!-- Time-Table-Generator-->
      <script>
        $(function(e) {
          "use strict";
          var datepicker_format='<?php echo $website_date_picker_format; ?>';
          var timepicker_format='<?php echo $website_time_picker_format; ?>';

          if(datepicker_format=="Y-MM-DD")
          {
            $(".date-inputmask").inputmask("yyyy-mm-dd")
          }
          else if(datepicker_format=="MM-DD-Y")
          {
            $(".date-inputmask").inputmask("mm-dd-yyyy")
          }
          else if(datepicker_format=="DD-MM-Y")
          {
            $(".date-inputmask").inputmask("dd-mm-yyyy")
          }
          else if(datepicker_format=="Y-MMM-D")
          {
            //$(".date-inputmask").inputmask("yyyy-mm-dd")
          }
          else if(datepicker_format=="MMM DD, Y")
          {
            //$(".date-inputmask").inputmask("mm-dd-yyyy")
          }

          $('.time-inputmask').inputmask(
            "hh:mm:ss",
            {
               hourFormat: timepicker_format,
            });
        });
        $('#timepicker').bootstrapMaterialDatePicker({ format: 'HH:mm',shortTime: false, date: false });
     // MAterial Date picker
     $('.mdate').bootstrapMaterialDatePicker({
      weekStart: 0,
      time: false,
      minDate: new Date(),
      format:'Y-MM-DD',
    });

     $('.before_date').bootstrapMaterialDatePicker({
      weekStart: 0,
      time: false,
      maxDate: new Date(),
      format:'Y-MM-DD',
    });

     $('.start_date').bootstrapMaterialDatePicker({
       weekStart: 0,
       time: false,
       maxDate: new Date(),
       format:'<?php echo $website_date_picker_format; ?>',
     }).on('change', function(e, date)
     {
       $('.end_date').bootstrapMaterialDatePicker('setMinDate', date);
     });

     $('.end_date').bootstrapMaterialDatePicker({
       weekStart: 0,
       time: false,
       maxDate: new Date(),
       format:'<?php echo $website_date_picker_format; ?>',
     }).on('change', function(e, date)
     {
       $('.start_date').bootstrapMaterialDatePicker('setMaxDate', date);
     });

     $('#start_date1').bootstrapMaterialDatePicker({
       weekStart: 0,
       time: false,
       maxDate: new Date(),
       format:'<?php echo $website_date_picker_format; ?>',
     }).on('change', function(e, date)
     {
       $('#end_date1').bootstrapMaterialDatePicker('setMinDate', date);
     });

     $('#end_date1').bootstrapMaterialDatePicker({
       weekStart: 0,
       time: false,
       maxDate: new Date(),
       format:'<?php echo $website_date_picker_format; ?>',
     }).on('change', function(e, date)
     {
       $('#start_date1').bootstrapMaterialDatePicker('setMaxDate', date);
     });
     // Clock pickers
     $('#single-input').clockpicker({
       placement: 'bottom',
       align: 'left',
       autoclose: true,
       'default': 'now'
     });

     /*jQuery('#expiration1').datepicker({
         todayHighlight: true
       });*/

       $('#time').bootstrapMaterialDatePicker({
         date: false,
         format: 'HH:mm'
       });

       $('#single-input').clockpicker({
         placement: 'bottom',
         align: 'left',
         autoclose: true,
         'default': 'now'
       });

       $('#booking_time').clockpicker({
         placement: 'bottom',
         align: 'left',
         autoclose: true,
         'default': 'now'
       });
       <?php if($website_time_picker_format==24)
       { ?>
       /*$('.clockpicker').clockpicker({
         donetext: 'Done',
         format: 'HH:mm',
         shortTime: false,
         date: false
       }).find('input').change(function() {
         console.log(this.value);
       });*/
       $('.clockpicker').bootstrapMaterialDatePicker({
         format: 'HH:mm',
         shortTime: false,
         date: false
       });

     <?php }
     else if($website_time_picker_format==12)
      { ?>
       /*$('.clockpicker').clockpicker({
         donetext: 'Done',
         format: 'hh:mm A',
         shortTime: true,
         date: false
       }).find('input').change(function() {
         console.log(this.value);
       });*/
       $('.clockpicker').bootstrapMaterialDatePicker({
         format: 'hh:mm A',
         shortTime: true,
         date: false
       });
     <?php } ?>

     $('#check-minutes').click(function(e) {
         // Have to stop propagation here
         e.stopPropagation();
         input.clockpicker('show').clockpicker('toggleView', 'minutes');
       });
     </script>
     <!-- jQuery file upload -->
     <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/dropify/dist/js/dropify.min.js"></script>
     <script>
      $(document).ready(function() {
        // Basic
        $('.dropify').dropify();

        // Translated
        $('.dropify-fr').dropify({
          messages: {
            default: 'Glissez-déposez un fichier ici ou cliquez',
            replace: 'Glissez-déposez un fichier ou cliquez pour remplacer',
            remove: 'Supprimer',
            error: 'Désolé, le fichier trop volumineux'
          }
        });

        // Used events
        var drEvent = $('#input-file-events').dropify();

        drEvent.on('dropify.beforeClear', function(event, element) {
          return confirm("Do you really want to delete \"" + element.file.name + "\" ?");
        });

        drEvent.on('dropify.afterClear', function(event, element) {
          alert('File deleted');
        });

        drEvent.on('dropify.errors', function(event, element) {
          console.log('Has Errors');
        });

        var drDestroy = $('#input-file-to-destroy').dropify();
        drDestroy = drDestroy.data('dropify')
        $('#toggleDropify').on('click', function(e) {
          e.preventDefault();
          if (drDestroy.isDropified()) {
            drDestroy.destroy();
          } else {
            drDestroy.init();
          }
        })
      });
      $('.clockpicker').clockpicker(
      {
        donetext: 'Done',
      }).find('input').change(function()
      {
        console.log(this.value);
      });
      $(".select2").select2();


      if ($("#mobile").exists()) {
        $(".table_booking_mobile").intlTelInput({
          autoPlaceholder: false,
          defaultCountry: $("#mobile").val(),
          autoHideDialCode: true,
          nationalMode: false,
          autoFormat: true,
          utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
        });
      } else {
        $(".table_booking_mobile").intlTelInput({
          autoPlaceholder: false,
          autoHideDialCode: true,
          nationalMode: false,
          autoFormat: false,
          utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
        });
      }
      var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
      $('.js-switch').each(function() {
          new Switchery($(this)[0], $(this).data());
      });

    </script>

    </html>
