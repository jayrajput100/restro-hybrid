<?php 
 $StaffCategory = 'Chef';
?>
<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10"> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/KitchenMaster/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a> 
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/KitchenMaster" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a> 
    <!--<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/KitchenMaster/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a> -->
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Kitchen Master Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','KitchenMasterAdd')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/KitchenMaster/Do/Add"); ?>
          <?php endif; ?>
          <div class="row">
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                    <?php 
                    if (isset($_GET['id']))
                    {
                      if (!$data=Yii::app()->functions->getKitchenMaster($_GET['id']))
                      {
                        echo "<div class=\"uk-alert uk-alert-danger\">".
                        Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                        return ;
                      } 
                    }
                    ?>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Kitchen  Name")?></label>
                      <?php echo CHtml::textField('kitchen_name',isset($data['kitchen_name'])?stripslashes($data['kitchen_name']):""
                        ,array('class'=>'form-control form-control','data-validation'=>"required"))?>
                    </div>
                    <div class="form-group">
                        <label class="control-label"><?php echo t("Chef Name")?></label>
                        <?php
                          echo CHtml::dropDownList('chef_id[]',isset($data['chef_id'])?json_decode($data['chef_id']):"",
                          (array)Yii::app()->functionsaddon->staffCategory($_GET['id'],$StaffCategory),
                          array('class'=>"select2 select2-multiple",'style'=>"width: 100%","multiple"=>"multiple",
                          'data-validation'=>"required")); ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Kitchen Master Description")?></label>
                      <?php echo CHtml::textField('kitchen_description',isset($data['kitchen_description'])?stripslashes($data['kitchen_description']):"",
                        array('class'=>'form-control form-control'
                        )); ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo t("Kitchen  Status")?></label>
                      <?php echo CHtml::dropDownList('status',
                        isset($data['status'])?$data['status']:"",
                        (array)statusList(),          
                        array('class'=>'form-control form-control',
                              'data-validation'=>"required"
                        )) ?>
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