<div class="row button-group" >
   <div class="col-lg-12 col-xlg-6 m-b-10">
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StockEntry/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StockEntry" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
      <!--<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StockEntry/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>-->
   </div>
</div>
<form id="frm_table_list" method="POST" >
   <input type="hidden" name="action" id="action" value="stockEntryList">
   <input type="hidden" name="tbl" id="tbl" value="stock_entry">
   <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
   <input type="hidden" name="whereid"  id="whereid" value="stock_entry_id">
   <input type="hidden" name="slug" id="slug" value="StockEntry/Do/Add">
   <div class="row">
      <div class="col-12">
         <div class="card card-outline-primary">
            <div class="card-header">
              <h4 class="m-b-0 text-white">Stock Entry - List</h4>
            </div>
            <div class="card-body">
               <div class="table-responsive">
                 <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                     <thead>
                        <tr>
                           <!-- <th><?php echo Yii::t('default',"Id")?></th> -->
                           <th><?php echo Yii::t('default',"BIll Date")?></th>
                           <th><?php echo Yii::t('default',"Bill No")?></th>
                           <th><?php echo Yii::t('default',"Vendor Name")?></th>
                           <th><?php echo Yii::t('default',"Total Amount")?></th>
                           <th><?php echo Yii::t('default',"Date")?></th>
                           <th><?php echo Yii::t('default',"Status")?></th>
                           <th><?php echo Yii::t('default',"Action")?></th>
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