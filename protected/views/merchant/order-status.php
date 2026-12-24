<?php 
$merchant_id=Yii::app()->functions->getMerchantID();
$status_list=Yii::app()->functions->orderStatusList();
$default_order_status=Yii::app()->functions->getOption("default_order_status",$merchant_id);

/*echo "<pre>";
print_r($default_order_status);
die();*/
?>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t("default","Set Default Order Status")?></h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','orderStatusSettings')?>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Default Status")?></label>
            <?php echo CHtml::dropDownList('default_order_status',$default_order_status ,$status_list,array('class'=>"form-control")) ?>
            <p class="text-muted"><?php echo Yii::t("default","The default order status when the client place order on front end.")?></p>
          </div>
          <div class="form-actions">
            <div class="row">
              <div class="col-md-offset-3 col-md-12">
                <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php if ( getOptionA('merchant_status_disabled')!=2):?>
    <div class="col-lg-12">
      <div class="card card-outline-primary">
        <div class="card-header">
          <h4 class="m-b-0 text-white"><?php echo Yii::t("default","New Order Status")?></h4>
        </div>
        <div class="card-body">
          <div class="row button-group" >
            <div class="col-lg-12 col-xlg-6 m-b-10">
              <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/orderStatus/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php 
              echo Yii::t("default","Add New")?></a>
              <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/orderStatus" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
            </div>
          </div>
          <form id="frm_table_list" method="POST" >
            <input type="hidden" name="action" id="action" value="OrderStatusListMerchant">
            <input type="hidden" name="tbl" id="tbl" value="order_status">
            <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
            <input type="hidden" name="whereid"  id="whereid" value="stats_id">
            <input type="hidden" name="slug" id="slug" value="orderStatus/Do/Add">
            <div class="table-responsive">
              <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                <caption>Order  List</caption>
                <thead>
                  <tr>
                    <th><?php echo Yii::t('default',"ID")?></th>
                    <th><?php echo Yii::t('default',"Status")?></th>
                    <th><?php echo Yii::t('default',"Date")?></th>
                    <th><?php echo Yii::t('default',"Action")?></th>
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
    <?php endif;?>