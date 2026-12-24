<?php
  $merchant_id       = Yii::app()->functions->getMerchantID();
  $getCustomerDetail = Yii::app()->functions->getCustomerByName($this->data['contact_no']);
  $getFloordata      = Yii::app()->functions->getFloorName($merchant_id);
?>
<form id="frm-select_dine_table" class="frm-select_dine_table" class="form-horizontal" method="post">
<div class="modal-dialog form-material">
  <div class="modal-content">
    <div class="modal-header">
      <?php echo CHtml::hiddenField('client_id',$getCustomerDetail[0]['client_id']); ?>
      <?php echo CHtml::hiddenField('contact_phone',$getCustomerDetail[0]['contact_phone']); ?>
      <?php echo CHtml::hiddenField('client_name',$getCustomerDetail[0]['first_name'].' '.$getCustomerDetail[0]['last_name']); ?>
      <?php echo CHtml::hiddenField('floorid_table_id',$this->data['floorid_table_id']); ?>
      <?php echo CHtml::hiddenField('floorid_table_seat',$this->data['floorid_table_seat']); ?>
      <?php echo CHtml::hiddenField('order_type','dinein'); ?>

      <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo t("Table Seat")?></h4>
      <span class="time card-dark label" id="demo"></span>
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
    </div>
    <div class="modal-body">
      <div class="card-body p-t-0 p-b-0">
        <div class="form-group row m-b-20">
          <div class="col-sm-12">
            <input class="form-control" placeholder="table seat" required="required" type="text" value="" name="table_seat" id="table-seat" onkeypress="return onlyNumbers();"> 
          </div>
        </div>
        <div class="form-group row m-b-20">
          <div class="col-sm-12">
            <input class="form-control" placeholder="instruction" type="text" value="" name="dinein-instruction" id="dinein-instruction">  
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" value="<?php echo Yii::t("default","Save")?>" id="check-seat" class="btn btn-success btn-sm">Save</button>
      <button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
</form>

