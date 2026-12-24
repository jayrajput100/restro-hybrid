<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customerlist" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<?php 
if (isset($_GET['id']))
{
  if (!$data=Yii::app()->functions->getClientInfo($_GET['id']))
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
          <?php echo CHtml::hiddenField('action','customerUpdate_new')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/customerlist/Do/Add")?>
          <?php endif;?>
          <?php 
          $p = new CHtmlPurifier();
          FunctionsV3::addCsrfToken();
          ?>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","First Name")?></label>
            <?php echo CHtml::textField('first_name', isset($data['first_name'])?$p->purify($data['first_name']):"",array('class'=>"form-control character_only",'data-validation'=>"required")) ?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Last Name")?></label>
            <?php echo CHtml::textField('last_name', isset($data['first_name'])?$p->purify($data['last_name']):"",array('class'=>"form-control character_only",'data-validation'=>"required")) ?>
          </div>
          <div class="form-group">
            <label class="control-label">
              <?php echo Yii::t("default","Email address")?>
            </label>
            <?php echo CHtml::textField('email_address', isset($data['email_address'])?$p->purify($data['email_address']):"",array('class'=>"form-control",'data-validation'=>"required")) ?>
          </div>
          <?php $FunctionsK=new FunctionsK(); $FunctionsK->clientRegistrationCustomFields(true,$data,2); ?>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Password")?></label>
            <?php echo CHtml::passwordField('password', '',array('class'=>"form-control")) ?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Status")?></label>
            <?php echo CHtml::dropDownList('status',$data['status'], clientStatus(), array('class'=>'form-control') ); ?>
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