<?php
$enabled=Yii::app()->functions->getOptionAdmin('admin_stripe_enabled');
$paymode=Yii::app()->functions->getOptionAdmin('admin_stripe_mode');
?>

<div id="error-message-wrapper"></div>
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','adminStripeSettings')?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Stripe Setting</h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <?php 
  echo CHtml::checkBox('admin_stripe_enabled',
  $enabled=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?>
          <label for="admin_stripe_enabled"><?php echo Yii::t("default","Enabled Stripe")?>?</label>
        </div>
        <div class="form-group"> <?php echo Yii::t("default","Mode")?>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_stripe_mode',
   $paymode=="Sandbox"?true:false
  ,array(
    'value'=>"Sandbox",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Sandbox")?></span></label>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_stripe_mode',
  $paymode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"> <?php echo Yii::t("default","live")?></span></label>
        </div>
        
        <div class="form-group">
  <label class="custom-control"><?php echo t("Card fee")?></label>
  <?php 
  echo CHtml::textField('admin_stripe_card_fee',
  Yii::app()->functions->getOptionAdmin('admin_stripe_card_fee')
  ,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
</div>
        
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Sandbox")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Test Secret key")?></label>
          <?php 
  echo CHtml::textField('admin_sanbox_stripe_secret_key',
  Yii::app()->functions->getOptionAdmin('admin_sanbox_stripe_secret_key')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Test Publishable Key")?></label>
          <?php 
  echo CHtml::textField('admin_sandbox_stripe_pub_key',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_stripe_pub_key')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
         <div class="form-group">
  <label class="control-label"><?php echo t("Webhooks Signing secret")?></label>
  <?php 
  echo CHtml::textField('admin_sandbox_stripe_webhooks',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_stripe_webhooks')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>
        
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Live")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Live Secret key")?></label>
          <?php 
  echo CHtml::textField('admin_live_stripe_secret_key',
  Yii::app()->functions->getOptionAdmin('admin_live_stripe_secret_key')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Live Publishable Key")?></label>
          <?php 
  echo CHtml::textField('admin_live_stripe_pub_key',
  Yii::app()->functions->getOptionAdmin('admin_live_stripe_pub_key')
  ,array(
    'class'=>"form-control"
  ))
  ?>
        </div>
         <div class="form-group">
  <label class="control-label"><?php echo t("Webhooks Signing secret")?></label>
  <?php 
  echo CHtml::textField('admin_live_stripe_webhooks',
  Yii::app()->functions->getOptionAdmin('admin_live_stripe_webhooks')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>
      </div>
    </div>
  </div>
  <h3><?php echo t("Webhooks endpoint")?></h3>
<p>
<?php echo Yii::t("default","Your webhook endpoint URL for stripe is [url] and add the event <b>checkout.session.completed</b>",array(
 '[url]'=>"<b>".websiteUrl()."/stripe/webhooks</b>"
))?>
</p>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
<script type="text/javascript">
  document.getElementById('admin_stripe_card_fee').onkeypress = function (e) 
  {
    if (e.keyCode === 46 && this.value.split('.').length > 1) 
    {
      return false;
    }
  }
</script>