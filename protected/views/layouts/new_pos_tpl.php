<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="viewport" content="width=device-width" />

<title><?php echo CHtml::encode($this->pageTitle); ?></title>
<!-- Favicon icon -->
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/favicon.png">

<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/AdminLTE.min.css" type="text/css"/>
<!-- Sfp Store design -->
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/styles/theme.css" type="text/css"/>
<!-- <link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/libs.min.css" type="text/css"/>
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/styles.min.css" type="text/css"/> -->
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/styles/style.css" type="text/css"/>
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/print.css" type="text/css" media="print"/>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/jquery-2.0.3.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/jquery-migrate-1.2.1.min.js"></script>
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/TimeCircles.css"/>
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/responsive.css?ver=1.0" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/jquery-ui.css" rel="stylesheet"/>


<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/font-awesome.min.css">
<!--UIKIT-->
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet" />
<!--UIKIT-->
<!--COLOR PICK-->
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/colorpick/css/colpick.css" rel="stylesheet" />
<!--COLOR PICK-->
<!--ICHECK-->
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/iCheck/skins/all.css" rel="stylesheet" />
<!--ICHECK-->
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/chosen/chosen.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/fancybox-master/dist/jquery.fancybox.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/animate.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/flexslider/flexslider.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/magnific-popup/magnific-popup.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/bxslider/jquery.bxslider.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/intel/build/css/intlTelInput.css" rel="stylesheet">
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery-2.0.0.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery-migrate-1.1.1.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery-latest.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/content.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery.keyboard.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery.carouFredSel-6.2.1.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/bootbox.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/jquery.redirect.js"></script>
<!--carosueal css-->

<style type="text/css">
body > div.wrapper > div > div.content {
	padding-top: 10px;
}
.checkout-header .btn {
	box-shadow: 1px 1px 1px 0px #909090;
	border: solid 1px #cacaca;
	margin-right: 8px;
}
.checkout-header .btn-warning {
	background: #ff6262;
	color: #FFF;
	border: solid 1px #ca0000;
}
.ui-keyboard {
	padding: .3em;
	z-index: 16001;
	background: rgba(255, 255, 255, 0.8);
	right: 0!important;
	left: 0!important;
	top: auto!important;
	bottom: 0px!important;
	position: fixed!important;
	width: 100%;
	min-width: 750px;
	height: 282px;
	-webkit-box-shadow: -5px 0px 10px rgba(50, 50, 50, 0.50);
	-moz-box-shadow: -5px 0px 10px rgba(50, 50, 50, 0.50);
	box-shadow: -5px 0px 10px rgba(50, 50, 50, 0.50);
}
.ui-keyboard-has-focus {
	z-index: 16001;
}
.ui-keyboard div {
	font-size: 1.1em;
}
.ui-keyboard-button {
	height: 3em;
	width: 3em;
	margin: .1em;
	cursor: pointer;
	overflow: hidden;
}
.ui-keyboard-button span {
	padding: 0;
	margin: 0;
	white-space: nowrap;
}
.ui-keyboard-button-endrow {
	clear: left;
}
.ui-keyboard-widekey {
	width: 3em;
}
.ui-keyboard-preview {
	text-align: left;
	margin: 0 0 3px 0;
	display: inline;
	width: 99%;
}
.ui-keyboard-keyset {
	text-align: center;
}
.ui-keyboard-input-placeholder {
	color: #888;
}
.ui-keyboard-nokeyboard {
	color: #888;
	border-color: #888;
}
.ui-keyboard-button.disabled {
	opacity: 0.5;
	filter: alpha(opacity=50);
}
.ui-keyboard-button.ui-keyboard-combo.ui-state-default {
	border-color: #357ebd;
}
.ui-keyboard .ui-state-active {
	border-color: #357ebd;
	color: #357ebd;
}
.ui-keyboard-space {
	width: 28em;
	text-indent: -999em;
}
.ui-keyboard .ui-keyboard-bksp {
	width: 3.2em;
	background-color: #f0ad4e;
	border-color: #eea236;
	color: #FFF;
}
.ui-keyboard .ui-keyboard-bksp:hover {
	background-color: #ec971f;
	border-color: #d58512;
}
.ui-keyboard .ui-keyboard-enter {
	background-color: #f0ad4e;
	border-color: #eea236;
	color: #FFF;
	width: 8.1em;
}
.ui-keyboard .ui-keyboard-enter:hover {
	background-color: #ec971f;
	border-color: #d58512;
}
.ui-keyboard .ui-keyboard-shift {
	background-color: #428bca;
	border-color: #357ebd;
	color: #FFF;
	width: 4.55em;
}
.ui-keyboard .ui-keyboard-shift:hover, .ui-keyboard .ui-keyboard-shift.ui-state-active {
	background-color: #3071a9;
	border-color: #e285e8e;
}
.ui-keyboard .ui-keyboard-accept {
	width: 8.1em;
	background-color: #5cb85c;
	border-color: #4cae4c;
	padding-left: 2px;
	padding-right: 2px;
	color: #FFF;
}
.ui-keyboard .ui-keyboard-accept:hover {
	background-color: #449d44;
	border-color: #398439;
}
.ui-keyboard .ui-keyboard-cancel {
	width: 4.5em;
	background-color: #d9534f;
	border-color: #d43f3a;
	color: #FFF;
	padding-left: 2px;
	padding-right: 2px;
}
.ui-keyboard .ui-keyboard-cancel:hover {
	background-color: #c9302c;
	border-color: #ac2925;
}
}
</style>
<style type="text/css">
	.slick-button:hover {
		background : #F2F2F2;
		cursor: pointer;
	}
	.slick-item:hover {
		box-shadow:inset 0px -3px 10px 5px #F2F2F2;
		cursor: pointer
	}
	.slick-item-active {
		background: #EEE
	}
	</style>
</head>
<body class="skin-blue sidebar-expanded fixed sidebar-mini ng-scope" >
<div id="wrapper" class="wrapper">

<div class="content">
  <div  class="row">
    <div class="col-md-12" style="margin-bottom:10px"> <a href="<?php echo Yii::app()->request->baseUrl."/merchant"?>" class="btn btn-primary" id="" title="Dashboard" data-placement="left" data-original-title="Dashboard"><i class="fa fa-dashboard"></i> Dashboard</a> <a href="<?php echo Yii::app()->request->baseUrl."/merchant/pos"?>" class="btn btn-primary" id="" title="POS" data-placement="left" data-original-title="Dashboard"><i class="fa fa-credit-card"></i> POS</a> <a class="btn btn-primary" id="table_id" title="Order Type" data-placement="left" data-original-title="Order Type"><i class="fa fa-align-justify"></i> Order Type</a> <a class="btn btn-primary" id="suspend_items" title="Hold item" data-placement="left" data-original-title="Hold item"> <i class="fa fa-hand-stop-o"></i> Hold item </a> <a class="btn btn-primary" id="table_floors" title="Table" data-placement="left"  href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/tables"  data-original-title="<span>Tables</span>"><i class="fa fa-table"></i> Table</a> <a class="btn btn-primary" id="table_floors" title="Kitchen Screen" data-placement="bottom" href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/kot"  data-original-title="Kitchen Screen"><i class="fa fa-cutlery"></i> Kitchen Screen </a> <a class="btn btn-primary" id="add_expense" title="Delivery" data-placement="bottom"  href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/delivery"  data-original-title="Delivery"><i class="fa fa-truck"></i> Delivery </a> <a class="btn btn-primary" id="today_profit" title="PickUp" data-placement="bottom"  href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/pickup" data-original-title="PickUp"><i class="fa fa-shopping-cart"></i> Pick Up </a> <a class="btn btn-primary" id="chef" title="Waiter" data-placement="bottom"  href="<?php echo Yii::app()->request->baseUrl;?>/merchant/chef" data-original-title="<span>chef</span>"><i class="fa fa-user"></i> Waiter </a> </div>
  </div>
  <div id="pos" class="row"> <?php echo $content;?> </div>
</div>
<!--END content-->

<?php if ( Yii::app()->controller->action->id =="index"):?>
<?php if ( Yii::app()->functions->getOptionAdmin('disabled_featured_merchant')!="yes"):?>
<?php Widgets::featuredMerchant();?>
<?php endif;?>
<?php endif;?>
<!--END footer-wrap-->
<div class="footer-wrap"> </div>
<!--END footer-wrap--> 
<!--END footer-sub--> 
<?php echo CHtml::hiddenField("currentController","merchant")?> <?php echo CHtml::hiddenField('fb_app_id',Yii::app()->functions->getOptionAdmin('fb_app_id'))?> <?php echo CHtml::hiddenField('admin_country_set',Yii::app()->functions->getOptionAdmin('admin_country_set'))?> <?php echo CHtml::hiddenField('google_auto_address',Yii::app()->functions->getOptionAdmin('google_auto_address'))?> <?php echo CHtml::hiddenField('google_default_country',Yii::app()->functions->getOptionAdmin('google_default_country'))?> <?php echo CHtml::hiddenField('disabled_share_location',Yii::app()->functions->getOptionAdmin('disabled_share_location'))?>
</body>
<?php 
$merchant_id = Yii::app()->functions->getMerchantID();
$enabled_alert_sound = Yii::app()->functions->getOption("enabled_alert_sound",$merchant_id);
$merchant_booking_alert = Yii::app()->functions->getOption("merchant_booking_alert",$merchant_id);
?>
<input type="hidden" id="alert_off" name="alert_off" value="<?php echo $enabled_alert_sound?>">
<?php echo CHtml::hiddenField("booking_alert",$merchant_booking_alert);?>
<?php //if ( $enabled_alert_sound==""):?>
<div style="display:none;">
  <div id="jquery_jplayer_1"></div>
  <div id="jp_container_1"><a href="#" class="jp-play">Play</a><a href="#" class="jp-pause">Pause</a></div>
</div>
<?php //endif;?>
<!--*****************************************
NOTIFICATION PLAYER END HERE
*****************************************-->

<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/jquery-1.10.2.min.js" type="text/javascript"></script>
<!--<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery-1.10.2.min.js" type="text/javascript"></script>  -->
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
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/css/js/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/DataTables/fnReloadAjax.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/JQV/form-validator/jquery.form-validator.min.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/jquery.ui.timepicker-0.0.8.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/uploader.js" type="text/javascript"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/ajaxupload/fileuploader.js" type="text/javascript"></script>
<!--UIKIT-->
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/js/uikit.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/js/addons/notify.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/js/addons/sticky.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/js/addons/sortable.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/uikit/js/addons/autocomplete.min.js"></script>
<!--UIKIT-->
<!--BAR RATING-->
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/bar-rating/jquery.barrating.min.js"></script>
<!--BAR RATING-->
<!--NICE SCROLL-->
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/vendor/jquery.nicescroll.min.js"></script>
<!--NICE SCROLL-->
<!--ICHECK-->
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/iCheck/icheck.js"></script>
<!--ICHECK-->
<script src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/script.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/chosen/chosen.jquery.min.js"></script>
<!--Google Maps-->
<script src="//maps.googleapis.com/maps/api/js?v=3.exp&sensor=false&libraries=places"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/jquery.geocomplete.min.js"></script>
<!--END Google Maps-->

<?php $fb_flag=Yii::app()->functions->getOptionAdmin('fb_flag');?>
<?php if ($fb_flag==""):?>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/fblogin.js?ver=1" type="text/javascript"></script>
<?php endif;?>

<!--<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jQuery.print.js"></script>-->
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/jquery.printelement.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/fancybox-master/dist/jquery.fancybox.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/bar-rating/jquery.barrating.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/jquery.appear.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/flexslider/jquery.flexslider-min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/magnific-popup/jquery.magnific-popup.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/bxslider/jquery.bxslider.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/imagesloaded.pkgd.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/intel/build/js/intlTelInput.js?ver=2.1.5"></script>
<!-- <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/js/pos.js"></script> -->
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/pos_assets/vendor/jQuery.jPlayer.2.6.0/jquery.jplayer.min.js"></script>

<!--*****************************************
NOTIFICATION PLAYER STARTS HERE
*****************************************-->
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
  <div id="jp_container_1"><a href="#" class="jp-play">Play</a><a href="#" class="jp-pause">Pause</a></div>
</div>
<?php //endif;?>
<!--*****************************************
NOTIFICATION PLAYER END HERE
*****************************************-->

<!--sfp store js-->
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/select2.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/custom.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/jquery.calculator.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/css/js/bootstrapValidator.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/jquery.countdownTimer.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/pos_assets/js/flipclock.js"></script>
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/flipclock.css">
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/pos.js" type="text/javascript"></script>
<script type="text/javascript" src="http://192.168.1.140/nexopos/public/modules/nexo//js/jmarquee.js"></script>
<script src="http://192.168.1.140/nexopos/public/modules/nexo//bower_components/slick-carousel/slick/slick.js"></script>
<link rel="stylesheet" href="http://192.168.1.140/nexopos/public/modules/nexo//bower_components/slick-carousel/slick/slick.css" media="screen" />
<link rel="stylesheet" href="http://192.168.1.140/nexopos/public/modules/nexo//bower_components/slick-carousel/slick/slick-theme.css" media="screen" />

</body>
</html>