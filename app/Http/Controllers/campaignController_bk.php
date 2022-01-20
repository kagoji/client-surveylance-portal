<?php

namespace App\Http\Controllers;

use App\Model\Campaign;
use App\Repositories\Interfaces\campaignRepositoryInterface;
use Illuminate\Http\Request;
use App\Model\Category;

class campaignControllerBk extends Controller
{
    public function __construct(campaignRepositoryInterface $campaignRepository)
    {
        $this->campaign = $campaignRepository;
    }

    public function campaignList(){
        $campaigns = $this->campaign->getCampaignList();
//        echo '<pre>';
////        print_r($campaigns);
////        exit;
        return view('pages/campaign/campaign',compact('campaigns'));
    }

    public function storeCampaign(Request $request){
        $success = $this->campaign->saveCampaign($request);
        return $success;
    }

    public function campaignCreate(){
        $categorys = Category::where('category_status',1)->get();
        return view('pages/campaign/create',compact('categorys'));
    }

    public function storeCampaignDetail(Request $request){
        $success = $this->campaign->saveCampaign($request);
        return back()->with('success', 'Campaign Create Successfully!');;
    }

    public function campaignEdit($id)
    {
//        return $request->active;
        $categorys = Category::where('category_status',1)->get();
        $campaign = Campaign::where('id',$id)->first();
        return view('pages/campaign/edit',compact('categorys','campaign'));
    }

    public function campaignActive($id,Request $request)
    {
        $success = $this->campaign->activeCampaign($id,$request);
        return back()->with('success', 'Campaign Status Update Successfully!');
    }

    public function campaignDelete($id)
    {
//        return $id;
//        $success = $this->campaign->activeCampaign($id,$request);
        $campaign = Campaign::find($id);
        $campaign->delete();
        return back()->with('success', 'Campaign Delete Successfully!');
    }

    public function updateCampaign(Request $request){
        $success = $this->campaign->updateCampaignDetail($request);
        return back()->with('success', 'Campaign Updated Successfully!');
    }

}
