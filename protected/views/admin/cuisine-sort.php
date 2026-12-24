<?php 
  $list=Yii::app()->functions->Cuisine();
  ?>
<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/Cuisine/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/Cuisine" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/Cuisine/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
  </div>
</div>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="card-title text-white"><?php echo Yii::t("default","Sort")?> : <small><?php echo Yii::t("default","Drag the item below to sort")?></small></h4>
</div>
<div class="card-body">
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','sortItem')?>
  <?php echo CHtml::hiddenField('table','cuisine')?>
  <?php echo CHtml::hiddenField('whereid','cuisine_id')?>
  <?php if (is_array($list) && count($list)>=1):?>
  <ul class="uk-sortable" data-uk-sortable>
    <?php foreach ($list as $key_id=>$val): ?>
    <!--<li class="alert alert-info" style="list-style:none;margin-bottom:3px;">
      <?php echo CHtml::hiddenField('sort_field[]',$key_id)?>
      <i class="fa fa-arrows-alt"></i>
      <?php echo ucfirst($val); ?>
    </li>-->

    <li class="uk-panel uk-panel-box" style="list-style:none;margin-bottom:3px;">
      <?php echo CHtml::hiddenField('sort_field[]',$key_id)?>
      <i class="fa fa-arrows-alt"></i>
      <?php echo ucfirst($val)?>
    </li>
    <?php endforeach;?>
  </ul>
  <?php else :?>
  <p class=""><?php echo Yii::t("default","No results")?></p>
  <?php endif;?>
  <hr>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>