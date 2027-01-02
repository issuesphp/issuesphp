<?php

require __DIR__.'/bootstrap/app.php';

require 'routes/web.php';
require 'routes/api.php';

use Issues\Display\Routes\Route;
use Issues\Display\Routes\RouteApi;

use Issues\Request\Request;

$segment  = Request::getGet('controller');
$param1  = Request::getGet('method');
$param2  = Request::getGet('segment');
$param3  = Request::getGet('slug');

if ($projectType == 'web') {	
	

	if (empty(Request::getGet('controller'))&&empty(Request::getGet('method'))) {	

		Route::get('welcome', 'index', 'welcomes','welcomes');	
	}

	routeFactory($segment,$param1,$param2,$param3);

}

if ($projectType == 'api') {
	

	if (empty(Request::getGet('controller'))&&empty(Request::getGet('method'))) {	

		RouteApi::get('welcome', 'api', 'welcomes','welcomes');
	}

	routeApiFactory($segment,$param1,$param2,$param3);
	
}


?>