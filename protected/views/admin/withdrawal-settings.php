<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','withdrawalSettings')?>
  <?php 
    $payoutRequest=EmailTPL::payoutRequest();
    $payoutProcess=EmailTPL::payoutProcess();
    $paymode=yii::app()->functions->getOptionAdmin('wd_paypal_mode');
    
    $wd_template_payout_subject=yii::app()->functions->getOptionAdmin('wd_template_payout_subject');
    $wd_template_process_subject=yii::app()->functions->getOptionAdmin('wd_template_process_subject');
    if (empty($wd_template_payout_subject))
    {
     $wd_template_payout_subject=t("Your Request for Withdrawal was Received");
    }

    if (empty($wd_template_process_subject))
    {
     $wd_template_process_subject=t("Your Request for Withdrawal has been Processed");
    }
  ?>
    
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Settings")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group"> <?php echo CHtml::checkBox('wd_payout_disabled',
          yii::app()->functions->getOptionAdmin('wd_payout_disabled')==2?true:false,
          array(
           'class'=>"filled-in",
           'value'=>2
          ))?>
          <label for="wd_payout_disabled"><?php echo t("Disabled Withdrawal from merchant")?>:</label>
        </div>
        <div class="form-group"> <?php echo CHtml::checkBox('wd_payout_notification',
          yii::app()->functions->getOptionAdmin('wd_payout_notification')==2?true:false,
          array(
           'class'=>"filled-in",
           'value'=>2
          ))?>
          <label for="wd_payout_notification"><?php echo t("Enabled Notification")?>?</label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Days to process")?> <?php echo t("(days)")?>:</label>
          <?php echo CHtml::textField('wd_days_process',yii::app()->functions->getOptionAdmin('wd_days_process'),array('class'=>"form-control numeric_only",'data-validation'=>"required"))?>
          <span style="padding-left:10px;"></span>
          <p class="text-muted"><?php echo t("How many days the payout will be process")?></p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Payment method")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group"> <?php echo CHtml::checkBox('wd_enabled_paypal',
          yii::app()->functions->getOptionAdmin('wd_enabled_paypal')==2?true:false,
          array(
           'class'=>"filled-in",
           'value'=>2
          ))?>
          <label for="wd_enabled_paypal"><?php echo t("Enabled Paypal")?></label>
        </div>
        <div class="form-group"> <?php echo Yii::t("default","Mode")?>
          <label class="custom-control custom-radio">
          <?php 
            echo CHtml::radioButton('wd_paypal_mode',
              $paymode=="Sandbox"?true:false
              ,array(
                'value'=>"Sandbox",
                'class'=>"custom-control-input"
              ))
              ?>
          <span class="custom-control-label"><?php echo Yii::t("default","Sandbox")?></span></label>
          <label class="custom-control custom-radio">
          <?php 
            echo CHtml::radioButton('wd_paypal_mode',
              $paymode=="live"?true:false
              ,array(
                'value'=>"live",
                'class'=>"custom-control-input"
              ))
              ?>
          <span class="custom-control-label"> <?php echo Yii::t("default","live")?></span></label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Minimum Payout Amount")?> (<?php echo Yii::app()->functions->adminCurrencySymbol();?>)</label>
          <?php 
            echo CHtml::textField('wd_paypal_minimum',yii::app()->functions->getOptionAdmin('wd_paypal_minimum'),array(
             'class'=>"numeric_only form-control"
            ));
            ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Paypal User")?></label>
          <?php 
            echo CHtml::textField('wd_paypal_mode_user',
              Yii::app()->functions->getOptionAdmin('wd_paypal_mode_user')
              ,array(
                'class'=>"form-control"
              ))
              ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Paypal Password")?></label>
          <?php 
            echo CHtml::textField('wd_paypal_mode_pass',
              Yii::app()->functions->getOptionAdmin('wd_paypal_mode_pass')
              ,array(
                'class'=>"form-control"
              ))
              ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Paypal Signature")?></label>
          <?php 
            echo CHtml::textField('wd_paypal_mode_signature',
              Yii::app()->functions->getOptionAdmin('wd_paypal_mode_signature')
              ,array(
                'class'=>"form-control"
              ))
              ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Bank")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group"> <?php echo CHtml::checkBox('wd_bank_deposit',
          yii::app()->functions->getOptionAdmin('wd_bank_deposit')==2?true:false,
          array(
           'class'=>"filled-in",
           'value'=>2
          ))?>
          <label for="wd_bank_deposit"><?php echo t("Enabled Bank Transfer")?></label>
        </div>
        <div class="form-group"> <?php echo t("Bank Fields")?>
          <label class="custom-control custom-radio"> <?php echo CHtml::radioButton('wd_bank_fields',
            yii::app()->functions->getOptionAdmin('wd_bank_fields')=="default"?true:false,array(
              'class'=>"custom-control-input",
              'value'=>"default"
              ))?> <span class="custom-control-label"><?php echo t("Use Default")?></span></label>
          <label class="custom-control custom-radio"> <?php echo CHtml::radioButton('wd_bank_fields',
            yii::app()->functions->getOptionAdmin('wd_bank_fields')=="au"?true:false,array(
              'class'=>"custom-control-input",
              'value'=>"au"
              ))?> <span class="custom-control-label"><?php echo t("Use Australia Bank Fields")?></span></label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Minimum Payout Amount")?> (<?php echo Yii::app()->functions->adminCurrencySymbol();?>)</label>
          <?php 
            echo CHtml::textField('wd_bank_minimum',yii::app()->functions->getOptionAdmin('wd_bank_minimum'),array(
             'class'=>"numeric_only form-control"
            ));
            ?>
          <span style="padding-left:10px;"> </span> 
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Payout Email Template")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo t("Subject")?>:</label>
          <?php 
            echo CHtml::textField('wd_template_payout_subject',$wd_template_payout_subject,array(
             'class'=>"form-control"
            ));
            ?>
        </div>
        <div class="form-group">
          <?php 
            echo CHtml::textArea('wd_template_payout',
              yii::app()->functions->getOptionAdmin('wd_template_payout')==""?$payoutRequest:yii::app()->functions->getOptionAdmin('wd_template_payout')
              ,array(
               'class'=>'summernote'
             ))
             ?>
        </div>
        <p><?php echo t("Available Tags")?>:</p>
        <ul>
          <li class="badge badge-primary">{<?php echo t("merchant-name")?>}</li>
          <li class="badge badge-primary">{<?php echo t("payment-method")?>}</li>
          <li class="badge badge-primary">{<?php echo t("payout-amount")?>}</li>
          <li class="badge badge-primary">{<?php echo t("account")?>}</li>
          <li class="badge badge-primary">{<?php echo t("cancel-date")?>}</li>
          <li class="badge badge-primary">{<?php echo t("cancel-link")?>}</li>
          <li class="badge badge-primary">{<?php echo t("process-date")?>}</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Payment Process Email Template")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo t("Subject")?>:</label>
          <?php 
            echo CHtml::textField('wd_template_process_subject',$wd_template_process_subject,array(
             'class'=>"form-control"
            ));
            ?>
        </div>
        <div class="form-group">
          <?php 
            echo CHtml::textArea('wd_template_process',
              yii::app()->functions->getOptionAdmin('wd_template_process')==""?$payoutProcess:yii::app()->functions->getOptionAdmin('wd_template_process')
              ,array(
               'class'=>'summernote'
             ))
             ?>
        </div>
        <p><?php echo t("Available Tags")?>:</p>
        <ul>
          <li class="badge badge-primary">{<?php echo t("merchant-name")?>}</li>
          <li class="badge badge-primary">{<?php echo t("payment-method")?>}</li>
          <li class="badge badge-primary">{<?php echo t("payout-amount")?>}</li>
          <li class="badge badge-primary">{<?php echo t("acoount")?>}</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
<script type="text/javascript">
  document.getElementById('wd_days_process').onkeypress = function (e) 
  {
    if (e.keyCode === 46 && this.value.split('.').length > 1) 
    {
      return false;
    }
  }
  document.getElementById('wd_paypal_minimum').onkeypress = function (e) 
  {
    if (e.keyCode === 46 && this.value.split('.').length > 1) 
    {
      return false;
    }
  }
  document.getElementById('wd_bank_minimum').onkeypress = function (e) 
  {
    if (e.keyCode === 46 && this.value.split('.').length > 1) 
    {
      return false;
    }
  }
  
</script>