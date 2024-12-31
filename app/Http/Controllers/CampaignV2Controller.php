<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use Session;
use App\System;
use App\Model\Utility;
use App\Model\Campaign;
use App\Model\Category;
use App\Model\Postcode;
use App\Model\Question;
use App\Model\CampaignFlow;
use Illuminate\Http\Request;
use App\Repositories\questionRepository;
use App\Http\Requests\CampaginCreateRequest;
use App\Repositories\Interfaces\campaignRepositoryInterface;

class CampaignV2Controller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(campaignRepositoryInterface $campaignRepository,questionRepository $question)
    {
        session()->forget('url');
        Session::push('url','/campaign');
        $this->campaign = $campaignRepository;
        $this->question = $question;

        $this->page_title = \Request::route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     * Campaign List Page
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        try{
            $campaigns = $this->campaign->getCampaignList();

            return view('pages/campaign-v2/campaign',compact('campaigns'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }

    /**
     * campaignCreateType
     * 
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function campaignCreatOptionPage()
    {
        return view('pages/campaign-v2/index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function campaignCreate()
    {
        try{
            $categorys = Category::where('category_status',1)->get();
            $districts = DB::table('districts')->orderBy('district_name')->get();
            $step_name ='Campaign Create';
            return view('pages/campaign-v2/create',compact('categorys','districts','step_name'));
        }catch (\Exception $e) {

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function campaignStore(CampaginCreateRequest $request)
    {
        try{
            $success = $this->campaign->saveCampaign($request);
            return redirect(route('campaign-question-create',$success->id))->with('success', 'Campaign Create Successfully!');
        }catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(route('campaign-build'))->with('error_msg', $e->getMessage());
        }
    }


    /**
     * campaign Question Create
     * 
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function campaignQuestionCreate($campaign_id)
    {
        try{
           
                $user = Auth::user();
                $campaign_detail = Campaign::where('id',$campaign_id)->first();
                if($user->id != $campaign_detail->campaign_requester_id){
                    return back()->with('error_msg', 'Invalid Campaign!');
                }

                $question = Question::where('question_campaign_id',$campaign_id)->get();
                if(count($question)>0){
                    $question_count = count($question);
                }else{
                    $question_count = 0;
                }

                $step_name ='Question Generate';
                return view('pages.campaign-v2.question-add', compact('campaign_detail','question_count','campaign_id','step_name'));
            
        }catch (\Exception $e) {
        
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }

     /**
     * campaign Question Store
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function campaignQuestionStore($campaign_id,Request $request)
    {
        try{

            $check_dublicate = DB::table('question_tbl')->where('question_title', 'LIKE', "%$request->question_title%")->where('question_campaign_id',$request->question_campaign_id)->get();
            if(count($check_dublicate)>0){
                return back()->with('error_msg', 'Duplicate Question Create!');
            }


            $success = $this->question->saveQuestion($request);
            $session = $this->question->questionSession($success);

            if($request->save_question=='save_publish'){
                $this->publishQuestion($request->question_campaign_id);
                return redirect(route('campaign-question-list',$campaign_id))->with('success', 'Question Save & Published Successfully!');
            }elseIf($request->save_question=='save_complete'){
                session()->forget('last_question');
                session()->forget('question_array');
                return redirect(route('campaign-question-list',$campaign_id))->with('success', 'Question Save Successfully!');
            }else{
                $campaign_detail = Campaign::where('id',$request->question_campaign_id)->first();
                return redirect(route('campaign-question-create',$campaign_id))->with('success', 'Question added Successfully!');
            }

        }catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(route('campaign-question-create',$campaign_id));
        }
    }

    /**
     * campaign Question List
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function campaignQuestionList($campaign_id){
        try{

            $user = Auth::user();
            $campaign_detail = Campaign::where('id',$campaign_id)->first();
            if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }

            $user = Auth::user();
            $campaigns = Campaign::where('campaign_requester_id',$user->id)->orderBy('campaign_name','ASC')->get();
            $questions = Question::where('question_campaign_id',$campaign_id)->orderBy('id','DESC')->paginate(20);
            $campaign_id = $campaign_id;
    
            $step_name ='Question List';

            return view('pages.campaign-v2.campaign_question', compact('questions','campaigns','campaign_id','step_name'));

        }catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }

    /**
     *  generate Campaign Desing
     *
     * @param  [int] campaign_id
     * @return [string] campaign_level
     */

     public function generateCampaignDesing($campaign_id,Request $request)
    {
        try{

            #permission
            $user = Auth::user();
            $campaign_detail = Campaign::where('id',$campaign_id)->first();
            if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }

            if(isset($_GET['campaign_level']) && !empty($_GET['campaign_level'])){
                $campaign_level = $_GET['campaign_level'];
                $data['campaign_level']= $campaign_level;
            }
            //$campaign_id = $campaign_id;
            //$campaign_id = 428;
            //$campaign_level = 3;

            #CampaignFLow Check
            $campaign_flow = CampaignFlow::where('conditional_question_campaign_id',$campaign_id)->first();
            if(isset($campaign_flow->id))
                return redirect(route('campaign-build-tree-view',$campaign_id))->with('success', 'Campaign flow already exits!');
            #getAllCampaignQuestion
            $all_question_list = $this->question->getCampaignQuestionListByCampaign($campaign_id);
            #getAllAnsweroption
            $ans_option_list = Utility::getAllAnswertypeOption();

            $data['campaign_id']= $campaign_id;
            
            $data['all_question_list']= $all_question_list;
            $data['ans_option_list']= $ans_option_list;
            $data['step_name']= 'Flow Design';

            return view('pages.campaign-v2.design-campaign',$data);

        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }

    /**
     *  generate Campaign Desing
     *
     * @param  [int] campaign_id
     * @return [string] campaign_level
     */

     public function generateBranchingOption($campaign_id,$question_id,$level,$branch,$option)
     {
        try{
            #getAllCampaignQuestion
            $all_question_list = $this->question->getCampaignQuestionListByCampaign($campaign_id);
            #getQuestionary
            $Questionary = Question::find($question_id);

            $data['all_question_list']= $all_question_list;
            $data['Questionary']= $Questionary;
            $data['campaign_id']= $campaign_id;
            $data['question_id']= $question_id;
            $data['level']= $level;
            $data['branch']= $branch;
            $data['option']= $option;

            return view('pages.campaign-v2.ajax_question_branch',$data);

        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
     }

     /**
     *  design Campaign Flow Submit
     *
     * @param  [int] campaign_id
     * @return [string] campaign_level
     */

     public function designCampaignFlowSubmit($campaign_id,Request $request)
    {
        try{

            //dd($request->all());

            $now = date('Y-m-d H:i:s');
            $campaign_id = $request->campaign_id;
            $campaign_level = $request->campaign_level;
            $levelQuestionSelection = $request->levelQuestionSelection;

            //LevelCheck
            foreach($levelQuestionSelection as $key => $levelQuestion){
                //print_r($levelQuestion);
                #getLevelQuestionID
                $levelQuestion_str = $request->$levelQuestion;
                $levelQuestion_arr = explode('_',$levelQuestion_str);
                $levelQuestion_id = $levelQuestion_arr[0];
                $Questionary = Question::find($levelQuestion_id);
                //print_r($levelQuestion_arr);

                #BrachCheck-Brach-0
                $brach_check_arr = explode('_',$levelQuestion);
                $current_level = $brach_check_arr[2];
                $current_branch = $brach_check_arr[3];
                $current_option = $brach_check_arr[4];
                //dd($brach_check_arr);

                $levelbranchAction = $request->levelbranchAction[$key];
                
                if($request->$levelbranchAction==1){
                    //branchexits
                    //recursive way implement
                 
                    System::CustomLogWritter('eventlog','flow_design_log',"[$key] with branch campaign_id:$campaign_id,current_level:$current_level,branch:$current_branch,levelQuestion_id: $levelQuestion_id,parent_id:0,option:0");
                    CampaignFlow::branchNodeInsert($request,$campaign_id,$current_level,$current_branch,$levelQuestion_id,0,0);
                    

                }else{
                    //no branch Level question Add
                    //CampaignFlow::leafNodeInsert($campaign_id,$current_level,0,$levelQuestion_id);
                    System::CustomLogWritter('eventlog','flow_design_log',"[$key] No branch campaign_id:$campaign_id,current_level:$current_level,branch:0,levelQuestion_id: $levelQuestion_id,parent_id:0,option:0");
                    CampaignFlow::leafNodeInsert($campaign_id,$current_level,0,$levelQuestion_id,0,0);

                }

            }

            return redirect(route('campaign-build-tree-view',$campaign_id))->with('success', 'Campaign flow design completed!');


        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }


    /**
     *  generate Campaign Tree view
     *
     * @param  [int] campaign_id
     * @return [string] campaign_level
     */

     public function generateCampaignTreeview($campaign_id)
     {
        try{

            #permission
            $user = Auth::user();
            $campaign_detail = Campaign::where('id',$campaign_id)->first();
            if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }


            #CampaignFLow Check
            $campaign_flow = CampaignFlow::where('conditional_question_campaign_id',$campaign_id)->first();
            if(!isset($campaign_flow->id))
                return redirect(route('campaign-flow-design',$campaign_id))->with('error_message', 'Please create a design flow');

            $all_questions = DB::table('campaign_flow_question_tbl as cfq')
            ->leftJoin('question_tbl as qd', 'cfq.conditional_question_id', '=', 'qd.id')
            ->select(
                'cfq.*',
                'qd.question_title',
                'qd.question_description',
                'qd.answer_type'
            )
            ->where('cfq.conditional_question_campaign_id',$campaign_id)
            ->orderBy('cfq.conditional_question_level')
            ->orderBy('cfq.conditional_question_child')
            ->get();

            $step_name= 'Q Tree';
        
            return view('pages.campaign-v2.tree-view', compact('all_questions','campaign_id','step_name'));



        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
     }

    /**
     *  generate Campaign Tree view
     *
     * @param  [int] campaign_id
     * @return [string] campaign_level
     */
     public function generateCampaignTreeAjaxview($campaign_id,Request $request){



            $question = DB::table('campaign_flow_question_tbl as cfq')
            ->leftJoin('question_tbl as qd', 'cfq.conditional_question_id', '=', 'qd.id')
            ->select(
                'cfq.*',
                'qd.question_title',
                'qd.question_description',
                'qd.answer_type'
            )
            ->where('cfq.conditional_question_campaign_id',$campaign_id)
            ->where('cfq.conditional_question_id',$request->question_id)
            ->where('cfq.conditional_question_child',$request->option)
            ->where('cfq.conditional_question_parent_id',$request->parent_id)
            ->first();


            return view('pages.campaign-v2.ajax_tree_view',compact('question'));

        }


        /**
     * campaignQuestionEdit
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function campaignQuestionEdit($campaign_id,$question_id)
    {
        try{
            #permission
            $user = Auth::user();
            $campaign_detail = Campaign::where('id',$campaign_id)->first();
            if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }


            $question_detail = Question::where('id',$question_id)->where('question_campaign_id',$campaign_id)->first();
            if(!isset($question_detail->id)){
                return back()->with('error_msg', 'Invalid Question!');
            }

            $session = $this->question->questionEditSession($question_id);

            $question_detail = Question::where('id',$question_id)->first();
            $campaign_detail = Campaign::where('id',$question_detail->question_campaign_id)->first();
            return view('pages.campaign-v2.edit-question', compact('question_detail','campaign_detail','campaign_id','question_id'));


        }catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function campaignQuestionUpdate(Request $request, $campaign_id,$question_id)
    {
        try{

            $success = $this->question->updateQuestionDetail($request,$question_id);
            $question_array = Session::get('question_array')== null?0:Session::get('question_array');


            if($request->save_question=='save_publish'){
                session()->forget('last_question');
                session()->forget('question_array');
                $this->publishQuestion($request->question_campaign_id);
                return redirect(route('campaign-question-list',$campaign_id))->with('success', 'Question Save & Published Successfully!');
            
            }elseIf($request->save_question=='save_complete'){
                session()->forget('last_question');
                session()->forget('question_array');
                return redirect(route('campaign-question-list',$campaign_id))->with('success', 'Question Save Successfully!');
            }else{
                $key = array_search($question_id, $question_array);
                $total_question = count($question_array);
                session()->forget('last_question');
                Session::push('last_question',$question_array[$key]);
                if($total_question == $key+1){
                    return redirect(route('campaign-question-create',$campaign_id));
                }else{
                    $question_id = $question_array[$key+1];
                    return redirect(route('campaign-question-edit',[$campaign_id,$question_id]));
                }
            }

        }catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return back()->with('error_msg', $message);
        }
    }


    /**
     * campaignEditPage
     * 
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function campaignEditPage($campaign_id)
    {

        try{
            $user = Auth::user();
            $categorys = Category::where('category_status',1)->get();
            $campaign = Campaign::where('id',$campaign_id)->first();
            $districts = DB::table('districts')->orderBy('district_name')->get();
            if($user->id != $campaign->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }
            $postcodes = Postcode::all();
            return view('pages/campaign-v2/edit',compact('categorys','campaign','districts','postcodes'));

        }catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(route('campaign'));
        }
    }

    /**
     * campaignUpdateStore
     * 
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function campaignUpdateStore(CampaginCreateRequest $request, $campaign_id)
    {
        try{
        
            $success = $this->campaign->updateCampaignDetail($request);
            return redirect(route('campaign-edit',$campaign_id))->with('success', 'Campaign Updated Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(route('campaign'));
        }
    }

    /**
     * campaignQuestionModal
     * 
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function campaignQuestionModal($campaign_id){

        $demo_question_list = DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->get();
        return view('pages/campaign-v2/question_list_modal',compact('demo_question_list'));
    }


    /**
     * campaignPublishStatusChange
     * 
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function campaignPublishStatusChange($campaign_id,$status)
    {
        try{

            #permission
            $user = Auth::user();
            $campaign_detail = Campaign::where('id',$campaign_id)->first();
            if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }

            $campaign = Campaign::find($campaign_id);
           
            if($status == '1'){
                $campaign->campaign_status = 0;
                $campaign->campaign_published_status = 0;
                
            }else{
                $campaign->campaign_status = 1;
                $campaign->campaign_published_status = 1;
            }

            $campaign->save();
            \App\Model\Campaign::SurveyPortalCacheClear();

            return back()->with('success', 'Campaign Status Update Successfully!');

        }catch (\Exception $e) {
     
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(route('campaign'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        try{
            $user = Auth::user();
            $categorys = Category::where('category_status',1)->get();
            $campaign = Campaign::where('id',$id)->first();
            $districts = DB::table('districts')->orderBy('district_name')->get();
            if($user->id != $campaign->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }
            $postcodes = Postcode::all();
            return view('pages/campaign/edit',compact('categorys','campaign','districts','postcodes'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try{

//            $district = DB::table('districts')->whereIn('id',$request->campaign_zone)->pluck('district_name')->toArray();
//            echo '<pre>';
//            print_r($district);
//            print_r($request->campaign_postcode);
//            print_r(implode(",", $district));
//            exit;





            $validation = $this->campaign->campaignValidation($request);
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
            $success = $this->campaign->updateCampaignDetail($request);
            return redirect('/campaign')->with('success', 'Campaign Updated Successfully!');
            return back()->with('success', 'Campaign Updated Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => $message];
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        try{
            $campaign = Campaign::find($id);
            $campaign->delete();
            if (isset($campaign)){
                $question = Question::where('question_campaign_id',$id)->get();
                if(isset($question) && count($question)>0) {
                    $questionDelete = Question::where('question_campaign_id', $id)->delete();
                }
            }
            \App\Model\Campaign::SurveyPortalCacheClear();
            return back()->with('success', 'Campaign Was Deleted Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function campaignCreateType()
    {
        return view('pages.campaign.index');
    }

    public function storeCampaign(Request $request)
    {
        try{
//            echo '<pre>';
//            print_r($request->all());
//            exit;
            $success = $this->campaign->saveCampaign($request);
            if ($request->demo_question==1){
                session()->forget('last_campaign_id');
                Session::push('last_campaign_id',$success->id);
                $demo_question_list_store = DB::table('demo_question_tbl')->where('question_category',$request->campaign_category)->get();
                $save_question = $this->question->saveBatchQuestion($demo_question_list_store,$success->id,$success->campaign_name);
            }
            return $success;
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }
    public function searchCampaign(Request $request)
    {
        try{
            $campaigns = $this->campaign->getSelectedCampaignList($request);
            return view('pages/campaign/campaign',compact('campaigns'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function demoQuestionModal($id){
//        echo $id;

        $demo_question_list = DB::table('question_tbl')->where('question_campaign_id',$id)->get();


//        echo '<pre>';
//        print_r($demo_question_list);exit; 

        return view('pages/campaign/question_list_modal',compact('demo_question_list'));


    }

    public function getZipCodeByDistrictbk(Request $request)
    {

        try {


            $district_list = [];

            if ($request->district) {
                $district_list = explode(',', $request->district);
            }

            $items = Postcode::whereIn('district_name', $district_list)->get();

            ?>

            <div class="form-group formBox">
                <label class=" col-form-label" for="campaign_postcode"> Police Station </label>
                <div class="formInput">
                    <!--<select name="campaign_postcode[]" id="campaign_postcode"  class="form-control" multiple>


                        <?php /*
                            if(count($items)>0){
                            foreach ($items as $item) { */?>
                                <option value="<?php /*echo $item->postCode; */?>"><?php /*echo ucfirst($item->postOffice).'('.$item->postCode.')'; */?></option>
                        <?php /*}
                            } */?>

                    </select>-->
                    <select name="campaign_postcode[]" class="form-control " id="campaign_postcode" multiple multiselect-search='true' multiselect-select-all='true' multiselect-max-items='1'>
                        <?php
                        if(count($items)>0){
                            foreach ($items as $item) { ?>
                                <option value="<?php echo $item->postCode; ?>"><?php echo ucfirst($item->postOffice).'('.$item->postCode.')'; ?></option>
                            <?php }
                        } ?>
                    </select>
                </div>
            </div>

            <?php


        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function getZipCodeByDistrict(Request $request)
    {

        try {


            $district_list = [];

            if ($request->district) {
                $district_list = explode(',', $request->district);
            }

            $items = Postcode::whereIn('district_name', $district_list)->get();
//            $option_array = array();


         /*   */?><!--

             <?php
/*                        if(count($items)>0){
                            foreach ($items as $item) { */?>
                                <?php /*$ops = '<option value="'.$item->postCode.'">'.ucfirst($item->postOffice).'('.$item->postCode.')</option>';
                                array_push($option_array,$ops);*/?>
                            <?php /*}

                        } */?>

            --><?php
/*
            return $items;*/


            return view('pages/campaign/post_office',compact('items'));


        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
}
