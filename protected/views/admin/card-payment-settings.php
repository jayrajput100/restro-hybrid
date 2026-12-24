<div id="error-message-wrapper"></div>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','cardPaymentSettings')?>
  
<div class="form-group">
  
  <?php 
  echo CHtml::checkBox('admin_enabled_card',
  Yii::app()->functions->getOptionAdmin('admin_enabled_card')=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ));      
  ?> <label for="admin_enabled_card"><?php echo Yii::t("default","Disabled Card Payment")?>?</label>
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Encryption Key")?>?</label>
  <?php 
  echo CHtml::textField('offline_cc_encryption_key',
  getOptionA('offline_cc_encryption_key'),array(
   'class'=>'form-control'
  ));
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