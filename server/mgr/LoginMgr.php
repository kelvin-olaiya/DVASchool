<?php

require_once "../config.php";
require_once "DocentiMgr.php";

$docentiMgr = new DocentiMgr();

class LoginMgr
{
	public function login($username, $password)
	{
		global $docentiMgr;
		global $jwt;
		
		
		if( strtolower($username) == 'admin' && password_verify($password, ADMIN_PASS))
		{
			$userdata = (object)array('nome'=>'super', 'cognome'=>'admin', 'username'=>'admin', 'type'=>USER_TYPE_ADMIN);
			$tk = $jwt->encode($userdata, TK_KEY, 'HS256');
			$data = array("token"=>$tk, "user"=>$userdata);
			return $data;
		}

        $ad = ldap_connect(LDAP_server, LDAP_port);
		if(ldap_bind($ad,LDAP_user,LDAP_pass))
		{
		    //la ricerca deve essere fatta a partire dal gruppo Docenti
			$base_dn = "OU=DOCENTI,DC=davinci,DC=jesi,DC=local";
			$base_dn = "OU=STUDENTI,DC=davinci,DC=jesi,DC=local";

			$risultati = ldap_search($ad,$base_dn,"(cn=$username)");
			$righe = ldap_get_entries($ad,$risultati);
			

			if($righe['count'] == 1)
			{	
				$user = $username."@davinci.jesi.local";


				if(ldap_bind($ad, $user, $password))
				{
					if( !$docentiMgr->docenteAlreadyCreated($username) )
					{
						$docentiMgr->createDocente($righe[0]['givenname'][0], $righe[0]['sn'][0], $username);
					}

					$userdata = $docentiMgr->getData($username);
					

					$tk = $jwt->encode($userdata, TK_KEY, 'HS256');
					$data = array("token"=>$tk, "user"=>$userdata);
					return $data;
				}

				return false;
			}
		}
	}

	public function updateLdapDocenti()
	{
		global $db;

		// pesco dall'LDAP tutti i docenti 
		// presenti nel "server della scuola"
		$docs = dumpDocentiFromLDAP();

		foreach ($docs as $doc)
		{
			error_log("Controllo: ".$doc['nome']." ".$doc['cognome']);
			// controllo se il docente e gia presente, per ora controllo 
			// l'username perche presumo sia univoco, poi sti cazzi...
			$sql = "SELECT id FROM klv_docenti WHERE username = ? ";
			$query = $db->prepare($sql);

			$query->execute(array($doc['username']));


			// se il docente non e presente nel DB lo aggiungo
			if($query->rowCount() ==  0 &&
				($doc['nome'] > '' && $doc['cognome'] > '' && $doc['username'] > ''))
			{
				$sql = "INSERT INTO klv_docenti (nome, cognome, username) VALUES (?, ?, ?) ";
				$query = $db->prepare($sql);

				$query->execute(array($doc['nome'], $doc['cognome'], $doc['username']));

				error_log("Ho inserito: ".$doc['nome']." ".$doc['cognome']."\n\n");
			}
		}

		return true;
	}
}