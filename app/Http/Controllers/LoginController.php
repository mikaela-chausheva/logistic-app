<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        if(Auth::attempt($credentials)){
            return redirect('/dashboard')->with('success', 'Logged in');
        }
        return back()->with('error', 'Email or password are not correct');
        // $request->validate([
        //     'email' => 'required',
        //     'password' => 'required',
        // ]);
        // $credentials = $request->only('email', 'password');
        // if (Auth::attempt($credentials)) {
        //     // return "Logged in ";
        //     return redirect()->route('dashboard');
        // }
        // // return "Not logged is";
        // return redirect("login")->withSuccess('Login details are not valid');
    }
    public function signOut() {
        Session::flush();
        Auth::logout();

        return redirect('login');
    }
}
