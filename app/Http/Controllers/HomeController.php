<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function dashboard(Request $request)
    {
        if(!Auth::check()){
            return redirect("auth.login")->withSuccess('You are not allowed to access');

        }

        $loggedUser = $request->user()->first_name.$request->user()->last_name;
        // Get all statuses
        $status = DB::connection("mysql")
        ->table('status')
        ->get();

        return view('home', compact('loggedUser','status'));

    }



}
