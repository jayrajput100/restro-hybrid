<?php $merchant_id=Yii::app()->functions->getMerchantID();?>
<?php 
// $getkitchendata=(array)Yii::app()->functions->getKitchenAllocationName($merchant_id);
// echo "<pre>";
// print_r($getkitchendata);
?>
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/skins/all.css" rel="stylesheet">
<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10"> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/AddOnItem/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/AddOnItem" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/AddOnItem/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a> 
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','addOnItemNew')?> 
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/AddOnItem/Do/Add")?>
          <?php endif;?>
          <?php 
          if (isset($_GET['id']))
          {
            if (!$data=Yii::app()->functions->getAddonItem2($_GET['id']))
            {
              echo "<div class=\"uk-alert uk-alert-danger\">".
              Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
              return ;
            } 
          }
          Yii::app()->functions->data='list';
          $subcat       = Yii::app()->functions->getSubcategory();
          $selected_cat = isset($data['category'])?json_decode($data['category']):false;
          echo CHtml::hiddenField('merchant_tax',$merchant_tax);
          $recipeSelected     = isset($data['cooking_rec'])?json_decode($data['cooking_rec']):"";
          $recipeIng          = Yii::app()->functions->getRecipeIngredients($recipeSelected[0]);
          $recipeIngSelected  = isset($data['ingredients'])?json_decode($data['ingredients']):"";
          $ing1 = array();
          if(is_array($recipeIngSelected) && count($recipeIngSelected)>=1)
          {
            foreach ($recipeIngSelected as $key => $value) 
            {
              $ingdata= explode("|",$value);
              $ing1[$key]['ingredientId']  =  $ingdata[0];
              $ing1[$key]['ingredientName'] = $ingdata[1];
            }
          }
          else
          {
            $ing1 = 'Optional ingredients not add';
          }
          ?>
          <ul class="list-group container">
            <li class="list-group-item list-group-item-primary d-flex justify-content-between align-items-center addmoresize" id='addmoresize_0'>
              <section id="steps-uid-0" role="tabpanel" aria-labelledby="steps-uid-0-h-0" class="body current" aria-hidden="false">
                <div class="row">
                  <div class="col-md-3">
                    <div class="form-group">
                      <select class="form-control">
                        <option>Select Size</option>
                        <option>12</option>
                        <option>12</option>
                        <option>12</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <input type="text" class="form-control" id="lastName1" name="lname" placeholder="Price"> 
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <input type="text" class="form-control" id="lastName1" name="lname" placeholder="Net.Qty"> 
                    </div>
                  </div>
                  <div class="col-md-3">
                    <span id='addmoresize'><button class="btn btn-success" type="button"><i class="fa fa-plus"></i> Add more size</button></span>
                  </div>
                </div>
                <div class="row">
                  <ul class="list-group">
                    <li class="list-group-item" id="addmoreCategory_0" data-id="0">
                     <button class="btn-sm btn btn-success m-2 addmoreCategory" type="button" data-id="addmoreCategory_0" id="addmoreCategory_0"><i class="fa fa-plus"></i> Add more Category</button>
                     <div class="table-responsive">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th>AddOn</th>
                            <th>Multiple</th>
                            <th>Qty</th>
                            <th>Is Required ?</th>
                            <th>Check/UnCheck</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>
                              <select class="form-control" id="fooditem_addons_0" name="fooditem_addons[]">
                                <option>Select Category</option>
                                <option value="20">Starter</option>
                                <option value="21">Snack</option>
                                <option value="22">Sabji</option>
                                <option value="23">Bread</option>
                                <option value="26">Curry</option>
                                <option value="27">Rice / Roti</option>
                                <option value="1">Soft Drinks</option>
                                <option value="2">Hot Drinks</option>
                              </select>
                            </td>
                            <td>
                              <select class="form-control" id="multi_option_addons_0" name="multi_option_addons[]">
                                <option value="one">Can Select Only One</option>
                                <option value="multiple">Can Select Multiple</option>
                                <option value="custom">Custom</option>
                              </select>
                            </td>
                            <td><input type="text" class="form-control" id="lastName1" name="lname"></td>
                            <td>
                              <input class="filled-in chk-col-deep-orange" value="" id="Required" type="checkbox" name="">
                              <label for="Required">Required</label>
                            </td>
                            <td>
                              <input class="filled-in chk-col-deep-orange" value="" id="check-uncheck" type="checkbox" name="">
                              <label for="check-uncheck">Check/Uncheck</label>
                            </td>
                          </tr>
                          <tr class="m-0 p-0">
                            <td colspan="5" class="m-0 p-0">
                              <ul class="country-state m-0 p-0">
                                <li class="m-0">
                                  <div class="nav-accordion" role="tablist">
                                    <div class="card card-outline-info">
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
                                <li class="m-1 p-0 parent" id="parent_0">
                                  <div class="row m-0 p-0">
                                    <div class="col-md-3">
                                      <input type="text" class="form-control" id="lastName1" name="lname" placeholder="Item">
                                    </div>
                                    <div class="col-md-3">
                                      <input type="text" class="form-control" id="lastName1" name="lname" placeholder="Price">
                                    </div>
                                    <div class="col-md-3">
                                      <input type="text" class="form-control" id="lastName1" name="lname" placeholder="Qty">
                                    </div>
                                    <div class="col-md-3">
                                      <button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_0" id="addFoodItem_0" type="button"><i class="fa fa-plus"></i> </button>
                                    </div>
                                  </div>
                                </li>
                              </ul>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </li>
                </ul>
              </div>
            </section>
          </li>
        </ul>
        <div class="row">
          <div class="col-md-6">
            <?php if ( Yii::app()->functions->multipleField()==2):?>
            <?php Widgets::multipleFields(array('AddOn Item','Description'),array('sub_item_name','item_description'),isset($data)?$data:'',array(true,false)); ?>
            <div class="spacer"></div>
            <?php else :?>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","AddOn Item")?></label>
                <?php echo CHtml::textField('sub_item_name',isset($data['sub_item_name'])?$data['sub_item_name']:"",
                array('class'=>'form-control','data-validation'=>"required"))?> 
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Price")?></label>
                <?php echo CHtml::textField('price',isset($data['price'])?$data['price']:"",
                array('class'=>"form-control numeric_only addon_price")) ?> 
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Description")?></label>
                <?php echo CHtml::textField('item_description',isset($data['item_description'])?$data['item_description']:"",
                array('class'=>'form-control'))?> 
              </div>
            <?php endif;?>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Status")?></label>
              <?php echo CHtml::dropDownList('status',isset($data['status'])?$data['status']:"",
              (array)statusList(),array('class'=>'form-control','data-validation'=>"required"))?> 
            </div>
            <div class="form-group">
              <h4 class="card-title"><?php echo Yii::t("default","AddOn Category")?></h4>
              <div class="clear"></div>
              <?php if (is_array($subcat) && count($subcat)>=1):?>
              <ul class="list-group">
                <?php foreach ($subcat as $key=>$val):?>
                  <li class="list-group-item"> 
                    <?php echo CHtml::checkBox('category[]',
                      in_array($key,(array)$selected_cat)?true:false,
                      array(
                        'value'=>$key, 
                        'id'=>"category_".$key,
                        'data-validation'=>"checkbox_group",
                        'data-validation-qty'=>'min1',
                        'class'=>'filled-in'))?>
                        <label for="category_<?php print_r($key)?>"><?php echo $val;?> </label>
                      </li>
                    <?php endforeach;?>
                  </ul>
                <?php endif;?>
              </div>
              <?php if ($merchant_apply_tax==1):?>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Total Price with tax")?></label>
                  <span class="total_addon_with_tax">
                    <?php 
                    if(isset($data['price'])){
                      $total_price=$data['price']+($data['price']*$merchant_tax);
                      echo standardPrettyFormat($total_price);
                    }
                    ?>
                  </span> 
                </div>
              <?php endif;?>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Taxable")?></label>
                <div class="form-group m-t-10 m-l-5"> 
                  <?php 
                  if(!isset($data['non_taxable']))
                  {
                    $data['non_taxable']='';
                  }
                  echo CHtml::checkBox('non_taxable',$data['non_taxable']==2?true:false, array('class'=>"filled-in ",'value'=>2))
                  ?>
                  <label for="non_taxable"><?php echo Yii::t("default","Non Taxable")?></label>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="control-label"><?php echo t("Featured Image")?></label>
                <a href="javascript:;" id="sau_merchant_upload_file" 
                class="button btn btn-info waves-effect waves-light" data-progress="sau_merchant_progress" data-preview="image_preview" data-field="photo"> <?php echo t("Browse")?> </a> 
              </div>
              <div class="sau_merchant_progress"></div>
              <div class="image_preview">
                <?php 
                $image=isset($data['photo'])?$data['photo']:'';
                $image_url = FunctionsV3::getImage($image); 
                if(!empty($image_url))
                {
                  echo '<img src="'.$image_url.'" class="uk-thumbnail" id="logo-small"  />';
                  echo CHtml::hiddenField('photo',$image);
                  echo '<br/>';
                  echo '<a href="javascript:;" class="sau_remove_file" data-preview="image_preview" >'.t("Remove image").'</a>';
                }
                ?>
              </div>
            </div>
          </div>
          <?php 
          $CookingRecipe   = Yii::app()->functions->getCookingRecipeeForAddonItemId($_GET['id']);
          $CookingRecipeId = json_decode($CookingRecipe[0]['cooking_rec'])[0];                
          ?>
          <div class="row">
            <div class="col-md-6">
              <label class="control-label"><?php echo Yii::t('default',"Cooking Recipe")?></label>
              <div class="form-group">
                <?php echo CHtml::dropDownList('cooking_rec[]',isset($data['cooking_rec'])?(array)json_decode($data['cooking_rec']):"", (array)Yii::app()->functions->CookingRec(true), 
                array('prompt'=>'Select Recipe','class'=>'form-control cooking_rec','data-validation'=>"required"))?>
              </div>
              <div class="form-group" id="recipe_ingredents"></div>
              <div class="form-group" id="load_ing">
                <?php if(is_array($recipeIngSelected) && count($recipeIngSelected)>=1) { ?>
                  <?php $ingredientId = array_column($ing1,'ingredientId');?>
                  <?php foreach($recipeIng as $key1 => $ingredientValue){ ?>
                    <div class="col-md-4">
                      <?php echo CHtml::checkBox('Ingredients11[]',
                        in_array($ingredientValue['ingredientId'],(array)$ingredientId)?true:false,
                        array('class'=>"filled-in chk-col-black",
                         'id'  =>'ingredients_'.$ingredientValue['ingredientId'],
                         'value'=>$ingredientValue['ingredientId'].'|'.$ingredientValue['ingredientName']))?> 
                         <label for="ingredients_<?php print_r($ingredientValue['ingredientId'])?>"><?php print_r($ingredientValue['ingredientName']);?></label> 
                       </div>
                     <?php } ?>
                   <?php } else {
                    if(isset($_GET['id'])){ ?>
                      <div class="alert alert-danger"> <?php print_r($ing1); ?>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close"> 
                        <span aria-hidden="true">X</span> 
                      </button>
                    </div>
                  <?php  }
                } 
                ?>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <label class="control-label"><?php echo Yii::t("default","Serve Size")?></label>
              <?php echo CHtml::textField('servesize_addon',isset($data['servesize_dish'])?$data['servesize_dish']:"",
              array('class'=>"form-control numeric_only")) ?> 
            </div>  
          </div>  
          <br>
          <div class="row">
            <div class="col-md-6">
              <label class="control-label"><?php echo Yii::t("default","Kitchen Allocation")?></label>
              <?php echo CHtml::dropDownList('addon_kitchen_id',isset($data['addon_kitchen_id'])?($data['addon_kitchen_id']):"",(array)Yii::app()->functions->getKitchenAllocationName($merchant_id),array('class'=>'form-control','data-validation'=>"required",'prompt'=>'Select Kitchen'))?>
            </div>  
          </div>  
          <div class="spacer"></div>
          <hr>
          <div class="form-actions">
            <div class="row">
              <div class="col-md-offset-3 col-md-12">
                <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
              </div>
            </div>
          </div> 
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
  var btn = 0;
  // Add new element
  $("#addmoresize").click(function() {
    // Finding total number of elements added
    var total_element = $(".addmoresize").length;
    // last <div> with element class id
    var lastid = $(".addmoresize:last").attr("id");
    var split_id = lastid.split("_");
    var nextindex = Number(split_id[1]) + 1;
    var max = 4;
    // Check total number elements
    if(total_element < max )
    {
      // Adding new div container after last occurance of element class
      $(".addmoresize:last").after("<li class='list-group-item list-group-item-primary d-flex justify-content-between align-items-center addmoresize' id='addmoresize_"+ nextindex +"'></li>");

      var AddOnCate ='';
      AddOnCate += '<div class="row">';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<div class="form-group">';
      AddOnCate += '<select class="form-control">';
      AddOnCate += '<option>Select Size</option>';
      AddOnCate += '<option>12</option>';
      AddOnCate += '<option>12</option>';
      AddOnCate += '<option>12</option>';
      AddOnCate += '</select>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<div class="form-group">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Price">'; 
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<div class="form-group">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Net.Qty">';
      AddOnCate += '</div>'; 
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<div class="form-group">';
      AddOnCate += '<span><button class="btn-sm btn btn-danger removeSize" id="remove_'+ nextindex + '" type="button"><i class="fa fa-trash"></i></button></span>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';

      AddOnCate += '<div class="row">';
      AddOnCate += '<ul class="list-group">';
      AddOnCate += '<li class="list-group-item" id="addmoreCategory_'+btn+'" data-id="'+btn+'">';
      AddOnCate += '<button class="btn-sm btn btn-success m-2 addmoreCategory" type="button" data-id="addmoreCategory_'+btn+'" id="addmoreCategory_'+btn+'" type="button"><i class="fa fa-plus"></i> Add more Category</button>';
      AddOnCate += '<div class="table-responsive">';
      AddOnCate += '<table class="table table-bordered">';
      AddOnCate += '<thead>';
      AddOnCate += '<tr>';
      AddOnCate += '<th>AddOn</th>';
      AddOnCate += '<th>Multiple</th>';
      AddOnCate += '<th>Qty</th>';
      AddOnCate += '<th>Is Required ?</th>';
      AddOnCate += '<th>Check/UnCheck</th>';
      AddOnCate += '</tr>';
      AddOnCate += '</thead>';
      AddOnCate += '<tbody>';
      AddOnCate += '<tr>';
      AddOnCate += '<td>';
      AddOnCate += '<select class="form-control" id="fooditem_addons_'+nextindex+'" name="fooditem_addons[]">';
      AddOnCate += '<option>Select Category</option>';
      AddOnCate += '<option value="20">Starter</option>';
      AddOnCate += '<option value="21">Snack</option>';
      AddOnCate += '<option value="22">Sabji</option>';
      AddOnCate += '<option value="23">Bread</option>';
      AddOnCate += '<option value="26">Curry</option>';
      AddOnCate += '<option value="27">Rice / Roti</option>';
      AddOnCate += '<option value="1">Soft Drinks</option>';
      AddOnCate += '<option value="2">Hot Drinks</option>';
      AddOnCate += '</select>';
      AddOnCate += '</td>';
      AddOnCate += '<td>';
      AddOnCate += '<select class="form-control" id="multi_option_addons_0" name="multi_option_addons[]">';
      AddOnCate += '<option value="one">Can Select Only One</option>';
      AddOnCate += '<option value="multiple">Can Select Multiple</option>';
      AddOnCate += '<option value="custom">Custom</option>';
      AddOnCate += '</select>';
      AddOnCate += '</td>';
      AddOnCate += '<td><input type="text" class="form-control" id="lastName1" name="lname"></td>';
      AddOnCate += '<td>';
      AddOnCate += '<input class="filled-in chk-col-deep-orange" value="" id="Required_'+nextindex+'" type="checkbox" name="">';
      AddOnCate += '<label for="Required_'+nextindex+'">Required</label>';
      AddOnCate += '</td>';
      AddOnCate += '<td>';
      AddOnCate += '<input class="filled-in chk-col-deep-orange" value="" id="check-uncheck_'+nextindex+'" type="checkbox" name="">';
      AddOnCate += '<label for="check-uncheck_'+nextindex+'">Check/Uncheck</label>';
      AddOnCate += '</td>';
      AddOnCate += '</tr>';
      AddOnCate += '<tr class="m-0 p-0">';
      AddOnCate += '<td colspan="5" class="m-0 p-0">';
      AddOnCate += '<ul class="country-state m-0 p-0">';
      AddOnCate += '<li class="m-0">';
      AddOnCate += '<div class="nav-accordion" role="tablist">';
      AddOnCate += '<div class="card card-outline-info">';
      AddOnCate += '<div class="card-header ">';
      AddOnCate += '<div class="row">';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Food Item</h6>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Food Price</h6>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Food Qty</h6>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Action</h6>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</li>';
      AddOnCate += '<li class="m-1 p-0 parent" id="parent_'+btn+'">';
      AddOnCate += '<div class="row m-0 p-0">';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Item">';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Price">';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Qty">';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_'+btn+'" id="addFoodItem_'+btn+'" type="button"><i class="fa fa-plus"></i> </button>';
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
    }
  });
});
</script>
<script type="text/javascript">
  $(document).on("click", ".addmoreCategory", function() {   
      var div_id    = $(this).closest('ul.list-group').find("li.list-group-item:last").attr("id");
      var split_id  = div_id.split("_");
      var nextindex = Number(split_id[1]) + 1;
      var AddOnCate ='';
      AddOnCate += '<button class="btn-sm btn btn-danger m-2 removeCategory" type="button" id="removeCategory_'+ nextindex + '"><i class="fa fa-trash"></i> Remove Category</button>';
      AddOnCate += '<div class="table-responsive">';
      AddOnCate += '<table class="table table-bordered">';
      AddOnCate += '<thead>';
      AddOnCate += '<tr>';
      AddOnCate += '<th>AddOn</th>';
      AddOnCate += '<th>Multiple</th>';
      AddOnCate += '<th>Qty</th>';
      AddOnCate += '<th>Is Required ?</th>';
      AddOnCate += '<th>Check/UnCheck</th>';
      AddOnCate += '</tr>';
      AddOnCate += '</thead>';
      AddOnCate += '<tbody>';
      AddOnCate += '<tr>';
      AddOnCate += '<td>';
      AddOnCate += '<select class="form-control" id="fooditem_addons_'+nextindex+'" name="fooditem_addons[]">';
      AddOnCate += '<option>Select Category</option>';
      AddOnCate += '<option value="20">Starter</option>';
      AddOnCate += '<option value="21">Snack</option>';
      AddOnCate += '<option value="22">Sabji</option>';
      AddOnCate += '<option value="23">Bread</option>';
      AddOnCate += '<option value="26">Curry</option>';
      AddOnCate += '<option value="27">Rice / Roti</option>';
      AddOnCate += '<option value="1">Soft Drinks</option>';
      AddOnCate += '<option value="2">Hot Drinks</option>';
      AddOnCate += '</select>';
      AddOnCate += '</td>';
      AddOnCate += '<td>';
      AddOnCate += '<select class="form-control" id="multi_option_addons_0" name="multi_option_addons[]">';
      AddOnCate += '<option value="one">Can Select Only One</option>';
      AddOnCate += '<option value="multiple">Can Select Multiple</option>';
      AddOnCate += '<option value="custom">Custom</option>';
      AddOnCate += '</select>';
      AddOnCate += '</td>';
      AddOnCate += '<td><input type="text" class="form-control" id="lastName1" name="lname"></td>';
      AddOnCate += '<td>';
      AddOnCate += '<input class="filled-in chk-col-deep-orange" value="" id="Required_'+nextindex+'" type="checkbox" name="">';
      AddOnCate += '<label for="Required_'+nextindex+'">Required</label>';
      AddOnCate += '</td>';
      AddOnCate += '<td>';
      AddOnCate += '<input class="filled-in chk-col-deep-orange" value="" id="check-uncheck_'+nextindex+'" type="checkbox" name="">';
      AddOnCate += '<label for="check-uncheck_'+nextindex+'">Check/Uncheck</label>';
      AddOnCate += '</td>';
      AddOnCate += '</tr>';
      AddOnCate += '<tr class="m-0 p-0">';
      AddOnCate += '<td colspan="5" class="m-0 p-0">';
      AddOnCate += '<ul class="country-state m-0 p-0">';
      AddOnCate += '<li class="m-0">';
      AddOnCate += '<div class="nav-accordion" role="tablist">';
      AddOnCate += '<div class="card card-outline-info">';
      AddOnCate += '<div class="card-header ">';
      AddOnCate += '<div class="row">';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Food Item</h6>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Food Price</h6>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Food Qty</h6>';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<h6 class="text-white">Action</h6>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</li>';
      AddOnCate += '<li class="m-1 p-0 parent" id="parent_0">';
      AddOnCate += '<div class="row m-0 p-0">';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Item">';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Price">';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Qty">';
      AddOnCate += '</div>';
      AddOnCate += '<div class="col-md-3">';
      AddOnCate += '<button class="btn-sm btn btn-outline-info addFoodItem" data-id="parent_0" id="addFoodItem_0" type="button"><i class="fa fa-plus"></i> </button>';
      AddOnCate += '</div>';
      AddOnCate += '</div>';
      AddOnCate += '</li>';
      AddOnCate += '</td>';
      AddOnCate += '</tr>';
      AddOnCate += '</tbody>';
      AddOnCate += '</table>';
      AddOnCate += '</div>';

      $(this).closest('ul.list-group').find("li.list-group-item:last").after("<li class='list-group-item' id='addmoreCategory_"+ nextindex +"' data-id="+ nextindex +">"+AddOnCate+"</li>");
  });
</script>

<script type="text/javascript">
$(document).on("click", ".addFoodItem", function() {
  var btn = 0;
  var li_row       = $(this).closest("li.parent");
  var total_length = $(this).closest('ul.country-state').find("li.parent").length;
  var div_id     = $(this).closest('ul.country-state').find("li.parent:last").attr("id");
  var split_id   = div_id.split("_");
  var nextindex  = Number(split_id[1]) + 1;
  var totalindex = Number(total_length);
  var AddOnCate  = '';

  AddOnCate += '<div class="row m-0 p-0">';
  AddOnCate += '<div class="col-md-3">';
  AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Item">';
  AddOnCate += '</div>';
  AddOnCate += '<div class="col-md-3">';
  AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Price">';
  AddOnCate += '</div>';
  AddOnCate += '<div class="col-md-3">';
  AddOnCate += '<input type="text" class="form-control" id="lastName1" name="lname" placeholder="Qty">';
  AddOnCate += '</div>';
  AddOnCate += '<div class="col-md-3">';
  AddOnCate += '<button class="btn-sm btn btn-danger removeFoodItem" data-id="parent_'+nextindex+'" id="addFoodItem_'+nextindex+'" type="button"><i class="fa fa-trash"></i> </button>';
  AddOnCate += '</div>';
  AddOnCate += '</div>';

  $(this).closest('ul.country-state').find("li.parent:last").after("<li class='m-1 p-0 parent' id='parent_"+ nextindex +"'>"+AddOnCate+"</li>");
});
</script>

<script type="text/javascript">
  //Remove remove Size
  $(document).on("click", ".removeSize", function(){
    var id          = this.id;
    var split_id    = id.split("_");
    var deleteindex = split_id[1];
    $(this).closest('ul.list-group').find("#addmoresize_" + deleteindex).remove();

  });
</script>
<script type="text/javascript">
  //Remove remove Category
  $(document).on("click", ".removeCategory", function(){
    var id          = this.id;
    var split_id    = id.split("_");
    var deleteindex = split_id[1];
    $(this).closest('ul.list-group').find("#addmoreCategory_" + deleteindex).remove();

  });
</script>
<script type="text/javascript">
  //Remove remove FoodItem
  $(document).on("click", ".removeFoodItem", function(){
    var remove_id = $(this).attr('id')
    var split_id  = remove_id.split("_");
    var deleteindex = Number(split_id[1]);
    $(this).closest('ul.country-state').find("#parent_" + deleteindex).remove();
  });
</script>

<script>
$(document).on('change','.cooking_rec',function()
{
    var recipe    =  this;
    var selectedText  = recipe.options[recipe.selectedIndex].innerHTML;
    var selectedValue = recipe.value;

    $.ajax({ 
      type: "POST",
      url: sites_url+"/merchant/LoadIngridentsFromReceipee",
      data: {rec_id:selectedValue},
      dataType: 'json',
      success: function(data){
        $("#recipe_ingredents").empty();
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
          $.each(data,function(k,v){  
            if(v.required==1){
              html +='<div class="col-md-4">';
              html +='<input type="checkbox" class="filled-in chk-col-black" name="Ingredients11[]" id="ingredients_'+v.ingredients_id+'" value="'+v.ingredients_id+'|'+v.ingredients+'" checked >';
              html +='<label for="ingredients_'+v.ingredients_id+'">'+v.ingredients+'</label>';
              html +='</div>';
            }
            else { 
              html +='<div class="col-md-4">';
              html +='<input type="checkbox" class="filled-in chk-col-black" name="Ingredients11[]" id="ingredients_'+v.ingredients_id+'" value="'+v.ingredients_id+'|'+v.ingredients+'" checked >';
              html +='<label for="ingredients_'+v.ingredients_id+'">'+v.ingredients+'</label>';
              html +='</div>';
            }   
          });
          $("#recipe_ingredents").append(html);
        }
      },
      error:function(data){
        alert("error");       
      }
    });
  });
</script>