<?php
$enabled_paypal=Yii::app()->functions->getOptionAdmin('admin_enabled_epaybg');
$paypal_mode=Yii::app()->functions->getOptionAdmin('admin_mode_epaybg');
?>

<div id="error-message-wrapper"></div>
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','saveAdminEpaybgSettings')?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Settings</h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
  echo CHtml::checkBox('admin_enabled_epaybg',
  $enabled_paypal=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?><label for="admin_enabled_epaybg"><?php echo Yii::t("default","Enabled")?>?</label>
        </div>
        
        <div class="form-group"> <?php echo Yii::t("default","Mode")?>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_mode_epaybg',
   $paypal_mode=="sandbox"?true:false
  ,array(
    'value'=>"Sandbox",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Sandbox")?></span></label>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_mode_epaybg',
  $paypal_mode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"> <?php echo Yii::t("default","live")?></span></label>
        </div>
        
        
        
        
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Sandbox")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","MIN")?></label>
          <?php 
  echo CHtml::textField('admin_sandbox_epaybg_min',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_epaybg_min')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Secret")?></label>
          <?php 
  echo CHtml::textField('admin_sandbox_epaybg_secret',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_epaybg_secret')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Payment Request")?></label>
          <?php   
  echo CHtml::dropDownList('admin_sandbox_epaybg_request',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_epaybg_request')
  ,Yii::app()->functions->epayBgPaymentRequestType(),array(
		'class'=>'form-control',
		
		));
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Language")?></label>
          <?php   
  echo CHtml::dropDownList('admin_sandbox_epaybg_lang',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_epaybg_lang')
  ,Yii::app()->functions->epayBgPaymentLanguahe(),array(
		'class'=>'form-control',
		
		));
  ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Live")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","MIN")?></label>
          <?php 
  echo CHtml::textField('admin_live_epaybg_min',
  Yii::app()->functions->getOptionAdmin('admin_live_epaybg_min')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Secret")?></label>
          <?php 
  echo CHtml::textField('admin_live_epaybg_secret',
  Yii::app()->functions->getOptionAdmin('admin_live_epaybg_secret')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Payment Request")?></label>
          <?php   
  echo CHtml::dropDownList('admin_live_epaybg_request',
  Yii::app()->functions->getOptionAdmin('admin_live_epaybg_request')
  ,Yii::app()->functions->epayBgPaymentRequestType(),array(
		'class'=>'form-control',
		
		));
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Language")?></label>
          <?php   
  echo CHtml::dropDownList('admin_live_epaybg_lang',
  Yii::app()->functions->getOptionAdmin('admin_live_epaybg_lang')
  ,Yii::app()->functions->epayBgPaymentLanguahe(),array(
		'class'=>'form-control',
		
		));
  ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","URL for receiving notifications")?></h4>
      </div>
      <div class="card-body">
        <p class="uk-text-danger"><?php echo websiteUrl()?>/store/epaybg/mode/receiver/</p>
        <p><?php echo t("Set this link as Notification for WEB payments in your Epaybg account")?></p>
      </div>
    </div>
  </div>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
