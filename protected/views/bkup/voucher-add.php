
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/voucher/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/voucher" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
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
<?php echo CHtml::hiddenField('action','addVoucher')?>
<?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
<?php if (!isset($_GET['id'])):?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/voucher/")?>
<?php endif;?>

<?php 
$user_access='';
if (isset($_GET['id'])){
	if (!$data=Yii::app()->functions->getVoucherCodeById($_GET['id'])){
		echo "<div class=\"uk-alert uk-alert-danger\">".
		Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
		return ;
	} else $user_access=json_decode($data['user_access'],true);
}
?>                                 

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Voucher name")?></label>
  <?php echo CHtml::textField('voucher_name',$data['voucher_name'],array('data-validation'=>'required'))?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Nos. Of Voucher")?></label>
  <?php if (isset($_GET['id'])):?>
  <?php echo CHtml::textField('number_of_voucher',$data['number_of_voucher'],array('data-validation'=>'required','class'=>'numeric_only form-control','disabled'=>"disabled"))?>
  <?php else :?>
  <?php echo CHtml::textField('number_of_voucher',$data['number_of_voucher'],array('data-validation'=>'required','class'=>'numeric_only form-control'))?>
  <?php endif;?>
  <span class="text-muted"><?php echo Yii::t("default","Number of vouchers to be generated")?></span>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Type")?></label>  
  <?php
echo CHtml::dropDownList('voucher_type',$data['voucher_type'],
Yii::app()->functions->voucherType()
)
?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Discount")?></label>  
  <?php echo CHtml::textField('amount',$data['amount'],array('data-validation'=>'required','class'=>'numeric_only form-control'))?>
  <span class="text-muted"><?php echo Yii::t("default","Voucher amount discount.")?></span>
</div>

<div class="form-group">
  <label class="control-label">Status</label>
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