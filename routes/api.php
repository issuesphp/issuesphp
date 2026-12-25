<?php

use Issues\Display\RouteApis\RouteApi;

use Issues\Request\Request;

use Issues\Http\Http;


function RouteApiFactory($segment,$param1,$param2,$param3) {

	RouteApi::get('welcome', 'api', 'welcomes',$segment);

	RouteApi::get('welcome', 'show', 'show',$segment,$param1);

	if (!empty($param1)&&!empty($param2)) {

		$data = array(		
			"id" => $param1,
			"role_id" => $param2	 	 		         
		);

		RouteApi::get('welcome', 'roles', 'roles',$segment,$data);

	}

	RouteApi::delete('welcome', 'delete', 'delete',$segment,$param1);

	if (!empty(Request::getRawInput('role_id'))) {

		$data = array(
			"role_id" => Request::getRawInput('role_id'),
			"id" => $param1	 		         
		);		

		RouteApi::put('welcome', 'update','update', 'update',$data);

	} else {

		Http::conflict('409 Conflict');			
	}

	


	
	if (!empty(Request::getPost('welcome'))) {

		$data = array(
			"welcome" => Request::getPost('welcome')		         
		);

		RouteApi::post('welcome', 'store','store', 'store',$data);	

	} else {

		Http::conflict('409 Conflict');			
	}




}



?>