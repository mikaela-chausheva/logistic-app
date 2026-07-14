<?php
// Not Used
namespace App\Http\Controllers\Auth;
// namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    public function dashbord()
    {
        if(Auth::check()){
            return view('dashboard');
        }

        return redirect("login")->withSuccess('are not allowed to access');
    }
    public function show()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'phone_number' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',

        ]);

        // $user = new User;
        // $user->first_name = $request->first_name;
        // $user->last_name = $request->last_name;
        // $user->phone_number = $request->phone_number;
        // $user->email = $request->email;
        // $user->password = $request->password;
        // dd($user);
        // $user->save();
        $data = $request->all();
        $check = $this->create($data);

        return redirect('dashboard')->with('success', 'Account successfuly registered.');
    }

    public function create(array $data)
    {
        return User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone_number' => $data['phone_number'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);
    }

}
