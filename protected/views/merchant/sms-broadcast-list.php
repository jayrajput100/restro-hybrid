<div class="row button-group" >
   <div class="col-lg-12 col-xlg-6 m-b-10">
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/smsBroadcast/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/smsBroadcast" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
   </div>
</div>
<form id="frm_table_list" method="POST" >
   <input type="hidden" name="action" id="action" value="smsBroadcastList">
   <input type="hidden" name="tbl" id="tbl" value="sms_broadcast">
   <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
   <input type="hidden" name="whereid"  id="whereid" value="broadcast_id">
   <input type="hidden" name="slug" id="slug" value="smsBroadcast/Do/Add">
   <div class="row">
      <div class="col-12">
         <div class="card">
            <div class="card-body">
               <div class="table-responsive">
                  <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                     <thead>
                        <tr>
                           <th><?php echo Yii::t('default',"Broadcast Id")?></th>
                           <th width="8%"><?php echo Yii::t('default',"Send to")?></th>
                           <th width="8%"><?php echo Yii::t('default',"SMS Message")?></th>
                           <th><?php echo Yii::t('default',"Status")?></th>
                           <th><?php echo Yii::t('default',"View")?></th>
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