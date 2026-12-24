<?php 
$item_id=$_POST['item_id'];
$order_id=$_POST['order_id'];
$dat=Yii::app()->functions->updateKotItemTable($item_id,$order_id);
?>