<?php
class DBController 
{
	// private $host = "localhost";
	// private $user = "root";
	// private $password = "";
	// private $database = "phppot_examples";
	// private $conn;
	
	function __construct() 
	{
		$this->db_ext = new DbExt;
		//$this->conn = $this->connectDB();
	}
	
	function connectDB() 
	{
		$conn=Yii::app()->db; 
		return $conn;

    //$rows=$connection->createCommand($stmt)->queryAll();
		// $conn = mysqli_connect($this->host,$this->user,$this->password,$this->database);
		// return $conn;
	}
	
	function runQuery($query) 
	{
		$result = mysqli_query($this->db_ext,$query);
		//$result = mysqli_query($this->conn,$query);
		
		while($row=mysqli_fetch_assoc($result)) 
		{
			$resultset[] = $row;
		}		

		if(!empty($resultset))
			return $resultset;
	}
	
	function numRows($query) 
	{
		$result  = mysqli_query($this->conn,$query);
		$rowcount = mysqli_num_rows($result);
		return $rowcount;	
	}
}
?>