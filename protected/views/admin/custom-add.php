
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage/Do/AddCustom" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New Custom Link")?></a>

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage/Do/Assign" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Assign Page")?></a>
</div>
</div>
<?php 
if (isset($_GET['id'])){
	if (!$data=Yii::app()->functions->getCustomPage($_GET['id'])){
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
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','addCustomPage')?>
<?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
<?php if (!isset($_GET['id'])):?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/customPage/Do/Add")?>
<?php endif;?>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Page Name")?></label>
  <?php 
  echo CHtml::textField('page_name',
  isset($data['page_name'])?$data['page_name']:""
  ,array('class'=>"form-control",'data-validation'=>"required"))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Icon")?></label>
  <?php 
  echo CHtml::textField('icons',
  isset($data['icons'])?$data['icons']:""
  ,array('class'=>"form-control",'placeholder'=>"eg. fa fa-info-circle"))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Content")?></label>
  <?php 
  echo CHtml::textArea('content',
  isset($data['content'])?$data['content']:""
  ,array('class'=>"form-control summernote",'data-validation'=>"required"))
  ?>
</div>

<div class="form-group">
  
  <?php 
  echo CHtml::checkBox('open_new_tab',
  $data['open_new_tab']==2?true:false
  ,array('class'=>'filled-in','value'=>2));
  ?> <label for="open_new_tab"><?php echo Yii::t("default","Open in new window")?>?</label>
</div>

<h2>SEO</h2>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","SEO Title")?></label>
  <?php 
  echo CHtml::textField('seo_title',
  isset($data['seo_title'])?$data['seo_title']:""
  ,array('class'=>"form-control"))
  ?>
</div>
<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Meta Description")?></label>
  <?php 
  echo CHtml::textField('meta_description',
  isset($data['meta_description'])?$data['meta_description']:""
  ,array('class'=>"form-control"))
  ?>
</div>
<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Meta Keywords")?></label>
  <?php 
  echo CHtml::textField('meta_keywords',
  isset($data['meta_keywords'])?$data['meta_keywords']:""
  ,array('class'=>"form-control"))
  ?>
</div>


<div class="form-group">
<label class="control-label"><?php echo Yii::t("default","Status")?></label>
<?php echo CHtml::dropDownList('status',
isset($data['status'])?$data['status']:"",
(array)statusList(),          
array(
'class'=>'form-control',
'data-validation'=>"required"
))?>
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