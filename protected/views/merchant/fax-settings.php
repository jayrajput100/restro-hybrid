<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','FaxMerchantSettings')?>

<?php $merchant_id=Yii::app()->functions->getMerchantID();?>
<h3><?php echo t("Fax Settings")?></h3>

<div class="form-group">
<label class="control-label"><?php echo t("Enabled")?>:</label>  
<?php 
echo CHtml::checkbox('fax_merchant_enabled',
yii::app()->functions->getOption('fax_merchant_enabled',$merchant_id)==2?true:false
,array(
 'class'=>"filled-in",
 'value'=>2
))
?>
</div>

<div class="form-group">
<label class="control-label"><?php echo t("Recipient Name")?>:</label>  
<?php 
echo CHtml::textField('fax_merchant_recipient',yii::app()->functions->getOption('fax_merchant_recipient',$merchant_id),array(
 'class'=>"form-control",
 'data-validation'=>"required"
))
?>
</div>

<div class="form-group">
<label class="control-label"><?php echo t("Fax Number")?>:</label>  
<?php 
echo CHtml::textField('fax_merchant_number',yii::app()->functions->getOption('fax_merchant_number',$merchant_id),array(
 'class'=>"form-control",
 'data-validation'=>"required"
))
?>
</div>
<p class="text-muted uk-text-small"><?php echo t("Fax number that will receive the fax")?></p>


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