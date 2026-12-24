<?php
$paymode=Yii::app()->functions->getOptionAdmin('admin_mol_mode');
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
<?php echo CHtml::hiddenField('action','adminMollieSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo t("Enabled")." ".t("Mollie")?>?</label>
  <?php 
  echo CHtml::checkBox('admin_mol_enabled',
  getOptionA('admin_mol_enabled')==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Mode")?></label>
  <?php 
  echo CHtml::radioButton('admin_mol_mode',
  $paymode=="sandbox"?true:false
  ,array(
    'value'=>"sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('admin_mol_mode',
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
  echo CHtml::dropDownList('admin_mol_locale',getOptionA('admin_mol_locale'),array(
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
  echo CHtml::textField('admin_mollie_apikey_sanbox',
  Yii::app()->functions->getOptionAdmin('admin_mollie_apikey_sanbox')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>


<h3><?php echo Yii::t("default","Live")?></h3>


<div class="form-group">
  <label class="control-label"><?php echo t("API KEY")?></label>
  <?php 
  echo CHtml::textField('admin_mollie_apikey_live',
  Yii::app()->functions->getOptionAdmin('admin_mollie_apikey_live')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>


<div class="form-group">
  <label class="control-label"><?php echo t("WEBHOOK URL")?></label>
  <?php 
  echo websiteUrl()."/molliewebhook/"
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