<?php

use Issues\Display\Routes\Route;


function routeFactory($segment,$param1,$param2,$param3) {

	Route::get('welcome', 'index', 'welcomes',$segment);	

	Route::get('security', 'login', 'login',$segment);

	Route::get('security', 'logout', 'logout',$segment);

	Route::get('security', 'register', 'register',$segment);

	Route::get('user', 'dashboard', 'dashboard',$segment);

	Route::post('security', 'signin','signin', 'signin');	

	Route::post('security', 'store','save', 'save');
	

}



?>