<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$enabled=Yii::app()->functions->getOption('merchant_bankdeposit_enabled',$merchant_id);
$deposit_instructions=Yii::app()->functions->getOption('merchant_deposit_instructions',$merchant_id);
if (empty($deposit_instructions)){
	$deposit_instructions=EmailTPL::bankDepositTPL();
}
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
<?php echo CHtml::hiddenField('action','merchantBankDeposit')?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Enabled Offline Bank Deposit")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_bankdeposit_enabled',
  $enabled=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group" style="display:none;">
  <label class="control-label"><?php echo Yii::t("default","Email Sender")?></label>
  <?php   
  echo CHtml::textField('merchant_deposit_sender',
  Yii::app()->functions->getOption('merchant_deposit_sender',$merchant_id),array(
  'class'=>'form-control'
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Subject")?></label>
  <?php   
  echo CHtml::textField('merchant_deposit_subject',
  Yii::app()->functions->getOption('merchant_deposit_subject',$merchant_id),array(
  'class'=>'form-control','placeholder'=>t("Bank Deposit instructions")
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Bank Deposit instructions")?></label>
  <?php 
  echo CHtml::textArea('merchant_deposit_instructions',$deposit_instructions,array(
    'class'=>'summernote'
  ));
  ?>
</div>

<p><?php echo Yii::t("default",'Available Tags')?>:</p>
<p class="text-muted">{amount}<br/>
{verify-payment-link}</p>

<hr>
<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
                                                    </div>
                                            </div>
                                    </div>

</form>