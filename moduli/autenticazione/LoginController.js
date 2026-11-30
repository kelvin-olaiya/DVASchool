angular.module('Login', []).controller('LoginController', loginController);

function loginController($scope, $rootScope, $route, wsService, $localStorage,$http, $location)
{
	$scope.user = {};
	$scope.badLogin = false;
	
	$scope.login = function()
	{
		$scope.badLogin = false;
		wsService.post("login.php",
		{
			action: "login",
			username: $scope.user.username,
			password: $scope.user.password
		},
		function(response)
		{
			$scope.badLogin = false;
            $localStorage.currentUser = { user: response.data.user, token: response.data.token };
 
            $http.defaults.headers.common.Authorization = 'Bearer ' + response.data.token;
            $rootScope.globals.currentUser =  $localStorage.currentUser.user;
            $rootScope.globals.logged = true;

            $location.path('/dashboard');
		},
		function(response)
		{
			$scope.badLogin = true;
		})
	}
}