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
   
   $commission_stats = yii::app()->functions->getCommissionOrderStats();
   $merchant_read_notice=Yii::app()->functions->getOption("merchant_read_notice",Yii::app()->functions->getMerchantID());
   
   /*if ( !isset($_POST['payment_type'])){
    $_POST['payment_type']=3;
   }*/
   
   //dump($commission_stats);
   ?>


<div class="row">
   <div class="col-lg-12">
      <div class="card card-outline-info">
         <div class="card-header">
            <h4 class="m-b-0 text-white">Statement</h4>
         </div>
         <div class="card-body">
          <?php if (!empty($commission_stats) && $merchant_read_notice==""):?>
          <div class="uk-alert merchant_notice">
             <?php echo t("Notice: Merchant should change the order status to")." <b>".t($commission_stats)?></b>
             <?php echo t("Once the order has been fully satisfied, in order to be counted as earnings")?>.
             <a href="javascript:;" class="btn btn-info waves-effect waves-light remove_notice"><?php echo t("Ok got it")?>!</a>
          </div>
          <?php endif; ?>
          <div class="row button-group" >
             <div class="col-lg-12 col-xlg-6 m-b-10">
                <a href="<?php echo Yii::app()->createUrl('merchant/statement',array('query'=>"last15"))?>" class="btn btn-info waves-effect waves-light selected_transaction_query last15"><?php echo t("Last 15 days")?></a>
                <a href="<?php echo Yii::app()->createUrl('merchant/statement',array('query'=>"last30"))?>" class="btn btn-info waves-effect waves-light selected_transaction_query last30"><?php echo t("Last 30 days")?></a>
                <?php if (is_array($months) && count($months)>=1):?>
                <?php foreach ($months as $key=>$months_val):?>
                <a href="<?php echo Yii::app()->createUrl('merchant/statement',array('query'=>"month","date"=>$key))?>" class="btn btn-info waves-effect waves-light selected_transaction_query <?php echo "selected-".$key;?>"><?php echo Yii::app()->functions->translateDate($months_val)?></a>
                <?php endforeach;?>
                <?php endif;?>
             </div>
          </div>
              <form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal">
              <?php 
                    echo CHtml::hiddenField('start_date',isset($_POST['start_date'])?$_POST['start_date']:"");
                    echo CHtml::hiddenField('end_date',isset($_POST['end_date'])?$_POST['end_date']:"");
               ?>  
     
                <div class="form-body">
                  <h3 class="card-title">Person Info</h3>
                  <hr>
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
                    <label class="control-label"><?php echo Yii::t("default","Payment Type")?></label>
                    <?php 
                       echo CHtml::dropDownList('payment_type',isset($_POST['payment_type'])?$_POST['payment_type']:"1",array('1'=>'All payment type','2'=>'Cash','3'=>'Card'),array('class'=>"form-control"),array('options' => array('1'=>array('selected'=>true))));
                     ?>
                    </div>
                </div>
                <div class="form-actions">
                  <!--<input type="submit" class="btn btn-info" value="<?php echo t("Search")?>" >-->
                  <input type="button" class="btn btn-info" value="<?php echo t("Search")?>" onclick="sales_summary_reload();">                
                  <a href="javascript:;" rel="rptmerchantstatement" class="export_btn btn btn-info waves-effect waves-light"><?php echo t("Export")?></a>
                </div>
                <hr>

                <input type="hidden" name="action" id="action" value="merchantStatement">
                <input type="hidden" name="tbl" id="tbl" value="item">
                <?php 
                  echo CHtml::hiddenField('query',$query);
                  echo CHtml::hiddenField('query_date',isset($_POST['date'])?$_POST['date']:'' );
                ?>

                <div class="table-responsive">
                  <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                     <thead>
                        <tr>
                           <th><?php echo Yii::t("default","Reference #")?></th>
                           <th><?php echo Yii::t("default","Payment Type")?></th>
                           <th><?php echo Yii::t("default","Total Price")?></th>
                           <th><?php echo Yii::t("default","Commission")?> (%)</th>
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
                <div class="table-responsive">
                  <table class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable">
                    <thead>
                      <tr>
                        <th><?php echo t("Total Amount")?>:</th>
                        <th><div class="total_amount"></div></th>
                      </tr>
                      <tr class="cash_tr">
                        <th><?php echo t("Total Payable to")." ".ucwords(Yii::app()->functions->getOptionAdmin('website_title'))?>:</th>
                        <th><div class="total_payable"></div></th>
                       </tr>
                    </thead>
                    <tbody>    
                    </tbody>
                  </table>
                </div>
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







