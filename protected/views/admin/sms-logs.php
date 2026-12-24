
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/smslogs" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
</div>
</div>

<div class="spacer"></div>

<form id="frm_table_list" method="POST" >
<input type="hidden" name="action" id="action" value="smsLogs">
<input type="hidden" name="tbl" id="tbl" value="sms_broadcast_details">
<input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
<input type="hidden" name="whereid"  id="whereid" value="id">
<input type="hidden" name="slug" id="slug" value="smslogs">
<input type="hidden" name="server_side" id="server_side" value="1">
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">  
   <thead>
        <tr>
            <!-- <th><?php echo Yii::t("default","ID")?></th> -->
            <th><?php echo Yii::t("default","Gateway")?></th>
            <th><?php echo Yii::t("default","Merchant Name")?></th>
            <th><?php echo Yii::t("default","Mobile Number")?></th>
            <th><?php echo Yii::t("default","SMS Message")?></th>
            <th><?php echo Yii::t("default","Gateway Response")?></th>
            <th><?php echo Yii::t("default","Status")?></th>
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