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
}