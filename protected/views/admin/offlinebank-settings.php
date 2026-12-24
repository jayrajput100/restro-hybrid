<?php
$enabled=Yii::app()->functions->getOptionAdmin('admin_bankdeposit_enabled');
$deposit_instructions=Yii::app()->functions->getOptionAdmin('admin_deposit_instructions');
if (empty($deposit_instructions)){
	$deposit_instructions=EmailTPL::bankDepositTPL();
}
?>

<div id="error-message-wrapper"></div>


                    
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','adminBankDeposit')?>
<div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Offline Bank Setting</h4>
                            </div>
                            <div class="card-body">
<div class="form-group">
  
  <?php 
  echo CHtml::checkBox('admin_bankdeposit_enabled',
  $enabled=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?><label for="admin_bankdeposit_enabled"><?php echo Yii::t("default","Enabled Offline Bank Deposit")?>?</label> 
</div>



<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
                                                    </div>
                                            </div>
                                    </div>
                                       </div>
                                            </div>
                                    </div>

</form>