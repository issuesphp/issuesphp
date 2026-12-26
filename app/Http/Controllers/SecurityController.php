<?php

namespace App\Http\Controllers;

use App\Models\Security;

use Issues\Session\Session;

use Issues\Helper\Hash;

use Issues\Request\Request;


class SecurityController extends MainController
{

	public function login() 
	{    

		return $this->view('security/login');

	}

	public function signin()  
	{		

		$security = new Security();

		$email = Request::getPost('email');
		$password = Request::getPost('password');	

		$user = $security->checkUser($email,$password);

		if ($user) {

			$data=array(
				'id' => $user['id'],		
				'email' => $user['email'],
				'role_id' => $user['role_id']											
			);
			
			Session::set('email', $data['email']);
			Session::set('role_id', $data['role_id']);		

			$userEmail = Session::get('email');
			$userRol = Session::get('role_id');			
			

			$this->nivUsers($data['role_id']);				


		}else{ 

			$this->login();

		}		


	}

	public function nivUsers($userInfo)
	{


		switch ($userInfo) {
			case 1:	

			return $this->redirectGo('user','dashboard');		

			break;		
			case 2:		

			break;
			default:

			echo "Role not Found";					
		}


	}

	public function register() 
	{ 
		
		$numberone = Hash::randomNumber(1,100);
		$numbertwo = Hash::randomNumber(1,100);

		$total = $numberone + $numbertwo;		

		$data=array(					
			'question1' => $numberone,
			'question2' => $numbertwo,
			'total' => $total    
		);		

		return $this->view('security/register',$data);

	}

	public function store() 
	{
		
		$security = new Security();


		$email = Request::getPost('email');
		$username = Request::getPost('username');  
		$password = Request::getPost('password');
		$question = Request::getPost('question');
		$total = Request::getPost('total');             
		


		if ($question == $total) {


			$data=array(					
				'email' => $email,
				'username' => $username,
				'password' => $password,
				'role_id' => '2'											
			);

			$info = $security->insert($data);


		}else{ 

			$this->register();

		}		


	}

	public function logout() {

		Session::destroy();

		return $this->redirectGo('security','login');	

	}



}



