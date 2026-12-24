<?php
$ref=isset($_GET['ref'])?$_GET['ref']:'';
$FunctionsK=new FunctionsK();
?>

<div class="page-right-sidebar payment-option-page">
  <div class="main">
  <div class="inner">
  
  <?php if ($res=$FunctionsK->getFaxTransactionByRef($ref)):?>
  
  <h2><?php echo Yii::t("default","Bank Deposit verification")?></h2>
    
  <p class="text-muted">
  <?php echo Yii::t("default","Please enter the details of your bank deposit payment below.")?><br/>
  <?php echo Yii::t("default","Failure to provide accurate information may cause delays in processing or invalidation of your payment.")?>
  </p>
  
  <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','FaxbankDepositVerification')?>
  <?php echo CHtml::hiddenField('ref',$ref)?>
  
  <div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Branch Code")?></label>
  <?php echo CHtml::textField('branch_code','',array('data-validation'=>""))?>
  </div>
  
  <div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Date")?></label>
  <?php echo CHtml::textField('date_of_deposit','',array('class'=>"mdate"))?>
  </div>
  
  <div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Time")?></label>
  <?php echo CHtml::textField('time_of_deposit','',array('class'=>"timepick"))?>
  </div>
  
  <div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Amount")?></label>
  <?php echo CHtml::textField('amount','',array('data-validation'=>"",'class'=>'numeric_only form-control'))?>
  </div>
    

  <p class="text-muted"><?php echo Yii::t("default","or upload your scan bank deposit")?></p>
  
<div class="form-group"> 
 <label class="control-label"><?php echo Yii::t('default',"Scan Bank deposit slip")?></label>
  <label class="btn btn-info" id="photo" style="height:40px"><?php echo Yii::t('default',"Browse")?></label>	  
  <DIV  style="display:none;" class="photo_chart_status" >
	<div id="percent_bar" class="photo_percent_bar"></div>
	<div id="progress_bar" class="photo_progress_bar">
	  <div id="status_bar" class="photo_status_bar"></div>
	</div>
  </DIV>		  
</div>  

<div class="form-group"> 
<div class="input_block preview">
<div class="image_preview"></div>
</div>
</div>
  
  <div class="form-group">
<label class="control-label"></label>
<input type="submit" value="<?php echo Yii::t("default","Submit")?>" class="btn btn-info">
</div>
  
  </form>
  
  <?php else :?>
  <p class="uk-text-danger"><?php echo Yii::t("default","Sorry but we cannot find what you are looking for.")?></p>
  <?php endif;?>
  
  </div>
</div>