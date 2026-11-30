<?php
	/*
		Questo web service per ora non ha bisogno di un manager,
		in caso si fa presto ad aggiungerlo
	*/
	require_once "../config.php";
	
	//$docentiMgr = new DocentiMgr();
	$user_data = check_auth(apache_request_headers());
	
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		mustBeLogged($user_data);
		$dati = $_POST;
		
		switch ($dati['action'])
		{
			case 'ua':
				$classi = $dati['classi'];
				
				foreach($classi as $c)
				{
					$sql = "UPDATE klv_aule SET aula = ? WHERE id = ? ";
					$query = $db->prepare($sql);
					$query->execute(array(strtoupper($c['aula']), $c['id']));
				}
				
				print json_encode(array("success"=>true));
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
			case 'gc':
				$sql = "SELECT id, classe FROM klv_classi ORDER BY classe ";
				$query = $db->prepare($sql);
				$query->execute();

				$classi = array();
				while($row = $query->fetchObject())
				{
					$classi[] = $row;
				}

				sendData($classi);
				break;
			
			default:
				# code...
				break;
		}
	}