<?php $website_date_picker_format=yii::app()->functions->getOptionAdmin('website_date_picker_format'); ?>

<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StockEntry/Do/Add" class="btn btn-info waves-effect waves-light" accesskey="a"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>

    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StockEntry" class="btn btn-info waves-effect waves-light" accesskey="l"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>

    <!--<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StockEntry/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>-->
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>

<?php $merchant_id=Yii::app()->functions->getMerchantID(); ?>
<form id="forms" class="uk-form uk-form-horizontal forms" >
    <?php echo CHtml::hiddenField('action','stockEntryAdd'); ?>
    <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
    <?php if (!isset($_GET['id'])):?>
    <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/StockEntry/Do/Add")?>
    <?php endif; ?>

    <div class="row">
      <div class="col-lg-12">
        <div class="card card-outline-primary">
          <div class="card-header">
            <h4 class="m-b-0 text-white">Stock Entry Add</h4>
          </div>
          <div class="card-body">
              <div class="row">
                <div class="col-lg-12 portlets ui-sortable">
                  <div class="panel">
                    <div class="panel-content">
                      <div class="filter-left">
                        <?php 
                          if (isset($_GET['id'])){
                            if (!$data=(array)Yii::app()->functions->getStockEntry($_GET['id'])){        
                              echo "<div class=\"uk-alert uk-alert-danger\">".
                              Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                              return ;
                            }
                            if($website_date_picker_format=="Y-MM-DD")
                            {
                              $billformatdate = date("Y-m-d",strtotime($data['bill_date'])); 
                              $billexpireformatdate = date("Y-m-d",strtotime($data['bill_date_expire'])); 
                            } 
                            else if($website_date_picker_format=="MM-DD-Y") 
                            {
                              $billformatdate = date("m-d-Y",strtotime($data['bill_date'])); 
                              $billexpireformatdate = date("m-d-Y",strtotime($data['bill_date_expire'])); 
                            }
                            else if($website_date_picker_format=="DD-MM-Y") 
                            {
                              $billformatdate = date("d-m-Y",strtotime($data['bill_date'])); 
                              $billexpireformatdate = date("d-m-Y",strtotime($data['bill_date_expire'])); 
                            }
                            else if($website_date_picker_format=="Y-MMM-D") 
                            {
                              $billformatdate = date("Y-M-d",strtotime($data['bill_date'])); 
                              $billexpireformatdate = date("Y-M-d",strtotime($data['bill_date_expire'])); 
                            }
                            else if($website_date_picker_format=="MMM DD, Y") 
                            {
                              $billformatdate = date("M d, Y",strtotime($data['bill_date'])); 
                              $billexpireformatdate = date("M d, Y",strtotime($data['bill_date_expire'])); 
                            }
                          }
                          else
                          {
                            if($website_date_picker_format=="Y-MM-DD")
                            {
                              $billformatdate = date("Y-m-d"); 
                              $billexpireformatdate = date("Y-m-d"); 
                            } 
                            else if($website_date_picker_format=="MM-DD-Y") 
                            {
                              $billformatdate = date("m-d-Y"); 
                              $billexpireformatdate = date("m-d-Y"); 
                            }
                            else if($website_date_picker_format=="DD-MM-Y") 
                            {
                              $billformatdate = date("d-m-Y"); 
                              $billexpireformatdate = date("d-m-Y"); 

                            }
                            else if($website_date_picker_format=="Y-MMM-D") 
                            {
                              $billformatdate = date("Y-M-d"); 
                              $billexpireformatdate = date("Y-M-d"); 

                            }
                            else if($website_date_picker_format=="MMM DD, Y") 
                            {
                              $billformatdate = date("M d, Y"); 
                              $billexpireformatdate = date("M d, Y");
                            }
                          }
                     
                          $date = date("Y-m-d");
                          $other_charges_list=Yii::app()->functions->getOtherChargesForTaxType($merchant_id);
                          if (is_array($other_charges_list) && count($other_charges_list)>=1){
                          echo CHtml::hiddenField('other_charges_status',isset($data['other_charges_status'])?$data['other_charges_status']:"1");
                          } else {
                            echo CHtml::hiddenField('other_charges_status',"0");
                          }
                        ?>
                        <div class="form-group">
                          <label class="control-label">
                            <?php echo Yii::t("default","Bill Date")?>
                          </label> 
                          <?php 
                            echo CHtml::hiddenField('bill_date',isset($data['bill_date'])?$data['bill_date']:$date);
                            echo CHtml::textField('bill_date_value',$billformatdate,
                            array('data-id'=>"expiration",
                                  'data-validation'=>"required",
                                  'class'=>"form-control date-inputmask",'id'=>"bill_date_value",'oninput'=>"get_expire_bill_date()"))
                          ?>
                        </div>  

                        <div class="form-group">
                          <label class="control-label">
                            <?php echo Yii::t("default","Vendor Name")?>
                          </label>
                          <?php 
                            echo CHtml::dropDownList('vendor_id', isset($data['vendor_id'])?$data['vendor_id']:"",
                            (array)Yii::app()->functions->getVendorNameForStockEntry($merchant_id),
                               array('class'=>'form-control',
                                 'data-validation'=>"required",'onchange'=>"get_expire_bill_date()"))
                          ?>
                        </div>

                        <div class="form-group">
                          <label class="control-label">
                            <?php echo Yii::t("default","Vendor Bill Number")?>
                          </label>
                          <?php 
                            echo CHtml::textField('vendor_bill_no',
                            isset($data['vendor_bill_no'])?stripslashes($data['vendor_bill_no']):"",
                            array('class'=>'form-control','data-validation'=>"required"));
                          ?>
                        </div>

                        <div class="form-group">
                          <label class="control-label">
                            <?php echo Yii::t("default","Bill Date Expire")?>
                          </label> 
                          <?php 
                            echo CHtml::hiddenField('bill_date_expire',isset($data['bill_date_expire'])?$data['bill_date_expire']:$date);
                            echo CHtml::textField('bill_date_expire_value',$billexpireformatdate,
                            array('data-id'=>'expiration',
                                  'data-validation'=>"required",
                                  'class'=>'form-control date-inputmask','id'=>'bill_date_expire_value','oninput'=>"get_expire_date()"))
                          ?>
                        </div>

                        <div class="form-group">
                          <label class="control-label"><?php echo Yii::t('default',"Attach File")?></label>
                          <label class="btn btn-info" id="attach_file_path" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>
                          <br/>
                          <div class="attach_file_path_chart_status">
                            <div id="percent_bar" class="attach_file_path_percent_bar"></div>
                            <div id="progress_bar" class="attach_file_path_progress_bar">
                              <div id="status_bar" class="attach_file_path_status_bar"></div>
                            </div>
                          </div>
                        
                         <?php if(!empty($data['attach_file_path'])){ ?>
                            <div class="image_preview" style="float:left;">
                              <input type="hidden" name="attach_file_path" value="<?php echo $data['attach_file_path'];?>">
                              <p><?php echo $data['attach_file_path'];?> <a class="btn btn-red btn-sm" href="javascript:rm_preview();"><?php echo t("Remove Attach File"); ?></a></p>
                            </div>
                          <?php } else { ?>  
                            <div class="image_preview"></div>
                       <?php } ?>
                      </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-12">
                  <div class="card">
                    <div class="card-body">
                    
                      <div class="form-group" style="float:right;margin-bottom:5px;">
                        <?php echo Yii::t('default',"Tax Name"); ?>
                        <?php echo CHtml::dropDownList('tax_name',
                              isset($data['tax_name'])?$data['tax_name']:"",
                              (array)Yii::app()->functions->stock_entry_tax_name()
                              ,array(
                                'class'=>'form-control distance_from2',
                                'data-validation'=>"required",
                                'id'=>"tax_name",'Onchange'=>"tax_name_type(this.value)"
                        )); ?>
                      </div>
                      <div class="table-responsive m-t-20">
                        <?php 
                          $x=0;
                          $item_json    = isset($data['item_json'])?(array)json_decode($data['item_json']):false;
                          
                          $add_tax_json = isset($data['other_charges_json'])?(array)json_decode($data['other_charges_json']):false;
                          

                          $result       = array();
                          $add_result   = array();
                          
                          if($item_json){
                            foreach ((array)$item_json as $key => $value){
                              $result[$key]['ingredients']     = $value->ingredients;
                              $result[$key]['units']           = $value->units;
                              $result[$key]['qty']             = $value->qty;
                              $result[$key]['unit_price']      = $value->unit_price;
                              $result[$key]['expire_date']     = $value->expire_date;
                              $result[$key]['amount']          = $value->amount;
                              $result[$key]['tax_master_name'] = $value->tax_master_name;
                              $result[$key]['store_id']        = $value->store_id;
                            }  
                          }
                          
                          if($add_tax_json){
                            foreach ((array)$add_tax_json as $key => $value){
                              $add_result[$key]['other_charges_name']   = $value->other_charges_name;
                              $add_result[$key]['add']                  = $value->add;
                              $add_result[$key]['percentage_flat']      = $value->percentage_flat;
                              $add_result[$key]['other_charges_amount'] = $value->other_charges_amount;
                              $add_result[$key]['sub_total']            = $value->sub_total;
                            }  
                          }
                        ?>

                        <table class="table nowrap stylish-table" id="table0">
                          <thead>
                            <tr>
                              <th><?php echo t("Item Name")?></th>
                              <th><?php echo t("Item Units")?></th>
                              <th><?php echo t("Item Quantity")?></th>
                              <th><?php echo t("Unit Price")?></th>
                              <th><?php echo t("Expire Date")?></th>
                              <th><?php echo t("Store Name")?></th>
                              <th><?php echo t("Tax Name")?></th>
                              <th><?php echo t("Amount")?></th>
                              <th><?php echo t("Action")?></th>
                            </tr>    
                          </thead>
                          <tbody>
                            <?php if (is_array($result) && count($result)>=1){?>
                              <?php foreach((array)$result as $key=>$value){?> 
                            <?php 
                                //Expire date Format    
                                if($website_date_picker_format=="Y-MM-DD")
                                {
                                  $expiredateformat = date("Y-m-d",strtotime($value['expire_date'])); 
                                } 
                                else if($website_date_picker_format=="MM-DD-Y") 
                                {
                                  $expiredateformat = date("m-d-Y",strtotime($value['expire_date'])); 
                                }
                                else if($website_date_picker_format=="DD-MM-Y") 
                                {
                                  $expiredateformat = date("d-m-Y",strtotime($value['expire_date'])); 
                                }
                                else if($website_date_picker_format=="Y-MMM-D") 
                                {
                                  $expiredateformat = date("Y-M-d",strtotime($value['expire_date'])); 
                                }
                                else if($website_date_picker_format=="MMM DD, Y") 
                                {
                                  $expiredateformat = date("M d, Y",strtotime($value['expire_date'])); 
                                }
                                //End date format
                            ?>
                                <tr class="shipping-row-<?php echo $x; ?>" id="<?php echo $x; ?>">
                                  <td class="shipping-col-1">
                                    <?php echo CHtml::dropDownList('ingredients[]',isset($value['ingredients'])?$value['ingredients']:"", (array)Yii::app()->functions->getIngredientsEntry($merchant_id), array('class'=>'form-control select2','prompt' => "Select Ingredients",'required'=>"required", 'id'=>"ingredients".$x, 'onchange'=>"js:ingredientsvalue(this.value,$x)")) ?>
                                  </td>
                                  <td class="shipping-col-2"> 
                                    <?php 
                                      if($value['units']){
                                        echo CHtml::dropDownList('units[]', isset($value['units'])?$value['units']:"", (array)Yii::app()->functions->getUnitIngredients($value['units'],$merchant_id) ,array('class'=>'form-control select2', 'id'=>"units".$x, 'data-validation'=>"required"));
                                      }
                                      else {
                                        $opt[0]="Select Unit Types";
                                        echo CHtml::dropDownList('units[]',"",$opt, array('class'=>'form-control select2', 'id'=>'units'.$x, 'data-validation'=>"required"));
                                      }
                                    ?>
                                  </td>
                                  <td class="shipping-col-3">
                                    <?php echo CHtml::textField('qty[]', isset($value['qty'])?$value['qty']:"0", array('class'=>"form-control numeric_only", "placeholder"=>t("number of items"), 'id'=>"qty".$x, 'onkeypress'=>"Function_qty($x,event)", "onchange"=>"item_change($x)"))?>
                                  </td>
                                  <td class="shipping-col-4">
                                    <?php echo CHtml::textField('unit_price[]',isset($value['unit_price'])?$value['unit_price']:"0", array('class'=>"form-control numeric_only distance_from", "placeholder"=>t("enter the price"), 'id'=>"unit_price".$x, 'onkeypress'=>"Function_unit_price($x,event)", "onchange"=>"item_change($x)"))?>
                                  </td>
                                  <td class="shipping-col-5">
                                    <?php echo CHtml::hiddenField('expire_date[]',isset($value['expire_date'])?$value['expire_date']:$date, array('id'=>"expire_date".$x))?>
                                    <?php echo CHtml::textField('expire_date_value[]',$expiredateformat, array('class'=>"form-control date-inputmask", "placeholder"=>t("enter expire date"), 'id'=>"expire_date_value".$x,'oninput'=>"get_expire_date_value($x)"))?>
                                  </td>
                                  <td class="shipping-col-6">
                                   <?php echo CHtml::dropDownList('store_id[]', isset($value['store_id'])?$value['store_id']:"", (array)Yii::app()->functions->getStoreNameStockEntry($merchant_id), array('class'=>'form-control',"id"=>"store_id".$x,'data-validation'=>"required"))?>
                                  </td>
                                  <td class="shipping-col-7">
                                   <?php echo CHtml::dropDownList('tax_master_name[]', $value['tax_master_name']?$value['tax_master_name']:"", (array)Yii::app()->functions->getForTaxType($merchant_id) ,array('class'=>'form-control select2', 'data-validation'=>"required",'id'=>'tax_master_name'.$x, "onchange"=>"item_change($x)"))?>
                                  </td>
                                  <td class="shipping-col-8">
                                    <?php echo CHtml::textField('amount[]',isset($value['amount'])?$value['amount']:"0", array('class'=>"form-control", 'id'=>'amount'.$x, 'readonly'=>true, ))?>
                                  </td>
                                  <td>
                                    <?php if ($x!=0): ?>
                                      <a href="javascript:;" class="stock-entry-remove" data-id="<?php echo $x; ?>" ><i class="fa fa-times"></i></a>
                                    <?php endif; ?>
                                  </td>
                                </tr>
                                <?php $x++;?> 
                              <?php } ?>
                            <?php } else {  ?>
                              <?php 
                                //Expire date Format    
                                if($website_date_picker_format=="Y-MM-DD")
                                {
                                  $expiredateformat = date("Y-m-d"); 
                                } 
                                else if($website_date_picker_format=="MM-DD-Y") 
                                {
                                  $expiredateformat = date("m-d-Y"); 
                                }
                                else if($website_date_picker_format=="DD-MM-Y") 
                                {
                                  $expiredateformat = date("d-m-Y"); 
                                }
                                else if($website_date_picker_format=="Y-MMM-D") 
                                {
                                  $expiredateformat = date("Y-M-d"); 
                                }
                                else if($website_date_picker_format=="MMM DD, Y") 
                                {
                                  $expiredateformat = date("M d, Y"); 
                                }
                                //End date format
                            ?>

                              <tr class="shipping-row-0" id="0">
                                <td class="shipping-col-1">
                                  <?php $item =  (array)Yii::app()->functions->getIngredientsEntry($merchant_id);?>
                                  <?php echo CHtml::dropDownList('ingredients[]',isset($value['ingredients'])?$value['ingredients']:"", (array)Yii::app()->functions->getIngredientsEntry($merchant_id), array('class'=>'form-control select2','prompt' => "Select Ingredients",'required'=>"required",'id'=>"ingredients".$x,'onchange'=>"js:ingredientsvalue(this.value,$x)"))?>
                                </td>
                                <td class="shipping-col-2">
                                  <?php if($value['units']){
                                        echo CHtml::dropDownList('units[]', isset($value['units'])?$value['units']:"",'', array('class'=>'form-control select2', 'id'=>"units".$x, "placeholder"=>t("Select Unit"), 'data-validation'=>"required")); 
                                     } else{$opt[0]="Select Unit"; echo CHtml::dropDownList('units[]',"",$opt, array('class'=>'form-control select2', 'id'=>'units'.$x, 'data-validation'=>"required")); } ?>
                                </td>
                                <td class="shipping-col-3">
                                  <?php echo CHtml::textField('qty[]', isset($value['qty'])?$value['qty']:"0", array('class'=>"form-control numeric_only", "placeholder"=>t("number of items"), "onchange"=>"item_change($x)", 'id'=>"qty".$x, 'onkeypress'=>"Function_qty($x,event)", "required"=>"true"))?>
                                </td>
                                <td class="shipping-col-4">
                                  <?php echo CHtml::textField('unit_price[]',isset($value['unit_price'])?$value['unit_price']:"0", array('class'=>"form-control numeric_only distance_from", "placeholder"=>t("enter the price"), 'id'=>"unit_price".$x, 'onkeypress'=>"Function_unit_price($x,event)", "onchange"=>"item_change($x)", "required"=>"true"))?>
                                </td>
                                <td class="shipping-col-5">
                                    <?php echo CHtml::hiddenField('expire_date[]',isset($value['expire_date'])?$value['expire_date']:$date, array('id'=>"expire_date".$x))?>
                                    <?php echo CHtml::textField('expire_date_value[]',$expiredateformat, array('class'=>"form-control date-inputmask", "placeholder"=>t("enter expire date"), 'id'=>"expire_date_value".$x,'oninput'=>"get_expire_date_value($x)"))?>
                                </td>
                                <td class="shipping-col-6">
                                    <?php echo CHtml::dropDownList('store_id[]', isset($data['store_id'])?$data['store_id']:"", (array)Yii::app()->functions->getStoreNameStockEntry($merchant_id), array('class'=>'form-control',"id"=>"store_id".$x,'data-validation'=>"required"))?>
                                </td>
                                <td class="shipping-col-7">
                                    <?php echo CHtml::dropDownList('tax_master_name[]',isset($value['tax_master_name'])?$value['tax_master_name']:"0",(array)Yii::app()->functions->getForTaxType($merchant_id),array('class'=>'form-control select2','data-validation'=>"required","id"=>"tax_master_name".$x,"onchange"=>"item_change($x)"))?>
                                </td>
                                <td class="shipping-col-8">
                                  <?php echo CHtml::textField('amount[]',isset($value['amount'])?$value['amount']:"0",
                                      array('class'=>"form-control",'readonly'=>true,'id'=>'amount'.$x,))?>
                                </td>
                                <td>
                                 <?php if ($x!=0):?>
                                  <a href="javascript:;" class="stock-entry-remove" data-id="<?php echo $x; ?>" ><i class="fa fa-times"></i></a>
                                 <?php endif;?>
                                </td>
                              </tr>
                            <?php } ?>
                          </tbody>
                          <tfoot>
                            <tr>
                             <td><a class="btn btn-info waves-effect waves-light add_item_tbl" accesskey="i" href="javascript:;" >+<?php echo t("Add Another Items")?></a></td>
                             <td colspan="8"></td>
                            </tr>
                          </tfoot>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
                
              <div class="row">
                <div class="col-lg-12">
                  <div class="card">
                    <div class="card-body">
                      <div class="d-flex no-block">
                        <h4 class="card-title">Other Charges</h4>
                          <div class="switch">
                            <label>
                             <?php if (is_array($other_charges_list) && count($other_charges_list)>=1){
                                 if(isset($_GET['id'])){ 
                                   if($data["other_charges_status"]==1){ ?>
                                     <input type="checkbox" id="stock_switch" checked><span class="lever"></span></label>
                                   <?php } else { ?>
                                     <input type="checkbox" id="stock_switch"><span class="lever"></span></label>
                                   <?php } ?>
                                 <?php } else { ?>
                                     <input type="checkbox" id="stock_switch" checked><span class="lever"></span></label>
                                 <?php } ?>
                            <?php } else { ?>
                                <input type="checkbox" id="stock_switch" disabled><span class="lever"></span></label>
                            <?php } ?> 
                            </div>
                       </div>
                      <div class="table-responsive m-t-20">
                      <?php if (is_array($other_charges_list) && count( $other_charges_list)>=1){ 
                         if(isset($_GET['id'])){  
                             if($data["other_charges_status"]==1){ ?>
                              <table id="table1" class="table nowrap stylish-table table-shipping-rates">
                             <?php } else { ?>
                              <table id="table1" class="table nowrap stylish-table table-shipping-rates" style="display:none;">
                             <?php } ?> 
                         <?php } else { ?>
                          <table id="table1" class="table nowrap stylish-table table-shipping-rates">
                        <?php } ?>
                        
                          <thead>
                            <tr>
                              <th><?php echo t("Other Charges Name"); ?></th>
                              <th><?php echo t("Add/Deduction"); ?></th>
                              <th><?php echo t("Percentage/Flat"); ?></th>
                              <th><?php echo t("Input"); ?></th>
                              <th><?php echo t("Subtotal"); ?></th>
                              <th><?php echo t("Action"); ?></th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class='shipping-row2'></tr>
                                
                          <?php
                            $x=0; if (is_array($add_result) && count($add_result)>=1){ ?>
                              <?php foreach((array)$add_result as $key=>$value){ ?>
                                
                                <tr class="shipping-row2-<?php echo $x; ?>" id="<?php echo $x; ?>">
                                  <td class="shipping-col-1">
                                     <?php echo CHtml::hiddenField('other_charges_name[]',$value['other_charges_name'],          
                                          array('class'=>'form-control','data-validation'=>"required",'id'=>'other_charges_name'.$x)); 
                                          echo CHtml::textField('other_charges_value[]',Yii::app()->functions->getOtherChargesName($merchant_id,$value['other_charges_name']),          
                                          array('class'=>'form-control','data-validation'=>"required",'id'=>'other_charges_value'.$x,'readonly'=>true)); 
                                     ?>
                                  </td>
                                  <td class="shipping-col-2">
                                   <?php echo CHtml::dropDownList('add[]',
                                     isset($value['add'])?$value['add']:"",
                                    (array)Yii::app()->functions->OtherChargesTaxType($merchant_id)
                                    ,array(
                                    'class'=>'form-control distance_from2',
                                    'data-validation'=>"required",
                                    'id'=>"add".$x,
                                    "onchange"=>"add_extra_tax($x)"
                                    )); ?>
                                  </td>
                                  <td class="shipping-col-3">
                                   <?php echo CHtml::dropDownList('percentage_flat[]',
                                     isset($value['percentage_flat'])?$value['percentage_flat']:"",
                                    (array)Yii::app()->functions->OtherChargesPercentageFlat($merchant_id)
                                    ,array(
                                    'class'=>'form-control distance_from2',
                                    'data-validation'=>"required",
                                    'id'=>"percentage_flat".$x,
                                    "onchange"=>"add_extra_tax($x)"
                                    )); ?>
                                  </td>
                                  <td class="shipping-col-4">
                                   <?php echo CHtml::textField('other_charges_amount[]',
                                         isset($value['other_charges_amount'])?$value['other_charges_amount']:"0",
                                       array(
                                         'class'=>"form-control numeric_only",
                                         "placeholder"=>t("number of items"),
                                         'id'=>"other_charges_amount".$x,
                                         'onkeypress'=>"Function_tax_amount($x,event)",
                                         "onchange"=>"add_extra_tax($x)",
                                         "required"=>true
                                       )); ?>
                                  </td>

                                  <td class="shipping-col-5">
                                    <?php echo CHtml::textField('sub_total[]',isset($value['sub_total'])?stripslashes($value['sub_total']):"0",
                                       array(
                                         'class'=>"form-control numeric_only",
                                         'id'=>"sub_total".$x,
                                         'readonly'=>true,
                                       )); ?>
                                  </td>
                                  <td>
                                    <a href="javascript:;" class="other-charges-remove" data-id="<?php echo $x?>" ><i class="fa fa-times"></i></a>
                                  </td>
                                </tr>
                              <?php $x++;?>
                              <?php } //end foreach((array)$add_result as $key=>$value) ?>
                              <?php } else { ?>
                                 
                                  <?php foreach((array) $other_charges_list as $key=> $value){ ?>
                                    <tr class="shipping-row2-<?php echo $x; ?>" id="<?php echo $x; ?>">
                                      <td class="shipping-col-1">
                                        <?php echo CHtml::hiddenField('other_charges_name[]',$key,          
                                          array('class'=>'form-control','data-validation'=>"required",'id'=>'other_charges_name'.$x)); 
                                
                                          echo CHtml::textField('other_charges_value[]',$value,          
                                          array('class'=>'form-control','data-validation'=>"required",'id'=>'other_charges_value'.$x,'readonly'=>"readonly")); ?>
                                      </td>
                                      <td class="shipping-col-2">
                                        <?php echo CHtml::dropDownList('add[]',
                                          isset($value['add'])?$value['add']:"",(array)Yii::app()->functions->OtherChargesTaxType($merchant_id)
                                          ,array('class'=>'form-control distance_from2','data-validation'=>"required",'id'=>'add'.$x,
                                          "onchange"=>"add_extra_tax($x)")); ?>
                                      </td>
                                      <td class="shipping-col-3">
                                        <?php echo CHtml::dropDownList('percentage_flat[]',
                                          isset($value['percentage_flat'])?$value['percentage_flat']:"",(array)Yii::app()->functions->OtherChargesPercentageFlat($merchant_id)
                                          ,array('class'=>'form-control distance_from2','data-validation'=>"required",'id'=>'percentage_flat'.$x,
                                          "onchange"=>"add_extra_tax($x)")); ?>
                                      </td>
                                      <td class="shipping-col-4">
                                      <?php echo CHtml::textField('other_charges_amount[]',
                                            isset($value['other_charges_amount'])?$value['other_charges_amount']:"0",
                                            array('class'=>"form-control numeric_only",
                                                "placeholder"=>t("number of items"),
                                                'id'=>"other_charges_amount".$x,
                                                'onkeypress'=>"Function_tax_amount($x,event)",
                                                "onchange"=>"add_extra_tax($x)",
                                                "required"=>true)); ?>
                                      </td>
                                      <td class="shipping-col-4">
                                      <?php echo CHtml::textField('sub_total[]',isset($value['sub_total'])?stripslashes($value['sub_total']):"0",
                                          array('class'=>"form-control numeric_only ",'readonly'=>true,'id'=>'sub_total'.$x)); ?>
                                      </td>
                                      <td>
                                        <a href="javascript:;" id="other-charges-remove<?php echo $x; ?>" class="other-charges-remove" data-id="<?php echo $x; ?>" ><i class="fa fa-times"></i></a>
                                      </td>
                                    </tr>
                                 <?php $x++;} //end foreach((array) $other_charges_list))
                              } //End else ?>
                          </tbody>
                          <tfoot>
                            
                            <?php if(isset($_GET['id'])) {
                              if(count($other_charges_list)==count($add_result)){ ?>
                                <tr id="other_charges_addmore" style="display:none;">
                              <?php } else if($data["other_charges_status"]==0){ ?>
                                 <tr id="other_charges_addmore" style="display:none;">
                              <?php } else { ?>
                                <tr id="other_charges_addmore">
                              <?php } ?>
                            <?php } else { ?>
                              <tr id="other_charges_addmore" style="display:none;">
                            <?php } ?>
                              <td><a class="btn btn-info waves-effect waves-light add_item_tbl_other_charges" accesskey="i" href="javascript:;" >+<?php echo t("Add Another Items")?></a></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                            </tr>

                          </tfoot>
                        </table>  
                      <?php } ?> 
                        <table id="table_main_total" class="table nowrap stylish-table table-shipping-rates">
                          <thead>
                              <td><h4 class="card-title">Main Total</h4></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                          </thead>
                        <tbody>  
                          <tr>
                          <td colspan="3"></td>
                             <td><?php echo Yii::t("default","Sub Total Of Ingredients")?></td>
                             <td><?php echo CHtml::hiddenField('sub',isset($data['subtotal'])?stripslashes($data['subtotal']):"0",
                                  array( 'class'=>"form-control numeric_only",'readonly'=>true,'onchange'=>'add_extra_tax(<?php echo $x ?>)'))?>
                                 <?php echo CHtml::textField('sub_pretty',isset($data['subtotal'])?FunctionsV3::prettyPrice(stripslashes($data['subtotal'])):FunctionsV3::prettyPrice(stripslashes("0")),
                                  array( 'class'=>"form-control numeric_only",'readonly'=>true,'onchange'=>'add_extra_tax(<?php echo $x ?>)'))?>
                         
                             </td>
                             <td></td>
                          </tr>
                          <?php if (is_array($other_charges_list) && count( $other_charges_list)>=1){ ?>
                            <tr class="total-other-charges">
                            <td colspan="3"></td>
                              <td ><?php echo Yii::t("default","+ Sub Total Of Other Charges")?></td>
                              <td>
                              <?php echo CHtml::hiddenField('total_other_charges',isset($data['total_other_charges'])?stripslashes($data['total_other_charges']):"0",
                                        array('class'=>"form-control numeric_only",'readonly'=>true)) ?>
                              <?php echo CHtml::textField('total_other_charges_pretty',isset($data['total_other_charges'])?FunctionsV3::prettyPrice(stripslashes($data['total_other_charges'])):FunctionsV3::prettyPrice(stripslashes("0")),
                                    array('class'=>"form-control numeric_only",'readonly'=>true)) ?></td>
                            
                              <td></td>
                            </tr>
                          <?php } ?>
                          <tr class="total-tax">
                             <td colspan="3"></td>
                             <td><?php echo Yii::t("default","+ Total Tax"); ?></td>
                             <td><?php echo CHtml::hiddenField('total_tax',isset($data['total_tax'])?stripslashes($data['total_tax']):"0",
                                      array('class'=>"form-control numeric_only",'readonly'=>true)) ?>
                                 <?php echo CHtml::textField('total_tax_pretty',isset($data['total_tax'])?FunctionsV3::prettyPrice(stripslashes($data['total_tax'])):FunctionsV3::prettyPrice(stripslashes("0")),
                                      array('class'=>"form-control numeric_only",'readonly'=>true)) ?>     
                             </td>
                        
                             <td></td>
                          </tr>
                          <tr>
                            
                          <td colspan="3"></td>
                             <td><?php echo Yii::t("default","Main Total"); ?></td>
                             <td><?php echo CHtml::hiddenField('total',isset($data['total'])?stripslashes($data['total']):"0",
                                      array('class'=>"form-control numeric_only",'readonly'=>true)) ?>
                                 <?php echo CHtml::textField('total_pretty',isset($data['total'])?FunctionsV3::prettyPrice(stripslashes($data['total'])):FunctionsV3::prettyPrice(stripslashes("0")),
                                      array('class'=>"form-control numeric_only",'readonly'=>true)) ?>
                             </td>
                        
                             <td></td>
                          </tr>
                        </tbody>
                        </table>
                      </div>
                    
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="row">
                <div class="col-lg-12 portlets ui-sortable">
                  <div class="form-group">
                    <label class="control-label"></label>
                    <input type="submit" style="color:#fff;" accesskey="s" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info btn-square form-control">
                  </div>
                </div>
              </div>

          </div>
        </div>
      </div>
    </div>
</form>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
<script type="text/javascript">
     var website_date_picker_format='<?php echo $website_date_picker_format; ?>';

  function get_expire_bill_date()
  {
     var bill_date_value=$("#bill_date_value").val();
     if(website_date_picker_format=='DD-MM-Y')
     {
       var bill_date = bill_date_value.split("-").reverse().join("-");
     }
     else
     {
       var bill_date=moment(bill_date_value).format('YYYY-MM-DD');
     }
     $("#bill_date").val(bill_date);
     var bill_date_hide=$("#bill_date").val();
     var vendor_id=$("#vendor_id").val();
     //return array( '0' => "DD", '1' => "MM", '2' => "YY" );
     $.ajax(
     {
        type:  "POST",
        url: sites_url+"/merchant/loadVendorPaymentTerms",
        data: {vendor_id:vendor_id},
        success: function(result)
        {
          var opts = $.parseJSON(result);
          var terms_name=opts['terms_name'];
          var terms_type=opts['terms_type'];
          
          var terms_duration=opts['terms_duration'];
          var current_date = new Date(bill_date_hide);
          var dd = current_date.getDate();
          var mm = current_date.getMonth()+1;
          var yyyy = current_date.getFullYear();
         
          if(terms_type==0)
          {
            current_date.setDate(dd+ +terms_duration);
          }
          else if(terms_type==1)
          {
            current_date.setMonth(current_date.getMonth()+ +terms_duration);
          }
          else if(terms_type==2)
          {
            current_date.setYear(yyyy+ +terms_duration);
          }
          var expire_date=moment(current_date).format('YYYY-MM-DD');
          $("#bill_date_expire").val(expire_date);
          if(website_date_picker_format=='Y-MMM-D')
          {
             var expire_date_value=moment(current_date).format('Y-MMM-DD');
          }
          else
          {
            var expire_date_value=moment(current_date).format(website_date_picker_format);
          }
          $("#bill_date_expire_value").val(expire_date_value);
        },
        /*error:function(data)
        {
          alert("error");
        }*/
     }); 
  }

  function get_expire_date()
  {
    var expire_format_date=$("#bill_date_expire_value").val();
     if(website_date_picker_format=='DD-MM-Y')
     {
       var expire_date = expire_format_date.split("-").reverse().join("-");
     }
     else
     {
       var expire_date=moment(expire_format_date).format('YYYY-MM-DD');
     }
    $("#bill_date_expire").val(expire_date);
  }

  function get_expire_date_value(x)
  {
    var expire_format_date=$("#expire_date_value"+x).val();
     if(website_date_picker_format=='DD-MM-Y')
     {
       var expire_date = expire_format_date.split("-").reverse().join("-");
     }
     else
     {
       var expire_date=moment(expire_format_date).format('YYYY-MM-DD');
     }
    $("#expire_date"+x).val(expire_date);
  }

  function tax_name_type(x)
  {
     var sub=0;
     var total_tax=0;
     var total_other_charges=$("#total_other_charges").val();
     var tax_master_type_array=Array();
     var tax_master_amount_array=Array();
      $('select[name="tax_master_name[]"]').each(function(){
        var this_val=$(this).val();
        var this_type   = this_val.split(" ")[1];
        var this_amount = this_val.split(" ")[0];
        tax_master_type_array.push(this_type);
        tax_master_amount_array.push(this_amount);
      });

      var amt=Array();
      $('input[name="amount[]"]').each(function(){
          amt.push($(this).val());
      });
       
        
     if(x=="Exclusive")
     {
        for(var i=0;i<amt.length;i++){
            if(tax_master_type_array[i]=="Percentage")
            {
                var exclusive_tax=+(+amt[i] * +tax_master_amount_array[i]) /100;
                total_tax=+parseFloat(total_tax).toFixed(2)+ +parseFloat(exclusive_tax).toFixed(2);
            } //End if(tax_master_type_array[i]=="Percentage")
            else
            {
              total_tax=+total_tax+ +tax_master_amount_array[i];
            }
            sub=+sub+ +amt[i];
        } //End for(var i=0;i<tax_master_amount_array.length;i++)

        sub=+sub+ +total_tax;
        $(".total-tax").show();
     } 
     else if(x=="Inclusive")
     {
        for(var i=0;i<amt.length;i++){
          if(tax_master_type_array[i]=="Percentage")
          {
              var tax_rate=100+ +(parseFloat(tax_master_amount_array[i]));
              var inclusive_tax=+(amt[i] * +tax_master_amount_array[i]/ +tax_rate);
              total_tax=+parseFloat(total_tax).toFixed(2)+ +parseFloat(inclusive_tax).toFixed(2);
          } //End  if(tax_master_type_array[i]=="Percentage")
          else
          {
            total_tax=+total_tax+ +tax_master_amount_array[i];
          }
          sub=+sub+ +amt[i];
        } //End for(var i=0;i<tax_master_amount_array.length;i++)
        $(".total-tax").show();
     }
     else
     {
      for(var i=0;i<amt.length;i++){
        sub =sub+ +amt[i];
        total_tax=0;
      }
     
      $(".total-tax").hide();
     }
     sub=sub+ +total_other_charges;
     $("#total_tax").val(total_tax);
     $("#total").val(sub);
     $.ajax({
        type:  "POST",
        url: sites_url+"/merchant/loadPrettyPrice",
        data: {total_tax:total_tax,sub:sub},
        success: function(result)
        {
          var opts = $.parseJSON(result);
          $("#total_tax_pretty").val(opts['total_tax']);
          $("#total_pretty").val(opts['sub']);
        },
    });
  }

  function item_change(x)
  {
    var i;
    var sub=0;
    var total_tax=0;  
    var total=0;  
    var total_other_charges=$("#total_other_charges").val();

    var tax_name=$("#tax_name").val();
   
    var qty = $('#qty'+x).val();
    var unit_price = $('#unit_price'+x).val();
    
    var tax = $('#tax_master_name'+x).val();
    var tax_type   = tax.split(" ")[1];
    var tax_amount = tax.split(" ")[0];
    
    var amount=parseFloat(qty*unit_price);
    $("#amount"+x).val(amount);

    var amt=Array();
    $('input[name="amount[]"]').each(function(){
        amt.push($(this).val());
    });
   
    var tax_master_type_array=Array();
    var tax_master_amount_array=Array();

    $('select[name="tax_master_name[]"]').each(function(){
      var this_val=$(this).val();
      var this_type   = this_val.split(" ")[1];
      var this_amount = this_val.split(" ")[0];
      tax_master_type_array.push(this_type);
      tax_master_amount_array.push(this_amount);
    });
    
    if(tax_name=="Exclusive")
    {
      for(var i=0;i<amt.length;i++){
        if(tax_master_type_array[i]=="Percentage")
        {
          total_amount=+(+amt[i] * +tax_master_amount_array[i]) /100;
          total_tax=+total_tax+ +total_amount;
        }
        else
        {
          total_tax=+total_tax+ +tax_master_amount_array[i];
        }
        sub =sub+ +amt[i];
      }
      total=sub+ +total_tax+ +total_other_charges;
      $(".total-tax").show(); 
    }
    else if(tax_name=="Inclusive")
    {
      for(var i=0;i<amt.length;i++){

        if(tax_master_type_array[i]=="Percentage")
        {
          var tax_rate=100+ +(parseFloat(tax_master_amount_array[i]));
          var inclusive_tax=+(amt[i] * +tax_master_amount_array[i]/ +tax_rate);
              total_tax=+parseFloat(total_tax).toFixed(2)+ +parseFloat(inclusive_tax).toFixed(2);
        }
        else
        {
          total_tax=+total_tax+ +tax_master_amount_array[i];
        }
        sub =sub+ +amt[i];
      }
      total=sub+ +total_other_charges;
      $(".total-tax").show();
    }
    else
    {
      for(var i=0;i<amt.length;i++){
        sub =sub+ +amt[i];
      }
      total=sub+ +total_other_charges;
      total_tax=0;
      //$("#total_tax").val(0);
      $(".total-tax").hide();
    }
    $("#sub").val(sub);
    $("#total_tax").val(total_tax);
    $("#total").val(total);

    $.ajax({
        type:  "POST",
        url: sites_url+"/merchant/loadPrettyPrice",
        data: {sub:sub,total_tax:total_tax,total:total},
        success: function(result)
        {
          var opts = $.parseJSON(result);
          $("#sub_pretty").val(opts['sub']);
          $("#total_tax_pretty").val(opts['total_tax']);
          $("#total_pretty").val(opts['total']);
        },
    });
  }

  $("#stock_switch").on("click", function (){ 
      var total_other_charges=$("#total_other_charges").val();
      var total=$("#total").val();
      if($(this).prop("checked") == true)
      {
        $("#table1").show();
        $("#other_charges_status").val(1);
        $(".total-other-charges").show();
        $("#total").val(total);
      }
      else
      {
        $("#table1").hide();
        $("#other_charges_status").val(0);
        $(".total-other-charges").hide();
        total=+total- +total_other_charges;
        $("#total").val(total);
      }
      $('input[name*="other_charges_amount[]"]').val(0);
      $('input[name*="sub_total[]"]').val(0);
      
      $.ajax({
          type:  "POST",
          url: sites_url+"/merchant/loadPrettyPrice",
          data: {total:total,total_other_charges:0},
          success: function(result)
          {
            var opts = $.parseJSON(result);
            $("#total_other_charges_pretty").val(opts['total_other_charges']);
            $("#total_pretty").val(opts['total']);
          },
      });
      $("#total_other_charges").val(0);
  });

  function ingredientsvalue(id,index)
  {
    var e = document.getElementById("ingredients"+index);
    var strUser = e.options[e.selectedIndex].value;
   
    if(strUser)
    {
      $.ajax(
      {
        type:  "POST",
        url: sites_url+"/merchant/loadUnit",
        data: {id:id},

        success: function(result)
        {
          $("#units"+index).html(" ");
          var opts = $.parseJSON(result);

          $.each(opts, function(i,d) 
          { 
            $.each(d, function(k,v) 
            { 
              if(+v!='')
              {
                $('#units'+index).append('<option value="'+ k+'">' +v + '</option>');
              }
            });
          });
        },
        error:function(data)
        {
          alert("error");
        }
      }); 
    }
  }

  //Page Validation  
  function Function_qty(x,e)
  {
    var str=document.getElementById('qty'+x).value;

    //for numeric and dot value only
    if((e.keyCode < 48) || (e.keyCode > 57))
    {
      e.preventDefault();      
      return false;
    }
    
    if (str.length>3)
    { 
      e.preventDefault();      
      return false;
    }
  }
  function Function_unit_price(x,e)
  {
    var str=document.getElementById('unit_price'+x).value;

    //for numeric and dot value only
    if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46))
    {
      e.preventDefault();      
      return false;
    }
    // for first character dot not allowed
    if ((str.length==0) && (e.keyCode==46))
    { 
      e.preventDefault();      
      return false;
    }
    //for only single dot allowed in string
    if (e.keyCode === 46 && str.split('.').length > 1) 
    {
      e.preventDefault();
      return false;
    }
  }
  function Function_tax_amount(x,e)
  {
    var str=document.getElementById('other_charges_amount'+x).value;

    //for numeric and dot value only
    if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46))
    {
      e.preventDefault();      
      return false;
    }
    // for first character dot not allowed
    if ((str.length==0) && (e.keyCode==46))
    { 
      e.preventDefault();      
      return false;
    }
    //for only single dot allowed in string
    if (e.keyCode === 46 && str.split('.').length > 1) 
    {
      e.preventDefault();
      return false;
    }
  }
</script>