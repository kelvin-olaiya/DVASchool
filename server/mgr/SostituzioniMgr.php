<?php
	require_once "../config.php";

class SostituzioniMgr
{
	public function registraSostituzioni($giorno, $dati)
	{
		global $db;
		
		$db->beginTransaction();
		
		$sql = "DELETE FROM klv_sostituzioni WHERE giorno = ? ";
		$query = $db->prepare($sql);
		$query->execute(array($giorno));
		
		foreach($dati as $s)
		{
			$idDocAssente = $s['idDocAssente'];
			foreach($s['righe'] as $r)
			{
				$sql = "";
				$params = array();
				
				if($r['idDocSostituto'] > -1)
				{
					$sql = "INSERT INTO klv_sostituzioni (idDocAssente,idDocSupplente,giorno,ora,idClasse,P,D,R) VALUES (?,?,?,?,?,?,?,?) ";
					$params = array($idDocAssente,$r['idDocSostituto'],$giorno,$r['ora'],$r['idClasse'],$r['tipologia']['P'],$r['tipologia']['D'],$r['tipologia']['R']);
				}
				else
				{
					$sql = "INSERT INTO klv_sostituzioni (idDocAssente,idDocSupplente,giorno,ora,idClasse,P,D,R, note) VALUES (?,?,?,?,?,?,?,?,?) ";
					$params = array($idDocAssente,$r['idDocSostituto'],$giorno,$r['ora'],$r['idClasse'],$r['tipologia']['P'],$r['tipologia']['D'],$r['tipologia']['R'], $r['note']);
				}
				
				
				$query = $db->prepare($sql);
				try
				{
					$query->execute($params);
				}
				catch(PDOException $e)
				{
					$db->rollback();
					return false;
				}
			}
		}
		$db->commit();
		return true;		
	}
	
	public function eliminaSostituzioni($giorno, $dati)
	{
		global $db;
		
		$db->beginTransaction();

		$sql = "DELETE FROM klv_sostituzioni WHERE giorno = ? ";
		$query = $db->prepare($sql);
		try
		{
			$query->execute(array($giorno));
		}
		catch(PDOException $e)
		{
			$db->rollback();
			return false;
		}
		
		$db->commit();
		return true;		
	}
	
	public function getSostituzioni($giorno)
	{
		global $db;
		
		$sql = "SELECT s.*, CONCAT(da.nome,' ',da.cognome) as docAssente, CONCAT(ds.nome,' ',ds.cognome) as docSupplente, c.classe, s.note
				FROM klv_sostituzioni as s
				JOIN klv_docenti as da ON da.id = s.idDocAssente
				JOIN klv_docenti as ds ON ds.id = s.idDocSupplente
				JOIN klv_classi as c ON c.id = s.idClasse
				WHERE s.giorno = ? 
				ORDER BY s.ora";
				
		$params = array($giorno);
		
		$query = $db->prepare($sql);
		try
		{
			$query->execute($params);
		}
		catch(PDOException $e)
		{
			print print_r($e,1);
			return false;
		}
		
		$dati = array();
		while($r = $query->fetchObject())
		{
			if(!isset($dati[$r->idDocAssente]))
			{
				$dati[$r->idDocAssente] = array();
			}
			
			$dati[$r->idDocAssente][] = $r; 
		}
		
		$items = array();
		foreach($dati as $k=>$v)
		{
			$sostituzione = array("idDocAssente"=>"$k", "righe"=>array());
			foreach($v as $r)
			{
				$riga = array("idDocSostituto"=>$r->idDocSupplente,"ora"=>"$r->ora",
					"idClasse"=>$r->idClasse,'note'=>$r->note,"tipologia"=>array("P"=>intval($r->P),"D"=>intval($r->D), "R"=>intval($r->R)) );
				$sostituzione['righe'][] = $riga;
			}
			
			$items[] = $sostituzione;
		}
		
		return $items;
		
	}
	
	public function getSostituzioniForPDF($giorno)
	{
		global $db;
		
		$sql = "SELECT s.*, da.cognome,da.nome, CONCAT(da.nome,' ',da.cognome) as assente, CONCAT(ds.nome,' ',ds.cognome) as supplente, c.classe
				FROM klv_sostituzioni as s
				JOIN klv_docenti as da ON da.id = s.idDocAssente
				JOIN klv_docenti as ds ON ds.id = s.idDocSupplente
				JOIN klv_classi as c ON c.id = s.idClasse
				WHERE s.giorno = ? 
				ORDER BY da.cognome ASC, s.ora ASC, s.idClasse";
				
		$params = array($giorno);
		
		$query = $db->prepare($sql);
		try
		{
			$query->execute($params);
		}
		catch(PDOException $e)
		{
			print print_r($e,1);
			return false;
		}
		
		$dati = array();
		while($r = $query->fetchObject())
		{	
			if(!isset($dati[$r->idDocAssente]))
			{
				$dati[$r->idDocAssente] = array("assente"=>$r->assente, "righe"=>array());
			}
			$dati[$r->idDocAssente]['righe'][] = $r; 
		}
		
		return $dati;
	}

	
}