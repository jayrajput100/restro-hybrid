<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->createUrl('/merchant/manage_credit_cards',array('do'=>"add"))?>" class="btn btn-info waves-effect waves-light"><i class="fa fa-plus"></i> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->createUrl('/merchant/manage_credit_cards')?>" class="btn btn-info waves-effect waves-light"><i class="fa fa-list"></i> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">List - <?php echo !empty($this->crumbsTitle)?$this->crumbsTitle:'&nbsp;';?></h4>
      </div>
      <div class="card-body">
        <form id="frm_table_list" method="POST" >
          <input type="hidden" name="action" id="action" value="merchantCreditCardList">
          <input type="hidden" name="tbl" id="tbl" value="merchant_cc">
          <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
          <input type="hidden" name="whereid"  id="whereid" value="mt_id">
          <input type="hidden" name="server_side" id="server_side" value="1">
          <?php echo CHtml::hiddenField('merchant_id',$mtid)?>
          <div class="table-responsive">
            <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th width="11%"><?php echo t("ID")?> </th>
                  <th width="15%"><?php echo t("Name")?></th>
                  <th width="15%"><?php echo t("Card number")?></th>
                  <th width="15%"><?php echo t("Date Created")?></th>
                  <th width="15%"><?php echo t("Action")?></th>
                </tr>
              </thead>
              <tbody>    
              </tbody>
            </table>
          </div>
          <div class="clear"></div>
        </form>
      </div>
    </div>
  </div>
</div>