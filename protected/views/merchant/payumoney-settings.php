<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$enabled=Yii::app()->functions->getOption('merchant_payu_enabled',$merchant_id);
$paymode=Yii::app()->functions->getOption('merchant_payu_mode',$merchant_id);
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
<?php echo CHtml::hiddenField('action','merchantPayUMoney')?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Enabled PayUMoney")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_payu_enabled',
  $enabled=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Mode")?></label>
  <?php 
  echo CHtml::radioButton('merchant_payu_mode',
  $paymode=="Sandbox"?true:false
  ,array(
    'value'=>"Sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('merchant_payu_mode',
  $paymode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"filled-in"
  ))
  ?>	
  <?php echo Yii::t("default","live")?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Merchant Key")?></label>
  <?php 
  echo CHtml::textField('merchant_payu_key',
  Yii::app()->functions->getOption('merchant_payu_key',$merchant_id)
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","SALT")?></label>
  <?php 
  echo CHtml::textField('merchant_payu_salt',
  Yii::app()->functions->getOption('merchant_payu_salt',$merchant_id)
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