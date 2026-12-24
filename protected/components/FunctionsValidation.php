<?php
class FunctionsValidation extends CApplicationComponent 
{
	public $data;
	public $sms_msg;
	public $code=2;
	public $msg;
	public $details;
	public $db_ext;
	public $has_session=false;
	public $search_result_total=0;
	public $additional_details;
	public function __construct()
	{
		$this->db_ext=new DbExt; 		
	}


	public function CheckItemsInOrders($item_id='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{order_details}}
		WHERE
		item_id='$item_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;

	}
	
	public function CheckFloorCategoryInFloorTable($floor_cat_id='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{floordata}}
		WHERE
		floor_category_id='$floor_cat_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;

	}

	public function CheckStaffCategoryInStaffMangnmentTable($staff_cat_id='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{staff_mgmt}}
		WHERE
		staff_cat_id='$staff_cat_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;

	}

	public function CheckPaymnetTermMasterInVendorMasterTable($vendor_payment_terms='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{vendor_master}}
		WHERE
		vendor_payment_terms='$vendor_payment_terms'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;

	}
	

	public function CheckVendorMasterForStockEntry($vendor_id='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{stock_entry}}
		WHERE
		vendor_id='$vendor_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;
	}

	public function CheckStoreMgmtForStockEntry($store_id='')
	{
       $DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{stock_entry}}
		WHERE
		store_id='$store_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;
	}

	public function CheckUnitMasterForStockEntry($unit_id='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT item_json FROM
		{{stock_entry}}";
        $json=array();
        $json1=array();
        $row_count=0;
		if ($res=$DbExt->rst($stmt))
		{
		   foreach ($res as $key => $value) 
		   {
		      $json[]= json_decode($value['item_json']);
		   }
		   foreach ($json as $key => $value) 
		   { 
		   	   foreach ($value as $k => $val) 
		   	   {
		   	        $json1[]=$val->units;
		   	   }
		   	    
                
		   }
		   foreach ($json1 as $key => $value) 
		   {
		     if($value==$unit_id)
		     {
		     	$row_count++;
		     }	
		   }
		   
		   return $row_count;
		}
		
	}

	public function CheckIngredientsForStockEntry($ingredients_id='')
	{
        $DbExt=new DbExt;
		$stmt="SELECT item_json FROM
		{{stock_entry}}";
        $json=array();
        $json1=array();
        $row_count=0;
		if ($res=$DbExt->rst($stmt))
		{
		   foreach ($res as $key => $value) 
		   {
		      $json[]= json_decode($value['item_json']);
		   }
		   foreach ($json as $key => $value) 
		   { 
		   	   foreach ($value as $k => $val) 
		   	   {
		   	        $json1[]=$val->ingredients;
		   	   }
		   	    
                
		   }
		   foreach ($json1 as $key => $value) 
		   {
		     if($value==$ingredients_id)
		     {
		     	$row_count++;
		     }	
		   }
		   
		   return $row_count;
		}

	} 

	public function CheckCategoryMasterInStockEntry($cat_id='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT category FROM
		{{item}}";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			 foreach ($res as $key => $value) 
		   {
		      $json[]= (array)json_decode($value['category'],true);
		   }
		   
		    foreach ($json as $key => $value) 
		   { 
		   	   foreach ($value as $k => $val) 
		   	   {
		   	        $json1[]=$val;
		   	   }
		   	    
                
		   }
		   foreach ($json1 as $key => $value) 
		   {
		     if($value==$cat_id)
		     {
		     	$row_count++;
		     }	

		   }
		   
		   return $row_count;


	    }		
	}

	public function CheckSubCategoryInSubCategoryItem($subcat_id='')
	{
        $DbExt=new DbExt;
		$stmt="SELECT category FROM
		{{subcategory_item}}";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			 foreach ($res as $key => $value) 
		   {
		      $json[]= (array)json_decode($value['category'],true);
		   }
		   
		    foreach ($json as $key => $value) 
		   { 
		   	   foreach ($value as $k => $val) 
		   	   {
		   	        $json1[]=$val;
		   	   }
		   	    
                
		   }
		   foreach ($json1 as $key => $value) 
		   {
		     if($value==$subcat_id)
		     {
		     	$row_count++;
		     }	

		   }
		   
		   return $row_count;


	    } 
	  	
	}

	public function CheckChefInItem($chef_id='')
	{
		$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{item}}
		WHERE
		chef_id='$chef_id'";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;
	}
    
    public function CheckWaiterInKot($waiter_id='')
    {  
    	$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{kot_order}}
		WHERE
		waiter_id='$waiter_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;

    } 
    
    public function CheckClientInKot($client_id='')
    {
    	$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{kot_order}}
		WHERE
		client_id='$client_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;
    }
    //admin side validation function
    
    public function CheckCusineInMerchant($cuisine_id='')
    {
            
        $DbExt=new DbExt;
		$stmt="SELECT cuisine FROM
		{{merchant}}";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			 foreach ($res as $key => $value) 
			 {
			      $json[]= (array)json_decode($value['cuisine'],true);
			 }
		   
		    foreach ($json as $key => $value) 
		   { 
		   	   foreach ($value as $k => $val) 
		   	   {
		   	        $json1[]=$val;
		   	   }
		   	    
                
		   }
		   foreach ($json1 as $key => $value) 
		   {
		     if($value==$cuisine_id)
		     {
		     	$row_count++;
		     }	

		   }
		   
		   return $row_count;


	    }
    }
    public function CheckMerchantInOrder($merchant_id='')
    {
    	$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{order}}
		WHERE
		merchant_id='$merchant_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;
    }
    public function CheckPackagesInMerchant($package_id='')
    {
    	$DbExt=new DbExt;
		$stmt="SELECT count(*) as row_count FROM
		{{merchant}}
		WHERE
		package_id='$package_id'
		
		";
		if ($res=$DbExt->rst($stmt)){
			return $res[0];
		}
		return false;
    }
 
}
