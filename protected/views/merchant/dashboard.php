
<?php if ( Yii::app()->functions->hasMerchantAccess("DashBoard")):?>
<div class="card">
  <form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal merchant-dashboard" >
      <input type="hidden" name="action" id="action" value="recentOrder">
      <input type="hidden" name="tbl" id="tbl" value="item">
      <div class="row">
        <div class="col-12">
          <div class="card-body">
            <h3 class="card-title m-b-0"> <?php echo Yii::t("default","New Order List For Today")?> 
            <?php echo FormatDateTime(date('c'),false); ?>
          </h3>
        </div>
        <div>
          <hr class="m-t-0">
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th><?php echo Yii::t('default',"Ref#")?></th>
                  <th><?php echo Yii::t('default',"Name")?></th>
                  <th><?php echo Yii::t('default',"Contact#")?></th>
                  <th><?php echo Yii::t('default',"Item")?></th>
                  <th><?php echo Yii::t('default',"TransType")?></th>
                  <th><?php echo Yii::t('default',"Payment Type")?></th>
                  <th><?php echo Yii::t('default',"Total")?></th>
                  <th><?php echo Yii::t('default',"Tax")?></th>
                  <th><?php echo Yii::t('default',"Total W/Tax")?></th>
                  <th><?php echo Yii::t('default',"Status")?></th>
                  <th><?php echo Yii::t('default',"Platform")?></th>
                  <th><?php echo Yii::t('default',"Date")?></th>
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
    <div class="clear"></div>
  </form>
<?php if($cancel_order_enabled==2):?>
  <hr style="margin-top:20px;margin-bottom:20px;"></hr>
  <div class="request_cancel_order_wrap">
    <form id="frm_table_list2" method="POST" class="report uk-form uk-form-horizontal merchant-dashboard" >
      <input type="hidden" name="action" id="action" value="requestCancelOrderList">
      <input type="hidden" name="tbl" id="tbl" value="item">
      <div class="row">
        <div class="col-12">
          <div class="card-body">
            <h3 class="card-title m-b-0"> <?php echo t("New request cancel order")?></h3>
          </div>
          <div>
            <hr class="m-t-0">
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">  
               <thead>
                <tr> 
                  <th width="2%"><?php echo Yii::t('default',"Ref#")?></th>
                  <th width="6%"><?php echo Yii::t('default',"Name")?></th>
                  <th width="6%"><?php echo Yii::t('default',"Contact#")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Item")?></th>            
                  <th width="3%"><?php echo Yii::t('default',"TransType")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Payment Type")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Total")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Tax")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Total W/Tax")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Status")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Platform")?></th>
                  <th width="3%"><?php echo Yii::t('default',"Date")?></th>
                  <th width="3%"></th>
                </tr>
                </thead>
                <tbody>    
                </tbody>
              </table>
            </div>
          </div>
      </div>
     </div>
    </form>
 </div>
<?php endif; ?>
<hr style="margin-top:20px;margin-bottom:40px;"></hr>
  <div class="row">
    <div class="col-12">
      <div class="card-body">
        <div class="table-responsive">
          <div id="total_sales_chart" class="chart"></div>
          <div id="total_sales_chart_by_item" class="chart"></div>
           <?php else : ?>
          <h2><?php echo Yii::t("default","Welcome")?></h2>
       </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>