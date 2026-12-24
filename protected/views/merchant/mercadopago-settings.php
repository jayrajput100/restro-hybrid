<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$enabled=Yii::app()->functions->getOption('merchant_mercado_enabled',$merchant_id);
$paymode=Yii::app()->functions->getOption('merchant_mercado_mode',$merchant_id);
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
<?php echo CHtml::hiddenField('action','merchantMercadoSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Enabled Mercadopago")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_mercado_enabled',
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
  echo CHtml::radioButton('merchant_mercado_mode',
  $paymode=="Sandbox"?true:false
  ,array(
    'value'=>"Sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('merchant_mercado_mode',
  $paymode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"filled-in"
  ))
  ?>	
  <?php echo Yii::t("default","live")?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Client ID")?></label>
  <?php 
  echo CHtml::textField('merchant_mercado_id',
  Yii::app()->functions->getOption('merchant_mercado_id',$merchant_id)
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Client Secret")?></label>
  <?php 
  echo CHtml::textField('merchant_mercado_key',
  Yii::app()->functions->getOption('merchant_mercado_key',$merchant_id)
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