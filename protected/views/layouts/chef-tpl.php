<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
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
  <body class="fix-header fix-sidebar card-no-border">
    <div class="preloader">
      <svg class="circular" viewBox="25 25 50 50">
        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
      </svg>
    </div>
    <div id="main-wrapper">
      <header class="topbar">
        <nav class="navbar top-navbar navbar-expand-md navbar-light">
          <div class="navbar-header">
            <a class="navbar-brand" href="index.html">
            <b>
            <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-icon.png" alt="homepage" class="dark-logo" />
            <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-light-icon.png" alt="homepage" class="light-logo" />
            </b>
            <span>
            <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-text.png" alt="homepage" class="dark-logo" />
            <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-light-text.png" class="light-logo" alt="homepage" /></span> </a>
          </div>
          <div class="navbar-collapse">
            <ul class="navbar-nav mr-auto mt-md-0">
              <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="mdi mdi-menu"></i></a> </li>
              <li class="nav-item m-l-10"> <a class="nav-link sidebartoggler hidden-sm-down text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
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
                        <a href="#">
                          <div class="btn btn-danger btn-circle"><i class="fa fa-link"></i></div>
                          <div class="mail-contnet">
                            <h5>Luanch Admin</h5>
                            <span class="mail-desc">Just see the my new admin!</span> <span class="time">9:30 AM</span> 
                          </div>
                        </a>
                        <a href="#">
                          <div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>
                          <div class="mail-contnet">
                            <h5>Event today</h5>
                            <span class="mail-desc">Just a reminder that you have event</span> <span class="time">9:10 AM</span> 
                          </div>
                        </a>
                        <a href="#">
                          <div class="btn btn-info btn-circle"><i class="ti-settings"></i></div>
                          <div class="mail-contnet">
                            <h5>Settings</h5>
                            <span class="mail-desc">You can customize this template as you want</span> <span class="time">9:08 AM</span> 
                          </div>
                        </a>
                        <a href="#">
                          <div class="btn btn-primary btn-circle"><i class="ti-user"></i></div>
                          <div class="mail-contnet">
                            <h5>Pavan kumar</h5>
                            <span class="mail-desc">Just see the my admin!</span> <span class="time">9:02 AM</span> 
                          </div>
                        </a>
                      </div>
                    </li>
                    <li>
                      <a class="nav-link text-center" href="javascript:void(0);"> <strong>Check all notifications</strong> <i class="fa fa-angle-right"></i> </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" id="2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="mdi mdi-email"></i>
                  <div class="notify"> 
                    <span class="heartbit"></span> 
                    <span class="point"></span>
                  </div>
                </a>
                <div class="dropdown-menu mailbox animated slideInUp" aria-labelledby="2">
                  <ul>
                    <li>
                      <div class="drop-title">You have 4 new messages</div>
                    </li>
                    <li>
                      <div class="message-center">
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="user" class="img-circle"> <span class="profile-status online pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Pavan kumar</h5>
                            <span class="mail-desc">Just see the my admin!</span> <span class="time">9:30 AM</span> 
                          </div>
                        </a>
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/2.jpg" alt="user" class="img-circle"> <span class="profile-status busy pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Sonu Nigam</h5>
                            <span class="mail-desc">I've sung a song! See you at</span> <span class="time">9:10 AM</span> 
                          </div>
                        </a>
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/3.jpg" alt="user" class="img-circle"> <span class="profile-status away pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Arijit Sinh</h5>
                            <span class="mail-desc">I am a singer!</span> <span class="time">9:08 AM</span> 
                          </div>
                        </a>
                        <a href="#">
                          <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/4.jpg" alt="user" class="img-circle"> <span class="profile-status offline pull-right"></span> </div>
                          <div class="mail-contnet">
                            <h5>Pavan kumar</h5>
                            <span class="mail-desc">Just see the my admin!</span> <span class="time">9:02 AM</span> 
                          </div>
                        </a>
                      </div>
                    </li>
                    <li>
                      <a class="nav-link text-center" href="javascript:void(0);"> <strong>See all e-Mails</strong> <i class="fa fa-angle-right"></i> </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item dropdown mega-dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="mdi mdi-view-grid"></i></a>
                <div class="dropdown-menu animated slideInUp">
                  <ul class="mega-dropdown-menu row">
                    <li class="col-lg-3 col-xlg-2 m-b-30">
                      <h4 class="m-b-20">CAROUSEL</h4>
                      <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                          <div class="carousel-item active">
                            <div class="container"> <img class="d-block img-fluid" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/big/img1.jpg" alt="First slide"></div>
                          </div>
                          <div class="carousel-item">
                            <div class="container"><img class="d-block img-fluid" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/big/img2.jpg" alt="Second slide"></div>
                          </div>
                          <div class="carousel-item">
                            <div class="container"><img class="d-block img-fluid" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/big/img3.jpg" alt="Third slide"></div>
                          </div>
                        </div>
                        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span class="sr-only">Previous</span> </a>
                        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next"> <span class="carousel-control-next-icon" aria-hidden="true"></span> <span class="sr-only">Next</span> </a>
                      </div>
                    </li>
                    <li class="col-lg-3 m-b-30">
                      <h4 class="m-b-20">ACCORDION</h4>
                      <div id="accordion" class="nav-accordion" role="tablist" aria-multiselectable="true">
                        <div class="card">
                          <div class="card-header" role="tab" id="headingOne">
                            <h5 class="mb-0">
                              <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                              Collapsible Group Item #1
                              </a>
                            </h5>
                          </div>
                          <div id="collapseOne" class="collapse show" role="tabpanel" aria-labelledby="headingOne">
                            <div class="card-body"> Anim pariatur cliche reprehenderit, enim eiusmod high. </div>
                          </div>
                        </div>
                        <div class="card">
                          <div class="card-header" role="tab" id="headingTwo">
                            <h5 class="mb-0">
                              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                              Collapsible Group Item #2
                              </a>
                            </h5>
                          </div>
                          <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo">
                            <div class="card-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. </div>
                          </div>
                        </div>
                        <div class="card">
                          <div class="card-header" role="tab" id="headingThree">
                            <h5 class="mb-0">
                              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                              Collapsible Group Item #3
                              </a>
                            </h5>
                          </div>
                          <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree">
                            <div class="card-body"> Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. </div>
                          </div>
                        </div>
                      </div>
                    </li>
                    <li class="col-lg-3  m-b-30">
                      <h4 class="m-b-20">CONTACT US</h4>
                      <form>
                        <div class="form-group">
                          <input type="text" class="form-control" id="exampleInputname1" placeholder="Enter Name"> 
                        </div>
                        <div class="form-group">
                          <input type="email" class="form-control" placeholder="Enter email"> 
                        </div>
                        <div class="form-group">
                          <textarea class="form-control" id="exampleTextarea" rows="3" placeholder="Message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-info">Submit</button>
                      </form>
                    </li>
                    <li class="col-lg-3 col-xlg-4 m-b-30">
                      <h4 class="m-b-20">List style</h4>
                      <ul class="list-style-none">
                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> You can give link</a></li>
                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Give link</a></li>
                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Another Give link</a></li>
                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Forth link</a></li>
                        <li><a href="javascript:void(0)"><i class="fa fa-check text-success"></i> Another fifth link</a></li>
                      </ul>
                    </li>
                  </ul>
                </div>
              </li>
            </ul>
            <ul class="navbar-nav my-lg-0">
              <li class="nav-item hidden-sm-down search-box">
                <a class="nav-link hidden-sm-down text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="ti-search"></i></a>
                <form class="app-search">
                  <input type="text" class="form-control" placeholder="Search & enter"> <a class="srh-btn"><i class="ti-close"></i></a> 
                </form>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="flag-icon flag-icon-us"></i></a>
                <div class="dropdown-menu dropdown-menu-right scale-up"> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-in"></i> India</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-fr"></i> French</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-cn"></i> China</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-de"></i> Dutch</a> </div>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="" class="profile-pic" /></a>
                <div class="dropdown-menu dropdown-menu-right scale-up">
                  <ul class="dropdown-user">
                    <li>
                      <div class="dw-user-box">
                        <div class="u-img"><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="<?php echo Yii::app()->functions->getStaffChefName()?>"></div>
                        <div class="u-text">
                          <?php $chef_data =  Yii::app()->functions->getStaffChefName();?>
                          <h4><?php //print_r($chef_data); ?></h4>
                          <h4><?php print_r($chef_data['staff_first_name']." ".$chef_data['staff_last_name']);?></h4>
                          <p class="text-muted"><?php print_r($chef_data['staff_email_address']);?></p>
                          <a href="pages-profile.html" class="btn btn-rounded btn-danger btn-sm">View Profile</a>
                        </div>
                      </div>
                    </li>
                    <li role="separator" class="divider"></li>
                    <li><a href="#"><i class="ti-mobile"></i> <?php print_r($chef_data['staff_contact_phone']);?></a></li>
                    <li><a href="#"><i class="ti-user"></i> My Profile</a></li>
                    <li><a href="#"><i class="ti-wallet"></i> My Balance</a></li>
                    <li><a href="#"><i class="ti-email"></i> Inbox</a></li>
                    <li role="separator" class="divider"></li>
                    <li><a href="#"><i class="ti-settings"></i> Account Setting</a></li>
                    <li role="separator" class="divider"></li>
                    <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/chef_login/logout/true"><i class="fa fa-power-off"></i> Logout</a></li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <aside class="left-sidebar">
        <div class="scroll-sidebar">
          <div class="user-profile">
            <div class="profile-img">
              <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/profile.png" alt="user" />
              
              <div class="notify setpos"> <span class="heartbit"></span> <span class="point"></span> </div>
            </div>
            <div class="profile-text">
              <p class="text-muted"><?php print_r($chef_data['staff_first_name']." ".$chef_data['staff_last_name']);?></p>
              <p class="text-muted"><?php print_r($chef_data['staff_email_address']);?></p>
              <a href="#" class="dropdown-toggle u-dropdown" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"><i class="mdi mdi-settings"></i></a>
              <a href="app-email.html" class="" data-toggle="tooltip" title="Email"><i class="mdi mdi-gmail"></i></a>
              <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/chef_login/logout/true" class="" data-toggle="tooltip" title="Logout"><i class="mdi mdi-power"></i></a>
              <div class="dropdown-menu animated flipInY">
                <a href="#" class="dropdown-item"><i class="ti-user"></i> My Profile</a>
                <a href="#" class="dropdown-item"><i class="ti-wallet"></i> My Balance</a>
                <a href="#" class="dropdown-item"><i class="ti-email"></i> Inbox</a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item"><i class="ti-settings"></i> Account Setting</a>
                <div class="dropdown-divider"></div>
                <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/chef_login/logout/true" class="dropdown-item"><i class="fa fa-power-off"></i> Logout</a>
              </div>
            </div>
          </div>
          <nav class="sidebar-nav">
            <ul id="sidebarnav">
              <?php $this->widget('zii.widgets.CMenu', Yii::app()->functions->staffchefMenu());?>
              <li class="nav-devider"></li>
            </ul>
          </nav>
        </div>
      </aside>
      <div class="page-wrapper">
        <?php echo $content;?>
        <footer class="footer">© <?php echo CHtml::encode($this->pageTitle); ?> </footer>
      </div>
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
    </div>
    <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery-1.10.2.min.js" type="text/javascript"></script>
    <?php $js_lang=Yii::app()->functions->jsLanguageAdmin(); ?>
    <?php $js_lang_validator=Yii::app()->functions->jsLanguageValidator();?>
    <script type="text/javascript">
      var js_lang=<?php echo json_encode($js_lang)?>;
      var jsLanguageValidator=<?php echo json_encode($js_lang_validator)?>;
    </script>
    <script type="text/javascript">
      var ajax_url   = '<?php echo Yii::app()->request->baseUrl;?>/admin/ajax';
      var admin_url  = '<?php echo Yii::app()->request->baseUrl;?>/admin';
      var sites_url  = '<?php echo Yii::app()->request->baseUrl;?>';
      var upload_url = '<?php echo Yii::app()->request->baseUrl;?>/upload';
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
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/jquery.mixitup.min.js"></script>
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
  <!-- icheck -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.js" type="text/javascript"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.init.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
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
<style>
  /*POS Filter*/
  .cd-gallery div.mix 
    {
       display: none;
    }  
    .cd-gallery .cd-fail-message 
    {
        display: none;
        /*text-align: center;*/
    }
    /*POS Filter*/
</style>
<script type="text/javascript">
jQuery(document).ready(function($){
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
              if($this.attr('id').toLowerCase().match(inputText)) {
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
  
    // The "init" method will run on document ready and cache any jQuery objects we will need.
    init: function(){
      var self = this; // As a best practice, in each method we will asign "this" to the variable "self" so that it remains scope-agnostic. We will use it to refer to the parent "buttonFilter" object so that we can share methods and properties between all parts of the object.
    
      self.$filters = $('.cd-main-content');
      self.$container = $('.cd-gallery #item');
    
      self.$filters.find('.cd-filters').each(function(){
      });
    },
};
</script>




