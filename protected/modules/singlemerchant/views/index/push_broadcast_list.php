
<div class="table_wrap">
<form id="frm_table" method="POST" class="form-inline" >
<?php echo CHtml::hiddenField('action','pushBroadcast')?>

<a href="<?php echo Yii::app()->createUrl($modulename."/index/broadcast_new")?>" class="btn btn-primary">
<?php echo SingleAppClass::t("Add new")?> <i class="fa fa-plus"></i>
</a>

<table id="table_list" class="table table-hover">
<thead>
  <tr>
    <th width="5%"><?php echo SingleAppClass::t("Broadcast ID")?></th>
    <th><?php echo SingleAppClass::t("Push Title")?></th>
    <th><?php echo SingleAppClass::t("Push Message")?></th>
    <th ><?php echo SingleAppClass::t("Platform")?></th>
    <th><?php echo SingleAppClass::t("Date")?></th>    
    <th><?php echo SingleAppClass::t("Actions")?></th>
  </tr>
</thead>
<tbody> 
</tbody>
</table>
</form>
</div>
