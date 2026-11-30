angular.module('AdminAule', []).controller('AdminAuleController', adminAuleController);

function adminAuleController($scope, $rootScope, $route, wsService, $localStorage,$http, $location)
{
	$scope.aule = [];
	
	$scope.getAule = function()
	{
		wsService.get('eventi.php',
		{
			action: 'ga'
		},function(response)
		{
			$scope.aule = response.data;
			console.log($scope.aule);
		});
	}
	
	$scope.salva = function()
	{
		wsService.post('classi.php',
			{
				action: 'ua',
				classi: $scope.aule
			}, function(response){
				swal("Fatto",'', 'success');
				$scope.getAule();
			});
		
	}
	
	$scope.getAule();
	
}