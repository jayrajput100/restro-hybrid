<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/assets/css/posajax.css" type="text/css">
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/jquery.carouFredSel-6.2.1.js"></script>
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet" />
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet" />
<link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/css/store.css?ver=1.0" rel="stylesheet" />
<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/jquery.keyboard.js"></script>

<?php
  $merchant_id = Yii::app()->functions->getMerchantId();
  $c_id        = $this->data['id'];
  $na          = $this->data['value'];
  $name        = trim($na);

  echo CHtml::hiddenField('merchant_id', $merchant_id);
  echo CHtml::hiddenField('is_client_login', Yii::app()->functions->isClientLogin());
  $order = array();
  $item  = Yii::app()->functions->getkotitemstatus();
  foreach ($item as $key => $value) {
      if ($value['count(item_id)']) {
          $order[] = $value['order_id'];
          $data[]  = Yii::app()->functions->getgreencolor($value['order_id']);
      }
  }
  foreach ($data as $key => $val) {
      foreach ($val as $key => $va) {
          foreach ($va as $key => $value) {
              $green[] = $value;
          }
      }
  }
  $order_complete1 = Yii::app()->functions->getordercompleteorderid();
  $c               = array_intersect($green, $order_complete1);
  $result          = array_diff($green, $c);
?>


<form class="frm-customer" id="frm-customer" method="POST" onsubmit="return false;">
  <div  class="view-item-wrap">
    <div class="header">
      <a href="javascript:close_fb();" class="close close_receipt" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">×</i></a>
      <h3 class="modal-title" id="myModalLabel"><?php echo Yii::t("default","Select Table")?></h3>
    </div>
    <hr> 
    <div class="body">
      <div class="section">
        <div class="uk-form-row">
          <div class="content">
            <div class="c1">
              <div id="pos">
                <input type="hidden" value="1" name="merchant_id" id="merchant_id">
                <input type="hidden" value="" name="is_client_login" id="is_client_login"> 
                <div id="cpinner">
                  <div id="catContainer">
                    <div class="list_carousel">
                      <div class="caroufredsel_wrapper">
                        <ul id="cats">
                           <?php  $floorcategory = Yii::app()->functions->FloorCategoryDisplay($merchant_id);
                            foreach($floorcategory as $val)  { ?>
                              <?php  if($val['floor_id'] == 2){ ?>  
                                  <li class="active">
                                    <a class="gray" href="#tabs-<?php echo $val['floor_id']?>" data-toggle="tab" id="tag" data-value="<?php echo $val['floor_id'] ?>" ><?php echo $val['floor_name']?></a></li>
                                <?php } else {?>
                                  <li>
                                    <a class="gray" href="#tabs-<?php echo $val['floor_id']?>" data-toggle="tab" id="tag" data-value="<?php echo $val['floor_id'] ?>"><?php echo $val['floor_name']?></a>
                                  </li>
                                <?php } ?>
                          <?php } ?>               
                        </ul>
                      </div>
                      <a class="prev" id="prev2" href="#" style="display: block;"><span>prev</span></a> 
                      <a class="next" id="next2" href="#" style="display: block;"><span>next</span></a>
                        <div class="pagination" id="pager2" style="display: inline-block;">
                          <a href="#" class="selected"><span>1</span></a>
                          <a href="#"><span>2</span></a></div>
                        </div>
                    </div>
                  </div>
                  <div id="proContainer">
                    <div id="ajaxproducts">
                      <div id="proajax">
                        <div class="tab-content">
                          <?php 
                            $floorcategory = Yii::app()->functions->FloorCategoryDisplay($merchant_id);
                            $color_table   = Yii::app()->functions->getcolorkot();  ?>
                          <?php  foreach($floorcategory as $val)
                             { $i=0;
                            if($val['floor_id']==2)
                              {  
                                foreach($color_table as $v_color)
                                  {
                                    $color[] = $v_color['table_id'];
                                    $date    = $v_color['date_created'];
                                    $time[]  = $v_color['time'];
                                  }
                                if($green)
                                  {
                                    $d      = array_intersect($color, $green);
                                    $yellow = array_diff($color, $d); 
                                  }
                                else
                                  {
                                    $yellow = $color;
                                  } 
                                $i++;
                              ?>
                                <div class="tab-pane active" id="tabs-<?php echo $val['floor_id']?>">
                                  <?php $data1 = Yii::app()->functions->getFloorTableDataItem($val['floor_id']);
                                  $floor_json = isset($data1['floor_json_details'])?(array)json_decode($data1['floor_json_details']):false; 
                                  $i=0;$j=1;$size=count($color);
                                  foreach($floor_json as $val_key=>$val_json)
                                    {  
                                      if(in_array($val_key,$yellow))
                                        {      
                                          sort($color);
                                          $cid         = Yii::app()->functions->getclientidfromtable($val_key);
                                          $order_table = Yii::app()->functions->getorderidfromtable($val_key);
                                          $client_name = Yii::app()->functions->getCustomerName($cid);
                                          ?>
                                        <!-- <button id="tables_button" class="yellow bot" name="<?php echo $val_key;?>" value="<?php echo $val['floor_name']?>" onclick="yellowvalue(this.name,this.value,<?php echo ($c_id)? $c_id:$cid[0]['client_id'] ?>,'<?php echo $name ?>',<?php echo $order_table[0]['kot_order_id'] ?>,'<?php echo $order_table[0]['waiter_id'] ?>' )"><?php echo $val_key ?> <BR>Total Capacity:<?php echo $val_json ?><BR> <?php print_r($client_name);?></button> -->
                                        
                                        <a name="<?php echo $val_key;?>"  value="<?php echo $val['floor_name']?>"  onclick="yellowvalue(this.name,this.value,<?php echo ($c_id)? $c_id:$cid[0]['client_id'] ?>,'<?php echo $name ?>',<?php echo $order_table[0]['kot_order_id'] ?>,'<?php echo $order_table[0]['waiter_id'] ?>' )"  rel="" class="pos-item btn-prni btn-default product pos-tip" style="height: 150px;border-radius: 5px">
                                        <i><img src="<?php echo Yii::app()->request->baseUrl;?>/upload/table/table.png"></i>
                                        <div class="sale-price left" style="color: black">Status : Busy</div>
                                        <div class="sale-price left" style="color: black"><?php echo $val_key;?></div>
                                        <div class="sale-price left" style="color: black">00 : 00 : 00</div>
                                        <!-- <div class="sale-price left" style="color: black">Total Capacity:<?php echo $val_json ?></div>
                                        <div class="sale-price left" style="color: black"><?php print_r($client_name);?></div> -->
                                      </a>


                                    <?php $i++; } else { ?>
                                      <a name="<?php echo $val_key;?>"  onclick="takevalue(this.name,<?php echo $val['floor_id']?>,<?php echo $c_id ?>,'<?php echo $name ?>')"  rel="" class="pos-item btn-prni btn-default product pos-tip" style="height: 150px;border-radius: 5px">
                                        <i><img src="<?php echo Yii::app()->request->baseUrl;?>/upload/table/table.png"></i>
                                        <div class="sale-price left" style="color: black">Status:</div>
                                        <div class="sale-price left" style="color: black"><?php echo $val_key;?></div>
                                        <div class="sale-price left" style="color: black">00 : 00 : 00</div>
                                      </a>

                                      <!-- <button id="" class="white bot" name="<?php echo $val_key;?>" value="<?php echo $val['floor_name']?>" onclick="takevalue(this.name,this.value,<?php echo $c_id ?>,'<?php echo $name ?>')"><?php echo $val_key;?></button> -->

                                      <?php } } ?>
                                </div>

                            <?php } else { ?>
                              <div class="tab-pane inactive" id="tabs-<?php echo $val['floor_id']?>">
                                <?php 
                                   $data1      = Yii::app()->functions->getFloorTableDataItem($val['floor_id']);
                                   $floor_json = isset($data1['floor_json_details'])?(array)json_decode($data1['floor_json_details']):false; 
                                  $j=1; $size  = count($color);
                                  foreach($floor_json as $val_key=>$val_json) { ?>
                                    <?php if(in_array($val_key,$order_complete1)){ ?>
                                        <?php $cid         = Yii::app()->functions->getclientidfromtable($val_key);
                                              $order_table = Yii::app()->functions->getorderidfromtable($val_key);
                                              $client_name = Yii::app()->functions->getCustomerName($cid[0]['client_id']);
                                        ?>
                                      <!-- <button id="tables_green" class="green_order bot" name="<?php echo $val_key;?>" value="<?php echo $val['floor_id']?>" onclick="takevalue(this.name,this.value,<?php echo ($c_id)? $c_id:$cid[0]['client_id'] ?>,'<?php echo $name ?>',<?php echo $order_table[0]['kot_order_id'] ?>)">Table NO :<?php echo $val_key ?> <BR>Total Seat:<?php echo $val_json ?><br>Custo : <?php echo $client_name[0]['first_name'];?></button> -->

                                      <a name="<?php echo $val_key;?>" value="<?php echo $val['floor_id']?>" onclick="takevalue(this.name,this.value,<?php echo ($c_id)? $c_id:$cid[0]['client_id'] ?>,'<?php echo $name ?>',<?php echo $order_table[0]['kot_order_id'] ?>)" rel="" class="pos-item btn-prni btn-default product pos-tip" style="height: 150px;border-radius: 5px">
                                      <i><img src="<?php echo Yii::app()->request->baseUrl;?>/upload/table/table.png"></i>
                                      <div class="sale-price left" style="color: black">Status:</div>
                                      <div class="sale-price left" style="color: black"><?php echo $val_key;?></div>
                                      <div class="sale-price left" style="color: black">00:00:00</div>
                                    </a>
                                    

                                   <?php }  else if(in_array($val_key,$yellow)) { ?>
                                    <?php $cid         = Yii::app()->functions->getclientidfromtable($val_key);
                                          $order_table = Yii::app()->functions->getorderidfromtable($val_key);
                                          $client_name = Yii::app()->functions->getCustomerName($cid);
                                    ?>
                                   <!--  <button id="tables_button" class="yellow bot" name="<?php echo $val_key;?>" value="<?php echo $val['floor_name']?>" onclick="yellowvalue(this.name,this.value,<?php echo ($c_id)? $c_id:$cid[0]['client_id'] ?>,'<?php echo $name ?>',<?php echo $order_table[0]['kot_order_id'] ?>,'<?php echo $order_table[0]['waiter_id'] ?>' )"><?php echo $val_key ?> <BR>Total Capacity:<?php echo $val_json ?><?php print_r($client_name);?></button> -->

                                    <a name="<?php echo $val_key;?>" value="<?php echo $val['floor_name']?>" onclick="yellowvalue(this.name,this.value,<?php echo ($c_id)? $c_id:$cid[0]['client_id'] ?>,'<?php echo $name ?>',<?php echo $order_table[0]['kot_order_id'] ?>,'<?php echo $order_table[0]['waiter_id'] ?>' )" rel="" class="pos-item btn-prni btn-default product pos-tip" style="height: 150px;border-radius: 5px">
                                      <i><img src="<?php echo Yii::app()->request->baseUrl;?>/upload/table/table.png"></i>
                                      <div class="sale-price left" style="color: black">Status:</div>
                                      <div class="sale-price left" style="color: black"><?php echo $val_key;?></div>
                                      <div class="sale-price left" style="color: black">00:00:00</div>
                                    </a>


                                    <?php $i++;$j++; } else { ?>

                                   <!--  <button id="" class="white bot" name="<?php echo $val_key;?>" value="<?php echo $val['floor_name']?>" onclick="takevalue(this.name,this.value,'<?php echo $c_id ?>','<?php echo $name ?>')">Table Name : <?php echo $val_key;?><br> Total Seat :<?php  echo$val_json; ?><br></button> -->

                                    <a name="<?php echo $val_key;?>" value="<?php echo $val['floor_name']?>" onclick="takevalue(this.name,this.value,'<?php echo $c_id ?>','<?php echo $name ?>')" rel="" class="pos-item btn-prni btn-default product pos-tip" style="height: 150px;border-radius: 5px">
                                      <i><img src="<?php echo Yii::app()->request->baseUrl;?>/upload/table/table.png"></i>
                                      <div class="sale-price left" style="color: black">Status:</div>
                                      <div class="sale-price left" style="color: black"><?php echo $val_key;?></div>
                                      <div class="sale-price left" style="color: black">00:00:00</div>
                                    </a>

                                <?php }  ?> 
                              <?php } ?>
                              </div>
                            <?php } ?>
                          <?php } ?> <!-- End Of Foreach $floorcategory loop -->
                           
                          <button class="yellow cot"></button> In Kitchen <br>
                          <button class="white cot"></button>  Availble Table <br>            
                          <button class="green2 cot"></button> Ready Food 
                          <div style="clear:both;"></div>
                        </div>
                      </div>
                    </div>
                    <div style="clear:both;"></div>
                  </div>
                  <div style="clear:both;"></div>
                </div>
              </div>
              <div class="clear"></div>
              <div id="myformcontainer"></div>
            </div>
          </div>
        </div>
      </div>
       <hr>
      <div class="action-wrap">
        <div class="inner right">
          <a href="javascript:close_fb();" class="uk-button uk-button-danger"><?php echo Yii::t("default","Close")?></a> </div>
          <div class="clear"></div>
        </div>
        <div class="clear"></div>
      </div>
    </div>
   
    
  </div>
</form>


<script>
  function takevalue(id,floor,c_id,name,order_table) {
    if (id) {
      var str = name.trim();
      var url = '<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos/';
      var form = $('<form action="' + url + '" method="post">' +
        '<input type="hidden" id="id" name="id" value="' + id + '" />' + '<input type="hidden" id="floor" name="floor" value="' + floor + '" />' +
        '<input type="hidden" id="client_id" name="client_id" value="' + c_id + '" />' +
        '<input type="hidden" id="kot_order_id" name="kot_order_id" value="' + order_table + '" />' +
        '<input type="text" id="customer_name" name="customer_name" value="' + str + '" />' +
        '<input type="hidden" id="order_type" name="order_type" value="tableorder" />' +
        '<input type="hidden" id="order_status" name="order_status" value="Complete"/>' +
        '</form>');
      $('body').append(form);
     $(form).submit();
    }
  }
</script>
<script type="text/javascript">
  function yellowvalue(id, floor, c_id, name, order_table, waiter_id) {
    if (id) {
      var str = name.trim();
     // alert(waiter_id);
      var url = '<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos/';
      var form = $('<form action="' + url + '" method="post">' +
        '<input type="hidden" id="id" name="id" value="' + id + '" />' + '<input type="hidden" id="floor" name="floor" value="' + floor + '" />' +
        '<input type="hidden" id="client_id" name="client_id" value="' + c_id + '" />' +
        '<input type="hidden" id="kot_order_id" name="kot_order_id" value="' + order_table + '" />' +
        '<input type="hidden" id="waiter_id" name="waiter_id" value="' + waiter_id + '" />' +
        '<input type="hidden" id="customer_name" name="customer_name" value="' + str + '" />' +
        '<input type="hidden" id="order_type" name="order_type" value="tableorder" />' +
        '<input type="hidden" id="order_status" name="order_status" value="Incomplete" />' +
        '</form>');
      $('#javascript').append(form);
      $(form).submit();
    }
  }
</script>
<script>
  $('#cats').carouFredSel({
    auto: false,
    prev: '#prev2',
    next: '#next2',
    pagination: "#pager2",
    mousewheel: true,
    swipe: {
      onMouse: true,
      onTouch: true
    }
  });
</script>
<script type="text/javascript">
  var timerData = [];

  function secondPassed(row) {
    var seconds = timerData[row].remaining;
    var minutes = Math.round((seconds + 30) / 60);
    var remainingSeconds = seconds % 60;
    if (remainingSeconds < 10) {
      remainingSeconds = "0" + remainingSeconds;
    }
    $("#countdown" + row).html(minutes + ":" + remainingSeconds);

    if (seconds === 0) {
      clearInterval(timerData[row].timerId);
      $("#countdown" + row).html("Buzz Buzz");
      $("#add_" + row).show();
      $("#1add_" + row).show();
      $("#added_" + row).hide();
      $("#block_" + row).hide();
      $("#sale_" + row).show();
      $("#1sale_" + row).show();
    } else {
      seconds++;
    }
    timerData[row].remaining = seconds;
  }

  function timer(row, sec) {
    timerData[row] = {
      remaining: sec,
      timerId: setInterval(function() {
        secondPassed(row);
      }, 1000)
    };
    var sec = timerData[row].timerId;
  }
  timer(1, 001);
  timer(2, 002);
</script>
