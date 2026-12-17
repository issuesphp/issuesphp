<?php

namespace App\Http\Controllers\Api;

use Issues\Controller\Request\IpApiController;


class WelcomeController extends IpApiController
{

	public function api() 
	{    

		$message = 'Welcome to IssuesPHP Framework';

		$data = array(
			"message" => $message      
		);

		return $this->json($data);  

	}

	public function show($id) 
	{ 
		return $this->json($id); 

	}

	public function all($requestParams) 
	{

		$param1 = $requestParams->param1;
		$param2 = $requestParams->param2;  

		return $this->json($requestParams);

	}

	public function store($request) 
	{	

		$data=array(					
			'welcome' => $request->welcome													
		);

		return $this->json($data); 


	}

	public function update($requestParams) 
	{		


	}

	public function delete($id) 
	{ 


	}


}



