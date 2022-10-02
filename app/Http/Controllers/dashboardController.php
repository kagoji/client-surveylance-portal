<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Exception;
//use Db;
use Session;
use App\Model\Campaign;
use App\Exports\ExportReport;
use Maatwebsite\Excel\Facades\Excel;
use DB;

class dashboardController extends Controller
{
    public function index(){
//        $user = Auth::user();
//        $campaign = \App\Campaign::where('campaign_requester_id',$user->id)->first();
//        return redirect('/question/campaign/participate/countdown?search_campaign_id='.$campaign->id);






//        try{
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

                // Pai Chart
                $paichartDatas = DB::table('campaign_participate_tbl')->select(DB::raw('count(*) as total'),'participate_campaign_id','campaign_tbl.campaign_name')
                        ->join('campaign_tbl','campaign_tbl.id','campaign_participate_tbl.participate_campaign_id')
                        ->whereIn('participate_campaign_id', $campaign_ids)
                        ->groupBy('participate_campaign_id','campaign_tbl.campaign_name')->get();
//
//              $paichart = array();

                $paichart['label'] = array();
                $paichart['data'] = array();

                foreach ($paichartDatas as $paichartData){
                    array_push($paichart['label'], $paichartData->campaign_name);
                    array_push($paichart['data'], $paichartData->total);
                }

                // Bar Chart


        $date = date("Y-m-d");
        $barchartDatas = DB::table('campaign_participate_tbl')->select(DB::raw('count(*) as total'),'participate_campaign_id','campaign_tbl.campaign_name')
            ->join('campaign_tbl','campaign_tbl.id','campaign_participate_tbl.participate_campaign_id')
            ->whereIn('participate_campaign_id', $campaign_ids)
            ->where('campaign_start_date','<=', $date)
            ->where('campaign_end_date', '>=', $date)
            ->groupBy('participate_campaign_id','campaign_tbl.campaign_name')->get();
//
//              $barchart = array();

        $barchart['label'] = array();
        $barchart['data'] = array();

        foreach ($barchartDatas as $barchartData){
            array_push($barchart['label'], $barchartData->campaign_name);
            array_push($barchart['data'], $barchartData->total);
        }



//                echo '<pre>';
//                print_r($barchartDatas);
//                exit;


            return view('pages.dashboard.dashboard',compact('data','paichart','barchart'));

//        }catch (\Exception $e){
//            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
//            \App\System::ErrorLogWrite($message);
//            return redirect()->back()->with('errormessage','Something wrong happend');
//        }
    }
}
