<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField( 'action', 'saveOfflineSettings')?>

          <div class="form-group">
            <?php echo CHtml::checkBox('merchant_disabled_ccr', Yii::app()->functions->getOption("merchant_disabled_ccr",$merchant_id)=="yes"?true:false ,array( 'value'=>"yes", 'class'=>"filled-in" )) ?>
             <label for="merchant_disabled_ccr"><?php echo Yii::t( "default", "Disabled Offline Credit Card Payment")?>?</label>
          </div>
          <hr>
          <div class="form-actions">
            <div class="row">
              <div class="col-md-offset-3 col-md-12">
                <input type="submit" value="<?php echo Yii::t(" default ","Save ")?>" class="btn btn-success">
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>