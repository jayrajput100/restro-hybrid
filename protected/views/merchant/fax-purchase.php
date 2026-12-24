<?php 
$FunctionsK=new FunctionsK();
?>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','initpaymentprovider')?>
<?php echo CHtml::hiddenField('controller',"merchant")?>
<?php echo CHtml::hiddenField('purchase',"fax_package")?>
<?php echo CHtml::hiddenField('return_url',websiteUrl()."/merchant/faxpurchase")?>

<?php if ( $res=$FunctionsK->getFaxPackage()):?>
<div class="row sms-package-wrap">
  <?php foreach ($res as $val):?>
   <div class="uk-width-1-3">     
     <div class="sort-panel sort-panel-box">
       <h3><?php echo $val['title']?></h3>
       <h4 class="text-muted"><?php echo $val['description']?></h4>
       <?php if ( $val['promo_price']>=1):?>
         <p class="promo"><?php echo adminCurrencySymbol().standardPrettyFormat($val['price'])?></p>
         <p><?php echo adminCurrencySymbol().standardPrettyFormat($val['promo_price'])?></p>
       <?php else :?>
        <p><?php echo adminCurrencySymbol().standardPrettyFormat($val['price'])?></p>
       <?php endif;?>
       <p><?php echo Yii::t("default","Fax Credit")?>: <?php echo $val['fax_limit']?></p>
       
       <p class="text-muted"><?php echo Yii::t("default","Take this package")?>
       <?php echo CHtml::radioButton('fax_package_id',false,array(
        'value'=>$val['fax_package_id'],
        'class'=>"filled-in"
       ))?></p>
     </div>
   </div>  
   <?php endforeach;?>
</div>
<?php else :?>
<p class="uk-text-danger"><?php echo Yii::t("default","No Fax Service Package found. please come back again later")?>.</p>
<?php endif;?>



<div style="margin-top:20px;margin-bottom:20px;">
<?php //echo $FunctionsK->adminPaymentList();?>
<?php 
$this->renderPartial('/front/payment-list',array(	   
   'payment_list'=>FunctionsV3::getAdminPaymentList()
 ));
?>
</div>

<div class="form-group">
<input type="submit" value="<?php echo Yii::t("default","Buy")?>" class="btn btn-info">
</div>

</form>