<?php 
  session_start();
  $waiter_data  = Yii::app()->functions->getStaffWaiterName();
  $merchant_id  = Yii::app()->functions->getMerchantId();
  $waiter_id    = $waiter_data['staff_mgmt_id'];
  $category    = (array)Yii::app()->functions->categoryItem();
?>
<main class="cd-main-content">
  <div class="container-fluid">
    <form id="waiter-pos-form" method="post" accept-charset="utf-8">
      <?php 
        echo CHtml::hiddenField('action','placeOrderPOS'); 
        echo CHtml::hiddenField('current_page','waiterPOS'); 
        echo CHtml::hiddenField('card_fee',''); 
      ?>
      <?php 
        echo CHtml::hiddenField( 'merchant_id', $merchant_id ? $merchant_id : '' );
        echo CHtml::hiddenField( 'waiter_id', $waiter_id ? $waiter_id : '' );
        echo CHtml::hiddenField( 'mobile_country_code', Yii::app()->functions->getAdminCountrySet( true ) );
        echo CHtml::hiddenField( 'request_from','waiterPOS');
      ?>
      <div class="row m-t-10">
        
        <div class="col-lg-4">
          <div class="card">
            <div class="card-body">

              

              <div class="form-group">
                <div class="input-group">
                  <?php 
                    echo CHtml::textField('phone_no',$_SESSION['pos_data']['contact_phone'], 
                      array('onkeydown'=>'customersearch(event)',
                            'onkeypress'=>'return onlyNumbers();', 
                            'class'=>'form-control ui-autocomplete-input mobile_inputs_pos',
                            'placeholder'=>'Enter mobile number . . .',)); ?>

                  <!--               
                  <input type="text" onchange="customersearch(event)" class="form-control ui-autocomplete-input mobile_inputs_pos" id="phone_no" placeholder="Enter mobile numner . . ."> -->
                  <div class="input-group-append">
                    <span class="input-group-text addcustomer"><i class="fa fa-plus-square"></i></span>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <div class="input-group cd-filter-content">
                  <input type="search" class="form-control" placeholder="search food item . . .">
                  <div class="input-group-append">
                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                  </div>
                </div>
              </div>
              <div id="left-middle ">
                <div class="table-responsive">
                  <table class="table chatbox" id="posTable" style="margin-bottom: 0;">
                    <thead>
                      <tr>
                        <th width="40%">Item</th>
                        <th width="20%">Price</th>
                        <th width="10%">Qty</th>
                        <th width="20%">Subtotal</th>
                        <th style="width: 5%;">
                          <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
                        </th>
                      </tr>
                    </thead>
                    <tbody class="waitercart">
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
          </div>
        </div>
        
        <div class="modal fade" id="waiter_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>

        <div id="javascript" style="display:none;"></div>
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body">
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
                    <a class="nav-link active show" data-toggle="tab" href="#category<?php echo $val['cat_id']?>" role="tab">
                    <?php echo $val['category_name']?>
                    </a>
                    <?php } else { ?>
                    <a class="nav-link" data-toggle="tab" href="#category<?php echo $val['cat_id']?>" role="tab">
                    <?php echo $val['category_name']?>
                    </a>
                    <?php } ?>
                  </li>
                  <?php } ?>
                </ul>
              </div>
            </div>
            <div class="card-body p-t-0">
              <!-- Tab panes -->
              <div class="tab-content shadow-none" id="category_product_tab">
                <?php foreach((array)$category as $val){ ?>
                <?php if($val['cat_id']== 0){?>
                <div class="cd-gallery tab-pane searchItem active show" id="category<?php echo $val['cat_id']?>" role="tabpanel">
                  <?php } else { ?>
                  <div class="tab-pane" id="category<?php echo $val['cat_id']?>" role="tabpanel">
                    <?php } ?>
                    <?php $fooditem = Yii::app()->functions->getItemByCategory($val['cat_id'],false,$merchant_id); ?>
                    <div id="item" class="row" style="margin: auto;">
                      <?php if (is_array($fooditem) && count($fooditem)>=1){ ?>
                        <?php foreach ((array)$fooditem as $key => $value) { ?>
                        <div class="mix <?php print_r($value['item_name']);?> <?php print_r($value['item_name']);?> col-xs-3 col-sm-2 p-1 text-center">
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
              <div class="grid-stack" data-gs-width="6" data-gs-animate="yes">
                <div class="grid-stack-item" data-gs-x="4" data-gs-y="4" data-gs-width="6" data-gs-height="3">
                  <div id="waiterloadcustomer" class="grid-stack-item-content">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</main>

