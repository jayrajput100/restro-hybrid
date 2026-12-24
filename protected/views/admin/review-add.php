<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/reviews" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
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
<?php echo CHtml::hiddenField('action','AdminUpdateCustomerReviews')?>
<?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
<?php if (!isset($_GET['id'])):?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/reviews")?>
<?php endif;?>

<?php 
if (isset($_GET['id'])){
	if (!$data=Yii::app()->functions->getReviewsById($_GET['id'])){		
		echo "<div class=\"uk-alert uk-alert-danger\">".
		Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
		return ;
	}	
}
?>                                 
<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Merchant Name")?></label>
  <?php
  echo $data['merchant_name']
  ?>
</div>

<!--<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Order Ref")?></label>
  <?php
  echo !empty($data['order_id'])?$data['order_id']:'';
  ?>
</div>-->

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Customer reviews")?></label>
  <?php
  echo CHtml::textArea('review',isset($data['review'])?$data['review']:"",array(
    'class'=>"col-md-6",
    'data-validation'=>"required",
    "style"=>"height:100px;"
  ));
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Ratings")?></label>
  <?php
  echo CHtml::textField('rating',isset($data['rating'])?$data['rating']:'',array(
  ));
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Status")?></label>
  <?php echo CHtml::dropDownList('status',
  isset($data['status'])?$data['status']:"",
  (array)statusList(),          
  array(
  'class'=>'form-control',
  'data-validation'=>"required"
  ))?>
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