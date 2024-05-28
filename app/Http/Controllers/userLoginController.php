<?php

namespace App\Http\Controllers;

use Auth;
use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class userLoginController extends Controller
{
    public function adminUser(){
        return view('login');
    }

    public function login(Request $request){
        
        // try{

            $validator = Validator::make($request->all(), [
                'user_mobile' => 'required|numeric|digits:11',
                'password' => 'required',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $user_mobile = $request->user_mobile??"";
            $password = $request->password;
            $remember_me = isset($request->remember)?true:false;

            $credentials = array('user_mobile'=>$user_mobile,'password'=>$password,'user_role'=>'client');

            if (Auth::attempt($credentials)) {
                if(!empty($remember_me)){
                    Auth::login(Auth::user()->id,true);
                }
                return redirect("/dashboard");
            }else{
                return back()->with('error_msg', 'This credentials do not match our records. !');
            }

        // }catch (\Exception $e) {
        //     $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
        //     \App\System::ErrorLogWrite($message);
        //     return ['status' => false, 'message' => 'Something wrong!!!'];
        // }
    }

    public function logout(Request $request) {
        try{
            Auth::logout();
            session()->forget('last_question');
            session()->forget('question_array');
            session()->forget('url');
            Session::flush();
            Session::push('url','/login');
            return redirect('/login');
        }catch (\Exception $e) {

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }
}
