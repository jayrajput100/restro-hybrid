<div class="row button-group" >
   <div class="col-lg-12 col-xlg-6 m-b-10">
      <!-- <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/AllOrder/Do/Add" class="btn btn-info waves-effect waves-light">
        <span class="btn-label">
          <i class="fa fa-plus"></i>
        </span>
        <?php echo Yii::t("default","Add New")?>
      </a> -->
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/AllOrder" class="btn btn-info waves-effect waves-light">
        <span class="btn-label">
          <i class="fa fa-list"></i>
        </span>
        <?php echo Yii::t("default","List")?>
      </a>
      <!-- <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/AllOrder/Do/Sort" class="btn btn-info waves-effect waves-light">
        <i class="fa fa-sort-alpha-asc"></i>
        <?php echo Yii::t("default","Sort")?>
      </a> -->
   </div>
</div>
<form id="frm_table_list" method="POST" >
   <input type="hidden" name="action" id="action" value="AllOrdersMerchantList">
   <input type="hidden" name="tbl" id="tbl" value="order">
   <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
   <input type="hidden" name="whereid"  id="whereid" value="order_id">
   <input type="hidden" name="slug" id="slug" value="AllOrder/Do/Add">
   <div class="row">
      <div class="col-12">
         <div class="card">
            <div class="card-body">
               <div class="table-responsive">
                  <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                     <thead>
                      <tr>
                        <th><?php echo Yii::t('default',"Order Id")?></th>
                        <th><?php echo Yii::t('default',"Client Name")?></th>
                        <th><?php echo Yii::t('default',"Food</br>Items")?></th>
                        <th><?php echo Yii::t('default',"Sub Total")?></th>
                        <th><?php echo Yii::t('default',"Order</br>Type")?></th>
                        <th><?php echo Yii::t('default',"Payment</br>Type")?></th>
                        <th><?php echo Yii::t('default',"Request</br>From")?></th>
                        <th><?php echo Yii::t('default',"Status")?></th>
                        <th><?php echo Yii::t('default',"Date")?></th>
                      </tr>
                        <!-- <tr>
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
                        </tr> -->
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