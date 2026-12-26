<?php

use Issues\Display\RouteApis\RouteApi;


function RouteApiFactory($segment,$param1,$param2,$param3) {

	RouteApi::get('welcome', 'api', 'welcomes',$segment);

	RouteApi::get('welcome', 'show', 'show',$segment,$param1);	

	RouteApi::get('welcome', 'roles', 'roles',$segment,$param1,$param2);	

	RouteApi::delete('welcome', 'delete', 'delete',$segment,$param1);		

	RouteApi::put('welcome', 'update','update', 'update',$param1);	

	RouteApi::post('welcome', 'store','store', 'store');



}



?>