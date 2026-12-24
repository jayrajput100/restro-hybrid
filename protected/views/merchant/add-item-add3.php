<?php $merchant_id=Yii::app()->functions->getMerchantID();
 ?>
<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10"> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FoodItem/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FoodItem" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FoodItem/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a> 
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="card">
  <div class="card-body">
    <form id="forms" class="uk-form uk-form-horizontal forms">
      <?php echo CHtml::hiddenField('action', 'FoodItemAdd'); ?> 
      <?php echo CHtml::hiddenField('id', isset($_GET['id']) ? $_GET['id'] : "");?>
      <?php if (!isset($_GET['id'])):?>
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
          $cooking_ref_selected        = isset($data['cooking_ref']) ? (array) json_decode($data['cooking_ref']) : false;
          $multi_option_Selected       = isset($data['multi_option']) ? (array) json_decode($data['multi_option']) : false;
          $multi_option_value_selected = isset($data['multi_option_value']) ? (array) json_decode($data['multi_option_value']) : false;
          $ingredients_selected        = isset($data['optional_ingredients']) ? (array) json_decode($data['optional_ingredients']) : false;
          $two_flavors_position        = isset($data['two_flavors_position']) ? (array) json_decode($data['two_flavors_position']) : false;
          $require_addon               = isset($data['require_addon']) ? (array) json_decode($data['require_addon']) : false;
          $dish_selected               = isset($data['dish']) ? (array) json_decode($data['dish']) : false;
          $non_taxable                 = isset($data['non_taxable']) ? (array) ($data['non_taxable']) : false;
          $cooking_rec                 = isset($data['cooking_rec']) ? (array) json_decode($data['cooking_rec']) : false;
          $servesize_dish              = isset($data['servesize_dish']) ? (array) json_decode($data['servesize_dish']) : false;
          $ingredients                 = isset($data['ingredients']) ? (array) json_decode($data['ingredients']) : false;
        }
      }
      echo CHtml::hiddenField('merchant_tax', $merchant_tax); 
      
      ?>
      <!-- Food Item Name, Food Item ID , Status,Description --->
      <div class="row">
        <div class="col-lg-12">
          <div class="card card-outline-primary">
            <div class="card-header">
              <h4 class="m-b-0 text-white">Food Item Details</h4>
              <?php  $largest_merchant_item_id=Yii::app()->functions->get_largest_merchant_item_id(Yii::app()->functions->getMerchantID())+1; ?>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-3">
                  <label class="control-label"><?php echo Yii::t("default","Dish Type")?></label>
                  <?php echo CHtml::dropDownList('fooditem_dish_type', isset($data['fooditem_dish_type'])?$data['fooditem_dish_type']:"", (array)Yii::app()->functions->food_dish_types(), array('class'=>'form-control', 'data-validation'=>"required"))?>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="control-label"><?php echo Yii::t("default","Food Item Name")?></label>
                    <?php echo CHtml::textField('item_name',
                      isset($data['item_name'])?$data['item_name']:""
                      ,array('class'=>'form-control','data-validation'=>"required"))?> 
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Food Item ID")?></label>
                      <?php echo CHtml::textField('merchant_item_id', isset($data['merchant_item_id'])?$data['merchant_item_id']:$largest_merchant_item_id ,array('class'=>'form-control', 'onkeypress'=>'return onlyNumbers();', 'maxlength'=>'8', 'data-validation'=>"required"))?>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <label class="control-label"><?php echo Yii::t("default","Status")?></label>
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
                          <label for='category_<?php echo $val ?>' > <?php echo clearString($val);?> </label>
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
                        <button type="button" class="btn btn-info"  id="photo" style="height:40px;"><?php echo Yii::t('default',"Browse")?></button>

                        <div class="photo_chart_status" >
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
                            <a href="javascript:rm_preview();" id="<?php print_r("fooditem_photo_".$i);?>" style="border-color: #ff00006e;" class="btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success" onclick="rm_foodGallery(this.id)" ><?php echo t("Remove")?></a>
                            <!-- <a href="javascript:rm_preview();"><?php echo t('Remove image')?></a> -->
                          </div>
                        </div>
                      <?php } else { ?>  
                        <div class="image_preview"></div>
                      <?php } ?>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="control-label"><?php echo Yii::t('default',"Gallery Image")?></label>
                        <button type="button" class="btn btn-info"  id="foodgallery" style="height:40px;"><?php echo Yii::t('default',"Browse")?></button>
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
        <!-- End Images  -->
        <!-- Start Addon & Packages-->
        <?php 
        Yii::app()->functions->data='list';
        $addon_list=(array)Yii::app()->functions->getAddOnList(Yii::app()->functions->getMerchantID()); 
        ?>

        <?php if(is_array($addon_list) && count($addon_list)>=1){?>
          <div class="row">
            <div class="col-lg-12">
              <div class="card card-outline-primary">
                <div class="card-header">
                  <h3 class="uk-h3 text-white"><?php echo Yii::t("default","AddOn")?></h3>
                </div>
                <div class="card-body">
                  <ul class="list-group">
                    <?php foreach ($addon_list as $val){?>
                      <?php $addonid=trim($val['addon_id']);?>
                      <?php   
                      if(!$selected_item_array=getSelectedItemArray($addonid,$multi_option_Selected)){   
                        $selected_item_array[]='one';
                      }   
                      if(!$multi_option_value_array=getSelectedItemArray($addonid,$multi_option_value_selected)){    
                        $multi_option_value_array[]="";
                      }  
                      if(!isset($two_flavors_position)){
                        $two_flavors_position='';
                      }
                      if(!$selected_flavors_pos=getSelectedItemArray($addonid,$two_flavors_position)){   
                        $selected_flavors_pos[]='';
                      }   
                      if(!isset($require_addon)){
                        $require_addon='';
                      }
                      if(!$selected_require_addon=getSelectedItemArray($addonid,$require_addon)){    
                        $selected_require_addon[]='';
                      }     
                      ?>

                      <li class="list-group-item list-group-item-primary">
                        <div class="row">
                          <div class="col-md-2 "><b><?php echo $val['addon_item_name']?></b></div>
                          <div class="col-md-2">
                            <?php echo CHtml::dropDownList("multi_option[$addonid][]",$selected_item_array[0],(array)Yii::app()->functions->multiOptions(),array(
                              'class'=>"multi_option",
                              'data-id'=>$addonid
                            ))?>
                          </div>
                          <div class="col-md-2">
                            <?php $visible=!empty($multi_option_value_array[0])?"visible":"";?>
                            <?php echo CHtml::textField("multi_option_value[$addonid][]",$multi_option_value_array[0],array(
                              'class'=>"numeric_only multi_option_value $visible"
                            ))?>
                          </div>
                          <div class="col-md-2">
                            <?php echo CHtml::dropDownList("two_flavors_position[$addonid][]",$selected_flavors_pos[0],
                              array(''=>"",
                               'left'=>t("left"),
                               'right'=>t("Right")
                             ),
                              array('class'=>'two_flavors_position',
                               'data-id'=>$addonid
                             ))?>
                           </div>
                           <div class="col-md-4">
                            <?php echo CHtml::checkBox("require_addon[$addonid][]",
                              in_array(2,$selected_require_addon)?true:false,
                              array('class'=>"require_addon filled-in chk-col-deep-orange",
                               'value'=>2
                             ))?> 
                             <label for="require_addon_<?php echo $addonid ?>"><?php echo t("Required")."?";?></label>   
                             &nbsp;&nbsp;
                             <?php 
                             echo CHtml::checkBox('check_all',false,
                              array('class' => "check_all filled-in chk-col-deep-orange",
                                'value' => $addonid,
                                'id'    => 'check_all_'.$addonid
                              ));
                              ?>
                              <label for="check_all_<?php echo $addonid ?>"><?php echo t("Check all/uncheck");?></label>
                            </div>
                          </div>
                        </li>
                        <li class="list-group-item">
                          <?php if (is_array($val['item']) && count($val['item'])>=1){?>
                           <ul class="list-icons">
                            <?php foreach ($val['item'] as $item_id => $val_item){?>
                              <?php                  
                              $selected_item_array = getSelectedItemArray($addonid,$addon_item);                        
                              $add_on_price        = (array)Yii::app()->functions->getAddonItem2($item_id);    
                              ?>
                              <div class="col-md-6 m-t-2">
                                <div class="list-group b-0 mail-list">
                                  <?php echo CHtml::checkBox("sub_item_id[$addonid][]", in_array($item_id,(array)$selected_item_array)?true:false, array('value'=>$item_id, 'id'=> 'sub_item_id_'.$addonid.'_'.$item_id, 'class'=>"check_all_".$addonid." filled-in"));?>
                                  <label for='sub_item_id_<?php echo $addonid?>_<?php echo $item_id ?>'>
                                    <?php 
                                    if ($merchant_apply_tax==1){
                                      $price_w_tax=$add_on_price['price']+( $add_on_price['price'] * $merchant_tax );
                                      echo ($val_item)." (".displayPrice(adminCurrencySymbol(),standardPrettyFormat($price_w_tax)).")";
                                    } else {
                                      echo ($val_item) ." (".displayPrice(adminCurrencySymbol(),prettyFormat($add_on_price['price'])).")";
                                    }
                                    ?>
                                  </label>
                                </div>
                              </div>
                            <?php } ?>  
                          </ul>
                        <?php }  else {// end if $val['item']?> 
                        <p> Please add this addon category </p>
                      <?php }  ?>
                    </li>
                  <?php } // end foreach $addon_list?>  
                </ul>
              </div>

            </div>
          </div>
        </div>
      <?php } // if is_array($addon_list) END ?> 
       
      <!-- End Addon & Packages-->
      <?php  ///print_r($data['fooditem_dish_type']);  ?>
      <!-- ---Add Combo-FoodItems--- -->
      <div class="row" id="combo_manager">
        <div class="col-lg-12">
          <div class="card card-outline-primary">
            <div class="card-header">
              <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Combo Dish")?></h4>
            </div>
            <div class="card-body">
              <table class="uk-table min-order-table" style="border:1px solid rgba(0,0,0,.125);">
                <thead class="list-group-item-primary">
                  <tr>
                    <th><?php echo t("FoodItem For Combo")?></th>
                    <th><?php echo t("Combo Serve Qty")?></th> 
                    <th><?php echo t("Action")?></th>
                  </tr>
                </thead>
                <tbody>
                
                  <?php 
                  
                  if (isset($data['combo_dish_json'])):?>
                    <?php $x=0; ?>
                    <?php
                    foreach (json_decode($data['combo_dish_json'],true) as $cmb_key => $cmb_val):?> 
                      <tr class="min-table-row-<?php echo $x;?>">
                        <td class="shipping-col-1">
                          <?php echo CHtml::dropDownList('combofooditem[]',isset($cmb_val['combofooditem'])?($cmb_val['combofooditem']):"",(array)Yii::app()->functions->getfooditemdatabyname($merchant_id),array('class'=>'combofooditemcls form-control','prompt'=>'Select FoodItem'))?>
                        </td>
                        <td class="shipping-col-2">
                          <?php echo CHtml::textField('comboserveqty[]',$cmb_val['comboserveqty'], array('class'=>'comboserveqtycls uk-form-width-medium numeric_only'))?>
                        </td>
                        <td>
                          <?php if ($x!=0):?>
                            <a href="javascript:;" class="combo_remove_dynamic_row" data-id="<?php echo $x?>" ><i class="fa fa-times"></i></a>
                          <?php endif; ?>
                        </td>
                      </tr>
                      <?php $x++;?> 
                    <?php endforeach; ?>
                    <?php else :?>
                      <tr class="min-table-row-0">
                        <td class="shipping-col-1">
                          <?php echo CHtml::dropDownList('combofooditem[]',isset($cmb_val['combofooditem'])?($cmb_val['combofooditem']):"",(array)Yii::app()->functions->getfooditemdatabyname($merchant_id),array('class'=>'combofooditemcls form-control','prompt'=>'Select FoodItem'))?>
                        </td>
                        <td class="shipping-col-2">
                          <?php echo CHtml::textField('comboserveqty[]',$cmb_val['comboserveqty'], array('class'=>'comboserveqtycls uk-form-width-medium numeric_only'))?>
                        </td>
                        <td></td>
                      </tr>
                    <?php endif;  ?>
                  </tbody>
                </table>
                <li class="list-group-item list-group-item-primary">
                  <div class="row">
                    <?php 
                    
                      $comb_price=0;
                      if(is_array($price) && count($price)>=1)
                      {
                        foreach ((array)$price as $key => $value) 
                        {
                          $comb_price = $value;
                        }
                      }
                    ?>
                  
                    <div class="col-md-2"><?php echo Yii::t("default","Combo Price")?></div>
                    <div class="col-md-3"><?php echo CHtml::textField('price_combo',$comb_price, array('class'=>'price_combocls uk-form-width-medium numeric_only')); ?></div>
                  </div>
                </li>
              </div>
              <br>
              <li class="list-group-item list-group-item-primary" style="margin-top:-16px;">
                <a class="combo_add_dynamic_row" href="javascript:;">
                  <i class="fa fa-plus-circle"></i> Add More Food in Combo
                </a>
              </li>
            </div>
          </div>
        </div>
        
        <!-- ---Add Combo-FoodItems--- -->

        <!-- Start of Size and price,Recipe -->
        <div class="row" id="regular_manager">
          <div class="col-lg-12">
            <div class="card card-outline-primary">
              <div class="card-header">
                <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Size & Price & Recipe")?></h4>
              </div>
              <div class="card-body">
                <?php 
                $size_list=(array)Yii::app()->functions->getSizeList(Yii::app()->functions->getMerchantID());      
                $new_size_list=array();
                if(is_array($size_list) && count($size_list)>=1)
                {
                  foreach ($size_list as $size_id=>$size_name) 
                  {
                    $size_info_trans=(array)Yii::app()->functions->getSizeTranslation($size_name,Yii::app()->functions->getMerchantID());
                    $temp=qTranslate($size_name,'size_name',$size_info_trans,'kr_merchant_lang_id');
                    $new_size_list[$size_id]=$temp;
                  } 
                  $size_list=$new_size_list;  
                }?>
                <?php $recipeCooking = (array)Yii::app()->functions->CookingRec(true);?>  
                <?php if (is_array($size_list) && count($size_list)>=1):?>
                <ul class="list-group price_wrap_parent">
                  <li class="list-group-item list-group-item-primary">
                    <div class="row">
                      <?php if ($merchant_apply_tax==1):?>
                        <div class="col-md-2"><?php echo Yii::t("default","Size")?></div>
                        <div class="col-md-2"><?php echo Yii::t("default","Price")?></div>
                        <div class="col-md-2"><?php echo Yii::t("default","Price With Tax")?></div>
                        <div class="col-md-2">&nbsp;</div>
                        <?php else :?> 
                          <div class="col-md-3"><?php echo Yii::t("default","Size")?></div>
                          <div class="col-md-3"><?php echo Yii::t("default","Price")?></div>
                          <div class="col-md-3"><?php echo Yii::t("default","Cooking recipe")?></div>
                        <?php endif;?>
                      </div>
                  </li>
                    <?php 
                    $spr = array();
                    $ing = array();
                    if(is_array($size_list) && count($size_list)>=1){
                      ksort($size_list);
                      foreach ((array)$size_list as $key => $value) {
                        if($value){
                          $spr[$key]['size'] = $value;
                        }
                      }
                    }
                    if(is_array($price) && count($price)>=1){
                      ksort($price);
                      foreach ((array)$price as $key => $value) {
                        if($value){
                          $spr[$key]['price'] = $value;
                        }
                      }
                    }
                    if(is_array($ingredients) && count($ingredients)>=1){
                      ksort($ingredients);
                      foreach((array)$ingredients as $k => $v) {
                        if($v){
                          foreach($v as $k1 => $v1) {
                            $ing[$k][$k1]['ingredients_id']   = $v1;
                            $ing[$k][$k1]['ingredients_name'] = (array)Yii::app()->functions->ingredients_name($v1);
                          }
                        }
                      }
                    }
                    if(is_array($cooking_rec) && count($cooking_rec)>=1){
                      ksort($cooking_rec);
                      foreach((array)$cooking_rec as $key => $value) {
                        if($value){
                          $spr[$key]['recipe']      = $value;
                          $spr[$key]['ingredients'] = $ing[$value];
                        }
                      }
                    }
                    ?>
                    <?php if(is_array($price) && count($price)>=1):?>
                    <?php $x=1;?>
                    <?php foreach((array)$spr as $price_key=>$val_price){?>
                      <?php if($val_price['recipe']){?>
                        <li class="list-group-item price_wrap_<?php echo $x; ?>" id="<?php echo $x; ?>">
                          <?php if ($merchant_apply_tax==1):?>
                            <div class="row">
                              <div class="col-md-3">
                                <?php echo CHtml::dropDownList('size[]',$price_key,$size_list,array('class'=>"uk-form-width-medium"))?>
                              </div>
                              <div class="col-md-3">
                                <?php echo CHtml::textField('price[]',$val_price['price'], array('class'=>'priceregcls uk-form-width-medium numeric_only food_price'))?>
                              </div>
                              <div class="col-md-3">
                                <span class="price_with_tax">
                                  <?php echo standardPrettyFormat($val_price+($val_price*$merchant_tax))?>
                                </span>
                              </div>
                              <div class="col-md-3">
                                <a href="javascript:;" class="removeprice"><i class="fa fa-minus-square"></i></a>
                              </div>
                            </div>
                            <?php else:?>
                              <div class="row">
                                <div class="col-md-3">
                                  <?php echo CHtml::dropDownList('size[]',$price_key,$size_list,array('class'=>"uk-form-width-medium"))?>
                                </div>
                                <div class="col-md-3">
                                  <?php echo CHtml::textField('price[]',$val_price['price'], array('class'=>'priceregcls uk-form-width-medium numeric_only'))?>
                                </div>
                                <div class="col-md-3">
                                  <?php echo CHtml::dropDownList('cooking_rec[]',$val_price['recipe'],$recipeCooking, array('class'=>'cookrecregcls uk-form-width-medium cooking_rec','prompt'=>'Select Recipee'))?>
                                </div>
                                <div class="col-md-3">
                                  <a href="javascript:;" class="removeprice"><i class="fa fa-minus-square"></i></a>
                                </div>
                              </div>
                            <?php endif;?> 
                            <div class="row_price_wrap_<?php echo $x;?> m-t-5">
                              <div class="row">
                                <?php foreach ((array)$val_price['ingredients'] as $key_k => $value_v) { ?>
                                  <div class="col-md-2">
                                    <input type="checkbox" class="filled-in chk-col-black" name="ingredients[<?php print_r($val_price['recipe'])?>][]" id="<?php print_r($val_price['recipe'].'|'.$value_v['ingredients_id'])?>" value="<?php print_r($value_v['ingredients_id'])?>" checked="">
                                    <label for="<?php print_r($val_price['recipe'].'|'.$value_v['ingredients_id'])?>"><?php print_r($value_v['ingredients_name'][0])?></label>
                                  </div>
                                <?php } ?>
                              </div>
                            </div>
                          </li> 
                        <?php } ?>
                        <?php $x++;?> 
                      <?php } ?>
                      <?php else :?>
                        <li class="list-group-item price_wrap_1" id="1">
                          <div class="row">
                            <?php if ($merchant_apply_tax==1):?>
                              <div class="col-md-3">
                                <?php echo CHtml::dropDownList('size[]','',$size_list,array('class'=>"uk-form-width-medium"))?>
                              </div>
                              <div class="col-md-3">
                                <?php echo CHtml::textField('price[]','', array('class'=>'priceregcls uk-form-width-medium numeric_only food_price'))?>
                              </div>
                              <div class="col-md-3">
                                <span class="price_with_tax">&nbsp;</span>
                              </div>
                              <div class="col-md-3">
                                <!--<a href="javascript:;" class="removeprice"><i class="fa fa-minus-square"></i></a>-->
                              </div>
                              <?php else : ?>
                                <div class="col-md-3">
                                  <?php echo CHtml::dropDownList('size[]','',$size_list,array('class'=>"uk-form-width-medium"))?>
                                </div>
                                <div class="col-md-3">
                                  <?php echo CHtml::textField('price[]','', array('class'=>'priceregcls uk-form-width-medium numeric_only'))?>
                                </div>
                                <div class="col-md-3">
                                  <?php echo CHtml::dropDownList('cooking_rec[]','',$recipeCooking, array('class'=>'cookrecregcls uk-form-width-medium cooking_rec','prompt'=>'Select Recipee'))?>
                                </div>
                                <div class="col-md-3">
                                  <!--<a href="javascript:;" class="removeprice"><i class="fa fa-minus-square"></i></a>-->
                                </div>
                              <?php endif; ?>
                            </div>
                            <div class="row_<?php echo "price_wrap_1";?> m-t-5">
                            </div>
                          </li>
                        <?php endif;?>
                        <li class="list-group-item list-group-item-primary">
                          <a href="javascript:;" class="addnewprice"><i class="fa fa-plus-circle"></i></a>
                        </li>     
                      </ul>
                      <?php else :?>
                        <p class="uk-text-danger"><?php echo Yii::t("default","Please add different size in order to add price.")?></p>
                      <?php endif;?>
                      <div class="row">
                        <div class="col-md-12">
                          <label class="control-label"><?php echo Yii::t("default","Discount (numeric value)")?></label>
                          <?php echo CHtml::textField('discount',
                            isset($data['discount'])?$data['discount']:""
                            ,array(
                              'class'=>'form-control numeric_only'  
                            )) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
</div>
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
                  <?php endif;?>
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
                    <?php endforeach; ?>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endif;?>
      <!-- End Dish --> 

      <!-- Start Tax --> 
      <div class="row">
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
                    echo CHtml::checkBox('non_taxable',$non_taxable[0]==2?true:false,array('class'=>"filled-in",'value'=>2))?>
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
      <div class="row">
        <div class="col-lg-12">
          <div class="card card-outline-primary">
            <div class="card-header">
              <h4 class="m-b-0 text-white"><?php echo t("Kitchen Allocation"); ?> </h4>
            </div>
            <div class="card-body">
              <div class="col-md-12">
                <div class="form-group">
                  <?php echo CHtml::dropDownList('kitchen_master_id',isset($kitchen_allocation_id)?($kitchen_allocation_id):"",(array)Yii::app()->functions->getKitchenAllocationName($merchant_id),array('class'=>'form-control','data-validation'=>"required",'prompt'=>'Select Kitchen Allocation'))?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End KitchenAllocation -->

      <!-- Start Points earned -->
      <?php if (FunctionsV3::hasModuleAddon("pointsprogram")):?>
              <!--<div class="form-group">
                <label class="control-label uk-h3"><?php echo t("Points earned")?></label>
                <div class="clear"></div>
                <ul class="uk-list uk-list-striped">
                  <li>
                    <?php 
                    if(!isset($data['points_earned'])){
                     $data['points_earned']='';
                   }
                   echo CHtml::textField('points_earned',$data['points_earned']>0?$data['points_earned']:'',array('class'=>"numeric_only form-control"))
                   ?>
                 </li>
                 <li>
                  <?php 
                  if(!isset($data['points_disabled']))
                  {
                    $data['points_disabled']='';
                  }
                  echo CHtml::checkBox('points_disabled',$data['points_disabled']==2?true:false,array('class'=>"filled-in",'value'=>2))
                  ?>
                  <?php echo t("Disabled Points on this item")?> 
                </li>
              </ul>
            </div>-->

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
                       
                        <?php 
                        if(!isset($data['points_earned'])){
                         $data['points_earned']='';
                       }
                       echo CHtml::textField('points_earned',$data['points_earned']>0?$data['points_earned']:'',array('class'=>"numeric_only form-control"))
                       
                       ?>
                     </div>

                     <?php 
                     if(!isset($data['points_disabled']))
                     {
                      $data['points_disabled']='';
                    } ?>
                    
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
                    if(!isset($data['packaging_fee'])){
                     $data['packaging_fee']=0;
                   }
                   
                   echo CHtml::textField('packaging_fee',
                    $data['packaging_fee']>0?normalPrettyPrice($data['packaging_fee']):''
                    ,array(
                      'placeholder'=>t("Packaging fee"),
                      'class'=>"numeric_only form-control"
                    ));
                    ?>
                  </div>

                  <?php 
                  if(!isset($data['packaging_incremental'])){
                    $data['packaging_incremental']=0;
                  }
                  echo CHtml::checkBox('packaging_incremental',
                    $data['packaging_incremental']==1?true:false
                    ,array(
                     'class'=>"filled-in",
                     'value'=>1
                   )); ?>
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
      if($("#fooditem_dish_type").find(":selected").val() == 'Combo')
      {
        $("#combo_manager").show();
        $("#regular_manager").hide();
        
        $(".combofooditemcls").attr('required',true);
        $(".comboserveqtycls").attr('required',true);
        $(".price_combocls").attr('required',true);

        $(".cookrecregcls").removeAttr('required');
        $(".priceregcls").removeAttr('required');
      }
      else if($("#fooditem_dish_type").find(":selected").val() == 'Regular')
      {
        $("#combo_manager").hide();
        $("#regular_manager").show();

        $(".combofooditemcls").removeAttr('required');
        $(".comboserveqtycls").removeAttr('required');
        $(".price_combocls").removeAttr('required');

        $(".cookrecregcls").attr('required',true);
        $(".priceregcls").attr('required',true);
      }
    });

    $(document).ready(function()
    {
      $('#fooditem_dish_type').on('change', function() 
      {
        if (this.value == 'Combo')
        {
          $("#combo_manager").show();
          $("#regular_manager").hide();

          $(".combofooditemcls").attr('required',true);
          $(".comboserveqtycls").attr('required',true);
          $(".price_combocls").attr('required',true);

          $(".cookrecregcls").removeAttr('required');
          $(".priceregcls").removeAttr('required');
        }
        else if (this.value == 'Regular')
        {
          $("#combo_manager").hide();
          $("#regular_manager").show();
          
          $(".combofooditemcls").removeAttr('required');
          $(".comboserveqtycls").removeAttr('required');
          $(".price_combocls").removeAttr('required');

          $(".cookrecregcls").attr('required',true);
          $(".priceregcls").attr('required',true);
        }
      });
    });

    $(document).on('change','.cooking_rec',function(){
      var sel       = !!$(this).val();
      var className = ($(this).closest('li').attr('class'));
      var res = className.split('_');
      var id = res[2];
      var recipe    =  this;
      var selectedText  = recipe.options[recipe.selectedIndex].innerHTML;
      var selectedValue = recipe.value;
   
    $.ajax({ 
      type: "POST",
      url: sites_url+"/merchant/LoadIngridentsFromReceipee",
      data: {rec_id:selectedValue},
      dataType: 'json',
      success: function(data){
       
        $(".row_price_wrap_"+id).empty();
          if(data==2)
          {
            uk_msg_warning("Not found Recipe optional Ingredients");
          }
          else if(data==3)
          {
            uk_msg_warning('Not found recipe');
          }
          else 
          {
            var html='';
            html+='<div class="row">';
            $.each(data,function(k,v){  
            if(v.required==1){
                html +='<div class="col-md-2">';
                html +='<input type="checkbox" class="filled-in chk-col-black" name="ingredients['+selectedValue+'][]" id="'+v.ingredients_id+'|'+selectedValue+'" value="'+v.ingredients_id+'" checked >';
                html +='<label for="'+v.ingredients_id+'|'+selectedValue+'">'+v.ingredients+'</label>';
                html +='</div>';
              }
              else{
                html +='<div class="col-md-2">';
                html +='<input type="checkbox" class="filled-in chk-col-black" name="ingredients['+selectedValue+'][]" id="'+v.ingredients_id+'|'+selectedValue+'" value="'+v.ingredients_id+'" checked >';
                html +='<label for="'+v.ingredients_id+'|'+selectedValue+'">'+v.ingredients+'</label>';
                html +='</div>';
              }  
            });
            html+='</div>';
           $(".row_price_wrap_"+id).append(html);
          }
      },
      error:function(data){
        alert("error");       
      }
    });
  });
  //Food-Item Page
 
  document.getElementById('discount').onkeypress = function (e)
  {
    var str=document.getElementById('discount').value;
    //for numeric and dot value only
    if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46)){
      e.preventDefault();      
      return false;
    }
    // for first character dot not allowed
    if ((str.length==0) && (e.keyCode==46)){ 
      e.preventDefault();      
      return false;
    }
    //for only single dot allowed in string
    if (e.keyCode === 46 && str.split('.').length > 1) {
      e.preventDefault();
      return false;
    }
  }
</script>
