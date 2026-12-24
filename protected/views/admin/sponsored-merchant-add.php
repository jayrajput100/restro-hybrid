<div class="row button-group" >
   <div class="col-lg-12 col-xlg-6 m-b-10"> <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/sponsoredMerchantList/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a> <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/sponsoredMerchantList" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a> </div>
</div>
<?php 
   if (isset($_GET['id']))
   {
     if (!$data=Yii::app()->functions->getMerchant($_GET['id']))
     {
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
              <?php echo CHtml::hiddenField('action','sponsoreMerchantAdd')?>
              <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
              <?php if (!isset($_GET['id'])):?>
              <?php //echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/sponsoredMerchantList/")?>
              <?php endif;?>
              <div class="form-group">
                 <label class="control-label"><?php echo Yii::t("default","Merchant")?></label>
                 <?php echo CHtml::dropDownList('merchant_id',
                    isset($data['merchant_id'])?$data['merchant_id']:''
                    ,(array)Yii::app()->functions->merchantList(),
                    array('class'=>"form-control"))?> 
              </div>  
              <div class="form-group">
                 <label class="control-label"><?php echo Yii::t("default","Expiration Date")?></label>
                 <?php 
                 //echo CHtml::hiddenField('expiration',isset($data['sponsored_expiration'])?$data['sponsored_expiration']:"")?>
                 <?php echo CHtml::textField('expiration',
                    isset($data['sponsored_expiration'])?$data['sponsored_expiration']:""
                    ,array(
                    'class'=>'form-control mdate',
                    'data-validation'=>"required",
                    'data-id'=>"expiration"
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
        </div>
     </div>
  </div>
</div>