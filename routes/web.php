<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UserController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\dbController;
use App\Http\Controllers\studentController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home/{id}', function ($id) {
    return view('home',['id'=>$id]);
});
Route::get('/view1/{name}', function ($name) {
    return view('view1',["name" => $name]);
});
// Route::view("/home","home");
//redirect 
// Route::redirect('/','/home/1');
Route::get('user',[UserController::class,'getUser']);
Route::get('user/about',[UserController::class,'aboutUser']);
Route::get('user/{name}/about',[UserController::class,'aboutNamedUser']);
Route::get('inneruser',[UserController::class,'innerUser']);


Route::view('user-form','form');
Route::post('login', [loginController::class,'getAllData']);
Route::get('login', [loginController::class,'getAllData']);
Route::view('multiurl/anil/robo','multiurl')->name('hm');


Route::middleware(['check1'])->group(function () {
	Route::prefix('student')->group(function(){
		Route::view('home/{id}','home');
		Route::get('about',[UserController::class,'aboutUser']);
		Route::get('profile',[UserController::class,'getUser']);
	});
});

Route::get('db',[dbController::class,'getDatabase']);
Route::get('studentdata',[studentController::class,'getStudents']);