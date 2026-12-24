

<form id="frm_table_list" method="POST" >
<input type="hidden" name="action" id="action" value="BankDepositListMerchant">
<input type="hidden" name="tbl" id="tbl" value="bank_deposit">
<input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
<input type="hidden" name="whereid"  id="whereid" value="id">
<input type="hidden" name="slug" id="slug" value="bankdeposit">
<?php echo CHtml::hiddenField('merchant_id',Yii::app()->functions->getMerchantID())?>
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%"> 
   <thead>
        <tr>
            <th><?php echo Yii::t("default","ID")?></th>
            <th><?php echo Yii::t("default","Name")?></th>            
            <th><?php echo Yii::t("default","Branch Code")?></th>
            <th><?php echo Yii::t("default","Date")?></th>
            <th><?php echo Yii::t("default","Time")?></th>
            <th><?php echo Yii::t("default","Amount")?></th>
            <th><?php echo Yii::t("default","Scan Bank deposit slip")?></th>
            <th><?php echo Yii::t("default","Date Created")?></th>            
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