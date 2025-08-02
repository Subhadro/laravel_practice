<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function getUser(){
			return "user is here";
		}
    function aboutUser(){
			return "user is about wanted";
		}
    function aboutNamedUser($name){
			if (view()->exists('user'))
			{
				$userArray = ["anil","sachin","sourav","virat"];
				return view('user',['name'=>$name,'userArray'=>$userArray]);
					
			}
			else return "user not found";
		}
    function innerUser(){
			return view('admin.inner');
		}
}
