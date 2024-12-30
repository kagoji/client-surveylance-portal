<?php

namespace App\Http\Controllers;

use App\System;
use Hamcrest\Util;
use App\Model\Utility;
use App\Model\Question;
use App\Model\CampaignFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\questionRepositoryInterface;

class DesignCampaignController extends Controller
{
    protected $questionRepository;
    public function __construct(QuestionRepositoryInterface $questionRepository,Request $request)
    {
        $this->questionRepository = $questionRepository;
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     *  generate Campaign Desing
     *
     * @param  [int] campaign_id
     * @return [string] campaign_level
     */

     public function generateCampaignDesing(Request $request)
    {
        try{
            $campaign_id = 428;
            $campaign_level = 3;

            #getAllCampaignQuestion
            $all_question_list = $this->questionRepository->getCampaignQuestionListByCampaign($campaign_id);
            #getAllAnsweroption
            $ans_option_list = Utility::getAllAnswertypeOption();

            $data['campaign_id']= $campaign_id;
            $data['campaign_level']= $campaign_level;
            $data['all_question_list']= $all_question_list;
            $data['ans_option_list']= $ans_option_list;

            return view('pages.question.design-campaign',$data);

        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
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
            $all_question_list = $this->questionRepository->getCampaignQuestionListByCampaign($campaign_id);
            #getQuestionary
            $Questionary = Question::find($question_id);

            $data['all_question_list']= $all_question_list;
            $data['Questionary']= $Questionary;
            $data['campaign_id']= $campaign_id;
            $data['question_id']= $question_id;
            $data['level']= $level;
            $data['branch']= $branch;
            $data['option']= $option;

            return view('pages.question.ajax_question_branch',$data);

        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
     }

    /**
     *  design Campaign Flow Submit
     *
     * @param  [int] campaign_id
     * @return [string] campaign_level
     */

     public function designCampaignFlowSubmit(Request $request)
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

            return redirect('/campaign-designing-by-question')->with('success', 'Campaign flow design completed!');


        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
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
        
            return view('pages.question.tree-v3', compact('all_questions','campaign_id'));



        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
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


            return view('pages.question.ajax_tree_view',compact('question'));

    }

    

}
