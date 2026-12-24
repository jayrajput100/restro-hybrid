
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/faxpackage/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/faxpackage" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/faxpackage/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
</div>
</div>
<form id="frm_table_list" method="POST" >
<input type="hidden" name="action" id="action" value="FaxpackagesList">
<input type="hidden" name="tbl" id="tbl" value="fax_package">
<input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
<input type="hidden" name="whereid"  id="whereid" value="fax_package_id">
<input type="hidden" name="slug" id="slug" value="faxpackage/Do/Add">
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
  <!--<caption>Merchant List</caption>-->
   <thead>
        <tr>
            <th><?php echo Yii::t("default","ID")?></th>
            <th><?php echo Yii::t("default","Title")?></th>
            <th><?php echo Yii::t("default","Description")?></th>
            <th><?php echo Yii::t("default","Price")?></th>
            <th><?php echo Yii::t("default","Promo Price")?></th>
            <th><?php echo Yii::t("default","Fax Credit Limit")?></th>            
            <th><?php echo Yii::t("default","Status")?></th>            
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