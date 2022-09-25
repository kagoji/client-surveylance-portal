<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Exception;
use Db;
use Session;
use App\Model\Campaign;
use App\Exports\ExportReport;
use Maatwebsite\Excel\Facades\Excel;

class dashboardController extends Controller
{
    public function index(){
//        $user = Auth::user();
//        $campaign = \App\Campaign::where('campaign_requester_id',$user->id)->first();
//        return redirect('/question/campaign/participate/countdown?search_campaign_id='.$campaign->id);






        try{
            $user = Auth::user();

            $campaign_ids = \App\Campaign::where('campaign_requester_id',$user->id)->pluck('id');
            $data['total_campaign_count'] = count($campaign_ids);

            $data['total_participate'] = count($campaign_ids)>0 ? \App\CampaignParticipate::whereIn('participate_campaign_id', $campaign_ids)->count():0;
            $data['total_individual_participant'] = count($campaign_ids)>0 ? \App\CampaignParticipate::whereIn('participate_campaign_id', $campaign_ids)
                    ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile', '=', Null)
                    ->count():0;
                $data['total_field_participate'] = count($campaign_ids)>0 ? \App\CampaignParticipate::whereIn('participate_campaign_id', $campaign_ids)
                    ->where('campaign_participate_tbl.campaign_participate_mobile', Null)->count():0;

                $data['total_anonymous_participate'] = count($campaign_ids)>0 ? \App\CampaignParticipate::whereIn('participate_campaign_id', $campaign_ids)
                    ->where('campaign_participate_tbl.campaign_participate_mobile', Null)->count():0;

                $data['total_hidden_participate'] = count($campaign_ids)>0 ? \App\CampaignParticipate::whereIn('participate_campaign_id', $campaign_ids)
                    ->where('campaign_participate_tbl.disclose_name', '1')
                    ->count():0;

                $data['total_valid_participate'] = count($campaign_ids)>0 ? \App\CampaignParticipate::whereIn('participate_campaign_id', $campaign_ids)
                    ->where('campaign_participate_tbl.campaign_participate_mobile', '!=', Null)
                    ->count():0;



            return view('pages.dashboard.dashboard',$data);

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend');
        }
    }
}
