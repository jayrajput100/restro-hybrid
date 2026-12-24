<?php
  session_start();
  $merchant_id = Yii::app()->functions->getMerchantID();
  $get_Order_Status = Yii::app()->functions->get_Order_Status($merchant_id);
?> 

<style>
  .table th, .table td
  {
    padding:0.29rem;
  }
</style>
<div class="modal-dialog modal-lg order-main-content" style="max-width: 95%;">

  <div class="modal-content">
     
    <div class="modal-header">
      <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo t("Order Status")?></h4>
      <div class="col-md-8 card-details">
        <span><i class="fa fa-square text-info"></i> Crossed 5 Min</span>
        <span><i class="fa fa-square text-warning"></i> Crossed 10 Min</span>
        <span><i class="fa fa-square text-danger"></i> Crossed 15 Min</span>
      </div>
      <div class="ml-auto">
        <div class="col-lg-12">
          <div class="input-group order-filter-content">
            <input type="search" id="status_order" class="form-control"  placeholder="Search Order">
            <div class="input-group-append">
              <span class="input-group-text btn-info text-white" id="basic-addon2"><i class="fa fa-search"></i></span>
            </div>
          </div>
        </div>
      </div>
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>

    </div>
    <div class="modal-body"> 
          
    <div class="order-gallery">
        <div class="row" id="orderitem">
          <?php if(!empty($get_Order_Status)) { ?>
            
              <!------------------ Start from here ----------------------------->
              <?php foreach ($get_Order_Status as $key => $value) { ?>
                <div class="ordermix col-md-4" order-filter="<?php print_r($value['order_id']);?>">  
                  <div id="order_status<?php print_r($value['order_id']);?>">
                        <input type="hidden" name="order_id" id="order_id[]" value="<?php print_r($value['order_id']);?>">
                        <input type="hidden" name="client_name" id="client_name[]" value="<?php print_r($value['client_name']);?>">
                        <input type="hidden" name="status" id="status[]" value="<?php print_r($value['status']);?>">
                        <input type="hidden" name="trans_type" id="trans_type[]" value="<?php print_r($value['trans_type']);?>">
                        <input type="hidden" name="time_interval" id="time_interval_<?php print_r($value['order_id']);?>" value="">

                        <div class="card-header">
                          <span class="label label-light-inverse float-right timer" id="my_time_interval_<?php print_r($value['order_id']);?>"></span>
                          <h5 class="m-b-0 text-white"><?php print_r($value['trans_type']);?>( # <?php print_r($value['order_id'].' - '.$value['status']);?>)</h5>
                        </div>
                        <div class="card-body">
                          <span class="card-subtitle op-1">
                            <i class="mdi mdi-account text-info"></i> 
                            <?php print_r($value['client_name'].' - '.$value['contact_phone']);?>
                          </span>
                          <div class="table-responsive">
                              <table id="table_status<?php print_r($value['order_id']);?>">
                                <?php if(isset($value['sub_items'])){$status_array=[]; foreach ($value['sub_items'] as $key_sub => $value_sub) { ?>
                                <tr>
                                  <td>
                                    <i style="margin-left:15px;" class="<?php print_r($value_sub['status_color']);?>"></i>
                                    <?php print_r($value_sub['qty']);?> X <?php print_r($value_sub['item_name']);?> 

                                    <?php 
                                    /*if($value_sub['food_category']=='addon_item')
                                    {
                                      $FoodItemName = Yii::app()->functions->get_foodnamebyid($value_sub['item_id']);
                                      print_r('(Addon)');
                                    }
                                    else if($value_sub['food_category']=='combo')
                                    {
                                      $OrderDet_ItemName = Yii::app()->functions->get_orddet_itemid($value_sub['item_id']);
                                      print_r('(Combo)');

                                    }*/
                                    ?>
                                </tr>
                                  <?php $status_array[] = $value_sub['item_status']; }  } ?>                
                              </table>
                          </div>
                          <div class="row">
                              <div class="button-group ml-auto m-r-10">
                                <?php if ($value['status'] == "Pending"){ ?>
                                  <div style="float:left;margin-left:5px;">
                                    <button type="button" id="order_cancel_pos_<?php print_r($value['order_id']);?>" class="btn waves-effect waves-light btn-sm btn-info" onclick="fun_order_cancel_pos(<?php print_r($value['order_id']);?>)">Delete Order</button>
                                  </div>
                                <?php }
                                else if ($value['status'] == "Approve"){ ?>
                                  <div style="float:left;margin-left:5px;">
                                    <button type="button" id="order_update_pos_<?php print_r($value['order_id']);?>" class="btn waves-effect waves-light btn-sm btn-warning" onclick="fun_order_update_pos(<?php print_r($value['order_id']);?>)">Modify Order</button>
                                  </div>
                                  <div style="float:left;margin-left:5px;">
                                    <button type="button" id="order_cancel_pos_<?php print_r($value['order_id']);?>" class="btn waves-effect waves-light btn-sm btn-info" onclick="fun_order_cancel_pos(<?php print_r($value['order_id']);?>)">Delete Order</button>
                                  </div>
                                <?php }
                                else if (($value['status'] == "OnGoing") || ($value['status'] != "Ready") || ($value['status'] != "Served"))
                                {
                                  ?>
                                  <div style="float:left;margin-left:5px;">
                                    <button type="button" id="order_update_pos_<?php print_r($value['order_id']);?>" class="btn waves-effect waves-light btn-sm btn-warning" onclick="fun_order_update_pos(<?php print_r($value['order_id']);?>)">Modify Order</button>
                                  </div>
                                <?php 
                                }
                                else if ($value['status'] == "Completed")
                                {
                                  ?>
                                  <div style="float:left;margin-left:5px;">
                                      <button type="button" id="order_final_payment_<?php print_r($value['order_id']);?>" class="btn waves-effect waves-light btn-sm btn-warning" onclick="fun_order_final_payment(<?php print_r($value['order_id']);?>)">Final Payment</button>
                                  </div>
                                <?php 
                                }
                                ?>
                              </div>
                          </div>
                        </div>
                  </div>
                </div>
                <?php } ?>
            
            <div class="col-md-12" id="order-fail-message" style="display:none;"> 
                <div class="alert alert-info">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                    <h3 class="text-info text-center"><i class="fa fa-exclamation-circle"></i> Order Not Found...</h3>
                </div>
            </div>
            <!------------------ End from here ----------------------------->
          <?php } else { ?>
            <div class="col-md-12">
                <div class="alert alert-info">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                  <h3 class="text-info"><i class="fa fa-exclamation-circle"></i> No order has been placed...</h3> This is an example top alert. You can edit what u wish. Aww yeah, you successfully read this important alert message. This example text is going to run a bit longer so that you can see how spacing within an alert works with this kind of content.
                </div>
            </div>
          <?php } ?>
        </div>
      <!--</div>-->
      <div class="modal-footer">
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
 
<?php if(!empty($get_Order_Status)) { ?>
  <!--<div id="modalmixitupjs">
  </div>-->
  <script type="text/javascript">
     <?php if(isset($get_Order_Status)){ ?>
      (function() {
        setInterval(function(){ 
          start();
        }, 200);
      })();
      <?php } ?>
    function start(){
      <?php if(isset($get_Order_Status)) {
        foreach ($get_Order_Status as $key => $value) {  ?>
          var diff_time;
         // var html;
          var order_id="<?php echo $value['order_id'] ?>";
          var newDate = new Date();
          var Item_date = "<?php echo $value['date_created'] ?>";
          var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');
          
          if (item_time != 'Invalid date') {
            diff_time = moment.utc(moment(newDate, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH:mm:ss");
            $("#my_time_interval_"+order_id).html(diff_time);

            $("#time_interval_"+order_id).val(diff_time);


            var a = diff_time.split(':'); // split it at the colons
            // minutes are worth 60 seconds. Hours are worth 60 minutes.
            var seconds = (+a[0]) * 60 * 60 + (+a[1]) * 60 + (+a[2]);

            var sec_0 = 0; //5 min 
            var sec_300 = 300; //5 min
            var sec_600 = 600; //10 min
            var sec_900 = 900; //15 min
            
            if (seconds > sec_0 && seconds <= sec_300) {
              $("#order_status"+order_id).addClass("card card-outline-inverse");
              $("#table_status"+order_id).addClass("table color-table inverse-table");
            }else if(seconds >= sec_300 && seconds <= sec_600) {
              $("#order_status"+order_id).removeClass("card card-outline-inverse");
              $("#order_status"+order_id).addClass("card card-outline-info");
              $("#table_status"+order_id).removeClass("table color-table inverse-table");
              $("#table_status"+order_id).addClass("table color-table info-table");
            }else if(seconds >= sec_600 && seconds <= sec_900) {
              $("#order_status"+order_id).removeClass("card card-outline-info");
              $("#order_status"+order_id).addClass("card card-outline-warning");
              $("#table_status"+order_id).removeClass("table color-table info-table");
              $("#table_status"+order_id).addClass("table color-table warning-table");
            }else if(seconds >= sec_900) {
              $("#order_status"+order_id).removeClass("card card-outline-warning");
              $("#order_status"+order_id).addClass("card card-outline-danger");
              $("#table_status"+order_id).removeClass("table color-table warning-table");
              $("#table_status"+order_id).addClass("table color-table danger-table");
            }
          } 
          else{
            diff_time = '00:00:00';
            html+='<input type="text" name="time_interval" id="time_interval[]" value='+diff_time+'>';

            $("#my_time_interval_"+order_id).html(diff_time);
            $("#time_interval_"+order_id).val(diff_time);
          } 
        <?php } ?> 
      <?php } ?> 
    }
    function fun_order_cancel_pos(order_id)
    {
      swal({   
        title: "Delete Order Confirm?3",   
        text: "Are you sure want to Delete order!",   
        type: "warning",   
        showCancelButton: true,   
        confirmButtonColor: "#DD6B55",   
        confirmButtonText: "Yes, clear it!",   
        cancelButtonText: "No, cancel plx!",   
        closeOnConfirm: true,   
        closeOnCancel: true 
      },
      function(isConfirm)
      {   
        if (isConfirm) 
        { 
          var params="action=Order_Delete_fun&currentController=merchant&order_id=" + order_id;

          $.ajax(
          { 
            type: "POST",
            url: ajax_url,
            data: params,
            dataType: 'json',       
            success: function(data)
            {
              if(data.code==1){
                uk_msg_warning('Order Deleted Successfully...');
                var params = "action=viewkitchenScreen&currentController=merchant&tbl=viewkitchenScreen";
                open_fancy_box(params);
              }
              else
              {
                uk_msg_warning('Order not deleted yet !'); 
              }
            },
            error:function(data)
            {
              alert("error");       
            }  
          });
        } 
        else 
        {  
          var msg = "Order not deleted yet !";
          uk_msg(msg);   
        } 
      });
    }
    function fun_order_update_pos(order_id)
    {
      var params = "action=update_order_function&currentController=merchant&update_order_id=" + order_id;
      
      $.ajax(
      { 
        async: true,
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',       
        success: function(data)
        {
          if(data.code==1)
          {
            location.reload();
          }
          else
          {
            uk_msg_warning(data.msg);
          }
        },
        error:function(data)
        {
          alert("error");       
        }  
      });
    }
  </script>
<?php } ?>

<script type="text/javascript">
  $(document).ready(function(){
    var delay = (function(){
      var timer = 0;
      return function(callback, ms){
        clearTimeout (timer);
          timer = setTimeout(callback, ms);
      };
    })();
     $(".order-filter-content input[type='search']").on("keyup", function() {
      delay(function(){
        var OrderText = $(".order-filter-content input[type='search']").val().toLowerCase();
        if ((OrderText.length) > 0) {
          var order_id_array = $("input[name*='order_id']");
          var client_name_array = $("input[name*='client_name']");
          var status_array = $("input[name*='status']");
          var trans_type_array = $("input[name*='trans_type']");
          var time_interval_array = $("input[name*='time_interval']");
          
          var orderfilter=[];
          var i=0;
          var html="";

          for(var p=0;p<order_id_array.length;p++) 
          {
            var order_id   = $(order_id_array[p]).val().toLowerCase();
            var client_name = $(client_name_array[p]).val().toLowerCase();
            var status   = $(status_array[p]).val().toLowerCase();
            var trans_type = $(trans_type_array[p]).val().toLowerCase();
            var time_interval = $(time_interval_array[p]).val().toLowerCase();
            
            if(order_id.match(OrderText) || client_name.match(OrderText) || status.match(OrderText) || trans_type.match(OrderText) || time_interval.match(OrderText))
            {
              orderfilter='[order-filter="' + order_id + '"]';
              //$matching =  $matching.add(orderfilter);
              $(orderfilter).show(200);
            }
            else
            {
              i++;
              orderfilter='[order-filter="' + order_id + '"]';
              //$matching =  $matching.not(orderfilter);
              $(orderfilter).hide(200);
            }
          }

          //$('.order-gallery #item').mixItUp('filter', $matching);

          if(order_id_array.length==i && i!==0)
          {
            $("#order-fail-message").show(200);
          }
          else
          {
            $("#order-fail-message").hide(200);
          }
        }
      }, 200 );
    });

    /*$('.order-gallery #orderitem').mixItUp({
        controls: {
          enable: false
        },
        selectors:{
          target:".ordermix"
        },
        callbacks: {
          onMixStart: function(){
            $('#orderitem').fadeIn(200);
            $('#order-fail-message').fadeOut(200);
          },
          onMixFail: function(){
            $('#orderitem').fadeOut(200);
            $('#order-fail-message').fadeIn(200);
          }
        }
    });

    var OrderText;
    var $matching = $();
    var orderdelay = (function(){
      var timer = 0;
      return function(callback, ms){
        clearTimeout (timer);
          timer = setTimeout(callback, ms);
      };
    })();
    $(".order-filter-content input[type='search']").keyup(function(){
      orderdelay(function(){
        OrderText = $(".order-filter-content input[type='search']").val().toLowerCase();
      
          if ((OrderText.length) > 0) {
            var order_id_array = $("input[name*='order_id']");
            var client_name_array = $("input[name*='client_name']");
            var status_array = $("input[name*='status']");
            var trans_type_array = $("input[name*='trans_type']");
            var time_interval_array = $("input[name*='time_interval']");
            
            var orderfilter=[];
            for(var p=0;p<order_id_array.length;p++) 
            {
              var order_id   = $(order_id_array[p]).val().toLowerCase();
              var client_name = $(client_name_array[p]).val().toLowerCase();
              var status   = $(status_array[p]).val().toLowerCase();
              var trans_type = $(trans_type_array[p]).val().toLowerCase();
              var time_interval = $(time_interval_array[p]).val().toLowerCase();
              
              if(order_id.match(OrderText) || client_name.match(OrderText) || status.match(OrderText) || trans_type.match(OrderText) || time_interval.match(OrderText))
              {
                filter='[order-filter="' + order_id + '"]';
                $matching =  $matching.add(filter);
              }
              else
              {
                filter='[order-filter="' + order_id + '"]';
                $matching =  $matching.not(filter);
              }
            }
            $('.order-gallery #orderitem').mixItUp('filter', $matching);
          }
          else {
            // resets the filter to show all item if input is empty
            $('.order-gallery #orderitem').mixItUp('filter', 'all');
          }
      }, 200 );
    });*/
  });
  /*****************************************************
    MixItUp - Define a single object literal 
    to contain all filter custom functionality
  ****************************************************
  var buttonFilter = {
      init: function(){},
  };*/
</script> 

