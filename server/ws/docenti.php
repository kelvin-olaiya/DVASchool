<?php

	require_once "../mgr/DocentiMgr.php";
	
	$docentiMgr = new DocentiMgr();
	$user_data = check_auth(apache_request_headers());
	
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		mustBeLogged($user_data);
		$dati = $_POST;
	}
	elseif ($_SERVER['REQUEST_METHOD'] == "GET")
	{
		$dati =  $_GET;

		switch ($dati['action'])
		{
			case 'gd':
				$docs = $docentiMgr->getDocenti();

				sendData($docs);
				break;
			
			default:
				# code...
				break;
		}
	}