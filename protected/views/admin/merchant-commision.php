<?php
//$mtid=Yii::app()->functions->getMerchantID();
$website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);

  $query='last15';
  if (isset($_POST['query'])){
    $query=$_POST['query'];
  }
  if (isset($_POST['start_date'])){
    if (!empty($_POST['start_date'])){
      $query='period';
    }
  }
  
  $months=Yii::app()->functions->getLastTwoMonths();
  
  $order_stats=Yii::app()->functions->orderStatusList2(false);    
  
  $total_commission_status=Yii::app()->functions->getOptionAdmin('total_commission_status');
  if (!empty($total_commission_status)){
    $total_commission_status=json_decode($total_commission_status);
  } else {
    $total_commission_status=array('paid');
  }
  if (isset($_POST['merchant_id'])){ 
    $total_commission_status=isset($_POST['stats_id'])?$_POST['stats_id']:'';
  }
  ?>
<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->createUrl('admin/merchantcommission',array('query'=>"all"))?>" class="btn btn-info waves-effect waves-light selected_transaction_query all"><?php echo t("All")?></a>
    <a href="<?php echo Yii::app()->createUrl('admin/merchantcommission',array('query'=>"last15"))?>" class="btn btn-info waves-effect waves-light selected_transaction_query last15"><?php echo t("Last 15 days")?></a>
    <a href="<?php echo Yii::app()->createUrl('admin/merchantcommission',array('query'=>"last30"))?>" class="btn btn-info waves-effect waves-light selected_transaction_query last30"><?php echo t("Last 30 days")?></a>
    <?php if (is_array($months) && count($months)>=1):?>
    <?php foreach ($months as $key=>$months_val):?>
    <a href="<?php echo Yii::app()->createUrl('admin/merchantcommission',array('query'=>"month","date"=>$key))?>" class="btn btn-info waves-effect waves-light selected_transaction_query <?php echo "selected-".$key;?>"><?php echo Yii::app()->functions->translateDate($months_val)?></a>
    <?php endforeach;?>
    <?php endif;?>
  </div>
</div>

<form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal" >
  <?php echo CHtml::hiddenField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"")?>
  <?php echo CHtml::hiddenField('end_date',isset($_POST['end_date'])?$_POST['end_date']:"")?>
  <div style="height:20px;"></div>
  <div class="row">
    <div class="col-12">
      <div class="card card-outline-primary">
        <div class="card-header">
          <h4 class="m-b-0 text-white">Add</h4>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Merchant Name")?></label>
            <?php 
              echo CHtml::dropDownList('merchant_id',
                isset($_POST['merchant_id'])?$_POST['merchant_id']:""
                ,
                (array)Yii::app()->functions->merchantList2(true)
                ,array(
                  'class'=>'chosen form-control'
                ))
                ?>
          </div>
          <div class="form-group">
            <label class="control-label">
            <?php echo Yii::t("default","Start Date")?>
            </label>
            <?php
                  if($website_date_picker_format=="DD-MM-Y")
                  {
                     echo CHtml::textField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"",array('class'=>'form-control start_date' , 'data-id'=>'start_date'));  
                  }
                  else
                  {
                     echo CHtml::textField('start_date1',isset($_POST['start_date1'])?$_POST['start_date1']:"",array('class'=>'form-control mdate1' ,'onchange'=>"start_date_format(this);")); 
                  }
             ?>            
              </div>
          <div class="form-group">
            <label class="control-label">
            <?php echo Yii::t("default","End Date")?>
            </label>
            <?php 
              if($website_date_picker_format=="DD-MM-Y")
              {
                  echo CHtml::textField('end_date',isset($_POST['end_date'])?$_POST['end_date']:"",array('class'=>'form-control end_date' , 'data-id'=>'end_date'));
              }
              else
              {
                  echo CHtml::textField('end_date1',isset($_POST['end_date1'])?$_POST['end_date1']:"",array('class'=>'form-control mdate1','onchange'=>"end_date_format(this);"));
              }
          ?>               
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Status")?></label>
            <?php echo CHtml::dropDownList('stats_id[]',$total_commission_status,(array)$order_stats,array(
              'class'=>"select2 select2-multiple",
              'style'=>"width: 100%",
              'multiple'=>true
              ))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Payment Type")?></label>
            <?php 
              echo CHtml::dropDownList('payment_type',
                isset($_POST['payment_type'])?$_POST['payment_type']:1
                ,array(
                  1=>t("All payment type"),
                  2=>t("Cash"),
                  3=>t("Card")
                ),
                array(
                  'class'=>"form-control"
                ));
                ?>
          </div>
          <div class="form-group">
            <label class="control-label">&nbsp;</label>
            <!--<input type="button" class="btn btn-info" value="Search" onclick="sales_summary_reload();">-->
            <input type="submit" class="btn btn-info" value="<?php echo t("Search")?>" > 
            <a href="javascript:;" rel="rptmerchantcommission" class="export_btn btn btn-info waves-effect waves-light"><?php echo t("Export")?></a>
          </div>
          <div style="height:20px;"></div>
          <input type="hidden" name="action" id="action" value="merchantCommission">
          <input type="hidden" name="tbl" id="tbl" value="merchant">
          <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
          <input type="hidden" name="whereid"  id="whereid" value="merchant_id">
          <input type="hidden" name="slug" id="slug" value="merchantAdd">
          <?php 
            echo CHtml::hiddenField('query',$query);
            echo CHtml::hiddenField('query_date',isset($_POST['date'])?$_POST['date']:'' );
          ?>
          <div class="row">
            <div class="col-12">
              
                  <div class="table-responsive">
                    <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                      <thead>
                        <tr>
                          <th><?php echo Yii::t("default","ID")?></th>
                          <th><?php echo Yii::t("default","Merchant Name")?></th>
                          <th><?php echo Yii::t("default","Total Price")?></th>
                          <th><?php echo Yii::t("default","Commission")?></th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>    
                      </tbody>
                    </table>
                  </div>
              
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              
                  <div class="table-responsive">
                    <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                      <thead>
                        <tr>
                          <th></th>
                          <th></th>
                          <th><?php echo t("Total Commission Price")?>:</th>
                          <th>
                            <div class="total_commission"></div>
                          </th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>    
                      </tbody>
                    </table>
                  </div>
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="clear"></div>
</form>

<script type="text/javascript">
function start_date_format(id) 
{ 
   var start_date1=id.value;
   var start_date = moment(start_date1).format('YYYY-MM-DD');
   $("#start_date").val(start_date);  
}
function end_date_format(id) 
{ 
   var end_date1=id.value;
   var end_date = moment(end_date1).format('YYYY-MM-DD');
   $("#end_date").val(end_date); 
}
</script>