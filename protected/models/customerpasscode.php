<!--<link href="/restro_hybrid/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet" />
<link href="/restro_hybrid/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet" />
<link href="/restro_hybrid/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet" />
<link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css" rel="stylesheet">
<link href="/restro_hybrid/assets/css/store.css?ver=1.0" rel="stylesheet" />-->

<div class="pop-wrap">
    <div class="customer-item-wrap">
     <h3 class="left"><?php echo Yii::t("default","PassCode")?></h3>
     <!--<a class="right fc-close" href="javascript:;"><i class="fa fa-times"></i></a>-->
     <div class="clear"></div>
     <title>PassCode</title>
 </div>
 </div> 
 <?php 
 $data['contact_no']=$this->data['contact_no'];
 ?>

<form class="frm-customerpasscode" id="frm-customerpasscode" method="POST" onsubmit="return false;">
 <?php echo CHtml::hiddenField('action','customerPassCode')?> 
  <?php echo CHtml::hiddenField('passcode',$this->data['passcode'])?> 
    <?php echo CHtml::hiddenField('contact_no',$data['contact_no'])?> 
 <div class="view-receipt-pop">
 <div class="receipt-main-wrap">
 <a href="javascript:;" class="close-receipt"><i class="fa fa-times"></i></a>			   
	<div class="receipt-wrap order-list-wrap" style="width: 400px;
    min-height: 150px;
    padding: 10px 20px;
    background: #FFFFFF;
    font-size: 13px;
    font-family: 'PT Sans', sans-serif;">
 <div class="input-block" style="background: #F2F2F2;
    color: #000;
    margin-bottom: 3px;
    margin-top: 3px;
    padding: 1px 5px;
    font-size: 14px;
    text-transform: capitalize;">
   <div class="label" style="background: #F2F2F2;
    color: #000;
    margin-bottom: 3px;
    margin-top: 3px;
    padding: 1px 5px;
    font-size: 14px;
    text-transform: capitalize;"><?php echo Yii::t("default","PassCode")?></div>
   <div class="value">
  <?php 
  echo CHtml::passwordField('passcode',
  isset($data['passcode'])?$data['passcode']:""
  ,array('class'=>"uk-form-width-medium",
         'type'=>"password"  ))
  ?>
  </div>
  <div class="clear"></div>
  <div class="value">
   <a href="javascript:;" id="forget_passcode" class="mt-fp-link" rel="<?php echo $this->data['contact_no']; ?>">Forget Passcode ?</a>
  </div>
</div>
<br />

  </div> <!--action-wrap-->
  </div>  

 <!--modal-body--> 
 
   <div class="action-wrap" style="margin-top: 10px;
    padding: 4px 10px;
    background: #1F3A60;">
   <div class="inner right">
      <div class="inner right">
        <input type="submit" value="<?php echo Yii::t("default","match")?>" class="match uk-button uk-button-success">
        <a href="javascript:close_fb();" class="uk-button uk-button-danger"><?php echo Yii::t("default","Close")?></a> </div>
      <div class="clear"></div>
    </div>
   <div class="clear"></div>
 </div> <!--action-wrap-->
 
 </form>
 
</div> <!--pop-wrap-->


<script type="text/javascript">
$.validate({ 	
    form : '#frm-modal-enter-address',    
    onError : function() {      
    },
    onSuccess : function() {     
      form_submit('frm-modal-enter-address');
      return false;
    }  
})

jQuery(document).ready(function() {
	var google_auto_address= $("#google_auto_address").val();	
	if ( google_auto_address =="yes") {		
	} else {
		$("#client_address").geocomplete({
		    country: $("#admin_country_set").val()
		});	
	}
});
</script>
<?php
die();