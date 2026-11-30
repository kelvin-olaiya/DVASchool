angular.module('Home', []).controller('HomeController', homeController);

function homeController($scope, $rootScope, $route, wsService)
{
	$scope.eventiProssimi = [];
	$scope.eventiOdierni = [];

	$scope.loadProssimiEventi = function()
	{
		wsService.get('eventi.php',
		{
			action: 'pe'
		},
		function(response)
		{
			$scope.eventiProssimi = response.data;
			console.log($scope.eventiProssimi)
		});
	}

	$scope.loadEventiOggi = function()
	{
		wsService.get('eventi.php',
		{
			action: 'eo'
		},
		function(response)
		{
			$scope.eventiOdierni = response.data;
			console.log($scope.eventiOdierni)
		});
	}

	$scope.loadEventiOggi();
	$scope.loadProssimiEventi();
}