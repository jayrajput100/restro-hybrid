<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/new_pos_assets/dist/css/AdminLTE.min.css">
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/new_pos_assets/bower_components/bootstrap/less/button.less">
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/new_pos_assets/bower_components/bootstrap/less/navs.less">

<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/jquery/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>

  
<?php $kot_order = Yii::app()->functions->getKotOrder(); ?>
<?php //echo "<pre>"; print_r($kot_order); echo "</pre>";?>
<div id="content" style="margin-top: -75px;">
<div class="row">
  <div class="col-lg-12">
    <div class="box"> 
      <div class="box-header">
        <h3 class="box-title">Watch Kitchen Order</h3>
      </div>
      <div class="box-content">
        <div class="row">
          <?php foreach ($kot_order as $key => $value) { ?>
              <!-- Table Status "Pending" -->
              <?php if($value['kot']['order_status'] == "Pending") {?>
                <div class="col-md-4">
                  <div class="box box-danger">
                    <div class="box-header with-border">
                      <span class="pull-left label label-btn bg-navy"><?php print_r($value['kot']['order_id']);?> :  [ Floor <?php print_r($value['kot']['floor_id']);?> :: <?php print_r($value['kot']['table_id']);?> ]  </span>
                      
                      <span class="pull-right label label-success" id="<?php print_r($value['kot']['order_id']);?>"></span><br>
                      <span class="pull-right label label-danger"><?php print_r($value['kot']['order_status']);?></span>
                     
                      <script type="text/javascript">
                        (function(){
                           setInterval(function() {
                            var newDate1  = new Date();
                            var newDate   = moment(newDate1).format('YYYY-MM-DD HH:mm:ss');
                            var kot_time1 = "<?php print_r($value['kot']['time']);?>";
                            var item_time = moment(kot_time1).format('YYYY-MM-DD HH:mm:ss');

                            var diff =  moment.utc(moment(newDate,"YYYY-MM-DD HH:mm:ss").diff(moment(item_time,"YYYY-MM-DD HH:mm:ss"))).format("HH : mm : ss");
                            $("#<?php print_r($value['kot']['order_id']);?>").html(diff) ;
                            },100);
                          })();
                      </script>
                    </div>
                    <div class="box-body no-padding">
                      <ul id="<?php print_r($value['kot']['order_id']);?>" value="<?php print_r($value['kot']['order_status']);?>" class="nav nav-pills nav-stacked">
                        <?php foreach ($value['item'] as $key => $item_value) { ?>
                          <?php $chef_name = Yii::app()->functions->getchefNameInKitchenScreen($item_value['chef_id']); ?>
                            
                          <li id="<?php print_r($item_value['chef_id']);?>||<?php print_r($item_value['item_id']);?>||<?php print_r($item_value['item_name']);?>" value="<?php print_r($item_value['item_status']);?>"><b><?php print_r($item_value['item_name']);?></b> <code> (<i class="fa fa-fw fa-spoon"></i><b>Chef:<?php print_r($chef_name['chef_name']);?></b>) </code>

                            <span value="<?php print_r($item_value['item_status']);?>" class="pull-right label label label-text-gray" style="margin-top: 5px;margin-right:5px;color: black"><?php print_r($item_value['item_status']);?></span>
                            <!-- <div class="direct-chat-text"><b>Note :</b> Is this template really for free?</div>
                            <div class="direct-chat-text"><b>Note :</b> Is this template really for free?</div> -->
                          </li>
                        <?php } ?>
                      </ul>
                    </div>
                    <div class="box-footer">
                      <div class="btn-group">
                        <div class="btn-group">
                          <button class="btn btn-sm btn-primary" onclick="select_all(this.value)" value="<?php print_r($value['kot']['order_id']);?>">Select All</button>
                        </div>
                        <div class="btn-group ">
                          <button class="btn btn-sm btn-primary" onclick="unselect_all(this.value)" value="<?php print_r($value['kot']['order_id']);?>">Unselect All</button>
                        </div>
                      </div>
                      <button type="submit" style='display:none;'  onclick="cook(this.value)" class="btn btn-danger btn-flat pull-right" id="<?php print_r($value['kot']['order_id']);?>" value="<?php print_r($value['kot']['order_id']);?>">Cook</button>
                    </div>
                  </div>
                </div> 
              <!-- Table Status "on_going" -->  
              <?php } else if($value['kot']['order_status'] == "on_going") {?>
                <div class="col-md-4">
                  <div class="box box-warning">
                    <div class="box-header with-border">
                      <span class="pull-left label label-btn bg-navy"><?php print_r($value['kot']['order_id']);?> :  [ Floor <?php print_r($value['kot']['floor_id']);?> :: <?php print_r($value['kot']['table_id']);?> ] </span>
                      <span class="pull-right label label-success" id="<?php print_r($value['kot']['order_id']);?>"></span><br>
                      <span class="pull-right label label-warning"><?php print_r($value['kot']['order_status']);?></span>
                      
                      <script type="text/javascript">
                        (function(){
                           setInterval(function() {
                            var newDate1  = new Date();
                            var newDate   = moment(newDate1).format('YYYY-MM-DD HH:mm:ss');
                            var kot_time1 = "<?php print_r($value['kot']['time']);?>";
                            var item_time = moment(kot_time1).format('YYYY-MM-DD HH:mm:ss');

                            var diff =  moment.utc(moment(newDate,"YYYY-MM-DD HH:mm:ss").diff(moment(item_time,"YYYY-MM-DD HH:mm:ss"))).format("HH : mm : ss");
                            $("#<?php print_r($value['kot']['order_id']);?>").html(diff) ;
                            },100);
                          })();
                      </script>
                    </div>
                    <div class="box-body no-padding">
                      <ul id="<?php print_r($value['kot']['order_id']);?>" value="<?php print_r($value['kot']['order_status']);?>" class="nav nav-pills nav-stacked">
                        <?php foreach ($value['item'] as $key => $item_value) { ?>
                          <?php $chef_name = Yii::app()->functions->getchefNameInKitchenScreen($item_value['chef_id']); ?>
                            
                          <li id="<?php print_r($item_value['chef_id']);?>||<?php print_r($item_value['item_id']);?>||<?php print_r($item_value['item_name']);?>" value="<?php print_r($item_value['item_status']);?>"><b><?php print_r($item_value['item_name']);?></b> <code> (<i class="fa fa-fw fa-spoon"></i><b>Chef:<?php print_r($chef_name['chef_name']);?></b>) </code>

                            <span value="<?php print_r($item_value['item_status']);?>" class="pull-right label label label-text-gray" style="margin-top: 5px;margin-right:5px;color: black"><?php print_r($item_value['item_status']);?></span>
                            <!--  <div class="direct-chat-text">
                              <b>Note :</b> Is this template really for free?
                            </div>
                            <div class="direct-chat-text">
                              <b>Note :</b> Is this template really for free?
                            </div> -->
                          </li>
                        <?php } ?>
                      </ul>
                    </div>
                    <div class="box-footer">
                      <div class="btn-group">
                        <div class="btn-group">
                          <button class="btn btn-sm btn-primary" onclick="select_all(this.value)" value="<?php print_r($value['kot']['order_id']);?>">Select All</button>
                        </div>
                        <div class="btn-group ">
                          <button class="btn btn-sm btn-primary" onclick="unselect_all(this.value)" value="<?php print_r($value['kot']['order_id']);?>">Unselect All</button>
                        </div>
                      </div>
                      <button type="submit" style='display:none;'  onclick="cook(this.value)" class="btn btn-warning btn-flat pull-right" id="<?php print_r($value['kot']['order_id']);?>" value="<?php print_r($value['kot']['order_id']);?>">Cook</button>
                    </div>
                  </div>
                </div> 
            
              <?php } else {?>
                <div class="col-md-4">
                  <div class="box box-success">
                    <div class="box-header with-border">
                      <span class="pull-left label label-btn bg-navy"><?php print_r($value['kot']['order_id']);?> :  [ Floor <?php print_r($value['kot']['floor_id']);?> :: <?php print_r($value['kot']['table_id']);?> ]  </span>
                      <span class="pull-right label label-success" id="<?php print_r($value['kot']['order_id']);?>"></span><br>
                      <span class="pull-right label label-btn btn-success btn-flat pull-right"><?php print_r($value['kot']['order_status']);?></span>
                      
                      <script type="text/javascript">
                        (function(){
                           setInterval(function() {
                            var newDate1  = new Date();
                            var newDate   = moment(newDate1).format('YYYY-MM-DD HH:mm:ss');
                            var kot_time1 = "<?php print_r($value['kot']['time']);?>";
                            var item_time = moment(kot_time1).format('YYYY-MM-DD HH:mm:ss');

                            var diff =  moment.utc(moment(newDate,"YYYY-MM-DD HH:mm:ss").diff(moment(item_time,"YYYY-MM-DD HH:mm:ss"))).format("HH : mm : ss");
                            $("#<?php print_r($value['kot']['order_id']);?>").html(diff) ;
                            },100);
                          })();
                      </script>
                    </div>
                    <div class="box-body no-padding">
                      <ul id="<?php print_r($value['kot']['order_id']);?>" value="<?php print_r($value['kot']['order_status']);?>" class="nav nav-pills nav-stacked">
                        <?php foreach ($value['item'] as $key => $item_value) { ?>
                          <?php $chef_name = Yii::app()->functions->getchefNameInKitchenScreen($item_value['chef_id']); ?>
                            
                          <li id="<?php print_r($item_value['chef_id']);?>||<?php print_r($item_value['item_id']);?>||<?php print_r($item_value['item_name']);?>" value="<?php print_r($item_value['item_status']);?>"><b><?php print_r($item_value['item_name']);?></b> <code> (<i class="fa fa-fw fa-spoon"></i><b>Chef:<?php print_r($chef_name['chef_name']);?></b>) </code>

                            <span value="<?php print_r($item_value['item_status']);?>" class="pull-right label label label-text-gray" style="margin-top: 5px;margin-right:5px;color: black"><?php print_r($item_value['item_status']);?></span>
                            <!--  <div class="direct-chat-text">
                              <b>Note :</b> Is this template really for free?
                            </div>
                            <div class="direct-chat-text">
                              <b>Note :</b> Is this template really for free?
                            </div> -->
                          </li>
                        <?php } ?>
                      </ul>
                    </div>
                    <div class="box-footer">
                      <div class="btn-group">
                        <div class="btn-group">
                          <button class="btn btn-sm btn-primary" onclick="select_all(this.value)" value="<?php print_r($value['kot']['order_id']);?>">Select All</button>
                        </div>
                        <div class="btn-group ">
                          <button class="btn btn-sm btn-primary" onclick="unselect_all(this.value)" value="<?php print_r($value['kot']['order_id']);?>">Unselect All</button>
                        </div>
                      </div>
                      <button type="submit" style='display:none;'  onclick="cook(this.value)" class="btn btn-success btn-flat pull-right" id="<?php print_r($value['kot']['order_id']);?>" value="<?php print_r($value['kot']['order_id']);?>">Ready</button>
                    </div>
                  </div>
                </div> 
              <?php } ?>

                
          <?php } ?>
        </div>
      </div>
      <div class="clearfix"></div>
    </div>
   </div>
</div> 
<script>
  $( document ).on( "click", function( event ) {
    $(event.target).closest( "li" ).toggleClass( "highlight" );
    var ulid = $(event.target).closest( "ul" ).attr('id');
    var checked = [];
    $("#"+ulid+" li.highlight").each(function()
      {
        var item_status = $(this).attr('value');
        checked.push(item_status);
      });

      $('button[id='+ulid+']').show("");
      /*var preparation_status = 'accept';
      if(checked == "")
        {
          $('button[id='+ulid+']').hide("");
        }
      else
        {
          $(checked).each(function(k,v)
            {
              if(v==preparation_status){
                  $('button[id='+ulid+']').show("");
              }
              else{
                 $('button[id='+ulid+']').hide("");
              } 
            }); 
        }*/
  });
</script>

<style>
  
  li.highlight {
    background: #00a65a;
  }
</style>

<script type="text/javascript">
  function select_all(select_val)
    { 
      $('ul#'+select_val).find('li').addClass('highlight');
      var checked = [];
      $("#"+select_val+" li.highlight").each(function()
        {
          var item_status = $(this).attr('value');
          checked.push(item_status);
        });
     $('button[id='+select_val+']').show("");
       /* var preparation_status = 'accept';
        $(checked).each(function(k,v)
          {
            if(v == preparation_status){
              $('button[id='+select_val+']').show("");
            }
            else{
              $('button[id='+select_val+']').hide("");
            } 
          }); */
    }
  function unselect_all(select_val)
    { 
      $('ul#'+select_val).find('li').removeClass('highlight');
      $('button[id='+select_val+']').hide("");
    }
</script>
<script type="text/javascript">
  function cook(cook_order)
    {
      var i = 1;  
      var checked_array = [];
      var checked_obj   = {};
      $("ul#"+cook_order > "li.highlight").each(function()
        {
          var order_status = $("ul#"+cook_order).attr('value');
          //alert(order_status);
          $("li.highlight").each(function()
            {
              checked_obj[i]             = {};
              checked_obj[i].item_id     = $(this).attr('id');
              checked_obj[i].item_status = $(this).attr('value');
              checked_array.push(checked_obj[i]); 
            }); 
              var jsonString = JSON.stringify(checked_array);

              var params="action=sendCookOrder&currentController=merchant&order_data="+jsonString+"&order_status="+order_status+"&order_id="+cook_order;
              busy(true);
              $.ajax({
                  type: "POST",
                  url: ajax_url,
                  data: params,
                  dataType: 'json',
                  success: function(data) 
                    {
                      alert(data.details);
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
            
        });
     
       //alert(jsonString);
    }
</script>