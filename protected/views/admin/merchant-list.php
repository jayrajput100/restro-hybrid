<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/merchantAdd" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/merchantAddBulk" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Upload Bulk CSV")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/merchant" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<form id="frm_table_list" method="POST" >
  <input type="hidden" name="action" id="action" value="merchantList">
  <input type="hidden" name="tbl" id="tbl" value="merchant">
  <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
  <input type="hidden" name="whereid"  id="whereid" value="merchant_id">
  <input type="hidden" name="slug" id="slug" value="merchantAdd">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table id="table_list" class="table stylish-table display table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th width="20%"><?php echo Yii::t("default","Restaurant Name")?></th>
                  <?php if (getOptionA('home_search_mode')!="postcode"):?>
                  <th><?php echo Yii::t("default","City")?></th>
                  <th><?php echo Yii::t("default","Country")?></th>
                  <?php else : ?>
                  <th><?php echo Yii::t("default","Street address")?></th>
                  <th><?php echo Yii::t("default","post code")?></th>
                  <?php endif; ?>
                  <th><?php echo Yii::t("default","Contact")?></th>
                  <th><?php echo Yii::t("default","Package")?></th>
                  <th><?php echo Yii::t("default","Activation Code")?></th>
                  <th><?php echo Yii::t("default","Charges Type")?></th>
                  <th><?php echo Yii::t("default","Join Date")?></th>
                  <th><?php echo Yii::t("default","Status")?></th>
                  <th><?php echo Yii::t("default","Login")?></th>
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
</form>