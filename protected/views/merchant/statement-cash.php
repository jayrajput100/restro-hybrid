
<?php 
   $website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);

$query='last15';
if (isset($_POST['query'])){
	$query=$_POST['query'];
}
/*if (isset($_POST['start_date'])){
	if (!empty($_POST['start_date'])){
		$query='period';
	}
}*/

$months=Yii::app()->functions->getLastTwoMonths();
?>

<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">

<a href="<?php echo Yii::app()->createUrl('merchant/cashstatement',array('query'=>"last15"))?>" class="btn btn-info waves-effect waves-light selected_transaction_query last15"><?php echo t("Last 15 days")?></a>

<a href="<?php echo Yii::app()->createUrl('merchant/cashstatement',array('query'=>"last30"))?>" class="btn btn-info waves-effect waves-light selected_transaction_query last30"><?php echo t("Last 30 days")?></a>

<?php if (is_array($months) && count($months)>=1):?>
<?php foreach ($months as $key=>$months_val):?>
<a href="<?php echo Yii::app()->createUrl('merchant/cashstatement',array('query'=>"month","date"=>$key))?>" class="btn btn-info waves-effect waves-light selected_transaction_query <?php echo "selected-".$key;?>"><?php echo $months_val?></a>
<?php endforeach;?>
<?php endif;?>
</div>
</div>

<div style="height:25px;"></div>

<form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal" >
<?php 
                    echo CHtml::textField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"");
                    echo CHtml::textField('end_date',isset($_POST['end_date'])?$_POST['end_date']:"");
               ?>
<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Start Date1")?></label>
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
  <!--<input type="button" class="btn btn-info" value="Search" onclick="sales_summary_reload();">  -->
  <input type="submit" class="btn btn-info" value="<?php echo t("Search")?>" >  
  <a href="javascript:;" rel="rptmerchantstatement" class="export_btn btn btn-info waves-effect waves-light"><?php echo t("Export")?></a>
</div>  

<div style="height:20px;"></div>

<input type="hidden" name="action" id="action" value="merchantStatement">
<input type="hidden" name="tbl" id="tbl" value="item">
<?php 
echo CHtml::hiddenField('query',$query);
echo CHtml::hiddenField('query_date',isset($_POST['date'])?$_POST['date']:'' );
echo CHtml::hiddenField('cash_statement',2);
?>

<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">  
   <thead>
        <tr>
            <th><?php echo Yii::t("default","Reference #")?></th>
            <th><?php echo Yii::t("default","Payment Type")?></th>                                           
            <th><?php echo Yii::t("default","Total Price")?></th>                 
            <th><?php echo Yii::t("default","Commission (%)")?></th>                        
            <!--<th><?php echo Yii::t("default","Commission price")?></th>  -->
            <th><?php echo Yii::t("default","Commission")." (".adminCurrencySymbol().")";?></th>            
            <th><?php echo Yii::t("default","Net Amount")?></th>  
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


<table class="uk-table uk-table-hover uk-table-striped uk-table-condensed">
<thead>
        <tr>            
            <th></th>
            <th></th>                        
            <th><?php echo t("Total Amount")?>:</th>            
            <th><div class="total_amount"></div></th>  
            <th></th>  
        </tr>
        <tr>            
            <th></th>
            <th></th>                        
            <th><?php echo t("Total Payable to")." ".ucwords(Yii::app()->functions->getOptionAdmin('website_title'))?>:</th>            
            <th><div class="total_payable"></div></th>  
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