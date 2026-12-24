<?php 
  /*if(!empty($_SESSION['kr_user']))
  {
    header("Location:".Yii::app()->request->baseUrl."/admin");
  }	*/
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
    <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/summernote/dist/summernote.css" rel="stylesheet" />

   <!--UIKIT-->
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet" />
<!--UIKIT-->
    
    <!-- Custom CSS -->
    <link href="<?php echo Yii::app()->request->baseUrl;?>/theme/css/custom.css" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl;?>/theme/css/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
    <link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link href="<?php echo Yii::app()->request->baseUrl;?>/theme/css/colors/blue.css" id="theme" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <div class="content">
      <?php echo $content;?>
    </div>
    <!--END CONTENT-->
  </body>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery-1.10.2.min.js" type="text/javascript"></script> 
  <!-- <script type="text/javascript">
    var ajax_url  ='<?php echo Yii::app()->request->baseUrl;?>/admin/ajax';
    var admin_url ='<?php echo Yii::app()->request->baseUrl;?>/admin';
    var sites_url ='<?php echo Yii::app()->request->baseUrl;?>';
  </script> -->
  <?php $js_lang           = Yii::app()->functions->jsLanguageAdmin(); ?>
  <?php $js_lang_validator = Yii::app()->functions->jsLanguageValidator();?>
  <script type="text/javascript">
    var js_lang             = <?php echo json_encode($js_lang)?>;
    var jsLanguageValidator = <?php echo json_encode($js_lang_validator)?>;
  </script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/JQV/form-validator/jquery.form-validator.min.js" type="text/javascript"></script>
  <!--
    <script src="//code.jquery.com/ui/1.10.3/jquery-ui.js" type="text/javascript"></script>
    -->
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/jquery-ui.js" type="text/javascript"></script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/jquery.ui.timepicker-0.0.8.js" type="text/javascript"></script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/uploader.js" type="text/javascript"></script>
  <!--UIKIT-->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/uikit.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/notify.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/js/addons/sticky.min.js"></script>
  <!--UIKIT-->
  <!-- ============================================================== -->
  <!-- All Jquery -->
  <!-- ============================================================== -->
  <!-- Bootstrap tether Core JavaScript -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/bootstrap/js/popper.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
  <!-- slimscrollbar scrollbar JavaScript -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/jquery.slimscroll.js"></script>
  <!--Wave Effects -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/waves.js"></script>
  <!--Menu sidebar -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/sidebarmenu.js"></script>
  <!--stickey kit -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sticky-kit-master/dist/sticky-kit.min.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/sparkline/jquery.sparkline.min.js"></script>
  <!--Custom JavaScript -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/theme/js/custom.min.js"></script>
  <!-- ============================================================== -->
  <!-- Style switcher -->
  <!-- ============================================================== -->
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
  <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/admin.js?ver=1" type="text/javascript"></script>  
</html>