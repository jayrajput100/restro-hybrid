<?php
  $merchant_id=Yii::app()->functions->getMerchantID();
  $size_list=(array)Yii::app()->functions->getSizeList(Yii::app()->functions->getMerchantID());
  Yii::app()->functions->data='list';
  $addon_category_list=(array)Yii::app()->functions->getAddOnLists(Yii::app()->functions->getMerchantID());
  $multi_option_addons = (array)Yii::app()->functions->multiOptions();
  $fooditem_list = (array)Yii::app()->functions->getFoodItemsLists(Yii::app()->functions->getMerchantID());
  $foodtype_list=Yii::app()->functions->getFoodTypeList();
?>

<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FoodItem/Do/Add" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-plus"></i>
        </span> <?php echo Yii::t("default","Add New")?>
      </a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FoodItem" class="btn btn-info waves-effect waves-light">
        <span class="btn-label">
          <i class="fa fa-list"></i>
        </span>
        <?php echo Yii::t("default","List")?>
      </a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FoodItem/Do/Sort" class="btn btn-info waves-effect waves-light">
        <i class="fa fa-sort-alpha-asc"></i>
        <?php echo Yii::t("default","Sort")?>
      </a>
    </div>
  </div>

  <div class="spacer"></div>
  <div id="error-message-wrapper"></div>
  <div class="card">
    <div class="card-body">
      <form id="forms" class="uk-form uk-form-horizontal forms">
        <?php echo CHtml::hiddenField('action', 'FoodItemAdd'); ?>
        <?php echo CHtml::hiddenField('id', isset($_GET['id']) ? $_GET['id'] : "");?>
        <?php if (!isset($_GET['id'])): ?>
          <?php echo CHtml::hiddenField("redirect", Yii::app()->request->baseUrl."/merchant/FoodItem/Do/Add");?>
        <?php endif; ?>

        <?php
          $status_edit                 = false;
          $upate_row_count             = 0;
          $kitchen_allocation_id       = '';
          $addon_item                  = '';
          $price                       = '';
          $category                    = '';
          $cooking_ref_selected        = '';
          $multi_option_Selected       = '';
          $multi_option_value_selected = '';
          $ingredients_selected        = '';
          $data                        = '';
          $dish_selected               = '';
          $non_taxable                 = '';
          $cooking_rec                 = '';
          $servesize_dish              = '';
          $ingredients                 = '';
          $foodtype_selected           ='';

        if (isset($_GET['id']))
        {
          if (!$data = Yii::app()->functions->getFoodItem2($_GET['id']))
          {
            echo "<div class=\"uk-alert uk-alert-danger\">" . Yii::t("default", "Sorry but we cannot find what your are looking for.") . "</div>";
            return;
          }
          else
          {
            $status_edit                 = true;

            $kitchen_allocation_id       = isset($data['kitchen_allocation_id']) ?($data['kitchen_allocation_id']) : false;

            $addon_item                  = isset($data['addon_item']) ? (array) json_decode($data['addon_item']) : false;

            $category                    = isset($data['category']) ? (array) json_decode($data['category']) : false;

            $price                       = isset($data['price']) ? (array) json_decode($data['price']) : false;

            $item_weight_qty             = isset($data['item_weight_qty']) ? (array) json_decode($data['item_weight_qty']) : false;

            $cooking_ref_selected        = isset($data['cooking_ref']) ? (array) json_decode($data['cooking_ref']) : false;

            $multi_option_Selected       = isset($data['multi_option']) ? (array) json_decode($data['multi_option']) : false;
            $multi_option_value_selected = isset($data['multi_option_value']) ? (array) json_decode($data['multi_option_value']) : false;
            $ingredients_selected        = isset($data['optional_ingredients']) ? (array) json_decode($data['optional_ingredients']) : false;
            $two_flavors_position        = isset($data['two_flavors_position']) ? (array) json_decode($data['two_flavors_position']) : false;
            $require_addon               = isset($data['require_addon']) ? (array) json_decode($data['require_addon']) : false;

            $dish_selected               = isset($data['dish']) ? (array) json_decode($data['dish']) : false;
            $non_taxable                 = isset($data['non_taxable']) ? (array) ($data['non_taxable']) : false;
            $servesize_dish              = isset($data['servesize_dish']) ? (array) json_decode($data['servesize_dish']) : false;
            $cooking_rec                 = isset($data['cooking_rec']) ? (array) json_decode($data['cooking_rec']) : false;
            $ingredients                 = isset($data['ingredients']) ? (array) json_decode($data['ingredients']) : false;
            $foodtype_selected           = isset($data['foodtype']) ? (array) json_decode($data['foodtype']) : false;
          }
        }
        echo CHtml::hiddenField('merchant_tax', $merchant_tax);
        ?>
        <!-- Food Item Name, Food Item ID , Status,Description --->
        <div class="row">
          <div class="col-lg-12">
            <div class="card card-outline-primary">
              <div class="card-header">
                <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Food Item Details")?></h4>
                <?php $largest_merchant_item_id=Yii::app()->functions->get_largest_merchant_item_id(Yii::app()->functions->getMerchantID())+1; ?>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Food Item Name")?></label>
                      <?php echo CHtml::textField('item_name', isset($data['item_name'])?$data['item_name']:"",array('class'=>'form-control','data-validation'=>"required"))?>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Food Item ID")?></label>
                      <?php echo CHtml::textField('merchant_item_id', isset($data['merchant_item_id'])?$data['merchant_item_id']:$largest_merchant_item_id ,array('class'=>'form-control', 'onkeypress'=>'return false;', 'maxlength'=>'10', 'data-validation'=>"required"))?>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <label class="control-label">
                      <?php echo Yii::t("default","DishSize Varient")?>
                    </label>
                    <?php $dish_size_varient=Yii::app()->functions->food_dish_types(); ?>
                    <?php echo CHtml::dropDownList('dish_size_varient', isset($data['fooditem_dish_type'])?$data['fooditem_dish_type']:"",$dish_size_varient, array('class'=>'form-control','data-validation'=>"required"))?>
                  </div>
                  <div class="col-md-3">
                    <label class="control-label">
                      <?php echo Yii::t("default","Status")?>
                    </label>
                    <?php echo CHtml::dropDownList('status', isset($data['status'])?$data['status']:"", (array)statusList(), array('class'=>'form-control','data-validation'=>"required"))?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Description")?></label>
                      <?php echo CHtml::textArea('item_description',
                        isset($data['item_description'])?$data['item_description']:"",
                        array('class'=>'form-control summernote'))?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- End Food Item Name -->
          <!-- Start Food Category -->
          <div class="row">
            <div class="col-lg-12">
              <div class="card card-outline-primary">
                <?php
                Yii::app()->functions->data='list';
                $category_list=(array)Yii::app()->functions->getCategoryList(Yii::app()->functions->getMerchantID());
                ?>
                <div class="card-header">
                  <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Food Category")?></h4>
                </div>
                <div class="card-body">
                  <?php if (is_array($category_list) && count($category_list)>=1){?>
                    <ul class="list-style-none">
                      <?php foreach ((array)$category_list as $key=>$val){?>
                        <li>
                          <?php echo CHtml::checkBox('category[]',in_array($key,(array)$category)?true:false,array('value'=>$key,'data-validation'=>"checkbox_group",'data-validation-qty'=>'min1','class'=>"filled-in",'id'=> 'category_'.$val.'' ))?>
                          <label for='category_<?php echo $val; ?>' > <?php echo clearString($val);?> </label>
                        </li>
                      <?php } ?>
                    </ul>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
          <!-- End Food Category -->

          <!-- Start Images  -->
          <div class="row">
            <div class="col-12">
              <div class="card card-outline-primary">
                <div class="card-header">
                  <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Images")?></h4>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-6 col-md-6">
                      <div class="form-group">
                        <label class="control-label"><?php echo Yii::t('default',"Featured Image")?></label>
                        <label class="btn btn-info" id="photo" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>
                        <div class="photo_chart_status">
                          <div id="percent_bar" class="photo_percent_bar"></div>
                          <div id="progress_bar" class="photo_progress_bar">
                            <div id="status_bar" class="photo_status_bar"></div>
                          </div>
                        </div>
                      </div>
                      <?php if(!empty($data['photo'])){?>
                        <div class="input_block preview">
                          <div class="image_preview">
                            <input type="hidden" name="photo" value="<?php echo $data['photo'];?>">
                            <img class="img-responsive img-thumbnail" style="width: 500px;height: 260px" src="<?php echo Yii::app()->request->baseUrl."/upload/".$data['photo'];?>?>" alt="" title="">
                            <hr style="margin-top:4px;margin-bottom:4px">
                            <a href="javascript:rm_preview();" style="border-color: #ff00006e;" class="btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success" onclick="rm_foodGallery(this.id)" ><?php echo t("Remove")?></a>
                          </div>
                        </div>
                      <?php } else { ?>
                        <div class="image_preview"></div>
                      <?php } ?>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="control-label"><?php echo Yii::t('default',"Gallery Image")?></label>
                        <label class="btn btn-info"  id="foodgallery" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>

                        <div class="foodgallery_chart_status" >
                          <div id="percent_bar" class="foodgallery_percent_bar"></div>
                          <div id="progress_bar" class="foodgallery_progress_bar">
                            <div id="status_bar" class="foodgallery_status_bar"></div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <table>
                          <tr class="input_block foodgallery_preview row">
                            <?php if (!empty($data['gallery_photo'])): $gallery_photo=json_decode($data['gallery_photo']);?>
                              <?php if (is_array($gallery_photo) && count($gallery_photo)>=1):?>
                              <?php $i = 1;  foreach ($gallery_photo as $val_gal):  $class_gal = time().Yii::app()->functions->generateRandomKey(10);?>
                              <td id="<?php print_r("fooditem_gallery_".$i); ?>" style="margin:4px" class="<?php echo $class_gal; ?> food_item_gallery">
                                <img class="img-responsive img-thumbnail" style="width: 70px;height: 70px"  src="<?php echo websiteUrl()."/upload/$val_gal"?>"> <?php echo CHtml::hiddenField('gallery_photo[]',$val_gal)?>
                                <hr style="margin-top:4px;margin-bottom:4px">
                                <p><a id="<?php print_r("fooditem_gallery_".$i);?>" style="border-color: #ff00006e;" class="btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success" onclick="remove_foodGalleryimg(this.id)" ><?php echo t("Remove")?></a></p>
                              </td>
                              <?php $i++; endforeach; ?>
                            <?php endif; ?>
                          <?php endif; ?>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!----START------------------------ DYNAMIC PART FOODITEM AND ADDON -----------------------  -->
        <div class="row" id="div_dyna_food">
          <div class="col-lg-12">
            <div class="card card-outline-primary">
              <div class="card-header">
                <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Dymanic Food")?></h4>
              </div>
              <div class="card-body">
                <ul class="list-group container">
                  <?php if (isset($_GET['id']))
                  {
                    $j=0;
                    $jk=0;
                    $item_weight_value=array_values($item_weight_qty);
                    $multi_option_val=array_values($multi_option_Selected);
                    $multi_option_sel=array_values($multi_option_value_selected);
                    $addon_data=array_values($addon_item);
                    $require_adon=array_values($require_addon);
                    ?>
                    <?php if(is_array($price) && count($price)>=1) { ?>
                      <?php  foreach ($price as $key => $price_value) { ?>
                        <li class="list-group-item list-group-item-primary d-flex justify-content-between align-items-center addmoresize" id='addmoresize_<?php echo $j; ?>'>
                          <?php $size_list = (array)Yii::app()->functions->getSizeList(Yii::app()->functions->getMerchantID()); ?>
                          <?php  if (is_array($size_list) && count($size_list)>=1) { ?>
                            <section id="steps-uid-0" role="tabpanel" aria-labelledby="steps-uid-0-h-0" class="body current" aria-hidden="false">
                              <div class="row">
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <?php echo CHtml::dropDownList('fooditem_size[]',$key,$size_list,array('class'=>"select2 foodsize",'id'=>"fooditem_size_$j",'onchange'=>"changesize()",'style'=>"width:100%"))?>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <?php echo CHtml::textField('fooditem_price[]',$price_value, array('class'=>'priceregcls','id'=>"fooditem_price_$j","placeholder"=>"Price",'onkeypress'=>"all_price_validation(this.value,event)"))?>
                                  </div>
                                </div>
                                <div class="col-md-3 Net-Quantity">
                                  <div class="form-group">
                                    <?php echo CHtml::textField('fooditem_dishqty[]',$item_weight_value[$j], array('class'=>'netqtycls','id'=>"fooditem_dishqty_$j","placeholder"=>"Net.Qty",'onkeypress'=>"all_qty_validation(this.value,event)"))?>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <?php if($j==0){ ?>
                                    <span id='addmoresize'><button class="btn-sm btn btn-success" type="button"><i class="fa fa-plus"></i> Add more size</button></span>
                                  <?php } else { ?>
                                    <span><button class="btn-sm btn btn-danger removeSize" id="remove_<?php echo $j; ?>" type="button"><i class="fa fa-trash"></i></button></span>
                                  <?php } ?>
                                </div>
                              </div>
                              <div class="row">
                                <ul class="list-group">
                                  <?php $k=0;  if(is_array($multi_option_val) && count($multi_option_val)>=1) { ?>
                                    <?php
                                    $multi_option_val_array = (array) $multi_option_val[$j];
                                    if(is_array($multi_option_val_array) && count($multi_option_val_array)>=1) {
                                      foreach ($multi_option_val_array as $key1 =>$multi_option_sel_val){ ?>
                                       <?php
                                       if(is_array($multi_option_sel) && count($multi_option_sel)>=1)
                                       {
                                        $multi_option_sel_array = (array) $multi_option_sel[$j];
                                        if(is_array($multi_option_sel_array) && count($multi_option_sel_array)>=1)
                                        {
                                          foreach($multi_option_sel_array as $mkey=> $m_option)
                                          {
                                            $m_opt[$mkey]=$m_option;
                                          } //End Foreach $multi_option_sel[$j]
                                         } //End if(is_array($multi_option_sel_array)
                                        } //End if(is_array($multi_option_sel)
                                        ?>
                                        <?php if(is_array($require_adon) && count($require_adon)>=1)
                                        {
                                          $require_adon_array = (array) $require_adon[$j];
                                          if(is_array($require_adon_array) && count($require_adon_array)>=1)
                                          {
                                            foreach($require_adon_array as $req_key=> $req_option)
                                            {
                                              $req_opt[$req_key]=$req_option;
                                            } //End Foreach $multi_option_sel[$j]
                                        } // End if(is_array($require_adon_array)
                                       } //End if(is_array($multi_option_sel)

                                       ?>
                                       <li class="list-group-item category" id="addmoreCategory_<?php echo $j.'_'.$k; ?>" data-id="<?php echo $k; ?>">
                                        <?php
                                        Yii::app()->functions->data='list';
                                        $addon_category_list = (array)Yii::app()->functions->getAddOnLists(Yii::app()->functions->getMerchantID());

                                        if(is_array($addon_category_list) && count($addon_category_list)>=1) { ?>
                                          <?php if($k==0){ ?>
                                            <button class="btn-sm btn btn-success m-2 addmoreCategory" type="button" data-id="addmoreCategory_<?php echo $j; ?>" id="addmoreCategory_<?php echo $j; ?>"><i class="fa fa-plus"></i> Add more Category</button>
                                          <?php } else { ?>
                                            <button class="btn-sm btn btn-danger m-2 removeCategory" type="button" id="removeCategory_<?php echo $j."_".$k; ?>"><i class="fa fa-trash"></i> Remove Category</button>
                                          <?php } ?>
                                          <div class="table-responsive">
                                            <table class="table table-bordered">
                                              <thead>
                                                <tr>
                                                  <th>AddOn</th>
                                                  <th>Multiple</th>
                                                  <th>Qty</th>
                                                  <th>Is Required ?</th>
                                                </tr>
                                              </thead>
                                              <tbody>
                                                <tr>
                                                  <td>
                                                    <?php echo CHtml::dropDownList('fooditem_addons[]',$key1,$addon_category_list,array('class'=>"select2 foodcategory",'id'=>"fooditem_addons_".$j."_".$k,'onchange'=>"changesize()" ,'style'=>"width:100%"))?>
                                                  </td>
                                                  <td>
                                                    <?php echo CHtml::dropDownList("multi_option_addons[]",$multi_option_sel_val,(array)Yii::app()->functions->multiOptions(),array('class'=>"select2",'id'=>"multi_option_addons_".$j."_".$k,'onchange'=>"multi_option()" ,'style'=>"width:100%"))?>
                                                  </td>
                                                  <td>
                                                    <?php
                                                    if($multi_option_sel_val[0]=='custom')
                                                    {
                                                      echo CHtml::textField("multi_option_value_addon[]",$m_opt[$key1][0],array('class'=>"252",'id'=>"multi_option_value_addon_".$j."_".$k,'onkeypress'=>"all_qty_validation(this.value,event)"));
                                                    }
                                                    else
                                                    {
                                                      echo CHtml::textField("multi_option_value_addon[]",$m_opt[$key1][0],array('class'=>"252",'id'=>"multi_option_value_addon_".$j."_".$k,'onkeypress'=>"all_qty_validation(this.value,event)",'style'=>"display:none"));
                                                    }
                                                    ?>
                                                  </td>
                                                  <td>
                                                    <?php echo CHtml::checkBox('addon_is_required[]',$req_opt[$key1][0], array('class' => "addon_is_required filled-in chk-col-deep-orange", 'value' => 2, 'id'=> "addon_is_required_".$j."_".$k)); ?>
                                                    <label for="addon_is_required_<?php echo $j."_".$k; ?>" id="addon_is_required_label_<?php echo $j."_".$k; ?>"><?php echo t("Required");?></label>
                                                  </td>
                                                </tr>
                                                <tr class="m-0 p-0">
                                                  <td colspan="5" class="m-0 p-0">
                                                    <ul class="country-state m-0 p-0">
                                                      <?php $fooditem_list=(array)Yii::app()->functions->getFoodItemsLists(Yii::app()->functions->getMerchantID());
                                                      if(is_array($fooditem_list) && count($fooditem_list)>=1){ ?>
                                                        <li class="m-0">
                                                          <div class="nav-accordion" role="tablist">
                                                            <div class="card-outline-info">
                                                              <div class="card-header">
                                                                <div class="row">
                                                                  <div class="col-md-3">
                                                                    <h6 class="text-white">Food Item</h6>
                                                                  </div>
                                                                  <div class="col-md-3">
                                                                    <h6 class="text-white">Food Price</h6>
                                                                  </div>
                                                                  <div class="col-md-3">
                                                                    <h6 class="text-white">Food Qty</h6>
                                                                  </div>
                                                                  <div class="col-md-3">
                                                                    <h6 class="text-white">Action</h6>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </li>

                                                        <?php if(is_array($addon_data) && count($addon_data)>=1) {
                                                          $array = (array) $addon_data[$jk];
                                                          if(is_array($array) && count($array)>=1) {
                                                            foreach ($array as $addon_key => $addon_value) {
                                                              $addon_val[$addon_key]=$addon_value;
                                                            }
                                                              } //End Foreach $addon_data[$k]
                                                            } //End Is_array $addon_data ?>
                                                            <?php if(is_array($addon_val) && count($addon_val)>=1) { ?>
                                                             <?php $addon=0;
                                                             $addon_array = (array) $addon_val[$key1];
                                                             if(is_array($addon_array) && count($addon_array)>=1) {
                                                              foreach ($addon_array as $addon_key1=>$add_value1){
                                                                $add_value_array = (array) $add_value1;
                                                                if(is_array($add_value_array) && count($add_value_array)>=1) {
                                                                  foreach($add_value_array as $addon_key2=> $addon_value2){
                                                                    $a_value[$addon_key2]=$addon_value2;
                                                                        } //End foreach($add_value_array
                                                                      } //End if(is_array($add_value_array)
                                                                      ?>
                                                                      <li class="m-1 p-0 parent" id="parent_<?php echo $j."_".$k."_".$addon; ?>">
                                                                        <div class="row m-0 p-0">
                                                                          <div class="col-md-3">
                                                                            <?php echo CHtml::dropDownList('addon_fooditem_name[]',$a_value['item_id'],$fooditem_list,array('class'=>"select2 fooditem",'id'=>"addon_fooditem_name_".$j."_".$k."_".$addon,'style'=>"width:100%")) ?>
                                                                          </div>

                                                                          <div class="col-md-3">
                                                                            <?php echo CHtml::textField('addon_fooditem_price[]',$a_value['price'], array('class'=>'priceregcls fooditemprice','id'=>"addon_fooditem_price_".$j."_".$k."_".$addon,'placeholder'=>"Food Price",'onkeypress'=>"all_price_validation(this.value,event)")) ?>
                                                                          </div>

                                                                          <div class="col-md-3">
                                                                            <?php echo CHtml::textField('addon_fooditem_dishqty[]',$a_value['qty'], array('class'=>'netqtycls fooditemqty','id'=>"addon_fooditem_dishqty_".$j."_".$k."_".$addon,'placeholder'=>"Food Qty",'onkeypress'=>"all_qty_validation(this.value,event)")) ?>
                                                                          </div>
                                                                          <div class="col-md-3">
                                                                            <?php if($addon==0){ ?>
                                                                              <button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_<?php echo $j."_".$k."_".$addon; ?>" id="addFoodItem_<?php echo $j."_".$k."_".$addon; ?>" type="button"><i class="fa fa-plus"></i> </button>
                                                                            <?php } else { ?>
                                                                              <button class="btn-sm btn btn-danger removeFoodItem" data-id="parent_<?php echo $j."_".$k."_".$addon; ?>" id="addFoodItem_<?php echo $j."_".$k."_".$addon; ?>" type="button"><i class="fa fa-trash"></i> </button>
                                                                            <?php } ?>
                                                                          </div>
                                                                        </div>
                                                                      </li>
                                                                      <?php $addon++; } //End Foreach $add_val[$key1]  ?>
                                                                    <?php } //End if(is_array($addon_array) ?>
                                                                  <?php } //End if(is_array($addon_val) ?>
                                                                <?php }  ?>
                                                              </ul>
                                                            </td>
                                                          </tr>
                                                        </tbody>
                                                      </table>
                                                    </div>
                                                  <?php } ?>
                                        </li>
                                     <?php $k++; $jk++; } //End Foreach $multi_option_val[$j]
                                   } //End if(is_array($multi_option_val_array)) ?>
                                 <?php } else { ?>
                                  <li class="list-group-item category" id="addmoreCategory_<?php echo $j.'_'.$k; ?>" data-id="<?php echo $k; ?>">
                                    <?php
                                    Yii::app()->functions->data='list';
                                    $addon_category_list = (array)Yii::app()->functions->getAddOnLists(Yii::app()->functions->getMerchantID());

                                    if(is_array($addon_category_list) && count($addon_category_list)>=1) {?>
                                      <?php if($k==0){ ?>
                                        <button class="btn-sm btn btn-success m-2 addmoreCategory" type="button" data-id="addmoreCategory_<?php echo $k; ?>" id="addmoreCategory_<?php echo $k; ?>"><i class="fa fa-plus"></i> Add more Category</button>
                                      <?php } else { ?>
                                        <button class="btn-sm btn btn-danger m-2 removeCategory" type="button" id="removeCategory_<?php echo $j."_".$k; ?>"><i class="fa fa-trash"></i> Remove Category</button>
                                      <?php } ?>
                                      <div class="table-responsive">
                                        <table class="table table-bordered">
                                          <thead>
                                            <tr>
                                              <th>AddOn</th>
                                              <th>Multiple</th>
                                              <th>Qty</th>
                                              <th>Is Required ?</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <tr>
                                              <td>
                                                <?php echo CHtml::dropDownList('fooditem_addons[]',$key1,$addon_category_list,array('class'=>"select2 foodcategory",'id'=>"fooditem_addons_".$j."_".$k,'onchange'=>"changesize()",'style'=>"width:100%"))?>
                                              </td>
                                              <td>
                                                <?php echo CHtml::dropDownList("multi_option_addons[]",$multi_option_sel_val,(array)Yii::app()->functions->multiOptions(),array('class'=>"",'id'=>"multi_option_addons_$j.'_'.$k" ,'onchange'=>"multi_option()",'style'=>"width:100%"))?>
                                              </td>
                                              <td>
                                                <?php
                                                if($multi_option_sel_val[0]=='custom')
                                                {
                                                  echo CHtml::textField("multi_option_value_addon[]",$m_opt[$key1][0],array('class'=>"",'id'=>"multi_option_value_addon_$j.'_'.$k",'onkeypress'=>"all_qty_validation(this.value,event)"));
                                                }
                                                else
                                                {
                                                  echo CHtml::textField("multi_option_value_addon[]",$m_opt[$key1][0],array('class'=>"",'id'=>"multi_option_value_addon_$j.'_'.$k",'onkeypress'=>"all_qty_validation(this.value,event)",'style'=>"display:none"));
                                                }
                                                ?>
                                              </td>
                                              <td>
                                                <?php echo CHtml::checkBox('addon_is_required[]',false, array('class' => "addon_is_required filled-in chk-col-deep-orange", 'value' => 2, 'id'=> 'addon_is_required_'.$j.'_'.$k)); ?>
                                                <label for="addon_is_required_<?php echo $j."_".$k; ?>" id="addon_is_required_label_<?php echo $j."_".$k; ?>"><?php echo t("Required");?></label>
                                              </td>
                                            </tr>
                                            <tr class="m-0 p-0">
                                              <td colspan="5" class="m-0 p-0">
                                                <ul class="country-state m-0 p-0">
                                                  <?php $fooditem_list=(array)Yii::app()->functions->getFoodItemsLists(Yii::app()->functions->getMerchantID());
                                                  if(is_array($fooditem_list) && count($fooditem_list)>=1){?>
                                                    <li class="m-0">
                                                      <div class="nav-accordion" role="tablist">
                                                        <div class="card-outline-info">
                                                          <div class="card-header ">
                                                            <div class="row">
                                                              <div class="col-md-3">
                                                                <h6 class="text-white">Food Item</h6>
                                                              </div>
                                                              <div class="col-md-3">
                                                                <h6 class="text-white">Food Price</h6>
                                                              </div>
                                                              <div class="col-md-3">
                                                                <h6 class="text-white">Food Qty</h6>
                                                              </div>
                                                              <div class="col-md-3">
                                                                <h6 class="text-white">Action</h6>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>
                                                    </li>

                                                    <?php $addon=0; ?>
                                                    <li class="m-1 p-0 parent" id="parent_<?php echo $j."_".$k."_".$addon; ?>">
                                                      <div class="row m-0 p-0">
                                                        <div class="col-md-3">
                                                          <?php echo CHtml::dropDownList('addon_fooditem_name[]',$a_value['item_id'],$fooditem_list,array('class'=>"select2 fooditem",'id'=>"addon_fooditem_name_".$j."_".$k."_".$addon,'style'=>"width:100%")) ?>
                                                        </div>
                                                        <div class="col-md-3">
                                                          <?php echo CHtml::textField('addon_fooditem_price[]',$a_value['price'], array('class'=>'priceregcls fooditemprice','id'=>"addon_fooditem_price_".$j."_".$k."_".$addon,'placeholder'=>"Food Price",'onkeypress'=>"all_price_validation(this.value,event)")) ?>
                                                        </div>
                                                        <div class="col-md-3">
                                                          <?php echo CHtml::textField('addon_fooditem_dishqty[]',$a_value['qty'], array('class'=>'netqtycls fooditemqty','id'=>"addon_fooditem_dishqty_".$j."_".$k."_".$addon,'placeholder'=>"Food Qty",'onkeypress'=>"all_qty_validation(this.value,event)")) ?>
                                                        </div>
                                                        <div class="col-md-3">
                                                          <?php if($addon==0){ ?>
                                                            <button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_<?php echo $addon; ?>" id="addFoodItem_<?php echo $j."_".$k."_".$addon; ?>" type="button"><i class="fa fa-plus"></i> </button>
                                                          <?php } else { ?>
                                                            <button class="btn-sm btn btn-danger removeFoodItem" data-id="parent_<?php echo $addon; ?>" id="addFoodItem_<?php echo $j."_".$k."_".$addon; ?>" type="button"><i class="fa fa-trash"></i> </button>
                                                          <?php } ?>
                                                        </div>
                                                      </div>
                                                    </li>
                                                  <?php } ?>
                                                </ul>
                                              </td>
                                            </tr>
                                          </tbody>
                                        </table>
                                      </div>
                                    <?php } //End is_array($addon_category_list); ?>
                                  </li>
                                <?php }  ?>
                              </ul>
                            </div>
                          </section>
                        <?php } //End is_array $size_list ?>
                      </li>
                      <?php $j++; } //End Foreach $price
                      ?>
                    <?php } //End is_array $price ?>
                  <?php } else { ?>
                    <li class="list-group-item list-group-item-primary d-flex justify-content-between align-items-center addmoresize" id='addmoresize_0' data-id='0'>
                      <?php $size_list = (array)Yii::app()->functions->getSizeList(Yii::app()->functions->getMerchantID()); ?>
                      <?php if (is_array($size_list) && count($size_list)>=1) { ?>
                        <section id="steps-uid-0" role="tabpanel" aria-labelledby="steps-uid-0-h-0" class="body current" aria-hidden="false">
                          <div class="row">
                            <div class="col-md-3">
                              <div class="form-group">
                                <?php echo CHtml::dropDownList('fooditem_size[]','',$size_list,array('class'=>"select2 foodsize",'id'=>"fooditem_size_0",'onchange'=>"changesize()",'style'=>"width:100%"))?>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <div class="form-group">
                                <?php echo CHtml::textField('fooditem_price[]','', array('class'=>'priceregcls','id'=>"fooditem_price_0","placeholder"=>"Price",'onkeypress'=>"all_price_validation(this.value,event)"))?>
                              </div>
                            </div>
                            <div class="col-md-3 Net-Quantity">
                              <div class="form-group">
                                <?php echo CHtml::textField('fooditem_dishqty[]','', array('class'=>'netqtycls','id'=>"fooditem_dishqty_0","placeholder"=>"Net.Qty",'onkeypress'=>"all_qty_validation(this.value,event)"))?>
                              </div>
                            </div>
                            <div class="col-md-3">
                              <span id='addmoresize'><button class="btn-sm btn btn-success" type="button"><i class="fa fa-plus"></i> Add more size</button></span>
                            </div>
                          </div>

                          <div class="row">
                            <ul class="list-group">
                              <li class="list-group-item category" id="addmoreCategory_0_0" data-id="0">
                                <?php
                                Yii::app()->functions->data='list';
                                $addon_category_list = (array)Yii::app()->functions->getAddOnLists(Yii::app()->functions->getMerchantID());

                                if(is_array($addon_category_list) && count($addon_category_list)>=1) {?>
                                  <button class="btn-sm btn btn-success m-2 addmoreCategory" type="button" data-id="addmoreCategory_0" id="addmoreCategory_0"><i class="fa fa-plus"></i> Add more Category</button>
                                  <div class="table-responsive">
                                    <table class="table table-bordered">
                                      <thead>
                                        <tr>
                                          <th>AddOn</th>
                                          <th>Multiple</th>
                                          <th>Qty</th>
                                          <th>Is Required ?</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr>
                                          <td>
                                            <?php echo CHtml::dropDownList('fooditem_addons[]','',$addon_category_list,array('class'=>"select2 foodcategory",'id'=>"fooditem_addons_0_0",'onchange'=>"changesize()",'style'=>"width:100%"))?>
                                          </td>
                                          <td>
                                            <?php echo CHtml::dropDownList("multi_option_addons[]",'',(array)Yii::app()->functions->multiOptions(),array('class'=>"select2 multi_option",'id'=>"multi_option_addons_0_0",'onchange'=>"multi_option()",'style'=>"width:100%"))?>
                                          </td>
                                          <td>
                                            <?php echo CHtml::textField("multi_option_value_addon[]",'',array('class'=>"",'id'=>"multi_option_value_addon_0_0",'onkeypress'=>"all_qty_validation(this.value,event)",'style'=>'display:none'))?>
                                          </td>
                                          <td>
                                            <?php echo CHtml::checkBox('addon_is_required[]',false, array('class' => "addon_is_required filled-in chk-col-deep-orange", 'value' => 2, 'id'=> 'addon_is_required_0_0')); ?>
                                            <label for="addon_is_required_0_0" id="addon_is_required_label_0_0"><?php echo t("Required");?></label>
                                          </td>
                                        </tr>
                                        <tr class="m-0 p-0">
                                          <td colspan="5" class="m-0 p-0">
                                            <ul class="country-state m-0 p-0">
                                              <?php $fooditem_list=(array)Yii::app()->functions->getFoodItemsLists(Yii::app()->functions->getMerchantID());
                                              if(is_array($fooditem_list) && count($fooditem_list)>=1){?>
                                                <li class="m-0">
                                                  <div class="nav-accordion" role="tablist">
                                                    <div class="card-outline-info">
                                                      <div class="card-header">
                                                        <div class="row">
                                                          <div class="col-md-3">
                                                            <h6 class="text-white">Food Item</h6>
                                                          </div>
                                                          <div class="col-md-3">
                                                            <h6 class="text-white">Food Price</h6>
                                                          </div>
                                                          <div class="col-md-3">
                                                            <h6 class="text-white">Food Qty</h6>
                                                          </div>
                                                          <div class="col-md-3">
                                                            <h6 class="text-white">Action</h6>
                                                          </div>
                                                        </div>
                                                      </div>
                                                    </div>
                                                  </div>
                                                </li>
                                                <li class="m-1 p-0 parent" id="parent_0_0_0">
                                                  <div class="row m-0 p-0">
                                                    <div class="col-md-3">
                                                      <?php echo CHtml::dropDownList('addon_fooditem_name[]','',$fooditem_list,array('class'=>"select2 fooditem",'id'=>"addon_fooditem_name_0_0_0",'style'=>"width:100%")) ?>
                                                    </div>
                                                    <div class="col-md-3">
                                                      <?php echo CHtml::textField('addon_fooditem_price[]','', array('class'=>'priceregcls fooditemprice','id'=>"addon_fooditem_price_0_0_0",'placeholder'=>"Food Price",'onkeypress'=>"all_price_validation(this.value,event)")) ?>
                                                    </div>
                                                    <div class="col-md-3">
                                                      <?php echo CHtml::textField('addon_fooditem_dishqty[]','', array('class'=>'netqtycls fooditemqty','id'=>"addon_fooditem_dishqty_0_0_0",'placeholder'=>"Food Qty",'onkeypress'=>"all_qty_validation(this.value,event)")) ?>
                                                    </div>
                                                    <div class="col-md-3">
                                                      <button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_0_0_0" id="addFoodItem_0_0_0" type="button"><i class="fa fa-plus"></i> </button>
                                                    </div>
                                                  </div>
                                                </li>
                                              <?php } ?>
                                            </ul>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                <?php } ?>
                              </li>
                            </ul>
                          </div>
                        </section>
                      <?php } ?>
                    </li>
                  <?php } ?>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <!----END-------------------------- DYNAMIC PART FOODITEM AND ADDON -----------------------  -->

        <!-- Start Discount Part -->
        <div class="row">
          <div class="col-lg-12">
            <div class="card card-outline-primary">
              <div class="card-header">
                <h4 class="m-b-0 text-white"><?php echo t("Discount Amount"); ?> </h4>
              </div>
              <div class="card-body">
                <div class="col-md-12">
                  <div class="form-group">
                    <?php
                    if(!isset($data['discount']))
                    {
                      $data['discount']=0;
                    }
                    echo CHtml::textField('discount', $data['discount']>0?normalPrettyPrice($data['discount']):'0',array('placeholder'=>t("Discount Amount"), 'class'=>"numeric_only form-control"));
                    ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- End Discount Part -->

        <!-- Start Cooking Recipe -->
        <div class="row" id="div_cooking_recipe">
          <div class="col-lg-12">
            <div class="card card-outline-primary">
              <div class="card-header">
                <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Cooking Recipe")?></h4>
              </div>
              <div class="card-body">
                <table class="uk-table" id="cooking_recipe_table">
                  <tbody>
                   <tr class="price_wrap">
                    <td class="shipping-rec-3">
                      <?php echo CHtml::dropDownList('cooking_recipe_main',$cooking_rec,(array)Yii::app()->functions->CookingRec(true), array('class'=>'cookrecregcls form-control cooking_rec_onchange','id'=>"cooking_recipe_main")); ?>
                    </td>
                  </tr>
                  <tr class="m-t-5 dynamic_ingredients_recipe">
                    <?php
                    $recipe_data = array();
                    $ingredients_data = array();

                    if(is_array($ingredients) && count($ingredients)>=1)
                    {
                      ksort($ingredients);
                      foreach($ingredients as $k => $v)
                      {
                        if(is_array($v))
                        {
                          foreach($v as $k1 => $v1)
                          {
                            $ingredients_data[$k][$k1]['ingre_id']   = $v1;
                            $ingredients_data[$k][$k1]['ingre_name'] = (array)Yii::app()->functions->ingredients_name($v1);
                          }
                        }
                      }
                      foreach($ingredients as $k => $v)
                      {
                        foreach($v as $k1 => $v1)
                        {
                          $ingredients_data[$k][$k1]['ingre_id']   = $v1;
                          $ingredients_data[$k][$k1]['ingre_name'] = (array)Yii::app()->functions->ingredients_name($v1);
                        }
                      }
                    }
                    if(is_array($cooking_rec) && count($cooking_rec)>=1)
                    {
                      foreach((array)$cooking_rec as $key_cr => $value_cook_rec)
                      {
                        if($value_cook_rec)
                        {
                          $recipe_data[$key_cr]['recipe_id']      = $value_cook_rec;
                          $recipe_data[$key_cr]['ingredients'] = $ingredients_data[$value_cook_rec];
                        }
                      }
                    }
                    ?>

                    <?php
                    foreach($recipe_data as $key_rd=>$val_rec_data)
                    {
                      if($val_rec_data['recipe_id']){ ?>

                        <td colspan="4" class="ing-row">
                          <div class="row">
                            <?php
                            if(isset($val_rec_data['ingredients']))
                            {
                              foreach ($val_rec_data['ingredients'] as $key_k => $value_v)
                              {
                                ?>
                                <div class="col-md-2">
                                  <input type="checkbox" class="filled-in chk-col-black" name="recipe_ingredients[]" id="<?php print_r($val_rec_data['recipe_id'].'|'.$value_v['ingre_id']); ?>" value="<?php print_r($value_v['ingre_id']); ?>" checked="">
                                  <label for="<?php print_r($val_rec_data['recipe_id'].'|'.$value_v['ingre_id'])?>"> <?php print_r($value_v['ingre_name'][0])?> </label>
                                </div>
                                <?php
                              }
                            }
                            ?>
                          </div>
                        </td>
                      <?php } ?>
                    <?php } ?>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- End Cooking Recipe -->

      <!-- Start of Size and price,Recipe -->

      <!-- End of Size and price,Recipe -->

      <!-- Start of Cooking Reference -->
      <?php $cooking_ref=(array)Yii::app()->functions->getCookingRefList(Yii::app()->functions->getMerchantID()); ?>
      <div class="row">
        <div class="col-lg-12">
          <div class="card card-outline-primary">
            <div class="card-header">
              <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Cooking Reference")?></h4>
            </div>
            <div class="card-body">
              <div class="col-md-12">
                <?php if (is_array($cooking_ref) && count($cooking_ref)>=1):?>
                <ul class="list-style-none">
                  <?php foreach ((array)$cooking_ref as $key=>$val):?>
                    <li>
                      <?php echo CHtml::checkBox('cooking_ref[]',in_array($key,(array)$cooking_ref_selected)?true:false,array('id'=>'cooking_ref_'.$key,'value'=>$key,'class'=>"filled-in"))?>
                      <label for="<?php echo 'cooking_ref_'.$key;?>"><?php echo ($val);?></label>
                    </li>
                  <?php endforeach;?>
                </ul>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End of Cooking Reference -->

    <!-- Start Dish -->
    <?php $dish=(array)Yii::app()->functions->GetDishList();?>
    <?php if (is_array($dish) && count($dish)>=1):?>
    <div class="row">
      <div class="col-lg-12">
        <div class="card card-outline-primary">
          <div class="card-header">
            <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Dish")?></h4>
          </div>
          <div class="card-body">
            <div class="col-md-12">
              <ul class="list-style-none">
                <?php foreach ((array)$dish as $dish_val):?>
                  <li>
                    <?php echo CHtml::checkBox('dish[]',in_array($dish_val['dish_id'],(array)$dish_selected)?true:false,array('class'=> "filled-in",'value'=> $dish_val['dish_id'],'id'=> $dish_val['dish_name']))?>
                    <label for="<?php echo $dish_val['dish_name'];?>"><?php echo $dish_val['dish_name']?></label>
                  </li>
                <?php endforeach;?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif;?>
  <!-- End Dish -->

  <!-- Start --- FoodTypes Veg/NonVeg -->
  <?php $foodtypes_arr=(array)Yii::app()->functions->GetFoodTypes();?>
  <?php if (is_array($foodtypes_arr) && count($foodtypes_arr)>=1):?>
  <div class="row">
    <div class="col-lg-12">
      <div class="card card-outline-primary">
        <div class="card-header">
          <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Food Types")?></h4>
        </div>
        <div class="card-body">
          <div class="col-md-12">
            <ul class="list-style-none">
              <?php
              foreach ((array)$foodtypes_arr as $foodtypes_val)
              {
                $radio_ary[$foodtypes_val['foodtype_id']] =  $foodtypes_val['foodtype_name'];
              }
              ?>
              <li>
                <?php
                echo CHtml::radioButtonList('foodtype_radio',$foodtype_selected[0],$radio_ary,array('labelOptions'=>array('style'=>'display:inline'),'separator'=>''));
                ?>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif;?>
<!-- End --- FoodTypes Veg/NonVeg -->


<!-- Start Tax -->
<div class="row" id="div_tax_manager">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Tax")?></h4>
      </div>
      <div class="card-body">
        <div class="col-md-12">
          <ul class="list-style-none">
            <li>
              <?php
              if(!isset($non_taxable[0]))
              {
                $data['non_taxable']='';
              }
              echo CHtml::checkBox('non_taxable',$non_taxable[0]==2?true:false,array('class'=>"filled-in",'value'=>2)) ?>
              <label for="non_taxable"><?php echo t("Non Taxable")?></label>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Tax -->

<!-- Start KitchenAllocation -->
<?php //$kitchen_master_id = Yii::app()->functions->getKitchenAllocationId($kitchen_allocation_id ? $kitchen_allocation_id :'');?>
<div class="row" id="div_kitchen_allocation">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Kitchen Allocation"); ?> </h4>
      </div>
      <div class="card-body">
        <div class="col-md-12">
          <div class="form-group">
            <?php echo CHtml::dropDownList('kitchen_master_id',isset($kitchen_allocation_id)?($kitchen_allocation_id):"",(array)Yii::app()->functions->getKitchenAllocationName($merchant_id),array('class'=>'form-control','prompt'=>'Select Kitchen Allocation'))?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End KitchenAllocation -->

<!-- Start Points earned -->
<?php if (FunctionsV3::hasModuleAddon("pointsprogram")):?>
  <!--New Points Earned-->
  <div class="row">
    <div class="col-lg-12">
      <div class="card card-outline-primary">
        <div class="card-header">
          <h4 class="m-b-0 text-white"><?php echo t("Points earned"); ?> </h4>
        </div>
        <div class="card-body">
          <div class="col-md-12">
            <div class="form-group">
              <?php if(!isset($data['points_earned'])){$data['points_earned']=''; } echo CHtml::textField('points_earned',$data['points_earned']>0?$data['points_earned']:'',array('class'=>"numeric_only form-control")) ?>
            </div>
            <?php if(!isset($data['points_disabled'])) {$data['points_disabled']=''; } ?>
            <?php echo CHtml::checkBox('points_disabled',$data['points_disabled']==2?true:false,array('class'=>"filled-in",'value'=>2))?>
            <label for="points_disabled"><?php echo t("Disabled Points on this item")?></label>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif;?>
<!-- End Points earned -->
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Packaging Wise"); ?> </h4>
      </div>
      <div class="card-body">
        <div class="col-md-12">
          <div class="form-group">
            <?php
            if(!isset($data['packaging_fee']))
            {
              $data['packaging_fee']=0;
            }
            echo CHtml::textField('packaging_fee', $data['packaging_fee']>0?normalPrettyPrice($data['packaging_fee']):'',array('placeholder'=>t("Packaging fee"), 'class'=>"numeric_only form-control"));
            ?>
          </div>
          <?php
          if(!isset($data['packaging_incremental']))
          {
            $data['packaging_incremental']=0;
          }
          echo CHtml::checkBox('packaging_incremental', $data['packaging_incremental']==1?true:false ,array('class'=>"filled-in", 'value'=>1 ));
          ?>
          <label for="packaging_incremental"><?php echo t("Packaging Incremental")?></label>
        </div>
      </div>
    </div>
  </div>
</div>
<hr>
<div class="row">
  <div class="form-actions">
    <div class="col-md-offset-4 col-md-12">
      <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
    </div>
  </div>
</div>
</form>
</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
<script>
  $(function()
  {
    if($("#dish_size_varient").find(":selected").val() == 'Combo')
    {
      $('input[name="fooditem_dishqty[]"]').val(0);

      $('.Net-Quantity').hide();
      $("#div_cooking_recipe").hide();
      $("#div_kitchen_allocation").hide();
    }
    else if($("#dish_size_varient").find(":selected").val() == 'Regular')
    {
      $('.Net-Quantity').show();
      $("#div_cooking_recipe").show();
      $("#div_kitchen_allocation").show();
    }
  });

  $(document).on('change','.cooking_rec_onchange',function()
  {
    var cooking_recipe_id = $("#cooking_recipe_main").val();

    $.ajax(
    {
      type: "POST",
      url: sites_url+"/merchant/LoadIngridentsFromReceipee",
      data: {rec_id:cooking_recipe_id},
      dataType: 'json',
      success: function(data)
      {
        $(".dynamic_ingredients_recipe").empty();

        if(data==2)
        {
          uk_msg_warning("Ingredients not found");
        }
        else if(data==3)
        {
          uk_msg_warning('Recipe not found ');
        }
        else
        {
          var html='';
          html+='<td colspan="4" class="ing-row">';
          html+='<div class="row">';
          $.each(data,function(k,v)
          {
            if(v.required==1)
            {
              html +='<div class="col-md-2">';
              html +='<input type="checkbox" class="filled-in chk-col-black" name="recipe_ingredients[]" id="'+cooking_recipe_id+'|'+v.ingredients_id+'" value="'+v.ingredients_id+'" checked >';
              html +='<label for="'+cooking_recipe_id+'|'+v.ingredients_id+'">'+v.ingredients+'</label>';
              html+='</div>';
            }
            else
            {
              html +='<div class="col-md-2">';
              html +='<input type="checkbox" class="filled-in chk-col-black" name="recipe_ingredients[]" id="'+cooking_recipe_id+'|'+v.ingredients_id+'" value="'+v.ingredients_id+'" checked >';
              html +='<label for="'+cooking_recipe_id+'|'+v.ingredients_id+'">'+v.ingredients+'</label>';
              html+='</div>';
            }
          });
          html +='</div>';
          html+='</td>';
          $(".dynamic_ingredients_recipe").append(html);
        }
      },
      error:function(data)
      {
        alert("error");
      }
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    var multi_option_addons = <?php echo json_encode($multi_option_addons); ?>;    
    var btn = 0;
    // Add new element
    $("#addmoresize").click(function($this) {
      
      // Finding total number of elements added
      var total_element = $(".addmoresize").length;
      // last <div> with element class id
      var lastid = $(".addmoresize:last").attr("id");
      var split_id = lastid.split("_");
      var nextindex = Number(split_id[1]) + 1;

      //Size List Data 
      $.ajax({
        type: "POST",
        url: sites_url + "/merchant/loadSizeListData",
        success: function(data) {
          var opts = $.parseJSON(data);
          $.each(opts, function(i, mt_size) {
           $("#fooditem_size_"+nextindex).append('<option value="'+mt_size.size_id+'">'+mt_size.size_name+'</option>');
         });
        },
        error: function(data) {
          busy(false);
        }
      });

      //Addon Category List 
      $.ajax({
        type: "POST",
        url: sites_url + "/merchant/loadAddonCategoryList",
        success: function(data) {
          var opts = $.parseJSON(data);
          $.each(opts, function(i, mt_subcategory) {
           $("#fooditem_addons_"+nextindex+'_'+btn).append('<option value="'+mt_subcategory.subcat_id+'">'+mt_subcategory.subcategory_name+'</option>');
         });
        },
        error: function(data) {
          busy(false);
        }
      });

      //Addon Category List 
      $.ajax({
        type: "POST",
        url: sites_url + "/merchant/loadFoodItemList",
        success: function(data) {
          var opts = $.parseJSON(data);
          $.each(opts, function(i, mt_item) {
           $("#addon_fooditem_name_"+nextindex+'_'+btn+'_0').append('<option value="'+mt_item.item_id+'">'+mt_item.item_name+'</option>');
         });
        },
        error: function(data) {
          busy(false);
        }
      });

      var max = 3;
      // Check total number elements
      if(total_element < max )
      {
        // Adding new div container after last occurance of element class
        $(".addmoresize:last").after("<li class='list-group-item list-group-item-primary d-flex justify-content-between align-items-center addmoresize' id='addmoresize_"+nextindex+"' data-id="+nextindex+"></li>");

        var AddOnCate ='';
        AddOnCate += '<div class="row">';

        AddOnCate +='<div class="col-md-3"><div class="form-group">';
        AddOnCate +='<select name="fooditem_size[]" id="fooditem_size_'+nextindex+'" class="select2 foodsize" onchange="changesize()" style="width:100%">';
        AddOnCate += '<option value="-1">Select Size</option>';
        AddOnCate +='</select>';
        AddOnCate +='</div></div>';

        AddOnCate +='<div class="col-md-3"><div class="form-group">';
        AddOnCate +='<input type="text" class="priceregcls" id="fooditem_price_'+nextindex+'" name="fooditem_price[]" placeholder="Price" onkeypress="all_price_validation(this.value,event)">';
        AddOnCate +='</div></div>';

        if($("#dish_size_varient").find(":selected").val() == 'Combo')
        {
          AddOnCate +='<div class="col-md-3 Net-Quantity" style="display:none;"><div class="form-group">';
          AddOnCate +='<input type="text" class="netqtycls" id="fooditem_dishqty_'+nextindex+'" name="fooditem_dishqty[]" placeholder="Net.Qty" value="0" onkeypress="all_qty_validation(this.value,event)">';
          AddOnCate +='</div></div>';
        }
        else if($("#dish_size_varient").find(":selected").val() == 'Regular')
        {
          AddOnCate +='<div class="col-md-3 Net-Quantity"><div class="form-group">';
          AddOnCate +='<input type="text" class="netqtycls" id="fooditem_dishqty_'+nextindex+'" name="fooditem_dishqty[]" placeholder="Net.Qty" onkeypress="all_qty_validation(this.value,event)">';
          AddOnCate +='</div></div>';
        }
        
        AddOnCate +='<div class="col-md-3"><div class="form-group">';
        AddOnCate +='<span><button class="btn-sm btn btn-danger removeSize" id="remove_'+ nextindex + '" type="button"><i class="fa fa-trash"></i></button></span>';
        AddOnCate +='</div></div>';

        AddOnCate += '</div>';

        AddOnCate += '<div class="row">';
        AddOnCate += '<ul class="list-group">';
        AddOnCate += '<li class="list-group-item category" id="addmoreCategory_'+nextindex+'_'+btn+'" data-id="'+btn+'">';
        AddOnCate += '<button class="btn-sm btn btn-success m-2 addmoreCategory" type="button" data-id="addmoreCategory_'+nextindex+'" id="addmoreCategory_'+nextindex+'" type="button"><i class="fa fa-plus"></i> Add more Category</button>';
        AddOnCate += '<div class="table-responsive">';
        AddOnCate += '<table class="table table-bordered">';

        AddOnCate += '<thead><tr><th>AddOn</th>';
        AddOnCate += '<th>Multiple</th>';
        AddOnCate += '<th>Qty</th>';
        AddOnCate += '<th>Is Required ?</th>';
        AddOnCate += '</tr></thead>';

        AddOnCate += '<tbody>';
        AddOnCate += '<tr>';
        AddOnCate += '<td>';
        AddOnCate += '<select name="fooditem_addons[]" id="fooditem_addons_'+nextindex+'_'+btn+'"  onchange="changesize()" class="select2" style="width:100%">';
        AddOnCate += '<option value="-1">Select AddOn</option>';
        AddOnCate += '</select>';
        AddOnCate += '</td>';
        AddOnCate += '<td>';

        AddOnCate += '<select class="select2" onchange="multi_option()" id="multi_option_addons_'+nextindex+'_'+btn+'" name="multi_option_addons[]" style="width:100%">';

        $.each(multi_option_addons, function (multi_option_addons_id, multi_option_addons_value)
        {
          AddOnCate += '<option value="'+multi_option_addons_id+'">'+multi_option_addons_value+'</option>';
        });

        AddOnCate += '</select>';


        AddOnCate += '</td>';
        AddOnCate += '<td><input type="text" id="multi_option_value_addon_'+nextindex+'_'+btn+'" name="multi_option_value_addon[]" onkeypress="all_qty_validation(this.value,event)" style="display:none"></td>';
        AddOnCate += '<td>';
        AddOnCate += '<input class="filled-in chk-col-deep-orange addon_is_required" type="checkbox" name="addon_is_required" id="addon_is_required_'+nextindex+'_'+btn+'">';
        AddOnCate += '<label for="addon_is_required_'+nextindex+'_'+btn+'" id="addon_is_required_label_'+nextindex+'_'+btn+'">Required</label>';
        AddOnCate += '</td>';
        AddOnCate += '</tr>';
        AddOnCate += '<tr class="m-0 p-0">';
        AddOnCate += '<td colspan="5" class="m-0 p-0">';
        AddOnCate += '<ul class="country-state m-0 p-0">';
        AddOnCate += '<li class="m-0">';
        AddOnCate += '<div class="nav-accordion" role="tablist">';
        AddOnCate += '<div class="card-outline-info">';

        AddOnCate += '<div class="card-header">';
        AddOnCate += '<div class="row"><div class="col-md-3"><h6 class="text-white">Food Item</h6></div>';
        AddOnCate += '<div class="col-md-3"><h6 class="text-white">Food Price</h6></div>';
        AddOnCate += '<div class="col-md-3"><h6 class="text-white">Food Qty</h6></div>';
        AddOnCate += '<div class="col-md-3"><h6 class="text-white">Action</h6></div></div>';
        AddOnCate += '</div>';

        AddOnCate += '</div>';
        AddOnCate += '</div>';
        AddOnCate += '</li>';
        AddOnCate += '<li class="m-1 p-0 parent" id="parent_'+nextindex+'_'+btn+'_0">';
        AddOnCate += '<div class="row m-0 p-0">';

        AddOnCate += '<div class="col-md-3">';
        AddOnCate += '<select id="addon_fooditem_name_'+nextindex+'_'+btn+'_0" class="select2 fooditem" style="width:100%">';
        AddOnCate += '<option value="-1">Select FoodItem</option>';
        AddOnCate += '</select>';
        AddOnCate += '</div>';

        AddOnCate += '<div class="col-md-3"><input type="text" id="addon_fooditem_price_'+nextindex+'_'+btn+'_0" class="priceregcls fooditemprice" placeholder="Food Price" onkeypress="all_price_validation(this.value,event)"></div>';
        AddOnCate += '<div class="col-md-3"><input type="text" id="addon_fooditem_dishqty_'+nextindex+'_'+btn+'_0" class="fooditemqty" placeholder="Food Qty" onkeypress="all_qty_validation(this.value,event)"></div>';

        AddOnCate += '<div class="col-md-3">';
        AddOnCate += '<button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_'+nextindex+'_'+btn+'_0" id="addFoodItem_'+nextindex+'_'+btn+'_0" type="button"><i class="fa fa-plus"></i> </button>';
        AddOnCate += '</div>';
        AddOnCate += '</div>';
        AddOnCate += '</li>';
        AddOnCate += '</td>';
        AddOnCate += '</tr>';
        AddOnCate += '</tbody>';
        AddOnCate += '</table>';
        AddOnCate += '</div>';
        AddOnCate += '</li>';
        AddOnCate += '</ul>';
        AddOnCate += '</div>';

        // Adding element to <div>
        $("#addmoresize_" + nextindex).append("<section id='steps-uid-0' role='tabpanel' aria-labelledby='steps-uid-0-h-0' class='body current' aria-hidden='false'>"+AddOnCate+"</section>");
        changesize();
        $(".select2").select2();

      }
    });
});
</script>
<script type="text/javascript">
  $(document).on("click", ".addmoreCategory", function($this) {
    var multi_option_addons = <?php echo json_encode($multi_option_addons); ?>;
    var div_id    = $(this).closest('ul.list-group').find("li.list-group-item:last").attr("id");
    var split_id  = div_id.split("_");
    var nextindex = Number(split_id[2]) + 1;
    var addmorelastid = $(this).attr("id");
    var addmoresplit_id = addmorelastid.split("_");
    var totalindex = Number(addmoresplit_id[1]);

    //Addon Category List 
    $.ajax({
      type: "POST",
      url: sites_url + "/merchant/loadAddonCategoryList",
      success: function(data) {
        var opts = $.parseJSON(data);
        $.each(opts, function(i, mt_subcategory) {
         $("#fooditem_addons_"+totalindex+'_'+nextindex).append('<option value="'+mt_subcategory.subcat_id+'">'+mt_subcategory.subcategory_name+'</option>');
       });
      },
      error: function(data) {
        busy(false);
      }
    });

      //Addon Category List 
      $.ajax({
        type: "POST",
        url: sites_url + "/merchant/loadFoodItemList",
        success: function(data) {
          var opts = $.parseJSON(data);
          $.each(opts, function(i, mt_item) {
            $("#addon_fooditem_name_"+totalindex+"_"+nextindex+"_0").append('<option value="'+mt_item.item_id+'">'+mt_item.item_name+'</option>');
          });
        },
        error: function(data) {
          busy(false);
        }
      });

      var AddOnCate ='';
      AddOnCate += '<button class="btn-sm btn btn-danger m-2 removeCategory" type="button" id="removeCategory_'+totalindex+'_'+nextindex+'"><i class="fa fa-trash"></i> Remove Category</button>';
      AddOnCate += '<div class="table-responsive">';
      AddOnCate += '<table class="table table-bordered">';
      AddOnCate += '<thead><tr><th>AddOn</th>';
      AddOnCate += '<th>Multiple</th>';
      AddOnCate += '<th>Qty</th>';
      AddOnCate += '<th>Is Required ?</th>';
      AddOnCate += '</tr></thead>';
      AddOnCate += '<tbody>';
      AddOnCate += '<tr>';
      AddOnCate += '<td>';
      AddOnCate += '<select name="fooditem_addons[]" id="fooditem_addons_'+totalindex+'_'+nextindex+'" onchange="changesize()" class="select2" style="width:100%">';
      AddOnCate += '<option value="-1">Select AddOn</option>';
      AddOnCate += '</select>';
      AddOnCate += '</td>';
      AddOnCate += '<td>';
      AddOnCate += '<select id="multi_option_addons_'+totalindex+'_'+nextindex+'" name="multi_option_addons[]" onchange="multi_option()" style="width:100%">';
      $.each(multi_option_addons, function (multi_option_addons_id, multi_option_addons_value) {
        AddOnCate += '<option value="'+multi_option_addons_id+'">'+multi_option_addons_value+'</option>';
      });
      AddOnCate += '</select>';
      AddOnCate += '</td>';

      AddOnCate += '<td><input type="text" class="demon" id="multi_option_value_addon_'+totalindex+'_'+nextindex+'" name="multi_option_value_addon[]" onkeypress="all_qty_validation(this.value,event)" style="display:none"></td>';

      AddOnCate += '<td>';
      AddOnCate += '<input class="filled-in chk-col-deep-orange addon_is_required" value="" type="checkbox" name="addon_is_required" id="addon_is_required_'+totalindex+'_'+nextindex+'">';
      AddOnCate += '<label for="addon_is_required_'+totalindex+'_'+nextindex+'" id="addon_is_required_label_'+totalindex+'_'+nextindex+'">Required</label>';
      AddOnCate += '</td>';

      AddOnCate += '</tr>';
      AddOnCate += '<tr class="m-0 p-0">';
      AddOnCate += '<td colspan="5" class="m-0 p-0">';
      AddOnCate += '<ul class="country-state m-0 p-0">';
      AddOnCate += '<li class="m-0">';
      AddOnCate += '<div class="nav-accordion" role="tablist">';
      AddOnCate += '<div class="card-outline-info">';

      AddOnCate += '<div class="card-header">';
      AddOnCate += '<div class="row"><div class="col-md-3"><h6 class="text-white">Food Item</h6></div>';
      AddOnCate += '<div class="col-md-3"><h6 class="text-white">Food Price</h6></div>';
      AddOnCate += '<div class="col-md-3"><h6 class="text-white">Food Qty</h6></div>';
      AddOnCate += '<div class="col-md-3"><h6 class="text-white">Action</h6></div></div>';
      AddOnCate += '</div>';

      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</li>';
      AddOnCate += '<li class="m-1 p-0 parent" id="parent_'+totalindex+'_'+nextindex+'_0">';
      AddOnCate += '<div class="row m-0 p-0">';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<select id="addon_fooditem_name_'+totalindex+'_'+nextindex+'_0" class="select2 fooditem" style="width:100%">';
      AddOnCate += '<option value="-1">Select FoodItem</option>';
      AddOnCate += '</select>';
      AddOnCate += '</div>';

      AddOnCate += '<div class="col-md-3"><input type="text" id="addon_fooditem_price_'+totalindex+'_'+nextindex+'_0" class="priceregcls fooditemprice" placeholder="Food Price" onkeypress="all_price_validation(this.value,event)"></div>';
      AddOnCate += '<div class="col-md-3"><input type="text" id="addon_fooditem_dishqty_'+totalindex+'_'+nextindex+'_0" class="fooditemqty" placeholder="Food Qty" onkeypress="all_qty_validation(this.value,event)"></div>';

      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_'+totalindex+'_'+nextindex+'_0" id="addFoodItem_'+totalindex+'_'+nextindex+'_0" type="button"><i class="fa fa-plus"></i> </button>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</li>';
      AddOnCate += '</td>';
      AddOnCate += '</tr>';
      AddOnCate += '</tbody>';
      AddOnCate += '</table>';
      AddOnCate += '</div>';

      $(this).closest('ul.list-group').find("li.list-group-item:last").after("<li class='list-group-item category' id='addmoreCategory_"+totalindex+"_"+nextindex+"' data-id="+ nextindex +">"+AddOnCate+"</li>");
      changesize();
      $(".select2").select2();

    });
  </script>
  <script type="text/javascript">
    $(document).on("click", ".addFoodItem", function($this){
    //var fooditem_list      = <?php echo json_encode($fooditem_list); ?>;
    //var btn = 0;
    var li_row       = $(this).closest("li.parent");
    var total_length = $(this).closest('ul.country-state').find("li.parent").length;
    var div_id     = $(this).closest('ul.country-state').find("li.parent:last").attr("id");
    var split_id   = div_id.split("_");
    var totalindex  = Number(split_id[1]);
    var categoryindex  = Number(split_id[2]);
    var nextindex  = Number(split_id[3]) + 1;
    
    //Addon Category List 
    $.ajax({
      type: "POST",
      url: sites_url + "/merchant/loadFoodItemList",
      success: function(data) {
        var opts = $.parseJSON(data);
        $.each(opts, function(i, mt_item) {
          $("#addon_fooditem_name_"+totalindex+'_'+categoryindex+'_'+nextindex).append('<option value="'+mt_item.item_id+'">'+mt_item.item_name+'</option>');
        });
      },
      error: function(data) {
        busy(false);
      }
    });

    var AddOnCate  = '';
    AddOnCate += '<div class="row m-0 p-0">';
    AddOnCate += '<div class="col-md-3">';
    AddOnCate += '<select name="addon_fooditem_name[]" id="addon_fooditem_name_'+totalindex+'_'+categoryindex+'_'+nextindex+'" class="select2 fooditem" style="width:100%">';
    AddOnCate += '<option value="-1" selected>Select FoodItem</option>';
    AddOnCate += '</select>';
    AddOnCate += '</div>';
    AddOnCate += '<div class="col-md-3">';
    AddOnCate += '<input type="text" class="priceregcls fooditemprice" id="addon_fooditem_price_'+totalindex+'_'+categoryindex+'_'+nextindex+'" placeholder="Food Price" onkeypress="all_price_validation(this.value,event)">';
    AddOnCate += '</div>';
    AddOnCate += '<div class="col-md-3">';
    AddOnCate += '<input type="text" class="fooditemqty" id="addon_fooditem_dishqty_'+totalindex+'_'+categoryindex+'_'+nextindex+'" placeholder="Food Qty" onkeypress="all_qty_validation(this.value,event)">';
    AddOnCate += '</div>';
    AddOnCate += '<div class="col-md-3">';
    AddOnCate += '<button class="btn-sm btn btn-danger removeFoodItem" data-id="parent_'+totalindex+'_'+categoryindex+'_'+nextindex+'" id="addFoodItem_'+totalindex+'_'+categoryindex+'_'+nextindex+'" type="button"><i class="fa fa-trash"></i> </button>';
    AddOnCate += '</div>';
    AddOnCate += '</div>';

    $(this).closest('ul.country-state').find("li.parent:last").after("<li class='m-1 p-0 parent' id='parent_"+totalindex+'_'+categoryindex+'_'+nextindex+"'>"+AddOnCate+"</li>");
    changesize();
    $(".select2").select2();

  });
</script>
<script type="text/javascript">
  function changesize()
  {
    var sizelength  = $("li.addmoresize").length;

    for(i = 0; i < Number(sizelength); i++)
    {
      var foodsize       = $("#addmoresize_"+i).find("select.foodsize").val();
      var categorylength = $("#addmoresize_"+i).find("li.category").length;

      for(var j=0; j<Number(categorylength); j++)
      {
        var fooditemlength = $("#addmoresize_"+i).find("#addmoreCategory_"+i+"_"+j).find("li.parent").length;

        for(var k=0; k < Number(fooditemlength); k++){
          var fooditem_addons = $("#addmoresize_"+i).find("#fooditem_addons_"+i+"_"+j);
          var category_val    = $(fooditem_addons).val();

          addon_fooditem_name    = 'addon_fooditem_name['+foodsize+']['+category_val+']['+k+'][item_id]';
          addon_fooditem_price   = 'addon_fooditem_name['+foodsize+']['+category_val+']['+k+'][price]';
          addon_fooditem_dishqty = 'addon_fooditem_name['+foodsize+']['+category_val+']['+k+'][qty]';

          var parent = $("#addmoresize_"+i).find("li#addmoreCategory_"+i+"_"+j);
          parent.find("#addon_fooditem_name_"+i+'_'+j+'_'+k).attr('name',addon_fooditem_name);
          parent.find("#addon_fooditem_price_"+i+'_'+j+'_'+k).attr('name',addon_fooditem_price);
          parent.find("#addon_fooditem_dishqty_"+i+'_'+j+'_'+k).attr('name',addon_fooditem_dishqty);
        }

        var category_find = 'fooditem_addons['+foodsize+'][]';
        var multi_option  = 'multi_option_addons['+foodsize+']['+category_val+'][]';
        var multi_qty     = 'multi_option_value_addon['+foodsize+']['+category_val+'][]';
        var required      = 'addon_is_required['+foodsize+']['+category_val+'][]';

        $("#addmoresize_"+i).find("#fooditem_addons_"+i+"_"+j).attr('name',category_find);
        $("#addmoresize_"+i).find("#multi_option_addons_"+i+"_"+j).attr('name',multi_option);
        $("#addmoresize_"+i).find("#multi_option_value_addon_"+i+"_"+j).attr('name',multi_qty);

        $("#addmoresize_"+i).find("#addon_is_required_"+i+"_"+j).attr('name',required);
      }
    }
  }
</script>
<script type="text/javascript">
  //Remove remove Size
  $(document).on("click", ".removeSize", function(){
    var id          = this.id;
    var split_id    = id.split("_");
    var deleteindex = Number(split_id[1]);
    $(this).closest('ul.list-group').find("#addmoresize_" + deleteindex).remove();

    var fooditem_size= $("select[name*='fooditem_size']");

    for(var p=deleteindex;p<=fooditem_size.length;p++)
    {
      var r=p-1;
      $('#remove_'+p).attr('id', 'remove_'+r);

      $('#addmoresize_'+p).attr('data-id', r);
      $('#addmoresize_'+p).attr('id', 'addmoresize_'+r);

      $('#addmoreCategory_'+p+'_0').attr('data-id', r);
      $('#addmoreCategory_'+p+'_0').attr('id', 'addmoreCategory_'+r+'_0');

      $('#fooditem_addons_'+p+'_0').attr('id', 'fooditem_addons_'+r+'_0');
      $('#multi_option_addons_'+p+'_0').attr('id', 'multi_option_addons_'+r+'_0');
      $('#multi_option_value_addon_'+p+'_0').attr('id', 'multi_option_value_addon_'+r+'_0');
      $('#addon_is_required_'+p+'_0').attr('id', 'addon_is_required_'+r+'_0');
      $('#addon_is_required_label_'+p+'_0').attr('for', 'addon_is_required_'+r+'_0');
      $('#addon_is_required_label_'+p+'_0').attr('id', 'addon_is_required_label_'+r+'_0');
      
      $('#parent_'+p+'_0_0').attr('id', 'parent_'+r+'_0_0');
      $('#addFoodItem_'+p+'_0_0').attr('data-id', 'parent_'+r+'_0_0');
      $('#addFoodItem_'+p+'_0_0').attr('id', 'addFoodItem_'+r+'_0_0');
      
      $('#addon_fooditem_name_'+p+'_0_0').attr('id', 'addon_fooditem_name_'+r+'_0_0');
      $('#addon_fooditem_price_'+p+'_0_0').attr('id', 'addon_fooditem_price_'+r+'_0_0');
      $('#addon_fooditem_dishqty_'+p+'_0_0').attr('id', 'addon_fooditem_dishqty_'+r+'_0_0');

      $('#fooditem_size_'+p).attr('id','fooditem_size_'+r);
      $('#fooditem_price_'+p).attr('id','fooditem_price_'+r);
      $('#fooditem_dishqty_'+p).attr('id','fooditem_dishqty_'+r);
    }
  });
</script>
<script type="text/javascript">
  //Remove remove Category
  $(document).on("click", ".removeCategory", function(){
    var id          = this.id;
    var split_id    = id.split("_");
    var totalindex = Number(split_id[1]);
    var deleteindex = Number(split_id[2]);
    $(this).closest('ul.list-group').find("li#addmoreCategory_"+totalindex+"_"+deleteindex).remove();
    var parent_length = $("li.parent").length;

    var categorylength = $("#addmoresize_"+totalindex).find("li.category").length;
    for(var j=deleteindex; j<=categorylength; j++)
    {
     var r=j-1;
     $('#removeCategory_'+totalindex+'_'+j).attr('id', 'removeCategory_'+totalindex+'_'+r);

     $('#fooditem_addons_'+totalindex+'_'+j).attr('id', 'fooditem_addons_'+totalindex+'_'+r);
     $('#multi_option_addons_'+totalindex+'_'+j).attr('id', 'multi_option_addons_'+totalindex+'_'+r);
     $('#multi_option_value_addon_'+totalindex+'_'+j).attr('id', 'multi_option_value_addon_'+totalindex+'_'+r);
     $('#addon_is_required_'+totalindex+'_'+j).attr('id', 'addon_is_required_'+totalindex+'_'+r);
     $('#addon_is_required_label_'+totalindex+'_'+j).attr('for', 'addon_is_required_'+totalindex+'_'+r);
     $('#addon_is_required_label_'+totalindex+'_'+j).attr('id', 'addon_is_required_label_'+totalindex+'_'+r);
     
     for(var k=0; k<=parent_length; k++)
     {
       $('#parent_'+totalindex+'_'+j+'_'+k).attr('id', 'parent_'+totalindex+'_'+r+'_'+k);
       $('#addFoodItem_'+totalindex+'_'+j+'_'+k).attr('data-id', 'parent_'+totalindex+'_'+r+'_'+k);
       $('#addFoodItem_'+totalindex+'_'+j+'_'+k).attr('id', 'addFoodItem_'+totalindex+'_'+r+'_'+k);
       $('#addon_fooditem_name_'+totalindex+'_'+j+'_'+k).attr('id', 'addon_fooditem_name_'+totalindex+'_'+r+'_'+k);
       $('#addon_fooditem_price_'+totalindex+'_'+j+'_'+k).attr('id', 'addon_fooditem_price_'+totalindex+'_'+r+'_'+k);
       $('#addon_fooditem_dishqty_'+totalindex+'_'+j+'_'+k).attr('id', 'addon_fooditem_dishqty_'+totalindex+'_'+r+'_'+k);
     }       
     
     $('#addmoreCategory_'+totalindex+'_'+j).attr('data-id', r);
     $('#addmoreCategory_'+totalindex+'_'+j).attr('id', 'addmoreCategory_'+totalindex+'_'+r);
   }
 });
</script>
<script type="text/javascript">
  //Remove remove FoodItem
  $(document).on("click", ".removeFoodItem", function(){
    var remove_id = $(this).attr('id')
    var split_id  = remove_id.split("_");
    var totalindex = Number(split_id[1]);
    var categoryindex = Number(split_id[2]);

    var deleteindex = Number(split_id[3]);
    $(this).closest('ul.country-state').find("#parent_"+totalindex+'_'+categoryindex+'_'+deleteindex).remove();
  });
</script>

<script type="text/javascript">
  $("#dish_size_varient").change(function ()
  {
    var dish_size_varient = this.value;

    if(dish_size_varient=='Regular')
    {
      $('.Net-Quantity').show();
      $("#div_cooking_recipe").show();
      $("#div_kitchen_allocation").show();
    }
    else if(dish_size_varient=='Combo')
    {
      $('input[name*="fooditem_dishqty[]"]').val(0);

      $('.Net-Quantity').hide();
      $("#div_cooking_recipe").hide();
      $("#div_kitchen_allocation").hide();
    }
  });

  $(document).ready(function()
  {
    changesize();

    //$("#multi_option_value_addon_0").hide();

    if($("#dish_size_varient").val()=='Regular')
    {
      $('.Net-Quantity').show();

      $("#div_cooking_recipe").show();
      $("#div_kitchen_allocation").show();
    }
    else if($("#dish_size_varient").val()=='Combo')
    {
      $('input[name*="fooditem_dishqty[]"]').val(0);

      $('.Net-Quantity').hide();
      $("#div_cooking_recipe").hide();
      $("#div_kitchen_allocation").hide();
    }
  });
  
  function multi_option(){
    var sizelength  = $("li.addmoresize").length;
    for(i = 0; i < Number(sizelength); i++){
      var categorylength = $("#addmoresize_"+i).find("li.category").length;
      for(var j=0; j<Number(categorylength); j++){
          var multi_option_addons       = $("#addmoresize_"+i).find("#multi_option_addons_"+i+"_"+j);       //type
          var multi_option_value_addon  = $("#addmoresize_"+i).find("#multi_option_value_addon_"+i+"_"+j);  //Qty
          var multi_option_type    = $(multi_option_addons).val();
          var multi_option_value   = $(multi_option_value_addon).attr('id');
          if(multi_option_type == "custom"){
            $("#"+multi_option_value).show();
          }else {
            $("#"+multi_option_value).val("");
            $("#"+multi_option_value).hide();
          }
        }
      }
    }
  </script>
