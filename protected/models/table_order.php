<?php
  $merchant_id       = Yii::app()->functions->getMerchantID();
  $getCustomerDetail = Yii::app()->functions->getCustomerByName($this->data['contact_no'],$merchant_id);
  $getFloordata      = Yii::app()->functions->getFloorName($merchant_id);
?>
<form id="frm-select_dinein_table" class="form-horizontal" method="post">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo t("Dinein Status")?></h4>
        <span class="time card-dark label" id="demo"></span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
      </div>
     
      <div class="card-body p-0">
        <ul class="nav nav-tabs customtab" role="tablist">
        <?php foreach ($getFloordata as $key => $value) { ?>
          <li class="nav-item" id="<?php echo trim($value['floor_id']);?>"> 
            <a class="nav-link" data-toggle="tab" rel="<?php echo trim($value['floor_id']);?>"  href="#<?php echo trim($value['floor_name']);?>" role="tab">
              <span class="hidden-sm-up"><i class="ti-home"></i></span> 
              <span class="hidden-xs-down"><?php print_r($value['floor_name'])?></span> 
            </a> 
          </li>
        <?php } ?>
        </ul>
        <div class="loader"></div>
        <div class="tab-content" id="tab_table">

        </div>
      </div>
      <div class="modal-footer">
       <!--  <button type="button" id="back_customer_order" class="btn btn-info waves-effect text-left btn-sm">change Order Type</button>
        <button type="submit" id="select_table_id" class="btn btn-info waves-effect text-left btn-sm">Select Table</button> -->
        <button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</form> 

<script type="text/javascript">
  if('<?php echo trim($getFloordata[0]['floor_id']);?>')
    {
      //$(this).find("li#1 > a#<?php echo trim($getFloordata[0]['floor_name']);?>").addClass("nav-link active show");
      var menulink  = "javascript:;";
      var menuclass = "click_tab_id";
      var menurel   = '<?php echo trim($getFloordata[0]['floor_id']);?>';
      var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
      $("#javascript").append(link);
      $(link.click());
    }

  $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) 
    {
      var target    = $(e.target).attr("rel"); // activated tab
      var menulink  = "javascript:;";
      var menuclass = "click_tab_id";
      var menurel   = target;
      var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
      $("#javascript").append(link);
      $(link.click());
    });
</script>





