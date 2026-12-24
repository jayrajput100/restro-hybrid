<?php 
  $merchant_id = Yii::app()->functions->getMerchantID();
  $id          = isset($_GET['id'])?$_GET['id']:"";
  $tableData   = (array)Yii::app()->functions->getFloorTableDataItem($id);
  $floor_json  = isset($tableData['floor_json_details'])?(array)json_decode($tableData['floor_json_details']):false;
  $getTable    = (array)Yii::app()->functions->getTableInsert($merchant_id);
?>
<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorTable/Do/Add" class="btn btn-info waves-effect waves-light">
      <span class="btn-label"><i class="fa fa-plus"></i></span> 
      <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorTable" class="btn btn-info waves-effect waves-light">
      <span class="btn-label"><i class="fa fa-list"></i></span> 
      <?php echo Yii::t("default","List")?>
    </a>
    <!--<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorTable/Do/Sort" class="btn btn-info waves-effect waves-light">
      <i class="fa fa-sort-alpha-asc">
      </i> 
      <?php echo Yii::t("default","Sort")?>
    </a>-->
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Floor Table</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal FloorItemTable">
          <div class="row">
            <?php echo CHtml::hiddenField('action','FloorItemTable')?>
            <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                    <div class="form-group">
                      <label class="control-label"><?php echo t("Floor Common Category Table")?></label>
                      <select name="floor_id" id="floor_id" class="form-control">
                        <?php if(!empty($_GET['id'])){?>
                          <option value='<?php print_r($tableData['floor_id']);?>'><?php print_r($tableData['floor_name']);?></option>
                        <?php } else { ?>
                          <?php foreach((array)$getTable as $key => $value) { ?>
                            <?php if(empty($value['floor_json_details'])){?>
                              <option value='<?php echo $value['floor_id'];?>'><?php echo $value['floor_name'];?></option>
                            <?php } ?>
                          <?php } ?>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="card">
                      <div class="card-header">
                         <h4 class="card-title text-white"><?php echo t("Floor Table - Table Add")?></h4>
                      </div>
                      <div class="card-body">
                        <div class="table-responsive">
                          <table class="table table table-hover earning-box table-shipping-rates" id="floortable">
                            <thead>
                              <tr>
                                <th>Sr No.</th>
                                <th>Table Name</th>
                                <th>No. Of Seats</th>
                                <th>Waiter</th>
                                <th>Action</th>
                              </tr>
                            </thead>                           
                            <tbody>
                              <?php $i=1; if (is_array($floor_json) && count($floor_json)>=1){ ?>
                                <?php foreach ($floor_json as $table_key=>$val_person){ ?>
                                  <tr class="shipping-row-<?php echo $i; ?>" id="<?php echo $i; ?>">
                                    <td class="shipping-col-0">
                                        <?php echo $i;?> <?php echo CHtml::hiddenField('table_id[]',isset($val_person->table_id)?$val_person->table_id:"");?>
                                    </td>
                                    <td class="shipping-col-1">
                                      <?php echo CHtml::textField('table_name[]',isset($val_person->table_name)?$val_person->table_name:"",
                                        array('class'=>"form-control",'unique'=>"table","required" => true,"placeholder"=>t("table number")));
                                      ?>
                                    </td>
                                    <td class="shipping-col-2">
                                      <?php echo CHtml::textField('table_seat[]',isset($val_person->table_seat)?$val_person->table_seat:"",
                                            array('class'=>"form-control",'onkeypress'=>"return onlyNumbers()","required" => true,"placeholder"=>t("No. Of Seats")))
                                      ?>
                                    </td>
                                    <td class="shipping-col-3">
                                      <?php echo CHtml::dropDownList('waiter_id[]',isset($val_person->waiter_id)?$val_person->waiter_id:"",
                                          (array)Yii::app()->functions->getWaiterNameDrp($merchant_id),array('id'=>"waiter_id$i",'class'=>'form-control',
                                          "required" => true,'prompt'=>'Select Waiter','options' => array($explode[9]=>array('selected'=>true))))
                                      ?>
                                    </td>
                                    <td class="shipping-col-4">
                                      <?php if($i!=1){ ?>
                                        <a href="javascript:;" class="shipping-remove" data-id="<?php echo $i ?>">
                                          <i class="fa fa-times"></i>
                                        </a>
                                        <?php } ?>
                                    </td>
                                  </tr> 
                                <?php $i++; } //End foreach ($floor_json as $table_key=>$val_person) ?>
                              <?php }  else { ?>  
                                  <tr class="shipping-row-1" id="1">
                                    <td class="shipping-col-0"><?php echo t("1")?>
                                      <?php echo CHtml::hiddenField('table_id[]',1);?>
                                    </td>
                                    <td class="shipping-col-1">
                                      <?php echo CHtml::textField('table_name[]','',
                                      array('class'=>"form-control", 'unique'=>"table","required" => true,"placeholder"=>t("Table Name")))?>
                                    </td>
                                    <td class="shipping-col-2">
                                      <?php echo CHtml::textField('table_seat[]','',
                                        array(
                                          'class'=>"form-control",
                                          'onkeypress'=>"return onlyNumbers();",
                                          "required" => true,
                                          "placeholder"=>t("No. Of Seats"))) ?>
                                    </td>
                                    <td class="shipping-col-3">
                                      <?php echo CHtml::dropDownList('waiter_id[]',isset($val_person->waiter_id)?$val_person->waiter_id:"",
                                         (array)Yii::app()->functions->getWaiterNameDrp($merchant_id),array('id'=>"waiter_id1",'class'=>'form-control',
                                         "required" => true,'prompt'=>'Select Waiter'))
                                      ?>
                                    </td>
                                    <td class="shipping-col-4">
                                    </td>
                                  </tr>
                              <?php } ?>   
                            </tbody>
                          </table>
                          <hr>
                          <a class="btn btn-info waves-effect waves-light add-table-rate" href="javascript:;">
                            <i class="fa fa-plus"></i><?php echo t(" Add more Floor Table")?>
                          </a>
                          <div class="error"></div>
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
<script>
  function takevalue()
  {
    var sourceControl = $("#floor_cat_id" + this.value);
    var e = document.getElementById("floor_cat_id");
    var id = e.options[e.selectedIndex].value;

    if(id)
    {
      document.location.href='FloorTable?id='+id;
    }
    else
    {
      $("#divToolTip").css("display", "inline");
    }
  }
</script>
