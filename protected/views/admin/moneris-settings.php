<?php
$paymode=Yii::app()->functions->getOptionAdmin('admin_moneris_mode');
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
<?php echo CHtml::hiddenField('action','adminMonerisSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo t("Enabled")." ".t("moneris")?>?</label>
  <?php 
  echo CHtml::checkBox('admin_moneris_enabled',
  getOptionA('admin_moneris_enabled')==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Mode")?></label>
  <?php 
  echo CHtml::radioButton('admin_moneris_mode',
  $paymode=="sandbox"?true:false
  ,array(
    'value'=>"sandbox",
    'class'=>"filled-in"
  ))
  ?>
  <?php echo Yii::t("default","Sandbox")?>
  <?php 
  echo CHtml::radioButton('admin_moneris_mode',
  $paymode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"filled-in"
  ))
  ?>	
  <?php echo Yii::t("default","live")?> 
</div>



<h3><?php echo Yii::t("default","Connection Settings")?></h3>

<div class="form-group">
  <label class="control-label"><?php echo t("Store ID")?></label>
  <?php 
  echo CHtml::textField('admin_moneris_storeid',
  Yii::app()->functions->getOptionAdmin('admin_moneris_storeid')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("API Token")?></label>
  <?php 
  echo CHtml::textField('admin_moneris_token',
  Yii::app()->functions->getOptionAdmin('admin_moneris_token')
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