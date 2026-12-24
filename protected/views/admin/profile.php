<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','adminProfile')?>
<?php 
FunctionsV3::addCsrfToken();
$p = new CHtmlPurifier();
?>

<h2><?php echo Yii::t('default',"Profile")?></h2>

<?php $admin_id=Yii::app()->functions->getAdminId(); ?>
<?php if ( $res=Yii::app()->functions->getAdminUserInfo($admin_id)): ?>

<div class="form-group">
<label class="control-label"><?php echo Yii::t('default',"Username")?></label>  
<p class="text-mutedt"><?php echo $p->purify($res['username'])?></p>
</div>

<div class="form-group">
<label class="control-label"><?php echo Yii::t('default',"First Name")?></label>  
<?php echo CHtml::textField("first_name", $p->purify($res['first_name']),array(
 'class'=>"form-control",
 'data-validation'=>"required"
))?>
</div>


<div class="form-group">
<label class="control-label"><?php echo Yii::t('default',"Last Name")?></label>  
<?php echo CHtml::textField("last_name", $p->purify($res['last_name']),array(
 'class'=>"form-control",
 'data-validation'=>"required"
))?>
</div>

<div class="form-group">
<label class="control-label"><?php echo Yii::t('default',"Email address")?></label>  
<?php echo CHtml::textField("email_address", $p->purify($res['email_address']),array(
 'class'=>"form-control",
 'data-validation'=>"required"
))?>
</div>




<div class="form-group">
<label class="control-label"><?php echo Yii::t('default',"New Password")?></label>  
<?php echo CHtml::passwordField("password",'',array(
 'class'=>"form-control",
 //'data-validation'=>"required"
))?>
</div>

<div class="form-group">
<label class="control-label"><?php echo Yii::t('default',"Confirm New Password")?></label>  
<?php echo CHtml::passwordField("cpassword",'',array(
 'class'=>"form-control",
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

<?php else :?>
<p class="uk-text-danger"><?php echo Yii::t("default","Profile not available")?></p>
<?php endif;?>

</form>