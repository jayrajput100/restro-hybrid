<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$paymode=Yii::app()->functions->getOption('merchant_mol_mode',$merchant_id);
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
<?php echo CHtml::hiddenField('action','merchantMollieSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo t("Enabled")." ".t("Mollie")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_mol_enabled',
  Yii::app()->functions->getOption('merchant_mol_enabled',$merchant_id)==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Mode")?></label>
  <?php 
  echo CHtml::radioButton('merchant_mol_mode',
  $paymode=="sandbox"?true:false
  ,array(
    'value'=>"sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('merchant_mol_mode',
  $paymode=="production"?true:false
  ,array(
    'value'=>"production",
    'class'=>"filled-in"
  ))
  ?>	
  <?php echo Yii::t("default","live")?> 
</div>


<div class="form-group">
  <label class="control-label"><?php echo t("Locale")?></label>
  <?php 
  echo CHtml::dropDownList('merchant_mol_locale',
  Yii::app()->functions->getOption('merchant_mol_locale',$merchant_id),array(
    'en_US'=>"en_US",
    'de_DE'=>"de_DE",
    'es_ES'=>"es_ES",
    'fr_FR'=>"fr_FR",
    'nl_BE'=>"nl_BE",
    'fr_BE'=>"fr_BE",
    'nl_NL'=>"nl_NL",
  ));
  ?> 
</div>


<h3><?php echo Yii::t("default","Sandbox")?></h3>

<div class="form-group">
  <label class="control-label"><?php echo t("API KEY")?></label>
  <?php 
  echo CHtml::textField('merchant_mollie_apikey_sanbox',
  Yii::app()->functions->getOption('merchant_mollie_apikey_sanbox',$merchant_id)
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>


<h3><?php echo Yii::t("default","Live")?></h3>


<div class="form-group">
  <label class="control-label"><?php echo t("API KEY")?></label>
  <?php 
  echo CHtml::textField('merchant_mollie_apikey_live',
  Yii::app()->functions->getOption('merchant_mollie_apikey_live',$merchant_id)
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