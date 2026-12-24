<?php
session_start();
$merchant_id = Yii::app()->functions->getMerchantID();
//for waiter screen function get_Order_Waiter_ScreenWise( $waiter_id, $merchant_id ) 

?> 
<div class="modal-dialog modal-lg" style="max-width: 95%;">
  <div class="modal-content">
    <div class="modal-header">
      <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo t("Waiter Screen")?> </h4>
      <span class="time card-dark label" id="demo"></span>
      <div class="card-body p-0">
        <div class="d-flex no-block">
          <div class="col-lg-8">
            <div class="card-details">
              <span><i class="fa fa-square text-info"></i> Crossed 5 Min</span>
              <span><i class="fa fa-square text-warning"></i> Crossed 10 Min</span>
              <span><i class="fa fa-square text-danger"></i> Crossed 15 Min</span>
            </div>
          </div>
          <div class="col-lg-4">
            <?php echo CHtml::dropDownList('waiter_id',isset($waiter_id)?($waiter_id):"",Yii::app()->functions->getWaiterNameDrp($merchant_id),array('class'=>'custom-select','data-validation'=>"required",'prompt'=>'Select Waiter','onchange'=>"waiter_onchange(this.value)"))?>
          </div>
        </div>
      </div>
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
    </div>
    
    <div class="modal-body">
          <div class="col-lg-3" id="search_order" style="margin-left:75%;margin-bottom:10px;display:none;">
            <div class="input-group cd-filter-content">
              <input type="search" id="waiter_order" class="form-control"  placeholder="Search Order">
              <div class="input-group-append">
                <span class="input-group-text btn-info text-white" id="basic-addon2"><i class="fa fa-search"></i></span>
              </div>
            </div>
          </div>
       
        <div id="order_not_found" style="display:none;">
            <div class="row">
              <div class="col-lg-11 col-md-11 m-l-20">
                  <div class="alert alert-info">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                      <h3 class="text-info text-center"><i class="fa fa-exclamation-circle"></i>  Waiter order not found...</h3>
                  </div>
                </div>
            </div>
        </div>
        <div class="row" id="waiter_wise_load">
        </div>
    </div>
    <div class="modal-footer">
      <div class="status-details">
        <span><i class="fa fa-check-circle"></i> Not Ready</span>
        <span><i class="fa fa-check-circle text-warning"></i> In Preperation</span>
        <span><i class="fa fa-check-circle text-info"></i> Ready to Served</span>
        <span><i class="fa fa-check-circle text-success"></i> Served</span>
      </div>
    </div>
  </div>
</div>
<style type="text/css">
  /*.table th, .table td
  {
    padding:0.29rem;
  }
  div#pos .card-body 
  {
    padding: 0.0rem;
  }*/
</style>
<script type="text/javascript">
  var test_waiter_id='';
  function waiter_onchange(waiter_id) 
  {
    var html_val='';
    $("#waiter_wise_load").html(html_val);
    $("#order_not_found").hide(200);
    
    test_waiter_id=waiter_id;
    if(waiter_id!=="")
    {
      waiterOrder(waiter_id);
    }
    else
    {
      $("#search_order").hide();
    }
  }

  function on_Waiter_Item_Click(order_id,item_id,kot_item_id,order_status,item_status)
  {
    busy(true);
    var params="action=By_Waiter_Item_Click&currentController=merchant";
    params+="&order_id=" + order_id;
    params+="&item_id=" + item_id;
    params+="&kot_item_id=" + kot_item_id;
    params+="&order_status=" + order_status;
    params+="&item_status=" + item_status;
    
    $.ajax({ 
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',       
      success: function(data)
      {
        if(test_waiter_id!=="")
        {
          busy(false);
          $("#waiter_order").val("");
          waiterOrder(test_waiter_id);
        }
      },
      error:function(data)
      {
        alert("error");       
      }  
    });
  }
</script>

<script type="text/javascript">
$(document).ready(function(){
  $("#waiter_order").on("keyup", function() {

      var value = $(this).val().toLowerCase();
      var order_id_array = $("input[name*='order_id']");
      var client_name_array = $("input[name*='client_name']");
      var status_array = $("input[name*='status']");
      var trans_type_array = $("input[name*='trans_type']");
      var time_interval_array = $("input[name*='time_interval']");
       
      var i=0;
      var html="";
      for(var p=0;p<order_id_array.length;p++) 
      {
       
        var order_id   = $(order_id_array[p]).val().toLowerCase();
        var client_name = $(client_name_array[p]).val().toLowerCase();
        var status   = $(status_array[p]).val().toLowerCase();
        var trans_type = $(trans_type_array[p]).val().toLowerCase();
        var time_interval = $(time_interval_array[p]).val().toLowerCase();
        
        if(order_id.match(value) || client_name.match(value) || status.match(value) || trans_type.match(value) || time_interval.match(value))
        {
          $("."+order_id).show(200);
        }
        else
        {
          i++;
          $("."+order_id).hide(200);
        }
      }
      
      if(order_id_array.length==i && i!==0)
      {
        
        $("#order_not_found").show(200);
      }
      else
      {
        $("#order_not_found").hide(200);
      }
      
     
  });
});
</script>