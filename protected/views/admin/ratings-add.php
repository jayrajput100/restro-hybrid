<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/Ratings/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/Ratings" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<?php 
  if (isset($_GET['id']))
  {
    if (!$data=Yii::app()->functions->getRatingInfo($_GET['id']))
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
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','addRatings')?>
  <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
  <?php if (!isset($_GET['id'])):?>
  <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/Ratings/")?>
  <?php endif;?>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Range 1")?></label>
    <?php 
      echo CHtml::textField('rating_start',
      isset($data['rating_start'])?$data['rating_start']:""
      ,array('class'=>"form-control numeric_only",'data-validation'=>"required"))
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Range 2")?></label>
    <?php 
      echo CHtml::textField('rating_end',
      isset($data['rating_end'])?$data['rating_end']:"",
      array('class'=>"form-control numeric_only",'data-validation'=>"required"))
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Ratings")?></label>
    <?php 
      echo CHtml::textField('meaning',
      isset($data['meaning'])?$data['meaning']:"",
      array('class'=>"form-control",'data-validation'=>"required"))
      ?>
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
  document.getElementById('rating_start').onkeypress = function (e) 
  {
    // 46 is the keypress keyCode for period     
    // http://www.asquare.net/javascript/tests/KeyCode.html
    if (e.keyCode === 46 && this.value.split('.').length > 1) 
    {
      return false;
    }
  }
  document.getElementById('rating_end').onkeypress = function (e) 
  {
    // 46 is the keypress keyCode for period     
    // http://www.asquare.net/javascript/tests/KeyCode.html
    if (e.keyCode === 46 && this.value.split('.').length > 1) 
    {
      return false;
    }
  }
</script>