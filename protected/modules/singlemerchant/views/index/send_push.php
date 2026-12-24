
<?php echo CHtml::beginForm(); ?> 
<?php 
echo CHtml::hiddenField('id',$data['client_id']);
?>

<div class="form-group">
    <label ><?php echo SingleAppClass::t("Push Title")?></label>
    <?php 
    echo CHtml::textField('push_title','',array(
      'class'=>'form-control',
      'maxlength'=>200
    ));
    ?>
  </div>
   
  <div class="form-group">
    <label ><?php echo SingleAppClass::t("Push Message")?></label>
    <?php 
    echo CHtml::textArea('push_message','',array(
      'class'=>'form-control',      
    ));
    ?>
  </div>
  
<div class="form-group">  
  <?php
echo CHtml::ajaxSubmitButton(
	SingleAppClass::t('Send Push notification'),
	array('ajax/sendpush'),
	array(
		'type'=>'POST',
		'dataType'=>'json',
		'beforeSend'=>'js:function(){
		                 busy(true); 	
		                 $("#submit").val("'.SingleAppClass::t('Processing').'");
		                 $("#submit").css({ "pointer-events" : "none" });	                 
		              }
		',
		'complete'=>'js:function(){
		                 busy(false); 		 
		                 $("#submit").val("'.SingleAppClass::t('Send Push notification').'");                
		                 $("#submit").css({ "pointer-events" : "auto" });
		              }',
		'success'=>'js:function(data){	
		               if(data.code==1){		               
		                 nAlert(data.msg,"success");
		                 $("#push_message").val("");
		                 $("#push_title").val("");
		               } else {
		                  nAlert(data.msg,"warning");
		               }
		            }
		'
	),array(
	  'class'=>'btn btn-primary',
	  'id'=>'submit'
	)
);
?>
  </div>
    
<?php echo CHtml::endForm(); ?>