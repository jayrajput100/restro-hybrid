<?php
$enabled=Yii::app()->functions->getOptionAdmin('admin_enabled_autho');
$mode=Yii::app()->functions->getOptionAdmin('admin_mode_autho');
?>

<div id="error-message-wrapper"></div>


<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','saveAdminAuthorizeSettings')?>
  <div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Settings</h4>
</div>
<div class="card-body">
  <div class="form-group">
    
    <?php 
  echo CHtml::checkBox('admin_enabled_autho',
  $enabled=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?><label for="admin_enabled_autho"><?php echo Yii::t("default","Enabled")?>?</label>
  </div>
  <div class="form-group"> <?php echo Yii::t("default","Mode")?>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_mode_autho',
  $mode=="sandbox"?true:false
  ,array(
    'value'=>"sandbox",
    'class'=>"filled-in"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Sandbox")?></span></label>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_mode_autho',
  $mode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"filled-in"
  ))
  ?>
            <span class="custom-control-label"> <?php echo Yii::t("default","live")?></span></label>
        </div>
  
  
  
  
  
  
  
  
  
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","API Login ID")?></label>
    <?php 
  echo CHtml::textField('admin_autho_api_id',
  Yii::app()->functions->getOptionAdmin('admin_autho_api_id')
  ,array(
    'class'=>"form-control"
  ))
  ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Transaction Key")?></label>
    <?php 
  echo CHtml::textField('admin_autho_key',
  Yii::app()->functions->getOptionAdmin('admin_autho_key')
  ,array(
    'class'=>"form-control"
  ))
  ?>
  </div>

  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
   </div>
    </div>
  </div>
</form>
