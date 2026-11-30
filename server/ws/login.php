<?php

	require_once "../mgr/LoginMgr.php";
	
	$loginMgr = new LoginMgr();
	
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		$dati = $_POST;

		switch ($dati["action"])
		{
			case 'login':
				$esito = $loginMgr->login($dati['username'], $dati['password']);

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

	// if($loginMgr->updateLdapDocenti())
	// {
	// 	echo "docenti inseriti con successo";
	// }