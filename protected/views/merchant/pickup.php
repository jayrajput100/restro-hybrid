<?php
$merchant_id=Yii::app()->functions->getMerchantId();

 echo CHtml::hiddenField('merchant_id',$merchant_id);
  echo CHtml::hiddenField('is_client_login',Yii::app()->functions->isClientLogin());
  ?>
  
 
  
    <br />
    <br />
    <br />
    <div id="cpinner">
  
   <div class="list_carousel">
          <ul id="cats">
            <li class="active"><a class="gray" href="#tabs-all" data-toggle="tab" id="tag" data-value="1" >All </a></li>
            <li ><a class="gray" href="#tabs-online" data-toggle="tab" id="tag" data-value="2" >Online </a> </li>
            <li ><a class="gray" href="#tabs-offline" data-toggle="tab" id="tag" data-value="3" >Offline(Pos) </a> </li>
          </ul>  
          
   
  </div>
  <br/><br/><br/>
  <div>
    





   <div id="proContainer">
     <div id="ajaxproducts">
       <!------ Items Here-->  
          <div id="proajax">
          <div class="tab-content">
            <div class="tab-pane active" id="tabs-all">  
         <?php 
           
           $data=Yii::app()->functions->getPickupOrder();
           print_r($data);
            $color_table=Yii::app()->functions->getcolorkot();
            //print_r($color_table);  
               // print_r($color_table);
           //print_r($data);
           if(isset($data))
           {

           
           foreach($data as $val_key=>$val)
           {
                  
                if(in_array($val['order_id'], $color_table))
                { ?>
                    <button id="pickup_button" class="yellow bot" value="<?php echo $val['order_id']; ?>" onclick="js:pickup(this.value)"><?php  echo $val['full_name'].'   '. 'order_no :' .$val['order_id']  ?><br/>ETA:-<?php echo $val['delivery_time'] ?></button>

              <?php  }                
                        
          
            else{
           ?>
             <button id="pickup_button" class="white bot" value="<?php echo $val['order_id']; ?>" onclick='js:pickup(this.value,<?php echo $val['client_id'] ?>,"<?php echo $val['merchant_order_id'] ?>")'><?php  echo $val['full_name'].'   '. 'order_no :' .$val['order_id']  ?><br/>ETA:-<?php echo $val['delivery_time'] ?></button>
            <?php 
             }
               
            }
           } 
            ?>
            <?php 
            $data=Yii::app()->functions->PickupOrderDisplay();
             foreach($data as $val)
           { ?>
          <button id="pickup_button2" class="yellow bot" value="<?php echo  $val['kot_order_id']; ?>" onclick="js:pickup(this.value)"><?php echo  'Pick Up Order no :' .$val['order_id']; ?></button>
         <?php }
           ?> 
           </div>
           <div class="tab-pane inactive" id="tabs-online"> 
           <?php 
           
           $data=Yii::app()->functions->getPickupOrder();
           //print_r($data);
            $color_table=Yii::app()->functions->getcolorkot();
            //print_r($color_table);  
               // print_r($color_table);
           //print_r($data);
           if(isset($data))
           {


           foreach($data as $val_key=>$val)
           {
                  
                if(in_array($val['order_id'], $color_table))
                { ?>
                    <button id="pickup_button" class="yellow bot" value="<?php echo $val['order_id']; ?>" onclick="js:pickup(this.value)"><?php  echo $val['full_name'].'   '. 'order_no :' .$val['order_id']  ?><br/>ETA:-<?php echo $val['delivery_time'] ?></button>

              <?php  }                
                        
          
            else{
           ?>
             <button id="pickup_button" class="white bot" value="<?php echo $val['order_id']; ?>" onclick="js:pickup(this.value)"><?php  echo $val['full_name'].'   '. 'order_no :' .$val['order_id']  ?><br/>ETA:-<?php echo $val['delivery_time'] ?></button>
            <?php 
             }
               
            }
            }
            ?>
             
           </div>
           <div class="tab-pane inactive" id="tabs-offline"> 
           <?php 
            $data=Yii::app()->functions->PickupOrderDisplay();
            if(isset($data))
             {

             
             foreach($data as $val)
           { ?>
           <button id="pickup_button2" class="yellow bot" value="<?php echo  $val['kot_order_id']; ?>" onclick="js:pickup(this.value)"><?php echo  'Pick Up Order no :' .$val['order_id']; ?></button>
         <?php }

             }
           ?>
             
          </div>
         </div>
        <div style="clear:both;"></div>
      </div>
  
   <div style="clear:both;"></div>
 </div></div>
  

             <button class="yellow cot"></button>Offline <BR>
             <button class="white cot"></button>Online <br>            
              
  
 
 
 <div class="clear"></div>
<!--END GRID menu-wrap-->
  <div id="myformcontainer"></div>
  <script>
  function pickup(id,c_id,order_id)
{
//var id=document.getElementById("tables_button").value;
 if(id){
 //var urlToPost='<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos';
 var url = '<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos/';
var form = $('<form action="' + url + '" method="post">' +
  '<input type="hidden" id="order_id" name="order_id" value="' + order_id+ '" />' +
   '<input type="hidden" id="pickup_order_type" name="pickup_order_type" value="pickup" />' +
  '<input type="hidden" id="client_id" name="client_id" value="' + c_id + '" />' +
  '</form>');
$('body').append(form);
$(form).submit();




}


}
</script>

  
 

  



