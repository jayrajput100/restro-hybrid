<?php 

  public function placeOrderPOS()
  {
    $p    = new CHtmlPurifier();
    $mtid = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';
    if(empty($mtid)){
      $this->msg=t("Merchant ID is missing");
      return;
    }

    $waiter_id=isset($this->data['waiter_id'])?$this->data['waiter_id']:'';
    if(empty($waiter_id)){
      $this->msg=t("Please select waiter");
      return;
    }

    //set merchant timezone         
    $mt_timezone = Yii::app()->functions->getOption("merchant_timezone",$mtid);
    if (!empty($mt_timezone)){
      Yii::app()->timeZone = $mt_timezone;
    } 
    
    /*START CHECK IF CLOSING TIME ALREADY*/
    $order_delivery_date=isset($_SESSION['pos_data']['order_delivery_date'])?$_SESSION['pos_data']['order_delivery_date']:'';
    if(!empty($order_delivery_date)){         
      $order_delivery_date=strtolower(date("Y-m-d",strtotime($order_delivery_date)));
    }

    $enabled_merchant_check_closing_time = getOptionA('enabled_merchant_check_closing_time');
    $full_delivery_date = $_SESSION['pos_data']['order_delivery_date']." ".$_SESSION['pos_data']['order_delivery_time'];

    if(!empty($order_delivery_date) && $enabled_merchant_check_closing_time==1){
      $delivery_date=strtolower(date("D",strtotime($order_delivery_date)));
      if(!empty($_SESSION['pos_data']['order_delivery_time'])){
        $delivery_time = date('h:i A',strtotime($full_delivery_date));
      }   
      else{
        $delivery_time = date('h:i A',strtotime(date('c')));  
      }
      
      if ( !Yii::app()->functions->isMerchantOpenTimes($mtid,$delivery_date,$delivery_time)){           
        $this->msg=t("Sorry but merchant is already close");
        return ;
      } 
    }
    /*END CHECK IF CLOSING TIME ALREADY*/
    
    /**START re-check delivery address */ 
    if ($_SESSION['pos_data']['order_type']=="delivery")
    {
      if(!FunctionsV3::isSearchByLocation())
      {
        if (!FunctionsV3::reCheckDelivery($mtid,$this->data)) 
        {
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
          $params_check=
          array('state_id'      => $this->data['state_id'],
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

    $this->data['merchant_id'] = $_SESSION['kr_merchant_id']; 
    $default_order_status      = Yii::app()->functions->getOption("default_order_status",$_SESSION['kr_merchant_id']);
    $order_item                = isset($_SESSION['kr_item1'])?$_SESSION['kr_item1']:''; 
    
    if (is_array($order_item) && count($order_item)>=1) 
    {
      Yii::app()->functions->displayPosOrderHTML($this->data,$_SESSION['kr_item1']);

      if ( Yii::app()->functions->code == 1)
      {
        /*ITEM TAXABLE*/              
        $apply_tax=0;         
        if(!empty($mtid))
        {
          $apply_tax=getOption($mtid,'merchant_apply_tax');
          $tax_set=FunctionsV3::getMerchantTax($mtid);
          
          if ( $apply_tax==1 && $tax_set>0)
          {            
            Yii::app()->functions->details['raw']= $_SESSION['cart_item_tax_pos'];
          }     
        }

        $raw=Yii::app()->functions->details['raw'];
        if (is_array($raw) && count($raw)>=1)
        {
          $params=
          array(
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
          'calculation_method'=> FunctionsV3::getReceiptCalculationMethod());
          
          /*FIXED ORDER STATUS*/                            
          if ($this->data['payment_opt']=="cod" || $this->data['payment_opt']=="pyr" || $this->data['payment_opt']=="ccr" || $this->data['payment_opt']=="ocr" ){
            if (!empty($default_order_status)){
              $params['status'] = "pending"; // in POS by Default add Nextway
            } 
            else{
              $params['status']="pending";  
            }  
          }else {
            $params['status']="pending";// in POS by Default add Nextway
          }

          if ($this->data['payment_opt']=="obd"){
            $params['status']="pending";
          }  

          if (isset($raw['total']['discounted_amount'])){
            if ($raw['total']['discounted_amount']>=0.0001){                
              $params['discounted_amount']   = $raw['total']['discounted_amount'];
              $params['discount_percentage'] = $raw['total']['merchant_discount_amount'];
            }
          }  

          /*VOUCHER*/
          $has_voucher=false;
          if (isset($_SESSION['voucher_code'])) {              
            if (is_array($_SESSION['voucher_code'])){                     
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
          if ( Yii::app()->functions->isMerchantCommission($this->data['merchant_id'])){
            $admin_commision_ontop=Yii::app()->functions->getOptionAdmin('admin_commision_ontop');
            if ( $com=Yii::app()->functions->getMerchantCommission($this->data['merchant_id'])){
              $params['percent_commision']=$com;                      
              $params['total_commission'] =($com/100)*$params['total_w_tax'];
              $params['merchant_earnings']=$params['total_w_tax']-$params['total_commission'];
              if ( $admin_commision_ontop==1){
                $params['total_commission'] =($com/100)*$params['sub_total'];
                $params['commision_ontop']  =$admin_commision_ontop;                      
                $params['merchant_earnings']=$params['sub_total']-$params['total_commission'];
              }
            }     
            /** check if merchant commission is fixed  */
            $merchant_com_details=Yii::app()->functions->getMerchantCommissionDetails($this->data['merchant_id']);
            if ( $merchant_com_details['commision_type']=="fixed") {
              $params['percent_commision'] = $merchant_com_details['percent_commision'];
              $params['total_commission']  = $merchant_com_details['percent_commision'];
              $params['merchant_earnings'] = $params['total_w_tax']-$merchant_com_details['percent_commision'];
              $params['commision_type']    = 'fixed';

              if ( $admin_commision_ontop==1){                      
                $params['merchant_earnings']=$params['sub_total']-$merchant_com_details['percent_commision'];
              }
            }            
          }
          /** end commission condition*/
          if(isset($raw['total'])){
            if(isset($raw['total']['merchant_packaging_charge'])){          
              if(is_numeric($raw['total']['merchant_packaging_charge'])){
                $params['packaging'] = $raw['total']['merchant_packaging_charge'];
              }
            }                 
          }
          /** card fee */
          if ( !empty($card_fee) && $card_fee>=0.1){                                
            $params['card_fee']=$card_fee;
          }
          /*if has address book selected*/
          if ( isset($this->data['address_book_id'])){
            if ($address_book=Yii::app()->functions->getAddressBookByID($this->data['address_book_id'])){
              $this->data['street']        = $address_book['street'];
              $this->data['city']          = $address_book['city'];
              $this->data['state']         = $address_book['state'];
              $this->data['zipcode']       = $address_book['zipcode'];
              $this->data['location_name'] = $address_book['location_name'];
            }                 
          }
          $country_code='';
          $country_name='';

          if ( Yii::app()->functions->getOptionAdmin('website_enabled_map_address')==2){
            if (isset($this->data['map_address_toogle'])){
              if ( $this->data['map_address_toogle']==2){
                $geo_res=FunctionsV3::latToAdress($this->data['map_address_lat'],
                  $this->data['map_address_lng']);
                
                if ($geo_res){                          
                  $this->data['street'] = isset($geo_res['address'])?$geo_res['address']." ":'';
                  $this->data['city']   = isset($geo_res['city'])?$geo_res['city']:'';
                  $this->data['state']  = isset($geo_res['state'])?$geo_res['state']:'';
                  $this->data['zipcode']= isset($geo_res['zip'])?$geo_res['zip']:'';
                  $country_code = isset($geo_res['country_code'])?$geo_res['country_code']:'';
                  $country_name = isset($geo_res['country'])?$geo_res['country']:'';
                } 
                else{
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
          if (FunctionsV3::hasModuleAddon("pointsprogram")){
            if (isset($_SESSION['pts_redeem_amt'])){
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
            if(!isset($this->data['is_guest_checkout'])){
              if (FunctionsV3::hasModuleAddon("pointsprogram")){                    
                PointsProgram::saveEarnPoints(
                  isset($_SESSION['pts_earn'])?$_SESSION['pts_earn']:'',
                  Yii::app()->functions->getClientId(),
                  $this->data['merchant_id'],
                  $order_id,
                  $this->data['payment_opt'],
                  $params['status'],
                  $order_id
                );

                if (isset($_SESSION['pts_redeem_points'])){
                  PointsProgram::saveExpensesPoints(
                    $_SESSION['pts_redeem_points'],
                    $_SESSION['pts_redeem_amt'],
                    Yii::app()->functions->getClientId(),
                    $this->data['merchant_id'],
                    $order_id,
                    $this->data['payment_opt']
                  );
                }
              }
            }
            /** add delivery address */
            if ($_SESSION['pos_data']['order_type']=="delivery"){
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
              if (!empty($country_name)){
                $params_address['country']=$country_name;
              }       

              if(isset($this->data['map_address_lat'])){
                if(!empty($this->data['map_address_lat'])){
                  $params_address['google_lat']=$this->data['map_address_lat'];
                }
              }

              if(isset($this->data['map_address_lng'])){
                if(!empty($this->data['map_address_lng'])){
                  $params_address['google_lng']=$this->data['map_address_lng'];
                }
              }

              if(isset($geo_res)){
                if(isset($geo_res['formatted_address'])){
                  $params_address['formatted_address']=$geo_res['formatted_address'];
                }
              }

              if(isset($this->data['area_name'])){
                $params_address['area_name']=$this->data['area_name'];
              }

              if(isset($this->data['map_accurate_address_lat'])){
                if(!empty($this->data['map_accurate_address_lat'])){
                  $params_address['google_lat']=$this->data['map_accurate_address_lat'];
                }
              }
              if(isset($this->data['map_accurate_address_lng'])){
                if(!empty($this->data['map_accurate_address_lng'])){
                  $params_address['google_lng']=$this->data['map_accurate_address_lng'];
                }
              }
              
              $this->insertData("{{order_delivery_address}}",$params_address);

              /** quick update mobile*/
              $params_mobile=array(
                'contact_phone'=> $p->purify($_SESSION['pos_data']['contact_phone']),
                'location_name'=> isset($_SESSION['pos_data']['location_name'])?$p->purify($_SESSION['pos_data']['location_name']):''
              );
              $this->updateData("{{client}}",$params_mobile,'client_id',
                Yii::app()->functions->getClientId());
            }
            /*VOUCHER*/
            if ($has_voucher==TRUE){
              Yii::app()->functions->updateVoucher($_SESSION['voucher_code']['voucher_name'],
                Yii::app()->functions->getClientId(),$order_id);                 
            } 

            foreach ($raw['item'] as $val) 
            { 
              $combo_json_data='';
              $combo_json_data=Yii::app()->functions->getComboFoodItemByItemId($val['item_id']);
              $combo_food_type=Yii::app()->functions->getComboFoodTypeByItemId($val['item_id']);
              $sizename_ordetail=isset($val['size_words'])?$val['size_words']:'';

              if($combo_food_type=='Combo')
              {
                $sizename_ordetail='Combo';
              }

              $price = explode("|",$val['price']);        

              $params_order_details = 
              array(
              'order_id'        => $order_id,
              'client_id'       => Yii::app()->functions->getClientId(),
              'item_id'         => isset($val['item_id'])?$val['item_id']:'',
              'item_name'       => isset($val['item_name'])?$val['item_name']:'',
              'order_notes'     => isset($val['order_notes'])?$val['order_notes']:'',
              'normal_price'    => isset($val['normal_price'])?$val['normal_price']:'',
              'discounted_price'=> isset($val['discounted_price'])?$val['discounted_price']:'',
              'size'            => $sizename_ordetail,
              'qty'             => isset($val['qty'])?$val['qty']:'',                    
              'addon'           => isset($val['sub_item'])?json_encode($val['sub_item']):'',
              'cooking_ref'     => isset($val['cooking_ref'])?$val['cooking_ref']:'',
              'cooking_rec'     => isset($val['cooking_rec'])?$val['cooking_rec']:'',
              'ingredients'     => isset($val['ingredients'])?json_encode($val['ingredients']):'',
              'combo_food_items'=> isset($combo_json_data)? $combo_json_data:'',
              'non_taxable'     => isset($val['non_taxable'])?$val['non_taxable']:1,
              'completed_qty'   => 0, 
              'gross_total'     => 0, 
              'subtotal'        => 0, 
              'item_status'     => 'not_ready', 
              'item_time'       => '', 
              'process_time'    => '', 
              'kitchen_id'      => $val['kitchen_id'] ? $val['kitchen_id']:0);

              $this->insertData("{{order_details}}",$params_order_details);
            }

            /*PICKUP TRANSACTION SAVE MOBILE NUMBER*/
            if ($_SESSION['pos_data']['order_type']=="pickup")
            {                   
              $this->updateData("{{client}}", array('contact_phone'=>$_SESSION['pos_data']['contact_phone'] ),'client_id', Yii::app()->functions->getClientId());
            }
            $this->code=1;
            switch ($this->data['payment_opt'])
            {
              case "cod":
              case "ccr":                     
              $this->msg=Yii::t("default","Your order has been placed.");
              break;

              case "obd":                 
              FunctionsV3::sendBankInstructionPurchase($mtid, $order_id, isset($params['total_w_tax'])?$params['total_w_tax']:0, Yii::app()->functions->getClientId());
              $this->msg=Yii::t("default","Your order has been placed.");
              break;
              
              default:  
              $this->msg=Yii::t("default","Please wait while we redirect...");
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