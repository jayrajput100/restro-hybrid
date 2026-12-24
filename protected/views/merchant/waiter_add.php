<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/WaiterList/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/WaiterList" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Add</h4>
</div>
<div class="card-body">
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','AddWaiter')?>
  <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
  <?php if (!isset($_GET['id'])):?>
  <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/WaiterList/Do/Add")?>
  <?php endif;?>
  <?php 
    if (isset($_GET['id']))
    {
      if (!$data=Yii::app()->functions->getWaiterList($_GET['id']))
      {
        echo "<div class=\"uk-alert uk-alert-danger\">".
        Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
        return ;
      } 
    }
    ?>                                 
  <div class="spacer"></div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Waiter name")?></label>
    <?php echo CHtml::textField('waiter_name',
      isset($data['waiter_name'])?$data['waiter_name']:""
      ,array(
      'class'=>'form-control',
      'data-validation'=>"required"
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Waiter Email")?></label>
    <?php echo CHtml::textField('waiter_email',
      isset($data['waiter_email'])?$data['waiter_email']:""
      ,array(
      'class'=>'form-control',
      'data-validation'=>"required"
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Waiter Password")?></label>
    <?php echo CHtml::passwordField('password',"",array('class'=>'form-control','autocomplete'=>"off",'data-validation'=>"required"))?> 
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Waiter Mobile Number")?></label>
    <?php echo CHtml::textField('waiter_phone',
      isset($data['waiter_phone'])?$data['waiter_phone']:""
      ,array(
      'class'=>'form-control',
      'data-validation'=>"required"
      ))?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Waiter Address")?></label>
    <?php echo CHtml::textArea('waiter_address',
      isset($data['waiter_address'])?$data['waiter_address']:""
      ,array(
      'class'=>'form-control',
      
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