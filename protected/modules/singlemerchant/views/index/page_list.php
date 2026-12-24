
<div class="table_wrap">
<form id="frm_table" method="POST" class="form-inline" >
<?php echo CHtml::hiddenField('action','pageList')?>
<?php echo CHtml::hiddenField('merchant_id',$merchant_id)?>

<a href="<?php echo Yii::app()->createUrl($modulename."/index/pages_new",array(
  'merchant_id'=>$merchant_id
))?>" class="btn btn-primary">
<?php echo SingleAppClass::t("Add new")?> <i class="fa fa-plus"></i>
</a>

<table id="table_list" class="table table-hover">
<thead>
  <tr>
    <th width="5%"><?php echo SingleAppClass::t("ID")?></th>
    <th><?php echo SingleAppClass::t("Title")?></th>
    <th><?php echo SingleAppClass::t("Content")?></th>
    <th ><?php echo SingleAppClass::t("Icon")?></th>
    <th><?php echo SingleAppClass::t("HTML format")?></th>    
    <th><?php echo SingleAppClass::t("Sequence")?></th>
    <th><?php echo SingleAppClass::t("Date")?></th>
    <th><?php echo SingleAppClass::t("Actions")?></th>
  </tr>
</thead>
<tbody> 
</tbody>
</table>
</form>
</div>
