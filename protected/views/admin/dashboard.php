<div style="margin-bottom:20px;float:right;">
<a class="uk-button" target="_blank" href="<?php echo Yii::app()->createUrl('/update')?>">
<?php echo t("Click here to update your database")?> <i class="fa fa-database"></i>
</a>

<!--<a class="uk-button" target="_blank" href="<?php echo Yii::app()->createUrl('/update/updatemerchant')?>">
<?php echo t("Click here to update your merchant info")?> <i class="fa fa-database"></i>
</a>-->

</div>
<?php 
 $count=Yii::app()->functions->GetCountMerchantList();


?>

<div class="clear"></div>
<div class="row"> 
  <!-- Column -->
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body"> 
        <!-- Row -->
        <div class="row">
          <div class="col-8">
            <h2><span class="commission_total_3 commission_loader"></span></h2>
            <h6>Total Commission</h6>
          </div>
          <div class="col-4 align-self-center text-right  p-l-0">
            <div id="sparklinedash3"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Column -->
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body"> 
        <!-- Row -->
        <div class="row">
          <div class="col-8">
            <h2 class=""><span class="commission_total_2 commission_loader"></span></h2>
            <h6>Commission Today</h6>
          </div>
          <div class="col-4 align-self-center text-right p-l-0">
            <div id="sparklinedash"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Column -->
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body"> 
        <!-- Row -->
        <div class="row">
          <div class="col-8">
            <h2><span class="commission_total_1 commission_loader"></span></h2>
            <h6>Last Month Commission</h6>
          </div>
          <div class="col-4 align-self-center text-right p-l-0">
            <div id="sparklinedash2"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Column -->
  <div class="col-lg-3 col-md-6">
    <div class="card">
      <div class="card-body"> 
        <!-- Row -->
        <div class="row">
          <div class="col-8">
            <h2><?php echo  $count['cnt'];?></h2>
            <h6>Restaurants</h6>
          </div>
          <div class="col-4 align-self-center text-right p-l-0">
            <div id="sparklinedash4"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-8 col-md-7">
    <form id="frm_table_list" method="POST" class="report uk-form uk-form-horizontal" >
      <input type="hidden" name="action" id="action" value="newMerchantRegList">
      <input type="hidden" name="tbl" id="tbl" value="item">
      <div class="card card-default">
        <div class="card-header">
          <div class="card-actions"> <a class="" data-action="collapse"><i class="ti-minus"></i></a> <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a> </div>
          <h4 class="card-title m-b-0"><?php echo Yii::t("default","Restaurant Register - Today")?> </h4>
          <?php echo FormatDateTime(date('c'),false); ?> </div>
        <div class="card-body collapse show">
          <div class="table-responsive">
            <table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th><?php echo Yii::t('default',"RestaurantID")?></th>
                  <th><?php echo Yii::t('default',"Restaurant Name")?></th>
                  <th><?php echo Yii::t('default',"Package Name")?></th>
                  <th><?php echo Yii::t('default',"Price")?></th>
                  <th><?php echo Yii::t('default',"Payment Type")?></th>
                  <th><?php echo Yii::t('default',"Status")?></th>
                  <th><?php echo Yii::t('default',"Date")?></th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </form>
    <form id="frm_table_list2" method="POST" class="report uk-form uk-form-horizontal" >
<input type="hidden" name="action" id="action" value="rptMerchantPaymentToday">
<input type="hidden" name="tbl" id="tbl" value="item">
      <div class="card card-default">
        <div class="card-header">
          <div class="card-actions"> <a class="" data-action="collapse"><i class="ti-minus"></i></a> <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a> </div>
          <h4 class="card-title m-b-0"><?php echo Yii::t("default","Restaurant Payment - Today")?> </h4>
          <?php echo FormatDateTime(date('c'),false); ?> </div>
        <div class="card-body collapse show">
          <div class="table-responsive">
            <table id="table_list2" class="display table table-hover table-striped table-bordered">
              <caption>
              </caption>
              <thead>
                <tr>
                  <th><?php echo Yii::t('default',"TransID")?></th>
                  <th><?php echo Yii::t('default',"Restaurant Name")?></th>
                  <th><?php echo Yii::t('default',"Package")?></th>
                  <th><?php echo Yii::t('default',"Price")?></th>
                  <th><?php echo Yii::t('default',"Payment Type")?></th>
                  <th><?php echo Yii::t('default',"Status")?></th>
                  <th><?php echo Yii::t('default',"Date")?></th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </form>
  </div>
  <div class="col-lg-4 col-md-5"> 
    <!-- Column -->
    <div class="card card-default">
      <div class="card-header">
        <div class="card-actions"> <a class="" data-action="collapse"><i class="ti-minus"></i></a> <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a> <a class="btn-close" data-action="close"><i class="ti-close"></i></a> </div>
        <h4 class="card-title m-b-0">Order Stats</h4>
      </div>
      <div class="card-body collapse show">
        <div id="morris-donut-chart" class="ecomm-donute" style="height: 317px;"></div>
        <ul class="list-inline m-t-20 text-center">
          <li >
            <h6 class="text-muted"><i class="fa fa-circle text-info"></i> Order</h6>
            <h4 class="m-b-0">8500</h4>
          </li>
          <li>
            <h6 class="text-muted"><i class="fa fa-circle text-danger"></i> Pending</h6>
            <h4 class="m-b-0">3630</h4>
          </li>
          <li>
            <h6 class="text-muted"> <i class="fa fa-circle text-success"></i> Delivered</h6>
            <h4 class="m-b-0">4870</h4>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
<form id="frm_table_list3" method="POST" class="report uk-form uk-form-horizontal admin-neworders" >
<input type="hidden" name="action" id="action" value="rptIncomingOrders">
<input type="hidden" name="tbl" id="tbl" value="item">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title"><?php echo Yii::t("default","Restaurant Order - Today")?></h4>
          <h6 class="card-subtitle"><?php echo FormatDateTime(date('c'),false);//echo date('F d, Y')?></h6>
          <div class="table-responsive">
            <table id="table_list3" class="display table table-hover table-striped table-bordered">
              <thead>
                <tr>
                  <th><?php echo Yii::t('default',"Ref#")?></th>
                  <th><?php echo Yii::t('default',"Restaurant Name")?></th>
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
