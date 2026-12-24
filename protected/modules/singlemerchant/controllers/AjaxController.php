<?php

class AjaxController extends CController
{
	public $code=2;
	public $msg;
	public $details;
	public $data;
	
	public function __construct()
	{
		$this->data=$_POST;	
	}
	
	public function init()
	{
		FunctionsV3::handleLanguage();
		$lang=Yii::app()->language;				
	}
	
	public function beforeAction($action)
	{		
		if(!Yii::app()->functions->isAdminLogin()){
		   $this->msg = SingleAppClass::t("Session has expired please relogin again");
		   $this->jsonResponse();
		}	
		return true;
	}
	
	private function jsonResponse()
	{
		$resp=array('code'=>$this->code,'msg'=>$this->msg,'details'=>$this->details);
		echo CJSON::encode($resp);
		Yii::app()->end();
	}
	
	private function otableNodata()
	{
		if (isset($_GET['sEcho'])){
			$feed_data['sEcho']=$_GET['sEcho'];
		} else $feed_data['sEcho']=1;	   
		     
        $feed_data['iTotalRecords']=0;
        $feed_data['iTotalDisplayRecords']=0;
        $feed_data['aaData']=array();		
        echo json_encode($feed_data);
    	die();
	}

	private function otableOutput($feed_data='')
	{
	  echo json_encode($feed_data);
	  die();
    }    
    
	public function actionIndex()
	{					
	}	
	
	public function t($msg='')
	{
		return SingleAppClass::t($msg);
	}
	
	public function actionsavesettings()
	{		
		$merchant_id = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';
		$params = array(
		  'single_app_keys'=>trim($this->data['single_app_keys']),
		  'date_modified'=>FunctionsV3::dateNow(),
		  'ip_address'=>$_SERVER['REMOTE_ADDR']
		);		
		if($merchant_id>0){
			$db = new  DbExt();
			if ($db->updateData("{{merchant}}",$params,'merchant_id',$merchant_id)){
				$this->code = 1;
				$this->msg = $this->t("Successful");
			} else $this->msg = $this->t("Failed cannot update. please try again later");
		} else $this->msg = $this->t("Invalid merchant id");
		$this->jsonResponse();
	}
	
	public function actiongenerateKeys()
	{
		$single_app_keys  = SingleAppClass::generateMerchantKeys();
		$this->code = 1;
		$this->msg = "OK";
		$this->details= $single_app_keys;
		$this->jsonResponse();		
	}
	
    public function actionUpload()
	{
		require_once('Uploader.php');
		$path_to_upload=Yii::getPathOfAlias('webroot')."/upload";
        $valid_extensions = array('jpeg', 'png' ,'jpg'); 
        if(!file_exists($path_to_upload)) {	
           if (!@mkdir($path_to_upload,0777)){           	               	
           	    $this->msg=SingleAppClass::t("Error has occured cannot create upload directory");
                $this->jsonResponse();
           }		    
	    }
	    
        $Upload = new FileUpload('uploadfile');
        $ext = $Upload->getExtension(); 
        $Upload->newFileName = $_GET['uploadfile']."_".time().".".$ext;
        $result = $Upload->handleUpload($path_to_upload, $valid_extensions);                
        if (!$result) {                    	
            $this->msg=$Upload->getErrorMsg();            
        } else {         	
        	$this->code=1;
        	$this->msg=SingleAppClass::t("upload done");        	        			
            $this->details=array(			
			  'file_url'=>Yii::app()->getBaseUrl(true)."/upload/".$Upload->newFileName,
			  'file_name'=>$Upload->newFileName
			);
        }
        $this->jsonResponse();
	}	
	
	public function actionsave_appsettings()
	{
		
        $merchant_id = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';
		
		if($merchant_id<=0){
	    	$this->msg = $this->t("Invalid merchant id");
	    	$this->jsonResponse();
	    }
		
		$this->code = 1;		
	    $this->msg = $this->t("Successful");

        Yii::app()->functions->updateOption("singleapp_default_image",
	    isset($this->data['singleapp_default_image'])?$this->data['singleapp_default_image']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_location_accuracy",
	    isset($this->data['singleapp_location_accuracy'])?$this->data['singleapp_location_accuracy']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_default_lang",
	    isset($this->data['singleapp_default_lang'])?$this->data['singleapp_default_lang']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_help_url",
	    isset($this->data['singleapp_help_url'])?$this->data['singleapp_help_url']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_terms_url",
	    isset($this->data['singleapp_terms_url'])?$this->data['singleapp_terms_url']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_privacy_url",
	    isset($this->data['singleapp_privacy_url'])?$this->data['singleapp_privacy_url']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_time_format",
	    isset($this->data['singleapp_time_format'])?$this->data['singleapp_time_format']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_time_interval",
	    isset($this->data['singleapp_time_interval'])?$this->data['singleapp_time_interval']:''
	    ,$merchant_id);
	    
		$this->jsonResponse();
	}
	
	public function actionsave_socialsettings()
	{
		$merchant_id = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';
	    if($merchant_id<=0){
	    	$this->msg = $this->t("Invalid merchant id");
	    	$this->jsonResponse();
	    }
	    
	    $this->code = 1;		
	    $this->msg = $this->t("Successful");	    	   
	    
		Yii::app()->functions->updateOption("singleapp_enabled_fblogin",
	    isset($this->data['singleapp_enabled_fblogin'])?$this->data['singleapp_enabled_fblogin']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_enabled_google",
	    isset($this->data['singleapp_enabled_google'])?$this->data['singleapp_enabled_google']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_fb_save_pic",
	    isset($this->data['singleapp_fb_save_pic'])?$this->data['singleapp_fb_save_pic']:''
	    ,$merchant_id);
	    
		$this->jsonResponse();
	}
	
	public function actionsave_sandroidsettings()
	{	
		$merchant_id = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';
	    if($merchant_id<=0){
	    	$this->msg = $this->t("Invalid merchant id");
	    	$this->jsonResponse();
	    }
	    
	    $this->code = 1;		
	    $this->msg = $this->t("Successful");	
	    
	    Yii::app()->functions->updateOption("singleapp_enabled_pushpic",
	    isset($this->data['singleapp_enabled_pushpic'])?$this->data['singleapp_enabled_pushpic']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_push_icon",
	    isset($this->data['singleapp_push_icon'])?$this->data['singleapp_push_icon']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_push_picture",
	    isset($this->data['singleapp_push_picture'])?$this->data['singleapp_push_picture']:''
	    ,$merchant_id);
	    
		$this->jsonResponse();
	}
	
	public function actionsave_fcm()
	{
		
		$merchant_id = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';		
	    if($merchant_id<=0){
	    	$this->msg = $this->t("Invalid merchant id");
	    	$this->jsonResponse();
	    }
	    
	    $this->code = 1;		
	    $this->msg = $this->t("Successful");	
	    
		Yii::app()->functions->updateOption("singleapp_android_push_key",
	    isset($this->data['singleapp_android_push_key'])?$this->data['singleapp_android_push_key']:''
	    ,$merchant_id);
		$this->jsonResponse();
	}
	
    public function actionUploadCertificate()
	{
		require_once('Uploader.php');
		$path_to_upload=Yii::getPathOfAlias('webroot')."/upload/certificate";
        $valid_extensions = array('pem'); 
        if(!file_exists($path_to_upload)) {	
           if (!@mkdir($path_to_upload,0777)){           	               	
           	    $this->msg=$this->t("Error has occured cannot create upload directory");
                $this->jsonResponse();
           }		    
	    }
	    
        $Upload = new FileUpload('uploadfile');
        $ext = $Upload->getExtension();         
        $Upload->newFileName = $_GET['uploadfile']."_".time().".".$ext;
        $result = $Upload->handleUpload($path_to_upload, $valid_extensions);                
        if (!$result) {                    	
            $this->msg=$Upload->getErrorMsg();            
        } else {         	
        	$this->code=1;
        	$this->msg=$this->t("upload done");        	        
			$this->details=array(			
			  'file_url'=>Yii::app()->getBaseUrl(true)."/upload/".$Upload->newFileName,
			  'file_name'=>$Upload->newFileName
			);
        }
        $this->jsonResponse();
	}
	
	public function actionsave_settingios()
	{		
	    $this->code = 1;		
	    $this->msg = $this->t("Successful");	
	    
	    Yii::app()->functions->updateOption("singleapp_ios_push_mode",
	    isset($this->data['singleapp_ios_push_mode'])?$this->data['singleapp_ios_push_mode']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_ios_passphrase",
	    isset($this->data['singleapp_ios_passphrase'])?$this->data['singleapp_ios_passphrase']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_ios_push_dev_cer",
	    isset($this->data['singleapp_ios_push_dev_cer'])?$this->data['singleapp_ios_push_dev_cer']:''
	    ,$merchant_id);
	    
	    Yii::app()->functions->updateOption("singleapp_ios_push_prod_cer",
	    isset($this->data['singleapp_ios_push_prod_cer'])?$this->data['singleapp_ios_push_prod_cer']:''
	    ,$merchant_id);
	    
		$this->jsonResponse();
	}
	
	public function actionregisteredDeviceList()
	{
				
		$aColumns = array(
		  'client_id','first_name','device_platform',
		  'device_id','enabled_push','date_created','client_id'
		);
		
		$t=AjaxDataTables::AjaxData($aColumns);		
		if (isset($_GET['debug'])){
		    dump($t);
		}
		
		if (is_array($t) && count($t)>=1){
			$sWhere=$t['sWhere'];
			$sOrder=$t['sOrder'];
			$sLimit=$t['sLimit'];
		}	
		
		$and=" AND status in ('active')";
		$and.=" AND device_id !='' ";
						
		$stmt="SELECT SQL_CALC_FOUND_ROWS a.*
		FROM
		{{client}} a
		WHERE 1		
		$sWhere
		$and
		$sOrder
		$sLimit
		";
		if (isset($_GET['debug'])){
		   dump($stmt);
		}
		
		$DbExt=new DbExt; 
		if ( $res=$DbExt->rst($stmt)){
			
			$iTotalRecords=0;						
			$stmtc="SELECT FOUND_ROWS() as total_records";
			if ( $resc=$DbExt->rst($stmtc)){									
				$iTotalRecords=$resc[0]['total_records'];
			}
			
			$feed_data['sEcho']=intval($_GET['sEcho']);
			$feed_data['iTotalRecords']=$iTotalRecords;
			$feed_data['iTotalDisplayRecords']=$iTotalRecords;										
			
			foreach ($res as $val) {
				$date_created=Yii::app()->functions->prettyDate($val['date_created'],true);
			    $date_created=Yii::app()->functions->translateDate($date_created);					
			    
			    $link=Yii::app()->createUrl('singlemerchant/index/send_push',array(
			      'id'=>$val['client_id']
			    ));
			    $psh=SingleAppClass::t("Send a push");
			    $action="<a class=\"send-a-push\" data-id=\"$val[client_id]\" href=\"$link\" title=\"$psh\">
			    <i class=\"fa fa-commenting\" ></i>
			    </a>";
			    
				$feed_data['aaData'][]=array(
				  $val['client_id'],				  
				  $val['first_name']." ".$val['last_name'],
				  SingleAppClass::t( strtolower($val['device_platform']) ),
				  "<p class=\"concat-text\">".$val['device_id']."..."."</p>",
				  $val['enabled_push']==1?SingleAppClass::t("Yes"):'',				  
				  $date_created,
				  $action
				);
			}
			if (isset($_GET['debug'])){
			   dump($feed_data);
			}
			$this->otableOutput($feed_data);	
		}
		$this->otableNodata();
	}
	
	public function actionpushLogs()
	{
		
		$aColumns = array(
		  'id','push_type','client_name','device_id','device_platform','push_title','push_message','date_created'
		);
		
		$t=AjaxDataTables::AjaxData($aColumns);		
		if (isset($_GET['debug'])){
		    dump($t);
		}
		
		if (is_array($t) && count($t)>=1){
			$sWhere=$t['sWhere'];
			$sOrder=$t['sOrder'];
			$sLimit=$t['sLimit'];
		}	
		
		$and=" AND registration_type ='fcm' ";		
		
				
		$stmt="SELECT SQL_CALC_FOUND_ROWS a.*
		FROM
		{{singleapp_mobile_push_logs}} a
		WHERE 1		
		$sWhere
		$and
		$sOrder
		$sLimit
		";
		if (isset($_GET['debug'])){
		   dump($stmt);
		}
		
		$DbExt=new DbExt; 
		if ( $res=$DbExt->rst($stmt)){
			
			$iTotalRecords=0;						
			$stmtc="SELECT FOUND_ROWS() as total_records";
			if ( $resc=$DbExt->rst($stmtc)){									
				$iTotalRecords=$resc[0]['total_records'];
			}
			
			$feed_data['sEcho']=intval($_GET['sEcho']);
			$feed_data['iTotalRecords']=$iTotalRecords;
			$feed_data['iTotalDisplayRecords']=$iTotalRecords;										
			
			foreach ($res as $val) {
				$date_created=Yii::app()->functions->prettyDate($val['date_created'],true);
			    $date_created=Yii::app()->functions->translateDate($date_created);
			    $status = $val['status'];
			    switch ($status) {
			    	case "pending":
			    	case "process":
			    		break;			    
			    	default:
			    		$status='error';
			    		break;
			    }
			    $date_created.="<br/><span class=\"badge $status\">".$this->t( strip_tags($val['status']) )."</span>";
			    			    
				$feed_data['aaData'][]=array(
				  $val['id'],
				  SingleAppClass::t($val['push_type']),
				  $val['client_name'],
				  "<p class=\"concat-text\">".$val['device_id']."..."."</p>",
				  SingleAppClass::t( strtolower($val['device_platform']) ),
				  $val['push_title'],
				  "<p class=\"concat-text\">".$val['push_message']."..."."</p>",				  
				  $date_created,				  
				);
			}
			if (isset($_GET['debug'])){
			   dump($feed_data);
			}
			$this->otableOutput($feed_data);	
		}
		$this->otableNodata();	
	}
	
	public function actionsendpush()
	{
		
		if(empty($this->data['push_title'])){
			$this->msg =$this->t("Push title is required");
			$this->jsonResponse();
		}
		if(empty($this->data['push_message'])){
			$this->msg =$this->t("Push message is required");
			$this->jsonResponse();
		}
				
	    $client_id = isset($this->data['id'])?$this->data['id']:'';	    
	    if($client_id>0){
	    	if ($data = Yii::app()->functions->getClientInfo($client_id)){	    		
	    		$params = array(
	    		  'client_id'=>$client_id,
	    		  'client_name'=>$data['first_name']." ".$data['last_name'],
	    		  'device_platform'=>$data['device_platform'],
	    		  'device_id'=>$data['device_id'],
	    		  'push_title'=>$this->data['push_title'],
	    		  'push_message'=>$this->data['push_message'],
	    		  'push_type'=>"campaign",
	    		  'date_created'=>FunctionsV3::dateNow(),
	    		  'ip_address'=>$_SERVER['REMOTE_ADDR'],
	    		  'registration_type'=>SingleAppClass::registrationType(),	
	    		);
	    		$db = new DbExt();
	    		if ($db->insertData("{{singleapp_mobile_push_logs}}",$params)){
	    			$this->code = 1;
	    			$this->msg = $this->t("Successful");
	    			
	    			FunctionsV3::fastRequest(FunctionsV3::getHostURL().Yii::app()->createUrl("singlemerchant/cron/processpush"));
	    				    			
	    		} else $this->msg = $this->t("failed cannot insert records. please try again later");
	    	} else $this->msg = $this->t("customer id not found");
	    } else $this->msg = $this->t("Invalid customer id");
	    $this->jsonResponse();
	}
	
	public function actionmerchantList()
	{
		$aColumns = array(
		  'merchant_id','restaurant_name','single_app_keys','status','merchant_id'
		);
		
		$t=AjaxDataTables::AjaxData($aColumns);		
		if (isset($_GET['debug'])){
		    dump($t);
		}
		
		if (is_array($t) && count($t)>=1){
			$sWhere=$t['sWhere'];
			$sOrder=$t['sOrder'];
			$sLimit=$t['sLimit'];
		}	
		
		$and=" AND status IN ('active')";		
		
				
		$stmt="SELECT SQL_CALC_FOUND_ROWS a.*
		FROM
		{{merchant}} a
		WHERE 1		
		$sWhere
		$and
		$sOrder
		$sLimit
		";
		if (isset($_GET['debug'])){
		   dump($stmt);
		}
		
		$DbExt=new DbExt; 
		if ( $res=$DbExt->rst($stmt)){
			
			$iTotalRecords=0;						
			$stmtc="SELECT FOUND_ROWS() as total_records";
			if ( $resc=$DbExt->rst($stmtc)){									
				$iTotalRecords=$resc[0]['total_records'];
			}
			
			$feed_data['sEcho']=intval($_GET['sEcho']);
			$feed_data['iTotalRecords']=$iTotalRecords;
			$feed_data['iTotalDisplayRecords']=$iTotalRecords;										
			
			foreach ($res as $val) {			
				$settings=Yii::app()->createUrl('singlemerchant/index/merchant_settings',array(
			      'merchant_id'=>$val['merchant_id']
			    ));	
				$action = '<a href="'.$settings.'"><i class="fa fa-gear"></i>&nbsp;'.SingleAppClass::t("settings").'</a>';
				$feed_data['aaData'][]=array(				  
				   $val['merchant_id'],
				   $val['restaurant_name'],
				   $val['single_app_keys'],
				   $val['status'],
				   $action
				);
			}
			if (isset($_GET['debug'])){
			   dump($feed_data);
			}
			$this->otableOutput($feed_data);	
		}
		$this->otableNodata();	
	}
	
	public function actionbannerList()
	{
		$this->otableNodata();	
	}
	
	public function actionsave_banner()
	{
		$merchant_id = isset($this->data['merchant_id'])?$this->data['merchant_id']:'';
		if($merchant_id>0){
						
			Yii::app()->functions->updateOption("singleapp_banner",
		    isset($this->data['banner'])?json_encode($this->data['banner']):''
		    ,$merchant_id);
		    
		    Yii::app()->functions->updateOption("singleapp_enabled_banner",
	        isset($this->data['singleapp_enabled_banner'])?$this->data['singleapp_enabled_banner']:''
	        ,$merchant_id);
		    
		    $this->code = 1;		
	        $this->msg = $this->t("Successful");	 
	    
		} else $this->msg = $this->t("invalid merchant id");
		$this->jsonResponse();
	}
	
	public function actionpushBroadcast()
	{
		$aColumns = array(
		  'broadcast_id','push_title','push_message','device_platform','date_created','broadcast_id'
		);
		
		$t=AjaxDataTables::AjaxData($aColumns);		
		if (isset($_GET['debug'])){
		    dump($t);
		}
		
		if (is_array($t) && count($t)>=1){
			$sWhere=$t['sWhere'];
			$sOrder=$t['sOrder'];
			$sLimit=$t['sLimit'];
		}	
		
		$and='';
		
				
		$stmt="SELECT SQL_CALC_FOUND_ROWS a.*
		FROM
		{{singleapp_broadcast}} a
		WHERE 1		
		$sWhere
		$and
		$sOrder
		$sLimit
		";
		if (isset($_GET['debug'])){
		   dump($stmt);
		}
		
		$DbExt=new DbExt; 
		if ( $res=$DbExt->rst($stmt)){
			
			$iTotalRecords=0;						
			$stmtc="SELECT FOUND_ROWS() as total_records";
			if ( $resc=$DbExt->rst($stmtc)){									
				$iTotalRecords=$resc[0]['total_records'];
			}
			
			$feed_data['sEcho']=intval($_GET['sEcho']);
			$feed_data['iTotalRecords']=$iTotalRecords;
			$feed_data['iTotalDisplayRecords']=$iTotalRecords;										
			
			foreach ($res as $val) {			
				$settings=Yii::app()->createUrl('singlemerchant/index/broadcast_details',array(
			      'id'=>$val['broadcast_id']
			    ));	
				$action = '<a href="'.$settings.'">'.SingleAppClass::t("View details").'</a>';
				
				$date_created = FunctionsV3::prettyDate($val['date_created']);
				$date_created .=" ";
				$date_created .= FunctionsV3::prettyTime($val['date_created']);
				$date_created .= "<br/><p class=\"badge $val[status]\">". SingleAppClass::t($val['status']) ."</p>";
				
				$feed_data['aaData'][]=array(				  
				   $val['broadcast_id'],
				   $val['push_title'],
				   $val['push_message'],
				   $val['device_platform'],
				   $date_created,
				   $action
				);
			}
			if (isset($_GET['debug'])){
			   dump($feed_data);
			}
			$this->otableOutput($feed_data);	
		}
		$this->otableNodata();	
	}
	
	public function actionsaveBroadcast()
	{
		$push_title = isset($this->data['push_title'])?$this->data['push_title']:'';
		$push_message = isset($this->data['push_message'])?$this->data['push_message']:'';
		$device_platform = isset($this->data['device_platform'])?$this->data['device_platform']:'';
		
		if(empty($push_title)){
			$this->msg = $this->t("Push title is invalid");
			$this->jsonResponse();
		}
		if(empty($push_message)){
			$this->msg = $this->t("Push message is invalid");
			$this->jsonResponse();
		}
		
		$params = array(
		 'push_title'=>trim($push_title),
		 'push_message'=>trim($push_message),
		 'device_platform'=>trim($device_platform),
		 'date_created'=>FunctionsV3::dateNow(),
		 'ip_address'=>$_SERVER['REMOTE_ADDR']
		);
		
		
		$db=new DbExt();
				
		if( $db->insertData("{{singleapp_broadcast}}",$params) ) {
			$this->code = 1;
			$this->msg = $this->t("Broadcast saved");
		} else $this->msg = $this->t("failed cannot insert records. please try again later");
				
		$this->jsonResponse();
	}
	
	public function actionpushLogsDetails()
	{
		
		$broadcast_id = isset($_GET['broadcast_id'])?$_GET['broadcast_id']:'';
		
		if(empty($broadcast_id)){
			$broadcast_id='-1';
		}
		if($broadcast_id<=0){
			$broadcast_id='-1';
		}
		
		$aColumns = array(
		  'id','push_type','client_name','device_platform','push_title','push_message','date_created'
		);
		
		$t=AjaxDataTables::AjaxData($aColumns);		
		if (isset($_GET['debug'])){
		    dump($t);
		}
		
		if (is_array($t) && count($t)>=1){
			$sWhere=$t['sWhere'];
			$sOrder=$t['sOrder'];
			$sLimit=$t['sLimit'];
		}	
		
		$and=" AND registration_type ='fcm' ";		
		
				
		$stmt="SELECT SQL_CALC_FOUND_ROWS a.*
		FROM
		{{singleapp_mobile_push_logs}} a
		WHERE 
		broadcast_id=".FunctionsV3::q($broadcast_id)."
		
		$sWhere
		$and
		$sOrder
		$sLimit
		";
		if (isset($_GET['debug'])){
		   dump($stmt);
		}
		
		$DbExt=new DbExt; 
		if ( $res=$DbExt->rst($stmt)){
			
			$iTotalRecords=0;						
			$stmtc="SELECT FOUND_ROWS() as total_records";
			if ( $resc=$DbExt->rst($stmtc)){									
				$iTotalRecords=$resc[0]['total_records'];
			}
			
			$feed_data['sEcho']=intval($_GET['sEcho']);
			$feed_data['iTotalRecords']=$iTotalRecords;
			$feed_data['iTotalDisplayRecords']=$iTotalRecords;										
			
			foreach ($res as $val) {
				$date_created=Yii::app()->functions->prettyDate($val['date_created'],true);
			    $date_created=Yii::app()->functions->translateDate($date_created);
			    $status = $val['status'];
			    switch ($status) {
			    	case "pending":
			    	case "process":
			    		break;			    
			    	default:
			    		$status='error';
			    		break;
			    }
			    $date_created.="<br/><span class=\"badge $status\">".$this->t( strip_tags($val['status']) )."</span>";
			    			    
				$feed_data['aaData'][]=array(
				  $val['id'],
				  SingleAppClass::t($val['push_type']),
				  $val['client_name'],
				  SingleAppClass::t( strtolower($val['device_platform']) ),
				  $val['push_title'],
				  "<p class=\"concat-text\">".$val['push_message']."..."."</p>",				  
				  $date_created,				  
				);
			}
			if (isset($_GET['debug'])){
			   dump($feed_data);
			}
			$this->otableOutput($feed_data);	
		}
		$this->otableNodata();
	}
	
	public function actionpageList()
	{
		$aColumns = array(
		  'page_id','title',
		  'content','sequence',
		  'date_created','page_id'
		);
		
		$t=AjaxDataTables::AjaxData($aColumns);		
		if (isset($_GET['debug'])){
		    dump($t);
		}
		
		if (is_array($t) && count($t)>=1){
			$sWhere=$t['sWhere'];
			$sOrder=$t['sOrder'];
			$sLimit=$t['sLimit'];
		}	
		
		$merchant_id = isset($_GET['merchant_id'])?$_GET['merchant_id']:0;
		if($merchant_id<=0){
			$this->otableNodata();
		}
				
		$stmt="SELECT SQL_CALC_FOUND_ROWS a.*
		FROM
		{{singleapp_pages}} a
		WHERE 
		merchant_id = ".FunctionsV3::q($merchant_id)."
		$sWhere		
		$sOrder
		$sLimit
		";
		if (isset($_GET['debug'])){		   
		   dump($stmt);		   
		}
		
		$DbExt=new DbExt; 
		if ( $res=$DbExt->rst($stmt)){
			
			$iTotalRecords=0;						
			$stmtc="SELECT FOUND_ROWS() as total_records";
			if ( $resc=$DbExt->rst($stmtc)){									
				$iTotalRecords=$resc[0]['total_records'];
			}
			
			$feed_data['sEcho']=intval($_GET['sEcho']);
			$feed_data['iTotalRecords']=$iTotalRecords;
			$feed_data['iTotalDisplayRecords']=$iTotalRecords;										
			
			foreach ($res as $val) {
				$date_created=Yii::app()->functions->prettyDate($val['date_created'],true);
			    $date_created=Yii::app()->functions->translateDate($date_created);					
			    
			    $link=Yii::app()->createUrl('singlemerchant/index/pages_new',array(
			      'id'=>$val['page_id'],
			      'merchant_id'=>$val['merchant_id']
			    ));
			    $psh=SingleAppClass::t("Edit");
			    
			    $action="<a href=\"$link\" title=\"$psh\">
			    <i class=\"fa fa-pencil-square-o\" ></i>
			    </a>";
			    
			    
			    $action.='<a href="javascript:;" class="delete-pages" data-id="'.$val['page_id'].'">
			    <i class="fa fa-trash"></i></a>';
			    
			    $status='<span class="badge '.$val['status'].'">'.SingleAppClass::t($val['status']).'</span>';
			    
			    $use_html='';
			    $content =  "<p class=\"concat-text\">".stripslashes(nl2br(strip_tags($val['content'])))."..."."</p>";
			    if ($val['use_html']==2){
			    	$use_html = '<i class="fa fa-check"></i>';			    	
			    }
			    
			    
				$feed_data['aaData'][]=array(
				  $val['page_id'],
				  stripslashes($val['title']),
				  $content,				  
				  $val['icon'],
				  $use_html,
				  $val['sequence'],  
				  $status.'<br/>'.$date_created,
				  $action
				);
			}
			if (isset($_GET['debug'])){
			   dump($feed_data);
			}
			$this->otableOutput($feed_data);	
		}
		$this->otableNodata();
		
	}

	public function actionsavePages()
	{		
		$validator=new Validator();
		$req=array( 
		  'title'=>SingleAppClass::t("title is required"),
		  'content'=>SingleAppClass::t("content is required"),
		  'merchant_id'=>SingleAppClass::t("merchant id is required"),
		);
		$validator->required($req,$this->data);
		if ( $validator->validate()){
			$params=array(
			  'title'=>$this->data['title'],
			  'content'=>$this->data['content'],
			  'icon'=>isset($this->data['icon'])?$this->data['icon']:'',
			  'sequence'=>isset($this->data['sequence'])?$this->data['sequence']:0,
			  'status'=>$this->data['status'],
			  'date_created'=>FunctionsV3::dateNow(),
			  'ip_address'=>$_SERVER['REMOTE_ADDR'],
			  'use_html'=>isset($this->data['use_html'])?$this->data['use_html']:1,
			  'merchant_id'=>isset($this->data['merchant_id'])?$this->data['merchant_id']:0,
			);
			
			if ( Yii::app()->functions->multipleField()==2){				
				if ( $fields=FunctionsV3::getLanguageList(false)){
					foreach ($fields as $f_val){
						$params["lang_title_$f_val"] = isset($this->data["lang_title_$f_val"])?$this->data["lang_title_$f_val"]:'';
						$params["lang_content_$f_val"] = isset($this->data["lang_content_$f_val"])?$this->data["lang_content_$f_val"]:'';
					}
				}				
			}
			
			$DbExt=new DbExt; 
						
			if(!is_numeric($params['use_html'])){
				unset($params['use_html']);
			}					
			if(!is_numeric($params['sequence'])){
				$params['sequence']=0;
			}			
			if(!is_numeric($params['merchant_id'])){
				$params['merchant_id']=0;
			}
								
			if (isset($this->data['id'])){
				unset($params['date_created']);
				$params['date_modified']=FunctionsV3::dateNow();
				if ( $DbExt->updateData("{{singleapp_pages}}",$params,'page_id',$this->data['id'])){
					$this->code = 1;
					$this->msg = SingleAppClass::t("successfully updated");
					$this->details='';
				} else $this->msg = SingleAppClass::t("Failed cannot saved records");
			} else {				
				if ( $DbExt->insertData("{{singleapp_pages}}",$params)){
					$this->details=Yii::app()->createUrl('singlemerchant/index/pages_new',array(
					  'id'=>Yii::app()->db->getLastInsertID(),
					  'merchant_id'=>$params['merchant_id']
					));
					$this->code = 1;
					$this->msg = SingleAppClass::t("Successful");
				} else $this->msg = SingleAppClass::t("Failed cannot saved records");
			}
			
		} else $this->msg= $validator->getErrorAsHTML();
		$this->jsonResponse();
	}	
	
	public function actiondeletePages()
	{
		$this->data = $_GET;
		$page_id = isset($this->data['page_id'])?$this->data['page_id']:0;
		if($page_id>0){
			$DbExt=new DbExt; 
			$DbExt->qry("DELETE FROM
			{{singleapp_pages}}
			WHERE
			page_id=".FunctionsV3::q($this->data['page_id'])."
			");
			$this->code=1;
			$this->msg="OK";
			$this->details='';		
		} else $this->msg = $this->t("invalid page id");
		$this->jsonResponse();
	}

		
} /*end class*/