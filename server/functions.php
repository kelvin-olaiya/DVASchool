<?php

require_once 'config.php';

function check_auth($headers)
{
	global $jwt;
	if (!isset($headers["Authorization"]))
		return false;
	else {
		if(substr($headers["Authorization"], 0, 7) !== "Bearer ")
			return false;
		else {
			$token = substr($headers["Authorization"], 7);

			try
			{
				$decoded = $jwt->decode($token, TK_KEY, array('HS256'));
				return (array)$decoded;
			}
			catch (Exception $e) {
				return false;
			}
		}
	}
}

function mustBeLogged($user)
{
	if($user_data === false)
	{
    	header('HTTP/1.0 401 Unauthorized');
    	echo 'Not authorized';
    	exit;
	}
}

function checkParams($dati, $params)
{	
	foreach ($params as $p)
	{
		if(!isset($dati[$p]) || !$dati[$p]>'')
		{
			return false;
		}
	}

	return true;
}

function dateForDB($data)
{
	return implode('-', array_reverse(explode('/', $data)));
}

function dateForClient($data)
{
	return implode('/', array_reverse(explode('-', $data)));
}

function sendData($dati)
{
	print json_encode(array("success"=> true, "data"=>$dati));
	exit();
}


// funzione che preleva i dati dei docenti 
// della scuola
function dumpDocentiFromLDAP()
{
	global $db;
	$ad = ldap_connect(LDAP_server, LDAP_port);
	if(ldap_bind($ad,LDAP_user,LDAP_pass))
	{
	    //la ricerca deve essere fatta a partire dal gruppo Docenti
		$base_dn = "OU=DOCENTI,DC=davinci,DC=jesi,DC=local";
		//$base_dn = "OU=STUDENTI,DC=davinci,DC=jesi,DC=local";

		$risultati = ldap_search($ad,$base_dn,"(&(cn=*)(objectClass=person)(objectClass=user))");
		$righe = ldap_get_entries($ad,$risultati);
		
		for($i = 0; $i < $righe['count']; $i++)
		{
			$doc = $righe[$i];
			$docente = array();
			$docente['nome'] = $doc['givenname'][0];
			$docente['cognome'] = $doc['sn'][0];
			$docente['username'] = $doc['cn'][0];
			
			$sql = "SELECT id FROM klv_docenti WHERE username = ? ";
			$query = $db->prepare($sql);
			$query->execute(array($docente['username']));
			
			if($query->rowCount() == 0)
			{
				$s = " INSERT INTO klv_docenti (nome, cognome, username) VALUES (?,?,?) ";
				$params = array($docente['nome'], $docente['cognome'], $docente['username']);		
				
				try
				{
					$q = $db->prepare($s);
					if($docente['nome'] > '' && $docente['cognome'] > '' && $docente['username'] > '')
					{
						$q->execute($params);
						echo "Ho inserito: ". $docente['nome']." ". $docente['cognome'] .  "<br><br>";
					}

				}
				catch(PDOException $e)
				{
					print print_r($e, 1);
					return false;
				}
				
			} 	
		}
		
		return true;
	}
	return false;
}

function dumpClassiFromLDAP()
{
	//quando lanci questa funzione ricordati di aggiungere define e config

	global $db;

	$ad = ldap_connect(LDAP_server, LDAP_port);
	if(ldap_bind($ad,LDAP_user,LDAP_pass))
	{
	    //la ricerca deve essere fatta a partire dal gruppo Docenti
		//$base_dn = "OU=DOCENTI,DC=davinci,DC=jesi,DC=local";
		$base_dn = "OU=STUDENTI,DC=davinci,DC=jesi,DC=local";

		$risultati = ldap_search($ad,$base_dn,"(cn=Classe*)");
		$righe = ldap_get_entries($ad,$risultati);

		$classi = array();
		foreach ($righe as $c)
		{
			$classe = str_replace('Classe', '', $c['cn'][0]);

			if($classe > '')
			{
				error_log("Controllo: ".$classe);

				$sql = "SELECT id FROM klv_classi WHERE classe = ? ";
				$query = $db->prepare($sql);

				$query->execute(array($classe));

				if($query->rowCount() == 0)
				{
					$sql = "INSERT INTO klv_classi (classe) VALUES (?) ";
					$query = $db->prepare($sql);

					$query->execute(array($classe));
					error_log("Ho inserito: ". $classe."\n\n");
				}
			}
		}

		error_log("classi aggiornate correttamente");
		return true;
	}
}

 // dumpClassiFromLDAP();
// dumpDocentiFromLDAP();
