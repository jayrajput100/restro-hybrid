<?php 
  /*if(empty($_SESSION['kr_user']))
  {
    header("Location:".Yii::app()->request->baseUrl."/admin/login");
  }	*/
  $website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0); 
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
<!-- Bootstrap Core CSS -->
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/bootstrap/css/bootstrap.min.css" >
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/dropify/dist/css/dropify.min.css">

 <!-- summernotes CSS -->
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/summernote/dist/summernote.css" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css?family=Charmonman" rel="stylesheet">
<!--UIKIT-->
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet" />
<!--UIKIT-->
<!-- Popup CSS -->
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/Magnific-Popup-master/dist/magnific-popup.css" rel="stylesheet">

<!-- Custom CSS -->
<link href="<?php echo Yii::app()->request->baseUrl; ?>/theme/css/custom.css" rel="stylesheet">
<link href="<?php echo Yii::app()->request->baseUrl; ?>/theme/css/style.css" rel="stylesheet">
<!-- You can change the theme colors from here -->
<link href="<?php echo Yii::app()->request->baseUrl; ?>/theme/css/colors/purple.css" id="theme" rel="stylesheet">
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
<!-- Form CSS -->
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/switchery/dist/switchery.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-select/bootstrap-select.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/multiselect/css/multi-select.css" rel="stylesheet" type="text/css" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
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

<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/fancybox/source/jquery.fancybox.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/intel/build/css/intlTelInput.css" rel="stylesheet">
</head>

<body id="admin" class="fix-header card-no-border">
<?php  $admin_info=(array)Yii::app()->functions->getAdminInfo(); ?>

<!-- ============================================================== --> 
<!-- Preloader - style you can find in spinners.css --> 
<!-- ============================================================== --> 
<!--  <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
    </div>--> 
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
      <div class="navbar-header"> <a class="navbar-brand" href="<?php echo Yii::app()->request->baseUrl;?>/admin/dashboard"> 
      <?php /*?>  <!-- Logo icon --><b> 
        <!--You can put here icon as well // <i class="wi wi-sunset"></i> //--> 
        <!-- Dark Logo icon --> 
        <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-icon.png" alt="homepage" class="dark-logo2" /> 
        <!-- Light Logo icon --> 
        <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-light-icon.png" alt="homepage" class="light-logo2" /> </b> <?php */?>
        <!--End Logo icon --> 
        <!-- Logo text --><span> 
        <!-- dark Logo text --> 
        <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-white.png" alt="homepage" class="dark-logo" /> 
        <!-- Light Logo text --> 
        <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-light-text.png" class="light-logo" alt="homepage" /></span> </a> </div>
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
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle text-muted text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="mdi mdi-message"></i>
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
                      <span class="mail-desc">Just see the my new admin!</span> <span class="time">9:30 AM</span> </div>
                    </a> 
                    <!-- Message --> 
                    <a href="#">
                    <div class="btn btn-success btn-circle"><i class="ti-calendar"></i></div>
                    <div class="mail-contnet">
                      <h5>Event today</h5>
                      <span class="mail-desc">Just a reminder that you have event</span> <span class="time">9:10 AM</span> </div>
                    </a> 
                    <!-- Message --> 
                    <a href="#">
                    <div class="btn btn-info btn-circle"><i class="ti-settings"></i></div>
                    <div class="mail-contnet">
                      <h5>Settings</h5>
                      <span class="mail-desc">You can customize this template as you want</span> <span class="time">9:08 AM</span> </div>
                    </a> 
                    <!-- Message --> 
                    <a href="#">
                    <div class="btn btn-primary btn-circle"><i class="ti-user"></i></div>
                    <div class="mail-contnet">
                      <h5>Pavan kumar</h5>
                      <span class="mail-desc">Just see the my admin!</span> <span class="time">9:02 AM</span> </div>
                    </a> </div>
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
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" id="2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="mdi mdi-email"></i>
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
                      <span class="mail-desc">Just see the my admin!</span> <span class="time">9:30 AM</span> </div>
                    </a> 
                    <!-- Message --> 
                    <a href="#">
                    <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/2.jpg" alt="user" class="img-circle"> <span class="profile-status busy pull-right"></span> </div>
                    <div class="mail-contnet">
                      <h5>Sonu Nigam</h5>
                      <span class="mail-desc">I've sung a song! See you at</span> <span class="time">9:10 AM</span> </div>
                    </a> 
                    <!-- Message --> 
                    <a href="#">
                    <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/3.jpg" alt="user" class="img-circle"> <span class="profile-status away pull-right"></span> </div>
                    <div class="mail-contnet">
                      <h5>Arijit Sinh</h5>
                      <span class="mail-desc">I am a singer!</span> <span class="time">9:08 AM</span> </div>
                    </a> 
                    <!-- Message --> 
                    <a href="#">
                    <div class="user-img"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/4.jpg" alt="user" class="img-circle"> <span class="profile-status offline pull-right"></span> </div>
                    <div class="mail-contnet">
                      <h5>Pavan kumar</h5>
                      <span class="mail-desc">Just see the my admin!</span> <span class="time">9:02 AM</span> </div>
                    </a> </div>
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
          
          <li class="nav-item" > <a class="nav-link" href="<?php echo Yii::app()->createUrl('/')?>/" target="_blank" > <i class="mdi mdi-food-fork-drink"></i> </a> </li>
          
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
          
          
          <!-- ============================================================== --> 
          <!-- Language --> 
          <!-- ============================================================== -->
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="flag-icon flag-icon-us"></i></a>
            <div class="dropdown-menu dropdown-menu-right scale-up"> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-in"></i> India</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-fr"></i> French</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-cn"></i> China</a> <a class="dropdown-item" href="#"><i class="flag-icon flag-icon-de"></i> Dutch</a> </div>
          </li>
          <!-- ============================================================== --> 
          <!-- Profile --> 
          <!-- ============================================================== -->
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img  src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="user" class="profile-pic" /></a>
            <div class="dropdown-menu dropdown-menu-right scale-up">
              <ul class="dropdown-user">
                <li>
                  <div class="dw-user-box">
                    <div class="u-img"><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/users/1.jpg" alt="user"></div>
                    <div class="u-text">
                      <h4><?php echo $admin_info['username'] ?></h4>
                      <p class="text-muted"><?php echo $admin_info['email_address'] ?></p>
                      <a href="pages-profile.html" class="btn btn-rounded btn-danger btn-sm">View Profile</a></div>
                  </div>
                </li>
                <li role="separator" class="divider"></li>
                <li><a href="#"><i class="ti-user"></i> My Profile</a></li>
                <li><a href="#"><i class="ti-wallet"></i> My Balance</a></li>
                <li><a href="#"><i class="ti-email"></i> Inbox</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="#"><i class="ti-settings"></i> Account Setting</a></li>
                <li role="separator" class="divider"></li>
                <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/login/logout/true"><i class="fa fa-power-off"></i> Logout</a></li>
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
        <ul id="sidebarnav">
          
          <?php $this->widget('zii.widgets.CMenu', Yii::app()->functions->adminMenu());?>
        </ul>
      </nav>
      <!-- End Sidebar navigation --> 
    </div>
    <!-- End Sidebar scroll--> 
  </aside>
  <!-- ============================================================== --> 
  <!-- End Left Sidebar - style you can find in sidebar.scss  --> 
  <!-- ============================================================== --> 
  <!-- ============================================================== --> 
  <!-- Page wrapper  --> 
  <!-- ============================================================== -->
  
  <div class="page-wrapper"> 
    
    <!-- ============================================================== --> 
    <!-- Bread crumb and right sidebar toggle --> 
    <!-- ============================================================== -->
    <div class="row page-titles">
      <div class="col-md-5 align-self-center">
        <h3 class="text-themecolor"><?php echo $this->crumbsTitle;?></h3>
        <?php Widgets::languageBar("admin",true);?>
      </div>
      <!--<div class="col-md-7 align-self-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                        <li class="breadcrumb-item">pages</li>
                        <li class="breadcrumb-item active">Animation</li>
                    </ol>
                </div>--> 
      
    </div>
    <!-- ============================================================== --> 
    <!-- End Bread crumb and right sidebar toggle --> 
    <!-- ============================================================== --> 
    <!-- ============================================================== --> 
    <!-- Container fluid  --> 
    <!-- ============================================================== -->
    
    <div class="container-fluid"> <?php echo $content;?> </div>
  </div>
</div>
<!--END main_wrapper--> 

<?php echo CHtml::hiddenField("currentController","admin")?> 
<?php echo CHtml::hiddenField("wd_payout_alert",yii::app()->functions->getOptionAdmin('wd_payout_notification'))?>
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

<!--*****************************************
NOTIFICATION PLAYER STARTS HERE
*****************************************-->
<div style="display:none;">
  <div id="jquery_jplayer_1"></div>
  <div id="jp_container_1"> <a href="#" class="jp-play">Play</a> <a href="#" class="jp-pause">Pause</a> </div>
</div>
<!--*****************************************
NOTIFICATION PLAYER END HERE
*****************************************-->

</body>

<!--<script src="http://code.jquery.com/jquery-1.10.2.min.js" type="text/javascript"></script>  -->
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/jquery/jquery.min.js"></script>
<?php $js_lang=Yii::app()->functions->jsLanguageAdmin(); ?>
<?php $js_lang_validator=Yii::app()->functions->jsLanguageValidator();?>
<script type="text/javascript">
var js_lang=<?php echo json_encode($js_lang)?>;
var jsLanguageValidator=<?php echo json_encode($js_lang_validator)?>;
</script>
<script type="text/javascript">
var ajax_url   ='<?php echo Yii::app()->request->baseUrl;?>/admin/ajax';
var admin_url  ='<?php echo Yii::app()->request->baseUrl;?>/admin';
var sites_url  ='<?php echo Yii::app()->request->baseUrl;?>';
var upload_url ='<?php echo Yii::app()->request->baseUrl;?>/upload';
</script>
<!--<script src="https://code.jquery.com/jquery-3.3.1.js" type="text/javascript"></script>-->

<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery-1.10.2.min.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery.printelement.js" type="text/javascript"></script>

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
 <!-- summernotes JS -->
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/summernote/dist/summernote.min.js"></script>
    <script>
    jQuery(document).ready(function() {

        $('.summernote').summernote({
            height: 350, // set editor height
            minHeight: null, // set minimum height of editor
            maxHeight: null, // set maximum height of editor
            focus: false // set focus to editable area after initializing summernote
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
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>

  <!-- This is data table -->
    <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/datatables/jquery.dataTables.min.js"></script>

 <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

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

<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/intel/build/js/intlTelInput.js?ver=2.1.5"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/admin.js?ver=1" type="text/javascript"></script>

<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/js/jquery.toast.js"></script>

<script>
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
   
    
    
    $('#timepicker').bootstrapMaterialDatePicker({ format: 'HH:mm',shortTime: true, date: false });
    
    $('#date-format').bootstrapMaterialDatePicker({ format: 'dddd DD MMMM YYYY - HH:mm' });

    $('#min-date').bootstrapMaterialDatePicker({ format: 'DD/MM/YYYY HH:mm', minDate: new Date() });
    // Clock pickers
    $('#single-input').clockpicker({
        placement: 'bottom',
        align: 'left',
        autoclose: true,
        'default': 'now'
    });
    $('.clockpicker').clockpicker({
        donetext: 'Done',
    }).find('input').change(function() {
        console.log(this.value);
    });
    $('#check-minutes').click(function(e) {
        // Have to stop propagation here
        e.stopPropagation();
        input.clockpicker('show').clockpicker('toggleView', 'minutes');
    });
    if (/mobile/i.test(navigator.userAgent)) {
        $('input').prop('readOnly', true);
    }
    // Colorpicker
    $(".colorpicker").asColorPicker();
    $(".complex-colorpicker").asColorPicker({
        mode: 'complex'
    });
    $(".gradient-colorpicker").asColorPicker({
        mode: 'gradient'
    });
    // Date Picker
    jQuery('.mydatepicker, #datepicker').datepicker();
    jQuery('#datepicker-autoclose').datepicker({
        autoclose: true,
        todayHighlight: true
    });
    jQuery('#date-range').datepicker({
        toggleActive: true
    });
    jQuery('#datepicker-inline').datepicker({
        todayHighlight: true
    });
    // Daterange picker
    $('.input-daterange-datepicker').daterangepicker({
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse'
    });
    $('.input-daterange-timepicker').daterangepicker({
        timePicker: true,
        format: 'MM/DD/YYYY h:mm A',
        timePickerIncrement: 30,
        timePicker12Hour: true,
        timePickerSeconds: false,
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse'
    });
    $('.input-limit-datepicker').daterangepicker({
        format: 'MM/DD/YYYY',
        minDate: '06/01/2015',
        maxDate: '06/30/2015',
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse',
        dateLimit: {
            days: 6
        }
    });
  // For select 2
        $(".select2").select2();
</script>

</html>
