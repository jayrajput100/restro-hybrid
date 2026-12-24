<?php $sms_details='';?>
<?php if (is_array($data) && count($data)>=1):?>

<?php 
  $total_food=0;
  foreach ($data['item'] as $row => $item){
	  $price=$item['normal_price'];
	   if ( $item['discount']>0){
	    $price=$item['discounted_price'];
	  }
	  $total_food+=$item['qty']*$price;
	  $data['item'][$row]['price']=$price;
	  
	  $sms_details.=$item['qty']." x ".qTranslate($item['item_name'],'item_name',$item['item_name_trans'])." ".standardPrettyFormat($price);
	  $sms_details.=FunctionsV3::smsSeparator();
	  ?>
	 	
	  <!-- <p><b><?php echo qTranslate($item['category_name'],'category_name',$item['category_name_trans'])?></b></p> -->
	  <tr>
	  	<td class="b" width="35%"><?php echo qTranslate($item['item_name'],'item_name',$item['item_name_trans'])?>
	  		<?php if (isset($item['size_words'])):?>
	        <?php if (!empty($item['size_words'])):?>
	         (<?php echo qTranslate($item['size_words'],'size_name',$item['size_name_trans']);?>)
	       	<?php endif;?>
     		<?php endif;?>
	  	</td>
	  	<td class="text-right" width="20%">
	  		<?php if ( $item['discount']>0):?>
	  			<span class="line-tru"><?php echo FunctionsV3::prettyPrice($item['normal_price'])?></span>
        	<span class="text-danger"><?php echo FunctionsV3::prettyPrice($item['discounted_price'])?></span>
      	<?php else :?>
      		<span class="normal-price"><?php echo FunctionsV3::prettyPrice($price)?></span>
      		<?php endif;?>
      </td>
	  	<td class="a" width="10%"><?php echo $item['qty']?></td>
	  	<td class="d text-right" width="20%"><?php echo FunctionsV3::prettyPrice($item['qty']*$price)?></td>
	  	<td class="c text-nowrap" width="15%">
    			<a class="edit_pos_item text-info" data-toggle="tooltip" data-title="Edit" data-row="<?php echo $row?>" rel="<?php echo $item['item_id']?>">
      			<i class="ti-marker-alt"></i>
    			</a>
			    <a class="delete_pos_item text-danger" data-toggle="tooltip" data-title="Delete" data-row="<?php echo $row?>" rel="<?php echo $item['item_id']?>">
			      <i class="ti-trash"></i>
			    </a>
	  	</td>
    </tr> 
    <!--SUB ITEM-->
    <?php 
			if(!isset($item['new_sub_item'])){
			  $item['new_sub_item']='';   
			}
			if(!isset($sub_item[0])){
			  $sub_item[0]['subcategory_name_trans']='';
			}
		?>  
		<?php if (is_array($item['new_sub_item']) && count($item['new_sub_item'])>=1):?>
			<?php foreach ($item['new_sub_item'] as $sub_name => $sub_item):?>
				<?php $sms_details.=$sub_name_trans.FunctionsV3::smsSeparator();?> 
				<?php foreach ($sub_item as $sub_item2):?>
					<tr>
						<td class="b" width="40%">
							<?php 
					     $addon_name=qTranslate($sub_item2['addon_name'],'sub_item_name',$sub_item2['sub_item_name_trans']);
					     echo $addon_name;
					     ?>
						</td>
						<td class="text-right" width="20%"><?php echo FunctionsV3::prettyPrice( $sub_item2['addon_price']);?></td>
						<td class="a" width="10%"><?php echo $sub_item2['addon_qty'];?></td>
						<td class="d text-right" width="20%">
							<?php echo FunctionsV3::prettyPrice( $sub_item2['addon_price']*$sub_item2['addon_qty'] );?>
							<?php $total_food+=$sub_item2['addon_price']*$sub_item2['addon_qty']; ?>
						</td>
						<td></td>
					</tr>
				<?php endforeach;;?> 
				
			<?php endforeach;;?>  <!-- // end of foreach $item['new_sub_item'] -->
		<?php endif;?>


<?php } // end of foreach $data['item']  ?>

 
 <?php //echo "<pre>"; print_r($data['total']);?>
 <?php 

		$grand_total=0;
		$data_total=$data['total'];

		$total_plus_charges=$total_food;

		if ($data_total['delivery_charges']>0){
		  $total_plus_charges+=$data_total['delivery_charges'];
		}
		if ($data_total['merchant_packaging_charge']>0){
		  $total_plus_charges+=$data_total['merchant_packaging_charge'];
		}
		if (isset($data_total['card_fee'])){
		  if ($data_total['card_fee']>0){
		    $total_plus_charges+=$data_total['card_fee'];
		  }
		}

		if ( $data_total['cart_tip_percentage']>0.001){
		  $data_total['tips']=$total_food*($data_total['cart_tip_percentage']/100);
		  $total_plus_charges+=+$data_total['tips'];
		}

		if (isset($data_total['less_voucher'])){
		  if ($data_total['less_voucher']>0){
		    if (empty($data_total['voucher_type'])){      
		     $total_plus_charges+=-$data_total['less_voucher'];
		   } else {
		     $data_total['less_voucher']=$total_food*($data_total['voucher_value']/100);  
		     $total_plus_charges+=-$data_total['less_voucher'];
		   }
		 }
		}

	

		if (isset($data_total['pts_redeem_amt'])){
		  if ($data_total['pts_redeem_amt']>0){
		    $total_plus_charges+=-$data_total['pts_redeem_amt'];
		  }
		}

		//dump("total_plus_charge :".$total_plus_charges);

		$grand_total+=$total_plus_charges;
		if ( $data_total['discounted_amount']>0.001){ 
		  $data_total['discounted_amount']=$total_food*($data_total['merchant_discount_amount']/100);
		  $grand_total+=-$data_total['discounted_amount'];
		}

		//print_r($grand_total);

		$data_total['total']=$grand_total;
		$data_total['subtotal']=$grand_total/($tax+1);
		$data_total['taxable_total']=$data_total['total']-$data_total['subtotal'];
	
		?>


		<table id="totalTable" style="width:100%; float:right; padding:5px; color:#000; background: #FFF;">
			<tr>
				<?php if ($data_total['delivery_charges']>0):?>
					<td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"><?php echo t("Delivery Fee")?></td>
					<td colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
            <span id="Delivery"> <?php echo FunctionsV3::prettyPrice($data_total['delivery_charges'])?></span>
          </td>
          <td></td>
				<?php endif;?>
			</tr>
			<tr>
				<?php 
					if (isset($data_total['card_fee'])):
					  if ($data_total['card_fee']>0):  ?>
					    <td colspan="2" style="padding: 5px 10px;border-top: 1px solid #DDD;"><?php echo t("Card Fee")?></td>
					    <td colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
                <span id="discount"><?php echo FunctionsV3::prettyPrice($data_total['card_fee'])?></span>
              </td>
              <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				<?php endif;
						endif;
				?>
			</tr>
			<tr>
				<?php if ($data_total['merchant_packaging_charge']>0):?>
				 	<td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"><?php echo t("Packaging")?></td>
				  <td colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
				      <?php echo FunctionsV3::prettyPrice($data_total['merchant_packaging_charge'])?>
				    </td>
				  <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				<?php endif;?>
			</tr>	
			<tr>	
				<?php if (isset($data_total['cart_tip_percentage'])):?>
				  <?php if ($data_total['cart_tip_percentage']>0):?>
				    <td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"><b><?php echo t("Tip")." (".$data_total['cart_tip_percentage']?>%)</b>
				    </td>
				    <td colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
				       <?php echo FunctionsV3::prettyPrice($data_total['tips'])?>
				    </td>
				    <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				  <?php endif;?>
				<?php endif;?>
			</tr>
			<tr>	
				<?php if ($data_total['discounted_amount']>0):?>
				  <td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"><?php echo t("Discount")." ".$data_total['merchant_discount_amount']?>%</td>
				    <td colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
				      (<?php echo FunctionsV3::prettyPrice($data_total['discounted_amount'])?>)
				    </td>
				    <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				<?php endif;?>
			</tr>
			<tr>	
				<?php if (isset($data_total['pts_redeem_amt'])):?>
				  <?php if ($data_total['pts_redeem_amt']>0):?>
				    <td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"><?php echo t("Points Discount")?></td>
				     <td colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
				        (<?php echo FunctionsV3::prettyPrice($data_total['pts_redeem_amt'])?>)
				      </td>
				      <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				  <?php endif;?>
				<?php endif;?>
			</tr>
			<tr>	
				<?php if ($data_total['less_voucher']>0):?>
				  <td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;">
				    <?php echo t("Less Voucher")." ";
				    if (!empty($data_total['voucher_type'])){
				      echo $data_total['voucher_type'];
				    }?>
				  </td>
				  <td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"> (<?php echo FunctionsV3::prettyPrice($data_total['less_voucher'])?>) </td>
				  <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				<?php endif;?>
			</tr>
			<tr>
				<?php if ($data_total['subtotal']>0):?>
				  <td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"><b><?php echo t("Sub Total")?></b></td>
				  <td colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;"><?php echo FunctionsV3::prettyPrice($data_total['subtotal'])?>
				  </td>
				  <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				<?php endif;?>
			</tr>
			<tr>
				<?php if ($data_total['taxable_total']>0):?>
				  <td colspan="2" class="text-right" style="padding: 5px 10px;border-top: 1px solid #DDD;"><b><?php echo t("Tax")." ".$data_total['tax_amt']?>%<b></td>
				  <td  colspan="2" class="text-right" style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
				      <?php echo FunctionsV3::prettyPrice($data_total['taxable_total'])?>
				  </td>
				  <td style="padding: 5px 10px;border-top: 1px solid #DDD;"></td>
				<?php endif;?>
			</tr>
			 <?php Widgets::applyVoucher($merchant_id);?>
			<tr>
				<?php if ($data_total['total']>0):?>
					<td colspan="3" class="text-right" style="padding: 5px 10px; border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;"><b><?php echo t("Total Payable")?><b></td>
					<td colspan="2" class="text-right" style="padding:5px 10px 5px 10px; font-size: 14px;border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;">
				     <?php echo FunctionsV3::prettyPrice($data_total['total'])?>
				  </td>
				  
				<?php endif;?>

				<?php 
				if ( $receipt!=TRUE){
				  echo CHtml::hiddenField('subtotal_order' , normalPrettyPrice($data_total['total']) );
				  echo CHtml::hiddenField('subtotal_order2', normalPrettyPrice($data_total['total']));
				  echo CHtml::hiddenField('subtotal_extra_charge', 0);
				}
				?>
			</tr>
		</table>
<?php endif;?>


<?php 
	/*POINTS PROGRAM*/
	if (FunctionsV3::hasModuleAddon("pointsprogram")){      
	  echo PointsProgram::cartTotalEarnPoints(isset($data['item'])?$data['item']:'',$receipt);
	}

	$data['total']=$data_total;
	$_SESSION['cart_item_tax_pos']=$data;
	Yii::app()->functions->details['raw']=$data;
	Yii::app()->functions->additional_details=$sms_details;
?>