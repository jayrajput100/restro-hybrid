
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/zipcode/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/zipcode" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
<!--<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/zipcode/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>-->
</div>
</div>
<form id="frm_table_list" method="POST" >
<input type="hidden" name="action" id="action" value="ZipCodeList">
<input type="hidden" name="tbl" id="tbl" value="zipcode">
<input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
<input type="hidden" name="whereid"  id="whereid" value="zipcode_id">
<input type="hidden" name="slug" id="slug" value="zipcode">
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">  
   <thead>
        <tr>
            <th><?php echo t("ID")?></th>
            <th><?php echo t("post code")?></th>
            <th><?php echo t("Country")?></th>
            <th><?php echo t("Street name")?></th>
            <th><?php echo t("City")?></th>
            <th><?php echo t("Area")?></th>
            <th><?php echo t("Date")?></th>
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