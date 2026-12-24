<div id="proContainer">
  <div id="ajaxproducts">
    <div id="proajax">
      <div class="col-xs-12">
       
      <?php 
        $fetch_waiter=json_decode($_SESSION['kr_waiter']);
          $waiter_id= $fetch_waiter[0]->waiter_id;
           //print_r($chef_id);
          $merchant_id=$fetch_waiter[0]->merchant_id;   


        $item = Yii::app()->functions->getwaiterkotitemstatus($waiter_id);?>
        <?php //print_r($item);?>
        <?php foreach($item as $key => $value) { ?>
        <?php $kot_order[]=Yii::app()->functions->getKotOrder2($value['kot_order_id']);
         ?>
        <?php } ?>
 
      <?php 
       //print_r($kot_order);
      foreach ($kot_order as $key => $v2) {?>
        <?php foreach($v2 as $val)
          {
            $check_all_prepared=Yii::app()->functions->CheckAllItemPrepared($val['item'][0]['kot_order_id']); 
              date_default_timezone_set('Asia/Kolkata');
              $order_time   = $val['kot']['date_created'];
              $current_time = date('Y-m-d H:i:s');
              $to_time      = new DateTime($order_time);
              $from_time    = new DateTime($current_time); 
              $interval     = date_diff($from_time,$to_time); 
        ?>
        <div class="<?php if($val['kot']['order_type']=="table order"){echo "table1"; }else{ echo $val['kot']['order_type'];}?> sort-panel sort-panel-box" style="visibility:visible;width:50%;" >
         

          <table id="chef_tbl"  class="table items table-bordered table-condensed" aria-describedby="table_list_info">             
            <thead>
              <tr style="background:#0d752b;font-weight:bold;">
                <!-- Customer Name -->
                <th>#<?php echo $val['kot']['order_id'];?>(<?php echo $val['kot']['customer_name'];?>)</th>
                <!-- Order Type -->
                <th>
                  <?php if($val['kot']['order_type']=="table order")
                    { 
                      echo $val['kot']['order_type'].'('.$val['kot']['table_id'].')'; 
                    } 
                  elseif($val['kot']['order_type']=="delivery") 
                    { 
                      echo $val['kot']['order_type'].'('.$val['kot']['customer_addr'].')'; 
                    }
                  elseif($val['kot']['order_type']=="pickup") 
                    {
                       echo $val['kot']['order_type'].'('.$val['kot']['customer_phone'].')'; 
                    } ?>
                    (Waiter Name:<?php echo $val['kot']['waiter_name'] ?>)
                </th>
                <!-- Time  -->
                <th><i class="fa fa-clock-o"></i> <?php 
                if($check_all_prepared[0]['total_qty']!=$check_all_prepared[0]['completed_qty'])
                {  
                 echo $interval->h.':'.$interval->i.':'.$interval->s; 
                }
                else
                {
                  echo "Order Completed";
                }  


                ?></th>
                <th><button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-danger" style="width:100%" value="" id="" onclick="delete_table(<?php echo $val['kot']['kot_order_id'];?>)"><i class="fa fa-delete"></i>Order Delete</button></th>
              </tr>
              <tr role="row">
                <th style="text-align:center;color:black">Item Name</th>
                <th style="text-align:center;color:black">Total Qty</th>
                <th style="text-align:center;color:black">Status</th>
               <!-- <th style="text-align:center;color:black">Action</th> -->
              </tr>
            </thead>
            <?php 
 
            //print_r($val);   
            foreach($val['item'] as $key=> $item) { ?>
              <tbody>
                
                <?php if($item['item_status']=="Assign") { ?>
                  

                  <tr class="cancel-accepted take_split" id="item_<?php echo $item['item_id'] ?> " style="background-color:#00bbea;border-color: black; padding-right:30;font-size: 15px;color:black;">
                    <td style="text-align:center;color:black;"><i class="icon-food"></i> <?php echo $item['item_name'] ?></td>
                        <?php if($item['completed_qty']) { ?>
                    <td style="text-align:center;color:black;"><?php echo  $item['completed_qty'] .'/'.$item['qty']; ?></td><?php   } else {?>
                    <td style="text-align:center;color:black;"><?php echo  0 .'/'.$item['qty'] ?></td> <?php } ?>
                          <?php if($item['item_status']){ ?>
                    <td style="text-align:center;color:black;" id="status_<?php echo $item['kot_order_id'];?>"><?php echo $item['item_status'] ?></td>
                          <?php } ?>
                    <!--      
                    <td style="text-align:center;">
                      <?php if(!$item['item_status']){?>
                        <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success" onclick="assign_to_chef(<?php print_r($item['kot_order_id']);?>,<?php print_r($item['item_id']);?>)" >Assign</button>
                         

                      <?php } ?>
                        <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-danger" style="width:70%" value="" id="" onclick="delete_item_id(<?php print_r($item['order_id']);?>,<?php print_r($item['item_id']);?>)">Delete</button>
                    </td>

                    --> 
                  </tr>
                    <?php }
                      
                      elseif($item['item_status']=="Accept") { ?>


                        <tr class="cancel-accepted take_split" id="item_<?php echo $item['item_id'] ?> " style="background-color:#d8a2d0; border-color: black;padding-right:30;font-size: 15px;color:black;">
                          <td style="text-align:center;color:black;"><i class="icon-food"></i> <?php echo $item['item_name'] ?></td>
                          <?php if($item['completed_qty']) { ?>
                          <td style="text-align:center;color:black;"><?php echo $item['completed_qty'] .'/'.$item['qty']; ?></td><?php   } else {?>
                          <td style="text-align:center;color:black;"><?php echo  0 .'/'.$item['qty'] ?></td> <?php } ?>
                          <?php if($item['item_status']){ ?>
                          <td style="text-align:center;color:black;" id="status_<?php echo $item['kot_order_id']; ?>"><?php echo $item['item_status'] ?></td>
                          <?php }?>
                        <!--  
                          <td style="text-align:center;">
                          <?php if(!$item['item_status']) { ?>
                     
                            <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success" onclick="assign_to_chef(<?php print_r($item['kot_order_id']);?>,<?php print_r($item['item_id']);?>)">Assign</button>
                              <?php } ?>

                            <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-danger" style="width:70%" value="" id="" onclick="delete_item_id(<?php print_r($item['order_id']);?>,<?php print_r($item['item_id']);?>)">Delete</button>
                          </td> 
                        -->
                        </tr>
                    <?php } elseif($item['item_status']=="Prepared") {?>
                    
                      <tr class="cancel-accepted take_split" id="item_<?php echo $item['item_id'] ?> " style="background-color:#edc871;border-color: black; padding-right:30;font-size: 15px;color:black;">
                        <td style="text-align:center;color:black;"><i class="icon-food"></i> <?php echo $item['item_name'] ?></td>
                          <?php if($item['completed_qty']){ ?>
                        <td style="text-align:center;color:black;"><?php echo $item['completed_qty'].'/'.$item['qty'];?></td>
                        <?php } else {?>
                          <td style="text-align:center;color:black;"><?php echo 0 .'/'.$item['qty'] ?></td> <?php } ?>
                             <?php if($item['item_status']) { ?>
                              <td style="text-align:center;color:black;" id="status_<?php echo $item['kot_order_id']; ?>"><?php echo $item['item_status']?></td>
                            <?php } ?>
                            <!--
                          <td style="text-align:center;">
                              <?php if(!$item['item_status']) { ?>
                                <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success" onclick="assign_to_chef(<?php print_r($item['kot_order_id']);?>,<?php print_r($item['item_id']);?>)">Assign</button>
                              <?php } ?>
                              <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-warning" value="" style="width:70%" id="" onclick="complete_item_id(<?php print_r($item['order_id']);?>,<?php print_r($item['item_id']);?>)">Deliver</button>
                            </td>

                            --> 
                          </tr>    
                    <?php }
                     elseif($item['item_status']=="Processing") {?>
                      <tr class="cancel-accepted take_split" id="item_<?php echo $item['item_id'] ?> " style="background-color:#009688;border-color: black; padding-right:30;font-size: 15px;color:black;">
                        <td style="text-align:center;color:black;"><i class="icon-food"></i> <?php echo $item['item_name'] ?></td>
                          <?php if($item['completed_qty']){ ?>
                        <td style="text-align:center;color:black;"><?php echo $item['completed_qty'].'/'.$item['qty'];?></td>
                        <?php } else {?>
                          <td style="text-align:center;color:black;"><?php echo 0 .'/'.$item['qty'] ?></td> <?php } ?>
                             <?php if($item['item_status']) { ?>
                              <td style="text-align:center;color:black;" id="status_<?php echo $item['kot_order_id']; ?>"><?php echo $item['item_status']?></td>
                            <?php } ?>
                         <!--   
                          <td style="text-align:center;">
                              <?php if(!$item['item_status']) { ?>
                                <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success" onclick="assign_to_chef(<?php print_r($item['kot_order_id']);?>,<?php print_r($item['item_id']);?>)">Assign</button>
                              <?php } ?>
                              <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-warning" value="" style="width:70%" id="" onclick="complete_item_id(<?php print_r($item['order_id']);?>,<?php print_r($item['item_id']);?>)"><?php echo $item['completed_qty'] ?> Deliver</button>
                            </td>
                            --> 
                          </tr>    
                    <?php }   
                   elseif($item['item_status']=="Deliver") {?>
                      <tr class="cancel-accepted take_split" id="item_<?php echo $item['item_id'] ?> " style="background-color:#8EEE69 ;border-color: black; padding-right:30;font-size: 15px;color:black;">
                        <td style="text-align:center;color:black;"><i class="icon-food"></i> <?php echo $item['item_name'] ?></td>
                          <?php if($item['completed_qty']){ ?>
                        <td style="text-align:center;color:black;"><?php echo $item['completed_qty'].'/'.$item['qty'];?></td>
                        <?php } else {?>
                          <td style="text-align:center;color:black;"><?php echo 0 .'/'.$item['qty'] ?></td> <?php } ?>
                             <?php if($item['item_status']) { ?>
                              <td style="text-align:center;color:black;" id="status_<?php echo $item['kot_order_id']; ?>"><?php echo $item['item_status']?></td>
                            <?php } ?>
                          <!--  
                          <td style="text-align:center;">
                              <?php if(!$item['item_status']) { ?>
                                <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success" onclick="assign_to_chef(<?php print_r($item['kot_order_id']);?>,<?php print_r($item['item_id']);?>)">Assign</button>
                              <?php } ?>
                             
                            </td>
                            --> 
                          </tr>    
                    <?php }


                    else { ?>
                      <tr class="cancel-accepted take_split" id="item_<?php echo $item['item_id']?> ">
                        <td style="text-align:center;color:black;"><i class="icon-food"></i> <?php echo $item['item_name'] ?></td>
                          <?php if($item['completed_qty']){ ?>
                            <td style="text-align:center;color:black;"><?php echo $item['completed_qty'] .'/'.$item['qty']; ?></td>
                          <?php   } else {?>
                        <td style="text-align:center;color:black;"><?php  echo  0 .'/'.$item['qty'] ?></td> <?php } ?>
                        <?php if($item['item_status']) { ?>
                          <td style="text-align:center;color:black;" id="status_<?php echo $item['kot_order_id']; ?>"><?php echo $item['item_status'] ?></td>
                          <?php }  ?>
                        <td style="text-align:center;color:black;">Not Assign</td>
                      <!--  
                        <td style="text-align:center;">
                          <?php if(!$item['item_status']){ ?>
                            <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success" onclick="assign_to_chef(<?php print_r($item['kot_order_id']);?>,<?php print_r($item['item_id']);?>)" >Assign</button>
                          <?php } ?>
                            <button class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-danger" value="" id="" onclick="delete_item_id(<?php print_r($item['order_id']);?>,<?php print_r($item['item_id']);?>)">Delete</button>
                        </td>
                        --> 
                      </tr>
                    <?php } ?> <!-- End of if Loop -->
                  </tbody>
                <?php } ?> <!-- End of foreach($val['item'] Loop -->
          </table>
</div>
</div>
</div>
</div>
</div>
        </div>
        <br>
        <?php } ?>  <!-- End of foreach($v2 Loop --> 
       <?php } ?>    <!-- End of foreach($kot_order Loop -->
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  function select_value(option_value)
    {
      var order_type = option_value;
      if(order_type=="table_order_2")
        {
          $(".table1").css('margin-top','50px');
          $("#grid-2").show(1000);

          $(".delivery").hide(1000);
          $(".pickup").hide(1000);
        }
      else if(order_type=="delivery_3")
        {
          $(".delivery").show(1000);
          $(".table1").css('display','none');
          
          $(".pickup").hide(1000);
        }
      else if(order_type=="pickup_4")
        {

          $(".table1").hide(1000);
          $(".delivery").hide(1000);
          $(".pickup").show(1000);
        }

      
    }
</script>
<script type="text/javascript">
  $("button").hover(function(){
    stop();
    }, function(){
    start();
});
</script>