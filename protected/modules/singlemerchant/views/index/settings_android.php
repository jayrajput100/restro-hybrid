<?php echo CHtml::beginForm(); ?>  
<?php echo CHtml::hiddenField('merchant_id',$merchant_id);?>
<?php 
$singleapp_push_icon = getOption($merchant_id,'singleapp_push_icon');
$singleapp_push_picture = getOption($merchant_id,'singleapp_push_picture');
echo CHtml::hiddenField('singleapp_push_icon',$singleapp_push_icon);
echo CHtml::hiddenField('singleapp_push_picture',$singleapp_push_picture);
?>

<div class="row">
  <div class="col-md-12">
  
 
   <div class="form-group" style="margin-top: 30px">
    <label style="padding-right:10px;" ><?php echo SingleAppClass::t("Enabled Push Picture")?></label>
    <?php 
    echo CHtml::checkBox('singleapp_enabled_pushpic',
    getOption($merchant_id,'singleapp_enabled_pushpic')==1?true:false
    ,array(
      'value'=>1
    ))
    ?>
    </div>  	
 
   <div class="form-group">
    <label style="width:150px;" ><?php echo SingleAppClass::t("Android Push Icon")?></label>
    <a id="upload-push-icon" href="javascript:;" class="btn btn-default"><?php echo SingleAppClass::t("Browse")?></a>	    
    <img src="<?php echo !empty($singleapp_push_icon)?SingleAppClass::getImage2($singleapp_push_icon):'';?>" 
   alt="" class="upload_push_icon thumb <?php echo empty($singleapp_push_icon)?"hide":''?>" > 
   </div>
   <?php if(!empty($singleapp_push_icon)):?>
   <a href="javascript:;" class="remove_icon" data-id="push_icon"><?php echo SingleAppClass::t("remove push icon")?></a>
   <?php endif;?>
   
   
   <div class="form-group">
    <label style="width:150px;" ><?php echo SingleAppClass::t("Android Push Picture")?></label>
    <a id="upload-push-picture" href="javascript:;" class="btn btn-default"><?php echo SingleAppClass::t("Browse")?></a>    
    <img src="<?php echo !empty($singleapp_push_picture)?SingleAppClass::getImage2($singleapp_push_picture):'';?>" 
    alt="" class="upload_push_picture thumb <?php echo empty($singleapp_push_picture)?"hide":''?>" >     
   </div> 
   
   <?php if(!empty($singleapp_push_picture)):?>
   <a href="javascript:;"  class="remove_icon" data-id="push_picture" ><?php echo SingleAppClass::t("remove push picture")?></a>
   <?php endif;?>
	      
  
  </div> <!--col-->   
</div> <!--row-->


 <div class="form-group pad10">  
  <?php
echo CHtml::ajaxSubmitButton(
	SingleAppClass::t('Save Settings'),
	array('ajax/save_sandroidsettings'),
	array(
		'type'=>'POST',
		'dataType'=>'json',
		'beforeSend'=>'js:function(){
		                 busy(true); 	
		                 $("#save-android").val("'.SingleAppClass::t('Processing').'");
		                 $("#save-android").css({ "pointer-events" : "none" });	                 	                 
		              }
		',
		'complete'=>'js:function(){
		                 busy(false); 		                 
		                 $("#save-android").val("'.SingleAppClass::t("Save Settings").'");
		                 $("#save-android").css({ "pointer-events" : "auto" });	                 	                 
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
	  'id'=>'save-android'
	)
);
?>
</div>

<?php echo CHtml::endForm(); ?>