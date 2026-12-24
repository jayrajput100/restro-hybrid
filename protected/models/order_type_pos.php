<?php
session_start();

$client_id_now;

if(isset($this->data['contact_no']))
{
  $client_id_now = Yii::app()->functions->ClientId_By_Mobile($this->data['contact_no']);
}
else if(isset($this->data['client_id_get']))
{
  $client_id_now = $this->data['client_id_get'];
}

if((isset($this->data['var_type'])) && (isset($this->data['var_value'])))
{
  if($this->data['var_type']=='contact_phone')
  {
    $client_id_now = Yii::app()->functions->ClientId_By_Mobile($this->data['var_value']);
  }
  else if($this->data['var_type']=='client_id')
  {
    $client_id_now = $this->data['var_value'];
  }
}

$address_data = Yii::app()->functions->getCustomerAddress($client_id_now);

function convertToObject($data)
{
  $object = new stdClass();

  foreach ($data as $key => $value) 
  {
    if (is_array($value))     
    {
      $value = convertToObject($value);
    }
    $object->$key = $value;
  }

  return $object;
}

$obj = convertToObject($address_data);

?>

<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <form class="frm-customer" id="frm-customer" method="POST" onsubmit="return false;">
      <div class="modal-header">
        <input type="hidden" name="action" id="action" value="searchCustomer">
        <?php echo CHtml::hiddenField('client_id',$obj->{'0'}->{'client_id_get'})?>
        <?php echo CHtml::hiddenField('order_type','delivery_order')?>
        <?php echo CHtml::hiddenField('contact_phone',$obj->{'0'}->{'contact_phone'})?>
        <h4 class="modal-title ribbon ribbon-default" id="myModalLabel"><?php echo Yii::t("default","Order Types")?></h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
      </div>
      <div class="modal-body">
        <div class="row m-b-40">
          <label class="modal-title ribbon ribbon-default ribbon-right">
            <?php print_r($obj->{'0'}->{'first_name'}.' '.$obj->{'0'}->{'last_name'});?>
          </label>
        </div>
        <?php if(!isset($_SESSION['kr_waiter'])) { ?>
          <div class="row">
            <div class="col-md-4">
              <div class="card btn-outline-secondary">
                <div class="card-body">
                  <div class="gaugejs-box text-center">
                    <img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/table_order.png">
                  </div>
                </div>
                <div class="box b-t text-center"> 
                  <button type="button" onClick="viewDineinPOSDetails(event)" class="btn waves-effect waves-light btn-sm btn-info" id="<?php  echo $obj->{'0'}->{'client_id_get'} ?>" value="<?php  echo trim($obj->{'0'}->{'first_name'}) .' ' . trim($obj->{'0'}->{'last_name'});?>"><?php echo Yii::t("default"," Table Order")?></button>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card btn-outline-secondary">
                <div class="card-body">
                  <div class="gaugejs-box text-center">
                    <img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/delivery.png">
                  </div>
                </div>
                <div class="box b-t text-center"> 
                  <button name="deliver" id="deliver"  class="btn waves-effect waves-light btn-sm btn-info" onClick="delivery_order(event)"> <?php echo Yii::t("default"," Delivery")?></button>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card btn-outline-secondary">
                <div class="card-body">
                  <div class="gaugejs-box text-center">
                    <img alt="default" data-toggle="modal" data-target=".bs-example-modal-lg" class="model_img img-responsive" src="/restro_hybrid/assets/images/order_type/pickup.png">
                  </div>
                </div>
                <div class="box b-t text-center"> 
                  <button onClick="pickup_order(event)" class="btn waves-effect waves-light btn-sm btn-info" value="">
                    <?php echo Yii::t("default"," Pickup")?></button>
                  </div>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
  <script type="text/javascript">
    function viewDineinPOSDetails(event){
      event = (event) ? event : event;
      var charCode = (event.charCode) ? event.charCode : ((event.which) ? event.which : event.keyCode);
      var id =  document.getElementById('contact_phone').value;
      if (charCode == 1) {
        var menulink  = "javascript:;";
        var menuclass = "viewDineinPOSDetails";
        var menurel   = id;
        var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
        $("#javascript").append(link);
        $(link.click());
      }
    }
    function delivery_order(event){
      event = (event) ? event : event;
      var charCode = (event.charCode) ? event.charCode : ((event.which) ? event.which : event.keyCode);
      var id =  document.getElementById('contact_phone').value;
      if (charCode == 1){
        var menulink  = "javascript:;";
        var menuclass = "customer_address_detail";
        var menurel   = id;
        var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
        $("#javascript").append(link);
        $(link.click());
      }
    }
    function pickup_order(event){
      event = (event) ? event : event;
      var charCode = (event.charCode) ? event.charCode : ((event.which) ? event.which : event.keyCode);
      var id =  document.getElementById('contact_phone').value;
      //var id =  encodeURIComponent(document.getElementById('contact_phone').value);
      if (charCode == 1) {
        var menulink  = "javascript:;";
        var menuclass = "customer_pick_order";
        var menurel   = id;
        var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
        $("#javascript").append(link);
        $(link.click());
      }
    }
  </script>
