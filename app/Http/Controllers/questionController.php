<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\Category;
use App\Model\Campaign;
use Auth;
use App\Repositories\questionRepository;
use App\Model\Question;
use Illuminate\Support\Facades\Session;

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
        $user = Auth::user();
        $campaigns = Campaign::where('campaign_requester_id',$user->id)->get();
        $campaign_array = array();
        foreach ($campaigns as $campaign){
            array_push($campaign_array,$campaign->id);
        }
        $questions = Question::whereIn('question_campaign_id',$campaign_array)->orderBy('question_campaign_id')->paginate(25);
        return view('pages.question.question_list', compact('questions','campaigns'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (isset($_GET['new_campaign'])){
            session()->forget('last_question');
            session()->forget('question_array');
        }
       $campaign_id = $_GET['campaign_category'];
       if($campaign_id > 0) {
           $campaign_detail = Campaign::where('id',$campaign_id)->first();
            $question = Question::where('question_campaign_id',$campaign_id)->get();
            if(count($question)>0){
                $question_count = count($question);
            }else{
                $question_count = 0;
           }
//            return $question_count;
           return view('pages.question.create', compact('campaign_detail','question_count'));
       }else{
           return back()->with('error','please select campaign');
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
        $success = $this->question->saveQuestion($request);
        $session = $this->question->questionSession($success);
        $campaign_detail = Campaign::where('id',$request->question_campaign_id)->first();
        return redirect('/question/create/?campaign_category='.$request->question_campaign_id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $current_status = $_GET['active'];
        $success = $this->question->activeQuestion($id,$current_status);
        return back()->with('success', 'Question Status Update Successfully!');;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $session = $this->question->questionEditSession($id);
        $question_detail = Question::where('id',$id)->first();
        return view('pages.question.edit', compact('question_detail'));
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
        $success = $this->question->updateQuestionDetail($request,$id);
        $question_array = Session::get('question_array')== null?0:Session::get('question_array');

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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $question = Question::find($id);
        $question->delete();
        return back()->with('success', 'Question Was Deleted Successfully!');;
    }

    public function questionCreateType()
    {
        return view('pages.question.index');
    }

    public function questionCampaign()
    {
        $user = Auth::user();
        $campaigns = Campaign::where('campaign_requester_id',$user->id)->get();
        return view('pages.question.campaign', compact('campaigns'));
    }

    public function questionEdit($id)
    {
        $user = Auth::user();
        $question_detail = Question::where('id',$id)->first();
        if($user->id != $question_detail->question_created_by){
            return back()->with('error', 'Invalid Question!');
        }
        return view('pages.question.single_edit', compact('question_detail'));
    }

    public function questionUpdate(Request $request)
    {
        $question = Question::where('question_campaign_id' ,$request->question_campaign_id)
            ->where('id','<>' ,$request->question_id)
            ->where('question_position',$request->question_position)
            ->get();
        if(count($question)>0){
            return back()->with('error', 'Duplicate Question Position!');
        }

        $success = $this->question->updateQuestionDetail($request,$request->question_id);
        return redirect('/question')->with('success', 'Question Update Successfully!');
    }

    public function publishQuestion()
    {
        $success = $this->question->publishAllQuestion();
        return $success;
    }
    public function searchQuestion(Request $request)
    {
//        return $request->all();
        $user = Auth::user();
        $campaigns = Campaign::where('campaign_requester_id',$user->id)->get();

        $questions = $this->question->getSelectedQuestionList($request);

        return view('pages.question.question_list', compact('questions','campaigns'));
    }
}
