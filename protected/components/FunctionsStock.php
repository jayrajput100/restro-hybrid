<?php
class FunctionsStock extends CApplicationComponent 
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
    
    public function FetchStock($ing_id='',$merchant_id='')
    { 
    	$DbExt=new DbExt;
		$stmt="SELECT item_json FROM
		{{stock_entry}} where merchant_id='$merchant_id'";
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
		   	        $json1['qty'][]=$val->qty;
		   	        $json1['ing_id'][]=$val->ingredients;
		   	        //$json1[]=$val->ingredients;
		   	   }
		   	    
                
		   }
		   foreach ($json1['ing_id'] as $k => $value) 
		   {
		     if($value==$ing_id)
		     {
		     	$row_count  = $row_count + $json1['qty'][$k] ;
		          //$row_count ++;
		     }	
		   }
		   //$stmt2="Update {{ingredients}} SET  total_qty='$row_count' where ingredients_id='$ing_id'"; 
		   //$res2=$DbExt->rst($stmt2);
           $params_ing=array('total_qty'=>$row_count
           ); 

		   $DbExt->updateData("{{ingredients}}",$params_ing,'ingredients_id',$ing_id);
		   return $row_count;
		}

    }
    //Fetch Cooking Receeipee Step:2 In Ingdents
    public function FetchCookingReceipee($item_id='',$merchant_id='')
    {
    	$DbExt=new DbExt;
		$stmt="SELECT cooking_rec FROM
		{{item}} where merchant_id='$merchant_id' and item_id='$item_id'";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			foreach ($res as $key => $value) 
		   {
		      $json[]= json_decode($value['cooking_rec']);
		   }
		   
		   return $json;
		}	

    }
    
    // Fetch Ingridents Id From Cooking Receipee Stpe:3 In Ingridents
    public function FetchIngridentsId($rec_id='',$merchant_id='')
    {
        $DbExt=new DbExt;
		$stmt="SELECT ingridents_json FROM
		{{cooking_rec}} where merchant_id='$merchant_id' and id='$rec_id'";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			foreach ($res as $key => $value) 
		   {
		      $json[]= json_decode($value['ingridents_json']);
		   }
		    foreach ($json as $key => $value) 
		   { 
		   	     foreach ($value as $k => $val) 
		   	     {
		   	       
		   	        $json1[]=$val->ingredients;
		   	        //$json1[]=$val->ingredients;
		   	     } 
		   	    
                
		   }

		   return $json1;
		}    	
    }
    public function FetchTotalQty($ing_id='',$mer_id='')
    {
        $DbExt=new DbExt;
		$stmt="SELECT * FROM
		{{ingredients}} where merchant_id='$mer_id' and ingredients_id='$ing_id'";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			foreach ($res as $key => $value) 
			{
				$json[$key]['ingredients']=$value['ingredients_id'];
				$json[$key]['qty']=$value['total_qty'];

			}
			return $json;
		}	
    }
    public function FetchBaseIngridents($rec_id='',$mer_id='',$with_out='')
    {
    	$DbExt=new DbExt;
		$stmt="SELECT ingridents_json FROM
		{{cooking_rec}} where merchant_id='$mer_id' and id='$rec_id'  ";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			foreach ($res as $key => $value) 
		   {
		      $json[]= json_decode($value['ingridents_json']);
		   }
		  
		    foreach ($json as $key => $value) 
		    {    $i=0;
		   	     foreach ($value as $k => $val) 
		   	     {  
		   	     	if(sizeof($with_out)>0)
		   	     	{

		   	     		
			   	        if(!in_array($val->ingredients,$with_out)) 
	                    {
	                       $json1[$i]['ingredients']=$val->ingredients;
			   	           $json1[$i]['qty']=$val->qty;
			   	          
			   	        $i++; 
			   	        }   
		   	        }
		   	        else
		   	        {
		   	        	$json1[$i]['ingredients']=$val->ingredients;
			   	        $json1[$i]['qty']=$val->qty;
			   	          
			   	        $i++; 
		   	        }	
		   	     } 
		   	    
                
		    }
           
		   return $json1;
		}
    }
    public function FetchBaseIngridents1($rec_id='',$mer_id='')
    {
    	$DbExt=new DbExt;
		$stmt="SELECT ingridents_json FROM
		{{cooking_rec}} where merchant_id='$mer_id' and id='$rec_id'  ";
        $json=array();
        $json1=array();
        $row_count=0;
        if ($res=$DbExt->rst($stmt))
		{
			foreach ($res as $key => $value) 
		   {
		      $json[]= json_decode($value['ingridents_json']);
		   }
		  
		    foreach ($json as $key => $value) 
		    {    $i=0;
		   	     foreach ($value as $k => $val) 
		   	     {  
		   	     	
		   	        	$json1[$i]['ingredients']=$val->ingredients;
			   	        $json1[$i]['qty']=$val->qty;
			   	           //$json1[]=$val->ingredients;
			   	        $i++; 
		   	        	
		   	     } 
		   	    
                
		    }
           
		   return $json1;
		}
    }
    //Main Function For Ingridents Calculation 
    public function FinalCalculation($item_id='',$mid='',$with_out_array='',$qty1='')
    {    

    	 $xx=0;
    	 
    	 $cooking_rec_id=$this->FetchCookingReceipee($item_id,$mid);
    	 foreach ($cooking_rec_id  as $k12 => $value) 
		 {    

			             foreach ($value as $k11 => $v) 
			             {  
			             	//decode the json and fetch Ingridents ID 
			               	$ingridents_array=$this->FetchIngridentsId($v,$mid);             
			             }  
			        	
			            
			             
		}
		if(sizeof($with_out_array)>0)
		 {
						    	$result1=array_diff($ingridents_array,$with_out_array);   
				                //step:4 completed 
	                            //Step:5 Fetch the value from total value from ingridents table from table 
					                foreach ($result1 as $k3 => $value) 
					                {
					                  $total_qty1[]=$this->FetchTotalQty($value,$mid);   
					                   

					                }
		}
		else
		{
						    	 foreach ($ingridents_array as $k3 => $value) 
					                {
					                  $total_qty1[]=$this->FetchTotalQty($value,$mid);   
					                   

					                }

		}

		foreach($cooking_rec_id  as $k2 => $value) 
		{    

					             foreach ($value as $k99 => $v) 
					             {  
					             	//decode the json and fetch Ingridents ID 
					               	$used_qty=$this->FetchBaseIngridents($v,$mid,$with_out_array);   
					                             
					             }  
		}
		 foreach ($total_qty1 as $k1 => $value) 
		{
			                  	foreach ($value as $k => $v) 
			                  	{
			                  		$new_array[$k1]['ingredients']=$v['ingredients'];
			                  		$new_array[$k1]['qty']=$v['qty'];
			                  	}
		}
		$DbExt=new DbExt;
		 foreach ($used_qty as $k => $value) 
		{
			                 	
			                $mul_qty=$value['qty'] * $qty1;
			                $ing_id=$value['ingredients'];
                            if($new_array[$k]['ingredients']==$value['ingredients'] && $new_array[$k]['qty'] >=$mul_qty)
			                {
			                           $xx++;
			                           //$dr="UPDATE {{ingredients}} SET used_qty='$mul_qty' where ingredients_id='$ing_id' and merchant_id='$mid'";
			                           //Yii::app()->db->createCommand($dr)->execute();
			                } 
			                $final_count=$k+1;
		                           
                    
                 


		}
              

 

        if($xx<$final_count)
		{
							  return '<tr class="item-order-list item-row" style="background-color:#DAF7A6  ;">';
			                  
		}
		else
		{
							  return '<tr class="item-order-list item-row">';
							 //return $io;	
		}  


    }
    public function FinalPass($item_id='',$mid='',$with_out_array='',$qty1='')
    {    

    	 $xx=0;
    	 
    	 $cooking_rec_id=$this->FetchCookingReceipee($item_id,$mid);
    	 foreach ($cooking_rec_id  as $k12 => $value) 
		 {    

			             foreach ($value as $k11 => $v) 
			             {  
			             	//decode the json and fetch Ingridents ID 
			               	$ingridents_array=$this->FetchIngridentsId($v,$mid);             
			             }  
			        	
			            
			             
		}
		if(sizeof($with_out_array)>0)
		 {
						    	$result1=array_diff($ingridents_array,$with_out_array);   
				                //step:4 completed 
	                            //Step:5 Fetch the value from total value from ingridents table from table 
					                foreach ($result1 as $k3 => $value) 
					                {
					                  $total_qty1[]=$this->FetchTotalQty($value,$mid);   
					                   

					                }
		}
		else
		{
						    	 foreach ($ingridents_array as $k3 => $value) 
					                {
					                  $total_qty1[]=$this->FetchTotalQty($value,$mid);   
					                   

					                }

		}

		foreach($cooking_rec_id  as $k2 => $value) 
		{    

					             foreach ($value as $k99 => $v) 
					             {  
					             	//decode the json and fetch Ingridents ID 
					               	$used_qty=$this->FetchBaseIngridents($v,$mid,$with_out_array);   
					                             
					             }  
		}
		 foreach ($total_qty1 as $k1 => $value) 
		{
			                  	foreach ($value as $k => $v) 
			                  	{
			                  		$new_array[$k1]['ingredients']=$v['ingredients'];
			                  		$new_array[$k1]['qty']=$v['qty'];
			                  	}
		}
		$DbExt=new DbExt;
		 foreach ($used_qty as $k => $value) 
		{
			                 	
			                $mul_qty=$value['qty'] * $qty1;
			                $ing_id=$value['ingredients'];
                            if($new_array[$k]['ingredients']==$value['ingredients'] && $new_array[$k]['qty'] >=$mul_qty)
			                {
			                           $xx++;
			                           //$dr="UPDATE {{ingredients}} SET used_qty='$mul_qty' where ingredients_id='$ing_id' and merchant_id='$mid'";
			                           //Yii::app()->db->createCommand($dr)->execute();
			                           $ing_json[$k]['ingredients']=$value['ingredients'];
			                           $ing_json[$k]['qty']=$mul_qty;
			                           //$ing_json[$k]['qty1']=$qty1;

			                } 
			                $final_count=$k+1;
		                           
                          return $ing_json;
                 


		}
              

 

       

    }
    public function comparesecond($item_id='',$mid='',$with_out_array='',$qty1='') 
    {
    	
              

 

               // Stpe:1  Check The Data is Already Exist Or not in the table
	         	$command = Yii::app()->db; 
                $sql1="select count(*) as count from {{temp_order_pos}} where  item_id='$item_id'"; 
                $rows=$command->createCommand($sql1)->queryAll();
                return $rows[0]['count'];
    }
    public function comparethird($mid='',$return_items='',$item_id='',$ing_json='',$qty1='')
    {  
        
           
    	foreach ($return_items as $key => $value) 
    	{  
    		
    		
    		if($value>0)
    		{  
    		    $io[]='>0';  
    			
    			 $DbExt=new DbExt;
    			 //$command1 = Yii::app()->db->createCommand(); 
    			 $sql2="delete from {{temp_order_pos}} where  item_id='$item_id'"; 
		         $res=$DbExt->rst($sql2);
                 
		          /*       

		                  //$command1 = Yii::app()->db->createCommand(); 
		                  $command1->insert('{{temp_order_pos}}',$params);
    		
		          $params=array(                            'temp_order_id'=>rand(1,50000),
		                                       	             'merchant_id'=>$mid,
		                                       	             'item_id'=>$item_id,
		                                       	             'ingridents_json'=>json_encode($ing_json),
		                                       	             'qty'=>$qty1 
		 
		                             );
		           return $params;
		           */                           
    		}
    		else 
    		{    
    			$io[]='<0';
    			
    			 $command = Yii::app()->db;
    			 $params=array(                             'temp_order_id'=>rand(1,50000),
		                                       	             'merchant_id'=>$mid,
		                                       	             'item_id'=>$item_id,
		                                       	             'ingridents_json'=>json_encode($ing_json),
		                                       	             'qty'=>$qty1 
		 
		                             );        

		                  //$command1 = Yii::app()->db->createCommand(); 
		                  $command->createCommand()->insert('{{temp_order_pos}}',$params);
                 
              return $params; 

    		}
    		
    		return $io;	
    	}

    }
   
    
    

    
}	