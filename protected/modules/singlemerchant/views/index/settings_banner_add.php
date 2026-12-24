<?php echo CHtml::beginForm(); ?>  
<?php echo CHtml::hiddenField('merchant_id',$merchant_id);?>

 <div class="form-group" style="margin-top: 30px">
    <label style="padding-right:10px;" ><?php echo SingleAppClass::t("Enabled Banner")?></label>
    <?php 
    echo CHtml::checkBox('singleapp_enabled_banner',
    getOption($merchant_id,'singleapp_enabled_banner')==1?true:false
    ,array(
      'value'=>1
    ))
    ?>
    </div>  	
 
   <div class="form-group">
    <label style="width:150px;" ><?php echo SingleAppClass::t("Banner")?></label>
    <a id="upload-banner" href="javascript:;" class="btn btn-default"><?php echo SingleAppClass::t("Browse")?></a>	        
   </div>

     
   <div class="row">
   <div id="sortable3" class="col-md-5 d-flex flex-center flex-wrap banner_preview">
   
    <?php if(!empty($banner)) :?> 
    <?php 
    $banner = json_decode($banner,true);
    if(is_array($banner) && count((array)$banner)>=1):
    ?>
    <?php foreach ($banner as $val):?>
      <div class="text-center white-text blue m-2 square" 
    style="background-image: url('<?php echo websiteUrl()."/upload/$val"?>');" >	  
	  <a href="javascript:;"  class="rm_banner" ><i class="fa fa-times-circle"></i></a>
	  <input type="hidden" name="banner[]" value="<?php echo $val?>" >
	  </div>
    <?php endforeach;?>  
    
    
    <?php endif;?>
    <?php endif;?>
   
	</div>
   </div><!-- row-->
   

 <div class="form-group pad10">  
  <?php
echo CHtml::ajaxSubmitButton(
	SingleAppClass::t('Save Settings'),
	array('ajax/save_banner'),
	array(
		'type'=>'POST',
		'dataType'=>'json',
		'beforeSend'=>'js:function(){
		                 busy(true); 	
		                 $("#save-banner").val("'.SingleAppClass::t('Processing').'");
		                 $("#save-banner").css({ "pointer-events" : "none" });	                 	                 
		              }
		',
		'complete'=>'js:function(){
		                 busy(false); 		                 
		                 $("#save-banner").val("'.SingleAppClass::t("Save Settings").'");
		                 $("#save-banner").css({ "pointer-events" : "auto" });	                 	                 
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
	  'id'=>'save-banner'
	)
);
?>
</div>   
   
<?php echo CHtml::endForm(); ?>