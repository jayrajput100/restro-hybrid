<div class="timepicker" 
		 id="DateMiniCountdown<?php echo $x ?>"  
		 data-date=" <?php echo $db_time ?>">
</div>
<html class="uk-notouch">
	<head lang="en">
		<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/TimeCircles.js"></script>
	</head>
	<div class="wrapper">
		<header class="site-header">
		<div class="mobile-menu-left-overlay"></div>
		</header>
		 <h2 style="color:black"><strong>Order Queue In Kitchen</strong></h2>
		<div class="tbl">
			<div class="tbl-row">
				<div class="tbl-cell col-lg-12">
				<!-- Feature Use this code -->
				<!--	
				<?php $item = Yii::app()->functions->getkotitemstatus2();?>
        <?php //print_r($item);?>
        <?php foreach($item as $key => $value) { ?>
        <?php $kot_order[]=Yii::app()->functions->getKotOrder2($value['order_id']);?>
        <?php } ?>
      	<?php foreach ($kot_order as $key => $v2) {?>
      	<?php foreach($v2 as $val){?>
      	<?php  print_r($val['kot']['order_type']);?>
      	<?php } }?>
      	 -->
					<select class="col-md-6"  onmousedown="this.value='';" onchange="select_value(this.value);" id="order_type">
					  <option value="all_1">All  </option>
						<option value="table_order_2" >Table Order</option>
						<option value="delivery_3"    >Delivery</option>
						<option value="pickup_4"      >Pick up</option>		
					</select>
				</div>
			</div>
		</div>
		<div class="page-content" id="grid-2"> 
		</div>
<script type="text/javascript">
  function complete_item_id(val_btn) 
    {
       event.preventDefault();
      var item_status;
      var item         = val_btn.split('-');
     
      var order_id     = item[0];
      var item_id      = item[1];
      var status       = item[2];
      /*
      if(status=="Assign")
        {
          item_status = "Accept";         
        }
      else if(status=="Accept")
        {
          item_status = "Prepared";         
        }
      
      var params="action=update_Order&currentController=merchant&order_id="+order_id+"&item_id="+item_id+"&item_status="+item_status;
    
      $.ajax({    
          type : "POST",
          url  : ajax_url,
          data : params,
          dataType: 'json',       
          success: function(data)
            {
              //location.reload();
            },
          error:function(data)
            {
              //alert("Error");
            } 
          });
          */
    } 
</script>
	</div>
</div>
</html>

<script>
	function takevalue(id,floor)
		{
				//var id=document.getElementById("tables_button").value;
			if(id)
				{
				 //var urlToPost='<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos';
					var url = '<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos/';
					var form = $('<form action="' + url + '" method="post">' +
						'<input type="hidden" id="id" name="id" value="' + id+ '" />' + '<input type="hidden" id="floor" name="floor" value="' + floor + '" />' +
						'</form>');
					$('body').append(form);
					$(form).submit();
				}
		}
</script>
<script type="text/javascript">
	function delete_item_id(order_id,item_id)
		{
	       		
			var params="action=DeleteItemId&currentController=merchant&order_id="+order_id+"&item_id="+item_id;
			busy(true);
			$.ajax({    
							type: "POST",
							url: ajax_url,
							data: params,
							dataType: 'json',       
							success: function(data)
								{
									//$.UIkit.notify("Item deleted!!");
									//setTimeout('window.location.href=window.location.href;', 10);
								   // start(2000);
								},
							error:function(data)
								{
									alert("Error");
								} 
						});
			//start(5000);
		}
	function assign_to_chef(order_id,item_id)
		{  
			
			var params="action=AssignToChef&currentController=merchant&order_id="+order_id+"&item_id="+item_id;
			busy(true);
			$.ajax({    
							type: "POST",
							url: ajax_url,
							data: params,
							dataType: 'json',       
							success: function(data)
								{
									//$.UIkit.notify("Assign to chef successfully!!");
									//$("tr #item_"+item_id).css('background-color','red');
									 //start(2000);
								},
							error:function(data)
								{
									//alert("Error");
								} 
						});

			//start(5000);
		}
</script>
<script type="text/javascript">
	function delete_table(order_id)
		{   
			
			var params="action=DeleteKotTBL&currentController=merchant&order_id="+order_id;
			busy(true);
			$.ajax({    
				type: "POST",
				url: ajax_url,
				data: params,
				dataType: 'json',       
				success: function(data)
				{
					//$.UIkit.notify("Order deleted!!");
					//setTimeout('window.location.href=window.location.href;', 1000);
					 
				},
				error:function(data)
					{
										
					} 
			});
         // start(5000);
	
		}
</script>
<script type="text/javascript">
	 var timer ;
	function loadNowPlaying()
		{   
            var order_type=$("#order_type").val();
           if(order_type=='all_1')
           {   

            	$("#grid-2").load("updatescreen");
		   }
		 
		   else if(order_type==='table_order_2')
		   {
		    $("#order_type").css('margin-top','-33px');
            $("#order_type").css('margin-bottom','10px');
		    $("#grid-2").load("updatescreen .table1");
		   }
		   else if(order_type=="pickup_4")
		   {
		   	$("#order_type").css('margin-top','-33px');
            $("#order_type").css('margin-bottom','10px');
		   	$("#grid-2").load("updatescreen .pickup");
		   }
           else if(order_type=="delivery_3")
		   {
		   	$("#order_type").css('margin-top','-33px');
            $("#order_type").css('margin-bottom','10px');
		   	$("#grid-2").load("updatescreen .delivery");
		   }
		    
 


		}
	
  var timer;
  function loadNowPlaying()
    {
      $("#grid-2").load("updatewaiterkotscreen");
    }
    function start()
    {
       timer=setInterval(function(){loadNowPlaying()},1000);
         //alert("start");
    }  
    function stop()
  {
      try{
          clearInterval(timer);
         //alert("stop");
      }
      catch(err){

      }
   }
    $('#grid-2').css('cursor','default');
    $('.container').css('cursor','default');
    start(); 



</script>

</script>

