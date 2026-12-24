<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/CookingReceipee/Do/Add" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-plus"></i>
      </span>
      <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/CookingReceipee" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<form id="frm_table_list" method="POST" >
  <input type="hidden" name="action" id="action" value="CookingReceipeeList">
  <input type="hidden" name="tbl" id="tbl" value="cooking_rec">
  <input type="hidden" name="clear_tbl" id="clear_tbl" value="clear_tbl">
  <input type="hidden" name="whereid" id="whereid" value="id">
  <input type="hidden" name="slug" id="slug" value="CookingReceipee/Do/Add">
    
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
               <thead>
                <tr>
                    <!-- <th><?php echo Yii::t('default',"Id")?></th> -->
                    <th><?php echo Yii::t('default',"Recipee Name ")?></th>
                    <th><?php echo Yii::t('default',"Ingridents Mandaroty")?></th>  
                    <th><?php echo Yii::t('default',"Ingridents Optional")?></th>  
                    <th><?php echo Yii::t('default',"Preparing Time")?></th> 
                    <th><?php echo Yii::t('default',"Net. QTY/Type")?></th> 
                    <th><?php echo Yii::t('default',"Date")?></th>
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