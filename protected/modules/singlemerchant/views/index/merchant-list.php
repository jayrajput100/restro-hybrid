
<div class="table_wrap">
<form id="frm_table" method="POST" class="form-inline" >
<?php echo CHtml::hiddenField('action','merchantList')?>

<table id="table_list" class="table table-hover">
<thead>
  <tr>
    <th width="10%"><?php echo SingleAppClass::t("ID")?></th>
    <th><?php echo SingleAppClass::t("Merchant Name")?></th>        
    <th><?php echo SingleAppClass::t("Merchant Keys")?></th>
    <th><?php echo SingleAppClass::t("Status")?></th>
    <th><?php echo SingleAppClass::t("Action")?></th>
  </tr>
</thead>
<tbody> 
</tbody>
</table>
</form>
</div>
