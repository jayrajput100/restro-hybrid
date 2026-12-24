<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/UnitMaster/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/UnitMaster" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/UnitMaster/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
  </div>
</div>

<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <form id="forms" class="form-horizontal">
      <?php echo CHtml::hiddenField('action','unitAddMaster')?>
      <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
      <div class="card card-outline-primary">
        <div class="card-header">
          <h4 class="m-b-0 text-white">Unit Master - Add</h4>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                  <?php if (isset($_GET['id'])){
                    	if (!$data=Yii::app()->functionsaddon->getUnitMaster($_GET['id'])){
                    		echo "<div class=\"uk-alert uk-alert-danger\">".
                    		Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                    		return ;
                    	}	
                    } 
                  ?>

                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Unit Name")?></label>
                  <?php 
                  echo CHtml::textField('unit_name',
                  isset($data['unit_name'])?stripslashes($data['unit_name']):"",
                  array('class'=>'form-control','data-validation'=>"required"))?>
                </div>

                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Unit ShortCode")?></label>
                  <?php 
                  echo CHtml::textField('unit_shortcod',
                  isset($data['unit_shortcod'])?stripslashes($data['unit_shortcod']):"",
                  array('class'=>'text_only form-control'))?>
                </div>

                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Unit Description")?></label>
                  <?php 
                  echo CHtml::textField('unit_desc',
                  isset($data['unit_master_desc'])?stripslashes($data['unit_master_desc']):"",
                  array('class'=>'form-control'))?>
                </div>
                
                <div class="form-group">
                  <label class="form-label semibold"><?php echo Yii::t("default","Unit Category")?></label>
                  <?php 
                  echo CHtml::dropDownList('unit_category',isset($data['unit_category_id'])?$data['unit_category_id']:"", 
                  (array)Yii::app()->functionsaddon->unitCategory(),
                  array('class'=>'form-control','prompt'=>"Select Unit Category",'data-validation'=>"required"))?>
                </div>

                <div class="form-group">
                  <label class="control-label"><?php echo t("Unit Master Status")?></label>
                  <?php 
                  echo CHtml::dropDownList('status',isset($data['status'])?$data['status']:"",
                  (array)statusList(),          
                  array('class'=>'form-control',
                        'data-validation'=>"required"))?>
                </div>
                <hr>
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