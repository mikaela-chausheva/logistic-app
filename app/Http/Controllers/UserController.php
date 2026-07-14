<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }
    public function myProfile(Request $request)
    {
        $userid = $request->user()->id;
        $queryresult = DB::connection("mysql")
        ->table('users')
        ->where(function ($queryresult) use ($userid) {
            $queryresult->where('users.id','=', $userid );
        })
        ->get();
        $result = json_decode($queryresult, true);
        return view('myprofile', compact('result'));
    }
}
