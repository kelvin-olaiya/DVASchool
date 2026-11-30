app.factory('wsService', wsService);

function wsService($q, $http, $httpParamSerializerJQLike, $location, $rootScope, baseUrl, $localStorage)
{
	var service = {};
	
	service.get = function(url, data, callback, error)
	{
		return $http.get(baseUrl+url, {params: data}).then(
			function(response)
			{
				if(response.data.success) 
				{
					callback(response.data);
				}
				else
				{
					if(error !== undefined)
					{
						error(response.data);
					}	
				}
			}, 
			function(response)
			{
				if(response.status == "401") { //401 Unauthorized
                    delete $localStorage.currentUser;
        			$http.defaults.headers.common.Authorization = '';
                    $rootScope.globals = {};
                    $rootScope.globals.logged = false;
                    
                    $location.path('/login')
                }
				return $q.reject(response.status + " " + (response.data != undefined ? response.data.error : ""));
			}
		);
	};
	
	service.post = function(url, data, callback, error)
	{
		$http.defaults.headers.post['Content-Type'] = 'application/x-www-form-urlencoded;charset=utf-8';
		return $http.post(baseUrl+url, $httpParamSerializerJQLike(data)).then(
			function(response)
			{
				if(response.data.success)
				{
					callback(response.data);
				}
				else
				{
					if(error !== undefined)
					{
						error(response.data);
					}
				}
			},
			function(response)
			{
				return $q.reject(response.status + " " + (response.data != undefined ? response.data.error : ""));
			}
		);	
	};
	return service;
}