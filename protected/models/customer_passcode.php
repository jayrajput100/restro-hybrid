<?php
$number=$this->data['contact_no']
?>

<div class="modal-dialog modal-sm p-20" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"  aria-hidden="true">
  <form class="frm-customer-passcode form-material row" id="frm-customer-passcode" method="POST" onsubmit="return false;">
    <?php echo CHtml::hiddenField('mobile_country_code',Yii::app()->functions->getAdminCountrySet(true)); ?>
    <?php echo CHtml::hiddenField('action','customerPasscodeCheck')?>
    <?php echo CHtml::hiddenField('first_name',$data['first_name'])?>
    <?php echo CHtml::hiddenField('last_name',$data['last_name'])?>
    <?php echo CHtml::hiddenField('merchant_id',$data['merchant_id']) ?>
    <div class="modal-content">
      <div class="modal-header">
        <div class="text-left">
          <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
            <?php echo Yii::t("default","Enter PassCode")?>
          </h4>
        </div>
        <div class="text-right">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
        </div>
      </div>
      <div class="modal-body">
        <div class="card-body p-t-0 p-b-0">
          <div class="form-group row m-b-20">
            <div class="col-sm-12">
              <?php echo CHtml::textField('c_passcode', isset($data['c_passcode'])?$data['c_passcode']:"",array('class'=>"form-control character_only",'placeholder'=>"Enter Passcode",'required'=>true))?> 
            </div>
          </div>
          <div class="form-group row m-b-20">
            <div class="col-sm-12">
              <?php echo CHtml::textField('contact_no', isset($number)?$number:"" ,array('class'=>"form-control mobile_inputs_pos",'placeholder'=>"Contact number"))?>   
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="info" class="frm_passcode btn-sm btn btn-success waves-effect waves-light m-r-10">Submit</button>
        <button type="button" class="btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
      </div>
    </div>
  </form>
</div>

<script type="text/javascript">
  document.getElementById('c_passcode').onkeypress = function (e) 
  {
    var str=document.getElementById('c_passcode').value;

    //for numeric and dot value only
    if((e.keyCode < 48) || (e.keyCode > 57))
    {
      e.preventDefault();      
      return false;
    }

    // Set Character Length
    if (str.length>4)
    { 
      e.preventDefault();      
      return false;
    }
  }
</script>