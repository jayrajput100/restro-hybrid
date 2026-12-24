<div class="row button-group" >
   <div class="col-lg-12 col-xlg-6 m-b-10">
      <a href="<?php echo Yii::app()->createUrl('/merchant/invoice')?>" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
   </div>
</div>
<form id="frm_table_list" method="POST" >
   <input type="hidden" name="action" id="action" value="MerchantInvoiceList">
   <input type="hidden" name="tbl" id="tbl" value="invoice">
   <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
   <input type="hidden" name="server_side" id="server_side" value="1">
   <?php echo CHtml::hiddenField('merchant_id',$merchant_id)?>
   <div class="row">
      <div class="col-12">
         <div class="card">
            <div class="card-body">
               <div class="table-responsive">
                  <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                     <thead>
                        <tr>
                           <th width="11%"><?php echo t("Invoice number")?>            
                           <th width="15%"><?php echo t("Merchant")?></th>
                           <th width="15%"><?php echo t("Invoice terms")?></th>
                           <th width="20%"><?php echo t("Period")?></th>
                           <th width="12%"><?php echo t("Total")?></th>
                           <th width="12%"><?php echo t("Status")?></th>
                           <th width="12%"><?php echo t("PDF")?></th>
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