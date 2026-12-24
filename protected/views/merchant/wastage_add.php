<?php $website_date_picker_format=yii::app()->functions->getOptionAdmin('website_date_picker_format'); ?>

<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="
      <?php echo Yii::app()->request->baseUrl; ?>/merchant/Wastage/Do/Add" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-plus"></i>
      </span>
      <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/Wastage" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-list"></i>
      </span>
      <?php echo Yii::t("default","List")?>
    </a>
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<?php $merchant_id=Yii::app()->functions->getMerchantID(); ?>

<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Wastage Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','wastageAdd'); ?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:""); 
              echo CHtml::hiddenField('rowid',isset($_GET['rowid'])?$_GET['rowid']:"");                           
              $date = date("Y-m-d");
          ?>
          <?php if(!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/Wastage/Do/Add"); ?>
          <?php endif; ?>
          <?php 
            if (isset($_GET['id']))
            {
              if (!$data=Yii::app()->functions->getWastageDataId($_GET['id']))
              {
                echo "<div class=\"uk-alert uk-alert-danger\">".
                Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                return ;
              }
              if($website_date_picker_format=="Y-MM-DD" && isset($data['wastage_date']))
              {
                $formatdate = date("Y-m-d",strtotime($data['wastage_date'])); 
              } 
              else if($website_date_picker_format=="MM-DD-Y") 
              {
                $formatdate = date("m-d-Y",strtotime($data['wastage_date'])); 
              }
              else if($website_date_picker_format=="DD-MM-Y") 
              {
                $formatdate = date("d-m-Y",strtotime($data['wastage_date'])); 
              }
              else if($website_date_picker_format=="Y-MMM-D") 
              {
                $formatdate = date("Y-M-d",strtotime($data['wastage_date'])); 
              }
              else if($website_date_picker_format=="MMM DD, Y") 
              {
                $formatdate = date("M d, Y",strtotime($data['wastage_date'])); 
              }
            }
            else
            {
              if($website_date_picker_format=="Y-MM-DD")
              {
                $formatdate = date("Y-m-d"); 
              } 
              else if($website_date_picker_format=="MM-DD-Y") 
              {
                $formatdate = date("m-d-Y"); 
              }
              else if($website_date_picker_format=="DD-MM-Y") 
              {
                $formatdate = date("d-m-Y"); 
              }
              else if($website_date_picker_format=="Y-MMM-D") 
              {
                $formatdate = date("Y-M-d"); 
              }
              else if($website_date_picker_format=="MMM DD, Y") 
              {
                $formatdate = date("M d, Y"); 
              }
            }
            
          ?>
          <div class="row">
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                    <div class="form-group">
                        <label class="control-label">
                        <?php echo Yii::t("default","Wastage Date")?>
                        </label> 
                        <?php 
                        echo CHtml::hiddenField('wastage_date',isset($data['wastage_date'])?$data['wastage_date']:$date,array('id'=>"wastage_date"));
                        echo CHtml::textField('wastage_date_value',$formatdate,
                        array(  'data-validation'=>"required",
                                'class'=>"form-control date-inputmask",'id'=>"wastage_date_value",'oninput'=>"get_wastage_date()"))
                        ?>
                    </div> 
                    <div class="row">
                      <div class="col-lg-12">
                        <div class="card">
                          <div class="card-body">
                            <div class="table-responsive m-t-20">
                            <?php $wastage_x=0;
                             $wastage_json=isset($data['wastage_json'])?(array)json_decode($data['wastage_json']):false;
                             $wastage_result=array();
                             if($wastage_json){
                                foreach ((array)$wastage_json as $key => $value){
                                  $wastage_result[$key]['ingredients_id']    = $value->ingredients_id;
                                  $wastage_result[$key]['ingredients_unit'] = $value->ingredients_unit;
                                  $wastage_result[$key]['wastage_qty']       = $value->wastage_qty;
                                  $wastage_result[$key]['kitchen_id']        = $value->kitchen_id;
                                  $wastage_result[$key]['chef_id']           = $value->chef_id;
                                  $wastage_result[$key]['wastage_note']      = $value->wastage_note;
                                }  
                              }
                            ?>
                             <table id="table-wastage" class="table nowrap stylish-table table-shipping-rates">
                                <thead>
                                  <tr>
                                    <th><?php echo t("Ingredient Name"); ?></th>
                                    <th><?php echo t("Unit"); ?></th>
                                    <th><?php echo t("Quantity"); ?></th>
                                    <th><?php echo t("Kitchen"); ?></th>
                                    <th><?php echo t("Chef"); ?></th>
                                    <th><?php echo t("Description"); ?></th>
                                    <th><?php echo t("Action"); ?></th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <!--<tr class='shipping-row-wastage'></tr>-->
                               <?php if (is_array($wastage_result) && count($wastage_result)>=1){ 
                                 foreach((array)$wastage_result as $key=>$value){ 
                                   if($_GET['rowid']==$wastage_x)
                                   {
                                   ?> 
                                      <tr class="shipping-row-wastage-<?php echo $wastage_x; ?>" id="<?php echo $wastage_x; ?>">
                                        <td class="shipping-col-1">
                                            <?php echo CHtml::dropDownList('wastage_ingredients[]',isset($value['ingredients_id'])?$value['ingredients_id']:"", (array)Yii::app()->functions->getIngredientsEntry($merchant_id), array('class'=>'select2 form-control','prompt' => "Select Ingredients",'required'=>"required", 'id'=>"wastage_ingredients_$wastage_x",'onchange'=>"ingredients_unit(this.value,$wastage_x)",'style'=>"width:100%")) ?>
                                        </td>
                                        <td class="shipping-col-2"> 
                                          <?php
                                            if($value['ingredients_unit']){
                                              echo CHtml::dropDownList('wastage_units[]',isset($value['ingredients_unit'])?$value['ingredients_unit']:"",(array)Yii::app()->functions->getUnitIngredients($value['ingredients_unit'],$merchant_id), array('class'=>'select2 form-control', 'id'=>"wastage_units_$wastage_x", 'required'=>"required",'style'=>"width:100%"));
                                            }
                                            else {
                                              $opt[0]="Select Unit Types";
                                              echo CHtml::dropDownList('wastage_units[]',"",$opt, array('class'=>'select2 form-control', 'id'=>"wastage_units_$wastage_x", 'required'=>"required",'style'=>"width:100%"));
                                            }
                                          ?>
                                        </td>
                                        <td class="shipping-col-3">
                                            <?php echo CHtml::textField('wastage_qty[]',isset($value['wastage_qty'])?$value['wastage_qty']:"0", array('class'=>"form-control", "placeholder"=>t("Number of items"), 'id'=>"wastage_qty_$wastage_x",'onkeypress'=>"Wastage_qty_validation($wastage_x,event)"))?>
                                        </td>
                                        <td class="shipping-col-4">
                                            <?php echo CHtml::dropDownList('wastage_kitchen[]',isset($value['kitchen_id'])?$value['kitchen_id']:"", (array)Yii::app()->functions->getKitchenAllocationName($merchant_id), array('class'=>'select2 form-control','prompt' => "Select Kitchen", 'id'=>"wastage_kitchen_$wastage_x",'onchange'=>"kitchen_chefdata(this.value,$wastage_x)")) ?>
                                        </td>
                                        <td class="shipping-col-5">
                                            <?php 
                                              if($value['chef_id']){
                                                echo CHtml::dropDownList('wastage_chef[]',isset($value['chef_id'])?$value['chef_id']:"",(array)Yii::app()->functions->staffCategory($value['chef_id'],'Chef'), array('class'=>'select2 form-control', 'id'=>"wastage_chef_$wastage_x"));  
                                              }
                                              else {
                                                $opt_chef[0]="Select Chef";
                                                echo CHtml::dropDownList('wastage_chef[]',"",$opt_chef, array('class'=>'select2 form-control', 'id'=>"wastage_chef_$wastage_x"));  
                                              }  
                                            ?>                                          
                                            </td>
                                        <td class="shipping-col-6">
                                            <?php echo CHtml::textField('wastage_note[]',isset($value['wastage_note'])?$value['wastage_note']:"", array('class'=>"form-control", "placeholder"=>t("Description"), 'id'=>"wastage_note_$wastage_x")); ?>
                                        </td>
                                        <td>
                                        <?php if(!$wastage_x==0){ ?>
                                            <a href="javascript:;" class="wastage-remove" data-id="<?php echo $wastage_x; ?>" ><i class="fa fa-times"></i></a>
                                        <?php } ?>
                                        </td>
                                      </tr>
                                 <?php  } else { ?>
                                  <tr class="shipping-row-wastage-<?php echo $wastage_x; ?>" id="<?php echo $wastage_x; ?>" style="display:none;">
                                        <td class="shipping-col-1">
                                            <?php echo CHtml::dropDownList('wastage_ingredients[]',isset($value['ingredients_id'])?$value['ingredients_id']:"", (array)Yii::app()->functions->getIngredientsEntry($merchant_id), array('class'=>'select2 form-control','prompt' => "Select Ingredients",'required'=>"required", 'id'=>"wastage_ingredients_$wastage_x",'onchange'=>"ingredients_unit(this.value,$wastage_x)")) ?>
                                        </td>
                                        <td class="shipping-col-2"> 
                                          <?php
                                            if($value['ingredients_unit']){
                                              echo CHtml::dropDownList('wastage_units[]',isset($value['ingredients_unit'])?$value['ingredients_unit']:"",(array)Yii::app()->functions->getUnitIngredients($value['ingredients_unit'],$merchant_id), array('class'=>'select2 form-control', 'id'=>"wastage_units_$wastage_x", 'required'=>"required"));
                                            }
                                            else {
                                              $opt[0]="Select Unit Types";
                                              echo CHtml::dropDownList('wastage_units[]',"",$opt, array('class'=>'select2 form-control', 'id'=>"wastage_units_$wastage_x", 'required'=>"required"));
                                            }
                                          ?>
                                        </td>
                                        <td class="shipping-col-3">
                                            <?php echo CHtml::textField('wastage_qty[]',isset($value['wastage_qty'])?$value['wastage_qty']:"0", array('class'=>"form-control", "placeholder"=>t("Number of items"), 'id'=>"wastage_qty_$wastage_x",'onkeypress'=>"Wastage_qty_validation($wastage_x,event)"))?>
                                        </td>
                                        <td class="shipping-col-4">
                                            <?php echo CHtml::dropDownList('wastage_kitchen[]',isset($value['kitchen_id'])?$value['kitchen_id']:"", (array)Yii::app()->functions->getKitchenAllocationName($merchant_id), array('class'=>'select2 form-control','prompt' => "Select Kitchen", 'id'=>"wastage_kitchen_$wastage_x",'onchange'=>"kitchen_chefdata(this.value,$wastage_x)",'style'=>"width:100%")) ?>
                                        </td>
                                        <td class="shipping-col-5">
                                            <?php 
                                              if($value['chef_id']){
                                                echo CHtml::dropDownList('wastage_chef[]',isset($value['chef_id'])?$value['chef_id']:"",(array)Yii::app()->functions->staffCategory($value['chef_id'],'Chef'), array('class'=>'select2 form-control', 'id'=>"wastage_chef_$wastage_x" ,'style'=>"width:100%"));  
                                              }
                                              else {
                                                $opt_chef[0]="Select Chef";
                                                echo CHtml::dropDownList('wastage_chef[]',"",$opt_chef, array('class'=>'select2 form-control', 'id'=>"wastage_chef_$wastage_x",'style'=>"width:100%"));  
                                              }  
                                            ?>                                          
                                            </td>
                                        <td class="shipping-col-6">
                                            <?php echo CHtml::textField('wastage_note[]',isset($value['wastage_note'])?$value['wastage_note']:"", array('class'=>"form-control", "placeholder"=>t("Description"), 'id'=>"wastage_note_$wastage_x")); ?>
                                        </td>
                                        <td>
                                        <?php if(!$wastage_x==0){ ?>
                                            <a href="javascript:;" class="wastage-remove" data-id="<?php echo $wastage_x; ?>" ><i class="fa fa-times"></i></a>
                                        <?php } ?>
                                        </td>
                                      </tr>
                                 <?php }
                                 $wastage_x++; }  } else { ?>
                                  <tr class="shipping-row-wastage-0" id="0">
                                    <td class="shipping-col-1">
                                        <?php echo CHtml::dropDownList('wastage_ingredients[]',isset($value['ingredients_id'])?$value['ingredients_id']:"", (array)Yii::app()->functions->getIngredientsEntry($merchant_id), array('class'=>'select2 form-control','prompt' => "Select Ingredients",'required'=>"required", 'id'=>"wastage_ingredients_0",'onchange'=>"ingredients_unit(this.value,0)",'style'=>"width:100%")) ?>
                                    </td>
                                    <td class="shipping-col-2"> 
                                      <?php
                                        if($value['ingredients_unit']){
                                          echo CHtml::dropDownList('wastage_units[]',isset($value['ingredients_unit'])?$value['ingredients_unit']:"",(array)Yii::app()->functions->getUnitIngredients($value['ingredients_unit'],$merchant_id), array('class'=>'select2 form-control', 'id'=>'wastage_units_0', 'required'=>"required",'style'=>"width:100%"));
                                        }
                                        else {
                                          $opt[0]="Select Unit Types";
                                          echo CHtml::dropDownList('wastage_units[]',"",$opt, array('class'=>'select2 form-control', 'id'=>'wastage_units_0', 'required'=>"required",'style'=>"width:100%"));
                                        }
                                      ?>
                                    </td>
                                    <td class="shipping-col-3">
                                        <?php echo CHtml::textField('wastage_qty[]',isset($value['wastage_qty'])?$value['wastage_qty']:"0", array('class'=>"form-control", "placeholder"=>t("Number of items"), 'id'=>"wastage_qty_0",'onkeypress'=>"Wastage_qty_validation(0,event)"))?>
                                    </td>
                                    <td class="shipping-col-4">
                                        <?php echo CHtml::dropDownList('wastage_kitchen[]',isset($value['kitchen_id'])?$value['kitchen_id']:"", (array)Yii::app()->functions->getKitchenAllocationName($merchant_id), array('class'=>'select2 form-control','prompt' => "Select Kitchen", 'id'=>"wastage_kitchen_0",'onchange'=>"kitchen_chefdata(this.value,0)",'style'=>"width:100%")) ?>
                                    </td>
                                    <td class="shipping-col-5">
                                        <?php 
                                          if($value['chef_id']){
                                            echo CHtml::dropDownList('wastage_chef[]',isset($value['chef_id'])?$value['chef_id']:"",(array)Yii::app()->functions->staffCategory($value['chef_id'],'Chef'), array('class'=>'select2 form-control', 'id'=>"wastage_chef_0",'style'=>"width:100%"));  
                                          }
                                          else {
                                            $opt_chef[0]="Select Chef";
                                            echo CHtml::dropDownList('wastage_chef[]',"",$opt_chef, array('class'=>'select2 form-control', 'id'=>"wastage_chef_0",'style'=>"width:100%"));  
                                          }  
                                        ?>                                          
                                    </td>
                                    <td class="shipping-col-6">
                                        <?php echo CHtml::textField('wastage_note[]',isset($value['wastage_note'])?$value['wastage_note']:"", array('class'=>"form-control", "placeholder"=>t("Description"), 'id'=>"wastage_note_0")); ?>
                                    </td>
                                    <!--<td>
                                        <a href="javascript:;" class="wastage-remove" data-id="0" ><i class="fa fa-times"></i></a>
                                    </td>-->
                                  </tr>
                                  <?php }
                                ?>
                                </tbody>
                                <?php if (!isset($_GET['id'])):?>
                                <tfoot>
                                    <tr>
                                      <td><a class="btn btn-info waves-effect waves-light addmore-wastage" accesskey="i" href="javascript:;" >+<?php echo t("Add More Wastage")?></a></td>
                                      <td colspan="6"></td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                             </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-actions">
                      <div class="row">
                        <div class="col-md-offset-3 col-md-12">
                          <input type="submit" value="
                          <?php echo Yii::t("default","Save")?>" class="btn btn-success">
                        </div>
                      </div>
                    </div> 
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div> 
  </div>
</div>  
<script type="text/javascript">
  function get_wastage_date()
  {
    var website_date_picker_format='<?php echo $website_date_picker_format; ?>';

    var wastage_format_date=$("#wastage_date_value").val();
     if(website_date_picker_format=='DD-MM-Y')
     {
       var wastage_date = wastage_format_date.split("-").reverse().join("-");
     }
     else
     {
       var wastage_date=moment(wastage_format_date).format('YYYY-MM-DD');
     }
    $("#wastage_date").val(wastage_date);
  }
  function Wastage_qty_validation(x,e)
  {
    var str=document.getElementById('wastage_qty_'+x).value;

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

