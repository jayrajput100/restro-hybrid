<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/voucher/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/voucher" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','addVoucherNew')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/voucher/Do/Add")?>
          <?php endif;?>
          <?php 
          $has_already_used=false;
          if (isset($_GET['id'])){
           if (!$data=Yii::app()->functions->getVoucherCodeByIdNew($_GET['id'])){
            echo "<div class=\"uk-alert uk-alert-danger\">".
            Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
            return ;
          } 
          if (isset($data['found']))
          {
            if ( $data['found']>0)
            {
             $has_already_used=true;
           }
         }
       }
       ?> 
       <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Voucher name")?></label>
        <?php echo CHtml::textField('voucher_name',$data['voucher_name'],array('data-validation'=>'required','class'=>'form-control alphanumeric_only'))?>
      </div>

      <?php if ($has_already_used):?>
        <p class="uk-text-small uk-text-danger"><?php echo t("This voucher has already been used editing the voucher name may cause error on the system")?></p>
        <?php echo CHtml::hiddenField('disabled_voucher_code')?>
      <?php endif;?>

      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Type")?></label>  
        <?php echo CHtml::dropDownList('voucher_type',$data['voucher_type'],Yii::app()->functions->voucherType(),array('data-validation'=>"required",'class'=>'form-control'))?>
      </div>

      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Discount")?></label>  
        <?php echo CHtml::textField('amount', $data['amount']*1,array('data-validation'=>'required','class'=>'form-control','onkeypress'=>"all_price_validation(this.value,event)"))?>
        <span class="text-muted"><?php echo Yii::t("default","Voucher amount discount.")?></span>
      </div>

      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Expiration")?></label> 
        <?php //echo CHtml::hiddenField('expiration1',$data['expiration']);
        echo CHtml::textField('expiration',FormatDateTime($data['expiration'],false),
        array('data-id'=>'expiration','data-validation'=>"required",'class'=>'mdate form-control'))?>
      </div>

      <div class="form-group">
        <?php  echo CHtml::checkBox('used_once',$data['used_once']==2?true:false,
        array('class'=>"filled-in",'value'=>2))?>
        <label for="used_once"><?php echo Yii::t("default","Used only once")?></label>  
      </div>

      <div class="form-group">
        <label class="control-label">Status</label>
        <?php echo CHtml::dropDownList('status',isset($data['status'])?$data['status']:"",(array)statusList(), 
        array('class'=>'form-control','data-validation'=>"required"))?>
      </div>

      <hr>
      <div class="form-actions">
        <div class="row">
          <div class="col-md-offset-3 col-md-12">
            <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
</div>
</div>
