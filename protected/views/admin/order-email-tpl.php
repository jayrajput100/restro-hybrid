<form class="uk-form uk-form-horizontal admin-settings-page forms" id="forms">
<?php echo CHtml::hiddenField('action','OrderTemplate')?>

<div class="form-group">
  <h3><?php echo t("Email template that will send to customer every time the merchant change the status")?></h3>
  


<div class="form-group">
<label class="control-label"><?php echo t("Auto send email once the merchant change the order status")?>?</label>
<?php echo CHtml::checkBox('order_tpl_enabled',
getOptionA('order_tpl_enabled')==2?true:false
,array(
  'class'=>"filled-in",
  'value'=>2
))?>
</div>
  
  <?php 
  echo CHtml::textArea('email_tpl_activation',
  $email_tpl_activation,
  array(
    'class'=>"summernote"    
  ))
  ?> 
</div>

<p style="margin:0;"><?php echo t("Available Tags")?>:</p>
<ul>
 <li><?php echo t("{restaurant-name}")?></li>
 <li><?php echo t("{customer-name}")?></li>
 <li><?php echo t("{order-number}")?></li>
 <li><?php echo t("{order-status}")?></li>
</ul>

<hr/>

<hr>
<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
                                                    </div>
                                            </div>
                                    </div>

</form>