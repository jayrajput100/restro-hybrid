<?php 
$merchant_id=Yii::app()->functions->getMerchantID();
$merchant_notify_email=Yii::app()->functions->getOption("merchant_notify_email",$merchant_id);
$enabled_alert_notification=Yii::app()->functions->getOption("enabled_alert_notification",$merchant_id);
$enabled_alert_sound=Yii::app()->functions->getOption("enabled_alert_sound",$merchant_id);

$merchant_info=Yii::app()->functions->getMerchantInfo();
$merchant_info=(array)$merchant_info[0];
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Enabled Alert Settings")?></h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','AlertSettings')?>
          
          <div class="form-group">
            
            <?php 
            echo CHtml::checkBox('enabled_alert_notification',
              $enabled_alert_notification==1?true:false
              ,array('value'=>1,'class'=>"filled-in"))
              ?><label for="enabled_alert_notification"><?php echo Yii::t("default","Disabled Email Alert Notification")?>?</label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Email address")?></label>
              <?php 
              echo CHtml::textField('merchant_notify_email',$merchant_notify_email,array(
                'class'=>"form-control"
              ))
              ?>
              <p class="text-muted"><?php echo Yii::t("default","Email address of the person who will receive if there is new order. Multiple email must be separated by comma.")?></p>
            </div>
            <div class="form-group">
              
              <?php 
              echo CHtml::checkBox('enabled_alert_sound',
                $enabled_alert_sound==1?true:false
                ,array('value'=>1,'class'=>"filled-in"))
                ?><label for="enabled_alert_sound"><?php echo Yii::t("default","Disabled sounds alert")?>?</label>
                <p class="text-muted"><?php echo Yii::t("default","Play alert sounds when there is new order")?></p>
              </div>
              
              <?php if ($merchant_info['merchant_type']==3):?>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Invoice Email addres")?></label>
                  <?php 
                  echo CHtml::textField('merchant_invoice_email',
                    getOption($merchant_id,'merchant_invoice_email')
                    ,array(
                      'class'=>"form-control"
                    ))
                    ?>
                    <p class="text-muted"><?php echo Yii::t("default","Email address that will receive invoice")?></p>
                  </div>
                <?php endif;?>
                
                
                
                <div class="form-group">
                  <label class="control-label"><?php echo t("Order cancel request notification")?></label>
                  <?php 
                  echo CHtml::textField('merchant_cancel_order_email',
                    getOption($merchant_id,'merchant_cancel_order_email')
                    ,array(
                      'class'=>"form-control"
                    ))
                    ?>
                    <p class="text-muted"><?php echo t("Email address that will receive order request cancelation")?></p>
                  </div>

                  <div class="form-group">
                    <label class="control-label"></label>
                    <?php 
                    echo CHtml::textField('merchant_cancel_order_phone',
                      getOption($merchant_id,'merchant_cancel_order_phone')
                      ,array(
                        'class'=>"form-control",
                        'onkeypress'=>"return onlyNumbers();",
                        'maxlength'=>'12'
                      ))
                      ?>
                      <p class="text-muted"><?php echo t("Phone number that will receive order request cancelation")?></p>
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
