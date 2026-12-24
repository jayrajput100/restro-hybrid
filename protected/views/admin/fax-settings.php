<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','FaxSettings')?>

<h3><?php echo t("Fax Settings")?></h3>

<div class="form-group">
<label class="control-label"><?php echo t("Enabled Fax Services from merchant")?>:</label>  
<?php echo CHtml::checkBox('fax_enabled',
yii::app()->functions->getOptionAdmin('fax_enabled')==2?true:false,
array(
 'class'=>"filled-in",
 'value'=>2
))?>
</div>

<div class="form-group">
<label class="control-label"><?php echo t("Use admin Fax credits to send Fax on merchant")?>:</label>  
<?php echo CHtml::checkBox('fax_user_admin_credit',
yii::app()->functions->getOptionAdmin('fax_user_admin_credit')==2?true:false,
array(
 'class'=>"filled-in",
 'value'=>2
))?>
</div>

<h3><?php echo t("Faxage Account")?></h3>
<p class="text-muted uk-text-small">
<?php echo t("Get your faxage.com account on")?>  http://www.faxage.com
</p>

<div class="form-group">
<label class="control-label"><?php echo t("Company")?>:</label>  
<?php 
echo CHtml::textField('fax_company',yii::app()->functions->getOptionAdmin('fax_company'),array(
 'class'=>"form-control"
))
?>
</div>

<div class="form-group">
<label class="control-label"><?php echo t("Username")?>:</label>  
<?php 
echo CHtml::textField('fax_username',yii::app()->functions->getOptionAdmin('fax_username'),array(
 'class'=>"form-control"
))
?>
</div>

<div class="form-group">
<label class="control-label"><?php echo t("Password")?>:</label>  
<?php 
echo CHtml::textField('fax_password',yii::app()->functions->getOptionAdmin('fax_password'),array(
 'class'=>"form-control"
))
?>
</div>

<h3><?php echo t("Notificaton")?></h3>


<div class="form-group">
<label class="control-label"><?php echo t("Email address")?>:</label>  
<?php 
echo CHtml::textField('fax_email_notification',yii::app()->functions->getOptionAdmin('fax_email_notification'),array(
 'class'=>"form-control"
))
?>
</div>
<p class="text-muted"><?php echo t("Email Address that will receive notification when there is new payment")?></p>

<hr></hr>


<hr>
<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
                                                    </div>
                                            </div>
                                    </div>


</form>