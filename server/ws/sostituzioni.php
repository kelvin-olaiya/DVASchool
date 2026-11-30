<?php

	require_once "../mgr/SostituzioniMgr.php";
	
	$sostituzioniMgr = new SostituzioniMgr();
	$user_data = check_auth(apache_request_headers()); //ToDo, solo gli autorizzati
	
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		mustBeLogged($user_data);
		$dati = $_POST;
		
		switch ($dati['action'])
		{
			case 'rs':
				$esito = $sostituzioniMgr->registraSostituzioni($dati['giorno'],$dati['sostituzioni']);

				if($esito)
				{
					print json_encode(array("success"=>true, "message"=>'Sostituzioni inserite correttamente'));
					exit();
				}
				
				print json_encode(array("success"=>false));
				break;
				
			case 'ds':
				$esito = $sostituzioniMgr->eliminaSostituzioni($dati['giorno']);

				if($esito)
				{
					print json_encode(array("success"=>true, "message"=>'Sostituzioni inserite correttamente'));
					exit();
				}
				
				print json_encode(array("success"=>false));
				
				break;
			
			default:
				# code...
				break;
		}
	}
	elseif ($_SERVER['REQUEST_METHOD'] == "GET")
	{
		$dati =  $_GET;

		switch ($dati['action'])
		{
			case 'gs':
				$sostituzioni = $sostituzioniMgr->getSostituzioni($dati['giorno']);

				sendData($sostituzioni);
				break;
			case 'gspdf':
				$sostituzioni = $sostituzioniMgr->getSostituzioniForPDF($dati['giorno']);
				
				sendData($sostituzioni);
				break;
			
			default:
				# code...
				break;
		}
	}