<?php
class AjaxAdminAddOn extends DbExt
{
	public function addOffers()
	{
		$merchant_id = Yii::app()->functions->getMerchantID();
		$params=
		array(
			'offer_type'  	    => $this->data['offer_type'],
			'offer_amount'  	=> $this->data['offer_amount'],
			'offer_price'       => $this->data['offer_price'],
			'valid_from'        => $this->data['valid_from'],
			'valid_to'          => $this->data['valid_to'],
			'date_created'      => FunctionsV3::dateNow(),
			'ip_address'        => $_SERVER['REMOTE_ADDR'],
			'merchant_id'       => $merchant_id,
			'status'            => $this->data['status'],
			'applicable_to'     => isset($this->data['applicable_to'])?json_encode($this->data['applicable_to']):'');

		$command = Yii::app()->db->createCommand();

		if (isset($this->data['id']) && is_numeric($this->data['id']))
		{
			if(!Yii::app()->functions->getMerchantOffers($merchant_id, $this->data['valid_from']." 00:00:00",$this->data['valid_to']." 00:00:00", $params['applicable_to'], $this->data['id']))
			{
				unset($params['date_created']);
				$params['date_modified']=FunctionsV3::dateNow();
				$res = $command->update('{{offers}}' , $params , 'offers_id=:offers_id' , array(':offers_id'=>addslashes($this->data['id'])));

				if ($res)
				{
					$this->code=1;
					$this->msg=Yii::t("default",'Offers updated');
				}
				else
				{
					$this->msg=Yii::t("default","ERROR: cannot update");
				}
			}
			else
			{

				$this->msg=t("Already one offer is their in particular period of time.please delete or change the status to draft that offer then you can add another One offer");
			}
		}
		else
		{
			if (!Yii::app()->functions->getMerchantOffers($merchant_id,$this->data['valid_from']." 00:00:00",
				$this->data['valid_to']." 00:00:00", $params['applicable_to']  ))
			{
				if ($res=$command->insert('{{offers}}',$params))
				{
					$this->details=Yii::app()->db->getLastInsertID();
					$this->code=1;
					$this->msg=Yii::t("default",'Offers added');
				}
				else
				{
					$this->msg=Yii::t("default",'ERROR. cannot insert data.');
				}
			}
			else
			{
				$this->msg=t("Already one offer is their in particular period of time.please delete or change the status to draft that offer then you can add another One offer");
			}
		}
	}

	public function FoodItemAdd()
	{
		$mtid=Yii::app()->functions->getMerchantID();
		//print_r($this->data['addon_fooditem_name']);
		//exit();
		if (!Yii::app()->functions->validateMerchantCanPost($mtid))
		{
			if (isset($this->data['id']) && is_numeric($this->data['id']))
			{
              // no code
			}
			else
			{
				$this->msg=Yii::t("default","Sorry but you reach the limit of adding food item. Please upgrade your membership");
				return ;
			}
		}

		if($this->data['fooditem_size']==Null || $this->data['fooditem_size']=="")
		{
			$uniq_stat=0;
		}
		else
		{
			$uniq_stat=count($this->data['fooditem_size']) > count(array_unique($this->data['fooditem_size']));
		}

		if (!isset($this->data['dish_size_varient']) || $this->data['dish_size_varient']==Null || $this->data['dish_size_varient']=="" || $this->data['dish_size_varient']==-1)
		{
			$this->msg=Yii::t("default","Select Dish Size Varient");
			return;
		}

		$foodtype_radio=$this->data['foodtype_radio'];
		if (empty($foodtype_radio) || !isset($foodtype_radio) || $foodtype_radio==Null || $foodtype_radio=="")
		{
			$this->msg=Yii::t("default","FoodType Selection Required.");
			return;
		}

		if($uniq_stat==true)
		{
			$this->msg=Yii::t("default","Size Must Be Unique");
			return;
		}
    //-----Start--Level_1--Regular-Food-Item--Size & Price & Qty---Level-One-Data------------------------

		$fooditem_size_ary = array();
		foreach($this->data['fooditem_size'] as $key => $value)
		{
			if (!isset($value) || $value==Null || $value=="" || $value==-1)
			{
				$this->msg=Yii::t("default","Size Required");
				return;
			}

			if (!isset($this->data['fooditem_price'][$key]) || $this->data['fooditem_price'][$key]==Null || $this->data['fooditem_price'][$key]=="")
			{
				$this->msg=Yii::t("default","Price Required");
				return;
			}

			if (!isset($this->data['fooditem_dishqty'][$key]) || $this->data['fooditem_dishqty'][$key]==Null || $this->data['fooditem_dishqty'][$key]=="")
			{
				$this->msg=Yii::t("default","Quantity Required");
				return;
			}

			$fooditem_size_ary[$key]['fooditem_size']    = $value;
			$fooditem_size_ary[$key]['fooditem_price']   = $this->data['fooditem_price'][$key];
			$fooditem_size_ary[$key]['fooditem_dishqty'] = $this->data['fooditem_dishqty'][$key];
		}

		$price=array();
		if (is_array($fooditem_size_ary) && count($fooditem_size_ary)>=1){
			foreach ($fooditem_size_ary as $key_fsa=>$val_fsa){
				if (!empty($val_fsa)){
					$price[$fooditem_size_ary[$key_fsa]['fooditem_size']]=$fooditem_size_ary[$key_fsa]['fooditem_price'];
				}
			}
		}

		$weight_qty_ary=array();
		if (is_array($fooditem_size_ary) && count($fooditem_size_ary)>=1){
			foreach ($fooditem_size_ary as $key_fsa=>$val_fsa){
				if (!empty($val_fsa)){
					$weight_qty_ary[$fooditem_size_ary[$key_fsa]['fooditem_size']]=$fooditem_size_ary[$key_fsa]['fooditem_dishqty'];
				}
			}
		}
    //-----End--Level_1--Regular-Food-Item--Size & Price & Qty---Level-One-Data------------------------

    //-----Start--Level_2---AddOn-and-Combo-FoodItem-Entry---Level-Two-Data------------------------
		$addon_data          = isset($this->data['addon_fooditem_name'])?json_encode($this->data['addon_fooditem_name']):"";
		$multi_option_addons = isset($this->data['multi_option_addons'])?json_encode($this->data['multi_option_addons']):"";
		$multi_option_value  = isset($this->data['multi_option_value_addon'])?json_encode($this->data['multi_option_value_addon']):"";
		$addon_is_required   = isset($this->data['addon_is_required'])?json_encode($this->data['addon_is_required']):"";

		$category = array();

		if(is_array($this->data['fooditem_addons']) && count($this->data['fooditem_addons']) >= 1)
		{
			foreach ($this->data['fooditem_addons'] as $addon_key =>$addon_val)
			{
				if(is_array($addon_val) && count($addon_val) >= 1)
				{
					foreach ($addon_val as $key_c => $value_c)
					{
						$ary_fooditem_length = array();

						if($value_c != "-1")
						{
							$item_array = $this->data['addon_fooditem_name'][$addon_key][$value_c];

							if(is_array($item_array) && count($item_array) >= 1)
							{
								foreach ($item_array as $key => $value)
								{
									$ary_fooditem_length[$key]=$value['item_id'];

									if($value['item_id'] == "-1")
									{
										$food_info = Yii::app()->functions->getAddonCategory2($value_c);
										$this->code    = 2;
										$this->msg     = "Add Food item on this <b>".$food_info['subcategory_name']."</b> category  Row: ".$key;
										$this->details = $value;
										return;
									}


									if($value['price']=='')
									{
										$food_info = Yii::app()->functions->getAddonCategory2($value_c);
										$this->code    = 2;
										$this->msg     = "Add Food Value on this <b>".$food_info['subcategory_name']."</b> category  Row: ".$key;
										$this->details = $value;
										return;
									}

									if($value['qty']=='')
									{
										$food_info = Yii::app()->functions->getAddonCategory2($value_c);
										$this->code    = 2;
										$this->msg     = "Add Food qty on this <b>".$food_info['subcategory_name']."</b> category  Row: ".$key;
										$this->details = $value;
										return;
									}
								}
							}
						}

            //----Start---this is for custom value validation-----------------
						$m_opt_addons = isset($this->data['multi_option_addons'])?$this->data['multi_option_addons']:"";
						$m_opt_value  = isset($this->data['multi_option_value_addon'])?$this->data['multi_option_value_addon']:"";

						if($m_opt_addons[$addon_key][$value_c][0]=='custom')
						{
							$custom_vals=trim($m_opt_value[$addon_key][$value_c][0]);

							if(!isset($custom_vals) || $custom_vals==Null || $custom_vals=="" || $custom_vals < 1)
							{
								$this->msg=Yii::t("default","Custom Value Required.");
								return ;
							}

							if(isset($custom_vals) || $custom_vals!=Null || $custom_vals!="" || $custom_vals > 0)
							{
								$ary_sz=sizeof($ary_fooditem_length);

								if($ary_sz < $custom_vals)
								{
									$this->msg=Yii::t("default","Custom Value is Greater then FoodItems.");
									return ;
								}
							}
						}
            //----End---this is for custom value validation-----------------
					}
				}
			}
		}

		$addon_dt            = isset($this->data['addon_fooditem_name'])?$this->data['addon_fooditem_name']:"";
		$mlt_opt_addon       = isset($this->data['multi_option_addons'])?$this->data['multi_option_addons']:"";
		$mlt_opt_val         = isset($this->data['multi_option_value_addon'])?$this->data['multi_option_value_addon']:"";
		
		if(isset($addon_dt))
		{
			
			foreach ((array)$addon_dt as $ky_size_dd => $val_addon_ary)
			{
				
				if (!isset($ky_size_dd) || $ky_size_dd==Null || $ky_size_dd=="" || $ky_size_dd==-1)
				{
					$this->msg=Yii::t("default","Size Not Found");
					return;
				}
				else
				{
		  //--- Start --- AddOn Validation Part------------
					
					$addon_duplicate_check_ary = array();
					foreach ($val_addon_ary as $key_addon_dd => $val_addon_fooditem_ary)
					{
						//print_r($key_addon_dd);
						
						if (!isset($key_addon_dd) || $key_addon_dd==Null || $key_addon_dd=="" || $key_addon_dd==-1)
						{
							$addon_data="";
							$multi_option_addons="";
							$multi_option_value="";
							$addon_is_required="";
              //$this->msg=Yii::t("default","Addon Not Found");
              //return;
						}
					}
					//exit();
					
          //---End ----- AddOn Validation Part------------
				}
				
			}
			
		}
		
		
		
    //-----End--Level_2-----AddOn-and-Combo-FoodItem-Entry---Level-Two-Data------------------------
		
		$kitchen_id_array = '';
		$kitchen_id_array = json_decode(isset($this->data['kitchen_master_id'])?$this->data['kitchen_master_id']:"0");
		$cooking_recipe_id=$this->data['cooking_recipe_main'];
		$recipe_ingredients=$this->data['recipe_ingredients'];
		$kitchen_id_jsn=json_encode($kitchen_id_array);


		$recipe_ingredients_json=[];
		if(isset($recipe_ingredients))
		{
			$recipe_ingredients_json[$cooking_recipe_id]=$recipe_ingredients;
		}

		$recipe_ingred_jsn=[];
		$recipe_ingred_jsn=isset($recipe_ingredients_json)?json_encode($recipe_ingredients_json):'';

		$non_taxable=isset($this->data['non_taxable'])?$this->data['non_taxable']:1;

		$p = new CHtmlPurifier();
		if((isset($this->data['dish_size_varient'])) && ($this->data['dish_size_varient']=='Combo')){
			$cooking_recipe_id  = '0';
			$kitchen_id_jsn     = '';
			$recipe_ingred_jsn  = '';
		}

		$discount_val=0;
		if(isset($this->data['discount']))
		{
			if($this->data['discount']>0)
			{
				$discount_val=$this->data['discount'];
			}
		}
		
		$params=
		array(
			'merchant_id'             => Yii::app()->functions->getMerchantID(),
			'merchant_item_id'				=> $this->data['merchant_item_id'],
			'item_name'               => isset($this->data['item_name'])?$p->purify($this->data['item_name']):"",
			'price'                   => isset($price)?json_encode($price):'',
			'item_weight_qty'         => isset($weight_qty_ary)?json_encode($weight_qty_ary):'',
			'addon_item'              => $addon_data,
			'multi_option'            => isset($multi_option_addons)?$multi_option_addons:"",
			'multi_option_value'      => isset($multi_option_value)?$multi_option_value:"",
			'require_addon'           => isset($addon_is_required)?$addon_is_required:"",
			'cooking_rec'             => isset($cooking_recipe_id)?$cooking_recipe_id:"",
			'ingredients'             => $recipe_ingred_jsn,
			'category'                => isset($this->data['category'])?json_encode($this->data['category']):"",
			'fooditem_dish_type'      => isset($this->data['dish_size_varient'])?$this->data['dish_size_varient']:"",
			'foodtype'                => isset($this->data['foodtype_radio'])?$this->data['foodtype_radio']:"",
			'kitchen_allocation_id'   => isset($kitchen_id_jsn)?$kitchen_id_jsn:"",
			'cooking_ref'             => isset($this->data['cooking_ref'])?json_encode($this->data['cooking_ref']):"",
			'dish'                    => isset($this->data['dish'])?json_encode($this->data['dish']):'',
			'status'                  => $this->data['status'],
			'item_description'        => isset($this->data['item_description'])?$p->purify($this->data['item_description']):'',
			'discount'                => $discount_val,
			'photo'                   => isset($this->data['photo'])?$this->data['photo']:"",
			'date_created'            => FunctionsV3::dateNow(),
			'ip_address'              => $_SERVER['REMOTE_ADDR'],
			'non_taxable'             => $non_taxable,
			'gallery_photo'           => isset($this->data['gallery_photo'])?json_encode($this->data['gallery_photo']):"",
			'packaging_fee'           => isset($this->data['packaging_fee'])?$this->data['packaging_fee']:0,
			'packaging_incremental'   => isset($this->data['packaging_incremental'])?$this->data['packaging_incremental']:0
		);

		if(!is_numeric($params['packaging_fee']))
		{
			$params['packaging_fee']=0;
		}

		if(!is_numeric($params['packaging_incremental']))
		{
			$params['packaging_incremental']=0;
		}

		if (isset($this->data['item_name_trans']))
		{
			if (okToDecode())
			{
				$params['item_name_trans']=json_encode($this->data['item_name_trans'],JSON_UNESCAPED_UNICODE);
			}
			else
			{
				$params['item_name_trans']=json_encode($this->data['item_name_trans']);
			}
		}

		if (isset($this->data['item_description_trans']))
		{
			if (okToDecode())
			{
				$params['item_description_trans']=json_encode($this->data['item_description_trans'], JSON_UNESCAPED_UNICODE);
			}
			else
				$params['item_description_trans']=json_encode($this->data['item_description_trans']);
		}

		if (FunctionsV3::hasModuleAddon("pointsprogram"))
		{
			if (isset($this->data['points_earned']))
			{
				$params['points_earned']=$this->data['points_earned']>0?$this->data['points_earned']:'0';
				$params['points_disabled']=isset($this->data['points_disabled'])?$this->data['points_disabled']:1;
			}
		}

		$command = Yii::app()->db->createCommand();

		if(isset($this->data['id']) && is_numeric($this->data['id']))
		{
			$Item_Name_Form = preg_replace('/\s*/', '', $this->data['item_name']);
			$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
			$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Food_Item_Update($this->data['item_name'],$this->data['id']);

			$Merchant_Item_Id_Update = Yii::app()->functions->Check_For_Duplicate_Merchant_Item_Id_Update($Merchant_Item_Id_Input,$this->data['id'],$mtid);

			if(($Merchant_Item_Id_Input != null) && ($Merchant_Item_Id_Input == $Merchant_Item_Id_Update) && ($Merchant_Item_Id_Add!=false))
      //if($Merchant_Item_Id_Input == $Merchant_Item_Id_Update)
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Updated Food Item Id already exists.");
			}
			else if($Item_Name_Form_Lower == $Item_Name_DB)
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Not Updated.Food Item already exists in records.");
			}
			else
			{
				$file_to_delete=array();
				if($old_data=Yii::app()->functions->getFoodItem($this->data['id']))
				{
					$gallery_photo=json_decode($old_data['gallery_photo'],true);

					if(!isset($this->data['gallery_photo']))
					{
						$this->data['gallery_photo']='';
					}

					if(isset($this->data['photo']))
					{
						if ($this->data['photo']!=$old_data['photo'])
						{
							$file_to_delete[]=$old_data['photo'];
						}
					}

					if(is_array($gallery_photo) && count($gallery_photo)>=1)
					{
						foreach ($gallery_photo as $val)
						{
							if(!in_array($val,(array)$this->data['gallery_photo']))
							{
								$file_to_delete[]=$val;
							}
						}
					}
				}

				unset($params['date_created']);
				unset($params['merchant_item_id']);
				
				$params['date_modified']=FunctionsV3::dateNow();
				$res = $command->update('{{item}}' , $params , 'item_id=:item_id' , array(':item_id'=>addslashes($this->data['id'])));

				if ($res){
					$this->code=1;
					$this->msg=Yii::t("default",'Item updated.');
					if(is_array($file_to_delete) && count($file_to_delete)>=1){
						foreach ($file_to_delete as $file_name){
							FunctionsV3::deleteUploadedFile($file_name);
						}
					}
				}
				else
				{
					$this->msg=Yii::t("default","ERROR: cannot update");
				}
			}
		}
		else
		{
			$Item_Name_Form = preg_replace('/\s*/', '', $this->data['item_name']);
			$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
			$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Food_Item($this->data['item_name'],0);

			$Merchant_Item_Id_Add = Yii::app()->functions->Check_For_Duplicate_Merchant_Item_Id_Add($Merchant_Item_Id_Input,0,$mtid);

			if(($Merchant_Item_Id_Input != null) && ($Merchant_Item_Id_Input == $Merchant_Item_Id_Add) && ($Merchant_Item_Id_Add!=false))
      //if($Merchant_Item_Id_Input == $Merchant_Item_Id_Add)
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Added Food Item ID already exists.");
			}
			else if($Item_Name_Form_Lower == $Item_Name_DB)
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Not Added. Food Item already exists in records.");
			}
			else
			{
				if ($res=$command->insert('{{item}}',$params))
				{
					$this->details=Yii::app()->db->getLastInsertID();
					$this->code=1;
					$this->msg=Yii::t("default",'Item added.');
				}
				else
					$this->msg=Yii::t("default",'ERROR. cannot insert data.');
			}
		}
	}

	public function customerUpdate_new()
	{
		if(Yii::app()->functions->isClientExist($this->data['id'],$this->data['email_address']))
		{
			$this->msg=t("Email address is already exists");
			return;
		}

		$p = new CHtmlPurifier();

		$params=array(
		  'first_name'=>$p->purify($this->data['first_name']),
		  'last_name'=>$p->purify($this->data['last_name']),
		  'email_address'=>$p->purify($this->data['email_address']),
		  'status'=>$this->data['status'],
		  'date_created'=>FunctionsV3::dateNow(),
		  'ip_address'=>$_SERVER['REMOTE_ADDR']);	

		if (isset($this->data['password']))
		{
			if (!empty($this->data['password']))
			{
				$params['password']=md5($this->data['password']);
			}
		}			

		/** update 2.3*/
		if (isset($this->data['custom_field1']))
		{
			$params['custom_field1']=!empty($this->data['custom_field1'])?$this->data['custom_field1']:'';
		}
		
		if (isset($this->data['custom_field2']))
		{
			$params['custom_field2']=!empty($this->data['custom_field2'])?$this->data['custom_field2']:'';
		}	    			    

		$command = Yii::app()->db->createCommand();
		if (isset($this->data['id']) && is_numeric($this->data['id']))
		{				
			unset($params['date_created']);
			$params['date_modified']=FunctionsV3::dateNow();				
			$res = $command->update('{{client}}' , $params , 'client_id=:client_id' , array(':client_id'=>addslashes($this->data['id'])));

			if ($res)
			{
				$this->code=1;
				$this->msg=Yii::t("default",'Client updated.');  
			} 
			else 
			{
				$this->msg=Yii::t("default","ERROR: cannot update");
			}
		}
		// else 
		// {				
		// 	if ($res=$command->insert('{{client}}',$params))
		// 	{
		// 		$this->details=Yii::app()->db->getLastInsertID();	
		// 		$this->code=1;
		// 		$this->msg=Yii::t("default",'Client added.');  	                
		// 	} 
		// 	else 
		// 	{
		// 		$this->msg=Yii::t("default",'ERROR. cannot insert data.');
		// 	}
		// }
	}

	public function customerAdd()
	{
		/*check if email address is blocked*/
		if ( FunctionsK::emailBlockedCheck($this->data['email_address']))
		{
			$this->msg=t("Your email address is blocked by website admin");
			return;
		}

		if(FunctionsK::mobileBlockedCheck($this->data['contact_no']))
		{
			$this->msg=t("Your mobile number is blocked by website admin");
			return ;
		}

		if(Yii::app()->functions->CheckClientExistByContactNo($this->data['contact_no']))
		{
			$this->msg=t("Contact No is already exist in our records");
			return ;
		}

		/*check if mobile number already exist*/
    //return $this->msg = $this->data['contact_no'];
		// $functionk=new FunctionsK();

		// if(!$res=Yii::app()->functions->isClientExist($this->data['email_address']))
		// {
		// 	if ($functionk->CheckCustomerMobile($this->data['contact_no'],$this->data['id']))
		// 	{
		// 		$this->msg=t("Your mobile number is already exist in our records");
		// 		return ;
		// 	}
		// }

		if(Yii::app()->functions->CheckClientExistByMailId($this->data['email_address']))
		{
			$verification=Yii::app()->functions->getOptionAdmin("website_enabled_mobile_verification");

			if ($verification=="yes")
			{
				if (strlen($res['mobile_verification_code'])>=2 && $res['status']=='pending')
				{
					$this->msg=t("Found existing registration");
					$this->code=1;
					$this->details=$res['client_id'];
					return ;
				}
			}
			$this->msg=Yii::t("default","Your email address already exist in our records.");
		}
		else
		{
			$mrc_id_ary = array();
			$mrc_id_ary[] = Yii::app()->functions->getMerchantID();
			
			$p = new CHtmlPurifier();

			$params =  array(
				'merchant_id'     => json_encode($mrc_id_ary),
				'social_strategy' => $p->purify(pos),
				'first_name'      => $p->purify($this->data['f_name']),
				'last_name'       => $p->purify($this->data['l_name']),
				'email_address'   => $p->purify($this->data['email_address']),
				'password'        => md5($this->data['password']),
				'street'          => $p->purify($this->data['street_number']),
				'city'            => $p->purify($this->data['locality']),
				'state'           => $p->purify($this->data['administrative_area_level_1']),
				'zipcode'         => $p->purify($this->data['postal_code']),
				'country_code'    => $p->purify($this->data['country']),
				'location_name'   => $p->purify($this->data['route']),
				'contact_phone'   => $p->purify($this->data['contact_no']),
				'date_created'    => FunctionsV3::dateNow(),
				'passcode'        => Yii::app()->functions->generateRandomKey(3),
				'ip_address'      => $_SERVER['REMOTE_ADDR']
			);

      //save_address
			/** send verification code */
			$verification=Yii::app()->functions->getOptionAdmin("website_enabled_mobile_verification");

			if ( $verification=="yes")
			{
				$code=Yii::app()->functions->generateRandomKey(5);
				FunctionsV3::sendCustomerSMSVerification($this->data['contact_phone'],$code);
				$params['mobile_verification_code']=$code;
				$params['status']='pending';
			}

			/*send email verification added on version 3*/
			$email_code=Yii::app()->functions->generateCode(10);
			$email_verification=getOptionA('theme_enabled_email_verification');

			if ($email_verification==2)
			{
				$params['email_verification_code']=$email_code;
				$params['status']='pending';
				FunctionsV3::sendEmailVerificationCode($params['email_address'],$email_code,$params);
			}

			/** update 2.3*/
			if (isset($this->data['custom_field1']))
			{
				$params['custom_field1']=!empty($this->data['custom_field1'])?$this->data['custom_field1']:'';
			}

			if (isset($this->data['custom_field2']))
			{
				$params['custom_field2']=!empty($this->data['custom_field2'])?$this->data['custom_field2']:'';
			}
      //return;
			if ($this->insertData("{{client}}",$params))
			{
				$last_client_id = Yii::app()->db->getLastInsertID();
				$this->details=Yii::app()->db->getLastInsertID();
				$this->code=1;
				$this->msg=Yii::t("default","Registration successful");

				$save_address=$this->data['save_address'];
				$save_address=on;

				if($save_address == on)
				{
					$addressbook = array(
						'merchant_id'   => Yii::app()->functions->getMerchantId(),
						'client_id'     => $last_client_id,
						'street'        => $p->purify($this->data['street_number']),
						'city'          => $p->purify($this->data['locality']),
						'state'         => $p->purify($this->data['administrative_area_level_1']),
						'zipcode'       => $p->purify($this->data['postal_code']),
						'location_name' => $p->purify($this->data['route']),
						'country_code'  => $p->purify($this->data['country']),
						'as_default'    => $p->purify(1),
						'date_created'  => FunctionsV3::dateNow(),
						'ip_address'    => $_SERVER['REMOTE_ADDR']
					);

					$save_address_command = Yii::app()->db->createCommand();

					if ($save_address = $save_address_command->insert('{{address_book}}',$addressbook))
					{
						$this->code   = 1;
						$this->msg    = Yii::t(" default",'Your adddress Saved ');
					}
					else
					{
						$this->msg=Yii::t("default",'ERROR. cannot insert data.');
					}
				}

				if ( $verification=="yes")
				{
					$this->msg=t("We have sent verification code to your mobile number");
				}
				else if ( $email_verification ==2 )
				{
					$this->msg=t("We have sent verification code to your email address");
				}
				else
				{
					/*sent welcome email*/
					FunctionsV3::sendCustomerWelcomeEmail($params);
					Yii::app()->functions->clientAutoLogin($this->data['email_address'],$this->data['password']);
				}

				/*POINTS PROGRAM*/
				if (FunctionsV3::hasModuleAddon("pointsprogram"))
				{
					PointsProgram::signupReward($this->details);
				}
			}
			else
			{
				$this->msg=Yii::t("default","Something went wrong during processing your request. Please try again later.");
			}
		}
	}

	public function CookingReceipeeList()
	{
		$mtid=Yii::app()->functions->getMerchantID();
		$slug=$this->data['slug'];
		$stmt="SELECT * FROM {{cooking_rec}} as cook_rec join {{unit_master}} as u_master on cook_rec.unit_master_id=u_master.unit_master_id WHERE cook_rec.merchant_id='".Yii::app()->functions->getMerchantID()."' ORDER BY cook_rec.receipee_name asc";
		$connection=Yii::app()->db;
		$rows=$connection->createCommand($stmt)->queryAll();

		if (is_array($rows) && count($rows)>=1)
		{
			foreach ($rows as $val)
			{
				$option="<div class=\"text-nowrap\">
				<a href=\"$slug/id/$val[id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
				<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
				</div>";
				$date=FormatDateTime($val['date']);
				$date=Yii::app()->functions->translateDate($date);
				$item_json=isset($val['ingridents_json'])?(array)json_decode($val['ingridents_json']):false;
				$result_mandatory=[];
				$result_optional=[];
				foreach ($item_json as $ij_key => $ij_value)
				{
					if($ij_value->required==2)
					{
						$result_mandatory[$ij_key]['ingredients'] = $ij_value->ingredients;
					}
					else if($ij_value->required==1)
					{
						$result_optional[$ij_key]['ingredients'] = $ij_value->ingredients;
					}
				}

				$data_mandatory='';
				if (is_array($result_mandatory) && count($result_mandatory)>=1)
				{
					foreach ($result_mandatory as $key => $value)
					{
						if($key==0)
						{
							$data_mandatory.=Yii::app()->functions->getIngredientsname($value['ingredients']);
						}
						else
						{
							$data_mandatory.='<br/>'.Yii::app()->functions->getIngredientsname($value['ingredients']);
						}
					}
				}

				$data_optional='';$i=0;
				if (is_array($result_optional) && count($result_optional)>=1)
				{
					foreach ($result_optional as $key => $value)
					{

						if($i==0)
						{
							$data_optional.=Yii::app()->functions->getIngredientsname($value['ingredients']);
						}
						else
						{
							$data_optional.='<br/>'.Yii::app()->functions->getIngredientsname($value['ingredients']);
						}
						++$i;
					}
				}
				$updateOptionAdmin=Yii::app()->functions->getOptionAdmin("website_time_format",12); 
				$feed_data['aaData'][]=
				array(stripslashes($val['receipee_name']),
					$data_mandatory,
					$data_optional,
					date($updateOptionAdmin, strtotime($val['preparing_time'])), 
					$val['unit_name'] ." / ". $val['net_content_type'] ,
					$date,
					$option);
			}
			$this->otableOutput($feed_data);
		}
		$this->otableNodata();
	}
	public function stockEntryList()
	{
		$mtid=Yii::app()->functions->getMerchantID();
		$slug=$this->data['slug'];
		$stmt="
		SELECT * FROM
		{{stock_entry}}
		WHERE
		merchant_id='".Yii::app()->functions->getMerchantID()."'
		ORDER BY stock_entry_id DESC
		";
		$connection=Yii::app()->db;
		$rows=$connection->createCommand($stmt)->queryAll();

		if (is_array($rows) && count($rows)>=1)
		{
			foreach ($rows as $val)
			{
				$option="<div class=\"text-nowrap\">
				<a href=\"$slug/id/$val[stock_entry_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
				<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[stock_entry_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
				</div>";
				$date = FormatDateTime($val['date_created']);
				$date = Yii::app()->functions->translateDate($date);
				$bill_date = FormatDateTime($val['bill_date']);
				$bill_date = Yii::app()->functions->translateDate($bill_date);
				$vendor_name = Yii::app()->functions->getVendorList($val['vendor_id']);
				$feed_data['aaData'][]=array($bill_date,
					$val['vendor_bill_no'],
					$vendor_name,
					FunctionsV3::prettyPrice($val['total']),
					$date,
					"<div>".Yii::t("default",
						$val['status'])."</div>",$option);
			}
			$this->otableOutput($feed_data);
		}
		$this->otableNodata();
	}
	public function storeAddManagnment()
	{
		$merchant_user_id=Yii::app()->functions->getMerchantUserId();

		$params=array(
			'store_name'=>trim(addslashes($this->data['store_name'])),
			'store_address'=>addslashes($this->data['store_address']),
			'store_street'=>addslashes($this->data['store_street']),
			'store_area'=>addslashes($this->data['store_area']),
			'store_city'=>addslashes($this->data['store_city']),
			'store_state'=>addslashes($this->data['store_state']),
			'store_zipcode'=>addslashes($this->data['store_zipcode']),
			'store_country_code'=>addslashes($this->data['store_country_code']),
			'store_description'=>addslashes($this->data['store_description']),
			'status'=>addslashes($this->data['status']),
			'date_created'=>date('c'),
			'ip_address'=>$_SERVER['REMOTE_ADDR'],
			'merchant_id'=>Yii::app()->functions->getMerchantID(),
			'userid'=>$merchant_user_id
		);

		$command = Yii::app()->db->createCommand();

		if (isset($this->data['id']) && is_numeric($this->data['id']))
		{
			$Item_Name_Form = preg_replace('/\s*/', '', $this->data['store_name']);
			$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
			$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Store_Name($this->data['store_name'],$this->data['id']);

			if($Item_Name_Form_Lower == $Item_Name_DB)
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Store Name already exists in records.");
			}
			else
			{
				unset($params['date_created']);
				$params['date_modified']=date('c');
				$res = $command->update('{{store_mgmt}}' , $params ,
					'store_id=:store_id' , array(':store_id'=> addslashes($this->data['id']) ));

				if ($res)
				{
					$this->code=1;
					$this->msg=Yii::t("default",'Store Managnment updated.');
				}
				else
					$this->msg=Yii::t("default","ERROR: cannot update");
			}
		}
		else
		{
			$Item_Name_Form = preg_replace('/\s*/', '', $this->data['store_name']);
			$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
			$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Store_Name($this->data['store_name'],0);

			if($Item_Name_Form_Lower == $Item_Name_DB)
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Store Name already exists in records.");
			}
			else
			{
				if ($res=$command->insert('{{store_mgmt}}',$params))
				{
					$this->details=Yii::app()->db->getLastInsertID();
					$this->code=1;
					$this->msg=Yii::t("default",'Store  Managnment added.');
				}
				else
					$this->msg=Yii::t("default",'ERROR. cannot insert data.');
			}
		}
	}
	public function unitMasterList()
	{
		$slug=$this->data['slug'];
		$stmt="SELECT * FROM  {{unit_master}} WHERE merchant_id='".Yii::app()->functions->getMerchantID()."'  ORDER BY sequence";

		$connection = Yii::app()->db;
		$rows       = $connection->createCommand($stmt)->queryAll();

		if (is_array($rows) && count($rows)>=1)
		{
			foreach ($rows as $val)
			{
				$option="<div class=\"text-nowrap\">
				<a href=\"$slug/id/$val[unit_master_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
				<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[unit_master_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
				</div>";
				$date = FormatDateTime($val['date_created']);
				$date = Yii::app()->functions->translateDate($date);
				$category_name = Yii::app()->functions->getUnitListtypes($val['unit_category_id']);
				$feed_data['aaData'][]=array(
					stripslashes($val['unit_name']),
					$val['unit_shortcod'],
					$category_name,
					$date,
					"<div>".Yii::t("default",$val['status'])."</div>",
					$option
				);
			}
			$this->otableOutput($feed_data);
		}
		$this->otableNodata();
	}
	public function vendorMasterAdd()
	{
		$merchant_user_id=Yii::app()->functions->getMerchantUserId();
		if(!FILTER_VALIDATE_EMAIL)
			if (!filter_var($this->data['vendor_email'], FILTER_VALIDATE_EMAIL))
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Invalid Email Address");
				return ;
			}
			if (!filter_var($this->data['vendor_website'], FILTER_VALIDATE_URL))
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Invalid Website URL");
				return ;
			}

			$params=array('vendor_fname'=>addslashes($this->data['vendor_fname']),
				'vendor_lname'=>addslashes($this->data['vendor_lname']),
				'vendor_email'=>addslashes($this->data['vendor_email']),
				'vendor_company'=>addslashes($this->data['vendor_company']),
				'vendor_email'=>addslashes($this->data['vendor_email']),
				'vendor_mobile'=>addslashes($this->data['vendor_mobile']),
				'vendor_website'=>addslashes($this->data['vendor_website']),
				'vendor_address'=>addslashes($this->data['vendor_address']),
				'vendor_street'=>addslashes($this->data['vendor_street']),
				'vendor_area'=>addslashes($this->data['vendor_area']),
				'vendor_city'=>addslashes($this->data['vendor_city']),
				'vendor_state'=>addslashes($this->data['vendor_state']),
				'vendor_zipcode'=>addslashes($this->data['vendor_zipcode']),
				'vendor_country_code'=>addslashes($this->data['vendor_country_code']),
				'vendor_description'=>addslashes($this->data['vendor_description']),
				'vendor_payment_terms'=>addslashes($this->data['vendor_payment_terms']),
				'vendor_op_balance'=>addslashes($this->data['vendor_op_balance']),
				'vendor_abn'=>addslashes($this->data['vendor_abn']),
				'status'=>addslashes($this->data['status']),
				'date_created'=>date('c'),
				'ip_address'=>$_SERVER['REMOTE_ADDR'],
				'merchant_id'=>Yii::app()->functions->getMerchantID(),
				'userid'=>$merchant_user_id);

			$command = Yii::app()->db->createCommand();

			if (isset($this->data['id']) && is_numeric($this->data['id']))
			{
				$Item_Name_Form = preg_replace('/\s*/', '', $this->data['vendor_email']);
				$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
				$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Vendor_Email($this->data['vendor_email'],$this->data['id']);

				if($Item_Name_Form_Lower == $Item_Name_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Vendor Email already exists in records.");
				}
				else
				{
					unset($params['date_created']);
					$params['date_modified']=date('c');
					$res = $command->update('{{vendor_master}}' , $params ,
						'vendor_id=:vendor_id' , array(':vendor_id'=> addslashes($this->data['id']) ));

					if ($res)
					{
						$this->code=1;
						$this->msg=Yii::t("default",'Vendor Master updated.');
					}
					else
						$this->msg=Yii::t("default","ERROR: cannot update");
				}
			}
			else
			{
				$Item_Name_Form = preg_replace('/\s*/', '', $this->data['vendor_email']);
				$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
				$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Vendor_Email($this->data['vendor_email'],0);

				if($Item_Name_Form_Lower == $Item_Name_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Vendor Email already exists in records.");
				}
				else
				{
					if ($res=$command->insert('{{vendor_master}}',$params))
					{
						$this->details=Yii::app()->db->getLastInsertID();
						$this->code=1;
						$this->msg=Yii::t("default",'Vendor Master  added.');
					}
					else
						$this->msg=Yii::t("default",'ERROR. cannot insert data.');
				}
			}
		}
		public function otherchargesAdd()
		{
			$params=array('other_charges_name'=>addslashes($this->data['other_charges_name']),
				'description'=>addslashes($this->data['description']),
				'status'=>addslashes($this->data['status']),
				'date_created'=>date('c'),
				'ip_address'=>$_SERVER['REMOTE_ADDR'],
				'merchant_id'=>Yii::app()->functions->getMerchantID());
			$command = Yii::app()->db->createCommand();


			if (isset($this->data['id']) && is_numeric($this->data['id']))
			{
				$Tax_Name_Form = preg_replace('/\s*/', '', $this->data['other_charges_name']);
				$Tax_Name_Form_Lower   = strtolower($Tax_Name_Form);
				$Tax_Name_DB = Yii::app()->functions->Check_For_Duplicate_other_charges_name($this->data['other_charges_name'],$this->data['id']);

				if($Tax_Name_Form_Lower == $Tax_Name_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Other Charges Name already exists in records.");
				}
				else
				{
					unset($params['date_created']);
					$params['date_modified']=date('c');
					$res = $command->update('{{other_charges}}' , $params ,
						'other_charges_id=:other_charges_id' , array(':other_charges_id'=> addslashes($this->data['id']) ));
					if ($res)
					{
						$this->code=1;
						$this->msg=Yii::t("default",'Other Charges updated.');
					}
					else
						$this->msg=Yii::t("default","ERROR: cannot update");
				}
			}
			else
			{
				$Tax_Name_Form = preg_replace('/\s*/', '', $this->data['other_charges_name']);
				$Tax_Name_Form_Lower   = strtolower($Tax_Name_Form);
				$Tax_Name_DB = Yii::app()->functions->Check_For_Duplicate_other_charges_name($this->data['other_charges_name'],0);

				if($Tax_Name_Form_Lower == $Tax_Name_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Other Charges Name already exists in records.");
				}
				else
				{
					if ($res=$command->insert('{{other_charges}}',$params))
					{
						$this->details=Yii::app()->db->getLastInsertID();
						$this->code=1;
						$this->msg=Yii::t("default",'Other Charges  added.');
					}
					else
						$this->msg=Yii::t("default",'ERROR. cannot insert data.');
				}
			}
		}
		public function taxMasterAdd()
		{
			$params=array('tax_master_name'=>addslashes($this->data['tax_master_name']),
				'description'=>addslashes($this->data['description']),
				'tax_master_type'=>addslashes($this->data['tax_master_type']),
				'amount'=>addslashes($this->data['amount']),
				'status'=>addslashes($this->data['status']),
				'date_created'=>date('c'),
				'ip_address'=>$_SERVER['REMOTE_ADDR'],
				'merchant_id'=>Yii::app()->functions->getMerchantID());

			$command = Yii::app()->db->createCommand();

			if (isset($this->data['id']) && is_numeric($this->data['id']))
			{
				$Tax_Name_Form = preg_replace('/\s*/', '', $this->data['tax_master_name']);
				$Tax_Name_Form_Lower   = strtolower($Tax_Name_Form);
				$Tax_Name_DB = Yii::app()->functions->Check_For_Duplicate_Tax_Name($this->data['tax_master_name'],$this->data['id']);

				if($Tax_Name_Form_Lower == $Tax_Name_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Tax Name already exists in records.");
				}
				else
				{
					unset($params['date_created']);
					$params['date_modified']=date('c');
					$res = $command->update('{{tax_master}}' , $params , 'tax_master_id=:tax_master_id' , array(':tax_master_id'=> addslashes($this->data['id']) ));

					if ($res)
					{
						$this->code=1;
						$this->msg=Yii::t("default",'Tax Master updated.');
					}
					else
						$this->msg=Yii::t("default","ERROR: cannot update");
				}
			}
			else
			{
				$Tax_Name_Form = preg_replace('/\s*/', '', $this->data['tax_master_name']);
				$Tax_Name_Form_Lower   = strtolower($Tax_Name_Form);
				$Tax_Name_DB = Yii::app()->functions->Check_For_Duplicate_Tax_Name($this->data['tax_master_name'],0);

				if($Tax_Name_Form_Lower == $Tax_Name_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Tax Name already exists in records.");
				}
				else
				{
					if ($res=$command->insert('{{tax_master}}',$params))
					{
						$this->details=Yii::app()->db->getLastInsertID();
						$this->code=1;
						$this->msg=Yii::t("default",'Tax Master added.');
					}
					else
						$this->msg=Yii::t("default",'ERROR. cannot insert data.');
				}
			}
		}
		public function staffAddManagnment()
		{
			if (!filter_var($this->data['staff_email_address'], FILTER_VALIDATE_EMAIL))
			{
				$this->code = 3;
				$this->msg=Yii::t("default","Invalid Email Address");
				return ;
			}
			if (isset($this->data['id']) && $this->data['staff_password']=="")
			{
					$params=array('staff_first_name'=>addslashes($this->data['staff_first_name']),
					'staff_last_name'=>addslashes($this->data['staff_last_name']),
					'staff_email_address'=>$this->data['staff_email_address'],
					'staff_cat_id'=>$this->data['staff_cat_id'],
					'staff_country_code'=>$this->data['country_code'],
					'staff_street'=>$this->data['staff_street'],
					'staff_city'=>$this->data['staff_city'],
					'staff_state'=>$this->data['staff_state'],
					'staff_zipcode'=>$this->data['staff_zipcode'],
					'staff_address'=>$this->data['staff_address'],
					'staff_contact_phone'=>$this->data['staff_contact_phone'],
					'staff_birthdate'=>$this->data['staff_birthdate'],
					'staff_maritial_stataus'=>$this->data['staff_maritial_stataus'],
					'staff_anniversary'=>$this->data['staff_anniversary'],
					'staff_qualification'=>$this->data['staff_qualification'],
					'status'=>$this->data['status'],
					'wager_charge'=>!empty($this->data['wager_charge'])?$this->data['wager_charge']:0,
					'date_created'=>date('c'),
					'ip_address'=>$_SERVER['REMOTE_ADDR'],
					'merchant_id'=>Yii::app()->functions->getMerchantID(),
					'staff_availability_day' =>addslashes(isset($this->data['staff_availability_day'])?json_encode($this->data['staff_availability_day']):""),
					'staff_availability_morning_start'=>addslashes(isset($this->data['staff_availability_morning_start'])?json_encode($this->data['staff_availability_morning_start']):""),
					'staff_availability_morning_end'=>addslashes(isset($this->data['staff_availability_morning_end'])?json_encode($this->data['staff_availability_morning_end']):""),
					'staff_availability_evening_start'=>addslashes(isset($this->data['staff_availability_evening_start'])?json_encode($this->data['staff_availability_evening_start']):""),
					'staff_availability_evening_end'=>addslashes(isset($this->data['staff_availability_evening_end'])?json_encode($this->data['staff_availability_evening_end']):""));
					
			}
			else
			{
					$params=array('staff_first_name'=>addslashes($this->data['staff_first_name']),
						'staff_last_name'=>addslashes($this->data['staff_last_name']),
						'staff_email_address'=>$this->data['staff_email_address'],
						'staff_password' => addslashes(md5($this->data['staff_password'])),
						'staff_cat_id'=>$this->data['staff_cat_id'],
						'staff_country_code'=>$this->data['country_code'],
						'staff_street'=>$this->data['staff_street'],
						'staff_city'=>$this->data['staff_city'],
						'staff_address'=>$this->data['staff_address'],
						'staff_state'=>$this->data['staff_state'],
						'staff_zipcode'=>$this->data['staff_zipcode'],
						'staff_contact_phone'=>$this->data['staff_contact_phone'],
						'staff_birthdate'=>$this->data['staff_birthdate'],
						'staff_maritial_stataus'=>$this->data['staff_maritial_stataus'],
						'staff_anniversary'=>$this->data['staff_anniversary'],
						'staff_qualification'=>$this->data['staff_qualification'],
						'status'=>$this->data['status'],
						'date_created'=>date('c'),
						'ip_address'=>$_SERVER['REMOTE_ADDR'],
						'wager_charge'=>!empty($this->data['wager_charge'])?$this->data['wager_charge']:0,
						'merchant_id'=>Yii::app()->functions->getMerchantID(),
						'staff_availability_day' =>addslashes(isset($this->data['staff_availability_day'])?json_encode($this->data['staff_availability_day']):""),
						'staff_availability_morning_start'=>addslashes(isset($this->data['staff_availability_morning_start'])?json_encode($this->data['staff_availability_morning_start']):""),
						'staff_availability_morning_end'=>addslashes(isset($this->data['staff_availability_morning_end'])?json_encode($this->data['staff_availability_morning_end']):""),
						'staff_availability_evening_start'=>addslashes(isset($this->data['staff_availability_evening_start'])?json_encode($this->data['staff_availability_evening_start']):""),
						'staff_availability_evening_end'=>addslashes(isset($this->data['staff_availability_evening_end'])?json_encode($this->data['staff_availability_evening_end']):""));
				
			}
			$command = Yii::app()->db->createCommand();

			if (isset($this->data['id']) && is_numeric($this->data['id']))
			{
				$Staff_Email_Form = preg_replace('/\s*/', '', $this->data['staff_email_address']);
				$Staff_Email_Form_Lower   = strtolower($Staff_Email_Form);
				$Staff_Email_DB = Yii::app()->functions->Check_For_Duplicate_Staff_Email($this->data['staff_email_address'],$this->data['id']);

				if($Staff_Email_Form_Lower == $Staff_Email_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Staff Email already exists in records.");
				}
				else
				{
					unset($params['date_created']);
					$params['date_modified']=date('c');
					$res = $command->update('{{staff_mgmt}}' , $params , 'staff_mgmt_id=:staff_mgmt_id' , array(':staff_mgmt_id'=> addslashes($this->data['id']) ));

					if ($res)
					{
						$this->code=1;
						$this->msg=Yii::t("default",'Staff Managnment updated.');
					}
					else
						$this->msg=Yii::t("default","ERROR: cannot update");
				}
			}
			else
			{
				$Staff_Email_Form = preg_replace('/\s*/', '', $this->data['staff_email_address']);
				$Staff_Email_Form_Lower   = strtolower($Staff_Email_Form);
				$Staff_Email_DB = Yii::app()->functions->Check_For_Duplicate_Staff_Email($this->data['staff_email_address'],0);

				if($Staff_Email_Form_Lower == $Staff_Email_DB)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","Staff Email already exists in records.");
				}
				else
				{
					if ($res=$command->insert('{{staff_mgmt}}',$params))
					{
						$this->details=Yii::app()->db->getLastInsertID();
						$this->code=1;
						$this->msg=Yii::t("default",'Staff Managnment added.');
					}
					else
						$this->msg=Yii::t("default",'ERROR. cannot insert data.');
				}
			}
		}

	
		
		public function TableAllocationAdd()
		{
			$merchant_id = Yii::app()->functions->getMerchantID();
			if (!isset($this->data['table_record_id']))
			{
				$this->code=1;
				$this->msg=Yii::t("default",'Record Not Updated');
			}
			$json_object = '';

			$table_record_id = $this->data['table_record_id'];

			$DbExt = new DbExt;
			$stmt_1  = "SELECT * FROM  {{floordata}} WHERE merchant_id='$merchant_id' and id='$table_record_id' LIMIT 0,1";
			if($res_1=$DbExt->rst($stmt_1))
			{
				$PJson=json_decode($res_1[0]['floor_json_details'], true);
				foreach ($PJson as $pj_key => $pj_value)
				{
					$json_object[$pj_key]['table_id']   = $pj_value["table_id"];
					$json_object[$pj_key]['table_name'] = $pj_value["table_name"];

					if($pj_value["table_id"]==$this->data['table_data_list'])
					{
						$json_object[$pj_key]['waiter_id']  = $this->data['waiter_id'];
					}
					else
					{
						$json_object[$pj_key]['waiter_id']  = $pj_value["waiter_id"];
					}
				}
			}
			if (isset($this->data['table_record_id']) && is_numeric($this->data['table_record_id']))
			{
				$params=array('floor_json_details'  => json_encode($json_object),
					'date_modified'       => date('c'),
					'ip_address'          => $_SERVER['REMOTE_ADDR'],
					'merchant_id'         => Yii::app()->functions->getMerchantID());
      //$this->code=1;
      //$this->msg=Yii::t("default",json_encode($params));
      //return;
				$command = Yii::app()->db->createCommand();
				$res=$command->update('{{floordata}}',$params,'id=:id',array(':id'=>addslashes($this->data['table_record_id']) ));
				if($res)
				{
					$this->code=1;
					$this->msg=Yii::t("default",'Table Allocation updated.');
				}
				else
				{
					$this->msg=Yii::t("default","ERROR: cannot update");
				}
			}
		}
		public function TableAllocationList()
		{
			$mtid=Yii::app()->functions->getMerchantID();
			$slug=$this->data['slug'];
			$stmt="SELECT * FROM {{floordata}} WHERE merchant_id='".$mtid."' ORDER BY id DESC";
			$connection=Yii::app()->db;
			$rows=$connection->createCommand($stmt)->queryAll();
			if (is_array($rows) && count($rows)>=1)
			{
				foreach ($rows as $val)
				{
					$date=FormatDateTime($val['date_created']);
					$date=Yii::app()->functions->translateDate($date);

					$main_id=$val['id'];
					$Floor_Name=Yii::app()->functions->getFloorNameByid($val['floor_category_id']);

					$result=json_decode($val['floor_json_details'],true);
					foreach ($result as $k => $v)
					{
						$option="<div class=\"text-nowrap\">
						<a href=\"$slug/id/$val[id]/$v[table_id]/$v[waiter_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
						<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
						</div>";

						$waiter_name=Yii::app()->functions->getWaiterNameByid($v['waiter_id']);
						$waiter;
						if($waiter_name){
							$waiter =  $waiter_name['waiter_name'];
						}
						else{
							$waiter = "<h6 class=\"text-muted  text-info\">Not assign</h6>";
						}
						$feed_data['aaData'][] =array(
							$Floor_Name['floor_name'],
							$v['table_name'],
							$waiter,
							$date,
							$option);
					}
				}
				$this->otableOutput($feed_data);
			}
			$this->otableNodata();
		}
		public function floorTableList()
		{
			$mtid=Yii::app()->functions->getMerchantID();
			$slug=$this->data['slug'];

			$stmt = "select FD.id,FC.merchant_id,FC.floor_id,FC.floor_name,FD.floor_json_details,FC.status,FC.floor_description,FD.date_created
			from  {{floorcategory}} as FC JOIN {{floordata}} AS FD ON FD.floor_category_id = FC.floor_id where FC.merchant_id ='".Yii::app()->functions->getMerchantID()."' AND FC.status='publish' ORDER BY FD.floor_category_id DESC;";
			$connection=Yii::app()->db;
			$rows=$connection->createCommand($stmt)->queryAll();
      //$str='';
      //$table_data='';
			if (is_array($rows) && count($rows)>=1)
			{
				foreach ($rows as $val)
				{
					$option=" <div class=\"text-nowrap\">
					<a href=\"$slug/id/$val[id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
					<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
					</div>";
                //$date = date('M d,Y G:i:s',strtotime($val['date_created']));
					$date      = FormatDateTime($val['date_created']);
					$date      = Yii::app()->functions->translateDate($date);
					$item_json = isset($val['floor_json_details'])?(array)json_decode($val['floor_json_details']):false;
					$i=0;

					$table_data = '';
					foreach (json_decode($val['floor_json_details']) as $key => $value) {
						$table_data[$key]['table_id']   = $value->table_id;
						$table_data[$key]['table_name'] = $value->table_name;
						$table_data[$key]['table_seat'] = $value->table_seat;
						$table_data[$key]['waiter_id'] = $value->waiter_id;
					}

					$tableName_Seat = '';
					foreach ($table_data as $key => $value) {
						$waiter_name=Yii::app()->functions->getWaiterName($value['waiter_id']);
						if($i==0){
							$tableName_Seat .= '<small class="text-muted">'.$value['table_name'].' : '.$value['table_seat'].' : '.$waiter_name.'</small><br>';
							$i++;
						}
						else
						{
							$tableName_Seat .= '<small class="text-muted">'.$value['table_name'].' : '.$value['table_seat'].' : '.$waiter_name.'</small><br>';
							$i++;
						}
					}
					$feed_data['aaData'][]=array(
						$val['floor_name'],
						$tableName_Seat,
						$date,
						"<div>".Yii::t("default",$val['status'])."</div>",
						$option);
				}
				$this->otableOutput($feed_data);
			}
			$this->otableNodata();
		}
		public function floorCategory()
		{
			$params=array('floor_name'        => addslashes($this->data['floor_name']),
				'floor_description' => addslashes($this->data['floor_description']),
				'status'            => addslashes($this->data['status']),
				'date_created'      => date('c'),
				'ip_address'        => $_SERVER['REMOTE_ADDR'],
				'merchant_id'       => Yii::app()->functions->getMerchantID());

			$command = Yii::app()->db->createCommand();

			if (isset($this->data['id']) && is_numeric($this->data['id']))
			{
				$FloorName_Form         = preg_replace('/\s*/', '', $this->data['floor_name']);
				$FloorName_Form_Lower   = strtolower($FloorName_Form);
				$FloorName_DB           = Yii::app()->functions->Check_For_Duplicate_Floor_Name($this->data['floor_name'],$this->data['id']);

				if($FloorName_DB == false)
				{
					$this->code = 3;
					$this->msg=Yii::t("default","FloorName already exists in records.");
				}
				else
				{
					$this->code = 3;
					$this->msg=Yii::t("default",'Category updated.');

					$this->msg=Yii::t("default",$this->data['id']);

					unset($params['date_created']);
					$params['date_modified']=date('c');
					$res = $command->update('{{floorcategory}}' , $params ,'floor_id=:floor_id' ,array(':floor_id'=> addslashes($this->data['id'])));

					if($res)
					{
						$this->code=1;
						$this->msg=Yii::t("default",'Category updated.');
					}
					else
					{
						$this->msg=Yii::t("default","ERROR: cannot update");
					}
				}
			}
			else
			{
				$FloorName_DB_add=Yii::app()->functions->Check_For_Duplicate_Floor_Name($this->data['floor_name'],0);

				if($FloorName_DB_add == true)
				{
					if ($res=$command->insert('{{floorcategory}}',$params))
					{
						$this->details = Yii::app()->db->getLastInsertID();
						$this->code    = 1;
						$this->msg     = Yii::t("default",'Category added.');
					}
					else
					{
						$this->msg=Yii::t("default",'ERROR. cannot insert data.');
					}
				}
				else
				{
					$this->code = 3;
					$this->msg  = Yii::t("default","FloorName already exists in records.");
				}
			}
		}

		public function floorCategoryList()
		{
			$mtid=Yii::app()->functions->getMerchantID();
			$slug=$this->data['slug'];
			$stmt="
			SELECT * FROM
			{{floorcategory}}
			WHERE
			merchant_id='".Yii::app()->functions->getMerchantID()."'
			ORDER BY  sequence
			";
			$connection=Yii::app()->db;
			$rows=$connection->createCommand($stmt)->queryAll();
			if (is_array($rows) && count($rows)>=1){
				foreach ($rows as $val) {
					$option=" <div class=\"text-nowrap\">
					<a href=\"$slug/id/$val[floor_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
					<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[floor_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
					</div>";
                    //$date=date('M d,Y G:i:s',strtotime($val['date_created']));
					$date=FormatDateTime($val['date_created']);
					$date=Yii::app()->functions->translateDate($date);


					$feed_data['aaData'][]=array(
                                              //  $val['floor_id'],
						stripslashes($val['floor_name']),
						$val['floor_description'],
						$date,
						"<div>".Yii::t("default",$val['status'])."</div>",
						$option
					);
				}
				$this->otableOutput($feed_data);
			}
			$this->otableNodata();
		}
  /*public function KitchenAllocationAdd()
  {

    $params=array(
      'kitchen_master_id' => addslashes($this->data['kitchen_master_id']),
      'chef_id'           => addslashes($this->data['chef_id']),
      'description'       => addslashes($this->data['description']),
      'status'            => addslashes($this->data['status']),
      'date_created'      => date('c'),
      'ip_address'        => $_SERVER['REMOTE_ADDR'],
      'merchant_id'       => Yii::app()->functions->getMerchantID());

    $command = Yii::app()->db->createCommand();


    if (isset($this->data['id']) && is_numeric($this->data['id']))
    {
      $duplicate_kitchen_master_id = $this->data['kitchen_master_id'];
      $duplicateName_FromDb = Yii::app()->functions->duplicateKitchenMasterId($this->data['kitchen_master_id'],$this->data['id']);

      if($duplicate_kitchen_master_id == $duplicateName_FromDb)
      {
        $this->code = 3;
        $this->msg=Yii::t("default","Kitchen Name value is duplicate.");
      }
      else
      {
        unset($params['date_created']);
        $params['date_modified'] = date('c');
        $res = $command->update('{{kitchen_allocation}}',$params,'kitchen_allocation_id=:kitchen_allocation_id' , array(':kitchen_allocation_id'=> addslashes($this->data['id']) ));

        if($res)
        {
          $this->code=1;
          $this->msg=Yii::t("default",'Kitchen Allocation updated.');
        }
        else
        {
          $this->msg=Yii::t("default","ERROR: cannot update");
        }
      }
    }
    else
    {
      $duplicate_kitchen_master_id = $this->data['kitchen_master_id'];
      $duplicateName_FromDb = Yii::app()->functions->duplicateKitchenMasterId($this->data['kitchen_master_id'],0);
      if($duplicate_kitchen_master_id == $duplicateName_FromDb)
      {
        $this->code = 3;
        $this->msg=Yii::t("default","Kitchen Name value is duplicate.");
      }
      else
      {
        if ($res=$command->insert('{{kitchen_allocation}}',$params))
        {
          $this->details = Yii::app()->db->getLastInsertID();
          $this->code    = 1;
          $this->msg     = Yii::t("default",'Kitchen Allocation added.');
        }
        else
        {
          $this->msg=Yii::t("default",'ERROR. cannot insert data.');
        }
      }
    }
}*/
  /*public function KitchenAllocationList()
  {
    $mtid=Yii::app()->functions->getMerchantID();
    $slug=$this->data['slug'];
    $stmt="SELECT * FROM {{kitchen_allocation}} WHERE merchant_id='".Yii::app()->functions->getMerchantID()."' ORDER BY kitchen_allocation_id DESC";
    $connection=Yii::app()->db;
    $rows=$connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows)>=1)
    {
      foreach ($rows as $val)
      {
        $option=" <div class=\"text-nowrap\">
        <a href=\"$slug/id/$val[kitchen_allocation_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
        <a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[kitchen_allocation_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
        </div>";

        $description =  "<p>  <a href=\"javascript:void(0)\" style=\"z-index: 0;color:#ffffff\" data-toggle=\"tooltip\" class=\"mytooltip label label-primary\" ><i class=\"fa fa-info-circle\"></i><span class=\"tooltip-content3\" style=\"word-wrap:break-word;white-space: normal;\">".$val['description']."</span></a></p>";

        $date = FormatDateTime($val['date_created']);
        $date = Yii::app()->functions->translateDate($date);
        $kitchen_name = Yii::app()->functions->getKitchenName($val['kitchen_master_id']);
        $chef_name    = Yii::app()->functions->getchefNameInKitchen($val['chef_id']);
        $url_login = baseUrl() . "/merchant/KitchenChefAutoLogin/id/" . $chef_name['staff_id'] . "/token/" . $chef_name['staff_password'];
        $link_login = '<a target="_blank"  href="' . $url_login . '"><div class="badge badge-primary">' . t("AutoLogin") . '</div></a>';
        $aa_access = Yii::app()->functions->AAccess();
        if (!in_array('autologin', (array)$aa_access)) {
          $link_login = '';
        }

        $feed_data['aaData'][] =  array(
          $val['kitchen_allocation_id'],
          $kitchen_name['kitchen_name'],
          $chef_name['staff_name'],
          $date,
          "<div>".Yii::t("default",$val['status'])."</div>",
          $option,
          $description
        );
      }
      $this->otableOutput($feed_data);
    }
    $this->otableNodata();
} */
public function KitchenMasterAdd()
{

	$params=array('kitchen_name' => addslashes($this->data['kitchen_name']),
		'kitchen_description' => addslashes($this->data['kitchen_description']),
		'status'              => addslashes($this->data['status']),
		'chef_id'=>json_encode($this->data['chef_id']),
		'date_created'        => date('c'),
		'ip_address'          => $_SERVER['REMOTE_ADDR'],
		'merchant_id'         => Yii::app()->functions->getMerchantID());


	$command = Yii::app()->db->createCommand();

	if (isset($this->data['id']) && is_numeric($this->data['id']))
	{
		$duplicateNameNospace = preg_replace('/\s*/', '', $this->data['kitchen_name']);
		$duplicateName_Form   = strtolower($duplicateNameNospace);
		$duplicateName_FromDb = Yii::app()->functions->duplicateKitchenName($this->data['kitchen_name'],$this->data['id']);
		$kitchen_master_id_data=Yii::app()->functions->getKitchenMasterDataID($this->data['id'],$this->data['chef_id']);

		if($duplicateName_Form == $duplicateName_FromDb)
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Kitchen Name value is duplicate.");
		}
		else if(!empty($kitchen_master_id_data))
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Chef Name value is duplicate.");
		}
		else
		{
			unset($params['date_created']);
			$params['date_modified'] = date('c');
			$res = $command->update('{{kitchen_master}}' , $params , 'kitchen_master_id=:kitchen_master_id' , array(':kitchen_master_id'=> addslashes($this->data['id']) ));
			if($res)
			{
				$this->code=1;
				$this->msg=Yii::t("default",'Kitchen Master updated.');
			}
			else
			{
				$this->msg=Yii::t("default","ERROR: cannot update");
			}
		}
	}
	else
	{

		$duplicateNameNospace = preg_replace('/\s*/', '', $this->data['kitchen_name']);
		$duplicateName_Form   = strtolower($duplicateNameNospace);
		$duplicateName_FromDb = Yii::app()->functions->duplicateKitchenName($this->data['kitchen_name'],0);
		$kitchen_master_data=Yii::app()->functions->getKitchenMasterData($this->data['chef_id']);

		if($duplicateName_Form == $duplicateName_FromDb)
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Kitchen Name value is duplicate.");
		}
		else if(!empty($kitchen_master_data))
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Chef Name value is duplicate.");
		}
		else
		{
			if ($res=$command->insert('{{kitchen_master}}',$params))
			{
				$this->details = Yii::app()->db->getLastInsertID();
				$this->code    = 1;
				$this->msg     = Yii::t("default",'Kitchen Master added.');
			}
			else
			{
				$this->msg = Yii::t("default",'ERROR. cannot insert data.');
			}
		}
	}
}

public function chefLogin()
{
	$stmt = "SELECT * FROM {{chef}} WHERE chef_email=" . Yii::app()->db->quoteValue($this->data['chef_email']) . "AND password="[REDACTED]'password'])) . "";
	if ($res = $this->rst($stmt))
	{
		$i = 0;
		foreach ($res as $key => $value)
		{
			$i++;
		}
		$this->code = 1;

		if ($i == 1)
		{
			$_SESSION['kr_chef'] = json_encode($res);
			$session_token = Yii::app()->functions->generateRandomKey() . md5($_SERVER['REMOTE_ADDR']);
			$params = array('session_token' => $session_token, 'last_login' => FunctionsV3::dateNow());
			$_SESSION['kr_merchant_chef_session'] = $session_token;
			$_SESSION['kr_merchant_user_type'] = 'chef';
			$this->details = "chefdashboard";

		}
		elseif ($i >= 2)
		{
			$_SESSION['kr_chef'] = json_encode($res);
			$session_token = Yii::app()->functions->generateRandomKey() . md5($_SERVER['REMOTE_ADDR']);
			$params = array('session_token' => $session_token, 'last_login' => FunctionsV3::dateNow());
			$_SESSION['kr_merchant_chef_session'] = $session_token;
			$_SESSION['kr_merchant_user_type'] = 'chef';
			$this->details = "secondstep";
		}
	}
	else $this->msg = Yii::t("default", "Invalid Username or Password ");
}
public function chef_Login()
{
	$stmt = "SELECT * FROM {{staff_mgmt}} WHERE staff_email_address=" . Yii::app()->db->quoteValue($this->data['chef_email']) . "AND staff_password="[REDACTED]'password'])) . "";
	if ($res = $this->rst($stmt))
	{
		$i = 0;
		foreach ($res as $key => $value)
		{
			$i++;
		}
		$this->code = 1;

		if ($i == 1)
		{
			$_SESSION['staff_chef'] = json_encode($res);
			$session_token = Yii::app()->functions->generateRandomKey() . md5($_SERVER['REMOTE_ADDR']);
			$params = array('session_token' => $session_token, 'last_login' => FunctionsV3::dateNow());
			$_SESSION['kitchen_merchant_chef_session'] = $session_token;
			$_SESSION['kitchen_merchant_user_type'] = 'chef';
        //$this->details = "chef-dashboard";
		}
		elseif ($i >= 2)
		{
			$_SESSION['staff_chef'] = json_encode($res);
			$session_token = Yii::app()->functions->generateRandomKey() . md5($_SERVER['REMOTE_ADDR']);
			$params = array('session_token' => $session_token, 'last_login' => FunctionsV3::dateNow());
			$_SESSION['kitchen_merchant_chef_session'] = $session_token;
			$_SESSION['kitchen_merchant_user_type'] = 'chef';
			$this->details = "secondstep";
		}
	}
	else $this->msg = Yii::t("default", "Invalid Username or Password ");
}
public function waiterLogin()
{
	$stmt="SELECT * FROM {{waiter}} WHERE waiter_email=".Yii::app()->db->quoteValue($this->data['waiter_email'])."AND password="[REDACTED]'password']))."and  merchant_id=".Yii::app()->functions->getMerchantID()."LIMIT 0,1 ";
	if($res=$this->rst($stmt))
	{
		$_SESSION['kr_waiter']=json_encode($res);
		$session_token=Yii::app()->functions->generateRandomKey().md5($_SERVER['REMOTE_ADDR']);
		$params=array(
			'session_token'=>$session_token,
			'last_login'=>FunctionsV3::dateNow());
		$_SESSION['kr_merchant_waiter_session']=$session_token;
		$_SESSION['kr_merchant_user_type']='waiter';
		$this->code=1;
		$this->msg=Yii::t("default","Login Successful");
	}
	else
	{
		$this->msg=Yii::t("default","Either username or password is invalid.");
	}
}
public function waiter_Login()
{
	$stmt = "SELECT * FROM {{staff_mgmt}} WHERE staff_email_address=" . Yii::app()->db->quoteValue($this->data['waiter_email']) . "AND staff_password="[REDACTED]'password'])) . "";
	if($res=$this->rst($stmt))
	{
		$_SESSION['staff_waiter']=json_encode($res);
		$session_token=Yii::app()->functions->generateRandomKey().md5($_SERVER['REMOTE_ADDR']);
		$params=array(
			'session_token'=>$session_token,
			'last_login'=>FunctionsV3::dateNow());
		$_SESSION['kr_merchant_waiter_session']=$session_token;
		$_SESSION['kr_merchant_user_type']='waiter';
		$this->code=1;
		$this->msg=Yii::t("default","Login Successful");
	}
	else
	{
		$this->msg=Yii::t("default","Either username or password is invalid.");
	}
}
public function chefSecondStepLogin()
{
	$fetch_chef = json_decode($_SESSION['kr_chef']);
	$chef_id = $fetch_chef[0]->chef_email;
	$stmt = "SELECT * FROM {{chef}} WHERE chef_email='$chef_id'AND merchant_id=" . $this->data['merchant_id'] . "";
	if ($res = $this->rst($stmt)) {
		$this->code = 1;
		$this->msg = Yii::t("default", "Invalid Username or Password ");
		$_SESSION['kr_chef'] = json_encode($res);
		$session_token = Yii::app()->functions->generateRandomKey() . md5($_SERVER['REMOTE_ADDR']);
		$params = array('session_token' => $session_token, 'last_login' => FunctionsV3::dateNow());
		$_SESSION['kr_merchant_chef_session'] = $session_token;
		$_SESSION['kr_merchant_user_type'] = 'chef';
	}
}
public function viewPickDetails()
{
	if (isset($this->data['contact_no']))  {
		require_once 'pickup_pos.php';
	}
	else {
		$this->msg = 'Not table Found';
	}
}
public function viewCustomerData()
{
	require_once 'customer.php';
}
public function addCustomerAddressDetails()
{
	if (isset($this->data['mobile_no']))
	{
		require_once 'addcustomeraddressdetails.php';
	}
	else
	{
		$this->msg = 'Not Mobile Data Found';
	}
}
public function customerVerification()
{
	if($this->data['id'])
	{
		$verification       = Yii::app()->functions->getOptionAdmin("website_enabled_mobile_verification");
		$email_verification = getOptionA('theme_enabled_email_verification');

		if($verification=="yes")
		{
			require_once 'mobile-verification.php';
		}
		if($email_verification==2)
		{
			require_once 'email-verification.php';
        //return $email_verification;
		}
	}
}
public function viewCustomerAddressDetails()
{
    //$number = preg_replace('/[^\d|\+]/', '+', $this->data['contact_no']);
	$number = $this->data['contact_no'];
	if(isset($number))
	{
		unset($_SESSION['pos_data']);
		require_once 'delivery_pos.php';
	}
}
public function viewCustomerSearchDetails()
{
	$merchant_id   = Yii::app()->functions->getMerchantID();

	if(!empty($this->data['contact_no']))
	{
		$getClientId   = Yii::app()->functions->checkclient($this->data['contact_no'],$merchant_id);

      //$Client_Pscd   = Yii::app()->functions->checkclient_passcode($this->data['contact_no']);

		if(is_array($getClientId))
		{
			$Merch_mobile = $getClientId[0]['contact_phone'];
			$Merch_status = $getClientId[0]['status'];

			$Merch_id_ary = json_decode($getClientId[0]['merchant_id'], true);

			if (in_array($merchant_id, $Merch_id_ary))
			{
				if($Merch_status=="pending")
				{
					$verification=Yii::app()->functions->getOptionAdmin("website_enabled_mobile_verification");
					$email_verification=getOptionA('theme_enabled_email_verification');

					if ($verification=="yes")
					{
						require_once 'mobile-verification.php';
					}
					else if ($email_verification==2)
					{
						require_once 'email-verification.php';
					}
					else
					{
						require_once 'verification_msg.php';
					}
				}
				else
				{
					require_once 'order_type_pos.php';
				}
			}
			else
			{
				require_once 'customer_passcode.php';

          // if($Merch_status=="pending")
          // {
          //   $verification=Yii::app()->functions->getOptionAdmin("website_enabled_mobile_verification");
          //   $email_verification=getOptionA('theme_enabled_email_verification');

          //   if($verification=="yes")
          //   {
          //     require_once 'mobile-verification.php';
          //   }
          //   else if($email_verification==2)
          //   {
          //     require_once 'email-verification.php';
          //   }
          //   else
          //   {
          //     require_once 'verification_msg.php';
          //   }
          // }
          // else
          // {
          //   require_once 'customer_passcode.php';
          // }
			}
		}
		else
		{
			require_once 'customer.php';
		}
	}
	else
	{
		?>
		<p class="alert alert-danger">
			<?php echo Yii::t("default","Sorry but we cannot find what you are looking for.")?>
		</p>
		<?php
	}
	die();
}
public function customerPassCode()
{
	$passcode = $this->data['passcode'];
	$no = preg_replace('/[^\d|\+]/', '+', $this->data['contact_no']);
	$this->msg = Yii::t("default", $no);
	$merchant_id = (array)Yii::app()->functions->getMerchantId();
	$stmt = "SELECT * FROM {{client}} WHERE passcode ='$passcode' and contact_phone='$no'"; if ($res = $this->rst($stmt)) {
		$command = Yii::app()->db->createCommand();
		foreach ($res as $val) {
			$this->data['id'] = $val['client_id'];
			$id = $val['merchant_id'];
			$decrypy_merchant_id = json_decode($id, true);
			$this->msg = Yii::t("default", $decrypy_merchant_id);
			$result = array();
			$result = array_merge($merchant_id, $decrypy_merchant_id);
			$params = array('merchant_id' => json_encode($result));
		}
		if (isset($this->data['id']) && is_numeric($this->data['id'])) {
			$res = $command->update('{{client}}', $params, 'client_id=:client_id', array(':client_id' => addslashes($this->data['id'])));
			if ($res) {
				$this->code = 1;
				$this->msg = Yii::t("default", 'Pass Code Match Succesfully. Now Press Enter');
			}
		}
	}
}
public function givediscount()
{
	$sub_total = $this->data['sub_total'];
	$discount = $this->data['discount'];
	if ($discount > $sub_total) {
		$this->msg = Yii::t("default", 'Discount Price Is Not Bigger Than Sub Total Price ');
	} else {
		$final_amount = $sub_total - $discount;
		if ($final_amount) {
			$this->code = 1;
			$this->msg = Yii::t("default");
		}
	}
}
public function stockEntryAdd()
{
	$merchant_user_id = Yii::app()->functions->getMerchantUserId();
	$json_object  = '';
	$json_object2 = '';
	$command = Yii::app()->db->createCommand();
	$data12 = array();
	$add_tax_json = array();

	if (isset($this->data['ingredients']))
	{
		foreach ($this->data['ingredients'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['ingredients'] = $val;
			}
		}
	}

	if (isset($this->data['units']))
	{
		foreach ($this->data['units'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['units'] = $val;
			}
		}
	}

	if (isset($this->data['unit_price']))
	{
		foreach ($this->data['unit_price'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['unit_price'] = $val;
			}
		}
	}

	if (isset($this->data['qty']))
	{
		foreach ($this->data['qty'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['qty'] = $val;
			}
		}
	}

	if (isset($this->data['expire_date']))
	{
		foreach ($this->data['expire_date'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['expire_date'] = $val;

			}
		}
	}

	if (isset($this->data['tax_master_name']))
	{
		foreach ($this->data['tax_master_name'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['tax_master_name'] = $val;
			}
		}
	}

	if (isset($this->data['amount']))
	{
		foreach ($this->data['amount'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['amount'] = $val;
			}
		}
	}

	if (isset($this->data['store_id']))
	{
		foreach ($this->data['store_id'] as $key => $val)
		{
			if (!empty($val))
			{
				$data12[$key]['store_id'] = $val;
			}
		}
	}

	if (isset($this->data['other_charges_name'])) {
		foreach ($this->data['other_charges_name'] as $key => $val) {
			if (!empty($val)) {
				$add_tax_json[$key]['other_charges_name'] = $val;
			}
		}
	}
	if (isset($this->data['add'])) {
		foreach ($this->data['add'] as $key => $val) {
			if (!empty($val)) {
				$add_tax_json[$key]['add'] = $val;
			}
		}
	}
	if (isset($this->data['percentage_flat'])) {
		foreach ($this->data['percentage_flat'] as $key => $val) {
			if (!empty($val)) {
				$add_tax_json[$key]['percentage_flat'] = $val;
			}
		}
	}
	if (isset($this->data['other_charges_amount'])) {
		foreach ($this->data['other_charges_amount'] as $key => $val) {
			if (!empty($val)) {
				$add_tax_json[$key]['other_charges_amount'] = $val;
			}
		}
	}
	if (isset($this->data['sub_total']))
	{
		foreach ($this->data['sub_total'] as $key => $val)
		{
			if (!empty($val))
			{
				$add_tax_json[$key]['sub_total'] = $val;
			}
		}
	}

    //---Start----Conversion formula----------------------------------------------------
	$DbExt=new DbExt;
	$merchant_id=Yii::app()->functions->getMerchantID();

	$data_ary_val=array();

	foreach ($data12 as $key_1 => $value_1)
	{
		$ingredients_val=$value_1['ingredients'];
		$units_val=$value_1['units'];
		$unit_price_val=$value_1['unit_price'];
		$qty_val=$value_1['qty'];
		$expire_date_val=$value_1['expire_date'];
		$tax_master_name_val=$value_1['tax_master_name'];
		$amount_val=$value_1['amount'];
		$store_id_val=$value_1['store_id'];

		$data_ary_val[$key_1]['ingredients']= $ingredients_val;
		$data_ary_val[$key_1]['units']= $units_val;
		$data_ary_val[$key_1]['unit_price']= $unit_price_val;
		$data_ary_val[$key_1]['qty']= $qty_val;
		$data_ary_val[$key_1]['expire_date']= $expire_date_val;
		$data_ary_val[$key_1]['tax_master_name']= $tax_master_name_val;
		$data_ary_val[$key_1]['amount']= $amount_val;
		$data_ary_val[$key_1]['store_id']= $store_id_val;

		$stmt = "SELECT * FROM  {{unit_master}} WHERE merchant_id='$merchant_id' and unit_master_id='$units_val'";

		if ($res=$DbExt->rst($stmt))
		{
			foreach ($res as $key_2 => $value_2)
			{	  
				$base_qty="";
				//Kilograms mass
				if($value_2['unit_shortcod']=='kg')
				{
					$base_qty=$qty_val;
				}
				else if($value_2['unit_shortcod']=='g')
				{
					$base_qty=$qty_val/1000;
				}
				else if($value_2['unit_shortcod']=='mg')
				{
					$base_qty=$qty_val/1000000;
				}
				else if($value_2['unit_shortcod']=='tsp (mass)')
				{
					$base_qty=$qty_val/202.8841362;
				}
				else if($value_2['unit_shortcod']=='tbsp (mass)')
				{
					$base_qty=$qty_val/67.6280454;
				}
				//End kilograms mass
				
				//Litre
				if($value_2['unit_shortcod']=='l')
				{
					$base_qty=$qty_val;
				}
				else if($value_2['unit_shortcod']=='ml')
				{
					$base_qty=$qty_val/1000;
				}
				else if($value_2['unit_shortcod']=='tsp (vol)')
				{
					$base_qty=$qty_val/202.8841362;
				}
				else if($value_2['unit_shortcod']=='tbsp (vol)')
				{
					$base_qty=$qty_val/67.6280454;
				}
				//End Litre

				//Countable
				if($value_2['unit_shortcod']=='dzn')
				{
					$base_qty=$qty_val*12;
				}
				else if($value_2['unit_shortcod']=='cnt')
				{
					$base_qty=$qty_val;
				}
				//End Countable

				$data_ary_val[$key_1]['base_qty']=$base_qty;
			}
		}
	}
    //---End----Conversion formula----------------------------------------------------
	if($this->data['other_charges_status']==1)
	{
		$params =
		array(
			'bill_date'           	  => addslashes($this->data['bill_date']),
			'bill_date_expire'        => addslashes($this->data['bill_date_expire']),
			'attach_file_path'        => $this->data['attach_file_path'],
			'tax_name'                => $this->data['tax_name'],
			'other_charges_status'    => $this->data['other_charges_status'],
			'other_charges_json'      => json_encode($add_tax_json),
			'vendor_id'               => addslashes($this->data['vendor_id']),
			'vendor_bill_no'          => addslashes($this->data['vendor_bill_no']),
			'item_json'               => json_encode($data_ary_val),
			'status'                  => "Pending",
			'date_created'            => date('c'),
			'ip_address'              => $_SERVER['REMOTE_ADDR'],
			'merchant_id'             => Yii::app()->functions->getMerchantID(),
			'userid'                  => Yii::app()->functions->getMerchantID(),
			'subtotal'                => $this->data['sub'],
			'total_other_charges'     => $this->data['total_other_charges'],
			'total_tax'               => $this->data['total_tax'],
			'total'                   => $this->data['total']
		);
	}
	else
	{
		$params =
		array(
			'bill_date'           	  => addslashes($this->data['bill_date']),
			'bill_date_expire'        => addslashes($this->data['bill_date_expire']),
			'attach_file_path'        => $this->data['attach_file_path'],
			'tax_name'                => $this->data['tax_name'],
			'other_charges_status'    => $this->data['other_charges_status'],
			'other_charges_json'      => "",
			'vendor_id'               => addslashes($this->data['vendor_id']),
			'vendor_bill_no'          => addslashes($this->data['vendor_bill_no']),
			'item_json'               => json_encode($data_ary_val),
			'status'                  => "Pending",
			'date_created'            => date('c'),
			'ip_address'              => $_SERVER['REMOTE_ADDR'],
			'merchant_id'             => Yii::app()->functions->getMerchantID(),
			'userid'                  => Yii::app()->functions->getMerchantID(),
			'subtotal'                => $this->data['sub'],
			'total_other_charges'     => $this->data['total_other_charges'],
			'total_tax'               => $this->data['total_tax'],
			'total'                   => $this->data['total']
		);
	}

	//print_r($params);
	//exit();
	if (isset($this->data['id']) && is_numeric($this->data['id']))
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['vendor_bill_no']);
		$Item_Name_Form_Lower = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Bill_entry($this->data['vendor_bill_no'], $this->data['id']);

		if ($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg = Yii::t("default", "Bill Entry already exists in records.");
		}
		else
		{
			unset($params['date_created']);

			$params['date_modified'] = date('c');
			$res = $command->update('{{stock_entry}}', $params, 'stock_entry_id=:stock_entry_id', array(':stock_entry_id' => addslashes($this->data['id'])));

			if ($res)
			{
				$this->code = 1;
				$this->msg = Yii::t("default", 'Stock Entry Has Been  updated.');
			} else $this->msg = Yii::t("default", "ERROR: cannot update");
		}
	}
	else
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['vendor_bill_no']);
		$Item_Name_Form_Lower = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Bill_entry($this->data['vendor_bill_no'], 0);

		if ($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg = Yii::t("default", "Bill Entry already exists in records.");
		}
		else
		{
			if ($res = $command->insert('{{stock_entry}}', $params))
			{
				$this->details = Yii::app()->db->getLastInsertID();
				$this->code = 1;
				$this->msg = Yii::t("default", 'Stock Entry Added.');
			} else $this->msg = Yii::t("default", 'ERROR. cannot insert data.');
		}
	}
}
  // public function stockEntryAdd()
  // {
  //   $merchant_user_id = Yii::app()->functions->getMerchantUserId();
  //   $json_object  = '';
  //   $json_object2 = '';
  //   $command = Yii::app()->db->createCommand();
  //   $data12 = array();
  //   $add_tax_json = array();

  //   //---Start---Stock Entry Part With JSON---------------------------------

  //   if (isset($this->data['ingredients']))
  //   {
  //     foreach ($this->data['ingredients'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $data12[$key]['ingredients'] = $val;
  //       }
  //     }
  //   }

  //   if (isset($this->data['units']))
  //   {
  //     foreach ($this->data['units'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $data12[$key]['units'] = $val;
  //       }
  //     }
  //   }

  //   if (isset($this->data['unit_price']))
  //   {
  //     foreach ($this->data['unit_price'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $data12[$key]['unit_price'] = $val;
  //       }
  //     }
  //   }

  //   if (isset($this->data['qty']))
  //   {
  //     foreach ($this->data['qty'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $data12[$key]['qty'] = $val;
  //       }
  //     }
  //   }

  //   if (isset($this->data['tax_master_name']))
  //   {
  //     foreach ($this->data['tax_master_name'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $data12[$key]['tax_master_name'] = $val;
  //       }
  //     }
  //   }

  //   if (isset($this->data['amount']))
  //   {
  //     foreach ($this->data['amount'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $data12[$key]['amount'] = $val;
  //       }
  //     }
  //   }

  //   if (isset($this->data['store_id']))
  //   {
  //     foreach ($this->data['store_id'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $data12[$key]['store_id'] = $val;
  //       }
  //     }
  //   }
  //   //---END---Stock Entry Part With JSON-----------------------------------

  //   //---Start---TAX Entry With JSON-----------------------------------------
  //   if (isset($this->data['other_charges_name']))
  //   {
  //     foreach ($this->data['other_charges_name'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $add_tax_json[$key]['other_charges_name'] = $val;
  //       }
  //     }
  //   }

  //   if (isset($this->data['add']))
  //   {
  //     foreach ($this->data['add'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $add_tax_json[$key]['add'] = $val;
  //       }
  //     }
  //   }
  //   if (isset($this->data['other_tax_amount']))
  //   {
  //     foreach ($this->data['other_tax_amount'] as $key => $val)
  //     {
  //       if (!empty($val)) {
  //         $add_tax_json[$key]['other_tax_amount'] = $val;
  //       }
  //     }
  //   }
  //   if (isset($this->data['sub_total']))
  //   {
  //     foreach ($this->data['sub_total'] as $key => $val)
  //     {
  //       if (!empty($val))
  //       {
  //         $add_tax_json[$key]['sub_total'] = $val;
  //       }
  //     }
  //   }
  //   //---End---TAX Entry With JSON-------------------------------------------


  //   //---Start----Conversion formula----------------------------------------------------
  //   $data_ary_val=array();

  //   foreach ($data12 as $key_1 => $value_1)
  //   {
  //     $ingredients_val=$value_1['ingredients'];
  //     $units_val=$value_1['units'];
  //     $unit_price_val=$value_1['unit_price'];
  //     $qty_val=$value_1['qty'];
  //     $tax_master_name_val=$value_1['tax_master_name'];
  //     $amount_val=$value_1['amount'];
  //     $store_id_val=$value_1['store_id'];

  //     $data_ary_val[$key_1]['ingredients']= $ingredients_val;
  //     $data_ary_val[$key_1]['units']= $units_val;
  //     $data_ary_val[$key_1]['unit_price']= $unit_price_val;
  //     $data_ary_val[$key_1]['qty']= $qty_val;
  //     $data_ary_val[$key_1]['tax_master_name']= $tax_master_name_val;
  //     $data_ary_val[$key_1]['amount']= $amount_val;
  //     $data_ary_val[$key_1]['store_id']= $store_id_val;

  //     $DbExt=new DbExt;

  //     $merchant_id=Yii::app()->functions->getMerchantID();

  //     $stmt = "SELECT * FROM  {{unit_master}} WHERE merchant_id='$merchant_id' and unit_master_id='$units_val'";

  //     if ($res=$DbExt->rst($stmt))
  //     {
  //       foreach ($res as $key_2 => $value_2)
  //       {
  //         $base_conversion=$value_2['base_conversion'];

  //         $base_qty="";
  //         $base_qty=$qty_val*$base_conversion;

  //         $data_ary_val[$key_1]['base_qty']=$base_qty;
  //       }
  //     }
  //   }
  //   //---End----Conversion formula----------------------------------------------------

  //   // print_r($data_ary_val);
  //   // die();

  //   //$ingredientData = array();

  //   //foreach ($data12 as $key => $value)
  //   foreach ($data_ary_val as $key => $value)
  //   {
  //     $basicUnit = strtolower(Yii::app()->functions->getBasicUnitName($value['units']));
  //     $itemUnit = strtolower(Yii::app()->functions->getItemUnitName($value['units']));
  //     $unitConvert = Yii::app()->functions->unitConvert();
  //     $getUnitItemValue = $unitConvert[$itemUnit];
  //     $unitValue = $getUnitItemValue['conversion'];

  //     if (isset($value['qty']))
  //     {
  //       $params_ingredients['total_qty'] = $unitValue * $value['qty'];
  //       $params_ingredients['date_modified'] = date('c');
  //       $params_ingredients['merchant_id'] = Yii::app()->functions->getMerchantID();
  //       $res = $command->update('{{ingredients}}', $params_ingredients, 'ingredients_id=:ingredients_id', array(':ingredients_id' => addslashes($value['ingredients'])));
  //     }
  //   }

  //   $params = array('bill_date'         => addslashes($this->data['bill_date']),
  //             'additional_json'         => json_encode($add_tax_json),
  //             'vendor_id'         => addslashes($this->data['vendor_id']),
  //             'vendor_bill_no'          => addslashes($this->data['vendor_bill_no']),
  //             // 'item_json'               => json_encode($data12),
  //             // 'actual_inward_item_json' => json_encode($data12),
  //             'item_json'               => json_encode($data_ary_val),
  //             'actual_inward_item_json' => json_encode($data_ary_val),
  //             'status'                  => addslashes($this->data['status']),
  //             'date_created'            => date('c'),
  //             'ip_address'              => $_SERVER['REMOTE_ADDR'],
  //             'merchant_id'             => Yii::app()->functions->getMerchantID(),
  //             'userid'                  => Yii::app()->functions->getMerchantID(),
  //             'subtotal'                => $this->data['sub'],
  //             'total'                   => $this->data['total']);

  //   return;

  //   if (isset($this->data['id']) && is_numeric($this->data['id']))
  //   {
  //     $Item_Name_Form = preg_replace('/\s*/', '', $this->data['vendor_bill_no']);
  //     $Item_Name_Form_Lower = strtolower($Item_Name_Form);
  //     $Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Bill_entry($this->data['vendor_bill_no'], $this->data['id']);

  //     if ($Item_Name_Form_Lower == $Item_Name_DB)
  //     {
  //       $this->code = 3;
  //       $this->msg = Yii::t("default", "Bill Entry already exists in records.");
  //     }
  //     else
  //     {
  //       unset($params['actual_inward_item_json']);
  //       unset($params['date_created']);

  //       $params['date_modified'] = date('c');
  //       $res = $command->update('{{stock_entry}}', $params, 'stock_entry_id=:stock_entry_id', array(':stock_entry_id' => addslashes($this->data['id'])));
  //       if ($res)
  //       {
  //         $this->code = 1;
  //         $this->msg = Yii::t("default", 'Stock Entry Has Been  updated.');
  //       } else $this->msg = Yii::t("default", "ERROR: cannot update");
  //     }
  //   }
  //   else
  //   {
  //     $Item_Name_Form = preg_replace('/\s*/', '', $this->data['vendor_bill_no']);
  //     $Item_Name_Form_Lower = strtolower($Item_Name_Form);
  //     $Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Bill_entry($this->data['vendor_bill_no'], 0);

  //     if ($Item_Name_Form_Lower == $Item_Name_DB)
  //     {
  //       $this->code = 3;
  //       $this->msg = Yii::t("default", "Bill Entry already exists in records.");
  //     }
  //     else
  //     {
  //       if ($res = $command->insert('{{stock_entry}}', $params))
  //       {
  //         $this->details = Yii::app()->db->getLastInsertID();
  //         $this->code = 1;
  //         $this->msg = Yii::t("default", 'Stock Entry Added.');
  //       } else $this->msg = Yii::t("default", 'ERROR. cannot insert data.');
  //     }
  //   }
  // }
public function wastageAdd()
{
	$command = Yii::app()->db->createCommand();

	$wastage_json = [];
	$wastage_ingredients=array();
	if (isset($this->data['wastage_ingredients']))
	{
		foreach ($this->data['wastage_ingredients'] as $key => $val)
		{
			if (!empty($val))
			{
				$wastage_json[$key]['ingredients_id'] = $val;
				array_push($wastage_ingredients,$val);
			}
		}
	}

	if (isset($this->data['wastage_units']))
	{
		foreach ($this->data['wastage_units'] as $key => $val)
		{
			if (!empty($val))
			{
				$wastage_json[$key]['ingredients_unit'] = $val;
			}
		}
	}

	if (isset($this->data['wastage_qty']))
	{
		foreach ($this->data['wastage_qty'] as $key => $val)
		{
			if (!empty($val))
			{
				$wastage_json[$key]['wastage_qty'] = $val;
			}
		}
	}

	if (isset($this->data['wastage_kitchen']))
	{
		foreach ($this->data['wastage_kitchen'] as $key => $val)
		{
			if (!empty($val))
			{
				$wastage_json[$key]['kitchen_id'] = $val;
			}
		}
	}

	if (isset($this->data['wastage_chef']))
	{
		foreach ($this->data['wastage_chef'] as $key => $val)
		{
			if (!empty($val))
			{
				$wastage_json[$key]['chef_id'] = $val;
			}
		}
	}

	if (isset($this->data['wastage_note']))
	{
		foreach ($this->data['wastage_note'] as $key => $val)
		{
			if (!empty($val))
			{
				$wastage_json[$key]['wastage_note'] = $val;
			}
		}
	}
	//print_r($wastage_json);
	//exit();
	if (is_array($wastage_json) && count($wastage_json) >= 1) {  		
		$params =
		array(
			'wastage_date' => addslashes($this->data['wastage_date']),
			'wastage_json' => json_encode($wastage_json),
			'date_created' => date('c'),
			'ip_address'   => $_SERVER['REMOTE_ADDR'],
			'merchant_id'  => Yii::app()->functions->getMerchantID(),
			'user_id'       => Yii::app()->functions->getMerchantID()
		); 
	}
	else 
	{ 
		$params =
		array(
			'wastage_date' => addslashes($this->data['wastage_date']),
			'date_created' => date('c'),
			'ip_address'   => $_SERVER['REMOTE_ADDR'],
			'merchant_id'  => Yii::app()->functions->getMerchantID(),
			'user_id'       => Yii::app()->functions->getMerchantID()
		);
	}

	if (isset($this->data['id']) && is_numeric($this->data['id']))
	{
		unset($params['date_created']);
		$duplicate_wastage = array_diff_assoc($wastage_ingredients, array_unique($wastage_ingredients));

		if (is_array($duplicate_wastage) && count($duplicate_wastage) >= 1) 
		{
			$this->code = 3;
			$this->msg = Yii::t("default", "Wastage Ingredients already exists in records.");
		}
		else 
		{
			$params['date_modified'] = date('c');
			$res = $command->update('{{wastage}}', $params, 'id=:id', array(':id' => addslashes($this->data['id'])));

			if ($res)
			{
				$this->code = 1;
				$this->msg = Yii::t("default", 'Wastage Has Been Updated.');
			} else $this->msg = Yii::t("default", "ERROR: cannot update");
		}
	}
	else
	{
		$duplicate_wastage = array_diff_assoc($wastage_ingredients, array_unique($wastage_ingredients));

		if (is_array($duplicate_wastage) && count($duplicate_wastage) >= 1) 
		{
			$this->code = 3;
			$this->msg = Yii::t("default", "Wastage Ingredients already exists in records.");
		}
		else 
		{
			if ($res = $command->insert('{{wastage}}', $params))
			{
				$this->details = Yii::app()->db->getLastInsertID();
				$this->code = 1;
				$this->msg = Yii::t("default", 'Wastage Added.');
			} else $this->msg = Yii::t("default", 'ERROR. cannot insert data.');
		}
	}
}

public function  cookingReceipeeAdd()
{
	$uniq_stat=count($this->data['ingredients']) > count(array_unique($this->data['ingredients']));

	if($uniq_stat==true)
	{
		$this->msg=Yii::t("default","Duplicate Ingrediants Selection");
		return;
	}

	$merchant_user_id=Yii::app()->functions->getMerchantUserId();
	$json_object='';
	$json_object2='';
	$command =Yii::app()->db->createCommand();
	$data12=array();
	$add_tax_json=array();

	if (isset($this->data['ingredients']))
	{
		foreach ($this->data['ingredients'] as $key=>$val)
		{
			if(!empty($val))
			{
				$data12[$key]['ingredients']=$val;
			}
			else
			{
				$this->msg=Yii::t("default","Ingredients Is Not Null");
				return;
			}
		}
	}

	if (isset($this->data['units']))
	{
		foreach ($this->data['units'] as $key=>$val)
		{
			if(!empty($val))
			{
				$data12[$key]['units']=$val;
			}
		}
	}

	if (isset($this->data['qty']))
	{
		foreach ($this->data['qty'] as $key=>$val)
		{
			if (!empty($val))
			{
				$data12[$key]['qty']=$val;
			}
		}
	}
	if (isset($this->data['nutri_cal']))
	{
		foreach ($this->data['nutri_cal'] as $key=>$val)
		{
			if (!empty($val))
			{
				$data12[$key]['nutri_cal']=$val;
			}
		}
	}

	if (isset($this->data['require_val']))
	{
		foreach ($this->data['require_val'] as $key=>$val)
		{
			if(!empty($val))
			{
				$data12[$key]['required']=$val;
			}
			else
			{
				$this->msg=Yii::t("default","Required Is Not Null");
				return;
			}
		}
	}

    //---Start----Conversion formula----------------------------------------------------
	$data_ary_val=array();

	foreach ($data12 as $key_1 => $value_1)
	{
		$ingredients_val=$value_1['ingredients'];
		$units_val=$value_1['units'];
		$qty_val=$value_1['qty'];
		$required_val=$value_1['required'];
		$nutri_cal_val=$value_1['nutri_cal'];

		$data_ary_val[$key_1]['ingredients']= $ingredients_val;
		$data_ary_val[$key_1]['units']= $units_val;
		$data_ary_val[$key_1]['qty']= $qty_val;
		$data_ary_val[$key_1]['required']= $required_val;
		$data_ary_val[$key_1]['nutri_cal']= $nutri_cal_val;

		$DbExt=new DbExt;
		$merchant_id=Yii::app()->functions->getMerchantID();
		$stmt = "SELECT * FROM  {{unit_master}} WHERE merchant_id='$merchant_id' and unit_master_id='$units_val'";

		if ($res=$DbExt->rst($stmt))
		{
			foreach ($res as $key_2 => $value_2)
			{
				$base_conversion=$value_2['base_conversion'];

				$base_qty="";
				$base_qty=$qty_val*$base_conversion;

				$data_ary_val[$key_1]['base_qty']=$base_qty;
			}
		}
	}
    //---End----Conversion formula----------------------------------------------------

	$params=array('receipee_name'   =>$this->data['recipee_name'],
                  //'ingridents_json' =>json_encode($data12),
		'ingridents_json'   =>json_encode($data_ary_val),
  		//'preparing_time'    =>$this->data['timepicker'],
		'preparing_time'    =>	$this->data['recipe_prepare_time'],
		'unit_category_id' 	=> 	$this->data['unit_category'],
		'unit_master_id' 		=> 	$this->data['unit_name'],
		'net_content_type' 	=> 	$this->data['net_content_type'],
		'total_calories' 		=> 	isset($this->data['total_calories'])?$this->data['total_calories']:'',
		'date'           		=> 	date('c'),
		'merchant_id'    	  => 	Yii::app()->functions->getMerchantID());

	if (isset($this->data['id']) && is_numeric($this->data['id']))
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['recipee_name']);
		$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Recipee_Name($this->data['recipee_name'],$this->data['id']);

		if($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Recipee Name already exists in records.");
		}
		else
		{
			unset($params['date']);
			$res = $command->update('{{cooking_rec}}' ,
				$params,'id=:id' , array(':id'=> addslashes($this->data['id']) ));

			/*if ($res)
			{*/
				$this->code=1;
				$this->msg=Yii::t("default",'Cooking Receipee Has Been  updated.');
			/*}
			else
			{
				$this->msg=Yii::t("default","ERROR: cannot update");
			}*/
		}
	}
	else
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['recipee_name']);
		$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Recipee_Name($this->data['recipee_name'],0);

		if($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Recipee Name already exists in records.");
		}
		else
		{
			if ($res=$command->insert('{{cooking_rec}}',$params))
			{
				$this->details=Yii::app()->db->getLastInsertID();
				$this->code=1;
				$this->msg=Yii::t("default",'Cooking Receipee Added.');
			}
			else
			{
				$this->msg=Yii::t("default",'ERROR. cannot insert data.');
			}
		}
	}
}
public function AddCheflist()
{
	$params = array(
		'chef_name' => addslashes($this->data['chef_name']),
		'chef_email' => addslashes($this->data['chef_email']),
		'password' => addslashes(md5($this->data['password'])),
		'chef_phone' => addslashes($this->data['chef_phone']),
		'chef_address' => addslashes($this->data['chef_address']),
		'date_created' => date('c'),
		'ip_address' => $_SERVER['REMOTE_ADDR'],
		'merchant_id' => Yii::app()->functions->getMerchantID()
	);
	$command = Yii::app()->db->createCommand();
	if (isset($this->data['id']) && is_numeric($this->data['id'])) {
		unset($params['date_created']);
		$params['date_modified'] = date('c');
		$res = $command->update('{{chef}}', $params, 'chef_id=:chef_id', array(':chef_id' => addslashes($this->data['id'])));
		if ($res) {
			$this->code = 1;
			$this->msg = Yii::t("default", 'Chef has been updated.');
		} else {
			$this->msg = Yii::t("default", "ERROR: cannot update");
		}
	} else {
		if ($res = $command->insert('{{chef}}', $params)) {
			$this->details = Yii::app()->db->getLastInsertID();
			$this->code = 1;
			$this->msg = Yii::t("default", 'Chef Has Been Added  added.');
		} else {
			$this->msg = Yii::t("default", 'ERROR. cannot insert data.');
		}
	}
}
public function AddWaiter()
{
	$params =
	array('waiter_name' => addslashes($this->data['waiter_name']),
		'waiter_email' => addslashes($this->data['waiter_email']),
		'waiter_phone' => addslashes($this->data['waiter_phone']),
		'password' => addslashes(md5($this->data['password'])),
		'waiter_address' => addslashes($this->data['waiter_address']),
		'date_created' => date('c'), 'ip_address' => $_SERVER['REMOTE_ADDR'],
		'merchant_id' => Yii::app()->functions->getMerchantID());

	$command = Yii::app()->db->createCommand();

	if (isset($this->data['id']) && is_numeric($this->data['id']))
	{
		unset($params['date_created']);

		$res = $command->update('{{waiter}}', $params, 'waiter_id=:waiter_id', array(':waiter_id' => addslashes($this->data['id'])));

		if ($res)
		{
			$this->code = 1;
			$this->msg = Yii::t("default", 'waiter has been updated.');
		}
		else
		{
			$this->msg = Yii::t("default", "ERROR: cannot update");
		}
	}
	else
	{
		if ($res = $command->insert('{{waiter}}', $params))
		{
			$this->details = Yii::app()->db->getLastInsertID();
			$this->code = 1;
			$this->msg = Yii::t("default", 'Waiter Has Been Added  added.');
		}
		else
		{
			$this->msg = Yii::t("default", 'ERROR. cannot insert data.');
		}
	}
}
public function  paymentTermMasterAdd()
{
	$merchant_user_id=Yii::app()->functions->getMerchantUserId();
	$params=array('terms_name'=>addslashes($this->data['terms_name']),
		'terms_desc'=>addslashes($this->data['terms_desc']),
		'terms_type'=>addslashes($this->data['terms_type']),
		'terms_duration'=>addslashes($this->data['terms_duration']),
		'status'=>addslashes($this->data['status']),
		'date_created'=>date('c'),
		'ip_address'=>$_SERVER['REMOTE_ADDR'],
		'merchant_id'=>Yii::app()->functions->getMerchantID(),
		'userid'=>$merchant_user_id);

	$command = Yii::app()->db->createCommand();
	if (isset($this->data['id']) && is_numeric($this->data['id']))
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['terms_name']);
		$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Terms_Name($this->data['terms_name'],$this->data['id']);

		if($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Additional Terms Name already exists in records.");
		}
		else
		{
			unset($params['date_created']);
			$params['date_modified']=date('c');
			$res = $command->update('{{payment_terms_master}}' , $params ,
				'terms_id=:terms_id' , array(':terms_id'=> addslashes($this->data['id']) ));

			if ($res)
			{
				$this->code=1;
				$this->msg=Yii::t("default",'Payment Terms Master updated.');
			}
			else
				$this->msg=Yii::t("default","ERROR: cannot update");
		}
	}
	else
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['terms_name']);
		$Item_Name_Form_Lower   = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Terms_Name($this->data['terms_name'],0);

		if($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg=Yii::t("default","Additional Terms Name already exists in records.");
		}
		else
		{
			if ($res=$command->insert('{{payment_terms_master}}',$params))
			{
				$this->details=Yii::app()->db->getLastInsertID();
				$this->code=1;
				$this->msg=Yii::t("default",'Payment Terms Master  added.');
			}
			else
				$this->msg=Yii::t("default",'ERROR. cannot insert data.');
		}
	}
}
  /*public function FloorItemTable()
  {
    if(empty($this->data['floor_id'])){
      $this->msg = $this->data['floor_id'] ;
      return;
    }
    if(count(array_unique($this->data['table_name']))<count($this->data['table_name'])){
      $this->msg = Yii::t("default", 'Duplicate Table Name Found');
      return;
    }

    $merchant_id = Yii::app()->functions->getMerchantID();
    $this->msg = Yii::t("default", $merchant_id);
    $json_object = '';
    $id = $this->data['id'];
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM  {{floordata}} WHERE merchant_id='$merchant_id' and id='$id' LIMIT 0,1";

    if (isset($this->data['table_id'])) {
      foreach ($this->data['table_id'] as $key => $val) {
        if (!empty($val)) {
          $json_object[$key]['table_id'] = $val;
        }
      }
    }
    if (isset($this->data['table_name'])) {
      foreach ($this->data['table_name'] as $key => $val) {
        if (!empty($val)) {
          $json_object[$key]['table_name'] = $val;
        }
      }
    }
    if (isset($this->data['table_seat'])) {
      foreach ($this->data['table_seat'] as $key => $val) {
        if (!empty($val)) {
          $json_object[$key]['table_seat'] = $val;
          $json_object[$key]['waiter_id'] = 0;
        }
      }
    }
    $params = array(
      'merchant_id' => $merchant_id,
      'floor_category_id' => $this->data['floor_id'],
      'floor_json_details' => json_encode($json_object),
      'date_created' => date('c'),
      'ip_address' => $_SERVER['REMOTE_ADDR']);

    $command = Yii::app()->db->createCommand();
    if ($rev1 = $DbExt->rst($stmt)) {
      unset($params['date_created']);
      $params['date_modified'] = date('c');
      $res = $command->update('{{floordata}}', $params, 'id=:item_id', array(':item_id' => addslashes($this->data['id'])));
      if ($res) {
        $this->code = 1;
        $this->msg = Yii::t("default", 'Floor Table Data updated.');
      } else {
        $this->msg = Yii::t("default", "ERROR: cannot update");
      }
    } else {
      if ($res = $command->insert('{{floordata}}', $params)) {
        $this->code = 1;
        $this->msg = Yii::t("default", 'Floor Table Data added.');
      } else {
        $this->msg = Yii::t("default", 'ERROR. cannot insert data.');
      }
    }
}*/
public function FloorItemTable()
{
	if(empty($this->data['floor_id'])){
		$this->msg = $this->data['floor_id'] ;
		return;
	}
	if(count(array_unique($this->data['table_name']))<count($this->data['table_name'])){
		$this->msg = Yii::t("default", 'Duplicate Table Name Found');
		return;
	}

	$merchant_id = Yii::app()->functions->getMerchantID();
	$this->msg = Yii::t("default", $merchant_id);
	$json_object = '';
	$id = $this->data['id'];
	$DbExt = new DbExt;
	$stmt = "SELECT * FROM  {{floordata}} WHERE merchant_id='$merchant_id' and id='$id' LIMIT 0,1";

	if (isset($this->data['table_id'])) {
		foreach ($this->data['table_id'] as $key => $val) {
			if (!empty($val)) {
				$json_object[$key]['table_id'] = $val;
			}
		}
	}
	if (isset($this->data['table_name'])) {
		foreach ($this->data['table_name'] as $key => $val) {
			if (!empty($val)) {
				$json_object[$key]['table_name'] = $val;
			}
		}
	}
	if (isset($this->data['table_seat'])) {
		foreach ($this->data['table_seat'] as $key => $val) {
			if (!empty($val)) {
				$json_object[$key]['table_seat'] = $val;
          //$json_object[$key]['waiter_id'] = 0;
			}
		}
	}

	if (isset($this->data['waiter_id'])) {
		foreach ($this->data['waiter_id'] as $key => $val) {
			if (!empty($val)) {
				$json_object[$key]['waiter_id'] = $val;
			}
		}
	}
	$params = array(
		'merchant_id' => $merchant_id,
		'floor_category_id' => $this->data['floor_id'],
		'floor_json_details' => json_encode($json_object),
		'date_created' => date('c'),
		'ip_address' => $_SERVER['REMOTE_ADDR']);

	$command = Yii::app()->db->createCommand();
	if ($rev1 = $DbExt->rst($stmt)) {
		unset($params['date_created']);
		$params['date_modified'] = date('c');
		$res = $command->update('{{floordata}}', $params, 'id=:item_id', array(':item_id' => addslashes($this->data['id'])));
		if ($res) {
			$this->code = 1;
			$this->msg = Yii::t("default", 'Floor Table Data updated.');
		} else {
			$this->msg = Yii::t("default", "ERROR: cannot update");
		}
	} else {
		if ($res = $command->insert('{{floordata}}', $params)) {
			$this->code = 1;
			$this->msg = Yii::t("default", 'Floor Table Data added.');
		} else {
			$this->msg = Yii::t("default", 'ERROR. cannot insert data.');
		}
	}
}
public function storeManagnmentList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{store_mgmt}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "'ORDER BY sequence ";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {

			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/id/$val[store_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[store_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			if ($val['store_description'] != "") {
				$description = "<p><a href=\"javascript:void(0)\" style=\"z-index: 0;color:#ffffff\" data-toggle=\"tooltip\" class=\"mytooltip label label-primary\" ><i class=\"fa fa-info-circle\"></i><span class=\"tooltip-content3\" style=\"word-wrap:break-word;white-space: normal;\">" . $val['store_description'] . "</span></a></p>";
			} else {
				$description = '-';
			}
			$feed_data['aaData'][] = array(
				stripslashes($val['store_name']), $date, "<div>" . Yii::t("default", $val['status']) . "</div>", $option, $description,);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function addTag(){
	$merchant_id = Yii::app()->functions->getMerchantID();
	$p   = new CHtmlPurifier();
	$Validator=new Validator;
	$req = array('tag_name'=>Yii::t("default","Tag Name is required"));
	$Validator->required($req,$this->data);
	if($Validator->validate()){
		$params=array(
			'merchant_id'   => $merchant_id,
			'tag_name'      => $p->purify($this->data['tag_name']),
			'status'        => $p->purify($this->data['status']),
			'tag_note'      => $p->purify($this->data['tag_note']),
			'date_created'  => FunctionsV3::dateNow(),
			'date_modified' => FunctionsV3::dateNow(),
			'ip_address'    => $_SERVER['REMOTE_ADDR']
		);

		if(empty($this->data['tag_id'])){
			$tag_name     = preg_replace('/\s*/', '', $this->data['tag_name']);
			$tag_name_lwr = strtolower($tag_name);
			$tag_name_db  = Yii::app()->functions->duplicateTagName($this->data['tag_name'],$merchant_id);

			if($tag_name_lwr == $tag_name_db){
				$this->code = 3;
				$this->msg  =Yii::t("default","Tag Name already exists in records.");
				return;
			}

			if($this->insertData("{{tag}}",$params)){
				$this->details = Yii::app()->db->getLastInsertID();
				$this->code    = 1;
				$this->msg     = Yii::t("default","Successful");
			}
			else{
				$this->msg=Yii::t("default","ERROR: Sumething wronng");
			}
		}
		else{
			unset($params['date_created']);
			$params['date_modified']=FunctionsV3::dateNow();
			$res = $this->updateData('{{tag}}' , $params ,'tag_id',$this->data['id']);
			if($res){
				$this->code=1;
				$this->msg =Yii::t("default",'Tag Name updated.');
			}
			else{
				$this->msg=Yii::t("default","ERROR: cannot update");
			}
		}
	}
	else {
		$this->msg=$Validator->getErrorAsHTML();
	}
}
public function TagList() {
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{tag}} WHERE merchant_id='".$mtid. "' ORDER BY sequence";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {
			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/id/$val[tag_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[tag_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date =FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			$feed_data['aaData'][] = array(
				stripslashes(
					$val['tag_name']),
				$val['tag_note'],
				$val['status'],
				$date,
				$option);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function sortTag(){
	$DbExt=new DbExt;
	if ( isset($this->data['table']) && isset($this->data['sort_field'])){
		if (!empty($this->data['table']) && is_array($this->data['sort_field'])){
			$tbl=$this->data['table'];
			if (is_array($this->data['sort_field']) && count($this->data['sort_field'])>=1){
				$x=1;
				foreach ($this->data['sort_field'] as $item_id) {
					$params=array('sequence'=>$x );
					$DbExt->updateData("{{{$tbl}}}",$params,$this->data['whereid'],$item_id);
					$x++;
				}
				$this->code=1;
				$this->msg=Yii::t("default","Sort saved.");
			} else $this->msg=Yii::t("default","Missing parameters");
		} else $this->msg=Yii::t("default","Missing parameters");
	} else $this->msg=Yii::t("default","Missing parameters");
}
public function ChefList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{chef}}  WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "'ORDER BY chef_id DESC";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {

			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/Do/Add/?id=$val[chef_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[chef_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date =FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			$url_login = baseUrl() . "/merchant/ChefAutoLogin/id/" . $val['chef_id'] . "/token/" . $val['password'];
			$link_login = '<a target="_blank"  href="' . $url_login . '"><div class="badge badge-primary">' . t("AutoLogin") . '</div></a>';
			$aa_access = Yii::app()->functions->AAccess();
			if (!in_array('autologin', (array)$aa_access)) {
				$link_login = '';
			}
			$feed_data['aaData'][] = array(
				stripslashes($val['chef_name']), $val['chef_email'], $val['chef_phone'], $val['chef_address'], $date, $link_login . $option);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function WaiterList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "
	SELECT * FROM
	{{waiter}}
	WHERE
	merchant_id='" . Yii::app()->functions->getMerchantID() . "'
	ORDER BY waiter_id DESC
	";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {
			$option
			/**/ = "<div class=\"text-nowrap\">
			<a href=\"$slug/Do/Add/?id=$val[waiter_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" title=\"Delete\" class=\"row_del badge badge-danger\" rev=\"$val[waiter_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			$url_login = baseUrl() . "/merchant/WaiterAutoLogin/id/" . $val['waiter_id'] . "/token/" . $val['password'];
			$link_login = '<a target="_blank"  href="' . $url_login . '"><div class="badge badge-primary">' . t("AutoLogin") . '</div></a>';
			$aa_access = Yii::app()->functions->AAccess();
			if (!in_array('autologin', (array)$aa_access)) {
				$link_login = '';
			}
			$feed_data['aaData'][] = array(
				stripslashes($val['waiter_name']), $val['waiter_email'], $val['waiter_phone'], $val['waiter_address'], $date, $link_login . $option);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function vendorMasterList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{vendor_master}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "' ORDER BY sequence ";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {
			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/id/$val[vendor_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[vendor_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			$feed_data['aaData'][] = array(stripslashes($val['vendor_fname']), $val['vendor_company'], $date, "<div>" . Yii::t("default", $val['status']) . "</div>", $option);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function unitAddMaster()
{
	$merchant_user_id = Yii::app()->functions->getMerchantUserId();
	$params =
	array('unit_name' => addslashes($this->data['unit_name']),
		'unit_shortcod' => addslashes($this->data['unit_shortcod']),
		'unit_master_desc' => addslashes($this->data['unit_desc']),
		'unit_category_id' => addslashes($this->data['unit_category']),
		'userid' => 0, 'status' => addslashes($this->data['status']),
		'date_created' => date('c'),
		'ip_address' => $_SERVER['REMOTE_ADDR'],
		'merchant_id' => Yii::app()->functions->getMerchantID());
	$command = Yii::app()->db->createCommand();

	if (isset($this->data['id']) && is_numeric($this->data['id']))
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['unit_name']);
		$Item_Name_Form_Lower = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Unit_Name($this->data['unit_name'], $this->data['id'],$this->data['unit_category']);

		if ($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg = Yii::t("default", "Unit Name already exists in records.");
		}
		else
		{
			unset($params['date_created']);
			$params['date_modified'] = date('c');
			$res = $command->update('{{unit_master}}', $params, 'unit_master_id=:unit_master_id', array(':unit_master_id' => addslashes($this->data['id'])));

			if ($res)
			{
				$this->code = 1;
				$this->msg = Yii::t("default", 'Unit Master updated.');
			}
			else
			{
				$this->msg = Yii::t("default", "ERROR: cannot update");
			}
		}
	}
	else
	{
		$Item_Name_Form = preg_replace('/\s*/', '', $this->data['unit_name']);
		$Item_Name_Form_Lower = strtolower($Item_Name_Form);
		$Item_Name_DB = Yii::app()->functions->Check_For_Duplicate_Unit_Name($this->data['unit_name'], $this->data['id'],$this->data['unit_category']);


		if ($Item_Name_Form_Lower == $Item_Name_DB)
		{
			$this->code = 3;
			$this->msg = Yii::t("default", "Unit Name already exists in records.");
		}
		else
		{
			if ($res = $command->insert('{{unit_master}}', $params))
			{
				$this->details = Yii::app()->db->getLastInsertID();
				$this->code = 1;
				$this->msg = Yii::t("default", 'Unit  Master added.');
			}
			else
			{
				$this->msg = Yii::t("default", 'ERROR. cannot insert data.');
			}
		}
	}
}
public function staffManagnmentList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{staff_mgmt}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "' ORDER BY sequence  ";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {

			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/id/$val[staff_mgmt_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[staff_mgmt_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			$staffCategoryName = Yii::app()->functions->getstaffCategoryName($val['staff_cat_id']);
			if($staffCategoryName=="Chef")
			{
				$url_login = baseUrl() . "/merchant/StaffChefAutoLogin/id/" . $val['staff_mgmt_id'] . "/token/" . $val['staff_password'];
				$link_login = '<div style="margin-bottom:2px;"><a target="_blank"  href="' . $url_login . '"><div class="badge badge-primary">' . t("AutoLogin") . '</div></a></div>';
			}
			else if($staffCategoryName=="Waiter")
			{
				$url_login = baseUrl() . "/merchant/StaffWaiterAutoLogin/id/" . $val['staff_mgmt_id'] . "/token/" . $val['staff_password'];
				$link_login = '<div style="margin-bottom:2px;"><a target="_blank"  href="' . $url_login . '"><div class="badge badge-primary">' . t("AutoLogin") . '</div></a></div>';
			}
			else
			{
				$url_login="";
				$link_login="";
			}
			$aa_access = Yii::app()->functions->AAccess();
			if (!in_array('autologin', (array)$aa_access)) {
				$link_login = '';
			}
			$feed_data['aaData'][] = array(
				/* $val['staff_mgmt_id'],*/
				stripslashes($val['staff_first_name'] . "&nbsp;&nbsp;" . $val['staff_last_name']),
				$staffCategoryName,
				$val['staff_contact_phone'],
				$val['staff_city'],
				$date,
				"<div>" . Yii::t("default",
					$val['status']) . "</div>",
				$link_login.$option);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function AllOrdersMerchantList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT o.*,concat(c.first_name,' ',c.last_name) as client_name FROM {{order}} as o,{{client}} as c where o.client_id=c.client_id and o.merchant_id='" . Yii::app()->functions->getMerchantID() . "' order by o.order_id desc;";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();

	if (is_array($rows) && count($rows) >= 1)
	{
		foreach ($rows as $val)
		{
			$Food_Items = Yii::app()->functions->getFoodItemsByName($val['order_id']);

			$option ="<div class=\"text-nowrap\"> <a href=\"$slug/id/$val[order_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a> <a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[order_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a> </div>";

			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);

			$description = "<p> <a href=\"javascript:void(0)\" style=\"z-index: 0;color:#ffffff\" data-toggle=\"tooltip\" class=\"mytooltip label label-primary\" ><i class=\"fa fa-info-circle\"></i><span class=\"tooltip-content3\" style=\"word-wrap:break-word;white-space: normal;\">" . $val['staff_cat_desc'] . "</span></a></p>";

			$feed_data['aaData'][] = array($val['order_id'], stripslashes($val['client_name']), $Food_Items[0], $val['sub_total'], $val['trans_type'], $val['payment_type'], $val['request_from'], "<div>" . Yii::t("default", $val['status']) . "</div>", $date, $option);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function staffCategoryList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{staff_category}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "'ORDER BY  sequence ";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {
			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/id/$val[staff_cat_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[staff_cat_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			$description = "<p> <a href=\"javascript:void(0)\" style=\"z-index: 0;color:#ffffff\" data-toggle=\"tooltip\" class=\"mytooltip label label-primary\" ><i class=\"fa fa-info-circle\"></i><span class=\"tooltip-content3\" style=\"word-wrap:break-word;white-space: normal;\">" . $val['staff_cat_desc'] . "</span></a></p>";
			$feed_data['aaData'][] = array(stripslashes($val['staff_cat_name']), $date, "<div>" . Yii::t("default", $val['status']) . "</div>", $option, $description);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function TaxMasterList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{tax_master}} WHERE merchant_id='".Yii::app()->functions->getMerchantID() ."'ORDER BY tax_master_id DESC ";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {
			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/id/$val[tax_master_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[tax_master_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
			</div>";
			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);
			$description = "<p><a href=\"javascript:void(0)\" style=\"z-index: 0;color:#ffffff\" data-toggle=\"tooltip\" class=\"mytooltip label label-primary\" ><i class=\"fa fa-info-circle\"></i><span class=\"tooltip-content3\" style=\"word-wrap:break-word;white-space: normal;\">" . $val['description'] . "</span></a></p>";
			$tax_type;
			if ($val['tax_master_type'] == "Percentage") {
				$tax_type = "Percentage";
			} else {
				$tax_type = "Flatt";
			}
			$feed_data['aaData'][] = array(
				stripslashes($val['tax_master_name']),
				$tax_type,
				($tax_type=="Percentage")?$val['amount'].'%':$val['amount'],
				$date,
				"<div>" . Yii::t("default", $val['status']) . "</div>",
				$option,
				$description);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}
public function OtherChargesList()
{
	$mtid = Yii::app()->functions->getMerchantID();
	$slug = $this->data['slug'];
	$stmt = "SELECT * FROM {{other_charges}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "'ORDER BY other_charges_id DESC ";
	$connection = Yii::app()->db;
	$rows = $connection->createCommand($stmt)->queryAll();
	if (is_array($rows) && count($rows) >= 1) {
		foreach ($rows as $val) {
			$option = "<div class=\"text-nowrap\">
			<a href=\"$slug/id/$val[other_charges_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" >
			<i class=\"fa fa-edit\"></i>
			</a>
			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[other_charges_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  >
			<i class=\"fa fa-trash-o\"></i>
			</a>
			</div>";
			$date = FormatDateTime($val['date_created']);
			$date = Yii::app()->functions->translateDate($date);

			$feed_data['aaData'][] = array(stripslashes($val['other_charges_name']),
				$date,
				"<div>" . Yii::t("default",
					$val['status']) . "</div>",
				$option,
                //$description,
			);
		}
		$this->otableOutput($feed_data);
	}
	$this->otableNodata();
}

  /*public function WastageList()
  {
  	$mtid = Yii::app()->functions->getMerchantID();
  	$slug = $this->data['slug'];
  	$stmt = "SELECT * FROM {{wastage}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "'ORDER BY id DESC ";
  	$connection = Yii::app()->db;
  	$rows = $connection->createCommand($stmt)->queryAll();
  	if (is_array($rows) && count($rows) >= 1) {
  		foreach ($rows as $val) {
  			$option = "<div class=\"text-nowrap\">
  			<a href=\"$slug/id/$val[id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" >
  			<i class=\"fa fa-edit\"></i>
  			</a>
  			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  >
  			<i class=\"fa fa-trash-o\"></i>
  			</a>
  			</div>";
  			$date = FormatDateTime($val['date_created']);
  			$date = Yii::app()->functions->translateDate($date);
  			$wastage_json_data = '';
  			if (is_array(json_decode($val['wastage_json'])) && count(json_decode($val['wastage_json']) >= 1)) {
  				foreach (json_decode($val['wastage_json']) as $key => $value) {
  					$wastage_json_data[$key]['ingredients_id']   = $value->ingredients_id;
  					$wastage_json_data[$key]['ingredients_unit'] = $value->ingredients_unit;
  					$wastage_json_data[$key]['wastage_qty'] = $value->wastage_qty;
  					$wastage_json_data[$key]['kitchen_id'] = $value->kitchen_id;
  					$wastage_json_data[$key]['chef_id'] = $value->chef_id;
  					$wastage_json_data[$key]['wastage_note'] = $value->wastage_note;
  				}
  			}	

  			$wastage_note = '';
  			$ingredients_name='';
  			$unit_name='';
  			$wastage_qty='';
  			$i=0;
  			if (is_array($wastage_json_data) && count($wastage_json_data) >= 1) {
  				foreach ($wastage_json_data as $key => $value) {
  					$ingredients_data=Yii::app()->functions->getIngredientsName($value['ingredients_id']);
  					$unit_data=Yii::app()->functions->getIngredientsUnitName($value['ingredients_unit']);

  					$ingredients_name.='<small class="text-muted">'.$ingredients_data.'</small><br>';
  					$unit_name.='<small class="text-muted">'.$unit_data.'</small><br>';

  					$wastage_qty .= '<small class="text-muted">'.$value['wastage_qty'].'</small><br>';
  					$wastage_note .= '<small class="text-muted">'.$value['wastage_note'].'</small><br>';
  					$i++;
  				}
  			}
  			
  			$feed_data['aaData'][] = array(
  				FormatDateTime($val['wastage_date'],false),  
  				$ingredients_name,
  				$unit_name, 
  				$wastage_qty,
  				$wastage_note,  			  
  				$option,
  			);
  		}
  		$this->otableOutput($feed_data);
  	}
  	$this->otableNodata();
  }*/
  
  public function WastageList()
  {
  	$mtid = Yii::app()->functions->getMerchantID();
  	$slug = $this->data['slug'];
  	$stmt = "SELECT * FROM {{wastage}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "'ORDER BY id DESC ";
  	$connection = Yii::app()->db;
  	$rows = $connection->createCommand($stmt)->queryAll();
  	if (is_array($rows) && count($rows) >= 1) {
  		foreach ($rows as $val) {
  			
  			$date = FormatDateTime($val['date_created']);
  			$date = Yii::app()->functions->translateDate($date);
  			$wastage_json_data = '';
  			$json_i=0;  
  			if (is_array(json_decode($val['wastage_json'])) && count(json_decode($val['wastage_json']) >= 1)) {
  				foreach (json_decode($val['wastage_json']) as $key => $value) {
  					$wastage_json_data[$key]['ingredients_id']   = $value->ingredients_id;
  					$wastage_json_data[$key]['ingredients_unit'] = $value->ingredients_unit;
  					$wastage_json_data[$key]['wastage_qty'] = $value->wastage_qty;
  					$wastage_json_data[$key]['kitchen_id'] = $value->kitchen_id;
  					$wastage_json_data[$key]['chef_id'] = $value->chef_id;
  					$wastage_json_data[$key]['wastage_note'] = $value->wastage_note;
  					$json_i++;
  				}
  			}	
  			
  			$i=0;
  			if (is_array($wastage_json_data) && count($wastage_json_data) >= 1) {
  				foreach ($wastage_json_data as $key => $value) {
  					$option = "<div class=\"text-nowrap\">
  					<a href=\"$slug/id/$val[id]/rowid/$i\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" >
  					<i class=\"fa fa-edit\"></i>
  					</a>
  					<a href=\"javascript:;\" class=\"row_wastage_del badge badge-danger\" rev=\"$val[id]\" totalrowid=\"$json_i\" rowid=\"$i\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  >
  					<i class=\"fa fa-trash-o\"></i>
  					</a>
  					</div>";
  					$ingredients_data=Yii::app()->functions->getIngredientsName($value['ingredients_id']);
  					$unit_data=Yii::app()->functions->getIngredientsUnitName($value['ingredients_unit']);
  					$feed_data['aaData'][] = array(
  						FormatDateTime($val['wastage_date'],false),  
  						$ingredients_data,
  						$unit_data, 
  						$value['wastage_qty'],
  						$value['wastage_note'],  			  
  						$option,
  					);
  					$i++;
  				}
  			}
  		}
  		$this->otableOutput($feed_data);
  	}
  	$this->otableNodata();
  }
  public function staffAddCategory()
  {
  	$merchant_user_id = Yii::app()->functions->getMerchantUserId();
  	$params = array(
  		'staff_cat_name' => addslashes($this->data['staff_cat_name']),
  		'staff_cat_desc' => addslashes($this->data['staff_cat_desc']),
  		'status' => addslashes($this->data['status']),
  		'date_created' => date('c'),
  		'ip_address' => $_SERVER['REMOTE_ADDR'],
  		'merchant_id' => Yii::app()->functions->getMerchantID(),
  		'user_id' => $merchant_user_id);
  	$command = Yii::app()->db->createCommand();
  	if (isset($this->data['id']) && is_numeric($this->data['id'])) {
  		$Staff_Category_Form = preg_replace('/\s*/', '', $this->data['staff_cat_name']);
  		$Staff_Category_Form_Lower = strtolower($Staff_Category_Form);
  		$Staff_Category_DB = Yii::app()->functions->Check_For_Duplicate_Staff_Category($this->data['staff_cat_name'], $this->data['id']);
  		if ($Staff_Category_Form_Lower == $Staff_Category_DB) {
  			$this->code = 3;
  			$this->msg = Yii::t("default", "Staff Category already exists in records.");
  		} else {
  			unset($params['date_created']);
  			$params['date_modified'] = date('c');
  			$res = $command->update('{{staff_category}}', $params, 'staff_cat_id=:staff_cat_id', array(':staff_cat_id' => addslashes($this->data['id'])));
  			if ($res) {
  				$this->code = 1;
  				$this->msg = Yii::t("default", 'Staff Category updated.');
  			} else $this->msg = Yii::t("default", "ERROR: cannot update");
  		}
  	} else {
  		$Staff_Category_Form = preg_replace('/\s*/', '', $this->data['staff_cat_name']);
  		$Staff_Category_Form_Lower = strtolower($Staff_Category_Form);
  		$Staff_Category_DB = Yii::app()->functions->Check_For_Duplicate_Staff_Category($this->data['staff_cat_name'], 0);
  		if ($Staff_Category_Form_Lower == $Staff_Category_DB) {
  			$this->code = 3;
  			$this->msg = Yii::t("default", "Staff Category already exists in records.");
  		} else {
  			if ($res = $command->insert('{{staff_category}}', $params)) {
  				$this->details = Yii::app()->db->getLastInsertID();
  				$this->code = 1;
  				$this->msg = Yii::t("default", 'Staff Category added.');
  			} else $this->msg = Yii::t("default", 'ERROR. cannot insert data.');
  		}
  	}
  }
  public function update_order_function()
  {
  	$_SESSION['kr_item1'] = '';
  	unset($_SESSION['kr_item1']);
  	$_SESSION['pos_data'] = '';
  	unset($_SESSION['pos_data']);

    // $this->code = 1;
    // $this->msg = "DataFound";
    // $this->details = $_SESSION['pos_data'];
    // return;


  	if (isset($this->data['update_order_id']))
  	{
  		$merchantid = Yii::app()->functions->getMerchantID();
  		$update_order_id = $this->data['update_order_id'];
  		$update_order_data = Yii::app()->functions->Get_Update_Record_Data($merchantid, $update_order_id);

      // $this->code = 1;
      // $this->msg = "DataFound";
      // $this->details = $_SESSION['pos_data'];
      // return;

  		if ($update_order_data) {
  			foreach ($update_order_data as $key => $value)   {
  				$_SESSION['pos_data']['order_update_id'] = $value['order_id'];
  				$_SESSION['pos_data']['client_id'] = $value['client_id'];
  				$_SESSION['pos_data']['order_type'] = $value['trans_type'];
  				$_SESSION['pos_data']['client_name'] = $value['client_name'];
  				$_SESSION['pos_data']['contact_phone'] = $value['contact_phone'];

  				if ($value['trans_type'] == 'dinein')
  				{
  					$_SESSION['pos_data']['floorid_table']['floor_id'] = $value['dinein_floor_id'];
  					$_SESSION['pos_data']['floorid_table']['table_id'] = $value['dinein_table_number'];
  					$_SESSION['pos_data']['floorid_table']['table_seat'] = $value['dinein_number_of_guest'];
  					$_SESSION['pos_data']['floorid_table']['floor_name'] = $value['floor_name'];
  					$_SESSION['pos_data']['floorid_table']['dinein_special_instruction'] = $value['dinein_special_instruction'];
  					$datajson = (array)json_decode($value['table_name']);

  					foreach ($datajson as $key_1 => $value_1)
  					{
  						if ($value_1->table_id == $value['dinein_table_number'])
  						{
  							$_SESSION['pos_data']['floorid_table']['table_name'] = "";
  							$_SESSION['pos_data']['floorid_table']['table_name'] = $value_1->table_name;
  						}
  					}
  				}
  				else if ($value['trans_type'] == 'delivery')
  				{
  					$_SESSION['pos_data']['order_delivery_date'] = $value['delivery_date'];
  					$_SESSION['pos_data']['order_delivery_time'] = $value['delivery_time'];
  					$_SESSION['pos_data']['delivery_instruction'] = $value['delivery_instruction'];
  					$_SESSION['pos_data']['select_address'] = Yii::app()->functions->getDeliveryAddressData($value['delivery_address_id']);
  				}
  				else if ($value['trans_type'] == 'pickup')
  				{
  					$_SESSION['pos_data']['pickup_instruction'] = $value['pickup_special_instruction'];
  				}
  				$_SESSION['kr_item1'] = json_decode($value['json_details'], true);
  			}

  			$this->code = 1;
  			$this->msg = "DataFound";
  			$this->details = $_SESSION['pos_data'];
  		}
  		else
  		{
  			$this->code = 2;
  			$this->msg = "OrderId not found";
  		}
  	}
  	else
  	{
  		$this->code = 2;
  		$this->msg = Yii::t("default", "OrderID not found.");
  	}
  }

  public function viewPosItem()
  {
  	if (isset($this->data['item_id']))
  	{
  		require_once 'pos-item.php';
  	}
  	else
  	{
  		?>
  		<div class="alert alert-warning">
  			<?php echo Yii::t("default", "Sorry but we cannot find what you are looking for.") ?>
  		</div>
  		<?php
  	}
  	die();
  }
  public function viewdiscount() {
  	if (isset($this->data['sub_total'])){
  		require_once 'view-discount.php';
  	} else { ?>
  		<p class="alert alert-danger">
  			<?php echo Yii::t("default", "Sorry but we cannot find what you are looking for.") ?>
  		</p>
  		<?php
  	}
  	die();
  }
  public function dicountAmount() {
  	if (isset($this->data['sub_total'])) {
  		require_once 'dicount_amount.php';
  	}
  	else { ?>
  		<p class="alert alert-danger">
  			<?php echo Yii::t("default", "Sorry but we cannot find what you are looking for.") ?>
  		</p>
  		<?php
  	}
  	die();
  }
  public function viewFoodItemSequence(){
  	if (isset($this->data['item_sequence_id'])){
  		require_once 'food-item-sequence.php';
  	}
  	else {?>
  		<p class="alert alert-danger"><?php echo Yii::t("default","Sorry but we cannot find what you are looking for.")?></p>
  	<?php }
  	die();
  }
  public function checkTableSeat(){
  	if (isset($this->data['contact_no'])){
  		$this->data['floorid_table_id'];
  		require_once 'checktableseat.php';
  	}
  	else{ ?>
  		<p class="alert alert-danger">
  			<?php echo Yii::t("default", "Sorry but we cannot find what you are looking for.") ?>
  		</p>
  		<?php
  	}
  }

  public function viewOrderList(){
  	require_once 'order-list.php';
  }
  public function viewSuspendItems(){
  	require_once 'suspend-items.php';
  }
  public function viewTablesOrder(){
  	require_once 'table_order.php';
  }
  public function viewDineinOrderList(){
  	require_once 'listDineOrder.php';
  }
  public function viewDeliveryList(){
  	require_once 'delivery.php';
  }
  public function viewPickUpList(){
  	require_once 'pickup.php';
  }
  public function viewkitchenScreen(){

  	require_once 'order_status.php';
  	exit();
  }
  public function viewkitchenScreenMain(){
  	require_once 'kitchen_screen.php';
  	exit();
  }
  public function viewChefScreen(){
  	require_once 'chefscreen.php';
  }
  public function viewWaiterScreen(){
  	require_once 'waiterscreen.php';
  	exit();
  }
  public function viewPosPayment(){
  	require_once 'pos-payment.php';
  }

  public function table_popup(){
  	require_once 'tables.php';
  }
  public function viewPOSFoorTable()
  {
  	$merchantID = Yii::app()->functions->getMerchantID();

  	if(isset($this->data['floorid']))
  	{
  		$getFloorTableData = Yii::app()->functions->getFloorTableData($merchantID, $this->data['floorid']);
  		$floortable_array = (array)json_decode($getFloorTableData['floor_json_details']);
  		$getTableOrder = Yii::app()->functions->getOrderableData($merchantID, $this->data['floorid']);
  		$table_array = array();
  		$temp_array = array();
  		$i = 0;

  		if ($getTableOrder)
  		{
  			foreach ($getTableOrder as $key => $value)
  			{
  				$tableName = Yii::app()->functions->getTableName($this->data['floorid'], $value['dinein_table_number']);
  				$table_array[$key]['order_id'] = $value['order_id'];
  				$table_array[$key]['client_id'] = $value['client_id'];
  				$table_array[$key]['floor_id'] = $value['floor_id'];
  				$table_array[$key]['table_id'] = $value['dinein_table_number'];
  				$table_array[$key]['table_name'] = $tableName['table_name'];
  				$table_array[$key]['table_seat'] = $value['dinein_number_of_guest'];
  				$table_array[$key]['table_time'] = $value['date_created'];
  				$table_array[$key]['class'] = 'btn-warning';
  				$table_array[$key]['is_select'] = false;
  				$temp_array[] = $value['dinein_table_number'];
  				$i++;
  			}
  		}

  		$j = sizeof($temp_array);
      //$j=0;
  		foreach ($floortable_array as $key_1 => $value_1)
  		{
  			if (!in_array($value_1->table_id, $temp_array))
  			{
  				$table_array[$j]['floor_id'] = $this->data['floorid'];
  				$table_array[$j]['table_id'] = $value_1->table_id;
  				$table_array[$j]['table_name'] = $value_1->table_name;
  				$table_array[$j]['table_seat'] = $value_1->table_seat;
  				$table_array[$j]['table_time'] = '00:00:00';
  				$table_array[$j]['class'] = 'btn-outline-info';
  				$table_array[$j]['is_select'] = true;
  				$check_array[] = $j;
  				$j++;
  			}
  		}

  		$this->msg = 'show table';
    //$this->msg = $floortable_array[0]->table_name;

  		$this->code = 1;
  		$this->details = $table_array;
  	}
  	else
  	{
  		$this->msg = 'Not found floor table data';
  		$this->code = 1;
  		$this->details = null;
  	}
  }

  public function addToPosCart1()
  {
  	if(!isset($_SESSION['kr_item1']))
  	{
  		$_SESSION['kr_item1']=array();
  	}

  	$p = new CHtmlPurifier();

  	if(isset($this->data['notes']))
  	{
  		$this->data['notes'] = $p->purify($this->data['notes']);
  	}

  	/*START VALIDATE IF PRICE IS HACK */
  	$website_disabled_cart_validation = getOptionA('website_disabled_cart_validation');

  	if ( $website_disabled_cart_validation!=2):
  		$h_item_id = isset($this->data['item_id'])?$this->data['item_id']:'';
  		$h_price = isset($this->data['price'])?$this->data['price']:'';
  		$h_discount = isset($this->data['discount'])?$this->data['discount']:'';

  		if(!is_numeric($h_item_id))
  		{
  			$this->msg=t("Failed. item id is invalid");
  			return ;
  		}

  		if($food_info=Yii::app()->functions->getFoodItem($h_item_id))
  		{
  			if ( $food_info['merchant_id']==$this->data['merchant_id'])
  			{
  				$item_discount = $food_info['discount'];
  				$item_price = json_decode($food_info['price'],true);

  				if(count($item_price)<=1 && is_numeric($h_price))
  				{
  					foreach ($item_price as $item_price_val)
  					{
  						$original_price = $item_price_val;
  					}

  					if ( $food_info['two_flavors']==2)
  					{
                  //echo '2 flavor';
  					}
  					else
  					{
  						if ($original_price!=$h_price)
  						{
  							$this->msg=t("Failed. Price has been tampered");
  							return;
  						}
  					}
  				}
  				else
  				{
              //dump("WITH SIZE");
  					if(is_numeric($h_price))
  					{
  						$item_price_original = isset($item_price[0])?$item_price[0]:'';

  						if(is_numeric($item_price_original))
  						{
  							if($h_price!=$item_price_original)
  							{
  								$this->msg=t("Failed. Price has been tampered");
  								return;
  							}
  						}
  					}
  					else
  					{
  						if(!isset($this->data['two_flavors']))
  						{
  							$this->data['two_flavors']='';
  						}

  						if ($this->data['two_flavors']!=2)
  						{
  							if(!empty($h_price))
  							{
  								$h_price=explode("|",$h_price);
  							}

  							if(!is_array($h_price) && count($h_price)>=1)
  							{
  								$this->msg=t("Failed. Price has been tampered");
  								return;
  							}
  							$h_size_id = isset($h_price[2])?$h_price[2]:'';
  							$h_price_added = isset($h_price[0])?$h_price[0]:'';
  							$item_price_original = isset($item_price[$h_size_id])?$item_price[$h_size_id]:'';

  							if ( $item_price_original!=$h_price_added)
  							{
  								$this->msg=t("Failed. Price has been tampered");
  								return;
  							}
  						}
  					}
  				}
  				if($h_discount>0.001)
  				{
  					if ($h_discount!=$item_discount)
  					{
  						$this->msg=t("Failed. Discount has been tampered");
  						return ;
  					}
  				}
  				else
  				{
  					if($item_discount>=0.001)
  					{
  						if ($h_discount!=$item_discount)
  						{
  							$this->msg=t("Failed. Discount has been tampered");
  							return ;
  						}
  					}
  				}
  			}
  			else
  			{
  				$this->msg=t("Failed. Food item id is belong to another merchant");
  				return ;
  			}
  		}
  		else
  		{
  			$this->msg=t("Failed. Food item id is tampered");
  			return ;
  		}
  		/*CHECK SUB ITEM PRICE*/
      //dump($this->data['sub_item']);
  		if(isset($this->data['sub_item'])){
  			if(is_array($this->data['sub_item']) && count($this->data['sub_item'])>=1){
  				foreach ($this->data['sub_item'] as $h_sub_item) {
  					if(is_array($h_sub_item) && count($h_sub_item)>=1){
  						foreach ($h_sub_item as $h_sub_item_val) {
  							$hh_sub_item=explode("|", $h_sub_item_val);
  							if(is_array($hh_sub_item) && count($hh_sub_item)>=1){
  								$h_sub_item_id = isset($hh_sub_item[0])?$hh_sub_item[0]:'';
  								$h_sub_item_price = isset($hh_sub_item[1])?$hh_sub_item[1]:'';
                      /*dump("h_sub_item_id=>$h_sub_item_id");
                      dump("h_sub_item_price=>$h_sub_item_price");*/

                      // echo "<pre>";
                      // print_r($sub_item_info);
                      // die();

                      if ( $sub_item_info = FunctionsV3::getAddonItem($h_sub_item_id))
                      {
                      	if($h_sub_item_price!=$sub_item_info['price'])
                      	{
                      		$this->msg=t("Failed. addon item price is tampered");
                      		return;
                      	}
                      }
                      else
                      {
                      	$this->msg=t("Failed. addon id is tampered");
                      	return ;
                      }
                  }
                  else
                  {
                  	$this->msg=t("Failed. addon item price is tampered");
                  	return ;
                  }
              }
          }
      }
  }
}
endif;
/*END VALIDATE IF PRICE IS HACK */


/*remove sub item with no values*/
$enabled_select_addon=TRUE;
if($enabled_select_addon==TRUE){
	if(isset($this->data['sub_item'])){
		if(is_array($this->data['sub_item']) && count($this->data['sub_item'])>=1){
			foreach ($this->data['sub_item'] as $key_subitem => $sub_item_val) {
				if (count($this->data['sub_item'][$key_subitem])<=1){
                  //if ($sub_item_val[0]=="0" || empty($sub_item_val[0])){
					if(isset($sub_item_val[0])){
						if ($sub_item_val[0]=="0"){
							unset($this->data['sub_item'][$key_subitem]);
						}
					}
				}
			}
		}
	}
}

        /*dump($this->data);
        die();  */

        /** two flavor pizza */
        if (!isset($this->data['two_flavors'])){
        	$this->data['two_flavors']='';
        }

        if ( $this->data['two_flavors']==2){

        	$merchant_two_flavor_option = getOption($this->data['merchant_id'],'merchant_two_flavor_option');

        	$two_flavor_price='';
        	if (is_array($this->data['sub_item']) && count($this->data['sub_item'])>=1){
        		$price=array();
        		foreach ($this->data['sub_item'] as $key=>$val) {
        			if(isset($val[0])){
        				$t=explode("|",$val[0]);
        				if ( $t[3]=="right" || $t[3]=="left"){
        					$price[$key]=$t[1];
        				}
        			}
        		}

        		$highest_price = 0;

        		if($merchant_two_flavor_option==2){
        			if(is_array($price) && count($price)>=1){
        				$sum_up = 0;
        				foreach ($price as $price_val) {
        					$sum_up+=$price_val;
        				}
        				if($sum_up>0){
        					$highest_price=$sum_up/2;
        				}
        			}
        		} else {
        			$highest_price = max($price);
        			$highest_key = array_search($highest_price, $price);
        		}

        		$this->data['price']=$highest_price;
        	}
        }
        /** two flavor pizza */

        //unset($_SESSION['kr_item1']);
        $this->msg=t("Food Item added to cart");
        if (isset($this->data['item_id'])){
        	$item=$this->data;
        	$add_item    =  $this->arrayAddonItemIngredients(
        		$this->data['subcat_id'],
        		$this->data['subcat_name'],
        		$this->data['subcat_name_trans'],
        		$this->data['multi_option'],
        		$this->data['multi_option_val'],
        		$this->data['two_flavor_position'],
        		$this->data['require_addons'],
        		$this->data['sub_item'],
        		$this->data['addon_qty'],
        		$this->data['addonitem_ingredients']);
        	$item['addon_item'] = $add_item;
      //$item['addon_qty']  = $this->data['addon_qty'];
      //$item['addon_item'] = $this->data['addon_qty'];
      //dump($item); die();

        	/** check if item is taxable*/
        	if ( $food_info=Yii::app()->functions->getFoodItem($item['item_id'])){
        		$item['non_taxable']=$food_info['non_taxable'];
        	}

        	unset($item['action']);
        	if (is_numeric($this->data['row'])){
        		$row=$this->data['row']-1;
        		$_SESSION['kr_item1'][$row]=$item;
        		$this->msg=t("Cart updated");
        	} else {
        		$addon_ids=array();
        		if (!isset($item['sub_item'])){
        			$item['sub_item']='';
        		}
        		if (is_array($item['sub_item']) && count($item['sub_item'])>=1){
        			foreach ($item['sub_item'] as $sub_item) {
        				foreach ($sub_item as $sub_item1) {
        					$t=explode("|",$sub_item1);
        					if(is_array($t) && count($t)>=1){

        						$addon_ids[]=$t[0];
        					}
        				}
        			}
        		}
        		if (is_array($addon_ids) && count($addon_ids)>=1){
        			$item['addon_ids']= $addon_ids;

        		}

            //dump($item);
            //die();

        		$found=false;
        		$found_key='';
        		if (!isset($_SESSION['kr_item1'])){
              //$_SESSION['kr_item1']='';
        			$_SESSION['kr_item1']=array();
        		}
        		if(is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1'])>=1){
        			$x=0;
        			foreach ($_SESSION['kr_item1'] as $key=> $val) {
        				if ($val['item_id']==$item['item_id']){
        					$found_key=$key;

        					$notes=false;
        					if ( $item['notes']==$val['notes']){
        						$notes=true;
        					}

                        //dump($val);
        					/** check cooking_ref*/
        					$cooking_ref=false;
        					if (!isset($val['cooking_ref'])){
        						$val['cooking_ref']='';
        					}
        					if (!isset($item['cooking_ref'])){
        						$item['cooking_ref']='';
        					}

        					if ( $item['cooking_ref']==$val['cooking_ref']){
        						$cooking_ref=true;
        					}

        					/*check size*/
        					$item_size=false;
        					if ($item['price']==$val['price']){
        						$item_size=true;
        					}

        					/** ingredients*/
        					$ingredients=false;
        					if (!isset($item['ingredients'])){
        						$item['ingredients']='';
        					}

        					if (!isset($val['ingredients'])){
        						$val['ingredients']='';
        					}
        					if (is_array($item['ingredients']) && count( (array) $item['ingredients'])>=1){
        						if ( count( (array) $val['ingredients']) >= count( (array) $item['ingredients']) ) {
        							$compare=array_diff((array)$val['ingredients'],(array)$item['ingredients']);
        							if (count($compare)<=0){
        								$ingredients=true;
        							}
        						}
        					} else {
        						if (!isset($val['ingredients'])){
        							$val['ingredients']='';
        						}
        						$compare=array_diff((array)$val['ingredients'],(array)$item['ingredients']);
        						if (count($compare)<=0){
        							$ingredients=true;
        						}
        					}

        					/** addon */
        					if (!isset($item['addon_ids'])){
        						$item['addon_ids']='';
        					}
        					if (!isset($val['addon_ids'])){
        						$val['addon_ids']='';
        					}

        					if (is_array($item['addon_ids']) && count($item['addon_ids'])>=1){
        						if ( count( (array) $val['addon_ids']) >= count( (array) $item['addon_ids']) ) {
        							$compare=array_diff((array)$val['addon_ids'],(array)$item['addon_ids']);
        							if (count($compare)<=0){
        								if($cooking_ref==TRUE && $ingredients==TRUE && $item_size==TRUE && $notes==TRUE ){
        									$found=true;
        									break;
        								}
        							}
        						}
        					} else {
        						if (!isset($val['addon_ids'])){
        							$val['addon_ids']='';
        						}
        						$compare=array_diff((array)$val['addon_ids'],(array)$item['addon_ids']);
        						if (count($compare)<=0){
        							if($cooking_ref==TRUE && $ingredients==TRUE && $item_size==TRUE && $notes==TRUE){
        								$found=true;
        								break;
        							}
        						}
        					}
        				}

        			}/* end foreach*/
        		}

            /*if ( $found==false){
              echo 'false';
            } else echo "true=>$found_key";
            die(); */

            //dump($item); die();

            if ( $found==false){
            	$_SESSION['kr_item1'][]=$item;
            } else {
            	$_SESSION['kr_item1'][$found_key]['qty']+=$item['qty'];
            }
            //dump($_SESSION['kr_item1']) ;
        }

        $this->code=1;
    } else $this->msg=Yii::t("default","Item id is required");
}

public function arrayAddonItemIngredients($subcat_id='',$subcat_name='',$subcat_name_trans='',$multi_option='',$multi_option_val='',$two_flavor_position='',$require_addons='',$sub_item='',$addon_qty='',$ingredents=''){
	$data_sab = array();
	if(is_array($sub_item) && count($sub_item) >= 1){
		foreach((array)$subcat_id as $key => $value) {
			$data_sab[$key]['subcat_id'] = $value;
			$data_sab_item  = array();
			if (is_array($sub_item[$value]) && count($sub_item[$value]) >= 1){
				foreach((array)$sub_item[$value] as $k => $v) {
					if(is_array($addon_qty[$value]) && count($addon_qty[$value]) >= 1){
						$data_sab_item[$k]['sub_qty']   = $addon_qty[$value][$k];
					}
					$datavalue    = explode("|",$v);
					$pretty_price = Yii::app()->functions->getSubItemPrice($datavalue[0]);
					$data_sab_item[$k]['sub_item_id']    = $datavalue[0];
					$data_sab_item[$k]['sub_item_name']  = $datavalue[2];
					$data_sab_item[$k]['price']          = $datavalue[1];
					$data_sab_item[$k]['pretty_price']   = FunctionsV3::prettyPrice($pretty_price);
					$ingdata = array();
					$n=0;
					foreach((array)$ingredents[$value] as $i => $j) {
						$exlvalue   = explode("|",$j);
						if($datavalue[0] == $exlvalue[1]){
							$ingdata[$datavalue[0]][$n]['ingredient_id']   = $i;
							$ingdata[$datavalue[0]][$n]['ingredient_name'] = $exlvalue[2];
						}
						$n++;
					}
					$data_sab_item[$k]['ingredient'] = $ingdata;
					$data_sab_item[$k]['sub_qty']   = $addon_qty[$value][$k];

				}
			}
			$data_sab[$key]['sub_item'] = $data_sab_item;
		}
		foreach((array)$subcat_name as $key => $value) {
			$data_sab[$key]['subcat_name'] = $value;
		}
		foreach((array)$subcat_name_trans as $key => $value) {
			$data_sab[$key]['subcat_name_trans'] = $value;
		}
		foreach((array)$multi_option as $key => $value) {
			$data_sab[$key]['multi_option'] = $value;
		}
		foreach((array)$multi_option_val as $key => $value) {
			$data_sab[$key]['multi_option_val'] = $value;
		}
		foreach((array)$two_flavor_position as $key => $value) {
			$data_sab[$key]['two_flavor_position'] = $value;
		}
		foreach((array)$require_addons as $key => $value) {
			$data_sab[$key]['require_addons'] = $value;
		}
		return $data_sab;
	}
}
public function addDiscountCart(){
	unset($_SESSION['add_discount_cart']);
	if(isset($this->data['discout_type'])){
		$_SESSION['add_discount_cart']['discount_type']  = $this->data['discout_type'];
		$_SESSION['add_discount_cart']['discount_value'] = $this->data['dicount'];
		$this->code    = 1;
		$this->msg = "Dicount added Successfully...";
		$this->details = $this->data['dicount'];
	}
}
public function clearClientDetail(){
	unset($_SESSION['pos_data']);
	$this->code = 1;
	$this->msg  = "Customer detail Reset Successfully...";
}
public function resetCart(){
	unset($_SESSION['kr_item1']);
	unset($_SESSION['add_discount_cart']);
}
public function getRequiredStatusData(){
	$index=$this->data['index'];
	Yii::app()->functions->getRequiredValDataFunction($index);
	return $this->details=Yii::app()->functions->details;
}
public function getIngredientsForStockEntry(){
	$mer_id = Yii::app()->functions->getMerchantId();
	$index  = $this->data['index'];
	$this->details = Yii::app()->functionsaddon->getIngredientsForStockEntry($mer_id,$index);
}
public function getUnitforIngredients(){
	$mer_id=Yii::app()->functions->getMerchantId();
	$index=$this->data['index'];
	return $this->details = Yii::app()->functionsaddon->getUnitforIngredients($mer_id,$index);
}
public function getStoreNameForStockEntry(){
	$mer_id=Yii::app()->functions->getMerchantId();
	Yii::app()->functions->getStoreNameForStockEntry($mer_id);
	return $this->details=Yii::app()->functions->details;
}
public function getForTaxType(){
	$count=$this->data['count'];
	$mer_id=Yii::app()->functions->getMerchantId();
	Yii::app()->functions->getTaxType($mer_id,$count);
	return $this->details=Yii::app()->functions->details;
}
public function getAdditionalTaxType(){
	$count=$this->data['count'];
	$mer_id=Yii::app()->functions->getMerchantId();
	Yii::app()->functions->getAdditionalTaxType($mer_id,$count);
	return $this->details=Yii::app()->functions->details;
}
public function loadPosItemCart(){
	if (isset($this->data['merchant_id'])){
		$current_merchant_id = $this->data['merchant_id'];
		if (isset($_SESSION['kr_item1'])){
			if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1){
				foreach ($_SESSION['kr_item1'] as $key => $temp_item){
					if ($temp_item['merchant_id'] != $current_merchant_id){
						unset($_SESSION['kr_item1'][$key]);
					}
				}
			}
		}

		if(isset($_SESSION['pos_data'])){
			if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1){
              $this->data['delivery_type'] = $_SESSION['pos_data']['order_type']; //order_type
          }
      }
  }


  if (!isset($this->data['current_page'])){
  	$this->data['current_page'] = '';
  }

  $mtid = isset($this->data['merchant_id']) ? $this->data['merchant_id'] : '';

  if ($this->data['current_page'] != "POS") {
  	$tip_enabled = getOption($mtid, 'merchant_enabled_tip');
  	$default_tip = getOption($mtid, 'merchant_tip_default');

  	if ($tip_enabled == 2){
  		$this->data['tip_enabled'] = $tip_enabled;
  		$this->data['tip_percent'] = $default_tip;

  		if (isset($this->data['cart_tip_percentage'])){
  			if (strlen($this->data['cart_tip_percentage']) >= 1){
  				$this->data['tip_percent'] = $this->data['cart_tip_percentage'];
  			}
  		}
  	}
  }

  $this->details = Yii::app()->functions->displayPosOrderHTML($this->data,isset($_SESSION['kr_item1'])?$_SESSION['kr_item1']:'');

  $this->code    = Yii::app()->functions->code;
  $this->msg     = Yii::app()->functions->msg;
  $this->details = Yii::app()->functions->details;

  /*SET ORDER SUB TOTAL*/
  unset($_SESSION['kmrspos_subtotal']);
  $raw = Yii::app()->functions->details['raw'];
  if(isset($raw['total'])){
  	if(isset($raw['total']['subtotal'])){
  		$_SESSION['kmrspos_subtotal']=$raw['total']['subtotal'];
  	}
  }
  if(!empty($mtid)){
  	$apply_tax=getOption($mtid,'merchant_apply_tax');
  	$tax=FunctionsV3::getMerchantTax($mtid);
  	if ($apply_tax==1 && $tax>0){
  		$this->details['html']= Yii::app()->controller->renderPartial('/merchant/cart-with-tax',
  			array(
  				'data'=> $this->details['raw'],
  				'tax' => $tax,
  				'receipt'=>false,
  				'merchant_id'=>$mtid),
  			true);
  	}
  }
}
public function loadsplitItemCart() {
	if (isset($this->data['merchant_id'])) {
		$current_merchant_id = $this->data['merchant_id'];
		if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1) {
			foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
				if ($temp_item['merchant_id'] != $current_merchant_id) {
					unset($_SESSION['kr_item1'][$key]);
				}
			}
		}
	}
	Yii::app()->functions->displaysplit($this->data, isset($_SESSION['kr_item1']) ? $_SESSION['kr_item1'] : '');
	$this->code = Yii::app()->functions->code;
	$this->msg = Yii::app()->functions->msg;
	$this->details = Yii::app()->functions->details;
}
public function loaddatasplitbill1() {
	if (isset($this->data['merchant_id'])) {
		$current_merchant_id = $this->data['merchant_id'];
		if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1) {
			foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
				if ($temp_item['merchant_id'] != $current_merchant_id) {
					unset($_SESSION['kr_item1']);
				}
			}
		}
	}
	$client_id = $this->data['client_id'];
	$table_id = $this->data['table_id'];
	$data = array();
	$array = trim($this->data['html']);
	$data[] = explode(",", $array);
	$column = 4;
	$rows = array_chunk($data, $column);
	$split_bill = array('table_id' => $table_id, 'customer_id' => $client_id, 'merchant_id' => Yii::app()->functions->getMerchantId(), 'date' => date('Y-m-d H:i:s'));
	if ($this->insertData('{{split_bill}}', $split_bill)) {
		$last_id = Yii::app()->db->lastInsertID;
	}
	$i = 0;
	foreach ($rows as $value) {
		$split_item = array('split_id' => $last_id, 'item_name' => $value[$i][0], 'qty' => $value[$i][1], 'price' => $value[$i][4]);
		$i++;
	}
	if ($this->insertData('{{split_table_item}}', $split_item)) {
	}
	$this->code = Yii::app()->functions->code;
	$this->msg = Yii::app()->functions->msg;
	$this->details = $data;
}
public function loadPosItemCart2() {
	if (isset($this->data['merchant_id'])) {
		$current_merchant_id = $this->data['merchant_id'];
		if(is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1) {
			foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
				if ($temp_item['merchant_id'] != $current_merchant_id) {
					unset($_SESSION['kr_item1'][$key]);
				}
			}
		}
	}
	Yii::app()->functions->displayPosOrderHTML2($this->data, isset($_SESSION['kr_item1']) ? $_SESSION['kr_item1'] : '');
	$this->code = Yii::app()->functions->code;
	$this->msg = Yii::app()->functions->msg;
	$this->details = Yii::app()->functions->details;
}
public function addSuspendItemsCart() {
	$DbExt = new DbExt;
	$order = $this->data['order_no'];
	$htm = '';
	$mer_id = Yii::app()->functions->getMerchantId();
	$this->data['merchant_id'] = $mer_id;
	if (isset($this->data['order_no'])) {
		$stmt1 = "select * from {{suspendorder}} where order_id='$order'";
		$stmt = "select * from {{suspend_item}} where order_id='$order'";
		if (isset($this->data['merchant_id'])) {
			$current_merchant_id = $this->data['merchant_id'];
			if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item']) >= 1) {
				foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
					if ($temp_item['merchant_id'] != $current_merchant_id) {
						unset($_SESSION['kr_item1'][$key]);
					}
				}
			}
		}
		if ($res = $DbExt->rst($stmt)) {
			if ($res1 = $DbExt->rst($stmt1)) {
				$_SESSION['kr_item1'] = $res;
				Yii::app()->functions->displaysplit($this->data, $res);
				$this->code = Yii::app()->functions->code;
				$this->msg = $res1;
				$this->details = Yii::app()->functions->details;
			}
		}
	}
}
public function addDeliveryCart() {
	$order_id = $this->data['order_no'];
	$data = Yii::app()->functions->getOrderDelivery($order_id);
	$this->data['merchant_id'] = 1;
	foreach ($data as $val3) {
		$json_details = json_decode($val3['json_details'], true);
	}
	if ($json_details != false) {
		Yii::app()->functions->displayPosOrderHTML($this->data, $json_details);
		$data2 = Yii::app()->functions->details;
		$_SESSION['kr_item1'] = $json_details;
		$this->code = Yii::app()->functions->code;
		$this->msg = $data2;
		$this->details = $data2;
	}
}
public function addDeliveryCart2() {
	$DbExt = new DbExt;
	$order_id = $this->data['order_no'];
	$this->data['merchant_id'] = 1;
	if (isset($this->data['merchant_id'])) {
		$current_merchant_id = $this->data['merchant_id'];
		if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item']) >= 1) {
			foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
				if ($temp_item['merchant_id'] != $current_merchant_id) {
					unset($_SESSION['kr_item1'][$key]);
				}
			}
		}
	}
	$stmt2 = "select * from {{kot_item}} WHERE order_id='$order_id'";
	if ($res2 = $DbExt->rst($stmt2)) {
		$_SESSION['kr_item1'] = $res2;
		Yii::app()->functions->displayPosOrderHTML($this->data, $res2);
		$data2 = Yii::app()->functions->details;
		$this->code = Yii::app()->functions->code;
		$this->msg = Yii::app()->functions->msg;
		$this->details = $data2;
	}
}
public function addPickupCart2() {
	$DbExt = new DbExt;
	$order_id = $this->data['order_no'];
	$this->data['merchant_id'] = 1;
	if (isset($this->data['merchant_id'])) {
		$current_merchant_id = $this->data['merchant_id'];
		if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item']) >= 1) {
			foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
				if ($temp_item['merchant_id'] != $current_merchant_id) {
					unset($_SESSION['kr_item1'][$key]);
				}
			}
		}
	}
	$stmt2 = "select * from {{kot_item}} where order_id='$order_id'";
	if ($res2 = $DbExt->rst($stmt2)) {
		$_SESSION['kr_item1'] = $res2;
		Yii::app()->functions->displayPosOrderHTML($this->data, $res2);
		$data2 = Yii::app()->functions->details;
		$this->code = Yii::app()->functions->code;
		$this->msg = Yii::app()->functions->msg;
		$this->details = $data2;
	}
}
public function addPickupCart() {
	$order_id = $this->data['order_no'];
	$data = Yii::app()->functions->getOrderDelivery($order_id);
	$this->data['merchant_id'] = 1;
	foreach ($data as $val3) {
		$json_details = json_decode($val3['json_details'], true);
	}
	if ($json_details != false) {
		Yii::app()->functions->displayPosOrderHTML($this->data, $json_details);
		$data2 = Yii::app()->functions->details;
		$_SESSION['kr_item1'] = $json_details;
		$this->code = Yii::app()->functions->code;
		$this->msg = $data2;
		$this->details = $data2;
	}
}
public function addKotCart() {
	$htm = '';
	$DbExt = new DbExt;
	$table = $this->data['table_no'];
	$mer_id = Yii::app()->functions->getMerchantId();
	$this->data['merchant_id'] = $mer_id;
	$order_no;
	if (isset($this->data['table_no'])) {
		$stmt = "select * from {{kot_order}} where table_id='$table'";
		if (isset($this->data['merchant_id'])) {
			$current_merchant_id = $this->data['merchant_id'];
			if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item']) >= 1) {
				foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
					if ($temp_item['merchant_id'] != $current_merchant_id) {
						unset($_SESSION['kr_item1'][$key]);
					}
				}
			}
		}
		if ($res = $DbExt->rst($stmt)) {
			foreach ($res as $key => $val) {
				$order_no = $val['kot_order_id'];
			}
			$stmt2 = "select item_name,kot_order_id,order_id,sum(qty) as qty,item_id,price,sum(gross_total) as gross_total ,sum(subtotal) as subtotal,client_id,merchant_id,item_status from mt_kot_item where  order_id='$order_no' group by item_name";
			if ($res2 = $DbExt->rst($stmt2)) {
				$_SESSION['kr_item1'] = $res2;
				Yii::app()->functions->displayPosOrderHTML($this->data, $res2);
				$this->code = Yii::app()->functions->code;
				$this->msg = Yii::app()->functions->msg;
				$this->details = $res2;
			}
		}
	}
}
public function addKotGreenCart() {
	$htm = '';
	$DbExt = new DbExt;
	$table = $this->data['table_no'];
	$mer_id = Yii::app()->functions->getMerchantId();
	$this->data['merchant_id'] = $mer_id;
	$order_no;
	if (isset($this->data['table_no'])) {
		$stmt = "select * from {{kot_order}} where table_id='$table'";
		if (isset($this->data['merchant_id'])) {
			$current_merchant_id = $this->data['merchant_id'];
			if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item']) >= 1) {
				foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
					if ($temp_item['merchant_id'] != $current_merchant_id) {
						unset($_SESSION['kr_item1'][$key]);
					}
				}
			}
		}
		if ($res = $DbExt->rst($stmt)) {
			foreach ($res as $key => $val) {
				$order_no = $val['kot_order_id'];
			}
			$stmt2 = "select * from {{kot_item}} where order_id='$order_no'";
			if ($res2 = $DbExt->rst($stmt2)) {
				$_SESSION['kr_item1'] = $res2;
				Yii::app()->functions->displayPosOrderHTML($this->data, $res2);
				$this->code = Yii::app()->functions->code;
				$this->msg = Yii::app()->functions->msg;
				$this->details = Yii::app()->functions->details;
			}
		}
	}
}

public function loadItemCartSuspend() {
	if (isset($this->data['merchant_id'])) {
		$current_merchant_id = $this->data['merchant_id'];
		if (isset($_SESSION['kr_item1'])) {
			if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1) {
				foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
					if ($temp_item['merchant_id'] != $current_merchant_id) {
						unset($_SESSION['kr_item1'][$key]);
					}
				}
			}
		}
	}
	$floor_id = Yii::app()->functions->getFloorIdFromName($this->data['floor_id']);
	$subtotal = 0;
	$table_id = $this->data['table_id'];
	$user_id = Yii::app()->functions->getMerchantUserId();
	$mer_id = Yii::app()->functions->getMerchantId();
	$order_type = $this->data['order_type'];
	$customer_name = $this->data['customer_name'];
	$customer_phone = $this->data['customer_phone'];
	$customer_delivery_addr = $this->data['customer_delivery_addr111'];
	$array = json_decode(json_encode($_SESSION['kr_item1']), true);
	if (!empty($array)) {
		$params_order = array(
			'client_id' => $user_id,
			'merchant_id' => $mer_id,
			'floor_id' => $floor_id,
			'table_id' => $table_id,
			'customer_name' => $customer_name,
			'order_type' => $order_type,
		);
		if ($this->insertData("{{suspendorder}}", $params_order)) {
			$last_id = Yii::app()->db->lastInsertID;
		}
		foreach ($array as $key => $val) {
			$gross_total = $val['qty'] * $val['price'];
			$subtotal = $subtotal + $gross_total;
			Yii::app()->functions->data = "list";
			$food_item = Yii::app()->functions->getFoodItemLists($mid);
			$params = array('client_id' => $user_id, 'order_id' => $last_id, 'merchant_id' => $mer_id, 'item_id' => $val['item_id'], 'item_name' => $food_item[$val['item_id']], 'qty' => $val['qty'], 'price' => $val['price'], 'gross_total' => $gross_total, 'subtotal' => $subtotal);
			$this->insertData("{{suspend_item}}", $params);
		}
	} else {
		echo "No Items Added YeT";
	}
	unset($_SESSION['kr_item1']);
	$this->code = Yii::app()->functions->code;
	$this->msg = t("Suspend Your Order");
	$this->details = Yii::app()->functions->details;
}
public function UpdateOrderItemCartKot() {
	date_default_timezone_set('Asia/Calcutta');
	$date = date("Y-m-d H:i:s");

	if (isset($this->data['merchant_id']))
	{
		$current_merchant_id = $this->data['merchant_id'];

		if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1)
		{
			foreach ($_SESSION['kr_item1'] as $key => $temp_item)
			{
				if ($temp_item['merchant_id'] != $current_merchant_id)
				{
					unset($_SESSION['kr_item1'][$key]);
				}
			}
		}
	}

	$updated_order_id  = $_SESSION['pos_data']['order_update_id'];
	$chk_all_record    = Yii::app()->functions->get_order_detail_record($updated_order_id, $this->data['client_id'], 0);
	$record_without_id = Yii::app()->functions->get_order_detail_record($updated_order_id, $this->data['client_id'], 0);


	foreach ($record_without_id as $rwi_key => $rwi_value)
	{
		unset($record_without_id[$rwi_key]['id']);
	}

	$array_food_item  = json_decode(json_encode($_SESSION['kr_item1']), true);
	$delivery_charges = Yii::app()->functions->getOption("merchant_delivery_charges", $this->data['merchant_id']);
	$tax_charges      = Yii::app()->functions->getOption("merchant_tax", $this->data['merchant_id']);

      	//----- Start if array_food_item ---------------------------
	if (!empty($array_food_item))
	{
		$insert_count = 0;
		$delarr_id = [];
		$del_vals;
        //array_push($delarr_id,"0");
        //----- Start Foreach array_food_item ---------------------------
		foreach ($array_food_item as $key => $val)
		{
          //-----Start---Addon Script-----------------------------------------------------------------------
			Yii::app()->functions->data = "list";
			$sub_category_item = Yii::app()->functions->get_SubCategory_List($this->data['merchant_id']);
			$Obj_addon;
			$counter = 0;

			if($val['sub_item'] != '')
			{
				foreach ((array)$val['sub_item'] as $key_si => $val_si)
				{
					foreach ((array)$val_si as $key_1 => $val_1)
					{
						$my_explode = explode("|", $val_1);
						$Obj_addon->addon_name[$counter] = isset($my_explode[2]) ? $my_explode[2] : false;
						$Obj_addon->addon_category[$counter] = $sub_category_item[$key_si];

						if ($val['addon_qty'] != '')
						{
							foreach ((array)$val['addon_qty'] as $key_qt => $val_qt)
							{
								if ($key_si == $key_qt)
								{
									$Obj_addon->addon_qty[$counter] = $val_qt[$counter];
								}
							}
						}
						$Obj_addon->addon_price[$counter] = $my_explode[1];
						$counter++;
					}
				}
			}
        //-----End---Addon Script-----------------------------------------------------------------------

        //-----Start------------Order Table Insertion----------------------
			$gross_total = $val['qty'] * $val['price'];
			$subtotal    = $subtotal + $gross_total;
			$tax_calc    = isset($tax_charges) ? $tax_charges : '0';
			$tax_amount  = ($gross_total * $tax_calc) / 100;
			$total_with_tax = $gross_total + $tax_amount;

			if ($this->data['order_submit_type'] == 'to_hold')
			{
				$order_status_type = 'Hold';
			}
			else if ($this->data['order_submit_type'] == 'to_kitchen')
			{
				$order_status_type = 'Pending';
			}

			if(isset($updated_order_id))
			{
				$order_status_type = 'Approve';
			}

			$updated_ddate = date('2001-01-01');
			$order_array =
			array('merchant_id' => $this->data['merchant_id'],
				'client_id' => $this->data['client_id'],
				'json_details' => json_encode($_SESSION['kr_item1']),
				'trans_type' => $this->data['order_type'],
				'payment_type' => 'cod',
				'sub_total' => $subtotal,
				'tax'       => isset($tax_charges) ? $tax_charges : '',
				'taxable_total' => $tax_amount,
				'total_w_tax' => $total_with_tax,
				'status' => $order_status_type,
				'delivery_charge' => isset($delivery_charges) ? $delivery_charges : '',
				'delivery_date' => isset($this->data['order_delivery_date']) ? $this->data['order_delivery_date'] : $updated_ddate,
				'delivery_time' => isset($this->data['order_delivery_time']) ? $this->data['order_delivery_time'] : '00:00:00',
				'delivery_instruction' => isset($this->data['delivery_order_instruction']) ? $this->data['delivery_order_instruction'] : '',
				'request_from' => 'POS',
				'dinein_number_of_guest' => isset($this->data['no_of_guest']) ? $this->data['no_of_guest'] : '0',
				'dinein_table_number' => isset($this->data['table_id']) ? $this->data['table_id'] : '0',
				'dinein_floor_id' => isset($this->data['floor_id']) ? $this->data['floor_id'] : '0',
				'dinein_special_instruction' => isset($this->data['dinein_order_instruction']) ? $this->data['dinein_order_instruction'] : '',
				'pickup_special_instruction' => isset($this->data['pickup_order_instruction']) ? $this->data['pickup_order_instruction'] : '',
				'date_modified' => FunctionsV3::dateNow(), 'ip_address' => $_SERVER['REMOTE_ADDR'],
				'waiter_id' => $this->data['waiter_id']);

			if ($insert_count <= 0)
			{
				$this->updateData('{{order}}', $order_array, 'order_id', $updated_order_id);
			}
          //-----End------------Order Table Insertion----------------------

          //-----Start------------Order Delivery Address Insertion----------------------
			if ($this->data['order_type'] == "delivery")
			{
				$delivery_address_id = $this->data['delivery_address_id'];
				$clients_id = $this->data['client_id'];
				$Db_expert = new DbExt;
				$stmt_1 = "UPDATE {{address_book}} SET as_default='1' WHERE client_id='$clients_id'";
				$stmt_2 = "UPDATE {{address_book}} SET as_default='2' WHERE id='$delivery_address_id' AND client_id='$clients_id'";
				$Db_expert->qry($stmt_1);
				$Db_expert->qry($stmt_2);
				$Query_address = "SELECT * FROM {{address_book}} WHERE id='$delivery_address_id' AND client_id='$clients_id'";
				$connection = Yii::app()->db;
				$Result_address = $connection->createCommand($Query_address)->queryAll();

				if (is_array($Result_address) && count($Result_address) >= 1)
				{
					$this->details = $Result_address;
					foreach ((array)$Result_address as $ra_key => $value)
					{
						$delivery_address_array =
						array('client_id' => $this->data['client_id'],
							'area_name' => $value['street'],
							'street' => $value['street'],
							'city' => $value['city'],
							'state' => $value['state'],
							'zipcode' => $value['zipcode'],
							'location_name' => $value['location_name'],
							'country' => $value['country_code'],
							'contact_phone' => $this->data['mobile_no'],);
					}
				}
				if ($insert_count <= 0)
				{
					$this->updateData('{{order_delivery_address}}', $delivery_address_array, 'order_id', $updated_order_id);
				}
			}
        //-----End------------Order Delivery Address Insertion----------------------

        //-----Start------------KOT Order Table Insertion----------------------
          // $kot_order =
          // array('order_type' => $this->data['order_type'],
          //   'order_status' => $order_status_type,
          //   'floor_id' => $this->data['floor_id'],
          //   'table_id' => $this->data['table_id'],
          //   'client_id' => $this->data['client_id'],
          //   'merchant_id' => $this->data['merchant_id'],
          //   'waiter_id' => $this->data['waiter_id'],
          //   'time' => $date);
          // if ($insert_count <= 0)
          // {
          //   if ($this->updateData('{{kot_order}}', $kot_order, 'kot_order_id', $updated_order_id))
          //   {
          //     $insert_count++;
          //   }
          // }
        //-----End--------------KOT Order Table Insertion-------------------------------

        //-----Start------------Sub Order(Details) Table Insertion----------------------
			Yii::app()->functions->data = "list";
			$food_item = Yii::app()->functions->getFoodItemLists($this->data['merchant_id']);
			$chef_id = Yii::app()->functions->getChefId($val['item_id']);
			$kitchen_allocation_id = Yii::app()->functions->get_kitchen_allocation_id($val['item_id']);
			$item_price = explode("|", $val['price']);
			$kitchen_allocation_id = Yii::app()->functions->get_kitchen_allocation_id($val['item_id']);
			$order_detail_record = Yii::app()->functions->get_order_detail_record($updated_order_id, $this->data['client_id'], $val['item_id']);
			$item_size;

			if (empty($item_price[1]))
			{
				$item_size = 'default';
			}
			else
			{
				$item_size = $item_price[1];
			}

			unset($val_sub_json);
			$val_sub_json[]=$val;

			$sub_order_array =
			array(
				'order_id'         => (int)$updated_order_id,
				'client_id'        => $this->data['client_id'],
				'item_id'          => $val['item_id'],
				'item_name'        => $food_item[$val['item_id']],
				'order_notes'      => trim($val['notes']),
				'normal_price'     => number_format((float)$item_price[0], 4, '.', ''),
				'discounted_price' => number_format((float)0, 4, '.', ''),
				'size'             => $item_size,
				'cooking_rec'      => $item_price[3],
				'qty'              => $val['qty'],
				'cooking_ref'      => isset($val['cooking_ref']) ? $val['cooking_ref'] : '',
				'addon'            => isset($val['addon_item']) ? json_encode($val['addon_item']) : '',
				'ingredients'      => isset($val['ingredients']) ? json_encode($val['ingredients']) : '',
				'addonitem_ingredients' => json_encode($val_sub_json),
				'non_taxable'      => $val['non_taxable'],
				'completed_qty'   => 0,
				'gross_total'     => $gross_total,
				'subtotal'        => $subtotal,
				'item_status'     => 'not_ready',
				'item_time'       => $date,
				'process_time'    =>  '' ,
				'kitchen_id'      => $kitchen_allocation_id['kitchen_allocation_id'],
				'deliver_qty'     => '0',
			);

			$gross_total = $val['qty'] * $val['price'];
			$subtotal = $subtotal + $gross_total;

          // $kot_item =
          // array('kot_order_id'  => (int)$updated_order_id,
          //   'order_id'      => (int)$updated_order_id,
          //   'item_id'       => $val['item_id'],
          //   'item_name'     => $food_item[$val['item_id']],
          //   'qty'           => $val['qty'],
          //   'completed_qty' => 0,
          //   'price'         => number_format((float)$item_price[0], 4, '.', ''),
          //   'gross_total'   => $gross_total,
          //   'subtotal'      => $subtotal,
          //   'client_id'     => $this->data['client_id'],
          //   'merchant_id'   => Yii::app()->functions->getMerchantId(),
          //   'item_status'   => 'not_ready',
          //   'item_time'     => $date,
          //   'kitchen_id'    => $kitchen_allocation_id['kitchen_allocation_id']);
			$itemid_ary;
			$onlyid_ary;

			foreach ((array)$chk_all_record as $ii_key => $ii_value)
			{
				$itemid_ary[$ii_key] = $ii_value['item_id'];
				$onlyid_ary[$ii_key] = $ii_value['id'];
			}

			if (empty($order_detail_record))
			{
				if ($this->insertData("{{order_details}}", $sub_order_array))
				{
              //$this->insertData("{{kot_item}}", $kot_item);
					$cur_insert_id = Yii::app()->db->getLastInsertID();
					$delarr_id[$key] = $cur_insert_id;
					goto equalLine;
				}
			}
			else
			{
				if (sizeof($array_food_item) == sizeof($chk_all_record))
				{
            //---Start--------------Is order Items  is Equal to---------------
					if (in_array($sub_order_array, $record_without_id))
					{
						foreach ((array)$order_detail_record as $chl_key => $chl_value)
						{
							if ($val['item_id'] == $chl_value['item_id'])
							{
								if (empty($delarr_id))
								{
									$delarr_id[$key] = $chl_value['id'];
									goto equalLine;
								}
								else if (!empty($delarr_id))
								{
									if (!in_array($chl_value['id'], $delarr_id))
									{
										$delarr_id[$key] = $chl_value['id'];
										goto equalLine;
									}
								}
							}
						}
					}
					else if (!in_array($sub_order_array, $record_without_id))
					{
						foreach ((array)$order_detail_record as $chl_key => $chl_value)
						{
							if ($val['item_id'] == $chl_value['item_id'])
							{
								if (empty($delarr_id))
								{
									$this->updateData("{{order_details}}", $sub_order_array, 'id', $chl_value['id']);
                      //$this->updateData("{{kot_item}}", $kot_item, 'kot_item_id', $chl_value['id']);
									$delarr_id[$key] = $chl_value['id'];
									goto equalLine;
								}
								else if (!empty($delarr_id))
								{
									if (!in_array($chl_value['id'], $delarr_id))
									{
										$this->updateData("{{order_details}}", $sub_order_array, 'id', $chl_value['id']);
                        //$this->updateData("{{kot_item}}", $kot_item, 'kot_item_id', $chl_value['id']);
										$delarr_id[$key] = $chl_value['id'];
										goto equalLine;
									}
								}
							}
						}
					}
            //---End--------------Is order Items  is Equal to---------------
				}
				else if ((sizeof($array_food_item) > sizeof($chk_all_record)) || (sizeof($array_food_item) < sizeof($chk_all_record)))
				{
              //---Start--------------Is order Items  is Greater Then---------------
					if (in_array($sub_order_array, $record_without_id))
					{
						foreach ((array)$order_detail_record as $chl_key => $chl_value)
						{
							if ($val['item_id'] == $chl_value['item_id'])
							{
								if (empty($delarr_id))
								{
									$delarr_id[$key] = $chl_value['id'];
									goto equalLine;
								}
								else if (!empty($delarr_id))
								{
									foreach ((array)$delarr_id as $di_key => $di_value)
									{
										if ($chl_value['id'] == $di_value)
										{
											goto endforeachLine1;
										}
									}

									if (!in_array($chl_value['id'], $delarr_id))
									{
										$delarr_id[$key] = $chl_value['id'];
										goto equalLine;
									}
								}
							}
							endforeachLine1:
						}
					}
					else if (!in_array($sub_order_array, $record_without_id))
					{
						foreach ((array)$order_detail_record as $chl_key => $chl_value)
						{
							if ($val['item_id'] == $chl_value['item_id'])
							{
								if (empty($delarr_id))
								{
									$this->updateData("{{order_details}}", $sub_order_array, 'id', $chl_value['id']);
                      //$this->updateData("{{kot_item}}", $kot_item, 'kot_item_id', $chl_value['id']);
									$delarr_id[$key] = $chl_value['id'];
									goto equalLine;
								}
								else if (!empty($delarr_id))
								{
									foreach ((array)$delarr_id as $di_key => $di_value)
									{
										if ($chl_value['id'] == $di_value)
										{
											goto endforeachLine;
										}
									}
									if (!in_array($chl_value['id'], $delarr_id))
									{
										$this->updateData("{{order_details}}", $sub_order_array, 'id', $chl_value['id']);
                        //$this->updateData("{{kot_item}}", $kot_item, 'kot_item_id', $chl_value['id']);
										$delarr_id[$key] = $chl_value['id'];
										goto equalLine;
									}
								}
								endforeachLine:
							}
						}
						foreach ((array)$order_detail_record as $odr_key => $odr_value)
						{
							if ($val['item_id'] == $chl_value['item_id'])
							{
								if ($this->insertData("{{order_details}}", $sub_order_array))
								{
                      //$this->insertData("{{kot_item}}", $kot_item);
									$cur_insert_id = Yii::app()->db->getLastInsertID();
									$delarr_id[$key] = $cur_insert_id;
									goto equalLine;
								}
							}
						}
					}
              //---End--------------Is order Items  is Greater Then---------------
				}
			}
			equalLine:

          //---Start------Delete Record Portion-----------------------
			if ($key == count($array_food_item) - 1)
			{
				$del_vals = array_diff($onlyid_ary, $delarr_id);

				if ($del_vals)
				{
					foreach ((array)$del_vals as $dv_key => $dv_value)
					{
						$query_1 = "delete mord,mki from mt_order_details as mord left join mt_kot_item as mki on mord.id=mki.kot_item_id AND mord.order_id=mki.order_id AND mord.item_id=mki.item_id where mord.id='$dv_value' AND mord.order_id='$updated_order_id'";
						Yii::app()->db->createCommand($query_1)->query();
					}
				}
			}
        //---End------Delete Record Portion-----------------------
        //---End------Sub Order(Details) Table Insertion----------------------
		}
        //----- End Foreach array_food_item ---------------------------
		unset($_SESSION['pos_data']);
		unset($_SESSION['kr_item1']);

		$this->code = 1;
		$this->msg = 'Order Updated Successfully';
	}
      	//----- End if array_food_item ---------------------------
	else
	{
		$this->code = 1;
		$this->msg = 'POS or Cart Data not found';
	}
}
public function loadItemCartKot() 
{
     //  	$this->code    = 1;
    	// 	$this->msg     = 'Order Submited Successfully';
    	// 	$this->details = $_SESSION['pos_data'];

  			// return ;

	date_default_timezone_set('Asia/Calcutta');
	$date = date("Y-m-d H:i:s");

	if (isset($this->data['merchant_id']))
	{
		$current_merchant_id = $this->data['merchant_id'];

		if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1)
		{
			foreach ($_SESSION['kr_item1'] as $key => $temp_item)
			{
				if ($temp_item['merchant_id'] != $current_merchant_id)
				{
					unset($_SESSION['kr_item1'][$key]);
				}
			}
		}
	}

	$array_food_item  = json_decode(json_encode($_SESSION['kr_item1']), true);
	$delivery_charges = Yii::app()->functions->getOption("merchant_delivery_charges", $this->data['merchant_id']);
	$tax_charges      = Yii::app()->functions->getOption("merchant_tax", $this->data['merchant_id']);

	if(!$delivery_charges)
	{
		$delivery_charges=0;
	}

      	//----- Start if array_food_item ---------------------------
	if (!empty($array_food_item))
	{
		$insert_count = 0;
        //----- Start Foreach array_food_item ---------------------------


		foreach ($array_food_item as $key => $val)
		{
          //-----Start---Addon Script-----------------------------------------------------------------------
			Yii::app()->functions->data = "list";
			$sub_category_item = Yii::app()->functions->get_SubCategory_List($this->data['merchant_id']);

			$Obj_addon = new stdClass();
			$counter = 0;

			if ($val['sub_item'] != '')
			{
				foreach ($val['sub_item'] as $key_si => $val_si)
				{
					foreach ($val_si as $key_1 => $val_1)
					{
						$my_explode = explode("|", $val_1);
						$Obj_addon->addon_name[$counter] = isset($my_explode[2]) ? $my_explode[2] : false;
						$Obj_addon->addon_category[$counter] = $sub_category_item[$key_si];

						if ($val['addon_qty'] != '')
						{
							foreach ($val['addon_qty'] as $key_qt => $val_qt)
							{
								if ($key_si == $key_qt)
								{
									$Obj_addon->addon_qty[$counter] = $val_qt[$counter];
								}
							}
						}
						$Obj_addon->addon_price[$counter] = $my_explode[1];
						$counter++;
					}
				}
			}
          //-----End---Addon Script-----------------------------------------------------------------------

          //-----Start------------Order Table Insertion----------------------
			$gross_total = $val['qty'] * $val['price'];
			$subtotal    = $subtotal + $gross_total;
			$tax_calc    = isset($tax_charges) ? $tax_charges : '0';
			$tax_amount  = ($gross_total * $tax_calc) / 100;
			$total_with_tax = $gross_total + $tax_amount;

			if ($this->data['order_submit_type'] == 'to_hold')
			{
				$order_status_type = 'Hold';
			}
			else if ($this->data['order_submit_type'] == 'to_kitchen')
			{
				$order_status_type = 'Pending';
			}

			$updated_ddate = date('Y-m-d', strtotime(FunctionsV3::dateNow()));
			$updated_dtime = date('h:i:s', strtotime(FunctionsV3::dateNow()));

			$order_array = array(
				'merchant_id'     => $this->data['merchant_id'],
				'client_id'       => $this->data['client_id'],
				'json_details'    => json_encode($_SESSION['kr_item1']),
				'trans_type'      => $this->data['order_type'],
				'payment_type'    => 'cod',
				'sub_total'       => $subtotal,
				'tax'             => isset($tax_charges) ? $tax_charges : '',
				'taxable_total'   => $tax_amount,
				'total_w_tax'     => $total_with_tax,
				'status'          => $order_status_type,
				'delivery_charge' => $delivery_charges,
				'delivery_date'   => isset($this->data['order_delivery_date']) ? $this->data['order_delivery_date'] : $updated_ddate,
				'delivery_time'   => isset($this->data['order_delivery_time']) ? $this->data['order_delivery_time'] : $updated_dtime,
				'delivery_instruction' => isset($this->data['delivery_order_instruction']) ? $this->data['delivery_order_instruction'] : '',
				'request_from'    => 'POS',
				'dinein_number_of_guest' => isset($this->data['no_of_guest']) ? $this->data['no_of_guest'] : '0',
				'dinein_table_number'    => isset($this->data['table_id']) ? $this->data['table_id'] : '0',
				'dinein_floor_id'        => isset($this->data['floor_id']) ? $this->data['floor_id'] : '0',
				'dinein_special_instruction' => isset($this->data['dinein_order_instruction']) ? $this->data['dinein_order_instruction'] : '',
				'pickup_special_instruction' => isset($this->data['pickup_order_instruction']) ? $this->data['pickup_order_instruction'] : '',
				'date_created'  => FunctionsV3::dateNow(), 'ip_address' => $_SERVER['REMOTE_ADDR'],
				'waiter_id'   => $this->data['waiter_id']);

			if ($insert_count <= 0)
			{
				if ($this->insertData("{{order}}", $order_array))
				{
					$insert_count++;

					$order_last_id = Yii::app()->db->lastInsertID;
				}
			}
          //-----End------------Order Table Insertion----------------------

          //-----Start------------Order Delivery Address Insertion----------------------
			if ($this->data['order_type'] == "delivery")
			{
				$delivery_address_id = $this->data['delivery_address_id'];
				$clients_id = $this->data['client_id'];
				$Db_expert = new DbExt;
				$stmt_1 = "UPDATE {{address_book}} SET as_default='1' WHERE client_id='$clients_id'";
				$stmt_2 = "UPDATE {{address_book}} SET as_default='2' WHERE id='$delivery_address_id' AND client_id='$clients_id'";
				$Db_expert->qry($stmt_1);
				$Db_expert->qry($stmt_2);
				$Query_address = "SELECT * FROM {{address_book}} WHERE id='$delivery_address_id' AND client_id='$clients_id'";
				$connection = Yii::app()->db;
				$Result_address = $connection->createCommand($Query_address)->queryAll();
				if (is_array($Result_address) && count($Result_address) >= 1)
				{
              //$this->details = $Result_address;
					foreach ($Result_address as $key => $value)
					{
						$delivery_address_array = array(
                          'order_id' => (int)$order_last_id, //Based on mt_order Table
                          'client_id' => $this->data['client_id'],
                          'area_name' => $value['street'],
                          'street' => $value['street'],
                          'city' => $value['city'],
                          'state' => $value['state'],
                          'zipcode' => $value['zipcode'],
                          'location_name' => $value['location_name'],
                          'country' => $value['country_code'],
                          'contact_phone' => $this->data['mobile_no'],
                          'date_created' => FunctionsV3::dateNow(),
                          'ip_address' => $_SERVER['REMOTE_ADDR'],);
					}
				}
				$this->insertData("{{order_delivery_address}}", $delivery_address_array);
			}
          //-----End------------Order Delivery Address Insertion----------------------

          //-----Start------------KOT Order Table Insertion----------------------
          // $kot_order = array(
          //     'order_id' => (int)$order_last_id, //Based on mt_order Table
          //     'order_type' => $this->data['order_type'],
          //     'order_status' => $order_status_type,
          //     'floor_id'    => $this->data['floor_id'],
          //     'table_id'    => $this->data['table_id'],
          //     'client_id'   => $this->data['client_id'],
          //     'merchant_id' => $this->data['merchant_id'],
          //     'waiter_id'   => $this->data['waiter_id'],
          //     'date_created' => $date, 'time' => $date,
          //   );

          // if ($insert_count <= 0)
          // {
          //   if ($this->insertData("{{kot_order}}", $kot_order))
          //   {
          //     $insert_count++;
          //   }
          // }
          //-----End------------KOT Order Table Insertion----------------------

          //-----Start------------Sub Order(Details) Table Insertion----------------------
			Yii::app()->functions->data = "list";
			$food_item   = Yii::app()->functions->getFoodItemLists($this->data['merchant_id']);
			$chef_id     = Yii::app()->functions->getChefId($val['item_id']);
			$kitchen_allocation_id = Yii::app()->functions->get_kitchen_allocation_id($val['item_id']);
			$item_price = explode("|", $val['price']);



			$item_size;
			if(empty($item_price[1]))
			{
				$item_size = 'default';
			}
			else
			{
				$item_size = $item_price[1];
			}

			$cook_rec_val;
			if((isset($item_price[3])) || (empty($item_price[3])))
			{
				$cook_rec_val = '0';
			}
			else
			{
				$cook_rec_val = $item_price[3];
			}



			$addonitem_ingredients = array();
			if ($val['singleSubItem'] != '')
			{
				foreach ($val['singleSubItem'] as $key => $value)
				{
					$addon_category_name1 = Yii::app()->functions->getAddonCategory($key);
					$addonitem_ingredients[$key]['addon_category_id'] = $key;
					$addonitem_ingredients[$key]['addon_category_name'] = $addon_category_name1['subcategory_name'];
					$addonitem_ingredients[$key]['addon_item_id'] = $value['addOn_id'];
					$addonitem_ingredients[$key]['addon_item_name'] = $value['addOn_item'];
					$addonitem_ingredients[$key]['addon_item_qty'] = 1;
					$addonitem_ingredients[$key]['addon_item_status'] = 'not_ready';
					$addonitem_ingredients[$key]['addon_item_ing'] = $value['ingredients'];
				}
			}

			if ($val['multiAddItem'] != '')
			{
				foreach ($val['multiAddItem'] as $k => $v)
				{
					$addon_category_name = Yii::app()->functions->getAddonCategory($v['addcat_id']);
					$addonitem_ingredients[$k]['addon_category_id'] = $v['addcat_id'];
					$addonitem_ingredients[$k]['addon_category_name'] = $addon_category_name['subcategory_name'];
					$addonitem_ingredients[$k]['addon_item_id'] = $v['receipee_id'];
					$addonitem_ingredients[$k]['addon_item_name'] = $v['receipee_name'];
					$addonitem_ingredients[$k]['addon_item_qty'] = $v['receipee_qty'];
					$addonitem_ingredients[$k]['addon_item_status'] = 'not_ready';
					$addonitem_ingredients[$k]['addon_item_ing'] = $v['receipee_ingredients'];
				}
			}

			unset($val_sub_json);
			$val_sub_json[]=$val;

			$gross_total = $val['qty'] * $val['price'];
			$subtotal = $subtotal + $gross_total;

			$sub_order_array = array(
				'order_id'          => (int)$order_last_id,
				'client_id'         => $this->data['client_id'],
				'item_id'           => $val['item_id'],
				'item_name'         => $food_item[$val['item_id']],
				'order_notes'       => $val['notes'],
				'normal_price'      => $item_price[0],
				'discounted_price'  => '0',
				'size'              => $item_size,
				'cooking_rec'       => $cook_rec_val,
				'qty'               => $val['qty'],
				'cooking_ref'       => isset($val['cooking_ref']) ? $val['cooking_ref'] : '',
				'addon'             => isset($val['addon_item']) ? json_encode($val['addon_item']) : '',
				'addon'             => json_encode($val),
				'ingredients'       => isset($val['ingredients']) ? json_encode($val['ingredients']) : '',
				'non_taxable'       => $val['non_taxable'],
            //'addonitem_ingredients' => json_encode($addonitem_ingredients),
				'addonitem_ingredients' => json_encode($val_sub_json),
				'completed_qty'     => 0,
				'gross_total'       => $gross_total,
				'subtotal'          => $subtotal,
				'item_status'       => 'not_ready',
				'item_time'         => $date,
				'process_time'      =>  '' ,
				'kitchen_id'        => $kitchen_allocation_id['kitchen_allocation_id'],
				'deliver_qty'       => '0');

			$this->insertData("{{order_details}}", $sub_order_array);
          //-----End------------Sub Order(Details) Table Insertion----------------------

          //-----Start------------Order KOT Item Table Insertion----------------------
          // $kot_item = array(
          //   'kot_order_id'  => (int)$order_last_id,
          //   'order_id'      => (int)$order_last_id,
          //   'item_id'       => $val['item_id'],
          //   'item_name'     => $food_item[$val['item_id']],
          //   'qty'           => $val['qty'],
          //   'completed_qty' => 0,
          //   'price'         => $item_price[0],
          //   'gross_total'   => $gross_total,
          //   'subtotal'      => $subtotal,
          //   'client_id'     => $this->data['client_id'],
          //   'merchant_id'   => Yii::app()->functions->getMerchantId(),
          //   'item_status'   => 'not_ready',
          //   'item_time'     => $date,
          //   //'cooking_rec'   => $item_price[3],
          //   'cooking_rec'   => isset($item_price[3]) ? $item_price[3] : '0',
          //   'kitchen_id'    => $kitchen_allocation_id['kitchen_allocation_id'],);

          // $this->insertData("{{kot_item}}", $kot_item);
          //-----End-----------Order KOT Item Table Insertion------------------------
		}
        //----- End Foreach array_food_item ---------------------------
		unset($_SESSION['pos_data']);
		unset($_SESSION['kr_item1']);

		$this->code    = 1;
		$this->msg     = 'Order Submited Successfully';
		$this->details = $_SESSION['pos_data'];
	}
      	//----- End if array_food_item ---------------------------
	else
	{
		$this->code = 1;
		$this->msg = 'POS or Cart Data not found';
	}
}
public function update_Order() {
	date_default_timezone_set('Asia/Calcutta');
	$order_id = $this->data['order_id'];
	$item_id = $this->data['item_id'];
	$item_status = $this->data['item_status'];
	$chef_id = $this->data['chef_id'];
	if ($this->data['qty'] != '' || $this->data['qty'] != NULL) {
		$item_qty = $this->data['qty'];
	} else {
		$item_qty = '0';
	}
	$process_time = date("Y-m-d H:i:s");
	$DbExt = new DbExt;
	$data = Yii::app()->functions->update_kot_Item_Tbl($order_id, $item_id, $item_status, $process_time, $item_qty, $chef_id);
	$this->msg = $data;
}
public function update_deliver_Order() {
	date_default_timezone_set('Asia/Calcutta');
	$order_id = $this->data['order_id'];
	$item_id = $this->data['item_id'];
	$item_status = $this->data['item_status'];
	if ($this->data['qty'] != '' || $this->data['qty'] != NULL) {
		$item_qty = $this->data['qty'];
	} else {
		$item_qty = '0';
	}
	$process_time = date("Y-m-d H:i:s");
	$DbExt = new DbExt;
	$data = Yii::app()->functions->update_deliver_kot_Item_Tbl($order_id, $item_id, $item_status, $process_time, $item_qty);
	$this->msg = $data;
}
public function updateOneAddKotItem(){
	date_default_timezone_set('Asia/Calcutta');
	$order_id     = $this->data['order_id'];
	$item_id      = $this->data['item_id'];
	$item_status  = $this->data['item_status'];
	$chef_id      = $this->data['chef_id'];
	if($this->data['qty']!='' || $this->data['qty']!=NULL){
		$item_qty=$this->data['qty'];
	}
	$process_time = date("Y-m-d H:i:s");
	$data     = Yii::app()->functions->update_kot_Item_Tbl_Add_Button($order_id,$item_id,$process_time,$item_qty,$chef_id);
	$this->details    = $data;
}
public function updateDeliverOneAddKotItem() {
	date_default_timezone_set('Asia/Calcutta');
	$order_id = $this->data['order_id'];
	$item_id = $this->data['item_id'];
	$item_status = $this->data['item_status'];
	if ($this->data['qty'] != '' || $this->data['qty'] != NULL) {
		$item_qty = $this->data['qty'];
	}
	$process_time = date("Y-m-d H:i:s");
	$data = Yii::app()->functions->update_deliver_kot_Item_Tbl_Add_Button($order_id, $item_id, $process_time, $item_qty);
	$this->details = $data;
}
public function updateDeliverOneAddKotItem2(){
	date_default_timezone_set('Asia/Calcutta');
	$order_id     = $this->data['order_id'];
	$item_id      = $this->data['item_id'];
	$item_status  = $this->data['item_status'];
	if($this->data['qty']!='' || $this->data['qty']!=NULL){
		$item_qty=$this->data['qty'];
	}
	$process_time = date("Y-m-d H:i:s");
	$data     = Yii::app()->functions->update_deliver_kot_Item_Tbl_Add_Button2($order_id,$item_id,$process_time,$item_qty);
	$this->details    = $data;
}
public function updateOneDeductKotItem(){
	date_default_timezone_set('Asia/Calcutta');
	$order_id     = $this->data['order_id'];
	$item_id      = $this->data['item_id'];
	$item_status  = $this->data['item_status'];
	$chef_id      = $this->data['chef_id'];
	if($this->data['qty']!='' || $this->data['qty']!=NULL){
		$item_qty=$this->data['qty'];
	}
	$process_time = date("Y-m-d H:i:s");
	$data     = Yii::app()->functions->update_kot_Item_Tbl_Deduct_Button($order_id,$item_id,$process_time,$item_qty,$chef_id);
	$this->details    = $data;
}
public function updateDeliverOneDeductKotItem() {
	date_default_timezone_set('Asia/Calcutta');
	$order_id = $this->data['order_id'];
	$item_id = $this->data['item_id'];
	$item_status = $this->data['item_status'];
	if ($this->data['qty'] != '' || $this->data['qty'] != NULL) {
		$item_qty = $this->data['qty'];
	}
	$process_time = date("Y-m-d H:i:s");
	$data = Yii::app()->functions->update_Deliver_kot_Item_Tbl_Deduct_Button($order_id, $item_id, $process_time, $item_qty);
	$this->details = $data;
}
public function UpdateCartKot() {
	date_default_timezone_set('Asia/Calcutta');
	$date = date("Y-m-d H:i:s");
	$floor_id = Yii::app()->functions->getFloorIdFromName($this->data['floor_id']);
	if (isset($this->data['merchant_id'])) {
		$current_merchant_id = $this->data['merchant_id'];
		if (is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1']) >= 1) {
			foreach ($_SESSION['kr_item1'] as $key => $temp_item) {
				if ($temp_item['merchant_id'] != $current_merchant_id) {
					unset($_SESSION['kr_item1'][$key]);
				}
			}
		}
	}
	$user_id = Yii::app()->functions->getMerchantUserId();
	$mer_id = Yii::app()->functions->getMerchantId();
	$subtotal = 0;
	$order = $this->data['order_id'];
	$table_id = $this->data['table_id'];
	$waiter_id = $this->data['waiter_id'];
	$order_type = $this->data['order_type'];
	$pickup_type = $this->data['pickup_type'];
	$client_id = $this->data['c_id'];
	$kot_order_id = $this->data['kot_order_id'];
	$customer_name = $this->data['customer_name'];
	$customer_addr = $this->data['customer_addr'];
	$customer_phone = $this->data['customer_phone'];
	$floor_id = Yii::app()->functions->getFloorIdFromName($this->data['floor_id']);
	if ($kot_order_id) {
		$array = json_decode(json_encode($_SESSION['kr_item1']), true);
		$order_id = Yii::app()->functions->getPosOrderID2($order_type);
		if (!empty($array)) {
			$params_order = array('order_type' => $order_type, 'order_status' => 'Pending', 'client_id' => $client_id, 'merchant_id' => $mer_id, 'floor_id' => $floor_id, 'table_id' => $table_id, 'waiter_id' => $waiter_id, 'customer_name' => $customer_name, 'customer_addr' => $customer_addr, 'customer_phone' => $customer_phone, 'date_created' => $date, 'time' => $order_id['time']);
			$up_order = $this->updateData('{{kot_order}}', $params_order, 'kot_order_id', $kot_order_id);
			$command = Yii::app()->db->createCommand();
			$DbExt = new DbExt;
			if ($up_order) {
				$select = "select completed_qty from {{kot_item}} where order_id='$kot_order_id'";
				$select2 = "select item_id from {{kot_item}} where order_id='$kot_order_id' and item_status='Prepared'";
				$new_item_name = array();
				if ($res = $DbExt->rst($select)) {
					$res2 = $DbExt->rst($select2);
					foreach ($res as $key => $value) {
						$completed_qty[] = $value['completed_qty'];
					}
					foreach ($res2 as $key => $value) {
						$new_item_name['item_id'] = $value['item_id'];
					}
				}
				$query = "DElETE FROM {{kot_item}} WHERE order_id='$kot_order_id' and item_status IS NULL";
				Yii::app()->db->createCommand($query)->query();
			}
			$i = 0;
			foreach ($array as $key => $val) {
				$gross_total = $val['qty'] * $val['price'];
				$subtotal = $subtotal + $gross_total;
				Yii::app()->functions->data = "list";
				$food_item = Yii::app()->functions->getFoodItemLists($mid);
				$fetch_qty[] = Yii::app()->functions->getqty($kot_order_id, $val['item_id']);
				if ($val['item_status'] != "Prepared") {
					$data = array_filter((array)$fetch_qty[$key]);
					$this->details = $data;
					if ($data['item_id'] == $val['item_id']) {
						if ($val['qty'] - $data['qty'] != 0) {
							$params = array('order_id' => $kot_order_id, 'item_id' => $val['item_id'], 'item_name' => $food_item[$val['item_id']], 'qty' => $val['qty'] - $data['qty'], 'completed_qty' => 0, 'price' => $val['price'], 'gross_total' => $gross_total, 'subtotal' => $subtotal, 'client_id' => $client_id, 'merchant_id' => $mer_id, 'item_time' => $date);
							$this->insertData('{{kot_item}}', $params);
							$i++;
						}
					} else {
						$params = array('order_id' => $kot_order_id, 'item_id' => $val['item_id'], 'item_name' => $food_item[$val['item_id']], 'qty' => $val['qty'], 'completed_qty' => 0, 'price' => $val['price'], 'gross_total' => $gross_total, 'subtotal' => $subtotal, 'client_id' => $client_id, 'merchant_id' => $mer_id, 'item_time' => $date);
						$this->insertData('{{kot_item}}', $params);
						$i++;
					}
				}
			}
		}
	}
	unset($_SESSION['kr_item1']);
	$this->code = Yii::app()->functions->code;
	$this->msg = "Kot Order Update";
}
public function DeleteItemId() {
	$order_id = $this->data['order_id'];
	$item_id = $this->data['item_id'];
	$DbExt = new DbExt;
	$query = "select order_id from {{kot_item}} where order_id='$order_id'";
	$res = $DbExt->rst($query);
	$this->details = count($res);
	if (count($res) == 1) {
		$data = Yii::app()->functions->DeleteId_kot_Item_Tbl($order_id);
		if ($data == true) {
			$data_item = Yii::app()->functions->DeleteId_kot_order_Tbl($order_id);
		}
		$this->msg = "Deleted Order";
	} else {
		foreach ($res as $key => $value) {
			$data = Yii::app()->functions->DeleteId_kot_item($value['order_id'], $item_id);
			$this->details = $data;
			$this->msg = "Deleted Item";
		}
	}
}
public function sendCookOrder() {
	$chef_id = $this->data['chef_id'];
	$order_id = $this->data['order_id'];
	$order_status = $this->data['order_status'];
	$order_data = json_decode(stripslashes($this->data['order_data']));
	$status = array();
	foreach ($order_data as $key => $status_value) {
		$order_status_value;
		$status['item_status'][$key] = $status_value->item_status;
		if (in_array("accept", $status['item_status'])) {
			$order_status_value = "on_going";
		} else {
			$order_status_value = "order_ready";
		}
		$cook_data = Yii::app()->functions->inPreparation_Item_ByChef($chef_id, $order_id, $order_status_value, $status_value->item_id, $status_value->item_status);
		$this->details = $cook_data;
	}
}
public function Get_Selected_Floor_Tables(){
	$selected_floor_id = $this->data['selected_floor_id'];
	$merchant_id      = Yii::app()->functions->getMerchantId();
	$List_Tables_Array = Yii::app()->functions->getListSelectedFloorTables($selected_floor_id,$merchant_id);
	$this->code=1;
	$this->details = $List_Tables_Array;
}
public function Search_Order_By_Waiter_Id(){
	$waiter_id   = $this->data['waiter_id'];
	$merchant_id = Yii::app()->functions->getMerchantId();
	$order_item_array=Yii::app()->functions->get_Order_Waiter_ScreenWise($waiter_id,$merchant_id);
	if(is_array($order_item_array) && count($order_item_array)>=1){
		$this->code    = 1;
		$this->msg     = '';
		$this->details = $order_item_array;
	}else{
		$this->code    = 2;
		$this->msg     = '';
		$this->details = false;
	}
}
public function Search_Kitchen_Item_By_Id()
{
	$kitchen_id=$this->data['kitchen_id'];
	$merchant_id=Yii::app()->functions->getMerchantId();
	$kitchen_item_array=Yii::app()->functions->getOrder_Kitchen_ScreenWise($kitchen_id,$merchant_id);
	$this->code=1;
	$this->msg="Get SQL Query";
	$this->details = $kitchen_item_array;
}

public function Search_Food_Item_By_Name()
{
	$food_item_name  = $this->data['food_item_name'];
	$merchant_id     = Yii::app()->functions->getMerchantId();
	$food_item_array = Yii::app()->functions->getFoodItemByName($food_item_name,false,$merchant_id);
	if(is_array($food_item_array) && count($food_item_array)>=1)
	{
		$this->code      = 1;
		$this->msg      = 1;
		$this->details   = $food_item_array;
	}
	else
	{
		$this->code      = 2;
		$this->msg      = 'not found you search item';
		$this->details   = null;
	}
}

public function Fetch_Category_Wise_FoodItem()
{
	$food_category_id=$this->data['food_category_id'];
	$merchant_id=Yii::app()->functions->getMerchantId();
	$food_item_array=Yii::app()->functions->getItemByCategory($food_category_id,false,$merchant_id);
	$this->code=1;
	$this->details = $food_item_array;
}

public function inPreparation()
{
	$chef_id      = $this->data['chef_id'];
	$order_id     = $this->data['order_id'];
	$order_status = $this->data['order_status'];
	$item_id      = $this->data['item_id'];
	$item_status  = $this->data['item_status'];
	$status_data    = Yii::app()->functions->checkTableOrderStatus($order_id);
	$status = array();
	$order_status_value;
	foreach ($status_data as $key => $status_value) {
		$status['item_status'][$key]  = $status_value['item_status'];
	}
	if(in_array( "accept" ,$status['item_status'])){
		$order_status_value = "on_going";
	}
	else{
		$order_status_value = "order_ready";
	}
	$cook_data = Yii::app()->functions->inPreparation_Item_ByChef($chef_id,$order_id,$order_status_value,$item_id,$item_status);
	if($cook_data == true){
		$this->code    = 1;
		$this->msg     = "Item Preparing";
		$this->details = $cook_data ;
	}
	else{
		$this->code    = 0;
		$this->msg     = "Falied";
		$this->details = $cook_data;
	}
}
public function AssignToChef(){
	$order_id      = $this->data['order_id'];
	$item_id       = $this->data['item_id'];
	$fetch_chef_id=Yii::app()->functions->get_chef_id($item_id);
	$data  = Yii::app()->functions->Update_kot_item($order_id,$item_id,$fetch_chef_id['chef_id']);
	$this->details = $data;
	$this->msg     = "AssignToChef";
}
public function DeleteKotTBL(){
	$order_id = $this->data['order_id'];
	$DbExt    = new DbExt;
	$data     = Yii::app()->functions->DeleteId_kot_Item_Tbl($order_id);
	if($data){
		$data_item = Yii::app()->functions->DeleteId_kot_order_Tbl($order_id);
		$this->details = $data_item;
		$this->code    = 1;
		$this->msg     = "DElETE ORDER";
	}
}
public function By_Waiter_Item_Click(){
	$DbExt   = new DbExt;
	$merchant_id  = Yii::app()->functions->getMerchantId();
	$order_id     = $this->data['order_id'];
	$item_id      = $this->data['item_id'];
	$kot_item_id  = $this->data['kot_item_id'];
	$order_status = $this->data['order_status'];
	$item_status  = $this->data['item_status'];
	$Updated_Order = Yii::app()->functions->By_Waiter_Item_Click_Fun($order_id,$item_id,$kot_item_id,$order_status,$item_status);
	if($Updated_Order){
		$this->details = $Updated_Order;
		$this->code    = 1;
		$this->msg     = "Order Served Successful";
	}
}
public function On_Kitchen_Item_Click()
{
	$DbExt=new DbExt;
	$merchant_id=Yii::app()->functions->getMerchantId();
	$order_id=$this->data['order_id'];
	$item_id=$this->data['item_id'];
	$order_detail_id=$this->data['order_detail_id'];
	$order_status=$this->data['order_status'];
	$item_status=$this->data['item_status'];

	$food_category=$this->data['food_category'];
	$addon_id=$this->data['addon_id'];
	$combo_id=$this->data['combo_id'];

	$Updated_Data = Yii::app()->functions->On_Kitchen_Item_Click_Fun($order_id,$item_id,$order_detail_id,$order_status,$item_status,$food_category,$addon_id,$combo_id);

	if($Updated_Data)
	{
		$this->code    = 1;
		$this->msg     = "Update Successful";
		$this->details = $Updated_Data;
	}
}
public function On_Kitchen_Item_AddOn_Click()
{
	$DbExt=new DbExt;
	$merchant_id=Yii::app()->functions->getMerchantId();
	$order_id=$this->data['order_id'];
	$item_id=$this->data['item_id'];
	$kot_item_id=$this->data['kot_item_id'];
	$order_status=$this->data['order_status'];
	$item_status=$this->data['item_status'];
	$order_detail_id=$this->data['order_detail_id'];
	$addon_id=$this->data['addon_id'];
	$addon_status=$this->data['addon_status'];

	$Updated_Data = Yii::app()->functions->On_Kitchen_Item_AddOn_Click_Fun($order_id,$item_id,$kot_item_id,$order_status,$item_status,$order_detail_id,$addon_id,$addon_status);

	if($Updated_Data)
	{
		$this->code    = 1;
		$this->msg     = "AddOn Updated";
		$this->details = $Updated_Data;
	}
}
public function Order_Delete_fun()
{
	$DbExt=new DbExt;
	$merchant_id=Yii::app()->functions->getMerchantId();
      /*$order_id=$this->data['order_id'];
      $stmt_1="delete from {{order}} where order_id='$order_id' and merchant_id='$merchant_id'";
      $stmt_2="delete from {{order_details}} where order_id='$order_id'";
      $stmt_3="delete from {{kot_order}} where order_id='$order_id' and merchant_id='$merchant_id'";
      $stmt_4="delete from {{kot_item}} where order_id='$order_id' and merchant_id='$merchant_id'";
      $this->qry($stmt_1);
      $this->qry($stmt_2);
      $this->qry($stmt_3);
      $this->qry($stmt_4);*/
      $this->code=1;
      $this->msg=Yii::t("defaualt","success");
  }
  public function Get_Updated_Session_Val(){
  	$client_session_data = json_decode(json_encode($_SESSION['pos_data']), true);
  	$cart_session_data   = json_decode(json_encode($_SESSION['kr_item1']), true);

  	if(empty($client_session_data)){
  		$this->code = 0;
  		$this->msg  = 'Customer Detail Not Found';
  	}
  	else if(empty($cart_session_data)){
  		$this->code = 0;
  		$this->msg  = 'Cart Items Not Found';
  	}
  	else if(!empty($client_session_data)){
  		$this->code    = 1;
  		$this->details = $client_session_data;
  	}
  	else if(!empty($cart_session_data)){
  		$this->code    = 1;
  		$this->details = $client_session_data;
  	}
  }
    /*public function SelectIngridentsFromReceipee()
    {
      $rec_id=$this->data['rec_id'];
      $DbExt    = new DbExt;
      if($rec_id){
        $data_receipee=Yii::app()->functions->SelectIngridentsFromReceipee($rec_id);
        if($data_receipee){
          $this->code    = 1;
          $this->msg     = $rec_id;
          $this->details = $data_receipee;
        }
        else{
          $this->code    = 2;
          $this->msg     = 'Not found Recipe optional Ingredients ';
          $this->details = '';
        }
      }
      else
      {
        $this->code    = 2;
        $this->msg     = 'not found recipe';
        $this->details = '';
      }
  } */

  public function getSizeCookingRecp(){
  	$new_size_list = '';
  	$size_list     = Yii::app()->functions->getSizeList(Yii::app()->functions->getMerchantID());
  	$receipt_list  = Yii::app()->functions->CookingRec(true);
  	if(is_array($size_list) && count($size_list)>=1){
  		foreach ($size_list as $size_id=>$size_name) {
  			$new_size_list[$size_id]['size_id']   = $size_name['size_id'];
  			$new_size_list[$size_id]['size_name'] = $size_name['size_name'];
  		}
  	}

  	$this->code    = $receipt_list;
  	$this->msg     = "Load Size list";
  	$this->details = $new_size_list;
  }
  public function deletePosItem(){
  	if (isset($_SESSION['kr_item1'][$this->data['row']])){
  		if (isset($_SESSION['kr_item1'][$this->data['row']]['row_api_id'])){
  			$row_api_id=$_SESSION['kr_item1'][$this->data['row']]['row_api_id'];
  			$ApiFunctions=new ApiFunctions;
  			$ApiFunctions->deleteItemFromCart($row_api_id);
  		}
  		unset($_SESSION['kr_item1'][$this->data['row']]);
  	}
  	$this->code=1;
  	$this->msg="";
  }
  public function UpdateIngridentsFromCart() {
  	$item_id = $this->data['item_id'];
  	$functionsstock = new FunctionsStock();
  	$mid = Yii::app()->functions->getMerchantId();
  	$cooking_rec = $functionsstock->FetchCookingReceipee($item_id, $mid);

  	foreach ($cooking_rec as $k2 => $value) {
  		foreach ($value as $k99 => $v) {

  			$used_qty = $functionsstock->FetchBaseIngridents1($v, $mid);
  		}
  	}
  	foreach ($used_qty as $k => $value) {
  		$ing_id = $value['ingredients'];

  		$dr1 = "Select used_qty from {{ingredients}} where ingredients_id='$ing_id' and merchant_id='$mid'";
  		$rt1 = Yii::app()->db->createCommand($dr1)->queryAll();
  		$mul_qty = 0;
  		$dr = "UPDATE {{ingredients}} SET used_qty='$mul_qty' where ingredients_id='$ing_id' and merchant_id='$mid'";
  		Yii::app()->db->createCommand($dr)->execute();
  	}
  	$this->msg = "";
  	$this->code = 1;
  }
  public function deletePosKOTItem(){
  	$DbExt=new DbExt;
  	$mer_id=Yii::app()->functions->getMerchantId();
  	$item_id=$this->data['item_id'];
  	$order_id=$this->data['kot_order_id'];
  	$stmt="delete from {{kot_item}}  where order_id='$order_id' and item_id='$item_id'";
  	$this->qry($stmt);
  	$this->code=1;
  	$this->msg=Yii::t("defaualt","success");
  }

  public function deleteItemPOS(){
  	if ( isset($_SESSION['kr_item1'][$this->data['row']])){
        //if (is_numeric($row_api_id)){
  		if (isset($_SESSION['kr_item1'][$this->data['row']]['row_api_id'])){
  			$row_api_id=$_SESSION['kr_item1'][$this->data['row']]['row_api_id'];
  			$ApiFunctions=new ApiFunctions;
  			$ApiFunctions->deleteItemFromCart($row_api_id);
  		}
  		unset($_SESSION['kr_item1'][$this->data['row']]);
  	}
  	$this->code=1;
  	$this->msg="";
  	$this->details=$_SESSION['kr_item1'];
  }
  public function kotItem(){
  	$DbExt=new DbExt;
  	$mer_id=Yii::app()->functions->getMerchantId();
  	$item=$this->data['item_id'];
  	$order=$this->data['order_id'];
  	$c_qty=$this->data['completed_qty'];
  	$t_qty=$this->data['total_qty'];
  	date_default_timezone_set('Asia/Kolkata');
  	$time=date('Y-m-d H:i:s');
  	$select="select * from {{kot_item}} where order_id='$order' and kot_order_id='$item'";
  	if ($res=$DbExt->rst($select)){
  		foreach ($res as $key => $value){
  			$completed_qty=$value['completed_qty'];
  			$qty=$value['qty'];
  		}
  	}
  	$final_completed_qty=$completed_qty + $c_qty;
  	$remaining_qty=$t_qty - $final_completed_qty;
  	if($remaining_qty==0){
  		$stmt="UPDATE {{kot_item}} SET item_status='Ready TO Serve',process_time='$time',completed_qty='$final_completed_qty' where order_id='$order' and kot_order_id='$item' ";
  		$this->qry($stmt);
  	}
  	else{
  		$stmt="UPDATE {{kot_item}} SET process_time='$time',completed_qty='$final_completed_qty' where order_id='$order' and kot_order_id='$item' ";
  		$this->qry($stmt);
  	}
  	$this->code=1;
  	$this->msg=Yii::t("defaualt","success");

  }
  public function kotdeductItem() {
  	$DbExt=new DbExt;
  	$mer_id=Yii::app()->functions->getMerchantId();
  	$item=$this->data['item_id'];
  	$order=$this->data['order_id'];
  	$c_qty=$this->data['completed_qty'];
  	$t_qty=$this->data['total_qty'];
  	$remaining_qty=$t_qty - $c_qty;
  	date_default_timezone_set('Asia/Kolkata');
  	$time=date('Y-m-d H:i:s');
  	$select="select * from {{kot_item}} where order_id='$order' and kot_order_id='$item'";
  	if ($res=$DbExt->rst($select)){
  		foreach ($res as $key => $value) {
  			$completed_qty=$value['completed_qty'];
  		}
  	}
  	$final_completed_qty=$completed_qty - $c_qty;
  	if($completed_qty==0)
  	{

  	}
  	else{
  		$stmt="UPDATE {{kot_item}} SET process_time='$time',completed_qty='$final_completed_qty' where order_id='$order' and kot_order_id='$item' ";
  		$this->qry($stmt);
  	}
  	$this->code=1;
  	$this->msg=Yii::t("defaualt","success");
  }
  public function kotCancelItem(){
  	$item=$this->data['item_id'];
  	$order=$this->data['order_id'];
  	$stmt="delete from {{kot_item}}  where order_id='$order' and kot_order_id='$item'";
  	$this->qry($stmt);
  	$this->code=1;
  	$this->msg=Yii::t("defaualt","success");
  }
  public function Get_Fooditem_Avail_Ajax()
  {
  	$clicked_item_id   = $this->data['clicked_item_id'];
  	$clicked_recipe_id = $this->data['clicked_recipe_id'];
  	$ingredients_array = Yii::app()->functions->Get_Fooditem_Avail_Func($clicked_item_id,$clicked_recipe_id);
  	$this->code=1;
  	$this->details = $ingredients_array;
  }

  public function customerPasscodeCheck()
  {
  	$getPassCode_Deta = Yii::app()->functionsaddon->checkEnteredPasscodeFun($this->data['verified_by'],$this->data['code'],$this->data['var_value'],$this->data['var_type']);

  	if($getPassCode_Deta)
  	{
  		require_once 'order_type_pos.php';
  	}
  	else
  	{
  		$this->code    = 1;
  		$this->msg     = Yii::t("default","Invalid Mobile OTP.");
  		$this->details = $getPassCode_Deta;
  	}
  }

  public function CustomerContactSearch()
  {
  	$customer_contact_no = $this->data['customer_contact_no'];
  	$food_item_array=Yii::app()->functions->getCustomerContactData($customer_contact_no);
  	$this->code=1;
  	$this->details = $food_item_array;
  }

  public function kotDelete()
  {
  	$item=$this->data['item_id'];
  	$order=$this->data['order_id'];
  	$stmt="delete from {{kot_order}}  where kot_order_id='$order' ";
  	$this->qry($stmt);
  	$this->code=1;
  	$this->msg=Yii::t("defaualt","success");
  }

  public function placeOrder2()
  {
  	$mtid = isset($_SESSION['kr_merchant_id']) ? $_SESSION['kr_merchant_id'] : '';
  	if (empty($mtid)) {
  		$this->msg = t("Merchant ID is missing");
  		return;
  	}
          // set merchant timezone
  	$mt_timezone = Yii::app()->functions->getOption("merchant_timezone", $mtid);
  	if (!empty($mt_timezone)) {
  		Yii::app()->timeZone = $mt_timezone;
  	}
  	/*CHECK IF CLOSING TIME ALREADY*/
  	$order_delivery_date = isset($_SESSION['kr_delivery_options']['delivery_date']) ? $_SESSION['kr_delivery_options']['delivery_date'] : '';
  	if (!empty($order_delivery_date)) {
  		$order_delivery_date = strtolower(date("Y-m-d", strtotime($order_delivery_date)));
  	}
  	$enabled_merchant_check_closing_time = getOptionA('enabled_merchant_check_closing_time');
  	$full_delivery_date = $_SESSION['kr_delivery_options']['delivery_date'] . " " . $_SESSION['kr_delivery_options']['delivery_time'];
  	if (!empty($order_delivery_date) && $enabled_merchant_check_closing_time == 1) {
  		$delivery_date = strtolower(date("D", strtotime($order_delivery_date)));
  		if (!empty($_SESSION['kr_delivery_options']['delivery_time'])) {
  			$delivery_time = date('h:i A', strtotime($full_delivery_date));
  		} else $delivery_time = date('h:i A', strtotime(date('c')));

  		if (!Yii::app()->functions->isMerchantOpenTimes($mtid, $delivery_date, $delivery_time)) {
  			$this->msg = t("Sorry but merchant is already close");
  			return;
  		}


  	}
  	/*check if merchant has enabled Order sms verification*/
  	if (isset($this->data['client_order_sms_code'])) {
  		if (!empty($this->data['client_order_sms_code'])) {
  			if (!FunctionsK::validateOrderSMSCode($this->data['contact_phone'], $this->data['client_order_sms_code'], $this->data['client_order_session'])) {
  				$this->msg = t("Sorry but you have input invalid order sms code");
  				return;
  			}
  		}
  	}
  	/** re-check delivery address */
  	if ($this->data['delivery_type'] == "delivery") {

  		if (!FunctionsV3::isSearchByLocation()) {
  			if (!FunctionsV3::reCheckDelivery($mtid, $this->data)) {
  				$mt_delivery_miles = getOption($mtid, 'merchant_delivery_miles');
  				$distance_type = FunctionsV3::getMerchantDistanceType($mtid);
  				$unit = $distance_type == "M" ? t("miles") : t("kilometers");
  				$this->msg = t("Sorry but this merchant delivers only with in ") . $mt_delivery_miles . " $unit";
  				return;
  			}
  		}
  	}
  	/** re-check delivery address */
  	/*guest checkout*/
  	if (isset($this->data['is_guest_checkout'])) {
  		$Validator = new Validator;
  		if (empty($this->data['email_address'])) {
  			$this->data['email_address'] = str_replace(" ", "_", $this->data['first_name']) . Yii::app()->functions->generateRandomKey() . "@" . $_SERVER['HTTP_HOST'];
  		}
  		$guest_exist = false;
  		if ($res_check = Yii::app()->functions->isClientExist($this->data['email_address'])) {
  			if ($res_check['is_guest'] == 2) {
  				$this->msg = t("Sorry but your email address already exist in our records.");
  				return;
  			} else $guest_exist = true;
  		}
  		$this->data['password'] = isset($this->data['password']) ? $this->data['password'] : '';
  		if (empty($this->data['password'])) {
  			$this->data['password'] = Yii::app()->functions->generateRandomKey();
  		}
  		/*check if email address is blocked*/
  		if (FunctionsK::emailBlockedCheck($this->data['email_address'])) {
  			$this->msg = t("Sorry but your email address is blocked by website admin");
  			return;
  		}
  		if (FunctionsK::mobileBlockedCheck($this->data['contact_phone'])) {
  			$this->msg = t("Sorry but your mobile number is blocked by website admin");
  			return;
  		}
  		$functionk = new FunctionsK();
  		$params = array(
  			'first_name' => $this->data['first_name'],
  			'last_name' => $this->data['last_name'],
  			'email_address' => $this->data['email_address'],
  			'password' => md5($this->data['password']),
  			'street' => $this->data['street'],
  			'city' => $this->data['city'],
  			'state' => $this->data['state'],
  			'zipcode' => $this->data['zipcode'],
  			'contact_phone' => $this->data['contact_phone'],
  			'location_name' => $this->data['location_name'],
  			'date_created' => FunctionsV3::dateNow(),
  			'ip_address' => $_SERVER['REMOTE_ADDR'],
  			'contact_phone' => $this->data['contact_phone'],
  			'is_guest' => 1);
  		if ($guest_exist) {
  			unset($params['date_created']);
  			if ($this->updateData("{{client}}", $params, 'client_id', $res_check['client_id'])) {
  				Yii::app()->functions->clientAutoLogin($this->data['email_address'], $this->data['password']);
  			} else $Validator->msg[] = t("Something went wrong during processing your request. Please try again later.");
  		} else {
  			if ($this->insertData("{{client}}", $params)) {
  				Yii::app()->functions->clientAutoLogin($this->data['email_address'], $this->data['password']);
  			} else $Validator->msg[] = t("Something went wrong during processing your request. Please try again later.");
  		}
  		if (!$Validator->validate()) {
  			$this->msg = $Validator->getErrorAsHTML();
  			return;
  		}
  	}
  	/*guest checkout*/
  	$this->data['merchant_id'] = $_SESSION['kr_merchant_id'];
  	$default_order_status = Yii::app()->functions->getOption("default_order_status", $_SESSION['kr_merchant_id']);
  	$order_item = $_SESSION['kr_item'];
  	if (is_array($order_item) && count($order_item) >= 1) {

  		/** card fee condition */
  		$card_fee = '';
  		switch ($this->data['payment_opt']) {
  			case "pyp":
  			if (FunctionsV3::isMerchantPaymentToUseAdmin($this->data['merchant_id'])) {
  				$card_fee = Yii::app()->functions->getOptionAdmin('admin_paypal_fee');
  			} else {
  				$card_fee = Yii::app()->functions->getOption('merchant_paypal_fee', $this->data['merchant_id']);
  			}
  			break;
  			default:
  			break;
  		}
  		if (!empty($card_fee) && $card_fee >= 0.1) {
  			$this->data['card_fee'] = $card_fee;
  		}
  		/** end card fee */
  		Yii::app()->functions->displayOrderHTML($this->data, $_SESSION['kr_item']);
  		if (Yii::app()->functions->code == 1) {
  			/*ITEM TAXABLE*/
  			$apply_tax = 0;
  			if (!empty($mtid)) {
  				$apply_tax = getOption($mtid, 'merchant_apply_tax');
  				$tax_set = FunctionsV3::getMerchantTax($mtid);
  				if ($apply_tax == 1 && $tax_set > 0) {
  					Yii::app()->functions->details['raw'] = $_SESSION['cart_item_tax_pos'];
  				}
  			}
  			$raw = Yii::app()->functions->details['raw'];
  			if (is_array($raw) && count($raw) >= 1) {
  				$params = array(
  					'merchant_id' => $this->data['merchant_id'],
  					'client_id' => Yii::app()->functions->getClientId(),
  					'json_details' => json_encode($order_item),
  					'trans_type' => isset($_SESSION['kr_delivery_options']['delivery_type']) ? $_SESSION['kr_delivery_options']['delivery_type'] : '',
  					'payment_type' => isset($this->data['payment_opt']) ? $this->data['payment_opt'] : '',
  					'sub_total' => isset($raw['total']['subtotal']) ? $raw['total']['subtotal'] : '',
  					'tax' => is_numeric($raw['total']['tax']) ? $raw['total']['tax'] : 0,
  					'taxable_total' => isset($raw['total']['taxable_total']) ? $raw['total']['taxable_total'] : '',
  					'total_w_tax' => isset($raw['total']['total']) ? $raw['total']['total'] : '',
  					'delivery_charge' => isset($raw['total']['delivery_charges']) ? $raw['total']['delivery_charges'] : '',
  					'delivery_date' => isset($_SESSION['kr_delivery_options']['delivery_date']) ? $_SESSION['kr_delivery_options']['delivery_date'] : '',
  					'delivery_time' => isset($_SESSION['kr_delivery_options']['delivery_time']) ? $_SESSION['kr_delivery_options']['delivery_time'] : '',
  					'delivery_asap' => isset($_SESSION['kr_delivery_options']['delivery_asap']) ? $_SESSION['kr_delivery_options']['delivery_asap'] : '',
  					'date_created' => FunctionsV3::dateNow(),
  					'ip_address' => $_SERVER['REMOTE_ADDR'],
  					'delivery_instruction' => isset($this->data['delivery_instruction']) ? $this->data['delivery_instruction'] : '',
  					'cc_id' => isset($this->data['cc_id']) ? $this->data['cc_id'] : '',
  					'order_change' => isset($this->data['order_change']) ? str_replace(",", '', $this->data['order_change']) : '',
  					'payment_provider_name' => isset($this->data['payment_provider_name']) ? $this->data['payment_provider_name'] : '',
  					'apply_food_tax' => $apply_tax);
  				/*FIXED ORDER STATUS*/
  				if ($this->data['payment_opt'] == "cod" || $this->data['payment_opt'] == "pyr" || $this->data['payment_opt'] == "ccr" || $this->data['payment_opt'] == "ocr")
  				{
  					if (!empty($default_order_status))
  					{
  						$params['status'] = $default_order_status;
  					}
  					else $params['status'] = "pending";
  				}
  				else $params['status'] = initialStatus();

  				if ($this->data['payment_opt'] == "obd")
  				{
  					$params['status'] = "pending";
  				}
  				/*PROMO*/
  				if (isset($raw['total']['discounted_amount'])) {
  					if ($raw['total']['discounted_amount'] >= 0.1) {
  						$params['discounted_amount'] = $raw['total']['discounted_amount'];
  						$params['discount_percentage'] = $raw['total']['merchant_discount_amount'];
  					}
  				}
  				/*VOUCHER*/
  				$has_voucher = false;
  				if (isset($_SESSION['voucher_code'])) {
  					if (is_array($_SESSION['voucher_code'])) {
  						$params['voucher_amount'] = $_SESSION['voucher_code']['amount'];
  						$params['voucher_code'] = $_SESSION['voucher_code']['voucher_name'];
  						$params['voucher_type'] = $_SESSION['voucher_code']['voucher_type'];
  						$has_voucher = true;
  					}
  				}
  				/** add tips */
  				$params['cart_tip_percentage'] = $raw['total']['cart_tip_percentage'];
  				$params['cart_tip_value'] = $raw['total']['tips'];

  				/*Commission*/
  				if (Yii::app()->functions->isMerchantCommission($this->data['merchant_id'])) {
  					$admin_commision_ontop = Yii::app()->functions->getOptionAdmin('admin_commision_ontop');
  					if ($com = Yii::app()->functions->getMerchantCommission($this->data['merchant_id'])) {
  						$params['percent_commision'] = $com;
  						$params['total_commission'] = ($com / 100) * $params['total_w_tax'];
  						$params['merchant_earnings'] = $params['total_w_tax'] - $params['total_commission'];
  						if ($admin_commision_ontop == 1) {
  							$params['total_commission'] = ($com / 100) * $params['sub_total'];
  							$params['commision_ontop'] = $admin_commision_ontop;
  							$params['merchant_earnings'] = $params['sub_total'] - $params['total_commission'];
  						}
  					}
  					/** check if merchant commission is fixed  */
  					$merchant_com_details = Yii::app()->functions->getMerchantCommissionDetails($this->data['merchant_id']);
  					if ($merchant_com_details['commision_type'] == "fixed") {
  						$params['percent_commision'] = $merchant_com_details['percent_commision'];
  						$params['total_commission'] = $merchant_com_details['percent_commision'];
  						$params['merchant_earnings'] = $params['total_w_tax'] - $merchant_com_details['percent_commision'];
  						$params['commision_type'] = 'fixed';
  						if ($admin_commision_ontop == 1) {
  							$params['merchant_earnings'] = $params['sub_total'] - $merchant_com_details['percent_commision'];
  						}
  					}
  				}
  				/** end commission condition*/
                      // fixed packaging by saving the packaging charge to db
  				$merchant_packaging_charge = Yii::app()->functions->getOption('merchant_packaging_charge', $mtid);
  				if ($merchant_packaging_charge > 0) {
  					$params['packaging'] = $merchant_packaging_charge;
  					/** if packaging is incremental*/
  					if (Yii::app()->functions->getOption("merchant_packaging_increment", $mtid) == 2) {
  						$total_cart_item = 0;
  						foreach ($raw['item'] as $cart_item_x) {
  							$total_cart_item+= $cart_item_x['qty'];
  						}
  						$params['packaging'] = $total_cart_item * $merchant_packaging_charge;
  					}
  				}
  				/** card fee */
  				if (!empty($card_fee) && $card_fee >= 0.1) {
  					$params['card_fee'] = $card_fee;
  				}
  				/*if has address book selected*/
  				if (isset($this->data['address_book_id'])) {
  					if ($address_book = Yii::app()->functions->getAddressBookByID($this->data['address_book_id'])) {
  						$this->data['street'] = $address_book['street'];
  						$this->data['city'] = $address_book['city'];
  						$this->data['state'] = $address_book['state'];
  						$this->data['zipcode'] = $address_book['zipcode'];
  						$this->data['location_name'] = $address_book['location_name'];
  					}
  				}
  				$country_code = '';
  				$country_name = '';
  				if (Yii::app()->functions->getOptionAdmin('website_enabled_map_address') == 2) {
  					if (isset($this->data['map_address_toogle'])) {
  						if ($this->data['map_address_toogle'] == 2) {

  							$geo_res = FunctionsV3::latToAdress($this->data['map_address_lat'], $this->data['map_address_lng']);
  							if ($geo_res) {
  								$this->data['street'] = isset($geo_res['address']) ? $geo_res['address'] . " " : '';
  								$this->data['city'] = isset($geo_res['city']) ? $geo_res['city'] : '';
  								$this->data['state'] = isset($geo_res['state']) ? $geo_res['state'] : '';
  								$this->data['zipcode'] = isset($geo_res['zip']) ? $geo_res['zip'] : '';
  								$country_code = isset($geo_res['country_code']) ? $geo_res['country_code'] : '';
  								$country_name = isset($geo_res['country']) ? $geo_res['country'] : '';
  							} else {
  								$this->msg = t("Sorry but something wrong when geocoding your address");
  								return false;
  							}
  						}
  					}
  				}

  				/** check if item is taxable*/
  				if (Yii::app()->functions->getOption("merchant_tax_charges", $mtid) == 2)
  				{
  					$params['donot_apply_tax_delivery'] = 2;
  				}

  				/*POINTS PROGRAM*/
  				if (FunctionsV3::hasModuleAddon("pointsprogram"))
  				{
  					if (isset($_SESSION['pts_redeem_amt'])) {
  						$params['points_discount'] = $_SESSION['pts_redeem_amt'];
  					}
  				}
  				$params['order_id_token'] = FunctionsV3::generateOrderToken();
  				$params['dinein_number_of_guest'] = isset($this->data['dinein_number_of_guest']) ? $this->data['dinein_number_of_guest'] : '';
  				$params['dinein_special_instruction'] = isset($this->data['dinein_special_instruction']) ? $this->data['dinein_special_instruction'] : '';

  				if ($params['cc_id'] == "undefined") {
  					$params['cc_id'] = 0;
  				}
  				if (!is_numeric($params['order_change'])) {
  					$params['order_change'] = 0;
  				}
  				if (!is_numeric($params['apply_food_tax'])) {
  					$params['apply_food_tax'] = 0;
  				}
  				if (!is_numeric($params['cart_tip_percentage'])) {
  					$params['cart_tip_percentage'] = 0;
  				}
  				if (!is_numeric($params['cart_tip_value'])) {
  					$params['cart_tip_value'] = 0;
  				}

  				if ($this->insertData("{{order}}", $params)) {
  					$order_id = Yii::app()->db->getLastInsertID();
  					/*POINTS PROGRAM*/
  					if (!isset($this->data['is_guest_checkout'])) {
  						if (FunctionsV3::hasModuleAddon("pointsprogram")) {
  							PointsProgram::saveEarnPoints(isset($_SESSION['pts_earn']) ? $_SESSION['pts_earn'] : '', Yii::app()->functions->getClientId(), $this->data['merchant_id'], $order_id, $this->data['payment_opt']);
  							if (isset($_SESSION['pts_redeem_points'])) {
  								PointsProgram::saveExpensesPoints($_SESSION['pts_redeem_points'], $_SESSION['pts_redeem_amt'], Yii::app()->functions->getClientId(), $this->data['merchant_id'], $order_id, $this->data['payment_opt']);
  							}
  						}
  					}
  					/** add delivery address */
  					if ($this->data['delivery_type'] == "delivery") {
  						$params_address = array('order_id' => $order_id, 'client_id' => Yii::app()->functions->getClientId(), 'street' => isset($this->data['street']) ? $this->data['street'] : '', 'city' => isset($this->data['city']) ? $this->data['city'] : '', 'state' => isset($this->data['state']) ? $this->data['state'] : '', 'zipcode' => isset($this->data['zipcode']) ? $this->data['zipcode'] : '', 'location_name' => isset($this->data['location_name']) ? $this->data['location_name'] : '', 'country' => Yii::app()->functions->adminCountry(), 'date_created' => FunctionsV3::dateNow(), 'ip_address' => $_SERVER['REMOTE_ADDR'], 'contact_phone' => $this->data['contact_phone']);
  						if (!empty($country_name)) {
  							$params_address['country'] = $country_name;
  						}
  						if (isset($this->data['map_address_lat'])) {
  							$params_address['google_lat'] = $this->data['map_address_lat'];
  						}
  						if (isset($this->data['map_address_lng'])) {
  							$params_address['google_lng'] = $this->data['map_address_lng'];
  						}
  						if (isset($geo_res)) {
  							if (isset($geo_res['formatted_address'])) {
  								$params_address['formatted_address'] = $geo_res['formatted_address'];
  							}
  						}
  						if (isset($this->data['area_name'])) {
  							$params_address['area_name'] = $this->data['area_name'];
  						}
  						$this->insertData("{{order_delivery_address}}", $params_address);
  						/** quick update mobile*/
  						$params_mobile = array('contact_phone' => $this->data['contact_phone'], 'location_name' => isset($this->data['location_name']) ? $this->data['location_name'] : '');
  						$this->updateData("{{client}}", $params_mobile, 'client_id', Yii::app()->functions->getClientId());
  					}
  					/** save to address book*/
  					if (!isset($this->data['saved_address'])) {
  						$this->data['saved_address'] = '';
  					}
  					if ($this->data['saved_address'] == 2) {
  						$sql_up = "UPDATE {{address_book}}
  						SET as_default='1'
  						";
  						$this->qry($sql_up);
  						$params_i = array('client_id' => Yii::app()->functions->getClientId(), 'street' => $this->data['street'], 'city' => $this->data['city'], 'state' => $this->data['state'], 'zipcode' => $this->data['zipcode'], 'location_name' => $this->data['location_name'], 'date_created' => FunctionsV3::dateNow(), 'ip_address' => $_SERVER['REMOTE_ADDR'], 'country_code' => Yii::app()->functions->adminCountry(true), 'as_default' => 2);
  						$this->insertData("{{address_book}}", $params_i);
  					}
  					/*VOUCHER*/
  					if ($has_voucher == TRUE) {
  						Yii::app()->functions->updateVoucher($_SESSION['voucher_code']['voucher_name'], Yii::app()->functions->getClientId(), $order_id);
  					}
  					foreach ($raw['item'] as $val) {
  						$params_order_details = array('order_id' => $order_id, 'client_id' => Yii::app()->functions->getClientId(), 'item_id' => isset($val['item_id']) ? $val['item_id'] : '', 'item_name' => isset($val['item_name']) ? $val['item_name'] : '', 'order_notes' => isset($val['order_notes']) ? $val['order_notes'] : '', 'normal_price' => isset($val['normal_price']) ? $val['normal_price'] : '', 'discounted_price' => isset($val['discounted_price']) ? $val['discounted_price'] : '', 'size' => isset($val['size_words']) ? $val['size_words'] : '', 'qty' => isset($val['qty']) ? $val['qty'] : '', 'addon' => isset($val['sub_item']) ? json_encode($val['sub_item']) : '', 'cooking_ref' => isset($val['cooking_ref']) ? $val['cooking_ref'] : '', 'ingredients' => isset($val['ingredients']) ? json_encode($val['ingredients']) : '', 'non_taxable' => isset($val['non_taxable']) ? $val['non_taxable'] : 1);
  						$this->insertData("{{order_details}}", $params_order_details);
  					}
  					/*PICKUP TRANSACTION SAVE MOBILE NUMBER*/
  					if ($this->data['delivery_type'] == "pickup") {
  						$this->updateData("{{client}}", array('contact_phone' => $this->data['contact_phone']), 'client_id', Yii::app()->functions->getClientId());
  					}
  					$this->code = 1;
  					/*Driver app*/
  					if (FunctionsV3::hasModuleAddon("driver")) {
  						Yii::app()->setImport(array('application.modules.driver.components.*',));
  						Driver::addToTask($order_id);
  					}
  					switch ($this->data['payment_opt']) {
  						case "cod":
  						case "ccr":
  						$this->msg = Yii::t("default", "Your order has been placed.");
  						if (isset($_SESSION['guest_client_id'])) {
  							if (isset($this->data['is_guest_checkout'])) {
  								$stmt = "UPDATE
  								{{client_cc}}
  								SET client_id = " . q(Yii::app()->functions->getClientId()) . "
  								WHERE
  								client_id = " . q($_SESSION['guest_client_id']) . "
  								";
  								$this->qry($stmt);
  							}
  						}
  						break;
  						case "obd":
  						/** Send email if payment type is Offline bank deposit*/
  						FunctionsV3::sendBankInstructionPurchase($mtid, $order_id, isset($params['total_w_tax']) ? $params['total_w_tax'] : 0, Yii::app()->functions->getClientId());
  						$this->msg = Yii::t("default", "Your order has been placed.");
  						break;
  						default:
  						$this->msg = Yii::t("default", "Please wait while we redirect...");
  						break;
  					}
  					$payment_action = $this->data['payment_opt'] . "init";
  					$this->details = array('order_id' => $order_id, 'payment_type' => $this->data['payment_opt'], 'payment_link' => Yii::app()->createUrl("/store/$payment_action", array('id' => $order_id)));


  				} else $this->msg = Yii::t("default", "ERROR: Cannot insert records.");
  			} else $this->msg = Yii::t("default", "ERROR: Something went wrong");
  		} else $this->msg = Yii::app()->functions->msg;
  	} else $this->msg = Yii::t("default", "Sorry but your order is empty");
  }
  public function paymentTermMasterList() {
  	$mtid = Yii::app()->functions->getMerchantID();
  	$slug = $this->data['slug'];
  	$stmt = "SELECT * FROM {{payment_terms_master}} WHERE merchant_id='" . Yii::app()->functions->getMerchantID() . "'ORDER BY sequence ";
  	$connection = Yii::app()->db;
  	$rows = $connection->createCommand($stmt)->queryAll();
  	if (is_array($rows) && count($rows) >= 1) {
  		foreach ($rows as $val) {

  			$option = "<div class=\"text-nowrap\">
  			<a href=\"$slug/id/$val[terms_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
  			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[terms_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
  			</div>";
  			$date = FormatDateTime($val['date_created']);
  			$date = Yii::app()->functions->translateDate($date);
  			$terms_type='';
  			if($value['terms_type']==0)
  			{
  				$terms_type='DD';
  			}
  			else if($value['terms_type']==1)
  			{
  				$terms_type='MM';
  			}
  			else
  			{
  				$terms_type='YY';
  			}


  			$feed_data['aaData'][] = array(

  				stripslashes($val['terms_name']),
  				$val['terms_duration'].' '.$terms_type,
  				$date, "<div>" . Yii::t("default", $val['status']) . "</div>",
  				$option);
  		}
  		$this->otableOutput($feed_data);
  	}
  	$this->otableNodata();
  }
  public function KitchenMasterList()
  {
  	$mtid=Yii::app()->functions->getMerchantID();
  	$slug=$this->data['slug'];
  	$stmt="SELECT * FROM {{kitchen_master}} WHERE merchant_id='".Yii::app()->functions->getMerchantID()."' ORDER BY kitchen_master_id DESC";
  	$connection=Yii::app()->db;
  	$rows=$connection->createCommand($stmt)->queryAll();

  	if (is_array($rows) && count($rows)>=1)
  	{
  		foreach ($rows as $key=>$val)
  		{

  			$staff_data=Yii::app()->functions->getStaffData(json_decode($val['chef_id']));

  			$option="<div class=\"text-nowrap\">
  			<a href=\"$slug/id/$val[kitchen_master_id]\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"badge badge-info\" ><i class=\"fa fa-edit\"></i></a>
  			<a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[kitchen_master_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\"  ><i class=\"fa fa-trash-o\"></i></a>
  			</div>";
  			$description="<p><a href=\"javascript:void(0)\" style=\"z-index: 0;color:#ffffff\" data-toggle=\"tooltip\" class=\"mytooltip label label-primary\" ><i class=\"fa fa-info-circle\"></i><span class=\"tooltip-content3\" style=\"word-wrap:break-word;white-space: normal;\">".$val['kitchen_description']."</span></a></p>";
  			$date = FormatDateTime($val['date_created']);

  			$date = Yii::app()->functions->translateDate($date);

  			$feed_data['aaData'][] =  array(stripslashes($val['kitchen_name']),
  				$staff_data,
  				$date,
  				"<div>".Yii::t("default",$val['status'])."</div>",
  				$option,
  				$description);
  		}
  		$this->otableOutput($feed_data);
  	}
  	$this->otableNodata();
  }

  public function action_Load_Table_Rates()
  {
  	$stmt="SELECT a.*,
  	b.country_name,
  	c.name as state_name,
  	d.name as city_name,
  	d.postal_code,
  	e.name as area_name

  	FROM
  	{{location_rate}} a

  	left join {{location_countries}} b
  	on
  	a.country_id=b.country_id

  	left join {{location_states}} c
  	on
  	a.state_id = c.state_id

  	left join {{location_cities}} d
  	on
  	a.city_id = d.city_id

  	left join {{location_area}} e
  	on
  	a.area_id = e.area_id

  	WHERE
  	merchant_id=".Yii::app()->functions->getMerchantID()." ORDER BY sequence ASC
  	";
  	$connection=Yii::app()->db;
  	$rows=$connection->createCommand($stmt)->queryAll();

  	if (is_array($rows) && count($rows)>=1)
  	{
  		foreach ($rows as $val)
  		{
  			$id=$val['rate_id'];
  			$action='<div class="text-nowrap">';
  			$action.=" <a href=\"javascript:;\" data-toggle=\"tooltip\" data-original-title=\"Edit\"  class=\"location_edit badge badge-info\" data-id=\"$id\"><i class=\"fa fa-edit\"></i></a>";
  			$action.=" <a href=\"javascript:;\" class=\"row_del badge badge-danger\" rev=\"$val[cat_id]\" data-toggle=\"tooltip\" data-original-title=\"Delete\" data-id=\"$id\"><i class=\"fa fa-trash-o\"></i></a>";

  			$action.="</div>";

  			$rate_id=$val['rate_id'];
  			$feed_data['aaData'][] =  array(
  				$val['country_name'],
  				$val['state_name'],
  				$val['city_name'],
  				$val['area_name'],
  				$val['postal_code'],
  				FunctionsV3::prettyPrice($val['fee']),
  				$action
  			);
  		}
  		$this->otableOutput($feed_data);

  	}
  	$this->otableNodata();
  }
  public function getNewOrder1()
  {
  	$list = '';
  	if($res = Yii::app()->functions->newOrderList(1)) {
  		$this->code = 1;
  		$this->msg  = count($res);
  		$order_list = '';
  		foreach ($res as $val) {
  			$order_list.= "<div class=\"new-order-link\">";
  			$order_list.= "<a class=\"view-receipt1\" data-id=\"$val[order_id]\"
  			href=\"javascript:;\">" . t("Click here to view") . " " . t("Reference #") . ":" . $val['order_id'] . "</a>";
  			$order_list.= "<div>";
  		}
  		$this->details = $order_list;
  	} else $this->msg = Yii::t("default", "No results");
  }
  public function checkDuplicateContactNumber()
  {
  	$getDuplicateNo = Yii::app()->functionsaddon->checkDuplicateContactNumber($this->data['contact_phone']);
  	if($getDuplicateNo==false){
  		$this->details  = 0;
  	}else $this->details = 1;

  }

  public  function SelectDeliveryAddress()
  {
  	$_SESSION['pos_data'] = '';
  	unset($_SESSION['pos_data']);

  	if(isset($this->data['contact_phone']))
  	{
  		$_SESSION['pos_data']['contact_phone'] = $this->data['contact_phone'];
  	}

  	if(isset($this->data['client_id_page'])){
  		$_SESSION['pos_data']['client_id'] = $this->data['client_id_page'];
  	}

  	if(isset($this->data['order_type_page'])){
  		$_SESSION['pos_data']['order_type'] = $this->data['order_type_page'];
  	}

  	if(isset($this->data['client_name_page'])){
  		$_SESSION['pos_data']['client_name'] = $this->data['client_name_page'];
  	}

  	if(isset($this->data['order_delivery_date'])){
  		$_SESSION['pos_data']['order_delivery_date'] = $this->data['order_delivery_date'];
  	}

  	if(isset($this->data['order_delivery_time'])){
  		$_SESSION['pos_data']['order_delivery_time'] = $this->data['order_delivery_time'];
  	}

  	if(isset($this->data['select_address']))
  	{
  		$add_val=explode("|",$this->data['select_address']);
  		$adr_id=$add_val[0];
  		$adr_tbl=$add_val[1];
  		$_SESSION['pos_data']['select_address'] = Yii::app()->functions->getAddressBookByID($adr_id,$adr_tbl);
  	}

  	$this->code    = 1;
  	$this->msg     = 'successful select address';
  	$this->details = $_SESSION['pos_data'];
  }
  public function CheckPasscodeDiffUser_Ajx()
  {
  	$DbExt = new DbExt;

  	$getPassCode_Deta = Yii::app()->functionsaddon->CheckPasscodeDiffUser_Fun($this->data['c_passcode'],$this->data['contact_no']);

  	if($getPassCode_Deta)
  	{
  		$result_ary = array_unique($getPassCode_Deta);

  		$dr_du_1 = "UPDATE {{client}} SET merchant_id='".json_encode($result_ary)."' where passcode='".$this->data['c_passcode']."' AND contact_phone='".$this->data['contact_no']."'";

  		$this->qry($dr_du_1);

  		$MessageVerifyStatus = Yii::app()->functionsaddon->CheckMessagesVerify($this->data['c_passcode'],$this->data['contact_no']);

  		if($MessageVerifyStatus=='active')
  		{
  			require_once 'order_type_pos.php';
  		}
  		else if($MessageVerifyStatus=='pending')
  		{
  			$verification=Yii::app()->functions->getOptionAdmin("website_enabled_mobile_verification");

  			$email_verification=getOptionA('theme_enabled_email_verification');

  			if ($verification=="yes")
  			{
  				require_once 'mobile-verification.php';
  			}
  			else if ($email_verification==2)
  			{
  				require_once 'email-verification.php';
  			}
  			else
  			{
  				require_once 'verification_msg.php';
  			}
  		}
  	}
  	else
  	{
  		$this->code    = 1;
  		$this->msg     = Yii::t("default","Invalid Passcode.");
  		$this->details = 0;
  	}
  }

  public function myPriceClcik()
  {
  	$priceSelect  = explode ('|',$this->data['token']);
  	$ingredients2 = Yii::app()->functions->getCookingRecipeeForItemId($this->data['item_id']);
  	$ingredients1 = isset($ingredients2) ? (array) ($ingredients2) : 0;
  	$ingredients  = json_decode($ingredients1['ingredients'],true);
  	$id  = (int)$priceSelect[3];

  	if(is_array($ingredients) && count($ingredients)>=1)
  	{
  		foreach((array)$ingredients[$id] as $key => $value)
  		{
  			$ingName = Yii::app()->functions->ingredients_name(trim($value));
  			if(is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1'])>=1){
  				foreach($_SESSION['kr_item1'] as $k => $v){
  					if(is_array($v['ingredients']) && count($v['ingredients'])>=1){
  						if($v['item_id'] == $this->data['item_id']){
  							if(in_array($ingName, $v['ingredients'])){
  								$ing[$key]['required']       = 1;
  								$ing[$key]['ingredients_id'] = $value;
  								$ing[$key]['ingredientName'] = Yii::app()->functions->ingredients_name(trim($value));
  							}
  							else{
  								$ing[$key]['required']       = 2;
  								$ing[$key]['ingredients_id'] = $value;
  								$ing[$key]['ingredientName'] = Yii::app()->functions->ingredients_name(trim($value));
  							}
  						}
  					}
  					else{
  						$ing[$key]['required']       = 2;
  						$ing[$key]['ingredients_id'] = $value;
  						$ing[$key]['ingredientName'] = Yii::app()->functions->ingredients_name(trim($value));
  					}
  				}
  			}
  			else{
  				$ing[$key]['required']       = 1;
  				$ing[$key]['ingredients_id'] = $value;
  				$ing[$key]['ingredientName'] = Yii::app()->functions->ingredients_name(trim($value));
  			}
  		}

  		if(is_array($ing) && count($ing)>=1)
  		{
  			$this->code    = 1;
  			$this->msg     = '';
  			$this->details = $ing;
  		}
  		else
  		{
  			$this->code    = 2;
  			$this->msg     = 'Not found Recipe optional Ingredients';
  			$this->details = '';
  		}
  	}
  }
  public function getSubCategoryIngredients(){
  	$subItem           = Yii::app()->functions->getAddonItem2($this->data['sub_item_id']);
  	$cooking_rec       = json_decode($subItem['cooking_rec'],true);
  	$dataOptIngredient = json_decode($subItem['ingredients'],true);
  	$dataAllIngredient = Yii::app()->functions->getCookingRec($cooking_rec[0]);
  	$dataget= array();
  	foreach ((array)$dataOptIngredient as $key => $value) {
  		$val = explode("|",$value);
  		$dataget[$key]['ingredient_id']   = $val[0];
  		$dataget[$key]['ingredient_name'] = $val[1];
  	}
  	if(is_array($dataget) && count($dataget)>=1){
  		$this->code    = 1;
  		$this->msg     = '';
  		$this->details = $dataget;
  	}
  	else{
  		$this->code    = 2;
  		$this->msg     = 'Not found Recipe optional Ingredients';
  		$this->details = '';
  	}

  }
  public function viewDineinPOSDetails(){
  	if (isset($this->data['contact_no'])){
  		require_once 'dinein_pos.php';
  	}
  	else{
  		$this->msg = 'Not table Found';
  	}
  }
  public  function SelectDineTable()
  {
  	$table     = explode("_",$this->data['floorid_table_id']);
  	$tableData = Yii::app()->functions->getTableDataName($table[0],$table[1]);

  	$_SESSION['pos_data'] = '';
  	unset($_SESSION['pos_data']);

  	if(isset($this->data['client_id'])){
  		$_SESSION['pos_data']['client_id'] = trim($this->data['client_id']);
  	}
  	if(isset($this->data['contact_phone'])){
  		$_SESSION['pos_data']['contact_phone'] = trim($this->data['contact_phone']);
  	}
  	if(isset($this->data['client_name'])){
  		$_SESSION['pos_data']['client_name'] = trim($this->data['client_name']);
  	}
  	if(isset($this->data['order_type'])){
  		$_SESSION['pos_data']['order_type'] = trim($this->data['order_type']);
  	}
  	if(isset($this->data['floorid_table_id'])){
  		$_SESSION['pos_data']['floorid_table'] = $tableData;
  	}
  	if(isset($this->data['table-seat'])){
  		$_SESSION['pos_data']['tableseat'] = trim($this->data['table-seat']);
  	}
  	if(isset($this->data['dinein-instruction'])){
  		$_SESSION['pos_data']['dineininstruction'] = trim($this->data['dinein-instruction']);
  	}
  	$_SESSION['pos_data']['order_delivery_date'] = FunctionsV3::dateNow();

  	$this->code    = 1;
  	$this->msg     = 'successful select table';
  	$this->details = $_SESSION['pos_data'];
  }

  public function Selectpickup()
  {
  	$_SESSION['pos_data'] = '';
  	unset($_SESSION['pos_data']);

  	if(isset($this->data['contact_phone'])){
  		$_SESSION['pos_data']['contact_phone'] = $this->data['contact_phone'];
  	}
  	if(isset($this->data['select_pickup_id'])){
  		$_SESSION['pos_data']['client_id'] = $this->data['select_pickup_id'];
  	}
  	if(isset($this->data['order_type'])){
  		$_SESSION['pos_data']['order_type'] = $this->data['order_type'];
  	}
  	if(isset($this->data['client_name'])){
  		$_SESSION['pos_data']['client_name'] = $this->data['client_name'];
  	}

  	$_SESSION['pos_data']['order_delivery_date'] = FunctionsV3::dateNow();


  	$this->code    = 1;
  	$this->msg     = 'successful select pickup';
  	$this->details = $_SESSION['pos_data'];
  }

  public function cntrl_add_address_new()
  {
  	$merchant_id = Yii::app()->functions->getMerchantID();
  	$params2=array(

  		'merchant_id'     => $merchant_id,
  		'client_id'     => $this->data['client_id'],
  		'street'        => $this->data['street'],
  		'city'          => $this->data['city'],
  		'state'         => $this->data['state'],
  		'zipcode'       => $this->data['zipcode'],
  		'location_name' => $this->data['location_name'],
  		'country_code'  => $this->data['country_code'],
  		'as_default'    => '1',
  		'date_created'  => FunctionsV3::dateNow(),
  		'ip_address'    => $_SERVER['REMOTE_ADDR']);

  	if ($this->insertData("{{address_book}}",$params2))
  	{
  		$this->code=1;
  		$this->msg=Yii::t("default",'Address added Successfully.');
  	}
  	else
  	{
  		$this->msg=Yii::t("default",'ERROR. cannot insert data.');
  	}
  }

  public function viewReceiptPOS(){
  	require_once 'print_receipt.php';
  }
  public function checkIn(){
  	$ingredent    = array();
  	$recipe_qty   = isset($recipe_qty) ? $recipe_qty : 1;
  	$merchant_id  = Yii::app()->functions->getMerchantID();
  	$cooking_rec  = Yii::app()->functionsaddon->getRecipeData($this->data['ingridents']);
  	$merchant_over_selling = Yii::app()->functions->getOption('merchant_over_selling', $merchant_id);
  	if(is_array($cooking_rec) && count($cooking_rec)>=1){
  		foreach ($cooking_rec['ingredients'] as $key => $value) {
  			$subItem  = Yii::app()->functionsaddon->AvailableStockIngredient($value['ingredients_id']);
  			if($subItem > 0.0001){
  				$ingredent[$key]['ingredent_id']   = $value['ingredients_id'];
  				$ingredent[$key]['ingredent_name'] = $value['ingredients'];
  				$ingredent[$key]['require_qty']    = ($value['base_qty'] * $recipe_qty);
  				$ingredent[$key]['required']       = $value['required'];
  				$ingredent[$key]['present_qty']    = $subItem;
  				$ingredent[$key]['merchant_over_selling']   = isset($merchant_over_selling) ? $merchant_over_selling : '';
  			}
  		}

  		if(is_array($ingredent) && count($ingredent)>=1){
  			if($merchant_over_selling == 'yes'){
  				$this->code    = 1;
  				$this->msg     = '';
  				$this->details = $ingredent;
  			}
  			else{
  				foreach ($ingredent as $k => $v) {
  					if($v['require_qty'] >= $v['present_qty']){
  						$this->code    = 2;
  						$this->msg     = $v['ingredent_name'].' ingredient add in stock !';
  						$this->details = '';
  						break;
  					}
  					else{
  						$this->code    = 1;
  						$this->msg     = '';
  						$this->details = $ingredent;
  					}
  				}
  			}
  		}
  	}else{
  		$this->code    = 2;
  		$this->msg     = 'not found data';
  		$this->details = '';
  	}

  }

  public function actiongetkitchenidonfooditemchange_ajx()
  {
  	$selected_food_item_id = $this->data['selected_food_item_id'];
  	$this->code=1;
  	$this->msg     = 'kitchen_id';
  	$this->details = $kitchen_id;
  	return;

  	$kitchen_id=Yii::app()->functions->getkitchenidonfooditemchange_fun($selected_food_item_id);

  	$this->code=1;
  	$this->msg     = 'kitchen_id';
  	$this->details = $kitchen_id;
  }

  public function loadCustomerCart(){

  	$mer_id = Yii::app()->functions->getMerchantId();
  	if(isset($_SESSION['pos_data'])){
  		$current_merchant_id = $this->data['merchant_id'];
  		$_SESSION['kr_client'] = $_SESSION['pos_data'];
  		if (is_array($_SESSION['pos_data']) && count($_SESSION['pos_data']) >= 1){
  			if ($mer_id != $current_merchant_id){
  				unset($_SESSION['pos_data']);
  			}
  		}
  	}


  	if(is_array($_SESSION['pos_data']) && count($_SESSION['pos_data'])>=1){
  		$this->details = Yii::app()->functions->displayCustomerCart($this->data, isset($_SESSION['pos_data']) ? $_SESSION['pos_data'] : '');
  		$this->code =1;
  		$this->msg  = $_SESSION['pos_data'];
  		$this->details=Yii::app()->functions->details;
  	}
  	else{
  		$this->code    = 2;
  		$this->msg     = 'Add customer details';
  		$this->details = $_SESSION['pos_data'];
  	}
  }
  public function addToPosCart(){

  	if(!isset($_SESSION['kr_item1'])){
  		$_SESSION['kr_item1']=array();
  	}

  	$p = new CHtmlPurifier();
  	if(isset($this->data['notes'])){
  		$this->data['notes'] = $p->purify($this->data['notes']);
  	}

  	/*START VALIDATE IF PRICE IS HACK */
  	$website_disabled_cart_validation = getOptionA('website_disabled_cart_validation');
  	if($website_disabled_cart_validation!=2):
        //dump($this->data);

        $fooditem_dish_type =  isset($this->data['fooditem_dish_type'])?$this->data['fooditem_dish_type']:''; // Combo Or Regular

        $h_item_id   = isset($this->data['item_id'])?$this->data['item_id']:'';
        $h_size      = isset($this->data['price'])?$this->data['price']:'';
        $h_price_arr = explode("|",$h_size);

        $h_price     = is_numeric($h_price_arr[0])?$h_price_arr[0]:'';
        $h_size_name = isset($h_price_arr[1])?$h_price_arr[1]:'';
        $h_size_id   = is_numeric($h_price_arr[2])?$h_price_arr[2]:'';
        //$h_price    = isset($this->data['price'])?$this->data['price']:'';
        $h_discount  = isset($this->data['discount'])?$this->data['discount']:'';
        if(!is_numeric($h_item_id)){
        	$this->msg=t("Failed. Item id is invalid");
        	return ;
        }

        if($food_info=Yii::app()->functions->getFoodItem($h_item_id)){
        	if($food_info['merchant_id']==$this->data['merchant_id']){
        		$item_discount = $food_info['discount'];
        		$item_price    = json_decode($food_info['price'],true);
        		if(count($item_price)>=1 && is_numeric($h_price)){
        			foreach ($item_price as $item_price_key => $item_price_val) {
        				if($item_price_key == $h_size_id){
        					$size = Yii::app()->functions->getSize($item_price_key);
        					$original_size_id   = $size['size_id'];
        					$original_size_name = $size['size_name'];
        					$original_price     = $item_price_val;
        				}
        			}

        			if($fooditem_dish_type != $food_info['fooditem_dish_type']){
        				$this->msg=t("Failed. Food Dish type name has been tampered");
        				return ;
        			}


        			if($food_info['two_flavors']==2){
                //echo '2 flavor';
        			}
        			else{
        				if($original_size_id != $h_size_id){
        					$this->msg=t("Failed. Size id has been tampered");
        					return ;
        				}
        				if($original_size_name != $h_size_name){
        					$this->msg=t("Failed. Size name has been tampered");
        					return ;
        				}
        				if($original_price != $h_price){
        					$this->msg=t("Failed. Price has been tampered");
        					return ;
        				}
        			}
        		}


        		if(isset($this->data['sub_item'])){
        			if(is_array($this->data['sub_item']) && count($this->data['sub_item'])>=1){
        				foreach ($this->data['sub_item'] as $h_sub_item) {
        					if(is_array($h_sub_item) && count($h_sub_item)>=1){
        						foreach ($h_sub_item as $h_sub_item_val) {
        							$hh_sub_item=explode("|", $h_sub_item_val);
        							if(is_array($hh_sub_item) && count($hh_sub_item)>=1){
        								$h_sub_item_id = isset($hh_sub_item[0])?$hh_sub_item[0]:'';
        								$h_sub_item_price = isset($hh_sub_item[1])?$hh_sub_item[1]:'';
												/*dump("h_sub_item_id=>$h_sub_item_id");
												dump("h_sub_item_price=>$h_sub_item_price");*/
												/*if($sub_item_info = FunctionsV3::getAddonItem($h_sub_item_id)){
													if($h_sub_item_price!=$sub_item_info['price']){
														$this->msg=t("Failed. addon item price is tampered");
														return;
													}
												} else {
													$this->msg=t("Failed. addon id is tampered");
													return ;
												}*/
											} else {
												$this->msg=t("Failed. addon item price is tampered");
												return ;
											}
										}
									}
								}
							}
						}

						/*CHECK DISCOUNT*/
            /*dump("discount=>$item_discount");
            dump("h_discount=>$h_discount");*/

            if($h_discount>0.001){
            	if ($h_discount!=$item_discount){
            		$this->msg=t("Failed. Discount has been tampered");
            		return ;
            	}
            }
            else{
            	if($item_discount>=0.001){
            		if ($h_discount!=$item_discount){
            			$this->msg=t("Failed. Discount has been tampered");
            			return ;
            		}
            	}
            }
        }
        else {
        	$this->msg=t("Failed. Food item id is belong to another merchant");
        	return ;
        }
    } else {
    	$this->msg=t("Failed. Food item id is tampered");
    	return ;
    }
endif;
/*END VALIDATE IF PRICE IS HACK */


/*remove sub item with no values*/
$enabled_select_addon = TRUE;
if($enabled_select_addon==TRUE){
	if(isset($this->data['sub_item'])){
		if(is_array($this->data['sub_item']) && count($this->data['sub_item'])>=1){
			foreach ($this->data['sub_item'] as $key_subitem => $sub_item_val) {
				if (count($this->data['sub_item'][$key_subitem])<=1){
                //if ($sub_item_val[0]=="0" || empty($sub_item_val[0])){
					if(isset($sub_item_val[0])){
						if ($sub_item_val[0]=="0"){
							unset($this->data['sub_item'][$key_subitem]);
						}
					}
				}
			}
		}
	}
}

      /*dump($this->data);
      die();  */

      /** two flavor pizza */
      if (!isset($this->data['two_flavors'])){
      	$this->data['two_flavors']='';
      }

      if($this->data['two_flavors']==2){
      	$merchant_two_flavor_option = getOption($this->data['merchant_id'],'merchant_two_flavor_option');
      	$two_flavor_price='';
      	if (is_array($this->data['sub_item']) && count($this->data['sub_item'])>=1){
      		$price=array();
      		foreach ($this->data['sub_item'] as $key=>$val) {
      			if(isset($val[0])){
      				$t=explode("|",$val[0]);
      				if ( $t[3]=="right" || $t[3]=="left"){
      					$price[$key]=$t[1];
      				}
      			}
      		}

      		$highest_price = 0;
      		if($merchant_two_flavor_option==2){
      			if(is_array($price) && count($price)>=1){
      				$sum_up = 0;
      				foreach ($price as $price_val) {
      					$sum_up+=$price_val;
      				}
      				if($sum_up>0){
      					$highest_price=$sum_up/2;
      				}
      			}
      		}
      		else {
      			$highest_price = max($price);
      			$highest_key = array_search($highest_price, $price);
      		}
      		$this->data['price']=$highest_price;
      	}
      }
      /** two flavor pizza */
      //unset($_SESSION['kr_item1']);

      $this->msg=t("Food Item added to cart");
      if(isset($this->data['item_id'])){
      	$item = $this->data;
        //dump($item); die();
      	/**check if item is taxable*/

      	if($food_info=Yii::app()->functions->getFoodItem($item['item_id'])){
      		$h_price = isset($item['price'])?$item['price']:'';

      		$item['non_taxable'] = $food_info['non_taxable'];
      		$item['item_name']   = $food_info['item_name'];
      		$item['kitchen_allocation_id']  = $food_info['kitchen_allocation_id'];


      		$selectIngrident = array();
      		if(is_array($item['ingredients']) && count($item['ingredients']) >=1){
      			foreach ($item['ingredients'] as $key => $value) {
      				$ingredientid = Yii::app()->functions->ingredients_id($value);
      				$selectIngrident[$key]['ingredient_id']   = $ingredientid;
      				$selectIngrident[$key]['ingredient_name'] = $value;
      			}
      		}
      		if(!empty($h_price)){
      			$h_price=explode("|",$h_price);
      		}

      		$item['merchant_id']  = $food_info['merchant_id'];
      		$item['non_taxable']  = $food_info['non_taxable'];
      		$item['item_name']    = $food_info['item_name'];
      		$item['foodtype']     = $food_info['foodtype'];
      		$item['fooditem_dish_type']     = $food_info['fooditem_dish_type'];
      		$item['kitchen_allocation_id']  = $food_info['kitchen_allocation_id'];

          $price       = json_decode($food_info['price'],true); //add code by nextway
          $cooking_rec = $food_info['cooking_rec']; //add code by nextway
          $ingredients = json_decode($food_info['ingredients'],true); //add code by nextway

          //add code by nextway
          $ingredient = array();
          if(is_array($price) && count($price)>=1){
          	foreach ($price as $key => $value) {
          		if($key == $h_price[2]){
          			$recipe_id  = isset($cooking_rec)?$cooking_rec:'';
          			$item['cooking_rec'] = $recipe_id;
          			$cookinhingredients  = isset($ingredients[$recipe_id])?$ingredients[$recipe_id]:null;
          			if(isset($cookinhingredients)){
          				if(is_array($cookinhingredients) && count($cookinhingredients)>=1){
          					foreach ($cookinhingredients as $key => $value) {
          						if(is_array($selectIngrident) && count($selectIngrident)>=1){
          							foreach ($selectIngrident as $key_i => $value_i) {
          								if($value == $value_i['ingredient_id']){
          									$ingredient[$key_i]['ingredient_id']   = $value_i['ingredient_id'];
          									$ingredient[$key_i]['ingredient_name'] = $value_i['ingredient_name'];
          								}
          							}
          						}
          					}
          				}
          			}
          		}
          	}
          }
          $getIng = array();
          $getreceipeing = Yii::app()->functions->SelectIngridentsFromReceipee($item['cooking_rec']);
          if(is_array($ingredient) && count($ingredient) >=1){
          	foreach ($ingredient as $key => $value) {
              //$ingredientid =  array_column($getreceipeing, 'ingredients_id');
              //if(in_array($value['ingredient_id'],(array)$ingredientid)){
          		$i=0;
          		foreach ($getreceipeing as $i => $value_i) {
          			if($value['ingredient_id'] == $value_i['ingredients_id']){
          				$getIng[$i]['ingredientId']       = $value_i['ingredients_id'];
          				$getIng[$i]['ingredientName']     = $value_i['ingredients'];
          				$getIng[$i]['ingredientQty']      = $value_i['qty'];
          				$getIng[$i]['ingredientrequired'] = $value_i['required'];
          				$getIng[$i]['ingredientUnits']    = $value_i['units'];
          			}
          		}
          	}
          }

          if(is_array($getIng) && count($getIng) >=1){
          	$item['ingredients']= $getIng;
          }

          $addonitemingredients = array();
          if(is_array($this->data['sub_item_ingredients']) && count($this->data['sub_item_ingredients'])>=1){
          	foreach ($this->data['sub_item_ingredients'] as $k_ai => $v_ai) {
          		$addonitemingredients[$k_ai] = $v_ai;
          	}
          }

          if(is_array($addonitemingredients) && count($addonitemingredients) >=1){
          	$item['sub_item_ingredients'] = $addonitemingredients;
          }



          $add_on_i = array();
          if(is_array($this->data['sub_item_ingredients']) && count($this->data['sub_item_ingredients'])>=1){
          	foreach ($this->data['sub_item_ingredients'] as $k_ai => $v_ai){
          		if(is_array($v_ai) && count($v_ai)>=1){
          			foreach ($v_ai as $key1 => $value1) {
          				$recipee  = Yii::app()->functions->getCookingRecipeeForAddonItemId($key1);
          				$addoning = Yii::app()->functions->SelectIngridentsFromReceipee($recipee['cooking_rec']);
          				if(is_array($value1) && count($value1)>=1){
          					foreach ($value1 as $ke_i => $val_i) {
          						$my_explode = explode("|", $val_i);
          						$k=0;
          						foreach ($addoning as $i => $value_i) {
          							if($my_explode[0] == $value_i['ingredients_id']){
          								$add_on_i[$key1][$k]['ingredientId']       = $value_i['ingredients_id'];
          								$add_on_i[$key1][$k]['ingredientName']     = $value_i['ingredients'];
          								$add_on_i[$key1][$k]['ingredientQty']      = $value_i['qty'];
          								$add_on_i[$key1][$k]['ingredientrequired'] = $value_i['required'];
          								$add_on_i[$key1][$k]['ingredientUnits']    = $value_i['units'];
          							}
          							$k++;
          						}
          					}
          				}
          			}
          		}
          	}
          }
          if(is_array($add_on_i) && count($add_on_i) >=1){
          	$item['add_on_ingredient']= $add_on_i;
          }
      }
      unset($item['action']);
      if (is_numeric($this->data['row'])){
      	$row = $this->data['row'] - 1;
      	$_SESSION['kr_item1'][$row]=$item;
      	$this->msg=t("Cart updated");
      }
      else {
      	$addon_ids=array();
      	if (!isset($item['sub_item'])){
      		$item['sub_item']='';
      	}

      	if (is_array($item['sub_item']) && count($item['sub_item'])>=1){
      		foreach ($item['sub_item'] as $sub_item) {
      			foreach ($sub_item as $sub_item1) {
      				$t = explode("|",$sub_item1);
      				if(is_array($t) && count($t)>=1){
      					$addon_ids[] = $t[0];
      				}
      			}
      		}
      	}

      	if (is_array($addon_ids) && count($addon_ids)>=1){
      		$item['addon_ids'] = $addon_ids;
      	}

          //dump($item);
          //die();

      	$found     = false;
      	$found_key = '';
      	if (!isset($_SESSION['kr_item1'])){
            //$_SESSION['kr_item1']='';
      		$_SESSION['kr_item1']=array();
      	}
      	if(is_array($_SESSION['kr_item1']) && count($_SESSION['kr_item1'])>=1){
      		$x=0;
      		foreach ($_SESSION['kr_item1'] as $key=> $val) {
      			if($val['item_id']==$item['item_id']){
      				$found_key = $key;
      				$notes     = false;
      				if( $item['notes']==$val['notes']){
      					$notes=true;
      				}
                //item name
      				$merchant_id=false;
      				if($item['merchant_id']==$val['merchant_id']){
      					$merchant_id=true;
      				}

      				$item_name=false;
      				if($item['item_name']==$val['item_name']){
      					$item_name=true;
      				}

      				$foodtype = false;
      				if($item['foodtype']==$val['foodtype']){
      					$foodtype = true;
      				}


      				$fooditem_dish_type=false;
      				if($item['fooditem_dish_type']==$val['fooditem_dish_type']){
      					$fooditem_dish_type=true;
      				}

                //dump($val);
      				/** check cooking_ref*/
      				$cooking_ref=false;
      				if(!isset($val['cooking_ref'])){
      					$val['cooking_ref'] = '';
      				}
      				if(!isset($item['cooking_ref'])){
      					$item['cooking_ref'] = '';
      				}
      				if($item['cooking_ref']==$val['cooking_ref']){
      					$cooking_ref=true;
      				}
      				/*check size*/
      				$item_size=false;
      				if ($item['price']==$val['price']){
      					$item_size=true;
      				}

      				/** ingredients*/
      				$ingredients=false;
      				if(!isset($item['ingredients'])){
      					$item['ingredients']='';
      				}

      				if(!isset($val['ingredients'])){
      					$val['ingredients']='';
      				}
      				if(is_array($item['ingredients']) && count( (array) $item['ingredients'])>=1){
      					if(count( (array) $val['ingredients']) >= count( (array) $item['ingredients']) ) {
      						$compare=array_diff((array)$val['ingredients'],(array)$item['ingredients']);
      						if(count($compare)<=0){
      							$ingredients=true;
      						}
      					}
      				}
      				else {
      					if(!isset($val['ingredients'])){
      						$val['ingredients']='';
      					}
      					$compare = array_diff((array)$val['ingredients'],(array)$item['ingredients']);
      					if(count($compare)<=0){
      						$ingredients=true;
      					}
      				}

      				/** addon */
      				if (!isset($item['addon_ids'])){
      					$item['addon_ids']='';
      				}
      				if(!isset($val['addon_ids'])){
      					$val['addon_ids']='';
      				}
      				if(is_array($item['addon_ids']) && count($item['addon_ids'])>=1){
      					if( count( (array) $val['addon_ids']) >= count( (array) $item['addon_ids']) ) {
      						$compare=array_diff((array)$val['addon_ids'],(array)$item['addon_ids']);
      						if (count($compare)<=0){
      							if($merchant_id ==TRUE && $cooking_ref==TRUE && $ingredients==TRUE && $item_size==TRUE && $notes==TRUE && $item_name==TRUE && $fooditem_dish_type==TRUE){
      								$found=true;
      								break;
      							}
      						}
      					}
      				}
      				else {
      					if(!isset($val['addon_ids'])){
      						$val['addon_ids']='';
      					}
      					$compare=array_diff((array)$val['addon_ids'],(array)$item['addon_ids']);
      					if (count($compare)<=0){
      						if($cooking_ref==TRUE && $ingredients==TRUE && $item_size==TRUE && $notes==TRUE && $item_name==TRUE && $fooditem_dish_type==TRUE){
      							$found=true;
      							break;
      						}
      					}
      				}
      			}
      		}/* end foreach*/
      	}
          /*if ( $found==false){
            echo 'false';
          } else echo "true=>$found_key";
          die(); */
          //dump($item); die();
          if ( $found==false){
          	$_SESSION['kr_item1'][]=$item;
          } else {
          	$_SESSION['kr_item1'][$found_key]['qty']+=$item['qty'];
          }
          //dump($_SESSION['kr_item1']) ;
      }
      $this->code=1;
  } else{
  	$this->msg=Yii::t("default","Item id is required");
  }
}

public function placeOrderPOS()
{
	$p    = new CHtmlPurifier();
	$mtid = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';
	if(empty($mtid)) {
		$this->msg=t("Merchant ID is missing");
		return;
	}

	$waiter_id=isset($this->data['waiter_id'])?$this->data['waiter_id']:'';
        //set merchant timezone
	$mt_timezone = Yii::app()->functions->getOption("merchant_timezone",$mtid);
	if (!empty($mt_timezone)){
		Yii::app()->timeZone = $mt_timezone;
	}

	/*START CHECK IF CLOSING TIME ALREADY*/
	$order_delivery_date = isset($_SESSION['pos_data']['order_delivery_date'])?$_SESSION['pos_data']['order_delivery_date']:'';
	if(!empty($order_delivery_date)){
		$order_delivery_date = strtolower(date("Y-m-d",strtotime($order_delivery_date)));
	}

	$enabled_merchant_check_closing_time = getOptionA('enabled_merchant_check_closing_time');
	$full_delivery_date = $_SESSION['pos_data']['order_delivery_date']." ".$_SESSION['pos_data']['order_delivery_time'];

	if(!empty($order_delivery_date) && $enabled_merchant_check_closing_time==1)
	{
		$delivery_date=strtolower(date("D",strtotime($order_delivery_date)));

		if(!empty($_SESSION['pos_data']['order_delivery_time']))
		{
			$delivery_time = date('h:i A',strtotime($full_delivery_date));
		}
		else
		{
			$delivery_time = date('h:i A',strtotime(date('c')));
		}

		if ( !Yii::app()->functions->isMerchantOpenTimes($mtid,$delivery_date,$delivery_time))
		{
			$this->msg=t("Sorry but merchant is already close");
			return ;
		}
	}
	/*END CHECK IF CLOSING TIME ALREADY*/

	/**START re-check delivery address */
	if ($_SESSION['pos_data']['order_type']=="delivery"){
		if(!FunctionsV3::isSearchByLocation()){
			if (!FunctionsV3::reCheckDelivery($mtid,$this->data)) {
				$mt_delivery_miles = getOption($mtid,'merchant_delivery_miles');
				$distance_type     = FunctionsV3::getMerchantDistanceType($mtid);
				$unit = $distance_type=="M"?t("miles"):t("kilometers");
				$this->msg=t("Sorry but this merchant delivers only with in ").$mt_delivery_miles." $unit";
				return ;
			}
		}
		else
		{
			$disabled_order_confirm_page = getOptionA('disabled_order_confirm_page');
			if($disabled_order_confirm_page==1)
			{
				if(isset($this->data['address_book_id_location']))
				{
					$address_book_id_location = $this->data['address_book_id_location'];
					if($res_book = FunctionsV3::getAddressByLocationFullDetails($address_book_id_location))
					{
						$this->data['state_id']  = $res_book['state_id'];
						$this->data['city_id']   = $res_book['city_id'];
						$this->data['area_id']   = $res_book['area_id'];
						$this->data['street']    = $res_book['street'];
						$this->data['city']      = $res_book['city_name'];
						$this->data['state']     = $res_book['state_name'];
						$this->data['area_name'] = $res_book['area_name'];
						$this->data['location_name'] = $res_book['location_name'];
						$this->data['zipcode'] = $res_book['postal_code'];
					}
				}
				$params_check =
				array(
					'state_id'  => $this->data['state_id'],
					'city_id'       => $this->data['city_id'],
					'area_id'       => $this->data['area_id'],
					'location_city' => isset($this->data['city'])?$this->data['city']:'',
					'city_name'     => isset($this->data['city'])?$this->data['city']:'',
					'location_area' => isset($this->data['area_name'])?$this->data['area_name']:'',
					'location_type' => getOptionA('admin_zipcode_searchtype'));

				if($fee=FunctionsV3::validateCanDeliverByLocation($mtid,$params_check))
				{
					$_SESSION['shipping_fee']=$fee['fee'];
				}
				else
				{
					$this->msg=t("Sorry this merchant does not deliver to your location");
					return ;
				}
			}
		}
	}
	/**END re-check delivery address */

      //$this->data['merchant_id'] = $_SESSION['kr_merchant_id'];
	$default_order_status      = Yii::app()->functions->getOption("default_order_status",$_SESSION['kr_merchant_id']);
	$order_item                = isset($_SESSION['kr_item1'])?$_SESSION['kr_item1']:'';
	if (is_array($order_item) && count($order_item)>=1) {
		Yii::app()->functions->displayPosOrderHTML($this->data,$_SESSION['kr_item1']);
		if(empty($_SESSION['pos_data'])){
			$this->msg     = t("Please add customer details !");
			$this->details = 'phone_no';
			return;
		}
		if(empty($waiter_id)){
			$this->msg     = t("Please select waiter");
			$this->details = 'waiter_id';
			return;
		}
		if ( Yii::app()->functions->code == 1)
		{
          //---Start-Main Order Table-status_action_report-------
			$status_action_json=array();
			$status_action_json[]['Approve']=FunctionsV3::dateNow();
          //---End--Main Order Table--status_action_report-------

			/*ITEM TAXABLE*/
			$apply_tax=0;
			if(!empty($mtid))
			{
				$apply_tax=getOption($mtid,'merchant_apply_tax');
				$tax_set=FunctionsV3::getMerchantTax($mtid);

				if ( $apply_tax==1 && $tax_set>0){
					Yii::app()->functions->details['raw']= $_SESSION['cart_item_tax_pos'];
				}
			}

			$raw=Yii::app()->functions->details['raw'];

			if (is_array($raw) && count($raw)>=1)
			{
    				/*$date = new DateTime('01/15/2017'); // format: MM/DD/YYYY
    				echo $date->format('U');*/
    				$params= array(
    					'merchant_id'     => $this->data['merchant_id'],
    					'client_id'       => Yii::app()->functions->getClientId(),
    					'json_details'    => json_encode($order_item),
    					'trans_type'      => isset($_SESSION['pos_data']['order_type'])?$_SESSION['pos_data']['order_type']:'',
    					'payment_type'    => isset($this->data['payment_opt'])?$this->data['payment_opt']:'',
    					'sub_total'       => isset($raw['total']['subtotal'])?$raw['total']['subtotal']:'',
    					'tax'             => is_numeric($raw['total']['tax'])?$raw['total']['tax']:0,
    					'request_from'    => 'POS',
    					'taxable_total'   => isset($raw['total']['taxable_total'])?$raw['total']['taxable_total']:'',
    					'total_w_tax'     => isset($raw['total']['total'])?$raw['total']['total']:'',
    					'status'          => 'Approve',
    					'status_action_report' => isset($status_action_json)?json_encode($status_action_json):'',
    					'dinein_table_number' =>isset($_SESSION['pos_data']['floorid_table']['table_id'])?$_SESSION['pos_data']['floorid_table']['table_id']:'',
    					'dinein_floor_id' =>isset($_SESSION['pos_data']['floorid_table']['floor_id'])?$_SESSION['pos_data']['floorid_table']['floor_id']:'',
    					'delivery_charge' => isset($raw['total']['delivery_charges'])?$raw['total']['delivery_charges']:'',
    					'delivery_date'   => isset($order_delivery_date)?$order_delivery_date:'',
    					'delivery_time'   => isset($_SESSION['pos_data']['order_delivery_time'])?$_SESSION['pos_data']['order_delivery_time']:'',
    					'delivery_asap'   => isset($_SESSION['pos_data']['delivery_asap'])?$_SESSION['pos_data']['delivery_asap']:'',
    					'date_created'    => FunctionsV3::dateNow(),
    					'ip_address'      => $_SERVER['REMOTE_ADDR'],
    					'delivery_instruction'=>isset($this->data['delivery_instruction'])?$p->purify($this->data['delivery_instruction']):'',
    					'payment_provider_name'=> isset($this->data['payment_provider_name'])?$this->data['payment_provider_name']:'',
    					'waiter_id'       => $this->data['waiter_id'] ? $this->data['waiter_id']:'',
    					'calculation_method'=> FunctionsV3::getReceiptCalculationMethod()
    				);

    				if (isset($raw['total']['discounted_amount']))
    				{
    					if ($raw['total']['discounted_amount']>=0.0001)
    					{
    						$params['discounted_amount']   = $raw['total']['discounted_amount'];
    						$params['discount_percentage'] = $raw['total']['merchant_discount_amount'];
    					}
    				}

    				/*VOUCHER*/
    				$has_voucher=false;
    				if (isset($_SESSION['voucher_code']))
    				{
    					if (is_array($_SESSION['voucher_code']))
    					{
    						$params['voucher_amount']= $_SESSION['voucher_code']['amount'];
    						$params['voucher_code']  = $_SESSION['voucher_code']['voucher_name'];
    						$params['voucher_type']  = $_SESSION['voucher_code']['voucher_type'];
    						$has_voucher=true;
    					}
    				}

    				/** add tips */
    				$params['cart_tip_percentage']=isset($this->data['cart_tip_percentage'])?$this->data['cart_tip_percentage']:'0.0000';
    				$params['cart_tip_value']     = isset($this->data['cart_tip_value'])?$this->data['cart_tip_value']:'0.0000';


    				/*Commission*/
    				if ( Yii::app()->functions->isMerchantCommission($this->data['merchant_id']))
    				{
    					$admin_commision_ontop=Yii::app()->functions->getOptionAdmin('admin_commision_ontop');
    					if ( $com=Yii::app()->functions->getMerchantCommission($this->data['merchant_id']))
    					{
    						$params['percent_commision']=$com;
    						$params['total_commission'] =($com/100)*$params['total_w_tax'];
    						$params['merchant_earnings']=$params['total_w_tax']-$params['total_commission'];
    						if ( $admin_commision_ontop==1)
    						{
    							$params['total_commission'] =($com/100)*$params['sub_total'];
    							$params['commision_ontop']  =$admin_commision_ontop;
    							$params['merchant_earnings']=$params['sub_total']-$params['total_commission'];
    						}
    					}
    					/** check if merchant commission is fixed  */
    					$merchant_com_details=Yii::app()->functions->getMerchantCommissionDetails($this->data['merchant_id']);
    					if ( $merchant_com_details['commision_type']=="fixed")
    					{
    						$params['percent_commision'] = $merchant_com_details['percent_commision'];
    						$params['total_commission']  = $merchant_com_details['percent_commision'];
    						$params['merchant_earnings'] = $params['total_w_tax']-$merchant_com_details['percent_commision'];
    						$params['commision_type']    = 'fixed';

    						if ( $admin_commision_ontop==1)
    						{
    							$params['merchant_earnings']=$params['sub_total']-$merchant_com_details['percent_commision'];
    						}
    					}
    				}
    				/** end commission condition*/
    				if(isset($raw['total']))
    				{
    					if(isset($raw['total']['merchant_packaging_charge']))
    					{
    						if(is_numeric($raw['total']['merchant_packaging_charge']))
    						{
    							$params['packaging'] = $raw['total']['merchant_packaging_charge'];
    						}
    					}
    				}
    				/** card fee */
    				if ( !empty($card_fee) && $card_fee>=0.1)
    				{
    					$params['card_fee']=$card_fee;
    				}
    				/*if has address book selected*/
    				if ( isset($this->data['address_book_id']))
    				{
    					if ($address_book=Yii::app()->functions->getAddressBookByID($this->data['address_book_id']))
    					{
    						$this->data['street']        = $address_book['street'];
    						$this->data['city']          = $address_book['city'];
    						$this->data['state']         = $address_book['state'];
    						$this->data['zipcode']       = $address_book['zipcode'];
    						$this->data['location_name'] = $address_book['location_name'];
    					}
    				}
    				$country_code='';
    				$country_name='';

    				if ( Yii::app()->functions->getOptionAdmin('website_enabled_map_address')==2)
    				{
    					if (isset($this->data['map_address_toogle']))
    					{
    						if ( $this->data['map_address_toogle']==2)
    						{
    							$geo_res=FunctionsV3::latToAdress($this->data['map_address_lat'],
    								$this->data['map_address_lng']);

    							if ($geo_res)
    							{
    								$this->data['street'] = isset($geo_res['address'])?$geo_res['address']." ":'';
    								$this->data['city']   = isset($geo_res['city'])?$geo_res['city']:'';
    								$this->data['state']  = isset($geo_res['state'])?$geo_res['state']:'';
    								$this->data['zipcode']= isset($geo_res['zip'])?$geo_res['zip']:'';

    								$country_code = isset($geo_res['country_code'])?$geo_res['country_code']:'';
    								$country_name = isset($geo_res['country'])?$geo_res['country']:'';
    							}
    							else
    							{
    								$this->msg=t("Sorry but something wrong when geocoding your address");
    								return false;
    							}
    						}
    					}
    				}
    				/** check if item is taxable*/
    				if (Yii::app()->functions->getOption("merchant_tax_charges",$mtid)==2)
    				{
    					$params['donot_apply_tax_delivery']=2;
    				}
    				/*POINTS PROGRAM*/
    				if (FunctionsV3::hasModuleAddon("pointsprogram"))
    				{
    					if (isset($_SESSION['pts_redeem_amt']))
    					{
    						$params['points_discount']=$_SESSION['pts_redeem_amt'];
    					}
    				}
    				$params['order_id_token']=FunctionsV3::generateOrderToken();
    				$params['dinein_number_of_guest']=isset($_SESSION['pos_data']['floorid_table']['table_seat'])?$_SESSION['pos_data']['floorid_table']['table_seat']:'';
    				$params['dinein_special_instruction']=isset($_SESSION['pos_data']['floorid_table']['dineininstruction'])?$_SESSION['pos_data']['floorid_table']['dineininstruction']:'';

    				if($this->insertData("{{order}}",$params))
    				{
    					$order_id=Yii::app()->db->getLastInsertID();

    					/*POINTS PROGRAM*/
    					if(!isset($this->data['is_guest_checkout']))
    					{
    						if (FunctionsV3::hasModuleAddon("pointsprogram"))
    						{
    							PointsProgram::saveEarnPoints(isset($_SESSION['pts_earn'])?$_SESSION['pts_earn']:'', Yii::app()->functions->getClientId(), $this->data['merchant_id'], $order_id, $this->data['payment_opt'], $params['status'], $order_id );

    							if (isset($_SESSION['pts_redeem_points']))
    							{
    								PointsProgram::saveExpensesPoints($_SESSION['pts_redeem_points'], $_SESSION['pts_redeem_amt'], Yii::app()->functions->getClientId(), $this->data['merchant_id'], $order_id, $this->data['payment_opt'] );
    							}
    						}
    					}

    					/** add delivery address */
    					if ($_SESSION['pos_data']['order_type']=="delivery")
    					{
    						$params_address=array(
    							'order_id'      => $order_id,
    							'client_id'     => Yii::app()->functions->getClientId(),
    							'street'        => isset($_SESSION['pos_data']['select_address']['street'])?$p->purify($_SESSION['pos_data']['select_address']['street']):'',
    							'city'          => isset($_SESSION['pos_data']['select_address']['city'])?$p->purify($_SESSION['pos_data']['select_address']['city']):'',
    							'state'         => isset($_SESSION['pos_data']['select_address']['state'])?$p->purify($_SESSION['pos_data']['select_address']['state']):'',
    							'zipcode'       => isset($_SESSION['pos_data']['select_address']['zipcode'])?$p->purify($_SESSION['pos_data']['select_address']['zipcode']):'',
    							'location_name' => isset($_SESSION['pos_data']['select_address']['location_name'])?$p->purify($_SESSION['pos_data']['select_address']['location_name']):'',
    							'country'       => Yii::app()->functions->adminCountry(),
    							'date_created'  => FunctionsV3::dateNow(),
    							'ip_address'    => $_SERVER['REMOTE_ADDR'],
    							'contact_phone' => $p->purify($_SESSION['pos_data']['contact_phone'])
    						);

    						if (!empty($country_name))
    						{
    							$params_address['country']=$country_name;
    						}

    						if(isset($this->data['map_address_lat']))
    						{
    							if(!empty($this->data['map_address_lat']))
    							{
    								$params_address['google_lat']=$this->data['map_address_lat'];
    							}
    						}

    						if(isset($this->data['map_address_lng']))
    						{
    							if(!empty($this->data['map_address_lng']))
    							{
    								$params_address['google_lng']=$this->data['map_address_lng'];
    							}
    						}

    						if(isset($geo_res))
    						{
    							if(isset($geo_res['formatted_address']))
    							{
    								$params_address['formatted_address']=$geo_res['formatted_address'];
    							}
    						}

    						if(isset($this->data['area_name']))
    						{
    							$params_address['area_name']=$this->data['area_name'];
    						}

    						if(isset($this->data['map_accurate_address_lat']))
    						{
    							if(!empty($this->data['map_accurate_address_lat']))
    							{
    								$params_address['google_lat']=$this->data['map_accurate_address_lat'];
    							}
    						}

    						if(isset($this->data['map_accurate_address_lng']))
    						{
    							if(!empty($this->data['map_accurate_address_lng']))
    							{
    								$params_address['google_lng']=$this->data['map_accurate_address_lng'];
    							}
    						}
    						$this->insertData("{{order_delivery_address}}",$params_address);

    						/** quick update mobile*/
    						$params_mobile=array(
    							'contact_phone'=> $p->purify($_SESSION['pos_data']['contact_phone']),
    							'location_name'=> isset($_SESSION['pos_data']['location_name'])?$p->purify($_SESSION['pos_data']['location_name']):''
    						);
    						$this->updateData("{{client}}",$params_mobile,'client_id',Yii::app()->functions->getClientId());
    					}
    					/*VOUCHER*/
    					if ($has_voucher==TRUE){
    						Yii::app()->functions->updateVoucher($_SESSION['voucher_code']['voucher_name'],Yii::app()->functions->getClientId(),$order_id);
    					}

    					$item_status_action_json                = array();
    					$item_status_action_json[]['not_ready'] = FunctionsV3::dateNow();

    					

    					foreach($raw['item'] as $val) 
    					{
    						$params_order_details = array(
    							'order_id'         => $order_id,
    							'client_id'        => Yii::app()->functions->getClientId(),
    							'item_id'          => isset($val['item_id'])?$val['item_id']:'',
    							'item_name'        => isset($val['item_name'])?$val['item_name']:'',
    							'food_category'    => Yii::app()->functions->getComboFoodTypeByItemId($val['item_id']),
    							'order_notes'      => isset($val['order_notes'])?$val['order_notes']:'',
    							'normal_price'     => isset($val['normal_price'])?$val['normal_price']:'',
    							'discounted_price' => isset($val['discounted_price'])?$val['discounted_price']:'',
    							'size'             => isset($val['size_words'])?$val['size_words']:'',
    							'qty'              => isset($val['qty'])?$val['qty']:'',
    							'addon'            => isset($val['sub_item'])?json_encode($val['sub_item']):'',
		    					  'cooking_ref'      => '',//isset($val['cooking_ref'])?json_encode($val['cooking_ref']):'',
		    					  'kitchen_id'       => isset($val['kitchen_id'])?$val['kitchen_id']:'',
		    					  'ingredients'      => isset($val['ingredients'])?json_encode($val['ingredients']):'',
		    					  'non_taxable'      => isset($val['non_taxable'])?$val['non_taxable']:1,
		    					  'cooking_rec'      => (isset($val['cooking_rec'])!='')?$val['cooking_rec']:0,
		    					  'completed_qty'    => 0,
		    					  'gross_total'      => 0,
		    					  'subtotal'         => 0,
		    					  'item_status'      => 'not_ready',
		    					  'item_status_action_report' => isset($item_status_action_json)?json_encode($item_status_action_json):'',
		    					  'item_time'        => '00:00',
		    					  'process_time'     => isset($val['process_time'])?$val['process_time']:1,
		    					  //'kitchen_allocation_id' =>Yii::app()->functions->fetchKitchenId($val['item_id']),
		    					);
    						$this->insertData("{{order_details}}",$params_order_details);
    						if(is_array($val['sub_item']) && count($val['sub_item']) >= 1){
    							foreach ($val['sub_item'] as $key_a => $value_a) {
    								$sub_order_details = array(
    									'order_id'         => $order_id,
    									'client_id'        => Yii::app()->functions->getClientId(),
    									'item_id'          => isset($value_a['addon_id'])?$value_a['addon_id']:'',
    									'item_name'        => isset($value_a['addon_name'])?$value_a['addon_name']:'',
    									'food_category'    => 'addon',
    									'addon_id'         => isset($value_a['addon_id'])?$value_a['addon_id']:'',
    									'qty'              => isset($value_a['addon_qty'])?$value_a['addon_qty']:'',
    									'normal_price'     => isset($value_a['normal_price'])?$value_a['normal_price']:'',
				    					  'cooking_ref'      => '',//isset($value_a['cooking_ref'])?json_encode($value_a['cooking_ref']):'',
				    					  'cooking_rec'      => (isset($val['cooking_rec'])!='')?$val['cooking_rec']:0,
				    					  'kitchen_id'       => isset($value_a['kitchen_id'])?$value_a['kitchen_id']:'',
				    					  'ingredients'      => isset($value_a['add_on_ingredient'])?json_encode($value_a['add_on_ingredient']):'',
				    					  'completed_qty'    => 0,
				    					  'gross_total'      => 0,
				    					  'subtotal'         => 0,
				    					  'item_status'      => 'not_ready',
				    					  'item_status_action_report' => isset($item_status_action_json)?json_encode($item_status_action_json):'',
				    					  'item_time'        => '00:00',
				    					  'process_time'     =>  isset($value_a['preparing_time'])?$value_a['preparing_time']:'',
				    					);
    								$this->insertData("{{order_details}}",$sub_order_details);
    							}
    						}
    					}

    					/*PICKUP TRANSACTION SAVE MOBILE NUMBER*/
    					if ($_SESSION['pos_data']['order_type']=="pickup")
    					{
    						$this->updateData("{{client}}", array('contact_phone'=>$_SESSION['pos_data']['contact_phone'] ),'client_id', Yii::app()->functions->getClientId());
    					}
    					$this->code=1;
    					switch ($this->data['payment_opt']){
    						case "cod":
    						case "ccr":
    						$this->msg=Yii::t("default","Your order has been placed.");
    						break;

    						case "obd":
    						FunctionsV3::sendBankInstructionPurchase($mtid, $order_id, isset($params['total_w_tax'])?$params['total_w_tax']:0, Yii::app()->functions->getClientId());
    						$this->msg=Yii::t("default","Your order has been placed.");
    						break;

    						default:
    						$this->msg=Yii::t("default","Your order has been placed.");
    						break;
    					}
    					$payment_action=$this->data['payment_opt']."init";
    				}
    				else
    				{
    					$this->msg=Yii::t("default","ERROR: Cannot insert records.");
    				}
    			}
    			else
    			{
    				$this->msg=Yii::t("default","ERROR: Something went wrong");
    			}
    		}
    		else
    		{
    			$this->msg=Yii::app()->functions->msg;
    		}
    	}
    	else
    	{
    		$this->msg=Yii::t("default","Sorry but your order is empty");
    	}
    }
}
