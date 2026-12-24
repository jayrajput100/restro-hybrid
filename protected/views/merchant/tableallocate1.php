<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10"> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/TableAllocate/Do/Add" class="btn btn-info waves-effect waves-light">
    <span class="btn-label">
    <i class="fa fa-plus"></i>
    </span>
    <?php echo Yii::t("default","Add New")?>
    </a> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/TableAllocate" class="btn btn-info waves-effect waves-light">
    <span class="btn-label">
    <i class="fa fa-list"></i>
    </span>
    <?php echo Yii::t("default","List")?>
    </a> 
  </div>
</div>
<?php $merchant_id=Yii::app()->functions->getMerchantID(); ?>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Table Manage</h4>
</div>
<div class="card-body">
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','TableAllocationAdd')?>
  <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
  <div class="row">
    <div class="col-lg-12 portlets ui-sortable">
      <div class="panel">
        <div class="panel-content">
          <div class="filter-left">
            <?php 
              if (isset($_GET['id']))
              {
                if (!$data=Yii::app()->functions->getTableAllocation($_GET['id']))
                {
                  echo "<div class=\"uk-alert uk-alert-danger\">".
                  Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                  return ;
                } 
              }
              ?>
               

            <div class="form-group">
              <label class="control-label"><?php echo t("Select Floor")?></label>
              <?php
                if(isset($data['floor_json_details']))
                {
                  $result=json_decode($val['floor_json_details'],true);
                  $resval=json_decode($data['floor_json_details'],true);
                  //Yii::app()->request->getUrl();
                  //Yii::app()->request->getUrl();
                }
                
                echo CHtml::dropDownList('floor_id',isset($data['floor_category_id'])?$data['floor_category_id']:"",
                (array)Yii::app()->functions->getFloorList($merchant_id),          
                array('class'=>'form-control','data-validation'=>'required','prompt'=>"Select Floor",'onchange'=>"js:floor_onchange(this.value)"));?>
            </div>


            <div class="form-group">
              <input type="hidden" id="table_record_id" name="table_record_id" value="">
              <label class="control-label"><?php echo t("Select Table")?></label>

              <?php
              $opt[0]="Select Table";
              echo CHtml::dropDownList('table_data_list',"",$opt,
              array('class'=>'form-control','id'=>'table_data_list','data-validation'=>"required"));

              //echo CHtml::dropDownList('table_data_list',isset($data['kitchen_master_id'])?$data['kitchen_master_id']:"",Yii::app()->functions->getKitchenNameDrp($merchant_id),array('class'=>'form-control','data-validation'=>'required'));
              ?>
            </div>

            <div class="form-group">
              <label class="control-label"><?php echo t("Select Waiter")?></label>
              <?php echo CHtml::dropDownList('waiter_id',isset($resval['waiter_id'])?($resval['waiter_id']):"",
              (array)Yii::app()->functions->getWaiterNameDrp($merchant_id),array('class'=>'form-control','data-validation'=>"required",'prompt'=>'Select Waiter'))?>
            </div>

            <div class="form-actions">
              <div class="row">
                <div class="col-md-offset-3 col-md-12">
                  <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</form>
<script type="text/javascript">
var test_waiter_id='';

function floor_onchange(selected_floor_id) 
{
  $('#table_data_list').empty();
  $('#table_data_list').append('<option value="">Select Table</option>');

  var params = "action=Get_Selected_Floor_Tables&currentController=merchant&selected_floor_id=" + selected_floor_id;
  var food_item_html='';

  $.ajax(
  {
    type: "POST",
    url: ajax_url,
    data: params,
    dataType: 'json',
    success: function(data) 
    {
      var unit_items=data.details;
      
      var result=$.parseJSON(unit_items.floor_json_details);
      var table_record_id=unit_items.id;

      document.getElementById("table_record_id").value = table_record_id;

      $.each(result,function(key,value)
      { 
        $('#table_data_list').append('<option value="' + value.table_id + '">' + value.table_name+ '</option>');
      });
    },
    error: function(data) 
    {
      //alert(data);
    }
  }); 
}
</script>
