<?php echo CHtml::beginForm(); ?>  

<?php 
echo CHtml::hiddenField('merchant_id',$merchant_id);
echo CHtml::hiddenField('singleapp_default_image',
 getOption($merchant_id,'singleapp_default_image')
 ,array(
   'class'=>'singleapp_default_image'
 ));
?>

<div class="row">
  <div class="col-md-6">
  
   <div class="form-group">
	<label ><?php echo SingleAppClass::t("Default Image")?></label>
	<a id="upload-file" href="javascript:;" class="btn btn-default"><?php echo SingleAppClass::t("Browse")?></a>	
	<img src="<?php echo $default_image_url?>" alt="" class="my-thumb img-thumbnail">       	
	</div>
	<?php if(!empty($default_image_url)):?>
	  <?php if (!preg_match("/default-logo/i", $default_image_url)):?>
	  <a href="javascript:" class="remove_default_image"><?php echo SingleAppClass::t("remove default image");?></a>
	  <div class="pad10"></div>
	  <?php endif;?>
	<?php endif;?>
	
  
	 <div class="form-group" >
	    <label style="padding-right:10px;"><?php echo SingleAppClass::t("Location Accuracy")?></label>
	    <?php 
	    echo CHtml::dropDownList('singleapp_location_accuracy',
	    getOption($merchant_id,'singleapp_location_accuracy')
	    ,
	    array(
	      'true'=>SingleAppClass::t("true"),
	      'false'=>SingleAppClass::t("false"),
	    ),array(
	      'class'=>"form-control"
	    ));
	    ?>    	    
	  </div>   
	  
	   <div class="form-group" >
	    <label style="padding-right:10px;"><?php echo SingleAppClass::t("App Default Language")?></label>
	    <?php 
	    echo CHtml::dropDownList('singleapp_default_lang',
	    getOption($merchant_id,'singleapp_default_lang')
	    ,
	    (array)FunctionsV3::getLanguageList(true),array(
	      'class'=>"form-control"
	    ));
	    ?>    
	    <p class="text-muted"><?php echo SingleAppClass::t("Force default language")?></p>
	  </div>  
	  
	  
	  
	
  </div> <!--col-->
  
  <div class="col-md-6">
  
      <Div style="height:21px;"></Div>
      <!--<div class="form-group" >
	    <label style="padding-right:10px;"><?php echo SingleAppClass::t("Help Page URL")?></label>
	    <?php 
	    echo CHtml::textField('singleapp_help_url',getOption($merchant_id,'singleapp_help_url'),array(
	     'class'=>"form-control"
	    ));
	    ?>    	    
	  </div>  
	  
	  <div class="form-group" >
	    <label style="padding-right:10px;"><?php echo SingleAppClass::t("Terms & Condition URL")?></label>
	    <?php 
	    echo CHtml::textField('singleapp_terms_url',getOption($merchant_id,'singleapp_terms_url'),array(
	     'class'=>"form-control"
	    ));
	    ?>    	    
	  </div>  
	  
	  <div class="form-group" >
	    <label style="padding-right:10px;"><?php echo SingleAppClass::t("Private policy URL")?></label>
	    <?php 
	    echo CHtml::textField('singleapp_privacy_url',getOption($merchant_id,'singleapp_privacy_url'),array(
	     'class'=>"form-control"
	    ));
	    ?>    	    
	  </div>  -->
  
  </div>
</div>



<div class="row">
  <div class="col-md-6">
        
      <div class="form-group" >
	    <label style="padding-right:10px;"><?php echo SingleAppClass::t("App time format")?></label>
	    <?php 
	    echo CHtml::dropDownList('singleapp_time_format',
	    getOption($merchant_id,'singleapp_time_format')
	    ,array(
	      '12'=>SingleAppClass::t("12 hour"),
	      '24'=>SingleAppClass::t("24 hour"),
	    ),array(
	      'class'=>"form-control"
	    ));
	    ?>    	    
	  </div>  
  
  </div>
  
   <div class="col-md-6">
        
      <div class="form-group" >
	    <label style="padding-right:10px;"><?php echo SingleAppClass::t("App time interval")?></label>
	    <?php 
	    echo CHtml::textField('singleapp_time_interval',
	    getOption($merchant_id,'singleapp_time_interval')
	    ,array(
	      'class'=>"form-control numeric_only",
	      'placeholder'=>SingleAppClass::t("Default is 15 mins")
	    ));
	    ?>    	    
	  </div>  
  
  </div>
</div>


 <div class="form-group pad10">  
  <?php
echo CHtml::ajaxSubmitButton(
	SingleAppClass::t('Save Settings'),
	array('ajax/save_appsettings'),
	array(
		'type'=>'POST',
		'dataType'=>'json',
		'beforeSend'=>'js:function(){
		                 busy(true); 	
		                 $("#save-app").val("'.SingleAppClass::t('Processing').'");
		                 $("#save-app").css({ "pointer-events" : "none" });	                 	                 
		              }
		',
		'complete'=>'js:function(){
		                 busy(false); 		                 
		                 $("#save-app").val("'.SingleAppClass::t("Save Settings").'");
		                 $("#save-app").css({ "pointer-events" : "auto" });	                 	                 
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
	  'id'=>'save-app'
	)
);
?>
</div>

<?php echo CHtml::endForm(); ?>