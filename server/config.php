<?php
    require_once "define.php";
    require_once "jwt/src/JWT.php";
    

    ini_set("log_errors", 1);
    ini_set("error_log", "/tmp/php-error.log");
    
    date_default_timezone_set('Europe/Rome');


	$servername = "server-ip:port";
	$username = "username";
	$password = "password";

	try
	{
    	$db = new PDO("mysql:host=$servername;dbname=<database_name>", $username, $password);
    	// set the PDO error mode to exception
    	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    	//echo "Connected successfully"; 
    }
	catch(PDOException $e)
    {
    	echo "Connection failed: " . $e->getMessage();
    }
    require_once "functions.php";

