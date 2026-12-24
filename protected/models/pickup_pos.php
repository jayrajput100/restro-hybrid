<?php
  $CustomerDetail=Yii::app()->functions->getCustomerByName($this->data['contact_no']);
?>
<form id="frm-select_pickup" class="form-horizontal" method="post">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <?php echo CHtml::hiddenField('action',"Selectpickup")?>
        <?php echo CHtml::hiddenField('client_id',$CustomerDetail[0]['client_id'])?>
        <?php echo CHtml::hiddenField('contact_phone',$CustomerDetail[0]['contact_phone'])?>
        <?php echo CHtml::hiddenField('client_name',$CustomerDetail[0]['first_name'].' '.$CustomerDetail[0]['last_name']);?>
        <?php echo CHtml::hiddenField('order_type','pickup');?>
        <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo t("Pick up")?> </h4>
        <span class="time card-dark label" id="demo"></span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
      </div>
      <div class="row">
        <label class="modal-title ribbon ribbon-default ribbon-right m-r-40"><?php print_r($CustomerDetail[0]['first_name'].' '.$CustomerDetail[0]['last_name']);?>
        </label> 
      </div>
      <div class="model-body">
        <div class="tab-content" id="tab_table">
          <div class="row m-t-20">
            <div class="col-md-12">
              <div class="col-lg-3 col-md-6 m-b-20">
                <div class="card btn-outline-info">
                  <div class="card-header">
                    <input value="<?php print_r($CustomerDetail[0]['client_id']);?>" class="with-gap radio-col-deep-orange" type="radio" name="select_pickup_id" id="<?php print_r($CustomerDetail[0]['client_id'])?>">
                    <label for="<?php print_r($CustomerDetail[0]['client_id']);?>">
                      <h4 class="font-medium text-center" style="color:#000000;line-height: 26px;">
                        <?php print_r($CustomerDetail[0]['first_name'].' '.$CustomerDetail[0]['last_name']);?>
                      </h4>
                    </label>
                  </div>
                  <div class="card-body">
                    <div class="gaugejs-box text-center">
                      <img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/pickup.png">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="back_customer_order" class="btn btn-info waves-effect text-left btn-sm">change Order Type</button>
        <button type="button" id="select_pickup_id" class="btn btn-info waves-effect text-left btn-sm">Select Pickup</button>
        <button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</form>
<!-- <script type="text/javascript">
  if('<?php echo trim($getFloordata[0]['floor_id']);?>'){
      //$(this).find("li#1 > a#<?php echo trim($getFloordata[0]['floor_name']);?>").addClass("nav-link active show");
      var menulink  = "javascript:;";
      var menuclass = "click_tab_id";
      var menurel   = '<?php echo trim($getFloordata[0]['floor_id']);?>';
      var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
      $("#javascript").append(link);
      $(link.click());
    }
  
  $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    var target    = $(e.target).attr("rel"); // activated tab
    var menulink  = "javascript:;";
    var menuclass = "click_tab_id";
    var menurel   = target;
    var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  });
  </script> -->