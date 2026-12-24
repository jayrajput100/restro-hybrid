<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->createUrl('merchant/review')?>"
 class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
</div>
<br/>
</div>
<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','replyToReview')?>
<?php echo CHtml::hiddenField('parent_id',$data['id']);?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->createUrl('merchant/review'))?>
<?php 
if (isset($_GET['record_id'])){
	echo CHtml::hiddenField('record_id',$_GET['record_id']);
}
?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Customer review")?></label>
  <p style="margin:0;" class="text-muted"><?php echo nl2br($data['review'])?></p>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Comment")?></label>
  <?php
  echo CHtml::textArea('review',isset($data2['review'])?$data2['review']:"",array(
    'class'=>"col-md-6",
    'data-validation'=>"required",
    "style"=>"height:250px;"
  ));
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