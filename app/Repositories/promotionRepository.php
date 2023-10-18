<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/4/2022
 * Time: 5:12 PM
 */
namespace App\Repositories;

use App\Model\userModel;
use App\Model\Promotion;
use App\Repositories\Interfaces\promotionRepositoryInterface;
use Auth;
use DB;

class promotionRepository implements promotionRepositoryInterface{

    public function getAllPromotion(){
        $user = Auth::user();
        return Promotion::where('plan_client_user_id',$user->id)->get();
    }

    public function savePromotionOpinion($request){
        try {
            $districts = DB::table('districts')->get();
            $user = Auth::user();
            $validSms = $this->opinionvalidSms($request->target_user)??0;
            $smsCost = $this->getSmsCost($validSms);
            $totalCost = $smsCost;
            $serviceCharge = $this->getServiceCharge($totalCost);

            $promotion = new Promotion();
            $promotion->plan_client_user_id = $user->id;
            $promotion->plan_campaign_id = $request->campaign;
            $promotion->plan_campaign_name = Promotion::getCampaignName($request->campaign);
            $promotion->plan_type = $request->plan_type;
            $promotion->plan_target_user = $request->target_user;
            $promotion->plan_target_gender = $request->gender;
            $promotion->plan_target_aged_group = isset($request->age_group)?implode(",", $request->age_group):'';


            $promotion->plan_channel = 'sms';
            $promotion->plan_target_sms = $request->target_user;
            $promotion->plan_target_email = 0;
            $promotion->plan_target_location = isset($request->location_zone)?(count($districts)==count($request->location_zone)?'All':implode(",", $request->location_zone)):'';
            $promotion->plan_target_profession = isset($request->profession)?implode(",", $request->profession):'';
            $promotion->plan_target_police_station = isset($request->campaign_postcode)?implode(",", $request->campaign_postcode):'';
            $promotion->plan_target_sms_cost = $smsCost;
            $promotion->plan_target_email_cost = 0;
            $promotion->plan_target_subtotal_cost = $totalCost;
            $promotion->plan_target_service_cost = $serviceCharge;
            $promotion->plan_target_grand_total_cost = $totalCost+$serviceCharge;
//            $promotion->plan_paymnet_channel = $request->company;
//            $promotion->plan_paymnet_status = $request->company;
//            $promotion->plan_status = $request->company;

            $promotion->save();
            return $promotion;
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }


    public function savePromotionBroadcast($request){
        try {
            $districts = DB::table('districts')->get();
            $user = Auth::user();

            if ($request->package=='sms'){
                $totalSms = $request->target_user;
                $totalEmail = 0;
                $smsCost = $this->getSmsCost($totalSms);
                $emailCost = $this->getEmailCost($totalEmail);
                $totalCost = $smsCost+$emailCost;
                $serviceCharge = $this->getServiceCharge($totalCost);
            }

            if ($request->package=='email'){
                $totalSms = 0;
                $totalEmail = $request->target_user;
                $smsCost = $this->getSmsCost($totalSms);
                $emailCost = $this->getEmailCost($totalEmail);
                $totalCost = $smsCost+$emailCost;
                $serviceCharge = $this->getServiceCharge($totalCost);
            }

            if ($request->package=='both'){
                if ($request->package_type=='percentage'){
                    $totalTargetUser = $request->target_user;
                    $perSms = $request->percentage_sms;
                    $perEmail = $request->percentage_email;
                    $totalSms = round(($totalTargetUser*$perSms)/100,0,PHP_ROUND_HALF_UP);
                    $totalEmail = $totalTargetUser-$totalSms;
                    $smsCost = $this->getSmsCost($totalSms);
                    $emailCost = $this->getEmailCost($totalEmail);
                    $totalCost = $smsCost+$emailCost;
                    $serviceCharge = $this->getServiceCharge($totalCost);
                }else{
                    $totalSms = $request->fixed_sms;
                    $totalEmail = $request->fixed_email;
                    $smsCost = $this->getSmsCost($totalSms);
                    $emailCost = $this->getEmailCost($totalEmail);
                    $totalCost = $smsCost+$emailCost;
                    $serviceCharge = $this->getServiceCharge($totalCost);
                }
            }




            $promotion = new Promotion();
            $promotion->plan_client_user_id = $user->id;
            $promotion->plan_campaign_id = $request->campaign;
            $promotion->plan_campaign_name = Promotion::getCampaignName($request->campaign);
            $promotion->plan_type = $request->plan_type;
            $promotion->plan_target_user = $request->target_user;
            $promotion->plan_target_gender = $request->gender;
            $promotion->plan_target_aged_group = isset($request->age_group)?implode(",", $request->age_group):'';

            $promotion->plan_channel = $request->package;
            $promotion->plan_target_sms = $totalSms;
            $promotion->plan_target_email = $totalEmail;
            $promotion->plan_target_location = isset($request->location_zone)?(count($districts)==count($request->location_zone)?'All':implode(",", $request->location_zone)):'';
            $promotion->plan_target_profession = isset($request->profession)?implode(",", $request->profession):'';
            $promotion->plan_target_police_station = isset($request->campaign_postcode)?implode(",", $request->campaign_postcode):'';
            $promotion->plan_target_sms_cost = $smsCost;
            $promotion->plan_target_email_cost = $emailCost;
            $promotion->plan_target_subtotal_cost = $totalCost;
            $promotion->plan_target_service_cost = $serviceCharge;
            $promotion->plan_target_grand_total_cost = $totalCost+$serviceCharge;
//            $promotion->plan_paymnet_channel = $request->company;
//            $promotion->plan_paymnet_status = $request->company;
//            $promotion->plan_status = $request->company;

            $promotion->save();
            return $promotion;
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }


    private function getServiceCharge($totalCost){
        $charge = round(($totalCost*15)/100,0,PHP_ROUND_HALF_UP);
        return $charge;
    }

    private function opinionvalidSms($tergetUser){
        $cost = round(($tergetUser*20)/100,0,PHP_ROUND_HALF_UP);
        return $cost;
    }

    private function getSmsCost($totalSms){
        $totalCost = $totalSms*.5;
        return $totalCost;
    }

    private function getEmailCost($totalSms){
        $totalCost = $totalSms*.05;
        return $totalCost;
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
        $futureDate = $currentDate+(60*5);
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
        $futureDate = $currentDate+(60*5);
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
