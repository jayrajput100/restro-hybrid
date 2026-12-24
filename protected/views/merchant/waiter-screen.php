<h3>This Page Not Access Work is Pending Get Back.</h3>
<?php exit(); $Waiter_data =  Yii::app()->functions->getStaffWaiterName(); ?>
<?php $waiter_order  = Yii::app()->functions->getKotItemWaiterScreen($Waiter_data['waiter_id']);?>

<div class="container-fluid" style="margin-top: 1px;">
  <div class="row">
    <?php  echo CHtml::hiddenField('Waiter_id',$waiter_order['waiter_id']); ?>
    <?php foreach ($waiter_order as $key => $value) { ?>
      <div class="col-lg-4" id="table<?php print_r($value['order_id']);?>">
        <div class="card">
          <div class="card-body">
            
            <div class="row text-center">
              <div class="col-8"><a href="javascript:void(0)" class="link"> <font class="font-medium pull-left"><i class="fa fa-table"></i>  Floor : <?php print_r($value['floor_id']);?> [ <?php print_r($value['table_id']);?> ] </font></a></div>
              <div class="col-4"><span class="pull-right label label-info" id="<?php print_r($value['order_id']);?>"></span>
              </div>
            </div>
            <hr>
            <div class="card-body" style="margin-top: -40px">
              <ul class="feeds" style="margin-left: -30px; margin-right: -30px;margin-bottom: -36px">
                <li id="<?php print_r($value['item_id']);?>">
                  <?php print_r($value['item_name']);?> ( <?php print_r($value['qty']);?> ) 
                </li>
              </ul>
            </div>
            <hr>
            
            <?php if($value['item_status'] =='ready'){?>
              <div class="box-footer">
                <button type="submit" class="btn btn-sm btn-outline-primary btn-flat pull-right" onclick="accept_chef(this.value)" value="<?php print_r($value['item_id']);?>,<?php print_r($value['order_id']);?>" id="<?php print_r($value['item_id']);?>" value="<?php print_r($value['item_name']);?>"><?php print_r($value['item_status']);?>//Collect</button>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/jquery/jquery.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>
      <script type="text/javascript">
        (function(){
         setInterval(function() {
          var newDate   = new Date();
          var Item_date = "<?php  print_r($value['item_time']);?>";

          var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');
          var diff_time =  moment.utc(moment(newDate,"YYYY/MM/DD HH:mm:ss").diff(moment(item_time,"YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
          
          $("#<?php echo $value['order_id']?>").html(diff_time);
        },1000);
       })();
     </script>
   <?php  } ?> 
 </div>
</div>
<script type="text/javascript">
  function accept_chef(order_id)
  {
    var chef_id     = $("#chef_id").val();
    var divide_part = order_id.split(',');
    var params      = "action=inPreparation&currentController=merchant&item_id="+divide_part[0]+"&order_id="+divide_part[1]+"&chef_id="+chef_id; 
    busy(true);
    $.ajax({
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data) 
      {
            //alert("table"+data.details);
            //$("#table"+data.details).load();
            if(data.code='1')
            {
              location.reload(true);
            }
            else
            {

            }
          },
          error: function() 
          {
          }
        });

      //alert(params);
    }
  </script>


