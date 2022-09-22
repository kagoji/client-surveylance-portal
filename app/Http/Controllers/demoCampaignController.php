<?php

namespace App\Http\Controllers;

use App\Repositories\questionRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Model\Campaign;
use App\Repositories\Interfaces\campaignRepositoryInterface;
use App\Model\Category;
use App\Model\Question;
//use Session;
use Auth;
use DB;

class demoCampaignController extends Controller
{
    public function __construct(campaignRepositoryInterface $campaignRepository,questionRepository $question)
    {
        session()->forget('url');
        Session::push('url','/campaign');
        $this->campaign = $campaignRepository;
        $this->question = $question;
    }

    public function create(){
//        return view('pages/demo-campaign/demo_question');
        try{
            $categorys = Category::where('category_status',1)->get();
            $select_category = Session::get('campaign_category');
            $current_category = $select_category[0];
            $districts = DB::table('districts')->get();
            return view('pages/demo-campaign/create',compact('categorys','districts','current_category'));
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
            session()->forget('last_campaign_category');
            session()->forget('last_campaign_title');
            session()->forget('last_campaign_id');
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
            $success = $this->campaign->saveCampaign($request);
            Session::push('last_campaign_category',$success->campaign_category);
            Session::push('last_campaign_title',$success->campaign_name);
            Session::push('last_campaign_id',$success->id);


            $campaign_category_id = Session::get('last_campaign_category');
            $demo_question_list_store = DB::table('demo_question_tbl')->where('question_category',$request->campaign_category)->get();
            if(count($demo_question_list_store)==0){
                return redirect('/campaign')->with('error_msg', 'No question found for such type of category!');
            }else{
                $save_question = $this->question->saveBatchQuestion($demo_question_list_store);
                return redirect('/demo-question-list')->with('success', 'Question Added Successfully!');
            }


//            return redirect('/campaign')->with('success', 'Campaign Create Successfully!');
//            return view('pages/demo-campaign/demo_question');
//        return back()->with('success', 'Campaign Create Successfully!');
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function store_questions()
    {
//        echo 'ques';exit;
        try{
            $campaign_category_id = Session::get('last_campaign_category');
            $demo_question_list_store = DB::table('demo_question_tbl')->where('question_category',$campaign_category_id)->get();
            if(count($demo_question_list_store)==0){
                return redirect('/campaign')->with('error_msg', 'No question found for such type of category!');
            }else{
                $save_question = $this->question->saveBatchQuestion($demo_question_list_store);
                return redirect('/demo-question-list')->with('success', 'Question Added Successfully!');
            }

        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function demo_question(){
        $campaign_id = Session::get('last_campaign_id');
        $demo_question_list = Question::where('question_campaign_id',$campaign_id[0])->get();
        return view('pages/demo-campaign/demo_question_list',compact('demo_question_list'));
    }

}
