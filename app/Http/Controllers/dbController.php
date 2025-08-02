<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class dbController extends Controller
{
    function getDatabase(){
			$users = DB::select('SELECT * FROM users'); 
			return view("dbUser",["users"=>$users]);
		}
}
