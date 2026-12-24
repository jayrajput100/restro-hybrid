<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$paymode=getOption($merchant_id,'merchant_rzr_mode');
?>

<div id="error-message-wrapper"></div>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','merchantRazorSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo t("Enabled")." ".t("Razorpay")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_rzr_enabled',
  getOption($merchant_id,'merchant_rzr_enabled')==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Mode")?></label>
  <?php 
  echo CHtml::radioButton('merchant_rzr_mode',
  $paymode=="sandbox"?true:false
  ,array(
    'value'=>"sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('merchant_rzr_mode',
  $paymode=="production"?true:false
  ,array(
    'value'=>"production",
    'class'=>"filled-in"
  ))
  ?>	
  <?php echo Yii::t("default","live")?> 
</div>

<h3><?php echo Yii::t("default","Sandbox")?></h3>

<div class="form-group">
  <label class="control-label"><?php echo t("Key ID")?></label>
  <?php 
  echo CHtml::textField('merchant_razor_key_id_sanbox',
  getOption($merchant_id,'merchant_razor_key_id_sanbox')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Key Secret")?></label>
  <?php 
  echo CHtml::textField('merchant_razor_secret_key_sanbox',
  getOption($merchant_id,'merchant_razor_secret_key_sanbox')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>



<h3><?php echo Yii::t("default","Live")?></h3>


<div class="form-group">
  <label class="control-label"><?php echo t("Key ID")?></label>
  <?php 
  echo CHtml::textField('merchant_razor_key_id_live',
  getOption($merchant_id,'merchant_razor_key_id_live')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Key Secret")?></label>
  <?php 
  echo CHtml::textField('merchant_razor_secret_key_live',
  getOption($merchant_id,'merchant_razor_secret_key_live')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<hr>
<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
                                                    </div>
                                            </div>
                                    </div>

</form>