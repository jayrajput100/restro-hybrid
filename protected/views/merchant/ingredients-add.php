<?php
$merchant_id=Yii::app()->functions->getMerchantID(); 
$Weight= array( 'SelectWeight' => "Select Weight", '100 g' => "100 g", '100 ml' => "100 ml" ); 
?>
<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/ingredients/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/ingredients" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/ingredients/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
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
          <?php echo CHtml::hiddenField('action','AddIngredients')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/ingredients/Do/Add")?>
          <?php endif;?>
          <?php echo CHtml::hiddenField('food_id','')?>
          <?php 
          if (isset($_GET['id']))
          {
            if (!$data=Yii::app()->functions->getAllDataIngridentsById($_GET['id']))
            {
              echo "<div class=\"uk-alert uk-alert-danger\">".
              Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
              return ;
            } 
          }
          ?>
          <?php if ( Yii::app()->functions->multipleField()==2):?>
          <?php Widgets::multipleFields(array('ingredients name'),array('ingredients_name'),$data,array(true));?>
          <div class="spacer"></div>
          <?php else :?>
            <div class="form-group">
              <label class="form-label semibold">
                <?php echo Yii::t("default","Ingredients Weight Unit")?>
              </label>
              <?php echo CHtml::dropDownList('unit_id', isset($data['unit_id'])?$data['unit_id']:"", (array)Yii::app()->functions->getUnitCategoryIngredients($merchant_id), array('class'=>'form-control', 'prompt'=>"Select Unit Category", 'data-validation'=>"required",'onchange'=>'dd_onchange_ing_unit(this.value)'))?>
            </div>
            <div class="form-group">
              <label class="control-label">
                <?php echo Yii::t("default","Ingredients Name")?>
              </label>
              <?php echo CHtml::textField('ingredients_name',isset($data['ingredients_name'])?$data['ingredients_name']:"",array('class'=>'form-control','data-validation'=>"required"))?>
              <input id="food_auto_id" name="food_auto_id" type="hidden">
              <?php echo CHtml::hiddenField('arr_nutrition_json',$data['nutri_json_from_api'])?>
            </div>
          <?php endif;?>
          <div class="form-group">
            <label class="control-label">
              <?php echo Yii::t("default","Ingredients Weight(Per 100g/ml)")?>
            </label>
            <?php 
            if((isset($data['unit_id'])) && (isset($data['ingred_weight'])))
            {
              if($data['unit_id']==1)
              {
                unset($Weight["100 ml"]); 
              }
              else if($data['unit_id']==2)
              {
                unset($Weight["100 g"]);  
              }
              else if($data['unit_id']==3)
              {
                unset($Weight["100 ml"]); 
              }  
            }
            ?>
            <?php echo CHtml::dropDownList('dd_weight_list',isset($data['ingred_weight'])?$data['ingred_weight']:"",$Weight,array('class'=>'form-control','data-validation'=>'required','onchange'=>'dd_onchange_weight(this.value)')); ?>
          </div>
          <div class="form-group" id="div_unit_weight">
            <label class="form-label semibold">
              <?php echo Yii::t("default","Countable Unit Weight(in gram)")?>
            </label>
            <?php echo CHtml::textField('unit_weight_countable',isset($data['countable_weight'])?$data['countable_weight']:"",array('class'=>'form-control','onkeypress'=>"number_with_dot(event)",'maxlength'=>"5"))?>
          </div>
          <div class="form-group">
            <label class="control-label">
              <?php echo Yii::t("default","Status")?>
            </label>
            <?php echo CHtml::dropDownList('status',isset($data['status'])?$data['status']:"",(array)statusList(),array('class'=>'form-control','data-validation'=>"required"))?>
          </div>
          
          <div id="nutrition_value">
            <table class="fatsecret_nutrition_table" >
              <?php 
              if(isset($data['nutri_json_from_user']))
              {
                foreach (json_decode($data['nutri_json_from_user']) as $key => $value) 
                { 
                  ?>
                  <tr>
                    <td>
                      <?php print_r($key); ?>
                    </td>
                    <td>
                      <input type="text" name="nutri_array[<?php print_r($key); ?>]" value="<?php print_r($value); ?>" class="form-control numeric_only">
                    </td>
                  </tr>
                  <?php 
                } 
              }?>  
            </table>
          </div>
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
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script>
  $(document).ready(function()
  {
    $('#div_unit_weight').hide();

    var units_id=$('#unit_id').val();
    
    if(units_id==1)
    {
      $('#div_unit_weight').hide();
    }
    else if(units_id==2)
    {
      $('#div_unit_weight').hide();
    }
    else if(units_id==3)
    {
      $('#div_unit_weight').show();
    }

    $('#ingredients_name').autocomplete(
    {
      source: function(request, response) 
      {
        var loadmsg = 'Loading...';
      //loader(true,event,loadmsg);

      $('#dd_weight_list').empty();
      $('#nutrition_value').empty();

      $('#arr_nutrition_json').val('');

      $.ajax(
      {
        type: 'POST',
        dataType: 'json',
        url: sites_url+"/merchant/loadAutocompleteIngredients",
        //data: 'keyword='+request.term+',units_id='+units_id,
        data: {keyword: request.term},
        success: function(data) 
        {
          //loader(false,event,loadmsg);
          if(data!=0)
          {
            response( $.map( data, function( food ) 
            {
              return {label: food.food_name,value: food.food_name,ID:food.food_id}
            }));
          }
          else
          {
            //alert('No FoodItem Found');
            $('#dd_weight_list').empty();
            $('#nutrition_value').empty();

            $('#arr_nutrition_json').val('');
          }
        },
      });
    },
    minLength: 3,
    select: function (event, ui) 
    {
      var units_id=$('#unit_id').val();
      var loadmsg = 'Loading...';
      //loader(true,event,loadmsg);
      $.ajax(
      {
        type: 'POST',
        url: sites_url+"/merchant/getAutocompleteIngredients",
        data: 'food_id='+ui.item.ID,
        success: function(data) 
        {
          //loader(false,event,loadmsg);
          if(data!=0)
          {
            $("#food_id").val(ui.item.ID);
            data=JSON.parse(data);
            
            $('#dd_weight_list').empty();
            $('#dd_weight_list').append('<option value="">Select Weight</option>');

            $('#arr_nutrition_json').val('');

            $.each(data,function(k,v)
            {
              if((v.serving_name=='100 g') && (units_id==1))
              {
                $('#dd_weight_list').append('<option value="'+v.serving_id+'">'+v.serving_name+'</option>');  
              }
              else if((v.serving_name=='100 ml') && (units_id==2))
              {
                $('#dd_weight_list').append('<option value="'+v.serving_id+'">'+v.serving_name+'</option>');  
              }
              else if((v.serving_name=='100 g') && (units_id==3))
              {
                $('#dd_weight_list').append('<option value="'+v.serving_id+'">'+v.serving_name+'</option>');  
              }
            });
          }
          else
          {
            //alert('No Weight Found');
            $('#dd_weight_list').empty();
            $('#dd_weight_list').append('<option value="SelectWeight">Select Weight</option>');
            
            if(units_id==1)
            {
              $('#dd_weight_list').append('<option value="100 g">100 g</option>');
            }
            else if(units_id==2)
            {
              $('#dd_weight_list').append('<option value="100 ml">100 ml</option>');
            }
            else if(units_id==3)
            {
              $('#dd_weight_list').append('<option value="100 g">100 g</option>');
            }
            $('#nutrition_value').empty();
          }
        },
      });
    }
  });
  });

  function dd_onchange_weight(id)
  {
    $('#arr_nutrition_json').val('');

    var food_id=$("#food_id").val();   

    $('#nutrition_value').empty();

    var loadmsg = 'Loading...';
  //loader(true,event,loadmsg);

  $.ajax(
  {
    type: 'POST',
    url: sites_url+"/merchant/getNutritionsfromWeight",
    //data: 'serving_id='+id+"&food_id="+food_id,
    data: {serving_id: id,food_id: food_id},

    success: function(data) 
    {
      $('#arr_nutrition_json').val(data);
      data=JSON.parse(data);
      //loader(false,event,loadmsg);
      
      var html='';
      var v_val;
      html=+'<table class="fatsecret_nutrition_table" >';
      $.each(data,function(k,v)
      {
        v_val=v;
        
        if(v==null)
        {
          v_val=0;
        }

        html+='<tr>'
        html+='<td>'+k+'</td>';
        html+='<td><input type="text" id="nutri_array_id" name="nutri_array['+k+']" value="'+v_val+'" class="form-control"></td>';
        html+='</tr>';
      });
      
      html+='</table>';
      $('#nutrition_value').append(html);
    },
  });
}

function number_with_dot(e)
{
  var str=document.getElementById('unit_weight_countable').value;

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

function dd_onchange_ing_unit()
{
  var units_id=$('#unit_id').val();
  
  $('#div_unit_weight').hide();

  if(units_id==1)
  {
    $('#div_unit_weight').hide();
  }
  else if(units_id==2)
  {
    $('#div_unit_weight').hide();
  }
  else if(units_id==3)
  {
    $('#div_unit_weight').show();
  }

  $('#ingredients_name').val('');
  $('#dd_weight_list').empty();
  $('#nutrition_value').empty();
  $('#arr_nutrition_json').val('');
}
</script>
