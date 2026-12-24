<?php
class Functions extends CApplicationComponent
{
  public $data;

  public $sms_msg;

  public $code = 2;

  public $msg;

  public $details;

  public $db_ext;

  public $has_session = false;

  public $search_result_total = 0;

  public $additional_details;

  public function __construct()
  {
    $this->db_ext = new DbExt;
  }
  public function isAdminLogin()
  {
    $is_login = false;

    if ($this->validateAdminSession())
    {
      return true;
    }
    return false;
  }
//   public function in_array_r($needle='', $haystack='', $strict = false) {
//     foreach ($haystack as $item) {
//         if (($strict ? $item === $needle : $item == $needle) || (is_array($item) && in_array_r($needle, $item, $strict))) {
//             return true;
//         }
//     }

//     return false;
// }
  public function getPickupOrder()
  {
    if (isset($_GET['backend']))
    {
      $and = '';
    }
    else
    {
      $and = "AND client_id='" . $this->getClientId() . "'";
    }
    $stmt = "
    SELECT a.*,
    (
    select concat(first_name,' ',last_name) as full_name
    from
    {{client}}
    where
    client_id=a.client_id
    
    ) as full_name,
    
    (
    select email_address
    from
    {{client}}
    where
    client_id=a.client_id
    
    ) as email_address,
    
    (
    select restaurant_name  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id   
    
    ) as merchant_name,
        
    (
    select restaurant_slug  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
        
    ) as restaurant_slug,
    
    (
    select concat(street,' ',city,' ',state,' ',zipcode )
    from
    {{client}}
    where
    client_id=a.client_id
    
    ) as full_address,
    
    (
    select location_name
    from
    {{client}}
    where
    client_id=a.client_id
    
    ) as location_name,
    
    (
    select contact_phone
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as contact_phone,
    
    (
    select credit_card_number
    from
    {{client_cc}}
    where
    cc_id=a.cc_id 
    
    ) as credit_card_number,

    (
    select payment_reference
    from
    {{payment_order}}
    where
    order_id=a.order_id
    order by id desc
    limit 0,1
    ) as payment_reference,
    
    (
    select restaurant_phone   
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
      
    ) as merchant_contact_phone ,
    
    (
    select abn    
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
      
    ) as abn,
        
    (
    select concat(street,' ',city,' ',state,' ',zipcode )
    from

    {{order_delivery_address}}
    where
    order_id=a.order_id
    
    ) as client_full_address,
    
    (
    select location_name
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as location_name1,
    
    (
    select contact_phone
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as contact_phone1
    
     FROM
    {{order}} a
    WHERE
    trans_type='pickup'
  
  
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      return $rows;
      }

    return false;
    }

  public

  function getDeliveryOrder()
    {
    if (isset($_GET['backend']))
      {
      $and = '';
      }
      else
      {
      $and = "AND client_id='" . $this->getClientId() . "'";
      }

    $stmt = "
    SELECT a.*,
    (
    select concat(first_name,' ',last_name) as full_name
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as full_name,
    
    (
    select email_address
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as email_address,
    
    (
    select restaurant_name  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id   
    limit 0,1
    ) as merchant_name,
        
    (
    select restaurant_slug  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
    limit 0,1 
    ) as restaurant_slug,
    
    (
    select concat(street,' ',city,' ',state,' ',zipcode )
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as full_address,
    
    (
    select location_name
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as location_name,
    
    (
    select contact_phone
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as contact_phone,
    
    (
    select credit_card_number
    from
    {{client_cc}}
    where
    cc_id=a.cc_id 
    limit 0,1
    ) as credit_card_number,

    (
    select payment_reference
    from
    {{payment_order}}
    where
    order_id=a.order_id
    order by id desc
    limit 0,1
    ) as payment_reference,
    
    (
    select restaurant_phone   
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
    limit 0,1 
    ) as merchant_contact_phone ,
    
    (
    select abn    
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
    limit 0,1 
    ) as abn,
        
    (
    select concat(street,' ',city,' ',state,' ',zipcode )
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as client_full_address,
    
    (
    select location_name
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as location_name1,
    
    (
    select contact_phone
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as contact_phone1
    
     FROM
    {{order}} a
    WHERE
    trans_type='delivery'
  
  
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      return $rows;
      }

    return false;
    }

  public

  function getAdminInfo()
  {
    /*if (!empty($_COOKIE['kr_user'])){
    $user=json_decode($_COOKIE['kr_user']);
    if (is_numeric($user[0]->admin_id)){
    return $user[0];
    }
    }*/
    if (!empty($_SESSION['kr_user']))
      {
      $user = json_decode($_SESSION['kr_user']);
      if (is_numeric($user[0]->admin_id))
        {
        return $user[0];
        }
      }

    return false;
    }

  public

  function getAdminId()
    {
    if (!empty($_SESSION['kr_user']))
      {
      $user = json_decode($_SESSION['kr_user']);
      if (is_numeric($user[0]->admin_id))
        {
        return $user[0]->admin_id;
        }
      }

    return false;
    }

  public  function isMerchantLogin()
    {
    $is_login = false;
    if (!empty($_SESSION['kr_merchant_user']))
      {
      $user = json_decode($_SESSION['kr_merchant_user']);
      if (is_numeric($user[0]->merchant_id))
        {
          $is_login = true;
        }
      }

    if ($is_login)
      {
       return true;
      }

    return false;
    }

  public  function isChefLogin()
    {
    $is_login = false;
    if (!empty($_SESSION['kr_chef']))
      {
        $user = json_decode($_SESSION['kr_chef']);
        if (is_numeric($user[0]->chef_id))
          {
            $is_login = true;
          }
      }

    if ($is_login)
      {
       return true;
      }
    return false;
    }

  public

  function isWaiterLogin()
    {
    $is_login = false;
    if (!empty($_SESSION['kr_waiter']))
      {
      $user = json_decode($_SESSION['kr_waiter']);
      if (is_numeric($user[0]->waiter_id))
        {
        $is_login = true;
        }
      }

    if ($is_login)
      {
      return true;
      }

    return false;
    }

  public function getMerchantID()
    {
      if(!empty($_SESSION['kr_merchant_user'])){
        $user = json_decode($_SESSION['kr_merchant_user']);
        if(is_array($user) && count($user) >= 1){
          return $user[0]->merchant_id;
          }
        }
      return false;
    }

  public function getMerchantUserName()
    {
    if (!empty($_SESSION['kr_merchant_user']))
      {
      $user = json_decode($_SESSION['kr_merchant_user'], true);

      // dump($user);

      if (is_array($user) && count($user) >= 1)
        {

        // return ucwords($user[0]->contact_name);

        if (isset($user[0]['first_name']))
          {
          return $user[0]['first_name'];
          }
          else return $user[0]['contact_name'];
        }
      }

    return false;
    }


  public  function getChefName()
    {
      if (!empty($_SESSION['kr_chef']))
        {
          $user = json_decode($_SESSION['kr_chef'], true);
          if (is_array($user) && count($user) >= 1)
            {
              if (isset($user[0]))
                {
                   return $user[0];
                }
                else return $user[0];
            }
        }
      return false;
    }

  public  function getWaiterName()
    {
      if (!empty($_SESSION['kr_waiter']))
        {
          $user = json_decode($_SESSION['kr_waiter'], true);
          if (is_array($user) && count($user) >= 1)
            {
              if (isset($user[0]))
                {
                   return $user[0];
                }
                else return $user[0];
            }
        }
      return false;
    }

  public function duplicateKitchenName($kitchen_name,$kitchen_id)
    {
      $mid = $this->getMerchantID();
      $data_feed = '';
      $DbExt = new DbExt;

      if(isset($kitchen_id) && is_numeric($kitchen_id)){
        $stmt  = "SELECT kitchen_name FROM {{kitchen_master}} WHERE merchant_id='". $mid ."' AND kitchen_master_id!='". $kitchen_id ."' AND kitchen_name = '".trim($kitchen_name)."'";
      }
      else{
        $stmt  = "SELECT kitchen_name FROM {{kitchen_master}} WHERE merchant_id='". $mid ."' AND kitchen_name = '".trim($kitchen_name)."'";  
      }
      if($res = $DbExt->rst($stmt)){
        $duplicate_value = preg_replace('/\s*/', '', $res[0]['kitchen_name']);
        $duplicateName  = strtolower($duplicate_value);
        return $duplicateName;
      }
      return false;
    }
  public function checkDuplicateContactNumber($contactNo){
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;
    if(is_numeric($contactNo)){
      $stmt ="SELECT contact_phone FROM {{client}} WHERE merchant_id='".$mid."' AND contact_phone ='".$contactNo."'";
      if($res = $DbExt->rst($stmt)){
        return $res;
      }
      return false;
    }
  }
  public function Check_For_Duplicate_Floor_Name($para_floor_name,$floor_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;
    if (isset($floor_id) && is_numeric($floor_id))
    {
      $stmt  = "SELECT floor_name FROM {{floorcategory}} WHERE merchant_id='". $mid ."' AND floor_id!='". $floor_id ."' AND floor_name = '".trim($para_floor_name)."'";
    }
    else
    {
      $stmt  = "SELECT floor_name FROM {{floorcategory}} WHERE merchant_id='". $mid ."' AND floor_name = '".trim($para_floor_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['floor_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  
  public function Check_For_Duplicate_Staff_Category($para_staff_category,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT staff_cat_name FROM {{staff_category}} WHERE merchant_id='". $mid ."' AND staff_cat_id!='". $para_id ."' AND staff_cat_name = '".trim($para_staff_category)."'";
    }
    else
    {
      $stmt  = "SELECT staff_cat_name FROM {{staff_category}} WHERE merchant_id='". $mid ."' AND staff_cat_name = '".trim($para_staff_category)."'";
    }
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['staff_cat_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Staff_Email($para_staff_email,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT staff_email_address FROM {{staff_mgmt}} WHERE merchant_id='". $mid ."' AND staff_mgmt_id!='". $para_id ."' AND staff_email_address = '".trim($para_staff_email)."'";  
    }
    else
    {
      $stmt  = "SELECT staff_email_address FROM {{staff_mgmt}} WHERE merchant_id='". $mid ."' AND staff_email_address = '".trim($para_staff_email)."'";
    }
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['staff_email_address']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Tax_Name($para_tax_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT tax_master_name FROM {{tax_master}} WHERE merchant_id='". $mid ."' AND tax_master_id!='". $para_id ."' AND tax_master_name = '".trim($para_tax_name)."'";
    }
    else
    {
      $stmt  = "SELECT tax_master_name FROM {{tax_master}} WHERE merchant_id='". $mid ."' AND tax_master_name = '".trim($para_tax_name)."'";  
    }
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['tax_master_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Additional_Tax_Name($para_tax_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT additional_tax_name FROM {{additional_tax}} WHERE merchant_id='". $mid ."' AND additional_tax_id!='". $para_id ."' AND additional_tax_name = '".trim($para_tax_name)."'";
    }
    else
    {
      $stmt  = "SELECT additional_tax_name FROM {{additional_tax}} WHERE merchant_id='". $mid ."' AND additional_tax_name = '".trim($para_tax_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['additional_tax_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Terms_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;
    
    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT terms_name FROM {{payment_terms_master}} WHERE merchant_id='". $mid ."' AND terms_id!='". $para_id ."' AND terms_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT terms_name FROM {{payment_terms_master}} WHERE merchant_id='". $mid ."' AND terms_name = '".trim($para_name)."'";
    }
    
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['terms_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Unit_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT unit_name FROM {{unit_master}} WHERE merchant_id='". $mid ."' AND unit_master_id!='". $para_id ."' AND unit_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT unit_name FROM {{unit_master}} WHERE merchant_id='". $mid ."' AND unit_name = '".trim($para_name)."'";
    }
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['unit_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Store_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;
    
    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT store_name FROM {{store_mgmt}} WHERE merchant_id='". $mid ."' AND store_id!='". $para_id ."' AND store_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT store_name FROM {{store_mgmt}} WHERE merchant_id='". $mid ."' AND store_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['store_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Category_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;
    
    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT category_name FROM {{category}} WHERE merchant_id='". $mid ."' AND cat_id!='". $para_id ."' AND category_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT category_name FROM {{category}} WHERE merchant_id='". $mid ."' AND category_name = '".trim($para_name)."'";  
    }
    
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['category_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Size_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT size_name FROM {{size}} WHERE merchant_id='". $mid ."' AND size_id!='". $para_id ."' AND size_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT size_name FROM {{size}} WHERE merchant_id='". $mid ."' AND size_name = '".trim($para_name)."'";  
    }
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['size_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Cooking_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT cooking_name FROM {{cooking_ref}} WHERE merchant_id='". $mid ."' AND cook_id!='". $para_id ."' AND cooking_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT cooking_name FROM {{cooking_ref}} WHERE merchant_id='". $mid ."' AND cooking_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['cooking_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_SubItem_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT sub_item_name FROM {{subcategory_item}} WHERE merchant_id='". $mid ."' AND sub_item_id!='". $para_id ."' AND sub_item_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT sub_item_name FROM {{subcategory_item}} WHERE merchant_id='". $mid ."' AND sub_item_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['sub_item_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Recipee_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT receipee_name FROM {{cooking_rec}} WHERE merchant_id='". $mid ."' AND id!='". $para_id ."' AND receipee_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT receipee_name FROM {{cooking_rec}} WHERE merchant_id='". $mid ."' AND receipee_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['receipee_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  
  public function Check_For_Duplicate_Merchant_Item_Id_Add($para_name,$para_id,$merchant_id)
  {
    $DbExt = new DbExt;

    $stmt  = "SELECT merchant_item_id FROM {{item}} WHERE merchant_id = '".$merchant_id."' AND merchant_item_id = '".trim($para_name)."'";

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['merchant_item_id']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Merchant_Item_Id_Update($para_name,$para_id,$merchant_id)
  {
    $DbExt = new DbExt;

    $stmt  = "SELECT merchant_item_id FROM {{item}} WHERE  item_id != '".$para_id."' AND merchant_id = '".$merchant_id."' AND merchant_item_id = '".trim($para_name)."'";

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['merchant_item_id']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }

  public function Check_For_Duplicate_Food_Item($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    $stmt  = "SELECT item_name FROM {{item}} WHERE item_name = '".trim($para_name)."'";
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['item_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Food_Item_Update($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    $stmt  = "SELECT item_name FROM {{item}} WHERE item_id != '".$para_id."' AND item_name = '".trim($para_name)."'";
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['item_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  
  public function Check_For_Duplicate_Package_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT title FROM {{packages}} WHERE package_id != '".$para_id."' AND title = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT title FROM {{packages}} WHERE title = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['title']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Cuisine_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT cuisine_name FROM {{cuisine}} WHERE cuisine_id != '".$para_id."' AND cuisine_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT cuisine_name FROM {{cuisine}} WHERE cuisine_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['cuisine_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Voucher_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT voucher_name FROM {{voucher}} WHERE voucher_id != '".$para_id."' AND voucher_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT voucher_name FROM {{voucher}} WHERE voucher_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['voucher_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Dishes_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT dish_name FROM {{dishes}} WHERE voucher_id != '".$para_id."' AND dish_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT dish_name FROM {{dishes}} WHERE dish_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['dish_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  
  public function Check_For_Duplicate_Ingredients_Name($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT ingredients_name FROM {{ingredients}} WHERE ingredients_id != '".$para_id."' AND ingredients_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT ingredients_name FROM {{ingredients}} WHERE ingredients_name = '".trim($para_name)."'";
    }

    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['ingredients_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_AddOn_Category($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT subcategory_name FROM {{subcategory}} WHERE merchant_id='". $mid ."' AND subcat_id!='". $para_id ."' AND subcategory_name = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT subcategory_name FROM {{subcategory}} WHERE merchant_id='". $mid ."' AND subcategory_name = '".trim($para_name)."'";  
    }
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['subcategory_name']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Vendor_Email($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    $stmt  = "SELECT vendor_email FROM {{vendor_master}} WHERE merchant_id='". $mid ."' AND vendor_email = '".trim($para_name)."'";  
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['vendor_email']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function Check_For_Duplicate_Bill_entry($para_name,$para_id)
  {
    $mid = $this->getMerchantID();
    $data_feed = '';
    $DbExt = new DbExt;

    if (isset($para_id) && is_numeric($para_id))
    {
      $stmt  = "SELECT vendor_bill_no FROM {{stock_entry}} WHERE merchant_id='". $mid ."' AND stock_entry_id!='". $para_id ."' AND vendor_bill_no = '".trim($para_name)."'";
    }
    else
    {
      $stmt  = "SELECT vendor_bill_no FROM {{stock_entry}} WHERE merchant_id='". $mid ."' AND vendor_bill_no = '".trim($para_name)."'";  
    }
    
    if($res = $DbExt->rst($stmt))
    {
      $duplicate_value = preg_replace('/\s*/', '', $res[0]['vendor_bill_no']);
      $duplicateName  = strtolower($duplicate_value);
      return $duplicateName;
    }
    return false;
  }
  public function getKitchenNameDrp($merchant_id)
  {
    $data_feed = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{kitchen_master}} WHERE merchant_id='". $merchant_id ."' AND status = 'publish'";
    if ($res = $DbExt->rst($stmt))
    {
      foreach($res as $val)
      {
        $data_feed[$val['kitchen_master_id']] = $val['kitchen_name'];
      }
      return $data_feed;
    }
    return false;
  }
  public function getWaiterNameDrp($merchant_id)
  {
    $data_feed = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{waiter}} WHERE merchant_id='". $merchant_id ."'";
    if ($res = $DbExt->rst($stmt))
    {
      foreach($res as $val)
      {
        $data_feed[$val['waiter_id']] = $val['waiter_name'];
      }
      return $data_feed;
    }
    return false;
  }
  public function getChefNameDrp($merchant_id)
  {      $data_feed = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{chef}} WHERE merchant_id=" .$merchant_id. "";
    if ($res = $DbExt->rst($stmt))
    {
      foreach($res as $val)
        {
          $data_feed[$val['chef_id']] = $val['chef_name'];
        }
       return $data_feed;
    }
    return false;
  }
  public function getKitchenName($id = '')
  {
    $mid = $this->getMerchantID();
    $DbExt = new DbExt;
    $stmt = "SELECT kitchen_master_id,kitchen_name FROM {{kitchen_master}} WHERE kitchen_master_id=".$id."  AND  merchant_id=" .$mid. "  LIMIT 0,1";
     
    if($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }
  public  function getchefNameInKitchen($chef_id = '')
  {
    $mid = $this->getMerchantID();
    $DbExt = new DbExt;
    $stmt = "SELECT chef_id,chef_name FROM {{chef}} WHERE chef_id=".$chef_id." AND  merchant_id=" .$mid. "  LIMIT 0,1";
    
    if($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }

    return false;
  }
  public function getMerchantInfo()
  {
    if (!empty($_SESSION['kr_merchant_user']))
    {
      $user = json_decode($_SESSION['kr_merchant_user']);

      if (is_array($user) && count($user) >= 1)
      {
       return $user;
      }
    }
    return false;
  }
  public function CountryList()
  {
    $cuntry_list = require 'CountryCode.php';
    return $cuntry_list;
  }

  public function Cuisine($list = true)
  {
    $lists[] = 'Please Select';
    $lists = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{cuisine}} ORDER BY sequence ASC";
    
    if ($res = $DbExt->rst($stmt))
    {
      if ($list)
      {
        foreach($res as $val)
        {
          $cuisine_json['cuisine_name_trans'] = !empty($val['cuisine_name_trans']) ? json_decode($val['cuisine_name_trans'], true) : '';
          $lists[$val['cuisine_id']] = qTranslate($val['cuisine_name'], 'cuisine_name', $cuisine_json);
        }
        return $lists;
      }
      return $res;
    }
    return false;
  }
  public function GetCuisine($id = '')
  {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{cuisine}} WHERE cuisine_id=" . FunctionsV3::q($id) . " LIMIT 0,1";

    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }
  public function GetCuisineByName($name = '')
  {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{cuisine}} WHERE cuisine_name LIKE '%$name%' LIMIT 0,1";

    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }

  public function Services()
  {
    return array(1 => Yii::t("default", "Delivery & Pickup"),
                 2 => Yii::t("default", "Delivery Only"),
                 3 => yii::t("default", "Pickup Only"),
                 4 => t("Delivery / Pickup / Dinein"),
                 5 => t("Delivery & Dinein"),
                 6 => t("Pickup & Dinein"),
                 7 => t("Dinein Only"));
  }

  public function DeliveryOptions($merchant_id = '')
  {
    if ($res = $this->getMerchant($merchant_id))
    {
      switch ($res['service'])
      {
        case 2:
          return array('delivery' => Yii::t("default", "Delivery"));
          break;
        case 3:
          return array('pickup' => Yii::t("default", "Pickup"));
          break;
        case 4:
          return array('delivery' => Yii::t("default", "Delivery"),
                       'pickup' => Yii::t("default", "Pickup") ,
                       'dinein' => t("Dinein"));
          break;
        case 5:
          return array('delivery' => Yii::t("default", "Delivery"),
                       'dinein' => t("Dinein"));
          break;
        case 6:
          return array('pickup' => Yii::t("default", "Pickup"),
                       'dinein' => t("Dinein"));
          break;
        case 7:
          return array('dinein' => t("Dinein"));
          break;
        default:
          return array('delivery' => Yii::t("default", "Delivery"),
                       'pickup' => Yii::t("default", "Pickup"));
          break;
      }
    }
    else
    {
      return array('delivery' => Yii::t("default", "Delivery"),
                   'pickup' => Yii::t("default", "Pickup"));
    }
  }
  public function isMerchantExist($contact_email = '')
  {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{merchant}} WHERE contact_email=" . FunctionsV3::q($contact_email) . "
    LIMIT 0,1";
    
    if ($res = $DbExt->rst($stmt))
    {
      return $res;
    }
    return false;
  }

  public function getMerchant($merchant_id = '')
  {
    $DbExt = new DbExt;
    $stmt = "SELECT a.*, (select title from {{packages}} where package_id=a.package_id) as package_name FROM {{merchant}} a WHERE merchant_id=" . FunctionsV3::q($merchant_id) . "LIMIT 0,1";
    
    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }

  public function getMerchantBySlug($slug_id = '')
  {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{merchant}} WHERE restaurant_slug=" . q($slug_id) . " LIMIT 0,1";
    
    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }

  public function getMerchantByToken($token = '')
  {
    if (empty($token))
    {
      return false;
    }

    $DbExt = new DbExt;
    
    $stmt = "SELECT a.*,
    (select title from {{packages}} where package_id = a.package_id) as package_name FROM {{merchant}} a WHERE activation_token=" . FunctionsV3::q($token) . "LIMIT 0,1";
    
    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }

  public function createSlug($merchant_name = '')
  {
    $merchant_name = str_replace("'", '', $merchant_name);
    $DbExt = new DbExt;
    
    $stmt = "SELECT count(*) as total FROM {{merchant}} WHERE restaurant_name LIKE '%" . addslashes($merchant_name) . "%'LIMIT 0,1";

    if ($res = $DbExt->rst($stmt))
    {
      if ($res[0]['total'] == 0)
      {
        return $this->seo_friendly_url($merchant_name);
      }
      else
      {
        return $this->createSlug($merchant_name . $res[0]['total']);
      }
    }
    return $this->seo_friendly_url($merchant_name);
  }

  public function jsLanguageAdmin()
  {
    $link = "<a href=\"" . Yii::app()->request->baseUrl . "/merchant/MerchantStatus/" . "\">" . Yii::t("default", "click here to renew membership") . "</a>";
    return array(
      "deleteWarning"  => Yii::t("default", "You are about to permanently delete the selected items.\n'Cancel' to stop, 'OK' to delete.?"),

      "checkRowDelete" => Yii::t("default", "Please check on of the row to delete.") ,
      "removeFeatureImage" => Yii::t("default", "Remove") ,
      "removeFiles" => Yii::t("default", "Remove Files") ,
      "lastTotalSales" => Yii::t("default", "Last 30 days Total Sales") ,
      "lastItemSales" => Yii::t("default", "Last 30 days Total Sales By Item") ,
      "NewOrderStatsMsg" => Yii::t("default", "New Order has been placed.") ,
      'Hour' => Yii::t("default", "Hour") ,
      'Minute' => Yii::t("default", "Minute") ,
      'processing' => Yii::t("default", "processing.") ,
      'merchantStats' => Yii::t("default", "Your merchant membership is expired. Please renew your membership.") . $link,
      "Status" => Yii::t("default", "Status") ,
      "tablet_1" => Yii::t("default", "No data available in table") ,
      "tablet_2" => Yii::t("default", "Showing _START_ to _END_ of _TOTAL_ entries") ,
      "tablet_3" => Yii::t("default", "Showing 0 to 0 of 0 entries") ,
      "tablet_4" => Yii::t("default", "(filtered from _MAX_ total entries)") ,
      "tablet_5" => Yii::t("default", "Show _MENU_ entries") ,
      "tablet_6" => Yii::t("default", "Loading...") ,
      "tablet_7" => Yii::t("default", "Processing...") ,
      "tablet_8" => Yii::t("default", "Search:") ,
      "tablet_9" => Yii::t("default", "No matching records found") ,
      "tablet_10" => Yii::t("default", "First") ,
      "tablet_11" => Yii::t("default", "Last") ,
      "tablet_12" => Yii::t("default", "Next") ,
      "tablet_13" => Yii::t("default", "Previous") ,
      "tablet_14" => Yii::t("default", ": activate to sort column ascending") ,
      "tablet_15" => Yii::t("default", ": activate to sort column descending") ,
      "trans_1" => Yii::t("default", "Please rate the restaurant before submitting your review!") ,
      "trans_2" => Yii::t("default", "Sorry but you can select only") ,
      "trans_3" => Yii::t("default", "addon") ,
      "trans_4" => Yii::t("default", "Are you sure?") ,
      "trans_5" => Yii::t("default", "Sorry but Minimum order is") ,
      "trans_6" => Yii::t("default", "Please select payment method") ,
      "trans_7" => Yii::t("default", "Mobile number is required") ,
      "trans_8" => Yii::t("default", "Please select your credit card") ,
      "trans_9" => Yii::t("default", "Map not available") ,
      "trans_10" => Yii::t("default", "Are you sure you want to delete this review? This action cannot be undone.") ,
      "trans_11" => Yii::t("default", "Add your recent order to cart?") ,
      "trans_12" => Yii::t("default", "Got a total of _TOTAL_ Merchant to show (_START_ to _END_)") ,
      "trans_13" => Yii::t("default", "Got a total of _TOTAL_ Records to show (_START_ to _END_)") ,
      "trans_14" => Yii::t("default", "ERROR:") ,
      "trans_15" => Yii::t("default", "Sorry but this merchant delivers only with in ") ,
      "trans_16" => Yii::t("default", "miles") ,
      "trans_17" => Yii::t("default", "Notice: Your merchant will not show on search result. Click on Publish your merchant.") ,
      "trans_18" => Yii::t("default", "Continue?") ,
      "trans_19" => Yii::t("default", "You are about to send SMS to") ,
      "trans_20" => Yii::t("default", "customer") ,
      "trans_21" => Yii::t("default", "Browse") ,
      "trans_22" => Yii::t("default", "Invalid Voucher code") ,
      "trans_23" => Yii::t("default", "Remove Voucher") ,
      "trans_24" => Yii::t("default", "Use Voucher") ,
      "trans_25" => Yii::t("default", "Please enter your origin") ,
      "trans_26" => Yii::t("default", "Error: Something went wrong") ,
      "trans_27" => Yii::t("default", "No results found") ,
      "trans_28" => Yii::t("default", "Geocoder failed due to:") ,
      "trans_29" => Yii::t("default", "Please select price") ,
      "trans_30" => Yii::t("default", "Sorry this merchant is closed.") ,
      'Prev' => Yii::t("default", "Prev") ,
      'Next' => Yii::t("default", "Next") ,
      'Today' => Yii::t("default", "Today") ,
      'January' => Yii::t("default", "January") ,
      'February' => Yii::t("default", "February") ,
      'March' => Yii::t("default", "March") ,
      'April' => Yii::t("default", "April") ,
      'May' => Yii::t("default", "May") ,
      'June' => Yii::t("default", "June") ,
      'July' => Yii::t("default", "July") ,
      'August' => Yii::t("default", "August") ,
      'September' => Yii::t("default", "September") ,
      'October' => Yii::t("default", "October") ,
      'November' => Yii::t("default", "November") ,
      'December' => Yii::t("default", "December") ,
      'Jan' => Yii::t("default", "Jan") ,
      'Feb' => Yii::t("default", "Feb") ,
      'Mar' => Yii::t("default", "Mar") ,
      'Apr' => Yii::t("default", "Apr") ,
      'May' => Yii::t("default", "May") ,
      'Jun' => Yii::t("default", "Jun") ,
      'Jul' => Yii::t("default", "Jul") ,
      'Aug' => Yii::t("default", "Aug") ,
      'Sep' => Yii::t("default", "Sep") ,
      'Oct' => Yii::t("default", "Oct") ,
      'Nov' => Yii::t("default", "Nov") ,
      'Dec' => Yii::t("default", "Dec") ,
      'Sun' => Yii::t("default", "Sun") ,
      'Mon' => Yii::t("default", "Mon") ,
      'Tue' => Yii::t("default", "Tue") ,
      'Wed' => Yii::t("default", "Wed") ,
      'Thu' => Yii::t("default", "Thu") ,
      'Fri' => Yii::t("default", "Fri") ,
      'Sat' => Yii::t("default", "Sat") ,
      'Su' => Yii::t("default", "Su") ,
      'Mo' => Yii::t("default", "Mo") ,
      'Tu' => Yii::t("default", "Tu") ,
      'We' => Yii::t("default", "We") ,
      'Th' => Yii::t("default", "Th") ,
      'Fr' => Yii::t("default", "Fr") ,
      'Sa' => Yii::t("default", "Sa") ,
      'Hour' => Yii::t("default", "Hour") ,
      'Minute' => Yii::t("default", "Minute") ,
      'AM' => Yii::t("default", "AM") ,
      'PM' => Yii::t("default", "PM") ,
      "trans_31" => Yii::t("default", "Sorry but Maximum order is") ,
      "trans_32" => Yii::t("default", "Select Some Options") ,
      "trans_33" => Yii::t("default", "No results match") ,
      "trans_34" => Yii::t("default", "New Booking Table") ,
      "trans_35" => t("Restaurant name") ,
      "trans_36" => t("Address") ,
      "trans_37" => t("Order Now") ,
      "trans_38" => t("Pickup Time") ,
      "trans_39" => t("Delivery Time") ,
      "trans_40" => t("Please select payment provider") ,
      "trans_41" => t("Pickup Time is required") ,
      "trans_42" => t("Pickup Date is required") ,
      "trans_43" => t("Delivery Date is required") ,
      "trans_44" => t("Delivery Time is required") ,
      "trans_45" => t("Tip") ,
      "trans_46" => t("You must select price for left and right flavor") ,
      'trans_47' => t("You must select at least one addon") ,
      'trans_48' => t("Please drag the marker to select your address") ,
      'trans_49' => t("You can drag the map marker") ,
      'trans_50' => t("Is this address correct") ,
      'trans_51' => t("Sorry but this item is not available") ,
      'trans_52' => t("Please validate Captcha") ,
      'trans_53' => t("SMS code is required") ,
      'find_restaurant_by_name' => t("Find restaurant by name") ,
      'find_restaurant_by_streetname' => t("Find by street name") ,
      'find_restaurant_by_cuisine' => t("Find restaurant by cuisine") ,
      'find_restaurant_by_food' => t("Find restaurant by food") ,
      'read_more' => t("Read more") ,
      'close' => t("Close") ,
      'close_fullscreen' => t("Close fullscreen") ,
      'view_fullscreen' => t("View in fullscreen") ,
      'not_authorize' => t("You are not authorize with this app") ,
      'not_login_fb' => t("Sorry but you are not login with facebook") ,
      'login_succesful' => t("Login Successful") ,
      'you_cannot_edit_order' => t("You cannot edit this order since you have redeem points") ,
      'dinein_time_is_required' => t("Dinein time is required") ,
      'dinein_time' => t("Dine in time")
    );
    }

  public

  function jsLanguageValidator()
    {
    $js_lang = array(
      'requiredFields' => Yii::t("default", "You have not answered all required fields") ,
      'groupCheckedTooFewStart' => Yii::t("default", "Please choose at least") ,
      'badEmail' => Yii::t("default", "You have not given a correct e-mail address")
    );
    return $js_lang;
    }

  public

  function getCategory($cat_id = '')
    {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{category}}
      WHERE
      cat_id=" . FunctionsV3::q($cat_id) . "
      ORDER BY cat_id DESC      
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public

  function getCategory2($cat_id = '')
    {
    $mid = $this->getMerchantID();
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{category}}
      WHERE
      cat_id=" . FunctionsV3::q($cat_id) . "
      AND
      merchant_id=" . FunctionsV3::q($mid) . "
      ORDER BY cat_id DESC      
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

    public function get_largest_merchant_item_id($merchant_id)
    {
      $DbExt = new DbExt;

      $stmt  = "SELECT max(merchant_item_id) as merchant_item_id FROM {{item}} WHERE  merchant_id = '$merchant_id'";

      if($res = $DbExt->rst($stmt))
      {
        $duplicate_value = preg_replace('/\s*/', '', $res[0]['merchant_item_id']);
        $duplicateName  = strtolower($duplicate_value);

        if(!empty($duplicateName))
        {
          return $duplicateName;  
        }
        else
        {
          return '100001';    
        }
      }
      return '100001';
      //return false;
    }

    public function getCategoryList($merchant_id = '')
    {
    $data_feed = '';
    $stmt = "
    SELECT * FROM
    {{category}}
    WHERE 
    merchant_id= " . FunctionsV3::q($merchant_id) . "
    ORDER BY sequence ASC
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      if ($this->data == "list")
        {
        foreach($rows as $val)
          {
          $data_feed[$val['cat_id']] = $val['category_name'];
          }

        return $data_feed;
        }
        else return $rows;
      }

    return false;
    }

  public

  function getSize($id = '')
    {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{size}}
      WHERE
      size_id=" . FunctionsV3::q($id) . "
      LIMIT 0,1     
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public function getSizeList($merchant_id){
      $DbExt = new DbExt;
      $stmt = "SELECT * FROM {{size}} WHERE merchant_id='" . $merchant_id . "' ORDER BY sequence ASC";
      if ($res = $DbExt->rst($stmt)){
        if ($this->data == "list"){
          $data_feed[] = '';
          foreach($res as $val){
            $data_feed[$val['size_id']] = $val['size_name'];
          }return $data_feed;
        }else return $res;
      }return false;
    }
    
  public function getCookingRecList($merchant_id){
      $DbExt = new DbExt;
      $stmt = "SELECT * FROM {{size}} WHERE merchant_id='" . $merchant_id . "' ORDER BY sequence ASC";
      if ($res = $DbExt->rst($stmt)){
        if ($this->data == "list"){
          $data_feed[] = '';
          foreach($res as $val){
            $data_feed[$val['size_id']] = $val['size_name'];
          }return $data_feed;
        }else return $res;
      }return false;
    }
  public function getChefListDropdown($merchant_id = '')
    {
    $data_feed[] = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{chef}} WHERE merchant_id='" . $merchant_id . "' ORDER BY chef_id ASC";
    if ($res = $DbExt->rst($stmt))
      {
      if ($this->data == "list")
        {
        foreach($res as $val)
          {
            $data_feed[$val['chef_id']] = $val['chef_name'];
          }
        return $data_feed;
        }
        else return $res;
      }
    return false;
    }
  public  function getSizeListAll()
    {
    $data_feed[] = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{size}}    
      ORDER BY sequence ASC     
    ";
    if ($res = $DbExt->rst($stmt))
      {
      if ($this->data == "list")
        {
        foreach($res as $val)
          {
          $data_feed[$val['size_id']] = $val['size_name'];
          }

        return $data_feed;
        }
        else return $res;
      }

    return false;
    }

  public

  function getCookingRef($id = '')
    {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{cooking_ref}}
      WHERE
      cook_id=" . FunctionsV3::q($id) . "
      LIMIT 0,1
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public

  function get_chef_id($id = '')
    {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{item}}
      WHERE
      item_id='" . $id . "'
      LIMIT 0,1
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public

  function getCookingRefList($merchant_id = '')
    {
    $data_feed = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{cooking_ref}}
      WHERE
      merchant_id=" . FunctionsV3::q($merchant_id) . "
      ORDER BY sequence ASC     
    ";
    if ($res = $DbExt->rst($stmt))
      {
      if ($this->data == "list")
        {
        foreach($res as $val)
          {
          $data_feed[$val['cook_id']] = $val['cooking_name'];
          }

        return $data_feed;
        }
        else return $res;
      }

    return false;
    }

  public

  function getCookingRefAll()
    {
    $data_feed = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{cooking_ref}}     
      ORDER BY sequence ASC     
    ";
    if ($res = $DbExt->rst($stmt))
      {
      if ($this->data == "list")
        {
        foreach($res as $val)
          {
          $data_feed[$val['cook_id']] = $val['cooking_name'];
          }

        return $data_feed;
        }
        else return $res;
      }

    return false;
    }

  public

  function getAddonCategory($subcat_id = '')
    {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{subcategory}}
      WHERE
      subcat_id=" . FunctionsV3::q($subcat_id) . "
      ORDER BY subcat_id DESC     
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public

  function getAddonCategory2($subcat_id = '')
    {
    $mid = $this->getMerchantID();
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{subcategory}}
      WHERE
      subcat_id=" . FunctionsV3::q($subcat_id) . "
      AND
      merchant_id='$mid'
      ORDER BY subcat_id DESC     
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public

  function getSubcategory()
    {
    $data_feed = '';
    $stmt = "
    SELECT * FROM
    {{subcategory}}
    WHERE
    merchant_id=" . FunctionsV3::q(Yii::app()->functions->getMerchantID()) . "    
    ORDER BY sequence ASC
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      if ($this->data == "list")
        {
        foreach($rows as $val)
          {
          $data_feed[$val['subcat_id']] = $val['subcategory_name'];
          }

        return $data_feed;
        }
        else return $rows;
      }

    return false;
    }

  public

  function getSubcategory2($merchant_id = '')
    {
    if (isset($_SESSION['kr_merchant_id']))
      {
      $merchant_id = $_SESSION['kr_merchant_id'];
      }

    $data_feed = '';
    $stmt = "
    SELECT * FROM
    {{subcategory}}
    WHERE
    merchant_id=" . FunctionsV3::q($merchant_id) . "  
    AND status in ('publish','published')
    ORDER BY sequence ASC
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      if ($this->data == "list")
        {
        foreach($rows as $val)
          {
          $data_feed[$val['subcat_id']] = $val['subcategory_name'];
          }

        return $data_feed;
        }
        else return $rows;
      }

    return false;
    }

  public

  function getAddonItem($sub_item_id = '', $sortby = 'sub_item_id')
    {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{subcategory_item}} WHERE sub_item_id=" . FunctionsV3::q($sub_item_id) . " AND status in ('publish','published') ORDER BY $sortby DESC";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public

  function getAddonItem2($sub_item_id = '', $sortby = 'sub_item_id')
    {
    $mid = $this->getMerchantID();
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{subcategory_item}}
      WHERE
      sub_item_id=" . FunctionsV3::q($sub_item_id) . "
      AND
      merchant_id=" . FunctionsV3::q($mid) . "
      ORDER BY $sortby DESC     
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res[0];
      }

    return false;
    }

  public

  function getAddonItemListByMerchant($merchant_id = '')
    {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{subcategory_item}}
      WHERE
      merchant_id=" . FunctionsV3::q($merchant_id) . "
      ORDER BY sequence ASC
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res;
      }

    return false;
    }

  public

  function getAddonItemList($category = '')
    {
    $data_feed = '';
    $category = '%"' . $category . '"%';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{subcategory_item}}
      WHERE
      category like '$category'
      ORDER BY sequence ASC
    ";
    if ($res = $DbExt->rst($stmt))
      {
      foreach($res as $val)
        {
        $data_feed[$val['sub_item_id']] = $val['sub_item_name'];
        }

      return $data_feed;
      }

    return false;
    }

  public

  function getAddOnList($merchant_id = '')
    {
    $datafeed = '';
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
      {{subcategory}}
      WHERE
      merchant_id=" . FunctionsV3::q($merchant_id) . "
      ORDER BY sequence ASC
      ";
    if ($res = $DbExt->rst($stmt))
      {
      foreach($res as $val)
        {
        $datafeed[] = array(
          'addon_id' => $val['subcat_id'],
          'addon_item_name' => $val['subcategory_name'],
          'item' => $this->getAddonItemList($val['subcat_id'])
        );
        }

      return $datafeed;
      }

    return false;
    }

  public

  function getAddOnLists($merchant_id = '')
    {
    $data_feed = '';
    $stmt = "
    SELECT * FROM
    {{subcategory}}
    WHERE 
    merchant_id=" . FunctionsV3::q($merchant_id) . "
    ORDER BY sequence ASC
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      if ($this->data == "list")
        {
        foreach($rows as $val)
          {

          // $data_feed[$val['cat_id']]=$val['category_name'];

          $data_feed[$val['subcat_id']] = $val['subcategory_name'];
          }

        return $data_feed;
        }
        else return $rows;
      }

    return false;
    }

  public  function merchantMenu()
    { 
      $kitchen_manage = array(
        'visible'     => $this->hasMerchantAccess("kitchen-manage") ,
        'tag'         => 'kitchen-manage',
        'label'       => '<i class="fa fa-cutlery"></i><span class="hide-menu">' . Yii::t("default", 'Kitchen Manage') . '</span>',
        'url'         => array('#'),
        'linkOptions' => array(
          'class'     => 'has-arrow waves-effect waves-dark'
        ) ,
        'items' => array(
          array(
            'visible' => $this->hasMerchantAccess("KitchenMaster") ,
            'tag' => "KitchenMaster",
            'label' => Yii::t("default", "Kitchen Master") ,
            'url' => array(
              '/merchant/KitchenMaster'
            )
          ) ,
          array(
            'visible' => $this->hasMerchantAccess("KitchenAllocation") ,
            'tag' => "KitchenAllocation",
            'label' => Yii::t("default", "Kitchen Allocation") ,
            'url' => array(
              '/merchant/KitchenAllocation'
            )
          )
        )
      );

    $table_manage = array(
      'visible'     => $this->hasMerchantAccess("table-manage") ,
      'tag'         => 'table-manage',
      'label'       => '<i class="fa fa-th"></i><span class="hide-menu">' . Yii::t("default", 'Table Manage') . '</span>',
      'url'         => array('#'),
      'linkOptions' => array(
        'class'     => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("FloorCategory") ,
          'tag' => "FloorCategory",
          'label' => Yii::t("default", "Floor Category") ,
          'url' => array(
            '/merchant/FloorCategory'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("FloorTable") ,
          'tag' => "FloorTable",
          'label' => Yii::t("default", "Floor Table") ,
          'url' => array(
            '/merchant/FloorTable'
          )
        )
      )
    );
    $staff_manage = array(
      'visible' => $this->hasMerchantAccess("staff-manage") ,
      'tag' => 'staff-manage',
      'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t("default", 'Staff Manage') . '</span>',
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("StaffCategory") ,
          'tag' => "StaffCategory",
          'label' => Yii::t("default", "Staff Category") ,
          'url' => array(
            '/merchant/StaffCategory'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("StaffManagnment") ,
          'tag' => "StaffManagnment",
          'label' => Yii::t("default", "Staff Managnment") ,
          'url' => array(
            '/merchant/StaffManagnment'
          )
        )
      )
    );
    $tax_manage = array(
      'visible' => $this->hasMerchantAccess("tax-manage") ,
      'tag' => 'tax-manage',
      'label' => '<i class="fa fa-gavel"></i><span class="hide-menu">' . Yii::t("default", 'Tax Manage') . '</span>',
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("TaxMaster") ,
          'tag' => "TaxMaster",
          'label' => Yii::t("default", "Tax Master") ,
          'url' => array(
            '/merchant/TaxMaster'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("OtherCharges") ,
          'tag' => "OtherCharges",
          'label' => Yii::t("default", "OtherCharges") ,
          'url' => array(
            '/merchant/OtherCharges'
          )
        )
      )
    );
    $inventory_menu = array(
      'visible' => $this->hasMerchantAccess("inventory-menu") ,
      'tag' => 'inventory-menu',
      'label' => '<i class="fa fa-cube"></i><span class="hide-menu">' . Yii::t("default", 'Inventory') . '</span>',
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ),


      'items' => array(
         array(
              'visible'=> $this->hasMerchantAccess("PaymentTermMaster") ,
              'tag'    => "PaymentTermMaster",
              'label'  => Yii::t("default", "Payment Term Master") ,
              'url'    => array('/merchant/PaymentTermMaster')
              ),

        array(
          'visible' => $this->hasMerchantAccess("VendorMaster") ,
          'tag' => "VendorMaster",
          'label' => Yii::t("default", "Vendor Master") ,
          'url' => array(
            '/merchant/VendorMaster'
          )
        ) ,
       

        array(
          'visible' => $this->hasMerchantAccess("UnitMaster") ,
          'tag' => "UnitMaster",
          'label' => Yii::t("default", "Unit Master") ,
          'url' => array(
            '/merchant/UnitMaster'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("StoreManagnment") ,
          'tag' => "StoreManagnment",
          'label' => Yii::t("default", "Store Managnment") ,
          'url' => array(
            '/merchant/StoreManagnment'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("StockEntry") ,
          'tag' => "StockEntry",
          'label' => Yii::t("default", "Stock Entry") ,
          'url' => array(
            '/merchant/StockEntry'
          )
        ) 
        
      )
    );
    $items_menu = array(
      'visible' => $this->hasMerchantAccess("items-menu") ,
      'tag' => 'items-menu',
      'label' => '<i class="fa fa-cubes"></i><span class="hide-menu">' . Yii::t("default", 'Items') . '</span>',
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("CategoryList") ,
          'tag' => "CategoryList",
          'label' => Yii::t("default", "Food Category") ,
          'url' => array(
            '/merchant/CategoryList'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("Size") ,
          'tag' => "Size",
          'label' => Yii::t("default", "Size") . '</span>',
          'url' => array(
            '/merchant/Size'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("AddOnCategory") ,
          'tag' => "AddOnCategory",
          'label' => Yii::t("default", "Add On Category") ,
          'url' => array(
            '/merchant/AddOnCategory'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("AddOnItem") ,
          'tag' => "AddOnItem",
          'label' => Yii::t("default", "Add On Item") ,
          'url' => array(
            '/merchant/AddOnItem'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("ingredients") ,
          'tag' => "ingredients",
          'label' => Yii::t("default", "Ingredients") ,
          'url' => array(
            '/merchant/ingredients'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("CookingRef") ,
          'tag' => "CookingRef",
          'label' => Yii::t("default", "Cooking Reference") ,
          'url' => array(
            '/merchant/CookingRef'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("CookingReceipe") ,
          'tag' => "CookingRef",
          'label' => Yii::t("default", "Cooking Receipe") ,
          'url' => array(
            '/merchant/CookingReceipee'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("FoodItem") ,
          'tag' => "FoodItem",
          'label' => Yii::t("default", "Food Item") ,
          'url' => array(
            '/merchant/FoodItem'
          )
        )
      )
    );
    $voucher_menu = array(
      'visible' => $this->hasMerchantAccess("voucher-menu") ,
      'tag' => 'voucher-menu',
      'label' => '<i class="fa fa-tags"></i><span class="hide-menu">' . Yii::t("default", 'Vouchers & Offers') . '</span>',
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("voucher") ,
          'tag' => "voucher",
          'label' => Yii::t("default", "Voucher") ,
          'url' => array(
            '/merchant/voucher'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("offers") ,
          'tag' => "offers",
          'label' => Yii::t("default", "Offers") ,
          'url' => array(
            '/merchant/offers'
          )
        )
      )
    );
    $settings_menu = array(
      'visible' => $this->hasMerchantAccess("settings-menu") ,
      'tag' => 'settings-menu',
      'label' => '<i class="fa fa-gears"></i><span class="hide-menu">' . Yii::t("default", 'Settings') . '</span>',
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("Settings") ,
          'tag' => "Settings",
          'label' => Yii::t("default", "Restaurant Settings") ,
          'url' => array(
            '/merchant/Settings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("gallerysettings") ,
          'tag' => "gallerysettings",
          'label' => Yii::t("default", "Gallery Settings") ,
          'url' => array(
            '/merchant/gallerysettings'
          )
        ) ,
        /*array('visible'=>$this->hasMerchantAccess("receiptSettings"),'tag'=>"receiptSettings",'label'=>'<i class="fa fa-list-alt"></i>'.Yii::t("default","Receipt Settings"),
        'url'=>array('/merchant/receiptSettings')),*/
        array(
          'visible' => $this->hasMerchantAccess("SocialSettings") ,
          'tag' => "SocialSettings",
          'label' => Yii::t("default", "Social Settings") ,
          'url' => array(
            '/merchant/SocialSettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("AlertSettings") ,
          'tag' => "AlertSettings",
          'label' => Yii::t("default", "Alert Notification") ,
          'url' => array(
            '/merchant/AlertSettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("orderStatus") ,
          'tag' => "orderStatus",
          'label' => Yii::t("default", "Order Status") ,
          'url' => array(
            '/merchant/orderStatus'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("shippingrate") ,
          'tag' => "shippingrate",
          'label' => Yii::t("default", "Delivery Charges Rates") ,
          'url' => array(
            '/merchant/shippingrate'
          )
        )
      )
    );
    $payment_list = array(
      'visible' => $this->hasMerchantAccess("payment-gateway") ,
      'tag' => 'payment-gateway',
      'label' => '<i class="fa fa-bank"></i><span class="hide-menu">' . Yii::t("default", 'Payment Gateway' . '</span>') ,
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("cod") ,
          'tag' => 'cod',
          'label' => Yii::t("default", "Cash On delivery") ,
          'url' => array(
            'merchant/codsettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("ocr") ,
          'tag' => 'ocr',
          'label' => Yii::t("default", "Offline Credit Card Payment") ,
          'url' => array(
            'merchant/offlineccsettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("pyp") ,
          'tag' => 'paypal',
          'label' => Yii::t("default", "Paypal") ,
          'url' => array(
            'merchant/paypalSettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("stp") ,
          'tag' => 'stripe',
          'label' => Yii::t("default", "Stripe") ,
          'url' => array(
            'merchant/stripeSettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("mcd") ,
          'tag' => 'mercadopago',
          'label' => Yii::t("default", "Mercadopago") ,
          'url' => array(
            'merchant/mercadopagoSettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("ide") ,
          'tag' => 'ide',
          'label' => Yii::t("default", "Sisow") ,
          'url' => array(
            'merchant/sisowsettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("payu") ,
          'tag' => 'payu',
          'label' => Yii::t("default", "PayUMoney") ,
          'url' => array(
            'merchant/payumoneysettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("pys") ,
          'tag' => 'pys',
          'label' => Yii::t("default", "paysera") ,
          'url' => array(
            'merchant/payserasettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("pyr") ,
          'tag' => 'pyr',
          'label' => Yii::t("default", "Pay On Delivery") ,
          'url' => array(
            'merchant/payondelivery'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("bcy") ,
          'tag' => 'bcy',
          'label' => Yii::t("default", "Barclaycard") ,
          'url' => array(
            'merchant/barclay'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("epy") ,
          'tag' => 'epy',
          'label' => Yii::t("default", "EpayBg") ,
          'url' => array(
            'merchant/epagbg'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("atz") ,
          'tag' => 'atz',
          'label' => Yii::t("default", "Authorize.net") ,
          'url' => array(
            'merchant/authorize'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("obd") ,
          'tag' => 'obd',
          'label' => Yii::t("default", "Offline Bank Deposit") ,
          'url' => array(
            'merchant/obd'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("obdreceive") ,
          'tag' => 'obdreceive',
          'label' => Yii::t("default", "Receive Bank Deposit") ,
          'url' => array(
            'merchant/obdreceive'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("btr") ,
          'tag' => 'btr',
          'label' => Yii::t("default", "Braintree") ,
          'url' => array(
            'merchant/braintreesettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("rzr") ,
          'tag' => 'rzr',
          'label' => Yii::t("default", "Razorpay") ,
          'url' => array(
            'merchant/razor'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("vog") ,
          'tag' => 'vog',
          'label' => Yii::t("default", "voguepay") ,
          'url' => array(
            'merchant/voguepay'
          )
        )
        /*  array('visible'=>$this->hasMerchantAccess("mol"),'tag'=>'mol', 'label'=>'<i class="fa fa-paypal"></i>'.Yii::t("default","Mollie"),
        'url'=>array('merchant/mollie')),
        array('visible'=>$this->hasMerchantAccess("ip8"),'tag'=>'ip8', 'label'=>'<i class="fa fa-paypal"></i>'.Yii::t("default","Ipay88"),
        'url'=>array('merchant/ipay88')),
        array('visible'=>$this->hasMerchantAccess("mri"),'tag'=>'mri', 'label'=>'<i class="fa fa-paypal"></i>'.Yii::t("default","moneris"),
        'url'=>array('merchant/moneris')),                                                            */
      )
    );
    $fax_menu = array(
      'visible' => $this->hasMerchantAccess("fax") ,
      'tag' => 'fax',
      'label' => '<i class="fa fa-fax"></i><span class="hide-menu">' . Yii::t("default", 'Fax') . '</span>',
      'url' => array(
        '#'
      ) ,
      'linkOptions' => array(
        'class' => 'has-arrow waves-effect waves-dark'
      ) ,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("faxstats") ,
          'tag' => 'faxstats',
          'label' => Yii::t("default", "Stats") ,
          'url' => array(
            'merchant/faxstats'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("faxsettings") ,
          'tag' => 'faxsettings',
          'label' => Yii::t("default", "Settings") ,
          'url' => array(
            'merchant/faxsettings'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("faxpurchase") ,
          'tag' => 'faxpurchase',
          'label' => Yii::t("default", "Purchase Fax Credit") ,
          'url' => array(
            'merchant/faxpurchase'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("faxpurchasetrans") ,
          'tag' => 'faxpurchasetrans',
          'label' => Yii::t("default", "Purchase Credit Transactions") ,
          'url' => array(
            'merchant/faxpurchasetrans'
          )
        )
      )
    );
    if (Yii::app()->functions->getOptionAdmin("fax_enabled") != 2)
      {
      $fax_menu = '';
      }

    /*$mtype=$this->getMerchantMembershipType();
    if ( $mtype==2){
    $payment_list='';
    $payment_list=array('visible'=>true,'tag'=>'payment-gateway','label'=>'<i class="fa fa-usd"></i>'.Yii::t("default",'Payment Gateway'),
    'itemOptions'=>array('class'=>''), 'items'=>array(
    array('visible'=>$this->hasMerchantAccess("pyr"),'tag'=>'pyr', 'label'=>'<i class="fa fa-paypal"></i>'.Yii::t("default","Pay On Delivery"),
    'url'=>array('merchant/payondelivery')),
    ));
    }*/
    $merchant_type = FunctionsV3::getMerchantTypeBySession();
    if ($merchant_type == 2)
      {
      $payment_list = '';
      $payment_list = array(
        'visible' => true,
        'tag' => 'payment-gateway',
        'label' => '<i class="fa fa-usd"></i>' . Yii::t("default", 'Payment Gateway') ,
        'itemOptions' => array(
          'class' => ''
        ) ,
        'items' => array(
          array(
            'visible' => $this->hasMerchantAccess("pyr") ,
            'tag' => 'pyr',
            'label' => Yii::t("default", "Pay On Delivery") ,
            'url' => array(
              'merchant/payondelivery'
            )
          )
        )
      );
      }

    $minfo = $this->getMerchantInfo();
    $togle_com = false;
    if ($minfo[0]->is_commission == 2)
      {
      $togle_com = true;
      }

    $togle_com_widrawals = false;
    if ($merchant_type == 2)
      {
      $togle_com_widrawals = true;
      }

    return array(
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => array(
        array(
          'visible' => $this->hasMerchantAccess("DashBoard") ,
          'tag' => "DashBoard",
          'label' => '<i class="mdi mdi-gauge"></i><span class="hide-menu">' . Yii::t("default", "Dashboard") . '</span>',
          'url' => array(
            '/merchant/DashBoard'
          ),
          'linkOptions' => array(
            'class' => 'dashboard'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("Merchant") ,
          'tag' => "Merchant",
          'label' => '<i class="fa fa-user-circle-o"></i><span class="hide-menu">' . Yii::t("default", "Merchant Info") . '</span>',
          'url' => array(
            '/merchant/Merchant'
          )
        ) ,
        $kitchen_manage,
        $table_manage,
        $staff_manage,
        $tax_manage,
        $inventory_menu,
        $items_menu,
        $voucher_menu,
        $settings_menu,
        array(
          'visible' => $this->hasMerchantAccess("tablebook") ,
          'tag' => "tablebook",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Table Booking") . '</span>',
          'url' => array(
            '/merchant/tablebooking'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("invoice") ,
          'tag' => "invoice",
          'label' => '<i class="fa fa-file-text"></i><span class="hide-menu">' . Yii::t("default", "Invoice" . '</span>') ,
          'url' => array(
            '/merchant/invoice'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("mintable") ,
          'tag' => "mintable",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Minimum Order Table") . '</span>',
          'url' => array(
            '/merchant/mintable'
          )
        ) ,

        // commission

        array(
          'visible' => $togle_com,
          'tag' => 'commission',
          'label' => '<i class="fa fa-money"></i><span class="hide-menu">' . Yii::t("default", 'Commission') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $togle_com,
              'tag' => 'statement',
              'label' => t("Statement") ,
              'url' => array(
                'merchant/statement'
              )
            ) ,
            array(
              'visible' => $togle_com,
              'tag' => 'earnings',
              'label' => t("Earnings") ,
              'url' => array(
                'merchant/earnings'
              )
            ) ,
            array(
              'visible' => $togle_com_widrawals,
              'tag' => 'withdrawals',
              'label' => t("Withdrawals") ,
              'url' => array(
                'merchant/withdrawals'
              )
            )
          )
        ) ,
        $payment_list,
        array(
          'visible' => $this->hasMerchantAccess("sms-gateway") ,
          'tag' => 'sms-gateway',
          'label' => '<i class="fa fa-comment"></i><span class="hide-menu">' . Yii::t("default", 'SMS') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->hasMerchantAccess("smsSettings") ,
              'tag' => 'smsSettings',
              'label' => Yii::t("default", "SMS Alert Settings") ,
              'url' => array(
                'merchant/smsSettings'
              )
            ) ,
            array(
              'visible' => $this->hasMerchantAccess("smsBroadcast") ,
              'tag' => 'smsBroadcast',
              'label' => Yii::t("default", "SMS BroadCast") ,
              'url' => array(
                'merchant/smsBroadcast'
              )
            ) ,
            array(
              'visible' => $this->hasMerchantAccess("purchaseSMS") ,
              'tag' => 'purchaseSMS',
              'label' => Yii::t("default", "Purchase SMS Credit") ,
              'url' => array(
                'merchant/purchasesms'
              )
            ) ,
            array(
              'visible' => $this->hasMerchantAccess("purchasesmstransaction") ,
              'tag' => 'purchasesmstransaction',
              'label' => Yii::t("default", "Purchase Credit Transactions") ,
              'url' => array(
                'merchant/purchasesmstransaction'
              )
            )
          )
        ) ,
        $fax_menu,
        array(
          'visible' => $this->hasMerchantAccess("reports") ,
          'tag' => 'reports',
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", 'Reports') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->hasMerchantAccess("salesReport") ,
              'tag' => 'salesReport',
              'label' => Yii::t("default", "Sales Report") ,
              'url' => array(
                'merchant/salesReport'
              )
            ) ,
            array(
              'visible' => $this->hasMerchantAccess("salesSummaryReport") ,
              'tag' => 'salesSummaryReport',
              'label' => Yii::t("default", "Sales Summary Report") ,
              'url' => array(
                'merchant/salesSummaryReport'
              )
            ) ,
            array(
              'visible' => $this->hasMerchantAccess("bookingreport") ,
              'tag' => 'bookingreport',
              'label' => Yii::t("default", "Booking Summary Report") ,
              'url' => array(
                'merchant/bookingreport'
              )
            )
          )
        ) ,
        /*array('tag'=>"home",'label'=>'<i class="fa fa-cog"></i>'.Yii::t("default","Receipt Settings"),
        'url'=>array('/merchant/ReceiptSettings')),*/
        array(
          'visible' => $this->hasMerchantAccess("review") ,
          'tag' => "review",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Chef") . '</span>',
          'url' => array(
            '/merchant/cheflist'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("review") ,
          'tag' => "review",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Waiter") . '</span>',
          'url' => array(
            '/merchant/waiterlist'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("review") ,
          'tag' => "review",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Customer reviews") . '</span>',
          'url' => array(
            '/merchant/review'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("user") ,
          'tag' => "user",
          'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t("default", "User") . '</span>',
          'url' => array(
            '/merchant/user'
          )
        ) ,
        array(
          'tag' => "logout",
          'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t("default", "Logout") . '</span>',
          'url' => array(
            '/merchant/login/logout/true'
          )
        )
      )
    );
    }

  public function chefMenu()
    {
      return array(
        'activeCssClass' => 'active',
        'encodeLabel' => false,
        'items' => array(

          array(
            'visible' => $this->hasMerchantAccess("user") ,
            'tag' => "user",
            'label' => '<i class="fa fa-desktop"></i><span class="hide-menu">' . Yii::t("default", "Order") . '</span>',
            'url' => array('/merchant/chefscreen')
          ) ,

          array(
            'visible' => $this->hasMerchantAccess("user") ,
            'tag' => "user",
            'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t("default", "Chef Order List") . '</span>',
            'url' => array('/merchant/cheforderlist')
          ) ,
          array(
            'tag' => "logout",
            'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t("default", "Logout") . '</span>',
            'url' => array('/merchant/ChefLogin/logout/true')
          )
        )
      );
    }

  public function waiterMenu()
    {
    return array(
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => array(

        array(
          'visible' => $this->hasMerchantAccess("user") ,
          'tag' => "user",
          'label' => '<i class="fa fa-desktop"></i><span class="hide-menu">' . Yii::t("default", "Waiter Screen") . '</span>',
          'url' => array(
            '/merchant/waiterscreen'
          )
        ) ,


        array(
          'visible' => $this->hasMerchantAccess("user") ,
          'tag' => "user",
          'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t("default", "waiter Pos") . '</span>',
          'url' => array(
            '/merchant/pos'
          )
        ) ,
        array(
          'visible' => $this->hasMerchantAccess("user") ,
          'tag' => "user",
          'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t("default", "waiter Order List") . '</span>',
          'url' => array(
            '/merchant/waiterdashboard'
          )
        ) ,
        array(
          'tag' => "logout",
          'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t("default", "Logout") . '</span>',
          'url' => array(
            '/merchant/waiterLogin/logout/true'
          )
        )
      )
    );
    }

  public

  function hasMerchantAccess($tag = '')
    {
    /*LIST OF ACCEPTED CONTROLLER NAME IN MERCHANT*/
    $accepted_tag = array(
      'MerchantStatus',
      'purchaseSMScredit',
      'paypalInit',
      'stripeInit',
      'mercadopagoInit',
      'sisowinit',
      'payuinit',
      'obdinit',
      'pysinit',
      'creditCardInit',
      'smsReceipt',
      'Setlanguage',
      'pay',
      'paymentconfirm',
      'faxreceipt',
      'profile',
      'print'
    );
    if (in_array($tag, $accepted_tag))
      {
      return true;
      }

    /*HIDE TABLE BOOKING IF DISABLED */
    if ($tag == "tablebook")
      {
      $tbl_booking = getOption(self::getMerchantID() , 'merchant_master_table_boooking');
      if ($tbl_booking == 1)
        {
        return false;
        }
      }

    /*HIDE MINIMUM TABLE RATES IF SEARCH TYPE IS BY LOCATION*/
    if ($tag == "mintable")
      {
      if (FunctionsV3::isSearchByLocation())
        {
        return false;
        }
      }

    if ($tag == "invoice")
      {
      if ($merchant_type = FunctionsV3::getMerchantMembershipType(self::getMerchantID()))
        {
        if ($merchant_type == 1)
          {
          return false;
          }
        }
      }

    /*special category*/
    if ($tag == "CategoryList")
      {
      $merchant_category_disabled = getOptionA('merchant_category_disabled');
      if ($merchant_category_disabled == 1)
        {
        return false;
        }
      }

    /*$tag_paymentgateway=array(
    'paypal','stripe','mercadopago','ide','payu','pys','ccr','bcy','epy','pyr',
    'atz','obd','pyp','stp','mcd','ocr','btr','rzr','mri'
    );
    if ( $tag=="obdreceive"){
    $tag='obd';
    }

    if (in_array($tag,$tag_paymentgateway)){
    $list_payment=$this->getMerchantListOfPaymentGateway();
    if (!in_array($tag,(array)$list_payment)){
    return false;
    }
    }*/
    /*CHECK IF ENABLED IN PAYMENT GATEWAY SETTINGS*/
    if ($tag == "obdreceive")
      {
      $tag = 'obd';
      }

    $payment_list = FunctionsV3::PaymentOptionList();
    if (array_key_exists($tag, (array)$payment_list))
      {
      $list_payment_enabled = $this->getMerchantListOfPaymentGateway();
      if (!in_array($tag, (array)$list_payment_enabled))
        {
        return false;
        }
        else
        {
        $master_key = "merchant_switch_master_$tag";
        $master_key_val = getOption(self::getMerchantID() , $master_key);
        if ($master_key_val == 1)
          {
          return false;
          }
        }
      }

    if ($tag == 'sms-gateway')
      {
      $mechant_sms_enabled = Yii::app()->functions->getOptionAdmin('mechant_sms_enabled');
      if ($mechant_sms_enabled == "yes")
        {
        return false;
        }
      }

    if ($tag == "purchaseSMS")
      {
      $mechant_sms_purchase_disabled = Yii::app()->functions->getOptionAdmin('mechant_sms_purchase_disabled');
      if ($mechant_sms_purchase_disabled == "yes")
        {
        return false;
        }
      }

    /*check if table booking is enabled by admin*/
    if ($tag == "tablebooking")
      {
      if (getOptionA('merchant_tbl_book_disabled') == 2)
        {
        return false;
        }
      }

    switch ($tag)
      {
    case "tablebooking":
      $tag = "tablebook";
      break;

    case "paypalSettings":
      $tag = "paypal";
      break;

    case "stripeSettings":
      $tag = "stripe";
      break;

    case "mercadopagoSettings":
      $tag = "mercadopago";
      break;

    case "sisowsettings":
      $tag = "ide";
      break;

    case "payumoneysettings":
      $tag = "payu";
      break;

    case "payserasettings":
      $tag = "pys";
      break;

    case "payondelivery":

      // $tag="ccr";

      $tag = "pyr";
      break;

    default:
      break;
      }

    $info = $this->getMerchantInfo();
    if (is_array($info) && count($info) >= 1)
      {
      $info = (array)$info[0];
      if (isset($info['merchant_user_id']))
        {
        $access = json_decode($info['user_access']);
        $tag = strtolower($tag);
        $access = array_map('strtolower', $access);
        if (in_array($tag, (array)$access))
          {
          return true;
          }
        }
        else return true;
      }

    return false;
    }

  public

  function adminMenu()
    {
    return array(
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => array(
        array(
          'visible' => $this->AA('dashboard') ,
          'tag' => "dashboard",
          'label' => '<i class="mdi mdi-gauge"></i><span class="hide-menu">' . Yii::t("default", "Dashboard") . '</span>',
          'url' => array(
            '/admin/dashboard'
          ) ,
          'linkOptions' => array(
            'class' => 'dashboard'
          )
        ) ,
        array(
          'visible' => $this->AA('merchant') ,
          'tag' => "merchant",
          'label' => '<i class="fa fa-cutlery"></i><span class="hide-menu">' . Yii::t("default", "Restaurant List") . '</span>',
          'url' => array(
            '/admin/merchant'
          )
        ) ,
        array(
          'visible' => $this->AA('sponsoredMerchantList') ,
          'tag' => "sponsoredMerchantList",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Sponsored Listing") . '</span>',
          'url' => array(
            '/admin/sponsoredMerchantList'
          )
        ) ,
        array(
          'visible' => $this->AA('packages') ,
          'tag' => "packages",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Packages") . '</span>',
          'url' => array(
            '/admin/packages'
          )
        ) ,
        array(
          'visible' => $this->AA('Cuisine') ,
          'tag' => "Cuisine",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Cuisine") . '</span>',
          'url' => array(
            '/admin/Cuisine'
          )
        ) ,
        array(
          'visible' => $this->AA('dishes') ,
          'tag' => "dishes",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Dishes") . '</span>',
          'url' => array(
            '/admin/dishes'
          )
        ) ,
        /*array('visible'=>$this->AA('category'),
        'tag'=>"category",'label'=>'<i class="fa fa-list-alt"></i>'.Yii::t("default","Category"),
        'url'=>array('/admin/category')),*/
        array(
          'visible' => $this->AA('OrderStatus') ,
          'tag' => "OrderStatus",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Order Status") . '</span>',
          'url' => array(
            '/admin/OrderStatus'
          )
        ) ,
        array(
          'visible' => $this->AA('incomingorders') ,
          'tag' => "incomingorders",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Incoming Orders") . '</span>',
          'url' => array(
            '/admin/incomingorders'
          )
        ) ,
        array(
          'visible' => $this->AA('settings') ,
          'tag' => "settings",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Settings") . '</span>',
          'url' => array(
            '/admin/settings'
          )
        ) ,
        array(
          'visible' => $this->AA('themesettings') ,
          'tag' => "themesettings",
          'label' => '<i class="fa fa-list-alt"></i>' . t("Theme settings") ,
          'url' => array(
            '/admin/themesettings'
          )
        ) ,
        /*array('visible'=>$this->AA('zipcode'),
        'tag'=>"zipcode",'label'=>'<i class="fa fa-list-alt"></i>'.Yii::t("default","Post codes"),
        'url'=>array('/admin/zipcode')),*/
        array(
          'visible' => $this->AA('managelocation') ,
          'tag' => "managelocation",
          'label' => '<i class="fa fa-list-alt"></i>' . t("Manage location") ,
          'url' => array(
            '/admin/managelocation'
          )
        ) ,
        array(
          'visible' => $this->AA('commisionsettings') ,
          'tag' => "commisionsettings",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Commission Settings") . '</span>',
          'url' => array(
            '/admin/commisionsettings'
          )
        ) ,
        array(
          'visible' => $this->AA('voucher') ,
          'tag' => "voucher",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Voucher") . '</span>',
          'url' => array(
            '/admin/voucher'
          )
        ) ,
        array(
          'visible' => $this->AA('invoice') ,
          'tag' => "invoice",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Invoice") . '</span>',
          'url' => array(
            '/admin/invoice'
          )
        ) ,
        array(
          'visible' => $this->AA('merchantcommission') ,
          'tag' => "merchantcommission",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Merchant Commission") . '</span>',
          'url' => array(
            '/admin/merchantcommission'
          )
        ) ,
        array(
          'visible' => $this->AA('withdrawal') ,
          'tag' => 'withdrawal',
          'label' => '<i class="fa fa-university"></i><span class="hide-menu">' . Yii::t("default", 'Withdrawal') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->AA('incomingwithdrawal') ,
              'tag' => 'incomingwithdrawal',
              'label' => Yii::t("default", "Withdrawal List") ,
              'url' => array(
                'admin/incomingwithdrawal'
              )
            ) ,
            array(
              'visible' => $this->AA('withdrawalsettings') ,
              'tag' => 'withdrawalsettings',
              'label' => Yii::t("default", "Settings") ,
              'url' => array(
                'admin/withdrawalsettings'
              )
            )
          )
        ) ,
        array(
          'visible' => $this->AA('emailsettings') ,
          'tag' => "emailsettings",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Email Settings") . '</span>',
          'url' => array(
            '/admin/emailsettings'
          )
        ) ,
        array(
          'visible' => $this->AA('emailtpl') ,
          'tag' => "emailtpl",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Notification Template") . '</span>',
          'url' => array(
            '/admin/emailtpl'
          )
        ) ,
        array(
          'visible' => $this->AA('notisettings') ,
          'tag' => "notisettings",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Notification Settings") . '</span>',
          'url' => array(
            '/admin/notisettings'
          )
        ) ,
        array(
          'visible' => $this->AA('emailogs') ,
          'tag' => "emailogs",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Email Logs") . '</span>',
          'url' => array(
            '/admin/emailogs'
          )
        ) ,
        array(
          'visible' => $this->AA('cronjobs') ,
          'tag' => "cronjobs",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Cron Jobs") . '</span>',
          'url' => array(
            '/admin/cronjobs'
          )
        ) ,
        /*array('visible'=>$this->AA('ordertemplate'),
        'tag'=>"ordertemplate",'label'=>'<i class="fa fa-list-alt"></i>'.Yii::t("default","Order Email Template"),
        'url'=>array('/admin/ordertemplate')),*/
        array(
          'visible' => $this->AA('customPage') ,
          'tag' => "customPage",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Custom Page") . '</span>',
          'url' => array(
            '/admin/customPage'
          )
        ) ,
        array(
          'visible' => $this->AA('Ratings') ,
          'tag' => "Ratings",
          'label' => '<i class="fa fa-star-o"></i><span class="hide-menu">' . Yii::t("default", "Ratings" . '</span>') ,
          'url' => array(
            '/admin/Ratings'
          )
        ) ,
        array(
          'visible' => $this->AA('ContactSettings') ,
          'tag' => "ContactSettings",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Contact Settings") . '</span>',
          'url' => array(
            '/admin/ContactSettings'
          )
        ) ,
        array(
          'visible' => $this->AA('SocialSettings') ,
          'tag' => "SocialSettings",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Social Settings") . '</span>',
          'url' => array(
            '/admin/SocialSettings'
          )
        ) ,
        array(
          'visible' => $this->AA('ManageCurrency') ,
          'tag' => "ManageCurrency",
          'label' => '<i class="fa fa-usd"></i><span class="hide-menu">' . Yii::t("default", "Manage Currency") . '</span>',
          'url' => array(
            '/admin/ManageCurrency'
          )
        ) ,
        array(
          'visible' => $this->AA('ManageLanguage') ,
          'tag' => "ManageLanguage",
          'label' => '<i class="fa fa-flag-o"></i><span class="hide-menu">' . Yii::t("default", "Manage Language") . '</span>',
          'url' => array(
            '/admin/ManageLanguage'
          )
        ) ,
        array(
          'visible' => $this->AA('Seo') ,
          'tag' => "Seo",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "SEO") . '</span>',
          'url' => array(
            '/admin/Seo'
          )
        ) ,
        /**add ons */
        
            
        
        
        
        array(
          'visible' => $this->AA('addons') ,
          'tag' => 'addons',
          'label' => '<i class="fa fa-plus-circle"></i><span class="hide-menu">' . Yii::t("default", 'Add-ons') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->AA('addonexport') ,
              'tag' => 'addonexport',
              'label' =>Yii::t("default", "Export/Import"),
              'url' => Yii::app()->getBaseUrl(true) . "/exportmanager?lang=" . Yii::app()->language
            ) ,
            /*array('visible'=>$this->AA('mobileapp'),
            'tag'=>'mobileapp','label'=>'<i class="fa"></i>'.Yii::t("default","MobileApp"),
            'url'=>Yii::app()->getBaseUrl(true)."/mobileapp"),*/
            array(
              'visible' => $this->AA('mobileapp') ,
              'tag' => 'mobileapp',
              'label' => Yii::t("default", "MobileApp"),
              'url' => Yii::app()->createUrl('/mobileapp?lang=' . Yii::app()->language)
            ) ,
            array(
              'visible' => $this->AA('pointsprogram') ,
              'tag' => 'pointsprogram',
              'label' =>Yii::t("default", "Loyalty Points Program"),
              'url' => Yii::app()->getBaseUrl(true) . "/pointsprogram?lang=" . Yii::app()->language
            ) ,
            array(
              'visible' => $this->AA('merchantapp') ,
              'tag' => 'merchantapp',
              'label' =>Yii::t("default", "MerchantApp"),
              'url' => Yii::app()->getBaseUrl(true) . "/merchantapp?lang=" . Yii::app()->language
            ),
            array(
              'visible' => $this->AA('printermodule') ,
              'tag' => 'printermodule',
              'label' => Yii::t("default", "Printer") ,
              'url' => Yii::app()->getBaseUrl(true) . "/printer?lang=" . Yii::app()->language
            )
          )
        ) ,
        /**add ons */
        array(
          'visible' => $this->AA('analytics') ,
          'tag' => "analytics",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Custom Code & Analytics") . '</span>',
          'url' => array(
            '/admin/analytics'
          )
        ) ,
        array(
          'visible' => $this->AA('customerlist') ,
          'tag' => "customerlist",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Customer List") . '</span>',
          'url' => array(
            '/admin/customerlist'
          )
        ) ,
        array(
          'visible' => $this->AA('subscriberlist') ,
          'tag' => "subscriberlist",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Subscriber List") . '</span>',
          'url' => array(
            'admin/subscriberlist'
          )
        ) ,
        array(
          'visible' => $this->AA('reviews') ,
          'tag' => "reviews",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Reviews") . '</span>',
          'url' => array(
            'admin/reviews'
          )
        ) ,
        array(
          'visible' => $this->AA('bankdeposit') ,
          'tag' => "bankdeposit",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Receive Bank Deposit") . '</span>',
          'url' => array(
            '/admin/bankdeposit'
          )
        ) ,
        array(
          'visible' => $this->AA('paymentgatewaysettings') ,
          'tag' => "paymentgatewaysettings",
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", "Payment Gateway Settings") . '</span>',
          'url' => array(
            '/admin/paymentgatewaysettings'
          )
        ) ,
        array(
          'visible' => $this->AA('paymentgateway') ,
          'tag' => 'paymentgateway',
          'label' => '<i class="fa fa-usd"></i><span class="hide-menu">' . Yii::t("default", 'Payment Gateway') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->AA('paypalSettings') ,
              'tag' => 'paypalSettings',
              'label' => Yii::t("default", "Paypal") ,
              'url' => array(
                'admin/paypalSettings'
              )
            ) ,
            array(
              'visible' => $this->AA('cardpaymentsettings') ,
              'tag' => 'cardpaymentsettings',
              'label' => Yii::t("default", "Offline Credit Card Payment") ,
              'url' => array(
                'admin/cardpaymentsettings'
              )
            ) ,
            array(
              'visible' => $this->AA('stripeSettings') ,
              'tag' => 'stripeSettings',
              'label' => Yii::t("default", "Stripe") ,
              'url' => array(
                'admin/stripeSettings'
              )
            ) ,
            array(
              'visible' => $this->AA('mercadopagoSettings') ,
              'tag' => 'mercadopagoSettings',
              'label' => Yii::t("default", "Mercadopago") ,
              'url' => array(
                'admin/mercadopagoSettings'
              )
            ) ,
            array(
              'visible' => $this->AA('sisowsettings') ,
              'tag' => 'sisowsettings',
              'label' => Yii::t("default", "Sisow") ,
              'url' => array(
                'admin/sisowsettings'
              )
            ) ,
            array(
              'visible' => $this->AA('payumonenysettings') ,
              'tag' => 'payumonenysettings',
              'label' => Yii::t("default", "PayUMoney") ,
              'url' => array(
                'admin/payumonenysettings'
              )
            ) ,
            array(
              'visible' => $this->AA('obdsettings') ,
              'tag' => 'obdsettings',
              'label' => Yii::t("default", "Offline Bank Deposit") ,
              'url' => array(
                'admin/obdsettings'
              )
            ) ,
            array(
              'visible' => $this->AA('payserasettings') ,
              'tag' => 'payserasettings',
              'label' => Yii::t("default", "Paysera") ,
              'url' => array(
                'admin/payserasettings'
              )
            ) ,
            array(
              'visible' => $this->AA('payondelivery') ,
              'tag' => 'payondelivery',
              'label' => Yii::t("default", "Pay On Delivery settings") ,
              'url' => array(
                'admin/payondelivery'
              )
            ) ,
            array(
              'visible' => $this->AA('barclay') ,
              'tag' => 'barclay',
              'label' => Yii::t("default", "Barclaycard") ,
              'url' => array(
                'admin/barclay'
              )
            ) ,
            array(
              'visible' => $this->AA('epaybg') ,
              'tag' => 'epaybg',
              'label' => Yii::t("default", "EpayBg") ,
              'url' => array(
                'admin/epaybg'
              )
            ) ,
            array(
              'visible' => $this->AA('authorize') ,
              'tag' => 'authorize',
              'label' => Yii::t("default", "Authorize.net") ,
              'url' => array(
                'admin/authorize'
              )
            ) ,
            array(
              'visible' => $this->AA('braintree') ,
              'tag' => 'braintree',
              'label' => Yii::t("default", "Braintree") ,
              'url' => array(
                'admin/braintree'
              )
            ) ,
            array(
              'visible' => $this->AA('razor') ,
              'tag' => 'razor',
              'label' => Yii::t("default", "Razorpay") ,
              'url' => array(
                'admin/razor'
              )
            ) ,
            array(
              'visible' => $this->AA('voguepay') ,
              'tag' => 'voguepay',
              'label' => Yii::t("default", "voguepay") ,
              'url' => array(
                'admin/voguepay'
              )
            )
            /*array('visible'=>$this->AA('mollie'),'tag'=>'mollie',
            'label'=>'<i class="fa fa-paypal"></i>'.Yii::t("default","Mollie"),
            'url'=>array('admin/mollie')),                             */
            /*array('visible'=>$this->AA('ipay88'),'tag'=>'ipay88',
            'label'=>'<i class="fa fa-paypal"></i>'.Yii::t("default","Ipay88"),
            'url'=>array('admin/ipay88')),
            array('visible'=>$this->AA('moneris'),'tag'=>'moneris',
            'label'=>'<i class="fa fa-paypal"></i>'.Yii::t("default","moneris"),
            'url'=>array('admin/moneris')),                             */
          )
        ) ,
        array(
          'visible' => $this->AA('sms') ,
          'tag' => 'sms',
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", 'SMS') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->AA('smsSettings') ,
              'tag' => 'smsSettings',
              'label' => Yii::t("default", "SMS Settings") ,
              'url' => array(
                'admin/smsSettings'
              )
            ) ,
            array(
              'visible' => $this->AA('smsPackage') ,
              'tag' => 'smsPackage',
              'label' => Yii::t("default", "SMS Package") ,
              'url' => array(
                'admin/smsPackage'
              )
            ) ,
            array(
              'visible' => $this->AA('smstransaction') ,
              'tag' => 'smstransaction',
              'label' => Yii::t("default", "SMS Transaction") ,
              'url' => array(
                'admin/smstransaction'
              )
            ) ,
            array(
              'visible' => $this->AA('smslogs') ,
              'tag' => 'smslogs',
              'label' => Yii::t("default", "SMS Logs") ,
              'url' => array(
                'admin/smslogs'
              )
            )
          )
        ) ,
        array(
          'visible' => $this->AA('fax') ,
          'tag' => 'fax',
          'label' => '<i class="fa fa-fax"></i><span class="hide-menu">' . Yii::t("default", 'Fax service') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->AA('faxtransaction') ,
              'tag' => 'faxtransaction',
              'label' => Yii::t("default", "Fax Payment Transaction") ,
              'url' => array(
                'admin/faxtransaction'
              )
            ) ,
            array(
              'visible' => $this->AA('faxpackage') ,
              'tag' => 'faxpackage',
              'label' => Yii::t("default", "Fax Package") ,
              'url' => array(
                'admin/faxpackage'
              )
            ) ,
            array(
              'visible' => $this->AA('faxlogs') ,
              'tag' => 'faxlogs',
              'label' => Yii::t("default", "Fax Logs") ,
              'url' => array(
                'admin/faxlogs'
              )
            ) ,
            array(
              'visible' => $this->AA('faxsettings') ,
              'tag' => 'faxsettings',
              'label' => Yii::t("default", "Settings") ,
              'url' => array(
                'admin/faxsettings'
              )
            )
          )
        ) ,
        array(
          'visible' => $this->AA('reports') ,
          'tag' => 'reports',
          'label' => '<i class="fa fa-list-alt"></i><span class="hide-menu">' . Yii::t("default", 'Reports') . '</span>',
          'url' => array(
            '#'
          ) ,
          'linkOptions' => array(
            'class' => 'has-arrow waves-effect waves-dark'
          ) ,
          'items' => array(
            array(
              'visible' => $this->AA('rptMerchantReg') ,
              'tag' => 'rptMerchantReg',
              'label' => Yii::t("default", "Merchant Registration") ,
              'url' => array(
                'admin/rptMerchantReg'
              )
            ) ,
            array(
              'visible' => $this->AA('rptMerchantPayment') ,
              'tag' => 'rptMerchantPayment',
              'label' => Yii::t("default", "Merchant Payment") ,
              'url' => array(
                'admin/rptMerchantPayment'
              )
            ) ,
            array(
              'visible' => $this->AA('rptMerchanteSales') ,
              'tag' => 'rptMerchanteSales',
              'label' => Yii::t("default", "Merchant Sales Report") ,
              'url' => array(
                'admin/rptMerchanteSales'
              )
            ) ,
            array(
              'visible' => $this->AA('rptmerchantsalesummary') ,
              'tag' => 'rptmerchantsalesummary',
              'label' => Yii::t("default", "Merchant Sales Summary Report") ,
              'url' => array(
                'admin/rptmerchantsalesummary'
              )
            ) ,
            array(
              'visible' => $this->AA('rptbookingsummary') ,
              'tag' => 'rptbookingsummary',
              'label' => Yii::t("default", "Booking Summary Report") ,
              'url' => array(
                'admin/rptbookingsummary'
              )
            )
          )
        ) ,
        array(
          'visible' => $this->AA('userList') ,
          'tag' => "userList",
          'label' => '<i class="fa fa-users"></i><span class="hide-menu">' . Yii::t("default", "User List") . '</span>',
          'url' => array(
            '/admin/userlist'
          )
        ) ,
        array(
          'tag' => "logout",
          'label' => '<i class="fa fa-sign-out"></i><span class="hide-menu">' . Yii::t("default", "Logout") . '</span>',
          'url' => array(
            '/admin/login/logout/true'
          )
        )
      )
    );
    }

  public

  function topMenu()
    {
    $hide = true;
    if ($this->isClientLogin())
      {
      $hide = false;
      }

    $merchant_disabled_registration = $this->getOptionAdmin('merchant_disabled_registration');
    $enabled_reg = $merchant_disabled_registration == "yes" ? false : true;
    $enabled_commission = Yii::app()->functions->getOptionAdmin('admin_commission_enabled');
    $signup_link = "/store/merchantsignup";
    if ($enabled_commission == "yes")
      {
      $signup_link = "/store/merchantsignupselection";
      }

    $website_disabled_login_popup = Yii::app()->functions->getOptionAdmin('website_disabled_login_popup');
    $link_sigup = 'javascript:;';
    $link_sigup_class = 'top_signup';
    if ($website_disabled_login_popup == "yes")
      {
      $link_sigup = array(
        '/store/signup'
      );
      $link_sigup_class = '';
      }

    $view_map = true;
    if (getOptionA('view_map_disabled') == 2)
      {
      $view_map = false;
      }

    return array(
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => array(
        array(
          'visible' => $hide,
          'tag' => "signup",
          'label' => '<i class="fa fa-user"></i>' . Yii::t("default", "Login & Signup") ,
          'url' => $link_sigup,
          'itemOptions' => array(
            'class' => $link_sigup_class
          )
        ) ,
        array(
          'visible' => $enabled_reg,
          'tag' => "home",
          'label' => '<i class="fa fa-cutlery"></i>' . Yii::t("default", "Restaurant Signup") ,
          'url' => array(
            $signup_link
          )
        ) ,
        array(
          'tag' => "home",
          'label' => '<i class="fa fa-search"></i>' . Yii::t("default", "Browse Restaurant") ,
          'url' => array(
            '/store/browse'
          )
        ) ,
        array(
          'visible' => $view_map,
          'tag' => "home",
          'label' => '<i class="fa fa-map-marker"></i>' . Yii::t("default", "View Restaurant by map") ,
          'url' => array(
            '/store/map'
          )
        )
      )
    );
    }

  public

  function topLeftMenu()
    {
    $top_menu[] = array(
      'tag' => "signup",
      'label' => '<i class="fa fa-home"></i>' . Yii::t("default", "Home") ,
      'url' => array(
        '/store/home'
      )
    );
    $top_menu[] = array(
      'tag' => "home",
      'label' => '<i class="fa fa-envelope-o"></i> ' . Yii::t("default", "Contact") ,
      'url' => array(
        '/store/contact'
      )
    );
    if ($data = Yii::app()->functions->customPagePosition())
      {
      foreach($data as $val)
        {
        if ($val['is_custom_link'] == 2)
          {
          if (!preg_match("/http/i", $val['content']))
            {
            $val['content'] = "http://" . $val['content'];
            }

          if ($val['open_new_tab'] == 2)
            {
            $top_menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i> ' . Yii::t("default", $val['page_name']) ,
              'url' => $val['content'],
              'linkOptions' => array(
                'target' => "_blank"
              )
            );
            }
            else
            {
            $top_menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i> ' . Yii::t("default", $val['page_name']) ,
              'url' => $val['content']
            );
            }
          }
          else
          {
          if ($val['open_new_tab'] == 2)
            {
            $top_menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i>' . Yii::t("default", $val['page_name']) ,
              'url' => array(
                '/store/page/' . $val['slug_name']
              ) ,
              'linkOptions' => array(
                'target' => "_blank"
              )
            );
            }
            else
            {
            $top_menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i>' . Yii::t("default", $val['page_name']) ,
              'url' => array(
                '/store/page/' . $val['slug_name']
              )
            );
            }
          }
        }
      }

    return array(
      'id' => "top-menu",
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => $top_menu
    );
    }

  public

  function bottomMenu($position = 'bottom')
    {
    $menu = array();
    if ($data = Yii::app()->functions->customPagePosition($position))
      {
      foreach($data as $val)
        {
        if ($val['is_custom_link'] == 2)
          {
          if (!preg_match("/http/i", $val['content']))
            {
            $val['content'] = "http://" . $val['content'];
            }

          if ($val['open_new_tab'] == 2)
            {
            $menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i> ' . Yii::t("default", $val['page_name']) ,
              'url' => $val['content'],
              'linkOptions' => array(
                'target' => "_blank"
              )
            );
            }
            else
            {
            $menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i> ' . Yii::t("default", $val['page_name']) ,
              'url' => $val['content']
            );
            }
          }
          else
          {
          if ($val['open_new_tab'] == 2)
            {
            $menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i> ' . Yii::t("default", $val['page_name']) ,
              'url' => array(
                '/store/page/' . $val['slug_name']
              ) ,
              'linkOptions' => array(
                'target' => "_blank"
              )
            );
            }
            else
            {
            $menu[] = array(
              'tag' => "home",
              'label' => '<i class="' . $val['icons'] . '"></i> ' . Yii::t("default", $val['page_name']) ,
              'url' => array(
                '/store/page/' . $val['slug_name']
              )
            );
            }
          }
        }
      }

    return array(
      'id' => "bottom-menu",
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => $menu
    );
    }

  public

  function navMenu()
    {
    return array(
      'id' => "nav-menu",
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => array(
        array(
          'tag' => "signup",
          'label' => Yii::t("default", "Home") ,
          'url' => array(
            '/store'
          )
        ) ,
        array(
          'tag' => "home",
          'label' => Yii::t("default", "How it works") ,
          'url' => array(
            '/store/about'
          )
        ) ,
        array(
          'tag' => "home",
          'label' => Yii::t("default", "Contact") ,
          'url' => array(
            '/store/contact'
          )
        )
      )
    );
    }

  public

  function socialMenu()
    {
    $social_flag = yii::app()->functions->getOptionAdmin('social_flag');
    $admin_fb_page = yii::app()->functions->getOptionAdmin('admin_fb_page');
    $admin_twitter_page = yii::app()->functions->getOptionAdmin('admin_twitter_page');
    $admin_google_page = yii::app()->functions->getOptionAdmin('admin_google_page');
    if ($social_flag == 1)
      {
      return array(
        'activeCssClass' => 'active',
        'encodeLabel' => false
      );
      }

    $fb = true;
    $twiter = true;
    $google = true;
    if (empty($admin_fb_page))
      {
      $fb = false;
      }
      else
      {
      if (!preg_match("/http/i", $admin_fb_page))
        {
        $admin_fb_page = "http://$admin_fb_page";
        }
      }

    if (empty($admin_twitter_page))
      {
      $twiter = false;
      }
      else
      {
      if (!preg_match("/http/i", $admin_twitter_page))
        {
        $admin_twitter_page = "http://$admin_twitter_page";
        }
      }

    if (empty($admin_google_page))
      {
      $google = false;
      }
      else
      {
      if (!preg_match("/http/i", $admin_google_page))
        {
        $admin_google_page = "http://$admin_google_page";
        }
      }

    return array(
      'activeCssClass' => 'active',
      'encodeLabel' => false,
      'items' => array(
        array(
          'visible' => $fb,
          'tag' => "signup",
          'label' => '<i class="fa fa-facebook"></i>&nbsp;',
          'url' => $admin_fb_page,
          'linkOptions' => array(
            'target' => "_blank"
          )
        ) ,
        array(
          'visible' => $twiter,
          'tag' => "signup",
          'label' => '<i class="fa fa-twitter"></i>&nbsp;',
          'url' => $admin_twitter_page,
          'linkOptions' => array(
            'target' => "_blank"
          )
        ) ,
        array(
          'visible' => $google,
          'tag' => "signup",
          'label' => '<i class="fa fa-google-plus"></i>&nbsp;',
          'url' => $admin_google_page,
          'linkOptions' => array(
            'target' => "_blank"
          )
        )
      )
    );
    }

  public

  function getCurrencyCode()
  {
    return $this->adminCurrencySymbol();
  }
  // https://github.com/olifolkerd/convertor
  public function unitConvert(){
    return array(
            //Units Of Volume//
            "l"          => array("base" => "l", "conversion" => 1), //litre - base unit for volume
            "ml"         => array("base" => "l", "conversion" => 0.001), //mililitre
            "tablespoon" => array("base" => "l", "conversion" => 0.0147868), //tablespoon
            "teaspoon"   => array("base" => "l", "conversion" => 0.004928931739603077), //tablespoon

            //Units Of Weight//
            "kg"  => array("base" => "kg", "conversion" => 1), //kilogram - base unit for weight
            "g"   => array("base" => "kg", "conversion" => 0.001), //gram
            "mg"  => array("base" => "kg", "conversion" => 0.000001), //miligram
            "tablespoon"  => array("base" => "kg", "conversion" => 0.014786765), //tablespoon
            "teaspoon"    => array("base" => "kg", "conversion" => 0.004928922), //tablespoon
        );
    }
  public function getCurrencyDetails($currency_code = '')
  {
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM
    {{currency}}
    WHERE
    currency_code=" . FunctionsV3::q($currency_code) . "
    LIMIT 0,1
    ";
    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }

  public function getmerchantname($merchant_id = '')
  {
    $DbExt = new DbExt;
    $stmt = "SELECT merchant_id,restaurant_name FROM
    {{merchant}}
    WHERE
    merchant_id='$merchant_id'
    LIMIT 0,1
    ";
    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }

  public

  function multiOptions()
    {
    return array(
      'one' => Yii::t("default", "Can Select Only One") ,
      'multiple' => Yii::t("default", "Can Select Multiple") ,
      'custom' => Yii::t("default", "Custom")
    );
    }

  public

  function limitText($text = '', $limit = 100)
    {
    if (!empty($text))
      {
      //return substr($text, 0, $limit) . "...";
      return substr($text, 0, $limit) . "...";
      }

    return;
    }

  public

  function getFoodItem($item_id = '')
    {
      $DbExt = new DbExt;
      $stmt = "SELECT * FROM {{item}} WHERE item_id=" . FunctionsV3::q($item_id) . " LIMIT 0,1";
      if ($res = $DbExt->rst($stmt)){
        return $res[0];
        }
      return false;
    }



  public function getFoodItem2($item_id = '')
  {
    $merchant_id = $this->getMerchantID();
    $DbExt = new DbExt;
    $stmt = "SELECT * FROM {{item}} WHERE item_id=" . FunctionsV3::q($item_id) . "AND merchant_id =" . FunctionsV3::q($merchant_id) . " LIMIT 0,1";
    
    if ($res = $DbExt->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }
  
  public function getFoodItemList($merchant_id = '')
  {
    $data_feed = '';
    $stmt = "
    SELECT * FROM
    {{item}}
    WHERE 
    merchant_id= " . FunctionsV3::q($merchant_id) . "
    ORDER BY sequence ASC
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      if ($this->data == "list")
        {
        foreach($rows as $val)
          {
          $data_feed[$val['item_id']] = $val['item_name'];
          }

        return $data_feed;
        }
        else return $rows;
      }

    return false;
    }

    public function get_SubCategory_List($merchant_id = '')
    {
      $data_feed = '';
      //$stmt = "SELECT * FROM {{subcategory}}  $where  ORDER BY sequence ASC";
      $stmt = "SELECT * FROM {{subcategory}} where merchant_id='1'";

      $connection = Yii::app()->db;
      $rows = $connection->createCommand($stmt)->queryAll();
      
      if (is_array($rows) && count($rows) >= 1)
      {
        if ($this->data == "list")
        {
          foreach($rows as $val)
          {
            $data_feed[$val['subcat_id']] = $val['subcategory_name'];
            //$data_feed[$val['chef_id']] = $val['chef_id'];
          }
          return $data_feed;
        }
        else return $rows;
      }
      return false;
    }

  public function getFoodItemLists($merchant_id = '')
  {
    $where = '';
    if (is_numeric($merchant_id))
      {
      $where = " WHERE merchant_id=" . $this->q($merchant_id) . "";
      }

    $data_feed = '';
    $stmt = "
    SELECT * FROM {{item}}  $where  ORDER BY sequence ASC";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      if ($this->data == "list")
        {
        foreach($rows as $val)
          {
           $data_feed[$val['item_id']] = $val['item_name'];
           $data_feed[$val['chef_id']] = $val['chef_id'];
          }

        return $data_feed;
        }
        else return $rows;
      }

    return false;
  }

  public

  function updateOption($option_name = '', $option_value = '', $merchant_id = '')
    {
    $and = '';
    if (!empty($merchant_id))
      {
      $and = " AND merchant_id='" . $merchant_id . "' ";
      }

    $stmt = "SELECT * FROM
    {{option}}
    WHERE
    option_name=" . FunctionsV3::q($option_name) . "    
    $and
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    $params = array(
      'option_name' => addslashes($option_name) ,
      'option_value' => addslashes($option_value)
    );
    if (!empty($merchant_id))
      {
      $params['merchant_id'] = $merchant_id;
      }

    $command = Yii::app()->db->createCommand();
    if (is_array($rows) && count($rows) >= 1)
      {
      /*$res = $command->update('{{option}}' , $params ,
      'option_name=:option_name' , array(':option_name'=> addslashes($option_name) ));*/
      $res = $command->update('{{option}}', $params, 'option_name=:option_name and merchant_id=:merchant_id', array(
        ':option_name' => addslashes($option_name) ,
        ':merchant_id' => $merchant_id
      ));
      if ($res)
        {
        return true;
        }
      }
      else
      {
      if ($command->insert('{{option}}', $params))
        {
        return true;
        }
      }

    return false;
    }

  public

  function getOption($option_name = '', $merchant_id = '')
  {
    $and = '';
    
    if (!empty($merchant_id))
    {
      $and = " AND merchant_id='" . $merchant_id . "' ";
    }

    $stmt = "SELECT * FROM {{option}} WHERE option_name='" . addslashes($option_name) . "' $and LIMIT 0,1 ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();

    if (is_array($rows) && count($rows) >= 1)
    {
      return stripslashes($rows[0]['option_value']);
    }
    return '';
  }
  
  public function updateOptionAdmin($option_name = '', $option_value = '')
  {
    $stmt = "SELECT * FROM
    {{option}}
    WHERE
    option_name='" . addslashes($option_name) . "'
    AND
    merchant_id='0'
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    $params = array(
      'option_name' => addslashes($option_name) ,
      'option_value' => addslashes($option_value)
    );
    $command = Yii::app()->db->createCommand();
    if (is_array($rows) && count($rows) >= 1)
      {
      $option_id = $rows[0]['id'];
      /*$res = $command->update('{{option}}' , $params ,
      'option_name=:option_name' , array(':option_name'=> addslashes($option_name) ));*/
      $res = $command->update('{{option}}', $params, 'id=:id', array(
        ':id' => addslashes($option_id)
      ));
      if ($res)
        {
        return true;
        }
      }
      else
      {
      if ($command->insert('{{option}}', $params))
        {
        return true;
        }
      }

    return false;
    }

  public

  function getOptionAdmin($option_name = '')
  {
    $stmt = "SELECT * FROM {{option}} WHERE option_name=" . FunctionsV3::q($option_name) . " AND merchant_id='0' LIMIT 0,1";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    
    if (is_array($rows) && count($rows) >= 1)
    {
      return stripslashes($rows[0]['option_value']);
    }
    return '';
  }

  public function getDays()
  {
    return array('monday' => Yii::t("default", 'monday') ,
                'tuesday' => Yii::t("default", 'tuesday') ,
                'wednesday' => Yii::t("default", 'wednesday') ,
                'thursday' => Yii::t("default", 'thursday') ,
                'friday' => Yii::t("default", 'friday') ,
                'saturday' => Yii::t("default", 'saturday') ,
                'sunday' => Yii::t("default", 'sunday'));
  }

  public function decimalPlacesList()
  {
    $numbers = '';

    for ($x = 0; $x <= 10; $x++)
    {
      $numbers[$x] = $x;
    }
    return $numbers;
  }

  public

  function defaultDecimal()
    {
    return 2;
    }

  public

  function currencyList()
    {
    $data_feed = '';
    $stmt = "
    SELECT * FROM
    {{currency}}          
    ORDER BY currency_code ASC
    ";
    $connection = Yii::app()->db;
    $rows = $connection->createCommand($stmt)->queryAll();
    if (is_array($rows) && count($rows) >= 1)
      {
      $data_feed[] = "";
      foreach($rows as $val)
        {
        $data_feed[$val['currency_code']] = $val['currency_code'];
        }

      return $data_feed;
      }

    return false;
    }

  public

  function defaultCurrency()
    {
    return 'USD';
    }

  public

  function getCityList()
    {
    $lists = '';
    $DbExt = new DbExt;
    $stmt = "SELECT city,country_code,state FROM
          {{merchant}}
          GROUP BY city ASC
    ";
    if ($res = $DbExt->rst($stmt))
      {
      return $res;
      }

    return false;
    }

  public

  function searchByArea($city = '', $state = '')
    {
    if (!isset($_GET['iDisplayStart']))
      {
      $Start_page = 0;
      }
      else $Start_page = $_GET['iDisplayStart'];
    if (!isset($_GET['iDisplayLength']))
      {
      $per_page = 10;
      }
      else $per_page = $_GET['iDisplayLength'];
    if (isset($_GET['debug']))
      {
      dump("START_>" . $Start_page);
      dump("PERPAGE_>" . $per_page);
      }

    $and = '';
    $filter_delivery = '';
    $filter_delivery_arr = array();
    if (isset($_GET['filter_delivery_type']))
      {
      $filter_delivery_type = !empty($_GET['filter_delivery_type']) ? explode(",", $_GET['filter_delivery_type']) : false;
      if (is_array($filter_delivery_type) && count($filter_delivery_type) >= 1)
        {
        foreach($filter_delivery_type as $val)
          {
          if (!empty($val))
            {
            $filter_delivery.= "'$val',";
            $filter_delivery_arr[] = $val;
            }
          }

        if (in_array(1, (array)$filter_delivery_arr))
          {
          $filter_delivery = '';
          }

        if (!empty($filter_delivery))
          {
          $filter_delivery = substr($filter_delivery, 0, -1);
          $and = " AND service IN ($filter_delivery) ";
          }
        }
      }

    $filter_cuisine = '';
    if (isset($_GET['filter_cuisine']))
      {
      $filter_cuisines = !empty($_GET['filter_cuisine']) ? explode(",", $_GET['filter_cuisine']) : false;
      if (is_array($filter_cuisines) && count($filter_cuisines) >= 1)
        {
        $x = 1;
        foreach($filter_cuisines as $val)
          {
          if (!empty($val))
            {
            if ($x == 1)
              {
              $filter_cuisine.= " LIKE '%\"$val\"%'";
              }
              else $filter_cuisine.= " OR cuisine LIKE '%\"$val\"%'";
            $x++;
            }
          }

        if (!empty($filter_cuisine))
          {
          $and.= " AND (cuisine $filter_cuisine) ";
          }
        }
      }

    $filter_promo = '';
    if (isset($_GET['filter_promo']))
      {
      $filter_promo = !empty($_GET['filter_promo']) ? explode(",", $_GET['filter_promo']) : false;
      if (is_array($filter_promo) && count($filter_promo) >= 1)
        {
        foreach($filter_promo as $val)
          {
          if (!empty($val))
            {
            if ($val == "free-delivery")
              {

              // $and.=" AND free_delivery ='2' ";

              $and.= " AND coalesce(delivery_charges, '') = '' ";
              }
            }
          }
        }
      }

    $filter_minimum = '';
    if (isset($_GET['filter_minimum']))
      {
      if (is_numeric($_GET['filter_minimum']))
        {
        $and.= " AND CAST(minimum_order as SIGNED) <='" . $_GET['filter_minimum'] . "' ";
        }
      }

    $filter_name = '';
    if (isset($_GET['filter_name']))
      {
      if (!empty($_GET['filter_name']))
        {
        $and.= " AND restaurant_name LIKE '" . $_GET['filter_name'] . "%'  ";
        }
      }

    $sort_by = "restaurant_name ASC";
    if (isset($_GET['sort_filter']))
      {
      if (!empty($_GET['sort_filter']))
        {
        if ($_GET['sort_filter'] != "distance")
          {
          if ($_GET['sort_filter'] == "minimum_order")
            {
            $sort_by = "CAST(" . $_GET['sort_filter'] . " AS SIGNED ) ASC";
            }
          elseif ($_GET['sort_filter'] == "ratings")
            {
            $sort_by = "CAST(" . $_GET['sort_filter'] . " AS SIGNED ) DESC";
            }
            else $sort_by = "" . $_GET['sort_filter'] . " ASC";
          }
        }
      }

    $DbExt = new DbExt;
    $this->updateMerchantSponsored();
    $this->updateMerchantExpired();
    $and.= "AND status='active' ";
    $and.= "AND is_ready='2' ";
    $and0 = '';
    $sort_by0 = " ORDER BY is_sponsored DESC";
    $sort_combine = "$sort_by0,$sort_by";
    if (isset($_GET['sort_filter']))
      {
      if (!empty($_GET['sort_filter']))
        {
        $sort_combine = "ORDER BY " . $sort_by;
        }
      }

    $home_search_unit_type = Yii::app()->functions->getOptionAdmin('home_search_unit_type');
    $home_search_radius = Yii::app()->functions->getOptionAdmin('home_search_radius');
    if (empty($home_search_unit_type))
      {
      $home_search_unit_type = 'mi';
      }

    if (!is_numeric($home_search_radius))
      {
      $home_search_radius = 10;
      }

    $count_query = false;
    if (isset($_GET['restaurant-name']))
      {
      $stmt = "SELECT * FROM
             {{view_merchant}}
             WHERE
             restaurant_name LIKE '%" . addslashes($_GET['restaurant-name']) . "%'
             $and0
           $and
           $sort_combine
           LIMIT $Start_page,$per_page
      ";
      $stmt2 = "SELECT a.*,count(*) as total_records FROM
             {{view_merchant}} a
             WHERE
              restaurant_name LIKE '%" . addslashes($_GET['restaurant-name']) . "%'
             $and0
           $and          
           LIMIT 0,1
      ";
      }
    elseif (isset($_GET['street-name']))
      {
      $stmt = "SELECT * FROM
             {{view_merchant}}
             WHERE
             street LIKE '%" . addslashes($_GET['street-name']) . "%'
             $and0
           $and
           $sort_combine
           LIMIT $Start_page,$per_page
      ";
      $stmt2 = "SELECT count(*) as total_records, a.* FROM
             {{view_merchant}} a
             WHERE
             street LIKE '%" . addslashes($_GET['street-name']) . "%'
             $and0
           $and          
           LIMIT 0,1
      ";
      }
    elseif (isset($_GET['category']))
      {
      $cuisine_id = '';
      if ($cat_res = $this->GetCuisineByName($_GET['category']))
        {
        $cuisine_id = '"' . $cat_res['cuisine_id'] . '"';
        }
        else $cuisine_id = "-1";
      $stmt = "SELECT * FROM
             {{view_merchant}}
             WHERE
             cuisine LIKE '%" . $cuisine_id . "%'
             $and0
           $and
           $sort_combine
           LIMIT $Start_page,$per_page
      ";
      $stmt2 = "SELECT 
             count(*) as total_records,
             a.* FROM
             {{view_merchant}} a
             WHERE
             cuisine LIKE '%" . $cuisine_id . "%'
             $and0
           $and          
           LIMIT 0,1
      ";
      }
    elseif (isset($_GET['foodname']))
      {
      $foodname_str = '';
      if (isset($_GET['foodname']))
        {
        if (!empty($_GET['foodname']))
          {
          $foodname_str = "%" . $_GET['foodname'] . "%";
          }
          else $foodname_str = '-1';
        }
        else $foodname_str = '-1';
      $stmt = "SELECT a.* FROM
             {{view_merchant}} a
             WHERE
             merchant_id = (
               select merchant_id
               from
               {{item}}
               where
               item_name like " . $this->q($foodname_str) . "
               and
               merchant_id=a.merchant_id
               limit 0,1
             )
             $and0
           $and
           $sort_combine
           LIMIT $Start_page,$per_page
             ";
      $stmt2 = "SELECT 
             count(*) as total_records,
             a.* FROM

             {{view_merchant}} a
             WHERE
             merchant_id = (
               select merchant_id
               from
               {{item}}
               where
               item_name like " . $this->q($foodname_str) . "
               and
               merchant_id=a.merchant_id
               limit 0,1
             )
             $and0
           $and          
           LIMIT 0,1
             ";
      }
    elseif (isset($_GET['stype']))
      {
      /*this is the search if admin set the search to postcode*/
      switch ($_GET['stype'])
        {
      case "1":
        $zipcode = !empty($_GET['zipcode']) ? explode(" ", $_GET['zipcode']) : false;
        if ($zipcode == false)
          {
          $zipcode[0] = '-1';
          }

        $stmt = "SELECT SQL_CALC_FOUND_ROWS a.*
             FROM
             {{view_merchant}} a 
             WHERE 
             post_code LIKE " . q($zipcode[0]) . "
             $and0
           $and
           $sort_combine
           LIMIT $Start_page,$per_page
            ";
        break;

      case "2":
        $city = isset($_GET['city']) ? $_GET['city'] : '';
        $area = isset($_GET['area']) ? $_GET['area'] : '';
        $stmt = "SELECT SQL_CALC_FOUND_ROWS a.*
             FROM
             {{view_merchant}} a 
             WHERE 
             city LIKE " . q($city . "%") . "
             AND 
             state LIKE " . q($area . "%") . "
             $and0
           $and
           $sort_combine
           LIMIT $Start_page,$per_page
            ";
        break;

      case "3":
        $address = isset($_GET['address']) ? explode(",", $_GET['address']) : false;
        if ($address == false)
          {
          $address[0] = '-1';
          $address[1] = '-1';
          $address[2] = '-1';
          $address[3] = '-1';
          }

        $stmt = "SELECT SQL_CALC_FOUND_ROWS *
             FROM
             {{view_merchant}} 
             WHERE
             street LIKE " . q($address[0] . "%") . "
             AND state LIKE " . q($address[1] . "%") . "
             AND city LIKE " . q($address[2] . "%") . "
             AND post_code  LIKE " . q($address[3] . "%") . "
             $and0
           $and
           $sort_combine
           LIMIT $Start_page,$per_page
            ";
        break;
        }

      $stmt2 = "SELECT FOUND_ROWS()";
      $count_query = true;
      }
      else
      {
      if ($lat_res = $this->geodecodeAddress($_GET['s']))
        {
        $lat = $lat_res['lat'];
        $long = $lat_res['long'];

        // HAVING distance < 25

        $distance_exp = 3959;
        if ($home_search_unit_type == "km")
          {
          $distance_exp = 6371;
          }

        if (empty($lat))
          {
          $lat = 0;
          }

        if (empty($long))
          {
          $long = 0;
          }

        $stmt = "
        SELECT SQL_CALC_FOUND_ROWS a.*, ( $distance_exp * acos( cos( radians($lat) ) * cos( radians( latitude ) ) 
        * cos( radians( lontitude ) - radians($long) ) 
        + sin( radians($lat) ) * sin( radians( latitude ) ) ) ) 
        AS distance               
        
        FROM {{view_merchant}} a 
        HAVING distance < $home_search_radius
        $and0
        $and
        $sort_combine
        LIMIT $Start_page,$per_page
        ";
        /*$stmt2="
        SELECT a.*, ( $distance_exp * acos( cos( radians($lat) ) * cos( radians( latitude ) )
        * cos( radians( lontitude ) - radians($long) )
        + sin( radians($lat) ) * sin( radians( latitude ) ) ) )
        AS distance
        FROM {{view_merchant}} a
        HAVING distance < $home_search_radius
        $and0
        $and
        $sort_combine
        ";*/
        $stmt2 = "
        SELECT FOUND_ROWS()
        ";
        $count_query = true;
        }
        else
        {
        $stmt = "SELECT a.*       
         FROM
        {{view_merchant}} a
        WHERE
        city like '%$city%'           
        $and0
        $and
        $sort_combine
        LIMIT $Start_page,$per_page
        ";
        $stmt2 = "SELECT 
        count(*) as total_records,
        a.*       
         FROM
        {{view_merchant}} a
        WHERE
        city like '%$city%'           
        $and0
        $and
        $sort_combine
        LIMIT 0,1
        ";
        }
      }

    /*$home_search_mode=Yii::app()->functions->getOptionAdmin('home_search_mode');
    if ( $home_search_mode=="postcode"){
    $postcode=substr($city,0,2);
    $stmt="SELECT a.*
    FROM
    {{view_merchant}} a
    WHERE
    post_code like '$postcode%'
    $and
    $sort_combine
    ";
    $stmt2="
    SELECT FOUND_ROWS()
    ";
    $count_query=true;
    }*/
    /*if (preg_match("/city like/i", $stmt)) {
    if ( !$res=$DbExt->rst($stmt)){
    $stmt="SELECT a.*
    FROM
    {{view_merchant}} a
    WHERE
    post_code like '%$city%'
    $and0
    $and
    $sort_combine
    ";
    $stmt2="SELECT count(*) as total_records,a.*
    FROM
    {{view_merchant}} a
    WHERE
    post_code like '%$city%'
    $and0
    $and
    ";
    }
    }*/
    if (isset($_GET['debug']))
      {
      dump($this->data);
      dump($stmt);
      dump($stmt2);
      }

    /*$this->search_result_total=0;
    if ( $res_total=$DbExt->rst($stmt2)){
    if (isset($_GET['debug'])){
    dump("RESP TOTAL");
    dump($res_total);
    }

    if ( $count_query==true){
    $this->search_result_total=count($res_total);
    } else $this->search_result_total=$res_total[0]['total_records'];
    if (isset($_GET['debug'])){
    echo "total->".$this->search_result_total;
    }
    }*/
    $DbExt->qry("SET SQL_BIG_SELECTS=1");
    if ($res = $DbExt->rst($stmt))
      {
      if (isset($_GET['debug']))
        {
        dump($res);
        }

      $this->search_result_total = 0;
      if ($res_total = $DbExt->rst($stmt2))
        {
        if (isset($_GET['debug']))
          {
          dump("RESP TOTAL");
          dump($res_total);
          }

        if ($count_query == true)
          {
          $this->search_result_total = $res_total[0]['FOUND_ROWS()'];
          }
          else $this->search_result_total = $res_total[0]['total_records'];
        if (isset($_GET['debug']))
          {
          echo "total->" . $this->search_result_total;
          }
        }

      return $res;
      }

    return false;
    }

  public

  function updateIngridents1($ing_id = '', $mul_qty = '', $mid = '')
    {

    // $DbExt=new DbExt;

    $stmt = "UPDATE {{ingredients}} SET used_qty='$mul_qty' where ingredients_id='$ing_id' and merchant_id='$mid'";

    // $DbExt->rst($stmt);

    return $stmt;
    }

  public

  function geodecodeAddress($address = '')
    {
    $protocol = isset($_SERVER["https"]) ? 'https' : 'http';
    if ($protocol == "http")
      {
      $api = "http://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address);
      }
      else $api = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address);
    /*check if has provide api key*/
    $key = Yii::app()->functions->getOptionAdmin('google_geo_api_key');
    if (!empty($key))
      {
      $api = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address) . "&key=" . urlencode($key);
      }

    if (!$json = @file_get_contents($api))
      {
      $json = $this->Curl($api, '');
      }

    if (isset($_GET['debugx']))
      {
      dump($api);
      dump($json);
      }

    if (!empty($json))
      {
      $json = json_decode($json);
      if (isset($json->error_message))
        {
        return false;
        }
        else
        {
        if ($json->status == "OK")
          {
          $lat = $json->
            {
            'results'}[0]->
              {
              'geometry'}->
                {
                'location'}->
                  {
                  'lat'};
                  $long = $json->
                    {
                    'results'}[0]->
                      {
                      'geometry'}->
                        {
                        'location'}->
                          {
                          'lng'};
                          }
                          else
                          {
                          $lat = '';
                          $long = '';
                          }

                        return array(
                          'lat' => $lat,
                          'long' => $long
                        );
                        }
                      }

                    return false;
                    }

                  public

                  function updateMerchantSponsored()
                    {
                    $DbExt = new DbExt;
                    $today = date('Y-m-d');
                    $stmt = "UPDATE
    {{merchant}}
    SET is_sponsored='1'
    WHERE
    is_sponsored='2'
    AND
    sponsored_expiration <'$today'
    ";
                    $DbExt->qry($stmt);
                    }

                  public

                  function updateMerchantExpired()
                    {
                    $DbExt = new DbExt;
                    $today = date('Y-m-d');
                    $stmt = "UPDATE
    {{merchant}}
    SET status='expired'
    WHERE
    status='active'
    AND
    membership_expired <'$today'
    AND
    is_commission='1'
    ";
                    $DbExt->qry($stmt);
                    }

    public function getRatings($merchant_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT SUM(rating) as ratings ,COUNT(*) AS count
    FROM
    {{review}}
    WHERE
    merchant_id= " . FunctionsV3::q($merchant_id) . "
     ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      if ($res[0]['ratings'] >= 1)
                        {
                        $ret = array(
                          'ratings' => number_format($res[0]['ratings'] / $res[0]['count'], 1) ,
                          'votes' => $res[0]['count']
                        );
                        }
                        else
                        {
                        $ret = array(
                          'ratings' => 0,
                          'votes' => 0
                        );
                        }
                      }
                      else
                      {
                      $ret = array(
                        'ratings' => 0,
                        'votes' => 0
                      );
                      }

                    return $ret;
                    }

                  public

                  function getRatingsMeaning($rating = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{rating_meaning}}
    WHERE
    rating_start<=" . FunctionsV3::q($rating) . " AND rating_end>=" . FunctionsV3::q($rating) . "
    ORDER BY rating_start ASC   
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

    public function getRatingInfo($id = '')
      {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{rating_meaning}}
    WHERE
    id= " . FunctionsV3::q($id) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

    public function isClientRatingExist($merchant_id = '', $client_id = '')
      {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{rating}}
    WHERE   
    merchant_id= " . FunctionsV3::q($merchant_id) . "
    AND
    client_id= " . FunctionsV3::q($client_id) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function removeRatings($merchant_id = '', $client_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "DELETE FROM
    {{rating}}
    WHERE
    merchant_id='$merchant_id'
    AND
    client_id='$client_id'
    ";
                    if ($DbExt->qry($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function sizePriceToArray($json_data = '')
                  {
                    $this->data = 'list';
                    $data = '';
                    $size_list = $this->getSizeListAll();
                    $json_data = !empty($json_data) ? json_decode($json_data) : false;
                    if ($json_data != false)
                    {
                      foreach($json_data as $size_id => $price)
                      {
                        if (array_key_exists($size_id, (array)$size_list))
                        {
                          $size_info = $this->getSize($size_id);

                          $site_type;
                          if(!empty($size_list[$size_id]))
                          {
                            $site_type=$size_list[$size_id];
                          }
                          else
                          {
                            $site_type='Regular';
                          }

                          $data[] = array('price'       => $price,
                                          'size'        => $site_type,
                                          'size_id'     => $size_id,
                                          'size_trans'  => !empty($size_info['size_name_trans']) ? json_decode($size_info['size_name_trans'], true) : '');
                        }
                        else
                        {
                          $data[] = array('price'       =>'$'.$price);
                        }
                      }
                      return $data;
                    }
                    return false;
                  }
                  public function cookingRefToArray($json_data = '')
                    {
                    $data = '';
                    $json_data = !empty($json_data) ? json_decode($json_data) : false;
                    $cooking_ref = $this->getCookingRefAll();
                    if ($json_data != false)
                      {
                      foreach($json_data as $cooking_id)
                        {
                        if (array_key_exists($cooking_id, (array)$cooking_ref))
                          {
                          $data[$cooking_id] = $cooking_ref[$cooking_id];
                          }
                        }

                      return $data;
                      }

                    return false;
                    }

                  public

                  function addOnItemToArray($json_data = '', $multi_option = '', $multi_option_val, $two_flavors_position = '', $require_addon = '', $merhant_id = '')
                    {
                    $data = '';
                    $data_sub = '';
                    $json_data = !empty($json_data) ? json_decode($json_data) : false;
                    $this->data = "list";
                    $sub_category = $this->getSubcategory2($merhant_id);

                    // dump($sub_category);

                    if ($json_data != false)
                      {
                      foreach($json_data as $sub_id => $val)
                        {
                        if (array_key_exists($sub_id, (array)$sub_category))
                          {
                          foreach($val as $subitem_id)
                            {
                            if ($subitem_details = $this->getAddonItem($subitem_id, 'sequence'))
                            {
                              $cookingId = !empty($subitem_details['cooking_rec']) ? json_decode($subitem_details['cooking_rec'], true) : '';
                              $cooking_rec  = $this->getCookingRecJson($cookingId[0]);

                              $loadIng = array(); 
                              if(isset($cooking_rec)){
                                foreach (json_decode($cooking_rec['ingridents_json']) as $key => $value) {
                                  $loadIng[$key]['ingredients_id']    = $value->ingredients;
                                  $loadIng[$key]['ingredients_name']  = Yii::app()->functions->getIngredientsname($value->ingredients);
                                  $loadIng[$key]['checked']           = 'cheked';
                                }
                              }

                              $data_sub[] = array(
                                'sub_item_id'            => $subitem_details['sub_item_id'],
                                'sub_item_name'          => $subitem_details['sub_item_name'],
                                'item_description'       => $subitem_details['item_description'],
                                'price'                  => $subitem_details['price'],
                                'photo'                  => $subitem_details['photo'],
                                'cooking_rec'            => $loadIng,
                                'sub_item_name_trans'    => !empty($subitem_details['sub_item_name_trans']) ? json_decode($subitem_details['sub_item_name_trans'], true) : '',
                                'item_description_trans' => !empty($subitem_details['item_description_trans']) ? json_decode($subitem_details['item_description_trans'], true) : ''
                              );
                              }
                            }

                          $multi_options = '';
                          if (array_key_exists($sub_id, (array)$multi_option))
                            {
                            $multi_options = $multi_option[$sub_id];
                            }

                          $multi_option_vals = '';
                          if (array_key_exists($sub_id, (array)$multi_option_val))
                            {
                            $multi_option_vals = $multi_option_val[$sub_id];
                            }

                          $two_flavor = '';
                          if (array_key_exists($sub_id, (array)$two_flavors_position))
                            {
                            $two_flavor = $two_flavors_position[$sub_id];
                            }

                          $require_addons = '';
                          if (array_key_exists($sub_id, (array)$require_addon))
                            {
                            $require_addons = $require_addon[$sub_id];
                            }

                          $data[] = array(
                            'subcat_id' => $sub_id,
                            'subcat_name' => $sub_category[$sub_id],
                            'subcat_name_trans' => $this->getSubcategoryTranslation($sub_id) ,
                            'multi_option' => $multi_options,
                            'multi_option_val' => $multi_option_vals,
                            'two_flavor_position' => $two_flavor,
                            'require_addons' => $require_addons,
                            'sub_item' => $data_sub
                          );
                          $data_sub = '';
                          }
                        }

                      // dump($data);

                      return $data;
                      }

                    return false;
                    }

                  public

                  function multiOptionToArray($json_data = '')
                    {
                    $data = '';
                    $json_data = !empty($json_data) ? (array)json_decode($json_data) : false;
                    if (is_array($json_data) && count($json_data) >= 1)
                      {
                      foreach($json_data as $key => $val)
                        {
                        $data[$key] = $val[0];
                        }

                      return $data;
                      }

                    return false;
                    }
                  
                  public function getCustomerContactData($customer_contact_no,$merchant_id)
                  {
                    $DbExt = new DbExt;
                    $data;
                    $stmt = "SELECT * FROM {{client}} WHERE contact_phone='$customer_contact_no' ORDER BY client_id ASC";

                    if ($res = $DbExt->rst($stmt))
                    {
                      foreach($res as $val)
                      {
                        $data=$val['contact_phone'];
                      }
                      return $data;
                    }
                    return false;
                  }

                  public function getFoodItemByName($food_item_name = '', $addon = false, $merchant_id = '')
                  {
                    $DbExt = new DbExt;
                    $data = '';
                    $food_item_name = '%'. $food_item_name .'%';
                    $and = "";
                    
                    $this->details=$food_item_name;
                    
                    if (!empty($merchant_id))
                    {
                      $and = " AND merchant_id ='$merchant_id' ";
                    }

                    $food_option_not_available = getOption($merchant_id, 'food_option_not_available');

                    if (!empty($food_option_not_available))
                    {
                      if ($food_option_not_available == 1)
                      {
                        $and.= " AND not_available!='2'";
                      }
                    }
                    
                    $stmt = "SELECT * FROM {{item}} WHERE (merchant_item_id LIKE '$food_item_name' OR item_name LIKE '$food_item_name') AND status IN ('publish','published') $and ORDER BY sequence ASC";

                    //$stmt = "SELECT * FROM {{item}} WHERE CONCAT(item_id, ' ', item_name) LIKE '$food_item_name' AND status IN ('publish','published') $and ORDER BY sequence ASC";

                     

                    //$stmt = "SELECT * FROM {{item}} WHERE item_name like '$food_item_name' AND status IN ('publish','published') $and ORDER BY sequence ASC";
                    
                    if ($res = $DbExt->rst($stmt))
                    {
                      foreach($res as $val)
                        {
                        $multi_option = $this->multiOptionToArray($val['multi_option']);
                        $multi_option_val = $this->multiOptionToArray($val['multi_option_value']);
                        $price = $this->sizePriceToArray($val['price']);
                        $cooking_ref = $this->cookingRefToArray($val['cooking_ref']);
                        $addon_item = $this->addOnItemToArray($val['addon_item'], $multi_option, $multi_option_val);
                        $single_item = 1;
                        $single_details = '';
                        if (!is_array($addon_item) && count($addon_item) <= 1)
                        {
                          if (count($price) <= 1)
                            {
                              $single_item = 2;
                            $single_details['price']   = $price[0]['price'];
                            $single_details['size']    = $price[0]['size'];
                            $single_details['size_id'] = $price[0]['size_id'];
                            }
                          }

                        if (is_array($cooking_ref) && count($cooking_ref) >= 1)
                          {
                          $single_item = 1;
                          }

                        if (strlen($val['ingredients']) > 4)
                          {
                          $single_item = 1;
                          }

                        if ($addon == true)
                        {
                          $data[] = array(
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'single_item' => $single_item,
                            'single_details' => $single_details,
                            'not_available' => $val['not_available']
                            /*'cooking_ref'=>$cooking_ref,
                            'addon_item'=>$addon_item*/
                          );
                          }
                          else
                          {
                          $max_price=(int)max(json_decode($val['price'],true));
                          if(isset($val['discount']))
                          {
                            $discount_price=(int)($max_price - $val['discount']);
                          }
                          $data[] = array(
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'prices' =>displayPrice(baseCurrency() , prettyFormat($max_price)),
                            'single_item' => $single_item,
                            'single_details' => $single_details,
                            'not_available' => $val['not_available'],
                            'discount_price'=>displayPrice(baseCurrency() , prettyFormat($discount_price)),
                          );
                          }
                        }

                      return $data;
                      }

                    return false;
                  }

                  public function getItemByCategory($category_id = '', $addon = false, $merchant_id = '')
                  {
                    $DbExt = new DbExt;
                    $data = '';
                    $category = '%"' . $category_id . '"%';
                    $and = "";
                    if (!empty($merchant_id))
                      {
                      $and = " AND merchant_id ='$merchant_id' ";
                      }

                    $food_option_not_available = getOption($merchant_id, 'food_option_not_available');
                    if (!empty($food_option_not_available))
                      {
                      if ($food_option_not_available == 1)
                        {
                        $and.= " AND not_available!='2'";
                        }
                      }
                    if($category_id!=0)
                    { 
                      $stmt = "SELECT * FROM
                              {{item}}
                              WHERE
                              category like '$category'
                              AND
                              status IN ('publish','published')
                              $and
                              ORDER BY sequence ASC
                              ";
                    }
                    else
                   {
                    $stmt = " SELECT * FROM
                    {{item}}
                    WHERE
                    status IN ('publish','published')
                    $and
                    ORDER BY sequence ASC";
                   } 
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $multi_option = $this->multiOptionToArray($val['multi_option']);
                        $multi_option_val = $this->multiOptionToArray($val['multi_option_value']);
                        $price = $this->sizePriceToArray($val['price']);
                        $cooking_ref = $this->cookingRefToArray($val['cooking_ref']);
                        $addon_item = $this->addOnItemToArray($val['addon_item'], $multi_option, $multi_option_val);
                        $single_item = 1;
                        $single_details = '';
                        if (!is_array($addon_item) && count($addon_item) <= 1)
                          {
                          if (count($price) <= 1)
                            {
                              $single_item = 2;
                            $single_details['price']   = $price[0]['price'];
                            $single_details['size']    = $price[0]['size'];
                            $single_details['size_id'] = $price[0]['size_id'];
                            }
                          }

                        if (is_array($cooking_ref) && count($cooking_ref) >= 1)
                          {
                          $single_item = 1;
                          }

                        if (strlen($val['ingredients']) > 4)
                          {
                          $single_item = 1;
                          }

                        if ($addon == true)
                        {
                          $data[] = array(
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'single_item' => $single_item,
                            'single_details' => $single_details,
                            'not_available' => $val['not_available']
                            /*'cooking_ref'=>$cooking_ref,
                            'addon_item'=>$addon_item*/
                          );
                          }
                          else
                          {
                          $max_price=(int)max(json_decode($val['price'],true));
                          if(isset($val['discount']))
                          {
                            $discount_price=(int)($max_price - $val['discount']);
                          }
                          $data[] = array(
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'prices' =>displayPrice(baseCurrency() , prettyFormat($max_price)),
                            'single_item' => $single_item,
                            'single_details' => $single_details,
                            'not_available' => $val['not_available'],
                            'discount_price'=>displayPrice(baseCurrency() , prettyFormat($discount_price)),
                          );
                          }
                        }

                      return $data;
                      }

                    return false;
                    }
                  function ingredientsToArray_MultiDimensional($json_data = ''){
                    $json_data_main = !empty($json_data) ? json_decode($json_data) : false;
                    if ($json_data_main != false){
                      $ingredient_name = array();
                      foreach ($json_data_main as $key => $value) {
                        if(is_array($value)){
                          foreach ($value as $k => $v) {
                            $ingredient_name[$key][$k]['ingredients_id']   = $v;
                            $ingredient_name[$key][$k]['ingredients_name'] = Yii::app()->functions->getIngredientsname($v);
                          }
                        }
                        else{
                          return false;
                        }
                      }
                      return $ingredient_name;
                    } return false;
                  
                    /*$json_data_main = !empty($json_data) ? json_decode($json_data) : false;
                    $cooking_ref = $this->getIngredientsAll();
                    
                    if ($json_data_main != false)
                    {
                      $data_main = '';
                      foreach ($json_data_main as $di_key => $di_value) 
                      {
                        $data_sub='';
                        foreach ($di_value as $dlv_key => $dlv_value) 
                        {
                          if (array_key_exists($dlv_value, (array)$cooking_ref))
                          {
                            $data_sub[$dlv_key] = $cooking_ref[$dlv_value];    
                          }
                        }
                        $data_main[$di_key]=$data_sub;
                      }
                      return $data_main;
                    }
                    return false;*/

                    // $data = '';
                    // $json_data = !empty($json_data) ? json_decode($json_data) : false;
                    // $cooking_ref = $this->getIngredientsAll();
                    
                    // if ($json_data != false)
                    // {
                    //   foreach($json_data as $cooking_id)
                    //   {
                    //     if (array_key_exists($cooking_id, (array)$cooking_ref))
                    //     {
                    //       $data[$cooking_id] = $cooking_ref[$cooking_id];
                    //     }
                    //   }
                    //   return $data;
                    // }
                    // return false;
                  }
                  public function getItemById($item_id = '', $addon = true)
                  {
                    $DbExt = new DbExt;
                    $data = '';
                    $stmt = "SELECT * FROM {{item}} WHERE item_id ='" . $item_id . "' LIMIT 0,1";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $multi_option = $this->multiOptionToArray($val['multi_option']);
                        $multi_option_val = $this->multiOptionToArray($val['multi_option_value']);
                        $two_flavors_position = $this->multiOptionToArray($val['two_flavors_position']);
                        $require_addon = $this->multiOptionToArray($val['require_addon']);
                        $price = $this->sizePriceToArray($val['price']);
                        $cooking_ref = $this->cookingRefToArray($val['cooking_ref']);
                        $addon_item = $this->addOnItemToArray($val['addon_item'], $multi_option, $multi_option_val, $two_flavors_position, $require_addon, $val['merchant_id']);
                        //$ingredients = $this->ingredientsToArray($val['optional_ingredients']);
                        $ingredients = $this->ingredientsToArray_MultiDimensional($val['optional_ingredients']);
                        $cooking_ref2 = $this->cookingRefToArray2($val['cooking_ref']);
                        $cooking_rec = $val['cooking_rec'];
                        
                        
                        if($addon == true)
                        {
                          $data = array(
                            'merchant_id' => $val['merchant_id'],
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'prices' => $price,
                            'cooking_ref' => $cooking_ref,
                            'cooking_ref_trans' => isset($cooking_ref2['cooking_name_trans']) ? $cooking_ref2['cooking_name_trans'] : '',
                            'addon_item' => $addon_item,
                            'ingredients' => $ingredients,
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'two_flavors' => $val['two_flavors'],
                            'gallery_photo' => $val['gallery_photo'],
                            'cooking_rec' => $cooking_rec
                            
                          );
                          }
                          else
                          {
                          $data = array(
                            'merchant_id' => $val['merchant_id'],
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'prices' => $price,
                            'ingredients' => $ingredients,
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'two_flavors' => $val['two_flavors'],
                            'gallery_photo' => $val['gallery_photo'],
                            'cooking_rec' => $cooking_rec
                          );
                          }
                        }

                      return $data;
                      }

                    return false;
                    }

                    
                  public

                  function getMerchantMenu($merchant_id = '', $food_name = '')
                    {
                    $data = '';
                    $this->data = 'list';
                    if ($res = $this->getCategoryList2($merchant_id, $food_name))
                      {
                      foreach($res as $cat_i => $cat_name)
                        {
                        $data[] = array(
                          'category_id' => $cat_i,
                          'category_name' => $cat_name['category_name'],
                          'category_description' => $cat_name['category_description'],
                          'category_name_trans' => !empty($cat_name['category_name_trans']) ? json_decode($cat_name['category_name_trans'], true) : '',
                          'photo' => $cat_name['photo'],
                          'category_description_trans' => !empty($cat_name['category_description_trans']) ? json_decode($cat_name['category_description_trans'], true) : '',
                          'dish' => $cat_name['dish'],
                          'item' => $this->getItemByCategory($cat_i, false, $merchant_id)
                        );
                        }

                      return $data;
                      }

                    return false;
                    }

                  public function unPrettyPrice($price = '')
                    {
                      if (!empty($price))
                        {
                          // return number_format($price,2,".","");
                          return str_replace(",", "", $price);
                        }
                      return false;
                    }

                  /*prettyFormat is control on admin area not merchant*/
                  public

                  function prettyFormat($price = '', $merchant_id = '')
                    {
                    /*$decimal=yii::app()->functions->getOption('merchant_decimal',$merchant_id);
                    $decimal_separators=yii::app()->functions->getOption('merchant_use_separators',$merchant_id);*/
                    $decimal = Yii::app()->functions->getOptionAdmin('admin_decimal_place');
                    $decimal_separators = Yii::app()->functions->getOptionAdmin('admin_use_separators');
                    $thousand_separator = Yii::app()->functions->getOptionAdmin('admin_thousand_separator');
                    $decimal_separator = Yii::app()->functions->getOptionAdmin('admin_decimal_separator');
                    if (empty($thousand_separator))
                      {
                      $thousand_separator = ',';
                      }

                    if (empty($decimal_separator))
                      {
                      $decimal_separator = '.';
                      }

                    $thou_separator = '';
                    if (!empty($price))
                      {
                      if ($decimal == "")
                        {
                        $decimal = 2;
                        }

                      if ($decimal_separators == "yes")
                        {

                        // $thou_separator=",";

                        $thou_separator = $thousand_separator;
                        }

                      // return number_format((float)$price,$decimal,".",$thou_separator);

                      return number_format((float)$price, $decimal, $decimal_separator, $thou_separator);
                      }

                    if ($decimal == "")
                      {
                      $decimal = 2;
                      }

                    // return number_format(0,$decimal,".",$thou_separator);

                    $thou_separator = $thousand_separator;
                    return number_format(0, $decimal, $decimal_separator, $thou_separator);
                    }

                  public

                  function explodeData($data = '')
                  {
                    
                    if (preg_match("/|/i", $data))
                      {
                      $ret = explode("|", $data);
                      if (is_array($ret) && count($ret) >= 1)
                        {
                        return $ret;
                        }
                      }

                    return false;
                    }

  /*public function displayOrderHTML($data = '', $cart_item = '', $receipt = false, $new_order_id = ''){
      $item_array   = '';
      $this->code   = 2;
      $subtotal     = 0;
      $subtotal_non = 0;
      $htm          = '';
      $mid = isset($data['merchant_id']) ? $data['merchant_id'] : '';
      if (empty($mid)){
        $this->msg = Yii::t("default","Merchant ID is empty");
        return;
      }
      Yii::app()->functions->data = "list";
      $food_item   = Yii::app()->functions->getFoodItemLists($mid);
      $subcat_list = Yii::app()->functions->getAddOnLists($mid);
      if(isset($cart_item)){
        if(is_array($cart_item) && count($cart_item) >= 1){
          $x = 0;
          foreach($cart_item as $key => $val){

          }
        }
      }
    }*/

    public function displayOrderHTML($data = '', $cart_item = '', $receipt = false, $new_order_id = '')
    {
                    $item_array = '';
                    $this->code = 2;
                    $htm = '';
                    $subtotal = 0;
                    $subtotal_non = 0;
                    $mid = isset($data['merchant_id']) ? $data['merchant_id'] : '';

                    if (empty($mid))
                      {
                      $this->msg = Yii::t("default", "Merchant ID is empty");
                      return;
                      }

                    Yii::app()->functions->data = "list";
                    $food_item = Yii::app()->functions->getFoodItemLists($mid);
                    $subcat_list = Yii::app()->functions->getAddOnLists($mid);


                    if (isset($cart_item))
                      {
                      if (is_array($cart_item) && count($cart_item) >= 1)
                        {
                        $x = 0;
                        foreach($cart_item as $key => $val)
                          {

                          // dump($val);

                          $val['notes'] = isset($val['notes']) ? $val['notes'] : "";
                          $size_words = '';
                          $t = !empty($val['price']) ? explode("|", $val['price']) : '';
                          if (is_array($t) && count($t) >= 1)
                            {
                            $val['price'] = $t[0];
                            if (isset($t[1]))
                              {
                              $size_words = $t[1];
                              }
                              else $size_words = '';
                            }

                          $price = cleanNumber(unPrettyPrice($val['price']));
                          if (!empty($val['discount']))
                            {
                            $val['discount'] = unPrettyPrice($val['discount']);
                            $price = $price - $val['discount'];
                            }

                          $qty = $val['qty'];
                          /** fixed addon qty */
                          $total_price = $val['qty'] * $price;
                          /** check if item is taxable*/

                          // dump($val);

                          $food_taxable = true;
                          if (isset($val['non_taxable']))
                            {
                            if ($val['non_taxable'] == 2)
                              {
                              $food_taxable = false;
                              }
                            }

                          $subtotal = $subtotal + $total_price;
                          if ($food_taxable == false)
                            {

                            // dump($total_price);

                            $subtotal_non = $subtotal_non + $total_price;
                            }

                          /*$size_words='';
                          if ( $price_size=explodeData($val['price'])){
                          if (isset($price_size[1])){
                          $size_words=$price_size[1];
                          }
                          } */
                          /** Translation */
                          $food_infos = '';
                          $size_info_trans = '';
                          $cooking_ref_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                            {
                            $food_info = $this->getFoodItem($val['item_id']);
                            $food_infos['item_name_trans'] = !empty($food_info['item_name_trans']) ? json_decode($food_info['item_name_trans'], true) : '';
                            if (!empty($size_words))
                              {
                              $size_info_trans = $this->getSizeTranslation($size_words, $mid);
                              }

                            if (!empty($val['cooking_ref']))
                              {
                              $cooking_ref_trans = $this->getCookingTranslation($val['cooking_ref'], $mid);
                              }
                            }

                          /*dump($food_item);
                          dump($val['item_id']);*/
                          $htm.= '<div class="item-order-list item-row">';
                          $val['category_id'] = isset($val['category_id']) ? $val['category_id'] : '';
                          if ($res_category = $this->getCategory($val['category_id']))
                            {
                            $category_name_trans['category_name_trans'] = !empty($res_category['category_name_trans']) ? json_decode($res_category['category_name_trans'], true) : false;
                            $htm.= "<p style=\"margin:0;\"><b>" . qTranslate($res_category['category_name'], 'category_name', $category_name_trans) . "</b></p>";
                            }

                          // dump($htm);

                          $htm.= '<div class="a">' . $val['qty'] . '</div>';
                          $htm.= '<div class="b">' . qTranslate(isset($food_item[$val['item_id']]) ? $food_item[$val['item_id']] : '', 'item_name', $food_infos);
                          if (!empty($size_words))
                            {
                            $htm.= "(" . qTranslate($size_words, 'size_name', $size_info_trans) . ")";
                            }

                          // dump($val);
                          // array value

                          $item_array[$key] = array(
                            'item_id' => $val['item_id'],
                            'item_name' => isset($food_item[$val['item_id']]) ? $food_item[$val['item_id']] : '',
                            'size_words' => $size_words,
                            'qty' => $val['qty'],
                            'normal_price' => prettyFormat($val['price']) ,
                            'discounted_price' => $price,
                            'discount' => $val['discount'],
                            'order_notes' => isset($val['notes']) ? $val['notes'] : '',
                            'cooking_ref' => isset($val['cooking_ref']) ? $val['cooking_ref'] : '',
                            'ingredients' => isset($val['ingredients']) ? $val['ingredients'] : '',
                            'non_taxable' => isset($val['non_taxable']) ? $val['non_taxable'] : 1,
                            'category_id' => isset($val['category_id']) ? $val['category_id'] : '',
                            'category_name' => isset($res_category['category_name_trans']) ? $res_category['category_name'] : '',
                            'category_name_trans' => isset($category_name_trans) ? $category_name_trans : '',
                            'item_name_trans' => isset($food_infos) ? $food_infos : '',
                            'size_name_trans' => isset($size_info_trans) ? $size_info_trans : '',
                            'cooking_name_trans' => isset($cooking_ref_trans) ? $cooking_ref_trans : ''
                          );
                          
                          $htm.= Widgets::displaySpicyIconByID($val['item_id']);
                          if (!empty($val['discount']))
                            {
                            $htm.= "<p class=\"uk-text-small\">" . "<span class=\"normal-price\">" . displayPrice(baseCurrency() , prettyFormat($val['price'])) . " </span>" . "<span class=\"sale-price\">" . displayPrice(baseCurrency() , prettyFormat($price)) . "</span>" . "</p>";
                            }
                            else
                            {
                            $htm.= "<p class=\"uk-text-small\">" . "<span class=\"base-price\">" . displayPrice(baseCurrency() , prettyFormat($val['price'])) . "</span>" . "</p>";
                            }

                          if (!empty($val['cooking_ref']))
                            {
                            $htm.= "<p class=\"small\">" . qTranslate($val['cooking_ref'], 'cooking_name', $cooking_ref_trans) . "</p>";
                            }

                          if (!empty($val['notes']))
                            {
                            $htm.= "<p class=\"small text-info\">" . $val['notes'] . "</p>";
                            }

                          /*ingredients*/
                          if (isset($val['ingredients']))
                            {
                            if (!empty($val['ingredients']))
                              {
                              if (is_array($val['ingredients']) && count($val['ingredients']) >= 1)
                                {
                                $htm.= "<p class=\"small ingredients-label\">" . t("Ingredients") . ":</p>";
                                foreach($val['ingredients'] as $val_ingred)
                                  {
                                  if ($details_ingredients = FunctionsV3::getIngredientsByName($val_ingred, $mid))
                                    {
                                    $_ingredients['ingredients_name_trans'] = json_decode($details_ingredients['ingredients_name_trans'], true);
                                    $htm.= "<p class=\"small\">" . qTranslate($val_ingred, 'ingredients_name', $_ingredients) . "</p>";
                                    }
                                    else $htm.= "<p class=\"small\">" . $val_ingred . "</p>";
                                  }
                                }
                              }
                            }

                          $htm.= '</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="c">';
                          if ($receipt == false):
                            $htm.= '<a href="javascript:;" class="edit_item" data-row="' . $key . '" rel="' . $val['item_id'] . '" >
                              <i class="ion-compose"></i>
                           </a>';
                            $htm.= '<a href="javascript:;" class="delete_item" data-row="' . $key . '" rel="' . $val['item_id'] . '" >
                             <i class="ion-trash-a"></i>
                          </a>';
                          endif;
                          $htm.= '</div>';
                          $htm.= '<div class="d">' . displayPrice(baseCurrency() , prettyFormat($total_price, $mid)) . '</div>';
                          $htm.= '</div>';
                          $htm.= '<div class="clear"></div>';
                          /*SUB ITEM*/

                          // dump($val);
                          // $item_array[$key]['sub_item']=$val['sub_item'];

                          $val['sub_item'] = isset($val['sub_item']) ? $val['sub_item'] : '';

                          // dump($val['sub_item']);
                          // $val['sub_item']='';

                          if (is_array($val['sub_item']) && count($val['sub_item']) >= 1)
                            {
                            foreach($val['sub_item'] as $cat_id => $val_sub)
                              {
                              if (array_key_exists($cat_id, (array)$subcat_list))
                                {

                                // ** Translation */

                                $subcategory_trans = '';
                                if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                                  {
                                  if ($subcategory_tran = $this->getAddonCategory($cat_id))
                                    {
                                    $subcategory_trans['subcategory_name_trans'] = !empty($subcategory_tran['subcategory_name_trans']) ? json_decode($subcategory_tran['subcategory_name_trans'], true) : '';
                                    }
                                  }

                                $htm.= '<div class="a"></div>';
                                $htm.= '<div class="b uk-text-success">' . qTranslate($subcat_list[$cat_id], 'subcategory_name', $subcategory_trans) . '</div>';
                                $htm.= '<div class="clear"></div>';
                                }

                              $addon_qty = 1;
                              foreach($val_sub as $addon_row => $val_subs)
                                {
                                if (isset($val['addon_qty'][$cat_id]))
                                  {
                                  $addon_qty = $val['addon_qty'][$cat_id][$addon_row];
                                  }
                                  else
                                  {
                                  $addon_qty = $qty;
                                  /** fixed addon qty */
                                  /*if ( in_array($val['item_id'],(array)$added_item)){
                                  $addon_qty=0;
                                  }*/
                                  }

                                $val_subs = explodeData($val_subs);

                                // dump($val_subs);

                                $addon_raw_price = prettyFormat($val_subs[1]);
                                $addon_item_price = unPrettyPrice($val_subs[1]);
                                $addon_item_price = $addon_qty * $addon_item_price;
                                /** two flavor */
                                if (!isset($val['two_flavors']))
                                  {
                                  $val['two_flavors'] = '';
                                  }

                                if ($val['two_flavors'] == 2)
                                  {
                                  if ($val_subs[3] == "")
                                    {
                                    $subtotal+= $addon_item_price;
                                    if ($food_taxable == false)
                                      {
                                      $subtotal_non+= $addon_item_price;
                                      }
                                    }
                                  }
                                  else
                                  {
                                  /** check if item is taxable*/
                                  $subtotal+= $addon_item_price;
                                  if ($food_taxable == false)
                                    {
                                    $subtotal_non+= $addon_item_price;
                                    }
                                  }

                                $item_array[$key]['sub_item'][] = array(
                                  'addon_name' => $val_subs[2],
                                  'addon_category' => $subcat_list[$cat_id],
                                  'addon_qty' => $addon_qty,

                                  // 'addon_price'=>$addon_item_price

                                  'addon_price' => unPrettyPrice($val_subs[1])
                                );
                                /**translation */
                                $addon_name_trans = '';
                                if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                                  {
                                  $addon_name_trans = $this->getAddonTranslation($val_subs[2], $mid);
                                  }

                                $htm.= '<div class="a">' . $addon_qty . 'x</div>';
                                $htm.= '<div class="b uk-text-muted">' . "$addon_raw_price " . qTranslate($val_subs[2], 'sub_item_name', $addon_name_trans) . '</div>';
                                $htm.= '<div class="manage">';
                                if ($addon_item_price != 0)
                                  {
                                  $htm.= '<div class="d">' . displayPrice(baseCurrency() , prettyFormat($addon_item_price)) . '</div>';
                                  }
                                  else $htm.= '<div class="d">-</div>';
                                $htm.= '</div>';
                                $htm.= '<div class="clear"></div>';
                                /*changes for driver app*/
                                $item_array[$key]['new_sub_item'][$subcat_list[$cat_id]][] = array(
                                  'addon_name' => $val_subs[2],
                                  'addon_category' => $subcat_list[$cat_id],
                                  'addon_qty' => $addon_qty,
                                  'addon_price' => unPrettyPrice($val_subs[1]) ,
                                  'subcategory_name_trans' => isset($subcategory_trans) ? $subcategory_trans : '',
                                  'sub_item_name_trans' => isset($addon_name_trans) ? $addon_name_trans : ''
                                );
                                }
                              }
                            }

                          $htm.= '</div>';
                          $x++;
                          $added_item[] = $val['item_id'];
                          /** fixed addon qty */
                          }

                        $taxable_subtotal = 0;
                        $tax_amt = 0;
                        $tax = Yii::app()->functions->getOption('merchant_tax', $mid);

                        // dump($tax);

                        /*if transaction is pickup*/
                        /*if ($data['delivery_type']=="pickup"){
                        $tax=0;
                        }*/
                        $tax_amt = $tax;
                        $delivery_charges = Yii::app()->functions->getOption('merchant_delivery_charges', $mid);
                        /*dump($delivery_charges);
                        dump($_SESSION['shipping_fee']);*/

                        // shipping rates

                        if (isset($_SESSION['shipping_fee']))
                          {
                          if (is_numeric($_SESSION['shipping_fee']))
                            {
                            if ($_SESSION['shipping_fee'] > 0.0001)
                              {
                              $delivery_charges = $_SESSION['shipping_fee'];
                              }
                            }
                          }

                        // if (isset($data['delivery_charge']) && $data['delivery_charge']>=1){

                        if (isset($data['delivery_charge']))
                          {
                          $delivery_charges = $data['delivery_charge'];
                          }

                        /*EXTRA DELIVERY COST*/
                        if (!$receipt)
                          {
                          if ($data['delivery_type'] == "delivery")
                            {
                            $delivery_time = isset($_SESSION['kr_delivery_options']['delivery_time']) ? $_SESSION['kr_delivery_options']['delivery_time'] : '';
                            $delivery_date = isset($_SESSION['kr_delivery_options']['delivery_date']) ? $_SESSION['kr_delivery_options']['delivery_date'] : '';
                            if (FunctionsV3::enabledExtraCharges())
                              {
                              $delivery_charges = FunctionsV3::extraDeliveryFee($mid, $delivery_charges, $delivery_time, $delivery_date);
                              }
                            }
                          }

                        /*EXTRA DELIVERY COST*/

                        // end shipping rates

                        $merchant_packaging_charge = Yii::app()->functions->getOption('merchant_packaging_charge', $mid);

                        // fixed packaging charge

                        if (isset($data['packaging']))
                          {
                          $merchant_packaging_charge = $data['packaging'];
                          }

                        if (!empty($delivery_charges))
                          {
                          $delivery_charges = unPrettyPrice($delivery_charges);
                          }
                          else $delivery_charges = 0;
                        /*if transaction is pickup*/

                        // dump($data);

                        if ($data['delivery_type'] == "pickup" || $data['delivery_type'] == "dinein")
                          {
                          $delivery_charges = 0;
                          }

                        if ($data['delivery_type'] == "dinein")
                          {
                          $merchant_packaging_charge = 0;
                          }

                        /*VOUCHER*/
                        $has_voucher = false;
                        $less_voucher = 0;
                        $voucher_type = "";
                        $has_voucher_orig = false;
                        $less_voucher_orig = 0;
                        $pts_redeem_amt_orig = 0;
                        $pts_redeem_amt_found = false;
                        $pts_redeem_amt = 0;
                        $order_infos = array();
                        if (isset($_SESSION['voucher_code']))
                          {
                          if (is_array($_SESSION['voucher_code']))
                            {
                            $has_voucher = true;

                            // dump($_SESSION['voucher_code']);

                            $_SESSION['voucher_code']['amount'] = unPrettyPrice($_SESSION['voucher_code']['amount']);
                            if ($_SESSION['voucher_code']['voucher_type'] == "Flatt")
                              {
                              $less_voucher = $_SESSION['voucher_code']['amount'];
                              }
                              else
                              {
                              $less_voucher = $subtotal * ($_SESSION['voucher_code']['amount'] / 100);
                              $voucher_type = normalPrettyPrice($_SESSION['voucher_code']['amount']) . "%";
                              }

                            $_SESSION['less_voucher'] = $less_voucher;
                            }
                          }

                        if ($receipt == true)
                          {
                          $order_ids = isset($data['order_id']) ? $data['order_id'] : '';
                          if (isset($_GET['id']))
                            {
                            $order_ids = $_GET['id'];
                            }

                          $order_infos = $this->getOrderInfo($order_ids);

                          // dump($order_infos);

                          if (!empty($order_infos['voucher_code']))
                            {
                            $has_voucher = true;
                            if ($order_infos['voucher_type'] == "Flatt")
                              {
                              $less_voucher = $order_infos['voucher_amount'];
                              }
                              else
                              {
                              $voucher_type = normalPrettyPrice((integer)$order_infos['voucher_amount']) . "%";
                              $less_voucher = $subtotal * ($order_infos['voucher_amount'] / 100);
                              }
                            }
                            else $has_voucher = false;
                          }

                        /*GET CALCULATION METHOD*/
                        $calculation_method = '';
                        if ($receipt == true)
                          {
                          $calculation_method = $order_infos['calculation_method'];
                          }
                          else
                          {
                          $calculation_method = FunctionsV3::getReceiptCalculationMethod();
                          }

                        /*VOUCHER*/
                        if($receipt == true)
                          {
                          // if ($order_infos['calculation_method']==2){
                            if ($calculation_method == 2)
                              {
                                $has_voucher_orig = $has_voucher;
                                $less_voucher_orig = $less_voucher;
                                $has_voucher = false;
                                $less_voucher = 0;
                              }
                          }
                          else
                            {
                            // if(FunctionsV3::isReceiptCalculationMethodTwo()){
                              if($calculation_method == 2)
                                {
                                  $has_voucher_orig = $has_voucher;
                                  $less_voucher_orig = $less_voucher;
                                  $has_voucher = false;
                                  $less_voucher = 0;
                                }
                            }

                        if ($less_voucher == true)
                          {
                          $subtotal = $subtotal - $less_voucher;
                          /** check if item is taxable*/
                          if ($food_taxable == false)
                            {
                            $subtotal_non = $subtotal_non - $less_voucher;
                            }
                          }

                        /*PROMO STARTS HERE*/
                        $show_discount = false;
                        $discounted_amount = 0;
                        $merchant_discount_amount = 0;
                        $discounted_amount_orig = 0;
                        $has_discount = false;
                        if (isset($_SESSION['promo_discount']))
                          {
                          unset($_SESSION['promo_discount']);
                          }

                        if ($receipt == true)
                          {
                          $_GET['id'] = isset($_GET['id']) ? $_GET['id'] : $new_order_id;
                          if ($promo_res = $this->getOrderDiscount($_GET['id']))
                            {
                            if ($promo_res['discounted_amount'] >= 0.0001)
                              {

                              // if ($order_infos['calculation_method']==2){
                              if ($calculation_method == 2)
                                {
                                $merchant_discount_amount = number_format($promo_res['discount_percentage'], 0);
                                $discounted_amount = $promo_res['discounted_amount'];
                                $has_discount = true;
                                }
                                else
                                {
                                $show_discount = true;
                                $merchant_discount_amount = number_format($promo_res['discount_percentage'], 0);
                                $discounted_amount = $promo_res['discounted_amount'];
                                $subtotal = $subtotal - $discounted_amount;
                                /** check if item is taxable*/
                                if ($food_taxable == false)
                                  {

                                  // $subtotal_non=$subtotal_non-$discounted_amount;

                                  }
                                }
                              }
                            }
                          }
                          else
                          {

                          // if ( $promo_res=Yii::app()->functions->getMerchantOffersActive($mid)){

                          if ($promo_res = FunctionsV3::getMerchantOffersActive($mid, $data['delivery_type']))
                            {

                            // dump($promo_res);

                            $offer_continue = true;
                            if (isset($promo_res['applicable_to']))
                              {
                              if (!empty($promo_res['applicable_to']))
                                {
                                if ($promo_res['applicable_to'] != "all")
                                  {
                                  $applicable_to = json_decode($promo_res['applicable_to'], true);
                                  if (!in_array($data['delivery_type'], (array)$applicable_to))
                                    {
                                    $offer_continue = false;
                                    }
                                  }
                                }
                              }

                            $merchant_spend_amount = $promo_res['offer_price'];
                            $merchant_discount_amount = number_format($promo_res['offer_percentage'], 0);
                            if ($offer_continue)
                              {
                              if ($subtotal >= $merchant_spend_amount)
                                {

                                // if(FunctionsV3::isReceiptCalculationMethodTwo()){

                                if ($calculation_method == 2)
                                  {
                                  $merchant_discount_amount1 = $merchant_discount_amount / 100;
                                  $discounted_amount = $subtotal * $merchant_discount_amount1;
                                  $has_discount = true;
                                  }
                                  else
                                  {
                                  $show_discount = true;
                                  $merchant_discount_amount1 = $merchant_discount_amount / 100;
                                  $discounted_amount = $subtotal * $merchant_discount_amount1;
                                  $subtotal = $subtotal - $discounted_amount;
                                  $_SESSION['promo_discount'] = 1;
                                  /** check if item is taxable*/
                                  if ($food_taxable == false)
                                    {

                                    // $subtotal_non=$subtotal_non-$discounted_amount;

                                    }
                                  }
                                }
                              }
                            }
                          }

                        /*dump($discounted_amount);
                        dump($merchant_discount_amount);*/
                        /**above sub total free delivery*/
                        $free_delivery = false;
                        if ($data['delivery_type'] == "delivery")
                          {
                          if (!isset($_GET['backend']))
                            {
                            $free_delivery_above_price = Yii::app()->functions->getOption("free_delivery_above_price", $mid);
                            if (!empty($free_delivery_above_price))
                              {
                              if ($subtotal >= $free_delivery_above_price)
                                {
                                $delivery_charges = 0;
                                $free_delivery = true;
                                }
                              }
                            }
                          }

                        /**above sub total free delivery*/
                        /** packaging incremental*/
                        if (Yii::app()->functions->getOption("merchant_packaging_increment", $mid) == 2)
                          {
                          if (!isset($data['packaging']))
                            {
                            $total_cart_item = 0;
                            foreach($cart_item as $cart_item_x)
                              {
                              $total_cart_item+= $cart_item_x['qty'];
                              }

                            $merchant_packaging_charge = $total_cart_item * $merchant_packaging_charge;
                            }
                          }

                        /*POINTS PROGRAM*/
                        if (FunctionsV3::hasModuleAddon("pointsprogram"))
                          {
                          if (isset($_SESSION['pts_redeem_amt']) && $_SESSION['pts_redeem_amt'] > 0.01)
                            {
                            $pts_redeem_amt = unPrettyPrice($_SESSION['pts_redeem_amt']);

                            // if(FunctionsV3::isReceiptCalculationMethodTwo()){

                            if ($calculation_method == 2)
                              {
                              $subtotal = unPrettyPrice($subtotal);
                              $pts_redeem_amt_found = true;
                              }
                              else $subtotal = unPrettyPrice($subtotal) - $pts_redeem_amt;
                            }
                            else
                            {
                            if ($receipt == true)
                              {
                              if (isset($data['points_discount']) && $data['points_discount'] > 0.01)
                                {
                                $pts_redeem_amt = unPrettyPrice($data['points_discount']);

                                // if ($order_infos['calculation_method']==2){

                                if ($calculation_method == 2)
                                  {
                                  $subtotal = unPrettyPrice($subtotal);
                                  $pts_redeem_amt_found = true;
                                  }
                                  else $subtotal = unPrettyPrice($subtotal) - $pts_redeem_amt;
                                }
                              }
                            }
                          }

                        if (!empty($tax))
                          {
                          $tax = $tax / 100;
                          /** check if item is taxable*/
                          $temp_delivery_charges = $delivery_charges;
                          if (Yii::app()->functions->getOption("merchant_tax_charges", $mid) == 2)
                            {
                            $temp_delivery_charges = 0;
                            }

                          if ($receipt == true)
                            {
                            if (isset($data['donot_apply_tax_delivery']))
                              {
                              if ($data['donot_apply_tax_delivery'] == 2)
                                {
                                $temp_delivery_charges = 0;
                                }
                                else $temp_delivery_charges = $delivery_charges;
                              }
                            }

                          if (!isset($subtotal_non))
                            {
                            $subtotal_non = 0;
                            }

                          // $htm.="=>$subtotal - $subtotal_non <br/>";

                          if ($subtotal_non >= 0.0001)
                            {
                            $temp_subtotal = $subtotal - $subtotal_non;

                            // $htm.="temp_subtotal=>$temp_subtotal <br/>";

                            if ($temp_subtotal >= 0.0001)
                              {
                              $taxable_subtotal = ($temp_subtotal + $temp_delivery_charges + $merchant_packaging_charge) * $tax;
                              }
                            }
                            else
                            {
                            $taxable_subtotal = ($subtotal + $temp_delivery_charges + $merchant_packaging_charge) * $tax;
                            }

                          /*dump($temp_delivery_charges."=>".$merchant_packaging_charge);
                          dump($subtotal);
                          dump($subtotal_non);
                          dump("taxable_subtotal=>".$taxable_subtotal);*/
                          }

                        // $htm.="TAXABLE=>$taxable_subtotal <br/>";

                        $total = $subtotal + $taxable_subtotal + $delivery_charges + $merchant_packaging_charge;

                        
                        /*VOUCHER*/
                        $htm.= '<div class="summary-wrap">';
                        if ($has_voucher == true)
                          {
                          if ($show_discount == true):
                            $htm.= FunctionsV3::receiptRowTotal(t("Discount") . " $merchant_discount_amount%", displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)));
                          endif;
                          /*$htm.=FunctionsV3::receiptRowTotal("Sub Total",
                          displayPrice(baseCurrency(),prettyFormat($subtotal+$less_voucher,$mid)),'','cart_subtotal'
                          );*/
                          if ($receipt == true)
                            {
                            $voucher_code = " - " . $order_infos['voucher_code'] . "";
                            }
                            else $voucher_code = '';
                          $htm.= FunctionsV3::receiptRowTotal(Yii::t("default", "Less Voucher") . " " . $voucher_type, "(" . displayPrice(baseCurrency() , prettyFormat($less_voucher, $mid) . ")"));
                          if (FunctionsV3::hasModuleAddon("pointsprogram"))
                            {
                            $pts_redeem_amt_orig = $pts_redeem_amt;
                            if ($receipt == true)
                              {
                              if ($calculation_method == 2)
                                {
                                $pts_redeem_amt = 0;
                                }
                              }
                              else
                              {
                              if ($calculation_method == 2)
                                {
                                $pts_redeem_amt = 0;
                                }
                              }

                            if ($pts_redeem_amt > 0)
                              {
                              $htm.= FunctionsV3::receiptRowTotal('Points Discount', "(" . PointsProgram::price($pts_redeem_amt) . ")");
                              }
                            }

                          $htm.= FunctionsV3::receiptRowTotal("Sub Total", displayPrice(baseCurrency() , prettyFormat($subtotal, $mid)));
                          }
                          else
                          {
                          if ($show_discount == true):
                            $htm.= FunctionsV3::receiptRowTotal(t("Discount") . " $merchant_discount_amount%", "(" . displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)) . ")");
                          endif;
                          /*POINTS PROGRAM*/
                          if (FunctionsV3::hasModuleAddon("pointsprogram"))
                            {
                            /*$pts_redeem_amt=0;
                            if (isset($_SESSION['pts_redeem_amt']) && $_SESSION['pts_redeem_amt']>0.01){
                            $pts_redeem_amt=$_SESSION['pts_redeem_amt'];
                            } else {
                            if ($receipt==TRUE){
                            if (isset($data['points_discount']) && $data['points_discount']>0.01){
                            $pts_redeem_amt=$data['points_discount'];
                            }
                            }
                            }*/
                            $pts_redeem_amt_orig = $pts_redeem_amt;
                            if ($receipt == true)
                              {

                              // if ($order_infos['calculation_method']==2){

                              if ($calculation_method == 2)
                                {
                                $pts_redeem_amt = 0;
                                }
                              }
                              else
                              {

                              // if(FunctionsV3::isReceiptCalculationMethodTwo()){

                              if ($calculation_method == 2)
                                {
                                $pts_redeem_amt = 0;
                                }
                              }

                            if ($pts_redeem_amt > 0)
                              {
                              $htm.= FunctionsV3::receiptRowTotal('Points Discount', "(" . PointsProgram::price($pts_redeem_amt) . ")");
                              }
                            }

                          $htm.= FunctionsV3::receiptRowTotal('Sub Total', displayPrice(baseCurrency() , prettyFormat($subtotal, $mid)) , '', 'cart_subtotal');
                          }

                        if (!empty($delivery_charges))
                          {
                          $htm.= FunctionsV3::receiptRowTotal('Delivery Fee', displayPrice(baseCurrency() , prettyFormat($delivery_charges, $mid)));
                          }

                        if ($free_delivery == true)
                          {
                          $htm.= FunctionsV3::receiptRowTotal("Delivery Fee", t("Free"));
                          }

                        if (!empty($merchant_packaging_charge))
                          {
                          if ($merchant_packaging_charge >= 0.001)
                            {
                            $htm.= FunctionsV3::receiptRowTotal("Packaging", displayPrice(baseCurrency() , prettyFormat($merchant_packaging_charge, $mid)));
                            }
                          }

                        if (!empty($tax))
                          {
                          if ($taxable_subtotal > 0.0001)
                            {
                            $htm.= FunctionsV3::receiptRowTotal(t("Tax") . " $tax_amt%", displayPrice(baseCurrency() , prettyFormat($taxable_subtotal, $mid)));
                            }
                          }

                        /*TIPS*/
                        if (isset($data['cart_tip_percentage']))
                          {
                          if (strlen($data['cart_tip_percentage']) >= 0.0001)
                            {
                            $data['tip_enabled'] = 2;
                            $data['tip_percent'] = $data['cart_tip_percentage'];
                            }
                          }

                        if (isset($data['tip_enabled']))
                          {
                          if ($data['tip_enabled'] == 2 && $data['tip_percent'] >= 0.0001)
                            {
                            $data['cart_tip_value'] = $subtotal * $data['tip_percent'];
                            $data['cart_tip_percentage'] = $data['tip_percent'] * 100;
                            $t_cart_tip_percentage = explode(".", $data['cart_tip_percentage']);
                            $tip_decimal_places = 0;
                            if (count($t_cart_tip_percentage) >= 2)
                              {
                              $tip_decimal_places = 2;
                              }

                            $htm.= FunctionsV3::receiptRowTotal(t("Tips") . " " . number_format($data['cart_tip_percentage'], $tip_decimal_places) . "%", displayPrice(baseCurrency() , prettyFormat($data['cart_tip_value'], $mid)));
                            $data['cart_tip_percentage'] = number_format($data['cart_tip_percentage'], $tip_decimal_places, '.', '');
                            $total+= $data['cart_tip_value'];
                            }
                          }

                        if (isset($data['card_fee']))
                          {
                          if ($data['card_fee'] >= 0.0001)
                            {
                            $htm.= FunctionsV3::receiptRowTotal("Card Fee", displayPrice(baseCurrency() , prettyFormat($data['card_fee'], $mid)));
                            $total+= $data['card_fee'];
                            }
                          }

                        /*VOUCHER*/
                        if ($has_voucher_orig)
                          {
                          $htm.= FunctionsV3::receiptRowTotal(t("Voucher") , "(" . FunctionsV3::prettyPrice($less_voucher_orig) . ")");
                          $total = unPrettyPrice($total) - unPrettyPrice($less_voucher_orig);
                          }

                        /*POINTS PROGRAM*/
                        if (FunctionsV3::hasModuleAddon("pointsprogram"))
                          {
                          if ($pts_redeem_amt_found)
                            {
                            $htm.= FunctionsV3::receiptRowTotal(t("Points Discount") , "(" . FunctionsV3::prettyPrice($pts_redeem_amt_orig) . ")");
                            $total = unPrettyPrice($total) - unPrettyPrice($pts_redeem_amt_orig);

                            // $pts_redeem_amt=$pts_redeem_amt_orig;

                            }
                          }

                        /*DISCOUNT*/
                        if ($has_discount)
                          {
                          $htm.= FunctionsV3::receiptRowTotal(t("Discount") . " $merchant_discount_amount%", "(" . displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)) . ")");
                          $total = unPrettyPrice($total) - unPrettyPrice($discounted_amount);
                          }

                        $htm.= "<div class=\"row cart_total_wrap bold\">";
                        $htm.= "<div class=\"col-md-6 col-xs-6  text-right\">" . t("Total") . "</div>";
                        $htm.= "<div class=\"col-md-6 col-xs-6  text-right cart_total\">" . displayPrice(baseCurrency() , prettyFormat($total, $mid)) . "</div>";
                        $htm.= "</div>";
                        /*POINTS PROGRAM*/
                        if (FunctionsV3::hasModuleAddon("pointsprogram"))
                          {
                          $htm.= PointsProgram::cartTotalEarnPoints($cart_item, $receipt, $subtotal, $mid);
                          }

                        if (!isset($pts_redeem_amt))
                          {
                          $pts_redeem_amt = 0;
                          }

                        $htm.= CHtml::hiddenField("subtotal_order", unPrettyPrice($subtotal + $less_voucher + $pts_redeem_amt));
                        $htm.= CHtml::hiddenField("subtotal_order2", unPrettyPrice($subtotal));
                        $htm.= CHtml::hiddenField("subtotal_extra_charge", unPrettyPrice($delivery_charges + $merchant_packaging_charge + $taxable_subtotal));
                        if (!isset($data['cart_tip_percentage']))
                          {
                          $data['cart_tip_percentage'] = '';
                          }

                        $tips_decimal_places = getOptionA('admin_decimal_place');
                        if (empty($tips_decimal_places))
                          {
                          $tips_decimal_places = 2;
                          }

                        // dump($data['cart_tip_percentage']);
                        // array value

                        if (!isset($data['cart_tip_percentage']))
                          {
                          $data['cart_tip_percentage'] = '';
                          }

                        $item_array_total = array(
                          'subtotal' => prettyFormat($subtotal),
                          'taxable_total' => prettyFormat($taxable_subtotal),
                          'delivery_charges' => prettyFormat($delivery_charges),
                          'total' => prettyFormat($total),
                          'tax' => $tax,
                          'tax_amt' => $tax_amt,
                          'curr' => baseCurrency() ,
                          'mid' => $mid,
                          'discounted_amount' => $discounted_amount,
                          'merchant_discount_amount' => $merchant_discount_amount,
                          'merchant_packaging_charge' => $merchant_packaging_charge,
                          'less_voucher' => $less_voucher,
                          'voucher_type' => $voucher_type,
                          /*'tips'=>isset($data['cart_tip_value'])?$data['cart_tip_value']:'',
                          'tips_percent'=>$data['cart_tip_percentage']>0.1?number_format($data['cart_tip_percentage'],0)."%":'',
                          'cart_tip_percentage'=>$data['cart_tip_percentage']>0.1?number_format($data['cart_tip_percentage']):'',*/
                          'tips' => $data['cart_tip_percentage'] > 0.1 ? number_format($data['cart_tip_value'], $tips_decimal_places) : '',
                          'tips_percent' => $data['cart_tip_percentage'] > 0.1 ? $data['cart_tip_percentage'] . "%" : '',
                          'cart_tip_percentage' => $data['cart_tip_percentage'] > 0.1 ? ($data['cart_tip_percentage']) : '',
                          'pts_redeem_amt' => isset($pts_redeem_amt) ? $pts_redeem_amt : '',
                          'voucher_value' => isset($_SESSION['voucher_code']['amount']) ? $_SESSION['voucher_code']['amount'] : '',
                          'voucher_types' => isset($_SESSION['voucher_code']['voucher_type']) ? $_SESSION['voucher_code']['voucher_type'] : '',
                          'calculation_method' => $calculation_method,
                          'pts_redeem_amt_orig' => $pts_redeem_amt_orig,
                          'less_voucher_orig' => $less_voucher_orig
                        );

                        // dump($item_array_total);

                        if ($receipt)
                          {
                          $item_array_total['voucher_value'] = isset($data['voucher_amount']) ? $data['voucher_amount'] : 0;
                          $item_array_total['voucher_types'] = isset($data['voucher_type']) ? $data['voucher_type'] : '';
                          }

                        if (isset($data['card_fee']))
                          {
                          if ($data['card_fee'] > 0)
                            {
                            $item_array_total['card_fee'] = $data['card_fee'];
                            }
                          }

                        // dump($data);

                        /*header('Content-Type: text/html; charset=utf-8');
                        echo $htm;*/
                        $this->code = 1;
                        $this->msg = "OK";
                        $this->details = array(
                          'item-count' => $x,
                          'html' => $htm,
                          'raw' => array(
                            'item' => $item_array,
                            'total' => $item_array_total
                          )
                        );
          }
        else $this->msg = Yii::t("default", "No Item added yet");
        }
      else $this->msg = Yii::t("default", "No Item added yet");
    }


                  public

                  function isClientExist($email_address = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{client}}
    WHERE
    email_address= " . FunctionsV3::q($email_address) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function clientAutoLogin($user = '', $pass = '', $md5_pass = '')
                    {
                    $DbExt = new DbExt;
                    if (!empty($md5_pass))
                      {
                      $stmt = "SELECT * FROM
        {{client}}
        WHERE
        email_address=" . Yii::app()->db->quoteValue($user) . "
        AND
        password="[REDACTED]"
        AND
        status IN ('active')
        LIMIT 0,1
        ";
                      }
                      else
                      {
                      $stmt = "SELECT * FROM
        {{client}}
        WHERE
        email_address=" . Yii::app()->db->quoteValue($user) . "
        AND
        password="[REDACTED]"
        AND
        status IN ('active')
        LIMIT 0,1
        ";
                      }

                    // dump($stmt);

                    if ($res = $DbExt->rst($stmt))
                      {

                      // dump($res);

                      unset($res[0]['password']);
                      $client_id = $res[0]['client_id'];
                      $update = array(
                        'last_login' => FunctionsV3::dateNow() ,
                        'ip_address' => $_SERVER['REMOTE_ADDR']
                      );
                      $DbExt->updateData("{{client}}", $update, 'client_id', $client_id);
                      $_SESSION['kr_client'] = $res[0];
                      return true;
                      }

                    return false;
                    }

                  public

                  function isClientLogin()
                    {
                    if (isset($_SESSION['kr_client']))
                      {
                      if (array_key_exists('client_id', $_SESSION['kr_client']))
                        {
                        if (is_numeric($_SESSION['kr_client']['client_id']))
                          {
                          return true;
                          }
                        }
                      }

                    return false;
                    }

                  public

                  function getClientId()
                    {
                    if (isset($_SESSION['kr_client']))
                      {
                      if (array_key_exists('client_id', $_SESSION['kr_client']))
                        {
                        if (is_numeric($_SESSION['kr_client']['client_id']))
                          {
                          return $_SESSION['kr_client']['client_id'];
                          }
                        }
                      }

                    return false;
                    }

                  public

                  function getClientName()
                    {
                    if (isset($_SESSION['kr_client']))
                      {
                      if (array_key_exists('client_id', $_SESSION['kr_client']))
                        {
                        if (is_numeric($_SESSION['kr_client']['client_id']))
                          {
                          return $_SESSION['kr_client']['first_name'];
                          }
                        }
                      }

                    return false;
                    }

                  public

                  function ccExpirationMonth()
                    {
                    $data = '';
                    for ($i = 1; $i <= 12; $i++)
                      {
                      $temp = $i;
                      if (strlen($i) == 1)
                        {
                        $temp = "0" . $i;
                        }

                      $data[$temp] = $temp;
                      }

                    return $data;
                    }

                  public

                  function ccExpirationYear()
                    {
                    $data = '';
                    $yr_now = date("Y");
                    for ($i = 0; $i <= 12; $i++)
                      {
                      $yr = $yr_now + $i;
                      $data[$yr] = $yr;
                      }

                    return $data;
                    }

                  public

                  function maskCardnumber($cardnumber = '')
                    {
                    if (!empty($cardnumber))
                      {
                      return substr($cardnumber, 0, 4) . "XXXXXXXX" . substr($cardnumber, -4, 4);
                      }

                    return '';
                    }

                  public

                  function getCreditCardInfo($cc_id)
                    {
                    $stmt = "
    SELECT * FROM
    {{client_cc}}
    WHERE
    cc_id= " . FunctionsV3::q($cc_id) . "
    LIMIT 0,1
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      return $rows[0];
                      }

                    return false;
                    }

                  public

                  function getOrder($order_id = '')
                    {
                    $stmt = "
    SELECT a.*,
    (
    select concat(first_name,' ',last_name) as full_name
    from
    {{client}}
    where
    client_id=a.client_id
    ) as full_name,
    
    (
    select email_address
    from
    {{client}}
    where
    client_id=a.client_id
    ) as email_address,
    
    (
    select restaurant_name  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id   
    ) as merchant_name,
    
    (
    select restaurant_slug  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id   
    ) as restaurant_slug,
    
    (
    select concat(street,' ',city,' ',state,' ',zipcode )
    from
    {{client}}
    where
    client_id=a.client_id
    ) as full_address,
    
    (
    select location_name
    from
    {{client}}
    where
    client_id=a.client_id
    ) as location_name,
    
    (
    select contact_phone
    from
    {{client}}
    where
    client_id=a.client_id
    ) as contact_phone,
    
    (
    select credit_card_number
    from
    {{client_cc}}
    where
    cc_id=a.cc_id 
    ) as credit_card_number   
    
     FROM
    {{order}} a
    WHERE
    order_id= " . FunctionsV3::q($order_id) . "
    LIMIT 0,1
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      return $rows[0];
                      }

                    return false;
                    }

                  public

                  function getOrder2($order_id = '')
                    {
                    if (isset($_GET['backend']))
                      {
                      $and = '';
                      }
                      else
                      {
                      $and = "AND client_id=" . FunctionsV3::q($this->getClientId()) . " ";
                      }

                    $stmt = "
    SELECT a.*,
    (
    select concat(first_name,' ',last_name) as full_name
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as full_name,
    
    (
    select email_address
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as email_address,
    
    (
    select restaurant_name  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id   
    limit 0,1
    ) as merchant_name,
        
    (
    select restaurant_slug  
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
    limit 0,1 
    ) as restaurant_slug,
    
    (
    select concat(street,' ',city,' ',state,' ',zipcode )
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as full_address,
    
    (
    select location_name
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as location_name,
    
    (
    select contact_phone
    from
    {{client}}
    where
    client_id=a.client_id
    limit 0,1
    ) as contact_phone,
    
    (
    select credit_card_number
    from
    {{client_cc}}
    where
    cc_id=a.cc_id 
    limit 0,1
    ) as credit_card_number,

    (
    select payment_reference
    from
    {{payment_order}}
    where
    order_id=a.order_id
    order by id desc
    limit 0,1
    ) as payment_reference,
    
    (
    select restaurant_phone   
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
    limit 0,1 
    ) as merchant_contact_phone ,
    
    (
    select abn    
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
    limit 0,1 
    ) as abn,
        
    (
    select concat(street,' ',area_name,' ',city,' ',state,' ',zipcode )
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as client_full_address,
    
    (
    select location_name
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as location_name1,
    
    (
    select contact_phone
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as contact_phone1,
    
    (
    select concat(street,' ',city,' ',state,' ',post_code )   
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id 
    limit 0,1 
    ) as merchant_address,
    
    (
    select concat(street,' ',area_name,' #',location_name,' ',city,', ',state,' ',zipcode )
    from
    {{order_delivery_address}}
    where
    order_id=a.order_id
    limit 0,1
    ) as client_delivery_address  
    
     FROM
    {{order}} a
    WHERE
    order_id= " . FunctionsV3::q($order_id) . "
    $and
    LIMIT 0,1
    ";

                    // dump($stmt);

                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      return $rows[0];
                      }

                    return false;
                    }

                  public

                  function getOrderInfo($order_id = '')
                    {
                    $stmt = "SELECT * FROM
    {{order}}
    WHERE
    order_id= " . FunctionsV3::q($order_id) . "
    LIMIT 0,1
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      return $rows[0];
                      }

                    return false;
                    }

                  public

                  function updateClient($data = '')
                    {
                    if ($this->isClientLogin())
                      {
                      $params = array(
                        'street' => isset($data['street']) ? $data['street'] : '',
                        'city' => isset($data['city']) ? $data['city'] : '',
                        'state' => isset($data['state']) ? $data['state'] : '',
                        'zipcode' => isset($data['zipcode']) ? $data['zipcode'] : '',
                        'country_code' => isset($data['country_code']) ? $data['country_code'] : '',
                        'location_name' => isset($data['location_name']) ? $data['location_name'] : '',
                        'contact_phone' => isset($data['contact_phone']) ? $data['contact_phone'] : ''
                      );
                      $DbExt = new DbExt;
                      if ($DbExt->updateData("{{client}}", $params, 'client_id', $this->getClientId()))
                        {
                        return true;
                        }
                      }

                    return false;
                    }

                  public

                  function getClientInfo($client_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{client}}
    WHERE
    client_id= " . FunctionsV3::q($client_id) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function formatOrderNumber($order_id = '')
                    {

                    // return str_pad($order_id,10,"0");

                    return $order_id;
                    }

                  public

                  function getCCbyCard($card_number = '', $client_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{client_cc}}
    WHERE
    client_id= " . FunctionsV3::q($client_id) . "
    AND
    credit_card_number= " . FunctionsV3::q($card_number) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function Curl($uri = "", $post = "")
                    {
                    $error_no = '';
                    $ch = curl_init($uri);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_HEADER, 0);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    $resutl = curl_exec($ch);
                    if ($error_no == 0)
                      {
                      return $resutl;
                      }
                      else return false;
                    curl_close($ch);
                    }

                  public

                  function getDistance($from = '', $to = '', $country_code = '', $debug = false)
                    {
                    $country_list = require "CountryCode.php";

                    // $country_code=yii::app()->functions->getOption('country_code');

                    $country_name = '';
                    if (array_key_exists((string)$country_code, (array)$country_list))
                      {
                      $country_name = $country_list[$country_code];
                      }

                    if (!preg_match("/$country_name/i", $from))
                      {
                      $from.= " " . $country_name;
                      }

                    if (!preg_match("/$country_name/i", $to))
                      {
                      $to.= " " . $country_name;
                      }

                    if ($debug)
                      {
                      dump($from);
                      dump($to);
                      }

                    $protocol = isset($_SERVER["https"]) ? 'https' : 'http';
                    if ($protocol == "http")
                      {
                      $url = "http://maps.googleapis.com/maps/api/distancematrix/json?origins=" . urlencode($from) . "&destinations=" . urlencode($to) . "&language=en-EN&sensor=false&units=imperial";
                      }
                      else
                      {
                      $url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=" . urlencode($from) . "&destinations=" . urlencode($to) . "&language=en-EN&sensor=false&units=imperial";
                      }

                    /*check if has provide api key*/
                    $key = Yii::app()->functions->getOptionAdmin('google_geo_api_key');
                    if (!empty($key))
                      {
                      $url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=" . urlencode($from) . "&destinations=" . urlencode($to) . "&language=en-EN&sensor=false&units=imperial&key=" . urlencode($key);
                      }

                    $data = @file_get_contents($url);
                    if (empty($data))
                      {
                      $data = $this->Curl($url);
                      }

                    $data = json_decode($data);
                    if ($debug)
                      {
                      dump($data);
                      }

                    if (is_object($data))
                      {
                      if ($data->status == "OK")
                        {
                        if ($data->rows[0]->elements[0]->status == "OK")
                          {
                          return $data;
                          }
                        }
                      }

                    return false;
                    }

                  public

                  function arraySortByColumn(&$array, $column, $dir = 'asc')
                    {
                    foreach($array as $a) $sortcol[$a[$column]][] = $a;
                    ksort($sortcol);
                    foreach($sortcol as $col)
                      {
                      foreach($col as $row) $newarr[] = $row;
                      }

                    if ($dir == 'desc') $array = array_reverse($newarr);
                      else $array = $newarr;
                    }

                  public

                  function getReviews($client_id = '', $merchant_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{review}}
    WHERE
    client_id= " . FunctionsV3::q($client_id) . "
    AND
    merchant_id= " . FunctionsV3::q($merchant_id) . "
    AND
    status ='publish'
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getReviewsList($merchant_id = '')
                    {

                    // select concat(first_name ,' ',last_name)

                    $DbExt = new DbExt;
                    $stmt = "SELECT a.*,
    (
    select first_name
    from 
    {{client}}
    where
    client_id=a.client_id
    ) as client_name
    FROM
    {{review}} a
    WHERE   
    merchant_id= " . FunctionsV3::q($merchant_id) . "
    AND
    status ='publish'
    ORDER BY id DESC
    LIMIT 0,20
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getReviewsById($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT a.*,
    (
    select restaurant_name 
    from
    {{merchant}}
    where
    merchant_id=a.merchant_id
    ) as merchant_name
    FROM
    {{review}} a
    WHERE
    id= " . FunctionsV3::q($id) . "   
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getReviewsById2($id = '', $merchant_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{review}}
    WHERE
    id= " . FunctionsV3::q($id) . "
    AND
    merchant_id= " . FunctionsV3::q($merchant_id) . " 
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function updateRatings($merchant_id = '', $ratings = '', $client_id = '')
                    {
                    $DbExt = new DbExt;
                    $params = array(
                      'merchant_id' => $merchant_id,
                      'ratings' => $ratings,
                      'client_id' => $client_id,
                      'date_created' => FunctionsV3::dateNow() ,
                      'ip_address' => $_SERVER['REMOTE_ADDR']
                    );
                    if (!$res = $this->isClientRatingExist($merchant_id, $client_id))
                      {
                      $DbExt->insertData("{{rating}}", $params);
                      return true;
                      }
                      else
                      {
                      $rating_id = $res['id'];
                      $update = array(
                        'ratings' => $ratings,
                        'date_created' => FunctionsV3::dateNow() ,
                        'ip_address' => $_SERVER['REMOTE_ADDR']
                      );
                      if ($DbExt->updateData("{{rating}}", $update, 'id', $rating_id))
                        {
                        return true;
                        }
                      }

                    return false;
                    }

                  public

                  function getPaypalConnection($merchant_id = '')
                    {
                    $paypal_mode = yii::app()->functions->getOption('paypal_mode', $merchant_id);
                    $paypal_con = array();
                    if ($paypal_mode == "sandbox")
                      {
                      $paypal_con['mode'] = "sandbox";
                      $paypal_con['sandbox']['paypal_nvp'] = 'https://api-3t.sandbox.paypal.com/nvp';
                      $paypal_con['sandbox']['paypal_web'] = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
                      $paypal_con['sandbox']['user'] = yii::app()->functions->getOption('sanbox_paypal_user', $merchant_id);
                      $paypal_con['sandbox']['psw'] = yii::app()->functions->getOption('sanbox_paypal_pass', $merchant_id);
                      $paypal_con['sandbox']['signature'] = yii::app()->functions->getOption('sanbox_paypal_signature', $merchant_id);
                      $paypal_con['sandbox']['version'] = '61.0';
                      $paypal_con['sandbox']['action'] = 'Sale';
                      }
                      else
                      {
                      $paypal_con['mode'] = "live";
                      $paypal_con['live']['paypal_nvp'] = 'https://api-3t.paypal.com/nvp';
                      $paypal_con['live']['paypal_web'] = 'https://www.paypal.com/cgi-bin/webscr';
                      $paypal_con['live']['user'] = yii::app()->functions->getOption('live_paypal_user', $merchant_id);
                      $paypal_con['live']['psw'] = yii::app()->functions->getOption('live_paypal_pass', $merchant_id);
                      $paypal_con['live']['signature'] = yii::app()->functions->getOption('live_paypal_signature', $merchant_id);
                      $paypal_con['live']['version'] = '61.0';
                      $paypal_con['live']['action'] = 'Sale';
                      }

                    return $paypal_con;
                    }

                  public

                  function getPaypalConnectionAdmin()
                    {
                    $paypal_mode = yii::app()->functions->getOptionAdmin('admin_paypal_mode');
                    $paypal_con = array();
                    if ($paypal_mode == "sandbox")
                      {
                      $paypal_con['mode'] = "sandbox";
                      $paypal_con['sandbox']['paypal_nvp'] = 'https://api-3t.sandbox.paypal.com/nvp';
                      $paypal_con['sandbox']['paypal_web'] = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
                      $paypal_con['sandbox']['user'] = yii::app()->functions->getOptionAdmin('admin_sanbox_paypal_user');
                      $paypal_con['sandbox']['psw'] = yii::app()->functions->getOptionAdmin('admin_sanbox_paypal_pass');
                      $paypal_con['sandbox']['signature'] = yii::app()->functions->getOptionAdmin('admin_sanbox_paypal_signature');
                      $paypal_con['sandbox']['version'] = '61.0';
                      $paypal_con['sandbox']['action'] = 'Sale';
                      }
                      else
                      {
                      $paypal_con['mode'] = "live";
                      $paypal_con['live']['paypal_nvp'] = 'https://api-3t.paypal.com/nvp';
                      $paypal_con['live']['paypal_web'] = 'https://www.paypal.com/cgi-bin/webscr';
                      $paypal_con['live']['user'] = yii::app()->functions->getOptionAdmin('admin_live_paypal_user');
                      $paypal_con['live']['psw'] = yii::app()->functions->getOptionAdmin('admin_live_paypal_pass');
                      $paypal_con['live']['signature'] = yii::app()->functions->getOptionAdmin('admin_live_paypal_signature');
                      $paypal_con['live']['version'] = '61.0';
                      $paypal_con['live']['action'] = 'Sale';
                      }

                    return $paypal_con;
                    }

                  public

                  function paypalSavedToken($params = '')
                    {
                    $command = Yii::app()->db->createCommand();
                    if ($command->insert('{{paypal_checkout}}', $params))
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function getOrderByPayPalToken($token = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "
      SELECT a.*,
      (
      select merchant_id
      from
      {{order}}
      where
      order_id=a.order_id
      ) as merchant_id
      FROM
      {{paypal_checkout}} a
      WHERE
      token='$token'
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getPaypalOrderPayment($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "
      SELECT * FROM
      {{paypal_payment}}
      WHERE
      order_id= " . FunctionsV3::q($order_id) . "
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function prettyDate($date = '', $full = false)
                    {
                    if ($date == "0000-00-00")
                      {
                      return;
                      }

                    if ($date == "0000-00-00 00:00:00")
                      {
                      return;
                      }

                    if (!empty($date))
                      {
                      if ($full == true)
                        {
                        return date('M d,Y G:i:s', strtotime($date));
                        }
                        else return date('M d,Y', strtotime($date));
                      }

                    return false;
                    }

                  public

                  function clientHistyOrder($client_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "
      SELECT a.*,
      (
      select restaurant_name
      from
      {{merchant}}
      where
      merchant_id=a.merchant_id
      ) as merchant_name
       FROM
      {{order}} a
      WHERE 
      client_id= " . FunctionsV3::q($client_id) . "
      AND status NOT IN ('" . initialStatus() . "')
      ORDER BY order_id DESC
      LIMIT 0,10
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function clientHistyOrderDetails($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "
      SELECT * FROM
      {{order_details}}
      WHERE
      order_id=" . FunctionsV3::q($order_id) . "
      ORDER BY id ASC     
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function orderStatusList($aslist = true)
                    {
                    $mid = $this->getMerchantID();
                    $list = '';
                    if ($aslist)
                      {
                      $list[] = Yii::t("default", "Please select");
                      }

                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM 
        {{order_status}} 
        WHERE
        merchant_id IN ('0','$mid')
        ORDER BY stats_id";
                    if ($res = $db_ext->rst($stmt))
                      {
                      foreach($res as $val)
                        {

                        // $list[$val['stats_id']]=ucwords($val['description']);

                        $list[$val['description']] = t($val['description']);
                        }

                      return $list;
                      }

                    return false;
                    }

                  public

                  function getOrderStatus($stats_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM 
        {{order_status}} 
        WHERE
               stats_id= " . FunctionsV3::q($stats_id) . " ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function verifyOrderIdByOwner($order_id = '', $merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{order}}
      WHERE
      order_id=" . FunctionsV3::q($order_id) . "
      AND
      merchant_id= " . FunctionsV3::q($merchant_id) . "
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function formatAsChart($data = '')
                    {
                    $chart_data = '';
                    if (is_array($data) && count($data) >= 1)
                      {
                      foreach($data as $key => $val)
                        {
                        $key = addslashes($key);
                        $chart_data.= "[\"$key\",$val],";
                        }

                      $chart_data = substr($chart_data, 0, -1);
                      return "[[$chart_data]]";
                      }

                    return "[[0]]";
                    }

                  public

                  function newOrderList($viewed = '')
                    {
                    $merchant_id = Yii::app()->functions->getMerchantID();
                    $and = '';
                    /*if (is_numeric($viewed)){
                    $and.=" AND viewed='0'";
                    }*/
                    $db_ext = new DbExt;
                    $stmt = "
            SELECT * FROM
            {{order}}
            WHERE                       
            date_created like '" . date('Y-m-d') . "%'
            AND
            merchant_id = " . FunctionsV3::q($merchant_id) . "
            AND
            viewed='1'
            AND status NOT IN ('" . initialStatus() . "')
            ORDER BY date_created DESC
      ";

                    // dump($stmt);

                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getPackagesById($package_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{packages}}
      WHERE
      package_id= " . FunctionsV3::q($package_id) . "
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function standardPrettyFormat($price = '')
                    {
                    $decimal = Yii::app()->functions->getOptionAdmin('admin_decimal_place');
                    $decimal_separators = Yii::app()->functions->getOptionAdmin('admin_use_separators');
                    $thou_separator = '';
                    if (!empty($price))
                      {
                      if ($decimal == "")
                        {
                        $decimal = 2;
                        }

                      if ($decimal_separators == "yes")
                        {
                        $thou_separator = ",";
                        }

                      return number_format((float)$price, $decimal, ".", $thou_separator);
                      }

                    if ($decimal == "")
                      {
                      $decimal = 2;
                      }

                    return number_format(0, $decimal, ".", $thou_separator);
                    }

                  public

                  function normalPrettyPrice($price = '')
                    {
                    if (is_numeric($price))
                      {
                      return number_format($price, 2, '.', '');
                      }

                    return false;
                    }

                  public

                  function normalPrettyPrice2($price = '')
                    {
                    if (is_numeric($price))
                      {
                      return number_format($price, 0, '.', '');
                      }

                    return false;
                    }

                  public

                  function limitDescription($text = '', $limit = 300)
                    {
                    if (!empty($text))
                      {
                      return substr($text, 0, $limit) . "...";
                      }

                    return false;
                    }

                  public

                  function getPackagesList($price = false)
                    {
                    $and = '';
                    if ($price)
                      {
                      $and = " AND price >0 ";
                      }

                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{packages}}    
    WHERE
    status='publish'
    $and
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['package_id']] = ucwords($val['title']);
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  public

                  function randomColor()
                    {
                    $color[1] = '#55A2E8';
                    $color[2] = '#42C9BA';
                    $color[3] = '#E57567';
                    $color[4] = '#FEB034';
                    $color[5] = '#00D9A3';
                    $rnd_number = rand(1, 5);
                    return $color[$rnd_number];
                    }

                  public

                  function adminCurrencyCode()
                    {
                    $curr_code = $this->getOptionAdmin("admin_currency_set");
                    if (empty($curr_code))
                      {
                      return "USD";
                      }

                    return $curr_code;
                    }

                  public

                  function adminCurrencySymbol()
                    {
                    $curr_code = $this->getOptionAdmin("admin_currency_set");
                    if (empty($curr_code))
                      {
                      $curr_code = "USD";
                      }

                    $db_ext = new DbExt;
                    $stmt = "SELECT  * FROM
      {{currency}}
      WHERE
      currency_code= " . FunctionsV3::q($curr_code) . "
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0]['currency_symbol'];
                      }

                    return "$";
                    }

                  public

                  function adminSetCounryCode()
                    {
                    $country_code = $this->getOptionAdmin("admin_country_set");
                    if (empty($country_code))
                      {
                      return "PH";
                      }

                    return $country_code;
                    }

                  public

                  function generateRandomKey($range = 10)
                    {
                    $chars = "0123456789";
                    srand((double)microtime() * 1000000);
                    $i = 0;
                    $pass = '';
                    while ($i <= $range)
                      {
                      $num = rand() % $range;
                      $tmp = substr($chars, $num, 1);
                      $pass = $pass . $tmp;
                      $i++;
                      }

                    return $pass;
                    }

                  public

                  function validateUsername($username = '', $merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    if (is_numeric($merchant_id))
                      {
                      $stmt = "SELECT * FROM
        {{merchant}}
        WHERE 
          username=" . FunctionsV3::q($username) . "
        AND
        merchant_id <>'$merchant_id'  
        LIMIT 0,1
        ";
                      }
                      else
                      {
                      $stmt = "SELECT * FROM
        {{merchant}}
        WHERE 
          username=" . FunctionsV3::q($username) . "
        LIMIT 0,1
        ";
                      }

                    // dump($stmt);

                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function insertMerchantCC($params = '')
                    {
                    $db_ext = new DbExt;
                    if ($db_ext->insertData("{{merchant_cc}}", $params))
                      {
                      return Yii::app()->db->getLastInsertID();
                      }

                    return false;
                    }

                  public

                  function getMerchantPaymentByID($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{package_trans}}
      WHERE
      id= " . FunctionsV3::q($id) . "
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getMerchantPaymentTransaction($merchant_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT a.*,
      (
      select title
      from
      {{packages}}
      where
      package_id=a.package_id
      ) as package_name
      FROM
      {{package_trans}} a
      WHERE
      merchant_id= " . FunctionsV3::q($merchant_id) . "   
      ORDER BY id DESC  
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function merchantList($as_list = true, $with_select = false)
                    {
                    $data = '';
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM  {{merchant}}  WHERE status in ('active')  ORDER BY restaurant_name ASC";
                    if ($with_select)
                      {
                      $data[] = t("Please select");
                      }

                    if ($res = $DbExt->rst($stmt))
                      {
                      if ($as_list == true)
                        {
                        foreach($res as $val)
                          {
                          $data[$val['merchant_id']] = ucwords(stripslashes($val['restaurant_name']));
                          }

                        return $data;
                        }
                        else return $res;
                      }

                    return false;
                    }

                  public

                  function ExpirationType()
                    {
                    return array(
                      'days' => t("Days") ,
                      'year' => t("Year")
                    );
                    }

                  public

                  function ListlimitedPost()
                    {
                    return array(
                      2 => t("Unlimited") ,
                      1 => t("Limited")
                    );
                    }

                  public

                  function validateMerchantCanPost($merchant_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT a.merchant_id,
      a.package_id,
      a.is_commission,
      b.unlimited_post,
      b.post_limit,
      (
      select count(*)
      from
      {{item}}
      where
      merchant_id=a.merchant_id
      ) as total_post
      FROM
      {{merchant}} a
      left join {{packages}} b
        On
        a.package_id=b.package_id
      WHERE
      merchant_id= " . FunctionsV3::q($merchant_id) . "
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $data = $res[0];
                      if ($data['is_commission'] == 2)
                        {
                        return true;
                        }

                      if ($data['unlimited_post'] == 1)
                        {
                        if ($data['total_post'] >= $data['post_limit'])
                          {
                          return false;
                          }
                        }
                      }

                    return true;
                    }

                  public

                  function sendEmail($to = '', $from = '', $subject = '', $body = '', $record_id = '')
                    {
                    $from1 = Yii::app()->functions->getOptionAdmin('global_admin_sender_email');
                    if (!empty($from1))
                      {
                      $from = $from1;
                      }

                    $email_dsiabled_auto_break = getOptionA('email_dsiabled_auto_break');
                    if ($email_dsiabled_auto_break != 1)
                      {
                      $body = nl2br($body);
                      }

                    $send_status = false;
                    $send_msg = '';
                    $email_provider = Yii::app()->functions->getOptionAdmin('email_provider');

                    // dump($email_provider);

                    switch ($email_provider)
                      {
                    case "smtp":
                      $smtp_host = Yii::app()->functions->getOptionAdmin('smtp_host');
                      $smtp_port = Yii::app()->functions->getOptionAdmin('smtp_port');
                      $smtp_username = Yii::app()->functions->getOptionAdmin('smtp_username');
                      $smtp_password = Yii::app()->functions->getOptionAdmin('smtp_password');
                      $smtp_secure = Yii::app()->functions->getOptionAdmin('smtp_secure');
                      $mail = Yii::app()->Smtpmail;
                      Yii::app()->Smtpmail->Host = $smtp_host;
                      Yii::app()->Smtpmail->Username = $smtp_username;
                      Yii::app()->Smtpmail->Password = $smtp_password;
                      Yii::app()->Smtpmail->Port = $smtp_port;
                      Yii::app()->Smtpmail->SMTPSecure = $smtp_secure;

                      // Yii::app()->Smtpmail->CharSet="utf-8";

                      $mail->SetFrom($from, '');
                      $mail->Subject = $subject;
                      $mail->MsgHTML($body);
                      $mail->AddAddress($to, "");
                      if (!$mail->Send())
                        {
                        $mail->ClearAddresses();
                        $send_msg = t("error occurred") . " " . $mail->ErrorInfo;
                        }
                        else
                        {
                        $mail->ClearAddresses();
                        $send_status = true;
                        $send_msg = "sent";
                        }

                      break;

                    case "mandrill":
                      $api_key = Yii::app()->functions->getOptionAdmin('mandrill_api_key');
                      try
                        {
                        require_once 'mandrillapp/Mandrill.php';

                        $mandrill = new Mandrill($api_key);
                        $message = array(
                          'html' => $body,
                          'text' => '',
                          'subject' => $subject,
                          'from_email' => $from,

                          // 'from_name' => 'Example Name',

                          'to' => array(
                            array(
                              'email' => $to,

                              // 'name' => 'Recipient Name',

                              'type' => 'to'
                            )
                          )
                        );
                        $async = false;
                        $ip_pool = '';
                        $send_at = '';
                        $result = $mandrill->messages->send($message, $async, $ip_pool, $send_at);
                        if (is_array($result) && count($result) >= 1)
                          {
                          if ($result[0]['status'] == "sent")
                            {
                            $send_status = true;
                            $send_msg = "sent";
                            }
                          }
                        }

                      catch(Mandrill_Error $e)
                        {
                        $send_msg = t("error occurred") . " " . $e->getMessage();
                        }

                      break;

                    case "sendgrid":
                      require_once ('sendgrid/sendgrid-php.php');

                      $request_body = (object)array(
                        'personalizations' => array(
                          (object)array(
                            'to' => array(
                              (object)array(
                                'email' => $to
                              )
                            ) ,
                            'subject' => $subject
                          )
                        ) ,
                        'from' => (object)array(
                          'email' => $from
                        ) ,
                        'content' => array(
                          (object)array(
                            'type' => "text/html",
                            'value' => $body
                          )
                        )
                      );
                      $apiKey = trim(getOptionA('sendgrid_api_key'));
                      $sg = new SendGrid($apiKey);
                      $response = $sg->client->mail()->send()->post($request_body);
                      $respcode = $response->statusCode();
                      if ($respcode == 202)
                        {
                        $send_status = true;
                        $send_msg = "sent";
                        }
                        else
                        {
                        $sendgrid_body = json_decode($response->body() , true);
                        if (is_array($sendgrid_body) && count($sendgrid_body) >= 1)
                          {
                          $send_msg = $sendgrid_body['errors'][0]['message'];
                          }
                          else $send_msg = t("error occurred");
                        }

                      break;

                    case "mailjet":
                      require_once 'mailjet/Mailjet.php';

                      $apikey = trim(getOptionA('mailjet_api_key'));
                      $secret_key = trim(getOptionA('mailjet_secret_key'));
                      $mj = new Mailjet($apikey, $secret_key);
                      $params = array(
                        "method" => "POST",
                        "from" => $from,
                        "to" => $to,
                        "subject" => $subject,
                        "html" => $body
                      );
                      $mj_resp = $mj->sendEmail($params);
                      if ($mj->_response_code == 200)
                        {
                        $send_status = true;
                        $send_msg = "sent";
                        }
                        else $send_msg = t("error occurred") . " " . $mj->_response_code;
                      break;

                    case "elasticemail":
                      $api_elastic = 'https://api.elasticemail.com/v2/email/send';
                      $elastic_params = array(
                        'from' => $from,

                        // 'fromName' => '',

                        'apikey' => trim(getOptionA('elastic_email_apikey')) ,
                        'subject' => $subject,
                        'to' => $to,
                        'bodyHtml' => $body,

                        // 'bodyText' => 'Text Body',

                        'isTransactional' => false
                      );
                      $options = array(
                        'http' => array(
                          'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                          'method' => 'POST',
                          'content' => http_build_query($elastic_params)
                        )
                      );
                      $context = stream_context_create($options);
                      $elastic_resp = file_get_contents($api_elastic, false, $context);
                      if ($elastic_resp === false)
                        {
                        $send_msg = t("error occurred");
                        }
                        else
                        {
                        $elastic_results = json_decode($elastic_resp, true);
                        if (is_array($elastic_results) && count($elastic_results) >= 1)
                          {
                          if ($elastic_results['success'] == 1)
                            {
                            $send_status = true;
                            $send_msg = "sent";
                            }
                            else $send_msg = $elastic_results['error'];
                          }
                          else $send_msg = t("error occurred");
                        }

                      break;

                    default:
                      $headers = "From: $from\r\n";
                      $headers.= "Content-type: text/html; charset=UTF-8\r\n";
                      $message = <<<EOF
$body
EOF;
                      $headers = "From: $from\r\n";
                      $headers.= "Content-type: text/html; charset=UTF-8\r\n";
                      if (!empty($to))
                        {

                        // if (@mail($to, '=?utf-8?B?'.base64_encode($subject).'?=', $message, $headers)){

                        if (@mail($to, $subject, $message, $headers))
                          {
                          $send_status = true;
                          $send_msg = "sent";
                          }
                          else $send_msg = t("error occurred");
                        }
                        else $send_msg = t("to is missing");
                      break;
                      }

                    $params_logs = array(
                      'email_address' => $to,
                      'sender' => $from,
                      'subject' => $subject,
                      'content' => $body,
                      'status' => $send_msg,
                      'date_created' => FunctionsV3::dateNow() ,
                      'ip_address' => $_SERVER['REMOTE_ADDR'],
                      'module_type' => "core",
                      'email_provider' => $email_provider
                    );
                    $DbExt = new DbExt;
                    if ($record_id > 0)
                      {
                      $params_logs = array(
                        'status' => $send_msg,
                        'email_provider' => $email_provider,
                        'ip_address' => $_SERVER['REMOTE_ADDR']
                      );
                      $DbExt->updateData("{{email_logs}}", $params_logs, 'id', $record_id);
                      }
                      else $DbExt->insertData("{{email_logs}}", $params_logs);
                    unset($DbExt);
                    return $send_status;
                    }

                  public

                  function adminCountry()
                    {
                    $admin_country_set = Yii::app()->functions->getOptionAdmin('admin_country_set');
                    $country_list = require Yii::getPathOfAlias('webroot') . "/protected/components/CountryCode.php";

                    $country = '';
                    if (array_key_exists($admin_country_set, (array)$country_list))
                      {
                      $country = $country_list[$admin_country_set];
                      }
                      else $country = $admin_country_set;
                    return $country;
                    }

                  public

                  function accountExistSocial($email = '', $social = 'fb')
                    {
                    /*$stmt="
                    SELECT * FROM
                    {{client}}

                    WHERE
                    email_address='".addslashes($email)."'
                    AND
                    social_strategy ='".addslashes($social)."'
                    LIMIT 0,1
                    ";*/
                    $stmt = "
    SELECT * FROM
    {{client}}
    WHERE
    email_address=" . FunctionsV3::q($email) . "    
    LIMIT 0,1
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      return $rows;
                      }
                      else return false;
                    }

                  public

                  function paypalSetCancelOrder($token = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "UPDATE
      {{order}}
      SET 
      status='cancelled'
      WHERE
      order_id=(select order_id from {{paypal_checkout}} where token='$token' )
      ";
                    $DbExt->qry($stmt);
                    }

                  public

                  function getLostPassToken($token = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{client}}
      WHERE
      lost_password_token= "[REDACTED]"
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getAdminUserInfo($admin_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{admin_user}}
      WHERE
      admin_id= " . FunctionsV3::q($admin_id) . "
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getCustomPage($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{custom_page}}
      WHERE
       id= " . FunctionsV3::q($id) . "
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getCustomPageBySlug($slug = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{custom_page}}
      WHERE
      slug_name= " . FunctionsV3::q($slug) . "
      LIMIT 0,1
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getCustomPageList()
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{custom_page}}     
      WHERE
      status IN ('publish')
      ORDER BY sequence ASC
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function customPageCreateSlug($page_name = '')
                    {
                    /*$slug_name=str_replace(" ","-",$page_name);
                    $slug_name=strtolower($slug_name);*/
                    $slug_name = $this->seo_friendly_url($page_name);
                    $DbExt = new DbExt;
                    $stmt = "SELECT count(*) as total
      FROM
      {{custom_page}}
      WHERE
      slug_name= " . FunctionsV3::q($slug_name) . "
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      if ($res[0]['total'] >= 1)
                        {
                        return $slug_name . $res[0]['total'];
                        }
                        else return $slug_name;
                      }
                      else return $slug_name;
                    }

                  public

                  function customPagePosition($position = 'top')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{custom_page}}     
      WHERE
      status IN ('publish')
      AND
      assign_to= " . FunctionsV3::q($position) . "
      ORDER BY sequence ASC
      ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function generateCode($length = 8)
                    {
                    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
                    $ret = '';
                    for ($i = 0; $i < $length; ++$i)
                      {
                      $random = str_shuffle($chars);
                      $ret.= $random[0];
                      }

                    return $ret;
                    }

                  public

                  function mobileMenu()
                    {
                    $menu_html = '';
                    $arg1 = $this->topLeftMenu();
                    if (isset($arg1['items']))
                      {
                      if (is_array($arg1['items']) && count($arg1['items']) >= 1)
                        {
                        foreach($arg1['items'] as $val)
                          {
                          if (is_array($val['url']) && count($val['url']) >= 1)
                            {
                            $url = Yii::app()->request->baseUrl . $val['url'][0];
                            }
                            else $url = Yii::app()->request->baseUrl . $val['url'];
                          $menu_html.= "<li><a href=\"$url\">" . $val['label'] . "</a></li>";
                          }
                        }
                      }

                    if (Yii::app()->functions->isClientLogin())
                      {
                      $menu_html.= "<li class=\"uk-parent\">";
                      $menu_html.= "<a href=\"#\"><i class=\"uk-icon-user\"></i> " . ucwords(Yii::app()->functions->getClientName()) . "</a>";
                      $menu_html.= "<ul class=\"uk-nav-sub\">";
                      $menu_html.= "<li><a href=\"" . Yii::app()->request->baseUrl . "/store/Profile\"\"><i class=\"uk-icon-user\"></i> " . Yii::t("default", "Profile") . "</a></li>";
                      $menu_html.= "<li><a href=\"" . Yii::app()->request->baseUrl . "/store/orderHistory\"\"><i class=\"fa fa-file-text-o\"></i> " . Yii::t("default", "Order History") . "</a></li>";
                      if (Yii::app()->functions->getOptionAdmin('disabled_cc_management') == ""):
                        $menu_html.= "<li><a href=\"" . Yii::app()->request->baseUrl . "/store/Cards\"\"><i class=\"uk-icon-gear\"></i> " . Yii::t("default", "Credit Cards") . "</a></li>";
                      endif;
                      /*POINTS PROGRAM*/

                      // $menu_html.=PointsProgram::frontMenu(false);

                      $menu_html.= "<li><a href=\"" . Yii::app()->request->baseUrl . "/store/logout\"\"><i class=\"uk-icon-sign-out\"></i> " . Yii::t("default", "Logout") . "</a></li>";
                      $menu_html.= "</ul>";
                      $menu_html.= "</li>";
                      }

                    $arg1 = $this->topMenu();
                    if (isset($arg1['items']))
                      {
                      if (is_array($arg1['items']) && count($arg1['items']) >= 1)
                        {
                        foreach($arg1['items'] as $val)
                          {
                          $class = '';
                          if (is_array($val['url']) && count($val['url']) >= 1)
                            {
                            $url = Yii::app()->request->baseUrl . $val['url'][0];
                            }
                            else
                            {
                            $class = isset($val['itemOptions']['class']) ? $val['itemOptions']['class'] : '';
                            $url = $val['url'];
                            }

                          if (isset($val['visible']))
                            {
                            if ($val['visible'])
                              {
                              $menu_html.= "<li class=\"$class\"><a href=\"$url\">" . $val['label'] . "</a></li>";
                              }
                            }
                            else
                            {
                            $menu_html.= "<li class=\"$class\"><a href=\"$url\">" . $val['label'] . "</a></li>";
                            }
                          }
                        }
                      }

                    $arg1 = $this->bottomMenu();
                    if (isset($arg1['items']))
                      {
                      if (is_array($arg1['items']) && count($arg1['items']) >= 1)
                        {
                        foreach($arg1['items'] as $val)
                          {
                          if (is_array($val['url']) && count($val['url']) >= 1)
                            {
                            $url = Yii::app()->request->baseUrl . $val['url'][0];
                            }
                            else $url = Yii::app()->request->baseUrl . $val['url'];
                          $menu_html.= "<li><a href=\"$url\">" . $val['label'] . "</a></li>";
                          }
                        }
                      }

                    return $menu_html;
                    }

                  public

                  function isTableExist($table_name = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SHOW TABLE STATUS LIKE '{{{$table_name}}}'";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function checkTableStructure($table_name = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = " SHOW COLUMNS FROM {{{$table_name}}}";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getSourceTranslation($lang_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{languages}}
      WHERE
      lang_id='" . addslashes($lang_id) . "'
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      $translated_text = !empty($res[0]['source_text']) ? (array)json_decode($res[0]['source_text']) : array();
                      return $translated_text;
                      }

                    return false;
                    }

                  public

                  function getSourceTranslationFile($lang_id = '')
                    {
                    $db_ext = new DbExt;
                    $path_to_upload = Yii::getPathOfAlias('webroot') . "/upload";
                    $stmt = "SELECT * FROM
      {{languages}}
      WHERE
      lang_id='" . addslashes($lang_id) . "'
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      $filename = $res[0]['source_text'];
                      if (file_exists($path_to_upload . "/$filename"))
                        {
                        require_once $path_to_upload . "/$filename";

                        return $lang;
                        }
                      }

                    return false;
                    }

                  public

                  function languageInfo($lang_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM {{languages}} 
        WHERE lang_id='" . addslashes($lang_id) . "' 
        LIMIT 0,1
        ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function availableLanguage($as_list = true)
                    {
                    if ($as_list)
                      {
                      $lang_list['-9999'] = Yii::t("default", "Default english");

                      // $lang_list='';

                      }

                    $db_ext = new DbExt;
                    $stmt = "SELECT lang_id,country_code,language_code
       FROM {{languages}} 
       WHERE
       status in ('publish','published')
       ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $lang_list[$val['lang_id']] = $val['country_code'] . " " . $val['language_code'];
                        }
                      }

                    return $lang_list;
                    }

                  public

                  function getFlagByCode($country_code = '')
                    {
                    $country_code_ups = $country_code;
                    $country_code_list = require 'CountryCode.php';

                    $country_code = strtolower($country_code);
                    $path_flag = Yii::getPathOfAlias('webroot') . "/assets/images";
                    $base_url = Yii::app()->request->baseUrl . "/assets/images";
                    if (!empty($country_code))
                      {
                      $file = $country_code . ".png";
                      if (array_key_exists($country_code_ups, (array)$country_code_list))
                        {
                        $alt = $country_code_list[$country_code_ups];
                        }
                        else $alt = $country_code_ups;
                      if (file_exists($path_flag . "/flags/$file"))
                        {
                        return "<img class=\"flags\" src=\"$base_url/flags/$file\" alt=\"$alt\" title=\"$alt\" />";
                        }
                        else return "<img class=\"flags\" src=\"$base_url/flags/us.png\" alt=\"$alt\" title=\"$alt\" />";
                      }

                    return false;
                    }

                  public

                  function getAssignLanguage()
                    {
                    $lang = '';
                    $db_ext = new DbExt;
                    $stmt = "SELECT lang_id,country_code,language_code
       FROM {{languages}} 
       WHERE
       status in ('publish','published')
       AND
       is_assign='1'
       ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $lang[$val['lang_id']] = $val['country_code'];
                        }

                      return $lang;
                      }

                    return false;
                    }

                  public

                  function inArray($val = '', $source = '')
                    {
                    if (is_array($source) && count($source) >= 1)
                      {
                      if (array_key_exists($val, $source))
                        {
                        return $source[$val];
                        }
                      }

                    return '';
                    }

                  public

                  function getAdminLanguage()
                    {
                    $id = $this->getAdminId();
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{admin_user}}
      WHERE
      admin_id='$id'
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0]['user_lang'];
                      }

                    return false;
                    }

                  public

                  function getMerchantLanguage()
                    {
                    $id = $this->getMerchantID();
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{merchant}}
      WHERE
       merchant_id= " . FunctionsV3::q($id) . "
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0]['user_lang'];
                      }

                    return false;
                    }

                  public

                  function getLanguageList()
                    {
                    $set_lang_id = Yii::app()->functions->getOptionAdmin('set_lang_id');
                    if (!empty($set_lang_id))
                      {
                      $set_lang_id = json_decode($set_lang_id);
                      }

                    $and = "";
                    $lang_ids = '';
                    if (is_array($set_lang_id) && count($set_lang_id) >= 1)
                      {
                      foreach($set_lang_id as $lang_id)
                        {
                        if (is_numeric($lang_id))
                          {
                          $lang_ids.= "'$lang_id',";
                          }
                        }

                      $lang_ids = substr($lang_ids, 0, -1);
                      }
                      else $lang_ids = "''";
                    if (!empty($lang_ids))
                      {
                      $and = " AND lang_id IN ($lang_ids) ";
                      }

                    $db_ext = new DbExt;
                    $stmt = "SELECT lang_id,country_code,language_code
       FROM {{languages}} 
       WHERE
       status in ('publish','published')
       $and
       ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getCustomPages()
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{custom_page}}
      WHERE
      status='publish'
       ";
                    $list = '';
                    if ($res = $db_ext->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $list[] = $val['page_name'];
                        }

                      return $list;
                      }

                    return false;
                    }

                  public

                  function deliveryChargesType()
                    {
                    return array(
                      "" => Yii::t("default", "Flatt") ,
                      "1" => Yii::t("defaul", "Percentage")
                    );
                    }

                  public

                  function setSEO($title = '', $meta = '', $keywords = '')
                    {
                    if (!empty($title))
                      {
                      Yii::app()->clientScript->registerMetaTag($title, 'title');

                      // Yii::app()->clientScript->registerMetaTag($title, 'og:title');

                      }

                    if ($meta)
                      {
                      Yii::app()->clientScript->registerMetaTag($meta, 'description');
                      Yii::app()->clientScript->registerMetaTag($meta, 'og:description');
                      }

                    if ($keywords)
                      {
                      Yii::app()->clientScript->registerMetaTag($keywords, 'keywords');
                      }
                    }

                  public

                  function smarty($search = '', $value = '', $subject = '')
                    {
                    return str_replace("{" . $search . "}", $value, $subject);
                    }

                  public

                  function paymentCode($type = '', $is_reverse = false)
                    {
                    $code = array(
                      'paypal' => "pyp",
                      'creditcard' => "ocr",
                      'stripe' => "stp",
                      'mercadopago' => "mcd",
                      "payline" => "pyl",
                      'sisow' => "ide",
                      'payumoney' => "payu",
                      'paysera' => 'pys',
                      'bankdeposit' => 'obd',
                      'payondeliver' => "pyr",
                      'barclay' => "bcy",
                      "epaybg" => "epy",
                      "authorize" => "atz"
                    );
                    if ($is_reverse)
                      {
                      $code = array_flip($code);
                      }

                    if (array_key_exists($type, $code))
                      {
                      return $code[$type];
                      }

                    return '';
                    }

                  public

                  function getSMSPackagesById($package_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{sms_package}}
      WHERE
      sms_package_id= " . FunctionsV3::q($package_id) . "
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function updateAdminLanguage($user_id = '', $lang_id = '')
                    {
                    $db_ext = new DbExt;
                    $params = array(
                      'user_lang' => $lang_id,
                      'date_modified' => FunctionsV3::dateNow()
                    );
                    $db_ext->updateData("{{admin_user}}", $params, 'admin_id', $user_id);
                    }

                  public

                  function updateMerchantLanguage($user_id = '', $lang_id = '')
                    {
                    $db_ext = new DbExt;
                    $params = array(
                      'user_lang' => $lang_id,
                      'date_modified' => FunctionsV3::dateNow()
                    );
                    $db_ext->updateData("{{merchant}}", $params, 'merchant_id', $user_id);
                    }

                  public

                  function hasSMSCredits()
                    {
                    $stats = Yii::app()->functions->getOptionAdmin('mechant_sms_purchase_disabled');
                    if ($stats == "yes")
                      {
                      return true;
                      }

                    $merchant_id = Yii::app()->functions->getMerchantID();
                    $db_ext = new DbExt;
                    $stmt = "
      SELECT * FROM
      {{sms_package_trans}}
      WHERE
      merchant_id= " . FunctionsV3::q($merchant_id) . "
      AND
      status in ('paid')
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getSMSPackage()
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{sms_package}}
      WHERE
      status in ('publish')
      ORDER BY 
      sequence ASC
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function adminPaymentList()
                    {
                    $enabled_stripe = Yii::app()->functions->getOptionAdmin('admin_stripe_enabled');
                    $admin_enabled_paypal = Yii::app()->functions->getOptionAdmin('admin_enabled_paypal');
                    $admin_enabled_card = Yii::app()->functions->getOptionAdmin('admin_enabled_card');
                    $admin_mercado_enabled = Yii::app()->functions->getOptionAdmin('admin_mercado_enabled');
                    $merchant_payline_enabled = Yii::app()->functions->getOptionAdmin('admin_payline_enabled');
                    $admin_sisow_enabled = Yii::app()->functions->getOptionAdmin('admin_sisow_enabled');
                    $admin_payu_enabled = Yii::app()->functions->getOptionAdmin('admin_payu_enabled');
                    $admin_bankdeposit_enabled = Yii::app()->functions->getOptionAdmin('admin_bankdeposit_enabled');
                    $admin_paysera_enabled = Yii::app()->functions->getOptionAdmin('admin_paysera_enabled');
                    $admin_enabled_barclay = Yii::app()->functions->getOptionAdmin('admin_enabled_barclay');
                    $admin_enabled_epaybg = Yii::app()->functions->getOptionAdmin('admin_enabled_epaybg');
                    $admin_enabled_autho = Yii::app()->functions->getOptionAdmin('admin_enabled_autho');
?>

<h4>
  <?php
                    echo Yii::t("default", "Choose Payment option");
?>
</h4>
<div class="uk-panel uk-panel-box">
  <?php
                    if ($admin_enabled_paypal == ""):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "pyp"
                      ));
?>
    <?php
                      echo Yii::t("default", "Paypal");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_enabled_card == ""):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_opt payment_option",
                        'value' => "ccr"
                      ));
?>
    <?php
                      echo Yii::t("default", "Offline Credit Card");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($enabled_stripe == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "stp"
                      ));
?>
    <?php
                      echo Yii::t("default", "Stripe");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_mercado_enabled == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "mcd"
                      ));
?>
    <?php
                      echo Yii::t("default", "Mercadopago");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_sisow_enabled == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "ide"
                      ));
?>
    <?php
                      echo Yii::t("default", "Sisow");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_payu_enabled == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "payu"
                      ));
?>
    <?php
                      echo Yii::t("default", "PayUMoney");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_bankdeposit_enabled == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "obd"
                      ));
?>
    <?php
                      echo Yii::t("default", "Bank Deposit");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_paysera_enabled == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "pys"
                      ));
?>
    <?php
                      echo Yii::t("default", "Paysera");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_enabled_barclay == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "bcy"
                      ));
?>
    <?php
                      echo Yii::t("default", "Barclay");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_enabled_epaybg == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "epy"
                      ));
?>
    <?php
                      echo Yii::t("default", "EpayBg");
?>
  </div>
  <?php
                    endif;
?>
  <?php
                    if ($admin_enabled_autho == "yes"):
?>
  <div class="uk-form-row">
    <?php
                      echo CHtml::radioButton('payment_opt', false, array(
                        'class' => "icheck payment_option",
                        'value' => "atz"
                      ));
?>
    <?php
                      echo Yii::t("default", "Authorize.net");
?>
  </div>
  <?php
                    endif;
?>
</div>
<!--uk-panel-->
<?php
                    }

                  public

                  function getPackageSMSTrans($package_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.*,
      (
      select title
      from
      {{sms_package}}
      where
      sms_package_id = a.sms_package_id   
      ) as title
       FROM
      {{sms_package_trans}} a
      WHERE
      id= " . FunctionsV3::q($package_id) . "
      LIMIT 0,1     
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getPackageSMSTransByMerchant($package_id = '', $merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.*,
      (
      select title
      from
      {{sms_package}}
      where
      sms_package_id = a.sms_package_id   
      ) as title
       FROM
      {{sms_package_trans}} a
      WHERE
      id= " . FunctionsV3::q($package_id) . "
      AND
      merchant_id=" . Yii::app()->db->quoteValue($merchant_id) . "
      LIMIT 0,1     
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getAllCustomerCount()
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT COUNT(*) as total
      FROM
      {{client}}
      WHERE
      contact_phone!=''
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0]['total'];
                      }

                    return 0;
                    }

                  public

                  function getAllClientsByMerchant($merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.client_id, COUNT(*) as total
      FROM
      {{client}} a
      WHERE
       client_id  IN ( select client_id from {{order}} where client_id=a.client_id and merchant_id=" . FunctionsV3::q($merchant_id) . " )
      AND
      contact_phone!=''
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0]['total'];
                      }

                    return 0;
                    }

                  public

                  function getMerchantSMSCredit($merchant_id = '')
                    {
                    $stats = Yii::app()->functions->getOptionAdmin('mechant_sms_purchase_disabled');
                    if ($stats == "yes")
                      {
                      return 1;
                      }

                    $db_ext = new DbExt;
                    $stmt = "
      SELECT SUM(sms_limit) as total_credits,
      (
        select count(*) as total_send
         from
        {{sms_broadcast_details}}
         where
         merchant_id=" . Yii::app()->db->quoteValue($merchant_id) . "     
         and
         status in ('process')
      ) as total_send
      
      FROM {{sms_package_trans}}
      WHERE
      merchant_id=" . Yii::app()->db->quoteValue($merchant_id) . "
      AND
      status in ('paid')
      ";

                    // dump($stmt);

                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0]['total_credits'] - $res[0]['total_send'];
                      }

                    return 0;
                    }

                  public

                  function SMSsendStatus()
                    {
                    return array(
                      1 => Yii::t("default", "Send to All Customer") ,
                      2 => Yii::t("default", "Send to Customer Who already buy your products") ,
                      3 => Yii::t("default", "Send to specific mobile numbers")
                    );
                    }

                  public

                  function mercadoGetPayment($payment_ref = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{sms_package_trans}}
      WHERE
      payment_reference=" . Yii::app()->db->quoteValue($payment_ref) . "
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function validateSellLimit($merchant_id = '')
                    {
                    $m1 = date('Y-m-01 00:00:00');
                    $m2 = date('Y-m-t H:i:s');
                    $expiration = 1;
                    if ($merchant_info = $this->getMerchant($merchant_id))
                      {
                      if ($merchant_info['is_commission'] == 2)
                        {
                        return true;
                        }

                      $membership_purchase_date = $merchant_info['membership_purchase_date'];
                      $membership_purchase_date1 = date("Ymd", strtotime($membership_purchase_date));
                      /*dump($membership_purchase_date);
                      dump($membership_purchase_date1);*/
                      $m3 = date("Ymd");

                      // dump($m3);

                      if ($membership_purchase_date1 >= $m3)
                        {

                        // echo "change start date";

                        $m1 = $membership_purchase_date;
                        }
                      }

                    $db_ext = new DbExt;
                    $stmt = "
      SELECT a.merchant_id,a.package_id,
      (
      select sell_limit
      from
      {{packages}}
      where
      package_id=a.package_id
      ) as sell_limit,
      
      (
      select count(*) as total
      from
      {{order}}
      where
      merchant_id=a.merchant_id
      AND
      date_created between '$m1' and '$m2'
      ) as total_sell
      
      FROM
      {{merchant}} a
      WHERE
      merchant_id=" . Yii::app()->db->quoteValue($merchant_id) . "
      LIMIT 0,1
      ";

                    // dump($stmt);

                    if ($res = $db_ext->rst($stmt))
                      {
                      $res = $res[0];

                      // dump($res);

                      if ($res['sell_limit'] >= 1)
                        {
                        if ($res['total_sell'] >= $res['sell_limit'])
                          {
                          return false;
                          }
                        }
                      }

                    return true;
                    }

                  public

                  function upgradeMembership($merchant_id = '', $package_id = '')
                    {
                    $membership_expired = '';
                    $package_price = '';
                    if ($package = $this->getPackagesById($package_id))
                      {
                      $package_price = $package['price'];
                      if ($package['promo_price'] > 0)
                        {
                        $package_price = $package['promo_price'];
                        }

                      $expiration = $package['expiration'];
                      $membership_expired = date('Y-m-d', strtotime("+$expiration days"));
                      }

                    // dump("expire on : ".$membership_expired);

                    if ($info = $this->getMerchant($merchant_id))
                      {
                      $t1 = date('Ymd');
                      $membership_expired_1 = $info['membership_expired'];
                      if ($membership_expired_1 != "0000-00-00")
                        {
                        $t2 = date("Ymd", strtotime($membership_expired_1));
                        if ($t2 > $t1)
                          {
                          $membership_expired = date('Y-m-d', strtotime("$membership_expired_1 +$expiration days"));
                          }
                        }
                      }

                    // dump("expire on : ".$membership_expired);

                    return array(
                      'membership_expired' => $membership_expired,
                      'package_price' => $package_price
                    );
                    }

                  public

                  function membershipStatusClass($status = "")
                    {
                    if ($status == "expired")
                      {
                      return "badge badge-danger";
                      }

                    return "badge badge-primary";
                    }

                  public

                  function SMSnotificationMerchant($merchant_id = '', $order_info = '', $data = '')
                    {
                    $db_ext = new DbExt;
                    $sms_enabled_alert = Yii::app()->functions->getOption("sms_enabled_alert", $merchant_id);
                    $sms_notify_number = Yii::app()->functions->getOption("sms_notify_number", $merchant_id);
                    $sms_alert_message = Yii::app()->functions->getOption("sms_alert_message", $merchant_id);
                    $sms_alert_message = $this->smarty("customer-name", $order_info['full_name'], $sms_alert_message);
                    $item_order = '';
                    if (is_array($data) && count($data) >= 1)
                      {
                      $in_msg = t("OrderNo:") . $order_info['order_id'] . " ";
                      $in_msg.= t("ClientName:") . $order_info['full_name'] . " ";
                      foreach($data['item'] as $val)
                        {
                        if (!empty($val['size_words']))
                          {
                          $item_order.= "(" . $val['qty'] . "x)" . $val['item_name'] . " (" . $val['size_words'] . ")" . " " . $val['order_notes'] . ",";
                          }
                          else $item_order.= "(" . $val['qty'] . "x)" . $val['item_name'] . " " . $val['order_notes'] . ",";
                        if (isset($val['sub_item']))
                          {
                          if (is_array($val['sub_item']) && count($val['sub_item']) >= 1)
                            {
                            foreach($val['sub_item'] as $sub_val)
                              {
                              $item_order.= $sub_val['addon_category'] . ":";
                              $item_order.= "(" . $sub_val['addon_qty'] . "x)" . $sub_val['addon_name'];
                              $item_order.= ", ";
                              }
                            }
                          }
                        }

                      $item_order = substr($item_order, 0, -1);
                      $sms_alert_message = $this->smarty("receipt", $in_msg . $item_order, $sms_alert_message);
                      }

                    $sms_alert_message = $this->smarty("orderno", $order_info['order_id'], $sms_alert_message);
                    $sms_alert_message = $this->smarty("customername", $order_info['full_name'], $sms_alert_message);

                    // $sms_alert_message=$this->smarty("customermobile",$order_info['merchant_contact_phone'],$sms_alert_message);

                    if ($order_info['trans_type'] == "pickup")
                      {
                      $sms_alert_message = $this->smarty("customermobile", $order_info['contact_phone'], $sms_alert_message);
                      }
                      else
                      {
                      $sms_alert_message = $this->smarty("customermobile", $order_info['contact_phone1'], $sms_alert_message);
                      }

                    $sms_alert_message = $this->smarty("customeraddress", $order_info['client_full_address'], $sms_alert_message);
                    $sms_alert_message = $this->smarty("amount", displayPrice(baseCurrency() , normalPrettyPrice($order_info['total_w_tax'])) , $sms_alert_message);
                    $sms_alert_message = $this->smarty("website-ddress", websiteUrl() , $sms_alert_message);
                    $sms_alert_message = $this->smarty("website-address", websiteUrl() , $sms_alert_message);
                    $sms_alert_message = $this->smarty("payment-type", $order_info['payment_type'], $sms_alert_message);
                    $sms_alert_message = $this->smarty("transaction-type", $order_info['trans_type'], $sms_alert_message);
                    $sms_alert_message = $this->smarty("delivery-instruction", $order_info['delivery_instruction'], $sms_alert_message);
                    $sms_alert_message = $this->smarty("delivery-date", $this->translateDate($this->FormatDateTime($order_info['delivery_date'], false)) , $sms_alert_message);
                    $sms_alert_message = $this->smarty("delivery-time", $order_info['delivery_time'], $sms_alert_message);
                    $sms_alert_message = $this->smarty("order-change", displayPrice(adminCurrencySymbol() , $this->standardPrettyFormat($order_info['order_change'])) , $sms_alert_message);
                    $sms_alert_message = $this->smarty("delivery-fee", displayPrice(adminCurrencySymbol() , $this->standardPrettyFormat($order_info['delivery_charge'])) , $sms_alert_message);

                    // dump($order_info);
                    // dump($sms_alert_message);
                    // send sms to customer

                    $client_sms = Yii::app()->functions->getOption("sms_alert_customer", $merchant_id);
                    $client_contact_phone = $order_info['contact_phone'];
                    if (!empty($client_sms) && !empty($client_contact_phone))
                      {
                      $client_sms = $this->smarty("customer-name", $order_info['full_name'], $client_sms);
                      $client_sms = $this->smarty("orderno", $order_info['order_id'], $client_sms);
                      $client_sms = $this->smarty("merchantname", $order_info['merchant_name'], $client_sms);
                      $client_sms = $this->smarty("merchantphone", $order_info['merchant_contact_phone'], $client_sms);
                      $client_sms = $this->smarty("website-ddress", websiteUrl() , $client_sms);
                      $client_sms = $this->smarty("website-address", websiteUrl() , $client_sms);
                      $client_sms = $this->smarty("payment-type", $order_info['payment_type'], $client_sms);
                      $client_sms = $this->smarty("transaction-type", $order_info['trans_type'], $client_sms);
                      $client_sms = $this->smarty("delivery-instruction", $order_info['delivery_instruction'], $client_sms);
                      $client_sms = $this->smarty("delivery-date", $this->translateDate($this->FormatDateTime($order_info['delivery_date'], false)) , $client_sms);
                      $client_sms = $this->smarty("delivery-time", $order_info['delivery_time'], $client_sms);
                      $client_sms = $this->smarty("order-change", displayPrice(adminCurrencySymbol() , $this->standardPrettyFormat($order_info['order_change'])) , $client_sms);
                      $client_sms = $this->smarty("merchant-address", $order_info['merchant_address'], $client_sms);
                      $client_sms = $this->smarty("delivery-fee", displayPrice(adminCurrencySymbol() , $this->standardPrettyFormat($order_info['delivery_charge'])) , $client_sms);
                      }

                    $sms_provider = Yii::app()->functions->getOptionAdmin('sms_provider');
                    $sms_provider = strtolower($sms_provider);
                    /*send SMS to client */
                    if ($sms_enabled_alert == 1 && !empty($client_sms) && !empty($client_contact_phone))
                      {
                      $balance = $this->getMerchantSMSCredit($merchant_id);
                      if (is_numeric($balance) && $balance >= 1)
                        {
                        $resp2 = $this->sendSMS($client_contact_phone, $client_sms);
                        $params = array(
                          'merchant_id' => $merchant_id,
                          'broadcast_id' => "999999999",
                          'client_id' => $order_info['client_id'],
                          'client_name' => $order_info['full_name'],
                          'contact_phone' => $client_contact_phone,
                          'sms_message' => $client_sms,
                          'status' => $resp2['msg'],
                          'gateway_response' => $resp2['raw'],
                          'date_created' => FunctionsV3::dateNow() ,
                          'date_executed' => FunctionsV3::dateNow() ,
                          'ip_address' => $_SERVER['REMOTE_ADDR'],
                          'gateway' => $sms_provider
                        );
                        $db_ext->insertData("{{sms_broadcast_details}}", $params);
                        }
                      }

                    /*end send sms to client*/
                    if ($sms_enabled_alert == 1 && !empty($sms_notify_number) && !empty($sms_alert_message))
                      {
                      $sms_notify_number_s = explode(",", $sms_notify_number);
                      if (is_array($sms_notify_number_s) && count($sms_notify_number_s) >= 1)
                        {
                        $x_counter = 1;
                        foreach($sms_notify_number_s as $sms_notify_number)
                          {
                          $balance = $this->getMerchantSMSCredit($merchant_id);
                          if (is_numeric($balance) && $balance >= 1)
                            {

                            // dump($sms_notify_number);

                            $resp = $this->sendSMS($sms_notify_number, $sms_alert_message);
                            $params = array(
                              'merchant_id' => $merchant_id,
                              'broadcast_id' => "999999999",
                              'client_id' => $order_info['client_id'],
                              'client_name' => $order_info['full_name'],
                              'contact_phone' => $sms_notify_number,
                              'sms_message' => $sms_alert_message,
                              'status' => $resp['msg'],
                              'gateway_response' => $resp['raw'],
                              'date_created' => FunctionsV3::dateNow() ,
                              'date_executed' => FunctionsV3::dateNow() ,
                              'ip_address' => $_SERVER['REMOTE_ADDR'],
                              'gateway' => $sms_provider
                            );
                            $db_ext->insertData("{{sms_broadcast_details}}", $params);
                            /*if ( $x_counter==1):
                            if (!empty($client_sms) && !empty($client_contact_phone)){
                            $resp2=$this->sendSMS($client_contact_phone,$client_sms);
                            $params=array(
                            'merchant_id'=>$merchant_id,
                            'broadcast_id'=>"999999999",
                            'client_id'=>$order_info['client_id'],
                            'client_name'=>$order_info['full_name'],
                            'contact_phone'=>$client_contact_phone,
                            'sms_message'=>$client_sms,
                            'status'=>$resp['msg'],
                            'gateway_response'=>$resp['raw'],
                            'date_created'=>FunctionsV3::dateNow(),
                            'date_executed'=>FunctionsV3::dateNow(),
                            'ip_address'=>$_SERVER['REMOTE_ADDR'],
                            'gateway'=>$sms_provider
                            );
                            $db_ext->insertData("{{sms_broadcast_details}}",$params);
                            }

                            endif;*/
                            }

                          $x_counter++;
                          }
                        }
                      }
                    }

                  public

                  function sendSMS($to = '', $message = '', $record_id = '')
                    {
                    $to = trim($to);
                    $message = trim($message);
                    $msg = '';
                    $raw = '';
                    $sms_provider = Yii::app()->functions->getOptionAdmin('sms_provider');

                    // if ($sms_provider=="nexmo"){

                    $sms_provider = strtolower($sms_provider);

                    // dump($sms_provider);

                    switch ($sms_provider)
                      {
                    case "smsglobal":
                      $abs_smsglobal = new SMSGlobal;
                      $abs_smsglobal->_debug = false;
                      $abs_smsglobal->_smsuser = getOptionA('smsglobal_username');
                      $abs_smsglobal->_smspass = getOptionA('smsglobal_password');

                      // $abs_smsglobal->_sms_url="http://www.smsglobal.com/http-api.php";

                      $abs_smsglobal->_sms_url = "https://api.smsglobal.com/http-api.php";
                      $abs_smsglobal->_smssender = getOptionA('smsglobal_senderid');
                      if ($resp = $abs_smsglobal->sendSMS_HTTPOST($to, $message))
                        {
                        $msg = "process";
                        }
                        else $msg = $abs_smsglobal->get_error();
                      break;

                    case "clickatell":
                      $Clickatell = new Clickatell;
                      $Clickatell->user = Yii::app()->functions->getOptionAdmin('clickatel_user');
                      $Clickatell->password = Yii::app()->functions->getOptionAdmin('clickatel_password');
                      $Clickatell->api_id = Yii::app()->functions->getOptionAdmin('clickatel_api_id');
                      $Clickatell->is_curl = Yii::app()->functions->getOptionAdmin('clickatel_use_curl');
                      $Clickatell->to = $to;
                      $Clickatell->message = $message;
                      $clickatel_use_unicode = Yii::app()->functions->getOptionAdmin('clickatel_use_unicode');
                      if ($clickatel_use_unicode == 1)
                        {
                        $Clickatell->unicode = true;
                        }

                      $clickatel_sender = Yii::app()->functions->getOptionAdmin('clickatel_sender');
                      $Clickatell->sender = $clickatel_sender;
                      try
                        {
                        $raw = $Clickatell->sendSMS();
                        $msg = "process";
                        }

                      catch(Exception $e)
                        {
                        $msg = $e->getMessage();
                        $raw = $e->getMessage();
                        }

                      break;

                    case "nexmo":
                      $nexmo_sender_id = Yii::app()->functions->getOptionAdmin('nexmo_sender_id');
                      $nexmo_key = Yii::app()->functions->getOptionAdmin('nexmo_key');
                      $nexmo_secret = Yii::app()->functions->getOptionAdmin('nexmo_secret');
                      $nexmo_use_curl = Yii::app()->functions->getOptionAdmin('nexmo_use_curl');
                      $Nexmo = new Nexmo;
                      $Nexmo->key = $nexmo_key;
                      $Nexmo->secret = $nexmo_secret;
                      $Nexmo->sender = $nexmo_sender_id;
                      $Nexmo->to = $to;
                      $Nexmo->message = $message;
                      $Nexmo->is_curl = $nexmo_use_curl;
                      $nexmo_use_unicode = Yii::app()->functions->getOptionAdmin('nexmo_use_unicode');
                      if ($nexmo_use_unicode == 1)
                        {
                        $Nexmo->unicode = true;
                        }

                      try
                        {
                        $raw = $Nexmo->sendSMS();
                        $msg = "process";
                        }

                      catch(Exception $e)
                        {
                        $msg = $e->getMessage();
                        }

                      break;

                    case "private":
                      $privatesms_username = Yii::app()->functions->getOptionAdmin('privatesms_username');
                      $privatesms_password = Yii::app()->functions->getOptionAdmin('privatesms_password');
                      $privatesms_sender = Yii::app()->functions->getOptionAdmin('privatesms_sender');
                      $obj = new Sender("103.16.101.52", "80", $privatesms_username, $privatesms_password, $privatesms_sender, $message, $to, "0", "1");
                      $resp = $obj->Submit();
                      if (preg_match("/1701/i", $resp))
                        {
                        $raw = $resp;
                        $msg = "process";
                        }
                        else
                        {
                        $errors['1702'] = "Invalid URL Error, This means that one of the parameters was not
      provided or left blank";
                        $errors['1703'] = "Invalid value in username or password field";
                        $errors['1704'] = 'Invalid value in "type" field';
                        $errors['1705'] = "Invalid Message";
                        $errors['1706'] = "Invalid Destination";
                        $errors['1707'] = "Invalid Source (Sender)";
                        $errors['1708'] = 'Invalid value for "dlr" field';
                        $errors['1709'] = "User validation failed";
                        $errors['1710'] = "Internal Error";
                        $errors['1025'] = "Insufficient Credit";
                        $resp_temp = explode("|", $resp);
                        if (is_array($resp_temp) && count($resp_temp) >= 1)
                          {
                          $code_error = $resp_temp[0];
                          }
                          else $code_error = $resp;
                        if (array_key_exists($code_error, $errors))
                          {
                          $msg = $errors[$code_error];
                          }
                          else $msg = "Undefined response from api.";
                        }

                      break;

                    case "bhashsms":
                      $bhashsms_user = Yii::app()->functions->getOptionAdmin('bhashsms_user');
                      $bhashsms_pass = Yii::app()->functions->getOptionAdmin('bhashsms_pass');
                      $bhashsms_senderid = Yii::app()->functions->getOptionAdmin('bhashsms_senderid');
                      $bhashsms_smstype = Yii::app()->functions->getOptionAdmin('bhashsms_smstype');
                      $bhashsms_priority = Yii::app()->functions->getOptionAdmin('bhashsms_priority');
                      $bhashsms_use_curl = Yii::app()->functions->getOptionAdmin('bhashsms_use_curl');
                      $Bhashsms = new Bhashsms;
                      $Bhashsms->user = $bhashsms_user;
                      $Bhashsms->password = $bhashsms_pass;
                      $Bhashsms->sender = $bhashsms_senderid;
                      $Bhashsms->sms_type = $bhashsms_smstype;
                      $Bhashsms->priority = $bhashsms_priority;
                      $Bhashsms->to = $to;
                      $Bhashsms->message = $message;
                      $Bhashsms->is_curl = $bhashsms_use_curl == 1 ? true : false;
                      try
                        {
                        $raw = $Bhashsms->sendSMS();
                        $msg = "process";
                        }

                      catch(Exception $e)
                        {
                        $msg = $e->getMessage();
                        }

                      break;

                    case "swift":
                      $SwiftSMS = new SwiftSMS();
                      $SwiftSMS->message = $message;
                      $SwiftSMS->to = $to;
                      $SwiftSMS->account_key = getOptionA('swift_accountkey');
                      $SwiftSMS->is_curl = getOptionA('swift_usecurl') == 2 ? true : false;
                      try
                        {
                        $raw = $SwiftSMS->sendSMS();
                        $msg = "process";
                        }

                      catch(Exception $e)
                        {
                        $msg = $e->getMessage();
                        }

                      break;

                    case "solutionsinfini":
                      $SMSinf = new SolutionsinfiniSMS;
                      $SMSinf->message = $message;
                      $SMSinf->to = $to;
                      $SMSinf->api_key = getOptionA('solutionsinfini_apikey');
                      $SMSinf->sender = getOptionA('solutionsinfini_sender');
                      $SMSinf->is_curl = getOptionA('solutionsinfini_usecurl') == 2 ? true : false;
                      $SMSinf->unicode = getOptionA('solutionsinfini_useunicode') == 2 ? true : false;
                      try
                        {
                        $raw = $SMSinf->sendSMS();
                        $msg = "process";
                        }

                      catch(Exception $e)
                        {
                        $msg = $e->getMessage();
                        }

                      break;

                    case "plivo":
                      $Plivo = new Plivo;
                      $Plivo->auth_id = getOptionA('plivo_auth_id');
                      $Plivo->auth_token = getOptionA('plivo_auth_token');
                      $Plivo->sender = getOptionA('plivo_sender_number');
                      $Plivo->message = $message;
                      $Plivo->to = $to;
                      try
                        {
                        $raw = $Plivo->sendSMS();
                        $msg = "process";
                        }

                      catch(Exception $e)
                        {
                        $msg = $e->getMessage();
                        }

                      break;

                    case "msg91":
                      /* $msg_resp=Msg91::sendSMS(
                      getOptionA('msg91_authkey'),
                      $to,
                      getOptionA('msg91_senderid'),
                      $message,
                      getOptionA('msg91_unicode'),
                      !empty(getOptionA('msg91_route'))?getOptionA('msg91_route'):'default'
                      );*/
                      $msg91_route = getOptionA('msg91_route');
                      if (empty($msg91_route))
                        {
                        $msg91_route = 'default';
                        }

                      $msg_resp = Msg91::sendSMS(getOptionA('msg91_authkey') , $to, getOptionA('msg91_senderid') , $message, getOptionA('msg91_unicode') , $msg91_route);
                      if ($msg_resp)
                        {
                        $msg = "process";
                        $raw = $msg_resp;
                        }
                        else $msg = Msg91::$msg;
                      break;

                    case "twilio":
                      require_once "Twilio.php";

                      $sms_sender_id = Yii::app()->functions->getOptionAdmin('sms_sender_id');
                      $sms_account_id = Yii::app()->functions->getOptionAdmin('sms_account_id');
                      $sms_token = Yii::app()->functions->getOptionAdmin('sms_token');
                      $twilio = new Twilio;
                      $twilio->_debug = false;
                      $twilio->sid = $sms_account_id;
                      $twilio->auth = $sms_token;
                      $twilio->data['From'] = $sms_sender_id;
                      $twilio->data['To'] = $to;
                      $twilio->data['Body'] = $message;
                      if ($resp = $twilio->sendSMS())
                        {
                        $raw = $twilio->getSuccessXML();
                        $msg = "process";
                        }
                        else $msg = $twilio->getError();
                      break;

                    case "spothit":
                      $spothit_apikey = getOptionA('spothit_apikey');
                      $spothit_sms_type = getOptionA('spothit_sms_type');
                      $spothit_sender = getOptionA('spothit_sender');
                      $spothit_truncated = getOptionA('spothit_truncated');
                      $spothit_use_curl = getOptionA('spothit_use_curl');
                      if ($spot_resp = SpotHit::sendSMS($to, $message, $spothit_apikey, $spothit_sms_type, $spothit_sender, $spothit_truncated, $spothit_use_curl))
                        {
                        $raw = $spot_resp;
                        $msg = "process";
                        }
                        else $msg = SpotHit::$msg;
                      break;

                    case "libonet":
                      $Libonet = new Libonet(getOptionA('libonet_username') , getOptionA('libonet_password') , getOptionA('libonet_sender') , getOptionA('libonet_use_curl') , getOptionA('libonet_use_unicode'));
                      if ($libonet_res = Libonet::sendSMS($to, $message))
                        {
                        $raw = $libonet_res;
                        $msg = "process";
                        }
                        else $msg = Libonet::$msg;
                      break;

                    case "hubtel":
                      $Hubtel = new Hubtel(getOptionA("hubtel_username") , getOptionA("hubtel_password"));
                      if ($hubtel_res = $Hubtel->sendSMS(getOptionA('hubtel_sender') , $to, $message, getOptionA('hubtel_flashmessage')))
                        {
                        $raw = $hubtel_res;
                        $msg = "process";
                        }
                        else $msg = $Hubtel->getMessage();
                      break;

                    case "infobip":
                      $info_params = array(
                        'details' => array(
                          'to' => str_replace("+", '', $to) ,
                          'message' => $message
                        ) ,
                        'credetials' => array(
                          'username' => getOptionA('infobip_username') ,
                          'password' => getOptionA('infobip_password') ,
                          'senderid' => getOptionA('infobip_senderid') ,
                          'use_curl' => getOptionA('infobip_use_curl') ,

                          // 'use_unicode'=>getOptionA('infobip_use_unicode'),

                          'use_unicode' => ''
                        )
                      );
                      try
                        {
                        $raw = infobip::sendSMS($info_params);
                        $msg = "process";
                        }

                      catch(Exception $e)
                        {
                        $msg = $e->getMessage();
                        }

                      break;

                    default:
                      $msg = "No sms gateway selected";
                      break;
                      }

                    /*logs*/
                    $params_logs = array(
                      'contact_phone' => $to,
                      'sms_message' => $message,
                      'status' => $msg,
                      'gateway_response' => $raw,
                      'gateway' => $sms_provider,
                      'date_created' => FunctionsV3::dateNow() ,
                      'date_executed' => FunctionsV3::dateNow() ,
                      'ip_address' => $_SERVER['REMOTE_ADDR']
                    );
                    $db = new DbExt;
                    if ($record_id > 0)
                      {
                      $params_logs = array(
                        'status' => $msg,
                        'gateway_response' => $raw,
                        'date_executed' => FunctionsV3::dateNow() ,
                        'gateway' => $sms_provider,
                        'ip_address' => $_SERVER['REMOTE_ADDR']
                      );
                      $db->updateData("{{sms_broadcast_details}}", $params_logs, 'id', $record_id);
                      }
                      else $db->insertData("{{sms_broadcast_details}}", $params_logs);
                    unset($db);
                    return array(
                      'msg' => $msg,
                      'raw' => $raw,
                      'sms_provider' => $sms_provider
                    );
                    }

                  public

                  function UserStatus()
                    {
                    return array(
                      'active' => Yii::t("default", 'active') ,
                      'pending' => Yii::t("default", 'pending for approval') ,
                      'suspended' => Yii::t("default", 'suspended') ,
                      'blocked' => Yii::t("default", 'blocked')
                    );
                    }

                  public

                  function getMerchantUserInfo($merchant_user_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{merchant_user}}
      WHERE
      merchant_user_id=" . Yii::app()->db->quoteValue($merchant_user_id) . "
      AND
      merchant_id='$mid'
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function validateMerchantUSername($username = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{merchant_user}}
      WHERE
      username=" . Yii::app()->db->quoteValue($username) . "
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function voucherType()
                    {
                    return array(
                      'fixed amount' => Yii::t("default", "Flatt") ,
                      'percentage' => Yii::t("default", "percentage")
                    );
                    }

                  public

                  function voucherDetailsByIdWithClient($voucher_id = '')
                    {
                    $mtid = Yii::app()->functions->getMerchantID();
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.*,b.merchant_id,
               (
        select concat(first_name,' ',last_name)
        from
        {{client}}
        where
        client_id=a.client_id
         ) as fullname                 
         
             FROM
             {{voucher_list}} a
             
             left join {{voucher}} b
               ON 
               a.voucher_id=b.voucher_id
             
             WHERE
              a.voucher_id= " . FunctionsV3::q($voucher_id) . "
             AND
             b.merchant_id= " . FunctionsV3::q($mtid) . "
             ORDER BY voucher_code ASC
      ";
                    $_SESSION['export_stmt'] = $stmt;
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getVoucherCodeById($voucher_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
             {{voucher}}
             WHERE
              voucher_id=" . FunctionsV3::q($voucher_id) . "           
             LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function cheforderlist($chef_id = '')
                    {
                    $db_ext = new DbExt;
                    $mtid = Yii::app()->functions->getMerchantID();
                    $stmt = "SELECT * FROM
             {{kot_item}}
             WHERE
             chef_id='$chef_id'             
            
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getVoucherCode($voucher_code = '', $merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.*,
             b.merchant_id,
             b.voucher_type, b.amount
             FROM
             {{voucher_list}} a
             left join {{voucher}} b
               ON 
               a.voucher_id=b.voucher_id
               
             WHERE
             a.voucher_code= " . FunctionsV3::q($voucher_code) . "
             AND
             b.merchant_id= " . FunctionsV3::q($merchant_id) . "
             AND
             b.status IN ('publish')
             LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function updateVoucher($voucher_code = '', $client_id = '', $order_id = '')
                    {
                    $params = array(
                      'voucher_code' => $voucher_code,
                      'status' => "used",
                      'client_id' => $client_id,
                      'date_used' => FunctionsV3::dateNow() ,
                      'order_id' => $order_id
                    );
                    $db_ext = new DbExt;
                    $db_ext->updateData("{{voucher_list}}", $params, 'voucher_code', $voucher_code);
                    }

                  public

                  function travelMmode()
                    {
                    return array(
                      'DRIVING' => Yii::t("default", "Driving") ,
                      'WALKING' => Yii::t("default", "Walking") ,
                      'BICYCLING' => Yii::t("default", "Bicycling") ,
                      'TRANSIT' => Yii::t("default", "Transit")
                    );
                    }

                  public

                  function getFeaturedMerchant()
                    {
                    $page = isset($_GET['page']) ? ((int)$_GET['page']) : 1;
                    $page = $page - 1;
                    $limit = FunctionsV3::getPerPage();
                    $start = $page * $limit;
                    $db_ext = new DbExt;
                    $db_ext->qry("SET SQL_BIG_SELECTS=1");
                    $stmt = " 
      SELECT SQL_CALC_FOUND_ROWS a.*,
      concat(street,' ',city,' ',state,' ',post_code) as merchant_address  
      FROM
      {{view_merchant}} a
      WHERE is_featured='2'
      AND is_ready ='2'
      AND status in ('active')
      ORDER BY sort_featured ASC
      LIMIT $start,$limit     
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      $stmt_rows = "SELECT FOUND_ROWS()";
                      $total_found = 0;
                      if ($rows = $db_ext->rst($stmt_rows))
                        {
                        $total_found = $rows[0]['FOUND_ROWS()'];
                        }

                      return array(
                        'total' => $total_found,
                        'list' => $res
                      );
                      }

                    return false;
                    }

                  public

                  function getAllMerchant($is_all = false)
                    {
                    $page = isset($_GET['page']) ? ((int)$_GET['page']) : 1;
                    $page = $page - 1;
                    if ($is_all)
                      {
                      $limit = 1500;
                      }
                      else $limit = FunctionsV3::getPerPage();
                    $start = $page * $limit;
                    $db_ext = new DbExt;
                    $db_ext->qry("SET SQL_BIG_SELECTS=1");
                    $sortby = '';
                    $sort_options = getOptionA('browse_page_sort');
                    switch ($sort_options)
                      {
                    case 1:
                      $sortby = 'ORDER BY RAND()';
                      break;

                    case 2:
                      $sortby = 'ORDER BY restaurant_name ASC';
                      break;

                    case 3:
                      $tbl = 'view_merchant';
                      $sortby = 'ORDER BY ratings DESC';
                      break;

                    default:
                      $sortby = 'ORDER BY membership_expired DESC';
                      break;
                      }

                    $stmt = "SELECT SQL_CALC_FOUND_ROWS a.*,
      concat(street,' ',city,' ',state,' ',post_code) as merchant_address  
       FROM
      {{view_merchant}} a     
      WHERE is_ready ='2'
      AND status in ('active')
      $sortby
      LIMIT $start,$limit     
      ";

                    // dump($stmt);

                    if ($res = $db_ext->rst($stmt))
                      {
                      $stmt_rows = "SELECT FOUND_ROWS()";
                      $total_found = 0;
                      if ($rows = $db_ext->rst($stmt_rows))
                        {
                        $total_found = $rows[0]['FOUND_ROWS()'];
                        }

                      return array(
                        'total' => $total_found,
                        'list' => $res
                      );
                      }

                    return false;
                    }

                  public

                  function getAllMerchantNewest()
                    {
                    $date_now = date('Y-m-d 23:00:59');
                    $start_date = date('Y-m-d 00:00:00', strtotime($date_now . "-30 days"));

                    // $start_date=date('Y-m-d 00:00:00',strtotime($date_now . "-1000 days"));

                    $db_ext = new DbExt;
                    $db_ext->qry("SET SQL_BIG_SELECTS=1");
                    $page = isset($_GET['page']) ? ((int)$_GET['page']) : 1;
                    $page = $page - 1;
                    $limit = FunctionsV3::getPerPage();
                    $start = $page * $limit;
                    $stmt = "SELECT SQL_CALC_FOUND_ROWS a.*,
      concat(street,' ',city,' ',state,' ',post_code) as merchant_address   
       FROM
      {{view_merchant}} a     
      WHERE is_ready ='2'
      AND status in ('active')
      AND date_created BETWEEN '$start_date' AND '$date_now'
      ORDER BY membership_expired DESC
      LIMIT $start,$limit     
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      $stmt_rows = "SELECT FOUND_ROWS()";
                      $total_found = 0;
                      if ($rows = $db_ext->rst($stmt_rows))
                        {
                        $total_found = $rows[0]['FOUND_ROWS()'];
                        }

                      return array(
                        'total' => $total_found,
                        'list' => $res
                      );
                      }

                    return false;
                    }

                  public

                  function getAdminCountrySet($code = false)
                    {
                    $admin_country_set = Yii::app()->functions->getOptionAdmin('admin_country_set');
                    if ($code == true)
                      {
                      return $admin_country_set;
                      }

                    return $this->countryCodeToFull($admin_country_set);
                    }

                  public

                  function countryCodeToFull($code = '')
                    {
                    $country_list = $this->CountryList();
                    if (array_key_exists($code, (array)$country_list))
                      {
                      return $country_list[$code];
                      }

                    return '';
                    }

                  public

                  function getSMSTransaction($id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.*,
    (
    select restaurant_name
    from
    {{merchant}} 
    where
    merchant_id=a.merchant_id
    ) merchant_name,
    
    (
    select title
    from
    {{sms_package}}
    where
    sms_package_id=a.sms_package_id
    ) sms_package_name
    
     FROM
    {{sms_package_trans}} a
    WHERE
    id= " . FunctionsV3::q($id) . "
    LIMIT 0,1
    ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function distanceOption()
                    {
                    return array(
                      'mi' => Yii::t("default", "Miles") ,
                      'km' => Yii::t("default", "Kilometers")
                    );
                    }

                  public

                  function validateMerchantUser($username = '', $merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{merchant_user}}
      WHERE
      username=" . Yii::app()->db->quoteValue($username) . "
      AND
      merchant_id <>'$merchant_id'
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function validateMerchantEmail($email = '', $merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{merchant}}
      WHERE
      contact_email=" . Yii::app()->db->quoteValue($email) . "
      AND
      merchant_id <>'$merchant_id'
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getLastIncrement($table_name = '')
                    {
                    $stmt = "show table status like '$table_name' ";
                    $db_ext = new DbExt;
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0]['Auto_increment'];
                      }

                    return false;
                    }

                  public

                  function getSMSPackagesList($price = false)
                    {
                    $and = '';
                    if ($price)
                      {
                      $and = " AND price >0 ";
                      }

                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{sms_package}}   
    WHERE
    status='publish'
    $and
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['sms_package_id']] = ucwords($val['title']);
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  public

                  function timezoneList()
                    {
                    $version = phpversion();
                    if ($version <= 5.2)
                      {
                      return Widgets::timezoneList();
                      }

                    $list[''] = Yii::t("default", 'Please Select');
                    $tzlist = DateTimeZone::listIdentifiers(DateTimeZone::ALL);
                    if (is_array($tzlist) && count($tzlist) >= 1)
                      {
                      foreach($tzlist as $val)
                        {
                        $list[$val] = $val;
                        }
                      }

                    return $list;
                    }

                  public

                  function isMerchantOpen($mtid = '')
                    {

                    // http://stackoverflow.com/questions/14904864/determine-if-business-is-open-closed-based-on-business-hours
                    // http://php.net/manual/en/class.datetime.php

                    if (!empty($mtid))
                      {
                      $timezone = Yii::app()->functions->getOption("merchant_timezone", $mtid);
                      if (!empty($timezone))
                        {
                        date_default_timezone_set($timezone);
                        }

                      $times = $this->getBusinnesHours($mtid);
                      if (empty($times))
                        {
                        return true;
                        }

                      /*dump(Yii::app()->timeZone);
                      echo FunctionsV3::dateNow();*/

                      // dump($times);

                      $now = strtotime(date("h:ia"));
                      $open = $this->isOpen($now, $times);
                      if ($open == 0)
                        {

                        // echo "is close";

                        return false;
                        }
                        else
                        {

                        // echo "Is open. Will close in ".ceil($open/60)." minutes";

                        return true;
                        }
                      }

                    return false;
                    }

                  function compileHours($times, $timestamp)
                    {

                    // $times = $times[strtolower(date('D',$timestamp))];

                    $times = isset($times[strtolower(date('D', $timestamp)) ]) ? $times[strtolower(date('D', $timestamp)) ] : '';
                    if (!strpos($times, '-')) return array();
                    $hours = explode(",", $times);
                    $hours = array_map('explode', array_pad(array() , count($hours) , '-') , $hours);
                    $hours = array_map('array_map', array_pad(array() , count($hours) , 'strtotime') , $hours, array_pad(array() , count($hours) , array_pad(array() , 2, $timestamp)));
                    end($hours);
                    if ($hours[key($hours) ][0] > $hours[key($hours) ][1]) $hours[key($hours) ][1] = strtotime('+1 day', $hours[key($hours) ][1]);
                    return $hours;
                    }

                  function isOpen($now, $times)
                    {
                    $open = 0;
                    $hours = array_merge($this->compileHours($times, strtotime('yesterday', $now)) , $this->compileHours($times, $now));
                    foreach($hours as $h)
                      {
                      if ($now >= $h[0] and $now < $h[1])
                        {
                        $open = $h[1] - $now;
                        return $open;
                        }
                      }

                    return $open;
                    }

                  public

                  function getBusinnesHours($merchant_id = '')
                    {
                    $stores_open_day = Yii::app()->functions->getOption("stores_open_day", $merchant_id);
                    $stores_open_day = Yii::app()->functions->getOption("stores_open_day", $merchant_id);
                    $stores_open_starts = Yii::app()->functions->getOption("stores_open_starts", $merchant_id);
                    $stores_open_ends = Yii::app()->functions->getOption("stores_open_ends", $merchant_id);
                    $stores_open_custom_text = Yii::app()->functions->getOption("stores_open_custom_text", $merchant_id);
                    $stores_open_day = !empty($stores_open_day) ? (array)json_decode($stores_open_day) : false;
                    $stores_open_starts = !empty($stores_open_starts) ? (array)json_decode($stores_open_starts) : false;
                    $stores_open_ends = !empty($stores_open_ends) ? (array)json_decode($stores_open_ends) : false;
                    $stores_open_pm_start = Yii::app()->functions->getOption("stores_open_pm_start", $merchant_id);
                    $stores_open_pm_start = !empty($stores_open_pm_start) ? (array)json_decode($stores_open_pm_start) : false;
                    $stores_open_pm_ends = Yii::app()->functions->getOption("stores_open_pm_ends", $merchant_id);
                    $stores_open_pm_ends = !empty($stores_open_pm_ends) ? (array)json_decode($stores_open_pm_ends) : false;
                    $business_hours = '';
                    if (is_array($stores_open_day) && count($stores_open_day) >= 1)
                      {
                      foreach($stores_open_day as $days)
                        {
                        $days1 = substr($days, 0, 3);
                        $start = '';
                        $end = '';
                        if (array_key_exists($days, $stores_open_starts))
                          {
                          if (!empty($stores_open_starts[$days]))
                            {
                            $start = date("h:i A", strtotime($stores_open_starts[$days]));
                            }
                          }

                        if (array_key_exists($days, (array)$stores_open_ends))
                          {
                          if (!empty($stores_open_ends[$days]))
                            {
                            $end = date("h:i A", strtotime($stores_open_ends[$days]));
                            }
                          }

                        $pm_starts = '';
                        $pm_ends = '';
                        if (array_key_exists($days, (array)$stores_open_pm_start))
                          {
                          if (!empty($stores_open_pm_start[$days]))
                            {
                            $pm_starts = date("h:i A", strtotime($stores_open_pm_start[$days]));
                            }
                          }

                        if (array_key_exists($days, (array)$stores_open_pm_ends))
                          {
                          if (!empty($stores_open_pm_ends[$days]))
                            {
                            $pm_ends = date("h:i A", strtotime($stores_open_pm_ends[$days]));
                            }
                          }

                        if (!empty($start) && !empty($end))
                          {
                          $business_hours[$days1] = "$start - $end";
                          }

                        if (!empty($pm_starts) && !empty($pm_ends))
                          {
                          $business_hours[$days1].= ",$pm_starts - $pm_ends";
                          }
                        }
                      }

                    if (is_array($business_hours) && count($business_hours) >= 1)
                      {
                      return $business_hours;
                      }
                      else return false;
                    }

                  public

                  function getBooking($booking_id = '')
                    {
                    $mtid = $this->getMerchantID();
                    $stmt = "
      SELECT * FROM
      {{bookingtable}}
      WHERE
      booking_id= " . FunctionsV3::q($booking_id) . "
      AND
      merchant_id =" . Yii::app()->db->quoteValue($mtid) . "
      LIMIT 0,1
      ";
                    $db_ext = new DbExt;

                    // dump($stmt);

                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function dateTranslation()
                    {
                    return array(
                      'January' => Yii::t("default", "January") ,
                      'February' => Yii::t("default", "February") ,
                      'March' => Yii::t("default", "March") ,
                      'April' => Yii::t("default", "April") ,
                      'May' => Yii::t("default", "May") ,
                      'June' => Yii::t("default", "June") ,
                      'July' => Yii::t("default", "July") ,
                      'August' => Yii::t("default", "August") ,
                      'September' => Yii::t("default", "September") ,
                      'October' => Yii::t("default", "October") ,
                      'November' => Yii::t("default", "November") ,
                      'December' => Yii::t("default", "December") ,
                      'Jan' => Yii::t("default", "Jan") ,
                      'Feb' => Yii::t("default", "Feb") ,
                      'Mar' => Yii::t("default", "Mar") ,
                      'Apr' => Yii::t("default", "Apr") ,
                      'May' => Yii::t("default", "May") ,
                      'Jun' => Yii::t("default", "Jun") ,
                      'Jul' => Yii::t("default", "Jul") ,
                      'Aug' => Yii::t("default", "Aug") ,
                      'Sep' => Yii::t("default", "Sep") ,
                      'Oct' => Yii::t("default", "Oct") ,
                      'Nov' => Yii::t("default", "Nov") ,
                      'Dec' => Yii::t("default", "Dec") ,
                      'Sunday' => t("Sunday") ,
                      'Monday' => t("Monday") ,
                      'Tuesday' => t("Tuesday") ,
                      'Wednesday' => t("Wednesday") ,
                      'Thursday' => t("Thursday") ,
                      'Friday' => t("Friday") ,
                      'Saturday' => t("Saturday") ,
                      'Sun' => Yii::t("default", "Sun") ,
                      'Mon' => Yii::t("default", "Mon") ,
                      'Tue' => Yii::t("default", "Tue") ,
                      'Wed' => Yii::t("default", "Wed") ,
                      'Thu' => Yii::t("default", "Thu") ,
                      'Fri' => Yii::t("default", "Fri") ,
                      'Sat' => Yii::t("default", "Sat") ,
                      'Su' => Yii::t("default", "Su") ,
                      'Mo' => Yii::t("default", "Mo") ,
                      'Tu' => Yii::t("default", "Tu") ,
                      'We' => Yii::t("default", "We") ,
                      'Th' => Yii::t("default", "Th") ,
                      'Fr' => Yii::t("default", "Fr") ,
                      'Sa' => Yii::t("default", "Sa") ,
                      'day' => Yii::t("default", "day") ,
                      'days' => Yii::t("default", "days") ,
                      'week' => Yii::t("default", "week") ,
                      'weeks' => Yii::t("default", "weeks") ,
                      'months' => Yii::t("default", "months") ,
                      'month' => Yii::t("default", "month") ,
                      'ago' => Yii::t("default", "ago") ,
                      'In' => Yii::t("default", "In") ,
                      'minute' => Yii::t("default", "minute") ,
                      'hour' => Yii::t("default", "hour")
                    );
                    }

                  public

                  function translateDate($date = '')
                    {
                    $translate = $this->dateTranslation();
                    foreach($translate as $key => $val)
                      {
                      $date = str_replace($key, $val, $date);
                      }

                    return $date;
                    }

                  public

                  function newTableBooking($viewed = '')
                    {
                    $merchant_id = Yii::app()->functions->getMerchantID();
                    $and = '';
                    $db_ext = new DbExt;
                    $stmt = "
            SELECT * FROM
            {{bookingtable}}
            WHERE                       
            date_created like '" . date('Y-m-d') . "%'
            AND
             merchant_id = " . FunctionsV3::q($merchant_id) . "
            AND
            viewed='1'
            ORDER BY date_created DESC
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function orderStatusList2($aslist = true)
                    {
                    $mid = $this->getMerchantID();
                    $list = '';
                    if ($aslist)
                      {
                      $list[] = Yii::t("default", "Please select");
                      }

                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM 
        {{order_status}}               
        ORDER BY stats_id";
                    if ($res = $db_ext->rst($stmt))
                      {
                      foreach($res as $val)
                        {

                        // $list[$val['description']]=ucwords($val['description']);

                        $list[$val['description']] = t($val['description']);
                        }

                      return $list;
                      }

                    return false;
                    }

                  public

                  function offlineBankDeposit($merchant = '', $data = '')
                    {
                    if (isset($_REQUEST['renew']))
                      {
                      $package_price = 0;
                      $membership_expired = '';
                      $membership_info = Yii::app()->functions->upgradeMembership($merchant['merchant_id'], $data['package_id']);
                      $merchant_email = $merchant['contact_email'];
                      $package_id = $data['package_id'];
                      if (is_array($membership_info) && count($membership_info) >= 1)
                        {
                        $package_price = $membership_info['package_price'];
                        $membership_expired = $membership_info['membership_expired'];
                        }
                      }
                      else
                      {
                      $merchant_email = $merchant['contact_email'];
                      $package_id = $merchant['package_id'];
                      $package_price = $merchant['package_price'];
                      $membership_expired = $merchant['membership_expired'];
                      }

                    $subject = Yii::app()->functions->getOptionAdmin('admin_deposit_subject');
                    $from = Yii::app()->functions->getOptionAdmin('admin_deposit_sender');
                    if (empty($from))
                      {
                      $from = 'no-reply@' . $_SERVER['HTTP_HOST'];
                      }

                    if (empty($subject))
                      {
                      $subject = Yii::t("default", "Bank Deposit instructions");
                      }

                    $to = $merchant_email;
                    $link = FunctionsV3::getHostURL() . Yii::app()->createUrl('store/bankdepositverify', array(
                      'ref' => $merchant['activation_token']
                    ));
                    $links = "<a href=\"$link\" target=\"_blank\" >" . Yii::t("default", "Click on this link") . "</a>";
                    $tpl = Yii::app()->functions->getOptionAdmin('admin_deposit_instructions');
                    if (!empty($tpl))
                      {
                      $tpl = $this->smarty('amount', $this->adminCurrencySymbol() . $this->standardPrettyFormat($package_price) , $tpl);
                      $tpl = $this->smarty('verify-payment-link', $links, $tpl);
                      if ($this->sendEmail($to, $from, $subject, $tpl))
                        {
                        $params = array(
                          'payment_steps' => 3
                        );
                        $db_ext = new DbExt;
                        $db_ext->updateData("{{merchant}}", $params, 'merchant_id', $merchant['merchant_id']);
                        $params2 = array(
                          'package_id' => $package_id,
                          'merchant_id' => $merchant['merchant_id'],
                          'price' => $package_price,
                          'payment_type' => 'obd',
                          'membership_expired' => $membership_expired,
                          'date_created' => FunctionsV3::dateNow() ,
                          'ip_address' => $_SERVER['REMOTE_ADDR']
                        );
                        $db_ext->insertData("{{package_trans}}", $params2);
                        return true;
                        }
                      }

                    return false;
                    }

                  public

                  function getMerchantListOfPaymentGateway()
                    {
                    $db_ext = new DbExt;
                    $paymentgateway = $this->getOptionAdmin('paymentgateway');
                    if (!empty($paymentgateway))
                      {
                      $paymentgateway = json_decode($paymentgateway, true);
                      }
                      else
                      {
                      $stmt = "SELECT * FROM
      {{option}}
      WHERE
      option_name='paymentgateway'
      ";
                      if ($db_ext->rst($stmt))
                        {
                        $paymentgateway = array();
                        }
                        else
                        {
                        $paymentgateway = array(
                          'pyp',
                          'stp',
                          'mcd',
                          'ide',
                          'payu',
                          'pys'
                        );
                        }
                      }

                    return $paymentgateway;
                    }

                  public

                  function currencyPosition()
                    {
                    return array(
                      'left' => t("Left") ,
                      'right' => t("Right")
                    );
                    }

                  public

                  function displayPrice($currency = '', $amount = '')
                    {
                    $spacer = "";
                    $spacer_enabled = getOptionA("admin_add_space_between_price");
                    if ($spacer_enabled == 1)
                      {
                      $spacer = " ";
                      }

                    $pos = Yii::app()->functions->getOptionAdmin('admin_currency_position');
                    if ($pos == "right")
                      {
                      return $amount . $spacer . $currency;
                      }
                      else
                      {
                      return $currency . $spacer . $amount;
                      }
                    }

                  public

                  function bookedAvailable($merchant_id = '')
                    {

                    // dump($_POST);
                    // $day_now=strtolower(date('l'));

                    if (isset($_POST['date_booking']))
                      {
                      $day_now = strtolower(date("l", strtotime($_POST['date_booking'])));
                      $datenow = date("Y-m-d", strtotime($_POST['date_booking']));
                      }
                      else
                      {
                      $datenow = date('Y-m-d');
                      $day_now = strtolower(date('l'));
                      }

                    $max_booking = 0;
                    $max_booked = Yii::app()->functions->getOption("max_booked", $merchant_id);
                    if (!empty($max_booked))
                      {
                      $max_booked = json_decode($max_booked, true);
                      if (isset($max_booked[$day_now]))
                        {
                        $max_booking = $max_booked[$day_now];
                        }
                      }

                    $total_book_today = 0;
                    $db_ext = new DbExt;
                    $stmt = "
    SELECT COUNT(*) as total
    FROM {{bookingtable}}
    WHERE
    date_booking like '$datenow%'
    AND status in ('pending','approved')
    ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      $total_book_today = $res[0]['total'];
                      }

                    if ($max_booking >= 1)
                      {
                      if ($total_book_today >= $max_booking)
                        {
                        return false;
                        }
                      }

                    return true;
                    }

                  public

                  function CountryListMerchant()
                    {
                    $country_list = $this->CountryList();
                    $merchant_default_country = Yii::app()->functions->getOptionAdmin('merchant_default_country');
                    $merchant_specific_country = Yii::app()->functions->getOptionAdmin('merchant_specific_country');
                    if (!empty($merchant_specific_country))
                      {
                       $merchant_specific_country = json_decode($merchant_specific_country);
                      }

                    if (is_array($merchant_specific_country) && count($merchant_specific_country) >= 1)
                      {
                      $country_list_tem = $country_list;
                      $country_list = '';
                      foreach($country_list_tem as $c_key => $c_value)
                        {
                        if (in_array($c_key, $merchant_specific_country))
                          {
                          $country_list[$c_key] = $c_value;
                          }
                        }
                      }

                    return $country_list;
                    }

                  public

                  function getWebsiteName()
                    {
                    return $this->getOptionAdmin('website_title');
                    }

                  public

                  function getMerchantHoliday($merchant_id = '')
                    {
                    $merchant_holiday = Yii::app()->functions->getOption("merchant_holiday", $merchant_id);
                    if (!empty($merchant_holiday))
                      {
                      $merchant_holiday = json_decode($merchant_holiday, true);
                      if (is_array($merchant_holiday) && count($merchant_holiday) >= 1)
                        {
                        return $merchant_holiday;
                        }
                      }

                    return false;
                    }

                  public

                  function isAdminExist($contact_email = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{admin_user}}
    WHERE
    email_address= " . FunctionsV3::q($contact_email) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function updateMerchantToken($merchant_id = '')
                    {
                    $token = $this->generateRandomKey();
                    $token = md5($token);
                    $DbExt = new DbExt;
                    $params = array(
                      'activation_token' => $token
                    );
                    if ($DbExt->updateData("{{merchant}}", $params, 'merchant_id', $merchant_id))
                      {
                      return $token;
                      }

                    return false;
                    }

                  public

                  function getPaymentProvider($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{payment_provider}}
    WHERE
    id= " . FunctionsV3::q($id) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getPaymentProviderList()
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{payment_provider}}
    ORDER BY sequence ASC 
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getPaymentProviderListActive()
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{payment_provider}}
    WHERE
    status IN ('publish','published')
    ORDER BY sequence ASC 
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getPaymentProviderMerchant($merchant_id = '')
                    {
                    $provider = '';
                    $payondeliver_list = Yii::app()->functions->getOption('payment_provider', $merchant_id);
                    if (!empty($payondeliver_list))
                      {
                      $payondeliver_list = json_decode($payondeliver_list);
                      if (is_array($payondeliver_list) && count($payondeliver_list) >= 1)
                        {
                        foreach($payondeliver_list as $val)
                          {
                          if ($res = $this->getPaymentProvider($val))
                            {
                            $provider[] = array(
                              'id' => $res['id'],
                              'payment_name' => $res['payment_name'],
                              'payment_logo' => $res['payment_logo']
                            );
                            }
                          }
                        }

                      if (is_array($provider) && count($provider) >= 1)
                        {
                        return $provider;
                        }
                      }

                    return false;
                    }

                  public

                  function getOffers($offers_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{offers}}
      WHERE
      offers_id= " . FunctionsV3::q($offers_id) . "
      LIMIT 0,1     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getMerchantOffers($merchant_id = '', $start = '', $end = '', $applicable_to = '', $id = '')
                    {
                    $and = '';
                    if (!empty($id))
                      {
                      $and = "AND offers_id !=" . $this->q($id) . "  ";
                      }

                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{offers}}
      WHERE
      status in ('publish','published')
      AND
      " . $this->q($start) . " >= valid_from and " . $this->q($end) . " <= valid_to
      AND merchant_id =" . $this->q($merchant_id) . "
      AND applicable_to =" . $this->q($applicable_to) . "
      $and
      LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getMerchantOffersActive($merchant_id = '')
                    {
                    $date_now = date('Y-m-d');
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{offers}}
      WHERE
      status in ('publish','published')
      AND
      now() >= valid_from and now() <= valid_to
      AND merchant_id =" . $this->q($merchant_id) . "
      LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function q($data = '')
                    {
                    return Yii::app()->db->quoteValue($data);
                    }

                  public

                  function getOrderDiscount($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT discounted_amount,discount_percentage FROM
    {{order}}
    WHERE
    order_id =" . $this->q($order_id) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getMerchantReceiptTemplate($merchant_id = '')
                    {
                    $tpl2 = Yii::app()->functions->getOption("merchant_receipt_content", $merchant_id);
                    if (empty($tpl2))
                      {
                      $tpl2 = EmailTPL::receiptMerchantTPL();
                      }

                    return $tpl2;
                    }

                  public

                  function getMerchantActivationToken($merchant_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT activation_token FROM
    {{merchant}}
    WHERE
    merchant_id=" . $this->q($merchant_id) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      if (empty($res[0]['activation_token']))
                        {
                        $token = $this->updateMerchantToken($merchant_id);
                        }
                        else $token = $res[0]['activation_token'];
                      return $token;
                      }

                    return false;
                    }

                  public

                  function getSubsriberEmail($email_address = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "
      SELECT * FROM
      {{newsletter}}
      WHERE
      email_address=" . $this->q($email_address) . "
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getFeatureMerchant2()
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.*,  
          (
        select option_value
        from 
        {{option}}
        WHERE
        merchant_id=a.merchant_id
        and
        option_name='merchant_photo'
        limit 0,1
        ) as merchant_logo
              
          FROM
      {{merchant}} a
      WHERE
      status in ('active')
      AND
      is_featured='2'
      AND
      is_ready='2'
      ORDER BY restaurant_name ASC
      LIMIT 0,20
    ";

                    // is_sponsored='2'

                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function barclayGetTransaction($orderid = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{barclay_trans}}
      WHERE
      orderid=" . $this->q($orderid) . "
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function barclayGetTransaction2($orderid = '', $trans_type = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{barclay_trans}}
      WHERE
      orderid=" . $this->q($orderid) . "
      AND
      transaction_type=" . $this->q($trans_type) . "
      LIMIT 0,1
      ";
                    if ($db_ext->rst($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function barclayGetTokenTransaction($token = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{barclay_trans}}
      WHERE
      token=" . $this->q($token) . "      
      LIMIT 0,1
      ";
                    /*AND
                    transaction_type=".$this->q($trans_type)."*/
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function barclaySaveTransaction($orderid = '', $token = '', $trans = 'signup', $param1 = '', $param2 = '', $param3 = '')
                    {
                    if (!$this->barclayGetTransaction2($orderid, $trans))
                      {
                      $db_ext = new DbExt;
                      $params = array(
                        'orderid' => $orderid,
                        'token' => $token,
                        'transaction_type' => $trans,
                        'date_created' => FunctionsV3::dateNow() ,
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'param1' => isset($param1) ? $param1 : '',
                        'param2' => isset($param2) ? $param2 : '',
                        'param3' => isset($param3) ? $param3 : ''
                      );
                      $db_ext->insertData("{{barclay_trans}}", $params);
                      }
                    }

                  public

                  function barclayTransactionByOrderId($orderid = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
      {{barclay_trans}}
      WHERE
      orderid=" . $this->q($orderid) . "          
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function epayBgUpdateTransaction($orderid = '', $status = '')
                    {
                    $db_ext = new DbExt;
                    /*dump($orderid);
                    dump($status);*/
                    if ($info = $this->barclayTransactionByOrderId($orderid))
                      {

                      // dump($info);

                      $res = Yii::app()->functions->getMerchantByToken($info['token']);
                      $package_id = $res['package_id'];
                      switch ($info['transaction_type'])
                        {
                      case "renew":
                      case "signup":
                        if ($info['transaction_type'] == "renew")
                          {
                          $package_id = $info['param1'];
                          if ($new_info = Yii::app()->functions->getPackagesById($package_id))
                            {
                            $res['package_name'] = $new_info['title'];
                            $res['package_price'] = $new_info['price'];
                            if ($new_info['promo_price'] > 0)
                              {
                              $res['package_price'] = $new_info['promo_price'];
                              }
                            }

                          $membership_info = Yii::app()->functions->upgradeMembership($res['merchant_id'], $package_id);
                          $params = array(
                            'package_id' => $package_id,
                            'merchant_id' => $res['merchant_id'],
                            'price' => $res['package_price'],
                            'payment_type' => Yii::app()->functions->paymentCode('paysera') ,
                            'membership_expired' => $membership_info['membership_expired'],
                            'date_created' => FunctionsV3::dateNow() ,
                            'ip_address' => $_SERVER['REMOTE_ADDR'],
                            'PAYPALFULLRESPONSE' => json_encode($_POST) ,
                            'TRANSACTIONID' => $orderid,
                            'TOKEN' => $orderid
                          );
                          }
                          else
                          {
                          $params = array(
                            'package_id' => $res['package_id'],
                            'merchant_id' => $res['merchant_id'],
                            'price' => $res['package_price'],
                            'payment_type' => Yii::app()->functions->paymentCode('epaybg') ,
                            'membership_expired' => $res['membership_expired'],
                            'date_created' => FunctionsV3::dateNow() ,
                            'ip_address' => $_SERVER['REMOTE_ADDR'],
                            'PAYPALFULLRESPONSE' => json_encode($_POST) ,
                            'TRANSACTIONID' => $orderid,
                            'TOKEN' => $orderid
                          );
                          }

                        $params['status'] = strtolower($status);
                        /*dump($params);*/
                        if (!$this->epayBGIsPaymentExist($orderid))
                          {
                          $db_ext->insertData("{{package_trans}}", $params);
                          }

                        break;

                      case "order":
                        $params_logs = array(
                          'order_id' => $info['token'],
                          'payment_reference' => $orderid,
                          'payment_type' => Yii::app()->functions->paymentCode('epaybg') ,
                          'raw_response' => json_encode($_POST) ,
                          'date_created' => FunctionsV3::dateNow() ,
                          'ip_address' => $_SERVER['REMOTE_ADDR']
                        );
                        if (!$this->epayBgValidatePaymentOrder($info['token'], $orderid))
                          {
                          $db_ext->insertData("{{payment_order}}", $params_logs);
                          $params_update = array(
                            'status' => $status
                          );
                          $db_ext->updateData("{{order}}", $params_update, 'order_id', $info['token']);
                          }

                        break;

                      case "sms_purchase":
                        $payment_reference = $info['orderid'];
                        $stmt_update = "
              UPDATE {{sms_package_trans}}
              SET status=" . strtolower($this->q($status)) . "
              WHERE
              payment_reference=" . $this->q($payment_reference) . "
              AND
              sms_package_id=" . $this->q($info['param1']) . "
              ";
                        $db_ext->qry($stmt_update);
                        break;

                      default:

                        // echo 'not found';

                        break;
                        }
                      }
                    }

                  public

                  function epayBGIsPaymentExist($orderid = '', $type = "admin")
                    {
                    $db_ext = new DbExt;
                    if ($type == "admin")
                      {
                      $stmt = "SELECT * FROM
        {{package_trans}}
        WHERE
        TRANSACTIONID=" . $this->q($orderid) . "
        LIMIT 0,1     
        ";
                      }
                      else
                      {
                      }

                    if ($res = $db_ext->rst($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function epayBgValidatePaymentOrder($orderid = '', $payment_reference = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
        {{payment_order}}
        WHERE
        order_id=" . $this->q($orderid) . "
        AND
        payment_reference=" . $this->q($payment_reference) . "
        LIMIT 0,1     
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function epayBgPaymentRequestType()
                    {
                    return array(
                      'paylogin' => "paylogin",
                      'credit_paydirect' => "credit_paydirect"
                    );
                    }

                  public

                  function epayBgPaymentLanguahe()
                    {
                    return array(
                      'bg' => "bg",
                      'en' => "en"
                    );
                    }

                  function createLogs($response = '', $filename = '')
                    {
                    $path_to_upload = Yii::getPathOfAlias('webroot') . "/upload/logs";
                    if (!file_exists($path_to_upload))
                      {
                      if (!@mkdir($path_to_upload, 0777))
                        {
                        return;
                        }
                      }
                    $php_input = @file_get_contents('php://input');
                    $myFile = $path_to_upload;
                    $myFile.= "/$filename-" . date("Y-m-d") . '.txt';
                    $fh = @fopen($myFile, 'a');
                    $stringData = '';
                    $stringData.= 'URL=>' . $_SERVER['REQUEST_URI'] . "\n";
                    $stringData.= 'IP ADDRESS=>' . $_SERVER['REMOTE_ADDR'] . "\n";
                    $stringData.= 'DATE =>' . date("Y-m-d g:h i") . "\n";
                    $stringData.= 'POST VAR=>' . json_encode($_POST) . "\n";
                    $stringData.= 'GET VAR=>' . json_encode($_GET) . "\n";
                    $stringData.= 'PHP_INPUT VAR=>' . json_encode($php_input) . "\n";
                    $stringData.= 'RESPONSE =>' . json_encode($response) . "\n";
                    $stringData.= "\n";
                    fwrite($fh, $stringData);
                    fclose($fh);
                    }

                  public

                  function getMerchantMembershipType()
                    {
                    if (!empty($_SESSION['kr_merchant_user']))
                      {
                      $user = json_decode($_SESSION['kr_merchant_user']);
                      if (is_array($user) && count($user) >= 1)
                        {
                        return $user[0]->is_commission;
                        }
                      }

                    return false;
                    }

                  public

                  function isMerchantCommission($merchant_id = '')
                    {
                    $stmt = "
    SELECT * FROM
    {{merchant}}
    WHERE
    merchant_id=" . $this->q($merchant_id) . "
    LIMIT 0,1
    ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      /*if ($res[0]['is_commission']==2){
                      return true;
                      }*/
                      if ($res[0]['merchant_type'] == 2 || $res[0]['merchant_type'] == 3)
                        {
                        return true;
                        }
                      }

                    return false;
                    }

                  public

                  function getMerchantCommission($merchant_id = '')
                    {
                    $stmt = "
    SELECT * FROM
    {{merchant}}
    WHERE
    merchant_id=" . $this->q($merchant_id) . "
    LIMIT 0,1
    ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res[0]['percent_commision'];
                      }

                    return false;
                    }

                  public

                  function merchantList2($as_list = true)
                    {
                    $data = '';
                    $stmt = "SELECT * FROM
      {{merchant}}
      WHERE status in ('active')
      AND
      is_commission='2'
      ORDER BY restaurant_name ASC
      ";
                    $data[] = t("All Merchant");
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      if ($as_list == true)
                        {
                        foreach($res as $val)
                          {
                          $data[$val['merchant_id']] = stripslashes($val['restaurant_name']);
                          }

                        return $data;
                        }
                        else return $res;
                      }

                    return false;
                    }

                  public

                  function getTotalCommission()
                    {
                    $total_commission_status = Yii::app()->functions->getOptionAdmin('total_commission_status');
                    if (!empty($total_commission_status))
                      {
                      $total_commission_status = json_decode($total_commission_status);
                      }
                      else
                      {
                      $total_commission_status = array(
                        'paid'
                      );
                      }

                    $status = '';
                    if (is_array($total_commission_status) && count($total_commission_status) >= 1)
                      {
                      foreach($total_commission_status as $val)
                        {
                        $status.= "'$val',";
                        }

                      $status = substr($status, 0, -1);
                      }
                      else $status = "'paid'";
                    $and = '';
                    if (Yii::app()->functions->getOptionAdmin('admin_exclude_cod_balance') == 2)
                      {
                      $and = " AND payment_type NOT IN ('cod','pyr','ccr')";
                      }

                    $stmt = "SELECT sum(total_commission) as total_commission
      FROM
      {{order}}
      WHERE status IN ($status)
      $and
      ";

                    // dump($stmt);

                    if ($res = $this->db_ext->rst($stmt))
                      {
                      if ($res[0]['total_commission'] == "")
                        {
                        return 0;
                        }

                      return $res[0]['total_commission'];
                      }

                    return false;
                    }

                  public

                  function getTotalCommissionToday()
                    {
                    $total_commission_status = Yii::app()->functions->getOptionAdmin('total_commission_status');
                    if (!empty($total_commission_status))
                      {
                      $total_commission_status = json_decode($total_commission_status);
                      }
                      else
                      {
                      $total_commission_status = array(
                        'paid'
                      );
                      }

                    $status = '';
                    if (is_array($total_commission_status) && count($total_commission_status) >= 1)
                      {
                      foreach($total_commission_status as $val)
                        {
                        $status.= "'$val',";
                        }

                      $status = substr($status, 0, -1);
                      }
                      else $status = "'paid'";
                    $start_date = date("Y-m-d");
                    $end_date = date("Y-m-d");
                    $and = " AND date_created BETWEEN  '" . $start_date . " 00:00:00' AND 
                  '" . $end_date . " 23:59:00'
           ";
                    if (Yii::app()->functions->getOptionAdmin('admin_exclude_cod_balance') == 2)
                      {
                      $and.= " AND payment_type NOT IN ('cod','pyr','ccr')";
                      }

                    $stmt = "SELECT sum(total_commission) as total_commission
      FROM
      {{order}}
      WHERE status IN ($status)     
      $and
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      if ($res[0]['total_commission'] == "")
                        {
                        return 0;
                        }

                      return $res[0]['total_commission'];
                      }

                    return false;
                    }

                  public

                  function getTotalCommissionLast()
                    {
                    $total_commission_status = Yii::app()->functions->getOptionAdmin('total_commission_status');
                    if (!empty($total_commission_status))
                      {
                      $total_commission_status = json_decode($total_commission_status);
                      }
                      else
                      {
                      $total_commission_status = array(
                        'paid'
                      );
                      }

                    $status = '';
                    if (is_array($total_commission_status) && count($total_commission_status) >= 1)
                      {
                      foreach($total_commission_status as $val)
                        {
                        $status.= "'$val',";
                        }

                      $status = substr($status, 0, -1);
                      }
                      else $status = "'paid'";
                    $end_date = date("Y-m-d");
                    $start_date = date('Y-m-d', strtotime('-30 days'));
                    $and = " AND date_created BETWEEN  '" . $start_date . " 00:00:00' AND 
                  '" . $end_date . " 23:59:00'
           ";
                    if (Yii::app()->functions->getOptionAdmin('admin_exclude_cod_balance') == 2)
                      {
                      $and.= " AND payment_type NOT IN ('cod','pyr','ccr')";
                      }

                    $stmt = "SELECT sum(total_commission) as total_commission
      FROM
      {{order}}
      WHERE status IN ($status)     
      $and
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      if ($res[0]['total_commission'] == "")
                        {
                        return 0;
                        }

                      return $res[0]['total_commission'];
                      }

                    return false;
                    }

                  public

                  function seo_friendly_url($string)
                    {
                    $string = str_replace(array(
                      '[\', \']'
                    ) , '', $string);
                    $string = preg_replace('/\[.*\]/U', '', $string);
                    $string = preg_replace('/&(amp;)?#?[a-z0-9]+;/i', '-', $string);
                    $string = htmlentities($string, ENT_COMPAT, 'utf-8');
                    $string = preg_replace('/&([a-z])(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo);/i', '\\1', $string);
                    $string = preg_replace(array(
                      '/[^a-z0-9]/i',
                      '/[-]+/'
                    ) , '-', $string);
                    return strtolower(trim($string, '-'));
                    }

                  public

                  function getMerchantBalance($merchant_id = '')
                    {
                    $total_commission_status = Yii::app()->functions->getOptionAdmin('total_commission_status');
                    if (!empty($total_commission_status))
                      {
                      $total_commission_status = json_decode($total_commission_status);
                      }
                      else
                      {
                      $total_commission_status = array(
                        'paid'
                      );
                      }

                    $status = '';
                    if (is_array($total_commission_status) && count($total_commission_status) >= 1)
                      {
                      foreach($total_commission_status as $val)
                        {
                        $status.= "'$val',";
                        }

                      $status = substr($status, 0, -1);
                      }
                      else $status = "'paid'";
                    $include_merchant_cod = Yii::app()->functions->getOptionAdmin('admin_include_merchant_cod');

                    // dump($include_merchant_cod);

                    $and_cash = '';
                    if ($include_merchant_cod != "yes")
                      {
                      $and_cash = " AND payment_type NOT IN ('cod','pyr','ccr','ocr') ";
                      }

                    $stmt = "SELECT
      sum(a.merchant_earnings) as merchant_earnings,
      (
      select sum(amount) from
      {{withdrawal}}
      where
      merchant_id=a.merchant_id
      and status IN ('pending','paid','processing','approved')
      ) as total_payout
      FROM
      {{order}} a
      WHERE status IN ($status)
      AND merchant_id=" . Yii::app()->functions->q($merchant_id) . "
      $and_cash
      ";

                    // dump($stmt);

                    if ($res = $this->db_ext->rst($stmt))
                      {
                      if ($res[0]['merchant_earnings'] == "")
                        {
                        return 0;
                        }

                      return $res[0]['merchant_earnings'] - $res[0]['total_payout'];
                      }

                    return false;
                    }

                  public

                  function getMerchantBalanceThisMonth($merchant_id = '')
                    {
                    $include_merchant_cod = Yii::app()->functions->getOptionAdmin('admin_include_merchant_cod');
                    $and_cash = '';
                    if ($include_merchant_cod != "yes")
                      {
                      $and_cash = " AND payment_type NOT IN ('cod','pyr','ccr','ocr') ";
                      }

                    $status = $this->getCommissionOrderStats();
                    $query_date = date("Y-m-d");
                    $start_date = date('Y-m-01', strtotime($query_date));
                    $end_date = date('Y-m-t', strtotime($query_date));
                    $and = " AND date_created BETWEEN  '" . $start_date . " 00:00:00' AND 
                '" . $end_date . " 23:59:00'
         ";
                    $stmt = "SELECT sum(total_commission) as total_commission,
      sum(total_w_tax) as total_w_tax,
      count(*) as total_order
      FROM
      {{order}}
      WHERE status IN ($status)
      AND merchant_id=" . Yii::app()->functions->q($merchant_id) . "
      $and
      $and_cash
      ";

                    // dump($stmt);

                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getMerchantTotalSales($merchant_id = '')
                    {
                    $include_merchant_cod = Yii::app()->functions->getOptionAdmin('admin_include_merchant_cod');
                    $and_cash = '';
                    if ($include_merchant_cod != "yes")
                      {
                      $and_cash = " AND payment_type NOT IN ('cod','pyr','ccr','ocr') ";
                      }

                    $status = $this->getCommissionOrderStats();
                    $stmt = "SELECT 
      sum(total_w_tax) as total_w_tax,
      count(*) as total_order
      FROM
      {{order}}
      WHERE status IN ($status)
      AND merchant_id=" . Yii::app()->functions->q($merchant_id) . "      
      $and_cash
      ";

                    // dump($stmt);

                    if ($res = $this->db_ext->rst($stmt))
                      {

                      // dump($res);

                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getCommissionOrderStats()
                    {
                    $total_commission_status = Yii::app()->functions->getOptionAdmin('total_commission_status');
                    if (!empty($total_commission_status))
                      {
                      $total_commission_status = json_decode($total_commission_status);
                      }
                      else
                      {
                      $total_commission_status = array(
                        'paid'
                      );
                      }

                    $status = '';
                    if (is_array($total_commission_status) && count($total_commission_status) >= 1)
                      {
                      foreach($total_commission_status as $val)
                        {
                        $status.= "'$val',";
                        }

                      $status = substr($status, 0, -1);
                      }
                      else $status = "'paid'";
                    return $status;
                    }

                  public

                  function getCommissionOrderStatsArray()
                    {
                    $total_commission_status = Yii::app()->functions->getOptionAdmin('total_commission_status');
                    if (!empty($total_commission_status))
                      {
                      $total_commission_status = json_decode($total_commission_status);
                      }
                      else
                      {
                      $total_commission_status = array(
                        'paid'
                      );
                      }

                    /*$status='';
                    if (is_array($total_commission_status) && count($total_commission_status)>=1){
                    foreach ($total_commission_status as $val) {
                    $status.="'$val',";
                    }

                    $status=substr($status,0,-1);
                    } else $status="'paid'";*/
                    return $total_commission_status;
                    }

                  public

                  function getLastTwoMonths()
                    {
                    $a = date("F Y");
                    $b = date("F Y", strtotime("-1 Months"));
                    $c = date("F Y", strtotime("-2 Months"));
                    return array(
                      date("Y-m-d") => $a,
                      date("Y-m-d", strtotime("-1 Months")) => $b,
                      date("Y-m-d", strtotime("-2 Months")) => $c
                    );
                    }

                  public

                  function getIngredients($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{ingredients}}
      WHERE
      ingredients_id='" . $id . "'
      LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getIngredientsList($merchant_id = '')
                    {
                    $data_feed = '';
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{ingredients}}
      WHERE
      merchant_id= " . FunctionsV3::q($merchant_id) . "
      AND status IN ('publish')
      ORDER BY sequence ASC     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      if ($this->data == "list")
                        {
                        foreach($res as $val)
                          {
                          $data_feed[$val['ingredients_id']] = $val['ingredients_name'];
                          }

                        return $data_feed;
                        }
                        else return $res;
                      }

                    return false;
                    }

                  public

                  function ingredientsToArray($json_data = '')
                  {
                    $data = '';
                    $json_data = !empty($json_data) ? json_decode($json_data) : false;
                    $cooking_ref = $this->getIngredientsAll();
                    
                    if ($json_data != false)
                    {
                      foreach($json_data as $cooking_id)
                      {
                        if (array_key_exists($cooking_id, (array)$cooking_ref))
                        {
                          $data[$cooking_id] = $cooking_ref[$cooking_id];
                        }
                      }
                      return $data;
                    }
                    return false;
                  }

                  

                  public function getIngredientsAll()
                  {
                    $data_feed = '';
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM {{ingredients}} WHERE status IN ('publish')  ORDER BY sequence ASC";
                    
                    if ($res = $DbExt->rst($stmt))
                    {
                      if ($this->data == "list")
                      {
                        foreach($res as $val)
                        {
                          $data_feed[$val['ingredients_id']] = $val['ingredients_name'];
                        }
                        return $data_feed;
                      }
                      else return $res;
                    }
                    return false;
                  }

                  public function payoutRequest($payment_method = '', $data = '')
                  {
                    $token = md5($this->generateRandomKey());
                    $wd_days_process = Yii::app()->functions->getOptionAdmin("wd_days_process");

                    // if (empty($wd_days_process)){

                    if (!is_numeric($wd_days_process))
                      {
                      $wd_days_process = 5;
                      }

                    $process_date = date("Y-m-d", strtotime(" +$wd_days_process days"));
                    switch ($payment_method)
                      {
                    case "paypal":
                      $params = array(
                        'merchant_id' => $this->getMerchantID() ,
                        'payment_type' => $data['payment_type'],
                        'payment_method' => $data['payment_method'],
                        'amount' => $data['amount'],
                        'currency_code' => adminCurrencyCode() ,
                        'date_created' => FunctionsV3::dateNow() ,
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'account' => $data['account'],
                        'date_to_process' => $process_date,
                        'current_balance' => $data['current_balance'],
                        'balance' => $data['current_balance'] - $data['amount'],
                        'date_to_process' => $process_date,
                        'withdrawal_token' => $token
                      );
                      if ($this->db_ext->insertData("{{withdrawal}}", $params))
                        {

                        // return Yii::app()->db->getLastInsertID();

                        return array(
                          'id' => Yii::app()->db->getLastInsertID() ,
                          'token' => $token
                        );
                        }

                      break;

                    case "bank":
                      $wd_bank_fields = yii::app()->functions->getOptionAdmin('wd_bank_fields');
                      $mtid = Yii::app()->functions->getMerchantID();
                      $params = array(
                        'merchant_id' => $this->getMerchantID() ,
                        'payment_type' => $data['payment_type'],
                        'payment_method' => $data['payment_method'],
                        'amount' => $data['amount'],
                        'currency_code' => adminCurrencyCode() ,
                        'date_created' => FunctionsV3::dateNow() ,
                        'ip_address' => $_SERVER['REMOTE_ADDR'],
                        'account_name' => $data['account_name'],
                        'bank_account_number' => $data['bank_account_number'],
                        'swift_code' => $data['swift_code'],
                        'bank_name' => isset($data['bank_name']) ? $data['bank_name'] : '',
                        'bank_branch' => isset($data['bank_branch']) ? $data['bank_branch'] : '',
                        'bank_country' => isset($data['bank_country']) ? $data['bank_country'] : '',
                        'date_to_process' => $process_date,
                        'current_balance' => $data['current_balance'],
                        'balance' => $data['current_balance'] - $data['amount'],
                        'date_to_process' => $process_date,
                        'withdrawal_token' => $token
                      );
                      if (!empty($wd_bank_fields))
                        {
                        $params['bank_type'] = $wd_bank_fields;
                        }

                      if (isset($data['default_account_bank']))
                        {
                        if ($data['default_account_bank'] == 2)
                          {
                          Yii::app()->functions->updateOption("merchant_payout_bank_account", json_encode($params) , $this->getMerchantID());
                          }
                        }

                      if ($this->db_ext->insertData("{{withdrawal}}", $params))
                        {

                        // return Yii::app()->db->getLastInsertID();

                        return array(
                          'id' => Yii::app()->db->getLastInsertID() ,
                          'token' => $token
                        );
                        }

                      break;

                    default:
                      break;
                      }

                    return true;
                    }

                  public

                  function getWithdrawalInformation($id = '')
                    {
                    $stmt = "SELECT * FROM
      {{withdrawal}}
      WHERE
      withdrawal_id=" . $this->q($id) . "
      LIMIT 0,1
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getWithdrawalInformationByToken($token = '')
                    {
                    $stmt = "SELECT * FROM
      {{withdrawal}}
      WHERE
      withdrawal_token=" . $this->q($token) . "
      LIMIT 0,1
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getMerchantWithdrawal($merchant_id = '', $status = '')
                    {
                    $and = "";
                    $temp_status = '';
                    if (is_array($status) && count($status) >= 1)
                      {
                      foreach($status as $val)
                        {
                        $temp_status.= "'$val',";
                        }

                      $temp_status = substr($temp_status, 0, -1);
                      $and = " AND status IN ($temp_status) ";
                      }

                    $stmt = "SELECT * FROM
      {{withdrawal}}
      WHERE
      merchant_id=" . $this->q($merchant_id) . "
      $and
      ORDER BY withdrawal_id DESC     
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function getMerchantFailedWithdrawal($merchant_id = '')
                    {
                    $and = "AND status NOT IN ('paid','pending','approved')";
                    $stmt = "SELECT * FROM
      {{withdrawal}}
      WHERE
      merchant_id=" . $this->q($merchant_id) . "
      $and
      ORDER BY withdrawal_id DESC     
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function withdrawalStatus()
                    {
                    return array(
                      'pending' => t("pending") ,
                      'paid' => t("paid") ,
                      'cancel' => t("cancel") ,
                      'reversal' => t("reversal") ,
                      'denied' => t("denied") ,
                      'processing' => t("processing")
                    );
                    }

                  public

                  function displayDate($date_to_format = '')
                    {
                    if ($date_to_format == "")
                      {
                      return '';
                      }
                      else
                      {
                      $date = date('M d,Y G:i:s', strtotime($date_to_format));
                      $date = Yii::app()->functions->translateDate($date);
                      return $date;
                      }
                    }

                  public

                  function getPaypalConnectionWithdrawal()
                    {
                    $paypal_mode = yii::app()->functions->getOptionAdmin('wd_paypal_mode');
                    $paypal_mode = strtolower($paypal_mode);
                    $paypal_con = array();
                    if ($paypal_mode == "sandbox")
                      {
                      $paypal_con['mode'] = "sandbox";
                      $paypal_con['sandbox']['paypal_nvp'] = 'https://api-3t.sandbox.paypal.com/nvp';
                      $paypal_con['sandbox']['paypal_web'] = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
                      $paypal_con['sandbox']['user'] = yii::app()->functions->getOptionAdmin('wd_paypal_mode_user');
                      $paypal_con['sandbox']['psw'] = yii::app()->functions->getOptionAdmin('wd_paypal_mode_pass');
                      $paypal_con['sandbox']['signature'] = yii::app()->functions->getOptionAdmin('wd_paypal_mode_signature');
                      $paypal_con['sandbox']['version'] = '61.0';
                      $paypal_con['sandbox']['action'] = 'Sale';
                      }
                      else
                      {
                      $paypal_con['mode'] = "live";
                      $paypal_con['live']['paypal_nvp'] = 'https://api-3t.paypal.com/nvp';
                      $paypal_con['live']['paypal_web'] = 'https://www.paypal.com/cgi-bin/webscr';
                      $paypal_con['live']['user'] = yii::app()->functions->getOptionAdmin('wd_paypal_mode_user');
                      $paypal_con['live']['psw'] = yii::app()->functions->getOptionAdmin('wd_paypal_mode_pass');
                      $paypal_con['live']['signature'] = yii::app()->functions->getOptionAdmin('wd_paypal_mode_signature');
                      $paypal_con['live']['version'] = '61.0';
                      $paypal_con['live']['action'] = 'Sale';
                      }

                    return $paypal_con;
                    }

                  function dateDifference($start, $end)
                    {
                    $uts['start'] = strtotime($start);
                    $uts['end'] = strtotime($end);
                    if ($uts['start'] !== - 1 && $uts['end'] !== - 1)
                      {
                      if ($uts['end'] >= $uts['start'])
                        {
                        $diff = $uts['end'] - $uts['start'];
                        if ($days = intval((floor($diff / 86400)))) $diff = $diff % 86400;
                        if ($hours = intval((floor($diff / 3600)))) $diff = $diff % 3600;
                        if ($minutes = intval((floor($diff / 60)))) $diff = $diff % 60;
                        $diff = intval($diff);
                        return (array(
                          'days' => $days,
                          'hours' => $hours,
                          'minutes' => $minutes,
                          'seconds' => $diff
                        ));
                        }
                        else
                        {
                        return false;
                        }
                      }
                      else
                      {
                      return false;
                      }

                    return (false);
                    }

                  public

                  function validateMerchantUserFromMerchantUser($username = '', $email = '', $id = '')
                    {
                    $and = "";
                    $msg = '';
                    $stmt1 = "SELECT * FROM
      {{merchant_user}}
      WHERE
      username=" . $this->q($username) . "
      $and
      LIMIT 0,1
      ";
                    if ($res1 = $this->db_ext->rst($stmt1))
                      {
                      $msg = t("Username already exist");
                      }

                    $stmt1 = "SELECT * FROM
      {{merchant_user}}
      WHERE
      contact_email=" . $this->q($email) . "
      $and
      LIMIT 0,1
      ";
                    if ($res1 = $this->db_ext->rst($stmt1))
                      {
                      $msg = t("Email address already exist");
                      }

                    if (empty($msg))
                      {
                      return false;
                      }

                    return $msg;
                    }

                  public

                  function merchantList3($as_list = true, $with_select = false)
                    {
                    $data = '';
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{merchant}}      
      ORDER BY restaurant_name ASC
      ";
                    if ($with_select)
                      {

                      // $data[]=t("Please select");

                      $data[] = t("All Merchant");
                      }

                    if ($res = $DbExt->rst($stmt))
                      {
                      if ($as_list == true)
                        {
                        foreach($res as $val)
                          {
                          $data[$val['merchant_id']] = ucwords($val['restaurant_name']);
                          }

                        return $data;
                        }
                        else return $res;
                      }

                    return false;
                    }

                  public

                  function getBankDepositInstruction()
                    {
                    $sender = $this->getOptionAdmin("admin_deposit_sender");
                    $subject = $this->getOptionAdmin("admin_deposit_subject");
                    $content = $this->getOptionAdmin("admin_deposit_instructions");
                    return array(
                      'sender' => $sender,
                      'subject' => $subject,
                      'content' => $content
                    );
                    }

                  public

                  function getMerchantFaxCredit($merchant_id = '')
                    {
                    $stats = Yii::app()->functions->getOptionAdmin('fax_user_admin_credit');
                    if ($stats == "2")
                      {
                      return 1;
                      }

                    $stmt = "
      SELECT SUM(fax_limit) as total_credits,
      (
        select count(*) as total_send
         from
        {{fax_broadcast}}
         where
         merchant_id=" . Yii::app()->db->quoteValue($merchant_id) . "     
         and         
         status in ('success')
      ) as total_send
      
      FROM {{fax_package_trans}}
      WHERE
      merchant_id=" . Yii::app()->db->quoteValue($merchant_id) . "
      AND
      status in ('paid')
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res[0]['total_credits'] - $res[0]['total_send'];
                      }

                    return 0;
                    }

                  public

                  function sendFax($merchant_id = '', $order_id = '')
                    {
                    $enabled = $this->getOption('fax_merchant_enabled', $merchant_id);
                    if ($enabled == 2)
                      {
                      $params = array(
                        'merchant_id' => $merchant_id,
                        'faxno' => $this->getOption('fax_merchant_number', $merchant_id) ,
                        'recipname' => $this->getOption('fax_merchant_recipient', $merchant_id) ,
                        'faxurl' => websiteUrl() . "/store/fax/?id=$order_id",
                        'date_created' => FunctionsV3::dateNow() ,
                        'ip_address' => $_SERVER['REMOTE_ADDR']
                      );
                      $this->db_ext->insertData("{{fax_broadcast}}", $params);
                      }
                    }

                  public

                  function getFaxJobId($jobid = '')
                    {
                    $stmt = "SELECT * FROM
      {{fax_broadcast}}
      WHERE
      jobid=" . $this->q($jobid) . "
      LIMIT 0,1
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function validateAdminSession()
                    {
                    $this->has_session = false;
                    if (isset($_SESSION['kr_user_session']))
                      {
                      $allowed = $this->getOptionAdmin('website_admin_mutiple_login');
                      if ($allowed == "")
                        {
                        if (empty($_SESSION['kr_user_session']))
                          {
                          return false;
                          }

                        return true;
                        }

                      $admin_id = $this->getAdminId();
                      $kr_user_session = $_SESSION['kr_user_session'];
                      $stmt = "SELECT session_token
        FROM {{admin_user}}
        WHERE
        admin_id=" . $this->q($admin_id) . "
        LIMIT 0,1
        ";
                      if ($res = $this->db_ext->rst($stmt))
                        {
                        if ($kr_user_session == $res[0]['session_token'])
                          {
                          return true;
                          }

                        $this->has_session = true;
                        }
                      }

                    return false;
                    }

                  public

                  function validateMerchantSession()
                    {
                    $this->has_session = false;
                    if (isset($_SESSION['kr_merchant_user_session']))
                      {
                      $merchant_id = $this->getMerchantID();
                      $session = $_SESSION['kr_merchant_user_session'];
                      $allowed = $this->getOptionAdmin('website_merchant_mutiple_login');
                      if ($allowed == "")
                        {
                        if (empty($_SESSION['kr_merchant_user_session']))
                          {
                          return false;
                          }

                        return true;
                        }

                      if ($_SESSION['kr_merchant_user_type'] == "admin")
                        {
                                        $stmt = "SELECT session_token
                          FROM {{merchant}}
                          WHERE
                          merchant_id=" . $this->q($merchant_id) . "
                          LIMIT 0,1
                          ";
                        }
                        else
                        {
                        $merchant_user_id = '';
                        $user_info = json_decode($_SESSION['kr_merchant_user'], true);
                        if (is_array($user_info) && count($user_info) >= 1)
                          {
                          $merchant_user_id = $user_info[0]['merchant_user_id'];
                          }

                        $stmt = "SELECT session_token
                      FROM {{merchant_user}}
                      WHERE
                      merchant_user_id=" . $this->q($merchant_user_id) . "
                      LIMIT 0,1
                      ";
                        }

                      if ($res = $this->db_ext->rst($stmt))
                        {
                        if ($session == $res[0]['session_token'])
                          {
                          return true;
                          }

                        $this->has_session = true;
                        }
                      }

                    return false;
                    }

                  public

                  function getShippingRates($mtid = '')
                    {
                    $stmt = "SELECT * FROM
      {{shipping_rate}}
      WHERE
      merchant_id=" . Yii::app()->functions->q($mtid) . "
      ORDER BY id ASC
      ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  public

                  function isMerchantOpenTimes($merchant_id = '', $full_booking_day = '', $booking_time = '')
                    {
                    $business_hours = Yii::app()->functions->getBusinnesHours($merchant_id);

                    // dump($business_hours);

                    /*dump($merchant_id);
                    dump($full_booking_day);
                    dump($booking_time);*/
                    if (is_array($business_hours) && count($business_hours) >= 1)
                      {
                      if (!array_key_exists($full_booking_day, $business_hours))
                        {
                        return false;
                        }
                        else
                        {
                        if (!empty($booking_time))
                          {
                          if (array_key_exists($full_booking_day, $business_hours))
                            {
                            $selected_date = $business_hours[$full_booking_day];

                            // dump($selected_date);

                            $temp_selected = explode(",", $selected_date);

                            // dump($temp_selected);

                            if (is_array($temp_selected) && count($temp_selected) >= 1)
                              {
                              if (empty($temp_selected[0]))
                                {
                                if (!empty($temp_selected[1]))
                                  {
                                  $temp_selected[0] = $temp_selected[1];
                                  }
                                }
                              }

                            $selected_date = explode("-", $temp_selected[0]);

                            // dump($selected_date);

                            $t1 = trim($selected_date[0]);
                            $t2 = trim($selected_date[1]);
                            if (!Yii::app()->functions->checkBetweenTime($booking_time, $t1, $t2))
                              {
                              if (isset($selected_date[1]))
                                {
                                if (!isset($temp_selected[1]))
                                  {
                                  $temp_selected[1] = '';
                                  }

                                $selected_date = explode("-", $temp_selected[1]);
                                if (!isset($selected_date[1]))
                                  {
                                  $selected_date[1] = '';
                                  }

                                $t1 = trim($selected_date[0]);
                                $t2 = trim($selected_date[1]);
                                if (Yii::app()->functions->checkBetweenTime($booking_time, $t1, $t2))
                                  {
                                  return true;
                                  }
                                }

                              return false;
                              }
                            }
                          }
                        }
                      }

                    return true;
                    }

                  public

                  function checkBetweenTime($current_time = '', $sunrise = '', $sunset = '')
                    {
                    /*refference http://stackoverflow.com/questions/15911312/how-to-check-if-time-is-between-two-times-in-php*/
                    /*$current_time = "09:55 AM";
                    $sunrise = "09:00 AM";
                    $sunset = "07:30 PM";*/
                    /*dump($current_time);
                    dump($sunrise);
                    dump($sunset);*/
                    $date1 = DateTime::createFromFormat('H:i a', $current_time);
                    $date2 = DateTime::createFromFormat('H:i a', $sunrise);
                    $date3 = DateTime::createFromFormat('H:i a', $sunset);
                    if ($date1 >= $date2 && $date1 <= $date3)
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function prettyLink($link = '')
                    {
                    if (!preg_match("/http/i", $link))
                      {
                      $link = "http://" . $link;
                      }

                    return $link;
                    }

                  public

                  function getMerchantCommissionDetails($merchant_id = '')
                    {
                    $stmt = "
    SELECT * FROM
    {{merchant}}
    WHERE
    merchant_id=" . $this->q($merchant_id) . "
    LIMIT 0,1
    ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return array(
                        'is_commission' => $res[0]['is_commission'],
                        'commision_type' => $res[0]['commision_type'],
                        'percent_commision' => $res[0]['percent_commision']
                      );
                      }

                    return false;
                    }

                  public

                  function FormatDateTime($date = '', $time = true)
                    {
                    if ($date == "0000-00-00")
                      {
                      return;
                      }

                    if ($date == "0000-00-00 00:00:00")
                      {
                      return;
                      }

                    if (!empty($date))
                      {
                      $date_f = Yii::app()->functions->getOptionAdmin("website_date_format");
                      $time_f = Yii::app()->functions->getOptionAdmin("website_time_format");
                      if (!empty($date_f))
                        {
                        if ($time == true)
                          {
                          $date_ouput = date("$date_f $time_f", strtotime($date));
                          }
                          else $date_ouput = date("$date_f", strtotime($date));
                        return $this->translateDate($date_ouput);
                        }
                        else
                        {
                        if ($time == true)
                          {
                          $date_ouput = date('M d,Y G:i:s', strtotime($date));
                          }
                          else $date_ouput = date('M d,Y', strtotime($date));
                        return $this->translateDate($date_ouput);
                        }
                      }

                    return false;
                    }

                  public  function timeFormat($time = '', $is_display = false)
                    {
                    if (empty($time))
                      {
                      return false;
                      }

                    $time_format = Yii::app()->functions->getOptionAdmin("website_time_picker_format");

                    // dump($time_format);

                    switch ($time_format)
                      {
                    case "12":
                      if ($is_display == true)
                        {
                        return date("g:i A", strtotime($time));
                        }
                        else return date("G:i", strtotime($time));
                      break;

                    default:
                      if ($is_display == true)
                        {
                        return date("G:i", strtotime($time));
                        }
                        else return date("G:i", strtotime($time));
                      break;
                      }

                    return $time;
                    }

                  public

                  function sendVerificationCode($mobile = '', $code = '')
                    {
                    $msg = t("Your verification code is") . " " . $code;
                    if ($res = $this->sendSMS($mobile, $msg))
                      {
                      $params = array(
                        'contact_phone' => $mobile,
                        'sms_message' => $msg,
                        'status' => isset($res['msg']) ? $res['msg'] : '',
                        'gateway_response' => isset($res['raw']) ? $res['raw'] : '',
                        'gateway' => $res['sms_provider'],
                        'date_created' => FunctionsV3::dateNow() ,
                        'ip_address' => $_SERVER['REMOTE_ADDR']
                      );
                      $DbExt = new DbExt;
                      $DbExt->insertData("{{sms_broadcast_details}}", $params);
                      return true;
                      }

                    return false;
                    }

                  public  function getCategoryList2($merchant_id = '', $food_name = '')
                    {
                    $data_feed = '';
                    $and = '';
                    $category_ids = '';
                    if (!empty($food_name))
                      {
                      $stmt_sub = " SELECT category FROM {{item}} WHERE item_name LIKE '%$food_name%' AND merchant_id=" . FunctionsV3::q($merchant_id) . "";
                      $DbExt = new DbExt;
                      if ($res = $DbExt->rst($stmt_sub))
                        {
                        foreach($res as $val)
                          {
                          $t = json_decode($val['category']);
                          if (is_array($t) && count($t) >= 1)
                            {
                            foreach($t as $tval)
                              {
                              $category_ids.= "'$tval',";
                              }
                            }
                          }
                        }
                      }

                    if (!empty($category_ids))
                      {
                      $category_ids = substr($category_ids, 0, -1);
                      $and = " AND cat_id IN ($category_ids) ";
                      }

                    $stmt = "
    SELECT * FROM
    {{category}}
    WHERE 
    merchant_id= " . FunctionsV3::q($merchant_id) . "
    AND status in ('publish','published')
    $and
    ORDER BY sequence ASC
    ";

                    // dump($stmt);

                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['cat_id']] = array(
                            'category_name' => $val['category_name'],
                            'category_description' => $val['category_description'],
                            'dish' => $val['dish'],
                            'category_name_trans' => $val['category_name_trans'],
                            'category_description_trans' => $val['category_description_trans'],
                            'photo' => $val['photo']
                          );
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  /** NEW CODE ADDED FOR VERSION 2.1.1*/
                  public

                  function AA($tag = '')
                    {
                    if ($access = $this->AAccess())
                      {
                      $tag = strtolower($tag);
                      $access = array_map('strtolower', $access);
                      if (in_array($tag, (array)$access))
                        {
                        return true;
                        }
                      }

                    return false;
                    }

                  public

                  function AAccess()
                    {
                    $info = $this->getAdminInfo();
                    if (is_object($info))
                      {
                      $access = !empty($info->user_access) ? json_decode($info->user_access) : false;
                      if ($access != false)
                        {
                        return $access;
                        }
                      }

                    return false;
                    }

                  public function AAmenuList()
                    {
                    $menu_list = array();
                    $menu = $this->adminMenu();
                    foreach($menu['items'] as $val)
                      {
                      $menu_list[] = $val['tag'];
                      if (isset($val['items']))
                        {
                        if (is_array($val['items']) && count($val['items']) >= 1)
                          {
                          foreach($val['items'] as $sub_val)
                            {
                            $menu_list[] = $sub_val['tag'];
                            }
                          }
                        }
                      }

                    return $menu_list;
                    }

                  public

                  function GetDish($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
    {{dishes}}
    WHERE
    dish_id= " . FunctionsV3::q($id) . "
    LIMIT 0,1
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function GetDishList()
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM {{dishes}} WHERE status IN ('publish','published') ORDER BY dish_name ASC ";
                    if ($res = $DbExt->rst($stmt)){
                      return $res;
                      }
                    return false;
                    }

                  public

                  function getVoucherCodeByIdNew($voucher_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT a.*,
              (
              select count(*)
              from
              {{order}}
              where
              voucher_code=a.voucher_name
              ) as found
              FROM
             {{voucher_new}} a
             WHERE
             voucher_id= " . FunctionsV3::q($voucher_id) . "      
             LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getVoucherCodeNew($voucher_code = '', $merchant_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "
      SELECT a.*,
      (
      select count(*) from
      {{order}}
      where
      voucher_code=" . $this->q($voucher_code) . "
      and
      client_id=" . FunctionsV3::q($this->getClientId()) . "    
      LIMIT 0,1
      ) as found,
      
      (
      select count(*) from
      {{order}}
      where
      voucher_code=" . $this->q($voucher_code) . "      
      LIMIT 0,1
      ) as number_used    
      
      FROM
      {{voucher_new}} a
      WHERE
      voucher_name=" . $this->q($voucher_code) . "
      AND
      merchant_id=" . $this->q($merchant_id) . "
      AND status IN ('publish','published')
      LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getVoucherCodeAdmin($voucher_code = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "
                      SELECT a.*,
                      (
                      select count(*) from
                      {{order}}
                      where
                      voucher_code=" . $this->q($voucher_code) . "
                      and
                      client_id=" . $this->q($this->getClientId()) . "      
                      LIMIT 0,1
                      ) as found,
                      
                      (
                      select count(*) from
                      {{order}}
                      where
                      voucher_code=" . $this->q($voucher_code) . "      
                      LIMIT 0,1
                      ) as number_used      
                      
                      FROM
                      {{voucher_new}} a
                      WHERE
                      voucher_name=" . $this->q($voucher_code) . "
                      AND
                      voucher_owner='admin'
                      AND status IN ('publish','published')
                      LIMIT 0,1
                      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                   public function getTableDataName($floor_id = '',$table_id='')
                    {
                      $table_data='';
                      $db_ext = new DbExt;
                      $stmt   = "SELECT * from mt_floorcategory as FC  join  mt_floordata as FD on FC.floor_id = FD.floor_category_id  where FC.floor_id=".$floor_id." AND FC.status='publish' LIMIT 0,1";
                      if($res = $db_ext->rst($stmt)){
                        $TableDataName = json_decode($res[0]['floor_json_details']);
                        foreach($TableDataName as $val){
                          if($table_id == $val->table_id){
                            $table_data['table_id']   = $val->table_id;
                            $table_data['floor_id']   = $floor_id;
                            $table_data['floor_name'] = $res[0]['floor_name'];
                            $table_data['table_name'] = $val->table_name;
                            $table_data['table_seat'] = $val->table_seat;
                          }
                        }
                        return $table_data;
                      }
                    return false;
                    }
                  public function getTableName($floor_id = '',$table_id='')
                    {
                      $table_data='';
                      $db_ext = new DbExt;
                      $stmt   = "SELECT * from mt_floorcategory as FC  join  mt_floordata as FD on FC.floor_id = FD.floor_category_id  where FC.floor_id=".$floor_id." AND FC.status='publish' LIMIT 0,1";
                      if($res = $db_ext->rst($stmt)){
                        $TableDataName = json_decode($res[0]['floor_json_details']);
                        foreach($TableDataName as $val){
                          if($table_id == $val->table_id){
                            $table_data['table_id']   = $val->table_id;
                            $table_data['floor_id']   = $floor_id;
                            $table_data['floor_name'] = $res[0]['floor_name'];
                            $table_data['table_name'] = $val->table_name;
                            $table_data['table_seat'] = $val->table_seat;
                          }
                        }
                        return $table_data['table_name'];
                      }
                      return false;
                    }  
                    
                  public function getAddressBookByID($id = '')
                    {
                      $db_ext = new DbExt;
                      $stmt = "SELECT * FROM {{address_book}} WHERE id= " . $this->q($id) . "  LIMIT 0,1";
                      if ($res = $db_ext->rst($stmt))
                        {
                        return $res[0];
                        }
                      return false;
                    }

                  public

                  function hasAddressDefault($client_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT 
             concat(street,' ',city,' ',state,' ',zipcode) as address,
             id,location_name,country_code
             FROM
             {{address_book}}
             WHERE
             client_id= " . $this->q($client_id) . "             
             AND
             as_default ='2'
             LIMIT 0,1
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function showAddressBook()
                    {
                    if (Yii::app()->functions->isClientLogin())
                      {
                      $client_id = Yii::app()->functions->getClientId();
                      if ($res = $this->hasAddressDefault($client_id))
                        {
                        return $res;
                        }
                      }

                    return false;
                    }

                  public

                  function getAddressBookByClient($client_id = '')
                    {
                      $db_ext = new DbExt;
                      $stmt = "SELECT concat(street,' ',city,' ',state,' ',zipcode) as address, id,location_name,country_code FROM {{address_book}} WHERE client_id =" . $this->q($client_id) . "  ORDER BY street ASC";
                      if ($res = $db_ext->rst($stmt))
                        {
                        return $res;
                        }
                      return false;
                    }
                  public

                  function addressBook($client_id = '')
                    {
                    $list = '';
                    if ($res = $this->getAddressBookByClient($client_id))
                      {
                      foreach($res as $val)
                        {
                        $list[$val['id']] = $val['address'] . " " . $this->countryCodeToFull($val['country_code']);
                        }
                      }

                    return $list;
                    }

                  public

                  function getLanguageField()
                    {
                    $lang_list = '';
                    $db_ext = new DbExt;
                    $stmt = "SELECT lang_id,country_code,language_code
       FROM {{languages}} 
       WHERE
       status in ('publish','published')
       ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $lang_list[$val['lang_id']] = $val['language_code'];
                        }
                      }

                    return $lang_list;
                    }

                  public

                  function multipleField()
                    {
                    if (Yii::app()->functions->getOptionAdmin('enabled_multiple_translation') == 2)
                      {
                      return true;
                      }

                    return false;
                    }

                  public

                  function cookingRefToArray2($json_data = '')
                    {
                    $data = '';
                    $json_data = !empty($json_data) ? json_decode($json_data) : false;
                    if ($json_data != false)
                      {
                      foreach($json_data as $cooking_id)
                        {
                        $info = $this->getCookingRef($cooking_id);
                        $data['cooking_name_trans'] = !empty($info['cooking_name_trans']) ? json_decode($info['cooking_name_trans'], true) : '';
                        }

                      return $data;
                      }

                    return false;
                    }

                  public

                  function getSubcategoryTranslation($subcat_id = '')
                    {
                    $db_ext = new DbExt;
                    $stmt = "SELECT subcategory_name_trans,subcategory_description_trans
       FROM {{subcategory}} 
       WHERE
       subcat_id =" . $this->q($subcat_id) . "       
       LIMIT 0,1
       ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      $res = $res[0];
                      if (!empty($res['subcategory_name_trans']))
                        {
                        return json_decode($res['subcategory_name_trans'], true);
                        }
                      }

                    return '';
                    }

                  public

                  function getSizeTranslation($size_name = '', $mt_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{size}}
      WHERE
      size_name=" . $this->q($size_name) . "
      AND 
      merchant_id=" . $this->q($mt_id) . "
      LIMIT 0,1     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $res = $res[0];
                      $t['size_name_trans'] = !empty($res['size_name_trans']) ? json_decode($res['size_name_trans'], true) : '';
                      return $t;
                      }

                    return false;
                    }

                  public

                  function getCookingTranslation($name = '', $mt_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{cooking_ref}}
      WHERE
      cooking_name=" . $this->q($name) . "
      AND 
      merchant_id=" . $this->q($mt_id) . "
      LIMIT 0,1     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $res = $res[0];
                      $t['cooking_name_trans'] = !empty($res['cooking_name_trans']) ? json_decode($res['cooking_name_trans'], true) : '';
                      return $t;
                      }

                    return false;
                    }

                  public

                  function getAddonTranslation($name = '', $mt_id = '')
                    {
                    $stmt = "SELECT * FROM
      {{subcategory_item}}
      WHERE
      sub_item_name=" . $this->q($name) . "
      AND 
      merchant_id=" . $this->q($mt_id) . "
      LIMIT 0,1     
    ";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      $res = $res[0];
                      $t['sub_item_name_trans'] = !empty($res['sub_item_name_trans']) ? json_decode($res['sub_item_name_trans'], true) : '';
                      return $t;
                      }

                    return false;
                    }

                  public

                  function geoCoding($lat = '', $lng = '')
                    {
                    $protocol = isset($_SERVER["https"]) ? 'https' : 'http';
                    if ($protocol == "http")
                      {
                      $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=" . $lat . "," . $lng . "&sensor=true";
                      }
                      else $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=" . $lat . "," . $lng . "&sensor=true";
                    $google_geo_api_key = getOptionA('google_geo_api_key');
                    if (!empty($google_geo_api_key))
                      {
                      $url = $url . "&key=" . urlencode($google_geo_api_key);
                      }

                    $data = @file_get_contents($url);
                    if (!empty($data))
                      {
                      $result = json_decode($data, true);

                      // dump($result);

                      if (!isset($result['results']))
                        {
                        return false;
                        }

                      if (is_array($result['results']) && count($result['results']) >= 2)
                        {
                        $location = array();
                        foreach($result['results'][0]['address_components'] as $component)
                          {
                          switch ($component['types'])
                            {
                          case in_array('street_number', $component['types']):
                            $location['street_number'] = $component['long_name'];
                            break;

                          case in_array('route', $component['types']):
                            $location['street'] = $component['long_name'];
                            break;

                          case in_array('neighborhood', $component['types']):
                            $location['street2'] = $component['long_name'];
                            break;

                          case in_array('sublocality', $component['types']):
                            $location['sublocality'] = $component['long_name'];
                            break;

                          case in_array('locality', $component['types']):
                            $location['locality'] = $component['long_name'];
                            break;

                          case in_array('administrative_area_level_2', $component['types']):
                            $location['admin_2'] = $component['long_name'];
                            break;

                          case in_array('administrative_area_level_1', $component['types']):
                            $location['admin_1'] = $component['long_name'];
                            break;

                          case in_array('postal_code', $component['types']):
                            $location['postal_code'] = $component['long_name'];
                            break;

                          case in_array('country', $component['types']):
                            $location['country'] = $component['long_name'];
                            $location['country_code'] = $component['short_name'];
                            break;
                            }
                          }

                        return $location;
                        }
                      }

                    return false;
                    }

                  /** END CODE ADDED FOR VERSION 2.1.1*/
                  function categoryItem($item = '')
                    {
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT * FROM
      {{category}} where merchant_id='$mer_id'";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function FloorCategoryDisplay($item = '')
                    {
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT * FROM {{floorcategory}} where merchant_id='$mer_id' AND status = 'publish'";
                    if ($res = $this->db_ext->rst($stmt))
                      {
                      return $res;
                      }
                    }

    function getTable($floor_id = '')
      {
        $mer_id = $this->getMerchantID();
        $stmt = "(SELECT FLD.merchant_id,FLD.floor_category_id,FLD.floor_json_details,KO.order_id,KO.order_status,KO.table_id,KO.waiter_id
                FROM mt_floordata as FLD join mt_kot_order as KO ON KO.floor_id = FLD.floor_category_id where FLD.merchant_id='$mer_id' AND FLD.floor_category_id='$floor_id')";
        if ($res = $this->db_ext->rst($stmt))
          {
            return $res;
          }
        return false;
       }


                  function DeliveryOrderDisplay()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT * FROM {{kot_order}} where merchant_id='$mer_id' and order_type='delivery'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function PickupOrderDisplay()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT * FROM {{kot_order}} where merchant_id='$mer_id' and order_type='pickup'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getcolorkot()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{kot_order}} where merchant_id='$mer_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getgreencolor($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select table_id from {{kot_order}} where merchant_id='$mer_id' and kot_order_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getFreeTable($table_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "delete from {{kot_order}} where merchant_id='$mer_id' and table_id='$table_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  function getAllQtyForIngridents($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select total_qty  from {{ingredients}} where merchant_id='$mer_id' and ingredients_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getkotitemstatus()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select distinct(order_id) from {{kot_item}} where  merchant_id='$mer_id' and  item_status='Ready TO Serve'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $i = 0;
                      foreach($res as $key => $value)
                        {
                        $ar = $value['order_id'];
                        $data[] = $this->ar($ar);

                        // $data['ar']=$ar;

                        }

                      return $data;
                      }
                    }

                  function getkotitemstatus2()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT distinct(order_id) FROM {{kot_item}}  where item_status is null OR item_status='Prepared'  OR item_status='Assign' OR item_status='Accept' OR item_status='Processing'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getwaiterkotitemstatus($waiter_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT distinct(kot_order_id) FROM {{kot_order}}  where waiter_id='$waiter_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function get_kot_item_status()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT distinct(order_id) FROM {{kot_item}}";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function get_waiter_item_status()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT distinct(order_id) FROM {{kot_item}} ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function get_waiter_item_status2($waiter_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT distinct(kot_order_id) FROM {{kot_order}} where waiter_id='$waiter_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getordercompleteorderid()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select distinct(KO.table_id) from {{kot_order}} as KO join {{kot_item}} As KI on KO.kot_order_id=KI.order_id where  KI.merchant_id='$mer_id' and KI.item_status='Prepared'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $i = 0;
                      foreach($res as $key => $value)
                        {
                        $data[] = $value['table_id'];

                        // $data['ar']=$ar;

                        }

                      // print_r($data);

                      return $data;
                      }
                    }

                  function getqty($order_id = '', $item_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt1 = "select sum(qty) as qty,item_id from {{kot_item}} where merchant_id='$mer_id'  and order_id='$order_id' and item_id='$item_id'  and item_status is not null";
                    if ($res1 = $DbExt->rst($stmt1))
                      {
                      return $res1[0];
                      }
                    }

                  function ar($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt1 = "select count(item_id),order_id from {{kot_item}} where merchant_id='$mer_id'  and order_id='$id'";
                    if ($res1 = $DbExt->rst($stmt1))
                      {
                      $i = 0;
                      foreach($res1 as $key => $val)
                        {
                        $data_order = $val;
                        $i++;
                        }
                      }

                    $stmt2 = "select count(item_id),order_id from {{kot_item}} where merchant_id='$mer_id'  and order_id='$id' and item_status='Ready TO Serve' ";
                    $res2 = $DbExt->rst($stmt2);
                    foreach($res2 as $key => $value)
                      {
                      $data2_order = $value;
                      }

                    $result = array_intersect($data_order, $data2_order);
                    return $result;
                    }

                  function getclientidfromtable($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select client_id from {{kot_order}} where merchant_id='$mer_id' and table_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }
                  function getCustomerName($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select first_name,last_name from {{client}} where  client_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }


                  function getorderidfromtable($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select kot_order_id,waiter_id from {{kot_order}} where merchant_id='$mer_id' and table_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  /*
                  function getclientidfrominfo($id='')
                  {
                  $DbExt=new DbExt;
                  $mer_id=$this->getMerchantID();
                  $stmt="select first_name from {{client}} where client_id='$id'";
                  $data=array();
                  $i=0;
                  if($res=$DbExt->rst($stmt))
                  {
                  foreach ($res as $key => $value)
                  {
                  $data[$i]=$value;
                  $i++;
                  }

                  return $data;
                  }
                  }

                  */
                  function getcolorOrder()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{order}} where merchant_id='$mer_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $key => $val)
                        {
                        if ($val['table_id'] == '')
                          {
                          unset($key);
                          }
                          else
                          {
                          $data = $val['table_id'];
                          $stmt2 = "delete  from {{kot_order}} where merchant_id='$mer_id' and table_id='$data'";
                          if ($DbExt->qry($stmt2))
                            {

                            // return $data;

                            }
                          }
                        }
                      }
                    }

                  function getcolorkot2($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{kot_order}} where merchant_id='$mer_id' and $table_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data[] = $val;
                        }

                      return $data;
                      }
                    }

                  function getKotOrder()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{kot_order}} where merchant_id='$mer_id'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $key => $val)
                        {
                          $data[$key]['kot'] = $val;
                          $data[$key]['item'] = $this->getKotItemByOrder($val['kot_order_id']);
                        }

                      return $data;
                      }
                    }
                  function getOrderTable($chef_id= '')
                    {
                      $DbExt = new DbExt;
                      $mer_id = $this->getMerchantID();
                      $stmt  = "SELECT chef_id,order_id FROM {{kot_item}} where merchant_id='$mer_id' AND chef_id = '$chef_id' group by order_id  ORDER BY order_id DESC";
                      if ($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                    }
                  function viewSuspendOrder($merchant_id= '')
                    {
                      $DbExt  = new DbExt;
                      $mer_id = $this->getMerchantID();
                      $stmt   = "SELECT * FROM {{suspendorder}} where merchant_id='$mer_id' group by order_id  ORDER BY order_id DESC";
                      if ($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                    }
                  function viewSuspendItem($merchant_id= '',$order_id = '')
                    {
                      $DbExt  = new DbExt;
                      $mer_id = $this->getMerchantID();
                      $stmt   = "SELECT * FROM {{suspend_item}} where merchant_id='$mer_id' AND order_id='$order_id' ORDER BY order_id ASC";
                      if ($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                    }

                  function getKotItemChefScreen($chef_id= '',$order_id = '')
                    {
                      $DbExt = new DbExt;
                      $mer_id = $this->getMerchantID();
                      $stmt  = "select 
                                    KO.merchant_id,KO.order_id,KO.floor_id,KO.order_type,KO.table_id,
                                    KO.order_status,KI.item_id,KO.time,
                                    KI.item_name,KI.qty,KI.item_status,KI.item_time,KI.chef_id 
                                    from {{kot_order}} as KO  join {{kot_item}} as KI 
                                    ON KI.order_id = KO.kot_order_id 
                                    where KI.merchant_id='$mer_id' AND  KI.chef_id = '$chef_id' AND KI.order_id ='$order_id'";
                      /*$stmt = "select ki.merchant_id,ko.order_type,ko.table_id,ko.order_id,ko.order_status,ko.floor_id,ki.item_id,ki.item_name,ki.qty,ki.item_status,ki.item_time,ki.chef_id from mt_kot_order as ko join mt_kot_item as ki on ko.kot_order_id=ki.order_id where ki.merchant_id='$mer_id' AND ki.chef_id='$chef_id'";*/
                      if ($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                    }
                  function getKotItemWaiterScreen($Waiter_id= '')
                    {
                      $DbExt = new DbExt;
                      $mer_id = $this->getMerchantID();
                      $stmt = "select ki.merchant_id,ko.order_type,ko.table_id,ko.order_id,ko.order_status,ko.floor_id,ki.item_id,ki.item_name,ki.qty,ki.item_status,ki.item_time,ki.chef_id from mt_kot_order as ko join mt_kot_item as ki on ko.kot_order_id=ki.order_id where ki.merchant_id='$mer_id' AND ko.waiter_id='$Waiter_id'";
                      if ($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                    }

                  function getKotOrder2($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select k.*,w.waiter_name from {{kot_order}} as k join {{waiter}} as w on  k.waiter_id=w.waiter_id where k.merchant_id='$mer_id' and k.kot_order_id='$order_id'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                        foreach($res as $key => $val)
                          {
                            $data[$key]['kot'] = $val;
                            $data[$key]['item'] = $this->getKotItemByOrder($val['kot_order_id']);
                          }
                      return $data;
                      }
                    }

                  function CheckAllItemPrepared($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT count(*),(SELECT sum(qty) FROM {{kot_item}} where order_id='$order_id') as total_qty,(SELECT sum(completed_qty) FROM {{kot_item}}  where order_id='$order_id' and item_status='Prepared') as completed_qty FROM {{kot_item}} where order_id='$order_id' and item_status='Prepared'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getCustomerDetail($client_id = '')
                    {
                    $DbExt = new DbExt;

                    // $mer_id=$this->getMerchantID();

                    $stmt = "select * from {{client}} where  client_id='$client_id'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }
                    }

                  function get_Kot_Order($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{kot_order}} where merchant_id='$mer_id' and kot_order_id='$order_id'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $key => $val)
                        {
                        $data[$key]['kot'] = $val;
                        $data[$key]['item'] = $this->getKotItemByOrder($val['kot_order_id']);
                        }

                      return $data;
                      }
                    }

                  function getKotItemByOrder($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{kot_item}} where merchant_id='$mer_id' and order_id='$id'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                        foreach($res as $val)
                          {
                            return $res;
                          }
                        }
                    }

                  function get_chef_Order($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select KO.kot_order_id,KI.kot_order_id as kot_id,KI.item_id,KI.item_name,KI.item_status,KO.table_id ,KI.qty,KO.order_id,KI.item_time,KI.process_time,KO.date_created,KI.completed_qty  
          from {{kot_order}} as Ko join {{kot_item}} as KI on  KO.kot_order_id = KI.order_id 
          where KO.kot_order_id='$order_id' and KI.item_status!='' and KI.item_status!='Prepared'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function get_waiter_Order($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select KO.kot_order_id,KI.kot_order_id as kot_id,KI.item_id,KI.item_name,KI.item_status,KO.table_id,w.waiter_name ,KI.qty,KO.order_id,KI.item_time,KI.process_time,KO.date_created,KI.completed_qty,KI.deliver_qty  
          from {{kot_order}} as Ko join {{kot_item}} as KI on  KO.kot_order_id = KI.order_id
              join {{waiter}} as w   on KO.waiter_id=w.waiter_id 
          where KO.kot_order_id='$order_id' and (KI.item_status='Prepared' or KI.item_status='Processing' )";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function get_waiter_Order2($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select KO.kot_order_id,KI.kot_order_id as kot_id,KI.item_id,KI.item_name,KI.item_status,KO.table_id,w.waiter_name ,KI.qty,KO.order_id,KI.item_time,KI.process_time,KO.date_created,KI.completed_qty,KI.deliver_qty  
          from {{kot_order}} as Ko join {{kot_item}} as KI on  KO.kot_order_id = KI.order_id
              join {{waiter}} as w   on KO.waiter_id=w.waiter_id 
          where KO.kot_order_id='$order_id' ";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function get_chef_Order2($order_id = '', $chef_id = '', $merchant_id = '')
                    {
                    $DbExt = new DbExt;

                    // $mer_id=$this->getMerchantID();

                    $stmt = "select KO.kot_order_id,KI.item_id,KI.item_name,KI.item_status,KO.table_id ,KI.qty,KO.order_id,KI.item_time,KI.process_time,KO.date_created 
          from {{kot_order}} as Ko join {{kot_item}} as KI on  KO.kot_order_id = KI.order_id 
          where KO.kot_order_id='$order_id' and KI.item_status!='' and KI.item_status!='Prepared' and KI.chef_id='$chef_id' and KI.merchant_id='$merchant_id'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function update_kot_Item_Tbl($order_id = '', $item_id = '', $item_status = '', $process_time = '', $qty = '', $chef_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "UPDATE {{kot_item}} SET item_status='$item_status',process_time='$process_time',completed_qty='$qty',chef_id='$chef_id' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                    $DbExt->qry($stmt);
                    }

                  function update_deliver_kot_Item_Tbl($order_id = '', $item_id = '', $item_status = '', $process_time = '', $qty1 = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{kot_item}} where kot_order_id='$order_id' AND item_id='$item_id'";
                    $data = array();
                    if ($res1 = $DbExt->rst($stmt))
                      {
                      foreach($res1 as $key => $value)
                        {
                        $deliver_qty = $value['deliver_qty'] + $qty1;
                        $qty = $value['qty'];
                        }
                      }

                    if ($deliver_qty == $qty)
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Deliver',process_time='$process_time',deliver_qty='$deliver_qty' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }
                      else
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Processing',process_time='$process_time',deliver_qty='$deliver_qty'  WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }

                    $DbExt->qry($stmt2);
                    }

                  function update_kot_Item_Tbl_Add_Button($order_id = '', $item_id = '', $process_time = '', $qty = '', $chef_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{kot_item}} where kot_order_id='$order_id' AND item_id='$item_id'";
                    $data = array();
                    if ($res1 = $DbExt->rst($stmt))
                      {
                      foreach($res1 as $key => $value)
                        {
                        $completed_qty = $value['completed_qty'] + 1;
                        $qty = $value['qty'];
                        }
                      }

                    if ($completed_qty == $qty)
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Prepared',process_time='$process_time',completed_qty='$completed_qty',chef_id='$chef_id' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }
                      else
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Processing',process_time='$process_time',completed_qty='$completed_qty',chef_id='$chef_id' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }

                    $DbExt->qry($stmt2);
                    }

                  function update_deliver_kot_Item_Tbl_Add_Button($order_id = '', $item_id = '', $process_time = '', $qty = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{kot_item}} where kot_order_id='$order_id' AND item_id='$item_id'";
                    $data = array();
                    if ($res1 = $DbExt->rst($stmt))
                      {
                      foreach($res1 as $key => $value)
                        {
                        $deliver_qty = $value['deliver_qty'] + 1;
                        $qty = $value['qty'];
                        }
                      }

                    if ($deliver_qty == $qty)
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Deliver',process_time='$process_time',deliver_qty='$deliver_qty' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }
                      else
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Processing',process_time='$process_time',deliver_qty='$deliver_qty'  WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }

                    $DbExt->qry($stmt2);
                    }

                  function update_deliver_kot_Item_Tbl_Add_Button2($order_id = '', $item_id = '', $process_time = '', $qty = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{kot_item}} where kot_order_id='$order_id' AND item_id='$item_id'";
                    $data = array();
                    if ($res1 = $DbExt->rst($stmt))
                      {
                      foreach($res1 as $key => $value)
                        {
                        $deliver_qty = $value['deliver_qty'] + 1;
                        $qty = $value['qty'];
                        }
                      }

                    if ($deliver_qty == $qty)
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Deliver',process_time='$process_time',deliver_qty='$deliver_qty' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }
                      else
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET item_status='Prepared',process_time='$process_time',deliver_qty='$deliver_qty'  WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }

                    $DbExt->qry($stmt2);
                    }

                  public

                  function SelectIngridentsFromReceipee($rec_id = '')
                    {
                      $DbExt = new DbExt;
                      $stmt3 = "SELECT ingridents_json FROM {{cooking_rec}} WHERE id='$rec_id' ORDER BY receipee_name ASC ";
                      $json  = array();
                      $json1 = array();
                      if ($res3 = $DbExt->rst($stmt3)){
                        foreach($res3 as $key => $value){
                          $json[] = json_decode($value['ingridents_json']);
                        }

                        foreach($json as $key => $value){
                          foreach($value as $k => $v){
                            $json1[$k]['ingredients_id'] = $v->ingredients;
                            $json1[$k]['ingredients']    = $this->ingredients_name($v->ingredients);
                            $json1[$k]['required']       = $v->required;
                            $json1[$k]['qty']            = $v->qty;
                          }
                        }
                        return $json1;
                      }
                    }

                  function ingredients_name($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt3 = "select ingredients_name from {{ingredients}} where ingredients_id='$id'";
                    if ($res3 = $DbExt->rst($stmt3))
                      {
                      return $res3[0]['ingredients_name'];
                      }
                    }

                  function update_kot_Item_Tbl_Deduct_Button($order_id = '', $item_id = '', $process_time = '', $qty = '', $chef_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt3 = "select * from {{kot_item}} where kot_order_id='$order_id' AND item_id='$item_id'";
                    if ($res3 = $DbExt->rst($stmt3))
                      {
                      foreach($res3 as $key => $value)
                        {
                        $completed_qty = $value['completed_qty'] - 1;
                        $qty = $value['qty'];
                        }
                      }

                    if ($completed_qty < 0)
                      {
                      /*
                      $stmt2  = "UPDATE {{kot_item}} SET item_status='Accept',process_time='$process_time',completed_qty='$completed_qty',chef_id='$chef_id' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      */
                      }
                      else
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET process_time='$process_time',completed_qty='$completed_qty',chef_id='$chef_id' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }

                    $DbExt->qry($stmt2);

                    // return $completed_qty;

                    }

                  function update_Deliver_kot_Item_Tbl_Deduct_Button($order_id = '', $item_id = '', $process_time = '', $qty = '', $chef_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt3 = "select * from {{kot_item}} where kot_order_id='$order_id' AND item_id='$item_id'";
                    if ($res3 = $DbExt->rst($stmt3))
                      {
                      foreach($res3 as $key => $value)
                        {
                        $deliver_qty = $value['deliver_qty'] - 1;
                        $qty = $value['qty'];
                        }
                      }

                    if ($deliver_qty < 0)
                      {
                      /*
                      $stmt2  = "UPDATE {{kot_item}} SET item_status='Accept',process_time='$process_time',completed_qty='$completed_qty',chef_id='$chef_id' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      */
                      }
                      else
                      {
                      $stmt2 = "UPDATE {{kot_item}} SET process_time='$process_time',deliver_qty='$deliver_qty' WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                      }

                    $DbExt->qry($stmt2);

                    // return $completed_qty;

                    }

                  function get_Kot_Order_Prepared()
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{kot_item}} where item_status ='Prepared' or 'undefined'";
                    $data = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        return $res;
                        }
                      }
                    }

                  function DeleteId_kot_item($order_id = '', $item_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "DELETE FROM {{kot_item}} WHERE order_id='$order_id'AND item_id='$item_id'";
                    if ($DbExt->qry($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  function Update_kot_item($order_id = '', $item_id = '', $chef_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "UPDATE  {{kot_item}} SET item_status='Assign',chef_id='$chef_id'  WHERE kot_order_id='$order_id' AND item_id='$item_id'";
                    if ($DbExt->qry($stmt))
                      {
                      return true;
                      }

                    return false;
                    }
                  function By_Waiter_Item_Click_Fun($order_id,$item_id,$kot_item_id,$order_status,$item_status)
                  {
                    $main_status="";
                    $sub_status="";

                    if($order_status=="Partially" && $item_status=="ready")
                    {
                      $main_status="Partially";
                      $sub_status="served";
                    }
                    else if($order_status=="Ready" && $item_status=="ready")
                    {
                      $main_status="Ready";
                      $sub_status="served";
                    }
                    
                    $DbExt = new DbExt;

                    $merchant_id    = $this->getMerchantID();

                    $update_query_1="UPDATE mt_order as ord LEFT JOIN mt_kot_order as ko on ord.order_id = ko.order_id LEFT JOIN mt_kot_item as ki on ord.order_id = ki.order_id SET ord.status='$main_status',ko.order_status ='$main_status',ki.item_status ='$sub_status' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ko.order_id='$order_id' AND ko.merchant_id ='$merchant_id ' AND ki.order_id='$order_id' AND ki.merchant_id ='$merchant_id ' AND ki.item_id='$item_id' AND ki.kot_item_id='$kot_item_id'"; 
                    
                    if($update_resulte_1=$DbExt->qry($update_query_1))
                    {
                      if($main_status=="Ready")
                      {
                        $sub_val_check=[];

                        $select_query_1 = "select ord.status as main_status,ki.item_status as sub_status from mt_order as ord LEFT JOIN mt_kot_item as ki ON ord.order_id=ki.order_id where ord.order_id='$order_id'";
                      
                        if ($select_result_1 = $DbExt->rst($select_query_1))
                        {
                          foreach($select_result_1 as $key_1 => $value_1)
                          {
                            $sub_val_check[$key_1]=$value_1['sub_status'];
                          }
                        }

                        if (!in_array("not_ready",$sub_val_check))
                        {
                          if (!in_array("in_preparation",$sub_val_check))
                          {
                            if (!in_array("ready",$sub_val_check))
                            {
                              $main_status="Served";

                              $update_query_2="UPDATE mt_order as ord LEFT JOIN mt_kot_order as ko ON ord.order_id=ko.order_id SET ord.status='$main_status', ko.order_status='$main_status' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ko.order_id='$order_id' AND ko.merchant_id ='$merchant_id ' AND (ord.status='Partially' OR ord.status='Ready') AND (ko.order_status='Partially' OR ko.order_status='Ready') "; 
                        
                              if($update_resulte_2=$DbExt->qry($update_query_2))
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
                  function On_Kitchen_Item_Click_Fun($order_id,$item_id,$kot_item_id,$order_status,$item_status)
                  {
                    $main_status="";
                    $sub_status="";

                    if($order_status=="Pending" && $item_status=="not_ready")
                    {
                      $main_status="OnGoing";
                      $sub_status="in_preparation";
                    }
                    else if($order_status=="OnGoing" && $item_status=="not_ready")
                    {
                      $main_status="OnGoing";
                      $sub_status="in_preparation";
                    }
                    else if($order_status=="OnGoing" && $item_status=="in_preparation")
                    {
                      $main_status="Partially";
                      $sub_status="ready";
                    }
                    else if($order_status=="Partially" && $item_status=="not_ready")
                    {
                      $main_status="Partially";
                      $sub_status="in_preparation";
                    }
                    else if($order_status=="Partially" && $item_status=="in_preparation")
                    {
                      $main_status="Partially";
                      $sub_status="ready";
                    }
                    
                    $DbExt = new DbExt;

                    $merchant_id    = $this->getMerchantID();

                    $update_query_1="UPDATE mt_order as ord LEFT JOIN mt_kot_order as ko on ord.order_id = ko.order_id LEFT JOIN mt_kot_item as ki on ord.order_id = ki.order_id SET ord.status='$main_status',ko.order_status ='$main_status',ki.item_status ='$sub_status' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ko.order_id='$order_id' AND ko.merchant_id ='$merchant_id ' AND ki.order_id='$order_id' AND ki.merchant_id ='$merchant_id ' AND ki.item_id='$item_id' AND ki.kot_item_id='$kot_item_id'"; 
                    
                    if($update_resulte_1=$DbExt->qry($update_query_1))
                    {
                      if($main_status=="Partially")
                      {
                        $sub_val_check=[];

                        $select_query_1 = "select ord.status as main_status,ki.item_status as sub_status from mt_order as ord LEFT JOIN mt_kot_item as ki ON ord.order_id=ki.order_id where ord.order_id='$order_id'";
                      
                        if ($select_result_1 = $DbExt->rst($select_query_1))
                        {
                          foreach($select_result_1 as $key_1 => $value_1)
                          {
                            $sub_val_check[$key_1]=$value_1['sub_status'];
                          }
                        }

                        if (!in_array("not_ready",$sub_val_check))
                        {
                          if (!in_array("in_preparation",$sub_val_check))
                          {
                            $main_status="Ready";

                            //$update_query_2="UPDATE mt_order as ord SET ord.status='$main_status' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ord.status='Partially'"; 
                            
                            $update_query_2="UPDATE mt_order as ord LEFT JOIN mt_kot_order as ko ON ord.order_id=ko.order_id SET ord.status='$main_status', ko.order_status='$main_status' WHERE ord.order_id='$order_id' AND ord.merchant_id ='$merchant_id ' AND ko.order_id='$order_id' AND ko.merchant_id ='$merchant_id ' AND ord.status='Partially' AND ko.order_status='Partially'";

                            if($update_resulte_2=$DbExt->qry($update_query_2))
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
                  }

                  function Delete_items_from_details_and_kot($order_id,$record_id)
                  {
                    $DbExt = new DbExt;
                    $stmt = "delete mord,mki from mt_order_details as mord left join mt_kot_item as mki on mord.id=mki.kot_item_id AND mord.order_id=mki.order_id AND mord.item_id=mki.item_id where mord.id='$record_id' AND mord.order_id='$order_id'";
                    
                    if ($DbExt->qry($stmt))
                    {
                      return true;
                    }
                    return false;
                  }

                  function DeleteId_kot_Item_Tbl($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "DELETE FROM {{kot_item}} WHERE order_id='$order_id'";
                    if ($DbExt->qry($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  function DeleteId_kot_order_Tbl($order_id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "DELETE FROM {{kot_order}} WHERE kot_order_id='$order_id'";
                    if ($DbExt->qry($stmt))
                      {
                      return true;
                      }

                    return false;
                    }

                  public function checkTableOrderStatus($order_id = '')
                    {
                      $DbExt = new DbExt;
                      $data_feed = '';
                      $mer_id = $this->getMerchantID();
                      $stmt = "select order_status,item_status from mt_kot_order as KO join mt_kot_item As KI on KO.kot_order_id = KI.order_id  WHERE  KO.merchant_id='$mer_id' AND KO.order_id ='$order_id'";
                      if ($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }

                    }




                    public function Fetch_Food_Item($merchant_id='',$food_category_id='')
                    {
                      $DbExt = new DbExt;
                      $data_feed = '';
                     
                      $stmt = "select order_status,item_status from mt_kot_order as KO join mt_kot_item As KI on KO.kot_order_id = KI.order_id  WHERE  KO.merchant_id='$mer_id' AND KO.order_id ='$order_id'";
                      if ($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                    }





                  function  inPreparation_Item_ByChef($chef_id = '',$order_id = '',$order_status =' ', $item_id = '',$item_status = '')
                    {
                      
                      $status_item;
                      if($item_status=="accept")
                        {
                          $status_item = 'in_preparation';
                        }
                      else if($item_status=="in_preparation")
                        {
                          $status_item = 'ready';
                        }
                      else
                        {
                          $status_item = 'ready';
                        }
                     
                      $DbExt     = new DbExt;
                      $data_feed = '';
                      $mer_id    = $this->getMerchantID();
                      $stmt      = "UPDATE {{kot_order}} as KO JOIN {{kot_item}} as KI on KO.kot_order_id = KI.order_id SET KO.order_status ='$order_status',KI.item_status ='$status_item' WHERE KI.merchant_id ='$mer_id ' AND KI.chef_id ='$chef_id' AND KO.order_id='$order_id' AND KI.item_id='$item_id'";
                      //return $stmt;
                      if($DbExt->qry($stmt))
                        {
                          return true;
                        }
                      return false;
                    }

                  function getStaffDetail()
                    {
                    $DbExt = new DbExt;
                    $data_feed = '';
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{staff_mgmt}} where merchant_id='$mer_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['staff_mgmt_id']] = ucwords($val['staff_first_name']);
                        }

                      return $data_feed;
                      }
                    }

                  function WaiterName($id = '')
                    {
                    $DbExt = new DbExt;
                    $data_feed = '';
                    $mer_id = $this->getMerchantID();
                    $stmt = "select staff_first_name from {{staff_mgmt}} where merchant_id='$mer_id' and staff_mgmt_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function ClientName($id = '')
                  {
                    $DbExt = new DbExt;
                    $data_feed = '';
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{client}} where client_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                    {
                      return $res;
                    }
                  }

                  function getCustomerRestrauntByClientId($client_id = '')
                    {
                    $DbExt = new DbExt;
                    $data = '';
                    $stmt = "SELECT merchant_id FROM {{client}}  WHERE  client_id ='" . $client_id . "'";
                    if ($res = $DbExt->rst($stmt))
                    {
                    foreach($res as $val)
                      {
                      $id = $val['merchant_id'];
                      $json_merchant_id = json_decode($id, true);
                      $integer_json_merchant_id = array_map('intval', array_filter($json_merchant_id, 'is_numeric'));

                      // print_r($integer_json_merchant_id);
                      // Yii::app()->functions->abc($integer_json_merchant_id);

                      return $integer_json_merchant_id;
                      }
                    }
                    }

                  function displayCustomerName($name = '', $last_name = '')
                    {
                    $htm = '';
                    $htm.= '<div class="customer-item">';
                    $htm.= $name . "&nbsp;&nbsp;" . $last_name;
                    $htm.= '</div>';
                    $this->code = 1;
                    $this->msg = "welcome &nbsp;&nbsp;" . $name . "&nbsp;&nbsp;" . $last_name;
                    $this->details = array(
                      'html' => $htm
                    );
                    }

                  function getTableOrder($merchant_id = '',$floor_id='') 
                    {
                      $data = array();
                      $DbExt = new DbExt;
                      $data = '';
                      $merchant_id = $merchant_id;
                      $stmt = "SELECT client_id,order_id,kot_order_id,table_id,time,order_status FROM  {{kot_order}} WHERE  merchant_id ='" . $merchant_id . "' AND floor_id ='".$floor_id."' AND order_status !='accept' AND order_type ='table order'";
                     
                      if($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                      return false;
                    }   

                  function abc($merchant_id = '')
                  {
                    $DbExt = new DbExt;
                    $data = '';
                    foreach($merchant_id as $valw)
                      {
                      $stmt = "SELECT * FROM {{merchant}} WHERE merchant_id In ('" . $valw . "')";
                      if ($res = $DbExt->rst($stmt))
                        {
                        foreach($res as $val)
                          {
                          $data[] = array(
                            'rest_id' => $val['merchant_id'],
                            'rest_name' => $val['restaurant_name'],
                            'rest_address' => $val['city'],
                            'rest_phone' => $val['restaurant_phone'],
                            'contact' => $val['contact_name']
                          );
                          }
                        }
                      }

                    return $data;
                    }

                  function getFloorName($merchant_id = '') 
                  {
                    $data = array();
                    $DbExt = new DbExt;
                    $data = '';
                    $merchant_id = $merchant_id;
                    $stmt = "SELECT floor_id,floor_name FROM  {{floorcategory}} WHERE  merchant_id ='" . $merchant_id . "'  AND status ='publish'";
                    if($res = $DbExt->rst($stmt))
                      {
                        return $res;
                      }
                  } 
                  /*function getCustomerAddressFromClient($contact_no='', $merchant_id = '') 
                    {
                      $data = array();
                      $DbExt = new DbExt;
                      $data = '';
                      $m_id = $merchant_id;
                      $stmt = "SELECT client_id FROM  {{client}} WHERE  contact_phone='". $contact_no ."'  AND status ='publish'";
                      return $stmt;
                
                      /*if($res = $DbExt->rst($stmt))
                        {
                          return $res;
                        }
                    }*/
                  function getClientData($contact_no = '', $mer = '') 
                  {
                    $data  = array();
                    $DbExt = new DbExt;
                    $data  = '';
                    $merchant_id = $mer;
                    $stmt = "SELECT client_id,first_name,last_name,email_address FROM  {{client}} WHERE  contact_phone ='" . $contact_no . "'  AND status ='active'";
                    
                    if($res = $DbExt->rst($stmt))
                    {
                      foreach($res as $key => $value_addressbook)
                      {
                        $data[$key]['client_id']     = $value_addressbook['client_id'];
                        $data[$key]['first_name']    = $value_addressbook['first_name'];
                        $data[$key]['last_name']     = $value_addressbook['last_name'];
                        $data[$key]['email_address'] = $value_addressbook['email_address'];
                      }
                      return $data;      
                    }
                  }
                  function getCustomerByName($contact_no = '', $merchant_id = '') 
                  {
                    $data  = array();
                    $DbExt = new DbExt;
                    $data  = '';
                    $stmt = "SELECT client_id,first_name,last_name,email_address,contact_phone FROM  {{client}} WHERE  contact_phone ='" . $contact_no . "' AND merchant_id='".$merchant_id."'  AND status ='active'";
                    
                    if($res = $DbExt->rst($stmt)){
                      foreach($res as $key => $value_addressbook){
                        $data[$key]['client_id']    = $value_addressbook['client_id'];
                        $data[$key]['first_name']    = $value_addressbook['first_name'];
                        $data[$key]['last_name']     = $value_addressbook['last_name'];
                        $data[$key]['email_address'] = $value_addressbook['email_address'];
                        $data[$key]['contact_phone'] = $value_addressbook['contact_phone'];
                      }
                      return $data;
                    }
                  } 
                  function get_Hold_Order_Status($merchant_id) 
                  {
                    $data_main  = array();
                    $data_sub  = array();

                    $order_query ="SELECT ot.order_id,ot.client_id,ot.trans_type,ot.status,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id where ot.merchant_id='".$merchant_id."' and ot.status='Hold' group by ot.order_id order by ot.order_id asc";

                    $DbExt = new DbExt;

                    if($order_data = $DbExt->rst($order_query))
                    {
                      foreach($order_data as $key1 => $odm)
                      {
                        $data_main[$key1]['order_id']       = $order_data[$key1]['order_id'];
                        $data_main[$key1]['client_id']      = $order_data[$key1]['client_id'];
                        $data_main[$key1]['trans_type']     = $order_data[$key1]['trans_type'];
                        $data_main[$key1]['date_created']   = $order_data[$key1]['date_created'];
                        $data_main[$key1]['client_name']    = $order_data[$key1]['client_name'];
                        $data_main[$key1]['contact_phone']  = $order_data[$key1]['contact_phone'];

                        $order_sub_query = "select order_id,client_id,item_id,item_name,qty,completed_qty,item_status,kitchen_id from {{kot_item}} where client_id='".$order_data[$key1]['client_id']."' and order_id='".$order_data[$key1]['order_id']."'";

                        if($order_sub_data = $DbExt->rst($order_sub_query))
                        {
                           $data_sub=[];
                          foreach($order_sub_data as $key2 => $osd)
                          {
                            $data_sub[$key2]['item_id']        = $osd['item_id'];
                            $data_sub[$key2]['item_name']      = $osd['item_name'];
                            $data_sub[$key2]['qty']            = $osd['qty'];
                            $data_sub[$key2]['item_status']    = $osd['item_status'];
                            $data_sub[$key2]['kitchen_id']     = $osd['kitchen_id'];
                          }
                          $data_main[$key1]['sub_items']  =$data_sub;
                        }
                      }
                      return $data_main;
                    }
                    return false;
                  }
  public function Get_Update_Record_Data($merchantid,$update_order_id)
  {
    $DbExt = new DbExt;
    
    $query="SELECT ot.order_id as order_id,json_details as json_details,ot.client_id as client_id,ot.trans_type as trans_type,concat(ct.first_name,' ',ct.last_name) as client_name,ct.contact_phone,ot.dinein_floor_id,ot.dinein_table_number,ot.dinein_number_of_guest,ot.dinein_special_instruction,(select floor_name from mt_floorcategory where floor_id=ot.dinein_floor_id)as floor_name,(select floor_json_details from mt_floordata where floor_category_id=ot.dinein_floor_id)as table_name,ot.delivery_date,ot.delivery_time,ot.delivery_instruction,ot.pickup_special_instruction,(select id from mt_order_delivery_address where order_id=ot.order_id and client_id=ot.client_id) as delivery_address_id FROM mt_order as ot LEFT JOIN mt_client as ct ON ot.client_id=ct.client_id where ot.merchant_id='". $merchantid ."' and ot.order_id='".trim($update_order_id)."'";
    
    //$query  = "SELECT * FROM {{order}} WHERE merchant_id='". $merchantid ."' AND order_id = '".trim($update_order_id)."'";

    if ($result = $DbExt->rst($query))
    {
      return $result;
    }
    return false;
  }
  public function getDeliveryAddressData($id)
  {
    $db_ext = new DbExt;
    $stmt = "SELECT * FROM {{order_delivery_address}} WHERE id='$id'";
    
    if ($res = $db_ext->rst($stmt))
    {
      return $res[0];
    }
    return false;
  }
  function get_Order_Waiter_ScreenWise($waiter_id,$merchant_id) 
  {
    $data_main = array();
    $data_sub  = array();

    //Query Without Address and table delivery instruction
    //$order_query ="SELECT ot.order_id,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id LEFT JOIN {{kot_item}} as ki ON ot.order_id=ki.order_id LEFT JOIN {{kot_order}} as ko ON ot.order_id=ko.order_id where ot.merchant_id='".$merchant_id."' and ko.waiter_id='".$waiter_id."' group by ot.order_id order by ot.order_id asc";

    $order_query ="SELECT ot.order_id,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone,fcat.floor_name,(select floor_json_details from mt_floordata where floor_category_id=fcat.floor_id) as dinein_table_json,ot.dinein_table_number,ot.dinein_number_of_guest,ot.dinein_special_instruction FROM mt_order as ot LEFT JOIN mt_client as ct ON ot.client_id=ct.client_id LEFT JOIN mt_kot_item as ki ON ot.order_id=ki.order_id LEFT JOIN mt_kot_order as ko ON ot.order_id=ko.order_id LEFT JOIN mt_floorcategory as fcat ON ot.dinein_floor_id=fcat.floor_id where ot.merchant_id='".$merchant_id."' and ko.waiter_id='".$waiter_id."' and ot.trans_type='dinein' group by ot.order_id order by ot.order_id asc";

    $DbExt = new DbExt;

    if($order_data = $DbExt->rst($order_query))
    {
      foreach($order_data as $key1 => $odm)
      {
        //$order_sub_query = "select order_id,client_id,item_id,item_name,qty,completed_qty,item_status,kitchen_id from {{kot_item}} where client_id='".$order_data[$key1]['client_id']."' and order_id='".$order_data[$key1]['order_id']."' order by kitchen_id asc";

        $order_sub_query = "select kot.kot_item_id,kot.order_id,kot.client_id,kot.item_id,kot.item_name,kot.qty,kot.completed_qty,kot.item_status,kot.kitchen_id,kim.kitchen_name from mt_kot_item as kot LEFT JOIN mt_kitchen_master as kim ON kot.kitchen_id=kim.kitchen_master_id where kot.client_id='".$order_data[$key1]['client_id']."' and kot.order_id='".$order_data[$key1]['order_id']."' order by kot.kitchen_id asc";

        if($order_sub_data = $DbExt->rst($order_sub_query))
        {
          $data_main[$key1]['order_id']                   = $order_data[$key1]['order_id'];
          $data_main[$key1]['client_id']                  = $order_data[$key1]['client_id'];
          $data_main[$key1]['main_status']                = $order_data[$key1]['main_status'];
          $data_main[$key1]['trans_type']                 = $order_data[$key1]['trans_type'];
          $data_main[$key1]['date_created']               = $order_data[$key1]['date_created'];
          $data_main[$key1]['client_name']                = $order_data[$key1]['client_name'];
          $data_main[$key1]['contact_phone']              = $order_data[$key1]['contact_phone'];
          $data_main[$key1]['floor_name']                 = $order_data[$key1]['floor_name'];
          $data_main[$key1]['dinein_table_json']          = $order_data[$key1]['dinein_table_json'];
          $data_main[$key1]['dinein_table_number']        = $order_data[$key1]['dinein_table_number'];
          $data_main[$key1]['dinein_number_of_guest']     = $order_data[$key1]['dinein_number_of_guest'];
          $data_main[$key1]['dinein_special_instruction'] = $order_data[$key1]['dinein_special_instruction'];

          $data_sub=[];

          foreach($order_sub_data as $key2 => $osd)
          {
            $data_sub[$key2]['kot_item_id']     = $osd['kot_item_id'];
            $data_sub[$key2]['item_id']         = $osd['item_id'];
            $data_sub[$key2]['item_name']       = $osd['item_name'];
            $data_sub[$key2]['qty']             = $osd['qty'];
            $data_sub[$key2]['item_status']     = $osd['item_status'];
            $data_sub[$key2]['kitchen_id']      = $osd['kitchen_id'];
            $data_sub[$key2]['kitchen_name']    = $osd['kitchen_name'];
          }
          $data_main[$key1]['sub_items']  =$data_sub;
        }
      }
      return $data_main;
    }
    return false;
  }
  function getOrder_Kitchen_ScreenWise($kitchen_id,$merchant_id) 
  {
    $data_main = array();
    $data_sub  = array();

    $order_query ="SELECT ot.order_id,ot.json_details,ot.client_id,ot.status as main_status,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id LEFT JOIN {{kot_item}} as ki ON ot.order_id=ki.order_id where ot.merchant_id='".$merchant_id."' and ki.kitchen_id='".$kitchen_id."' group by ot.order_id order by ot.order_id desc";
    
    $DbExt = new DbExt;

    if($order_data = $DbExt->rst($order_query))
    {
      foreach($order_data as $key1 => $odm)
      {
        //$order_sub_query = "select kot.kot_item_id,kot.order_id,kot.client_id,kot.item_id,kot.item_name,kot.qty,kot.completed_qty,kot.item_status,kot.kitchen_id,kim.kitchen_name from mt_kot_item as kot LEFT JOIN mt_kitchen_master as kim ON kot.kitchen_id=kim.kitchen_master_id where kot.client_id='".$order_data[$key1]['client_id']."' and kot.order_id='".$order_data[$key1]['order_id']."' order by kot.kitchen_id asc";

        $order_sub_query = "select kot.kot_item_id,kot.order_id,kot.client_id,kot.item_id,kot.item_name,odet.ingredients,odet.addonitem_ingredients,kot.qty,odet.size,odet.cooking_ref,kot.completed_qty,kot.item_status,kot.kitchen_id,kim.kitchen_name from mt_kot_item as kot LEFT JOIN mt_order_details as odet ON kot.order_id=odet.order_id and kot.item_id=odet.item_id LEFT JOIN mt_kitchen_master as kim ON kot.kitchen_id=kim.kitchen_master_id where kot.client_id='".$order_data[$key1]['client_id']."' and kot.order_id='".$order_data[$key1]['order_id']."' order by kot.kitchen_id asc";

        if($order_sub_data = $DbExt->rst($order_sub_query))
        {
          $data_main[$key1]['order_id']       = $order_data[$key1]['order_id'];
          $data_main[$key1]['client_id']      = $order_data[$key1]['client_id'];
          $data_main[$key1]['main_status']    = $order_data[$key1]['main_status'];
          $data_main[$key1]['trans_type']     = $order_data[$key1]['trans_type'];
          $data_main[$key1]['date_created']   = $order_data[$key1]['date_created'];
          $data_main[$key1]['client_name']    = $order_data[$key1]['client_name'];
          $data_main[$key1]['contact_phone']  = $order_data[$key1]['contact_phone'];
          $data_main[$key1]['json_details']   = $order_data[$key1]['json_details'];

          $data_sub=[];

          foreach($order_sub_data as $key2 => $osd)
          {
            $data_sub[$key2]['kot_item_id']           = $osd['kot_item_id'];
            $data_sub[$key2]['item_id']               = $osd['item_id'];
            $data_sub[$key2]['item_name']             = $osd['item_name'];
            $data_sub[$key2]['qty']                   = $osd['qty'];
            $data_sub[$key2]['size']                  = $osd['size'];
            $data_sub[$key2]['cooking_ref']           = $osd['cooking_ref'];
            $data_sub[$key2]['item_status']           = $osd['item_status'];
            $data_sub[$key2]['kitchen_id']            = $osd['kitchen_id'];
            $data_sub[$key2]['kitchen_name']          = $osd['kitchen_name'];
            $data_sub[$key2]['ingredients']           = $osd['ingredients'];
            $data_sub[$key2]['addonitem_ingredients'] = $osd['addonitem_ingredients'];
          }
          $data_main[$key1]['sub_items']  =$data_sub;
        }
      }
      return $data_main;
    }
    return false;
  }
  function get_Order_Status($merchant_id) 
  {
    $data_main  = array();
    $data_sub  = array();

    $order_query ="SELECT ot.order_id,ot.client_id,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone,ot.status FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id where ot.merchant_id='".$merchant_id."' group by ot.order_id order by ot.order_id desc";

    //$order_query ="SELECT ot.order_id,ot.client_id,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone,,ot.status FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id where ot.merchant_id='".$merchant_id."' and ot.status='Pending' group by ot.order_id order by ot.order_id desc";

    $DbExt = new DbExt;

    if($order_data = $DbExt->rst($order_query))
    {
      foreach($order_data as $key1 => $odm)
      {
        $data_main[$key1]['order_id']       = $order_data[$key1]['order_id'];
        $data_main[$key1]['client_id']      = $order_data[$key1]['client_id'];
        $data_main[$key1]['trans_type']     = $order_data[$key1]['trans_type'];
        $data_main[$key1]['date_created']   = $order_data[$key1]['date_created'];
        $data_main[$key1]['client_name']    = $order_data[$key1]['client_name'];
        $data_main[$key1]['contact_phone']  = $order_data[$key1]['contact_phone'];
        $data_main[$key1]['status']         = $order_data[$key1]['status'];

        //$order_sub_query = "select order_id,client_id,item_id,item_name,qty,completed_qty,item_status,kitchen_id from {{kot_item}} where client_id='".$order_data[$key1]['client_id']."' and order_id='".$order_data[$key1]['order_id']."'";

        //$order_sub_query = "select order_id,client_id,item_id,item_name,qty,completed_qty,item_status,kitchen_id from {{kot_item}} where client_id='".$order_data[$key1]['client_id']."' and order_id='".$order_data[$key1]['order_id']."'";
        $order_sub_query = "select ki.order_id,ki.client_id,ki.item_id,ki.item_name,ki.qty,ki.completed_qty,ki.item_status,km.kitchen_name from mt_kot_item as ki LEFT JOIN mt_kitchen_master as km ON ki.kitchen_id=km.kitchen_master_id  where ki.client_id='".$order_data[$key1]['client_id']."' and ki.order_id='".$order_data[$key1]['order_id']."'";

        if($order_sub_data = $DbExt->rst($order_sub_query))
        {
           $data_sub=[];
          foreach($order_sub_data as $key2 => $osd)
          {
            $data_sub[$key2]['item_id']        = $osd['item_id'];
            $data_sub[$key2]['item_name']      = $osd['item_name'];
            $data_sub[$key2]['qty']            = $osd['qty'];
            $data_sub[$key2]['item_status']    = $osd['item_status'];
            $data_sub[$key2]['kitchen_id']     = $osd['kitchen_id'];
            $data_sub[$key2]['kitchen_name']     = $osd['kitchen_name'];
          }
          $data_main[$key1]['sub_items']  =$data_sub;
        }
      }
      return $data_main;
    }
    return false;
  }
  function getCustomerAddress($contact_no = '', $mer = '') 
  {
    $data  = array();
    $DbExt = new DbExt;
    $data  = '';
    $merchant_id = $mer;
    $stmt = "SELECT * FROM  {{client}} WHERE  contact_phone ='" . $contact_no . "'  AND status ='active'";
    
    if($client_res = $DbExt->rst($stmt))
    {
      $client_address_data = "SELECT * FROM  {{address_book}} WHERE  client_id ='" . $client_res[0]['client_id'] . "'";

      if($client_address = $DbExt->rst($client_address_data))
      {
        if(!empty($client_address))
        {
          foreach($client_address as $key => $value_addressbook)
          {
            $data[$key]['id']            = $value_addressbook['id'];
            $data[$key]['client_id']     = $value_addressbook['client_id'];
            $data[$key]['first_name']    = $client_res[0]['first_name'];
            $data[$key]['last_name']     = $client_res[0]['last_name'];
            $data[$key]['email_address'] = $client_res[0]['email_address'];
            $data[$key]['street']        = $value_addressbook['street'];
            $data[$key]['city']          = $value_addressbook['city'];
            $data[$key]['state']         = $value_addressbook['state'];
            $data[$key]['location_name'] = $value_addressbook['location_name'];
            $data[$key]['country_code']  = $value_addressbook['country_code'];
            $data[$key]['location_name'] = $value_addressbook['location_name'];
            $data[$key]['zipcode']       = $value_addressbook['zipcode'];
          }
        }
        else
        {
          foreach($client_address as $key => $value_addressbook)
          {

          }
        }
      } 
      return $data;
    }
  } 

                  function getCustomerByNo($contact_no = '', $mer = '')
                    {
                    $DbExt = new DbExt;
                    $data = '';
                    $merchant_id = $mer;
                    $stmt = "SELECT * FROM  {{client}} WHERE contact_phone ='" . $contact_no . "'";
                    $id = array();
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                          $id = $val['merchant_id'];
                          $integer_json_merchant_id = array();
                          $json_merchant_id = json_decode($id, true);
                          $integer_json_merchant_id = array_map('intval', array_filter($json_merchant_id, 'is_numeric'));
                          ?>
                        <?php
                          $result = array();
                          $result = $integer_json_merchant_id;
                          $i = 0;
                        foreach($result as $key => $value)
                          {
                          if ($merchant_id == $result[0])
                            {
                              $i++;
                              $data[] = array(
                                'client_id'     => $val['client_id'],
                                'first_name'    => $val['first_name'],
                                'last_name'     => $val['last_name'],
                                'email_address' => $val['email_address'],
                                'contact_phone' => $val['contact_phone'],
                                'street'        => $val['street'],
                                'city'          => $val['city'],
                                'state'         => $val['state'],
                                'zipcode'       => $val['zipcode'],
                                'status'        => $val['status']
                              );
                            }
                            else
                            { ?>
                                <script type="text/javascript">       
                                  var menurel='<?php echo $contact_no; ?>';
                                  var link=$('<a class="customer-passcode" href="javascript:;" rel="'+menurel+'">');
                                  $("#javascript").append(link);
                                  $(link.click()); 
                                </script>
<?php
                                }
                             }
                          }
                         return $data;
                         }
                      else
                      {
                        ?>
                           <script type="text/javascript">       
                              var menurel='<?php echo $contact_no; ?>';
                              // menurel1 =escape(menurel).replace(new RegExp( "\\+", "g" ),"%2B"); 
                              var link=$('<a class="customerdata-item" href="javascript:;" rel="'+menurel+'">');
                              $("#javascript").append(link);
                              $(link.click()); 
                            </script>
<?php }

                      return false;
                    }

                  function viewSuspendItems($mer_id = '', $client_id = '')
                    {
                    $DbExt = new DbExt;
                    $data = array();
                    $order = array();
                    $client = array();
                    $stmt = "select * from  {{suspendorder}} where merchant_id='$mer_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $key => $v)
                        {
                        $data[$key]['order_id'] = $v['order_id'];
                        $data[$key]['table_id'] = $v['table_id'];
                        $data[$key]['order_type'] = $v['order_type'];
                        $data[$key]['client'] = $this->clientIdName($v['client_id']);
                        $data[$key]['total_items'] = $this->orderQty($v['order_id']);
                        $data[$key]['customer_addr'] = $v['customer_addr'];
                        $data[$key]['customer_phone'] = $v['customer_phone'];
                        }
                      }

                    return $data;
                    }

                  function clientIdName($client = '')
                  {
                    $DbExt = new DbExt;
                    $stmt2 = "select first_name,contact_phone,email_address from  {{client}} where client_id='$client'";
                    if ($res2 = $DbExt->rst($stmt2))
                    {
                      return $res2;
                    }
                  }

                  function orderQty($qty = '')
                    {
                    $DbExt = new DbExt;
                    $stmt3 = "select max(subtotal),sum(qty) from  {{suspend_item}} where   order_id='$qty'";
                    if ($res3 = $DbExt->rst($stmt3))
                      {
                      return $res3;
                      }
                    }

                  function getCountryCodeFromMerchant($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{merchant}} where merchant_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getCountryCodeName($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{country_master}} where country_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getMerchantItemSequenceID()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantId();
                    $stmt = "SELECT * FROM
    {{merchant_item_sequence}}
    WHERE
    merchant_id='$mer_id'
  
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

  function getPosOrderID($type = '')
    {
      $DbExt = new DbExt;
      $mer_id = $this->getMerchantId();
      $stmt = "SELECT MAX(CAST(SUBSTRING(order_id, 3, length(order_id)-2) AS UNSIGNED))  FROM  {{kot_order}} WHERE merchant_id='$mer_id' and order_type='$type'";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
       return false;
    }

                  function getPosOrderID2($type = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantId();
                    $stmt = "SELECT MAX(CAST(SUBSTRING(order_id, 3, length(order_id)-2) AS UNSIGNED)) as order_id,time   FROM
                  {{kot_order}}
                  WHERE
                  merchant_id='$mer_id' and order_type='$type'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getStoreOrderID($type = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantId();
                    $stmt = "SELECT COUNT(order_id)  FROM
    {{order}}
    WHERE
    merchant_id='$mer_id' and trans_type='$type'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function CookingRec($list = true)
                    {
                      $lists[] = 'Please select';
                      $lists = '';
                      $DbExt = new DbExt;
                      $mer_id = $this->getMerchantId();
                      $stmt = "SELECT id,receipee_name FROM {{cooking_rec}} WHERE merchant_id ='$mer_id' ORDER BY receipee_name ASC";
                      if ($res = $DbExt->rst($stmt)){
                        if ($list) {
                          foreach($res as $val){
                              $lists[$val['id']] = ucwords($val['receipee_name']);
                            }
                          return $lists;
                          }
                        return $res;
                      }
                      return false;
                    }
  public function getUnitList($id){
    $data_feed[]='';
    $DbExt=new DbExt;
    $stmt="SELECT * FROM  {{unit_master}}  WHERE  unit_category_id='".$id."'";          
    
    if($res=$DbExt->rst($stmt)){      
      foreach ($res as $val){                     
        $data_feed[$val['unit_master_id']]=$val['unit_name'];
      }
        return $data_feed; 
    } 
    return false;
  }

   function getShortCode($id)
      {
        $data_feed[] = '';
        $DbExt = new DbExt;
        $stmt = "SELECT * FROM {{unit_category_master}} WHERE unit_category_id='" . $id . "'";
        if ($res = $DbExt->rst($stmt)){
            foreach($res as $val){
              return $val['unit_category_shortcode'];
            }
          }
        return false;
      }

  function getUnitListtypes($id)
      {
        $data_feed[] = '';
        $DbExt = new DbExt;
        $stmt = "SELECT * FROM {{unit_category_master}} WHERE unit_category_id='" . $id . "'";
        if ($res = $DbExt->rst($stmt)){
            foreach($res as $val){
              return $val['unit_category_name'];
            }
          }
        return false;
      }

                  // get total Stock Entry Of Ingridents

                  /*function getTotalQty($ing_id = '')
                    {
                      $mer_id = $this->getMerchantID();
                      $DbExt = new DbExt;
                      $stmt = "SELECT * FROM  {{stock_entry}} WHERE  merchant_id= $mer_id ";
                      if ($res = $DbExt->rst($stmt))
                        {
                        
                        $item_json=isset($res['item_json'])?(array)json_decode($res['item_json']):false;
                        $result = array();
                        foreach ($item_json as $key => $value)
                        {
                        $result[$key]['ingredients'] = $value->ingredients;
                        $result[$key]['qty']=$value->qty;
                        }

                        foreach($result as $key=>$value)
                        {
                        if($value['ingredients'])
                        {
                        $count=$count +  $value['qty'];
                        }
                        }

                        
                        return $res;
                        }
                    }*/

                  public function getTotalQty($ing_id='')
                    {
                      $mer_id=$this->getMerchantID();
                      $DbExt=new DbExt;
                      $stmt="SELECT * FROM {{stock_entry}}   WHERE  merchant_id=$mer_id "; 
                      if ($res=$DbExt->rst($stmt))
                         {   
                               /*  
                               $item_json=isset($res['item_json'])?(array)json_decode($res['item_json']):false;   
                               $result = array();
                               foreach ($item_json as $key => $value) 
                               {
                                   $result[$key]['ingredients'] = $value->ingredients;
                                   $result[$key]['qty']=$value->qty;
                               }
                              
                              foreach($result as $key=>$value)
                              {
                                 if($value['ingredients'])
                                 {
                                   $count=$count +  $value['qty'];

                                 } 

                              }  
                            */
                              
                             return $res;
                        } 
                    }

                  function getUsedOrder()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{order}} where  merchant_id='$mer_id' and order_id='232'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }
                    }

                  function getCookingRecId($id = '')
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{item}} where  merchant_id='$mer_id' and item_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }

                  function getCookingRecJson($id)
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{cooking_rec}} where  merchant_id='$mer_id' and id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }
                    }

                  function getCookingRecJson1990($id)
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select ingridents_json from {{cooking_rec}} where  merchant_id='$mer_id' and id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }
                    }

                  function getCookingJsonFromOrder()
                    {
                    $DbExt = new DbExt;
                    $mer_id = $this->getMerchantID();
                    $stmt = "select * from {{order}} where  merchant_id='$mer_id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }
                    }
  function getSubItemPrice($sub_item_id = '')
    {
      $DbExt = new DbExt;
      $mer_id = $this->getMerchantID();
      $stmt = "SELECT * FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
      if ($res = $DbExt->rst($stmt)){
        if($res[0]['non_taxable'] == 2){
          return $res[0]['price'];
        }else{
          $tax = Yii::app()->functions->getOption('merchant_tax', $mer_id);
          if(isset($tax) && isset($res[0]['price'])){
            $addon_tax = ($res[0]['price'] * $tax)/100;
            return prettyFormat($addon_tax + $res[0]['price']);
          }
        }
      }
    }
  function checkTaxableSubItem($sub_item_id = '')
    {
      $DbExt = new DbExt;
      $mer_id = $this->getMerchantID();
      $stmt = "SELECT * FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
      if ($res = $DbExt->rst($stmt)){
        if($res[0]['non_taxable'] == 2){
          $image.="";
          return $image;
        }else{
           $image1.="<span class=\"label label-light-primary\">Tax</span>";
          // $image.="<img class=\"uk-thumbnail uk-thumbnail-mini\" src=\"".baseUrl()."/upload/tax.png\" style=\"width:10px;\" alt=\"\" title=\"\">";
          return $image1;
        }
      }
    }
  function getSubItemCategory($sub_item_id = '')
    {
      $DbExt = new DbExt;
      $mer_id = $this->getMerchantID();
      $stmt = "SELECT * FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
      if ($res = $DbExt->rst($stmt)){
           return json_decode($res[0]['category']);
        }
      
    }
  function getSubItemTax($sub_item_id = '')
    {
      $DbExt = new DbExt;
      $mer_id = $this->getMerchantID();
      $stmt = "SELECT non_taxable FROM {{subcategory_item}} WHERE merchant_id='$mer_id' AND sub_item_id='$sub_item_id'";
      if ($res = $DbExt->rst($stmt)){
        if(isset($res[0]['non_taxable'])){
          if($res[0]['non_taxable'] ==2){

          }
        }
      }
    }

  function getCookingRecipeeForItemId($item_id = '')
    {
      $DbExt = new DbExt;
      $mer_id = $this->getMerchantID();
      $stmt = "SELECT cooking_rec FROM {{item}} WHERE merchant_id='$mer_id' AND item_id='$item_id'";
      if ($res = $DbExt->rst($stmt)){
        return $res[0];
      }
    }
    /*function getKitchenAllocationId($kitchen_allocation_id)
    {
      $DbExt  = new DbExt;
      $mer_id = $this->getMerchantID();
      $stmt   = "select kitchen_master_id from {{kitchen_allocation}} where merchant_id='$mer_id' AND kitchen_allocation_id = '$kitchen_allocation_id' AND status='publish'";
        if ($res = $DbExt->rst($stmt)){
            return $res[0]['kitchen_master_id'];
          }
        return false;
    }*/
  function getKitchenAllocationName($list = true)
    {
      $lists[] = 'Please select';
      $lists   = '';
      $DbExt   = new DbExt;
      $mer_id  = $this->getMerchantID();
      $stmt = "SELECT * FROM {{kitchen_master}}  where merchant_id='$mer_id' AND status='publish' ORDER BY kitchen_master_id ASC";
      if ($res = $DbExt->rst($stmt)){
        if ($list){
          foreach($res as $val){
            $lists[$val['kitchen_master_id']] = ucwords($val['kitchen_name']);
          }
          return $lists;
        }
        return $res;
      }
      return false;
    }
    /*function getKitchenAllocationChefID($kitchen_master_id)
      {
        $DbExt       = new DbExt;
        $mer_id      = $this->getMerchantID();
        $stmt        = "select chef_id from {{kitchen_allocation}} where merchant_id = '$mer_id' AND kitchen_master_id = '$kitchen_master_id' AND status='publish'";
          if($res = $DbExt->rst($stmt)){
            return $res;
          }
        return false;
      }  */
  function getVendorList($id)
    {
      $data_feed[] = '';
      $DbExt = new DbExt;
      $stmt = "SELECT * FROM {{vendor_master}}  WHERE  vendor_id='" . $id . "'";
      if ($res = $DbExt->rst($stmt))
        {
          foreach($res as $val)
            {
              return $val['vendor_fname'] . ' ' . $val['vendor_lname'];
            }
        }
      return false;
    }

  function getUnitshortcode($id)
    {
      $data_feed[] = '';
      $DbExt   = new DbExt;
      $stmt    = "SELECT * FROM {{unit_master}} WHERE unit_master_id='".$id."'";
      if ($res = $DbExt->rst($stmt)){
        foreach($res as $val){
          return $val['unit_shortcod'];
        }
      }
      return false;
    }
  function getBasicUnitName($id)
    {
      $data_feed[] = '';
      $DbExt   = new DbExt;
      $stmt    = "SELECT * FROM {{unit_master}} WHERE unit_master_id='".$id."'";
      if ($res = $DbExt->rst($stmt)){
        foreach($res as $val){
          return $this->getShortCode($val['unit_category_id']);
          
        }
      }
      return false;
    }
  function getItemUnitName($id)
    {
      $data_feed[] = '';
      $DbExt   = new DbExt;
      $stmt    = "SELECT * FROM {{unit_master}} WHERE unit_master_id='".$id."'";
      if ($res = $DbExt->rst($stmt)){
        foreach($res as $val){
          return $val['unit_shortcod'];
          //return $this->getUnitListtypes($val['unit_category_id']);
        }
      }
      return false;
    }
  function getIngredientsname($id)
    {
      $data_feed[] = '';
      $DbExt = new DbExt;
      $stmt = "SELECT * FROM {{ingredients}}  WHERE ingredients_id= " . FunctionsV3::q($id) . " ";
      if ($res = $DbExt->rst($stmt))
        {
          foreach($res as $val)
            {
              return $val['ingredients_name'];
            }
        }
      return false;
    }

                  
  function useStockList($ingredients_id)
    {
      $data_feed[] = '';
      $DbExt = new DbExt;
      $mer_id = $this->getMerchantID();
      $stmt = "SELECT ingridents_json FROM {{cooking_rec}}  where merchant_id='$mer_id'";
      if ($res = $DbExt->rst($stmt))
        {
          return $res;
        }
      return false;
    }

  function getPaymentTermsMasterList()
    {
      return array(
                    '0' => "DD",
                    '1' => "MM",
                    '2' => "YY"
                  );
    }

  function getFloorCategory1($cat_id = '')
    {
      $mer   = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt  = "SELECT floor_name,floor_id FROM {{floorcategory}} WHERE  floor_id='".$cat_id."' and merchant_id='".$mer."'";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;
    }
    function getFloorCategoryShortList($merchant_id = '')
       {
          $data_feed;
          $DbExt = new DbExt;
          $stmt = "SELECT floor_name,floor_id FROM {{floorcategory}}  WHERE  merchant_id='" . $merchant_id . "' and status='publish'  ";
          if ($res = $DbExt->rst($stmt)){
            return $res;
          }
          return false;
       }

    function getFloorCategoryList($merchant_id = '')
      {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT floor_name,floor_id FROM
    {{floorcategory}}
    WHERE 
    merchant_id='" . $merchant_id . "'
        and status='publish'  ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['floor_id']] = $val['floor_name'];
                        }

                      return $data_feed;
                      }

                    return false;
                    }
                  function getWaiterId()
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "SELECT waiter_id,waiter_name FROM {{waiter}}";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                          $data_feed[$val['waiter_id']] = $val['waiter_name'];
                        }
                      return $data_feed;
                      }
                    return false;
                    }
      /*function getWaiterNamePOS($list = true)
          {
            $data_feed;
            $DbExt = new DbExt;
            $mer_id = $this->getMerchantId();
            $stmt = "SELECT waiter_id,waiter_name FROM {{waiter}} where merchant_id='$mer_id'";
            if ($res = $DbExt->rst($stmt))
              {
                foreach($res as $val)
                  {
                    $data_feed[$val['waiter_id']] = $val['waiter_name'];
                  }
                return $data_feed;
              }
            return false;
          } 
          */
      function getWaiterNamePOS($list = true)
        {
          $lists[] = 'Please select';
          $lists   = '';
          $DbExt   = new DbExt;
          $mer_id  = $this->getMerchantID();
          $stmt    = "SELECT waiter_id,waiter_name FROM {{waiter}}  where merchant_id='$mer_id'  ORDER BY waiter_id ASC";
          if ($res = $DbExt->rst($stmt)){
            if ($list){
              foreach($res as $val){
                $lists[$val['waiter_id']] = ucwords($val['waiter_name']);
              }
              return $lists;
            }
            return $res;
          }
          return false;
        } 
      function getDiscountType($list = true){
        return array("1"  => "Percentage (%)", 
                      "2" => "Amount",
                      "3" => "Voucher");
      }
      function getCountryCode()
        {
          $data_feed;
          $DbExt = new DbExt;
          $stmt = "SELECT * FROM {{location_countries}}";
          if ($res = $DbExt->rst($stmt))
            {
              foreach($res as $val)
                {
                  $data_feed[$val['shortcode']] = $val['phonecode'].'-'.$val['shortcode'];
                }
              return $data_feed;
            }
          return false;
        }                
      function getCountryId()
        {
          $data_feed;
          $DbExt = new DbExt;
          $stmt = "SELECT country_name,country_id FROM {{country_master}} WHERE status='active'";
          if ($res = $DbExt->rst($stmt))
            {
              foreach($res as $val)
                {
                  $data_feed[$val['country_id']] = $val['country_name'];
                }
              return $data_feed;
            }
          return false;
        }


    function getCountryName($countrty_code)
      {
        $data_feed;
        $DbExt = new DbExt;
        $stmt  = "SELECT country_name,country_id FROM {{country_master}}  WHERE status='active' AND LOWER(country_short_code) = '$countrty_code'";
        if ($res = $DbExt->rst($stmt))
          {
            return $res[0];
          }
        return false;
      }              






                  function getStateId($id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT state_name,state_id FROM
    {{state_master}}
    WHERE 
        country_id='$id' and 
      status='active'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['state_id']] = $val['state_name'];
                        }

                      return $data_feed;
                      }

                    return false;
                    }

      function getUnitId($id = '')
        {
          $data_feed;
          $DbExt = new DbExt;
          $stmt = "SELECT unit_id FROM  {{ingredients}}  WHERE  ingredients_id='$id'";
          if ($res = $DbExt->rst($stmt))
            {
              foreach($res as $val)
                {
                  $data[$val['unit_id']] = $this->getUnitList($val['unit_id']);
                }
              return $data;
            }
          return false;
        }

      function getCityId($id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT city_name,city_id FROM
    {{city_master}}
    WHERE 
        state_id='$id' and 
      status='active'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['city_id']] = $val['city_name'];
                        }

                      return $data_feed;
                      }

                    return false;
                    }

    function getFloorTableDataItem($id = '')
      {
        $merchant_id = $this->getMerchantID();
        $DbExt = new DbExt;
        $stmt = "select  FC.merchant_id,FC.floor_id, FC.floor_name, FD.floor_json_details,FC.status,FC.floor_description,
        FD.date_created from  {{floorcategory}} as FC  JOIN {{floordata}} AS FD ON FD.floor_category_id = FC.floor_id 
        where FD.id = '$id' AND  FC.merchant_id ='$merchant_id' AND FC.status='publish' ORDER BY FD.floor_category_id DESC;";
        if($res = $DbExt->rst($stmt))
          {
            return $res[0];
          }
        return false;
      }
  function checkUseTable($floor_id = '')
    {
      $floor   = preg_replace('/\s+/', '', $floor_id);
      $merchant_id = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt  = "SELECT order_id,order_status,table_id,floor_id,time FROM {{kot_order}} WHERE floor_id='" .$floor. "' AND merchant_id ='$merchant_id'";
      if ($res = $DbExt->rst($stmt))
        {
          return $res;
        }
       return false;
       

      //return $res;
      /*$merchant_id = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt = "SELECT * FROM {{floordata}} WHERE floor_category_id='" . $id . "' AND merchant_id ='$merchant_id' LIMIT 0,1";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;*/
    }



                  function getStoreNameForStockEntry($merchant_id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT store_id,store_name FROM
    {{store_mgmt}}
    WHERE 
    merchant_id='" . $merchant_id . "'
        and status='publish'";
                    $html = '';
                    if ($res = $DbExt->rst($stmt))
                      {
                      $html.= '<select class=form-control valid name=\'store_id[]\'>';
                      foreach($res as $val)
                        {

                        // $data_feed[$val['store_id']]=$val['store_name'];

                        $html.= '<option value=' . $val['store_id'] . '>' . $val['store_name'] . '</option>';
                        }

                      $html.= '</select>';
                      return $this->details = $html;
                      }
                    }

                  function getStoreNameStockEntry($merchant_id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT store_id,store_name FROM
    {{store_mgmt}}
    WHERE 
    merchant_id='" . $merchant_id . "'
        and status='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['store_id']] = $val['store_name'];
                        }

                      return $data_feed;
                      }
                    }

                  function getVendorNameForStockEntry($merchant_id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT vendor_id,vendor_fname FROM
    {{vendor_master}}
    WHERE 
    merchant_id='" . $merchant_id . "'
        and status='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['vendor_id']] = $val['vendor_fname'];
                        }

                      return $data_feed;
                      }
                    }

                function getIngredientsForStockEntry($merchant_id = '', $index = '')
                {
                  $data_feed;
                  $DbExt = new DbExt;
                  $stmt = "SELECT ingredients_name,ingredients_id FROM {{ingredients}} WHERE merchant_id='" . $merchant_id . "' AND status='publish' ORDER BY ingredients_name ASC";
                  
                  $html = '';

                  if ($res = $DbExt->rst($stmt))
                  {
                    $html.= '<select class=form-control valid name=\'ingredients[]\' onchange=\'takevalue(this.value,' . $index . ')\' id=\'ingredients' . $index . '\'>';
                    
                    $html.= '<option selected=\'true\' disabled=\'disabled\'>Select Ingridents </option>';
                    
                    foreach($res as $val)
                      {
                        $html.= '<option value=' . $val['ingredients_id'] . '>' . $val['ingredients_name'] . '</option>';
                      }

                    $html.= '</select>';
                    return $this->details = $html;
                  }
                  return false;
                }
                  function getIngredientsStockEntry($merchant_id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT ingredients_name,unit_id FROM
    {{ingredients}}
    WHERE 
    merchant_id='" . $merchant_id . "'
        and status='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['ingredients_id']] = $val['ingredients_name'];
                        }

                      return $data_feed;
                      }

                    return false;
                    }

  function getIngredientsEntry($merchant_id = '')
  {
    $data_feed;
    $DbExt = new DbExt;
    $stmt = "SELECT ingredients_name,ingredients_id FROM {{ingredients}} WHERE  merchant_id='" . $merchant_id . "' and status='publish'  ORDER BY ingredients_name ASC";
    if ($res = $DbExt->rst($stmt))
    {
      foreach($res as $val)
      {
        $data_feed[$val['ingredients_id']] = $val['ingredients_name'];
      }
      return $data_feed;
    }
    return false;
  }

  function getUnitIngredients($Unit_Id = '', $merchant_id = '')
  {
    $unit_cat_id;
    $data_feed_1;
    $DbExt_1 = new DbExt;
    $stmt_1 = "
    SELECT unit_category_id FROM
    {{unit_master}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    and unit_master_id='" . $Unit_Id . "'
    and status='publish'";
    if ($res_1 = $DbExt_1->rst($stmt_1))
    { 
      foreach($res_1 as $val_1)
      {
        $unit_cat_id=$val_1["unit_category_id"];
        
        $data_feed_2;
        $DbExt_2 = new DbExt;
        $stmt = "
        SELECT unit_name,unit_master_id FROM
        {{unit_master}}
        WHERE 
        merchant_id='" . $merchant_id . "'
        and unit_category_id='" . $unit_cat_id . "'
        and status='publish'";
        if ($res_2 = $DbExt_2->rst($stmt))
        { 
          foreach($res_2 as $val_2)
          {
            $data_feed_2[$val_2['unit_master_id']] = $val_2['unit_name'];
          }
          return $data_feed_2;
        }
      }
      return $data_feed_1;
    }
    return false;
  }
  
  function getCatId($ingredients_id,$merchant_id = '')
  {

    $data_feed;
    $DbExt = new DbExt;
    $stmt = "SELECT unit_id FROM {{ingredients}} WHERE merchant_id='" . $merchant_id . "' and ingredients_id='" . $ingredients_id . "' and status='publish'";
    
    if ($res = $DbExt->rst($stmt))
    { 
      foreach($res as $val)
      {
        $data_feed = $val['unit_id'];
      }
      return $data_feed;
    }
    return false; 
  }
  function getUnitTypesData($unit_Id,$merchant_id = '')
  {
    $data_feed;
    $DbExt = new DbExt;
    $stmt = "
    SELECT unit_name,unit_master_id FROM
    {{unit_master}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    and unit_category_id='" . $unit_Id . "'
    and status='publish'";
    
    if ($res = $DbExt->rst($stmt))
    { 
      foreach($res as $val)
      {
        $data_feed[$val['unit_master_id']] = $val['unit_name'];
      }
      return $data_feed;
    }
    return false;
  }

  public function getForTaxType($merchant_id='')
      {
        $data_feed;
        $DbExt=new DbExt;
        $stmt="
        SELECT tax_master_name,tax_master_id,tax_master_type,amount FROM
        {{tax_master}}
        WHERE 
        merchant_id='".$merchant_id."'
            and status='publish' ORDER BY tax_master_id DESC";        

        if ($res=$DbExt->rst($stmt))
            { 
              foreach ($res as $val)
                {
                  $data_feed[$val['amount'].' '.$val['tax_master_type']]=$val['tax_master_name'].'('.$val['tax_master_type'].' '.$val['amount']. ' )' ;
                }
               return $data_feed;  
            }
        return FALSE;
      } 
  function getUnitforIngredients($merchant_id = '', $index = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt  = "SELECT unit_name,unit_master_id FROM {{unit_master}} WHERE  merchant_id='" . $merchant_id . "' and status='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $html = '';
                      $html.= '<select class=form-control valid name=\'units[]\' id=\'units' . $index . '\'>';
                      $html.= '<option selected=\'true\' disabled=\'disabled\'>Select Unit </option>';
                      
                      // foreach($res as $val)
                      //   {
                      //   // $data_feed[$val['unit_id']]=$val['unit_name'];
                      //   $html.= '<option value=' . $val['unit_master_id'] . '>' . $val['unit_name'] . '</option>';
                      //   }
                      $html.= '</select>';
                      return $this->details = $html;
                      }

                    return false;
                    }

  
  
  function getUnitCategoryIngredients($merchant_id = '')
  {
    $data_feed;
    $DbExt = new DbExt;
    $stmt = "SELECT unit_category_name,unit_category_id FROM {{unit_category_master}} WHERE merchant_id='" . $merchant_id . "' and status='publish'";
    if ($res = $DbExt->rst($stmt))
    {
      foreach($res as $val)
      {
        $data_feed[$val['unit_category_id']] = $val['unit_category_name'];
      }
      return $data_feed;
    }
    return false;
  }
  function getUnitCategoryAll()
  {
    $merchant_id=(array) Yii::app()->functions->getMerchantId();
    $data_feed;
    $DbExt = new DbExt;
    $stmt = "SELECT unit_category_name,unit_category_id FROM {{unit_category_master}} WHERE merchant_id='" . $merchant_id[0] . "'  and status='publish'";

    if ($res = $DbExt->rst($stmt))
    {
      foreach($res as $val)
      {
        $data_feed[$val['unit_category_id']] = $val['unit_category_name'];
      }
      return $data_feed;
    }
    return false;
  }
  

  function getTaxType($merchant_id = '', $count = '')
    {
      $data_feed;
      $DbExt = new DbExt;
      $stmt = "SELECT tax_master_name,tax_master_id,tax_master_type,amount FROM {{tax_master}} WHERE  merchant_id='" . $merchant_id . "' and status='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $i = 0;
                      $html = '';
                      $html.= '<select class=form-control valid onchange="item_change(' . $count . ')" name="tax_master_name[]" id="tax_master_name' . $count . '">';
                      foreach($res as $val)
                        {
                        if ($val['amount'] == 0)
                          {
                          $html.= '<option value="' . $val['amount'] . ' ' . $val['tax_master_type'] . '" selected>' . $val['tax_master_name'] . '(' . $val['tax_master_type'] . ' ' . $val['amount'] . ') </option>';
                          }
                          else
                          {
                          $html.= '<option value="' . $val['amount'] . ' ' . $val['tax_master_type'] . '">' . $val['tax_master_name'] . '(' . $val['tax_master_type'] . ' ' . $val['amount'] . ') </option>';
                          }
                        }

                      $html.= '</select>';
                      return $this->details = $html;
                      }

                    return false;
                    }

                  function getAdditionalTaxType($merchant_id = '', $count = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = " SELECT additional_tax_type,additional_tax_id,additional_tax_name,amount FROM {{additional_tax}} WHERE  merchant_id='" . $merchant_id . "' and status='publish'";
                    $html = '';
                    if ($res = $DbExt->rst($stmt))
                      {
                      $html.= '<select class=form-control valid onchange="add_extra_tax(' . $count . ')" name="additional_tax_name[]' . $count . '" id="additional_tax_name' . $count . '">';
                      foreach($res as $val)
                        {
                        if ($val['amount'] == 0)
                          {
                          $html.= '<option value="' . $val['amount'] . ' ' . $val['additional_tax_type'] . '" selected>' . $val['additional_tax_name'] . '(' . $val['additional_tax_type'] . ' ' . $val['amount'] . ') </option>';
                          }
                          else
                          {
                          $html.= '<option value="' . $val['amount'] . ' ' . $val['additional_tax_type'] . '">' . $val['additional_tax_name'] . '(' . $val['additional_tax_type'] . ' ' . $val['amount'] . ') </option>';
                          }
                        }

                      $html.= '</select>';
                      return $this->details = $html;
                      }

                    return false;
                    }
                function getFloorId($merchant_id = '', $floor_name = '')
                  {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "SELECT floor_id,floor_name FROM {{floorcategory}} WHERE  merchant_id='".$merchant_id."' AND floor_name='".$floor_name."' AND status ='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                        return $res[0];
                      }
                  }

                function getFloorTableData($merchant_id = '', $floor_id = '')
                  {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = " SELECT floor_json_details FROM {{floordata}} WHERE  merchant_id='".$merchant_id."' AND floor_category_id='".$floor_id."'";
                   // $html = '';
                    if ($res = $DbExt->rst($stmt))
                      {
                        return $res[0];
                      }
                    }
               function getOrderableData($merchant_id = '', $floor_id = '')
                  {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt  = "SELECT o.order_id,o.merchant_id,o.client_id,ko.floor_id,o.dinein_table_number,o.dinein_number_of_guest,o.date_created from {{order}} as o  join  {{kot_order}} as ko on ko.floor_id = o.dinein_floor_id  where ko.floor_id='$floor_id' AND ko.order_type='dinein' AND o.merchant_id='$merchant_id' group by o.order_id";
                   if($res = $DbExt->rst($stmt)){
                        if(is_array($res)){
                          return $res;  
                        }
                      }
                  }
                function getDineinOrder($merchant_id = '')
                  {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt  = "SELECT ot.order_id,ot.client_id,ot.trans_type,ot.date_created,concat(ct.first_name,' ', ct.last_name) as client_name,ct.contact_phone FROM {{order}} as ot LEFT JOIN {{client}} as ct ON ot.client_id=ct.client_id where ot.merchant_id='".$merchant_id."' and ot.status='Pending' AND ot.trans_type ='dinein' group by ot.order_id order by ot.order_id DESC";
                    if($res = $DbExt->rst($stmt)){
                        if(is_array($res)){
                          return $res;  
                        }
                      }
                  }
                function getDineinItemOrder($merchant_id = '',$client_id = '',$order_id = '')
                  {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt  = "select order_id,client_id,item_id,item_name,qty,completed_qty,item_status,kitchen_id from {{kot_item}} where client_id='".$client_id."' and order_id='".$order_id."'";
                    if($res = $DbExt->rst($stmt)){
                        if(is_array($res)){
                          return $res;  
                        }
                      }
                  }

                  function getAdditionalForTaxType($merchant_id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = " SELECT additional_tax_type,additional_tax_id,additional_tax_name,amount FROM {{additional_tax}}  WHERE  merchant_id='" . $merchant_id . "' and status='publish' ORDER BY additional_tax_id DESC";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['amount'] . ' ' . $val['additional_tax_type']] = $val['additional_tax_name'] . '(' . $val['additional_tax_type'] . ' ' . $val['amount'] . ' )';
                        }

                      return $data_feed;
                      }

                    return false;
                    }

                  function getStockTypeForAll()
                    {
                    return array(
                      '1' => "Percentage %",
                      '2' => " Flat Amount A"
                    );
                    }

                  function getPaymentForVendorTermsList($merchant_id = '')
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "
    SELECT terms_name,terms_id FROM
    {{payment_terms_master}}
    WHERE 
    merchant_id='" . $merchant_id . "'
        and status='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['terms_id']] = $val['terms_name'];
                        }

                      return $data_feed;
                      }

                    return false;
                    }

                  function getPaymentTermMasterListSort($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{payment_terms_master}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['terms_id']] = $val['terms_name'];
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getStoreManagnmentList($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{store_mgmt}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['store_id']] = $val['store_name'];
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getStockEntryListForSort($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{stock_entry}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['stock_entry_id']] = $val['vendor_bill_no'];
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getStockEntry($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{stock_entry}}
      WHERE
      stock_entry_id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY stock_entry_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getCookingRec($cat_id = '')
                    {
                      $mid = $this->getMerchantID();
                      $DbExt = new DbExt;
                      $stmt = "SELECT * FROM {{cooking_rec}}  WHERE id='".$cat_id."' AND merchant_id='$mid' ORDER BY id DESC ";
                      if($res = $DbExt->rst($stmt)){
                        return $res[0];
                      }
                      return false;
                    }

                  function getStoreManagnment($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{store_mgmt}}
      WHERE
      store_id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY store_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getVendorMaster($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{vendor_master}}
      WHERE
      vendor_id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY vendor_id DESC     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getPaymentTermsMaster($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{payment_terms_master}}
      WHERE
      terms_id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY terms_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getStaffManagnment($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{staff_mgmt}}
      WHERE
      staff_mgmt_id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY staff_mgmt_id DESC     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getCheflist($chef_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{chef}}
      WHERE
      chef_id='" . $chef_id . "'
      AND
      merchant_id='$mid'
      ORDER BY chef_id DESC     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getWaiterList($waiter_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{waiter}}
      WHERE
      waiter_id='" . $waiter_id . "'
      AND
      merchant_id='$mid'
      ORDER BY waiter_id DESC     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  public

                  function getAllWaiter()
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{waiter}}
      WHERE
     
      merchant_id='$mid'
      ORDER BY waiter_id DESC     
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  function getCategory3($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{floorcategory}}
      WHERE
      floor_id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY floor_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getCategory4($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{cooking_rec}}
      WHERE
      id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getAllCountry($cat_id = '')
                    {

                    // $mid=$this->getMerchantID();

                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{country_master}}
      WHERE
      country_id='" . $cat_id . "'
      ORDER BY country_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getAllState($cat_id = '')
                    {

                    // $mid=$this->getMerchantID();

                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{state_master}}
      WHERE
      state_id='" . $cat_id . "'
      ORDER BY state_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getAllCity($cat_id = '')
                    {

                    // $mid=$this->getMerchantID();

                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{city_master}}
      WHERE
      city_id='" . $cat_id . "'
      ORDER BY state_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getStaffCategory($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{staff_category}}
      WHERE
      staff_cat_id='" . $cat_id . "'
      AND
      merchant_id='$mid'
      ORDER BY staff_cat_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }
  function getKitchenMaster($id = '')
    {
      $mid   = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt  = "SELECT * FROM {{kitchen_master}} WHERE kitchen_master_id='" . $id . "' AND merchant_id='$mid' ORDER BY kitchen_master_id DESC";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;
    }
  function getChefId($item_id = '')
    {
      $mid   = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt  = "SELECT chef_id FROM {{item}} WHERE item_id='" . $item_id . "' AND merchant_id='".$mid."'";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;
    }
    function get_kitchen_allocation_id($item_id = '')
    {
      $mid   = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt  = "SELECT kitchen_allocation_id FROM {{item}} WHERE item_id='" . $item_id . "' AND merchant_id='".$mid."'";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;
    }
    function get_order_detail_record($updated_order_id,$client_id,$item_id)
    {
      $DbExt = new DbExt;

      if($item_id==0)
      {
        $stmt  = "SELECT id,order_id,client_id,item_id,item_name,order_notes,normal_price,discounted_price,size,qty,cooking_ref,addon,ingredients,non_taxable FROM {{order_details}} WHERE order_id='".$updated_order_id."' AND client_id='".$client_id."'";
      }
      else
      {
        $stmt  = "SELECT id,order_id,client_id,item_id,item_name,order_notes,normal_price,discounted_price,size,qty,cooking_ref,addon,ingredients,non_taxable FROM {{order_details}} WHERE order_id='".$updated_order_id."' AND client_id='".$client_id."' AND item_id='".$item_id."'";  
      }
      
      if ($res = $DbExt->rst($stmt))
      {
        return $res;
      }
      return false;
    }
    function get_kot_item_record($updated_order_id,$client_id,$item_id)
    {
      $mid   = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt  = "SELECT kot_item_id,kot_order_id,order_id,item_id,item_name,qty,completed_qty,price,gross_total,subtotal,client_id,merchant_id,item_status,kitchen_id FROM {{kot_item}} WHERE order_id='".$updated_order_id."' AND client_id='".$client_id."' AND item_id='".$item_id."'  AND merchant_id='".$mid."'";
      
      if ($res = $DbExt->rst($stmt))
      {
        return $res[0];
      }
      return false;
    }
  /*function getKitchenAllocationData($id='')
    {
      $mid   = $this->getMerchantID($id = '');
      $DbExt = new DbExt;
      $stmt  = "SELECT * FROM {{kitchen_allocation}} WHERE kitchen_allocation_id='".$id."' merchant_id='" . $mid."'";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;
    }*/
  /*function getKitchenAllocation($kitchen_allocation_id)
    {
      $mid   = $this->getMerchantID($id = '');
      $DbExt = new DbExt;
      $stmt  = "SELECT * FROM {{kitchen_allocation}} WHERE kitchen_allocation_id='".$kitchen_allocation_id."' AND merchant_id='" . $mid."'";
     
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;
    }*/
   function getchefNameInKitchenScreen($chef_id)
   {
      $mid   = $this->getMerchantID($id = '');
      $DbExt = new DbExt;
      $stmt  = "SELECT chef_name FROM {{chef}} WHERE chef_id='".$chef_id."' AND merchant_id='" . $mid."'";
      if ($res = $DbExt->rst($stmt))
      {
        return $res[0];
      }
      return false;
   }
                      
  function getTaxMaster($id = '')
    {
      $mid   = $this->getMerchantID();
      $DbExt = new DbExt;
      $stmt  = "SELECT * FROM {{tax_master}} WHERE tax_master_id='" . $id . "' AND merchant_id='$mid' ORDER BY tax_master_id DESC";
      if ($res = $DbExt->rst($stmt))
        {
          return $res[0];
        }
      return false;
    }

                  function getAdditionalTax($id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{additional_tax}}
      WHERE
      additional_tax_id='" . $id . "'
      AND
      merchant_id='$mid'
      ORDER BY additional_tax_id DESC      
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getFoodItemCookingList()
                    {
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM
      {{item}}
      where merchant_id=1
         ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  function getFoodItemCookingReceipee($merchant_id = '')
                    {
                    $where = '';
                    if (is_numeric($merchant_id))
                      {
                      $where = " WHERE merchant_id=" . $this->q($merchant_id) . "";
                      }

                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{item}}  
    $where  
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['item_id']] = json_decode($val['cooking_rec']);
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getUnitMaster($cat_id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM  {{unit_master}}  WHERE  unit_master_id='" . $cat_id . "'  AND  merchant_id='$mid' ORDER BY unit_category_id DESC";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getCookingRecipeeIdForRemainingQty($id = '')
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT id,ingridents_json FROM
                 {{cooking_rec}}
                 WHERE
                 merchant_id='$mid'
                  ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      $item_json = array();
                      foreach($res as $key => $value)
                        {
                        $item_json[$value['id']] = isset($value['ingridents_json']) ? (array)json_decode($value['ingridents_json']) : false;
                        }

                      $result = array();
                      $x = 0;
                      foreach($item_json as $key => $value)
                        {
                        foreach($value as $k2 => $v2)
                          {
                          $result[$key][] = $v2->ingredients;
                          $x++;
                          }
                        }

                      $mu_qty = array();
                      foreach($result as $key => $aValue)
                        {
                        foreach($aValue as $value)
                          {
                          if ($value == $id)
                            {
                            $mu_qty[] = $key;
                            }
                            else
                            {
                            }
                          }
                        }

                      return $mu_qty;
                      }

                    return false;
                    }

                  function getIngridentsPosSettings()
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT option_value FROM {{option}} WHERE merchant_id='$mid' and option_name='merchant_ingridents_pos_setings'";
                    if($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }
                    return false;
                    }

                  function getIngridentsSettings()
                    {
                    $mid = $this->getMerchantID();
                    $DbExt = new DbExt;
                    $stmt = "SELECT option_value FROM
                 {{option}}
                 WHERE
                 merchant_id='$mid' and option_name='merchant_ingridents_setings'
                  ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return $res[0];
                      }

                    return false;
                    }

                  function getVendorMasterSort($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{vendor_master}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['vendor_id']] = $val['vendor_fname'];
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getUnitMasterList($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "SELECT * FROM {{unit_master}} WHERE merchant_id='" . $merchant_id . "' ORDER BY sequence ASC";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['unit_id']] = $val['unit_name'];
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getFloorIdFromName($floor_name = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select *  from {{floorcategory}} where floor_name='$floor_name'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      return intval($res[0]['floor_id']);
                      }
                      else
                      {
                      return false;
                      }
                    }

                  function getItem()
                    {
                    $DbExt = new DbExt;
                    $data = '';

                    // $category='%"'.$category_id.'"%';

                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT * FROM
    {{item}}
    WHERE
     merchant_id='$mer_id'
    AND
    status IN ('publish','published')
    ORDER BY sequence ASC
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $multi_option = $this->multiOptionToArray($val['multi_option']);
                        $multi_option_val = $this->multiOptionToArray($val['multi_option_value']);
                        $price = $this->sizePriceToArray($val['price']);
                        $cooking_ref = $this->cookingRefToArray($val['cooking_ref']);
                        $addon_item = $this->addOnItemToArray($val['addon_item'], $multi_option, $multi_option_val);
                        $single_item = 1;
                        $single_details = '';
                        if (!is_array($addon_item) && count($addon_item) <= 1)
                          {
                          if (count($price) <= 1)
                            {
                            $single_item = 2;
                            $single_details['price'] = $price[0]['price'] - $val['discount'];
                            $single_details['size'] = $price[0]['size'];
                            }
                          }

                        if (is_array($cooking_ref) && count($cooking_ref) >= 1)
                          {
                          $single_item = 1;
                          }

                        if (strlen($val['ingredients']) > 4)
                          {
                          $single_item = 1;
                          }

                        $data[] = array(
                          'item_id' => $val['item_id'],
                          'item_name' => $val['item_name'],
                          'item_description' => $val['item_description'],
                          'discount' => $val['discount'],
                          'photo' => $val['photo'],
                          'prices' => $price,
                          'spicydish' => $val['spicydish'],
                          'dish' => $val['dish'],
                          'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                          'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                          'single_item' => $single_item,
                          'single_details' => $single_details,
                          'cooking_rec' => (array)json_decode($val['cooking_rec'])
                          /*'cooking_ref'=>$cooking_ref,
                          'addon_item'=>$addon_item*/
                        );
                        }

                      return $data;
                      }

                    return false;
                    }

                  public

                  function getMerchantUserId()
                    {
                    if (!empty($_SESSION['kr_merchant_user']))
                      {
                      $user = json_decode($_SESSION['kr_merchant_user'], true);

                      // dump($user);

                      if (is_array($user) && count($user) >= 1)
                        {

                        // return ucwords($user[0]->contact_name);

                        if (isset($user[0]['merchant_user_id']))
                          {
                          return $user[0]['merchant_user_id'];
                          }
                        }
                      }

                    return false;
                    }

                  function getItemSequenceById($item_id = '', $addon = true)
                    {
                    $DbExt = new DbExt;
                    $data = '';
                    $mer_id = $this->getMerchantID();
                    $stmt = "SELECT * FROM
    {{item}}
    WHERE
    merchant_item_id ='" . $item_id . "'
        and merchant_id='$mer_id'
    LIMIT 0,1   
    ";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $multi_option = $this->multiOptionToArray($val['multi_option']);
                        $multi_option_val = $this->multiOptionToArray($val['multi_option_value']);
                        $two_flavors_position = $this->multiOptionToArray($val['two_flavors_position']);
                        $require_addon = $this->multiOptionToArray($val['require_addon']);
                        $price = $this->sizePriceToArray($val['price']);
                        $cooking_ref = $this->cookingRefToArray($val['cooking_ref']);
                        $addon_item = $this->addOnItemToArray($val['addon_item'], $multi_option, $multi_option_val, $two_flavors_position, $require_addon);
                        $ingredients = $this->ingredientsToArray($val['ingredients']);
                        $cooking_ref2 = $this->cookingRefToArray2($val['cooking_ref']);
                        if ($addon == true)
                          {
                          $data[] = array(
                            'merchant_id' => $val['merchant_id'],
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'prices' => $price,
                            'cooking_ref' => $cooking_ref,
                            'cooking_ref_trans' => isset($cooking_ref2['cooking_name_trans']) ? $cooking_ref2['cooking_name_trans'] : '',
                            'addon_item' => $addon_item,
                            'ingredients' => $ingredients,
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'two_flavors' => $val['two_flavors']
                          );
                          }
                          else
                          {
                          $data[] = array(
                            'merchant_id' => $val['merchant_id'],
                            'item_id' => $val['item_id'],
                            'item_name' => $val['item_name'],
                            'item_description' => $val['item_description'],
                            'item_name_trans' => !empty($val['item_name_trans']) ? json_decode($val['item_name_trans'], true) : '',
                            'item_description_trans' => !empty($val['item_description_trans']) ? json_decode($val['item_description_trans'], true) : '',
                            'discount' => $val['discount'],
                            'photo' => $val['photo'],
                            'prices' => $price,
                            'ingredients' => $ingredients,
                            'spicydish' => $val['spicydish'],
                            'dish' => $val['dish'],
                            'two_flavors' => $val['two_flavors']
                          );
                          }
                        }

                      return $data;
                      }

                    return false;
                    }

                  function getPosMerchantMenu($merchant_id = '')
                    {
                    $data = '';
                    $this->data = 'list';
                    if ($res = $this->getPosCategoryList21($merchant_id))
                      {
                      foreach($res as $cat_i => $cat_name)
                        {
                        $data[] = array(
                          'category_id' => $cat_i,
                          'category_name' => $cat_name['category_name'],
                          'category_description' => $cat_name['category_description'],
                          'category_name_trans' => !empty($cat_name['category_name_trans']) ? json_decode($cat_name['category_name_trans'], true) : '',
                          'category_description_trans' => !empty($cat_name['category_description_trans']) ? json_decode($cat_name['category_description_trans'], true) : '',
                          'dish' => $cat_name['dish'],
                          'item' => $this->getItemByCategory($cat_i)
                        );
                        }

                      return $data;
                      }

                    return false;
                    }

                  function displayAddOrderHtml($data = '', $cart_item = '')
                    {

                    // $item_array='';

                    $this->code = 2;
                    $mid = isset($data['merchant_id']) ? $data['merchant_id'] : '';
                    $html = '';
                    if (empty($mid))
                      {
                      $this->msg = Yii::t("default", "Merchant ID is empty");
                      return;
                      }

                    $x = 0;

                    // print_r($cart_item);

                    if (is_array($cart_item) && count($cart_item) >= 1)
                      {
                      foreach($cart_item as $key => $val)
                        {
                        $html.= '<div class="item-order-list item-row">';
                        $html.= '<div class="a">' . $val['qty'] . '</div>';
                        $html.= '<div class="b">' . $val['item_name'] . '</div>';
                        $html.= '</div>';
                        $html.= '<div class="manage">';
                        $html.= '<div class="c">';
                        $html.= '<a href="javascript:;" class="edit_item" data-row="' . $key . '" rel="' . $val['item_id'] . '" ><i class="fa fa-edit-square-o"></i></a>';
                        $html.= '<a href="javascript:;" class="delete_item"  data-row="' . $key . '" rel="' . $val['item_id'] . '" ><i class="fa fa-trash-o"></i></a>';
                        $html.= '</div>';
                        $html.= '<div class="d">' . displayPrice(baseCurrency() , prettyFormat($val['gross_total'])) . '</div>';
                        $html.= '</div>';
                        $x++;
                        }
                      }

                    $this->code = 1;
                    $this->msg = $html;
                    $this->details = array(
                      'item-count' => $x,
                      'html' => $html
                    );
                    }

                  function displayPosOrderHTML2($data = '', $cart_item = '', $receipt = false, $new_order_id = '')
                    {
                    $item_array = '';
                    $this->code = 2;
                    $htm = '';
                    $subtotal = 0;
                    $mid = isset($data['merchant_id']) ? $data['merchant_id'] : '';
                    if (empty($mid))
                      {
                      $this->msg = Yii::t("default", "Merchant ID is empty");
                      return;
                      }

                    Yii::app()->functions->data = "list";
                    $food_item = Yii::app()->functions->getFoodItemLists($mid);
                    $subcat_list = Yii::app()->functions->getAddOnLists($mid);

                    // $this->msg($cart_item);
                    // dump($food_item);

                    if (isset($cart_item))
                      {

                      // print_r($cart_item);

                      if (is_array($cart_item) && count($cart_item) >= 1)
                        {
                        $x = 0;

                        // $htm.='<table class="uk-table uk-table-hover uk-table-striped uk-table-condensed">';

                        foreach($cart_item as $key => $val)
                          {
                          $val['notes'] = isset($val['notes']) ? $val['notes'] : "";
                          $size_words = '';
                          $t = !empty($val['price']) ? explode("|", $val['price']) : '';
                          if (is_array($t) && count($t) >= 1)
                            {
                            $val['price'] = $t[0];
                            $size_words = $t[1];
                            }

                          $price = cleanNumber(unPrettyPrice($val['price']));
                          if (!empty($val['discount']))
                            {
                            $val['discount'] = unPrettyPrice($val['discount']);
                            $price = $price - $val['discount'];
                            }

                          $qty = $val['qty'];
                          /** fixed addon qty */
                          $total_price = $val['qty'] * $price;
                          /** check if item is taxable*/

                          // dump($val);

                          $food_taxable = true;
                          if (isset($val['non_taxable']))
                            {
                            if ($val['non_taxable'] == 2)
                              {
                              $food_taxable = false;
                              }
                            }

                          $subtotal = $subtotal + $total_price;
                          if ($food_taxable == false)
                            {
                            $subtotal_non = $subtotal_non + $total_price;
                            }

                          /*$size_words='';
                          if ( $price_size=explodeData($val['price'])){
                          if (isset($price_size[1])){
                          $size_words=$price_size[1];
                          }
                          } */
                          /** Translation */
                          $food_infos = '';
                          $size_info_trans = '';
                          $cooking_ref_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                            {
                            $food_info = $this->getFoodItem($val['item_id']);
                            $food_infos['item_name_trans'] = !empty($food_info['item_name_trans']) ? json_decode($food_info['item_name_trans'], true) : '';
                            if (!empty($size_words))
                              {
                              $size_info_trans = $this->getSizeTranslation($size_words, $mid);
                              }

                            if (!empty($val['cooking_ref']))
                              {
                              $cooking_ref_trans = $this->getCookingTranslation($val['cooking_ref'], $mid);
                              }
                            }

                          $htm.= '<tr class="item-order-list item-row">';

                          // $htm.='<td class="a">'.$val['qty'].'</td>';
                          // second column data
                          // $htm.='<td class="b">'.qTranslate($food_item[$val['item_id']],'item_name',$food_infos);

                          if (!empty($size_words))
                            {

                            // $htm.="(".ucwords(qTranslate($size_words,'size_name',$size_info_trans)).")";

                            }

                          // array value

                          $item_array[$key] = array(
                            'item_id' => $val['item_id'],
                            'item_name' => $food_item[$val['item_id']],
                            'size_words' => $size_words,
                            'qty' => $val['qty'],
                            'normal_price' => prettyFormat($val['price']) ,
                            'discounted_price' => $price,
                            'order_notes' => isset($val['notes']) ? $val['notes'] : '',
                            'cooking_ref' => isset($val['cooking_ref']) ? $val['cooking_ref'] : '',
                            'ingredients' => isset($val['ingredients']) ? $val['ingredients'] : '',
                            'non_taxable' => isset($val['non_taxable']) ? $val['non_taxable'] : 1
                          );

                          //  $htm.=Widgets::displaySpicyIconByID($val['item_id']);

                          if (!empty($val['discount']))
                            {

                            //  $htm.="<p class=\"uk-text-small\">".
                            //  "<span class=\"normal-price\">".displayPrice(baseCurrency(),prettyFormat($val['price']))." </span>".
                            //  "<span class=\"sale-price\">".displayPrice(baseCurrency(),prettyFormat($price))."</span>"
                            //  ."</p>";

                            }
                            else
                            {

                            //  $htm.="<p class=\"uk-text-small\">".
                            // "<span class=\"base-price\">".displayPrice(baseCurrency(),prettyFormat($val['price']))."</span>"
                            // ."</p>";

                            }

                          if (!empty($val['cooking_ref']))
                            {

                            //   $htm.="<p class=\"uk-text-small\">".
                            //  qTranslate($val['cooking_ref'],'cooking_name',$cooking_ref_trans)."</p>";

                            }

                          if (!empty($val['notes']))
                            {

                            //    $htm.="<p class=\"uk-text-small\">".$val['notes']."</p>";

                            }

                          /*ingredients*/
                          if (isset($val['ingredients']))
                            {
                            if (!empty($val['ingredients']))
                              {
                              if (is_array($val['ingredients']) && count($val['ingredients']) >= 1)
                                {

                                //  $htm.="<p class=\"uk-text-small ingredients-label\">".t("Ingredients").":</p>";

                                foreach($val['ingredients'] as $val_ingred)
                                  {

                                  //     $htm.="<p class=\"uk-text-small\">".$val_ingred."</p>";

                                  }
                                }
                              }
                            }

                          // $htm.='</td>';
                          //  complete the second column data
                          // $htm.='<td class="manage">';
                          // //  $htm.='<div class="c" style="width: 57px;">';

                          if ($receipt == false):

                            // $htm.='<a href="javascript:;" class="edit_pos_item" data-row="'.$key.'" rel="'.$val['item_id'].'" >
                            //            <i class="fa fa-edit-square-o"></i>

                            //        </a>';
                            // $htm.='<a href="javascript:;" class="delete_pos_item" data-row="'.$key.'" rel="'.$val['item_id'].'" >
                            // /    <i class="fa fa-trash-o"></i>
                            //   </a>';

                          endif;

                          // $htm.='</td>';
                          // $htm.='<td class="d" style="width: 90px;">'.displayPrice(baseCurrency(),prettyFormat($total_price,$mid)).'</td>';
                          // $htm.='</td>';

                          $htm.= '<div class="clear"></div>';
                          /*SUB ITEM*/

                          // dump($val);
                          // $item_array[$key]['sub_item']=$val['sub_item'];

                          $val['sub_item'] = isset($val['sub_item']) ? $val['sub_item'] : '';
                          if (is_array($val['sub_item']) && count($val['sub_item']) >= 1)
                            {
                            foreach($val['sub_item'] as $cat_id => $val_sub)
                              {
                              if (array_key_exists($cat_id, (array)$subcat_list))
                                {

                                // ** Translation */

                                $subcategory_trans = '';
                                if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                                  {
                                  if ($subcategory_tran = $this->getAddonCategory($cat_id))
                                    {
                                    $subcategory_trans['subcategory_name_trans'] = !empty($subcategory_tran['subcategory_name_trans']) ? json_decode($subcategory_tran['subcategory_name_trans'], true) : '';
                                    }
                                  }

                                //  $htm.='<td class="a"></td>';
                                //   $htm.='<td class="b uk-text-success">'.
                                //  ucwords(qTranslate($subcat_list[$cat_id],'subcategory_name',
                                //  $subcategory_trans)).'</td>';
                                //     $htm.='<div class="clear"></div>';

                                }

                              $addon_qty = 1;
                              foreach($val_sub as $addon_row => $val_subs)
                                {
                                if (isset($val['addon_qty'][$cat_id]))
                                  {
                                  $addon_qty = $val['addon_qty'][$cat_id][$addon_row];
                                  }
                                  else
                                  {
                                  $addon_qty = $addon_qty * $qty;
                                  /** fixed addon qty */
                                  /*if ( in_array($val['item_id'],(array)$added_item)){
                                  $addon_qty=0;
                                  }*/
                                  }

                                $val_subs = explodeData($val_subs);

                                // dump($val_subs);

                                $addon_raw_price = prettyFormat($val_subs[1]);
                                $addon_item_price = unPrettyPrice($val_subs[1]);
                                $addon_item_price = $addon_qty * $addon_item_price;
                                /** two flavor */
                                if ($val['two_flavors'] == 2)
                                  {
                                  if ($val_subs[3] == "")
                                    {
                                    $subtotal+= $addon_item_price;
                                    if ($food_taxable == false)
                                      {
                                      $subtotal_non+= $addon_item_price;
                                      }
                                    }
                                  }
                                  else
                                  {
                                  /** check if item is taxable*/
                                  $subtotal+= $addon_item_price;
                                  if ($food_taxable == false)
                                    {
                                    $subtotal_non+= $addon_item_price;
                                    }
                                  }

                                $item_array[$key]['sub_item'][] = array(
                                  'addon_name' => $val_subs[2],
                                  'addon_category' => $subcat_list[$cat_id],
                                  'addon_qty' => $addon_qty,

                                  // 'addon_price'=>$addon_item_price

                                  'addon_price' => unPrettyPrice($val_subs[1])
                                );
                                /**translation */
                                $addon_name_trans = '';
                                if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                                  {
                                  $addon_name_trans = $this->getAddonTranslation($val_subs[2], $mid);
                                  }

                                //  $htm.='<td class="a">'.$addon_qty.'x</td>';
                                // $htm.='<div class="b uk-text-muted">'."$addon_raw_price ".ucwords(qTranslate($val_subs[2],
                                // 'sub_item_name',$addon_name_trans)).'</div>';
                                //    $htm.='<td class="manage">';

                                if ($addon_item_price != 0)
                                  {

                                  //   $htm.='<td class="d" width="100px">'.displayPrice(baseCurrency(),prettyFormat($addon_item_price)).'</td>';

                                  }
                                  else $htm.= '<td class="d">-</td>';

                                // $htm.='</td>';
                                //  $htm.='<div class="clear"></div>';

                                }
                              }
                            }

                          $htm.= '</td>';
                          $x++;
                          $added_item[] = $val['item_id'];
                          /** fixed addon qty */
                          }

                        $taxable_subtotal = 0;
                        $tax_amt = 0;
                        $tax = Yii::app()->functions->getOption('merchant_tax', $mid);

                        // dump($tax);

                        /*if transaction is pickup*/
                        /*if ($data['delivery_type']=="pickup"){
                        $tax=0;
                        }*/
                        $tax_amt = $tax;
                        $delivery_charges = Yii::app()->functions->getOption('merchant_delivery_charges', $mid);

                        // shipping rates

                        if (isset($_SESSION['shipping_fee']))
                          {
                          if (is_numeric($_SESSION['shipping_fee']))
                            {
                            $delivery_charges = $_SESSION['shipping_fee'];
                            }
                          }

                        // if (isset($data['delivery_charge']) && $data['delivery_charge']>=1){

                        if (isset($data['delivery_charge']))
                          {
                          $delivery_charges = $data['delivery_charge'];
                          }

                        // end shipping rates

                          /*EXTRA DELIVERY COST*/
                        if (!$receipt)
                          {
                          if ($data['delivery_type'] == "delivery")
                            {
                            $delivery_time = isset($_SESSION['kr_delivery_options']['delivery_time']) ? $_SESSION['kr_delivery_options']['delivery_time'] : '';
                            $delivery_date = isset($_SESSION['kr_delivery_options']['delivery_date']) ? $_SESSION['kr_delivery_options']['delivery_date'] : '';
                            if (FunctionsV3::enabledExtraCharges())
                              {
                              $delivery_charges = FunctionsV3::extraDeliveryFee($mid, $delivery_charges, $delivery_time, $delivery_date);
                              }
                            }
                          }

                        /*EXTRA DELIVERY COST*/

                        $merchant_packaging_charge = Yii::app()->functions->getOption('merchant_packaging_charge', $mid);

                        // fixed packaging charge

                        if (isset($data['packaging']))
                          {
                          if ($data['packaging'] > 0)
                            {
                            $merchant_packaging_charge = $data['packaging'];
                            }
                          }

                        if (!empty($delivery_charges))
                          {
                          $delivery_charges = unPrettyPrice($delivery_charges);
                          }
                          else $delivery_charges = 0;
                        /*if transaction is pickup*/

                        // dump($data);

                        if ($data['delivery_type'] == "pickup")
                          {
                          $delivery_charges = 0;
                          }

                        /*VOUCHER*/
                        $has_voucher = false;
                        $less_voucher = 0;
                        $voucher_type = "";
                        $has_voucher_orig = false;
                        $less_voucher_orig = 0;
                        $pts_redeem_amt_orig = 0;
                        $pts_redeem_amt_found = false;
                        $pts_redeem_amt = 0;
                        $order_infos = array();

                        if (isset($_SESSION['voucher_code']))
                          {
                          if (is_array($_SESSION['voucher_code']))
                            {
                            $has_voucher = true;

                            // dump($_SESSION['voucher_code']);

                            $_SESSION['voucher_code']['amount'] = unPrettyPrice($_SESSION['voucher_code']['amount']);
                            if ($_SESSION['voucher_code']['voucher_type'] == "Flatt")
                              {
                              $less_voucher = $_SESSION['voucher_code']['amount'];
                              }
                              else
                              {
                              $less_voucher = $subtotal * ($_SESSION['voucher_code']['amount'] / 100);
                              $voucher_type = normalPrettyPrice($_SESSION['voucher_code']['amount']) . "%";
                              }

                            $_SESSION['less_voucher'] = $less_voucher;
                            }
                          }

                        if ($receipt == true)
                          {
                          $order_ids = isset($data['order_id']) ? $data['order_id'] : '';
                          if (isset($_GET['id']))
                            {
                            $order_ids = $_GET['id'];
                            }

                          $order_infos = $this->getOrderInfo($order_ids);

                          // dump($order_infos);

                          if (!empty($order_infos['voucher_code']))
                            {
                            $has_voucher = true;
                            if ($order_infos['voucher_type'] == "Flatt")
                              {
                              $less_voucher = $order_infos['voucher_amount'];
                              }
                              else
                              {
                              $voucher_type = normalPrettyPrice((integer)$order_infos['voucher_amount']) . "%";
                              $less_voucher = $subtotal * ($order_infos['voucher_amount'] / 100);
                              }
                            }
                          }

                        if ($less_voucher == true)
                          {
                          $subtotal = $subtotal - $less_voucher;
                          /** check if item is taxable*/
                          if ($food_taxable == false)
                            {
                            $subtotal_non = $subtotal_non - $less_voucher;
                            }
                          }

                        /*PROMO STARTS HERE*/
                        $show_discount = false;
                        $discounted_amount = 0;
                        $merchant_discount_amount = 0;
                        if ($receipt == true)
                          {
                          $_GET['id'] = isset($_GET['id']) ? $_GET['id'] : $new_order_id;
                          if ($promo_res = $this->getOrderDiscount($_GET['id']))
                            {
                            if ($promo_res['discounted_amount'] >= 0.1)
                              {
                              $show_discount = true;
                              $merchant_discount_amount = number_format($promo_res['discount_percentage'], 0);
                              $discounted_amount = $promo_res['discounted_amount'];
                              $subtotal = $subtotal - $discounted_amount;
                              /** check if item is taxable*/
                              if ($food_taxable == false)
                                {
                                $subtotal_non = $subtotal_non - $discounted_amount;
                                }
                              }
                            }
                          }
                          else
                          {
                          if ($promo_res = Yii::app()->functions->getMerchantOffersActive($mid))
                            {
                            $merchant_spend_amount = $promo_res['offer_price'];
                            $merchant_discount_amount = number_format($promo_res['offer_percentage'], 0);
                            if ($subtotal >= $merchant_spend_amount)
                              {
                              $show_discount = true;
                              $merchant_discount_amount1 = $merchant_discount_amount / 100;
                              $discounted_amount = $subtotal * $merchant_discount_amount1;
                              $subtotal = $subtotal - $discounted_amount;
                              /** check if item is taxable*/
                              if ($food_taxable == false)
                                {
                                $subtotal_non = $subtotal_non - $discounted_amount;
                                }
                              }
                            }
                          }

                        /**above sub total free delivery*/
                        $free_delivery = false;
                        if ($data['delivery_type'] == "delivery")
                          {
                          $free_delivery_above_price = Yii::app()->functions->getOption("free_delivery_above_price", $mid);
                          if (!empty($free_delivery_above_price))
                            {
                            if ($subtotal >= $free_delivery_above_price)
                              {
                              $delivery_charges = 0;
                              $free_delivery = true;
                              }
                            }
                          }

                        /**above sub total free delivery*/
                        /** packaging incremental*/
                        if (Yii::app()->functions->getOption("merchant_packaging_increment", $mid) == 2)
                          {
                          if (!isset($data['packaging']))
                            {
                            $total_cart_item = 0;
                            foreach($cart_item as $cart_item_x)
                              {
                              $total_cart_item+= $cart_item_x['qty'];
                              }

                            $merchant_packaging_charge = $total_cart_item * $merchant_packaging_charge;
                            }
                          }

                        if (!empty($tax))
                          {
                          $tax = $tax / 100;
                          /** check if item is taxable*/
                          $temp_delivery_charges = $delivery_charges;
                          if (Yii::app()->functions->getOption("merchant_tax_charges", $merchant_id) == 2)
                            {
                            $temp_delivery_charges = 0;
                            }

                          if ($receipt == true)
                            {
                            if (isset($data['donot_apply_tax_delivery']))
                              {
                              if ($data['donot_apply_tax_delivery'] == 2)
                                {
                                $temp_delivery_charges = 0;
                                }
                              }
                            }

                          if ($subtotal_non >= 1)
                            {
                            $temp_subtotal = $subtotal - $subtotal_non;
                            $taxable_subtotal = ($temp_subtotal + $temp_delivery_charges + $merchant_packaging_charge) * $tax;
                            }
                            else $taxable_subtotal = ($subtotal + $delivery_charges + $merchant_packaging_charge) * $tax;
                          /*dump($subtotal);
                          dump($subtotal_non);
                          dump("taxable_subtotal=>".$taxable_subtotal);*/
                          }

                        $total = $subtotal + $taxable_subtotal + $delivery_charges + $merchant_packaging_charge;

                        // $htm.='<td class="summary-wrap">';

                        if ($has_voucher == true)
                          {
                          if ($show_discount == true):

                            // $htm.='<td class="a">'.t("Discount")." $merchant_discount_amount%".  ':</td>';
                            // $htm.='<td class="manage manage-ux">';
                            //   $htm.='<td class="b">('.displayPrice(baseCurrency(),prettyFormat($discounted_amount,$mid)).')</td>';
                            // $htm.='</td>';

                          endif;
                          /*$cart_subtotal_raw=$subtotal+$less_voucher;
                          $htm.="<span class=\"cart_subtotal_raw\" data-value=\"$cart_subtotal_raw\" ></span>";*/
                          $htm.= '<td class="a">' . Yii::t("default", "Sub Total") . ':</td >';
                          $htm.= '<td class="manage">';
                          $htm.= '<td  class="b cart_subtotal">' . displayPrice(baseCurrency() , prettyFormat($subtotal + $less_voucher, $mid)) . '</td >';
                          $htm.= '</td >';
                          if ($receipt == true)
                            {
                            $voucher_code = " - " . $order_infos['voucher_code'] . "";
                            }
                            else $voucher_code = '';

                          // $htm.='<div class="a">'.Yii::t("default","Less Voucher")." ".$voucher_type.':</div>';
                          //  $htm.='<div class="manage">';
                          //    $htm.='<div class="b">-'.displayPrice(baseCurrency(),prettyFormat($less_voucher,$mid)).'</div>';
                          //  $htm.='</div>';

                          $htm.= '<div class="a">' . Yii::t("default", "Sub Total") . ':</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="b">' . displayPrice(baseCurrency() , prettyFormat($subtotal, $mid)) . '</div>';
                          $htm.= '</div>';
                          }
                          else
                          {
                          if ($show_discount == true):
                            $htm.= '<div class="a">' . t("Discount") . " $merchant_discount_amount%" . ':</div>';
                            $htm.= '<div class="manage manage-ux">';
                            $htm.= '<div class="b">(' . displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)) . ')</div>';
                            $htm.= '</div>';
                          endif;
                          /*$cart_subtotal_raw=$subtotal;
                          $htm.="<span class=\"cart_subtotal_raw\" data-value=\"$cart_subtotal_raw\" ></span>";*/
                          $htm.= '<tr>';
                          $htm.= '<td class="a">' . Yii::t("default", "Sub Total") . ':</td>';
                          $htm.= '<td class="manage">';
                          $htm.= '<div class="b cart_subtotal">' . displayPrice(baseCurrency() , prettyFormat($subtotal, $mid)) . '</td>';
                          $htm.= '</td>';
                          $htm.= '</tr>';
                          }

                        if (!empty($delivery_charges))
                          {

                          // $htm.='<div class="a">'.Yii::t("default","Delivery Fee").':</div>';
                          //  $htm.='<div class="manage">';
                          //    $htm.='<div class="b">'.displayPrice(baseCurrency(),prettyFormat($delivery_charges,$mid)).'</div>';
                          // $htm.='</div>';

                          }

                        if ($free_delivery == true)
                          {

                          //    $htm.='<div class="a">'.Yii::t("default","Delivery Fee").':</div>';
                          //   $htm.='<div class="manage">';
                          //    $htm.='<div class="b">'.t("Free").'</div>';
                          //  $htm.='</div>';

                          }

                        if (!empty($merchant_packaging_charge))
                          {

                          // $htm.='<div class="a">'.Yii::t("default","Packaging").':</div>';
                          // $htm.='<div class="manage">';
                          //   $htm.='<div class="b">'.displayPrice(baseCurrency(),prettyFormat($merchant_packaging_charge,$mid)).'</div>';
                          //  $htm.='</div>';

                          }

                        if (!empty($tax))
                          {

                          // $htm.='<div class="a">'.Yii::t("default","Tax").' '.$tax_amt.'% :</div>';
                          // $htm.='<div class="manage">';
                          //  $htm.='<div class="b">'.displayPrice(baseCurrency(),prettyFormat($taxable_subtotal,$mid)).'</div>';
                          // $htm.='</div>';

                          }

                        if (isset($data['cart_tip_value']))
                          {
                          if ($data['cart_tip_value'] >= 0.1)
                            {

                            // $htm.='<div class="a">'.Yii::t("default","Tips").' '.
                            // number_format($data['cart_tip_percentage'],0).'% :</div>';
                            // $htm.='<div class="manage">';
                            //  $htm.='<div class="b">'.displayPrice(baseCurrency(),prettyFormat($data['cart_tip_value'],$mid)).'</div>';
                            //  $htm.='</div>';

                            $total+= $data['cart_tip_value'];
                            }
                          }

                        if (isset($data['card_fee']))
                          {
                          if ($data['card_fee'] >= 0.1)
                            {

                            // $htm.='<div class="a">'.Yii::t("default","Card Fee").':</div>';
                            // $htm.='<div class="manage">';
                            // $htm.='<div class="b">'.displayPrice(baseCurrency(),prettyFormat($data['card_fee'],$mid)).'</div>';

                            $htm.= '</div>';
                            $total+= $data['card_fee'];
                            }
                          }

                        $htm.= '<tr >';
                        $htm.= '<td class="a bold cart_total_wrap">' . Yii::t("default", "Total") . ':</td>';
                        $htm.= '<td class="manage">';
                        $htm.= '<div class="b bold cart_total">' . displayPrice(baseCurrency() , prettyFormat($total, $mid)) . '</div>';
                        $htm.= '</td>';
                        $htm.= '</td>';

                        // $htm.='</tr>';
                        // $htm.='</table>';

                        $htm.= CHtml::hiddenField("subtotal_order", unPrettyPrice($subtotal + $less_voucher));
                        $htm.= CHtml::hiddenField("subtotal_order2", unPrettyPrice($subtotal));
                        $htm.= CHtml::hiddenField("subtotal_extra_charge", unPrettyPrice($delivery_charges + $merchant_packaging_charge + $taxable_subtotal));
?>
<?php
                        $item_array_total = array(
                          'subtotal' => $subtotal,
                          'taxable_total' => $taxable_subtotal,
                          'delivery_charges' => $delivery_charges,
                          'total' => $total,
                          'tax' => $tax,
                          'tax_amt' => $tax_amt,
                          'curr' => baseCurrency() ,
                          'mid' => $mid,
                          'discounted_amount' => $discounted_amount,
                          'merchant_discount_amount' => $merchant_discount_amount,
                          'merchant_packaging_charge' => $merchant_packaging_charge
                        );
                        /*dump($data);
                        dump($htm);*/
                        $this->code = 1;
                        $this->msg = $htm;
                        $this->details = array(
                          'item-count' => $x,
                          'html' => $htm,
                          'raw' => array(
                            'item' => $item_array,
                            'total' => $item_array_total
                          )
                        );
                        }
                        else $this->msg = Yii::t("default", "No Items Added in POS");
                      }
                      else $this->msg = Yii::t("default", "No Items Added in POS");
                    }

                  function displaysplit($data = '', $cart_item = '', $receipt = false, $new_order_id = '')
                    {
                    $item_array = '';
                    $this->code = 2;
                    $htm = '';
                    $subtotal = 0;
                    $mid = isset($data['merchant_id']) ? $data['merchant_id'] : '';
                    if (empty($mid))
                      {
                      $this->msg = Yii::t("default", "Merchant ID is empty");

                      return;
                      }

                    Yii::app()->functions->data = "list";
                    $food_item = Yii::app()->functions->getFoodItemLists($mid);
                    $subcat_list = Yii::app()->functions->getAddOnLists($mid);

                    // $this->msg($cart_item);
                    // dump($food_item);
                    // $cart_item=json_decode(json_encode($cart_item), true);

                    if (isset($cart_item))
                      {

                      // print_r($cart_item);

                      if (is_array($cart_item) && count($cart_item) >= 1)
                        {

                          
                        $x = 0;
                        $htm.= '<table class="table items table-striped table-bordered table-condensed table-hover">';
                        foreach($cart_item as $key => $val)
                          {
                          $val['notes'] = isset($val['notes']) ? $val['notes'] : "";
                          $size_words = '';
                          $t = !empty($val['price']) ? explode("|", $val['price']) : '';
                          if (is_array($t) && count($t) >= 1)
                            {
                            $val['price'] = $t[0];
                            $size_words = $t[1];
                            }

                          $price = cleanNumber(unPrettyPrice($val['price']));
                          if (!empty($val['discount']))
                            {
                            $val['discount'] = unPrettyPrice($val['discount']);
                            $price = $price - $val['discount'];
                            }

                          $qty = $val['qty'];
                          /** fixed addon qty */
                          $total_price = $val['qty'] * $price;
                          /** check if item is taxable*/

                          // dump($val);

                          $food_taxable = true;
                          if (isset($val['non_taxable']))
                            {
                            if ($val['non_taxable'] == 2)
                              {
                              $food_taxable = false;
                              }
                            }

                          $subtotal = $subtotal + $total_price;
                          if ($food_taxable == false)
                            {
                            $subtotal_non = $subtotal_non + $total_price;
                            }

                          /*$size_words='';
                          if ( $price_size=explodeData($val['price'])){
                          if (isset($price_size[1])){
                          $size_words=$price_size[1];
                          }
                          } */
                          /** Translation */
                          $food_infos = '';
                          $size_info_trans = '';
                          $cooking_ref_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                            {
                            $food_info = $this->getFoodItem($val['item_id']);
                            $food_infos['item_name_trans'] = !empty($food_info['item_name_trans']) ? json_decode($food_info['item_name_trans'], true) : '';
                            if (!empty($size_words))
                              {
                              $size_info_trans = $this->getSizeTranslation($size_words, $mid);
                              }

                            if (!empty($val['cooking_ref']))
                              {
                              $cooking_ref_trans = $this->getCookingTranslation($val['cooking_ref'], $mid);
                              }
                            }

                          $htm.= '<tr class="item-order-list item-row">';

                          // second column data

                          $htm.= '<td class="b">' . qTranslate($food_item[$val['item_id']], 'item_name', $food_infos);
                          if (!empty($size_words))
                            {
                            $htm.= "(" . ucwords(qTranslate($size_words, 'size_name', $size_info_trans)) . ")";
                            }

                          // array value

                          $item_array[$key] = array(
                            'item_id' => $val['item_id'],
                            'item_name' => $food_item[$val['item_id']],
                            'size_words' => $size_words,
                            'qty' => $val['qty'],
                            'normal_price' => prettyFormat($val['price']) ,
                            'discounted_price' => $price,
                            'order_notes' => isset($val['notes']) ? $val['notes'] : '',
                            'cooking_ref' => isset($val['cooking_ref']) ? $val['cooking_ref'] : '',
                            'ingredients' => isset($val['ingredients']) ? $val['ingredients'] : '',
                            'non_taxable' => isset($val['non_taxable']) ? $val['non_taxable'] : 1
                          );
                          $htm.= Widgets::displaySpicyIconByID($val['item_id']);
                          if (!empty($val['discount']))
                            {
                            $htm.= "<p class=\"uk-text-small\">" . "<span class=\"normal-price\">" . displayPrice(baseCurrency() , prettyFormat($val['price'])) . " </span>" . "<span class=\"sale-price\">" . displayPrice(baseCurrency() , prettyFormat($price)) . "</span>" . "</p>";
                            }
                            else
                            {
                            $htm.= "<p class=\"uk-text-small\">" . "<span class=\"base-price\">" . displayPrice(baseCurrency() , prettyFormat($val['price'])) . "</span>" . "</p>";
                            }

                          if (!empty($val['cooking_ref']))
                            {
                            $htm.= "<p class=\"uk-text-small\">" . qTranslate($val['cooking_ref'], 'cooking_name', $cooking_ref_trans) . "</p>";
                            }

                          if (!empty($val['notes']))
                            {
                            $htm.= "<p class=\"uk-text-small\">" . $val['notes'] . "</p>";
                            }

                          /*ingredients*/
                          if (isset($val['ingredients']))
                            {
                            if (!empty($val['ingredients']))
                              {
                              if (is_array($val['ingredients']) && count($val['ingredients']) >= 1)
                                {
                                $htm.= "<p class=\"uk-text-small ingredients-label\">" . t("Ingredients") . ":</p>";
                                foreach($val['ingredients'] as $val_ingred)
                                  {
                                  $htm.= "<p class=\"uk-text-small\">" . $val_ingred . "</p>";
                                  }
                                }
                              }
                            }

                          $htm.= '</td>';
                          $htm.= '<td class="a">' . $val['qty'] . '</td>';

                          //  complete the second column data

                          $htm.= '<td class="d" style="width: 90px;">' . displayPrice(baseCurrency() , prettyFormat($total_price, $mid)) . '</td>';
                          $htm.= '</td>';
                          $htm.= '<div class="clear"></div>';
                          $htm.= '<td class="manage">';
                          $htm.= '<div class="c" style="width: 57px;">';
                          if ($receipt == false):



                            $htm.= '<a href="javascript:;" class="edit_pos_item" data-row="' . $key . '" rel="' . $val['item_id'] . '" >
                              <i class="fa fa-edit-square-o"></i></a>';
                            $htm.= '<a href="javascript:;" class="delete_pos_item" data-row="' . $key . '" rel="' . $val['item_id'] . '" >
                             <i class="fa fa-trash-o"></i></a>';
                          endif;
                          $htm.= '</td>';
                          /*SUB ITEM*/

                          // dump($val);
                          // $item_array[$key]['sub_item']=$val['sub_item'];

                          $val['sub_item'] = isset($val['sub_item']) ? $val['sub_item'] : '';
                          if (is_array($val['sub_item']) && count($val['sub_item']) >= 1)
                            {
                            foreach($val['sub_item'] as $cat_id => $val_sub)
                              {
                              if (array_key_exists($cat_id, (array)$subcat_list))
                                {

                                // ** Translation */

                                $subcategory_trans = '';
                                if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                                  {
                                  if ($subcategory_tran = $this->getAddonCategory($cat_id))
                                    {
                                    $subcategory_trans['subcategory_name_trans'] = !empty($subcategory_tran['subcategory_name_trans']) ? json_decode($subcategory_tran['subcategory_name_trans'], true) : '';
                                    }
                                  }

                                $htm.= '<td class="a"></td>';
                                $htm.= '<td class="b uk-text-success">' . ucwords(qTranslate($subcat_list[$cat_id], 'subcategory_name', $subcategory_trans)) . '</td>';
                                $htm.= '<div class="clear"></div>';
                                }

                              $addon_qty = 1;
                              foreach($val_sub as $addon_row => $val_subs)
                                {
                                if (isset($val['addon_qty'][$cat_id]))
                                  {
                                  $addon_qty = $val['addon_qty'][$cat_id][$addon_row];
                                  }
                                  else
                                  {
                                  $addon_qty = $addon_qty * $qty;
                                  /** fixed addon qty */
                                  /*if ( in_array($val['item_id'],(array)$added_item)){
                                  $addon_qty=0;
                                  }*/
                                  }

                                $val_subs = explodeData($val_subs);

                                // dump($val_subs);

                                $addon_raw_price = prettyFormat($val_subs[1]);
                                $addon_item_price = unPrettyPrice($val_subs[1]);
                                $addon_item_price = $addon_qty * $addon_item_price;
                                /** two flavor */
                                if ($val['two_flavors'] == 2)
                                  {
                                  if ($val_subs[3] == "")
                                    {
                                    $subtotal+= $addon_item_price;
                                    if ($food_taxable == false)
                                      {
                                      $subtotal_non+= $addon_item_price;
                                      }
                                    }
                                  }
                                  else
                                  {
                                  /** check if item is taxable*/
                                  $subtotal+= $addon_item_price;
                                  if ($food_taxable == false)
                                    {
                                    $subtotal_non+= $addon_item_price;
                                    }
                                  }

                                $item_array[$key]['sub_item'][] = array(
                                  'addon_name' => $val_subs[2],
                                  'addon_category' => $subcat_list[$cat_id],
                                  'addon_qty' => $addon_qty,

                                  // 'addon_price'=>$addon_item_price

                                  'addon_price' => unPrettyPrice($val_subs[1])
                                );
                                /**translation */
                                $addon_name_trans = '';
                                if ($this->getOptionAdmin("enabled_multiple_translation") == 2)
                                  {
                                  $addon_name_trans = $this->getAddonTranslation($val_subs[2], $mid);
                                  }

                                $htm.= '<td class="a">' . $addon_qty . 'x</td>';
                                $htm.= '<div class="b uk-text-muted">' . "$addon_raw_price " . ucwords(qTranslate($val_subs[2], 'sub_item_name', $addon_name_trans)) . '</div>';
                                $htm.= '<td class="manage">';
                                if ($addon_item_price != 0)
                                  {
                                  $htm.= '<td class="d" width="100px">' . displayPrice(baseCurrency() , prettyFormat($addon_item_price)) . '</td>';
                                  }
                                  else $htm.= '<td class="d">-</td>';
                                $htm.= '</td>';
                                $htm.= '<div class="clear"></div>';
                                }
                              }
                            }

                          $htm.= '</td>';
                          $x++;
                          $added_item[] = $val['item_id'];
                          /** fixed addon qty */
                          }

                        $taxable_subtotal = 0;
                        $tax_amt = 0;
                        $tax = Yii::app()->functions->getOption('merchant_tax', $mid);

                        // dump($tax);

                        /*if transaction is pickup*/
                        /*if ($data['delivery_type']=="pickup"){
                        $tax=0;
                        }*/
                        $tax_amt = $tax;
                        $delivery_charges = Yii::app()->functions->getOption('merchant_delivery_charges', $mid);

                        // shipping rates

                        if (isset($_SESSION['shipping_fee']))
                          {
                          if (is_numeric($_SESSION['shipping_fee']))
                            {
                            $delivery_charges = $_SESSION['shipping_fee'];
                            }
                          }

                        // if (isset($data['delivery_charge']) && $data['delivery_charge']>=1){

                        if (isset($data['delivery_charge']))
                          {
                          $delivery_charges = $data['delivery_charge'];
                          }

                        // end shipping rates

                        $merchant_packaging_charge = Yii::app()->functions->getOption('merchant_packaging_charge', $mid);

                        // fixed packaging charge

                        if (isset($data['packaging']))
                          {
                          if ($data['packaging'] > 0)
                            {
                            $merchant_packaging_charge = $data['packaging'];
                            }
                          }

                        if (!empty($delivery_charges))
                          {
                          $delivery_charges = unPrettyPrice($delivery_charges);
                          }
                          else $delivery_charges = 0;
                        /*if transaction is pickup*/

                        // dump($data);

                        if ($data['delivery_type'] == "pickup")
                          {
                          $delivery_charges = 0;
                          }

                        /*VOUCHER*/
                        $has_voucher = false;
                        $less_voucher = 0;
                        $voucher_type = "";
                        if (isset($_SESSION['voucher_code']))
                          {
                          if (is_array($_SESSION['voucher_code']))
                            {
                            $has_voucher = true;

                            // dump($_SESSION['voucher_code']);

                            $_SESSION['voucher_code']['amount'] = unPrettyPrice($_SESSION['voucher_code']['amount']);
                            if ($_SESSION['voucher_code']['voucher_type'] == "Flatt")
                              {
                              $less_voucher = $_SESSION['voucher_code']['amount'];
                              }
                              else
                              {
                              $less_voucher = $subtotal * ($_SESSION['voucher_code']['amount'] / 100);
                              $voucher_type = normalPrettyPrice($_SESSION['voucher_code']['amount']) . "%";
                              }

                            $_SESSION['less_voucher'] = $less_voucher;
                            }
                          }

                        if ($receipt == true)
                          {
                          $order_ids = isset($data['order_id']) ? $data['order_id'] : '';
                          if (isset($_GET['id']))
                            {
                            $order_ids = $_GET['id'];
                            }

                          $order_infos = $this->getOrderInfo($order_ids);

                          // dump($order_infos);

                          if (!empty($order_infos['voucher_code']))
                            {
                            $has_voucher = true;
                            if ($order_infos['voucher_type'] == "Flatt")
                              {
                              $less_voucher = $order_infos['voucher_amount'];
                              }
                              else
                              {
                              $voucher_type = normalPrettyPrice((integer)$order_infos['voucher_amount']) . "%";
                              $less_voucher = $subtotal * ($order_infos['voucher_amount'] / 100);
                              }
                            }
                          }

                        if ($less_voucher == true)
                          {
                          $subtotal = $subtotal - $less_voucher;
                          /** check if item is taxable*/
                          if ($food_taxable == false)
                            {
                            $subtotal_non = $subtotal_non - $less_voucher;
                            }
                          }

                        /*PROMO STARTS HERE*/
                        $show_discount = false;
                        $discounted_amount = 0;
                        $merchant_discount_amount = 0;
                        if ($receipt == true)
                          {
                          $_GET['id'] = isset($_GET['id']) ? $_GET['id'] : $new_order_id;
                          if ($promo_res = $this->getOrderDiscount($_GET['id']))
                            {
                            if ($promo_res['discounted_amount'] >= 0.1)
                              {
                              $show_discount = true;
                              $merchant_discount_amount = number_format($promo_res['discount_percentage'], 0);
                              $discounted_amount = $promo_res['discounted_amount'];
                              $subtotal = $subtotal - $discounted_amount;
                              /** check if item is taxable*/
                              if ($food_taxable == false)
                                {
                                $subtotal_non = $subtotal_non - $discounted_amount;
                                }
                              }
                            }
                          }
                          else
                          {
                          if ($promo_res = Yii::app()->functions->getMerchantOffersActive($mid))
                            {
                            $merchant_spend_amount = $promo_res['offer_price'];
                            $merchant_discount_amount = number_format($promo_res['offer_percentage'], 0);
                            if ($subtotal >= $merchant_spend_amount)
                              {
                              $show_discount = true;
                              $merchant_discount_amount1 = $merchant_discount_amount / 100;
                              $discounted_amount = $subtotal * $merchant_discount_amount1;
                              $subtotal = $subtotal - $discounted_amount;
                              /** check if item is taxable*/
                              if ($food_taxable == false)
                                {
                                $subtotal_non = $subtotal_non - $discounted_amount;
                                }
                              }
                            }
                          }

                        /**above sub total free delivery*/
                        $free_delivery = false;
                        if ($data['delivery_type'] == "delivery")
                          {
                          $free_delivery_above_price = Yii::app()->functions->getOption("free_delivery_above_price", $mid);
                          if (!empty($free_delivery_above_price))
                            {
                            if ($subtotal >= $free_delivery_above_price)
                              {
                              $delivery_charges = 0;
                              $free_delivery = true;
                              }
                            }
                          }

                        /**above sub total free delivery*/
                        /** packaging incremental*/
                        if (Yii::app()->functions->getOption("merchant_packaging_increment", $mid) == 2)
                          {
                          if (!isset($data['packaging']))
                            {
                            $total_cart_item = 0;
                            foreach($cart_item as $cart_item_x)
                              {
                              $total_cart_item+= $cart_item_x['qty'];
                              }

                            $merchant_packaging_charge = $total_cart_item * $merchant_packaging_charge;
                            }
                          }

                        if (!empty($tax))
                          {
                          $tax = $tax / 100;
                          /** check if item is taxable*/
                          $temp_delivery_charges = $delivery_charges;
                          if (Yii::app()->functions->getOption("merchant_tax_charges", $merchant_id) == 2)
                            {
                            $temp_delivery_charges = 0;
                            }

                          if ($receipt == true)
                            {
                            if (isset($data['donot_apply_tax_delivery']))
                              {
                              if ($data['donot_apply_tax_delivery'] == 2)
                                {
                                $temp_delivery_charges = 0;
                                }
                              }
                            }

                          if ($subtotal_non >= 1)
                            {
                            $temp_subtotal = $subtotal - $subtotal_non;
                            $taxable_subtotal = ($temp_subtotal + $temp_delivery_charges + $merchant_packaging_charge) * $tax;
                            }
                            else $taxable_subtotal = ($subtotal + $delivery_charges + $merchant_packaging_charge) * $tax;
                          /*dump($subtotal);
                          dump($subtotal_non);
                          dump("taxable_subtotal=>".$taxable_subtotal);*/
                          }

                        $total = $subtotal + $taxable_subtotal + $delivery_charges + $merchant_packaging_charge;
                        $htm.= '<td class="summary-wrap">';
                        if ($has_voucher == true)
                          {
                          if ($show_discount == true):
                            $htm.= '<td class="a">' . t("Discount") . " $merchant_discount_amount%" . ':</td>';
                            $htm.= '<td class="manage manage-ux">';
                            $htm.= '<td class="b">(' . displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)) . ')</td>';
                            $htm.= '</td>';
                          endif;
                          /*$cart_subtotal_raw=$subtotal+$less_voucher;
                          $htm.="<span class=\"cart_subtotal_raw\" data-value=\"$cart_subtotal_raw\" ></span>";*/
                          $htm.= '<td class="a">' . Yii::t("default", "Sub Total") . ':</td >';
                          $htm.= '<td class="manage">';
                          $htm.= '<td  class="b cart_subtotal">' . displayPrice(baseCurrency() , prettyFormat($subtotal + $less_voucher, $mid)) . '</td >';
                          $htm.= '</td >';
                          if ($receipt == true)
                            {
                            $voucher_code = " - " . $order_infos['voucher_code'] . "";
                            }
                            else $voucher_code = '';
                          $htm.= '<div class="a">' . Yii::t("default", "Less Voucher") . " " . $voucher_type . ':</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="b">-' . displayPrice(baseCurrency() , prettyFormat($less_voucher, $mid)) . '</div>';
                          $htm.= '</div>';
                          $htm.= '<div class="a">' . Yii::t("default", "Sub Total") . ':</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="b">' . displayPrice(baseCurrency() , prettyFormat($subtotal, $mid)) . '</div>';
                          $htm.= '</div>';
                          }
                          else
                          {
                          if ($show_discount == true):
                            $htm.= '<div class="a">' . t("Discount") . " $merchant_discount_amount%" . ':</div>';
                            $htm.= '<div class="manage manage-ux">';
                            $htm.= '<div class="b">(' . displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)) . ')</div>';
                            $htm.= '</div>';
                          endif;
                          /*$cart_subtotal_raw=$subtotal;
                          $htm.="<span class=\"cart_subtotal_raw\" data-value=\"$cart_subtotal_raw\" ></span>";*/

                          // $htm.='<tr>';
                          // /$htm.='<td class="a">'.Yii::t("default","Sub Total").':</td>';
                          // / $htm.='<td class="manage">';
                          // /  $htm.='<div class="b cart_subtotal">'.displayPrice(baseCurrency(),prettyFormat($subtotal,$mid)).'</td>';
                          // $htm.='</td>';
                          // $htm.='</tr>';

                          }

                        if (!empty($delivery_charges))
                          {
                          $htm.= '<div class="a">' . Yii::t("default", "Delivery Fee") . ':</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="b">' . displayPrice(baseCurrency() , prettyFormat($delivery_charges, $mid)) . '</div>';
                          $htm.= '</div>';
                          }

                        if ($free_delivery == true)
                          {
                          $htm.= '<div class="a">' . Yii::t("default", "Delivery Fee") . ':</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="b">' . t("Free") . '</div>';
                          $htm.= '</div>';
                          }

                        if (!empty($merchant_packaging_charge))
                          {
                          $htm.= '<div class="a">' . Yii::t("default", "Packaging") . ':</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="b">' . displayPrice(baseCurrency() , prettyFormat($merchant_packaging_charge, $mid)) . '</div>';
                          $htm.= '</div>';
                          }

                        if (!empty($tax))
                          {
                          $htm.= '<div class="a">' . Yii::t("default", "Tax") . ' ' . $tax_amt . '% :</div>';
                          $htm.= '<div class="manage">';
                          $htm.= '<div class="b">' . displayPrice(baseCurrency() , prettyFormat($taxable_subtotal, $mid)) . '</div>';
                          $htm.= '</div>';
                          }

                        if (isset($data['cart_tip_value']))
                          {
                          if ($data['cart_tip_value'] >= 0.1)
                            {
                            $htm.= '<div class="a">' . Yii::t("default", "Tips") . ' ' . number_format($data['cart_tip_percentage'], 0) . '% :</div>';
                            $htm.= '<div class="manage">';
                            $htm.= '<div class="b">' . displayPrice(baseCurrency() , prettyFormat($data['cart_tip_value'], $mid)) . '</div>';
                            $htm.= '</div>';
                            $total+= $data['cart_tip_value'];
                            }
                          }

                        if (isset($data['card_fee']))
                          {
                          if ($data['card_fee'] >= 0.1)
                            {
                            $htm.= '<div class="a">' . Yii::t("default", "Card Fee") . ':</div>';
                            $htm.= '<div class="manage">';
                            $htm.= '<div class="b">' . displayPrice(baseCurrency() , prettyFormat($data['card_fee'], $mid)) . '</div>';
                            $htm.= '</div>';
                            $total+= $data['card_fee'];
                            }
                          }

                        $htm.= '<tr >';

                        // $htm.='<td class="a bold cart_total_wrap">'.Yii::t("default","Total").':</td>';
                        // $htm.='<td class="manage">';
                        //  $htm.='<div class="b bold cart_total">'.displayPrice(baseCurrency(),prettyFormat($total,$mid)).'</div>';
                        // $htm.='</td>';

                        $htm.= '</td>';
                        $htm.= '</tr><div style="clear:both; height:5px;"></div>';
                        $htm.= '</table>';
                        $htm.= CHtml::hiddenField("subtotal_order", unPrettyPrice($subtotal + $less_voucher));
                        $htm.= CHtml::hiddenField("subtotal_order2", unPrettyPrice($subtotal));
                        $htm.= CHtml::hiddenField("subtotal_extra_charge", unPrettyPrice($delivery_charges + $merchant_packaging_charge + $taxable_subtotal));
?>
<?php
                        $item_array_total = array(
                          'subtotal' => $subtotal,
                          'taxable_total' => $taxable_subtotal,
                          'delivery_charges' => $delivery_charges,
                          'total' => $total,
                          'tax' => $tax,
                          'tax_amt' => $tax_amt,
                          'curr' => baseCurrency() ,
                          'mid' => $mid,
                          'discounted_amount' => $discounted_amount,
                          'merchant_discount_amount' => $merchant_discount_amount,
                          'merchant_packaging_charge' => $merchant_packaging_charge
                        );
                        /*dump($data);
                        dump($htm);*/
                        $this->code = 1;
                        $this->msg = $htm;
                        $this->details = array(
                          'item-count' => $x,
                          'html' => $htm,
                          'raw' => array(
                            'item' => $item_array,
                            'total' => $item_array_total
                          )
                        );
                        }
                        else $this->msg = Yii::t("default", "No Items Added in POS");
                      }
                      else $this->msg = Yii::t("default", "No Items Added in POS");
                    }



function displayPosOrderHTML($data = '', $cart_item = '', $receipt = false, $new_order_id = ''){
    $item_array = '';
    $this->code = 2;
    $htm        = '';
    $subtotal   = 0;
    $mid        = 1;
    $Item_subtotal = 0;
    $item_tax    = 0;
    $Total_Payable = 0; 
    $total_discount = 0;
   
    if (empty($mid)) {
      $this->msg = Yii::t("default", "Merchant ID is empty");
      return;
    }
    Yii::app()->functions->data = "list";
    $food_item   = Yii::app()->functions->getFoodItemLists($mid);
    $subcat_list = Yii::app()->functions->getAddOnLists($mid);
    $htm.= '<table class="table items" id="tblLocations">';
      $htm.= '<thead>';
        $htm.= '<tr>';
          $htm.= '<th></th>';
          $htm.= '<th>No.</th>';
          $htm.= '<th>Action</th>';
          $htm.= '<th>Item</th>';
          $htm.= '<th class="text-right">Price</th>';
          $htm.= '<th class="text-right">Quantity</th>';
          $htm.= '<th class="text-right">SubTotal</th>';
        $htm.= '</tr>';
      $htm.= '</thead>';
      $htm.= '<tbody>';
      $tr_row = 1;
      $totalRow = array();
      if(isset($cart_item)) {
          if(is_array($cart_item) && count($cart_item) >= 1){
            foreach($cart_item as $key => $val){
              $size_words   = '';
              $val['notes'] = isset($val['notes']) ? $val['notes'] : "";
              $t = !empty($val['price']) ? explode("|", $val['price']) : '';
              if(is_array($t) && count($t) >= 1){
                $val['price'] = $t[0];
                if(isset($t[1])){
                  $size_words = $t[1];
                  }
                else $size_words = '';
                } 
              //price   
                $price = cleanNumber(unPrettyPrice(prettyFormat($val['price'])));
                if(!empty($val['discount'])){
                  $val['discount'] = unPrettyPrice($val['discount']);
                  $price = unPrettyPrice($price - $val['discount']);
                }

                //qty
                $qty = $val['qty'];
                $total_price = $val['qty'] * $price;
                $food_taxable = true;
                if (isset($val['non_taxable'])) {
                  if ($val['non_taxable'] == 2) {
                    $food_taxable = false;
                  }
                }

                $subtotal = $subtotal + $total_price;
                if ($food_taxable == false) {
                  $subtotal_non = $subtotal_non + $total_price;
                }


              $htm.= '<tr id='.$tr_row.'>';
                $htm.= '<td><a data-toggle="collapse" data-target="#demo'.$tr_row.'" class="accordion-toggle"><i class="fa fa-plus" aria-hidden="true"></i></a></td>';


                //Sr No TD
                $htm.='<td class="text-left">'.$tr_row.'</td>';

                // Action TD
                $htm.= '<td class="text-left">';
                  $htm.= '<a href="javascript:void(0)" class="edit_pos_item text-info p-r-10" data-row="' . $key . '" rel="' . $val['item_id'] . '" data-toggle="tooltip" data-title="Edit"><i class="ti-marker-alt"></i></a>'; 
                  $htm.= '<a href="javascript:void(0)" class="delete_pos_item text-danger" data-row="' . $key . '" rel="' . $val['item_id'] . '" data-toggle="tooltip" data-title="Delete"><i class="ti-trash"></i></a>';
                $htm.= '</td>';

                // Item Name TD
                $htm.= '<td class="text-left">';
                  $htm.='<label class="font-medium">'.qTranslate(isset($food_item[$val['item_id']])?$food_item[$val['item_id']]:'', 'item_name',$food_infos).'</label> ';
                  if(!empty($size_words || $val['cooking_ref'])) {
                    $htm.= "<span class=\"label label-light-megna\"> ".qTranslate($size_words, 'size_name', $size_info_trans).'  '.qTranslate($val['cooking_ref'], 'cooking_name', $cooking_ref_trans) . " </span>";
                  }
                  if (!empty($val['notes'])) {
                      $htm.= "<p class=\"small text-info\">" . $val['notes'] . "</p>";
                  }

                $htm.= '</td>';

                // Item Price TD
                $htm.= '<td class="text-right">';
                  if(!empty($val['discount'])) {
                    $htm.="<b>".displayPrice(baseCurrency(),prettyFormat($price))."</b>";
                  }
                  else{
                    $htm.="<b>".displayPrice(baseCurrency(),prettyFormat($val['price']))."</b>";
                  }
                $htm.= '</td>';
                // Item qty TD
                $htm.= '<td class="text-right"><b>'.$val['qty'].'</b></td>';

                // Item SubTotal TD
                $htm.= '<td class="text-right"><b>'.displayPrice(baseCurrency(),prettyFormat($total_price, $mid)).'</b></td>';
              

                if($val['non_taxable']== 1 ){
                  $tax = Yii::app()->functions->getOption('merchant_tax', $mid);
                  $item_tax += ($total_price * $tax)/100;
                }else{
                 $item_tax += 0;
                }


              $htm.= '</tr>';

              $htm.= '<tr data-toggle="collapse" data-target="demo'.$tr_row.'" class="accordion-toggle">';
                $htm.= '<td colspan="7" class="hiddenRow"><div class="accordian-body collapse" id="demo'.$tr_row.'">'; 
                  $htm.= '<table class="table items">';
                    $htm.= '<tbody>';
                      $htm.= '<tr>';
                        $htm.= '<th></th>';
                        $htm.= '<th></th>';
                        $htm.= '<th></th>';
                        $htm.= '<th class="text-right">';
                            //Add On multi item         
                              if(isset($val['multiAddItem'])){
                                if (!empty($val['multiAddItem'])){
                                  if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                                    $htm.="<div class=\"m-b-00\">";
                                     foreach ($val['multiAddItem'] as $key => $value) {
                                       $checkTaxable = Yii::app()->functions->checkTaxableSubItem($value['addcat_id']);
                                      $htm.="<h6><small class=\"text-primary\">".trim($value['receipee_name']).'  '.$checkTaxable."</small></h6>";
                                    }
                                     $htm.="</div>";
                                  }
                                }
                              }
                              //Add On Single item       
                              if(isset($val['singleSubItem'])){
                                if (!empty($val['singleSubItem'])){
                                  if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                                    $htm.="<div class=\"m-b-0\">";
                                     foreach ($val['singleSubItem'] as $key => $value) {
                                      $checkTaxable = Yii::app()->functions->checkTaxableSubItem($value['addOn_id']);
                                      $htm.="<h6><small class=\"text-primary \">".trim($value['addOn_item']).'  '.$checkTaxable."</small></h6>";
                                    }
                                     $htm.="</div>";
                                  }
                                }
                              }
                        $htm.= '</th>';
                        $htm.= '<th class="text-right">';
                          //Add On multi item         
                              if(isset($val['multiAddItem'])){
                                if (!empty($val['multiAddItem'])){
                                  if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                                    $htm.="<div class=\"m-b-00\">";
                                     foreach ($val['multiAddItem'] as $key => $value) {
                                      $htm.="<h6><small class=\"text-primary\">".displayPrice(baseCurrency(),prettyFormat($value['receipee_price']))."</small></h6>";
                                    }
                                     $htm.="</div>";
                                  }
                                }
                              }
                              //Add On Single item       
                              if(isset($val['singleSubItem'])){
                                if (!empty($val['singleSubItem'])){
                                  if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                                    $htm.="<div class=\"m-b-0\">";
                                     foreach ($val['singleSubItem'] as $key => $value) {
                                      $htm.="<h6><small class=\"text-primary \">".displayPrice(baseCurrency(),prettyFormat($value['addon_price']))."</small></h6>";
                                    }
                                     $htm.="</div>";
                                  }
                                }
                              }

                        $htm.= '</td>';
                        $htm.= '<th class="text-right">';
                             //Add On multi item         
                              if(isset($val['multiAddItem'])){
                                if (!empty($val['multiAddItem'])){
                                  if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                                    $htm.="<div class=\"m-b-00\">";
                                     foreach ($val['multiAddItem'] as $key => $value) {
                                      $htm.="<h6><small class=\"text-primary\">".trim($value['receipee_qty'])."</small></h6>";
                                    }
                                     $htm.="</div>";
                                  }
                                }
                              }
                              //Add On Single item       
                              if(isset($val['singleSubItem'])){
                                if (!empty($val['singleSubItem'])){
                                  if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                                    $htm.="<div class=\"m-b-0\">";
                                     foreach ($val['singleSubItem'] as $key => $value) {
                                      $htm.="<h6><small class=\"text-primary \">".trim($value['addOn_qty'])."</small></h6>";
                                    }
                                     $htm.="</div>";
                                  }
                                }
                              }
                        $htm.= '</th>';
                        $htm.= '<th class="text-right">';
                          //Add On multi item  
                              $single_add_item = 0; 
                              $multi_add_item  = 0;         
                              if(isset($val['multiAddItem'])){
                                if (!empty($val['multiAddItem'])){
                                  if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                                    $htm.="<div class=\"m-b-00\">";
                                     foreach ($val['multiAddItem'] as $key => $value) {
                                      $subtotalItem = trim($value['receipee_price'] * $value['receipee_qty']);
                                      $htm.="<h6><small class=\"text-primary \">".displayPrice(baseCurrency(),prettyFormat($subtotalItem))."</small></h6>";
                                      $single_add_item += $subtotalItem;
                                    }
                                    $htm.="</div>";
                                  }
                                }
                              }
                              //Add On Single item       
                              if(isset($val['singleSubItem'])){
                                if (!empty($val['singleSubItem'])){
                                  if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                                    $htm.="<div class=\"m-b-0\">";
                                     foreach ($val['singleSubItem'] as $key => $value) {
                                      $subtotalItem = trim($value['addon_price'] * $value['addOn_qty']);
                                       $htm.="<h6><small class=\"text-primary \">".displayPrice(baseCurrency(),prettyFormat($subtotalItem))."</small></h6>";
                                       $multi_add_item  += $subtotalItem;
                                    }
                                     $htm.="</div>";
                                  }
                                }
                              }
                        $html.='</th>';
                      $htm.= '</tr>';
                    $htm.= '</tbody>';
                  $htm.= '</table>';
                $htm.= '</div> </td>';
              $htm.= '</tr>';

              $Item_subtotal += $total_price + $single_add_item + $multi_add_item;
              $tr_row++;
            }

            $total += $Item_subtotal + $item_tax;
           
            if($_SESSION['add_discount_cart']['discount_type']==1){
              $total_discount = ($total * $_SESSION['add_discount_cart']['discount_value'])/100;
              $Total_Payable = $total - $total_discount;
            }else if($_SESSION['add_discount_cart']['discount_type']==2){
             $total_discount = $_SESSION['add_discount_cart']['discount_value'];
             $Total_Payable = $total - $total_discount;
            }else if($_SESSION['add_discount_cart']['discount_type']==3){
              $total_discount = $_SESSION['add_discount_cart']['discount_value'];
              $Total_Payable = $total - $total_discount;
            }else{
              $total_discount = 0;
              $Total_Payable = $total - $total_discount;
            }
            
          }
          else{
            $this->msg     = Yii::t("default", "No Item added yet ");
            $this->details = "Condition";
          }
      }
      else{
          $this->msg     = Yii::t("default", "No Item added yet");
          $this->details = "else Condition";
      }
      $htm.= '</tbody>';
      $htm.= '<tfoot class ="bg-light-inverse">';
       
        $htm.= '<tr class="active">';
          $htm.= '<td colspan="4" class="text-left"></td>';
          $htm.= '<td colspan="2" class="text-right"><b>Sub Total</b> (<i class="fa fa-plus" aria-hidden="true"></i>)</td>';
          $htm.= '<td class="text-right"><b><span id="ToalSubTotal">'.displayPrice(baseCurrency(),prettyFormat($Item_subtotal, $mid)).'</span></b></td>';
        $htm.= '</tr>';

         $htm.= '<tr class="active">';
          $htm.= '<td colspan="4" class="text-left"></td>';
          $htm.= '<td colspan="2" class="text-right"><b>Tax On Item</b> (<i class="fa fa-plus" aria-hidden="true"></i>)</td>';
          $htm.= '<td class="text-right"><b><span id="foodTax">'.displayPrice(baseCurrency(),prettyFormat($item_tax, $mid)).'</span></b></td>';
        $htm.= '</tr>';

        $htm.= '<tr class="active">';
          $htm.= '<td colspan="4" class="text-left"></td>';
          $htm.= '<td colspan="2" class="text-right"><b>Discount</b> <a href="#" id="dicountAmount"><i class="fa fa-gift"></i></a> (<i class="fa fa-minus" aria-hidden="true"></i>)</td>';
          $htm.= '<td class="text-right"><b><span id="discount">'.displayPrice(baseCurrency(),prettyFormat($total_discount, $mid)).'</span></b> </td>';
        $htm.= '</tr>';

        $htm.= '<tr class="active">';
          $htm.= '<td colspan="4" class="text-left"></td>';
          $htm.= '<td colspan="2" class="text-right"><b>Total Payable</b></td>';
          $htm.= '<td class="text-right"><b><span id="Total_Payable">'.displayPrice(baseCurrency(),prettyFormat($Total_Payable, $mid)).'</span></b></td>';
        $htm.= '</tr>';

        $htm.= '<tr>';
          $htm.='<td colspan="7">';
            $htm.='<div class="btn-group " role="group" aria-label="Basic example">';
              $htm.='<button type="button" class="btn btn-outline-primary" id="payment" style="width:115px;"><i class="fa fa-money"></i> Pay</button>';
              $htm.='<button type="button" class="btn btn-outline-primary" id="print" style="width:115px;"><i class="fa fa-print"></i> Print</button>';
              $htm.='<button type="button" class="btn btn-outline-primary" id="to_kitchen" style="width:115px;"><i class="fa fa-cutlery"></i> To Kitchen</button>';
              $htm.='<button type="button" class="btn btn-outline-primary" id="to_hold" style="width:115px;"><i class="fa fa-hand-stop-o"></i> Hold</button>';
              $htm.='<button type="button" class="btn btn-outline-primary" id="reset" style="width:115px;"><i class="fa fa-refresh"></i> Cancel</button>';
            $htm.='</div>';
          $htm.= '</td>';
        $htm.= '</tr>';
      $htm.= '</tfoot>';
    $htm.= '</table>';
    $this->code    = 1;
    $this->msg     = //$check_data;
    $this->details = array(
                      //'item-count' => $x,
                      'html'       => $htm,
                     // 'raw'        => array('item' => $item_array,
                                         //   'total' => $item_array_total)
                     );

}
function displayPosOrderHTML12($data = '', $cart_item = '', $receipt = false, $new_order_id = '')
  {
    $item_array = '';
    $this->code = 2;
    $htm        = '';
    $subtotal   = 0;
    $mid        = 1;
   
    if (empty($mid)) {
      $this->msg = Yii::t("default", "Merchant ID is empty");
      return;
    }
    Yii::app()->functions->data = "list";
    $food_item   = Yii::app()->functions->getFoodItemLists($mid);
    $subcat_list = Yii::app()->functions->getAddOnLists($mid);
    $htm.= '<table class="table items" id="tblLocations">';
    $htm.= '<thead>';
      $htm.= '<tr>';
        $htm.= '<th width="10%">No.</th>';
        $htm.= '<th width="10%">Action</th>';
        $htm.= '<th width="60%">Item</th>';
        $htm.= '<th width="10%">Price</th>';
        $htm.= '<th width="20%">Quantity</th>';
        $htm.= '<th width="10%">SubTotal</th>';
      $htm.= '</tr>';
    $htm.= '</thead>';
    if(isset($cart_item)) 
      {
        if(is_array($cart_item) && count($cart_item) >= 1) 
          {
            $x  = 0;
            $xx = 0;
            $total_taxable_price=0;
            $tr_row = 1;

            foreach($cart_item as $key => $val)
              {
                $size_words   = '';
                $val['notes'] = isset($val['notes']) ? $val['notes'] : "";
                $t = !empty($val['price']) ? explode("|", $val['price']) : '';
                if(is_array($t) && count($t) >= 1) 
                  {
                    $val['price'] = $t[0];
                    if (isset($t[1])){
                      $size_words = $t[1];
                    }
                    else $size_words = '';
                  } 

                //price   
                $price = cleanNumber(unPrettyPrice(prettyFormat($val['price'])));
                if (!empty($val['discount'])) {
                  $val['discount'] = unPrettyPrice($val['discount']);
                  $price = unPrettyPrice($price - $val['discount']);
                }

                //qty
                $qty = $val['qty'];
                $total_price = $val['qty'] * $price;
                $food_taxable = true;
                if (isset($val['non_taxable'])) {
                  if ($val['non_taxable'] == 2) {
                    $food_taxable = false;
                  }
                }


                $subtotal = $subtotal + $total_price;
                if ($food_taxable == false) {
                  $subtotal_non = $subtotal_non + $total_price;
                }
               
                // Translation 
                $food_infos = '';
                $size_info_trans = '';
                $cooking_ref_trans = '';
                if ($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                  $food_info = $this->getFoodItem($val['item_id']);
                  $food_infos['item_name_trans'] = !empty($food_info['item_name_trans']) ? json_decode($food_info['item_name_trans'], true) : '';
                  if (!empty($size_words)) {
                    $size_info_trans = $this->getSizeTranslation($size_words, $mid);
                  }
                  if (!empty($val['cooking_ref'])) {
                    $cooking_ref_trans = $this->getCookingTranslation($val['cooking_ref'], $mid);
                  }
                }

                $htm.='<tr id='.$tr_row.'>';
                  $htm.='<td class="text-left" width="10%">'.$tr_row.'</td>';
                  $htm.='<td class="text-left" width="10%">';
                    if($receipt == false){
                      $htm.= '<a href="javascript:void(0)" class="edit_pos_item text-info p-r-10" data-row="' . $key . '" rel="' . $val['item_id'] . '" data-toggle="tooltip" data-title="Edit"><i class="ti-marker-alt"></i></a>'; 
                      $htm.= '<a href="javascript:void(0)" class="delete_pos_item text-danger" data-row="' . $key . '" rel="' . $val['item_id'] . '" data-toggle="tooltip" data-title="Delete"><i class="ti-trash"></i></a>';
                    }
                  $htm.='</td>';

                  $item_array[$key] = array(
                    'item_id'             => $val['item_id'],
                    'item_name'           => isset($food_item[$val['item_id']]) ? $food_item[$val['item_id']] : '',
                    'size_words'          => $size_words,
                    'qty'                 => $val['qty'],
                    'normal_price'        => prettyFormat($val['price']) ,
                    'discounted_price'    => $price,
                    'discount'            => $val['discount'],
                    'order_notes'         => isset($val['notes']) ? $val['notes'] : '',
                    'cooking_ref'         => isset($val['cooking_ref']) ? $val['cooking_ref'] : '',
                    'ingredients'         => isset($val['ingredients']) ? $val['ingredients'] : '',
                    'non_taxable'         => isset($val['non_taxable']) ? $val['non_taxable'] : 1,
                    'category_id'         => isset($val['category_id']) ? $val['category_id'] : '',
                    'category_name'       => isset($res_category['category_name_trans']) ? $res_category['category_name'] : '',
                    'category_name_trans' => isset($category_name_trans) ? $category_name_trans : '',
                    'item_name_trans'     => isset($food_infos) ? $food_infos : '',
                    'size_name_trans'     => isset($size_info_trans) ? $size_info_trans : '',
                    'cooking_name_trans'  => isset($cooking_ref_trans) ? $cooking_ref_trans : ''
                  );


                  $htm.= Widgets::displaySpicyIconByID($val['item_id']);
                  $htm.='<td class="b text-left" width="60%">';
                    $htm.='<label class="font-medium">'.qTranslate(isset($food_item[$val['item_id']])?$food_item[$val['item_id']]:'', 'item_name',$food_infos).'</label> ';

                    if(!empty($size_words || $val['cooking_ref'])) {
                    $htm.= "<span class=\"label label-light-megna\"> ".qTranslate($size_words, 'size_name', $size_info_trans).'  '.qTranslate($val['cooking_ref'], 'cooking_name', $cooking_ref_trans) . " </span>";
                    }
                    if (!empty($val['notes'])) {
                      $htm.= "<p class=\"small text-info\">" . $val['notes'] . "</p>";
                    }
                    
                    /*$val['sub_item'] = isset($val['sub_item']) ? $val['sub_item'] : '';
                    if(is_array($val['sub_item']) && count($val['sub_item']) >= 1) {
                      foreach($val['sub_item'] as $cat_id => $val_sub) {
                        if (array_key_exists($cat_id, (array)$subcat_list)) {
                          $subcategory_trans = '';
                          if($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                            if ($subcategory_tran = $this->getAddonCategory($cat_id)) {
                              $subcategory_trans['subcategory_name_trans'] = !empty($subcategory_tran['subcategory_name_trans']) ? json_decode($subcategory_tran['subcategory_name_trans'], true) : '';
                            }
                          }
                          $htm.='<div class="mail-contnet">';
                          $htm.='<h6 class="text-primary m-b-0">'.qTranslate($subcat_list[$cat_id], 'subcategory_name', $subcategory_trans).'</h6>';
                          $htm.='</div>';
                        }
                        $addon_qty = 1;
                        foreach($val_sub as $addon_row => $val_subs) {
                          if(isset($val['addon_qty'][$cat_id])) {
                            $addon_qty = $val['addon_qty'][$cat_id][$addon_row];
                          }
                          else{
                            $addon_qty = $qty;
                          }
                          $val_subs         = explodeData($val_subs);
                          $addon_name_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                              $addon_name_trans = $this->getAddonTranslation($val_subs[2], $mid);
                            }
                            $htm.='<div class="mail-contnet m-l-10">';
                            $htm.='<span class="mail-desc">'.qTranslate($val_subs[2], 'sub_item_name', $addon_name_trans).'</span>'; 
                            $htm.='</div>';
                        }
                      }
                    }*/

                    //Add On multi item         
                    if(isset($val['multiAddItem'])){
                      if (!empty($val['multiAddItem'])){
                        if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                          $htm.="<div class=\"m-b-00\">";
                           foreach ($val['multiAddItem'] as $key => $value) {
                            $htm.="<h6><small class=\"text-primary\">".trim($value['receipee_name'])."</small></h6>";
                          }
                           $htm.="</div>";
                        }
                      }
                    }
                    //Add On Single item       
                    if(isset($val['singleSubItem'])){
                      if (!empty($val['singleSubItem'])){
                        if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                          $htm.="<div class=\"m-b-0\">";
                           foreach ($val['singleSubItem'] as $key => $value) {
                            $htm.="<h6><small class=\"text-primary \">".trim($value['addOn_item'])."</small></h6>";
                          }
                           $htm.="</div>";
                        }
                      }
                    }
                    /*ingredients*/              
                    /*if (isset($val['ingredients'])){
                      if (!empty($val['ingredients'])){
                        if (is_array($val['ingredients']) && count($val['ingredients'])>=1){
                          $htm.="<div class=\"mail-contnet\">";
                          $htm.="<span class=\"font-medium text-info m-b-0\">".t("Ingredients")."</span>";
                          $htm.="<ul class=\"list-inline font-14 m-l-10\">";
                            foreach ($val['ingredients'] as $val_ingred) {
                               $htm.="<li class=\"p-0\">".trim($val_ingred)."</li> ";
                            } 
                          $htm.="</ul>";  
                          $htm.="</div>";
                        }
                      } 
                    }*/

                    
                  $htm.='</td>';


                  $htm.='<td class="text-center" width="10%">';
                    if (!empty($val['discount'])) {
                        $htm.="<span class=\"normal-price\"><strike>" . displayPrice(baseCurrency() , prettyFormat($val['price'])) . "</strike> </span>"."<span class=\"sale-price\">" . displayPrice(baseCurrency() , prettyFormat($price)) . "</span>";
                      }
                    else {
                        $htm.="<span class=\"base-price\">" . displayPrice(baseCurrency() , prettyFormat($val['price'])) . "</span>";
                      }

                    // Add ON Itrem Price  
                    if(isset($val['multiAddItem'])){
                      if (!empty($val['multiAddItem'])){
                        if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                          $htm.="<div class=\"m-t-10\">";
                           foreach ($val['multiAddItem'] as $key => $value) {
                            $htm.="<h6><small class=\"text-muted text-left\">".displayPrice(baseCurrency(),prettyFormat($value['receipee_price']))."</small></h6>";
                          }
                           $htm.="</div>";
                        }
                      }
                    } 

                    //Add On Single item       
                    if(isset($val['singleSubItem'])){
                      if (!empty($val['singleSubItem'])){
                        if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                          $htm.="<div class=\"m-t-10\">";
                           foreach ($val['singleSubItem'] as $key => $value) {
                            $addSubPrice = Yii::app()->functions->getSubItemPrice($value['addOn_id']);
                            $htm.="<h6><small class=\"text-muted\">".displayPrice(baseCurrency(),prettyFormat($addSubPrice,$mid))."</small></h6>";
                          }
                          $htm.="</div>";
                        }
                      }
                    } 

                   
                    /*$val['sub_item'] = isset($val['sub_item']) ? $val['sub_item'] : '';
                    if(is_array($val['sub_item']) && count($val['sub_item']) >= 1) {
                      foreach($val['sub_item'] as $cat_id => $val_sub) {
                        if (array_key_exists($cat_id, (array)$subcat_list)) {
                          $subcategory_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                            if ($subcategory_tran = $this->getAddonCategory($cat_id)) {
                              $subcategory_trans['subcategory_name_trans'] = !empty($subcategory_tran['subcategory_name_trans']) ? json_decode($subcategory_tran['subcategory_name_trans'], true) : '';
                            }
                          }
                          $htm.='<div class="mail-contnet">';
                          $htm.='<h6 class="text-primary m-b-0"></h6></br>';
                          $htm.='</div>';
                        }
                        $addon_qty = 1;
                        foreach($val_sub as $addon_row => $val_subs) {
                          if(isset($val['addon_qty'][$cat_id])) {
                            $addon_qty = $val['addon_qty'][$cat_id][$addon_row];
                          }
                          else{
                            $addon_qty = $qty;
                          }

                          $val_subs         = explodeData($val_subs);
                          $addon_raw_price  = prettyFormat($val_subs[1]);
                        
                          $htm.='<div class="mail-contnet m-l-10">';
                          $htm.="<span class=\"mail-desc\">".displayPrice(baseCurrency(),prettyFormat($addon_raw_price,$mid)) . "</span>";
                          $htm.='</div>'; 
                        }
                      }
                    }*/
                  $htm.='</td>';

                  $htm.='<td class="a text-center" width="20%">'. $val['qty'].'';
                    /*$val['sub_item'] = isset($val['sub_item']) ? $val['sub_item'] : '';
                    if(is_array($val['sub_item']) && count($val['sub_item']) >= 1) {
                      foreach($val['sub_item'] as $cat_id => $val_sub) {
                        if (array_key_exists($cat_id, (array)$subcat_list)) {
                          $subcategory_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                            if ($subcategory_tran = $this->getAddonCategory($cat_id)) {
                              $subcategory_trans['subcategory_name_trans'] = !empty($subcategory_tran['subcategory_name_trans']) ? json_decode($subcategory_tran['subcategory_name_trans'], true) : '';
                            }
                          }
                          $htm.='<div class="mail-contnet">';
                          $htm.='<h6 class="text-primary m-b-0"></h6></br>';
                          $htm.='</div>';
                        }
                        $addon_qty = 1;
                        foreach($val_sub as $addon_row => $val_subs) {
                          if (isset($val['addon_qty'][$cat_id])) {
                            $addon_qty = $val['addon_qty'][$cat_id][$addon_row];
                          }
                          else{
                            $addon_qty = $qty;
                          }

                          $val_subs = explodeData($val_subs);
                          $addon_raw_price = prettyFormat($val_subs[1]);
                          $addon_item_price = unPrettyPrice($val_subs[1]);
                          $addon_item_price = $addon_qty * $addon_item_price;
                          
                          if (!isset($val['two_flavors'])) {
                            $val['two_flavors'] = '';
                          }
                          if($val['two_flavors'] == 2) {
                              if($val_subs[3] == ""){
                                $subtotal+= $addon_item_price;
                                if ($food_taxable == false){
                                  $subtotal_non+= $addon_item_price;
                                }
                              }
                            }
                          else {
                           
                            $subtotal+= $addon_item_price;
                            if ($food_taxable == false) {
                              $subtotal_non+= $addon_item_price;
                            }
                          }

                          $item_array[$key]['sub_item'][] = array(
                            'addon_name'     => $val_subs[2],
                            'addon_category' => $subcat_list[$cat_id],
                            'addon_qty'      => $addon_qty,
                            //'addon_price'=>$addon_item_price
                            'addon_price'   => unPrettyPrice($val_subs[1]));
                          
                          $addon_name_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                              $addon_name_trans = $this->getAddonTranslation($val_subs[2], $mid);
                            }
                            $htm.='<div class="mail-contnet m-l-10">';
                            $htm.='<span class="mail-desc">' . $addon_qty . '</span>'; 
                            $htm.='</div>';
                        }
                      }
                    }*/
                    // Add ON Itrem qty  
                    if(isset($val['multiAddItem'])){
                      if (!empty($val['multiAddItem'])){
                        if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                          $htm.="<div class=\"m-t-10\">";
                           foreach ($val['multiAddItem'] as $key => $value) {
                            $htm.="<h6><small class=\"text-muted text-left\">".trim($value['receipee_qty'])."</small></h6>";
                          }
                           $htm.="</div>";
                        }
                      }
                    }  

                    if(isset($val['singleSubItem'])){
                      if (!empty($val['singleSubItem'])){
                        if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                          $htm.="<div class=\"m-t-10\">";
                           foreach ($val['singleSubItem'] as $key => $value) {
                            $addSubPrice = Yii::app()->functions->getSubItemPrice($value['addOn_id']);
                            $htm.="<h6><small class=\"text-muted\">".(1)."</small></h6>";
                          }
                           $htm.="</div>";
                        }
                      }
                    } 

                  $htm.='</td>';  


                  $htm.='<td class="d text-right" width="10%">'.displayPrice(baseCurrency(),prettyFormat($total_price, $mid)).'';

                    /*$val['sub_item'] = isset($val['sub_item']) ? $val['sub_item'] : '';
                    if(is_array($val['sub_item']) && count($val['sub_item']) >= 1) {
                      foreach($val['sub_item'] as $cat_id => $val_sub) {
                        if (array_key_exists($cat_id, (array)$subcat_list)) {
                          $subcategory_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                            if ($subcategory_tran = $this->getAddonCategory($cat_id)) {
                              $subcategory_trans['subcategory_name_trans'] = !empty($subcategory_tran['subcategory_name_trans']) ? json_decode($subcategory_tran['subcategory_name_trans'], true) : '';
                            }
                          }
                          $htm.='<div class="mail-contnet">';
                          $htm.='<h6 class="text-primary m-b-0"></h6></br>';
                          $htm.='</div>';
                        }

                          
                        $addon_qty = 1;
                        foreach($val_sub as $addon_row => $val_subs) {
                          if (isset($val['addon_qty'][$cat_id])) {
                            $addon_qty = $val['addon_qty'][$cat_id][$addon_row];
                          }
                          else{
                            $addon_qty = $qty;
                          }

                          $val_subs = explodeData($val_subs);
                          $addon_raw_price = prettyFormat($val_subs[1]);
                          $addon_item_price = unPrettyPrice($val_subs[1]);
                          $addon_item_price = $addon_qty * $addon_item_price;

                         
                          if (!isset($val['two_flavors'])) {
                            $val['two_flavors'] = '';
                          }
                          if($val['two_flavors'] == 2) {
                              if($val_subs[3] == ""){
                                $subtotal+= $addon_item_price;
                                if ($food_taxable == false){
                                  $subtotal_non+= $addon_item_price;
                                }
                              }
                            }
                          else {
                            $subtotal+= $addon_item_price;
                            if ($food_taxable == false) {
                              $subtotal_non+= $addon_item_price;
                            }
                          } 
                         
                          $item_array[$key]['sub_item'][] = array(
                            'addon_name'     => $val_subs[2],
                            'addon_category' => $subcat_list[$cat_id],
                            'addon_qty'      => $addon_qty,
                            //'addon_price'=>$addon_item_price
                            'addon_price'    => unPrettyPrice($val_subs[1]));
                         
                          $addon_name_trans = '';
                          if ($this->getOptionAdmin("enabled_multiple_translation") == 2) {
                              $addon_name_trans = $this->getAddonTranslation($val_subs[2], $mid);
                            }
                           
                          if($addon_item_price != 0){
                              $htm.='<div class="mail-contnet m-l-10">';
                              $htm.='<span class="mail-desc">' . displayPrice(baseCurrency() , prettyFormat($addon_item_price)) . '</span>'; 
                              $htm.='</div>';
                          }
                          else{
                              $htm.='<div class="mail-contnet m-l-10">';
                              $htm.='<span class="mail-desc">-</span>'; 
                              $htm.='</div>';
                             
                              $item_array[$key]['new_sub_item'][$subcat_list[$cat_id]][] = array(
                                'addon_name'     => $val_subs[2],
                                'addon_category' => $subcat_list[$cat_id],
                                'addon_qty'      => $addon_qty,
                                'addon_price'    => unPrettyPrice($val_subs[1]) ,
                                'subcategory_name_trans' => isset($subcategory_trans) ? $subcategory_trans : '',
                                'sub_item_name_trans'    => isset($addon_name_trans) ? $addon_name_trans : '');
                          }
                        }
                      }
                    }*/

                    if(isset($val['multiAddItem'])){
                      if (!empty($val['multiAddItem'])){
                        if (is_array($val['multiAddItem']) && count($val['multiAddItem'])>=1){
                          $htm.="<div class=\"m-t-10\">";
                           foreach ($val['multiAddItem'] as $key => $value) {
                            $subaddtotal = $value['receipee_price'] * $value['receipee_qty'];
                            $htm.="<h6><small class=\"text-muted text-left\">".displayPrice(baseCurrency(),prettyFormat($subaddtotal, $mid))."</small></h6>";
                          }
                           $htm.="</div>";
                        }
                      }
                    }

                    if(isset($val['singleSubItem'])){
                      if (!empty($val['singleSubItem'])){
                        if (is_array($val['singleSubItem']) && count($val['singleSubItem'])>=1){
                          $htm.="<div class=\"m-t-10\">";
                           foreach ($val['singleSubItem'] as $key => $value) {
                            $singleItemPrice = Yii::app()->functions->getSubItemPrice($value['addOn_id']);
                            $Singlkesubaddtotal = $singleItemPrice * trim(1);
                            $htm.="<h6><small class=\"text-muted\">".displayPrice(baseCurrency(),prettyFormat($Singlkesubaddtotal, $mid))."</small></h6>";
                          }
                           $htm.="</div>";
                        }
                      }
                    } 

                  $htm.='</td>';  

                    $taxable_subtotal = 0;
                    $tax_amt = 0;
                    $tax = Yii::app()->functions->getOption('merchant_tax', $mid);
                    $tax_amt = $tax;
                    $delivery_charges = Yii::app()->functions->getOption('merchant_delivery_charges', $mid);
                    if (isset($_SESSION['shipping_fee'])) {
                      if (is_numeric($_SESSION['shipping_fee'])) {
                        $delivery_charges = $_SESSION['shipping_fee'];
                      }
                    }

                    if (isset($data['delivery_charge'])) {
                      $delivery_charges = $data['delivery_charge'];
                    }

                    $merchant_packaging_charge = Yii::app()->functions->getOption('merchant_packaging_charge', $mid);
                    if (isset($data['packaging'])) {
                      $merchant_packaging_charge = $data['packaging'];
                    }

                    if (!empty($delivery_charges)){
                      $delivery_charges = unPrettyPrice($delivery_charges);
                    }
                    else $delivery_charges = 0;
                    if ($data['delivery_type'] == "pickup" || $data['delivery_type'] == "dinein") {
                      $delivery_charges = 0;
                    }

                    if ($data['delivery_type'] == "dinein") {
                      $merchant_packaging_charge = 0;
                    }

                    /*VOUCHER*/
                    $has_voucher = false;
                    $less_voucher = 0;
                    $voucher_type = "";
                    if (isset($_SESSION['voucher_code'])) {
                      if (is_array($_SESSION['voucher_code'])) {
                        $has_voucher = true;
                        $_SESSION['voucher_code']['amount'] = unPrettyPrice($_SESSION['voucher_code']['amount']);
                        if ($_SESSION['voucher_code']['voucher_type'] == "Flatt") {
                          $less_voucher = $_SESSION['voucher_code']['amount'];
                        }
                        else {
                          $less_voucher = $subtotal * ($_SESSION['voucher_code']['amount'] / 100);
                          $voucher_type = normalPrettyPrice($_SESSION['voucher_code']['amount']) . "%";
                        }

                        $_SESSION['less_voucher'] = $less_voucher;
                      }
                    }

                    if ($receipt == true) {
                      $order_ids = isset($data['order_id']) ? $data['order_id'] : '';
                      if (isset($_GET['id'])) {
                        $order_ids = $_GET['id'];
                      }

                      $order_infos = $this->getOrderInfo($order_ids);
                      if (!empty($order_infos['voucher_code'])) {
                        $has_voucher = true;
                        if ($order_infos['voucher_type'] == "Flatt") {
                          $less_voucher = $order_infos['voucher_amount'];
                        }
                        else {
                          $voucher_type = normalPrettyPrice((integer)$order_infos['voucher_amount']) . "%";
                          $less_voucher = $subtotal * ($order_infos['voucher_amount'] / 100);
                        }
                      }
                      else $has_voucher = false;
                    }

                    /*GET CALCULATION METHOD*/
                    $calculation_method = '';
                    if ($receipt == true) {
                      $calculation_method = $order_infos['calculation_method'];
                    }
                    else {
                      $calculation_method = FunctionsV3::getReceiptCalculationMethod();
                    }
                    
                    if ($receipt == true) {
                      if ($calculation_method == 2) {
                        $has_voucher_orig = $has_voucher;
                        $less_voucher_orig = $less_voucher;
                        $has_voucher = false;
                        $less_voucher = 0;
                      }
                    }
                    else {
                      if ($calculation_method == 2) {
                        $has_voucher_orig = $has_voucher;
                        $less_voucher_orig = $less_voucher;
                        $has_voucher = false;
                        $less_voucher = 0;
                      }
                    }

                    if ($less_voucher == true) {
                      $subtotal = $subtotal - $less_voucher;
                      if ($food_taxable == false) {
                        $subtotal_non = $subtotal_non - $less_voucher;
                      }
                    }

                    /*PROMO STARTS HERE*/
                    $show_discount = false;
                    $discounted_amount = 0;
                    $merchant_discount_amount = 0;
                    if (isset($_SESSION['promo_discount'])) {
                      unset($_SESSION['promo_discount']);
                    }

                    if ($receipt == true) {
                      $_GET['id'] = isset($_GET['id']) ? $_GET['id'] : $new_order_id;
                      if ($promo_res = $this->getOrderDiscount($_GET['id'])) {
                        if ($promo_res['discounted_amount'] >= 0.1) {
                          $show_discount = true;
                          $merchant_discount_amount = number_format($promo_res['discount_percentage'], 0);
                          $discounted_amount = $promo_res['discounted_amount'];
                          $subtotal = $subtotal - $discounted_amount;
                          /** check if item is taxable*/
                          if ($food_taxable == false) {
                            $subtotal_non = $subtotal_non - $discounted_amount;
                          }
                        }
                      }
                    }
                    else {
                      if ($promo_res = Yii::app()->functions->getMerchantOffersActive($mid)) {
                        $merchant_spend_amount = $promo_res['offer_price'];
                        $merchant_discount_amount = number_format($promo_res['offer_percentage'], 0);
                        if ($subtotal >= $merchant_spend_amount) {
                          $show_discount = true;
                          $merchant_discount_amount1 = $merchant_discount_amount / 100;
                          $discounted_amount = $subtotal * $merchant_discount_amount1;
                          $subtotal = $subtotal - $discounted_amount;
                          $_SESSION['promo_discount'] = 1;
                          /** check if item is taxable*/
                          if ($food_taxable == false) {
                            $subtotal_non = $subtotal_non - $discounted_amount;
                          }
                        }
                      }
                    }

                    $free_delivery = false;
                    if ($data['delivery_type'] == "delivery") {
                      if (!isset($_GET['backend'])) {
                        $free_delivery_above_price = Yii::app()->functions->getOption("free_delivery_above_price", $mid);
                        if (!empty($free_delivery_above_price)) {
                          if ($subtotal >= $free_delivery_above_price) {
                            $delivery_charges = 0;
                            $free_delivery = true;
                          }
                        }
                      }
                    }

                    if (Yii::app()->functions->getOption("merchant_packaging_increment", $mid) == 2) {
                      if (!isset($data['packaging'])) {
                        $total_cart_item = 0;
                        foreach($cart_item as $cart_item_x) {
                          $total_cart_item+= $cart_item_x['qty'];
                        }

                        $merchant_packaging_charge = $total_cart_item * $merchant_packaging_charge;
                      }
                    }
                     
                    if (FunctionsV3::hasModuleAddon("pointsprogram")) {
                      if (isset($_SESSION['pts_redeem_amt']) && $_SESSION['pts_redeem_amt'] > 0.01) {
                        $pts_redeem_amt = unPrettyPrice($_SESSION['pts_redeem_amt']);
                        $subtotal = unPrettyPrice($subtotal) - $pts_redeem_amt;
                      }
                      else {
                        if ($receipt == true) {
                          if (isset($data['points_discount']) && $data['points_discount'] > 0.01) {
                            $pts_redeem_amt = unPrettyPrice($data['points_discount']);
                            $subtotal = unPrettyPrice($subtotal) - $pts_redeem_amt;
                          }
                        }
                      }
                    }
                      
                    if (!empty($tax)) 
                      {
                        $tax = $tax / 100;
                        /** check if item is taxable*/
                        $temp_delivery_charges = $delivery_charges;
                        if (Yii::app()->functions->getOption("merchant_tax_charges", $mid) == 2) 
                        {
                          $temp_delivery_charges = 0;
                        }

                        if ($receipt == true) {
                          if (isset($data['donot_apply_tax_delivery'])) {
                            if ($data['donot_apply_tax_delivery'] == 2) {
                              $temp_delivery_charges = 0;
                            }
                          }
                        }

                        if (!isset($subtotal_non)) {
                          $subtotal_non = 0;
                        }

                        if ($subtotal_non >= 1) 
                          {
                            $temp_subtotal     = $subtotal - $subtotal_non;
                            $taxable_subtotal  = ($temp_subtotal + $temp_delivery_charges + $merchant_packaging_charge) * $tax;
                            $no  = prettyFormat($val['price']) * $val['qty'];
                            $temp_tax_calculation = ($no  + $temp_delivery_charges + $merchant_packaging_charge)*$tax;
                            $total_taxable_price  = $total_taxable_price + $temp_tax_calculation;
                           // $this->msg = $taxable_subtotal ;
                          }
                        else 
                          {
                            $taxable_subtotal =  ($subtotal + $temp_delivery_charges + $merchant_packaging_charge) * $tax;
                          }
                      }

                    $total = $subtotal + $total_taxable_price + $delivery_charges + $merchant_packaging_charge;
                    
                    if($has_voucher == true) {
                      if ($show_discount == true):
                        $htm.= FunctionsV3::receiptRowTotal(t("Discount") . " $merchant_discount_amount%", displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)));
                      endif;
                      $htm.= FunctionsV3::receiptRowTotal("Sub Total", displayPrice(baseCurrency() , prettyFormat($subtotal + $less_voucher, $mid)) , '', 'cart_subtotal');
                      if ($receipt == true) {
                        $voucher_code = " - " . $order_infos['voucher_code'] . "";
                      }
                      else $voucher_code = '';
                      $htm.= FunctionsV3::receiptRowTotal(Yii::t("default", "Less Voucher") . " " . $voucher_type, "(" . displayPrice(baseCurrency() , prettyFormat($less_voucher, $mid) . ")"));
                      $htm.= FunctionsV3::receiptRowTotal("Sub Total (Less Voucher)", displayPrice(baseCurrency() , prettyFormat($subtotal, $mid)));
                    }
                    else {
                      if ($show_discount == true):
                        $htm.= FunctionsV3::receiptRowTotal(t("Discount") . " $merchant_discount_amount%", "(" . displayPrice(baseCurrency() , prettyFormat($discounted_amount, $mid)) . ")");
                      endif;
                      /*POINTS PROGRAM*/
                      if (FunctionsV3::hasModuleAddon("pointsprogram")) {
                        $pts_redeem_amt = 0;
                        if (isset($_SESSION['pts_redeem_amt']) && $_SESSION['pts_redeem_amt'] > 0.01) {
                          $pts_redeem_amt = $_SESSION['pts_redeem_amt'];
                        }
                        else {
                          if ($receipt == true) {
                            if (isset($data['points_discount']) && $data['points_discount'] > 0.01) {
                              $pts_redeem_amt = $data['points_discount'];
                            }
                          }
                        }

                        if ($pts_redeem_amt > 0) {
                          $htm.= FunctionsV3::receiptRowTotal('Points Discount', "(" . PointsProgram::price($pts_redeem_amt) . ")");
                        }
                      }
                    }

                    if (!empty($delivery_charges)) {
                    }

                    if ($free_delivery == true) {
                      $htm.= FunctionsV3::receiptRowTotal("Delivery Fee", t("Free"));
                    }

                    if (!empty($merchant_packaging_charge)) {
                      if ($merchant_packaging_charge >= 0.001) {
                        $htm.= FunctionsV3::receiptRowTotal("Packaging", displayPrice(baseCurrency() , prettyFormat($merchant_packaging_charge, $mid)));
                      }
                    }

                    if ($val['non_taxable'] == 2) 
                      {
                         $htm.= FunctionsV3::receiptRowTotal(t("<b>Tax</b> ") ."$tax_amt%",displayPrice(baseCurrency(),prettyFormat($temp_tax_calculation)));
                      }
                      
                    /*TIPS*/
                    if (isset($data['cart_tip_percentage'])) {
                      if (strlen($data['cart_tip_percentage']) >= 0.0001) {
                        $data['tip_enabled'] = 2;
                        $data['tip_percent'] = $data['cart_tip_percentage'];
                      }
                    }

                    if (isset($data['tip_enabled'])) {
                      if ($data['tip_enabled'] == 2 && $data['tip_percent'] >= 0.0001) {
                        $data['cart_tip_value'] = $subtotal * $data['tip_percent'];
                        $data['cart_tip_percentage'] = $data['tip_percent'] * 100;
                        $htm.= FunctionsV3::receiptRowTotal(t("Tips") . " " . number_format($data['cart_tip_percentage'], 0) . "%", displayPrice(baseCurrency() , prettyFormat($data['cart_tip_value'], $mid)));
                        $total+= $data['cart_tip_value'];
                      }
                    }

                    if (isset($data['card_fee'])) {
                      if ($data['card_fee'] >= 0.1) {
                        $htm.= FunctionsV3::receiptRowTotal("Card Fee", displayPrice(baseCurrency() , prettyFormat($data['card_fee'], $mid)));
                        $total+= $data['card_fee'];
                      }
                    }

                    /*POINTS PROGRAM*/
                    if (FunctionsV3::hasModuleAddon("pointsprogram")) {
                      $htm.= PointsProgram::cartTotalEarnPoints($cart_item, $receipt);
                    }

                    if (!isset($pts_redeem_amt)) {
                      $pts_redeem_amt = 0;
                    }

                    $htm.= CHtml::hiddenField("subtotal_order", $subtotal + $less_voucher + $pts_redeem_amt);
                    $htm.= CHtml::hiddenField("subtotal_order2", $subtotal);
                    $htm.= CHtml::hiddenField("subtotal_extra_charge", $delivery_charges + $merchant_packaging_charge + $temp_tax_calculation);
                    if (!isset($data['cart_tip_percentage'])) {
                      $data['cart_tip_percentage'] = '';
                    }  
                    
                $htm.= '</tr>';


                $item_array_total = array(
                    'subtotal'          => prettyFormat($subtotal),
                    'taxable_total'     => prettyFormat($total_taxable_price),
                    'delivery_charges'  => prettyFormat($delivery_charges),
                    'total'             => prettyFormat($total),
                    'tax'               => prettyFormat($tax),
                    'tax_amt'           => $tax_amt,
                    'curr'              => baseCurrency() ,
                    'mid'               => $mid,
                    'discounted_amount' => prettyFormat($discounted_amount),
                    'merchant_discount_amount'  => $merchant_discount_amount,
                    'merchant_packaging_charge' => $merchant_packaging_charge,
                    'less_voucher'  => $less_voucher,
                    'voucher_type'  => $voucher_type,
                    'tips'          => isset($data['cart_tip_value']) ? $data['cart_tip_value'] : '',
                    'tips_percent'  => $data['cart_tip_percentage'] > 0.1 ? number_format($data['cart_tip_percentage'], 0) . "%" : '',
                    'cart_tip_percentage' => $data['cart_tip_percentage'] > 0.1 ? number_format($data['cart_tip_percentage']) : '',
                    'pts_redeem_amt'  => isset($pts_redeem_amt) ? $pts_redeem_amt : '',
                    'voucher_value'   => isset($_SESSION['voucher_code']['amount']) ? $_SESSION['voucher_code']['amount'] : '',
                    'voucher_types'   => isset($_SESSION['voucher_code']['voucher_type']) ? $_SESSION['voucher_code']['voucher_type'] : ''
                  );
                if ($receipt) {
                    $item_array_total['voucher_value'] = isset($data['voucher_amount']) ? $data['voucher_amount'] : 0;
                    $item_array_total['voucher_types'] = isset($data['voucher_type']) ? $data['voucher_type'] : '';
                  }

                if (isset($data['card_fee'])) {
                    if ($data['card_fee'] > 0) {
                      $item_array_total['card_fee'] = $data['card_fee'];
                    }
                  }


                $this->code    = 1;
                $this->msg   = $check_data;
                $this->details = array(
                      'item-count' => $x,
                      'html'       => $htm,
                      'raw'        => array('item' => $item_array,'total' => $item_array_total));
                $tr_row++;
              }
            $htm.= '</table>';
          }
        else 
          {
            $this->msg     = Yii::t("default", "No Item added yet ");
            $this->details = "else Condition";
          }
      }
    else
      {
        $this->msg     = Yii::t("default", "No Item added yet");
        $this->details = "else Condition";
      }
  }
function displayDeliveryOrderHTML($pos_session_data ='')
  {
    $html = '';
    if(isset($_SESSION['pos_session_data'])) 
      {
        $html.= '<div class="card-actions text-white">';
        $html.= '<h6 class="card-title text-white m-b-0"><i class="fa fa-user"></i>'+$_SESSION['pos_session_data']['client_name']+'</h6>';
        //$html.= '<small class="text-white" style="float:right;"><i class="fa fa-phone"></i>'+$pos_session_data['contact_phone']+'</small>';
        $html.= '</div>';
        $html.= '<a class="text-white" id="clear_client_detail">Clear detail</a>';
      }

      $this->code    = 1; 
      $this->msg     = Yii::t("default", "displayDeliveryOrderHTML");
      $this->details = $html;
    /*else
      {
        $this->msg     = Yii::t("default", "No Item added yet");
        $this->details = "else Condition";
      }*/
  }



function getStaffCategoryList2($merchant_id)
                    {
                    $data_feed = '';
                    $DbExt = new DbExt;
                    $stmt = "SELECT * FROM {{staff_category}} WHERE merchant_id='" . $merchant_id . "' AND status='publish'";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['staff_cat_id']] = $val['staff_cat_name'];
                        }

                      return $data_feed;
                      }

                    return false;
                    }
  public  function getTableInsert($merchant_id)
    {
      $getTable = '';
      $DbExt = new DbExt;

      //where  FC.merchant_id='1'
      $stmt = "select * from {{floorcategory}} as FC left join {{floordata}} As FD on FC.floor_id=FD.floor_category_id  WHERE  FC.merchant_id='" . $merchant_id . "'";

      if($res = $DbExt->rst($stmt))
        {
          return $res;
         /* foreach($res as $val)
            {
              $getTable['merchant_id']        = $val['merchant_id'];
              $getTable['floor_category_id']  = $val['floor_category_id'];
              $getTable['floor_json_details'] = $val['floor_json_details'];
              return $getTable;
            }*/
           
        }
      return false;
    }

                  /*
                  function getStaffCategoryList2($merchant_id='')
                  {
                  $data_feed='';
                  $DbExt=new DbExt;
                  $stmt="
                  SELECT staff_cat_name,staff_cat_id FROM
                  {{staff_category}}

                  WHERE
                  merchant_id='".$merchant_id."'
                  and status='publish'";
                  if ($res=$DbExt->rst($stmt))
                  {
                  foreach ($res as $val)
                  {
                  $data_feed[$val['staff_cat_id']]=$val['staff_cat_name'];
                  }

                  return $data_feed;
                  }

                  return false;
                  }

                  */
                  function getStaffMaritialList()
                    {
                    return array(
                      0 => "Single",
                      1 => "Married",
                      2 => "Divorsed"
                    );
                    }

                  function getTaxMasterType()
                    {
                    return array(
                      'Percentage' => "Percentage",
                      'Flatt Amount' => "Flatt Amount"
                    );
                    }

                  function AdditionalTaxType()
                    {
                    return array(
                      'add' => "Add",
                      'minus' => "Deduction"
                    );
                    }

                  function getTableOrderType()
                    {
                    $data_feed;
                    $DbExt = new DbExt;
                    $stmt = "select * from {{orderpos}}";
                    if ($res = $DbExt->rst($stmt))
                      {
                      foreach($res as $val)
                        {
                        $data_feed[$val['ordertype_id']] = $val['ordertype_name'];
                        }

                      return $data_feed;
                      }

                    return false;
                    }

                  function DisplayAddressBook($id = '')
                    {
                    $DbExt = new DbExt;
                    $stmt = "select * from {{address_book}} where client_id='$id'";
                    if ($res = $DbExt->rst($stmt))
                      {
                        return $res;
                      }
                    }

                  function getStaffQualificationList()
                    {
                    return array(
                      0 => "Graduate",
                      1 => "Master",
                      2 => "PG",
                      3 => "UG"
                    );
                    }

                  function getStaffManagnmentList($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{staff_mgmt}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['staff_mgmt_id']] = $val['staff_first_name'];
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function voucherlistpos()
                    {
                    $mtid = Yii::app()->functions->getMerchantID();
                    $date = date('Y:m:d');
                    $db_ext = new DbExt;
                    $stmt = "SELECT * FROM
             {{voucher_new}}
             WHERE expiration >='$date'  and merchant_id='$mtid'
             
      ";
                    if ($res = $db_ext->rst($stmt))
                      {
                      return $res;
                      }

                    return false;
                    }

                  function getStaffCategoryList($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{staff_category}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['staff_cat_id']] = $val['staff_cat_name'];
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getCategoryList21($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{category}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    AND status in ('publish','published')
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['cat_id']] = array(
                            'category_name' => $val['category_name'],
                            'category_description' => $val['category_description'],
                            'dish' => $val['dish'],
                            'category_name_trans' => $val['category_name_trans'],
                            'category_description_trans' => $val['category_description_trans']
                          );
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }

                  function getPosCategoryList21($merchant_id = '')
                    {
                    $data_feed = '';
                    $stmt = "
    SELECT * FROM
    {{category}}
    WHERE 
    merchant_id='" . $merchant_id . "'
    AND status in ('publish','published')
    ORDER BY sequence ASC
    ";
                    $connection = Yii::app()->db;
                    $rows = $connection->createCommand($stmt)->queryAll();
                    if (is_array($rows) && count($rows) >= 1)
                      {
                      if ($this->data == "list")
                        {
                        foreach($rows as $val)
                          {
                          $data_feed[$val['cat_id']] = array(
                            'category_name' => $val['category_name'],
                            'category_description' => $val['category_description'],
                            'dish' => $val['dish'],
                            'category_name_trans' => $val['category_name_trans'],
                            'category_description_trans' => $val['category_description_trans']
                          );
                          }

                        return $data_feed;
                        }
                        else return $rows;
                      }

                    return false;
                    }
                  }

                /* END CLASS*/
                /**********************************************************************
                FUNCTIONS
                **********************************************************************/
                function getOption($mtid = '', $key = '')
                  {
                  return Yii::app()->functions->getOption($key, $mtid);
                  }

                function getOptionA($key = '')
                  {
                  return Yii::app()->functions->getOptionAdmin($key);
                  }

                function FormatDateTime($date = '', $time = true)
                  {
                  return Yii::app()->functions->FormatDateTime($date, $time);
                  }

                function timeFormat($time = '', $is_display = false)
                  {
                  return Yii::app()->functions->timeFormat($time, $is_display);
                  }

                function cleanNumber($string = '')
                  {
                  return preg_replace("/[^0-9^.]/", "", $string);
                  }

                function explodeData($data)
                  {
                  return Yii::app()->functions->explodeData($data);
                  }

                function prettyFormat($price = '', $merchant_id = '')
                  {
                  return Yii::app()->functions->prettyFormat($price, $merchant_id);
                  }

                function standardPrettyFormat($price = '')
                  {
                  return Yii::app()->functions->standardPrettyFormat($price);
                  }

                function normalPrettyPrice($price = '')
                  {
                  return Yii::app()->functions->normalPrettyPrice($price);
                  }

                function unPrettyPrice($price)
                  {
                  return Yii::app()->functions->unPrettyPrice($price);
                  }

                function arrayKeyExists($needle, $haystack)
                  {
                  $result = array_key_exists($needle, $haystack);
                  if ($result) return $result;
                  foreach($haystack as $v)
                    {
                    if (is_array($v))
                      {
                      $result = arrayKeyExists($needle, $v);
                      }

                    if ($result) return $result;
                    }

                  return $result;
                  }

                function getSelectedItemArray($key = '', $array = '')
                  {
                  if (is_array($array) && count($array) >= 1)
                    {
                    foreach($array as $keys => $val)
                      {
                      if ($key == $keys)
                        {
                        return $val;
                        }
                      }
                    }

                  return false;
                  }

                function getCurrencyCode()
                  {
                  return Yii::app()->functions->getCurrencyCode();
                  }

                function baseCurrency()
                  {
                  return Yii::app()->functions->getCurrencyCode();
                  }

                function baseUrl()
                  {
                  return Yii::app()->request->baseUrl;
                  }

                function getMerchantID()
                  {
                  Yii::app()->functions->getMerchantID();
                  }

                function isIsset($data = '')
                  {
                  if (isset($data))
                    {
                    return $data;
                    }

                  return '';
                  }

                function getDistance($from = '', $to = '', $debug = false)
                  {
                  return Yii::app()->functions->getDistance($from, $to, $debug);
                  }

                function prettyDate($date = '', $full = false)
                  {
                  return Yii::app()->functions->prettyDate($date, $full);
                  }

                function getDeliveryDistance($from_address = '', $merchant_address = '', $country_code = '')
                  {
                  $miles = 0;
                  $miles_raw = 0;
                  if ($distance = getDistance($from_address, $merchant_address, $country_code, true))
                    {
                    $miles = $distance->rows[0]->elements[0]->distance->text;
                    $miles_raw = str_replace(array(
                      " ",
                      "mi"
                    ) , "", $miles);
                    $km = $distance->rows[0]->elements[0]->distance->value;
                    $kms = ($km * 0.621371 / 1000);
                    }

                  return $miles_raw;
                  }

                function getDeliveryDistance2($from_address = '', $merchant_address = '', $country_code = '')
                  {
                  $miles = 0;
                  $miles_raw = 0;
                  $kms = 0;
                  if ($distance = getDistance($from_address, $merchant_address, $country_code, true))
                    {
                    $miles = $distance->rows[0]->elements[0]->distance->text;
                    $miles_raw = str_replace(array(
                      " ",
                      "mi"
                    ) , "", $miles);
                    $km = $distance->rows[0]->elements[0]->distance->value;

                    // $kms=($km * 0.621371 / 1000);

                    $kms = miles2kms(unPrettyPrice($miles_raw));
                    $kms = standardPrettyFormat($kms);
                    }

                  return array(
                    'mi' => $miles_raw,
                    'km' => $kms
                  );
                  }

                function miles2kms($miles)
                  {
                  $ratio = 1.609344;
                  $kms = $miles * $ratio;
                  return $kms;
                  }

                function ft2kms($ft = '')
                  {
                  $ratio = 0.0003048;
                  $ft = $ft * $ratio;
                  return $ft;
                  }

                function adminCurrencySymbol()
                  {
                  return Yii::app()->functions->adminCurrencySymbol();
                  }

                function adminCurrencyCode()
                  {
                  return Yii::app()->functions->adminCurrencyCode();
                  }

                function sendEmail($to = '', $from = '', $subject = '', $body = '', $record_id = '')
                  {
                  return Yii::app()->functions->sendEmail($to, $from, $subject, $body, $record_id);
                  }

                function generateCouponCode($length = 8)
                  {
                  $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                  $ret = '';
                  for ($i = 0; $i < $length; ++$i)
                    {
                    $random = str_shuffle($chars);
                    $ret.= $random[0];
                    }

                  return $ret;
                  }

                function customNumberFormat($n, $precision = 3)
                  {
                  if ($n < 1000000)
                    {

                    // Anything less than a million

                    $n_format = number_format($n);
                    }
                    else
                  if ($n < 1000000000)
                    {

                    // Anything less than a billion

                    $n_format = number_format($n / 1000000, $precision) . 'M';
                    }
                    else
                    {

                    // At least a billion

                    $n_format = number_format($n / 1000000000, $precision) . 'B';
                    }

                  return $n_format;
                  }

                function send($url, $api, $amount, $redirect)
                  {
                  $ch = curl_init();
                  curl_setopt($ch, CURLOPT_URL, $url);
                  curl_setopt($ch, CURLOPT_POSTFIELDS, "api=$api&amount=$amount&redirect=$redirect");
                  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                  $res = curl_exec($ch);
                  curl_close($ch);
                  return $res;
                  }

                function get($url, $api, $trans_id, $id_get)
                  {
                  $ch = curl_init();
                  curl_setopt($ch, CURLOPT_URL, $url);
                  curl_setopt($ch, CURLOPT_POSTFIELDS, "api=$api&id_get=$id_get&trans_id=$trans_id");
                  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                  $res = curl_exec($ch);
                  curl_close($ch);
                  return $res;
                  }

                function bookingStatus()
                  {
                  return array(
                    'pending' => Yii::t("default", 'pending') ,
                    'approved' => Yii::t('default', 'approved') ,
                    'denied' => Yii::t('default', 'denied')
                  );
                  }

                function t($message = '')
                  {
                  return Yii::t("default", $message);
                  }

                function uploadURL()
                  {
                  return Yii::app()->request->baseUrl . "/upload";
                  }

                function assetsURL()
                  {
                  return Yii::app()->request->baseUrl . "/assets";
                  }

                function ccController()
                  {
                  return "/" . Yii::app()->controller->id;
                  }

                function displayPrice($currency = '', $amount = '')
                  {
                  return Yii::app()->functions->displayPrice($currency, $amount);
                  }

                function getWebsiteName()
                  {
                  return Yii::app()->functions->getWebsiteName();
                  }

                function smarty($search = '', $value = '', $subject = '')
                  {
                  return Yii::app()->functions->smarty($search, $value, $subject);
                  }

                function getAdminGlobalSender()
                  {
                  $from = Yii::app()->functions->getOptionAdmin("global_admin_sender_email");
                  if (empty($from))
                    {
                    $from = 'no-reply@' . $_SERVER['HTTP_HOST'];
                    }

                  return $from;
                  }

                function initialStatus()
                  {
                  return 'initial_order';
                  }

                function websiteUrl()
                  {
                  return Yii::app()->getBaseUrl(true);
                  }

                function membershipType($is_commission = '')
                  {
                  if ($is_commission == 2)
                    {
                    return t("Commission");
                    }
                    else return t("Membership");
                  }

                function withdrawalStatus()
                  {
                  return Yii::app()->functions->withdrawalStatus();
                  }

                function displayDate($date = '')
                  {
                  return Yii::app()->functions->displayDate($date);
                  }

                function createUrl($url = '')
                  {
                  return Yii::app()->createUrl($url);
                  }

                function qTranslate($text = '', $key = '', $data = '', $cookie_lang_id = 'kr_lang_id')
                {
                  $p = new CHtmlPurifier();

                  if (Yii::app()->functions->getOptionAdmin("enabled_multiple_translation") != 2)
                  {
                    return stripslashes($text);
                  }

                  $key = $key . "_trans";
                  $id = Yii::app()->language;

                  // dump($text);dump($key); dump($data);

                  if (!empty($id))
                  {
                    if (is_array($data) && count($data) >= 1)
                    {
                      if (isset($data[$key]))
                      {
                        if (array_key_exists($id, (array)$data[$key]))
                        {
                          if (!empty($data[$key][$id]))
                          {
                            return $p->purify(stripslashes($data[$key][$id]));
                          }
                        }
                      }
                    }
                  }
                  return $p->purify(stripslashes($text));
                }
                function okToDecode()
                {
                  $version = phpversion();
                  if ($version > 5.3)
                    {
                    return true;
                    }

                  return false;
                  }

                function geoCoding($lat = '', $lng = '')
                  {
                  return Yii::app()->functions->geoCoding($lat, $lng);
                  }

                function q($data = '')
                  {
                  return Yii::app()->db->quoteValue($data);
                  }

                function getNextClientID()
                  {
                  $DbExt = new DbExt;
                  $stmt = "
    SHOW TABLE STATUS WHERE name='{{client}}'
    ";
                  if ($res = $DbExt->rst($stmt))
                    {
                    return $res[0]['Auto_increment'] . Yii::app()->functions->generateRandomKey(3);
                    }

                  return false;
                  }

                function clearString($text = '')
                  {
                  if (!empty($text))
                    {
                    return stripslashes($text);
                    }

                  return;
                  }

