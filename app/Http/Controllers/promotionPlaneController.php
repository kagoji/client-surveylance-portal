<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class promotionPlaneController extends Controller
{
    public function index(){
        return view('pages.promotion.index');
    }

    public function broadcast(){
        $districts = DB::table('districts')->get();
        $professions = DB::table('participate_tbl')->select('participate_designation')->whereNotNull('participate_designation')->groupBy('participate_designation')->get();
        return view('pages.promotion.broadcast',compact('districts','professions'));
    }

    public function purchaseOpinion(){
        $districts = DB::table('districts')->get();
        $professions = DB::table('participate_tbl')->select('participate_designation')->whereNotNull('participate_designation')->groupBy('participate_designation')->get();
        return view('pages.promotion.purchase_opinion',compact('districts','professions'));
    }

    public function storePurchaseOpinion(Request $request){
//        echo '<pre>';
//        print_r($request->all());
//        exit;
        return back();
    }

    public function viewPromotion(){
        return view('pages.promotion.all_promotion');
    }
}
