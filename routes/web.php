<?php


use App\Http\Controllers\AuthController;


Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::get('/logout', [AuthController::class, 'logout']);


Route::get('/home', function () {
if (!session('login')) return redirect('/');
return view('home');
});


Route::get('/page1', function () {
if (!session('login')) return redirect('/');
return view('page1');
});


Route::get('/page2', function () {
if (!session('login')) return redirect('/');
return view('page2');
});

Route::get('/page3', function () {
if (!session('login')) return redirect('/');
return view('page3');
});