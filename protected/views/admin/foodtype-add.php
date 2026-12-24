<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/FoodTypes/Do/Add" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-plus"></i>
      </span>
      <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/FoodTypes" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-list"></i>
      </span>
      <?php echo Yii::t("default","List")?></a>
  </div>
</div>

<?php 
if (isset($_GET['id']))
{
  
  if (!$data=Yii::app()->functions->GetFoodType($_GET['id']))
  {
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
<form id="forms" name="forms" class="form-horizontal">

  <?php echo CHtml::hiddenField('action','addFoodType')?>
  <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
  
  <?php if (!isset($_GET['id'])):?>
  <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/FoodTypes/Do/Add")?>
  <?php endif;?>

  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","FoodType Name")?></label>
    <?php echo CHtml::textField('foodtype_name', isset($data['foodtype_name'])?$data['foodtype_name']:"",array('class'=>"form-control",'data-validation'=>"required")) ?>
  </div>

  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","FoodType Description")?>
    </label>
    <?php echo CHtml::textArea('description', isset($data['description'])?$data['description']:"",array('class'=>'form-control', 'data-validation'=>"required"))?>
  </div>

  
    <div class="form-group">
      <label class="control-label"><?php echo Yii::t('default',"Featured Image")?></label>
      <label class="btn btn-info" id="foodtype_icon" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>
      <div class="foodtype_icon_chart_status">
        <div id="percent_bar" class="foodtype_icon_percent_bar"></div>
        <div id="progress_bar" class="foodtype_icon_progress_bar">
          <div id="status_bar" class="foodtype_icon_status_bar"></div>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4">
      <?php if(!empty($data['foodtype_icon'])){?>
          <div class="image_preview">
            <input type="hidden" name="foodtype_icon" value="<?php echo $data['foodtype_icon'];?>">
            <img class="uk-thumbnail" id="logo-small" src="<?php echo Yii::app()->request->baseUrl."/upload/".$data['foodtype_icon'];?>?>" alt="" title="">
            <br/>
            <a href="javascript:rm_preview();" onclick="rm_foodGallery(this.id)" ><?php echo t("Remove image")?></a>
          </div>
      <?php } else { ?>
        <div class="image_preview"></div>
      <?php } ?>
    </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Status")?></label>
    <?php echo CHtml::dropDownList('status', isset($data['status'])?$data['status']:"", (array)statusList(), array('class'=>'form-control', 'data-validation'=>"required"))?>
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