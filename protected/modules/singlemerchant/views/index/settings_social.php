<?php echo CHtml::beginForm(); ?>  
<?php echo CHtml::hiddenField('merchant_id',$merchant_id);?>

<div class="row">
  <div class="col-md-6">
  
  <h3><?php echo t("Facebook")?></h3>
  
  <div class="form-group" style="margin-top: 30px">
    <label style="padding-right:10px;"><?php echo SingleAppClass::t("Enabled Facebook")?></label>
    <?php 
    echo CHtml::checkBox('singleapp_enabled_fblogin',
    getOption($merchant_id,'singleapp_enabled_fblogin')==1?true:false
    ,array(
      'value'=>1
    ))
    ?>        
  </div>	
  
   <div class="form-group" style="margin-top: 30px">
    <label style="padding-right:10px;"><?php echo SingleAppClass::t("Save profile picture")?></label>
    <?php 
    echo CHtml::checkBox('singleapp_fb_save_pic',
    getOption($merchant_id,'singleapp_fb_save_pic')==1?true:false
    ,array(
      'value'=>1
    ))
    ?>        
  </div>	
  
  <hr/>
  
   <div class="form-group" style="margin-top: 30px">
    <label style="padding-right:10px;"><?php echo SingleAppClass::t("Enabled Google")?></label>
    <?php 
    echo CHtml::checkBox('singleapp_enabled_google',
    getOption($merchant_id,'singleapp_enabled_google')==1?true:false
    ,array(
      'value'=>1
    ))
    ?>        
  </div>	
  
  </div> <!--col-->   
</div> <!--row-->


 <div class="form-group pad10">  
  <?php
echo CHtml::ajaxSubmitButton(
	SingleAppClass::t('Save Settings'),
	array('ajax/save_socialsettings'),
	array(
		'type'=>'POST',
		'dataType'=>'json',
		'beforeSend'=>'js:function(){
		                 busy(true); 	
		                 $("#save-social").val("'.SingleAppClass::t('Processing').'");
		                 $("#save-social").css({ "pointer-events" : "none" });	                 	                 
		              }
		',
		'complete'=>'js:function(){
		                 busy(false); 		                 
		                 $("#save-social").val("'.SingleAppClass::t("Save Settings").'");
		                 $("#save-social").css({ "pointer-events" : "auto" });	                 	                 
		              }',
		'success'=>'js:function(data){	
		               if(data.code==1){		               
		                 nAlert(data.msg,"success");
		               } else {
		                  nAlert(data.msg,"warning");
		               }
		            }
		'
	),array(
	  'class'=>'btn btn-primary',
	  'id'=>'save-social'
	)
);
?>
</div>

<?php echo CHtml::endForm(); ?>