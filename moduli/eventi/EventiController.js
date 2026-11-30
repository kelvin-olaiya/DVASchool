angular.module('Eventi', []).controller('EventiController', eventiController).
controller('NuovoEventoController', nuovoEvento).
controller('ProssimiEventiController', prossimiEventi).
controller('OdierniEventiController', odierniEventi).
controller('ReportEventiController', reportEventi);

function eventiController($scope, $rootScope, $route, wsService)
{
	
}

function nuovoEvento($scope, $rootScope, $route, wsService, $location, $localStorage)
{
	$scope.isAdmin = $localStorage.currentUser.user.type == 2 ? true : false;
	$scope.aule = [];
	$scope.selezionaAula = {};

	$scope.selezionaAula.step = 1;
	$scope.evento = {};
	
	$scope.docenti = [];
	
	wsService.get('docenti.php', {action: 'gd'}, function(response){
		$scope.docenti = response.data;
	});


	$scope.scegliAula = function()
	{
		$scope.selezionaAula.tipo = '';
		$scope.selezionaAula.edificio = '';
		$scope.selezionaAula.step = 1;
		$scope.evento.idAula = '';
		$scope.classeSelezionata = '';
		$scope.aule = [];
	}

	$scope.selezionaTipo = function(tipo)
	{
		$scope.selezionaAula.tipo = tipo;
		$scope.selezionaAula.step = 2;
		$scope.classeSelezionata = '';
		$scope.evento.idAula = '';
	}

	$scope.selezionaEdificio = function(edificio)
	{
		$scope.selezionaAula.edificio = edificio;
		$scope.selezionaAula.step = 3;

		$scope.classeSelezionata = '';
		$scope.evento.idAula = '';

		wsService.get('eventi.php',
		{
			action: 'ga',
			edificio: $scope.selezionaAula.edificio,
			tipo: $scope.selezionaAula.tipo,
			giorno: $scope.evento.giorno,
			dalle: $scope.evento.dalle,
			alle: $scope.evento.alle
		},function(response)
		{
			$scope.aule = response.data;
		});
	}

	$scope.confermaAula = function(id, aula)
	{
		$scope.evento.idAula = id;
		$scope.classeSelezionata = aula;

		console.log($scope.evento);
	}

	$scope.cancellaSelezioneAula = function()
	{
		$scope.classeSelezionata = '';
	}

	$scope.invia = function()
	{
		wsService.post('eventi.php',
		{
			action: 'ne',
			descrizione: $scope.evento.descrizione,
			giorno: $scope.evento.giorno,
			dalle: $scope.evento.dalle,
			alle: $scope.evento.alle,
			idAula: $scope.evento.idAula,
			note: $scope.evento.note,
			idDocente: $scope.evento.idDocente
		},function(response)
		{
			console.log("Evento creato");
			swal('Operazione riuscita', 'Evento creato correttamente', 'success');
			$location.path('/dashboard').replace();
		},function(response)
		{
			swal('Errore', response.data, 'error');
		});
		console.log($scope.evento);
	}
	
}

function prossimiEventi($scope, $rootScope, $route, wsService, $location)
{
	$scope.eventi = [];
	$scope.loadEventi = function()
	{
		wsService.get('eventi.php',
		{
			action: 'ped'
		},
		function(response)
		{
			$scope.eventi = response.data;
		});
	}
	

	$scope.eliminaEvento = function(id)
	{
		wsService.post('eventi.php',
		{
			action: 'ee',
			idEvento: id
		},
		function(response)
		{
			swal("Completato", 'eliminato correttamente', 'success');
			$scope.loadEventi();
		});
	}

	$scope.selezione = {};
	$scope.apriNote = function(index)
	{
		$scope.selezione.descrizione = $scope.eventi[index].descrizione;
		$scope.selezione.note = $scope.eventi[index].note;
	}

	$scope.loadEventi();
}

function odierniEventi($scope, $rootScope, $route, wsService, $location)
{
	
	$scope.eventi = [];
	$scope.loadEventi = function()
	{
		wsService.get('eventi.php',
		{
			action: 'eod'
		},
		function(response)
		{
			$scope.eventi = response.data;
		});
	}
	

	$scope.eliminaEvento = function(id)
	{
		wsService.post('eventi.php',
		{
			action: 'ee',
			idEvento: id
		},
		function(response)
		{
			swal("Completato", 'eliminato correttamente', 'success');
			$scope.loadEventi();
		});
	}

	$scope.selezione = {};
	$scope.apriNote = function(index)
	{
		$scope.selezione.descrizione = $scope.eventi[index].descrizione;
		$scope.selezione.note = $scope.eventi[index].note;
	}

	$scope.loadEventi();
}

function reportEventi($scope, $rootScope, $route, wsService, $location)
{
	$scope.mesi = [0,'Gennaio', 'Febbraio', 'Marzo', 'Aprile', 'Maggio', 'Giugno',
					'Luglio', 'Agosto', 'Settembre', 'Ottobre', 'Novembre', 'Dicembre'];

	$scope.report = [];

	wsService.get('eventi.php',
	{
		action: 'red'
	},
	function(response)
	{
		console.log(response);
		$scope.report = response.data;
	});

	$scope.selezione = {};
	$scope.apriNote = function(mese, index)
	{
		$scope.selezione.descrizione = $scope.report[mese][index].descrizione;
		$scope.selezione.note = $scope.report[mese][index].note;
	}
}