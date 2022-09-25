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

    public function login(Request $request){
        try{
//        return Auth::user()->id;
            $user_mobile = $request->user_mobile??"";
            $email = $request->email??"";
            $password = $request->password;
            $remember_me = isset($request->remember)?true:false;

            $credentials = array('email'=>$email,'password'=>$password,'user_role'=>'client');
//            $credentials = $request->only('email', 'password');
//        return $credentials;
            if($user_mobile!=''&&$email==''){
                if (Auth::attempt(['user_mobile' => $user_mobile, 'password' => $password,'user_role'=>'client'])) {
                    if(!empty($remember_me)){
                        Auth::login(Auth::user()->id,true);
                    }
                    return redirect("/dashboard");
                }else{
                    return back()->with('error_msg', 'This credentials do not match our records. !');
                }
            }else{
                if (Auth::attempt(['email' => $email, 'password' => $password,'user_role'=>'client'])) {
                    if(!empty($remember_me)){
                        Auth::login(Auth::user()->id,true);
                    }
                    return redirect("/dashboard");
                }else{
                    return back()->with('error_msg', 'This credentials do not match our records. !');
                }
            }

        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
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
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }
}
