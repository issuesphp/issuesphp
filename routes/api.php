<?php

use Issues\Display\Routes\Route;

use Issues\Request\Request;

use Issues\Http\Http;


function routeApiFactory($segment,$param1,$param2,$param3) {

	Route::get('welcome', 'api', 'welcomes',$segment);


	
	if (!empty(Request::getPost('welcome'))) {

		$data = array(
			"welcome" => Request::getPost('welcome')		         
		);

		Route::post('welcome', 'store','store', 'store',$data);	

	} else {

		Http::conflict('409 Conflict');			
	}




}



?>