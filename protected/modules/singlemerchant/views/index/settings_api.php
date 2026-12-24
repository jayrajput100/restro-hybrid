<?php echo CHtml::beginForm(); ?>  

<div class="form-group" id="chosen-field">
<label ><?php echo SingleAppClass::t("Your mobile API URL")?></label><br/>
<p class="bg-success inlineblock"><?php echo websiteUrl()."/".SingleAppClass::moduleName()."/api" ?></p>
<p class="text-muted"><?php echo SingleAppClass::t("Set this url on your mobile app config files on")?> www/js/config.js</p>
</div>


<p>
<a href="<?php echo Yii::app()->createUrl($modulename.'/api/test/?merchant_keys='.$single_app_keys)?>" target="_blank" class="btn btn-info">
<?php echo SingleAppClass::t("Click here to test your api")?>
</a>
</p>


<div class="row">
<div class="col-md-6">
<div class="form-group">
<label ><?php echo SingleAppClass::t("Merchant key")?></label>
<?php 
//echo CHtml::hiddenField('single_app_keys',$single_app_keys);
echo CHtml::textField('single_app_keys', $single_app_keys ,array(
'class'=>'form-control',
//'disabled'=>true
));
echo CHtml::hiddenField('merchant_id',$merchant_id);
?>

<!--<div class="grey_fields merchant_keys"> 
<?php echo $single_app_keys;?>
</div>-->

<p style="padding-left:5px;padding-top:5px;"><a href="javascript:;" class="generate_keys"><?php echo SingleAppClass::t("Click here")?></a> <?php echo SingleAppClass::t("to generate new keys")?></p>
</div>

</div>
</div> <!--row-->


 <div class="form-group pad10">  
  <?php
echo CHtml::ajaxSubmitButton(
	SingleAppClass::t('Save Settings'),
	array('ajax/savesettings'),
	array(
		'type'=>'POST',
		'dataType'=>'json',
		'beforeSend'=>'js:function(){
		                 busy(true); 	
		                 $("#save-api").val("'.SingleAppClass::t('Processing').'");
		                 $("#save-api").css({ "pointer-events" : "none" });	                 	                 
		              }
		',
		'complete'=>'js:function(){
		                 busy(false); 		                 
		                 $("#save-api").val("'.SingleAppClass::t("Save Settings").'");
		                 $("#save-api").css({ "pointer-events" : "auto" });	                 	                 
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
	  'id'=>'save-api'
	)
);
?>
</div>

<?php echo CHtml::endForm(); ?>