<?php 
	//$mtid=Yii::app()->functions->getMerchantID();
  $website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);
?>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Merchant Sales Summary Report</h4>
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
          echo CHtml::dropDownList('merchant_id',
           isset($_POST['merchant_id'])?$_POST['merchant_id']:''
           ,
           (array)Yii::app()->functions->merchantList3(true,true)
           ,array(
             'class'=>'form-control'
           ))
           ?>
         </div>
         <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Start Date")?></label>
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
          <label class="control-label"><?php echo Yii::t("default","End Date")?></label>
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
        <?php 
        $default=Yii::app()->functions->getCommissionOrderStatsArray();
        
        if (isset($_POST['merchant_id']))
        { 
          $default=isset($_POST['stats_id'])?$_POST['stats_id']:'';
        }
        ?>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Status")?></label>
          <?php echo CHtml::dropDownList('stats_id[]',$default,(array)$order_stats,array(
           'class'=>"select2 select2-multiple",
          'style'=>"width: 100%",
           'multiple'=>true
         ))?>
       </div>
       <div class="form-group">
        <label class="control-label">&nbsp;</label>
        <input type="submit" class="btn btn-info" value="<?php echo t("Search")?>" >
        <a href="javascript:;" rel="rptmerchantsalesummary" class="export_btn btn btn-info waves-effect waves-light"><?php echo t("Export")?></a>
      </div>
      
      <h3 style="text-align:center;"><?php echo t("Merchant Sales Summary Report")?></h3>
      <?php if(($_POST['start_date1']=="" && $_POST['end_date1']=="") && ($_POST['start_date']=="" && $_POST['end_date']=="")) : ?>
       <p style="text-align:center;"><?php echo t("As Of")?> <?php echo date("F d Y")?></p>
      <?php elseif (isset($_POST['start_date']) && $_POST['end_date']==""):?>
      <p style="text-align:center;"><?php echo prettyDate($_POST['start_date'])." To ".prettyDate(date("Y-m-d")); ?></p>
      <?php 
      elseif(isset($_POST['start_date']) && isset($_POST['end_date'])): ?>
      <p style="text-align:center;"><?php echo prettyDate($_POST['start_date'])." To ".prettyDate($_POST['end_date'])?></p>
      <?php 
      elseif(isset($_POST['start_date1']) && $_POST['end_date1']==""):?>
      <p style="text-align:center;"><?php echo prettyDate($_POST['start_date1'])." To ".prettyDate(date("Y-m-d"))?></p>
    <?php
      elseif(isset($_POST['start_date1']) && isset($_POST['end_date1'])):?>
        <p style="text-align:center;"><?php echo prettyDate($_POST['start_date1'])." To ".prettyDate($_POST['end_date1'])?></p>
     <?php endif; ?>
     <input type="hidden" name="action" id="action" value="rptMerchantSalesSummaryReport">
     <input type="hidden" name="tbl" id="tbl" value="item">
     <div class="row">
      <div class="col-12">
       <div class="card">
        <div class="card-body">
         <div class="table-responsive">
          <table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
           <thead>
            <tr>
             <th><?php echo Yii::t('default',"Merchant Name")?></th>
             <th><?php echo Yii::t('default',"Total Sales")?></th>
             <th><?php echo Yii::t('default',"Total Commission")?></th>
             <th><?php echo Yii::t('default',"Merchant Earnings")?></th>
             <!--<th><?php echo Yii::t('default',"Approved No. Of Guests")?></th>-->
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