<?php
	require_once "../config.php";

class EventiMgr
{
	public function getAule($edificio, $tipo, $giorno='', $inizio='', $fine='')
	{
		global $db;
		$sql = "SELECT * FROM aule ";

		$params = array();
		$filters = array();

		if($edificio > 0)
		{
			$filters[] = " edificio = ? ";
			$params[] = $edificio;
		}

		if($tipo > 0)
		{
			$filters[] = " tipo = ? ";
			$params[] = $tipo;
		}

		if(count($params) > 0)
		{
			$sql .= " WHERE ";

			for($i = 0; $i < count($params); $i++)
			{
				if($i > 0)
				{
					$sql .= " AND ";
				}

				$sql .= $filters[$i];
			}
			
			$sql .= " AND id > 0";
		}
		$query = $db->prepare($sql);
		$query->execute($params);

		$dati = array();

		while($row = $query->fetchObject())
		{
			$free = true;

			if($giorno > '' && $inizio > '' && $fine > '')
			{
				$sql = "SELECT idAula, dalle, alle FROM attivita WHERE giorno = ? ";
				$query2 = $db->prepare($sql);
				$query2->execute(array(dateForDB($giorno)));

				while($r = $query2->fetchObject())
				{
					//echo $r->idAula;
					if($r->idAula == $row->id 
						&& (strtotime($r->dalle) <= strtotime($inizio) && strtotime($r->alle) >= strtotime($inizio)
						|| strtotime($r->dalle) > strtotime($inizio) && strtotime($r->dalle) < strtotime($fine)) )
					{
						$free = false;
						break;
					}
				}
			}
			
			if($free)
			{
				$dati[] = $row;
			}
		}

		return $dati;
	}

	public function createEvento($giorno, $idAula=0, $dalle, $alle, $descrizione, $idDocente, $note)
	{
		global $db;

		if(!$idAula > '')
		{
			$idAula = 0;
		}
		
		$sql = "INSERT INTO attivita (giorno, dalle, alle, descrizione, idDocente, idAula, note) VALUES (?,?,?,?,?,?,?)";
		$params = array( dateForDB($giorno),$dalle, $alle, $descrizione, $idDocente, $idAula, $note);

		$query = $db->prepare($sql);
		$query->execute($params);

		return true;
	}

	public function prossimiEventi($idDocente = 0)
	{
		global $db;

		$sql = "SELECT attivita.id, aule.aula, CONCAT(docenti.cognome, ' ', docenti.nome) as docente, attivita.giorno, 
				attivita.dalle, attivita.alle, attivita.note, attivita.descrizione
				FROM attivita
				JOIN aule ON aule.id = attivita.idAula
				JOIN docenti ON attivita.idDocente = docenti.id
				WHERE attivita.giorno > CURDATE() ";
		$params = array();

		if($idDocente > 0)
		{
			$sql .= " AND attivita.idDocente = ? ";
			$params[] = $idDocente;
		}

		$sql .= " ORDER BY attivita.giorno ASC ";

		$query = $db->prepare($sql);
		$query->execute($params);

		$dati = array();
		while($row = $query->fetchObject())
		{
			$row->giorno = dateForClient($row->giorno);
			$dati[] = $row;
		}

		return $dati;
	}

	public function odierniEventi($idDocente = 0)
	{
		global $db;

		$sql = "SELECT attivita.id, aule.aula, CONCAT(docenti.cognome, ' ', docenti.nome) as docente, attivita.giorno, 
				attivita.dalle, attivita.alle, attivita.note, attivita.descrizione, aule.cod_aula
				FROM attivita
				JOIN aule ON aule.id = attivita.idAula
				JOIN docenti ON attivita.idDocente = docenti.id
				WHERE attivita.giorno = CURDATE() ";
		$params = array();

		if($idDocente > 0)
		{
			$sql .= " AND attivita.idDocente = ? ";
			$params[] = $idDocente;
		}

		$sql .= " ORDER BY attivita.giorno ASC ";

		$query = $db->prepare($sql);
		$query->execute($params);

		$dati = array();
		while($row = $query->fetchObject())
		{
			$row->giorno = dateForClient($row->giorno);
			$dati[] = $row;
		}

		return $dati;
	}

	public function eliminaEvento($idEvento)
	{
		global $db;
		$sql = "DELETE FROM attivita WHERE id = ?";
		$query = $db->prepare($sql);
		$query->execute(array($idEvento));

		return $query->rowCount();
	}

	public function report($idDocente=0)
	{
		global $db;
		$sql = "SELECT attivita.id, aule.aula, CONCAT(docenti.cognome, ' ', docenti.nome) as docente, attivita.giorno, 
				attivita.dalle, attivita.alle, attivita.note, attivita.descrizione
				FROM attivita
				JOIN aule ON aule.id = attivita.idAula
				JOIN docenti ON attivita.idDocente = docenti.id ";
		
		$params = array();
		$filters = array();

		if($idDocente > 0)
		{
			$filters[] = " attivita.idDocente = ? ";
			$params[] = $idDocente;
		}

		if(count($params) > 0)
		{
			$sql .= " WHERE ";

			for($i = 0; $i < count($params); $i++)
			{
				if($i > 0)
				{
					$sql .= " AND ";
				}

				$sql .= $filters[$i];
			}
		}
		$sql .= " ORDER BY attivita.giorno ASC ";
		$query = $db->prepare($sql);
		$query->execute($params);

		$dati = array();
		while($row = $query->fetchObject())
		{
			$mese = date('n', strtotime($row->giorno));
			
			if(!isset($dati[$mese]))
			{
				$dati[$mese] = array();
			}

			$row->giorno = dateForClient($row->giorno);
			$dati[$mese][] = $row;
		}

		return $dati;

	}

}