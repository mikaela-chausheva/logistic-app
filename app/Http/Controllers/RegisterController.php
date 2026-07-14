<?php

namespace App\Http\Controllers;
// namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{

    public function register()
    {
        return view('auth.register');
    }
    public function registerPost(Request $request)
    {
        $user = new User;

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone_number = $request->phone_number;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $user->save();
        return back()->with('success', 'Register successfully');
        // $request->validate([
        //     'first_name' => 'required',
        //     'last_name' => 'required',
        //     'phone_number' => 'required',
        //     'email' => 'required|email|unique:users',
        //     'password' => 'required|min:6',

        // ]);
        // // $data = $request->all();
        // // $check = $this->create($data);
        // $user = User::create([
        //     'first_name' => trim($request->first_name),
        //     'last_name' => $request->last_name,
        //     'phone_number' => $request->phone_number,
        //     'email' => $request->email,
        //     'password' => bcrypt($request->password)
        // ]);

        // return redirect('dashboard')->with('success', 'Account successfuly registered.');
    }

    public function signOut() {
        Session::flush();
        Auth::logout();

        return Redirect('login');
    }
}
