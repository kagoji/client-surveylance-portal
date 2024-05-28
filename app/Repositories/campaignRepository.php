<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/10/2022
 * Time: 1:59 PM
 */

namespace App\Repositories;


use App\Repositories\Interfaces\campaignRepositoryInterface;
use App\Model\Campaign;
use Auth;
use Intervention\Image\Facades\Image;
use Validator;
use DB;
use Illuminate\Support\Facades\File;

class campaignRepository implements campaignRepositoryInterface
{
    public function campaignValidation($request){
//        return $request->all();
        $validator = Validator::make($request->all(), [
            'campaign_title' => 'required',
            'campaign_category' => 'required',
            'campaign_start_date' => 'required',
            'campaign_end_date' => 'required',
            'campaign_num_of_days' => 'required',
            'campaign_total_cost' => 'required',
            'campaign_for' => 'required',
//            'target_user_type' => 'required',
            'campaign_target_user' => 'required',
            'is_login_required' => 'required',
//            'campaign_zone' => 'required',
//            'campaign_image' => 'required',
        ],
            [
                'campaign_title.required' => "Campaign Title is Required",
                'campaign_category.required' => "Campaign Category is Required",
                'campaign_start_date.required' => "Campaign Start Date is Required",
                'campaign_end_date.required' => "Campaign End Date is Required",
                'campaign_num_of_days.required' => "Campaign Num Of Days is Required",
                'campaign_total_cost.required' => "Campaign Total Cost is Required",
                'campaign_for.required' => "Campaign For is Required",
//                'target_user_type.required' => "Target User Type is Required",
                'campaign_target_user.required' => "Campaign Total Target User is Required",
                'is_login_required.required' => "Campaign Login Status is Required",
//                'campaign_zone.required' => "Campaign Zone is Required",
//                'campaign_image.required' => "Campaign Image is Required",

            ]
        );

        return $validator;

    }

    public function saveCampaign($request)
    {
        // TODO: Implement saveCampaign() method.
        try {
            $user = Auth::user();
            if($request->hasFile('campaign_image')) {


                $image = $request->file('campaign_image');
                $hostwithHttp = request()->getSchemeAndHttpHost();
                $fileName = time() . '.' . $image->extension();
                $destinationPath = public_path('/common/campaign_uploads');

                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }           

                $file_path = $hostwithHttp.'/common/campaign_uploads/'.$fileName;
                $img = Image::make($image->path());
                $img->resize(440, 280)->save($destinationPath.'/'.$fileName);


//                $file = $request->file('campaign_image');
//                $fileName = time() . '.' . $file->extension();
//                $hostwithHttp = request()->getSchemeAndHttpHost();
//                $path = '/common/campaign_uploads/';
//                $file_path = $hostwithHttp.'/common/campaign_uploads/'.$fileName;
////        $fileName = time().'.'.$request->dis_file->getClientOriginalName();
//                $file->move(public_path($path), $fileName);
            }
            $file_name = isset($file_path)?$file_path:'';

//            $district = isset($request->campaign_zone)?DB::table('districts')->whereIn('id',$request->campaign_zone)->pluck('district_name')->toArray():'';


            $campaign = new Campaign();
            $campaign->campaign_title = $request->campaign_title;
            $campaign->campaign_name = $request->campaign_title;
            $campaign->campaign_name_slug = $request->campaign_title;
            $campaign->campaign_requester_name = $user->name;
            $campaign->campaign_requester_id = $user->id;
            $campaign->campaign_requester_mobile = $user->user_mobile;
            $campaign->campaign_category = $request->campaign_category;
            $campaign->campaign_create_date = date("Y-m-d");
            $campaign->campaign_start_date = $request->campaign_start_date;
            $campaign->campaign_total_cost = 0;
            $campaign->campaign_total_cost_paid = 0;
            $campaign->campaign_end_date = $request->campaign_end_date;
            $campaign->campaign_num_of_days = $request->campaign_num_of_days;
            $campaign->campaign_total_cost = $request->campaign_total_cost;
            $campaign->campaign_for = $request->campaign_for;
//            $campaign->target_user_type = $request->target_user_type;
            $campaign->target_user_type = 1;
            $campaign->campaign_target_user = $request->campaign_target_user;
            $campaign->campaign_physical_prize = $request->campaign_physical_prize;
//            $campaign->campaign_zone = $request->campaign_zone;
            $campaign->campaign_zone = isset($request->campaign_zone)?implode(",", $request->campaign_zone):'';
            $campaign->campaign_postcode = isset($request->campaign_postcode)?implode(",", $request->campaign_postcode):'';
//            $campaign->campaign_total_num_of_zone = $request->campaign_total_num_of_zone;
            $campaign->campaign_total_num_of_zone = isset($request->campaign_zone)?count($request->campaign_zone):0;
            $campaign->is_conditional_question = isset($request->is_conditional_question)?$request->is_conditional_question:0;
            $campaign->is_paid_campaign = isset($request->is_paid_campaign)?$request->is_paid_campaign:0;
            $campaign->is_hidden_campaign = isset($request->is_hidden_campaign)?$request->is_hidden_campaign:0;
            $campaign->campaign_is_in_general = isset($request->campaign_is_in_general)?$request->campaign_is_in_general:0;
            $campaign->is_kiosk = isset($request->is_kiosk)?$request->is_kiosk:0;
            $campaign->campaign_payment_status = 0;
            $campaign->campaign_published_status = 0;
            $campaign->campaign_status = 0;
            $campaign->language = isset($request->language)?$request->language:'en';
            $campaign->campaign_description = $request->campaign_description;
            $campaign->is_login_required = $request->is_login_required;
            $campaign->campaign_image = $file_name;
            $campaign->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
            return $campaign;
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function getCampaignList(){
        $user = Auth::user();
        $campaign = Campaign::where('campaign_requester_id',$user->id)->orderBy('created_at','DESC')->paginate(15);
        return $campaign;
    }
    public function getCampaignDropdownList(){
            $user = Auth::user();
            $campaign = Campaign::where('campaign_requester_id',$user->id)->orderBy('created_at','DESC')->get();
            return $campaign;
    }

    public function updateCampaignDetail($request)
    {
        // TODO: Implement updateCampaign() method.
        try {
            $user = Auth::user();
            if($request->hasFile('campaign_image')) {
                $image = $request->file('campaign_image');
                $hostwithHttp = request()->getSchemeAndHttpHost();
                $fileName = time() . '.' . $image->extension();
                $destinationPath = public_path('/common/campaign_uploads/');
                $file_path = $hostwithHttp.'/common/campaign_uploads/'.$fileName;
                $img = Image::make($image->path());
                $img->resize(440, 280)->save($destinationPath.'/'.$fileName);
            }
            $file_name = isset($file_path)?$file_path:'';
//            $district = isset($request->campaign_zone)?DB::table('districts')->whereIn('id',$request->campaign_zone)->pluck('district_name')->toArray():'';
//            Post::find(3);
            $campaign = Campaign::find($request->campaign_id);
            $campaign->campaign_title = $request->campaign_title;
            $campaign->campaign_name = $request->campaign_title;
            $campaign->campaign_name_slug = $request->campaign_title;
            $campaign->campaign_requester_name = $user->name;
            $campaign->campaign_requester_id = $user->id;
            $campaign->campaign_requester_mobile = $user->user_mobile;
            $campaign->campaign_category = $request->campaign_category;
            $campaign->campaign_create_date = date("Y-m-d");
            $campaign->campaign_start_date = $request->campaign_start_date;
            $campaign->campaign_total_cost = 0;
            $campaign->campaign_total_cost_paid = 0;
            $campaign->campaign_end_date = $request->campaign_end_date;
            $campaign->campaign_num_of_days = $request->campaign_num_of_days;
            $campaign->campaign_total_cost = $request->campaign_total_cost;
            $campaign->campaign_for = $request->campaign_for;
//            $campaign->target_user_type = $request->target_user_type;
            $campaign->target_user_type = 1;
            $campaign->campaign_target_user = $request->campaign_target_user;
            $campaign->campaign_physical_prize = $request->campaign_physical_prize;
//            $campaign->campaign_zone = $request->campaign_zone;
            $campaign->campaign_zone = $campaign->campaign_zone = isset($request->campaign_zone)?implode(",", $request->campaign_zone):'';
            $campaign->campaign_postcode = $campaign->campaign_postcode = isset($request->campaign_postcode)?implode(",", $request->campaign_postcode):'';
            $campaign->campaign_total_num_of_zone = isset($request->campaign_zone)?count($request->campaign_zone):0;
            $campaign->is_conditional_question = isset($request->is_conditional_question)?$request->is_conditional_question:0;
            $campaign->is_paid_campaign = isset($request->is_paid_campaign)?$request->is_paid_campaign:0;
            $campaign->is_hidden_campaign = isset($request->is_hidden_campaign)?$request->is_hidden_campaign:0;
            $campaign->campaign_is_in_general = isset($request->campaign_is_in_general)?$request->campaign_is_in_general:0;
            $campaign->is_kiosk = isset($request->is_kiosk)?$request->is_kiosk:0;
            $campaign->campaign_payment_status = 0;
//            $campaign->campaign_published_status = 0;
//            $campaign->campaign_status = 0;
            $campaign->language = isset($request->language)?$request->language:'en';
            $campaign->campaign_description = $request->campaign_description;
            $campaign->is_login_required = $request->is_login_required;
            if($request->hasFile('campaign_image')) {
                $campaign->campaign_image = $file_name;
            }
            $campaign->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
            return $campaign;
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function activeCampaign($id,$request){
        if($request->active == 1){
            $campaign = Campaign::find($id);
            $campaign->campaign_status = 0;
            $campaign->campaign_published_status = 0;
            $campaign->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
        }else{
            $campaign = Campaign::find($id);
            $campaign->campaign_status = 1;
            $campaign->campaign_published_status = 1;
            $campaign->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
        }

        return $campaign;
    }
    public function getSelectedCampaignList($request){
        $user = Auth::user();
        $campaign = Campaign::where('campaign_requester_id',$user->id);
        if($request->campaign_status!=null){
            $campaign = $campaign->where('campaign_status',$request->campaign_status);
        }
        $campaign = $campaign->paginate(15);
        return $campaign;
    }

}
