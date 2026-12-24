
<form id="frm_table_list" method="POST" class="report" >
  <input type="hidden" name="action" id="action" value="AllOrders">
  <input type="hidden" name="tbl" id="tbl" value="order">
  <input type="hidden" name="server_side" id="server_side" value="1">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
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