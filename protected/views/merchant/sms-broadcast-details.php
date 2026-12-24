
<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/smsBroadcast" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Back")?></a>
</div>
</div>
<form id="frm_table_list" method="POST" >
<input type="hidden" name="action" id="action" value="smsBroadcastListDetails">
<input type="hidden" name="tbl" id="tbl" value="sms_broadcast_details">
<input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
<input type="hidden" name="whereid"  id="whereid" value="id">
<input type="hidden" name="slug" id="slug" value="smsBroadcast/Do/view">
<input type="hidden" name="bid"  id="bid" value="<?php echo isset($_GET['bid'])?$_GET['bid']:'';?>">
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">
<table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
  <!--<caption>Merchant List</caption>-->
   <thead>
        <tr>
			<th><input type="checkbox" id="chk_all" class="chk_all"></th>
			 <th><?php echo Yii::t('default',"ID")?></th>
			 <th width="8%"><?php echo Yii::t('default',"Name")?></th>			 
			 <th><?php echo Yii::t('default',"Mobile")?></th>
			 <th><?php echo Yii::t('default',"SMS Message")?></th>
			 <th><?php echo Yii::t('default',"Status")?></th>
			 <th><?php echo Yii::t('default',"Date Created")?></th>	 
			 <th><?php echo Yii::t('default',"Date Process")?></th>	 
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