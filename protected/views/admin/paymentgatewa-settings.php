<form class="uk-form uk-form-horizontal admin-settings-page forms" id="forms">
<?php echo CHtml::hiddenField('action','paymentgatewaySettings')?>

<?php
$paymentgateway=Yii::app()->functions->getMerchantListOfPaymentGateway();
$list=FunctionsV3::PaymentOptionList();
?>




  <div class="col-md-12">
  <div class="card card-outline-primary">
    <div class="card-header">
      <h4 class="m-b-0 text-white"><?php echo t("list of enabled payment gateway on merchant")?></h4>
    </div>
    <div class="card-body">

  <div class="form-group">
  <ul>

  <?php foreach ($list as $key=>$val):?>
   <li style="list-style: none;"><?php
   echo CHtml::checkBox('paymentgateway[]',
   in_array($key,(array)$paymentgateway)?true:false
   ,array(
    'class'=>"filled-in",
    'value'=>$key,
	'id'=>'paymentgateway_'.$key.''
   ));

   ?><label for="paymentgateway_<?php echo $key ?>"><?php echo $val ?></label>
   </li>
   <?php endforeach;?>

  </ul>
</div>

  </div>
      </div>
    </div>
<div class="form-actions">
                                        <div class="row">
                                            <div class="col-md-offset-3 col-md-12">
                                                       <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
                                                    </div>
                                            </div>
                                    </div>

</form>
