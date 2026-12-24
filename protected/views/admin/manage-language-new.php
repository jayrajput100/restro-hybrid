<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Add</h4>
</div>
<div class="card-body">
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','languageSettings')?>
  <div class="form-group">
    <?php 
      echo CHtml::checkBox('show_language',
      Yii::app()->functions->getOptionAdmin('show_language')
      ,array(
       'class'=>"filled-in"
      ))
      ?><label for="show_language"><?php echo Yii::t("default","Disabled Language on front end")?>?</label>
  </div>
  <div class="form-group">
    <?php 
      echo CHtml::checkBox('show_language_backend',
      Yii::app()->functions->getOptionAdmin('show_language_backend')
      ,array(
       'class'=>"filled-in"
      ))
      ?><label for="show_language_backend"><?php echo Yii::t("default","Disabled Language bar on Admin/Merchant")?>?</label>
  </div>
  <div class="form-group">
    <?php 
      echo CHtml::checkBox('enabled_multiple_translation',
      Yii::app()->functions->getOptionAdmin('enabled_multiple_translation')==2?true:false  
      ,array(
       'class'=>"filled-in",
       'value'=>2
      ))
      ?><label for="enabled_multiple_translation"><?php echo Yii::t("default","Enabled Multiple Field Translation")?>?</label>
  </div>
  <p class="text-muted uk-text-small">
    <?php echo t("this will add a field on food item and category for multiple language")?>
  </p>
  <hr>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Set Language")?></label>
    <?php if (is_array($langauge_list) && count($langauge_list)>=1):?>    
  </div>
  <p class="text-muted">
    <?php echo Yii::t("default","Select language that will be added in language bar")?>
  </p>
  

    <?php foreach ($langauge_list as $key=>$val):?>
   
      <?php echo CHtml::checkBox('set_lang_id[]',
        in_array($key,(array)$set_lang_id)?true:false
        ,array('class'=>"filled-in",'value'=>$key))?>
        <label for="<?php  echo 'set_lang_id' ?>" > <?php echo " ".$val;?></label>
     
  
    <?php endforeach;?>
    <?php endif;?>
  
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
      </div>
    </div>
  </div>
</form>