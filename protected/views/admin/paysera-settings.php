<?php
$enabled=Yii::app()->functions->getOptionAdmin('admin_paysera_enabled');
$paymode=Yii::app()->functions->getOptionAdmin('admin_paysera_mode');
?>

<div id="error-message-wrapper"></div>


                   
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','adminPayseraSettings')?>
 <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Settings</h4>
                            </div>
                            <div class="card-body">
<div class="form-group">
  
  <?php 
  echo CHtml::checkBox('admin_paysera_enabled',
  $enabled=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?><label for="admin_paysera_enabled"><?php echo Yii::t("default","Enabled paysera")?>?</label> 
</div>


<div class="form-group"> <?php echo Yii::t("default","Mode")?>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_paysera_mode',
  $paymode==1?true:false
  ,array(
     'value'=>"1",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Sandbox")?></span></label>
          <label class="custom-control custom-radio">
            <?php 
  echo CHtml::radioButton('admin_paysera_mode',
  $paymode==2?true:false
  ,array(
    'value'=>"2",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"> <?php echo Yii::t("default","live")?></span></label>
        </div>




<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","project id")?></label>
  <?php 
  echo CHtml::textField('admin_paysera_project_id',
  Yii::app()->functions->getOptionAdmin('admin_paysera_project_id')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","sign password")?></label>
  <?php 
  echo CHtml::textField('admin_paysera_password',
  Yii::app()->functions->getOptionAdmin('admin_paysera_password')
  ,array(
    'class'=>"form-control"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Country")?></label>
  <?php 
  echo CHtml::textField('admin_paysera_country',
  Yii::app()->functions->getOptionAdmin('admin_paysera_country')
  ,array(
    'class'=>"form-control",
    'placeholder'=>t("eg. LT")
  ))
  ?>
</div>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Language")?></label>
  <?php 
  echo CHtml::textField('admin_paysera_lang',
  Yii::app()->functions->getOptionAdmin('admin_paysera_lang')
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
                                      </div>
                                            </div>
                                    </div>

</form>