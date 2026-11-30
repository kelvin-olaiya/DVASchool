<?php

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
}
