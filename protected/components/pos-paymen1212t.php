
<?php 
      $merchant_id=Yii::app()->functions->getMerchantId();
      $c_id=$this->data['client_id'];
      $table_id=$this->data['table_id'];
     //print_r($c_id);
?>
   <?php 
         

   ?>

     
       
     
        <form id="frm-delivery" class="frm-delivery uk-form" method="POST" >
        <a href="javascript:close_fb();"  class="close_receipt" style="
    display: block;
    padding: 5px;
    position: absolute;
    right: 10px;
    top: 5px;"><i class="fa fa-times"></i></a>  
        <?php echo CHtml::hiddenField('action','placeOrder2')?>
        <?php echo CHtml::hiddenField('country_code',$merchant_info['country_code'])?>
        <?php echo CHtml::hiddenField('currentController','store')?>
        <?php echo CHtml::hiddenField('merchant_id',$merchant_id);
         echo CHtml::hiddenField('c_id',$c_id);
        echo CHtml::hiddenField('delivery_type',$s['kr_delivery_options']['delivery_type']);
        echo CHtml::hiddenField('table',$table_id);
          //print_r($c_id); 
        ?>
        <?php if (isset($is_guest_checkout)):?>
        <?php echo CHtml::hiddenField('is_guest_checkout',2);?>
        <?php endif;?>
              
        <?php echo CHtml::hiddenField('cart_tip_percentage','')?>  
        <?php echo CHtml::hiddenField('cart_tip_value','')?>  
        
    
       <h3  ><?php echo Yii::t("default","Finalize Payment")?></h3>     
      <b><hr></b>

      <div class="grid" style="width: 400px;
    min-height: 350px;
    padding: 10px 20px;
    background: #FFFFFF;
    font-size: 13px;
    font-family: 'PT Sans', sans-serif;">
      <div class="grid-1 left" style="float: left;">
       <div class="order-list-wrap">
          <h3 style="background: #F2F2F2;
    color: #000;
    margin-bottom: 3px;
    margin-top: 3px;
    padding: 1px 5px;
    font-size: 14px;
    text-transform: capitalize;"><?php echo Yii::t("default","Your Order")?></h5>
          <div class="item-order-wrap"></div>
        Amount : <input name="amount[]" type="text" id="amount_1"
             class="pa form-control kb-pad amount" readonly="true"/>         
          
         
        </div> <!--order-list-wrap-->
       

        
        <?php Widgets::merchantPaymentList($merchant_id);?>       
        
        
        <!--tips section-->
        <!--END tips section-->
        
        
       </form>
       <br/>

        <div id="multi-payment" style="display: none;">
        <div class="uk-panel uk-panel-box">
         
        <button type="button" class="close close-payment" style="margin: -10px 0px 0 0;"><i class="fa fa-2x">&times;</i></button>
        Amount : <input name="amount[]" type="text" id="amount_2"
             class="pa form-control kb-pad amount" style="width:80px" oninput="calculate()" />  
         <select style="width:80px">
         <option value="0">Cash</option>  
         <option value="1">Credit Card</option>
         <option value="2">Cheque</option>
         <option value="3">Other</option>
         </select>


        <div class="pcc_1" style="display: none;">
                                                <div class="form-group">
                                                    <input type="text" id="swipe_1" class="form-control swipe" placeholder="Swipe">
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input name="cc_no[]" type="text" id="pcc_no_1" class="form-control" placeholder="Credit Card No">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">

                                                            <input name="cc_holer[]" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            
                                                            <select name="cc_type[]" id="pcc_type_1" class="form-control pcc_type" placeholder="Card Type" title="" style="display: block;" tabindex="-1">
                                                                <option value="Visa">Visa</option>
                                                                <option value="MasterCard">MasterCard</option>
                                                                <option value="Amex">Amex</option>
                                                                <option value="Discover">Discover</option>
                                                            </select>
                                                            <!-- <input type="text" id="pcc_type_1" class="form-control" placeholder="Card Type" />-->
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <input name="cc_month[]" type="text" id="pcc_month_1" class="form-control" placeholder="Month">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">

                                                            <input name="cc_year" type="text" id="pcc_year_1" class="form-control" placeholder="Year">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">

                                                            <input name="cc_cvv2" type="text" id="pcc_cvv2_1" class="form-control" placeholder="Security Code">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> 



        
        <div class="pcheque_1" style="display: none;">
                                                <div class="form-group"><label for="cheque_no_1">Cheque No</label>                                                    <input name="cheque_no[]" type="text" id="cheque_no_1" class="form-control cheque_no">
                                                </div>
                                            </div>
      <div class="form-group">
                                                <label for="payment_note">Payment Note</label>                                                <textarea name="payment_note[]" id="payment_note_1" class="pa form-control kb-text payment_note"></textarea>
                                            </div>
            
          

          </div>

        </div>

          <br/>
              <div id="multi-payment1" style="display: none;">
        <div class="uk-panel uk-panel-box">
         
        <button type="button" class="close close-payment" style="margin: -10px 0px 0 0;"><i class="fa fa-2x">&times;</i></button>
        Amount : <input name="amount[]" type="text" id="amount_1"
             class="pa form-control kb-pad amount" style="width:80px" />  
         <select style="width:80px">
         <option value="0">Cash</option>  
         <option value="1">Credit Card</option>
         <option value="2">Cheque</option>
         <option value="3">Other</option>
         </select>


        <div class="pcc_1" style="display: none;">
                                                <div class="form-group">
                                                    <input type="text" id="swipe_1" class="form-control swipe" placeholder="Swipe">
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input name="cc_no[]" type="text" id="pcc_no_1" class="form-control" placeholder="Credit Card No">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">

                                                            <input name="cc_holer[]" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            
                                                            <select name="cc_type[]" id="pcc_type_1" class="form-control pcc_type" placeholder="Card Type" title="" style="display: block;" tabindex="-1">
                                                                <option value="Visa">Visa</option>
                                                                <option value="MasterCard">MasterCard</option>
                                                                <option value="Amex">Amex</option>
                                                                <option value="Discover">Discover</option>
                                                            </select>
                                                            <!-- <input type="text" id="pcc_type_1" class="form-control" placeholder="Card Type" />-->
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <input name="cc_month[]" type="text" id="pcc_month_1" class="form-control" placeholder="Month">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">

                                                            <input name="cc_year" type="text" id="pcc_year_1" class="form-control" placeholder="Year">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">

                                                            <input name="cc_cvv2" type="text" id="pcc_cvv2_1" class="form-control" placeholder="Security Code">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> 



        
        <div class="pcheque_1" style="display: none;">
                                                <div class="form-group"><label for="cheque_no_1">Cheque No</label>                                                    <input name="cheque_no[]" type="text" id="cheque_no_1" class="form-control cheque_no">
                                                </div>
                                            </div>
      <div class="form-group">
                                                <label for="payment_note">Payment Note</label>                                                <textarea name="payment_note[]" id="payment_note_1" class="pa form-control kb-text payment_note"></textarea>
                                            </div>
            
          

          </div>

        </div>
        <br/>





        <button type="button" class="btn btn-primary col-md-12 addButton"><i class="fa fa-plus"></i> Add More Payments</button> 
       <div class="spacer"></div>
        
        <div class="credit_card_wrap hidden" >    
                                            
            <form id="frm-creditcard" class="frm-creditcard uk-panel uk-panel-box uk-form" method="POST" onsubmit="return false;">
            
            <h3><?php echo Yii::t("default","Credit Card information")?> <a href="javascript:;" class="cc-add uk-button"><?php echo Yii::t("default","Add new card")?></a></h3>
            
            <p class="uk-text-muted"><?php echo Yii::t("default","select credit card below")?></p>
            <ul class="uk-list uk-list-striped uk-list-cc">
            <!--<li>
              <div class="uk-grid">
                <div class="uk-width-1-2">12344455</div>
                <div class="uk-width-1-2">&nbsp;<input type="radio" name="cc_id" class="cc_id" value=""></div>
              </div>
            </li>-->
            </ul>
                           
              <div class="cc-add-wrap hidden">
               <p class="uk-text-bold"><?php echo Yii::t("default","New Card")?></p>
               <?php echo CHtml::hiddenField('action','addCreditCard')?>
               <?php echo CHtml::hiddenField('currentController','store')?>
               
               <div class="uk-form-row">                  
                <?php echo CHtml::textField('card_name','',array(
                 'class'=>'uk-width-1-1',
                 'placeholder'=>Yii::t("default","Card name"),
                 'data-validation'=>"required"  
                ))?>
               </div>             
               
               <div class="uk-form-row">                  
                <?php echo CHtml::textField('credit_card_number','',array(
                 'class'=>'uk-width-1-1 numeric_only',
                 'placeholder'=>Yii::t("default","Credit Card Number"),
                 'data-validation'=>"required",
                 'maxlength'=>20
                ))?>
               </div>             
               
               <div class="uk-form-row">                  
                <?php echo CHtml::dropDownList('expiration_month','',
                Yii::app()->functions->ccExpirationMonth()
                ,array(
                 'class'=>'uk-width-1-1',
                 'placeholder'=>Yii::t("default","Exp. month"),
                 'data-validation'=>"required"  
                ))?>
               </div>             
               
               <div class="uk-form-row">                  
                <?php echo CHtml::dropDownList('expiration_yr','',
                Yii::app()->functions->ccExpirationYear()
                ,array(
                 'class'=>'uk-width-1-1',
                 'placeholder'=>Yii::t("default","Exp. year") ,
                 'data-validation'=>"required"  
                ))?>
               </div>             
               
               <div class="uk-form-row">                  
                <?php echo CHtml::textField('cvv','',array(
                 'class'=>'uk-width-1-1',
                 'placeholder'=>Yii::t("default","CVV"),
                 'data-validation'=>"required",
                 'maxlength'=>4
                ))?>
               </div>             
               
               <div class="uk-form-row">                  
                <?php echo CHtml::textField('billing_address','',array(
                 'class'=>'uk-width-1-1',
                 'placeholder'=>Yii::t("default","Billing Address"),
                 'data-validation'=>"required"  
                ))?>
               </div>             
               
               <div class="uk-form-row">   
                  <input type="submit" value="<?php echo Yii::t("default","Add Credit Card")?>" class="uk-button uk-button-success uk-width-1-1">
               </div>
             </div> 
             </form>
        </div> <!--credit_cart_wrap-->
        
     
      
     
        <?php $minimum_order=Yii::app()->functions->getOption('merchant_minimum_order',$merchant_id);?>
        <?php 
         //print_r($minimum_order);   
        if (!empty($minimum_order)):?>
        <?php 
              echo CHtml::hiddenField('minimum_order',unPrettyPrice($minimum_order));
              echo CHtml::hiddenField('minimum_order_pretty',baseCurrency().prettyFormat($minimum_order))
         
         ?>
         <?php endif;?>
        <div class="spacer2"></div>
        <div style="clear:both; height:5px;"></div>
 <div style="clear:both; height:5px;"></div>
 <div style="clear:both; height:5px;"></div>
<table class="table table-bordered table-condensed table-striped" style="margin-bottom: 0;">
<tbody>
<b>
<tr style="padding:5px 10px 5px 10px; font-size: 14px;border-top: 1px solid #666; font-weight:bold;  ">
<td>Total Payable</td>
<td class="text-right"><span id="total_paying">0.00</span></td>
<td>Change</td>
<td class="text-right"><span id="balance">0.00</span></td>
</tr>
</b>
</tbody>
</table>
        <div style="clear:both; height:5px;"></div>
 <div style="clear:both; height:5px;"></div>
 <div style="clear:both; height:5px;"></div>
 <div style="clear:both; height:5px;"></div>
<a href="javascript:;" id="place" class="btn btn-success btn-block place_order"><?php echo Yii::t("default","Payment")?></a><br/>
<br/> 
  <a href="javascript:close_fb();" class="uk-button uk-button-danger">Close</a> 
  </div>  
   <div class="grid-2 right" >
     <?php $lang= array('10', '20', '50', '100', '500', '1000', '5000'); ?>
       <div class="col-md-2 col-sm-3 text-center">
                        <span style="font-size: 1.2em; font-weight: bold;">Quick Cash</span>

                        <div class="btn-group btn-group-vertical">
                            <button type="button" class="btn btn-lg btn-info quick-cash" id="quick-payable">0.00
                            </button>
                            <?php
                              foreach ($lang as $cash_note_amount) 
                              {
                                  echo '<button type="button" class="btn btn-lg btn-warning quick-cash">' . $cash_note_amount . '</button>';
                              }
                            ?>
                            <button type="button" class="btn btn-lg btn-danger"
                                    id="clear-cash-notes">Clear</button>
                        </div>
                    </div> 
                    <div style="clear:both; height:5px;"></div><div style="clear:both; height:5px;"></div><div style="clear:both; height:5px;"></div>

       
     </div> <!--grid-2-->
    </div>

     <div class="clear"></div>
      <div id="mydivtag"></div>
<script type="text/javascript">

$( document ).ready(function() {
     var subtotal= $("#subtotal_order").val();
      var dis_amount=$("#tds").text();
            if(dis_amount)
            {    
                    var final_dis_amount=subtotal - dis_amount;
                    $("#quick-payable").html(final_dis_amount);
                    $("#total_paying").html(final_dis_amount);                      //$("#gtotal").html(final_dis_amount);
            } 
            else
            {
                    $("#quick-payable").html(subtotal);
                    $("#total_paying").html(subtotal);  
            }  
    
});
$(document).on('click', '.quick-cash', function () {
            var $quick_cash = $(this);
            var subtotal= $("#subtotal_order").val();
             var dis_amount=$("#tds").text();
             var amt2=$("#amount_2").val();
             var  amt_show;
            if(dis_amount)
            {    
                    var final_dis_amount=subtotal - dis_amount;
                   
            } 
            else {
              var final_dis_amount=subtotal;
            }

            var amt = $quick_cash.contents().filter(function () {
                return this.nodeType == 3;
            }).text();
            var th = ',';
            var pi = 'amount_1', pa = 2;
            var temp;
            
            var $pi = $('#' + pi);
           
            //alert(amt2);
            if(amt2)
           { 
             temp=+amt.split(th).join("") * 1 + +$pi.val() * 1 ;
             amt = +amt.split(th).join("") * 1 + +$pi.val() * 1 + +amt2;  
             amt_show=temp;
           }  
            else
           {
               amt = +amt.split(th).join("") * 1 + +$pi.val() * 1;
               amt_show= amt;
            }  
            $pi.val(amt_show).focus();
            
             var change=subtotal-amt;
             if(amt<final_dis_amount )
             {  
                document.getElementById("place").disabled = true;
                 $("#balance").html(0);
                 document.getElementById('mydivtag').innerHTML = "<div class='alert alert-danger' role='alert'><strong>Paid Amount</strong>is Less Than Total Amount.</div>";
    
                // bootbox.alert("Paid Amount Is Less Than Total AMount");
             }
             else
             { $("#mydivtag").html(" ");
               document.getElementById("place").disabled = false;
               $("#balance").html(Math.abs(change));
             } 
             
            
            var note_count = $quick_cash.find('span');
            if (note_count.length == 0) {
                $quick_cash.append('<span class="badge">1</span>');
            } else {
                note_count.text(parseInt(note_count.text()) + 1);
            }
        });


        $(document).on('click', '#clear-cash-notes', function () {
           var pi = 'amount_1', pa = 2;
           var subtotal= $("#subtotal_order").val();
            var change=subtotal;
           // $("#total_paying").html(0);
            

            $("#balance").html(0);
            $('.quick-cash').find('.badge').remove();
            $('#' + pi).val('0').focus();
            
             
              var subtotal= $("#subtotal_order").val();

             var dis_amount=$("#tds").text();
            if(dis_amount)
            {    
                    var final_dis_amount=subtotal - dis_amount;
                    //$("#quick-payable").html(final_dis_amount);
                    //$("#total_paying").html(final_dis_amount);                      //$("#gtotal").html(final_dis_amount);
            } 
            else {
              var final_dis_amount=subtotal;
            }
            var amt = $("#amount_2").val();
             var change=+subtotal - +amt;
             if(amt<final_dis_amount )
             {  
                document.getElementById("place").disabled = true;
                 $("#balance").html(0);
                 document.getElementById('mydivtag').innerHTML = "<div class='alert alert-danger' role='alert'><strong>Paid Amount</strong>is Less Than Total Amount.</div>";
    
                // bootbox.alert("Paid Amount Is Less Than Total AMount");
             }
             else
             { $("#mydivtag").html(" ");
               document.getElementById("place").disabled = false;
               $("#balance").html(Math.abs(change));
             }   
    




        });
         if( $('.item-order-wrap').is(':visible') ) {  
      //load_item_cart();
   }
   var count=0;
    $(document).on('click', '.addButton', function () 
    {
       // $('#multi-payment').append('<button type="button" class="close close-payment" style="margin: -10px 0px 0 0;"><i class="fa fa-2x">&times;</i></button>');
    count++;
    if(count==1)
     {

     
    $('#multi-payment').show();
     }
     else 
     {   
         $("#amount_2").val('');
         $('#multi-payment').show();

     } 

     });



   $(document).on('click', '.close-payment', function () {
          
            $('#multi-payment').hide();
          // calculate();
            var subtotal= $("#subtotal_order").val();

             var dis_amount=$("#tds").text();
            if(dis_amount)
            {    
                    var final_dis_amount=subtotal - dis_amount;
                    //$("#quick-payable").html(final_dis_amount);
                    //$("#total_paying").html(final_dis_amount);                      //$("#gtotal").html(final_dis_amount);
            } 
            else {
              var final_dis_amount=subtotal;
            }
            var amt = $("#amount_1").val();
             var change=+subtotal - +amt;
             if(amt<final_dis_amount )
             {  
                document.getElementById("place").disabled = true;
                 $("#balance").html(0);
                 document.getElementById('mydivtag').innerHTML = "<div class='alert alert-danger' role='alert'><strong>Paid Amount</strong>is Less Than Total Amount.</div>";
    
                // bootbox.alert("Paid Amount Is Less Than Total AMount");
             }
             else
             { $("#mydivtag").html(" ");
               document.getElementById("place").disabled = false;
               $("#balance").html(Math.abs(change));
             }   
    

        });







$('select').on('change', function() {
 if(this.value==0 || this.value==3 )
 {
   $('.pcheque_1').hide();
   $('.pcc_1').hide();
   
 }

 if(this.value==1)
 {
   $('.pcheque_1').hide();
   $('.pcc_1').show();
   
 }
 if(this.value==2)
 {
 $('.pcc_1').hide();
 $('.pcheque_1').show();
 } 

})
function calculate()
{
    // var $quick_cash = $(this);
            var subtotal= $("#subtotal_order").val();

             var dis_amount=$("#tds").text();
            if(dis_amount)
            {    
                    var final_dis_amount=subtotal - dis_amount;
                    //$("#quick-payable").html(final_dis_amount);
                    //$("#total_paying").html(final_dis_amount);                      //$("#gtotal").html(final_dis_amount);
            } 
            else {
              var final_dis_amount=subtotal;
            }
            var amt = $("#amount_1").val();
            //var th = ',';
            //var pi = 'amount_1', pa = 2;
            
            
           // var $pi = $('#' + pi);
            amt2=$("#amount_2").val();
            //alert(amt2);
            if(amt2)
            {
             amt = +amt  + +amt2;  
            }  
            else
            {
               amt = +amt;
            }  
            //$pi.val(amt).focus();
            
             var change=+subtotal - +amt;
             if(amt<final_dis_amount )
             {  
                document.getElementById("place").disabled = true;
                 $("#balance").html(0);
                 document.getElementById('mydivtag').innerHTML = "<div class='alert alert-danger' role='alert'><strong>Paid Amount</strong>is Less Than Total Amount.</div>";
    
                // bootbox.alert("Paid Amount Is Less Than Total AMount");
             }
             else
             { $("#mydivtag").html(" ");
               document.getElementById("place").disabled = false;
               $("#balance").html(Math.abs(change));
             } 
             
            /*
            var note_count = $quick_cash.find('span');
            if (note_count.length == 0) {
                $quick_cash.append('<span class="badge">1</span>');
            } else {
                note_count.text(parseInt(note_count.text()) + 1);
            }
            */

}
</script>