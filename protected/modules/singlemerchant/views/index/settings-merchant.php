<a href="<?php echo Yii::app()->createUrl($modulename.'/index/settings')?>" class="pad5 block">
<i class="fa fa-long-arrow-left"></i> <?php echo SingleAppClass::t("Back")?></a>

<h4><?php echo Yii::t("singleapp","[merchant_name] Mobile Settings",array(
  '[merchant_name]'=>ucwords($merchant_info['restaurant_name'])
))?></h4> 

<ul class="nav nav-tabs">
  <li class="active"><a data-toggle="tab" href="#tabapi"><?php echo SingleAppClass::t("API")?></a></li>
  <li><a data-toggle="tab" href="#tabappsettings"><?php echo SingleAppClass::t("App Settings")?></a></li>
  <li><a data-toggle="tab" href="#tab_banner"><?php echo SingleAppClass::t("Banner")?></a></li>
  <li><a data-toggle="tab" href="#tabfacebook"><?php echo SingleAppClass::t("Social Login")?></a></li>  
  <li><a data-toggle="tab" href="#tabandroid"><?php echo SingleAppClass::t("Android")?></a></li>  
  <li><a data-toggle="tab" href="#tabfcm"><?php echo SingleAppClass::t("Firebase Cloud Messaging")?></a></li>  
  <li><a data-toggle="tab" href="#pages"><?php echo SingleAppClass::t("Pages")?></a></li>  
</ul>

<div class="tab-content">

  <div id="tabapi" class="tab-pane in pad10 active">
  
  <?php   
  $this->renderPartial('/index/settings_api',array(
    'modulename'=>$modulename,
    'single_app_keys'=>$single_app_keys,
    'merchant_id'=>$merchant_id
  ));
  ?>
  </div>
  
  <div id="tabappsettings" class="tab-pane pad10">
  <?php 
  $singleapp_default_image = getOption($merchant_id,'singleapp_default_image');
  $default_image_url = SingleAppClass::getImage( $singleapp_default_image );  
  $this->renderPartial('/index/settings_app',array(
    'modulename'=>$modulename,
    'single_app_keys'=>$single_app_keys,
    'default_image_url'=>$default_image_url,
    'merchant_id'=>$merchant_id
  ));
   ?>
  </div>
  
  <div id="tab_banner" class="tab-pane in pad10">
   <?php
   $this->renderPartial('/index/settings_banner_add',array(
    'modulename'=>$modulename,    
    'merchant_id'=>$merchant_id,
    'banner'=>getOption($merchant_id,'singleapp_banner')
  ));
   ?>
  </div>
    
  
  <div id="tabfacebook" class="tab-pane pad10">
  <?php 
  $this->renderPartial('/index/settings_social',array(
    'modulename'=>$modulename,    
    'merchant_id'=>$merchant_id
  ));
  ?>
  </div>
  
  <div id="tabandroid" class="tab-pane pad10">
  <?php 
  $this->renderPartial('/index/settings_android',array(
    'modulename'=>$modulename,    
    'merchant_id'=>$merchant_id
  ));
  ?>
  </div>
  
  <div id="tabfcm" class="tab-pane pad10">
  <?php 
  $this->renderPartial('/index/settings_fcm',array(
    'modulename'=>$modulename,    
    'merchant_id'=>$merchant_id
  ));
  ?>
  </div>
  
  <div id="pages" class="tab-pane pad10">
  <?php 
  $this->renderPartial('/index/page_list',array(
    'modulename'=>$modulename,    
    'merchant_id'=>$merchant_id
  ));
  ?>
  </div>
  
  

</div> <!--tab-content-->