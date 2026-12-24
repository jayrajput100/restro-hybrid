<?php
  $enabled=Yii::app()->functions->getOptionAdmin('admin_commission_enabled');
  $disabled_membership=Yii::app()->functions->getOptionAdmin('admin_disabled_membership');
  $admin_commision_ontop=Yii::app()->functions->getOptionAdmin('admin_commision_ontop');
  ?>
<form id="forms" class="form-horizontal">
  <div id="error-message-wrapper"></div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Admin Commission Settings")?></h4>
      </div>
      <div class="card-body">
        <?php echo CHtml::hiddenField('action','commissionSettings')?>
        <div class="form-group">
          <?php 
            echo CHtml::checkBox('admin_exclude_cod_balance',
            Yii::app()->functions->getOptionAdmin('admin_exclude_cod_balance')==2?true:false
            ,array(
              'value'=>2,
              'class'=>"filled-in"
            ))
            ?><label for="admin_exclude_cod_balance"><?php echo Yii::t("default","Exclude All Offline Payment from admin balance")?></label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Merchant Signup Settings")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <?php 
            echo CHtml::checkBox('admin_commission_enabled',
            $enabled=="yes"?true:false
            ,array(
              'value'=>"yes",
              'class'=>"filled-in"
            ))
            ?><label for="admin_commission_enabled"><?php echo Yii::t("default","Enabled Commission")?>?</label>
        </div>
        <div class="form-group">
          <?php 
            echo CHtml::checkBox('admin_disabled_membership_signup',
            getOptionA('admin_disabled_membership_signup')==1?true:false
            ,array(
              'value'=>1,
              'class'=>"filled-in"
            ))
            ?><label for="admin_disabled_membership_signup"><?php echo Yii::t("default","Disabled Membership Signup")?>?</label>
        </div>
        <div class="form-group">
          <?php 
            echo CHtml::checkBox('admin_include_merchant_cod',
            Yii::app()->functions->getOptionAdmin('admin_include_merchant_cod')=="yes"?true:false
            ,array(
              'value'=>"yes",
              'class'=>"filled-in"
            ))
            ?><label for="admin_include_merchant_cod"><?php echo Yii::t("default","Include Cash Payment on merchant balance")?>?</label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","commission on orders")?></label>
           <div class="row">
            <div class="col-md-12">
          <?php 
            echo CHtml::dropDownList('admin_commision_type',
            Yii::app()->functions->getOptionAdmin('admin_commision_type')
            ,array(   
             'percentage'=>t("Percentage"),
             'fixed'=>t("Fixed"),
            ),array(
              'class'=>"form-control"
            ));?>
          </div>
          </div>
            <div class="row m-t-10">
              <div class="col-md-12">
            <?php 
            echo CHtml::textField('admin_commision_percent',
            Yii::app()->functions->getOptionAdmin('admin_commision_percent')
            ,array(
              'class'=>"form-control numeric_only"
            ))
            ?>
          </div>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Set commission on")?></label>
        </div>
        <div class="form-group">
          <label class="custom-control custom-radio">
          <?php echo CHtml::radioButton('admin_commision_ontop',
            $admin_commision_ontop==1?true:false
            ,array('value'=>1,'class'=>"custom-control-input"))?> <span class="custom-control-label"><?php echo t("Commission on Sub total order")?> </span>
          </label>
        </div>
        <div class="form-group">
          <label class="custom-control custom-radio">
          <?php echo CHtml::radioButton('admin_commision_ontop',
            $admin_commision_ontop==2?true:false
            ,array('value'=>2,'class'=>"custom-control-input"))?> <span class="custom-control-label"><?php echo t("Commission on Total order")?></span>
          </label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Total Commission")?></h4>
      </div>
      <div class="card-body">
        <?php  
          $order_stats=Yii::app()->functions->orderStatusList2(false);
          $total_commission_status=Yii::app()->functions->getOptionAdmin('total_commission_status');
          if (!empty($total_commission_status)){
            $total_commission_status=json_decode($total_commission_status);
          } else {
            $total_commission_status=array('paid');
          }
          ?>
        <div class="form-group">
          <label class="control-label" style="padding-right:5px;"><?php echo Yii::t("default","Compute Total Commission base on the following order status")?></label>
          <?php echo CHtml::dropDownList('total_commission_status[]',$total_commission_status,(array)$order_stats,array(
            'class'=>"select2 select2-multiple",
            'style'=>"width: 100%",
            'multiple'=>true
            ))?> 
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Commission+Invoice Payment Information")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Account name")?></label>
          <?php 
            echo CHtml::textField('admin_bank_account_name',getOptionA('admin_bank_account_name'),array(
              'class'=>"form-control alphanumeric_only"
            ));
            ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Account number")?></label>
          <?php 
            echo CHtml::textField('admin_bank_account_number',getOptionA('admin_bank_account_number'),array('class'=>"form-control",'onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"20"));
            ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Custom Template")?></label>
          <?php 
            echo CHtml::textArea('admin_bank_custom_tpl',getOptionA('admin_bank_custom_tpl'),array(
              'class'=>"form-control"
            ));
            ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Deposited Timeframe")?></label>
          <?php 
            echo CHtml::textField('admin_bank_deposited_timeframe',getOptionA('admin_bank_deposited_timeframe'),array(
              'placeholder'=>t("In days"),
              'class'=>"numeric_only form-control"
            ))
            ?>
          <span class="text-muted"><?php echo t("after invoice date creation")?></span> 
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
<script type="text/javascript">
document.getElementById('admin_commision_percent').onkeypress = function (e) 
{
  if (e.keyCode === 46 && this.value.split('.').length > 1) 
  {
    return false;
  }
}
</script>