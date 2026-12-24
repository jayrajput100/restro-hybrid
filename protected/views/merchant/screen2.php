
<?php
session_start();
//session_set_cookie_params(3600,"/");
$merchant_id=Yii::app()->functions->getMerchantId();

if(!empty($_POST['id']))
{
$get_table_name=$_POST['id'];  
//$_SESSION['table_id']=$get_table_name;
}  


$kot_order_id=$_POST['kot_order_id'];
$get_floor_name=$_POST['floor'];
$waiter=$_POST['waiter'];
$order_id=$_POST['order_id'];
//depend payment button disabeled or enabeled
$order_status=$_POST['order_status'];

$customer_address1=$_POST['customer_address'];
//print_r($customer_address1);
$order_type=$_POST['order_type'];
$pickup_name=$_POST['pickup_customer_name'];
$pickup_order_type=$_POST['pickup_order_type'];
$phone=$_POST['phone'];
$cl=$_POST['client_id'];
$_SESSION['customer_name']=$_POST['customer_name'];

if($cl)
{
$client_name=Yii::app()->functions->ClientName($cl);  
}


//dump($client_name);
 echo CHtml::hiddenField('merchant_id',$merchant_id);
 echo CHtml::hiddenField('is_client_login',Yii::app()->functions->isClientLogin());
 echo CHtml::hiddenField('table_id',$get_table_name);
 echo CHtml::hiddenField('floor_id',$get_floor_name);
 echo CHtml::hiddenField('order_type',$order_type);
 echo CHtml::hiddenField('pickup_type',$pickup_order_type);
 echo CHtml::hiddenField('client_id',$cl); 
 echo CHtml::hiddenField('kot_order_id',$kot_order_id);

  ?>
  
 
<!--  <button class="btn btn-success hbtn" id="waiter_list" >Waiter List</button> !-->
 
  
    
    
      <div id="leftdiv">
      
       
         <!--css for search box -->           
            <style type="text/css">


            	.order-list-wrap {
    border: 1px solid #E4E7EA;
    border-top: 3px solid #3399FF;
    min-height: 100px;
    background: #FFFFFF;
    padding-bottom: 10px;
    padding-left: 5px;
    padding-right: 10px;
}
.input-block .value {
   
    
    text-align: right;
    text-transform: capitalize;
}
.item-order-list {
    padding-bottom: 5px;
    padding-top: 5px;
    border-bottom: 1px solid #E4E7EA;
  }


.item-row .a {
    width: 25px;
    text-indent: 5px;
}
.item-row .b {
    margin-right: 5px;
    width: 170px;
    word-break: normal;
}

              #tfheader{
            		background-color:#c3dfef;
            	}
            	#tfnewsearch{
            		float:right;
            		padding:20px;
            	}
            	.tftext{
            		margin: 0;
            		padding: 5px 15px;
            		font-family: Arial, Helvetica, sans-serif;
            		font-size:14px;
            		border:1px solid #0076a3; border-right:0px;
            		border-top-left-radius: 5px 5px;
            		border-bottom-left-radius: 5px 5px;
            	}
            	.tfbutton {
            		margin: 0;
            		padding: 5px 15px;
            		font-family: Arial, Helvetica, sans-serif;
            		font-size:14px;
            		outline: none;
            		cursor: pointer;
            		text-align: center;
            		text-decoration: none;
            		color: #ffffff;
            		border: solid 1px #0076a3; border-right:0px;
            		background: #0095cd;
            		background: -webkit-gradient(linear, left top, left bottom, from(#00adee), to(#0078a5));
            		background: -moz-linear-gradient(top,  #00adee,  #0078a5);
            		border-top-right-radius: 5px 5px;
            		border-bottom-right-radius: 5px 5px;
            	}
            	.tfbutton:hover {
            		text-decoration: none;
            		background: #007ead;
            		background: -webkit-gradient(linear, left top, left bottom, from(#0095cc), to(#00678e));
            		background: -moz-linear-gradient(top,  #0095cc,  #00678e);
            	}
            	/* Fixes submit button height problem in Firefox */
            	.tfbutton::-moz-focus-inner {
            	  border: 0;
            	}
            	.tfclear{
            		clear:both;
            	}
                
                                                
            </style>
       
		
	</head>
           <!--Css Completed--> 
       
           <form action="" method="post" accept-charset="utf-8">
           <div class="no-print">
               <div class="form-group">
                 <div class="form-group" id="ui">
                   <div class="input-group">
                           <?php
echo CHtml::textField('phone_no',''  
  ,array('onkeypress'=>'customersearch(event)',
  'class'=>'form-control pos-tip','placeholder'=>'enter your number to search with country code' ,
  
  )); 
  
 ?>             
        
 <div class="input-group-addon no-print" style="padding: 2px 8px; border-left: 0;">
<a class="customerdata-item tfbutton"  href="javascript:;"  tabindex="-1">
<i class="fa fa-plus" id="addIcon" style="font-size: 1.2em;"></i>
</a>
</div>
                               
                                    </div>
              <div style="clear:both;"></div>
                                </div>
                            </div>
          
          <div class="form-group">
                                        
                                     <div class="form-group" id="ui">
                                      <div class="input-group">
                          <?php echo CHtml::textField('barcode','',array('onkeypress'=>'focusNext(event)','class'=>'form-control pos-tip " ','height'=>900,'placeholder'=>'plz enter  the barcode here and press enter'));?>
        <div class="input-group-addon no-print" style="padding: 2px 7px; border-left: 0;">
<?php
echo CHtml::tag('button',
                array('class' => 'tfbutton','onclick'=>'clickbarcode()'),
                '<i class="fa fa-arrow-right" ></i>');

?>
</div>
                                        
                                    </div>
              <div style="clear:both;"></div>
                                </div>
                            </div>
           
 
           
            <div style="clear:both;"></div>
            <div class="customer" id="c12">
             <?php    //if($waiter)
           // {
           //   echo 'Waiter Name :'.$waiter;
           // }
            ?>
            </div>
               
       
  <br />
  
  
  
 
             <div class="table_name" style="border:2px solid black;">
              <?php 
        //echo CHtml::hiddenField('waiter_name',$waiter_name[0]['staff_first_name']);
             //dump($_SESSION);
            if($get_table_name)
            {
              
              
              
              if($_SESSION['customer_name'])
              {  
              echo  "Customer Name : ". $_SESSION['customer_name'];
              echo  " |  Table Number:".$get_table_name;
              }
              else  
              {
              if(isset($kot_order_id))
              {  
              echo  "   Table Number:".$get_table_name;
              //echo  " |  Order Id:#".$kot_order_id;
              }
              if($client_name[0]['first_name'])
              {
                echo "| Customer Name : ".$client_name[0]['first_name'];
              }  
            } 
           }  
            else if(isset($_SESSION['customer_name']))
            { 
                
              echo  ucfirst('<div id="details" >
               Customer Name : '. $_SESSION['customer_name']. '<br>
              Customer Address : '.$customer_address1.'<br>
              Order Type: '.$order_type.'<br>
              </div>');
              
               
            }
            elseif($phone)
            {
              echo  ucfirst('<div id="details" >
               Customer Name : '. $pickup_name. '<br>
              Customer Phone :'.$phone.'<br>
              Order Type: '.$order_type.'<br>
              </div>');


            }
            
            elseif ($order_type) 
            {
             echo "Order Type :".$order_type;
             echo "Order Id :".$order_id;
            }
            elseif ($pickup_order_type) 
            {
             echo "Order Type :".$pickup_order_type;
            }
              


            ?>
          </div>
            
           
           </div>
 
  

        <div id="print">
         
                                        <div style="background-color:#428BCA">
                                           
                                            <table id="table items table-striped table-bordered table-condensed table-hover" border="0" cellpadding="0" cellspacing="0">
                                                <thead>
                                                    <tr>
                                                        <th style="width:160px;color:#FFF; padding:10px 20px 10px; font-weight:normal;">Product</th>
                                                        <th style="width:85px; color:#FFF; padding:10px 0; font-weight:normal; ">Qty</th>
                                                        <th style="width:22%; color:#FFF; padding:5px 0; font-weight:normal;">SubTotal</th>
                                                        <th style="width:80px;color:#FFF; padding:10px 0; font-weight:normal;">Actions</th>
                                                        
                                                        
                                                        
                                                    </tr>
                                                </thead>
                                            </table>
</div>
</div>
</div>
</div>
</div>
                                        </div>
                                        <div id="protbldiv" style="height: 11px; min-height: 278px;">
                                           
                                               <div class="pos2" >
                                                
                                               
                                              
                                            
                                               </div>
                                               
                                          
                                            
                                            
                                        </div>
                                     
                                    </div> 
                               
<!-- Ending Of Print Class-->
<div style="clear:both; height:5px;"></div><div style="clear:both; height:5px;"></div><div style="clear:both; height:5px;"></div>
 <div id="left-bottom" style="text-align:center;">
  <table id="totalTable" style="width:100%; float:right; padding:5px; color:#000; background: #FFF;">
                                    <tbody>
                                   <tr>
<td style="padding: 5px 10px;border-top: 1px solid #DDD;">Extra Charge</td>
<td class="text-right" style="float:right;padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
<span id="extra">0.00</span>
</td>
<td style="padding: 5px 10px;border-top: 1px solid #DDD;">Total</td>
<td class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
<span id="total">0.00</span>
</td>
</tr>




<div style="clear:both; height:5px;"></div><div style="clear:both; height:5px;"></div>
<tr>
                                        <td style="padding: 5px 10px;">Order Tax                                            <a href="#" id="pptax2">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                        <td class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;">
                                            <span id="ttax2">0.00</span>
                                        </td>
                                        <td style="padding: 5px 10px;">Discount                                                                                        <a href="#" id="ppdiscount">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                                                                    </td>
                                        <td class="text-right" style="padding: 5px 10px;font-weight:bold;">
                                            <span id="tds">0.00</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 5px 10px; border-top: 1px solid #666; font-weight:bold; background:#333; color:#FFF;" colspan="2">
                                            Total Payable                                        </td>
                                        <td  style="padding:5px 10px 5px 10px; font-size: 14px;border-top: 1px solid #666; font-weight:bold; background:#333; color:#FFF;" colspan="2">
                                            <span id="gtotal"><?php echo $_POST['total']; ?></span>
                                        </td>
                                    </tr>




                                </tbody></table>
</div>
</div>
</div>
</div>
</div>
<div style="clear:both; height:5px;"></div>
<div style="clear:both; height:5px;"></div>
<div style="clear:both; height:5px;"></div>
  <div class="btn-group btn-group-justified">
 <div class="col-xs-4" style="padding: 0;">
<div class="btn-group-vertical btn-block">
<button type="button" class="btn btn-warning btn-block btn-flat" id="suspend" tabindex="-1">
Suspend </button>
<button type="button" class="btn btn-danger btn-block btn-flat" id="reset" tabindex="-1">
Cancel </button>
</div>
</div>
<div class="col-xs-4" style="padding: 0;">
<div class="btn-group-vertical btn-block">
<button type="button" class="btn btn-primary" id="print" onclick="window.print(); return false;">Print</button>
<button type="button" class="btn btn-info btn-block" id="kot" rel="<?php echo $order_id ?>" rez="<?php echo $cl ?>" rev="<?php session_start(); echo $get_table_name?>">Print KOT</button>
</div>
</div>
<div class="col-xs-4" style="padding: 0;">
<?php if($order_status=="Incomplete"){ ?>
<button type="button" class="btn btn-success btn-block" id="payment" rel="<?php echo $cl; ?>"  rev="<?php echo $get_table_name?>"style="height:60px;" tabindex="-1" disabled>
<i class="fa fa-money" style="margin-right: 5px;" ></i>Payment </button>

<?php }

else{ ?>
<button type="button" class="btn btn-success btn-block" id="payment" rel="<?php echo $cl; ?>"  rev="<?php echo $get_table_name?>"style="height:60px;" tabindex="-1">
<i class="fa fa-money" style="margin-right: 5px;" ></i>Payment </button>
<?php }
?>
</div>
<div style="clear:both; height:5px;">
 <button type="button" class="btn-block" id="split" style="background-color: #FBB499;" >Split Bill</button> 


</div>
</div>
</div>
                
       
  
   
  </div> <!--leftdiv-->

<div class="main">
<div id="cp">
 <div id="cpinner">
  <div id="catContainer">
   <div class="list_carousel">
    
        
         
          <ul id="cats">
          
           
          <?php 
          $menu=Yii::app()->functions->getPosMerchantMenu($merchant_id);
          $category=Yii::app()->functions->categoryItem();
          
       
          foreach($category as $val){ 
          
      
          if($val['cat_id']==1){
          
          ?>  
          
         <li class="active"><a class="gray" href="#tabs-<?php echo $val['category_name']?>" data-toggle="tab" id="tag" data-value="<?php echo $val['cat_id'] ?>" ><?php echo $val['category_name']?> </a> </li>
         <?php
         }else{ ?>
             <li><a class="gray" href="#tabs-<?php echo $val['category_name']?>" data-toggle="tab" id="tag" data-value="<?php echo $val['cat_id'] ?>" ><?php echo $val['category_name']?> </a> </li>
        <?php  }
        }
          
          ?>
          
  
     
                          
      </ul>
              
   
    <a class="prev" id="prev2" href="#"><span>prev</span></a> 
      <a class="next" id="next2" href="#"><span>next</span></a>
       <div class="pagination" id="pager2"></div>
   
   </div>
       
      
  </div>
 <div style="clear:both; height:5px;"></div>
 <div style="clear:both; height:5px;"></div>
 <div class="quick-menu">
   <div id="proContainer">
     <div id="ajaxproducts">
         
          <div id="proajax">
            <div class="tab-content">   
            
    
            <?php 
                 $category=Yii::app()->functions->categoryItem();
                 foreach($category as $val)
                 { if($val['cat_id']==1){
            ?>
                   
                  <div class="tab-pane active" id="tabs-<?php echo $val['category_name']?>">
                 <div id="item-list" style="height: 282px; min-height: 515px;">
                 <?php 
                    
                    $item=Yii::app()->functions->getItemByCategory($val['cat_id']); 
                    foreach($item as $val_item)
                    { ?>
             
             <div class="green">
          <?php if($val_item['photo']){ ?>  
          <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="pos-item btn-prni btn-default product pos-tip" ><i><img src="<?php echo Yii::app()->request->baseUrl; ?>/upload/<?php echo $val_item['photo']?>"></i>
          <?php } else{ ?>
         <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="pos-item btn-prni btn-default product pos-tip" ><i><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/default.png"></i>
         <?php } ?>
          <div class="left">
             <?php echo $val_item['item_name']?>
                        
          </div>
          
          <div class="right food-price-wrap">
             <?php if (is_array($val_item['prices']) && count($val_item['prices'])>=1):?>
              <?php if (!empty($val_item['discount'])):?>
              <div class="normal-price left">
               <strike><?php 
               echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
               </strike></div>
              <div class="sale-price left">
              <?php 
              echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']-$val_item['discount']));
              ?></div>
              <?php else :?>
              <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
              <?php endif;?>
             <?php endif;?>
          </div>
          </a>
           </div> 
          
         
                    
                   <?php     
                    } 
                 
                 ?>
                     </div></div>
             <?php 
                 
               }
               else
               {
                ?>
                <div class="tab-pane inactive" id="tabs-<?php echo $val['category_name']?>">
                 <div id="item-list" style="height: 282px; min-height: 515px;">
                 <?php 
                    
                    $item=Yii::app()->functions->getItemByCategory($val['cat_id']); 
                    foreach($item as $val_item)
                    { ?>
            <div class="green"> 
           <?php if($val_item['photo']){ ?>  
          <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="pos-item btn-prni btn-default product pos-tip" ><i><img src="<?php echo Yii::app()->request->baseUrl; ?>/upload/<?php echo $val_item['photo']?>"></i>
          <?php } else{ ?>
         <a href="javascript:;" rel="<?php echo $val_item['item_id']?>" class="pos-item btn-prni btn-default product pos-tip" ><i><img src="<?php echo Yii::app()->request->baseUrl; ?>/assets/images/default.png"></i>
         <?php } ?>
          <div class="left">
             <?php echo $val_item['item_name']?>
                       
          </div>
          <div class="right food-price-wrap">
             <?php if (is_array($val_item['prices']) && count($val_item['prices'])>=1):?>
              <?php if (!empty($val_item['discount'])):?>
              <div class="normal-price left">
               <strike>
               <?php 
               echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
               </div>
               </strike>
              <div class="sale-price left">
              <?php 
              echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']-$val_item['discount']));
              ?></div>
              <?php else :?>
              <?php echo displayPrice(getCurrencyCode(),prettyFormat($val_item['prices'][0]['price']))?>
              <?php endif;?>
             <?php endif;?>
          </div>
          
         </a>
         </div>
                    
                   <?php     
                    } 
                 
                 ?>
                     </div> </div>
               
               <?php 
               
                }
                    
             }
             ?>
    <!----Completed Coding Of Dynamic Tab cotent-->            
                
                                      
             
                           
                                            
                                            
                                     
                                            
    <div style="clear:both;"></div>
   </div>
  </div>
 </div>
 screen 1:  
  <div style="clear:both;"  id="screen" style="display: none;"></div>
   
    
<table id="two">
    <tbody>
        <tr>
            <td>Screen </td>
            <td>2</td>
            <td></td>
        </tr>
    </tbody>
</table>
</div>
</div>
</div>
</div>
</div>

</div>
  
   <div style="clear:both;"></div>
 </div>

 </div>
  </div>
 </form>   
 

 </div>
 </div>
 <div class="clear"></div>
<!--END GRID menu-wrap-->
  <button id="sp_bill" class="btn btn-default">Bill </button>
 <div id="javascript" style="display:none;"></div>

  


<script type="text/javascript">
function focusNext( evt) {
    evt = (evt) ? evt : event;
    var id=document.getElementById('barcode').value;
    
    var charCode = (evt.charCode) ? evt.charCode :
        ((evt.which) ? evt.which : evt.keyCode);
    if (charCode == 13) 
    {
//    alert(id);    
    var menulink = "javascript:;";
    var menuclass = "menu-item-sequence";
    var menurel = id;
    //         <---call the link when enter the product -id-->       //
    var link = $('<a href="'+menulink+'" class="'+menuclass+'" rel="'+menurel+'">');
    $("#javascript").append(link);
    $(link.click());
    
        }
               
    } 
   function clickbarcode()
   {
    var id=document.getElementById('barcode').value;
    var menulink = "javascript:;";
    var menuclass = "menu-item-sequence";
    var menurel = id;
    //         <---call the link when enter the product -id-->       //
    var link = $('<a href="'+menulink+'" class="'+menuclass+'" rel="'+menurel+'">');
    $("#javascript").append(link);
    $(link.click()); 

   } 
</script>
<script type="text/javascript">
function customersearch(evt) {
    evt = (evt) ? evt : event;
     var id;
    id=document.getElementById('phone_no').value;
     //alert(id);
   
    var charCode = (evt.charCode) ? evt.charCode :
        ((evt.which) ? evt.which : evt.keyCode);
    if (charCode == 13) 
    {
   
       $("#phone_no").blur();
    

    var menulink = "javascript:;";
    var menuclass = "menu-item-customersearch-detail";
    var menurel = id;

    //         <---call the link when enter the product -id-->       //
    var link = $('<a href="'+menulink+'" class="'+menuclass+'" rel="'+menurel+'">');
    $("#javascript").append(link);
    $(link.click());
  
   
     }
   
               
    } 
</script>
<script type="text/javascript">
 function okcustomer(){
   var id="\\";
   id=document.getElementById('phone_no').value;
    var menulink = "javascript:;";
    var menuclass = "menu-item-customersearch-detail";
    var menurel = id;
    //        
    var link = $('<a href="'+menulink+'" class="'+menuclass+'" rel="'+menurel+'">');
    $("#javascript").append(link);
    $(link.click());
    }
    

</script>

<script>
function table(){
var table_type=document.getElementById("table_id").value;
//alert(table_id)
if(table_id==0)
{
document.location.href="<?php  echo Yii::app()->request->baseUrl; ?>/merchant/tables";   
}
}
</script>
<script>


                        $('#cats').carouFredSel({
                            auto: false,
                            prev: '#prev2',
                            next: '#next2',
                            pagination: "#pager2",
                            mousewheel: true,
                            swipe: {
                                onMouse: true,
                                onTouch: true
                            }
                        });
</script>

<script type="text/javascript">
function takewaiter()
{
 var id=document.getElementById("waiter_id").value;
 if(id){
 //var urlToPost='<?php echo Yii::app()->request->baseUrl; ?>/merchant/pos';
 var url = 'pos';
var form = $('<form  method="post">' +
  '<input type="hidden" id="waiter" name="waiter" value="' + id+ '" />' +
  '</form>');
$('body').append(form);
$(form).submit();




}

}
</script>
<!-                          Keyboard section                                                     ->
<script type="text/javascript">

    $("#phone_no").keyboard({
         
        usePreview:false,
        preventPaste: true,
        
        alwaysOpen: false,
        openOn: 'click',
        layout: 'custom',
         display: {
              'a': '\u2714:Accept (Shift-Enter)',
              'accept': 'Accept:Accept (Shift-Enter)',
              'enter2':'Enter:Enter ',
              'bksp': 'Bksp:Backspace',
              'b': '\u2190:Backspace',
              'c': '\u2716:Cancel (Esc)',
              'cancel': 'Cancel:Cancel (Esc)',
              'clear': 'C:Clear'

         },
         position: {
        of: $(window), // null = attach to input/textarea; use $(sel) to attach elsewhere
        my: 'center bottom',
        at: 'center bottom',
        at2: 'center bottom' // used when "usePreview" is false
    }, 

                                     
                                       
                                         customLayout: {
                                             'default': [
                                                 '1 2 3 {b}',
                                                 '4 5 6 {clear}',
                                                 '7 8 9 0 ',
                                                 '{accept} {cancel}'
                                             ]
                                         },
        accepted : function(event, keyboard, el){
        id=document.getElementById('phone_no').value;
    var menulink = "javascript:;";
    var menuclass = "menu-item-customersearch-detail";
    var menurel = id;
    //        
    var link = $('<a href="'+menulink+'" class="'+menuclass+'" rel="'+menurel+'">');
    $("#javascript").append(link);
    $(link.click());
    },
                          
                                         
    });

   //display virtual keyboard for barcode
 $("#barcode").keyboard({
        usePreview:false,
        restrictInput: true,
        preventPaste: true,
        
        alwaysOpen: false,
        openOn: 'click',
        layout: 'custom',
        
         display: {
              'a': '\u2714:Accept (Shift-Enter)',
              'accept': 'Accept:Accept (Shift-Enter)',
              'enter2':'Enter :Enter', 
              'bksp': 'Bksp:Backspace',
              'b': '\u2190:Backspace',
              'c': '\u2716:Cancel (Esc)',
              'cancel': 'Cancel:Cancel (Esc)',
              'clear': 'C:Clear'

         }, 
         position: {
        of: $(window), // null = attach to input/textarea; use $(sel) to attach elsewhere
        my: 'center bottom',
        at: 'center bottom',
        at2: 'center bottom' // used when "usePreview" is false
    },
 

                                  
                                      
                                         customLayout: {
                                             'default': [
                                                 '1 2 3 {b}',
                                                 '4 5 6 {clear}',
                                                 '7 8 9 0 ',
                                                 '{accept} {cancel}'
                                             ]
                                         },
      accepted : function(event, keyboard, el)
      {
           
      var id=document.getElementById('barcode').value;
      var menulink = "javascript:;";
    var menuclass = "menu-item-sequence";
    var menurel = id;
    //         <---call the link when enter the product -id-->       //
    var link = $('<a href="'+menulink+'" class="'+menuclass+'" rel="'+menurel+'">');
    $("#javascript").append(link);
    $(link.click());

      }
                                         
});

 </script>
 <script type="text/javascript">
 //keyboard action for barcode
 


$.extend($.keyboard.keyaction, {
 
 enter:function(base)
 {
  base.accept();
 }
  

});
/*
$.keyboard.keyaction.enter = function(base){
  if (base.el.tagName === "INPUT") {
    base.accept();      // accept the content
    // submit form on enter
  } 
};
*/
  
</script> 
                
