
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/smsBroadcast/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/smsBroadcast" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
</div>
</div>
<?php 
$merchant_id=Yii::app()->functions->getMerchantID();
$total_customer=Yii::app()->functions->getAllCustomerCount();
$total_customer_by_merchant=Yii::app()->functions->getAllClientsByMerchant($merchant_id);
?>

<form class="uk-form uk-form-horizontal forms" id="frm-smsbroadcast">
<?php echo CHtml::hiddenField('action','SMSCreateBroadcast')?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/smsBroadcast/")?>
<?php
echo CHtml::hiddenField('total_customer',$total_customer);
echo CHtml::hiddenField('total_customer_by_merchant',$total_customer_by_merchant);
?>


<div class="row">
   <div class="col-lg-12">
      <div class="card card-outline-info">
         <div class="card-header">
            <h4 class="m-b-0 text-white">SMS BroadCast</h4>
         </div>
         <div class="card-body">
          <div class="form-body">
            <h3 class="card-title"><?php echo Yii::t("default","Send SMS Offers to customer by sending Bulk SMS")?></h3>
            <hr>
            <div class="row p-t-20">
                <div class="col-md-12">
                   <div class="form-group">
                      <input type="radio" name="send_to" id="send_to" value="1" class="with-gap"  >
                      <label for="send_to"><?php echo Yii::t("default","Send to All Customer")?></label>
                      <p class="text-muted"><small>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo Yii::t("default","This options will send SMS to all available clients on the database");?></small></p>
                   </div>
                </div>
                <div class="col-md-12">
                   <div class="form-group">
                      <input type="radio" name="send_to" id="buy_product_customer" value="2" class="with-gap"  >
                      <label for="buy_product_customer"><?php echo Yii::t("default","Send to Customer Who already buy your products")?></label>
                      <p class="text-muted"><small>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo Yii::t("default","This options will send SMS to all customer who already purchase your product.");?></small></p>
                   </div>
                </div>
                <div class="col-md-12">
                   <div class="form-group">
                      <input type="radio" name="send_to" id="send_specific_customer" value="2" class="with-gap"  >
                      <label for="send_specific_customer"><?php echo Yii::t("default","Send to specific mobile numbers")?></label>
                      <p class="text-muted"><small>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo Yii::t("default","This options will send SMS to specific mobile number Mobile number must be separated by comma");?></small></p>
                   </div>
                </div>


                <div class="col-md-12">
                   <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","SMS Message")?></label>
                      <?php  echo CHtml::textArea('sms_alert_message','',
                         array('class'=>"form-control",/*'style'=>"height:150px",*/"data-validation"=>"required"))?>
                      <p class="text-muted"><small>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo Yii::t("default","SMS ")?> [ 160 <?php echo Yii::t("default","Characters Left")?> ]  </small></p>
                   </div>
                </div>
            </div>
          </div>
          <div class="form-actions">
             <input type="submit" value="<?php echo Yii::t("default","Send SMS")?>" class="btn btn-info">
          </div>
         </div>
      </div>
   </div>
</div>
</form>


<!-- 
<h2><?php echo Yii::t("default","Send SMS Offers to customer by sending Bulk SMS")?></h2>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Send to All Customer")?></label>
  <?php 
  echo CHtml::radioButton('send_to',
  true  
  ,array('value'=>1,'class'=>"icheck send_to"))
  ?>
</div>
<p class="text-muted">
<?php echo Yii::t("default","This options will send SMS to all available clients on the database");?>
</p>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Send to Customer Who already buy your products")?></label>
  <?php echo CHtml::radioButton('send_to',false,array('value'=>2,'class'=>"icheck send_to"))?>
</div>
<p class="text-muted"><?php echo Yii::t("default","This options will send SMS to all customer who already purchase your product.")?></p>




<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Send to specific mobile numbers")?></label>
  <?php 
  echo CHtml::radioButton('send_to',
  false
  ,array('value'=>3,'class'=>"icheck send_to"))
  ?>
</div>

<div class="form-group custom_wrap_mobile" style="display:none;">
<p style="margin:0;" class="text-muted"><?php echo Yii::t("default","This options will send SMS to specific mobile number")?></p>
<p  style="margin:0;" class="text-muted"><?php echo Yii::t("default","Mobile number must be separated by comma")?></p>

  <label class="control-label"><?php echo Yii::t("default","List of mobile number")?></label>
  <?php 
  echo CHtml::textArea('list_mobile_number','',array(
    'class'=>"form-control",
    'style'=>"height:150px",
    //"data-validation"=>"required"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","SMS Message")?></label>
  <?php echo CHtml::textArea('sms_alert_message','',array('class'=>"form-control",'style'=>"height:150px","data-validation"=>"required"))?>
</div>
<p style="text-indent:200px;"><?php echo Yii::t("default","SMS")?> (<span id="maxlength">160</span> <?php echo Yii::t("default","characters left")?>)</p>


<div class="form-group">
<label class="control-label"></label>
<input type="submit" value="<?php echo Yii::t("default","Send SMS")?>" class="btn btn-info">
</div>

</form> -->