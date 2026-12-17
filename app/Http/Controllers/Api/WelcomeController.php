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

	public function all($request) 
	{ 
		return $this->json($request); 

	}

	public function store($request) 
	{	

		$data=array(					
			'welcome' => $request->welcome													
		);

		return $this->json($data); 


	}

	public function delete($id) 
	{ 


	}


}



