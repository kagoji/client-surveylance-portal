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
//                $paichart['data'] = [["Task","Hours per Day"],["Work",11],["Eat",2],["Commute",2],["Watch TV",2],["Sleep",7]];
                $paichart['data'] = [["Campaign","Total Count"]];
               
                foreach ($paichartDatas as $paichartData) {
                    // Clean the campaign name by removing '&quot;' or other unwanted entities
                    $campaignName = is_string($paichartData->campaign_name) ? $paichartData->campaign_name : (string)$paichartData->campaign_name;

                    $campaignName = htmlspecialchars($campaignName, ENT_QUOTES, 'UTF-8');
                    $cleanedCampaignName = str_replace('&quot;', '', $campaignName);
                
                    // Prepare the data to be pushed into the 'data' array
                    $data_combind = [$cleanedCampaignName, $paichartData->total];
                    
                    // Push the cleaned campaign name and data into the 'label' and 'data' arrays
                    array_push($paichart['label'], $cleanedCampaignName);
                    array_push($paichart['data'], $data_combind);
                }
                
                //print_r($paichart);
                // Bar Chart


        $date = date("Y-m-d");
        $barchartDatas = DB::table('campaign_participate_tbl')->select(DB::raw('count(*) as total'),'participate_campaign_id','campaign_tbl.campaign_name')
            ->join('campaign_tbl','campaign_tbl.id','campaign_participate_tbl.participate_campaign_id')
            ->whereIn('participate_campaign_id', $campaign_ids)
            //->where('campaign_start_date','<=', $date)
            //->where('campaign_end_date', '>=', $date)
            ->groupBy('participate_campaign_id','campaign_tbl.campaign_name')->get();
//
//              $barchart = array();

        $barchart['label'] = array();
        $barchart['data'] = [];
        $color_array = ['#b87333','silver','gold','blue','green','#e5e4e2'];
        if (count($barchartDatas)>0){
        foreach ($barchartDatas as $barchartData){

            $campaignName = is_string($barchartData->campaign_name) ? $barchartData->campaign_name : (string)$barchartData->campaign_name;

            $campaignName = htmlspecialchars($campaignName, ENT_QUOTES, 'UTF-8');
            $cleanedCampaignName = str_replace('&quot;', '', $campaignName);

            $data_combind = [$cleanedCampaignName,$barchartData->total,$color_array[rand(0,5)]];
            array_push($barchart['label'], $cleanedCampaignName);
            array_push($barchart['data'], $data_combind);


            // $data_combind = [$barchartData->campaign_name,$barchartData->total,$color_array[rand(0,5)]];
            // array_push($barchart['label'], $barchartData->campaign_name);
            // array_push($barchart['data'], $data_combind);
        }}else{
            $barchart['data'] = [['No Data',0,'red']];
        }

        //dd($barchart);

            return view('pages.dashboard.dashboard',compact('data','paichart','barchart'));

//        }catch (\Exception $e){
//            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
//            \App\System::ErrorLogWrite($message);
//            return redirect()->back()->with('errormessage','Something wrong happend');
//        }
    }
}
