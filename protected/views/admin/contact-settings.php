


<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','contactSettings')?>
  <div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Contact Content</h4>
</div>
<div class="card-body">
  
  <div class="form-group">
    
    <?php echo CHtml::textArea("contact_content",yii::app()->functions->getOptionAdmin('contact_content'),
array(
'id'=>'contact_content',
'class'=>"form-control",
))?> </div>
</div>
</div>
</div>



 <div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white"><?php echo Yii::t('default',"Map")?></h4>
</div>
<div class="card-body">


  <div class="form-group">
    
    <?php echo CHtml::checkBox('contact_map',yii::app()->functions->getOptionAdmin('contact_map'),array(
'class'=>"filled-in"))?><label for="contact_map"><?php echo Yii::t('default',"Display Google Map")?></label> </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t('default',"Latitude")?></label>
    <?php echo CHtml::textField("map_latitude",yii::app()->functions->getOptionAdmin('map_latitude'),array(
    'class'=>"form-control"    
  ))?> </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t('default',"Longitude")?></label>
    <?php echo CHtml::textField("map_longitude",yii::app()->functions->getOptionAdmin('map_longitude'),array(
    'class'=>"form-control"    
  ))?> </div>
  <?php 
$fields=yii::app()->functions->getOptionAdmin('contact_field');
if (!empty($fields)){
	$fields=json_decode($fields);
}
?>
</div>
</div>
</div>


 <div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white"><?php echo Yii::t("default",'Contact Fields')?></h4>
</div>
<div class="card-body">


  <div class="form-group">
    
    <?php echo CHtml::checkBox('contact_field[]',
 in_array('name',(array)$fields)?true:false,array('value'=>'name','class'=>"filled-in",'id'=>'contact_field_name'))?><label for="contact_field_name"><?php echo Yii::t('default',"Name")?></label> </div>
  <div class="form-group">
    
    <?php echo CHtml::checkBox('contact_field[]',
 in_array('email',(array)$fields)?true:false,array('value'=>'email','class'=>"filled-in",'id'=>'contact_field_email'))?><label for="contact_field_email"><?php echo Yii::t('default',"Email")?></label> </div>
  <div class="form-group">
    
    <?php echo CHtml::checkBox('contact_field[]',
 in_array('phone',(array)$fields)?true:false,array('value'=>'phone','class'=>"filled-in",'id'=>'contact_field_phone'))?><label for="contact_field_phone"><?php echo Yii::t('default',"Phone")?></label> </div>
  <div class="form-group">
    
    <?php echo CHtml::checkBox('contact_field[]',
 in_array('country',(array)$fields)?true:false,array('value'=>'country','class'=>"filled-in",'id'=>'contact_field_country'))?><label for="contact_field_country"><?php echo Yii::t('default',"Country")?></label> </div>
  <div class="form-group">
   
    <?php echo CHtml::checkBox('contact_field[]',
 in_array('message',(array)$fields)?true:false,array('value'=>'message','class'=>"filled-in",'id'=>'contact_field_message'))?><label for="contact_field_message"><?php echo Yii::t('default',"Message")?></label> </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t('default',"Send To")?></label>
    <?php echo CHtml::textField("contact_email_receiver",yii::app()->functions->getOptionAdmin('contact_email_receiver'),
array(
'class'=>"form-control",
'placeholder'=>Yii::t("default","Email address")
))?> </div>
</div>
</div>
</div>



  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
