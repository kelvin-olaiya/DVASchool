<?php
	require_once "../config.php";

class EventiMgr
{
	public function getAule($edificio, $tipo, $giorno='', $inizio='', $fine='')
	{
		global $db;
		$sql = "SELECT * FROM klv_aule ";

		$params = array();
		$filters = array();

		if($edificio > 0)
		{
			$filters[] = " edificio = ? ";
			$params[] = $edificio;
		}

		if($tipo > '')
		{
			$filters[] = $tipo == 'aula' ? " tipo = ? " : " tipo != ? ";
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
				$sql = "SELECT idAula, dalle, alle FROM klv_attivita WHERE giorno = ? ";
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
		
		$sql = "INSERT INTO klv_attivita (giorno, dalle, alle, descrizione, idDocente, idAula, note) VALUES (?,?,?,?,?,?,?)";
		$params = array( dateForDB($giorno),$dalle, $alle, $descrizione, $idDocente, $idAula, $note);

		$query = $db->prepare($sql);
		$query->execute($params);

		return true;
	}

	public function prossimiEventi($idDocente = 0)
	{
		global $db;

		$sql = "SELECT klv_attivita.id, klv_aule.cod_aula as aula, CONCAT(klv_docenti.cognome, ' ', klv_docenti.nome) as docente, klv_attivita.giorno, 
				klv_attivita.dalle, klv_attivita.alle, klv_attivita.note, klv_attivita.descrizione
				FROM klv_attivita
				JOIN klv_aule ON klv_aule.id = klv_attivita.idAula
				JOIN klv_docenti ON klv_attivita.idDocente = klv_docenti.id
				WHERE klv_attivita.giorno > CURDATE() ";
		$params = array();

		if($idDocente > 0)
		{
			$sql .= " AND klv_attivita.idDocente = ? ";
			$params[] = $idDocente;
		}

		$sql .= " ORDER BY klv_attivita.giorno ASC ";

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

		$sql = "SELECT klv_attivita.id, klv_aule.cod_aula as aula, CONCAT(klv_docenti.cognome, ' ', klv_docenti.nome) as docente, klv_attivita.giorno, 
				klv_attivita.dalle, klv_attivita.alle, klv_attivita.note, klv_attivita.descrizione
				FROM klv_attivita
				JOIN klv_aule ON klv_aule.id = klv_attivita.idAula
				JOIN klv_docenti ON klv_attivita.idDocente = klv_docenti.id
				WHERE klv_attivita.giorno = CURDATE() ";
		$params = array();

		if($idDocente > 0)
		{
			$sql .= " AND klv_attivita.idDocente = ? ";
			$params[] = $idDocente;
		}

		$sql .= " ORDER BY klv_attivita.giorno ASC ";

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
		$sql = "DELETE FROM klv_attivita WHERE id = ?";
		$query = $db->prepare($sql);
		$query->execute(array($idEvento));

		return $query->rowCount();
	}

	public function report($idDocente=0)
	{
		global $db;
		$sql = "SELECT klv_attivita.id, klv_aule.cod_aula as aula, CONCAT(klv_docenti.cognome, ' ', klv_docenti.nome) as docente, klv_attivita.giorno, 
				klv_attivita.dalle, klv_attivita.alle, klv_attivita.note, klv_attivita.descrizione
				FROM klv_attivita
				JOIN klv_aule ON klv_aule.id = klv_attivita.idAula
				JOIN klv_docenti ON klv_attivita.idDocente = klv_docenti.id ";
		
		$params = array();
		$filters = array();

		if($idDocente > 0)
		{
			$filters[] = " klv_attivita.idDocente = ? ";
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
		$sql .= " ORDER BY klv_attivita.giorno ASC ";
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