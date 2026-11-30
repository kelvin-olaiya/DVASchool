var app = angular.module('DaVinciAfterSchool', ['ngRoute','ngStorage','Dashboard', 'Home', 'Login', 'Eventi'])

.config(function($routeProvider, $locationProvider)
{
	$routeProvider
	.when('/login',
	{
		templateUrl: 'moduli/autenticazione/views/login.html',
		controller: 'LoginController'
	})
	.when('/dashboard',
	{
		templateUrl: 'moduli/dashboard/views/dashboard.html',
		controller: 'DashboardController'
	})
	.when('/nuovoevento',
	{
		templateUrl: 'moduli/eventi/views/nuovo.html',
		controller: 'NuovoEventoController'
	})
	.when('/prossimi',
	{
		templateUrl: 'moduli/eventi/views/prossimi.html',
		controller: 'ProssimiEventiController'
	})
	.when('/odierni',
	{
		templateUrl: 'moduli/eventi/views/odierni.html',
		controller: 'OdierniEventiController'
	})
	.when('/report',
	{
		templateUrl: 'moduli/eventi/views/report.html',
		controller: 'ReportEventiController'
	})
	.when('/',
	{
		templateUrl: 'moduli/dashboard/views/home.html',
		controller: 'HomeController'
	})
	.otherwise('/');

	

	$locationProvider.hashPrefix('');
}).value('baseUrl', config.baseUrl)

.run(function($localStorage, $http, $rootScope, $location)
{
	$rootScope.globals = {};
	$rootScope.globals.currentUser = {};
	$rootScope.globals.logged = false;
	if ($localStorage.currentUser)
	{
        $http.defaults.headers.common.Authorization = 'Bearer ' + $localStorage.currentUser.token;
        $rootScope.globals.currentUser =  $localStorage.currentUser.user;
        $rootScope.globals.logged = true;
    }

    $rootScope.$on('$locationChangeStart', function (event, next, current)
    {
        var publicPages = ['/login','/',''];
        
        var restrictedPage = publicPages.indexOf($location.path()) === -1;
        if($location.path() == '/login' && $localStorage.currentUser)
        {
        	$location.path('/dashboard');
        }

        if (restrictedPage && !$localStorage.currentUser)
        {
            $location.path('/login');
        }
    });
})
.controller('NavbarController', navbarController);

function navbarController($scope, $rootScope, $localStorage, $http)
{
	$scope.$watch(
	function()
	{
  		return $localStorage.currentUser;
	}, function(newV, oldV)
	{
  		$scope.showLoginButton = !newV;
	});

	$scope.logout = function()
	{
		delete $localStorage.currentUser;
        $http.defaults.headers.common.Authorization = '';

        $rootScope.globals = {};
        //$scope.showLoginButton = !$localStorage.currentUser;
	}
}