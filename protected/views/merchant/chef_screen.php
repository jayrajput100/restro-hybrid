<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/jquery/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>

<?php $chef_data  =  Yii::app()->functions->getChefName();?>
<?php $order_wise = Yii::app()->functions->getOrderTable($chef_data['chef_id']);?>

<?php //echo "<pre>"; print_r($order_wise); ?>
<div class="container-fluid" style="margin-top: 1px;">
  <div class="row">
    <?php foreach ($order_wise as $key => $value) { ?>
      <?php $chef_order = Yii::app()->functions->getKotItemChefScreen($value['chef_id'],$value['order_id']);?>
        <?php //echo "<pre>"; print_r($value['order_id']);?>
          <div class="col-lg-6" id="table<?php print_r($value['order_id']);?>">
            <div class="card">
              <!-- <div class="card-body">
                <div class="row text-center">
                  <div class="col-8"><a href="javascript:void(0)" class="link"> <font class="font-medium pull-left"><i class="fa fa-table"></i>  Floor : <?php print_r($chef_order[0]['floor_id']);?> [ <?php print_r($chef_order[0]['table_id']);?> ] </font></a></div>
                  <div class="col-4"><span class="pull-right label label-info" id="<?php print_r($value['order_id']);?>"></span>
                  </div>
                </div>
                <hr>

                <div class="card-body" style="margin-top: -40px">
                  <ul class="feeds" style="margin-left: -30px; margin-right: -30px;margin-bottom: -36px">
                    <?php $i = 1; foreach($chef_order as $key => $value_item) { ?>
                      <li id="<?php print_r($value_item['item_id']);?>">
                        <?php print_r($value_item['item_name']);?> ( <?php print_r($value_item['qty']);?> ) 
                      </li>
                    <?php $i++; } ?>
                  </ul>
                </div> 
                <hr>
                <div class="box-footer">
                  <button type="submit" class="btn btn-sm btn-outline-primary btn-flat pull-right" onclick="accept_chef(this.value)" value="<?php print_r($chef_order[0]['order_id']);?>,<?php print_r($chef_order[0]['order_status']);?>,<?php print_r($chef_order[0]['item_id']);?>,<?php print_r($chef_order[0]['item_status']);?>" id="<?php print_r($chef_order[0]['item_id']);?>" value="<?php print_r($chef_order[0]['item_name']);?>"><?php print_r($chef_order[0]['item_status']);?></button>
                </div>
              </div>
              <script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/jquery/jquery.min.js"></script>
              <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>
              <script type="text/javascript">
                (function(){
                   setInterval(function() {
                    var newDate   = new Date();
                    var Item_date = "<?php  print_r($chef_order[0]['time']);?>";
                    var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');
                    var diff_time =  moment.utc(moment(newDate,"YYYY/MM/DD HH:mm:ss").diff(moment(item_time,"YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
                    $("#<?php echo $value['order_id']?>").html(diff_time) ;
                    },100);
                })();
              </script> -->


              <div class="card-body">
                <div class="d-flex no-block">
                  <h5 class="card-title"><font class="font-small pull-left"><i class="fa fa-table"></i>  Floor : <?php print_r($chef_order[0]['floor_id']);?> [ <?php print_r($chef_order[0]['table_id']);?> ] </font></h5>
                  <div class="ml-auto">
                    <span class="label label-info" id="<?php print_r($value['order_id']);?>"></span><br>
                    <span class="label label-light-danger"><?php print_r($chef_order[0]['order_status']);?></span>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table nowrap stylish-table" id="<?php print_r($chef_order[0]['order_id']);?>">
                    <thead>
                      <tr>
                        <th>Sr No</th>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Time</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $i = 1; 
                      if(is_array($chef_order))
                      {
                      foreach($chef_order as $key => $value_item) { ?>
                        <tr id="<?php print_r($value_item['chef_id']);?>||<?php print_r($value_item['item_id']);?>||<?php print_r($value_item['item_name']);?>" class="<?php print_r($value_item['chef_id']);?>_<?php print_r($value_item['item_id']);?>_<?php print_r(str_replace(' ','',$value_item['item_name']));?>">
                          <td id="<?php print_r($value_item['item_id']);?>" ><?php print_r($i); ?></td>
                          <td><?php print_r($value_item['item_name']);?></td>
                          <td><?php print_r($value_item['qty']);?></td>
                          <td><span class="label label-light-megna"></span></td>
                          <td><span class="label label-light-megna"><?php print_r($value_item['item_status']);?></span></td>
                        </tr>
                        <script type="text/javascript">
                          (function(){
                             setInterval(function() {
                              var newDate   = new Date();
                              var Item_date = "<?php  print_r($value_item['item_time']);?>";
                              var item_time = moment(Item_date).format('YYYY/MM/DD HH:mm:ss');
                              var diff_time = moment.utc(moment(newDate,"YYYY/MM/DD HH:mm:ss").diff(moment(item_time,"YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
                              $("#<?php print_r($chef_order[0]['order_id']);?>").find('.<?php print_r($value_item['chef_id']);?>_<?php print_r($value_item['item_id']);?>_<?php print_r(str_replace(' ','',$value_item['item_name']));?> td:eq(3) span').html(diff_time) ;
                              },100);
                          })();
                        </script>
                      <?php $i++; } } ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <td colspan="2">
                          <div class="btn-group">
                            <div class="btn-group">
                              <button class="btn btn-sm btn-primary" onclick="select_all(this.value)" value="<?php print_r($chef_order[0]['order_id']);?>">Select All</button>
                            </div>
                            <div class="btn-group ">
                              <button class="btn btn-sm btn-primary" onclick="unselect_all(this.value)" value="<?php print_r($chef_order[0]['order_id']);?>">Unselect All</button>
                            </div>
                          </div>
                        </td>
                        <td  colspan="3">
                          <button style='display:none;' type="submit" class="btn btn-sm btn-outline-secondary btn-flat pull-right" onclick="accept_chef(this.value)" value="<?php print_r($chef_order[0]['order_id']);?>,<?php print_r($chef_order[0]['order_status']);?>" id="<?php print_r($chef_order[0]['order_id']);?>" value="<?php print_r($chef_order[0]['item_name']);?>">Cook</button>
                        </td>
                      </tr>
                    </tfoot>                   
                  </table>
                </div>
              </div>
             
              <script type="text/javascript">
                (function(){
                   setInterval(function() {
                    var newDate         = new Date();
                    var order_date      = "<?php  print_r($chef_order[0]['time']);?>";
                    var order_time      = moment(order_date).format('YYYY/MM/DD HH:mm:ss');
                    var diff_order_time =  moment.utc(moment(newDate,"YYYY/MM/DD HH:mm:ss").diff(moment(order_time,"YYYY/MM/DD HH:mm:ss"))).format("HH : mm : ss");
                    $("#<?php echo $value['order_id']?>").html(diff_order_time) ;
                    },100);
                })();
              </script>
            </div>
          </div>
      <?php } ?> 
  </div>
</div>
<script type="text/javascript">
  function select_all(select_val)
    { 
      $("#"+select_val).find('tbody tr').addClass('highlight');
      var i = 1;  
      var status_check_array = [];
      var status_check_obj   = {};
      $("#"+select_val+"  tr.highlight").each(function()
        {
          status_check_obj[i]             = {};
          status_check_obj[i].item_status = $(this).find('td:eq(4) span').html();
          status_check_array.push(status_check_obj[i]); 
        });  
      $('button[id='+select_val+']').show("");

     /* var preparation_status = 'accept';
      $.each(status_check_array, function(index,value) {
        alert(value.item_status);
        if(value.item_status == preparation_status){
          $('button[id='+select_val+']').show("");
        }
        else{
          $('button[id='+select_val+']').hide("");
        } 
      });*/
    }
  function unselect_all(select_val)
    { 
      $("#"+select_val).find('tbody tr').removeClass('highlight');
      $('button[id='+select_val+']').hide("");
    }
</script>
<style>
  tr.highlight {
    background: #ffb22b7d;
  }
</style>
<script>
$(document).ready(function()
  {
    $("tbody tr").on( "click", function( event )
      { 
        $(event.target).closest( "tbody > tr" ).toggleClass("highlight");
        var table_id = $(this).closest('table').attr('id');

        var i = 1;  
        var tr_array = [];
        var tr_obj   = {};
        var dividePart;
        $("#"+table_id+" tbody tr").each(function()
          {
            var tr_class = $(this).attr('class');
            dividePart = tr_class.split(' ');
            tr_obj[i]          = {};
            tr_obj[i].tr_class = dividePart[1];
            tr_array.push(tr_obj[i]); 
          });
        var class_name = 'highlight';

        $(tr_array).each(function(k,v)
          {
            if(v.tr_class == class_name)
              {
                $('button[id='+table_id+']').show("");
              }
            else
              {
                $('button[id='+table_id+']').hide("");
              }  
          });
      });
  });
</script>
<script type="text/javascript">
  function accept_chef(cook_order)
    {
      var i = 1;  
      var checked_array = [];
      var checked_obj   = {};
      var divide_part = cook_order.split(',');
      var chef_id = '<?php print_r($chef_data['chef_id']);?>';
      $("#"+divide_part[0]+" .highlight").each(function(k,v)
        {
          checked_obj[k]             = {};
          checked_obj[k].item_id     = $(this).find('td:eq(0)').attr('id');
          checked_obj[k].item_name   = $(this).find('td:eq(1)').html();
          checked_obj[k].item_status = $(this).find('td:eq(4) span').html();
          checked_array.push(checked_obj[k]); 
        });
    
      var jsonString = JSON.stringify(checked_array);
      var params="action=sendCookOrder&currentController=merchant&order_data="+jsonString+"&order_status="+divide_part[1]+"&order_id="+divide_part[0]+"&chef_id="+chef_id;
      busy(true);
      $.ajax({
        type: "POST",
        url: ajax_url,
        data: params,
        dataType: 'json',
        success: function(data) 
          {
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
    }
</script>

