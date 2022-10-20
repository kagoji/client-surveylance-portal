<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
//use Barryvdh\DomPDF\Facade;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Repositories\Interfaces\campaignRepositoryInterface;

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

    public function viewPromotionPrint(){
//        $districts = DB::table('districts')->get();
//        $professions = DB::table('participate_tbl')->select('participate_designation')->whereNotNull('participate_designation')->groupBy('participate_designation')->get();
        return view('pages.promotion.print_promotion');
    }

    public function generatePDF()
    {
        return view('pages.promotion.print_promotion_download');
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
        return $pdf_doc->download('test.pdf');

//        $pdf = App::make('dompdf.wrapper');
//        $pdf = PDF::loadView('pages.promotion.print_promotion', $data);
//        return $pdf->stream();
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
