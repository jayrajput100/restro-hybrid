
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/payondelivery/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/payondelivery" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/payondelivery/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
</div>
</div>

<?php 
if (isset($_GET['id'])){	
	if (!$data=Yii::app()->functions->getPaymentProvider($_GET['id'])){
		echo "<div class=\"uk-alert uk-alert-danger\">".
		Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
		return ;
	}
}
?>                                   
<div class="spacer"></div>

<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','addPayonDeliver')?>
<?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
<?php if (!isset($_GET['id'])):?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/payondelivery/Do/Add")?>
<?php endif;?>


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Payment Name")?></label>
  <?php 
  echo CHtml::textField('card_name',
  isset($data['payment_name'])?$data['payment_name']:""
  ,array('class'=>"form-control",'data-validation'=>"required"))
  ?>
</div>


<div class="form-group"> 
 <label class="control-label"><?php echo Yii::t('default',"Payment Logo")?></label>
  <label class="btn btn-info" id="photo"><?php echo Yii::t('default',"Browse")?></label>	  
  <div  style="display:none;" class="photo_chart_status" >
	<div id="percent_bar" class="photo_percent_bar"></div>
	<div id="progress_bar" class="photo_progress_bar">
	  <div id="status_bar" class="photo_status_bar"></div>
	</div>
  </div>		  
</div>

<?php $website_logo=isset($data['payment_logo'])?$data['payment_logo']:"";?>
<?php if (!empty($website_logo)):?>
<div class="form-group"> 
<?php else :?>
<div class="input_block preview">
<?php endif;?>
<label><?php echo Yii::t('default',"Preview")?></label>
<div class="image_preview">
 <?php if (!empty($website_logo)):?>
 <input type="hidden" name="photo" value="<?php echo $website_logo;?>">
 <img class="uk-thumbnail uk-thumbnail-small" src="<?php echo Yii::app()->request->baseUrl."/upload/".$website_logo;?>?>" alt="" title="">
 <p><a href="javascript:rm_preview();"><?php echo Yii::t("default","Remove image")?></a></p>
 <?php endif;?>
</div>
</div>


<!--<div class="form-group">  
  <label class="control-label"><?php echo t("Payment Logo")?></label>
  <a href="javascript:;" id="file_upload" 
   class="button btn btn-info waves-effect waves-light" data-progress="file_upload_progress" data-preview="file_upload_preview" data-field="photo">
	<?php echo t("Browse")?>
  </a>
</div>
<div class="file_upload_progress"></div>

<div class="file_upload_preview">
 <?php 
 /*$logo = isset($data['payment_logo'])?$data['payment_logo']:"";
 if(!empty($logo)){
	echo '<img src="'.FunctionsV3::getImage($logo).'" class="uk-thumbnail" id="logo-small"  />';
	echo CHtml::hiddenField('photo',$logo);
	echo '<br/>';
	echo '<a href="javascript:;" class="sau_remove_file" data-preview="file_upload_preview" >'.t("Remove image").'</a>';
 }*/
 ?>
</div>-->


<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Status")?></label>
  <?php 
  echo CHtml::dropDownList('status',isset($data['payment_name'])?$data['payment_name']:"",
  statusList(),array(
    'class'=>"form-control"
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