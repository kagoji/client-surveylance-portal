<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\Campaign;
use App\Repositories\Interfaces\campaignRepositoryInterface;
use App\Model\Category;
use App\Model\Question;
use Session;
use Auth;
use DB;

class demoCampaignController extends Controller
{
    public function __construct(campaignRepositoryInterface $campaignRepository)
    {
        session()->forget('url');
        Session::push('url','/campaign');
        $this->campaign = $campaignRepository;
    }

    public function create(){
//        return view('pages/demo-campaign/demo_question');
        try{
            $categorys = Category::where('category_status',1)->get();
            $districts = DB::table('districts')->get();
            return view('pages/demo-campaign/create',compact('categorys','districts'));
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function store(Request $request)
    {
        try{
            $validation = $this->campaign->campaignValidation($request);
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
            $success = $this->campaign->saveCampaign($request);
//            return redirect('/campaign')->with('success', 'Campaign Create Successfully!');
            return view('pages/demo-campaign/demo_question');
//        return back()->with('success', 'Campaign Create Successfully!');
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

}
