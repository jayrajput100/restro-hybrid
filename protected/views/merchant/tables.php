<?php
  $merchant_id = Yii::app()->functions->getMerchantId();
  $c_id = $_POST['id'];
  $na   = $_POST['name'];
  $name = trim($na);
  
  echo CHtml::hiddenField('merchant_id', $merchant_id);
  echo CHtml::hiddenField('is_client_login', Yii::app()->functions->isClientLogin());
?>

<?php
  $merchant_id = Yii::app()->functions->getMerchantID();
  $data        = Yii::app()->functions->getFloorName($merchant_id);
?>

<div class="modal-dialog modal-lg">
  <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
          <?php echo t("Table : Order")?>
        </h4>
        <span class="time card-dark label" id="demo"></span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
      </div>
       <div class="card-body p-0">
        <ul class="nav nav-tabs customtab" role="tablist">
          <li class="nav-item"> 
            <a class="nav-link active show" data-toggle="tab"  href="#<?php echo trim($data[0]['floor_name']);?>" role="tab" aria-selected="true">
              <span class="hidden-sm-up"><i class="ti-home"></i></span> 
              <span class="hidden-xs-down"><b><?php print_r($data[0]['floor_name']);?></b></span> 
            </a> 
          </li>
          <?php foreach ($data as $key => $value) { ?>
          <?php if($data[0]['floor_id'] != $value['floor_id']){ ?>
          <li class="nav-item" id="<?php echo trim($value['floor_id']);?>"> 
            <a class="nav-link" data-toggle="tab"  href="#<?php echo trim($value['floor_name']);?>" role="tab">
              <span class="hidden-sm-up"><i class="ti-home"></i></span> 
              <span class="hidden-xs-down"><b><?php print_r($value['floor_name'])?></b></span> 
            </a> 
          </li>
          <?php } ?> 
          <?php } ?>
        </ul>
        <div class="tab-content" id="tab_table"></div>
      </div>
  </div>
</div>

<script type="text/javascript">
if('<?php echo trim($data[0]['floor_name']);?>')
{
  var menulink  = "javascript:;";
  var menuclass = "click_tab_id";
  var menurel   = '<?php echo trim($data[0]['floor_name']);?>';
  var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
  $("#javascript").append(link);
  $(link.click());
}

$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) 
{
  var target    = $(e.target).attr("href") // activated tab
  var menulink  = "javascript:;";
  var menuclass = "click_tab_id";
  var menurel   = target;
  var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');

  $("#javascript").append(link);
  $(link.click());
});
</script>