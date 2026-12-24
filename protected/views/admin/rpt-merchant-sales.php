<?php 
	//$mtid=Yii::app()->functions->getMerchantID();
  $website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);
?>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Merchant Sales Report</h4>
      </div>
      <div class="card-body">
        <form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal" >
         <?php echo CHtml::hiddenField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"")?>
         <?php echo CHtml::hiddenField('end_date',isset($_POST['end_date'])?$_POST['end_date']:"")?>
         <?php 
         $order_stats=Yii::app()->functions->orderStatusList2(false);    
         ?>
         <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Merchant Name")?></label>
          <?php 
          echo CHtml::dropDownList('merchant_id','',
           (array)FunctionsV3::merchantList(true,true)
           ,array(
             'class'=>'form-control',    
           ))
           ?>
         </div>
         <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Start Date")?></label>
          <?php
                  if($website_date_picker_format=="DD-MM-Y")
                  {
                     echo CHtml::textField('start_date','',array('class'=>'form-control start_date' , 'data-id'=>'start_date'));  
                  }
                  else
                  {
                     echo CHtml::textField('start_date1','',array('class'=>'form-control mdate1' ,'onchange'=>"start_date_format(this);")); 
                  }
             ?>    
         </div>
         <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","End Date")?></label>
          <?php 
              if($website_date_picker_format=="DD-MM-Y")
              {
                  echo CHtml::textField('end_date','',array('class'=>'form-control end_date' , 'data-id'=>'end_date'));
              }
              else
              {
                  echo CHtml::textField('end_date1','',array('class'=>'form-control mdate1','onchange'=>"end_date_format(this);"));
              }
          ?>       
         </div>
         <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Status")?></label>
          <?php echo CHtml::dropDownList('stats_id[]',array(4),(array)$order_stats,array(
           'class'=>"select2 select2-multiple",
          'style'=>"width: 100%",
           'multiple'=>true
         ))?>
       </div>
       <div class="form-group">
        <label class="control-label">&nbsp;</label>
        <input type="button" class="btn btn-info" value="<?php echo t("Search")?>" onclick="sales_summary_reload();">  
        <a href="javascript:;" rel="rptAdminSalesMerchant" class="export_btn btn btn-info waves-effect waves-light"><?php echo t("Export")?></a>
      </div>
      <div style="height:20px;"></div>
      <input type="hidden" name="action" id="action" value="rptAdminSalesRpt">
      <input type="hidden" name="tbl" id="tbl" value="item">
      <div class="row">
        <div class="col-12">
         <div class="card">
          <div class="card-body">
           <div class="table-responsive">
            <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
             <!--<caption>Merchant List</caption>-->
             <thead>
              <tr>
               <th><?php echo Yii::t('default',"Ref#")?></th>
               <th><?php echo Yii::t('default',"Merchant Name")?></th>
               <th><?php echo Yii::t('default',"Name")?></th>
               <th><?php echo Yii::t('default',"Item")?></th>
               <th><?php echo Yii::t('default',"TransType")?></th>
               <th><?php echo Yii::t('default',"Payment Type")?></th>
               <th><?php echo Yii::t('default',"Total")?></th>
               <th><?php echo Yii::t('default',"Tax")?></th>
               <th><?php echo Yii::t('default',"Total W/Tax")?></th>
               <th><?php echo Yii::t('default',"Status")?></th>
               <th><?php echo Yii::t('default',"Platform")?></th>
               <th><?php echo Yii::t('default',"Date")?></th>
               <!--<th></th>-->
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
</div>
</div>
</div>
</div>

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