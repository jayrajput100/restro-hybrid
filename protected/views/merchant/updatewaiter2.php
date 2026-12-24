
<div id="proContainer">
  <div id="ajaxproducts">
    <div id="proajax">
      <div class="col-xs-12">
        <h2 style="color:black"><strong>Waiter Screen</strong></h2>
       <?php 
          $fetch_waiter=json_decode($_SESSION['kr_waiter']);
          $waiter_id= $fetch_waiter[0]->waiter_id;
           //print_r($chef_id);
          $merchant_id=$fetch_waiter[0]->merchant_id;   


          $item=Yii::app()->functions->get_waiter_item_status2($waiter_id); 
             //print_r($item);
       
       ?>
       <?php if(isset($item)) {?>
         <?php foreach($item as $key => $value) { ?>
            <?php $kot_order=Yii::app()->functions->get_waiter_Order2($value['kot_order_id']); ?>
                   <?php if(isset($kot_order)){?>
                      <table id="chef_table" style="width:50%" class="table items table-bordered table-condensed" aria-describedby="table_list_info">
                  <thead>
                    <tr style="background:#0d752b;font-weight:bold;">
                      <th>Order Id - <?php echo $kot_order[0]['kot_order_id'];?> <?php echo $kot_order[0]['waiter_name'];?></th>
                      <th colspan="3">Kitchen Order Id - <?php echo $kot_order[0]['order_id'];?>(<?php echo $kot_order[0]['waiter_name'];?>)</th>
                      <th><i class="fa fa-clock-o"></i> <?php echo $interval->h.':'.$interval->i.':'.$interval->s; ?></th>
                    </tr>
                    <tr role="row">
                      <th style="text-align:center;color:black">Item Name</th>
                      <th style="text-align:center;color:black">Total Qty</th>
                       <th style="text-align:center;color:black">Deliver Qty</th>
                      <th style="text-align:center;color:black">Status</th>
                      <th style="text-align:center;color:black">Action</th>
                    </tr>
                  </thead>
                  <body>
                    <?php 
                     //
                      foreach ($kot_order as $key => $tbl) 
                      { ?>
                      <div class="row">
                        <tr class="<?php echo $tbl['item_status']?>">
                          <td style="text-align:center;"><?php echo $tbl['item_name'];?></td>
                          <td style="text-align:center;"><?php echo ($tbl['completed_qty'] )?($tbl['completed_qty'] - $tbl['deliver_qty']).'/'.($tbl['qty'] - $tbl['deliver_qty']):'0/'.($tbl['qty'] - $tbl['deliver_qty']);?></td>
                            <td style="text-align:center;"><?php echo $tbl['deliver_qty'];?></td>
                          <td style="text-align:center;"><?php echo isset($tbl['item_status'])?$tbl['item_status']:"Not Assign";?></td>
                       </div>    
                          <td style="text-align:center;">

                              <?PHP if($tbl['item_status'] == "Prepared"){?>

                              <button type="button" style="width:60%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-'.($tbl['completed_qty'] - $tbl['deliver_qty']).'-'.$fetch_chef_id['chef_id'] ?>" onclick="button_event(this.id)" onmouseover="stop()" onmouseout="start()">
                                <strong><?php $tbl['item_id'] ?>Deliver</strong>
                              </button>

                               <button type="button"  style="width:20%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-1-' ?>" onclick="add_qty2(this.id)" onmouseover="stop()" onmouseout="start()" onmouseover="stop()" onmouseout="start()">
                                <strong>+1</strong>
                              </button>
                              <?php if($tbl['deliver_qty'] > 0)
                             { ?>
  
                               <button type="button"  style="width:15%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl[' item_status'].'-1-' ?>"
                              onclick="deduct_qty(this.id)"  onmouseover="stop()" onmouseout="start()"
                              >
                                <strong>-1</strong>
                              </button>
                             <?php } 
                                 }
                             ?>
                              <?PHP if($tbl['item_status'] == "Processing"){?>
                              <?php if($tbl['completed_qty'] > $tbl['deliver_qty'] )
                              { ?>
                              <button type="button" style="width:60%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-'.($tbl['completed_qty'] - $tbl['deliver_qty'])?>" onclick="button_event(this.id)" onmouseover="stop()" onmouseout="start()">
                                <strong><?php $tbl['item_id'] ?><?php echo $tbl['completed_qty'] - $tbl['deliver_qty'] ?>Deliver</strong>
                              </button>
                              
                               

                               <button type="button"  style="width:20%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-1-' ?>" onclick="add_qty(this.id)" onmouseover="stop()" onmouseout="start()">
                                <strong>+1</strong>
                              </button> 
                               
                             <?php } ?>
                             <?php if($tbl['deliver_qty'] > 0)
                             { ?>


                              <button type="button"  style="width:15%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_id'].'-'.$tbl['item_id'].'-'.$tbl[' item_status'].'-1-' ?>"
                              onclick="deduct_qty(this.id)" onmouseover="stop()" onmouseout="start()"
                              >
                                <strong>-1</strong>
                              </button>

                             <?php  
                                }
                         } ?>

                          </td>
                        </tr>

                      

                    <?php  }
                   ?>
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

     
     
      if(status=="Prepared")
        {
          item_status = "Deliver";
        
          qty=item[3];

        }
      else if(status=="Processing")
        {
          item_status = "Processing";         
          qty=item[3];
         //alert(qty);
          
        }

       alert(qty);
       alert(item_status);
        
      
      var params="action=update_deliver_Order&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&item_status="+item_status+"&qty="+qty;
    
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
       
      //start();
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
     
     
    var params="action=updateDeliverOneAddKotItem&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&qty="+qty;
    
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
  function add_qty2(val_btn)
  {   
  
     
      var item_status;
      var item         = val_btn.split('-');
      var order_id     = item[0];
      var item_id      = item[1];
      var status       = item[2];
      var chef_id;
      var qty;
      qty=item[3];
     
     
    var params="action=updateDeliverOneAddKotItem2&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&qty="+qty+"&item_status="+status;
    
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
      //chef_id  = item[4];
   
    var params="action=updateDeliverOneDeductKotItem&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&qty="+qty;
    
      $.ajax({    
          type : "POST",
          url  : ajax_url,
          data : params,
          dataType: 'json',       
          success: function(data)
            {
              alert(data.details);
            },
          error:function(data)
            {
              //alert("Error");
            } 
          });
      //start();
      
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
      background-color:#8EEE69 ;
      border-color: black;
      padding-right:30;
      font-size: 15px;
      color:black;
    }  
</style>
