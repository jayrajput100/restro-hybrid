
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/voucher/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/voucher" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
</div>
</div>
<form id="frm_table_list" method="POST" >
<input type="hidden" name="action" id="action" value="VoucherListNew">
<input type="hidden" name="tbl" id="tbl" value="voucher_new">
<input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
<input type="hidden" name="whereid"  id="whereid" value="voucher_id">
<input type="hidden" name="slug" id="slug" value="voucher/Do/Add">
<input type="hidden" name="voucher_owner" id="voucher_owner" value="admin">
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
  <!--<caption>Merchant List</caption>-->
   <thead>
        <tr>
			<!-- <th><input type="checkbox" id="chk_all" class="chk_all"></th> -->
			 <th><?php echo Yii::t('default',"Voucher name")?></th>			 		
			 <th><?php echo Yii::t('default',"Type")?></th>
			 <th><?php echo Yii::t('default',"Discount")?></th>			 
			 <th><?php echo Yii::t('default',"Expiration")?></th>			 
			 <th><?php echo Yii::t('default',"Used")?></th>			 
			 <th><?php echo Yii::t('default',"Date Created")?></th>
             <th><?php echo Yii::t('default',"Status")?></th>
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