<h3>This Page Not Access Work is Pending Get Back.</h3>
<?php exit(); ?>
<?php
  $merchant_id=Yii::app()->functions->getMerchantId();
  echo CHtml::hiddenField('merchant_id',$merchant_id);
  echo CHtml::hiddenField('is_client_login',Yii::app()->functions->isClientLogin());
?>
<div class="timepicker" 
     id="DateMiniCountdown<?php echo $x ?>"  
     data-date=" <?php echo $db_time ?>">
</div>
<script type="text/javascript">
 (function($) 
  {
    $(".stopTimer").click(function() 
      {
        var x = $(this).attr("res"); 
        $("#DateMiniCountdown"+x).TimeCircles();
        $("#DateMiniCountdown"+x).TimeCircles().stop();
      }); 
  })(jQuery);
</script>
<!DOCTYPE html>
<html>
<head lang="en">
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/TimeCircles.js"></script>
</head>
<div class="wrapper">
  <header class="site-header">
    <div class="mobile-menu-left-overlay"></div>
  </header>
  <div class="page-content" id="grid-2"> 
    <header class="page-content-header">
      <div class="tbl">
        <div class="tbl-row">
          <div class="tbl-cell col-lg-8">
            <h3>Order Queue In Kitchen</h3>
          </div>
        </div>
      </div>
    </header><br/><br/><br/>
  </div>
<body>
<?php 
   $fetch_chef=json_decode($_SESSION['kr_chef']);
   $chef_id= $fetch_chef[0]->chef_id;
   //print_r($chef_id);
   $merchant_id=$fetch_chef[0]->merchant_id;
?>
<div id="proContainer">
  <div id="ajaxproducts">
    <div id="proajax">
      <div class="col-xs-12">
        <h2 style="color:black"><strong>Chef List</strong></h2>
        <?php $item=Yii::app()->functions->get_kot_item_status();?>
        <?php if(isset($item)) {?>
          <?php foreach($item as $key => $value) { ?>
            <?php $kot_order=Yii::app()->functions->get_chef_Order2($value['order_id'],$chef_id,$merchant_id);?>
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
                          <td style="text-align:center;"><?php echo $tbl['qty'];?></td>
                          <td style="text-align:center;"><?php echo $tbl['item_status'];?></td>
                          <td style="text-align:center;">
                            <?PHP if($tbl['item_status'] == "Assign"){?>
                              <button type="button" style="width:100%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_order_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-'.$fetch_chef_id['chef_id'] ?>" onclick="button_event(this.id)">
                                <strong><?php $tbl['item_id'] ?>Accept</strong>
                              </button>
                            <?php } ?>
                            <?PHP if($tbl['item_status'] == "Accept"){?>
                              <button type="button" style="width:100%" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success_<?php echo $tbl['item_status']?>"  id ="<?php echo $tbl['kot_order_id'].'-'.$tbl['item_id'].'-'.$tbl['item_status'].'-'.$tbl['qty'].'-'.$fetch_chef_id['chef_id'] ?>" onclick="button_event(this.id)">
                                <strong><?php $tbl['item_id'] ?>Prepared</strong>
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
          

        }
      else if(status=="Accept")
        {
          item_status = "Prepared";         
          qty=item[3];
          chef_id  = item[4];
          //alert(qty);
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
</style>
</body>
</html>
