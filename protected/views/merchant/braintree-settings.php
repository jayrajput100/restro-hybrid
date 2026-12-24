<?php
$merchant_id=Yii::app()->functions->getMerchantID();

$paymode=getOption($merchant_id,'merchant_btr_mode');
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
<?php echo CHtml::hiddenField('action','merchantBrainTreeSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Enabled Braintree")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_btr_enabled',
  //getOptionA('merchant_btr_enabled')==2?true:false
  getOption($merchant_id,"merchant_btr_enabled")==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Mode")?></label>
  <?php 
  echo CHtml::radioButton('merchant_btr_mode',
  $paymode=="sandbox"?true:false
  ,array(
    'value'=>"sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('merchant_btr_mode',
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
  <label class="control-label"><?php echo t("Merchant ID")?></label>
  <?php 
  echo CHtml::textField('mt_sanbox_brain_mtid',
  getOption($merchant_id,'mt_sanbox_brain_mtid')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Public Key")?></label>
  <?php 
  echo CHtml::textField('mt_sanbox_brain_publickey',
  getOption($merchant_id,'mt_sanbox_brain_publickey')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Private Key")?></label>
  <?php 
  echo CHtml::textField('mt_sanbox_brain_privateckey',
  getOption($merchant_id,'mt_sanbox_brain_privateckey')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>


<h3><?php echo Yii::t("default","Live")?></h3>


<div class="form-group">
  <label class="control-label"><?php echo t("Merchant ID")?></label>
  <?php 
  echo CHtml::textField('mt_live_brain_mtid',
  getOption($merchant_id,'mt_live_brain_mtid')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Public Key")?></label>
  <?php 
  echo CHtml::textField('mt_live_brain_publickey',
  getOption($merchant_id,'mt_live_brain_publickey')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Private Key")?></label>
  <?php 
  echo CHtml::textField('mt_live_brain_privateckey',
  getOption($merchant_id,'mt_live_brain_privateckey')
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