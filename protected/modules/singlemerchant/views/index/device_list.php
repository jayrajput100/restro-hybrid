
<form id="frm_table" method="POST" class="form-inline" >
<?php echo CHtml::hiddenField('action','registeredDeviceList')?>

<table id="table_list" class="table table-hover">
<thead>
  <tr>
    <th width="5%"><?php echo SingleAppClass::t("ID")?></th>
    <th><?php echo SingleAppClass::t("Customer name")?></th>
    <th><?php echo SingleAppClass::t("Platform")?></th>    
    <th ><?php echo SingleAppClass::t("Device ID")?></th>
    <th><?php echo SingleAppClass::t("Enabled Push")?></th>    
    <th><?php echo SingleAppClass::t("Date Created")?></th>
    <th><?php echo SingleAppClass::t("Actions")?></th>
  </tr>
</thead>
<tbody> 
</tbody>
</table>

</form>
