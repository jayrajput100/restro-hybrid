<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10"> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/KitchenAllocation/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/KitchenAllocation" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a> 
  </div>
</div>
 <?php 
 $merchant_id   = Yii::app()->functions->getMerchantID(); 
 $StaffCategory = 'chef';

 ?>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Kitchen Allocation Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','KitchenAllocationAdd')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <div class="row">
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                    <?php 
                      if (isset($_GET['id'])){
                        if (!$data=Yii::app()->functions->getKitchenAllocation($_GET['id'])){
                          echo "<div class=\"uk-alert uk-alert-danger\">".
                          Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                          return ;
                        } 
                      }
                      ?>
                     
                      <div class="form-group">
                        <label class="control-label"><?php echo t("Kitchen Name")?></label>
                        <?php
                          echo CHtml::dropDownList('kitchen_master_id',isset($data['kitchen_master_id'])?$data['kitchen_master_id']:"",
                          (array)Yii::app()->functions->getKitchenNameDrp($merchant_id),          
                          array('class'=>'form-control','data-validation'=>'required'));?>
                      </div>
                      
                      <div class="form-group">
                        <label class="control-label"><?php echo t("Chef Name")?></label>
                        <?php
                          echo CHtml::dropDownList('chef_id',isset($data['chef_id'])?$data['chef_id']:"",
                          (array)Yii::app()->functionsaddon->staffCategory($StaffCategory),
                          array('class'=>'form-control','data-validation'=>'required'));?>
                      </div>

                      <div class="form-group">
                        <label class="control-label"><?php echo Yii::t("default","Kitchen Allocation  Description")?></label>
                        <?php echo CHtml::textField('description',isset($data['description'])?stripslashes($data['description']):"",
                        array('class'=>'form-control',
                              //'data-validation'=>"required"
                        ))?>
                      </div>

                      <div class="form-group">
                        <label class="control-label"><?php echo t("Kitchen  Status")?></label>
                      <?php echo CHtml::dropDownList('status',isset($data['status'])?$data['status']:"",
                        (array)statusList(),          
                        array('class'=>'form-control',
                              'data-validation'=>"required"
                        ))?>
                      </div>
                    <div class="form-actions">
                      <div class="row">
                        <div class="col-md-offset-3 col-md-12">
                          <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>