<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$enabled=Yii::app()->functions->getOption('merchant_paysera_enabled',$merchant_id);
$paymode=Yii::app()->functions->getOption('merchant_paysera_mode',$merchant_id);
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
<?php echo CHtml::hiddenField('action','merchantPayseraSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Enabled paysera")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_paysera_enabled',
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
  echo CHtml::radioButton('merchant_paysera_mode',
  $paymode==1?true:false
  ,array(
    'value'=>"1",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('merchant_paysera_mode',
  $paymode==2?true:false
  ,array(
    'value'=>"2",
    'class'=>"filled-in"
  ))
  ?>	
  <?php echo Yii::t("default","live")?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","project id")?></label>
  <?php 
  echo CHtml::textField('merchant_paysera_project_id',
  Yii::app()->functions->getOption('merchant_paysera_project_id',$merchant_id)
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","sign password")?></label>
  <?php 
  echo CHtml::textField('merchant_paysera_password',
  Yii::app()->functions->getOption('merchant_paysera_password',$merchant_id)
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Country")?></label>
  <?php 
  echo CHtml::textField('merchant_paysera_country',
  Yii::app()->functions->getOption('merchant_paysera_country',$merchant_id)
  ,array(
    'class'=>"form-control",
    'placeholder'=>t("eg. LT")
  ))
  ?>
</div>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Language")?></label>
  <?php 
  echo CHtml::textField('merchant_paysera_lang',
  Yii::app()->functions->getOption('merchant_paysera_lang',$merchant_id)
  ,array(
    'class'=>"form-control",
    'placeholder'=>t("default is ENG for english")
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