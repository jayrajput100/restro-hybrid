<?php
$number=$this->data['contact_no'];
?>
<div class="modal-dialog modal-lg p-20" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"  aria-hidden="true">
  <form class="forms bottom20" id="forms" onsubmit="return false;">
    <?php echo CHtml::hiddenField('action','verifyMobileCode')?>         
    <?php echo CHtml::hiddenField('client_id_get',isset($_GET['id'])?$_GET['id']:'') ?>
    <?php echo CHtml::hiddenField('contact_no', isset($number)?$number:'')?>   
    <div class="modal-content">
      <div class="modal-header">
        <div class="text-left">
          <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
            <?php FunctionsV3::sectionHeader(' Please Enter Verification Code ');?>
          </h4>
        </div>
        <div class="text-right">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        </div>
      </div>
      <div class="modal-body">
        <div class="card-body p-t-0 p-b-0">
          <div class="form-group row m-b-20">
            <div class="col-sm-6">
              <?php 
                echo t('We Sent Verification Code to Your Email-Address.');
                echo CHtml::textField('code','',array('class'=>"grey-fields form-control", 'data-validation'=>"required")); 
              ?>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" id="info" class="frm_email_passcode btn-sm btn btn-success waves-effect waves-light m-r-10">Submit</button>
        <button type="button" class="btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
      </div>
      
      <p class="text-small text-center block">
        <?php //echo t("Did not receive your verification code")?>? 
        <a href="javascript:;" class="resend-code"><?php //echo t("Click here to resend")?></a>
      </p>
    </div>
  </form>
</div>
