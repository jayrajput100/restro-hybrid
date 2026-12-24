<?php
  $website_date_picker_format=Yii::app()->functions->getOption("website_date_picker_format",0);

   $selected='incoming';
   if (isset($_POST['do'])){
    $selected=$_POST['do'];
   }
   ?>
  
    <div class="row button-group">
      <div class="col-lg-12">
        <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Incoming withdrawal")?></a>
        <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal/?do=approved" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Approved withdrawal")?></a>
        <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal/?do=paid" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Paid withdrawal")?></a>
        <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal/?do=denied" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Denied withdrawal")?></a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal/?do=failed" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Failed withdrawal")?></a>
      
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal/?do=cancel" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Cancel withdrawal")?></a>
     
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal/?do=reversal" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Reversal withdrawal")?></a>
      
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/incomingwithdrawal/?do=all" class="btn waves-effect waves-light btn-sm btn-info"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","All withdrawal")?></a>
    </div>
  </div>
 

<div class="spacer"></div>

<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Incoming Withdrawal</h4>
      </div>
      <div class="card-body">
        <form id="frm_table_list" method="POST" class="uk-form uk-form-horizontal" >
           <?php echo CHtml::hiddenField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"")?>
           <?php echo CHtml::hiddenField('end_date',isset($_POST['end_date'])?$_POST['end_date']:"")?>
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
              <label class="control-label">&nbsp;</label>
             <!-- <input type="submit" class="btn btn-info" value="<?php echo t("Search")?>"> -->
              <input type="button" class="btn btn-info" value="Search" onclick="sales_summary_reload();">
   
              <a  href="javascript:;" rel="rpt_incomingwithdrawal" class="export_btn btn btn-info waves-effect waves-light"><?php echo t("Export")?></a>
           </div>
           <div style="height:20px;"></div>
           <input type="hidden" name="action" id="action" value="incomingWithdrawals">
           <input type="hidden" name="tbl" id="tbl" value="withdrawal">
           <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
           <input type="hidden" name="whereid"  id="whereid" value="withdrawal_id">
           <input type="hidden" name="slug" id="slug" value="incomingWithdrawals">
           <?php echo CHtml::hiddenField('w-list',$selected)?>
           <?php echo CHtml::hiddenField('do',$selected)?>
           <div class="row">
              <div class="col-12">
                 <div class="card">
                    <div class="card-body">
                       <div class="table-responsive">
                          <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                             <thead>
                                <tr>
                                   <th><?php echo Yii::t("default","ID")?></th>
                                   <th><?php echo Yii::t("default","Merchant Name")?></th>
                                   <th><?php echo Yii::t("default","Payment Method")?></th>
                                   <th><?php echo Yii::t("default","Amount")?></th>
                                   <th><?php echo Yii::t("default","From Balance")?></th>
                                   <th><?php echo Yii::t("default","Status")?></th>
                                   <th><?php echo Yii::t("default","Date Of Request")?></th>
                                   <th><?php echo Yii::t("default","Date to process")?></th>
                                   <th><?php echo Yii::t("default","Action")?></th>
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