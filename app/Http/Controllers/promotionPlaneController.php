<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
//use Barryvdh\DomPDF\Facade;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Repositories\Interfaces\campaignRepositoryInterface;
use App\Repositories\Interfaces\promotionRepositoryInterface;
use App\Model\Promotion;
use Illuminate\Support\Facades\Auth;

class promotionPlaneController extends Controller
{
    public function __construct(campaignRepositoryInterface $campaignRepository,promotionRepositoryInterface $promotionRepository)
    {
        $this->campaign = $campaignRepository;
        $this->promotion = $promotionRepository;
    }
    public function index(){
        return view('pages.promotion.index');
    }

    public function broadcast(){
        $campaigns = $this->campaign->getCampaignDropdownList();
//        echo '<pre>';
//        print_r($campaigns);exit;
        $districts = DB::table('districts')->get();
        $professions = DB::table('participate_tbl')->select('participate_designation')->whereNotNull('participate_designation')->groupBy('participate_designation')->get();
        return view('pages.promotion.broadcast',compact('districts','professions','campaigns'));
    }

    public function purchaseOpinion(){
        $campaigns = $this->campaign->getCampaignDropdownList();
        $districts = DB::table('districts')->get();
        $professions = DB::table('participate_tbl')->select('participate_designation')->whereNotNull('participate_designation')->groupBy('participate_designation')->get();
        return view('pages.promotion.purchase_opinion',compact('districts','professions','campaigns'));
    }

    public function viewPromotionPrint($id){
//        $districts = DB::table('districts')->get();
//        $professions = DB::table('participate_tbl')->select('participate_designation')->whereNotNull('participate_designation')->groupBy('participate_designation')->get();
        $user = Auth::user();
        $promotion = Promotion::where('id',$id)->first();
        return view('pages.promotion.print_promotion',compact('user','promotion'));
    }

    public function generatePDF($id)
    {
        $user = Auth::user();
        $promotion = Promotion::where('id',$id)->first();
        return view('pages.promotion.print_promotion_download',compact('user','promotion'));
        $data = [
            'title' => 'Welcome to ItSolutionStuff.com',
            'date' => date('m/d/Y')
        ];



        $pdf_doc = PDF::loadView('pages.promotion.print_promotion_download', compact('data'));
//        $pdf_doc->getDomPDF()->setHttpContext(
//            stream_context_create([
//                'ssl' => [
//                    'allow_self_signed'=> TRUE,
//                    'verify_peer' => FALSE,
//                    'verify_peer_name' => FALSE,
//                ]
//            ])
//        );
        return $pdf_doc->download('test.pdf',compact('user','promotion'));

//        $pdf = App::make('dompdf.wrapper');
//        $pdf = PDF::loadView('pages.promotion.print_promotion', $data);
//        return $pdf->stream();
    }

    public function storePurchaseOpinion(Request $request){
//        echo '<pre>';
//        print_r($request->all());
//        exit;
        $promotion = $this->promotion->savePromotionOpinion($request);

        return redirect('/promotion-view')->with('success', 'Promotion Create Successfully!');
    }
    public function storePurchaseBroadcast(Request $request){
//        echo '<pre>';
//        print_r($request->all());
//        exit;
        $promotion = $this->promotion->savePromotionBroadcast($request);
        return redirect('/promotion-view')->with('success', 'Promotion Create Successfully!');
    }

    public function viewPromotion(){
        $allPromotions = $this->promotion->getAllPromotion();
        return view('pages.promotion.all_promotion',compact('allPromotions'));
    }

    public function promotionDelete($id){
        echo $id;
        try{
            $question = Promotion::find($id);
            $question->delete();
            \App\Model\Campaign::SurveyPortalCacheClear();
            return back()->with('success', 'Promotion Was Deleted Successfully!');
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }
}
