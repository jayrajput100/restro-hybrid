<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/tablebooking/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/tablebooking" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/tablebooking/Do/settings" class="btn btn-info waves-effect waves-light"><i class="fa fa-cog"></i> <?php echo Yii::t("default","Settings")?></a>
  </div>
</div>
<div class="spacer"></div>
<?php 
  $merchant_id=Yii::app()->functions->getMerchantID();
  $merchant_booking_alert=Yii::app()->functions->getOption("merchant_booking_alert",$merchant_id);
  $tp1=Yii::app()->functions->getOption("merchant_booking_approved_tpl",$merchant_id);
  $tp2=Yii::app()->functions->getOption("merchant_booking_denied_tpl",$merchant_id);
  if ( empty($tp1)){
    $tp1=EmailTPL::bookingApproved();
  }
  if ( empty($tp2)){
    $tp2=EmailTPL::bookingDenied();
  }

  $now      = date('Y-m-d');
/*  $no_show_time = Yii::app()->functions->getOption("no_show_time",$merchant_id);
  $pos_resreved_time = Yii::app()->functions->getOption("pos_resreved_time",$merchant_id);*/
  $subject  = Yii::app()->functions->getOption("merchant_booking_subject",$merchant_id);
  $sender                    = Yii::app()->functions->getOption("merchant_booking_sender",$merchant_id);
  $merchant_booking_receiver =Yii::app()->functions->getOption("merchant_booking_receiver",$merchant_id);
  $merchant_booking_tpl=Yii::app()->functions->getOption("merchant_booking_tpl",$merchant_id);
  
  $no_show_time      = Yii::app()->functions->getOption("no_show_time",$merchant_id);
  $pos_resreved_time = Yii::app()->functions->getOption("pos_resreved_time",$merchant_id);
  
  
  
  if (empty($merchant_booking_tpl)){
    $merchant_booking_tpl=EmailTPL::bookingTPL();
  }
  $merchant_booking_receive_subject=Yii::app()->functions->getOption("merchant_booking_receive_subject",$merchant_id);
  
  $days=Yii::app()->functions->getDays();
  
  $max_booked=Yii::app()->functions->getOption("max_booked",$merchant_id);
  if (!empty($max_booked)){
    $max_booked=json_decode($max_booked,true);
  }
  $fully_booked_msg=Yii::app()->functions->getOption("fully_booked_msg",$merchant_id)
  ?>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Add <?php print_r($pos_resreved_time) ?></h4>
</div>
<div class="card-body">
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','bookingAlertSettings')?>
  <h3 style="text-transform:capitalize;"><?php echo t("maximum tables that can be booked per day")?></h3>
  <div class="form-group">
    <?php if (is_array($days) && count($days)>=1):?>
    <ul class="country-state m-0 p-0">
      <?php foreach ($days as $key=>$val):?>
      <li class="m-1">
        <div class="left" style="width:100px;"><?php  echo t($val)?></div>
        <div class="left"><?php echo CHtml::textField("max_booked[$key]",
          isset($max_booked[$key])?$max_booked[$key]:''
          ,array('class'=>'form-control'))  ?></div>
        <div class="clear"></div>
      </li>
      <?php endforeach;?>
    </ul>
    <?php endif;?>
  </div>

  <div class="form-group">
    <?php 
      echo CHtml::hiddenField('hide_time','',
      array('class'=>"form-control"));
      ?>
  </div>

  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","No-Show Time")?> ( <?php echo Yii::t("default","Enter Time below 01:00:00")?> ) </label>
    <?php 
      echo CHtml::textField('no_show_time', $no_show_time,
      array('class'=>"form-control qaw_form_input3", 'placeholder'=>Yii::t("default","No-Show Time")));
      ?>
  </div>



  <div class="inline_divider">
    <input type="hidden" id="form_qa_callduration" class="qaw_form_input3 form-control" placeholder="00:00:00" maxlength="8" readonly>
  </div>


  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","POS Resreved Time")?></label>
    <?php 
      echo CHtml::textField('pos_resreved_time',$pos_resreved_time,
      array('class'=>"form-control",
            'placeholder'=>Yii::t("default","POS Resreved Time")));
      ?>
  </div>


  <div class="form-group">
    <?php 
      echo CHtml::checkBox('merchant_table_booking',
      Yii::app()->functions->getOption("merchant_table_booking",$merchant_id)=="yes"?true:false,
      array('value'=>"yes",'class'=>"filled-in"));
      echo '<label for="merchant_table_booking">Disabled Table Booking ? </label>'; 
      ?>  
  </div>
  <div class="form-group">
    <?php 
      echo CHtml::checkBox('accept_booking_sameday',
      getOption($merchant_id,'accept_booking_sameday')==2?true:false,
      array('class'=>"filled-in",'value'=>2));
      echo '<label for="accept_booking_sameday">Accept booking same day ? </label>'; 
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Fully booked message")?></label>
    <?php  echo CHtml::textArea('fully_booked_msg',$fully_booked_msg,array('class'=>'form-control')); ?>
  </div>
  <div class="form-group">
    <?php 
      echo CHtml::checkBox('merchant_booking_alert',$merchant_booking_alert==1?true:false,
      array('value'=>1,'class'=>"filled-in"));
      echo '<label for="merchant_booking_alert">Disabled Alert Notification ? </label>';
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Email address")?></label>
    <?php 
      echo CHtml::textField('merchant_booking_receiver',$merchant_booking_receiver,array(
       'class'=>"form-control",
       'data-validation'=>'email'
      ));
      ?>
  </div>
  <p style="padding-left:200px;" class="text-muted">
    <?php echo Yii::t("default","Email Address that will receive notification when there is new booking")?>.
  </p>
  <hr>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
