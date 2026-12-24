
<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','updateMerchantUserProfile')?>
<?php echo CHtml::hiddenField('merchant_user_id',$data['merchant_user_id'])?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","First Name")?></label>
  <?php echo CHtml::textField('first_name',
  isset($data['first_name'])?stripslashes($data['first_name']):""
  ,array(
  'class'=>'form-control',
  'data-validation'=>"required"
  ))?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Last Name")?></label>
  <?php echo CHtml::textField('last_name',
  isset($data['last_name'])?stripslashes($data['last_name']):""
  ,array(
  'class'=>'form-control',
  'data-validation'=>"required"
  ))?>
</div>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Email address")?></label>
  <?php echo CHtml::textField('contact_email',
  isset($data['last_name'])?stripslashes($data['contact_email']):""
  ,array(
  'class'=>'form-control',
  'data-validation'=>"required"
  ))?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Username")?></label>
  <?php echo CHtml::textField('username',
  isset($data['username'])?stripslashes($data['username']):""
  ,array(
  'class'=>'form-control',
  'data-validation'=>"required"
  ))?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Password")?></label>
  <?php echo CHtml::passwordField('password',
  ''
  ,array(
  'class'=>'form-control',
  //'data-validation'=>"required"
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