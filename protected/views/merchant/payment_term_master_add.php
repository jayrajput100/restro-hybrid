<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/PaymentTermMaster/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/PaymentTermMaster" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/PaymentTermMaster/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
  </div>
</div>
  <div class="spacer"></div>
  <div id="error-message-wrapper"></div>
    <form id="forms" class="form-horizontal">
      <div class="row">
        <div class="col-lg-12">
          <div class="card card-outline-primary">
            <div class="card-header">
              <h4 class="m-b-0 text-white">Payment Term Master - Add</h4>
            </div>
            <div class="card-body">
                <?php echo CHtml::hiddenField('action','paymentTermMasterAdd')?>
                <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");
                  $merchant_id=Yii::app()->functions->getMerchantID();
                   if (isset($_GET['id'])){
                    if (!$data=Yii::app()->functions->getPaymentTermsMaster($_GET['id'])){
                      echo "<div class=\"uk-alert uk-alert-danger\">".
                      Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                      return ;
                    }
                  }

                  ?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/PaymentTermMaster/Do/Add")?>
          <?php endif; ?>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Terms Name")?></label>
                  <?php echo CHtml::textField('terms_name',
                    isset($data['terms_name'])?stripslashes($data['terms_name']):""
                    ,array(
                    'class'=>'form-control form-control',
                    'data-validation'=>"required"
                    ))?>
                </div>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Terms Type")?></label>
                  <?php echo CHtml::dropDownList('terms_type',
                    isset($data['terms_type'])?$data['terms_type']:"",
                    (array)Yii::app()->functions->getPaymentTermsMasterList(),
                    array(
                    'class'=>'form-control form-control',
                    'data-validation'=>"required"
                    ))?>
                </div>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Terms Duration")?></label>
                  <?php echo CHtml::textField('terms_duration',
                    isset($data['terms_duration'])?stripslashes($data['terms_duration']):""
                    ,array(
                    'class'=>'alphanumeric_only form-control form-control',
                    //'data-validation'=>"required"
                    ))?>
                </div>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Terms Description")?></label>
                  <?php echo CHtml::textField('terms_desc',
                    isset($data['terms_desc'])?stripslashes($data['terms_desc']):""
                    ,array(
                    'class'=>'form-control form-control',
                    //'data-validation'=>"required"
                    ))?>
                </div>
                <div class="form-group">
                  <label class="control-label"><?php echo t("Payment Master Status")?></label>
                  <?php echo CHtml::dropDownList('status',
                    isset($data['status'])?$data['status']:"",
                    (array)statusList(),
                    array(
                    'class'=>'form-control form-control',
                    'data-validation'=>"required"
                    ))?>
                </div>
                <hr>
                <div class="form-actions">
                  <div class="row">
                    <div class="col-md-offset-3 col-md-12">
                      <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
                    </div>
                  </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
