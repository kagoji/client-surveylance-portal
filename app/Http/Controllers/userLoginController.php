<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Session;

class userLoginController extends Controller
{
    public function adminUser(){
        return view('login');
    }

    public function logout(Request $request) {
        Auth::logout();
        session()->forget('last_question');
        session()->forget('question_array');
        session()->forget('url');
//        Session::push('url','/login');
        return redirect('/login');
    }
}
