
<div class="table_wrap">
<form id="frm_table" method="POST" class="form-inline" >
<?php echo CHtml::hiddenField('action','pushLogsDetails')?>
<?php echo CHtml::hiddenField('broadcast_id',$broadcast_id)?>


<h3><?php echo Yii::t("singleapp","Broadcast details #[id]",array(
 '[id]'=>$broadcast_id
))?></h3>

<table id="table_list" class="table table-hover">
<thead>
  <tr>
    <th width="5%"><?php echo SingleAppClass::t("ID")?></th>
    <th><?php echo SingleAppClass::t("PushType")?></th>
    <th><?php echo SingleAppClass::t("Name")?></th>
    <th ><?php echo SingleAppClass::t("Platform")?></th>
    <th><?php echo SingleAppClass::t("Title")?></th>    
    <th><?php echo SingleAppClass::t("Message")?></th>
    <th><?php echo SingleAppClass::t("Date")?></th>
  </tr>
</thead>
<tbody> 
</tbody>
</table>
</form>
</div>
