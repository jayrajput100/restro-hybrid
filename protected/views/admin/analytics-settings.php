

<div id="error-message-wrapper"></div>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','analyticsSetting')?>




<p class="text-muted">
<?php 
echo t("You can add your google analytics code here or any snippet code.")
?>
</p>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Code")?></label>
  <?php 
  echo CHtml::textArea('admin_header_codes',
  Yii::app()->functions->getOptionAdmin('admin_header_codes'),
  array('class'=>'form-control'))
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

</form>