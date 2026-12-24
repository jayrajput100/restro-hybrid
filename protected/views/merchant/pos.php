<?php
session_start();
$merchant_id = Yii::app()->functions->getMerchantId();
$website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);

if ( !empty( $_POST[ 'id' ] ) )
{
	$get_table_name = $_POST[ 'id' ];
}

$kot_order_id = $_POST[ 'kot_order_id' ];
$get_floor_name = $_POST[ 'floor' ];
$waiter = $_POST[ 'waiter' ];
$order_id = $_POST[ 'order_id' ];
$order_status = $_POST[ 'order_status' ];
$customer_address1 = $_POST[ 'customer_address' ];

if ( isset( $get_table_name ) )
{
	$order_type = "table order";
}
else
{
	$order_type = $_POST[ 'order_type' ];
}

$pickup_name = $_POST[ 'pickup_customer_name' ];
$pickup_order_type = $_POST[ 'pickup_order_type' ];
$phone = $_POST[ 'phone' ];
$cl = $_POST[ 'client_id' ];
$_SESSION[ 'customer_name' ] = $_POST[ 'customer_name' ];

if ( $cl )
{
	$client_name = Yii::app()->functions->ClientName( $cl );
}

if ( $client_name )
{
	$clientAddress = $client_name[ 0 ][ 'street' ] . ' ' . $client_name[ 0 ][ 'city' ] . ' ' . $client_name[ 0 ][ 'state' ] . ' ' . $client_name[ 0 ][ 'zipcode' ];
}

$rem_qty = $_SESSION[ 'remaining_qty' ];

$data_json = array();
$data_json = Yii::app()->functions->getCookingRecipeeIdForRemainingQty( $rem_qty );

$ingridents_settings = Yii::app()->functions->getIngridentsPosSettings();

//Error Start From here
$menu = (array)Yii::app()->functions->getPosMerchantMenu($merchant_id);
$category = (array)Yii::app()->functions->categoryItem();

?>
<style type="text/css">
	.closeBtn:focus {
   outline: none;
 }
 .close {
   color: gray;
 }
 .wrapper {
   position: relative;
   margin: 0 auto;
   overflow: hidden;
   padding: 0px;
   height: 51px;
 }
 .nav-link .active .show {
   border-bottom: 0px solid #dee2e6;
 }
 .list {
   position: absolute;
   left: 0px;
   top: 0px;
   min-width: 3500px;
   margin-top: 0px;
 }
 .list li {
   display: table-cell;
   position: relative;
   text-align: center;
   cursor: grab;
   cursor: -webkit-grab;
   color: #efefef;
   vertical-align: middle;
 }
 .scroller {
   text-align: center;
   cursor: pointer;
   display: none;
   padding: 13px;
   white-space: no-wrap;
   vertical-align: middle;
   background-color: #1976d2;
   width: 35px;
 }
 .scroller-right {
   float: right;
 }
 .scroller-left {
   float: left;
 }
 #itemList {
   border-radius: 2px;
 }
 small {
   display: block;
   white-space: nowrap;
   overflow: hidden;
   text-overflow: ellipsis;
 }
 .form-control {
   min-height: 20px;
 }

 /*Pos scroller*/
 .pos_overflow
 {
  min-height:89%;
  overflow-y:scroll;
}
#pos_scroller::-webkit-scrollbar
{
  width: 0px;
}
/*Pos scroller*/

/*POS Filter*/
.cd-gallery div.mix
{
 display: none;
}
.cd-gallery .cd-fail-message
{
  display: none;
  text-align: center;
}
/*POS Filter*/
</style>

<main class="cd-main-content">
  <div class="col-md-4" style="position:absolute;bottom:0px;right:0px;">
    <div id="loadcustomer" class="rect"></div>
  </div>
  <div class="container-fluid" >
    <form id="pos-form" method="post" accept-charset="utf-8">
      <?php
      echo CHtml::hiddenField('action','placeOrderPOS');
      echo CHtml::hiddenField('current_page','POS');
      echo CHtml::hiddenField('card_fee','');
      ?>
      <?php
      echo CHtml::hiddenField( 'merchant_id', $merchant_id ? $merchant_id : '' );
      echo CHtml::hiddenField( 'customer_delivery_addr111', $clientAddress ? $clientAddress : '' );
      echo CHtml::hiddenField( 'mobile_country_code', Yii::app()->functions->getAdminCountrySet( true ) );
      echo CHtml::hiddenField( 'request_from','POS');
      ?>
      <div class="col-lg-12">
        <div class="card">
          <div class="row" style="padding-bottom:5px;">
            <!-- Column -->
            <div class="col-lg-4 col-xlg-3 col-md-5 pos-left">
              <div class="card-body" id="left-top">
                <?php //echo "<pre>";  print_r($_SESSION['pos_data']['order_delivery_date']); ?>
                <div class="customerarea">
                  <div class="row m-t-10">
                    <div class="col-lg-10">
                      <?php echo CHtml::textField('phone_no',$_SESSION['pos_data']['contact_phone'],
                        array('onkeydown'=>'customersearch(event)',
                          'onkeypress'=>'return onlyNumbers();',
                          'class'=>'form-control ui-autocomplete-input mobile_inputs_pos',
                          'placeholder'=>'Enter mobile number . . .')); ?>
                        </div>
                        <div class="col-lg-2">
                          <a class="btn btn-info customerdata-item" tabindex="-1"><i class="fa fa-plus-square" id="addIcon"></i></a>
                        </div>
                      </div>
                      <div class="row m-t-10">
                        <div class="col-lg-12">
                          <div class="input-group">
                            <?php echo CHtml::dropDownList('waiter_id',isset($waiter_id)?($waiter_id):"",Yii::app()->functions->getWaiterNamePOS(),array('class'=>'form-control custom-select','data-validation'=>"required",'prompt'=>'Select Waiter'))?>
                          </div>
                        </div>
                      </div>
                      <div class="row m-t-10">
                        <div class="col-lg-12">
                          <div class="input-group cd-filter-content">
                            <input type="search" class="form-control" placeholder="Try search food item">
                            <div class="input-group-append">
                              <span class="input-group-text btn-info text-white" id="basic-addon2"><i class="fa fa-search"></i></span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div id="left-middle">
                    <table class="table" id="posTable" style="margin-bottom: 0;">
                      <thead>
                        <tr>
                          <th width="30%">Item</th>
                          <th width="20%">Price</th>
                          <th width="10%">Qty</th>
                          <th width="20%">Subtotal</th>
                          <th width="20%" style="width:5%;text-align: center;">
                            <i class="fa fa-trash-o" style="opacity:0.5;filter:alpha(opacity=50);"></i>
                          </th>
                        </tr>
                      </thead>
                    </table>
                    <div id="product-list" class="chatbox">
                      <table class="table items" style="margin-bottom: 0;" id="pos_cart_list">
                        <tbody class="pos">
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div id="left-bottom">
                    <div class="clearfix"></div>
                    <div id="botbuttons" class="col-lg-12 text-center  m-t-10">
                      <div class="row">
                        <div class="col-lg-4" style="padding: 0;">
                          <div class="btn-group-vertical btn-block">
                            <button type="button" class="btn btn-warning btn-block btn-flat" id="to_hold">Hold</button>
                            <button type="button" class="btn btn-danger btn-block btn-flat" id="reset">Cancel</button>
                          </div>
                        </div>
                        <div class="col-lg-4" style="padding: 0 5px;">
                          <div class="btn-group-vertical btn-block">
                            <button type="button" class="btn btn-primary btn-block btn-flat" id="to_kitchen">KOT</button>
                            <button type="button" class="btn btn-success btn-block btn-flat" id="print">Print Bill</button>
                          </div>
                        </div>
                        <div class="col-lg-4" style="padding: 0;">
                          <button type="button" class="btn btn-info btn-block btn-flat" id="payment" style="height:100%;">Payment</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Column -->
                <div class="modal fade" id="pos_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
                <div id="javascript" style="display:none;"></div>
                <div class="col-xlg-9 col-lg-8 col-md-7 bg-light-part b-l">
                  <div class="card-body">
                    <!-- Nav tabs -->
                    <?php if (is_array($category) && count($category)>=1){ ?>
                      <div class="scroller scroller-left"><i class="fa fa-arrow-circle-left" style="color: aliceblue;"></i>
                      </div>
                      <div class="scroller scroller-right"><i class="fa fa-arrow-circle-right" style="color: aliceblue;"></i>
                      </div>
                      <div class="wrapper">
                        <ul class="nav nav-tabs list nav-tabs-solid foodcategory" id="myTab" role="tablist">
                          <?php foreach((array)$category as $val){ ?>
                            <li class="nav-item">
                              <?php if($val['cat_id']== 0){?>
                                <a class="nav-link active show" data-toggle="tab" href="#category<?php echo $val['cat_id']?>" role="tab"><?php echo $val['category_name']; ?></a>
                              <?php } else { ?>
                                <a class="nav-link" data-toggle="tab" href="#category<?php echo $val['cat_id']?>" role="tab"><?php echo $val['category_name']; ?></a>
                              <?php } ?>
                            </li>
                          <?php } ?>
                        </ul>
                      </div>
                    </div>
                    <div class="card-body pos_overflow" id="pos_scroller">
                      <div class="tab-content shadow-none" id="category_product_tab">
                        <?php foreach((array)$category as $val){ ?>
                          <?php if($val['cat_id']== 0){?>
                            <div class="cd-gallery tab-pane searchItem active show" id="category<?php echo $val['cat_id']?>" role="tabpanel" >
                            <?php } else { ?>
                              <div class="tab-pane" id="category<?php echo $val['cat_id']?>" role="tabpanel" >
                              <?php } ?>
                              <?php $fooditem = Yii::app()->functions->getItemByCategory($val['cat_id'],false,$merchant_id); ?>
                              <div id="item" class="row" style="margin: auto;">
                                <?php if (is_array($fooditem) && count($fooditem)>=1){ ?>
                                  <?php foreach ((array)$fooditem as $key => $value) { ?>
                                    <?php $foodtype = $value['foodtype']['foodtype_name'] ?  $value['foodtype']['foodtype_name'] : '';?>
                                    <div class="mix col-xs-3 col-sm-2 p-1 text-center" id="<?php print_r($value['item_name']);?> <?php print_r($foodtype);?>" food-item="<?php print_r($value['item_id']); ?>">

                                      <div class="typefood">
                                        <img width="15" height="15" src="<?php echo FunctionsV3::getFoodDefaultImage($value['foodtype']['foodtype_icon']);?>" alt="<?php print_r($data['foodtype']['foodtype_name']);?>" title="<?php print_r($data['foodtype']['foodtype_name']);?>" class="logo-small">
                                      </div>
                                      <button type="button" rel="<?php print_r($value['item_id']);?>" class="btn btn-block btn-outline-info food-pos-item">
                                        <p class="text-center"><?php print_r($value['item_name']);?></p>
                                      </button>
                                    </div>

                                  <?php } ?>
                                <?php } else { ?>
                                  <div class="col-lg-12 p-1">
                                    <div class="alert alert-danger">
                                      <h3 class="text-danger"><?php echo Yii::t("default"," Item is not availbale in this category!")?></h3>
                                    </div>
                                  </div>
                                <?php } ?>
                              </div>
                              <div class="cd-fail-message">
                                <div class="col-lg-12 col-xlg-12">
                                  <div class="alert alert-warning">
                                    <h3 class="text-warning"><i class="fa fa-exclamation-triangle"></i> No results found...</h3>
                                  </div>
                                </div>
                              </div>
                            </div>
                          <?php } ?>
                          <!-- End Of Foreach $category -->
                        </div>
                        <!-- <div class="tab-content clearfix" id="itemList"></div> -->
                      </div>
                    <?php } else { ?>
                      <div class="row">
                        <div class="col-lg-12">
                          <div class="alert alert-danger">
                            <h3 class="text-danger"><?php echo Yii::t("default"," Please add food category!")?></h3>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </main>
    <style type="text/css">
      .typefood{
        position: absolute;
        right: 8px;
        top: 5px
      }
    </style>


    <script type="text/javascript">
     $(document).on("click", "#to_hold1", function(e) {
       Submit_Order_Data('to_hold')
     });
     $(document).on("click", "#to_kitchen1", function(e) {
       Submit_Order_Data('to_kitchen')
     });

     function Submit_Order_Data(order_submit_type) {
       var website_date_picker_format = '<?php echo $website_date_picker_format; ?>';
       if ($("#order_type").val() == "" || typeof($("#order_type").val()) == "undefined") {
         uk_msg_warning("Order Type Not Found");
         $("#order_type").focus();
         return;
       }
       if ($("#client_id").val() == "" || typeof($("#client_id").val()) == "undefined") {
         uk_msg_warning("Invalid Client Detail");
         $("#client_id").focus();
         return;
       }
       if ($("#mobile_no").val() == "" || typeof($("#mobile_no").val()) == "undefined") {
         uk_msg_warning("Mobile Number Not Found");
         $("#mobile_no").focus();
         return;
       }
       if ($("#waiter_id").val() == "") {
         uk_msg_warning("Select waiter name");
         $("#waiter_id").focus();
         return;
       }
       if ($("#order_type").val() == "table order") {
         if ($("#current_table_floor").val() == "") {
           uk_msg_warning("floor not selected");
           $("#current_table_floor").focus();
           return;
         }
         if ($("#current_table_id").val() == "") {
           uk_msg_warning("Table not select");
           $("#current_table_id").focus();
           return;
         }
         if ($("#txt_noofperson").val() == "") {
           uk_msg_warning("Please add number of person");
           $("#txt_noofperson").focus();
           return;
         }
       }
       if ($("#order_type").val() == "delivery") {
         if ($("#order_delivery_date").val() == "") {
           uk_msg_warning("Please add order delivery date");
           $("#order_delivery_date").focus();
           return;
         }
         if ($("#order_delivery_time").val() == "") {
           uk_msg_warning("Please add order delivery time");
           $("#order_delivery_time").focus();
           return;
         }
         if ($("#delivery_address_id").val() == "") {
           uk_msg_warning("Please add delivery address");
           $("#delivery_address_id").focus();
           return;
         }
       }
	  //e.preventDefault();
	  var params = "action=Get_Updated_Session_Val&currentController=merchant";
	  $.ajax({
     async: true,
     type: "POST",
     url: ajax_url,
     data: params,
     dataType: 'json',
     success: function(data) {
       if (data.code != 1) {
         uk_msg_warning(data.msg);
       }
     },
     error: function(data) {
       alert("error");
     }
   });
	  swal({
     title: "Submit Order Confirm?",
     text: "Are you sure want to submit order!",
     type: "warning",
     showCancelButton: true,
     confirmButtonColor: "#DD6B55",
     confirmButtonText: "Yes, order it!",
     cancelButtonText: "No, cancel order!",
     closeOnConfirm: true,
     closeOnCancel: true
   },
   function(isConfirm) {
     if (isConfirm) {
       load_item_cart_kot(order_submit_type, website_date_picker_format);
     } else {
       var msg = "Your Order is not submitted yet !";
       uk_msg(msg);
     }
   });
	}
</script>


<style>
  .rect {
    position: relative;
    z-index: 1000;
  }
  .scrollable{
    overflow: auto;
    width: 200px;
    height: 200px;
    display: inline-block;
    margin-right: 50px;
    border: 2px solid #bbb
  }
  .droppable{
    height: 200px;
    width: 200px;
    border : 2px solid transparent;
    background: #d0e9e1;
    display: inline-block;
    margin-right : 50px;
  }
</style>


<script type="text/javascript">
  jQuery(document).ready(function($){
  /************************************
    MitItUp filter settings
    More details:
    https://mixitup.kunkalabs.com/
    or:
    http://codepen.io/patrickkunka/
    *************************************/

    buttonFilter.init();
    $('.cd-gallery #item').mixItUp({
      controls: {
        enable: false
      },
      selectors: {
        target: ".mix",
        filter: ".filter",
        sort: ".sort"
      },
      callbacks: {
        onMixStart: function(){
          $('.cd-fail-message').fadeOut(200);
        },
        onMixFail: function(){
          $('.cd-fail-message').fadeIn(200);
        }
      }
    });

  //search filtering
  //credits http://codepen.io/edprats/pen/pzAdg
  var inputText;
  var $matching = $();

  var delay = (function(){
    var timer = 0;
    return function(callback, ms){
      clearTimeout (timer);
      timer = setTimeout(callback, ms);
    };
  })();

  $(".cd-filter-content input[type='search']").keyup(function(){
      // Delay function invoked to make sure user stopped typing
      delay(function(){
        inputText = $(".cd-filter-content input[type='search']").val().toLowerCase();
        // Check to see if input field is empty
        if ((inputText.length) > 0) {
          $('.mix').each(function() {
            var $this = $(this);

              // add item to be filtered out if input text matches items inside the title
              if($this.attr('id').toLowerCase().match(inputText)) {
                $matching = $matching.add(this);
              } else {
                // removes any previously matched item
                $matching = $matching.not(this);
              }
            });

          $('.cd-gallery #item').mixItUp('filter', $matching);
        } else {
            // resets the filter to show all item if input is empty
            $('.cd-gallery #item').mixItUp('filter', 'all');
          }
        }, 200 );
    });
});

/*****************************************************
  MixItUp - Define a single object literal
  to contain all filter custom functionality
  *****************************************************/
  var buttonFilter = {
    // Declare any variables we will need as properties of the object
    // The "init" method will run on document ready and cache any jQuery objects we will need.
    init: function(){},
  };
</script>
<style type="text/css">
  .notify .veg-point {
    width: 8px;
    height: 8px;
    -webkit-border-radius: 30px;
    -moz-border-radius: 30px;
    background-color: #5ea361;
    position: absolute;
    right: 14px;
    top: 26px;
  }
  .notify .veg-heartbit {
    position: absolute;
    top: 24px;
    right: 12px;
    height: 13px;
    width: 13px;
    border: 1px solid #4CAF50;
    -moz-animation: heartbit 1s ease-out;
    -moz-animation-iteration-count: infinite;
    -o-animation: heartbit 1s ease-out;
    -o-animation-iteration-count: infinite;
    -webkit-animation-iteration-count: infinite;
    border-radius: 0px;
    -webkit-animation: heartbit 0s ease-out;
  }
  .notify .semiveg-point {
    width: 8px;
    height: 8px;
    -webkit-border-radius: 30px;
    -moz-border-radius: 30px;
    background-color: #cca01b;
    position: absolute;
    right: 14px;
    top: 26px;
  }
  .notify .semiveg-heartbit {
    position: absolute;
    top: 24px;
    right: 12px;
    height: 13px;
    width: 13px;
    border: 1px solid #cca01b;
    -moz-animation: heartbit 1s ease-out;
    -moz-animation-iteration-count: infinite;
    -o-animation: heartbit 1s ease-out;
    -o-animation-iteration-count: infinite;
    -webkit-animation-iteration-count: infinite;
    border-radius: 0px;
    -webkit-animation: heartbit 0s ease-out;
  }
  .notify .nonveg-point {
    width: 8px;
    height: 8px;
    -webkit-border-radius: 30px;
    -moz-border-radius: 30px;
    background-color: #e71b17;
    position: absolute;
    right: 14px;
    top: 26px;
  }
  .notify .nonveg-heartbit {
    position: absolute;
    top: 24px;
    right: 12px;
    height: 13px;
    width: 13px;
    border: 1px solid #e71b17;
    -moz-animation: heartbit 1s ease-out;
    -moz-animation-iteration-count: infinite;
    -o-animation: heartbit 1s ease-out;
    -o-animation-iteration-count: infinite;
    -webkit-animation-iteration-count: infinite;
    border-radius: 0px;
    -webkit-animation: heartbit 0s ease-out;
  }
</style>
<style type="text/css">
  .item-row .b{
    padding-left: 5px;
  }
  .item-row p{
    padding-left: 5px;
  }
  .item-row .d{
    width: 90px;
  }
  .item-row .a {
    width: 30px;
  }
</style>
