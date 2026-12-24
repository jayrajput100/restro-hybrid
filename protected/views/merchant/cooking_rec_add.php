<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/CookingReceipee/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/CookingReceipee" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
  <div class="spacer"></div>

  <div id="error-message-wrapper"></div>
  <?php $merchant_id=Yii::app()->functions->getMerchantID(); ?>
  <?PHP $website_time_picker_format=Yii::app()->functions->getOption("website_time_picker_format",$merchant_id); ?>
  <?php
    $currentDate       = date(DATE_RFC822);
    $timezone          = Yii::app()->functions->getOption("merchant_timezone", $merchant_id);
    $getBizztimezone   = Yii::app()->functions->getBusinnesHours($merchant_id);
    $time_format       = Yii::app()->functions->getOptionAdmin("website_time_picker_format");
    $website_timezone  = Yii::app()->functions->getOptionAdmin("website_timezone");
    $mt_timezone       = Yii::app()->functions->getOption("merchant_timezone",$merchant_id);
    $currentDateTime   = FormatDateTime($currentDate);
    $currentDateFormat = Yii::app()->functions->translateDate($currentDateTime);
  ?>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Cooking Recipe Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','cookingReceipeeAdd')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/CookingReceipee/Do/Add")?>
          <?php endif; ?>
          <?php
          if (isset($_GET['id']))
          {
            if (!$data=Yii::app()->functions->getCookingRec($_GET['id']))
            {
              echo "<div class=\"uk-alert uk-alert-danger\">".
              Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
              return ;
            }
          }
          ?>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Cooking Recipe Name")?>
          </label>
          <?php echo CHtml::textField('recipee_name', isset($data['receipee_name'])?stripslashes($data['receipee_name']):"", array('class'=>'form-control form-control','data-validation'=>"required")) ?>
        </div>
        <div class="form-group">
          <label class="m-t-20">Estimate Preparing Time</label>
          <div class="input-group">
            <?php 
                echo CHtml::textField('recipe_prepare_time',isset($data['preparing_time'])?$data['preparing_time']:"",
                array('class'=>"form-control time-inputmask", 'placeholder'=>Yii::t("default","Recipe Prepare Time")));  
            ?>
            <!-- <?php
            echo CHtml::textField('timepicker',isset($data['preparing_time'])?stripslashes($data['preparing_time']):"",array('class'=>"form-control"));
            ?> 
            <div class="input-group-append">
              <span class="input-group-text"><i class="fa fa-clock-o"></i></span>
            </div> -->
          </div>
        </div>
        <div class="form-group">
          <label class="form-label semibold"><?php echo Yii::t("default","Unit Category")?></label>
          <?php
          echo CHtml::dropDownList('unit_category',isset($data['unit_category_id'])?$data['unit_category_id']:"",
            (array)Yii::app()->functionsaddon->unitCategory(),
            array('onchange'=> "unit_master(this.value)",'class'=>'form-control','prompt'=>"Select Unit Category",'data-validation'=>"required"))?>
          </div>

          <div class="form-group">
            <label class="form-label semibold"><?php echo Yii::t("default","Unit Name")?></label>
            <?php
            echo CHtml::dropDownList('unit_name',isset($data['unit_master_id'])?$data['unit_master_id']:"",
              (array)Yii::app()->functionsaddon->unitmaster($data['unit_category_id']),
              array('class'=>'form-control','prompt'=>"Select Unit Name",'data-validation'=>"required"))?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Net Content Type")?>
            </label>
            <?php echo CHtml::textField('net_content_type', isset($data['net_content_type'])?stripslashes($data['net_content_type']):"", array('class'=>'form-control','onkeypress'=>"content_type(event)",'data-validation'=>"required")) ?>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex no-block">
                    <h4 class="card-title"><?php echo t("Ingridents List")?></h4>
                  </div>
                  <div class="table-responsive m-t-20">
                    <table id="ingridents_list" class="table nowrap stylish-table table-shipping-rates">
                      <thead>
                        <tr>
                          <th><?php echo t("Optional / Mandatory")?></th>
                          <th><?php echo t("Ingredients")?></th>
                          <th><?php echo t("Units")?></th>
                          <th><?php echo t("Qty")?></th>
                          <th><?php echo t("Action")?></th>
                          <th><?php echo t("Calories")?></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $x=0;
                        $item_json = isset($data['ingridents_json'])?(array)json_decode($data['ingridents_json']):false;

                        if($item_json)
                        {
                          $result = array();

                          foreach ($item_json as $key => $value)
                          {
                            $result[$key]['ingredients'] = $value->ingredients;
                            $result[$key]['units']       = $value->units;
                            $result[$key]['qty']         = $value->qty;
                            $result[$key]['nutri_cal']   = $value->nutri_cal;
                            $result[$key]['required']    = $value->required;
                            $result[$key]['unit_id']     = $value->unit_id;
                          }
                        }
                        ?>
                        <?php if (is_array($result) && count($result)>=1){?>
                          <?php foreach($result as $key=>$value){?>
                            <tr class="shipping-row-<?php echo $x; ?>" id="<?php echo $x; ?>">
                              <td class="shipping-col-1">
                                <?php echo CHtml::dropDownList('require_val[]',isset($value['required'])?$value['required']:"", (array)Yii::app()->functions->getRequiredStatusList(),array('class'=>'form-control', 'id'=> "require_chk_".$x,'data-validation'=>'required')); ?>
                              </td>
                              <td class="shipping-col-2">
                                <?php echo CHtml::dropDownList('ingredients[]', isset($value['ingredients'])?$value['ingredients']:"",(array) Yii::app()->functions->getIngredientsEntry($merchant_id), array('id'=> "ingredients".$x, 'onchange'=> "js:ingredientsvalue(this.value, $x )", 'class'           => "select2 form-control", 'prompt' => "Select Ingredients", 'data-validation' => "required")); ?>
                              </td>
                              <td class="shipping-col-3">
                                <?php
                                if($value['units'])
                                {
                                  echo CHtml::dropDownList('units[]', isset($value['units'])?$value['units']:"",(array)Yii::app()->functions->getUnitTypesData(Yii::app()->functions->getCatId($value['ingredients'],$merchant_id),$merchant_id),array('class'=>'form-control','id'=>'units'.$x,'onchange'=>"js:ingredientsweight(this.value, $x )",'data-validation'=>"required"));
                                }
                                else
                                {
                                  $opt[0]="Select Unit"; echo CHtml::dropDownList('units[]',"",$opt, array('class'=>'form-control', 'id'=>'units'.$x, 'data-validation'=>"required"));
                                }
                                ?>
                              </td>
                              <td class="shipping-col-4">
                                <?php echo CHtml::textField('qty[]'.$x, isset($value['qty'])?$value['qty']:"", array('class'=>"form-control numeric_only", 'data-validation'=>"required", 'id'=>"qty".$x, 'onkeypress'=>"ingredients_qty($x,event)","placeholder"=>t("number of items"),'onblur'=>"nutricalc_by_weight($x,event)"))?>
                              </td>
                              <td>
                                <?php if ($x!=0):?>
                                  <a class="cooking-rec-remove" data-id="<?php echo $x?>"><i class="fa fa-times"></i></a>
                                <?php endif; ?>
                              </td>
                              <td class="shipping-col-4">
                                <?php echo CHtml::textField('nutri_cal[]',isset($value['nutri_cal'])?$value['nutri_cal']:"", array('class'=>"form-control numeric_only",'id'=>"nutri_cal".$x))?>
                              </td>
                            </tr>
                            <?php $x++; ?>
                          <?php } ?>
                        <?php } else { ?>
                          <tr class="shipping-row-0" id="0">
                            <td class="shipping-col-1">
                              <?php echo CHtml::dropDownList('require_val[]',isset($value['required'])?$value['required']:"",(array)Yii::app()->functions->getRequiredStatusList(),array('class'=>'form-control','id'=> "require_chk_".$x,'data-validation'=>'required')); ?>
                            </td>
                            <td class="shipping-col-2">
                              <?php echo CHtml::dropDownList('ingredients[]', isset($value['ingredients'])?$value['ingredients']:"", (array)Yii::app()->functions->getIngredientsEntry($merchant_id), array('id'=>"ingredients".$x, 'onchange'=>"js:ingredientsvalue(this.value, $x )", 'class'=>"select2 form-control", 'data-validation' =>"required", 'prompt'          =>"Select Ingredients")); ?>
                            </td>
                            <td class="shipping-col-3">
                              <?php
                              if($value['units'])
                              {
                                echo CHtml::dropDownList('units[]', isset($value['units'])?$value['units']:"", (array)Yii::app()->functions->getUnitTypesData($merchant_id),array('class'=>'form-control','id'=>'units'.$x,'onchange'=>"js:ingredientsweight(this.value,$x)",'data-validation'=>"required"));
                              }
                              else
                              {
                                $opt[0]="Select Unit";
                                echo CHtml::dropDownList('units[]',"",$opt, array('class'=>'form-control', 'id'=>'units'.$x, 'data-validation'=>"required"));
                              }
                              ?>
                            </td>
                            <td class="shipping-col-4">
                              <?php echo CHtml::textField('qty[]', isset($value['qty'])?$value['qty']:"", array('class'=>"form-control", "placeholder"=>t("number of items"), 'id'=>"qty".$x, 'onkeypress'=>"ingredients_qty($x,event)", 'data-validation'=>"required",'onblur'=>"nutricalc_by_weight($x,event)"))?>
                            </td>
                            <td>
                              <?php if ($x!=0):?>
                                <a href="javascript:;" class="cooking-rec-remove" data-id="<?php echo $x; ?>" >
                                  <i class="fa fa-times"></i>
                                </a>
                              <?php endif;?>
                            </td>
                            <td class="shipping-col-4">
                              <?php echo CHtml::textField('nutri_cal[]',isset($value['nutri_cal'])?$value['nutri_cal']:"", array('class'=>"form-control numeric_only",'id'=>"nutri_cal".$x))?>
                            </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="4">
                            <a class="btn btn-info waves-effect waves-light add_ingridents_list" accesskey="i" href="javascript:;" >+<?php echo t("Add Another Items")?>
                          </a>
                        </td>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Total Calories")?>
        </label>
        <?php echo CHtml::textField('total_calories',isset($data['total_calories'])?$data['total_calories']:"", array('class'=>"form-control",'id'=>"total_calories"))?>
      </div>
      <div class="row">
        <div class="col-lg-12 portlets ui-sortable">
          <div class="form-group">
            <label class="control-label"></label>
            <input type="submit"  accesskey="s" style="color:#fff;" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info btn-square form-control">
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
</div>
</div>

<script type="text/javascript">
  function ingredientsweight(id,index)
  {
    var qty = document.getElementById("qty"+index);
    var nutri_cal = document.getElementById("nutri_cal"+index);

    qty.value='';
    nutri_cal.value='';
  }

  function ingredientsvalue(id,index)
  {
    var e = document.getElementById("ingredients"+index);
    var strUser = e.options[e.selectedIndex].value;

    var qty = document.getElementById("qty"+index);
    var nutri_cal = document.getElementById("nutri_cal"+index);

    qty.value='';
    nutri_cal.value='';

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
  function unit_master(id)
  {
    $.ajax(
    {
      type:  "POST",
      url: sites_url+"/merchant/load_master_unit",
      data: {id:id},

      success: function(result)
      {
        $("#unit_name").html(" ");
        var opts = $.parseJSON(result);
        $.each(opts, function(k,v)
        {
          if(+v!='')
          {
            $('#unit_name').append('<option value="'+k+'">' +v + '</option>');
          }

        });
      },
      error:function(data)
      {
        alert("error");
      }
    });
  }
  function ingredients_qty(x,e)
  {
    var str=document.getElementById('qty'+x).value;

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
    function content_type(e)
    {
      var str=document.getElementById('net_content_type').value;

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
    function nutricalc_by_weight(x,e)
    {
      var ingred_val=$.trim(document.getElementById('ingredients'+x).value);
      var units_val=$.trim(document.getElementById('units'+x).value);
      var qty_val=$.trim(document.getElementById('qty'+x).value);

      if((empty(ingred_val)) || (ingred_val<1))
      {
        alert('Enter ingredients value ');
        return;
      }
      else if((empty(units_val)) || (units_val<1))
      {
        alert('Enter units value ');
        return;
      }
      else if((empty(qty_val)) || (qty_val<1))
      {
        alert('Enter qty value ');
        return;
      }

      var ingred_weight;
      var ingred_unit;
      var ingred_calories;
      var is_countable;
      var countable_weight;

      var unit_master_id;
      var unit_name;
      var base_conversion;
      var base_map;
      var unit_category_id;

      var final_calories=0;

      $.ajax(
      {
        type:  "POST",
        url: sites_url+"/merchant/load_nutrition_json",
        data:
        {
          ingred_val:ingred_val,
          units_val:units_val,
          qty_val:qty_val,
        },
        async: false,
        success: function(data)
        {
          data=$.parseJSON(data); 
          //---Start---Ingredients Table Data------------
          ingred_weight=data.ingredients.ingred_weight;
          ingred_unit=data.ingredients.unit_id;
          is_countable=data.ingredients.is_countable;
          countable_weight=data.ingredients.countable_weight;

          $.each(JSON.parse(data.ingredients.nutri_json_from_user),function(k,v)
          {
            if(k=='calories')
            {
              ingred_calories=v;
            }
          });

          //---End-----Ingredients Table Data------------
          unit_master_id=data.unit_master.unit_master_id;
          unit_name=data.unit_master.unit_name;
          base_conversion=data.unit_master.base_conversion;
          base_map=data.unit_master.base_map;
          unit_category_id=data.unit_master.unit_category_id;

          if(ingred_unit==unit_category_id)
          {
            if( (is_countable>0) && (countable_weight>0))
            {
              var total_countable_gram=countable_weight*qty_val;
              var count_qty_val=qty_val*100;

              var countable_final_calories=((qty_val*ingred_calories)/base_conversion);

              final_calories=((qty_val*ingred_calories)/base_conversion);

              var final_calories=total_countable_gram*countable_final_calories/count_qty_val;
            }
            else
            {
              final_calories=((qty_val*ingred_calories)/base_conversion);
            }
          }
          document.getElementById('nutri_cal'+x).value=final_calories;

          var tot_val=0;

          $('input[name="nutri_cal[]"]').map(function ()
          {
            tot_val = +tot_val+  +this.value;
          }).get();

          document.getElementById('total_calories').value=tot_val;
        },
        error:function(data)
        {
          alert(data);
        }
      });
    }
  </script>
