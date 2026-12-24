<?php
//$mtid=Yii::app()->functions->getMerchantID();
$website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);
?>
<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/merchantcommission" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Back")?></a>
  </div>
</div>
<form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal" >

  <input type="hidden" name="action" id="action" value="merchantCommissionDetails">
  <input type="hidden" name="tbl" id="tbl" value="merchant">

  <?php echo CHtml::hiddenField('start_date',isset($_GET['start_date'])?$_GET['start_date']:"")?>
  <?php echo CHtml::hiddenField('end_date',isset($_GET['end_date'])?$_GET['end_date']:"")?>

  <?php echo CHtml::hiddenField('mtid',
    isset($_GET['mtid'])?$_GET['mtid']:''
  );?>
  <?php echo CHtml::hiddenField('where',
    isset($_GET['where'])?$_GET['where']:''
  );?>
  <?php echo CHtml::hiddenField('and',
    isset($_GET['and'])?$_GET['and']:''
  );

  echo CHtml::hiddenField('payment_type_in',
    isset($_GET['payment_type_in'])?$_GET['payment_type_in']:''
  );
  echo CHtml::hiddenField('payment_type_not_in',
    isset($_GET['payment_type_not_in'])?$_GET['payment_type_not_in']:''
  );
  ?>
  <div style="height:20px;"></div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Start Date")?></label>
    <?php
    if($website_date_picker_format=="DD-MM-Y")
    {
     echo CHtml::textField('start_date',isset($_GET['start_date'])?$_GET['start_date']:"",array('class'=>'form-control start_date' , 'data-id'=>'start_date'));  
   }
   else
   {
     echo CHtml::textField('start_date1',isset($_GET['start_date1'])?$_GET['start_date1']:"",array('class'=>'form-control start_date1' ,'onchange'=>"start_date_format(this);")); 
   }
   ?>    
 </div>

 <div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","End Date")?></label>
  <?php 
  if($website_date_picker_format=="DD-MM-Y")
  {
    echo CHtml::textField('end_date',isset($_GET['end_date'])?$_GET['end_date']:"",array('class'=>'form-control end_date' , 'data-id'=>'end_date'));
  }
  else
  {
    echo CHtml::textField('end_date1',isset($_GET['end_date1'])?$_GET['end_date1']:"",array('class'=>'form-control end_date1','onchange'=>"end_date_format(this);"));
  }
  ?>     
</div>


<div class="form-group">
  <label class="control-label">&nbsp;</label>
  <input type="button" class="btn btn-info" value="<?php echo t("Search")?>" onclick="sales_summary_reload();">  
  <a href="javascript:;" rel="rptmerchantcommissiondetails" class="export_btn btn btn-info waves-effect waves-light"><?php echo t("Export")?></a>
</div>  

<div style="height:20px;"></div>

<h3><?php echo t("Merchant Name")?>: <span  class="merchant_name"></span></h3>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        
        <div class="table-responsive">
          <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
           <thead>
            <tr>            
              <th><?php echo Yii::t("default","Reference #")?></th>
              <th><?php echo Yii::t("default","Payment Type")?></th>                        
              <th><?php echo Yii::t("default","Total Price")?></th>                        
              <th><?php echo Yii::t("default","Commission (%)")?></th>            
              <th><?php echo Yii::t("default","Commission price")?></th>  
              <th><?php echo Yii::t("default","Date")?></th>  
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

<table class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable">
  <thead>
    <tr>            
      <th></th>
      <th></th>                        
      <th><?php echo t("Total Commission Price")?>:</th>            
      <th><div class="total_commission"></div></th>  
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