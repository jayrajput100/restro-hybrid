<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/telephone/build/css/intlTelInput.css">

<div class="modal-dialog">
  <form class="frm-dicount form-material row" id="frm_dicount" method="POST" onsubmit="return false;">
    <?php $data['merchant_id'] = Yii::app()->functions->getMerchantId();?>
    <?php echo CHtml::hiddenField('action','addDiscountCart')?> 
    <?php echo CHtml::hiddenField('merchant_id',$data['merchant_id']) ?>
    <div class="modal-content">
      <div class="modal-header">
        <div class="text-left">
          <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo Yii::t("default","Discout Amount")?></h4>
        </div>
        <div class="text-right">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        </div>
      </div>
      <div class="modal-body">
        <div class="card-body p-t-0 p-b-0">
          <div class="form-group row m-b-20">
            <div class="col-sm-12">
              <?php echo CHtml::dropDownList('discout_type',isset($discout_type)?($discout_type):"",Yii::app()->functions->getDiscountType(true),array('class'=>'form-control','data-validation'=>"required",'prompt'=>'Select Dicount Type'))?>
            </div>
          </div>
          <div class="form-group row m-b-20">
            <div class="col-sm-12">
              <?php  echo CHtml::textField('dicount', isset($data['dicount_value'])?$data['dicount_value']:"" ,array('class'=>"form-control",'placeholder'=>"Dicount Value"))?>  
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="frm_dicount btn-sm btn btn-success waves-effect waves-light m-r-10">Submit</button>
        <button type="button" class="btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
      </div>
    </div>
  </form>
</div>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/toastr.js"></script>
