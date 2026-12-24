<?php
  $merchant_id=Yii::app()->functions->getMerchantID();
  $enabled=Yii::app()->functions->getOption('stripe_enabled',$merchant_id);
  $paymode=Yii::app()->functions->getOption('stripe_mode',$merchant_id);
  ?>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","stripe Settings")?></h4>
      </div>
      <div class="card-body">
        <div id="error-message-wrapper"></div>
        <form class="uk-form uk-form-horizontal forms" id="forms">
          <?php echo CHtml::hiddenField('action','stripeSettings')?>
          <div class="uk-form-row">
            <?php 
              echo CHtml::checkBox('stripe_enabled',
              $enabled=="yes"?true:false
              ,array(
                'value'=>"yes",
                'class'=>"filled-in"
              ))
              ?> 
              <label for="stripe_enabled"><?php echo Yii::t("default","Enabled Stripe")?>?</label>
          </div>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo Yii::t("default","Mode")?></label>
            <?php 
              echo CHtml::radioButton('stripe_mode',
              $paymode=="Sandbox"?true:false
              ,array(
                'value'=>Yii::t("default","Sandbox"),
                'class'=>"filled-in",
                'id'=>'Sandbox'
              ))
              ?>
              <label for="Sandbox"><?php echo Yii::t("default","Sandbox")?></label>
            <?php 
              echo CHtml::radioButton('stripe_mode',
              $paymode=="live"?true:false
              ,array(
                'value'=>Yii::t("default","live"),
                'class'=>"filled-in",
                'id'=>'live'
              ))
              ?>  
            <label for="live"><?php echo Yii::t("defau;t","live")?></label>
          </div>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo Yii::t("default","Card Fee")?></label>
            <?php 
              echo CHtml::textField('merchant_stripe_card_fee',
              getOption($merchant_id,'merchant_stripe_card_fee')
              ,array(
                'class'=>"uk-form-width-large form-control"
              ))
              ?>
          </div>
          <h3><?php echo Yii::t("default","Sandbox")?></h3>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo Yii::t("default","Test Secret key")?></label>
            <?php 
              echo CHtml::textField('sanbox_stripe_secret_key',
              Yii::app()->functions->getOption('sanbox_stripe_secret_key',$merchant_id)
              ,array(
                'class'=>"uk-form-width-large form-control"
              ))
              ?>
          </div>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo Yii::t("default","Test Publishable Key")?></label>
            <?php 
              echo CHtml::textField('sandbox_stripe_pub_key',
              Yii::app()->functions->getOption('sandbox_stripe_pub_key',$merchant_id)
              ,array(
                'class'=>"uk-form-width-large form-control"
              ))
              ?>
          </div>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo t("Webhooks Signing secret")?></label>
            <?php 
              echo CHtml::textField('merchant_sandbox_stripe_webhooks',
              getOption($merchant_id,'merchant_sandbox_stripe_webhooks')
              ,array(
                'class'=>"uk-form-width-large form-control"
              ))
              ?>
          </div>
          <h3><?php echo Yii::t("default","live")?></h3>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo Yii::t("default","Live Secret key")?></label>
            <?php 
              echo CHtml::textField('live_stripe_secret_key',
              Yii::app()->functions->getOption('live_stripe_secret_key',$merchant_id)
              ,array(
                'class'=>"uk-form-width-large form-control"
              ))
              ?>
          </div>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo Yii::t("default","Live Publishable Key")?></label>
            <?php 
              echo CHtml::textField('live_stripe_pub_key',
              Yii::app()->functions->getOption('live_stripe_pub_key',$merchant_id)
              ,array(
                'class'=>"uk-form-width-large form-control"
              ))
              ?>
          </div>
          <div class="uk-form-row">
            <label class="uk-form-label"><?php echo t("Webhooks Signing secret")?></label>
            <?php 
              echo CHtml::textField('merchant_live_stripe_webhooks',
              getOption($merchant_id,'merchant_live_stripe_webhooks')
              ,array(
                'class'=>"uk-form-width-large form-control"
              ))
              ?>
          </div>
          <h3><?php echo t("Webhooks endpoint")?></h3>
          <p>
            <?php echo Yii::t("default","Your webhook endpoint URL for stripe is [url] and add the event <b>checkout.session.completed</b>",array(
              '[url]'=>"<b>".websiteUrl()."/stripe/webhooks</b>"
              ))?>
          </p>
          <div class="uk-form-row">
            <label class="uk-form-label"></label>
            <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="uk-button uk-form-width-medium uk-button-success">
          </div>
        </form>
      </div>
    </div>
  </div>