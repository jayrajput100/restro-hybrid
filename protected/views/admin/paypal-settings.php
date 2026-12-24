<?php
  $enabled_paypal=Yii::app()->functions->getOptionAdmin('admin_enabled_paypal');
  $paypal_mode=Yii::app()->functions->getOptionAdmin('admin_paypal_mode');
  ?>
<div id="error-message-wrapper"></div>
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','saveAdminPaypalSettings')?> 
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Setting</h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <?php 
            echo CHtml::checkBox('admin_enabled_paypal',
              Yii::app()->functions->getOptionAdmin('admin_enabled_paypal')=="yes"?true:false
              ,array(
                'value'=>"yes",
                'class'=>"filled-in"
              ))
              ?>
          <label for="admin_enabled_paypal"><?php echo Yii::t("default","Disabled Paypal")?>?</label>
        </div>
        <div class="form-group"> <?php echo Yii::t("default","Mode")?>
          <label class="custom-control custom-radio">
          <?php 
            echo CHtml::radioButton('admin_paypal_mode',
             $paypal_mode=="sandbox"?true:false
             ,array(
              'value'=>"Sandbox",
              'class'=>"custom-control-input"
            ))
            ?>
          <span class="custom-control-label"><?php echo Yii::t("default","Sandbox")?></span></label>
          <label class="custom-control custom-radio">
          <?php 
            echo CHtml::radioButton('admin_paypal_mode',
              $paypal_mode=="live"?true:false
              ,array(
                'value'=>"live",
                'class'=>"custom-control-input"
              ))
              ?>
          <span class="custom-control-label"> <?php echo Yii::t("default","live")?></span></label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Card Fee")?></label>
          <?php 
            echo CHtml::textField('admin_paypal_fee',
              Yii::app()->functions->getOptionAdmin('admin_paypal_fee')
              ,array(
                'class'=>"form-control numeric_only"
              ))
              ?>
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
          <label class="control-label"><?php echo Yii::t("default","Paypal User")?></label>
          <?php 
            echo CHtml::textField('admin_sanbox_paypal_user',
              Yii::app()->functions->getOptionAdmin('admin_sanbox_paypal_user')
              ,array(
                'class'=>"form-control alphanumeric_only"
              ))
              ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Paypal Password")?></label>
          <?php 
            echo CHtml::textField('admin_sanbox_paypal_pass',
              Yii::app()->functions->getOptionAdmin('admin_sanbox_paypal_pass')
              ,array(
                'class'=>"form-control"
              ))
              ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Paypal Signature")?></label>
          <?php 
            echo CHtml::textField('admin_sanbox_paypal_signature',
              Yii::app()->functions->getOptionAdmin('admin_sanbox_paypal_signature')
              ,array(
                'class'=>"form-control"
              ))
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
          <label class="control-label"><?php echo Yii::t("default","Paypal User")?></label>
          <?php 
            echo CHtml::textField('admin_live_paypal_user',
              Yii::app()->functions->getOptionAdmin('admin_live_paypal_user')
              ,array(
                'class'=>"form-control alphanumeric_only"
              ))
              ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Paypal Password")?></label>
          <?php 
            echo CHtml::textField('admin_live_paypal_pass',
              Yii::app()->functions->getOptionAdmin('admin_live_paypal_pass')
              ,array(
                'class'=>"form-control"
              ))
              ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Paypal Signature")?></label>
          <?php 
            echo CHtml::textField('admin_live_paypal_signature',
              Yii::app()->functions->getOptionAdmin('admin_live_paypal_signature')
              ,array(
                'class'=>"form-control"
              ))
              ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Mobile Paypal payment Settings")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Client ID")?></label>
          <?php 
            echo CHtml::textField('adm_paypal_mobile_clientid',
              getOptionA('adm_paypal_mobile_clientid')
              ,array(
                'class'=>"form-control"
              ))
              ?>
        </div>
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
<script type="text/javascript">
  document.getElementById('admin_paypal_fee').onkeypress = function (e) 
  {
    if (e.keyCode === 46 && this.value.split('.').length > 1) 
    {
      return false;
    }
  }
</script>