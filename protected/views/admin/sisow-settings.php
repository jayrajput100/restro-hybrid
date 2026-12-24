<?php
$enabled=Yii::app()->functions->getOptionAdmin('admin_sisow_enabled');
$paymode=Yii::app()->functions->getOptionAdmin('admin_sisow_mode');
?>

<div id="error-message-wrapper"></div>


                   
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','adminSisowSettings')?>
 <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Sisow Setting</h4>
                            </div>
                            <div class="card-body">
<div class="form-group">
  
  <?php 
  echo CHtml::checkBox('admin_sisow_enabled',
  $enabled=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?> <label for="admin_sisow_enabled"><?php echo Yii::t("default","Enabled Sisow")?>?</label>
</div>

<div class="form-group"> <?php echo Yii::t("default","Mode")?>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_sisow_mode',
   $paymode=="Sandbox"?true:false
  ,array(
    'value'=>"Sandbox",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Sandbox")?></span></label>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_sisow_mode',
  $paymode=="live"?true:false
  ,array(
    'value'=>"live",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"> <?php echo Yii::t("default","live")?></span></label>
        </div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Merchant ID")?></label>
  <?php 
  echo CHtml::textField('admin_sanbox_sisow_secret_key',
  Yii::app()->functions->getOptionAdmin('admin_sanbox_sisow_secret_key')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Merchant Key")?></label>
  <?php 
  echo CHtml::textField('admin_sandbox_sisow_pub_key',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_sisow_pub_key')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Shop ID")?></label>
  <?php 
  echo CHtml::textField('admin_sandbox_sisow_shopid',
  Yii::app()->functions->getOptionAdmin('admin_sandbox_sisow_shopid')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>




<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
                                                    </div>
                                            </div>
                                    </div>
 </div>
  </div>
  </div>
</form>