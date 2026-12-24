<?php
class FunctionsAddOn extends CApplicationComponent
{
	public function getPickupOrder()
	{
		if ( isset( $_GET[ 'backend' ] ) )
		{
			$and = '';
		}
		else
		{
			$and = "AND client_id='" . $this->getClientId() . "'";
		}

		$stmt = "SELECT a.*, (select concat(first_name,' ',last_name) as full_name from {{client}} where client_id=a.client_id ) as full_name, (select email_address from {{client}} where client_id=a.client_id ) as email_address, (select restaurant_name from {{merchant}} where merchant_id=a.merchant_id ) as merchant_name, (select restaurant_slug from {{merchant}} where merchant_id=a.merchant_id ) as restaurant_slug, (select concat(street,' ',city,' ',state,' ',zipcode ) from {{client}} where client_id=a.client_id ) as full_address, (select location_name from {{client}} where client_id=a.client_id ) as location_name, (select contact_phone from {{client}} where client_id=a.client_id limit 0,1 ) as contact_phone, (select credit_card_number from {{client_cc}} where cc_id=a.cc_id ) as credit_card_number, (select payment_reference from {{payment_order}} where order_id=a.order_id order by id desc limit 0,1 ) as payment_reference, (select restaurant_phone from {{merchant}} where merchant_id=a.merchant_id ) as merchant_contact_phone , (select abn from {{merchant}} where merchant_id=a.merchant_id ) as abn, (select concat(street,' ',city,' ',state,' ',zipcode ) from {{order_delivery_address}} where order_id=a.order_id ) as client_full_address, (select location_name from {{order_delivery_address}} where order_id=a.order_id limit 0,1 ) as location_name1, (select contact_phone from {{order_delivery_address}} where order_id=a.order_id limit 0,1 ) as contact_phone1 FROM {{order}} a WHERE trans_type='pickup'";

		$connection = Yii::app()->db;

		$rows = $connection->createCommand( $stmt )->queryAll();

		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			return $rows;
		}
		return false;
	}

	public function getDeliveryOrder()
	{
		if ( isset( $_GET[ 'backend' ] ) ) {
			$and = '';
		} else {
			$and = "AND client_id='" . $this->getClientId() . "'";
		}

		$stmt = "SELECT a.*, (select concat(first_name,' ',last_name) as full_name from {{client}} where client_id=a.client_id limit 0,1 ) as full_name, (select email_address from {{client}} where client_id=a.client_id limit 0,1 ) as email_address, (select restaurant_name from {{merchant}} where merchant_id=a.merchant_id limit 0,1 ) as merchant_name, (select restaurant_slug from {{merchant}} where merchant_id=a.merchant_id limit 0,1 ) as restaurant_slug, (select concat(street,' ',city,' ',state,' ',zipcode ) from {{client}} where client_id=a.client_id limit 0,1 ) as full_address, (select location_name from {{client}} where client_id=a.client_id limit 0,1 ) as location_name, (select contact_phone from {{client}} where client_id=a.client_id limit 0,1 ) as contact_phone, (select credit_card_number from {{client_cc}} where cc_id=a.cc_id limit 0,1 ) as credit_card_number, (select payment_reference from {{payment_order}} where order_id=a.order_id order by id desc limit 0,1 ) as payment_reference, (select restaurant_phone from {{merchant}} where merchant_id=a.merchant_id limit 0,1 ) as merchant_contact_phone , (select abn from {{merchant}} where merchant_id=a.merchant_id limit 0,1 ) as abn, (select concat(street,' ',city,' ',state,' ',zipcode ) from {{order_delivery_address}} where order_id=a.order_id limit 0,1 ) as client_full_address, (select location_name from {{order_delivery_address}} where order_id=a.order_id limit 0,1 ) as location_name1, (select contact_phone from {{order_delivery_address}} where order_id=a.order_id limit 0,1 ) as contact_phone1 FROM {{order}} a WHERE trans_type='delivery'";

		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();

		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			return $rows;
		}
		return false;
	}

	public function isChefLogin()
	{
		$is_login = false;

		if ( !empty( $_SESSION[ 'kr_chef' ] ) ) {
			$user = json_decode( $_SESSION[ 'kr_chef' ] );

			if ( is_numeric( $user[ 0 ]->chef_id ) ) {
				$is_login = true;
			}

		}

		if ( $is_login ) {
			return true;
		}
		return false;
	}

	public function isStaffChefLogin()
	{
		$is_login = false;

		if ( !empty( $_SESSION[ 'staff_chef' ] ) ) {
			$user = json_decode( $_SESSION['staff_chef'] );

			if ( is_numeric( $user[ 0 ]->staff_mgmt_id ) ) {
				$is_kitchen_login = true;
			}
		}

		if ( $is_kitchen_login ) {
			return true;
		}
		return false;
	}

	public function isWaiterLogin()
	{
		$is_login = false;

		if ( !empty( $_SESSION[ 'kr_waiter' ] ) ) {
			$user = json_decode( $_SESSION[ 'kr_waiter' ] );

			if ( is_numeric( $user[ 0 ]->waiter_id ) ) {
				$is_login = true;
			}
		}

		if ( $is_login ) {
			return true;
		}
		return false;
	}

	public function isStaffWaiterLogin()
	{
		$is_login = false;

		if ( !empty( $_SESSION[ 'staff_waiter' ] ) ) {
			$user = json_decode( $_SESSION[ 'staff_waiter' ] );
			if ( is_numeric( $user[ 0 ]->staff_mgmt_id ) ) {
				$is_login = true;
			}
		}

		if ( $is_login ) {
			return true;
		}
		return false;
	}

	public function getChefName(){
		if ( !empty( $_SESSION[ 'kr_chef' ] ) ) {
			$user = json_decode( $_SESSION[ 'kr_chef' ], true );

			if ( is_array( $user ) && count( $user ) >= 1 ) {
				if ( isset( $user[ 0 ] ) ) {
					return $user[ 0 ];
				} else
				return $user[ 0 ];
			}
		}
		return false;
	}


	public function getStaffChefName()
	{
		if ( !empty( $_SESSION[ 'staff_chef' ] ) ) {
			$user = json_decode( $_SESSION[ 'staff_chef' ], true );
			if ( is_array( $user ) && count( $user ) >= 1 ) {
				if ( isset( $user[ 0 ] ) ) {
					return $user[ 0 ];
				} else
				return $user[ 0 ];
			}
		}
		return false;
	}

	public function getWaiterName() {
		if ( !empty( $_SESSION[ 'kr_waiter' ] ) ) {
			$user = json_decode( $_SESSION[ 'kr_waiter' ], true );

			if ( is_array( $user ) && count( $user ) >= 1 )
			{
				if ( isset( $user[ 0 ] ) )
				{
					return $user[ 0 ];
				} else {
					return $user[ 0 ];
				}
			}
		}
		return false;
	}

	public function getStaffWaiterName() {
		if ( !empty( $_SESSION[ 'staff_waiter' ] ) ) {
			$user = json_decode( $_SESSION[ 'staff_waiter' ], true );

			if ( is_array( $user ) && count( $user ) >= 1 ) {
				if ( isset( $user[ 0 ] ) ) {
					return $user[ 0 ];
				} else {
					return $user[ 0 ];
				}
			}
		}
		return false;
	}

	public function getMerchantID()
	{
		if ( !empty( $_SESSION[ 'kr_merchant_user' ] ) ) {
			$user = json_decode( $_SESSION[ 'kr_merchant_user' ] );

			if ( is_array( $user ) && count( $user ) >= 1 ) {
				return $user[ 0 ]->merchant_id;
			}
		}
		return false;
	}

	public function getStaffData($chef_data)
	{
		if(is_array($chef_data))
		{
			$chef=implode(",",$chef_data);
			$chef_value=explode(",",$chef);
			foreach($chef_value as $c_key=>$c_value)
			{
				$DbExt = new DbExt;
				$stmt = "SELECT * FROM {{staff_mgmt}} WHERE staff_mgmt_id='$c_value' AND  status in ('publish','published') ORDER BY sequence DESC ";
				if ( $res = $DbExt->rst( $stmt ) ) {
					$data_feed[$c_key] = $res[0][ 'staff_first_name' ].' '.$res[0][ 'staff_last_name' ];
				}
			}
			return $data_feed;
		}
		else
		{
			return "";
		}
	}

	public function staffRoster(){
		switch($_SERVER["REQUEST_METHOD"]) {
	    case "GET":
	        $result = read($db, $_GET);
	        break;
	    case "POST":
	        $requestPayload = json_decode(file_get_contents("php://input"));
	        $id = $requestPayload->id;
	        $action = $requestPayload->action;
	        $body = (array) $requestPayload->data;
	        $result = [
	            "action" => $action
	        ];
	        if ($action == "inserted") {;
	            $databaseId = create($db, $body);
	            $result["tid"] = $databaseId;
	        } elseif($action == "updated") {
	            update($db, $body, $id);
	        } elseif($action == "deleted") {
	            delete($db, $id);
	        }
	    break;
	    default:
	        throw new Exception("Unexpected Method");
	    break;
		}
	}
	public function getKitchenMasterData($kit_data)
	{
		$DbExt = new DbExt;
		$stmt = "SELECT chef_id FROM {{kitchen_master}} WHERE merchant_id=".Yii::app()->functions->getMerchantID()." and status in ('publish','published') ORDER BY sequence DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach($res as $c_key=>$c_value)
			{
				if(isset($c_value['chef_id']))
				{
					$data_feed[$c_key] =$c_value['chef_id'];
				}
			}
		} // End if ( $res = $DbExt->rst( $stmt ) )

		$kitchen_array=array();
		foreach ($data_feed as $key=>$kitchen_data)
		{
			foreach(json_decode($kitchen_data) as $key1=>$k_data)
			{
				array_push($kitchen_array,$k_data);
			}
		} //End foreach ($data_feed as $key=>$kitchen_data)

		$k_diff=array_intersect($kit_data,$kitchen_array);
		return $k_diff;
	}

	public function getKitchenMasterDataID($id,$kit_data)
	{
		$DbExt = new DbExt;
		$stmt = "SELECT chef_id FROM {{kitchen_master}} WHERE kitchen_master_id NOT in($id) and merchant_id=".Yii::app()->functions->getMerchantID()." and status in ('publish','published') ORDER BY sequence DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach($res as $c_key=>$c_value)
			{
				if(isset($c_value['chef_id']))
				{
					$data_feed[$c_key] =$c_value['chef_id'];
				}
			}
		} // End if ( $res = $DbExt->rst( $stmt ) )

		$kitchen_array=array();
		foreach ($data_feed as $key=>$kitchen_data)
		{
			foreach(json_decode($kitchen_data) as $key1=>$k_data)
			{
				array_push($kitchen_array,$k_data);
			}
		} //End foreach ($data_feed as $key=>$kitchen_data)

		$k_diff=array_intersect($kit_data,$kitchen_array);
		return $k_diff;
	}

	public function getrecipeidbyfoodid($merchant_id, $item_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		$stmt = "SELECT kitchen_allocation_id FROM {{item}} WHERE merchant_id='" . $merchant_id . "' AND item_id='" . $item_id . "'";

		if ( $res = $DbExt->rst( $stmt ) )
		{
			return $res[ 0 ][ 'kitchen_allocation_id' ];
		}
		return 0;
	}

	public function duplicateTagName($tag_name,$merchant_id){
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		$stmt  = "SELECT tag_name FROM {{tag}} WHERE merchant_id='".$mid."' AND tag_name ='".trim($tag_name)."'";
		if($res = $DbExt->rst( $stmt))  {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ]['tag_name']);
			$duplicateName = strtolower($duplicate_value);
			return $duplicateName;
		}
		return false;
	}

	public function duplicateKitchenName( $kitchen_name, $kitchen_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $kitchen_id ) && is_numeric( $kitchen_id ) ) {
			$stmt = "SELECT kitchen_name FROM {{kitchen_master}} WHERE merchant_id='" . $mid . "' AND kitchen_master_id!='" . $kitchen_id . "' AND kitchen_name = '" . trim( $kitchen_name ) . "'";
		} else {
			$stmt = "SELECT kitchen_name FROM {{kitchen_master}} WHERE merchant_id='" . $mid . "' AND kitchen_name = '" . trim( $kitchen_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'kitchen_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function CheckPasscodeDiffUser_Fun( $c_passcode = '', $contact_no = '' )
	{
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{client}} WHERE passcode='" . $c_passcode . "' AND contact_phone='" . $contact_no . "'";

		$merch_tmp_ary = array();

		if ( $res = $DbExt->rst( $stmt ) ) {
			unset( $merch_tmp_ary );

			foreach ( json_decode( $res[ 0 ][ 'merchant_id' ] ) as $key => $value ) {
				$merch_tmp_ary[] = $value;
			}
			$merch_tmp_ary[] = $this->getMerchantID();
			return $merch_tmp_ary;
		}
		return false;
	}

	public function CheckMessagesVerify( $c_passcode = '', $contact_no = '' )
	{
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{client}} WHERE passcode='" . $c_passcode . "' AND contact_phone='" . $contact_no . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ][ 'status' ];
		}
		return false;
	}

	public function checkDuplicateContactNumber( $contactNo )
	{
		$data_feed;
		$DbExt = new DbExt;

		$stmt = "SELECT contact_phone FROM {{client}} WHERE contact_phone ='" . $contactNo . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}

	public function Check_For_Duplicate_Floor_Name( $para_floor_name, $floor_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $floor_id ) && is_numeric( $floor_id ) && $floor_id != 0 ) {
			$stmt = "SELECT floor_name FROM {{floorcategory}} WHERE merchant_id='" . $mid . "' AND floor_id!='" . $floor_id . "' AND floor_name = '" . trim( $para_floor_name ) . "'";
		} else {
			$stmt = "SELECT floor_name FROM {{floorcategory}} WHERE merchant_id='" . $mid . "' AND floor_name = '" . trim( $para_floor_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			return false;
		} else {
			return true;
		}
	}

	public function Check_For_Duplicate_Staff_Category( $para_staff_category, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT staff_cat_name FROM {{staff_category}} WHERE merchant_id='" . $mid . "' AND staff_cat_id!='" . $para_id . "' AND staff_cat_name = '" . trim( $para_staff_category ) . "'";
		} else {
			$stmt = "SELECT staff_cat_name FROM {{staff_category}} WHERE merchant_id='" . $mid . "' AND staff_cat_name = '" . trim( $para_staff_category ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'staff_cat_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Staff_Email( $para_staff_email, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT staff_email_address FROM {{staff_mgmt}} WHERE merchant_id='" . $mid . "' AND staff_mgmt_id!='" . $para_id . "' AND staff_email_address = '" . trim( $para_staff_email ) . "'";
		} else {
			$stmt = "SELECT staff_email_address FROM {{staff_mgmt}} WHERE merchant_id='" . $mid . "' AND staff_email_address = '" . trim( $para_staff_email ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'staff_email_address' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Tax_Name( $para_tax_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT tax_master_name FROM {{tax_master}} WHERE merchant_id='" . $mid . "' AND tax_master_id!='" . $para_id . "' AND tax_master_name = '" . trim( $para_tax_name ) . "'";
		} else {
			$stmt = "SELECT tax_master_name FROM {{tax_master}} WHERE merchant_id='" . $mid . "' AND tax_master_name = '" . trim( $para_tax_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'tax_master_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_other_charges_name( $para_tax_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT other_charges_name FROM {{other_charges}} WHERE merchant_id='" . $mid . "' AND other_charges_id!='" . $para_id . "' AND other_charges_name = '" . trim( $para_tax_name ) . "'";
		} else {
			$stmt = "SELECT other_charges_name FROM {{other_charges}} WHERE merchant_id='" . $mid . "' AND other_charges_name = '" . trim( $para_tax_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace('/\s*/', '', $res[0]['other_charges_name']);
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Terms_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT terms_name FROM {{payment_terms_master}} WHERE merchant_id='" . $mid . "' AND terms_id!='" . $para_id . "' AND terms_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT terms_name FROM {{payment_terms_master}} WHERE merchant_id='" . $mid . "' AND terms_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'terms_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Unit_Name( $para_name = '', $para_id = '', $unit_category = '' )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT unit_name FROM {{unit_master}} WHERE merchant_id='" . $mid . "' AND unit_master_id!='" . $para_id . "' AND unit_category_id='" . $unit_category . "'  AND unit_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT unit_name FROM {{unit_master}} WHERE merchant_id='" . $mid . "' AND unit_category_id='" . $unit_category . "' AND unit_name = '" . trim( $para_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'unit_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}
	public function Check_For_Duplicate_Store_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT store_name FROM {{store_mgmt}} WHERE merchant_id='" . $mid . "' AND store_id!='" . $para_id . "' AND store_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT store_name FROM {{store_mgmt}} WHERE merchant_id='" . $mid . "' AND store_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'store_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function checkEnteredPasscodeFun( $verified_by = '', $mobile_otp = '', $var_value = '', $var_type = '' )
	{
		// client_id
		// contact_phone

		$DbExt = new DbExt;

		if ( $verified_by == 'email' ) {
			$stmt = "SELECT * FROM {{client}} WHERE email_verification_code='" . $mobile_otp . "'AND $var_type ='" . $var_value . "'";

			if ( $res = $DbExt->rst( $stmt ) ) {
				$updt_otp = "UPDATE {{client}} SET status='active' where email_verification_code='" . $mobile_otp . "' AND status='pending' AND $var_type='" . $var_value . "'";

				$DbExt->qry( $updt_otp );

				return true;
			}
		} else if ( $verified_by == 'mobile' ) {
			$stmt = "SELECT * FROM {{client}} WHERE mobile_verification_code='" . $mobile_otp . "'AND $var_type ='" . $var_value . "'";

			if ( $res = $DbExt->rst( $stmt ) ) {
				$updt_otp = "UPDATE {{client}} SET status='active', mobile_verification_date='" . FunctionsV3::dateNow() . "' where mobile_verification_code='" . $mobile_otp . "' AND status='pending' AND $var_type='" . $var_value . "'";

				$DbExt->qry( $updt_otp );

				return true;
			}
		}
		return false;
	}

	public function Check_For_Duplicate_Category_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT category_name FROM {{category}} WHERE merchant_id='" . $mid . "' AND cat_id!='" . $para_id . "' AND category_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT category_name FROM {{category}} WHERE merchant_id='" . $mid . "' AND category_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'category_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Size_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT size_name FROM {{size}} WHERE merchant_id='" . $mid . "' AND size_id!='" . $para_id . "' AND size_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT size_name FROM {{size}} WHERE merchant_id='" . $mid . "' AND size_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'size_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Cooking_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT cooking_name FROM {{cooking_ref}} WHERE merchant_id='" . $mid . "' AND cook_id!='" . $para_id . "' AND cooking_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT cooking_name FROM {{cooking_ref}} WHERE merchant_id='" . $mid . "' AND cooking_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'cooking_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_SubItem_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT sub_item_name FROM {{subcategory_item}} WHERE merchant_id='" . $mid . "' AND sub_item_id!='" . $para_id . "' AND sub_item_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT sub_item_name FROM {{subcategory_item}} WHERE merchant_id='" . $mid . "' AND sub_item_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'sub_item_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Recipee_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT receipee_name FROM {{cooking_rec}} WHERE merchant_id='" . $mid . "' AND id!='" . $para_id . "' AND receipee_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT receipee_name FROM {{cooking_rec}} WHERE merchant_id='" . $mid . "' AND receipee_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'receipee_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Merchant_Item_Id_Add( $para_name, $para_id, $merchant_id )
	{
		$DbExt = new DbExt;
		$stmt = "SELECT merchant_item_id FROM {{item}} WHERE merchant_id = '" . $merchant_id . "' AND merchant_item_id = '" . trim( $para_name ) . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'merchant_item_id' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Merchant_Item_Id_Update( $para_name, $para_id, $merchant_id )
	{
		$DbExt = new DbExt;
		$stmt = "SELECT merchant_item_id FROM {{item}} WHERE  item_id != '" . $para_id . "' AND merchant_id = '" . $merchant_id . "' AND merchant_item_id = '" . trim( $para_name ) . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'merchant_item_id' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Food_Item( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT item_name FROM {{item}} WHERE item_name = '" . trim( $para_name ) . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'item_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Food_Item_Update( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT item_name FROM {{item}} WHERE item_id != '" . $para_id . "' AND item_name = '" . trim( $para_name ) . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'item_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Package_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT title FROM {{packages}} WHERE package_id != '" . $para_id . "' AND title = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT title FROM {{packages}} WHERE title = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'title' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Currency_Code( $para_id = '', $para_name = '' )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT currency_code FROM {{currency}} WHERE currency_id != '" . $para_id . "' AND currency_code = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT currency_code FROM {{cuisine}} WHERE currency_id != '" . $para_id . "' AND currency_code = '" . trim( $para_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'currency_code' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return $false;
	}

	public function Check_For_Duplicate_Admin_Email( $para_name = '', $para_id = '' )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT email_address FROM {{admin_user}} WHERE admin_id != '" . $para_id . "' AND email_address ='" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT email_address FROM {{admin_user}} WHERE email_address ='" . trim( $para_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'email_address' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return $false;
	}

	public function Check_For_Duplicate_AdminUser( $para_name = '', $para_id = '' )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT username FROM {{admin_user}} WHERE admin_id != '" . $para_id . "' AND username ='" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT username FROM {{admin_user}} WHERE username ='" . trim( $para_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'username' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return $false;
	}

	public
	function Check_For_Duplicate_Cuisine_Name( $para_name = '', $para_id = '' ) {
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT cuisine_name FROM {{cuisine}} WHERE cuisine_id != '" . $para_id . "' AND cuisine_name ='" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT cuisine_name FROM {{cuisine}} WHERE cuisine_name ='" . trim( $para_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'cuisine_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return $false;
	}
	public
	function Check_For_Duplicate_Voucher_Name( $para_name, $para_id ) {
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT voucher_name FROM {{voucher}} WHERE voucher_id != '" . $para_id . "' AND voucher_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT voucher_name FROM {{voucher}} WHERE voucher_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'voucher_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_FoodType_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $para_id ) && is_numeric( $para_id ) )
		{
			$stmt = "SELECT foodtype_name FROM {{food_type}} WHERE foodtype_id != '" . $para_id . "' AND foodtype_name = '" . trim( $para_name ) . "'";
		}
		else
		{
			$stmt = "SELECT foodtype_name FROM {{food_type}} WHERE foodtype_name = '" . trim( $para_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) )
		{
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'foodtype_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Dishes_Name( $para_name, $para_id )
	{
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $para_id ) && is_numeric( $para_id ) )
		{
			$stmt = "SELECT dish_name FROM {{dishes}} WHERE dish_id != '" . $para_id . "' AND dish_name = '" . trim( $para_name ) . "'";
		}
		else
		{
			$stmt = "SELECT dish_name FROM {{dishes}} WHERE dish_name = '" . trim( $para_name ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) )
		{
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'dish_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}

	public function Check_For_Duplicate_Ingredients_Name( $para_name, $para_id ) {
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;

		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT ingredients_name FROM {{ingredients}} WHERE ingredients_id != '" . $para_id . "' AND ingredients_name = '" . trim( $para_name ) . "' AND merchant_id = '" . trim( $mid ) . "'";
		} else {
			$stmt = "SELECT ingredients_name FROM {{ingredients}} WHERE ingredients_name = '" . trim( $para_name ) . "' AND merchant_id = '" . trim( $mid ) . "'";
		}

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'ingredients_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}
	public function Check_For_Duplicate_AddOn_Category( $para_name, $para_id ) {
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT subcategory_name FROM {{subcategory}} WHERE merchant_id='" . $mid . "' AND subcat_id!='" . $para_id . "' AND subcategory_name = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT subcategory_name FROM {{subcategory}} WHERE merchant_id='" . $mid . "' AND subcategory_name = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'subcategory_name' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}
	public function Check_For_Duplicate_Vendor_Email( $para_name, $para_id ) {
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT vendor_email FROM {{vendor_master}} WHERE merchant_id='" . $mid . "' AND vendor_email = '" . trim( $para_name ) . "' AND vendor_id!='" . $para_id . "'";
		} else {
			$stmt = "SELECT vendor_email FROM {{vendor_master}} WHERE merchant_id='" . $mid . "' AND vendor_email = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'vendor_email' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}
	public function Check_For_Duplicate_Bill_entry( $para_name, $para_id ) {
		$mid = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		if ( isset( $para_id ) && is_numeric( $para_id ) ) {
			$stmt = "SELECT vendor_bill_no FROM {{stock_entry}} WHERE merchant_id='" . $mid . "' AND stock_entry_id!='" . $para_id . "' AND vendor_bill_no = '" . trim( $para_name ) . "'";
		} else {
			$stmt = "SELECT vendor_bill_no FROM {{stock_entry}} WHERE merchant_id='" . $mid . "' AND vendor_bill_no = '" . trim( $para_name ) . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'vendor_bill_no' ] );
			$duplicateName = strtolower( $duplicate_value );
			return $duplicateName;
		}
		return false;
	}
	public 	function getFloorList( $merchant_id ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{floorcategory}} WHERE merchant_id='" . $merchant_id . "' AND status = 'publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'floor_id' ] ] = $val[ 'floor_name' ];
			}
			return $data_feed;
		}
		return false;
	}
	public function getKitchenNameDrp( $merchant_id ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{kitchen_master}} WHERE merchant_id='".$merchant_id."' AND status = 'publish'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val['kitchen_master_id' ]] = $val['kitchen_name'];
			}
			return $data_feed;
		}
		return false;
	}
	public function GetTag($id = ''){
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt  = "SELECT * FROM {{tag}} WHERE merchant_id='".$mid."'AND tag_id=".FunctionsV3::q($id)."LIMIT 0,1";
		if ($res = $DbExt->rst($stmt)) {
			return $res[0];
		}
		return false;
	}
		public function TagListInList($list = true){
		$lists[] = 'Please select';
		$lists   = array();
		$DbExt   = new DbExt;
		$stmt    = "SELECT * FROM {{tag}} ORDER BY sequence ASC ";
		if($res = $DbExt->rst($stmt)) {
			if ($list) {
				foreach ($res as $key => $val) {
					$lists[$key]['tag_id']    = $val['tag_id'];
					$lists[$key]['tag_name']  = qTranslate($val['tag_name']);
				}
				return $lists;;
			}
			return $res;
		}
		return false;
	}
	public function TagList($list = true){
		$lists[] = 'Please select';
		$lists   = array();
		$DbExt   = new DbExt;
		$stmt    = "SELECT * FROM {{tag}} ORDER BY sequence ASC ";
		if($res = $DbExt->rst($stmt)) {
			if ($list) {
				foreach ($res as $val) {
					$cuisine_json['tag_name'] = !empty($val['tag_name'])?json_decode($val['tag_name'],true):'';
					//$lists[$val['cuisine_id']]=ucwords($val['cuisine_name']);
					$lists[$val['tag_id']] = qTranslate($val['tag_name'], 'tag_name', $cuisine_json);
				}
				return $lists;
			}
			return $res;
		}
		return false;
	}
	public	function getTableNameDrp( $res ) {
		$data_feed;
		if($res=="")
		{
			$data_feed[""] = "Select Table";
		}
		else
		{
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'table_id' ] ] = $val[ 'table_name' ];
			}
		}

		return $data_feed;
	}

	public function getWaiterNameDrp( $merchant_id ) {
		//$data_feed[0] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT staff_mgmt_id as waiter_id,concat(staff_first_name,' ',staff_last_name)as waiter_name FROM mt_staff_mgmt where staff_cat_id=(SELECT staff_cat_id FROM mt_staff_category where staff_cat_name='Waiter'  and merchant_id='" . $merchant_id . "') and merchant_id='" . $merchant_id . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'waiter_id' ] ] = $val[ 'waiter_name' ];
			}
		}
		return $data_feed;
	}
	public function getChefNameDrp( $merchant_id ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{chef}} WHERE merchant_id=" . $merchant_id . "";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'chef_id' ] ] = $val[ 'chef_name' ];
			}
			return $data_feed;
		}
		return false;
	}
	public	function getFloorNameByid( $floor_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT floor_id,floor_name FROM {{floorcategory}} WHERE floor_id='" . $floor_id . "' LIMIT 0,1";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	public	function getFoodItemsByName( $order_id = '' ) {
		$lists = '';
		$DbExt = new DbExt;
		$stmt = "SELECT item_name FROM {{order_details}} WHERE order_id='" . $order_id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $key => $val ) {
				$lists[ $key ] = $val[ 'item_name' ];
			}
			return $lists;
		}
		return false;
	}
	public function getWaiterNameByid( $waiter_id ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT staff_mgmt_id as waiter_id,concat(staff_first_name,' ',staff_last_name)as waiter_name FROM mt_staff_mgmt where merchant_id='" . $mid . "' AND staff_mgmt_id='" . $waiter_id . "' LIMIT 0,1";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	public function getKitchenName( $id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT kitchen_master_id,kitchen_name FROM {{kitchen_master}} WHERE kitchen_master_id=" . $id . "  AND  merchant_id=" . $mid . "  LIMIT 0,1";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	public function getchefNameInKitchen( $chef_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;

		$stmt = "SELECT staff_mgmt_id as staff_id,concat(staff_first_name,' ',staff_last_name)as staff_name,staff_password FROM mt_staff_mgmt where merchant_id=" . $mid . " and staff_cat_id=(SELECT staff_cat_id FROM mt_staff_category where staff_cat_name='Chef' and merchant_id=" . $mid . " and staff_mgmt_id=" . $chef_id . ")";

		//$stmt = "SELECT chef_id,chef_name FROM {{chef}} WHERE chef_id=" . $chef_id . " AND  merchant_id=" . $mid . "  LIMIT 0,1";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	public	function get_largest_merchant_item_id( $merchant_id )
	{
		$DbExt = new DbExt;

		$stmt = "SELECT max(merchant_item_id) as merchant_item_id FROM {{item}} WHERE  merchant_id = '$merchant_id'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			$duplicate_value = preg_replace( '/\s*/', '', $res[ 0 ][ 'merchant_item_id' ] );

			$duplicateName = strtolower( $duplicate_value );

			if ( !empty( $duplicateName ) ) {
				return $duplicateName;
			} else {
				return '1000001';
			}
		}
		return '1000001';
	}
	public function getCookingRecList( $merchant_id ) {
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{size}} WHERE merchant_id='" . $merchant_id . "' ORDER BY sequence ASC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			if ( $this->data == "list" ) {
				$data_feed[] = '';
				foreach ( $res as $val ) {
					$data_feed[ $val[ 'size_id' ] ] = $val[ 'size_name' ];
				}
				return $data_feed;
			} else return $res;
		}
		return false;
	}
	public	function getChefListDropdown( $merchant_id = '' ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{chef}} WHERE merchant_id='" . $merchant_id . "' ORDER BY chef_id ASC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			if ( $this->data == "list" ) {
				foreach ( $res as $val ) {
					$data_feed[ $val[ 'chef_id' ] ] = $val[ 'chef_name' ];
				}
				return $data_feed;
			} else return $res;
		}
		return false;
	}
	public	function get_chef_id( $id = '' ) {
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{item}} WHERE item_id='" . $id . "'LIMIT 0,1 ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	public	function chefMenu() {
		return array( 'activeCssClass' => 'active',
			'encodeLabel'    => false,
			'items' => array(
				array( 'visible' => $this->hasMerchantAccess( "user" ),
					'tag' => "user",
					'label' => '<i class="fa fa-desktop"></i><span class="hide-menu">' . Yii::t( "default", "Order" ) . '</span>',
					'url' => array( '/merchant/chefscreen' ) ),
				array( 'visible' => $this->hasMerchantAccess( "user" ),
					'tag' => "user",
					'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t( "default", "Chef Order List" ) . '</span>',
					'url' => array( '/merchant/cheforderlist' ) ), array( 'tag' => "logout", 'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t( "default", "Logout" ) . '</span>', 'url' => array( '/merchant/ChefLogin/logout/true' ) ) ) );
	}
	public function staffchefMenu() {
		return array( 'activeCssClass' => 'active',
			'encodeLabel' => false, 'items' => array( array( 'visible' => $this->hasMerchantAccess( "user" ), 'tag' => "user", 'label' => '<i class="fa fa-desktop"></i><span class="hide-menu">' . Yii::t( "default", "Order" ) . '</span>', 'url' => array( '/merchant/cheforder' ) ), array( 'visible' => $this->hasMerchantAccess( "user" ), 'tag' => "user", 'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t( "default", "Chef Order List" ) . '</span>', 'url' => array( '/merchant/chef_orderlist' ) ), array( 'tag' => "logout", 'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t( "default", "Logout" ) . '</span>', 'url' => array( '/merchant/chef_login/logout/true' ) ) ) );
	}

	public	function waiterMenu() {
		return array( 'activeCssClass' => 'active',
			'encodeLabel' => false, 'items' => array( array( 'visible' => $this->hasMerchantAccess( "user" ), 'tag' => "user", 'label' => '<i class="fa fa-desktop"></i><span class="hide-menu">' . Yii::t( "default", "Waiter Screen" ) . '</span>', 'url' => array( '/merchant/waiterscreen' ) ), array( 'visible' => $this->hasMerchantAccess( "user" ), 'tag' => "user", 'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t( "default", "waiter Pos" ) . '</span>', 'url' => array( '/merchant/pos' ) ), array( 'visible' => $this->hasMerchantAccess( "user" ), 'tag' => "user", 'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t( "default", "waiter Order List" ) . '</span>', 'url' => array( '/merchant/waiterdashboard' ) ), array( 'tag' => "logout", 'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t( "default", "Logout" ) . '</span>', 'url' => array( '/merchant/waiterLogin/logout/true' ) ) ) );
	}

	public	function staffwaiterMenu() {
		return array( 'activeCssClass' => 'active',
			'encodeLabel' => false, 'items' => array( array( 'visible' => $this->hasMerchantAccess( "user" ), 'tag' => "user", 'label' => '<i class="fa fa-desktop"></i><span class="hide-menu">' . Yii::t( "default", "Waiter Screen" ) . '</span>', 'url' => array( '/merchant/waiter_screen' ) ), array( 'visible' => $this->hasMerchantAccess( "user" ), 'tag' => "user", 'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t( "default", "waiter Order List" ) . '</span>', 'url' => array( '/merchant/waiter_orderlist' ) ), array( 'tag' => "logout", 'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t( "default", "Logout" ) . '</span>', 'url' => array( '/merchant/waiter_login/logout/true' ) ) ) );
	}
	public	function unitConvert() {
		return array( "l" => array( "base" => "l", "conversion" => 1 ), //litre - base unit for volume
			"ml" => array( "base" => "l", "conversion" => 0.001 ), //mililitre
			"tablespoon" => array( "base" => "l", "conversion" => 0.0147868 ), //tablespoon
			"teaspoon" => array( "base" => "l", "conversion" => 0.004928931739603077 ), //tablespoon
			"kg" => array( "base" => "kg", "conversion" => 1 ), //kilogram - base unit for weight
			"g" => array( "base" => "kg", "conversion" => 0.001 ), //gram
			"mg" => array( "base" => "kg", "conversion" => 0.000001 ), //miligram
			"tablespoon" => array( "base" => "kg", "conversion" => 0.014786765 ), //tablespoon
			"teaspoon" => array( "base" => "kg", "conversion" => 0.004928922 ), //tablespoon
		);
	}
	public	function getmerchantname( $merchant_id = '' ) {
		$DbExt = new DbExt;
		$stmt = "SELECT merchant_id,restaurant_name FROM {{merchant}} WHERE merchant_id='$merchant_id'LIMIT 0,1 ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	public	function get_SubCategory_List( $merchant_id = '' ) {
		$mid = $this->getMerchantID();

		$data_feed;
		$stmt = "SELECT * FROM {{subcategory}} where merchant_id='$mid'";
		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();
		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			if ( $this->data == "list" ) {
				foreach ( $rows as $val ) {
					$data_feed[ $val[ 'subcat_id' ] ] = $val[ 'subcategory_name' ];
				}
				return $data_feed;
			} else return $rows;
		}
		return false;
	}
	public	function updateIngridents1( $ing_id = '', $mul_qty = '', $mid = '' ) {
		$stmt = "UPDATE {{ingredients}} SET used_qty='$mul_qty' where ingredients_id='$ing_id' and merchant_id='$mid'";
		return $stmt;
	}

	public function getkitchenidonfooditemchange_fun($selected_food_item_id) {
		$DbExt = new DbExt;
		$merchant_id = $this->getMerchantID();

		$stmt_cr = "select kitchen_allocation_id from {{item}} where item_id='$selected_food_item_id' and merchant_id='$merchant_id'";

		return $stmt_cr;

		if ($res_cr = $DbExt->rst($stmt_cr))
		{
			return $res_cr;

			foreach ($res_cr as $val_cr)
			{
				return $val_cr['kitchen_allocation_id'];
			}
		}
		return 'kitchen_id';
	}
	public function Get_Fooditem_Avail_Func( $clicked_item_id, $clicked_recipe_id ) {
		$DbExt = new DbExt;
		$merchant_id = $this->getMerchantID();
		unset( $mand_ingred_tmp_ary );
		$mand_ingred_tmp_ary = array();
		//-----Start--Get--Mandatory Ingredients ID Value------------------------------------
		$stmt_cr = "select ingridents_json from {{cooking_rec}} where id='$clicked_recipe_id' and merchant_id='$merchant_id'";

		if ( $res_cr = $DbExt->rst( $stmt_cr ) ) {
			foreach ( $res_cr as $val_cr ) {
				$json_ary_cr = json_decode( $val_cr[ 'ingridents_json' ], true );

				foreach ( $json_ary_cr as $key_cr_1 => $value_cr_1 ) {
					if ( $value_cr_1[ 'required' ] == 2 ) {
						$mand_ingred_tmp_ary[ $key_cr_1 ][ 'ingredients_id' ] = $value_cr_1[ 'ingredients' ];
						$mand_ingred_tmp_ary[ $key_cr_1 ][ 'base_qty' ] = $value_cr_1[ 'base_qty' ];
						$mand_ingred_tmp_ary[ $key_cr_1 ][ 'avail_stock' ] = Yii::app()->functions->Available_Stock_Qty_By_ID( $value_cr_1[ 'ingredients' ] );
					}
					if ( $value_cr_1[ 'required' ] == 1 ) {
						$mand_ingred_tmp_ary[ $key_cr_1 ][ 'ingredients_id' ] = $value_cr_1[ 'ingredients' ];
						$mand_ingred_tmp_ary[ $key_cr_1 ][ 'base_qty' ] = $value_cr_1[ 'base_qty' ];
						$mand_ingred_tmp_ary[ $key_cr_1 ][ 'avail_stock' ] = Yii::app()->functions->Available_Stock_Qty_By_ID( $value_cr_1[ 'ingredients' ] );
					}
				}
			}
		}

		foreach ( $mand_ingred_tmp_ary as $key_1 => $value_1 ) {
			if ( $value_1[ 'avail_stock' ] < $value_1[ 'base_qty' ] ) {
				return false;
			}
		}
		return true;
		//-----End----Get--Mandatory Ingredients ID Value------------------------------------
	}

	public function getCustomerContactData( $customer_contact_no = '' ) {
		$DbExt = new DbExt;
		$data;
		$stmt = "SELECT * FROM {{client}} where contact_phone=$customer_contact_no";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return true;
			// foreach ($res as $val)
			// {
			//   $data = $val['contact_phone'];
			// }
			// return $data;
		}
		return false;
	}

	public	function getFoodItemByName( $food_item_name = '', $addon = false, $merchant_id = '' ) {
		$DbExt = new DbExt;
		$data = '';
		$food_item_name = '%' . $food_item_name . '%';
		$and = "";
		$this->details = $food_item_name;
		if ( !empty( $merchant_id ) ) {
			$and = " AND merchant_id ='$merchant_id' ";
		}
		$food_option_not_available = getOption( $merchant_id, 'food_option_not_available' );
		if ( !empty( $food_option_not_available ) ) {
			if ( $food_option_not_available == 1 ) {
				$and .= " AND not_available!='2'";
			}
		}
		$stmt = "SELECT * FROM {{item}} WHERE (merchant_item_id LIKE '$food_item_name' OR item_name LIKE '$food_item_name') AND status IN ('publish','published') $and ORDER BY sequence ASC";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$multi_option = $this->multiOptionToArray( $val[ 'multi_option' ] );
				$multi_option_val = $this->multiOptionToArray( $val[ 'multi_option_value' ] );
				$price = $this->sizePriceToArray( $val[ 'price' ] );
				$cooking_ref = $this->cookingRefToArray( $val[ 'cooking_ref' ] );
				$addon_item = $this->addOnItemToArray( $val[ 'addon_item' ], $multi_option, $multi_option_val );
				$single_item = 1;
				$single_details = '';
				if ( !is_array( $addon_item ) && count( $addon_item ) <= 1 ) {
					if ( count( $price ) <= 1 ) {
						$single_item = 2;
						$single_details[ 'price' ] = $price[ 0 ][ 'price' ];
						$single_details[ 'size' ] = $price[ 0 ][ 'size' ];
						$single_details[ 'size_id' ] = $price[ 0 ][ 'size_id' ];
					}
				}
				if ( is_array( $cooking_ref ) && count( $cooking_ref ) >= 1 ) {
					$single_item = 1;
				}
				if ( strlen( $val[ 'ingredients' ] ) > 4 ) {
					$single_item = 1;
				}
				if ( $addon == true ) {
					$data[] = array(
						'item_id' => $val[ 'item_id' ],
						'item_name' => $val[ 'item_name' ],
						'item_description' => $val[ 'item_description' ],
						'discount' => $val[ 'discount' ],
						'photo' => $val[ 'photo' ],
						'spicydish' => $val[ 'spicydish' ],
						'dish' => $val[ 'dish' ],
						'item_name_trans' => !empty( $val[ 'item_name_trans' ] ) ? json_decode( $val[ 'item_name_trans' ], true ) : '',
						'item_description_trans' => !empty( $val[ 'item_description_trans' ] ) ? json_decode( $val[ 'item_description_trans' ], true ) : '',
						'single_item' => $single_item, 'single_details' => $single_details, 'not_available' => $val[ 'not_available' ]
						/*'cooking_ref'=>$cooking_ref,
						'addon_item'=>$addon_item*/
					);
				} else {
					$max_price = ( int )max( json_decode( $val[ 'price' ], true ) );
					if ( isset( $val[ 'discount' ] ) ) {
						$discount_price = ( int )( $max_price - $val[ 'discount' ] );
					}
					$data[] = array( 'item_id' => $val[ 'item_id' ],
						'item_name' => $val[ 'item_name' ],
						'item_description' => $val[ 'item_description' ],
						'discount' => $val[ 'discount' ],
						'photo' => $val[ 'photo' ],
						'spicydish' => $val[ 'spicydish' ],
						'dish' => $val[ 'dish' ],
						'item_name_trans' => !empty( $val[ 'item_name_trans' ] ) ? json_decode( $val[ 'item_name_trans' ], true ) : '',
						'item_description_trans' => !empty( $val[ 'item_description_trans' ] ) ? json_decode( $val[ 'item_description_trans' ], true ) : '',
						'prices' => displayPrice( baseCurrency(), prettyFormat( $max_price ) ),
						'single_item' => $single_item,
						'single_details' => $single_details,
						'not_available' => $val[ 'not_available' ],
						'discount_price' => displayPrice( baseCurrency(), prettyFormat( $discount_price ) ), );
				}
			}
			return $data;
		}
		return false;
	}

	public function updatestockstatus($ingredients_id='',$checked='')
	{
			$sstatus;
			if($checked==1)
			{
				$sstatus=1;
			}
			else
			{
				$sstatus=0;
			}
			$params=array('stock_status'=>$sstatus);
			$db_ext=new DbExt;
			$db_ext->updateData("{{ingredients}}",$params,'ingredients_id',$ingredients_id);
			//$this->code    = 1;
			//$this->msg     = "Stock updated";
	}

	function ingredientsToArray_MultiDimensional( $json_data = '' ) {
		$json_data_main = !empty( $json_data ) ? json_decode( $json_data ) : false;
		if ( $json_data_main != false ) {
			$ingredient_name = array();
			foreach ( $json_data_main as $key => $value ) {
				if ( is_array( $value ) ) {
					foreach ( $value as $k => $v ) {
						$ingredient_name[ $key ][ $k ][ 'ingredients_id' ] = $v;
						$ingredient_name[ $key ][ $k ][ 'ingredients_name' ] = Yii::app()->functions->getIngredientsname( $v );
					}
				} else {
					return false;
				}
			}
			return $ingredient_name;
		}
		return false;
	}

	/** END CODE ADDED FOR VERSION 2.1.1*/
	function categoryItem( $item = '' ) {
		$category = '';
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{category}} where merchant_id='$mer_id' order by sequence asc";
		if ( $res = $this->db_ext->rst( $stmt ) ) {
			sort( $res );
			$category[ 0 ][ 'cat_id' ] = 0;
			$category[ 0 ][ 'category_name' ] = 'All';
			foreach ( $res as $key => $value ) {
				$category[ $key + 1 ][ 'cat_id' ] = $value[ 'cat_id' ];
				$category[ $key + 1 ][ 'category_name' ] = $value[ 'category_name' ];
			}
			return $category;
		}
	}

	function FloorCategoryDisplay( $item = '' ) {
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{floorcategory}} where merchant_id='$mer_id' AND status = 'publish'";
		if ( $res = $this->db_ext->rst( $stmt ) ) {
			return $res;
		}
	}


	function getAllQtyForIngridents( $id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select total_qty  from {{ingredients}} where merchant_id='$mer_id' and ingredients_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	function getAllDataIngridentsById( $id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select *  from {{ingredients}} where merchant_id='$mer_id' and ingredients_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getCustomerName( $id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select first_name,last_name from {{client}} where  client_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}
	function viewSuspendOrder( $merchant_id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{suspendorder}} where merchant_id='$mer_id' group by order_id  ORDER BY order_id DESC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function viewSuspendItem( $merchant_id = '', $order_id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{suspend_item}} where merchant_id='$mer_id' AND order_id='$order_id' ORDER BY order_id ASC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}
	function getCustomerDetail( $client_id = '' ) {
		$DbExt = new DbExt;
		$stmt = "select * from {{client}} where  client_id='$client_id'";
		$data = array();
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
	}


	public function SelectIngridentsFromReceipee( $rec_id = '' ) {
		$DbExt = new DbExt;
		$stmt3 = "SELECT ingridents_json FROM {{cooking_rec}} WHERE id='$rec_id' ORDER BY receipee_name ASC ";
		$json  = array();
		$json1 = array();
		if($res3 = $DbExt->rst($stmt3)) {
			foreach($res3 as $key => $value) {
				$json[] = json_decode($value['ingridents_json']);
			}
			foreach($json as $key => $value){
				foreach($value as $k => $v){
					if($v->required == 1) {
						$json1[$k]['ingredients_id'] = $v->ingredients;
						$json1[$k]['ingredients']    = $this->ingredients_name($v->ingredients);
						$json1[$k]['required']       = $v->required;
						$json1[$k]['units']          = $v->units;
						$json1[$k]['qty']            = $v->qty;
					}
				}
			}
			return $json1;
		}
	}

	function ingredients_name_search()
	{
		try
		{
			$mer_id = $this->getMerchantID();

			$return_arr = array();

			$DbExt = new DbExt;
			$query = "select ingredients_name from {{ingredients}} where merchant_id='$mer_id'";

			if ( $result = $DbExt->rst( $query ) )
			{
				foreach ( ( array )$result as $key => $value )
				{
					$return_arr[ $key ] = $value[ 'ingredients_name' ];
				}
			}
		}
		catch(Exception $e)
		{
			echo 'Message: ' .$e->getMessage();
		}
		echo json_encode($return_arr);
	}

	function ingredients_name( $id = '' ) {
		$DbExt = new DbExt;
		$stmt3 = "select ingredients_name from {{ingredients}} where ingredients_id='$id'";
		if ( $res3 = $DbExt->rst( $stmt3 ) ) {
			return $res3[ 0 ][ 'ingredients_name' ];
		}
		return false;
	}

	function ingredients_id( $name = '' ) {
		$merchant_id = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt3 = "SELECT ingredients_id from {{ingredients}} WHERE merchant_id ='$merchant_id' AND ingredients_name='$name'";
		if ( $res3 = $DbExt->rst( $stmt3 ) ) {
			return $res3[ 0 ][ 'ingredients_id' ];
		}
		return false;
	}

	function By_save_category_record_fun($category_name,$category_description,$status)
	{
		$DbExt = new DbExt;
		$merchant_id = $this->getMerchantID();
	}

	function By_Waiter_Item_Click_Fun( $order_id, $item_id, $order_detail_id, $order_status, $item_status )
	{
		$main_status = "";
		$sub_status = "";

		if ( $order_status == "Partially" && $item_status == "ready" )
		{
			$main_status = "Partially";
			$sub_status = "served";
		}
		else if ( $order_status == "Ready" && $item_status == "ready" )
		{
			$main_status = "Ready";
			$sub_status = "served";
		}

		$DbExt = new DbExt;
		$merchant_id = $this->getMerchantID();

		//-----Start-----For Status Action Json Data Get---------------------------------
		$query_status_json = "select status_action_report from mt_order where order_id='$order_id' AND merchant_id ='$merchant_id '";
		$status_action_json=array();
		$status_action=array();

		if($result_status_json = $DbExt->rst($query_status_json))
		{
			foreach (json_decode($result_status_json[0]['status_action_report'],true) as $key => $value)
			{
				foreach ($value as $k1 => $v1)
				{
					$status_action_json[][$k1]=$v1;
				}
			}
		}
		$status_action_json[][$main_status]=FunctionsV3::dateNow();
		$status_action=json_encode($status_action_json);
		//-----End-------For Status Action Json Data Get---------------------------------

		//-----Start-----Order_Detail Item Status Action Json Data Get---------------------------------
		$item_query_status_json = "SELECT ord_det.item_status_action_report FROM mt_order as ord LEFT JOIN mt_order_details as ord_det on ord.order_id = ord_det.order_id WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ord_det.order_id='$order_id' AND ord_det.item_id='$item_id' AND ord_det.id='$order_detail_id'";
		$item_status_action_json=array();
		$item_status_action=array();

		if($item_result_status_json = $DbExt->rst($item_query_status_json))
		{
			foreach (json_decode($item_result_status_json[0]['item_status_action_report'],true) as $key => $value)
			{
				foreach ($value as $k1 => $v1)
				{
					$item_status_action_json[][$k1]=$v1;
				}
			}
		}
		$item_status_action_json[][$sub_status]=FunctionsV3::dateNow();
		$item_status_action=json_encode($item_status_action_json);
		//-----End-----Order_Detail Item Status Action Json Data Get---------------------------------

		$update_query_1 = "UPDATE mt_order as ord LEFT JOIN mt_order_details as ord_det on ord.order_id = ord_det.order_id SET ord.status='$main_status', ord.status_action_report ='$status_action', ord_det.item_status ='$sub_status',ord_det.item_status_action_report ='$item_status_action'  WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ord_det.order_id='$order_id' AND ord_det.item_id='$item_id' AND ord_det.id='$order_detail_id'";

		if ( $update_resulte_1 = $DbExt->qry( $update_query_1 ) )
		{
			if ( $main_status == "Ready" )
			{
				$sub_val_check = [];

				$select_query_1 = "select ord.status as main_status, ord_det.item_status as sub_status from mt_order as ord LEFT JOIN mt_order_details as ord_det ON ord.order_id=ord_det.order_id where ord.order_id='$order_id'";

				if ( $select_result_1 = $DbExt->rst( $select_query_1 ) )
				{
					foreach ( $select_result_1 as $key_1 => $value_1 )
					{
						$sub_val_check[ $key_1 ] = $value_1[ 'sub_status' ];
					}
				}

				if ( !in_array( "not_ready", $sub_val_check ) )
				{
					if ( !in_array( "in_preparation", $sub_val_check ) )
					{
						if ( !in_array( "ready", $sub_val_check ) )
						{
							$main_status = "Served";

							$status_action_json[][$main_status]=FunctionsV3::dateNow();
							$status_action=json_encode($status_action_json);

							$update_query_2="UPDATE mt_order as ord SET ord.status='$main_status', ord.status_action_report ='$status_action' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND (ord.status='Partially' OR ord.status='Ready')";

							if ( $update_resulte_2 = $DbExt->qry( $update_query_2 ) )
							{
								return true;
							}
						}
					}
				}
			}
			else
			{
				return true;
			}
		}
		else
		{
			return false;
		}
	}
	public function UnitConverterFormula() {
		return array( "l" => array( "base" => "l", "conversion" => 1 ), //litre - base unit for volume
			"ml" => array( "base" => "l", "conversion" => 0.001 ), //mililitre
			"tablespoon" => array( "base" => "l", "conversion" => 0.0147868 ), //tablespoon
			"teaspoon" => array( "base" => "l", "conversion" => 0.004928931739603077 ), //tablespoon

			"kg" => array( "base" => "kg", "conversion" => 1 ), //kilogram - base unit for weight
			"g" => array( "base" => "kg", "conversion" => 0.001 ), //gram
			"mg" => array( "base" => "kg", "conversion" => 0.000001 ), //miligram
			"tablespoon" => array( "base" => "kg", "conversion" => 0.014786765 ), //tablespoon
			"teaspoon" => array( "base" => "kg", "conversion" => 0.004928922 ), //tablespoon
		);
	}

	function On_Kitchen_Item_AddOn_Click_Fun($order_id,$item_id,$kot_item_id,$order_status,$item_status,$order_detail_id,$addon_id,$addon_status) {
		$main_status = "";
		//$sub_status = "";
		$addon_status_in="";

		if ( $order_status == "Approve" && $addon_status == "not_ready" )
		{
			$main_status = "OnGoing";
			$addon_status_in = "in_preparation";
		}
		else if ( $order_status == "OnGoing" && $addon_status == "not_ready" )
		{
			$main_status = "OnGoing";
			$addon_status_in = "in_preparation";
		}
		else if ( $order_status == "OnGoing" && $addon_status == "in_preparation" )
		{
			$main_status = "Partially";
			$addon_status_in = "ready";
		}
		else if ( $order_status == "Partially" && $addon_status == "not_ready" )
		{
			$main_status = "Partially";
			$addon_status_in = "in_preparation";
		}
		else if ( $order_status == "Partially" && $addon_status == "in_preparation" )
		{
			$main_status = "Partially";
			$addon_status_in = "ready";
		}

		$DbExt = new DbExt;
		$merchant_id = $this->getMerchantID();

		$stmt_od = "select addon from {{order_details}} where id='$order_detail_id' and item_id='$item_id' and order_id='$order_id'";

		unset( $final_ded_ary );
		$final_ded_ary = array();

		if ($res_od=$DbExt->rst($stmt_od))
		{
			foreach ( ( array )$res_od as $val_od )
			{
				$item_json_ary = json_decode( $val_od[ 'addon' ], true );

				foreach ( ( array )$item_json_ary as $key_od_1 => $value_od_1 )
				{
					if($value_od_1['addon_id']==$addon_id)
					{
						$final_ded_ary[$key_od_1] =
						array('addon_id'  				  =>$value_od_1['addon_id'],
							'addon_name'							=>$value_od_1['addon_name'],
							'cooking_rec'							=>$value_od_1['cooking_rec'],
							'addon_category'					=>$value_od_1['addon_category'],
							'addon_qty'    						=>$value_od_1['addon_qty'],
							'addon_status' 						=>$addon_status_in,
							'addon_price'  						=>$value_od_1['addon_price'],
							'subcategory_name_trans'	=>isset($value_od_1['subcategory_name_trans'])?$value_od_1['subcategory_name_trans']:'',
							'sub_item_name_trans'			=>isset($value_od_1['sub_item_name_trans'])?$value_od_1['sub_item_name_trans']:'',
							'ingridents'         			=>$value_od_1['ingridents']
						);
					}
					else
					{
						$final_ded_ary [$key_od_1] =
						array('addon_id'  							=>$value_od_1['addon_id'],
							'addon_name'							=>$value_od_1['addon_name'],
							'cooking_rec'							=>$value_od_1['cooking_rec'],
							'addon_category'					=>$value_od_1['addon_category'],
							'addon_qty'    						=>$value_od_1['addon_qty'],
							'addon_status' 						=>$value_od_1['addon_status'],
							'addon_price'  						=>$value_od_1['addon_price'],
							'subcategory_name_trans'	=>isset($value_od_1['subcategory_name_trans'])?$value_od_1['subcategory_name_trans']:'',
							'sub_item_name_trans'			=>isset($value_od_1['sub_item_name_trans'])?$value_od_1['sub_item_name_trans']:'',
							'ingridents'         			=>$value_od_1['ingridents']
						);
					}
				}
			}
		}
		return $final_ded_ary;
	}

	function On_Kitchen_Item_Click_Fun( $order_id, $item_id, $order_detail_id, $order_status, $item_status, $food_category, $addon_id, $combo_id) {
		//-----Start-----update status of food & addon item from order & order_detail table--------------------------
		$main_status = "";
		$sub_status = "";

		if ( $order_status == "Approve" && $item_status == "not_ready" )
		{
			$main_status = "OnGoing";
			$sub_status = "in_preparation";
		}
		else if ( $order_status == "OnGoing" && $item_status == "not_ready" )
		{
			$main_status = "OnGoing";
			$sub_status = "in_preparation";
		}
		else if ( $order_status == "OnGoing" && $item_status == "in_preparation" )
		{
			$main_status = "Partially";
			$sub_status = "ready";
		}
		else if ( $order_status == "Partially" && $item_status == "not_ready" )
		{
			$main_status = "Partially";
			$sub_status = "in_preparation";
		}
		else if ( $order_status == "Partially" && $item_status == "in_preparation" )
		{
			$main_status = "Partially";
			$sub_status = "ready";
		}

		$DbExt = new DbExt;
		$merchant_id = $this->getMerchantID();

		//-----Start-----For Status Action Json Data Get---------------------------------
		$query_status_json = "select status_action_report from mt_order where order_id='$order_id' AND merchant_id ='$merchant_id '";
		$status_action_json=array();
		$status_action=array();

		if($result_status_json = $DbExt->rst($query_status_json))
		{
			foreach (json_decode($result_status_json[0]['status_action_report'],true) as $key => $value)
			{
				foreach ($value as $k1 => $v1)
				{
					$status_action_json[][$k1]=$v1;
				}
			}
		}
		$status_action_json[][$main_status]=FunctionsV3::dateNow();
		$status_action=json_encode($status_action_json);
		//-----End-------For Status Action Json Data Get---------------------------------

		//-----Start-----Order_Detail Item Status Action Json Data Get---------------------------------
		$item_query_status_json = "SELECT ord_det.item_status_action_report FROM mt_order as ord LEFT JOIN mt_order_details as ord_det on ord.order_id = ord_det.order_id WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ord_det.order_id='$order_id' AND ord_det.item_id='$item_id' AND ord_det.id='$order_detail_id'";
		$item_status_action_json=array();
		$item_status_action=array();

		if($item_result_status_json = $DbExt->rst($item_query_status_json))
		{
			foreach (json_decode($item_result_status_json[0]['item_status_action_report'],true) as $key => $value)
			{
				foreach ($value as $k1 => $v1)
				{
					$item_status_action_json[][$k1]=$v1;
				}
			}
		}
		$item_status_action_json[][$sub_status]=FunctionsV3::dateNow();
		$item_status_action=json_encode($item_status_action_json);
		//-----End-----Order_Detail Item Status Action Json Data Get---------------------------------

		$update_query_1 = "UPDATE mt_order as ord LEFT JOIN mt_order_details as ord_det on ord.order_id = ord_det.order_id SET ord.status='$main_status', ord.status_action_report='$status_action', ord_det.item_status ='$sub_status', ord_det.item_status_action_report ='$item_status_action' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ord_det.order_id='$order_id' AND ord_det.item_id='$item_id' AND ord_det.id='$order_detail_id'";

		if ( $update_resulte_1 = $DbExt->qry( $update_query_1 ) )
		{
			if ( $main_status == "Partially" )
			{
				$sub_val_check = [];
				$select_query_1 = "select ord.status as main_status, ord_det.item_status as sub_status from mt_order as ord LEFT JOIN mt_order_details as ord_det ON ord.order_id=ord_det.order_id where ord.order_id='$order_id'";

				if ( $select_result_1 = $DbExt->rst( $select_query_1 ) )
				{
					foreach ( ( array )$select_result_1 as $key_1 => $value_1 )
					{
						$sub_val_check[ $key_1 ] = $value_1[ 'sub_status' ];
					}
				}

				if ( !in_array( "not_ready", $sub_val_check ) )
				{
					if ( !in_array( "in_preparation", $sub_val_check ) )
					{
						$main_status = "Ready";

						$status_action_json[][$main_status]=FunctionsV3::dateNow();
						$status_action=json_encode($status_action_json);

						$update_query_2 = "UPDATE mt_order as ord SET ord.status='$main_status',ord.status_action_report='$status_action' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ord.status='Partially'";

						if ( $update_resulte_2 = $DbExt->qry( $update_query_2 ) )
						{
							return true;
						}
					}
				}
			}
			else
			{
				return true;
			}
		}
		else
		{
			return false;
		}
		//-----End-----update status of food & addon item from order & order_detail table--------------------------
	}
	function getStaffDetail() {
		$DbExt = new DbExt;
		$data_feed;
		$mer_id = $this->getMerchantID();
		$stmt = "select * from {{staff_mgmt}} where merchant_id='$mer_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'staff_mgmt_id' ] ] = ucwords( $val[ 'staff_first_name' ] );
			}
			return $data_feed;
		}
	}

	function WaiterName( $id = '' ) {
		$DbExt = new DbExt;
		$data_feed;
		$mer_id = $this->getMerchantID();
		$stmt = "select staff_first_name from {{staff_mgmt}} where merchant_id='$mer_id' and staff_mgmt_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function ClientName( $id = '' ) {
		$DbExt = new DbExt;
		$data_feed;
		$mer_id = $this->getMerchantID();
		$stmt = "select * from {{client}} where client_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function getCustomerRestrauntByClientId( $client_id = '' ) {
		$DbExt = new DbExt;
		$data = '';
		$stmt = "SELECT merchant_id FROM {{client}}  WHERE  client_id ='" . $client_id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$id = $val[ 'merchant_id' ];
				$json_merchant_id = json_decode( $id, true );
				$integer_json_merchant_id = array_map( 'intval', array_filter( $json_merchant_id, 'is_numeric' ) );
				return $integer_json_merchant_id;
			}
		}
	}

	function displayCustomerName( $name = '', $last_name = '' ) {
		$htm = '';
		$htm .= '<div class="customer-item">';
		$htm .= $name . "&nbsp;&nbsp;" . $last_name;
		$htm .= '</div>';
		$this->code = 1;
		$this->msg = "welcome &nbsp;&nbsp;" . $name . "&nbsp;&nbsp;" . $last_name;
		$this->details = array( 'html' => $htm );
	}

	function abc( $merchant_id = '' ) {
		$DbExt = new DbExt;
		$data = '';
		foreach ( $merchant_id as $valw ) {
			$stmt = "SELECT * FROM {{merchant}} WHERE merchant_id In ('" . $valw . "')";
			if ( $res = $DbExt->rst( $stmt ) ) {
				foreach ( $res as $val ) {
					$data[] = array( 'rest_id' => $val[ 'merchant_id' ], 'rest_name' => $val[ 'restaurant_name' ], 'rest_address' => $val[ 'city' ], 'rest_phone' => $val[ 'restaurant_phone' ], 'contact' => $val[ 'contact_name' ] );
				}
			}
		}
		return $data;
	}

	function getFloorName( $merchant_id = '' ) {
		$data = array();
		$DbExt = new DbExt;
		$data = '';
		$merchant_id = $merchant_id;
		$stmt = "SELECT floor_id,floor_name FROM  {{floorcategory}} WHERE  merchant_id ='" . $merchant_id . "'  AND status ='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function getClientData( $contact_no = '', $mer = '' ) {
		$data = array();
		$DbExt = new DbExt;
		$data = '';
		//$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "' AND status ='active' AND merchant_id='" . $merchant_id . "' ";

		$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "' AND status ='active'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $key => $value_addressbook ) {
				$data[ $key ][ 'client_id' ] = $value_addressbook[ 'client_id' ];
				$data[ $key ][ 'first_name' ] = $value_addressbook[ 'first_name' ];
				$data[ $key ][ 'last_name' ] = $value_addressbook[ 'last_name' ];
				$data[ $key ][ 'email_address' ] = $value_addressbook[ 'email_address' ];
				$data[ $key ][ 'contact_phone' ] = $value_addressbook[ 'contact_phone' ];
			}
			return $data;
		}
	}

	function checkclient_passcode( $contact_no = '' ) {
		$data = array();
		$DbExt = new DbExt;
		$data = '';
		//$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "' AND status ='active'";
		$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function checkclient( $contact_no = '', $merchant_id = '' ) {
		$data = array();
		$DbExt = new DbExt;
		$data = '';
		//$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "' AND status ='active'";
		$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}

		return false;
	}

	function getCustomerByName( $contact_no = '' ){
		$data = array();
		$DbExt = new DbExt;
		$data = '';

		$stmt = "SELECT * FROM  {{client}} WHERE  contact_phone ='".$contact_no."'";

		if ($res = $DbExt->rst( $stmt ))
		{
			foreach ( $res as $key => $value_addressbook )
			{
				$data[ $key ][ 'client_id' ] = $value_addressbook[ 'client_id' ];
				$data[ $key ][ 'first_name' ] = $value_addressbook[ 'first_name' ];
				$data[ $key ][ 'last_name' ] = $value_addressbook[ 'last_name' ];
				$data[ $key ][ 'email_address' ] = $value_addressbook[ 'email_address' ];
				$data[ $key ][ 'contact_phone' ] = $value_addressbook[ 'contact_phone' ];
			}
			return $data;
		}
	}


	public
	function Get_Update_Record_Data( $merchantid, $update_order_id ) {
		$DbExt = new DbExt;
		$query = "SELECT ot.order_id as order_id,json_details as json_details,ot.client_id as client_id,ot.trans_type as trans_type,concat(ct.first_name,' ',ct.last_name) as client_name,ct.contact_phone,ot.dinein_floor_id,ot.dinein_table_number,ot.dinein_number_of_guest,ot.dinein_special_instruction,(select floor_name from mt_floorcategory where floor_id=ot.dinein_floor_id)as floor_name,(select floor_json_details from mt_floordata where floor_category_id=ot.dinein_floor_id)as table_name,ot.delivery_date,ot.delivery_time,ot.delivery_instruction,ot.pickup_special_instruction,(select id from {{order_delivery_address}} where order_id=ot.order_id and client_id=ot.client_id) as delivery_address_id FROM mt_order as ot LEFT JOIN mt_client as ct ON ot.client_id=ct.client_id where ot.merchant_id='" . $merchantid . "' and ot.order_id='" . trim( $update_order_id ) . "'";

		if ( $result = $DbExt->rst( $query ) ) {
			return $result;
		}
		return false;
	}
	public
	function getDeliveryAddressData( $id ) {
		$db_ext = new DbExt;
		$stmt = "SELECT * FROM {{order_delivery_address}} WHERE id='$id'";

		if ( $res = $db_ext->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getListSelectedFloorTables( $selected_floor_id, $merchant_id )
	{
		$db_ext = new DbExt;
		$stmt = "SELECT * FROM {{floordata}} WHERE floor_category_id='" . $selected_floor_id . "' and merchant_id='" . $merchant_id . "'";

		if ( $res = $db_ext->rst( $stmt ) )
		{
			return $res[ 0 ];
		}
		return false;
	}
	function getcheforder($kitchen_id='', $merchant_id='')
	{
		$data_main = array();
		$data_sub = array();

		$order_query="SELECT ot.order_id,ot.json_details,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM mt_order as ot LEFT JOIN mt_client as ct ON ot.client_id=ct.client_id LEFT JOIN mt_order_details as ki ON ot.order_id=ki.order_id where ot.merchant_id='".$merchant_id."' AND ki.kitchen_id='".$kitchen_id."' AND ot.status!='Pending' AND cast(ot.date_created as date) = cast(DATE(NOW()) as date) group by ot.order_id order by ot.order_id desc";
				//$order_query="SELECT ot.order_id,ot.json_details,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM mt_order as ot LEFT JOIN mt_client as ct ON ot.client_id=ct.client_id LEFT JOIN mt_order_details as ki ON ot.order_id=ki.order_id where ot.merchant_id='".$merchant_id."' AND ki.kitchen_id='".$kitchen_id."' AND ot.status!='Pending' group by ot.order_id order by ot.order_id desc";

		$DbExt = new DbExt;

		if ( $order_data = $DbExt->rst( $order_query ) )
		{
			foreach ( $order_data as $key1 => $odm )
			{

				//---Same FoodItem Display Problem Query-----------------
				$order_sub_query = "select ordet.id as order_detail_id,ordet.item_id,ordet.item_name, ordet.qty, ordet.size, ordet.cooking_ref, ordet.item_status, ordet.kitchen_id, kim.kitchen_name, ordet.addon, ordet.ingredients,ordet.combo_food_items, ordet.completed_qty, ordet.food_category, ordet.addon_id, ordet.combo_id from mt_order_details as ordet LEFT JOIN mt_kitchen_master as kim ON ordet.kitchen_id=kim.kitchen_master_id where ordet.client_id='".$order_data[ $key1 ][ 'client_id' ]."' and ordet.order_id='".$order_data[ $key1 ][ 'order_id' ]."' order by ordet.kitchen_id asc";

				if ( $order_sub_data = $DbExt->rst( $order_sub_query ) )
				{
					$data_main[ $key1 ][ 'order_id' ] 			= $order_data[ $key1 ][ 'order_id' ];
					$data_main[ $key1 ][ 'client_id' ] 			= $order_data[ $key1 ][ 'client_id' ];
					$data_main[ $key1 ][ 'main_status' ] 		= $order_data[ $key1 ][ 'main_status' ];
					$data_main[ $key1 ][ 'trans_type' ] 		= $order_data[ $key1 ][ 'trans_type' ];
					$data_main[ $key1 ][ 'date_created' ] = $order_data[ $key1 ][ 'date_created' ];
					$data_main[ $key1 ][ 'client_name' ] 		= $order_data[ $key1 ][ 'client_name' ];
					$data_main[ $key1 ][ 'contact_phone' ] 	= $order_data[ $key1 ][ 'contact_phone' ];
					$data_main[ $key1 ][ 'json_details' ] 	= $order_data[ $key1 ][ 'json_details' ];
					$data_sub = [];

					foreach ( $order_sub_data as $key2 => $osd )
					{
						//$data_sub[ $key2 ][ 'order_detail_id' ] = $osd[ 'order_detail_id' ];
						$data_sub[ $key2 ][ 'order_detail_id' ] = $osd[ 'order_detail_id' ];
						$data_sub[ $key2 ][ 'item_id' ] 				= $osd[ 'item_id' ];
						$data_sub[ $key2 ][ 'item_name' ] 			= $osd[ 'item_name' ];
						$data_sub[ $key2 ][ 'qty' ] 						= $osd[ 'qty' ];
						$data_sub[ $key2 ][ 'size' ] 						= $osd[ 'size' ];
						$data_sub[ $key2 ][ 'cooking_ref' ] 		= $osd[ 'cooking_ref' ];
						$data_sub[ $key2 ][ 'item_status' ] 		= $osd[ 'item_status' ];
						$data_sub[ $key2 ][ 'kitchen_id' ] 			= $osd[ 'kitchen_id' ];
						$data_sub[ $key2 ][ 'kitchen_name' ] 		= $osd[ 'kitchen_name' ];
						$data_sub[ $key2 ][ 'combo_food_items' ]= $osd[ 'combo_food_items' ];
						$data_sub[ $key2 ][ 'ingredients' ] 		= isset( $osd[ 'ingredients' ] ) ? json_decode( $osd[ 'ingredients' ], true ) : '';
						$data_sub[ $key2 ][ 'addon' ] 					= isset( $osd[ 'addon' ] ) ? $osd[ 'addon' ] : '';
						$data_sub[ $key2 ][ 'food_category' ] 	= $osd[ 'food_category' ];
						$data_sub[ $key2 ][ 'addon_id' ] 				= isset( $osd[ 'addon_id' ] ) ? $osd[ 'addon_id' ] : '';
						$data_sub[ $key2 ][ 'combo_id' ] 				= isset( $osd[ 'combo_id' ] ) ? $osd[ 'combo_id' ] : '';
					}
					$data_main[ $key1 ][ 'sub_items' ] = $data_sub;
				}
			}
			return $data_main;
		}
		return false;
	}

	function get_Order_Waiter_ScreenWise($waiter_id,$merchant_id )
	{
		$data_main_waiter = array();
		$data_sub_waiter = array();

		$order_query="SELECT ot.order_id,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name, ct.contact_phone,fcat.floor_name, (select floor_json_details from {{floordata}} where floor_category_id=fcat.floor_id) as dinein_table_json, ot.dinein_table_number, ot.dinein_number_of_guest, ot.dinein_special_instruction FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id LEFT JOIN {{floorcategory}} as fcat ON ot.dinein_floor_id=fcat.floor_id where ot.merchant_id='".$merchant_id."' and ot.waiter_id='".$waiter_id."' and ot.status!='Pending' and cast(ot.date_created as date) = cast(DATE(NOW()) as date) group by ot.order_id order by ot.order_id asc";
				//$order_query="SELECT ot.order_id,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name, ct.contact_phone,fcat.floor_name, (select floor_json_details from {{floordata}} where floor_category_id=fcat.floor_id) as dinein_table_json, ot.dinein_table_number, ot.dinein_number_of_guest, ot.dinein_special_instruction FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id LEFT JOIN {{floorcategory}} as fcat ON ot.dinein_floor_id=fcat.floor_id where ot.merchant_id='".$merchant_id."' and ot.waiter_id='".$waiter_id."' and ot.status!='Pending' group by ot.order_id order by ot.order_id asc";

		$DbExt = new DbExt;

		if ( $order_data = $DbExt->rst( $order_query ) )
		{
			foreach ( $order_data as $key1 => $odm )
			{
				$order_sub_query="select ord_det.id as order_detail_id, ord_det.order_id, ord_det.client_id, ord_det.item_id, ord_det.item_name,ord_det.ingredients, ord_det.qty, ord_det.completed_qty, ord_det.item_status, ord_det.kitchen_id, kim.kitchen_name from {{order_details}} as ord_det LEFT JOIN {{kitchen_master}} as kim ON kim.kitchen_master_id=ord_det.kitchen_id where ord_det.client_id='".$order_data[$key1]['client_id']."' and ord_det.order_id='".$order_data[$key1]['order_id']."' order by ord_det.kitchen_id asc";

				if ( $order_sub_data = $DbExt->rst( $order_sub_query ) )
				{
					$data_main_waiter[ $key1 ][ 'order_id' ] = $order_data[ $key1 ][ 'order_id' ];
					$data_main_waiter[ $key1 ][ 'client_id' ] = $order_data[ $key1 ][ 'client_id' ];
					$data_main_waiter[ $key1 ][ 'main_status' ] = $order_data[ $key1 ][ 'main_status' ];
					$data_main_waiter[ $key1 ][ 'trans_type' ] = $order_data[ $key1 ][ 'trans_type' ];
					$data_main_waiter[ $key1 ][ 'date_created' ] = $order_data[ $key1 ][ 'date_created' ];
					$data_main_waiter[ $key1 ][ 'client_name' ] = $order_data[ $key1 ][ 'client_name' ];
					$data_main_waiter[ $key1 ][ 'contact_phone' ] = $order_data[ $key1 ][ 'contact_phone' ];
					$data_main_waiter[ $key1 ][ 'floor_name' ] = $order_data[ $key1 ][ 'floor_name' ];
					$data_main_waiter[ $key1 ][ 'dinein_table_json' ] = $order_data[ $key1 ][ 'dinein_table_json' ];
					$data_main_waiter[ $key1 ][ 'dinein_table_number' ] = $order_data[ $key1 ][ 'dinein_table_number' ];
					$data_main_waiter[ $key1 ][ 'dinein_number_of_guest' ] = $order_data[ $key1 ][ 'dinein_number_of_guest' ];
					$data_main_waiter[ $key1 ][ 'dinein_special_instruction' ] = $order_data[ $key1 ][ 'dinein_special_instruction' ];
					$data_sub_waiter = [];

					foreach ( $order_sub_data as $key2 => $osd ) {
						$data_sub_waiter[ $key2 ][ 'order_detail_id' ] = $osd[ 'order_detail_id' ];
						$data_sub_waiter[ $key2 ][ 'item_id' ] = $osd[ 'item_id' ];
						$data_sub_waiter[ $key2 ][ 'item_name' ] = $osd[ 'item_name' ];
						$data_sub_waiter[ $key2 ][ 'qty' ] = $osd[ 'qty' ];
						$data_sub_waiter[ $key2 ][ 'item_status' ] = $osd[ 'item_status' ];
						$data_sub_waiter[ $key2 ][ 'ingredients' ] = $osd[ 'ingredients' ];
						$data_sub_waiter[ $key2 ][ 'kitchen_id' ] = $osd[ 'kitchen_id' ];
						$data_sub_waiter[ $key2 ][ 'kitchen_name' ] = $osd[ 'kitchen_name' ];
					}
					$data_main_waiter[ $key1 ][ 'sub_items' ] = $data_sub_waiter;
				}
			}
			return $data_main_waiter;
		}
		return false;
	}

	function getOrder_Kitchen_ScreenWise( $kitchen_id, $merchant_id )
	{
		$data_main = array();
		$data_sub = array();

		$order_query="SELECT ot.order_id,ot.json_details,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM mt_order as ot LEFT JOIN mt_client as ct ON ot.client_id=ct.client_id LEFT JOIN mt_order_details as ki ON ot.order_id=ki.order_id where ot.merchant_id='" . $merchant_id . "' and ki.kitchen_id='" . $kitchen_id . "' and ot.status!='Pending' and cast(ot.date_created as date) = cast(DATE(NOW()) as date) group by ot.order_id order by ot.order_id desc";
		//$order_query="SELECT ot.order_id,ot.json_details,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM mt_order as ot LEFT JOIN mt_client as ct ON ot.client_id=ct.client_id LEFT JOIN mt_order_details as ki ON ot.order_id=ki.order_id where ot.merchant_id='" . $merchant_id . "' and ki.kitchen_id='" . $kitchen_id . "' and ot.status!='Pending' group by ot.order_id order by ot.order_id desc";

		$DbExt = new DbExt;

		if ( $order_data = $DbExt->rst( $order_query ) )
		{
			foreach ( $order_data as $key1 => $odm )
			{
				//---Same FoodItem Display Problem Query-----------------
				$order_sub_query = "select ordet.id as order_detail_id, ordet.item_id,ordet.item_name, ordet.qty, ordet.size, ordet.cooking_ref, ordet.item_status, ordet.kitchen_id, kim.kitchen_name, ordet.addon, ordet.ingredients,ordet.combo_food_items, ordet.completed_qty, ordet.food_category, ordet.addon_id, ordet.combo_id from mt_order_details as ordet LEFT JOIN mt_kitchen_master as kim ON ordet.kitchen_id=kim.kitchen_master_id where ordet.client_id='" . $order_data[ $key1 ][ 'client_id' ] . "' and ordet.order_id='" . $order_data[ $key1 ][ 'order_id' ] . "' order by ordet.kitchen_id asc";

				if ( $order_sub_data = $DbExt->rst( $order_sub_query ) )
				{
					$data_main[ $key1 ][ 'order_id' ] 			= $order_data[ $key1 ][ 'order_id' ];
					$data_main[ $key1 ][ 'client_id' ] 			= $order_data[ $key1 ][ 'client_id' ];
					$data_main[ $key1 ][ 'main_status' ] 		= $order_data[ $key1 ][ 'main_status' ];
					$data_main[ $key1 ][ 'trans_type' ] 		= $order_data[ $key1 ][ 'trans_type' ];
					$data_main[ $key1 ][ 'date_created' ] 	= $order_data[ $key1 ][ 'date_created' ];
					$data_main[ $key1 ][ 'client_name' ] 		= $order_data[ $key1 ][ 'client_name' ];
					$data_main[ $key1 ][ 'contact_phone' ] 	= $order_data[ $key1 ][ 'contact_phone' ];
					$data_main[ $key1 ][ 'json_details' ] 	= $order_data[ $key1 ][ 'json_details' ];
					$data_sub = [];

					foreach ( $order_sub_data as $key2 => $osd )
					{
						//$data_sub[ $key2 ][ 'order_detail_id' ] = $osd[ 'order_detail_id' ];
						$data_sub[ $key2 ][ 'order_detail_id' ] = $osd[ 'order_detail_id' ];
						$data_sub[ $key2 ][ 'item_id' ] 				= $osd[ 'item_id' ];
						$data_sub[ $key2 ][ 'item_name' ] 			= $osd[ 'item_name' ];
						$data_sub[ $key2 ][ 'qty' ] 						= $osd[ 'qty' ];
						$data_sub[ $key2 ][ 'size' ] 						= $osd[ 'size' ];
						$data_sub[ $key2 ][ 'cooking_ref' ] 		= $osd[ 'cooking_ref' ];
						$data_sub[ $key2 ][ 'item_status' ] 		= $osd[ 'item_status' ];
						$data_sub[ $key2 ][ 'kitchen_id' ] 			= $osd[ 'kitchen_id' ];
						$data_sub[ $key2 ][ 'kitchen_name' ] 		= $osd[ 'kitchen_name' ];
						$data_sub[ $key2 ][ 'combo_food_items' ]= $osd[ 'combo_food_items' ];
						$data_sub[ $key2 ][ 'ingredients' ] 		= isset( $osd[ 'ingredients' ] ) ? json_decode( $osd[ 'ingredients' ], true ) : '';
						$data_sub[ $key2 ][ 'addon' ] 					= isset( $osd[ 'addon' ] ) ? $osd[ 'addon' ] : '';
						$data_sub[ $key2 ][ 'food_category' ] 	= $osd[ 'food_category' ];
						$data_sub[ $key2 ][ 'addon_id' ] 				= isset( $osd[ 'addon_id' ] ) ? $osd[ 'addon_id' ] : '';
						$data_sub[ $key2 ][ 'combo_id' ] 				= isset( $osd[ 'combo_id' ] ) ? $osd[ 'combo_id' ] : '';
					}
					$data_main[ $key1 ][ 'sub_items' ] = $data_sub;
				}
			}
			return $data_main;
		}
		return false;
	}

	function get_foodnamebyid( $orddet_item_id )
	{
		$DbExt = new DbExt;
		$order_det_query = "SELECT item_name FROM mt_item where merchant_id='1' and item_id='94'";

		if ($order_det_data = $DbExt->rst( $order_det_query ))
		{
			if(isset($order_det_data))
			{
				return $order_det_data[0]['item_name'];
			}
		}
		return;
	}

	function get_totalordertoday( $merchant_id )
	{
		$stmt="SELECT ot.order_id,ot.client_id,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone,ot.status FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id where ot.merchant_id='" . $merchant_id . "' and ot.status!='Pending' and cast(ot.date_created as date) = cast(DATE(NOW()) as date) group by ot.order_id order by ot.order_id desc";

		$connection=Yii::app()->db;
		$rows=$connection->createCommand($stmt)->queryAll();
		if (is_array($rows) && count($rows)>=1)
		{
			return $rows;
		}
		return FALSE;
	}

	function get_Category_List( $merchant_id )
	{
		$data_main = array();

		//$order_query = "SELECT * FROM {{category}}";
		$order_query = "SELECT cats.cat_id,cats.category_name,cats.category_description,cats.photo,cats.status FROM {{category}} as cats where cats.merchant_id='" . $merchant_id . "' order by cats.cat_id desc";

		$DbExt = new DbExt;
		if ($order_data = $DbExt->rst( $order_query ))
		{
			if(isset($order_data))
			{
				return $order_data;
			}
		}
		return false;
	}

	function get_Order_Status( $merchant_id )
	{
		$data_main = array();
		$data_sub = array();

		$order_query = "SELECT ot.order_id,ot.client_id,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone,ot.status FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id where ot.merchant_id='" . $merchant_id . "' and ot.status!='Pending' and cast(ot.date_created as date) = cast(DATE(NOW()) as date) group by ot.order_id order by ot.order_id desc";
		//$order_query = "SELECT ot.order_id,ot.client_id,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone,ot.status FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id where ot.merchant_id='" . $merchant_id . "' and ot.status!='Pending' group by ot.order_id order by ot.order_id desc";

		$DbExt = new DbExt;
		if ($order_data = $DbExt->rst( $order_query ))
		{
			if(isset($order_data))
			{
				foreach ( $order_data as $key1 => $odm )
				{
					$data_main[ $key1 ][ 'order_id' ] 				= $order_data[ $key1 ][ 'order_id' ];
					$data_main[ $key1 ][ 'client_id' ] 				= $order_data[ $key1 ][ 'client_id' ];
					$data_main[ $key1 ][ 'trans_type' ] 			= $order_data[ $key1 ][ 'trans_type' ];
					$data_main[ $key1 ][ 'date_created' ] 		= $order_data[ $key1 ][ 'date_created' ];
					$data_main[ $key1 ][ 'client_name' ] 			= $order_data[ $key1 ][ 'client_name' ];
					$data_main[ $key1 ][ 'contact_phone' ] 		= $order_data[ $key1 ][ 'contact_phone' ];
					$data_main[ $key1 ][ 'status' ] 					= $order_data[ $key1 ][ 'status' ];

					//$order_sub_query = "select ordet.id as order_detail_id, ordet.order_id, ordet.client_id, ordet.item_id, ordet.item_name, ordet.addon, ordet.qty, ordet.item_status, ordet.kitchen_id, kim.kitchen_name from mt_order_details as ordet LEFT JOIN mt_kitchen_master as kim ON ordet.kitchen_id=kim.kitchen_master_id where ordet.client_id='".$order_data[$key1]['client_id']."' and ordet.order_id='".$order_data[$key1]['order_id']."' order by ordet.kitchen_id asc";

					//$order_sub_query = "select ordet.id as order_detail_id, ordet.order_id, ordet.client_id, ordet.item_id, ordet.item_name, ordet.addon, ordet.qty, ordet.item_status, ordet.kitchen_id, kim.kitchen_name,ordet.size ,fdi.item_description from mt_order_details as ordet LEFT JOIN mt_kitchen_master as kim ON ordet.kitchen_id=kim.kitchen_master_id LEFT JOIN mt_item as fdi ON ordet.item_id=fdi.item_id where ordet.client_id='".$order_data[$key1]['client_id']."' and ordet.order_id='".$order_data[$key1]['order_id']."' order by ordet.kitchen_id asc";

					$order_sub_query = "select ordet.id as order_detail_id, ordet.order_id, ordet.client_id, ordet.item_id, ordet.item_name, ordet.food_category, ordet.combo_id, ordet.addon_id, ordet.addon, ordet.qty, ordet.item_status, ordet.kitchen_id, kim.kitchen_name, ordet.size , fdi.item_description from mt_order_details as ordet LEFT JOIN mt_kitchen_master as kim ON ordet.kitchen_id=kim.kitchen_master_id LEFT JOIN mt_item as fdi ON ordet.item_id=fdi.item_id where ordet.client_id='".$order_data[$key1]['client_id']."' and ordet.order_id='".$order_data[$key1]['order_id']."' order by ordet.food_category asc";

					if ( $order_sub_data = $DbExt->rst( $order_sub_query ) )
					{
						$data_sub = [];

						if(isset($order_sub_data))
						{
							foreach ( $order_sub_data as $key2 => $osd )
							{
								$status_color;
								if($osd['item_status'] == 'not_ready')
								{
									$status_color = 'fa fa-check-circle';
								}
								else if($osd['item_status'] == 'in_preparation')
								{
									$status_color = 'fa fa-check-circle text-warning';
								}
								else if($osd['item_status'] == 'ready')
								{
									$status_color = 'fa fa-check-circle text-info';
								}
								else if($osd['item_status'] == 'served')
								{
									$status_color = 'fa fa-check-circle text-success';
								}
								$data_sub[ $key2 ][ 'order_detail_id' ]   = $osd[ 'order_detail_id' ];
								$data_sub[ $key2 ][ 'item_id' ] 				  = $osd[ 'item_id' ];
								$data_sub[ $key2 ][ 'item_name' ] 			  = $osd[ 'item_name' ];
								$data_sub[ $key2 ][ 'food_category' ] 		= $osd[ 'food_category' ];
								$data_sub[ $key2 ][ 'combo_id' ] 			  	= $osd[ 'combo_id' ];
								$data_sub[ $key2 ][ 'addon_id' ] 			  	= $osd[ 'addon_id' ];
								$data_sub[ $key2 ][ 'addon' ] 					  = $osd[ 'addon' ];
								$data_sub[ $key2 ][ 'qty' ] 						  = $osd[ 'qty' ];
								$data_sub[ $key2 ][ 'item_status' ] 		  = $osd[ 'item_status' ];
								$data_sub[ $key2 ][ 'kitchen_id' ] 			  = $osd[ 'kitchen_id' ];
								$data_sub[ $key2 ][ 'kitchen_name' ] 		  = $osd[ 'kitchen_name' ];
								$data_sub[ $key2 ][ 'size' ] 			        = $osd[ 'size' ];
								$data_sub[ $key2 ][ 'item_description' ]  = $osd[ 'item_description' ];
								$data_sub[ $key2 ][ 'status_color' ]      = $status_color;
							}
							$data_main[ $key1 ][ 'sub_items' ] = $data_sub;
						}
					}
				}
			}
			return $data_main;
		}
		return false;
	}

	function ClientId_By_Mobile( $contact_no = '' ) {
		$data = array();
		$DbExt = new DbExt;

		//$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='".$contact_no."'AND status='active'";
		$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $key => $value ) {
				if ( isset( $value[ 'client_id' ] ) ) {
					return $value[ 'client_id' ];
				}
			}
		}
		return false;
	}

	function getCustomerAddress( $clients_id = '' ) {
		$data = array();
		$DbExt = new DbExt;
		//$stmt = "SELECT * FROM {{client}} WHERE contact_phone ='" . $contact_no . "' AND status ='active' AND merchant_id='" . $mer . "'";
		$stmt = "SELECT * FROM {{client}} WHERE client_id ='" . $clients_id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $key => $value ) {
				if ( isset( $value[ 'client_id' ] ) ) {
					$client_address = "SELECT * FROM {{order_delivery_address}} WHERE client_id ='" . $value[ 'client_id' ] . "'";
					if ( $client = $DbExt->rst( $client_address ) ) {
						if ( is_array( $client ) ) {
							foreach ( $client as $k => $v ) {
								$data[ $k ][ 'id' ] = $v[ 'id' ];
								$data[ $k ][ 'client_id' ] = $v[ 'client_id' ];
								$data[ $k ][ 'first_name' ] = $value[ 'first_name' ];
								$data[ $k ][ 'last_name' ] = $value[ 'last_name' ];
								$data[ $k ][ 'contact_phone' ] = $value[ 'contact_phone' ];
								$data[ $k ][ 'email_address' ] = $value[ 'email_address' ];
								$data[ $k ][ 'contact_phone' ] = $value[ 'contact_phone' ];
								$data[ $k ][ 'street' ] = $v[ 'street' ];
								$data[ $k ][ 'city' ] = $v[ 'city' ];
								$data[ $k ][ 'state' ] = $v[ 'state' ];
								$data[ $k ][ 'location_name' ] = $v[ 'location_name' ];
								$data[ $k ][ 'country_code' ] = $v[ 'country_code' ];
								$data[ $k ][ 'zipcode' ] = $v[ 'zipcode' ];
							}
							return $data;
						}
					}
				}
				$data[ $key ][ 'id' ] = "";
				$data[ $key ][ 'client_id' ] = $value[ 'client_id' ];
				$data[ $key ][ 'first_name' ] = $value[ 'first_name' ];
				$data[ $key ][ 'last_name' ] = $value[ 'last_name' ];
				$data[ $key ][ 'contact_phone' ] = $value[ 'contact_phone' ];
				$data[ $key ][ 'email_address' ] = $value[ 'email_address' ];
				$data[ $key ][ 'street' ] = $value[ 'street' ];
				$data[ $key ][ 'city' ] = $value[ 'city' ];
				$data[ $key ][ 'state' ] = $value[ 'state' ];
				$data[ $key ][ 'location_name' ] = $value[ 'location_name' ];
				$data[ $key ][ 'country_code' ] = $value[ 'country_code' ];
				$data[ $key ][ 'zipcode' ] = $value[ 'zipcode' ];
			}
			return $data;
		}
	}

	function viewSuspendItems( $mer_id = '', $client_id = '' ) {
		$DbExt = new DbExt;
		$data = array();
		$order = array();
		$client = array();
		$stmt = "select * from  {{suspendorder}} where merchant_id='$mer_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $key => $v ) {
				$data[ $key ][ 'order_id' ] = $v[ 'order_id' ];
				$data[ $key ][ 'table_id' ] = $v[ 'table_id' ];
				$data[ $key ][ 'order_type' ] = $v[ 'order_type' ];
				$data[ $key ][ 'client' ] = $this->clientIdName( $v[ 'client_id' ] );
				$data[ $key ][ 'total_items' ] = $this->orderQty( $v[ 'order_id' ] );
				$data[ $key ][ 'customer_addr' ] = $v[ 'customer_addr' ];
				$data[ $key ][ 'customer_phone' ] = $v[ 'customer_phone' ];
			}
		}
		return $data;
	}

	function clientIdName( $client = '' ) {
		$DbExt = new DbExt;
		$stmt2 = "select first_name,contact_phone,email_address from  {{client}} where client_id='$client'";
		if ( $res2 = $DbExt->rst( $stmt2 ) ) {
			return $res2;
		}
	}

	function orderQty( $qty = '' ) {
		$DbExt = new DbExt;
		$stmt3 = "select max(subtotal),sum(qty) from  {{suspend_item}} where   order_id='$qty'";
		if ( $res3 = $DbExt->rst( $stmt3 ) ) {
			return $res3;
		}
	}

	function getCountryCodeFromMerchant( $id = '' ) {
		$DbExt = new DbExt;
		$stmt = "select * from {{merchant}} where merchant_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function getCountryCodeName( $id = '' ) {
		$DbExt = new DbExt;
		$stmt = "select * from {{country_master}} where country_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function getMerchantItemSequenceID() {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantId();
		$stmt = "SELECT * FROM {{merchant_item_sequence}} WHERE merchant_id='$mer_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}





	function getStoreOrderID( $type = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantId();
		$stmt = "SELECT COUNT(order_id)  FROM {{order}} WHERE merchant_id='$mer_id' and trans_type='$type'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function CookingRec( $list = true )
	{
		//$lists[] = 'Please select';
		//$lists;
		$lists['-1']="Select Cooking Recipe";

		$DbExt = new DbExt;
		$mer_id = $this->getMerchantId();
		//$stmt = "SELECT id,receipee_name FROM {{cooking_rec}} WHERE merchant_id ='$mer_id' ORDER BY receipee_name ASC";
		$stmt = "SELECT id,CONCAT_WS(' - ', receipee_name, unit_name) as receipee_name FROM {{cooking_rec}} as cr left join {{unit_master}} as um on cr.unit_master_id=um.unit_master_id WHERE cr.merchant_id ='$mer_id' ORDER BY receipee_name ASC";

		if ( $res = $DbExt->rst( $stmt ) )
		{
			if ( $list )
			{

				foreach ( $res as $val )
				{
					$lists[ $val[ 'id' ] ] = ucwords( $val[ 'receipee_name' ] );
				}
				return $lists;
			}
			return $res;
		}
		return false;
	}
	function CookingRec_list( $list = true )
	{
		//$lists[] = 'Please select';
		$lists;
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantId();
		//$stmt = "SELECT id,receipee_name FROM {{cooking_rec}} WHERE merchant_id ='$mer_id' ORDER BY receipee_name ASC";
		$stmt = "SELECT id,CONCAT_WS(' - ', receipee_name, unit_name) as receipee_name FROM {{cooking_rec}} as cr left join {{unit_master}} as um on cr.unit_master_id=um.unit_master_id WHERE cr.merchant_id ='$mer_id' ORDER BY receipee_name ASC";

		if ( $res = $DbExt->rst( $stmt ) )
		{
			if ( $list )
			{
				foreach ( $res as $val )
				{
					$lists[ $val[ 'receipee_name' ] ] = $val[ 'id' ];
				}
				return $lists;
			}
			return $res;
		}
		return false;
	}

	public function get_Nutrition_Json_Data($ingred_val,$units_val,$qty_val)
	{
		$mer_id = $this->getMerchantId();
		$DbExt = new DbExt;

		$data_feed[] = '';

		$stmt = "SELECT * FROM  {{ingredients}}  WHERE merchant_id='$mer_id' AND ingredients_id='$ingred_val'";
		//$stmt = "SELECT * FROM  {{ingredients}}  WHERE merchant_id='$mer_id' AND ingredients_id='280'";
		if($res=$DbExt->rst($stmt))
		{
			$data_feed['ingredients']= $res[0];
			//return $res[0];
			//$stmt_1 = "SELECT * FROM  {{unit_master}}  WHERE merchant_id='$mer_id' AND unit_category_id='".$res[0]['unit_id']."'";
			$stmt_1 = "SELECT * FROM  {{unit_master}}  WHERE merchant_id='$mer_id' AND unit_master_id='$units_val' AND unit_category_id='".$res[0]['unit_id']."'";

			if($res_1=$DbExt->rst($stmt_1))
			{
				$data_feed['unit_master']= $res_1[0];
				//return $res_1;
			}
			return $data_feed;
		}
		return false;
	}
	public function getUnitList( $id )
	{
		$data_feed[] = '';
		$mer_id = $this->getMerchantId();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM  {{unit_master}}  WHERE merchant_id='$mer_id' AND unit_category_id='" . $id . "'";

		if ( $res = $DbExt->rst( $stmt ) )
		{
			foreach ( $res as $val )
			{
				$data_feed[ $val[ 'unit_master_id' ] ] = $val[ 'unit_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getShortCode( $id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{unit_category_master}} WHERE unit_category_id='" . $id . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				return $val[ 'unit_category_shortcode' ];
			}
		}
		return false;
	}

	/*function Available_Stock_Qty_By_ID( $ingredient_id ) {
		$merchant_id = $this->getMerchantId();

		$DbExt = new DbExt;
		$stmt = "SELECT item_json FROM  {{stock_entry}}  WHERE merchant_id='$merchant_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$qty_value = 0;
			foreach ( $res as $key => $value ) {
				foreach ( json_decode( $value[ 'item_json' ], true ) as $key_1 => $value_1 ) {
					if ( $value_1[ 'ingredients' ] == $ingredient_id ) {
						if ( isset( $value_1[ 'base_qty' ] ) ) {
							$qty_value = number_format( $qty_value, 8 ) + number_format( $value_1[ 'base_qty' ], 8 );
						}
					}
				}
			}
			return $qty_value;
		}
		return false;
	}*/



	function getUnitListtypes( $id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{unit_category_master}} WHERE unit_category_id='" . $id . "'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				//return $val['unit_category_name'];
				return $val[ 'unit_category_shortcode' ];
			}
		}
		return false;
	}
	public
	function getTotalQty( $ing_id = '' ) {
		$mer_id = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{stock_entry}}   WHERE  merchant_id=$mer_id ";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function getUsedOrder() {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select * from {{order}} where  merchant_id='$mer_id' and order_id='232'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
	}

	function getCookingRecId( $id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select * from {{item}} where  merchant_id='$mer_id' and item_id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function getCookingRecJson( $id ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select * from {{cooking_rec}} where  merchant_id='$mer_id' and id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
	}

	function getCookingRecJson1990( $id ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select ingridents_json from {{cooking_rec}} where  merchant_id='$mer_id' and id='$id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
	}

	function getCookingJsonFromOrder() {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select * from {{order}} where  merchant_id='$mer_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
	}

	function getSubItemPrice( $sub_item_id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			if ( $res[ 0 ][ 'non_taxable' ] == 2 ) {
				return $res[ 0 ][ 'price' ];
			} else {
				$tax = Yii::app()->functions->getOption( 'merchant_tax', $mer_id );
				if ( isset( $tax ) && isset( $res[ 0 ][ 'price' ] ) ) {
					$addon_tax = ( $res[ 0 ][ 'price' ] * $tax ) / 100;
					return prettyFormat( $addon_tax + $res[ 0 ][ 'price' ] );
				}
			}
		}
	}

	function checkTaxableSubItem( $sub_item_id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ][ 'non_taxable' ];
			/* if ($res[0]['non_taxable'] == 2) {
				 $image.= $res[0]['non_taxable'];
				 return $image;
			 } else {
				 $image1.= $res[0]['non_taxable'];
				 return $image1;
				}*/
			}
		}

		function getSubItemCategory( $sub_item_id = '' ) {
			$DbExt = new DbExt;
			$mer_id = $this->getMerchantID();
			$stmt = "SELECT * FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
			if ( $res = $DbExt->rst( $stmt ) ) {
				return json_decode( $res[ 0 ][ 'category' ] );
			}
		}

		function getSubItemCategoryName( $subcat_id = '' ) {
			$DbExt = new DbExt;
			$mer_id = $this->getMerchantID();
			$stmt = "SELECT * FROM {{subcategory}} WHERE merchant_id='$mer_id' AND subcat_id='$subcat_id'";
			if ( $res = $DbExt->rst( $stmt ) ) {
				return ( $res[ 0 ] );
			}
		}

		function getSubItemTax( $sub_item_id = '' ) {
			$DbExt = new DbExt;
			$mer_id = $this->getMerchantID();
			$stmt = "SELECT non_taxable FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
			if ( $res = $DbExt->rst( $stmt ) ) {
				if ( isset( $res[ 0 ][ 'non_taxable' ] ) ) {
					if ( $res[ 0 ][ 'non_taxable' ] == 2 ) {}
				}
		}
	}

	function getCookingRecipeeForAddonItemId( $item_id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT cooking_rec FROM {{item}} WHERE merchant_id='$mer_id' AND item_id='$item_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
	}

	function getCookingRecipeeForItemId( $item_id = '' ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT cooking_rec,ingredients FROM {{item}} WHERE merchant_id='$mer_id' AND item_id='$item_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return FALSE;
	}

	/*function getKitchenAllocationId( $kitchen_allocation_id ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select kitchen_master_id from {{kitchen_allocation}} where merchant_id='$mer_id' AND kitchen_allocation_id = '$kitchen_allocation_id' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ][ 'kitchen_master_id' ];
		}
		return false;
	}*/

	function getchefAllocateKitchenID( $chef_id = '' )
	{
		$DbExt = new DbExt;
		$kitchen_ids = array();

		$mer_id = $this->getMerchantID();
		$stmt = "SELECT kitchen_master_id FROM {{kitchen_master}} WHERE merchant_id='$mer_id' AND chef_id = '$chef_id' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) )
		{
			//return $res[0]['kitchen_allocation_id'];
			foreach ($res as $key => $aValue )
			{
				$kitchen_ids[$key] = $aValue['kitchen_master_id'];
			}
			return $kitchen_ids;
		}
		return false;
	}

	function getchefKitchenMasterID( $chef_id = '' )
	{
		$DbExt = new DbExt;
		$kitchen_ids = array();

		$mer_id = $this->getMerchantID();
		$stmt = "SELECT kitchen_master_id,chef_id FROM {{kitchen_master}} WHERE merchant_id='$mer_id' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) )
		{
			//return $res[0]['kitchen_allocation_id'];
			foreach ($res as $key => $aValue )
			{
				if(is_array(json_decode($aValue['chef_id'])))
				{
					if(in_array($chef_id,json_decode($aValue['chef_id'])))
					{
						array_push($kitchen_ids,$aValue['kitchen_master_id']);
					}
				}
			}
			return $kitchen_ids[0];
		}
		return false;
	}

	function getfooditemdatabyname( $list = true )
	{
		//$lists[] = 'Select FoodItem';
		$lists;
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{item}}  where merchant_id='$mer_id' AND fooditem_dish_type='Regular' AND status='publish' ORDER BY item_name ASC";
		if ( $res = $DbExt->rst( $stmt ) )
		{
			if ( $list )
			{
				foreach ( $res as $val )
				{
					$lists[ $val[ 'item_id' ] ] = ucwords( $val[ 'item_name' ] );
				}
				return $lists;
			}
			return $res;
		}
		return false;
	}

	function getKitchenAllocationName( $list = true )
	{
		//$lists[] = 'Please select';
		$lists;
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{kitchen_master}}  where merchant_id='$mer_id' AND status='publish' ORDER BY kitchen_master_id ASC";
		if ( $res = $DbExt->rst( $stmt ) )
		{
			if ( $list )
			{
				foreach ( $res as $val )
				{
					$lists[ $val[ 'kitchen_master_id' ] ] = ucwords( $val[ 'kitchen_name' ] );
				}
				return $lists;
			}
			return $res;
		}
		return false;
	}

	/*function getKitchenAllocationChefID( $kitchen_master_id ) {
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "select chef_id from {{kitchen_allocation}} where merchant_id = '$mer_id' AND kitchen_master_id = '$kitchen_master_id' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}*/

	function getVendorList( $id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{vendor_master}}  WHERE  vendor_id='" . $id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				return $val[ 'vendor_fname' ] . ' ' . $val[ 'vendor_lname' ];
			}
		}
		return false;
	}

	function getUnitshortcode( $id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{unit_master}} WHERE unit_master_id='" . $id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				return $val[ 'unit_shortcod' ];
			}
		}
		return false;
	}

	function getBasicUnitName( $id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{unit_master}} WHERE unit_master_id='" . $id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				return $this->getShortCode( $val[ 'unit_category_id' ] );
			}
		}
		return false;
	}

	function getItemUnitName( $id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{unit_master}} WHERE unit_master_id='" . $id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				return $val[ 'unit_shortcod' ];
			}
		}
		return false;
	}

	function getIngredientsname( $id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{ingredients}}  WHERE ingredients_id= " . FunctionsV3::q( $id ) . " ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				return $val[ 'ingredients_name' ];
			}
		}
		return false;
	}

	function useStockList( $ingredients_id ) {
		$data_feed[] = '';
		$DbExt = new DbExt;
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT ingridents_json FROM {{cooking_rec}}  where merchant_id='$mer_id'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}

	function getPaymentTermsMasterList() {
		return array( '0' => "DD", '1' => "MM", '2' => "YY" );
	}

	function getFloorCategory1( $cat_id = '' ) {
		$mer = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT floor_name,floor_id FROM {{floorcategory}} WHERE  floor_id='" . $cat_id . "' and merchant_id='" . $mer . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getFloorCategoryShortList( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT floor_name,floor_id FROM {{floorcategory}}  WHERE  merchant_id='" . $merchant_id . "' and status='publish' ORDER BY sequence";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}

	function getFloorCategoryList( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT floor_name,floor_id FROM {{floorcategory}} WHERE merchant_id='" . $merchant_id . "' and status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'floor_id' ] ] = $val[ 'floor_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getWaiterId() {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT waiter_id,waiter_name FROM {{waiter}}";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'waiter_id' ] ] = $val[ 'waiter_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getWaiterNamePOS() {
		$lists[ 0 ] = 'Waiter Not Found';
		$DbExt = new DbExt;
		$stmt = "SELECT staff_mgmt_id as waiter_id,concat(staff_first_name,' ',staff_last_name)as waiter_name FROM mt_staff_mgmt where merchant_id='" . $this->getMerchantID() . "' and staff_cat_id=(SELECT staff_cat_id FROM mt_staff_category where staff_cat_name='Waiter' and merchant_id='" . $this->getMerchantID() . "') and status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$lists = '';
			foreach ( $res as $val ) {
				$lists[ $val[ 'waiter_id' ] ] = ucwords( $val[ 'waiter_name' ] );
			}
		}
		return $lists;
	}

	function getDiscountType( $list = true ) {
		return array( "1" => "Percentage (%)", "2" => "Amount", "3" => "Voucher" );
	}

	function getCountryCode() {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{location_countries}}";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'shortcode' ] ] = $val[ 'phonecode' ] . '-' . $val[ 'shortcode' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getCountryId() {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT country_name,country_id FROM {{country_master}} WHERE status='active'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'country_id' ] ] = $val[ 'country_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getCountryName( $countrty_code ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT country_name,country_id FROM {{country_master}}  WHERE status='active' AND LOWER(country_short_code) = '$countrty_code'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getStateId( $id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT state_name,state_id FROM {{state_master}} WHERE country_id='$id' and status='active'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'state_id' ] ] = $val[ 'state_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getUnitId( $id = '' ) {
		$merchant_id = $this->getMerchantID();
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT unit_id FROM  {{ingredients}} WHERE merchant_id='$merchant_id' AND ingredients_id='$id'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data[ $val[ 'unit_id' ] ] = $this->getUnitList( $val[ 'unit_id' ] );
			}
			return $data;
		}
		return false;
	}



	function getCityId( $id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT city_name,city_id FROM {{city_master}} WHERE state_id='$id' and status='active'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'city_id' ] ] = $val[ 'city_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getFloorTableDataItem( $id = '' ) {
		$merchant_id = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT  FC.merchant_id,FC.floor_id, FC.floor_name, FD.floor_json_details,FC.status,FC.floor_description, FD.date_created FROM  {{floorcategory}} as FC  JOIN {{floordata}} AS FD ON FD.floor_category_id = FC.floor_id where FD.id = '$id' AND  FC.merchant_id ='$merchant_id' AND FC.status='publish' ORDER BY FD.floor_category_id DESC";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}



	function getStoreNameForStockEntry( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT store_id,store_name FROM {{store_mgmt}} WHERE merchant_id='" . $merchant_id . "' AND status='publish'";

		if ( $res = $DbExt->rst( $stmt ) ) {

			foreach ( $res as $val ) {
				$data_feed[$val['store_id']] = $val['store_name'];
			}
			return $data_feed;
		}
		return array(0 => "Please add store" );
	}

	function getStoreNameStockEntry( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT store_id,store_name FROM {{store_mgmt}} WHERE merchant_id='" . $merchant_id . "' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'store_id' ] ] = $val[ 'store_name' ];
			}
			return $data_feed;
		}
		return array(0 => "Please add store" );
	}

	function getVendorNameForStockEntry( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT vendor_id,vendor_fname,vendor_lname FROM {{vendor_master}} WHERE merchant_id='" . $merchant_id . "' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$data_feed[""] = "Select Vendor";

			foreach ( $res as $val ) {
				$data_feed[ $val['vendor_id'] ] = $val['vendor_fname'].' '.$val['vendor_lname'];
			}
			return $data_feed;
		}
		return array( 0 => "Please add Vendor Name " );
	}

	function getRequiredValDataFunction( $index = '' ) {
		$html = '';
		$html .= '<select class=form-control name=\'require_val[]\' id=\'require_chk_' . $index . '\' data-validation=\'required\'>';
		$html .= '<option value=\'1\' selected=\'true\'>Optional</option>';
		$html .= '<option value=\'2\'>Mandatory</option>';
		$html .= '</select>';
		return $this->details = $html;
	}

	function getIngredientsForStockEntry( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT ingredients_name,ingredients_id FROM {{ingredients}} WHERE merchant_id='" . $merchant_id . "' AND status='publish' AND stock_status='0' ORDER BY ingredients_name ASC";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'ingredients_name' ] ] = $val[ 'ingredients_id' ];
			}
			return $data_feed;
		}
		return array(
			0 => "Please add Item" );
	}

	function getVendorDataWithPaymentTerms($vendor_id) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT payment.terms_name,payment.terms_type,payment.terms_duration FROM {{vendor_master}} as vendor left join {{payment_terms_master}} as payment On vendor.vendor_payment_terms=payment.terms_id Where vendor.vendor_id=$vendor_id";

		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[0];
		}

	}

	function getIngredientsStockEntry( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT ingredients_name,unit_id FROM {{ingredients}} WHERE merchant_id='" . $merchant_id . "' AND status='publish' AND stock_status='0'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'ingredients_id' ] ] = $val[ 'ingredients_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getIngredientsEntry( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT ingredients_name,ingredients_id FROM {{ingredients}} WHERE  merchant_id='" . $merchant_id . "' AND status='publish' AND stock_status='0'  ORDER BY ingredients_name ASC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'ingredients_id' ] ] = $val[ 'ingredients_name' ];
			}
			return $data_feed;
		}
		return array( 0 => "Please add Item" );
	}

	function getUnitIngredients( $Unit_Id = '', $merchant_id = '' ) {
		$unit_cat_id;
		$data_feed_1;
		$DbExt_1 = new DbExt;
		$stmt_1 = "SELECT unit_category_id FROM {{unit_master}} WHERE merchant_id='" . $merchant_id . "'and unit_master_id='" . $Unit_Id . "' AND status='publish'";
		if ( $res_1 = $DbExt_1->rst( $stmt_1 ) ) {
			foreach ( $res_1 as $val_1 ) {
				$unit_cat_id = $val_1[ "unit_category_id" ];
				$data_feed_2;
				$DbExt_2 = new DbExt;
				$stmt = "SELECT unit_name,unit_master_id FROM {{unit_master}} WHERE merchant_id='" . $merchant_id . "' AND unit_category_id='" . $unit_cat_id . "'and status='publish'";
				if ( $res_2 = $DbExt_2->rst( $stmt ) ) {
					foreach ( $res_2 as $val_2 ) {
						$data_feed_2[ $val_2[ 'unit_master_id' ] ] = $val_2[ 'unit_name' ];
					}
					return $data_feed_2;
				}
			}
			return $data_feed_1;
		}
		return false;
	}

	function getCatId( $ingredients_id, $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT unit_id FROM {{ingredients}} WHERE merchant_id='" . $merchant_id . "' AND ingredients_id='" . $ingredients_id . "' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed = $val[ 'unit_id' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getUnitTypesData( $unit_Id, $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT unit_name,unit_master_id FROM {{unit_master}} WHERE merchant_id='" . $merchant_id . "' AND unit_category_id='" . $unit_Id . "'and status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'unit_master_id' ] ] = $val[ 'unit_name' ];
			}
			return $data_feed;
		}
		return false;
	}
	public function getForTaxType( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT tax_master_id,tax_master_name,tax_master_type,amount FROM {{tax_master}} WHERE merchant_id='" . $merchant_id . "' AND status='publish' ORDER BY tax_master_id DESC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'amount' ] . ' ' . $val[ 'tax_master_type' ] ] = $val[ 'tax_master_name' ] . '(' . $val[ 'tax_master_type' ] . ' ' . $val[ 'amount' ] . ' )';
			}
			return $data_feed;
		}
		return FALSE;
	}

	function getUnitforIngredients( $merchant_id = '', $index = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT unit_name,unit_master_id FROM {{unit_master}} WHERE  merchant_id='" . $merchant_id . "' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$html = '';
			$html .= '<select class=form-control valid name=\'units[]\' id=\'units' . $index . '\'>';
			$html .= '<option selected=\'true\' disabled=\'disabled\'>Select Unit </option>';
			$html .= '</select>';
			return $html;
		}
		return 'Plase add unit';
	}

	function getUnitCategoryIngredients( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		//$stmt = "SELECT unit_category_name,unit_category_id FROM {{unit_category_master}} WHERE merchant_id='" . $merchant_id . "' AND status='publish'";
		$stmt = "SELECT unit_category_name,unit_category_id FROM {{unit_category_master}} WHERE status='publish'";

		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'unit_category_id' ] ] = $val[ 'unit_category_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getUnitCategoryAll() {
		$merchant_id = ( array )Yii::app()->functions->getMerchantId();
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT unit_category_name,unit_category_id FROM {{unit_category_master}} WHERE merchant_id='" . $merchant_id[ 0 ] . "'  AND   status in ('publish','published')";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'unit_category_id' ] ] = $val[ 'unit_category_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getTaxType( $merchant_id = '', $count = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT tax_master_name,tax_master_id,tax_master_type,amount FROM {{tax_master}} WHERE  merchant_id='" . $merchant_id . "' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$i = 0;
			$html = '';
			$html .= '<select class=form-control valid onchange="item_change(' . $count . ')" name="tax_master_name[]" id="tax_master_name' . $count . '">';
			foreach ( $res as $val ) {
				if ( $val[ 'amount' ] == 0 ) {
					$html .= '<option value="' . $val[ 'amount' ] . ' ' . $val[ 'tax_master_type' ] . '" selected>' . $val[ 'tax_master_name' ] . '(' . $val[ 'tax_master_type' ] . ' ' . $val[ 'amount' ] . ') </option>';
				} else {
					$html .= '<option value="' . $val[ 'amount' ] . ' ' . $val[ 'tax_master_type' ] . '">' . $val[ 'tax_master_name' ] . '(' . $val[ 'tax_master_type' ] . ' ' . $val[ 'amount' ] . ') </option>';
				}
			}
			$html .= '</select>';
			return $this->details = $html;
		}
		return false;
	}

	function getotherchargesType( $merchant_id = '') {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = " SELECT other_charges_id,other_charges_name FROM {{other_charges}} WHERE  merchant_id='" . $merchant_id . "' and status='publish' ORDER BY other_charges_id ASC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val['other_charges_id']] = $val[ 'other_charges_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getFloorId( $merchant_id = '', $floor_name = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT floor_id,floor_name FROM {{floorcategory}} WHERE  merchant_id='" . $merchant_id . "' AND floor_name='" . $floor_name . "' AND status ='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
	}

	function getFloorTableData( $merchant_id = '', $floor_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = " SELECT floor_json_details FROM {{floordata}} WHERE  merchant_id='" . $merchant_id . "' AND floor_category_id='" . $floor_id . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
	}

	function getOrderableData( $merchant_id = '', $floor_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;

		$stmt = "SELECT o.order_id,o.merchant_id,o.client_id,o.dinein_table_number,o.dinein_number_of_guest,o.date_created FROM {{order}} as o  WHERE o.dinein_floor_id='$floor_id' AND o.merchant_id='$merchant_id' AND cast(o.date_created as date) = cast(DATE(NOW()) as date) group by o.order_id";

		if ( $res = $DbExt->rst( $stmt ) ) {
			if ( is_array( $res ) ) {
				return $res;
			}
		}
	}

	function getDineinOrder( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT ot.order_id,ot.client_id,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id WHERE ot.merchant_id='" . $merchant_id . "' and ot.status='Pending' AND ot.trans_type ='dinein' group by ot.order_id order by ot.order_id DESC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			if ( is_array( $res ) ) {
				return $res;
			}
		}
	}



	function getOtherChargesForTaxType($merchant_id='') {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT other_charges_id,other_charges_name FROM {{other_charges}}  WHERE  merchant_id='" . $merchant_id . "' AND status='publish' ORDER BY other_charges_id ASC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[$val['other_charges_id']] = $val['other_charges_name'];
			}
			return $data_feed;
		}
		return false;
	}

	function getOtherChargesName($merchant_id='',$id) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT other_charges_id,other_charges_name FROM {{other_charges}}  WHERE  merchant_id='" . $merchant_id . "' AND other_charges_id='".$id."' AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed = $val['other_charges_name'];
			}
			return $data_feed;
		}
		return false;
	}



	function getStockTypeForAll() {
		return array( '1' => "Percentage %", '2' => " Flat Amount A" );
	}

	function getPaymentForVendorTermsList( $merchant_id = '' ) {
		$data_feed;
		$DbExt = new DbExt;
		$stmt = "SELECT terms_name,terms_id FROM {{payment_terms_master}} WHERE merchant_id='" . $merchant_id . "'AND status='publish'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$data_feed[ $val[ 'terms_id' ] ] = $val[ 'terms_name' ];
			}
			return $data_feed;
		}
		return false;
	}

	function getPaymentTermMasterListSort( $merchant_id = '' ) {
		$data_feed;
		$stmt = "SELECT * FROM {{payment_terms_master}} WHERE merchant_id='" . $merchant_id . "'ORDER BY sequence ASC ";
		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();
		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			if ( $this->data == "list" ) {
				foreach ( $rows as $val ) {
					$data_feed[ $val[ 'terms_id' ] ] = $val[ 'terms_name' ];
				}
				return $data_feed;
			} else return $rows;
		}
		return false;
	}

	function getStoreManagnmentList( $merchant_id = '' ) {
		$data_feed;
		$stmt = "SELECT * FROM {{store_mgmt}} WHERE merchant_id='" . $merchant_id . "'ORDER BY sequence ASC ";
		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();
		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			if ( $this->data == "list" ) {
				foreach ( $rows as $val ) {
					$data_feed[ $val[ 'store_id' ] ] = $val[ 'store_name' ];
				}
				return $data_feed;
			} else return $rows;
		}
		return false;
	}

	function getStockEntryListForSort( $merchant_id = '' ) {
		$data_feed;
		$stmt = "SELECT * FROM {{stock_entry}} WHERE merchant_id='" . $merchant_id . "'ORDER BY sequence ASC ";
		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();
		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			if ( $this->data == "list" ) {
				foreach ( $rows as $val ) {
					$data_feed[ $val[ 'stock_entry_id' ] ] = $val[ 'vendor_bill_no' ];
				}
				return $data_feed;
			} else return $rows;
		}
		return false;
	}

	function getStockEntry( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{stock_entry}} WHERE stock_entry_id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY stock_entry_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getWastageDataId( $id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{wastage}} WHERE id='" . $id . "'AND merchant_id='$mid'ORDER BY id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getCookingRec( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{cooking_rec}}  WHERE id='" . $cat_id . "' AND merchant_id='$mid' ORDER BY id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[0];
		}
		return false;
	}

	function getStoreManagnment( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{store_mgmt}} WHERE store_id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY store_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getVendorMaster( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{vendor_master}} WHERE vendor_id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY vendor_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getPaymentTermsMaster( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{payment_terms_master}} WHERE terms_id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY terms_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getStaffManagnment( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{staff_mgmt}} WHERE staff_mgmt_id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY staff_mgmt_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	public
	function getCheflist( $chef_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{chef}} WHERE chef_id='" . $chef_id . "'AND merchant_id='$mid'ORDER BY chef_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	public
	function getWaiterList( $waiter_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{waiter}} WHERE waiter_id='" . $waiter_id . "'AND merchant_id='$mid'ORDER BY waiter_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}
	public
	function getAllWaiter() {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{waiter}} WHERE merchant_id='$mid'ORDER BY waiter_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}

	function getCategory3( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{floorcategory}} WHERE floor_id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY floor_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getCategory4( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{cooking_rec}} WHERE id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getAllCountry( $cat_id = '' ) {
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{country_master}} WHERE country_id='" . $cat_id . "'ORDER BY country_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getAllState( $cat_id = '' ) {
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{state_master}} WHERE state_id='" . $cat_id . "'ORDER BY state_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getAllCity( $cat_id = '' ) {
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{city_master}} WHERE city_id='" . $cat_id . "'ORDER BY state_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getStaffCategory( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{staff_category}} WHERE staff_cat_id='" . $cat_id . "'AND merchant_id='$mid'ORDER BY staff_cat_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getKitchenMaster( $id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{kitchen_master}} WHERE kitchen_master_id='" . $id . "' AND merchant_id='$mid' ORDER BY kitchen_master_id DESC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getChefId( $item_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT chef_id FROM {{item}} WHERE item_id='" . $item_id . "' AND merchant_id='" . $mid . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function get_kitchen_allocation_id( $item_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT kitchen_allocation_id FROM {{item}} WHERE item_id='" . $item_id . "' AND merchant_id='" . $mid . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function get_order_detail_record( $updated_order_id, $client_id, $item_id ) {
		$DbExt = new DbExt;
		if ( $item_id == 0 ) {
			$stmt = "SELECT id,order_id,client_id,item_id,item_name,order_notes,normal_price,discounted_price,size,qty,cooking_ref,addon,ingredients,non_taxable FROM {{order_details}} WHERE order_id='" . $updated_order_id . "' AND client_id='" . $client_id . "'";
		} else {
			$stmt = "SELECT id,order_id,client_id,item_id,item_name,order_notes,normal_price,discounted_price,size,qty,cooking_ref,addon,ingredients,non_taxable FROM {{order_details}} WHERE order_id='" . $updated_order_id . "' AND client_id='" . $client_id . "' AND item_id='" . $item_id . "'";
		}
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}



	function getTableAllocation( $table_allocation_id ) {
		$mid = $this->getMerchantID( $id = '' );
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{floordata}} WHERE id='" . $table_allocation_id . "' AND merchant_id='" . $mid . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	/*function getKitchenAllocation( $kitchen_allocation_id ) {
		$mid = $this->getMerchantID( $id = '' );
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{kitchen_allocation}} WHERE kitchen_allocation_id='" . $kitchen_allocation_id . "' AND merchant_id='" . $mid . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}*/

	function getchefNameInKitchenScreen( $chef_id ) {
		$mid = $this->getMerchantID( $id = '' );
		$DbExt = new DbExt;
		$stmt = "SELECT chef_name FROM {{chef}} WHERE chef_id='" . $chef_id . "' AND merchant_id='" . $mid . "'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getTaxMaster( $id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{tax_master}} WHERE tax_master_id='" . $id . "' AND merchant_id='$mid' ORDER BY tax_master_id DESC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getothercharges( $id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{other_charges}} WHERE other_charges_id='" . $id . "'AND merchant_id='$mid'ORDER BY other_charges_id DESC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getFoodItemCookingList() {
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM {{item}} where merchant_id=1 ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res;
		}
		return false;
	}

	function getFoodItemCookingReceipee( $merchant_id = '' ) {
		$where = '';
		if ( is_numeric( $merchant_id ) ) {
			$where = " WHERE merchant_id=" . $this->q( $merchant_id ) . "";
		}
		$data_feed;
		$stmt = "SELECT * FROM {{item}} $where ORDER BY sequence ASC ";
		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();
		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			if ( $this->data == "list" ) {
				foreach ( $rows as $val ) {
					$data_feed[ $val[ 'item_id' ] ] = json_decode( $val[ 'cooking_rec' ] );
				}
				return $data_feed;
			} else return $rows;
		}
		return false;
	}

	function getUnitMaster( $cat_id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT * FROM  {{unit_master}}  WHERE  unit_master_id='" . $cat_id . "'  AND  merchant_id='$mid' ORDER BY unit_category_id DESC";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getCookingRecipeeIdForRemainingQty( $id = '' ) {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT id,ingridents_json FROM {{cooking_rec}} WHERE merchant_id='$mid'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			$item_json = array();
			foreach ( $res as $key => $value ) {
				$item_json[ $value[ 'id' ] ] = isset( $value[ 'ingridents_json' ] ) ? ( array )json_decode( $value[ 'ingridents_json' ] ) : false;
			}
			$result = array();
			$x = 0;
			foreach ( $item_json as $key => $value ) {
				foreach ( $value as $k2 => $v2 ) {
					$result[ $key ][] = $v2->ingredients;
					$x++;
				}
			}
			$mu_qty = array();
			foreach ( $result as $key => $aValue ) {
				foreach ( $aValue as $value ) {
					if ( $value == $id ) {
						$mu_qty[] = $key;
					} else {}
				}
			}
			return $mu_qty;
		}
		return false;
	}

	function getIngridentsPosSettings() {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT option_value FROM {{option}} WHERE merchant_id='$mid' and option_name='merchant_ingridents_pos_setings'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getIngridentsSettings() {
		$mid = $this->getMerchantID();
		$DbExt = new DbExt;
		$stmt = "SELECT option_value FROM {{option}} WHERE merchant_id='$mid' and option_name='merchant_ingridents_setings'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return $res[ 0 ];
		}
		return false;
	}

	function getVendorMasterSort( $merchant_id = '' ) {
		$data_feed;
		$stmt = "SELECT * FROM {{vendor_master}} WHERE merchant_id='" . $merchant_id . "'ORDER BY sequence ASC ";
		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();
		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			if ( $this->data == "list" ) {
				foreach ( $rows as $val ) {
					$data_feed[ $val[ 'vendor_id' ] ] = $val[ 'vendor_fname' ];
				}
				return $data_feed;
			} else return $rows;
		}
		return false;
	}

	function getUnitMasterList( $merchant_id = '' ) {
		$data_feed;
		$stmt = "SELECT * FROM {{unit_master}} WHERE merchant_id='" . $merchant_id . "' ORDER BY sequence ASC";
		$connection = Yii::app()->db;
		$rows = $connection->createCommand( $stmt )->queryAll();
		if ( is_array( $rows ) && count( $rows ) >= 1 ) {
			if ( $this->data == "list" ) {
				foreach ( $rows as $val ) {
					$data_feed[ $val[ 'unit_id' ] ] = $val[ 'unit_name' ];
				}
				return $data_feed;
			} else return $rows;
		}
		return false;
	}

	function getFloorIdFromName( $floor_name = '' ) {
		$DbExt = new DbExt;
		$stmt = "select *  from {{floorcategory}} where floor_name='$floor_name'";
		if ( $res = $DbExt->rst( $stmt ) ) {
			return intval( $res[ 0 ][ 'floor_id' ] );
		} else {
			return false;
		}
	}

	function getItem() {
		$DbExt = new DbExt;
		$data = '';
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{item}} WHERE merchant_id='$mer_id'AND status IN ('publish','published') ORDER BY sequence ASC ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$multi_option = $this->multiOptionToArray( $val[ 'multi_option' ] );
				$multi_option_val = $this->multiOptionToArray( $val[ 'multi_option_value' ] );
				$price = $this->sizePriceToArray( $val[ 'price' ] );
				$cooking_ref = $this->cookingRefToArray( $val[ 'cooking_ref' ] );
				$addon_item = $this->addOnItemToArray( $val[ 'addon_item' ], $multi_option, $multi_option_val );
				$single_item = 1;
				$single_details = '';
				if ( !is_array( $addon_item ) && count( $addon_item ) <= 1 ) {
					if ( count( $price ) <= 1 ) {
						$single_item = 2;
						$single_details[ 'price' ] = $price[ 0 ][ 'price' ] - $val[ 'discount' ];
						$single_details[ 'size' ] = $price[ 0 ][ 'size' ];
					}
				}
				if ( is_array( $cooking_ref ) && count( $cooking_ref ) >= 1 ) {
					$single_item = 1;
				}
				if ( strlen( $val[ 'ingredients' ] ) > 4 ) {
					$single_item = 1;
				}
				$data[] = array( 'item_id' => $val[ 'item_id' ], 'item_name' => $val[ 'item_name' ], 'item_description' => $val[ 'item_description' ], 'discount' => $val[ 'discount' ], 'photo' => $val[ 'photo' ], 'prices' => $price, 'spicydish' => $val[ 'spicydish' ], 'dish' => $val[ 'dish' ], 'item_name_trans' => !empty( $val[ 'item_name_trans' ] ) ? json_decode( $val[ 'item_name_trans' ], true ) : '', 'item_description_trans' => !empty( $val[ 'item_description_trans' ] ) ? json_decode( $val[ 'item_description_trans' ], true ) : '', 'single_item' => $single_item, 'single_details' => $single_details, 'cooking_rec' => ( array )json_decode( $val[ 'cooking_rec' ] ) );
			}
			return $data;
		}
		return false;
	}
	public
	function getMerchantUserId() {
		if ( !empty( $_SESSION[ 'kr_merchant_user' ] ) ) {
			$user = json_decode( $_SESSION[ 'kr_merchant_user' ], true );
			if ( is_array( $user ) && count( $user ) >= 1 ) {
				if ( isset( $user[ 0 ][ 'merchant_id' ] ) ) {
					return $user[ 0 ][ 'merchant_id' ];
				}
			}
		}
		return false;
	}

	function getItemSequenceById( $item_id = '', $addon = true ) {
		$DbExt = new DbExt;
		$data = '';
		$mer_id = $this->getMerchantID();
		$stmt = "SELECT * FROM {{item}} WHERE merchant_item_id ='" . $item_id . "'and merchant_id='$mer_id'LIMIT 0,1 ";
		if ( $res = $DbExt->rst( $stmt ) ) {
			foreach ( $res as $val ) {
				$multi_option = $this->multiOptionToArray( $val[ 'multi_option' ] );
				$multi_option_val = $this->multiOptionToArray( $val[ 'multi_option_value' ] );
				$two_flavors_position = $this->multiOptionToArray( $val[ 'two_flavors_position' ] );
				$require_addon = $this->multiOptionToArray( $val[ 'require_addon' ] );
				$price = $this->sizePriceToArray( $val[ 'price' ] );
				$cooking_ref = $this->cookingRefToArray( $val[ 'cooking_ref' ] );
				$addon_item = $this->addOnItemToArray( $val[ 'addon_item' ], $multi_option, $multi_option_val, $two_flavors_position, $require_addon );
				$ingredients = $this->ingredientsToArray( $val[ 'ingredients' ] );
				$cooking_ref2 = $this->cookingRefToArray2( $val[ 'cooking_ref' ] );
				if ( $addon == true ) {
					$data[] = array( 'merchant_id' => $val[ 'merchant_id' ], 'item_id' => $val[ 'item_id' ], 'item_name' => $val[ 'item_name' ], 'item_description' => $val[ 'item_description' ], 'item_name_trans' => !empty( $val[ 'item_name_trans' ] ) ? json_decode( $val[ 'item_name_trans' ], true ) : '', 'item_description_trans' => !empty( $val[ 'item_description_trans' ] ) ? json_decode( $val[ 'item_description_trans' ], true ) : '', 'discount' => $val[ 'discount' ], 'photo' => $val[ 'photo' ], 'prices' => $price, 'cooking_ref' => $cooking_ref, 'cooking_ref_trans' => isset( $cooking_ref2[ 'cooking_name_trans' ] ) ? $cooking_ref2[ 'cooking_name_trans' ] : '', 'addon_item' => $addon_item, 'ingredients' => $ingredients, 'spicydish' => $val[ 'spicydish' ], 'dish' => $val[ 'dish' ], 'two_flavors' => $val[ 'two_flavors' ] );
				} else {
					$data[] = array( 'merchant_id' => $val[ 'merchant_id' ], 'item_id' => $val[ 'item_id' ], 'item_name' => $val[ 'item_name' ], 'item_description' => $val[ 'item_description' ], 'item_name_trans' => !empty( $val[ 'item_name_trans' ] ) ? json_decode( $val[ 'item_name_trans' ], true ) : '', 'item_description_trans' => !empty( $val[ 'item_description_trans' ] ) ? json_decode( $val[ 'item_description_trans' ], true ) : '', 'discount' => $val[ 'discount' ], 'photo' => $val[ 'photo' ], 'prices' => $price, 'ingredients' => $ingredients, 'spicydish' => $val[ 'spicydish' ], 'dish' => $val[ 'dish' ], 'two_flavors' => $val[ 'two_flavors' ] );
				}
			}
			return $data;
		}
		return false;
	}

	function getPosMerchantMenu( $merchant_id = '' )
	{
		$data = '';
		$this->data = 'list';

		if ( $res = $this->getPosCategoryList21( $merchant_id ) )
		{
			foreach ( $res as $cat_i => $cat_name )
			{
				$data[] =
				array(
					'category_id' => $cat_i,
					'category_name' => $cat_name[ 'category_name' ],
					'category_description' => $cat_name[ 'category_description' ],
					'category_name_trans' => !empty( $cat_name[ 'category_name_trans' ] ) ? json_decode( $cat_name[ 'category_name_trans' ], true ) : '',
					'category_description_trans' => !empty( $cat_name[ 'category_description_trans' ] ) ? json_decode( $cat_name[ 'category_description_trans' ], true ) : '',
					'dish' => $cat_name[ 'dish' ],
				//'item' => $this->getItemByCategory( $cat_i )
				//'item' => $this->getItemByCategory_demo( $cat_i )
				);
			}
			return $data;
		}
		return false;
	}

	function displayAddOrderHtml( $data = '', $cart_item = '' ) {
		$this->code = 2;
		$mid = isset( $data[ 'merchant_id' ] ) ? $data[ 'merchant_id' ] : '';
		$html = '';
		if ( empty( $mid ) ) {
			$this->msg = Yii::t( "default", "Merchant ID is empty" );
			return;
		}
		$x = 0;
		if ( is_array( $cart_item ) && count( $cart_item ) >= 1 ) {
			foreach ( $cart_item as $key => $val ) {
				$html .= '<div class="item-order-list item-row">';
				$html .= '<div class="a">' . $val[ 'qty' ] . '</div>';
				$html .= '<div class="b">' . $val[ 'item_name' ] . '</div>';
				$html .= '</div>';
				$html .= '<div class="manage">';
				$html .= '<div class="c text-nowrap">';
				$html .= '<a href="javascript:;" class="edit_item" data-row="' . $key . '" rel="' . $val[ 'item_id' ] . '" ><i class="fa fa-edit-square-o"></i></a>';
				$html .= '<a href="javascript:;" class="delete_item"  data-row="' . $key . '" rel="' . $val[ 'item_id' ] . '" ><i class="fa fa-trash-o"></i></a>';
				$html .= '</div>';
				$html .= '<div class="d">' . displayPrice( baseCurrency(), prettyFormat( $val[ 'gross_total' ] ) ) . '</div>';
				$html .= '</div>';
				$x++;
			}
		}
		$this->code = 1;
		$this->msg = $html;
		$this->details = array( 'item-count' => $x, 'html' => $html );
	}

	function displayPosOrderHTML2( $data = '', $cart_item = '', $receipt = false, $new_order_id = '' )
	{
		$item_array = '';
		$this->code = 2;
		$htm = '';
		$subtotal = 0;
		$mid = isset( $data[ 'merchant_id' ] ) ? $data[ 'merchant_id' ] : '';
		if ( empty( $mid ) ) {
			$this->msg = Yii::t( "default", "Merchant ID is empty" );
			return;
		}
		Yii::app()->functions->data = "list";
		$food_item = Yii::app()->functions->getFoodItemLists( $mid );
		$subcat_list = Yii::app()->functions->getAddOnLists( $mid );
		if ( isset( $cart_item ) ) {
			if ( is_array( $cart_item ) && count( $cart_item ) >= 1 ) {
				$x = 0;
				foreach ( $cart_item as $key => $val ) {
					$val[ 'notes' ] = isset( $val[ 'notes' ] ) ? $val[ 'notes' ] : "";
					$size_words = '';
					$t = !empty( $val[ 'price' ] ) ? explode( "|", $val[ 'price' ] ) : '';
					if ( is_array( $t ) && count( $t ) >= 1 ) {
						$val[ 'price' ] = $t[ 0 ];
						$size_words = $t[ 1 ];
					}
					$price = cleanNumber( unPrettyPrice( $val[ 'price' ] ) );
					if ( !empty( $val[ 'discount' ] ) ) {
						$val[ 'discount' ] = unPrettyPrice( $val[ 'discount' ] );
						$price = $price - $val[ 'discount' ];
					}
					$qty = $val[ 'qty' ];
					$total_price = $val[ 'qty' ] * $price;
					$food_taxable = true;
					if ( isset( $val[ 'non_taxable' ] ) ) {
						if ( $val[ 'non_taxable' ] == 2 ) {
							$food_taxable = false;
						}
					}
					$subtotal = $subtotal + $total_price;
					if ( $food_taxable == false ) {
						$subtotal_non = $subtotal_non + $total_price;
					}
					$food_infos = '';
					$size_info_trans = '';
					$cooking_ref_trans = '';
					if ( $this->getOptionAdmin( "enabled_multiple_translation" ) == 2 ) {
						$food_info = $this->getFoodItem( $val[ 'item_id' ] );
						$food_infos[ 'item_name_trans' ] = !empty( $food_info[ 'item_name_trans' ] ) ? json_decode( $food_info[ 'item_name_trans' ], true ) : '';
						if ( !empty( $size_words ) ) {
							$size_info_trans = $this->getSizeTranslation( $size_words, $mid );
						}
						if ( !empty( $val[ 'cooking_ref' ] ) ) {
							$cooking_ref_trans = $this->getCookingTranslation( $val[ 'cooking_ref' ], $mid );
						}
					}
					$htm .= '<tr class="item-order-list item-row">';
					if ( !empty( $size_words ) ) {}
						$item_array[ $key ] = array( 'item_id' => $val[ 'item_id' ], 'item_name' => $food_item[ $val[ 'item_id' ] ], 'size_words' => $size_words, 'qty' => $val[ 'qty' ], 'normal_price' => prettyFormat( $val[ 'price' ] ), 'discounted_price' => $price, 'order_notes' => isset( $val[ 'notes' ] ) ? $val[ 'notes' ] : '', 'cooking_ref' => isset( $val[ 'cooking_ref' ] ) ? $val[ 'cooking_ref' ] : '', 'ingredients' => isset( $val[ 'ingredients' ] ) ? $val[ 'ingredients' ] : '', 'non_taxable' => isset( $val[ 'non_taxable' ] ) ? $val[ 'non_taxable' ] : 1 );
					if ( !empty( $val[ 'discount' ] ) ) {} else {}
						if ( !empty( $val[ 'cooking_ref' ] ) ) {}
							if ( !empty( $val[ 'notes' ] ) ) {}
								/*ingredients*/
							if ( isset( $val[ 'ingredients' ] ) ) {
								if ( !empty( $val[ 'ingredients' ] ) ) {
									if ( is_array( $val[ 'ingredients' ] ) && count( $val[ 'ingredients' ] ) >= 1 ) {
										foreach ( $val[ 'ingredients' ] as $val_ingred ) {}
									}
							}
						}
						if ( $receipt == false ):
						endif;
						$htm .= '<div class="clear"></div>';
						$val[ 'sub_item' ] = isset( $val[ 'sub_item' ] ) ? $val[ 'sub_item' ] : '';
						if ( is_array( $val[ 'sub_item' ] ) && count( $val[ 'sub_item' ] ) >= 1 ) {
							foreach ( $val[ 'sub_item' ] as $cat_id => $val_sub ) {
								if ( array_key_exists( $cat_id, ( array )$subcat_list ) ) {
									$subcategory_trans = '';
									if ( $this->getOptionAdmin( "enabled_multiple_translation" ) == 2 ) {
										if ( $subcategory_tran = $this->getAddonCategory( $cat_id ) ) {
											$subcategory_trans[ 'subcategory_name_trans' ] = !empty( $subcategory_tran[ 'subcategory_name_trans' ] ) ? json_decode( $subcategory_tran[ 'subcategory_name_trans' ], true ) : '';
										}
									}
								}
								$addon_qty = 1;
								foreach ( $val_sub as $addon_row => $val_subs ) {
									if ( isset( $val[ 'addon_qty' ][ $cat_id ] ) ) {
										$addon_qty = $val[ 'addon_qty' ][ $cat_id ][ $addon_row ];
									} else {
										$addon_qty = $addon_qty * $qty;
									}
									$val_subs = explodeData( $val_subs );
									$addon_raw_price = prettyFormat( $val_subs[ 1 ] );
									$addon_item_price = unPrettyPrice( $val_subs[ 1 ] );
									$addon_item_price = $addon_qty * $addon_item_price;
									/** two flavor */
									if ( $val[ 'two_flavors' ] == 2 ) {
										if ( $val_subs[ 3 ] == "" ) {
											$subtotal += $addon_item_price;
											if ( $food_taxable == false ) {
												$subtotal_non += $addon_item_price;
											}
										}
									} else {
										/** check if item is taxable*/
										$subtotal += $addon_item_price;
										if ( $food_taxable == false ) {
											$subtotal_non += $addon_item_price;
										}
									}
									$item_array[ $key ][ 'sub_item' ][] = array( 'addon_name' => $val_subs[ 2 ], 'addon_category' => $subcat_list[ $cat_id ], 'addon_qty' => $addon_qty, 'addon_price' => unPrettyPrice( $val_subs[ 1 ] ) );
									/**translation */
									$addon_name_trans = '';
									if ( $this->getOptionAdmin( "enabled_multiple_translation" ) == 2 ) {
										$addon_name_trans = $this->getAddonTranslation( $val_subs[ 2 ], $mid );
									}
									if ( $addon_item_price != 0 ) {} else $htm .= '<td class="d">-</td>';
								}
							}
						}
						$htm .= '</td>';
						$x++;
						$added_item[] = $val[ 'item_id' ];
					}
					$taxable_subtotal = 0;
					$tax_amt = 0;
					$tax = Yii::app()->functions->getOption( 'merchant_tax', $mid );
					$tax_amt = $tax;
					$delivery_charges = Yii::app()->functions->getOption( 'merchant_delivery_charges', $mid );
					if ( isset( $_SESSION[ 'shipping_fee' ] ) ) {
						if ( is_numeric( $_SESSION[ 'shipping_fee' ] ) ) {
							$delivery_charges = $_SESSION[ 'shipping_fee' ];
						}
					}
					if ( isset( $data[ 'delivery_charge' ] ) ) {
						$delivery_charges = $data[ 'delivery_charge' ];
					}
					/*EXTRA DELIVERY COST*/
					if ( !$receipt ) {
						if ( $data[ 'delivery_type' ] == "delivery" ) {
							$delivery_time = isset( $_SESSION[ 'kr_delivery_options' ][ 'delivery_time' ] ) ? $_SESSION[ 'kr_delivery_options' ][ 'delivery_time' ] : '';
							$delivery_date = isset( $_SESSION[ 'kr_delivery_options' ][ 'delivery_date' ] ) ? $_SESSION[ 'kr_delivery_options' ][ 'delivery_date' ] : '';
							if ( FunctionsV3::enabledExtraCharges() ) {
								$delivery_charges = FunctionsV3::extraDeliveryFee( $mid, $delivery_charges, $delivery_time, $delivery_date );
							}
						}
					}
					/*EXTRA DELIVERY COST*/
					$merchant_packaging_charge = Yii::app()->functions->getOption( 'merchant_packaging_charge', $mid );
					if ( isset( $data[ 'packaging' ] ) ) {
						if ( $data[ 'packaging' ] > 0 ) {
							$merchant_packaging_charge = $data[ 'packaging' ];
						}
					}
					if ( !empty( $delivery_charges ) ) {
						$delivery_charges = unPrettyPrice( $delivery_charges );
					} else $delivery_charges = 0;
					if ( $data[ 'delivery_type' ] == "pickup" ) {
						$delivery_charges = 0;
					}
					/*VOUCHER*/
					$has_voucher  = false;
					$less_voucher = 0;
					$voucher_type = "";
					$has_voucher_orig = false;
					$less_voucher_orig = 0;
					$pts_redeem_amt_orig = 0;
					$pts_redeem_amt_found = false;
					$pts_redeem_amt = 0;
					$order_infos = array();
					if ( isset( $_SESSION[ 'voucher_code' ] ) ) {
						if ( is_array( $_SESSION[ 'voucher_code' ] ) ) {
							$has_voucher = true;
							$_SESSION[ 'voucher_code' ][ 'amount' ] = unPrettyPrice( $_SESSION[ 'voucher_code' ][ 'amount' ] );
							if ( $_SESSION[ 'voucher_code' ][ 'voucher_type' ] == "fixed amount" ) {
								$less_voucher = $_SESSION[ 'voucher_code' ][ 'amount' ];
							} else {
								$less_voucher = $subtotal * ( $_SESSION[ 'voucher_code' ][ 'amount' ] / 100 );
								$voucher_type = normalPrettyPrice( $_SESSION[ 'voucher_code' ][ 'amount' ] ) . "%";
							}
							$_SESSION[ 'less_voucher' ] = $less_voucher;
						}
					}
					if ( $receipt == true ) {
						$order_ids = isset( $data[ 'order_id' ] ) ? $data[ 'order_id' ] : '';
						if ( isset( $_GET[ 'id' ] ) ) {
							$order_ids = $_GET[ 'id' ];
						}
						$order_infos = $this->getOrderInfo( $order_ids );
						if ( !empty( $order_infos[ 'voucher_code' ] ) ) {
							$has_voucher = true;
							if ( $order_infos[ 'voucher_type' ] == "fixed amount" ) {
								$less_voucher = $order_infos[ 'voucher_amount' ];
							} else {
								$voucher_type = normalPrettyPrice( ( integer )$order_infos[ 'voucher_amount' ] ) . "%";
								$less_voucher = $subtotal * ( $order_infos[ 'voucher_amount' ] / 100 );
							}
						}
					}
					if ( $less_voucher == true ) {
						$subtotal = $subtotal - $less_voucher;
						/** check if item is taxable*/
						if ( $food_taxable == false ) {
							$subtotal_non = $subtotal_non - $less_voucher;
						}
					}
					/*PROMO STARTS HERE*/
					$show_discount = false;
					$discounted_amount = 0;
					$merchant_discount_amount = 0;
					if ( $receipt == true ) {
						$_GET[ 'id' ] = isset( $_GET[ 'id' ] ) ? $_GET[ 'id' ] : $new_order_id;
						if ( $promo_res = $this->getOrderDiscount( $_GET[ 'id' ] ) ) {
							if ( $promo_res[ 'discounted_amount' ] >= 0.1 ) {
								$show_discount = true;
								$merchant_discount_amount = number_format( $promo_res[ 'discount_percentage' ], 0 );
								$discounted_amount = $promo_res[ 'discounted_amount' ];
								$subtotal = $subtotal - $discounted_amount;
								/** check if item is taxable*/
								if ( $food_taxable == false ) {
									$subtotal_non = $subtotal_non - $discounted_amount;
								}
							}
						}
					} else {
						if ( $promo_res = Yii::app()->functions->getMerchantOffersActive( $mid ) ) {
							$merchant_spend_amount = $promo_res[ 'offer_price' ];
							$merchant_discount_amount = number_format( $promo_res[ 'offer_percentage' ], 0 );
							if ( $subtotal >= $merchant_spend_amount ) {
								$show_discount = true;
								$merchant_discount_amount1 = $merchant_discount_amount / 100;
								$discounted_amount = $subtotal * $merchant_discount_amount1;
								$subtotal = $subtotal - $discounted_amount;
								/** check if item is taxable*/
								if ( $food_taxable == false ) {
									$subtotal_non = $subtotal_non - $discounted_amount;
								}
							}
						}
					}
					/**above sub total free delivery*/
					$free_delivery = false;
					if ( $data[ 'delivery_type' ] == "delivery" ) {
						$free_delivery_above_price = Yii::app()->functions->getOption( "free_delivery_above_price", $mid );
						if ( !empty( $free_delivery_above_price ) ) {
							if ( $subtotal >= $free_delivery_above_price ) {
								$delivery_charges = 0;
								$free_delivery = true;
							}
						}
					}
					/**above sub total free delivery*/
					/** packaging incremental*/
					if ( Yii::app()->functions->getOption( "merchant_packaging_increment", $mid ) == 2 ) {
						if ( !isset( $data[ 'packaging' ] ) ) {
							$total_cart_item = 0;
							foreach ( $cart_item as $cart_item_x ) {
								$total_cart_item += $cart_item_x[ 'qty' ];
							}
							$merchant_packaging_charge = $total_cart_item * $merchant_packaging_charge;
						}
					}
					if ( !empty( $tax ) ) {
						$tax = $tax / 100;
						/** check if item is taxable*/
						$temp_delivery_charges = $delivery_charges;
						if ( Yii::app()->functions->getOption( "merchant_tax_charges", $merchant_id ) == 2 ) {
							$temp_delivery_charges = 0;
						}
						if ( $receipt == true ) {
							if ( isset( $data[ 'donot_apply_tax_delivery' ] ) ) {
								if ( $data[ 'donot_apply_tax_delivery' ] == 2 ) {
									$temp_delivery_charges = 0;
								}
							}
						}
						if ( $subtotal_non >= 1 ) {
							$temp_subtotal = $subtotal - $subtotal_non;
							$taxable_subtotal = ( $temp_subtotal + $temp_delivery_charges + $merchant_packaging_charge ) * $tax;
						} else $taxable_subtotal = ( $subtotal + $delivery_charges + $merchant_packaging_charge ) * $tax;
					}
					$total = $subtotal + $taxable_subtotal + $delivery_charges + $merchant_packaging_charge;
					if ( $has_voucher == true ) {
						if ( $show_discount == true ):
						endif;
						$htm .= '<td class="a">' . Yii::t( "default", "Sub Total" ) . ':</td >';
						$htm .= '<td class="manage">';
						$htm .= '<td  class="b cart_subtotal">' . displayPrice( baseCurrency(), prettyFormat( $subtotal + $less_voucher, $mid ) ) . '</td >';
						$htm .= '</td >';
						if ( $receipt == true ) {
							$voucher_code = " - " . $order_infos[ 'voucher_code' ] . "";
						} else $voucher_code = '';
						$htm .= '<div class="a">' . Yii::t( "default", "Sub Total" ) . ':</div>';
						$htm .= '<div class="manage">';
						$htm .= '<div class="b">' . displayPrice( baseCurrency(), prettyFormat( $subtotal, $mid ) ) . '</div>';
						$htm .= '</div>';
					} else {
						if ( $show_discount == true ):
							$htm .= '<div class="a">' . t( "Discount" ) . " $merchant_discount_amount%" . ':</div>';
							$htm .= '<div class="manage manage-ux">';
							$htm .= '<div class="b">(' . displayPrice( baseCurrency(), prettyFormat( $discounted_amount, $mid ) ) . ')</div>';
							$htm .= '</div>';
						endif;
						$htm .= '<tr>';
						$htm .= '<td class="a">' . Yii::t( "default", "Sub Total" ) . ':</td>';
						$htm .= '<td class="manage">';
						$htm .= '<div class="b cart_subtotal">' . displayPrice( baseCurrency(), prettyFormat( $subtotal, $mid ) ) . '</td>';
						$htm .= '</td>';
						$htm .= '</tr>';
					}
					if ( !empty( $delivery_charges ) ) {}
						if ( $free_delivery == true ) {}
							if ( !empty( $merchant_packaging_charge ) ) {}
								if ( !empty( $tax ) ) {}
									if ( isset( $data[ 'cart_tip_value' ] ) ) {
										if ( $data[ 'cart_tip_value' ] >= 0.1 ) {
											$total += $data[ 'cart_tip_value' ];
										}
									}
									if ( isset( $data[ 'card_fee' ] ) ) {
										if ( $data[ 'card_fee' ] >= 0.1 ) {
											$htm .= '</div>';
											$total += $data[ 'card_fee' ];
										}
									}
									$htm .= '<tr >';
									$htm .= '<td class="a bold cart_total_wrap">' . Yii::t( "default", "Total" ) . ':</td>';
									$htm .= '<td class="manage">';
									$htm .= '<div class="b bold cart_total">' . displayPrice( baseCurrency(), prettyFormat( $total, $mid ) ) . '</div>';
									$htm .= '</td>';
									$htm .= '</td>';
									$htm .= CHtml::hiddenField( "subtotal_order", unPrettyPrice( $subtotal + $less_voucher ) );
									$htm .= CHtml::hiddenField( "subtotal_order2", unPrettyPrice( $subtotal ) );
									$htm .= CHtml::hiddenField( "subtotal_extra_charge", unPrettyPrice( $delivery_charges + $merchant_packaging_charge + $taxable_subtotal ) );
									?>
									<?php
									$item_array_total = array( 'subtotal' => $subtotal, 'taxable_total' => $taxable_subtotal, 'delivery_charges' => $delivery_charges, 'total' => $total, 'tax' => $tax, 'tax_amt' => $tax_amt, 'curr' => baseCurrency(), 'mid' => $mid, 'discounted_amount' => $discounted_amount, 'merchant_discount_amount' => $merchant_discount_amount, 'merchant_packaging_charge' => $merchant_packaging_charge );
									$this->code = 1;
									$this->msg = $htm;
									$this->details = array( 'item-count' => $x, 'html' => $htm, 'raw' => array( 'item' => $item_array, 'total' => $item_array_total ) );
								} else $this->msg = Yii::t( "default", "No Items Added in POS" );
							} else $this->msg = Yii::t( "default", "No Items Added in POS" );
						}

						function displaysplit( $data = '', $cart_item = '', $receipt = false, $new_order_id = '' ) {
							$item_array = '';
							$this->code = 2;
							$htm = '';
							$subtotal = 0;
							$mid = isset( $data[ 'merchant_id' ] ) ? $data[ 'merchant_id' ] : '';
							if ( empty( $mid ) ) {
								$this->msg = Yii::t( "default", "Merchant ID is empty" );
								return;
							}
							Yii::app()->functions->data = "list";
							$food_item = Yii::app()->functions->getFoodItemLists( $mid );
							$subcat_list = Yii::app()->functions->getAddOnLists( $mid );
							if ( isset( $cart_item ) ) {
								if ( is_array( $cart_item ) && count( $cart_item ) >= 1 ) {
									$x = 0;
									$htm .= '<table class="table items table-striped table-bordered table-condensed table-hover">';
									foreach ( $cart_item as $key => $val ) {
										$val[ 'notes' ] = isset( $val[ 'notes' ] ) ? $val[ 'notes' ] : "";
										$size_words = '';
										$t = !empty( $val[ 'price' ] ) ? explode( "|", $val[ 'price' ] ) : '';
										if ( is_array( $t ) && count( $t ) >= 1 ) {
											$val[ 'price' ] = $t[ 0 ];
											$size_words = $t[ 1 ];
										}
										$price = cleanNumber( unPrettyPrice( $val[ 'price' ] ) );
										if ( !empty( $val[ 'discount' ] ) ) {
											$val[ 'discount' ] = unPrettyPrice( $val[ 'discount' ] );
											$price = $price - $val[ 'discount' ];
										}
										$qty = $val[ 'qty' ];
										/** fixed addon qty */
										$total_price = $val[ 'qty' ] * $price;
										/** check if item is taxable*/
										$food_taxable = true;
										if ( isset( $val[ 'non_taxable' ] ) ) {
											if ( $val[ 'non_taxable' ] == 2 ) {
												$food_taxable = false;
											}
										}
										$subtotal = $subtotal + $total_price;
										if ( $food_taxable == false ) {
											$subtotal_non = $subtotal_non + $total_price;
										}
										/** Translation */
										$food_infos = '';
										$size_info_trans = '';
										$cooking_ref_trans = '';
										if ( $this->getOptionAdmin( "enabled_multiple_translation" ) == 2 ) {
											$food_info = $this->getFoodItem( $val[ 'item_id' ] );
											$food_infos[ 'item_name_trans' ] = !empty( $food_info[ 'item_name_trans' ] ) ? json_decode( $food_info[ 'item_name_trans' ], true ) : '';
											if ( !empty( $size_words ) ) {
												$size_info_trans = $this->getSizeTranslation( $size_words, $mid );
											}
											if ( !empty( $val[ 'cooking_ref' ] ) ) {
												$cooking_ref_trans = $this->getCookingTranslation( $val[ 'cooking_ref' ], $mid );
											}
										}
										$htm .= '<tr class="item-order-list item-row">';
										$htm .= '<td class="b">' . qTranslate( $food_item[ $val[ 'item_id' ] ], 'item_name', $food_infos );
										if ( !empty( $size_words ) ) {
											$htm .= "(" . ucwords( qTranslate( $size_words, 'size_name', $size_info_trans ) ) . ")";
										}
										$item_array[ $key ] = array(
											'item_id'      => $val[ 'item_id' ],
											'item_name'    => $food_item[ $val[ 'item_id' ] ],
											'size_words'   => $size_words,
											'qty'          => $val[ 'qty' ],
											'normal_price' => prettyFormat( $val[ 'price' ] ),
											'discounted_price' => $price,
											'order_notes' => isset( $val[ 'notes' ] ) ? $val[ 'notes' ] : '',
											'cooking_ref' => isset( $val[ 'cooking_ref' ] ) ? $val[ 'cooking_ref' ] : '',
											'ingredients' => isset( $val[ 'ingredients' ] ) ? $val[ 'ingredients' ] : '',
											'non_taxable' => isset( $val[ 'non_taxable' ] ) ? $val[ 'non_taxable' ] : 1 );
										$htm .= Widgets::displaySpicyIconByID( $val[ 'item_id' ] );
										if ( !empty( $val[ 'discount' ] ) ) {
											$htm .= "<p class=\"uk-text-small\">" . "<span class=\"normal-price\">" . displayPrice( baseCurrency(), prettyFormat( $val[ 'price' ] ) ) . " </span>" . "<span class=\"sale-price\">" . displayPrice( baseCurrency(), prettyFormat( $price ) ) . "</span>" . "</p>";
										} else {
											$htm .= "<p class=\"uk-text-small\">" . "<span class=\"base-price\">" . displayPrice( baseCurrency(), prettyFormat( $val[ 'price' ] ) ) . "</span>" . "</p>";
										}
										if ( !empty( $val[ 'cooking_ref' ] ) ) {
											$htm .= "<p class=\"uk-text-small\">" . qTranslate( $val[ 'cooking_ref' ], 'cooking_name', $cooking_ref_trans ) . "</p>";
										}
										if ( !empty( $val[ 'notes' ] ) ) {
											$htm .= "<p class=\"uk-text-small\">" . $val[ 'notes' ] . "</p>";
										}
										/*ingredients*/
										if ( isset( $val[ 'ingredients' ] ) ) {
											if ( !empty( $val[ 'ingredients' ] ) ) {
												if ( is_array( $val[ 'ingredients' ] ) && count( $val[ 'ingredients' ] ) >= 1 ) {
													$htm .= "<p class=\"uk-text-small ingredients-label\">" . t( "Ingredients" ) . ":</p>";
													foreach ( $val[ 'ingredients' ] as $val_ingred ) {
														$htm .= "<p class=\"uk-text-small\">" . $val_ingred . "</p>";
													}
												}
											}
										}
										$htm .= '</td>';
										$htm .= '<td class="a">' . $val[ 'qty' ] . '</td>';
										$htm .= '<td class="d" style="width: 90px;">' . displayPrice( baseCurrency(), prettyFormat( $total_price, $mid ) ) . '</td>';
										$htm .= '</td>';
										$htm .= '<div class="clear"></div>';
										$htm .= '<td class="manage">';
										$htm .= '<div class="c text-nowrap" style="width: 57px;">';
										if ( $receipt == false ):
											$htm .= '<a href="javascript:;" class="edit_pos_item" data-row="' . $key . '" rel="' . $val[ 'item_id' ] . '" ><i class="fa fa-edit-square-o"></i></a>';
											$htm .= '<a href="javascript:;" class="delete_pos_item" data-row="' . $key . '" rel="' . $val[ 'item_id' ] . '" ><i class="fa fa-trash-o"></i></a>';
										endif;
										$htm .= '</td>';
										/*SUB ITEM*/
										$val[ 'sub_item' ] = isset( $val[ 'sub_item' ] ) ? $val[ 'sub_item' ] : '';
										if ( is_array( $val[ 'sub_item' ] ) && count( $val[ 'sub_item' ] ) >= 1 ) {
											foreach ( $val[ 'sub_item' ] as $cat_id => $val_sub ) {
												if ( array_key_exists( $cat_id, ( array )$subcat_list ) ) {
													$subcategory_trans = '';
													if ( $this->getOptionAdmin( "enabled_multiple_translation" ) == 2 ) {
														if ( $subcategory_tran = $this->getAddonCategory( $cat_id ) ) {
															$subcategory_trans[ 'subcategory_name_trans' ] = !empty( $subcategory_tran[ 'subcategory_name_trans' ] ) ? json_decode( $subcategory_tran[ 'subcategory_name_trans' ], true ) : '';
														}
													}
													$htm .= '<td class="a"></td>';
													$htm .= '<td class="b uk-text-success">' . ucwords( qTranslate( $subcat_list[ $cat_id ], 'subcategory_name', $subcategory_trans ) ) . '</td>';
													$htm .= '<div class="clear"></div>';
												}
												$addon_qty = 1;
												foreach ( $val_sub as $addon_row => $val_subs ) {
													if ( isset( $val[ 'addon_qty' ][ $cat_id ] ) ) {
														$addon_qty = $val[ 'addon_qty' ][ $cat_id ][ $addon_row ];
													} else {
														$addon_qty = $addon_qty * $qty;
													}
													$val_subs = explodeData( $val_subs );
													$addon_raw_price = prettyFormat( $val_subs[ 1 ] );
													$addon_item_price = unPrettyPrice( $val_subs[ 1 ] );
													$addon_item_price = $addon_qty * $addon_item_price;
													/** two flavor */
													if ( $val[ 'two_flavors' ] == 2 ) {
														if ( $val_subs[ 3 ] == "" ) {
															$subtotal += $addon_item_price;
															if ( $food_taxable == false ) {
																$subtotal_non += $addon_item_price;
															}
														}
													} else {
														/** check if item is taxable*/
														$subtotal += $addon_item_price;
														if ( $food_taxable == false ) {
															$subtotal_non += $addon_item_price;
														}
													}
													$item_array[ $key ][ 'sub_item' ][] = array( 'addon_name' => $val_subs[ 2 ], 'addon_category' => $subcat_list[ $cat_id ], 'addon_qty' => $addon_qty, 'addon_price' => unPrettyPrice( $val_subs[ 1 ] ) );
													/**translation */
													$addon_name_trans = '';
													if ( $this->getOptionAdmin( "enabled_multiple_translation" ) == 2 ) {
														$addon_name_trans = $this->getAddonTranslation( $val_subs[ 2 ], $mid );
													}
													$htm .= '<td class="a">' . $addon_qty . 'x</td>';
													$htm .= '<div class="b uk-text-muted">' . "$addon_raw_price " . ucwords( qTranslate( $val_subs[ 2 ], 'sub_item_name', $addon_name_trans ) ) . '</div>';
													$htm .= '<td class="manage">';
													if ( $addon_item_price != 0 ) {
														$htm .= '<td class="d" width="100px">' . displayPrice( baseCurrency(), prettyFormat( $addon_item_price ) ) . '</td>';
													} else $htm .= '<td class="d">-</td>';
													$htm .= '</td>';
													$htm .= '<div class="clear"></div>';
												}
											}
										}
										$htm .= '</td>';
										$x++;
										$added_item[] = $val[ 'item_id' ];
										/** fixed addon qty */
									}
									$taxable_subtotal = 0;
									$tax_amt = 0;
									$tax = Yii::app()->functions->getOption( 'merchant_tax', $mid );
									$tax_amt = $tax;
									$delivery_charges = Yii::app()->functions->getOption( 'merchant_delivery_charges', $mid );
									if ( isset( $_SESSION[ 'shipping_fee' ] ) ) {
										if ( is_numeric( $_SESSION[ 'shipping_fee' ] ) ) {
											$delivery_charges = $_SESSION[ 'shipping_fee' ];
										}
									}
									if ( isset( $data[ 'delivery_charge' ] ) ) {
										$delivery_charges = $data[ 'delivery_charge' ];
									}
									$merchant_packaging_charge = Yii::app()->functions->getOption( 'merchant_packaging_charge', $mid );
									if ( isset( $data[ 'packaging' ] ) ) {
										if ( $data[ 'packaging' ] > 0 ) {
											$merchant_packaging_charge = $data[ 'packaging' ];
										}
									}
									if ( !empty( $delivery_charges ) ) {
										$delivery_charges = unPrettyPrice( $delivery_charges );
									} else $delivery_charges = 0;
									/*if transaction is pickup*/
									if ( $data[ 'delivery_type' ] == "pickup" ) {
										$delivery_charges = 0;
									}
									/*VOUCHER*/
									$has_voucher = false;
									$less_voucher = 0;
									$voucher_type = "";
									if ( isset( $_SESSION[ 'voucher_code' ] ) ) {
										if ( is_array( $_SESSION[ 'voucher_code' ] ) ) {
											$has_voucher = true;
											$_SESSION[ 'voucher_code' ][ 'amount' ] = unPrettyPrice( $_SESSION[ 'voucher_code' ][ 'amount' ] );
											if ( $_SESSION[ 'voucher_code' ][ 'voucher_type' ] == "fixed amount" ) {
												$less_voucher = $_SESSION[ 'voucher_code' ][ 'amount' ];
											} else {
												$less_voucher = $subtotal * ( $_SESSION[ 'voucher_code' ][ 'amount' ] / 100 );
												$voucher_type = normalPrettyPrice( $_SESSION[ 'voucher_code' ][ 'amount' ] ) . "%";
											}
											$_SESSION[ 'less_voucher' ] = $less_voucher;
										}
									}
									if ( $receipt == true ) {
										$order_ids = isset( $data[ 'order_id' ] ) ? $data[ 'order_id' ] : '';
										if ( isset( $_GET[ 'id' ] ) ) {
											$order_ids = $_GET[ 'id' ];
										}
										$order_infos = $this->getOrderInfo( $order_ids );
										if ( !empty( $order_infos[ 'voucher_code' ] ) ) {
											$has_voucher = true;
											if ( $order_infos[ 'voucher_type' ] == "fixed amount" ) {
												$less_voucher = $order_infos[ 'voucher_amount' ];
											} else {
												$voucher_type = normalPrettyPrice( ( integer )$order_infos[ 'voucher_amount' ] ) . "%";
												$less_voucher = $subtotal * ( $order_infos[ 'voucher_amount' ] / 100 );
											}
										}
									}
									if ( $less_voucher == true ) {
										$subtotal = $subtotal - $less_voucher;
										/** check if item is taxable*/
										if ( $food_taxable == false ) {
											$subtotal_non = $subtotal_non - $less_voucher;
										}
									}
									/*PROMO STARTS HERE*/
									$show_discount = false;
									$discounted_amount = 0;
									$merchant_discount_amount = 0;
									if ( $receipt == true ) {
										$_GET[ 'id' ] = isset( $_GET[ 'id' ] ) ? $_GET[ 'id' ] : $new_order_id;
										if ( $promo_res = $this->getOrderDiscount( $_GET[ 'id' ] ) ) {
											if ( $promo_res[ 'discounted_amount' ] >= 0.1 ) {
												$show_discount = true;
												$merchant_discount_amount = number_format( $promo_res[ 'discount_percentage' ], 0 );
												$discounted_amount = $promo_res[ 'discounted_amount' ];
												$subtotal = $subtotal - $discounted_amount;
												/** check if item is taxable*/
												if ( $food_taxable == false ) {
													$subtotal_non = $subtotal_non - $discounted_amount;
												}
											}
										}
									} else {
										if ( $promo_res = Yii::app()->functions->getMerchantOffersActive( $mid ) ) {
											$merchant_spend_amount = $promo_res[ 'offer_price' ];
											$merchant_discount_amount = number_format( $promo_res[ 'offer_percentage' ], 0 );
											if ( $subtotal >= $merchant_spend_amount ) {
												$show_discount = true;
												$merchant_discount_amount1 = $merchant_discount_amount / 100;
												$discounted_amount = $subtotal * $merchant_discount_amount1;
												$subtotal = $subtotal - $discounted_amount;
												/** check if item is taxable*/
												if ( $food_taxable == false ) {
													$subtotal_non = $subtotal_non - $discounted_amount;
												}
											}
										}
									}
									/**above sub total free delivery*/
									$free_delivery = false;
									if ( $data[ 'delivery_type' ] == "delivery" ) {
										$free_delivery_above_price = Yii::app()->functions->getOption( "free_delivery_above_price", $mid );
										if ( !empty( $free_delivery_above_price ) ) {
											if ( $subtotal >= $free_delivery_above_price ) {
												$delivery_charges = 0;
												$free_delivery = true;
											}
										}
									}
									/**above sub total free delivery*/
									/** packaging incremental*/
									if ( Yii::app()->functions->getOption( "merchant_packaging_increment", $mid ) == 2 ) {
										if ( !isset( $data[ 'packaging' ] ) ) {
											$total_cart_item = 0;
											foreach ( $cart_item as $cart_item_x ) {
												$total_cart_item += $cart_item_x[ 'qty' ];
											}
											$merchant_packaging_charge = $total_cart_item * $merchant_packaging_charge;
										}
									}
									if ( !empty( $tax ) ) {
										$tax = $tax / 100;
										/** check if item is taxable*/
										$temp_delivery_charges = $delivery_charges;
										if ( Yii::app()->functions->getOption( "merchant_tax_charges", $merchant_id ) == 2 ) {
											$temp_delivery_charges = 0;
										}
										if ( $receipt == true ) {
											if ( isset( $data[ 'donot_apply_tax_delivery' ] ) ) {
												if ( $data[ 'donot_apply_tax_delivery' ] == 2 ) {
													$temp_delivery_charges = 0;
												}
											}
										}
										if ( $subtotal_non >= 1 ) {
											$temp_subtotal = $subtotal - $subtotal_non;
											$taxable_subtotal = ( $temp_subtotal + $temp_delivery_charges + $merchant_packaging_charge ) * $tax;
										} else $taxable_subtotal = ( $subtotal + $delivery_charges + $merchant_packaging_charge ) * $tax;
									}
									$total = $subtotal + $taxable_subtotal + $delivery_charges + $merchant_packaging_charge;
									$htm .= '<td class="summary-wrap">';
									if ( $has_voucher == true ) {
										if ( $show_discount == true ):
											$htm .= '<td class="a">' . t( "Discount" ) . " $merchant_discount_amount%" . ':</td>';
											$htm .= '<td class="manage manage-ux">';
											$htm .= '<td class="b">(' . displayPrice( baseCurrency(), prettyFormat( $discounted_amount, $mid ) ) . ')</td>';
											$htm .= '</td>';
										endif;
										$htm .= '<td class="a">' . Yii::t( "default", "Sub Total" ) . ':</td >';
										$htm .= '<td class="manage">';
										$htm .= '<td  class="b cart_subtotal">' . displayPrice( baseCurrency(), prettyFormat( $subtotal + $less_voucher, $mid ) ) . '</td >';
										$htm .= '</td >';
										if ( $receipt == true ) {
											$voucher_code = " - " . $order_infos[ 'voucher_code' ] . "";
										} else $voucher_code = '';
										$htm .= '<div class="a">' . Yii::t( "default", "Less Voucher" ) . " " . $voucher_type . ':</div>';
										$htm .= '<div class="manage">';
										$htm .= '<div class="b">-' . displayPrice( baseCurrency(), prettyFormat( $less_voucher, $mid ) ) . '</div>';
										$htm .= '</div>';
										$htm .= '<div class="a">' . Yii::t( "default", "Sub Total" ) . ':</div>';
										$htm .= '<div class="manage">';
										$htm .= '<div class="b">' . displayPrice( baseCurrency(), prettyFormat( $subtotal, $mid ) ) . '</div>';
										$htm .= '</div>';
									} else {
										if ( $show_discount == true ):
											$htm .= '<div class="a">' . t( "Discount" ) . " $merchant_discount_amount%" . ':</div>';
											$htm .= '<div class="manage manage-ux">';
											$htm .= '<div class="b">(' . displayPrice( baseCurrency(), prettyFormat( $discounted_amount, $mid ) ) . ')</div>';
											$htm .= '</div>';
										endif;
									}
									if ( !empty( $delivery_charges ) ) {
										$htm .= '<div class="a">' . Yii::t( "default", "Delivery Fee" ) . ':</div>';
										$htm .= '<div class="manage">';
										$htm .= '<div class="b">' . displayPrice( baseCurrency(), prettyFormat( $delivery_charges, $mid ) ) . '</div>';
										$htm .= '</div>';
									}
									if ( $free_delivery == true ) {
										$htm .= '<div class="a">' . Yii::t( "default", "Delivery Fee" ) . ':</div>';
										$htm .= '<div class="manage">';
										$htm .= '<div class="b">' . t( "Free" ) . '</div>';
										$htm .= '</div>';
									}
									if ( !empty( $merchant_packaging_charge ) ) {
										$htm .= '<div class="a">' . Yii::t( "default", "Packaging" ) . ':</div>';
										$htm .= '<div class="manage">';
										$htm .= '<div class="b">' . displayPrice( baseCurrency(), prettyFormat( $merchant_packaging_charge, $mid ) ) . '</div>';
										$htm .= '</div>';
									}
									if ( !empty( $tax ) ) {
										$htm .= '<div class="a">' . Yii::t( "default", "Tax" ) . ' ' . $tax_amt . '% :</div>';
										$htm .= '<div class="manage">';
										$htm .= '<div class="b">' . displayPrice( baseCurrency(), prettyFormat( $taxable_subtotal, $mid ) ) . '</div>';
										$htm .= '</div>';
									}
									if ( isset( $data[ 'cart_tip_value' ] ) ) {
										if ( $data[ 'cart_tip_value' ] >= 0.1 ) {
											$htm .= '<div class="a">' . Yii::t( "default", "Tips" ) . ' ' . number_format( $data[ 'cart_tip_percentage' ], 0 ) . '% :</div>';
											$htm .= '<div class="manage">';
											$htm .= '<div class="b">' . displayPrice( baseCurrency(), prettyFormat( $data[ 'cart_tip_value' ], $mid ) ) . '</div>';
											$htm .= '</div>';
											$total += $data[ 'cart_tip_value' ];
										}
									}
									if ( isset( $data[ 'card_fee' ] ) ) {
										if ( $data[ 'card_fee' ] >= 0.1 ) {
											$htm .= '<div class="a">' . Yii::t( "default", "Card Fee" ) . ':</div>';
											$htm .= '<div class="manage">';
											$htm .= '<div class="b">' . displayPrice( baseCurrency(), prettyFormat( $data[ 'card_fee' ], $mid ) ) . '</div>';
											$htm .= '</div>';
											$total += $data[ 'card_fee' ];
										}
									}
									$htm .= '<tr >';
									$htm .= '</td>';
									$htm .= '</tr><div style="clear:both; height:5px;"></div>';
									$htm .= '</table>';
									$htm .= CHtml::hiddenField( "subtotal_order", unPrettyPrice( $subtotal + $less_voucher ) );
									$htm .= CHtml::hiddenField( "subtotal_order2", unPrettyPrice( $subtotal ) );
									$htm .= CHtml::hiddenField( "subtotal_extra_charge", unPrettyPrice( $delivery_charges + $merchant_packaging_charge + $taxable_subtotal ) );
									?>
									<?php
									$item_array_total = array( 'subtotal' => $subtotal, 'taxable_total' => $taxable_subtotal, 'delivery_charges' => $delivery_charges, 'total' => $total, 'tax' => $tax, 'tax_amt' => $tax_amt, 'curr' => baseCurrency(), 'mid' => $mid, 'discounted_amount' => $discounted_amount, 'merchant_discount_amount' => $merchant_discount_amount, 'merchant_packaging_charge' => $merchant_packaging_charge );
									$this->code = 1;
									$this->msg = $htm;
									$this->details = array( 'item-count' => $x, 'html' => $htm, 'raw' => array( 'item' => $item_array, 'total' => $item_array_total ) );
								} else $this->msg = Yii::t( "default", "No Items Added in POS" );
							} else $this->msg = Yii::t( "default", "No Items Added in POS" );
						}

						function removeWhiteSpace( $test = '' ) {
							$testString = preg_replace( "/\s+/", "", $test );
							$dataReturn = strtolower( $testString );
							return $dataReturn;
						}




						public
						function displayPosOrderHTML12( $data = '', $cart_item = '', $receipt = false, $new_order_id = '' ) {
							$item_array = '';
							$this->code = 2;
							$htm = '';
							$subtotal = 0;
							$mid = 1;
							if ( empty( $mid ) ) {
								$this->msg = Yii::t( "default", "Merchant ID is empty" );
								return;
							}
							Yii::app()->functions->data = "list";
							$food_item = Yii::app()->functions->getFoodItemLists( $mid );
							$subcat_list = Yii::app()->functions->getAddOnLists( $mid );
							$htm .= '<table class="table items" id="tblLocations">';
							$htm .= '<thead>';
							$htm .= '<tr>';
							$htm .= '<th width="10%">No.</th>';
							$htm .= '<th width="10%">Action</th>';
							$htm .= '<th width="60%">Item</th>';
							$htm .= '<th width="10%">Price</th>';
							$htm .= '<th width="20%">Quantity</th>';
							$htm .= '<th width="10%">SubTotal</th>';
							$htm .= '</tr>';
							$htm .= '</thead>';
							if ( isset( $cart_item ) ) {
								if ( is_array( $cart_item ) && count( $cart_item ) >= 1 ) {
									$x = 0;
									$xx = 0;
									$total_taxable_price = 0;
									$tr_row = 1;
									foreach ( $cart_item as $key => $val ) {
										$size_words = '';
										$val[ 'notes' ] = isset( $val[ 'notes' ] ) ? $val[ 'notes' ] : "";
										$t = !empty( $val[ 'price' ] ) ? explode( "|", $val[ 'price' ] ) : '';
										if ( is_array( $t ) && count( $t ) >= 1 ) {
											$val[ 'price' ] = $t[ 0 ];
											if ( isset( $t[ 1 ] ) ) {
												$size_words = $t[ 1 ];
											} else $size_words = '';
										}
										$price = cleanNumber( unPrettyPrice( prettyFormat( $val[ 'price' ] ) ) );
										if ( !empty( $val[ 'discount' ] ) ) {
											$val[ 'discount' ] = unPrettyPrice( $val[ 'discount' ] );
											$price = unPrettyPrice( $price - $val[ 'discount' ] );
										}
										$qty = $val[ 'qty' ];
										$total_price = $val[ 'qty' ] * $price;
										$food_taxable = true;
										if ( isset( $val[ 'non_taxable' ] ) ) {
											if ( $val[ 'non_taxable' ] == 2 ) {
												$food_taxable = false;
											}
										}
										$subtotal = $subtotal + $total_price;
										if ( $food_taxable == false ) {
											$subtotal_non = $subtotal_non + $total_price;
										}
										$food_infos = '';
										$size_info_trans = '';
										$cooking_ref_trans = '';
										if ( $this->getOptionAdmin( "enabled_multiple_translation" ) == 2 ) {
											$food_info = $this->getFoodItem( $val[ 'item_id' ] );
											$food_infos[ 'item_name_trans' ] = !empty( $food_info[ 'item_name_trans' ] ) ? json_decode( $food_info[ 'item_name_trans' ], true ) : '';
											if ( !empty( $size_words ) ) {
												$size_info_trans = $this->getSizeTranslation( $size_words, $mid );
											}
											if ( !empty( $val[ 'cooking_ref' ] ) ) {
												$cooking_ref_trans = $this->getCookingTranslation( $val[ 'cooking_ref' ], $mid );
											}
										}
										$htm .= '<tr id=' . $tr_row . '>';
										$htm .= '<td class="text-left" width="10%">' . $tr_row . '</td>';
										$htm .= '<td class="text-left" width="10%">';
										if ( $receipt == false ) {
											$htm .= '<a href="javascript:void(0)" class="edit_pos_item text-info p-r-10" data-row="' . $key . '" rel="' . $val[ 'item_id' ] . '" data-toggle="tooltip" data-placement="top" data-title="Edit"><i class="ti-marker-alt"></i></a>';
											$htm .= '<a href="javascript:void(0)" class="delete_pos_item text-danger" data-row="' . $key . '" rel="' . $val[ 'item_id' ] . '" data-toggle="tooltip" data-placement="top" data-title="Delete"><i class="ti-trash"></i></a>';
										}
										$htm .= '</td>';
										$item_array[ $key ] = array( 'item_id' => $val[ 'item_id' ], 'item_name' => isset( $food_item[ $val[ 'item_id' ] ] ) ? $food_item[ $val[ 'item_id' ] ] : '', 'size_words' => $size_words, 'qty' => $val[ 'qty' ], 'normal_price' => prettyFormat( $val[ 'price' ] ), 'discounted_price' => $price, 'discount' => $val[ 'discount' ], 'order_notes' => isset( $val[ 'notes' ] ) ? $val[ 'notes' ] : '', 'cooking_ref' => isset( $val[ 'cooking_ref' ] ) ? $val[ 'cooking_ref' ] : '', 'ingredients' => isset( $val[ 'ingredients' ] ) ? $val[ 'ingredients' ] : '', 'non_taxable' => isset( $val[ 'non_taxable' ] ) ? $val[ 'non_taxable' ] : 1, 'category_id' => isset( $val[ 'category_id' ] ) ? $val[ 'category_id' ] : '', 'category_name' => isset( $res_category[ 'category_name_trans' ] ) ? $res_category[ 'category_name' ] : '', 'category_name_trans' => isset( $category_name_trans ) ? $category_name_trans : '', 'item_name_trans' => isset( $food_infos ) ? $food_infos : '', 'size_name_trans' => isset( $size_info_trans ) ? $size_info_trans : '', 'cooking_name_trans' => isset( $cooking_ref_trans ) ? $cooking_ref_trans : '' );
										$htm .= Widgets::displaySpicyIconByID( $val[ 'item_id' ] );
										$htm .= '<td class="b text-left" width="60%">';
										$htm .= '<label class="font-medium">' . qTranslate( isset( $food_item[ $val[ 'item_id' ] ] ) ? $food_item[ $val[ 'item_id' ] ] : '', 'item_name', $food_infos ) . '</label> ';
										if ( !empty( $size_words || $val[ 'cooking_ref' ] ) ) {
											$htm .= "<span  class=\"label label-light-megna\"> " . qTranslate( $size_words, 'size_name', $size_info_trans ) . '  ' . qTranslate( $val[ 'cooking_ref' ], 'cooking_name', $cooking_ref_trans ) . " </span>";
										}
										if ( !empty( $val[ 'notes' ] ) ) {
											$htm .= "<p class=\"small text-info\">" . $val[ 'notes' ] . "</p>";
										}
										if ( isset( $val[ 'multiAddItem' ] ) ) {
											if ( !empty( $val[ 'multiAddItem' ] ) ) {
												if ( is_array( $val[ 'multiAddItem' ] ) && count( $val[ 'multiAddItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-b-00\">";
													foreach ( $val[ 'multiAddItem' ] as $key => $value ) {
														$htm .= "<h6><small class=\"text-primary\">" . trim( $value[ 'receipee_name' ] ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										if ( isset( $val[ 'singleSubItem' ] ) ) {
											if ( !empty( $val[ 'singleSubItem' ] ) ) {
												if ( is_array( $val[ 'singleSubItem' ] ) && count( $val[ 'singleSubItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-b-0\">";
													foreach ( $val[ 'singleSubItem' ] as $key => $value ) {
														$htm .= "<h6><small class=\"text-primary \">" . trim( $value[ 'addOn_item' ] ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										$htm .= '</td>';
										$htm .= '<td class="text-center" width="10%">';
										if ( !empty( $val[ 'discount' ] ) ) {
											$htm .= "<span class=\"normal-price\"><strike>" . displayPrice( baseCurrency(), prettyFormat( $val[ 'price' ] ) ) . "</strike> </span>" . "<span class=\"sale-price\">" . displayPrice( baseCurrency(), prettyFormat( $price ) ) . "</span>";
										} else {
											$htm .= "<span class=\"base-price\">" . displayPrice( baseCurrency(), prettyFormat( $val[ 'price' ] ) ) . "</span>";
										}
										if ( isset( $val[ 'multiAddItem' ] ) ) {
											if ( !empty( $val[ 'multiAddItem' ] ) ) {
												if ( is_array( $val[ 'multiAddItem' ] ) && count( $val[ 'multiAddItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-t-10\">";
													foreach ( $val[ 'multiAddItem' ] as $key => $value ) {
														$htm .= "<h6><small class=\"text-muted text-left\">" . displayPrice( baseCurrency(), prettyFormat( $value[ 'receipee_price' ] ) ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										if ( isset( $val[ 'singleSubItem' ] ) ) {
											if ( !empty( $val[ 'singleSubItem' ] ) ) {
												if ( is_array( $val[ 'singleSubItem' ] ) && count( $val[ 'singleSubItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-t-10\">";
													foreach ( $val[ 'singleSubItem' ] as $key => $value ) {
														$addSubPrice = Yii::app()->functions->getSubItemPrice( $value[ 'addOn_id' ] );
														$htm .= "<h6><small class=\"text-muted\">" . displayPrice( baseCurrency(), prettyFormat( $addSubPrice, $mid ) ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										$htm .= '</td>';
										$htm .= '<td class="a text-center" width="20%">' . $val[ 'qty' ] . '';
										if ( isset( $val[ 'multiAddItem' ] ) ) {
											if ( !empty( $val[ 'multiAddItem' ] ) ) {
												if ( is_array( $val[ 'multiAddItem' ] ) && count( $val[ 'multiAddItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-t-10\">";
													foreach ( $val[ 'multiAddItem' ] as $key => $value ) {
														$htm .= "<h6><small class=\"text-muted text-left\">" . trim( $value[ 'receipee_qty' ] ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										if ( isset( $val[ 'singleSubItem' ] ) ) {
											if ( !empty( $val[ 'singleSubItem' ] ) ) {
												if ( is_array( $val[ 'singleSubItem' ] ) && count( $val[ 'singleSubItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-t-10\">";
													foreach ( $val[ 'singleSubItem' ] as $key => $value ) {
														$addSubPrice = Yii::app()->functions->getSubItemPrice( $value[ 'addOn_id' ] );
														$htm .= "<h6><small class=\"text-muted\">" . ( 1 ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										$htm .= '</td>';
										$htm .= '<td class="d text-right" width="10%">' . displayPrice( baseCurrency(), prettyFormat( $total_price, $mid ) ) . '';
										if ( isset( $val[ 'multiAddItem' ] ) ) {
											if ( !empty( $val[ 'multiAddItem' ] ) ) {
												if ( is_array( $val[ 'multiAddItem' ] ) && count( $val[ 'multiAddItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-t-10\">";
													foreach ( $val[ 'multiAddItem' ] as $key => $value ) {
														$subaddtotal = $value[ 'receipee_price' ] * $value[ 'receipee_qty' ];
														$htm .= "<h6><small class=\"text-muted text-left\">" . displayPrice( baseCurrency(), prettyFormat( $subaddtotal, $mid ) ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										if ( isset( $val[ 'singleSubItem' ] ) ) {
											if ( !empty( $val[ 'singleSubItem' ] ) ) {
												if ( is_array( $val[ 'singleSubItem' ] ) && count( $val[ 'singleSubItem' ] ) >= 1 ) {
													$htm .= "<div class=\"m-t-10\">";
													foreach ( $val[ 'singleSubItem' ] as $key => $value ) {
														$singleItemPrice = Yii::app()->functions->getSubItemPrice( $value[ 'addOn_id' ] );
														$Singlkesubaddtotal = $singleItemPrice * trim( 1 );
														$htm .= "<h6><small class=\"text-muted\">" . displayPrice( baseCurrency(), prettyFormat( $Singlkesubaddtotal, $mid ) ) . "</small></h6>";
													}
													$htm .= "</div>";
												}
											}
										}
										$htm .= '</td>';
										$taxable_subtotal = 0;
										$tax_amt = 0;
										$tax = Yii::app()->functions->getOption( 'merchant_tax', $mid );
										$tax_amt = $tax;
										$delivery_charges = Yii::app()->functions->getOption( 'merchant_delivery_charges', $mid );
										if ( isset( $_SESSION[ 'shipping_fee' ] ) ) {
											if ( is_numeric( $_SESSION[ 'shipping_fee' ] ) ) {
												$delivery_charges = $_SESSION[ 'shipping_fee' ];
											}
										}
										if ( isset( $data[ 'delivery_charge' ] ) ) {
											$delivery_charges = $data[ 'delivery_charge' ];
										}
										$merchant_packaging_charge = Yii::app()->functions->getOption( 'merchant_packaging_charge', $mid );
										if ( isset( $data[ 'packaging' ] ) ) {
											$merchant_packaging_charge = $data[ 'packaging' ];
										}
										if ( !empty( $delivery_charges ) ) {
											$delivery_charges = unPrettyPrice( $delivery_charges );
										} else $delivery_charges = 0;
										if ( $data[ 'delivery_type' ] == "pickup" || $data[ 'delivery_type' ] == "dinein" ) {
											$delivery_charges = 0;
										}
										if ( $data[ 'delivery_type' ] == "dinein" ) {
											$merchant_packaging_charge = 0;
										}
										/*VOUCHER*/
										$has_voucher = false;
										$less_voucher = 0;
										$voucher_type = "";
										if ( isset( $_SESSION[ 'voucher_code' ] ) ) {
											if ( is_array( $_SESSION[ 'voucher_code' ] ) ) {
												$has_voucher = true;
												$_SESSION[ 'voucher_code' ][ 'amount' ] = unPrettyPrice( $_SESSION[ 'voucher_code' ][ 'amount' ] );
												if ( $_SESSION[ 'voucher_code' ][ 'voucher_type' ] == "fixed amount" ) {
													$less_voucher = $_SESSION[ 'voucher_code' ][ 'amount' ];
												} else {
													$less_voucher = $subtotal * ( $_SESSION[ 'voucher_code' ][ 'amount' ] / 100 );
													$voucher_type = normalPrettyPrice( $_SESSION[ 'voucher_code' ][ 'amount' ] ) . "%";
												}
												$_SESSION[ 'less_voucher' ] = $less_voucher;
											}
										}
										if ( $receipt == true ) {
											$order_ids = isset( $data[ 'order_id' ] ) ? $data[ 'order_id' ] : '';
											if ( isset( $_GET[ 'id' ] ) ) {
												$order_ids = $_GET[ 'id' ];
											}
											$order_infos = $this->getOrderInfo( $order_ids );
											if ( !empty( $order_infos[ 'voucher_code' ] ) ) {
												$has_voucher = true;
												if ( $order_infos[ 'voucher_type' ] == "fixed amount" ) {
													$less_voucher = $order_infos[ 'voucher_amount' ];
												} else {
													$voucher_type = normalPrettyPrice( ( integer )$order_infos[ 'voucher_amount' ] ) . "%";
													$less_voucher = $subtotal * ( $order_infos[ 'voucher_amount' ] / 100 );
												}
											} else $has_voucher = false;
										}
										/*GET CALCULATION METHOD*/
										$calculation_method = '';
										if ( $receipt == true ) {
											$calculation_method = $order_infos[ 'calculation_method' ];
										} else {
											$calculation_method = FunctionsV3::getReceiptCalculationMethod();
										}
										if ( $receipt == true ) {
											if ( $calculation_method == 2 ) {
												$has_voucher_orig = $has_voucher;
												$less_voucher_orig = $less_voucher;
												$has_voucher = false;
												$less_voucher = 0;
											}
										} else {
											if ( $calculation_method == 2 ) {
												$has_voucher_orig = $has_voucher;
												$less_voucher_orig = $less_voucher;
												$has_voucher = false;
												$less_voucher = 0;
											}
										}
										if ( $less_voucher == true ) {
											$subtotal = $subtotal - $less_voucher;
											if ( $food_taxable == false ) {
												$subtotal_non = $subtotal_non - $less_voucher;
											}
										}
										/*PROMO STARTS HERE*/
										$show_discount = false;
										$discounted_amount = 0;
										$merchant_discount_amount = 0;
										if ( isset( $_SESSION[ 'promo_discount' ] ) ) {
											unset( $_SESSION[ 'promo_discount' ] );
										}
										if ( $receipt == true ) {
											$_GET[ 'id' ] = isset( $_GET[ 'id' ] ) ? $_GET[ 'id' ] : $new_order_id;
											if ( $promo_res = $this->getOrderDiscount( $_GET[ 'id' ] ) ) {
												if ( $promo_res[ 'discounted_amount' ] >= 0.1 ) {
													$show_discount = true;
													$merchant_discount_amount = number_format( $promo_res[ 'discount_percentage' ], 0 );
													$discounted_amount = $promo_res[ 'discounted_amount' ];
													$subtotal = $subtotal - $discounted_amount;
													/** check if item is taxable*/
													if ( $food_taxable == false ) {
														$subtotal_non = $subtotal_non - $discounted_amount;
													}
												}
											}
										} else {
											if ( $promo_res = Yii::app()->functions->getMerchantOffersActive( $mid ) ) {
												$merchant_spend_amount = $promo_res[ 'offer_price' ];
												$merchant_discount_amount = number_format( $promo_res[ 'offer_percentage' ], 0 );
												if ( $subtotal >= $merchant_spend_amount ) {
													$show_discount = true;
													$merchant_discount_amount1 = $merchant_discount_amount / 100;
													$discounted_amount = $subtotal * $merchant_discount_amount1;
													$subtotal = $subtotal - $discounted_amount;
													$_SESSION[ 'promo_discount' ] = 1;
													/** check if item is taxable*/
													if ( $food_taxable == false ) {
														$subtotal_non = $subtotal_non - $discounted_amount;
													}
												}
											}
										}
										$free_delivery = false;
										if ( $data[ 'delivery_type' ] == "delivery" ) {
											if ( !isset( $_GET[ 'backend' ] ) ) {
												$free_delivery_above_price = Yii::app()->functions->getOption( "free_delivery_above_price", $mid );
												if ( !empty( $free_delivery_above_price ) ) {
													if ( $subtotal >= $free_delivery_above_price ) {
														$delivery_charges = 0;
														$free_delivery = true;
													}
												}
											}
										}
										if ( Yii::app()->functions->getOption( "merchant_packaging_increment", $mid ) == 2 ) {
											if ( !isset( $data[ 'packaging' ] ) ) {
												$total_cart_item = 0;
												foreach ( $cart_item as $cart_item_x ) {
													$total_cart_item += $cart_item_x[ 'qty' ];
												}
												$merchant_packaging_charge = $total_cart_item * $merchant_packaging_charge;
											}
										}
										if ( FunctionsV3::hasModuleAddon( "pointsprogram" ) ) {
											if ( isset( $_SESSION[ 'pts_redeem_amt' ] ) && $_SESSION[ 'pts_redeem_amt' ] > 0.01 ) {
												$pts_redeem_amt = unPrettyPrice( $_SESSION[ 'pts_redeem_amt' ] );
												$subtotal = unPrettyPrice( $subtotal ) - $pts_redeem_amt;
											} else {
												if ( $receipt == true ) {
													if ( isset( $data[ 'points_discount' ] ) && $data[ 'points_discount' ] > 0.01 ) {
														$pts_redeem_amt = unPrettyPrice( $data[ 'points_discount' ] );
														$subtotal = unPrettyPrice( $subtotal ) - $pts_redeem_amt;
													}
												}
											}
										}
										if ( !empty( $tax ) ) {
											$tax = $tax / 100;
											/** check if item is taxable*/
											$temp_delivery_charges = $delivery_charges;
											if ( Yii::app()->functions->getOption( "merchant_tax_charges", $mid ) == 2 ) {
												$temp_delivery_charges = 0;
											}
											if ( $receipt == true ) {
												if ( isset( $data[ 'donot_apply_tax_delivery' ] ) ) {
													if ( $data[ 'donot_apply_tax_delivery' ] == 2 ) {
														$temp_delivery_charges = 0;
													}
												}
											}
											if ( !isset( $subtotal_non ) ) {
												$subtotal_non = 0;
											}
											if ( $subtotal_non >= 1 ) {
												$temp_subtotal = $subtotal - $subtotal_non;
												$taxable_subtotal = ( $temp_subtotal + $temp_delivery_charges + $merchant_packaging_charge ) * $tax;
												$no = prettyFormat( $val[ 'price' ] ) * $val[ 'qty' ];
												$temp_tax_calculation = ( $no + $temp_delivery_charges + $merchant_packaging_charge ) * $tax;
												$total_taxable_price = $total_taxable_price + $temp_tax_calculation;
											} else {
												$taxable_subtotal = ( $subtotal + $temp_delivery_charges + $merchant_packaging_charge ) * $tax;
											}
										}
										$total = $subtotal + $total_taxable_price + $delivery_charges + $merchant_packaging_charge;
										if ( $has_voucher == true ) {
											if ( $show_discount == true ):
												$htm .= FunctionsV3::receiptRowTotal( t( "Discount" ) . " $merchant_discount_amount%", displayPrice( baseCurrency(), prettyFormat( $discounted_amount, $mid ) ) );
											endif;
											$htm .= FunctionsV3::receiptRowTotal( "Sub Total", displayPrice( baseCurrency(), prettyFormat( $subtotal + $less_voucher, $mid ) ), '', 'cart_subtotal' );
											if ( $receipt == true ) {
												$voucher_code = " - " . $order_infos[ 'voucher_code' ] . "";
											} else $voucher_code = '';
											$htm .= FunctionsV3::receiptRowTotal( Yii::t( "default", "Less Voucher" ) . " " . $voucher_type, "(" . displayPrice( baseCurrency(), prettyFormat( $less_voucher, $mid ) . ")" ) );
											$htm .= FunctionsV3::receiptRowTotal( "Sub Total (Less Voucher)", displayPrice( baseCurrency(), prettyFormat( $subtotal, $mid ) ) );
										} else {
											if ( $show_discount == true ):
												$htm .= FunctionsV3::receiptRowTotal( t( "Discount" ) . " $merchant_discount_amount%", "(" . displayPrice( baseCurrency(), prettyFormat( $discounted_amount, $mid ) ) . ")" );
											endif;
											if ( FunctionsV3::hasModuleAddon( "pointsprogram" ) ) {
												$pts_redeem_amt = 0;
												if ( isset( $_SESSION[ 'pts_redeem_amt' ] ) && $_SESSION[ 'pts_redeem_amt' ] > 0.01 ) {
													$pts_redeem_amt = $_SESSION[ 'pts_redeem_amt' ];
												} else {
													if ( $receipt == true ) {
														if ( isset( $data[ 'points_discount' ] ) && $data[ 'points_discount' ] > 0.01 ) {
															$pts_redeem_amt = $data[ 'points_discount' ];
														}
													}
												}
												if ( $pts_redeem_amt > 0 ) {
													$htm .= FunctionsV3::receiptRowTotal( 'Points Discount', "(" . PointsProgram::price( $pts_redeem_amt ) . ")" );
												}
											}
										}
										if ( !empty( $delivery_charges ) ) {}
											if ( $free_delivery == true ) {
												$htm .= FunctionsV3::receiptRowTotal( "Delivery Fee", t( "Free" ) );
											}
											if ( !empty( $merchant_packaging_charge ) ) {
												if ( $merchant_packaging_charge >= 0.001 ) {
													$htm .= FunctionsV3::receiptRowTotal( "Packaging", displayPrice( baseCurrency(), prettyFormat( $merchant_packaging_charge, $mid ) ) );
												}
											}
											if ( $val[ 'non_taxable' ] == 2 ) {
												$htm .= FunctionsV3::receiptRowTotal( t( "<b>Tax</b> " ) . "$tax_amt%", displayPrice( baseCurrency(), prettyFormat( $temp_tax_calculation ) ) );
											}
											if ( isset( $data[ 'cart_tip_percentage' ] ) ) {
												if ( strlen( $data[ 'cart_tip_percentage' ] ) >= 0.0001 ) {
													$data[ 'tip_enabled' ] = 2;
													$data[ 'tip_percent' ] = $data[ 'cart_tip_percentage' ];
												}
											}
											if ( isset( $data[ 'tip_enabled' ] ) ) {
												if ( $data[ 'tip_enabled' ] == 2 && $data[ 'tip_percent' ] >= 0.0001 ) {
													$data[ 'cart_tip_value' ] = $subtotal * $data[ 'tip_percent' ];
													$data[ 'cart_tip_percentage' ] = $data[ 'tip_percent' ] * 100;
													$htm .= FunctionsV3::receiptRowTotal( t( "Tips" ) . " " . number_format( $data[ 'cart_tip_percentage' ], 0 ) . "%", displayPrice( baseCurrency(), prettyFormat( $data[ 'cart_tip_value' ], $mid ) ) );
													$total += $data[ 'cart_tip_value' ];
												}
											}
											if ( isset( $data[ 'card_fee' ] ) ) {
												if ( $data[ 'card_fee' ] >= 0.1 ) {
													$htm .= FunctionsV3::receiptRowTotal( "Card Fee", displayPrice( baseCurrency(), prettyFormat( $data[ 'card_fee' ], $mid ) ) );
													$total += $data[ 'card_fee' ];
												}
											}
											if ( FunctionsV3::hasModuleAddon( "pointsprogram" ) ) {
												$htm .= PointsProgram::cartTotalEarnPoints( $cart_item, $receipt );
											}
											if ( !isset( $pts_redeem_amt ) ) {
												$pts_redeem_amt = 0;
											}
											$htm .= CHtml::hiddenField( "subtotal_order", $subtotal + $less_voucher + $pts_redeem_amt );
											$htm .= CHtml::hiddenField( "subtotal_order2", $subtotal );
											$htm .= CHtml::hiddenField( "subtotal_extra_charge", $delivery_charges + $merchant_packaging_charge + $temp_tax_calculation );
											if ( !isset( $data[ 'cart_tip_percentage' ] ) ) {
												$data[ 'cart_tip_percentage' ] = '';
											}
											$htm .= '</tr>';
											$item_array_total = array( 'subtotal' => prettyFormat( $subtotal ), 'taxable_total' => prettyFormat( $total_taxable_price ), 'delivery_charges' => prettyFormat( $delivery_charges ), 'total' => prettyFormat( $total ), 'tax' => prettyFormat( $tax ), 'tax_amt' => $tax_amt, 'curr' => baseCurrency(), 'mid' => $mid, 'discounted_amount' => prettyFormat( $discounted_amount ), 'merchant_discount_amount' => $merchant_discount_amount, 'merchant_packaging_charge' => $merchant_packaging_charge, 'less_voucher' => $less_voucher, 'voucher_type' => $voucher_type, 'tips' => isset( $data[ 'cart_tip_value' ] ) ? $data[ 'cart_tip_value' ] : '', 'tips_percent' => $data[ 'cart_tip_percentage' ] > 0.1 ? number_format( $data[ 'cart_tip_percentage' ], 0 ) . "%" : '', 'cart_tip_percentage' => $data[ 'cart_tip_percentage' ] > 0.1 ? number_format( $data[ 'cart_tip_percentage' ] ) : '', 'pts_redeem_amt' => isset( $pts_redeem_amt ) ? $pts_redeem_amt : '', 'voucher_value' => isset( $_SESSION[ 'voucher_code' ][ 'amount' ] ) ? $_SESSION[ 'voucher_code' ][ 'amount' ] : '', 'voucher_types' => isset( $_SESSION[ 'voucher_code' ][ 'voucher_type' ] ) ? $_SESSION[ 'voucher_code' ][ 'voucher_type' ] : '' );
											if ( $receipt ) {
												$item_array_total[ 'voucher_value' ] = isset( $data[ 'voucher_amount' ] ) ? $data[ 'voucher_amount' ] : 0;
												$item_array_total[ 'voucher_types' ] = isset( $data[ 'voucher_type' ] ) ? $data[ 'voucher_type' ] : '';
											}
											if ( isset( $data[ 'card_fee' ] ) ) {
												if ( $data[ 'card_fee' ] > 0 ) {
													$item_array_total[ 'card_fee' ] = $data[ 'card_fee' ];
												}
											}
											$this->code = 1;
											$this->msg = $check_data;
											$this->details = array( 'item-count' => $x, 'html' => $htm, 'raw' => array( 'item' => $item_array, 'total' => $item_array_total ) );
											$tr_row++;
										}
										$htm .= '</table>';
									}
									else {
										$this->msg = Yii::t( "default", "No Item added yet " );
										$this->details = "else Condition";
									}
								} else {
									$this->msg = Yii::t( "default", "No Item added yet" );
									$this->details = "else Condition";
								}
							}
							public
							function displayDeliveryOrderHTML( $pos_session_data = '' ) {
								$html = '';
								if ( isset( $_SESSION[ 'pos_session_data' ] ) ) {
									$html .= '<div class="card-actions text-white">';
									$html .= '<h6 class="card-title text-white m-b-0"><i class="fa fa-user"></i>' + $_SESSION[ 'pos_session_data' ][ 'client_name' ] + '</h6>';
									$html .= '</div>';
									$html .= '<a class="text-white" id="clear_client_detail">Clear detail</a>';
								}
								$this->code = 1;
								$this->msg = Yii::t( "default", "displayDeliveryOrderHTML" );
								$this->details = $html;
							}
							public
							function getStaffCategoryList2( $merchant_id ) {
								$data_feed;
								$DbExt = new DbExt;
								$stmt = "SELECT * FROM {{staff_category}} WHERE merchant_id='" . $merchant_id . "' AND status='publish'";
								if ( $res = $DbExt->rst( $stmt ) ) {
									foreach ( $res as $val ) {
										$data_feed[ $val[ 'staff_cat_id' ] ] = $val[ 'staff_cat_name' ];
									}
									return $data_feed;
								}
								return false;
							}
							public
							function getTableInsert( $merchant_id ) {
								$getTable = '';
								$DbExt = new DbExt;
								$stmt = "SELECT
								FC.floor_id,
								FC.floor_name,
								FC.merchant_id,
								FC.status,
								FD.id,
								FD.floor_category_id,
								FD.floor_json_details
								FROM
								{{floorcategory}} as FC
								left join {{floordata}} As FD on FC.floor_id=FD.floor_category_id
								WHERE  FC.merchant_id='" . $merchant_id . "'";

		//$stmt = "select * from {{floorcategory}} as FC left join {{floordata}} As FD on FC.floor_id=FD.floor_category_id  WHERE  FC.merchant_id='" . $merchant_id . "'";
								if ( $res = $DbExt->rst( $stmt ) ) {
									return $res;
								}
								return array( 0 => "Please add Floor" );
							}
							public
							function getStaffMaritialList() {
								return array( 0 => "Single", 1 => "Married", 2 => "Divorsed" );
							}
							public
							function getRequiredStatusList() {
								return array( 1 => "Optional", 2 => "Mandatory" );
							}
							public
							function getTaxMasterType() {
								return array('Flatt' => "Flatt",'Percentage' => "Percentage");
							}
							public function OtherChargesTaxType() {
								return array( 'add' => "Add", 'minus' => "Deduction" );
							}

							public function OtherChargesPercentageFlat() {
								return array('Flatt' => "Flatt",'Percentage' => "Percentage");
							}
							public function stock_entry_tax_name() {
								return array('Exclusive' => "Exclusive",'Inclusive' => "Inclusive",'No-Tax' => "No Tax" );
							}
							public
							function getTableOrderType() {
								$data_feed;
								$DbExt = new DbExt;
								$stmt = "select * from {{orderpos}}";
								if ( $res = $DbExt->rst( $stmt ) ) {
									foreach ( $res as $val ) {
										$data_feed[ $val[ 'ordertype_id' ] ] = $val[ 'ordertype_name' ];
									}
									return $data_feed;
								}
								return false;
							}
							public
							function DisplayAddressBook( $id = '' ) {
								$DbExt = new DbExt;
								$stmt = "select * from {{address_book}} where client_id='$id'";
								if ( $res = $DbExt->rst( $stmt ) ) {
									return $res;
								}
							}
							public
							function getStaffQualificationList() {
								return array(
									0 => "Graduate",
									1 => "Master",
									2 => "PG",
									3 => "UG" );
							}
							public
							function getStaffManagnmentList( $merchant_id = '' ) {
								$data_feed;
								$stmt = "SELECT * FROM {{staff_mgmt}} WHERE merchant_id='" . $merchant_id . "'ORDER BY sequence ASC ";
								$connection = Yii::app()->db;
								$rows = $connection->createCommand( $stmt )->queryAll();
								if ( is_array( $rows ) && count( $rows ) >= 1 ) {
									if ( $this->data == "list" ) {
										foreach ( $rows as $val ) {
											$data_feed[ $val[ 'staff_mgmt_id' ] ] = $val[ 'staff_first_name' ];
										}
										return $data_feed;
									} else return $rows;
								}
								return false;
							}
							public
							function getStaffTimeList( $merchant_id = '' ) {
								$data_feed;
								$stmt = "SELECT * FROM {{scheduler}} WHERE merchant_id='".$merchant_id."'ORDER BY id ASC ";
								$connection = Yii::app()->db;
								$rows = $connection->createCommand( $stmt )->queryAll();
								if (is_array( $rows ) && count( $rows ) >= 1 ) {
									if ( $this->data == "list" ) {
										foreach ( $rows as $key => $val ) {
											$data_feed[$key]['section_id'] = $val['id'];
											$data_feed[$key]['text']       = $val['scheduler_title'];
											$data_feed[$key]['start_date'] = '2019-01-11 03:25:00'; //$val['start_date'];
											$data_feed[$key]['end_date']   = '2019-01-11 03:25:00'; //$val['end_date'];
										}
										return $data_feed;
									} else return $rows;
								}
								return false;
							}
							public
							function voucherlistpos() {
								$mtid = Yii::app()->functions->getMerchantID();
								$date = date( 'Y:m:d' );
								$db_ext = new DbExt;
								$stmt = "SELECT * FROM {{voucher_new}} WHERE expiration >='$date'  and merchant_id='$mtid'";
								if ( $res = $db_ext->rst( $stmt ) ) {
									return $res;
								}
								return false;
							}
							public
							function getKitchenMasterList( $merchant_id = '' ) {
								$data_feed;
								$stmt = "SELECT * FROM {{kitchen_master}} WHERE merchant_id='" . $merchant_id . "'ORDER BY sequence ASC";
								$connection = Yii::app()->db;
								$rows = $connection->createCommand( $stmt )->queryAll();
								if ( is_array( $rows ) && count( $rows ) >= 1 ) {
									if ( $this->data == "list" ) {
										foreach ( $rows as $val ) {
											$data_feed[ $val['kitchen_master_id'] ] = $val[ 'kitchen_name' ];
										}
										return $data_feed;
									} else return $rows;
								}
								return false;
							}
							public
							function getStaffCategoryList( $merchant_id = '' ) {
								$data_feed;
								$stmt = "SELECT * FROM {{staff_category}} WHERE merchant_id='" . $merchant_id . "'ORDER BY sequence ASC ";
								$connection = Yii::app()->db;
								$rows = $connection->createCommand( $stmt )->queryAll();
								if ( is_array( $rows ) && count( $rows ) >= 1 ) {
									if ( $this->data == "list" ) {
										foreach ( $rows as $val ) {
											$data_feed[ $val[ 'staff_cat_id' ] ] = $val[ 'staff_cat_name' ];
										}
										return $data_feed;
									} else return $rows;
								}
								return false;
							}
							public
							function getCategoryList21( $merchant_id = '' ) {
								$data_feed;
								$stmt = "SELECT * FROM {{category}} WHERE merchant_id='" . $merchant_id . "'AND status in ('publish','published') ORDER BY sequence ASC ";
								$connection = Yii::app()->db;
								$rows = $connection->createCommand( $stmt )->queryAll();
								if ( is_array( $rows ) && count( $rows ) >= 1 ) {
									if ( $this->data == "list" ) {
										foreach ( $rows as $val ) {
											$data_feed[ $val[ 'cat_id' ] ] = array( 'category_name' => $val[ 'category_name' ], 'category_description' => $val[ 'category_description' ], 'dish' => $val[ 'dish' ], 'category_name_trans' => $val[ 'category_name_trans' ], 'category_description_trans' => $val[ 'category_description_trans' ] );
										}
										return $data_feed;
									} else return $rows;
								}
								return false;
							}
							public
							function getPosCategoryList21( $merchant_id = '' ) {
								$data_feed;
								$stmt = "SELECT * FROM {{category}} WHERE merchant_id='" . $merchant_id . "'AND status in ('publish','published') ORDER BY sequence ASC ";
								$connection = Yii::app()->db;
								$rows = $connection->createCommand( $stmt )->queryAll();
								if ( is_array( $rows ) && count( $rows ) >= 1 ) {
									if ( $this->data == "list" ) {
										foreach ( $rows as $val ) {

											$data_feed[ $val[ 'cat_id' ] ] = array(
												'category_name' => $val[ 'category_name' ],
												'category_description' => $val[ 'category_description' ],
												'dish' => $val[ 'dish' ],
												'category_name_trans' => $val[ 'category_name_trans' ],
												'category_description_trans' => $val[ 'category_description_trans' ] );
										}
										return $data_feed;
									} else return $rows;
								}
								return false;
							}
							public
							function getstaffCategoryName( $staffcategoryId = '' ) {
								$merchantId = Yii::app()->functions->getMerchantID();
								$DbExt = new DbExt;
								$stmt = "SELECT staff_cat_name FROM {{staff_category}} WHERE merchant_id='" . $merchantId . "' AND staff_cat_id='" . strtolower( $staffcategoryId ) . "' AND  status in ('publish','published') ORDER BY sequence DESC ";
								if ( $res = $DbExt->rst( $stmt ) ) {
									return $res[ 0 ][ 'staff_cat_name' ];
								}
								return array(
									0 => "Please add chef staff category" );
							}
							public function staffCategory($id,$staffcategory = '' ) {
								$merchantId = Yii::app()->functions->getMerchantID();
								$DbExt = new DbExt;
								$stmt = "SELECT staff_cat_id,staff_cat_name FROM {{staff_category}} WHERE merchant_id='" . $merchantId . "' AND staff_cat_name='" . strtolower( $staffcategory ) . "' AND  status in ('publish','published') ORDER BY sequence DESC ";
								if ( $res = $DbExt->rst( $stmt ) ) {

									return $this->staffName($id,$res[ 0 ][ 'staff_cat_id' ] );
								}
								return array(
									0 => "Please add chef staff category" );
							}
							public function staffName($id,$staffcategoryName = '') {
								$chef_val=array();
								if(!$id=="")
								{
									$stmt="SELECT * FROM {{kitchen_master}} WHERE kitchen_master_id NOT IN($id) and merchant_id='".Yii::app()->functions->getMerchantID()."' ORDER BY kitchen_master_id DESC";
								}
								else
								{
									$stmt="SELECT * FROM {{kitchen_master}} WHERE merchant_id='".Yii::app()->functions->getMerchantID()."' ORDER BY kitchen_master_id DESC";
								}
								$connection=Yii::app()->db;
								$rows=$connection->createCommand($stmt)->queryAll();
								if (is_array($rows) && count($rows)>=1)
								{
									foreach ($rows as $key=>$val)
									{
										if(is_array(json_decode($val['chef_id'])))
										{
											foreach(json_decode($val['chef_id']) as $c_key=>$c_value)
											{
												array_push($chef_val,$c_value);
											}
										}
									}
									$merchantId = Yii::app()->functions->getMerchantID();
									$data_feed;
									$DbExt = new DbExt;
									$stmt = "SELECT * FROM {{staff_mgmt}} WHERE merchant_id='".$merchantId."' AND staff_cat_id='".$staffcategoryName."' AND  status in ('publish','published') ORDER BY sequence DESC";
									if ( $res = $DbExt->rst( $stmt ) ) {
										foreach ( $res as $val ) {
											if(in_array($val['staff_mgmt_id'],$chef_val))
											{
												echo "";
											}
											else
											{
												$data_feed[ $val[ 'staff_mgmt_id' ] ] = $val[ 'staff_first_name' ] . ' ' . $val[ 'staff_last_name' ];
											}
										}
										return $data_feed;
									}
									return array(
										0 => "Please add chef" );
								}
							}
							public function unitCategory() {
								$data_feed;
								$merchantId = Yii::app()->functions->getMerchantID();
								$DbExt = new DbExt;
								$stmt = "SELECT * FROM {{unit_category_master}} WHERE  status in ('publish','published') ORDER BY sequence ASC ";
								if ( $res = $DbExt->rst( $stmt ) ) {
									foreach ( $res as $val ) {
										$data_feed[ $val[ 'unit_category_id' ] ] = $val[ 'unit_category_name' ];
									}
									return $data_feed;
								}
								return array(
									0 => "Please add Unit category" );
							}
							public function unitMaster($unit_category_id) {
								$data_feed;
								$merchantId = Yii::app()->functions->getMerchantID();
								$DbExt = new DbExt;
								$stmt = "SELECT * FROM {{unit_master}} WHERE merchant_id='" . $merchantId . "' AND unit_category_id='".$unit_category_id."' AND  status in ('publish','published')  ORDER BY sequence ASC ";
								if ( $res = $DbExt->rst( $stmt ) ) {
									foreach ( $res as $val ) {
										$data_feed[ $val[ 'unit_master_id' ] ] = $val[ 'unit_name' ];
									}
									return $data_feed;
								}
								return array(
									0 => "Please add Unit Name" );
							}
							public
							function getRecipeIngredients( $size_id = '' ) {
								$data_feed;
								$merchantId = Yii::app()->functions->getMerchantID();
								$DbExt = new DbExt;
								$stmt = "SELECT ingridents_json FROM {{cooking_rec}} WHERE merchant_id='" . $merchantId . "' AND id ='" . $size_id . "'";
								if ( $res = $DbExt->rst( $stmt ) ) {
									foreach ( $res as $val ) {
										$someArray = json_decode( $val[ 'ingridents_json' ], true );
										foreach ( $someArray as $k => $v ) {
											$data_feed[ $k ][ 'ingredientId' ]    = $v[ 'ingredients' ];
											$data_feed[ $k ][ 'ingredientName' ]  = $this->ingredients_name( $v[ 'ingredients' ] );
											$data_feed[ $k ][ 'ingredientUnits' ] = $v[ 'units' ];
											$data_feed[ $k ][ 'ingredientQty' ]   = $v[ 'qty' ];
											$data_feed[ $k ][ 'ingredientrequired' ] = $v[ 'required' ];
										}
									}
									return $data_feed;
								}
								return array( 0 => "Please add Recipe" );
							}
							public
							function getTableDataName( $floor_id = '', $table_id = '' ) {
								$table_data = '';
								$db_ext = new DbExt;
								$stmt = "SELECT * from mt_floorcategory as FC  join  mt_floordata as FD on FC.floor_id = FD.floor_category_id  where FC.floor_id=" . $floor_id . " AND FC.status='publish' LIMIT 0,1";
								if ( $res = $db_ext->rst( $stmt ) ) {
									$TableDataName = json_decode( $res[ 0 ][ 'floor_json_details' ] );
									foreach ( $TableDataName as $val ) {
										if ( $table_id == $val->table_id ) {
											$table_data[ 'table_id' ] = $val->table_id;
											$table_data[ 'floor_id' ] = $floor_id;
											$table_data[ 'floor_name' ] = $res[ 0 ][ 'floor_name' ];
											$table_data[ 'table_name' ] = $val->table_name;
											$table_data[ 'table_seat' ] = $val->table_seat;
										}
									}
									return $table_data;
								}
								return false;
							}
							public
							function getDeliveryAddress( $contact_phone = '' ) {
								$table_data = array();
								$db_ext = new DbExt;
		//$stmt = "SELECT * FROM {{client}}  WHERE merchant_id ='".$merchant_id."' AND contact_phone ='".$no."'";
								$stmt = "SELECT * FROM {{client}}  WHERE contact_phone ='" . $contact_phone . "'";

								if ( $res = $db_ext->rst( $stmt ) ) {
									foreach ( $res as $key => $val ) {
										$table_data[ 'client' ][ $key ][ 'id' ] = $val[ 'client_id' ];
										$table_data[ 'client' ][ $key ][ 'client_id' ] = $val[ 'client_id' ];
										$table_data[ 'client' ][ $key ][ 'name' ] = $val[ 'first_name' ] . ' ' . $val[ 'last_name' ];
										$table_data[ 'client' ][ $key ][ 'email_address' ] = $val[ 'email_address' ];
										$table_data[ 'client' ][ $key ][ 'contact_phone' ] = $val[ 'contact_phone' ];
										$table_data[ 'client' ][ $key ][ 'street' ] = $val[ 'street' ];
										$table_data[ 'client' ][ $key ][ 'city' ] = $val[ 'city' ];
										$table_data[ 'client' ][ $key ][ 'state' ] = $val[ 'state' ];
										$table_data[ 'client' ][ $key ][ 'location_name' ] = $val[ 'location_name' ];
										$table_data[ 'client' ][ $key ][ 'zipcode' ] = $val[ 'zipcode' ];
									}

									if ( $res[ 0 ][ 'client_id' ] ) {
				//$stmt1 = "SELECT * FROM {{address_book}}  WHERE merchant_id ='".$merchant_id."' AND client_id ='".$res[0]['client_id']."'";
										$stmt1 = "SELECT * FROM {{address_book}}  WHERE client_id ='" . $res[ 0 ][ 'client_id' ] . "'";

										if ( $res1 = $db_ext->rst( $stmt1 ) ) {
											foreach ( $res1 as $key => $val ) {
												$table_data[ 'address_book' ][ $key ][ 'id' ] = $val[ 'id' ];
												$table_data[ 'address_book' ][ $key ][ 'client_id' ] = $val[ 'client_id' ];
												$table_data[ 'address_book' ][ $key ][ 'name' ] = $res[ 0 ][ 'first_name' ] . ' ' . $res[ 0 ][ 'last_name' ];
												$table_data[ 'address_book' ][ $key ][ 'email_address' ] = $res[ 0 ][ 'email_address' ];
												$table_data[ 'address_book' ][ $key ][ 'contact_phone' ] = $res[ 0 ][ 'contact_phone' ];
												$table_data[ 'address_book' ][ $key ][ 'street' ] = $val[ 'street' ];
												$table_data[ 'address_book' ][ $key ][ 'city' ] = $val[ 'city' ];
												$table_data[ 'address_book' ][ $key ][ 'state' ] = $val[ 'state' ];
												$table_data[ 'address_book' ][ $key ][ 'location_name' ] = $val[ 'location_name' ];
												$table_data[ 'address_book' ][ $key ][ 'zipcode' ] = $val[ 'zipcode' ];
											}
										}
									}
			// if($res[0]['client_id'])
			// {
			//   $stmt2 = "SELECT * FROM {{order_delivery_address}}  WHERE merchant_id ='".$merchant_id."' AND client_id ='".$res[0]['client_id']."'";

			//   if($res2 = $db_ext->rst($stmt2))
			//   {
			//     foreach($res2 as $key => $val)
			//     {
			//       $table_data['order_delivery'][$key]['id']            = $val['id'];
			//       $table_data['order_delivery'][$key]['client_id']     = $val['client_id'];
			//       $table_data['order_delivery'][$key]['name']          = $res[0]['first_name'].' '.$res[0]['last_name'];
			//       $table_data['order_delivery'][$key]['email_address'] = $res[0]['email_address'];
			//       $table_data['order_delivery'][$key]['contact_phone'] = $res[0]['contact_phone'];
			//       $table_data['order_delivery'][$key]['street']        = $val['street'];
			//       $table_data['order_delivery'][$key]['city']          = $val['city'];
			//       $table_data['order_delivery'][$key]['state']         = $val['state'];
			//       $table_data['order_delivery'][$key]['location_name'] = $val['location_name'];
			//       $table_data['order_delivery'][$key]['zipcode']       = $val['zipcode'];
			//     }
			//   }
			// }

									return $table_data;
								}
								return false;
							}
							public function getTableName( $floor_id = '', $table_id = '' ) {
								$table_data = '';
								$db_ext = new DbExt;
			//$stmt = "SELECT * from mt_floorcategory as FC  join  mt_floordata as FD on FC.floor_id = FD.floor_category_id  where FC.floor_id=" . $floor_id . " AND FC.status='publish' LIMIT 0,1";
								$stmt = "SELECT * from mt_floorcategory as FC  join  mt_floordata as FD on FC.floor_id = FD.floor_category_id  where FC.floor_id=" . $floor_id . " AND FC.status='publish' LIMIT 0,1";

								if ( $res = $db_ext->rst( $stmt ) ) {
									$TableDataName = json_decode( $res[ 0 ][ 'floor_json_details' ] );

									foreach ( $TableDataName as $val ) {
										if ( $table_id == $val->table_id ) {
											$table_data[ 'table_id' ] = $val->table_id;
											$table_data[ 'floor_id' ] = $floor_id;
											$table_data[ 'floor_name' ] = $res[ 0 ][ 'floor_name' ];
											$table_data[ 'table_name' ] = $val->table_name;
											$table_data[ 'table_seat' ] = $val->table_seat;
										}

									}
									return $table_data;
								}
								return false;
							}
							function getRecipeData( $rec_id = '' ) {
								$DbExt = new DbExt;
								$stmt3 = "SELECT * FROM {{cooking_rec}} WHERE id='$rec_id' ORDER BY receipee_name ASC ";
								$json1 = array();
								if ( $res3 = $DbExt->rst( $stmt3 ) ) {
									foreach ( $res3 as $key => $value ) {
										foreach ( json_decode( $value[ 'ingridents_json' ], true ) as $k => $v ) {
											$json1[ 'ingredients' ][ $k ][ 'ingredients_id' ] = $v[ 'ingredients' ];
											$json1[ 'ingredients' ][ $k ][ 'ingredients' ] = $this->ingredients_name( $v[ 'ingredients' ] );
											$json1[ 'ingredients' ][ $k ][ 'required' ] = $v[ 'required' ];
											$json1[ 'ingredients' ][ $k ][ 'base_qty' ] = $v[ 'base_qty' ];
											$json1[ 'ingredients' ][ $k ][ 'qty' ] = $v[ 'qty' ];
										}
										$json1[ 'receipee_name' ] = $value[ 'receipee_name' ];
				//return $value['receipee_name'];
										return $json1;
									}

								}
							}
							function AvailableStockingredient( $ingredient_id ) {
								$merchant_id = $this->getMerchantId();
								$DbExt = new DbExt;
								$stmt = "SELECT item_json FROM  {{stock_entry}}  WHERE merchant_id='$merchant_id'";
								if ( $res = $DbExt->rst( $stmt ) ) {
									if ( is_array( $res ) && count( $res ) >= 1 ) {
										$qty_value = 0;
										foreach ( $res as $key => $value ) {
											foreach ( json_decode( $value[ 'item_json' ], true ) as $key_1 => $value_1 ) {
												if ( $value_1[ 'ingredients' ] == $ingredient_id ) {
													if ( isset( $value_1[ 'base_qty' ] ) ) {
														$qty_value = number_format( $qty_value, 8 ) + number_format( $value_1[ 'base_qty' ], 8 );
													}
												}
											}
										}
										return $qty_value;
									} else {
										return false;
									}
								}
								return false;
							}
							function displayCustomerCart($data = '',$client_cart = '', $client_id = ''){
								$item_array = '';
								$this->code = 2;
								$htm = '';
								$mid = isset( $data[ 'merchant_id' ] ) ? $data[ 'merchant_id' ] : '';
								if(isset($client_cart)) {
				/*$htm .= '<div class="grid-stack" data-gs-width="6" data-gs-animate="yes" >';
				$htm .= '<div class="grid-stack-item" data-gs-x="12" data-gs-y="12"  data-gs-width="6" data-gs-height="3">';*/
				/*$htm .= '<div class="container">';
				$htm .= '<div class="rect">';*/
				$htm .= '<div class="card card-inverse card-info ">';
				$htm .= '<div class="card-body">';
				$htm .= '<ul class="list-inline">';
				$htm .= '<input type="hidden" value="'.($client_cart['client_id'] ? $client_cart['client_id'] : '').'" id="client_id" name="client_id">';

				$htm .= '<input type="hidden" value="'.($client_cart['order_update_id'] ? $client_cart['order_update_id'] : '').'" id="order_update_id" name="order_update_id">';

				$htm .= '<input type="hidden" value="'.($client_cart['client_name'] ? $client_cart['client_name'] : '').'" id="client_name" name="client_name">';

				$htm .= '<input type="hidden" value="'.($client_cart['contact_phone'] ? $client_cart['contact_phone'] : '').'" id="mobile_no" name="mobile_no">';

				$htm .= '<input type="hidden" value="'.($client_cart['order_type'] ? $client_cart['order_type'] : '').'" id="order_type" name="order_type">';

				$htm .= '<input type="hidden" value="'.($client_cart['order_type'] ? $client_cart['order_type'] : '').'" id="delivery_type" name="delivery_type">';

				$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Customer Name">'.$client_cart['client_name'].'</h6></li>';
				$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Customer Mobile">'.$client_cart['contact_phone'].'</h6></li>';
				$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Order type">'.$client_cart['order_type'].'</h6></li>';
				if($client_cart['order_type'] == 'dinein'){

					$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Order type"> Floor : '.$client_cart['floorid_table']['floor_name'].'</h6></li>';

					$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Table"> Table : '.$client_cart['floorid_table']['table_name'].'</h6></li>';

					$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Person"> Person : '.$client_cart['tableseat'].' / '.$client_cart['floorid_table']['table_seat'].'</h6></li>';

					if($client_cart['dineininstruction']){
						$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-placement="top" data-title="Instruction"> <i class="fa fa-sticky-note-o" aria-hidden="true"></i> : '.$client_cart['dineininstruction'].' </h6></li>';
					}
				}
				else if($client_cart['order_type'] == 'delivery'){

					$htm .= '<input type="hidden" value="'.($client_cart['order_delivery_date'] ? $client_cart['order_delivery_date'] : '').'" id="order_delivery_date" name="order_delivery_date">';
					$htm .= '<input type="hidden" value="'.($client_cart['order_delivery_time'] ? $client_cart['order_delivery_time'] : '').'" id="order_delivery_time" name="order_delivery_time">';


					$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Order Date"> Delivery Date : '.$client_cart['order_delivery_date'].' </a></h6></li>';

					$htm .= '<li><h6 class="text-white" data-toggle="tooltip" data-placement="top" data-title="Time"> Delivery Date : '.$client_cart['order_delivery_time'].' </a></h6></li>';

					$htm .= '<h6 class="text-white m-l-10">'.$client_cart['select_address']['street'].',';
					$htm .= '<br>'.$client_cart['select_address']['location_name'].',';
					$htm .= '<br>'.$client_cart['select_address']['city'].',';
					$htm .= '<br>'.$client_cart['select_address']['state'].' - '.$client_cart['select_address']['zipcode'].'</h6>';

				}
				else if($client_cart['order_type'] == 'pickup'){

				}
				$htm .= '</ul>';

				$htm .= '<div class="d-flex flex-wrap">';
				$htm .= '<div class="ml-auto"><small class="text-white"><a data-toggle="tooltip" data-placement="top" id="clear_client_detail" data-title="Clear Customer detail ?">[ <i class="fa fa-trash"></i> Clear Detail ]</a></small></div>';
				$htm .= '</div>';
				$htm .= '</div>';
				$htm .= '</div>';

				/*$htm .= '</div>';
				$htm .= '</div>';*/
				/*$htm .= '</div>';*/

				$this->code    = 1;
				$this->msg     = $client_cart;
				$this->details = array('html' => $htm);
			}
			else{
				$this->msg = Yii::t( "default", "client cart empty!" );
			}
		}


		/*function setposorderdata($posorderdata=''){
			$item = array();
			$addon = array();
			if(isset($posorderdata)){
				foreach ($posorderdata as $key => $value) {
					$item[$key]['item_type']        = 'regular_item';
					$item[$key]['category_id']         = $value['category_id'];
					$item[$key]['category_id']         = $value['category_id'];
					$item[$key]['category_name']       = $value['category_name'];
					$item[$key]['category_name_trans'] = $value['category_name_trans'];
					$item[$key]['cooking_name_trans']  = $value['cooking_name_trans'];
					$item[$key]['cooking_rec']         = $value['cooking_rec'];
					$item[$key]['cooking_ref']         = $value['cooking_ref'];
					$item[$key]['discount']            = $value['discount'];
					$item[$key]['discounted_price']    = $value['discounted_price'];
					$item[$key]['item_id']             = $value['item_id'];
					$item[$key]['item_name']           = $value['item_name'];
					$item[$key]['item_name_trans']     = $value['item_name_trans'];
					$item[$key]['kitchen_id']          = $value['kitchen_id'];
					$item[$key]['merchant_id']         = $value['merchant_id'];
					$item[$key]['non_taxable']         = $value['non_taxable'];
					$item[$key]['normal_price']        = $value['normal_price'];
					$item[$key]['order_notes']         = $value['order_notes'];
					$item[$key]['qty']                 = $value['qty'];
					$item[$key]['size_name_trans']     = $value['size_name_trans'];
					$item[$key]['ingredients']         = $value['ingredients'];
					$item[$key]['sub_item']            = $value['sub_item'];

					if(is_array($value['sub_item']) && count($value['sub_item']) >=1){
						foreach($value['sub_item'] as $key_a => $value_a) {
							$sub_item = Yii::app()->functions->getAddonItem($value_a['addon_id']);
							if($value['merchant_id'] == $sub_item['merchant_id']){
								$addon_category_id = json_decode($sub_item['category'],true);
								$addon[$key_a]['item_type']           = 'addon_item';
								$addon[$key_a]['category_id']         = $addon_category_id[0];
								$addon[$key_a]['category_name']       = $value_a['addon_category'];
								$addon[$key_a]['item_id']             = $value_a['addon_id'];
								$addon[$key_a]['item_name']           = $value_a['addon_name'];
								$addon[$key_a]['normal_price']        = $value_a['addon_price'];
								$addon[$key_a]['qty']                 = $value_a['addon_qty'];
								$addon[$key_a]['item_status']         = $value_a['addon_status'];
								$addon[$key_a]['cooking_rec']         = $value_a['cooking_rec'];
								$addon[$key_a]['ingridents']          = $value_a['ingridents'];
								$addon[$key_a]['kitchen_id']          = $sub_item['addon_kitchen_id'];
								$addon[$key_a]['merchant_id']         = $sub_item['merchant_id'];
								$addon[$key_a]['non_taxable']         = $sub_item['non_taxable'];
								$addon[$key_a]['servesize_dish']      = $sub_item['servesize_dish'];
								$addon[$key_a]['sub_item_name_trans'] = $sub_item['sub_item_name_trans'];
							}
						}
					}
					if(is_array($addon) && count($addon) >=1){
						//$key_i = count($item);
						foreach ($addon as $key_i => $value_i) {
							$item[$key_i]['item_type']           = $value_i['addon_item'];
							$item[$key_i]['category_id']         = $value_i['category_id'];
							$item[$key_i]['category_name']       = $value_i['category_name'];
							$item[$key_i]['category_name_trans'] = $value_i['category_name_trans'];
							$item[$key_i]['cooking_name_trans']  = $value_i['cooking_name_trans'];
							$item[$key_i]['cooking_rec']         = $value_i['cooking_rec'];
							$item[$key_i]['cooking_ref']         = $value_i['cooking_ref'];
							$item[$key_i]['discount']            = $value_i['discount'];
							$item[$key_i]['discounted_price']    = $value_i['discounted_price'];
							$item[$key_i]['item_id']             = $value_i['item_id'];
							$item[$key_i]['item_name']           = $value_i['item_name'];
							$item[$key_i]['item_name_trans']     = $value_i['item_name_trans'];
							$item[$key_i]['kitchen_id']          = $value_i['kitchen_id'];
							$item[$key_i]['merchant_id']         = $value_i['merchant_id'];
							$item[$key_i]['non_taxable']         = $value_i['non_taxable'];
							$item[$key_i]['normal_price']        = $value_i['normal_price'];
							$item[$key_i]['order_notes']         = $value_i['order_notes'];
							$item[$key_i]['qty']                 = $value_i['qty'];
							$item[$key_i]['size_name_trans']     = $value_i['size_name_trans'];
							$item[$key_i]['ingredients']         = $value_i['ingredients'];
							//$key_i++;
						}
					}
				}
				return $item;
			}
		} 	*/
} // End of Class
