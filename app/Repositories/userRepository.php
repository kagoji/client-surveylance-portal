<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/4/2022
 * Time: 5:12 PM
 */
namespace App\Repositories;

use Auth;
use Exception;
use Validator;
use App\Model\OTP;
use App\Model\Client;
use App\Model\userModel;
use App\Repositories\Interfaces\userRepositoryInterface;

class userRepository implements userRepositoryInterface{

    public function userValidation($request){
//        return $request->all();
        $validator = Validator::make($request->all(), [
            'fast_name' => 'required',
            'last_name' => 'required',
            'user_mobile' => 'required|regex:/(01)[0-9]/|max:11|min:11',
            /*'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^\w+[-\.\w]*@(?!(?:outlook|myemail|yahoo)\.com$)\w+[-\.\w]*?\.\w{2,4}$/'
            ],*/

            'email' => $request->email != ''?'email:rfc,dns':'nullable',
//            'email' => 'required|email:rfc,dns',
//            'password' => 'min:6|regex:/[0-9]/|required_with:confirm_password|same:confirm_password',
            'password' => 'min:8|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\X])(?=.*[!$#%@&()]).*$/|required_with:confirm_password|same:confirm_password',
            'confirm_password' => 'required',
        ],
            [
                'fast_name.required' => "First Name is Required",
                'last_name.required' => "Last Name is Required",
                'email.required' => "Email is Required",
                'user_mobile.required' => "Mobile Number is Required",
                'user_mobile.regex' => "Please enter a valid Mobile Number",
//                'user_mobile.max' => "Please enter a valid Mobile Number",
                'password.required' => "Password is Required",
                'password.min' => "Password should contain at least 8 digit",
                'password.regex' => "Password should contain at least a number,a capital and small latter and a special character",
                'password.same' => "Password and confirm password not match",
                'confirm_password.required' => "Confirm Password is Required",
            ]
        );

        return $validator;

    }
    public function updateUserValidation($request){
//        return $request->all();
        $validator = Validator::make($request->all(), [
            'fast_name' => 'required',
            'last_name' => 'required'
        ],
            [
                'fast_name.required' => "First Name is Required",
                'last_name.required' => "Last Name is Required",
                'email.required' => "Email is Required"
            ]
        );
        return $validator;
    }

    public function updatePrivacyUserValidation($request){
//        return $request->all();
        $validator = Validator::make($request->all(), [
            'user_mobile' => 'required|regex:/(01)[0-9]/|max:11|min:11',
            'email' => 'required'
        ],
            [
                'email.required' => "Email is Required",
                'user_mobile.required' => "Mobile Number is Required",
                'user_mobile.regex' => "Mobile Number not valid",
//                'user_mobile.max' => "Mobile Number not valid",
            ]
        );
        return $validator;
    }

    public function updateUser($request){
        try {
            $user = Auth::user();
            if($request->hasFile('user_profile_image')) {
                $file = $request->file('user_profile_image');
                $fileName = time() . '.' . $file->extension();
                $path = '/common/user_uploads/';
                $new_file = 'common/user_uploads/'.$fileName;
//        $fileName = time().'.'.$request->dis_file->getClientOriginalName();
                $file->move(public_path($path), $fileName);
            }
            $file_name = isset($new_file)?$new_file:'';

            $user = userModel::find($user->id);
            $user->name = $request->fast_name.' '.$request->last_name;
            $user->name_slug = $request->fast_name.'_'.$request->last_name;
            $user->designation = $request->designation;
            $user->company = $request->company;
            if($request->hasFile('user_profile_image')) {
                $user->user_profile_image = $file_name;
            }
            $user->save();
            return $user;
        } catch (Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return false;
        }
    }

    public function privacyUpdateUser($data){
        try {
            $user = Auth::user();
            $user = userModel::find($user->id);
            $user->email = $data[0]['email'];
            $user->user_mobile = $data[0]['user_mobile'];
            $user->save();
            return $user;
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function otpSave($request,$type)
    {
        $random_num = rand(1000,10000);
        $send_time = date("Y-m-d H:i:s");
        $currentDate = strtotime($send_time);
        $futureDate = $currentDate+(60*3);
        $expire_time = date("Y-m-d H:i:s", $futureDate);

        OTP::where('msisdn', $request->user_mobile)->update(['otp_status' => 0]);

        if(!Auth::check()) {
            $user_otp = new OTP();
            $user_otp->msisdn = $request->user_mobile;
            $user_otp->otp_for = $type;
            $user_otp->secret_key = $random_num;
            $user_otp->send_time = $send_time;
            $user_otp->expired_time = $expire_time;
            $user_otp->verify_status = 0;
            $user_otp->save();
            return $user_otp;
        }else{
            $user = Auth::user();
            $user_otp = new OTP();
            $user_otp->msisdn = $user->user_mobile;
            $user_otp->otp_for = $type;
            $user_otp->secret_key = $random_num;
            $user_otp->send_time = $send_time;
            $user_otp->expired_time = $expire_time;
            $user_otp->verify_status = 0;
            $user_otp->save();
            return $user_otp;
        }
    }

    public function otpUpdateSave($Mobile,$type)
    {
        $random_num = rand(1000,10000);
        $send_time = date("Y-m-d H:i:s");
        $currentDate = strtotime($send_time);
        $futureDate = $currentDate+(60*3);
        $expire_time = date("Y-m-d H:i:s", $futureDate);

        // sms or mail send

        if($type=='email'){
            // email send code
        }else{
            // sms send code
        }



        OTP::where('msisdn', $Mobile)->update(['otp_status' => 0]);
            $user_otp = new OTP();
            $user_otp->msisdn = $Mobile;
            $user_otp->otp_for = "Change Password";
            $user_otp->secret_key = $random_num;
            $user_otp->send_time = $send_time;
            $user_otp->expired_time = $expire_time;
            $user_otp->verify_status = 0;
            $user_otp->save();
            return $user_otp;
    }

    public function checkOtp($mobile,$otp_number){
        $send_time = date("Y-m-d H:i:s");
        $otp = OTP::where('secret_key',$otp_number)->where('msisdn',$mobile)->where('expired_time','>', $send_time)->where('otp_status', 1)->orderBy('msisdn', 'desc')->first();
        if($otp!=null){
            return true;
        }else{
            return false;
        }
    }

    public function userSave($data){
        $user = new userModel();
        $user->name = $data[0]['name'];
        $user->name_slug = $data[0]['name_slug'];
        $user->email = $data[0]['email'];
        $user->user_mobile = $data[0]['user_mobile'];
        $user->user_type = 'client';
        $user->user_role = 'client';
        $user->login_status = '1';
        $user->status = 'active';
        $user->password = bcrypt($data[0]['password']);
        $user->save();
        return $user;
    }

    public function clientSave($data){
        $client = new Client();
        $client->client_name = $data[0]['name'];
        $client->client_name_slug = $data[0]['name_slug'];
        $client->client_email = $data[0]['email'];
        $client->client_mobile = $data[0]['user_mobile'];
        $client->client_status = '1';
        $client->save();
        return $client;
    }



    public function checkMobile($mobile){
        return $otp = userModel::where('user_mobile',$mobile)->get();
    }

    public function updatePassword($request,$mobile){
        return userModel::where('user_mobile', $mobile)
            ->update(['password' => bcrypt($request->password)]);
    }
}
