<?php

namespace App\Http\Controllers;

use App\Model\OTP;
use App\Repositories\userRepository;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Auth;
use DB;
use Validator;
use Illuminate\Support\Facades\Hash;
use App\Model\userModel;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;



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
        if(Auth::check()){
            return back()->with('error_msg', 'You Are Login');
        }else{
            session()->forget('url');
            return view('pages.registration');
        }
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
        try{
            $validation = $this->user->updateUserValidation($request);
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
//            return 'kkjkjkj';
            $user = $this->user->updateUser($request);
            return redirect("/view-profile")->with('success', 'Profile Update Successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function privacyProfileOtp($mob){
//        return $save_otp = $otp;
        return view('pages.user.privacy_otp_varify',compact('mob'));
    }


    public function updatePrivacyProfile(Request $request){
        try{
            $validation = $this->user->updatePrivacyUserValidation($request);
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
            $user = Auth::user();
            $mobile_check = User::where('user_mobile',$request->user_mobile)->where('user_role','client')->where('id','!=',$user->id)->get();
            if(count($mobile_check)>0){
                return back()->with('error_msg', 'This mobile number is already used')->withInput();
            }
            $mail_check = User::where('email',$request->email)->where('user_role','client')->where('id','!=',$user->id)->get();
            if(count($mail_check)>0){
                return back()->with('error_msg', 'Email address used')->withInput();
            }
            $user_detail = userModel::where('user_mobile',$request->user_mobile)->where('email',$request->email)->where('user_role','client')->get();
            if(count($user_detail)>0){
                return back()->with('warning', 'Nothing has changed')->withInput();
            }else{
                $request->session()->forget('update_user_date');
                $user_date = array();
                $user_date['email']=$request->email;
                $user_date['user_mobile']=$request->user_mobile;
                Session::push('update_user_date',$user_date);
                $data = Session::get('update_user_date');
                $save_otp = $this->user->otpSave($request,'privacy');

                $message = 'Surveylancer Client verification OTP code is ' . $save_otp->secret_key;

                $otp_send = OTP::SendSMS($request->user_mobile, $message);

                return redirect("/privacy-profile-otp/$save_otp->msisdn");
//            return redirect("/privacy-profile-update")->with('success', 'Profile Update Successfully';
            }
            return redirect("/view-profile")->with('success', 'Profile Updated Successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }


    public function submitUpdatePrivacyProfile(Request $request){
        try {
            $data = Session::get('update_user_date');

            $user = Auth::user();
            $check_otp = $this->user->checkOtp($user->user_mobile, $request->otp_number);
            if ($check_otp == true) {
                $request->session()->forget('update_user_date');
                $register_user = $this->user->privacyUpdateUser($data);
                return redirect("/view-profile")->with('success', 'Profile Updated Successfully');
            } else {
                return back()->with('error_msg', 'OTP Not Match!');
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }

    }


    public function saveRegistarUser(Request $request){
        try{
            $validation = $this->user->userValidation($request);
            if($validation->fails()){
//                dd(session()->all());
                return back()->withErrors($validation)->withInput();
            }
//            return back()->with('error_msg', 'Email address used')->withInput();
            $mail_check = User::where('email',$request->email)->where('user_role','client')->get();
            if(count($mail_check)>0){
                return back()->with('error_msg', 'Email address is already used')->withInput();
            }
            $mobile_check = User::where('user_mobile',$request->user_mobile)->where('user_role','client')->get();
            if(count($mobile_check)>0){
                return back()->with('error_msg', 'Mobile Number is already used')->withInput();
            }
            $request->session()->forget('user_date');
            $user_date = array();
            $user_date['name']=$request->fast_name.' '.$request->last_name;
            $user_date['name_slug']=$request->fast_name.'_'.$request->last_name;
            $user_date['email']=$request->email??'';
            $user_date['user_mobile']=$request->user_mobile;
            $user_date['password']=$request->password;
            Session::push('user_date',$user_date);

            $today = date('Y-m-d');
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $request->user_mobile)->where('send_date', $today)->count();
            if ($client_otp_info <= 10) {
                $save_otp = $this->user->otpSave($request,'registration');

                $message = 'Surveylancer Client verification OTP code is ' . $save_otp->secret_key;

                $otp_send = OTP::SendSMS($request->user_mobile, $message);

                return redirect("/otp")->with('success', 'OTP send to your mobile '.$request->user_mobile);
            }else {
                return redirect('/otp')->with('errormessage', "Today limit is over, try tomorrow.");
            }




        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function otp(){
        
        return view('pages.otp_varify');
    }


    public function otpVarify(Request $request){
        try{
            $data = Session::get('user_date');
            $check_otp = $this->user->checkOtp($data[0]['user_mobile'],$request->otp_number);

            if($check_otp == true){
                $register_user = $this->user->userSave($data);
                $register_client = $this->user->clientSave($data);
//                $credentials = array('email'=>$data[0]['email'],'password'=>$data[0]['password'],'user_role'=>'client');
                $credentials = array('user_mobile'=>$data[0]['user_mobile'],'password'=>$data[0]['password'],'user_role'=>'client');
//            $credentials = $request->only('email', 'password');
                if (Auth::attempt($credentials)) {
                    return view('pages.welcome_user');
                }
                return redirect("/");
            }else{
                return redirect("/otp")->with('error_msg', 'OTP Not Match!');
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function resendRegisterOtp(){
        try{
            $data = Session::get('user_date');


            $today = date('Y-m-d');
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $data[0]['user_mobile'])->where('send_date', $today)->count();
            if ($client_otp_info <= 10) {
                $save_otp = $this->user->otpUpdateSave($data[0]['user_mobile'],'registration');

                $message = 'Surveylancer Client verification OTP code is ' . $save_otp->secret_key;

                $otp_send = OTP::SendSMS($data[0]['user_mobile'], $message);

                return redirect("/otp")->with('success', 'OTP send to your mobile '.$data[0]['user_mobile']);
            }else {
                return redirect('/otp')->with('errormessage', "Today limit is over, try tomorrow.");
            }

        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }



    public function changePassword(){
//        session()->forget('url');
        return view('pages.user.change_password');
    }


    public function updatePassword(Request $request){

        try{
            $validation = Validator::make($request->all(), [
                'password' => 'min:8|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\X])(?=.*[!$#%@&()]).*$/|required_with:confirm_password|same:confirm_password',
                'confirm_password' => 'required',
            ],
                [
                    'password.required' => "Password is Required",
                    'password.regex' => "Password should contain at least a number,a capital and small latter and a special character",
                    'password.same' => "Password and confirm password did not match",
                    'confirm_password.required' => "Confirm Password is Required",
                ]
            );




            if (Hash::check($request->input('old_password'), Auth::user()->password)) {
                if ($request->input('old_password')==$request->password){
                    return back()->with('error_msg', 'New Password and Old Password Same')->withInput();
                }if($validation->fails()){
                    return back()->withErrors($validation)->withInput();
                }else {
                    User::where('id',Auth::user()->id)->update([
                        'password' => bcrypt($request->password),
                    ]);
                    return redirect("/view-profile")->with('success', 'Password has been Updated successfully!');
                }
            }
            else {
                return back()->with('error_msg', 'Incorrect  password.')->withInput();
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }

    }




    public function forgetPassword(){
//        session()->forget('url');
        return view('pages.user.forget_password');
    }

    public function userOtp($mobile){
        $dnMobile = Crypt::decryptString($mobile);
        $success = $dnMobile;
        return view('pages.user.otp_varify',compact('success'));
    }

    public function passwordOtp(Request $request){
        try{

            $validator = Validator::make($request->all(), [
                'user_mobile' => $request->user_mobile != ''?'required|regex:/(01)[0-9]/|max:11|min:11':'nullable',
                'email' => $request->email != ''?'email:rfc,dns':'nullable',
            ],
                [
                    'user_mobile.required' => "Mobile Number is Required",
                    'user_mobile.regex' => "Mobile Number not valid",
                    'email.required' => "Email is Required",
                ]
            );

            if($validator->fails()){
                return back()->withErrors($validator)->withInput();
            }

            if($request->user_mobile==NULL && $request->email!=''){
                $email = $request->email;
                $user = User::where('email',$email)->first();
                $mobile_number = $user->user_mobile;
                $type = 'email';
            }else{
                $mobile_number = $request->user_mobile;
                $type = 'mobile_number';
            }

            $mobile_varify = $this->user->checkMobile($mobile_number); 
            if(count($mobile_varify)<1){
                return back()->with('error_msg', 'Sorry! This mobile number is not registered to our portal.')->withInput();
            }
            session()->forget('forget_mobile');
            Session::push('forget_mobile',$mobile_number);

            $enMobile = Crypt::encryptString($request->user_mobile);
            $today = date('Y-m-d');
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $mobile_number)->where('send_date', $today)->count();
            if ($client_otp_info <= 10) {
                $save_otp = $this->user->otpUpdateSave($mobile_number,$type);

                $message = 'Surveylancer Client verification OTP code is ' . $save_otp->secret_key;

                $otp_send = OTP::SendSMS($mobile_number, $message);



//                echo Crypt::decryptString($enMobile);exit;
                return redirect("/user-otp/$enMobile")->with('success', 'OTP send to your mobile '.$mobile_number);
            }else {
                return redirect("/user-otp/$enMobile")->with('errormessage', "Today limit is over, try tomorrow.");
            }


        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }


    public function passwordOtpVarify(Request $request){
        try{
            $data = Session::get('forget_mobile');
            $check_otp = $this->user->checkOtp($data[0],$request->otp_number);
            if($check_otp == true){
//            session()->forget('forget_mobile');
                return redirect("/forget-password-update");
            }else{
                return back()->with('error_msg', 'OTP Not Match!');
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function forgetPasswordUpdate(){
//        session()->forget('url');
        return view('pages.user.forget_password_update');
    }

    public function updatePasswordSubmit(Request $request){
        try{
            $validation = Validator::make($request->all(), [
                'password' => 'min:8|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\X])(?=.*[!$#%@&()]).*$/|required_with:confirm_password|same:confirm_password',
                'confirm_password' => 'required',
            ],
                [
                    'password.required' => "Password is Required",
                    'password.regex' => "Password should contain at least a number,a capital and small latter and a special character",
                    'password.same' => "Password and confirm password not match",
                    'confirm_password.required' => "Confirm Password is Required",
                ]
            );
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
            $data = Session::get('forget_mobile');
            $pas_update = $this->user->updatePassword($request,$data[0]);
            $user = userModel::where('user_mobile',$data[0])->first();
            $request->session()->forget('forget_mobile');
            $credentials = array('email'=>$user->email,'password'=>$request->password,'user_role'=>'client');
//            $credentials = $request->only('email', 'password');
            if (Auth::attempt($credentials)) {
                return redirect("/dashboard");
            }else{
                return redirect("/login");
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }


    public function resentOtp(){
        try{
             $data = Session::get('forget_mobile');

            //  return $data[0];

//            session()->forget('forget_mobile');
            //return redirect("/user-otp/$save_otp->secret_key")->with('success', 'OTP Send!');
//            return back()->with('success', 'OTP Send!');

            $today = date('Y-m-d');
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $data[0])->where('send_date', $today)->count();
            if ($client_otp_info <= 10) {
                $save_otp = $this->user->otpUpdateSave($data[0],'forget password');

                $message = 'Surveylancer Client verification OTP code is ' . $save_otp->secret_key;

                $otp_send = OTP::SendSMS($data[0], $message);

                $enMobile = Crypt::encryptString($data[0]);

                return redirect("/user-otp/$enMobile")->with('success', 'OTP Send!');
            }else {
                return redirect('/forget-password')->with('errormessage', "Today limit is over, try tomorrow.");
            }

        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function resendProfileOtp(){
        try{
            $user = Auth::user();

            $today = date('Y-m-d');
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user->user_mobile)->where('send_date', $today)->count();
            if ($client_otp_info <= 10) {
                $save_otp = $this->user->otpUpdateSave($user->user_mobile,'registration');

                $message = 'Surveylancer Client verification OTP code is ' . $save_otp->secret_key;

                $otp_send = OTP::SendSMS($user->user_mobile, $message);

                return redirect("/privacy-profile-otp/$user->user_mobile")->with('success', 'OTP Send!');
            }else {
                return redirect('/view-profile')->with('errormessage', "Today limit is over, try tomorrow.");
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }


    public function OtpTimeReview(Request $request){
        // return $request->mobile;
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $user_mobile = $request->mobile;


        $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)
            ->where('expired_time', '>=', $now)
            ->orderBy('id', 'desc')
            ->first();           

            // return json_encode($client_otp_info);

            if (isset($client_otp_info) && !empty($client_otp_info)) {
                $otp = 'continue';
            }else{
                $otp = 'expired';
            }
            return $otp;
    }


    public function OtpTimeCount(Request $request){
        // return $request->mobile;
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $user_mobile = $request->mobile;


        $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)
            ->where('expired_time', '>=', $now)
            ->orderBy('id', 'desc')
            ->first();


            if (isset($client_otp_info) && !empty($client_otp_info)) {
            $sendTime = Carbon::createFromFormat('Y-m-d H:i:s', $now);
            $expiredTime = Carbon::createFromFormat('Y-m-d H:i:s', $client_otp_info->expired_time);

            // Get the total difference in seconds
            $totalSeconds = $sendTime->diffInSeconds($expiredTime);

            // Calculate the minutes and seconds
            $minutes = floor($totalSeconds / 60);
            $seconds = $totalSeconds % 60;

            // Format the result as "minute:second"
            $timeDifference = sprintf('%02d:%02d', $minutes, $seconds);

            // return "Exact time difference: $timeDifference";
            
                $otp = $timeDifference;
            }else{
                $otp = '00:01';
            }
            return $otp;
    }

}
