var app = angular.module('DaVinciAfterSchool', ['ngRoute','ngStorage','Dashboard', 'Home', 'Login', 'Eventi', 'AdminDashboard', 'AdminAule', 'AdminSostituzioni'])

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
	.when('/admin',
	{
		templateUrl: 'moduli/admin/views/dashboard.html',
		controller: 'AdminDashboardController'
	})
	.when('/admin/aule',
	{
		templateUrl: 'moduli/admin/views/aule.html',
		controller: 'AdminAuleController'
	})
	.when('/admin/sostituzioni',
	{
		templateUrl: 'moduli/admin/views/sostituzioni/sostituzioni.html',
		controller: 'AdminSostituzioniController'
	})
	.when('/displaySostituzioni',
	{
		templateUrl: 'moduli/admin/views/sostituzioni/display.sostituzioni.html',
		controller: 'AdminSostituzioniController'
	})
	.when('/displaySostituzioniDomani',
	{
		templateUrl: 'moduli/admin/views/sostituzioni/display.sostituzioni.html',
		controller: 'AdminSostituzioniController'
	})
	.when('/',
	{
		templateUrl: 'moduli/home/views/home.html',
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
        var publicPages = ['/login','/','','/displaySostituzioni', '/displaySostituzioniDomani'];
		var adminPages = ['/admin', '/admin/classi', '/admin/sostituzioni', '/nuovoevento'];
		var docPages = ['/login','/dashboard','/nuovoevento','/prossimi','/odierni','/report'];
        
        var restrictedPage = publicPages.indexOf($location.path()) === -1;
		var adminPage = adminPages.indexOf($location.path()) > 0;
		var docPage = docPages.indexOf($location.path()) > 0;
		
		/*console.log(restrictedPage);
		console.log(adminPage);
		console.log(docPage);
		
		console.log($localStorage.currentUser);*/
		
        if($location.path() == '/login' && $localStorage.currentUser)
        {
        	$location.path('/dashboard');
        }

        if (restrictedPage && !$localStorage.currentUser)
        {	
            $location.path('/login');
        }
		
		if(adminPage && $localStorage.currentUser.user.type != '2')
		{
			$location.path('/');
		}
			
		if(docPage && !adminPage && $localStorage.currentUser.user.type == '2')
		{
			$location.path('/admin');
		}
		
		
    });
})
.controller('NavbarController', navbarController);

function navbarController($scope, $rootScope, $localStorage, $http, $location)
{
	$scope.showNavBar = true;
	$scope.$watch(function(){return $location.path()}, function(newValue, oldValue)
	{
		if(newValue == '/displaySostituzioni' || newValue == '/displaySostituzioniDomani')
		{
			$scope.showNavBar = false;
		}
		else
		{
			$scope.showNavBar = true;
		}
	})
	
	
	$scope.$watch(
	function()
	{
  		return $localStorage.currentUser;
	}, function(newV, oldV)
	{
  		$scope.showLoginButton = !newV;

  		if(typeof newV != 'undefined')
  		{
			$scope.admin = newV.user.type == 2;
  		}
  		else
  		{
  			$scope.admin = false;
  		}
	});

	$scope.logout = function()
	{
		delete $localStorage.currentUser;
        $http.defaults.headers.common.Authorization = '';

        $rootScope.globals = {};
	}
}