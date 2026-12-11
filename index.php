<?php

require __DIR__.'/bootstrap/app.php';

require 'routes/web.php';

use Issues\Display\Routes\Route;

use Issues\Request\Request;

$segment  = Request::getGet('controller');
$param1  = Request::getGet('method');
$param2  = Request::getGet('segment');
$param3  = Request::getGet('slug');


if (empty(Request::getGet('controller'))&&empty(Request::getGet('method'))) {	

	Route::init();
}

routeFactory($segment,$param1,$param2,$param3);



?>