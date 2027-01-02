<?php

use Issues\Display\Routes\RouteApi;


function RouteApiFactory($segment,$param1,$param2,$param3) {

	RouteApi::get('welcome', 'api', 'welcomes',$segment);

	RouteApi::get('welcome', 'connect', 'connect',$segment);

	RouteApi::get('welcome', 'secret', 'secret',$segment);

	RouteApi::get('welcome', 'show', 'show',$segment,$param1);	

	RouteApi::get('welcome', 'roles', 'roles',$segment,$param1,$param2);	

	RouteApi::delete('welcome', 'delete', 'delete',$segment,$param1);		

	RouteApi::put('welcome', 'update','update', $segment,$param1);	

	RouteApi::post('welcome', 'store','store', $segment);

	RouteApi::post('security', 'signin','signin', $segment);



}



?>