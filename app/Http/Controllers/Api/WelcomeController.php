<?php

namespace App\Http\Controllers\Api;

use Issues\Controller\Request\IpApiController;

use Issues\Request\Request;

use Issues\Http\Http;

use Issues\Service\Service;

use Issues\Config\App\App;


class WelcomeController extends IpApiController
{

	public function api() 
	{    

		$message = 'Welcome to IssuesPHP Framework';

		$data = array(
			"message" => $message,
			"version" => App::ISSUESPHP_VERSION        
		);

		return $this->json($data);  

	}

	public function connect() 
	{

		$data = Service::requestGet('v4/character/devmer');    

		Http::ok();

		return $this->json($data); 		

	}

	public function secret() 
	{ 

		Http::validBearerToken();

		Http::ok('200 OK'); 
		

		$data = array(
			"message" => 'show me the secret'			       
		);


		return $this->json($data); 

		

	}

	public function show($id) 
	{ 
		return $this->json($id); 

	}

	public function all($p1,$p2) 
	{

		$param1 = $p1;
		$param2 = $p2;  

		return $this->json($param1);

	}

	public function store() 
	{	

		// $data=array(					
		// 	'welcome' => $request->welcome													
		// );

		return $this->json($data); 


	}

	public function update($id) 
	{		


	}

	public function delete($id) 
	{ 


	}


}



