<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\Category;
use App\Model\Campaign;
use Auth;
use App\Repositories\questionRepository;
use App\Model\Question;
use Illuminate\Support\Facades\Session;
use DB;

class questionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(questionRepository $question)
    {
        session()->forget('url');
        Session::push('url','/question');
        $this->question = $question;
    }

    public function index()
    {
        try{
            $user = Auth::user();
            $campaigns = Campaign::where('campaign_requester_id',$user->id)->where('is_conditional_question',0)->orderBy('campaign_name','ASC')->get();
            $campaign_array = array();
            foreach ($campaigns as $campaign){
                array_push($campaign_array,$campaign->id);
            }
            $questions = DB::table('question_tbl')->select('question_tbl.*','campaign_tbl.campaign_name','campaign_tbl.is_conditional_question')
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
            ->whereIn('question_campaign_id',$campaign_array)->orderBy('question_campaign_id')->orderBy('question_campaign_id','DESC')->orderBy('id','DESC')->paginate(15);
//            $questions = array();
            return view('pages.question.question_list', compact('questions','campaigns'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try{
            if (isset($_GET['new_campaign'])){
                session()->forget('last_question');
                session()->forget('question_array');
            }
            $campaign_id = $_GET['campaign_category'];
            if($campaign_id > 0) {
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


//            return $question_count;
                return view('pages.question.create', compact('campaign_detail','question_count'));
            }else{
                return back()->with('error_msg','please select campaign');
            }
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
//            echo '<pre>';
//            print_r($request->all());
//            exit;
            $check_dublicate = DB::table('question_tbl')->where('question_title', 'LIKE', "%$request->question_title%")->where('question_campaign_id',$request->question_campaign_id)->get();
            if(count($check_dublicate)>0){
                return back()->with('error_msg', 'Duplicate Question Create!');
            }


            $success = $this->question->saveQuestion($request);
            $session = $this->question->questionSession($success);

            if($request->save_question=='save_publish'){
//                session()->forget('last_question');
//                session()->forget('question_array');
                return $this->publishQuestion($request->question_campaign_id);
//                return redirect('/publish-question');
            }elseIf($request->save_question=='save_complete'){
                session()->forget('last_question');
                session()->forget('question_array');
                return redirect('/campaign-question-list/campaign/'.$request->question_campaign_id)->with('success', 'Question Save Successfully!');
            }else{
                $campaign_detail = Campaign::where('id',$request->question_campaign_id)->first();
                return redirect('/question/create/?campaign_category='.$request->question_campaign_id);
            }



//            $campaign_detail = Campaign::where('id',$request->question_campaign_id)->first();
//            return redirect('/question/create/?campaign_category='.$request->question_campaign_id);
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }


    public function textQuestionstore(Request $request)
    {
        try{
//            echo '<pre>';
//            print_r($request->all());
//            exit;

            $text_description=$request->input('text_description');

            $final_text_description=nl2br($text_description);

            $all_option_info =explode('<br />', $final_text_description);

            $question_title = isset($all_option_info[0])? trim($all_option_info[0] ): '';
            $question_option_1 = isset($all_option_info[1])? trim($all_option_info[1] ): '';


            if(empty($question_title) || empty($question_option_1)){
//                return redirect()->back()->with('errormessage','Invalid title or option');
                return back()->with('error_msg', 'Invalid title or option!');
            }


            $check_dublicate = DB::table('question_tbl')->where('question_title', 'LIKE', "%$question_title%")->where('question_campaign_id',$request->question_campaign_id)->get();
            if(count($check_dublicate)>0){
                return back()->with('error_msg', 'Duplicate Question Create!');
            }



            $success = $this->question->saveTextQuestion($request);
            $session = $this->question->questionSession($success);

            if($request->save_question=='save_publish'){
//                session()->forget('last_question');
//                session()->forget('question_array');
                return $this->publishQuestion($request->question_campaign_id);
//                return redirect('/publish-question');
            }elseIf($request->save_question=='save_complete'){
                session()->forget('last_question');
                session()->forget('question_array');
                return redirect('/campaign-question-list/campaign/'.$request->question_campaign_id)->with('success', 'Question Save Successfully!');
            }else{
                $campaign_detail = Campaign::where('id',$request->question_campaign_id)->first();
                return redirect('/question/create/?campaign_category='.$request->question_campaign_id);
            }



//            $campaign_detail = Campaign::where('id',$request->question_campaign_id)->first();
//            return redirect('/question/create/?campaign_category='.$request->question_campaign_id);
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try{
            $current_status = $_GET['active'];
            $success = $this->question->activeQuestion($id,$current_status);
            return back()->with('success', 'Question Status Update Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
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
            $question_detail = Question::where('id',$id)->first();
            if($user->id != $question_detail->question_created_by){
                return back()->with('error_msg', 'Invalid Question!');
            }
            $session = $this->question->questionEditSession($id);
//            echo '<pre>';
//            print_r(Session::get('last_question'));
//            print_r(Session::get('question_array'));
//            exit;
            $question_detail = Question::where('id',$id)->first();
            $campaign_detail = Campaign::where('id',$question_detail->question_campaign_id)->first();
            return view('pages.question.edit', compact('question_detail','campaign_detail'));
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
//            echo '<pre>';
//            print_r($request->all());
//            exit;
            $success = $this->question->updateQuestionDetail($request,$id);
            $question_array = Session::get('question_array')== null?0:Session::get('question_array');


            if($request->save_question=='save_publish'){
                session()->forget('last_question');
                session()->forget('question_array');
                return $this->publishQuestion($request->question_campaign_id);
//                return redirect('/publish-question');
            }elseIf($request->save_question=='save_complete'){
                session()->forget('last_question');
                session()->forget('question_array');
                return redirect('/campaign-question-list/campaign/'.$request->question_campaign_id);
            }else{
                $key = array_search($id, $question_array);
                $total_question = count($question_array);
                session()->forget('last_question');
                Session::push('last_question',$question_array[$key]);
                if($total_question == $key+1){
                    return redirect('/question/create/?campaign_category='.$request->question_campaign_id);
                }else{
                    $question_id = $question_array[$key+1];
                    return redirect('/question/'.$question_id.'/edit/');
                    $question_detail = Question::where('id',$question_id)->first();
                    return view('pages.question.edit', compact('question_detail'));
                }
            }




        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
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
            $question = Question::find($id);
            $question->delete();
            \App\Model\Campaign::SurveyPortalCacheClear();
            return back()->with('success', 'Question Was Deleted Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function questionCreateType()
    {
        return view('pages.question.index');
    }

    public function questionCampaign()
    {
        try{
            $user = Auth::user();
            $campaigns = Campaign::where('campaign_requester_id',$user->id)->orderBy('campaign_name','ASC')->get();
            return view('pages.question.campaign', compact('campaigns'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }


    public function questionEdit($id)
    {
        try{
            $user = Auth::user();
            $question_detail = Question::where('id',$id)->first();
            $campaign_detail = Campaign::where('id',$question_detail->question_campaign_id)->first();
            if(isset($question_detail) && $user->id != $question_detail->question_created_by){
                return back()->with('error_msg', 'Invalid Question!');
            }
            return view('pages.question.single_edit', compact('question_detail','campaign_detail'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function questionUpdate(Request $request)
    {
        try{
            $question = Question::where('question_campaign_id' ,$request->question_campaign_id)
                ->where('id','<>' ,$request->question_id)
                ->where('question_position',$request->question_position)
                ->get();
            if(count($question)>0){
                return back()->with('error_msg', 'Duplicate Question Position!');
            }

            $success = $this->question->updateQuestionDetail($request,$request->question_id);
//            return redirect('/question')->with('success', 'Question Update Successfully!');
            return redirect('campaign-question-list/campaign/'.$request->question_campaign_id)->with('success', 'Question Update Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function publishQuestion($campaign_id)
    {
        try{

            $success = $this->question->publishAllQuestion();
            return redirect('/campaign-question-list/campaign/'.$campaign_id)->with('success', 'Question Published Successfully!');

//            return $success;
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }
    public function searchQuestion(Request $request)
    {
        try{

//        return $request->all();
            $user = Auth::user();
            $campaign_detail = Campaign::where('id',$request->campaign_id)->first();

            if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }
//            $user = Auth::user();
            $campaigns = Campaign::where('campaign_requester_id',$user->id)->orderBy('campaign_name','ASC')->get();

            $questions = $this->question->getSelectedQuestionList($request);

            return view('pages.question.question_list_detail', compact('questions','campaigns','campaign_detail'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function campaignQuestion($id){
        try{

            $user = Auth::user();
            $campaign_detail = Campaign::where('id',$id)->first();
            if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }

            $user = Auth::user();
            $campaigns = Campaign::where('campaign_requester_id',$user->id)->orderBy('campaign_name','ASC')->get();
            $questions = $this->question->getCampaignQuestionListByCampaign($id);
            $campaign_id = $id;

            return view('pages.question.campaign_question', compact('questions','campaigns','campaign_id'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function conditionalQuestion()
    {
        try{
            $user = Auth::user();
            $campaigns = Campaign::where('campaign_requester_id',$user->id)->where('is_conditional_question',1)->orderBy('campaign_name','ASC')->get();
            $campaign_array = array();
            foreach ($campaigns as $campaign){
                array_push($campaign_array,$campaign->id);
            }
            $questions = DB::table('question_tbl')->select('question_tbl.*','campaign_tbl.campaign_name','campaign_tbl.is_conditional_question')
                ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                ->whereIn('question_campaign_id',$campaign_array)->orderBy('question_campaign_id')->orderBy('question_campaign_id','DESC')->orderBy('id','DESC')->paginate(15);
//            $questions = array();
            return view('pages.question.conditional_question_list', compact('questions','campaigns'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }


    public function searchConditionalQuestion(Request $request)
        {
            try{

//            return $request->all();
                $user = Auth::user();
                $campaign_detail = Campaign::where('id',$request->campaign_id)->first(); 

                if(isset($campaign_detail) && $user->id != $campaign_detail->campaign_requester_id){
                    return back()->with('error_msg', 'Invalid Campaign!');
                }
                $campaigns = Campaign::where('campaign_requester_id',$user->id)->where('is_conditional_question',1)->orderBy('campaign_name','ASC')->get();

                $questions_data = $this->question->getSelectedConditionalQuestionList($request);
                $questions = $questions_data['questions'];
                $all_content = $questions_data['conditional_question'];
                $all_content_map = $questions_data['conditional_question_map'];


            //    echo '<pre>';
            //    print_r($questions_data['conditional_question_map']);
            // //    dd($questions_data['conditional_question_map']);
            //    exit;


                return view('pages.question.condition_question_list_detail', compact('questions','campaigns','all_content','all_content_map','campaign_detail'));
            }catch (\Exception $e) {
                //dd($e->getMessage());
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return ['status' => false, 'message' => 'Something wrong!!!'];
            }
        }

        public function ajaxGetTreeView(Request $request){

        $id = $request->id;
//        $div_id = $request->div_id;
        $new_div_id = $request->div_id;

            $conditional_question = DB::table('conditional_question_details_tbl')
                ->select( 'conditional_question_details_tbl.*',
                    'question_tbl.id AS original_question_id',
                    'question_tbl.question_campaign_name',
                    'question_tbl.question_title',
                    'question_tbl.question_option_1',
                    'question_tbl.question_option_2',
                    'question_tbl.question_option_3',
                    'question_tbl.question_option_4',
                    'question_tbl.question_option_5',
                    'question_tbl.question_option_6',
                    'question_tbl.question_option_7',
                    'question_tbl.question_option_8',
                    'question_tbl.question_option_9',
                    'question_tbl.question_option_10',
                    'question_tbl.question_option_11'
                );
            $conditional_question = $conditional_question->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id');
            $conditional_question = $conditional_question->where('conditional_question_details_tbl.conditional_question_id',$id)->first();

//    $conditional_question = $conditional_question->orderBy('conditional_question_details_tbl.id','DESC')->paginate(10);
            $question = $conditional_question;


            return view('pages.tree_view',compact('question','new_div_id'));

        }


    public function conditionalQuestionCreate($campaign_id, $question_id)
    {
        try{

            $campaign_info = \DB::table('campaign_tbl')->whereNotIn('campaign_status', array('1','5'))->where('id',$campaign_id)->where('is_conditional_question',1)->first();
            $question_info=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id', '!=', $question_id)->get();
            $selected_question_info=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id',$question_id)->first();

            if(!empty($campaign_info) && !empty($question_info) && !empty($selected_question_info)){

                $data['campaign_info'] = $campaign_info;
                $data['question_info'] = $question_info;
                $data['selected_question_info'] = $selected_question_info;

                $data['campaign_id'] = $campaign_id;
                $data['question_id'] = $question_id;
                return view('pages.question.conditional_question_create',$data);

            }else return redirect()->back()->with('errormessage','You do not permission to allow this as a conditional question.');

        }catch (\Exception $e){
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage','Something wrong happend in Conditional question Upload');
        }

    }

    public function conditionalQuestionStore(Request $request)
    {
        $v = \Validator::make($request->all(), [
            'conditional_question_campaign_id' => 'required',
            'conditional_question_id' => 'required'
        ]);


        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');
                $conditional_question_campaign_id=$request->input('conditional_question_campaign_id');
                $conditional_question_id=$request->input('conditional_question_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$conditional_question_campaign_id)->first();
                $questiin_info =\DB::table('question_tbl')->where('question_campaign_id',$conditional_question_campaign_id)->where('id',$conditional_question_id)->first();


                $data['conditional_question_campaign_id']=$conditional_question_campaign_id;
                $data['conditional_question_id']=$conditional_question_id;

                $data['question_for_option_1']=$request->input('question_for_option_1');
                $data['question_for_option_2']=$request->input('question_for_option_2');
                $data['question_for_option_3']=$request->input('question_for_option_3');
                $data['question_for_option_4']=$request->input('question_for_option_4');
                $data['question_for_option_5']=$request->input('question_for_option_5');
                $data['question_for_option_6']=$request->input('question_for_option_6');
                $data['question_for_option_7']=$request->input('question_for_option_7');
                $data['question_for_option_8']=$request->input('question_for_option_8');
                $data['question_for_option_9']=$request->input('question_for_option_9');
                $data['question_for_option_10']=$request->input('question_for_option_10');
                $data['question_for_option_11']=$request->input('question_for_option_11');
                $data['name_of_option_1']=$questiin_info->question_option_1;
                $data['name_of_option_2']=$questiin_info->question_option_2;
                $data['name_of_option_3']=$questiin_info->question_option_3;
                $data['name_of_option_4']=$questiin_info->question_option_4;
                $data['name_of_option_5']=$questiin_info->question_option_5;
                $data['name_of_option_6']=$questiin_info->question_option_6;
                $data['name_of_option_7']=$questiin_info->question_option_7;
                $data['name_of_option_8']=$questiin_info->question_option_8;
                $data['name_of_option_9']=$questiin_info->question_option_9;
                $data['name_of_option_10']=$questiin_info->question_option_10;
                $data['name_of_option_11']=$questiin_info->question_option_11;

                $data['conditional_question_status']=1;
                $data['question_created_by'] = \Auth::user()->id;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                // $conditional_question_insert=\DB::table('conditional_question_details_tbl')->insert($data);

                $conditional_question_insert = \App\ConditionalQuestionDetails::updateOrCreate(
                    [
                        'conditional_question_id' => $conditional_question_id,
                    ],
                    $data
                );


                if($conditional_question_insert){

                    \App\System::EventLogWrite('insert,conditional_question_details_tbl',json_encode($data));
                    return redirect()->back()->with('message','Conditional Question Created Successfully');

                }else return redirect()->back()->with('errormessage','ConditionalQuestion already created.');

            }catch (\Exception $e){
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Conditional question Upload');
            }
        } else{
            return redirect()->back()->withErrors($v)->withInput();
        }

    }

    public function conditionalQuestionEdit($id, $campaign_id, $question_id)
    {
        try{
            $conditional_question_info = \DB::table('conditional_question_details_tbl')
                ->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id')
                ->where('conditional_question_details_tbl.id',$id)
                ->first();

            /*if(empty($conditional_question_info)){
                return redirect()->back()->with('errormessage','Invalid Info');
            }*/

            $data['campaign_info'] = \DB::table('campaign_tbl')
                ->whereNotIn('campaign_status', array('1','5'))
                ->where('id',$campaign_id)
                ->first();

            if(empty($data['campaign_info'])){
                return redirect()->back()->with('errormessage','You do not permission to allow this as a conditional question.');
            }

            $data['question_info']=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id', '!=', $question_id)->get();
            $data['selected_question_info']=\DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('id',$question_id)->first();
            $data['conditional_question_info'] = $conditional_question_info;
            $data['campaign_id'] = $campaign_id;
            $data['question_id'] = $question_id;
            return view('pages.question.conditional_question_edit',$data);
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }

    }

    public function conditionalQuestionUpdate(Request $request, $id)
    {
        $v = \Validator::make($request->all(), [
            'conditional_question_campaign_id' => 'required',
            'conditional_question_id' => 'required'
        ]);

        if($v->passes()){

            try{

                $now = date('Y-m-d H:i:s');
                $conditional_question_campaign_id=$request->input('conditional_question_campaign_id');
                $conditional_question_id=$request->input('conditional_question_id');

                $campaign_info = \DB::table('campaign_tbl')->where('id',$conditional_question_campaign_id)->first();
                $questiin_info =\DB::table('question_tbl')->where('question_campaign_id',$conditional_question_campaign_id)->where('id',$conditional_question_id)->first();


                $data['conditional_question_campaign_id']=$conditional_question_campaign_id;
                $data['conditional_question_id']=$conditional_question_id;

                $data['question_for_option_1']=$request->input('question_for_option_1');
                $data['question_for_option_2']=$request->input('question_for_option_2');
                $data['question_for_option_3']=$request->input('question_for_option_3');
                $data['question_for_option_4']=$request->input('question_for_option_4');
                $data['question_for_option_5']=$request->input('question_for_option_5');
                $data['question_for_option_6']=$request->input('question_for_option_6');
                $data['question_for_option_7']=$request->input('question_for_option_7');
                $data['question_for_option_8']=$request->input('question_for_option_8');
                $data['question_for_option_9']=$request->input('question_for_option_9');
                $data['question_for_option_10']=$request->input('question_for_option_10');
                $data['question_for_option_11']=$request->input('question_for_option_11');
                $data['name_of_option_1']=$questiin_info->question_option_1;
                $data['name_of_option_2']=$questiin_info->question_option_2;
                $data['name_of_option_3']=$questiin_info->question_option_3;
                $data['name_of_option_4']=$questiin_info->question_option_4;
                $data['name_of_option_5']=$questiin_info->question_option_5;
                $data['name_of_option_6']=$questiin_info->question_option_6;
                $data['name_of_option_7']=$questiin_info->question_option_7;
                $data['name_of_option_8']=$questiin_info->question_option_8;
                $data['name_of_option_9']=$questiin_info->question_option_9;
                $data['name_of_option_10']=$questiin_info->question_option_10;
                $data['name_of_option_11']=$questiin_info->question_option_11;
                $data['question_updated_by'] = \Auth::user()->id;
                $data['updated_at'] = $now;


                $conditional_question_update = \App\ConditionalQuestionDetails::updateOrCreate(
                    [
                        'conditional_question_id' => $conditional_question_id,
                    ],
                    $data
                );

                if($conditional_question_update){

                    \App\System::EventLogWrite('insert,conditional_question_details_tbl',json_encode($data));
                    return redirect()->back()->with('message','Conditional Question Updated Successfully');

                }else return redirect()->back()->with('errormessage','Conditional Question already updated.');

            }catch (\Exception $e){

                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                \App\System::ErrorLogWrite($message);
                return redirect()->back()->with('errormessage','Something wrong happend in Content Update !!');
            }

        }else return redirect()->back()->withErrors($v)->withInput();
    }

    public function ChangePublishStatus($id, $status)
    {
        //check if this questions has any content published or not
        $content_exists =\DB::table('conditional_question_details_tbl')
            ->where('id',$id)
            ->first();

        if($content_exists)
        {
            $now = date('Y-m-d H:i:s');
            if($status=='1'){
                $data['conditional_question_status']='1';
                $data['updated_at']=$now;
            } else{
                $data['conditional_question_status']='0';
                $data['updated_at']=$now;
            }
            $update=\DB::table('conditional_question_details_tbl')->where('id',$id)->update($data);

            if($update) {
//                echo 'Status updated successfully.';
                return back()->with('success', 'Status updated successfully.');
                \App\System::EventLogWrite('update,conditional_question_status|Status updated successfully.',$id);
            } else {
//                echo 'Status did not update.';
                return back()->with('error_msg', 'Status did not update!');
                \App\System::EventLogWrite('update,conditional_question_status|Status did not updated.',$id);
            }
        } else{
            echo 'There is no published content for this questions.';
        }

    }

    public function conditionalQuestionDelete($id)
    {

        $select_question_info =  \DB::table('conditional_question_details_tbl')
            ->where('id',$id)
            ->first();

        if(!empty($select_question_info)){

            $question_answer_info =  \DB::table('question_answer_tbl')->where('answer_question_id', $select_question_info->conditional_question_id)->first();

            if(!empty($question_answer_info)){
                return back()->with('error_msg', 'You have already play this question!');
//                echo 'You have already play this question.';
            }else{

                $delete = \DB::table('conditional_question_details_tbl')
                    ->where('id',$id)
                    ->delete();
                if($delete) {
                    \App\System::EventLogWrite('delete,conditional_question_details_tbl|Content deleted successfully.',$id);
                    return back()->with('success', 'Content deleted successfully');
//                    echo 'Content deleted successfully.';
                } else {
                    \App\System::EventLogWrite('delete,conditional_question_details_tbl|Content did not delete.',$id);
                    return back()->with('error_msg', 'Content did not delete successfully!');
//                    echo 'Content did not delete successfully.';
                }
            }

        }else{

            echo 'You do not have permission';

        }

    }




}
