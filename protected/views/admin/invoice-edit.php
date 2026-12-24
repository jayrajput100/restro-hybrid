<form id="forms" class="uk-form" method="POST" onsubmit="return false;">
<div class="template-modal template-modal-small">
 <div class="template-modal-header"> 
 <?php echo CHtml::hiddenField('modal_action','SaveInvoice')?> 
 <?php echo CHtml::hiddenField('invoice_number',$data['invoice_number'])?> 
 <h4><?php echo t("Edit invoice")?></h4>
 </div>
 
 <div class="inner">

  <div class="form-group">
  <label class="control-label"><?php echo t("Status")?></label>
  <?php 
  echo CHtml::dropDownList('payment_status',$data['payment_status'],
  FunctionsV3::invoicePaymentStatusList()
  ,array(
    'class'=>"form-control"
  ));
  ?>
  </div>   
  
  <div class="form-group">
  <label class="control-label"><?php echo t("Remarks")?></label>
  <?php 
  echo CHtml::textArea('remarks',''
  ,array(
    'class'=>"form-control"
  ));
  ?>
  </div>   
  
  <hr>
<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">                                                         
                                                    </div>
                                            </div>
                                    </div>
 
 </div> <!--inner-->
 
 
 </div> <!--inner-->
</div><!--template-modal-->
</form>


<script type="text/javascript">

$.validate({ 	
	language : jsLanguageValidator,
    form : '#forms',    
    onError : function() {      
    },
    onSuccess : function() {           
      var params=$("#forms").serialize();	
      callAjax( $("#modal_action").val(), params , $("#template-submit") ) ;
      return false;
    }  
});

</script>