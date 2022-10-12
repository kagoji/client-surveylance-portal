<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class promotionPlaneController extends Controller
{
    public function index(){
        return view('pages.promotion.index');
    }

    public function broadcast(){
        return view('pages.promotion.broadcast');
    }

    public function purchaseOpinion(){
        return view('pages.promotion.purchase_opinion');
    }

    public function storePurchaseOpinion(Request $request){
//        echo '<pre>';
//        print_r($request->all());
//        exit;
        return back();
    }
}
