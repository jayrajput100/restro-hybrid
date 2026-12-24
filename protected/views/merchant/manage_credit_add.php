
<div class="row button-group" >
 <div class="col-lg-12 col-xlg-6 m-b-10">
  <a href="<?php echo Yii::app()->createUrl('/merchant/manage_credit_cards',array('do'=>"add"))?>" class="btn btn-info waves-effect waves-light"><i class="fa fa-plus"></i> <?php echo Yii::t("default","Add New")?></a>
  <a href="<?php echo Yii::app()->createUrl('/merchant/manage_credit_cards')?>" class="btn btn-info waves-effect waves-light"><i class="fa fa-list"></i> <?php echo Yii::t("default","List")?></a>
</div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
       <h4 class="m-b-0 text-white">Add - <?php echo !empty($this->crumbsTitle)?$this->crumbsTitle:'&nbsp;';?></h4>
     </div>
     <div class="card-body">
      <form class="uk-form uk-form-horizontal forms" id="forms">
        <?php 
        echo CHtml::hiddenField('action','AddUpdateMerchantCC');
        if(isset($data['mt_id']))
        {
         echo CHtml::hiddenField('id',isset($data['mt_id'])?$data['mt_id']:"");
       }
       ?>


       <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Card name")?></label>
        <?php
        echo CHtml::textField('card_name',
          isset($data['card_name'])?$data['card_name']:''
          ,array(
           'class'=>'form-control character_only',
           'data-validation'=>"required"  
         ));
         ?>
       </div>

       <div class="form-group">
        <label class="control-label"><?php echo t("Credit Card Number")?></label>
        <?php  
        $decryp_card = isset($data['credit_card_number'])?$data['credit_card_number']:'';
        if(isset($data['encrypted_card'])){
         try {
          $decryp_card = CreditCardWrapper::decryptCard($data['encrypted_card']);
        } catch (Exception $e) {
          $decryp_card = Yii::t("default","Caught exception: [error]",array(
            '[error]'=>$e->getMessage()
          ));
        }
      }

      echo CHtml::textField('credit_card_number',
        $decryp_card
        ,array(
         'class'=>'form-control numeric_only',
         'data-validation'=>"required" ,
         'maxlength'=>16
       ));
       ?>
     </div>

     <div class="form-group">                
      <label class="control-label"><?php echo t("Exp. month")?></label>
      <?php echo CHtml::dropDownList('expiration_month',
        isset($data['expiration_month'])?$data['expiration_month']:''
        ,
        Yii::app()->functions->ccExpirationMonth()
        ,array(
         'class'=>'form-control',   
         'data-validation'=>"required"  
       ))?>
     </div>       


     <div class="form-group">                
      <label class="control-label"><?php echo t("Exp. year")?></label>
      <?php echo CHtml::dropDownList('expiration_yr',
        isset($data['expiration_yr'])?$data['expiration_yr']:''
        ,
        Yii::app()->functions->ccExpirationYear()
        ,array(
         'class'=>'form-control',   
         'data-validation'=>"required"  
       ))?>
     </div>    

     <div class="form-group">     
      <label class="control-label"><?php echo t("CVV")?></label>            
      <?php echo CHtml::textField('cvv',
        isset($data['cvv'])?$data['cvv']:''
        ,array(
         'class'=>'form-control numeric_only',     
         'data-validation'=>"required",
         'maxlength'=>4
       ))?>
     </div>             

     <div class="form-group">                     
      <label class="control-label"><?php echo t("Billing Address")?></label>            
      <?php echo CHtml::textField('billing_address',
        isset($data['billing_address'])?$data['billing_address']:''
        ,array(
         'class'=>'form-control',          
         'data-validation'=>"required"  
       ))?>
     </div>            
     <hr>
     <div class="form-group">
      <label class="control-label"></label>
      <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info">
    </div>

  </form>
</div>
</div>
</div>
</div>
<script type="text/javascript">
document.getElementById('credit_card_number').onkeypress = function (e) 
{
  var str=document.getElementById('credit_card_number').value;

  //for numeric and dot value only
  if((e.keyCode < 48) || (e.keyCode > 57))
  {
    e.preventDefault();      
    return false;
  }

  // CARD NUMBER LENGTH
  if (str.length> 12)
  { 
    e.preventDefault();      
    return false;
  }
}
</script>