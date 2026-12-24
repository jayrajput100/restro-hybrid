<?php
$merchant_id       = Yii::app()->functions->getMerchantID();
$getCustomerDetail = Yii::app()->functions->getCustomerByName($this->data['contact_no']);
$getFloordata      = Yii::app()->functions->getFloorName($merchant_id);

?>
<form id="frm-select_dinein_table" class="form-horizontal" method="post">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <?php echo CHtml::hiddenField('action','SelectDineTable')?>
        <?php echo CHtml::hiddenField('merchant_id',$merchant_id)?>
        <?php echo CHtml::hiddenField('client_id',$getCustomerDetail[0]['client_id'])?>
        <?php echo CHtml::hiddenField('contact_phone',$getCustomerDetail[0]['contact_phone'])?>
        <?php echo CHtml::hiddenField('client_name',$getCustomerDetail[0]['first_name'].' '.$getCustomerDetail[0]['last_name']);?>
        <?php echo CHtml::hiddenField('order_type','dinein');?>
        <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo t("Select a Table")?> </h4>
        <span class="time card-dark label" id="demo"></span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
      </div>
      <div class="row">
        <label class="modal-title ribbon ribbon-default ribbon-right m-r-40"><?php print_r($getCustomerDetail[0]['first_name'].' '.$getCustomerDetail[0]['last_name']);?>
       </label> 
    </div>
    <div class="card-body p-0">
      <div class="tab-scroller tab-scroller-left"><i class="fa fa-arrow-circle-left" style="color: aliceblue;"></i></div>
      <div class="tab-scroller tab-scroller-right"><i class="fa fa-arrow-circle-right" style="color: aliceblue;"></i></div>
      <div class="tab-wrapper">
        <ul class="nav nav-tabs customtab" role="tablist">
          <?php foreach ($getFloordata as $key => $value) { ?>
            <li class="nav-item" id="<?php echo trim($value['floor_id']);?>"> 
              <a class="<?php if($key==0){ echo "nav-link active"; } else { echo "nav-link"; } ?>" data-toggle="tab" rel="<?php echo trim($value['floor_id']);?>"  href="#<?php echo trim($value['floor_name']);?>" role="tab">
                <span class="hidden-sm-up"><i class="ti-home"></i> </span> 
                <span class="hidden-xs-down"><?php print_r($value['floor_name']); ?></span> 
              </a> 
            </li>
          <?php } ?>
        </ul>
      </div>
      <div class="tab-content" id="tab_table">
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" id="back_customer_order" class="btn btn-info waves-effect text-left btn-sm">change Order Type</button>
      <button type="button" id="select_table_id" class="btn btn-info waves-effect text-left btn-sm">Select Table</button>
      <button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
</form> 

<script type="text/javascript">
  if('<?php echo trim($getFloordata[0]['floor_id']);?>'){
    //$(this).find("li#1 > a#<?php echo trim($getFloordata[0]['floor_name']);?>").addClass("nav-link active show");
    var menulink  = "javascript:;";
    var menuclass = "click_tab_id";
    var menurel   = '<?php echo trim($getFloordata[0]['floor_id']);?>';
    var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  }

  $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    var target    = $(e.target).attr("rel"); // activated tab
    var menulink  = "javascript:;";
    var menuclass = "click_tab_id";
    var menurel   = target;
    var link      = $('<a href="' + menulink + '" class="' + menuclass + '" rel="' + menurel + '">');
    $("#javascript").append(link);
    $(link.click());
  });
 
</script>
<style type="text/css">
  .closeBtn:focus {
    outline: none;
  }
  .close {
    color: gray;
  }
  .tab-wrapper {
    position: relative;
    margin: 0 auto;
    overflow: hidden;
    padding: 0px;
    height: 51px;
  }
  .nav-link .active .show {
    border-bottom: 0px solid #dee2e6;
  }
  .list {
    position: absolute;
    left: 0px;
    top: 0px;
    min-width: 3500px;
    margin-top: 0px;
  }
  .list li {
    display: table-cell;
    position: relative;
    text-align: center;
    cursor: grab;
    cursor: -webkit-grab;
    color: #efefef;
    vertical-align: middle;
  }
  .tab-scroller {
    text-align: center;
    cursor: pointer;
    display: none;
    padding: 13px;
    white-space: no-wrap;
    vertical-align: middle;
    background-color: #1976d2;
    width: 35px;
  }
  .tab-scroller-right {
    float: right;
  }
  .tab-scroller-left {
    float: left;
  }
  #itemList {
    border-radius: 2px;
  }
  small {
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .form-control {
    min-height: 20px;
  }
</style>
<script type="text/javascript">
  var hidWidth;
  var scrollBarWidths = 40;
  var widthOfList = function() {
    var itemsWidth = 0;
    $('.customtab li').each(function() {
      var itemWidth = $(this).outerWidth();
      itemsWidth += itemWidth;
    });
    return itemsWidth;
  };

  var widthOfHidden = function() {
    return (($('.tab-wrapper').outerWidth()) - widthOfList() - getLeftPosi()) - scrollBarWidths;
  };

  var getLeftPosi = function() {
    return $('.customtab').position().left;
  };

  var reAdjust = function() {
    if (($('.tab-wrapper').outerWidth()) < widthOfList()) {
      $('.tab-scroller-right').show();
    } else {
      $('.tab-scroller-right').hide();
    }

    if (getLeftPosi() < 0) {
      $('.tab-scroller-left').show();
    } else {
      $('.item').animate({
        left: "-=" + getLeftPosi() + "px"
      }, 'slow');
      $('.tab-scroller-left').hide();
    }
  }
  reAdjust();
  $(window).on('resize', function(e) {
    reAdjust();
  });

  $('.tab-scroller-right').click(function() {
    $('.tab-scroller-left').fadeIn('slow');
    $('.tab-scroller-right').fadeOut('slow');
    $('.customtab').animate({
      left: "+=" + widthOfHidden() + "px"
    }, 'slow', function() {});
  });

  $('.tab-scroller-left').click(function() {
    $('.tab-scroller-right').fadeIn('slow');
    $('.tab-scroller-left').fadeOut('slow');
    $('.customtab').animate({
      left: "-=" + getLeftPosi() + "px"
    }, 'slow', function() {});
  });
</script>




