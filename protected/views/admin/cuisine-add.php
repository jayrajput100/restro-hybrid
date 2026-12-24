
<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10"> <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/Cuisine/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a> <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/Cuisine" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a> </div>
</div>
<?php 
if (isset($_GET['id'])){
	if (!$data=Yii::app()->functions->GetCuisine($_GET['id'])){
		echo "<div class=\"uk-alert uk-alert-danger\">".
		Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
		return ;
	}
}
?>
<div class="spacer"></div>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Add</h4>
</div>
<div class="card-body">
<form id="forms" name="forms" class="form-horizontal" enctype="multipart/form-data">
  <?php echo CHtml::hiddenField('action','addCuisine')?> <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
  <?php if (!isset($_GET['id'])):?>
  <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/Cuisine/Do/Add")?>
  <?php endif;?>
  <?php if ( Yii::app()->functions->multipleField()==2):?>
  <ul class="nav nav-tabs customtab" role="tablist">
    <li class="uk-active" ><a href="#"><?php echo t("default")?></a></li>
    <?php //if ( $fields=Yii::app()->functions->getLanguageField()):?>
    <?php if ( $fields=FunctionsV3::getLanguageList(false)):?>
    <?php foreach ($fields as $f_val): ?>
    <li class="" ><a href="#"><?php echo $f_val;?></a></li>
    <?php endforeach;?>
    <?php endif;?>
  </ul>
  <ul class="uk-switcher" id="tab-content">
    <div class="tab-pane active" id="home2" role="tabpanel">
    <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Cuisine Name")?></label>
      <?php echo CHtml::textField('cuisine_name',isset($data['cuisine_name'])?stripslashes($data['cuisine_name']):"",array('class'=>'form-control','data-validation'=>"required"))?> </div>
    <div style="height:10px;"></div>
    </li>
    <?php $cuisine_name_trans=isset($data['cuisine_name_trans'])?json_decode($data['cuisine_name_trans'],true):''; ?>
    <?php if (is_array($fields) && count($fields)>=1):?>
    <?php foreach ($fields as $key_f => $f_val): ?>
    <li>
      <div class="form-group">
        <label class="control-label"> <?php echo Yii::t("default","Cuisine Name")?></label>
        <?php echo CHtml::textField("cuisine_name_trans[$key_f]", array_key_exists($key_f,(array)$cuisine_name_trans)?$cuisine_name_trans[$key_f]:'',array('class'=>'form-control',))?> </div>
      <div style="height:10px;"></div>
    </li>
    <?php endforeach;?>
    <?php endif;?>
  </ul>
  <?php else :?>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Cuisine Name")?></label>
    <?php   echo CHtml::textField('cuisine_name', isset($data['cuisine_name'])?$data['cuisine_name']:"" ,array('class'=>"form-control",'data-validation'=>"required"))  ?>
  </div>
  <?php endif;?>
  
    <div class="form-group">
      <label class="control-label"><?php echo Yii::t('default',"Featured Image")?></label>
      <label class="btn btn-info" id="featured_image" style="height:40px;"><?php echo Yii::t('default',"Browse"); ?></label>
      <div class="featured_image_chart_status">
        <div id="percent_bar" class="featured_image_percent_bar"></div>
        <div id="progress_bar" class="featured_image_progress_bar">
          <div id="status_bar" class="featured_image_status_bar"></div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4">
      <?php if(!empty($data['featured_image'])){?>
          <div class="image_preview">
            <input type="hidden" name="featured_image" value="<?php echo $data['featured_image'];?>">
            <img class="uk-thumbnail" id="logo-small" src="<?php echo Yii::app()->request->baseUrl."/upload/".$data['featured_image'];?>?>" alt="" title="">
            <br/>
            <a href="javascript:rm_preview();"><?php echo t("Remove image")?></a>
          </div>
      <?php } else { ?>
        <div class="image_preview"></div>
      <?php } ?>
    </div>

  <hr>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
