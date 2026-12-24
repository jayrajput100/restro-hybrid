<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','saveCODSettings')?>
          <div class="form-group">
            <?php 
              echo CHtml::checkBox('merchant_disabled_cod',
              Yii::app()->functions->getOption("merchant_disabled_cod",$merchant_id)=="yes"?true:false,
              array('value'=>"yes",'class'=>"filled-in"))
              ?>
            <label for="merchant_disabled_cod"><?php echo Yii::t("default","Disabled Cash On delivery")?></label>
          </div>
          <div class="form-group">
            <?php 
              echo CHtml::checkBox('cod_change_required_merchant',
              getOption($merchant_id,'cod_change_required_merchant')==2?true:false,
              array('class'=>"filled-in",'value'=>2))
              ?>
            <label for="cod_change_required_merchant"><?php echo t("Change is required")?>?</label>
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