<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<!-- Favicon icon -->
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/favicon.png">
	<title><?php echo CHtml::encode($this->pageTitle); ?></title>
  <link href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/loader.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet"/>
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet"/>
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet"/>
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sweetalert/sweetalert.css" rel="stylesheet" type="text/css">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/css/pos.css" rel="stylesheet"/>
  <!-- Bootstrap Core CSS -->
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/gridstack/gridstack.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css" rel="stylesheet"/>
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/horizontal-timeline/css/horizontal-timeline.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/clockpicker/dist/jquery-clockpicker.min.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css"/>
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/lib/css/jkeyboard.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/css/style.css" rel="stylesheet">

  <!-- You can change the theme colors from here -->
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/css/colors/blue.css" id="theme" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/css/pos_custom.css" id="theme" rel="stylesheet">
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/theme/css/custom.css" rel="stylesheet">

  <!--<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/css/content-filter.css" rel="stylesheet">-->

  <script src="https://code.jquery.com/jquery-1.10.2.min.js" integrity="sha256-C6CB9UYIS9UJeqinPHWTHVqh/E1uhG5Twh+Y5qFQmYg=" crossorigin="anonymous"></script>
  <!--<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>--> 

  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.js" type="text/javascript"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/horizontal-timeline/js/horizontal-timeline.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/js/pos_custom.js" type="text/javascript"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/intel/build/css/intlTelInput.css" rel="stylesheet">
  <!-- iCheck -->
  <link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/skins/all.css" rel="stylesheet">

</head>
<style>
	[data-title]:hover::before {
		content: attr(data-title);
		color: #fff;
		font-size: 12px;
		position: absolute;
		display: inline-block;
		padding:3px 5px;
		background: #000;
		border-radius:4px;
		margin-top:16px;
		margin-left:-5%;
		text-align:center;
		z-index: 1000;
	}
	/*POS Filter
    .cd-gallery div.mix 
    {
       display: none;
    }  
    .cd-gallery .cd-fail-message 
    {
        display: none;
        text-align: center;
    }
    /*POS Filter*/

  </style>
  <body class="fix-header single-column card-no-border">
   <!-- ============================================================== -->
   <!-- Preloader - style you can find in spinners.css -->
   <!-- ============================================================== -->
	<!--   <div class="preloader">
      <svg class="circular" viewBox="25 25 50 50">
        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
      </svg>
    </div> -->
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
        <a class="navbar-brand" href="<?php echo Yii::app()->request->baseUrl."/merchant/pos"; ?>">
         <!-- Logo icon -->
         <span>
          <!-- dark Logo text -->
          <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-white.png" alt="homepage" class="dark-logo"/ style="width: 100px;margin-top: 0px;">
          <!-- Light Logo text -->
          <img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/logo-light-text.png" class="light-logo" alt="homepage"/>
        </span>
      </a>
    </div>
    <!-- ============================================================== -->
    <!-- End Logo -->
    <!-- ============================================================== -->
    <?php 
    $merchant_id  = Yii::app()->functions->getMerchantID();
    $getAllOrder = Yii::app()->functions->get_totalordertoday($merchant_id); 
    ?>
    <div class="navbar-collapse">
      <div class="button-group">

       <a href="<?php echo Yii::app()->request->baseUrl."/merchant" ?>" id="table_order" class="btn waves-effect waves-light btn-outline-primary">
        <span class="hidden-sm-up"><i class="fa fa-home"></i></span>
        <span class="hidden-xs-down"><i class="fa fa-home"></i> All</span>
      </a>

      <a href="<?php echo Yii::app()->request->baseUrl."/merchant/pos"?>" id="table_order" class="btn waves-effect waves-light btn-outline-primary"> 
        <span class="hidden-sm-up"><i class="fa fa-desktop"></i></span>
        <span class="hidden-xs-down"><i class="fa fa-desktop"></i> POS</span>
      </a>
          <!-- 

  					<a id="show_order_type" class="btn waves-effect waves-light btn-outline-primary">
  						<span class="hidden-sm-up"><i class="fa fa-first-order"></i></span>
  						<span class="hidden-xs-down"><i class="fa fa-first-order"></i> Current</span>
  					</a>


  					<a id="show_hold_order" class="btn waves-effect waves-light btn-outline-primary">
  						<span class="hidden-sm-up"><i class="fa fa fa-hand-stop-o"></i></span>
  						<span class="hidden-xs-down"><i class="fa fa fa-hand-stop-o"></i> Hold</span>
  					</a>


  					<a id="show_dinein_order_list" class="btn waves-effect waves-light btn-outline-primary">
  						<span class="hidden-sm-up"><i class="fa fa fa-table"></i></span>
  						<span class="hidden-xs-down"><i class="fa fa fa-table"></i> Dinein</span>
  					</a>


  					<a id="show_delivery_order" class="btn waves-effect waves-light btn-outline-primary">
  						<span class="hidden-sm-up"><i class="fa fa-shopping-cart"></i></span>
  						<span class="hidden-xs-down"><i class="fa fa-shopping-cart"></i> Delivery</span>
  					</a>


  					<a id="show_pickup_order" class="btn waves-effect waves-light btn-outline-primary">
  						<span class="hidden-sm-up"><i class="fa fa-shopping-cart"></i></span>
  						<span class="hidden-xs-down"><i class="fa fa-shopping-cart"></i> PickUp</span>
  					</a> -->


  					<a id="order_status" class="btn waves-effect waves-light btn-outline-primary" >
  						<span class="hidden-sm-up"><i class="fa fa-cutlery"></i></span>
  						<span class="hidden-xs-down"><i class="fa fa-cutlery"></i> Order Status</span>
              <?php if($getAllOrder){ ?>
               <span class="label-order label-rouded label-themecolor"><?php print_r(count($getAllOrder)); ?></span>
             <?php } else { 
              echo "";
            } ?>  
          </a>


          <a id="kitchen_screen" class="btn waves-effect waves-light btn-outline-primary">
            <span class="hidden-sm-up"><i class="fa fa-user"></i></span>
            <span class="hidden-xs-down"><i class="fa fa-user"></i> Kitchen</span>
          </a>


          <a id="waiter_screen" class="btn waves-effect waves-light btn-outline-primary">
            <span class="hidden-sm-up"><i class="fa fa-user"></i></span>
            <span class="hidden-xs-down"><i class="fa fa-user"></i> Waiter</span>
          </a>

        </div>
      </div>
    </nav>
  </header>
  <!-- ============================================================== -->
  <!-- End Topbar header -->
  <!-- ============================================================== -->

  <!-- ============================================================== -->
  <!-- Page wrapper  -->
  <!-- ============================================================== -->
  <div class="page-wrapper pos-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->

    <!-- ============================================================== -->
    <!-- Start Page Content -->
    <!-- ============================================================== -->
    <div id="pos">
      
     <?php echo $content; ?> </div>
     <!-- ============================================================== -->
     <!-- End PAge Content -->
     <!-- ============================================================== -->
     <!-- ============================================================== -->
     <!-- Right sidebar -->
     <!-- ============================================================== -->
     <!-- .right-sidebar -->

     <!-- ============================================================== -->
     <!-- End Right sidebar -->
     <!-- ============================================================== -->

     <!-- ============================================================== -->
     <!-- End Container fluid  -->
     <!-- ============================================================== -->
     <!-- ============================================================== -->
     <!-- footer -->
     <!-- ============================================================== -->

     <!-- ============================================================== -->
     <!-- End footer -->
     <!-- ============================================================== -->
   </div>
   <!-- ============================================================== -->
   <!-- End Page wrapper  -->
   <!-- ============================================================== -->
 </div>
 <!-- ============================================================== -->
 <!-- End Wrapper -->
 <!-- ============================================================== -->

 <?php if (Yii::app()->controller->action->id == "index"): ?>
  <?php if (Yii::app()->functions->getOptionAdmin('disabled_featured_merchant') != "yes"): ?>
  <?php Widgets::featuredMerchant(); ?>
  <?php
endif; ?>
<?php
endif; ?>
<?php echo CHtml::hiddenField("currentController", "merchant") ?>
<?php echo CHtml::hiddenField('fb_app_id', Yii::app()->functions->getOptionAdmin('fb_app_id')) ?>
<?php echo CHtml::hiddenField('admin_country_set', Yii::app()->functions->getOptionAdmin('admin_country_set')) ?>
<?php echo CHtml::hiddenField('google_auto_address', Yii::app()->functions->getOptionAdmin('google_auto_address')) ?>
<?php echo CHtml::hiddenField('google_default_country', Yii::app()->functions->getOptionAdmin('google_default_country')) ?>
<?php echo CHtml::hiddenField('disabled_share_location', Yii::app()->functions->getOptionAdmin('disabled_share_location')) ?>

<?php $js_lang = Yii::app()->functions->jsLanguageAdmin(); ?>
<?php $js_lang_validator = Yii::app()->functions->jsLanguageValidator(); ?>


<script type="text/javascript">
 var js_lang = <?php echo json_encode($js_lang) ?>;
 var jsLanguageValidator = <?php echo json_encode($js_lang_validator) ?>;
</script>

<script type="text/javascript">
 var ajax_url = '<?php echo Yii::app()->request->baseUrl; ?>/admin/ajax';
 var admin_url = '<?php echo Yii::app()->request->baseUrl; ?>/admin';
 var sites_url = '<?php echo Yii::app()->request->baseUrl; ?>';
 var upload_url = '<?php echo Yii::app()->request->baseUrl; ?>/upload';
</script>

<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/JQV/form-validator/jquery.form-validator.min.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/jquery.ui.timepicker-0.0.8.js" type="text/javascript"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/fancybox-master/dist/jquery.fancybox.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/jQuery.jPlayer.2.6.0/jquery.jplayer.min.js"></script>

<?php
$merchant_id            = Yii::app()->functions->getMerchantID();
$enabled_alert_sound    = Yii::app()->functions->getOption("enabled_alert_sound", $merchant_id);
$merchant_booking_alert = Yii::app()->functions->getOption("merchant_booking_alert", $merchant_id);

?>

<input type="hidden" id="alert_off" name="alert_off" value="<?php echo $enabled_alert_sound ?>">
<?php echo CHtml::hiddenField("booking_alert", $merchant_booking_alert); ?>
	<?php //if ( $enabled_alert_sound==""):
	?>
	<div style="display:none;">
		<div id="jquery_jplayer_1"></div>
		<div id="jp_container_1"><a href="#" class="jp-play">Play</a><a href="#" class="jp-pause">Pause</a>
		</div>
	</div>
	<?php //endif;
	?>
 

	<!-- <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/jquery/jquery.min.js"></script> -->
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

	<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/pos.js" type="text/javascript"></script>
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
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/incipit.js"></script>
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

  <!--Custom JavaScript -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/custom.min.js"></script>

  <!-- content-filter JavaScript -->
  <!--<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/content-filter.js"></script>-->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/jquery.mixitup.min.js"></script>
  <!-- icheck -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.init.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
</body>
</html>
<style type="text/css">
  ::-webkit-scrollbar {
   display: none;
 }
</style>
<script type="text/javascript">
	var wh = $( window ).height(),
	lth = $( '#left-top' ).height(),
	lbh = $( '#left-bottom' ).height();

	$( '#left-middle' ).css( "height", wh - lth - lbh - 250 );
	$( '#left-middle' ).css( "min-height", 278 );
	//$( '#product-list' ).css( "height", wh - lth - lbh - 250 );
	//$( '#product-list' ).css( "min-height", 278 );

	$( '#category_product_tab' ).css( "height", wh - 330 );
	$( '#category_product_tab' ).css( "min-height", 200 );
	$('#product-list').slimScroll({
		height: wh - lth - lbh - 150 
	}); 
</script>
<script type="text/javascript">
	$( "#foodcategory li" ).click( function () {

		if ( ( $( this ).prevAll().length + 1 ) == 1 ) {
			$( "div .fooditem" ).addClass( "active show" );
		} else {
			$( "div .fooditem" ).removeClass( "active show" );
		}
	} );
</script>
<style type="text/css">
  .table td, .table th {
    padding: .35rem;
    vertical-align: top;
    border-top: 1px solid #dee2e6;
  }
</style>
<style type="text/css">
	.topbar .navbar-header {
		background: #1976d2;
	}
	.label-order{
		position: relative;
		top: -7px;
		right: -10px;
		margin-left: 5px;
		border-radius: 20px;
		width: 20px;
		height: 20px;
		padding:0px;
		font-size: 100%;
		line-height:18px;
		color: #ffffff;
		font-weight: 400;
		background: #1976d2;
		display: inline-block;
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

