<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="
      <?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorCategory/Do/Add" class="btn btn-info waves-effect waves-light">
    <span class="btn-label">
    <i class="fa fa-plus"></i>
    </span>
    <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="
      <?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorCategory" class="btn btn-info waves-effect waves-light">
    <span class="btn-label">
    <i class="fa fa-list"></i>
    </span>
    <?php echo Yii::t("default","List")?>
    </a>
    <a href="
      <?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorCategory/Do/Sort" class="btn btn-info waves-effect waves-light">
    <i class="fa fa-sort-alpha-asc"></i>
    <?php echo Yii::t("default","Sort")?>
    </a>
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Floor Category - Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','floorCategory')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
          <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/FloorCategory/Do/Add")?>
          <?php endif;?>
          <div class="row">
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                    <?php 
                      if (isset($_GET['id'])){
                        if (!$data=Yii::app()->functions->getCategory3($_GET['id'])){
                          echo "<div class=\"uk-alert uk-alert-danger\">".
                          Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                          return ;
                        } 
                      }
                      ?>
                    <div class="form-group">
                      <label class="control-label">
                      <?php echo Yii::t("default","Floor Category Name")?>
                      </label>
                      <?php echo CHtml::textField('floor_name',isset($data['floor_name'])?stripslashes($data['floor_name']):""
                        ,array('class'=>'form-control','data-validation'=>"required"))?>
                    </div>

                    <div class="form-group">
                      <label class="control-label">
                      <?php echo Yii::t("default","Floor Category Description")?>
                      </label>
                      <?php echo CHtml::textField('floor_description',
                        isset($data['floor_description'])?stripslashes($data['floor_description']):""
                        ,array(
                        'class'=>'form-control'
                        ))?>
                    </div>
                    <div class="form-group">
                      <label class="control-label">
                      <?php echo t("Floor Category Status")?>
                      </label>
                      <?php echo CHtml::dropDownList('status',
                        isset($data['status'])?$data['status']:"",
                        (array)statusList(),          
                        array(
                        'class'=>'form-control form-control',
                        'data-validation'=>"required"
                        ))?>
                    </div>
                    <hr>
                    <div class="form-actions">
                      <div class="row">
                        <div class="col-md-offset-3 col-md-12">
                          <input type="submit" value="
                            <?php echo Yii::t("default","Save")?>" class="btn btn-success">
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