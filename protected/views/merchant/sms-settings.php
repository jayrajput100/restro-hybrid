<?php 
$merchant_id=Yii::app()->functions->getMerchantID();
$sms_enabled_alert=Yii::app()->functions->getOption("sms_enabled_alert",$merchant_id);
$sms_notify_number=Yii::app()->functions->getOption("sms_notify_number",$merchant_id);
$sms_alert_message=Yii::app()->functions->getOption("sms_alert_message",$merchant_id);
$sms_alert_customer=Yii::app()->functions->getOption("sms_alert_customer",$merchant_id);
$merchant_info=Yii::app()->functions->getMerchantInfo();
?>
<?php echo CHtml::hiddenField('country_code',$merchant_info[0]->country_code)?>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','SMSAlertSettings')?>


<!--<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Enabled SMS alert")?>?</label>
  <?php 
  /*echo CHtml::checkBox('sms_enabled_alert',
  $sms_enabled_alert==1?true:false
  ,array('value'=>1,'class'=>"filled-in"))*/
  ?>
</div>-->

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Notify Mobile Number")?></label>
  <?php 
  echo CHtml::textField('sms_notify_number',$sms_notify_number,array(
    'class'=>"form-control "
  ));
  //mobile_inputs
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