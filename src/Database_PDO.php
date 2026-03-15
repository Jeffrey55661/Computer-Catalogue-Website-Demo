<?php

$Host = 'localhost';
$User = 'root';
$Password = '';
$Database_Name = 'computer_db';

class Database_PDO
{
    private $connection;
	
	function __construct($DB_Name){
		$this->Open_Connection($DB_Name);

        if(!empty($this->connection))
        {
            //echo "You are Connected! ";
        }
	}
	
	function __destruct(){
		$this->Close_Connection();
	}

    public function Get_Connection(){
		return $this->connection;
	}

    private function Open_Connection($DB_Name){
        global $Host, $User, $Password;
        try
        {
            $this->connection = new PDO("mysql:host=$Host; dbname=$DB_Name",$User,$Password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOEXCEPTION $exception)
        {
            echo "Connection Failed: ".$exception->getMessage();
        }
    }

    private function Close_Connection(){
        $this->connection = null;
    }
}

?>