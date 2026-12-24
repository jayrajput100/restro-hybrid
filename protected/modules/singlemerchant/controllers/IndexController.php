<?php
//if (!isset($_SESSION)) { session_start(); }


class IndexController extends CController
{
	public $layout='layout';
	public $needs_db_update=false;
		
	public function init()
	{
		FunctionsV3::handleLanguage();
		$lang=Yii::app()->language;				
		$cs = Yii::app()->getClientScript();
		$cs->registerScript(
		  'lang',
		  "var lang='$lang';",
		  CClientScript::POS_HEAD
		);
		
	   $table_translation=array(
	      "tablet_1"=>SingleAppClass::t("No data available in table"),
    	  "tablet_2"=>SingleAppClass::t("Showing _START_ to _END_ of _TOTAL_ entries"),
    	  "tablet_3"=>SingleAppClass::t("Showing 0 to 0 of 0 entries"),
    	  "tablet_4"=>SingleAppClass::t("(filtered from _MAX_ total entries)"),
    	  "tablet_5"=>SingleAppClass::t("Show _MENU_ entries"),
    	  "tablet_6"=>SingleAppClass::t("Loading..."),
    	  "tablet_7"=>SingleAppClass::t("Processing..."),
    	  "tablet_8"=>SingleAppClass::t("Search:"),
    	  "tablet_9"=>SingleAppClass::t("No matching records found"),
    	  "tablet_10"=>SingleAppClass::t("First"),
    	  "tablet_11"=>SingleAppClass::t("Last"),
    	  "tablet_12"=>SingleAppClass::t("Next"),
    	  "tablet_13"=>SingleAppClass::t("Previous"),
    	  "tablet_14"=>SingleAppClass::t(": activate to sort column ascending"),
    	  "tablet_15"=>SingleAppClass::t(": activate to sort column descending"),
    	  'are_you_sure'=>SingleAppClass::t("Are you sure"),
    	  'invalid_file_extension'=>SingleAppClass::t("Invalid File extension"),
    	  'invalid_file_size'=>SingleAppClass::t("Invalid File size"),
    	  'failed'=>SingleAppClass::t("Failed"),
	   );	
	   $js_translation=json_encode($table_translation);
		
	   $cs->registerScript(
		  'js_translation',
		  "var js_translation=$js_translation;",
		  CClientScript::POS_HEAD
		);	
	   	
	}	
	
    public function beforeAction($action)
	{				
		
		if(!Yii::app()->functions->isAdminLogin()){
			$this->redirect(Yii::app()->createUrl('/admin/noaccess'));
			Yii::app()->end();		
		}
		
		/*CHECK DATABASE*/
	    $new=0;
	    	    
	    $new_fields=array('delivery_lat'=>"delivery_lat");
		if ( !FunctionsV3::checkTableFields('singleapp_cart',$new_fields)){			
			$new++;
		}
		
		/*2.0*/
		$new_fields=array('is_read'=>"is_read");
		if ( !FunctionsV3::checkTableFields('singleapp_mobile_push_logs',$new_fields)){			
			$new++;
		}
		
		if( !FunctionsV3::checkIfTableExist('singleapp_broadcast')){
			$new++;
		}	
		if( !FunctionsV3::checkIfTableExist('singleapp_pages')){
			$new++;
		}	
		
		if ($new>0){
			$this->needs_db_update=true;
		} else $this->needs_db_update=false;
	    
		
		return true;
	}	
	
	public function actionIndex(){			
		$this->redirect(Yii::app()->createUrl('/'.SingleAppClass::moduleName().'/index/settings'));
	}		
	
	public function actionsettings()
	{				
		$this->render('merchant-list',array(		
		  'modulename' => SingleAppClass::moduleName(),			  		  
		));  
	}
	
	public function actiondevice()
	{
		$this->render('device_list',array(		
		  'modulename' => SingleAppClass::moduleName(),		  
		));  
	}
	
	public function actionpush_logs()
	{
		$this->render('push_logs',array(		
		  'modulename' => SingleAppClass::moduleName(),		  
		));  
	}
	
	public function actionsend_push()
	{
		$client_id = isset($_GET['id'])?$_GET['id']:'';		
		if($client_id>0){	
			if ($data = Yii::app()->functions->getClientInfo($client_id)){
				$this->render('send_push',array(		
				  'modulename' => SingleAppClass::moduleName(),			  				  
				  'data'=>$data
				));  
			} else $this->render('error',array(
			  'message'=>SingleAppClass::t("Client id not found")
		    ));
		} else $this->render('error',array(
			  'message'=>SingleAppClass::t("invalid client id")
		    ));
	}
	
	public function actioncron_jobs()
	{
		$this->render('cron_jobs',array(		
		  'modulename' => SingleAppClass::moduleName(),			  			  
		));  
	}
	
	public function actionmerchant_settings()
	{
		$merchant_id = isset($_GET['merchant_id'])?$_GET['merchant_id']:'';		
		if($merchant_id>0){
			if($merchant_info = FunctionsV3::getMerchantInfo($merchant_id)){
				$this->render('settings-merchant',array(
				  'merchant_id'=>$merchant_id,
				  'merchant_info'=>$merchant_info,
				  'modulename' => SingleAppClass::moduleName(),	
				  'single_app_keys'=>$merchant_info['single_app_keys']
				));
			} else $this->render('error',array(
			  'message'=>SingleAppClass::t("merhcant information not found")
			));
		} else {
			$this->render('error',array(
			  'message'=>SingleAppClass::t("Invalid merchant id")
			));
		}
	}
	
	public function actionpush_broadcast()
	{
		$this->render('push_broadcast_list',array(		
		  'modulename' => SingleAppClass::moduleName(),		  
		));  
	}
	
	public function actionbroadcast_new()
	{
		$this->render('push_broadcast_new',array(		
		  'modulename' => SingleAppClass::moduleName(),		  
		));  
	}
	
	public function actionbroadcast_details()
	{
		$broadcast_id = isset($_GET['id'])?$_GET['id']:'';		
		$this->render('push_broadcast_details',array(		
		  'modulename' => SingleAppClass::moduleName(),	
		  'broadcast_id'=>$broadcast_id
		));  
	}
	
	public function actionpages_new()
	{
		$data = array();
		$merchant_id = isset($_GET['merchant_id'])?$_GET['merchant_id']:'';		
		$page_id = isset($_GET['id'])?$_GET['id']:'';		
		if($page_id>0){
			$data = SingleAppClass::getPagesByID($page_id);
		}		
		if($merchant_info = FunctionsV3::getMerchantInfo($merchant_id)){					
			$this->render('pages_new',array(		
			  'modulename' => SingleAppClass::moduleName(),	
			  'merchant_id'=>$merchant_id,
			  'data'=>$data,
			  'merchant_info'=>$merchant_info
			));  
		} else {
			$this->render('error',array(					  
			  'message'=>SingleAppClass::t("invalid merchant id")
			));  
		}
	}
	
} /*end class*/