<?php 
$website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",$mtid);
?>
<div class="row">
 <div class="col-lg-12">
  <div class="card card-outline-info">
   <div class="card-header">
    <h4 class="m-b-0 text-white"> Booking Summary Report</h4>
  </div>
  <div class="card-body">
    <form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal" >
      <?php 
      $order_stats=Yii::app()->functions->orderStatusList(false);  
      echo CHtml::hiddenField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"");
      echo CHtml::hiddenField('end_date',isset($_POST['end_date'])?$_POST['end_date']:"");   
      ?>

      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Start Date")?></label>
        <?php
        if($website_date_picker_format=="DD-MM-Y")
        {
         echo CHtml::textField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"",array('class'=>'form-control start_date' , 'data-id'=>'start_date'));  
       }
       else
       {
         echo CHtml::textField('start_date1',isset($_POST['start_date1'])?$_POST['start_date1']:"",array('class'=>'form-control start_date1' ,'onchange'=>"start_date_format(this);")); 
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
        echo CHtml::textField('end_date1',isset($_POST['end_date1'])?$_POST['end_date1']:"",array('class'=>'form-control end_date1','onchange'=>"end_date_format(this);"));
      }
      ?>  
    </div>

    <div class="form-group">
      <label class="control-label">&nbsp;</label>
      <input type="submit" class="btn btn-info" value="<?php echo t("Search")?>" >

      <!--<input type="button" class="btn btn-info" value="<?php echo t("Search")?>" onclick="sales_summary_reload();"> --> 
      <a href="javascript:;" rel="booking-summary-report" class="export_btn btn btn-info waves-effect waves-light"><?php echo Yii::t("default","Export")?></a>
    </div>  

    <div style="height:20px;"></div>


    <h3 style="text-align:center;"><?php echo t("Booking Summary Report")?></h3>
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

      <input type="hidden" name="action" id="action" value="bookingSummaryReport">
      <input type="hidden" name="tbl" id="tbl" value="item">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              
              <div class="table-responsive">
                <table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                  <!--<caption>Merchant List</caption>-->
                  <thead>
                    <tr>                         
                     <th><?php echo Yii::t('default',"Total Approved")?></th> 
                     <th><?php echo Yii::t('default',"Total Denied")?></th> 
                     <th><?php echo Yii::t('default',"Total Pending")?></th> 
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