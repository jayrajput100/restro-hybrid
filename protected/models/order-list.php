<?php
  $merchant_id = Yii::app()->functions->getMerchantID();
  $data        = Yii::app()->functions->getTableOrderType();
?>
<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <form class="frm-suspenditems" id="frm-suspenditems" method="POST" onsubmit="return false;">
      <div class="modal-header">
        <input type="hidden" name="tbl"       id="tbl"       value="suspendorder">
        <input type="hidden" name="clear_tbl" id="clear_tbl" value="clear_tbl">
        <input type="hidden" name="whereid"   id="whereid"   value="order_id">
        <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
          <?php echo Yii::t("default","Select Order Type")?>
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
      </div>
      <div class="modal-body">
        <div class="row m-t-0">
          <div class="col-lg-4 col-md-8 m-b-20">
            <div class="card btn-outline-secondary">
              <div class="card-body">
                <div class="gaugejs-box text-center">
                  <img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/table_order.png">
                </div>
              </div>
              <div class="box b-t text-center"> 
                <button type="button" onClick="forward()" class="btn waves-effect waves-light btn-sm btn-info" id="<?php echo $data['client_id'] ?>"><?php echo Yii::t("default","Table Order")?></button>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-8 m-b-20">
            <div class="card btn-outline-secondary">
              <div class="card-body">
                <div class="gaugejs-box text-center">
                  <img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/delivery.png">
                </div>
              </div>
              <div class="box b-t text-center"> 
                <button type="button" class="btn waves-effect waves-light btn-sm btn-info" onClick="deliver()"> <?php echo Yii::t("default"," Delivery")?></button>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-8 m-b-20">
            <div class="card btn-outline-secondary">
              <div class="card-body">
                <div class="gaugejs-box text-center">
                  <img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/pickup.png">
                </div>
              </div>
              <div class="box b-t text-center"> 
                <button type="button" class="btn waves-effect waves-light btn-sm btn-info" onClick="takepickup()"><?php echo Yii::t("default","Pickup")?></button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class=" btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>
<script type="text/javascript">
  function forward(){
    //location.href = "<?php echo Yii::app()->request->baseUrl; ?>/merchant/tables";
    var params = "action=viewTablesOrder&currentController=merchant&tbl=viewTablesOrder";
    open_fancy_box(params);
  }
  function deliver(){
      var url  = '<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos';
      var form = $('<form action="' + url + '" method="post">' + '<input type="hidden" id="id" name="order_type" value="delivery"/>'  + '<input type="hidden" id="id" name="order_type" value="delivery"/> ' + '</form>');
      $('body').append(form);
      $(form).submit();
    }
  function takepickup(){
    var url = '<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos';
    var form = $('<form action="' + url + '" method="post">' + '<input type="hidden" id="pickup_order_type" name="pickup_order_type" value="pickup" />' + '</form>');
    $('body').append(form);
    $(form).submit();
  }
</script>