<?php 
  $waiter_data  = Yii::app()->functions->getStaffWaiterName();
  $merchant_id  = Yii::app()->functions->getMerchantId();
  $waiter_id    = $waiter_data['staff_mgmt_id'];
  $waiter_order = Yii::app()->functions->get_Order_Waiter_ScreenWise($waiter_id,$merchant_id);
?>
<!-- <meta http-equiv="refresh" content="30"/> -->
<main class="cd-main-content">
<div class="container-fluid">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex no-block">
            <div class="card-details">
              <span><i class="fa fa-square text-info"></i> Crossed 5 Min</span>
              <span><i class="fa fa-square text-warning"></i> Crossed 10 Min</span>
              <span><i class="fa fa-square text-danger"></i> Crossed 15 Min</span>
            </div>
            <div class="ml-auto">
              <div class="col-lg-12">
                <div class="input-group cd-filter-content">
                  <input type="search" class="form-control" id="Search_Food_Item_Text" placeholder="search order id or customer name">
                  <div class="input-group-append">
                    <span class="input-group-text btn-info text-white" id="basic-addon2"><i class="fa fa-search"></i></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php //echo "<pre>"; print_r($waiter_order);?>
        <div class="cd-gallery card-body">
          <div class="row" id="item">
            <?php if(is_array($waiter_order) && count($waiter_order) >=1) { ?>
            <?php foreach ($waiter_order as $key => $value) { ?>
            <?php $order = $value['sub_items'] ?>
            <div class="mix <?php print_r($value['order_id']);?> <?php print_r($value['client_name']);?> col-lg-6 col-xlg-6 ">
              <div id="order_status<?php print_r($value['order_id']);?>" >
                <div class="card-header">
                  <b class="text-white"> <?php print_r($value['order_id']);?> || <?php print_r($value['trans_type']);?> </b>
                  <b class="text-white"> [ <?php print_r($value['main_status']);?> ] </b>
                  <b class="text-white"> <?php print_r($value['client_name']);?> </b>
                  <span class="label label-light-inverse float-right timer" id="my_time_interval_<?php print_r($value['order_id']);?>"></span>
                </div>
                <div class="card-body" style="padding:0.0rem;">
                  <div class="table-responsive">
                    <table id="table_status<?php print_r($value['order_id']);?>">
                      <thead>
                        <tr>
                          <th>#Item</th>
                          <th>Kitchen</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if(is_array($order) && count($order) >=1) { ?>
                        <?php foreach ($order as $key_i => $val_i) { ?>
                        <tr>
                          <?php $status_color;
                            if($val_i['item_status'] == 'not_ready')
                            {
                              $status_color = 'fa fa-check-circle';
                            }
                            else if($val_i['item_status'] == 'in_preparation')
                            {
                              $status_color = 'fa fa-check-circle text-warning';
                            }
                            else if($val_i['item_status'] == 'ready')
                            {
                              $status_color = 'fa fa-check-circle text-info';
                            }
                            else if($val_i['item_status'] == 'served')
                            {
                              $status_color = 'fa fa-check-circle text-success';
                            }?>
                          <td>
                            <i style="margin-left:15px;" class="<?php print_r($status_color);?>"></i>
                            <?php print_r($val_i['qty']);?> X <?php print_r($val_i['item_name']);?>
                          </td>
                          <td class="text-wrap"><?php print_r($val_i['kitchen_name']);?></td>
                          <td>
                            <?php if($val_i['item_status']=='ready') { ?>
                            <button type="button" id="btn_served_<?php print_r($value['order_id']);?><?php print_r($val_i['item_id']);?>" class="btn waves-effect waves-light btn-sm btn-warning" onClick="Serve_By_Waiter_Click('<?php print_r($value['order_id']);?>','<?php print_r($val_i['item_id']);?>','<?php print_r($val_i['order_detail_id']);?>','<?php print_r($value['main_status']);?>','<?php print_r($val_i['item_status']);?>')">Serve</button>
                            <?php } else if($val_i['item_status']=='served'){ ?>
                            Served
                            <?php } else { if ($val_i['item_status'] == 'not_ready') { ?>
                            Not Ready
                            <?php } else if ($val_i['item_status'] == 'in_preparation') { ?>
                            Preparing
                            <?php } } ?>
                          </td>
                        </tr>
                        <?php } ?>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <script type="text/javascript">
              (function() {
                setInterval(function() {
                  var currentdate = new Date(); 
                  var diff_time;
                  var datetime = "Last Sync: " + currentdate.getFullYear() + "/"
                  + (currentdate.getMonth()+1)  + "/" 
                  + currentdate.getDate() + " @ "  
                  + currentdate.getHours() + ":"  
                  + currentdate.getMinutes() + ":" 
                  + currentdate.getSeconds();
              
                  var datetime = moment(datetime).format('YYYY/MM/DD HH:mm:ss'); 
                  var Item_date = '<?php print_r($value['date_created']);?>';
                  var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');
                  if (item_time != 'Invalid date') {
                    diff_time = moment.utc(moment(datetime, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
                    $("#my_time_interval_"+'<?php print_r($value['order_id']);?>').html(diff_time);
                    var a = diff_time.split(':'); // split it at the colons
                    // minutes are worth 60 seconds. Hours are worth 60 minutes.
                    var seconds = (+a[0]) * 60 * 60 + (+a[1]) * 60 + (+a[2]);
                    var sec_0 = 0; //5 min 
                    var sec_300 = 300; //5 min
                    var sec_600 = 600; //10 min
                    var sec_900 = 900; //15 min
              
                    if (seconds > sec_0 && seconds <= sec_300) {
                      $("#order_status" + '<?php print_r($value['order_id']);?>').addClass("card card-outline-inverse");
                      $("#table_status" + '<?php print_r($value['order_id']);?>').addClass("table color-table inverse-table");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("border", "1px dashed #2f3d4a");
                    } else if (seconds >= sec_300 && seconds <= sec_600) {
                      $("#order_status" + '<?php print_r($value['order_id']);?>').removeClass("card card-outline-inverse");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').addClass("card card-outline-info");
              
                      $("#table_status" + '<?php print_r($value['order_id']);?>').removeClass("table color-table inverse-table");
                      $("#table_status" + '<?php print_r($value['order_id']);?>').addClass("table color-table info-table");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("border", "1px dashed #1976d2");
              
                    } else if (seconds >= sec_600 && seconds <= sec_900) {
                      $("#order_status" + '<?php print_r($value['order_id']);?>').removeClass("card card-outline-info");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').addClass("card card-outline-warning");
              
                      $("#table_status" + '<?php print_r($value['order_id']);?>').removeClass("table color-table info-table");
                      $("#table_status" + '<?php print_r($value['order_id']);?>').addClass("table color-table warning-table ");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("border", "1px dashed #ffb22b");
              
                    } else if (seconds >= sec_900) {
                      $("#order_status" + '<?php print_r($value['order_id']);?>').removeClass("card card-outline-warning");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').addClass("card card-outline-danger");
              
                      $("#table_status" + '<?php print_r($value['order_id']);?>').removeClass("table color-table warning-table");
                      $("#table_status" + '<?php print_r($value['order_id']);?>').addClass("table color-table danger-table");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("");
                      $("#order_status" + '<?php print_r($value['order_id']);?>').css("border", "1px dashed #ef5350");
                    }
              
                  }else{
              
                  }
              
                  
                }, 999);
              })();
            </script>
            <?php } ?>
            <?php } else {?>
            <div class="col-lg-12 col-xlg-12">
              <div class="alert alert-warning">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                <h3 class="text-warning"><i class="fa fa-exclamation-triangle"></i> Warning</h3>
                <h4>Not have any order found...</h4>
              </div>
            </div>
            <?php } ?>
          </div>
          <div class="cd-fail-message">
            <div class="col-lg-12 col-xlg-12">
              <div class="alert alert-warning">
                <h3 class="text-warning"><i class="fa fa-exclamation-triangle"></i> No results found...</h3> 
              </div>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="status-details">
            <span><i class="fa fa-check-circle"></i> Not Ready</span> 
            <span><i class="fa fa-check-circle text-warning"></i> In Preperation</span>
            <span><i class="fa fa-check-circle text-info"></i> Ready to Served</span>
            <span><i class="fa fa-check-circle text-success"></i> Served</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</main>
<style type="text/css">
  .table th, .table td{
    padding:0.29rem;
  }
  table{
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
</style>
<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript">
    function Serve_By_Waiter_Click(order_id,item_id,kot_item_id,order_status,item_status)
    {
      var params="action=By_Waiter_Item_Click&currentController=merchant";
      params+="&order_id=" + order_id;
      params+="&item_id=" + item_id;
      params+="&kot_item_id=" + kot_item_id;
      params+="&order_status=" + order_status;
      params+="&item_status=" + item_status;
      
      $.ajax(
      { 
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',       
        success: function(data)
        {
          location.reload();
        },
        error:function(data)
        {
          alert("error");       
        }  
      });
    }
</script>

