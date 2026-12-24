<?php 
  $chef_data;
  $chef_id;
  $chefArray = json_decode($_SESSION['staff_chef'], true);
  
  if(is_array($chefArray) && count($chefArray) >= 1) 
  {
    $chef_data = $chefArray[0];
    $chef_id   = $chef_data['staff_mgmt_id'];
  }
  else
  {
    $msg = t("Login Failed. Either username or password is incorrect");
  }
  $merchant_id   = Yii::app()->functions->getMerchantId();
  $kitchen_id = Yii::app()->functions->getchefKitchenMasterID($chef_id);
  $chef_order    = Yii::app()->functions->getcheforder($kitchen_id,$merchant_id);
 
?>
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
  /*.card-body {
    padding: 0.0rem;
    }*/
  </style>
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
                    <input type="search" class="form-control" placeholder="search order">
                    <div class="input-group-append">
                      <span class="input-group-text btn-info text-white" id="basic-addon2"><i class="fa fa-search"></i></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="cd-gallery card-body">
            <div class="row" id="item">
              <?php if(is_array($chef_order) && count($chef_order) >=1) { ?>
                <?php foreach ($chef_order as $key => $value) { ?>
                  <?php $order = $value['sub_items'] ?>
                  <div class="mix col-lg-6 col-xlg-6" id="<?php print_r($value['trans_type']); ?> <?php print_r($value['order_id']);?> <?php print_r($value['main_status']); ?> <?php print_r($value['client_name']); ?>">
                    <div id="order_status<?php print_r($value['order_id']);?>" >
                      <div class="card-header">
                        <b class="text-white"> <?php print_r($value['order_id']);?> || <?php print_r($value['trans_type']);?> </b>
                        <b class="text-white"> [ <?php print_r($value['main_status']);?> ] </b>
                        <span class="label label-light-inverse float-right timer" id="my_time_interval_<?php print_r($value['order_id']);?>"></span>
                      </div>
                      <div class="card-body" style="padding:0.0rem;">
                        <div class="table-responsive">
                          <table id="table_status<?php print_r($value['order_id']);?>">
                            <thead>
                              <tr>
                                <th># Item</th>
                                <th>Ingredient</th>
                                <th>Kitchen</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php if(is_array($order) && count($order) >=1) { ?>
                                <?php foreach ($order as $key_i => $val_i) { ?>
                                  <?php $status_color; if($val_i['item_status'] == 'not_ready') {$status_color = 'fa fa-check-circle'; } else if($val_i['item_status'] == 'in_preparation') {$status_color = 'fa fa-check-circle text-warning'; } else if($val_i['item_status'] == 'ready') {$status_color = 'fa fa-check-circle text-info'; } else if($val_i['item_status'] == 'served') {$status_color = 'fa fa-check-circle text-success'; } ?>
                                  
                                  <?php if ($val_i['kitchen_id']==$kitchen_id) { ?>
                                    <tr>
                                      <td>
                                        <i style="margin-left:15px;" class="<?php print_r($status_color);?>"></i>
                                        <?php print_r($val_i['qty']);?> X <?php print_r($val_i['item_name']);?>
                                      </td>
                                      <td class="text-wrap">
                                        <?php $object   =  (object)($val_i['ingredients']);?>
                                        <?php foreach($object as $item){ ?>
                                          <?php if($item){?>
                                            <span class="sl-date label label-light-primary"><?php  print_r($item['ingredientName']);?></span><br/>
                                          <?php } ?> 
                                        <?php } ?>
                                      </td>
                                      <td class="text-wrap"><?php print_r($val_i['kitchen_name']);?></td>
                                      <td>
                                        <?php if ($val_i['item_status'] == 'not_ready') { ?>
                                          <button type="button"id="btn_cook_<?php print_r($value['order_id']);?><?php print_r($val_i['item_id']);?>"class="btn waves-effect waves-light btn-sm btn-warning" onClick="on_Item_Click('<?php print_r($value['order_id']);?>','<?php print_r($val_i['item_id']);?>','<?php print_r($val_i['order_detail_id']);?>','<?php print_r($value['main_status']);?>','<?php print_r($val_i['item_status']);?>','<?php print_r($val_i['food_category']);?>','<?php print_r($val_i['addon_id']);?>','<?php print_r($val_i['combo_id']);?>')">Cook</button>
                                        <?php } else if ($val_i['item_status'] == 'in_preparation') { ?>
                                          <button type="button"id="btn_cook_<?php print_r($value['order_id']);?><?php print_r($val_i['item_id']);?>"class="btn waves-effect waves-light btn-sm btn-warning" onClick="on_Item_Click('<?php print_r($value['order_id']);?>','<?php print_r($val_i['item_id']);?>','<?php print_r($val_i['order_detail_id']);?>','<?php print_r($value['main_status']);?>','<?php print_r($val_i['item_status']);?>','<?php print_r($val_i['food_category']);?>','<?php print_r($val_i['addon_id']);?>','<?php print_r($val_i['combo_id']);?>')">Ready</button>
                                        <?php } else if ($val_i['item_status'] == 'ready') { ?>
                                          Ready
                                        <?php } else if ($val_i['item_status'] == 'served') { ?>
                                          Served
                                        <?php } ?>
                                      </td>
                                    </tr> 
                                  <?php } else { ?>
                                    <tr>
                                      <td>
                                        <i style="margin-left:15px;" class="<?php print_r($status_color);?>"></i>
                                        <?php print_r($val_i['qty']);?> X <?php print_r($val_i['item_name']);?>
                                      </td>
                                      <td class="text-wrap">
                                        <?php $object   =  (object)($val_i['ingredients']);?>
                                        <?php foreach($object as $item){ ?>
                                          <?php if($item){?>
                                            <span class="sl-date label label-light-primary"><?php  print_r($item['ingredientName']);?></span><br/>
                                          <?php } ?> 
                                        <?php } ?>
                                      </td>
                                      <td class="text-wrap"><?php print_r($val_i['kitchen_name']);?></td>
                                      <td>
                                        <?php if ($val_i['item_status'] == 'not_ready') {?>
                                          Not Ready
                                        <?php } else if ($val_i['item_status'] == 'in_preparation') {?>
                                          Preparing
                                        <?php } else if ($val_i['item_status'] == 'ready') { ?>
                                          Ready
                                        <?php } else if ($val_i['item_status'] == 'served') { ?>
                                          Served
                                        <?php } ?>
                                        </td>
                                      </tr> 
                                    <?php } ?>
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

                        }
                        else
                        {
                          
                        }

                      }, 999);
                    })();
                  </script>
                <?php } ?>
              <?php } /*else { ?>
                  <div class="col-lg-12 col-xlg-12">
                    <div class="alert alert-warning">
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                      <h3 class="text-warning"><i class="fa fa-exclamation-triangle"></i> Warning</h3> 
                      <h4>Not have any order found...</h4>
                    </div>
                  </div>
              <?php }*/ ?>
            </div>
            <div class="cd-fail-message">
              <div class="col-lg-12 col-xlg-12">
                <div class="alert alert-warning">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                    <h3 class="text-warning"><i class="fa fa-exclamation-triangle"></i> Warning</h3> 
                    <h4>Not have any order found...</h4>                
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

  <!--<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>-->
  <script type="text/javascript">
    $(document).ready(function() 
    {
      var test_waiter_id='<?php print_r($waiter_id)?>';
      var html_val='';
      
      $("#waiter_wise_load").html(html_val);
      
      if(test_waiter_id!="")
      {
        waiterOrder(test_waiter_id);
      }
    });
  </script>
  <script type="text/javascript">
    function on_Item_Click(order_id,item_id,order_detail_id,order_status,item_status,food_category,addon_id,combo_id) 
    {
      busy(true);
      var params="action=On_Kitchen_Item_Click&currentController=merchant";
      params+="&order_id=" + order_id;
      params+="&item_id=" + item_id;
      params+="&order_detail_id=" + order_detail_id;
      params+="&order_status=" + order_status;
      params+="&item_status=" + item_status;
      params+="&food_category=" + food_category;
      params+="&addon_id=" + addon_id;
      params+="&combo_id=" + combo_id;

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

