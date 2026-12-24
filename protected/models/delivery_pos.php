<?php
  session_start();
  
  $data = (array)Yii::app()->functions->getDeliveryAddress($this->data['contact_no']);
  
  $website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",$mtid); 
  $website_time_picker_format=Yii::app()->functions->getOption("website_time_picker_format",$mtid);
?> 
<form id="frm-select_delivery_address" class="frm-select_delivery_address" class="form-horizontal" method="post">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <?php echo CHtml::hiddenField('action','SelectDeliveryAddress')?>
        <?php echo CHtml::hiddenField('contact_phone',$data['client'][0]['contact_phone'])?>
        <?php echo CHtml::hiddenField('client_id_page',$data['client'][0]['client_id'])?>
        <?php echo CHtml::hiddenField('mobile_no_page',$data['client'][0]['contact_phone'])?>
        <?php echo CHtml::hiddenField('order_type_page','delivery');?>
        <?php echo CHtml::hiddenField('client_name_page',$data['client'][0]['name']);?>
        <h4 class="m-b-0 ribbon ribbon-default"><?php echo Yii::t("default","Delivery Address")?></h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
      </div>
      <div class="modal-body">
        <div class="row m-b-40">
          <label class="modal-title ribbon ribbon-default ribbon-right"><?php print_r($data['client'][0]['name']);?></label> 
        </div>
        <div class="row">
          <div class="col-lg-3 col-md-6 m-b-20">
            <div class="card card-info">
              <div class="card-header">
                <h6 class="font-medium text-center" style="color:#000000;font-size: 13px;">Add Address</h6>
              </div>
              <div class="card-body">
                <div class="gaugejs-box text-center">
                 <h2 class="add-ct-btn">
                  <button type="button" id="add_new_address" class="btn btn-circle btn btn-secondary b-0 waves-effect waves-light m-t-15  m-t-40 m-b-30"><i class="ti-plus"></i></button>
                </h2>
                </div>
              </div>
            </div>
          </div>
            <?php
              $currentDate       = date(DATE_RFC822);  
              $timezone          = Yii::app()->functions->getOption("merchant_timezone", $merchant_id); 
              $getBizztimezone   = Yii::app()->functions->getBusinnesHours($merchant_id); 
              $time_format       = Yii::app()->functions->getOptionAdmin("website_time_picker_format");
              $website_timezone  = Yii::app()->functions->getOptionAdmin("website_timezone");
              $mt_timezone       = Yii::app()->functions->getOption("merchant_timezone",$merchant_id);
              $currentDateTime   = FormatDateTime($currentDate);             
              $currentDateFormat = Yii::app()->functions->translateDate($currentDateTime);
            ?>
          <div class="col-lg-3 col-md-6 m-b-20">
            <div class="card card-info">
              <div class="card-header">
                <h6 class="font-medium" style="color:#000000;font-size: 13px;">Select Date and Time<?php print_r('('.$time_format. 'Hour)');?></h6>
              </div>
              <div class="card-body">
                <div class="gaugejs-box">
                  <div class="row m-b-20 m-l-5 m-r-5 m-t-5">
                    <div class="input-group">
                     <?php 
                     if($website_date_picker_format=="Y-MM-DD")
                     {
                      echo CHtml::textField('order_delivery_date',date("Y-m-d"),array('class'=>"form-control input-group date",'placeholder'=>"Y-MM-DD"));
                     } 
                     else if($website_date_picker_format=="MM-DD-Y")
                     {
                      echo CHtml::textField('order_delivery_date',date("m-d-Y"),array('class'=>"form-control input-group date",'placeholder'=>"MM-DD-Y"));
                     }
                     else if($website_date_picker_format=="DD-MM-Y")
                     {
                      echo CHtml::textField('order_delivery_date',date("d-m-Y"),array('class'=>"form-control input-group date",'placeholder'=>"DD-MM-Y"));
                     }
                     else if($website_date_picker_format=="Y-MMM-D")
                     {
                      echo CHtml::textField('order_delivery_date',date("Y-M-d"),array('class'=>"form-control input-group date",'placeholder'=>"Y-MMM-D"));
                     }
                     else if($website_date_picker_format=="MMM DD, Y")
                     {
                      echo CHtml::textField('order_delivery_date',date("M d, Y"),array('class'=>"form-control input-group date",'placeholder'=>"MMM DD, Y"));
                     }
                     ?>
                      <div class="input-group-append">
                        <span class="input-group-text"><i class="icon-calender"></i></span>
                      </div>
                    </div>
                  </div>
                  <div class="row m-b-20 m-l-5 m-r-5 m-t-5">
                    <div class="input-group">
                    <?php if($website_time_picker_format=="24") { 
                       echo CHtml::textField('order_delivery_time',date("H:i"),array('class'=>"form-control",'placeholder'=>"Check time"));
                    } else if($website_time_picker_format=="12") { 
                      echo CHtml::textField('order_delivery_time',date("h:i A"),array('class'=>"form-control",'placeholder'=>"Check time"));
                    } ?> 
                      <div class="input-group-append">
                        <span class="input-group-text"><i class="fa fa-clock-o"></i></span>
                      </div>
                  </div>
                </div>
                </div>
              </div>
            </div>
          </div>
          <?php if(is_array($data) && count($data)>=1){?>
            <?php foreach ($data as $k => $v) { ?>
              <?php if(is_array($v) && count($v)>=1){?>
                <?php foreach ($v as $key => $value) { ?>
                  <div class="col-lg-3 col-md-6 m-b-20">
                    <div class="card btn-outline-info">
                      <div class="card-body">
                        <input value="<?php print_r($value['id'].'|'.$k);?>" class="with-gap radio-col-deep-orange" type="radio" name="select_address" id="<?php print_r($value['id'].'_'.$k);?>">
                        <label for="<?php print_r($value['id'].'_'.$k);?>"></label>
                        <div class="gaugejs-box text-center">
                          <?php echo CHtml::hiddenField('multiple_client_id',$value['id']?$value['id']:'0'); ?>
                          <p><?php print_r($value['street']);?>,
                            <br><?php print_r($value['city']);?>
                            <br><?php print_r($value['state']);?>
                            <br><?php print_r($value['location_name']);?> - <?php print_r($value['zipcode']);?>
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php } ?>
              <?php } ?>
            <?php } ?>
          <?php } ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info waves-effect text-left btn-sm" id="back_customer_order" >
          Change Order Type
        </button>
        <button type="button" value="<?php echo Yii::t("default","Save")?>" id="select_delivery_address" class="btn btn-success btn-sm">
          Save
        </button>
        <button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">
          Close
        </button>
      </div>
    </div>
  </div>
</form>
<script type="text/javascript">
     $('#order_delivery_date').bootstrapMaterialDatePicker({
       weekStart: 0, 
       time: false,
       minDate: new Date(),
       format:'<?php echo $website_date_picker_format; ?>',
    });
    
  <?php if($time_format == '24'){ ?>
    $('#order_delivery_time').bootstrapMaterialDatePicker({ 
        format: 'HH:mm', 
        shortTime: false, 
        date: false 
      });
  <?php } else { ?>
    $('#order_delivery_time').bootstrapMaterialDatePicker({ 
        format: 'hh:mm A', 
        shortTime: true, 
        date: false 
      });
  <?php } ?>
</script> 


