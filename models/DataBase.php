<?php
    class DataBase{
       // #  Conexión Local
        //public static function connection(){
           // $hostname = "localhost";
            //$port = "3306";
            //$database = "db_inventory";
            //$username = "root";
            //$password = "";
			//$pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8",$username,$password);
			//$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			//return $pdo;
		//}
        //conexion 
    
	//conexion remota


    public static function connection(){
        $hostname = "cesar2006.mysql.database.azure.com";
        $port = "3306";
        $database = "db_inventory";
        $username = "cesar";
        $password = "cesar2006.";
        $options = array(
        PDO::MYSQL_ATTR_SSL_CA => 'assets/_docs_/DigiCertGlobalRootG2.crt.pem', //
        
        );
        $pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8",$username,$password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }
}
?>