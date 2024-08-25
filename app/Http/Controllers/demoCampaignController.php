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
            // return back()->with('success', 'Your message has been sent successfully!');
            $validation = $this->campaign->campaignValidation($request);
            
            if($validation->fails()){
                // return back()->withErrors($validation)->with('error_msg', 'Campaign not save!')->withInput();
                return back()->withErrors($validation)->withInput();
            }

            session()->forget('last_campaign_category');
            session()->forget('last_campaign_title');
            session()->forget('last_campaign_id');

            $success = $this->campaign->saveCampaign($request);
            Session::push('last_campaign_category',$success->campaign_category);
            Session::push('last_campaign_title',$success->campaign_name);
            Session::push('last_campaign_id',$success->id);


            $campaign_category_id = Session::get('last_campaign_category');
            $campaign_name = Session::get('last_campaign_title');
            $demo_question_list_store = DB::table('demo_question_tbl')->where('question_category',$request->campaign_category)->where('question_status',1)->get();
            if(count($demo_question_list_store)==0){
                return redirect('/campaign')->with('error_msg', 'No question found for such type of category!');
            }else{
                $save_question = $this->question->saveBatchQuestion($demo_question_list_store,$success->id,$success->campaign_name);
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
        if (session()->has('last_campaign_id')){
            $campaign_id = Session::get('last_campaign_id');
            $demo_question_list = Question::where('question_campaign_id',$campaign_id[0])->get();
        }else{
            $demo_question_list = array();
        }

        return view('pages/demo-campaign/demo_question_list',compact('demo_question_list'));
    }

    public function demoCampaignModal(){
        $categories = DB::select(DB::raw("SELECT category_tbl.*,(SELECT COUNT(*) FROM demo_question_tbl
                      WHERE demo_question_tbl.question_category = category_tbl.id) AS TOTAL FROM category_tbl"));

        return view('pages/demo-campaign/campaign_modal',compact('categories')); 
    }


    public function demoQuestionModal($id){
        $demo_question_list = DB::table('demo_question_tbl')->where('question_category',$id)->get();
        return view('pages/survey/demo_question_list_modal',compact('demo_question_list'));
        if(count($demo_question_list)>0) {
            $data = '<div class="signUpWrap createSurveyWrap">
                <div class="container">
                    <div class="createSurveyTop" style="margin-bottom: 20px">
                        <h4 class="text-center">Question List</h4>                        
                    </div>
                    <div class="row createSurveyRow">';
            foreach ($demo_question_list as $key => $demo_question) {
                $data .= '<div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol">
                                <div class="createSurveySingleItem mb-2">
                                    <div class="itemInner">                                        
                                        <div class="itemInfo">';

                $data .= '<h5><b>' . ($key + 1) . '</b>' . '. ' . $demo_question->question_title . '</h5>';
                if ($demo_question->answer_type == "mcq") {
                    for ($i = 11; $i >= 1; $i--) {
                        $options = "question_option_" . $i;
                        if (isset($demo_question->$options) && !empty($demo_question->$options)) {
                            $data .= '    <input type = "radio"  name = "question_' . $demo_question->id . '" >
                          <label for="" >' . $demo_question->$options . '</label ><br >';
                        }
                    }
                }
                if ($demo_question->answer_type == "matrix") {
                    for ($i = 11; $i >= 1; $i--) {
                        $options = "question_option_" . $i;
                        if (isset($demo_question->$options) && !empty($demo_question->$options)) {
                            $data .= '    <input type = "checkbox"  name = "question_' . $demo_question->id . '" >
                          <label for="" >' . $demo_question->$options . '</label ><br >';
                        }
                    }
                }

                if ($demo_question->answer_type == "dropdown") {
                    $data .= '<select class="form-control" id="cars" name="cars">
                            <option value="">Select One</option>';
                    for ($i = 11; $i >= 1; $i--) {
                        $options = "question_option_" . $i;
                        if (isset($demo_question->$options) && !empty($demo_question->$options)) {
                            $data .= '<option value="' . $demo_question->$options . '_' . $i . '">' . $demo_question->$options . '</option>';
                        }
                    }
                    $data .= '</select>';
                }
                if ($demo_question->answer_type == "rating") {

                }

                $data .= '</div>
                         </div>
                            </div>
                                </div>';
            }

            $data .= '</div>
                <div class="row mt-4">
                    <div class="col-md-6 col-sm-6 col-xs-12 createSurveyCol inh-background pt-5">
                            <div class="card">
                                <button style=" display: inline-block;width: 100%;" onclick="createCampaign('.$id.')" class="custom-btn">Choose as a campaign</button>
                            </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12 createSurveyCol inh-background pt-5">
                            <div class="card">
                                <button style=" display: inline-block;width: 100%;" type="button" class="custom-btn" data-dismiss="modal" aria-label="Close">Close</button>
                            </div>
                    </div>
                    </div>
                </div>
            </div>';
        }else{
            $data = '<div class="signUpWrap createSurveyWrap">
                <div class="container">
                    <div class="createSurveyTop">
                        <h4 class="text-center">Question List</h4>                        
                    </div>
                    <div class="row createSurveyRow">';
            $data .= '<div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol">
                                <div class="createSurveySingleItem mb-2">
                                    <div class="itemInner">                                        
                                        <div class="itemInfo"><h1>No Question Available</h1>';

            $data .= '</div>
                         </div>
                            </div>
                                </div>';

            $data .= '</div>
                    
                </div>
            </div>';
        }
        return $data;
    }

}
