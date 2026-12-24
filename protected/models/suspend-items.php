<?php
  session_start();
  $merchant_id = Yii::app()->functions->getMerchantID();
  $get_Hold_Order_Data = Yii::app()->functions->get_Hold_Order_Status($merchant_id);
?> 


<div class="modal-dialog modal-lg" style="max-width:94%;">
  <div class="modal-content">
    <div class="modal-header">
      <div class="text-left">
        <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo Yii::t("default","Hold Order : Today")?></h4>
      </div>
      <div class="text-right">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <div class="input-group">
          <input type="text" id="searchInputOrder" placeholder="Hold order . . ." title="Type in a name" class="form-control form-control-line m-t-0">
          <div class="input-group-append">
            <span class="input-group-text" id="basic-addon2"><i class="ti-search"></i></span>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-body">
      <form class="frm-suspenditems" id="frm-suspenditems" method="POST" onsubmit="return false;">
          <div class="row">
            <div class="col-md-12">
              <div class="vtabs customvtab">
                <ul class="nav nav-tabs tabs-vertical" role="tablist">
                  <li class="nav-item"> 
                    <a class="nav-link active" data-toggle="tab" rel="all" href="#all_dinein" role="tab">
                      <span class="hidden-sm-up"><i class="ti-home"></i></span> 
                      <span class="hidden-xs-down"><i class="mdi mdi-format-list-bulleted"></i> All</span> 
                    </a> 
                  </li>
                </ul>
                <div class="tab-content" style="background:none;border:none;">
                  <div class="tab-pane active" id="all_dinein" role="tabpanel">
                    <div class="row">
                      <?php if(is_array($getDineinOrder)){?>
                        <?php foreach($getDineinOrder as $key => $value) { ?>
                          <?php $getDineinItemOrder = Yii::app()->functions->getDineinItemOrder($merchant_id,$value['client_id'],$value['order_id']);?>
                          <div class="Delivery_Order col-lg-4 col-md-4 m-b-20" id="#<?php print_r($value['order_id']);?>">
                            <div class="card" style="background:url(../assets/images/background/user-bg.jpg) no-repeat center top">
                              <div class="card-body">
                                <div class="ribbon ribbon-bookmark ribbon-info"># <?php print_r($value['order_id']);?></div>
                                <span class="pull-right label label-warning text-inverse" id="<?php print_r($value['order_id']);?>"></span>
                                <div class="table-responsive m-t-30">
                                  <div class="container">
                                    <h6 class="card-title"><i class="mdi mdi-account text-card-title"></i> <?php print_r($value['client_name']);?> 
                                    <em style="color:#000;"> - <?php print_r($value['contact_phone']);?></em></h6>
                                  </div>
                                    <table class="table nowrap stylish-table">
                                      <thead>
                                        <tr>
                                          <th>Item</th>
                                          <th>Qty</th>
                                          <th>Status</th>
                                          <th>Kitchen</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <?php foreach ($getDineinItemOrder as $key => $item) { ?>
                                        <tr style="border-left:none;">
                                          <td><?php print_r($item['item_name']);?></td>
                                          <td><?php print_r($item['qty']);?></td>
                                          <td><?php print_r($item['item_status']);?></td>
                                          <td><?php print_r($item['kitchen_id']);?></td>
                                        </tr>
                                      <?php } ?>
                                      </tbody>
                                    </table>
                                </div>
                              </div>
                            </div>
                          </div>
                        <?php } ?>
                      <?php } else {?>
                        <div class="alert alert-info">
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                          <h3 class="text-info"><i class="fa fa-exclamation-circle"></i> No Dinein order has been placed...</h3> This is an example top alert. You can edit what u wish. Aww yeah, you successfully read this important alert message. This example text is going to run a bit longer so that you can see how spacing within an alert works with this kind of content.
                        </div>
                      <?php } ?>
                    </div>
                  </div>
                  <div class="tab-pane" id="pending" role="tabpanel">
                    <div class="row">
                      <div class="Delivery_Order col-lg-4 col-md-4 m-b-20" id="#587">
                        <div class="card card-inverse card-megna">
                          <div class="card-body">
                            <div class="ribbon ribbon-bookmark ribbon-default">587</div>
                            <span class="pull-right label label-warning text-inverse" id="">23 : 30 : 08</span>
                            <div class="table-responsive m-t-10">
                                <table class="table nowrap stylish-table">
                                  <thead>
                                    <tr>
                                      <th>Item</th>
                                      <th>Quantity</th>
                                      <th>Status</th>
                                      <th>Kitchen</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                          </div>
                        </div>
                      </div>
                      <div class="Delivery_Order col-lg-4 m-b-20" id="#457">
                        <div class="card card-inverse card-megna">
                          <div class="card-body">
                            <div class="ribbon ribbon-bookmark ribbon-default">Daily Sales</div>
                            <span class="pull-right label label-warning text-inverse" id="">23 : 30 : 08</span>
                            <div class="table-responsive m-t-10">
                                <table class="table nowrap stylish-table">
                                  <thead>
                                    <tr>
                                      <th>Item</th>
                                      <th>Quantity</th>
                                      <th>Status</th>
                                      <th>Kitchen</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                          </div>
                        </div>
                      </div>
                      <div class="Delivery_Order col-lg-4 col-md-4 m-b-20" id="#458">
                        <div class="card card-inverse card-megna">
                          <div class="card-body">
                            <div class="ribbon ribbon-bookmark ribbon-default">458</div>
                            <span class="pull-right label label-warning text-inverse" id="">23 : 30 : 08</span>
                            <div class="table-responsive m-t-10">
                                <table class="table nowrap stylish-table">
                                  <thead>
                                    <tr>
                                      <th>Item</th>
                                      <th>Quantity</th>
                                      <th>Status</th>
                                      <th>Kitchen</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                          </div>
                        </div>
                      </div>
                      <div class="Delivery_Order col-lg-4 col-md-4 m-b-20" id="#459">
                        <div class="card card-inverse card-megna">
                          <div class="card-body">
                            <div class="ribbon ribbon-bookmark ribbon-default">459</div>
                            <span class="pull-right label label-warning text-inverse" id="">23 : 30 : 08</span>
                            <div class="table-responsive m-t-10">
                                <table class="table nowrap stylish-table">
                                  <thead>
                                    <tr>
                                      <th>Item</th>
                                      <th>Quantity</th>
                                      <th>Status</th>
                                      <th>Kitchen</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                    <tr style="border-left:none;">
                                      <td>RumaliRoti</td>
                                      <td>4</td>
                                      <td>not_ready</td>
                                      <td>24</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane  p-20" id="running" role="tabpanel">2</div>
                </div>
              </div>
            </div>
          </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
<script type="text/javascript">
  $("#searchInputOrder").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $(".Delivery_Order").filter(function() {
      $(this).toggle($(this).attr('id').toLowerCase().indexOf(value) > -1)
    });
  });
</script>
<script type="text/javascript">
<?php if(!empty($get_Hold_Order_Data)){ ?>
    (function(){
      setInterval(function(){
        start();
      }, 999);
    })();
<?php } ?>
<?php if(!empty($get_Hold_Order_Data)){ ?>
  function start()
    {
      <?php if(isset($get_Hold_Order_Data)){?>
        <?php foreach ($get_Hold_Order_Data as $key => $value) { ?>
          var order_id  ="<?php echo $value['order_id'] ?>";
          var newDate   = new Date();
          var Item_date = "<?php echo $value['date_created'] ?>";
          var diff_time;
          var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');
            
          if (item_time != 'Invalid date'){
            diff_time = moment.utc(moment(newDate, "YYYY/MM/DD HH:mm:ss").diff(moment(item_time, "YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
            $("#my_time_interval_"+order_id).html(diff_time);
          } 
          else{
            diff_time = '00 : 00 : 00';
            $("#my_time_interval_"+order_id).html(diff_time);
          }
        <?php } ?> 
      <?php } ?>
    }
 <?php } ?>  
  function fun_order_cancel_pos(order_id){
    swal(
    {   
      title: "Delete Order Confirm?",   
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
          //async: true,
          type: "POST",
          url: ajax_url,
          data: params,
          dataType: 'json', 
                
          success: function(data)
          {
            if(data.code==1)
            {
              uk_msg_warning('Order Deleted Successfully...');
              
              var params = "action=viewSuspendItems&currentController=merchant&tbl=viewSuspendItems";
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
</script>