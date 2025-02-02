<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/17/2022
 * Time: 4:08 PM
 */

namespace App\Repositories;
use DB;
use Auth;
use Request;
use Exception;
use App\System;
//use App\Repositories\Request;
use App\Model\Campaign;
use App\Model\Question;
use App\Model\CampaignFlow;
use Illuminate\Support\Facades\Session;
use App\Repositories\Interfaces\questionRepositoryInterface;


class questionRepository implements questionRepositoryInterface
{

    /*public function questionValidation($request){
//        return $request->all();
        $validator = Validator::make($request->all(), [
            'question_title' => 'required',
        ],
            [
                'campaign_title.required' => "Campaign Title is Required",
                'campaign_category.required' => "Campaign Category is Required",
            ]
        );

        return $validator;

    }*/
    public function saveQuestion($request)
    {
        // TODO: Implement saveCampaign() method.
        try {
            $user = Auth::user();
            $question_srl = $this->getQuestionPosition($request->question_campaign_id);
            $ques_position = count($question_srl)>0?$question_srl[0]:$request->question_position;
            if($request->hasFile('question_image')) {
                $file = $request->file('question_image');
                $fileName = time() . '.' . $file->extension();
                $path = '/common/question_uploads/';
                $hostwithHttp = request()->getSchemeAndHttpHost();
                $new_file = $hostwithHttp.'/common/question_uploads/'.$fileName;
//        $fileName = time().'.'.$request->dis_file->getClientOriginalName();
                $file->move(public_path($path), $fileName);
            }
            $file_name = isset($new_file)?$new_file:'';

            
            if ($request->answer_type=='checkbox'){
                $answerType = 'mcq';
                $questionType = 'multi';
            }else{
                $answerType = $request->answer_type;
                $questionType = 'single';
            }

            #Questioninsert
            $question = new Question();
            $question->question_campaign_name = $request->question_campaign_name;
            $question->question_campaign_id = $request->question_campaign_id;
            $question->question_type = $questionType;
            $question->answer_type = $answerType;
            $question->question_title = $request->question_title;
            $question->question_points = $request->question_points;
            $question->question_position = $ques_position;
            for ($op = 1; $op <= 11; $op++) {

                $options = 'question_option_'.$op;
                $options_image = 'question_option_'.$op.'_image';
                #Image_option_check
                if($request->hasFile($options_image)) {
                    $question->$options_image = $this->imageUpload($request,$options_image);
                }
                #option_check
                if (isset($request->$options) && !empty($request->$options)) {
                    $question->$options =$request->$options;
                }
            }
            $question->is_nps = isset($request->is_nps)?$request->is_nps:0;
            $question->is_ces = isset($request->is_ces)?$request->is_ces:0;
            $question->is_csat = isset($request->is_csat)?$request->is_csat:0;
            $question->question_image = $file_name;
            $question->question_created_by = $user->id;
            $question->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
            return $question;
        } catch (Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return false;
        }
    }


    public function saveTextQuestion($request)
    {
        // TODO: Implement saveCampaign() method.
        try {
            $now = date('Y-m-d H:i:s');
            $user = Auth::user();
            $question_srl = $this->getQuestionPosition($request->question_campaign_id);
            $ques_position = count($question_srl)>0?$question_srl[0]:$request->question_position;



            if ($request->answer_type=='checkbox'){
                $answerType = 'mcq';
                $questionType = 'multi';
            }else{
                $answerType = $request->answer_type;
                $questionType = 'single';
            }

//            echo $answerType . $questionType;exit;


//            return $question_option_1_image;


            $text_description=$request->input('text_description');

            $final_text_description=nl2br($text_description);

            $all_option_info =explode('<br />', $final_text_description);

            $question_title = isset($all_option_info[0])? trim($all_option_info[0] ): '';
            $question_option_1 = isset($all_option_info[1])? trim($all_option_info[1] ): '';
            $question_option_2 = isset($all_option_info[2])? trim($all_option_info[2] ): '';
            $question_option_3 = isset($all_option_info[3])? trim($all_option_info[3] ): '';
            $question_option_4 = isset($all_option_info[4])? trim($all_option_info[4] ): '';
            $question_option_5 = isset($all_option_info[5])? trim($all_option_info[5] ): '';
            $question_option_6 = isset($all_option_info[6])? trim($all_option_info[6] ): '';
            $question_option_7 = isset($all_option_info[7])? trim($all_option_info[7] ): '';
            $question_option_8 = isset($all_option_info[8])? trim($all_option_info[8] ): '';
            $question_option_9 = isset($all_option_info[9])? trim($all_option_info[9] ): '';
            $question_option_10 = isset($all_option_info[10])? trim($all_option_info[10]) : '';
            $question_option_11 = isset($all_option_info[11])? trim($all_option_info[11]) : '';

            if(empty($question_title) || empty($question_option_1)){
                return redirect()->back()->with('errormessage','Invalid title or option');
            }



            $question = new Question();
            $question->question_campaign_name = $request->question_campaign_name;
            $question->question_campaign_id = $request->question_campaign_id;
            $question->question_type = $questionType;
            $question->answer_type = $answerType;
            $question->question_title = $question_title;
            $question->question_points = $request->question_points;
            $question->question_position = $ques_position;
            $question->question_option_1 = $question_option_1;
            $question->question_option_2 = $question_option_2;
            $question->question_option_3 = $question_option_3;
            $question->question_option_4 = $question_option_4;
            $question->question_option_5 = $question_option_5;
            $question->question_option_6 = $question_option_6;
            $question->question_option_7 = $question_option_7;
            $question->question_option_8 = $question_option_8;
            $question->question_option_9 = $question_option_9;
            $question->question_option_10 = $question_option_10;
            $question->question_option_11 = $question_option_11;
            $question->is_nps = isset($request->is_nps)?$request->is_nps:0;
            $question->is_ces = isset($request->is_ces)?$request->is_ces:0;
            $question->is_csat = isset($request->is_csat)?$request->is_csat:0;
            $question->question_created_by = $user->id;
            $question->question_updated_by = $user->id;
            $question->created_at =$now;
            $question->updated_at = $now;
            $question->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
            return $question;
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    private function imageUpload($request,$file_name){
//        return $request->file('question_option_1_image');
        if($request->hasFile($file_name)) {
            $random = rand(1,99);
            $file = $request->file($file_name);
            $fileName = $random.time() . '.' . $file->extension();
            $path = '/common/question_uploads/';
            $hostwithHttp = request()->getSchemeAndHttpHost();
            $new_file = $hostwithHttp.'/common/question_uploads/'.$fileName;
//        $fileName = time().'.'.$request->dis_file->getClientOriginalName();
            $file->move(public_path($path), $fileName);
        }
        return isset($new_file)?$new_file:'';
//        $currentURL = Request::root();
//        return $file_name = isset($new_file)?$currentURL.'/'.$new_file:'';
    }

    public function getQuestionPosition($campaign_id){
        $question = Question::where('question_campaign_id',$campaign_id)->get();
        $total_question = count($question);
        $ques_array = array();
        for($i=1;$i<$total_question+1;$i++){
            $getPosition = Question::where('question_campaign_id',$campaign_id)->where('question_position',$i)->get();
            if(count($getPosition)>0){
                continue;
            }
            array_push($ques_array,$i);
        }
        return $ques_array;

    }

    public function updateQuestionDetail($request,$id){
        try {
            $user = Auth::user();
            if($request->hasFile('question_image')) {
                $file = $request->file('question_image');
                $fileName = time() . '.' . $file->extension();
                $path = '/common/question_uploads/';
                $hostwithHttp = request()->getSchemeAndHttpHost();
                $new_file = $hostwithHttp.'/common/question_uploads/'.$fileName;
//        $fileName = time().'.'.$request->dis_file->getClientOriginalName();
                $file->move(public_path($path), $fileName);
            }
            $file_name = isset($new_file)?$new_file:'';

 

            if ($request->answer_type=='checkbox'){
                $answerType = 'mcq';
                $questionType = 'multi';
            }else{
                $answerType = $request->answer_type;
                $questionType = 'single';
            }

    
            $question = Question::find($id);
            $question->question_campaign_name = $request->question_campaign_name;
            $question->question_campaign_id = $request->question_campaign_id;
            $question->question_type = $questionType;
            $question->answer_type = $answerType;
            $question->question_title = $request->question_title;
            $question->question_points = $request->question_points;
            $question->question_position = $request->question_position;

            for ($op = 1; $op <= 11; $op++) {

                $options = 'question_option_'.$op;
                $options_image = 'question_option_'.$op.'_image';
                #Image_option_check
                if($request->hasFile($options_image)) {
                    $question->$options_image = $this->imageUpload($request,$options_image);
                }
                #option_check
                if (isset($request->$options) && !empty($request->$options)) {
                    $question->$options =$request->$options;
                }else{
                    if(isset($question->$options) && !empty($question->$options)){
                        $question->$options ="";
                    }
                }
            }
                                               
            $question->is_nps = $request->is_nps ?? 0;
            $question->is_ces = $request->is_ces ?? 0;
            $question->is_csat = $request->is_csat ?? 0;

            if($request->hasFile('question_image')) {
                $question->question_image = $file_name;
            }
            $question->question_updated_by = $user->id;
            $question->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
            return $question;
        } catch (Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return false;
        }
    }

    public function questionSession($success){
        session()->forget('last_question');
        Session::push('last_question',$success->id);
        Session::push('question_array',$success->id);
    }

    public function questionEditSession($id){
        $question_array = Session::get('question_array')== null?0:Session::get('question_array');
        $last_question = Session::get('last_question')== null?0:Session::get('last_question');

        if(is_array($question_array)){
            $key = array_search($id, $question_array);

            if($key!=0){
                session()->forget('last_question');
                Session::push('last_question',$question_array[$key-1]);
            }
        }
        
    }

    public function activeQuestion($id,$current_status){
        if($current_status == 1){
            $question = Question::find($id);
            $question->question_published_status = 0;
            $question->question_status = 0;
            $question->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
        }else{
            $question = Question::find($id);
            $question->question_published_status = 1;
            $question->question_status = 1;
            $question->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
        }
        return $question;
    }

    public function publishAllQuestion(){
        $question_array = Session::get('question_array')== null?0:Session::get('question_array');
        if($question_array != null){
            $question = Question::whereIn('id', $question_array)->update(['question_published_status' => 1,'question_status'=>1]);
            session()->forget('last_question');
            session()->forget('question_array');
            \App\Model\Campaign::SurveyPortalCacheClear();
            return $question;
        }else{
            $question = null;
        }
    }

    public function getSelectedQuestionList($request){

        $user = Auth::user();
        $campaigns = Campaign::where('campaign_requester_id',$user->id)->get();
        $campaign_array = array();
        foreach ($campaigns as $campaign){
            array_push($campaign_array,$campaign->id);
        }

        $questions = DB::table('question_tbl')->select('question_tbl.*','campaign_tbl.campaign_name','campaign_tbl.is_conditional_question','campaign_tbl.id as campaign_id');
        $questions = $questions->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id');
        if($request->campaign_id != null){
            $questions = $questions->where('question_campaign_id',$request->campaign_id);
        }if($request->campaign_id == null){
            $questions = $questions->whereIn('question_campaign_id',$campaign_array);
        }if($request->question_published_status!=null){
            $questions = $questions->where('question_published_status',$request->question_published_status);
        }
        $questions = $questions->orderBy('question_campaign_id')->orderBy('id','ASC')->paginate(10)->withQueryString();
        return $questions;
    }


    public function getSelectedConditionalQuestionList($request){

        $user = Auth::user();
        $campaigns = Campaign::where('campaign_requester_id',$user->id)->where('is_conditional_question',1)->get();
        $campaign_array = array();
        foreach ($campaigns as $campaign){
            array_push($campaign_array,$campaign->id);
        }

        $questions = DB::table('question_tbl')->select('question_tbl.*','campaign_tbl.campaign_name','campaign_tbl.is_conditional_question','campaign_tbl.id as campaign_id');
        $questions = $questions->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id');
        if($request->campaign_id != null){
            $questions = $questions->where('question_campaign_id',$request->campaign_id);
        }if($request->campaign_id == null){
            $questions = $questions->whereIn('question_campaign_id',$campaign_array);
        }if($request->question_published_status!=null){
            $questions = $questions->where('question_published_status',$request->question_published_status);
        }
        $questions = $questions->orderBy('question_campaign_id')->orderBy('id','ASC')->paginate(10)->withQueryString();
//        return $questions;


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
        if($request->campaign_id != null){
            $conditional_question = $conditional_question->where('conditional_question_details_tbl.conditional_question_campaign_id',$request->campaign_id);
        }if($request->campaign_id == null){
            $conditional_question = $conditional_question->whereIn('conditional_question_details_tbl.conditional_question_campaign_id',$campaign_array);
        }if($request->question_published_status!=null){
            $conditional_question = $conditional_question->where('conditional_question_details_tbl.conditional_question_status',$request->question_published_status);
        }
        $conditional_question = $conditional_question->orderBy('conditional_question_details_tbl.id','DESC')->paginate(10);


        $conditional_question_map = DB::table('conditional_question_details_tbl')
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
        $conditional_question_map = $conditional_question_map->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id');
        if($request->campaign_id != null){
            $conditional_question_map = $conditional_question_map->where('conditional_question_details_tbl.conditional_question_campaign_id',$request->campaign_id);
        }if($request->campaign_id == null){
            $conditional_question_map = $conditional_question_map->whereIn('conditional_question_details_tbl.conditional_question_campaign_id',$campaign_array);
        }if($request->question_published_status!=null){
            $conditional_question_map = $conditional_question_map->where('conditional_question_details_tbl.conditional_question_status',$request->question_published_status);
        }
        $conditional_question_map = $conditional_question_map->orderBy('conditional_question_details_tbl.id','ASC')->limit(1)->get()->toArray();


        $data['questions'] = $questions;
        $data['conditional_question'] = $conditional_question;
        $data['conditional_question_map'] = $conditional_question_map ? (array) $conditional_question_map : [];
        // $data['conditional_question_map'] = $conditional_question_map;


        return $data;


    }
    public function getCampaignQuestionListByCampaign($campaign){
            $questions = Question::where('question_campaign_id',$campaign)->orderBy('id','DESC')->where('question_published_status',1)->get();
            return $questions;
    }

    public function saveBatchQuestion($question_list,$campaign_id,$campaign_name){
        $user = Auth::user();
//        $campaign_name = Session::get('last_campaign_title');
//        $campaign_id = Session::get('last_campaign_id');

        foreach ($question_list as $key=>$questions) {

//            $question = $questions->question_type;
            $question = new Question();
            $question->question_campaign_name = $campaign_name??'demo campaign';
            $question->question_campaign_id = $campaign_id??0;
            $question->question_type = $questions->question_type??'';
            $question->answer_type = $questions->answer_type??'';
            $question->question_title = $questions->question_title??'';
            $question->question_points = 0;
            $question->question_position = $key+1;
            $question->question_option_1 = isset($questions->question_option_1) ? $questions->question_option_1 : '';
            $question->question_option_2 = isset($questions->question_option_2) ? $questions->question_option_2 : '';
            $question->question_option_3 = isset($questions->question_option_3) ? $questions->question_option_3 : '';
            $question->question_option_4 = isset($questions->question_option_4) ? $questions->question_option_4 : '';
            $question->question_option_5 = isset($questions->question_option_5) ? $questions->question_option_5 : '';
            $question->question_option_6 = isset($questions->question_option_6) ? $questions->question_option_6 : '';
            $question->question_option_7 = isset($questions->question_option_7) ? $questions->question_option_7 : '';
            $question->question_option_8 = isset($questions->question_option_8) ? $questions->question_option_8 : '';
            $question->question_option_9 = isset($questions->question_option_9) ? $questions->question_option_9 : '';
            $question->question_option_10 = isset($questions->question_option_10) ? $questions->question_option_10 : '';
            $question->question_option_11 = isset($questions->question_option_11) ? $questions->question_option_11 : '';
            $question->is_nps = 0;
            $question->is_ces = 0;
            $question->is_csat = 0;
            $question->question_image = '';
            $question->question_created_by = $user->id;
            $question->save();
            \App\Model\Campaign::SurveyPortalCacheClear();
        }
        return $question;

    }

    public function importBatchQuestionFromTempalte($campaign_id,$question_category){
       
        $campaign = Campaign::find($campaign_id);

        DB::table('question_tbl')->insertUsing(
            [
              
                'question_title',
                'question_type',
                'answer_type',
                'question_campaign_name',
                'question_campaign_id',
                'question_position',
                'question_special',
                'question_option_1',
                'question_option_1_image',
                'question_option_2',
                'question_option_2_image',
                'question_option_3',
                'question_option_3_image',
                'question_option_4',
                'question_option_4_image',
                'question_option_5',
                'question_option_5_image',
                'question_option_6',
                'question_option_6_image',
                'question_option_7',
                'question_option_7_image',
                'question_option_8',
                'question_option_8_image',
                'question_option_9',
                'question_option_9_image',
                'question_option_10',
                'question_option_10_image',
                'question_option_11',
                'question_option_11_image',
                'question_description',
                'question_image',
                'question_published_status',
                'question_status',
                'question_created_by',
                'question_updated_by',
                'created_at',
                'updated_at',
            ],
            DB::table('demo_question_tbl')
                ->selectRaw('
                    question_title,
                    question_type,
                    answer_type,
                    ? AS question_campaign_name,
                    ? AS question_campaign_id,
                    0 AS question_position,
                    NULL AS question_special,
                    question_option_1,
                    question_option_1_image,
                    question_option_2,
                    question_option_2_image,
                    question_option_3,
                    question_option_3_image,
                    question_option_4,
                    question_option_4_image,
                    question_option_5,
                    question_option_5_image,
                    question_option_6,
                    question_option_6_image,
                    question_option_7,
                    question_option_7_image,
                    question_option_8,
                    question_option_8_image,
                    question_option_9,
                    question_option_9_image,
                    question_option_10,
                    question_option_10_image,
                    question_option_11,
                    question_option_11_image,
                    question_description,
                    question_image,
                    1,
                    1,
                    ? AS question_created_by,
                    ? AS question_updated_by,
                    created_at,
                    updated_at
                ', [$campaign->campaign_name, $campaign->id,Auth::user()->id,Auth::user()->id]) // Passing values as bindings
                ->where('question_category', $question_category)
        );

        return true;

    }

    public function deleteQuestionByCampaign($campaign_id){
        $question = Question::where('question_campaign_id' ,$campaign_id);
        $question->delete();
        \App\Model\Campaign::SurveyPortalCacheClear();
    }

    public function publishQuestionByCampaign($campaign_id){
        $question = Question::where('question_campaign_id' ,$campaign_id)
            ->update(['question_published_status' => 1,'question_status'=>1]);
        \App\Model\Campaign::SurveyPortalCacheClear();
    }

    public function importCampaignFlow($campaign_id){
        try {

            System::CustomLogWritter('eventlog','campaign_flow_import',"Campaign: $campaign_id | Import Start");

            $import_campaign_list = DB::table('campaign_tbl as cp')
                ->leftJoin('campaign_flow_question_tbl as cf', 'cp.id', '=', 'cf.conditional_question_campaign_id')
                //->where('cp.campaign_status', 1)
                ->where('cp.id', $campaign_id)
                ->where('cf.conditional_question_campaign_id', null)
                ->select('cp.*')
                ->orderBy('cp.id', 'desc')
                ->get();
           // dd($import_campaign_list);

            $total_import = 0;
            DB::beginTransaction();
            if (count($import_campaign_list) > 0) {
               
                foreach ($import_campaign_list as $key => $campaign) {

                    #GetAllQuestion
                    $all_question = DB::table('question_tbl')->where('question_campaign_id', $campaign->id)->where('question_status', '1')->orderby('question_position', 'asc')->get();

                    if (count($all_question) > 0) {

                        foreach ($all_question as $level => $question) {

                            #CampaignFlowInsert
                            $CampaignFlow = new CampaignFlow();
                            $CampaignFlow->conditional_question_id = $question->id;
                            $CampaignFlow->conditional_question_campaign_id = $question->question_campaign_id;
                            $CampaignFlow->conditional_question_campaign_id = $question->question_campaign_id;
                            $CampaignFlow->conditional_question_level = $level + 1;

                            if ($question->answer_type != 'text') {
                                //option question
                                for ($op = 1; $op <= 11; $op++) {
                                    $options = 'question_option_' . $op;
                                    $options_col = 'question_for_option_' . $op;
                                    $options_name = 'name_of_option_' . $op;
                                    //echo "$Questionary->$options  $op <br>";
                                    if (isset($question->$options) && !empty($question->$options)) {
                                        $CampaignFlow->$options_name = $question->$options;
                                        $CampaignFlow->$options_col = -1;
                                    }
                                }
                            } else {
                                $CampaignFlow->question_for_option_text = 1;
                            }


                            $CampaignFlow->conditional_question_status = 1;
                            $CampaignFlow->conditional_question_created_by = 1;
                            $CampaignFlow->created_at = date('Y-m-d H:i:s');
                            $CampaignFlow->updated_at = date('Y-m-d H:i:s');
                            $CampaignFlow->save();

                            System::CustomLogWritter('eventlog','campaign_flow_import',"Campaign: $campaign_id | flow: ".json_encode($CampaignFlow));
                        }

                        $total_import++;
                    }
                }
               

            }

            DB::commit();

            System::CustomLogWritter('eventlog','campaign_flow_import',"Campaign: $campaign_id | Import End ");
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return false;
        }
    }


}
