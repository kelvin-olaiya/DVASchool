angular.module('AdminDashboard', []).controller('AdminDashboardController', adminDashboardController);

function adminDashboardController($scope, $rootScope, $route, wsService, $localStorage,$http, $location)
{
	$scope.goto = function(page)
	{
		switch(page)
		{
			case 1:
				$location.path('/admin/aule');
			break;

			case 3:
				$location.path('/admin/sostituzioni');
			break;
				
			case 5:
				$location.path('/nuovoevento');
			break;
		}
	}
}