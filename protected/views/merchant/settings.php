<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$merchant_currency=Yii::app()->functions->getOption("merchant_currency",$merchant_id);
$merchant_decimal=Yii::app()->functions->getOption("merchant_decimal",$merchant_id);
$merchant_use_separators=Yii::app()->functions->getOption("merchant_use_separators",$merchant_id);
$merchant_minimum_order=Yii::app()->functions->getOption("merchant_minimum_order",$merchant_id);
$merchant_tax=Yii::app()->functions->getOption("merchant_tax",$merchant_id);
$merchant_delivery_charges=Yii::app()->functions->getOption("merchant_delivery_charges",$merchant_id);
$stores_open_day=Yii::app()->functions->getOption("stores_open_day",$merchant_id);
$stores_open_starts=Yii::app()->functions->getOption("stores_open_starts",$merchant_id);
$stores_open_ends=Yii::app()->functions->getOption("stores_open_ends",$merchant_id);
$stores_open_custom_text=Yii::app()->functions->getOption("stores_open_custom_text",$merchant_id);

$stores_open_day=!empty($stores_open_day)?(array)json_decode($stores_open_day):false;
$stores_open_starts=!empty($stores_open_starts)?(array)json_decode($stores_open_starts):false;
$stores_open_ends=!empty($stores_open_ends)?(array)json_decode($stores_open_ends):false;
$stores_open_custom_text=!empty($stores_open_custom_text)?(array)json_decode($stores_open_custom_text):false;

$merchant_photo=Yii::app()->functions->getOption("merchant_photo",$merchant_id);
$merchant_delivery_estimation=Yii::app()->functions->getOption("merchant_delivery_estimation",$merchant_id);
$merchant_delivery_charges_type=Yii::app()->functions->getOption("merchant_delivery_charges_type",$merchant_id);

$merchant_photo_bg=Yii::app()->functions->getOption("merchant_photo_bg",$merchant_id);

$merchant_extenal=Yii::app()->functions->getOption("merchant_extenal",$merchant_id);
$merchant_maximum_order=Yii::app()->functions->getOption("merchant_maximum_order",$merchant_id);

$merchant_switch_master_cod=Yii::app()->functions->getOption("merchant_switch_master_cod",$merchant_id);
$merchant_switch_master_ccr=Yii::app()->functions->getOption("merchant_switch_master_ccr",$merchant_id);

$merchant_minimum_order_pickup=Yii::app()->functions->getOption("merchant_minimum_order_pickup",$merchant_id);
$merchant_maximum_order_pickup=Yii::app()->functions->getOption("merchant_maximum_order_pickup",$merchant_id);

$stores_open_pm_start=Yii::app()->functions->getOption("stores_open_pm_start",$merchant_id);
$stores_open_pm_start=!empty($stores_open_pm_start)?(array)json_decode($stores_open_pm_start):false;

$stores_open_pm_ends=Yii::app()->functions->getOption("stores_open_pm_ends",$merchant_id);
$stores_open_pm_ends=!empty($stores_open_pm_ends)?(array)json_decode($stores_open_pm_ends):false;

$FunctionsK=new FunctionsK();
$tips_list=$FunctionsK->tipsList(true);

$merchant_info=(array)Yii::app()->functions->getMerchantInfo();
?>

<div id="error-message-wrapper"></div>
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','merchantSettings')?>
  <?php FunctionsV3::addCsrfToken(false);?>
  <div class="col-lg-12">
  <div class="card card-outline-primary">
  <div class="card-header">
    <h4 class="m-b-0 text-white">Order Page</h4>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Merchant Logo")?></label>
          <label class="btn btn-info" id="photo" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>
          <div  style="display:none;" class="photo_chart_status" >
            <div id="percent_bar" class="photo_percent_bar"></div>
            <div id="progress_bar" class="photo_progress_bar">
              <div id="status_bar" class="photo_status_bar"></div>
            </div>
          </div>
        </div>
        <?php if (!empty($merchant_photo)):?>
          <div class="form-group">
            <?php else :?>
            <div class="input_block preview">
              <?php endif;?>

              <div class="image_preview">

                <?php if (!empty($merchant_photo)):?>
                <?php /*?><label><?php echo Yii::t('default',"Preview")?></label><?php */?>
                <input type="hidden" name="photo" value="<?php echo $merchant_photo;?>">
                <img class="uk-thumbnail uk-thumbnail-small" src="<?php echo Yii::app()->request->baseUrl."/upload/".$merchant_photo;?>?>" alt="" title="">
                <div> <a href="javascript:;" class="remove-merchant-logo"><?php echo Yii::t("default","Remove Logo")?></a> </div>
                <?php endif;?>
              </div>
            </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Merchant Header/Background")?></label>
          <label class="btn btn-info" id="photo2" style="height:40px;"><?php echo Yii::t('default',"Browse"); ?></label>
          <div style="display:none;" class="photo2_chart_status" >
            <div id="percent_bar" class="photo2_percent_bar"></div>
            <div id="progress_bar" class="photo2_progress_bar">
              <div id="status_bar" class="photo2_status_bar"></div>
            </div>
          </div>
        </div>
        <p class="text-muted"><?php echo Yii::t("default","Filename of image must not have spaces")?></p>
        <?php if (!empty($merchant_photo_bg)):?>
        <div class="form-group">
          <?php else :?>
          <div class="input_block preview">
            <?php endif;?>

            <div class="image_preview2">

              <?php if (!empty($merchant_photo_bg)):?>
             <?php /*?> <label><?php echo Yii::t('default',"Preview")?></label><?php */?>
              <input type="hidden" name="photo2" value="<?php echo $merchant_photo_bg;?>">
              <img class="uk-thumbnail uk-thumbnail-small" src="<?php echo Yii::app()->request->baseUrl."/upload/".$merchant_photo_bg;?>?>" alt="" title="">
              <div> <a href="javascript:;" class="remove-merchant-bg"><?php echo Yii::t("default","Remove")?></a> </div>
              <?php endif;?>
            </div>
          </div>
        </div>
      </div>
      </div>
    </div>
  </div>


  <!--



    <hr>
<h4 class="card-title"><?php echo Yii::t("default","Store Currency")?></h4>
<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Currency Code")?></label>
  <?php echo CHtml::dropDownList('merchant_currency',
  empty($merchant_currency)?"USD":$merchant_currency
  ,Yii::app()->functions->currencyList()
  ,array(
  'class'=>'form-control',
  'data-validation'=>"required"
  ))?>
</div>-->

  <!--<hr>
<h4 class="card-title"><?php echo Yii::t("default","Price Format")?></h4>
<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Decimal Places")?></label>
  <?php echo CHtml::dropDownList('merchant_decimal',empty($merchant_decimal)?2:$merchant_decimal,Yii::app()->functions->decimalPlacesList()
  ,array(
  'class'=>'form-control',
  'data-validation'=>"required"
  ))?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Use 1000 Separators(,)?")?></label>
  <?php
  echo CHtml::checkBox('merchant_use_separators',
  $merchant_use_separators=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?>
</div>-->
  <!--
<hr>
<h4 class="card-title"><?php echo Yii::t("default","Menu Options")?></h4>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Default Menu")?></label>
  <?php
  echo CHtml::radioButton('merchant_activated_menu',
  Yii::app()->functions->getOption("merchant_activated_menu",$merchant_id)=="default"?true:false
  ,array(
    'value'=>"default",
    'class'=>"filled-in"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Activate Menu 1")?></label>
  <?php
  echo CHtml::radioButton('merchant_activated_menu',
  Yii::app()->functions->getOption("merchant_activated_menu",$merchant_id)=="1"?true:false
  ,array(
    'value'=>"1",
    'class'=>"filled-in"
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Activate Menu 2")?></label>
  <?php
  echo CHtml::radioButton('merchant_activated_menu',
  Yii::app()->functions->getOption("merchant_activated_menu",$merchant_id)=="2"?true:false
  ,array(
    'value'=>"2",
    'class'=>"filled-in"
  ))
  ?>
</div>

-->

  <?php if ( getOptionA('mechant_sms_enabled')==""):?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Order Options")?></h4>
      </div>
      <div class="card-body">
        <h2></h2>
        <div class="form-group">
          <?php
            echo CHtml::checkBox('order_verification',
             Yii::app()->functions->getOption('order_verification',$merchant_id)==2?true:false
             ,array(
             'class'=>"filled-in",
             'value'=>2
            ))
            ?>
          <label for="order_verification"><?php echo Yii::t("default","Enabled Order SMS Verification")?></label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Customer can request sms code every")?></label>
          <?php echo CHtml::textField('order_sms_code_waiting',getOption($merchant_id,'order_sms_code_waiting'),array(
  'class'=>"numeric_only form-control"
  ))?> <span>(<?php echo t("Minutes")?>) <?php echo t("default is 5 minutes")?></span> </div>
      </div>
    </div>
  </div>
  <?php endif;?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Food Item Options")?></h4>
      </div>
      <div class="card-body">
        <h2></h2>
        <h5><?php echo t("If item is not available do the following actions")?></h5>
        <div class="form-group">
          <label class="custom-control custom-radio">
            <?php
            echo CHtml::radioButton('food_option_not_available',
             Yii::app()->functions->getOption('food_option_not_available',$merchant_id)==1?true:false
             ,array(
             'class'=>"custom-control-input",
             'value'=>1
            ))
            ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Hide")?></span></label>
          <label class="custom-control custom-radio">
            <?php
              echo CHtml::radioButton('food_option_not_available',
               Yii::app()->functions->getOption('food_option_not_available',$merchant_id)==2?true:false
               ,array(
               'class'=>"custom-control-input",
               'value'=>2
              ))
              ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Disabled")?></span></label>
        </div>
        <div class="form-group">
          <?php
              echo CHtml::checkBox('disabled_food_gallery',
               Yii::app()->functions->getOption('disabled_food_gallery',$merchant_id)==2?true:false
               ,array(
               'class'=>"filled-in",
               'value'=>2
              ))
              ?>
          <label for="disabled_food_gallery"><?php echo Yii::t("default","Disabled food gallery")?></label>
        </div>
        <div class="form-group">
          <?php
  echo CHtml::checkBox('food_viewing_private',
   Yii::app()->functions->getOption('food_viewing_private',$merchant_id)==2?true:false
   ,array(
   'class'=>"filled-in",
   'value'=>2
  ))
  ?>
          <label for="food_viewing_private"><?php echo t("Make menu private")?></label>
          <p class="text-muted"> <?php echo t("you can use this when you don't want to show yet your menu in front end")?>. <?php echo t("to preview the menu in front end")?> <a target="_blank"
  href="<?php echo Yii::app()->request->baseUrl."/menu-".$merchant_info[0]->restaurant_slug;?>?preview=true&token=<?php echo md5($merchant_info[0]->password)?>"> <?php echo t("click here")?></a> </p>
        </div>
      </div>
    </div>
  </div>

  <!--MENU OPTIONS SETTINGS FOR MERCHANT-->
  <?php if (getOptionA('admin_menu_allowed_merchant')==2):?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Menu Options")?></h4>
      </div>
      <div class="card-body">
        <h2></h2>
        <div class="form-group">
          <label class="custom-control custom-radio">
            <?php
  echo CHtml::radioButton('merchant_activated_menu',
  Yii::app()->functions->getOption("merchant_activated_menu",$merchant_id)=="3"?true:false
  ,array(
    'value'=>3,
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Default Menu")?></span></label>
          <label class="custom-control custom-radio">
            <?php
  echo CHtml::radioButton('merchant_activated_menu',
  Yii::app()->functions->getOption("merchant_activated_menu",$merchant_id)=="1"?true:false
  ,array(
    'value'=>"1",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Activate Menu 1")?></span></label>
          <label class="custom-control custom-radio">
            <?php
  echo CHtml::radioButton('merchant_activated_menu',
  Yii::app()->functions->getOption("merchant_activated_menu",$merchant_id)=="2"?true:false
  ,array(
    'value'=>"2",
    'class'=>"custom-control-input"
  ))
  ?>
            <span class="custom-control-label"><?php echo Yii::t("default","Activate Menu 2")?></span></label>
        </div>
      </div>
    </div>
  </div>
  <?php endif;?>
  <!--MENU OPTIONS SETTINGS FOR MERCHANT-->

  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Over Selling")?></h4>
      </div>
      <div class="card-body">
        <h2></h2>
        <div class="form-group">
          <?php
            echo CHtml::checkBox('merchant_over_selling',
             Yii::app()->functions->getOption('merchant_over_selling',$merchant_id)=="yes"?true:false
             ,array(
             'class'=>"filled-in",
             'value'=>"yes"
            ))
            ?>
          <label for="merchant_over_selling"><?php echo Yii::t("default","Enabled Over Selling")?>?</label>
        </div>


        <!-- <div class="form-group">
          <label class="control-label"><?php echo t("Tax number")?></label>
          <?php
            echo CHtml::textField('merchant_tax_number',
            getOption($merchant_id,'merchant_tax_number')
            ,array(
              'class'=>"form-control",
              'maxlength'=>30
            ))
            ?>
        </div> -->
      </div>
    </div>
  </div>


  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Receipt Options")?></h4>
      </div>
      <div class="card-body">
        <h2></h2>
        <div class="form-group">
          <label class="control-label"><?php echo t("Tax number")?></label>
          <?php
            echo CHtml::textField('merchant_tax_number',
            getOption($merchant_id,'merchant_tax_number')
            ,array(
              'class'=>"form-control",
              'maxlength'=>30
            ))
            ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Printing Options")?></h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Receipt Width")?></label>
              <div class="input-group">
                <?php
                    echo CHtml::textField('printing_receipt_width',
                    getOption($merchant_id,'printing_receipt_width')
                    ,array(
                      'class'=>"numeric_only form-control"
                    ))
                    ?>
                <div class="input-group-append"> <span class="input-group-text"> <?php echo t("px")?> </span> </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Font size")?></label>
              <div class="input-group">
                <?php
  echo CHtml::textField('printing_receipt_size',
  getOption($merchant_id,'printing_receipt_size')
  ,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
                <div class="input-group-append"> <span class="input-group-text"> <?php echo t("px")?> </span> </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Free Delivery Options")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Free delivery above Sub Total Order")?></label>
          <div class="input-group">
            <?php
  echo CHtml::textField('free_delivery_above_price',
  getOption($merchant_id,'free_delivery_above_price')
  ,array('class'=>"numeric_only form-control"));
  ?>
            <div class="input-group-append"> <span class="input-group-text"> <?php echo adminCurrencySymbol();?> </span> </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Merchant Open/Close")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <?php
  echo CHtml::checkBox('merchant_close_store',
   Yii::app()->functions->getOption('merchant_close_store',$merchant_id)=="yes"?true:false
   ,array(
   'class'=>"filled-in",
   'value'=>"yes"
  ))
  ?>
          <label for="merchant_close_store"><?php echo Yii::t("default","Close Store")?>?</label>
        </div>
        <div class="form-group">
          <?php
  echo CHtml::checkBox('merchant_show_time',
   Yii::app()->functions->getOption('merchant_show_time',$merchant_id)=="yes"?true:false
   ,array(
   'class'=>"filled-in",
   'value'=>"yes"
  ))
  ?>
          <label for="merchant_show_time"><?php echo Yii::t("default","Show Merchant Current Time")?>?</label>
        </div>
        <div class="form-group">
          <?php
  echo CHtml::checkBox('merchant_disabled_ordering',
   Yii::app()->functions->getOption('merchant_disabled_ordering',$merchant_id)=="yes"?true:false
   ,array(
   'class'=>"filled-in",
   'value'=>"yes"
  ))
  ?>
          <label for="merchant_disabled_ordering"><?php echo Yii::t("default","Disabled Ordering")?>?</label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","External Website")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Website address")?></label>
          <?php
echo CHtml::textField('merchant_extenal',$merchant_extenal,array(
'class'=>"form-control"
))
?>
        </div>
        <div class="form-group">
          <?php
  echo CHtml::checkBox('merchant_enabled_voucher',
  Yii::app()->functions->getOption("merchant_enabled_voucher",$merchant_id)=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?>
          <label for="merchant_enabled_voucher"><?php echo Yii::t("default","Enabled Voucher")?>?</label>
        </div>
        <div class="form-group">
          <?php
  echo CHtml::checkBox('merchant_required_delivery_time',
  Yii::app()->functions->getOption("merchant_required_delivery_time",$merchant_id)=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?>
          <label for="merchant_required_delivery_time"><?php echo Yii::t("default","Make Delivery Time Required")?>?</label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Delivery")?></h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Minimum Order Amount")?></label>
              <div class="input-group">
                <?php
  echo CHtml::textField('merchant_minimum_order',$merchant_minimum_order,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
                <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Maximum Order Amount")?></label>
              <div class="input-group">
                <?php
  echo CHtml::textField('merchant_maximum_order',
  $merchant_maximum_order
  ,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
                <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Pickup")?></h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Minimum Order Amount")?></label>
              <div class="input-group">
                <?php
  echo CHtml::textField('merchant_minimum_order_pickup',$merchant_minimum_order_pickup,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
                <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Maximum Order Amount")?></label>
              <div class="input-group">
                <?php
  echo CHtml::textField('merchant_maximum_order_pickup',$merchant_maximum_order_pickup,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
                <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
  <div class="card card-outline-primary">
    <div class="card-header">
      <h4 class="m-b-0 text-white"><?php echo t("Dine in")?></h4>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-lg-6">
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Minimum Order Amount")?></label>
            <div class="input-group">
              <?php
  echo CHtml::textField('merchant_minimum_order_dinein',
  getOption($merchant_id,'merchant_minimum_order_dinein')
  ,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
              <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Maximum Order Amount")?></label>
            <div class="input-group">
              <?php
  echo CHtml::textField('merchant_maximum_order_dinein',
  getOption($merchant_id,'merchant_maximum_order_dinein')
  ,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
              <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
 </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Packaging Charge")?></h4>
      </div>
      <div class="card-body">
      <div class="form-group">
      <?php
  echo CHtml::checkBox('merchant_packaging_wise',
  Yii::app()->functions->getOption("merchant_packaging_wise",$merchant_id)==1?true:false
  ,array(
  'class'=>"filled-in",
  'value'=>1
  ))
  ?>
           <label  for="merchant_packaging_wise"><?php echo Yii::t("default","Enabled Packaging Wise")?></label>
           <p class="uk-text-muted"><?php echo t("When this is enabled packaging charge will be use is what you set in food item")?></p>
            <div class="input-group">

   <?php
  echo CHtml::textField('merchant_packaging_charge',
  Yii::app()->functions->getOption("merchant_packaging_charge",$merchant_id)
  ,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
  <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
  </div>
          </div>



        <div class="form-group">
          <?php
  echo CHtml::checkBox('merchant_packaging_increment',
  Yii::app()->functions->getOption("merchant_packaging_increment",$merchant_id)==2?true:false
  ,array(
  'class'=>"filled-in",
  'value'=>2
  ))
  ?>
          <label for="merchant_packaging_increment"><?php echo Yii::t("default","Packaging Incremental")?>?</label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Tax & Delivery Charges")?></h4>
      </div>
      <div class="card-body">
       <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Tax")?></label>
            <div class="input-group">
               <?php
  echo CHtml::textField('merchant_tax',$merchant_tax,array(
    'class'=>"numeric_only form-control"
  ))
  ?>
              <div class="input-group-append"> <span class="input-group-text"> % </span> </div>
            </div>
          </div>


       <div class="form-group">

          <?php
  echo CHtml::checkBox('merchant_apply_tax',
  getOption($merchant_id,'merchant_apply_tax')==1?true:false
  ,array(
  'class'=>"filled-in",
    'value'=>1
  ))
  ?><label for="merchant_apply_tax"><?php echo Yii::t("default","Apply Tax to Food Item")?></label>
          <?php /*?><p class="text-muted"><?php echo t("This will use the Euro tax computation")?></p><?php */?>
        </div>
        <div class="form-group">
           <label class="control-label"><?php echo Yii::t("default","Delivery Charges")?></label>
            <div class="input-group">
                <?php
  //echo CHtml::dropDownList('merchant_delivery_charges_type',$merchant_delivery_charges_type
  //,Yii::app()->functions->deliveryChargesType());
  echo CHtml::textField('merchant_delivery_charges',$merchant_delivery_charges,array(
    'class'=>"numeric_only form-control",
    //'style'=>"width:80px;"
  ));
  ?>
              <div class="input-group-append"> <span class="input-group-text"> <?php echo Yii::app()->functions->getCurrencyCode(Yii::app()->functions->getMerchantID());?> </span> </div>
            </div>
          </div>




        <div class="form-group"> <?php echo CHtml::checkBox('merchant_tax_charges',
Yii::app()->functions->getOption("merchant_tax_charges",$merchant_id)==2?true:false
,array(
'class'=>"filled-in",
'value'=>2
));
?><label for="merchant_tax_charges"><?php echo Yii::t("default","Do not apply tax to delivery charges")?></label>
        </div>

        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Delivery Estimation")?></label>
          <?php
            echo CHtml::textField('merchant_delivery_estimation',$merchant_delivery_estimation,array(
            'placeholder'=>Yii::t("default","1 hour approx."),'class'=>"form-control"
            ));
            ?>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Delivery Distance Covered")?></label>
              <?php
                echo CHtml::textField('merchant_delivery_miles',
                Yii::app()->functions->getOption("merchant_delivery_miles",$merchant_id)
                ,array(
                'placeholder'=>"",
                "class"=>"numeric_only form-control"
                ));
                ?>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label class="control-label"><?php //echo Yii::t("default","Miles")?></label>
              <?php
                echo CHtml::dropDownList('merchant_distance_type',
                Yii::app()->functions->getOption("merchant_distance_type",$merchant_id),Yii::app()->functions->distanceOption(),array(
               'class'=>"form-control"
              ));
              ?>
            </div>
          </div>
        </div>
         <p class="text-muted"><?php echo Yii::t("default","Leave the fields empty to not check the distance")?></p>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Tips")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <?php
  echo CHtml::checkBox('merchant_enabled_tip',
  Yii::app()->functions->getOption("merchant_enabled_tip",$merchant_id)==2?true:false
  ,array(
  'class'=>"filled-in",
  'value'=>2
  ))
  ?>
          <label for="merchant_enabled_tip"><?php echo Yii::t("default","Enabled")?>?</label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Default Tip")?></label>
          <?php
  echo CHtml::dropDownList('merchant_tip_default',
  Yii::app()->functions->getOption("merchant_tip_default",$merchant_id)
  ,(array)$tips_list
  ,array(
 'class'=>"form-control"
));
  ?>
        </div>
        <?php $days=Yii::app()->functions->getDays();?>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Store Hours")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Time Zone")?></label>
          <?php
echo CHtml::dropDownList('merchant_timezone',
Yii::app()->functions->getOption("merchant_timezone",$merchant_id)
,Yii::app()->functions->timezoneList(),array(
 'class'=>"form-control"
))
?>
        </div>


        <div class="form-group">
          <?php
            echo CHtml::checkBox('merchant_preorder',
            Yii::app()->functions->getOption("merchant_preorder",$merchant_id)==1?true:false
            ,array(
            'class'=>"filled-in",
            'value'=>1
            ));
            ?>
          <label for="merchant_preorder"><?php echo Yii::t("default","Accept Pre-orders")?></label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Close Message")?></label>
          <?php
        echo CHtml::textArea('merchant_close_msg',
        Yii::app()->functions->getOption("merchant_close_msg",$merchant_id)
        ,array(
        'class'=>"form-control"
        ));
   ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Holidays")?>:</label>
          <div class="holiday_list">
            <?php if ( $m_holiday=Yii::app()->functions->getMerchantHoliday($merchant_id)):?>
            <?php foreach ($m_holiday as $m_h):?>
            <div class="holiday_row">
            <?php echo CHtml::textField('merchant_holiday[]',$m_h,array('class'=>"form-control mdate"));?>
         <a href="javascript:;" class="remove_holiday"><i class="fa fa-minus-square"></i></a> </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="holiday_row">
               <?php echo CHtml::textField('merchant_holiday[]','',array('class'=>"form-control mdate"));?>
            </div>
            <?php endif; ?>
          </div>
          <!--holiday_list-->

        <a href="javascript:;" class="add_new_holiday"><i class="fa fa-plus-square"></i></a> </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Holiday Close Message")?></label>
          <?php
echo CHtml::textArea('merchant_close_msg_holiday',
Yii::app()->functions->getOption("merchant_close_msg_holiday",$merchant_id)
,array(
'class'=>"form-control"
));
?>
        </div>
      </div>
    </div>
  </div>


  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
<script type="text/javascript">
function stores_open_starts(id)
{

   var time24=id.value;
   var tmpArr = time24.split(':'), time12;

   if(+tmpArr[0] == 12)
   {
      time12 = tmpArr[0] + ':' + tmpArr[1] + ' PM';
   }
   else
   {
      if(+tmpArr[0] == 00)
      {
        if(tmpArr[1]==undefined)
        {
          time12 ='';
        }
        else
        {
          time12 = '12:' + tmpArr[1] + ' AM';
        }
      }
      else
      {
         if(+tmpArr[0] > 12)
         {
           if((tmpArr[0]-12)<='9')
           {
             time12 = ('0'+(tmpArr[0]-12)) + ':' + tmpArr[1] + ' PM';
           }
           else
           {
            time12 = (+(tmpArr[0]-12)) + ':' + tmpArr[1] + ' PM';
           }
         }
         else
         {
            time12 = tmpArr[0] + ':' + tmpArr[1] + ' AM';
         }
      }
   }

   $("#"+id.id).val(time12);

}


</script>
