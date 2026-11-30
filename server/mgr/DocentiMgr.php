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
		$row->type = $row->level == 3 ? USER_TYPE_ADMIN : USER_TYPE_DOC; 
		return $row;
		
	}

	public function getDocenti()
	{
		global $db;

		$sql = "SELECT id,  CONCAT(nome, ' ', cognome) as descrizione, nome, cognome, username FROM klv_docenti where id != -1 ORDER BY cognome";

		$query = $db->prepare($sql);
		$query->execute();

		$docenti = array();
		while($row = $query->fetchObject())
		{
			$docenti[] = $row;
		}

		return $docenti;
	}
}