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

class demoQuestionController extends Controller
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

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try{
            $campaign_id = Session::get('last_campaign_id');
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
                return view('pages.demo-question.create', compact('campaign_detail','question_count'));
            }else{
                return back()->with('error_msg','please select campaign');
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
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
            $success = $this->question->saveQuestion($request);
            $campaign_detail = Campaign::where('id',$request->question_campaign_id)->first();
            return redirect('demo-question-list')->with('success', 'Question Create Successfully!');
        }catch (\Exception $e) {
            dd($e->getMessage());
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
            return view('pages.demo-question.edit', compact('question_detail'));
        }catch (\Exception $e) {
            dd($e->getMessage());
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
            $campaign_id = Session::get('last_campaign_id');
            $question = Question::where('question_campaign_id' ,$campaign_id)
                ->where('id','<>' ,$id)
                ->where('question_position',$request->question_position)
                ->get();
            if(count($question)>0){
                return back()->with('error_msg', 'Duplicate Question Position!');
            }
            $success = $this->question->updateQuestionDetail($request,$id);
            return redirect('/demo-question-list')->with('success', 'Question Update Successfully!');
        }catch (\Exception $e) {
            dd($e->getMessage());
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
            return back()->with('success', 'Question Was Deleted Successfully!');
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function questionCreateType()
    {
        return view('pages.question.index');
    }

    public function discourage(){
        $campaign_id = Session::get('last_campaign_id');
        if (is_array($campaign_id)==false){
            return back()->with('error_msg', 'Question all ready Published or Discourage!');
        }
        $this->question->deleteQuestionByCampaign($campaign_id[0]);
//        $question = Question::where('question_campaign_id' ,$campaign_id);
//        $question->delete();
        session()->forget('last_campaign_category');
        session()->forget('last_campaign_title');
        session()->forget('last_campaign_id');
        return redirect('/question')->with('success', 'Question discourage Successfully!');
    }

    public function publish(){
        $campaign_id = Session::get('last_campaign_id');
        if (is_array($campaign_id)==false){
            return back()->with('error_msg', 'Question all ready Published or Discourage!');
        }
//        return $campaign_id;
        $this->question->publishQuestionByCampaign($campaign_id);
//        $question = Question::where('question_campaign_id' ,$campaign_id)
//            ->update(['question_published_status' => 1,'question_status'=>1]);
        session()->forget('last_campaign_category');
        session()->forget('last_campaign_title');
        session()->forget('last_campaign_id');
        $url = '/campaign-question-list/campaign/'.$campaign_id[0];
        return redirect($url)->with('success', 'Question Publish Successfully!');
    }

    public function demoQuestionCreate(){
        try{
            $campaign_id = Session::get('last_campaign_id');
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
                return view('pages.demo-question.create_modal', compact('campaign_detail','question_count'));
            }else{
                return back()->with('error_msg','please select campaign');
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }
}
