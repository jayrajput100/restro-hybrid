<?php
if (!isset($_SESSION)) { session_start(); }
class STAFFRoster extends DbExt 
{
	public $config;
	public $params;
	public $mode;
	public $error;
	public $msg;
	public $debug=FALSE;
	public $query;


	public function __construct(){
		
		//$db = new PDO($dsn, $username, $password, $options);
		switch($_SERVER["REQUEST_METHOD"]) {
		    case "GET":
		        $result = Yii::app()->functions->read($_GET);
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
		            $databaseId = Yii::app()->functions->create($db, $body); 
		            $result["tid"] = $databaseId; 
		        } elseif($action == "updated") { 
		            Yii::app()->functions->update($db, $body, $id); 
		        } elseif($action == "deleted") { 
		            Yii::app()->functions->delete($db, $id); 
		        } 
		    break; 
		    default: 
		        throw new Exception("Unexpected Method"); 
		    break;
		}
		 
		header("Content-Type: application/json");
		echo json_encode($result);
	}
}