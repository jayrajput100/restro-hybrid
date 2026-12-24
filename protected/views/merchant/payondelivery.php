<?php 
    $merchant_id = Yii::app()->functions->getMerchantID();
    $list        = Yii::app()->functions->getPaymentProviderListActive(); 
    $list_check  = Yii::app()->functions->getOption('payment_provider',$merchant_id);

    $enabled=Yii::app()->functions->getOption('merchant_payondeliver_enabled',$merchant_id);
    if (!empty($list_check)){
    	$list_check=json_decode($list_check);
    }
?>

<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','payOnDeliveryMerchant')?>
          <div class="form-body">
            <div class="row">
              <div class="col-md-8">
                <div class="form-group row">
                  <label class="control-label text-right col-md-3"><?php echo Yii::t("default","Enabled")?>?</label>
                  <div class="col-md-9">
                    <?php echo CHtml::checkBox('merchant_payondeliver_enabled',$enabled=="yes"?true:false,array('value'=>"yes",'class'=>"filled-in"))?>
                    <label for="merchant_payondeliver_enabled"></label>
                  </div>
                </div>
              </div>
              <div class="col-md-8">
                <div class="form-group row">
                  <label class="control-label text-right col-md-3"><?php echo Yii::t("default","Mode")?></label>
                  <div class="col-md-9">
                    <?php if (is_array($list) && count($list)>=1):?>
                      <?php foreach ($list as $val):?>
                          <?php  echo CHtml::checkBox('payment_provider[]',in_array($val['id'],(array)$list_check)?true:false,array('class'=>"filled-in",'value'=>$val['id']));
                            echo "<span>".ucwords($val['payment_name'])."</span>";
                            echo "<img src=\"".uploadURL()."/".$val['payment_logo']."\" >";  
                          ?>
                      <?php endforeach;?>
                    <?php endif;?>
                  </div>
                </div>
              </div>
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
        </form>
      </div>
    </div>
  </div>
</div>