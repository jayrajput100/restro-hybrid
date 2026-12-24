
<div id="error-message-wrapper"></div>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','MerchantVoguepaySettings')?>

<div class="form-group">
  <label class="control-label"><?php echo t("Enabled")." ".t("voguepay")?>?</label>
  <?php 
  echo CHtml::checkBox('merchant_vog_enabled',
  getOption($merchant_id,'merchant_vog_enabled')==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?> 
</div>

<div class="form-group">
  <label class="control-label"><?php echo t("Merchant ID")?></label>
  <?php 
  echo CHtml::textField('merchant_vog_merchant_id',
  getOption($merchant_id,'merchant_vog_merchant_id')
  ,array(
    'class'=>"form-control"
  ))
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