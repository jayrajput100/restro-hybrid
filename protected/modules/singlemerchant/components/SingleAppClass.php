<?php
class SingleAppClass
{
	public static function moduleBaseUrl()
	{
		return Yii::app()->getBaseUrl(true)."/protected/modules/singlemerchant";
	}
	
	public static function moduleName()
	{
		return Yii::app()->controller->module->id;
	}
	
	public static function getMerchantId()
	{
		return Yii::app()->functions->getMerchantID();	
	}
	
	public static function registrationType()
	{
		return 'fcm';
	}
	
	public static function t($message='')
	{
		return Yii::t("singleapp",$message);
	}
	
	public static function validateKeys($keys='')
	{	
		if(empty($keys)){
    		return false;
    	}
    	
		 $DbExt=new DbExt; 
		 $stmt="
		 SELECT 
		 merchant_id,
		 single_app_keys,
		 restaurant_name,
		 status
		 FROM
		 {{merchant}}
		 WHERE
		 single_app_keys="[REDACTED]"
		 LIMIT 0,1
		 "; 
		 if ($res = $DbExt->rst($stmt)){
		 	unset($DbExt);
		 	return $res[0];
		 }
		 unset($DbExt);
		 return false;
	}
	
	public static function getCategory($merchant_id='',$page=0, $limit=0)
	{
		if(empty($merchant_id)){
    		return false;
    	}
    	
		$DbExt=new DbExt;
		$stmt="
		SELECT 
		cat_id,
		category_name,
		category_description,
		photo,
		dish,
		category_name_trans,
		category_description_trans
		FROM
		{{category}}
		WHERE 
		merchant_id= ".FunctionsV3::q($merchant_id)."
		AND status in ('publish','published')		
		ORDER BY sequence ASC
		LIMIT $page,$limit
		";		
		if(isset($_GET['debug'])){	     
	        dump($stmt);	        
        }
        
        $trans=getOptionA('enabled_multiple_translation'); 
        $new_data = array();
        $p = new CHtmlPurifier();
        
        if ($res = $DbExt->rst($stmt)){        	
        	if ( $trans==2 && isset($_GET['lang'])){
        		//Yii::app()->language;
        		foreach ($res as $val) {        			
        			$category_name_trans = json_decode($val['category_name_trans'],true);
        			$val['category_name_trans']=$category_name_trans;
        			        			        			
        			$val['category_name']=stripslashes(qTranslate($val['category_name'],'category_name',$val));
        			
        			if(!empty($val['photo'])){
        			   $val['photo_url'] = self::getImage($val['photo']);
        			} else $val['photo_url'] = self::getImage(getOption($merchant_id,'singleapp_default_image'));
        			        			
        			$category_description = json_decode($val['category_description_trans'],true);        			
        			$val['category_description_trans']=$category_description; 
        			$val['category_description'] = qTranslate($val['category_description'],'category_description',$val);
        			$val['category_description'] = $p->purify($val['category_description']);
        			        			
        			$val['dish_list'] = self::getDishPics(isset($val['dish'])?$val['dish']:'');	        			
        			$new_data[]= $val;
        		}
        	} else {
        		foreach ($res as $val) {
        			$val['category_name']=stripslashes($val['category_name']);
        			
        			if(!empty($val['photo'])){
        			   $val['photo_url'] = self::getImage($val['photo']);
        			} else $val['photo_url'] = self::getImage(getOption($merchant_id,'singleapp_default_image'));
        			
        			$val['category_description'] = $p->purify($val['category_description']);
        			$val['dish_list'] = self::getDishPics(isset($val['dish'])?$val['dish']:'');	        			
        			$new_data[]= $val;
        		}
        	}
        	return $new_data;        	        	
	    }
	    return false;
	}	
	
	public static function getImage($image='')
	{	
		$url='';	
		$default="default-logo.png";
		$path_to_upload=Yii::getPathOfAlias('webroot')."/upload/";				
		
		if (!empty($image)){			
			if (file_exists($path_to_upload."/$image")){							
				$default=$image;				
				$url = Yii::app()->getBaseUrl(true)."/upload/$default";
			} else $url=self::moduleBaseUrl()."/assets/images/$default";
		} else $url=self::moduleBaseUrl()."/assets/images/$default";
		return $url;
	}
	
	public static function getImage2($image='')
	{	
		$url='';			
		$path_to_upload=Yii::getPathOfAlias('webroot')."/upload/";				
		
		if (!empty($image)){			
			if (file_exists($path_to_upload."/$image")){														
				$url = Yii::app()->getBaseUrl(true)."/upload/$image";
			}
		} 
		return $url;
	}	
	
	public static function getAvatar($client_id='')
    {
    	
    	if($client_id>0){
	    	if ( $res= Yii::app()->functions->getClientInfo($client_id) ){
	    		$file=$res['avatar'];
	    	} else $file='avatar.jpg';
    	} else $file='avatar.jpg';
    	
    	if (empty($file)){
    		$file='avatar.jpg';
    	}
    	    	    
    	$path=Yii::getPathOfAlias('webroot')."/upload/$file";
    	
    	if ( file_exists($path) ){       		 		    	
    		return Yii::app()->getBaseUrl(true)."/upload/$file";
    	} else return websiteUrl()."/assets/images/avatar.jpg";    	
    }
	
    public static function getGallerPicURL($filename='')
    {
    	$path=Yii::getPathOfAlias('webroot')."/upload/$filename";  
    	if(file_exists($path)){
    		return Yii::app()->getBaseUrl(true)."/upload/$filename";
    	} 
    	return false;
    }
    
	public static function getDishPics($list='')
    {
    	$dish_list = array();
    	$dish = json_decode($list,true);
		if(is_array($dish) && count($dish)>=1){
			foreach ($dish as $dish_id) {
				if($dish_info = Yii::app()->functions->GetDish($dish_id)){								
					if ($icon_link = self::getGallerPicURL($dish_info['photo'])){
						$dish_list[]=$icon_link;
					}							
				}						
			}
			
		} else $dish_list='';
		return $dish_list;
    }
    
    public static function getPrices($price='',$discount=0)
    {    	    	
    	$new_price = array();
    	$price = !empty($price)? json_decode($price,true) : false;
    	if(is_array($price) && count($price)>=1){
    		foreach ($price as $size_id =>  $presyo) {
    			//dump($size_id."=>".$presyo);
    			$size_name = '';
    			if ($resp = Yii::app()->functions->getSize($size_id)){    		
    						    				
    				$size_name_trans = json_decode($resp['size_name_trans'],true);
    				$resp['size_name_trans']=$size_name_trans;    				
    				$resp['size_name']=qTranslate($resp['size_name'],'size_name',$resp);        	
    				
    				$size_name = $resp['size_name'];
    			}
    			
    			$formatted_price='';
    			if(!empty($size_name)){
    				//$formatted_price = "$size_name ".FunctionsV3::prettyPrice($presyo);
    				$formatted_price = FunctionsV3::prettyPrice($presyo);
    			} else $formatted_price = FunctionsV3::prettyPrice($presyo);
    			
    			$discount_price = 0;
    			if($discount>0.0001){
    				$discount_price = $presyo-$discount;
    			}
    			
    			$new_price []  = array(
    			  'price'=>$presyo,
    			  'formatted_price'=>$formatted_price,
    			  'discount'=>$discount,
    			  'discount_price'=>$discount_price,
    			  'formatted_discount_price'=>FunctionsV3::prettyPrice($discount_price),
    			  'size'=>$size_name,
    			  'size_id'=>$size_id,
    			  'size_trans'=>'',
    			);
    		}
    		return $new_price;
    	}
    	return false;
    }
    
    public static function getCart($device_id='')
    {
    	if(empty($device_id)){
    		return false;
    	}
    	
    	$DbExt=new DbExt;
    	$stmt="SELECT * FROM
    	{{singleapp_cart}}
    	WHERE
    	device_id=".FunctionsV3::q($device_id)."
    	LIMIT 0,1
    	";
    	if($res=$DbExt->rst($stmt)){
    		return $res[0];
    	}
    	return false;
    }    
    
    public static function removeVoucher($device_id='')
    {
    	if(empty($device_id)){
    		return false;
    	}
    	
    	$DbExt=new DbExt;
    	$params = array(
    	  'date_modified'=>FunctionsV3::dateNow(),
    	  'voucher_details'=>''
    	);
    	$DbExt->updateData("{{singleapp_cart}}",$params,'device_id',$device_id);
    }
    
    public static function removeTip($device_id='')
    {
    	if(empty($device_id)){
    		return false;
    	}
    	
    	$DbExt=new DbExt;
    	$params = array(
    	  'date_modified'=>FunctionsV3::dateNow(),
    	  'tips'=>''
    	);
    	$DbExt->updateData("{{singleapp_cart}}",$params,'device_id',$device_id);
    }
    
    public static function createTimeRange($start, $end, $interval = '30 mins', $format = '12') {
	    $startTime = strtotime($start); 
	    $endTime   = strtotime($end);
	    $returnTimeFormat = ($format == '12')?'g:i:s A':'G:i:s';
	
	    $current   = time(); 
	    $addTime   = strtotime('+'.$interval, $current); 
	    $diff      = $addTime - $current;
	
	    $times = array(); 	    
	    while ($startTime < $endTime) { 
	        $times[] = date($returnTimeFormat, $startTime); 
	        $startTime += $diff; 
	    } 
	    $times[] = date($returnTimeFormat, $startTime); 
	    return $times; 
	}
	
	public static function parseValidatorError($error='')
	{
		$error_string='';
		if (is_array($error) && count($error)>=1){
			foreach ($error as $val) {
				$error_string.="$val\n";
			}
		}
		return $error_string;		
	}		
	
    public static function generateUniqueToken($length,$unique_text=''){	
		$key = '';
	    $keys = array_merge(range(0, 9), range('a', 'z'));	
	    for ($i = 0; $i < $length; $i++) {
	        $key .= $keys[array_rand($keys)];
	    }	
	    return $key.md5($unique_text);
	}	
	
    public static function getCustomerByToken($token='')
    {
    	if(empty($token)){
    		return false;
    	}
    	$DbExt=new DbExt;
    	$stmt="SELECT * FROM
    	{{client}}
    	WHERE
    	token=".FunctionsV3::q($token)."
    	AND status IN ('active')
    	LIMIT 0,1
    	";
    	if($res=$DbExt->rst($stmt)){
    		return $res[0];
    	}
    	return false;
    }    	
    
    public static function clearCart($device_id='')
    {    	
    	if(empty($device_id)){
    		return false;
    	}
    	
    	$db=new DbExt;
    	$db->qry("DELETE FROM
    	{{singleapp_cart}}
    	WHERE
    	device_id=".FunctionsV3::q($device_id)."
    	");
    }
    
    public static function getCartContent($device_id='',$data=array())
    {
    	if(empty($device_id)){
    		return false;
    	}
    	
    	if($res=SingleAppClass::getCart($device_id)){
    		$cart=json_decode($res['cart'],true);
    		
    		if($res['tips']>0.0001){
				$data['cart_tip_percentage']=$res['tips'];
				$data['tip_enabled']=2;
				$data['tip_percent']=$res['tips'];
			}
			
    		$voucher_details = !empty($res['voucher_details'])?json_decode($res['voucher_details'],true):false;	
			if(is_array($voucher_details) && count($voucher_details)>=1){
				$data['voucher_name']=$voucher_details['voucher_name'];
				$data['voucher_amount']=$voucher_details['amount'];
				$data['voucher_type']=$voucher_details['voucher_type'];
			}
			
			if($res['points_apply']>0.0001){
				$data['points_apply']=$res['points_apply'];
			}
			if($res['points_amount']>0.0001){
				$data['points_amount']=$res['points_amount'];
			}
			
			/*DELIVERY FEE*/
			unset($_SESSION['shipping_fee']);
			if($res['delivery_fee']>0.0001){
				$data['delivery_charge']=$res['delivery_fee'];
			}
								
			$cart_details = $res;
			unset($cart_details['cart']);		
			unset($cart_details['device_id']);
			unset($cart_details['cart_id']);			
			
			Yii::app()->functions->displayOrderHTML( $data,$cart );
			$code = Yii::app()->functions->code;
			$msg  = Yii::app()->functions->msg;
			if ($code==1){
				$details = Yii::app()->functions->details['raw'];
				return $details;
			}
    	}
    	return false;
    }
    
    public static function appLogin($username='', $password='')
    {
    	if(empty($username)){
    		return false;
    	}
    	if(empty($password)){
    		return false;
    	}
    	
    	$db=new DbExt;
    	$stmt="
    	SELECT 
    	client_id,
    	first_name,
    	last_name,
    	email_address,
    	token,
    	contact_phone
    	FROM {{client}}
    	WHERE
    	email_address = ".FunctionsV3::q($username)."
    	AND
    	password = "[REDACTED]"
    	AND
    	status IN ('active')
    	LIMIT 0,1
    	";    	
    	if ($res=$db->rst($stmt)){
    		return $res[0];
    	} else {
    		$stmt="
	    	SELECT 
	    	client_id,
	    	first_name,
	    	last_name,
	    	email_address,
	    	token,
	    	contact_phone
	    	FROM {{client}}
	    	WHERE
	    	contact_phone LIKE ".FunctionsV3::q( "%".$username)."
	    	AND
	    	password = "[REDACTED]"
	    	AND
    	    status IN ('active')
	    	LIMIT 0,1
	    	";    	    		
    		if ($res=$db->rst($stmt)){
    			return $res[0];
    		}
    	}
    	return false;
    }
    
    public static function getCreditCards($client_id='')
    {
    	if(empty($client_id)){
    		return false;
    	}
    	
    	$db=new DbExt;
    	$stmt="
    	SELECT cc_id,credit_card_number
    	FROM {{client_cc}}
    	WHERE
    	client_id = ".FunctionsV3::q($client_id)."
    	ORDER BY cc_id DESC
    	";
    	if ($res=$db->rst($stmt)){
    		return $res;
    	}
        return false;
    }
    
    public static function getAddressBookByClient($client_id='')
    {
    	if(empty($client_id)){
    		return false;
    	}
    	
    	$db_ext=new DbExt;    	
    	$stmt="SELECT      	       
    	       concat(street,' ',city,' ',state,' ',zipcode) as address,
    	       id,location_name,country_code,as_default
    	       FROM
    	       {{address_book}}
    	       WHERE
    	       client_id =".FunctionsV3::q($client_id)."
    	       ORDER BY street ASC    	       
    	";    	    	
    	if ($res=$db_ext->rst($stmt)){    		
    		return $res;
    	}
    	return false;
    } 	       
    
    public static function getMerchantLogo($merchant_id='')
	{		
		if ( !$logo = getOption($merchant_id,'merchant_photo') ){			
			$logo = Yii::app()->functions->getOptionAdmin('mobile_default_image_not_available');
			if (empty($logo)){
			   $logo="default-logo.png";
			}
		}		
		$path_to_upload=Yii::getPathOfAlias('webroot')."/upload/";			
		if (file_exists($path_to_upload."/$logo")){
			return Yii::app()->getBaseUrl(true)."/upload/$logo";
		} 
		return self::moduleBaseUrl()."/assets/images/$logo";				
	}     
    
	public static function receiptFormater($label='', $val='')
	{
		return array(
		  'label'=>self::t($label),
		  'value'=>$val
		);
	}
	
    public static function getOpeningHours($merchant_id='')
	{
		if(empty($merchant_id)){
    		return false;
    	}
    	
        $stores_open_day=Yii::app()->functions->getOption("stores_open_day",$merchant_id);
		$stores_open_starts=Yii::app()->functions->getOption("stores_open_starts",$merchant_id);
		$stores_open_ends=Yii::app()->functions->getOption("stores_open_ends",$merchant_id);
		$stores_open_custom_text=Yii::app()->functions->getOption("stores_open_custom_text",$merchant_id);
		
		$stores_open_day=!empty($stores_open_day)?(array)json_decode($stores_open_day):false;
		$stores_open_starts=!empty($stores_open_starts)?(array)json_decode($stores_open_starts):false;
		$stores_open_ends=!empty($stores_open_ends)?(array)json_decode($stores_open_ends):false;
		$stores_open_custom_text=!empty($stores_open_custom_text)?(array)json_decode($stores_open_custom_text):false;
		
		
		$stores_open_pm_start=Yii::app()->functions->getOption("stores_open_pm_start",$merchant_id);
		$stores_open_pm_start=!empty($stores_open_pm_start)?(array)json_decode($stores_open_pm_start):false;
		
		$stores_open_pm_ends=Yii::app()->functions->getOption("stores_open_pm_ends",$merchant_id);
		$stores_open_pm_ends=!empty($stores_open_pm_ends)?(array)json_decode($stores_open_pm_ends):false;		
												
		$open_starts='';
		$open_ends='';
		$open_text='';
		$data=array();
				
		if (is_array($stores_open_day) && count($stores_open_day)>=1){
			foreach ($stores_open_day as $val_open) {	
				if (array_key_exists($val_open,(array)$stores_open_starts)){
					$open_starts=timeFormat($stores_open_starts[$val_open],true);
				}							
				if (array_key_exists($val_open,(array)$stores_open_ends)){
					$open_ends=timeFormat($stores_open_ends[$val_open],true);
				}							
				if (array_key_exists($val_open,(array)$stores_open_custom_text)){
					$open_text=$stores_open_custom_text[$val_open];
				}					
				
				$pm_starts=''; $pm_ends=''; $pm_opens='';
				if (array_key_exists($val_open,(array)$stores_open_pm_start)){
					$pm_starts=timeFormat($stores_open_pm_start[$val_open],true);
				}											
				if (array_key_exists($val_open,(array)$stores_open_pm_ends)){
					$pm_ends=timeFormat($stores_open_pm_ends[$val_open],true);
				}												
				
				$full_time='';
				if (!empty($open_starts) && !empty($open_ends)){					
					$full_time=$open_starts."-".$open_ends;
				}			
				if (!empty($pm_starts) && !empty($pm_ends)){
					if ( !empty($full_time)){
						$full_time.="x";
					}				
					$full_time.="$pm_starts-$pm_ends";
				}												
								
				$data[$val_open]=array(
				  'day'=>$val_open,
				  'hours'=>$full_time				  
				);
				
				$open_starts='';
		        $open_ends='';
		        $open_text='';
			}
			return $data;
		}			
		return false;		
	}	
	
	public static function getBookAddress($street='', $city='', $state='' )
	{
		$db=new DbExt;
		$stmt="SELECT * FROM
		{{address_book}}
		WHERE
		street=".FunctionsV3::q($street)."
		AND
		city = ".FunctionsV3::q($city)."
		AND
		state = ".FunctionsV3::q($state)."
		LIMIT 0,1
		";
		if ($res = $db->rst($stmt)){
			return $res;
		}
		return false;
	}
	
	public static function getPaypalCredentials($merchant_id='')
	{
		if(empty($merchant_id)){
    		return false;
    	}
    	
		if ( FunctionsV3::isMerchantPaymentToUseAdmin($merchant_id)){
		   $paypal_mobile_enabled=getOptionA('adm_paypal_mobile_enabled');
	   	   $paypal_fee=getOptionA("admin_paypal_fee");	   	   
	   	   $paypal_mobile_mode=getOptionA('adm_paypal_mobile_mode');
	   	   $paypal_client_id=getOptionA('adm_paypal_mobile_clientid');
		} else {
		   $paypal_mobile_enabled=getOption($merchant_id,'mt_paypal_mobile_enabled');
	   	   $paypal_fee=getOption($merchant_id,'merchant_paypal_fee');	   	   
	   	   $paypal_mobile_mode=getOption($merchant_id,'mt_paypal_mobile_mode');
	   	   $paypal_client_id=getOption($merchant_id,'mt_paypal_mobile_clientid');
		}		
		if ($paypal_mobile_enabled=="yes"){
			return  array(
			  'enabled'=>$paypal_mobile_enabled,
			  'fee'=>$paypal_fee,
			  'mode'=>strtolower($paypal_mobile_mode),
			  'client_id'=>$paypal_client_id
			);
		}
		return false;
	}
	
	public static function getStripeCredentials($merchant_id='')
	{
		if(empty($merchant_id)){
    		return false;
    	}
    	
		$enabled = false; $mode = ''; $secret_key=''; $publish_key='';
		if ( FunctionsV3::isMerchantPaymentToUseAdmin($merchant_id)){
			
			$enabled = getOptionA('admin_stripe_enabled');
			if($enabled=="yes"){
				$enabled=true;
			}
			$mode = strtolower(getOptionA('admin_stripe_mode'));
			if($mode=="sandbox"){
			   $secret_key = getOptionA('admin_sanbox_stripe_secret_key');
			   $publish_key = getOptionA('admin_sandbox_stripe_pub_key');
			} else if ($mode=="live") {						
			   $secret_key = getOptionA('admin_live_stripe_secret_key');
			   $publish_key = getOptionA('admin_live_stripe_pub_key');
			}		
		} else {
			$enabled = getOption($merchant_id,'stripe_enabled');
			if($enabled=="yes"){
				$enabled=true;
			}
			$mode = strtolower(getOption($merchant_id,'stripe_mode'));
			if($mode=="sandbox"){
			   $secret_key = getOption($merchant_id,'sanbox_stripe_secret_key');
			   $publish_key = getOption($merchant_id,'sandbox_stripe_pub_key');
			} else if ($mode=="live") {						
			   $secret_key = getOption($merchant_id,'live_stripe_secret_key');
			   $publish_key = getOption($merchant_id,'live_stripe_pub_key');
			}		
		}
		
		if ($enabled && !empty($secret_key) && !empty($publish_key)){
			return array(
			  'mode'=>$mode,
			  'secret_key'=>$secret_key,
			  'publish_key'=>$publish_key
			);
		}
		return false;
	}
	
	public static function getBraintreeCredentials($merchant_id='')
	{
		
		if(empty($merchant_id)){
    		return false;
    	}
    	
		$enabled = false; $mode = ''; $mtid=''; $public_key=''; $private_key='';
						
		if ( FunctionsV3::isMerchantPaymentToUseAdmin($merchant_id)){
			$enabled = getOptionA('admin_btr_enabled');
			$mode = getOptionA('admin_btr_mode');
			$mode = strtolower($mode);
			if($mode=="sandbox"){
				$mtid = getOptionA('sanbox_brain_mtid');
				$public_key = getOptionA('sanbox_brain_publickey');
				$private_key = getOptionA('sanbox_brain_privateckey');
			} else {
				$mtid = getOptionA('live_brain_mtid');
				$public_key = getOptionA('live_brain_publickey');
				$private_key = getOptionA('live_brain_privateckey');
			}
		} else {
			$enabled = getOption($merchant_id,'merchant_btr_enabled');
			$mode = getOption($merchant_id,'merchant_btr_mode');
			$mode = strtolower($mode);
			if($mode=="sandbox"){
				$mtid = getOption($merchant_id,'mt_sanbox_brain_mtid');
				$public_key = getOption($merchant_id,'mt_sanbox_brain_publickey');
				$private_key = getOption($merchant_id,'mt_sanbox_brain_privateckey');
			} else {
				$mtid = getOption($merchant_id,'mt_live_brain_mtid');
				$public_key = getOption($merchant_id,'mt_live_brain_publickey');
				$private_key = getOption($merchant_id,'mt_live_brain_privateckey');
			}
		}
		
		if($enabled==2){
			return array(
			  'mode'=>$mode,
			  'merchant_id'=>$mtid,
			  'public_key'=>$public_key,
			  'private_key'=>$private_key,
			);
		}			
		return false;
	}
	
	public static function getOrderDetails($order_id='')
	{
		if(empty($order_id)){
    		return false;
    	}
    	
		$_GET['backend']=''; 
	    if ($res = Yii::app()->functions->getOrder2($order_id) ){
	    	return $res;
	    }
	    return false;
	}
		
	public static function deliveryDateList($merchant_id='')
	{		
		$dates=array();
		$day=Yii::app()->functions->getOption("stores_open_day",$merchant_id);
		$day_open=!empty($day)?json_decode($day,true):false;
			
		if(is_array($day_open) && count($day_open)>=1){
			
			for ($i = 0; $i <= 30; $i++) {				
				$key=date("Y-m-d",strtotime("+$i day"));
				$key_day = strtolower(date("l",strtotime($key)));
				if(in_array($key_day,(array)$day_open)){
					$dates[$key] = FunctionsV3::prettyDate($key);
				}
			}
		} else {
			for ($i = 0; $i <= 30; $i++) {				
				$key=date("Y-m-d",strtotime("+$i day"));
				$dates[$key] = date("D F d Y",strtotime("+$i day"));
			}
		}
		return $dates;
	}
	
	public static function tipList()
	{
		return array(
	    	   '0.1'=>"10%",
	    	   '0.15'=>"15%",
	    	   '0.2'=>"20%",
	    	   '0.25'=>"25%"    	   
	    	);	
	}		
	
	public static function getAppLanguage()
	{
		$translation=array();
		$enabled_lang=FunctionsV3::getEnabledLanguage();		
		if(is_array($enabled_lang) && count($enabled_lang)>=1){			
			$path=Yii::getPathOfAlias('webroot')."/protected/messages";    	
    	    $res=scandir($path);
    	    if(is_array($res) && count($res)>=1){
    	    	foreach ($res as $val) {
    	    		if(in_array($val,$enabled_lang)){
    	    			$lang_path=$path."/$val/singleapp.php";        	    			
    	    			if (file_exists($lang_path)){    	    				
    	    				$temp_lang='';
		    				$temp_lang=require_once($lang_path);   		    				
		    				foreach ($temp_lang as $key=>$val_lang) {
		    					$translation[$key][$val]=$val_lang;
		    				}
    	    			}
    	    		}
    	    	}
    	    }    	     	    
		}
		return $translation;
	}	
	
	public static function generateMerchantKeys()
	{
		$single_app_keys=md5(Yii::app()->functions->generateCode(50));
		$db = new DbExt();
		$stmt = "
		SELECT single_app_keys
		FROM
		{{merchant}}
		WHERE single_app_keys = "[REDACTED]"
		LIMIT 0,1
		";
		if ( $res = $db->rst($stmt)){
			return self::generateMerchantKeys();
		} 
		return $single_app_keys;
	}
	
    public static function handleAll($order_id='', $merchant_id='', 
    $client_id='',$device_id='', $order_status='')
	{
		self::sendNotifications($order_id);
		
		/*POINTS ADDON*/
		if (FunctionsV3::hasModuleAddon("pointsprogram")){			
			if($res=SingleAppClass::getCart($device_id)){
				$points_earn = $res['points_earn'];
				PointsProgram::saveEarnPoints($points_earn,$client_id,$merchant_id,$order_id,'',$order_status);
				
				if ($res['points_apply']>=0.0001){
					PointsProgram::saveExpensesPoints(
					  $res['points_apply'],
					  $res['points_amount'],
					  $client_id,
					  $merchant_id,
					  $order_id,
					  ''
					);
				}
			}
		}
		
		/*SEND FAX*/
        Yii::app()->functions->sendFax($merchant_id,$order_id);
        
        if ( FunctionsV3::hasModuleAddon("driver")){
	     	Yii::app()->setImport(array(			
			  'application.modules.driver.components.*',
			));							
			Driver::addToTask($order_id);	     
	    }
	    
	    /*CLEAR CART*/
	    SingleAppClass::clearCart($device_id); 
	}

	public static function sendNotifications($order_id='')
	{
		$_GET['backend']=true; $print=array();
		if ( $data=Yii::app()->functions->getOrder2($order_id)){
			$merchant_id=$data['merchant_id'];
	        $json_details=!empty($data['json_details'])?json_decode($data['json_details'],true):false;				
	        if ( $json_details !=false){
	        	Yii::app()->functions->displayOrderHTML(array(
	        	  'order_id'=>$order_id,
				  'merchant_id'=>$data['merchant_id'],
				  'delivery_type'=>$data['trans_type'],
				  'delivery_charge'=>$data['delivery_charge'],
				  'packaging'=>$data['packaging'],
				  'cart_tip_value'=>$data['cart_tip_value'],
				  'cart_tip_percentage'=>$data['cart_tip_percentage']/100,
				  'card_fee'=>$data['card_fee'],
				  'tax'=>$data['tax'],
				  'points_discount'=>isset($data['points_discount'])?$data['points_discount']:'' /*POINTS PROGRAM*/,
				  'voucher_amount'=>$data['voucher_amount'],
				  'voucher_type'=>$data['voucher_type']
				  ),$json_details,true);
	        }
	        
	        $print[]=array( 'label'=> t("Customer Name"), 'value'=>$data['full_name'] );
	        $print[]=array( 'label'=> t("Merchant Name"), 'value'=>$data['merchant_name']);
	        if (isset($data['abn']) && !empty($data['abn'])){
	        	$print[]=array(
		         'label'=>Yii::t("default","ABN"),
		         'value'=>$data['abn']
		        );
	        }
	        $print[]=array('label'=>Yii::t("default","Telephone"),'value'=>$data['merchant_contact_phone']);
	        
	        $merchant_info=Yii::app()->functions->getMerchant(isset($merchant_id)?$merchant_id:'');
			$full_merchant_address=$merchant_info['street']." ".$merchant_info['city']. " ".$merchant_info['state'].
			" ".$merchant_info['post_code'];

	        $print[]=array('label'=>Yii::t("default","Address"),'value'=>$full_merchant_address);
	        
	        $print[]=array('label'=>Yii::t("default","TRN Type"),'value'=>t($data['trans_type']));
	        
	        $print[]=array(
	         'label'=>Yii::t("default","Payment Type"),
	         'value'=>FunctionsV3::prettyPaymentType('payment_order',$data['payment_type'],$order_id,$data['trans_type'])
	        );	       
	       
	        if ( $data['payment_provider_name']){
	        	$print[]=array('label'=>Yii::t("default","Card#"),'value'=>strtoupper($data['payment_provider_name']));
	        }
	        
	        if ( $data['payment_type'] =="pyp"){
	        	$paypal_info=Yii::app()->functions->getPaypalOrderPayment($order_id);
	        	$print[]=array(
                   'label'=>Yii::t("default","Paypal Transaction ID"),
	               'value'=>isset($paypal_info['TRANSACTIONID'])?$paypal_info['TRANSACTIONID']:''
	            );
	        }
	        	        
	        $print[]=array(
	         'label'=>Yii::t("default","Reference #"),
	         'value'=>Yii::app()->functions->formatOrderNumber($data['order_id'])
	        );
	        
	        if ( !empty($data['payment_reference'])){
	        	$print[]=array(
		          'label'=>Yii::t("default","Payment Ref"),
		          'value'=>isset($data['payment_reference'])?$data['payment_reference']:Yii::app()->functions->formatOrderNumber($data['order_id'])
		        );
	        }
	        
	        if ( $data['payment_type']=="ccr" || $data['payment_type']=="ocr"){
	        	$print[]=array(
		          'label'=>Yii::t("default","Card #"),
		          'value'=>Yii::app()->functions->maskCardnumber($data['credit_card_number'])
		        );
	        }
	        
	        $trn_date=date('M d,Y G:i:s',strtotime($data['date_created']));
	        $print[]=array(
	          'label'=>Yii::t("default","TRN Date"),
	          'value'=>$trn_date
	        );
	        	        
	        /*dump($data);
	        dump($print);
	        die();*/
	        
	        switch ($data['trans_type']) {
	        	case "delivery":	        		
	        		$print[]=array(
			         'label'=>Yii::t("default","Delivery Date"),
			         'value'=>Yii::app()->functions->translateDate($data['delivery_date'])
			        );
			        
			        if(!empty($data['delivery_time'])){
			           $print[]=array(
				         'label'=>Yii::t("default","Delivery Time"),
				         'value'=>Yii::app()->functions->timeFormat($data['delivery_time'],true)
				       );
			        }
			        
			        if(!empty($data['delivery_asap'])){
			        	$delivery_asap=$data['delivery_asap']==1?t("Yes"):'';
			        	$print[]=array(
						 'label'=>Yii::t("default","Deliver ASAP"),
						 'value'=>$delivery_asap
						);
			        }
			        
			        if (!empty($data['client_full_address'])){		         	
		         	   $delivery_address=$data['client_full_address'];
		            } else $delivery_address=$data['full_address'];		
		            		            
			        $print[]=array(
					  'label'=>Yii::t("default","Deliver to"),
					  'value'=>$delivery_address
					);
					
					$print[]=array(
					  'label'=>Yii::t("default","Delivery Instruction"),
					  'value'=>$data['delivery_instruction']
					);         
					
					$print[]=array(
					  'label'=>Yii::t("default","Location Name"),
					  'value'=>$data['location_name']
					);
		       
					$print[]=array(
					  'label'=>Yii::t("default","Contact Number"),
					  'value'=>$data['contact_phone']
					);
					
					if ($data['order_change']>=0.1){
						$print[]=array(
						  'label'=>Yii::t("default","Change"),
						  'value'=>normalPrettyPrice($data['order_change'])
						);
					}
				
	        		break;
	        	
	        	case "pickup":		
	        	case "dinein":		
	        	
		            $label_date=t("Pickup Date");
			        $label_time=t("Pickup Time");
			        if ($data['trans_type']=="dinein"){
			      	    $label_date=t("Dine in Date");
			            $label_time=t("Dine in Time");
			        }   
			        
			        if (isset($data['contact_phone1'])){
						if (!empty($data['contact_phone1'])){
							$data['contact_phone']=$data['contact_phone1'];
						}
					}
				
			        $print[]=array(
					  'label'=>Yii::t("default","Contact Number"),
					  'value'=>$data['contact_phone']
					);
					
					$print[]=array(
			         'label'=>$label_date,
			         'value'=>Yii::app()->functions->translateDate($data['delivery_date'])
			        );
			        
			        if(!empty($data['delivery_time'])){
			           $print[]=array(
				         'label'=>$label_time,
				         'value'=>Yii::app()->functions->timeFormat($data['delivery_time'],true)
				       );
			        }
			        
			        if ($data['order_change']>=0.1){
						$print[]=array(
						  'label'=>Yii::t("default","Change"),
						  'value'=>normalPrettyPrice($data['order_change'])
						);
					}
			        
					if ($data['trans_type']=="dinein"){
						$print[]=array(
						  'label'=>t("Number of guest"),
						  'value'=>$data['dinein_number_of_guest']
						);
						$print[]=array(
						  'label'=>t("Special instructions"),
						  'value'=>$data['dinein_special_instruction']
						);
					}
	        	
	        	   break;
	        
	        	default:
	        		break;
	        }
	        
	        $to=isset($data['email_address'])?$data['email_address']:'';
	        
	        /*CHECK IF EURO TAX*/
	        if($data['apply_food_tax']==1){	        	
	        	$new_total = EuroTax::computeWithTax(Yii::app()->functions->details['raw'], $merchant_id);
	        	Yii::app()->functions->details['raw']['total']=$new_total;	      	        	  		        		        		        	
	        	$receipt=EmailTPL::salesReceiptTax($print,Yii::app()->functions->details['raw']);
	        } else $receipt=EmailTPL::salesReceipt($print,Yii::app()->functions->details['raw']);
	        
	        FunctionsV3::notifyCustomer($data,Yii::app()->functions->additional_details,$receipt, $to);
	        FunctionsV3::notifyMerchant($data,Yii::app()->functions->additional_details,$receipt);
	        FunctionsV3::notifyAdmin($data,Yii::app()->functions->additional_details,$receipt);
	        	        
	        FunctionsV3::fastRequest(FunctionsV3::getHostURL().Yii::app()->createUrl("cron/processemail"));
	        FunctionsV3::fastRequest(FunctionsV3::getHostURL().Yii::app()->createUrl("cron/processsms"));	  
	        	       
	        /*PRINTER ADDON*/
	        if (FunctionsV3::hasModuleAddon("printer")){
	        	Yii::app()->setImport(array('application.modules.printer.components.*'));
	        	$html=getOptionA('printer_receipt_tpl');
				if($print_receipt = ReceiptClass::formatReceipt($html,$print,Yii::app()->functions->details['raw'],$data)){							
					PrinterClass::printReceipt($data['order_id'],$print_receipt);												
				}
				
				$html = getOption($merchant_id,'mt_printer_receipt_tpl');
				if($print_receipt = ReceiptClass::formatReceipt($html,$print,Yii::app()->functions->details['raw'],$data)){
			       PrinterClass::printReceiptMerchant($merchant_id,$data['order_id'],$print_receipt);		
				}		
				FunctionsV3::fastRequest(FunctionsV3::getHostURL().Yii::app()->createUrl("printer/cron/processprint"));	
	        }
	              
		}
	}	
	
	
    public static function latToAdress($lat='' , $lng='')
	{
		$lat_lng="$lat,$lng";
		$protocol = isset($_SERVER["https"]) ? 'https' : 'http';
		if ($protocol=="http"){
			$api="http://maps.googleapis.com/maps/api/geocode/json?latlng=".urlencode($lat_lng);
		} else $api="https://maps.googleapis.com/maps/api/geocode/json?latlng=".urlencode($lat_lng);
		
		/*check if has provide api key*/
		$key=Yii::app()->functions->getOptionAdmin('google_geo_api_key');		
		if ( !empty($key)){
			$api="https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($lat_lng)."&key=".urlencode($key);
		}	
		

		$google_use_curl = getOptionA('google_use_curl');		
				
		if($google_use_curl==2){
			$json=Yii::app()->functions->Curl($api,'');
		} else $json=@file_get_contents($api);
		
		if (isset($_GET['debug'])){
			dump($api);			
		}
		
		$address_out=array();
			
		if (!empty($json)){			
			
			$results = json_decode($json,true);					
			if(array_key_exists('error_message',(array)$results)){
				 throw new Exception( $results['status']);
			}
						
			$parts = array(
		      'address'=>array('street_number','route'),		      
		      'city'=>array('locality','political','sublocality','administrative_area_level_2','administrative_area_level_1'),
		      'state'=>array('administrative_area_level_1'),
		      'zip'=>array('postal_code'),
		      'country'=>array('country'),
		    );		    
		    if (!empty($results['results'][0]['address_components'])) {
		      $ac = $results['results'][0]['address_components'];		      
		      foreach($parts as $need=>$types) {
		        foreach($ac as &$a) {		          			          
			          if (in_array($a['types'][0],$types)){
			          	  if (in_array($a['types'][0],$types)){
			          	  	  if($need=="address"){
			          	  	  	  if(isset($address_out[$need])) {
			          	  	  	     $address_out[$need] .= " ".$a['long_name'];
			          	  	  	  } else $address_out[$need]= $a['long_name'];
			          	  	  } else $address_out[$need] = $a['long_name'];			          	  	  
			          	  }
			          } elseif (empty($address_out[$need])) $address_out[$need] = '';	
		        }
		      }
		      
		      if(!empty($results['results'][0]['formatted_address'])){
		         $address_out['formatted_address']=$results['results'][0]['formatted_address'];
		      }		      
		      return $address_out;
		    } 				
		}			
		return false;
	}	
	
	public static function getCartEarningPoints($cart=array(), $sub_total=0 , $mtid='')
	{
		/*CHECK IF ADMIN ENABLED THE POINTS SYSTEM*/
		$points_enabled=getOptionA('points_enabled');
		if ($points_enabled!=1){
			return false;
		}
		
		/*CHECK IF MERCHANT HAS DISABLED POINTS SYSTEM*/
		if(isset($cart[0])){
			if(isset($cart[0]['merchant_id'])){				
				$mt_disabled_pts=getOption($mtid,'mt_disabled_pts');
				if($mt_disabled_pts==2){
					return false;
				}
			}		
		}
		
		$points=0;

		if (is_array($cart) && count($cart)>=1){
			$earning_type =  PointsProgram::getBasedEarnings($mtid);
			
			if($earning_type==1){
				foreach ($cart as $val) {
					$temp_price=explode("|",$val['price']);														
					if($val['discount']>=0.01){
						$set_price = ($temp_price[0]-$val['discount'])*$val['qty'];
					} else $set_price = (float)$temp_price[0]*$val['qty'];				
									
					$points+= PointsProgram::getPointsByItem($val['item_id'],$set_price , $mtid);
				}
			} else {								
				$points+=PointsProgram::getTotalEarningPoints($sub_total,$mtid);				
			}
			
			/*CHECK IF SUBTOTAL ORDER IS ABOVE */
			$pts_earn_above_amount=getOptionA('pts_earn_above_amount');
			
			if(!PointsProgram::isMerchantSettingsDisabled()){
				$mt_pts_earn_above_amount=getOption($mtid,'mt_pts_earn_above_amount');
				if($mt_pts_earn_above_amount>0){
					$pts_earn_above_amount = $mt_pts_earn_above_amount;
				}
			}
			
			if(is_numeric($pts_earn_above_amount)){
				if($pts_earn_above_amount>$sub_total){
					$points=0;
				}
			}
						
			if ($points>0){
				$pts_label_earn=getOptionA('pts_label_earn');
				if(empty($pts_label_earn)){
					$pts_label_earn = "This order earned {points}";
				}				
				return array(
				  'points_earn'=>$points,
				  'pts_label_earn'=>Yii::t("singleapp",$pts_label_earn,array(
				    '{points}'=>$points
				  ))
				);
			}
		}
		return false;
	}	
	
	public static function pointsTotalExpenses($client_id='')
	{
		$db = new DbExt();
		$stmt="
		SELECT SUM(total_points) as total
		FROM {{points_expenses}}
		WHERE
		status ='active'
		AND
		client_id=".FunctionsV3::q($client_id)."
		";
		if($res=$db->rst($stmt)){
			return $res[0]['total'];
		}
		return 0;
	}
	
	public static function getTotalEarnPoints($client_id='', $merchant_id='')
	{
		$and=" AND (merchant_id=".FunctionsV3::q($merchant_id)." OR trans_type='adjustment' ) ";		
		
		$db=new DbExt();
		$stmt="
		SELECT SUM(total_points_earn) as total_earn,
		(
		  select sum(total_points)
		  from {{points_expenses}}
		  WHERE
		  status ='active'
		  AND
		  client_id=".FunctionsV3::q($client_id)." 
		  $and
		) as  total_points_expenses
		
		FROM
		{{points_earn}}
		WHERE
		status ='active'
		AND
		client_id=".FunctionsV3::q($client_id)."
		$and
		";		
		if ($res=$db->rst($stmt)){
			$res=$res[0];
			return $res['total_earn']-$res['total_points_expenses'];
		}
		return 0;
	}
	
	public static function checkDeliveryAddress($merchant_id='',$data='')
	{
		if($merchant_info=FunctionsV3::getMerchantById($merchant_id)){
		   $distance_type=FunctionsV3::getMerchantDistanceType($merchant_id); 
		   
		   $complete_address=$data['street']." ".$data['city']." ".$data['state']." ".$data['zipcode'];
    	   if(isset($data['country'])){
    			$complete_address.=" ".$data['country'];
    	   } 
    	   
    	   $lat=0; $lng=0;
    	   
    	   if ( isset($data['address_book_id'])){
    		  if ($address_book=Yii::app()->functions->getAddressBookByID($data['address_book_id'])){
        		$complete_address=$address_book['street'];	    	
    	        $complete_address.=" ".$address_book['city'];
    	        $complete_address.=" ".$address_book['state'];
    	        $complete_address.=" ".$address_book['zipcode'];
        	  }
    	   }
    	   
    	   //dump($complete_address);
    	   
    	   if (isset($data['map_address_toogle'])){    			
    			if ($data['map_address_toogle']==2){
    				$lat=$data['map_address_lat'];
    				$lng=$data['map_address_lng'];
    			} else {
    				if ($lat_res=Yii::app()->functions->geodecodeAddress($complete_address)){
			           $lat=$lat_res['lat'];
					   $lng=$lat_res['long'];
		    	    }
    			}
    		} else {    			
    			if ($lat_res=Yii::app()->functions->geodecodeAddress($complete_address)){
		           $lat=$lat_res['lat'];
				   $lng=$lat_res['long'];
	    	    }
    		}
    		
    		$distance=FunctionsV3::getDistanceBetweenPlot(
				$lat,
				$lng,
				$merchant_info['latitude'],$merchant_info['lontitude'],$distance_type
			);  
			
			$distance_type_raw = $distance_type=="M"?"miles":"kilometers";		
			$merchant_delivery_distance=getOption($merchant_id,'merchant_delivery_miles'); 
			
			if(!empty(FunctionsV3::$distance_type_result)){
             	$distance_type_raw=FunctionsV3::$distance_type_result;
            }
                        
            //dump($distance);dump($distance_type_raw);
            
            if (is_numeric($merchant_delivery_distance)){
            	if ( $distance>$merchant_delivery_distance){
            		if($distance_type_raw=="ft" || $distance_type_raw=="meter" || $distance_type_raw=="mt"){
					   return true;
					} else {
						$error = Yii::t("singleapp",'Sorry but this merchant delivers only with in [distance]',array(
			    		  '[distance]'=>$merchant_delivery_distance." ".t($distance_type_raw)
			    		));
						throw new Exception( $error );
					}		            
            	} else {            		
	    			$delivery_fee=FunctionsV3::getMerchantDeliveryFee(
					              $merchant_id,
					              $merchant_info['delivery_charges'],
					              $distance,
					              $distance_type_raw);
					if($delivery_fee){
						return array(
						  'delivery_fee'=>$delivery_fee,
						  'distance'=>$distance,
						  'distance_unit'=>$distance_type_raw
						);
					}
					return true;
            	}
            } else {
            	// OK DO NOT CHECK DISTAMCE             	
            	$delivery_fee=FunctionsV3::getMerchantDeliveryFee(
				              $merchant_id,
				              $merchant_info['delivery_charges'],
				              $distance,
				              $distance_type_raw);
				if($delivery_fee){
					return array(
					  'delivery_fee'=>$delivery_fee,
					  'distance'=>$distance,
					  'distance_unit'=>$distance_type_raw
					);
				}
            	return true;
            }		   
		} else {
			 throw new Exception( self::t("Merchant not found") );
		}
	}
	
	public static function clearCartParamaters($device_id='')
	{
		if($resp=SingleAppClass::getCart($device_id)){		   
		   $cart_id = $resp['cart_id'];
		   $params=array(
		      'voucher_details'=>'',
		      'street'=>'',
		      'city'=>'',
		      'state'=>'',
		      'zipcode'=>'',
		      'delivery_instruction'=>'',
		      'location_name'=>'',
		      'contact_phone'=>'',
		      'tips'=>0,
		      'points_earn'=>0,
		      'points_apply'=>0,
		      'points_amount'=>0,
		      'country_code'=>'',
		      'delivery_fee'=>0,
		      'min_delivery_order'=>0,
		      'date_modified'=>FunctionsV3::dateNow()
		   );
		   $db = new DbExt();
		   $db->updateData("{{singleapp_cart}}",$params,'cart_id',$cart_id);
		}
	}
	
	public static function getBannerLink($merchant_id='')
	{
		$banner = getOption($merchant_id,'singleapp_banner');
		if(!empty($banner)){
			$banner = json_decode($banner,true);
			if(is_array($banner) && count($banner)>=1){
				$new_banner=array();
				foreach ($banner as $val) {
					$new_banner[]=websiteUrl()."/upload/$val";
				}
				return $new_banner;
			}
		}
		return false;
	}
	
	public static function highlight_word( $content, $word ) {
	    $replace = '<span class="highlight">' . $word . '</span>'; // create replacement
	    $content = str_ireplace( $word, $replace, $content ); // replace content	
	    return $content; // return highlighted data
    }
    
    public static function savePoints($device_id='',$client_id='',$merchant_id='', $order_id='',$order_status='')
    {
    	/*POINTS ADDON*/
		if (FunctionsV3::hasModuleAddon("pointsprogram")){			
			if($res=SingleAppClass::getCart($device_id)){
				$points_earn = $res['points_earn'];
				PointsProgram::saveEarnPoints($points_earn,$client_id,$merchant_id,$order_id,'',$order_status);				
				
				if ($res['points_apply']>=0.0001){
					PointsProgram::saveExpensesPoints(
					  $res['points_apply'],
					  $res['points_amount'],
					  $client_id,
					  $merchant_id,
					  $order_id,
					  ''
					);
				}
			}
		}
    }   
    
    public static function updatePoints($order_id='', $order_status='')
	{
		if (FunctionsV3::hasModuleAddon('pointsprogram')){
			if (method_exists("PointsProgram","updateOrderBasedOnStatus")){
				PointsProgram::updateOrderBasedOnStatus($order_status,$order_id);
			}
		}
	}
	
	public static function orderHistory($order_id='')
    {
    	$db_ext=new DbExt;
    	$stmt="SELECT * FROM
    	{{order_history}}
    	WHERE
    	order_id=".q($order_id)."
    	ORDER BY id DESC
    	";
    	if ( $res=$db_ext->rst($stmt)){
    		return $res;
    	}
    	return false;
    }
    
    public static function getTaskByOrderId($order_id='')
    {
    	if (FunctionsV3::hasModuleAddon("driver")){
	    	$db_ext=new DbExt;
	    	$stmt="SELECT * FROM
	    	{{driver_task}}
	    	WHERE
	    	order_id=".q($order_id)."
	    	LIMIT 0,1
	    	";
	    	if ( $res=$db_ext->rst($stmt)){
	    		return $res[0];
	    	}    	
    	}
    	return false;
    }
    
    public static function showTrackOrder($order_id='')
    {
    	$track_status = array('started','inprogress','acknowledged');
    	if($res = self::getTaskByOrderId($order_id)){
    		if($res['driver_id']>0){
    			if(in_array($res['status'],$track_status)){
    			   return true;
    			}
    		}
    	}
    	return false;
    }
    
    public static function TrackOrderData($order_id='')
    {
    	$db_ext=new DbExt;
    	$stmt="SELECT a.*,
    	 concat(b.first_name,' ',b.last_name) as driver_name,
    	 b.email,
    	 b.phone,
    	 b.licence_plate,
    	 b.transport_description,
    	 b.transport_type_id,
    	 b.location_lat as driver_location_lat,
    	 b.location_lng as driver_location_lng,
    	 b.profile_photo
    	 FROM
    	{{driver_task}} a
    	
    	left join {{driver}} b
		ON 
		a.driver_id = b.driver_id
    	
    	WHERE
    	order_id=".q($order_id)."
    	LIMIT 0,1
    	";
    	if ( $res=$db_ext->rst($stmt)){
    		return $res[0];
    	}
    	return false;
    }
    
    public static function getDriverPhoto($image='')
	{	
		$url='';			
		$path_to_upload=Yii::getPathOfAlias('webroot')."/upload/";				
		
		if (!empty($image)){			
			if (file_exists($path_to_upload."/driver/$image")){														
				$url = Yii::app()->getBaseUrl(true)."/upload/driver/$image";
				return $url;
			}
		} 
		return false;
	}	
	
	public static function platFormList()
    {
    	return array(
	    	'android'=>"android",
	        'ios'=>'ios',
	        'all'=>"all platform"
    	);
    }
    
	public static function getPagesByID($page_id='',$fields='*')
	{		
	    $DbExt=new DbExt;
		$stmt="
		SELECT $fields
	    FROM
		{{singleapp_pages}}
		WHERE 
		page_id=".FunctionsV3::q($page_id)."
		AND status in ('publish')
		LIMIT 0,1
		";					
		if($res=$DbExt->rst($stmt)){
			$res=$res[0];			
			return $res;
		}
		return false;
	}	
	
	public static function getPages($merchant_id='')
	{		
	    $DbExt=new DbExt;
		$stmt="
		SELECT *
	    FROM
		{{singleapp_pages}}
		WHERE 
		merchant_id=".FunctionsV3::q($merchant_id)."
		AND status in ('publish')
		ORDER BY sequence ASC
		";					
		if($res=$DbExt->rst($stmt)){			
			return $res;
		}
		return false;
	}		
	
	public static function canReviewOrder($order_status='',$website_review_type='', $review_baseon_status='')
    {       	
    	if($website_review_type==2){    		    	
    		if(!empty($review_baseon_status)){
    		   $review_baseon_status = json_decode($review_baseon_status,true);
    		   if (is_array($review_baseon_status) && count($review_baseon_status)>=1){
    		   	  if (in_array($order_status,$review_baseon_status)){
    		   	  	  return true;
    		   	  }
    		   }
    		} else return true;
    	}
    	return false;
    }
			
}
/*END CLASS*/