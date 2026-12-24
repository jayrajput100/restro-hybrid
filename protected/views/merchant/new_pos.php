<?php
    session_start();
    $merchant_id = Yii::app()->functions->getMerchantId();
    if(!empty($_POST['id']))
        {
          $get_table_name = $_POST['id'];  
        }  
 
    $kot_order_id      = $_POST['kot_order_id'];
    $get_floor_name    = $_POST['floor'];
    $waiter            = $_POST['waiter'];
    $order_id          = $_POST['order_id'];
    $order_status      = $_POST['order_status'];
    $customer_address1 = $_POST['customer_address'];

    if(isset($get_table_name))
        {
          $order_type="table order";  
        }
    else
        {
          $order_type=$_POST['order_type'];   
        }  
    $pickup_name        = $_POST['pickup_customer_name'];
    $pickup_order_type  = $_POST['pickup_order_type'];
    $phone              = $_POST['phone'];
    $cl                 = $_POST['client_id'];
    $_SESSION['customer_name'] = $_POST['customer_name'];

    if($cl)
      {
        $client_name=(array)Yii::app()->functions->ClientName($cl); 
      }
    echo CHtml::hiddenField('merchant_id',$merchant_id);
    echo CHtml::hiddenField('is_client_login',Yii::app()->functions->isClientLogin());
    echo CHtml::hiddenField('table_id',$get_table_name);
    echo CHtml::hiddenField('table_id1',$get_table_name);
    echo CHtml::hiddenField('floor_id',$get_floor_name);
    echo CHtml::hiddenField('order_type',$order_type);
    echo CHtml::hiddenField('pickup_type',$pickup_order_type);
    echo CHtml::hiddenField('client_id',$cl); 
    if(isset($kot_order_id))
      { 
        echo CHtml::hiddenField('kot_order_id',$kot_order_id);
      }
    elseif(isset($order_id))
      {
        echo CHtml::hiddenField('kot_order_id',$order_id);
      } 
    else 
      {
        echo CHtml::hiddenField('kot_order_id','');
      } 
    echo CHtml::hiddenField('order_type',$order_type);
    echo CHtml::hiddenField('pickup_name',$pickup_name);
    echo CHtml::hiddenField('delivary_name',$_POST['customer_name']);
    echo CHtml::hiddenField('tbl_customer_name',$client_name[0]['first_name']);
    echo CHtml::hiddenField('customer_phone',$client_name[0]['contact_phone']);
    echo CHtml::hiddenField('customer_delivery_addr111',$client_name[0]['street'].' '.$client_name[0]['city'].' '.$client_name[0]['state'].' '.$client_name[0]['zipcode']);

     //First We Will check the ingridents id Cooking Recipee Id and Then find Out the value of Cooking Recipee Id   
    $rem_qty   = $_SESSION['remaining_qty'];
    $data_json = array();
    $data_json = (array)Yii::app()->functions->getCookingRecipeeIdForRemainingQty($rem_qty);
    $ingridents_settings=(array)Yii::app()->functions->getIngridentsPosSettings();
?>




<form action="" method="post" accept-charset="utf-8">
  <div  class="meta-row col-lg-6 col-md-6">
    <div class="box box-primary direct-chat direct-chat-primary">
      <div class="box-header with-border" >
        <div class="form-group">
          <div class="form-group" id="ui">
            <div class="input-group input-group-sm">
              <?php
              echo CHtml::textField('phone_no','',array('onkeypress'=>'customersearch(event)',
              'class'=>'form-control pos-tip ui-autocomplete-input','placeholder'=>'Enter your number to search with country code',)); 
              ?>
              <div class="input-group-btn"> <a class="customerdata-item btn btn-info btn-flat" href="javascript:;"  tabindex="-1"> <i class="fa fa-plus" id="addIcon"></i> Add a customer</a> </div>
            </div>
            <div style="clear:both;"> </div>
          </div>
        </div>
        <div class="form-group">
          <div class="form-group" id="ui">
            <div class="input-group"> <?php echo CHtml::textField('barcode','',array('onkeypress'=>'focusNext(event)','class'=>'form-control pos-tip " ','height'=>900,'placeholder'=>'plz enter  the barcode here and press enter'));?>
              <div class="input-group-addon no-print"> <?php echo CHtml::tag('button',array('class' => 'tfbutton','onclick'=>'clickbarcode()'),
                '<i class="fa fa-arrow-right" ></i>');
                ?> </div>
            </div>
            <div style="clear:both;"> </div>
          </div>
        </div>
        <div class="customer" id="c12">
          <?php  //if($waiter)
          // {
          //   echo 'Waiter Name :'.$waiter;
          // }
             //print_r($data_json);
           ?>
        </div>
        <div class="table_name"  id="table_name" style="border:2px solid black;">
          <?php 
          if($get_table_name)
            {
              if($_SESSION['customer_name'])
                {  
                  echo  "Customer Name : ".$_SESSION['customer_name'];
                  echo  " | Table Number:".$get_table_name;
                }
              else  
                {
                  if(isset($kot_order_id))
                    {  
                      echo  "Table Number:".$get_table_name;
                    }
                  if($client_name[0]['first_name'])
                    {
                      echo "| Customer Name : ".$client_name[0]['first_name'];
                      //echo  "Address : Modasa ";
                    }
          
                echo "<br> Select Waiter :" ;  
                  echo  CHtml::dropDownList('waiter_id', isset($data['country_id'])?$data['country_id']:"", Yii::app()->functions->getWaiterId(),          
                        array(
                         //'class'=>'form-control uk-form-width-medium',
                         'data-validation'=>'required',
                         'data-tooltip'   =>"Without Waiter1",
                         //'prompt'         =>"Without Waiter"
                        ));
                } 
            }  
          else if(isset($_SESSION['customer_name']))
            { 
              echo  ucfirst('<div id="details" >
                              Customer Name    :'. $_SESSION['customer_name']. '<br>
                              Customer Address :'.$customer_address1.'<br>
                              Order Type       :'.$order_type.'<br>
                              </div>');
            }
          elseif($phone)
            {
              echo  ucfirst('<div id="details1" >
                              Customer Name : '. $pickup_name. '<br>
                              Customer Phone :'.$phone.'<br>
                              Order Type: '.$order_type.'<br>
                              </div>');
            }
          elseif ($order_type) 
            {
              echo "Order Type :".$order_type;
              echo "Order Id :".$order_id;
          
            }
          elseif ($pickup_order_type) 
            {
              echo "Order Type :".$pickup_order_type;
            }
          ?>
        </div>
      </div>
      <div  class="box-body">
        <table class="table">
          <thead>
            <tr class="active">
              <td width="10%" class="text-left"></td>
              <td width="40%" class="text-left">Item</td>
              <td width="20%" class="text-center">Item Price</td>
              <td width="10%" class="text-center">Quantity</td>
              <td width="20%" class="text-right">SubTotal</td>
            </tr>
          </thead>
        </table>
        <div class="direct-chat-messages pos"  style="padding:0px;"></div>
        <table class="table" id="totalTable" >
          <tfoot >
            <tr class="active">
              <td width="40%" class="text-left">Total Items ( <span>0</span> )</td>
              <td width="20%" class="text-right"></td>
              <td width="20%" class="text-right">Sub Total</td>
              <td width="20%" class="text-right"><span  id="total">0.00</span></td>
            </tr>
            <tr class="active">
              <td></td>
              <td></td>
              <td class="text-right">Extra Charge</td>
              <td class="text-right "><span class="pull-right"  id="extra">0.00</span></td>
            </tr>
            <tr class="active">
              <td></td>
              <td></td>
              <td class="text-right">Discount</td>
              <td class="text-right"><span class="pull-right" id="tds">0.00</span></td>
            </tr>
            <tr class="active">
              <td></td>
              <td></td>
              <td class="text-right">Tax &nbsp;<a href="#" id="pptax2"><i class="fa fa-edit"></i></a></td>
              <td class="text-right"><span class="pull-right" id="ttax2">0.00</span></td>
            </tr>
            <tr class="success">
              <td class="text-right"></td>
              <td class="text-right"></td>
              <td class="text-right"><strong> Total Payable </strong></td>
              <td class="text-right"><span class="pull-right" id="gtotal"><?php echo $_POST['total']; ?></span></td>
            </tr>
          </tfoot>
          <tfoot class="hidden-lg">
          </tfoot>
        </table>
      </div>
      <!-- Ending Of Print Class--> 
      
      <!-- Start POS Button Pay,Hold,Dicount,Cancel   -->
      <div class="box-footer" id="cart-panel">
        <div class="btn-group btn-group-justified" role="group" aria-label="...">
          <div class="btn-group" role="group" ng-controller="saveBox">
            <?php if($order_status=="Incomplete"){ ?>
            <button type="button" class="btn btn-default btn-lg" style="margin-bottom:0px;" id="payment" rel="<?php echo $cl; ?>"  rev="<?php echo $get_table_name?>" tabindex="-1" disabled> <i class="fa fa-money"></i> <span class="hidden-xs">Pay</span> </button>
            <?php } else{ ?>
            <button type="button" class="btn btn-default btn-lg" style="margin-bottom:0px;" id="payment" rel="<?php echo $cl; ?>"  rev="<?php echo $get_table_name?>" tabindex="-1"> <i class="fa fa-money"></i> <span class="hidden-xs">Pay</span> </button>
            <?php }?>
          </div>
          <div class="btn-group" role="group" ng-controller="saveBox">
            <button type="button" class="btn btn-default btn-lg" style="margin-bottom:0px;" id="kot" rel="<?php echo $order_id ?>" rez="<?php echo $cl ?>" rev="<?php session_start(); echo $get_table_name?>"> <i class="fa fa-cutlery"></i> <span class="hidden-xs">To Kitchen</span> </button>
          </div>
          <div class="btn-group" role="group" ng-controller="saveBox">
            <button type="button" class="btn btn-default btn-lg" id="suspend" tabindex="-1" style="margin-bottom:0px;"> <i class="fa fa-hand-stop-o"></i> <span class="hidden-xs">Hold</span> </button>
          </div>
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-default btn-lg" id="ppdiscount" style="margin-bottom:0px;"> <i class="fa fa-gift"></i> <span class="hidden-xs">Discount</span> </button>
          </div>
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-default btn-lg" id="reset" tabindex="-1"  style="margin-bottom:0px;"> <!-- btn-app  --> 
            <i class="fa fa-refresh"></i> <span class="hidden-xs">Cancel</span> </button>
          </div>
        </div>
      </div>
      <!-- END POS Button Pay,Hold,Dicount,Cancel --> 
      
    </div>
  </div>
  <!--leftdiv-->
  <div class="main meta-row col-lg-6 col-md-6">
    <div id="cp" class="box box-primary direct-chat direct-chat-primary">
      <div class="box-header with-border cattegory-slider" style="padding:0px;">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-1 col-md-1 hidden-sm hidden-xs text-center slick-button cat-prev" style="padding:0;border-right:solid 1px #EEE;"> 
              <a class="prev" id="prev2" href="#"><i style="font-size:20px;line-height:40px;" class="fa fa-arrow-left"></i></a> </div>
            <div class="col-lg-10 col-md-10 col-sm-12 add_slick_inside" style="padding:0;">
              <div class="slick slick-wrapper slick-initialized slick-slider">
                <div class="slick-track" id="cats">
                  <?php 
          $menu     = (array)Yii::app()->functions->getPosMerchantMenu($merchant_id);
          $category = (array)Yii::app()->functions->categoryItem();
          ?>
                  <!--  <li class="active">
          <a class="gray" href="#tabs-all" data-toggle="tab" id="tag" data-value="<?php echo $val['cat_id'] ?>">All </a> 
          </li> -->
                  <?php  foreach((array)$category as $val){ ?>
                  <?php if($val['cat_id'] == 1)  {  ?>
                  <div  href="#tabs-<?php echo $val['cat_id']?>" data-toggle="tab" id="tag" data-value="<?php echo $val['cat_id'] ?>" style="padding:0px 20px;font-size:20px;line-height:40px;border-right:solid 1px #EEE;margin-right:-1px;" class="text-center slick-item slick-slide"><?php echo $val['category_name']?></div>
                  <?php }  else  { ?>
                  <div  href="#tabs-<?php echo $val['cat_id']?>" data-toggle="tab" id="tag" data-value="<?php echo $val['cat_id'] ?>" style="padding:0px 20px;font-size:20px;line-height:40px;border-right:solid 1px #EEE;margin-right:-1px;" class="text-center slick-item slick-slide"><?php echo $val['category_name']?></div>
                  <?php  }  ?>
                  <?php } ?>
                </div>
              </div>
            </div>
            <div class="col-lg-1 col-md-1 hidden-sm hidden-xs text-center slick-button cat-next" style="padding:0;border-left:solid 1px #EEE;"><a class="next" id="next2" href="#"><i style="font-size:20px;line-height:40px;" class="fa fa-arrow-right"></i></a></div>
          </div>
        </div>
      </div>
      <div class="tab-content">
        <?php $category=(array)Yii::app()->functions->categoryItem(); ?>
        <?php   foreach((array)$category as $val) { ?>
        <?php if($ingridents_settings['option_value']=="yes") {
          if($val['cat_id']==1){ ?>
        <div class="tab-pane inactive" id="tabs-<?php echo $val['cat_id']?>">
          <div id="item-list">
            <?php 
              $data2  = array(); 
              $item   = Yii::app()->functions->getItemByCategory($val['cat_id']); 
              $result = array();
              foreach((array)$item as $val_item)
                {   
                  $x = 0;
                  $data2[$val_item['item_id']]=$val_item['cooking_rec'];      
                }  
              $data_json = array_flip($data_json);
              $filtered  = array_filter($data2, function($el) use($data_json)
                {
                  $data  = isset( $data_json[$el[1]]) . isset( $data_json[$el[0]]);
                  return $data; 
                }); 
              $data1=array_diff_assoc_recursive($data2, $filtered);  
              foreach((array)$item as $val_item)
                {    
                  if(in_array($val_item['cooking_rec'],$data1))
                    {  ?>
            <?php if($val_item['photo']){ ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item"> <img src="<?php echo Yii::app()->request->baseUrl; ?>/upload/<?php echo $val_item['photo']?>" style="width:60px;height:60px;" class="img-rounded">
            <?php } else { ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item"><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/default.png" style="width:60px;height:60px;" class="img-rounded">
            <?php } ?>
            <div class="left"> <?php echo $val_item['item_name']?> </div>
            <div class="right food-price-wrap">
              <?php if (is_array($val_item['prices']) && count($val_item['prices'])>=1):?>
              <?php if (!empty($val_item['discount'])):?>
              <div class="normal-price left"> <strike> <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?> </strike> </div>
              <div class="sale-price left"> <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']-$val_item['discount']));?> </div>
              <?php else :?>
              <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
              <?php endif;?>
              <?php endif;?>
            </div>
            </a>
            <?php 
              }
              } 
              ?>
          </div>
        </div>
        <?php } else { ?>
        <div class="tab-pane inactive" id="tabs-<?php echo $val['cat_id']?>">
          <div id="item-list">
            <?php 
              $item=Yii::app()->functions->getItemByCategory($val['cat_id']); 
              $data2=array(); 
              foreach((array)$item as $val_item)
                { 
                  $data2[$val_item['item_id']]=$val_item['cooking_rec']; 
                }
              $data_json = array_flip($data_json);
              $filtered = array_filter($data2, function( $el) use($data_json) {
                  $data= isset($data_json[$el[1]]) . isset( $data_json[$el[0]]);
                  return $data; 
                  
                }); 
                  
              $data3=array_diff_assoc_recursive($data2, $filtered);  
                foreach($item as $val_item)
                  { 
                    if(in_array($val_item['cooking_rec'],$data1))  { ?>
            <?php if($val_item['photo']){ ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item" ><img src=" <?php echo Yii::app()->request->baseUrl; ?>/upload/<?php echo $val_item['photo']?>" style="width:60px;height:60px;" class="img-rounded">
            <?php } else{ ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item" ><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/default.png" style="width:60px;height:60px;" class="img-rounded">
            <?php } ?>
            <div class="left"> <?php echo $val_item['item_name']?> </div>
            <div class="right food-price-wrap">
              <?php if (is_array($val_item['prices']) && count($val_item['prices'])>=1):?>
              <?php if (!empty($val_item['discount'])):?>
              <div class="normal-price left"> <strike>
                <?php 
                      echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
              </div>
              </strike>
              <div class="sale-price left">
                <?php 
                      echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']-$val_item['discount']));
                      ?>
              </div>
              <?php else :?>
              <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
              <?php endif;?>
              <?php endif;?>
            </div>
            </a>
            <?php  } ?>
            <?php  }  //For Each  --> foreach($item as $val_item) ?>
          </div>
        </div>
        <?php } 
          }
          else
          {
          
            if($val['cat_id']==1) { ?>
        <div class="tab-pane inactive" id="tabs-<?php echo $val['cat_id']?>">
          <div id="item-list">
            <?php 
              $data2 = array(); 
              $item  = Yii::app()->functions->getItemByCategory($val['cat_id']); 
               foreach((array)$item as $val_item)
                  {  ?>
            <?php if($val_item['photo']){ ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item" ><img  src="<?php echo Yii::app()->request->baseUrl; ?>/upload/<?php echo $val_item['photo']?>" style="width:60px;height:60px;" class="img-rounded">
            <?php } else{ ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item" ><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/default.png" style="width:60px;height:60px;" class="img-rounded">
            <?php } ?>
            <div class="left"><?php echo $val_item['item_name']?></div>
            <div class="right food-price-wrap">
              <?php if (is_array($val_item['prices']) && count($val_item['prices'])>=1):?>
              <?php if (!empty($val_item['discount'])):?>
              <div class="normal-price left"> <strike>
                <?php 
                      echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
                </strike> </div>
              <div class="sale-price left">
                <?php 
                      echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']-$val_item['discount']));
                      ?>
              </div>
              <?php else :?>
              <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
              <?php endif;?>
              <?php endif;?>
            </div>
            </a>
            <?php } ?>
          </div>
        </div>
        <?php  } else  {  ?>
        <div class="tab-pane inactive active" id="tabs-<?php echo $val['cat_id']?>">
          <div id="item-list">
            <?php $item=Yii::app()->functions->getItemByCategory($val['cat_id']); ?>
            <?php  foreach((array)$item as $val_item){ ?>
            <?php if($val_item['photo']){ ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item" ><img src="<?php echo Yii::app()->request->baseUrl; ?>/upload/<?php echo $val_item['photo']?>" style="width:60px;height:60px;" class="img-rounded">
            <?php } else{ ?>
            <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="col-lg-2 col-md-3 col-xs-6 pos-item" ><img  src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/default.png" style="width:60px;height:60px;" class="img-rounded">
            <?php } ?>
            <span> <?php echo $val_item['item_name']?> </span>
            <?php /*?> <div class="right food-price-wrap">
                <?php if (is_array($val_item['prices']) && count($val_item['prices'])>=1):?>
                <?php if (!empty($val_item['discount'])):?>
                <div class="normal-price left"> <strike>
                  <?php 
                      echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
                </div>
                </strike>
                <div class="sale-price left">
                  <?php 
                      echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']-$val_item['discount']));
                      ?>
                </div>
                <?php else :?>
                <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
                <?php endif;?>
                <?php endif;?>
              </div><?php */?>
            </a>
            <?php } ?>
          </div>
        </div>
        <?php  } ?>
        <?php  } ?>
        <?php } ?>
        <div style="clear:both;"></div>
      </div>
    </div>
  </div>
</form>
<div id="javascript" style="display:none;"> </div>

<!-- <?php 
  function array_diff_assoc_recursive($array1, $array2)
    {
      foreach($array1 as $key => $value)
        {
          if(is_array($value))
            {
              if(!isset($array2[$key]))
                {
                  $difference[$key] = $value;
                }
              elseif(!is_array($array2[$key]))
                {
                  $difference[$key] = $value;
                }
              else
                {
                  $new_diff = array_diff_assoc_recursive($value, $array2[$key]);
                  if($new_diff != FALSE)
                    {
                      $difference[$key] = $new_diff;
                    }
                }
            }
          elseif(!isset($array2[$key]) || $array2[$key] != $value)
            {
              $difference[$key] = $value;
            }
        }
      return !isset($difference) ? 0 : $difference;
    }
?> --> 
<!--
 screen 1:  
  <div style="clear:both;"  id="screen" style="display: none;"></div>
   
    
<table id="two">
    <tbody>
     <th>item_name</th>
     <th>qty</th>
     <th>price</th>   
    </tbody>
</table>

</div>
  
   <div style="clear:both;"></div>
 </div>

 </div>
  </div>
 </form>   
 

 </div>
 </div>
 <div class="clear"></div>

  <button id="sp_bill" class="btn btn-default">Bill </button>
--> 

<script type="text/javascript">
  function focusNext(evt) {
    evt = (evt) ? evt : event;
    var id = document.getElementById('barcode').value;

    var charCode = (evt.charCode) ? evt.charCode :
      ((evt.which) ? evt.which : evt.keyCode);
    if (charCode == 13) {
      var menulink = "javascript:;";
      var menuclass = "menu-item-sequence";
      var menurel = id;
      //         <---call the link when enter the product -id-->       //
      var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
      $("#javascript").append(link);
      $(link.click());
    }
  }

  function clickbarcode() {
    var id = document.getElementById('barcode').value;
    var menulink = "javascript:;";
    var menuclass = "menu-item-sequence";
    var menurel = id;
    //         <---call the link when enter the product -id-->       //
    var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  }
</script> 
<script type="text/javascript">
  function customersearch(evt) {
    evt = (evt) ? evt : event;
    var id;
    id = document.getElementById('phone_no').value;

    var charCode = (evt.charCode) ? evt.charCode :
      ((evt.which) ? evt.which : evt.keyCode);
    if (charCode == 13) {
      $("#phone_no").blur();
      var menulink = "javascript:;";
      var menuclass = "menu-item-customersearch-detail";
      var menurel = id;
      //  call the link when enter the product -id       //
      var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
      $("#javascript").append(link);
      $(link.click());
    }

  }
</script> 
<script type="text/javascript">
  function okcustomer() {
    var id = "\\";
    id = document.getElementById('phone_no').value;
    var menulink = "javascript:;";
    var menuclass = "menu-item-customersearch-detail";
    var menurel = id;
    var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  }
</script> 
<script>
  function table() {
    var table_type = document.getElementById("table_id").value;
    if (table_id == 0) {
      document.location.href = "<?php  echo Yii::app()->request->baseUrl; ?>/merchant/tables";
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
  function takewaiter() {
    var id = document.getElementById("waiter_id").value;
    if (id) {
      //var urlToPost='<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos';
      var url = 'pos';
      var form = $('<form  method="post">' +
        '<input type="hidden" id="waiter" name="waiter" value="' + id + '" />' +
        '</form>');
      $('body').append(form);
      $(form).submit();
    }
  }
</script> 

<!--  Keyboard section   --> 
<script type="text/javascript">
  $("#phone_no").keyboard({
    usePreview: false,
    preventPaste: true,
    alwaysOpen: false,
    openOn: 'click',
    layout: 'custom',
    display: {
      'a': '\u2714:Accept (Shift-Enter)',
      'accept': 'Accept:Accept (Shift-Enter)',
      'enter2': 'Enter:Enter ',
      'bksp': 'Bksp:Backspace',
      'b': '\u2190:Backspace',
      'c': '\u2716:Cancel (Esc)',
      'cancel': 'Cancel:Cancel (Esc)',
      'clear': 'C:Clear'
    },
    position: { of: $(window), // null = attach to input/textarea; use $(sel) to attach elsewhere
      my: 'center bottom',
      at: 'center bottom',
      at2: 'center bottom' // used when "usePreview" is false
    },

    customLayout: {
      'default': [
        '1 2 3 {b}',
        '4 5 6 {clear}',
        '7 8 9 0 ',
        '{accept} {cancel}'
      ]
    },
    accepted: function(event, keyboard, el) {
      id = document.getElementById('phone_no').value;
      var menulink = "javascript:;";
      var menuclass = "menu-item-customersearch-detail";
      var menurel = id;
      //        
      var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
      $("#javascript").append(link);
      $(link.click());
    },
  });

  //display virtual keyboard for barcode
  $("#barcode").keyboard({
    usePreview: false,
    restrictInput: true,
    preventPaste: true,

    alwaysOpen: false,
    openOn: 'click',
    layout: 'custom',

    display: {
      'a': '\u2714:Accept (Shift-Enter)',
      'accept': 'Accept:Accept (Shift-Enter)',
      'enter2': 'Enter :Enter',
      'bksp': 'Bksp:Backspace',
      'b': '\u2190:Backspace',
      'c': '\u2716:Cancel (Esc)',
      'cancel': 'Cancel:Cancel (Esc)',
      'clear': 'C:Clear'

    },
    position: { of: $(window), // null = attach to input/textarea; use $(sel) to attach elsewhere
      my: 'center bottom',
      at: 'center bottom',
      at2: 'center bottom' // used when "usePreview" is false
    },

    customLayout: {
      'default': [
        '1 2 3 {b}',
        '4 5 6 {clear}',
        '7 8 9 0 ',
        '{accept} {cancel}'
      ]
    },
    accepted: function(event, keyboard, el) {
      var id = document.getElementById('barcode').value;
      var menulink = "javascript:;";
      var menuclass = "menu-item-sequence";
      var menurel = id;
      //         <---call the link when enter the product -id-->       //
      var link = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
      $("#javascript").append(link);
      $(link.click());
    }
  });
</script> 
<script type="text/javascript">
  //keyboard action for barcode

  $.extend($.keyboard.keyaction, {
    enter: function(base) {
      base.accept();
    }
  });
  /*
  $.keyboard.keyaction.enter = function(base){
    if (base.el.tagName === "INPUT") {
      base.accept();      // accept the content
      // submit form on enter
    } 
  };
  */
</script> 
<script type="text/javascript">
  $(function() {
    $('#displayElem').html('1'); // This line is not required (I just up the system and say there is 1 tab in the <div id="messagesAlert"></div> markup)
    $('#myTab a[href="#addTab"]').on('click', function() { // Click event on the "Add Tab" button
      var nbrLiElem = ($('ul#myTab li').length) - 1; // Count how many <li> there are (minus 1 because one <li> is the "Add Tab" button)
      // Add a <li></li> line before the last-child
      // Including the complete structure: the li ID, the <a href=""></a> etc... check the Bootstrap togglable tabs structure
      $('ul#myTab li:last-child').before('<li id="li' + (nbrLiElem + 1) + '"><a href="#tab' + (nbrLiElem + 1) + '" role="tab" data-toggle="tab">Tab ' + (nbrLiElem + 1) + ' <button type="button" class="btn btn-warning btn-xs" onclick="removeTab(' + (nbrLiElem + 1) + ');"><span class="glyphicon glyphicon-remove"></span></button></a>');
      // Add a <div></div> markup after the last-child of the <div class="tab-content">
      $('div.tab-content div:last-child').after('<div class="tab-pane fade" id="tab' + (nbrLiElem + 1) + '"><div class="pos' + (nbrLiElem + 1) + '" ></div></div>');
      nbrLiElem = nbrLiElem + 1; // 1 more element in the tab system
      $('#displayElem').html(nbrLiElem); // This line is not required (I just display, inside the <div id="messagesAlert"></div> markup, how many tabs there is)
    });
  });

  function removeTab(liElem) { // Function remove tab with the <li> number
    if (confirm("Are you sure?")) { // Display "Are you sure message" and wait for you to press "Ok"
      $('ul#myTab > li#li' + liElem).fadeOut(1000, function() {
        $(this).remove(); // Remove the <li></li> with a fadeout effect
        $('#messagesAlert').text(''); // Empty the <div id="messagesAlert"></div>
      });

      $('div.tab-content div#tab' + liElem).remove(); // Also remove the correct <div> inside <div class="tab-content">

      $('ul#myTab > li').not('#last').not('#li' + liElem).each(function(i) { // Select all <li> from <ul id="myTab"> except the last (with is the "Add Tab" button) and without the one we deleted
        var getAttr = $(this).attr('id').split('li'); // We get the <li> div attribute
        $('ul#myTab li#li' + getAttr[1]).attr('id', 'li' + (i + 1)); // We change the div attribute of all <li>: the first is 1, then 2, then 3...

        var tabContent = 'Tab ' + (i + 1); // 
        if (getAttr[1] != 1) tabContent += ' <button type="button" class="btn btn-warning btn-xs" onclick="removeTab(' + (i + 1) + ');"><span class="glyphicon glyphicon-remove"></span></button>';
        $('#myTab a[href="#tab' + getAttr[1] + '"]').html(tabContent) // tabContent variable, inside the <li>. We change the number also, 1, then 2, then3...
          .attr('href', '#tab' + (i + 1)); // Same for the href attribute

        $('div.tab-content div#tab' + getAttr[1]).html('  <div class="pos" ></div>') // We do the same for all <div> from <div class="tab-content">: we change the number: 1, then 2, then 3...
          .attr('id', 'tab' + (i + 1)); // Same for the id attribute

        $('#displayElem').html(i + 1); // This line is not required (I just display, inside the <div id="messagesAlert"></div> markup, how many tabs there is)
      });

      $('#messagesAlert').html('<div class="alert alert-danger" id="alertFadeOut">This tab has been deleted!</div>'); // Message saying that the tab has been deleted
    }
    return false;
  }
</script>