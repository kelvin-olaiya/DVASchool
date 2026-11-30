<?php

	require_once "../mgr/EventiMgr.php";
	
	$eventiMgr = new EventiMgr();
	$user_data = check_auth(apache_request_headers());
	
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		mustBeLogged($user_data);
		$dati = $_POST;

		switch ($dati["action"])
		{
			case 'ne': //nuovoevento
				$params = array('descrizione', 'giorno', 'dalle', 'alle');
				
				if(!checkParams($dati, $params))
				{
					print json_encode(array("success"=> false, "data"=>'Dati Mancanti'));
					exit();
				}

				$descrizione = $dati['descrizione'];
				$giorno = $dati['giorno'];
				$dalle = $dati['dalle'];
				$alle = $dati['alle'];
				$idAula = $dati['idAula'];
				$idDocente = (isset($dati['idDocente']) && $dati['idDocente'] > '') ? $dati['idDocente'] : $user_data['id'];
				$note = $dati['note'];

				if(strtotime($dalle) > strtotime($alle))
				{
					print json_encode(array("success"=> false, "data"=>"Ora del termine è precedente all'ora di inizio"));
					exit();
				}

				if(strtotime(dateForDB($giorno)) <= strtotime(date('Y-m-d')))
				{
					print json_encode(array("success"=> false, "data"=>"Puoi prenotare solo eventi successivi ad oggi"));
					exit();
				}

				$esito = $eventiMgr->createEvento($giorno, $idAula, $dalle, $alle, $descrizione, $idDocente, $note);

				if($esito)
				{
					print json_encode(array("success"=> true, "data"=>$esito));
				}
				else
				{
					print json_encode(array("success"=> false, "data"=>'error'));
				}

				break;

			case 'ee':
				if(!checkParams($dati, array('idEvento')))
				{
					print json_encode(array("success"=> false, "data"=>'Dati Mancanti'));
					exit();
				}

				$esito = $eventiMgr->eliminaEvento($dati['idEvento']);
				if($esito)
				{
					print json_encode(array("success"=> true, "data"=>$esito));
				}
				else
				{
					print json_encode(array("success"=> false, "data"=>'error'));
				}

			break;
			
			default:
				
				break;
		}

	}

	if($_SERVER['REQUEST_METHOD'] == "GET")
	{
		$dati = $_GET;
		switch ($dati["action"])
		{
			case 'ga': //GetAule
				$edificio = $dati['edificio'];
				$tipo = $dati['tipo'];
				$giorno = $dati['giorno'];
				$inizio = $dati['dalle'];
				$fine = $dati['alle'];

				$dati = $eventiMgr->getAule($edificio, $tipo, $giorno, $inizio, $fine);
				sendData($dati);
				break;

			case 'ped': //ProssimiEventiDoc
				$dati = $eventiMgr->prossimiEventi($user_data['id']);
				sendData($dati);
				break;

			case 'pe': //ProssimiEventi
				$dati = $eventiMgr->prossimiEventi();
				sendData($dati);
				break;

			case 'eo': //EventiOggi
				$dati = $eventiMgr->odierniEventi();
				sendData($dati);
				break;

			case 'eod': //EventiOggi
				$dati = $eventiMgr->odierniEventi($user_data['id']);
				sendData($dati);
				break;

			case 'red': //reportDoc
				$dati = $eventiMgr->report($user_data['id']);
				sendData($dati);
				break;
			
			default:
				
				break;
		}
	}
