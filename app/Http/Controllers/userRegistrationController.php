<?php

namespace App\Http\Controllers;

use App\Repositories\userRepository;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Auth;
use DB;



class userRegistrationController extends Controller
{
    public function __construct(userRepository $userRepository)
    {
        $this->user = $userRepository;
//        $this->middleware('check_url');
    }

    public function registrationUser(){
//        return 'dsds';
//        Session::push('url','');
//        $url =  Session::get('_previous');
//        Session::push('url',$url['url']);
//        return Session::get('url');
        return view('pages.registration');
    }

    public function RegistarUserView(){
        session()->forget('url');
        return view('pages.registration');
    }

    public function welcome(){
        return view('pages/welcome_user');
    }

    public function viewProfile(){
        $user = Auth::user();
        return view('pages.user.profile',compact('user'));
    }
    public function editProfile($id){
        $user = Auth::user();
        return view('pages.user.edit',compact('user'));
    }
    public function updateProfile(Request $request){
        $validation = $this->user->updateUserValidation($request);
        if($validation->fails()){
            return back()->withErrors($validation)->withInput();
        }
        $user = $this->user->updateUser($request);
        return redirect("/view-profile")->with('success', 'Profile Update Successfully');
    }
    public function otp(){
        return view('pages.otp_varify');
    }

    public function saveRegistarUser(Request $request){
//        return 'ok';
        $validation = $this->user->userValidation($request);
        if($validation->fails()){
            return back()->withErrors($validation)->withInput();
        }
        $mail_check = User::where('email',$request->email)->where('user_role','client')->get();
        if(count($mail_check)>0){
            return back()->with('error', 'Email address used')->withInput();
        }
        $mobile_check = User::where('user_mobile',$request->user_mobile)->where('user_role','client')->get();
        if(count($mobile_check)>0){
            return back()->with('error', 'Mobile Number used')->withInput();
        }
        $request->session()->forget('user_date');
        $user_date = array();
        $user_date['name']=$request->fast_name.' '.$request->last_name;
        $user_date['name_slug']=$request->fast_name.'_'.$request->last_name;
        $user_date['email']=$request->email;
        $user_date['user_mobile']=$request->user_mobile;
        $user_date['password']=$request->password;
        Session::push('user_date',$user_date);

        $save_otp = $this->user->otpSave($request);

        return redirect("/otp")->with('success', 'OTP is:'.$save_otp->secret_key);

    }

    public function otpVarify(Request $request){
        $data = Session::get('user_date');
        $check_otp = $this->user->checkOtp($data[0]['user_mobile'],$request->otp_number);

        if($check_otp == true){
            $register_user = $this->user->userSave($data);
            $register_client = $this->user->clientSave($data);
            $credentials = array('email'=>$data[0]['email'],'password'=>$data[0]['password']);
//            $credentials = $request->only('email', 'password');
            if (Auth::attempt($credentials)) {
                return view('pages.welcome_user');
            }
            return redirect("/");
        }else{
            return back()->with('error', 'OTP Not Match!');;
        }
    }




}
