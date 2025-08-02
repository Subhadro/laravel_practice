<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class loginController extends Controller
{
    function getAllData(Request $request){
			$request->validate([
				'name' => "required|min:3|uppercase",
				'password' => "required|min:6",
				'email' => "required| email"
			],[
				'name.required' => "Name is required hero be",
				'name.min' => "Name must be at least 3 characters hero be",
				'password.required' => "Password is required hero be",
				'password.min' => "Password must be at least 6 characters hero be",
				'email.required' => "Email is required hero be",
				'email.email' => "Email must be a valid email address hero be"
			]);
			$data = $request->all();
			return view('form', ['data' => $data]);
		}
}
