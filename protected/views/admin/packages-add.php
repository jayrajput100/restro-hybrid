<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/packagesAdd" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/packages" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<?php 
  if (isset($_GET['id'])){
    if (!$data=Yii::app()->functions->getPackagesById($_GET['id'])){
      echo "<div class=\"uk-alert uk-alert-danger\">".
      Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
      return ;
    }
  }
  // $info=Yii::app()->functions->getAdminInfo();
  // echo "<pre>";
  // print_r($info);
  // die();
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
  <?php echo CHtml::hiddenField('action','packagesAdd')?>
  <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
  <?php if (!isset($_GET['id'])):?>
  <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/packagesAdd")?>
  <?php endif;?>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Title")?></label>
    <?php echo CHtml::textField('title',
      isset($data['title'])?$data['title']:""
      ,array(
        'class'=>'form-control',
        'data-validation'=>"required"
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Description")?>
    </label>
    <?php echo CHtml::textArea('description',
      isset($data['description'])?$data['description']:""
      ,array(
        'class'=>'form-control',
        'data-validation'=>"required"
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Price")?></label>
    <?php echo CHtml::textField('price',
      isset($data['price'])?standardPrettyFormat($data['price']):""
      ,array(
        'class'=>'form-control',
        'data-validation'=>"required"
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Promo Price")?></label>
    <?php echo CHtml::textField('promo_price',
      isset($data['promo_price'])?standardPrettyFormat($data['promo_price']):""
      ,array(
        'class'=>'form-control'  
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Type")?></label>
    <?php
      echo CHtml::dropDownList('expiration_type',
        isset($data['expiration_type'])?$data['expiration_type']:'',
        Yii::app()->functions->ExpirationType(),array(
          'class'=>'form-control',
          'data-validation'=>"required"
        ));
        ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Expiration (no. of days or Year)")?></label>
    <?php echo CHtml::textField('expiration',
      isset($data['expiration'])?$data['expiration']:""
      ,array(
        'class'=>'form-control numeric_only',
        'data-validation'=>"required"
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Usage")?></label>
    <?php
      echo CHtml::dropDownList('unlimited_post',
        isset($data['unlimited_post'])?$data['unlimited_post']:'',
        Yii::app()->functions->ListlimitedPost(),array(
      
          'data-validation'=>"required",
          'class'=>"unlimited_post form-control"
        ));
        ?>
  </div>
  <div class="form-group post_limit_wrap">
    <label class="control-label"><?php echo Yii::t("default","Number of Food Item Can Add")?></label>
    <?php echo CHtml::textField('post_limit',
      isset($data['post_limit'])?$data['post_limit']:""
      ,array(
        'class'=>'form-control numeric_only',
      //'data-validation'=>"required"
      ))?>
  </div>
  <?php 
    $limit_sell=isset($data['sell_limit'])?$data['sell_limit']:"";
    $limit_sell=$limit_sell<=0?"":$limit_sell;
    ?>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Limit merchant by sell")?></label>
    <?php echo CHtml::textField('sell_limit',
      $limit_sell
      ,array(
        'class'=>'form-control numeric_only',
      //'data-validation'=>"required"
      ))?>
    <?php echo Yii::t("default","Per month")?>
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
<script type="text/javascript">
document.getElementById('price').onkeypress = function (e) 
{
  var str=document.getElementById('price').value;

  //for numeric and dot value only
  if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46))
  {
    e.preventDefault();      
    return false;
  }

  // for first character dot not allowed
  if ((str.length==0) && (e.keyCode==46))
  { 
    e.preventDefault();      
    return false;
  }

  //for only single dot allowed in string
  if (e.keyCode === 46 && str.split('.').length > 1) 
  {
    e.preventDefault();
    return false;
  }
}
document.getElementById('promo_price').onkeypress = function (e) 
{
  var str=document.getElementById('promo_price').value;

  //for numeric and dot value only
  if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46))
  {
    e.preventDefault();      
    return false;
  }

  // for first character dot not allowed
  if ((str.length==0) && (e.keyCode==46))
  { 
    e.preventDefault();      
    return false;
  }

  //for only single dot allowed in string
  if (e.keyCode === 46 && str.split('.').length > 1) 
  {
    e.preventDefault();
    return false;
  }
}
document.getElementById('expiration').onkeypress = function (e) 
{
  var str=document.getElementById('expiration').value;

  if (str.length > 3)
  { 
    e.preventDefault();      
    return false;
  }

  //for numeric and dot value only
  if((e.keyCode < 48) || (e.keyCode > 57))
  {
    e.preventDefault();      
    return false;
  }
}
document.getElementById('post_limit').onkeypress = function (e) 
{
  var str=document.getElementById('post_limit').value;

  if (str.length > 3)
  { 
    e.preventDefault();      
    return false;
  }

  //for numeric and dot value only
  if((e.keyCode < 48) || (e.keyCode > 57))
  {
    e.preventDefault();      
    return false;
  }
}
</script>