
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/zipcode/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/zipcode" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
</div>
</div>
<div class="spacer"></div>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','addZipCode')?>
<?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
<?php if (!isset($_GET['id'])):?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/zipcode/Do/Add")?>
<?php endif;?>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","post code")?></label>
  <?php 
  echo CHtml::textField('zipcode',
  isset($data['zipcode'])?$data['zipcode']:""
  ,array('class'=>"form-control",'data-validation'=>"required"))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Country")?></label>
  <?php 
  echo CHtml::dropDownList('country_code',
  isset($data['country_code'])?$data['country_code']:getOptionA('admin_country_set')
  ,(array)Yii::app()->functions->CountryList(),array(
   'class'=>"chosen"
  ));
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Street name")?></label>
  <?php 
  echo CHtml::textField('stree_name',
  isset($data['stree_name'])?$data['stree_name']:""
  ,array('class'=>"form-control"))
  ?>
</div>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Area")?></label>
  <?php 
  echo CHtml::textField('area',
  isset($data['area'])?$data['area']:""
  ,array('class'=>"form-control",'data-validation'=>"required"))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","City")?></label>
  <?php 
  echo CHtml::textField('city',
  isset($data['city'])?$data['city']:""
  ,array('class'=>"form-control",'data-validation'=>"required"))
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