<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$enabled=Yii::app()->functions->getOption('merchant_payline_enabled',$merchant_id);
$paymode=Yii::app()->functions->getOption('merchant_payline_mode',$merchant_id);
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
<?php echo CHtml::hiddenField('action','merchantPaylineSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Enabled Payline")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_payline_enabled',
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
  echo CHtml::radioButton('merchant_payline_mode',
  $paymode=="Sandbox"?true:false
  ,array(
    'value'=>"Sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('merchant_payline_mode',
  $paymode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"filled-in"
  ))
  ?>	
  <?php echo Yii::t("default","live")?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","API")?></label>
  <?php 
  echo CHtml::textField('merchant_payline_api',
  Yii::app()->functions->getOption('merchant_payline_api',$merchant_id)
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