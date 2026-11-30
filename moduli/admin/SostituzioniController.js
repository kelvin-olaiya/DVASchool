angular.module('AdminSostituzioni', []).controller('AdminSostituzioniController', adminSostituzioniController);

function adminSostituzioniController($scope, $rootScope, $route, wsService, $localStorage,$http, $location, $interval)
{
	$scope.timer = '';
	
	
	
	$scope.docenti = [];
	$scope.descrizioniDocenti = [];

	$scope.classi = [];
	$scope.descrizioniClassi = [];

	$scope.sostituzioni = [];
	$scope.sostituzioniSalvate = [];
	
	$scope.editing = false;
	
	$scope.giorni = ["Sabato", "Domenica", "Lunedi", "Martedi", "Mercoledi", "Giovedi", "Venerdi"];
	
	// giorni AKA sagra della porchetta...
	$scope.oggi = new Date();
	
	$scope.datePick = $scope.oggi.toISOString().substr(0,10).split('-').reverse().join('/');
	
	var anno = $scope.oggi.getFullYear();
	var mese = $scope.oggi.getMonth();
	var giorno = $scope.oggi.getDate();
	
	$scope.dateSpan = 0; // parto da 1 non so perche
	
	if($location.path() == '/displaySostituzioniDomani')
	{
		$scope.oggi = new Date(anno, mese, giorno + 2);
		$scope.dateSpan = 1;
	}
	
	$scope.dateCurrent = new Date(anno, mese, giorno + ($scope.dateSpan + 1) );
	$scope.dateNext = new Date(anno, mese, giorno + ($scope.dateSpan + 2));
	$scope.datePrev = new Date(anno, mese, giorno + ($scope.dateSpan));
	//-----------------------------
	
	$scope.goToNextDay = function()
	{
		$scope.clearSostituzioni();
		$scope.dateSpan += 1;
		var anno = $scope.oggi.getFullYear();
		var mese = $scope.oggi.getMonth();
		var giorno = $scope.oggi.getDate();
		
		$scope.dateCurrent = new Date(anno, mese, giorno + $scope.dateSpan + 1);
		$scope.dateNext = new Date(anno, mese, giorno + ($scope.dateSpan + 2));
		$scope.datePrev = new Date(anno, mese, giorno + ($scope.dateSpan));
		
		$scope.caricaSostituzioni();
	}
	
	$scope.goToPrevDay = function()
	{
		$scope.clearSostituzioni();
		$scope.dateSpan -= 1;
		var anno = $scope.oggi.getFullYear();
		var mese = $scope.oggi.getMonth();
		var giorno = $scope.oggi.getDate();
		
		$scope.dateCurrent = new Date(anno, mese, giorno + $scope.dateSpan + 1);
		$scope.dateNext = new Date(anno, mese, giorno + ($scope.dateSpan + 2));
		$scope.datePrev = new Date(anno, mese, giorno + ($scope.dateSpan));
		
		$scope.caricaSostituzioni();
	}
	
	$scope.dateReset = function()
	{
		$scope.clearSostituzioni();
		$scope.dateSpan = 0;
		var anno = $scope.oggi.getFullYear();
		var mese = $scope.oggi.getMonth();
		var giorno = $scope.oggi.getDate();
		
		$scope.dateCurrent = new Date(anno, mese, giorno + $scope.dateSpan + 1);
		$scope.dateNext = new Date(anno, mese, giorno + ($scope.dateSpan + 2));
		$scope.datePrev = new Date(anno, mese, giorno + ($scope.dateSpan));
		
		$scope.caricaSostituzioni();
	}
	
	// $('#dateChange').on('dp.change', function(e) {
	// 	if(e.oldDate != null)
	// 	{
	// 		var ap = new Date(e.date._d);
			
	// 		var anno = ap.getFullYear();
	// 		var mese = ap.getMonth();
	// 		var giorno = ap.getDate();
			
			
	// 		function datediff(first, second) {
	// 		    // Take the difference between the dates and divide by milliseconds per day.
	// 		    // Round to nearest whole number to deal with DST.
	// 		    return Math.round((second-first)/(1000*60*60*24));
	// 		}
			
	// 		$scope.dateSpan = datediff($scope.oggi.getTime(), ap.getTime());
	// 		console.log($scope.dateSpan);
			
	// 		$scope.dateCurrent = new Date(anno, mese, giorno + $scope.dateSpan);
	// 		$scope.dateNext = new Date(anno, mese, giorno + ($scope.dateSpan + 2));
	// 		$scope.datePrev = new Date(anno, mese, giorno + ($scope.dateSpan));
			
	// 		$scope.caricaSostituzioni();
	// 	}
	// });
	
	$scope.canAdd = function()
	{
		if($scope.dateCurrent.toISOString().substr(0,10) >= $scope.oggi.toISOString().substr(0,10))
		{
			return true;
		}
		
		return false;
	}
	
	$scope.alreadyAdded = function()
	{
		return $scope.sostituzioniSalvate.length;
	}
	
	$scope.editSostituzioni = function()
	{
		$scope.sostituzioni = angular.copy($scope.sostituzioniSalvate);
		setTimeout(function()
			{
				$('.sel-ora').trigger('change')
				$('.sel-docSupplente').trigger('change')
		}, 500);
		$scope.editing = true;
		
		
		console.log($scope.sostituzioni);
	}
	
	// ---------------------------------
	
	$scope.getDocenti = function(response)
	{
		wsService.get('docenti.php', {action: 'gd'}, function(response){
			$scope.docenti = response.data;
			
		}, function(response) {

		});
	}
	
	$scope.docenteById = function(id)
	{
		for(var i = 0; i < $scope.docenti.length; i++)
		{
			if($scope.docenti[i].id == id)
			{
				return $scope.docenti[i];
			}
		}
		
		return false;
	}

	$scope.getClassi = function(response)
	{
		wsService.get('classi.php', {action: 'gc'}, function(response){
			$scope.classi = response.data;
			
		}, function(response) {

		});
	}
	
	$scope.classeById = function(id)
	{
		for(var i = 0; i < $scope.classi.length; i++)
		{
			if($scope.classi[i].id == id)
			{
				return $scope.classi[i];
			}
		}
		
		return false;
	}

	$scope.post = function()
	{
		// To something
	}


	$scope.addSostituzione = function()
	{
		var sostituzione = {};
		sostituzione.idDocAssente = '';
		var riga = {
			'idDocSostituto': '',
			'ora': '',
			'idClasse': '',
			'tipologia': {
				'P': 0,
				'R': 0,
				'D': 0
			}
		};
		sostituzione.righe = [riga];

		$scope.sostituzioni.push(sostituzione);
	}

	$scope.addRigaSostituzione = function(rowIndex)
	{
		var riga = {
			'idDocSostituto': '',
			'ora': '',
			'idClasse': '',
			'tipologia': {
				'P': 0,
				'R': 0,
				'D': 0
			}
		};

		$scope.sostituzioni[rowIndex].righe.push(riga);
	}
	
	$scope.eliminaRigaSostituzione = function(index, parent)
	{
		if($scope.sostituzioni[parent].righe.length > 1)
		{
			$scope.sostituzioni[parent].righe.splice(index, 1);
		}
		else
		{
			$scope.sostituzioni.splice(parent, 1);
		}
	}
	
	$scope.removeSostituzione = function(index)
	{
		$scope.sostituzioni.splice(index,1);
	}
	
	$scope.caricaSostituzioni = function()
	{
		wsService.get('sostituzioni.php', {action: 'gs', giorno: $scope.dateCurrent.toISOString().substr(0,10)}, function(response){
			$scope.sostituzioniSalvate = response.data;
		});
	}
	
	$scope.clearSostituzioni = function()
	{
		$scope.sostituzioni = [];
		$scope.editing = false;
	}
	
	$scope.deleteSostituzioni = function()
	{
		wsService.post('sostituzioni.php', {action: 'ds', giorno: $scope.dateCurrent.toISOString().substr(0, 10)},
			function(response){
				$scope.caricaSostituzioni();
				$scope.clearSostituzioni();
				swal('Fatto','','success');
			});
	}
	
	$scope.salvaSostituzioni = function()
	{
		wsService.post('sostituzioni.php', {action: 'rs', sostituzioni: $scope.sostituzioni, giorno: $scope.dateCurrent.toISOString().substr(0,10)}, function(response){
			console.log(response);
			$scope.caricaSostituzioni();
			$scope.clearSostituzioni();
		}, function(response){
			swal('Ops...', 'Si e verificato un errore, perfavore controlla i dati inseriti', 'error');
		});
	}
	
	if($location.path() =='/displaySostituzioni' || $location.path() =='/displaySostituzioniDomani')
	{
		$scope.timer = $interval($scope.caricaSostituzioni , 10000 /*300000*/);
		$scope.$on('$destroy', function() {
          $interval.cancel($scope.timer);
        });
	}
	
	$scope.buildPDF = function()
	{
		var anno = parseInt($scope.dateCurrent.getFullYear());
		var mese = parseInt($scope.dateCurrent.getMonth()) + 1;
		var annoScolastico = "A.s. ";
		
		
		var fColor = '#ededed';
		
		if(mese >= 1 &&  mese < 9 )
		{
			annoScolastico += (anno-1) + "/" + (anno);
		}
		else
		{
			annoScolastico += (anno) + "/" + (anno+1);
		}
		
		
		wsService.get('sostituzioni.php', {action: 'gspdf', giorno: $scope.dateCurrent.toISOString().substr(0,10)}, function(response){
			var sostituzioni = response.data;
			var body = [
			  [ {text: 'Docente assente', bold: true, fillColor: fColor}, 
				  {text: 'Ora', alignment: 'center', bold: true, fillColor: fColor}, 
				  {text: 'Classe', alignment: 'center', bold: true, fillColor: fColor}, 
				  {text: 'Docente supplente', bold:true, fillColor: fColor}, 
				  {text: 'P', alignment: 'center', bold: true, fillColor: fColor}, 
				  {text: 'D', alignment: 'center', bold: true, fillColor: fColor}, 
				  {text: 'R', alignment: 'center', bold: true, fillColor: fColor} ]
	        ];
			
			var chiavi = Object.keys(sostituzioni);
			
			for(var i = 0; i < chiavi.length; i++)
			{
				for(var j = 0; j < sostituzioni[chiavi[i]].righe.length; j++)
				{
					var s = [];
					
					if(j == 0)
					{
						s.push({text: sostituzioni[chiavi[i]].righe[j].assente, rowSpan: sostituzioni[chiavi[i]].righe.length});
					}
					else
					{
						s.push({});
					}
					
					s.push({text: sostituzioni[chiavi[i]].righe[j].ora, alignment: 'center'})
					s.push({text: sostituzioni[chiavi[i]].righe[j].classe, alignment: 'center'})
					
					console.log(sostituzioni[chiavi[i]].righe[j]);
					if(sostituzioni[chiavi[i]].righe[j].idDocSupplente == '-1')
					{
						s.push(sostituzioni[chiavi[i]].righe[j].note)
					}
					else
					{
						s.push(sostituzioni[chiavi[i]].righe[j].supplente)
					}
					
					s.push({text: sostituzioni[chiavi[i]].righe[j].P == '1' ? 'X' : '', alignment: 'center', margin: [0,5,0,0]})
					s.push({text: sostituzioni[chiavi[i]].righe[j].D == '1' ? 'X' : '', alignment: 'center', margin: [0,5,0,0]})
					s.push({text: sostituzioni[chiavi[i]].righe[j].R == '1' ? 'X' : '', alignment: 'center', margin: [0,5,0,0]})
					
					body.push(s);
				}		
			}
			
			var docDefinition = {
			  content: [
				  {text: "Liceo Scientifico \"L. Da Vinci\", Jesi (AN) ", fontSize: 20, alignment: 'center', margin:[0,5,0,6]},
				  {text: annoScolastico, fontSize: 16, alignment: 'center', margin: [0,0,0,15]},
				  {text: ["Per eventuali comunicazioni contattare i collaboratori del D.S\n",{text:"Daniela Papalini: 2453436456456 - Marco Giuliani: 46364563534", bold:true}], margin:[5,0,0,20], fontSize: 14},
				  {text: ["Sostituzioni del giorno ", {text: $scope.giorni[$scope.dateCurrent.getDay()] + " " +$scope.dateCurrent.toISOString().substr(0, 10).split('-').reverse().join('/'), bold: true}], fontSize: 16, margin: [0,0,0,7]},
			    {
			      table: {
					headerRows: 1,
					heights: function(row)
					{
						if(row == 0)
						{
							return 25;
						}	
						return 30;
					},
			        widths: [ '23.53%', '11.76%', '14.7%', '23.53%', '8.82%','8.82%','8.82%' ],
			
			        body: body
			      }
			    }
			  ]
			};
			
			pdfMake.createPdf(docDefinition).download("Sostituzioni_"+$scope.dateCurrent.toISOString().substr(0, 10));
		})
	}
	
	$scope.caricaSostituzioni();

	$scope.getDocenti();
	$scope.getClassi();
}