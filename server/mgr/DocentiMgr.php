<?php
	require_once "../config.php";

class DocentiMgr
{
	public function createDocente($nome, $cognome, $username)
	{
		global $db;
		$sql = "INSERT INTO klv_docenti (nome, cognome, username) VALUES (?,?,?)";
		$query = $db->prepare($sql);
		$params = array(ucwords(strtolower($nome)),ucwords(strtolower($cognome)), $username);
		
		try
		{
			$query->execute($params);
		}
		catch(PDOException $e)
		{
			return false;
		}
	}

	public function docenteAlreadyCreated($username)
	{
		global $db;

		$sql = "SELECT id FROM klv_docenti WHERE username = ?";
		$query = $db->prepare($sql);
		$query->execute(array($username));

		return $query->rowCount();
	}

	public function getData($username)
	{
		global $db;
		$sql = "SELECT * FROM klv_docenti WHERE username = ?";
		$query = $db->prepare($sql);
		$query->execute(array($username));

		$row = $query->fetchObject();
		$row->type = USER_TYPE_DOC; 
		return $row;
		
	}
}