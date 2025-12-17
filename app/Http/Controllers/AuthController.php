<?php


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;


class AuthController extends Controller
{
public function login()
{
return view('login');
}


public function prosesLogin(Request $request)
{
$user = DB::table('users')
->where('name', $request->name)
->where('password', md5($request->password))
->first();


if ($user) {
session(['login' => true]);
return redirect('/home');
}

return back()->with('error', 'Login gagal');
}


public function logout()
{
session()->flush();
return redirect('/');
}
}