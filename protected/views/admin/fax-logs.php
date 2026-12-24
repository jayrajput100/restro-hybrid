
<form id="frm_table_list" method="POST" >
<input type="hidden" name="action" id="action" value="adminFaxTransactionLogs">
<input type="hidden" name="tbl" id="tbl" value="fax_broadcast">
<input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
<input type="hidden" name="whereid"  id="whereid" value="id">
<input type="hidden" name="slug" id="slug" value="faxstats/Do/Add">
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
  <caption>Merchant List</caption>
   <thead>
        <tr>            
            <th><?php echo Yii::t('default',"ID")?></th>
            <th><?php echo Yii::t('default',"Merchant Name")?></th>
            <th><?php echo Yii::t('default',"Job ID")?></th>
            <th><?php echo Yii::t('default',"Fax URL")?></th>
            <th><?php echo Yii::t('default',"Status")?></th>            
            <th><?php echo Yii::t('default',"API Response")?></th>            
            <th><?php echo Yii::t('default',"Date")?></th>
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