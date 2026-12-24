<?php
	$row          = '';
	$item_data    = '';
	$price_select = '';
	$size_select  = '';

	//dump($this->data); 
	// dump($_SESSION['kr_item1']);
	if (array_key_exists("row",(array)$this->data)){
		$row       = $this->data['row'];	
		$item_data = $_SESSION['kr_item1'][$row];
		$price     = Yii::app()->functions->explodeData($item_data['price']);
		
		if (is_array($price) && count($price)>=1){
			$price_select = isset($price[0])?$price[0]:'';
			$size_select  = isset($price[1])?$price[1]:'';
		}
		$row++;
	}
	$data                      = Yii::app()->functions->getItemById($this->data['item_id']);
	$hide_foodprice            = Yii::app()->functions->getOptionAdmin('website_hide_foodprice');
	$disabled_website_ordering = Yii::app()->functions->getOptionAdmin('disabled_website_ordering');
	echo CHtml::hiddenField('hide_foodprice',$hide_foodprice);
?>	

<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/skins/all.css" rel="stylesheet">
<?php if (is_array($data) && count($data)>=1){?>
	<?php
		$data  = $data[0];
		$mtid  = $data['merchant_id'];
		$tax   = FunctionsV3::getMerchantTax($mtid);
		$apply_tax = getOption($mtid,'merchant_apply_tax');
		$show_subcategory_description = false;
	?>


	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form class="frm-fooditem" id="frm-fooditem" method="POST" onsubmit="return false;">
				<?php echo CHtml::hiddenField('action','addToPosCart')?>
				<?php echo CHtml::hiddenField('item_id',$this->data['item_id'])?>
				<?php echo CHtml::hiddenField('row',isset($row)?$row:"")?>
				<?php echo CHtml::hiddenField('merchant_id',isset($data['merchant_id'])?$data['merchant_id']:'')?>
				<?php echo CHtml::hiddenField('kitchen_allocation_id',isset($data['kitchen_allocation_id'])?$data['kitchen_allocation_id']:'')?>
				<?php echo CHtml::hiddenField('discount',isset($data['discount'])?$data['discount']:"" )?>
				<?php echo CHtml::hiddenField('fooditem_dish_type',isset($data['fooditem_dish_type'])?$data['fooditem_dish_type']:"" )?>
				<?php echo CHtml::hiddenField('currentController','store')?>

				<?php
					if (isset($item_data['category_id'])){
						echo CHtml::hiddenField('category_id', isset($item_data['category_id'])?$item_data['category_id']:'' );
					}
					else{
						$category = (array)json_decode($data['category']);
						echo CHtml::hiddenField('category_id',isset($category[0])?$category[0]:'');
					} 
				?>
				
				<div class="modal-header">
	    		<h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
	    			<img width="25" height="25" src="<?php echo FunctionsV3::getFoodDefaultImage($data['foodtype']['foodtype_icon']);?>" alt="<?php print_r($data['foodtype']['foodtype_name']);?>" title="<?php print_r($data['foodtype']['foodtype_name']);?>" class="logo-small"> 
	    			<?php print_r($data['item_name'])?>
				  </h4>
	    		<button type="button" class="close_receipt close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle text-danger"></i></button>
	    	</div>
			  <div class="modal-body checkbox">

		    	<?php if($data['fooditem_dish_type'] == "Combo"):?> 
		    		<?php if ($data['item_description']):?> 
				 			<div class="section-label m-b-5">
					 			<div class="box bg-light-primary">
					 				<h3><small><?php echo qTranslate($data['item_description'],'item_description',$data)?></small></h3>
					 			</div>
							</div>
						<?php endif; ?>
					<?php endif;?>

					<!--Start Price div -->	
					<div class="section-label">
			    	<div class="ribbon-wrapper card">
			    		<div class="ribbon ribbon-bookmark ribbon-info">
			    			<a class="section-label-a"><?php echo t("Price")?></a> 
			    		</div>
			    		<div class="row">
			    			<?php if (is_array($data['prices']) && count($data['prices'])>=1):?>  
			    			<?php foreach ($data['prices'] as $price):?>
		    				<div class="form-group col-sm-3 col-lg-3 col-xs-3">
		    					<label class="custom-radio">
		    						<?php $price['price']=Yii::app()->functions->unPrettyPrice($price['price'])?>
		    						<?php if(!empty($price['size'])):?>                 
		  								<?php echo CHtml::hiddenField('with_size',2); $size_id=isset($price['size_id'])?$price['size_id']:''; ?>
		  								<?php echo CHtml::radioButton('price', $size_select==$price['size']?true:false,
		  										array('value'=> $price['price']."|".$price['size']."|".$size_id, 
		  										'class'=>"price_cls custom-control-input item_price", ))?>
		  								
											
										<?php else :?>
											<?php echo CHtml::hiddenField('with_size',1)?>              
											<?php echo CHtml::radioButton('price', count($price['price'])==1?true:false ,
											array('value'=>$price['price'], 
											'class'=>"price_cls custom-control-input item_price"))?>
										<?php endif;?>
											<?php /*if ($apply_tax==1 && $tax>0){$price['price']=$price['price'] + ($price['price']*$tax); }*/ ?>
											<?php if (isset($price['price'])):?>
						          	<?php if (is_numeric($data['discount'])):?>
						          		<span class="custom-control-label redio_select_button">
						          		<span class="line-tru"><?php echo FunctionsV3::prettyPrice($price['price'])?></span>
						          		<span class="text-danger"><?php echo FunctionsV3::prettyPrice($price['price']-$data['discount'])?></span>
						          	  </span>
					          		<?php else :?>
					          			<span class="custom-control-label redio_select_button">
					          			<?php echo qTranslate($price['size'],'size',$price)?> 
													<?php echo FunctionsV3::prettyPrice($price['price'])?>
												</span>
												<?php endif;?>
											<?php endif;?>
					         
					      	</label>
							  </div>
								<?php endforeach;?>
								<?php endif;?>
							</div>	
						</div>
					</div>
					<!--End Price div -->
					
					<!--Start Ingredients div -->
					<?php if($data['fooditem_dish_type'] != "Combo"){?> <!-- IF Combo case no ingrediesnts --> 
						<?php 
						  if (!isset($item_data['ingredients'])){
						    $item_data['ingredients']='';
						  }  
						?>
						<?php if (isset($data['ingredients'])):?>  
						  <?php if (is_array($data['ingredients']) && count($data['ingredients'])>=1):?>
							<div class="section-label">
					    	<div class="ribbon-wrapper card">
					    		<div class="ribbon ribbon-bookmark ribbon-info">
					    			<a class="section-label-a"><?php echo t("Ingredients")?></a> 
					    		</div>
							    <div class="row">     
							      <?php foreach ($data['ingredients'] as $ingredients_id =>  $val):
							        $ingredients_name_trans=array();
							        $_ingredienst=Yii::app()->functions->getIngredients($ingredients_id);
							         
							        if ($_ingredienst){
							        	$ingredients_name_trans['ingredients_name_trans']=!empty($_ingredienst['ingredients_name_trans'])?json_decode($_ingredienst['ingredients_name_trans'],true):'';
							         }         
							        ?>
							        <?php $item_data['ingredients']=isset($item_data['ingredients'])?$item_data['ingredients']:''; ?>
							        <?php if(is_array($item_data['ingredients']) && count($item_data['ingredients'])>=1){?>
							         		<?php $array_id = array_column($item_data['ingredients'], 'ingredientId'); ?>
							        <?php } ?>


							        <div class="col-md-4 m-b-5">
							          <?php echo CHtml::checkbox('ingredients[]',
								       		in_array($_ingredienst['ingredients_id'],(array)$array_id)?true:false,
								       		array(
								       			'class'=>"check",
								       			'data-checkbox'=>"icheckbox_line",
								       			'data-label'   => qTranslate($val,'ingredients_name',$ingredients_name_trans),
								         		'value'=>$val
								       	))?>
							         </div>         
							         <?php endforeach;?>
							    </div>     
							  </div>  
							</div>
						  <?php endif;?>
						<?php endif;?>
					<?php } ?>
					<!--End Ingredients div -->

					<!--Start Quantity &  Special Instructions div -->
					<?php if (is_array($data['prices']) && count($data['prices'])>=1){?>
						<div class="row">
							<div class="col-sm-6 col-lg-6 col-xs-6">
								<div class="ribbon-wrapper card">
									<div class="ribbon ribbon-bookmark ribbon-info"><?php echo t("Quantity")?></div>
									<script>$( "input[name='qty']" ).TouchSpin();</script>
									<?php echo CHtml::textField('qty',isset($item_data['qty'])?$item_data['qty']:1,array('class'=>"form-control numeric_only qty", 'maxlength'=>5))?>
								</div>
							</div>
							<div class="col-sm-6 col-lg-6 col-xs-6">
								<div class="ribbon-wrapper card">
									<div class="ribbon ribbon-bookmark ribbon-info"><?php echo t("Special Instructions")?></div>
									<div class="notes-wrap">
										<?php echo CHtml::textArea('notes',isset($item_data['notes'])?$item_data['notes']:"",array('class'=>'form-control uk-width-1-1',
										'placeholder'=>Yii::t("default","Special Instructions")))?>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
					<!--End Quantity &  Special Instructions div -->


					<!--Start Cooking Preference div -->
					<?php if (isset($data['cooking_ref'])):?>
						<?php if (is_array($data['cooking_ref']) && count($data['cooking_ref'])>=1):?>
							<div class="ribbon-wrapper card">
								<div class="ribbon ribbon-bookmark ribbon-info"> 
									<a class="section-label-a"><?php echo t("Cooking Preference")?></a>
								</div>
								<div class="row">    
									<?php foreach ($data['cooking_ref'] as $cooking_ref_id=>$val):?>
										<div class="form-group col-sm-4 col-lg-3 col-xs-4">
											<label class="custom-radio">
												<?php $item_data['cooking_ref']=isset($item_data['cooking_ref'])?$item_data['cooking_ref']:''; ?>
												<?php echo CHtml::radioButton('cooking_ref',$item_data['cooking_ref']==$val?true:false,array('value'=>$val,'class'=>"custom-control-input"))?>
												<span class="m-b-0 custom-control-label redio_select_button">
													<?php 
													$cooking_ref_trans=Yii::app()->functions->getCookingTranslation($val,$data['merchant_id']);
													echo qTranslate($val,'cooking_name',$cooking_ref_trans);
													?>
												</span>
											</label>
										</div>
									<?php endforeach;?>
								</div>
							</div>
						<?php endif;?>
					<?php endif;?>
					<!--End Cooking Preference div -->

					
				<!--FOOD ADDON-->	
					<?php if (isset($data['addon_item'])):?>
						<?php if (is_array($data['addon_item']) && count($data['addon_item'])>=1):?>
						  <div class="ribbon-wrapper card sub-item-rows">
						    <?php foreach ($data['addon_item'] as $key => $val): //dump($val);?>
						    	<div class="ribbon-wrapper card <?php print_r($val['size']);?>" id="">
								     <?php echo CHtml::hiddenField('require_addon_'.$val['subcat_id'],
								     	$val['require_addons'],
								     	array('class'    => "require_addon require_addon_".$val['subcat_id'],
								     				'data-id'  => $val['subcat_id'],
								            'data-name'=> strtoupper($val['subcat_name'])
								    ))?>
								    <?php 
										 	$sub_ingredient = '';
										 	if(is_array($item_data['sub_item_ingredients']) && count($item_data['sub_item_ingredients']) >=1){
										 		$sub_ingredient = $item_data['sub_item_ingredients'][$val['subcat_id']];
										 	} 
										?>
										
									 	<div class="ribbon ribbon-bookmark ribbon-info">
									    <?php echo qTranslate($val['subcat_name'],'subcat_name',$val)?>
									    <?php if($show_subcategory_description):?>
										    <?php 
										    $subcat_id      = $val['subcat_id'];	
										    $subcategory_description = '';
										    if($subcat_id>0){	    	
										    	if($subcat_data = Yii::app()->functions->getAddonCategory($subcat_id)){			    		
										    		$subcategory_description=$subcat_data['subcategory_description'];
										    	}
										    }
										    ?>

										    <?php if(!empty($subcategory_description)):?>
										    	<?php echo nl2br(stripslashes($subcategory_description))?>
										    <?php endif;?>
									    <?php endif;?>
									  </div>
									  

									  <?php 	  
										  $enabled_select_addon  = False;
										  $multi_option_selected = $val['multi_option'];
										  $addon_data = '';	  	 
										  if (!empty($val['two_flavor_position'])){
										  	 $enabled_select_addon=false;
										  }
									  ?>
										<?php if ($multi_option_selected=="one" && $enabled_select_addon==TRUE) :?>
								     	<?php 	     	     
									      $sub_addon_selected_id  = '';
									      $subcat_id              = $val['subcat_id'];
									      $item_data['sub_item']  = isset($item_data['sub_item'])?$item_data['sub_item']:'';
									      if (array_key_exists($subcat_id,(array)$item_data['sub_item'])){
									        $sub_addon_selected   = $item_data['sub_item'][$subcat_id];	         
									        if(is_array($sub_addon_selected) && count($sub_addon_selected)>=1){
									         	$sub_addon_selected_id = $sub_addon_selected[0];	  	         	
									        }	         
									      }
								     
								        $addon_data[]     = t("Choose one")."...";
								        $subcat_id        = $val['subcat_id'];
							          //$sub_item_id      = $val_addon['sub_item_id'];
							          $multi_option_val = $val['multi_option'];
							          $sub_item_name    = "sub_item[$subcat_id][]";          
								        //dump($sub_item_name);	  
								     		if (is_array($val['sub_item']) && count($val['sub_item'])>=1){
										     	foreach ($val['sub_item'] as $val_addon){	     	
										     		$key=$val_addon['sub_item_id']."|".$val_addon['price']."|".$val_addon['sub_item_name']."|".$val['two_flavor_position'];
										     		if ($val_addon['price']>0){
										     			$addon_data[$key]=$val_addon['sub_item_name']." (".prettyFormat($val_addon['price']).")";	
										     		} else $addon_data[$key]=$val_addon['sub_item_name'];		     		
										     	}	     		     	
								     			?>
										     	<div class="row mb-2">
										     	  <div class="col-md-4">
										     	   <?php 
										     	   echo CHtml::dropDownList($sub_item_name, $sub_addon_selected_id ,(array)$addon_data,array(
										     	     'class'=>'select_sub_item sub_item_name sub_item_name_'.$val['subcat_id'],
										     	     'data-type'=>"select"
										     	   ));
										     	   ?>
										     	  </div>
										     	</div>
								     		<?php	} ?>
								  	<?php else :?>
										  <?php if (is_array($val['sub_item']) && count($val['sub_item'])>=1):?>
											  <?php $x=0;?>
											  <?php foreach ($val['sub_item'] as $val_addon):?>    
												  <?php 
												  $subcat_id        = $val['subcat_id'];
											    $sub_item_id      = $val_addon['sub_item_id'];
											    $multi_option_val = $val['multi_option'];
											      
											    /** fixed select only one addon*/
													if($val['multi_option']=="custom" || $val['multi_option']=="multiple"){
														$sub_item_name        = "sub_item[$subcat_id][$x]";
														$sub_item_cat_id      = "sub_item_".$subcat_id.'_'.$x;
														$sub_item_ingredients = "sub_item_ingredients[$subcat_id][$sub_item_id]";
													} 
													else{
														$sub_item_name        = "sub_item[$subcat_id][]"; 
														$sub_item_cat_id      = "sub_item_".$subcat_id.''; 
														$sub_item_ingredients = "sub_item_ingredients[$subcat_id][$sub_item_id]";
													} 
											        
											    $sub_addon_selected    = array();
											    $sub_addon_selected_id = array();
											    $item_data['sub_item'] = isset($item_data['sub_item'])?$item_data['sub_item']:'';
											    if (array_key_exists($subcat_id,(array)$item_data['sub_item'])){
											    	$sub_addon_selected  = $item_data['sub_item'][$subcat_id];
											      	if (is_array($sub_addon_selected) && count($sub_addon_selected)>=1){
											         	foreach ($sub_addon_selected as $val_addon_selected) {
											         		$val_addon_selected = Yii::app()->functions->explodeData($val_addon_selected);
											         		if (is_array($val_addon_selected)){
											       		    $sub_addon_selected_id[] = $val_addon_selected[0];
											         		}
											         	}
											      	}
											      }
												  ?>
												 	<?php
												 		if(isset($sub_ingredient)){ 
												 			$addon_ingredient =  $sub_ingredient[$val_addon['sub_item_id']];
												 		}
												 	?>
												  <?php
												  	$addon_ing = '';
												  	if(is_array($addon_ingredient) && count($addon_ingredient) >=1){
												  		foreach ($addon_ingredient as $key_a => $value_b) {
												  			$divide_str  = Yii::app()->functions->explodeData($value_b);
												  			$addon_ing[$key_a]['ingredient_id']   = $divide_str[0];
												  			$addon_ing[$key_a]['ingredient_name'] = $divide_str[1];
												  		}
												    }
												  ?>

												  <?php //echo "string"; print_r($val_addon['qty']);?>
												  <?php	$recipe_ingredient = Yii::app()->functions->SelectIngridentsFromReceipee($val_addon['cooking_rec']);?>
												  <?php if(is_array($addon_ing) && count($addon_ing)>=1){?>
												    <?php $ingredient_array_id = array_column($addon_ing,'ingredient_id'); ?>
												  <?php } ?>
												  	<?php if($val['multi_option']=="custom" || $val['multi_option']=="multiple"){?>
												  		<?php $ingredient = ''; ?>
															<?php $ingredient = "ingredient_".$val_addon['sub_item_id'];?>
												  		<div class="card">
												  			<div class="card-header alert alert-info" role="tab" id="headingOne">
													  			<div class="row">
													  				<div class="col-md-4 pt-3">
													  					<h4 class="card-title mb-0 pl-2">
														  					<span class="text-info"><?php print_r($val_addon['sub_item_name']);?></span>
																				<span class="small hide-food-price"><?php print_r(!empty($val_addon['price'])? FunctionsV3::prettyPrice($val_addon['price']) :"-");?></span>
																			</h4>
													  				</div>
													  				<div class="col-md-4 pt-3">
													  					<?php 
													  						echo CHtml::checkBox($sub_item_name,in_array($sub_item_id,(array)$sub_addon_selected_id)?true:false, array('value'=>$val_addon['sub_item_id']."|".$val_addon['price']."|".$val_addon['sub_item_name']."|".$val['two_flavor_position'], 
													  							'data-id'=>$val['subcat_id'], 
													  							'data-option'=>$val['multi_option_val'], 
													  							'rel'=>$val['multi_option'], 
													  							'class'=>'filled-in chk-col-deep-orange sub_item_name sub_item_name_'.$val['subcat_id']));
																			echo '<label for="'.$sub_item_cat_id.'">'.$val_addon['sub_item_name'].'</label>'; 
													  					?>
													  				</div>
													  				<?php ?>	
													  				<div class="col-md-4 p-1">
																  		<?php if($val['multi_option']=="multiple"){?>
																		    <?php        
																		      $qty_selected= 1;
																		      //$qty_selected;
																		      if(!isset($item_data['addon_qty'])){
																		      	//$qty_selected = $val_addon['qty'];
																		      	$qty_selected = 1;
																		      }
																		      if(array_key_exists($subcat_id,(array)$item_data['addon_qty'])){
																		        if(isset($item_data['addon_qty'][$subcat_id][$x])){
																		          $qty_selected = $item_data['addon_qty'][$subcat_id][$x];
																		        }
																		      }            
																        ?>
																        <script>$( "input[name='addon_qty[<?php echo $subcat_id ?>][<?php echo $x ?>]']" ).TouchSpin();</script>
																				<?php echo CHtml::textField("addon_qty[$subcat_id][$x]",$qty_selected,array('class'=>"numeric_only left addon_qty form-control",'maxlength'=>5))?>
																      <?php } ?>
													  				</div>
													  			</div>
													  		</div>
													  	
												        
													  		<div class="row">
													  			<?php if(is_array($recipe_ingredient) && count($recipe_ingredient)>=1){ ?>
													  				<?php foreach($recipe_ingredient as $key_i => $value_i) { ?>
													  					<div class="col-md-3 pl-4">
													  				 		<?php 
													  				 			echo CHtml::checkBox($sub_item_ingredients.'[]',
													  				 			in_array($value_i['ingredients_id'],(array)$ingredient_array_id)?true:false,	
													  				 			array('class' => 'filled-in chk-col-black',
																						    'id'    => $ingredient."_".$value_i['ingredients_id'],
																							  'value' => $value_i['ingredients_id'].'|'.$value_i['ingredients']));
													  				 			echo '<label for="'.$ingredient."_".$value_i['ingredients_id'].'">'.$value_i['ingredients'].'</label>';
													  				 		?>
													  					</div>
													  				<?php } ?>	
													  			<?php } ?>
													  		</div>
												  		</div>
												  	<?php } else { ?>
												  		<?php $ingredient = ''; ?>
															<?php $ingredient = "ingredient_".$val_addon['sub_item_id'];?>
												  		<div class="card">
												  			<div class="card-header alert alert-info" role="tab" id="headingOne">
													  			<div class="row">
													  				<div class="col-md-12 pt-3">
													  					<label class="custom-radio">
													  						<?php 
																					echo CHtml::radioButton($sub_item_name,in_array($sub_item_id,(array)$sub_addon_selected_id)?true:false,array('value'=>$val_addon['sub_item_id']."|".$val_addon['price']."|".$val_addon['sub_item_name']."|".$val['two_flavor_position'],'class'=>'sub_item custom-control-input sub_item_name_'.$val['subcat_id'], 
																							'onclick'=>"getaddonclick(".$val['subcat_id'].",".$val_addon['sub_item_id'].",".$val_addon['cooking_rec'].")", 'data-type'=>"radio"));
																					echo '<span class="custom-control-label redio_select_button">'.qTranslate($val_addon['sub_item_name'],'item_description',$val_addon).' ';
																					echo ' <span class="hide-food-price"> '.!empty($val_addon['price'])? FunctionsV3::prettyPrice($val_addon['price']) :"-".'</span>';
																					echo '</span>';
																				?>
													  					</label>
													  				</div>
													  			</div>
													  		</div>

													  		<div class="addoningredient_<?PHP print_r($val['subcat_id']);?>" id="addoningredient_<?PHP print_r($val['subcat_id']);?>_<?PHP print_r($val_addon['sub_item_id']);?>">
													  		<?php if(isset($addon_ing)){?>
														  		<?php if(is_array($addon_ing) && count($addon_ing)>=1){?>
															  		<div class="row">
															  			<?php if(is_array($recipe_ingredient) && count($recipe_ingredient)>=1){ ?>
															  				<?php foreach($recipe_ingredient as $key_i => $value_i) { ?>
															  					<div class="col-md-3 pl-4">
															  				 		<?php 
															  				 			echo CHtml::checkBox($sub_item_ingredients.'[]',
															  				 			in_array($value_i['ingredients_id'],(array)$ingredient_array_id)?true:false,	
															  				 			array('class' => 'filled-in chk-col-black',
																								    'id'    => $ingredient."_".$value_i['ingredients_id'],
																									  'value' => $value_i['ingredients_id'].'|'.$value_i['ingredients']));
															  				 			echo '<label for="'.$ingredient."_".$value_i['ingredients_id'].'">'.$value_i['ingredients'].'</label>';
															  				 		?>
															  					</div>
															  				<?php } ?>	
															  			<?php } ?>
															  		</div>
																	<?php }	?>
																<?php } ?>
																</div>
													  		<div class="addoningredient_<?PHP print_r($val['subcat_id']);?>" id="addoningredient_<?PHP print_r($val['subcat_id']);?>_<?PHP print_r($val_addon['sub_item_id']);?>"></div>
													  	</div>
												  	<?php } ?>
												  <?php $x++;?>
											  <?php endforeach;?>	  
											<?php endif;?>  <!--endif sub_item-->	  
										<?php endif;?> 
									</div> 
						    <?php endforeach;?> <!--endforeach val-->
						  </div>
						<?php endif;?>
					<?php endif;?>
			  <!--FOOD ADDON-->
				</div>


				<?php if ($disabled_website_ordering==""){?>
					<div class="modal-footer">
						<input type="submit" value="<?php echo empty($row)?Yii::t("default","Add to Cart"):Yii::t("default","update cart");?>"class="pos_cart btn-sm btn waves-effect waves-light btn-info">
						<a href="javascript:close_fb();" class="btn-sm btn btn-danger waves-effect text-left"><?php echo t("Close")?></a>
					</div>
				<?php } ?>
			</form>
		</div>
	</div>

<?php } else { ?>
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-body checkbox">
				<p class="text-danger"><?php echo Yii::t("default","Sorry but we cannot find what you are looking for.")?></p>
			</div>
		</div>
	</div>
<?php } ?>

<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.init.js"></script>
<style type="text/css"> 
	.custom-radio .custom-control-input:checked ~ 
	.custom-control-label::before {
		background-color: #ffc107; 
	} 
	.icheckbox_line-red {
		font-size: 20px; line-height: 35px;
	} 
	.icheckbox_line {
		font-size: 20px; line-height: 35px; 
	} 
	.col-md-4{
		padding-top:15px;
	}
</style>
<script type="text/javascript">
	$(document).ready(function(){
		var array = [];
		$.each($("input[name='price']"), function(){
		  var allsize    = $(this).val().replace(/[0-9`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi,'');
     	array.push({size_id:allsize});
		});	

    $("input[name='price']").click(function(){
     	var radioValue = $("input[name='price']:checked").val();
     	var size = radioValue.replace(/[0-9`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi,'');
      if(size){
      	$.each(array,function( key, value ) {
      		if(size == value.size_id){
      			$("."+value.size_id).show(2000);
      		}else{
      			$("."+value.size_id).hide(2000);
      		}
				});
      }
    });
  });
</script>