
<div id="proContainer">
  <div id="ajaxproducts">
    <div id="proajax">
      <div class="col-xs-12">
        <h2 style="color:black"><strong>Chef Screen</strong></h2>
        <?php $item=Yii::app()->functions->get_kot_item_status();?>
        <?php if(isset($item)) {?>
          <?php foreach($item as $key => $value) { ?>
            <?php $kot_order=Yii::app()->functions->get_chef_Order($value['order_id']);?>
              <?php if(isset($kot_order)){?>

                  <?php 
                    date_default_timezone_set('Asia/Kolkata');
                    $order_time   = $kot_order[0]['process_time'];
                    $current_time = date('Y-m-d H:i:s');
                    $to_time      = new DateTime($order_time);
                    $from_time    = new DateTime($current_time); 
                    $interval     = date_diff($from_time,$to_time);
                  ?>
                <table id="chef_table" style="width:50%" class="table items table-bordered table-condensed" aria-describedby="table_list_info">
                  <thead>
                    <tr style="background:#0d752b;font-weight:bold;">
                      <th>Order Id - <?php echo $kot_order[0]['kot_order_id'];?></th>
                      <th colspan="2">Kitchen Order Id - <?php echo $kot_order[0]['order_id'];?></th>
                      <th><i class="fa fa-clock-o"></i> <?php echo $interval->h.':'.$interval->i.':'.$interval->s; ?></th>
                    </tr>
                    <tr role="row">
                      <th style="text-align:center;color:black">Item Name</th>
                      <th style="text-align:center;color:black">Total Qty</th>
                      <th style="text-align:center;color:black">Status</th>
                      <th style="text-align:center;color:black">Action</th>
                    </tr>
                  </thead>
                  <body>
                    <?php 
                    
                    foreach($kot_order as $key=> $tbl)
                      {
                        
                        //fetch chef_id from item table
                        $fetch_chef_id=Yii::app()->functions->get_chef_id($tbl['item_id']); 
                        //print_r($fetch_chef_id['chef_id']);
                        ?>
                      <div class="row">
                        <tr class="<?php echo $tbl['item_status']?>">
                          <td style="text-align:center;"><?php echo $tbl['item_name'];?></td>
                          <td style="text-align:center;"><?php echo ($tbl['completed_qty'])?$tbl['completed_qty'].'/'.$tbl['qty']:'0/'.$tbl['qty'];?></td>
                          <td style="text-align:center;"><?php echo $tbl['item_status'];?></td>
                          <td style="text-align:center;">
                            <?PHP if($tbl['item_status'] == "Assign"){?>
                              <button type="button" style="width:60%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-'.$fetch_chef_id['chef_id'] ?>" onclick="button_event(this.id)">
                                <strong><?php $tbl['item_id'] ?>Accept</strong>
                              </button>
                             

                             


                            <?php } ?>
                            <?PHP if($tbl['item_status'] == "Accept"){?>
                              <button type="button" style="width:60%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-'.$tbl['qty'].'-'.$fetch_chef_id['chef_id'] ?>" onclick="button_event(this.id)">
                                <strong><?php $tbl['item_id'] ?>Prepared</strong>
                              </button>

                              <button type="button"  style="width:15%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-1-'.$fetch_chef_id['chef_id'] ?>" onclick="add_qty(this.id)">
                                <strong>+1</strong>
                              </button>
                             <button type="button"  style="width:15%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl[' item_status'].'-1-'.$fetch_chef_id['chef_id'] ?>"
                              onclick="deduct_qty(this.id)" 
                              >
                                <strong>-1</strong>
                              </button> 
                            <?php } ?>
                            <?PHP if($tbl['item_status'] == "Processing"){?>
                              <button type="button" style="width:60%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-'.$tbl['qty'].'-'.$fetch_chef_id['chef_id'] ?>" onclick="button_event(this.id)">
                                <strong><?php $tbl['item_id'] ?>Prepared</strong>
                              </button>

                              <button type="button"  style="width:15%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-1-'.$fetch_chef_id['chef_id'] ?>" onclick="add_qty(this.id)">
                                <strong>+1</strong>
                              </button>
                             <button type="button"  style="width:15%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl[' item_status'].'-1-'.$fetch_chef_id['chef_id'] ?>"
                              onclick="deduct_qty(this.id)" 
                              >
                                <strong>-1</strong>
                              </button> 
                            <?php } ?>
                          </td>
                        </tr>
                      </div> 
                    <?php } ?>
                  </body>
                </table>
</div>
</div>
</div>
</div>
</div>
              <?php } ?>

          <?php } ?>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  function button_event(val_btn) 
    {
   
      var item_status;
      var item         = val_btn.split('-');
      var order_id     = item[0];
      var item_id      = item[1];
      var status       = item[2];
      var chef_id;
      var qty;
      if(status=="Assign")
        {
          item_status = "Accept";
          chef_id  = item[3];
          qty=0;

        }
      else if(status=="Accept")
        {
          item_status = "Prepared";         
          qty=item[3];
          chef_id  = item[4];
          
        }
        else if(status=="Processing")
        {
          item_status = "Prepared";         
          qty=item[3];
          chef_id  = item[4];
          
        }
      
      var params="action=update_Order&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&item_status="+item_status+"&qty="+qty+"&chef_id="+chef_id;
    
      $.ajax({    
          type : "POST",
          url  : ajax_url,
          data : params,
          dataType: 'json',       
          success: function(data)
            {
              //location.reload();
              alert(data);
            },
          error:function(data)
            {
              //alert("Error");
            } 
          });
      
      
    } 
  function add_qty(val_btn)
  {   
      
    
      var item_status;
      var item         = val_btn.split('-');
      var order_id     = item[0];
      var item_id      = item[1];
      var status       = item[2];
      var chef_id;
      var qty;
      qty=item[3];
      chef_id  = item[4];
   
    var params="action=updateOneAddKotItem&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&qty="+qty+"&chef_id="+chef_id;
    
      $.ajax({    
          type : "POST",
          url  : ajax_url,
          data : params,
          dataType: 'json',       
          success: function(data)
            {
              //location.reload();
              alert(data.details);
            },
          error:function(data)
            {
              //alert("Error");
            } 
          });
     

      
  }
   function deduct_qty(val_btn)
  {   
      
      var item_status;
      var item         = val_btn.split('-');
      var order_id     = item[0];
      var item_id      = item[1];
      var status       = item[2];
      var chef_id;
      var qty;
      qty=item[3];
      chef_id  = item[4];
   
    var params="action=updateOneDeductKotItem&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&qty="+qty+"&chef_id="+chef_id;
    
      $.ajax({    
          type : "POST",
          url  : ajax_url,
          data : params,
          dataType: 'json',       
          success: function(data)
            {
              //location.reload();
              alert(data.details);
            },
          error:function(data)
            {
              //alert("Error");
            } 
          });
  
      
  }
</script>
<style>
  .Assign
    {
      background-color:#00bbea;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }
  .Accept
    {
      background-color:#d8a2d0;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }
  .Searve
    {
      background-color:#5CB85C;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }
  .Prepared
    {
      background-color:#edc871;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }
  .Ready
    {
      background-color:#009688;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }
    .Processing
    {
      background-color:#009688;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }
    .Deliver
    {
      background-color:#8EEE69;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }
</style>
<script type="text/javascript">
  $("button").hover(function(){
    stop();
    }, function(){
    start(100);
});
</script>