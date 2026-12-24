<?php
$merchant_id=Yii::app()->functions->getMerchantID();
$facebook_page=Yii::app()->functions->getOption("facebook_page",$merchant_id);
$twitter_page=Yii::app()->functions->getOption("twitter_page",$merchant_id);
$google_page=Yii::app()->functions->getOption("google_page",$merchant_id);
?>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','socialSettings')?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Facebook Page")?></label>
  <?php   
  echo CHtml::textField('facebook_page',$facebook_page,array(
       'class'=>'form-control',
  ))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Twitter Page")?></label>
  <?php   
  echo CHtml::textField('twitter_page',$twitter_page,array(
       'class'=>'form-control',
  ))
  ?>
</div>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Google Page")?></label>
  <?php   
  echo CHtml::textField('google_page',$google_page,array(
       'class'=>'form-control',
  ))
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