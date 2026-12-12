<?php

use Issues\Display\Routes\Route;

use Issues\Request\Request;


function routeApiFactory($segment,$param1,$param2,$param3) {

	Route::get('welcome', 'api', 'welcomes',$segment);	

}



?>