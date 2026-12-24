<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
  <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorTable/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>

  <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorTable" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  
  <!--<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorTable/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>-->
</div>
</div>
<form id="frm_table_list" method="POST" >
  <input type="hidden" name="action" id="action" value="floorTableList">
  <input type="hidden" name="tbl" id="tbl" value="floortable">
  <input type="hidden" name="clear_tbl" id="clear_tbl" value="clear_tbl">
  <input type="hidden" name="whereid" id="whereid" value="floor_id">
  <input type="hidden" name="slug" id="slug" value="FloorTable/Do/Add">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
             <table id="table_list" class="table nowrap stylish-table display  display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th><?php echo Yii::t('default',"Floor Name")?></th>
                  <th><?php echo Yii::t('default',"Table Name and Seat")?></th>
                  <th><?php echo Yii::t('default',"Date")?></th>
                  <th><?php echo Yii::t('default',"Floor Status")?></th>
                  <th><?php echo Yii::t('default',"Action")?></th> 
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="clear"></div>
</form>
