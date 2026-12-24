<?php
  $row='';
  $item_data='';
  $price_select='';
  $size_select='';
  if (array_key_exists("row",(array)$this->data)){
    $row=$this->data['row'];	
    $item_data=$_SESSION['kr_item1'][$row];
    $price=Yii::app()->functions->explodeData($item_data['price']);
    if (is_array($price) && count($price)>=1){
      $price_select=isset($price[0])?$price[0]:'';
      $size_select=isset($price[1])?$price[1]:'';
    }
    $row++;
  }
  $data  = Yii::app()->functions->getItemSequenceById($this->data['item_sequence_id']);
  $disabled_website_ordering = Yii::app()->functions->getOptionAdmin('disabled_website_ordering');
  $hide_foodprice = Yii::app()->functions->getOptionAdmin('website_hide_foodprice');
  echo CHtml::hiddenField('hide_foodprice',$hide_foodprice);
?>

<?php if (is_array($data) && count($data)>=1):?>
    <?php $data = $data[0];?>

    <form class="frm-fooditem" id="frm-fooditem" method="POST" onsubmit="return false;">
    <?php echo CHtml::hiddenField('action','addToPosCart')?>
    <?php echo CHtml::hiddenField('item_id',$data['item_id'])?>
    <?php echo CHtml::hiddenField('row',isset($row)?$row:"")?>
    <?php echo CHtml::hiddenField('merchant_id',isset($data['merchant_id'])?$data['merchant_id']:'')?>
    <?php echo CHtml::hiddenField('discount',isset($data['discount'])?$data['discount']:"" )?>
    <?php echo CHtml::hiddenField('currentController','store')?>

    <?php 
      if ($data['two_flavors']==2){
          $data['prices'][0]=array('price'=>0,'size'=>'');
          echo CHtml::hiddenField('two_flavors',$data['two_flavors']);
        }
    ?>


    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"> <?php echo qTranslate($data['item_name'],'item_name',$data)?></h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        </div>
        <div class="modal-body">
        
        </div>
        <div class="modal-footer">
          <input type="button" value="<?php echo empty($row)?Yii::t("default","Add to cart"):Yii::t("default","Update cart");?>"  class="pos_cart btn-sm btn waves-effect waves-light btn-info">
          <button type="button" class="btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>

<?php else :?>
    <script>
      uk_msg_warning('Sorry but we cannot find what you are looking for');
    </script>
<?php endif;?>
