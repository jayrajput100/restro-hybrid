<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/Cheflist/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/Cheflist" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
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
           <?php echo CHtml::hiddenField('action','AddCheflist')?>
           <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
           <?php if (!isset($_GET['id'])):?>
           <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/Cheflist/Do/Add")?>
           <?php endif;?>
           <?php 
              if (isset($_GET['id'])){
                if (!$data=Yii::app()->functions->getCheflist($_GET['id']))
                  {
                  echo "<div class=\"uk-alert uk-alert-danger\">".
                  Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                  return ;
                } 
              }
              ?>                                 
          <div class="spacer"></div>
          <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Chef name")?></label>
              <?php echo CHtml::textField('chef_name',
                 isset($data['chef_name'])?$data['chef_name']:""
                 ,array(
                 'class'=>'form-control',
                 'data-validation'=>"required"
                 ))?>
          </div>
          <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Chef Email")?></label>
              <?php echo CHtml::textField('chef_email',
                 isset($data['chef_email'])?$data['chef_email']:""
                 ,array(
                 'class'=>'form-control',
                 'data-validation'=>"required"
                 ))?>
           </div>
           <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Chef Password")?></label>
              <?php echo CHtml::passwordField('password',"",array('class'=>'form-control','autocomplete'=>"off",'data-validation'=>"required"))?> 
              
              <!-- <?php echo CHtml::passwordField('password',
                 isset($data['password'])?$data['password']:""
                 ,array(
                 'class'=>'form-control',
                 'data-validation'=>"required"
                 ))?> -->
           </div>
           <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Chef Mobile Number")?></label>
              <?php echo CHtml::textField('chef_phone',
                 isset($data['chef_phone'])?$data['chef_phone']:""
                 ,array(
                 'class'=>'form-control',
                 'data-validation'=>"required"
                 )); ?>
           </div>
           <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Chef Address")?></label>
              <?php echo CHtml::textArea('chef_address',
                 isset($data['chef_address'])?$data['chef_address']:""
                 ,array(
                 'class'=>'form-control',
                 )); ?>
           </div>
           <!--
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
              -->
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