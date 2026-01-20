<?php

use App\Http\Controllers\DemoController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SingleActionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/demo/{name}/{id?}', function ($name,$id = 1000) {
//     // echo $name;
//     $data = compact('name','id');
//     return view('demo')->with($data);
// });


// Route::get('/test/{name?}', fn($name = null) => view('demo')->with(compact('name')));
// Route::get('/test/{name?}', function ($name = null) {
//     $html = "<code style='color:red'>Hello PHP</code>";
//     $data = compact('name', 'html');
//     return view('demo')->with($data);
// });


// Route::get('/home',fn() => view('home'));
Route::get('/',[DemoController::class,'home']);
// Route::get('/course',fn() => view('course'));
Route::get('/course' ,SingleActionController::class);
Route::get('/about',fn() => view('about'));
Route::resource("photo",PhotoController::class);

Route::get('/registration',[RegistrationController::class,'index']);
Route::post('/registration',[RegistrationController::class,'registration']);

Route::get('/customer/view',[RegistrationController::class,'view']);
