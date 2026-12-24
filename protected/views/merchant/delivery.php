<!-- <?php
  $merchant_id=Yii::app()->functions->getMerchantId();
  echo CHtml::hiddenField('merchant_id',$merchant_id);
  echo CHtml::hiddenField('is_client_login',Yii::app()->functions->isClientLogin());
?>
1111 -->
<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h4 class="modal-title" id="myLargeModalLabel"><?php echo Yii::t("default","Select Order Type")?></h4>
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    </div>
    <div class="modal-body">
      <form class="frm-suspenditems" id="frm-suspenditems" method="POST" onsubmit="return false;">
        <input type="hidden" name="tbl"       id="tbl"       value="suspendorder">
        <input type="hidden" name="clear_tbl" id="clear_tbl" value="clear_tbl">
        <input type="hidden" name="whereid"   id="whereid"   value="order_id">
        <button class="btn btn-default btn-sm" onClick="forward()"><?php echo Yii::t("default"," Table Order")?></button>
        <button class="btn btn-default btn-sm" onClick="deliver()"><?php echo Yii::t("default"," Delivery")?></button>
        <button class="btn btn-default btn-sm" onClick="takepickup()"><?php echo Yii::t("default"," Pickup")?></button>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>